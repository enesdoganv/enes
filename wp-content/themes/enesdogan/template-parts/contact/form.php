<?php
/**
 * Contact form.
 *
 * Reference measurements (/contact-form-general/): field width 832 at x=105
 * inside an 892 form at x=75, input height 54, 1px border rgb(245,244,239) on
 * a transparent background, labels 15.75 with 1.26px tracking, uppercase.
 *
 * @package EnesDogan
 *
 * @var array{business?:bool} $args
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;

$args = isset( $args ) && is_array( $args ) ? $args : array();

$enesdogan_business = ! empty( $args['business'] );
$enesdogan_id       = $enesdogan_business ? 'contact-form-pro' : 'contact-form';
list( $enesdogan_state, $enesdogan_message ) = enesdogan_contact_notice();
$enesdogan_subjects = enesdogan_enquiry_subjects();

if ( ! function_exists( 'enesdogan_contact_form_intro' ) ) {
	/**
	 * Lead-in sentence above the form fields. Added outside the .po/.mo
	 * translation set.
	 */
	function enesdogan_contact_form_intro(): string {
		$labels = array(
			'fr' => 'Pour plus d’informations, vous pouvez remplir le formulaire ci-dessous.',
			'en' => 'For more information, you can fill in the form below.',
			'tr' => 'Daha fazla bilgi almak için aşağıdaki formu doldurabilirsiniz.',
			'es' => 'Para más información, puedes rellenar el formulario a continuación.',
		);

		$lang = function_exists( 'pll_current_language' ) ? (string) pll_current_language() : 'fr';

		return $labels[ $lang ] ?? $labels['fr'];
	}
}
?>
<form
	class="cform"
	id="<?php echo esc_attr( $enesdogan_id ); ?>"
	action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
	method="post"
