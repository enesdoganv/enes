<?php
/**
 * Shared rendering helpers.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Build the class list for a scroll-reveal element.
 *
 * Mirrors the reference's `.animatable` variants: scale-down, scale-up,
 * wipe-down, fade.
 *
 * @param string $variant One of: scale-down, scale-up, wipe-down, fade.
 * @param float  $delay   Stagger delay in seconds.
 */
function enesdogan_reveal_attrs( string $variant = 'scale-down', float $delay = 0.0 ): string {
	$allowed = array( 'scale-down', 'scale-up', 'wipe-down', 'fade' );

	if ( ! in_array( $variant, $allowed, true ) ) {
		$variant = 'scale-down';
	}

	/*
	 * A data attribute, not a class: these attributes are printed inside tags
	 * that already carry a class attribute, and a second class attribute is
	 * silently discarded by the parser.
	 */
	$attrs = sprintf( 'data-reveal="%s"', esc_attr( $variant ) );

	if ( $delay > 0 ) {
		$attrs .= sprintf( ' style="--reveal-delay:%ss"', esc_attr( (string) round( $delay, 3 ) ) );
	}

	return $attrs;
}

/**
 * Echo the reveal attributes.
 */
function enesdogan_reveal( string $variant = 'scale-down', float $delay = 0.0 ): void {
	// Already escaped inside enesdogan_reveal_attrs().
	echo enesdogan_reveal_attrs( $variant, $delay ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Wrap each word of a heading in a span, matching the reference's `.spanify`
 * treatment so words can be staggered individually.
 *
 * @param string $text Plain-text heading.
 */
function enesdogan_spanify( string $text ): string {
	$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );

	if ( empty( $words ) ) {
		return '';
	}

	$out = '';
	foreach ( $words as $i => $word ) {
		$out .= sprintf(
			'<span class="spanify" style="--word-index:%d">%s</span>',
			(int) $i,
			esc_html( $word )
		);
	}

	return $out;
}

/**
 * Render a responsive image from an attachment ID with a required alt fallback.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Registered image size.
 * @param array  $args          class, sizes, loading, fetchpriority, fallback_alt.
 */
function enesdogan_image( int $attachment_id, string $size = 'large', array $args = array() ): string {
	if ( ! $attachment_id ) {
		return '';
	}

	$defaults = array(
		'class'         => '',
		'sizes'         => '',
		'loading'       => 'lazy',
		'fetchpriority' => '',
		'fallback_alt'  => '',
	);

	$args = wp_parse_args( $args, $defaults );

	$alt = (string) get_post_meta( $attachment_id, '_wp_attachment_image_alt', true );

	if ( '' === trim( $alt ) ) {
		$alt = $args['fallback_alt'];
	}

	$attr = array(
		'alt'     => $alt,
		'class'   => $args['class'],
		'loading' => $args['loading'],
	);

	if ( $args['sizes'] ) {
		$attr['sizes'] = $args['sizes'];
	}

	if ( $args['fetchpriority'] ) {
		$attr['fetchpriority'] = $args['fetchpriority'];
		// An eager, high-priority image must not also be lazy.
		$attr['loading']       = 'eager';
		// Smush's JS lazy-loader ignores loading="eager" and defers this
		// image's real src anyway unless explicitly told to skip it.
		$attr['class']          = trim( $attr['class'] . ' skip-lazy' );
	}

	$html = wp_get_attachment_image( $attachment_id, $size, false, $attr );

	/*
	 * Deferred slides.
	 *
	 * `loading="lazy"` does nothing for a stacked slideshow: every slide sits in
	 * the viewport, so the browser fetches all of them on first paint. Eight hero
	 * frames came to 555 KB before a visitor had seen the second one. Moving the
	 * source out of `src`/`srcset` is the only way to actually hold them back;
	 * slideshow.js puts it there when the slide is about to be shown.
	 */
	if ( ! empty( $args['defer'] ) && '' !== $html ) {
		$html = str_replace(
			array( ' src="', ' srcset="' ),
			array( ' data-src="', ' data-srcset="' ),
			$html
		);
	}

	return $html;
}

/**
 * Resolve a service's call to action.
 *
 * Driven by the per-service `has_price` toggle rather than a hardcoded list,
 * so editors can flip a category between fixed-price and quote-based.
 *
 * @param int $post_id Service page ID.
 * @return array{label:string,url:string,price:string,is_quote:bool}
 */
function enesdogan_service_cta( int $post_id ): array {
	$has_price = (bool) get_field( 'has_price', $post_id );
	$contact   = enesdogan_page_url_by_template( 'templates/page-contact.php' );

	if ( ! $has_price ) {
		return array(
			'label'    => __( 'Demander un devis', 'enesdogan' ),
			'url'      => $contact,
			'price'    => __( 'Sur devis', 'enesdogan' ),
			'is_quote' => true,
		);
	}

	$amount = (float) get_field( 'starting_price', $post_id );

	return array(
		'label'    => __( 'Réserver une séance', 'enesdogan' ),
		'url'      => (string) ( get_field( 'booking_url', $post_id ) ?: $contact ),
		/* translators: %s: formatted starting price, e.g. "450 €". */
		'price'    => sprintf( __( 'À partir de %s', 'enesdogan' ), enesdogan_format_price( $amount ) ),
		'is_quote' => false,
	);
}

/**
 * Format a price in French convention: "450 €" with a non-breaking space.
 */
function enesdogan_format_price( float $amount ): string {
	return number_format_i18n( $amount, 0 ) . "\u{00A0}€";
}

/**
 * Find the permalink of the page using a given template, language-aware.
 */
function enesdogan_page_url_by_template( string $template ): string {
	$cache_key = 'enesdogan_tpl_' . md5( $template . '|' . enesdogan_current_language() );
	$cached    = wp_cache_get( $cache_key, 'enesdogan' );

	if ( false !== $cached ) {
		return (string) $cached;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => $template,
			'fields'         => 'ids',
		) + enesdogan_lang_query_args()
	);

	$url = $pages ? (string) get_permalink( $pages[0] ) : home_url( '/' );

	wp_cache_set( $cache_key, $url, 'enesdogan', HOUR_IN_SECONDS );

	return $url;
}

