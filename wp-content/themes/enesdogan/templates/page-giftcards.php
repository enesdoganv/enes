<?php
/**
 * Template Name: Cartes cadeaux
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_config  = function_exists( 'enesdogan_giftcard_config' ) ? enesdogan_giftcard_config() : array( 'presets' => array(), 'product_id' => 0 );
	$enesdogan_image   = function_exists( 'get_field' ) ? (int) get_field( 'about_image' ) : 0;
	$enesdogan_product = (int) ( $enesdogan_config['product_id'] ?? 0 );
	?>
	<article <?php post_class(); ?>>
		<div class="container giftcard-hero">
			<div <?php enesdogan_reveal( 'fade' ); ?>>
				<?php enesdogan_eyebrow( (string) get_field( 'page_eyebrow' ) ); ?>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>
				<div class="page-intro__body"><?php the_content(); ?></div>

				<?php if ( $enesdogan_product && function_exists( 'wc_get_product' ) ) : ?>
					<p class="pricing__actions">
						<a class="btn" href="<?php echo esc_url( (string) get_permalink( $enesdogan_product ) ); ?>">
							<?php esc_html_e( 'Offrir une carte cadeau', 'enesdogan' ); ?>
						</a>
					</p>
				<?php endif; ?>
			</div>

			<?php if ( $enesdogan_image ) : ?>
				<div class="giftcard-hero__media" <?php enesdogan_reveal( 'scale-down' ); ?>>
					<?php
					echo enesdogan_image(
						$enesdogan_image,
						'enesdogan-wide',
						array( 'sizes' => '(max-width: 48em) 100vw, 50vw', 'fallback_alt' => get_the_title() )
					); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					?>
				</div>
			<?php endif; ?>
		</div>

		<div class="container">
			<ol class="giftcard-steps grid">
				<li class="giftcard-step" <?php enesdogan_reveal( 'fade' ); ?>>
					<h2 class="includes__item-title"><?php esc_html_e( 'Choisissez un montant', 'enesdogan' ); ?></h2>
					<p class="includes__item-detail"><?php esc_html_e( 'Un montant proposé, ou la somme de votre choix.', 'enesdogan' ); ?></p>
				</li>
				<li class="giftcard-step" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
					<h2 class="includes__item-title"><?php esc_html_e( 'Écrivez un mot', 'enesdogan' ); ?></h2>
					<p class="includes__item-detail"><?php esc_html_e( 'Nom du destinataire, e-mail et message personnel.', 'enesdogan' ); ?></p>
				</li>
				<li class="giftcard-step" <?php enesdogan_reveal( 'fade', 0.16 ); ?>>
					<h2 class="includes__item-title"><?php esc_html_e( 'Nous nous occupons du reste', 'enesdogan' ); ?></h2>
					<p class="includes__item-detail"><?php esc_html_e( 'La carte est envoyée par e-mail, valable un an.', 'enesdogan' ); ?></p>
				</li>
			</ol>
		</div>
	</article>
	<?php
endwhile;

get_footer();
