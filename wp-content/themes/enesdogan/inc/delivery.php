<?php
/**
 * Client photo delivery.
 *
 * A private, token-linked page for handing full-resolution galleries to
 * clients after a shoot. Files never touch the media library — they are
 * saved straight to a per-delivery uploads subfolder via wp_handle_upload(),
 * so Smush (which only ever processes attachments) never re-encodes them.
 * A small on-page preview copy is generated separately for fast loading;
 * the "Télécharger" buttons always point at the untouched original.
 *
 * Each delivery gets a random, unguessable slug (its only access control —
 * there is no login) and expires after ENESDOGAN_DELIVERY_TTL_DAYS days, at
 * which point a daily cron job deletes the files from disk.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

const ENESDOGAN_DELIVERY_TYPE       = 'enesdogan_delivery';
const ENESDOGAN_DELIVERY_TTL_DAYS   = 7;
const ENESDOGAN_DELIVERY_UPLOAD_ACT = 'enesdogan_delivery_upload';
const ENESDOGAN_DELIVERY_UPLOAD_RAW_ACT = 'enesdogan_delivery_upload_raw';
const ENESDOGAN_DELIVERY_DELETE_ACT = 'enesdogan_delivery_delete_file';
const ENESDOGAN_DELIVERY_ZIP_ACT    = 'enesdogan_delivery_zip';
const ENESDOGAN_DELIVERY_ZIP_MAX    = 20;
const ENESDOGAN_DELIVERY_REORDER_ACT = 'enesdogan_delivery_reorder';
const ENESDOGAN_DELIVERY_CRON_HOOK  = 'enesdogan_delivery_cleanup';

/**
 * Register the delivery post type.
 *
 * Public and rewrite-enabled — the page must be reachable at
 * /livraison/{token}/ without logging in — but excluded from search and
 * given its own noindex directive (see enesdogan_delivery_robots()) since
 * it is a private hand-off page, not content meant to be found.
 */
function enesdogan_register_delivery_type(): void {
	register_post_type(
		ENESDOGAN_DELIVERY_TYPE,
		array(
			'labels'              => array(
				'name'          => 'Livraisons',
				'singular_name' => 'Livraison',
				'menu_name'     => 'Livraisons',
				'add_new_item'  => 'Ajouter une livraison',
				'edit_item'     => 'Modifier la livraison',
				'new_item'      => 'Nouvelle livraison',
				'view_item'     => 'Voir la livraison',
				'search_items'  => 'Rechercher une livraison',
				'not_found'     => 'Aucune livraison',
			),
			'public'              => true,
			'publicly_queryable'  => true,
			'exclude_from_search' => true,
			'has_archive'         => false,
			'rewrite'             => array(
				'slug'       => 'livraison',
				'with_front' => false,
			),
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_icon'           => 'dashicons-download',
			'menu_position'       => 25,
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'supports'            => array( 'title' ),
		)
	);
}
add_action( 'init', 'enesdogan_register_delivery_type' );

/**
 * Never let a delivery page appear in search engines.
 *
 * @param array<string,bool> $robots Robots directives.
 * @return array<string,bool>
 */
function enesdogan_delivery_robots( array $robots ): array {
	if ( is_singular( ENESDOGAN_DELIVERY_TYPE ) ) {
		$robots['noindex']  = true;
		$robots['nofollow'] = true;
		unset( $robots['index'], $robots['follow'] );
	}
	return $robots;
}
add_filter( 'wp_robots', 'enesdogan_delivery_robots', 20 );

/**
 * Absolute path to a delivery's file directory.
 */
function enesdogan_delivery_dir( string $token ): string {
	$upload_dir = wp_upload_dir();
	return trailingslashit( $upload_dir['basedir'] ) . 'deliveries/' . $token;
}

/**
 * Public URL to a delivery's file directory.
 */
function enesdogan_delivery_url( string $token ): string {
	$upload_dir = wp_upload_dir();
	return trailingslashit( $upload_dir['baseurl'] ) . 'deliveries/' . $token;
}

/**
 * Generate a random, URL-safe token.
 */
function enesdogan_delivery_generate_token(): string {
	return strtolower( substr( bin2hex( random_bytes( 8 ) ), 0, 16 ) );
}

/**
 * The stored photos for a delivery.
 *
 * Not a bare `(array)` cast: `get_post_meta( ..., true )` returns `''` when
 * the key has never been set, and `(array) ''` is `['']` — a one-item array
 * with a falsy entry — not an empty one.
 *
 * Each entry is `['file' => original filename, 'preview' => preview
 * filename]` rather than a single filename for both: WP_Image_Editor::save()
 * can silently change the extension (a global `image_editor_output_format`
 * filter — likely Smush's — converts previews to WebP regardless of the
 * original's format), so the preview's actual saved name has to be tracked
 * separately instead of assumed to match the original.
 *
 * @return array<int,array{file:string,preview:string}>
 */
function enesdogan_delivery_files( int $post_id ): array {
	$files = get_post_meta( $post_id, 'delivery_files', true );
	return is_array( $files ) ? $files : array();
}

/**
 * Pixel size of a stored preview, so the gallery can reserve its space.
 *
 * @return array{0:int,1:int}|null
 */
