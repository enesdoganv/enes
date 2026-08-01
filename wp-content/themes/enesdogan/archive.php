<?php
/**
 * Fallback template.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();
?>

<div class="container">
	<?php if ( have_posts() ) : ?>
		<header class="article-header">
			<h1 class="article-header__title"><?php echo esc_html( wp_get_document_title() ); ?></h1>
		</header>

		<ul class="journal-list grid">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/journal/card' );
			endwhile;
			?>
		</ul>

		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => __( 'Précédent', 'enesdogan' ),
				'next_text' => __( 'Suivant', 'enesdogan' ),
			)
		);
		?>
	<?php else : ?>
		<div class="article-body">
			<p><?php esc_html_e( 'Aucun contenu pour le moment.', 'enesdogan' ); ?></p>
		</div>
	<?php endif; ?>
</div>

<?php
get_footer();
