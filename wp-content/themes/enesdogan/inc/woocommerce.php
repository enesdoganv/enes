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
