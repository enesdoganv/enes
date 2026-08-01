<?php
/**
 * ACF options pages — global theme settings.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Register the theme settings options pages.
 */
function enesdogan_register_options_pages(): void {
	if ( ! function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	acf_add_options_page(
		array(
			'page_title'      => __( 'Réglages du site', 'enesdogan' ),
			'menu_title'      => __( 'Réglages du site', 'enesdogan' ),
			'menu_slug'       => 'enesdogan-settings',
			'capability'      => 'manage_options',
			'position'        => 3,
			'icon_url'        => 'dashicons-camera-alt',
			'redirect'        => true,
			'update_button'   => __( 'Enregistrer', 'enesdogan' ),
			'updated_message' => __( 'Réglages enregistrés.', 'enesdogan' ),
		)
	);

	$subpages = array(
		'enesdogan-announcement' => __( 'Bandeau promotionnel', 'enesdogan' ),
		'enesdogan-identity'     => __( 'Identité & contact', 'enesdogan' ),
		'enesdogan-structure'    => __( 'Structure du site', 'enesdogan' ),
		'enesdogan-footer'       => __( 'Pied de page', 'enesdogan' ),
		'enesdogan-giftcards'    => __( 'Cartes cadeaux', 'enesdogan' ),
	);

	foreach ( $subpages as $slug => $title ) {
		acf_add_options_sub_page(
			array(
				'page_title'  => $title,
				'menu_title'  => $title,
				'menu_slug'   => $slug,
				'parent_slug' => 'enesdogan-settings',
				'capability'  => 'manage_options',
			)
		);
	}
}
add_action( 'acf/init', 'enesdogan_register_options_pages' );

/**
 * Warn loudly in the admin if ACF Pro is missing, since the whole content
 * model depends on it.
 */
function enesdogan_acf_dependency_notice(): void {
	if ( function_exists( 'acf_add_options_page' ) ) {
		return;
	}

	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-error"><p>%s</p></div>',
		esc_html__(
			'Le thème Enes Dogan Photography nécessite ACF Pro. Les champs de contenu ne s’afficheront pas tant que l’extension n’est pas activée.',
			'enesdogan'
		)
	);
}
add_action( 'admin_notices', 'enesdogan_acf_dependency_notice' );
