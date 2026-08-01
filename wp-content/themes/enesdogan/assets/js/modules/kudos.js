/**
 * Testimonial spotlight.
 *
 * The reference shows one large testimonial. We hold all of ours in the markup
 * and rotate between them, so only one is ever prominent. The dot controls are
 * hidden until this runs — without JS the first testimonial simply stays put
 * and no dead controls are shown.
 */

import { isPrintCapture } from './capture.js';

const ROTATE_MS = 9000;

export default function initKudos(root) {
	const slides = Array.from(root.querySelectorAll('[data-kudos-slide]'));
	const nav = root.querySelector('[data-kudos-nav]');
	const dots = Array.from(root.querySelectorAll('[data-kudos-dot]'));

	if (slides.length < 2) {
		return;
	}

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	let index = 0;
	let timer = null;

	function show(next) {
		index = (next + slides.length) % slides.length;

		slides.forEach((slide, i) => {
			slide.hidden = i !== index;
		});

		dots.forEach((dot, i) => {
			dot.setAttribute('aria-selected', String(i === index));
		});
	}

	function stop() {
		if (timer) {
			window.clearInterval(timer);
			timer = null;
		}
	}

	function start() {
		// Auto-rotation is motion; honour the OS preference and let the dots
		// remain the way through.
		if (reducedMotion.matches || isPrintCapture()) {
			return;
		}

		stop();
		timer = window.setInterval(() => show(index + 1), ROTATE_MS);
	}

	if (nav) {
		nav.hidden = false;
	}

	dots.forEach((dot, i) => {
		dot.addEventListener('click', () => {
			show(i);
			// A deliberate choice should not be yanked away a second later.
			stop();
			start();
		});
	});

	// Reading a long quote should not be interrupted.
	root.addEventListener('mouseenter', stop);
	root.addEventListener('mouseleave', start);
	root.addEventListener('focusin', stop);

	document.addEventListener('visibilitychange', () => {
		if (document.hidden) {
			stop();
		} else {
			start();
		}
	});

	reducedMotion.addEventListener?.('change', () => {
		stop();
		start();
	});

	show(0);
	start();
}
