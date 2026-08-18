<?php
/**
 * SEO: per-page meta title, description, canonical, Open Graph, JSON-LD.
 *
 * Every value is derived from the page's own content. There is no site-wide
 * default description — if an editor leaves the field empty we fall back to
 * the page's own excerpt or intro, never to a generic sentence.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Resolve the meta description for the current view.
 */
function enesdogan_meta_description(): string {
	if ( is_singular() ) {
		$id     = get_queried_object_id();
		$custom = function_exists( 'get_field' ) ? (string) get_field( 'seo_description', $id ) : '';

		if ( '' !== trim( $custom ) ) {
			return $custom;
		}

		$excerpt = has_excerpt( $id )
			? get_the_excerpt( $id )
			: wp_strip_all_tags( (string) get_post_field( 'post_content', $id ) );

		// Service and sector pages keep their prose in an ACF field.
		if ( '' === trim( $excerpt ) && function_exists( 'get_field' ) ) {
			$excerpt = wp_strip_all_tags( (string) get_field( 'page_intro', $id ) );
		}

		return trim( wp_html_excerpt( $excerpt, 155, '…' ) );
	}

	if ( is_category() || is_tag() || is_tax() ) {
		return trim( wp_strip_all_tags( (string) term_description() ) );
	}

	if ( is_home() ) {
		$blog_id = (int) get_option( 'page_for_posts' );

		if ( $blog_id ) {
			return trim( wp_html_excerpt( wp_strip_all_tags( (string) get_post_field( 'post_content', $blog_id ) ), 155, '…' ) );
		}
	}

	return '';
}

/**
 * Resolve the social share image ID.
 */
function enesdogan_share_image_id(): int {
	if ( ! is_singular() ) {
		return 0;
	}

	$id = get_queried_object_id();

	if ( function_exists( 'get_field' ) ) {
		$custom = (int) get_field( 'seo_image', $id );

		if ( $custom ) {
			return $custom;
		}
	}

	if ( has_post_thumbnail( $id ) ) {
		return (int) get_post_thumbnail_id( $id );
	}

	// Fall back to the first hero slide on pages that lead with a slideshow.
	if ( function_exists( 'get_field' ) ) {
		foreach ( array( 'hero_slides', 'page_slides' ) as $field ) {
			$slides = get_field( $field, $id );

			if ( is_array( $slides ) && ! empty( $slides ) ) {
				$first = reset( $slides );
				$key   = $field . '_image';

				if ( ! empty( $first[ $key ] ) ) {
					return (int) $first[ $key ];
				}
			}
		}
	}

	return 0;
}

/**
 * Override the document title with the per-page meta title when set.
 *
 * @param array<string,string> $parts Title parts.
 * @return array<string,string>
 */
function enesdogan_document_title( array $parts ): array {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return $parts;
	}

	$custom = trim( (string) get_field( 'seo_title', get_queried_object_id() ) );

	if ( '' === $custom ) {
		return $parts;
	}

	// A hand-written meta title is complete on its own.
	return array( 'title' => $custom );
}
add_filter( 'document_title_parts', 'enesdogan_document_title' );

/**
 * Output meta description, canonical and Open Graph tags.
 */
function enesdogan_meta_tags(): void {
	$description = enesdogan_meta_description();
	$title       = wp_get_document_title();
	$image_id    = enesdogan_share_image_id();

	if ( '' !== $description ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
	}

	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );

	if ( '' !== $description ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( is_singular() ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( (string) get_permalink() ) );
	}

	if ( $image_id ) {
		$src = wp_get_attachment_image_src( $image_id, 'enesdogan-wide' );

		if ( $src ) {
			printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $src[0] ) );
			printf( '<meta property="og:image:width" content="%d">' . "\n", (int) $src[1] );
			printf( '<meta property="og:image:height" content="%d">' . "\n", (int) $src[2] );

			$alt = (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true );

			if ( '' !== $alt ) {
				printf( '<meta property="og:image:alt" content="%s">' . "\n", esc_attr( $alt ) );
			}
		}
	}

	/*
	 * Twitter reads the og: tags as a fallback, but only when the twitter: ones
	 * are absent entirely — a partial set is worse than none, because the card
	 * validator stops looking once it finds the namespace. Emit the full set.
	 */
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image_id ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $title ) );

	if ( '' !== $description ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $description ) );
	}

	if ( $image_id ) {
		$twitter_src = wp_get_attachment_image_src( $image_id, 'enesdogan-wide' );

		if ( $twitter_src ) {
			printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $twitter_src[0] ) );

			$twitter_alt = (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true );

			if ( '' !== $twitter_alt ) {
				printf( '<meta name="twitter:image:alt" content="%s">' . "\n", esc_attr( $twitter_alt ) );
			}
		}
	}
}
add_action( 'wp_head', 'enesdogan_meta_tags', 2 );

