<?php
/**
 * Template Name: Portfolio
 *
 * Our equivalent of the reference's "My Work" section: a slideshow lead, a
 * short intro, then the full gallery. Reuses the shared detail field set, so
 * there is no parallel content structure for it.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part(
	'template-parts/hero/slideshow',
	null,
	array(
		'field'    => 'page_slides',
		'autoplay' => true,
		'interval' => 7000,
	)
);

while ( have_posts() ) :
	the_post();

	$enesdogan_eyebrow = (string) get_field( 'page_eyebrow' );
	$enesdogan_intro   = (string) get_field( 'page_intro' );
	$enesdogan_gallery = get_field( 'page_gallery' );
	?>
	<article <?php post_class(); ?>>

		<section class="container">
			<div class="page-intro" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php enesdogan_eyebrow( $enesdogan_eyebrow ); ?>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
					<div class="page-intro__body"><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
				<?php endif; ?>
			</div>
		</section>

		<?php if ( is_array( $enesdogan_gallery ) && ! empty( $enesdogan_gallery ) ) : ?>
			<?php
			/*
			 * Category filter. Each image carries its category in the
			 * _enesdogan_portfolio_category attachment meta; a category with
			 * fewer than three images in this language's gallery is not offered.
			 */
			$enesdogan_lang    = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';
			$enesdogan_filters = array(
				'fr' => array( 'all' => 'Tout', 'couples' => 'Couples', 'maternity' => 'Grossesse', 'portrait' => 'Portrait', 'fashion' => 'Mode', 'sport' => 'Sport', 'events' => 'Événements' ),
				'en' => array( 'all' => 'All', 'couples' => 'Couples', 'maternity' => 'Maternity', 'portrait' => 'Portrait', 'fashion' => 'Fashion Editorial', 'sport' => 'Sport', 'events' => 'Events' ),
				'tr' => array( 'all' => 'Tümü', 'couples' => 'Çiftler', 'maternity' => 'Hamilelik', 'portrait' => 'Portre', 'fashion' => 'Moda', 'sport' => 'Spor', 'events' => 'Etkinlik' ),
				'es' => array( 'all' => 'Todo', 'couples' => 'Parejas', 'maternity' => 'Embarazo', 'portrait' => 'Retrato', 'fashion' => 'Moda', 'sport' => 'Deporte', 'events' => 'Eventos' ),
			);
			$enesdogan_labels  = $enesdogan_filters[ $enesdogan_lang ] ?? $enesdogan_filters['fr'];

			$enesdogan_categories = array();
			foreach ( $enesdogan_gallery as $enesdogan_img ) {
				$enesdogan_categories[ (int) $enesdogan_img ] = (string) get_post_meta( (int) $enesdogan_img, '_enesdogan_portfolio_category', true );
			}
			$enesdogan_counts = array_count_values( array_filter( $enesdogan_categories ) );
			$enesdogan_shown  = array_filter(
				$enesdogan_labels,
				static fn( $key ) => 'all' === $key || ( $enesdogan_counts[ $key ] ?? 0 ) >= 3,
				ARRAY_FILTER_USE_KEY
			);
			?>
			<section class="container--full">
				<?php if ( count( $enesdogan_shown ) > 2 ) : ?>
					<ul class="portfolio-filter">
						<?php foreach ( $enesdogan_shown as $enesdogan_key => $enesdogan_label ) : ?>
							<li><button type="button" data-filter="<?php echo esc_attr( $enesdogan_key ); ?>" aria-pressed="<?php echo 'all' === $enesdogan_key ? 'true' : 'false'; ?>"><?php echo esc_html( $enesdogan_label ); ?></button></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<ul class="page-gallery grid">
					<?php foreach ( $enesdogan_gallery as $enesdogan_i => $enesdogan_img ) : ?>
						<li id="portfolio-img-<?php echo (int) $enesdogan_img; ?>" data-category="<?php echo esc_attr( $enesdogan_categories[ (int) $enesdogan_img ] ?? '' ); ?>" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 3 ) * 0.08 ); ?>>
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

		<?php if ( get_the_content() ) : ?>
			<section class="container">
				<div class="article-body"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

	</article>
	<?php
endwhile;

get_footer();
