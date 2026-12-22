<?php
/**
 * Feature banner — ref block 1280x613, full-bleed.
 *
 * The reference embeds a video here. We render the same band and, when a video
 * URL is set, expose a real control that opens it; otherwise the band is a
 * still image with no dead play button.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_image = (int) get_field( 'about_video_image' );
$enesdogan_title = (string) get_field( 'about_video_title' );
$enesdogan_sub   = (string) get_field( 'about_video_subtitle' );
$enesdogan_url   = (string) get_field( 'about_video_url' );

if ( ! $enesdogan_image && '' === trim( $enesdogan_title ) ) {
	return;
}
?>
<section class="bio-video">
	<?php if ( $enesdogan_image ) : ?>
		<div class="bio-video__media">
			<?php echo enesdogan_image( $enesdogan_image, 'enesdogan-hero', array( 'sizes' => '100vw', 'fallback_alt' => $enesdogan_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<div class="bio-video__tint" aria-hidden="true"></div>
		</div>
	<?php endif; ?>

	<div class="bio-video__content">
		<?php if ( '' !== trim( $enesdogan_title ) ) : ?>
			<h2 class="bio-video__title" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_title ); ?></h2>
		<?php endif; ?>

		<?php if ( '' !== trim( $enesdogan_sub ) ) : ?>
			<p class="bio-video__subtitle"><?php echo esc_html( $enesdogan_sub ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== trim( $enesdogan_url ) ) : ?>
			<a class="bio-video__play" href="<?php echo esc_url( $enesdogan_url ); ?>" target="_blank" rel="noopener">
				<span class="screen-reader-text"><?php esc_html_e( 'Lire la vidéo', 'enesdogan' ); ?></span>
				<svg width="14" height="16" viewBox="0 0 14 16" aria-hidden="true" focusable="false"><path d="M1 1l12 7-12 7z" fill="currentColor"/></svg>
			</a>
		<?php endif; ?>
	</div>
</section>
