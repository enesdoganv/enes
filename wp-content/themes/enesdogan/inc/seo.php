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

	printf( '<meta name="twitter:card" content="%s">' . "\n", $image_id ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'enesdogan_meta_tags', 2 );

/**
 * LocalBusiness structured data — a Paris-based photography studio.
 */
function enesdogan_json_ld(): void {
	if ( ! is_front_page() ) {
		return;
	}

	$email = function_exists( 'get_field' ) ? (string) get_field( 'contact_email', 'option' ) : '';
	$phone = function_exists( 'get_field' ) ? (string) get_field( 'contact_phone', 'option' ) : '';

	$data = array(
		'@context'    => 'https://schema.org',
		'@type'       => 'ProfessionalService',
		'name'        => get_bloginfo( 'name' ),
		'description' => enesdogan_meta_description(),
		'url'         => home_url( '/' ),
		'areaServed'  => 'Paris, France',
		'address'     => array(
			'@type'           => 'PostalAddress',
			'addressLocality' => 'Paris',
			'addressCountry'  => 'FR',
		),
	);

	if ( '' !== $email ) {
		$data['email'] = $email;
	}

	if ( '' !== $phone ) {
		$data['telephone'] = $phone;
	}

	printf(
		'<script type="application/ld+json">%s</script>' . "\n",
		wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE )
	);
}
add_action( 'wp_head', 'enesdogan_json_ld', 20 );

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

	return $trail;
}

/**
 * BreadcrumbList schema.
 */
function enesdogan_breadcrumb_schema(): void {
	$trail = enesdogan_breadcrumbs();

	if ( count( $trail ) < 2 ) {
		return;
	}

	$items = array();

	foreach ( $trail as $i => $crumb ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => $i + 1,
			'name'     => $crumb['name'],
			'item'     => $crumb['url'],
		);
	}

	enesdogan_json_ld_block(
		array(
			'@context'        => 'https://schema.org',
			'@type'           => 'BreadcrumbList',
			'itemListElement' => $items,
		)
	);
}
add_action( 'wp_head', 'enesdogan_breadcrumb_schema', 21 );

/**
 * Service schema on the six service hubs and four business sectors.
 */
function enesdogan_service_schema(): void {
	if ( ! is_page_template( array( 'templates/page-service.php', 'templates/page-sector.php' ) ) ) {
		return;
	}

	$id   = (int) get_the_ID();
	$cta  = enesdogan_service_cta( $id );
	$desc = wp_strip_all_tags( (string) get_field( 'page_intro', $id ) );

	$data = array(
		'@context'      => 'https://schema.org',
		'@type'         => 'Service',
		'name'          => get_the_title(),
		'serviceType'   => get_the_title(),
		'description'   => trim( wp_html_excerpt( $desc, 300, '…' ) ),
		'url'           => (string) get_permalink(),
		'areaServed'    => array( '@type' => 'City', 'name' => 'Paris' ),
		'provider'      => array(
			'@type' => 'ProfessionalService',
			'name'  => get_bloginfo( 'name' ),
			'url'   => home_url( '/' ),
		),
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

	enesdogan_json_ld_block( $data );
}
add_action( 'wp_head', 'enesdogan_service_schema', 22 );

/**
 * FAQPage schema wherever a page carries real questions.
 */
function enesdogan_faq_schema(): void {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return;
	}

	$rows = get_field( 'page_faq', get_the_ID() );

	if ( ! is_array( $rows ) || empty( $rows ) ) {
		return;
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
		return;
	}

	enesdogan_json_ld_block(
		array(
			'@context'   => 'https://schema.org',
			'@type'      => 'FAQPage',
			'mainEntity' => $questions,
		)
	);
}
add_action( 'wp_head', 'enesdogan_faq_schema', 23 );

/**
 * Article schema on journal posts.
 */
function enesdogan_article_schema(): void {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$image_id = enesdogan_share_image_id();
	$src      = $image_id ? wp_get_attachment_image_src( $image_id, 'enesdogan-wide' ) : null;

	$data = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => wp_html_excerpt( get_the_title(), 110, '' ),
		'description'      => enesdogan_meta_description(),
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		'inLanguage'       => get_locale(),
		'mainEntityOfPage' => array( '@type' => 'WebPage', '@id' => (string) get_permalink() ),
		'author'           => array( '@type' => 'Person', 'name' => 'Enes Dogan' ),
		'publisher'        => array( '@type' => 'Organization', 'name' => get_bloginfo( 'name' ) ),
	);

	if ( $src ) {
		$data['image'] = $src[0];
	}

	enesdogan_json_ld_block( $data );
}
add_action( 'wp_head', 'enesdogan_article_schema', 24 );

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
