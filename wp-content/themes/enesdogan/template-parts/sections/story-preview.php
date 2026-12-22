<?php
/**
 * Latest stories — the reference's "LATEST / LOVE & LIFE STORIES" band.
 *
 * Deliberately its own card pattern, not the site-wide one. Reference
 * (AUDIT-ROUND-2.md §3): image with nothing overlaid, then below it a centred
 * title, centred category tags and a centred arrow link. No button per card;
 * one black button under the whole row.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_eyebrow = function_exists( 'get_field' ) ? (string) get_field( 'stories_eyebrow' ) : '';
$enesdogan_title   = function_exists( 'get_field' ) ? (string) get_field( 'journal_title' ) : '';
$enesdogan_count   = function_exists( 'get_field' ) ? (int) get_field( 'journal_count' ) : 3;

if ( $enesdogan_count < 1 ) {
	$enesdogan_count = 3;
}

$enesdogan_posts = get_posts(
	array(
		'post_type'      => 'post',
		'posts_per_page' => $enesdogan_count,
		'post_status'    => 'publish',
	) + enesdogan_lang_query_args() + enesdogan_exclude_brands_args()
);

if ( empty( $enesdogan_posts ) ) {
	return;
}

$enesdogan_blog_url = get_permalink( (int) get_option( 'page_for_posts' ) );
?>
<section class="story-preview">
	<div class="container">

		<div class="story-preview__head" <?php enesdogan_reveal( 'fade' ); ?>>
			<?php enesdogan_eyebrow( '' !== trim( $enesdogan_eyebrow ) ? $enesdogan_eyebrow : __( 'Dernières', 'enesdogan' ) ); ?>
			<h2 class="story-preview__title">
				<?php echo esc_html( '' !== trim( $enesdogan_title ) ? $enesdogan_title : __( 'Histoires d’amour et de vie', 'enesdogan' ) ); ?>
			</h2>
		</div>

		<ul class="story-list grid">
			<?php foreach ( $enesdogan_posts as $enesdogan_i => $enesdogan_post ) : ?>
				<?php
				$enesdogan_id    = $enesdogan_post->ID;
				$enesdogan_terms = get_the_category( $enesdogan_id );
				?>
				<li class="story-card" <?php enesdogan_reveal( 'scale-down', $enesdogan_i * 0.1 ); ?>>

					<?php if ( has_post_thumbnail( $enesdogan_id ) ) : ?>
						<div class="story-card__media">
							<?php
							echo enesdogan_image(
								(int) get_post_thumbnail_id( $enesdogan_id ),
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 30vw',
									'fallback_alt' => get_the_title( $enesdogan_id ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					<?php endif; ?>

					<h3 class="story-card__title">
						<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_id ) ); ?>">
							<?php echo esc_html( get_the_title( $enesdogan_id ) ); ?>
						</a>
					</h3>

					<?php if ( ! empty( $enesdogan_terms ) ) : ?>
						<p class="story-card__tags">
							<?php
							echo esc_html(
								implode(
									' · ',
									array_map(
										static fn( WP_Term $term ): string => $term->name,
										array_slice( $enesdogan_terms, 0, 3 )
									)
								)
							);
							?>
						</p>
					<?php endif; ?>

					<span class="story-card__arrow" aria-hidden="true">
						<svg width="28" height="12" viewBox="0 0 28 12" focusable="false">
							<path d="M1 6h26m0 0l-5.5-5M27 6l-5.5 5" fill="none" stroke="currentColor" stroke-width="1"/>
						</svg>
					</span>

				</li>
			<?php endforeach; ?>
		</ul>

		<?php if ( $enesdogan_blog_url ) : ?>
			<p class="story-preview__actions" <?php enesdogan_reveal( 'fade', 0.15 ); ?>>
				<a class="btn" href="<?php echo esc_url( $enesdogan_blog_url ); ?>">
					<?php esc_html_e( 'Tout mon travail photographique', 'enesdogan' ); ?>
				</a>
			</p>
		<?php endif; ?>

	</div>
</section>
