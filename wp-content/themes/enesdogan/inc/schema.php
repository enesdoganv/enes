<?php
/**
 * Structured data.
 *
 * Everything ships as a single `@graph` rather than as separate blocks, and
 * every node carries a stable `@id` so the others can point at it instead of
 * repeating it.
 *
 * That is the whole reason this file exists. The previous implementation was
 * correct JSON-LD but emitted five disconnected scripts, and each one restated
 * the business and the author inline: a service page described its own copy of
 * the studio, an article described its own copy of the person. Google had no
 * way to tell that those were the same studio and the same photographer as the
 * ones on the homepage, so instead of one confident entity it saw a scatter of
 * near-duplicates. Declaring each node once and linking by `@id` is what turns
 * that scatter into the sentence we actually want understood:
 *
 *   Enes Dogan is a photographer, in Paris, who runs this studio.
 *
 * Held in its own file deliberately. If Rank Math (or any other SEO plugin)
 * later takes over the site-wide graph, disabling this one file hands it over
 * cleanly — there is no schema logic scattered through the templates.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Stable node identifiers.
 *
 * Fragments on the site root for site-wide singletons, on the page URL for
 * per-page nodes. Never derived from post IDs — those change between
 * environments and would break every reference on a migration.
 *
 * @param string $fragment Fragment name.
 * @param string $base     Optional base URL; defaults to the site root.
 */
function enesdogan_schema_id( string $fragment, string $base = '' ): string {
	$base = '' !== $base ? $base : enesdogan_schema_root_url();

	return $base . '#' . $fragment;
}

/**
 * The site's canonical root URL, independent of the visitor's language.
 *
 * `home_url()` is filtered by Polylang to the current language's home page,
 * so the site-wide singletons (organization, person, website) would each get
 * a different `@id` per language — the same real-world entity declared under
 * several identifiers, which fragments it for anything consuming the graph.
 * Resolving through the default language keeps one `@id` regardless of which
 * translation a page renders in.
 */
function enesdogan_schema_root_url(): string {
	if ( function_exists( 'pll_home_url' ) && function_exists( 'pll_default_language' ) ) {
		$default = pll_default_language();

		if ( $default ) {
			return pll_home_url( $default );
		}
	}

	return home_url( '/' );
}

/**
 * Social profile URLs that actually point at a profile.
 *
 * A bare `https://instagram.com/` says nothing true about this business —
 * `sameAs` is meant to identify *our* profiles, and pointing it at a network's
 * front page is a claim we cannot support. Seeded placeholders are dropped.
 *
 * @return array<int,string>
 */
function enesdogan_schema_same_as(): array {
	$links = function_exists( 'get_field' ) ? get_field( 'social_links', 'option' ) : array();

	/*
	 * The Wikidata item is the one entry here that is not an editable social
	 * link: it is the canonical entity record (Q141293948, sourced to the INSEE
	 * Sirene registry), and it exists to separate this Paris business from the
	 * identically named studio in Alasehir, Turkey that search engines and AI
	 * assistants otherwise fold into one entity. Wikidata already points back at
	 * this site through P856, so seeding the URL here makes the pair reciprocal,
	 * which is what entity reconciliation actually reads. Kept out of the ACF
	 * field on purpose: it is not a profile a visitor would click, and every
	 * social_links row also renders a footer icon.
	 */
	$out = array( 'https://www.wikidata.org/entity/Q141293948' );

	if ( ! is_array( $links ) ) {
		return $out;
	}

	foreach ( $links as $link ) {
		$url = (string) ( $link['social_url'] ?? '' );

		if ( '' === $url ) {
			continue;
		}

		if ( '' === trim( (string) wp_parse_url( $url, PHP_URL_PATH ), '/' ) ) {
			continue;
		}

		$out[] = $url;
	}

	return $out;
}

/**
 * An attachment as an ImageObject node.
 *
 * @param int    $id       Attachment ID.
 * @param string $size     Image size.
 * @return array<string,mixed>|null
 */
function enesdogan_schema_image( int $id, string $size = 'enesdogan-wide' ): ?array {
	if ( ! $id ) {
		return null;
	}

	$src = wp_get_attachment_image_src( $id, $size );

	if ( ! $src ) {
		return null;
	}

	$node = array(
		'@type'      => 'ImageObject',
		'@id'        => enesdogan_schema_id( 'image', (string) $src[0] ),
		'url'        => $src[0],
		'contentUrl' => $src[0],
		'width'      => (int) $src[1],
		'height'     => (int) $src[2],
	);

	$alt = (string) get_post_meta( $id, '_wp_attachment_image_alt', true );

	if ( '' !== $alt ) {
		$node['caption'] = $alt;
	}

	return $node;
}