/**
 * Canonical URL for the views core does not cover.
 *
 * Core's `rel_canonical()` only runs on `is_singular()`, so the posts index —
 * a static page assigned as `page_for_posts` but queried as an archive — and
 * every term archive shipped with no canonical at all. Paginated pages point at
 * themselves rather than at page one, which is Google's current guidance: page
 * two is its own document, not a duplicate of page one.
 */
function enesdogan_canonical(): void {
	if ( is_singular() || is_404() || is_search() ) {
		return; // Core handles the first; the rest are noindexed.
	}

	$canonical = '';

	if ( is_home() ) {
		$posts_page = (int) get_option( 'page_for_posts' );
		$canonical  = $posts_page ? (string) get_permalink( $posts_page ) : home_url( '/' );
	} elseif ( is_front_page() ) {
		$canonical = home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$term = get_queried_object();

		if ( $term instanceof WP_Term ) {
			$link = get_term_link( $term );

			if ( ! is_wp_error( $link ) ) {
				$canonical = $link;
			}
		}
	} elseif ( is_post_type_archive() ) {
		$canonical = (string) get_post_type_archive_link( (string) get_query_var( 'post_type' ) );
	}

	if ( '' === $canonical ) {
		return;
	}

	$page = (int) get_query_var( 'paged' );

	if ( $page > 1 ) {
		$canonical = trailingslashit( $canonical ) . 'page/' . $page . '/';
	}

	printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $canonical ) );
}
add_action( 'wp_head', 'enesdogan_canonical', 3 );

/**
 * Robots directives.
 *
 * WordPress emits nothing by default beyond its own `noindex` for a few private
 * views, which left the commerce funnel, the search results and the thin
 * taxonomy archives all indexable. Those pages carry no organic value and split
 * crawl budget across near-duplicate content.
 *
 * Kept as a filter on core's `wp_robots` so it composes with anything a plugin
 * adds later rather than racing it for the same meta tag.
 *
 * @param array<string,mixed> $robots Robots directives.
 * @return array<string,mixed>
 */
function enesdogan_robots( array $robots ): array {
	$noindex = false;

	// Search results and paginated archives beyond the first page.
	if ( is_search() || is_404() ) {
		$noindex = true;
	}

	// Author archives: a single-photographer site has no use for them.
	if ( is_author() || is_date() ) {
		$noindex = true;
	}

	/*
	 * The commerce funnel. Cart and checkout are per-session and account pages
	 * are private; none of them should ever appear in a result page.
	 */
	if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
		$noindex = true;
	}

	if ( $noindex ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = false; // Still let equity flow back out of the page.

		unset( $robots['index'] );

		return $robots;
	}

	$robots['index']             = true;
	$robots['follow']            = true;
	$robots['max-image-preview'] = 'large'; // Photography site: large previews matter.
	$robots['max-snippet']       = -1;
	$robots['max-video-preview'] = -1;

	return $robots;
}
add_filter( 'wp_robots', 'enesdogan_robots' );

/**
 * LocalBusiness structured data — a Paris-based photography studio.
 */
/**
 * Absolute URL of the first homepage hero image, for the business schema.
 */
function enesdogan_first_hero_image_url(): string {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$slides = get_field( 'hero_slides', (int) get_option( 'page_on_front' ) );

	if ( ! is_array( $slides ) || empty( $slides ) ) {
		return '';
	}

	$first = reset( $slides );
	$id    = (int) ( $first['hero_slides_image'] ?? 0 );

	return $id ? (string) wp_get_attachment_image_url( $id, 'large' ) : '';
}

/**
 * The service pages as schema offers, plus the real price range across them.
 *
 * Prices come from each page's own `starting_price`, so the range never claims
 * a figure that is not published somewhere on the site. Pages priced on request
 * still appear in the catalogue, just without an offer price.
 *
 * @return array{offers:array<int,array<string,mixed>>,price_range:string}
 */
