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
	const drawerBackdrop = document.querySelector('[data-fc-drawer-backdrop]');
	const searchToggle = document.querySelector('[data-fc-search-toggle]');
	const searchModal = document.querySelector('[data-fc-search-modal]');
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
	   3. Scroll Lock Helper (Kompensasi Lebar Scrollbar) & Slide-Over Drawer
	   ---------------------------------------------------------------------- */
	let isScrollLocked = false;

	const syncOverlayScrollLock = function () {
		const drawerOpen = Boolean(mobileDrawer && mobileDrawer.classList.contains('is-open'));
		const searchOpen = Boolean(searchModal && searchModal.classList.contains('is-open'));
		const shouldLock = drawerOpen || searchOpen;

		if (shouldLock && !isScrollLocked) {
			const beforeWidth = document.documentElement.clientWidth;
			document.body.classList.toggle('fc-drawer-open', drawerOpen);
			document.body.classList.toggle('fc-search-open', searchOpen);
			const afterWidth = document.documentElement.clientWidth;
			const widthDiff = Math.max(0, afterWidth - beforeWidth);

			if (widthDiff > 0) {
				document.body.style.paddingRight = widthDiff + 'px';
				if (header) {
					header.style.paddingRight = widthDiff + 'px';
				}
			}
			isScrollLocked = true;
			return;
		}

		document.body.classList.toggle('fc-drawer-open', drawerOpen);
		document.body.classList.toggle('fc-search-open', searchOpen);

		if (!shouldLock && isScrollLocked) {
			document.body.style.paddingRight = '';
			if (header) {
				header.style.paddingRight = '';
			}
			isScrollLocked = false;
		}
	};

	const setMobileMenuOpen = function (open) {
		if (!menuToggle || !mobileDrawer) return;
		menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		mobileDrawer.classList.toggle('is-open', open);
		mobileDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
		if (open) {
			mobileDrawer.removeAttribute('inert');
		} else {
			mobileDrawer.setAttribute('inert', '');
		}
		if (drawerBackdrop) {
			drawerBackdrop.classList.toggle('is-open', open);
			drawerBackdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
		}
		syncOverlayScrollLock();
	};

	if (menuToggle && mobileDrawer) {
		menuToggle.addEventListener('click', function () {
			const isOpen = menuToggle.getAttribute('aria-expanded') === 'true';
			if (!isOpen && searchModal && searchModal.classList.contains('is-open')) {
				setQuickSearchOpen(false);
			}
			setMobileMenuOpen(!isOpen);
		});

		if (drawerBackdrop) {
			drawerBackdrop.addEventListener('click', function () {
				setMobileMenuOpen(false);
			});
		}

		mobileDrawer.querySelectorAll('a').forEach(function (link) {
			link.addEventListener('click', function () {
				setMobileMenuOpen(false);
			});
		});

		window.addEventListener(
			'resize',
			function () {
				if (window.innerWidth > 960 && mobileDrawer.classList.contains('is-open')) {
					setMobileMenuOpen(false);
				}
			},
			{ passive: true }
		);
	}

	/* ----------------------------------------------------------------------
	   4. Centered Search Modal Overlay + Live Search Preview (0% RegEx)
	   ---------------------------------------------------------------------- */
	let searchIndex = [];
	const searchResultsList = searchModal ? searchModal.querySelector('[data-fc-search-results]') : null;
	const searchEmptyMsg = searchModal ? searchModal.querySelector('[data-fc-search-empty]') : null;
	const searchSectionLabel = searchModal ? searchModal.querySelector('[data-fc-search-label]') : null;

	if (searchModal) {
		try {
			const rawJson = searchModal.getAttribute('data-fc-search-index');
			if (rawJson) {
				const parsed = JSON.parse(rawJson);
				if (Array.isArray(parsed)) {
					searchIndex = parsed;
				}
			}
		} catch (err) {
			searchIndex = [];
		}
	}

	const renderSearchPreview = function (rawQuery) {
		if (!searchResultsList) return;

		const query = (rawQuery || '').trim().toLowerCase();
		const matches = [];

		for (let i = 0; i < searchIndex.length; i += 1) {
			const item = searchIndex[i];
			if (!query) {
				matches.push(item);
			} else {
				const haystack = (
					(item.judul || '') +
					' ' +
					(item.kategori || '') +
					' ' +
					(item.metode || '') +
					' ' +
					(item.lokasi || '')
				).toLowerCase();
				if (haystack.indexOf(query) !== -1) {
					matches.push(item);
				}
			}
			if (matches.length >= 5) break;
		}

		searchResultsList.innerHTML = '';

		if (searchSectionLabel) {
			searchSectionLabel.textContent = query ? 'Hasil Pencarian (' + matches.length + ')' : 'Pelatihan Populer';
		}

		if (searchEmptyMsg) {
			searchEmptyMsg.hidden = matches.length > 0;
		}

		const fragment = document.createDocumentFragment();
		matches.forEach(function (item) {
			const li = document.createElement('li');

			const link = document.createElement('a');
			link.className = 'fc-search-result-item';
			link.href = item.url || '#';

			const info = document.createElement('span');
			info.className = 'fc-search-result-item__info';

			const title = document.createElement('span');
			title.className = 'fc-search-result-item__title';
			title.textContent = item.judul || '';

			const meta = document.createElement('span');
			meta.className = 'fc-search-result-item__meta';
			meta.textContent = (item.kategori || '') + ' | ' + (item.lokasi || '');

			info.appendChild(title);
			info.appendChild(meta);

			const badge = document.createElement('span');
			badge.className = 'fc-search-result-item__badge';
			badge.textContent = item.metode || '';

			link.appendChild(info);
			link.appendChild(badge);
			li.appendChild(link);
			fragment.appendChild(li);
		});

		searchResultsList.appendChild(fragment);
	};

	const setQuickSearchOpen = function (open) {
		if (!searchModal) return;
		if (searchToggle) {
			searchToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		searchModal.classList.toggle('is-open', open);
		searchModal.setAttribute('aria-hidden', open ? 'false' : 'true');
		syncOverlayScrollLock();

		if (open) {
			renderSearchPreview(quickSearchInput ? quickSearchInput.value : '');
			if (quickSearchInput) {
				window.setTimeout(function () {
					quickSearchInput.focus();
				}, 40);
			}
		}
	};

	if (searchToggle && searchModal) {
		searchToggle.addEventListener('click', function () {
			const isOpen = searchModal.classList.contains('is-open');
			if (!isOpen && mobileDrawer && mobileDrawer.classList.contains('is-open')) {
				setMobileMenuOpen(false);
			}
			setQuickSearchOpen(!isOpen);
		});

		searchModal.querySelectorAll('[data-fc-search-close]').forEach(function (btn) {
			btn.addEventListener('click', function () {
				setQuickSearchOpen(false);
			});
		});

		if (quickSearchInput) {
			quickSearchInput.addEventListener('input', function () {
				renderSearchPreview(quickSearchInput.value);
			});
		}
	}

	// Shortcut Ctrl+K / Cmd+K & Escape untuk menutup overlay
	document.addEventListener('keydown', function (e) {
		if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
			if (searchModal) {
				e.preventDefault();
				const isOpen = searchModal.classList.contains('is-open');
				if (!isOpen && mobileDrawer && mobileDrawer.classList.contains('is-open')) {
					setMobileMenuOpen(false);
				}
				setQuickSearchOpen(!isOpen);
			}
			return;
		}

		if (e.key === 'Escape') {
			closeAllDropdowns();
			setMobileMenuOpen(false);
			setQuickSearchOpen(false);
		}
	});

	/* ----------------------------------------------------------------------
	   5. Global Toast Notification Utility (Soft-Pastel Alert)
	      Signature: window.fcShowToast(title, message, type, durationMs)
	   ---------------------------------------------------------------------- */
	window.fcShowToast = function (title, message, type, durationMs) {
		const container = document.getElementById('fc-toast-container');
		if (!container) return;

		const variant = type === 'error' ? 'error' : 'success';
		const timeout = typeof durationMs === 'number' ? durationMs : 5000;

		const toast = document.createElement('div');
		toast.className = 'fc-toast fc-toast--' + variant;
		toast.setAttribute('role', variant === 'error' ? 'alert' : 'status');

		const badge = document.createElement('span');
		badge.className = 'fc-toast__badge';
		badge.setAttribute('aria-hidden', 'true');
		badge.innerHTML =
			variant === 'error'
				? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M10.29 3.86L1.82 18A2 2 0 0 0 3.53 21H20.47A2 2 0 0 0 22.18 18L13.71 3.86A2 2 0 0 0 10.29 3.86Z" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round"/><path d="M12 9V13.2" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="12" cy="16.8" r="1.1" fill="currentColor"/></svg>'
				: '<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9.5" stroke="currentColor" stroke-width="1.9"/><path d="M8.5 12.2L10.9 14.6L15.8 9.6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';

		const body = document.createElement('div');
		body.className = 'fc-toast__body';

		const titleEl = document.createElement('strong');
		titleEl.className = 'fc-toast__title';
		titleEl.textContent = title || (variant === 'error' ? 'Terjadi Kesalahan' : 'Berhasil');

		const msgEl = document.createElement('p');
		msgEl.className = 'fc-toast__message';
		msgEl.textContent = message || '';

		body.appendChild(titleEl);
		if (message) {
			body.appendChild(msgEl);
		}

		const closeBtn = document.createElement('button');
		closeBtn.type = 'button';
		closeBtn.className = 'fc-toast__close';
		closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
		closeBtn.innerHTML = '&times;';

		const prefersReducedMotion =
			window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		let isDismissed = false;
		let autoTimer = null;

		const dismiss = function () {
			if (isDismissed) return;
			isDismissed = true;
			if (autoTimer) {
				window.clearTimeout(autoTimer);
			}
			toast.classList.remove('is-visible');
			toast.classList.add('is-leaving');
			const exitDelay = prefersReducedMotion ? 0 : 260;
			window.setTimeout(function () {
				if (toast.parentNode) {
					toast.parentNode.removeChild(toast);
				}
			}, exitDelay);
		};

		closeBtn.addEventListener('click', dismiss);

		toast.appendChild(badge);
		toast.appendChild(body);
		toast.appendChild(closeBtn);
		container.appendChild(toast);

		window.requestAnimationFrame(function () {
			toast.classList.add('is-visible');
		});

		if (timeout > 0) {
			autoTimer = window.setTimeout(dismiss, timeout);
		}
	};
})();
