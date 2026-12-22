<?php
/**
 * Template Name: Agency Portfolio - Sport
 *
 * Same as template-agency-portfolio.php, filtered to just the sport/fitness
 * projects (Jonathan, Kettly, Caroline). Not linked from the main menu, not
 * indexed. Every subfolder of wp-content/uploads/agency-portfolio/ is a
 * project — its images are read straight off disk (no attachments, no
 * database rows). Empty folders are skipped, so a project slot with no
 * images yet (waiting on the client to upload) simply doesn't render until
 * it does.
 *
 * Deliberately does not call get_header()/get_footer(): this page owns its
 * whole document so nothing from the main site's chrome (WooCommerce
 * scripts, the announcement bar, the booking footer) loads here.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Turn a "12-alina" folder name into the label "Alina".
 */
function enesdogan_agency_project_label( string $folder ): string {
	$name = preg_replace( '/^\d+-/', '', $folder );
	$name = str_replace( '-', ' ', (string) $name );
	return ucwords( $name );
}

/**
 * Make sure a source image has a thumb and a full WebP derivative sitting
 * next to it, generating whichever is missing. The client only ever manages
 * the source file (drop it in to add, delete it to remove, rename it to
 * reorder) — derivatives are regenerated automatically and never touched by
 * hand, so there is nothing else to keep in sync.
 */
function enesdogan_agency_ensure_derivatives( string $source_path, string $thumb_path, string $full_path ): bool {
	if ( file_exists( $thumb_path ) && file_exists( $full_path ) ) {
		return true;
	}
	if ( ! class_exists( 'Imagick' ) ) {
		return false;
	}
	try {
		$im = new Imagick( $source_path );
		$im->autoOrient();
		$w = $im->getImageWidth();
		$h = $im->getImageHeight();

		if ( ! file_exists( $full_path ) ) {
			$full = clone $im;
			if ( $w > 1920 ) {
				$full->resizeImage( 1920, 0, Imagick::FILTER_LANCZOS, 1 );
			}
			$full->setImageFormat( 'webp' );
			$full->setImageCompressionQuality( 78 );
			$full->setOption( 'webp:method', '6' );
			$full->writeImage( $full_path );
			$full->clear();
		}

		if ( ! file_exists( $thumb_path ) ) {
			$thumb = clone $im;
			$tw = $w > $h ? 900 : 700;
			if ( $w > $tw ) {
				$thumb->resizeImage( $tw, 0, Imagick::FILTER_LANCZOS, 1 );
			}
			$thumb->setImageFormat( 'webp' );
			$thumb->setImageCompressionQuality( 72 );
			$thumb->setOption( 'webp:method', '6' );
			$thumb->writeImage( $thumb_path );
			$thumb->clear();
		}
		$im->clear();
		return true;
	} catch ( Throwable $e ) {
		return false; // Corrupt or unreadable source — skip it, don't break the page.
	}
}

$enesdogan_root = WP_CONTENT_DIR . '/uploads/agency-portfolio';
$enesdogan_root_url = content_url( 'uploads/agency-portfolio' );
$enesdogan_projects = array();
$enesdogan_source_exts = array( 'jpg', 'jpeg', 'png', 'webp' );

$enesdogan_sport_allow = array( 'jonathan', 'kettly', 'caroline' );

