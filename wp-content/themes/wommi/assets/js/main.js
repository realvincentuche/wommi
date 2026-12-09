'use strict';

const motionPreference = matchMedia('(prefers-reduced-motion: reduce)');
const menuToggle = document.querySelector('.menu-toggle');
const menu = document.getElementById('site-menu');
const menuPanel = document.getElementById('header-menu-panel');

if (menuToggle && menu && menuPanel) {
	const mobile = matchMedia('(max-width: 1200px)');
	const dropdowns = [];
	const setDropdown = ({button, submenu}, open) => {
		button.setAttribute('aria-expanded', String(open));
		submenu.hidden = !open;
	};

	[menu, menuPanel].forEach((navigation) => {
		navigation.querySelectorAll('.menu-item-has-children').forEach((item, index) => {
			const link = item.querySelector(':scope > a');
			const submenu = item.querySelector(':scope > .sub-menu');
			if (!link || !submenu) return;

			const button = document.createElement('button');
			button.type = 'button';
			button.className = 'nav-submenu-toggle';
			submenu.id = `${navigation.id}-submenu-${index}`;
			button.setAttribute('aria-label', `${link.textContent.trim()} submenu`);
			button.setAttribute('aria-controls', submenu.id);
			link.after(button);

			const dropdown = {item, button, submenu};
			dropdowns.push(dropdown);
			setDropdown(dropdown, false);
			button.addEventListener('click', () => {
				setDropdown(dropdown, submenu.hidden);
			});
			if (navigation === menu) {
				item.addEventListener('pointerenter', (event) => {
					if (!mobile.matches && event.pointerType === 'mouse') setDropdown(dropdown, true);
				});
				item.addEventListener('pointerleave', (event) => {
					if (event.pointerType === 'mouse' && !submenu.contains(document.activeElement)) {
						setDropdown(dropdown, false);
					}
				});
				item.addEventListener('focusout', (event) => {
					if (!item.contains(event.relatedTarget) && !item.matches(':hover')) {
						setDropdown(dropdown, false);
					}
				});
			}
		});
	});

	const setMenu = (open) => {
		menuToggle.setAttribute('aria-expanded', String(open));
		menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		menuPanel.hidden = !open;
		if (!open) {
			dropdowns.filter(({item}) => menuPanel.contains(item)).forEach((dropdown) => setDropdown(dropdown, false));
		}
	};

	document.documentElement.classList.add('js');
	mobile.addEventListener('change', () => {
		const focused = document.activeElement;
		if (mobile.matches && menu.contains(focused)) {
			menuToggle.focus();
		} else if (!mobile.matches && (menuPanel.contains(focused) || focused === menuToggle)) {
			menu.querySelector('a')?.focus();
		}
		setMenu(false);
		dropdowns.forEach((dropdown) => setDropdown(dropdown, false));
	});
	menuToggle.addEventListener('click', () => setMenu(menuPanel.hidden));
	menuPanel.addEventListener('click', (event) => {
		if (event.target.closest('a')) setMenu(false);
	});
	document.addEventListener('click', (event) => {
		dropdowns.forEach((dropdown) => {
			if (!dropdown.item.contains(event.target)) setDropdown(dropdown, false);
		});
		if (!menuPanel.hidden && !menuPanel.contains(event.target) && !menuToggle.contains(event.target)) {
			setMenu(false);
		}
	});
	document.addEventListener('keydown', (event) => {
		if (event.key !== 'Escape') return;
		const dropdown = dropdowns.find(({item, submenu}) => !submenu.hidden && item.contains(document.activeElement));
		if (dropdown) {
			setDropdown(dropdown, false);
			dropdown.button.focus();
		} else if (!menuPanel.hidden) {
			setMenu(false);
			menuToggle.focus();
		} else {
			dropdowns.forEach((entry) => setDropdown(entry, false));
		}
	});
}

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
	const slides = [...carousel.querySelectorAll('[data-slide]')];
	const controls = [...carousel.querySelectorAll('[data-slide-control]')];
	const toolbar = carousel.querySelector('.hero__controls');
	const rotation = carousel.querySelector('[data-slide-toggle]');
	const status = carousel.querySelector('[data-slide-status]');
	if (slides.length < 2) return;

	let active = 0;
	let timer;
	let playing = !motionPreference.matches;
	let isOnscreen = true;
	let isHovered = false;
	let rotationIntent;
	let touchStart;

	const schedule = () => {
		clearTimeout(timer);
		if (playing && isOnscreen && !isHovered && !document.hidden) {
			timer = setTimeout(() => showSlide(active + 1, false), 6500);
		}
	};

	const setPlaying = (enabled) => {
		playing = enabled;
		carousel.toggleAttribute('data-playing', playing);
		rotation.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
		schedule();
	};

	const showSlide = (index, announce = true) => {
		const next = (index + slides.length) % slides.length;
		if (next !== active) {
			const moveFocus = slides[active].contains(document.activeElement);
			active = next;
			slides.forEach((slide, slideIndex) => {
				const current = slideIndex === active;
				slide.toggleAttribute('data-active', current);
				slide.inert = !current;
				slide.setAttribute('aria-hidden', String(!current));
				controls[slideIndex].setAttribute('aria-pressed', String(current));
			});
			if (moveFocus) {
				const focusTarget = toolbar.getClientRects().length ? controls[active] : slides[active].querySelector('a[href]');
				focusTarget?.focus({preventScroll: true});
			}
			if (announce) status.textContent = `${active + 1} of ${slides.length}: ${controls[active].getAttribute('aria-label')}`;
		}
		schedule();
	};

	slides.forEach((slide, index) => {
		slide.inert = index !== active;
		slide.setAttribute('aria-hidden', String(index !== active));
		slide.hidden = false;
	});
	carousel.classList.add('is-ready');
	toolbar.hidden = false;
	setPlaying(playing);

	controls.forEach((control, index) => control.addEventListener('click', () => showSlide(index)));
	carousel.querySelectorAll('[data-slide-step]').forEach((button) => {
		button.addEventListener('click', () => showSlide(active + Number(button.dataset.slideStep)));
	});
	rotation.addEventListener('pointerdown', () => { rotationIntent = !playing; });
	rotation.addEventListener('click', (event) => {
		setPlaying(event.detail && rotationIntent !== undefined ? rotationIntent : !playing);
		rotationIntent = undefined;
	});
	carousel.addEventListener('focusin', (event) => {
		if (!carousel.contains(event.relatedTarget)) setPlaying(false);
	});
	document.addEventListener('keydown', (event) => {
		if (event.defaultPrevented || event.isComposing || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey) return;
		const directions = {ArrowLeft: -1, ArrowRight: 1};
		const direction = directions[event.key];
		if (!direction) return;
		if (!carousel.contains(event.target)) {
			if (!isOnscreen || (menuPanel && !menuPanel.hidden)) return;
			const target = event.target;
			const controlsWithKeyboard = 'a, button, input, textarea, select, [role="tablist"], [role="menu"], [role="slider"], [role="listbox"], [role="combobox"]';
			if (target instanceof Element && (target.isContentEditable || target.closest(controlsWithKeyboard))) return;
		}
		event.preventDefault();
		const moveDotFocus = controls.includes(document.activeElement);
		showSlide(active + direction);
		if (moveDotFocus) controls[active].focus({preventScroll: true});
	});
	carousel.addEventListener('pointerenter', (event) => {
		if (event.pointerType !== 'mouse') return;
		isHovered = true;
		schedule();
	});
	carousel.addEventListener('pointerleave', (event) => {
		if (event.pointerType !== 'mouse') return;
		isHovered = false;
		schedule();
	});
	carousel.addEventListener('pointerdown', (event) => {
		if (!event.isPrimary || !['touch', 'pen'].includes(event.pointerType)) return;
		touchStart = {id: event.pointerId, x: event.clientX, y: event.clientY};
	});
	carousel.addEventListener('pointerup', (event) => {
		if (!touchStart || touchStart.id !== event.pointerId) return;
		const dx = event.clientX - touchStart.x;
		const dy = event.clientY - touchStart.y;
		touchStart = undefined;
		if (Math.abs(dx) >= 48 && Math.abs(dx) > Math.abs(dy) * 1.25) showSlide(active + (dx < 0 ? 1 : -1));
	});
	carousel.addEventListener('pointercancel', () => { touchStart = undefined; });
	document.addEventListener('visibilitychange', schedule);
	motionPreference.addEventListener('change', () => {
		if (motionPreference.matches) setPlaying(false);
	});
	if ('IntersectionObserver' in window) {
		const observer = new IntersectionObserver(([entry]) => {
			isOnscreen = entry.intersectionRatio >= 0.15;
			schedule();
		}, {threshold: 0.15});
		observer.observe(carousel);
	}
});

