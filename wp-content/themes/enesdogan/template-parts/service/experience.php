<?php
/**
 * Experience / process — ref block 2142, the tallest block on the page.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_steps = get_field( 'svc_experience' );
$enesdogan_title = (string) get_field( 'svc_experience_title' );

if ( ! is_array( $enesdogan_steps ) || empty( $enesdogan_steps ) ) {
	return;
}
?>
<section class="svc-experience">
	<div class="container">
		<h2 class="svc-experience__title" <?php enesdogan_reveal( 'fade' ); ?>>
			<?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : __( 'Comment ça se passe', 'enesdogan' ) ); ?>
		</h2>

		<ol class="svc-experience__list">
			<?php foreach ( $enesdogan_steps as $enesdogan_i => $enesdogan_step ) : ?>
				<li class="svc-step" <?php enesdogan_reveal( 'fade', $enesdogan_i * 0.06 ); ?>>
					<h3 class="svc-step__title"><?php echo esc_html( (string) ( $enesdogan_step['step_title'] ?? '' ) ); ?></h3>
					<?php if ( ! empty( $enesdogan_step['step_text'] ) ) : ?>
						<p class="svc-step__text"><?php echo esc_html( (string) $enesdogan_step['step_text'] ); ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
