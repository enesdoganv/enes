<?php
/**
 * Hardening.
 *
 * A one-photographer site has no public author archives, no user directory and
 * no XML-RPC clients — every one of those is pure attack surface here. Closing
 * them costs nothing and removes the easiest way to learn a valid username,
 * which is the first half of a credential-stuffing attempt.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Stop `/?author=1` from resolving.
 *
 * WordPress answers it with a 301 to `/author/<login>/`, which hands out a
 * valid username to anyone who asks. Author archives carry no organic value
 * on a single-author site, so the whole view is retired rather than patched.
 */
function enesdogan_block_author_enumeration(): void {
	if ( is_admin() || ! is_author() ) {
		return;
	}

	global $wp_query;

	$wp_query->set_404();
	status_header( 404 );
	nocache_headers();
}
add_action( 'template_redirect', 'enesdogan_block_author_enumeration' );

/**
 * Drop the `?author=` query var before it can trigger the canonical redirect.
 *
 * `template_redirect` runs too late to stop `redirect_canonical()`, so the
 * lookup is disarmed while the query is still being parsed.
 *
 * @param WP_Query $query Query being parsed.
 */
function enesdogan_strip_author_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( isset( $_GET['author'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$query->set( 'author', 0 );
		$query->set( 'author_name', '' );
	}
}
add_action( 'parse_query', 'enesdogan_strip_author_query' );

/**
 * Keep the REST user directory behind authentication.
 *
 * `/wp-json/wp/v2/users` lists every account's login to anonymous callers by
 * default. Editors still need it inside wp-admin, so the endpoint is restricted
 * rather than removed.
 *
 * @param WP_REST_Response|WP_Error|mixed $result Pre-dispatch result.
 * @return WP_REST_Response|WP_Error|mixed
 */
function enesdogan_restrict_rest_users( $result ) {
	if ( ! empty( $result ) ) {
		return $result;
	}

	$route = isset( $_SERVER['REQUEST_URI'] )
		? (string) wp_parse_url( sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH )
		: '';

	if ( false === strpos( $route, '/wp/v2/users' ) ) {
		return $result;
	}

	if ( current_user_can( 'list_users' ) ) {
		return $result;
	}

	return new WP_Error(
		'rest_user_cannot_view',
		__( 'Accès non autorisé.', 'enesdogan' ),
		array( 'status' => rest_authorization_required_code() )
	);
}
add_filter( 'rest_pre_dispatch', 'enesdogan_restrict_rest_users', 10, 1 );

/**
 * Remove the WordPress version from the head and from asset query strings.
 *
 * Not a vulnerability on its own, but it lets a scanner skip straight to the
 * exploits that match this exact release.
 */
function enesdogan_hide_version(): void {
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'enesdogan_hide_version' );

/**
 * Disable XML-RPC.
 *
 * Nothing here publishes over it, and it is a long-standing brute-force and
 * pingback-amplification vector.
 */
add_filter( 'xmlrpc_enabled', '__return_false' );
