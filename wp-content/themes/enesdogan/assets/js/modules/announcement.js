/**
 * Announcement bar.
 *
 * Dismissal is stored against the **campaign ID**, not a boolean, so shipping a
 * new campaign re-shows the bar to someone who dismissed an older one. The bar
 * ships visible; a dismissed campaign is hidden by an inline head script before
 * the first paint, so neither state causes a layout shift.
 */

const STORAGE_KEY = 'enesdogan:announcement:dismissed';

function readDismissed() {
	try {
		return window.localStorage.getItem(STORAGE_KEY);
	} catch (error) {
		// Private mode or blocked storage: treat as never dismissed.
		return null;
	}
}

function writeDismissed(campaign) {
	try {
		window.localStorage.setItem(STORAGE_KEY, campaign);
	} catch (error) {
		// Nothing to do — the bar simply reappears next visit.
	}
}

export default function initAnnouncement() {
	const bar = document.querySelector('.announcement');

	if (!bar) {
		return;
	}

	const campaign = bar.dataset.campaign;

	/*
	 * The head script has already hidden a dismissed campaign before paint, so
	 * there is nothing to reveal here — only the element to clean up.
	 */
	if (!campaign || readDismissed() === campaign) {
		bar.remove();
		return;
	}

	document.body.classList.add('has-announcement');

	/*
	 * --announce-h is a static guess (see 00-tokens.css) used only so the hero
	 * has something to size against before this runs. The real bar height
	 * varies with copy length, viewport width, and font swap, so anything
	 * relying on the guess (the hero's calc(100vh - announce-h)) drifts out of
	 * sync and either overflows or leaves a gap. Measure the actual bar and
	 * keep the CSS variable pinned to it.
	 */
	function syncHeight() {
		document.documentElement.style.setProperty('--announce-h', `${bar.offsetHeight}px`);
	}

	syncHeight();

	if ('ResizeObserver' in window) {
		new ResizeObserver(syncHeight).observe(bar);
	} else {
		window.addEventListener('resize', syncHeight);
	}

	// Custom fonts can swap in after the first measurement and change wrapping.
	document.fonts?.ready?.then(syncHeight);

	bar.querySelector('.announcement__dismiss')?.addEventListener('click', () => {
		writeDismissed(campaign);
		document.body.classList.remove('has-announcement');
		// Same switch the head script uses, so the hero reclaims the height.
		document.documentElement.classList.add('announcement-dismissed');
		bar.remove();
	});
}
