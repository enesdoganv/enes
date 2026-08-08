<?php
/**
 * Promotional announcement bar.
 *
 * Per the directive:
 *   - Full-width bar above the header, muted dark green, light text.
 *   - Copy, code and CTA are all editable in theme settings, never hardcoded.
 *   - Dismissal persists in localStorage keyed to a **campaign ID**, so
 *     publishing a new campaign re-shows the bar to someone who dismissed an
 *     older one.
 *   - Not sticky: it scrolls away, only the header pins.
 *
 * Note: the code shown is display text only. It carries no redemption logic;
 * wiring it to a real WooCommerce coupon would be a separate piece of work.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

/**
 * Announcement bar settings, normalised.
 *
 * @return array{enabled:bool,campaign_id:string,text:string,code:string,cta_label:string,cta_url:string}|null
 */
function enesdogan_announcement(): ?array {
	if ( ! function_exists( 'get_field' ) ) {
		return null;
	}

	$enabled = (bool) get_field( 'announcement_enabled', 'option' );

	if ( ! $enabled ) {
		return null;
	}

	$text = trim( (string) enesdogan_pll( (string) get_field( 'announcement_text', 'option' ) ) );

	if ( '' === $text ) {
		return null;
	}

	$campaign_id = trim( (string) get_field( 'announcement_campaign_id', 'option' ) );

	/*
	 * A campaign without an explicit ID still needs a stable key, otherwise
	 * editing the copy would silently reuse the old dismissal. Derive one from
	 * the content so any content change starts a new campaign.
	 */
	if ( '' === $campaign_id ) {
		$campaign_id = 'auto-' . substr( md5( $text ), 0, 12 );
	}

	return array(
		'enabled'     => true,
		'campaign_id' => $campaign_id,
		'text'        => $text,
		'code'        => trim( (string) get_field( 'announcement_code', 'option' ) ),
		'cta_label'   => trim( (string) enesdogan_pll( (string) get_field( 'announcement_cta_label', 'option' ) ) ),
		'cta_url'     => enesdogan_localize_internal_url( (string) get_field( 'announcement_cta_url', 'option' ) ),
	);
}

/**
 * Hide a dismissed campaign before the first paint.
 *
 * Deliberately inline and render-blocking: it has to run before the browser
 * paints, or the bar is drawn and then removed, which is the same layout shift
 * in reverse. It is a few lines and reads one localStorage key, so the cost is
 * far below the reflow it prevents.
 */
function enesdogan_announcement_head_script(): void {
	$bar = enesdogan_announcement();

	if ( null === $bar ) {
		return;
	}

	printf(
		'<script>(function(){try{if(localStorage.getItem(%1$s)===%2$s){' .
		'document.documentElement.className+=" announcement-dismissed";}}catch(e){}})();</script>' . "\n",
		wp_json_encode( 'enesdogan:announcement:dismissed' ),
		wp_json_encode( $bar['campaign_id'] )
	);
}
add_action( 'wp_head', 'enesdogan_announcement_head_script', 1 );

/**
 * A small filled heart used to flank the announcement copy.
 *
 * Purely decorative — hidden from assistive tech so the announcement still
 * reads as one clean sentence.
 */
function enesdogan_announcement_heart(): void {
	?>
	<span class="announcement__heart" aria-hidden="true">
		<svg viewBox="0 0 20 18" width="13" height="12" focusable="false">
			<path
				d="M10 16.5S1.5 11.3 1.5 5.9A4.4 4.4 0 0 1 10 4.2a4.4 4.4 0 0 1 8.5 1.7c0 5.4-8.5 10.6-8.5 10.6Z"
				fill="currentColor"
			/>
		</svg>
	</span>
	<?php
}

/**
 * Render the announcement bar.
 *
 * Rendered *visible*. It used to ship `hidden` and be revealed by JS, which
 * meant the bar appeared after first paint and pushed the entire page down —
 * a 125px jump on a phone, and the whole of the page's layout shift.
 *
 * A dismissed campaign is hidden instead by enesdogan_announcement_head_script(),
 * which runs before the browser paints, so neither state shifts anything.
 */
function enesdogan_render_announcement(): void {
	$bar = enesdogan_announcement();

	if ( null === $bar ) {
		return;
	}

	?>
	<aside
		class="announcement"
		id="announcement"
		data-campaign="<?php echo esc_attr( $bar['campaign_id'] ); ?>"
		aria-label="<?php esc_attr_e( 'Annonce', 'enesdogan' ); ?>"
	>
		<div class="container announcement__inner">
			<p class="announcement__text">
				<?php enesdogan_announcement_heart(); ?>
				<?php echo esc_html( $bar['text'] ); ?>
				<?php if ( '' !== $bar['code'] ) : ?>
					<span class="announcement__code"><?php echo esc_html( $bar['code'] ); ?></span>
				<?php endif; ?>
				<?php enesdogan_announcement_heart(); ?>
			</p>

			<?php if ( '' !== $bar['cta_label'] && '' !== $bar['cta_url'] ) : ?>
				<a class="announcement__cta" href="<?php echo esc_url( $bar['cta_url'] ); ?>">
					<?php echo esc_html( $bar['cta_label'] ); ?>
				</a>
			<?php endif; ?>

			<button
				class="announcement__dismiss"
				type="button"
				aria-controls="announcement"
			>
				<span class="screen-reader-text"><?php esc_html_e( 'Fermer l’annonce', 'enesdogan' ); ?></span>
				<svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false">
					<path d="M1 1l14 14M15 1L1 15" fill="none" stroke="currentColor" stroke-width="1.25"/>
				</svg>
			</button>
		</div>
	</aside>
	<?php
}
