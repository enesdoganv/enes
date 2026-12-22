<?php
/**
 * Locations band — ref block 181: rule, centred line, rule.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_text = (string) get_field( 'svc_locations' );

if ( '' !== trim( $enesdogan_text ) ) :
	?>
	<section class="svc-locations">
		<hr class="svc-locations__rule">
		<p class="svc-locations__text" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_text ); ?></p>
		<hr class="svc-locations__rule">
	</section>
	<?php
endif;

$enesdogan_spots = get_pages(
	array(
		'parent'      => get_the_ID(),
		'post_status' => 'publish',
		'sort_column' => 'menu_order',
	)
);

if ( ! empty( $enesdogan_spots ) ) :
	$enesdogan_spots_labels = array(
		'en' => 'Featured locations',
		'tr' => 'Öne çıkan çekim noktaları',
		'es' => 'Lugares destacados',
	);
	$enesdogan_lang         = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';
	$enesdogan_spots_label  = $enesdogan_spots_labels[ $enesdogan_lang ] ?? 'Lieux à découvrir';
	?>
	<nav class="svc-spots" aria-label="<?php echo esc_attr( $enesdogan_spots_label ); ?>">
		<p class="svc-spots__label"><?php echo esc_html( $enesdogan_spots_label ); ?></p>
		<ul class="svc-spots__list">
			<?php foreach ( $enesdogan_spots as $enesdogan_spot ) : ?>
				<li class="svc-spots__item">
					<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_spot->ID ) ); ?>">
						<?php echo esc_html( get_the_title( $enesdogan_spot->ID ) ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php
endif;
