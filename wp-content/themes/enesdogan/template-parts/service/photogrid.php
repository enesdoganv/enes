<?php
/**
 * Masonry photo grid — reference sector pages (`block-photo-grid`).
 *
 * Three columns, 20px gutter, natural aspect ratios so portrait and landscape
 * frames interleave the way the reference's does.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_images = get_field( 'svc_photogrid_images' );

if ( ! is_array( $enesdogan_images ) || empty( $enesdogan_images ) ) {
	return;
}
?>
<section class="svc-photogrid">
	<div class="container">
		<ul class="svc-photogrid__list">
			<?php foreach ( $enesdogan_images as $enesdogan_i => $enesdogan_img ) : ?>
				<li <?php enesdogan_reveal( 'fade', ( $enesdogan_i % 3 ) * 0.06 ); ?>>
					<?php
					echo enesdogan_image(
						(int) $enesdogan_img,
						'enesdogan-card',
						array(
							'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 30vw',
							'fallback_alt' => get_the_title(),
						)
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
