<?php
/**
 * Related journal posts — ref blocks 93 (label) + 1889 (feed).
 *
 * Filtered by the category tied to this service, so a wedding page shows
 * wedding stories rather than whatever happens to be newest.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_label = (string) get_field( 'svc_related_label' );
$enesdogan_term  = (string) get_field( 'svc_related_category' );

$enesdogan_query = array(
	'post_type'      => 'post',
	'posts_per_page' => 3,
	'post_status'    => 'publish',
) + enesdogan_lang_query_args() + enesdogan_exclude_brands_args();

if ( '' !== trim( $enesdogan_term ) ) {
	$enesdogan_query['category_name'] = sanitize_title( $enesdogan_term );
}

$enesdogan_posts = get_posts( $enesdogan_query );

// Never render an empty feed — fall back to the newest stories.
if ( empty( $enesdogan_posts ) ) {
	unset( $enesdogan_query['category_name'] );
	$enesdogan_posts = get_posts( $enesdogan_query );
}

if ( empty( $enesdogan_posts ) ) {
	return;
}
?>
<div class="hub-divider"><hr></div>

<?php if ( '' !== trim( $enesdogan_label ) ) : ?>
	<div class="svc-label">
		<p class="svc-label__text"><?php echo esc_html( $enesdogan_label ); ?></p>
	</div>
<?php endif; ?>

<section class="story-preview">
	<div class="container">
		<ul class="story-list grid">
			<?php foreach ( $enesdogan_posts as $enesdogan_i => $enesdogan_post ) : ?>
				<?php
				$enesdogan_pid   = (int) $enesdogan_post->ID;
				$enesdogan_terms = get_the_category( $enesdogan_pid );
				?>
				<li class="story-card" <?php enesdogan_reveal( 'scale-down', $enesdogan_i * 0.1 ); ?>>
					<?php if ( has_post_thumbnail( $enesdogan_pid ) ) : ?>
						<div class="story-card__media">
							<?php
							echo enesdogan_image(
								(int) get_post_thumbnail_id( $enesdogan_pid ),
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 30vw',
									'fallback_alt' => get_the_title( $enesdogan_pid ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					<?php endif; ?>

					<h3 class="story-card__title">
						<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_pid ) ); ?>">
							<?php echo esc_html( get_the_title( $enesdogan_pid ) ); ?>
						</a>
					</h3>

					<?php if ( ! empty( $enesdogan_terms ) ) : ?>
						<p class="story-card__tags"><?php echo esc_html( $enesdogan_terms[0]->name ); ?></p>
					<?php endif; ?>

					<span class="story-card__arrow" aria-hidden="true">
						<svg width="28" height="12" viewBox="0 0 28 12" focusable="false">
							<path d="M1 6h26m0 0l-5.5-5M27 6l-5.5 5" fill="none" stroke="currentColor" stroke-width="1"/>
						</svg>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
