<?php
/**
 * Business ("entreprise") panel: reused on the Contact page and on every
 * booking product page's merged view. Pulls its copy from the language's
 * own Contact page (contact_pro_title / contact_pro_text ACF fields) so the
 * text is edited in one place regardless of where the panel is shown.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_contact_id = (int) ( function_exists( 'enesdogan_page_url_by_template' )
	? url_to_postid( enesdogan_page_url_by_template( 'templates/page-contact.php' ) )
	: 0 );

$enesdogan_pro_title = $enesdogan_contact_id ? (string) get_field( 'contact_pro_title', $enesdogan_contact_id ) : '';
$enesdogan_pro_text  = $enesdogan_contact_id ? (string) get_field( 'contact_pro_text', $enesdogan_contact_id ) : '';
?>
<div class="audience-panel" id="panel-entreprise" role="tabpanel" aria-labelledby="tab-entreprise" hidden>
	<?php if ( '' !== trim( $enesdogan_pro_title ) ) : ?>
		<h2 class="svc-experience__title"><?php echo esc_html( $enesdogan_pro_title ); ?></h2>
	<?php endif; ?>

	<?php if ( '' !== trim( $enesdogan_pro_text ) ) : ?>
		<p class="contact-pro__lead"><?php echo esc_html( $enesdogan_pro_text ); ?></p>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/contact/form', null, array( 'business' => true ) ); ?>
</div>
