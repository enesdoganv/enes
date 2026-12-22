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
 * Rank Math's canonical for the front page falls back to the raw site URL,
 * which is always the default-language (French) homepage. On translated
 * front pages (/en/, /tr/, /es/) that produces a canonical pointing at the
 * French homepage instead of the page itself. The queried object is already
 * resolved to the correct per-language front page by Polylang, so use that.
 */
add_filter(
	'rank_math/frontend/canonical',
	static function ( $canonical ) {
		if ( is_front_page() ) {
			$front_id = (int) get_queried_object_id();

			if ( $front_id ) {
				return get_permalink( $front_id );
			}
		}

		return $canonical;
	}
);

/**
 * Rank Math 1.0.280's Polylang integration (fix_home_canonical) appends the
 * language path to every is_home() canonical, so the translated posts pages
 * pointed at /en/journal/en/, /tr/gunluk/page/2/tr/ and so on, all 404s.
 * Strip that duplicated suffix. The French index has no language path and
 * is left alone. (enesdogan-posts-page-canonical, 2026-11-02)
 */
add_filter(
	'rank_math/frontend/canonical',
	static function ( $canonical ) {
		if ( ! is_home() || ! function_exists( 'pll_home_url' ) ) {
			return $canonical;
		}

		$canonical = (string) $canonical;
		$path      = ltrim( (string) wp_parse_url( pll_home_url( pll_current_language() ), PHP_URL_PATH ), '/' );

		if ( '' !== $path && str_ends_with( $canonical, '/' . $path ) ) {
			return substr( $canonical, 0, -strlen( $path ) );
		}

		return $canonical;
	},
	20
);

/**
 * The page behind an archive view.
 *
 * WordPress treats the shop and the posts page as archives, not singular
 * views, so anything reading the current post comes up empty on them — even
 * though both are backed by a real page carrying real fields. Read twice now:
 * once for the description, once for og:url.
 */
function enesdogan_archive_page_id(): int {
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		return function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	}

	if ( is_home() ) {
		return (int) get_option( 'page_for_posts' );
	}

	return 0;
}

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

	/*
	 * The shop and the posts page are archives, not singular views, so the
	 * branch above never ran for them and they shipped with no description at
	 * all — even though both have a page behind them carrying the field.
	 * Resolve that page and read it the same way a singular view would.
	 */
	$archive_id = enesdogan_archive_page_id();

	if ( $archive_id > 0 ) {
		$custom = function_exists( 'get_field' ) ? (string) get_field( 'seo_description', $archive_id ) : '';

		if ( '' !== trim( $custom ) ) {
			return $custom;
		}

		return trim( wp_html_excerpt( wp_strip_all_tags( (string) get_post_field( 'post_content', $archive_id ) ), 155, '…' ) );
	}

	return '';
}

/**
 * Resolve the social share image ID.
 */
