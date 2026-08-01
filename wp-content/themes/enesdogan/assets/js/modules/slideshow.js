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

	function render(nextIndex, { announce = false } = {}) {
		const previous = index;
		index = (nextIndex + slides.length) % slides.length;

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
	start();
}
