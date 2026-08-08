<?php
/**
 * Editor tooling.
 *
 * The site's content lives in ACF fields, which are editable in wp-admin — but
 * finding *which* of 114 images is a placeholder, and knowing how many are
 * left to replace, is not something the stock admin makes easy. These helpers
 * close that gap.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Page templates whose content is 100% ACF — the block editor's own content
 * area is never read by any of them (verified: zero `the_content()` calls).
 *
 * Contrast with page-service.php, page-index.php and the like, where an
 * editor might legitimately add extra prose in the classic content area on
 * top of the ACF fields — those keep the editor.
 *
 * @return array<int,string>
 */
function enesdogan_acf_only_templates(): array {
	return array(
		'templates/page-home.php',
		'templates/page-about.php',
		'templates/page-sector.php',
		'templates/page-location.php',
	);
}

/**
 * Every page template that carries an `acf_after_title` field group keyed to
 * a `page_template` location rule (see inc/acf/fields.php). Kept as its own
 * list — separate from enesdogan_acf_only_templates() — because it drives a
 * different decision: which templates need the classic edit screen at all,
 * not which ones additionally lose the content editor.
 *
 * @return array<int,string>
 */
function enesdogan_acf_after_title_templates(): array {
	return array(
		'templates/page-home.php',
		'templates/page-index.php',
		'templates/page-brands.php',
		'templates/page-about.php',
		'templates/page-service.php',
		'templates/page-sector.php',
		'templates/page-portfolio.php',
		'templates/page-contact.php',
		'templates/page-location.php',
	);
}

/**
 * Force the classic edit screen on templates with an `acf_after_title` field
 * group.
 *
 * ACF's block-editor support for that position works by using JS to move a
 * meta box from the editor's default "Meta Boxes" drawer up to right after
 * the title, once the block editor has mounted. On this WP/ACF pairing that
 * relocation silently fails — the fields stay parked in the collapsed drawer
 * at the bottom of the screen, and the page reads as a blank canvas. That's
 * exactly the complaint this fixes.
 *
 * The classic screen doesn't have this failure mode: `acf_after_title` there
 * is a plain `do_action( 'edit_form_after_title' )` call, unconditionally
 * reliable since WordPress 3.x, no DOM-selector guesswork involved. Losing
 * the block editor's own canvas is not a real loss on these templates — it's
 * either unused (the four in enesdogan_acf_only_templates()) or optional
 * prose that TinyMCE handles fine.
 */
function enesdogan_classic_editor_for_acf_pages( bool $use_block_editor, WP_Post $post ): bool {
	if ( 'page' !== $post->post_type ) {
		return $use_block_editor;
	}

	$template = (string) get_post_meta( $post->ID, '_wp_page_template', true );

	if ( in_array( $template, enesdogan_acf_after_title_templates(), true ) ) {
		return false;
	}

	return $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'enesdogan_classic_editor_for_acf_pages', 10, 2 );

/**
 * Hide the content editor entirely on pages where it does nothing.
 *
 * A page built entirely from ACF fields still shipped an empty content area
 * — confusing enough that it was the subject of an actual complaint.
 * `remove_post_type_support()` is normally global for a post type, but
 * 'page' covers templates that do need the editor (page-contact.php,
 * page-giftcards.php use it as required or optional intro copy), so this
 * only calls it for the specific post being edited, on the hook that fires
 * early enough to affect that edit screen.
 *
 * A newly created page has no template yet — Page Attributes only offers one
 * after the first save — so the editor still shows once on a brand new page.
 * Not worth solving: it disappears the moment the template is chosen and saved.
 */
