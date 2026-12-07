/**
 * Interaksi Halaman Detail Pelatihan — Fresh Consultant WordPress Theme
 *
 * Menangani:
 * - Accordion interaktif Modul yang Dipelajari
 * - Scroll-spy aktif pada Sticky Anchor Tabs
 * - Validasi form sidebar (0% RegEx) + submit AJAX / toast notifikasi
 * - Scroll-reveal stagger IntersectionObserver pada 3 kartu rekomendasi
 */
(function () {
	'use strict';

	const detailRoot = document.querySelector('[data-fc-detail-page]');
	if (!detailRoot) return;

	const prefersReducedMotion =
		window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	/* ----------------------------------------------------------------------
	   1. Accordion Modul Kurikulum
	   ---------------------------------------------------------------------- */
	const accordions = detailRoot.querySelectorAll('[data-fc-accordion]');
	accordions.forEach(function (acc) {
		const trigger = acc.querySelector('[data-fc-accordion-trigger]');
		if (!trigger) return;

		trigger.addEventListener('click', function () {
			const isOpen = acc.classList.contains('is-open');
			acc.classList.toggle('is-open', !isOpen);
			trigger.setAttribute('aria-expanded', isOpen ? 'false' : 'true');
		});
	});

	/* ----------------------------------------------------------------------
	   2. Sticky Anchor Tabs Scroll-Spy
	   ---------------------------------------------------------------------- */
	const tabLinks = Array.prototype.slice.call(detailRoot.querySelectorAll('[data-fc-tab-link]'));
	const spySections = Array.prototype.slice.call(detailRoot.querySelectorAll('[data-fc-spy-section]'));

	const setActiveTab = function (sectionId) {
		tabLinks.forEach(function (link) {
			const isMatch = link.getAttribute('data-fc-tab-link') === sectionId;
			link.classList.toggle('is-active', isMatch);
			if (isMatch) {
				link.setAttribute('aria-current', 'location');
			} else {
				link.removeAttribute('aria-current');
			}
		});
	};

	tabLinks.forEach(function (link) {
		link.addEventListener('click', function () {
			const targetId = link.getAttribute('data-fc-tab-link');
			if (targetId) {
				setActiveTab(targetId);
			}
		});
	});

	if (spySections.length > 0 && tabLinks.length > 0) {
		const updateActiveSectionOnScroll = function () {
			const scrollThreshold = 190;
			let activeId = spySections[0].getAttribute('data-fc-spy-section');

			for (let i = 0; i < spySections.length; i += 1) {
				const rect = spySections[i].getBoundingClientRect();
				if (rect.top <= scrollThreshold) {
					activeId = spySections[i].getAttribute('data-fc-spy-section');
				}
			}

			if (activeId) {
				setActiveTab(activeId);
			}
		};

		updateActiveSectionOnScroll();
		window.addEventListener('scroll', updateActiveSectionOnScroll, { passive: true });
	}

	/* ----------------------------------------------------------------------
	   3. Scroll-Reveal Menyeluruh (Blok Konten, Accordion, Sidebar & Rekomendasi)
	   ---------------------------------------------------------------------- */
	if (!prefersReducedMotion && 'IntersectionObserver' in window) {
		document.documentElement.classList.add('fc-motion-ready');

		const revealBlocks = Array.prototype.slice.call(
			detailRoot.querySelectorAll(
				'#overview, #kurikulum, [data-fc-accordion], #persyaratan, #fasilitas, #training-method, #jadwal, .fc-detail-sidebar'
			)
		);
		const relatedCards = Array.prototype.slice.call(
			detailRoot.querySelectorAll('[data-fc-related-grid] [data-fc-card]')
		);

		const revealObserver = new IntersectionObserver(
			function (entries, observer) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) return;
					const el = entry.target;
					el.classList.remove('is-reveal-pending');
					el.classList.add('is-revealed');
					observer.unobserve(el);
				});
			},
			{ threshold: 0.06, rootMargin: '0px 0px -16px 0px' }
		);

		const registerReveal = function (el, delayMs, isGenericBlock) {
			if (isGenericBlock) {
				el.classList.add('fc-reveal-item');
			}
			const rect = el.getBoundingClientRect();
			const alreadyInView = rect.top < window.innerHeight * 0.96 && rect.bottom > 0;

			if (alreadyInView) {
				el.classList.remove('is-reveal-pending');
				el.classList.add('is-revealed');
				return;
			}

			if (delayMs > 0) {
				el.style.setProperty('--fc-stagger-delay', String(delayMs) + 'ms');
			}
			el.classList.add('is-reveal-pending');
			revealObserver.observe(el);
		};

		let accordionIndex = 0;
		revealBlocks.forEach(function (el) {
			let delay = 0;
			if (el.hasAttribute('data-fc-accordion')) {
				delay = accordionIndex * 55;
				accordionIndex += 1;
			}
			registerReveal(el, delay, true);
		});

		relatedCards.forEach(function (card, idx) {
			registerReveal(card, idx * 65, false);
		});
	}

	/* ----------------------------------------------------------------------
	   4. Validasi Form Sidebar (0% RegEx) & Submit AJAX
	   ---------------------------------------------------------------------- */
	const sidebarForm = detailRoot.querySelector('[data-fc-sidebar-form]');

	const isValidEmail = function (inputEl) {
		const val = inputEl.value.trim();
		if (!val) return false;
		const atIndex = val.indexOf('@');
		const dotIndex = val.lastIndexOf('.');
		if (atIndex < 1 || dotIndex <= atIndex + 1 || dotIndex >= val.length - 1) {
			return false;
		}
		if (val.indexOf(' ') !== -1) {
			return false;
		}
		return inputEl.checkValidity();
	};

	const stripNonDigits = function (raw) {
		let result = '';
		for (let i = 0; i < raw.length; i += 1) {
			const ch = raw.charAt(i);
			if (ch >= '0' && ch <= '9') {
				result += ch;
			}
		}
		return result;
	};

	const isValidIndonesianPhone = function (raw) {
		const trimmed = raw.trim();
		if (!trimmed) return false;

		for (let i = 0; i < trimmed.length; i += 1) {
			const ch = trimmed.charAt(i);
			if (ch < '0' || ch > '9') {
				return false;
			}
		}

		if (trimmed.length < 9 || trimmed.length > 15) {
			return false;
		}

		return trimmed.startsWith('08') || trimmed.startsWith('628');
	};

	if (sidebarForm) {
		const submitBtn = sidebarForm.querySelector('[data-fc-submit-btn]');
		const fields = sidebarForm.querySelectorAll('input[required], textarea[required]');

		const setFieldError = function (field, message) {
			const errEl = sidebarForm.querySelector('[data-fc-error-for="' + field.name + '"]');
			field.classList.toggle('is-invalid', Boolean(message));
			field.setAttribute('aria-invalid', message ? 'true' : 'false');
			if (errEl) {
				errEl.textContent = message || '';
			}
		};

		const validateField = function (field) {
			const val = field.value.trim();
			if (!val) {
				setFieldError(field, 'Kolom ini wajib diisi.');
				return false;
			}
			if (field.name === 'email' && !isValidEmail(field)) {
				setFieldError(field, 'Format email tidak valid (contoh: nama@perusahaan.com).');
				return false;
			}
			if (field.name === 'no_hp' && !isValidIndonesianPhone(val)) {
				setFieldError(field, 'Masukkan nomor HP angka murni 9–15 digit diawali 08 atau 628.');
				return false;
			}
			setFieldError(field, '');
			return true;
		};

		const sidebarPhoneInput = sidebarForm.elements.no_hp;
		if (sidebarPhoneInput) {
			sidebarPhoneInput.addEventListener('input', function () {
				const cleaned = stripNonDigits(sidebarPhoneInput.value);
				if (sidebarPhoneInput.value !== cleaned) {
					sidebarPhoneInput.value = cleaned;
				}
			});
		}

		fields.forEach(function (field) {
			field.addEventListener('blur', function () {
				validateField(field);
			});
			field.addEventListener('input', function () {
				if (field.classList.contains('is-invalid')) {
					validateField(field);
				}
			});
		});

		sidebarForm.addEventListener('submit', function (e) {
			e.preventDefault();

			let firstInvalid = null;
			let allValid = true;

			const sidebarPhoneInput = sidebarForm.elements.no_hp;
		if (sidebarPhoneInput) {
			sidebarPhoneInput.addEventListener('input', function () {
				const cleaned = stripNonDigits(sidebarPhoneInput.value);
				if (sidebarPhoneInput.value !== cleaned) {
					sidebarPhoneInput.value = cleaned;
				}
			});
		}

		fields.forEach(function (field) {
				const ok = validateField(field);
				if (!ok) {
					allValid = false;
					if (!firstInvalid) firstInvalid = field;
				}
			});

			if (!allValid) {
				if (firstInvalid) firstInvalid.focus();
				if (typeof window.fcShowToast === 'function') {
					window.fcShowToast(
						'error',
						'Periksa Data Anda',
						'Mohon lengkapi seluruh kolom wajib dengan format yang benar.'
					);
				}
				return;
			}

			const originalLabel = submitBtn ? submitBtn.textContent : 'Daftar Pelatihan Sekarang';
			if (submitBtn) {
				submitBtn.disabled = true;
				submitBtn.textContent = 'Mengirim Pendaftaran...';
			}

			const formData = new FormData(sidebarForm);
			formData.append('action', 'fc_submit_registration');
			if (window.fcThemeConfig && window.fcThemeConfig.nonce) {
				formData.append('nonce', window.fcThemeConfig.nonce);
			}

			const ajaxUrl = window.fcThemeConfig ? window.fcThemeConfig.ajaxUrl : '';

			const handleSuccess = function (refCode, msg) {
				const defaultTitleInput = sidebarForm.querySelector('#fc-sidebar-judul');
				const keepTitle = defaultTitleInput ? defaultTitleInput.value : '';
				sidebarForm.reset();
				if (defaultTitleInput) {
					defaultTitleInput.value = keepTitle;
				}
				const subtext = refCode
					? 'No. Ref: ' + refCode
					: msg || 'Tim Fresh Consultant akan segera menghubungi Anda.';
				if (typeof window.fcShowToast === 'function') {
					window.fcShowToast('success', 'Pendaftaran Berhasil', subtext);
				}
			};

			if (!ajaxUrl) {
				handleSuccess();
				if (submitBtn) {
					submitBtn.disabled = false;
					submitBtn.textContent = originalLabel;
				}
				return;
			}

			fetch(ajaxUrl, {
				method: 'POST',
				body: formData,
				credentials: 'same-origin',
			})
				.then(function (res) {
					return res.json();
				})
				.then(function (json) {
					if (json && json.success) {
						const refCode = json.data && json.data.reference_code ? json.data.reference_code : '';
						const msg = json.data && json.data.message ? json.data.message : '';
						handleSuccess(refCode, msg);
						return;
					}

					if (json && json.data && json.data.field_errors) {
						Object.keys(json.data.field_errors).forEach(function (key) {
							const fieldEl = sidebarForm.elements[key];
							if (fieldEl) {
								setFieldError(fieldEl, json.data.field_errors[key]);
							}
						});
					}

					const errMsg =
						json && json.data && json.data.message
							? json.data.message
							: 'Terjadi kendala saat mengirim pendaftaran. Silakan coba lagi.';
					if (typeof window.fcShowToast === 'function') {
						window.fcShowToast('error', 'Pendaftaran Gagal', errMsg);
					}
				})
				.catch(function () {
					if (typeof window.fcShowToast === 'function') {
						window.fcShowToast(
							'error',
							'Koneksi Terputus',
							'Gagal menghubungi server. Silakan periksa koneksi Anda.'
						);
					}
				})
				.finally(function () {
					if (submitBtn) {
						submitBtn.disabled = false;
						submitBtn.textContent = originalLabel;
					}
				});
		});
	}
})();
