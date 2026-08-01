<?php
/**
 * Removes duplicate attachments created before the seed's lookup was fixed.
 *
 * Groups by the source filename with any WordPress "-N" uniqueness suffix
 * stripped, keeps the lowest attachment ID in each group, deletes the rest
 * along with their files.
 *
 * Run BEFORE re-seeding, so the seed can re-point every field at the survivors.
 */

defined( 'ABSPATH' ) || exit;

global $wpdb;

$rows = $wpdb->get_results(
	"SELECT post_id, meta_value FROM {$wpdb->postmeta}
	 WHERE meta_key = '_wp_attached_file' ORDER BY post_id ASC"
);

$groups = array();

foreach ( $rows as $row ) {
	$base = pathinfo( (string) $row->meta_value, PATHINFO_FILENAME );
	// Strip WordPress's uniqueness suffix: proposal-01-3 → proposal-01
	$key = preg_replace( '/-\d+$/', '', $base );
	$groups[ $key ][] = (int) $row->post_id;
}

$deleted = 0;
$kept    = 0;

foreach ( $groups as $key => $ids ) {
	sort( $ids );
	$keep = array_shift( $ids );
	++$kept;

	foreach ( $ids as $id ) {
		if ( wp_delete_attachment( $id, true ) ) {
			++$deleted;
		}
	}
}

WP_CLI::success( sprintf( '%d conservés, %d doublons supprimés.', $kept, $deleted ) );
