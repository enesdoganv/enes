<?php
/**
 * "More links" band — ref block 1280x229. Uses the legal menu.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_eyebrow = (string) get_field( 'about_links_eyebrow' );

if ( ! has_nav_menu( 'legal' ) ) {
	return;
}
?>
<section class="bio-canvas bio-links">

	<?php if ( '' !== trim( $enesdogan_eyebrow ) ) : ?>
		<p class="bio-eyebrow bio-links__eyebrow"><?php echo esc_html( $enesdogan_eyebrow ); ?></p>
	<?php endif; ?>

	<nav class="bio-links__nav" aria-label="<?php esc_attr_e( 'Liens utiles', 'enesdogan' ); ?>">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'legal',
				'container'      => false,
				'depth'          => 1,
				'menu_class'     => 'bio-links__list',
				'fallback_cb'    => false,
			)
		);
		?>
	</nav>

</section>