if ( is_dir( $enesdogan_root ) ) {
	$enesdogan_folders = glob( $enesdogan_root . '/*', GLOB_ONLYDIR );
	$enesdogan_folders = array_filter(
		$enesdogan_folders,
		static function ( string $folder ) use ( $enesdogan_sport_allow ): bool {
			return in_array( strtolower( enesdogan_agency_project_label( basename( $folder ) ) ), $enesdogan_sport_allow, true );
		}
	);
	sort( $enesdogan_folders );

	foreach ( $enesdogan_folders as $enesdogan_folder ) {
		$enesdogan_all_files = glob( $enesdogan_folder . '/*.*' );
		$enesdogan_sources   = array();

		foreach ( (array) $enesdogan_all_files as $enesdogan_file ) {
			$enesdogan_base_no_ext = basename( $enesdogan_file );
			$enesdogan_ext = strtolower( (string) pathinfo( $enesdogan_file, PATHINFO_EXTENSION ) );
			if ( ! in_array( $enesdogan_ext, $enesdogan_source_exts, true ) ) {
				continue;
			}
			// Derivatives carry their own suffix — never treat one as a source.
			if ( preg_match( '/-(thumb|full)\.webp$/', $enesdogan_base_no_ext ) ) {
				continue;
			}
			$enesdogan_sources[] = $enesdogan_file;
		}

		if ( ! $enesdogan_sources ) {
			continue; // Empty project slot — not ready yet, skip silently.
		}
		natsort( $enesdogan_sources );

		$enesdogan_slug   = basename( $enesdogan_folder );
		$enesdogan_images = array();

		foreach ( $enesdogan_sources as $enesdogan_source_path ) {
			$enesdogan_stem = pathinfo( $enesdogan_source_path, PATHINFO_FILENAME );
			$enesdogan_thumb_path = $enesdogan_folder . '/' . $enesdogan_stem . '-thumb.webp';
			$enesdogan_full_path  = $enesdogan_folder . '/' . $enesdogan_stem . '-full.webp';

			if ( ! enesdogan_agency_ensure_derivatives( $enesdogan_source_path, $enesdogan_thumb_path, $enesdogan_full_path ) ) {
				continue;
			}

			$enesdogan_size = getimagesize( $enesdogan_full_path );
			$enesdogan_images[] = array(
				'thumb'    => $enesdogan_root_url . '/' . $enesdogan_slug . '/' . $enesdogan_stem . '-thumb.webp',
				'full'     => $enesdogan_root_url . '/' . $enesdogan_slug . '/' . $enesdogan_stem . '-full.webp',
				'filename' => basename( $enesdogan_source_path ),
				'w'        => $enesdogan_size ? $enesdogan_size[0] : 1600,
				'h'        => $enesdogan_size ? $enesdogan_size[1] : 1200,
			);
		}

		if ( $enesdogan_images ) {
			$enesdogan_projects[] = array(
				'slug'   => $enesdogan_slug,
				'label'  => enesdogan_agency_project_label( $enesdogan_slug ),
				'images' => $enesdogan_images,
			);
		}
	}
}

$enesdogan_manage = isset( $_GET['manage'] ) && '1' === $_GET['manage']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display toggle, no state change.

