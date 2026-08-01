<?php
/**
 * About + service tagline — the reference's "HEY LOVERS, IT'S MAX" block.
 *
 * The reference builds this as one absolute canvas (1280×1373) that also
 * carries the short rule, the eyebrow, the services line and the closing
 * full-bleed rule. We reproduce the same single-canvas structure rather than
 * splitting it into separate sections, so the vertical rhythm matches exactly.
 *
 * Positions: reference/AUDIT-ROUND-2.md and 08-sections.css.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) {
	return;
}

$enesdogan_title   = (string) get_field( 'about_title' );
$enesdogan_text    = (string) get_field( 'about_text' );
$enesdogan_images  = get_field( 'about_images' );
$enesdogan_eyebrow = (string) get_field( 'tagline_eyebrow' );
$enesdogan_tagline = (string) get_field( 'tagline_text' );

if ( ! is_array( $enesdogan_images ) ) {
	$enesdogan_images = array();
}

// Fall back to the single legacy image so the section never renders empty.
if ( empty( $enesdogan_images ) ) {
	$enesdogan_legacy = (int) get_field( 'about_image' );

	if ( $enesdogan_legacy ) {
		$enesdogan_images = array( $enesdogan_legacy );
	}
}

if ( '' === trim( $enesdogan_title ) && empty( $enesdogan_images ) ) {
	return;
}

$enesdogan_about_url = enesdogan_page_url_by_template( 'templates/page-about.php' );

/*
 * Slot order follows the reference's z-order: small top, large right, mid.
 */
$enesdogan_slots = array(
	array( 'key' => 'sm', 'sizes' => '(max-width: 62em) 50vw, 14vw' ),
	array( 'key' => 'lg', 'sizes' => '(max-width: 62em) 50vw, 36vw' ),
	array( 'key' => 'md', 'sizes' => '(max-width: 62em) 50vw, 21vw' ),
);
?>
<section class="about">
	<div class="about__canvas">

		<?php
		foreach ( $enesdogan_slots as $enesdogan_i => $enesdogan_slot ) :
			$enesdogan_image_id = (int) ( $enesdogan_images[ $enesdogan_i ] ?? 0 );

			if ( ! $enesdogan_image_id ) {
				continue;
			}
			?>
			<figure
				class="about__item about__item--<?php echo esc_attr( $enesdogan_slot['key'] ); ?>"
				<?php enesdogan_reveal( 'scale-down', $enesdogan_i * 0.08 ); ?>
			>
				<?php
				echo enesdogan_image(
					$enesdogan_image_id,
					'enesdogan-card',
					array(
						'sizes'        => $enesdogan_slot['sizes'],
						'fallback_alt' => $enesdogan_title,
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</figure>
		<?php endforeach; ?>

		<?php if ( '' !== trim( $enesdogan_title ) ) : ?>
			<h2 class="about__title" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php echo esc_html( $enesdogan_title ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( '' !== trim( $enesdogan_text ) ) : ?>
			<div class="about__text" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
				<?php echo wp_kses_post( $enesdogan_text ); ?>
			</div>
		<?php endif; ?>

		<p class="about__cta" <?php enesdogan_reveal( 'fade', 0.16 ); ?>>
			<a class="btn" href="<?php echo esc_url( $enesdogan_about_url ); ?>">
				<?php esc_html_e( 'En savoir plus', 'enesdogan' ); ?>
			</a>
		</p>

		<hr class="about__rule">

		<?php if ( '' !== trim( $enesdogan_eyebrow ) ) : ?>
			<p class="about__eyebrow" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php echo esc_html( $enesdogan_eyebrow ); ?>
			</p>
		<?php endif; ?>

		<?php if ( '' !== trim( $enesdogan_tagline ) ) : ?>
			<p class="about__tagline" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
				<?php echo esc_html( $enesdogan_tagline ); ?>
			</p>
		<?php endif; ?>

		<hr class="about__rule about__rule--full">

	</div>
</section>
