<?php
/**
 * Rebuilds the media library from tools/media, which is the source of truth.
 *
 * Safer than de-duplicating in place: the earlier duplicate cleanup used a
 * filename pattern that did not account for WordPress's "-scaled" suffix, so
 * grouping was unreliable. Every image can be re-imported from disk, and the
 * seed re-points all fields afterwards, so a clean wipe is the honest fix.
 */

defined( 'ABSPATH' ) || exit;

global $wpdb;

$ids = $wpdb->get_col(
	"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'attachment'"
);

$deleted = 0;

foreach ( $ids as $id ) {
	// Leave WooCommerce's own placeholder alone.
	$file = (string) get_post_meta( (int) $id, '_wp_attached_file', true );

	if ( false !== strpos( $file, 'woocommerce-placeholder' ) ) {
		continue;
	}

	if ( wp_delete_attachment( (int) $id, true ) ) {
		++$deleted;
	}
}

WP_CLI::success( sprintf( '%d attachments supprimés.', $deleted ) );
