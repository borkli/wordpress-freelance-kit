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

	document.querySelectorAll('[data-fk-switcher]').forEach((switcher) => {
		const buttons = Array.from(switcher.querySelectorAll('[data-fk-switch-target]'));
		const panels = Array.from(switcher.querySelectorAll('[data-fk-switch-panel]'));
		const nextButtons = Array.from(switcher.querySelectorAll('[data-fk-switch-next]'));
		const prevButtons = Array.from(switcher.querySelectorAll('[data-fk-switch-prev]'));
		const targets = panels.map((panel) => panel.getAttribute('data-fk-switch-panel') || '').filter(Boolean);
		const interval = Number.parseInt(switcher.getAttribute('data-fk-switcher-interval') || '0', 10);
		const canAutoRotate = interval > 0 && targets.length > 1 && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		let activeTarget = targets[0] || '';
		let timer = 0;

		if (!buttons.length || !panels.length || !targets.length) {
			return;
		}

		const activate = (target) => {
			if (!targets.includes(target)) {
				return;
			}

			activeTarget = target;

			buttons.forEach((button) => {
				const isActive = button.getAttribute('data-fk-switch-target') === target;
				button.setAttribute('aria-selected', isActive ? 'true' : 'false');
			});

			panels.forEach((panel) => {
				panel.hidden = panel.getAttribute('data-fk-switch-panel') !== target;
			});
		};

		const getNextTarget = (direction = 1) => {
			const currentIndex = Math.max(0, targets.indexOf(activeTarget));
			return targets[(currentIndex + direction + targets.length) % targets.length];
		};

		const stop = () => {
			if (timer) {
				window.clearInterval(timer);
				timer = 0;
			}
		};

		const start = () => {
			if (!canAutoRotate || timer) {
				return;
			}

			timer = window.setInterval(() => {
				activate(getNextTarget(1));
			}, interval);
		};

		const restart = () => {
			stop();
			start();
		};

		buttons.forEach((button) => {
			button.addEventListener('click', () => {
				activate(button.getAttribute('data-fk-switch-target') || '');
				restart();
			});
		});

		nextButtons.forEach((button) => {
			button.addEventListener('click', () => {
				activate(getNextTarget(1));
				restart();
			});
		});

		prevButtons.forEach((button) => {
			button.addEventListener('click', () => {
				activate(getNextTarget(-1));
				restart();
			});
		});

		switcher.addEventListener('mouseenter', stop);
		switcher.addEventListener('mouseleave', start);
		switcher.addEventListener('focusin', stop);
		switcher.addEventListener('focusout', start);

		start();
	});

	document.addEventListener('click', (event) => {
		document.querySelectorAll('[data-fk-custom-select][open]').forEach((select) => {
			if (!select.contains(event.target)) {
				select.open = false;
			}
		});
	});
})();