document.querySelectorAll('[data-featured-carousel]').forEach((section) => {
	const viewport = section.querySelector('[data-featured-viewport]');
	const track = section.querySelector('[data-featured-track]');
	const toggle = section.querySelector('[data-featured-toggle]');
	const status = section.querySelector('[data-featured-status]');
	if (!viewport || !track) return;

	const total = track.querySelectorAll('[data-featured-slide]').length;
	if (total < 2) return;

	let playing = !motionPreference.matches;
	let hovered = false;
	let focused = false;
	let onscreen = true;
	let animating = false;
	let position = 0;
	let timer;
	let touchStart;

	const gap = () => parseFloat(getComputedStyle(track).columnGap) || 0;
	const step = () => {
		const slide = track.querySelector('[data-featured-slide]');
		return slide ? slide.getBoundingClientRect().width + gap() : 0;
	};
	const visible = () => {
		const size = step();
		return size ? Math.max(1, Math.round((viewport.clientWidth + gap()) / size)) : 1;
	};
	const setInert = (extra = 0) => {
		const count = visible() + extra;
		[...track.children].forEach((slide, index) => {
			slide.inert = index >= count;
		});
	};
	const announce = (auto) => {
		if (status && !auto) status.textContent = `Featured teachings, position ${position + 1} of ${total}`;
	};
	const schedule = () => {
		clearTimeout(timer);
		if (!playing || hovered || focused || !onscreen || document.hidden) return;
		timer = setTimeout(() => move(1, true), 8000);
	};
	const setPlaying = (enabled) => {
		playing = enabled;
		section.toggleAttribute('data-playing', playing);
		if (toggle) toggle.setAttribute('aria-label', playing ? 'Pause featured teachings' : 'Play featured teachings');
		schedule();
	};
	const finish = (direction, auto) => {
		track.style.transition = 'none';
		if (direction > 0) track.append(track.firstElementChild);
		track.style.transform = 'translate3d(0, 0, 0)';
		void track.offsetWidth;
		track.style.transition = '';
		position = (position + direction + total) % total;
		animating = false;
		setInert();
		announce(auto);
		schedule();
	};
	const move = (direction, auto = false) => {
		if (animating) return;
		const size = step();
		if (!size) return;
		clearTimeout(timer);
		animating = true;
		if (!auto) setPlaying(false);

		if (motionPreference.matches) {
			track.style.transition = 'none';
			if (direction > 0) {
				track.append(track.firstElementChild);
			} else {
				track.prepend(track.lastElementChild);
			}
			position = (position + direction + total) % total;
			animating = false;
			setInert();
			announce(auto);
			schedule();
			requestAnimationFrame(() => { track.style.transition = ''; });
			return;
		}

		setInert(1);
		if (direction < 0) {
			track.style.transition = 'none';
			track.prepend(track.lastElementChild);
			track.style.transform = `translate3d(${-size}px, 0, 0)`;
			void track.offsetWidth;
		}

		let done = false;
		let fallback;
		const complete = () => {
			if (done) return;
			done = true;
			clearTimeout(fallback);
			track.removeEventListener('transitionend', onEnd);
			finish(direction, auto);
		};
		const onEnd = (event) => {
			if (event.target === track && event.propertyName === 'transform') complete();
		};

		track.style.transition = 'transform .5s ease';
		track.addEventListener('transitionend', onEnd);
		requestAnimationFrame(() => {
			track.style.transform = direction > 0 ? `translate3d(${-size}px, 0, 0)` : 'translate3d(0, 0, 0)';
		});
		fallback = setTimeout(complete, 750);
	};

	setInert();
	setPlaying(playing);

	section.querySelectorAll('[data-featured-step]').forEach((button) => {
		button.addEventListener('click', () => move(Number(button.dataset.featuredStep)));
	});

	if (toggle) {
		toggle.addEventListener('click', () => setPlaying(!playing));
	}

	section.addEventListener('pointerenter', (event) => {
		if (event.pointerType !== 'mouse') return;
		hovered = true;
		schedule();
	});
	section.addEventListener('pointerleave', (event) => {
		if (event.pointerType !== 'mouse') return;
		hovered = false;
		schedule();
	});
	section.addEventListener('focusin', () => {
		focused = true;
		schedule();
	});
	section.addEventListener('focusout', (event) => {
		if (!section.contains(event.relatedTarget)) {
			focused = false;
			schedule();
		}
	});

	viewport.addEventListener('pointerdown', (event) => {
		if (!event.isPrimary || !['touch', 'pen'].includes(event.pointerType)) return;
		touchStart = { id: event.pointerId, x: event.clientX, y: event.clientY };
	});
	viewport.addEventListener('pointerup', (event) => {
		if (!touchStart || touchStart.id !== event.pointerId) return;
		const dx = event.clientX - touchStart.x;
		const dy = event.clientY - touchStart.y;
		touchStart = undefined;
		if (Math.abs(dx) >= 42 && Math.abs(dx) > Math.abs(dy) * 1.25) move(dx < 0 ? 1 : -1);
	});
	viewport.addEventListener('pointercancel', () => {
		touchStart = undefined;
	});

	document.addEventListener('visibilitychange', schedule);
	motionPreference.addEventListener('change', () => {
		if (motionPreference.matches) setPlaying(false);
	});

	if ('IntersectionObserver' in window) {
		const observer = new IntersectionObserver(([entry]) => {
			onscreen = entry.intersectionRatio >= 0.15;
			schedule();
		}, { threshold: 0.15 });
		observer.observe(section);
	}

	let resizeTimer;
	addEventListener('resize', () => {
		clearTimeout(resizeTimer);
		resizeTimer = setTimeout(() => {
			setInert();
			schedule();
		}, 150);
	});
});

