<?php
/**
 * 404 template.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container">
	<div class="article-body text-center">
		<h1 class="section-title"><?php esc_html_e( 'Page introuvable', 'enesdogan' ); ?></h1>
		<p><?php esc_html_e( 'Cette page n’existe pas ou a été déplacée.', 'enesdogan' ); ?></p>
		<p>
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Retour à l’accueil', 'enesdogan' ); ?>
			</a>
		</p>
	</div>
</div>

<?php
get_footer();
