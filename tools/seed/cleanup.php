<?php
/**
 * Removes WordPress's default sample content.
 *
 * Run with:  wp eval-file tools/seed/cleanup.php
 *
 * "Hello world!" and "Sample Page" otherwise surface in the journal preview
 * and in menus, and the default comment appears on the front end.
 *
 * @package EnesDogan
 */

defined( 'ABSPATH' ) || exit;

$slugs = array( 'hello-world', 'sample-page', 'privacy-policy' );
$removed = 0;

foreach ( $slugs as $slug ) {
	foreach ( array( 'post', 'page' ) as $type ) {
		$post = get_page_by_path( $slug, OBJECT, $type );

		if ( ! $post instanceof WP_Post ) {
			continue;
		}

		// Never delete something we seeded ourselves.
		if ( 'draft' !== $post->post_status && get_post_meta( $post->ID, '_wp_page_template', true ) ) {
			continue;
		}

		wp_delete_post( $post->ID, true );
		++$removed;
		WP_CLI::log( "  supprimé : {$slug} ({$type})" );
	}
}

// The default comment ships attached to "Hello world!".
foreach ( get_comments( array( 'number' => 50 ) ) as $comment ) {
	wp_delete_comment( (int) $comment->comment_ID, true );
}

// Rename the default "Uncategorized" term to something meaningful in French.
$default = (int) get_option( 'default_category' );

if ( $default ) {
	$term = get_term( $default, 'category' );

	if ( $term instanceof WP_Term && in_array( $term->slug, array( 'uncategorized', 'non-classe' ), true ) ) {
		wp_update_term(
			$default,
			'category',
			array(
				'name' => 'Conseils & inspiration',
				'slug' => 'conseils-inspiration',
			)
		);
		WP_CLI::log( '  catégorie par défaut renommée.' );
	}
}

// Comments have no place on an editorial photography site.
update_option( 'default_comment_status', 'closed' );
update_option( 'default_ping_status', 'closed' );

foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'posts_per_page' => -1, 'fields' => 'ids' ) ) as $post_id ) {
	wp_update_post(
		array(
			'ID'             => $post_id,
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
		)
	);
}

WP_CLI::success( sprintf( '%d contenus par défaut supprimés.', $removed ) );
