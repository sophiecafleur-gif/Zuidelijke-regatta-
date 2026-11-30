/**
 * Sprint naar de finish — origineel roeispel voor de Zuidelijke Regatta.
 *
 * De speler roeit de laatste 250 meter in baan 2 van een vierbaans kanaal.
 * Een streep loopt tijdens de recovery over de timingbalk; wie inpikt als de streep
 * in het groene vak staat, krijgt de meeste snelheid. Te vroeg of te laat kost vaart,
 * dus ritme wint van snel tikken.
 *
 * Bediening: spatiebalk (alleen als het spel focus heeft tijdens de race) of de knop 'Roei'.
 */
( function () {
	'use strict';

	var COURSE = 250; // meter
	var BOAT_LEN = 12.6; // een vier
	var LANES = 4;
	var PLAYER_LANE = 1; // index → baan 2
	var DRAG = 0.55; // vaartverlies per seconde
	var DRIVE_TIME = 0.5; // s, tijdens de haal geen nieuwe slag
	var RECOVERY_TIME = 1.05; // s, streep van links naar rechts
	var ZONE_C = 0.82; // midden van het inpikvak
	var ZONE_P = 0.055; // halve breedte 'perfect'
	var ZONE_G = 0.12; // halve breedte 'goed'
	var IMPULSE = { perfect: 5.5, good: 4.1, early: 1.6, late: 1.9, rushed: 0.3 };
	var AI = [
		{ lane: 0, name: 'Baan 1', finish: 43.5, hull: '#f3f1ea', shirt: '#1f4e8c' },
		{ lane: 2, name: 'Baan 3', finish: 38.6, hull: '#9fc3e6', shirt: '#7a1f2b' },
		{ lane: 3, name: 'Baan 4', finish: 48.0, hull: '#f3f1ea', shirt: '#2a6d3c' },
	];
	var TAU = 1.6; // aanloop van de tegenstanders

	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );

	function fmtTime( t ) {
		var m = Math.floor( t / 60 );
		var s = t - m * 60;
		var ss = Math.floor( s );
		var tenth = Math.floor( ( s - ss ) * 10 );
		return m + ':' + ( ss < 10 ? '0' : '' ) + ss + ',' + tenth;
	}

	// Positie van een tegenstander: snelle aanloop, daarna constante snelheid.
	function aiVmax( finish ) {
		// x(t) = v * (t - TAU * (1 - e^(-t/TAU))) → los v op voor x(finish) = COURSE
		return COURSE / ( finish - TAU * ( 1 - Math.exp( -finish / TAU ) ) );
	}
	function aiX( ai, t ) {
		if ( t <= 0 ) {
			return 0;
		}
		var surge = Math.sin( t * 2 * Math.PI / 1.55 + ai.lane ) * 0.18;
		return ai.v * ( t - TAU * ( 1 - Math.exp( -t / TAU ) ) ) + surge * Math.min( 1, t );
	}

	// Pseudo-willekeurig maar vast per positie, zodat bomen niet verspringen.
	function rand( n ) {
		var x = Math.sin( n * 127.1 + 311.7 ) * 43758.5453;
		return x - Math.floor( x );
	}

	function Game( root ) {
		this.root = root;
		this.stage = root.querySelector( '.zr-game__stage' );
		this.canvas = root.querySelector( '.zr-game__canvas' );
		this.ctx = this.canvas.getContext( '2d' );
		this.btnStart = root.querySelector( '.zr-game__start' );
		this.btnRow = root.querySelector( '.zr-game__row' );
		this.btnAgain = root.querySelector( '.zr-game__again' );
		this.btnResume = root.querySelector( '.zr-game__resume' );
		this.marker = root.querySelector( '.zr-game__marker' );
		this.feedback = root.querySelector( '[data-feedback]' );
		this.call = root.querySelector( '[data-call]' );
		this.live = root.querySelector( '[data-live]' );
		this.hud = {
			dist: root.querySelector( '[data-hud="dist"]' ),
			time: root.querySelector( '[data-hud="time"]' ),
			rate: root.querySelector( '[data-hud="rate"]' ),
			progress: root.querySelector( '[data-hud="progress"]' ),
		};
		this.overlays = {};
		var self = this;
		root.querySelectorAll( '[data-overlay]' ).forEach( function ( o ) {
			self.overlays[ o.dataset.overlay ] = o;
		} );
		this.result = {
			time: root.querySelector( '[data-result="time"]' ),
			place: root.querySelector( '[data-result="place"]' ),
			detail: root.querySelector( '[data-result="detail"]' ),
		};

		// Voortgangsmarkers per boot.
		this.dots = [];
		for ( var i = 0; i < LANES; i++ ) {
			var dot = document.createElement( 'span' );
			dot.className = 'zr-game__dot' + ( i === PLAYER_LANE ? ' is-player' : '' );
			dot.textContent = i === PLAYER_LANE ? 'Jij' : String( i + 1 );
			this.hud.progress.appendChild( dot );
			this.dots[ i ] = dot;
		}

		AI.forEach( function ( a ) {
			a.v = aiVmax( a.finish );
		} );

		this.puddles = [];
		this.particles = [];
		this.reset();
		this.bind();
		this.resize();
		this.draw();
	}

	Game.prototype.reset = function () {
		this.state = 'idle'; // idle | countdown | running | paused | finished
		this.t = 0;
		this.x = 0;
		this.v = 0;
		this.phase = 0; // 0..1 recovery-voortgang
		this.drive = 0; // resterende haaltijd
		this.combo = 0;
		this.strokes = [];
		this.stats = { perfect: 0, good: 0, early: 0, late: 0, total: 0 };
		this.puddles.length = 0;
		this.particles.length = 0;
		this.countdown = 0;
		this.lastFeedback = '';
		this.finishTime = 0;
	};

	Game.prototype.bind = function () {
		var self = this;

		this.btnStart.addEventListener( 'click', function () {
			self.start();
		} );
		this.btnAgain.addEventListener( 'click', function () {
			self.start();
		} );
		this.btnResume.addEventListener( 'click', function () {
			self.resume();
		} );

		// Touch/muis: reageer direct bij aanraken (geen vertraging van 'click').
		this.btnRow.addEventListener( 'pointerdown', function ( e ) {
			if ( e.button !== undefined && e.button !== 0 ) {
				return;
			}
			e.preventDefault();
			self.stroke();
		} );
		// Toetsenbord op de knop zelf (Enter); spatie wordt hieronder afgehandeld.
		this.btnRow.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Enter' && ! e.repeat ) {
				e.preventDefault();
				self.stroke();
			}
		} );
		this.btnRow.addEventListener( 'click', function ( e ) {
			e.preventDefault();
		} );

		// Spatiebalk: alleen als het spel focus heeft en de race loopt.
		this.stage.addEventListener( 'keydown', function ( e ) {
			var isSpace = e.code === 'Space' || e.key === ' ';
			if ( ! isSpace ) {
				return;
			}
			if ( self.state === 'running' || self.state === 'countdown' ) {
				e.preventDefault();
				if ( ! e.repeat ) {
					self.stroke();
				}
			}
		} );
		this.stage.addEventListener( 'keyup', function ( e ) {
			if ( ( e.code === 'Space' || e.key === ' ' ) && ( self.state === 'running' || self.state === 'countdown' ) ) {
				e.preventDefault();
			}
		} );

		// Focus kwijt of tabblad weg: race pauzeren, zodat de spatiebalk weer normaal werkt.
		this.stage.addEventListener( 'focusout', function ( e ) {
			if ( self.state !== 'running' ) {
				return;
			}
			if ( e.relatedTarget && self.stage.contains( e.relatedTarget ) ) {
				return;
			}
			// Even wachten: bij tikken op 'Roei' verspringt focus kort.
			setTimeout( function () {
				if ( self.state === 'running' && ! self.stage.contains( document.activeElement ) ) {
					self.pause();
				}
			}, 120 );
		} );
		document.addEventListener( 'visibilitychange', function () {
			if ( document.hidden && self.state === 'running' ) {
				self.pause();
			}
		} );

		if ( 'ResizeObserver' in window ) {
			new ResizeObserver( function () {
				self.resize();
				if ( self.state !== 'running' && self.state !== 'countdown' ) {
					self.draw();
				}
			} ).observe( this.canvas );
		} else {
			window.addEventListener( 'resize', function () {
				self.resize();
				self.draw();
			} );
		}
	};

	Game.prototype.resize = function () {
		var r = this.canvas.getBoundingClientRect();
		var dpr = Math.min( 2, window.devicePixelRatio || 1 );
		this.w = Math.max( 280, r.width );
		this.h = Math.max( 180, r.height );
		this.canvas.width = Math.round( this.w * dpr );
		this.canvas.height = Math.round( this.h * dpr );
		this.ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
	};

	Game.prototype.showOverlay = function ( name ) {
		for ( var k in this.overlays ) {
			this.overlays[ k ].hidden = k !== name;
		}
	};

	Game.prototype.say = function ( text ) {
		// Schermlezers: alleen belangrijke momenten, niet elke slag.
		this.live.textContent = '';
		var live = this.live;
		setTimeout( function () {
			live.textContent = text;
		}, 30 );
	};

	Game.prototype.start = function () {
		this.reset();
		this.root.classList.add( 'is-active' );
		this.showOverlay( null );
		this.state = 'countdown';
		this.countdown = 2.4;
		this.btnRow.disabled = false;
		this.setFeedback( '', 'Wacht op “Go”' );
		this.stage.focus( { preventScroll: true } );
		// Zorg dat het speelveld in beeld staat.
		var rect = this.stage.getBoundingClientRect();
		if ( rect.top < 0 || rect.bottom > window.innerHeight ) {
			this.stage.scrollIntoView( { behavior: reduceMotion.matches ? 'auto' : 'smooth', block: 'center' } );
		}
		this.say( 'Race gestart. Klaar? Attention. Go!' );
		this.loop();
	};

	Game.prototype.pause = function () {
		this.state = 'paused';
		this.showOverlay( 'pause' );
		this.say( 'Race gepauzeerd' );
	};

	Game.prototype.resume = function () {
		this.showOverlay( null );
		this.state = 'running';
		this.stage.focus( { preventScroll: true } );
		this.loop();
	};

	Game.prototype.setFeedback = function ( kind, text ) {
		this.feedback.className = 'zr-game__feedback' + ( kind ? ' is-' + kind : '' );
		this.feedback.querySelector( '.zr-game__fb-text' ).textContent = text;
		if ( kind ) {
			// Herstart de animatie.
			void this.feedback.offsetWidth;
			this.feedback.classList.add( 'is-pop' );
		}
	};

	Game.prototype.stroke = function () {
		if ( this.state === 'countdown' ) {
			this.setFeedback( 'early', 'Nog niet! Wacht op “Go”' );
			return;
		}
		if ( this.state !== 'running' ) {
			return;
		}
		if ( this.drive > 0 ) {
			// Tijdens de haal: negeren, zodat snel tikken niets oplevert.
			return;
		}
		var p = this.phase;
		var d = p - ZONE_C;
		var kind;
		if ( Math.abs( d ) <= ZONE_P ) {
			kind = 'perfect';
		} else if ( Math.abs( d ) <= ZONE_G ) {
			kind = 'good';
		} else if ( d < 0 ) {
			kind = p < 0.45 ? 'rushed' : 'early';
		} else {
			kind = 'late';
		}

		var impulse = IMPULSE[ kind ];
		if ( kind === 'perfect' ) {
			this.combo++;
			if ( this.combo >= 3 ) {
				impulse *= 1.08;
			}
		} else {
			this.combo = 0;
		}
		if ( kind === 'rushed' ) {
			// Te vroeg doorschuiven: de boot 'stopt' even.
			this.v *= 0.82;
		}
		this.v += impulse;
		this.drive = DRIVE_TIME;
		this.phase = 0;

		this.stats.total++;
		if ( kind === 'rushed' ) {
			this.stats.early++;
		} else {
			this.stats[ kind ]++;
		}
		this.strokes.push( this.t );
		if ( this.strokes.length > 5 ) {
			this.strokes.shift();
		}

		var labels = {
			perfect: this.combo >= 3 ? 'Perfect · in ritme ×' + this.combo : 'Perfect!',
			good: 'Goed',
			early: 'Te vroeg',
			rushed: 'Veel te vroeg – rustig oprijden',
			late: 'Te laat',
		};
		this.setFeedback( kind === 'rushed' ? 'early' : kind, labels[ kind ] );

		// Puddles bij de bladen.
		var by = this.laneY( PLAYER_LANE );
		this.puddles.push( { x: this.x - 4.5, y: by - 1, age: 0 }, { x: this.x - 4.5, y: by + 1, age: 0 } );
		if ( kind === 'perfect' && ! reduceMotion.matches ) {
			for ( var i = 0; i < 10; i++ ) {
				this.particles.push( { x: this.x - 3, y: by + ( i % 2 ? 1.6 : -1.6 ), vx: -2 - Math.random() * 3, vy: ( Math.random() - 0.5 ) * 4, life: 0.5 } );
			}
		}
	};

	Game.prototype.loop = function () {
		if ( this.raf ) {
			return;
		}
		var self = this;
		var last = performance.now();
		function frame( now ) {
			var dt = Math.min( 0.05, ( now - last ) / 1000 );
			last = now;
			self.update( dt );
			self.draw();
			if ( self.state === 'running' || self.state === 'countdown' ) {
				self.raf = requestAnimationFrame( frame );
			} else {
				self.raf = 0;
			}
		}
		this.raf = requestAnimationFrame( frame );
	};

	Game.prototype.update = function ( dt ) {
		if ( this.state === 'countdown' ) {
			var before = this.countdown;
			this.countdown -= dt;
			var callText = this.countdown > 1.5 ? 'Klaar?' : this.countdown > 0.6 ? 'Attention' : 'Go!';
			this.call.textContent = callText;
			this.call.className = 'zr-game__call is-visible' + ( callText === 'Go!' ? ' is-go' : '' );
			if ( before > 0.6 && this.countdown <= 0.6 ) {
				this.state = 'running';
				this.phase = 0.35;
				this.setFeedback( '', 'Roei!' );
			}
			return;
		}
		if ( this.state !== 'running' ) {
			return;
		}
		if ( this.t > 0.7 ) {
			this.call.className = 'zr-game__call';
		} else {
			this.countdown -= dt;
		}

		this.t += dt;

		// Haal of recovery.
		if ( this.drive > 0 ) {
			this.drive -= dt;
			if ( this.drive <= 0 ) {
				this.drive = 0;
				this.phase = 0;
			}
		} else {
			this.phase += dt / RECOVERY_TIME;
			if ( this.phase >= 1 ) {
				// Gemiste inpik: streep begint opnieuw, boot verliest vaart.
				this.phase = 0;
				this.combo = 0;
				this.stats.late++;
				this.setFeedback( 'late', 'Te laat – pik in bij het groene vak' );
			}
		}

		this.v *= Math.exp( -DRAG * dt );
		this.x += this.v * dt;

		for ( var i = this.puddles.length - 1; i >= 0; i-- ) {
			this.puddles[ i ].age += dt;
			if ( this.puddles[ i ].age > 2.2 ) {
				this.puddles.splice( i, 1 );
			}
		}
		for ( var j = this.particles.length - 1; j >= 0; j-- ) {
			var pt = this.particles[ j ];
			pt.life -= dt;
			pt.x += pt.vx * dt;
			pt.y += pt.vy * dt;
			if ( pt.life <= 0 ) {
				this.particles.splice( j, 1 );
			}
		}

		this.updateHud();

		if ( this.x >= COURSE ) {
			// Precieze finishtijd (interpolatie binnen het laatste frame).
			var over = ( this.x - COURSE ) / Math.max( 0.01, this.v );
			this.finishTime = this.t - over;
			this.x = COURSE;
			this.finish();
		}
	};

	Game.prototype.updateHud = function () {
		var left = Math.max( 0, Math.ceil( COURSE - this.x ) );
		this.hud.dist.textContent = left + ' m';
		this.hud.time.textContent = fmtTime( this.t );
		if ( this.strokes.length >= 3 ) {
			var span = this.strokes[ this.strokes.length - 1 ] - this.strokes[ 0 ];
			var spm = Math.round( ( 60 * ( this.strokes.length - 1 ) ) / Math.max( 0.1, span ) );
			this.hud.rate.textContent = spm + ' /min';
		}
		var self = this;
		this.dots.forEach( function ( dot, lane ) {
			var x = lane === PLAYER_LANE ? self.x : aiX( self.aiFor( lane ), self.t );
			dot.style.left = Math.min( 100, ( x / COURSE ) * 100 ) + '%';
		} );
	};

	Game.prototype.aiFor = function ( lane ) {
		for ( var i = 0; i < AI.length; i++ ) {
			if ( AI[ i ].lane === lane ) {
				return AI[ i ];
			}
		}
		return null;
	};

	Game.prototype.finish = function () {
		this.state = 'finished';
		this.btnRow.disabled = true;
		var time = this.finishTime;
		var place = 1;
		AI.forEach( function ( a ) {
			if ( a.finish < time ) {
				place++;
			}
		} );
		var best = null;
		try {
			best = parseFloat( window.localStorage.getItem( 'zr-game-best' ) );
			if ( ! best || time < best ) {
				window.localStorage.setItem( 'zr-game-best', String( time ) );
			}
		} catch ( e ) {
			best = null;
		}
		var placeText = place === 1 ? 'Je wint de race!' : 'Je finisht als ' + place + 'e van 4';
		this.result.time.textContent = fmtTime( time );
		this.result.place.textContent = placeText;
		var detail = this.stats.perfect + ' perfecte slagen van ' + this.stats.total;
		if ( best && best < time ) {
			detail += ' · jouw record: ' + fmtTime( best );
		} else if ( best && time < best ) {
			detail += ' · nieuw persoonlijk record';
		}
		this.result.detail.textContent = detail;
		this.setFeedback( '', 'Finish' );
		this.call.className = 'zr-game__call';
		this.showOverlay( 'result' );
		this.say( 'Finish in ' + fmtTime( time ).replace( ',', ' komma ' ) + ' seconden. ' + placeText + '.' );
		var again = this.btnAgain;
		setTimeout( function () {
			again.focus( { preventScroll: true } );
		}, 50 );
	};

	/* ------------------------------------------------------------------ Tekenen */

	Game.prototype.laneY = function ( lane ) {
		// Wereld-y in meters: kanaal is 4 banen van 7 m breed, oevers erboven en eronder.
		return 9 + lane * 7 + 3.5;
	};

	Game.prototype.draw = function () {
		var ctx = this.ctx;
		var w = this.w;
		var h = this.h;
		var worldH = 9 + LANES * 7 + 9; // 46 m
		var scale = h / worldH; // px per meter
		var camX = Math.min( this.x, COURSE + 8 ) - ( w / scale ) * 0.38; // speler op ~38% van de breedte
		var sx = function ( x ) {
			return ( x - camX ) * scale;
		};
		var sy = function ( y ) {
			return y * scale;
		};

		// Water.
		var g = ctx.createLinearGradient( 0, sy( 9 ), 0, sy( 9 + LANES * 7 ) );
		g.addColorStop( 0, '#253a30' );
		g.addColorStop( 0.5, '#2f483c' );
		g.addColorStop( 1, '#243a2f' );
		ctx.fillStyle = g;
		ctx.fillRect( 0, sy( 9 ), w, sy( LANES * 7 ) );

		// Rimpels (bewegen mee met de wereld).
		ctx.strokeStyle = 'rgba(220, 235, 225, 0.10)';
		ctx.lineWidth = 1;
		var start = Math.floor( camX / 3 ) * 3;
		for ( var rx = start; rx < camX + w / scale + 3; rx += 3 ) {
			for ( var ry = 0; ry < LANES * 7; ry += 2.3 ) {
				var n = rx * 13 + ry * 7;
				if ( rand( n ) > 0.55 ) {
					continue;
				}
				var ox = rand( n + 1 ) * 3;
				ctx.beginPath();
				ctx.moveTo( sx( rx + ox ), sy( 9 + ry + rand( n + 2 ) * 2 ) );
				ctx.lineTo( sx( rx + ox + 0.9 + rand( n + 3 ) ), sy( 9 + ry + rand( n + 2 ) * 2 ) );
				ctx.stroke();
			}
		}

		// Oevers met gras, jaagpad en bomen.
		this.drawBank( ctx, 0, 9, camX, w, scale, true );
		this.drawBank( ctx, 9 + LANES * 7, 9, camX, w, scale, false );

		// Ballenlijnen tussen de banen.
		for ( var l = 1; l < LANES; l++ ) {
			var by = sy( 9 + l * 7 );
			for ( var bx = Math.floor( camX / 6 ) * 6; bx < camX + w / scale + 6; bx += 6 ) {
				if ( bx < -20 || bx > COURSE ) {
					continue;
				}
				ctx.fillStyle = '#f07a2a';
				ctx.beginPath();
				ctx.arc( sx( bx ), by, Math.max( 1.5, scale * 0.28 ), 0, Math.PI * 2 );
				ctx.fill();
			}
		}

		// Afstandsborden op de noordoever (resterende meters).
		ctx.textAlign = 'center';
		ctx.textBaseline = 'middle';
		for ( var m = 0; m <= COURSE; m += 50 ) {
			var px = sx( m );
			if ( px < -40 || px > w + 40 ) {
				continue;
			}
			var left = COURSE - m;
			if ( left === 0 ) {
				continue;
			}
			ctx.fillStyle = '#f8f7f3';
			ctx.fillRect( px - scale * 2.2, sy( 5.2 ), scale * 4.4, scale * 2.6 );
			ctx.fillStyle = '#191919';
			ctx.font = '700 ' + Math.max( 9, Math.round( scale * 1.7 ) ) + 'px "Barlow Condensed", sans-serif';
			ctx.fillText( String( left ), px, sy( 6.55 ) );
		}

		// Finish: lijn, toren en de rode brug erachter.
		var fx = sx( COURSE );
		if ( fx > -80 && fx < w + 200 ) {
			var sq = Math.max( 3, scale * 0.9 );
			for ( var yy = sy( 9 ), k = 0; yy < sy( 9 + LANES * 7 ); yy += sq, k++ ) {
				ctx.fillStyle = k % 2 ? '#191919' : '#f8f7f3';
				ctx.fillRect( fx - sq / 2, yy, sq, sq );
			}
			// Finishtoren op de zuidoever.
			ctx.fillStyle = '#f8f7f3';
			ctx.fillRect( fx - scale * 2.5, sy( 9 + LANES * 7 + 1.2 ), scale * 5, scale * 4 );
			ctx.fillStyle = '#004225';
			ctx.fillRect( fx - scale * 2.9, sy( 9 + LANES * 7 + 0.6 ), scale * 5.8, scale * 1.1 );
			ctx.fillStyle = '#191919';
			ctx.font = '800 ' + Math.max( 9, Math.round( scale * 1.5 ) ) + 'px "Barlow Condensed", sans-serif';
			ctx.fillText( 'FINISH', fx, sy( 9 + LANES * 7 + 3.3 ) );
			// Ophaalbrug.
			var bridgeX = sx( COURSE + 30 );
			ctx.fillStyle = 'rgba(0,0,0,0.25)';
			ctx.fillRect( bridgeX + scale * 0.8, sy( 8 ), scale * 5, sy( LANES * 7 + 2 ) );
			ctx.fillStyle = '#7d1f2a';
			ctx.fillRect( bridgeX, sy( 7.5 ), scale * 5, sy( LANES * 7 + 3 ) );
			ctx.fillStyle = '#5e1720';
			ctx.fillRect( bridgeX, sy( 7.5 ), scale * 0.7, sy( LANES * 7 + 3 ) );
			ctx.fillRect( bridgeX + scale * 4.3, sy( 7.5 ), scale * 0.7, sy( LANES * 7 + 3 ) );
		}

		// Puddles.
		for ( var p = 0; p < this.puddles.length; p++ ) {
			var pd = this.puddles[ p ];
			var a = Math.max( 0, 1 - pd.age / 2.2 );
			ctx.strokeStyle = 'rgba(235, 245, 240,' + 0.45 * a + ')';
			ctx.lineWidth = 1.2;
			ctx.beginPath();
			ctx.ellipse( sx( pd.x ), sy( pd.y + ( pd.y < this.laneY( PLAYER_LANE ) ? -2.4 : 2.4 ) ), scale * ( 0.6 + pd.age * 0.5 ), scale * ( 0.4 + pd.age * 0.35 ), 0, 0, Math.PI * 2 );
			ctx.stroke();
		}

		// Boten.
		var self = this;
		AI.forEach( function ( ai ) {
			var x = self.state === 'idle' ? 0 : aiX( ai, self.t );
			var ph = ( ( self.t + ai.lane * 0.3 ) % 1.55 ) / 1.55;
			self.drawBoat( ctx, sx( x ), sy( self.laneY( ai.lane ) ), scale, ai.hull, ai.shirt, ph < 0.32 ? 'drive' : 'recovery', ph < 0.32 ? ph / 0.32 : ( ph - 0.32 ) / 0.68, false );
		} );
		var playerMode = this.drive > 0 ? 'drive' : 'recovery';
		var playerProg = this.drive > 0 ? 1 - this.drive / DRIVE_TIME : Math.min( 1, this.phase / ZONE_C );
		this.drawBoat( ctx, sx( this.x ), sy( this.laneY( PLAYER_LANE ) ), scale, '#f2d230', '#004225', playerMode, playerProg, true );

		// Spetters.
		ctx.fillStyle = 'rgba(240, 250, 245, 0.85)';
		for ( var q = 0; q < this.particles.length; q++ ) {
			var pt = this.particles[ q ];
			ctx.globalAlpha = Math.max( 0, pt.life * 2 );
			ctx.beginPath();
			ctx.arc( sx( pt.x ), sy( pt.y ), Math.max( 1, scale * 0.18 ), 0, Math.PI * 2 );
			ctx.fill();
		}
		ctx.globalAlpha = 1;

		// Baannummers bij de start.
		var lx = sx( -6 );
		if ( lx > -20 ) {
			ctx.font = '800 ' + Math.max( 11, Math.round( scale * 2.6 ) ) + 'px "Barlow Condensed", sans-serif';
			ctx.fillStyle = 'rgba(248, 247, 243, 0.55)';
			for ( var ln = 0; ln < LANES; ln++ ) {
				ctx.fillText( String( ln + 1 ), lx, sy( this.laneY( ln ) ) );
			}
		}

		// Timingbalk (DOM).
		if ( this.marker ) {
			var pos = this.drive > 0 ? 0 : this.phase;
			this.marker.style.left = ( pos * 100 ).toFixed( 2 ) + '%';
			this.marker.classList.toggle( 'is-drive', this.drive > 0 );
		}
	};

	Game.prototype.drawBank = function ( ctx, y0, hgt, camX, w, scale, north ) {
		var sy0 = y0 * scale;
		ctx.fillStyle = '#4b6b37';
		ctx.fillRect( 0, sy0, w, hgt * scale );
		// Jaagpad langs het water.
		ctx.fillStyle = '#c9bf9f';
		var pathY = north ? y0 + hgt - 2.4 : y0 + 0.9;
		ctx.fillRect( 0, pathY * scale, w, 1.5 * scale );
		// Kade.
		ctx.fillStyle = '#6d6a5e';
		ctx.fillRect( 0, ( north ? y0 + hgt - 0.5 : y0 ) * scale, w, 0.5 * scale );
		// Bomen (deterministisch per 4 meter).
		var step = 4;
		var from = Math.floor( ( camX - 10 ) / step ) * step;
		for ( var x = from; x < camX + w / scale + 10; x += step ) {
			var r = rand( x * ( north ? 1.7 : 2.9 ) );
			if ( r < 0.25 ) {
				continue;
			}
			var cx = ( x + rand( x + 5 ) * 3 - camX ) * scale;
			var cyM = north ? y0 + 1.5 + rand( x + 9 ) * 3.2 : y0 + hgt - 1.6 - rand( x + 9 ) * 3.2;
			var rad = ( 1.6 + r * 1.8 ) * scale;
			ctx.fillStyle = r > 0.7 ? '#1f3d22' : '#2a4f2b';
			ctx.beginPath();
			ctx.arc( cx, cyM * scale, rad, 0, Math.PI * 2 );
			ctx.fill();
			ctx.fillStyle = 'rgba(140, 190, 90, 0.18)';
			ctx.beginPath();
			ctx.arc( cx - rad * 0.3, cyM * scale - rad * 0.3, rad * 0.55, 0, Math.PI * 2 );
			ctx.fill();
		}
	};

	/**
	 * Een vier van bovenaf. x is de boeg (rechts), de boot vaart naar rechts.
	 * mode 'drive': bladen gaan van voor (inpik) naar achter (uitpik); 'recovery': terug naar voren.
	 */
	Game.prototype.drawBoat = function ( ctx, bowX, y, s, hull, shirt, mode, prog, player ) {
		var len = BOAT_LEN * s;
		var half = 0.32 * s;
		var sternX = bowX - len;

		// Kielzog.
		ctx.strokeStyle = 'rgba(230, 240, 235, 0.18)';
		ctx.lineWidth = 1;
		ctx.beginPath();
		ctx.moveTo( sternX, y - half );
		ctx.lineTo( sternX - 5 * s, y - 1.4 * s );
		ctx.moveTo( sternX, y + half );
		ctx.lineTo( sternX - 5 * s, y + 1.4 * s );
		ctx.stroke();

		// Riemen: per roeier één riem (boord-om-boord, zoals een vier-zonder).
		var catchA = 0.75; // rad richting boeg
		var finishA = -0.6;
		var angle = mode === 'drive' ? catchA + ( finishA - catchA ) * prog : finishA + ( catchA - finishA ) * prog;
		var oarLen = 4.0 * s;
		for ( var i = 0; i < 4; i++ ) {
			var seatX = sternX + len * ( 0.27 + i * 0.15 );
			var side = i % 2 ? 1 : -1;
			var pinY = y + side * 0.85 * s;
			var tipX = seatX + Math.sin( angle ) * oarLen * 0.92;
			var tipY = pinY + side * Math.cos( angle ) * oarLen;
			ctx.strokeStyle = '#1a1a1a';
			ctx.lineWidth = Math.max( 1, s * 0.13 );
			ctx.beginPath();
			ctx.moveTo( seatX, y );
			ctx.lineTo( tipX, tipY );
			ctx.stroke();
			// Blad.
			ctx.fillStyle = player ? '#004225' : shirt;
			ctx.save();
			ctx.translate( tipX, tipY );
			ctx.rotate( Math.atan2( tipY - y, tipX - seatX ) );
			ctx.fillRect( -0.5 * s, -0.22 * s, 1.1 * s, mode === 'drive' ? 0.44 * s : 0.2 * s );
			ctx.restore();
			// Rigger.
			ctx.strokeStyle = 'rgba(200,200,200,0.7)';
			ctx.lineWidth = 1;
			ctx.beginPath();
			ctx.moveTo( seatX - 0.3 * s, y );
			ctx.lineTo( seatX, pinY );
			ctx.stroke();
		}

		// Romp.
		ctx.fillStyle = hull;
		ctx.beginPath();
		ctx.moveTo( bowX, y );
		ctx.quadraticCurveTo( bowX - len * 0.25, y - half * 1.15, bowX - len * 0.5, y - half );
		ctx.quadraticCurveTo( sternX + len * 0.15, y - half, sternX, y );
		ctx.quadraticCurveTo( sternX + len * 0.15, y + half, bowX - len * 0.5, y + half );
		ctx.quadraticCurveTo( bowX - len * 0.25, y + half * 1.15, bowX, y );
		ctx.fill();
		if ( player ) {
			ctx.strokeStyle = '#004225';
			ctx.lineWidth = Math.max( 1.5, s * 0.12 );
			ctx.stroke();
		}

		// Roeiers (schouders + hoofd), bewegen iets mee met de slag.
		var lean = ( mode === 'drive' ? -prog : prog - 1 ) * 0.35 * s;
		for ( var r = 0; r < 4; r++ ) {
			var rx = sternX + len * ( 0.27 + r * 0.15 ) + lean;
			ctx.fillStyle = shirt;
			ctx.beginPath();
			ctx.ellipse( rx, y, 0.42 * s, 0.62 * s, 0, 0, Math.PI * 2 );
			ctx.fill();
			ctx.fillStyle = '#e9c7a8';
			ctx.beginPath();
			ctx.arc( rx - 0.1 * s, y, 0.27 * s, 0, Math.PI * 2 );
			ctx.fill();
		}

		if ( player ) {
			ctx.font = '800 ' + Math.max( 11, Math.round( s * 1.9 ) ) + 'px "Barlow Condensed", sans-serif';
			ctx.textAlign = 'center';
			ctx.fillStyle = '#f8f7f3';
			ctx.fillText( 'JIJ', bowX - len * 0.5, y - 2.6 * s );
		}
	};

	function boot() {
		document.querySelectorAll( '[data-zr-game]' ).forEach( function ( root ) {
			if ( ! root.querySelector( '.zr-game__canvas' ) ) {
				return;
			}
			// Wacht op het lettertype voor de tekst in het canvas, maar blokkeer niets.
			var make = function () {
				if ( ! root.zrGame ) {
					root.zrGame = new Game( root );
				}
			};
			if ( document.fonts && document.fonts.load ) {
				document.fonts.load( '800 16px "Barlow Condensed"' ).then( make, make );
			} else {
				make();
			}
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
