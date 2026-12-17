/**
 * Calendar Strip front end (Interactivity API, no jQuery): the "This week"
 * button opens and closes the list; Escape or a click outside closes it.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

store( 'iws/events-strip', {
	actions: {
		toggle() {
			const context = getContext();
			context.open = ! context.open;
		},
		close() {
			const context = getContext();
			context.open = false;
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
