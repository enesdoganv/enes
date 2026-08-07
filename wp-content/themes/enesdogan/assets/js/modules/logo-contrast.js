/**
 * Adaptive wordmark colour.
 *
 * The wordmark is black by default, but the hero cycles through eight
 * photographs and a black wordmark disappears against the dark ones. Rather
 * than ask an editor to tag each photograph by hand, this samples the pixels
 * the wordmark actually sits on and flips it to white when they are dark.
 *
 * The hero image is same-origin, so the canvas stays untainted and readable.
 */

// Below this relative luminance the backdrop counts as dark.
const DARK_THRESHOLD = 0.5;

// Cache per image source — the slideshow loops, and re-sampling is wasted work.
const cache = new Map();

/**
 * Average relative luminance of the region an element covers on an image.
 *
 * `object-fit: cover` crops the image, so the element's box coordinates are
 * mapped back through the crop before sampling.
 */
function sampleLuminance(img, box, region) {
	const nw = img.naturalWidth;
	const nh = img.naturalHeight;

	if (!nw || !nh || !box.width || !box.height) {
		return null;
	}

	const scale = Math.max(box.width / nw, box.height / nh);
	const offsetX = (nw - box.width / scale) / 2;
	const offsetY = (nh - box.height / scale) / 2;

	const sx = offsetX + (region.left - box.left) / scale;
	const sy = offsetY + (region.top - box.top) / scale;
	const sw = Math.max(1, region.width / scale);
	const sh = Math.max(1, region.height / scale);

	const canvas = document.createElement('canvas');
	canvas.width = 16;
	canvas.height = 8;

	const ctx = canvas.getContext('2d', { willReadFrequently: true });

	if (!ctx) {
		return null;
	}

	try {
		ctx.drawImage(img, sx, sy, sw, sh, 0, 0, canvas.width, canvas.height);

		const { data } = ctx.getImageData(0, 0, canvas.width, canvas.height);
		let total = 0;

		for (let i = 0; i < data.length; i += 4) {
			// Rec. 709 luma, close enough for a light/dark decision.
			total += (0.2126 * data[i] + 0.7152 * data[i + 1] + 0.0722 * data[i + 2]) / 255;
		}

		return total / (data.length / 4);
	} catch (error) {
		// A cross-origin image would taint the canvas — keep the default colour.
		return null;
	}
}

export default function initLogoContrast(header) {
	const wordmark = header.querySelector('.wordmark');
	// The homepage uses the `.hero` slideshow; every other page with a header
	// banner (service, business, about) uses the single-image `.bio-banner`.
	const hero = document.querySelector('.hero') || document.querySelector('.bio-banner');

	if (!wordmark || !hero) {
		return;
	}

	function apply(isDark) {
		header.classList.toggle('is-on-dark', isDark);
	}

	function update() {
		const slide = hero.querySelector('.hero__slide.is-active') || hero.querySelector('.hero__slide');
		const img = (slide && slide.querySelector('img')) || hero.querySelector('img');

		if (!img) {
			return;
		}

		if (cache.has(img.currentSrc || img.src)) {
			apply(cache.get(img.currentSrc || img.src));
			return;
		}

		if (!img.complete || !img.naturalWidth) {
			img.addEventListener('load', update, { once: true });
			return;
		}

		const luminance = sampleLuminance(
			img,
			img.getBoundingClientRect(),
			wordmark.getBoundingClientRect()
		);

		if (luminance === null) {
			return;
		}

		const isDark = luminance < DARK_THRESHOLD;
		cache.set(img.currentSrc || img.src, isDark);
		apply(isDark);
	}

	// The slideshow fires this whenever the active slide changes.
	hero.addEventListener('enesdogan:slidechange', update);
	window.addEventListener('resize', update);

	update();
}
