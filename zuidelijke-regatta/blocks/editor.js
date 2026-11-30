/**
 * Editor-kant van de thema-blokken (geen bouwstap nodig).
 */
( function ( wp ) {
	'use strict';

	var el = wp.element.createElement;
	var Fragment = wp.element.Fragment;
	var registerBlockType = wp.blocks.registerBlockType;
	var be = wp.blockEditor;
	var c = wp.components;
	var SSR = wp.serverSideRender;
	var cfg = window.zrEditor || { media: {}, settings: '' };

	function settingsNotice( text ) {
		return el(
			c.PanelBody,
			{ title: 'Wedstrijdgegevens', initialOpen: true },
			el( 'p', null, text ),
			el( c.ExternalLink, { href: cfg.settings }, 'Dashboard → Zuidelijke Regatta' )
		);
	}

	/**
	 * Mediakiezer voor één bestand. Slaat de URL en het ID op.
	 */
	function MediaField( props ) {
		var url = props.attributes[ props.name ];
		var id = props.attributes[ props.name + 'Id' ];
		return el(
			'div',
			{ className: 'zr-media-field', style: { marginBottom: '16px' } },
			el( 'p', { style: { fontWeight: 600, margin: '0 0 6px' } }, props.label ),
			props.help ? el( 'p', { style: { margin: '0 0 8px', color: '#757575', fontSize: '12px' } }, props.help ) : null,
			url && props.type === 'image'
				? el( 'img', { src: url, alt: '', style: { width: '100%', height: 'auto', display: 'block', marginBottom: '8px' } } )
				: null,
			url && props.type === 'video'
				? el( 'video', { src: url, muted: true, style: { width: '100%', display: 'block', marginBottom: '8px' } } )
				: null,
			! url ? el( 'p', { style: { margin: '0 0 8px', fontStyle: 'italic' } }, props.fallback || 'Standaardbestand van het thema' ) : null,
			el(
				be.MediaUploadCheck,
				null,
				el( be.MediaUpload, {
					onSelect: function ( media ) {
						var next = {};
						next[ props.name ] = media.url;
						next[ props.name + 'Id' ] = media.id;
						props.setAttributes( next );
					},
					allowedTypes: [ props.type ],
					value: id,
					render: function ( o ) {
						return el( c.Button, { variant: 'secondary', onClick: o.open }, url ? 'Vervangen' : 'Kiezen uit Mediabibliotheek' );
					},
				} )
			),
			url
				? el(
						c.Button,
						{
							variant: 'link',
							isDestructive: true,
							style: { marginLeft: '12px' },
							onClick: function () {
								var next = {};
								next[ props.name ] = '';
								next[ props.name + 'Id' ] = 0;
								props.setAttributes( next );
							},
						},
						props.clearLabel || 'Verwijderen'
				  )
				: null
		);
	}

	/* ---------------------------------------------------------------- Openingsvideo */
	registerBlockType( 'zr/hero', {
		edit: function ( props ) {
			var a = props.attributes;
			var poster = a.posterDesktop || cfg.media.heroPosterDesktop;
			var blockProps = be.useBlockProps( {
				className: 'zr-hero zr-hero--editor alignfull',
				style: { backgroundImage: 'url(' + poster + ')' },
			} );
			var shared = { attributes: a, setAttributes: props.setAttributes };
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Video', initialOpen: true },
						el( MediaField, Object.assign( { name: 'videoDesktop', type: 'video', label: 'Video desktop (liggend)', help: 'MP4, liefst 1600–1920 px breed, zonder geluid, maximaal ±8 MB.', fallback: 'Standaard: hero-desktop.mp4 uit het thema', clearLabel: 'Terug naar standaard' }, shared ) ),
						el( MediaField, Object.assign( { name: 'videoMobile', type: 'video', label: 'Video mobiel (staand)', help: 'Optioneel. Staande MP4 (bijv. 720×1280). Leeg = desktopvideo.', fallback: 'Standaard: hero-mobile.mp4 uit het thema', clearLabel: 'Terug naar standaard' }, shared ) )
					),
					el(
						c.PanelBody,
						{ title: 'Stilstaand startbeeld', initialOpen: false },
						el( 'p', null, 'Dit beeld staat er voordat de video speelt, en blijft staan als de bezoeker minder beweging heeft ingesteld of autoplay geblokkeerd is.' ),
						el( MediaField, Object.assign( { name: 'posterDesktop', type: 'image', label: 'Startbeeld desktop', fallback: 'Standaard: bovenaanzicht rond 00:06', clearLabel: 'Terug naar standaard' }, shared ) ),
						el( MediaField, Object.assign( { name: 'posterMobile', type: 'image', label: 'Startbeeld mobiel', fallback: 'Standaard: staand bovenaanzicht', clearLabel: 'Terug naar standaard' }, shared ) ),
						el( c.TextControl, {
							label: 'Uitsnede op mobiel (als er geen mobiele video is)',
							help: 'Horizontale en verticale positie, bijv. “62% 50%” om de boot in beeld te houden.',
							value: a.mobilePosition,
							onChange: function ( v ) {
								props.setAttributes( { mobilePosition: v } );
							},
						} )
					),
					el(
						c.PanelBody,
						{ title: 'Openingsscherm', initialOpen: false },
						el( c.ToggleControl, {
							label: 'Logo met video tonen bij het openen van de site',
							help: 'Eén keer per bezoek, ongeveer 3 seconden. Niet bij bezoekers die minder beweging hebben ingesteld.',
							checked: a.intro !== false,
							onChange: function ( v ) {
								props.setAttributes( { intro: v } );
							},
						} ),
						el( c.TextControl, {
							label: 'Tekst onder het logo',
							value: a.introText,
							onChange: function ( v ) {
								props.setAttributes( { introText: v } );
							},
						} )
					),
					settingsNotice( 'De datum en locatie onder de titel komen uit de gedeelde wedstrijdgegevens.' )
				),
				el(
					'section',
					blockProps,
					el( 'div', { className: 'zr-hero__shade' } ),
					el(
						'div',
						{ className: 'zr-hero__content' },
						el( be.InnerBlocks, {
							template: [
								[ 'core/heading', { level: 1, className: 'zr-hero__title', content: 'Zuidelijke<br>Regatta' } ],
								[ 'zr/event-info', { className: 'zr-hero__meta' } ],
								[ 'core/buttons', {}, [ [ 'core/button', { text: 'Praktische info', url: '#praktisch', className: 'zr-hero__button' } ] ] ],
							],
							templateLock: false,
						} )
					)
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		},
	} );

	/* ---------------------------------------------------------------- Korte clip */
	registerBlockType( 'zr/clip', {
		edit: function ( props ) {
			var a = props.attributes;
			var blockProps = be.useBlockProps( { className: 'zr-clip zr-clip--editor' } );
			var shared = { attributes: a, setAttributes: props.setAttributes };
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Clip', initialOpen: true },
						el( MediaField, Object.assign( { name: 'video', type: 'video', label: 'Video', help: 'Korte MP4 zonder geluid (3–10 seconden).', fallback: 'Nog geen video gekozen' }, shared ) ),
						el( MediaField, Object.assign( { name: 'poster', type: 'image', label: 'Stilstaand beeld', help: 'Wordt getoond tot de clip in beeld komt en bij “minder beweging”.', fallback: 'Geen stilstaand beeld' }, shared ) ),
						el( c.SelectControl, {
							label: 'Verhouding',
							value: a.ratio,
							options: [
								{ label: 'Liggend 16:9', value: '16/9' },
								{ label: 'Breed 21:9', value: '21/9' },
								{ label: 'Foto 3:2', value: '3/2' },
								{ label: 'Vierkant', value: '1/1' },
								{ label: 'Staand 4:5', value: '4/5' },
								{ label: 'Staand 9:16', value: '9/16' },
							],
							onChange: function ( v ) {
								props.setAttributes( { ratio: v } );
							},
						} ),
						el( c.TextControl, {
							label: 'Beschrijving voor schermlezers',
							help: 'Wat is er te zien? Bijv. “Publiek langs de baan terwijl een acht voorbij roeit.”',
							value: a.label,
							onChange: function ( v ) {
								props.setAttributes( { label: v } );
							},
						} )
					)
				),
				el(
					'figure',
					blockProps,
					el(
						'div',
						{ className: 'zr-clip__frame', style: { aspectRatio: a.ratio } },
						a.poster
							? el( 'img', { className: 'zr-clip__poster', src: a.poster, alt: '' } )
							: a.video
							? el( 'video', { className: 'zr-clip__video', src: a.video, muted: true } )
							: el( c.Placeholder, { icon: 'format-video', label: 'Korte clip', instructions: 'Kies een video in de zijbalk.' } )
					),
					el( be.RichText, {
						tagName: 'figcaption',
						className: 'wp-element-caption',
						placeholder: 'Bijschrift (optioneel)',
						value: a.caption,
						allowedFormats: [],
						onChange: function ( v ) {
							props.setAttributes( { caption: v } );
						},
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	/* ---------------------------------------------------------------- Countdown */
	registerBlockType( 'zr/countdown', {
		edit: function ( props ) {
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Countdown', initialOpen: true },
						el( c.TextControl, {
							label: 'Titel',
							value: props.attributes.title,
							onChange: function ( v ) {
								props.setAttributes( { title: v } );
							},
						} )
					),
					settingsNotice( 'Datum, officiële starttijd, Time-Team-link en tonen/verbergen stel je in op één plek:' )
				),
				el( 'div', be.useBlockProps(), el( SSR, { block: 'zr/countdown', attributes: props.attributes } ) )
			);
		},
		save: function () {
			return null;
		},
	} );

	/* ---------------------------------------------------------------- Roeispel */
	registerBlockType( 'zr/game', {
		edit: function ( props ) {
			var blockProps = be.useBlockProps( { className: 'zr-game zr-game--editor alignfull' } );
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Roeispel', initialOpen: true },
						el( c.TextControl, {
							label: 'Tekst op de startknop',
							value: props.attributes.buttonLabel,
							onChange: function ( v ) {
								props.setAttributes( { buttonLabel: v } );
							},
						} ),
						el( 'p', null, 'Verplaats het spel door het blok te verslepen of met de pijltjes in de werkbalk. Tonen of verbergen kan ook zonder het blok te verwijderen:' ),
						el( c.ExternalLink, { href: cfg.settings }, 'Dashboard → Zuidelijke Regatta' )
					)
				),
				el(
					'section',
					blockProps,
					el(
						'div',
						{ className: 'zr-game__inner' },
						el(
							'div',
							{ className: 'zr-game__intro' },
							el( be.InnerBlocks, {
								template: [
									[ 'core/heading', { level: 2, content: 'Sprint naar de finish' } ],
									[ 'core/paragraph', { content: 'Roei de laatste 250 meter van de Watersportbaan. Pik in op het juiste moment en houd je ritme vast.' } ],
								],
							} ),
							el( 'p', null, el( 'span', { className: 'wp-element-button' }, props.attributes.buttonLabel ) )
						),
						el( 'div', { className: 'zr-game__stage zr-game__stage--editor' }, el( 'p', null, 'Het speelveld verschijnt hier op de site.' ) )
					)
				)
			);
		},
		save: function () {
			return el( be.InnerBlocks.Content );
		},
	} );

	/* ---------------------------------------------------------------- Wedstrijdgegevens */
	registerBlockType( 'zr/event-info', {
		edit: function ( props ) {
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Wat tonen?', initialOpen: true },
						el( c.SelectControl, {
							label: 'Gegeven',
							value: props.attributes.show,
							options: [
								{ label: 'Datum · locatie', value: 'dates-location' },
								{ label: 'Datum', value: 'dates' },
								{ label: 'Locatie', value: 'location' },
								{ label: 'Navigatieadres', value: 'address' },
								{ label: 'Starttijd eerste race', value: 'starttime' },
							],
							onChange: function ( v ) {
								props.setAttributes( { show: v } );
							},
						} ),
						el( c.TextControl, {
							label: 'Tekst ervoor (optioneel)',
							value: props.attributes.prefix,
							onChange: function ( v ) {
								props.setAttributes( { prefix: v } );
							},
						} )
					),
					settingsNotice( 'Dit gegeven komt uit de gedeelde wedstrijdgegevens:' )
				),
				el( 'div', be.useBlockProps(), el( SSR, { block: 'zr/event-info', attributes: props.attributes } ) )
			);
		},
		save: function () {
			return null;
		},
	} );

	/* ---------------------------------------------------------------- Wedstrijdlink */
	registerBlockType( 'zr/event-link', {
		edit: function ( props ) {
			var a = props.attributes;
			return el(
				Fragment,
				null,
				el(
					be.InspectorControls,
					null,
					el(
						c.PanelBody,
						{ title: 'Link', initialOpen: true },
						el( c.SelectControl, {
							label: 'Bestemming',
							value: a.target,
							options: [
								{ label: 'Time-Team: programma & loting', value: 'timeteam' },
								{ label: 'Uitslagen', value: 'results' },
								{ label: 'Route (navigatie)', value: 'route' },
							],
							onChange: function ( v ) {
								props.setAttributes( { target: v } );
							},
						} ),
						el( c.TextControl, {
							label: 'Tekst op de knop',
							value: a.label,
							onChange: function ( v ) {
								props.setAttributes( { label: v } );
							},
						} ),
						el( c.TextControl, {
							label: 'Statustekst zolang de link nog leeg is',
							help: 'Bijv. “Het programma volgt.” Leeg = niets tonen.',
							value: a.pending,
							onChange: function ( v ) {
								props.setAttributes( { pending: v } );
							},
						} ),
						el( c.SelectControl, {
							label: 'Weergave',
							value: a.style,
							options: [
								{ label: 'Knop', value: 'button' },
								{ label: 'Tekstlink met pijl', value: 'link' },
							],
							onChange: function ( v ) {
								props.setAttributes( { style: v } );
							},
						} )
					),
					settingsNotice( 'De link zelf vul je één keer in:' )
				),
				el(
					'div',
					be.useBlockProps(),
					el( SSR, {
						block: 'zr/event-link',
						attributes: a,
						EmptyResponsePlaceholder: function () {
							return el( 'p', { className: 'zr-status' }, '[' + a.label + ' — verschijnt zodra de link is ingevuld]' );
						},
					} )
				)
			);
		},
		save: function () {
			return null;
		},
	} );

	/* ---------------------------------------------------------------- Kaart van de baan */
	registerBlockType( 'zr/course-map', {
		edit: function () {
			return el( 'div', be.useBlockProps(), el( SSR, { block: 'zr/course-map' } ) );
		},
		save: function () {
			return null;
		},
	} );

	/* ---------------------------------------------------------------- Mededeling */
	registerBlockType( 'zr/announcement', {
		edit: function () {
			return el(
				'div',
				be.useBlockProps( { className: 'zr-announcement zr-announcement--editor' } ),
				el( 'p', null, el( 'strong', null, 'Wedstrijdmededeling' ), ' — verschijnt hier als die aanstaat. ', el( c.ExternalLink, { href: cfg.settings }, 'Instellen' ) )
			);
		},
		save: function () {
			return null;
		},
	} );
} )( window.wp );
