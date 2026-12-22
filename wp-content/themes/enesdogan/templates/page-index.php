<?php
/**
 * Template Name: Index de rubrique (Services / Business)
 *
 * Mirrors the reference /photographyservices/ block rhythm
 * (reference/AUDIT-SERVICES.md):
 *
 *   intro canvas 525 → card grid 667 → divider 51 → label 110
 *   → card grid 667 → divider 51 → kind words → closing strip
 *
 * Blocks stack with no gaps; every bit of spacing is internal to a block.
 * Child pages are split into two rows of three, each row introduced by its own
 * label — the same way the reference separates its "Love" and "Life" services.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_id = (int) get_the_ID();

	$enesdogan_eyebrow = (string) get_field( 'hub_eyebrow' );
	$enesdogan_kicker  = (string) get_field( 'hub_kicker' );
	$enesdogan_intro   = (string) get_field( 'page_intro' );
	$enesdogan_label_1 = (string) get_field( 'hub_label_one' );
	$enesdogan_label_2 = (string) get_field( 'hub_label_two' );

	$enesdogan_children = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => $enesdogan_id,
			'posts_per_page' => -1,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			// Pack Parisien moves down into the mixed row below, next to Personal branding.
			'post__not_in'   => array( 91, 1796, 1819, 1842 ),
		)
	);

	// Ref splits its services into two rows of three.
	$enesdogan_rows = array_chunk( $enesdogan_children, 3 );

	/**
	 * Render one row of service cards.
	 *
	 * @param WP_Post[] $pages Child pages.
	 */
	$enesdogan_render_row = static function ( array $pages ): void {
		if ( empty( $pages ) ) {
			return;
		}
		?>
		<div class="hub-grid">
			<div class="container">
				<ul class="service-list grid">
					<?php foreach ( $pages as $enesdogan_i => $enesdogan_child ) : ?>
						<?php
						$enesdogan_child_id = (int) $enesdogan_child->ID;
						$enesdogan_cta      = enesdogan_service_cta( $enesdogan_child_id );
						$enesdogan_sub      = (string) get_field( 'page_subtitle', $enesdogan_child_id );
						$enesdogan_thumb    = (int) get_post_thumbnail_id( $enesdogan_child_id );

						// Fall back to the child's first hero slide.
						if ( ! $enesdogan_thumb ) {
							$enesdogan_slides = get_field( 'page_slides', $enesdogan_child_id );

							if ( is_array( $enesdogan_slides ) && ! empty( $enesdogan_slides ) ) {
								$enesdogan_first = reset( $enesdogan_slides );
								$enesdogan_thumb = (int) ( $enesdogan_first['page_slides_image'] ?? 0 );
							}
						}
						?>
						<li class="service-card" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 3 ) * 0.1 ); ?>>
							<?php if ( $enesdogan_thumb ) : ?>
								<div class="service-card__media">
									<?php
									echo enesdogan_image(
										$enesdogan_thumb,
										'enesdogan-card',
										array(
											'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 30vw',
											'fallback_alt' => get_the_title( $enesdogan_child_id ),
										)
									); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								</div>
							<?php endif; ?>

							<div class="service-card__body">
								<h2 class="service-card__title">
									<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_child_id ) ); ?>">
										<?php echo esc_html( get_the_title( $enesdogan_child_id ) ); ?>
									</a>
								</h2>

								<?php if ( '' !== trim( $enesdogan_sub ) ) : ?>
									<p class="service-card__subtitle"><?php echo esc_html( $enesdogan_sub ); ?></p>
								<?php endif; ?>

								<p class="service-card__price"><?php echo esc_html( $enesdogan_cta['price'] ); ?></p>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php
	};
	?>

	<article <?php post_class(); ?>>

		<section class="hub-intro">
			<?php if ( '' !== trim( $enesdogan_eyebrow ) ) : ?>
				<p class="hub-intro__eyebrow" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_eyebrow ); ?></p>
			<?php endif; ?>

			<h1 class="hub-intro__title" <?php enesdogan_reveal( 'fade' ); ?>><?php the_title(); ?></h1>

			<?php if ( '' !== trim( $enesdogan_kicker ) ) : ?>
				<p class="hub-intro__kicker"><?php echo esc_html( $enesdogan_kicker ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
				<div class="hub-intro__body" <?php enesdogan_reveal( 'fade', 0.08 ); ?>><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
			<?php endif; ?>

			<?php if ( '' !== trim( $enesdogan_label_1 ) ) : ?>
				<p class="hub-intro__label"><?php echo esc_html( $enesdogan_label_1 ); ?></p>
			<?php endif; ?>
		</section>

		<?php $enesdogan_render_row( $enesdogan_rows[0] ?? array() ); ?>

		<?php if ( ! empty( $enesdogan_rows[1] ) ) : ?>
			<div class="hub-divider"><hr></div>

			<?php if ( '' !== trim( $enesdogan_label_2 ) ) : ?>
				<div class="hub-label">
					<p class="hub-label__text"><?php echo esc_html( $enesdogan_label_2 ); ?></p>
				</div>
			<?php endif; ?>

			<?php $enesdogan_render_row( $enesdogan_rows[1] ); ?>
		<?php endif; ?>

		<?php
		// On the Prestations hub only, add a mixed row: Personal branding + Pack Parisien + the rest of Professionnels.
		$enesdogan_prestations_to_professionnels = array(
			79   => 80,   // fr
			1785 => 1930, // tr
			1808 => 1929, // en
			1831 => 1931, // es
		);
		$enesdogan_pack_parisien_by_lang = array(
			79   => 91,   // fr
			1785 => 1796, // tr
			1808 => 1819, // en
			1831 => 1842, // es
		);
		$enesdogan_pro_children = array();

		if ( isset( $enesdogan_prestations_to_professionnels[ $enesdogan_id ] ) ) {
			$enesdogan_pro_children = get_posts(
				array(
					'post_type'      => 'page',
					'post_parent'    => $enesdogan_prestations_to_professionnels[ $enesdogan_id ],
					'posts_per_page' => -1,
					'orderby'        => 'menu_order title',
					'order'          => 'ASC',
					'post_status'    => 'publish',
					// Exclude "Marques en lumière" (case studies, not a bookable service) in every language.
					'post__not_in'   => array( 1659, 1944, 1945, 1950 ),
				)
			);

			// Insert Pack Parisien right after Personal branding (first item).
			$enesdogan_pack_id   = $enesdogan_pack_parisien_by_lang[ $enesdogan_id ] ?? 0;
			$enesdogan_pack_post = $enesdogan_pack_id ? get_post( $enesdogan_pack_id ) : null;

			if ( $enesdogan_pack_post instanceof WP_Post ) {
				array_splice( $enesdogan_pro_children, 1, 0, array( $enesdogan_pack_post ) );
			}
		}

		if ( ! empty( $enesdogan_pro_children ) ) :
			$enesdogan_pro_labels = array(
				'fr' => 'Envie d’autre chose ?',
				'en' => 'Looking for something else?',
				'tr' => 'Kurumsal çekim mi arıyorsunuz?',
				'es' => '¿Buscas algo más?',
			);
			$enesdogan_pro_lang  = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';
			$enesdogan_pro_label = $enesdogan_pro_labels[ $enesdogan_pro_lang ] ?? $enesdogan_pro_labels['fr'];
			$enesdogan_pro_rows  = array_chunk( $enesdogan_pro_children, 3 );
			?>
			<div class="hub-divider"><hr></div>

			<div class="hub-label">
				<p class="hub-label__text"><?php echo esc_html( $enesdogan_pro_label ); ?></p>
			</div>

			<?php foreach ( $enesdogan_pro_rows as $enesdogan_pro_row ) : ?>
				<?php $enesdogan_render_row( $enesdogan_pro_row ); ?>
			<?php endforeach; ?>
		<?php endif; ?>

		<?php foreach ( array_slice( $enesdogan_rows, 2 ) as $enesdogan_extra_row ) : ?>
			<?php $enesdogan_render_row( $enesdogan_extra_row ); ?>
		<?php endforeach; ?>

		<div class="hub-divider"><hr></div>

		<?php if ( get_the_content() ) : ?>
			<section class="container">
				<div class="article-body"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<?php
		$enesdogan_hub_faq = get_field( 'page_faq' );

		if ( is_array( $enesdogan_hub_faq ) && ! empty( $enesdogan_hub_faq ) ) :
			?>
			<section class="container hub-faq">
				<?php foreach ( $enesdogan_hub_faq as $enesdogan_faq_row ) : ?>
					<?php
					$enesdogan_faq_q = trim( (string) ( $enesdogan_faq_row['faq_question'] ?? '' ) );
					$enesdogan_faq_a = trim( (string) ( $enesdogan_faq_row['faq_answer'] ?? '' ) );

					if ( '' === $enesdogan_faq_q || '' === $enesdogan_faq_a ) {
						continue;
					}
					?>
					<h2 class="hub-faq__question"><?php echo esc_html( $enesdogan_faq_q ); ?></h2>
					<p class="hub-faq__answer"><?php echo esc_html( $enesdogan_faq_a ); ?></p>
				<?php endforeach; ?>
			</section>
			<?php
		endif;
		?>

		<?php
		get_template_part( 'template-parts/about/kudos' );

		get_template_part(
			'template-parts/sections/closing-strip',
			null,
			array(
				'title_field'  => 'hub_closing_title',
				'images_field' => 'hub_closing_images',
			)
		);
		?>

	</article>

	<?php
endwhile;

get_footer();