function enesdogan_service_catalogue(): array {
	$hub = function_exists( 'get_field' ) ? (int) get_field( 'services_hub_page', 'option' ) : 0;

	if ( ! $hub ) {
		return array(
			'offers'      => array(),
			'price_range' => '',
		);
	}

	$pages  = get_pages(
		array(
			'parent'      => $hub,
			'sort_column' => 'menu_order,post_title',
			'number'      => 12,
		)
	);
	$offers = array();
	$prices = array();

	foreach ( $pages as $page ) {
		$offer = array(
			'@type'       => 'Offer',
			'url'         => (string) get_permalink( $page ),
			'itemOffered' => array(
				'@type' => 'Service',
				'name'  => get_the_title( $page ),
			),
		);

		$has_price = function_exists( 'get_field' ) ? (bool) get_field( 'has_price', $page->ID ) : false;
		$price     = function_exists( 'get_field' ) ? (float) get_field( 'starting_price', $page->ID ) : 0.0;

		if ( $has_price && $price > 0 ) {
			$offer['price']         = (string) $price;
			$offer['priceCurrency'] = 'EUR';
			$prices[]               = $price;
		}

		$offers[] = $offer;
	}

	$range = '';

	if ( ! empty( $prices ) ) {
		$range = sprintf( '%d €–%d €', (int) min( $prices ), (int) max( $prices ) );
	}

	return array(
		'offers'      => $offers,
		'price_range' => $range,
	);
}


/**
 * Keep the non-public testimonial type out of sitemaps entirely.
 *
 * @param array<string,mixed> $post_types Sitemap post types.
 * @return array<string,mixed>
 */
function enesdogan_sitemap_post_types( array $post_types ): array {
	unset( $post_types['enesdogan_kudos'] );

	return $post_types;
}
add_filter( 'wp_sitemaps_post_types', 'enesdogan_sitemap_post_types' );

/* ---------------------------------------------------------------------------
 * Structured data
 *
 * Beyond the LocalBusiness block above, each page type gets the schema Google
 * actually uses for rich results: Service for the six categories, Article for
 * journal posts, FAQPage where a page has real questions, and a BreadcrumbList
 * everywhere so the SERP shows the section path rather than a bare URL.
 * ------------------------------------------------------------------------- */

/**
 * Emit a JSON-LD block.
 *
 * @param array<string,mixed> $data Schema payload.
 */
function enesdogan_json_ld_block( array $data ): void {
	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}

/**
 * Breadcrumb trail for the current page, as an ordered list of name/url pairs.
 *
 * @return array<int,array{name:string,url:string}>
 */
function enesdogan_breadcrumbs(): array {
	if ( is_front_page() ) {
		return array();
	}

	$trail = array(
		array(
			'name' => __( 'Accueil', 'enesdogan' ),
			'url'  => home_url( '/' ),
		),
	);

	if ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );

		if ( $blog ) {
			$trail[] = array( 'name' => get_the_title( $blog ), 'url' => (string) get_permalink( $blog ) );
		}

		$trail[] = array( 'name' => get_the_title(), 'url' => (string) get_permalink() );

		return $trail;
	}

	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_the_ID() ) ) as $ancestor ) {
			$trail[] = array(
				'name' => get_the_title( $ancestor ),
				'url'  => (string) get_permalink( $ancestor ),
			);
		}

		$trail[] = array( 'name' => get_the_title(), 'url' => (string) get_permalink() );
	}

	/*
	 * The Journal archive itself: WordPress treats the posts page as
	 * is_home(), not is_page(), so it falls through both branches above and
	 * was left with only "Accueil" — a single-item trail the schema graph
	 * then silently dropped, leaving webpage.breadcrumb pointing at a
	 * BreadcrumbList that was never emitted.
	 */
	if ( is_home() ) {
		$blog = (int) get_option( 'page_for_posts' );

		if ( $blog ) {
			$trail[] = array( 'name' => get_the_title( $blog ), 'url' => (string) get_permalink( $blog ) );
		}
	}

	return $trail;
}


/**
 * Service schema on the six service hubs and four business sectors.
 */
