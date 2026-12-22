<?php
/**
 * Facts + latest obsession canvas — ref block 1280x1709.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_ftitle = (string) get_field( 'about_facts_title' );
$enesdogan_ftext  = (string) get_field( 'about_facts_text' );
$enesdogan_fimg   = (int) get_field( 'about_facts_image' );
$enesdogan_otitle = (string) get_field( 'about_obsession_title' );
$enesdogan_otext  = (string) get_field( 'about_obsession_text' );
$enesdogan_oimg   = (int) get_field( 'about_obsession_image' );
$enesdogan_olabel = (string) get_field( 'about_obsession_cta_label' );

if ( '' === trim( $enesdogan_ftitle ) && '' === trim( $enesdogan_otitle ) ) {
	return;
}
?>
<section class="bio-canvas bio-facts">

	<hr class="bio-rule bio-facts__rule">

	<?php
	/*
	 * Each half stands on its own title. The section used to render both
	 * regardless, so emptying one left a bare heading and an empty prose block
	 * behind it.
	 */
	if ( '' !== trim( $enesdogan_ftitle ) ) :
		?>
		<?php if ( $enesdogan_fimg ) : ?>
			<figure class="bio-figure bio-facts__img" <?php enesdogan_reveal( 'scale-down' ); ?>>
				<?php echo enesdogan_image( $enesdogan_fimg, 'enesdogan-card', array( 'sizes' => '(max-width: 62em) 50vw, 20vw', 'fallback_alt' => $enesdogan_ftitle ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</figure>
		<?php endif; ?>

		<h2 class="bio-heading bio-facts__title" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_ftitle ); ?></h2>

		<div class="bio-prose bio-facts__text" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
			<?php echo wp_kses_post( $enesdogan_ftext ); ?>
		</div>
	<?php endif; ?>

	<h2 class="bio-heading bio-facts__title--2" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_otitle ); ?></h2>

	<hr class="bio-rule bio-facts__rule--2">

	<?php if ( $enesdogan_oimg ) : ?>
		<figure class="bio-figure bio-facts__img--2" <?php enesdogan_reveal( 'scale-down', 0.08 ); ?>>
			<?php echo enesdogan_image( $enesdogan_oimg, 'enesdogan-card', array( 'sizes' => '(max-width: 62em) 50vw, 31vw', 'fallback_alt' => $enesdogan_otitle ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</figure>
	<?php endif; ?>

	<div class="bio-prose bio-facts__text--2" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
		<?php echo wp_kses_post( $enesdogan_otext ); ?>
	</div>

	<p class="bio-facts__cta" <?php enesdogan_reveal( 'fade', 0.16 ); ?>>
		<a class="btn" href="<?php echo esc_url( enesdogan_page_url_by_template( 'templates/page-portfolio.php' ) ); ?>">
			<?php echo esc_html( '' !== trim( $enesdogan_olabel ) ? $enesdogan_olabel : __( 'Découvrir', 'enesdogan' ) ); ?>
		</a>
	</p>

</section>
