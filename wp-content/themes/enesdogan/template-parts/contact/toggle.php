<?php
/**
 * Particulier / entreprise switch.
 *
 * Two tabs above a merged contact + reservation view. Clicking never
 * navigates: it toggles which of the two sibling panels (#panel-particulier,
 * #panel-entreprise) is visible, in place. Pattern mirrors the header's
 * accessible tab/toggle conventions already used for nav submenus.
 *
 * @package EnesDogan
 */

declare( strict_types = 1 );

defined( 'ABSPATH' ) || exit;
?>
<div class="audience-toggle" role="tablist" aria-label="<?php esc_attr_e( 'Vous êtes', 'enesdogan' ); ?>">
	<button
		type="button"
		class="audience-toggle__tab is-active"
		role="tab"
		id="tab-particulier"
		aria-selected="true"
		aria-controls="panel-particulier"
		data-audience-tab="particulier"
	>
		<?php esc_html_e( 'Vous êtes particulier ?', 'enesdogan' ); ?>
	</button>
	<button
		type="button"
		class="audience-toggle__tab"
		role="tab"
		id="tab-entreprise"
		aria-selected="false"
		aria-controls="panel-entreprise"
		tabindex="-1"
		data-audience-tab="entreprise"
	>
		<?php esc_html_e( 'Vous êtes une entreprise ?', 'enesdogan' ); ?>
	</button>
</div>
