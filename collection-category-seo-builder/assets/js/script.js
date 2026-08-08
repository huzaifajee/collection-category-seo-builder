/**
 * Collection & Category SEO Builder - front-end controller.
 * Vanilla JavaScript only - no jQuery, no external requests except the
 * site's own admin-ajax.php endpoint (WordPress core, same origin).
 */
( function () {
	'use strict';

	if ( typeof window.ccseobData === 'undefined' ) {
		return;
	}

	var config = window.ccseobData;
	var app = document.getElementById( 'ccseob-app' );
	if ( ! app ) {
		return;
	}

	/* ------------------------------------------------------------------
	 * State
	 * ---------------------------------------------------------------- */

	var state = {
		lastOutput: null,
		debounceTimer: null,
		requestSeq: 0,
	};

	var fieldEls = app.querySelectorAll( '[data-ccseob-field]' );

	/* ------------------------------------------------------------------
	 * Dark mode
	 * ---------------------------------------------------------------- */

	function initTheme() {
		var stored = null;
		try {
			stored = window.localStorage.getItem( 'ccseob_theme' );
		} catch ( e ) {
			stored = null;
		}
		var theme = 'dark' === stored ? 'dark' : 'light';
		applyTheme( theme );
	}

	function applyTheme( theme ) {
		if ( 'dark' === theme ) {
			app.setAttribute( 'data-theme', 'dark' );
		} else {
			app.removeAttribute( 'data-theme' );
		}
		var label = app.querySelector( '[data-ccseob-mode-label]' );
		if ( label ) {
			label.textContent = 'dark' === theme ? config.i18n.lightMode : config.i18n.darkMode;
		}
		try {
			window.localStorage.setItem( 'ccseob_theme', theme );
		} catch ( e ) {
			/* localStorage unavailable - theme just won't persist */
		}
	}

	var modeToggle = app.querySelector( '[data-ccseob-mode-toggle]' );
	if ( modeToggle ) {
		modeToggle.addEventListener( 'click', function () {
			var isDark = 'dark' === app.getAttribute( 'data-theme' );
			applyTheme( isDark ? 'light' : 'dark' );
		} );
	}

	initTheme();

	/* ------------------------------------------------------------------
	 * Tabs
	 * ---------------------------------------------------------------- */

	var tabButtons = app.querySelectorAll( '[data-ccseob-tab]' );
	var tabPanels = app.querySelectorAll( '[data-ccseob-tabpanel]' );

	tabButtons.forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			var target = btn.getAttribute( 'data-ccseob-tab' );

			tabButtons.forEach( function ( b ) {
				b.classList.remove( 'is-active' );
				b.setAttribute( 'aria-selected', 'false' );
			} );
			btn.classList.add( 'is-active' );
			btn.setAttribute( 'aria-selected', 'true' );

			tabPanels.forEach( function ( panel ) {
				var match = panel.getAttribute( 'data-ccseob-tabpanel' ) === target;
				panel.classList.toggle( 'is-active', match );
			} );
		} );
	} );

	/* ------------------------------------------------------------------
	 * Accordion
	 * ---------------------------------------------------------------- */

	var accordionTriggers = app.querySelectorAll( '.ccseob-accordion__trigger' );
	accordionTriggers.forEach( function ( trigger ) {
		trigger.addEventListener( 'click', function () {
			var item = trigger.closest( '.ccseob-accordion__item' );
			var isOpen = item.classList.contains( 'is-open' );
			item.classList.toggle( 'is-open', ! isOpen );
			trigger.setAttribute( 'aria-expanded', isOpen ? 'false' : 'true' );
		} );
	} );

	/* ------------------------------------------------------------------
	 * Input collection + debounced generation
	 * ---------------------------------------------------------------- */

	function collectFields() {
		var data = {};
		fieldEls.forEach( function ( el ) {
			data[ el.getAttribute( 'data-ccseob-field' ) ] = el.value;
		} );
		return data;
	}

	function scheduleGenerate() {
		window.clearTimeout( state.debounceTimer );
		state.debounceTimer = window.setTimeout( generate, 220 );
	}

	fieldEls.forEach( function ( el ) {
		var evt = 'SELECT' === el.tagName ? 'change' : 'input';
		el.addEventListener( evt, scheduleGenerate );
	} );

	function generate() {
		var fields = collectFields();

		if ( ! fields.category_name || '' === fields.category_name.trim() ) {
			renderEmptyState();
			return;
		}

		var seq = ++state.requestSeq;

		var body = new window.URLSearchParams();
		body.append( 'action', config.action );
		body.append( 'nonce', config.nonce );
		Object.keys( fields ).forEach( function ( key ) {
			body.append( 'fields[' + key + ']', fields[ key ] );
		} );

		window
			.fetch( config.ajaxUrl, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
				body: body.toString(),
			} )
			.then( function ( res ) {
				return res.json();
			} )
			.then( function ( json ) {
				if ( seq !== state.requestSeq ) {
					return; // A newer request has already superseded this one.
				}
				if ( json && json.success ) {
					state.lastOutput = json.data;
					renderOutput( json.data, fields );
				}
			} )
			.catch( function () {
				/* Network hiccup - silently keep the previous output visible. */
			} );
	}

	/* ------------------------------------------------------------------
	 * Rendering
	 * ---------------------------------------------------------------- */

	function renderEmptyState() {
		state.lastOutput = null;
		app.querySelectorAll( '.ccseob-result' ).forEach( function ( box ) {
			renderResultBox( box, null );
		} );
		renderScore( null );
		renderPreview( null );
	}

	function renderOutput( output, fields ) {
		app.querySelectorAll( '.ccseob-result' ).forEach( function ( box ) {
			var key = box.getAttribute( 'data-field' );
			renderResultBox( box, output[ key ] );
		} );
		renderScore( output.seo_score );
		renderPreview( output, fields );
	}

	function renderResultBox( box, value ) {
		var label = box.getAttribute( 'data-label' );
		var isList = box.hasAttribute( 'data-list' );
		var isFaq = box.hasAttribute( 'data-faq' );

		box.innerHTML = '';

		var labelRow = document.createElement( 'div' );
		labelRow.className = 'ccseob-result__label';

		var labelText = document.createElement( 'span' );
		labelText.textContent = label;
		labelRow.appendChild( labelText );

		var hasValue = isFaq
			? Array.isArray( value ) && value.length > 0
			: isList
			? Array.isArray( value ) && value.length > 0
			: !! value;

		if ( hasValue ) {
			var copyBtn = document.createElement( 'button' );
			copyBtn.type = 'button';
			copyBtn.className = 'ccseob-copy-btn';
			copyBtn.textContent = config.i18n.copy;
			copyBtn.addEventListener( 'click', function () {
				copyToClipboard( plainTextFor( value, isFaq, isList ), copyBtn );
			} );
			labelRow.appendChild( copyBtn );
		}

		box.appendChild( labelRow );

		var valueEl = document.createElement( 'div' );
		valueEl.className = 'ccseob-result__value';

		if ( ! hasValue ) {
			valueEl.classList.add( 'ccseob-result__value--empty' );
			valueEl.textContent = config.i18n.emptyState;
		} else if ( isFaq ) {
			value.forEach( function ( item ) {
				var faqItem = document.createElement( 'div' );
				faqItem.className = 'ccseob-faq-item';

				var q = document.createElement( 'div' );
				q.className = 'ccseob-faq-item__q';
				q.textContent = item.q;

				var a = document.createElement( 'div' );
				a.className = 'ccseob-faq-item__a';
				a.textContent = item.a;

				faqItem.appendChild( q );
				faqItem.appendChild( a );
				valueEl.appendChild( faqItem );
			} );
		} else if ( isList ) {
			var ul = document.createElement( 'ul' );
			value.forEach( function ( item ) {
				var li = document.createElement( 'li' );
				li.textContent = item;
				ul.appendChild( li );
			} );
			valueEl.appendChild( ul );
		} else {
			valueEl.textContent = value;
		}

		box.appendChild( valueEl );
	}

	function plainTextFor( value, isFaq, isList ) {
		if ( isFaq ) {
			return value.map( function ( item ) {
				return item.q + '\n' + item.a;
			} ).join( '\n\n' );
		}
		if ( isList ) {
			return value.join( '\n' );
		}
		return String( value );
	}

	function copyToClipboard( text, triggerEl ) {
		var done = function () {
			if ( ! triggerEl ) {
				return;
			}
			var original = triggerEl.textContent;
			triggerEl.textContent = config.i18n.copied;
			triggerEl.classList.add( 'is-copied' );
			window.setTimeout( function () {
				triggerEl.textContent = original;
				triggerEl.classList.remove( 'is-copied' );
			}, 1600 );
		};

		if ( navigator.clipboard && navigator.clipboard.writeText ) {
			navigator.clipboard.writeText( text ).then( done ).catch( function () {
				legacyCopy( text );
				done();
			} );
		} else {
			legacyCopy( text );
			done();
		}
	}

	function legacyCopy( text ) {
		var ta = document.createElement( 'textarea' );
		ta.value = text;
		ta.style.position = 'fixed';
		ta.style.opacity = '0';
		document.body.appendChild( ta );
		ta.select();
		try {
			document.execCommand( 'copy' );
		} catch ( e ) {
			/* Clipboard unavailable in this browser context. */
		}
		document.body.removeChild( ta );
	}

	/* ------------------------------------------------------------------
	 * SEO Score
	 * ---------------------------------------------------------------- */

	function renderScore( score ) {
		var ring = app.querySelector( '[data-ccseob-score-ring]' );
		var valueEl = app.querySelector( '[data-ccseob-score-value]' );
		var checksEl = app.querySelector( '[data-ccseob-score-checks]' );
		var recsEl = app.querySelector( '[data-ccseob-score-recs]' );

		if ( ! score ) {
			ring.style.setProperty( '--score', 0 );
			valueEl.textContent = '0';
			checksEl.innerHTML = '';
			recsEl.innerHTML = '';
			return;
		}

		ring.style.setProperty( '--score', score.overall );
		valueEl.textContent = String( score.overall );

		checksEl.innerHTML = '';
		Object.keys( score.checks || {} ).forEach( function ( key ) {
			var check = score.checks[ key ];
			var li = document.createElement( 'li' );
			li.className = check.pass ? 'is-pass' : 'is-fail';
			li.textContent = check.label;
			li.title = check.detail || '';
			checksEl.appendChild( li );
		} );

		recsEl.innerHTML = '';
		var recs = score.recommendations || [];
		if ( 0 === recs.length ) {
			var li = document.createElement( 'li' );
			li.textContent = config.i18n.noRecommendations;
			recsEl.appendChild( li );
		} else {
			recs.forEach( function ( rec ) {
				var item = document.createElement( 'li' );
				item.textContent = rec;
				recsEl.appendChild( item );
			} );
		}
	}

	/* ------------------------------------------------------------------
	 * Live Google preview
	 * ---------------------------------------------------------------- */

	function renderPreview( output, fields ) {
		var urlEl = app.querySelector( '[data-ccseob-preview-url]' );
		var titleEl = app.querySelector( '[data-ccseob-preview-title]' );
		var descEl = app.querySelector( '[data-ccseob-preview-desc]' );
		var urlElM = app.querySelector( '[data-ccseob-preview-url-m]' );
		var titleElM = app.querySelector( '[data-ccseob-preview-title-m]' );
		var descElM = app.querySelector( '[data-ccseob-preview-desc-m]' );

		if ( ! output || ! output.seo_title ) {
			[ urlEl, urlElM ].forEach( function ( el ) { el.textContent = window.location.hostname; } );
			[ titleEl, titleElM ].forEach( function ( el ) { el.textContent = config.i18n.emptyState; } );
			[ descEl, descElM ].forEach( function ( el ) { el.textContent = ''; } );
			return;
		}

		var slugPath = window.location.hostname + ( output.slug ? '/collections/' + output.slug : '' );

		[ urlEl, urlElM ].forEach( function ( el ) { el.textContent = slugPath; } );
		[ titleEl, titleElM ].forEach( function ( el ) { el.textContent = truncate( output.seo_title, 60 ); } );
		[ descEl, descElM ].forEach( function ( el ) { el.textContent = truncate( output.meta_description, 160 ); } );
	}

	function truncate( str, max ) {
		if ( ! str || str.length <= max ) {
			return str || '';
		}
		return str.slice( 0, max - 1 ).trim() + '\u2026';
	}

	/* ------------------------------------------------------------------
	 * Export
	 * ---------------------------------------------------------------- */

	function flattenOutput( output ) {
		var rows = [];
		Object.keys( config.fieldLabels ).forEach( function ( key ) {
			if ( ! ( key in output ) ) {
				return;
			}
			var label = config.fieldLabels[ key ];
			var raw = output[ key ];
			var value;

			if ( 'faqs' === key ) {
				value = ( raw || [] ).map( function ( item ) {
					return item.q + ' - ' + item.a;
				} ).join( ' | ' );
			} else if ( Array.isArray( raw ) ) {
				value = raw.join( ' | ' );
			} else {
				value = raw || '';
			}

			rows.push( { key: key, label: label, value: value } );
		} );
		return rows;
	}

	function downloadBlob( content, filename, mime ) {
		var blob = new window.Blob( [ content ], { type: mime } );
		var url = window.URL.createObjectURL( blob );
		var a = document.createElement( 'a' );
		a.href = url;
		a.download = filename;
		document.body.appendChild( a );
		a.click();
		document.body.removeChild( a );
		window.setTimeout( function () {
			window.URL.revokeObjectURL( url );
		}, 1000 );
	}

	function csvEscape( value ) {
		var str = String( value === undefined || null === value ? '' : value );
		if ( /[",\n]/.test( str ) ) {
			str = '"' + str.replace( /"/g, '""' ) + '"';
		}
		return str;
	}

	function baseFilename() {
		var category = state.lastOutput && state.lastOutput.slug ? state.lastOutput.slug : 'collection-seo';
		return 'ccseob-' + category;
	}

	var exportButtons = app.querySelectorAll( '[data-ccseob-export]' );
	exportButtons.forEach( function ( btn ) {
		btn.addEventListener( 'click', function () {
			if ( ! state.lastOutput ) {
				return;
			}
			var type = btn.getAttribute( 'data-ccseob-export' );
			var rows = flattenOutput( state.lastOutput );

			if ( 'copy-all' === type ) {
				var text = rows.map( function ( r ) { return r.label + ':\n' + r.value; } ).join( '\n\n' );
				copyToClipboard( text, btn );
				var original = btn.textContent;
				btn.textContent = config.i18n.copiedAll;
				window.setTimeout( function () { btn.textContent = original; }, 1600 );
			} else if ( 'txt' === type ) {
				var txt = rows.map( function ( r ) { return r.label + ':\n' + r.value; } ).join( '\n\n' );
				downloadBlob( txt, baseFilename() + '.txt', 'text/plain' );
			} else if ( 'csv' === type ) {
				var csv = 'Field,Value\n' + rows.map( function ( r ) {
					return csvEscape( r.label ) + ',' + csvEscape( r.value );
				} ).join( '\n' );
				downloadBlob( csv, baseFilename() + '.csv', 'text/csv' );
			} else if ( 'json' === type ) {
				downloadBlob( JSON.stringify( state.lastOutput, null, 2 ), baseFilename() + '.json', 'application/json' );
			} else if ( 'print' === type ) {
				window.print();
			}
		} );
	} );

	/* ------------------------------------------------------------------
	 * Init
	 * ---------------------------------------------------------------- */

	renderEmptyState();
} )();