/**
 * The photographer.
 *
 * @return array<string,mixed>
 */
function enesdogan_schema_person(): array {
	$field = static fn( string $name ): string =>
		function_exists( 'get_field' ) ? trim( (string) get_field( $name, 'option' ) ) : '';

	$name = $field( 'person_name' ) ?: 'Enes Dogan';

	$node = array(
		'@type'    => 'Person',
		'@id'      => enesdogan_schema_id( 'person' ),
		'name'     => $name,
		'worksFor' => array( '@id' => enesdogan_schema_id( 'organization' ) ),
	);

	$fr_job    = $field( 'person_job_title' );
	$fr_bio    = $field( 'person_bio' );
	$fr_about  = $field( 'person_knows_about' );
	$fr_topics = array_values( array_filter( array_map( 'trim', preg_split( '/\R/', $fr_about ) ?: array() ) ) );

	$i18n = enesdogan_person_schema_i18n( $fr_job, $fr_bio, $fr_topics );

	if ( '' !== $i18n['jobTitle'] ) {
		$node['jobTitle'] = $i18n['jobTitle'];
	}

	if ( '' !== $i18n['bio'] ) {
		$node['description'] = $i18n['bio'];
	}

	if ( ! empty( $i18n['knowsAbout'] ) ) {
		$node['knowsAbout'] = $i18n['knowsAbout'];
	}

	$portrait = function_exists( 'get_field' ) ? (int) get_field( 'person_image', 'option' ) : 0;
	$image    = enesdogan_schema_image( $portrait, 'enesdogan-card' );

	if ( $image ) {
		$node['image'] = $image;
	}

	// The Wikidata item, the Maps place and the LinkedIn company page identify the business; on the Person they declare person and business one entity.
	$same_as = array_values(
		array_filter(
			enesdogan_schema_same_as(),
			static fn( string $url ): bool => ! preg_match( '#wikidata\.org/|google\.[a-z.]+/maps|linkedin\.com/company/#i', $url )
		)
	);

	if ( ! empty( $same_as ) ) {
		$node['sameAs'] = $same_as;
	}

	/*
	 * get_page_by_path() finds the French page by slug and stops there, so all
	 * four languages pointed at /a-propos/. Resolve the translation for the
	 * language actually being rendered.
	 */
	$about_page = get_page_by_path( 'a-propos' );

	if ( $about_page ) {
		$about_id = (int) $about_page->ID;

		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $about_id, enesdogan_current_language() );

			if ( $translated ) {
				$about_id = (int) $translated;
			}
		}

		$node['url'] = (string) get_permalink( $about_id );
	}

	$node['address'] = array(
		'@type'           => 'PostalAddress',
		'streetAddress'   => '39 Av. de la Bourdonnais',
		'postalCode'      => '75007',
		'addressLocality' => 'Paris',
		'addressCountry'  => 'FR',
	);

	return $node;
}

/**
 * The studio.
 *
 * ProfessionalService is a LocalBusiness subtype, so it already carries the
 * local-search properties without inventing a second Organization node.
 *
 * @return array<string,mixed>
 */
