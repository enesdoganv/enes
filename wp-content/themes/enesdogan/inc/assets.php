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
 * Adobe Fonts (Typekit) — the reference site's actual typefaces.
 *
 * Freight Big Pro for headings and Cardo for body copy are what the reference
 * is set in; both were previously substituted with open-license look-alikes
 * (Playfair Display, self-hosted Cardo) because no Adobe Fonts subscription
 * existed yet. The kit is licensed per the client's own Adobe account, so it
 * is loaded from Adobe's CDN rather than self-hosted — self-hosting a
 * commercial Adobe Fonts kit is against Adobe's terms of use.
 *
 * A preconnect goes first because the stylesheet itself is on a different
 * host (use.typekit.net) which then points at a third (p.typekit.net) for the
 * actual font files — two DNS/TLS round trips the browser can start early.
 */
function enesdogan_typekit_fonts(): void {
	echo '<link rel="preconnect" href="https://use.typekit.net" crossorigin>' . "\n";
	echo '<link rel="preconnect" href="https://p.typekit.net" crossorigin>' . "\n";
	echo '<link rel="stylesheet" href="https://use.typekit.net/qps2nnj.css">' . "\n";
}
add_action( 'wp_head', 'enesdogan_typekit_fonts', 1 );

/**
 * Preload the wordmark font so the header does not flash in late.
 *
 * Freight Big Pro and Cardo come from Adobe's own kit above and are not
 * preloaded here — Adobe serves them from a domain this theme does not
 * control, and preloading a cross-origin stylesheet's fonts before the
 * browser has even requested that stylesheet gains nothing.
 */
function enesdogan_preload_fonts(): void {
	$fonts = array(
		'assets/fonts/jost-latin-normal-1.woff2', // Wordmark.
	);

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
