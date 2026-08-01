<?php
/**
 * Polylang language setup.
 *
 * Run with:  wp eval-file tools/seed/languages.php
 *
 * French is the default and lives at the root; English and Turkish are served
 * from /en/ and /tr/ prefixes. Translated slugs are handled per-post by
 * Polylang, which is exactly what the SEO requirement asks for — each language
 * version gets its own clean URL rather than a shared URL with a query
 * parameter.
 *
 * Separate from run.php because it must run once, before content is assigned a
 * language, and re-running it must never reshuffle existing assignments.
 *
 * @package EnesDogan
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'PLL' ) || ! function_exists( 'pll_languages_list' ) ) {
	WP_CLI::error( 'Polylang is not active.' );
}

$languages = array(
	array(
		'name'       => 'Français',
		'slug'       => 'fr',
		'locale'     => 'fr_FR',
		'rtl'        => 0,
		'term_group' => 0,
		'flag'       => 'fr',
	),
	array(
		'name'       => 'English',
		'slug'       => 'en',
		'locale'     => 'en_GB',
		'rtl'        => 0,
		'term_group' => 1,
		'flag'       => 'gb',
	),
	array(
		'name'       => 'Türkçe',
		'slug'       => 'tr',
		'locale'     => 'tr_TR',
		'rtl'        => 0,
		'term_group' => 2,
		'flag'       => 'tr',
	),
);

$existing = pll_languages_list( array( 'fields' => 'slug' ) );
$existing = is_array( $existing ) ? $existing : array();

$model = PLL()->model;

foreach ( $languages as $language ) {
	if ( in_array( $language['slug'], $existing, true ) ) {
		WP_CLI::log( "  {$language['slug']} déjà présente." );
		continue;
	}

	$result = $model->add_language( $language );

	if ( is_wp_error( $result ) ) {
		WP_CLI::warning( "  {$language['slug']} : " . $result->get_error_message() );
		continue;
	}

	WP_CLI::log( "  {$language['slug']} ajoutée." );
}

/*
 * URL policy:
 *   force_lang = 1  → language taken from the directory (/en/, /tr/)
 *   hide_default    → French has no prefix, it lives at the root
 *   rewrite = 1     → /en/… rather than /language/en/…
 */
$options = get_option( 'polylang', array() );

$options['force_lang']    = 1;
$options['hide_default']  = 1;
$options['rewrite']       = 1;
$options['redirect_lang'] = 1;
$options['default_lang']  = 'fr';
$options['media_support'] = 1;

// Translate every public post type and taxonomy we actually use.
$options['post_types'] = array_values(
	array_unique(
		array_merge(
			(array) ( $options['post_types'] ?? array() ),
			array( 'enesdogan_kudos' )
		)
	)
);

update_option( 'polylang', $options );

// Everything seeded so far is French.
$model->clean_languages_cache();

$untranslated = get_posts(
	array(
		'post_type'      => array( 'post', 'page', 'enesdogan_kudos' ),
		'posts_per_page' => -1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	)
);

$assigned = 0;

foreach ( $untranslated as $post_id ) {
	if ( pll_get_post_language( $post_id ) ) {
		continue;
	}

	pll_set_post_language( $post_id, 'fr' );
	++$assigned;
}

/*
 * Polylang scopes menu locations per language: it looks for `primary___fr`
 * rather than `primary`. Without this the theme's has_nav_menu() checks fail
 * and every menu silently disappears from the front end.
 */
$locations = get_theme_mod( 'nav_menu_locations', array() );
$pll_menus = array();

foreach ( array( 'primary', 'footer', 'legal' ) as $location ) {
	$menu_id = (int) ( $locations[ $location ] ?? 0 );

	if ( ! $menu_id ) {
		continue;
	}

	// The seeded menus are the French ones; EN/TR get their own once translated.
	$locations[ $location . '___fr' ] = $menu_id;

	// Polylang nests this location-first, then language.
	$pll_menus[ $location ]['fr'] = $menu_id;
}

set_theme_mod( 'nav_menu_locations', $locations );

$options            = get_option( 'polylang', array() );
$options['nav_menus'] = array_merge(
	(array) ( $options['nav_menus'] ?? array() ),
	array( get_stylesheet() => $pll_menus )
);
update_option( 'polylang', $options );

flush_rewrite_rules();

WP_CLI::success(
	sprintf(
		'%d contenus rattachés au français, %d emplacements de menu reliés.',
		$assigned,
		count( $pll_menus )
	)
);
