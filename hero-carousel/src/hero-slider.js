/** Homepage hero slideshow; PHP renders the first slide active for LCP. */

const AUTOPLAY_DEFAULT_MS = 5000;
const REDUCED_MOTION_QUERY = '(prefers-reduced-motion: reduce)';
const AXIS_LOCK_PX = 10;
const DRAG_THRESHOLD_PX = 50;

function initHeroSlider( hero ) {
	const track = hero.querySelector( '.pes-hero__items' );
	const items = Array.from( hero.querySelectorAll( '.pes-hero__item' ) );

	if ( ! track || items.length < 2 ) {
		return;
	}

	const dots = Array.from( hero.querySelectorAll( '.pes-hero__dot' ) );
	const autoplayToggle = hero.querySelector( '.pes-hero__autoplay' );
	const liveRegion = hero.querySelector( '.pes-hero__live' );
	const autoplayMs = parseInt( hero.getAttribute( 'data-autoplay' ), 10 ) || AUTOPLAY_DEFAULT_MS;
	const reduceMotion = window.matchMedia && window.matchMedia( REDUCED_MOTION_QUERY ).matches;

	// Clone the first/last slides onto each end of the track so autoplay's
	// last-to-first wrap can slide one step forward instead of jumping back
	// across every slide; the clones are cosmetic only and hidden from a11y.
	function createBoundaryClone( item ) {
		const clone = item.cloneNode( true );
		clone.classList.remove( 'is-active' );
		clone.setAttribute( 'aria-hidden', 'true' );
		clone.setAttribute( 'inert', '' );
		return clone;
	}

	let leadingClone = createBoundaryClone( items[ items.length - 1 ] );
	let trailingClone = createBoundaryClone( items[ 0 ] );
	track.insertBefore( leadingClone, track.firstChild );
	track.appendChild( trailingClone );

	let index = items.findIndex( ( item ) => item.classList.contains( 'is-active' ) );
	if ( index < 0 ) {
		index = 0;
	}
	let timer = null;
	let autoplayPaused = false;
	let pendingSnap = null;

	function updateAutoplayControl() {
		if ( ! autoplayToggle ) {
			return;
		}

		const isRunning = Boolean( timer );
		const label = isRunning
			? autoplayToggle.dataset.pauseLabel
			: autoplayToggle.dataset.resumeLabel;
		autoplayToggle.textContent = label;
		autoplayToggle.setAttribute( 'aria-label', label );
	}

	function setTrackPosition( position, animate ) {
		if ( pendingSnap ) {
			track.removeEventListener( 'transitionend', pendingSnap );
			pendingSnap = null;
		}

		if ( ! animate ) {
			track.style.transition = 'none';
		}

		track.style.transform = `translateX(-${ position * 100 }%)`;

		if ( ! animate ) {
			// Force a reflow so the next animated move doesn't inherit this jump.
			void track.offsetHeight;
			track.style.transition = '';
		}
	}

	function snapAfterTransition( finalPosition ) {
		pendingSnap = ( event ) => {
			if ( event.target !== track || event.propertyName !== 'transform' ) {
				return;
			}
			track.removeEventListener( 'transitionend', pendingSnap );
			pendingSnap = null;
			setTrackPosition( finalPosition, false );
		};
		track.addEventListener( 'transitionend', pendingSnap );
	}

	function refreshBoundaryClone( clone, sourceItem ) {
		const refreshedClone = createBoundaryClone( sourceItem );
		clone.replaceWith( refreshedClone );
		return refreshedClone;
	}

	function setActive( nextIndex ) {
		nextIndex = ( nextIndex + items.length ) % items.length;

		if ( nextIndex === index ) {
			return;
		}

		const forwardWrap = index === items.length - 1 && nextIndex === 0;
		const backwardWrap = index === 0 && nextIndex === items.length - 1;

		items[ index ].classList.remove( 'is-active' );
		items[ index ].setAttribute( 'aria-hidden', 'true' );
		items[ index ].setAttribute( 'inert', '' );
		if ( dots[ index ] ) {
			dots[ index ].classList.remove( 'pes-hero__dot--active' );
			dots[ index ].setAttribute( 'aria-selected', 'false' );
			dots[ index ].setAttribute( 'aria-current', 'false' );
		}

		index = nextIndex;

		items[ index ].classList.add( 'is-active' );
		items[ index ].setAttribute( 'aria-hidden', 'false' );
		items[ index ].removeAttribute( 'inert' );
		if ( dots[ index ] ) {
			dots[ index ].classList.add( 'pes-hero__dot--active' );
			dots[ index ].setAttribute( 'aria-selected', 'true' );
			dots[ index ].setAttribute( 'aria-current', 'true' );
		}

		if ( liveRegion ) {
			liveRegion.textContent = `Slide ${ index + 1 } of ${ items.length }`;
		}

		// Track positions: 0 = leading clone, 1..N = real slides, N+1 = trailing clone.
		if ( reduceMotion ) {
			setTrackPosition( index + 1, false );
		} else if ( forwardWrap ) {
			trailingClone = refreshBoundaryClone( trailingClone, items[ 0 ] );
			setTrackPosition( items.length + 1, true );
			snapAfterTransition( 1 );
		} else if ( backwardWrap ) {
			leadingClone = refreshBoundaryClone( leadingClone, items[ items.length - 1 ] );
			setTrackPosition( 0, true );
			snapAfterTransition( items.length );
		} else {
			setTrackPosition( index + 1, true );
		}
	}

	setTrackPosition( index + 1, false );

	function restartAutoplay() {
		if ( reduceMotion || autoplayPaused ) {
			return;
		}

		if ( timer ) {
			clearInterval( timer );
		}
		timer = setInterval( () => setActive( index + 1 ), autoplayMs );
		updateAutoplayControl();
	}

	function stopAutoplay() {
		if ( timer ) {
			clearInterval( timer );
			timer = null;
		}
		updateAutoplayControl();
	}

	if ( autoplayToggle ) {
		if ( reduceMotion ) {
			autoplayToggle.disabled = true;
			autoplayToggle.textContent = autoplayToggle.dataset.reducedMotionLabel;
			autoplayToggle.setAttribute(
				'aria-label',
				autoplayToggle.dataset.reducedMotionLabel
			);
		} else {
			autoplayToggle.addEventListener( 'click', () => {
				autoplayPaused = ! autoplayPaused;
				if ( autoplayPaused ) {
					stopAutoplay();
				} else {
					restartAutoplay();
				}
			} );
			updateAutoplayControl();
		}
	}

	dots.forEach( ( dot, dotIndex ) => {
		dot.addEventListener( 'click', () => {
			setActive( dotIndex );
			restartAutoplay();
		} );

		dot.addEventListener( 'keydown', ( event ) => {
			if ( 'ArrowLeft' === event.key || 'ArrowRight' === event.key ) {
				event.preventDefault();
				setActive( dotIndex + ( 'ArrowRight' === event.key ? 1 : -1 ) );
				dots[ index ].focus();
				restartAutoplay();
			}
		} );
	} );

	hero.addEventListener( 'focusin', stopAutoplay );
	hero.addEventListener( 'focusout', restartAutoplay );

	// Pointer drag/swipe on the track (dots live outside it). touch-action: pan-y
	// in CSS leaves vertical scrolling to the browser.
	let drag = null;
	let suppressClick = false;

	function endDrag( event, cancelled ) {
		if ( ! drag || event.pointerId !== drag.pointerId ) {
			return;
		}

		const { dragging, dx } = drag;
		drag = null;

		if ( ! dragging ) {
			return;
		}

		track.classList.remove( 'is-dragging' );
		track.style.transition = '';
		suppressClick = true;

		if ( ! cancelled && dx <= -DRAG_THRESHOLD_PX ) {
			setActive( index + 1 );
		} else if ( ! cancelled && dx >= DRAG_THRESHOLD_PX ) {
			setActive( index - 1 );
		} else {
			setTrackPosition( index + 1, ! reduceMotion );
		}

		restartAutoplay();
	}

	track.addEventListener( 'pointerdown', ( event ) => {
		if (
			! event.isPrimary ||
			( 'mouse' === event.pointerType && 0 !== event.button )
		) {
			return;
		}

		suppressClick = false;
		drag = {
			pointerId: event.pointerId,
			startX: event.clientX,
			startY: event.clientY,
			dx: 0,
			dragging: false,
		};
	} );

	track.addEventListener( 'pointermove', ( event ) => {
		if ( ! drag || event.pointerId !== drag.pointerId ) {
			return;
		}

		// Mouse released outside the track before the drag began.
		if ( ! drag.dragging && 0 === event.buttons ) {
			drag = null;
			return;
		}

		const dx = event.clientX - drag.startX;
		const dy = event.clientY - drag.startY;

		if ( ! drag.dragging ) {
			if (
				Math.abs( dy ) >= AXIS_LOCK_PX &&
				Math.abs( dy ) > Math.abs( dx )
			) {
				drag = null;
				return;
			}

			if (
				Math.abs( dx ) < AXIS_LOCK_PX ||
				Math.abs( dx ) <= Math.abs( dy )
			) {
				return;
			}

			drag.dragging = true;
			stopAutoplay();
			// Settle any pending wrap snap so the drag starts from the real slide.
			setTrackPosition( index + 1, false );
			track.style.transition = 'none';
			track.classList.add( 'is-dragging' );
			track.setPointerCapture( event.pointerId );
			track.ownerDocument.defaultView.getSelection()?.removeAllRanges();
		}

		drag.dx = dx;
		track.style.transform = `translateX(calc(-${
			( index + 1 ) * 100
		}% + ${ dx }px))`;
	} );

	track.addEventListener( 'pointerup', ( event ) => endDrag( event, false ) );
	track.addEventListener( 'pointercancel', ( event ) =>
		endDrag( event, true )
	);

	// Swallow the click that follows a real drag so the slide link doesn't open.
	track.addEventListener(
		'click',
		( event ) => {
			if ( suppressClick ) {
				suppressClick = false;

				// detail is 0 for keyboard-activated clicks, which must still work.
				if ( 0 !== event.detail ) {
					event.preventDefault();
					event.stopPropagation();
				}
			}
		},
		true
	);

	// Native link/image dragging would steal the pointer from the slider.
	track.addEventListener( 'dragstart', ( event ) => event.preventDefault() );

	restartAutoplay();
}

export function initHeroSliders() {
	document.querySelectorAll( '[data-pes-hero]' ).forEach( initHeroSlider );
}
