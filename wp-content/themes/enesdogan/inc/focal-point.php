<?php
/**
 * Focal point picker.
 *
 * Every photograph on the site lands in a fixed-ratio box with `object-fit:
 * cover`, so the browser decides what to keep and what to cut — and it always
 * keeps the dead centre. Drop a portrait frame into a wide banner and the
 * subject gets sliced out, differently at every screen width, which is why the
 * same page can look right on a phone and wrong on a desktop.
 *
 * WordPress's own crop tool cannot fix this: the registered `add_image_size()`
 * crops run first, from the centre, and the browser then crops again on top of
 * them. So instead of cropping, the editor marks the one point that must stay
 * in frame — once, in the media library — and every rendering of that image
 * honours it at every width.
 *
 * An image whose focal point was never set renders exactly as before.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Attachment meta key holding "x y" as whole percentages, e.g. "50 35".
 */
const ENESDOGAN_FOCAL_META = '_enesdogan_focal';

/**
 * Keep a percentage inside 0–100.
 */
function enesdogan_focal_clamp( float $value ): int {
	return (int) round( max( 0.0, min( 100.0, $value ) ) );
}

/**
 * The stored focal point, or null when the editor never set one.
 *
 * @return array{x:int,y:int}|null
 */
function enesdogan_focal_point( int $attachment_id ): ?array {
	if ( ! $attachment_id ) {
		return null;
	}

	$raw = (string) get_post_meta( $attachment_id, ENESDOGAN_FOCAL_META, true );

	if ( '' === trim( $raw ) ) {
		return null;
	}

	$parts = preg_split( '/[\s,]+/', trim( $raw ) );

	if ( ! is_array( $parts ) || 2 !== count( $parts ) ) {
		return null;
	}

	return array(
		'x' => enesdogan_focal_clamp( (float) $parts[0] ),
		'y' => enesdogan_focal_clamp( (float) $parts[1] ),
	);
}

/**
 * The focal point as a ready-to-use `object-position` value, or '' when unset.
 */
function enesdogan_focal_css( int $attachment_id ): string {
	$point = enesdogan_focal_point( $attachment_id );

	if ( null === $point ) {
		return '';
	}

	return $point['x'] . '% ' . $point['y'] . '%';
}

/**
 * Add the picker to the media library's attachment details panel.
 *
 * Rendered as a compat field so it shows up in all three places an image is
 * chosen: the grid library, the modal opened by an ACF image field, and the
 * standalone Edit Media screen.
 *
 * @param array<string,mixed> $form_fields Existing fields.
 * @return array<string,mixed>
 */
function enesdogan_focal_attachment_field( array $form_fields, WP_Post $post ): array {
	if ( ! wp_attachment_is_image( $post->ID ) ) {
		return $form_fields;
	}

	$point = enesdogan_focal_point( $post->ID );
	$x     = null === $point ? 50 : $point['x'];
	$y     = null === $point ? 50 : $point['y'];
	$src   = wp_get_attachment_image_url( $post->ID, 'medium_large' );

	if ( ! $src ) {
		return $form_fields;
	}

	$position = $x . '% ' . $y . '%';

	ob_start();
	?>
	<div class="enesdogan-focal" data-enesdogan-focal>
		<div class="enesdogan-focal__stage" tabindex="0" role="application"
			aria-label="<?php esc_attr_e( 'Cliquez sur le point à garder dans le cadre', 'enesdogan' ); ?>">
			<img src="<?php echo esc_url( $src ); ?>" alt="" draggable="false" />
			<span class="enesdogan-focal__dot" style="left:<?php echo (int) $x; ?>%;top:<?php echo (int) $y; ?>%"></span>
		</div>

		<p class="enesdogan-focal__hint">
			<?php esc_html_e( 'Cliquez sur le visage, ou sur ce qui doit rester visible.', 'enesdogan' ); ?>
		</p>

		<div class="enesdogan-focal__previews">
			<figure class="enesdogan-focal__figure">
				<div class="enesdogan-focal__preview enesdogan-focal__preview--desktop">
					<img src="<?php echo esc_url( $src ); ?>" alt="" style="object-position:<?php echo esc_attr( $position ); ?>" />
				</div>
				<figcaption><?php esc_html_e( 'Ordinateur', 'enesdogan' ); ?></figcaption>
			</figure>

			<figure class="enesdogan-focal__figure">
				<div class="enesdogan-focal__preview enesdogan-focal__preview--mobile">
					<img src="<?php echo esc_url( $src ); ?>" alt="" style="object-position:<?php echo esc_attr( $position ); ?>" />
				</div>
				<figcaption><?php esc_html_e( 'Mobile', 'enesdogan' ); ?></figcaption>
			</figure>
		</div>

		<button type="button" class="button-link enesdogan-focal__reset">
			<?php esc_html_e( 'Recentrer', 'enesdogan' ); ?>
		</button>

		<input
			type="hidden"
			class="enesdogan-focal__input"
			name="attachments[<?php echo (int) $post->ID; ?>][enesdogan_focal]"
			value="<?php echo esc_attr( null === $point ? '' : $x . ' ' . $y ); ?>" />
	</div>
	<?php
	$html = (string) ob_get_clean();

	$form_fields['enesdogan_focal'] = array(
		'label' => __( 'Cadrage', 'enesdogan' ),
		'input' => 'html',
		'html'  => $html,
		'helps' => __( 'Le point reste dans le cadre quel que soit l’écran.', 'enesdogan' ),
	);

	return $form_fields;
}
add_filter( 'attachment_fields_to_edit', 'enesdogan_focal_attachment_field', 10, 2 );

/**
 * Persist the picked point.
 *
 * @param array<string,mixed> $post       Attachment post data.
 * @param array<string,mixed> $attachment Submitted compat fields.
 * @return array<string,mixed>
 */
function enesdogan_focal_save_attachment_field( array $post, array $attachment ): array {
	if ( ! isset( $attachment['enesdogan_focal'] ) ) {
		return $post;
	}

	$raw        = trim( (string) $attachment['enesdogan_focal'] );
	$attachment_id = (int) ( $post['ID'] ?? 0 );

	if ( ! $attachment_id ) {
		return $post;
	}

	// An empty value means "back to default" — drop the meta rather than
	// storing a centre point, so the image renders exactly as an untouched one.
	if ( '' === $raw ) {
		delete_post_meta( $attachment_id, ENESDOGAN_FOCAL_META );
		return $post;
	}

	$parts = preg_split( '/[\s,]+/', $raw );

	if ( ! is_array( $parts ) || 2 !== count( $parts ) ) {
		return $post;
	}

	update_post_meta(
		$attachment_id,
		ENESDOGAN_FOCAL_META,
		enesdogan_focal_clamp( (float) $parts[0] ) . ' ' . enesdogan_focal_clamp( (float) $parts[1] )
	);

	return $post;
}
add_filter( 'attachment_fields_to_save', 'enesdogan_focal_save_attachment_field', 10, 2 );

/**
 * Load the picker's assets.
 *
 * The media modal can be opened from almost any admin screen, so this is not
 * scoped to one page — both files are small and do nothing until a picker is
 * actually rendered.
 */
function enesdogan_focal_admin_assets(): void {
	wp_enqueue_style(
		'enesdogan-focal',
		ENESDOGAN_URI . '/assets/css/admin/focal-point.css',
		array(),
		ENESDOGAN_VERSION
	);

	wp_enqueue_script(
		'enesdogan-focal',
		ENESDOGAN_URI . '/assets/js/admin/focal-point.js',
		array( 'jquery' ),
		ENESDOGAN_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'enesdogan_focal_admin_assets' );
