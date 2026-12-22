/**
 * Hero slideshow.
 *
 * Reproduces the reference's slick configuration without slick or jQuery:
 *   fade: true, infinite: true, pauseOnHover: false, dots: false,
 *   crossfade over 500ms.
 *
 * Reference values are in reference/MEASUREMENTS.md §3.
 */

import { isPrintCapture } from './capture.js';

const FADE_MS = 500; // ref: `transition: opacity 500ms` on .slick-slide

export default function initSlideshow(root) {
	const slides = Array.from(root.querySelectorAll('.hero__slide'));

	if (slides.length === 0) {
		return;
	}

	const prevBtn = root.querySelector('.hero__arrow--prev');
	const nextBtn = root.querySelector('.hero__arrow--next');
	const counterCurrent = root.querySelector('.hero__counter-current');
	const live = root.querySelector('.hero__live');

	const autoplay = root.dataset.autoplay === 'true';
	const interval = Number(root.dataset.interval) || 5000;

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	let index = 0;
	let timer = null;
	// Held false until load so the first render does not pull the next slide's
	// hero image into the LCP window.
	let hydrateAhead = false;

	/**
	 * Put a deferred slide's source back where the browser expects it.
	 *
	 * Slides past the second ship with their source in data-src/data-srcset so
	 * the browser does not fetch all eight on first paint. Hydration is
	 * idempotent — the attributes are removed once used.
	 */
	function hydrate(slideIndex) {
		const slide = slides[(slideIndex + slides.length) % slides.length];

		// Portrait <source> first, so the <img> below resolves against it.
		slide?.querySelectorAll('source[data-srcset]').forEach((source) => {
			source.setAttribute('srcset', source.getAttribute('data-srcset'));
			source.removeAttribute('data-srcset');
		});

		const img = slide && slide.querySelector('img[data-src]');

		if (!img) {
			return;
		}

		const srcset = img.getAttribute('data-srcset');

		if (srcset) {
			img.setAttribute('srcset', srcset);
			img.removeAttribute('data-srcset');
		}

		img.setAttribute('src', img.getAttribute('data-src'));
		img.removeAttribute('data-src');
	}

	function render(nextIndex, { announce = false } = {}) {
		const previous = index;
		index = (nextIndex + slides.length) % slides.length;

		// The one being shown always. The one after it too, so advancing never
		// waits — but not before the page has loaded: on the first render that
		// neighbour is a full-size hero image competing for bandwidth with the
		// LCP image still painting behind it, and nobody can advance a carousel
		// they have not seen yet.
		hydrate(index);

		if (hydrateAhead) {
			hydrate(index + 1);
		}

		slides.forEach((slide, i) => {
			const isActive = i === index;
			slide.classList.toggle('is-active', isActive);
			slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
			// Keep off-screen slides out of the tab order.
			slide.querySelectorAll('a, button').forEach((el) => {
				el.tabIndex = isActive ? 0 : -1;
			});
		});

		if (counterCurrent) {
			counterCurrent.textContent = String(index + 1).padStart(2, '0');
		}

		if (announce && live && previous !== index) {
			live.textContent = `${index + 1} / ${slides.length}`;
		}

		// The wordmark recolours itself against whichever photograph is showing.
		root.dispatchEvent(new CustomEvent('enesdogan:slidechange', { detail: { index } }));
	}

	function go(delta) {
		render(index + delta, { announce: true });
		restart();
	}

	function stop() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	function start() {
		// The reference autoplays with pauseOnHover disabled; we additionally
		// stop for prefers-reduced-motion and for hidden tabs.
		if (!autoplay || reducedMotion.matches || isPrintCapture() || slides.length < 2) {
			return;
		}

		stop();
		timer = window.setInterval(() => render(index + 1), Math.max(interval, FADE_MS * 2));
	}

	function restart() {
		stop();
		start();
	}

	prevBtn?.addEventListener('click', () => go(-1));
	nextBtn?.addEventListener('click', () => go(1));

	root.addEventListener('keydown', (event) => {
		if (event.key === 'ArrowLeft') {
			event.preventDefault();
			go(-1);
		} else if (event.key === 'ArrowRight') {
			event.preventDefault();
			go(1);
		}
	});

	document.addEventListener('visibilitychange', () => {
		if (document.hidden) {
			stop();
		} else {
			start();
		}
	});

	reducedMotion.addEventListener?.('change', restart);

	render(0);

	// From here on every render pre-fetches its neighbour; the first one did
	// not, so catch that slide up once the critical work is done.
	if (document.readyState === 'complete') {
		hydrateAhead = true;
		hydrate(index + 1);
	} else {
		window.addEventListener(
			'load',
			() => {
				hydrateAhead = true;
				hydrate(index + 1);
			},
			{ once: true }
		);
	}
	start();
}
