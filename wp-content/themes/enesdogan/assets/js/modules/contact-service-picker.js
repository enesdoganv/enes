/**
 * Service picker on the Contact page.
 *
 * Picking a fixed-price service navigates to that service's own booking
 * product page. An earlier version loaded it in an iframe instead so the
 * visitor stayed on this page, but that meant loading a whole second page
 * (header, footer, WooCommerce Bookings' own scripts) on top of the one
 * already loaded — the wait after clicking was bad enough that visitors
 * were bouncing. A plain navigation is one page load instead of two.
 * Picking a quote-based service, or nothing, leaves the plain form as the
 * way in.
 */
export default function initContactServicePicker() {
	const picker = document.querySelector('.service-picker');
	if (!picker) return;

	const options = Array.from(picker.querySelectorAll('[data-service-picker-option]'));
	const formSection = document.querySelector('[data-service-picker-target]');
	if (options.length === 0 || !formSection) return;

	options.forEach((option) => {
		option.addEventListener('click', () => {
			const isBookable = option.dataset.quote !== '1' && option.dataset.url;

			if (!isBookable) {
				options.forEach((o) => o.classList.remove('is-active'));
				formSection.hidden = false;
				formSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
				return;
			}

			option.classList.add('is-active');
			window.location.href = option.dataset.url;
		});
	});
}
