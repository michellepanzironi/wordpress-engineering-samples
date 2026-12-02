/** Mobile navigation state and interaction. */

// Mirrors $breakpoint-header-desktop in css/src/mixins/_header-typography.scss.
const DESKTOP_QUERY = '(min-width: 960px)';

class MobileNav {
	constructor() {
		this.mobileNav = null;
		this.scrim = null;
		this.container = null;
		this.menuButton = null;
		this.closeButtons = null;
		this.backButtons = null;
		this.rootLinks = null;
		this.rootTitles = null;
		this.screens = null;
		this.searchButtons = null;

		this.state = 'closed'; // 'closed', 'root', or specific section name
		this.activeSection = null;
	}

	init() {
		this.mobileNav = document.querySelector('.pes-mobile-nav');
		this.scrim = document.querySelector('.pes-mobile-nav__scrim');
		this.container = document.querySelector('.pes-mobile-nav__container');
		this.menuButton = document.querySelector('.pes-masthead__button--menu');
		this.closeButtons = Array.from(document.querySelectorAll('.pes-mobile-nav__close'));
		this.backButtons = Array.from(document.querySelectorAll('.pes-mobile-nav__back'));
		this.rootLinks = Array.from(document.querySelectorAll('.pes-mobile-nav__root-link'));
		this.rootTitles = Array.from(document.querySelectorAll('.pes-mobile-nav__root-title'));
		this.screens = Array.from(document.querySelectorAll('.pes-mobile-nav__screen'));
		this.searchButtons = Array.from(document.querySelectorAll('.pes-mobile-nav__search-button'));

		if (!this.mobileNav || !this.menuButton) {
			return;
		}

		this.menuButton.setAttribute('aria-controls', this.mobileNav.id);
		this.setAriaState();
		this.attachHandlers();
		this.watchDesktopBreakpoint();
	}

	/**
	 * CSS hides the mobile nav at the desktop breakpoint, but the JS open state
	 * (and its body scroll lock) would otherwise survive the transition.
	 */
	watchDesktopBreakpoint() {
		if (typeof window.matchMedia !== 'function') {
			return;
		}

		const desktopQuery = window.matchMedia(DESKTOP_QUERY);

		const handleChange = (event) => {
			if (event.matches && this.state !== 'closed') {
				this.close(false);
			}
		};

		if (typeof desktopQuery.addEventListener === 'function') {
			desktopQuery.addEventListener('change', handleChange);
		} else {
			desktopQuery.addListener(handleChange);
		}
	}

	attachHandlers() {
		this.menuButton.addEventListener('click', () => {
			document.dispatchEvent(new CustomEvent('pes:mobile-nav-opening'));
			this.openRoot();
		});

		this.closeButtons.forEach((btn) => {
			btn.addEventListener('click', () => {
				this.close();
			});
		});

		this.scrim.addEventListener('click', () => {
			this.close();
		});

		this.rootLinks.forEach((link) => {
			link.addEventListener('click', (e) => {
				const section = link.getAttribute('data-section');
				this.openSection(section);
			});
		});

		// Handle two-state behavior for category title links on mobile
		this.rootTitles.forEach((title) => {
			title.addEventListener('click', (e) => {
				const section = title.getAttribute('data-section');
				if (!section) {
					return; // No data-section means no dropdown, allow navigation
				}

				// If the section is not already open, prevent navigation and open it
				if (this.activeSection !== section) {
					e.preventDefault();
					this.openSection(section);
				}
				// If already open, allow the navigation to proceed
			});
		});

		this.backButtons.forEach((btn) => {
			btn.addEventListener('click', () => {
				this.openRoot();
			});
		});

		this.searchButtons.forEach((btn) => {
			btn.addEventListener('click', () => {
				document.dispatchEvent(new CustomEvent('pes:search-requested', { detail: { trigger: btn } }));
			});
		});

		document.addEventListener('keydown', (e) => {
			if (this.state === 'closed') {
				return;
			}

			if (e.key === 'Escape' || e.key === 'Esc') {
				e.preventDefault();
				this.close();
				return;
			}

			if (e.key === 'Tab') {
				this.trapFocus(e);
			}
		});

		this.attachAccordionHandlers();

		document.addEventListener('pes:search-opening', () => {
			this.close(false);
		});
	}