function enesdogan_delivery_preview_size( string $token, string $preview ): ?array {
	$size = @getimagesize( enesdogan_delivery_dir( $token ) . '/previews/' . $preview ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	return $size ? array( (int) $size[0], (int) $size[1] ) : null;
}

/**
 * URL of the full-screen cover image for a delivery page.
 *
 * Uses the photo picked in wp-admin, else the first landscape photo, else
 * the first photo. The 900px previews are too soft at full screen and the
 * originals too heavy, so a 2400px copy is made from the original the first
 * time the page is viewed and reused afterwards.
 *
 * @param array<int,array{file:string,preview:string}> $files
 */
function enesdogan_delivery_cover_url( int $post_id, string $token, array $files ): string {
	$dir    = enesdogan_delivery_dir( $token );
	$chosen = (string) get_post_meta( $post_id, 'delivery_cover', true );
	$entry  = null;

	foreach ( $files as $candidate ) {
		if ( '' !== $chosen && $chosen === ( $candidate['file'] ?? '' ) ) {
			$entry = $candidate;
			break;
		}
	}

	if ( null === $entry ) {
		foreach ( $files as $candidate ) {
			$size = enesdogan_delivery_preview_size( $token, (string) ( $candidate['preview'] ?? $candidate['file'] ?? '' ) );
			if ( $size && $size[0] > $size[1] ) {
				$entry = $candidate;
				break;
			}
		}
	}

	$entry   = $entry ?? $files[0];
	$file    = (string) ( $entry['file'] ?? '' );
	$preview = (string) ( $entry['preview'] ?? $file );
	$stem    = 'cover-' . pathinfo( $file, PATHINFO_FILENAME );
	$cover   = $stem . '.jpg';

	// The output-format filter may have saved it as .webp: match any extension.
	$existing = glob( $dir . '/previews/' . $stem . '.*' );
	if ( $existing ) {
		$cover = basename( $existing[0] );
	} elseif ( file_exists( $dir . '/originals/' . $file ) ) {
		$editor = wp_get_image_editor( $dir . '/originals/' . $file );
		if ( ! is_wp_error( $editor ) ) {
			$editor->resize( 2400, 2400, false );
			$editor->set_quality( 82 );
			$saved = $editor->save( $dir . '/previews/' . $cover );
			if ( ! is_wp_error( $saved ) ) {
				$cover = basename( (string) $saved['file'] );
			}
		}
	}

	$name = file_exists( $dir . '/previews/' . $cover ) ? $cover : $preview;
	return enesdogan_delivery_url( $token ) . '/previews/' . rawurlencode( $name );
}

/**
 * On first save: assign the token slug, expiry date, and referral coupon.
 *
 * All three are generated once and then left alone — re-saving the post in
 * wp-admin must never reset a link a client already has.
 */
function enesdogan_delivery_on_save( int $post_id, WP_Post $post ): void {
	if ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) {
		return;
	}

	/*
	 * WordPress silently creates an `auto-draft` post the instant the "Add
	 * New" screen loads, before anyone types a title or clicks Publish —
	 * `save_post` fires for that too. Generating a token, expiry, and a real
	 * WooCommerce coupon at that point would burn a coupon and a slug for
	 * every screen visit, published or not.
	 */
	if ( 'auto-draft' === $post->post_status ) {
		return;
	}

	if ( ENESDOGAN_DELIVERY_TYPE !== $post->post_type ) {
		return;
	}

	/*
	 * Rank Math renders its own robots meta tag on real front-end requests
	 * (a hook that never fires under `wp eval`, which is why this has to be
	 * the per-post meta it reads rather than a core `wp_robots` filter alone
	 * — the latter gets silently overwritten once Rank Math's frontend class
	 * runs). This mirrors what checking "No Index" in its post editor panel
	 * would store.
	 */
	update_post_meta( $post_id, 'rank_math_robots', array( 'noindex', 'nofollow' ) );

	if ( isset( $_POST['enesdogan_delivery_lang_nonce'], $_POST['enesdogan_delivery_lang'] )
		&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['enesdogan_delivery_lang_nonce'] ) ), 'enesdogan_delivery_lang' . $post_id )
	) {
		$enesdogan_lang = sanitize_text_field( wp_unslash( $_POST['enesdogan_delivery_lang'] ) );
		update_post_meta( $post_id, 'delivery_lang', in_array( $enesdogan_lang, array( 'fr', 'en' ), true ) ? $enesdogan_lang : 'fr' );

		if ( isset( $_POST['enesdogan_delivery_cover'] ) ) {
			update_post_meta( $post_id, 'delivery_cover', sanitize_file_name( wp_unslash( $_POST['enesdogan_delivery_cover'] ) ) );
		}
	}

	$token = get_post_meta( $post_id, 'delivery_token', true );

	if ( '' === $token ) {
		$token = enesdogan_delivery_generate_token();
		update_post_meta( $post_id, 'delivery_token', $token );

		remove_action( 'save_post', 'enesdogan_delivery_on_save', 10 );
		wp_update_post(
			array(
				'ID'        => $post_id,
				'post_name' => $token,
			)
		);
		add_action( 'save_post', 'enesdogan_delivery_on_save', 10, 2 );
	}

	if ( '' === get_post_meta( $post_id, 'delivery_expires_at', true ) ) {
		update_post_meta( $post_id, 'delivery_expires_at', time() + ENESDOGAN_DELIVERY_TTL_DAYS * DAY_IN_SECONDS );
	}

	if ( class_exists( 'WC_Coupon' ) && '' === get_post_meta( $post_id, 'delivery_coupon_code', true ) ) {
		$code = enesdogan_delivery_create_coupon( $post->post_title );
		if ( '' !== $code ) {
			update_post_meta( $post_id, 'delivery_coupon_code', $code );
		}
	}
}
add_action( 'save_post', 'enesdogan_delivery_on_save', 10, 2 );

