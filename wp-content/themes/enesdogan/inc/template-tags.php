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
		'position'      => '',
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

	/*
	 * A fixed-ratio container crops with object-fit: cover from dead centre,
	 * which slices the subject out of any image whose shape doesn't match the
	 * box — differently at every screen width. Honour the focal point the
	 * editor marked in the media library instead. Unset means unchanged.
	 */
	$position = (string) $args['position'];

	if ( '' === $position && function_exists( 'enesdogan_focal_css' ) ) {
		$position = enesdogan_focal_css( $attachment_id );
	}

	if ( '' !== $position ) {
		$attr['style'] = 'object-position: ' . $position . ';';
	}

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
		// Pre-tick the matching "what interests you" box on the contact form.
		$fr_id   = function_exists( 'pll_get_post' ) ? (int) pll_get_post( $post_id, 'fr' ) : $post_id;
		$fr_slug = $fr_id ? (string) get_post_field( 'post_name', $fr_id ) : '';
		$subject = array(
			'mariage'           => 'mariage',
			'elopement'         => 'elopement',
			'demande-en-mariage' => 'demande-en-mariage',
		)[ $fr_slug ] ?? '';

		return array(
			'label'    => __( 'Demander un devis', 'enesdogan' ),
			'url'      => '' !== $subject ? add_query_arg( 'sujet', $subject, $contact ) : $contact,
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
 * Whether a page is one of the business (B2B) pages.
 *
 * Business pages send visitors to the Contact page's "entreprise" tab rather
 * than to its default individual ("particulier") tab.
 */
function enesdogan_is_business_page( int $post_id = 0 ): bool {
	$post_id = $post_id ? $post_id : (int) get_queried_object_id();
	if ( ! $post_id ) {
		return false;
	}

	return in_array(
		(string) get_page_template_slug( $post_id ),
		array(
			'templates/page-sector.php',
			'templates/page-brands.php',
			'templates/template-agency-portfolio.php',
			'templates/template-agency-portfolio-sport.php',
		),
		true
	);
}

/**
 * Point a Contact-page link at the "entreprise" tab when it is printed on a
 * business page. Any other URL, and any link on a non-business page, is
 * returned unchanged. The tab is picked by the #entreprise hash (see
 * assets/js/modules/audience-toggle.js); the hash never reaches the server or
 * analytics, so page-view reporting for /contact/ is unaffected.
 */
function enesdogan_audience_url( string $url, int $post_id = 0 ): string {
	if ( '' === $url || false !== strpos( $url, '#' ) || ! enesdogan_is_business_page( $post_id ) ) {
		return $url;
	}

	$contact = enesdogan_page_url_by_template( 'templates/page-contact.php' );
	if ( '' === $contact || untrailingslashit( $url ) !== untrailingslashit( $contact ) ) {
		return $url;
	}

	return trailingslashit( $contact ) . '#entreprise';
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
		'tr' => "Paris'te düğün, çift ve aile fotoğrafçısı",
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
 * Journal article author byline: label + link to the About page, translated.
 *
 * Articles are written in first person throughout but never named the
 * author anywhere on the page itself, so there was nothing connecting the
 * expertise shown in each article back to the About page's credentials.
 *
 * @return array{label:string,url:string}
 */
function enesdogan_author_byline(): array {
	$labels = array(
		'fr' => 'Écrit par Enes Dogan',
		'en' => 'Written by Enes Dogan',
		'tr' => 'Yazan: Enes Dogan',
		'es' => 'Escrito por Enes Dogan',
	);

	$label = $labels[ enesdogan_current_language() ] ?? $labels['fr'];
	$url   = enesdogan_localize_internal_url( home_url( '/a-propos/' ) );

	return array(
		'label' => $label,
		'url'   => $url,
	);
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
		'tiktok'    => 'M16.6 5.82s.51.5 0 0A4.278 4.278 0 0 1 15.54 3h-3.09v12.4a2.592 2.592 0 0 1-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6 0-1.72 1.66-3.01 3.37-2.48V9.66c-3.45-.46-6.47 2.22-6.47 5.64 0 3.33 2.76 5.7 5.69 5.7 3.14 0 5.69-2.55 5.69-5.7V9.01a7.35 7.35 0 0 0 4.3 1.38V7.3s-1.88.09-3.24-1.48z',
		'threads'   => 'M12.186 24h-.007c-3.581-.024-6.334-1.205-8.184-3.509C2.35 18.44 1.5 15.586 1.472 12.01v-.021c.028-3.574.877-6.428 2.523-8.482C5.845 1.205 8.6.024 12.18 0h.014c2.746.02 5.043.725 6.826 2.098 1.677 1.291 2.858 3.13 3.509 5.467l-2.04.569c-1.104-3.96-3.898-5.984-8.304-6.015-2.91.022-5.11.936-6.54 2.717C4.307 6.504 3.616 8.914 3.593 12c.023 3.086.714 5.496 2.052 7.164 1.43 1.781 3.63 2.695 6.54 2.717 2.623-.02 4.358-.616 5.8-1.996 1.647-1.575 1.619-3.51 1.093-4.702-.31-.7-.873-1.283-1.634-1.715-.192 1.352-.622 2.446-1.284 3.257-.886 1.084-2.14 1.685-3.72 1.784-1.202.076-2.362-.203-3.267-.784-1.075-.688-1.7-1.75-1.76-2.988-.117-2.42 1.798-4.16 4.653-4.331.983-.058 1.905-.015 2.756.13-.114-.688-.345-1.24-.687-1.639-.47-.546-1.2-.826-2.171-.83h-.028c-.783 0-1.842.216-2.516 1.242l-1.734-1.19c.905-1.37 2.375-2.126 4.145-2.126h.037c2.972.018 4.744 1.833 4.917 5.026.099.055.196.112.29.171 1.359.85 2.354 2.021 2.876 3.383.723 1.885.788 4.958-1.679 7.28-1.837 1.733-4.058 2.517-7.202 2.539zm1.033-9.907c-.223 0-.451.007-.68.021-1.632.096-2.685.905-2.629 2.017.06 1.199 1.36 1.756 2.609 1.68 1.298-.081 2.775-.611 3.017-3.457-.749-.167-1.554-.261-2.317-.261z',
		'google business profile' => 'M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z',
		'behance'   => 'M16.969 16.927a2.561 2.561 0 0 0 1.901.677 2.501 2.501 0 0 0 1.531-.475c.362-.235.636-.584.779-.99h2.585a5.091 5.091 0 0 1-1.9 2.896 5.292 5.292 0 0 1-3.091.88 5.839 5.839 0 0 1-2.284-.433 4.871 4.871 0 0 1-1.723-1.211 5.657 5.657 0 0 1-1.08-1.874 7.057 7.057 0 0 1-.383-2.393c-.005-.8.129-1.595.396-2.349a5.313 5.313 0 0 1 5.088-3.604 4.87 4.87 0 0 1 2.376.563c.661.362 1.231.87 1.668 1.485a6.2 6.2 0 0 1 .943 2.133c.194.821.263 1.666.205 2.508h-7.699c-.063.79.184 1.574.688 2.187ZM6.947 4.084a8.065 8.065 0 0 1 1.928.198 4.29 4.29 0 0 1 1.49.638c.418.303.748.711.958 1.182.241.579.357 1.203.341 1.83a3.506 3.506 0 0 1-.506 1.961 3.726 3.726 0 0 1-1.503 1.287 3.588 3.588 0 0 1 2.027 1.437c.464.747.697 1.615.67 2.494a4.593 4.593 0 0 1-.423 2.032 3.945 3.945 0 0 1-1.163 1.413 5.114 5.114 0 0 1-1.683.807 7.135 7.135 0 0 1-1.928.259H0V4.084h6.947Zm-.235 12.9c.308.004.616-.029.916-.099a2.18 2.18 0 0 0 .766-.332c.228-.158.411-.371.534-.619.142-.317.208-.663.191-1.009a2.08 2.08 0 0 0-.642-1.715 2.618 2.618 0 0 0-1.696-.505h-3.54v4.279h3.471Zm13.635-5.967a2.13 2.13 0 0 0-1.654-.619 2.336 2.336 0 0 0-1.163.259 2.474 2.474 0 0 0-.738.62 2.359 2.359 0 0 0-.396.792c-.074.239-.12.485-.137.734h4.769a3.239 3.239 0 0 0-.679-1.785l-.002-.001Zm-13.813-.648a2.254 2.254 0 0 0 1.423-.433c.399-.355.607-.88.56-1.413a1.916 1.916 0 0 0-.178-.891 1.298 1.298 0 0 0-.495-.533 1.851 1.851 0 0 0-.711-.274 3.966 3.966 0 0 0-.835-.073H3.241v3.631h3.293v-.014ZM21.62 5.122h-5.976v1.527h5.976V5.122Z',
		'unsplash'  => 'M7.5 6.75V0h9v6.75h-9zm9 3.75H24V24H0V10.5h7.5v6.75h9V10.5z',
	);

	if ( 'instagram' === $key ) {
		// Thin outline instead of the solid glyph — stroke-width 1.5 rather
		// than the usual 2 reads noticeably lighter next to the serif nav.
		echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" '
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
		'<svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="%s"/></svg>',
		esc_attr( $path )
	);
}
