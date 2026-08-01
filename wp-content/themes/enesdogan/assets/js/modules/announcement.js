/**
 * Announcement bar.
 *
 * Dismissal is stored against the **campaign ID**, not a boolean, so shipping a
 * new campaign re-shows the bar to someone who dismissed an older one. The bar
 * ships hidden and is revealed here, so a dismissed bar never flashes.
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

	if (!campaign || readDismissed() === campaign) {
		bar.remove();
		return;
	}

	bar.hidden = false;
	document.body.classList.add('has-announcement');

	bar.querySelector('.announcement__dismiss')?.addEventListener('click', () => {
		writeDismissed(campaign);
		bar.hidden = true;
		document.body.classList.remove('has-announcement');
		bar.remove();
	});
}
