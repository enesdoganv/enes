<?php
/**
 * "This is me" canvas — ref block 1311, including the first descriptor row.
 *
 * @package EnesDogan
 *
 * @var array{words:callable} $args
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();

$enesdogan_split = $args['words'] ?? static fn( string $raw ): array => array_values(
	array_filter( array_map( 'trim', explode( ',', $raw ) ), static fn( string $w ): bool => '' !== $w )
);
$enesdogan_title  = (string) get_field( 'about_intro_title' );
$enesdogan_text   = (string) get_field( 'about_intro_text' );
$enesdogan_images = get_field( 'about_intro_images' );
$enesdogan_label  = (string) get_field( 'about_intro_cta_label' );
$enesdogan_eyeb   = (string) get_field( 'about_traits_eyebrow' );
$enesdogan_traits = $enesdogan_split( (string) get_field( 'about_traits_words' ) );

if ( ! is_array( $enesdogan_images ) ) {
	$enesdogan_images = array();
}

if ( '' === trim( $enesdogan_title ) && empty( $enesdogan_images ) ) {
	return;
}
?>
<section class="bio-canvas bio-intro">

	<h2 class="bio-heading bio-intro__title" <?php enesdogan_reveal( 'fade' ); ?>>
		<?php echo esc_html( $enesdogan_title ); ?>
	</h2>

	<?php if ( ! empty( $enesdogan_images[1] ) ) : ?>
		<figure class="bio-figure bio-intro__img--far" <?php enesdogan_reveal( 'scale-down' ); ?>>
			<?php echo enesdogan_image( (int) $enesdogan_images[1], 'enesdogan-card', array( 'sizes' => '(max-width: 62em) 50vw, 28vw', 'fallback_alt' => $enesdogan_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</figure>
	<?php endif; ?>

	<?php if ( ! empty( $enesdogan_images[0] ) ) : ?>
		<figure class="bio-figure bio-intro__img--near" <?php enesdogan_reveal( 'scale-down', 0.08 ); ?>>
			<?php echo enesdogan_image( (int) $enesdogan_images[0], 'enesdogan-card', array( 'sizes' => '(max-width: 62em) 50vw, 29vw', 'fallback_alt' => $enesdogan_title ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</figure>
	<?php endif; ?>

	<div class="bio-prose bio-intro__text" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
		<?php echo wp_kses_post( $enesdogan_text ); ?>
	</div>

	<p class="bio-intro__cta" <?php enesdogan_reveal( 'fade', 0.16 ); ?>>
		<a class="btn" href="<?php echo esc_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ); ?>">
			<?php echo esc_html( '' !== trim( $enesdogan_label ) ? $enesdogan_label : __( 'Prenons contact', 'enesdogan' ) ); ?>
		</a>
	</p>

	<hr class="bio-rule bio-intro__rule">

	<?php if ( '' !== trim( $enesdogan_eyeb ) ) : ?>
		<p class="bio-eyebrow bio-intro__eyebrow"><?php echo esc_html( $enesdogan_eyeb ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $enesdogan_traits ) ) : ?>
		<ul class="bio-traits bio-intro__traits">
			<?php foreach ( $enesdogan_traits as $enesdogan_i => $enesdogan_word ) : ?>
				<li class="bio-trait" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.08 ); ?>><?php echo esc_html( $enesdogan_word ); ?></li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>

	<hr class="bio-rule bio-intro__rule--end">

</section>