/**
 * Create a one-time, 10%-off referral coupon tied to a client's name.
 *
 * The code embeds the client's first name so a redeemed order can be traced
 * back to who referred it — useful for a "thank you" later, per the client's
 * own request, without building a separate attribution system.
 */
function enesdogan_delivery_create_coupon( string $client_name ): string {
	$first_name = trim( (string) strtok( remove_accents( $client_name ), ' ' ) );
	$slug       = strtoupper( preg_replace( '/[^A-Za-z]/', '', $first_name ) ?? '' );

	if ( '' === $slug ) {
		$slug = 'AMI';
	}

	$code = '';
	for ( $enesdogan_i = 0; $enesdogan_i < 5; $enesdogan_i++ ) {
		$candidate = 'MERCI-' . $slug . '-' . strtoupper( substr( bin2hex( random_bytes( 2 ) ), 0, 4 ) );
		if ( 0 === wc_get_coupon_id_by_code( $candidate ) ) {
			$code = $candidate;
			break;
		}
	}

	if ( '' === $code ) {
		return '';
	}

	$coupon = new WC_Coupon();
	$coupon->set_code( $code );
	$coupon->set_discount_type( 'percent' );
	$coupon->set_amount( 10 );
	$coupon->set_individual_use( true );
	$coupon->set_usage_limit( 1 );
	$coupon->set_date_expires( time() + 6 * MONTH_IN_SECONDS );
	/* translators: %s: client's name. */
	$coupon->set_description( sprintf( __( 'Code de parrainage offert par %s.', 'enesdogan' ), $client_name ) );
	$coupon->save();

	return $coupon->get_code();
}

/**
 * Admin meta box: upload originals, list what's already there.
 */
