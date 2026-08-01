<?php
/**
 * Second descriptor row — ref block 1280x332.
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
$enesdogan_eyeb   = (string) get_field( 'about_traits2_eyebrow' );
$enesdogan_traits = $enesdogan_split( (string) get_field( 'about_traits2_words' ) );

if ( empty( $enesdogan_traits ) ) {
	return;
}
?>
<section class="bio-canvas bio-traits-band">

	<hr class="bio-rule bio-traits-band__rule">

	<?php if ( '' !== trim( $enesdogan_eyeb ) ) : ?>
		<p class="bio-eyebrow bio-traits-band__eyebrow"><?php echo esc_html( $enesdogan_eyeb ); ?></p>
	<?php endif; ?>

	<ul class="bio-traits bio-traits-band__traits">
		<?php foreach ( $enesdogan_traits as $enesdogan_i => $enesdogan_word ) : ?>
			<li class="bio-trait" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.08 ); ?>><?php echo esc_html( $enesdogan_word ); ?></li>
		<?php endforeach; ?>
	</ul>

</section>
