<?php
/**
 * Zuidelijke Regatta — thema-functies.
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

define( 'ZR_VERSION', '1.1.0' );
define( 'ZR_DIR', get_template_directory() );
define( 'ZR_URI', get_template_directory_uri() );

require_once ZR_DIR . '/inc/settings.php';
require_once ZR_DIR . '/inc/helpers.php';
require_once ZR_DIR . '/inc/blocks.php';
require_once ZR_DIR . '/inc/setup.php';

/**
 * Thema-ondersteuning.
 */
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'wp-block-styles' );
		add_theme_support( 'responsive-embeds' );
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/site.css' );
		add_theme_support( 'custom-logo', array( 'flex-width' => true, 'flex-height' => true ) );
		remove_theme_support( 'core-block-patterns' );
	}
);

/**
 * Stijlen op de site.
 */
add_action(
	'wp_enqueue_scripts',
	function () {
		wp_enqueue_style( 'zr-site', ZR_URI . '/assets/css/site.css', array(), ZR_VERSION );
		wp_enqueue_script( 'zr-effects' );
	}
);

/**
 * Body-class zodat de header over de video kan liggen als de pagina met de openingsvideo begint.
 */
add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post && has_block( 'zr/hero', $post ) ) {
				$classes[] = 'zr-has-hero';
			}
		}
		return $classes;
	}
);

/**
 * Patrooncategorie.
 */
add_action(
	'init',
	function () {
		register_block_pattern_category( 'zuidelijke-regatta', array( 'label' => 'Zuidelijke Regatta' ) );
		register_block_pattern_category( 'zuidelijke-regatta-paginas', array( 'label' => "Zuidelijke Regatta – complete pagina's" ) );
	}
);

/**
 * Preload van het stilstaande startbeeld op pagina's met de openingsvideo (snellere eerste weergave).
 */
add_action(
	'wp_head',
	function () {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_queried_object();
		if ( ! ( $post instanceof WP_Post ) || ! has_block( 'zr/hero', $post ) ) {
			return;
		}
		$blocks = parse_blocks( $post->post_content );
		foreach ( $blocks as $block ) {
			if ( 'zr/hero' === $block['blockName'] ) {
				$a       = $block['attrs'];
				$desktop = ! empty( $a['posterDesktop'] ) ? $a['posterDesktop'] : zr_media_url( 'hero-poster-desktop.jpg' );
				$mobile  = ! empty( $a['posterMobile'] ) ? $a['posterMobile'] : zr_media_url( 'hero-poster-mobile.jpg' );
				printf( '<link rel="preload" as="image" href="%s" media="(min-width: 701px)" fetchpriority="high">' . "\n", esc_url( $desktop ) );
				printf( '<link rel="preload" as="image" href="%s" media="(max-width: 700px)" fetchpriority="high">' . "\n", esc_url( $mobile ) );
				break;
			}
		}
	},
	2
);

/**
 * Toon het meegeleverde logo als er (nog) geen sitelogo is gekozen.
 */
add_filter(
	'render_block_core/site-logo',
	function ( $html, $block ) {
		if ( '' !== trim( $html ) ) {
			return $html;
		}
		$width = ! empty( $block['attrs']['width'] ) ? (int) $block['attrs']['width'] : 220;
		return sprintf(
			'<div class="wp-block-site-logo"><a href="%s" class="custom-logo-link" rel="home"><img class="custom-logo" src="%s" alt="Zuidelijke Regatta" width="%d" height="%d" loading="lazy" decoding="async"></a></div>',
			esc_url( home_url( '/' ) ),
			esc_url( zr_media_url( 'logo-zuidelijke-regatta.png' ) ),
			$width,
			(int) round( $width * 590 / 900 )
		);
	},
	10,
	2
);

/**
 * Pictogram in het browsertabblad zolang er geen sitepictogram is ingesteld.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" sizes="512x512">' . "\n", esc_url( zr_media_url( 'icon-zuidelijke-regatta.png' ) ) );
		}
	},
	99
);

/**
 * Clips per subpagina: beeldvullend achter de grote titel in de paginakop.
 */
function zr_page_clip( $slug ) {
	$clips = array(
		'wedstrijd'  => array( 'clip-wedstrijd.mp4', 'clip-wedstrijd.jpg', '50% 40%', 'Twee dagen <em>boord aan boord</em>' ),
		'deelnemers' => array( 'clip-deelnemers.mp4', 'clip-deelnemers.jpg', '50% 45%', 'Alles voor <em>roeiers, stuurtjes</em> en coaches' ),
		'bezoekers'  => array( 'clip-publiek.mp4', 'clip-publiek.jpg', '50% 50%', 'Langs de kant, <em>midden in de race</em>' ),
		'locatie'    => array( 'hero-desktop.mp4', 'IMG_8894.jpg', '50% 55%', 'Zo vind je <em>de Watersportbaan</em>' ),
	);
	return isset( $clips[ $slug ] ) ? $clips[ $slug ] : null;
}

add_filter(
	'body_class',
	function ( $classes ) {
		if ( is_page() && ! is_front_page() ) {
			$post = get_queried_object();
			if ( $post instanceof WP_Post && zr_page_clip( $post->post_name ) ) {
				$classes[] = 'zr-has-hero';
				$classes[] = 'zr-has-pagehero';
			}
		}
		return $classes;
	}
);

add_filter(
	'render_block_core/post-title',
	function ( $html ) {
		if ( ! is_page() || is_front_page() ) {
			return $html;
		}
		$post = get_queried_object();
		$clip = $post instanceof WP_Post ? zr_page_clip( $post->post_name ) : null;
		if ( ! $clip ) {
			return $html;
		}
		$media = sprintf(
			'<div class="zr-pagehero__media" aria-hidden="true"><img src="%1$s" alt="" style="object-position:%3$s" fetchpriority="high"><video muted playsinline loop preload="none" disablepictureinpicture tabindex="-1" data-src="%2$s" style="object-position:%3$s"></video><span class="zr-pagehero__shade"></span></div>',
			esc_url( zr_media_url( $clip[1] ) ),
			esc_url( zr_media_url( $clip[0] ) ),
			esc_attr( $clip[2] )
		);
		$headline = wp_kses( $clip[3], array( 'em' => array() ) );
		return $media . sprintf(
			'<div class="zr-pagehero__inner"><div class="zr-pagehero__text"><p class="zr-pagehero__label">%1$s</p><h1 class="zr-pagehero__title">%2$s</h1></div><p class="zr-pagehero__meta zr-event-info" data-zr-info="dates-location" data-zr-prefix="">%3$s</p></div>',
			esc_html( get_the_title( $post ) ),
			$headline,
			esc_html( zr_format_dates() . ' · ' . zr_event()['location_name'] )
		);
	}
);
