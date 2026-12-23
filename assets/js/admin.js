/**
 * Settings screen of Easy Header Footer. No jQuery.
 *
 * Built to admin.min.js with `npm run build`; WordPress loads that file.
 */
( function () {
	'use strict';

	const config = window.ehfAdmin;
	const form = document.getElementById( 'ehf-settings-form' );
	if ( ! config || ! form ) {
		return;
	}

	const text = config.text;
	const all = ( selector, root = document ) => Array.from( root.querySelectorAll( selector ) );
	const byId = ( id ) => document.getElementById( id );

	// The form of one snippet, when it is open. It is saved with a normal request.
	const snippetForm = byId( 'ehf-snippet-form' );
	let snippetDirty = false;

	/* Code editors. */

	const editors = new Map();
	const createEditor = ( textarea ) => {
		if ( ! config.editors || ! window.wp || ! window.wp.codeEditor || editors.has( textarea ) ) {
			return;
		}
		const settings = config.editors[ textarea.dataset.mode ];
		const editor = window.wp.codeEditor.initialize( textarea, {
			...settings,
			codemirror: { ...settings.codemirror, readOnly: textarea.disabled },
		} ).codemirror;
		editors.set( textarea, editor );
		editor.on( 'change', () => {
			editor.save();
			if ( textarea.form === form ) {
				markDirty();
			} else {
				snippetDirty = true;
			}
		} );
		// A click on the label moves the focus into the editor.
		const label = document.querySelector( `label[for="${ textarea.id }"]` );
		if ( label ) {
			label.addEventListener( 'click', () => editor.focus() );
			editor.getInputField().setAttribute( 'aria-label', label.textContent );
		}
	};

	/* Tabs. */

	// Tab addresses of version 3.x.
	const aliases = { 'header-footer': 'code' };
	const tabs = all( '.ehf-tab' );
	const panels = all( '.ehf-panel' );
	const saveBar = form.querySelector( '.ehf-savebar' );

	const openTab = ( wanted ) => {
		const key = aliases[ wanted ] || wanted;
		const active = tabs.find( ( tab ) => tab.dataset.tab === key ) || tabs[ 0 ];

		tabs.forEach( ( tab ) => {
			tab.classList.toggle( 'is-active', tab === active );
			if ( tab === active ) {
				tab.setAttribute( 'aria-current', 'page' );
			} else {
				tab.removeAttribute( 'aria-current' );
			}
		} );
		panels.forEach( ( panel ) => {
			panel.hidden = panel.dataset.panel !== active.dataset.tab;
		} );
		saveBar.hidden = ! form.querySelector( `[data-panel="${ active.dataset.tab }"]` );

		// Editors are created when they are visible: a hidden one has no size.
		all( `[data-panel="${ active.dataset.tab }"] textarea.ehf-code` ).forEach( createEditor );
		active.scrollIntoView( { block: 'nearest', inline: 'nearest' } );
	};

	tabs.forEach( ( tab ) => tab.addEventListener( 'click', ( event ) => {
		event.preventDefault();
		window.history.replaceState( null, '', `#${ tab.dataset.tab }` );
		openTab( tab.dataset.tab );
	} ) );
	const tabInAddress = () => window.location.hash.slice( 1 );
	// Other addresses are not tabs, such as the "Skip to main content" link.
	const isTab = ( key ) => tabs.some( ( tab ) => tab.dataset.tab === ( aliases[ key ] || key ) );
	window.addEventListener( 'hashchange', () => {
		if ( isTab( tabInAddress() ) ) {
			openTab( tabInAddress() );
		}
	} );

	const isOn = ( id ) => byId( id ).checked;
	const valueOf = ( id ) => byId( id ).value;

	/* Rows that depend on another setting. */

	const updateRows = () => {
		all( '.ehf-field[data-show-if], .ehf-field[data-condition]' ).forEach( ( row ) => {
			const { showIf, condition, values } = row.dataset;
			row.hidden = ( !! showIf && ! showIf.split( ' ' ).some( isOn ) )
				|| ( !! condition && ! values.split( ' ' ).includes( valueOf( condition ) ) );
		} );
		// A section without visible rows is hidden too.
		all( '.ehf-section', form ).forEach( ( section ) => {
			section.hidden = all( '.ehf-field', section ).every( ( row ) => row.hidden );
		} );
	};

	/* Previews. */

	const securityHeaders = () => {
		const lines = [];
		if ( isOn( 'ehf-enable-no-sniff-cb' ) ) {
			lines.push( 'X-Content-Type-Options: nosniff' );
		}
		if ( isOn( 'ehf-enable-xframe-cb' ) ) {
			const mode = valueOf( 'ehf-enable-iframe-protec' );
			lines.push( 'ALLOW-FROM' === mode
				? `Content-Security-Policy: frame-ancestors 'self' ${ valueOf( 'ehf-enable-iframe-protec-allow' ).trim() }`.trim()
				: `X-Frame-Options: ${ mode }` );
		}
		if ( isOn( 'ehf-enable-xss-cb' ) ) {
			lines.push( 'X-XSS-Protection: 1; mode=block' );
		}
		if ( 'none' !== valueOf( 'ehf-referrer-policy' ) ) {
			lines.push( `Referrer-Policy: ${ valueOf( 'ehf-referrer-policy' ) }` );
		}
		const blocked = [
			[ 'ehf-block-camera-cb', 'camera=(), microphone=()' ],
			[ 'ehf-block-location-cb', 'geolocation=()' ],
			[ 'ehf-block-payment-cb', 'payment=(), usb=()' ],
		].filter( ( [ id ] ) => isOn( id ) ).map( ( [ , value ] ) => value );
		if ( blocked.length ) {
			lines.push( `Permissions-Policy: ${ blocked.join( ', ' ) }` );
		}
		const policy = valueOf( 'ehf-csp-policy' ).trim().replace( /\s+/g, ' ' );
		if ( policy && 'none' !== valueOf( 'ehf-csp-mode' ) ) {
			lines.push( `Content-Security-Policy${ 'report' === valueOf( 'ehf-csp-mode' ) ? '-Report-Only' : '' }: ${ policy }` );
		}
		if ( isOn( 'ehf-enable-hsts-cb' ) ) {
			const directive = valueOf( 'ehf-enable-hsts-directive' );
			lines.push( `Strict-Transport-Security: max-age=${ valueOf( 'ehf-hsts-expire-time' ) }`
				+ ( directive.includes( 'subdomains' ) ? '; includeSubDomains' : '' )
				+ ( directive.includes( 'preload' ) ? '; preload' : '' ) );
		}
		return lines;
	};

	const updatePreviews = () => {
		all( '[data-removed-by]' ).forEach( ( line ) => {
			line.classList.toggle( 'is-removed', isOn( line.dataset.removedBy ) );
		} );

		const list = byId( 'ehf-headers-preview' );
		const lines = securityHeaders();
		list.replaceChildren( ...( lines.length ? lines : [ list.dataset.empty ] ).map( ( line ) => {
			const item = document.createElement( 'li' );
			const code = document.createElement( lines.length ? 'code' : 'span' );
			code.textContent = line;
			item.append( code );
			return item;
		} ) );
	};

	/* Saving. */

	const status = form.querySelector( '.ehf-savebar__status' );
	const saveButton = byId( 'ehf-save' );
	let dirty = false;
	let saving = false;

	const setStatus = ( message, state = '' ) => {
		status.textContent = message;
		status.dataset.state = state;
	};

	function markDirty() {
		dirty = true;
		if ( ! saving ) {
			setStatus( text.unsaved, 'dirty' );
		}
	}

	const post = async ( data ) => {
		data.set( 'security', config.security );
		const response = await fetch( config.ajaxurl, { method: 'POST', credentials: 'same-origin', body: data } );
		const result = await response.json();
		if ( ! result || ! result.success ) {
			throw new Error( ( result && result.data && result.data.message ) || text.failed );
		}
		return result.data;
	};

	// Show what was saved: invalid addresses and numbers are changed by the server.
	const showSaved = ( values ) => {
		Object.entries( values || {} ).forEach( ( [ id, value ] ) => {
			byId( id ).value = value;
		} );
		updatePreviews();
	};

	const save = async () => {
		if ( saving ) {
			return;
		}
		saving = true;
		dirty = false;
		// Not "disabled": the keyboard focus would be lost.
		saveButton.setAttribute( 'aria-disabled', 'true' );
		setStatus( text.saving );

		const data = new FormData( form );
		data.set( 'action', 'ehf_save_settings' );
		try {
			const result = await post( data );
			// Something may have changed while the request ran.
			if ( ! dirty ) {
				showSaved( result.values );
			}
			setStatus( dirty ? text.unsaved : result.message, dirty ? 'dirty' : 'saved' );
		} catch ( error ) {
			dirty = true;
			setStatus( error instanceof SyntaxError || error instanceof TypeError ? text.failed : error.message, 'error' );
		} finally {
			saving = false;
			saveButton.removeAttribute( 'aria-disabled' );
		}
	};

	const onChange = ( event ) => {
		updateRows();
		updatePreviews();
		if ( event.target.name ) {
			markDirty();
		}
	};
	form.addEventListener( 'input', onChange );
	form.addEventListener( 'change', onChange );
	// The browser cannot show an error on a tab that is hidden, and then does not
	// save at all. The server corrects the values.
	form.noValidate = true;
	form.addEventListener( 'submit', ( event ) => {
		event.preventDefault();
		save();
	} );

	window.addEventListener( 'beforeunload', ( event ) => {
		if ( dirty || snippetDirty ) {
			event.preventDefault();
			event.returnValue = '';
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( ( event.ctrlKey || event.metaKey ) && ! event.altKey && 's' === event.key.toLowerCase() ) {
			if ( ! saveBar.hidden ) {
				event.preventDefault();
				save();
			} else if ( snippetForm && ! snippetForm.closest( '.ehf-panel' ).hidden ) {
				event.preventDefault();
				snippetForm.requestSubmit();
			}
		}
	} );

	if ( /Mac|iPhone|iPad/.test( window.navigator.platform ) ) {
		form.querySelector( '.ehf-savebar__hint kbd' ).textContent = '\u2318S';
	}

	/* Snippets. */

	if ( snippetForm ) {
		// As above: a wrong number in a hidden row would stop the save without a word.
		snippetForm.noValidate = true;
		snippetForm.addEventListener( 'input', ( event ) => {
			updateRows();
			if ( event.target.name ) {
				snippetDirty = true;
			}
		} );
		snippetForm.addEventListener( 'submit', () => {
			snippetDirty = false;
		} );
	}

	/* Tools. */

	// Text to copy: a click selects all of it.
	all( '.ehf-copy' ).forEach( ( field ) => field.addEventListener( 'focus', () => field.select() ) );

	const copyStatus = byId( 'ehf-copy-status' );
	byId( 'ehf-copy' ).addEventListener( 'click', async () => {
		const data = new FormData();
		data.set( 'action', 'ehf_copy_settings' );
		copyStatus.textContent = '';
		let settings;
		try {
			settings = ( await post( data ) ).settings;
		} catch ( error ) {
			copyStatus.textContent = text.failed;
			return;
		}
		try {
			await window.navigator.clipboard.writeText( settings );
			copyStatus.textContent = text.copied;
		} catch ( error ) {
			copyStatus.textContent = text.copyFailed;
		}
	} );

	all( 'form[data-confirm]' ).forEach( ( confirmed ) => {
		const dialog = byId( confirmed.dataset.confirm );
		if ( ! dialog.showModal ) {
			return;
		}
		confirmed.addEventListener( 'submit', ( event ) => {
			event.preventDefault();
			dialog.returnValue = '';
			dialog.showModal();
		} );
		dialog.addEventListener( 'close', () => {
			if ( 'confirm' === dialog.returnValue ) {
				dirty = false;
				snippetDirty = false;
				confirmed.submit();
			}
		} );
	} );

	/* Sidebar. */

	const amount = byId( 'ehf-coffee-amount' );
	const coffee = document.querySelector( '.ehf-coffee__button' );
	const updateCoffee = () => {
		coffee.href = coffee.dataset.link + amount.value;
	};
	amount.addEventListener( 'change', updateCoffee );
	updateCoffee();

	// The sidebar is sticky. When it is taller than the window, let it scroll
	// until its end is in view, and keep it there.
	const sidebar = document.querySelector( '.ehf-sidebar' );
	const placeSidebar = () => {
		const top = Math.min( 138, window.innerHeight - sidebar.offsetHeight );
		sidebar.style.setProperty( '--ehf-sidebar-top', `${ top }px` );
	};
	new ResizeObserver( placeSidebar ).observe( sidebar );
	window.addEventListener( 'resize', placeSidebar );

	/* Start. */

	document.querySelector( '.ehf-admin' ).classList.add( 'has-js' );
	updateRows();
	updatePreviews();
	openTab( tabInAddress() );
} )();
