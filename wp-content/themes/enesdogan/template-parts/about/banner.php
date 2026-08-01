<?php
/**
 * About banner — ref block 625 with a 600px photo (banner--size_md).
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_image = (int) get_field( 'about_banner_image' );
$enesdogan_title = (string) get_field( 'about_banner_title' );
$enesdogan_sub   = (string) get_field( 'about_banner_subtitle' );

if ( ! $enesdogan_image && '' === trim( $enesdogan_title ) ) {
	return;
}
?>
<section class="bio-banner">
	<?php if ( $enesdogan_image ) : ?>
		<div class="bio-banner__media">
			<?php
			echo enesdogan_image(
				$enesdogan_image,
				'enesdogan-hero',
				array( 'sizes' => '100vw', 'fetchpriority' => 'high', 'fallback_alt' => $enesdogan_title )
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
			<div class="bio-banner__tint" aria-hidden="true"></div>
		</div>
	<?php endif; ?>

	<div class="bio-banner__content">
		<h1 class="bio-banner__title"><?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : get_the_title() ); ?></h1>
		<?php if ( '' !== trim( $enesdogan_sub ) ) : ?>
			<p class="bio-banner__subtitle"><?php echo esc_html( $enesdogan_sub ); ?></p>
		<?php endif; ?>
	</div>
</section>
