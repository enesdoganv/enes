<?php
/**
 * Travel note — ref block 348.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_text = (string) get_field( 'svc_travel_note' );

if ( '' === trim( $enesdogan_text ) ) {
	return;
}
?>
<section class="svc-travel">
	<div class="container">
		<p class="svc-travel__text" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_text ); ?></p>
	</div>
</section>