function enesdogan_schema_organization(): array {
	$field = static fn( string $name ): string =>
		function_exists( 'get_field' ) ? trim( (string) get_field( $name, 'option' ) ) : '';

	$node = array(
		'@type'       => 'ProfessionalService',
		'@id'         => enesdogan_schema_id( 'organization' ),
		'name'        => get_bloginfo( 'name' ),
		// Not enesdogan_meta_description(): that answers for the current page, so
		// the business entity was being described 211 different ways — on one
		// page as "A dish photographs well in the ninety seconds after plating".
		// The front page's own description is stable per language and actually
		// describes the business.
		'description' => enesdogan_organization_description(),
		'url'         => home_url( '/' ),
		'founder'     => array( '@id' => enesdogan_schema_id( 'person' ) ),
		'employee'    => array( '@id' => enesdogan_schema_id( 'person' ) ),
		'areaServed'  => array(
			'@type' => 'City',
			'name'  => 'Paris',
		),
		'address'     => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '39 Av. de la Bourdonnais',
			'postalCode'      => '75007',
			'addressLocality' => 'Paris',
			'addressCountry'  => 'FR',
		),
		'openingHoursSpecification' => array(
			'@type'     => 'OpeningHoursSpecification',
			'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday' ),
			'opens'     => '06:00',
			'closes'    => '23:00',
		),
	);

	/*
	 * Service-area business: the radius describes where we travel, which is the
	 * honest analogue of a shopfront's location.
	 */
	/*
	 * Coordinates read from the business's own verified Google listing, not
	 * estimated from the address. A GeoCircle without a geoMidpoint is
	 * incomplete, and the business itself carried no geo at all.
	 */
	$node['geo'] = array(
		'@type'     => 'GeoCoordinates',
		'latitude'  => 48.8582815,
		'longitude' => 2.2996132,
	);

	$node['serviceArea'] = array(
		'@type'       => 'GeoCircle',
		'geoMidpoint' => array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => 48.8582815,
			'longitude' => 2.2996132,
		),
		'geoRadius' => '50000',
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '39 Av. de la Bourdonnais',
			'postalCode'      => '75007',
			'addressLocality' => 'Paris',
			'addressCountry'  => 'FR',
		),
	);

	$email = $field( 'contact_email' );
	$phone = $field( 'contact_phone' );

	if ( '' !== $email ) {
		$node['email'] = $email;
	}

	if ( '' !== $phone ) {
		$node['telephone'] = $phone;
	}

	if ( '' !== $email || '' !== $phone ) {
		$contact = array(
			'@type'       => 'ContactPoint',
			'contactType' => 'customer service',
		);

		if ( '' !== $email ) {
			$contact['email'] = $email;
		}

		if ( '' !== $phone ) {
			$contact['telephone'] = $phone;
		}

		if ( function_exists( 'pll_languages_list' ) ) {
			$languages = pll_languages_list();

			if ( ! empty( $languages ) ) {
				$contact['availableLanguage'] = array_values( $languages );
			}
		}

		$node['contactPoint'] = $contact;
	}

	$same_as = enesdogan_schema_same_as();

	if ( ! empty( $same_as ) ) {
		$node['sameAs'] = $same_as;
	}

	if ( function_exists( 'pll_languages_list' ) ) {
		$languages = pll_languages_list();

		if ( ! empty( $languages ) ) {
			$node['knowsLanguage'] = array_values( $languages );
		}
	}

	/*
	 * No aggregateRating here, deliberately. It was emitting 5 stars from 8
	 * reviews on all 211 pages, hand-typed into two options fields, with no
	 * Review node anywhere to source it and no way to keep it honest: the
	 * Google listing had already moved to 10 reviews while the site still
	 * said 8. Google does not surface a rating a business publishes about
	 * itself, so the markup bought nothing and carried a policy risk.
	 *
	 * enesdogan_schema_reviews() below already states this reasoning; that
	 * function's comment and this block had been contradicting each other.
	 * The rating still does its real work on the Google Business Profile,
	 * where the reviews actually live.
	 *
	 * The gbp_rating_value / gbp_review_count option fields are left in
	 * place: they are read by nothing else, and removing an ACF field
	 * definition would take the stored values with it.
	 */

	$logo = enesdogan_schema_image( 0 );
	$icon = ENESDOGAN_DIR . '/assets/icons/icon-512.png';

	if ( is_readable( $icon ) ) {
		$node['logo'] = array(
			'@type'  => 'ImageObject',
			'@id'    => enesdogan_schema_id( 'logo' ),
			'url'    => enesdogan_asset_uri( 'assets/icons/icon-512.png' ),
			'width'  => 512,
			'height' => 512,
		);
	}

	$hero = enesdogan_first_hero_image_url();

	if ( '' !== $hero ) {
		$node['image'] = $hero;
	}

	$catalogue = enesdogan_service_catalogue();

	if ( ! empty( $catalogue['offers'] ) ) {
		$node['hasOfferCatalog'] = array(
			'@type'           => 'OfferCatalog',
			'name'            => __( 'Prestations photographiques', 'enesdogan' ),
			'itemListElement' => $catalogue['offers'],
		);
	}

	if ( '' !== $catalogue['price_range'] ) {
		$node['priceRange'] = $catalogue['price_range'];
	}

	$currency = get_option( 'woocommerce_currency' );

	if ( $currency ) {
		$node['currenciesAccepted'] = $currency;
	}

	return $node;
}

