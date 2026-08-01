<?php
/**
 * Journal CTA banner — ref `block-call-to-action-banner`, 544 tall, flushed.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_page_id = (int) get_option( 'page_for_posts' );

if ( ! $enesdogan_page_id || ! function_exists( 'get_field' ) ) {
	return;
}

$enesdogan_title = (string) get_field( 'journal_cta_title', $enesdogan_page_id );
$enesdogan_text  = (string) get_field( 'journal_cta_text', $enesdogan_page_id );
$enesdogan_label = (string) get_field( 'journal_cta_label', $enesdogan_page_id );
$enesdogan_image = (int) get_field( 'journal_cta_image', $enesdogan_page_id );

if ( '' === trim( $enesdogan_title ) ) {
	return;
}
?>
<section class="feed-cta">
	<?php if ( $enesdogan_image ) : ?>
		<div class="feed-cta__media" aria-hidden="true">
			<?php
			echo enesdogan_image(
				$enesdogan_image,
				'enesdogan-hero',
				array( 'sizes' => '100vw', 'fallback_alt' => '' )
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	<?php endif; ?>

	<div class="feed-cta__inner" <?php enesdogan_reveal( 'fade' ); ?>>
		<h2 class="feed-cta__title"><?php echo esc_html( $enesdogan_title ); ?></h2>

		<?php if ( '' !== trim( $enesdogan_text ) ) : ?>
			<p class="feed-cta__text"><?php echo esc_html( $enesdogan_text ); ?></p>
		<?php endif; ?>

		<?php if ( '' !== trim( $enesdogan_label ) ) : ?>
			<p class="feed-cta__actions">
				<a class="btn btn--ghost" href="<?php echo esc_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ); ?>">
					<?php echo esc_html( $enesdogan_label ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
