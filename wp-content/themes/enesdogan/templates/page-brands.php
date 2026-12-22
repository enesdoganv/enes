<?php
/**
 * Template Name: Marques en lumière
 *
 * Mirrors the reference /brand-in-focus-overview/ block rhythm:
 *   title 102 → intro 230 → two-column feed 1241 → button 100 → strip 395.
 *
 * The brand profiles are ordinary journal posts filed under one category, so
 * there is no parallel content structure for them — the directive's rule.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_intro    = (string) get_field( 'page_intro' );
	$enesdogan_category = (string) get_field( 'brands_category' );

	$enesdogan_query = array(
		'post_type'      => 'post',
		'posts_per_page' => 8,
		'post_status'    => 'publish',
	) + enesdogan_lang_query_args();

	if ( '' !== trim( $enesdogan_category ) ) {
		$enesdogan_query['category_name'] = sanitize_title( $enesdogan_category );
	}

	$enesdogan_posts = get_posts( $enesdogan_query );
	?>

	<article <?php post_class(); ?>>

		<section class="container feed-intro" <?php enesdogan_reveal( 'fade' ); ?>>
			<h1 class="feed-intro__title"><?php the_title(); ?></h1>

			<?php if ( '' !== trim( $enesdogan_intro ) ) : ?>
				<div class="feed-intro__body"><?php echo wp_kses_post( $enesdogan_intro ); ?></div>
			<?php endif; ?>
		</section>

		<?php if ( ! empty( $enesdogan_posts ) ) : ?>
			<section class="container">
				<ul class="feed-list grid">
					<?php foreach ( $enesdogan_posts as $enesdogan_i => $enesdogan_post ) : ?>
						<?php
						$enesdogan_pid  = (int) $enesdogan_post->ID;
						$enesdogan_lead = (string) get_field( 'article_standfirst', $enesdogan_pid );
						?>
						<li class="feed-card" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 2 ) * 0.1 ); ?>>
							<?php if ( has_post_thumbnail( $enesdogan_pid ) ) : ?>
								<div class="feed-card__media">
									<?php
									echo enesdogan_image(
										(int) get_post_thumbnail_id( $enesdogan_pid ),
										'enesdogan-wide',
										array(
											'sizes'        => '(max-width: 62em) 100vw, 45vw',
											'fallback_alt' => get_the_title( $enesdogan_pid ),
										)
									); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									?>
								</div>
							<?php endif; ?>

							<h2 class="feed-card__title">
								<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_pid ) ); ?>">
									<?php echo esc_html( get_the_title( $enesdogan_pid ) ); ?>
								</a>
							</h2>

							<?php if ( '' !== trim( $enesdogan_lead ) ) : ?>
								<p class="feed-card__excerpt"><?php echo esc_html( $enesdogan_lead ); ?></p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endif; ?>

		<div class="container band__actions">
			<a class="btn" href="<?php echo esc_url( enesdogan_audience_url( enesdogan_page_url_by_template( 'templates/page-contact.php' ) ) ); ?>">
				<?php esc_html_e( 'Travaillons ensemble', 'enesdogan' ); ?>
			</a>
		</div>

		<?php if ( get_the_content() ) : ?>
			<section class="container">
				<div class="article-body"><?php the_content(); ?></div>
			</section>
		<?php endif; ?>

		<?php
		get_template_part(
			'template-parts/sections/closing-strip',
			null,
			array(
				'title_field'  => 'hub_closing_title',
				'images_field' => 'hub_closing_images',
			)
		);
		?>

	</article>

	<?php
endwhile;

get_footer();
