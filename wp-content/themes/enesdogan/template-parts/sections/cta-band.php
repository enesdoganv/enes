<?php
/**
 * Closing CTA band.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) {
	return;
}

$enesdogan_image = (int) get_field( 'cta_image' );
$enesdogan_title = (string) get_field( 'cta_title' );
$enesdogan_label = (string) get_field( 'cta_label' );
$enesdogan_link  = get_field( 'cta_url' );
$enesdogan_href  = is_array( $enesdogan_link ) ? (string) ( $enesdogan_link['url'] ?? '' ) : '';

if ( '' === trim( $enesdogan_title ) ) {
	return;
}

if ( '' === $enesdogan_href ) {
	$enesdogan_href = enesdogan_page_url_by_template( 'templates/page-contact.php' );
}
?>
<section class="cta-band">
	<?php if ( $enesdogan_image ) : ?>
		<div class="cta-band__media" aria-hidden="true">
			<?php
			echo enesdogan_image(
				$enesdogan_image,
				'enesdogan-hero',
				array(
					'sizes'        => '100vw',
					'fallback_alt' => '',
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	<?php endif; ?>

	<div class="cta-band__inner" <?php enesdogan_reveal( 'fade' ); ?>>
		<h2 class="cta-band__title"><?php echo esc_html( $enesdogan_title ); ?></h2>

		<?php if ( '' !== trim( $enesdogan_label ) ) : ?>
			<p class="cta-band__actions">
				<a class="btn btn--ghost" href="<?php echo esc_url( $enesdogan_href ); ?>">
					<?php echo esc_html( $enesdogan_label ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
