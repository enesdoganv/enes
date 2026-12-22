<?php
/**
 * Template Name: Avis clients
 *
 * banner → intro (the page's own content, written per language) → rating band
 * → opening quote → reviews with a photo from that session → text-only review
 * → short quotes → selection notice
 *
 * The reviews and their placement live in inc/reviews.php.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

$enesdogan_reviews = enesdogan_reviews();

/**
 * One review at full length: pull quote, the whole text, byline.
 *
 * @param array<string,mixed> $review Review row.
 */
$enesdogan_full_review = static function ( array $review ): void {
	$paragraphs = preg_split( "/\n\s*\n/", $review['text'] ) ?: array( $review['text'] );
	$first      = array_shift( $paragraphs );
	?>
	<blockquote class="reviews-full" lang="<?php echo esc_attr( $review['lang'] ); ?>">
		<p class="reviews-full__kicker" lang="<?php echo esc_attr( enesdogan_current_language() ); ?>"><?php echo esc_html( enesdogan_reviews_copy( $review['service'] ) ); ?></p>
		<p class="reviews-full__pull">“<?php echo esc_html( $review['excerpt'] ); ?>”</p>
		<div class="reviews-full__text">
			<p><?php echo esc_html( $first ); ?></p>
			<?php if ( ! empty( $paragraphs ) ) : ?>
				<details>
					<summary lang="<?php echo esc_attr( enesdogan_current_language() ); ?>"><?php echo esc_html( enesdogan_reviews_copy( 'more' ) ); ?></summary>
					<?php foreach ( $paragraphs as $paragraph ) : ?>
						<p><?php echo esc_html( $paragraph ); ?></p>
					<?php endforeach; ?>
				</details>
			<?php endif; ?>
		</div>
	</blockquote>
	<div lang="<?php echo esc_attr( enesdogan_current_language() ); ?>">
		<?php enesdogan_reviews_byline( $review ); ?>
	</div>
	<?php
};

while ( have_posts() ) :
	the_post();
	?>

	<article <?php post_class(); ?>>

		<?php get_template_part( 'template-parts/service/banner', null, array( 'show_cta' => false ) ); ?>

		<section class="container">
			<div class="page-intro" <?php enesdogan_reveal( 'fade' ); ?>>
				<h1 class="page-intro__title"><?php the_title(); ?></h1>
				<div class="page-intro__body"><?php the_content(); ?></div>
			</div>
		</section>

		<div class="reviews-score">
			<div class="container reviews-score__inner">
				<p><b><?php echo esc_html( ENESDOGAN_REVIEWS_RATING ); ?></b><span><?php echo esc_html( enesdogan_reviews_copy( 'rating' ) ); ?></span></p>
				<p><b><?php echo esc_html( (string) ENESDOGAN_REVIEWS_TOTAL ); ?></b><span><?php echo esc_html( enesdogan_reviews_copy( 'count' ) ); ?></span></p>
				<p><b>3</b><span><?php echo esc_html( enesdogan_reviews_copy( 'languages' ) ); ?></span></p>
				<p><a href="<?php echo esc_url( ENESDOGAN_REVIEWS_GOOGLE_URL ); ?>" target="_blank" rel="noopener"><?php echo esc_html( enesdogan_reviews_copy( 'google_all' ) ); ?> ↗</a></p>
			</div>
		</div>

		<section class="reviews-opening">
			<div class="container reviews-opening__inner" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php $enesdogan_full_review( $enesdogan_reviews['ali'] ); ?>
			</div>
		</section>

		<?php foreach ( array( 'jonathan', 'tania' ) as $enesdogan_i => $enesdogan_key ) : ?>
			<?php $enesdogan_review = $enesdogan_reviews[ $enesdogan_key ]; ?>
			<section class="reviews-feature<?php echo 1 === $enesdogan_i % 2 ? ' reviews-feature--flip' : ''; ?>">
				<div class="container reviews-feature__inner">
					<figure class="reviews-feature__media" <?php enesdogan_reveal( 'scale-down' ); ?>>
						<?php
						echo enesdogan_image(
							(int) $enesdogan_review['photo'],
							'enesdogan-card',
							array(
								'sizes'        => '(max-width: 56em) 100vw, 42vw',
								'fallback_alt' => $enesdogan_review['name'],
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						?>
						<figcaption><?php echo esc_html( enesdogan_reviews_copy( 'photo_own' ) ); ?></figcaption>
					</figure>
					<div class="reviews-feature__body" <?php enesdogan_reveal( 'fade', 0.08 ); ?>>
						<?php $enesdogan_full_review( $enesdogan_review ); ?>
					</div>
				</div>
			</section>
		<?php endforeach; ?>

		<section class="reviews-opening reviews-opening--tail">
			<div class="container reviews-opening__inner" <?php enesdogan_reveal( 'fade' ); ?>>
				<?php $enesdogan_full_review( $enesdogan_reviews['sinan'] ); ?>
			</div>
		</section>

		<?php enesdogan_reviews_quotes( array( 'berk', 'goknur', 'nguyen' ), enesdogan_reviews_copy( 'others' ), 'others', false ); ?>

		<section class="container">
			<div class="reviews-note">
				<p>
					<?php
					echo esc_html(
						sprintf(
							enesdogan_reviews_copy( 'note' ),
							count( $enesdogan_reviews ),
							ENESDOGAN_REVIEWS_TOTAL,
							ENESDOGAN_REVIEWS_RATING,
							enesdogan_reviews_copy( 'date' )
						)
					);
					?>
				</p>
				<p class="reviews-note__actions">
					<a class="btn btn--ghost" href="<?php echo esc_url( ENESDOGAN_REVIEWS_WRITE_URL ); ?>" target="_blank" rel="noopener"><?php echo esc_html( enesdogan_reviews_copy( 'leave' ) ); ?></a>
				</p>
			</div>
		</section>

	</article>

	<?php
endwhile;

get_footer();
