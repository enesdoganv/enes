<?php
/**
 * Client delivery page — /livraison/{token}/.
 *
 * Deliberately not built on get_header()/get_footer(): this is a private
 * hand-off page, not a page in the site's navigation, so it skips the main
 * nav entirely and only offers a single "back to the homepage" link. The
 * theme's regular stylesheet and scripts still load via wp_head()/
 * wp_footer(), since enesdogan_enqueue_assets() runs on every front-end
 * request regardless of template.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

if ( ! have_posts() ) {
	wp_safe_redirect( home_url( '/' ) );
	exit;
}

the_post();

$enesdogan_post_id = get_the_ID();
$enesdogan_token   = (string) get_post_meta( $enesdogan_post_id, 'delivery_token', true );
$enesdogan_expires = (int) get_post_meta( $enesdogan_post_id, 'delivery_expires_at', true );
$enesdogan_coupon  = (string) get_post_meta( $enesdogan_post_id, 'delivery_coupon_code', true );
$enesdogan_files   = enesdogan_delivery_files( $enesdogan_post_id );
$enesdogan_expired = $enesdogan_expires > 0 && time() > $enesdogan_expires;

$enesdogan_instagram    = '';
$enesdogan_google_review = '';
if ( function_exists( 'get_field' ) ) {
	foreach ( (array) get_field( 'social_links', 'option' ) as $enesdogan_social ) {
		if ( 'Instagram' === ( $enesdogan_social['social_label'] ?? '' ) ) {
			$enesdogan_instagram = (string) ( $enesdogan_social['social_url'] ?? '' );
			break;
		}
	}
	$enesdogan_google_review = (string) get_field( 'google_review_url', 'option' );
}

$enesdogan_copyright = function_exists( 'get_field' ) && function_exists( 'enesdogan_pll' )
	? (string) enesdogan_pll( (string) get_field( 'footer_copyright', 'option' ) )
	: '';

if ( '' === trim( $enesdogan_copyright ) ) {
	$enesdogan_copyright = sprintf(
		/* translators: 1: year, 2: site name. */
		__( 'Tout le contenu © %1$s %2$s', 'enesdogan' ),
		gmdate( 'Y' ),
		get_bloginfo( 'name' )
	);
}

$enesdogan_wordmark_name   = function_exists( 'get_field' ) ? (string) get_field( 'wordmark_name', 'option' ) : '';
$enesdogan_wordmark_suffix = function_exists( 'get_field' ) ? (string) get_field( 'wordmark_suffix', 'option' ) : '';

if ( '' === trim( $enesdogan_wordmark_name ) ) {
	$enesdogan_wordmark_name = get_bloginfo( 'name' );
}

if ( '' === trim( $enesdogan_wordmark_suffix ) ) {
	$enesdogan_wordmark_suffix = 'Photography';
}

/*
 * Versioned by file modification time rather than the static theme version:
 * this script is iterated on far more often than the rest of the theme, and
 * a stale browser-cached copy silently keeps old click-handler logic —
 * confusing to debug since the deployed source is correct and only a given
 * visitor's cache is stale.
 */
$enesdogan_delivery_js_path = ENESDOGAN_DIR . '/assets/js/modules/delivery-download.js';
$enesdogan_delivery_js_ver  = file_exists( $enesdogan_delivery_js_path ) ? (string) filemtime( $enesdogan_delivery_js_path ) : ENESDOGAN_VERSION;

wp_enqueue_script(
	'enesdogan-delivery',
	ENESDOGAN_URI . '/assets/js/modules/delivery-download.js',
	array(),
	$enesdogan_delivery_js_ver,
	true
);

/*
 * This page skips get_header()/get_footer(), so the theme's site-wide
 * main.js (nav toggle, header scroll listener, etc.) runs against a DOM that
 * doesn't have any of the elements it expects and throws. LiteSpeed combines
 * every enqueued script into one file for delivery; an uncaught error in
 * main.js's code would otherwise stop this script from running at all
 * since they'd share one <script> block. data-no-optimize keeps this one
 * out of that bundle so it always executes on its own.
 */
