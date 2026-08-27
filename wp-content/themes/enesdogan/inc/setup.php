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

	/*
	 * These labels are plain strings, not __(), on purpose: they're
	 * register_nav_menus() location names, visible only to the site admin in
	 * Appearance > Menus, never on the front end. Translating them would call
	 * __( ..., 'enesdogan' ) here on 'after_setup_theme' — before Polylang has
	 * determined the request's language for this site's /en/, /tr/, /es/
	 * subdirectory URLs (that happens on 'wp', see enesdogan_load_textdomain()
	 * below). WordPress's just-in-time textdomain loading locks in whichever
	 * locale is active on the *first* __( ..., 'enesdogan' ) call of the
	 * request and caches it for every later call — so translating these three
	 * admin-only labels was silently pinning the entire front end to French.
	 */
	register_nav_menus(
		array(
			'primary' => 'Menu principal',
			'footer'  => 'Menu du pied de page',
			'legal'   => 'Mentions légales',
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
 * Load the theme's translations.
 *
 * Deliberately NOT called from enesdogan_setup() on 'after_setup_theme':
 * that fires before Polylang has filtered `locale` for the current request,
 * so load_theme_textdomain() would always resolve to the site's default
 * language (French) regardless of which language the page is actually in —
 * every non-French page silently fell back to French strings.
 *
 * With this site's subdirectory URLs (/en/, /tr/, /es/), Polylang only
 * determines the current language and registers its `locale` filter on the
 * 'wp' action (PLL_Choose_Lang_Content::wp(), priority 5) — after the main
 * query resolves. Even 'init' is too early. 'wp' at a later priority is the
 * first point where get_locale() reliably reflects the page's language.
 */
function enesdogan_load_textdomain(): void {
	load_theme_textdomain( 'enesdogan', ENESDOGAN_DIR . '/languages' );
}
add_action( 'wp', 'enesdogan_load_textdomain', 6 );

/**
 * Fallback translation lookup for the 'enesdogan' domain.
 *
 * Even fixed to fire on 'wp' at the right priority (see above),
 * load_theme_textdomain() was verified live to leave is_textdomain_loaded()
 * false and __() returning the raw French source string on every locale —
 * reproducible even with an explicit switch_to_locale() + manual
 * load_theme_textdomain() call in isolation, so this is a WordPress/Polylang
 * textdomain-registry interaction, not a hook-timing bug. The .mo files
 * themselves parse correctly (confirmed via MO::import_from_file()); only
 * the load_theme_textdomain() → WP_Textdomain_Registry → __() path fails to
 * surface them. Rather than chase that further, parse the current
 * language's .mo file directly and serve it through a gettext filter, which
 * intercepts __()'s return value regardless of whether WordPress's own
 * loader succeeded. Source strings are French, so fr needs no lookup table.
 *
 * This was invisible all evening because a failed lookup returns the
 * original $text unchanged — which happens to already be the correct
 * string on French pages. Every non-French page was silently showing
 * French for every hardcoded UI string (buttons, labels, the skip link)
 * while ACF field content translated fine, since that comes from
 * per-language posts, not gettext.
 */
function enesdogan_gettext_fallback( string $translated, string $text, string $domain ): string {
	if ( 'enesdogan' !== $domain ) {
		return $translated;
	}

	static $mo_by_locale = array();

	$lang = function_exists( 'pll_current_language' ) ? pll_current_language() : '';

	if ( ! $lang || 'fr' === $lang ) {
		return $translated;
	}

	$locales = array(
		'en' => 'en_US',
		'tr' => 'tr_TR',
		'es' => 'es_ES',
	);

	$locale = $locales[ $lang ] ?? null;

	if ( ! $locale ) {
		return $translated;
	}

	if ( ! array_key_exists( $locale, $mo_by_locale ) ) {
		$path = ENESDOGAN_DIR . "/languages/enesdogan-{$locale}.mo";
		$mo   = null;

		if ( is_readable( $path ) && class_exists( 'MO' ) ) {
			$candidate = new MO();

			if ( $candidate->import_from_file( $path ) ) {
				$mo = $candidate;
			}
		}

		$mo_by_locale[ $locale ] = $mo;
	}

	$mo = $mo_by_locale[ $locale ];

	if ( ! $mo || ! isset( $mo->entries[ $text ] ) ) {
		return $translated;
	}

	$entry = $mo->entries[ $text ]->translations[0] ?? '';

	return '' !== $entry ? $entry : $translated;
}
add_filter( 'gettext_enesdogan', 'enesdogan_gettext_fallback', 10, 3 );

/**
 * The same fallback, for strings that carry a gettext context.
 *
 * _x() runs through the gettext_with_context filter, not gettext, so the
 * filter above never sees it and the raw French source came through instead.
 * Context entries are keyed in the .mo the way WordPress keys them: the
 * context, an EOT byte, then the singular.
 *
 * One string needs this today. The kicker above the services heading shares
 * its French wording with the footer column, but in Turkish both were landing
 * on the same word, right above a heading that repeated it again.
 */
function enesdogan_gettext_context_fallback( string $translated, string $text, string $context, string $domain ): string {
	if ( 'enesdogan' !== $domain ) {
		return $translated;
	}

	$keyed = $context . chr( 4 ) . $text;
	$found = enesdogan_gettext_fallback( $keyed, $keyed, $domain );

	return $found !== $keyed ? $found : $translated;
}
add_filter( 'gettext_with_context_enesdogan', 'enesdogan_gettext_context_fallback', 10, 4 );

/**
 * Generate sub-sizes as WebP.
 *
 * A photography site is almost entirely image bytes, and WebP carries the same
 * perceived quality as JPEG at roughly a third less weight. WordPress does this
 * natively, so no `<picture>` markup and no per-image bookkeeping is needed —
 * `srcset` simply points at .webp files.
 *
 * The uploaded original is left untouched as JPEG: it is the archive copy, and
 * it is what anyone downloading from the media library should get.
 *
 * WebP rather than AVIF, despite AVIF compressing better. AVIF encoding is far
 * slower — enough to time out a shared host on bulk regeneration — and its
 * browser support still trails WebP's. Revisit once the host is known.
 *
 * @param array<string,string> $formats Source mime => output mime.
 * @return array<string,string>
 */
function enesdogan_webp_subsizes( array $formats ): array {
	// Only when the installed GD/Imagick build can actually write WebP.
	if ( ! function_exists( 'wp_image_editor_supports' ) || ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return $formats;
	}

	$formats['image/jpeg'] = 'image/webp';

	return $formats;
}
add_filter( 'image_editor_output_format', 'enesdogan_webp_subsizes' );

/**
 * Content width used by embeds inside the 1160px container.
 */
function enesdogan_content_width(): void {
	$GLOBALS['content_width'] = 1160;
}
add_action( 'after_setup_theme', 'enesdogan_content_width', 0 );
