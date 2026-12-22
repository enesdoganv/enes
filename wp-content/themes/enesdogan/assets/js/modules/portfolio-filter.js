/**
 * Portfolio category filter.
 *
 * Shows only the gallery items whose data-category matches the pressed
 * button; "all" shows everything. Filters in place — never navigates.
 */
export default function initPortfolioFilter() {
	document.querySelectorAll('.portfolio-filter').forEach((bar) => {
		const gallery = bar.nextElementSibling;
		if (!gallery) return;

		const buttons = Array.from(bar.querySelectorAll('[data-filter]'));
		const items = Array.from(gallery.children);

		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				const filter = button.dataset.filter;

				buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === button)));

				items.forEach((item) => {
					item.hidden = filter !== 'all' && item.dataset.category !== filter;
				});
			});
		});
	});
}
