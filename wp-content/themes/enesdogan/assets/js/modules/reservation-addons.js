/**
 * Live "options" running total on booking product pages, and a short-lived
 * cookie carrying the selection through to the server.
 *
 * WooCommerce Bookings adds a booking to the cart through its own AJAX
 * endpoint (a GET request with only date/product_id/security) rather than a
 * normal form submit, so these checkboxes — sitting in the same <form> —
 * never actually reach $_POST for a booking product. A cookie is sent with
 * every request to the origin regardless of how that request is made, so
 * inc/woocommerce.php reads the selection from there instead.
 */
function writeAddonsCookie(selected) {
	const value = selected.join(',');
	const maxAge = 15 * 60; // long enough to cover picking a date/time, short enough to not leak into an unrelated later purchase.
	document.cookie = `enesdogan_addons=${encodeURIComponent(value)}; path=/; max-age=${maxAge}; SameSite=Lax`;
}

export default function initReservationAddons() {
	document.querySelectorAll('.merged-reservation__addons').forEach((fieldset) => {
		const checkboxes = Array.from(fieldset.querySelectorAll('input[type="checkbox"][data-price]'));
		const totalWrap = fieldset.querySelector('[data-addons-total-wrap]');
		const totalEl = fieldset.querySelector('[data-addons-total]');
		if (checkboxes.length === 0) return;

		const update = () => {
			const selected = checkboxes.filter((box) => box.checked);
			const sum = selected.reduce((acc, box) => acc + (parseFloat(box.dataset.price) || 0), 0);

			if (totalWrap && totalEl) {
				totalWrap.hidden = sum <= 0;
				totalEl.textContent = `+${sum.toLocaleString('fr-FR')} €`;
			}

			writeAddonsCookie(selected.map((box) => box.value));
		};

		checkboxes.forEach((box) => box.addEventListener('change', update));
		update();
	});
}
