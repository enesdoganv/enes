/**
 * Live package-tier price on booking product pages, and a short-lived
 * cookie carrying the selection through to the server — same pattern as
 * reservation-addons.js, since WooCommerce Bookings adds to cart through
 * its own AJAX endpoint rather than a normal form submit, so this radio
 * group never reaches $_POST for a booking product either.
 */
function writePackageCookie(index) {
	const maxAge = 15 * 60; // long enough to cover picking a date/time, short enough to not leak into an unrelated later purchase.
	document.cookie = `enesdogan_package=${encodeURIComponent(index)}; path=/; max-age=${maxAge}; SameSite=Lax`;
}

export default function initPackagePicker() {
	document.querySelectorAll('.merged-reservation__packages').forEach((fieldset) => {
		const radios = Array.from(fieldset.querySelectorAll('input[type="radio"][data-price-label]'));
		const priceEl = document.querySelector('[data-booking-price-from]');
		if (radios.length === 0) return;

		const update = () => {
			const selected = radios.find((radio) => radio.checked);
			if (!selected) return;

			if (priceEl) priceEl.textContent = selected.dataset.priceLabel;
			writePackageCookie(selected.value);
		};

		radios.forEach((radio) => radio.addEventListener('change', update));
		update();
	});
}