function enesdogan_share_image_id(): int {
	if ( is_singular() ) {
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
	}

	/*
	 * Last resort: a site-wide default share image, only reached when none
	 * of the page-specific sources above produced anything. This also
	 * covers non-singular views (e.g. the Journal index) which have no
	 * seo_image/featured image/hero slide of their own to check.
	 *
	 * Delivery pages (private, per-client links) get the studio logo
	 * instead — a client-facing photo of the photographer had no
	 * relevance there and confused a client who received a delivery link.
	 */
	if ( is_singular( 'enesdogan_delivery' ) ) {
		return (int) get_field( 'og_logo_image', 'option' );
	}

	if ( function_exists( 'get_field' ) ) {
		$default = (int) get_field( 'og_default_image', 'option' );

		if ( $default ) {
			return $default;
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
	} else {
		/*
		 * The shop and the posts page are archives, so the branch above skipped
		 * them and nine pages shipped with no og:url at all. Both are backed by
		 * a real page with a real permalink — the same one the description
		 * already reads from.
		 */
		$archive_id = enesdogan_archive_page_id();

		if ( $archive_id > 0 ) {
			// Page 2+ of an archive is its own canonical URL; og:url must match it.
			$og_url = is_paged() ? get_pagenum_link( (int) get_query_var( 'paged' ) ) : get_permalink( $archive_id );
			printf( '<meta property="og:url" content="%s">' . "\n", esc_url( (string) $og_url ) );
		}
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
// DISABLED 2026-08-17: Rank Math's own canonical (Head::canonical(), rank_math/head prio 20) already covers is_home()/is_category()/is_post_type_archive() with byte-identical output (confirmed live). This duplicated it. Rollback: ~/backups/seo.php.pre-p1.5-canonical-dedup-*.bak
// add_action( 'wp_head', 'enesdogan_canonical', 3 );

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

	/*
	 * priceRange spanned the entry prices alone, so it read "200 €–350 €" while
	 * the couple page's own top package is 900 €. The floor is still the
	 * cheapest way in; the ceiling now comes from the package tables the pages
	 * actually publish, so the range describes what a client might really pay.
	 */
	foreach ( $pages as $page ) {
		$count = (int) get_post_meta( $page->ID, 'svc_packages', true );

		for ( $i = 0; $i < $count; $i++ ) {
			$label = (string) get_post_meta( $page->ID, "svc_packages_{$i}_package_price", true );

			if ( preg_match( '/([0-9][0-9\s\x{00A0}]*)/u', $label, $match ) ) {
				$amount = (float) preg_replace( '/\D/', '', $match[1] );

				if ( $amount > 0 ) {
					$prices[] = $amount;
				}
			}
		}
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

	/*
	 * WooCommerce products and the shop archive fall through every branch
	 * above exactly the way the Journal archive did, so all 25 booking
	 * products and the four shop pages were left on a one-item trail.
	 * wc_get_page_id() answers in the default language, so translate it or
	 * the Turkish product page points at the French boutique.
	 */
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_singular( 'product' ) ) ) {
		$shop = (int) wc_get_page_id( 'shop' );

		if ( $shop > 0 && function_exists( 'pll_get_post' ) ) {
			$translated = pll_get_post( $shop, enesdogan_current_language() );

			if ( $translated ) {
				$shop = (int) $translated;
			}
		}

		if ( $shop > 0 ) {
			$trail[] = array( 'name' => get_the_title( $shop ), 'url' => (string) get_permalink( $shop ) );
		}

		if ( is_singular( 'product' ) ) {
			$trail[] = array( 'name' => get_the_title(), 'url' => (string) get_permalink() );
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
 * Product schema on WooCommerce product pages.
 *
 * The theme's schema graph replaces Rank Math's JSON-LD wholesale (see the
 * `rank_math/json_ld` filter below), which took Rank Math's own WooCommerce
 * Product schema down with it. Nothing had replaced it, so product pages
 * carried no price/availability/image at the schema level at all.
 */
function enesdogan_product_schema( array $nodes, string $url ): array {
	if ( ! function_exists( 'is_product' ) || ! is_product() ) {
		return $nodes;
	}

	$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;

	if ( ! $product ) {
		return $nodes;
	}

	$image_id = $product->get_image_id() ?: enesdogan_share_image_id();
	$image    = $image_id ? enesdogan_schema_image( (int) $image_id ) : null;

	$data = array(
		'@type'            => 'Product',
		'@id'              => enesdogan_schema_id( 'product', $url ),
		'name'             => $product->get_name(),
		'description'      => wp_strip_all_tags( (string) $product->get_short_description() ?: (string) $product->get_description() ),
		'url'              => (string) get_permalink(),
		'mainEntityOfPage' => array( '@id' => enesdogan_schema_id( 'webpage', $url ) ),
		'brand'            => array(
			'@type' => 'Brand',
			'name'  => 'Enes Dogan Photography',
		),
	);

	if ( $image ) {
		$data['image'] = $image['url'] ?? $image;
	}

	$price = (float) $product->get_price();

	if ( $price > 0 ) {
		$data['offers'] = array(
			'@type'         => 'Offer',
			'price'         => $price,
			'priceCurrency' => get_woocommerce_currency(),
			'url'           => (string) get_permalink(),
			'availability'  => $product->is_in_stock() ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock',
			'seller'        => array( '@id' => enesdogan_schema_id( 'organization' ) ),
			// Photo sessions and e-mailed gift cards: nothing is ever shipped.
			'shippingDetails' => array(
				'@type'               => 'OfferShippingDetails',
				'doesNotShip'         => true,
				'shippingDestination' => array(
					'@type'          => 'DefinedRegion',
					'addressCountry' => 'FR',
				),
			),
		);

		// A booking product's price is the deposit, not the session price.
		// Say so, so the Offer is not read as the full cost of the session.
		$deposit_notes = array(
			'fr' => 'Arrhes de %s € pour garantir votre date. Le solde est réglé après la séance.',
			'en' => '€%s deposit to secure your date. The balance is paid after the session.',
			'tr' => 'Tarihinizi garantilemek için %s € kapora. Bakiye çekimden sonra ödenir.',
			'es' => 'Depósito de %s € para asegurar tu fecha. El saldo se paga después de la sesión.',
		);
		$deposit_lang = function_exists( 'enesdogan_current_language' ) ? enesdogan_current_language() : 'fr';

		if ( has_term( array( 'reservations', 'bookings', 'rezervasyonlar', 'reservas' ), 'product_cat', $product->get_id() ) && isset( $deposit_notes[ $deposit_lang ] ) ) {
			$data['offers']['description'] = sprintf( $deposit_notes[ $deposit_lang ], number_format_i18n( $price, 0 ) );
		}
	}

	$nodes[] = $data;

	return $nodes;
}
add_filter( 'enesdogan_schema_nodes', 'enesdogan_product_schema', 10, 2 );

/**
 * FAQPage schema wherever a page carries real questions.
 */
function enesdogan_faq_schema( array $nodes, string $url ): array {
	if ( ! is_singular() || ! function_exists( 'get_field' ) ) {
		return $nodes;
	}

	$rows      = get_field( 'page_faq', get_the_ID() );
	$questions = array();

	if ( is_array( $rows ) && ! empty( $rows ) ) {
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
	} elseif ( is_page_template( 'templates/page-faq.php' ) ) {
		// The dedicated FAQ page keeps its questions as H2/paragraph pairs
		// directly in post_content rather than the page_faq repeater, so
		// read the same visible content the template renders via the_content().
		$questions = enesdogan_faq_schema_from_content( get_post_field( 'post_content', get_the_ID() ) );
	} elseif ( is_singular( 'post' ) ) {
		$questions = enesdogan_faq_schema_from_post_content( get_post_field( 'post_content', get_the_ID() ) );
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
 * Extract Question/Answer pairs from raw <h2>question</h2><p>answer</p>
 * content — the exact structure the FAQ page template already renders.
 *
 * @return array<int,array<string,mixed>>
 */
function enesdogan_faq_schema_from_content( string $content ): array {
	if ( ! preg_match_all( '/<h2[^>]*>(.*?)<\/h2>(.*?)(?=<h2|$)/is', $content, $matches, PREG_SET_ORDER ) ) {
		return array();
	}

	$questions = array();

	foreach ( $matches as $match ) {
		$q = trim( wp_strip_all_tags( $match[1] ) );

		preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $match[2], $paragraphs );
		$a = trim( implode( ' ', array_map( 'wp_strip_all_tags', $paragraphs[1] ) ) );

		if ( '' === $q || '' === $a ) {
			continue;
		}

		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $q,
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
		);
	}

	return $questions;
}

/**
 * Question/Answer pairs from a journal post's own FAQ section: an H2 named
 * as one ("Questions fréquentes", "Quick answers"…), then H3 question and
 * paragraph answer pairs up to the next H2. Question-shaped H2s elsewhere in
 * the post are article structure, not an FAQ, so they are left out.
 *
 * @return array<int,array<string,mixed>>
 */
function enesdogan_faq_schema_from_post_content( string $content ): array {
	$titles = '(?:Questions fréquentes|Foire aux questions|Réponses rapides|Frequently asked questions|Quick answers|Sık sorulan sorular|Sıkça sorulan sorular|Sık sorulanlar|Hızlı cevaplar|Kısa cevaplar|Preguntas frecuentes|Respuestas rápidas)';

	if ( ! preg_match_all( '/<h2[^>]*>\s*' . $titles . '\s*<\/h2>(.*?)(?=<h2|$)/isu', $content, $sections ) ) {
		return array();
	}

	$clean = static fn( string $html ): string => trim( preg_replace( '/\s+/u', ' ', html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) ) );

	$questions = array();

	foreach ( $sections[1] as $section ) {
		preg_match_all( '/<h3[^>]*>(.*?)<\/h3>(.*?)(?=<h3|$)/is', $section, $pairs, PREG_SET_ORDER );

		foreach ( $pairs as $pair ) {
			preg_match_all( '/<p[^>]*>(.*?)<\/p>/is', $pair[2], $paragraphs );

			$q = $clean( $pair[1] );
			$a = $clean( implode( ' ', $paragraphs[1] ) );

			if ( '' === $q || '' === $a ) {
				continue;
			}

			$questions[] = array(
				'@type'          => 'Question',
				'name'           => $q,
				'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $a ),
			);
		}
	}

	return $questions;
}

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
		'headline'         => html_entity_decode( wp_html_excerpt( get_the_title(), 110, '' ), ENT_QUOTES, 'UTF-8' ),
		'description'      => enesdogan_meta_description(),
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		// get_locale() answers fr_FR, which is not valid BCP-47. WebSite and
		// WebPage already use the language attribute; Article had been the odd one.
		'inLanguage'       => get_bloginfo( 'language' ),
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

/**
 * Remove Rank Math's frontend meta description and OpenGraph/Twitter output.
 *
 * The theme's own enesdogan_meta_tags() already prints description, OG and
 * Twitter tags (with the correct ACF/featured-image fallback for og:image /
 * twitter:image, which Rank Math's own output does not have). Both systems
 * printing at once produced duplicate description/OG/Twitter tags on every
 * page. Rank Math's canonical and robots output are deliberately left alone:
 * Rank Math unhooks WP core's default rel_canonical() and clears all
 * wp_robots filters unconditionally, and the theme's own canonical helper
 * explicitly does not cover singular views (see enesdogan_canonical() above)
 * — removing Rank Math's canonical/robots output here would delete those
 * tags site-wide with no fallback.
 */
function enesdogan_remove_rankmath_duplicate_meta(): void {
	if ( empty( $GLOBALS['wp_filter']['rank_math/head'] ) ) {
		return;
	}

	foreach ( $GLOBALS['wp_filter']['rank_math/head']->callbacks as $priority => $callbacks ) {
		foreach ( $callbacks as $cb ) {
			$function = $cb['function'];

			if ( ! is_array( $function ) || ! is_object( $function[0] ) ) {
				continue;
			}

			$class  = get_class( $function[0] );
			$method = $function[1];

			if ( 'RankMath\Frontend\Head' === $class && 'metadesc' === $method ) {
				remove_action( 'rank_math/head', $function, $priority );
			}

			if ( is_a( $function[0], 'RankMath\OpenGraph\OpenGraph' ) && 'output_tags' === $method ) {
				remove_action( 'rank_math/head', $function, $priority );
			}
		}
	}
}
add_action( 'wp_head', 'enesdogan_remove_rankmath_duplicate_meta', 0 );

/**
 * Exclude the WooCommerce cart/checkout/my-account pages (all languages)
 * from Rank Math's XML sitemap. These pages are already noindex (cart,
 * my-account) or redirect when the cart is empty (checkout) — see
 * enesdogan_robots() above — but Rank Math's own sitemap generator checks
 * its own indexability state, not the runtime wp_robots filter output, so
 * it had no way to know these should be excluded. Post IDs are resolved
 * dynamically via wc_get_page_id() + pll_get_post_translations() rather
 * than hardcoded, so this keeps working if the pages are ever recreated.
 */
function enesdogan_exclude_woocommerce_pages_from_sitemap( $url, $type, $post ) {
	static $excluded_ids = null;

	if ( 'post' !== $type || ! is_object( $post ) || empty( $post->ID ) ) {
		return $url;
	}

	if ( null === $excluded_ids ) {
		$excluded_ids = array();
		foreach ( array( 'cart', 'checkout', 'myaccount' ) as $page ) {
			$id = function_exists( 'wc_get_page_id' ) ? wc_get_page_id( $page ) : 0;
			if ( $id > 0 ) {
				$excluded_ids[] = $id;
				if ( function_exists( 'pll_get_post_translations' ) ) {
					$excluded_ids = array_merge( $excluded_ids, array_values( pll_get_post_translations( $id ) ) );
				}
			}
		}
		$excluded_ids = array_unique( array_filter( $excluded_ids ) );
	}

	return in_array( (int) $post->ID, $excluded_ids, true ) ? false : $url;
}
add_filter( 'rank_math/sitemap/entry', 'enesdogan_exclude_woocommerce_pages_from_sitemap', 10, 3 );

/**
 * Enable Rank Math's Local SEO location sitemap (locations.kml / local-sitemap.xml).
 *
 * RankMath\Local_Seo\Local_Seo::location_sitemap() only instantiates the KML_File
 * class — which registers the locations.kml rewrite rule and sitemap content —
 * when this filter returns true, in addition to the sitemap module being active
 * and titles.knowledgegraph_type being "company" (both already true here). No
 * code anywhere added this filter, so the feature never actually routed; it only
 * appeared to work because of a long-stale cached copy of the sitemap files.
 */
add_filter( 'rank_math/sitemap/locations', '__return_true' );

/**
 * Category archives whose only members are Media Library attachments have
 * no real editorial content. This happens because admin-tools.php registers
 * the `category` taxonomy for the `attachment` post type (to let placeholder
 * images be tagged/filtered in the Media Library), and WordPress's default
 * `category` taxonomy is public, so those tagging-only terms get their own
 * public, indexable archive URL even though no post ever uses them.
 *
 * Noindex is applied via Rank Math's own `rank_math/frontend/robots` filter
 * rather than the wp_robots filter enesdogan_robots() above uses, because
 * Rank Math's Head class calls remove_all_filters('wp_robots') unconditionally
 * on every request, so a wp_robots hook here would never actually run.
 */
function enesdogan_is_attachment_only_category(): bool {
	if ( ! is_category() ) {
		return false;
	}

	$term = get_queried_object();

	if ( ! $term instanceof WP_Term ) {
		return false;
	}

	static $cache = array();

	if ( array_key_exists( $term->term_id, $cache ) ) {
		return $cache[ $term->term_id ];
	}

	$real_posts = get_posts( array(
		'category'       => $term->term_id,
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	$cache[ $term->term_id ] = empty( $real_posts );

	return $cache[ $term->term_id ];
}

function enesdogan_noindex_attachment_only_category( $robots ) {
	if ( enesdogan_is_attachment_only_category() ) {
		$robots['index'] = 'noindex';
	}

	return $robots;
}
add_filter( 'rank_math/frontend/robots', 'enesdogan_noindex_attachment_only_category' );

function enesdogan_exclude_attachment_only_category_from_sitemap( $url, $type, $term ) {
	if ( 'term' !== $type || ! $term instanceof WP_Term || 'category' !== $term->taxonomy ) {
		return $url;
	}

	$real_posts = get_posts( array(
		'category'       => $term->term_id,
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	) );

	return empty( $real_posts ) ? false : $url;
}
add_filter( 'rank_math/sitemap/entry', 'enesdogan_exclude_attachment_only_category_from_sitemap', 10, 3 );
