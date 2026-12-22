/**
 * Service picker on the general Contact page.
 *
 * Clicking a fixed-price service normally goes straight to its booking
 * page. When that service has 2+ selectable package tiers (svc_packages on
 * its hub page, e.g. "Bir saat" / "İki saat"), the first click instead
 * reveals those tiers as buttons; picking one carries the choice to the
 * booking page via a `?package=` query param, which the reservation page's
 * package picker (see package-picker.js) reads to pre-select the matching
 * radio.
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

			if (option.dataset.packages && !option.dataset.packagesOpen) {
				let packages = null;
				try {
					packages = JSON.parse(option.dataset.packages);
				} catch (e) {
					packages = null;
				}

				if (Array.isArray(packages) && packages.length > 1) {
					option.dataset.packagesOpen = '1';
					const list = document.createElement('div');
					list.className = 'service-picker__packages';

					packages.forEach((pkg) => {
						const btn = document.createElement('button');
						btn.type = 'button';
						btn.className = 'service-picker__package';
						btn.textContent = `${pkg.name} — ${pkg.label}`;
						btn.addEventListener('click', (event) => {
							event.stopPropagation();
							const separator = option.dataset.url.includes('?') ? '&' : '?';
							window.location.href = `${option.dataset.url}${separator}package=${pkg.index}`;
						});
						list.appendChild(btn);
					});

					option.insertAdjacentElement('afterend', list);
					return;
				}
			}

			option.classList.add('is-active');
			window.location.href = option.dataset.url;
		});
	});
}
