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
			<section class="container--full">
				<ul class="page-gallery grid">
					<?php foreach ( $enesdogan_gallery as $enesdogan_i => $enesdogan_img ) : ?>
						<li id="portfolio-img-<?php echo (int) $enesdogan_img; ?>" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 3 ) * 0.08 ); ?>>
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
