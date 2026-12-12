/**
 * Fresh Consultant Theme - Interactive Behavior & AJAX
 */
(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		initHeaderBehavior();
		initScrollReveal();
		initCatalogFilters();
		initDetailTabsAndAccordions();
		initQuickRegistrationForm();
		initMultiStepRegistrationForm();
	});

	/* ======================================================================
	   1. Header Scroll, Mobile Drawer & Search Overlay
	   ====================================================================== */
	function initHeaderBehavior() {
		const header = document.getElementById('fc-header');
		const mobileToggle = document.getElementById('fc-mobile-toggle');
		const nav = document.getElementById('fc-nav');
		const searchToggle = document.getElementById('fc-search-toggle');
		const searchOverlay = document.getElementById('fc-search-overlay');
		const searchClose = document.getElementById('fc-search-close');

		if (header) {
			const onScroll = () => {
				if (window.scrollY > 36) {
					header.classList.add('is-scrolled');
				} else {
					header.classList.remove('is-scrolled');
				}
			};
			window.addEventListener('scroll', onScroll, { passive: true });
			onScroll();
		}

		if (mobileToggle && nav) {
			mobileToggle.addEventListener('click', function () {
				const expanded = mobileToggle.getAttribute('aria-expanded') === 'true';
				mobileToggle.setAttribute('aria-expanded', String(!expanded));
				nav.classList.toggle('is-open');
			});
		}

		if (searchToggle && searchOverlay) {
			searchToggle.addEventListener('click', function () {
				searchOverlay.classList.toggle('is-open');
				const input = searchOverlay.querySelector('input');
				if (input && searchOverlay.classList.contains('is-open')) {
					input.focus();
				}
			});
		}

		if (searchClose && searchOverlay) {
			searchClose.addEventListener('click', function () {
				searchOverlay.classList.remove('is-open');
			});
		}
	}

	/* ======================================================================
	   2. Scroll Reveal Animation (IntersectionObserver)
	   ====================================================================== */
	function initScrollReveal() {
		const elements = document.querySelectorAll('[data-aos="fade-up"]');
		if (!elements.length) return;

		if (!('IntersectionObserver' in window)) {
			elements.forEach((el) => el.classList.add('is-visible'));
			return;
		}

		const observer = new IntersectionObserver(
			(entries) => {
				entries.forEach((entry) => {
					if (entry.isIntersecting) {
						entry.target.classList.add('is-visible');
						observer.unobserve(entry.target);
					}
				});
			},
			{ threshold: 0.08 }
		);

		elements.forEach((el) => observer.observe(el));
	}

	/* ======================================================================
	   3. Catalog AJAX Search, Filter & Pagination (Design 1.1)
	   ====================================================================== */
	function initCatalogFilters() {
		const filterForm = document.getElementById('fc-catalog-filter-form');
		if (!filterForm || typeof fcData === 'undefined') return;

		const qInput = document.getElementById('fc-filter-q');
		const kategoriSelect = document.getElementById('fc-filter-kategori');
		const metodeSelect = document.getElementById('fc-filter-metode');
		const sertifSelect = document.getElementById('fc-filter-sertifikasi');
		const lokasiSelect = document.getElementById('fc-filter-lokasi');
		const urutkanSelect = document.getElementById('fc-filter-urutkan');
		const resetBtn = document.getElementById('fc-reset-filters');

		const state = {
			pagedSertifikasi: 1,
			pagedNonSertifikasi: 1,
		};

		function toggleResetVisibility() {
			const hasFilter =
				(qInput && qInput.value.trim() !== '') ||
				(kategoriSelect && kategoriSelect.value !== '') ||
				(metodeSelect && metodeSelect.value !== '') ||
				(sertifSelect && sertifSelect.value !== '') ||
				(lokasiSelect && lokasiSelect.value !== '') ||
				(urutkanSelect && urutkanSelect.value !== 'terbaru');
			if (resetBtn) {
				resetBtn.hidden = !hasFilter;
			}
		}

		function fetchCatalog(targetSection = 'all') {
			toggleResetVisibility();

			const gridSertif = document.getElementById('fc-grid-sertifikasi');
			const gridNon = document.getElementById('fc-grid-non-sertifikasi');
			if (targetSection === 'all' || targetSection === 'sertifikasi') {
				if (gridSertif) gridSertif.classList.add('is-loading');
			}
			if (targetSection === 'all' || targetSection === 'non-sertifikasi') {
				if (gridNon) gridNon.classList.add('is-loading');
			}

			const body = new URLSearchParams({
				action: 'fc_filter_pelatihan',
				nonce: fcData.nonce,
				target_section: targetSection,
				q: qInput ? qInput.value.trim() : '',
				kategori: kategoriSelect ? kategoriSelect.value : '',
				metode: metodeSelect ? metodeSelect.value : '',
				sertifikasi: sertifSelect ? sertifSelect.value : '',
				lokasi: lokasiSelect ? lokasiSelect.value : '',
				urutkan: urutkanSelect ? urutkanSelect.value : 'terbaru',
				paged_sertifikasi: String(state.pagedSertifikasi),
				paged_non_sertifikasi: String(state.pagedNonSertifikasi),
			});

			fetch(fcData.ajaxUrl, {
				method: 'POST',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: body.toString(),
			})
				.then((res) => res.json())
				.then((res) => {
					if (!res.success) {
						showToast('Gagal memuat daftar pelatihan.', 'error');
						return;
					}
					const data = res.data;

					if (data['sertifikasi']) {
						const sec = document.getElementById('sertifikasi');
						const pag = document.getElementById('fc-pagination-sertifikasi');
						if (sec) sec.hidden = Boolean(data['sertifikasi'].hidden);
						if (gridSertif) gridSertif.innerHTML = data['sertifikasi'].cards;
						if (pag) pag.innerHTML = data['sertifikasi'].pages;
					}

					if (data['non-sertifikasi']) {
						const sec = document.getElementById('non-sertifikasi');
						const pag = document.getElementById('fc-pagination-non-sertifikasi');
						if (sec) sec.hidden = Boolean(data['non-sertifikasi'].hidden);
						if (gridNon) gridNon.innerHTML = data['non-sertifikasi'].cards;
						if (pag) pag.innerHTML = data['non-sertifikasi'].pages;
					}

					initScrollReveal();
				})
				.catch(() => {
					showToast('Koneksi bermasalah saat memuat data.', 'error');
				})
				.finally(() => {
					if (gridSertif) gridSertif.classList.remove('is-loading');
					if (gridNon) gridNon.classList.remove('is-loading');
				});
		}

		filterForm.addEventListener('submit', function (e) {
			e.preventDefault();
			state.pagedSertifikasi = 1;
			state.pagedNonSertifikasi = 1;
			fetchCatalog('all');
		});

		[kategoriSelect, metodeSelect, sertifSelect, lokasiSelect, urutkanSelect].forEach((sel) => {
			if (!sel) return;
			sel.addEventListener('change', function () {
				state.pagedSertifikasi = 1;
				state.pagedNonSertifikasi = 1;
				fetchCatalog('all');
			});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				if (qInput) qInput.value = '';
				if (kategoriSelect) kategoriSelect.value = '';
				if (metodeSelect) metodeSelect.value = '';
				if (sertifSelect) sertifSelect.value = '';
				if (lokasiSelect) lokasiSelect.value = '';
				if (urutkanSelect) urutkanSelect.value = 'terbaru';
				state.pagedSertifikasi = 1;
				state.pagedNonSertifikasi = 1;
				fetchCatalog('all');
			});
		}

		// Delegate pagination clicks
		document.addEventListener('click', function (e) {
			const btn = e.target.closest('.fc-page-btn');
			if (!btn || btn.disabled) return;
			const nav = btn.closest('.fc-pagination');
			if (!nav) return;

			const section = nav.getAttribute('data-section');
			const page = parseInt(btn.getAttribute('data-page'), 10) || 1;

			if (section === 'sertifikasi') {
				state.pagedSertifikasi = page;
			} else if (section === 'non-sertifikasi') {
				state.pagedNonSertifikasi = page;
			}

			fetchCatalog(section);
			const targetEl = document.getElementById(section);
			if (targetEl) {
				targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
			}
		});

		toggleResetVisibility();
	}

	/* ======================================================================
	   4. Detail Page: Accordions & Sticky Section Tabs (Design 1.2)
	   ====================================================================== */
	function initDetailTabsAndAccordions() {
		// Accordions
		document.querySelectorAll('.fc-accordion-trigger').forEach((trigger) => {
			trigger.addEventListener('click', function () {
				const card = trigger.closest('.fc-accordion-card');
				if (!card) return;
				const isOpen = card.classList.toggle('is-open');
				trigger.setAttribute('aria-expanded', String(isOpen));
			});
		});

		// Anchor tabs active state
		const tabLinks = document.querySelectorAll('.fc-tab-link');
		if (!tabLinks.length) return;

		tabLinks.forEach((link) => {
			link.addEventListener('click', function () {
				tabLinks.forEach((l) => l.classList.remove('is-active'));
				link.classList.add('is-active');
			});
		});

		const sections = Array.from(tabLinks)
			.map((l) => document.querySelector(l.getAttribute('href')))
			.filter(Boolean);

		if (sections.length && 'IntersectionObserver' in window) {
			const spy = new IntersectionObserver(
				(entries) => {
					entries.forEach((entry) => {
						if (entry.isIntersecting) {
							const id = '#' + entry.target.id;
							tabLinks.forEach((l) => {
								l.classList.toggle('is-active', l.getAttribute('href') === id);
							});
						}
					});
				},
				{ rootMargin: '-30% 0px -60% 0px' }
			);
			sections.forEach((sec) => spy.observe(sec));
		}
	}

	/* ======================================================================
	   5. Quick Registration Form (Design 1.2)
	   ====================================================================== */
	function initQuickRegistrationForm() {
		const form = document.getElementById('fc-quick-register-form');
		if (!form || typeof fcData === 'undefined') return;

		const submitBtn = document.getElementById('fc-quick-submit-btn');
		const alertBox = document.getElementById('fc-quick-form-alert');

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			clearFormErrors(form);
			if (alertBox) alertBox.hidden = true;

			if (!validateFields(form.querySelectorAll('[required]'))) {
				showToast('Mohon lengkapi seluruh kolom yang wajib diisi.', 'error');
				return;
			}

			setButtonLoading(submitBtn, true);

			const formData = new FormData(form);
			formData.append('action', 'fc_submit_registration');
			formData.append('nonce', fcData.nonce);

			fetch(fcData.ajaxUrl, {
				method: 'POST',
				body: formData,
			})
				.then((res) => res.json())
				.then((res) => {
					if (res.success) {
						showFormAlert(alertBox, `${res.data.message} (Ref: ${res.data.ref_code})`, 'success');
						showToast('Pendaftaran berhasil dikirim!', 'success');
						form.reset();
					} else {
						const msg = (res.data && res.data.message) || 'Gagal mengirim pendaftaran.';
						showFormAlert(alertBox, msg, 'error');
						showToast(msg, 'error');
						if (res.data && res.data.errors) {
							applyServerErrors(form, res.data.errors);
						}
					}
				})
				.catch(() => {
					showFormAlert(alertBox, 'Terjadi gangguan jaringan. Silakan coba lagi.', 'error');
					showToast('Terjadi gangguan jaringan.', 'error');
				})
				.finally(() => {
					setButtonLoading(submitBtn, false);
				});
		});
	}

	/* ======================================================================
	   6. Multi-Step Registration Form (Design 1.3)
	   ====================================================================== */
	function initMultiStepRegistrationForm() {
		const form = document.getElementById('fc-multistep-form');
		if (!form || typeof fcData === 'undefined') return;

		const wrapper = document.getElementById('fc-multistep-wrapper');
		const successBox = document.getElementById('fc-multistep-success');
		const successRef = document.getElementById('fc-success-ref');
		const resetBtn = document.getElementById('fc-reset-multistep');
		const steps = Array.from(form.querySelectorAll('.fc-form-step'));
		const progressSegs = Array.from(document.querySelectorAll('.fc-progress-seg'));
		const stepCounter = document.getElementById('fc-step-counter');
		const stepName = document.getElementById('fc-step-name');
		const alertBox = document.getElementById('fc-multistep-alert');
		const submitBtn = document.getElementById('fc-multistep-submit-btn');

		let currentStep = 1;

		function goToStep(stepNum) {
			currentStep = stepNum;
			steps.forEach((step) => {
				const s = parseInt(step.getAttribute('data-step'), 10);
				step.classList.toggle('is-active', s === currentStep);
				if (s === currentStep && stepName) {
					stepName.textContent = step.getAttribute('data-label') || '';
				}
			});

			if (stepCounter) {
				stepCounter.textContent = `Langkah ${currentStep} dari ${steps.length}`;
			}

			progressSegs.forEach((seg) => {
				const s = parseInt(seg.getAttribute('data-step'), 10);
				seg.classList.toggle('is-active', s <= currentStep);
			});

			if (currentStep === 3) {
				populateSummary();
			}
		}

		function populateSummary() {
			const list = document.getElementById('fc-summary-list');
			if (!list) return;

			const fields = [
				['Judul Pelatihan', form.judul_pelatihan.value || '-'],
				['Jumlah Peserta', form.jumlah_peserta.value || '-'],
				['Perusahaan', form.nama_perusahaan.value || '-'],
				['Nama PIC', form.nama_lengkap.value || '-'],
				['Email', form.email.value || '-'],
				['No. HP / WA', form.no_hp.value || '-'],
				['Metode', form.metode.value || '-'],
				['Rencana Tanggal', form.tanggal_rencana.value || '-'],
				['Kota', form.kota.value || '-'],
			];

			list.innerHTML = fields
				.map(([k, v]) => `<dt>${escapeHtml(k)}</dt><dd>${escapeHtml(v)}</dd>`)
				.join('');
		}

		form.querySelectorAll('.fc-next-step').forEach((btn) => {
			btn.addEventListener('click', function () {
				const activeStep = steps.find((s) => s.classList.contains('is-active'));
				if (!activeStep) return;

				clearFormErrors(activeStep);
				const requiredFields = activeStep.querySelectorAll('[required]');
				if (!validateFields(requiredFields)) {
					showToast('Mohon lengkapi kolom wajib pada langkah ini.', 'error');
					return;
				}
				goToStep(Math.min(steps.length, currentStep + 1));
			});
		});

		form.querySelectorAll('.fc-prev-step').forEach((btn) => {
			btn.addEventListener('click', function () {
				goToStep(Math.max(1, currentStep - 1));
			});
		});

		form.addEventListener('submit', function (e) {
			e.preventDefault();
			if (alertBox) alertBox.hidden = true;
			setButtonLoading(submitBtn, true);

			const formData = new FormData(form);
			formData.append('action', 'fc_submit_registration');
			formData.append('nonce', fcData.nonce);

			fetch(fcData.ajaxUrl, {
				method: 'POST',
				body: formData,
			})
				.then((res) => res.json())
				.then((res) => {
					if (res.success) {
						if (wrapper) wrapper.hidden = true;
						if (successBox) successBox.hidden = false;
						if (successRef) successRef.textContent = res.data.ref_code;
						showToast('Pendaftaran pelatihan berhasil dikirim!', 'success');
					} else {
						const msg = (res.data && res.data.message) || 'Gagal mengirim pendaftaran.';
						showFormAlert(alertBox, msg, 'error');
						showToast(msg, 'error');
					}
				})
				.catch(() => {
					showFormAlert(alertBox, 'Terjadi kesalahan jaringan. Silakan coba lagi.', 'error');
					showToast('Terjadi kesalahan jaringan.', 'error');
				})
				.finally(() => {
					setButtonLoading(submitBtn, false);
				});
		});

		if (resetBtn) {
			resetBtn.addEventListener('click', function () {
				form.reset();
				if (successBox) successBox.hidden = true;
				if (wrapper) wrapper.hidden = false;
				goToStep(1);
			});
		}
	}

	/* ======================================================================
	   7. Validation & UI Helpers
	   ====================================================================== */
	function validateFields(nodeList) {
		let isValid = true;
		nodeList.forEach((field) => {
			const group = field.closest('.fc-form-group');
			const errEl = group ? group.querySelector('.fc-field-error') : null;
			const val = field.value.trim();
			let msg = '';

			if (!val) {
				msg = 'Kolom ini wajib diisi.';
			} else if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
				msg = 'Format email tidak valid.';
			} else if (field.type === 'tel' && val.replace(/\D/g, '').length < 9) {
				msg = 'Nomor HP minimal 9 digit.';
			}

			if (msg) {
				isValid = false;
				if (group) group.classList.add('has-error');
				if (errEl) errEl.textContent = msg;
			} else {
				if (group) group.classList.remove('has-error');
				if (errEl) errEl.textContent = '';
			}
		});
		return isValid;
	}

	function clearFormErrors(scope) {
		scope.querySelectorAll('.fc-form-group.has-error').forEach((g) => g.classList.remove('has-error'));
		scope.querySelectorAll('.fc-field-error').forEach((e) => (e.textContent = ''));
	}

	function applyServerErrors(form, errors) {
		Object.keys(errors).forEach((name) => {
			const input = form.querySelector(`[name="${name}"]`);
			if (!input) return;
			const group = input.closest('.fc-form-group');
			const errEl = group ? group.querySelector('.fc-field-error') : null;
			if (group) group.classList.add('has-error');
			if (errEl) errEl.textContent = errors[name];
		});
	}

	function setButtonLoading(btn, loading) {
		if (!btn) return;
		btn.disabled = loading;
		const text = btn.querySelector('.fc-btn-text');
		const spinner = btn.querySelector('.fc-btn-spinner');
		if (text) text.hidden = loading;
		if (spinner) spinner.hidden = !loading;
	}

	function showFormAlert(el, message, type) {
		if (!el) return;
		el.hidden = false;
		el.className = `fc-form-alert is-${type}`;
		el.textContent = message;
	}

	function showToast(message, type = 'info') {
		const container = document.getElementById('fc-toast-container');
		if (!container) return;

		const toast = document.createElement('div');
		toast.className = `fc-toast is-${type}`;
		toast.textContent = message;
		container.appendChild(toast);

		setTimeout(() => {
			toast.style.opacity = '0';
			toast.style.transform = 'translateY(10px)';
			toast.style.transition = 'all 0.25s ease';
			setTimeout(() => toast.remove(), 250);
		}, 4000);
	}

	function escapeHtml(str) {
		return String(str)
			.replace(/&/g, '&amp;')
			.replace(/</g, '&lt;')
			.replace(/>/g, '&gt;')
			.replace(/"/g, '&quot;');
	}
})();
