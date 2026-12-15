/**
 * Lite Video front end (Interactivity API, ~1 KB, no jQuery).
 * Swaps the poster for the player on click and moves focus into it.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

store( 'iws/lite-video', {
	actions: {
		play() {
			const context = getContext();
			context.activeSrc = context.src;
		},
		stop() {
			getContext().activeSrc = null;
		},
	},
	callbacks: {
		focusPlayer() {
			const { activeSrc } = getContext();
			if ( activeSrc ) {
				getElement().ref.focus();
			}
		},
	},
} );
