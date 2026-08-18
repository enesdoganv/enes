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
const ENESDOGAN_DELIVERY_DELETE_ACT = 'enesdogan_delivery_delete_file';
const ENESDOGAN_DELIVERY_ZIP_ACT    = 'enesdogan_delivery_zip';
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
	$coupon->set_description( sprintf( __( 'Code de parrainage offert par %s. Si utilisé, penser à lui reverser 5%% de la remise par virement.', 'enesdogan' ), $client_name ) );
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
	<?php if ( '' !== $coupon ) : ?>
		<p><strong><?php esc_html_e( 'Code de parrainage :', 'enesdogan' ); ?></strong> <?php echo esc_html( $coupon ); ?> (-10 %, usage unique, valable 6 mois — si utilisé, reverser 5 % de la remise au client par virement)</p>
	<?php endif; ?>

	<hr>

	<h4><?php esc_html_e( 'Photos', 'enesdogan' ); ?></h4>
	<?php if ( empty( $files ) ) : ?>
		<p><?php esc_html_e( 'Aucune photo pour l’instant.', 'enesdogan' ); ?></p>
	<?php else : ?>
		<p><?php echo esc_html( sprintf( /* translators: %d: number of photos. */ __( '%d photo(s) en ligne.', 'enesdogan' ), count( $files ) ) ); ?></p>
		<ul style="display:flex;flex-wrap:wrap;gap:8px;list-style:none;padding:0;">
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
				<li style="text-align:center;">
					<img src="<?php echo esc_url( $enesdogan_preview ); ?>" alt="" style="width:90px;height:90px;object-fit:cover;display:block;">
					<a href="<?php echo esc_url( $enesdogan_delete ); ?>" onclick="return confirm('<?php echo esc_js( __( 'Supprimer cette photo ?', 'enesdogan' ) ); ?>');" style="font-size:11px;color:#a12b21;">
						<?php esc_html_e( 'Supprimer', 'enesdogan' ); ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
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

	wp_enqueue_script(
		'enesdogan-delivery-admin',
		ENESDOGAN_URI . '/assets/js/admin/delivery-upload.js',
		array(),
		ENESDOGAN_VERSION,
		true
	);
	wp_localize_script(
		'enesdogan-delivery-admin',
		'enesdoganDeliveryUpload',
		array(
			'url'      => admin_url( 'admin-post.php' ),
			'action'   => ENESDOGAN_DELIVERY_UPLOAD_ACT,
			'uploading' => __( 'Envoi en cours…', 'enesdogan' ),
			'done'      => __( 'Ajouté.', 'enesdogan' ),
			'error'     => __( 'Échec de l’envoi. Réessayez.', 'enesdogan' ),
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
