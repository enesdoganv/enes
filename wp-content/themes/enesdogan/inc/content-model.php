<?php
/**
 * Content model: post types and taxonomies.
 *
 * Deliberately small. Per the directive, the six service hubs and the four
 * business sectors are real WordPress **Pages** with dedicated templates, not
 * CPT archives — that keeps their URLs clean (/proposal/, /tarifs/) and gives
 * each one room for on-page SEO copy.
 *
 * Only genuinely repeating, non-page content becomes a post type:
 *   - Journal articles reuse the core `post` type, relabelled.
 *   - Testimonials are a non-public post type: they are embedded into pages,
 *     never given their own indexable URL, because a page per testimonial is
 *     exactly the thin content the directive says to avoid.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Relabel core posts as "Journal".
 *
 * @param WP_Post_Type $post_type Post type object.
 */
function enesdogan_relabel_posts(): void {
	$post_type = get_post_type_object( 'post' );

	if ( ! $post_type ) {
		return;
	}

	$labels = $post_type->labels;

	$labels->name               = __( 'Journal', 'enesdogan' );
	$labels->singular_name      = __( 'Article', 'enesdogan' );
	$labels->menu_name          = __( 'Journal', 'enesdogan' );
	$labels->all_items          = __( 'Tous les articles', 'enesdogan' );
	$labels->add_new_item       = __( 'Ajouter un article', 'enesdogan' );
	$labels->edit_item          = __( 'Modifier l’article', 'enesdogan' );
	$labels->new_item           = __( 'Nouvel article', 'enesdogan' );
	$labels->view_item          = __( 'Voir l’article', 'enesdogan' );
	$labels->search_items       = __( 'Rechercher un article', 'enesdogan' );
	$labels->not_found          = __( 'Aucun article', 'enesdogan' );
	$labels->not_found_in_trash = __( 'Aucun article dans la corbeille', 'enesdogan' );
}
add_action( 'init', 'enesdogan_relabel_posts', 20 );

/**
 * Register the non-public testimonial type.
 *
 * `public => false` with `show_ui => true` gives editors a management screen
 * while guaranteeing no front-end URL, no archive, and no search inclusion.
 */
function enesdogan_register_testimonials(): void {
	register_post_type(
		'enesdogan_kudos',
		array(
			'labels'              => array(
				'name'          => __( 'Témoignages', 'enesdogan' ),
				'singular_name' => __( 'Témoignage', 'enesdogan' ),
				'menu_name'     => __( 'Témoignages', 'enesdogan' ),
				'add_new_item'  => __( 'Ajouter un témoignage', 'enesdogan' ),
				'edit_item'     => __( 'Modifier le témoignage', 'enesdogan' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => true,
			'menu_icon'           => 'dashicons-format-quote',
			'menu_position'       => 22,
			'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		)
	);
}
add_action( 'init', 'enesdogan_register_testimonials' );

/**
 * Journal categories are core categories, relabelled to match our six service
 * categories plus editorial topics.
 */
function enesdogan_default_journal_terms(): array {
	return array(
		'demande-en-mariage' => __( 'Demande en mariage', 'enesdogan' ),
		'couple'             => __( 'Couple', 'enesdogan' ),
		'fiancailles'        => __( 'Fiançailles', 'enesdogan' ),
		'mariage'            => __( 'Mariage', 'enesdogan' ),
		'famille'            => __( 'Famille', 'enesdogan' ),
		'vacances'           => __( 'Vacances', 'enesdogan' ),
		'conseils'           => __( 'Conseils & inspiration', 'enesdogan' ),
	);
}

/**
 * Make testimonials orderable by menu_order in the admin list.
 *
 * @param WP_Query $query Admin query.
 */
function enesdogan_order_testimonials( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( 'enesdogan_kudos' !== $query->get( 'post_type' ) ) {
		return;
	}

	$query->set( 'orderby', 'menu_order' );
	$query->set( 'order', 'ASC' );
}
add_action( 'pre_get_posts', 'enesdogan_order_testimonials' );

/**
 * Fetch testimonials for embedding.
 *
 * @param int $limit Maximum number to return.
 * @return WP_Post[]
 */
function enesdogan_get_testimonials( int $limit = 3 ): array {
	return get_posts(
		array(
			'post_type'      => 'enesdogan_kudos',
			'posts_per_page' => $limit,
			'orderby'        => 'menu_order',
			'order'          => 'ASC',
			'post_status'    => 'publish',
		) + enesdogan_lang_query_args()
	);
}

/**
 * The "Marques en lumière" category, which has its own dedicated page.
 *
 * Matching the reference, brand profiles are kept out of the general journal
 * feed — "Love & Life Stories" and "Brand(s) in Focus" are separate streams
 * there, and mixing them buries the couple stories the homepage is for.
 */
function enesdogan_brand_category_id(): int {
	$cached = wp_cache_get( 'enesdogan_brand_cat', 'enesdogan' );

	if ( false !== $cached ) {
		return (int) $cached;
	}

	$term = get_term_by( 'name', 'Marques en lumière', 'category' );
	$id   = $term instanceof WP_Term ? (int) $term->term_id : 0;

	wp_cache_set( 'enesdogan_brand_cat', $id, 'enesdogan', HOUR_IN_SECONDS );

	return $id;
}

/**
 * Query args that keep brand profiles out of a general journal listing.
 *
 * @return array<string,mixed>
 */
function enesdogan_exclude_brands_args(): array {
	$id = enesdogan_brand_category_id();

	return $id ? array( 'category__not_in' => array( $id ) ) : array();
}

/**
 * Keep brand profiles out of the main journal archive and the site feed.
 *
 * @param WP_Query $query Query being prepared.
 */
function enesdogan_exclude_brands_from_archive( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	// The brands page filters by that category explicitly, so leave it alone.
	if ( ! $query->is_home() && ! $query->is_feed() ) {
		return;
	}

	$id = enesdogan_brand_category_id();

	if ( $id ) {
		$query->set( 'category__not_in', array( $id ) );
	}
}
add_action( 'pre_get_posts', 'enesdogan_exclude_brands_from_archive' );