function enesdogan_service_schema( array $nodes, string $url ): array {
	if ( ! is_page_template( array( 'templates/page-service.php', 'templates/page-sector.php' ) ) ) {
		return $nodes;
	}

	$id   = (int) get_the_ID();
	$cta  = enesdogan_service_cta( $id );
	$desc = wp_strip_all_tags( (string) get_field( 'page_intro', $id ) );

	$data = array(
		'@type'            => 'Service',
		'@id'              => enesdogan_schema_id( 'service', $url ),
		'name'             => get_the_title(),
		'serviceType'      => get_the_title(),
		'description'      => trim( wp_html_excerpt( $desc, 300, '…' ) ),
		'url'              => (string) get_permalink(),
		'areaServed'       => array( '@type' => 'City', 'name' => 'Paris' ),
		// A reference, not a copy: the studio is declared once, in the graph.
		'provider'         => array( '@id' => enesdogan_schema_id( 'organization' ) ),
		'mainEntityOfPage' => array( '@id' => enesdogan_schema_id( 'webpage', $url ) ),
	);

	// Only advertise a price where one genuinely exists.
	if ( ! $cta['is_quote'] ) {
		$amount = (float) get_field( 'starting_price', $id );

		if ( $amount > 0 ) {
			$data['offers'] = array(
				'@type'         => 'Offer',
				'price'         => $amount,
				'priceCurrency' => 'EUR',
				'url'           => $cta['url'],
				'availability'  => 'https://schema.org/InStock',
			);
		}
	}

	$nodes[] = $data;

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_service_schema', 10, 2 );

/**
 * FAQPage schema wherever a page carries real questions.
 */
function enesdogan_faq_schema( array $nodes, string $url ): array {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return $nodes;
	}

	$rows = get_field( 'page_faq', get_the_ID() );

	if ( ! is_array( $rows ) || empty( $rows ) ) {
		return $nodes;
	}

	$questions = array();

	foreach ( $rows as $row ) {
		$q = trim( (string) ( $row['faq_question'] ?? '' ) );
		$a = trim( wp_strip_all_tags( (string) ( $row['faq_answer'] ?? '' ) ) );

		if ( '' === $q || '' === $a ) {
			continue;
		}

		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $q,
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
		);
	}

	if ( empty( $questions ) ) {
		return $nodes;
	}

	$nodes[] = array(
		'@type'      => 'FAQPage',
		'@id'        => enesdogan_schema_id( 'faq', $url ),
		'mainEntity' => $questions,
	);

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_faq_schema', 10, 2 );

/**
 * Article schema on journal posts.
 */
function enesdogan_article_schema( array $nodes, string $url ): array {
	if ( ! is_singular( 'post' ) ) {
		return $nodes;
	}

	$image_id = enesdogan_share_image_id();
	$src      = $image_id ? wp_get_attachment_image_src( $image_id, 'enesdogan-wide' ) : null;

	$data = array(
		'@type'            => 'Article',
		'@id'              => enesdogan_schema_id( 'article', $url ),
		'headline'         => wp_html_excerpt( get_the_title(), 110, '' ),
		'description'      => enesdogan_meta_description(),
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		'inLanguage'       => get_locale(),
		'mainEntityOfPage' => array( '@id' => enesdogan_schema_id( 'webpage', $url ) ),
		'isPartOf'         => array( '@id' => enesdogan_schema_id( 'webpage', $url ) ),
		// References, not inline copies — the person and studio live in the graph.
		'author'           => array( '@id' => enesdogan_schema_id( 'person' ) ),
		'publisher'        => array( '@id' => enesdogan_schema_id( 'organization' ) ),
	);

	if ( $src ) {
		$data['image'] = $src[0];
	}

	$nodes[] = $data;

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_article_schema', 10, 2 );

/**
 * Include images in the sitemap so the photography itself is indexable.
 *
 * @param array<string,mixed> $entry Sitemap entry.
 * @param WP_Post             $post  Post object.
 * @return array<string,mixed>
 */
function enesdogan_sitemap_images( array $entry, $post ): array {
	if ( ! $post instanceof WP_Post || ! has_post_thumbnail( $post ) ) {
		return $entry;
	}

	$src = wp_get_attachment_image_src( (int) get_post_thumbnail_id( $post ), 'enesdogan-wide' );

	if ( $src ) {
		$entry['image'] = $src[0];
	}

	return $entry;
}
add_filter( 'wp_sitemaps_posts_entry', 'enesdogan_sitemap_images', 10, 2 );
