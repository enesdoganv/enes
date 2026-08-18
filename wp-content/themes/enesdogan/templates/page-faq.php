<?php
/**
 * Template Name: FAQ
 *
 * Same header/title/content shape as the default page template, plus:
 *  - a live search box above the questions: typing filters a dropdown of
 *    matching questions (text highlighted) that jumps to the full answer
 *    below when clicked (assets/js/modules/faq-search.js);
 *  - a "Journal" sidebar linking into the most-read editorial articles —
 *    a deliberate internal link from this high-intent support page into
 *    content marketing (template-parts/journal/most-read.php).
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class(); ?>>
		<header class="article-header">
			<div class="container">
				<h1 class="article-header__title"><?php the_title(); ?></h1>
			</div>
		</header>

		<div class="container">
			<div class="page-with-sidebar">
				<?php
				get_template_part(
					'template-parts/journal/most-read',
					null,
					array( 'heading' => __( 'Journal', 'enesdogan' ) )
				);
				?>

				<div class="page-with-sidebar__main">
					<div class="live-search" data-faq-search>
						<label class="screen-reader-text" for="faq-search-input">
							<?php esc_html_e( 'Rechercher une question', 'enesdogan' ); ?>
						</label>
						<input
							type="search"
							id="faq-search-input"
							class="live-search__input"
							autocomplete="off"
							placeholder="<?php esc_attr_e( 'Rechercher une question…', 'enesdogan' ); ?>"
							data-no-results="<?php esc_attr_e( 'Aucune question ne correspond à votre recherche.', 'enesdogan' ); ?>"
						>
						<ul class="live-search__results" hidden></ul>
					</div>

					<div class="article-body faq-list" data-faq-list>
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
