/**
 * Testimonial Slider front end (Interactivity API, no jQuery, no slider library).
 * The list scrolls natively (swipe, trackpad, keyboard); the arrows step one card.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const trackOf = ( el ) =>
	el
		.closest( '.wp-block-iws-testimonial-slider' )
		.querySelector( '.iws-ts__track' );

function step( dir ) {
	const track = trackOf( getElement().ref );
	const slide = track.querySelector( '.iws-ts__slide' );
	const gap = parseFloat( window.getComputedStyle( track ).columnGap ) || 0;
	const reduce = window.matchMedia(
		'(prefers-reduced-motion: reduce)'
	).matches;
	track.scrollBy( {
		left: dir * ( slide.offsetWidth + gap ),
		behavior: reduce ? 'auto' : 'smooth',
	} );
}

function sync( track, context ) {
	const max = track.scrollWidth - track.clientWidth;
	context.atStart = track.scrollLeft <= 2;
	context.atEnd = track.scrollLeft >= max - 2;
}

store( 'iws/testimonial-slider', {
	actions: {
		prev() {
			step( -1 );
		},
		next() {
			step( 1 );
		},
	},
	callbacks: {
		init() {
			const context = getContext();
			const track = getElement().ref.querySelector( '.iws-ts__track' );
			context.ready = true;
			sync( track, context );
			// Card widths change with the window; keep the arrows honest.
			new window.ResizeObserver( () => sync( track, context ) ).observe(
				track
			);
		},
		sync() {
			sync( getElement().ref, getContext() );
		},
	},
} );
