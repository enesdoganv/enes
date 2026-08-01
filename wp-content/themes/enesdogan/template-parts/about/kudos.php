<?php
/**
 * Kind words spotlight — ref block 1280x1124.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_kudos = enesdogan_get_testimonials( 1 );

if ( empty( $enesdogan_kudos ) ) {
	return;
}

$enesdogan_item    = $enesdogan_kudos[0];
$enesdogan_author  = (string) get_field( 'kudos_author', $enesdogan_item->ID );
$enesdogan_context = (string) get_field( 'kudos_context', $enesdogan_item->ID );
$enesdogan_photo   = (int) get_post_thumbnail_id( $enesdogan_item->ID );
$enesdogan_title   = (string) get_field( 'about_kudos_title' );
?>
<section class="bio-canvas bio-kudos">

	<h2 class="bio-heading bio-kudos__title" <?php enesdogan_reveal( 'fade' ); ?>>
		<?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : __( 'Leurs mots', 'enesdogan' ) ); ?>
	</h2>

	<?php if ( $enesdogan_photo ) : ?>
		<figure class="bio-figure bio-kudos__img" <?php enesdogan_reveal( 'scale-down' ); ?>>
			<?php echo enesdogan_image( $enesdogan_photo, 'enesdogan-card', array( 'sizes' => '(max-width: 62em) 50vw, 29vw', 'fallback_alt' => $enesdogan_author ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</figure>
	<?php endif; ?>

	<p class="bio-kudos__author"><?php echo esc_html( '' !== $enesdogan_author ? $enesdogan_author : $enesdogan_item->post_title ); ?></p>

	<?php if ( '' !== trim( $enesdogan_context ) ) : ?>
		<p class="bio-kudos__context"><?php echo esc_html( $enesdogan_context ); ?></p>
	<?php endif; ?>

	<blockquote class="bio-prose bio-kudos__quote" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
		<?php echo wp_kses_post( wpautop( $enesdogan_item->post_content ) ); ?>
	</blockquote>

	<p class="bio-kudos__cta" <?php enesdogan_reveal( 'fade', 0.16 ); ?>>
		<a class="btn" href="<?php echo esc_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ); ?>">
			<?php esc_html_e( 'Plus de témoignages', 'enesdogan' ); ?>
		</a>
	</p>

</section>
