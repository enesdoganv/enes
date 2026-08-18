<?php
/**
 * Closing image strip — the reference's "START LIVING YOUR DREAM" band,
 * sitting immediately before the footer.
 *
 * Reference (AUDIT-ROUND-2.md §6): a centred heading over a full-width row of
 * SIX images at 178×202 (ratio 0.883) with a 12px gap.
 *
 * @package EnesDogan
 *
 * @var array{title_field?:string,images_field?:string,post_id?:int} $args
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) {
	return;
}

$args = isset( $args ) && is_array( $args ) ? $args : array();

$enesdogan_title_field  = (string) ( $args['title_field'] ?? 'closing_title' );
$enesdogan_images_field = (string) ( $args['images_field'] ?? 'closing_images' );

/*
 * An explicit post ID matters on the posts page: after the loop, get_field()
 * with no ID reads the last post rather than the page carrying these fields.
 */
$enesdogan_source = $args['post_id'] ?? false;

$enesdogan_title  = (string) get_field( $enesdogan_title_field, $enesdogan_source );
$enesdogan_images = get_field( $enesdogan_images_field, $enesdogan_source );

if ( ! is_array( $enesdogan_images ) ) {
	$enesdogan_images = array();
}

if ( '' === trim( $enesdogan_title ) && empty( $enesdogan_images ) ) {
	return;
}

// The reference shows exactly six.
$enesdogan_images = array_slice( $enesdogan_images, 0, 6 );

/*
 * Each image links to the Portfolio page — straight to that same photo if
 * it's also in the Portfolio gallery (matched by attachment ID against the
 * anchors templates/page-portfolio.php sets on every gallery item), or just
 * the page itself otherwise.
 */
$enesdogan_portfolio_url = enesdogan_page_url_by_template( 'templates/page-portfolio.php' );
$enesdogan_portfolio_ids = array();

if ( '' !== $enesdogan_portfolio_url ) {
	$enesdogan_portfolio_page = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'meta_key'       => '_wp_page_template',
			'meta_value'     => 'templates/page-portfolio.php',
			'lang'           => function_exists( 'pll_current_language' ) ? pll_current_language() : '',
			'fields'         => 'ids',
		)
	);

	if ( $enesdogan_portfolio_page ) {
		$enesdogan_gallery_ids = get_field( 'page_gallery', (int) $enesdogan_portfolio_page[0] );
		if ( is_array( $enesdogan_gallery_ids ) ) {
			$enesdogan_portfolio_ids = array_map( 'intval', $enesdogan_gallery_ids );
		}
	}
}
?>
<section class="closing-strip">
	<div class="container">

		<?php if ( '' !== trim( $enesdogan_title ) ) : ?>
			<h2 class="closing-strip__title" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php echo esc_html( $enesdogan_title ); ?>
			</h2>
		<?php endif; ?>

		<?php if ( ! empty( $enesdogan_images ) ) : ?>
			<ul class="closing-strip__list">
				<?php foreach ( $enesdogan_images as $enesdogan_i => $enesdogan_image_id ) : ?>
					<?php
					$enesdogan_image_id = (int) $enesdogan_image_id;
					$enesdogan_href     = $enesdogan_portfolio_url;
					if ( in_array( $enesdogan_image_id, $enesdogan_portfolio_ids, true ) ) {
						$enesdogan_href .= '#portfolio-img-' . $enesdogan_image_id;
					}
					?>
					<li <?php enesdogan_reveal( 'scale-down', $enesdogan_i * 0.06 ); ?>>
						<?php if ( '' !== $enesdogan_href ) : ?>
						<a href="<?php echo esc_url( $enesdogan_href ); ?>">
						<?php endif; ?>
							<?php
							echo enesdogan_image(
								$enesdogan_image_id,
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 62em) 33vw, 15vw',
									'fallback_alt' => $enesdogan_title,
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						<?php if ( '' !== $enesdogan_href ) : ?>
						</a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>

	</div>
</section>
