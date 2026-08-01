/**
 * Header behaviour.
 *
 * The reference pins a 60px `.top-menu-fixed` bar once the page scrolls.
 * The directive additionally requires the solid state to *crossfade* in only
 * once the hero is fully scrolled past, so we drive two independent flags:
 *
 *   .is-pinned  — header is fixed to the viewport (as soon as we scroll)
 *   .is-solid   — the white plate has faded in (hero fully behind us)
 *
 * Scroll state is read inside rAF; the hero boundary is watched with an
 * IntersectionObserver so we are not measuring layout on every scroll event.
 */

export default function initHeader(header) {
	if (!header || header.classList.contains('site-header--static')) {
		return;
	}

	// Any full-bleed lead element: the homepage hero or the About banner.
	const hero = document.querySelector('.hero, .bio-banner');
	const PIN_AFTER = 80;      // px of scroll before the header pins
	const PINNED_HEIGHT = 60;  // ref .top-menu-fixed height

	let pinned = false;
	let solid = false;
	let ticking = false;

	function applyPinned(next) {
		if (next === pinned) {
			return;
		}
		pinned = next;
		header.classList.toggle('is-pinned', pinned);
	}

	function applySolid(next) {
		if (next === solid) {
			return;
		}
		solid = next;
		header.classList.toggle('is-solid', solid);
	}

	/*
	 * The hero's height is the boundary at which the plate crossfades in. It is
	 * measured once and re-measured on resize rather than on every scroll — and
	 * deliberately derived from scroll position rather than an
	 * IntersectionObserver, because an observer that never delivers (throttled
	 * or non-rendered page) would leave white nav text on a white section.
	 */
	let heroBottom = 0;

	function measure() {
		// offsetTop/offsetHeight are document-relative, so this does not need
		// the page to be at a particular scroll position to be correct.
		heroBottom = hero
			? hero.offsetTop + hero.offsetHeight - PINNED_HEIGHT
			: PIN_AFTER;
	}

	function update() {
		const y = window.scrollY;
		applyPinned(y > PIN_AFTER);
		applySolid(y >= heroBottom);
	}

	function onScroll() {
		if (ticking) {
			return;
		}

		ticking = true;

		window.requestAnimationFrame(() => {
			update();
			ticking = false;
		});
	}

	window.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', () => {
		measure();
		update();
	});

	measure();
	update();
}
