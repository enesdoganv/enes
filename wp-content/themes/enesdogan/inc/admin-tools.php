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
