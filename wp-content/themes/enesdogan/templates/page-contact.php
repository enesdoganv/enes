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
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_email = (string) get_field( 'contact_email', 'option' );
	$enesdogan_phone = (string) get_field( 'contact_phone', 'option' );
	$enesdogan_city  = (string) get_field( 'contact_city', 'option' );

	$enesdogan_dialogue_title = (string) get_field( 'contact_dialogue_title' );
	$enesdogan_dialogue_text  = (string) get_field( 'contact_dialogue_text' );
	$enesdogan_pro_title      = (string) get_field( 'contact_pro_title' );
	$enesdogan_pro_text       = (string) get_field( 'contact_pro_text' );
	?>

	<article <?php post_class(); ?>>

		<?php get_template_part( 'template-parts/service/banner' ); ?>

		<section class="container">
			<div class="page-intro" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php enesdogan_eyebrow( (string) get_field( 'page_eyebrow' ) ); ?>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>
				<div class="page-intro__body"><?php the_content(); ?></div>
			</div>
		</section>

		<section class="container contact-layout">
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

		<div class="hub-divider"><hr></div>

		<?php if ( '' !== trim( $enesdogan_pro_title ) ) : ?>
			<section class="svc-experience contact-pro" id="professionnels">
				<div class="container">
					<h2 class="svc-experience__title" <?php enesdogan_reveal( 'fade' ); ?>>
						<?php echo esc_html( $enesdogan_pro_title ); ?>
					</h2>

					<?php if ( '' !== trim( $enesdogan_pro_text ) ) : ?>
						<p class="contact-pro__lead"><?php echo esc_html( $enesdogan_pro_text ); ?></p>
					<?php endif; ?>

					<?php get_template_part( 'template-parts/contact/form', null, array( 'business' => true ) ); ?>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/about/links' ); ?>

	</article>

	<?php
endwhile;

get_footer();
