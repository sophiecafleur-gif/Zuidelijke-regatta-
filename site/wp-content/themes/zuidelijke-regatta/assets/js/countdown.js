/**
 * Countdown 'Aftellen naar de start'. Rekent in de tijdzone Europe/Amsterdam,
 * ongeacht waar de bezoeker is. Dezelfde logica staat in inc/blocks.php (zr_countdown_state).
 */
( function () {
	'use strict';

	var TZ = 'Europe/Amsterdam';
	var fmt;
	try {
		fmt = new Intl.DateTimeFormat( 'en-CA', { timeZone: TZ, year: 'numeric', month: '2-digit', day: '2-digit' } );
	} catch ( e ) {
		fmt = null;
	}

	function amsDate( ms ) {
		if ( ! fmt ) {
			return new Date( ms + 3600000 * 2 ).toISOString().slice( 0, 10 );
		}
		var parts = {};
		fmt.formatToParts( new Date( ms ) ).forEach( function ( p ) {
			parts[ p.type ] = p.value;
		} );
		return parts.year + '-' + parts.month + '-' + parts.day;
	}

	function dayDiff( a, b ) {
		return Math.round( ( Date.parse( b + 'T00:00:00Z' ) - Date.parse( a + 'T00:00:00Z' ) ) / 86400000 );
	}

	function split( ms ) {
		var s = Math.floor( Math.max( 0, ms ) / 1000 );
		return { d: Math.floor( s / 86400 ), h: Math.floor( ( s % 86400 ) / 3600 ), m: Math.floor( ( s % 3600 ) / 60 ), s: s % 60 };
	}

	function pad( n ) {
		return ( n < 10 ? '0' : '' ) + n;
	}

	function esc( s ) {
		return String( s ).replace( /[&<>"']/g, function ( ch ) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[ ch ];
		} );
	}

	function state( d, now ) {
		var today = amsDate( now );
		var st = { link: d.program || d.results };
		if ( today < d.start ) {
			st.phase = 'before';
			if ( d.hasTime ) {
				st.clock = split( d.startMs - now );
			} else {
				st.days = Math.max( 1, dayDiff( today, d.start ) );
			}
		} else if ( today === d.start && ( ! d.hasTime || now < d.startMs ) ) {
			st.phase = 'today';
			if ( d.hasTime ) {
				st.clock = split( d.startMs - now );
			}
		} else if ( today <= d.end ) {
			st.phase = 'live';
			st.day = dayDiff( d.start, today ) + 1;
		} else {
			st.phase = 'after';
			st.link = d.results || d.program;
		}
		return st;
	}

	function unit( num, lbl ) {
		return '<span class="zr-countdown__unit"><span class="zr-countdown__num">' + num + '</span><span class="zr-countdown__lbl">' + lbl + '</span></span>';
	}

	function render( d, st, meta, location ) {
		var h = '';
		if ( st.phase === 'before' || st.phase === 'today' ) {
			h += '<h2 class="zr-countdown__title">' + esc( d.title ) + '</h2>';
			if ( st.phase === 'today' ) {
				h += '<p class="zr-countdown__status">Vandaag start de Zuidelijke Regatta</p>';
			}
			if ( st.days !== undefined ) {
				h += '<p class="zr-countdown__board" role="timer">' + unit( st.days, st.days === 1 ? 'dag' : 'dagen' ) + '</p>';
			} else if ( st.clock ) {
				h += '<p class="zr-countdown__board" role="timer">';
				if ( st.phase === 'before' ) {
					h += unit( st.clock.d, st.clock.d === 1 ? 'dag' : 'dagen' );
				}
				h += unit( pad( st.clock.h ), 'uur' ) + unit( pad( st.clock.m ), 'min' ) + unit( pad( st.clock.s ), 'sec' ) + '</p>';
			}
			if ( meta ) {
				h += meta;
			}
		} else if ( st.phase === 'live' ) {
			h += '<h2 class="zr-countdown__title">Wedstrijddag ' + st.day + '</h2>';
			h += '<p class="zr-countdown__status is-live"><span class="zr-live-dot" aria-hidden="true"></span>De races zijn bezig op de ' + esc( location ) + '</p>';
		} else {
			h += '<h2 class="zr-countdown__title">Tot volgend jaar</h2>';
			h += '<p class="zr-countdown__status">De Zuidelijke Regatta ' + esc( d.year ) + ' is verreden. Bedankt aan alle roeiers, vrijwilligers en de jury.</p>';
		}
		if ( st.link ) {
			h += '<p class="zr-countdown__link"><a class="zr-arrowlink" href="' + esc( st.link ) + '">' + ( st.phase === 'after' ? 'Uitslagen' : 'Programma &amp; uitslagen' ) + '</a></p>';
		}
		return h;
	}

	function init( root ) {
		var body = root.querySelector( '.zr-countdown__body' );
		if ( ! body ) {
			return;
		}
		var d = {
			start: root.dataset.start,
			end: root.dataset.end,
			startMs: parseInt( root.dataset.startMs, 10 ),
			hasTime: root.dataset.hasTime === '1',
			year: root.dataset.year,
			program: root.dataset.program,
			results: root.dataset.results,
			title: root.dataset.title,
		};
		// Bewaar de serverteksten die niet uit data-attributen komen.
		var metaEl = body.querySelector( '.zr-countdown__meta' );
		var meta = metaEl ? metaEl.outerHTML : '';
		var location = root.dataset.location || 'Watersportbaan Tilburg';
		var offset = root.dataset.nowMs ? parseInt( root.dataset.nowMs, 10 ) - Date.now() : 0;
		var last = '';

		function tick() {
			var st = state( d, Date.now() + offset );
			var html = render( d, st, meta, location );
			if ( html !== last ) {
				body.innerHTML = html;
				body.dataset.phase = st.phase;
				last = html;
			}
		}
		tick();
		var ms = d.hasTime ? 1000 : 30000;
		setInterval( tick, ms );
	}

	function boot() {
		document.querySelectorAll( '[data-zr-countdown]' ).forEach( init );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