	attachAccordionHandlers() {
		const toggles = Array.from(document.querySelectorAll('.pes-mobile-section-group__toggle'));

		toggles.forEach((toggle) => {
			// Remember the markup-declared state so re-entering a section restores it.
			toggle.dataset.defaultExpanded = toggle.getAttribute('aria-expanded') === 'true' ? 'true' : 'false';
			this.setAccordionState(toggle, toggle.dataset.defaultExpanded === 'true');

			toggle.addEventListener('click', () => {
				const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
				this.setAccordionState(toggle, !isExpanded);
			});
		});
	}

	setAccordionState(toggle, expanded) {
		toggle.setAttribute('aria-expanded', expanded ? 'true' : 'false');

		const content = document.getElementById(toggle.getAttribute('aria-controls'));
		if (content) {
			content.style.display = expanded ? 'block' : 'none';
		}
	}

	resetAccordions(screen) {
		if (!screen) {
			return;
		}

		Array.from(screen.querySelectorAll('.pes-mobile-section-group__toggle')).forEach((toggle) => {
			this.setAccordionState(toggle, toggle.dataset.defaultExpanded === 'true');
		});
	}

	openRoot() {
		this.state = 'root';
		this.activeSection = null;
		this.updateVisibility();
		this.preventBackgroundScroll(true);
		this.setAriaState();
		this.focusFirstInActiveScreen();
	}

	openSection(sectionName) {
		this.state = sectionName;
		this.activeSection = sectionName;
		this.updateVisibility();
		this.resetAccordions(this.container.querySelector(`[data-screen="${sectionName}"]`));
		this.setAriaState();
		this.focusFirstInActiveScreen();
	}

	close(returnFocus = true) {
		this.state = 'closed';
		this.activeSection = null;
		this.updateVisibility();
		this.preventBackgroundScroll(false);
		this.setAriaState();
		if (returnFocus) {
			this.returnFocus();
		}
	}

	updateVisibility() {
		this.screens.forEach((screen) => {
			screen.classList.remove('is-active');
			screen.setAttribute('inert', '');
		});

		if (this.state === 'closed') {
			this.mobileNav.classList.remove('is-open');
			this.mobileNav.setAttribute('inert', '');
		} else {
			this.mobileNav.classList.add('is-open');
			this.mobileNav.removeAttribute('inert');

			if (this.state === 'root') {
				const rootScreen = this.container.querySelector('[data-screen="root"]');
				if (rootScreen) {
					rootScreen.classList.add('is-active');
					rootScreen.removeAttribute('inert');
				}
			} else {
				const sectionScreen = this.container.querySelector(`[data-screen="${this.state}"]`);
				if (sectionScreen) {
					sectionScreen.classList.add('is-active');
					sectionScreen.removeAttribute('inert');
				}
			}
		}
	}

	preventBackgroundScroll(prevent) {
		if (prevent) {
			document.body.style.overflow = 'hidden';
		} else {
			document.body.style.overflow = '';
		}
	}

	setAriaState() {
		const isOpen = this.state !== 'closed';

		this.menuButton.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		this.menuButton.setAttribute('aria-controls', this.mobileNav.id);

		this.mobileNav.setAttribute('aria-hidden', !isOpen ? 'true' : 'false');

		this.scrim.setAttribute('aria-hidden', !isOpen ? 'true' : 'false');
	}

	returnFocus() {
		if (this.menuButton) {
			this.menuButton.focus();
		}
	}

	getFocusableElements() {
		return Array.from(
			this.container.querySelectorAll(
				'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
			)
		).filter(
			(element) =>
				!element.closest('[inert]') &&
				element.getClientRects().length > 0
		);
	}

	focusFirstInActiveScreen() {
		const focusableElements = this.getFocusableElements();
		if (focusableElements.length > 0) {
			focusableElements[0].focus();
		}
	}

	trapFocus(event) {
		const focusableElements = this.getFocusableElements();
		if (focusableElements.length === 0) {
			event.preventDefault();
			this.container.focus();
			return;
		}

		const first = focusableElements[0];
		const last = focusableElements[focusableElements.length - 1];
		const activeElement = document.activeElement;
		const activeIndex = focusableElements.indexOf(activeElement);

		if (!this.container.contains(activeElement)) {
			event.preventDefault();
			(event.shiftKey ? last : first).focus();
		} else if (event.shiftKey && activeIndex <= 0) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && activeIndex === focusableElements.length - 1) {
			event.preventDefault();
			first.focus();
		}
	}
}

export default new MobileNav();
