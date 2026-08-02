<?php
/**
 * Plugin Name: Dev — dynamic host
 * Description: Makes WordPress answer on whatever host the request arrived on,
 *              so the local site can be opened from a phone on the same Wi-Fi,
 *              or shared read-only through a temporary tunnel, without every
 *              asset URL pointing back at localhost.
 *
 * Development only. Never ship this to production, where the site URL must be
 * fixed to prevent host-header poisoning.
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WP_ENVIRONMENT_TYPE' ) || 'local' !== WP_ENVIRONMENT_TYPE ) {
	return;
}

/**
 * Is this request arriving through a public preview tunnel?
 *
 * Anything reachable from the open internet is treated as untrusted: this
 * install still carries wp-env's default admin credentials, so the whole admin
 * surface is closed off on these hosts.
 */
function enesdogan_dev_is_public_host( string $host ): bool {
	$host = (string) strtok( $host, ':' );

	return (bool) preg_match( '/\.(ngrok-free\.(app|dev)|ngrok\.(io|app)|trycloudflare\.com)$/', $host );
}

/**
 * Only trust hosts we expect to see in local development.
 */
function enesdogan_dev_allowed_host( string $host ): bool {
	if ( enesdogan_dev_is_public_host( $host ) ) {
		return true;
	}

	$host = (string) strtok( $host, ':' );

	if ( in_array( $host, array( 'localhost', '127.0.0.1' ), true ) ) {
		return true;
	}

	// Private LAN ranges only.
	return (bool) preg_match( '/^(10\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.)/', $host );
}

/**
 * Current request origin, when it is a host we allow.
 */
function enesdogan_dev_origin(): ?string {
	$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';

	if ( '' === $host || ! enesdogan_dev_allowed_host( $host ) ) {
		return null;
	}

	/*
	 * The tunnel terminates TLS and forwards over plain HTTP, so the scheme has
	 * to come from the forwarded header — otherwise every asset is requested
	 * over http:// from an https:// page and the browser blocks it.
	 */
	$proto = isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] )
		? sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) )
		: '';

	$scheme = ( 'https' === $proto || enesdogan_dev_is_public_host( $host ) ) ? 'https' : 'http';

	return $scheme . '://' . $host;
}

// Tell WordPress the connection is secure so it stops forcing http:// links.
if (
	isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] )
	&& 'https' === sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) )
) {
	$_SERVER['HTTPS'] = 'on';
}

/*
 * Close the admin on public preview hosts. This install still has wp-env's
 * default admin/password, so anyone holding the share link could otherwise sign
 * in as an administrator. Local and LAN access are unaffected.
 */
add_action(
	'init',
	static function (): void {
		$host = isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '';

		if ( '' === $host || ! enesdogan_dev_is_public_host( $host ) ) {
			return;
		}

		$path = (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH );

		// admin-ajax serves the front end too, so it stays reachable.
		if ( false !== strpos( $path, 'admin-ajax.php' ) ) {
			return;
		}

		$blocked = is_admin()
			|| false !== strpos( $path, 'wp-login.php' )
			|| false !== strpos( $path, 'wp-register.php' )
			|| 0 === strpos( ltrim( $path, '/' ), 'wp-admin' );

		if ( $blocked ) {
			wp_die(
				esc_html__( 'Cet aperçu est en lecture seule.', 'enesdogan' ),
				esc_html__( 'Aperçu', 'enesdogan' ),
				array( 'response' => 403 )
			);
		}
	},
	0
);

foreach ( array( 'option_home', 'option_siteurl' ) as $enesdogan_dev_filter ) {
	add_filter(
		$enesdogan_dev_filter,
		static function ( $value ) {
			return enesdogan_dev_origin() ?? $value;
		}
	);
}

// Keep already-stored media URLs on the current host too.
add_filter(
	'wp_get_attachment_url',
	static function ( string $url ): string {
		$origin = enesdogan_dev_origin();

		if ( null === $origin ) {
			return $url;
		}

		return preg_replace( '#^https?://[^/]+#', $origin, $url ) ?? $url;
	}
);

/*
 * Polylang and a few other plugins build their URLs from a cached copy of the
 * home option, so filtering the option alone leaves some links pointing back at
 * localhost. For a development-only plugin, rewriting the finished document is
 * the reliable way to catch the rest.
 */
add_action(
	'template_redirect',
	static function (): void {
		$origin = enesdogan_dev_origin();

		/*
		 * Compare against the literal dev URL, not get_option('home') — this
		 * plugin already filters that option, so the two would always match and
		 * the rewrite would never run.
		 */
		if ( null === $origin || 'http://localhost:8899' === $origin ) {
			return;
		}

		ob_start(
			static function ( string $html ) use ( $origin ): string {
				$escaped = str_replace( '/', '\\/', $origin );

				/*
				 * Both schemes have to be covered: once the tunnel's forwarded
				 * proto marks the request as secure, WordPress starts building
				 * asset URLs as https://localhost:8899, which an http-only
				 * replacement would miss — leaving the CSS, JS and fonts
				 * pointing at a host the visitor cannot reach.
				 */
				return str_replace(
					array(
						'http://localhost:8899',
						'https://localhost:8899',
						'http:\\/\\/localhost:8899',
						'https:\\/\\/localhost:8899',
					),
					array( $origin, $origin, $escaped, $escaped ),
					$html
				);
			}
		);
	},
	0
);
