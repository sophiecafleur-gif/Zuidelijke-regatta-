<?php
/**
 * Wedstrijdmededeling bovenaan de site.
 */
defined( 'ABSPATH' ) || exit;

$e = zr_event();
if ( ! $e['show_announcement'] ) {
	return;
}
$text = esc_html( $e['announcement'] );
if ( $e['announcement_url'] ) {
	$text .= ' <a href="' . esc_url( $e['announcement_url'] ) . '">Lees meer</a>';
}
printf(
	'<div %s><p><strong>Mededeling</strong> %s</p></div>',
	get_block_wrapper_attributes( array( 'class' => 'zr-announcement', 'role' => 'status' ) ), // phpcs:ignore
	$text // phpcs:ignore
);
