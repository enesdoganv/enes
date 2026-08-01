<?php
/**
 * Template Name: À propos
 *
 * Mirrors the reference /about/ page block for block:
 *
 *   banner → "this is me" canvas (+ first descriptor row) → video banner
 *   → facts + obsession canvas → second descriptor row → CTA button
 *   → kind words spotlight → more links → closing strip
 *
 * Positions live in 14-about-page.css; every one is a live measurement of the
 * reference at 1280×720 (reference/AUDIT-ABOUT-PAGE.md).
 *
 * Classes are namespaced `bio-` rather than reusing the homepage's `.about__*`,
 * which previously leaked canvas widths onto this template.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_id = (int) get_the_ID();

	/**
	 * Split a comma-separated field into trimmed words.
	 *
	 * @return array<int,string>
	 */
	$enesdogan_words = static function ( string $raw ): array {
		return array_values(
			array_filter(
				array_map( 'trim', explode( ',', $raw ) ),
				static fn( string $w ): bool => '' !== $w
			)
		);
	};

	get_template_part( 'template-parts/about/banner' );

	echo '<div class="bio-spacer"></div>'; // ref spacer block, 40px

	get_template_part( 'template-parts/about/intro', null, array( 'words' => $enesdogan_words ) );
	get_template_part( 'template-parts/about/video' );

	echo '<div class="bio-spacer"></div>'; // ref spacer block, 40px

	get_template_part( 'template-parts/about/facts' );
	get_template_part( 'template-parts/about/traits-band', null, array( 'words' => $enesdogan_words ) );
	?>

	<div class="container band__actions">
		<a class="btn" href="<?php echo esc_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ); ?>">
			<?php echo esc_html( (string) ( get_field( 'about_cta_label' ) ?: __( 'Je suis prêt — écrivons-nous', 'enesdogan' ) ) ); ?>
		</a>
	</div>

	<?php
	get_template_part( 'template-parts/about/kudos' );
	get_template_part( 'template-parts/about/links' );
	get_template_part(
		'template-parts/sections/closing-strip',
		null,
		array(
			'title_field'  => 'about_closing_title',
			'images_field' => 'about_closing_images',
		)
	);

	echo '<div class="bio-spacer"></div>'; // ref trailing spacer block, 40px
endwhile;

get_footer();
