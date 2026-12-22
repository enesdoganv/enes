<?php
/**
 * Visit logging for the agency portfolio page.
 *
 * That page is fully page-cached (see template-agency-portfolio.php), so
 * logging on render would only ever fire once per cache lifetime. Instead
 * the browser beacons this REST endpoint after the cached page has loaded;
 * a POST bypasses the page cache entirely, same approach as view-counter.php.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

add_action(
	'rest_api_init',
	static function (): void {
		register_rest_route(
			'enesdogan/v1',
			'/agency-visit',
			array(
				'methods'             => 'POST',
				'callback'            => 'enesdogan_record_agency_visit',
				'permission_callback' => '__return_true',
			)
		);
	}
);

/**
 * Append one line to the agency portfolio's private visit log.
 */
function enesdogan_record_agency_visit( WP_REST_Request $request ): WP_REST_Response {
	$log_path = WP_CONTENT_DIR . '/uploads/agency-portfolio/.visits.log';

	if ( ! is_dir( dirname( $log_path ) ) ) {
		return new WP_REST_Response( array( 'ok' => false ), 404 );
	}

	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? (string) $_SERVER['REMOTE_ADDR'] : '-';
	$ua      = isset( $_SERVER['HTTP_USER_AGENT'] ) ? substr( (string) $_SERVER['HTTP_USER_AGENT'], 0, 180 ) : '-';
	$ref     = (string) $request->get_param( 'ref' );
	$ref     = $ref ? substr( $ref, 0, 180 ) : '-';
	$project = (string) $request->get_param( 'project' );
	$project = $project ? substr( $project, 0, 80 ) : 'index';

	$line = sprintf(
		"%s | %s | project: %s | ref: %s | %s\n",
		wp_date( 'Y-m-d H:i:s', null, new DateTimeZone( 'Europe/Paris' ) ) . ' Paris',
		$ip,
		$project,
		$ref,
		$ua
	);

	@file_put_contents( $log_path, $line, FILE_APPEND | LOCK_EX );

	return new WP_REST_Response( array( 'ok' => true ), 200 );
}
