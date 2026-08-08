<?php
/**
 * Site footer.
 *
 * The reference's footer is a single minimal row — copyright left, icons right.
 * This one is deliberately fuller, per client direction: a booking band opens
 * it, then link columns, then the reference's original row as the bottom bar.
 * It is the last thing a visitor sees, so it has to ask for the booking.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$enesdogan_has_acf = function_exists( 'get_field' );

$enesdogan_copyright = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'footer_copyright', 'option' ) ) : '';
$enesdogan_tagline   = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'footer_tagline', 'option' ) ) : '';
$enesdogan_socials   = $enesdogan_has_acf ? get_field( 'social_links', 'option' ) : array();

$enesdogan_email = $enesdogan_has_acf ? (string) get_field( 'contact_email', 'option' ) : '';
$enesdogan_phone = $enesdogan_has_acf ? (string) get_field( 'contact_phone', 'option' ) : '';
$enesdogan_city  = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'contact_city', 'option' ) ) : '';

// --- Booking band ---------------------------------------------------------

$enesdogan_cta_title = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'footer_cta_title', 'option' ) ) : '';
$enesdogan_cta_text  = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'footer_cta_text', 'option' ) ) : '';
$enesdogan_cta_label = $enesdogan_has_acf ? (string) enesdogan_pll( (string) get_field( 'footer_cta_label', 'option' ) ) : '';
$enesdogan_cta_page  = $enesdogan_has_acf ? (int) get_field( 'footer_cta_page', 'option' ) : 0;

if ( '' === trim( $enesdogan_cta_title ) ) {
	$enesdogan_cta_title = __( 'Réservons votre séance à Paris', 'enesdogan' );
}

if ( '' === trim( $enesdogan_cta_text ) ) {
	$enesdogan_cta_text = __( 'Dites-moi ce que vous avez en tête — je réponds sous 24 heures, avec les disponibilités et un devis clair.', 'enesdogan' );
}

if ( '' === trim( $enesdogan_cta_label ) ) {
	$enesdogan_cta_label = __( 'Réserver une séance', 'enesdogan' );
}

/*
 * footer_cta_page is a single ACF option field, one page ID shared by every
 * language — an editor picking "Contact" while looking at the French admin
 * necessarily saves the French page's ID, and every other language's footer
 * silently linked to that same French page. Route it through the same
 * Polylang-translation lookup used for the announcement bar's CTA.
 */
$enesdogan_cta_url = $enesdogan_cta_page ? enesdogan_localize_internal_url( (string) get_permalink( $enesdogan_cta_page ) ) : '';

if ( '' === $enesdogan_cta_url ) {
	/*
	 * get_page_by_path( 'contact' ) is not Polylang-aware: every language's
	 * contact page shares the same 'contact' slug (Turkish and Spanish are
	 * the only ones that differ), so it always resolved to whichever post
	 * has the lowest ID — the French page — regardless of which language
	 * this footer is rendering for. enesdogan_page_url_by_template() looks
	 * up the page by template and Polylang's current language instead.
	 */
	$enesdogan_cta_url = enesdogan_page_url_by_template( 'templates/page-contact.php' );
}

if ( '' === trim( $enesdogan_copyright ) ) {
	$enesdogan_copyright = sprintf(
		/* translators: 1: year, 2: site name. */
		__( 'Tout le contenu © %1$s %2$s', 'enesdogan' ),
		gmdate( 'Y' ),
		get_bloginfo( 'name' )
	);
}

/*
 * The prestations column lists the real service pages rather than a hand-kept
 * menu, so adding a prestation surfaces it in the footer on its own. The hub is
 * held as a page reference in the settings, not looked up by slug: slugs change,
 * and a slug lookup would return the French page on every translated site.
 */
$enesdogan_services_hub = $enesdogan_has_acf ? (int) get_field( 'services_hub_page', 'option' ) : 0;

if ( $enesdogan_services_hub && function_exists( 'pll_get_post' ) ) {
	$enesdogan_translated = pll_get_post( $enesdogan_services_hub );

	if ( $enesdogan_translated ) {
		$enesdogan_services_hub = (int) $enesdogan_translated;
	}
}

$enesdogan_service_pages = $enesdogan_services_hub
	? get_pages(
		array(
			'parent'      => $enesdogan_services_hub,
			'sort_column' => 'menu_order,post_title',
			'number'      => 8,
		)
	)
	: array();
