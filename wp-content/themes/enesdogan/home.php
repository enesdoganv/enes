<?php
/**
 * Journal archive — the posts page.
 *
 * Mirrors the reference /love-life-stories/ block rhythm:
 *   title 102 → intro 266 → two-column feed → CTA banner 544 (flushed)
 *   → kind words → closing strip 395.
 *
 * The feed card is the same one the brand page uses: a 515×343 landscape photo
 * with a centred title and centred category tags below it.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

$enesdogan_page_id = (int) get_option( 'page_for_posts' );
$enesdogan_intro   = $enesdogan_page_id && function_exists( 'get_field' )
	? (string) get_field( 'page_intro', $enesdogan_page_id )
	: '';

/*
 * Search needs every article, not just the current page of the paginated
 * feed below — a separate, uncapped-ish query for the client-side index.
 */
$enesdogan_search_index = array();

foreach (
	get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'posts_per_page'   => 200,
			'orderby'          => 'date',
			'order'            => 'DESC',
			'suppress_filters' => false,
		)
	) as $enesdogan_search_post
) {
	$enesdogan_search_index[] = array(
		'title'   => get_the_title( $enesdogan_search_post ),
		'url'     => get_permalink( $enesdogan_search_post ),
		'excerpt' => (string) get_field( 'article_standfirst', $enesdogan_search_post->ID ),
	);
}
?>

<section class="container feed-intro" <?php enesdogan_reveal( 'fade' ); ?>>
	<h1 class="feed-intro__title">
		<?php echo esc_html( $enesdogan_page_id ? get_the_title( $enesdogan_page_id ) : __( 'Journal', 'enesdogan' ) ); ?>
	</h1>

	<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
		<div class="feed-intro__body"><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
	<?php endif; ?>
</section>

<script type="application/json" id="journal-search-data"><?php echo wp_json_encode( $enesdogan_search_index ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>

<div class="container">
	<div class="page-with-sidebar">
		<?php get_template_part( 'template-parts/journal/most-read' ); ?>

		<div class="page-with-sidebar__main">
			<div class="live-search" data-journal-search>
				<label class="screen-reader-text" for="journal-search-input">
					<?php esc_html_e( 'Rechercher un article', 'enesdogan' ); ?>
				</label>
				<input
					type="search"
					id="journal-search-input"
					class="live-search__input"
					autocomplete="off"
					placeholder="<?php esc_attr_e( 'Rechercher un article…', 'enesdogan' ); ?>"
					data-no-results="<?php esc_attr_e( 'Aucun article ne correspond à votre recherche.', 'enesdogan' ); ?>"
				>
				<ul class="live-search__results" hidden></ul>
			</div>

			<?php if ( have_posts() ) : ?>
	<ul class="feed-list grid">
			<?php
			$enesdogan_i = 0;

			while ( have_posts() ) :
				the_post();

				$enesdogan_lead  = (string) get_field( 'article_standfirst' );
				$enesdogan_terms = get_the_category();

				/*
				 * Two card shapes, picked from the photo itself: landscape (and
				 * square) photos keep the wide frame, portrait photos get a
				 * 3:4 frame so the whole figure shows instead of a centre slice.
				 */
				$enesdogan_thumb    = has_post_thumbnail() ? (int) get_post_thumbnail_id() : 0;
				$enesdogan_dims     = $enesdogan_thumb ? wp_get_attachment_metadata( $enesdogan_thumb ) : array();
				$enesdogan_dim_w    = (int) ( $enesdogan_dims['width'] ?? 0 );
				$enesdogan_dim_h    = (int) ( $enesdogan_dims['height'] ?? 0 );
				$enesdogan_portrait = $enesdogan_dim_w > 0 && $enesdogan_dim_h >= $enesdogan_dim_w * 1.08;
				?>
				<li class="feed-card<?php echo $enesdogan_portrait ? ' feed-card--portrait' : ''; ?>" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 2 ) * 0.1 ); ?>>
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="feed-card__media">
							<?php
							echo enesdogan_image(
								(int) get_post_thumbnail_id(),
								$enesdogan_portrait ? 'enesdogan-card' : 'enesdogan-wide',
								array(
									'sizes'        => $enesdogan_portrait ? '(max-width: 62em) 26rem, 31vw' : '(max-width: 62em) 100vw, 45vw',
									'fallback_alt' => get_the_title(),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>
					<?php endif; ?>

					<h2 class="feed-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<?php if ( ! empty( $enesdogan_terms ) ) : ?>
						<p class="feed-card__tags">
							<?php
							echo esc_html(
								implode(
									' · ',
									array_map(
										static fn( WP_Term $t ): string => $t->name,
										array_slice( $enesdogan_terms, 0, 3 )
									)
								)
							);
							?>
						</p>
					<?php endif; ?>

					<?php if ( '' !== trim( $enesdogan_lead ) ) : ?>
						<p class="feed-card__excerpt"><?php echo esc_html( $enesdogan_lead ); ?></p>
					<?php endif; ?>
				</li>
				<?php
				++$enesdogan_i;
			endwhile;
			?>
		</ul>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( 'Précédent', 'enesdogan' ),
					'next_text' => __( 'Suivant', 'enesdogan' ),
				)
			);
			?>
			<?php else : ?>
			<div class="article-body">
				<p><?php esc_html_e( 'Aucun article pour le moment.', 'enesdogan' ); ?></p>
			</div>
			<?php endif; ?>
		</div>
	</div>
</div>

<?php
// The loop is finished; restore the main query before rendering page-level parts.
wp_reset_postdata();

get_template_part( 'template-parts/journal/cta' );
get_template_part( 'template-parts/about/kudos' );

get_template_part(
	'template-parts/sections/closing-strip',
	null,
	array(
		'title_field'  => 'journal_closing_title',
		'images_field' => 'journal_closing_images',
		'post_id'      => $enesdogan_page_id,
	)
);

get_footer();
