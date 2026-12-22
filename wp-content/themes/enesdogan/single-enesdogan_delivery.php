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

$enesdogan_lang = get_post_meta( $enesdogan_post_id, 'delivery_lang', true );
$enesdogan_lang = in_array( $enesdogan_lang, array( 'fr', 'en' ), true ) ? $enesdogan_lang : 'fr';
$enesdogan_is_en = ( 'en' === $enesdogan_lang );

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
		$enesdogan_is_en ? 'All content © %1$s %2$s' : 'Tout le contenu © %1$s %2$s',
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
<html lang="<?php echo esc_attr( $enesdogan_is_en ? 'en' : 'fr' ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo esc_html( get_the_title() . ' — ' . get_bloginfo( 'name' ) ); ?></title>
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'delivery-page' ); ?>>

<?php $enesdogan_cover = ( ! $enesdogan_expired && ! empty( $enesdogan_files ) ) ? enesdogan_delivery_cover_url( $enesdogan_post_id, $enesdogan_token, $enesdogan_files ) : ''; ?>
<main class="delivery<?php echo '' !== $enesdogan_cover ? ' delivery--has-cover' : ''; ?>">

	<?php if ( '' !== $enesdogan_cover ) : ?>
		<?php
		$enesdogan_cover_size = enesdogan_delivery_preview_size( $enesdogan_token, basename( rawurldecode( (string) wp_parse_url( $enesdogan_cover, PHP_URL_PATH ) ) ) );
		$enesdogan_cover_wide = $enesdogan_cover_size && $enesdogan_cover_size[0] > $enesdogan_cover_size[1];
		?>
		<section class="delivery-cover<?php echo $enesdogan_cover_wide ? " delivery-cover--landscape" : ""; ?>" style="background-image: url('<?php echo esc_url( $enesdogan_cover ); ?>');<?php echo $enesdogan_cover_wide ? ' --cover-ratio: ' . (int) $enesdogan_cover_size[0] . ' / ' . (int) $enesdogan_cover_size[1] . ';' : ''; ?>">
			<a class="delivery-cover__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<?php echo esc_html( $enesdogan_wordmark_name . ' ' . $enesdogan_wordmark_suffix ); ?>
			</a>
			<div class="delivery-cover__inner">
				<h1 class="delivery-cover__title"><?php the_title(); ?></h1>
				<p class="delivery-cover__subtitle"><?php echo esc_html( $enesdogan_is_en ? 'Your gallery' : 'Votre galerie' ); ?></p>
			</div>
			<a class="delivery-cover__go" href="#delivery-gallery"><?php echo esc_html( $enesdogan_is_en ? 'View gallery' : 'Voir la galerie' ); ?></a>
		</section>
	<?php endif; ?>

	<div class="container delivery__inner">

		<?php if ( '' === $enesdogan_cover ) : ?>
			<a class="wordmark delivery__wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="wordmark__name"><?php echo esc_html( $enesdogan_wordmark_name ); ?></span>
				<span class="wordmark__suffix"><?php echo esc_html( $enesdogan_wordmark_suffix ); ?></span>
			</a>
		<?php endif; ?>

		<a class="delivery__home" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php echo esc_html( $enesdogan_is_en ? '← Back to homepage' : '← Retour vers la page d’accueil' ); ?>
		</a>

		<?php if ( '' === $enesdogan_cover ) : ?>
			<h1 class="delivery__title"><?php the_title(); ?></h1>
		<?php endif; ?>

		<?php if ( $enesdogan_expired ) : ?>

			<p class="delivery__expired">
				<?php echo esc_html( $enesdogan_is_en ? 'This link has expired. Message me and I’ll resend your photos.' : 'Ce lien a expiré. Écrivez-moi et je vous renverrai vos photos.' ); ?>
			</p>
			<p>
				<a class="btn" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php echo esc_html( $enesdogan_is_en ? 'Contact me' : 'Me contacter' ); ?>
				</a>
			</p>

		<?php else : ?>

			<p class="delivery__expiry">
				<?php
				echo esc_html(
					sprintf(
						$enesdogan_is_en ? 'This link is valid until %s. Download your photos before that date.' : 'Ce lien est valable jusqu’au %s. Téléchargez vos photos avant cette date.',
						wp_date( 'd/m/Y', $enesdogan_expires )
					)
				);
				?>
			</p>

			<?php if ( empty( $enesdogan_files ) ) : ?>

				<p><?php echo esc_html( $enesdogan_is_en ? 'Your photos are on their way.' : 'Vos photos arrivent bientôt.' ); ?></p>

			<?php else : ?>

				<div class="delivery__actions">
					<button type="button" class="btn btn--outline" data-delivery-select-all>
						<?php echo esc_html( $enesdogan_is_en ? 'Select all' : 'Tout sélectionner' ); ?>
					</button>
				</div>

				<p class="delivery__download-note"><?php echo esc_html( $enesdogan_is_en ? 'Download photos one by one to get each original image directly, or select them all to download as a single ZIP file.' : 'Téléchargez les photos une par une pour recevoir directement chaque image originale, ou sélectionnez l’ensemble des photos pour les télécharger en un seul fichier ZIP.' ); ?></p>

				<ul class="delivery__grid grid" id="delivery-gallery">
					<?php foreach ( $enesdogan_files as $enesdogan_entry ) : ?>
						<?php
						$enesdogan_file      = (string) ( $enesdogan_entry['file'] ?? '' );
						$enesdogan_preview   = enesdogan_delivery_url( $enesdogan_token ) . '/previews/' . rawurlencode( (string) ( $enesdogan_entry['preview'] ?? $enesdogan_file ) );
						$enesdogan_original  = enesdogan_delivery_url( $enesdogan_token ) . '/originals/' . rawurlencode( $enesdogan_file );
						?>
						<?php $enesdogan_size = enesdogan_delivery_preview_size( $enesdogan_token, (string) ( $enesdogan_entry['preview'] ?? $enesdogan_file ) ); ?>
						<li class="delivery__photo">
							<label>
								<input type="checkbox" class="delivery__checkbox" data-delivery-file value="<?php echo esc_attr( $enesdogan_file ); ?>">
								<img src="<?php echo esc_url( $enesdogan_preview ); ?>" alt="" loading="lazy"<?php echo $enesdogan_size ? ' width="' . (int) $enesdogan_size[0] . '" height="' . (int) $enesdogan_size[1] . '"' : ''; ?>>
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
					<button type="submit" class="btn" data-delivery-download-selected disabled data-label-one="<?php echo esc_attr( $enesdogan_is_en ? 'Download selection' : 'Télécharger la sélection' ); ?>" data-label-many="<?php echo esc_attr( $enesdogan_is_en ? 'Download selection (ZIP)' : 'Télécharger la sélection (ZIP)' ); ?>">
						<?php echo esc_html( $enesdogan_is_en ? 'Download selection' : 'Télécharger la sélection' ); ?>
					</button>
				</form>

			<?php endif; ?>

			<?php if ( '' !== $enesdogan_coupon || '' !== $enesdogan_google_review || $enesdogan_instagram ) : ?>
				<section class="delivery-closing">
					<h2 class="delivery-closing__title"><?php echo esc_html( $enesdogan_is_en ? 'Thank you' : 'Merci' ); ?></h2>
					<p class="delivery-closing__lead"><?php echo esc_html( $enesdogan_is_en ? 'It was a joy to photograph you. Three small ways to keep in touch:' : 'Ce fut un plaisir de vous photographier. Trois petites façons de rester en lien :' ); ?></p>

					<div class="delivery-closing__grid">
						<?php if ( '' !== $enesdogan_coupon ) : ?>
							<div class="delivery-closing__item">
								<span class="delivery-closing__eyebrow"><?php echo esc_html( $enesdogan_is_en ? 'Gift a friend or for you' : 'Pour un proche ou pour vous' ); ?></span>
								<span class="delivery-closing__value"><?php echo esc_html( $enesdogan_coupon ); ?></span>
								<p class="delivery-closing__note"><?php echo esc_html( $enesdogan_is_en ? '10% off any session on the site.' : '-10 % sur n’importe quelle séance du site.' ); ?></p>
								<button type="button" class="delivery-closing__link" data-delivery-copy="<?php echo esc_attr( $enesdogan_coupon ); ?>" data-copied="<?php echo esc_attr( $enesdogan_is_en ? 'Copied' : 'Copié' ); ?>">
									<span class="delivery__coupon-copy-label"><?php echo esc_html( $enesdogan_is_en ? 'Copy the code' : 'Copier le code' ); ?></span>
								</button>
							</div>
						<?php endif; ?>

						<?php if ( '' !== $enesdogan_google_review ) : ?>
							<div class="delivery-closing__item">
								<span class="delivery-closing__eyebrow"><?php echo esc_html( $enesdogan_is_en ? 'Google review' : 'Avis Google' ); ?></span>
								<span class="delivery-closing__google" aria-hidden="true">
									<svg width="34" height="34" viewBox="0 0 48 48" focusable="false">
										<path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
										<path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
										<path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
										<path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
									</svg>
									<span class="delivery-closing__stars">
										<?php for ( $enesdogan_star = 0; $enesdogan_star < 5; $enesdogan_star++ ) : ?>
											<svg width="18" height="18" viewBox="0 0 20 20" focusable="false"><path fill="#FBBC04" d="M10 1l2.6 5.6 6.1.6-4.6 4.2 1.3 6L10 14.6 4.6 17.4l1.3-6L1.3 7.2l6.1-.6z"/></svg>
										<?php endfor; ?>
									</span>
								</span>
								<p class="delivery-closing__note"><?php echo esc_html( $enesdogan_is_en ? 'A note about your experience helps enormously.' : 'Un mot sur votre expérience nous aide énormément.' ); ?></p>
								<a class="delivery-closing__link" href="<?php echo esc_url( $enesdogan_google_review ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $enesdogan_is_en ? 'Leave a review' : 'Laisser un avis' ); ?></a>
							</div>
						<?php endif; ?>

						<?php if ( $enesdogan_instagram ) : ?>
							<div class="delivery-closing__item">
								<span class="delivery-closing__eyebrow">Instagram</span>
								<span class="delivery-closing__value">@<?php echo esc_html( trim( (string) wp_parse_url( $enesdogan_instagram, PHP_URL_PATH ), '/' ) ); ?></span>
								<p class="delivery-closing__note"><?php echo esc_html( $enesdogan_is_en ? 'New sessions and behind the scenes in Paris.' : 'Nouvelles séances et coulisses à Paris.' ); ?></p>
								<a class="delivery-closing__link" href="<?php echo esc_url( $enesdogan_instagram ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $enesdogan_is_en ? 'Follow' : 'Suivre' ); ?></a>
							</div>
						<?php endif; ?>
					</div>
				</section>
			<?php endif; ?>

		<?php endif; ?>

		<p class="delivery__copyright"><?php echo esc_html( $enesdogan_copyright ); ?></p>

	</div>
</main>

<?php wp_footer(); ?>
</body>
</html>
