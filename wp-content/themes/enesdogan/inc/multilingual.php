<?php
/**
 * Multilingual integration.
 *
 * Plugin choice: **Polylang**.
 *
 * Rationale (flagged per the directive's "pick one and say why"):
 *   - GPL and free for the language count we need; WPML is a paid licence with
 *     a per-site key, which would have to live outside the repo and be renewed.
 *   - Polylang stores translations as separate posts with their own slugs,
 *     which is what the SEO requirement asks for: a real translated URL per
 *     language rather than a shared URL with a language query parameter.
 *   - Its URL mode supports "language from directory" with the default
 *     language hidden, giving exactly FR at the root and /en/, /tr/ prefixes.
 *   - It has first-class ACF and WooCommerce bridges available if needed.
 *
 * The theme degrades gracefully when Polylang is not active, so the site is
 * never hard-coupled to the plugin.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

const ENESDOGAN_DEFAULT_LANG = 'fr';
const ENESDOGAN_LANGS        = array( 'fr', 'en', 'tr' );

/**
 * Whether Polylang is available.
 */
function enesdogan_has_polylang(): bool {
	return function_exists( 'pll_current_language' );
}

/**
 * Current language slug, falling back to French.
 */
function enesdogan_current_language(): string {
	if ( enesdogan_has_polylang() ) {
		$lang = pll_current_language( 'slug' );

		if ( is_string( $lang ) && '' !== $lang ) {
			return $lang;
		}
	}

	return ENESDOGAN_DEFAULT_LANG;
}

/**
 * Query args that scope a query to the current language.
 *
 * Returns an empty array when Polylang is inactive or has no languages defined
 * yet. Passing `lang` in that state matches nothing and silently empties every
 * query, which is much harder to diagnose than an unscoped query.
 *
 * @return array<string,string>
 */
function enesdogan_lang_query_args(): array {
	if ( ! function_exists( 'pll_languages_list' ) ) {
		return array();
	}

	$languages = pll_languages_list();

	if ( ! is_array( $languages ) || count( $languages ) < 2 ) {
		return array();
	}

	return array( 'lang' => enesdogan_current_language() );
}

/**
 * Translate a string through Polylang when available.
 */
function enesdogan_pll( string $string ): string {
	return function_exists( 'pll__' ) ? pll__( $string ) : $string;
}

/**
 * Register theme-settings strings with Polylang so editors can translate the
 * announcement bar and footer copy without duplicating options pages.
 */
function enesdogan_register_pll_strings(): void {
	if ( ! function_exists( 'pll_register_string' ) ) {
		return;
	}

	$strings = array(
		'announcement_text'   => (string) get_field( 'announcement_text', 'option' ),
		'announcement_cta'    => (string) get_field( 'announcement_cta_label', 'option' ),
		'footer_tagline'      => (string) get_field( 'footer_tagline', 'option' ),
		'footer_copyright'    => (string) get_field( 'footer_copyright', 'option' ),
		'contact_city'        => (string) get_field( 'contact_city', 'option' ),
		'footer_cta_title'    => (string) get_field( 'footer_cta_title', 'option' ),
		'footer_cta_text'     => (string) get_field( 'footer_cta_text', 'option' ),
		'footer_cta_label'    => (string) get_field( 'footer_cta_label', 'option' ),
	);

	foreach ( $strings as $name => $value ) {
		if ( '' === trim( $value ) ) {
			continue;
		}

		pll_register_string( $name, $value, 'Enes Dogan Photography', strlen( $value ) > 80 );
	}
}
add_action( 'init', 'enesdogan_register_pll_strings', 20 );

/**
 * Language switcher data for the header and footer.
 *
 * @return array<int,array{slug:string,name:string,url:string,current:bool}>
 */
function enesdogan_language_links(): array {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return array();
	}

	$raw = pll_the_languages(
		array(
			'raw'                    => 1,
			'hide_if_no_translation' => 0,
			'display_names_as'       => 'slug',
		)
	);

	if ( ! is_array( $raw ) ) {
		return array();
	}

	$links = array();

	foreach ( $raw as $lang ) {
		$links[] = array(
			'slug'    => (string) ( $lang['slug'] ?? '' ),
			'name'    => strtoupper( (string) ( $lang['slug'] ?? '' ) ),
			'url'     => (string) ( $lang['url'] ?? '' ),
			'current' => (bool) ( $lang['current_lang'] ?? false ),
		);
	}

	return $links;
}

/**
 * Emit hreflang alternates so each language version is discoverable.
 *
 * Polylang emits its own set; we only step in when it is not active, to avoid
 * duplicate tags.
 */
function enesdogan_hreflang_tags(): void {
	if ( enesdogan_has_polylang() ) {
		return;
	}

	printf(
		'<link rel="alternate" hreflang="%s" href="%s">' . "\n",
		esc_attr( ENESDOGAN_DEFAULT_LANG ),
		esc_url( home_url( add_query_arg( array() ) ) )
	);
}
add_action( 'wp_head', 'enesdogan_hreflang_tags', 5 );