/**
 * The site itself.
 *
 * @return array<string,mixed>
 */
function enesdogan_schema_website(): array {
	return array(
		'@type'          => 'WebSite',
		'@id'            => enesdogan_schema_id( 'website' ),
		'url'            => home_url( '/' ),
		'name'           => get_bloginfo( 'name' ),
		'description'    => enesdogan_site_tagline(),
		'publisher'      => array( '@id' => enesdogan_schema_id( 'organization' ) ),
		'inLanguage'     => get_bloginfo( 'language' ),
		'potentialAction' => array(
			'@type'       => 'SearchAction',
			'target'      => array(
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			),
			'query-input' => 'required name=search_term_string',
		),
	);
}

/**
 * The current page.
 *
 * @return array<string,mixed>
 */
function enesdogan_schema_webpage(): array {
	$url = enesdogan_schema_current_url();

	$node = array(
		'@type'      => 'WebPage',
		'@id'        => enesdogan_schema_id( 'webpage', $url ),
		'url'        => $url,
		'name'       => wp_get_document_title(),
		'isPartOf'   => array( '@id' => enesdogan_schema_id( 'website' ) ),
		'about'      => array( '@id' => enesdogan_schema_id( 'organization' ) ),
		'inLanguage' => get_bloginfo( 'language' ),
	);

	$description = enesdogan_meta_description();

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	if ( is_singular() ) {
		$node['datePublished'] = get_the_date( DATE_W3C );
		$node['dateModified']  = get_the_modified_date( DATE_W3C );
	}

	$image = enesdogan_schema_image( enesdogan_share_image_id() );

	if ( $image ) {
		$node['primaryImageOfPage'] = array( '@id' => $image['@id'] );
	}

	/*
	 * Only claim a breadcrumb when the graph will actually carry one. The
	 * BreadcrumbList below is emitted on the same "more than one crumb" test;
	 * referencing it unconditionally left Google resolving an @id to nothing
	 * and reporting "missing itemListElement" against the page.
	 */
	if ( ! is_front_page() && count( enesdogan_breadcrumbs() ) > 1 ) {
		$node['breadcrumb'] = array( '@id' => enesdogan_schema_id( 'breadcrumb', $url ) );
	}

	/*
	 * Speakable: only the intro lede and FAQ answers are short, self-contained,
	 * factual passages fit for a voice assistant to read aloud verbatim. Other
	 * page regions (pricing cards, galleries) don't make sense spoken out of
	 * context, so they're left out rather than over-declaring the whole page.
	 */
	$node['speakable'] = array(
		'@type'      => 'SpeakableSpecification',
		'cssSelector' => array( '.page-intro__body', '.faq__answer' ),
	);

	return $node;
}

/**
 * Canonical URL of the view being rendered.
 */
function enesdogan_schema_current_url(): string {
	if ( is_singular() ) {
		return (string) get_permalink();
	}

	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );

		return $posts_page ? (string) get_permalink( $posts_page ) : home_url( '/' );
	}

	return home_url( '/' );
}

/**
 * Testimonials as Review nodes.
 *
 * No AggregateRating: Google does not surface self-serving ratings for a
 * LocalBusiness, so a star average here would be decoration at best and a
 * structured-data flag at worst. The reviews still earn their place by
 * describing the business in someone else's words.
 *
 * @return array<int,array<string,mixed>>
 */