/**
 * The site tagline, translated.
 *
 * get_bloginfo( 'description' ) is a single WordPress option — one French
 * string shared by every language, not something Polylang's string
 * translation covers automatically — so it was surfacing untranslated on
 * every EN/TR/ES page that reads it (the homepage's screen-reader-only h1,
 * and the WebSite schema's JSON-LD description).
 */
function enesdogan_site_tagline(): string {
	$fr = (string) get_bloginfo( 'description' );

	$translations = array(
		'en' => 'Couple and family photographer in Paris',
		'tr' => "Paris'te çift ve aile fotoğrafçısı",
		'es' => 'Fotógrafo de pareja y familia en París',
	);

	return $translations[ enesdogan_current_language() ] ?? $fr;
}

/**
 * Photographer bio fields used in JSON-LD, translated.
 *
 * person_job_title / person_bio / person_knows_about are single ACF options
 * (same shared-field pattern as the site tagline above) — invisible to a
 * visitor, but Google reads this Person schema on every language's pages,
 * so it was describing the photographer in French regardless of which
 * language the surrounding page was actually in.
 *
 * @return array{jobTitle:string,bio:string,knowsAbout:string[]}
 */
function enesdogan_person_schema_i18n( string $fr_job, string $fr_bio, array $fr_topics ): array {
	$lang = enesdogan_current_language();

	$data = array(
		'en' => array(
			'jobTitle'   => 'Wedding Photographer',
			'bio'        => 'Editorial photographer based in Paris. I photograph marriage proposals, engagements, weddings and family portraits, in natural light.',
			'knowsAbout' => array(
				'Wedding photography',
				'Marriage proposal',
				'Couple photography',
				'Engagement photography',
				'Elopement',
				'Family portrait',
				'Editorial photography',
			),
		),
		'tr' => array(
			'jobTitle'   => 'Düğün Fotoğrafçısı',
			'bio'        => 'Paris merkezli editoryal fotoğrafçı. Evlilik tekliflerini, nişanları, düğünleri ve aile portrelerini doğal ışıkla fotoğraflıyorum.',
			'knowsAbout' => array(
				'Düğün fotoğrafçılığı',
				'Evlilik teklifi',
				'Çift fotoğrafçılığı',
				'Nişan fotoğrafçılığı',
				'Elopement',
				'Aile portresi',
				'Editoryal fotoğrafçılık',
			),
		),
		'es' => array(
			'jobTitle'   => 'Fotógrafo de Bodas',
			'bio'        => 'Fotógrafo editorial afincado en París. Fotografío pedidas de mano, compromisos, bodas y retratos familiares, con luz natural.',
			'knowsAbout' => array(
				'Fotografía de bodas',
				'Pedida de mano',
				'Fotografía de pareja',
				'Fotografía de compromiso',
				'Elopement',
				'Retrato familiar',
				'Fotografía editorial',
			),
		),
	);

	if ( ! isset( $data[ $lang ] ) ) {
		return array(
			'jobTitle'   => $fr_job,
			'bio'        => $fr_bio,
			'knowsAbout' => $fr_topics,
		);
	}

	return $data[ $lang ];
}

