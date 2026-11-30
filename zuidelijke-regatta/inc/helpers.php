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
