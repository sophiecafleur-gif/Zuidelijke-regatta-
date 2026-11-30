<?php
/**
 * Link uit de instellingen, met statustekst zolang hij nog niet bekend is.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$e = zr_event();
switch ( $attributes['target'] ) {
	case 'results':
		$url = $e['results_url'] ? $e['results_url'] : $e['timeteam_url'];
		break;
	case 'route':
		$url = $e['route_url'];
		break;
	default:
		$url = $e['timeteam_url'];
}
$external = $url && wp_parse_url( $url, PHP_URL_HOST ) !== wp_parse_url( home_url(), PHP_URL_HOST );

// De data-attributen laten de statische versie van de site dezelfde link uit instellingen.js invullen.
$data = array(
	'data-zr-link'    => $attributes['target'],
	'data-zr-label'   => $attributes['label'],
	'data-zr-pending' => $attributes['pending'],
	'data-zr-style'   => $attributes['style'],
);

if ( $url ) {
	$class = 'button' === $attributes['style'] ? 'wp-element-button zr-button' : 'zr-arrowlink';
	printf(
		'<p %s><a class="%s" href="%s"%s>%s</a></p>',
		get_block_wrapper_attributes( array( 'class' => 'zr-event-link' ) + $data ), // phpcs:ignore
		esc_attr( $class ),
		esc_url( $url ),
		$external ? ' rel="noopener"' : '',
		esc_html( $attributes['label'] )
	);
} elseif ( $attributes['pending'] ) {
	printf(
		'<p %s>%s</p>',
		get_block_wrapper_attributes( array( 'class' => 'zr-event-link zr-status' ) + $data ), // phpcs:ignore
		esc_html( $attributes['pending'] )
	);
} else {
	printf( '<p %s hidden></p>', get_block_wrapper_attributes( array( 'class' => 'zr-event-link' ) + $data ) ); // phpcs:ignore
}
