/**
 * Contact form submit guard.
 *
 * The form posts to admin-post.php and reloads the page — there is no fetch
 * request to await. But a fast double-click still fires two submits before
 * the browser navigates away, which means two enquiry e-mails. Disabling the
 * button inside the submit handler closes that window without touching the
 * server-side flow at all.
 */

export default function initContactForms() {
	document.querySelectorAll('.cform').forEach((form) => {
		form.addEventListener('submit', () => {
			const button = form.querySelector('button[type="submit"]');

			if (!button || button.disabled) {
				return;
			}

			const sendingLabel = button.dataset.sendingLabel;

			button.disabled = true;
			form.setAttribute('aria-busy', 'true');

			if (sendingLabel) {
				button.textContent = sendingLabel;
			}
		});
	});
}
