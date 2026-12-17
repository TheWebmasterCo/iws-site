/**
 * Sync buttons on Settings → IWS Content Sync. Runs the sync one small page per
 * request, so a long first import never hits a server time limit.
 */
( function () {
	const { apiFetch } = window.wp;
	const config = window.iwsSync;
	const status = document.getElementById( 'iws-sync-status' );
	const log = document.getElementById( 'iws-sync-log' );
	const stopButton = document.querySelector( '[data-iws-sync="stop"]' );
	const buttons = document.querySelectorAll(
		'[data-iws-sync]:not([data-iws-sync="stop"])'
	);
	let stopped = false;

	const format = ( text, ...values ) => {
		let i = 0;
		return text.replace( /%(\d\$)?[sd]/g, () => values[ i++ ] );
	};

	const say = ( text, isError ) => {
		status.innerHTML = '';
		const p = document.createElement( 'p' );
		p.textContent = text;
		if ( isError ) {
			p.style.color = '#b32d2e';
		}
		status.appendChild( p );
	};

	const addLog = ( entry ) => {
		const li = document.createElement( 'li' );
		const label = document.createElement( 'strong' );
		label.textContent = entry.result + ': ';
		li.appendChild( label );
		const link = document.createElement( entry.edit ? 'a' : 'span' );
		link.textContent = entry.title || '(no title)';
		if ( entry.edit ) {
			link.href = entry.edit;
		}
		li.appendChild( link );
		if ( entry.message ) {
			li.appendChild( document.createTextNode( ' ' + entry.message ) );
		}
		log.prepend( li );
	};

	const busy = ( on ) => {
		buttons.forEach( ( b ) => ( b.disabled = on ) );
		stopButton.hidden = ! on;
	};

	const check = async () => {
		say( config.i18n.working );
		try {
			const info = await apiFetch( { path: '/iws-sync/v1/pull/check' } );
			const lines = Object.entries( info.types ).map(
				( [ type, t ] ) =>
					`${ type }: ${ t.counts.publish } published, ${
						t.counts.draft
					} drafts, ${ t.counts.private } private, ${
						t.counts.future
					} scheduled`
			);
			say( `${ info.name } (${ info.url }) — ${ lines.join( ' · ' ) }` );
		} catch ( error ) {
			say( error.message, true );
		}
	};

	const sync = async ( full ) => {
		const force = document.getElementById( 'iws-sync-force' ).checked;
		stopped = false;
		busy( true );
		try {
			for ( const type of config.types ) {
				let page = 1;
				let result;
				do {
					if ( stopped ) {
						say( config.i18n.stopped );
						return;
					}
					result = await apiFetch( {
						path: '/iws-sync/v1/pull/step',
						method: 'POST',
						data: { type, page, full, force },
					} );
					result.log.forEach( addLog );
					say(
						result.total_pages
							? format(
									config.i18n.page,
									type,
									page,
									result.total_pages
								)
							: format( config.i18n.nothing, type )
					);
					page++;
				} while ( ! result.done );
			}
			say( config.i18n.done );
		} catch ( error ) {
			say( error.message, true );
		} finally {
			busy( false );
		}
	};

	document.addEventListener( 'click', ( event ) => {
		const button = event.target.closest( '[data-iws-sync]' );
		if ( ! button ) {
			return;
		}
		const action = button.dataset.iwsSync;
		if ( action === 'check' ) {
			check();
		} else if ( action === 'sync' ) {
			sync( false );
		} else if ( action === 'full' ) {
			sync( true );
		} else if ( action === 'stop' ) {
			stopped = true;
		}
	} );
} )();
