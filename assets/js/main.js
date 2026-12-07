/**
 * Core UI Interactions & Global Utilities — Fresh Consultant WordPress Theme
 *
 * Menangani:
 * - State scroll header transparan -> solid
 * - Dropdown navigasi Pelatihan (klik, outside click, Escape)
 * - Quick search bar di header
 * - Mobile navigation drawer
 * - Global toast notification helper (window.fcShowToast)
 */
(function () {
	'use strict';

	const header = document.querySelector('[data-fc-header]');
	const menuToggle = document.querySelector('[data-fc-menu-toggle]');
	const mobileDrawer = document.getElementById('fc-mobile-drawer');
	const searchToggle = document.querySelector('[data-fc-search-toggle]');
	const quickSearch = document.getElementById('fc-quick-search');
	const quickSearchInput = document.getElementById('fc-quick-search-input');
	const dropdowns = document.querySelectorAll('[data-fc-dropdown]');

	/* ----------------------------------------------------------------------
	   1. Dynamic WordPress Admin Bar Offset & Transparent Header Scroll State
	   ---------------------------------------------------------------------- */
	const adminBar = document.getElementById('wpadminbar');
	if (adminBar) {
		const syncAdminBarOffset = function () {
			const rect = adminBar.getBoundingClientRect();
			const offset = Math.max(0, Math.round(rect.bottom));
			document.documentElement.style.setProperty('--fc-admin-bar-offset', offset + 'px');
		};
		syncAdminBarOffset();
		window.addEventListener('scroll', syncAdminBarOffset, { passive: true });
		window.addEventListener('resize', syncAdminBarOffset, { passive: true });
	}

	if (header && header.classList.contains('fc-header--transparent')) {
		const syncHeaderScroll = function () {
			header.classList.toggle('is-scrolled', window.scrollY > 36);
		};
		syncHeaderScroll();
		window.addEventListener('scroll', syncHeaderScroll, { passive: true });
	}

	/* ----------------------------------------------------------------------
	   2. Desktop Dropdown Menu (Click + Keyboard Escape)
	   ---------------------------------------------------------------------- */
	const closeAllDropdowns = function () {
		dropdowns.forEach(function (item) {
			item.classList.remove('is-open');
			const btn = item.querySelector('[data-fc-dropdown-toggle]');
			if (btn) btn.setAttribute('aria-expanded', 'false');
		});
	};

	dropdowns.forEach(function (item) {
		const btn = item.querySelector('[data-fc-dropdown-toggle]');
		if (!btn) return;

		btn.addEventListener('click', function (e) {
			e.stopPropagation();
			const willOpen = !item.classList.contains('is-open');
			closeAllDropdowns();
			if (willOpen) {
				item.classList.add('is-open');
				btn.setAttribute('aria-expanded', 'true');
			}
		});
	});

	document.addEventListener('click', function (e) {
		if (!e.target.closest('[data-fc-dropdown]')) {
			closeAllDropdowns();
		}
	});

	/* ----------------------------------------------------------------------
	   3. Mobile Navigation Drawer
	   ---------------------------------------------------------------------- */
	const setMobileMenuOpen = function (open) {
		if (!menuToggle || !mobileDrawer) return;
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		mobileDrawer.hidden = !open;
	};

	if (menuToggle && mobileDrawer) {
		menuToggle.addEventListener('click', function () {
			const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			if (!isOpen && quickSearch && !quickSearch.hidden) {
				setQuickSearchOpen(false);
			}
			setMobileMenuOpen(!isOpen);
		});

		mobileDrawer.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				setMobileMenuOpen(false);
			});
		});
	}

	/* ----------------------------------------------------------------------
	   4. Quick Search Bar Toggle
	   ---------------------------------------------------------------------- */
	const setQuickSearchOpen = function (open) {
		if (!searchToggle || !quickSearch) return;
		searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		quickSearch.hidden = !open;
		if (open && quickSearchInput) {
			quickSearchInput.focus();
		}
	};

	if (searchToggle && quickSearch) {
		searchToggle.addEventListener('click', function () {
			const isOpen = searchToggle.getAttribute('aria-expanded') === 'true';
			if (!isOpen && mobileDrawer && !mobileDrawer.hidden) {
				setMobileMenuOpen(false);
			}
			setQuickSearchOpen(!isOpen);
		});
	}

	// Tutup overlay dengan tombol Escape
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') {
			closeAllDropdowns();
			setMobileMenuOpen(false);
			setQuickSearchOpen(false);
		}
	});

	/* ----------------------------------------------------------------------
	   5. Global Toast Notification Utility
	   ---------------------------------------------------------------------- */
	window.fcShowToast = function (type, title, message, durationMs) {
		const container = document.getElementById('fc-toast-container');
		if (!container) return;

		const variant = type === 'error' ? 'error' : 'success';
		const timeout = typeof durationMs === 'number' ? durationMs : 5000;

		const toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + variant;
		toast.setAttribute('role', variant === 'error' ? 'alert' : 'status');

		const body = document.createElement('div');
		body.className = 'fc-toast__body';

		const strong = document.createElement('strong');
		strong.className = 'fc-toast__title';
		strong.textContent = title || (variant === 'error' ? 'Terjadi Kesalahan' : 'Berhasil');

		const text = document.createElement('span');
		text.textContent = message || '';

		body.appendChild(strong);
		body.appendChild(text);

		const closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.className = 'fc-toast__close';
		closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
		closeBtn.innerHTML = '&times;';

		const dismiss = function () {
			if (toast.parentNode) {
				toast.parentNode.removeChild(toast);
			}
		};

		closeBtn.addEventListener('click', dismiss);

		toast.appendChild(body);
		toast.appendChild(closeBtn);
		container.appendChild(toast);

		if (timeout > 0) {
			window.setTimeout(dismiss, timeout);
		}
	};
})();
