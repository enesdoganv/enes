<?php
/**
 * Lightweight page-view counter for Journal posts.
 *
 * "Most read" needs to reflect real traffic, not a guess — but the site is
 * fully page-cached, so counting on render (in single.php) would only ever
 * count the first visitor before the next cache purge. Instead the browser
 * beacons a REST endpoint after the (cached) page has loaded; that request
 * bypasses the page cache entirely because it's a POST, not a GET of the
 * page itself.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

const ENESDOGAN_VIEWS_META_KEY = '_enesdogan_views';

add_action(
	'rest_api_init',
	static function (): void {
		register_rest_route(
			'enesdogan/v1',
			'/view/(?P<id>\d+)',
			array(
				'methods'             => 'POST',
				'callback'            => 'enesdogan_record_view',
				'permission_callback' => '__return_true',
				'args'                => array(
					'id' => array(
						'validate_callback' => static fn( $value ): bool => is_numeric( $value ),
					),
				),
			)
		);
	}
);

/**
 * Increment a post's view count.
 *
 * Uses a direct SQL increment rather than get/update so two near-simultaneous
 * requests can't both read the same starting value and stomp on each other.
 */
function enesdogan_record_view( WP_REST_Request $request ): WP_REST_Response {
	global $wpdb;

	$post_id = (int) $request->get_param( 'id' );
	$post    = get_post( $post_id );

	if ( ! $post || 'post' !== $post->post_type || 'publish' !== $post->post_status ) {
		return new WP_REST_Response( array( 'ok' => false ), 404 );
	}

	$updated = $wpdb->query(
		$wpdb->prepare(
			"UPDATE {$wpdb->postmeta} SET meta_value = meta_value + 1 WHERE post_id = %d AND meta_key = %s",
			$post_id,
			ENESDOGAN_VIEWS_META_KEY
		)
	);

	if ( ! $updated ) {
		add_post_meta( $post_id, ENESDOGAN_VIEWS_META_KEY, 1, true );
	}

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/**
 * The N most-viewed published Journal posts.
 *
 * Ranks by real view count among the 50 most recent posts (bounding the
 * candidate pool keeps this cheap and keeps an ancient evergreen post from
 * permanently burying everything published since) rather than ordering the
 * whole table by a meta value, which MySQL can't index usefully here.
 *
 * @return array<int,WP_Post>
 */
function enesdogan_get_most_read_posts( int $number = 5, int $exclude_id = 0 ): array {
	$candidates = get_posts(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'date',
			'order'          => 'DESC',
			'post__not_in'   => $exclude_id ? array( $exclude_id ) : array(),
			'suppress_filters' => false,
		)
	);

	usort(
		$candidates,
		static function ( WP_Post $a, WP_Post $b ): int {
			$views_a = (int) get_post_meta( $a->ID, ENESDOGAN_VIEWS_META_KEY, true );
			$views_b = (int) get_post_meta( $b->ID, ENESDOGAN_VIEWS_META_KEY, true );

			if ( $views_a === $views_b ) {
				return strcmp( $b->post_date, $a->post_date );
			}

			return $views_b <=> $views_a;
		}
	);

	return array_slice( $candidates, 0, $number );
}
