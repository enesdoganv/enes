<?php
/**
 * Service picker for the general Contact page.
 *
 * Lets a visitor who arrived without a specific service in mind (header
 * "Réserver" link, footer CTA band) pick one. Picking a fixed-price service
 * sends them straight to that service's own booking product page — real
 * calendar, real price. An earlier version loaded that page inside an
 * iframe so the visitor never left this one, but the iframe meant loading
 * an entire second page (header, footer, WooCommerce Bookings' own scripts)
 * on top of the one already loaded, which made the wait after clicking bad
 * enough that visitors were bouncing. A normal navigation is one page load,
 * not two, and is simply faster. Picking a quote-based service (Mariage,
 * Elopement), or nothing at all, leaves the plain form below as the way to
 * get in touch.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'enesdogan_service_picker_hint' ) ) {
	/**
	 * Explains that clicking a fixed-price service below opens its booking
	 * page directly. Added outside the .po/.mo translation set.
	 */
	function enesdogan_service_picker_hint(): string {
		$labels = array(
			'fr' => 'Cliquez sur une prestation pour accéder directement à sa page de réservation.',
			'en' => 'Click a session below to go straight to its booking page.',
			'tr' => 'Doğrudan rezervasyon sayfasına gitmek için bir hizmete tıklayın.',
			'es' => 'Haz clic en una sesión para ir directamente a su página de reserva.',
		);

		$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

		return $labels[ $lang ] ?? $labels['fr'];
	}
}

$enesdogan_services = new WP_Query(
	array(
		'post_type'      => 'page',
		'posts_per_page' => -1,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
		'post_status'    => 'publish',
		'lang'           => function_exists( 'pll_current_language' ) ? pll_current_language() : '',
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'   => '_wp_page_template',
				'value' => 'templates/page-service.php',
			),
		),
	)
);

if ( ! $enesdogan_services->have_posts() ) {
	return;
}
?>
<div class="service-picker">
	<p class="service-picker__label"><?php esc_html_e( 'Quelle séance vous intéresse ?', 'enesdogan' ); ?></p>
	<p class="service-picker__hint"><?php echo esc_html( enesdogan_service_picker_hint() ); ?></p>

	<div class="service-picker__options" role="group">
		<?php
		foreach ( $enesdogan_services->posts as $enesdogan_service ) :
			$enesdogan_id       = (int) $enesdogan_service->ID;
			$enesdogan_cta      = enesdogan_service_cta( $enesdogan_id );
			$enesdogan_packages = array();

			if ( ! $enesdogan_cta['is_quote'] && function_exists( 'enesdogan_get_packages_for_product' ) ) {
				$enesdogan_product_id = url_to_postid( $enesdogan_cta['url'] );
				if ( $enesdogan_product_id ) {
					$enesdogan_packages = array_map(
						function ( array $package ): array {
							return array(
								'index' => $package['index'],
								'name'  => $package['name'],
								'label' => $package['label'],
							);
						},
						enesdogan_get_packages_for_product( $enesdogan_product_id )
					);
				}
			}
			?>
			<button
				type="button"
				class="service-picker__option"
				data-service-picker-option
				data-quote="<?php echo esc_attr( $enesdogan_cta['is_quote'] ? '1' : '' ); ?>"
				data-url="<?php echo esc_url( $enesdogan_cta['url'] ); ?>"
				<?php if ( ! empty( $enesdogan_packages ) ) : ?>
				data-packages="<?php echo esc_attr( (string) wp_json_encode( $enesdogan_packages ) ); ?>"
				<?php endif; ?>
			>
				<?php echo esc_html( get_the_title( $enesdogan_id ) ); ?>
			</button>
		<?php endforeach; ?>
	</div>
</div>
<?php
wp_reset_postdata();
