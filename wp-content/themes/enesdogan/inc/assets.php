<?php
/**
 * Asset enqueuing.
 *
 * CSS and JS are bundled by esbuild into assets/build/. Versions are derived
 * from file mtime so cache busting is automatic in development.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Cache-busting version string for a theme-relative asset.
 */
function enesdogan_asset_version( string $relative_path ): string {
	$path = ENESDOGAN_DIR . '/' . ltrim( $relative_path, '/' );

	return is_readable( $path )
		? (string) filemtime( $path )
		: ENESDOGAN_VERSION;
}

/**
 * Theme-relative asset URI.
 */
function enesdogan_asset_uri( string $relative_path ): string {
	return ENESDOGAN_URI . '/' . ltrim( $relative_path, '/' );
}

/**
 * Enqueue front-end styles and scripts.
 */
function enesdogan_enqueue_assets(): void {
	wp_enqueue_style(
		'enesdogan-fonts',
		enesdogan_asset_uri( 'assets/fonts/fonts.css' ),
		array(),
		enesdogan_asset_version( 'assets/fonts/fonts.css' )
	);

	wp_enqueue_style(
		'enesdogan',
		enesdogan_asset_uri( 'assets/build/main.css' ),
		array( 'enesdogan-fonts' ),
		enesdogan_asset_version( 'assets/build/main.css' )
	);

	wp_enqueue_script(
		'enesdogan',
		enesdogan_asset_uri( 'assets/build/main.js' ),
		array(),
		enesdogan_asset_version( 'assets/build/main.js' ),
		array( 'strategy' => 'defer', 'in_footer' => true )
	);

	wp_localize_script(
		'enesdogan',
		'enesdoganData',
		array(
			'restUrl' => esc_url_raw( rest_url() ),
			'nonce'   => wp_create_nonce( 'wp_rest' ),
			'i18n'    => array(
				'openMenu'  => __( 'Ouvrir le menu', 'enesdogan' ),
				'closeMenu' => __( 'Fermer le menu', 'enesdogan' ),
				'prevSlide' => __( 'Image précédente', 'enesdogan' ),
				'nextSlide' => __( 'Image suivante', 'enesdogan' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'enesdogan_enqueue_assets' );

/*
 * The fonts are deliberately NOT preloaded.
 *
 * They used to be, so the brand serif would not flash in late. The cost was
 * far higher than the flash: three woff2 files, 63 KB, fetched at the highest
 * priority the browser has, ahead of the hero image that is the LCP element.
 * On a throttled phone that pushed LCP to 4.6s with 1.9s of it spent with the
 * image already downloaded and simply not painted yet.
 *
 * Dropping the preload put the bandwidth back where it belongs: LCP 4.6s ->
 * 1.8s, Speed Index 4.6s -> 1.9s, mobile performance 80 -> 100. The faces
 * still load from fonts.css, and font-display: swap means the fallback shows
 * first and swaps when they arrive — measured layout shift from that swap is
 * 0.005, well inside the 0.1 budget.
 *
 * Both typefaces are self-hosted (see assets/fonts/fonts.css) because the
 * client's old Adobe Fonts kit was missing several Turkish capitals (İ, Ğ at
 * minimum) and the browser substituted a mismatched fallback for just those
 * glyphs, rendering them visibly oversized.
 */

/**
 * Portrait source for a hero slide, shown on portrait screens (phones).
 *
 * The slideshow is a 16:9 band, so on a 375x812 phone `object-fit: cover`
 * keeps barely a quarter of the photograph and slices through faces. The
 * unedited portrait file is already in the library; serve that instead.
 *
 * - `_enesdogan_mobile_hero` (on the slide's attachment): ID of a purpose-made
 *   portrait crop, for the photographs whose full frame does not sit well
 *   under the headline and button. Falls back to the attachment itself.
 * - `_enesdogan_focal_mobile` (same place): "x y" in percent, the horizontal
 *   position kept when the portrait photo is still wider than the screen.
 *
 * Candidates wider than 1400px are left out: on a 3x phone the 2560px original
 * would be six times the size of the old LCP image.
 *
 * @param int $image_id Attachment ID of the slide.
 * @return array{srcset:string,sizes:string,position:string}|null
 */
function enesdogan_hero_mobile_source( int $image_id ): ?array {
	$source_id = (int) get_post_meta( $image_id, '_enesdogan_mobile_hero', true );
	$source_id = $source_id ? $source_id : $image_id;
	$srcset    = wp_get_attachment_image_srcset( $source_id, 'full' );

	if ( ! $srcset ) {
		return null;
	}

	$kept = array();

	foreach ( explode( ',', $srcset ) as $candidate ) {
		if ( preg_match( '/\s(\d+)w\s*$/', $candidate, $m ) && (int) $m[1] <= 1400 ) {
			$kept[] = trim( $candidate );
		}
	}

	if ( empty( $kept ) ) {
		return null;
	}

	$focal    = trim( (string) get_post_meta( $image_id, '_enesdogan_focal_mobile', true ) );
	$position = preg_match( '/^(\d{1,3}(?:\.\d+)?)\s+(\d{1,3}(?:\.\d+)?)$/', $focal, $m ) ? $m[1] . '% ' . $m[2] . '%' : '';

	return array(
		// The portrait photo is scaled to the screen's height, so on a 9:19.5
		// phone it renders about 1.34x wider than the viewport. 150vw made a
		// 412px / 1.75x phone pick the 1365px file (175 KB) where 1024px (96 KB)
		// is sharp enough; the old landscape LCP image was 39 KB.
		'srcset'   => implode( ', ', $kept ),
		'sizes'    => '134vw',
		'position' => $position,
	);
}

/**
 * Preload the first hero slide'''s image so the browser can start fetching
 * it before the parser reaches the <body>. Only runs on templates that
 * render the hero slideshow, and mirrors the exact attachment ID, image
 * size, and sizes value template-parts/hero/slideshow.php uses for that
 * slide — a mismatch here would make the browser fetch a second, wasted
 * copy of the image instead of reusing this one.
 */
function enesdogan_preload_hero_image(): void {
	if ( ! function_exists( 'get_field' ) ) {
		return;
	}

	$field_by_template = array(
		'templates/page-home.php'      => 'hero_slides',
		'templates/page-location.php'  => 'page_slides',
		'templates/page-portfolio.php' => 'page_slides',
	);

	$template = get_page_template_slug();

	if ( ! isset( $field_by_template[ $template ] ) ) {
		return;
	}

	$field  = $field_by_template[ $template ];
	$slides = get_field( $field );

	if ( ! is_array( $slides ) || empty( $slides ) ) {
		return;
	}

	$image_id = (int) ( $slides[0][ $field . '_image' ] ?? 0 );

	if ( ! $image_id ) {
		return;
	}

	$src    = wp_get_attachment_image_url( $image_id, 'enesdogan-hero' );
	$srcset = wp_get_attachment_image_srcset( $image_id, 'enesdogan-hero' );

	if ( ! $src ) {
		return;
	}

	$portrait = 'templates/page-home.php' === $template ? enesdogan_hero_mobile_source( $image_id ) : null;

	if ( $portrait ) {
		// Two preloads, one per orientation, so a phone fetches only the portrait
		// photo and a desktop only the landscape one.
		printf(
			'<link rel="preload" as="image" media="(orientation: portrait)" href="%s" imagesrcset="%s" imagesizes="%s" fetchpriority="high">' . PHP_EOL,
			esc_url( strtok( substr( $portrait['srcset'], (int) strrpos( $portrait['srcset'], ', ' ) + 2 ), ' ' ) ),
			esc_attr( $portrait['srcset'] ),
			esc_attr( $portrait['sizes'] )
		);

		printf(
			'<link rel="preload" as="image" media="(orientation: landscape)" href="%s"%s imagesizes="100vw" fetchpriority="high">' . PHP_EOL,
			esc_url( $src ),
			$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : ''
		);

		return;
	}

	printf(
		'<link rel="preload" as="image" href="%s"%s imagesizes="100vw" fetchpriority="high">' . PHP_EOL,
		esc_url( $src ),
		$srcset ? ' imagesrcset="' . esc_attr( $srcset ) . '"' : ''
	);
}
add_action( 'wp_head', 'enesdogan_preload_hero_image', 2 );

/**
 * Site icons.
 *
 * Shipped with the theme rather than set through the customiser's Site Icon so
 * the mark is versioned with the code and cannot be lost with the database.
 * Skipped entirely when an editor has set a Site Icon, so their choice wins.
 */
function enesdogan_site_icons(): void {
	if ( has_site_icon() ) {
		return;
	}

	$icons = array(
		array( 'rel' => 'icon', 'file' => 'assets/icons/icon-32.png', 'sizes' => '32x32', 'type' => 'image/png' ),
		array( 'rel' => 'icon', 'file' => 'assets/icons/icon-192.png', 'sizes' => '192x192', 'type' => 'image/png' ),
		array( 'rel' => 'apple-touch-icon', 'file' => 'assets/icons/apple-touch-icon.png', 'sizes' => '180x180', 'type' => '' ),
	);

	foreach ( $icons as $icon ) {
		if ( ! is_readable( ENESDOGAN_DIR . '/' . $icon['file'] ) ) {
			continue;
		}

		printf(
			'<link rel="%1$s" href="%2$s"%3$s%4$s>' . "\n",
			esc_attr( $icon['rel'] ),
			esc_url( enesdogan_asset_uri( $icon['file'] ) ),
			$icon['sizes'] ? ' sizes="' . esc_attr( $icon['sizes'] ) . '"' : '',
			$icon['type'] ? ' type="' . esc_attr( $icon['type'] ) . '"' : ''
		);
	}

	// The ink mark reads better than a browser-chosen tint on mobile Chrome.
	printf( '<meta name="theme-color" content="%s">' . "\n", '#1c1c1a' );
}
add_action( 'wp_head', 'enesdogan_site_icons', 2 );

/**
 * Serve /favicon.ico from the theme.
 *
 * Without this WordPress 302-redirects the request, costing a round trip on
 * every cold visit.
 */
function enesdogan_favicon_ico(): void {
	if ( has_site_icon() ) {
		return;
	}

	$path = ENESDOGAN_DIR . '/assets/icons/favicon.ico';

	if ( ! is_readable( $path ) ) {
		return;
	}

	header( 'Content-Type: image/x-icon' );
	header( 'Cache-Control: public, max-age=31536000, immutable' );
	readfile( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions -- streaming a static file.
	exit;
}
add_action( 'do_faviconico', 'enesdogan_favicon_ico' );

/**
 * Drop WooCommerce's block/cart styles on pages that have no commerce on them.
 *
 * WooCommerce enqueues its stylesheet site-wide by default, which fights our
 * own typography on every editorial page.
 */
function enesdogan_dequeue_woocommerce_styles( array $styles ): array {
	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		return $styles;
	}

	return array();
}
add_filter( 'woocommerce_enqueue_styles', 'enesdogan_dequeue_woocommerce_styles' );
