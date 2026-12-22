<?php
/**
 * Template Name: Lieu de séance
 *
 * A single Paris landmark, hung under the prestation it serves — so
 * /prestations/demande-en-mariage/trocadero/ rather than a flat /lieux/ tree,
 * which would cut the location loose from the service it exists to sell.
 *
 * Every block renders only when its field carries content. That is the whole
 * safeguard here: a location page whose practical sections are empty is
 * indistinguishable from the service page with a landmark name pasted in, and
 * Google calls that a doorway page. An unfinished page shows as a thin stub in
 * the editor rather than quietly publishing as one.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_id       = (int) get_the_ID();
	$enesdogan_name     = (string) get_field( 'location_name', $enesdogan_id );
	$enesdogan_district = (string) get_field( 'location_district', $enesdogan_id );
	$enesdogan_intro    = (string) get_field( 'location_intro', $enesdogan_id );
	$enesdogan_service  = (int) get_field( 'location_service', $enesdogan_id );
	$enesdogan_gallery  = get_field( 'location_gallery', $enesdogan_id );

	$enesdogan_practical = array(
		'location_best_time' => __( 'Le bon moment', 'enesdogan' ),
		'location_crowds'    => __( 'Affluence', 'enesdogan' ),
		'location_permit'    => __( 'Autorisations', 'enesdogan' ),
		'location_access'    => __( 'Accès', 'enesdogan' ),
	);

	get_template_part(
		'template-parts/hero/slideshow',
		null,
		array(
			'field'    => 'page_slides',
			'autoplay' => false,
		)
	);
	?>

	<article class="location">

		<header class="container location__header">
			<h1 class="location__title"><?php the_title(); ?></h1>

			<?php if ( '' !== trim( $enesdogan_district ) ) : ?>
				<p class="location__district"><?php echo esc_html( $enesdogan_district ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
				<h2 class="location__section-title"><?php esc_html_e( 'Pourquoi faire une séance photo ici ?', 'enesdogan' ); ?></h2>
				<div class="location__intro"><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
			<?php endif; ?>
		</header>

		<?php
		// The practical detail is what makes this page worth its own URL.
		$enesdogan_rows = array();

		foreach ( $enesdogan_practical as $enesdogan_field => $enesdogan_label ) {
			$enesdogan_value = trim( (string) get_field( $enesdogan_field, $enesdogan_id ) );

			if ( '' !== $enesdogan_value ) {
				$enesdogan_rows[ $enesdogan_label ] = $enesdogan_value;
			}
		}
		?>

		<?php if ( ! empty( $enesdogan_rows ) ) : ?>
			<section class="container location__practical" aria-labelledby="location-practical">
				<h2 class="location__section-title" id="location-practical">
					<?php esc_html_e( 'Que faut-il savoir avant la séance ?', 'enesdogan' ); ?>
				</h2>

				<dl class="location__facts">
					<?php foreach ( $enesdogan_rows as $enesdogan_label => $enesdogan_value ) : ?>
						<div class="location__fact">
							<dt><?php echo esc_html( $enesdogan_label ); ?></dt>
							<dd><?php echo esc_html( $enesdogan_value ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</section>
		<?php endif; ?>

		<?php if ( is_array( $enesdogan_gallery ) && ! empty( $enesdogan_gallery ) ) : ?>
			<section class="container location__gallery" aria-labelledby="location-gallery">
				<h2 class="location__section-title" id="location-gallery">
					<?php esc_html_e( 'Séances réalisées ici', 'enesdogan' ); ?>
				</h2>

				<ul class="location__grid">
					<?php foreach ( $enesdogan_gallery as $enesdogan_image_id ) : ?>
						<li>
							<?php
							echo enesdogan_image(
								(int) $enesdogan_image_id,
								'enesdogan-card',
								array( 'sizes' => '(max-width: 47.9375em) 50vw, 33vw' )
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<?php if ( $enesdogan_service ) : ?>
			<section class="container location__service">
				<p class="location__service-lede">
					<?php
					printf(
						/* translators: %s: name of the photography service. */
						esc_html__( 'Ce lieu fait partie de la prestation « %s ».', 'enesdogan' ),
						esc_html( get_the_title( $enesdogan_service ) )
					);
					?>
				</p>
				<a class="btn" href="<?php echo esc_url( (string) get_permalink( $enesdogan_service ) ); ?>">
					<?php esc_html_e( 'Voir la prestation', 'enesdogan' ); ?>
				</a>
			</section>
		<?php endif; ?>

		<?php
		/*
		 * Sibling locations under the same prestation — lateral links that give
		 * a visitor somewhere to go and tie the cluster together for crawlers.
		 */
		$enesdogan_siblings = get_pages(
			array(
				'parent'      => wp_get_post_parent_id( $enesdogan_id ),
				'exclude'     => array( $enesdogan_id ),
				'sort_column' => 'menu_order,post_title',
				'number'      => 6,
			)
		);
		?>

		<?php if ( ! empty( $enesdogan_siblings ) ) : ?>
			<nav class="container location__siblings" aria-labelledby="location-siblings">
				<h2 class="location__section-title" id="location-siblings">
					<?php esc_html_e( 'Autres lieux à Paris', 'enesdogan' ); ?>
				</h2>

				<ul class="location__sibling-list">
					<?php foreach ( $enesdogan_siblings as $enesdogan_sibling ) : ?>
						<li>
							<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_sibling ) ); ?>">
								<?php echo esc_html( get_the_title( $enesdogan_sibling ) ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</nav>
		<?php endif; ?>

	</article>

	<?php
	get_template_part( 'template-parts/sections/closing-strip' );

endwhile;

get_footer();
