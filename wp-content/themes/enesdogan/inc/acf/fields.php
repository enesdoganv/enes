<?php
/**
 * ACF field groups, registered in PHP so the content model is versioned with
 * the theme rather than living only in the database.
 *
 * One consistent system, used everywhere:
 *   - `enesdogan_field_*()` helpers build the reusable primitives.
 *   - Service hubs and Business sectors share the *same* field shape via
 *     enesdogan_detail_page_fields(), because they are the same kind of page
 *     with different content — no parallel structures.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Prefix a field key consistently.
 */
function enesdogan_key( string $name ): string {
	return 'field_enesdogan_' . $name;
}

/**
 * A media picker returning an attachment ID.
 *
 * @param array<string,mixed> $overrides Field overrides.
 * @return array<string,mixed>
 */
function enesdogan_field_image( string $name, string $label, array $overrides = array() ): array {
	return array_merge(
		array(
			'key'           => enesdogan_key( $name ),
			'name'          => $name,
			'label'         => $label,
			'type'          => 'image',
			'return_format' => 'id',
			'preview_size'  => 'medium',
			'library'       => 'all',
			'mime_types'    => 'jpg,jpeg,png,webp,avif',
			'instructions'  => __( 'Renseignez un texte alternatif descriptif dans la médiathèque — il est obligatoire pour l’accessibilité et le référencement.', 'enesdogan' ),
		),
		$overrides
	);
}

/**
 * A plain text field.
 *
 * @param array<string,mixed> $overrides Field overrides.
 * @return array<string,mixed>
 */
function enesdogan_field_text( string $name, string $label, array $overrides = array() ): array {
	return array_merge(
		array(
			'key'   => enesdogan_key( $name ),
			'name'  => $name,
			'label' => $label,
			'type'  => 'text',
		),
		$overrides
	);
}

/**
 * A textarea field.
 *
 * @param array<string,mixed> $overrides Field overrides.
 * @return array<string,mixed>
 */
function enesdogan_field_textarea( string $name, string $label, array $overrides = array() ): array {
	return array_merge(
		array(
			'key'   => enesdogan_key( $name ),
			'name'  => $name,
			'label' => $label,
			'type'  => 'textarea',
			'rows'  => 3,
		),
		$overrides
	);
}

/**
 * A WYSIWYG field.
 *
 * @param array<string,mixed> $overrides Field overrides.
 * @return array<string,mixed>
 */
function enesdogan_field_wysiwyg( string $name, string $label, array $overrides = array() ): array {
	return array_merge(
		array(
			'key'          => enesdogan_key( $name ),
			'name'         => $name,
			'label'        => $label,
			'type'         => 'wysiwyg',
			'tabs'         => 'visual',
			'media_upload' => 0,
			'toolbar'      => 'basic',
		),
		$overrides
	);
}

/**
 * The reusable "hero slide" repeater.
 *
 * Used by the homepage (8 slides, matching the reference) and, with a lower
 * max, by service and sector pages.
 *
 * @return array<string,mixed>
 */
function enesdogan_field_slides( string $name = 'hero_slides', int $max = 8 ): array {
	return array(
		'key'          => enesdogan_key( $name ),
		'name'         => $name,
		'label'        => __( 'Diaporama', 'enesdogan' ),
		'type'         => 'repeater',
		'layout'       => 'block',
		'min'          => 1,
		'max'          => $max,
		'button_label' => __( 'Ajouter une image', 'enesdogan' ),
		'instructions' => __( 'Chaque image occupe toute la hauteur de l’écran et défile en fondu.', 'enesdogan' ),
		'sub_fields'   => array(
			enesdogan_field_image( $name . '_image', __( 'Image', 'enesdogan' ), array( 'required' => 1 ) ),
			enesdogan_field_text(
				$name . '_title',
				__( 'Titre', 'enesdogan' ),
				array( 'instructions' => __( 'Deux ou trois mots — chaque mot apparaît en cascade.', 'enesdogan' ) )
			),
			enesdogan_field_text( $name . '_subtitle', __( 'Sous-titre', 'enesdogan' ) ),
			enesdogan_field_text( $name . '_cta_label', __( 'Libellé du bouton', 'enesdogan' ) ),
			array(
				'key'           => enesdogan_key( $name . '_cta_url' ),
				'name'          => $name . '_cta_url',
				'label'         => __( 'Lien du bouton', 'enesdogan' ),
				'type'          => 'link',
				'return_format' => 'array',
			),
		),
	);
}

/**
 * The shared shape for a detail page — used by BOTH the six service hubs and
 * the four business sectors.
 *
 * @return array<int,array<string,mixed>>
 */