function enesdogan_delivery_meta_boxes(): void {
	add_meta_box(
		'enesdogan_delivery_files',
		'Photos et lien',
		'enesdogan_delivery_render_meta_box',
		ENESDOGAN_DELIVERY_TYPE,
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'enesdogan_delivery_meta_boxes' );

/**
 * Render the meta box.
 */
function enesdogan_delivery_render_meta_box( WP_Post $post ): void {
	$token   = (string) get_post_meta( $post->ID, 'delivery_token', true );
	$expires = (int) get_post_meta( $post->ID, 'delivery_expires_at', true );
	$coupon  = (string) get_post_meta( $post->ID, 'delivery_coupon_code', true );
	$files   = enesdogan_delivery_files( $post->ID );

	if ( '' === $token ) {
		echo '<p>' . esc_html__( 'Enregistrez une première fois pour générer le lien.', 'enesdogan' ) . '</p>';
		return;
	}

	$link = home_url( '/livraison/' . $token . '/' );
	?>
	<p>
		<strong><?php esc_html_e( 'Lien à envoyer au client :', 'enesdogan' ); ?></strong><br>
		<input type="text" readonly value="<?php echo esc_url( $link ); ?>" style="width:100%;max-width:520px;" onclick="this.select();">
	</p>
	<p>
		<strong><?php esc_html_e( 'Expire le :', 'enesdogan' ); ?></strong>
		<?php echo esc_html( wp_date( 'd/m/Y à H:i', $expires ) ); ?>
	</p>
	<p>
		<?php $enesdogan_current_lang = get_post_meta( $post->ID, 'delivery_lang', true ) ?: 'fr'; ?>
		<?php wp_nonce_field( 'enesdogan_delivery_lang' . $post->ID, 'enesdogan_delivery_lang_nonce' ); ?>
		<strong>Langue de la page client :</strong><br>
		<label style="margin-right:16px;"><input type="radio" name="enesdogan_delivery_lang" value="fr" <?php checked( $enesdogan_current_lang, 'fr' ); ?>> FranÃ§ais</label>
		<label><input type="radio" name="enesdogan_delivery_lang" value="en" <?php checked( $enesdogan_current_lang, 'en' ); ?>> English</label>
	</p>
	<?php if ( '' !== $coupon ) : ?>
		<p><strong><?php esc_html_e( 'Code de parrainage :', 'enesdogan' ); ?></strong> <?php echo esc_html( $coupon ); ?> (-10 %, usage unique, valable 6 mois)</p>
	<?php endif; ?>

	<hr>

	<h4><?php esc_html_e( 'Photos', 'enesdogan' ); ?></h4>
	<?php if ( empty( $files ) ) : ?>
		<p><?php esc_html_e( 'Aucune photo pour l’instant.', 'enesdogan' ); ?></p>
	<?php else : ?>
		<p><?php echo esc_html( sprintf( /* translators: %d: number of photos. */ __( '%d photo(s) en ligne.', 'enesdogan' ), count( $files ) ) ); ?></p>
		<?php wp_nonce_field( ENESDOGAN_DELIVERY_REORDER_ACT . $post->ID, 'enesdogan_delivery_reorder_nonce' ); ?>
		<p style="color:#666;font-size:12px;">Glissez-déposez les photos pour changer l’ordre affiché au client. Cochez « Couverture » sous la photo à afficher en plein écran en haut de la page (sinon : la première photo horizontale), puis cliquez sur « Mettre à jour ».</p>
		<?php $enesdogan_cover_choice = (string) get_post_meta( $post->ID, 'delivery_cover', true ); ?>
		<ul id="enesdogan-delivery-sortable" data-post-id="<?php echo esc_attr( (string) $post->ID ); ?>" style="display:flex;flex-wrap:wrap;gap:8px;list-style:none;padding:0;">
			<?php foreach ( $files as $enesdogan_entry ) : ?>
				<?php
				$enesdogan_file     = (string) ( $enesdogan_entry['file'] ?? '' );
				$enesdogan_preview  = enesdogan_delivery_url( $token ) . '/previews/' . rawurlencode( (string) ( $enesdogan_entry['preview'] ?? $enesdogan_file ) );
				$enesdogan_delete   = wp_nonce_url(
					add_query_arg(
						array(
							'action'  => ENESDOGAN_DELIVERY_DELETE_ACT,
							'post_id' => $post->ID,
							'file'    => $enesdogan_file,
						),
						admin_url( 'admin-post.php' )
					),
					ENESDOGAN_DELIVERY_DELETE_ACT . $enesdogan_file
				);
				?>
				<li draggable="true" data-file="<?php echo esc_attr( $enesdogan_file ); ?>" style="text-align:center;cursor:grab;">
					<img src="<?php echo esc_url( $enesdogan_preview ); ?>" alt="" style="width:90px;height:90px;object-fit:cover;display:block;pointer-events:none;">
					<label style="display:block;font-size:11px;"><input type="radio" name="enesdogan_delivery_cover" value="<?php echo esc_attr( $enesdogan_file ); ?>" <?php checked( $enesdogan_cover_choice, $enesdogan_file ); ?>> Couverture</label>
					<a href="<?php echo esc_url( $enesdogan_delete ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Supprimer cette photo ?', 'enesdogan' ) ); ?>');" style="font-size:11px;color:#a12b21;">
						<?php esc_html_e( 'Supprimer', 'enesdogan' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>

<script>
( function () {
	var list = document.getElementById( 'enesdogan-delivery-sortable' );
	if ( ! list ) {
		return;
	}
	var dragged = null;

	list.addEventListener( 'dragstart', function ( e ) {
		dragged = e.target.closest( 'li' );
		e.dataTransfer.effectAllowed = 'move';
	} );

	list.addEventListener( 'dragover', function ( e ) {
		e.preventDefault();
		var over = e.target.closest( 'li' );
		if ( ! over || over === dragged || ! dragged ) {
			return;
		}
		var rect = over.getBoundingClientRect();
		var before = ( e.clientX - rect.left ) < rect.width / 2;
		list.insertBefore( dragged, before ? over : over.nextSibling );
	} );

	list.addEventListener( 'dragend', function () {
		if ( ! dragged ) {
			return;
		}
		dragged = null;

		var order = Array.prototype.map.call( list.querySelectorAll( 'li' ), function ( li ) {
			return li.getAttribute( 'data-file' );
		} );

		var nonceField = document.getElementById( 'enesdogan_delivery_reorder_nonce' );
		// URL-encoded, not FormData: the host firewall rejects multipart POSTs.
		var body = new URLSearchParams();
		body.append( 'action', 'enesdogan_delivery_reorder' );
		body.append( 'post_id', list.getAttribute( 'data-post-id' ) );
		body.append( 'enesdogan_delivery_reorder_nonce', nonceField ? nonceField.value : '' );
		order.forEach( function ( file ) {
			body.append( 'order[]', file );
		} );

		fetch( ajaxurl.replace( 'admin-ajax.php', 'admin-post.php' ), {
			method: 'POST',
			credentials: 'same-origin',
			body: body,
		} );
	} );
} )();
</script>
<?php endif; ?>

<?php
/*
 * Deliberately not a <form>: this meta box renders inside WordPress's own
	 * #post edit form, and HTML forms cannot nest. An inner <form> here gets
	 * silently broken by the browser's parser — its submit button ends up
	 * triggering the outer post-edit form instead, which is what was causing
	 * "Ajouter ces photos" to behave like a stray Publish/Update click. The
	 * upload runs over fetch() instead, entirely outside the DOM form tree.
	 */
	?>
	<div id="enesdogan-delivery-uploader" data-post-id="<?php echo esc_attr( (string) $post->ID ); ?>">
		<?php wp_nonce_field( ENESDOGAN_DELIVERY_UPLOAD_ACT . $post->ID, 'enesdogan_delivery_nonce' ); ?>
		<p>
			<input type="file" id="enesdogan-delivery-files" accept="image/jpeg,image/png,image/webp" multiple>
		</p>
		<p>
			<button type="button" class="button button-primary" id="enesdogan-delivery-upload-btn"><?php esc_html_e( 'Ajouter ces photos', 'enesdogan' ); ?></button>
			<span id="enesdogan-delivery-upload-status"></span>
		</p>
	</div>
	<?php
}

/**
 * Load the uploader script only on this post type's edit screen.
 */
function enesdogan_delivery_admin_assets( string $hook ): void {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = get_current_screen();
	if ( ! $screen || ENESDOGAN_DELIVERY_TYPE !== $screen->post_type ) {
		return;
	}

	// File time, not ENESDOGAN_VERSION: the theme version never changes, so a
	// fixed uploader would otherwise stay stuck behind the browser cache.
	wp_enqueue_script(
		'enesdogan-delivery-admin',
		ENESDOGAN_URI . '/assets/js/admin/delivery-upload.js',
		array(),
		(string) filemtime( ENESDOGAN_DIR . '/assets/js/admin/delivery-upload.js' ),
		true
	);
	wp_localize_script(
		'enesdogan-delivery-admin',
		'enesdoganDeliveryUpload',
		array(
			'url'      => admin_url( 'admin-ajax.php' ),
			'action'   => ENESDOGAN_DELIVERY_UPLOAD_RAW_ACT,
			'uploading' => __( 'Envoi en cours…', 'enesdogan' ),
			'progress'  => 'Envoi %1$d / %2$d…',
			'done'      => __( 'Ajouté.', 'enesdogan' ),
			'error'     => __( 'Échec de l’envoi. Réessayez.', 'enesdogan' ),
			'failed'    => 'Non envoyées (réessayez juste celles-ci) :',
			'partial'   => '%1$d / %2$d photos ajoutées. Rechargez la page pour les voir.',
		)
	);
}
add_action( 'admin_enqueue_scripts', 'enesdogan_delivery_admin_assets' );

/**
 * Handle the upload form.
 *
 * Bypasses the media library entirely: wp_handle_upload() with a temporary
 * `upload_dir` filter moves each file straight into
 * uploads/deliveries/{token}/originals/, so no attachment post is ever
 * created and Smush never sees these images. A resized copy is generated
 * separately, purely so the on-page grid doesn't load full-resolution
 * files just to show a thumbnail.
 */
function enesdogan_delivery_handle_upload(): void {
	if ( ! isset( $_POST['post_id'] ) ) {
		wp_die( esc_html__( 'Requête invalide.', 'enesdogan' ) );
	}

	$post_id = (int) $_POST['post_id'];

	if (
		! isset( $_POST['enesdogan_delivery_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['enesdogan_delivery_nonce'] ) ), ENESDOGAN_DELIVERY_UPLOAD_ACT . $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		wp_die( esc_html__( 'Action non autorisée.', 'enesdogan' ) );
	}

	$token = (string) get_post_meta( $post_id, 'delivery_token', true );

	if ( '' === $token || empty( $_FILES['delivery_files'] ) ) {
		wp_send_json_error();
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$dir           = enesdogan_delivery_dir( $token );
	$originals_dir = $dir . '/originals';
	$previews_dir  = $dir . '/previews';
	wp_mkdir_p( $originals_dir );
	wp_mkdir_p( $previews_dir );

	if ( ! file_exists( $originals_dir . '/.htaccess' ) ) {
		file_put_contents( $originals_dir . '/.htaccess', "Options -Indexes\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}
	if ( ! file_exists( $previews_dir . '/.htaccess' ) ) {
		file_put_contents( $previews_dir . '/.htaccess', "Options -Indexes\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
	}

	$existing = enesdogan_delivery_files( $post_id );

	// Route wp_handle_upload() to our own subfolder for the duration of this loop.
	$redirect_dir = static function ( array $dirs ) use ( $originals_dir ): array {
		$dirs['path']   = $originals_dir;
		$dirs['url']    = '';
		$dirs['subdir'] = '';
		return $dirs;
	};
	add_filter( 'upload_dir', $redirect_dir );

	$count = is_countable( $_FILES['delivery_files']['name'] ) ? count( $_FILES['delivery_files']['name'] ) : 0;

	for ( $enesdogan_i = 0; $enesdogan_i < $count; $enesdogan_i++ ) {
		if ( UPLOAD_ERR_OK !== $_FILES['delivery_files']['error'][ $enesdogan_i ] ) {
			continue;
		}

		$file = array(
			'name'     => sanitize_file_name( $_FILES['delivery_files']['name'][ $enesdogan_i ] ),
			'type'     => $_FILES['delivery_files']['type'][ $enesdogan_i ],
			'tmp_name' => $_FILES['delivery_files']['tmp_name'][ $enesdogan_i ],
			'error'    => $_FILES['delivery_files']['error'][ $enesdogan_i ],
			'size'     => $_FILES['delivery_files']['size'][ $enesdogan_i ],
		);

		$moved = wp_handle_upload( $file, array( 'test_form' => false, 'mimes' => array(
			'jpg|jpeg' => 'image/jpeg',
			'png'      => 'image/png',
			'webp'     => 'image/webp',
		) ) );

		if ( isset( $moved['error'] ) ) {
			continue;
		}

		$filename = basename( (string) $moved['file'] );
		$preview  = $filename;

		$editor = wp_get_image_editor( $moved['file'] );
		if ( ! is_wp_error( $editor ) ) {
			$editor->resize( 900, 900, false );
			$saved = $editor->save( $previews_dir . '/' . $filename );
			if ( ! is_wp_error( $saved ) && ! empty( $saved['file'] ) ) {
				$preview = basename( (string) $saved['file'] );
			}
		}

		$existing[] = array(
			'file'    => $filename,
			'preview' => $preview,
		);
	}

	remove_filter( 'upload_dir', $redirect_dir );

	update_post_meta( $post_id, 'delivery_files', array_values( $existing ) );

	// Called via fetch(), not a page navigation — the JS reloads on success.
	wp_send_json_success();
}
add_action( 'admin_post_' . ENESDOGAN_DELIVERY_UPLOAD_ACT, 'enesdogan_delivery_handle_upload' );

/**
 * Receive one photo as the raw request body.
 *
 * Since at least 2026-10-22 the host's firewall answers 403 to every
 * multipart/form-data POST on the site — even an empty one to the homepage —
 * so enesdogan_delivery_handle_upload() above is never reached. A raw body
 * goes through (tested up to 60 MB). The uploader therefore sends one photo
 * per request, one after the other, with the post ID, nonce and file name in
 * the query string. One file per request also removes the old failure when
 * more than a handful of photos went up in a single POST.
 */
function enesdogan_delivery_handle_upload_raw(): void {
	$post_id = isset( $_GET['post_id'] ) ? (int) $_GET['post_id'] : 0;
	$nonce   = isset( $_GET['nonce'] ) ? sanitize_text_field( wp_unslash( $_GET['nonce'] ) ) : '';

	if ( ! $post_id || ! wp_verify_nonce( $nonce, ENESDOGAN_DELIVERY_UPLOAD_ACT . $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		wp_send_json_error( array( 'message' => 'auth' ), 403 );
	}

	$token = (string) get_post_meta( $post_id, 'delivery_token', true );

	if ( '' === $token ) {
		wp_send_json_error( array( 'message' => 'token' ), 400 );
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$name = isset( $_GET['name'] ) ? sanitize_file_name( wp_unslash( $_GET['name'] ) ) : '';
	$tmp  = wp_tempnam( $name );

	// Streamed to disk, never held in memory: originals can be 30+ MB.
	$in   = fopen( 'php://input', 'rb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	$out  = fopen( $tmp, 'wb' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	$size = ( $in && $out ) ? (int) stream_copy_to_stream( $in, $out ) : 0;

	if ( $in ) {
		fclose( $in ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}
	if ( $out ) {
		fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}

	if ( $size < 1 || '' === $name ) {
		wp_delete_file( $tmp );
		wp_send_json_error( array( 'message' => 'empty' ), 400 );
	}

	$dir           = enesdogan_delivery_dir( $token );
	$originals_dir = $dir . '/originals';
	$previews_dir  = $dir . '/previews';
	wp_mkdir_p( $originals_dir );
	wp_mkdir_p( $previews_dir );

	foreach ( array( $originals_dir, $previews_dir ) as $enesdogan_sub ) {
		if ( ! file_exists( $enesdogan_sub . '/.htaccess' ) ) {
			file_put_contents( $enesdogan_sub . '/.htaccess', "Options -Indexes\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents
		}
	}

	$redirect_dir = static function ( array $dirs ) use ( $originals_dir ): array {
		$dirs['path']   = $originals_dir;
		$dirs['url']    = '';
		$dirs['subdir'] = '';
		return $dirs;
	};
	add_filter( 'upload_dir', $redirect_dir );

	// Sideload, not upload: the file is a temp file we wrote, not a $_FILES entry.
	// The real type is still checked against the content, not the name.
	// A variable, not a literal: wp_handle_sideload() takes it by reference.
	$file  = array(
		'name'     => $name,
		'tmp_name' => $tmp,
		'size'     => $size,
		'error'    => UPLOAD_ERR_OK,
	);
	$moved = wp_handle_sideload(
		$file,
		array(
			'test_form' => false,
			'mimes'     => array(
				'jpg|jpeg' => 'image/jpeg',
				'png'      => 'image/png',
				'webp'     => 'image/webp',
			),
		)
	);

	remove_filter( 'upload_dir', $redirect_dir );

	if ( isset( $moved['error'] ) ) {
		wp_delete_file( $tmp );
		wp_send_json_error( array( 'message' => (string) $moved['error'] ), 415 );
	}

	$filename = basename( (string) $moved['file'] );
	$preview  = $filename;

	$editor = wp_get_image_editor( $moved['file'] );
	if ( ! is_wp_error( $editor ) ) {
		$editor->resize( 900, 900, false );
		$saved = $editor->save( $previews_dir . '/' . $filename );
		if ( ! is_wp_error( $saved ) && ! empty( $saved['file'] ) ) {
			$preview = basename( (string) $saved['file'] );
		}
	}

	// Read just before writing: the uploader sends files one at a time, so
	// no other request is appending to this list in between.
	$existing   = enesdogan_delivery_files( $post_id );
	$existing[] = array(
		'file'    => $filename,
		'preview' => $preview,
	);
	update_post_meta( $post_id, 'delivery_files', array_values( $existing ) );

	wp_send_json_success( array( 'file' => $filename ) );
}
add_action( 'wp_ajax_' . ENESDOGAN_DELIVERY_UPLOAD_RAW_ACT, 'enesdogan_delivery_handle_upload_raw' );

/**
 * Delete a single file (original + preview) from a delivery.
 */
function enesdogan_delivery_handle_delete_file(): void {
	$post_id = isset( $_GET['post_id'] ) ? (int) $_GET['post_id'] : 0;
	$file    = isset( $_GET['file'] ) ? sanitize_file_name( wp_unslash( $_GET['file'] ) ) : '';
	$nonce   = isset( $_GET['_wpnonce'] ) ? sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ) : '';

	if (
		! $post_id || '' === $file
		|| ! wp_verify_nonce( $nonce, ENESDOGAN_DELIVERY_DELETE_ACT . $file )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		wp_die( esc_html__( 'Action non autorisée.', 'enesdogan' ) );
	}

	$token   = (string) get_post_meta( $post_id, 'delivery_token', true );
	$entries = enesdogan_delivery_files( $post_id );
	$keep    = array();

	foreach ( $entries as $enesdogan_entry ) {
		if ( ( $enesdogan_entry['file'] ?? '' ) === $file ) {
			if ( '' !== $token ) {
				$dir = enesdogan_delivery_dir( $token );
				wp_delete_file( $dir . '/originals/' . $file );
				wp_delete_file( $dir . '/previews/' . ( $enesdogan_entry['preview'] ?? $file ) );
			}
			continue;
		}
		$keep[] = $enesdogan_entry;
	}

	update_post_meta( $post_id, 'delivery_files', $keep );

	wp_safe_redirect( (string) get_edit_post_link( $post_id, 'raw' ) );
	exit;
}
add_action( 'admin_post_' . ENESDOGAN_DELIVERY_DELETE_ACT, 'enesdogan_delivery_handle_delete_file' );

/**
 * Save the client-facing display order after a drag-and-drop reorder in
 * the admin meta box. Called via fetch(), same as the upload handler.
 */
function enesdogan_delivery_handle_reorder(): void {
	$post_id = isset( $_POST['post_id'] ) ? (int) $_POST['post_id'] : 0;

	if (
		! $post_id
		|| ! isset( $_POST['enesdogan_delivery_reorder_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['enesdogan_delivery_reorder_nonce'] ) ), ENESDOGAN_DELIVERY_REORDER_ACT . $post_id )
		|| ! current_user_can( 'edit_post', $post_id )
	) {
		wp_die( esc_html__( 'Action non autorisée.', 'enesdogan' ) );
	}

	$order = isset( $_POST['order'] ) && is_array( $_POST['order'] )
		? array_map( 'sanitize_file_name', wp_unslash( $_POST['order'] ) )
		: array();

	$existing = enesdogan_delivery_files( $post_id );
	$by_file  = array();
	foreach ( $existing as $enesdogan_entry ) {
		$by_file[ (string) ( $enesdogan_entry['file'] ?? '' ) ] = $enesdogan_entry;
	}

	$reordered = array();
	foreach ( $order as $enesdogan_file ) {
		if ( isset( $by_file[ $enesdogan_file ] ) ) {
			$reordered[] = $by_file[ $enesdogan_file ];
			unset( $by_file[ $enesdogan_file ] );
		}
	}
	// Anything the submitted order left out (shouldn't happen) stays, appended at the end.
	foreach ( $by_file as $enesdogan_leftover ) {
		$reordered[] = $enesdogan_leftover;
	}

	update_post_meta( $post_id, 'delivery_files', $reordered );

	wp_send_json_success();
}
add_action( 'admin_post_' . ENESDOGAN_DELIVERY_REORDER_ACT, 'enesdogan_delivery_handle_reorder' );

/**
 * Stream a ZIP of the selected photos.
 *
 * "Download selected" used to fire one browser download per file — fine on
 * desktop, but mobile browsers show a native confirmation for every single
 * one, so a 10-photo selection meant 10 prompts and only the first actually
 * went through. A single ZIP means a single download and a single prompt.
 * Single-photo "Télécharger" links are untouched, so quality-conscious
 * one-at-a-time downloads still get the original file with no archive step.
 */
function enesdogan_delivery_handle_zip(): void {
	$token = isset( $_POST['token'] ) ? sanitize_text_field( wp_unslash( $_POST['token'] ) ) : '';
	$requested = isset( $_POST['files'] ) && is_array( $_POST['files'] )
		? array_map( 'sanitize_file_name', wp_unslash( $_POST['files'] ) )
		: array();

	if ( '' === $token || empty( $requested ) ) {
		wp_die( esc_html__( 'Requête invalide.', 'enesdogan' ) );
	}

	$posts = get_posts(
		array(
			'post_type'      => ENESDOGAN_DELIVERY_TYPE,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'meta_key'       => 'delivery_token', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $token, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);

	if ( empty( $posts ) ) {
		wp_die( esc_html__( 'Lien introuvable.', 'enesdogan' ) );
	}

	$post_id = (int) $posts[0];
	$expires = (int) get_post_meta( $post_id, 'delivery_expires_at', true );

	if ( $expires > 0 && time() > $expires ) {
		wp_die( esc_html__( 'Ce lien a expiré.', 'enesdogan' ) );
	}

	// Only ZIP files that genuinely belong to this delivery — never trust the client list as-is.
	$allowed  = wp_list_pluck( enesdogan_delivery_files( $post_id ), 'file' );
	$selected = array_values( array_intersect( $requested, $allowed ) );

	if ( empty( $selected ) ) {
		wp_die( esc_html__( 'Aucune photo sélectionnée.', 'enesdogan' ) );
	}

	/*
	 * The ZIP is built on disk before a byte is sent, and this host's disk is
	 * capped at 12 MB/s: a 50-original selection (~500 MB) took long enough
	 * that the request was cut off with a 500 (cracksontrack3, Sept 2026).
	 * The page splits bigger selections into batches of this size, so this
	 * only fires if someone posts more by hand.
	 */
	if ( count( $selected ) > ENESDOGAN_DELIVERY_ZIP_MAX ) {
		wp_die(
			esc_html(
				sprintf(
					/* translators: %d: maximum number of photos per ZIP. */
					__( 'Merci de télécharger au maximum %d photos à la fois.', 'enesdogan' ),
					ENESDOGAN_DELIVERY_ZIP_MAX
				)
			),
			'',
			array(
				'back_link' => true,
				'response'  => 400,
			)
		);
	}

	if ( function_exists( 'set_time_limit' ) ) {
		set_time_limit( 300 );
	}

	if ( ! class_exists( 'ZipArchive' ) ) {
		wp_die( esc_html__( 'Le serveur ne peut pas créer de ZIP.', 'enesdogan' ) );
	}

	$originals_dir = enesdogan_delivery_dir( $token ) . '/originals';
	$tmp_zip       = wp_tempnam( 'delivery-' . $token . '.zip' );

	$zip = new ZipArchive();
	if ( true !== $zip->open( $tmp_zip, ZipArchive::OVERWRITE ) ) {
		wp_delete_file( $tmp_zip );
		wp_die( esc_html__( 'Échec de la création du ZIP.', 'enesdogan' ) );
	}

	foreach ( $selected as $enesdogan_filename ) {
		$path = $originals_dir . '/' . $enesdogan_filename;
		if ( file_exists( $path ) ) {
			$zip->addFile( $path, $enesdogan_filename );
			// JPEGs are already compressed: deflating them saved 0.5% and doubled the build time.
			$zip->setCompressionName( $enesdogan_filename, ZipArchive::CM_STORE );
		}
	}
	$zip->close();

	$post = get_post( $post_id );
	$name = sanitize_file_name( ( $post ? $post->post_title : 'photos' ) . '.zip' );

	nocache_headers();
	header( 'Content-Type: application/zip' );
	header( 'Content-Disposition: attachment; filename="' . $name . '"' );
	header( 'Content-Length: ' . (string) filesize( $tmp_zip ) );
	readfile( $tmp_zip ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_read_readfile
	wp_delete_file( $tmp_zip );
	exit;
}
add_action( 'admin_post_' . ENESDOGAN_DELIVERY_ZIP_ACT, 'enesdogan_delivery_handle_zip' );
add_action( 'admin_post_nopriv_' . ENESDOGAN_DELIVERY_ZIP_ACT, 'enesdogan_delivery_handle_zip' );

/**
 * Daily cleanup: delete files for anything past its expiry.
 *
 * The post itself is left in place (with delivery_cleaned set) so the
 * client name, expiry date, and coupon code stay visible in wp-admin as a
 * record — only the disk-heavy files are removed.
 */
function enesdogan_delivery_cleanup(): void {
	$expired = get_posts(
		array(
			'post_type'      => ENESDOGAN_DELIVERY_TYPE,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => 'delivery_expires_at',
					'value'   => time(),
					'compare' => '<',
					'type'    => 'NUMERIC',
				),
				array(
					'key'     => 'delivery_cleaned',
					'compare' => 'NOT EXISTS',
				),
			),
		)
	);

	foreach ( $expired as $enesdogan_post_id ) {
		$token = (string) get_post_meta( $enesdogan_post_id, 'delivery_token', true );

		if ( '' !== $token ) {
			enesdogan_delivery_rrmdir( enesdogan_delivery_dir( $token ) );
		}

		update_post_meta( $enesdogan_post_id, 'delivery_cleaned', time() );
	}
}
add_action( ENESDOGAN_DELIVERY_CRON_HOOK, 'enesdogan_delivery_cleanup' );

/**
 * Recursively delete a directory.
 */
function enesdogan_delivery_rrmdir( string $dir ): void {
	if ( ! is_dir( $dir ) ) {
		return;
	}

	$items = scandir( $dir );
	if ( false === $items ) {
		return;
	}

	foreach ( $items as $enesdogan_item ) {
		if ( '.' === $enesdogan_item || '..' === $enesdogan_item ) {
			continue;
		}
		$path = $dir . '/' . $enesdogan_item;
		if ( is_dir( $path ) ) {
			enesdogan_delivery_rrmdir( $path );
		} else {
			wp_delete_file( $path );
		}
	}

	rmdir( $dir ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_rmdir
}

/**
 * Schedule the daily cleanup on theme activation.
 */
function enesdogan_delivery_schedule_cron(): void {
	if ( ! wp_next_scheduled( ENESDOGAN_DELIVERY_CRON_HOOK ) ) {
		wp_schedule_event( time(), 'daily', ENESDOGAN_DELIVERY_CRON_HOOK );
	}
}
add_action( 'wp', 'enesdogan_delivery_schedule_cron' );

/**
 * Unschedule on theme switch, so a deactivated theme doesn't leave a
 * dangling cron hook with no handler.
 */
function enesdogan_delivery_unschedule_cron(): void {
	$timestamp = wp_next_scheduled( ENESDOGAN_DELIVERY_CRON_HOOK );
	if ( $timestamp ) {
		wp_unschedule_event( $timestamp, ENESDOGAN_DELIVERY_CRON_HOOK );
	}
}
add_action( 'switch_theme', 'enesdogan_delivery_unschedule_cron' );
