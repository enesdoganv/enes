/**
 * Beacons a view to the REST API once per post per browser session, so
 * "most read" reflects real traffic on a site that's otherwise fully page
 * cached (see inc/view-counter.php for why this can't just happen in PHP).
 */
export default function initViewCounter() {
	const el = document.querySelector('[data-view-track]');
	if (!el || typeof window.enesdoganData === 'undefined') return;

	const postId = el.dataset.viewTrack;
	if (!postId) return;

	const flag = `enesdogan_viewed_${postId}`;
	if (window.sessionStorage.getItem(flag)) return;

	fetch(`${window.enesdoganData.restUrl}enesdogan/v1/view/${postId}`, {
		method: 'POST',
		headers: { 'X-WP-Nonce': window.enesdoganData.nonce },
		keepalive: true,
	})
		.then(() => window.sessionStorage.setItem(flag, '1'))
		.catch(() => {});
}