function enesdogan_detail_page_fields(): array {
	return array(
		enesdogan_field_slides( 'page_slides', 5 ),
		enesdogan_field_text( 'page_eyebrow', __( 'Sur-titre', 'enesdogan' ) ),
		enesdogan_field_text( 'page_subtitle', __( 'Sous-titre de la carte', 'enesdogan' ), array(
			'instructions' => __( 'Une ligne courte affichée sous le titre sur la page d’index.', 'enesdogan' ),
		) ),
		enesdogan_field_wysiwyg( 'page_intro', __( 'Introduction', 'enesdogan' ) ),

		array(
			'key'          => enesdogan_key( 'page_includes' ),
			'name'         => 'page_includes',
			'label'        => __( 'Ce qui est inclus', 'enesdogan' ),
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __( 'Ajouter une ligne', 'enesdogan' ),
			'sub_fields'   => array(
				enesdogan_field_text( 'include_title', __( 'Intitulé', 'enesdogan' ), array( 'required' => 1 ) ),
				enesdogan_field_textarea( 'include_detail', __( 'Détail', 'enesdogan' ), array( 'rows' => 2 ) ),
			),
		),

		array(
			'key'          => enesdogan_key( 'page_gallery' ),
			'name'         => 'page_gallery',
			'label'        => __( 'Galerie', 'enesdogan' ),
			'type'         => 'gallery',
			'return_format' => 'id',
			'insert'       => 'append',
			'instructions' => __( 'Les images doivent correspondre réellement au sujet de cette page.', 'enesdogan' ),
		),

		/*
		 * Pricing. The toggle — not a hardcoded list — decides whether the page
		 * shows "À partir de X €" with a booking button or "Sur devis" with a
		 * link to the contact page.
		 */
		array(
			'key'           => enesdogan_key( 'has_price' ),
			'name'          => 'has_price',
			'label'         => __( 'Tarif fixe ?', 'enesdogan' ),
			'type'          => 'true_false',
			'ui'            => 1,
			'default_value' => 1,
			'ui_on_text'    => __( 'À partir de', 'enesdogan' ),
			'ui_off_text'   => __( 'Sur devis', 'enesdogan' ),
			'instructions'  => __( 'Désactivez pour les prestations sur mesure (mariage complet, travail commercial) : la page affichera « Sur devis » et renverra vers le formulaire de contact.', 'enesdogan' ),
		),
		array(
			'key'               => enesdogan_key( 'starting_price' ),
			'name'              => 'starting_price',
			'label'             => __( 'Tarif de départ (€)', 'enesdogan' ),
			'type'              => 'number',
			'min'               => 0,
			'step'              => 10,
			'conditional_logic' => array(
				array(
					array(
						'field'    => enesdogan_key( 'has_price' ),
						'operator' => '==',
						'value'    => '1',
					),
				),
			),
		),
		array(
			'key'               => enesdogan_key( 'booking_url' ),
			'name'              => 'booking_url',
			'label'             => __( 'Lien de réservation', 'enesdogan' ),
			'type'              => 'url',
			'conditional_logic' => array(
				array(
					array(
						'field'    => enesdogan_key( 'has_price' ),
						'operator' => '==',
						'value'    => '1',
					),
				),
			),
		),

		// --- Reference /wedding-services/ blocks --------------------------
		enesdogan_field_text( 'svc_locations', __( 'Bandeau des lieux', 'enesdogan' ), array(
			'instructions' => __( 'Une ligne, ex. « Paris // Normandie // Provence ».', 'enesdogan' ),
		) ),
		array(
			'key'           => enesdogan_key( 'svc_slider_images' ),
			'name'          => 'svc_slider_images',
			'label'         => __( 'Galerie défilante', 'enesdogan' ),
			'type'          => 'gallery',
			'return_format' => 'id',
			'instructions'  => __( 'Bande pleine largeur qui défile horizontalement.', 'enesdogan' ),
		),
		enesdogan_field_text( 'svc_packages_title', __( 'Titre des formules', 'enesdogan' ) ),
		array(
			'key'          => enesdogan_key( 'svc_packages' ),
			'name'         => 'svc_packages',
			'label'        => __( 'Formules', 'enesdogan' ),
			'type'         => 'repeater',
			'layout'       => 'block',
			'button_label' => __( 'Ajouter une formule', 'enesdogan' ),
			'sub_fields'   => array(
				enesdogan_field_text( 'package_name', __( 'Nom', 'enesdogan' ) ),
				enesdogan_field_text( 'package_price', __( 'Tarif', 'enesdogan' ) ),
				enesdogan_field_textarea( 'package_items', __( 'Contenu (une ligne par élément)', 'enesdogan' ), array( 'rows' => 6 ) ),
			),
		),
		enesdogan_field_text( 'svc_experience_title', __( 'Titre du déroulé', 'enesdogan' ) ),
		array(
			'key'          => enesdogan_key( 'svc_experience' ),
			'name'         => 'svc_experience',
			'label'        => __( 'Déroulé', 'enesdogan' ),
			'type'         => 'repeater',
			'layout'       => 'row',
			'button_label' => __( 'Ajouter une étape', 'enesdogan' ),
			'sub_fields'   => array(
				enesdogan_field_text( 'step_title', __( 'Étape', 'enesdogan' ) ),
				enesdogan_field_textarea( 'step_text', __( 'Détail', 'enesdogan' ), array( 'rows' => 3 ) ),
			),
		),
		enesdogan_field_textarea( 'svc_travel_note', __( 'Note déplacement', 'enesdogan' ), array( 'rows' => 2 ) ),
		array(
			'key'          => enesdogan_key( 'svc_addons' ),
			'name'         => 'svc_addons',
			'label'        => __( 'Options', 'enesdogan' ),
			'type'         => 'repeater',
			'layout'       => 'table',
			'button_label' => __( 'Ajouter une option', 'enesdogan' ),
			'sub_fields'   => array(
				enesdogan_field_text( 'addon_name', __( 'Option', 'enesdogan' ) ),
				enesdogan_field_text( 'addon_price', __( 'Tarif', 'enesdogan' ) ),
				enesdogan_field_textarea( 'addon_note', __( 'Note (optionnel)', 'enesdogan' ), array( 'rows' => 2 ) ),
			),
		),
		array(
			'key'           => enesdogan_key( 'svc_photogrid_images' ),
			'name'          => 'svc_photogrid_images',
			'label'         => __( 'Mosaïque de photos', 'enesdogan' ),
			'type'          => 'gallery',
			'return_format' => 'id',
			'instructions'  => __( 'Grille en trois colonnes, hauteurs naturelles — mélangez portraits et paysages.', 'enesdogan' ),
		),
		enesdogan_field_text( 'svc_related_label', __( 'Sur-titre des articles liés', 'enesdogan' ) ),
		enesdogan_field_text( 'svc_related_category', __( 'Catégorie des articles liés', 'enesdogan' ) ),
		enesdogan_field_text( 'svc_closing_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
		array(
			'key'           => enesdogan_key( 'svc_closing_images' ),
			'name'          => 'svc_closing_images',
			'label'         => __( 'Images du bandeau final', 'enesdogan' ),
			'type'          => 'gallery',
			'return_format' => 'id',
			'min'           => 6,
			'max'           => 6,
		),

		array(
			'key'          => enesdogan_key( 'page_faq' ),
			'name'         => 'page_faq',
			'label'        => __( 'Questions fréquentes', 'enesdogan' ),
			'type'         => 'repeater',
			'layout'       => 'row',
			'button_label' => __( 'Ajouter une question', 'enesdogan' ),
			'instructions' => __( 'Les questions restent intégrées à cette page — elles ne créent jamais d’URL propre.', 'enesdogan' ),
			'sub_fields'   => array(
				enesdogan_field_text( 'faq_question', __( 'Question', 'enesdogan' ), array( 'required' => 1 ) ),
				enesdogan_field_textarea( 'faq_answer', __( 'Réponse', 'enesdogan' ), array( 'rows' => 4 ) ),
			),
		),
	);
}

/**
 * Register every field group.
 */
function enesdogan_register_field_groups(): void {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// --- Homepage -------------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_home',
			'title'    => __( 'Page d’accueil', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-home.php',
					),
				),
			),
			'fields'   => array(
				enesdogan_field_slides( 'hero_slides', 8 ),

				// Overlapping collage — exactly four images, in reference order:
				// large left, upper middle, tall right, lower middle.
				enesdogan_field_text( 'collage_heading', __( 'Titre du collage', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'collage_images' ),
					'name'          => 'collage_images',
					'label'         => __( 'Images du collage', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 4,
					'max'           => 4,
					'insert'        => 'append',
					'instructions'  => __( 'Quatre images, dans l’ordre : grande à gauche, haut-milieu, haute à droite, bas-milieu.', 'enesdogan' ),
				),

				enesdogan_field_text( 'stories_eyebrow', __( 'Sur-titre des histoires', 'enesdogan' ) ),

				// Service tagline row, shown just before the testimonials.
				enesdogan_field_text( 'tagline_eyebrow', __( 'Sur-titre de la ligne de services', 'enesdogan' ) ),
				enesdogan_field_text( 'tagline_text', __( 'Ligne de services', 'enesdogan' ), array(
					'instructions' => __( 'Une seule ligne, séparée par des tirets.', 'enesdogan' ),
				) ),

				// Closing strip — exactly six images.
				enesdogan_field_text( 'closing_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'closing_images' ),
					'name'          => 'closing_images',
					'label'         => __( 'Images du bandeau final', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 6,
					'max'           => 6,
					'insert'        => 'append',
					'instructions'  => __( 'Six images affichées en bande pleine largeur.', 'enesdogan' ),
				),

				enesdogan_field_text(
					'statement_words',
					__( 'Section manifeste', 'enesdogan' ),
					array(
						'instructions' => __( 'Trois mots séparés par des virgules — ex. « Vrai, Intentionnel, Précieux ».', 'enesdogan' ),
					)
				),
				enesdogan_field_textarea( 'statement_text', __( 'Texte du manifeste', 'enesdogan' ) ),

				enesdogan_field_text( 'journal_title', __( 'Titre de la section Journal', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'journal_count' ),
					'name'          => 'journal_count',
					'label'         => __( 'Nombre d’articles affichés', 'enesdogan' ),
					'type'          => 'number',
					'default_value' => 3,
					'min'           => 1,
					'max'           => 6,
				),

				enesdogan_field_image( 'about_image', __( 'Photo « À propos »', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'about_images' ),
					'name'          => 'about_images',
					'label'         => __( 'Collage « À propos »', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 3,
					'max'           => 3,
					'insert'        => 'append',
					'instructions'  => __( 'Trois images, dans l’ordre : petite en haut, grande à droite, moyenne au milieu.', 'enesdogan' ),
				),
				enesdogan_field_text( 'about_title', __( 'Titre « À propos »', 'enesdogan' ) ),
				enesdogan_field_wysiwyg( 'about_text', __( 'Texte « À propos »', 'enesdogan' ) ),

				enesdogan_field_text( 'testimonials_title', __( 'Titre des témoignages', 'enesdogan' ) ),

				enesdogan_field_image( 'cta_image', __( 'Image du bandeau final', 'enesdogan' ) ),
				enesdogan_field_text( 'cta_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
				enesdogan_field_text( 'cta_label', __( 'Libellé du bouton final', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'cta_url' ),
					'name'          => 'cta_url',
					'label'         => __( 'Lien du bouton final', 'enesdogan' ),
					'type'          => 'link',
					'return_format' => 'array',
				),
			),
		)
	);

	// --- Section hub (Services / Business index) -------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_hub',
			'title'    => __( 'Index de rubrique', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-index.php' ),
				),
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-brands.php' ),
				),
			),
			'fields'   => array(
				enesdogan_field_text( 'brands_category', __( 'Catégorie des marques', 'enesdogan' ) ),
				enesdogan_field_text( 'hub_eyebrow', __( 'Sur-titre', 'enesdogan' ) ),
				enesdogan_field_text( 'hub_kicker', __( 'Mention sous le titre', 'enesdogan' ) ),
				enesdogan_field_wysiwyg( 'page_intro', __( 'Introduction', 'enesdogan' ) ),
				enesdogan_field_text( 'hub_label_one', __( 'Libellé du 1er groupe', 'enesdogan' ) ),
				enesdogan_field_text( 'hub_label_two', __( 'Libellé du 2e groupe', 'enesdogan' ) ),
				enesdogan_field_text( 'hub_closing_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'hub_closing_images' ),
					'name'          => 'hub_closing_images',
					'label'         => __( 'Images du bandeau final', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 6,
					'max'           => 6,
				),
			),
		)
	);

	// --- About page -----------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_about',
			'title'    => __( 'Page « À propos »', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-about.php' ),
				),
			),
			'fields'   => array(
				enesdogan_field_image( 'about_banner_image', __( 'Image de bannière', 'enesdogan' ) ),
				enesdogan_field_text( 'about_banner_title', __( 'Titre de bannière', 'enesdogan' ) ),
				enesdogan_field_text( 'about_banner_subtitle', __( 'Sous-titre de bannière', 'enesdogan' ) ),

				enesdogan_field_text( 'about_intro_title', __( 'Titre « Voici moi »', 'enesdogan' ) ),
				enesdogan_field_wysiwyg( 'about_intro_text', __( 'Texte de présentation', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'about_intro_images' ),
					'name'          => 'about_intro_images',
					'label'         => __( 'Images de présentation', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 2,
					'max'           => 2,
					'instructions'  => __( 'Deux images : celle du milieu puis la grande de droite.', 'enesdogan' ),
				),
				enesdogan_field_text( 'about_intro_cta_label', __( 'Libellé du bouton', 'enesdogan' ) ),

				enesdogan_field_text( 'about_traits_eyebrow', __( 'Sur-titre — qualités', 'enesdogan' ) ),
				enesdogan_field_text( 'about_traits_words', __( 'Qualités (4, séparées par des virgules)', 'enesdogan' ) ),

				enesdogan_field_image( 'about_video_image', __( 'Image du bandeau vidéo', 'enesdogan' ) ),
				enesdogan_field_text( 'about_video_title', __( 'Titre du bandeau vidéo', 'enesdogan' ) ),
				enesdogan_field_text( 'about_video_subtitle', __( 'Sous-titre du bandeau vidéo', 'enesdogan' ) ),
				array(
					'key'          => enesdogan_key( 'about_video_url' ),
					'name'         => 'about_video_url',
					'label'        => __( 'Lien de la vidéo', 'enesdogan' ),
					'type'         => 'url',
					'instructions' => __( 'Laissez vide pour afficher une image fixe sans bouton de lecture.', 'enesdogan' ),
				),

				enesdogan_field_text( 'about_facts_title', __( 'Titre « faits »', 'enesdogan' ) ),
				enesdogan_field_wysiwyg( 'about_facts_text', __( 'Texte « faits »', 'enesdogan' ) ),
				enesdogan_field_image( 'about_facts_image', __( 'Image « faits »', 'enesdogan' ) ),

				enesdogan_field_text( 'about_obsession_title', __( 'Titre « obsession »', 'enesdogan' ) ),
				enesdogan_field_wysiwyg( 'about_obsession_text', __( 'Texte « obsession »', 'enesdogan' ) ),
				enesdogan_field_image( 'about_obsession_image', __( 'Image « obsession »', 'enesdogan' ) ),
				enesdogan_field_text( 'about_obsession_cta_label', __( 'Libellé du bouton « obsession »', 'enesdogan' ) ),

				enesdogan_field_text( 'about_traits2_eyebrow', __( 'Sur-titre — collaboration', 'enesdogan' ) ),
				enesdogan_field_text( 'about_traits2_words', __( 'Mots (4, séparés par des virgules)', 'enesdogan' ) ),
				enesdogan_field_text( 'about_cta_label', __( 'Libellé du bouton central', 'enesdogan' ) ),

				enesdogan_field_text( 'about_kudos_title', __( 'Titre des témoignages', 'enesdogan' ) ),
				enesdogan_field_text( 'about_links_eyebrow', __( 'Sur-titre « plus de liens »', 'enesdogan' ) ),

				enesdogan_field_text( 'about_closing_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'about_closing_images' ),
					'name'          => 'about_closing_images',
					'label'         => __( 'Images du bandeau final', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 6,
					'max'           => 6,
				),
			),
		)
	);

	// --- Service hubs and Business sectors (identical shape) -------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_detail',
			'title'    => __( 'Contenu de la page', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-service.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-sector.php',
					),
				),
				array(
					array(
						'param'    => 'page_template',
						'operator' => '==',
						'value'    => 'templates/page-portfolio.php',
					),
				),
			),
			'fields'   => enesdogan_detail_page_fields(),
		)
	);

	// --- Contact page ----------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_contact',
			'title'    => __( 'Page Contact', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-contact.php' ),
				),
			),
			'fields'   => array(
				enesdogan_field_text( 'page_eyebrow', __( 'Sur-titre', 'enesdogan' ) ),
				enesdogan_field_slides( 'page_slides', 1 ),
				enesdogan_field_text( 'contact_dialogue_title', __( 'Titre du bloc « dialogue »', 'enesdogan' ) ),
				enesdogan_field_textarea( 'contact_dialogue_text', __( 'Texte du bloc « dialogue »', 'enesdogan' ), array( 'rows' => 3 ) ),
				enesdogan_field_text( 'contact_pro_title', __( 'Titre du bloc professionnels', 'enesdogan' ) ),
				enesdogan_field_textarea( 'contact_pro_text', __( 'Texte du bloc professionnels', 'enesdogan' ), array( 'rows' => 3 ) ),
			),
		)
	);

	// --- Journal archive page -------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_journal_page',
			'title'    => __( 'Page Journal', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_type', 'operator' => '==', 'value' => 'posts_page' ),
				),
			),
			'fields'   => array(
				enesdogan_field_wysiwyg( 'page_intro', __( 'Introduction', 'enesdogan' ) ),
				enesdogan_field_text( 'journal_cta_title', __( 'Titre du bandeau', 'enesdogan' ) ),
				enesdogan_field_textarea( 'journal_cta_text', __( 'Texte du bandeau', 'enesdogan' ), array( 'rows' => 3 ) ),
				enesdogan_field_text( 'journal_cta_label', __( 'Libellé du bouton', 'enesdogan' ) ),
				enesdogan_field_image( 'journal_cta_image', __( 'Image du bandeau', 'enesdogan' ) ),
				enesdogan_field_text( 'journal_closing_title', __( 'Titre du bandeau final', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'journal_closing_images' ),
					'name'          => 'journal_closing_images',
					'label'         => __( 'Images du bandeau final', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'min'           => 6,
					'max'           => 6,
				),
			),
		)
	);

	// --- Journal articles -----------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_journal',
			'title'    => __( 'Détails de l’article', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'post',
					),
				),
			),
			'fields'   => array(
				enesdogan_field_text( 'article_standfirst', __( 'Chapô', 'enesdogan' ), array(
					'instructions' => __( 'Une phrase d’accroche affichée sous le titre.', 'enesdogan' ),
				) ),
				enesdogan_field_text( 'article_location', __( 'Lieu', 'enesdogan' ), array(
					'placeholder' => __( 'Paris, Trocadéro', 'enesdogan' ),
				) ),
				array(
					'key'          => enesdogan_key( 'article_gallery' ),
					'name'         => 'article_gallery',
					'label'        => __( 'Galerie de l’article', 'enesdogan' ),
					'type'         => 'gallery',
					'return_format' => 'id',
				),
			),
		)
	);

	// --- Testimonials ----------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_kudos',
			'title'    => __( 'Témoignage', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'enesdogan_kudos',
					),
				),
			),
			'fields'   => array(
				enesdogan_field_text( 'kudos_author', __( 'Nom', 'enesdogan' ), array( 'required' => 1 ) ),
				enesdogan_field_text( 'kudos_context', __( 'Prestation / lieu', 'enesdogan' ) ),
			),
		)
	);

	// --- Per-page SEO ----------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_seo',
			'title'    => __( 'Référencement', 'enesdogan' ),
			'position' => 'side',
			'location' => array(
				array(
					array( 'param' => 'post_type', 'operator' => '==', 'value' => 'page' ),
				),
				array(
					array( 'param' => 'post_type', 'operator' => '==', 'value' => 'post' ),
				),
			),
			'fields'   => array(
				enesdogan_field_text(
					'seo_title',
					__( 'Titre méta', 'enesdogan' ),
					array( 'maxlength' => 60, 'instructions' => __( '60 caractères maximum.', 'enesdogan' ) )
				),
				enesdogan_field_textarea(
					'seo_description',
					__( 'Description méta', 'enesdogan' ),
					array( 'maxlength' => 160, 'rows' => 3, 'instructions' => __( '160 caractères maximum. Doit décrire cette page précisément.', 'enesdogan' ) )
				),
				enesdogan_field_image( 'seo_image', __( 'Image de partage', 'enesdogan' ) ),
			),
		)
	);

	// --- Options: announcement bar --------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_announcement',
			'title'    => __( 'Bandeau promotionnel', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'options_page', 'operator' => '==', 'value' => 'enesdogan-announcement' ),
				),
			),
			'fields'   => array(
				array(
					'key'           => enesdogan_key( 'announcement_enabled' ),
					'name'          => 'announcement_enabled',
					'label'         => __( 'Afficher le bandeau', 'enesdogan' ),
					'type'          => 'true_false',
					'ui'            => 1,
					'default_value' => 0,
				),
				enesdogan_field_text(
					'announcement_campaign_id',
					__( 'Identifiant de campagne', 'enesdogan' ),
					array(
						'instructions' => __( 'Ex. « proposal-2027 ». Changez-le pour relancer le bandeau auprès des visiteurs qui l’avaient fermé.', 'enesdogan' ),
						'placeholder'  => 'proposal-2027',
					)
				),
				enesdogan_field_text( 'announcement_text', __( 'Texte', 'enesdogan' ) ),
				enesdogan_field_text( 'announcement_code', __( 'Code affiché', 'enesdogan' ), array(
					'instructions' => __( 'Texte d’affichage uniquement : aucune réduction n’est appliquée automatiquement.', 'enesdogan' ),
				) ),
				enesdogan_field_text( 'announcement_cta_label', __( 'Libellé du lien', 'enesdogan' ) ),
				array(
					'key'   => enesdogan_key( 'announcement_cta_url' ),
					'name'  => 'announcement_cta_url',
					'label' => __( 'URL du lien', 'enesdogan' ),
					'type'  => 'url',
				),
			),
		)
	);

	// --- Options: identity ----------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_identity',
			'title'    => __( 'Identité & contact', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'options_page', 'operator' => '==', 'value' => 'enesdogan-identity' ),
				),
			),
			'fields'   => array(
				enesdogan_field_text( 'wordmark_name', __( 'Nom (ligne 1)', 'enesdogan' ), array( 'default_value' => 'Enes Dogan' ) ),
				enesdogan_field_text( 'wordmark_suffix', __( 'Mention (ligne 2)', 'enesdogan' ), array( 'default_value' => 'Photography' ) ),
				/*
				 * The photographer as a person, not just as a brand. These feed
				 * the Person node in the structured-data graph — without them
				 * Google reads "Enes Dogan" as a byline rather than as a
				 * photographer working in Paris.
				 */
				enesdogan_field_text(
					'person_name',
					__( 'Nom du photographe', 'enesdogan' ),
					array(
						'default_value' => 'Enes Dogan',
						'instructions'  => __( 'Identique dans toutes les langues — un nom propre ne se traduit pas.', 'enesdogan' ),
					)
				),
				enesdogan_field_text(
					'person_job_title',
					__( 'Intitulé du métier', 'enesdogan' ),
					array( 'default_value' => 'Photographe de mariage' )
				),
				enesdogan_field_textarea(
					'person_bio',
					__( 'Biographie courte', 'enesdogan' ),
					array( 'instructions' => __( 'Une ou deux phrases : le métier et la ville.', 'enesdogan' ) )
				),
				enesdogan_field_image( 'person_image', __( 'Portrait', 'enesdogan' ) ),
				enesdogan_field_textarea(
					'person_knows_about',
					__( 'Domaines d’expertise', 'enesdogan' ),
					array(
						'rows'         => 2,
						'instructions' => __( 'Un domaine par ligne. Ex. : Photographie de mariage, Demande en mariage, Elopement.', 'enesdogan' ),
					)
				),

				enesdogan_field_text( 'contact_email', __( 'E-mail', 'enesdogan' ) ),
				enesdogan_field_text( 'contact_phone', __( 'Téléphone', 'enesdogan' ) ),
				enesdogan_field_text( 'contact_city', __( 'Ville', 'enesdogan' ), array( 'default_value' => 'Paris, France' ) ),
				array(
					'key'          => enesdogan_key( 'google_review_url' ),
					'name'         => 'google_review_url',
					'label'        => __( 'Lien avis Google', 'enesdogan' ),
					'type'         => 'url',
					'instructions' => __( 'Le lien court "Écrire un avis" depuis la fiche Google Business — étoiles et texte vides, à remplir par le client.', 'enesdogan' ),
				),
				array(
					'key'          => enesdogan_key( 'social_links' ),
					'name'         => 'social_links',
					'label'        => __( 'Réseaux sociaux', 'enesdogan' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Ajouter un réseau', 'enesdogan' ),
					'sub_fields'   => array(
						enesdogan_field_text( 'social_label', __( 'Nom', 'enesdogan' ) ),
						array(
							'key'   => enesdogan_key( 'social_url' ),
							'name'  => 'social_url',
							'label' => __( 'URL', 'enesdogan' ),
							'type'  => 'url',
						),
					),
				),
				/*
				 * Google Business rating, republished as structured data.
				 *
				 * Kept in fields rather than hard-coded because the count moves every
				 * time a client leaves a review, and a stale number here is a false
				 * claim rather than a rounding error. Leave either empty and the
				 * aggregateRating node is dropped entirely.
				 */
				array(
					'key'          => enesdogan_key( 'gbp_rating_value' ),
					'name'         => 'gbp_rating_value',
					'label'        => __( 'Note Google (sur 5)', 'enesdogan' ),
					'type'         => 'number',
					'min'          => 1,
					'max'          => 5,
					'step'         => 0.1,
					'instructions' => __( 'Note moyenne de la fiche Google Business. À mettre à jour quand elle change.', 'enesdogan' ),
				),
				array(
					'key'          => enesdogan_key( 'gbp_review_count' ),
					'name'         => 'gbp_review_count',
					'label'        => __( 'Nombre d\'avis Google', 'enesdogan' ),
					'type'         => 'number',
					'min'          => 0,
					'step'         => 1,
					'instructions' => __( 'Nombre total d\'avis sur la fiche Google Business. À mettre à jour quand il change.', 'enesdogan' ),
				),
			),
		)
	);

	/*
	 * --- Location pages --------------------------------------------------
	 *
	 * One page per Paris landmark, hung under the prestation it serves. The
	 * fields are deliberately specific — permit rules, best light, how busy it
	 * gets — because a location page that only restates the service copy with
	 * the landmark swapped in is a doorway page, and Google treats it as one.
	 * Asking for the practical detail up front is what keeps these pages worth
	 * publishing.
	 */
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_location',
			'title'    => __( 'Lieu de séance', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'page_template', 'operator' => '==', 'value' => 'templates/page-location.php' ),
				),
			),
			'fields'   => array(
				enesdogan_field_slides( 'page_slides', 3 ),
				enesdogan_field_text(
					'location_name',
					__( 'Nom du lieu', 'enesdogan' ),
					array( 'instructions' => __( 'Tel qu’on le nomme sur place. Ex. : Trocadéro, Pont Alexandre III.', 'enesdogan' ) )
				),
				enesdogan_field_text( 'location_district', __( 'Arrondissement', 'enesdogan' ) ),
				enesdogan_field_wysiwyg(
					'location_intro',
					__( 'Pourquoi ce lieu', 'enesdogan' ),
					array( 'instructions' => __( 'Ce que ce lieu apporte à vos images — pas une description touristique.', 'enesdogan' ) )
				),
				enesdogan_field_textarea(
					'location_best_time',
					__( 'Meilleur moment', 'enesdogan' ),
					array( 'instructions' => __( 'Heure, lumière, saison. Soyez concret.', 'enesdogan' ) )
				),
				enesdogan_field_textarea(
					'location_crowds',
					__( 'Affluence', 'enesdogan' ),
					array( 'instructions' => __( 'À quoi s’attendre, et comment on compose avec.', 'enesdogan' ) )
				),
				enesdogan_field_textarea(
					'location_permit',
					__( 'Autorisations', 'enesdogan' ),
					array( 'instructions' => __( 'Règles de tournage / photographie sur place, s’il y en a.', 'enesdogan' ) )
				),
				enesdogan_field_textarea( 'location_access', __( 'Accès', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'location_service' ),
					'name'          => 'location_service',
					'label'         => __( 'Prestation associée', 'enesdogan' ),
					'instructions'  => __( 'Relie ce lieu à la prestation qu’il illustre.', 'enesdogan' ),
					'type'          => 'post_object',
					'post_type'     => array( 'page' ),
					'return_format' => 'id',
					'allow_null'    => 1,
				),
				array(
					'key'           => enesdogan_key( 'location_gallery' ),
					'name'          => 'location_gallery',
					'label'         => __( 'Galerie du lieu', 'enesdogan' ),
					'type'          => 'gallery',
					'return_format' => 'id',
					'insert'        => 'append',
					'instructions'  => __( 'Uniquement des images réellement faites sur place.', 'enesdogan' ),
				),
			),
		)
	);

	// --- Options: site structure -----------------------------------------
	/*
	 * Templates used to find the hub pages by slug, which broke the moment a
	 * slug changed and would have returned the French page on every translated
	 * site. Holding the references here keeps them stable across renames and
	 * lets Polylang resolve the right page per language.
	 */
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_structure',
			'title'    => __( 'Structure du site', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'options_page', 'operator' => '==', 'value' => 'enesdogan-structure' ),
				),
			),
			'fields'   => array(
				array(
					'key'           => enesdogan_key( 'services_hub_page' ),
					'name'          => 'services_hub_page',
					'label'         => __( 'Page « Prestations »', 'enesdogan' ),
					'instructions'  => __( 'Page parente des prestations. Sert à lister les prestations dans le pied de page.', 'enesdogan' ),
					'type'          => 'post_object',
					'post_type'     => array( 'page' ),
					'return_format' => 'id',
					'allow_null'    => 1,
				),
				array(
					'key'           => enesdogan_key( 'business_hub_page' ),
					'name'          => 'business_hub_page',
					'label'         => __( 'Page « Professionnels »', 'enesdogan' ),
					'instructions'  => __( 'Page parente des secteurs professionnels.', 'enesdogan' ),
					'type'          => 'post_object',
					'post_type'     => array( 'page' ),
					'return_format' => 'id',
					'allow_null'    => 1,
				),
			),
		)
	);

	// --- Options: footer -------------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_footer',
			'title'    => __( 'Pied de page', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'options_page', 'operator' => '==', 'value' => 'enesdogan-footer' ),
				),
			),
			'fields'   => array(
				enesdogan_field_textarea( 'footer_tagline', __( 'Accroche', 'enesdogan' ) ),
				enesdogan_field_text( 'footer_copyright', __( 'Mention de copyright', 'enesdogan' ) ),

				// The booking band that opens the footer.
				enesdogan_field_text( 'footer_cta_title', __( 'Titre de l’appel à l’action', 'enesdogan' ) ),
				enesdogan_field_textarea( 'footer_cta_text', __( 'Texte de l’appel à l’action', 'enesdogan' ) ),
				enesdogan_field_text( 'footer_cta_label', __( 'Libellé du bouton', 'enesdogan' ) ),
				array(
					'key'           => enesdogan_key( 'footer_cta_page' ),
					'name'          => 'footer_cta_page',
					'label'         => __( 'Page du bouton', 'enesdogan' ),
					'type'          => 'post_object',
					'post_type'     => array( 'page' ),
					'return_format' => 'id',
					'allow_null'    => 1,
				),
			),
		)
	);

	// --- Options: gift cards ---------------------------------------------
	acf_add_local_field_group(
		array(
			'key'      => 'group_enesdogan_giftcards',
			'title'    => __( 'Cartes cadeaux', 'enesdogan' ),
			'position' => 'acf_after_title',
			'location' => array(
				array(
					array( 'param' => 'options_page', 'operator' => '==', 'value' => 'enesdogan-giftcards' ),
				),
			),
			'fields'   => array(
				array(
					'key'          => enesdogan_key( 'giftcard_presets' ),
					'name'         => 'giftcard_presets',
					'label'        => __( 'Montants proposés (€)', 'enesdogan' ),
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => __( 'Ajouter un montant', 'enesdogan' ),
					'sub_fields'   => array(
						array(
							'key'   => enesdogan_key( 'giftcard_preset_amount' ),
							'name'  => 'giftcard_preset_amount',
							'label' => __( 'Montant', 'enesdogan' ),
							'type'  => 'number',
							'min'   => 0,
							'step'  => 10,
						),
					),
				),
				array(
					'key'           => enesdogan_key( 'giftcard_min' ),
					'name'          => 'giftcard_min',
					'label'         => __( 'Montant libre minimum (€)', 'enesdogan' ),
					'type'          => 'number',
					'default_value' => 50,
					'instructions'  => __( 'Un plancher évite d’émettre une carte inférieure au prix réel d’une séance.', 'enesdogan' ),
				),
				array(
					'key'           => enesdogan_key( 'giftcard_max' ),
					'name'          => 'giftcard_max',
					'label'         => __( 'Montant libre maximum (€)', 'enesdogan' ),
					'type'          => 'number',
					'default_value' => 2000,
				),
				array(
					'key'   => enesdogan_key( 'giftcard_product' ),
					'name'  => 'giftcard_product',
					'label' => __( 'Produit WooCommerce associé', 'enesdogan' ),
					'type'  => 'post_object',
					'post_type' => array( 'product' ),
					'return_format' => 'id',
					'ui'    => 1,
				),
			),
		)
	);
}
add_action( 'acf/init', 'enesdogan_register_field_groups' );

/**
 * Keep ACF's JSON sync directory inside the theme so field changes made in the
 * admin are captured as versionable files.
 */
function enesdogan_acf_json_save_point( string $path ): string {
	return ENESDOGAN_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'enesdogan_acf_json_save_point' );

/**
 * Load ACF JSON from the theme.
 *
 * @param array<int,string> $paths Load paths.
 * @return array<int,string>
 */
function enesdogan_acf_json_load_point( array $paths ): array {
	return array( ENESDOGAN_DIR . '/acf-json' );
}
add_filter( 'acf/settings/load_json', 'enesdogan_acf_json_load_point' );
