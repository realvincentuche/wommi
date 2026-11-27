'use strict';

const menuToggle = document.querySelector('.menu-toggle');
const menu = document.getElementById('site-menu');
const quickMenu = document.getElementById('quick-menu');

if (menuToggle && menu && quickMenu) {
	const mobile = matchMedia('(max-width: 820px)');
	const setMenu = (open) => {
		menuToggle.setAttribute('aria-expanded', String(open));
		menuToggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
		menuToggle.setAttribute('aria-controls', mobile.matches ? menu.id : quickMenu.id);
		menu.classList.toggle('is-open', open && mobile.matches);
		quickMenu.hidden = !open || mobile.matches;
	};

	document.documentElement.classList.add('js');
	setMenu(false);
	mobile.addEventListener('change', () => setMenu(false));
	menuToggle.addEventListener('click', () => setMenu(menuToggle.getAttribute('aria-expanded') !== 'true'));
	for (const navigation of [menu, quickMenu]) {
		navigation.addEventListener('click', (event) => {
			if (event.target.closest('a')) setMenu(false);
		});
	}
	document.addEventListener('keydown', (event) => {
		if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
			setMenu(false);
			menuToggle.focus();
		}
	});
}

document.querySelectorAll('[data-carousel]').forEach((carousel) => {
	const slides = [...carousel.querySelectorAll('[data-slide]')];
	const controls = [...carousel.querySelectorAll('[data-slide-control]')];
	carousel.classList.add('is-ready');

	controls.forEach((control, index) => {
		control.addEventListener('click', () => {
			slides.forEach((slide, slideIndex) => { slide.hidden = slideIndex !== index; });
			controls.forEach((button, buttonIndex) => button.setAttribute('aria-pressed', String(buttonIndex === index)));
		});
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
