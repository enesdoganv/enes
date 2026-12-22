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

/**
 * Emit the x-default hreflang alternate. Polylang emits the four language
 * alternates itself; this only adds the one value nothing else provides,
 * pointing at the default-language (French) equivalent of the current page
 * so browsers/crawlers with no matching language fall back sensibly.
 */
function enesdogan_hreflang_x_default(): void {
	if ( ! enesdogan_has_polylang() ) {
		return;
	}

	// Paginated archives get no language alternates from Polylang, so a lone
	// x-default would point at a page that never links back.
	if ( is_paged() ) {
		return;
	}

	$url = function_exists( 'pll_home_url' ) ? pll_home_url( ENESDOGAN_DEFAULT_LANG ) : home_url( '/' );

	if ( is_singular() && function_exists( 'pll_get_post' ) ) {
		$default_post_id = pll_get_post( get_queried_object_id(), ENESDOGAN_DEFAULT_LANG );

		if ( $default_post_id ) {
			$url = get_permalink( $default_post_id );
		}
	} elseif ( ! is_front_page() && function_exists( 'pll_the_languages' ) ) {
		// Archives (journal, shop, product categories): use the French
		// equivalent Polylang already computed, not the home page.
		$languages = pll_the_languages( array( 'raw' => 1, 'hide_if_no_translation' => 0 ) );
		$default   = $languages[ ENESDOGAN_DEFAULT_LANG ] ?? array();

		if ( empty( $default['url'] ) || ! empty( $default['no_translation'] ) ) {
			return;
		}

		$url = $default['url'];
	}

	if ( ! $url ) {
		return;
	}

	printf(
		'<link rel="alternate" hreflang="x-default" href="%s">' . PHP_EOL,
		esc_url( $url )
	);
}
add_action( 'wp_head', 'enesdogan_hreflang_x_default', 6 );

/**
 * Serve image alt text in the language of the page.
 *
 * Polylang's media translation is off, so every attachment exists once, in
 * French, and its single alt string was read out on the Turkish, English and
 * Spanish sites too. Turning media translation on would triple the attachment
 * rows and leave every ACF image field still pointing at the French post, so
 * instead the translated wording lives in one meta key per language and is
 * swapped in at render time. French keeps reading the original field.
 *
 * Nothing is lost if a translation is missing: the French text still shows,
 * exactly as it did before.
 */
function enesdogan_localised_alt( int $attachment_id ): string {
	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : '';

	if ( '' === $lang || 'fr' === $lang ) {
		return '';
	}

	return (string) get_post_meta( $attachment_id, '_alt_' . $lang, true );
}

/**
 * wp_get_attachment_image() and the srcset helpers both build their markup
 * through this filter, which is why it is the one place worth hooking.
 */
function enesdogan_filter_image_alt( array $attr, $attachment ): array {
	if ( ! $attachment instanceof WP_Post ) {
		return $attr;
	}

	$alt = enesdogan_localised_alt( (int) $attachment->ID );

	if ( '' !== $alt ) {
		$attr['alt'] = $alt;
	}

	return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'enesdogan_filter_image_alt', 10, 2 );

/**
 * The_content and any direct get_post_meta() read go through this one.
 */
function enesdogan_filter_alt_meta( $value, $object_id, $meta_key ) {
	if ( '_wp_attachment_image_alt' !== $meta_key ) {
		return $value;
	}

	// Avoid recursing: enesdogan_localised_alt reads a different key.
	$alt = enesdogan_localised_alt( (int) $object_id );

	return '' !== $alt ? array( $alt ) : $value;
}
add_filter( 'get_post_metadata', 'enesdogan_filter_alt_meta', 10, 3 );
