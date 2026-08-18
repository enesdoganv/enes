/**
 * Particulier / entreprise toggle.
 *
 * Switches between #panel-particulier and #panel-entreprise in place — never
 * navigates. Used on the Contact page and on every booking product page.
 */
export default function initAudienceToggle() {
	document.querySelectorAll('.audience-toggle').forEach((toggle) => {
		const tabs = Array.from(toggle.querySelectorAll('[data-audience-tab]'));
		if (tabs.length === 0) return;

		tabs.forEach((tab) => {
			tab.addEventListener('click', () => {
				const target = tab.getAttribute('aria-controls');

				tabs.forEach((t) => {
					const active = t === tab;
					t.classList.toggle('is-active', active);
					t.setAttribute('aria-selected', String(active));
					t.tabIndex = active ? 0 : -1;
				});

				document.querySelectorAll('.audience-panel').forEach((panel) => {
					panel.hidden = panel.id !== target;
				});
			});
		});
	});
}
