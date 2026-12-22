<?php
/**
 * Service banner — ref block 625 with a 600px photo (banner--size_md).
 *
 * Reuses the About banner styling; the reference uses the same banner size on
 * both page types.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_slides   = get_field( 'page_slides' );
$enesdogan_image    = 0;
$enesdogan_title    = '';
$enesdogan_sub      = '';
$enesdogan_label    = '';
$enesdogan_show_cta = ! isset( $args['show_cta'] ) || $args['show_cta'];
$enesdogan_tagline  = isset( $args['tagline'] ) ? (string) $args['tagline'] : '';

if ( is_array( $enesdogan_slides ) && ! empty( $enesdogan_slides ) ) {
	$enesdogan_first = reset( $enesdogan_slides );
	$enesdogan_image = (int) ( $enesdogan_first['page_slides_image'] ?? 0 );
	$enesdogan_title = (string) ( $enesdogan_first['page_slides_title'] ?? '' );
	$enesdogan_sub   = (string) ( $enesdogan_first['page_slides_subtitle'] ?? '' );
	$enesdogan_label = (string) ( $enesdogan_first['page_slides_cta_label'] ?? '' );
}

if ( ! $enesdogan_image ) {
	return;
}
?>
<section class="bio-banner">
	<div class="bio-banner__media">
		<?php
		echo enesdogan_image(
			$enesdogan_image,
			'enesdogan-hero',
			array( 'sizes' => '100vw', 'fetchpriority' => 'high', 'fallback_alt' => get_the_title() )
		); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		?>
		<div class="bio-banner__tint" aria-hidden="true"></div>
	</div>

	<div class="bio-banner__content">
		<p class="bio-banner__title"><?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : get_the_title() ); ?></p>
		<?php if ( '' !== trim( $enesdogan_sub ) ) : ?>
			<p class="bio-banner__subtitle"><?php echo esc_html( $enesdogan_sub ); ?></p>
		<?php endif; ?>

		<?php if ( $enesdogan_show_cta ) : ?>
			<?php
			/*
			 * Direct route to the contact form from every service and sector
			 * banner, styled like the homepage hero's call to action. Skipped
			 * on the Contact page itself (see $args above) — a "contact us"
			 * button pointing at the page it's already on serves no purpose.
			 */
			?>
			<p class="bio-banner__cta">
				<a class="btn btn--ghost" href="<?php echo esc_url( enesdogan_audience_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ) ); ?>">
					<?php echo esc_html( '' !== trim( $enesdogan_label ) ? $enesdogan_label : __( 'Nous contacter', 'enesdogan' ) ); ?>
				</a>
			</p>
		<?php elseif ( '' !== trim( $enesdogan_tagline ) ) : ?>
			<p class="bio-banner__tagline"><?php echo esc_html( $enesdogan_tagline ); ?></p>
		<?php endif; ?>
	</div>
</section>
