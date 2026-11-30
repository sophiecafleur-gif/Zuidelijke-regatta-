<?php
/**
 * Hulpfuncties voor media en links in patronen.
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

/**
 * Bijlage-ID van een meegeleverd mediabestand, als het al in de Mediabibliotheek staat.
 *
 * @param string $name Bestandsnaam in assets/media.
 */
function zr_media_id( $name ) {
	$map = get_option( 'zr_media_map', array() );
	if ( ! empty( $map[ $name ] ) && get_post( $map[ $name ] ) ) {
		return (int) $map[ $name ];
	}
	return 0;
}

/**
 * URL van een meegeleverd mediabestand: uit de Mediabibliotheek als het daar staat, anders uit het thema.
 *
 * @param string $name Bestandsnaam in assets/media.
 */
function zr_media_url( $name ) {
	$id = zr_media_id( $name );
	if ( $id ) {
		$url = wp_get_attachment_url( $id );
		if ( $url ) {
			return $url;
		}
	}
	return ZR_URI . '/assets/media/' . $name;
}

/**
 * Link naar een van de vaste pagina's (werkt ook zonder mooie permalinks).
 *
 * @param string $slug wedstrijd|deelnemers|bezoekers|locatie|home.
 */
function zr_page_url( $slug ) {
	if ( 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Markup voor een core/image-blok met een meegeleverde foto.
 *
 * @param string $name  Bestandsnaam.
 * @param string $alt   Alt-tekst.
 * @param array  $args  className, align, caption, sizeSlug.
 */
function zr_image_block( $name, $alt, $args = array() ) {
	$id      = zr_media_id( $name );
	$url     = zr_media_url( $name );
	$attrs   = array();
	$classes = array( 'wp-block-image' );
	if ( $id ) {
		$attrs['id'] = $id;
	}
	$attrs['sizeSlug']        = 'full';
	$attrs['linkDestination'] = 'none';
	if ( ! empty( $args['align'] ) ) {
		$attrs['align'] = $args['align'];
		$classes[]      = 'align' . $args['align'];
	}
	$classes[] = 'size-full';
	if ( ! empty( $args['className'] ) ) {
		$attrs['className'] = $args['className'];
		$classes[]          = $args['className'];
	}
	$img_class = $id ? ' class="wp-image-' . $id . '"' : '';
	$caption   = ! empty( $args['caption'] ) ? '<figcaption class="wp-element-caption">' . esc_html( $args['caption'] ) . '</figcaption>' : '';

	return '<!-- wp:image ' . wp_json_encode( $attrs, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . ' -->' . "\n"
		. '<figure class="' . esc_attr( implode( ' ', $classes ) ) . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $alt ) . '"' . $img_class . '/>' . $caption . '</figure>' . "\n"
		. '<!-- /wp:image -->';
}

/**
 * Attribuut-JSON voor blokken die een video/foto uit assets/media gebruiken.
 *
 * @param array $map attribuutnaam => bestandsnaam.
 */
function zr_media_attrs( $map ) {
	$out = array();
	foreach ( $map as $attr => $name ) {
		$out[ $attr ]          = zr_media_url( $name );
		$out[ $attr . 'Id' ] = zr_media_id( $name );
	}
	return $out;
}

/**
 * Inhoud van een patroonbestand als tekst (wordt ook gebruikt om de pagina's aan te maken).
 *
 * @param string $slug Bestandsnaam zonder .php.
 */
function zr_pattern_content( $slug ) {
	$file = ZR_DIR . '/patterns/' . sanitize_file_name( $slug ) . '.php';
	if ( ! file_exists( $file ) ) {
		return '';
	}
	ob_start();
	include $file;
	return trim( ob_get_clean() );
}

/**
 * Blokattributen als JSON voor een blokcommentaar.
 *
 * @param array $attrs Attributen.
 */
function zr_attrs( $attrs ) {
	return serialize_block_attributes( $attrs );
}

/**
 * Een korte clip.
 */
function zr_clip_block( $video, $poster, $label, $caption = '', $extra = array() ) {
	$attrs = array_merge(
		zr_media_attrs( array( 'video' => $video, 'poster' => $poster ) ),
		array( 'label' => $label, 'caption' => $caption ),
		$extra
	);
	return '<!-- wp:zr/clip ' . zr_attrs( $attrs ) . ' /-->';
}

/**
 * Paragraaf-blok.
 *
 * @param string $html  Inhoud (mag links bevatten).
 * @param string $class Extra class.
 */
function zr_p( $html, $class = '' ) {
	if ( $class ) {
		return '<!-- wp:paragraph {"className":"' . esc_attr( $class ) . '"} -->' . "\n" . '<p class="' . esc_attr( $class ) . '">' . $html . '</p>' . "\n" . '<!-- /wp:paragraph -->';
	}
	return "<!-- wp:paragraph -->\n<p>" . $html . "</p>\n<!-- /wp:paragraph -->";
}

/**
 * Status zolang informatie niet bevestigd is.
 */
function zr_status( $text ) {
	return zr_p( esc_html( $text ), 'zr-status' );
}

/**
 * Kop-blok.
 */
function zr_h( $text, $level = 2, $class = '' ) {
	$attrs = array();
	if ( 2 !== $level ) {
		$attrs['level'] = $level;
	}
	if ( $class ) {
		$attrs['className'] = $class;
	}
	$json = $attrs ? ' ' . zr_attrs( $attrs ) : '';
	return '<!-- wp:heading' . $json . " -->\n<h" . $level . ' class="wp-block-heading' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '">' . $text . '</h' . $level . ">\n<!-- /wp:heading -->";
}

/**
 * Lijst-blok.
 *
 * @param string[] $items HTML per item.
 */
function zr_list( $items ) {
	$out = "<!-- wp:list -->\n<ul class=\"wp-block-list\">";
	foreach ( $items as $item ) {
		$out .= "<!-- wp:list-item -->\n<li>" . $item . "</li>\n<!-- /wp:list-item -->";
	}
	return $out . "</ul>\n<!-- /wp:list -->";
}

/**
 * Uitklapblok.
 */
function zr_details( $summary, $inner ) {
	return "<!-- wp:details -->\n<details class=\"wp-block-details\"><summary>" . $summary . "</summary>" . $inner . "</details>\n<!-- /wp:details -->";
}

/**
 * Eén rij: titel links, inhoud rechts, met dunne lijn erboven.
 */
function zr_row( $title, $inner ) {
	return '<!-- wp:columns {"className":"zr-row"} -->' . "\n"
		. '<div class="wp-block-columns zr-row"><!-- wp:column {"width":"32%"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:32%">' . zr_h( $title, 3 ) . '</div>' . "\n"
		. '<!-- /wp:column -->' . "\n\n"
		. '<!-- wp:column {"width":"68%"} -->' . "\n"
		. '<div class="wp-block-column" style="flex-basis:68%">' . $inner . '</div>' . "\n"
		. '<!-- /wp:column --></div>' . "\n"
		. '<!-- /wp:columns -->';
}

/**
 * Groep met rijen en een kop.
 */
function zr_rows( $heading, $rows, $intro = '', $kicker = '', $band = 'is-white' ) {
	$inner = ( $kicker ? zr_p( esc_html( $kicker ), 'zr-kicker' ) . "\n\n" : '' ) . zr_h( $heading ) . "\n\n" . ( $intro ? $intro . "\n\n" : '' ) . implode( "\n\n", $rows );
	$class = 'zr-rows zr-band ' . $band;
	return '<!-- wp:group {"align":"wide","className":"' . $class . '","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignwide ' . $class . '">' . $inner . '</div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * Wedstrijdlink-blok.
 */
function zr_event_link( $target, $label, $pending = '', $style = 'button' ) {
	$attrs = array( 'target' => $target, 'label' => $label );
	if ( $pending ) {
		$attrs['pending'] = $pending;
	}
	if ( 'button' !== $style ) {
		$attrs['style'] = $style;
	}
	return '<!-- wp:zr/event-link ' . zr_attrs( $attrs ) . ' /-->';
}

/**
 * Brede foto tot de paginaranden.
 */
function zr_bleed( $name, $alt, $caption = '' ) {
	return zr_image_block( $name, $alt, array( 'align' => 'full', 'className' => 'zr-bleed', 'caption' => $caption ) );
}

/**
 * Introtekst bovenaan een subpagina.
 */
function zr_intro( $lead ) {
	return '<!-- wp:group {"align":"wide","className":"zr-intro","layout":{"type":"default"}} -->' . "\n"
		. '<div class="wp-block-group alignwide zr-intro">' . zr_p( $lead, 'zr-lead' ) . "\n\n" . '<!-- wp:zr/event-info {"show":"dates-location","fontSize":"medium"} /--></div>' . "\n"
		. '<!-- /wp:group -->';
}

/**
 * Lijntekening voor de paginakop, per pagina een andere.
 *
 * @param string $slug Paginaslug.
 */
function zr_page_drawing( $slug ) {
	$s = 'fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"';
	switch ( $slug ) {
		case 'wedstrijd':
			// Een vier van bovenaf, met riemen en de ballenlijnen van de baan.
			$oars = '';
			foreach ( array( 175, 245, 315, 385 ) as $i => $x ) {
				$dir   = 0 === $i % 2 ? -1 : 1;
				$oars .= '<line x1="' . $x . '" y1="150" x2="' . ( $x + 40 ) . '" y2="' . ( 150 + $dir * 105 ) . '"/><path d="M' . ( $x + 34 ) . ' ' . ( 150 + $dir * 92 ) . ' l18 ' . ( $dir * 26 ) . ' l10 -4 l-14 ' . ( -$dir * 26 ) . ' z"/>';
			}
			$buoys = '';
			for ( $x = 20; $x <= 580; $x += 28 ) {
				$buoys .= '<circle cx="' . $x . '" cy="22" r="3"/><circle cx="' . $x . '" cy="278" r="3"/>';
			}
			return '<svg viewBox="0 0 600 300" ' . $s . '><path d="M60 150 Q 300 128 560 150 Q 300 172 60 150 Z"/>' . $oars . '<g opacity=".55">' . $buoys . '</g><path d="M30 110 h40 M20 190 h60 M500 96 h60 M520 206 h50" opacity=".5"/></svg>';
		case 'deelnemers':
			// Twee gekruiste riemen met bladen.
			return '<svg viewBox="0 0 600 300" ' . $s . '><line x1="140" y1="40" x2="460" y2="260"/><line x1="460" y1="40" x2="140" y2="260"/><path d="M400 219 q 52 18 78 48 q -34 8 -66 -14 z"/><path d="M200 219 q -52 18 -78 48 q 34 8 66 -14 z"/><rect x="128" y="30" width="26" height="14" rx="7" transform="rotate(34 141 37)"/><rect x="446" y="30" width="26" height="14" rx="7" transform="rotate(-34 459 37)"/><circle cx="300" cy="150" r="14"/><path d="M70 270 q 30 -12 60 0 t 60 0 M410 270 q 30 -12 60 0 t 60 0" opacity=".5"/></svg>';
		case 'bezoekers':
			// Een fiets op het zandpad, met een vlaggetje.
			return '<svg viewBox="0 0 600 300" ' . $s . '><circle cx="190" cy="200" r="62"/><circle cx="410" cy="200" r="62"/><path d="M190 200 L 270 110 L 380 110 L 410 200 M270 110 L 300 200 L 190 200 M300 200 L 380 110 M260 92 h28 M380 110 L 372 82 h30"/><circle cx="300" cy="200" r="8"/><path d="M372 82 L 372 40 L 410 52 L 372 64" /><path d="M40 270 h520" stroke-dasharray="14 10" opacity=".6"/></svg>';
		case 'locatie':
			// Kompasroos, zoals in het logo.
			$rays = '';
			for ( $a = 0; $a < 360; $a += 22.5 ) {
				$long  = 0 === ( (int) $a ) % 90 ? 130 : ( 0 === ( (int) ( $a * 2 ) ) % 90 ? 95 : 70 );
				$rad   = deg2rad( $a );
				$x     = 300 + sin( $rad ) * $long;
				$y     = 150 - cos( $rad ) * $long;
				$lx    = 300 + sin( $rad + 0.12 ) * 22;
				$ly    = 150 - cos( $rad + 0.12 ) * 22;
				$rx    = 300 + sin( $rad - 0.12 ) * 22;
				$ry    = 150 - cos( $rad - 0.12 ) * 22;
				$rays .= '<path d="M' . round( $lx, 1 ) . ' ' . round( $ly, 1 ) . ' L ' . round( $x, 1 ) . ' ' . round( $y, 1 ) . ' L ' . round( $rx, 1 ) . ' ' . round( $ry, 1 ) . '"/>';
			}
			return '<svg viewBox="0 0 600 300" ' . $s . '><circle cx="300" cy="150" r="110" opacity=".5"/><circle cx="300" cy="150" r="22"/>' . $rays . '<text x="300" y="12" fill="currentColor" stroke="none" text-anchor="middle" font-family="Libre Baskerville, serif" font-size="16">N</text></svg>';
	}
	return '';
}
