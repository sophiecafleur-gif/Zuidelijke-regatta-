/**
 * Scrolleffecten en de kaart van de baan.
 * - .zr-reveal: woorden kleuren in terwijl je scrolt.
 * - .zr-lane: een gouden lijn (de baan) loopt langs de schuine foto's en tekent zich mee met het scrollen.
 * - .zr-tilt: foto's bewegen licht mee (parallax).
 * - [data-zr-map]: punten op de kaart tonen hun uitleg.
 * Bij 'minder beweging' staat alles meteen in de eindstand.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var SVG = 'http://www.w3.org/2000/svg';
	var clamp = function ( v, a, b ) { return Math.max( a, Math.min( b, v ) ); };

	/* ------------------------------------------------------------ Woorden die oplichten */
	function initReveal( el ) {
		var words = [];
		var walk = function ( node ) {
			Array.prototype.slice.call( node.childNodes ).forEach( function ( n ) {
				if ( n.nodeType === 3 ) {
					var parts = n.textContent.split( /(\s+)/ );
					var frag = document.createDocumentFragment();
					parts.forEach( function ( p ) {
						if ( /^\s+$/.test( p ) || p === '' ) {
							frag.appendChild( document.createTextNode( p ) );
						} else {
							var s = document.createElement( 'span' );
							s.className = 'zr-w';
							s.textContent = p;
							frag.appendChild( s );
							words.push( s );
						}
					} );
					n.parentNode.replaceChild( frag, n );
				} else if ( n.nodeType === 1 && n.tagName !== 'A' ) {
					walk( n );
				} else if ( n.nodeType === 1 ) {
					n.classList.add( 'zr-w' );
					words.push( n );
				}
			} );
		};
		walk( el );
		el.classList.add( 'is-split' );
		if ( reduce ) {
			words.forEach( function ( w ) { w.classList.add( 'is-on' ); } );
			return null;
		}
		return function () {
			var r = el.getBoundingClientRect();
			var vh = window.innerHeight;
			var p = clamp( ( vh * 0.85 - r.top ) / ( r.height + vh * 0.35 ), 0, 1 );
			var lit = Math.round( p * words.length );
			for ( var i = 0; i < words.length; i++ ) {
				words[ i ].classList.toggle( 'is-on', i < lit );
			}
		};
	}

	/* ------------------------------------------------------------ De baan langs de foto's */
	function initLane( lane ) {
		var svg = document.createElementNS( SVG, 'svg' );
		svg.setAttribute( 'class', 'zr-lane__line' );
		svg.setAttribute( 'aria-hidden', 'true' );
		lane.insertBefore( svg, lane.firstChild );
		var paths = [];
		var length = 0;

		function build() {
			var box = lane.getBoundingClientRect();
			var W = box.width;
			var H = lane.scrollHeight;
			svg.setAttribute( 'viewBox', '0 0 ' + W + ' ' + H );
			svg.setAttribute( 'width', W );
			svg.setAttribute( 'height', H );
			svg.innerHTML = '';
			var pts = [];
			lane.querySelectorAll( '.zr-tilt' ).forEach( function ( ph ) {
				var r = ph.getBoundingClientRect();
				pts.push( [ r.left - box.left + r.width * 0.5, r.top - box.top + r.height * 0.5 ] );
			} );
			if ( ! pts.length ) {
				return;
			}
			if ( W < 782 ) {
				// Smal scherm: de lijn loopt langs de rechterrand, met een stip ter hoogte van elke foto.
				pts = pts.map( function ( pt ) { return [ W - 10, pt[ 1 ] ]; } );
			}
			pts.unshift( [ W < 782 ? W - 10 : ( pts[ 0 ][ 0 ] < W / 2 ? W * 0.78 : W * 0.22 ), 0 ] );
			pts.push( [ W < 782 ? W - 10 : ( pts[ pts.length - 1 ][ 0 ] < W / 2 ? W * 0.8 : W * 0.2 ), H ] );
			var d = 'M' + pts[ 0 ][ 0 ] + ' ' + pts[ 0 ][ 1 ];
			for ( var i = 1; i < pts.length; i++ ) {
				var a = pts[ i - 1 ], b = pts[ i ], my = ( a[ 1 ] + b[ 1 ] ) / 2;
				d += ' C' + a[ 0 ] + ' ' + my + ' ' + b[ 0 ] + ' ' + my + ' ' + b[ 0 ] + ' ' + b[ 1 ];
			}
			// Op gouden vlakken een groene lijn, elders goud.
			var defs = document.createElementNS( SVG, 'defs' );
			var clipGold = document.createElementNS( SVG, 'clipPath' );
			var clipRest = document.createElementNS( SVG, 'clipPath' );
			var uid = 'zrl' + Math.round( Math.random() * 1e6 );
			clipGold.setAttribute( 'id', uid + 'g' );
			clipRest.setAttribute( 'id', uid + 'r' );
			lane.querySelectorAll( '.zr-lane__panel' ).forEach( function ( pnl ) {
				var r = pnl.getBoundingClientRect();
				var rect = document.createElementNS( SVG, 'rect' );
				rect.setAttribute( 'x', 0 );
				rect.setAttribute( 'y', r.top - box.top );
				rect.setAttribute( 'width', W );
				rect.setAttribute( 'height', r.height );
				( pnl.classList.contains( 'is-gold' ) ? clipGold : clipRest ).appendChild( rect );
			} );
			defs.appendChild( clipGold );
			defs.appendChild( clipRest );
			svg.appendChild( defs );
			paths = [];
			[ [ uid + 'r', 'var(--zr-gold)' ], [ uid + 'g', 'var(--zr-green)' ] ].forEach( function ( c ) {
				var p = document.createElementNS( SVG, 'path' );
				p.setAttribute( 'd', d );
				p.setAttribute( 'fill', 'none' );
				p.setAttribute( 'stroke', c[ 1 ] );
				p.setAttribute( 'stroke-width', '3' );
				p.setAttribute( 'clip-path', 'url(#' + c[ 0 ] + ')' );
				svg.appendChild( p );
				paths.push( p );
			} );
			length = paths[ 0 ].getTotalLength();
			paths.forEach( function ( p ) {
				p.style.strokeDasharray = length + ' ' + length;
			} );
			// Stippen bij de foto's.
			pts.slice( 1, -1 ).forEach( function ( pt ) {
				var c = document.createElementNS( SVG, 'circle' );
				c.setAttribute( 'cx', pt[ 0 ] );
				c.setAttribute( 'cy', pt[ 1 ] );
				c.setAttribute( 'r', 9 );
				c.setAttribute( 'class', 'zr-lane__dot' );
				svg.appendChild( c );
			} );
			update();
		}
		function update() {
			if ( ! paths.length ) {
				return;
			}
			var r = lane.getBoundingClientRect();
			var p = reduce ? 1 : clamp( ( window.innerHeight * 0.7 - r.top ) / r.height, 0, 1 );
			paths.forEach( function ( path ) {
				path.style.strokeDashoffset = String( length * ( 1 - p ) );
			} );
		}
		if ( 'ResizeObserver' in window ) {
			new ResizeObserver( function () { build(); } ).observe( lane );
		}
		window.addEventListener( 'load', build );
		build();
		return update;
	}

	/* ------------------------------------------------------------ Licht meebewegende foto's */
	function initTilt( el ) {
		if ( reduce ) {
			return null;
		}
		return function () {
			var r = el.getBoundingClientRect();
			var off = ( r.top + r.height / 2 - window.innerHeight / 2 ) * -0.06;
			el.style.setProperty( '--zr-py', clamp( off, -40, 40 ).toFixed( 1 ) + 'px' );
		};
	}

	/* ------------------------------------------------------------ Kaart van de baan */
	function initMap( map ) {
		var pins = map.querySelectorAll( '.zr-map__pin' );
		var items = map.querySelectorAll( '.zr-map__item' );
		var title = map.querySelector( '[data-map-title]' );
		var text = map.querySelector( '[data-map-text]' );
		var num = map.querySelector( '[data-map-num]' );
		function show( i ) {
			pins.forEach( function ( p, k ) {
				p.classList.toggle( 'is-active', k === i );
				p.setAttribute( 'aria-pressed', k === i ? 'true' : 'false' );
			} );
			items.forEach( function ( it, k ) { it.classList.toggle( 'is-active', k === i ); } );
			title.textContent = pins[ i ].dataset.title;
			text.textContent = pins[ i ].dataset.text;
			num.textContent = String( i + 1 );
		}
		pins.forEach( function ( p, i ) { p.addEventListener( 'click', function () { show( i ); } ); } );
		items.forEach( function ( it, i ) { it.addEventListener( 'click', function () { show( i ); } ); } );
	}

	function boot() {
		var updaters = [];
		document.querySelectorAll( '.zr-reveal' ).forEach( function ( el ) { updaters.push( initReveal( el ) ); } );
		document.querySelectorAll( '.zr-lane' ).forEach( function ( el ) { updaters.push( initLane( el ) ); } );
		document.querySelectorAll( '.zr-tilt' ).forEach( function ( el ) { updaters.push( initTilt( el ) ); } );
		document.querySelectorAll( '[data-zr-map]' ).forEach( initMap );
		updaters = updaters.filter( Boolean );
		var ticking = false;
		function onScroll() {
			if ( ticking ) {
				return;
			}
			ticking = true;
			requestAnimationFrame( function () {
				updaters.forEach( function ( u ) { u(); } );
				ticking = false;
			} );
		}
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );
		onScroll();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
