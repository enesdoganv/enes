<?php
/**
 * WooCommerce: the gift card product and its checkout data.
 *
 * The purchase-side UI below (amount picker, recipient capture, price
 * override) was this theme's own build, done before the site had any way to
 * actually issue a redeemable code — it could sell a gift card but never
 * deliver one. The official WooCommerce Gift Cards plugin (WC_GC) closes
 * that gap: real code generation, email delivery, and checkout redemption.
 * It works to a different model, though — fixed-price product variations,
 * not a free-typed amount — and it needs to own the product's frontend form
 * to know who to send the code to. Running both at once would let a
 * customer pay through our flow while the plugin never saw a purchase to
 * issue a code for. So this file's whole custom flow is gated behind
 * WC_GC_Gift_Card_Product's absence: if the official plugin is active, get
 * out of its way entirely.
 *
 * No payment gateway is configured here. Real credentials belong in wp-admin.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * True once the official WooCommerce Gift Cards plugin is active — see the
 * file docblock above for why this theme's own gift card flow steps aside
 * when it is.
 */
function enesdogan_giftcard_plugin_active(): bool {
	return class_exists( 'WC_GC_Gift_Card_Product' );
}

/**
 * Replace WooCommerce's default page wrappers with our own container, and drop
 * its sidebar — this design has no sidebar, and leaving the hook in place makes
 * WordPress emit a "Theme without sidebar.php is deprecated" notice on every
 * shop page.
 */
function enesdogan_woocommerce_wrappers(): void {
	remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

	remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
	remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

	add_action(
		'woocommerce_before_main_content',
		static function (): void {
			echo '<div class="container shop-layout">';
		},
		10
	);

	add_action(
		'woocommerce_after_main_content',
		static function (): void {
			echo '</div>';
		},
		10
	);
}
add_action( 'init', 'enesdogan_woocommerce_wrappers' );

/**
 * Gift card configuration from theme settings, with safe defaults.
 *
 * @return array{presets:array<int,float>,min:float,max:float,product_id:int}
 */
function enesdogan_giftcard_config(): array {
	$presets = array();
	$min     = 50.0;
	$max     = 2000.0;
	$product = 0;

	if ( function_exists( 'get_field' ) ) {
		$rows = get_field( 'giftcard_presets', 'option' );

		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				$amount = (float) ( $row['giftcard_preset_amount'] ?? 0 );

				if ( $amount > 0 ) {
					$presets[] = $amount;
				}
			}
		}

		$min     = (float) ( get_field( 'giftcard_min', 'option' ) ?: $min );
		$max     = (float) ( get_field( 'giftcard_max', 'option' ) ?: $max );
		$product = (int) get_field( 'giftcard_product', 'option' );

		/*
		 * giftcard_product is a single ACF option shared by every language —
		 * it always holds whichever product ID an editor had selected while
		 * looking at one language's admin (the French product, here), so the
		 * "Buy a gift card" CTA silently sent every language to the same
		 * French product. Swap in the current language's own translation.
		 */
		if ( $product && function_exists( 'pll_get_post' ) ) {
			$translated_product = pll_get_post( $product, enesdogan_current_language() );

			if ( $translated_product ) {
				$product = $translated_product;
			}
		}
	}

	if ( empty( $presets ) ) {
		$presets = array( 100.0, 250.0, 500.0 );
	}

	sort( $presets );

	return array(
		'presets'    => $presets,
		'min'        => $min,
		'max'        => $max,
		'product_id' => $product,
	);
}

/**
 * Whether a product is the gift card product.
 */
function enesdogan_is_giftcard( int $product_id ): bool {
	$config = enesdogan_giftcard_config();

	if ( $config['product_id'] && $config['product_id'] === $product_id ) {
		return true;
	}

	return has_term( 'carte-cadeau', 'product_cat', $product_id );
}

/**
 * The gift card fields shown on the product page.
 */
function enesdogan_giftcard_fields(): void {
	global $product;

	if ( ! $product instanceof WC_Product || ! enesdogan_is_giftcard( $product->get_id() ) ) {
		return;
	}

	$config = enesdogan_giftcard_config();

	?>
	<fieldset class="giftcard-fields">
		<legend class="giftcard-fields__legend"><?php esc_html_e( 'Montant de la carte', 'enesdogan' ); ?></legend>

		<div class="giftcard-amounts">
			<?php foreach ( $config['presets'] as $i => $amount ) : ?>
				<label class="giftcard-amount">
					<input
						type="radio"
						name="enesdogan_amount_choice"
						value="<?php echo esc_attr( (string) $amount ); ?>"
						<?php checked( 0, $i ); ?>
					>
					<span><?php echo esc_html( enesdogan_format_price( $amount ) ); ?></span>
				</label>
			<?php endforeach; ?>

			<label class="giftcard-amount">
				<input type="radio" name="enesdogan_amount_choice" value="custom">
				<span><?php esc_html_e( 'Autre montant', 'enesdogan' ); ?></span>
			</label>
		</div>

		<p class="giftcard-field giftcard-field--custom">
			<label for="enesdogan_amount_custom">
				<?php
				printf(
					/* translators: 1: minimum amount, 2: maximum amount. */
					esc_html__( 'Montant libre (entre %1$s et %2$s)', 'enesdogan' ),
					esc_html( enesdogan_format_price( $config['min'] ) ),
					esc_html( enesdogan_format_price( $config['max'] ) )
				);
				?>
			</label>
			<input
				type="number"
				id="enesdogan_amount_custom"
				name="enesdogan_amount_custom"
				min="<?php echo esc_attr( (string) $config['min'] ); ?>"
				max="<?php echo esc_attr( (string) $config['max'] ); ?>"
				step="10"
				inputmode="numeric"
			>
		</p>

		<p class="giftcard-field">
			<label for="enesdogan_recipient_name"><?php esc_html_e( 'Nom du destinataire', 'enesdogan' ); ?> <span aria-hidden="true">*</span></label>
			<input type="text" id="enesdogan_recipient_name" name="enesdogan_recipient_name" required autocomplete="off">
		</p>

		<p class="giftcard-field">
			<label for="enesdogan_recipient_email"><?php esc_html_e( 'E-mail du destinataire', 'enesdogan' ); ?> <span aria-hidden="true">*</span></label>
			<input type="email" id="enesdogan_recipient_email" name="enesdogan_recipient_email" required autocomplete="off">
		</p>

		<p class="giftcard-field">
			<label for="enesdogan_message"><?php esc_html_e( 'Message personnel (facultatif)', 'enesdogan' ); ?></label>
			<textarea id="enesdogan_message" name="enesdogan_message" rows="4" maxlength="500"></textarea>
		</p>
	</fieldset>
	<?php
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_action( 'woocommerce_before_add_to_cart_button', 'enesdogan_giftcard_fields' );
}

/**
 * Resolve the submitted amount, clamped to the configured range.
 *
 * @return float|WP_Error
 */
function enesdogan_resolve_giftcard_amount( array $source ) {
	$config = enesdogan_giftcard_config();
	$choice = isset( $source['enesdogan_amount_choice'] ) ? sanitize_text_field( wp_unslash( $source['enesdogan_amount_choice'] ) ) : '';

	if ( 'custom' === $choice ) {
		$amount = isset( $source['enesdogan_amount_custom'] ) ? (float) wp_unslash( $source['enesdogan_amount_custom'] ) : 0.0;

		if ( $amount < $config['min'] || $amount > $config['max'] ) {
			return new WP_Error(
				'enesdogan_amount_range',
				sprintf(
					/* translators: 1: minimum amount, 2: maximum amount. */
					__( 'Le montant doit être compris entre %1$s et %2$s.', 'enesdogan' ),
					enesdogan_format_price( $config['min'] ),
					enesdogan_format_price( $config['max'] )
				)
			);
		}

		return $amount;
	}

	$amount = (float) $choice;

	if ( ! in_array( $amount, $config['presets'], true ) ) {
		return new WP_Error( 'enesdogan_amount_invalid', __( 'Veuillez choisir un montant.', 'enesdogan' ) );
	}

	return $amount;
}