/**
 * Swap an internal URL for its Polylang translation in the current language.
 *
 * ACF options fields (announcement CTA, etc.) store one raw URL shared by
 * every language — there's no per-language variant to pick from — so an
 * editor pointing the campaign CTA at "the contact page" necessarily saves
 * whichever language's URL they were looking at, and every other language
 * silently linked to that same page. Resolving the stored URL back to a
 * post and following its Polylang translation fixes it without needing
 * per-language options. Genuinely external URLs (or internal ones with no
 * translation) pass through unchanged.
 */
function enesdogan_localize_internal_url( string $url ): string {
	if ( '' === $url || ! function_exists( 'pll_get_post' ) ) {
		return $url;
	}

	$post_id = url_to_postid( $url );

	if ( ! $post_id ) {
		return $url;
	}

	/*
	 * Not an "only swap if different" check: url_to_postid() on a real
	 * front-end request is itself Polylang-aware (it resolves a bare,
	 * unprefixed slug like "contact" to whichever language's post matches
	 * the *current* request), so $post_id can already be the right post —
	 * but the raw $url string that got us here is still whatever an editor
	 * originally saved (typically the default language's un-prefixed URL).
	 * Always rebuild the link from the resolved post's own permalink.
	 */
	$translated_id = pll_get_post( $post_id, enesdogan_current_language() );

	if ( ! $translated_id ) {
		return $url;
	}

	return (string) get_permalink( $translated_id );
}

/**
 * Render a section eyebrow / kicker.
 */
function enesdogan_eyebrow( string $text ): void {
	if ( '' === trim( $text ) ) {
		return;
	}

	printf( '<p class="eyebrow">%s</p>', esc_html( $text ) );
}

/**
 * Render a social icon by network name.
 *
 * Inline SVG rather than an icon font: three icons do not justify a webfont
 * request, and the reference's FontAwesome Pro set is licensed.
 */
function enesdogan_social_icon( string $label ): void {
	$key = strtolower( trim( $label ) );

	// Instagram renders as a thin outline (see below) rather than a filled
	// path, so it's kept out of this filled-glyph table.
	$paths = array(
		'pinterest' => 'M12 2a10 10 0 0 0-3.6 19.3 9.6 9.6 0 0 1 .04-2.86c.18-.78 1.16-4.95 1.16-4.95a3.6 3.6 0 0 1-.3-1.47c0-1.38.8-2.4 1.8-2.4a1.25 1.25 0 0 1 1.26 1.4c0 .85-.55 2.13-.83 3.31a1.44 1.44 0 0 0 1.47 1.8c1.77 0 3.13-1.86 3.13-4.55a3.92 3.92 0 0 0-4.15-4.04 4.3 4.3 0 0 0-4.48 4.31 3.87 3.87 0 0 0 .74 2.27.3.3 0 0 1 .07.28c-.08.32-.25.98-.28 1.12-.05.18-.15.22-.34.13-1.25-.58-2.03-2.4-2.03-3.87 0-3.15 2.29-6.04 6.6-6.04a5.86 5.86 0 0 1 6.16 5.77c0 3.45-2.17 6.22-5.19 6.22a2.68 2.68 0 0 1-2.29-1.15l-.62 2.38a11.15 11.15 0 0 1-1.25 2.63A10 10 0 1 0 12 2z',
		'linkedin'  => 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9h4v12H3zM10 9h3.8v1.7h.05a4.17 4.17 0 0 1 3.75-2.06c4 0 4.75 2.64 4.75 6.07V21h-4v-5.4c0-1.29-.02-2.95-1.8-2.95-1.8 0-2.07 1.4-2.07 2.85V21h-4z',
		'facebook'  => 'M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H8v3h2v7h3v-7h3l1-3h-4v-2c0-.55.45-1 1-1z',
	);

	if ( 'instagram' === $key ) {
		// Thin outline instead of the solid glyph — stroke-width 1.5 rather
		// than the usual 2 reads noticeably lighter next to the serif nav.
		echo '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" '
			. 'stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'
			. '<rect x="2" y="2" width="20" height="20" rx="5" ry="5"/>'
			. '<path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>'
			. '<line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/>'
			. '</svg>';
		return;
	}

	$path = $paths[ $key ] ?? null;

	if ( null === $path ) {
		// Unknown network: fall back to the label so the link is never blank.
		printf( '<span aria-hidden="true">%s</span>', esc_html( strtoupper( substr( $label, 0, 2 ) ) ) );
		return;
	}

	printf(
		'<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="%s"/></svg>',
		esc_attr( $path )
	);
}
