<?php
/**
 * Prestations on the homepage.
 *
 * Replaces the journal teaser that used to sit here. The brief was to show
 * prices on these cards, and a price on a journal card would be untrue — those
 * are articles, not something anyone books. So the section shows the
 * prestations themselves, which is also what a visitor scanning the homepage is
 * actually looking for.
 *
 * Reuses the .service-card / .service-list markup from the prestations index
 * rather than introducing a parallel card: one component, one set of styles.
 *
 * The journal keeps its homepage link through the band below.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_hub = function_exists( 'get_field' ) ? (int) get_field( 'services_hub_page', 'option' ) : 0;

if ( $enesdogan_hub && function_exists( 'pll_get_post' ) ) {
	$enesdogan_translated = pll_get_post( $enesdogan_hub );

	if ( $enesdogan_translated ) {
		$enesdogan_hub = (int) $enesdogan_translated;
	}
}

if ( ! $enesdogan_hub ) {
	return;
}

$enesdogan_services = get_posts(
	array(
		'post_type'      => 'page',
		'post_parent'    => $enesdogan_hub,
		/*
		 * No artificial cap: a prestation that exists but is missing from the
		 * homepage is worse than an uneven last row. The cap is only high enough
		 * to stop a runaway query.
		 */
		'posts_per_page' => 12,
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
		'post_status'    => 'publish',
	)
);

// Also show the Professionnels services, same set as the mixed row on the Prestations hub page.
$enesdogan_prestations_to_professionnels = array(
	79   => 80,   // fr
	1785 => 1930, // tr
	1808 => 1929, // en
	1831 => 1931, // es
);

if ( isset( $enesdogan_prestations_to_professionnels[ $enesdogan_hub ] ) ) {
	$enesdogan_pro_services = get_posts(
		array(
			'post_type'      => 'page',
			'post_parent'    => $enesdogan_prestations_to_professionnels[ $enesdogan_hub ],
			'posts_per_page' => -1,
			'orderby'        => 'menu_order title',
			'order'          => 'ASC',
			'post_status'    => 'publish',
			// Exclude "Marques en lumière" (case studies, not a bookable service) in every language.
			'post__not_in'   => array( 1659, 1944, 1945, 1950 ),
		)
	);

	$enesdogan_services = array_merge( $enesdogan_services, $enesdogan_pro_services );
}

if ( empty( $enesdogan_services ) ) {
	return;
}
?>

<section class="service-preview" aria-labelledby="service-preview-title">
	<div class="container">
		<p class="service-preview__kicker"><?php echo esc_html( _x( 'Prestations', 'kicker above the services heading', 'enesdogan' ) ); ?></p>

		<h2 class="service-preview__title" id="service-preview-title">
			<?php esc_html_e( 'Séances photo à Paris', 'enesdogan' ); ?>
		</h2>

		<ul class="service-list grid">
			<?php foreach ( $enesdogan_services as $enesdogan_i => $enesdogan_service ) : ?>
				<?php
				$enesdogan_service_id = (int) $enesdogan_service->ID;
				$enesdogan_cta        = enesdogan_service_cta( $enesdogan_service_id );
				$enesdogan_subtitle   = (string) get_field( 'page_subtitle', $enesdogan_service_id );
				$enesdogan_thumb      = (int) get_post_thumbnail_id( $enesdogan_service_id );

				// Fall back to the prestation's first hero slide.
				if ( ! $enesdogan_thumb ) {
					$enesdogan_slides = get_field( 'page_slides', $enesdogan_service_id );

					if ( is_array( $enesdogan_slides ) && ! empty( $enesdogan_slides ) ) {
						$enesdogan_first = reset( $enesdogan_slides );
						$enesdogan_thumb = (int) ( $enesdogan_first['page_slides_image'] ?? 0 );
					}
				}
				?>
				<li class="service-card" <?php enesdogan_reveal( 'scale-down', ( $enesdogan_i % 3 ) * 0.1 ); ?>>
					<?php if ( $enesdogan_thumb ) : ?>
						<div class="service-card__media">
							<?php
							echo enesdogan_image(
								$enesdogan_thumb,
								'enesdogan-card',
								array(
									'sizes'        => '(max-width: 40em) 100vw, (max-width: 62em) 50vw, 30vw',
									'fallback_alt' => get_the_title( $enesdogan_service_id ),
								)
							); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image() escapes.
							?>
						</div>
					<?php endif; ?>

					<div class="service-card__body">
						<h3 class="service-card__title">
							<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_service_id ) ); ?>">
								<?php echo esc_html( get_the_title( $enesdogan_service_id ) ); ?>
							</a>
						</h3>

						<?php if ( '' !== trim( $enesdogan_subtitle ) ) : ?>
							<p class="service-card__subtitle"><?php echo esc_html( $enesdogan_subtitle ); ?></p>
						<?php endif; ?>

						<p class="service-card__price"><?php echo esc_html( $enesdogan_cta['price'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>

		<?php
		/*
		 * One line under the cards pointing at the full pricing page. The cards
		 * already show a starting price; this is the way to the page that lists
		 * every session side by side. FR page 2685, translated per language.
		 */
		$enesdogan_pricing_lang = function_exists( 'enesdogan_current_language' ) ? enesdogan_current_language() : 'fr';
		$enesdogan_pricing_id   = function_exists( 'pll_get_post' ) ? (int) pll_get_post( 2685, $enesdogan_pricing_lang ) : 2685;
		$enesdogan_pricing_copy = array(
			'fr' => array( 'Tous les prix, séance par séance, sur une seule page.', 'Voir les tarifs' ),
			'en' => array( 'Every price, session by session, on one page.', 'See the pricing' ),
			'tr' => array( 'Tüm çekimlerin fiyatları tek sayfada.', 'Fiyatları gör' ),
			'es' => array( 'Todos los precios, sesión por sesión, en una sola página.', 'Ver las tarifas' ),
		);
		$enesdogan_pricing_text = $enesdogan_pricing_copy[ $enesdogan_pricing_lang ] ?? $enesdogan_pricing_copy['fr'];

		if ( $enesdogan_pricing_id && 'publish' === get_post_status( $enesdogan_pricing_id ) ) :
			?>
			<p class="service-preview__pricing">
				<span><?php echo esc_html( $enesdogan_pricing_text[0] ); ?></span>
				<a class="btn" href="<?php echo esc_url( (string) get_permalink( $enesdogan_pricing_id ) ); ?>" onclick="window.gtag&amp;&amp;window.gtag('event','pricing_link_click',{link_location:'home_services',language:'<?php echo esc_js( $enesdogan_pricing_lang ); ?>'});">
					<?php echo esc_html( $enesdogan_pricing_text[1] ); ?>
				</a>
			</p>
		<?php endif; ?>
	</div>
</section>
