<?php
/**
 * Redirects for the pre-launch English slugs.
 *
 * The two hub pages were renamed to French (`services` → `prestations`,
 * `business` → `professionnels`). WordPress stores `_wp_old_slug` for a renamed
 * page and redirects it on its own — but the children's own slugs did not
 * change, so `/services/mariage/` has no old-slug record and would 404. These
 * rules cover the whole subtree.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Old hub slug => new hub slug.
 *
 * @return array<string,string>
 */
function enesdogan_legacy_hub_slugs(): array {
	return array(
		'services' => 'prestations',
		'business' => 'professionnels',
	);
}

/**
 * Send a 301 for any URL still using an old hub slug.
 */
function enesdogan_legacy_redirect(): void {
	if ( ! is_404() ) {
		return;
	}

	$path = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );
	$path = trim( $path, '/' );

	if ( '' === $path ) {
		return;
	}

	$segments = explode( '/', $path );
	$map      = enesdogan_legacy_hub_slugs();

	/*
	 * Polylang keeps the language first (`/en/services/...`), so the hub slug is
	 * not always segment zero — find it wherever it sits.
	 */
	$matched = false;

	foreach ( $segments as $index => $segment ) {
		if ( isset( $map[ $segment ] ) ) {
			$segments[ $index ] = $map[ $segment ];
			$matched            = true;
			break;
		}
	}

	if ( ! $matched ) {
		return;
	}

	$target = home_url( '/' . implode( '/', $segments ) . '/' );

	// Only redirect somewhere that actually exists, so we never trade a 404 for a loop.
	if ( ! url_to_postid( $target ) ) {
		return;
	}

	wp_safe_redirect( $target, 301 );
	exit;
}
add_action( 'template_redirect', 'enesdogan_legacy_redirect', 1 );