add_filter(
	'script_loader_tag',
	static function ( string $tag, string $handle ): string {
		if ( 'enesdogan-delivery' === $handle ) {
			return str_replace( ' src=', ' data-no-optimize="1" src=', $tag );
		}
		return $tag;
	},
	10,
	2
);
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( get_the_title() . ' — ' . get_bloginfo( 'name' ) ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'delivery-page' ); ?>>

<main class="delivery">
	<div class="container delivery__inner">

		<a class="wordmark delivery__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<span class="wordmark__name"><?php echo esc_html( $enesdogan_wordmark_name ); ?></span>
			<span class="wordmark__suffix"><?php echo esc_html( $enesdogan_wordmark_suffix ); ?></span>
		</a>

		<a class="delivery__home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php esc_html_e( '← Retour vers la page d’accueil', 'enesdogan' ); ?>
		</a>

		<h1 class="delivery__title"><?php the_title(); ?></h1>

		<?php if ( $enesdogan_expired ) : ?>

			<p class="delivery__expired">
				<?php esc_html_e( 'Ce lien a expiré. Écrivez-moi et je vous renverrai vos photos.', 'enesdogan' ); ?>
			</p>
			<p>
				<a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php esc_html_e( 'Me contacter', 'enesdogan' ); ?>
				</a>
			</p>

		<?php else : ?>

			<p class="delivery__expiry">
				<?php
				echo esc_html(
					sprintf(
						/* translators: %s: expiry date. */
						__( 'Ce lien est valable jusqu’au %s. Téléchargez vos photos avant cette date.', 'enesdogan' ),
						wp_date( 'd/m/Y', $enesdogan_expires )
					)
				);
				?>
			</p>

			<?php if ( '' !== $enesdogan_coupon ) : ?>
				<div class="delivery__panel">
					<p class="delivery__panel-label"><?php esc_html_e( 'Partagez ce code : -10 % sur n’importe quelle séance du site. Si quelqu’un l’utilise, je vous reverse 5 % de la remise par virement, pour vous remercier.', 'enesdogan' ); ?></p>
					<div class="delivery__coupon-row">
						<span class="delivery__coupon"><?php echo esc_html( $enesdogan_coupon ); ?></span>
						<button type="button" class="delivery__coupon-copy" data-delivery-copy="<?php echo esc_attr( $enesdogan_coupon ); ?>" aria-label="<?php esc_attr_e( 'Copier le code', 'enesdogan' ); ?>">
							<svg viewBox="0 0 20 20" aria-hidden="true" focusable="false"><path fill="none" stroke="currentColor" stroke-width="1.4" d="M7 7V4.5A1.5 1.5 0 0 1 8.5 3h7A1.5 1.5 0 0 1 17 4.5v7a1.5 1.5 0 0 1-1.5 1.5H13M4.5 7h7A1.5 1.5 0 0 1 13 8.5v7A1.5 1.5 0 0 1 11.5 17h-7A1.5 1.5 0 0 1 3 15.5v-7A1.5 1.5 0 0 1 4.5 7Z"/></svg>
							<span class="delivery__coupon-copy-label"><?php esc_html_e( 'Copier', 'enesdogan' ); ?></span>
						</button>
					</div>
				</div>
			<?php endif; ?>

			<?php if ( empty( $enesdogan_files ) ) : ?>

				<p><?php esc_html_e( 'Vos photos arrivent bientôt.', 'enesdogan' ); ?></p>

			<?php else : ?>

				<div class="delivery__actions">
					<button type="button" class="btn btn--outline" data-delivery-select-all>
						<?php esc_html_e( 'Tout sélectionner', 'enesdogan' ); ?>
					</button>
				</div>

				<p class="delivery__download-note"><?php esc_html_e( 'Téléchargez les photos une par une pour recevoir directement chaque image originale, ou sélectionnez l’ensemble des photos pour les télécharger en un seul fichier ZIP.', 'enesdogan' ); ?></p>

				<ul class="delivery__grid grid">
					<?php foreach ( $enesdogan_files as $enesdogan_entry ) : ?>
						<?php
						$enesdogan_file      = (string) ( $enesdogan_entry['file'] ?? '' );
						$enesdogan_preview   = enesdogan_delivery_url( $enesdogan_token ) . '/previews/' . rawurlencode( (string) ( $enesdogan_entry['preview'] ?? $enesdogan_file ) );
						$enesdogan_original  = enesdogan_delivery_url( $enesdogan_token ) . '/originals/' . rawurlencode( $enesdogan_file );
						?>
						<li class="delivery__photo">
							<label>
								<input type="checkbox" class="delivery__checkbox" data-delivery-file value="<?php echo esc_attr( $enesdogan_file ); ?>">
								<img src="<?php echo esc_url( $enesdogan_preview ); ?>" alt="" loading="lazy">
							</label>
							<a class="delivery__download-one" href="<?php echo esc_url( $enesdogan_original ); ?>" download>
								<?php esc_html_e( 'Télécharger', 'enesdogan' ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>

				<form class="delivery__download-all" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" id="enesdogan-delivery-zip-form" data-originals-url="<?php echo esc_url( enesdogan_delivery_url( $enesdogan_token ) . '/originals/' ); ?>">
					<input type="hidden" name="action" value="<?php echo esc_attr( ENESDOGAN_DELIVERY_ZIP_ACT ); ?>">
					<input type="hidden" name="token" value="<?php echo esc_attr( $enesdogan_token ); ?>">
					<button type="submit" class="btn" data-delivery-download-selected disabled data-label-one="<?php esc_attr_e( 'Télécharger la sélection', 'enesdogan' ); ?>" data-label-many="<?php esc_attr_e( 'Télécharger la sélection (ZIP)', 'enesdogan' ); ?>">
						<?php esc_html_e( 'Télécharger la sélection', 'enesdogan' ); ?>
					</button>
				</form>

			<?php endif; ?>

			<?php if ( '' !== $enesdogan_google_review ) : ?>
				<a class="delivery__review" href="<?php echo esc_url( $enesdogan_google_review ); ?>" rel="noopener" target="_blank">
					<svg class="delivery__review-logo" viewBox="0 0 48 48" aria-hidden="true" focusable="false">
						<path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
						<path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
						<path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
						<path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
					</svg>
					<span class="delivery__review-text">
						<span class="delivery__review-title"><?php esc_html_e( 'Avis Google', 'enesdogan' ); ?></span>
						<span class="delivery__review-stars" aria-hidden="true">
							<?php for ( $enesdogan_star = 0; $enesdogan_star < 5; $enesdogan_star++ ) : ?>
								<svg viewBox="0 0 20 20"><path fill="#FBBC04" d="M10 1l2.6 5.6 6.1.6-4.6 4.2 1.3 6L10 14.6 4.6 17.4l1.3-6L1.3 7.2l6.1-.6z"/></svg>
							<?php endfor; ?>
						</span>
						<span class="delivery__review-cta"><?php esc_html_e( 'Un mot sur votre expérience nous aide énormément — laissez un avis s’il vous plaît 🫶', 'enesdogan' ); ?></span>
					</span>
				</a>
			<?php endif; ?>

			<?php if ( $enesdogan_instagram ) : ?>
				<div class="delivery__panels">
					<a class="btn btn--outline delivery__instagram" href="<?php echo esc_url( $enesdogan_instagram ); ?>" rel="noopener" target="_blank">
						<?php enesdogan_social_icon( 'Instagram' ); ?>
						<?php esc_html_e( 'Me suivre sur Instagram', 'enesdogan' ); ?>
					</a>
				</div>
			<?php endif; ?>

		<?php endif; ?>

		<p class="delivery__copyright"><?php echo esc_html( $enesdogan_copyright ); ?></p>

	</div>
</main>

<?php wp_footer(); ?>
</body>
</html>
