/**
 * Scroll reveal.
 *
 * Mirrors the reference's `.animatable` lifecycle:
 *   armed → `--animated` (transition runs) → `--finished` (state dropped).
 *
 * Dropping to `is-finished` on transitionend matters: it removes the transform
 * and filter, which otherwise leave every revealed block on its own compositor
 * layer for the life of the page.
 */

import { isPrintCapture } from './capture.js';

export default function initReveal() {
	const elements = Array.from(document.querySelectorAll('[data-reveal]'));

	if (elements.length === 0) {
		return;
	}

	const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

	function finish(el) {
		el.classList.add('is-finished');
	}

	if (reducedMotion.matches || isPrintCapture() || !('IntersectionObserver' in window)) {
		elements.forEach((el) => {
			el.classList.add('is-animated', 'is-finished');
		});
		return;
	}

	const observer = new IntersectionObserver(
		(entries) => {
			entries.forEach((entry) => {
				if (!entry.isIntersecting) {
					return;
				}

				const el = entry.target;
				observer.unobserve(el);

				el.classList.add('is-animated');

				let settled = false;
				const done = () => {
					if (settled) {
						return;
					}
					settled = true;
					finish(el);
				};

				el.addEventListener('transitionend', done, { once: true });

				// Safety net: an element that never fires transitionend (because
				// it was already at its final value) must still be released.
				const delay = parseFloat(getComputedStyle(el).getPropertyValue('--reveal-delay')) || 0;
				window.setTimeout(done, 700 + delay * 1000);
			});
		},
		{
			// Start the reveal slightly before the element reaches the fold.
			rootMargin: '0px 0px -12% 0px',
			threshold: 0.05,
		}
	);

	elements.forEach((el) => observer.observe(el));

	/*
	 * Last-resort guard. IntersectionObserver does not deliver entries while a
	 * page is throttled or never rendered (background tab, hidden pane, some
	 * embedded webviews), and an element that is never armed stays at opacity
	 * .01 forever. After a few seconds, reveal whatever is still pending.
	 */
	window.setTimeout(() => {
		elements.forEach((el) => {
			if (!el.classList.contains('is-animated')) {
				observer.unobserve(el);
				el.classList.add('is-animated', 'is-finished');
			}
		});
	}, 3000);
}
