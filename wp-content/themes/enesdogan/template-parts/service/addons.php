<?php
/**
 * Add-ons — ref block 731.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_rows = get_field( 'svc_addons' );

if ( ! is_array( $enesdogan_rows ) || empty( $enesdogan_rows ) ) {
	return;
}
?>
<section class="svc-addons">
	<div class="container">
		<h2 class="svc-addons__title" <?php enesdogan_reveal( 'fade' ); ?>>
			<?php esc_html_e( 'Options', 'enesdogan' ); ?>
		</h2>

		<ul class="svc-addons__list grid">
			<?php foreach ( $enesdogan_rows as $enesdogan_i => $enesdogan_row ) : ?>
				<li class="svc-addon" <?php enesdogan_reveal( 'fade', ( $enesdogan_i % 4 ) * 0.06 ); ?>>
					<h3 class="svc-addon__name"><?php echo esc_html( (string) ( $enesdogan_row['addon_name'] ?? '' ) ); ?></h3>
					<?php if ( ! empty( $enesdogan_row['addon_price'] ) ) : ?>
						<p class="svc-addon__price"><?php echo esc_html( (string) $enesdogan_row['addon_price'] ); ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $enesdogan_row['addon_note'] ) ) : ?>
						<p class="svc-addon__note"><?php echo esc_html( (string) $enesdogan_row['addon_note'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
