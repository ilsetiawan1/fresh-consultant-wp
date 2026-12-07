/**
 * Katalog Program Pelatihan — Filter Real-Time, Sorting & Pagination
 *
 * Bebas RegEx: menggunakan pencocokan string murni agar ringan, aman, dan mudah dibaca.
 */
(function () {
	'use strict';

	const catalogRoot = document.querySelector('[data-fc-catalog]');
	if (!catalogRoot) return;

	const mobileMediaQuery = window.matchMedia('(max-width: 767px)');
	const tabletMediaQuery = window.matchMedia('(min-width: 768px) and (max-width: 1023px)');
	const getPerPage = function () {
		if (mobileMediaQuery.matches) return 6;
		if (tabletMediaQuery.matches) return 8;
		return 15;
	};
	const prefersReducedMotion =
		window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	let revealObserver = null;
	if (!prefersReducedMotion && 'IntersectionObserver' in window) {
		document.documentElement.classList.add('fc-motion-ready');
		revealObserver = new IntersectionObserver(
			function (entries, observer) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) return;
					const card = entry.target;
					card.classList.remove('is-reveal-pending');
					card.classList.add('is-revealed');
					observer.unobserve(card);
				});
			},
			{ threshold: 0.08, rootMargin: '0px 0px -24px 0px' }
		);
	}

	const form = catalogRoot.querySelector('[data-fc-catalog-form]');
	const searchInput = catalogRoot.querySelector('[data-fc-filter-search]');
	const selectElements = catalogRoot.querySelectorAll('[data-fc-filter-select]');
	const sortSelect = catalogRoot.querySelector('[data-fc-filter-sort]');
	const resetButtons = catalogRoot.querySelectorAll('[data-fc-filter-reset]');
	const emptyState = catalogRoot.querySelector('[data-fc-catalog-empty]');
	const filterModalOpenBtn = catalogRoot.querySelector('[data-fc-filter-modal-open]');
	const filterModalCloseBtns = catalogRoot.querySelectorAll('[data-fc-filter-modal-close]');
	const filterSheet = catalogRoot.querySelector('[data-fc-filter-sheet]');
	const filterBackdrop = catalogRoot.querySelector('.fc-filter-backdrop');
	const filterCountBadge = catalogRoot.querySelector('[data-fc-filter-count]');

	const sectionKeys = ['sertifikasi', 'non-sertifikasi'];
	const sections = {};

	sectionKeys.forEach(function (key) {
		const el = catalogRoot.querySelector('[data-fc-section="' + key + '"]');
		const grid = catalogRoot.querySelector('[data-fc-grid="' + key + '"]');
		const pagination = catalogRoot.querySelector('[data-fc-pagination="' + key + '"]');
		const countEl = catalogRoot.querySelector('[data-fc-section-count="' + key + '"]');
		if (!el || !grid) return;

		const cards = Array.prototype.slice.call(grid.querySelectorAll('[data-fc-card]'));
		cards.forEach(function (card, index) {
			card.dataset.originalOrder = String(index);
		});

		sections[key] = {
			el: el,
			grid: grid,
			pagination: pagination,
			countEl: countEl,
			cards: cards,
			page: 1,
		};
	});

	const state = {
		query: searchInput ? searchInput.value.trim().toLowerCase() : '',
		kategori: '',
		metode: '',
		tipe: '',
		lokasi: '',
		sort: 'default',
	};

	const isFilterActive = function () {
		return Boolean(
			state.query ||
			state.kategori ||
			state.metode ||
			state.tipe ||
			state.lokasi ||
			state.sort !== 'default'
		);
	};

	const syncSelectHighlights = function () {
		let dropdownActiveCount = 0;
		selectElements.forEach(function (sel) {
			const hasVal = Boolean(sel.value);
			sel.classList.toggle('is-active', hasVal);
			if (hasVal) dropdownActiveCount += 1;
		});
		if (sortSelect) {
			const sortChanged = sortSelect.value !== 'default';
			sortSelect.classList.toggle('is-active', sortChanged);
			if (sortChanged) dropdownActiveCount += 1;
		}
		if (filterCountBadge) {
			filterCountBadge.textContent = String(dropdownActiveCount);
			filterCountBadge.hidden = dropdownActiveCount === 0;
		}
		if (filterModalOpenBtn) {
			filterModalOpenBtn.classList.toggle('has-active-filters', dropdownActiveCount > 0);
		}
		const active = isFilterActive();
		resetButtons.forEach(function (btn) {
			if (btn.closest('.fc-filter-row')) {
				btn.hidden = !active;
			}
		});
	};

	const cardMatches = function (card) {
		if (state.query) {
			const haystack = card.dataset.search || '';
			if (haystack.indexOf(state.query) === -1) {
				return false;
			}
		}
		if (state.kategori && card.dataset.kategori !== state.kategori) {
			return false;
		}
		if (state.metode && card.dataset.metode !== state.metode) {
			return false;
		}
		if (state.tipe && card.dataset.tipe !== state.tipe) {
			return false;
		}
		if (state.lokasi && card.dataset.lokasi !== state.lokasi) {
			return false;
		}
		return true;
	};

	const compareCards = function (a, b) {
		if (state.sort === 'date-asc') {
			return (a.dataset.date || '').localeCompare(b.dataset.date || '');
		}
		if (state.sort === 'title-asc') {
			return (a.dataset.title || '').localeCompare(b.dataset.title || '');
		}
		if (state.sort === 'title-desc') {
			return (b.dataset.title || '').localeCompare(a.dataset.title || '');
		}
		return Number(a.dataset.originalOrder || 0) - Number(b.dataset.originalOrder || 0);
	};

	const renderPagination = function (key, totalItems, totalPages) {
		const sec = sections[key];
		if (!sec || !sec.pagination) return;

		sec.pagination.innerHTML = '';
		if (totalItems === 0 || totalPages <= 1) {
			return;
		}

		const createBtn = function (label, targetPage, options) {
			const btn = document.createElement('button');
			btn.type = 'button';
			btn.className = 'fc-page-btn' + (options.nav ? ' fc-page-btn--nav' : '') + (options.active ? ' is-active' : '');
			btn.textContent = label;
			btn.disabled = Boolean(options.disabled);
			if (options.ariaLabel) {
				btn.setAttribute('aria-label', options.ariaLabel);
			}
			if (options.active) {
				btn.setAttribute('aria-current', 'page');
			}
			btn.addEventListener('click', function () {
				if (targetPage < 1 || targetPage > totalPages || targetPage === sec.page) return;
				sec.page = targetPage;
				renderSection(key, true);
				sec.el.scrollIntoView({ behavior: 'smooth', block: 'start' });
			});
			return btn;
		};

		// Tombol Previous
		sec.pagination.appendChild(
			createBtn('\u2039', sec.page - 1, {
				nav: true,
				disabled: sec.page <= 1,
				ariaLabel: 'Halaman sebelumnya',
			})
		);

		// Nomor halaman
		for (let p = 1; p <= totalPages; p += 1) {
			sec.pagination.appendChild(
				createBtn(String(p), p, {
					active: p === sec.page,
					ariaLabel: 'Halaman ' + p,
				})
			);
		}

		// Tombol Next
		sec.pagination.appendChild(
			createBtn('\u203A', sec.page + 1, {
				nav: true,
				disabled: sec.page >= totalPages,
				ariaLabel: 'Halaman berikutnya',
			})
		);
	};

	const renderSection = function (key, animateUpdate) {
		const sec = sections[key];
		if (!sec) return 0;

		const perPage = getPerPage();
		const matched = sec.cards.filter(cardMatches).sort(compareCards);
		const total = matched.length;
		const totalPages = Math.max(1, Math.ceil(total / perPage));

		if (sec.page > totalPages) {
			sec.page = 1;
		}

		const start = (sec.page - 1) * perPage;
		const end = start + perPage;

		// Susun ulang urutan DOM sesuai sorting agar grid mengikuti urutan terbaru
		const fragment = document.createDocumentFragment();
		const matchedSet = new Set(matched);
		let visibleIndex = 0;

		matched.forEach(function (card, idx) {
			const isHidden = idx < start || idx >= end;
			card.hidden = isHidden;
			if (!isHidden) {
				if (revealObserver && !animateUpdate && !card.classList.contains('is-revealed')) {
					card.style.setProperty('--fc-stagger-delay', String((visibleIndex % 6) * 45) + 'ms');
					card.classList.add('is-reveal-pending');
					revealObserver.observe(card);
				} else {
					card.classList.remove('is-reveal-pending');
					card.classList.add('is-revealed');
					card.style.removeProperty('--fc-stagger-delay');
				}
				visibleIndex += 1;
			}
			fragment.appendChild(card);
		});

		sec.cards.forEach(function (card) {
			if (!matchedSet.has(card)) {
				card.hidden = true;
				fragment.appendChild(card);
			}
		});

		sec.grid.appendChild(fragment);

		if (animateUpdate && !prefersReducedMotion) {
			sec.grid.classList.remove('is-updating');
			void sec.grid.offsetWidth;
			sec.grid.classList.add('is-updating');
		}

		if (sec.countEl) {
			sec.countEl.textContent = total + ' Program';
		}

		sec.el.hidden = total === 0;
		renderPagination(key, total, totalPages);

		return total;
	};

	const applyAllFilters = function (resetPages, animateUpdate) {
		let grandTotal = 0;
		sectionKeys.forEach(function (key) {
			if (resetPages && sections[key]) {
				sections[key].page = 1;
			}
			grandTotal += renderSection(key, Boolean(animateUpdate));
		});

		if (emptyState) {
			emptyState.hidden = grandTotal > 0;
		}
		syncSelectHighlights();
	};

	/* Event Listeners */
	if (form) {
		form.addEventListener('submit', function (e) {
			e.preventDefault();
			state.query = searchInput ? searchInput.value.trim().toLowerCase() : '';
			applyAllFilters(true, true);
		});
	}

	if (searchInput) {
		searchInput.addEventListener('input', function () {
			state.query = searchInput.value.trim().toLowerCase();
			applyAllFilters(true, true);
		});
	}

	selectElements.forEach(function (sel) {
		sel.addEventListener('change', function () {
			const key = sel.getAttribute('data-fc-filter-select');
			if (key) {
				state[key] = sel.value;
				applyAllFilters(true, true);
			}
		});
	});

	if (sortSelect) {
		sortSelect.addEventListener('change', function () {
			state.sort = sortSelect.value;
			applyAllFilters(true, true);
		});
	}

	resetButtons.forEach(function (btn) {
		btn.addEventListener('click', function () {
			state.query = '';
			state.kategori = '';
			state.metode = '';
			state.tipe = '';
			state.lokasi = '';
			state.sort = 'default';

			if (searchInput) searchInput.value = '';
			selectElements.forEach(function (sel) {
				sel.value = '';
			});
			if (sortSelect) sortSelect.value = 'default';

			applyAllFilters(true, true);
		});
	});

	/* Mobile Filter Bottom Sheet Modal */
	const setFilterModalOpen = function (open) {
		if (!filterSheet) return;
		filterSheet.classList.toggle('is-open', open);
		if (filterBackdrop) {
			filterBackdrop.classList.toggle('is-open', open);
			filterBackdrop.setAttribute('aria-hidden', open ? 'false' : 'true');
		}
		if (filterModalOpenBtn) {
			filterModalOpenBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
		document.body.classList.toggle('fc-filter-modal-open', open);
	};

	if (filterModalOpenBtn && filterSheet) {
		filterModalOpenBtn.addEventListener('click', function () {
			const isOpen = filterSheet.classList.contains('is-open');
			setFilterModalOpen(!isOpen);
		});

		filterModalCloseBtns.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setFilterModalOpen(false);
			});
		});

		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && filterSheet.classList.contains('is-open')) {
				setFilterModalOpen(false);
			}
		});
	}

	// Re-render pagination otomatis saat viewport berpindah antar 3 breakpoint (Mobile 6 / Tablet 8 / Desktop 15)
	const handleViewportChange = function () {
		if (!mobileMediaQuery.matches) {
			setFilterModalOpen(false);
		}
		applyAllFilters(true, false);
	};
	[mobileMediaQuery, tabletMediaQuery].forEach(function (mq) {
		if (typeof mq.addEventListener === 'function') {
			mq.addEventListener('change', handleViewportChange);
		} else if (typeof mq.addListener === 'function') {
			mq.addListener(handleViewportChange);
		}
	});

	// Render awal saat halaman dibuka (menggunakan scroll-reveal stagger IntersectionObserver)
	applyAllFilters(true, false);
})();
