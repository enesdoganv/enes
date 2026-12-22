<?php
/**
 * Hero slideshow.
 *
 * @package EnesDogan
 *
 * @var array{field:string,autoplay:bool,interval:int,mobile_portrait?:bool} $args
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();

$enesdogan_field    = (string) ( $args['field'] ?? 'hero_slides' );
$enesdogan_autoplay = (bool) ( $args['autoplay'] ?? true );
$enesdogan_interval = (int) ( $args['interval'] ?? 5000 );
// Portrait screens get a portrait photo instead of a strip cut from the 16:9 one.
$enesdogan_portrait = (bool) ( $args['mobile_portrait'] ?? false );

$enesdogan_slides = function_exists( 'get_field' ) ? get_field( $enesdogan_field ) : array();

if ( ! is_array( $enesdogan_slides ) || empty( $enesdogan_slides ) ) {
	return;
}

$enesdogan_total = count( $enesdogan_slides );
?>
<section
	class="hero"
	data-autoplay="<?php echo $enesdogan_autoplay ? 'true' : 'false'; ?>"
	data-interval="<?php echo esc_attr( (string) $enesdogan_interval ); ?>"
	aria-roledescription="carousel"
	aria-label="<?php esc_attr_e( 'Diaporama de présentation', 'enesdogan' ); ?>"
>
	<div class="hero__slides">
		<?php foreach ( $enesdogan_slides as $enesdogan_i => $enesdogan_slide ) : ?>
			<?php
			$enesdogan_image_id = (int) ( $enesdogan_slide[ $enesdogan_field . '_image' ] ?? 0 );
			$enesdogan_title    = (string) ( $enesdogan_slide[ $enesdogan_field . '_title' ] ?? '' );
			$enesdogan_subtitle = (string) ( $enesdogan_slide[ $enesdogan_field . '_subtitle' ] ?? '' );
			$enesdogan_label    = (string) ( $enesdogan_slide[ $enesdogan_field . '_cta_label' ] ?? '' );
			$enesdogan_link     = $enesdogan_slide[ $enesdogan_field . '_cta_url' ] ?? null;
			$enesdogan_href     = is_array( $enesdogan_link ) ? (string) ( $enesdogan_link['url'] ?? '' ) : '';
			$enesdogan_target   = is_array( $enesdogan_link ) ? (string) ( $enesdogan_link['target'] ?? '' ) : '';
			?>
			<div
				class="hero__slide<?php echo 0 === $enesdogan_i ? ' is-active' : ''; ?>"
				role="group"
				aria-roledescription="slide"
				aria-label="<?php
					printf(
						/* translators: 1: slide number, 2: total slides. */
						esc_attr__( '%1$d sur %2$d', 'enesdogan' ),
						(int) $enesdogan_i + 1,
						(int) $enesdogan_total
					);
				?>"
				aria-hidden="<?php echo 0 === $enesdogan_i ? 'false' : 'true'; ?>"
			>
				<div class="hero__media">
					<?php
					/*
					 * Slide one is the LCP element: eager and high priority.
					 * Every other slide is held back until it is needed — see
					 * the note in enesdogan_image() on why `lazy` cannot do this
					 * job for a stacked slideshow. Slide two used to be exempt
					 * so the first advance would be instant, but leaving it to
					 * Smush's lazy-loader dropped its srcset: every visitor,
					 * phone included, pulled the full 2048px file (296 KB, six
					 * times the LCP image) while the hero was still painting.
					 * slideshow.js already hydrates index + 1, so the next slide
					 * is still ready before the carousel reaches it.
					 */
					$enesdogan_img = enesdogan_image(
						$enesdogan_image_id,
						'enesdogan-hero',
						array(
							'sizes'         => '100vw',
							'loading'       => 0 === $enesdogan_i ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $enesdogan_i ? 'high' : '',
							'fallback_alt'  => $enesdogan_title,
							'defer'         => $enesdogan_i > 0,
						)
					);

					/*
					 * Portrait screens: a <source> with the portrait photo. Held
					 * back as data-srcset on every slide but the first, exactly
					 * like the <img>, because a <picture> would otherwise fetch
					 * it for all eight slides on first paint. slideshow.js moves
					 * it into srcset together with the <img>.
					 */
					$enesdogan_mobile = ( $enesdogan_portrait && '' !== $enesdogan_img ) ? enesdogan_hero_mobile_source( $enesdogan_image_id ) : null;

					if ( $enesdogan_mobile ) {
						if ( '' !== $enesdogan_mobile['position'] ) {
							$enesdogan_var = '--pos-m: ' . $enesdogan_mobile['position'] . ';';
							$enesdogan_img = false !== strpos( $enesdogan_img, ' style="' )
								? preg_replace( '/ style="/', ' style="' . $enesdogan_var . ' ', $enesdogan_img, 1 )
								: preg_replace( '/<img /', '<img style="' . $enesdogan_var . '" ', $enesdogan_img, 1 );
						}

						$enesdogan_img = sprintf(
							'<picture><source media="(orientation: portrait)" %1$s="%2$s" sizes="%3$s">%4$s</picture>',
							$enesdogan_i > 0 ? 'data-srcset' : 'srcset',
							esc_attr( $enesdogan_mobile['srcset'] ),
							esc_attr( $enesdogan_mobile['sizes'] ),
							$enesdogan_img
						);
					}

					echo $enesdogan_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
					?>
					<div class="hero__tint" aria-hidden="true"></div>
				</div>

				<?php if ( '' !== $enesdogan_title || '' !== $enesdogan_subtitle ) : ?>
					<div class="hero__content">
						<div class="hero__inner">
							<?php if ( '' !== $enesdogan_title ) : ?>
								<h2 class="hero__title">
									<?php
									echo enesdogan_spanify( $enesdogan_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped per word.
									?>
								</h2>
							<?php endif; ?>

							<?php if ( '' !== $enesdogan_subtitle ) : ?>
								<p class="hero__subtitle"><?php echo esc_html( $enesdogan_subtitle ); ?></p>
							<?php endif; ?>

							<?php if ( '' !== $enesdogan_label && '' !== $enesdogan_href ) : ?>
								<p class="hero__cta">
									<a
										class="btn btn--ghost"
										href="<?php echo esc_url( $enesdogan_href ); ?>"
										<?php if ( '_blank' === $enesdogan_target ) : ?>
											target="_blank" rel="noopener"
										<?php endif; ?>
									><?php echo esc_html( $enesdogan_label ); ?></a>
								</p>
							<?php endif; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>

	<?php if ( $enesdogan_total > 1 ) : ?>
		<button class="hero__arrow hero__arrow--prev" type="button">
			<span class="screen-reader-text"><?php esc_html_e( 'Image précédente', 'enesdogan' ); ?></span>
			<svg width="28" height="12" viewBox="0 0 28 12" aria-hidden="true" focusable="false">
				<path d="M27 6H1m0 0l5.5-5M1 6l5.5 5" fill="none" stroke="currentColor" stroke-width="1"/>
			</svg>
		</button>

		<button class="hero__arrow hero__arrow--next" type="button">
			<span class="screen-reader-text"><?php esc_html_e( 'Image suivante', 'enesdogan' ); ?></span>
			<svg width="28" height="12" viewBox="0 0 28 12" aria-hidden="true" focusable="false">
				<path d="M1 6h26m0 0l-5.5-5M27 6l-5.5 5" fill="none" stroke="currentColor" stroke-width="1"/>
			</svg>
		</button>

		<p class="hero__counter" aria-hidden="true">
			<span class="hero__counter-current">01</span>
			<span class="hero__counter-sep">/</span>
			<span class="hero__counter-total"><?php echo esc_html( str_pad( (string) $enesdogan_total, 2, '0', STR_PAD_LEFT ) ); ?></span>
		</p>

		<p class="hero__live screen-reader-text" aria-live="polite"></p>
	<?php endif; ?>
</section>