$enesdogan_ig = '';
if ( function_exists( 'get_field' ) ) {
	foreach ( (array) get_field( 'social_links', 'option' ) as $enesdogan_row ) {
		if ( 'Instagram' === ( $enesdogan_row['social_label'] ?? '' ) ) {
			$enesdogan_ig = (string) $enesdogan_row['social_url'];
			break;
		}
	}
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="robots" content="noindex, nofollow">
	<title>Enes Dogan — Portfolio</title>
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<style>
		*, *::before, *::after { box-sizing: border-box; }
		html { color-scheme: light; }
		body {
			margin: 0;
			background: #fff;
			color: #1c1c1a;
			font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Helvetica, Arial, sans-serif;
			-webkit-font-smoothing: antialiased;
		}
		a { color: inherit; }

		.ap-header {
			display: flex;
			align-items: center;
			justify-content: space-between;
			flex-wrap: wrap;
			gap: 0.75rem 1.5rem;
			padding: 1.75rem clamp(1.25rem, 4vw, 3rem);
			border-bottom: 1px solid #e2e0dc;
		}
		.ap-header__name {
			font-size: 0.95rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			margin: 0;
			text-decoration: none;
			cursor: pointer;
		}
		.ap-header__nav { font-size: 0.85rem; color: #6f6c66; text-decoration: none; cursor: pointer; }
		.ap-header__right { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }
		.ap-header__email {
			font-size: 0.85rem;
			color: #1c1c1a;
			text-decoration: underline;
			text-underline-offset: 0.25em;
		}

		.ap-intro {
			padding: clamp(2rem, 6vw, 4rem) clamp(1.25rem, 4vw, 3rem) clamp(1rem, 3vw, 2rem);
			max-width: 40rem;
		}
		.ap-intro h1 {
			font-size: clamp(1.5rem, 3vw, 2rem);
			font-weight: 500;
			margin: 0 0 0.5rem;
		}
		.ap-intro p { color: #6f6c66; margin: 0; line-height: 1.6; }
		.ap-testshoot {
			margin-top: 1.25rem;
			padding: 1rem 1.25rem;
			border: 1px solid #e2e0dc;
			background: #faf9f6;
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 1rem 1.5rem;
		}
		.ap-testshoot p { margin: 0; font-size: 0.9rem; color: #4a4843; line-height: 1.5; max-width: 34rem; }
		.ap-testshoot strong { color: #1c1c1a; }


		.ap-grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(15rem, 1fr));
			gap: 2px;
			padding: 0 2px;
		}
		.ap-card {
			position: relative;
			display: block;
			aspect-ratio: 3 / 4;
			overflow: hidden;
			cursor: pointer;
			background: #efebe3;
		}
		.ap-card img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform 0.5s ease;
		}
		.ap-card:hover img { transform: scale(1.04); }
		.ap-card__label {
			position: absolute;
			inset: auto 0 0 0;
			padding: 1.25rem 1rem;
			background: linear-gradient(transparent, rgba(0,0,0,0.55));
			color: #fff;
			font-size: 0.8rem;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			opacity: 0;
			transition: opacity 0.3s ease;
		}
		.ap-card:hover .ap-card__label,
		.ap-card:focus-visible .ap-card__label { opacity: 1; }

		/* Project view: same page, no reload */
		.ap-project { display: none; padding: 0 2px 3rem; }
		.ap-project.is-open { display: block; }
		.ap-projects.is-viewing .ap-grid { display: none; }
		.ap-project__back {
			display: inline-flex;
			align-items: center;
			gap: 0.4rem;
			margin: 1.5rem clamp(1.25rem, 4vw, 3rem) 1rem;
			font-size: 0.85rem;
			letter-spacing: 0.04em;
			text-transform: uppercase;
			background: none;
			border: none;
			cursor: pointer;
			color: #1c1c1a;
			padding: 0;
			font-family: inherit;
		}
		.ap-project__title {
			margin: 0 clamp(1.25rem, 4vw, 3rem) 1.5rem;
			font-size: clamp(1.3rem, 2.6vw, 1.7rem);
			font-weight: 500;
		}
		.ap-project__grid {
			display: grid;
			grid-template-columns: repeat(auto-fill, minmax(13rem, 1fr));
			gap: 2px;
		}
		.ap-thumb {
			display: block;
			overflow: hidden;
			cursor: zoom-in;
			background: #efebe3;
		}
		.ap-thumb img { width: 100%; height: 100%; object-fit: cover; display: block; }

		/* Lightbox */
		.ap-lightbox {
			position: fixed;
			inset: 0;
			background: rgba(10, 10, 9, 0.96);
			display: none;
			align-items: center;
			justify-content: center;
			z-index: 999;
			padding: 2rem;
		}
		.ap-lightbox.is-open { display: flex; }
		.ap-lightbox img {
			max-width: 100%;
			max-height: 92vh;
			object-fit: contain;
			user-select: none;
		}
		.ap-lightbox__close,
		.ap-lightbox__prev,
		.ap-lightbox__next {
			position: absolute;
			background: none;
			border: none;
			color: #fff;
			cursor: pointer;
			font-size: 1.6rem;
			line-height: 1;
			padding: 0.75rem;
		}
		.ap-lightbox__close { top: 0.5rem; right: 0.5rem; }
		.ap-lightbox__prev { left: 0.5rem; top: 50%; transform: translateY(-50%); font-size: 2rem; }
		.ap-lightbox__next { right: 0.5rem; top: 50%; transform: translateY(-50%); font-size: 2rem; }
		.ap-lightbox__count {
			position: absolute;
			bottom: 1rem;
			left: 50%;
			transform: translateX(-50%);
			color: #cfcdc7;
			font-size: 0.8rem;
			letter-spacing: 0.05em;
		}

		.ap-footer {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 1rem;
			padding: 1.75rem clamp(1.25rem, 4vw, 3rem);
			border-top: 1px solid #e2e0dc;
			margin-top: 2rem;
		}
		.ap-footer__name { font-size: 0.85rem; color: #6f6c66; margin: 0; }
		.ap-footer__right { display: flex; align-items: center; gap: 1rem; }
		.ap-footer__email {
			font-size: 0.85rem;
			color: #1c1c1a;
			text-decoration: underline;
			text-underline-offset: 0.25em;
			white-space: nowrap;
		}
		.ap-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			min-height: 2.5rem;
			padding: 0.6rem 1.25rem;
			border: 1px solid #131211;
			background: #131211;
			color: #fff;
			font-size: 0.78rem;
			letter-spacing: 0.08em;
			text-transform: uppercase;
			text-decoration: none;
			transition: background-color 0.2s ease, color 0.2s ease;
		}
		.ap-btn:hover { background: transparent; color: #131211; }

		@media (prefers-reduced-motion: reduce) {
			.ap-card img { transition: none; }
		}

		/* Management mode — filenames overlaid so the client can match what
		   they see to what to rename/delete in the file manager. Never shown
		   to an agency visitor; only renders when ?manage=1 is in the URL. */
		.ap-manage-banner {
			background: #131211;
			color: #fff;
			font-size: 0.8rem;
			text-align: center;
			padding: 0.6rem 1rem;
		}
		.ap-manage-banner a { text-decoration: underline; text-underline-offset: 0.2em; }
		.ap-thumb { position: relative; }
		.ap-filename {
			position: absolute;
			inset: auto 0 0 0;
			padding: 0.4rem 0.5rem;
			background: rgba(0,0,0,0.72);
			color: #fff;
			font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
			font-size: 0.68rem;
			word-break: break-all;
			line-height: 1.3;
		}
	</style>
</head>
<body>

	<?php if ( $enesdogan_manage ) : ?>
		<div class="ap-manage-banner">Management mode — filenames shown below each photo. <a href="<?php echo esc_url( remove_query_arg( 'manage' ) ); ?>">Exit</a></div>
	<?php endif; ?>

	<header class="ap-header">
		<a class="ap-header__name" href="#" data-close-project>Enes Dogan</a>
		<div class="ap-header__right">
			<a class="ap-header__nav" href="#" data-close-project><?php echo count( $enesdogan_projects ); ?> project<?php echo 1 === count( $enesdogan_projects ) ? '' : 's'; ?></a>
			<?php if ( $enesdogan_ig ) : ?>
				<a class="ap-btn" href="<?php echo esc_url( $enesdogan_ig ); ?>" target="_blank" rel="noopener">Instagram</a>
			<?php endif; ?>
			<a class="ap-header__email" href="mailto:hello@enesdoganphotography.com">hello@enesdoganphotography.com</a>
		</div>
	</header>

	<div class="ap-projects">

		<div class="ap-intro">
			<h1>Selected work</h1>
			<p>A private portfolio for agency review. Click a project to open the full set.</p>
			<div class="ap-testshoot">
				<p><strong>Open to test shoots</strong> — studio, editorial, fitness, street and campaign. Based in Paris, available through October 2026. Mutual usage rights (TFP).</p>
				<a class="ap-btn" href="mailto:hello@enesdoganphotography.com?subject=Test%20shoot%20request">Request a test shoot</a>
			</div>
		</div>

		<div class="ap-grid">
			<?php foreach ( $enesdogan_projects as $enesdogan_p ) : ?>
				<a class="ap-card" href="#<?php echo esc_attr( $enesdogan_p['slug'] ); ?>" data-project="<?php echo esc_attr( $enesdogan_p['slug'] ); ?>">
					<img class="skip-lazy" src="<?php echo esc_url( $enesdogan_p['images'][0]['thumb'] ); ?>"
						width="<?php echo (int) $enesdogan_p['images'][0]['w']; ?>"
						height="<?php echo (int) $enesdogan_p['images'][0]['h']; ?>"
						loading="lazy" decoding="async"
						alt="<?php echo esc_attr( $enesdogan_p['label'] ); ?>">
					<span class="ap-card__label"><?php echo esc_html( $enesdogan_p['label'] ); ?> — <?php echo count( $enesdogan_p['images'] ); ?></span>
				</a>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $enesdogan_projects as $enesdogan_p ) : ?>
			<section class="ap-project" id="project-<?php echo esc_attr( $enesdogan_p['slug'] ); ?>" data-project-panel="<?php echo esc_attr( $enesdogan_p['slug'] ); ?>">
				<button type="button" class="ap-project__back" data-close-project>&larr; All work</button>
				<h2 class="ap-project__title"><?php echo esc_html( $enesdogan_p['label'] ); ?></h2>
				<div class="ap-project__grid">
					<?php foreach ( $enesdogan_p['images'] as $enesdogan_i => $enesdogan_img ) : ?>
						<a class="ap-thumb" href="<?php echo esc_url( $enesdogan_img['full'] ); ?>" data-index="<?php echo (int) $enesdogan_i; ?>">
							<img class="skip-lazy" src="<?php echo esc_url( $enesdogan_img['thumb'] ); ?>"
								width="<?php echo (int) $enesdogan_img['w']; ?>"
								height="<?php echo (int) $enesdogan_img['h']; ?>"
								loading="lazy" decoding="async"
								alt="<?php echo esc_attr( $enesdogan_p['label'] . ' — ' . ( $enesdogan_i + 1 ) ); ?>">
							<?php if ( $enesdogan_manage ) : ?>
								<span class="ap-filename"><?php echo esc_html( ( $enesdogan_i + 1 ) . '. ' . $enesdogan_img['filename'] ); ?></span>
							<?php endif; ?>
						</a>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endforeach; ?>

	</div>

	<div class="ap-lightbox" id="ap-lightbox">
		<button type="button" class="ap-lightbox__close" data-lb-close aria-label="Close">&times;</button>
		<button type="button" class="ap-lightbox__prev" data-lb-prev aria-label="Previous">&larr;</button>
		<img src="" alt="" id="ap-lightbox-img">
		<button type="button" class="ap-lightbox__next" data-lb-next aria-label="Next">&rarr;</button>
		<span class="ap-lightbox__count" id="ap-lightbox-count"></span>
	</div>

	<footer class="ap-footer">
		<p class="ap-footer__name">Enes Dogan</p>
		<div class="ap-footer__right">
			<?php if ( $enesdogan_ig ) : ?>
				<a class="ap-btn" href="<?php echo esc_url( $enesdogan_ig ); ?>" target="_blank" rel="noopener">Instagram</a>
			<?php endif; ?>
			<a class="ap-footer__email" href="mailto:hello@enesdoganphotography.com">hello@enesdoganphotography.com</a>
			<a class="ap-footer__email" href="tel:+33612170565">+33 6 12 17 05 65</a>
		</div>
	</footer>

	<script>
	(function () {
		'use strict';
		var projectsRoot = document.querySelector('.ap-projects');
		var lightbox = document.getElementById('ap-lightbox');
		var lbImg = document.getElementById('ap-lightbox-img');
		var lbCount = document.getElementById('ap-lightbox-count');
		var currentPanel = null;
		var currentLinks = [];
		var currentIndex = 0;

		function openProject(slug) {
			var panel = document.querySelector('[data-project-panel="' + slug + '"]');
			if (!panel) return;
			document.querySelectorAll('.ap-project.is-open').forEach(function (p) { p.classList.remove('is-open'); });
			panel.classList.add('is-open');
			projectsRoot.classList.add('is-viewing');
			window.scrollTo({ top: 0, behavior: 'instant' in window ? 'instant' : 'auto' });
			logVisit(slug);
		}

		function closeProject() {
			document.querySelectorAll('.ap-project.is-open').forEach(function (p) { p.classList.remove('is-open'); });
			projectsRoot.classList.remove('is-viewing');
			history.replaceState(null, '', location.pathname);
		}

		document.querySelectorAll('[data-project]').forEach(function (card) {
			card.addEventListener('click', function (e) {
				e.preventDefault();
				var slug = card.getAttribute('data-project');
				history.replaceState(null, '', '#' + slug);
				openProject(slug);
			});
		});

		document.querySelectorAll('[data-close-project]').forEach(function (btn) {
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				closeProject();
			});
		});

		if (location.hash) {
			var initial = location.hash.replace('#', '');
			if (document.querySelector('[data-project-panel="' + initial + '"]')) {
				openProject(initial);
			}
		}

		function showLightbox(index) {
			currentIndex = index;
			var link = currentLinks[index];
			lbImg.src = link.getAttribute('href');
			lbImg.alt = link.querySelector('img') ? link.querySelector('img').alt : '';
			lbCount.textContent = (index + 1) + ' / ' + currentLinks.length;
			lightbox.classList.add('is-open');
			document.body.style.overflow = 'hidden';
		}

		function closeLightbox() {
			lightbox.classList.remove('is-open');
			lbImg.src = '';
			document.body.style.overflow = '';
		}

		document.querySelectorAll('.ap-project__grid').forEach(function (grid) {
			var links = Array.prototype.slice.call(grid.querySelectorAll('.ap-thumb'));
			links.forEach(function (link, i) {
				link.addEventListener('click', function (e) {
					e.preventDefault();
					currentLinks = links;
					showLightbox(i);
				});
			});
		});

		document.querySelector('[data-lb-close]').addEventListener('click', closeLightbox);
		document.querySelector('[data-lb-prev]').addEventListener('click', function () {
			showLightbox((currentIndex - 1 + currentLinks.length) % currentLinks.length);
		});
		document.querySelector('[data-lb-next]').addEventListener('click', function () {
			showLightbox((currentIndex + 1) % currentLinks.length);
		});
		lightbox.addEventListener('click', function (e) {
			if (e.target === lightbox) closeLightbox();
		});
		document.addEventListener('keydown', function (e) {
			if (!lightbox.classList.contains('is-open')) return;
			if (e.key === 'Escape') closeLightbox();
			if (e.key === 'ArrowLeft') showLightbox((currentIndex - 1 + currentLinks.length) % currentLinks.length);
			if (e.key === 'ArrowRight') showLightbox((currentIndex + 1) % currentLinks.length);
		});

		function logVisit(project) {
			if (location.search.indexOf('manage=1') !== -1) return;
			var visitBody = 'ref=' + encodeURIComponent(document.referrer || '') + '&project=' + encodeURIComponent(project || '');
			var visitUrl = '/wp-json/enesdogan/v1/agency-visit';
			if (navigator.sendBeacon) {
				navigator.sendBeacon(visitUrl, new Blob([visitBody], { type: 'application/x-www-form-urlencoded' }));
			} else {
				fetch(visitUrl, { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: visitBody, keepalive: true });
			}
		}
		logVisit('');
	})();
	</script>

</body>
</html>