function enesdogan_schema_reviews(): array {
	$posts = get_posts(
		array(
			'post_type'      => 'enesdogan_kudos',
			'posts_per_page' => 6,
			'post_status'    => 'publish',
			/*
			 * Sample testimonials are excluded, not merely deprioritised.
			 * The seeded ones are invented copy standing in for a design block;
			 * emitting them as Review turns placeholder prose into a
			 * machine-readable claim that real people said these things. In
			 * France that is a pratique commerciale trompeuse under the Code de
			 * la consommation, and it breaches Google's review policy besides.
			 * The block still renders on the page as a layout placeholder —
			 * only the structured-data claim is withheld until the words are
			 * genuinely someone's.
			 */
			'meta_query'     => array(
				array(
					'key'     => '_enesdogan_sample',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	$reviews = array();

	foreach ( $posts as $index => $post ) {
		$body = trim( wp_strip_all_tags( (string) $post->post_content ) );

		if ( '' === $body ) {
			continue;
		}

		$author = function_exists( 'get_field' )
			? trim( (string) get_field( 'kudos_author', $post->ID ) )
			: '';

		$reviews[] = array(
			'@type'        => 'Review',
			'@id'          => enesdogan_schema_id( 'review-' . ( $index + 1 ) ),
			'reviewBody'   => $body,
			'author'       => array(
				'@type' => 'Person',
				'name'  => '' !== $author ? $author : get_the_title( $post ),
			),
			'itemReviewed' => array( '@id' => enesdogan_schema_id( 'organization' ) ),
		);
	}

	return $reviews;
}

/**
 * A location page's landmark, and the service delivered there.
 *
 * The Place node is what makes a landmark page more than prose: it names the
 * spot, sits it inside Paris, and attaches it to the studio's service. Without
 * it Google reads five near-identical pages; with it, five places one
 * photographer works.
 *
 * @param array<int,array<string,mixed>> $nodes Graph nodes.
 * @param string                         $url   Canonical URL of the view.
 * @return array<int,array<string,mixed>>
 */
function enesdogan_location_schema( array $nodes, string $url ): array {
	if ( ! is_page_template( 'templates/page-location.php' ) || ! function_exists( 'get_field' ) ) {
		return $nodes;
	}

	$id   = (int) get_the_ID();
	$name = trim( (string) get_field( 'location_name', $id ) );

	if ( '' === $name ) {
		$name = get_the_title();
	}

	$place = array(
		'@type'             => 'Place',
		'@id'               => enesdogan_schema_id( 'place', $url ),
		'name'              => $name,
		'url'               => $url,
		'containedInPlace'  => array(
			'@type'   => 'City',
			'name'    => 'Paris',
			'address' => array(
				'@type'          => 'PostalAddress',
				'addressCountry' => 'FR',
			),
		),
	);

	$intro = trim( wp_strip_all_tags( (string) get_field( 'location_intro', $id ) ) );

	if ( '' !== $intro ) {
		$place['description'] = trim( wp_html_excerpt( $intro, 300, '…' ) );
	}

	$nodes[] = $place;

	/*
	 * The service as delivered at this place. A separate node from the hub's
	 * Service so the landmark is what `areaServed` points at, but the provider
	 * is still the one studio declared in the graph.
	 */
	$service = (int) get_field( 'location_service', $id );

	if ( $service ) {
		$nodes[] = array(
			'@type'            => 'Service',
			'@id'              => enesdogan_schema_id( 'service', $url ),
			'name'             => sprintf(
				/* translators: 1: service name, 2: place name. */
				__( '%1$s — %2$s', 'enesdogan' ),
				get_the_title( $service ),
				$name
			),
			'serviceType'      => get_the_title( $service ),
			'url'              => $url,
			'provider'         => array( '@id' => enesdogan_schema_id( 'organization' ) ),
			'areaServed'       => array( '@id' => enesdogan_schema_id( 'place', $url ) ),
			'mainEntityOfPage' => array( '@id' => enesdogan_schema_id( 'webpage', $url ) ),
		);
	}

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_location_schema', 10, 2 );

/**
 * Offer/PriceSpecification nodes for the canonical pricing hub (/tarifs/ and
 * its translations).
 *
 * Reuses the same French service-page IDs the rest of the schema keys off,
 * resolving each to the language actually being rendered so the name and URL
 * in the offer match the page it sits on, while the price itself is read
 * straight from the French copy's `starting_price` — the same field every
 * language copy already shares (see enesdogan_service_catalogue()).
 *
 * @param array<int,array<string,mixed>> $nodes Extra graph nodes.
 * @param string                         $url   Canonical URL of the view.
 * @return array<int,array<string,mixed>>
 */
function enesdogan_pricing_hub_schema( array $nodes, string $url ): array {
	if ( ! is_page( array( 2685, 2686, 2687, 2688 ) ) || ! function_exists( 'get_field' ) ) {
		return $nodes;
	}

	$service_ids = array( 91, 87, 86, 90, 2526, 88, 1783, 89 );
	$lang        = enesdogan_current_language();
	$offers      = array();

	foreach ( $service_ids as $fr_id ) {
		$id = $fr_id;

		if ( function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $fr_id, $lang );

			if ( $translated ) {
				$id = (int) $translated;
			}
		}

		$offer = array(
			'@type'       => 'Offer',
			'url'         => (string) get_permalink( $id ),
			'itemOffered' => array(
				'@type' => 'Service',
				'name'  => get_the_title( $id ),
			),
		);

		$has_price = (bool) get_field( 'has_price', $fr_id );
		$price     = (float) get_field( 'starting_price', $fr_id );

		if ( $has_price && $price > 0 ) {
			$offer['price']              = (string) $price;
			$offer['priceCurrency']      = 'EUR';
			$offer['priceSpecification'] = array(
				'@type'         => 'PriceSpecification',
				'price'         => (string) $price,
				'priceCurrency' => 'EUR',
			);
		}

		$offers[] = $offer;
	}

	$nodes[] = array(
		'@type'           => 'OfferCatalog',
		'@id'             => enesdogan_schema_id( 'pricing-catalog', $url ),
		'name'            => get_the_title(),
		'url'             => $url,
		'itemListElement' => $offers,
	);

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_pricing_hub_schema', 10, 2 );

/**
 * One description for the business, per language.
 *
 * The front page carries a hand-written description of the studio in each
 * language, which is exactly what the organization node wants: stable across
 * every page of that language, and about the business rather than about
 * whatever page happens to be rendering.
 */
function enesdogan_organization_description(): string {
	$front_id = (int) get_option( 'page_on_front' );

	if ( $front_id && function_exists( 'pll_get_post' ) ) {
		$translated = pll_get_post( $front_id, enesdogan_current_language() );

		if ( $translated ) {
			$front_id = (int) $translated;
		}
	}

	if ( $front_id && function_exists( 'get_field' ) ) {
		$text = trim( (string) get_field( 'seo_description', $front_id ) );

		if ( '' !== $text ) {
			return $text;
		}
	}

	return enesdogan_meta_description();
}

/**
 * Assemble and print the graph.
 */
function enesdogan_schema_graph(): void {
	if ( is_404() || is_search() ) {
		return;
	}

	$url   = enesdogan_schema_current_url();
	$graph = array(
		enesdogan_schema_website(),
		enesdogan_schema_organization(),
		enesdogan_schema_person(),
		enesdogan_schema_webpage(),
	);

	// The page's own image, declared once so WebPage can reference it.
	$image = enesdogan_schema_image( enesdogan_share_image_id() );

	if ( $image ) {
		$graph[] = $image;
	}

	if ( ! is_front_page() ) {
		$crumbs = enesdogan_breadcrumbs();

		if ( count( $crumbs ) > 1 ) {
			$items = array();

			foreach ( array_values( $crumbs ) as $position => $crumb ) {
				$item = array(
					'@type'    => 'ListItem',
					'position' => $position + 1,
					'name'     => $crumb['name'],
				);

				if ( ! empty( $crumb['url'] ) ) {
					$item['item'] = $crumb['url'];
				}

				$items[] = $item;
			}

			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'@id'             => enesdogan_schema_id( 'breadcrumb', $url ),
				'itemListElement' => $items,
			);
		}
	}

	if ( is_front_page() ) {
		foreach ( enesdogan_schema_reviews() as $review ) {
			$graph[] = $review;
		}
	}

	/**
	 * Page-type nodes contributed elsewhere — Service, FAQPage, Article.
	 *
	 * @param array<int,array<string,mixed>> $nodes Extra graph nodes.
	 * @param string                         $url   Canonical URL of the view.
	 */
	$extra = apply_filters( 'enesdogan_schema_nodes', array(), $url );

	foreach ( $extra as $node ) {
		if ( is_array( $node ) && ! empty( $node ) ) {
			$graph[] = $node;
		}
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode(
			array(
				'@context' => 'https://schema.org',
				'@graph'   => $graph,
			),
			JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE
		)
	);
}
add_action( 'wp_head', 'enesdogan_schema_graph', 20 );

/**
 * Suppress Rank Math's own JSON-LD output.
 *
 * Rank Math (now Pro) generates its own Organization/WebSite/WebPage/Person
 * graph with the same @id fragments this file uses (#organization, #website,
 * #webpage) but thinner data — no address, no service catalogue, no phone.
 * Two competing @graph blocks sharing the same @id values is invalid JSON-LD;
 * this theme's hand-built graph is the single source of truth, so Rank Math's
 * copy is dropped entirely rather than left to fight it. Everything else
 * Rank Math does (sitemap, redirections, 404 monitor, link suggestions) is
 * unaffected — only its schema module is silenced.
 */
add_filter( 'rank_math/json_ld', '__return_empty_array', PHP_INT_MAX );
