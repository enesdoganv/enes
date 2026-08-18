<?php
/**
 * Contact form.
 *
 * Built into the theme rather than pulled from a form plugin, so the markup
 * matches the reference exactly and there is no third-party dependency.
 *
 * Every submission is stored as a private post type first and e-mailed second:
 * if mail delivery fails — which it does in local development, and can happen
 * on any host — the enquiry is still safe in wp-admin rather than lost.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

const ENESDOGAN_ENQUIRY_TYPE  = 'enesdogan_enquiry';
const ENESDOGAN_FORM_ACTION   = 'enesdogan_contact';
const ENESDOGAN_RATE_SECONDS  = 60;

/**
 * Register the enquiry store.
 *
 * Not public: enquiries must never be reachable from the front end.
 */
function enesdogan_register_enquiries(): void {
	register_post_type(
		ENESDOGAN_ENQUIRY_TYPE,
		array(
			'labels'              => array(
				'name'          => 'Demandes',
				'singular_name' => 'Demande',
				'menu_name'     => 'Demandes',
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 24,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'enesdogan_register_enquiries' );

/**
 * The subjects a visitor can pick.
 *
 * @return array<string,string>
 */
function enesdogan_enquiry_subjects(): array {
	return array(
		'demande-en-mariage' => __( 'Demande en mariage', 'enesdogan' ),
		'couple'             => __( 'Séance couple', 'enesdogan' ),
		'fiancailles'        => __( 'Fiançailles', 'enesdogan' ),
		'mariage'            => __( 'Mariage', 'enesdogan' ),
		'famille'            => __( 'Famille', 'enesdogan' ),
		'vacances'           => __( 'Pack Parisien', 'enesdogan' ),
		'autre'              => __( 'Autre (merci de préciser la séance envisagée dans votre message)', 'enesdogan' ),
		'professionnel'      => __( 'Projet professionnel', 'enesdogan' ),
	);
}

/**
 * Handle a submission.
 *
 * Runs on admin-post for both logged-in and anonymous visitors.
 */
function enesdogan_handle_contact(): void {
	/*
	 * Fall back to the contact page, not the homepage: a submission without a
	 * Referer header should still land the visitor where the form lives.
	 */
	$redirect = wp_get_referer();

	if ( ! $redirect ) {
		$redirect = enesdogan_page_url_by_template( 'templates/page-contact.php' );
	}

	// --- Origin and intent ------------------------------------------------
	if (
		! isset( $_POST['enesdogan_nonce'] )
		|| ! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['enesdogan_nonce'] ) ),
			ENESDOGAN_FORM_ACTION
		)
	) {
		enesdogan_contact_redirect( $redirect, 'nonce' );
	}

	/*
	 * Honeypot: a field hidden from people but filled by naive bots. Answer
	 * with the success state so a bot cannot learn it was caught.
	 */
	if ( ! empty( $_POST['enesdogan_website'] ) ) {
		enesdogan_contact_redirect( $redirect, 'ok' );
	}

	// Simple per-IP throttle, so the form cannot be hammered.
	$fingerprint = 'enesdogan_rl_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );

	if ( get_transient( $fingerprint ) ) {
		enesdogan_contact_redirect( $redirect, 'slow' );
	}

	// --- Fields -----------------------------------------------------------
	$name    = isset( $_POST['enesdogan_name'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_name'] ) ) : '';
	$email   = isset( $_POST['enesdogan_email'] ) ? sanitize_email( wp_unslash( $_POST['enesdogan_email'] ) ) : '';
	$phone   = isset( $_POST['enesdogan_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_phone'] ) ) : '';
	$social  = isset( $_POST['enesdogan_social'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_social'] ) ) : '';
	$date    = isset( $_POST['enesdogan_date'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_date'] ) ) : '';
	$company = isset( $_POST['enesdogan_company'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_company'] ) ) : '';
	$message = isset( $_POST['enesdogan_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['enesdogan_message'] ) ) : '';

	$allowed  = enesdogan_enquiry_subjects();
	$raw      = isset( $_POST['enesdogan_subject'] ) ? (array) wp_unslash( $_POST['enesdogan_subject'] ) : array();
	$subjects = array_values( array_intersect( array_map( 'sanitize_key', $raw ), array_keys( $allowed ) ) );

	if ( '' === $name || ! is_email( $email ) || '' === $message ) {
		enesdogan_contact_redirect( $redirect, 'invalid' );
	}

	// --- Store ------------------------------------------------------------
	$post_id = wp_insert_post(
		array(
			'post_type'   => ENESDOGAN_ENQUIRY_TYPE,
			'post_status' => 'publish',
			'post_title'  => sprintf(
				/* translators: 1: sender name, 2: date. */
				__( '%1$s — %2$s', 'enesdogan' ),
				$name,
				wp_date( 'j F Y H:i' )
			),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		enesdogan_contact_redirect( $redirect, 'error' );
	}

	$fields = compact( 'name', 'email', 'phone', 'social', 'date', 'company', 'message' );
	$fields['subjects'] = $subjects;

	foreach ( $fields as $key => $value ) {
		update_post_meta( (int) $post_id, '_enesdogan_' . $key, $value );
	}

	set_transient( $fingerprint, 1, ENESDOGAN_RATE_SECONDS );

	// --- Notify -----------------------------------------------------------
	$to = (string) ( function_exists( 'get_field' ) ? get_field( 'contact_email', 'option' ) : '' );

	if ( ! is_email( $to ) ) {
		$to = (string) get_option( 'admin_email' );
	}

	$lines = array(
		sprintf( '%s: %s', __( 'Nom', 'enesdogan' ), $name ),
		sprintf( '%s: %s', __( 'E-mail', 'enesdogan' ), $email ),
	);

	if ( '' !== $phone ) {
		$lines[] = sprintf( '%s: %s', __( 'Téléphone', 'enesdogan' ), $phone );
	}

	if ( '' !== $company ) {
		$lines[] = sprintf( '%s: %s', __( 'Société', 'enesdogan' ), $company );
	}

	if ( '' !== $social ) {
		$lines[] = sprintf( '%s: %s', __( 'Instagram', 'enesdogan' ), $social );
	}

	if ( '' !== $date ) {
		$lines[] = sprintf( '%s: %s', __( 'Date envisagée', 'enesdogan' ), $date );
	}

	if ( ! empty( $subjects ) ) {
		$lines[] = sprintf(
			'%s: %s',
			__( 'Prestation', 'enesdogan' ),
			implode( ', ', array_map( static fn( string $k ): string => $allowed[ $k ], $subjects ) )
		);
	}

	$lines[] = '';
	$lines[] = $message;

	// Plain text only: never render visitor input as HTML in an inbox.
	wp_mail(
		$to,
		sprintf(
			/* translators: %s: sender name. */
			__( 'Nouvelle demande — %s', 'enesdogan' ),
			$name
		),
		implode( "\n", $lines ),
		array( 'Reply-To: ' . $email )
	);

	enesdogan_contact_redirect( $redirect, 'ok' );
}
add_action( 'admin_post_nopriv_' . ENESDOGAN_FORM_ACTION, 'enesdogan_handle_contact' );
add_action( 'admin_post_' . ENESDOGAN_FORM_ACTION, 'enesdogan_handle_contact' );

/**
 * Redirect back to the form with a status flag, then stop.
 */
function enesdogan_contact_redirect( string $url, string $status ): void {
	wp_safe_redirect( add_query_arg( 'contact', $status, remove_query_arg( 'contact', $url ) ) . '#contact-form' );
	exit;
}

/**
 * Human-readable feedback for the status flag.
 */
function enesdogan_contact_notice(): array {
	$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$map = array(
		'ok'      => array( 'success', __( 'Merci — votre message est bien arrivé. Je réponds sous 48 heures.', 'enesdogan' ) ),
		'invalid' => array( 'error', __( 'Il manque le nom, l’e-mail ou le message.', 'enesdogan' ) ),
		'nonce'   => array( 'error', __( 'Votre session a expiré. Merci de renvoyer le formulaire.', 'enesdogan' ) ),
		'slow'    => array( 'error', __( 'Un message vient d’être envoyé. Patientez une minute avant de réessayer.', 'enesdogan' ) ),
		'error'   => array( 'error', __( 'Une erreur est survenue. Écrivez-moi directement par e-mail.', 'enesdogan' ) ),
	);

	return $map[ $status ] ?? array( '', '' );
}

/**
 * Show the submitted values on the enquiry edit screen.
 */
function enesdogan_enquiry_metabox(): void {
	add_meta_box(
		'enesdogan_enquiry',
		__( 'Demande', 'enesdogan' ),
		static function ( WP_Post $post ): void {
			$subjects = (array) get_post_meta( $post->ID, '_enesdogan_subjects', true );
			$labels   = enesdogan_enquiry_subjects();

			$rows = array(
				__( 'Nom', 'enesdogan' )       => (string) get_post_meta( $post->ID, '_enesdogan_name', true ),
				__( 'E-mail', 'enesdogan' )    => (string) get_post_meta( $post->ID, '_enesdogan_email', true ),
				__( 'Téléphone', 'enesdogan' ) => (string) get_post_meta( $post->ID, '_enesdogan_phone', true ),
				__( 'Société', 'enesdogan' )   => (string) get_post_meta( $post->ID, '_enesdogan_company', true ),
				__( 'Instagram', 'enesdogan' ) => (string) get_post_meta( $post->ID, '_enesdogan_social', true ),
				__( 'Date', 'enesdogan' )      => (string) get_post_meta( $post->ID, '_enesdogan_date', true ),
				__( 'Prestation', 'enesdogan' ) => implode(
					', ',
					array_map( static fn( string $k ): string => $labels[ $k ] ?? $k, array_filter( $subjects ) )
				),
			);

			echo '<table class="widefat striped"><tbody>';

			foreach ( $rows as $label => $value ) {
				if ( '' === trim( $value ) ) {
					continue;
				}

				printf(
					'<tr><th style="width:12rem">%s</th><td>%s</td></tr>',
					esc_html( $label ),
					esc_html( $value )
				);
			}

			echo '</tbody></table>';

			printf(
				'<p style="margin-top:1rem"><strong>%s</strong></p><p style="white-space:pre-wrap">%s</p>',
				esc_html__( 'Message', 'enesdogan' ),
				esc_html( (string) get_post_meta( $post->ID, '_enesdogan_message', true ) )
			);
		},
		ENESDOGAN_ENQUIRY_TYPE,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'enesdogan_enquiry_metabox' );
