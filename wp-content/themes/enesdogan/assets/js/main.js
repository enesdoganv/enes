/**
 * Front-end entry point.
 *
 * Bundled by esbuild to assets/build/main.js.
 */

import initAnnouncement from './modules/announcement.js';
import initAudienceToggle from './modules/audience-toggle.js';
import initContactForms from './modules/contact-form.js';
import initContactServicePicker from './modules/contact-service-picker.js';
import initPackagePicker from './modules/package-picker.js';
import initPortfolioFilter from './modules/portfolio-filter.js';
import initFaqSearch from './modules/faq-search.js';
import initHeader from './modules/header.js';
import initJournalSearch from './modules/journal-search.js';
import initKudos from './modules/kudos.js';
import initLogoContrast from './modules/logo-contrast.js';
import initNavigation from './modules/navigation.js';
import initReservationAddons from './modules/reservation-addons.js';
import initReveal from './modules/reveal.js';
import initSlideshow from './modules/slideshow.js';
import initViewCounter from './modules/view-counter.js';

/**
 * Back-to-top control in the footer.
 */
function initScrollTop() {
	document.querySelectorAll('[data-scroll-top]').forEach((button) => {
		button.addEventListener('click', () => {
			const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

			window.scrollTo({
				top: 0,
				behavior: reduced ? 'auto' : 'smooth',
			});

			// Send focus somewhere meaningful rather than leaving it in the footer.
			document.querySelector('.wordmark')?.focus?.();
		});
	});
}

function boot() {
	initAnnouncement();
	initAudienceToggle();
	initContactForms();
	initContactServicePicker();
	initFaqSearch();
	initHeader(document.getElementById('site-header'));
	initJournalSearch();
	initNavigation();
	initPackagePicker();
	initPortfolioFilter();
	initReservationAddons();
	initReveal();
	initScrollTop();
	initViewCounter();

	document.querySelectorAll('.hero').forEach(initSlideshow);
	initLogoContrast(document.getElementById('site-header'));
	document.querySelectorAll('[data-kudos]').forEach(initKudos);
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', boot, { once: true });
} else {
	boot();
}
