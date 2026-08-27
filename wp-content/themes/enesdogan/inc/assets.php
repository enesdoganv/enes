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

/**
 * Preload the fonts most likely to be needed immediately (wordmark, hero
 * heading, body copy) so they don't flash in late.
 *
 * Cormorant Garamond and Cardo used to come from the client's Adobe Fonts
 * kit (Freight Big Pro/Cardo) loaded from Adobe's CDN. That kit is missing
 * several Turkish capitals (İ, Ğ at minimum) — the browser silently
 * substituted a mismatched fallback font for just those glyphs, so they
 * rendered visibly oversized. Both typefaces are self-hosted now instead,
 * with full Turkish coverage confirmed (see assets/fonts/fonts.css).
 */
function enesdogan_preload_fonts(): void {
	$fonts = array(
		'assets/fonts/jost-latin-normal-1.woff2',                 // Wordmark.
		'assets/fonts/cormorant-garamond-latin-400.woff2',        // Headings.
		'assets/fonts/cardo-latin-400.woff2',                     // Body.
	);

	// The latin-ext cuts exist for Turkish (ğ, ş, İ, ı); French and Spanish
	// accents all sit in the latin range. Preloading them on every language
	// spent 53KB of high-priority bandwidth competing with the hero image on
	// three sites out of four. They stay declared in fonts.css with their
	// unicode-range, so a stray Turkish glyph elsewhere still resolves — the
	// browser just fetches them on demand instead of ahead of everything else.
	$is_turkish = function_exists( 'pll_current_language' )
		? 'tr' === pll_current_language()
		: 0 === strpos( (string) get_locale(), 'tr' );

	if ( $is_turkish ) {
		$fonts[] = 'assets/fonts/cormorant-garamond-latin-ext-400.woff2';   // Headings (Turkish).
		$fonts[] = 'assets/fonts/cardo-latin-ext-400.woff2';                // Body (Turkish).
	}

	foreach ( $fonts as $font ) {
		if ( ! is_readable( ENESDOGAN_DIR . '/' . $font ) ) {
			continue;
		}

		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
			esc_url( enesdogan_asset_uri( $font ) )
		);
	}
}
add_action( 'wp_head', 'enesdogan_preload_fonts', 2 );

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
