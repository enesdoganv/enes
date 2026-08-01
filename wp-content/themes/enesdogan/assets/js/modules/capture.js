/**
 * True when the page is loaded for static capture (?print=1). Repeating timers
 * prevent headless Chrome's virtual clock from ever draining.
 */
export function isPrintCapture() {
	try {
		return new URLSearchParams(window.location.search).get('print') === '1';
	} catch (error) {
		return false;
	}
}