function enesdogan_hide_editor_for_acf_pages(): void {
	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return;
	}

	$template = (string) get_post_meta( $post_id, '_wp_page_template', true );

	if ( in_array( $template, enesdogan_acf_only_templates(), true ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'load-post.php', 'enesdogan_hide_editor_for_acf_pages' );

/**
 * Count the placeholder images still in the library.
 */
function enesdogan_placeholder_count(): int {
	$cached = wp_cache_get( 'enesdogan_placeholder_count', 'enesdogan' );

	if ( false !== $cached ) {
		return (int) $cached;
	}

	global $wpdb;

	$count = (int) $wpdb->get_var(
		"SELECT COUNT(*) FROM {$wpdb->postmeta}
		 WHERE meta_key = '_enesdogan_placeholder' AND meta_value = '1'"
	);

	wp_cache_set( 'enesdogan_placeholder_count', $count, 'enesdogan', 5 * MINUTE_IN_SECONDS );

	return $count;
}

/**
 * Add a "Placeholders only" filter to the media library list view.
 *
 * Without it there is no way to see, at a glance, which images still need
 * replacing before launch.
 */
function enesdogan_media_filter_dropdown(): void {
	$screen = get_current_screen();

	if ( ! $screen || 'upload' !== $screen->id ) {
		return;
	}

	$current = isset( $_GET['enesdogan_placeholder'] ) ? sanitize_key( wp_unslash( $_GET['enesdogan_placeholder'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<select name="enesdogan_placeholder">
		<option value=""><?php esc_html_e( 'Toutes les images', 'enesdogan' ); ?></option>
		<option value="yes" <?php selected( $current, 'yes' ); ?>>
			<?php
			printf(
				/* translators: %d: number of placeholder images. */
				esc_html__( 'Images à remplacer (%d)', 'enesdogan' ),
				enesdogan_placeholder_count()
			);
			?>
		</option>
		<option value="no" <?php selected( $current, 'no' ); ?>>
			<?php esc_html_e( 'Photographies définitives', 'enesdogan' ); ?>
		</option>
	</select>
	<?php
}
add_action( 'restrict_manage_posts', 'enesdogan_media_filter_dropdown' );

/**
 * Apply the media library filter.
 *
 * @param WP_Query $query Admin query.
 */
function enesdogan_media_filter_query( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || 'upload' !== $screen->id ) {
		return;
	}

	$filter = isset( $_GET['enesdogan_placeholder'] ) ? sanitize_key( wp_unslash( $_GET['enesdogan_placeholder'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( 'yes' === $filter ) {
		$query->set( 'meta_key', '_enesdogan_placeholder' );
		$query->set( 'meta_value', '1' );
	} elseif ( 'no' === $filter ) {
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => '_enesdogan_placeholder',
					'compare' => 'NOT EXISTS',
				),
			)
		);
	}
}
add_action( 'pre_get_posts', 'enesdogan_media_filter_query' );

/**
 * Mark a replaced image as no longer a placeholder.
 *
 * When an editor uploads a real photograph over a placeholder — or edits the
 * title to drop the flag word — the marker should go with it, so the counter
 * stays honest.
 *
 * @param array $data    Attachment data.
 * @param int   $post_id Attachment ID.
 * @return array
 */
function enesdogan_clear_placeholder_flag( array $data, $post_id = 0 ): array {
	if ( $post_id && false === stripos( (string) ( $data['post_title'] ?? '' ), 'PLACEHOLDER' ) ) {
		delete_post_meta( (int) $post_id, '_enesdogan_placeholder' );
		wp_cache_delete( 'enesdogan_placeholder_count', 'enesdogan' );
	}

	return $data;
}
add_filter( 'wp_insert_attachment_data', 'enesdogan_clear_placeholder_flag', 10, 2 );

/**
 * Count the sample testimonials still on the site.
 *
 * The seeded ones are invented copy filling a design block. They stay visible
 * as a layout placeholder but are held out of Review structured data, because
 * publishing invented customer quotes as machine-readable reviews is a
 * pratique commerciale trompeuse under the French Code de la consommation —
 * and breaches Google's review policy. This keeps the count in front of an
 * editor until real words replace them.
 */
function enesdogan_sample_testimonial_count(): int {
	$ids = get_posts(
		array(
			'post_type'      => 'enesdogan_kudos',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_enesdogan_sample',
			'meta_value'     => '1',
		)
	);

	return count( $ids );
}

/**
 * Dashboard summary: what still needs doing before launch.
 */
function enesdogan_dashboard_widget(): void {
	wp_add_dashboard_widget(
		'enesdogan_status',
		__( 'Avant la mise en ligne', 'enesdogan' ),
		static function (): void {
			$placeholders = enesdogan_placeholder_count();
			$enquiries    = (int) wp_count_posts( 'enesdogan_enquiry' )->publish;

			$items = array(
				array(
					'done'  => 0 === $placeholders,
					/* translators: %d: number of placeholder images left. */
					'label' => sprintf( __( '%d images à remplacer par les photographies d’Enes', 'enesdogan' ), $placeholders ),
					'url'   => admin_url( 'upload.php?enesdogan_placeholder=yes' ),
				),
				array(
					'done'  => false,
					'label' => __( 'Configurer l’envoi d’e-mails (SMTP)', 'enesdogan' ),
					'url'   => '',
				),
				array(
					'done'  => false,
					'label' => __( 'Ajouter une véritable passerelle de paiement', 'enesdogan' ),
					'url'   => admin_url( 'admin.php?page=wc-settings&tab=checkout' ),
				),
				array(
					'done'  => false,
					'label' => __( 'Remplacer les marques d’exemple par de vrais clients', 'enesdogan' ),
					'url'   => admin_url( 'edit.php?category_name=marques-en-lumiere' ),
				),
				array(
					'done'  => 0 === enesdogan_sample_testimonial_count(),
					'label' => sprintf(
						/* translators: %d: number of sample testimonials still published. */
						__( '%d témoignages d’exemple — les remplacer par de vrais avis', 'enesdogan' ),
						enesdogan_sample_testimonial_count()
					),
					'url'   => admin_url( 'edit.php?post_type=enesdogan_kudos' ),
				),
			);

			echo '<ul style="margin:0">';

			foreach ( $items as $item ) {
				printf(
					'<li style="margin-bottom:.5rem">%s %s</li>',
					$item['done'] ? '✅' : '⬜',
					$item['url']
						? sprintf( '<a href="%s">%s</a>', esc_url( $item['url'] ), esc_html( $item['label'] ) )
						: esc_html( $item['label'] )
				);
			}

			echo '</ul>';

			printf(
				'<p style="margin-bottom:0"><strong>%s</strong> %s</p>',
				esc_html__( 'Demandes reçues :', 'enesdogan' ),
				sprintf(
					'<a href="%s">%d</a>',
					esc_url( admin_url( 'edit.php?post_type=enesdogan_enquiry' ) ),
					$enquiries
				)
			);
		}
	);
}
add_action( 'wp_dashboard_setup', 'enesdogan_dashboard_widget' );

/**
 * Point editors at the page that actually controls the front page.
 *
 * The homepage is an ACF-driven page template, which is not obvious from the
 * Pages list.
 */
function enesdogan_page_row_hint( array $actions, WP_Post $post ): array {
	$template = (string) get_post_meta( $post->ID, '_wp_page_template', true );

	$hints = array(
		'templates/page-home.php'      => __( 'Contenu de la page d’accueil', 'enesdogan' ),
		'templates/page-about.php'     => __( 'Contenu de la page À propos', 'enesdogan' ),
		'templates/page-service.php'   => __( 'Prestation', 'enesdogan' ),
		'templates/page-sector.php'    => __( 'Secteur professionnel', 'enesdogan' ),
		'templates/page-index.php'     => __( 'Index de rubrique', 'enesdogan' ),
		'templates/page-brands.php'    => __( 'Marques en lumière', 'enesdogan' ),
		'templates/page-contact.php'   => __( 'Contact', 'enesdogan' ),
		'templates/page-portfolio.php' => __( 'Portfolio', 'enesdogan' ),
	);

	if ( isset( $hints[ $template ] ) ) {
		$actions['enesdogan_hint'] = '<span style="color:#646970">' . esc_html( $hints[ $template ] ) . '</span>';
	}

	return $actions;
}
add_filter( 'page_row_actions', 'enesdogan_page_row_hint', 10, 2 );

/**
 * Media categories.
 *
 * The library has no folders out of the box, and with four languages'
 * worth of imagery on the way, "which of 115 files is the Trocadéro one"
 * only gets harder. `category` already ships with the UI this needs —
 * a column, a Quick Edit control, list-table filtering — the only thing
 * missing is attaching it to attachments, which is the documented way to
 * do this without a plugin.
 *
 * Only visible in List View (the icon next to the upload button, beside
 * Grid View) — the Grid/modal view does not render custom taxonomy
 * controls inline, that is a WordPress limitation this cannot route
 * around without a JS build of its own.
 */
function enesdogan_register_media_categories(): void {
	register_taxonomy_for_object_type( 'category', 'attachment' );
}
add_action( 'init', 'enesdogan_register_media_categories' );

/**
 * Add a category filter dropdown to the media list table, matching the
 * placeholder filter already there.
 */
function enesdogan_media_category_filter(): void {
	$screen = get_current_screen();

	if ( ! $screen || 'upload' !== $screen->id ) {
		return;
	}

	wp_dropdown_categories(
		array(
			'show_option_all' => __( 'Toutes les catégories', 'enesdogan' ),
			'taxonomy'         => 'category',
			'name'             => 'enesdogan_media_cat',
			'selected'         => isset( $_GET['enesdogan_media_cat'] ) ? (int) $_GET['enesdogan_media_cat'] : 0, // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			'hierarchical'     => true,
			'hide_empty'       => false,
			'value_field'      => 'term_id',
		)
	);
}
add_action( 'restrict_manage_posts', 'enesdogan_media_category_filter' );

/**
 * Apply the media category filter.
 *
 * @param WP_Query $query Admin query.
 */
function enesdogan_media_category_filter_query( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || 'upload' !== $screen->id ) {
		return;
	}

	$cat = isset( $_GET['enesdogan_media_cat'] ) ? (int) $_GET['enesdogan_media_cat'] : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( $cat ) {
		$query->set( 'cat', $cat );
	}
}
add_action( 'pre_get_posts', 'enesdogan_media_category_filter_query' );

/*
 * --- List-table columns for Pages and Media ------------------------------
 *
 * With 128 pages across four languages, the stock Pages table (title, author,
 * date) tells an editor almost nothing: which template a page runs, what it
 * sits under, and which photo it leads with are all invisible until you open
 * it. Same story in the media library, where the one field that matters most
 * for SEO and screen readers — the alt text — is only visible one attachment
 * at a time.
 *
 * Admin Columns Pro is installed and is meant to cover exactly this, but its
 * settings screen cannot persist a column layout in this build: every save
 * leaves its `wp_admin_columns` table empty and the Save button inert. These
 * four hooks are WordPress core, need no plugin, and cost nothing to keep —
 * so the capability survives regardless of what happens to that plugin.
 */

/**
 * Add Featured Image, Template and Parent to the Pages table.
 *
 * @param array<string,string> $columns
 * @return array<string,string>
 */
function enesdogan_page_columns( array $columns ): array {
	$insert = array(
		'enesdogan_thumb'    => __( 'Image', 'enesdogan' ),
		'enesdogan_template' => __( 'Modèle', 'enesdogan' ),
		'enesdogan_parent'   => __( 'Parent', 'enesdogan' ),
	);

	/*
	 * Rebuilt rather than appended: the language flags Polylang adds and the
	 * SEO columns Rank Math adds both belong to the right of these, and a
	 * plain array_merge would bury the new columns behind them.
	 */
	$out = array();

	foreach ( $columns as $key => $label ) {
		$out[ $key ] = $label;

		if ( 'title' === $key ) {
			$out = array_merge( $out, $insert );
		}
	}

	// 'title' is always present on the pages table, but never assume.
	return $out === $columns ? array_merge( $columns, $insert ) : $out;
}
add_filter( 'manage_pages_columns', 'enesdogan_page_columns' );

/**
 * Render the Pages columns added above.
 */
function enesdogan_page_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'enesdogan_thumb':
			$thumb_id = (int) get_post_thumbnail_id( $post_id );

			/*
			 * These pages are ACF-driven: most never set a featured image and
			 * lead with the first hero slide instead. Fall back to it so the
			 * column shows what the visitor actually sees.
			 */
			if ( ! $thumb_id && function_exists( 'get_field' ) ) {
				$slides = get_field( 'page_slides', $post_id );

				if ( is_array( $slides ) && isset( $slides[0]['page_slides_image'] ) ) {
					$thumb_id = (int) $slides[0]['page_slides_image'];
				}
			}

			if ( $thumb_id ) {
				echo wp_get_attachment_image( $thumb_id, array( 60, 60 ), false, array( 'style' => 'width:60px;height:60px;object-fit:cover;' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo '<span aria-hidden="true">—</span>';
			}
			break;

		case 'enesdogan_template':
			$template = (string) get_page_template_slug( $post_id );

			if ( '' === $template ) {
				echo '<span aria-hidden="true">—</span>';
				break;
			}

			// Show the human name the editor picked, not the file path.
			$templates = wp_get_theme()->get_page_templates( get_post( $post_id ) );

			echo esc_html( $templates[ $template ] ?? $template );
			break;

		case 'enesdogan_parent':
			$parent_id = wp_get_post_parent_id( $post_id );

			echo $parent_id
				? esc_html( (string) get_the_title( $parent_id ) )
				: '<span aria-hidden="true">—</span>';
			break;
	}
}
add_action( 'manage_pages_custom_column', 'enesdogan_page_column_content', 10, 2 );

/**
 * Add Alt text and Dimensions to the Media library table.
 *
 * @param array<string,string> $columns
 * @return array<string,string>
 */
function enesdogan_media_columns( array $columns ): array {
	$columns['enesdogan_alt']  = __( 'Texte alternatif', 'enesdogan' );
	$columns['enesdogan_dims'] = __( 'Dimensions', 'enesdogan' );

	return $columns;
}
add_filter( 'manage_media_columns', 'enesdogan_media_columns' );

/**
 * Render the Media columns added above.
 */
function enesdogan_media_column_content( string $column, int $post_id ): void {
	switch ( $column ) {
		case 'enesdogan_alt':
			$alt = trim( (string) get_post_meta( $post_id, '_wp_attachment_image_alt', true ) );

			if ( '' !== $alt ) {
				echo esc_html( $alt );
				break;
			}

			/*
			 * Missing alt text is the whole reason this column exists, so it
			 * is called out rather than left as an easily-skimmed blank. Only
			 * for images: an alt on a PDF or a video would mean nothing.
			 */
			if ( wp_attachment_is_image( $post_id ) ) {
				printf(
					'<strong style="color:#b32d2e;">%s</strong>',
					esc_html__( 'Manquant', 'enesdogan' )
				);
			} else {
				echo '<span aria-hidden="true">—</span>';
			}
			break;

		case 'enesdogan_dims':
			$meta = wp_get_attachment_metadata( $post_id );

			echo isset( $meta['width'], $meta['height'] )
				? esc_html( sprintf( '%d × %d', (int) $meta['width'], (int) $meta['height'] ) )
				: '<span aria-hidden="true">—</span>';
			break;
	}
}
add_action( 'manage_media_custom_column', 'enesdogan_media_column_content', 10, 2 );
