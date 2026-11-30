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

if ( $url ) {
	$class = 'button' === $attributes['style'] ? 'wp-element-button zr-button' : 'zr-arrowlink';
	printf(
		'<p %s><a class="%s" href="%s"%s>%s</a></p>',
		get_block_wrapper_attributes( array( 'class' => 'zr-event-link' ) ), // phpcs:ignore
		esc_attr( $class ),
		esc_url( $url ),
		$external ? ' rel="noopener"' : '',
		esc_html( $attributes['label'] )
	);
} elseif ( $attributes['pending'] ) {
	printf(
		'<p %s>%s</p>',
		get_block_wrapper_attributes( array( 'class' => 'zr-event-link zr-status' ) ), // phpcs:ignore
		esc_html( $attributes['pending'] )
	);
}