>
	<?php wp_nonce_field( ENESDOGAN_FORM_ACTION, 'enesdogan_nonce' ); ?>
	<input type="hidden" name="action" value="<?php echo esc_attr( ENESDOGAN_FORM_ACTION ); ?>">
	<input type="hidden" name="enesdogan_form_id" value="<?php echo esc_attr( $enesdogan_id ); ?>">

	<?php if ( '' !== $enesdogan_message ) : ?>
		<p class="cform__notice cform__notice--<?php echo esc_attr( $enesdogan_state ); ?>" role="status" aria-live="polite">
			<?php echo esc_html( $enesdogan_message ); ?>
		</p>
	<?php endif; ?>

	<?php
	/*
	 * Both the personal and business forms render on this same page, so the
	 * shared ?contact=ok flag alone can't say which one was actually
	 * submitted — checking $enesdogan_state here would fire this event
	 * twice, once per form, on every single submission. The redirect also
	 * carries back &form=<id> (set from the hidden field above) so only the
	 * form that was really submitted counts.
	 */
	$enesdogan_submitted_form = isset( $_GET['form'] ) ? sanitize_key( wp_unslash( $_GET['form'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<?php if ( 'success' === $enesdogan_state && $enesdogan_submitted_form === $enesdogan_id ) : ?>
		<?php
		/*
		 * GA4's automatic form_submit detection races the redirect this form
		 * does on submit (admin-post.php -> wp_safe_redirect) and loses: the
		 * page navigates before the beacon sends. Firing the event here,
		 * once the server has confirmed success, is reliable instead.
		 */
		?>
		<script>
		if ( typeof gtag === 'function' ) {
			gtag( 'event', 'form_submit', { form_id: '<?php echo esc_js( $enesdogan_id ); ?>' } );
		}
		</script>
	<?php endif; ?>

	<p class="cform__intro"><?php echo esc_html( enesdogan_contact_form_intro() ); ?></p>

	<?php
	/*
	 * Honeypot. Hidden from people with CSS and from assistive tech with
	 * aria-hidden, so only a script fills it in.
	 */
	?>
	<p class="cform__trap" aria-hidden="true">
		<label for="<?php echo esc_attr( $enesdogan_id ); ?>-website"><?php esc_html_e( 'Site web', 'enesdogan' ); ?></label>
		<input type="text" id="<?php echo esc_attr( $enesdogan_id ); ?>-website" name="enesdogan_website" tabindex="-1" autocomplete="off">
	</p>

	<div class="cform__grid">
		<p class="cform__field">
			<label for="<?php echo esc_attr( $enesdogan_id ); ?>-name"><?php esc_html_e( 'Votre nom', 'enesdogan' ); ?> <span aria-hidden="true">*</span></label>
			<input type="text" id="<?php echo esc_attr( $enesdogan_id ); ?>-name" name="enesdogan_name" required autocomplete="name">
		</p>

		<p class="cform__field">
			<label for="<?php echo esc_attr( $enesdogan_id ); ?>-email"><?php esc_html_e( 'E-mail', 'enesdogan' ); ?> <span aria-hidden="true">*</span></label>
			<input type="email" id="<?php echo esc_attr( $enesdogan_id ); ?>-email" name="enesdogan_email" required autocomplete="email">
		</p>

		<p class="cform__field">
			<label for="<?php echo esc_attr( $enesdogan_id ); ?>-phone"><?php esc_html_e( 'Téléphone', 'enesdogan' ); ?></label>
			<input type="tel" id="<?php echo esc_attr( $enesdogan_id ); ?>-phone" name="enesdogan_phone" autocomplete="tel">
		</p>

		<?php if ( $enesdogan_business ) : ?>
			<p class="cform__field">
				<label for="<?php echo esc_attr( $enesdogan_id ); ?>-company"><?php esc_html_e( 'Société', 'enesdogan' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $enesdogan_id ); ?>-company" name="enesdogan_company" autocomplete="organization">
			</p>
		<?php else : ?>
			<p class="cform__field">
				<label for="<?php echo esc_attr( $enesdogan_id ); ?>-social"><?php esc_html_e( 'Instagram', 'enesdogan' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $enesdogan_id ); ?>-social" name="enesdogan_social" autocomplete="off">
			</p>
		<?php endif; ?>

		<p class="cform__field cform__field--wide">
			<label for="<?php echo esc_attr( $enesdogan_id ); ?>-date"><?php esc_html_e( 'Date envisagée', 'enesdogan' ); ?></label>
			<input type="date" id="<?php echo esc_attr( $enesdogan_id ); ?>-date" name="enesdogan_date">
		</p>
	</div>

	<fieldset class="cform__choices">
		<legend><?php esc_html_e( 'Ce qui vous intéresse', 'enesdogan' ); ?></legend>

		<div class="cform__choices-grid">
			<?php foreach ( $enesdogan_subjects as $enesdogan_key => $enesdogan_label ) : ?>
				<?php
				// The business form only offers the professional option.
				if ( $enesdogan_business && 'professionnel' !== $enesdogan_key ) {
					continue;
				}

				if ( ! $enesdogan_business && 'professionnel' === $enesdogan_key ) {
					continue;
				}
				?>
				<label class="cform__choice<?php echo 'autre' === $enesdogan_key ? ' cform__choice--wide' : ''; ?>">
					<input
						type="checkbox"
						name="enesdogan_subject[]"
						value="<?php echo esc_attr( $enesdogan_key ); ?>"
						<?php checked( ( $enesdogan_business && 'professionnel' === $enesdogan_key ) || ( ! $enesdogan_business && isset( $_GET['sujet'] ) && sanitize_key( wp_unslash( $_GET['sujet'] ) ) === $enesdogan_key ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
					>
					<span><?php echo esc_html( $enesdogan_label ); ?></span>
				</label>
			<?php endforeach; ?>
		</div>
	</fieldset>

	<p class="cform__field">
		<label for="<?php echo esc_attr( $enesdogan_id ); ?>-message"><?php esc_html_e( 'Votre message', 'enesdogan' ); ?> <span aria-hidden="true">*</span></label>
		<textarea id="<?php echo esc_attr( $enesdogan_id ); ?>-message" name="enesdogan_message" rows="7" required></textarea>
	</p>

	<p class="cform__reassurance"><?php echo esc_html( enesdogan_email_reassurance_note() ); ?></p>

	<p class="cform__actions">
		<button class="btn" type="submit" data-sending-label="<?php esc_attr_e( 'Envoi…', 'enesdogan' ); ?>"><?php esc_html_e( 'Envoyer', 'enesdogan' ); ?></button>
	</p>
</form>
