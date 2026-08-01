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
 * Preload the display font so the hero headline does not flash in late.
 */
function enesdogan_preload_fonts(): void {
	$fonts = array(
		'assets/fonts/playfair-latin-normal-3.woff2', // Hero + section headings.
		'assets/fonts/jost-latin-normal-1.woff2',     // Wordmark.
		'assets/fonts/cardo-latin-normal-3.woff2',    // Body copy.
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
add_action( 'wp_head', 'enesdogan_preload_fonts', 1 );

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
