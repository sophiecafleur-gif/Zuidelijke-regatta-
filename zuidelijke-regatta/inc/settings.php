<?php
/**
 * Eén gedeelde plek voor de wedstrijdgegevens: Dashboard → Zuidelijke Regatta.
 * De openingsvideo, countdown, knoppen naar Time-Team en de route lezen allemaal deze instellingen.
 *
 * @package zuidelijke-regatta
 */

defined( 'ABSPATH' ) || exit;

const ZR_OPTION   = 'zr_settings';
const ZR_TIMEZONE = 'Europe/Amsterdam';

/**
 * Standaardwaarden.
 */
function zr_default_settings() {
	return array(
		'start_date'        => '2027-05-01',
		'end_date'          => '2027-05-02',
		'start_time'        => '',
		'location_name'     => 'Watersportbaan Tilburg',
		'address'           => 'Beekse Bergen 5, 5081 NJ Hilvarenbeek',
		'route_url'         => '',
		'timeteam_url'      => '',
		'results_url'       => '',
		'show_countdown'    => 1,
		'show_game'         => 1,
		'announcement'      => '',
		'announcement_url'  => '',
		'show_announcement' => 0,
	);
}

/**
 * Alle instellingen (met standaardwaarden aangevuld).
 */
function zr_settings() {
	$saved = get_option( ZR_OPTION, array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), zr_default_settings() );
}

/**
 * Eén instelling.
 *
 * @param string $key Sleutel.
 */
function zr_setting( $key ) {
	$s = zr_settings();
	return isset( $s[ $key ] ) ? $s[ $key ] : '';
}

/**
 * Het huidige moment. Beheerders kunnen met ?zr_now=2027-05-01T09:30 een ander moment bekijken
 * om de countdown te controleren (alleen zichtbaar voor ingelogde redacteuren).
 */
function zr_now() {
	$tz = new DateTimeZone( ZR_TIMEZONE );
	if ( isset( $_GET['zr_now'] ) && is_user_logged_in() && current_user_can( 'edit_pages' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		try {
			return new DateTimeImmutable( sanitize_text_field( wp_unslash( $_GET['zr_now'] ) ), $tz ); // phpcs:ignore WordPress.Security.NonceVerification
		} catch ( Exception $e ) { // phpcs:ignore Generic.CodeAnalysis.EmptyStatement
			// Ongeldige datum: val terug op nu.
		}
	}
	return new DateTimeImmutable( 'now', $tz );
}

/**
 * Afgeleide wedstrijdgegevens voor blokken en scripts.
 */
function zr_event() {
	$s  = zr_settings();
	$tz = new DateTimeZone( ZR_TIMEZONE );

	$start_date = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $s['start_date'] ) ? $s['start_date'] : '2027-05-01';
	$end_date   = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $s['end_date'] ) ? $s['end_date'] : $start_date;
	if ( $end_date < $start_date ) {
		$end_date = $start_date;
	}
	$has_time = (bool) preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $s['start_time'] );
	$start    = new DateTimeImmutable( $start_date . ' ' . ( $has_time ? $s['start_time'] : '00:00' ), $tz );

	$route = $s['route_url'];
	if ( ! $route && $s['address'] ) {
		$route = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode( $s['address'] );
	}

	return array(
		'start_date'        => $start_date,
		'end_date'          => $end_date,
		'start_time'        => $has_time ? $s['start_time'] : '',
		'has_time'          => $has_time,
		'start_ms'          => $start->getTimestamp() * 1000,
		'year'              => substr( $start_date, 0, 4 ),
		'location_name'     => $s['location_name'],
		'address'           => $s['address'],
		'route_url'         => $route,
		'timeteam_url'      => $s['timeteam_url'],
		'results_url'       => $s['results_url'],
		'show_countdown'    => (bool) $s['show_countdown'],
		'show_game'         => (bool) $s['show_game'],
		'announcement'      => $s['announcement'],
		'announcement_url'  => $s['announcement_url'],
		'show_announcement' => (bool) $s['show_announcement'] && '' !== trim( $s['announcement'] ),
	);
}

/**
 * Nederlandse datumweergave, bijv. "1 & 2 mei 2027" of "30 april & 1 mei 2027".
 */
