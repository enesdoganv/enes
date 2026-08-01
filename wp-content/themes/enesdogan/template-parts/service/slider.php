<?php
/**
 * Full-bleed photo slider — ref block 700, flushed to both edges.
 *
 * A scroll-snap track rather than a JS carousel: it is horizontally
 * scrollable, keyboard-reachable and works with no script at all.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_images = get_field( 'svc_slider_images' );

if ( ! is_array( $enesdogan_images ) || empty( $enesdogan_images ) ) {
	return;
}
?>
<section class="svc-slider" aria-label="<?php esc_attr_e( 'Galerie défilante', 'enesdogan' ); ?>">
	<ul class="svc-slider__track" tabindex="0">
		<?php foreach ( $enesdogan_images as $enesdogan_img ) : ?>
			<li>
				<?php
				echo enesdogan_image(
					(int) $enesdogan_img,
					'enesdogan-card',
					array( 'sizes' => '(max-width: 62em) 70vw, 25vw', 'fallback_alt' => get_the_title() )
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
