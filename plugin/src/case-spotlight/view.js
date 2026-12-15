/**
 * Case Study Spotlight front end (Interactivity API). One story is active:
 * its name is highlighted and its video fills the large player. Choosing
 * another name switches the player and stops the video that was playing.
 */
import { store, getContext, getElement } from '@wordpress/interactivity';

const storiesOf = ( root ) =>
	Array.from(
		root.querySelectorAll( ':scope > .iws-spot__list > .iws-story' )
	);

store( 'iws/case-spotlight', {
	actions: {
		choose() {
			const context = getContext();
			const story = getElement().ref.closest( '.iws-story' );
			const index = storiesOf( story.closest( '.iws-spot' ) ).indexOf(
				story
			);
			if ( index >= 0 ) {
				context.active = index;
			}
		},
	},
	callbacks: {
		init() {
			getElement().ref.classList.add( 'is-enhanced' );
			getContext().ready = true;
		},
		sync() {
			const { active, ready } = getContext();
			if ( ! ready ) {
				return;
			}
			storiesOf( getElement().ref ).forEach( ( story, i ) => {
				const on = i === active;
				const tab = story.querySelector( '.iws-story__tab' );
				const panel = story.querySelector( '.iws-story__panel' );
				story.classList.toggle( 'is-active', on );
				tab.setAttribute( 'aria-expanded', on ? 'true' : 'false' );
				panel.hidden = ! on;
				if ( ! on ) {
					panel
						.querySelectorAll( '.wp-block-iws-lite-video' )
						.forEach( ( video ) =>
							video.dispatchEvent(
								new window.CustomEvent( 'iws-video-stop' )
							)
						);
				}
			} );
		},
	},
} );
