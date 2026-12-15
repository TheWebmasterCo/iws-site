/**
 * Reach Stats front end (Interactivity API, no library).
 * Each figure counts up once when it scrolls into view. The final number is
 * already in the HTML, so with motion reduced (or no JS) nothing changes.
 */
import { store, getElement } from '@wordpress/interactivity';

const DURATION = 1400;

function run( el ) {
	const target = parseInt( el.getAttribute( 'value' ), 10 ) || 0;
	const final = el.textContent;
	const fmt = new Intl.NumberFormat( document.documentElement.lang || 'en' );
	const start = performance.now();
	const tick = ( now ) => {
		const t = Math.min( 1, ( now - start ) / DURATION );
		const eased = 1 - Math.pow( 1 - t, 3 );
		el.textContent =
			t < 1 ? fmt.format( Math.round( target * eased ) ) + '+' : final;
		if ( t < 1 ) {
			window.requestAnimationFrame( tick );
		}
	};
	window.requestAnimationFrame( tick );
}

store( 'iws/reach-stats', {
	callbacks: {
		count() {
			if (
				! ( 'IntersectionObserver' in window ) ||
				window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
			) {
				return;
			}
			const { ref } = getElement();
			const observer = new window.IntersectionObserver(
				( entries ) => {
					if ( entries.some( ( e ) => e.isIntersecting ) ) {
						observer.disconnect();
						run( ref );
					}
				},
				{ threshold: 0.6 }
			);
			observer.observe( ref );
		},
	},
} );
