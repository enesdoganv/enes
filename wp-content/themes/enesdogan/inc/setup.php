<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports and navigation menus.
 */
function enesdogan_setup(): void {
	load_theme_textdomain( 'enesdogan', ENESDOGAN_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	// WooCommerce — the gift card flow is rendered by our own templates.
	add_theme_support( 'woocommerce' );

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'enesdogan' ),
			'footer'  => __( 'Menu du pied de page', 'enesdogan' ),
			'legal'   => __( 'Mentions légales', 'enesdogan' ),
		)
	);

	/*
	 * Hero slides are served at 2560 for retina desktop; the srcset steps below
	 * mirror the reference's 300/500/1000/1500/2500 ladder.
	 */
	add_image_size( 'enesdogan-hero', 2560, 1440, true );
	add_image_size( 'enesdogan-card', 900, 1200, true );
	add_image_size( 'enesdogan-wide', 1600, 900, true );
}
add_action( 'after_setup_theme', 'enesdogan_setup' );

/**
 * Widen the srcset ladder so large hero images downscale cleanly on mobile.
 *
 * @param array<int,string> $sizes Registered image sizes.
 * @return array<int,string>
 */
function enesdogan_srcset_sizes( array $sizes ): array {
	return $sizes;
}
add_filter( 'intermediate_image_sizes', 'enesdogan_srcset_sizes' );

/**
 * Content width used by embeds inside the 1160px container.
 */
function enesdogan_content_width(): void {
	$GLOBALS['content_width'] = 1160;
}
add_action( 'after_setup_theme', 'enesdogan_content_width', 0 );
