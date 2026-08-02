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

	bar.querySelector('.announcement__dismiss')?.addEventListener('click', () => {
		writeDismissed(campaign);
		document.body.classList.remove('has-announcement');
		// Same switch the head script uses, so the hero reclaims the height.
		document.documentElement.classList.add('announcement-dismissed');
		bar.remove();
	});
}
