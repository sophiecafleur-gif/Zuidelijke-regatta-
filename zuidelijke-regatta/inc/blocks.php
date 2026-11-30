<?php
/**
 * Eigen blokken van het thema. Ze hebben geen bouwstap nodig: de editor-code staat in blocks/editor.js.
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		// Gedeelde scripts. Met 'defer' zodat ze het laden van de pagina niet ophouden.
		wp_register_script(
			'zr-blocks-editor',
			ZR_URI . '/blocks/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-server-side-render', 'wp-i18n', 'wp-data' ),
			ZR_VERSION,
			true
		);
		wp_localize_script(
			'zr-blocks-editor',
			'zrEditor',
			array(
				'media'    => array(
					'heroDesktop'       => zr_media_url( 'hero-desktop.mp4' ),
					'heroMobile'        => zr_media_url( 'hero-mobile.mp4' ),
					'heroPosterDesktop' => zr_media_url( 'hero-poster-desktop.jpg' ),
					'heroPosterMobile'  => zr_media_url( 'hero-poster-mobile.jpg' ),
				),
				'settings' => admin_url( 'admin.php?page=zuidelijke-regatta' ),
			)
		);
		wp_register_script( 'zr-media', ZR_URI . '/assets/js/media.js', array(), ZR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_register_script( 'zr-countdown', ZR_URI . '/assets/js/countdown.js', array(), ZR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_register_script( 'zr-effects', ZR_URI . '/assets/js/effects.js', array(), ZR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_register_script( 'zr-game', ZR_URI . '/assets/js/game.js', array(), ZR_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );

		foreach ( array( 'hero', 'clip', 'countdown', 'game', 'event-info', 'event-link', 'announcement', 'course-map' ) as $block ) {
			register_block_type( ZR_DIR . '/blocks/' . $block );
		}
	},
	9
);

/**
 * SVG-iconen voor de pauze-/afspeelknop.
 */
function zr_toggle_button( $label_pause = 'Pauzeer de video', $extra_class = '' ) {
	return '<button type="button" class="zr-media-toggle ' . esc_attr( $extra_class ) . '" aria-label="' . esc_attr( $label_pause ) . '" data-label-pause="' . esc_attr( $label_pause ) . '" data-label-play="' . esc_attr( str_replace( 'Pauzeer', 'Speel', $label_pause ) . ' af' ) . '" hidden>'
		. '<svg class="zr-icon-pause" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><rect x="5" y="4" width="4.5" height="16"/><rect x="14.5" y="4" width="4.5" height="16"/></svg>'
		. '<svg class="zr-icon-play" viewBox="0 0 24 24" width="22" height="22" aria-hidden="true" focusable="false"><path d="M7 4.5v15l12.5-7.5z"/></svg>'
		. '</button>';
}

/**
 * Bepaalt de status van de countdown. Dezelfde logica staat in assets/js/countdown.js.
 *
 * @return array
 */
function zr_countdown_state( DateTimeImmutable $now ) {
	$e     = zr_event();
	$today = $now->format( 'Y-m-d' );
	$ms    = $now->getTimestamp() * 1000;

	$day_diff = function ( $a, $b ) {
		$da = new DateTimeImmutable( $a, new DateTimeZone( 'UTC' ) );
		$db = new DateTimeImmutable( $b, new DateTimeZone( 'UTC' ) );
		return (int) round( ( $db->getTimestamp() - $da->getTimestamp() ) / 86400 );
	};

	$program = $e['timeteam_url'] ? $e['timeteam_url'] : $e['results_url'];
	$state   = array( 'link' => $program );

	if ( $today < $e['start_date'] ) {
		$state['phase'] = 'before';
		if ( $e['has_time'] ) {
			$state['clock'] = zr_split_ms( max( 0, $e['start_ms'] - $ms ) );
		} else {
			$state['days'] = max( 1, $day_diff( $today, $e['start_date'] ) );
		}
	} elseif ( $today === $e['start_date'] && ( ! $e['has_time'] || $ms < $e['start_ms'] ) ) {
		$state['phase'] = 'today';
		if ( $e['has_time'] ) {
			$state['clock'] = zr_split_ms( max( 0, $e['start_ms'] - $ms ) );
		}
	} elseif ( $today <= $e['end_date'] ) {
		$state['phase'] = 'live';
		$state['day']   = $day_diff( $e['start_date'], $today ) + 1;
	} else {
		$state['phase'] = 'after';
		$state['link']  = $e['results_url'] ? $e['results_url'] : $e['timeteam_url'];
	}
	return $state;
}

/**
 * Milliseconden opdelen in dagen/uren/minuten/seconden.
 */
function zr_split_ms( $ms ) {
	$s = (int) floor( $ms / 1000 );
	return array(
		'd' => intdiv( $s, 86400 ),
		'h' => intdiv( $s % 86400, 3600 ),
		'm' => intdiv( $s % 3600, 60 ),
		's' => $s % 60,
	);
}
