<?php
/**
 * Zuidelijke Regatta — thema-functies.
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

define( 'ZR_VERSION', '1.0.0' );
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
