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
	 * Hero slides are served at 2560 for retina desktop.
	 *
	 * WordPress only puts sizes of the *same aspect ratio* into a srcset, and it
	 * emits no srcset at all when only one candidate qualifies. With the hero
	 * ratio (5:3) registered once, every device — a 375px phone included — was
	 * downloading the full 2400px file. These steps share the hero's ratio so a
	 * real ladder exists.
	 */
	add_image_size( 'enesdogan-hero', 2560, 1440, true );
	add_image_size( 'enesdogan-hero-sm', 640, 384, true );
	add_image_size( 'enesdogan-hero-md', 960, 576, true );
	add_image_size( 'enesdogan-hero-lg', 1280, 768, true );
	add_image_size( 'enesdogan-hero-xl', 1920, 1152, true );
	/*
	 * Card (3:4 portrait) and wide (16:9) need their own ladders for the same
	 * reason as the hero: a lone size at a given ratio produces no srcset at
	 * all, so a phone was downloading the full-width file for every card and
	 * every editorial image, not just the hero.
	 */
	add_image_size( 'enesdogan-card', 900, 1200, true );
	add_image_size( 'enesdogan-card-sm', 450, 600, true );
	add_image_size( 'enesdogan-card-md', 600, 800, true );
	add_image_size( 'enesdogan-card-lg', 1200, 1600, true );

	add_image_size( 'enesdogan-wide', 1600, 900, true );
	add_image_size( 'enesdogan-wide-sm', 640, 360, true );
	add_image_size( 'enesdogan-wide-md', 960, 540, true );
	add_image_size( 'enesdogan-wide-lg', 1280, 720, true );
}
add_action( 'after_setup_theme', 'enesdogan_setup' );

/**
 * Content width used by embeds inside the 1160px container.
 */
function enesdogan_content_width(): void {
	$GLOBALS['content_width'] = 1160;
}
add_action( 'after_setup_theme', 'enesdogan_content_width', 0 );
