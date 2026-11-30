<?php
/**
 * Wedstrijdgegevens uit de instellingen.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$e = zr_event();
switch ( $attributes['show'] ) {
	case 'dates':
		$text = zr_format_dates();
		break;
	case 'location':
		$text = $e['location_name'];
		break;
	case 'address':
		$text = $e['address'];
		break;
	case 'starttime':
		$text = $e['has_time'] ? 'Eerste race ' . zr_format_dates_first() . ' om ' . $e['start_time'] : 'De starttijd van de eerste race volgt';
		break;
	default:
		$text = trim( zr_format_dates() . ( $e['location_name'] ? ' · ' . $e['location_name'] : '' ) );
}
if ( '' === $text ) {
	return;
}
printf(
	'<p %s>%s%s</p>',
	get_block_wrapper_attributes( array( 'class' => 'zr-event-info', 'data-zr-info' => $attributes['show'], 'data-zr-prefix' => $attributes['prefix'] ) ), // phpcs:ignore
	$attributes['prefix'] ? '<span class="zr-event-info__prefix">' . esc_html( $attributes['prefix'] ) . '</span> ' : '',
	esc_html( $text )
);
