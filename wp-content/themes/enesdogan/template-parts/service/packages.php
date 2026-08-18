<?php
/**
 * Packages — ref "SERVICES" block 1461.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_rows  = get_field( 'svc_packages' );
$enesdogan_title = (string) get_field( 'svc_packages_title' );

if ( ! is_array( $enesdogan_rows ) || empty( $enesdogan_rows ) ) {
	return;
}
?>
<section class="svc-packages">
	<div class="container">
		<h2 class="svc-packages__title" <?php enesdogan_reveal( 'fade' ); ?>>
			<?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : __( 'Formules', 'enesdogan' ) ); ?>
		</h2>

		<ul class="svc-packages__list grid">
			<?php foreach ( $enesdogan_rows as $enesdogan_i => $enesdogan_row ) : ?>
				<?php
				$enesdogan_name  = (string) ( $enesdogan_row['package_name'] ?? '' );
				$enesdogan_price = (string) ( $enesdogan_row['package_price'] ?? '' );
				$enesdogan_items = (string) ( $enesdogan_row['package_items'] ?? '' );

				$enesdogan_lines = array_values(
					array_filter(
						array_map( 'trim', preg_split( '/\r\n|\r|\n/', $enesdogan_items ) ?: array() ),
						static fn( string $l ): bool => '' !== $l
					)
				);
				?>
				<li class="svc-package" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.08 ); ?>>
					<h3 class="svc-package__name"><?php echo esc_html( $enesdogan_name ); ?></h3>

					<?php if ( '' !== trim( $enesdogan_price ) ) : ?>
						<p class="svc-package__price"><?php echo esc_html( $enesdogan_price ); ?></p>
					<?php endif; ?>

					<?php if ( ! empty( $enesdogan_lines ) ) : ?>
						<ul class="svc-package__list">
							<?php foreach ( $enesdogan_lines as $enesdogan_line ) : ?>
								<li><?php echo esc_html( $enesdogan_line ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>

		<p class="svc-packages__deposit-note">
			<?php esc_html_e( 'Un acompte de 100 € confirme la réservation. Le solde est réglé le jour de la séance, par carte ou en espèces.', 'enesdogan' ); ?>
		</p>
	</div>
</section>
