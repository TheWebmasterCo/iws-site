/**
 * Calendar Strip front end (Interactivity API, no jQuery). The "This week"
 * button opens and closes the list; with a mouse it also opens on hover after
 * a short pause (passing over it shouldn't open it) and closes soon after the
 * pointer leaves, like the main menu. Escape or a click outside closes it.
 */
import {
	store,
	getContext,
	getElement,
	withScope,
} from '@wordpress/interactivity';

const HOVER = '(hover: hover) and (pointer: fine)';
const canHover = () => window.matchMedia( HOVER ).matches;

let timer;

store( 'iws/events-strip', {
	actions: {
		toggle() {
			const context = getContext();
			clearTimeout( timer );
			// A click right after hover opened it keeps it open.
			if ( context.open && context.byHover ) {
				context.byHover = false;
				return;
			}
			context.byHover = false;
			context.open = ! context.open;
		},
		hoverIn() {
			if ( ! canHover() ) {
				return;
			}
			const context = getContext();
			clearTimeout( timer );
			if ( context.open ) {
				return;
			}
			timer = setTimeout(
				withScope( () => {
					context.open = true;
					context.byHover = true;
				} ),
				140
			);
		},
		stay() {
			clearTimeout( timer );
		},
		hoverOut() {
			if ( ! canHover() ) {
				return;
			}
			const context = getContext();
			clearTimeout( timer );
			timer = setTimeout(
				withScope( () => {
					context.open = false;
					context.byHover = false;
				} ),
				260
			);
		},
	},
	callbacks: {
		onKeydown( event ) {
			const context = getContext();
			if ( context.open && 'Escape' === event.key ) {
				context.open = false;
				const { ref } = getElement();
				ref.querySelector( '.iws-estrip__toggle' )?.focus();
			}
		},
		onDocumentClick( event ) {
			const context = getContext();
			const { ref } = getElement();
			if ( context.open && ! ref.contains( event.target ) ) {
				context.open = false;
			}
		},
	},
} );
