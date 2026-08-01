<?php
/**
 * Seeding helpers.
 *
 * Every function here is idempotent: running the seed twice must not create
 * duplicates. Content is matched on slug, media on the source filename.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * The marker written into every placeholder attachment so they can be found
 * and replaced in one query before launch.
 */
const ENESDOGAN_PLACEHOLDER_FLAG = 'PLACEHOLDER';

/**
 * Import one image into the media library, or return the existing one.
 *
 * @param string $file  Absolute path to the source file.
 * @param string $alt   French alt text.
 * @param string $label Human label for the media title.
 */
function enesdogan_seed_media( string $file, string $alt, string $label ): int {
	$slug = sanitize_title( basename( $file, '.jpg' ) );

	/*
	 * Look the attachment up by a source marker we write ourselves.
	 *
	 * Neither post_name nor _wp_attached_file is reliable here: Polylang's
	 * media support filters attachment queries by language, and WordPress
	 * renames anything over the big-image threshold to "<name>-scaled.jpg".
	 * Both of those made the re-import check miss, which is how the library
	 * grew to 841 attachments. A dedicated meta key is exact.
	 */
	global $wpdb;

	$basename = basename( $file );

	$existing = (int) $wpdb->get_var(
		$wpdb->prepare(
			"SELECT post_id FROM {$wpdb->postmeta}
			 WHERE meta_key = '_enesdogan_source'
			   AND meta_value = %s
			 ORDER BY post_id ASC LIMIT 1",
			$basename
		)
	);

	if ( $existing ) {
		return $existing;
	}

	if ( ! is_readable( $file ) ) {
		WP_CLI::warning( "Missing source image: {$file}" );
		return 0;
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$tmp = wp_tempnam( basename( $file ) );
	copy( $file, $tmp );

	$attachment_id = media_handle_sideload(
		array(
			'name'     => basename( $file ),
			'tmp_name' => $tmp,
		),
		0,
		null,
		array(
			'post_title'   => sprintf( '%s — %s', ENESDOGAN_PLACEHOLDER_FLAG, $label ),
			'post_content' => sprintf(
				'%s : image libre de droits (Unsplash) utilisée en attendant les photographies d’Enes Dogan. À remplacer avant la mise en ligne.',
				ENESDOGAN_PLACEHOLDER_FLAG
			),
			'post_excerpt' => $alt,
		)
	);

	if ( is_wp_error( $attachment_id ) ) {
		if ( file_exists( $tmp ) ) {
			wp_delete_file( $tmp );
		}
		WP_CLI::warning( "Import failed for {$file}: " . $attachment_id->get_error_message() );
		return 0;
	}

	// Alt text is a separate meta key and is what actually reaches the markup.
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	update_post_meta( $attachment_id, '_enesdogan_placeholder', '1' );
	update_post_meta( $attachment_id, '_enesdogan_source', $basename );

	return (int) $attachment_id;
}

/**
 * Import every image in the manifest, keyed by "category:index".
 *
 * @return array<string,int>
 */
function enesdogan_seed_all_media( string $manifest_path, string $media_dir ): array {
	$manifest = json_decode( (string) file_get_contents( $manifest_path ), true );
	$map      = array();

	foreach ( $manifest['categories'] as $category => $definition ) {
		foreach ( $definition['images'] as $i => $image ) {
			$file = sprintf( '%s/%s-%02d.jpg', rtrim( $media_dir, '/' ), $category, $i + 1 );
			$id   = enesdogan_seed_media( $file, (string) $image['alt'], (string) $definition['label'] );

			if ( $id ) {
				$map[ $category . ':' . $i ] = $id;
			}
		}
	}

	return $map;
}

/**
 * Create or update a page, matched on slug.
 *
 * @param array{slug:string,title:string,content?:string,parent?:int,template?:string,order?:int,seo_title?:string,seo_description?:string} $args Page definition.
 */
function enesdogan_seed_page( array $args ): int {
	$existing = get_page_by_path(
		isset( $args['parent'] ) && $args['parent']
			? trim( (string) get_page_uri( $args['parent'] ), '/' ) . '/' . $args['slug']
			: $args['slug'],
		OBJECT,
		'page'
	);

	$data = array(
		'post_type'    => 'page',
		'post_status'  => 'publish',
		'post_title'   => $args['title'],
		'post_name'    => $args['slug'],
		'post_content' => $args['content'] ?? '',
		'post_parent'  => $args['parent'] ?? 0,
		'menu_order'   => $args['order'] ?? 0,
	);

	if ( $existing instanceof WP_Post ) {
		$data['ID'] = $existing->ID;
		$page_id    = wp_update_post( $data, true );
	} else {
		$page_id = wp_insert_post( $data, true );
	}

	if ( is_wp_error( $page_id ) ) {
		WP_CLI::warning( "Page failed ({$args['slug']}): " . $page_id->get_error_message() );
		return 0;
	}

	$page_id = (int) $page_id;

	if ( ! empty( $args['template'] ) ) {
		update_post_meta( $page_id, '_wp_page_template', $args['template'] );
	}

	if ( ! empty( $args['seo_title'] ) ) {
		update_field( 'seo_title', $args['seo_title'], $page_id );
	}

	if ( ! empty( $args['seo_description'] ) ) {
		update_field( 'seo_description', $args['seo_description'], $page_id );
	}

	return $page_id;
}

/**
 * Create or update a journal article, matched on slug.
 *
 * @param array<string,mixed> $args Post definition.
 */
function enesdogan_seed_post( array $args ): int {
	$existing = get_page_by_path( (string) $args['slug'], OBJECT, 'post' );

	$data = array(
		'post_type'    => 'post',
		'post_status'  => 'publish',
		'post_title'   => (string) $args['title'],
		'post_name'    => (string) $args['slug'],
		'post_content' => (string) $args['content'],
		'post_date'    => (string) ( $args['date'] ?? current_time( 'mysql' ) ),
	);

	if ( $existing instanceof WP_Post ) {
		$data['ID'] = $existing->ID;
		$post_id    = wp_update_post( $data, true );
	} else {
		$post_id = wp_insert_post( $data, true );
	}

	if ( is_wp_error( $post_id ) ) {
		WP_CLI::warning( "Post failed ({$args['slug']}): " . $post_id->get_error_message() );
		return 0;
	}

	$post_id = (int) $post_id;

	if ( ! empty( $args['category'] ) ) {
		$term = term_exists( (string) $args['category'], 'category' );

		if ( ! $term ) {
			$term = wp_insert_term( (string) $args['category'], 'category' );
		}

		if ( ! is_wp_error( $term ) ) {
			wp_set_post_categories( $post_id, array( (int) $term['term_id'] ) );
		}
	}

	if ( ! empty( $args['thumbnail'] ) ) {
		set_post_thumbnail( $post_id, (int) $args['thumbnail'] );
	}

	foreach ( array( 'article_standfirst', 'article_location', 'seo_title', 'seo_description' ) as $field ) {
		if ( isset( $args[ $field ] ) ) {
			update_field( $field, $args[ $field ], $post_id );
		}
	}

	if ( ! empty( $args['gallery'] ) ) {
		update_field( 'article_gallery', $args['gallery'], $post_id );
	}

	return $post_id;
}

/**
 * Create or update a testimonial.
 *
 * @param array<string,mixed> $args Testimonial definition.
 */
function enesdogan_seed_testimonial( array $args ): int {
	$existing = get_posts(
		array(
			'post_type'      => 'enesdogan_kudos',
			'name'           => (string) $args['slug'],
			'posts_per_page' => 1,
			'post_status'    => 'any',
			'fields'         => 'ids',
		)
	);

	$data = array(
		'post_type'    => 'enesdogan_kudos',
		'post_status'  => 'publish',
		'post_title'   => (string) $args['author'],
		'post_name'    => (string) $args['slug'],
		'post_content' => (string) $args['quote'],
		'menu_order'   => (int) ( $args['order'] ?? 0 ),
	);

	if ( ! empty( $existing ) ) {
		$data['ID'] = (int) $existing[0];
	}

	$id = ! empty( $existing ) ? wp_update_post( $data, true ) : wp_insert_post( $data, true );

	if ( is_wp_error( $id ) ) {
		return 0;
	}

	update_field( 'kudos_author', $args['author'], (int) $id );
	update_field( 'kudos_context', $args['context'] ?? '', (int) $id );

	return (int) $id;
}

/**
 * Build a hero-slide repeater row.
 *
 * @param array<string,int> $media Media map.
 */
function enesdogan_slide( string $field, array $media, string $key, string $title, string $subtitle, string $cta_label = '', string $cta_url = '' ): array {
	$row = array(
		$field . '_image'     => $media[ $key ] ?? 0,
		$field . '_title'     => $title,
		$field . '_subtitle'  => $subtitle,
		$field . '_cta_label' => $cta_label,
	);

	$row[ $field . '_cta_url' ] = '' !== $cta_url
		? array(
			'title'  => $cta_label,
			'url'    => $cta_url,
			'target' => '',
		)
		: '';

	return $row;
}

/**
 * Create or update a nav menu from a nested definition.
 *
 * @param array<int,array{title:string,page:int,children?:array<int,array{title:string,page:int}>}> $items Menu items.
 */
function enesdogan_seed_menu( string $name, string $location, array $items ): void {
	$menu = wp_get_nav_menu_object( $name );

	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $name );

		if ( is_wp_error( $menu_id ) ) {
			WP_CLI::warning( "Menu failed ({$name}): " . $menu_id->get_error_message() );
			return;
		}
	} else {
		$menu_id = (int) $menu->term_id;

		// Rebuild from scratch so the seed is deterministic.
		foreach ( wp_get_nav_menu_items( $menu_id ) ?: array() as $item ) {
			wp_delete_post( $item->ID, true );
		}
	}

	foreach ( $items as $item ) {
		if ( empty( $item['page'] ) ) {
			continue;
		}

		$parent_item_id = wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => $item['title'],
				'menu-item-object'    => 'page',
				'menu-item-object-id' => (int) $item['page'],
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);

		foreach ( $item['children'] ?? array() as $child ) {
			if ( empty( $child['page'] ) ) {
				continue;
			}

			/*
			 * A child can point at a section of its parent page rather than a
			 * page of its own — a custom link keeps the anchor intact, which a
			 * post_type item would strip.
			 */
			if ( ! empty( $child['anchor'] ) ) {
				wp_update_nav_menu_item(
					$menu_id,
					0,
					array(
						'menu-item-title'     => $child['title'],
						'menu-item-url'       => get_permalink( (int) $child['page'] ) . '#' . $child['anchor'],
						'menu-item-type'      => 'custom',
						'menu-item-status'    => 'publish',
						'menu-item-parent-id' => (int) $parent_item_id,
					)
				);
				continue;
			}

			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $child['title'],
					'menu-item-object'    => 'page',
					'menu-item-object-id' => (int) $child['page'],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => (int) $parent_item_id,
				)
			);
		}
	}

	$locations             = get_theme_mod( 'nav_menu_locations', array() );
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Build a page meta title that stays inside 60 characters and never repeats
 * "à Paris" when the page title already carries it.
 */
function enesdogan_seo_title( string $title ): string {
	$has_paris = false !== mb_stripos( $title, 'Paris' );
	$suffix    = $has_paris ? ' | Enes Dogan' : ' à Paris | Enes Dogan';
	$candidate = $title . $suffix;

	if ( mb_strlen( $candidate ) <= 60 ) {
		return $candidate;
	}

	return mb_substr( $title, 0, 60 - mb_strlen( ' | Enes Dogan' ) ) . ' | Enes Dogan';
}

/**
 * Write a field only when it has no value yet.
 *
 * The seed exists to build the site from nothing, but it is also re-run to add
 * new sections — and re-running it must never overwrite copy an editor has
 * changed in wp-admin. Pass ENESDOGAN_SEED_FORCE=1 to overwrite deliberately.
 */
function enesdogan_seed_field( string $field, $value, $post_id ): void {
	$force = defined( 'ENESDOGAN_SEED_FORCE' ) && ENESDOGAN_SEED_FORCE;

	if ( ! $force ) {
		$existing = get_field( $field, $post_id );

		$has_value = is_array( $existing )
			? ! empty( $existing )
			: '' !== trim( (string) $existing );

		if ( $has_value ) {
			return;
		}
	}

	update_field( $field, $value, $post_id );
}
