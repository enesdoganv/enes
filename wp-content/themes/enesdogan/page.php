<?php
/**
 * Default page template.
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

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article-hero" <?php enesdogan_reveal( 'scale-down' ); ?>>
				<?php
				echo enesdogan_image(
					(int) get_post_thumbnail_id(),
					'enesdogan-hero',
					array(
						'sizes'        => '100vw',
						'fallback_alt' => get_the_title(),
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		<?php endif; ?>

		<div class="container">
			<div class="article-body">
				<?php the_content(); ?>
			</div>
		</div>
	</article>
	<?php
endwhile;

get_footer();
