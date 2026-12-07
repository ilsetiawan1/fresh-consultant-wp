/**
 * Multi-Step Registration Wizard — Fresh Consultant WordPress Theme
 *
 * Menangani:
 * - Navigasi 3 langkah (Kebutuhan Pelatihan -> Data Kontak & Jadwal -> Konfirmasi)
 * - Validasi input per langkah (0% RegEx)
 * - Scroll halus ke atas .fc-reg-card di mobile/tablet + fokus aksesibel saat pindah langkah
 * - Pengisian otomatis ringkasan Langkah 3
 * - Submit AJAX ke inc/form-handler.php + toast notifikasi sukses/gagal
 */
(function () {
	'use strict';

	const regPage = document.querySelector('[data-fc-registration-page]');
	if (!regPage) return;

	const regCard = regPage.querySelector('[data-fc-reg-card]');
	const regHeader = regPage.querySelector('[data-fc-reg-header]');
	const form = regPage.querySelector('[data-fc-wizard-form]');
	const progressBar = regPage.querySelector('[data-fc-progress-bar]');
	const progressSegments = regPage.querySelectorAll('[data-fc-progress-seg]');
	const stepCounter = regPage.querySelector('[data-fc-step-counter]');
	const stepLabel = regPage.querySelector('[data-fc-step-label]');
	const stepEls = Array.prototype.slice.call(regPage.querySelectorAll('[data-fc-step]'));
	const successPanel = regPage.querySelector('[data-fc-reg-success]');
	const successHeading = regPage.querySelector('[data-fc-success-heading]');
	const refCodeEl = regPage.querySelector('[data-fc-ref-code]');
	const submitBtn = regPage.querySelector('[data-fc-wizard-submit]');
	const resetWizardBtn = regPage.querySelector('[data-fc-reset-wizard]');

	if (!form || stepEls.length === 0) return;

	const prefersReducedMotion =
		window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	let currentStep = 1;

	/* ----------------------------------------------------------------------
	   1. Validation Helpers (0% RegEx)
	   ---------------------------------------------------------------------- */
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

	const setFieldError = function (fieldName, message) {
		const field = form.elements[fieldName];
		const errEl = form.querySelector('[data-fc-error-for="' + fieldName + '"]');
		if (field && field.classList) {
			field.classList.toggle('is-invalid', Boolean(message));
			field.setAttribute('aria-invalid', message ? 'true' : 'false');
		}
		if (errEl) {
			errEl.textContent = message || '';
		}
	};

	const validateField = function (field) {
		if (!field || !field.name) return true;

		if (field.type === 'checkbox') {
			if (field.required && !field.checked) {
				setFieldError(field.name, 'Anda wajib menyetujui konfirmasi kebenaran data.');
				return false;
			}
			setFieldError(field.name, '');
			return true;
		}

		const val = (field.value || '').trim();
		if (field.required && !val) {
			setFieldError(field.name, 'Kolom ini wajib diisi.');
			return false;
		}

		if (field.name === 'jumlah_peserta' && val) {
			const num = Number(val);
			if (!Number.isInteger(num) || num < 1) {
				setFieldError(field.name, 'Jumlah peserta minimal 1 orang.');
				return false;
			}
		}

		if (field.name === 'email' && val && !isValidEmail(field)) {
			setFieldError(field.name, 'Format email tidak valid (contoh: nama@perusahaan.com).');
			return false;
		}

		if (field.name === 'no_hp' && val && !isValidIndonesianPhone(val)) {
			setFieldError(field.name, 'Masukkan nomor HP angka murni 9–15 digit diawali 08 atau 628.');
			return false;
		}

		setFieldError(field.name, '');
		return true;
	};

	const validateStep = function (stepNumber) {
		const stepEl = form.querySelector('[data-fc-step="' + stepNumber + '"]');
		if (!stepEl) return true;

		const requiredFields = stepEl.querySelectorAll('input[required], select[required], textarea[required]');
		let firstInvalid = null;
		let allValid = true;

		requiredFields.forEach(function (field) {
			const ok = validateField(field);
			if (!ok) {
				allValid = false;
				if (!firstInvalid) firstInvalid = field;
			}
		});

		if (!allValid && firstInvalid) {
			firstInvalid.focus();
			if (typeof window.fcShowToast === 'function') {
				window.fcShowToast(
					'error',
					'Lengkapi Data Wajib',
					'Mohon isi seluruh kolom wajib pada langkah ini dengan format yang benar.'
				);
			}
		}

		return allValid;
	};

	/* ----------------------------------------------------------------------
	   2. Populate Step 3 Summary
	   ---------------------------------------------------------------------- */
	const populateSummary = function () {
		const getVal = function (name) {
			const el = form.elements[name];
			return el ? (el.value || '').trim() : '';
		};

		const setSummary = function (key, value) {
			const el = form.querySelector('[data-fc-summary="' + key + '"]');
			if (el) {
				el.textContent = value || '-';
			}
		};

		const peserta = getVal('jumlah_peserta');
		const jabatan = getVal('jabatan');
		const nama = getVal('nama_lengkap');
		const email = getVal('email');
		const phone = getVal('no_hp');
		const metode = getVal('metode_pelatihan');
		const jadwal = getVal('rencana_jadwal');

		setSummary('judul_pelatihan', getVal('judul_pelatihan'));
		setSummary('jumlah_peserta', peserta ? peserta + ' Peserta' : '-');
		setSummary('nama_perusahaan', getVal('nama_perusahaan'));
		setSummary('nama_lengkap', jabatan ? nama + ' (' + jabatan + ')' : nama);
		setSummary('kontak', email + ' / ' + phone);
		setSummary('jadwal_metode', jadwal ? metode + ' — ' + jadwal : metode);
	};

	/* ----------------------------------------------------------------------
	   3. Step Navigation, Smooth Scroll to .fc-reg-card & Accessible Focus
	   ---------------------------------------------------------------------- */
	const scrollToCardIfNeeded = function () {
		if (!regCard) return;
		const rect = regCard.getBoundingClientRect();
		const headerOffset = 92;
		if (rect.top < headerOffset) {
			regCard.scrollIntoView({
				behavior: prefersReducedMotion ? 'auto' : 'smooth',
				block: 'start',
			});
		}
	};

	const goToStep = function (targetStep, shouldScrollAndFocus) {
		currentStep = targetStep;

		if (targetStep === 3) {
			populateSummary();
		}

		let activeStepEl = null;
		stepEls.forEach(function (el) {
			const num = Number(el.getAttribute('data-fc-step'));
			const isMatch = num === targetStep;
			el.hidden = !isMatch;
			el.classList.toggle('is-active', isMatch);
			if (isMatch) {
				activeStepEl = el;
			}
		});

		progressSegments.forEach(function (seg) {
			const segNum = Number(seg.getAttribute('data-fc-progress-seg'));
			seg.classList.toggle('is-completed', segNum < targetStep);
			seg.classList.toggle('is-active', segNum === targetStep);
		});

		if (progressBar) {
			progressBar.setAttribute('aria-valuenow', String(targetStep));
		}

		if (stepCounter) {
			stepCounter.textContent = 'Langkah ' + targetStep + ' dari 3';
		}

		if (stepLabel && activeStepEl) {
			stepLabel.textContent = activeStepEl.getAttribute('data-fc-step-title') || '';
		}

		if (shouldScrollAndFocus) {
			scrollToCardIfNeeded();
			if (activeStepEl) {
				const heading = activeStepEl.querySelector('[data-fc-step-heading]');
				if (heading) {
					heading.focus({ preventScroll: true });
				}
			}
		}
	};

	/* Filter input No HP agar hanya angka 0-9 + live clear error */
	const phoneInput = form.elements.no_hp;
	if (phoneInput) {
		phoneInput.addEventListener('input', function () {
			const cleaned = stripNonDigits(phoneInput.value);
			if (phoneInput.value !== cleaned) {
				phoneInput.value = cleaned;
			}
		});
	}

	/* Live clear error on input/change */
	form.querySelectorAll('input, select, textarea').forEach(function (field) {
		field.addEventListener('blur', function () {
			if (field.required || field.value.trim()) {
				validateField(field);
			}
		});
		const clearEvent = field.type === 'checkbox' || field.tagName === 'SELECT' ? 'change' : 'input';
		field.addEventListener(clearEvent, function () {
			if (field.classList.contains('is-invalid') || field.type === 'checkbox') {
				validateField(field);
			}
		});
	});

	/* Next & Prev Buttons */
	form.querySelectorAll('[data-fc-next-step]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			if (!validateStep(currentStep)) return;
			const nextStep = Number(btn.getAttribute('data-fc-next-step'));
			if (nextStep >= 1 && nextStep <= 3) {
				goToStep(nextStep, true);
			}
		});
	});

	form.querySelectorAll('[data-fc-prev-step]').forEach(function (btn) {
		btn.addEventListener('click', function () {
			const prevStep = Number(btn.getAttribute('data-fc-prev-step'));
			if (prevStep >= 1 && prevStep <= 3) {
				goToStep(prevStep, true);
			}
		});
	});

	/* ----------------------------------------------------------------------
	   4. AJAX Submit Handler (inc/form-handler.php)
	   ---------------------------------------------------------------------- */
	form.addEventListener('submit', function (e) {
		e.preventDefault();

		if (!validateStep(3)) return;

		const originalText = submitBtn ? submitBtn.textContent : 'Kirim Pendaftaran';
		if (submitBtn) {
			submitBtn.disabled = true;
			submitBtn.textContent = 'Mengirim Pendaftaran...';
		}

		const formData = new FormData(form);
		formData.append('action', 'fc_submit_registration');
		if (window.fcThemeConfig && window.fcThemeConfig.nonce) {
			formData.append('nonce', window.fcThemeConfig.nonce);
		}

		const ajaxUrl = window.fcThemeConfig ? window.fcThemeConfig.ajaxUrl : '';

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
					const refCode = json.data && json.data.reference_code ? json.data.reference_code : 'FC-2026';

					if (refCodeEl) refCodeEl.textContent = refCode;
					stepEls.forEach(function (el) {
						el.hidden = true;
					});
					if (regHeader) regHeader.hidden = true;
					if (regCard) regCard.classList.add('is-submitted');
					if (successPanel) {
						successPanel.hidden = false;
						scrollToCardIfNeeded();
						if (successHeading) {
							successHeading.focus({ preventScroll: true });
						}
					}

					if (typeof window.fcShowToast === 'function') {
						window.fcShowToast('success', 'Pendaftaran Berhasil', 'No. Ref: ' + refCode);
					}
					return;
				}

				// Map server-side field_errors jika ada
				if (json && json.data && json.data.field_errors) {
					const fieldErrors = json.data.field_errors;
					const errorKeys = Object.keys(fieldErrors);
					let firstErrorStep = null;

					errorKeys.forEach(function (key) {
						setFieldError(key, fieldErrors[key]);
						const fieldEl = form.elements[key];
						if (fieldEl && !firstErrorStep) {
							const parentStep = fieldEl.closest('[data-fc-step]');
							if (parentStep) {
								firstErrorStep = Number(parentStep.getAttribute('data-fc-step'));
							}
						}
					});

					if (firstErrorStep && firstErrorStep !== currentStep) {
						goToStep(firstErrorStep, true);
					}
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
					submitBtn.textContent = originalText;
				}
			});
	});

	/* Reset Wizard dari State Sukses */
	if (resetWizardBtn) {
		resetWizardBtn.addEventListener('click', function () {
			form.reset();
			form.querySelectorAll('.is-invalid').forEach(function (el) {
				el.classList.remove('is-invalid');
				el.removeAttribute('aria-invalid');
			});
			form.querySelectorAll('[data-fc-error-for]').forEach(function (el) {
				el.textContent = '';
			});
			if (successPanel) successPanel.hidden = true;
			if (regCard) regCard.classList.remove('is-submitted');
			if (regHeader) regHeader.hidden = false;
			goToStep(1, true);
		});
	}

	// Inisialisasi Langkah 1
	goToStep(1, false);

	/* ----------------------------------------------------------------------
	   5. Custom Searchable Combobox untuk Judul Pelatihan (0% RegEx)
	   ---------------------------------------------------------------------- */
	const combobox = regPage.querySelector('[data-fc-combobox]');
	if (combobox) {
		const comboInput = combobox.querySelector('[data-fc-combobox-input]');
		const comboList = combobox.querySelector('[data-fc-combobox-list]');
		const comboOptions = Array.prototype.slice.call(
			combobox.querySelectorAll('[data-fc-combobox-option]')
		);

		let highlightedIndex = -1;

		const getVisibleOptions = function () {
			return comboOptions.filter(function (opt) {
				return !opt.hidden;
			});
		};

		const clearHighlight = function () {
			comboOptions.forEach(function (opt) {
				opt.classList.remove('is-highlighted');
				opt.setAttribute('aria-selected', 'false');
			});
			if (comboInput) {
				comboInput.removeAttribute('aria-activedescendant');
			}
			highlightedIndex = -1;
		};

		const setHighlight = function (visibleList, nextIndex) {
			clearHighlight();
			if (visibleList.length === 0) return;
			const bounded = (nextIndex + visibleList.length) % visibleList.length;
			highlightedIndex = bounded;
			const target = visibleList[bounded];
			target.classList.add('is-highlighted');
			target.setAttribute('aria-selected', 'true');
			if (comboInput && target.id) {
				comboInput.setAttribute('aria-activedescendant', target.id);
			}
			target.scrollIntoView({ block: 'nearest' });
		};

		const closeCombobox = function () {
			if (!comboList || !comboInput) return;
			comboList.hidden = true;
			comboInput.setAttribute('aria-expanded', 'false');
			clearHighlight();
		};

		const filterAndOpenCombobox = function () {
			if (!comboList || !comboInput) return;
			const query = comboInput.value.trim().toLowerCase();
			let visibleCount = 0;

			comboOptions.forEach(function (opt) {
				const text = (opt.getAttribute('data-value') || opt.textContent || '').toLowerCase();
				const matched = !query || text.indexOf(query) !== -1;
				opt.hidden = !matched;
				if (matched) visibleCount += 1;
			});

			clearHighlight();
			if (visibleCount > 0) {
				comboList.hidden = false;
				comboInput.setAttribute('aria-expanded', 'true');
			} else {
				closeCombobox();
			}
		};

		const selectOption = function (opt) {
			if (!comboInput || !opt) return;
			comboInput.value = opt.getAttribute('data-value') || opt.textContent.trim();
			validateField(comboInput);
			closeCombobox();
		};

		if (comboInput && comboList) {
			comboInput.addEventListener('focus', filterAndOpenCombobox);
			comboInput.addEventListener('input', filterAndOpenCombobox);

			comboInput.addEventListener('keydown', function (e) {
				if (e.key === 'Escape') {
					closeCombobox();
					return;
				}

				if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
					e.preventDefault();
					if (comboList.hidden) {
						filterAndOpenCombobox();
					}
					const visible = getVisibleOptions();
					if (visible.length === 0) return;
					const delta = e.key === 'ArrowDown' ? 1 : -1;
					const nextIdx = highlightedIndex === -1 ? (delta > 0 ? 0 : visible.length - 1) : highlightedIndex + delta;
					setHighlight(visible, nextIdx);
					return;
				}

				if (e.key === 'Enter' && !comboList.hidden && highlightedIndex >= 0) {
					const visible = getVisibleOptions();
					if (visible[highlightedIndex]) {
						e.preventDefault();
						selectOption(visible[highlightedIndex]);
					}
				}
			});

			comboOptions.forEach(function (opt) {
				opt.addEventListener('mousedown', function (e) {
					e.preventDefault();
					selectOption(opt);
				});
			});

			document.addEventListener('click', function (e) {
				if (!combobox.contains(e.target)) {
					closeCombobox();
				}
			});
		}
	}
})();
