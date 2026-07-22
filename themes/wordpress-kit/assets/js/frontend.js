(() => {
	const normalize = (value) => value.toLowerCase().trim();

	const alignCustomSelectMenu = (select) => {
		const menu = select.querySelector('.fk-custom-select__menu');
		if (!menu) {
			return;
		}

		select.classList.remove('is-align-right');
		const rect = menu.getBoundingClientRect();
		if (rect.right > window.innerWidth - 16) {
			select.classList.add('is-align-right');
		}
	};

	const getPhoneBodyDigits = (value) => {
		const digits = value.replace(/\D/g, '');

		if (!digits) {
			return '';
		}

		if ((digits.startsWith('78') || digits.startsWith('77')) && digits.length > 11) {
			return digits.slice(2, 12);
		}

		if ((digits.startsWith('7') || digits.startsWith('8')) && digits.length > 1) {
			return digits.slice(1, 11);
		}

		if (digits === '7' || digits === '8') {
			return '';
		}

		return digits.slice(0, 10);
	};

	const formatPhoneBody = (body, showPrefix = false) => {
		const digits = body.replace(/\D/g, '').slice(0, 10);

		if (!digits && !showPrefix) {
			return '';
		}

		let formatted = '+7';

		if (digits.length > 0) {
			formatted += ` (${digits.slice(0, 3)}`;
		}
		if (digits.length >= 4) {
			formatted += `) ${digits.slice(3, 6)}`;
		}
		if (digits.length >= 7) {
			formatted += `-${digits.slice(6, 8)}`;
		}
		if (digits.length >= 9) {
			formatted += `-${digits.slice(8, 10)}`;
		}

		return formatted;
	};

	const getPhoneBodyCountBeforeCaret = (value, caretPosition) => {
		const safePosition = Math.max(0, caretPosition || 0);
		const digitsBeforeCaret = value.slice(0, safePosition).replace(/\D/g, '').length;
		const allDigits = value.replace(/\D/g, '');
		const hasCountryOrTrunkPrefix = allDigits.startsWith('7') || allDigits.startsWith('8');
		const prefixDigits = hasCountryOrTrunkPrefix ? 1 : 0;

		return Math.max(0, digitsBeforeCaret - prefixDigits);
	};

	const getPhoneCaretPosition = (formatted, bodyDigitCount) => {
		if (bodyDigitCount <= 0) {
			return formatted.length > 2 ? Math.min(4, formatted.length) : formatted.length;
		}

		let skippedCountryDigit = false;
		let bodyDigitsSeen = 0;

		for (let index = 0; index < formatted.length; index += 1) {
			if (!/\d/.test(formatted[index])) {
				continue;
			}

			if (!skippedCountryDigit) {
				skippedCountryDigit = true;
				continue;
			}

			bodyDigitsSeen += 1;
			if (bodyDigitsSeen >= bodyDigitCount) {
				return index + 1;
			}
		}

		return formatted.length;
	};

	const setPhoneValue = (input, body, showPrefix, bodyCaretPosition = body.length) => {
		const safeBody = body.replace(/\D/g, '').slice(0, 10);
		const formatted = formatPhoneBody(safeBody, showPrefix);
		const normalized = safeBody.length === 10 ? `+7${safeBody}` : '';

		input.value = formatted;
		input.setAttribute('data-fk-phone-normalized', normalized);

		if (document.activeElement === input && typeof input.setSelectionRange === 'function') {
			const nextCaret = getPhoneCaretPosition(formatted, Math.min(bodyCaretPosition, safeBody.length));
			input.setSelectionRange(nextCaret, nextCaret);
		}
	};

	document.querySelectorAll('[data-fk-phone]').forEach((input) => {
		input.addEventListener('focus', () => {
			const body = getPhoneBodyDigits(input.value);
			setPhoneValue(input, body, true);
		});

		input.addEventListener('keydown', (event) => {
			if (/^\d$/.test(event.key)) {
				const body = getPhoneBodyDigits(input.value);
				const startBodyCount = getPhoneBodyCountBeforeCaret(input.value, input.selectionStart || 0);
				const endBodyCount = getPhoneBodyCountBeforeCaret(input.value, input.selectionEnd || 0);
				const replacesBody = startBodyCount !== endBodyCount;

				if (!body && !replacesBody && (event.key === '7' || event.key === '8')) {
					event.preventDefault();
					setPhoneValue(input, '', true, 0);
				}
				return;
			}

			if (event.key !== 'Backspace' && event.key !== 'Delete') {
				return;
			}

			const body = getPhoneBodyDigits(input.value);
			const startBodyCount = getPhoneBodyCountBeforeCaret(input.value, input.selectionStart || 0);
			const endBodyCount = getPhoneBodyCountBeforeCaret(input.value, input.selectionEnd || 0);
			let nextBody = body;
			let nextCaretBodyCount = startBodyCount;

			if (startBodyCount !== endBodyCount) {
				nextBody = `${body.slice(0, startBodyCount)}${body.slice(endBodyCount)}`;
			} else if (event.key === 'Backspace' && startBodyCount > 0) {
				nextBody = `${body.slice(0, startBodyCount - 1)}${body.slice(startBodyCount)}`;
				nextCaretBodyCount = startBodyCount - 1;
			} else if (event.key === 'Delete' && startBodyCount < body.length) {
				nextBody = `${body.slice(0, startBodyCount)}${body.slice(startBodyCount + 1)}`;
			} else {
				return;
			}

			event.preventDefault();
			setPhoneValue(input, nextBody, true, nextCaretBodyCount);
		});

		input.addEventListener('input', () => {
			const caretBodyCount = getPhoneBodyCountBeforeCaret(input.value, input.selectionStart || input.value.length);
			const body = getPhoneBodyDigits(input.value);
			setPhoneValue(input, body, true, caretBodyCount);
		});

		input.addEventListener('blur', () => {
			const body = getPhoneBodyDigits(input.value);
			setPhoneValue(input, body, false);
		});
	});

	document.querySelectorAll('[data-fk-search]').forEach((control) => {
		const scope = control.getAttribute('data-fk-search');
		const input = control.querySelector('input[type="search"]');
		const selects = Array.from(control.querySelectorAll('select[data-fk-filter-field]'));
		const customSelects = Array.from(control.querySelectorAll('[data-fk-custom-select][data-fk-filter-field]'));

		if (!scope || (!input && selects.length === 0 && customSelects.length === 0)) {
			return;
		}

		const items = Array.from(document.querySelectorAll(`[data-fk-filter="${scope}"]`));
		const empty = document.querySelector(`[data-fk-empty="${scope}"]`);

		const applyFilter = () => {
			const query = normalize(input ? input.value : '');
			const activeFilters = selects
				.map((select) => ({
					field: select.getAttribute('data-fk-filter-field'),
					value: normalize(select.value),
				}))
				.concat(
					customSelects.map((select) => ({
						field: select.getAttribute('data-fk-filter-field'),
						value: normalize(select.getAttribute('data-fk-value') || ''),
					}))
				)
				.filter((filter) => filter.field && filter.value);
			let visible = 0;

			items.forEach((item) => {
				const haystack = normalize(`${item.textContent || ''} ${item.getAttribute('data-fk-keywords') || ''}`);
				const matchesQuery = !query || haystack.includes(query);
				const matchesSelects = activeFilters.every((filter) => {
					const itemValue = normalize(item.getAttribute(`data-fk-${filter.field}`) || '');
					return itemValue === filter.value;
				});
				const matches = matchesQuery && matchesSelects;
				item.hidden = !matches;
				if (matches) {
					visible += 1;
				}
			});

			if (empty) {
				empty.hidden = visible !== 0;
			}
		};

		if (input) {
			input.addEventListener('input', applyFilter);
		}

		selects.forEach((select) => {
			select.addEventListener('change', applyFilter);
		});

		customSelects.forEach((select) => {
			const buttons = Array.from(select.querySelectorAll('[data-fk-select-value]'));
			const current = select.querySelector('[data-fk-select-current]');

			select.addEventListener('toggle', () => {
				if (select.open) {
					requestAnimationFrame(() => alignCustomSelectMenu(select));
				}
			});

			buttons.forEach((button) => {
				button.addEventListener('click', () => {
					const value = button.getAttribute('data-fk-select-value') || '';
					select.setAttribute('data-fk-value', value);
					if (current) {
						current.textContent = button.textContent || '';
					}
					buttons.forEach((item) => {
						item.setAttribute('aria-selected', item === button ? 'true' : 'false');
					});
					select.open = false;
					applyFilter();
				});
			});
		});
	});

	document.querySelectorAll('[data-fk-form-select]').forEach((select) => {
		const buttons = Array.from(select.querySelectorAll('[data-fk-select-value]'));
		const current = select.querySelector('[data-fk-select-current]');
		const hidden = select.querySelector('input[type="hidden"]');

		select.addEventListener('toggle', () => {
			if (select.open) {
				requestAnimationFrame(() => alignCustomSelectMenu(select));
			}
		});

		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				const value = button.getAttribute('data-fk-select-value') || '';
				select.setAttribute('data-fk-value', value);
				if (current) {
					current.textContent = button.textContent || '';
				}
				if (hidden) {
					hidden.value = value;
				}
					buttons.forEach((item) => {
						item.setAttribute('aria-selected', item === button ? 'true' : 'false');
					});
					select.open = false;
				});
			});
	});

	document.querySelectorAll('.fk-carousel-demo').forEach((demo) => {
		const carousel = demo.querySelector('.fk-scroll-carousel');
		const slides = Array.from(demo.querySelectorAll('.fk-scroll-carousel__slide'));
		const dots = Array.from(demo.querySelectorAll('.fk-scroll-dot .wp-block-button__link'));
		const autoplayDelay = 10000;
		const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		let autoplayTimer = 0;
		let scrollFrame = 0;

		if (!carousel || demo.querySelector('.fk-scroll-carousel__arrows')) {
			return;
		}

		const arrows = document.createElement('div');
		arrows.className = 'fk-scroll-carousel__arrows';
		arrows.innerHTML = `
			<button class="fk-scroll-arrow fk-scroll-arrow--prev" type="button" aria-label="Previous slide"><span class="fk-scroll-arrow__icon" aria-hidden="true"></span></button>
			<button class="fk-scroll-arrow fk-scroll-arrow--next" type="button" aria-label="Next slide"><span class="fk-scroll-arrow__icon" aria-hidden="true"></span></button>
		`;
		carousel.insertAdjacentElement('afterend', arrows);

		const getSlideLeft = (slide) => (
			slide.getBoundingClientRect().left - carousel.getBoundingClientRect().left + carousel.scrollLeft
		);

		const getActiveIndex = () => {
			const left = carousel.scrollLeft;
			const distances = slides.map((slide) => Math.abs(getSlideLeft(slide) - left));
			const nearest = distances.indexOf(Math.min(...distances));

			return nearest < 0 ? 0 : nearest;
		};

		const setActiveDot = (index) => {
			dots.forEach((dot, dotIndex) => {
				const isActive = dotIndex === index;
				dot.classList.toggle('is-active', isActive);
				dot.closest('.fk-scroll-dot')?.classList.toggle('is-active', isActive);
				dot.setAttribute('aria-current', isActive ? 'true' : 'false');
			});
		};

		const updateActiveDot = () => {
			scrollFrame = 0;
			setActiveDot(getActiveIndex());
		};

		const requestActiveDotUpdate = () => {
			if (!scrollFrame) {
				scrollFrame = window.requestAnimationFrame(updateActiveDot);
			}
		};

		const scrollToIndex = (index) => {
			const nextIndex = (index + slides.length) % slides.length;
			const slide = slides[nextIndex];

			if (!slide) {
				return;
			}

			carousel.scrollTo({
				left: getSlideLeft(slide),
				behavior: 'smooth',
			});
			setActiveDot(nextIndex);
		};

		const stopAutoplay = () => {
			if (autoplayTimer) {
				window.clearInterval(autoplayTimer);
				autoplayTimer = 0;
			}
		};

		const startAutoplay = () => {
			if (reducedMotion || slides.length < 2 || autoplayTimer || document.hidden) {
				return;
			}

			autoplayTimer = window.setInterval(() => {
				scrollToIndex(getActiveIndex() + 1);
			}, autoplayDelay);
		};

		const restartAutoplay = () => {
			stopAutoplay();
			startAutoplay();
		};

		demo.addEventListener('click', (event) => {
			const arrow = event.target.closest('.fk-scroll-arrow');
			const dot = event.target.closest('.fk-scroll-dot .wp-block-button__link');

			if (arrow) {
				const direction = arrow.classList.contains('fk-scroll-arrow--prev') ? -1 : 1;

				event.preventDefault();
				scrollToIndex(getActiveIndex() + direction);
				restartAutoplay();
				return;
			}

			if (dot) {
				const index = dots.indexOf(dot);

				event.preventDefault();
				scrollToIndex(index);
				restartAutoplay();
			}
		});

		carousel.addEventListener('scroll', requestActiveDotUpdate, { passive: true });
		demo.addEventListener('mouseenter', stopAutoplay);
		demo.addEventListener('mouseleave', startAutoplay);
		demo.addEventListener('focusin', stopAutoplay);
		demo.addEventListener('focusout', startAutoplay);
		document.addEventListener('visibilitychange', () => {
			if (document.hidden) {
				stopAutoplay();
			} else {
				startAutoplay();
			}
		});

		setActiveDot(0);
		startAutoplay();
	});

	document.addEventListener('click', (event) => {
		document.querySelectorAll('[data-fk-custom-select][open]').forEach((select) => {
			if (!select.contains(event.target)) {
				select.open = false;
			}
		});
	});
})();
