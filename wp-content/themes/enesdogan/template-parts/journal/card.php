<?php
/**
 * Journal card, used inside the loop on archives.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_standfirst = function_exists( 'get_field' ) ? (string) get_field( 'article_standfirst' ) : '';
$enesdogan_terms      = get_the_category();
?>
<li class="journal-card" <?php enesdogan_reveal( 'scale-down' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="journal-card__media">
			<?php
			echo enesdogan_image(
				(int) get_post_thumbnail_id(),
				'enesdogan-card',
				array(
					'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 33vw',
					'fallback_alt' => get_the_title(),
				)
			); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			?>
		</div>
	<?php endif; ?>

	<div class="journal-card__body">
		<?php if ( ! empty( $enesdogan_terms ) ) : ?>
			<p class="journal-card__meta">
				<?php echo esc_html( $enesdogan_terms[0]->name ); ?>
				<span aria-hidden="true">·</span>
				<?php echo esc_html( get_the_date() ); ?>
			</p>
		<?php endif; ?>

		<h2 class="journal-card__title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h2>

		<?php if ( '' !== trim( $enesdogan_standfirst ) ) : ?>
			<p class="journal-card__standfirst"><?php echo esc_html( $enesdogan_standfirst ); ?></p>
		<?php endif; ?>
	</div>
</li>
