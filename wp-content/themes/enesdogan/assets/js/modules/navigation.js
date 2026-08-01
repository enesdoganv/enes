/**
 * Navigation: mobile overlay and keyboard-accessible dropdowns.
 *
 * Hover opens the submenus on desktop (CSS handles that). This module adds the
 * parts hover cannot do: keyboard operation, Escape to close, focus trapping in
 * the mobile overlay, and restoring focus when it closes.
 */

export default function initNavigation() {
	const toggle = document.querySelector('.nav-toggle');
	const nav = document.querySelector('.nav-primary');

	if (!nav) {
		return;
	}

	const i18n = window.enesdoganData?.i18n ?? {};

	/* --- Mobile overlay ------------------------------------------------ */

	function setOverlay(open) {
		if (!toggle) {
			return;
		}

		toggle.setAttribute('aria-expanded', String(open));
		nav.classList.toggle('is-open', open);
		document.documentElement.style.overflow = open ? 'hidden' : '';

		const label = toggle.querySelector('.screen-reader-text');
		if (label) {
			label.textContent = open ? i18n.closeMenu ?? 'Fermer le menu' : i18n.openMenu ?? 'Ouvrir le menu';
		}

		if (open) {
			nav.querySelector('a')?.focus();
		}
	}

	toggle?.addEventListener('click', () => {
		setOverlay(toggle.getAttribute('aria-expanded') !== 'true');
	});

	/* --- Submenu toggles ----------------------------------------------- */

	const submenuToggles = Array.from(nav.querySelectorAll('.nav-primary__submenu-toggle'));

	function closeAllSubmenus(except = null) {
		submenuToggles.forEach((btn) => {
			if (btn === except) {
				return;
			}
			btn.setAttribute('aria-expanded', 'false');
			btn.closest('li')?.classList.remove('is-open');
		});
	}

	submenuToggles.forEach((btn) => {
		btn.addEventListener('click', (event) => {
			event.preventDefault();

			const item = btn.closest('li');
			const open = btn.getAttribute('aria-expanded') === 'true';

			closeAllSubmenus(btn);
			btn.setAttribute('aria-expanded', String(!open));
			item?.classList.toggle('is-open', !open);
		});
	});

	/* --- Escape and outside click --------------------------------------- */

	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') {
			return;
		}

		if (nav.classList.contains('is-open')) {
			setOverlay(false);
			toggle?.focus();
			return;
		}

		const openToggle = submenuToggles.find((btn) => btn.getAttribute('aria-expanded') === 'true');

		if (openToggle) {
			closeAllSubmenus();
			openToggle.focus();
		}
	});

	document.addEventListener('click', (event) => {
		if (!nav.contains(event.target) && !toggle?.contains(event.target)) {
			closeAllSubmenus();
		}
	});

	/* --- Focus trap while the overlay is open ---------------------------- */

	nav.addEventListener('keydown', (event) => {
		if (event.key !== 'Tab' || !nav.classList.contains('is-open')) {
			return;
		}

		const focusable = Array.from(
			nav.querySelectorAll('a[href], button:not([disabled])')
		).filter((el) => el.offsetParent !== null);

		if (focusable.length === 0) {
			return;
		}

		const first = focusable[0];
		const last = focusable[focusable.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	});

	// Leaving the mobile breakpoint must not strand the overlay open.
	window.matchMedia('(min-width: 62em)').addEventListener?.('change', (event) => {
		if (event.matches) {
			setOverlay(false);
			closeAllSubmenus();
		}
	});
}
