/**
 * Past instellingen.js toe op de pagina, voordat de countdown, video's en het spel starten.
 * (Statische versie van de site; in WordPress doen de blokken dit op de server.)
 */
( function () {
	'use strict';
	var D = {
		eersteDag: '2027-05-01', laatsteDag: '2027-05-02', starttijd: '', locatie: 'Watersportbaan Tilburg',
		adres: '', routeLink: '', timeTeamLink: '', uitslagenLink: '', toonCountdown: true, toonSpel: true,
		mededeling: '', mededelingLink: '',
	};
	var I = window.ZR_INSTELLINGEN || {};
	var s = {};
	Object.keys( D ).forEach( function ( k ) {
		s[ k ] = I[ k ] === undefined || I[ k ] === null ? D[ k ] : I[ k ];
	} );
	var dateRe = /^\d{4}-\d{2}-\d{2}$/;
	if ( ! dateRe.test( s.eersteDag ) ) { s.eersteDag = D.eersteDag; }
	if ( ! dateRe.test( s.laatsteDag ) || s.laatsteDag < s.eersteDag ) { s.laatsteDag = s.eersteDag; }
	var hasTime = /^([01]\d|2[0-3]):[0-5]\d$/.test( String( s.starttijd ).trim() );
	var url = function ( u ) { u = String( u || '' ).trim(); return /^https?:\/\//i.test( u ) ? u : ''; };
	var tt = url( s.timeTeamLink );
	var res = url( s.uitslagenLink );
	var route = url( s.routeLink ) || ( s.adres ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent( s.adres ) : '' );

	// Amsterdamse kloktijd → tijdstempel (houdt rekening met zomertijd).
	function amsterdamMs( date, time ) {
		var p = date.split( '-' ).map( Number );
		var t = ( time || '00:00' ).split( ':' ).map( Number );
		var guess = Date.UTC( p[ 0 ], p[ 1 ] - 1, p[ 2 ], t[ 0 ], t[ 1 ] );
		for ( var i = 0; i < 2; i++ ) {
			var parts = {};
			new Intl.DateTimeFormat( 'en-GB', { timeZone: 'Europe/Amsterdam', year: 'numeric', month: '2-digit', day: '2-digit', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' } )
				.formatToParts( new Date( guess ) ).forEach( function ( x ) { parts[ x.type ] = x.value; } );
			var shown = Date.UTC( +parts.year, +parts.month - 1, +parts.day, +parts.hour, +parts.minute );
			guess += Date.UTC( p[ 0 ], p[ 1 ] - 1, p[ 2 ], t[ 0 ], t[ 1 ] ) - shown;
		}
		return guess;
	}
	var M = [ '', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' ];
	function dates() {
		var a = s.eersteDag.split( '-' ).map( Number ), b = s.laatsteDag.split( '-' ).map( Number );
		if ( s.eersteDag === s.laatsteDag ) { return a[ 2 ] + ' ' + M[ a[ 1 ] ] + ' ' + a[ 0 ]; }
		if ( a[ 1 ] === b[ 1 ] && a[ 0 ] === b[ 0 ] ) { return a[ 2 ] + ( b[ 2 ] - a[ 2 ] === 1 ? ' & ' : ' – ' ) + b[ 2 ] + ' ' + M[ a[ 1 ] ] + ' ' + a[ 0 ]; }
		if ( a[ 0 ] === b[ 0 ] ) { return a[ 2 ] + ' ' + M[ a[ 1 ] ] + ' – ' + b[ 2 ] + ' ' + M[ b[ 1 ] ] + ' ' + a[ 0 ]; }
		return a[ 2 ] + ' ' + M[ a[ 1 ] ] + ' ' + a[ 0 ] + ' – ' + b[ 2 ] + ' ' + M[ b[ 1 ] ] + ' ' + b[ 0 ];
	}
	function firstDay() { var a = s.eersteDag.split( '-' ).map( Number ); return a[ 2 ] + ' ' + M[ a[ 1 ] ]; }

	// Wedstrijdgegevens.
	document.querySelectorAll( '[data-zr-info]' ).forEach( function ( el ) {
		var t;
		switch ( el.dataset.zrInfo ) {
			case 'dates': t = dates(); break;
			case 'location': t = s.locatie; break;
			case 'address': t = s.adres; break;
			case 'starttime': t = hasTime ? 'Eerste race ' + firstDay() + ' om ' + s.starttijd : 'De starttijd van de eerste race volgt'; break;
			default: t = dates() + ( s.locatie ? ' · ' + s.locatie : '' );
		}
		el.textContent = ( el.dataset.zrPrefix ? el.dataset.zrPrefix + ' ' : '' ) + t;
		el.hidden = ! t;
	} );

	// Links naar Time-Team, uitslagen en route.
	document.querySelectorAll( '[data-zr-link]' ).forEach( function ( el ) {
		var target = el.dataset.zrLink;
		var u = target === 'results' ? ( res || tt ) : target === 'route' ? route : tt;
		el.textContent = '';
		el.classList.remove( 'zr-status' );
		if ( u ) {
			var a = document.createElement( 'a' );
			a.href = u;
			a.className = el.dataset.zrStyle === 'link' ? 'zr-arrowlink' : 'wp-element-button zr-button';
			a.textContent = el.dataset.zrLabel;
			if ( a.host !== location.host ) { a.rel = 'noopener'; }
			el.appendChild( a );
			el.hidden = false;
		} else if ( el.dataset.zrPending ) {
			el.classList.add( 'zr-status' );
			el.textContent = el.dataset.zrPending;
			el.hidden = false;
		} else {
			el.hidden = true;
		}
	} );

	// Countdown.
	document.querySelectorAll( '[data-zr-countdown]' ).forEach( function ( el ) {
		el.dataset.start = s.eersteDag;
		el.dataset.end = s.laatsteDag;
		el.dataset.startMs = String( amsterdamMs( s.eersteDag, hasTime ? s.starttijd : '00:00' ) );
		el.dataset.hasTime = hasTime ? '1' : '0';
		el.dataset.year = s.eersteDag.slice( 0, 4 );
		el.dataset.program = tt;
		el.dataset.results = res;
		el.dataset.location = s.locatie;
		var body = el.querySelector( '.zr-countdown__body' );
		var meta = body && body.querySelector( '.zr-countdown__meta' );
		if ( meta ) { meta.remove(); }
		if ( body && hasTime ) {
			var m = document.createElement( 'p' );
			m.className = 'zr-countdown__meta';
			m.textContent = 'Eerste race ' + firstDay() + ' om ' + s.starttijd;
			body.appendChild( m );
		}
		if ( ! s.toonCountdown ) {
			// Alleen de link naar programma en uitslagen laten staan.
			el.removeAttribute( 'data-zr-countdown' );
			el.className = 'wp-block-zr-countdown zr-countdown is-link-only';
			el.innerHTML = '';
			if ( tt || res ) {
				var p = document.createElement( 'p' ), a = document.createElement( 'a' );
				p.className = 'zr-countdown__link';
				a.className = 'zr-arrowlink';
				a.href = tt || res;
				a.textContent = 'Programma & uitslagen';
				p.appendChild( a );
				el.appendChild( p );
			} else {
				el.hidden = true;
			}
		}
	} );

	// Roeispel.
	if ( ! s.toonSpel ) {
		document.querySelectorAll( '[data-zr-game]' ).forEach( function ( el ) { el.remove(); } );
	}

	// Mededeling.
	if ( String( s.mededeling ).trim() ) {
		var header = document.querySelector( '.zr-header' );
		if ( header ) {
			var box = document.createElement( 'div' ), p2 = document.createElement( 'p' ), b = document.createElement( 'strong' );
			box.className = 'zr-announcement';
			box.setAttribute( 'role', 'status' );
			b.textContent = 'Mededeling';
			p2.appendChild( b );
			p2.appendChild( document.createTextNode( ' ' + s.mededeling + ' ' ) );
			var ml = url( s.mededelingLink );
			if ( ml ) { var l = document.createElement( 'a' ); l.href = ml; l.textContent = 'Lees meer'; p2.appendChild( l ); }
			box.appendChild( p2 );
			header.insertBefore( box, header.firstChild );
		}
	}
} )();
