<?php
/**
 * Template Name: Accueil
 *
 * Homepage. Section order mirrors the reference exactly (verified page by page
 * against the reference PDF export — see reference/AUDIT-ROUND-2.md):
 *
 *   hero → collage (with the statement row inside its canvas) → latest stories
 *   → about (with the service tagline row inside its canvas)
 *   → testimonial spotlight → divider band → closing strip
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

/*
 * The homepage leads with an eight-slide hero, so no visible heading can serve
 * as the page's h1 — each slide carries its own title. A visually hidden h1
 * gives screen readers and search engines the one page-level heading the
 * document needs, without altering the design.
 */
printf(
	'<h1 class="screen-reader-text">%s</h1>',
	esc_html( get_bloginfo( 'description' ) ?: get_the_title() )
);

get_template_part(
	'template-parts/hero/slideshow',
	null,
	array(
		'field'    => 'hero_slides',
		'autoplay' => true,
		'interval' => 5000,
	)
);

get_template_part( 'template-parts/sections/collage' ); // includes the statement row
get_template_part( 'template-parts/sections/story-preview' );
get_template_part( 'template-parts/sections/about' ); // includes the service tagline row
get_template_part( 'template-parts/sections/testimonials' );
?>

	<div class="container band">
		<hr class="band__rule">
	</div>

	<div class="container band__actions">
		<a class="btn" href="<?php echo esc_url( (string) get_permalink( (int) get_option( 'page_for_posts' ) ) ); ?>">
			<?php esc_html_e( 'Voir plus d’histoires', 'enesdogan' ); ?>
		</a>
	</div>

<?php
get_template_part( 'template-parts/sections/closing-strip' );

get_footer();
