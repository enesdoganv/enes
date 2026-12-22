<?php
/**
 * Template Name: Contact
 *
 * Mirrors the reference /contact-form-general/ block rhythm:
 *   banner 625 → form block → "dialogue" block → business block → links.
 *
 * The reference keeps its business enquiry on a separate /contact-business/
 * page; here it is a section of this page instead, so there is one contact URL
 * rather than two competing ones.
 *
 * The particulier/entreprise toggle above the form switches between this
 * page's own content and template-parts/contact/business-panel.php in place,
 * without navigating away — the same toggle also appears on every booking
 * product page (see inc/woocommerce.php).
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_email = (string) get_field( 'contact_email', 'option' );
	$enesdogan_phone = (string) get_field( 'contact_phone', 'option' );
	$enesdogan_city  = enesdogan_pll( (string) get_field( 'contact_city', 'option' ) );

	$enesdogan_dialogue_title = (string) get_field( 'contact_dialogue_title' );
	$enesdogan_dialogue_text  = (string) get_field( 'contact_dialogue_text' );
	?>

	<article <?php post_class(); ?>>

		<?php
		get_template_part(
			'template-parts/service/banner',
			null,
			array(
				'show_cta' => false,
				'tagline'  => __( 'On crée ça ensemble.', 'enesdogan' ),
			)
		);
		?>

		<section class="container">
			<div class="page-intro" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php enesdogan_eyebrow( (string) get_field( 'page_eyebrow' ) ); ?>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>
				<div class="page-intro__body"><?php the_content(); ?></div>
			</div>
		</section>

		<section class="container">
			<?php get_template_part( 'template-parts/contact/toggle' ); ?>
		</section>

		<div class="audience-panel" id="panel-particulier" role="tabpanel" aria-labelledby="tab-particulier">
			<section class="container">
				<?php get_template_part( 'template-parts/contact/service-picker' ); ?>
			</section>

			<section class="container contact-layout" data-service-picker-target>
				<div class="contact-layout__body">
					<?php get_template_part( 'template-parts/contact/form' ); ?>
				</div>

				<aside class="contact-layout__aside" <?php enesdogan_reveal( 'fade', 0.1 ); ?>>
					<?php if ( '' !== trim( $enesdogan_city ) ) : ?>
						<p class="eyebrow"><?php echo esc_html( $enesdogan_city ); ?></p>
					<?php endif; ?>

					<?php if ( is_email( $enesdogan_email ) ) : ?>
						<p><a href="<?php echo esc_url( 'mailto:' . $enesdogan_email ); ?>"><?php echo esc_html( $enesdogan_email ); ?></a></p>
					<?php endif; ?>

					<?php if ( '' !== trim( $enesdogan_phone ) ) : ?>
						<p><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $enesdogan_phone ) ); ?>"><?php echo esc_html( $enesdogan_phone ); ?></a></p>
					<?php endif; ?>

					<p><a href="https://www.instagram.com/enesdoganv/" rel="me noopener" target="_blank">Instagram @enesdoganv</a></p>
				</aside>
			</section>

			<?php if ( '' !== trim( $enesdogan_dialogue_title ) ) : ?>
				<section class="svc-travel">
					<div class="container">
						<h2 class="svc-packages__title" <?php enesdogan_reveal( 'fade' ); ?>>
							<?php echo esc_html( $enesdogan_dialogue_title ); ?>
						</h2>
						<p class="svc-travel__text"><?php echo esc_html( $enesdogan_dialogue_text ); ?></p>
					</div>
				</section>
			<?php endif; ?>
		</div>

		<div class="container">
			<?php get_template_part( 'template-parts/contact/business-panel' ); ?>
		</div>

		<div class="hub-divider"><hr></div>

		<?php get_template_part( 'template-parts/about/links' ); ?>

	</article>

	<?php
endwhile;

get_footer();