document.querySelectorAll('[data-tabs]').forEach((widget) => {
	const tabs = [...widget.querySelectorAll('[role="tab"]')];
	const panels = tabs.map((tab) => document.getElementById(tab.getAttribute('aria-controls')));
	widget.classList.add('is-ready');

	const activateTab = (index, focus = false) => {
		tabs.forEach((tab, tabIndex) => {
			const active = tabIndex === index;
			tab.setAttribute('aria-selected', String(active));
			tab.tabIndex = active ? 0 : -1;
			panels[tabIndex].hidden = !active;
		});
		if (focus) tabs[index].focus();
	};

	tabs.forEach((tab, index) => {
		tab.addEventListener('click', () => activateTab(index));
		tab.addEventListener('keydown', (event) => {
			let next;
			switch (event.key) {
				case 'ArrowRight': next = (index + 1) % tabs.length; break;
				case 'ArrowLeft': next = (index + tabs.length - 1) % tabs.length; break;
				case 'Home': next = 0; break;
				case 'End': next = tabs.length - 1; break;
				default: return;
			}
			event.preventDefault();
			activateTab(next, true);
		});
	});
});

function setupScrollMotion() {
	if (motionPreference.matches || !('IntersectionObserver' in window)) return;

	const sectionSelector = 'main .section, main > .connect-banner, main > .dynamic-content, main > .posts, .site-cta, .site-footer';
	const sections = [...document.querySelectorAll(sectionSelector)];
	const items = [...document.querySelectorAll([
		'.section-head', '.split > *', '.photo-grid > *', '.tile-grid > *', '.gathering-grid > *',
		'.number-row > *', '.detail-grid > *', '.reading-panel', '.connect-banner__card',
		'.site-cta__copy', '.site-cta__actions > *', '.footer-grid > *', '.inner-hero__body',
		'.posts > article', '.dynamic-content > *', '.about-copy > *'
	].join(','))];
	const itemPositions = new Map();
	const reveals = new IntersectionObserver((entries) => {
		for (const {target, isIntersecting} of entries) {
			if (!isIntersecting) continue;
			reveals.unobserve(target);
			target.classList.remove('reveal-pending');
			target.classList.add(target.matches(sectionSelector) ? 'section-revealed' : 'item-revealed');
		}
	}, {rootMargin: '0px 0px -12px'});

	sections.forEach((section) => reveals.observe(section));
	items.forEach((item) => {
		const index = itemPositions.get(item.parentElement) || 0;
		itemPositions.set(item.parentElement, index + 1);
		item.style.setProperty('--reveal-delay', `${Math.min(index, 3) * 65}ms`);
		if (item.getBoundingClientRect().top >= innerHeight) item.classList.add('reveal-pending');
		reveals.observe(item);
		item.addEventListener('focusin', () => {
			reveals.unobserve(item);
			item.classList.remove('reveal-pending', 'item-revealed');
		}, {once: true});
	});

	const figures = [...document.querySelectorAll('[data-count-to]')];
	const counters = new IntersectionObserver((entries) => {
		for (const {target, isIntersecting} of entries) {
			if (!isIntersecting) continue;
			counters.unobserve(target);
			const end = Number(target.dataset.countTo);
			const start = performance.now();
			target.textContent = '0';

			const tick = (now) => {
				const progress = motionPreference.matches ? 1 : Math.min(Math.max((now - start) / 1350, 0), 1);
				const value = String(Math.floor(end * (1 - (1 - progress) ** 3)));
				if (target.textContent !== value) target.textContent = value;
				if (progress < 1) requestAnimationFrame(tick);
			};
			requestAnimationFrame(tick);
		}
	}, {threshold: 0.35});
	figures.forEach((figure) => counters.observe(figure));

	motionPreference.addEventListener('change', () => {
		if (!motionPreference.matches) return;
		reveals.disconnect();
		counters.disconnect();
		items.forEach((item) => item.classList.remove('reveal-pending'));
		figures.forEach((figure) => { figure.textContent = figure.dataset.countTo; });
	});
}
setupScrollMotion();

