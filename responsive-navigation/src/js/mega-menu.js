/** Desktop pes-mega-menu interaction. */

class MegaMenu {
	init() {
		this.megaMenu = document.querySelector('.pes-mega-menu');
		this.triggers = Array.from(document.querySelectorAll('.pes-mega-menu-trigger'));
		this.panels = Array.from(document.querySelectorAll('.pes-mega-menu__panel'));
		this.scrim = document.querySelector('.pes-mega-menu__scrim');
		this.activePanel = null;
		this.closeTimer = null;

		if (!this.megaMenu || !this.triggers.length) {
			return;
		}

		this.attachTriggerHandlers();
		this.attachMenuHandlers();
		this.attachKeyboardHandlers();
	}

	attachTriggerHandlers() {
		this.triggers.forEach((trigger) => {
			const open = () => {
				document.dispatchEvent(new CustomEvent('pes:mega-menu-opening'));
				this.openPanel(trigger);
			};

			trigger.addEventListener('mouseenter', open);
			trigger.addEventListener('focus', open);

			// Buttons have no destination; activation (click, Enter, Space) opens the panel.
			if (trigger.tagName === 'BUTTON') {
				trigger.addEventListener('click', open);
			}
		});
	}

	attachMenuHandlers() {
		this.megaMenu.addEventListener('mouseleave', () => {
			this.closeMenu();
		});
	}

	attachKeyboardHandlers() {
		document.addEventListener('keydown', (e) => {
			if (e.key === 'Escape' || e.key === 'Esc') {
				if (this.activePanel) {
					e.preventDefault();
					this.closeMenu();
				}
			}
		});

		// Close when focus leaves the nav triggers and panel region entirely.
		const nav = document.querySelector('.pes-masthead__nav');
		const handleFocusOut = (e) => {
			if (!this.activePanel) {
				return;
			}

			const next = e.relatedTarget;
			if (next && (this.megaMenu.contains(next) || (nav && nav.contains(next)))) {
				return;
			}

			// Mouse users clicking non-focusable panel content blur the trigger; hover keeps it open.
			if (this.megaMenu.matches(':hover') || (nav && nav.matches(':hover'))) {
				return;
			}

			this.closeMenu();
		};

		this.megaMenu.addEventListener('focusout', handleFocusOut);
		if (nav) {
			nav.addEventListener('focusout', handleFocusOut);
		}

		document.addEventListener('pes:search-opening', () => {
			this.closeMenu(0);
		});
	}

	openPanel(trigger) {
		if (this.closeTimer) {
			clearTimeout(this.closeTimer);
		}

		const panelName = trigger.getAttribute('data-panel');
		const panel = document.querySelector(`.pes-mega-menu .pes-mega-menu__panel[data-panel="${panelName}"]`);

		if (!panel) {
			// If no panel found (link not yet implemented), allow normal navigation
			return;
		}

		if (this.activePanel && this.activePanel !== panel) {
			this.activePanel.classList.remove('is-active');
		}

		panel.classList.add('is-active');
		this.activePanel = panel;

		this.megaMenu.classList.add('is-active');

		this.triggers.forEach((t) => {
			t.setAttribute('aria-expanded', t === trigger ? 'true' : 'false');
		});

		if (this.scrim) {
			this.scrim.classList.add('is-visible');
		}
	}

	closeMenu(delay = 100) {
		// Add slight delay to prevent flickering on mouse transitions
		this.closeTimer = setTimeout(() => {
			if (this.activePanel) {
				this.activePanel.classList.remove('is-active');
			}

			this.activePanel = null;

			this.megaMenu.classList.remove('is-active');

			this.triggers.forEach((t) => {
				t.setAttribute('aria-expanded', 'false');
			});

			if (this.scrim) {
				this.scrim.classList.remove('is-visible');
			}
		}, delay);
	}
}

export default new MegaMenu();
