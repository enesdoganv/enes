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
/**
 * "Personal Branding" label, per language.
 *
 * Added outside the .po/.mo translation set, matching the pattern used
 * elsewhere in the theme for strings introduced after the last compiled
 * translation catalogue.
 */
function enesdogan_personal_branding_label(): string {
	$labels = array(
		'fr' => 'Personal branding',
		'en' => 'Personal branding',
		'tr' => 'Kişisel marka',
		'es' => 'Marca personal',
	);

	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

	return $labels[ $lang ] ?? $labels['fr'];
}

/**
 * Labels for the three service pages added after the last compiled
 * translation catalogue (pregnancy, elopement, pre/post-wedding session),
 * same pattern as enesdogan_personal_branding_label() above. These were
 * missing from the subject list entirely, not just untranslated.
 */
function enesdogan_extra_subject_label( string $anahtar ): string {
	$labels = array(
		'grossesse' => array(
			'fr' => 'Séance grossesse',
			'en' => 'Pregnancy session',
			'tr' => 'Hamilelik çekimi',
			'es' => 'Sesión de embarazo',
		),
		'elopement' => array(
			'fr' => 'Elopement',
			'en' => 'Elopement',
			'tr' => 'Elopement',
			'es' => 'Fuga romántica',
		),
		'avant-apres-mariage' => array(
			'fr' => 'Séance avant/après mariage à Paris',
			'en' => 'Pre/post-wedding session in Paris',
			'tr' => 'Paris’te düğün öncesi/sonrası çekim',
			'es' => 'Sesión pre/post boda en París',
		),
		'vacances' => array(
			'fr' => 'Shooting photo solo à Paris',
			'en' => 'Solo Paris photoshoot',
			'tr' => 'Paris’te tek kişilik fotoğraf çekimi',
			'es' => 'Sesión de fotos en París en solitario',
		),
	);

	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

	return $labels[ $anahtar ][ $lang ] ?? $labels[ $anahtar ]['fr'];
}

/**
 * Shown wherever a visitor is about to type their own e-mail address (the
 * contact form, checkout) and after they've committed to it (the contact
 * form's success notice, the order-received page) — a reply that lands in
 * spam is indistinguishable from one that was never sent, from the
 * visitor's side.
 */
function enesdogan_email_reassurance_note(): string {
	$labels = array(
		'fr' => 'Je réponds sous 24 heures. Il arrive que nos e-mails tombent dans les spams ou les courriers indésirables : pensez à vérifier ce dossier. ❤️',
		'en' => 'I reply within 24 hours. Our e-mails sometimes end up in spam or junk mail, so please check that folder too. ❤️',
		'tr' => '24 saat içinde mutlaka size geri dönüş yapılacaktır. Bazen e-postalarımız spam/gereksiz kutusuna düşüyor, lütfen kontrol etmeyi ihmal etmeyiniz. ❤️',
		'es' => 'Te respondo en 24 horas. A veces nuestros correos caen en spam o correo no deseado, así que revisa también esa carpeta. ❤️',
	);

	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

	return $labels[ $lang ] ?? $labels['fr'];
}

function enesdogan_enquiry_subjects(): array {
	return array(
		'demande-en-mariage' => __( 'Demande en mariage', 'enesdogan' ),
		'couple'             => __( 'Séance couple', 'enesdogan' ),
		'fiancailles'        => __( 'Fiançailles', 'enesdogan' ),
		'mariage'            => __( 'Mariage', 'enesdogan' ),
		'famille'            => __( 'Famille', 'enesdogan' ),
		'vacances'           => enesdogan_extra_subject_label( 'vacances' ),
		'grossesse'          => enesdogan_extra_subject_label( 'grossesse' ),
		'elopement'          => enesdogan_extra_subject_label( 'elopement' ),
		'avant-apres-mariage' => enesdogan_extra_subject_label( 'avant-apres-mariage' ),
		'personal-branding'  => enesdogan_personal_branding_label(),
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

	/*
	 * Which of the two forms on the page (personal or business) this
	 * submission came from, carried back through the redirect so the
	 * template can tell the two apart — see the matching comment in
	 * template-parts/contact/form.php.
	 */
	$form_id = isset( $_POST['enesdogan_form_id'] ) ? sanitize_key( wp_unslash( $_POST['enesdogan_form_id'] ) ) : 'contact-form';

	// --- Origin and intent ------------------------------------------------
	if (
		! isset( $_POST['enesdogan_nonce'] )
		|| ! wp_verify_nonce(
			sanitize_text_field( wp_unslash( $_POST['enesdogan_nonce'] ) ),
			ENESDOGAN_FORM_ACTION
		)
	) {
		enesdogan_contact_redirect( $redirect, 'nonce', $form_id );
	}

	/*
	 * Honeypot: a field hidden from people but filled by naive bots. Answer
	 * with the success state so a bot cannot learn it was caught.
	 */
	if ( ! empty( $_POST['enesdogan_website'] ) ) {
		enesdogan_contact_redirect( $redirect, 'ok', $form_id );
	}

	// Simple per-IP throttle, so the form cannot be hammered.
	$fingerprint = 'enesdogan_rl_' . md5( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );

	if ( get_transient( $fingerprint ) ) {
		enesdogan_contact_redirect( $redirect, 'slow', $form_id );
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
		enesdogan_contact_redirect( $redirect, 'invalid', $form_id );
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
		enesdogan_contact_redirect( $redirect, 'error', $form_id );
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

	enesdogan_contact_redirect( $redirect, 'ok', $form_id );
}
add_action( 'admin_post_nopriv_' . ENESDOGAN_FORM_ACTION, 'enesdogan_handle_contact' );
add_action( 'admin_post_' . ENESDOGAN_FORM_ACTION, 'enesdogan_handle_contact' );

/**
 * Redirect back to the form with a status flag, then stop.
 *
 * $form_id is carried along so the template can tell which of the two forms
 * on the page (personal or business) this submission belongs to — see
 * template-parts/contact/form.php.
 */
function enesdogan_contact_redirect( string $url, string $status, string $form_id = '' ): void {
	$args = array( 'contact' => $status );

	if ( '' !== $form_id ) {
		$args['form'] = $form_id;
	}

	wp_safe_redirect( add_query_arg( $args, remove_query_arg( array( 'contact', 'form' ), $url ) ) . '#contact-form' );
	exit;
}

/**
 * Human-readable feedback for the status flag.
 */
function enesdogan_contact_notice(): array {
	$status = isset( $_GET['contact'] ) ? sanitize_key( wp_unslash( $_GET['contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	$map = array(
		'ok'      => array( 'success', __( 'Merci — votre message est bien arrivé.', 'enesdogan' ) . ' ' . enesdogan_email_reassurance_note() ),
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