/**
 * Validate the gift card fields before the item reaches the cart.
 *
 * @param bool $passed     Whether validation passed so far.
 * @param int  $product_id Product being added.
 * @return bool
 */
function enesdogan_validate_giftcard( $passed, $product_id ) {
	if ( ! enesdogan_is_giftcard( (int) $product_id ) ) {
		return $passed;
	}

	$amount = enesdogan_resolve_giftcard_amount( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Woo handles the add-to-cart nonce.

	if ( is_wp_error( $amount ) ) {
		wc_add_notice( $amount->get_error_message(), 'error' );
		return false;
	}

	$name  = isset( $_POST['enesdogan_recipient_name'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_recipient_name'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$email = isset( $_POST['enesdogan_recipient_email'] ) ? sanitize_email( wp_unslash( $_POST['enesdogan_recipient_email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( '' === $name ) {
		wc_add_notice( __( 'Le nom du destinataire est obligatoire.', 'enesdogan' ), 'error' );
		return false;
	}

	if ( ! is_email( $email ) ) {
		wc_add_notice( __( 'L’e-mail du destinataire n’est pas valide.', 'enesdogan' ), 'error' );
		return false;
	}

	return $passed;
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_filter( 'woocommerce_add_to_cart_validation', 'enesdogan_validate_giftcard', 10, 2 );
}

/**
 * Attach the gift card data to the cart item.
 *
 * @param array $cart_item_data Cart item data.
 * @param int   $product_id     Product ID.
 * @return array
 */
function enesdogan_add_giftcard_cart_data( $cart_item_data, $product_id ) {
	if ( ! enesdogan_is_giftcard( (int) $product_id ) ) {
		return $cart_item_data;
	}

	$amount = enesdogan_resolve_giftcard_amount( $_POST ); // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( is_wp_error( $amount ) ) {
		return $cart_item_data;
	}

	$cart_item_data['enesdogan_giftcard'] = array(
		'amount'          => $amount,
		'recipient_name'  => isset( $_POST['enesdogan_recipient_name'] ) ? sanitize_text_field( wp_unslash( $_POST['enesdogan_recipient_name'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'recipient_email' => isset( $_POST['enesdogan_recipient_email'] ) ? sanitize_email( wp_unslash( $_POST['enesdogan_recipient_email'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
		'message'         => isset( $_POST['enesdogan_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['enesdogan_message'] ) ) : '', // phpcs:ignore WordPress.Security.NonceVerification.Missing
	);

	// Force a distinct cart line per gift card rather than merging quantities.
	$cart_item_data['unique_key'] = md5( (string) wp_json_encode( $cart_item_data['enesdogan_giftcard'] ) . microtime() );

	return $cart_item_data;
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_filter( 'woocommerce_add_cart_item_data', 'enesdogan_add_giftcard_cart_data', 10, 2 );
}

/**
 * Apply the chosen amount as the line price.
 *
 * @param WC_Cart $cart Cart instance.
 */
function enesdogan_apply_giftcard_price( $cart ): void {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	foreach ( $cart->get_cart() as $item ) {
		if ( empty( $item['enesdogan_giftcard']['amount'] ) ) {
			continue;
		}

		$item['data']->set_price( (float) $item['enesdogan_giftcard']['amount'] );
	}
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_action( 'woocommerce_before_calculate_totals', 'enesdogan_apply_giftcard_price', 20 );
}

/**
 * Show the gift card details in the cart and checkout line items.
 *
 * @param array $item_data Displayed item data.
 * @param array $cart_item Cart item.
 * @return array
 */
function enesdogan_display_giftcard_cart_data( $item_data, $cart_item ) {
	if ( empty( $cart_item['enesdogan_giftcard'] ) ) {
		return $item_data;
	}

	$data = $cart_item['enesdogan_giftcard'];

	$item_data[] = array(
		'key'   => __( 'Montant', 'enesdogan' ),
		'value' => enesdogan_format_price( (float) $data['amount'] ),
	);
	$item_data[] = array(
		'key'   => __( 'Destinataire', 'enesdogan' ),
		'value' => $data['recipient_name'],
	);

	if ( '' !== $data['message'] ) {
		$item_data[] = array(
			'key'   => __( 'Message', 'enesdogan' ),
			'value' => $data['message'],
		);
	}

	return $item_data;
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_filter( 'woocommerce_get_item_data', 'enesdogan_display_giftcard_cart_data', 10, 2 );
}

/**
 * Persist the gift card data on the order line item.
 *
 * @param WC_Order_Item_Product $item          Order line item.
 * @param string                $cart_item_key Cart key.
 * @param array                 $values        Cart item values.
 */
function enesdogan_store_giftcard_on_order( $item, $cart_item_key, $values ): void {
	if ( empty( $values['enesdogan_giftcard'] ) ) {
		return;
	}

	$data = $values['enesdogan_giftcard'];

	$item->add_meta_data( __( 'Montant', 'enesdogan' ), enesdogan_format_price( (float) $data['amount'] ), true );
	$item->add_meta_data( __( 'Destinataire', 'enesdogan' ), $data['recipient_name'], true );
	$item->add_meta_data( __( 'E-mail du destinataire', 'enesdogan' ), $data['recipient_email'], true );

	if ( '' !== $data['message'] ) {
		$item->add_meta_data( __( 'Message', 'enesdogan' ), $data['message'], true );
	}

	// Machine-readable copy for any later fulfilment automation.
	$item->add_meta_data( '_enesdogan_giftcard', $data, true );
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_action( 'woocommerce_checkout_create_order_line_item', 'enesdogan_store_giftcard_on_order', 10, 3 );
}

/**
 * A gift card is delivered by e-mail — never ask for a shipping address.
 */
function enesdogan_giftcard_is_virtual(): void {
	// Handled by marking the product virtual in the admin; this guard keeps
	// the cart from requesting shipping if that flag is ever cleared.
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return;
	}

	add_filter( 'woocommerce_cart_needs_shipping', function ( $needs ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			if ( empty( $item['enesdogan_giftcard'] ) ) {
				return $needs;
			}
		}

		return false;
	} );
}
if ( ! enesdogan_giftcard_plugin_active() ) {
	add_action( 'wp', 'enesdogan_giftcard_is_virtual' );
}

/**
 * Translate the official plugin's purchase-form strings.
 *
 * WC_GC ships no fr/tr/es .mo files, so its own text domain falls back to the
 * raw English source on every non-English storefront — "To", "From",
 * "Delivery Date" sitting untranslated on an otherwise fully localised French
 * checkout. Filtering its specific textdomain here is cheaper than shipping
 * and maintaining full .mo files for four strings.
 */
function enesdogan_translate_giftcard_strings( string $translated, string $text, string $domain ): string {
	if ( 'woocommerce-gift-cards' !== $domain ) {
		return $translated;
	}

	$lang = ( function_exists( 'pll_current_language' ) ? pll_current_language() : '' ) ?: 'fr';

	$strings = array(
		'fr' => array(
			'To'                                                       => 'Destinataire',
			'From'                                                     => 'De la part de',
			'Message'                                                  => 'Message',
			'Delivery Date'                                            => 'Date de livraison',
			'Now'                                                      => 'Maintenant',
			'Enter your name.'                                         => 'Entrez votre nom.',
			'Add your message (optional).'                             => 'Ajoutez votre message (facultatif).',
			'Enter gift card recipient emails, separated by comma (%s)' => 'Entrez les e-mails des destinataires, séparés par une virgule (%s)',
			// The "gift card received" email — the actual recipient's touchpoint.
			'Hooray!'                                                  => 'Bonne nouvelle !',
			'Thanks for shopping with us.'                             => 'Merci pour votre confiance.',
			// Cart: apply-a-code form and the applied-card summary.
			'Have a gift card?'                                        => 'Vous avez une carte cadeau ?',
			'Enter your code&hellip;'                                  => 'Entrez votre code…',
			'Apply'                                                    => 'Appliquer',
			'Total'                                                    => 'Total',
			'(before gift cards)'                                      => '(avant carte cadeau)',
			'Gift Card'                                                => 'Carte cadeau',
			'Code:'                                                    => 'Code :',
			'Remaining Balance:'                                       => 'Solde restant :',
			'Remove'                                                   => 'Retirer',
			'pending orders'                                           => 'commandes en attente',
			'Gift Cards Balance'                                       => 'Solde des cartes cadeaux',
			// My Account → Gift Cards tab.
			'Your Balance'                                             => 'Votre solde',
			'Add a gift card?'                                         => 'Ajouter une carte cadeau ?',
			'Add to your account'                                      => 'Ajouter à mon compte',
			'Active Gift Cards'                                        => 'Cartes cadeaux actives',
			'Date'                                                     => 'Date',
			'Code'                                                     => 'Code',
			'Available Balance'                                        => 'Solde disponible',
			'Expires'                                                  => 'Expire le',
			'Never'                                                    => 'Jamais',
			'You have no active gift cards at the moment'              => 'Vous n\'avez aucune carte cadeau active pour le moment',
			'Activity'                                                 => 'Activité',
			'Description'                                              => 'Description',
			'Amount'                                                   => 'Montant',
			'No activity recorded just yet'                            => 'Aucune activité enregistrée pour le moment',
		),
		'tr' => array(
			'To'                                                       => 'Alıcı',
			'From'                                                     => 'Gönderen',
			'Message'                                                  => 'Mesaj',
			'Delivery Date'                                            => 'Teslim Tarihi',
			'Now'                                                      => 'Şimdi',
			'Enter your name.'                                         => 'Adınızı girin.',
			'Add your message (optional).'                             => 'Mesajınızı ekleyin (isteğe bağlı).',
			'Enter gift card recipient emails, separated by comma (%s)' => 'Alıcıların e-posta adreslerini virgülle ayırarak girin (%s)',
			'Hooray!'                                                  => 'Harika haber!',
			'Thanks for shopping with us.'                             => 'Bizi tercih ettiğiniz için teşekkürler.',
			'Have a gift card?'                                        => 'Hediye kartınız mı var?',
			'Enter your code&hellip;'                                  => 'Kodunuzu girin…',
			'Apply'                                                    => 'Uygula',
			'Total'                                                    => 'Toplam',
			'(before gift cards)'                                      => '(hediye kartından önce)',
			'Gift Card'                                                => 'Hediye kartı',
			'Code:'                                                    => 'Kod:',
			'Remaining Balance:'                                       => 'Kalan bakiye:',
			'Remove'                                                   => 'Kaldır',
			'pending orders'                                           => 'bekleyen siparişler',
			'Gift Cards Balance'                                       => 'Hediye kartı bakiyesi',
			'Your Balance'                                             => 'Bakiyeniz',
			'Add a gift card?'                                         => 'Hediye kartı ekleyin',
			'Add to your account'                                      => 'Hesabıma ekle',
			'Active Gift Cards'                                        => 'Aktif hediye kartları',
			'Date'                                                     => 'Tarih',
			'Code'                                                     => 'Kod',
			'Available Balance'                                        => 'Kullanılabilir bakiye',
			'Expires'                                                  => 'Son kullanma',
			'Never'                                                    => 'Süresiz',
			'You have no active gift cards at the moment'              => 'Şu anda aktif hediye kartınız yok',
			'Activity'                                                 => 'Hareketler',
			'Description'                                              => 'Açıklama',
			'Amount'                                                   => 'Tutar',
			'No activity recorded just yet'                            => 'Henüz kayıtlı bir hareket yok',
		),
		'es' => array(
			'To'                                                       => 'Para',
			'From'                                                     => 'De parte de',
			'Message'                                                  => 'Mensaje',
			'Delivery Date'                                            => 'Fecha de entrega',
			'Now'                                                      => 'Ahora',
			'Enter your name.'                                         => 'Introduce tu nombre.',
			'Add your message (optional).'                             => 'Añade tu mensaje (opcional).',
			'Enter gift card recipient emails, separated by comma (%s)' => 'Introduce los correos de los destinatarios, separados por comas (%s)',
			'Hooray!'                                                  => '¡Buenas noticias!',
			'Thanks for shopping with us.'                             => 'Gracias por confiar en nosotros.',
			'Have a gift card?'                                        => '¿Tienes una tarjeta regalo?',
			'Enter your code&hellip;'                                  => 'Introduce tu código…',
			'Apply'                                                    => 'Aplicar',
			'Total'                                                    => 'Total',
			'(before gift cards)'                                      => '(antes de la tarjeta regalo)',
			'Gift Card'                                                => 'Tarjeta regalo',
			'Code:'                                                    => 'Código:',
			'Remaining Balance:'                                       => 'Saldo restante:',
			'Remove'                                                   => 'Eliminar',
			'pending orders'                                           => 'pedidos pendientes',
			'Gift Cards Balance'                                       => 'Saldo de tarjetas regalo',
			'Your Balance'                                             => 'Tu saldo',
			'Add a gift card?'                                         => '¿Añadir una tarjeta regalo?',
			'Add to your account'                                      => 'Añadir a mi cuenta',
			'Active Gift Cards'                                        => 'Tarjetas regalo activas',
			'Date'                                                     => 'Fecha',
			'Code'                                                     => 'Código',
			'Available Balance'                                        => 'Saldo disponible',
			'Expires'                                                  => 'Caduca',
			'Never'                                                    => 'Nunca',
			'You have no active gift cards at the moment'              => 'No tienes tarjetas regalo activas por el momento',
			'Activity'                                                 => 'Actividad',
			'Description'                                              => 'Descripción',
			'Amount'                                                   => 'Importe',
			'No activity recorded just yet'                            => 'Aún no hay actividad registrada',
		),
	);

	return $strings[ $lang ][ $text ] ?? $translated;
}
add_filter( 'gettext_woocommerce-gift-cards', 'enesdogan_translate_giftcard_strings', 10, 3 );

/**
 * Translate the official plugin's context-qualified strings (esc_html_x()).
 *
 * The "gift card received" email — the one the recipient actually opens —
 * builds its amount/redeem/expiry copy with esc_html_x(), which fires
 * gettext_with_context rather than plain gettext. Same missing-.mo problem
 * as enesdogan_translate_giftcard_strings() above, different hook.
 */
function enesdogan_translate_giftcard_strings_with_context( string $translated, string $text, string $context, string $domain ): string {
	if ( 'woocommerce-gift-cards' !== $domain || 'Email gift card received' !== $context ) {
		return $translated;
	}

	$lang = ( function_exists( 'pll_current_language' ) ? pll_current_language() : '' ) ?: 'fr';

	$strings = array(
		'fr' => array(
			'Amount %s'                  => 'Montant %s',
			'Code: %s'                   => 'Code : %s',
			'Expires on %s'               => 'Expire le %s',
			'Amount'                      => 'Montant',
			'Remaining amount'            => 'Solde restant',
			'Add to your Account'         => 'Ajouter à mon compte',
			'or'                          => 'ou',
			'Use this code at checkout'   => 'Utilisez ce code lors du paiement',
			'Shop Now'                    => 'Découvrir',
		),
		'tr' => array(
			'Amount %s'                  => 'Tutar %s',
			'Code: %s'                   => 'Kod: %s',
			'Expires on %s'               => 'Son kullanma tarihi: %s',
			'Amount'                      => 'Tutar',
			'Remaining amount'            => 'Kalan bakiye',
			'Add to your Account'         => 'Hesabıma ekle',
			'or'                          => 'veya',
			'Use this code at checkout'   => 'Ödeme sırasında bu kodu kullanın',
			'Shop Now'                    => 'Keşfet',
		),
		'es' => array(
			'Amount %s'                  => 'Importe %s',
			'Code: %s'                   => 'Código: %s',
			'Expires on %s'               => 'Caduca el %s',
			'Amount'                      => 'Importe',
			'Remaining amount'            => 'Saldo restante',
			'Add to your Account'         => 'Añadir a mi cuenta',
			'or'                          => 'o',
			'Use this code at checkout'   => 'Usa este código al pagar',
			'Shop Now'                    => 'Descubrir',
		),
	);

	return $strings[ $lang ][ $text ] ?? $translated;
}
add_filter( 'gettext_with_context_woocommerce-gift-cards', 'enesdogan_translate_giftcard_strings_with_context', 10, 4 );

/**
 * Keep "related products" within the viewer's language.
 *
 * WC_Product_Data_Store_CPT::get_related_products() runs a direct SQL query
 * against wp_posts/wp_postmeta, bypassing WP_Query entirely — so it's outside
 * Polylang's usual 'lang' query-var filtering, and every language edition of
 * a booking product (same category, same price bracket) was equally eligible
 * to show up as "related" on any other language's product page.
 *
 * @param array<int,int> $related_ids
 */
function enesdogan_filter_related_products_by_language( array $related_ids ): array {
	if ( ! function_exists( 'pll_get_post_language' ) ) {
		return $related_ids;
	}

	$current_lang = enesdogan_current_language();

	return array_values(
		array_filter(
			$related_ids,
			static function ( $id ) use ( $current_lang ) {
				return pll_get_post_language( (int) $id ) === $current_lang;
			}
		)
	);
}
add_filter( 'woocommerce_related_products', 'enesdogan_filter_related_products_by_language' );

/**
 * Merged reservation + contact view on every booking-type product page.
 *
 * Wraps the native gallery + summary (title, WC Bookings calendar, add-to-
 * cart) in a "particulier" panel alongside a contact form, with a
 * particulier/entreprise toggle above it (see template-parts/contact/toggle
 * and business-panel). Scoped to `is_type('booking')` so it only touches the
 * five service reservation products (couple, proposal, engagement, family,
 * Pack Parisien) — quote-based services (wedding, elopement) and the gift
 * card product are untouched.
 *
 * Deliberately hooks around the native gallery/summary markup instead of
 * replacing it: WC Bookings' date/time picker JS binds to that exact DOM,
 * and re-templating it risks breaking the calendar.
 */
function enesdogan_is_booking_product(): bool {
	global $product;
	return $product instanceof WC_Product && $product->is_type( 'booking' );
}

function enesdogan_merged_reservation_open(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	get_template_part( 'template-parts/contact/toggle' );
	echo '<div class="audience-panel merged-reservation" id="panel-particulier" role="tabpanel" aria-labelledby="tab-particulier">';
}
add_action( 'woocommerce_before_single_product', 'enesdogan_merged_reservation_open', 5 );

/**
 * Column heading for the left (booking) side — sits above the gallery,
 * giving the two-column split a visible header instead of the gallery just
 * starting cold. Mirrored on the right by the heading inside
 * enesdogan_merged_reservation_contact_column() below.
 */
function enesdogan_merged_reservation_left_heading(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	?>
	<div class="merged-reservation__col-heading merged-reservation__col-heading--left">
		<span><?php esc_html_e( 'Réservation', 'enesdogan' ); ?></span>
		<span class="merged-reservation__col-heading-note"><?php esc_html_e( 'Réservez votre séance ci-dessous', 'enesdogan' ); ?></span>
		<span class="merged-reservation__or" aria-hidden="true"><?php esc_html_e( 'OU', 'enesdogan' ); ?></span>
	</div>
	<?php
}
add_action( 'woocommerce_before_single_product_summary', 'enesdogan_merged_reservation_left_heading', 5 );

/**
 * "Rezervasyon Seçenekleri" / "Options de réservation" — small label set,
 * same rationale as enesdogan_package_picker_legend() below.
 */
function enesdogan_reservation_options_heading(): string {
	$labels = array(
		'fr' => 'Options de réservation',
		'en' => 'Booking options',
		'tr' => 'Rezervasyon seçenekleri',
		'es' => 'Opciones de reserva',
	);
	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';
	return $labels[ $lang ] ?? $labels['fr'];
}

/**
 * Package tiers and paid add-ons apply equally whether the visitor books
 * straight from the calendar or sends a message through the contact form
 * (both read the same enesdogan_package / enesdogan_addons cookie — see
 * enesdogan_merged_reservation_extras() below) so they live in a shared
 * block above both columns, not tucked inside either one. Hooked one
 * priority before enesdogan_merged_reservation_left_heading so it renders
 * first, as the grid's own full-width row (see 13-shop.css).
 */
function enesdogan_merged_reservation_options(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}

	global $product;
	$packages               = enesdogan_get_packages_for_product( $product->get_id() );
	$addons                 = enesdogan_get_addons_for_product( $product->get_id() );
	$selected_package_index = isset( $_GET['package'] ) ? absint( $_GET['package'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only default selection, no state change.

	if ( empty( $packages ) && empty( $addons ) ) {
		return;
	}
	?>
	<div class="merged-reservation__options">
		<div class="merged-reservation__col-heading">
			<?php echo esc_html( enesdogan_reservation_options_heading() ); ?>
		</div>

		<?php if ( ! empty( $packages ) ) : ?>
			<fieldset class="merged-reservation__packages">
				<legend><?php echo esc_html( enesdogan_package_picker_legend() ); ?></legend>
				<?php foreach ( $packages as $package ) : ?>
					<label class="merged-reservation__package">
						<input
							type="radio"
							name="enesdogan_package"
							value="<?php echo esc_attr( (string) $package['index'] ); ?>"
							data-price-label="<?php echo esc_attr( $package['label'] ); ?>"
							<?php checked( $selected_package_index, $package['index'] ); ?>
						>
						<span class="merged-reservation__package-name"><?php echo esc_html( $package['name'] ); ?></span>
						<span class="merged-reservation__package-price"><?php echo esc_html( $package['label'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</fieldset>
		<?php endif; ?>

		<?php if ( ! empty( $addons ) ) : ?>
			<fieldset class="merged-reservation__addons">
				<legend><?php esc_html_e( 'Options', 'enesdogan' ); ?></legend>
				<?php foreach ( $addons as $addon ) : ?>
					<label class="merged-reservation__addon">
						<input
							type="checkbox"
							name="enesdogan_addons[]"
							value="<?php echo esc_attr( $addon['key'] ); ?>"
							data-price="<?php echo esc_attr( (string) $addon['price'] ); ?>"
						>
						<span class="merged-reservation__addon-name"><?php echo esc_html( $addon['name'] ); ?></span>
						<span class="merged-reservation__addon-price"><?php echo esc_html( $addon['label'] ); ?></span>
					</label>
				<?php endforeach; ?>
				<p class="merged-reservation__addons-total" data-addons-total-wrap hidden>
					<?php esc_html_e( 'Options sélectionnées (réglées après la séance)', 'enesdogan' ); ?>:
					<span data-addons-total>0 €</span>
				</p>
			</fieldset>
		<?php endif; ?>
	</div>
	<?php
}
add_action( 'woocommerce_before_single_product_summary', 'enesdogan_merged_reservation_options', 4 );

function enesdogan_merged_reservation_contact_column(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	?>
	<div class="merged-reservation__contact">
		<div class="merged-reservation__col-heading">
			<?php esc_html_e( 'Formulaire de contact', 'enesdogan' ); ?>
			<span class="merged-reservation__col-heading-note"><?php esc_html_e( 'Réponse sous 24h', 'enesdogan' ); ?></span>
		</div>
		<p class="merged-reservation__scroll-prompt">
			<a href="#merged-reservation-form">
				<?php esc_html_e( 'Réserver tout de suite : faites défiler la page', 'enesdogan' ); ?>
				<svg width="12" height="28" viewBox="0 0 12 28" aria-hidden="true" focusable="false">
					<path d="M6 1v26m0 0l-5.5-5.5M6 27l5.5-5.5" fill="none" stroke="currentColor" stroke-width="1"/>
				</svg>
			</a>
		</p>
		<?php enesdogan_merged_reservation_extras(); ?>
		<?php get_template_part( 'template-parts/contact/form' ); ?>
	</div>
	<?php
}
add_action( 'woocommerce_after_single_product_summary', 'enesdogan_merged_reservation_contact_column', 1 );

function enesdogan_merged_reservation_close(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	echo '</div>'; // .audience-panel#panel-particulier
	echo '<div class="container">';
	get_template_part( 'template-parts/contact/business-panel' );
	echo '</div>';
}
add_action( 'woocommerce_after_single_product', 'enesdogan_merged_reservation_close', 5 );

/**
 * Anchor point for the mobile "scroll to reserve" prompt, and the grid slots
 * for gallery / summary / contact column (see 13-shop.css).
 */
function enesdogan_merged_reservation_form_anchor(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	echo '<span id="merged-reservation-form" class="merged-reservation__anchor" aria-hidden="true"></span>';
}
add_action( 'woocommerce_single_product_summary', 'enesdogan_merged_reservation_form_anchor', 4 );

/**
 * Cancellation-policy note and paid add-on checkboxes on every booking
 * product page.
 *
 * The add-ons (extra outfit, film session, prints, express delivery — one set
 * per service) already existed as marketing copy on each service's hub page
 * (svc_addons_0-3 ACF fields), never as something a client could actually
 * select at booking time. Reversed here via each hub page's own `booking_url`
 * field, which already points at this exact product — no new field to keep
 * in sync by hand.
 */
function enesdogan_find_hub_page_for_product( int $product_id ): int {
	$permalink = get_permalink( $product_id );
	if ( ! $permalink ) {
		return 0;
	}
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'posts_per_page' => 1,
			'post_status'    => 'publish',
			'meta_key'       => 'booking_url',
			'meta_value'     => $permalink,
			'fields'         => 'ids',
		)
	);
	return $pages ? (int) $pages[0] : 0;
}

/**
 * Booking products are priced at a flat €100 reservation deposit, not the
 * real package price — shown alone (e.g. on the related-products grid,
 * which has no room for the explanatory note the single product page
 * carries), "100 €" reads as the full price of a wedding-proposal shoot,
 * which is misleading. Show the real starting price from the linked
 * service page instead, with the deposit spelled out alongside it.
 */
function enesdogan_booking_price_html( string $price_html, $product ): string {
	if ( ! $product instanceof WC_Product || ! $product->is_type( 'booking' ) ) {
		return $price_html;
	}

	$hub_id = enesdogan_find_hub_page_for_product( $product->get_id() );
	if ( ! $hub_id ) {
		return $price_html;
	}

	$packages = enesdogan_get_packages_for_product( $product->get_id() );

	if ( ! empty( $packages ) ) {
		$by_index = array();
		foreach ( $packages as $package_row ) {
			$by_index[ $package_row['index'] ] = $package_row;
		}
		$selected_index = isset( $_GET['package'] ) ? absint( $_GET['package'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only display default, no state change.
		$package        = $by_index[ $selected_index ] ?? $packages[0];
		$from_html      = esc_html( $package['label'] );
	} else {
		$starting_price = (float) get_field( 'starting_price', $hub_id );
		if ( $starting_price <= 0 ) {
			return $price_html;
		}
		$from_html = sprintf(
			/* translators: %s: formatted starting price, e.g. "390 €". */
			__( 'À partir de %s', 'enesdogan' ),
			wc_price( $starting_price )
		);
	}

	return sprintf(
		'<span class="booking-price__from" data-booking-price-from>%s</span> <span class="booking-price__deposit-note">%s</span>',
		$from_html,
		sprintf(
			/* translators: %s: formatted deposit amount, e.g. "100 €". */
			__( '(arrhes de %s à la réservation)', 'enesdogan' ),
			wc_price( (float) $product->get_price() )
		)
	);
}
add_filter( 'woocommerce_get_price_html', 'enesdogan_booking_price_html', 10, 2 );

/**
 * Package tiers (e.g. "Bir saat / İki saat") already existed as marketing
 * copy on the hub page (svc_packages_0-n ACF fields) but were never
 * selectable at booking time. Mirrors enesdogan_get_addons_for_product()
 * below. Only returns tiers when there are 2+ — a single tier is not a
 * choice, so no picker is shown and the product behaves as before.
 *
 * @return array<int,array{index:int,name:string,label:string,price:float}>
 */
function enesdogan_get_packages_for_product( int $product_id ): array {
	$hub_id = enesdogan_find_hub_page_for_product( $product_id );
	if ( ! $hub_id ) {
		return array();
	}

	$rows = get_field( 'svc_packages', $hub_id );
	if ( ! is_array( $rows ) || count( $rows ) < 2 ) {
		return array();
	}

	$out = array();
	foreach ( $rows as $index => $row ) {
		$name  = trim( (string) ( $row['package_name'] ?? '' ) );
		$label = trim( (string) ( $row['package_price'] ?? '' ) );

		if ( '' === $name || '' === $label ) {
			continue;
		}

		preg_match( '/[\d]+(?:[.,]\d+)?/', $label, $matches );
		$price = isset( $matches[0] ) ? (float) str_replace( ',', '.', $matches[0] ) : 0.0;

		$out[] = array(
			'index' => $index,
			'name'  => $name,
			'label' => $label,
			'price' => $price,
		);
	}

	return count( $out ) > 1 ? $out : array();
}

/**
 * "Options" / "Ek hizmetler" / "Package" — small label set kept here rather
 * than in .po files since those need a full theme rebuild to regenerate,
 * which isn't available on this deploy path (see inc/woocommerce.php's
 * other inline label arrays, e.g. the Express Checkout pay button).
 */
function enesdogan_package_picker_legend(): string {
	$labels = array(
		'fr' => 'Formule',
		'en' => 'Package',
		'tr' => 'Paket',
		'es' => 'Paquete',
	);
	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';
	return $labels[ $lang ] ?? $labels['fr'];
}

/**
 * @return array<int,array{key:string,name:string,price:float,label:string}>
 */
function enesdogan_get_addons_for_product( int $product_id ): array {
	$hub_id = enesdogan_find_hub_page_for_product( $product_id );
	if ( ! $hub_id ) {
		return array();
	}

	$rows = get_field( 'svc_addons', $hub_id );
	if ( ! is_array( $rows ) ) {
		return array();
	}

	$out = array();
	foreach ( $rows as $index => $row ) {
		$name  = trim( (string) ( $row['addon_name'] ?? '' ) );
		$label = trim( (string) ( $row['addon_price'] ?? '' ) );

		if ( '' === $name || '' === $label ) {
			continue;
		}

		preg_match( '/[\d]+(?:[.,]\d+)?/', $label, $matches );
		$price = isset( $matches[0] ) ? (float) str_replace( ',', '.', $matches[0] ) : 0.0;

		if ( $price <= 0 ) {
			continue;
		}

		$out[] = array(
			'key'   => 'addon_' . $index,
			'name'  => $name,
			'price' => $price,
			'label' => $label,
		);
	}

	return $out;
}

function enesdogan_merged_reservation_extras(): void {
	if ( ! enesdogan_is_booking_product() ) {
		return;
	}
	?>
	<p class="merged-reservation__deposit-note">
		<?php esc_html_e( 'Le montant ci-dessus correspond aux arrhes de réservation (100 €). Le solde restant, options incluses, est réglé après la séance, en espèces ou par carte.', 'enesdogan' ); ?>
	</p>

	<p class="merged-reservation__cancellation-note">
		* <?php esc_html_e( 'Annulation gratuite jusqu’à 14 jours avant la séance. Passé ce délai, les arrhes de 100 € restent acquises.', 'enesdogan' ); ?>
	</p>
	<?php
}
/*
 * Called directly from enesdogan_merged_reservation_contact_column() above,
 * not hooked on its own. WC Bookings mounts a React app that owns the whole
 * .summary column and re-renders it on every date/time selection — anything
 * placed there via a WooCommerce hook (before_add_to_cart_button, even
 * before_add_to_cart_form) gets wiped the moment a date is picked, checked
 * state and all. The contact column is a plain PHP-rendered sibling React
 * never touches, so the add-ons live there instead; nothing about them needs
 * to be inside <form class="cart"> since selection travels to the server via
 * a cookie (see enesdogan_add_addons_to_cart_item), not form fields.
 */

/**
 * Capture the selected add-ons at add-to-cart time, priced against the
 * server-side list (never trusting the client's data-price attributes), and
 * apply the total to the cart item's price so it flows through cart, checkout
 * and the order as normal WooCommerce line-item pricing.
 */
function enesdogan_add_addons_to_cart_item( array $cart_item_data, int $product_id ): array {
	/*
	 * WooCommerce Bookings adds to cart through its own `add_booking_to_cart`
	 * AJAX endpoint (a GET request carrying only date/product_id/security),
	 * not a normal form POST — so $_POST never carries these checkboxes for a
	 * booking product. A cookie survives that request regardless (browsers
	 * send it on every request to the origin), which a plain POST-based
	 * fallback below also covers for any non-booking product that reaches
	 * this filter through a standard add-to-cart form submit.
	 */
	$raw = '';
	if ( ! empty( $_POST['enesdogan_addons'] ) && is_array( $_POST['enesdogan_addons'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- add-to-cart already goes through WooCommerce's own nonce.
		$raw = implode( ',', wp_unslash( (array) $_POST['enesdogan_addons'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	} elseif ( ! empty( $_COOKIE['enesdogan_addons'] ) ) {
		$raw = (string) wp_unslash( $_COOKIE['enesdogan_addons'] );
	}

	if ( '' === $raw ) {
		return $cart_item_data;
	}

	$available = array();
	foreach ( enesdogan_get_addons_for_product( $product_id ) as $addon ) {
		$available[ $addon['key'] ] = $addon;
	}
	$selected    = array_map( 'sanitize_text_field', explode( ',', $raw ) );
	$chosen      = array();
	$extra_price = 0.0;

	foreach ( $selected as $key ) {
		if ( isset( $available[ $key ] ) ) {
			$chosen[]     = $available[ $key ];
			$extra_price += $available[ $key ]['price'];
		}
	}

	if ( ! empty( $chosen ) ) {
		$cart_item_data['enesdogan_addons']       = $chosen;
		$cart_item_data['enesdogan_addons_price'] = $extra_price;
	}

	// Consumed — clear it so it can't leak onto an unrelated later purchase.
	if ( ! empty( $_COOKIE['enesdogan_addons'] ) ) {
		unset( $_COOKIE['enesdogan_addons'] );
		setcookie( 'enesdogan_addons', '', time() - HOUR_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN );
	}

	return $cart_item_data;
}
add_filter( 'woocommerce_add_cart_item_data', 'enesdogan_add_addons_to_cart_item', 10, 2 );

/**
 * Same cookie/POST capture as enesdogan_add_addons_to_cart_item() above, for
 * the single selected package tier (radio, not checkboxes).
 */
function enesdogan_add_package_to_cart_item( array $cart_item_data, int $product_id ): array {
	$raw = '';
	if ( isset( $_POST['enesdogan_package'] ) && '' !== $_POST['enesdogan_package'] ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing -- add-to-cart already goes through WooCommerce's own nonce.
		$raw = sanitize_text_field( wp_unslash( $_POST['enesdogan_package'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	} elseif ( ! empty( $_COOKIE['enesdogan_package'] ) ) {
		$raw = sanitize_text_field( wp_unslash( $_COOKIE['enesdogan_package'] ) );
	}

	if ( '' === $raw ) {
		return $cart_item_data;
	}

	$packages_by_index = array();
	foreach ( enesdogan_get_packages_for_product( $product_id ) as $package ) {
		$packages_by_index[ $package['index'] ] = $package;
	}
	$index = absint( $raw );

	if ( isset( $packages_by_index[ $index ] ) ) {
		$cart_item_data['enesdogan_package'] = $packages_by_index[ $index ];
	}

	if ( ! empty( $_COOKIE['enesdogan_package'] ) ) {
		unset( $_COOKIE['enesdogan_package'] );
		setcookie( 'enesdogan_package', '', time() - HOUR_IN_SECONDS, COOKIEPATH ?: '/', COOKIE_DOMAIN );
	}

	return $cart_item_data;
}
add_filter( 'woocommerce_add_cart_item_data', 'enesdogan_add_package_to_cart_item', 10, 2 );

/*
 * Add-ons are never charged online: the product price is a flat €100
 * booking deposit regardless of package or selected options, and everything
 * else (base package + add-ons) is settled in person on the day of the
 * session. Selection is still captured (see enesdogan_add_addons_to_cart_item
 * above and enesdogan_display_addons_in_cart/enesdogan_save_addons_to_order_item
 * below) purely so the photographer sees what was chosen, but it never
 * touches the cart item's price.
 */

function enesdogan_display_addons_in_cart( array $item_data, array $cart_item ): array {
	if ( ! empty( $cart_item['enesdogan_addons'] ) ) {
		foreach ( $cart_item['enesdogan_addons'] as $addon ) {
			$item_data[] = array(
				'name'  => $addon['name'],
				'value' => $addon['label'],
			);
		}
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'enesdogan_display_addons_in_cart', 10, 2 );

function enesdogan_display_package_in_cart( array $item_data, array $cart_item ): array {
	if ( ! empty( $cart_item['enesdogan_package'] ) ) {
		$item_data[] = array(
			'name'  => enesdogan_package_picker_legend(),
			'value' => $cart_item['enesdogan_package']['name'],
		);
	}
	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'enesdogan_display_package_in_cart', 10, 2 );

/**
 * The cart/checkout line for a booking product only ever shows the flat €100
 * deposit — correct as the amount actually charged, but on its own it reads
 * as the full price of the shoot. `enesdogan_booking_price_html()` above
 * already spells out the real starting price and deposit on the product
 * page itself; this carries the same information onto the cart, checkout,
 * and order confirmation, where it was otherwise missing entirely.
 *
 * Three separate, plainly-labelled lines rather than one sentence — a first
 * version tried to say all of this in a single line ("from X (package from
 * Y, add-ons not included)") and Enes found it confusing in Turkish: "bu
 * cümle çok anlamı karışık, sadeleştir." Balance, package total, and
 * today's deposit, each on its own line, plus one line stating the deposit
 * is deducted from the total — nothing left to parse.
 *
 * @return array<int,array{name:string,value:string}>
 */
function enesdogan_booking_balance_lines( WC_Product $product, ?array $cart_item = null ): array {
	if ( ! $product->is_type( 'booking' ) ) {
		return array();
	}

	$hub_id = enesdogan_find_hub_page_for_product( $product->get_id() );
	if ( ! $hub_id ) {
		return array();
	}

	$starting_price = ! empty( $cart_item['enesdogan_package']['price'] )
		? (float) $cart_item['enesdogan_package']['price']
		: (float) get_field( 'starting_price', $hub_id );

	if ( $starting_price <= 0 ) {
		return array();
	}

	$deposit = (float) $product->get_price();
	$balance = max( 0, $starting_price - $deposit );

	$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

	$labels = array(
		'fr' => array(
			'balance' => 'Solde à régler après la séance',
			'total'   => 'Prix total du forfait',
			'deposit' => 'Arrhes réglées aujourd’hui',
			'note'    => 'Les arrhes réglées seront déduites du prix total.',
		),
		'en' => array(
			'balance' => 'Balance due after the session',
			'total'   => 'Total package price',
			'deposit' => 'Deposit paid today',
			'note'    => 'The deposit paid will be deducted from the total price.',
		),
		'tr' => array(
			'balance' => 'Çekimden sonra ödenecek bakiye',
			'total'   => 'Paket toplam fiyatı',
			'deposit' => 'Bugün ödenecek kapora',
			'note'    => 'Ödenen kapora toplam fiyattan düşülecektir.',
		),
		'es' => array(
			'balance' => 'Saldo a pagar después de la sesión',
			'total'   => 'Precio total del paquete',
			'deposit' => 'Depósito pagado hoy',
			'note'    => 'El depósito pagado se descontará del precio total.',
		),
	);

	$t = $labels[ $lang ] ?? $labels['fr'];

	return array(
		array( 'name' => $t['balance'], 'value' => wc_price( $balance ) ),
		array( 'name' => $t['total'], 'value' => wc_price( $starting_price ) ),
		array( 'name' => $t['deposit'], 'value' => wc_price( $deposit ) ),
		array( 'name' => $t['note'], 'value' => '' ),
	);
}

function enesdogan_display_booking_balance_in_cart( array $item_data, array $cart_item ): array {
	$product = $cart_item['data'] ?? null;

	if ( $product instanceof WC_Product ) {
		$item_data = array_merge( $item_data, enesdogan_booking_balance_lines( $product, $cart_item ) );
	}

	return $item_data;
}
add_filter( 'woocommerce_get_item_data', 'enesdogan_display_booking_balance_in_cart', 10, 2 );

/**
 * Same balance line, saved onto the order item so it survives onto the
 * order-confirmation page, admin order screen, and order emails.
 */
function enesdogan_save_booking_balance_to_order_item( WC_Order_Item_Product $item, string $cart_item_key, array $values ): void {
	$product = $values['data'] ?? null;

	if ( ! $product instanceof WC_Product ) {
		return;
	}

	foreach ( enesdogan_booking_balance_lines( $product, $values ) as $line ) {
		$item->add_meta_data( $line['name'], $line['value'] );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'enesdogan_save_booking_balance_to_order_item', 10, 3 );

/**
 * Carry the same add-on line items onto the order at checkout, so they're
 * still visible on the order confirmation and in admin after the cart empties.
 */
function enesdogan_save_addons_to_order_item( WC_Order_Item_Product $item, string $cart_item_key, array $values ): void {
	if ( ! empty( $values['enesdogan_addons'] ) ) {
		foreach ( $values['enesdogan_addons'] as $addon ) {
			$item->add_meta_data( $addon['name'], $addon['label'] );
		}
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'enesdogan_save_addons_to_order_item', 10, 3 );

function enesdogan_save_package_to_order_item( WC_Order_Item_Product $item, string $cart_item_key, array $values ): void {
	if ( ! empty( $values['enesdogan_package'] ) ) {
		$item->add_meta_data( enesdogan_package_picker_legend(), $values['enesdogan_package']['name'] );
	}
}
add_action( 'woocommerce_checkout_create_order_line_item', 'enesdogan_save_package_to_order_item', 10, 3 );

/**
 * The "Description" and "Informations complémentaires" tab panels each print
 * their own <h2> matching the tab's own label, directly under it — remove the
 * redundant heading, the tab button already says the same thing.
 */
add_filter( 'woocommerce_product_description_heading', '__return_empty_string' );
add_filter( 'woocommerce_product_additional_information_heading', '__return_empty_string' );

/**
 * WooCommerce enqueues its whole front-end stack (jQuery, blockui, js-cookie,
 * add-to-cart, cart-fragments) on every page, including pure content pages
 * that render no shop UI at all — no add-to-cart button, no mini cart, no
 * product. On those pages jQuery is the site's only render-blocking script,
 * and the theme's own bundle is vanilla, so nothing else needs it.
 *
 * Deferring jQuery instead was tried and reverted: LiteSpeed externalises
 * inline scripts into optimised bundles that run before a deferred jQuery,
 * which throws "jQuery is not defined". Dropping the scripts on pages that
 * never use them sidesteps the ordering problem instead of fighting it.
 *
 * sourcebuster-js and wc-order-attribution stay: neither touches jQuery, and
 * they have to run on landing pages to record where a customer came from
 * before they ever reach the cart.
 */
function enesdogan_needs_woo_assets(): bool {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}

	if ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) {
		return true;
	}

	if ( function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url() ) {
		return true;
	}

	$post = get_post();

	if ( ! $post instanceof WP_Post ) {
		return false;
	}

	$content = (string) $post->post_content;

	foreach ( array( 'products', 'product', 'product_page', 'add_to_cart', 'woocommerce_cart', 'woocommerce_checkout', 'woocommerce_my_account' ) as $shortcode ) {
		if ( has_shortcode( $content, $shortcode ) ) {
			return true;
		}
	}

	return false !== strpos( $content, 'wp:woocommerce/' );
}

/**
 * Drop WooCommerce's jQuery-dependent scripts where no shop UI is rendered,
 * then jQuery itself once nothing enqueued still depends on it.
 */
function enesdogan_dequeue_woo_assets(): void {
	if ( is_admin() || enesdogan_needs_woo_assets() ) {
		return;
	}

	foreach ( array( 'woocommerce', 'wc-add-to-cart', 'wc-cart-fragments', 'wc-jquery-blockui', 'wc-js-cookie', 'wc-gc-main', 'googlesitekit-events-provider-woocommerce' ) as $handle ) {
		wp_dequeue_script( $handle );
	}

	wp_dequeue_script( 'jquery' );
	wp_dequeue_script( 'jquery-core' );
	wp_dequeue_script( 'jquery-migrate' );
}
add_action( 'wp_enqueue_scripts', 'enesdogan_dequeue_woo_assets', 9999 );

/**
 * Phone and Instagram are how the photographer actually follows up on a
 * booking (matches the contact form, which asks for both) — checkout left
 * phone optional and never asked for Instagram at all. Both are required
 * now, and Instagram is saved as `_billing_instagram` (the generic
 * `billing_`-prefixed fallback in WC_Checkout::create_order() stores any
 * such field with no matching setter automatically, no extra save hook
 * needed).
 */
function enesdogan_checkout_fields( array $fields ): array {
	if ( isset( $fields['billing']['billing_phone'] ) ) {
		$fields['billing']['billing_phone']['required'] = true;
	}

	$fields['billing']['billing_instagram'] = array(
		'type'        => 'text',
		'label'       => __( 'Instagram', 'enesdogan' ),
		'placeholder' => '@pseudo',
		'required'    => true,
		'class'       => array( 'form-row-wide' ),
		'priority'    => 25,
	);

	return $fields;
}
add_filter( 'woocommerce_checkout_fields', 'enesdogan_checkout_fields' );

/**
 * Show the Instagram handle wherever the rest of the billing details show:
 * the admin order screen and the customer-facing order-received/emails.
 */
function enesdogan_display_instagram_field( WC_Order $order ): void {
	$instagram = $order->get_meta( '_billing_instagram' );

	if ( '' !== $instagram ) {
		printf( '<p><strong>%s:</strong> %s</p>', esc_html__( 'Instagram', 'enesdogan' ), esc_html( $instagram ) );
	}
}
add_action( 'woocommerce_admin_order_data_after_billing_address', 'enesdogan_display_instagram_field' );
add_action( 'woocommerce_order_details_after_customer_details', 'enesdogan_display_instagram_field' );

/**
 * Same spam-folder reminder as the contact form (see
 * enesdogan_email_reassurance_note() in inc/contact-form.php), repeated on
 * the order-received page — the moment right after checkout is exactly when
 * a customer is waiting on a reply and won't think to check spam.
 */
function enesdogan_thankyou_reassurance_note( int $order_id ): void {
	if ( ! $order_id || ! function_exists( 'enesdogan_email_reassurance_note' ) ) {
		return;
	}

	printf( '<p class="woocommerce-thankyou-reassurance">%s</p>', esc_html( enesdogan_email_reassurance_note() ) );
}
add_action( 'woocommerce_thankyou', 'enesdogan_thankyou_reassurance_note', 20 );

/**
 * The entire Stripe payment box (card fields AND the Express Checkout
 * Apple Pay/Google Pay/Link button) must never appear until the customer
 * has filled in every required billing field. Print the hiding CSS in
 * <head> so there's no flash of the payment box before JS can act, then
 * reveal a "Pay" button once the required fields are filled; only clicking
 * that button reveals the payment box itself.
 */
function enesdogan_hide_payment_box_css(): void {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() ) {
		return;
	}
	echo '<style>
		form.checkout{display:flex;flex-direction:column;}
		form.checkout>.col2-set{order:1;}
		form.checkout>#enesdogan-reveal-payment{order:2;}
		form.checkout>#order_review_heading{order:3;}
		form.checkout>#order_review{order:4;}
		form.checkout>#wc-stripe-express-checkout-element,
		form.checkout>#wc-stripe-express-checkout-button-separator{order:5;}
		#payment{display:none;}
	</style>';
}
add_action( 'wp_head', 'enesdogan_hide_payment_box_css' );

/**
 * Gate the payment box behind required fields + an explicit "Pay" click.
 * Applies to card fields and the Stripe Express Checkout (Apple Pay/Google
 * Pay/Link) button alike, since both live inside the same #payment box.
 */
function enesdogan_gate_express_checkout(): void {
	if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() ) {
		return;
	}

	$pay_button_label = 'Ödeme Yap';
	if ( function_exists( 'pll_current_language' ) ) {
		$labels = array(
			'en' => 'Proceed to Payment',
			'fr' => 'Procéder au paiement',
			'es' => 'Proceder al pago',
			'tr' => 'Ödeme Yap',
		);
		$lang = pll_current_language( 'slug' );
		if ( isset( $labels[ $lang ] ) ) {
			$pay_button_label = $labels[ $lang ];
		}
	}
	?>
	<script>
	( function( $ ) {
		var requiredFieldIds = [ 'billing_email', 'billing_first_name', 'billing_last_name', 'billing_phone', 'billing_instagram' ];
		var revealed = false;

		function allRequiredFieldsFilled() {
			return requiredFieldIds.every( function( id ) {
				var el = document.getElementById( id );
				return !! ( el && el.value && el.value.trim().length > 0 );
			} );
		}

		function hidePaymentArea() {
			var payment = document.getElementById( 'payment' );
			if ( payment ) {
				payment.style.display = 'none';
			}
			var ece = document.getElementById( 'wc-stripe-express-checkout-element' );
			if ( ece ) {
				ece.style.display = 'none';
			}
			var separator = document.getElementById( 'wc-stripe-express-checkout-button-separator' );
			if ( separator ) {
				separator.style.display = 'none';
			}
		}

		function showPaymentArea() {
			var payment = document.getElementById( 'payment' );
			if ( payment ) {
				payment.style.display = 'block';
			}
			var ece = document.getElementById( 'wc-stripe-express-checkout-element' );
			if ( ece ) {
				ece.style.display = '';
			}
			var separator = document.getElementById( 'wc-stripe-express-checkout-button-separator' );
			if ( separator ) {
				separator.style.display = '';
			}
		}

		function getPayButton() {
			return document.getElementById( 'enesdogan-reveal-payment' );
		}

		function createPayButton() {
			if ( getPayButton() ) {
				return;
			}
			// #order_review_heading sits outside #order_review, so it survives
			// WooCommerce's AJAX refresh of the order review / payment box.
			var heading = document.getElementById( 'order_review_heading' );
			if ( ! heading || ! heading.parentElement ) {
				return;
			}
			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.id = 'enesdogan-reveal-payment';
			btn.className = 'button alt enesdogan-reveal-payment';
			btn.textContent = <?php echo wp_json_encode( $pay_button_label ); ?>;
			btn.style.display = 'none';
			btn.addEventListener( 'click', function() {
				revealed = true;
				showPaymentArea();
				btn.style.display = 'none';
				var payment = document.getElementById( 'payment' );
				if ( payment && payment.scrollIntoView ) {
					payment.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				}
			} );
			heading.parentElement.insertBefore( btn, heading );
		}

		function applyGate() {
			createPayButton();
			var btn = getPayButton();
			if ( ! btn ) {
				return;
			}
			if ( revealed ) {
				showPaymentArea();
				btn.style.display = 'none';
				return;
			}
			hidePaymentArea();
			btn.style.display = allRequiredFieldsFilled() ? '' : 'none';
		}

		function bindFieldListeners() {
			requiredFieldIds.forEach( function( id ) {
				var el = document.getElementById( id );
				if ( el && ! el.dataset.enesdoganGateBound ) {
					el.addEventListener( 'input', applyGate );
					el.addEventListener( 'change', applyGate );
					el.dataset.enesdoganGateBound = '1';
				}
			} );
		}

		function init() {
			createPayButton();
			bindFieldListeners();
			applyGate();
		}

		init();

		// The Express Checkout (Apple Pay/Google Pay/Link) button is inserted by
		// Stripe's own JS asynchronously, sometime after #payment already exists,
		// so a one-off check misses it. Watch the whole form and re-apply the
		// gate whenever anything changes — this also covers WooCommerce's AJAX
		// refresh of #order_review (address/coupon changes), which would
		// otherwise silently re-show the payment box.
		var form = document.querySelector( 'form.checkout' );
		if ( form ) {
			var observer = new MutationObserver( function() {
				bindFieldListeners();
				applyGate();
			} );
			observer.observe( form, { childList: true, subtree: true } );
		}

		$( document.body ).on( 'updated_checkout', function() {
			setTimeout( function() {
				bindFieldListeners();
				applyGate();
			}, 300 );
		} );
	} )( jQuery );
	</script>
	<?php
}
add_action( 'wp_footer', 'enesdogan_gate_express_checkout', 100 );

/**
 * The gift card amount attribute is stored once, in French, for all four
 * languages; show its label in the visitor's language.
 */
add_filter(
	'woocommerce_attribute_label',
	static function ( $label, $name ) {
		return 'pa_montant' === $name && ! is_admin() ? __( 'Montant', 'enesdogan' ) : $label;
	},
	10,
	2
);
