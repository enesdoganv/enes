<?php
/**
 * Overlapping image collage — the reference's "THE BEST IS / YET TO COME" band.
 *
 * The reference lays this out on a 1280×1307 absolute canvas. We reproduce each
 * element's position as a percentage of that canvas so the composition scales
 * intact; below 992px it falls back to a mosaic (see 08-sections.css).
 *
 * Positions are live measurements — reference/AUDIT-ROUND-2.md §1.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'get_field' ) ) {
	return;
}

$enesdogan_heading = (string) get_field( 'collage_heading' );
$enesdogan_images  = get_field( 'collage_images' );

if ( ! is_array( $enesdogan_images ) ) {
	$enesdogan_images = array();
}

if ( '' === trim( $enesdogan_heading ) && empty( $enesdogan_images ) ) {
	return;
}

/*
 * Slot order matches the reference's z-order and placement:
 *   a = large left, b = upper middle, c = tall right, d = lower middle.
 */
$enesdogan_slots = array( 'a', 'b', 'c', 'd' );

// Each slot's rendered width as a share of the viewport, for `sizes`.
$enesdogan_slot_sizes = array(
	'a' => '(max-width: 62em) 50vw, 33vw',
	'b' => '(max-width: 62em) 50vw, 21vw',
	'c' => '(max-width: 62em) 50vw, 31vw',
	'd' => '(max-width: 62em) 50vw, 21vw',
);
?>
<section class="collage">
	<div class="collage__canvas">

		<?php if ( '' !== trim( $enesdogan_heading ) ) : ?>
			<h2 class="collage__heading" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php echo esc_html( $enesdogan_heading ); ?>
			</h2>
		<?php endif; ?>

		<?php
		foreach ( $enesdogan_slots as $enesdogan_i => $enesdogan_slot ) :
			$enesdogan_image_id = (int) ( $enesdogan_images[ $enesdogan_i ] ?? 0 );

			if ( ! $enesdogan_image_id ) {
				continue;
			}
			?>
			<figure
				class="collage__item collage__item--<?php echo esc_attr( $enesdogan_slot ); ?>"
				<?php enesdogan_reveal( 'scale-down', $enesdogan_i * 0.09 ); ?>
			>
				<?php
				echo enesdogan_image(
					$enesdogan_image_id,
					'enesdogan-card',
					array(
						'sizes'        => $enesdogan_slot_sizes[ $enesdogan_slot ],
						'fallback_alt' => $enesdogan_heading,
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</figure>
		<?php endforeach; ?>

		<?php
		/*
		 * The reference keeps the REAL / INTENTIONAL / LUXURY row and its two
		 * full-bleed rules inside this same canvas, near its foot — not as a
		 * separate section.
		 */
		$enesdogan_words = array_values(
			array_filter(
				array_map( 'trim', explode( ',', (string) get_field( 'statement_words' ) ) ),
				static fn( string $word ): bool => '' !== $word
			)
		);

		if ( ! empty( $enesdogan_words ) ) :
			?>
			<hr class="collage__rule collage__rule--top">

			<ul class="collage__statement">
				<?php foreach ( $enesdogan_words as $enesdogan_i => $enesdogan_word ) : ?>
					<li class="statement__word" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.12 ); ?>>
						<?php echo esc_html( $enesdogan_word ); ?>
					</li>
				<?php endforeach; ?>
			</ul>

			<hr class="collage__rule collage__rule--bottom">
		<?php endif; ?>

	</div>
</section>
