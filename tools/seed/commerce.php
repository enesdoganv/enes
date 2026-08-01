<?php
/**
 * WooCommerce gift card product.
 *
 * Run with:  wp eval-file tools/seed/commerce.php
 *
 * No payment gateway is configured here. WooCommerce's built-in cheque and
 * cash-on-delivery methods are enabled so the checkout flow can be exercised
 * end to end; real gateway credentials are added later in wp-admin and never
 * committed.
 *
 * @package EnesDogan
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

// --- Store basics ---------------------------------------------------------

update_option( 'woocommerce_store_address', '' );
update_option( 'woocommerce_store_city', 'Paris' );
update_option( 'woocommerce_default_country', 'FR' );
update_option( 'woocommerce_currency', 'EUR' );
update_option( 'woocommerce_currency_pos', 'right_space' );
update_option( 'woocommerce_price_thousand_sep', ' ' );
update_option( 'woocommerce_price_decimal_sep', ',' );
update_option( 'woocommerce_price_num_decimals', 0 );
update_option( 'woocommerce_enable_reviews', 'no' );
update_option( 'woocommerce_calc_taxes', 'no' );

/*
 * WooCommerce 9+ ships new installs in "Coming soon" mode, which replaces the
 * product template with a launch placeholder — the gift card page rendered with
 * no add-to-cart form at all until this was turned off.
 */
update_option( 'woocommerce_coming_soon', 'no' );
update_option( 'woocommerce_store_pages_only', 'no' );

// Test-mode payment only. Explicitly NOT a live gateway.
$cheque = get_option( 'woocommerce_cheque_settings', array() );
$cheque['enabled']     = 'yes';
$cheque['title']       = 'Paiement hors ligne (test)';
$cheque['description'] = 'Méthode de test uniquement — à remplacer par une véritable passerelle avant la mise en ligne.';
update_option( 'woocommerce_cheque_settings', $cheque );

// --- Product category ------------------------------------------------------

$term = term_exists( 'carte-cadeau', 'product_cat' );

if ( ! $term ) {
	$term = wp_insert_term( 'Cartes cadeaux', 'product_cat', array( 'slug' => 'carte-cadeau' ) );
}

$term_id = is_wp_error( $term ) ? 0 : (int) $term['term_id'];

// --- The product -----------------------------------------------------------

$existing = get_posts(
	array(
		'post_type'      => 'product',
		'name'           => 'carte-cadeau',
		'posts_per_page' => 1,
		'post_status'    => 'any',
		'fields'         => 'ids',
	)
);

$product = $existing ? wc_get_product( (int) $existing[0] ) : new WC_Product_Simple();

$product->set_name( 'Carte cadeau' );
$product->set_slug( 'carte-cadeau' );
$product->set_status( 'publish' );
$product->set_catalog_visibility( 'visible' );
$product->set_virtual( true );          // Delivered by e-mail — no shipping.
$product->set_sold_individually( false );
$product->set_reviews_allowed( false );
$product->set_regular_price( '100' );   // Overridden per line by the chosen amount.
$product->set_description(
	'<p>Offrez une séance photo à Paris. Choisissez un montant, écrivez un mot pour la personne qui la recevra, et nous nous occupons du reste : la carte part par e-mail et reste valable un an.</p>'
);
$product->set_short_description(
	'<p>Montant au choix. Envoyée par e-mail avec votre message. Valable un an.</p>'
);

if ( $term_id ) {
	$product->set_category_ids( array( $term_id ) );
}

// Use one of the couple placeholders as the product image.
$image = get_posts(
	array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'name'           => 'couple-01',
		'posts_per_page' => 1,
		'fields'         => 'ids',
	)
);

if ( ! empty( $image ) ) {
	$product->set_image_id( (int) $image[0] );
}

$product_id = $product->save();

WP_CLI::log( sprintf( '  Produit « Carte cadeau » : #%d', $product_id ) );

// Point the theme settings at it so the Gift Cards page can link through.
if ( function_exists( 'update_field' ) ) {
	update_field( 'giftcard_product', $product_id, 'option' );
}

// --- WooCommerce pages -----------------------------------------------------

if ( function_exists( 'wc_create_page' ) ) {
	WC_Install::create_pages();
}

/*
 * Translate the Woo pages into French slugs so the URL structure stays
 * consistent with the rest of the site.
 */
$page_slugs = array(
	'woocommerce_cart_page_id'      => array( 'panier', 'Panier' ),
	'woocommerce_checkout_page_id'  => array( 'commande', 'Commande' ),
	'woocommerce_myaccount_page_id' => array( 'mon-compte', 'Mon compte' ),
	'woocommerce_shop_page_id'      => array( 'boutique', 'Boutique' ),
);

/*
 * WooCommerce 9+ creates block-based cart and checkout pages. The block cart
 * renders through the Store API, which does not run the classic
 * `woocommerce_get_item_data` filter — so the gift card's amount, recipient and
 * message never appeared in the cart. This is a classic PHP theme, so the
 * shortcode templates are both the working and the coherent choice: our own
 * hooks apply and our own CSS styles the result.
 */
$page_shortcodes = array(
	'woocommerce_cart_page_id'      => '[woocommerce_cart]',
	'woocommerce_checkout_page_id'  => '[woocommerce_checkout]',
	'woocommerce_myaccount_page_id' => '[woocommerce_my_account]',
);

foreach ( $page_slugs as $option => $definition ) {
	$page_id = (int) get_option( $option );

	if ( ! $page_id ) {
		continue;
	}

	$update = array(
		'ID'         => $page_id,
		'post_name'  => $definition[0],
		'post_title' => $definition[1],
	);

	if ( isset( $page_shortcodes[ $option ] ) ) {
		$update['post_content'] = $page_shortcodes[ $option ];
	}

	wp_update_post( $update );

	if ( function_exists( 'pll_set_post_language' ) && ! pll_get_post_language( $page_id ) ) {
		pll_set_post_language( $page_id, 'fr' );
	}
}

if ( function_exists( 'pll_set_post_language' ) && ! pll_get_post_language( $product_id ) ) {
	pll_set_post_language( $product_id, 'fr' );
}

flush_rewrite_rules();

WP_CLI::success( 'Boutique configurée (mode test, aucune passerelle réelle).' );
