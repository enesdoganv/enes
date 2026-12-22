<?php
/**
 * Enes Dogan Photography — theme bootstrap.
 *
 * Every concern lives in its own file under inc/. This file does nothing but
 * define the paths and load them in dependency order.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

define( 'ENESDOGAN_VERSION', '0.1.0' );
define( 'ENESDOGAN_DIR', get_template_directory() );
define( 'ENESDOGAN_URI', get_template_directory_uri() );

/**
 * Load a theme include, failing loudly in development and silently in production.
 */
function enesdogan_require( string $relative_path ): void {
	$path = ENESDOGAN_DIR . '/inc/' . ltrim( $relative_path, '/' );

	if ( ! is_readable( $path ) ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			wp_die(
				esc_html( sprintf( 'Missing theme include: inc/%s', $relative_path ) )
			);
		}
		return;
	}

	require_once $path;
}

$enesdogan_includes = array(
	'setup.php',           // Theme supports, menus, image sizes.
	'assets.php',          // Stylesheet and script enqueuing.
	'focal-point.php',     // Per-image focal point, honoured by every crop.
	'template-tags.php',   // Shared rendering helpers.
	'nav-walker.php',      // Dropdown-aware nav walker.
	'acf/options.php',     // ACF options pages (theme settings).
	'acf/fields.php',      // ACF field group registration.
	'content-model.php',   // Post types and taxonomies.
	'seo.php',             // Per-page meta title/description/OG, canonical, robots.
	'schema.php',          // Structured data: one linked @graph.
	'announcement-bar.php',// Promotional banner mechanism.
	'multilingual.php',    // Polylang integration.
	'admin-tools.php',     // Editor tooling: placeholder tracking, dashboard.
	'legacy-redirects.php', // 301s for the pre-launch English hub slugs.
	'security.php',        // Hardening: author enumeration, REST users, XML-RPC.
	'contact-form.php',    // Contact form handling and enquiry storage.
	'woocommerce.php',     // Gift card product and checkout fields.
	'view-counter.php',    // Journal post view tracking and "most read" query.
	'delivery.php',        // Private client photo delivery pages.
	'reviews.php',         // Client reviews: Avis clients page, homepage strip, service quotes.
);

foreach ( $enesdogan_includes as $enesdogan_include ) {
	enesdogan_require( $enesdogan_include );
}

unset( $enesdogan_includes, $enesdogan_include );
