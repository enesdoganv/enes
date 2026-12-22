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

		<?php
		// Quote-only pages (wedding, elopement) show no price, so the note names the deposit without an amount.
		$enesdogan_is_quote = (bool) ( enesdogan_service_cta( (int) get_the_ID() )['is_quote'] ?? false );
		$enesdogan_quote_intro = array(
			'fr' => 'Des arrhes sont versées à la réservation pour garantir votre date. Leur montant et l’échéancier de paiement sont indiqués dans votre devis écrit.',
			'en' => 'A deposit is paid at booking to secure your date. Its amount and the payment schedule are set out in your written quote.',
			'tr' => 'Tarihinizi garanti altına almak için rezervasyonda kapora ödenir. Tutarı ve ödeme planı yazılı teklifinizde belirtilir.',
			'es' => 'Se abona un depósito en el momento de la reserva para garantizar su fecha. Su importe y el calendario de pago figuran en su presupuesto escrito.',
		);
		?>
		<p class="svc-packages__deposit-note">
			<?php
			if ( $enesdogan_is_quote ) {
				echo esc_html( $enesdogan_quote_intro[ enesdogan_current_language() ] ?? $enesdogan_quote_intro['fr'] );
			} else {
				esc_html_e( 'Les arrhes de 100 € garantissent votre date. Le solde est réglé après la séance, en espèces ou par carte, sauf si un autre échéancier de paiement a été convenu par écrit.', 'enesdogan' );
			}
			?>
		</p>

		<?php
		$enesdogan_policy_text = array(
			'fr' => array( 'En cas d’annulation ou de report, la %s s’applique : annulation gratuite jusqu’à 14 jours avant la séance, au-delà les arrhes de 100 € restent acquises.', 'Politique de remboursement et d’annulation' ),
			'en' => array( 'If you cancel or postpone, our %s applies: free cancellation up to 14 days before the session, after that the €100 deposit is retained.', 'Refund and Cancellation Policy' ),
			'tr' => array( 'İptal veya erteleme durumunda %s geçerlidir: çekimden 14 gün öncesine kadar ücretsiz iptal, sonrasında 100 € kapora fotoğrafçıda kalır.', 'İade ve İptal Politikası' ),
			'es' => array( 'En caso de cancelación o aplazamiento se aplica nuestra %s: cancelación gratuita hasta 14 días antes de la sesión; pasado ese plazo, el depósito de 100 € queda en poder del fotógrafo.', 'Política de Reembolso y Cancelación' ),
		);
		if ( $enesdogan_is_quote ) {
			$enesdogan_policy_text['fr'][0] = 'Pour un mariage ou un elopement, votre devis écrit s’applique en complément de la %s.';
			$enesdogan_policy_text['en'][0] = 'For a wedding or an elopement, your written quote applies in addition to our %s.';
			$enesdogan_policy_text['tr'][0] = 'Düğün ya da elopement için yazılı teklifiniz, %s ile birlikte geçerlidir.';
			$enesdogan_policy_text['es'][0] = 'Para una boda o una fuga romántica, su presupuesto escrito se aplica como complemento de nuestra %s.';
		}
		$enesdogan_lang        = enesdogan_current_language();
		$enesdogan_policy_row  = $enesdogan_policy_text[ $enesdogan_lang ] ?? $enesdogan_policy_text['fr'];
		$enesdogan_policy_id   = function_exists( 'pll_get_post' ) ? (int) pll_get_post( 9, isset( $enesdogan_policy_text[ $enesdogan_lang ] ) ? $enesdogan_lang : 'fr' ) : 9;
		$enesdogan_policy_url  = $enesdogan_policy_id ? get_permalink( $enesdogan_policy_id ) : '';
		if ( $enesdogan_policy_url ) :
			$enesdogan_policy_link = '<a href="' . esc_url( $enesdogan_policy_url ) . '">' . esc_html( $enesdogan_policy_row[1] ) . '</a>';
			?>
			<p class="svc-packages__deposit-note svc-packages__policy-note">
				<?php echo wp_kses( sprintf( esc_html( $enesdogan_policy_row[0] ), $enesdogan_policy_link ), array( 'a' => array( 'href' => array() ) ) ); ?>
			</p>
		<?php endif; ?>
	</div>
</section>