?>
	</main><!-- #main -->

	<footer class="site-footer" role="contentinfo">

		<section class="footer-cta" aria-labelledby="footer-cta-title">
			<div class="container footer-cta__inner">
				<div class="footer-cta__text">
					<h2 class="footer-cta__title" id="footer-cta-title"><?php echo esc_html( $enesdogan_cta_title ); ?></h2>
					<p class="footer-cta__lede"><?php echo esc_html( $enesdogan_cta_text ); ?></p>
				</div>
				<a class="btn btn--ghost footer-cta__button" href="<?php echo esc_url( $enesdogan_cta_url ); ?>">
					<?php echo esc_html( $enesdogan_cta_label ); ?>
				</a>
			</div>
		</section>

		<div class="container footer-grid">

			<div class="footer-grid__brand">
				<p class="footer-grid__name"><?php bloginfo( 'name' ); ?></p>
				<?php if ( '' !== trim( $enesdogan_tagline ) ) : ?>
					<p class="footer-grid__tagline"><?php echo esc_html( $enesdogan_tagline ); ?></p>
				<?php endif; ?>
			</div>

			<?php if ( ! empty( $enesdogan_service_pages ) ) : ?>
				<nav class="footer-grid__col" aria-labelledby="footer-services-title">
					<h2 class="footer-grid__heading" id="footer-services-title"><?php esc_html_e( 'Prestations', 'enesdogan' ); ?></h2>
					<ul class="footer-grid__list">
						<?php foreach ( $enesdogan_service_pages as $enesdogan_service_page ) : ?>
							<li>
								<a href="<?php echo esc_url( (string) get_permalink( $enesdogan_service_page ) ); ?>">
									<?php echo esc_html( get_the_title( $enesdogan_service_page ) ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>

			<?php if ( has_nav_menu( 'footer' ) ) : ?>
				<nav class="footer-grid__col" aria-labelledby="footer-explore-title">
					<h2 class="footer-grid__heading" id="footer-explore-title"><?php esc_html_e( 'Explorer', 'enesdogan' ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'container'      => '',
							'menu_class'     => 'footer-grid__list',
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<div class="footer-grid__col">
				<h2 class="footer-grid__heading"><?php esc_html_e( 'Contact', 'enesdogan' ); ?></h2>
				<ul class="footer-grid__list">
					<?php if ( '' !== trim( $enesdogan_email ) ) : ?>
						<li><a href="mailto:<?php echo esc_attr( antispambot( $enesdogan_email ) ); ?>"><?php echo esc_html( antispambot( $enesdogan_email ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== trim( $enesdogan_phone ) ) : ?>
						<li><a href="tel:<?php echo esc_attr( (string) preg_replace( '/[^0-9+]/', '', $enesdogan_phone ) ); ?>"><?php echo esc_html( $enesdogan_phone ); ?></a></li>
					<?php endif; ?>
					<?php if ( '' !== trim( $enesdogan_city ) ) : ?>
						<li class="footer-grid__plain"><?php echo esc_html( $enesdogan_city ); ?></li>
					<?php endif; ?>
				</ul>

				<?php if ( is_array( $enesdogan_socials ) && ! empty( $enesdogan_socials ) ) : ?>
					<ul class="footer-grid__social">
						<?php foreach ( $enesdogan_socials as $enesdogan_social ) : ?>
							<?php
							$enesdogan_social_url   = (string) ( $enesdogan_social['social_url'] ?? '' );
							$enesdogan_social_label = (string) ( $enesdogan_social['social_label'] ?? '' );

							if ( '' === $enesdogan_social_url || '' === $enesdogan_social_label ) {
								continue;
							}
							?>
							<li>
								<a href="<?php echo esc_url( $enesdogan_social_url ); ?>" rel="noopener me" target="_blank">
									<span class="screen-reader-text"><?php echo esc_html( $enesdogan_social_label ); ?></span>
									<?php enesdogan_social_icon( $enesdogan_social_label ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

		</div>

		<div class="container site-footer__inner">

			<p class="site-footer__copyright"><?php echo esc_html( $enesdogan_copyright ); ?></p>

			<?php if ( has_nav_menu( 'legal' ) ) : ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location'  => 'legal',
						'container'       => 'nav',
						'container_class' => 'site-footer__legal',
						'menu_class'      => 'site-footer__legal-list',
						'depth'           => 1,
					)
				);
				?>
			<?php endif; ?>

			<div class="site-footer__actions">
				<button class="site-footer__top" type="button" data-scroll-top>
					<span class="screen-reader-text"><?php esc_html_e( 'Revenir en haut', 'enesdogan' ); ?></span>
					<svg viewBox="0 0 12 20" aria-hidden="true" focusable="false">
						<path d="M6 20V1m0 0L1 6M6 1l5 5" fill="none" stroke="currentColor" stroke-width="1"/>
					</svg>
				</button>
			</div>

		</div>
	</footer>

</div><!-- .site-shell -->

<?php wp_footer(); ?>
</body>
</html>