const backToTop = document.querySelector('.back-to-top');
const siteTop = document.getElementById('site-top');
const siteHeader = document.querySelector('.site-header');
if (backToTop && siteTop) {
	let frame;
	const updateScrollControls = () => {
		const maxScroll = document.documentElement.scrollHeight - innerHeight;
		const progress = maxScroll > 0 ? Math.min(Math.max(scrollY / maxScroll, 0), 1) : 0;
		const stuck = siteHeader && siteHeader.getBoundingClientRect().top > siteTop.getBoundingClientRect().bottom + 0.5;
		if (siteHeader) siteHeader.classList.toggle('is-stuck', stuck);
		backToTop.style.setProperty('--scroll-progress', `${progress * 100}%`);
		backToTop.classList.toggle('is-visible', scrollY > 420);
		frame = undefined;
	};
	const scheduleScrollControls = () => {
		if (frame === undefined) frame = requestAnimationFrame(updateScrollControls);
	};

	backToTop.hidden = false;
	updateScrollControls();
	window.addEventListener('scroll', scheduleScrollControls, {passive: true});
	window.addEventListener('resize', scheduleScrollControls);
	backToTop.addEventListener('click', (event) => {
		event.preventDefault();
		siteTop.focus({preventScroll: true});
		window.scrollTo({top: 0, behavior: motionPreference.matches ? 'instant' : 'smooth'});
	});
}

