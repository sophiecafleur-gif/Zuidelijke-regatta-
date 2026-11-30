/**
 * Openingsvideo en korte clips: laden, afspelen, pauzeren.
 * - Gedempt en inline; autoplay alleen waar de browser het toestaat.
 * - Bij 'minder beweging' of geblokkeerde autoplay blijft het stilstaande beeld staan.
 * - Clips laden pas als ze in de buurt van het scherm komen.
 */
( function () {
	'use strict';

	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	var mobile = window.matchMedia( '(max-width: 700px)' );

	function setButton( btn, playing ) {
		if ( ! btn ) {
			return;
		}
		btn.hidden = false;
		btn.classList.toggle( 'is-paused', ! playing );
		btn.setAttribute( 'aria-label', playing ? btn.dataset.labelPause : btn.dataset.labelPlay );
		btn.setAttribute( 'aria-pressed', playing ? 'false' : 'true' );
	}

	function tryPlay( video, root, btn ) {
		var p = video.play();
		if ( p && typeof p.then === 'function' ) {
			p.then( function () {
				setButton( btn, true );
			} ).catch( function () {
				// Autoplay geblokkeerd (bijv. energiebesparing): stilstaand beeld blijft staan.
				root.classList.remove( 'is-playing' );
				setButton( btn, false );
			} );
		} else {
			setButton( btn, ! video.paused );
		}
	}

	/* ----------------------------------------------------------- Openingsvideo */
	function initHero( root ) {
		var video = root.querySelector( '.zr-hero__video' );
		var btn = root.querySelector( '.zr-media-toggle' );
		if ( ! video ) {
			return;
		}
		var userPaused = false;
		var visible = true;

		function source() {
			return mobile.matches ? video.dataset.srcMobile : video.dataset.srcDesktop;
		}
		function load() {
			var src = source();
			if ( src && video.dataset.current !== src ) {
				video.dataset.current = src;
				video.src = src;
				video.load();
			}
		}
		function start() {
			load();
			tryPlay( video, root, btn );
		}

		video.addEventListener( 'playing', function () {
			root.classList.add( 'is-playing' );
			setButton( btn, true );
		} );
		video.addEventListener( 'pause', function () {
			setButton( btn, false );
		} );

		btn.addEventListener( 'click', function () {
			if ( video.paused ) {
				userPaused = false;
				start();
			} else {
				userPaused = true;
				video.pause();
			}
		} );

		if ( reduce.matches ) {
			setButton( btn, false );
		} else {
			start();
		}

		mobile.addEventListener( 'change', function () {
			if ( ! video.paused || video.dataset.current ) {
				var wasPlaying = ! video.paused;
				load();
				if ( wasPlaying ) {
					tryPlay( video, root, btn );
				}
			}
		} );

		// Niet afspelen als de video uit beeld is gescrold (scheelt batterij).
		if ( 'IntersectionObserver' in window ) {
			new IntersectionObserver( function ( entries ) {
				visible = entries[ 0 ].isIntersecting;
				if ( ! visible && ! video.paused ) {
					video.pause();
					root.dataset.autoPaused = '1';
				} else if ( visible && root.dataset.autoPaused && ! userPaused ) {
					delete root.dataset.autoPaused;
					tryPlay( video, root, btn );
				}
			} ).observe( root );
		}
	}

	/* ----------------------------------------------------------- Korte clips */
	function initClip( root ) {
		var video = root.querySelector( '.zr-clip__video' );
		var btn = root.querySelector( '.zr-media-toggle' );
		if ( ! video ) {
			return;
		}
		var userPaused = reduce.matches; // Bij minder beweging nooit vanzelf starten.
		var inView = false;

		function load() {
			if ( ! video.dataset.loaded ) {
				video.dataset.loaded = '1';
				video.preload = 'auto';
				video.src = video.dataset.src;
			}
		}

		video.addEventListener( 'playing', function () {
			root.classList.add( 'is-playing' );
			setButton( btn, true );
		} );
		video.addEventListener( 'pause', function () {
			setButton( btn, false );
		} );

		btn.addEventListener( 'click', function () {
			if ( video.paused ) {
				userPaused = false;
				load();
				tryPlay( video, root, btn );
			} else {
				userPaused = true;
				video.pause();
			}
		} );
		setButton( btn, false );

		if ( ! ( 'IntersectionObserver' in window ) ) {
			return;
		}
		// Vooraf laden als de clip bijna in beeld is.
		new IntersectionObserver(
			function ( entries ) {
				if ( entries[ 0 ].isIntersecting && ! reduce.matches ) {
					load();
				}
			},
			{ rootMargin: '300px 0px' }
		).observe( root );

		// Afspelen als hij echt in beeld is, pauzeren als hij verdwijnt.
		new IntersectionObserver(
			function ( entries ) {
				inView = entries[ 0 ].isIntersecting;
				if ( inView && ! userPaused ) {
					load();
					tryPlay( video, root, btn );
				} else if ( ! inView && ! video.paused ) {
					video.pause();
				}
			},
			{ threshold: 0.35 }
		).observe( root );
	}

	/* ----------------------------------------------------------- Openingsscherm */
	function initIntro( el ) {
		if ( el.hidden ) {
			return;
		}
		var video = el.querySelector( 'video' );
		var src = mobile.matches ? video.dataset.srcMobile : video.dataset.srcDesktop;
		if ( src ) {
			video.src = src;
			var p = video.play();
			if ( p && p.catch ) {
				p.catch( function () {} );
			}
		}
		var done = false;
		function close() {
			if ( done ) {
				return;
			}
			done = true;
			try {
				sessionStorage.setItem( 'zr-intro', '1' );
			} catch ( e ) {}
			el.classList.add( 'is-leaving' );
			document.documentElement.classList.remove( 'zr-intro-on' );
			setTimeout( function () {
				video.pause();
				video.removeAttribute( 'src' );
				if ( el.parentNode ) {
					el.parentNode.removeChild( el );
				}
			}, 950 );
			document.removeEventListener( 'keydown', close );
		}
		setTimeout( close, 3000 );
		el.addEventListener( 'click', close );
		document.addEventListener( 'keydown', close );
	}

	function init() {
		document.querySelectorAll( '[data-zr-intro]' ).forEach( initIntro );
		// Clip in de kompasroos van de paginakop.
		if ( ! reduce.matches ) {
			document.querySelectorAll( '.zr-pagehero__media video[data-src]' ).forEach( function ( v ) {
				v.src = v.dataset.src;
				v.addEventListener( 'playing', function () { v.classList.add( 'is-playing' ); } );
				var pr = v.play();
				if ( pr && pr.catch ) {
					pr.catch( function () {} );
				}
			} );
		}
		document.querySelectorAll( '[data-zr-hero]' ).forEach( initHero );
		document.querySelectorAll( '[data-zr-clip]' ).forEach( initClip );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
