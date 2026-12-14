/**
 * Mega Nav front end (Interactivity API, no jQuery).
 *
 * Desktop: a top item opens on click, or on hover with a mouse; one panel at a
 * time; Escape, a click outside or a link click closes it. Phones and tablets
 * (up to 1160px): the Menu button opens a full-page menu, panels become an
 * accordion, focus stays inside the menu and the page behind it can't scroll.
 */
import {
	store,
	getContext,
	getElement,
	withScope,
} from '@wordpress/interactivity';

const MOBILE = '(max-width: 1160px)';
const HOVER = '(hover: hover) and (pointer: fine)';

let hoverTimer;
let wasMobileOpen = false;
let restoreFocus = false;

const isMobile = () => window.matchMedia( MOBILE ).matches;
const canHover = () => window.matchMedia( HOVER ).matches;

/**
 * Focusable controls inside an element that are actually shown.
 *
 * @param {HTMLElement} root Element to search.
 * @return {HTMLElement[]} Visible links and buttons, in order.
 */
function focusables( root ) {
	return Array.from(
		root.querySelectorAll( 'a[href], button:not([disabled])' )
	).filter( ( el ) => el.getClientRects().length > 0 );
}

const { state } = store( 'iws/mega-nav', {
	state: {
		get isOpen() {
			const context = getContext();
			return !! context.id && context.openId === context.id;
		},
		get hasOpen() {
			return !! getContext().openId;
		},
	},
	actions: {
		toggle() {
			const context = getContext();
			clearTimeout( hoverTimer );
			context.openId = state.isOpen ? null : context.id;
		},
		hoverIn() {
			if ( isMobile() || ! canHover() ) {
				return;
			}
			const context = getContext();
			clearTimeout( hoverTimer );
			// Open after a short pause (passing over an item shouldn't open
			// it); switch at once when another panel is already open.
			hoverTimer = setTimeout(
				withScope( () => {
					context.openId = context.id;
				} ),
				context.openId ? 0 : 140
			);
		},
		hoverOut() {
			if ( isMobile() || ! canHover() ) {
				return;
			}
			const context = getContext();
			clearTimeout( hoverTimer );
			hoverTimer = setTimeout(
				withScope( () => {
					if ( context.openId === context.id ) {
						context.openId = null;
					}
				} ),
				260
			);
		},
		toggleMobile() {
			const context = getContext();
			context.mobileOpen = ! context.mobileOpen;
			context.openId = null;
		},
		closeMobile() {
			const context = getContext();
			restoreFocus = true;
			context.mobileOpen = false;
			context.openId = null;
		},
		panelClick( event ) {
			// Following a link (often to a section of this page) closes the menu.
			if ( event.target.closest( 'a[href]' ) ) {
				const context = getContext();
				context.openId = null;
				context.mobileOpen = false;
			}
		},
		onDocumentClick( event ) {
			const context = getContext();
			if ( ! context.openId || context.mobileOpen ) {
				return;
			}
			const { ref } = getElement();
			if ( ! ref.contains( event.target ) ) {
				context.openId = null;
			}
		},
		onKeydown( event ) {
			const context = getContext();
			const { ref } = getElement();
			if ( 'Escape' === event.key ) {
				if ( context.openId ) {
					const toggle = ref.querySelector(
						`[aria-controls="${ context.openId }"]`
					);
					context.openId = null;
					if ( toggle ) {
						toggle.focus();
					}
				} else if ( context.mobileOpen ) {
					restoreFocus = true;
					context.mobileOpen = false;
				}
				return;
			}
			// Full-page menu: Tab cycles inside it.
			if ( 'Tab' === event.key && context.mobileOpen ) {
				const drawer = ref.querySelector( '.iws-mnav__drawer' );
				const items = focusables( drawer );
				if ( ! items.length ) {
					return;
				}
				const first = items[ 0 ];
				const last = items[ items.length - 1 ];
				const active = ref.ownerDocument.activeElement;
				if ( event.shiftKey && active === first ) {
					event.preventDefault();
					last.focus();
				} else if ( ! event.shiftKey && active === last ) {
					event.preventDefault();
					first.focus();
				}
			}
		},
	},
	callbacks: {
		init() {
			const context = getContext();
			context.enhanced = true;
			// Leaving the phone layout closes the full-page menu.
			window.matchMedia( MOBILE ).addEventListener(
				'change',
				withScope( () => {
					context.mobileOpen = false;
					context.openId = null;
				} )
			);
		},
		place() {
			// Small dropdowns open just below the header's gold rule, however
			// tall the header row is.
			if ( ! state.isOpen || isMobile() ) {
				return;
			}
			const { ref } = getElement();
			const head = ref.closest( 'header' );
			if ( ! head ) {
				return;
			}
			const drop =
				head.getBoundingClientRect().bottom -
				ref.getBoundingClientRect().bottom;
			ref.style.setProperty(
				'--iws-mnav-drop',
				`${ Math.max( 0, Math.round( drop ) ) }px`
			);
		},
		syncMobile() {
			const { mobileOpen } = getContext();
			const { ref } = getElement();
			const root = ref.ownerDocument.documentElement;
			root.classList.toggle( 'iws-mnav-open', mobileOpen );
			if ( mobileOpen && ! wasMobileOpen ) {
				const close = ref.querySelector( '.iws-mnav__close' );
				if ( close ) {
					close.focus();
				}
			} else if ( ! mobileOpen && wasMobileOpen && restoreFocus ) {
				const burger = ref.parentElement.querySelector(
					':scope > .iws-mnav__burger'
				);
				if ( burger ) {
					burger.focus();
				}
			}
			if ( ! mobileOpen ) {
				restoreFocus = false;
			}
			wasMobileOpen = mobileOpen;
		},
	},
} );