document.querySelectorAll('[data-giving-flow]').forEach((flow) => {
	const form = flow.querySelector('[data-giving-form]');
	const recipientChoices = [...flow.querySelectorAll('input[name="recipient"]')];
	const optionsPanel = flow.querySelector('[data-giving-options]');
	const paymentPanel = flow.querySelector('[data-giving-payment]');
	const purpose = form?.querySelector('select[name="purpose"]');
	const amount = form?.querySelector('input[name="amount"]');
	const donorFields = form?.querySelector('[data-gift-donor-fields]');
	if (!form || !recipientChoices.length || !optionsPanel || !paymentPanel || !purpose || !amount || !donorFields) return;

	const checkedRecipient = () => form.querySelector('input[name="recipient"]:checked');
	const hidePaymentDetails = () => {
		paymentPanel.hidden = true;
		paymentPanel.querySelectorAll('[data-payment-details-for]').forEach((details) => { details.hidden = true; });
	};
	const updateSummary = () => {
		const selected = checkedRecipient();
		const selectedCard = selected?.closest('[data-recipient-label]');
		const amountNumber = Number(amount.value);
		flow.querySelector('[data-selected-recipient]').textContent = selectedCard?.dataset.recipientLabel || '';
		flow.querySelector('[data-transfer-recipient]').textContent = selectedCard?.dataset.recipientLabel || '';
		flow.querySelector('[data-transfer-purpose]').textContent = purpose.selectedOptions[0]?.textContent.trim() || '';
		flow.querySelector('[data-transfer-amount]').textContent = amountNumber > 0 ? `$${amountNumber.toFixed(2)}` : '';
		paymentPanel.querySelectorAll('[data-payment-details-for]').forEach((details) => {
			details.hidden = details.dataset.paymentDetailsFor !== selected?.value;
		});
	};
	const updateDonorFields = () => {
		const anonymous = form.querySelector('input[name="anonymous"]:checked')?.value === '1';
		donorFields.hidden = anonymous;
		donorFields.querySelectorAll('input').forEach((input) => {
			input.disabled = anonymous;
			input.required = !anonymous && ['donor_name', 'donor_email'].includes(input.name);
		});
	};
	const updateRecipient = () => {
		optionsPanel.hidden = !checkedRecipient();
		hidePaymentDetails();
		updateSummary();
	};
	const showPaymentDetails = () => {
		const selected = checkedRecipient();
		if (!selected) {
			recipientChoices[0].reportValidity();
			return;
		}
		if (!amount.reportValidity()) return;
		const requiredDonorField = [...donorFields.querySelectorAll('input[required]')].find((input) => !input.reportValidity());
		if (requiredDonorField) return;
		updateSummary();
		paymentPanel.hidden = false;
		paymentPanel.querySelector('h2')?.focus({preventScroll: true});
		paymentPanel.scrollIntoView({behavior: motionPreference.matches ? 'instant' : 'smooth', block: 'start'});
	};

	recipientChoices.forEach((choice) => choice.addEventListener('change', updateRecipient));
	form.querySelector('[data-show-payment]')?.addEventListener('click', () => showPaymentDetails());
	form.querySelectorAll('input[name="anonymous"]').forEach((choice) => {
		choice.addEventListener('change', () => {
			updateDonorFields();
			hidePaymentDetails();
		});
	});
	purpose.addEventListener('change', hidePaymentDetails);
	amount.addEventListener('input', () => {
		flow.querySelectorAll('[data-amount-preset]').forEach((button) => {
			button.setAttribute('aria-pressed', String(Number(button.dataset.amountPreset) === Number(amount.value)));
		});
		hidePaymentDetails();
		updateSummary();
	});
	flow.querySelectorAll('[data-amount-preset]').forEach((button) => {
		button.addEventListener('click', () => {
			amount.value = button.dataset.amountPreset;
			amount.dispatchEvent(new Event('input', {bubbles: true}));
		});
	});
	donorFields.querySelectorAll('input').forEach((input) => input.addEventListener('input', hidePaymentDetails));

	updateDonorFields();
	updateRecipient();
});
