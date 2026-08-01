<?php
/**
 * Site header.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/*
 * Pages that lead with a full-height slideshow get the transparent, overlaid
 * header; every other page gets the solid static one.
 */
$enesdogan_has_hero = is_page_template( 'templates/page-home.php' )
	|| is_page_template( 'templates/page-about.php' )
	|| ( is_singular() && function_exists( 'get_field' ) && ! empty( get_field( 'page_slides' ) ) );

$enesdogan_header_classes = array( 'site-header' );

if ( ! $enesdogan_has_hero ) {
	$enesdogan_header_classes[] = 'site-header--static';
}

$enesdogan_name   = function_exists( 'get_field' ) ? (string) get_field( 'wordmark_name', 'option' ) : '';
$enesdogan_suffix = function_exists( 'get_field' ) ? (string) get_field( 'wordmark_suffix', 'option' ) : '';

if ( '' === trim( $enesdogan_name ) ) {
	$enesdogan_name = get_bloginfo( 'name' );
}

if ( '' === trim( $enesdogan_suffix ) ) {
	$enesdogan_suffix = 'Photography';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php
	/*
	 * Scroll-reveal hides its elements until the observer arms them. Gate that
	 * on JS being available so the page is never blank for a visitor whose
	 * script failed to load.
	 */
	?>
	<script>document.documentElement.classList.add('js');</script>
	<?php wp_head(); ?>
</head>

<body <?php body_class( $enesdogan_has_hero ? 'has-hero' : 'no-hero' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Aller au contenu', 'enesdogan' ); ?></a>

<?php enesdogan_render_announcement(); ?>

<div class="site-shell">

	<header class="<?php echo esc_attr( implode( ' ', $enesdogan_header_classes ) ); ?>" id="site-header">
		<div class="container site-header__inner">

			<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
				<span class="wordmark__name"><?php echo esc_html( $enesdogan_name ); ?></span>
				<span class="wordmark__suffix"><?php echo esc_html( $enesdogan_suffix ); ?></span>
			</a>

			<button
				class="nav-toggle"
				type="button"
				aria-expanded="false"
				aria-controls="nav-primary"
			>
				<span class="screen-reader-text"><?php esc_html_e( 'Ouvrir le menu', 'enesdogan' ); ?></span>
				<span class="nav-toggle__bar" aria-hidden="true"></span>
				<span class="nav-toggle__bar" aria-hidden="true"></span>
				<span class="nav-toggle__bar" aria-hidden="true"></span>
			</button>

			<nav class="nav-primary" id="nav-primary" aria-label="<?php esc_attr_e( 'Navigation principale', 'enesdogan' ); ?>">
				<?php
				if ( has_nav_menu( 'primary' ) ) {
					wp_nav_menu(
						array(
							'theme_location' => 'primary',
							'container'      => false,
							'depth'          => 2,
							'walker'         => new Enesdogan_Nav_Walker(),
							'fallback_cb'    => false,
						)
					);
				} else {
					echo '<ul><li><a href="' . esc_url( admin_url( 'nav-menus.php' ) ) . '">'
						. esc_html__( 'Configurer le menu principal', 'enesdogan' )
						. '</a></li></ul>';
				}

				$enesdogan_langs = enesdogan_language_links();

				if ( count( $enesdogan_langs ) > 1 ) :
					?>
					<ul class="lang-switch" aria-label="<?php esc_attr_e( 'Langue', 'enesdogan' ); ?>">
						<?php foreach ( $enesdogan_langs as $enesdogan_lang ) : ?>
							<li class="lang-switch__item<?php echo $enesdogan_lang['current'] ? ' is-current' : ''; ?>">
								<a
									href="<?php echo esc_url( $enesdogan_lang['url'] ); ?>"
									lang="<?php echo esc_attr( $enesdogan_lang['slug'] ); ?>"
									<?php echo $enesdogan_lang['current'] ? 'aria-current="true"' : ''; ?>
								><?php echo esc_html( $enesdogan_lang['name'] ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php
				endif;
				?>
			</nav>

		</div>
	</header>

	<main id="main" class="site-main">
