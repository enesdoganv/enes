<?php
/**
 * Single journal article.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();

	$enesdogan_standfirst = function_exists( 'get_field' ) ? (string) get_field( 'article_standfirst' ) : '';
	$enesdogan_location   = function_exists( 'get_field' ) ? (string) get_field( 'article_location' ) : '';
	$enesdogan_gallery    = function_exists( 'get_field' ) ? get_field( 'article_gallery' ) : array();
	$enesdogan_terms      = get_the_category();
	?>

	<article <?php post_class(); ?> data-view-track="<?php echo esc_attr( (string) get_the_ID() ); ?>">

		<header class="article-header">
			<div class="container">
				<?php if ( ! empty( $enesdogan_terms ) ) : ?>
					<?php enesdogan_eyebrow( $enesdogan_terms[0]->name ); ?>
				<?php endif; ?>

				<h1 class="article-header__title"><?php the_title(); ?></h1>

				<?php if ( '' !== trim( $enesdogan_standfirst ) ) : ?>
					<p class="article-header__standfirst"><?php echo esc_html( $enesdogan_standfirst ); ?></p>
				<?php endif; ?>

				<?php $enesdogan_byline = enesdogan_author_byline(); ?>
				<p class="article-header__meta">
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<?php if ( '' !== trim( $enesdogan_location ) ) : ?>
						<span aria-hidden="true">·</span> <?php echo esc_html( $enesdogan_location ); ?>
					<?php endif; ?>
					<?php if ( '' !== $enesdogan_byline['url'] ) : ?>
						<span aria-hidden="true">·</span> <a class="link-underline" href="<?php echo esc_url( $enesdogan_byline['url'] ); ?>" rel="author"><?php echo esc_html( $enesdogan_byline['label'] ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="article-hero" <?php enesdogan_reveal( 'scale-down' ); ?>>
				<?php
				echo enesdogan_image(
					(int) get_post_thumbnail_id(),
					'enesdogan-hero',
					array(
						'sizes'         => '100vw',
						'fetchpriority' => 'high',
						'fallback_alt'  => get_the_title(),
					)
				); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>
		<?php endif; ?>

		<div class="container">
			<div class="article-body">
				<?php the_content(); ?>
			</div>
		</div>

		<?php if ( is_array( $enesdogan_gallery ) && ! empty( $enesdogan_gallery ) ) : ?>
			<div class="container">
				<ul class="article-gallery grid">
					<?php foreach ( $enesdogan_gallery as $enesdogan_i => $enesdogan_img ) : ?>
						<li <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 2 ) * 0.1 ); ?>>
							<?php
							echo enesdogan_image(
								(int) $enesdogan_img,
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 40em) 100vw, 50vw',
									'fallback_alt' => get_the_title(),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>

		<?php
		$enesdogan_prev = get_previous_post();
		$enesdogan_next = get_next_post();

		if ( $enesdogan_prev || $enesdogan_next ) :
			?>
			<nav class="container article-nav" aria-label="<?php esc_attr_e( 'Articles', 'enesdogan' ); ?>">
				<ul class="article-nav__list">
					<?php if ( $enesdogan_prev ) : ?>
						<li>
							<a class="link-underline" href="<?php echo esc_url( (string) get_permalink( $enesdogan_prev ) ); ?>">
								<?php esc_html_e( 'Article précédent', 'enesdogan' ); ?>
							</a>
						</li>
					<?php endif; ?>
					<?php if ( $enesdogan_next ) : ?>
						<li>
							<a class="link-underline" href="<?php echo esc_url( (string) get_permalink( $enesdogan_next ) ); ?>">
								<?php esc_html_e( 'Article suivant', 'enesdogan' ); ?>
							</a>
						</li>
					<?php endif; ?>
				</ul>
			</nav>
		<?php endif; ?>

	</article>

	<?php
endwhile;

get_footer();
