<?php
/**
 * Locations band — ref block 181: rule, centred line, rule.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_text = (string) get_field( 'svc_locations' );

if ( '' === trim( $enesdogan_text ) ) {
	return;
}
?>
<section class="svc-locations">
	<hr class="svc-locations__rule">
	<p class="svc-locations__text" <?php enesdogan_reveal( 'fade' ); ?>><?php echo esc_html( $enesdogan_text ); ?></p>
	<hr class="svc-locations__rule">
</section>
