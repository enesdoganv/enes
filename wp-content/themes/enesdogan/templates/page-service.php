<?php
/**
 * Template Name: Service (catégorie)
 *
 * Shared by the six service hubs AND the four business sectors — they are the
 * same kind of page with different content, so there is one implementation.
 *
 * Block order follows the reference /wedding-services/
 * (reference/AUDIT-SERVICE-DETAIL.md):
 *
 *   banner → intro → locations band → slider → packages → experience
 *   → travel note → add-ons → divider → label → related posts → divider
 *   → kind words → divider → FAQ → closing strip
 *
 * Every block renders only when its content exists, so a sector page that has
 * no packages simply skips that block rather than showing an empty one.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_id      = (int) get_the_ID();
	$enesdogan_eyebrow = (string) get_field( 'page_eyebrow' );
	$enesdogan_intro   = (string) get_field( 'page_intro' );
	$enesdogan_incl    = get_field( 'page_includes' );
	$enesdogan_gallery = get_field( 'page_gallery' );
	$enesdogan_faq     = get_field( 'page_faq' );
	$enesdogan_cta     = enesdogan_service_cta( $enesdogan_id );

	/*
	 * Arriving from one of the homepage hero slides means the visitor just saw
	 * this exact photo and headline seconds ago — repeating them as this page's
	 * own banner reads as padding, not polish. Every other entry point (the
	 * Prestations dropdown, a related-story link, etc.) keeps the full banner.
	 */
	$enesdogan_from_hero = isset( $_GET['ref'] ) && 'hero' === $_GET['ref']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display toggle, no state change.
	?>

	<article <?php post_class(); ?>>

		<?php if ( ! $enesdogan_from_hero ) : ?>
			<?php get_template_part( 'template-parts/service/banner' ); ?>
		<?php endif; ?>

		<section class="container">
			<div class="page-intro" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php enesdogan_eyebrow( $enesdogan_eyebrow ); ?>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
					<div class="page-intro__body"><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
				<?php endif; ?>

				<?php if ( $enesdogan_from_hero ) : ?>
					<p class="page-intro__hero-cta">
						<a class="btn" href="<?php echo esc_url( enesdogan_audience_url( $enesdogan_cta['url'], $enesdogan_id ) ); ?>"><?php echo esc_html( $enesdogan_cta['label'] ); ?></a>
					</p>
				<?php endif; ?>
			</div>
		</section>

		<?php
		get_template_part( 'template-parts/service/locations' );
		get_template_part( 'template-parts/service/slider' );
		?>

		<?php if ( is_array( $enesdogan_incl ) && ! empty( $enesdogan_incl ) ) : ?>
			<section class="includes">
				<div class="container">
					<h2 class="section-title includes__title" <?php enesdogan_reveal( 'fade' ); ?>>
						<?php esc_html_e( 'Ce qui est inclus', 'enesdogan' ); ?>
					</h2>

					<ul class="includes__list grid">
						<?php foreach ( $enesdogan_incl as $enesdogan_i => $enesdogan_row ) : ?>
							<li class="includes__item" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.08 ); ?>>
								<h3 class="includes__item-title"><?php echo esc_html( (string) ( $enesdogan_row['include_title'] ?? '' ) ); ?></h3>
								<?php if ( ! empty( $enesdogan_row['include_detail'] ) ) : ?>
									<p class="includes__item-detail"><?php echo esc_html( (string) $enesdogan_row['include_detail'] ); ?></p>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			</section>
		<?php endif; ?>

		<?php
		get_template_part( 'template-parts/service/packages' );
		get_template_part( 'template-parts/service/experience' );
		get_template_part( 'template-parts/service/travel' );
		get_template_part( 'template-parts/service/addons' );

		enesdogan_reviews_service_block( $enesdogan_id );
		?>

		<section class="container">
			<div class="pricing" <?php enesdogan_reveal( 'fade' ); ?>>
				<p class="pricing__amount<?php echo $enesdogan_cta['is_quote'] ? ' pricing__amount--quote' : ''; ?>">
					<?php echo esc_html( $enesdogan_cta['price'] ); ?>
				</p>

				<?php if ( $enesdogan_cta['is_quote'] ) : ?>
					<p class="pricing__note">
						<?php esc_html_e( 'Chaque prestation de ce type est construite sur mesure : parlons de votre projet pour établir une proposition juste.', 'enesdogan' ); ?>
					</p>
				<?php endif; ?>

				<p class="pricing__actions">
					<a class="btn" href="<?php echo esc_url( enesdogan_audience_url( $enesdogan_cta['url'], $enesdogan_id ) ); ?>">
						<?php echo esc_html( $enesdogan_cta['label'] ); ?>
					</a>
				</p>
			</div>
		</section>

		<?php if ( is_array( $enesdogan_gallery ) && ! empty( $enesdogan_gallery ) ) : ?>
			<section class="container">
				<ul class="page-gallery grid">
					<?php foreach ( $enesdogan_gallery as $enesdogan_i => $enesdogan_img ) : ?>
						<li <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 3 ) * 0.08 ); ?>>
							<?php
							echo enesdogan_image(
								(int) $enesdogan_img,
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 33vw',
									'fallback_alt' => get_the_title(),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/service/photogrid' ); ?>

		<?php get_template_part( 'template-parts/service/related' ); ?>

		<div class="hub-divider"><hr></div>

		<?php get_template_part( 'template-parts/about/kudos' ); ?>

		<div class="hub-divider"><hr></div>

		<?php if ( is_array( $enesdogan_faq ) && ! empty( $enesdogan_faq ) ) : ?>
			<section class="container">
				<div class="faq">
					<h2 class="section-title faq__title" <?php enesdogan_reveal( 'fade' ); ?>>
						<?php esc_html_e( 'Questions fréquentes', 'enesdogan' ); ?>
					</h2>

					<?php foreach ( $enesdogan_faq as $enesdogan_row ) : ?>
						<details class="faq__item">
							<summary class="faq__question">
								<span><?php echo esc_html( (string) ( $enesdogan_row['faq_question'] ?? '' ) ); ?></span>
								<span class="faq__icon" aria-hidden="true"></span>
							</summary>
							<div class="faq__answer">
								<?php echo wp_kses_post( wpautop( (string) ( $enesdogan_row['faq_answer'] ?? '' ) ) ); ?>
							</div>
						</details>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( get_the_content() ) : ?>
			<section class="container">
				<div class="article-body"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/sections/closing-strip',
			null,
			array(
				'title_field'  => 'svc_closing_title',
				'images_field' => 'svc_closing_images',
			)
		);
		?>

	</article>

	<?php
endwhile;

get_footer();
