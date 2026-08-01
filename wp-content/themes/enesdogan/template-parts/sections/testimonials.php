<?php
/**
 * Testimonial spotlight — the reference's "KIND WORDS" band.
 *
 * Reference (AUDIT-ROUND-2.md §4): ONE testimonial shown large — photo left,
 * name / location / long quote right — with a button below. Not a grid.
 *
 * We hold all our real testimonials in the markup and rotate between them, so
 * only one is ever prominent at a time. Without JS the first one shows and the
 * controls are hidden, so nothing is lost.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_kudos = enesdogan_get_testimonials( 5 );

if ( empty( $enesdogan_kudos ) ) {
	return;
}

$enesdogan_title = function_exists( 'get_field' ) ? (string) get_field( 'testimonials_title' ) : '';
$enesdogan_more  = enesdogan_page_url_by_template( 'templates/page-about.php' );
$enesdogan_total = count( $enesdogan_kudos );
?>
<section class="kudos" data-kudos>
	<div class="container">

		<h2 class="kudos__title" <?php enesdogan_reveal( 'fade' ); ?>>
			<?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : __( 'Leurs mots', 'enesdogan' ) ); ?>
		</h2>

		<?php foreach ( $enesdogan_kudos as $enesdogan_i => $enesdogan_item ) : ?>
			<?php
			$enesdogan_author  = function_exists( 'get_field' ) ? (string) get_field( 'kudos_author', $enesdogan_item->ID ) : '';
			$enesdogan_context = function_exists( 'get_field' ) ? (string) get_field( 'kudos_context', $enesdogan_item->ID ) : '';
			$enesdogan_photo   = (int) get_post_thumbnail_id( $enesdogan_item->ID );
			?>
			<figure
				class="kudos__spotlight kudos__slide"
				data-kudos-slide="<?php echo esc_attr( (string) $enesdogan_i ); ?>"
				<?php echo 0 === $enesdogan_i ? '' : 'hidden'; ?>
			>
				<?php if ( $enesdogan_photo ) : ?>
					<div class="kudos__media" <?php enesdogan_reveal( 'scale-down' ); ?>>
						<?php
						echo enesdogan_image(
							$enesdogan_photo,
							'enesdogan-card',
							array(
								'sizes'        => '(max-width: 48em) 100vw, 37vw',
								'fallback_alt' => $enesdogan_author,
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
					</div>
				<?php endif; ?>

				<div class="kudos__body" <?php enesdogan_reveal( 'fade', 0.1 ); ?>>
					<figcaption>
						<p class="kudos__author">
							<?php echo esc_html( '' !== $enesdogan_author ? $enesdogan_author : $enesdogan_item->post_title ); ?>
						</p>

						<?php if ( '' !== trim( $enesdogan_context ) ) : ?>
							<p class="kudos__context"><?php echo esc_html( $enesdogan_context ); ?></p>
						<?php endif; ?>
					</figcaption>

					<blockquote class="kudos__quote">
						<?php echo wp_kses_post( wpautop( $enesdogan_item->post_content ) ); ?>
					</blockquote>
				</div>
			</figure>
		<?php endforeach; ?>

		<?php if ( $enesdogan_total > 1 ) : ?>
			<div class="kudos__nav" role="tablist" aria-label="<?php esc_attr_e( 'Témoignages', 'enesdogan' ); ?>" hidden data-kudos-nav>
				<?php for ( $enesdogan_i = 0; $enesdogan_i < $enesdogan_total; $enesdogan_i++ ) : ?>
					<button
						class="kudos__dot"
						type="button"
						role="tab"
						aria-selected="<?php echo 0 === $enesdogan_i ? 'true' : 'false'; ?>"
						data-kudos-dot="<?php echo esc_attr( (string) $enesdogan_i ); ?>"
					>
						<span class="screen-reader-text">
							<?php
							printf(
								/* translators: %d: testimonial number. */
								esc_html__( 'Témoignage %d', 'enesdogan' ),
								(int) $enesdogan_i + 1
							);
							?>
						</span>
					</button>
				<?php endfor; ?>
			</div>
		<?php endif; ?>

		<p class="kudos__actions" <?php enesdogan_reveal( 'fade', 0.15 ); ?>>
			<a class="btn" href="<?php echo esc_url( $enesdogan_more ); ?>">
				<?php esc_html_e( 'Plus de témoignages', 'enesdogan' ); ?>
			</a>
		</p>

	</div>
</section>