function zr_format_dates() {
	$e      = zr_event();
	$months = array( '', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' );
	list( $y1, $m1, $d1 ) = array_map( 'intval', explode( '-', $e['start_date'] ) );
	list( $y2, $m2, $d2 ) = array_map( 'intval', explode( '-', $e['end_date'] ) );

	if ( $e['start_date'] === $e['end_date'] ) {
		return sprintf( '%d %s %d', $d1, $months[ $m1 ], $y1 );
	}
	$joiner = ( 1 === ( $d2 - $d1 ) && $m1 === $m2 ) ? ' & ' : ' – ';
	if ( $m1 === $m2 && $y1 === $y2 ) {
		return sprintf( '%d%s%d %s %d', $d1, $joiner, $d2, $months[ $m1 ], $y1 );
	}
	if ( $y1 === $y2 ) {
		return sprintf( '%d %s%s%d %s %d', $d1, $months[ $m1 ], ' & ' === $joiner ? ' & ' : ' – ', $d2, $months[ $m2 ], $y1 );
	}
	return sprintf( '%d %s %d – %d %s %d', $d1, $months[ $m1 ], $y1, $d2, $months[ $m2 ], $y2 );
}

/* -------------------------------------------------------------------------
 * Beheerpagina
 * ---------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_menu_page(
			'Zuidelijke Regatta',
			'Zuidelijke Regatta',
			'edit_pages',
			'zuidelijke-regatta',
			'zr_render_settings_page',
			'dashicons-flag',
			3
		);
	}
);

// Redacteuren (niet alleen beheerders) mogen de wedstrijdgegevens opslaan.
add_filter(
	'option_page_capability_zr_settings_group',
	function () {
		return 'edit_pages';
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'zr_settings_group',
			ZR_OPTION,
			array(
				'type'              => 'object',
				'sanitize_callback' => 'zr_sanitize_settings',
				'default'           => zr_default_settings(),
			)
		);
	}
);

/**
 * Opschonen van de invoer.
 *
 * @param array $in Invoer.
 */
function zr_sanitize_settings( $in ) {
	$d   = zr_default_settings();
	$out = array();
	$in  = is_array( $in ) ? $in : array();

	foreach ( array( 'start_date', 'end_date' ) as $k ) {
		$v         = isset( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '';
		$out[ $k ] = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $v ) ? $v : $d[ $k ];
	}
	if ( $out['end_date'] < $out['start_date'] ) {
		$out['end_date'] = $out['start_date'];
		add_settings_error( ZR_OPTION, 'zr_end', 'De einddatum lag vóór de startdatum en is gelijkgezet aan de startdatum.', 'warning' );
	}
	$t                 = isset( $in['start_time'] ) ? trim( sanitize_text_field( $in['start_time'] ) ) : '';
	$out['start_time'] = preg_match( '/^([01]\d|2[0-3]):[0-5]\d$/', $t ) ? $t : '';
	if ( '' !== $t && '' === $out['start_time'] ) {
		add_settings_error( ZR_OPTION, 'zr_time', 'De starttijd is niet herkend. Gebruik het formaat 09:00.', 'warning' );
	}

	foreach ( array( 'location_name', 'address', 'announcement' ) as $k ) {
		$out[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '';
	}
	foreach ( array( 'route_url', 'timeteam_url', 'results_url', 'announcement_url' ) as $k ) {
		$out[ $k ] = isset( $in[ $k ] ) ? esc_url_raw( trim( $in[ $k ] ), array( 'http', 'https' ) ) : '';
	}
	foreach ( array( 'show_countdown', 'show_game', 'show_announcement' ) as $k ) {
		$out[ $k ] = empty( $in[ $k ] ) ? 0 : 1;
	}
	return $out;
}

/**
 * Hulpfuncties voor velden.
 */
function zr_field_text( $key, $label, $help = '', $type = 'text', $attrs = '' ) {
	$s = zr_settings();
	printf(
		'<tr><th scope="row"><label for="zr-%1$s">%2$s</label></th><td><input type="%3$s" id="zr-%1$s" name="%4$s[%1$s]" value="%5$s" class="regular-text" %6$s>%7$s</td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( $type ),
		esc_attr( ZR_OPTION ),
		esc_attr( $s[ $key ] ),
		$attrs, // phpcs:ignore WordPress.Security.EscapeOutput
		$help ? '<p class="description">' . wp_kses_post( $help ) . '</p>' : ''
	);
}

function zr_field_check( $key, $label, $help = '' ) {
	$s = zr_settings();
	printf(
		'<tr><th scope="row">%2$s</th><td><label><input type="checkbox" name="%3$s[%1$s]" value="1" %4$s> %5$s</label></td></tr>',
		esc_attr( $key ),
		esc_html( $label ),
		esc_attr( ZR_OPTION ),
		checked( 1, (int) $s[ $key ], false ),
		wp_kses_post( $help )
	);
}

/**
 * De pagina zelf.
 */
function zr_render_settings_page() {
	if ( ! current_user_can( 'edit_pages' ) ) {
		return;
	}
	$e     = zr_event();
	$home  = home_url( '/' );
	$setup = get_option( 'zr_setup_done' );
	?>
	<div class="wrap zr-admin">
		<h1>Zuidelijke Regatta</h1>
		<p style="max-width:52rem">Hier staan de gegevens die op meerdere plekken op de site terugkomen: de wedstrijddatum en starttijd (openingsvideo, countdown en footer), de locatie, de Time-Team-link en de zichtbaarheid van de countdown en het roeispel. Teksten, foto's en video's pas je aan op de pagina's zelf via <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=page' ) ); ?>">Pagina's</a>.</p>

		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'zr_settings_group' ); ?>

			<h2 class="title">Wedstrijd</h2>
			<table class="form-table" role="presentation">
				<?php
				zr_field_text( 'start_date', 'Eerste wedstrijddag', 'De countdown telt af naar deze dag (tijdzone Europe/Amsterdam).', 'date' );
				zr_field_text( 'end_date', 'Laatste wedstrijddag', 'Na deze dag toont de countdown “verreden” en de uitslagen.', 'date' );
				zr_field_text( 'start_time', 'Officiële starttijd eerste race', 'Laat leeg zolang de starttijd niet officieel is. Leeg = de countdown toont alleen dagen. Ingevuld (bijv. <code>09:00</code>) = dagen, uren, minuten en seconden.', 'text', 'placeholder="09:00" pattern="([01][0-9]|2[0-3]):[0-5][0-9]" style="width:7rem"' );
				zr_field_text( 'location_name', 'Locatie', 'Komt onder de titel op de homepage.' );
				zr_field_text( 'address', 'Navigatieadres', 'Gebruikt voor de routeknop.' );
				zr_field_text( 'route_url', 'Eigen routelink (optioneel)', 'Laat leeg om automatisch een Google Maps-route naar het navigatieadres te maken.', 'url' );
				?>
			</table>

			<h2 class="title">Programma &amp; uitslagen</h2>
			<table class="form-table" role="presentation">
				<?php
				zr_field_text( 'timeteam_url', 'Time-Team: programma &amp; loting', 'Plak hier de officiële editiepagina op Time-Team zodra die online staat, bijv. <code>https://regatta.time-team.nl/zuidelijke-regatta/2027/</code>. Pas dan verschijnt de knop “Programma &amp; uitslagen” op de homepage en de pagina’s.', 'url', 'placeholder="https://regatta.time-team.nl/…"' );
				zr_field_text( 'results_url', 'Uitslagen (optioneel)', 'Alleen invullen als de uitslagen op een andere pagina staan dan het programma. Deze link blijft na het weekend staan.', 'url' );
				?>
			</table>

			<h2 class="title">Homepage</h2>
			<table class="form-table" role="presentation">
				<?php
				zr_field_check( 'show_countdown', 'Countdown', 'Toon de countdown “Aftellen naar de start” onder de openingsvideo' );
				zr_field_check( 'show_game', 'Roeispel', 'Toon het roeispel “Sprint naar de finish”. De plaats van het spel wijzig je door het blok op de homepage te verslepen.' );
				?>
			</table>

			<h2 class="title">Wedstrijdmededeling</h2>
			<table class="form-table" role="presentation">
				<?php
				zr_field_text( 'announcement', 'Mededeling', 'Korte regel bovenaan elke pagina, bijv. “Door harde wind start het programma een uur later.”', 'text', 'class="large-text"' );
				zr_field_text( 'announcement_url', 'Link bij mededeling (optioneel)', '', 'url' );
				zr_field_check( 'show_announcement', 'Tonen', 'Mededeling bovenaan de site tonen' );
				?>
			</table>

			<?php submit_button( 'Opslaan' ); ?>
		</form>

		<hr>
		<h2>Countdown controleren</h2>
		<p>Bekijk de homepage alsof het een ander moment is (alleen zichtbaar voor jou als ingelogde redacteur):</p>
		<ul style="list-style:disc;padding-left:1.5rem">
			<?php
			$checks = array(
				'Nu'                              => '',
				'Een week voor de wedstrijd'      => gmdate( 'Y-m-d', strtotime( $e['start_date'] . ' -7 days' ) ) . 'T12:00',
				'Eerste wedstrijddag, 07:30'      => $e['start_date'] . 'T07:30',
				'Eerste wedstrijddag, 14:00'      => $e['start_date'] . 'T14:00',
				'Laatste wedstrijddag, 12:00'     => $e['end_date'] . 'T12:00',
				'De dag na de wedstrijd'          => gmdate( 'Y-m-d', strtotime( $e['end_date'] . ' +1 day' ) ) . 'T12:00',
			);
			foreach ( $checks as $label => $when ) {
				$url = $when ? add_query_arg( 'zr_now', $when, $home ) : $home;
				printf( '<li><a href="%s" target="_blank" rel="noopener">%s</a></li>', esc_url( $url . '#praktisch' ), esc_html( $label ) );
			}
			?>
		</ul>

		<?php if ( current_user_can( 'edit_theme_options' ) ) : ?>
			<hr>
			<h2>Pagina's, menu en media installeren</h2>
			<?php if ( $setup ) : ?>
				<p><strong>Al uitgevoerd op <?php echo esc_html( wp_date( 'j F Y \o\m H:i', (int) $setup ) ); ?>.</strong> Opnieuw uitvoeren maakt alleen ontbrekende pagina's en media aan; bestaande pagina's blijven ongewijzigd, tenzij je hieronder kiest voor overschrijven.</p>
			<?php else : ?>
				<p>Maakt in één keer de vijf pagina's (Home, Wedstrijd, Deelnemers, Bezoekers, Locatie &amp; bereikbaarheid) met alle teksten aan, zet de video's en foto's in de Mediabibliotheek, maakt het hoofdmenu en stelt Home in als voorpagina.</p>
			<?php endif; ?>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="zr_setup">
				<?php wp_nonce_field( 'zr_setup' ); ?>
				<?php if ( $setup ) : ?>
					<p><label><input type="checkbox" name="zr_overwrite" value="1"> Bestaande pagina's overschrijven met de standaardinhoud (wijzigingen gaan verloren; WordPress bewaart wel een revisie)</label></p>
				<?php endif; ?>
				<?php submit_button( $setup ? 'Opnieuw uitvoeren' : "Pagina's, menu en media installeren", $setup ? 'secondary' : 'primary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Snelkoppeling in de adminbalk.
 */
add_action(
	'admin_bar_menu',
	function ( $bar ) {
		if ( current_user_can( 'edit_pages' ) ) {
			$bar->add_node(
				array(
					'id'    => 'zr-settings',
					'title' => '<span class="ab-icon dashicons dashicons-flag" style="top:2px"></span>Regatta-instellingen',
					'href'  => admin_url( 'admin.php?page=zuidelijke-regatta' ),
				)
			);
		}
	},
	80
);

/**
 * Eerste wedstrijddag kort, bijv. "1 mei".
 */
function zr_format_dates_first() {
	$e      = zr_event();
	$months = array( '', 'januari', 'februari', 'maart', 'april', 'mei', 'juni', 'juli', 'augustus', 'september', 'oktober', 'november', 'december' );
	list( , $m, $d ) = array_map( 'intval', explode( '-', $e['start_date'] ) );
	return $d . ' ' . $months[ $m ];
}
