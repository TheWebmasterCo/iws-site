/**
 * Countdown Ticket: recompute days left on page load (cached pages stay correct)
 * and switch to the closed state after the deadline.
 */
import { store, getContext } from '@wordpress/interactivity';

store( 'iws/countdown', {
	callbacks: {
		tick() {
			const context = getContext();
			if ( ! context.deadline ) {
				return;
			}
			const ms = new Date( context.deadline ) - Date.now();
			context.closed = ms <= 0;
			context.days = context.closed ? 0 : Math.ceil( ms / 86400000 );
			context.unit = context.days === 1 ? context.one : context.many;
		},
	},
} );
