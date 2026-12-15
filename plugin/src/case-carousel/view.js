/**
 * Case Study Carousel front end (Interactivity API, no slider library).
 * One card sits large in the middle, its neighbours smaller at the sides.
 * Arrows, arrow keys, swipe, or clicking a side card move the middle.
 * A video that leaves the middle is stopped.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const cardsOf = ( root ) =>
	Array.from(
		root.querySelectorAll(
			':scope > .iws-cases__stage > .iws-cases__track > .iws-case'
		)
	);

let swipeX = null;

store( 'iws/case-carousel', {
	state: {
		get position() {
			const { index, count } = getContext();
			return `${ index + 1 } / ${ count }`;
		},
	},
	actions: {
		prev() {
			const context = getContext();
			context.index =
				( context.index - 1 + context.count ) % context.count;
		},
		next() {
			const context = getContext();
			context.index = ( context.index + 1 ) % context.count;
		},
		focus() {
			const context = getContext();
			const card = getElement().ref.closest( '.iws-case' );
			const index = cardsOf( card.closest( '.iws-cases' ) ).indexOf(
				card
			);
			if ( index >= 0 ) {
				context.index = index;
			}
		},
		key( event ) {
			if ( event.key === 'ArrowLeft' ) {
				event.preventDefault();
				store( 'iws/case-carousel' ).actions.prev();
			} else if ( event.key === 'ArrowRight' ) {
				event.preventDefault();
				store( 'iws/case-carousel' ).actions.next();
			}
		},
		swipeStart( event ) {
			swipeX = event.pointerType === 'mouse' ? null : event.clientX;
		},
		swipeEnd( event ) {
			if ( swipeX === null ) {
				return;
			}
			const dx = event.clientX - swipeX;
			swipeX = null;
			if ( Math.abs( dx ) > 40 ) {
				const { actions } = store( 'iws/case-carousel' );
				if ( dx < 0 ) {
					actions.next();
				} else {
					actions.prev();
				}
			}
		},
	},
	callbacks: {
		init() {
			const context = getContext();
			getElement().ref.classList.add( 'is-enhanced' );
			context.ready = true;
		},
		layout() {
			const { index, count, ready } = getContext();
			if ( ! ready ) {
				return;
			}
			const half = Math.floor( count / 2 );
			cardsOf( getElement().ref ).forEach( ( card, i ) => {
				let pos = ( ( i - index + count + half ) % count ) - half;
				// With two cards, keep the other one on the right.
				if ( count === 2 && pos !== 0 ) {
					pos = 1;
				}
				const centre = pos === 0;
				card.dataset.pos = Math.abs( pos ) > 1 ? 'far' : String( pos );
				const body = card.querySelector( '.iws-case__body' );
				const focus = card.querySelector( '.iws-case__focus' );
				body.inert = ! centre;
				focus.hidden = centre || Math.abs( pos ) > 1;
				if ( ! centre ) {
					card.querySelectorAll( '.wp-block-iws-lite-video' ).forEach(
						( video ) =>
							video.dispatchEvent(
								new window.CustomEvent( 'iws-video-stop' )
							)
					);
				}
			} );
		},
	},
} );
