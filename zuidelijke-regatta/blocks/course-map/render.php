<?php
/**
 * Getekende kaart van de baan. De punten zijn knoppen; klikken toont de uitleg ernaast.
 * Schematisch en niet op schaal.
 */
defined( 'ABSPATH' ) || exit;

$e      = zr_event();
$points = array(
	array( 'start', 7, 46, 'Start', 'Hier vertrekken de races: twee kilometer recht vooruit tot de finish. Bij time-trials en knock-outraces is de afstand korter.' ),
	array( 'half', 40, 46, 'Halverwege', 'Na duizend meter weet je meestal wie er meedoet om de winst. Fiets mee over het zandpad en moedig je ploeg aan.' ),
	array( 'finish', 73, 46, 'Finish', 'De finish ligt bij T.S.R. Vidar. Hier zie je de eindsprint en komen de uitslagen binnen.' ),
	array( 'vidar', 77, 64, 'T.S.R. Vidar en vertrekvlot', 'Botenhuis van Vidar en het wedstrijdcentrum. Ploegen varen alleen af vanaf het vertrekvlot aan de wal bij Vidar.' . ( $e['address'] ? ' Navigatieadres: ' . $e['address'] . '.' : '' ) ),
	array( 'erevlot', 67, 70, 'Erevlot', 'Gewonnen? Dan vaar je eerst naar het erevlot en haal je je blik op.' ),
	array( 'noorder', 81, 15, 'Noorderkanaal en aankomstvlot', 'Na de finish varen ploegen het Noorderkanaal in, met de boei aan bakboord. Aanmeren gebeurt aan het aankomstvlot voor de wal bij TOR.' ),
	array( 'zandpad', 28, 72, 'Zandpad', 'Langs de baan loopt het zandpad. Hier fietsen coaches en supporters mee met hun ploeg. Parkeren op het zandpad is verboden.' ),
	array( 'parkeren', 55, 91, 'Parkeren', 'De parkeerregeling voor 2027 volgt. Parkeer nooit op het zandpad langs het Wilhelminakanaal.' ),
	array( 'bus', 93, 91, 'Bushalte Safaripark', 'Vanaf station Tilburg met de bus richting Hilvarenbeek en Reusel; uitstappen bij halte Safaripark (in 2026 was dat lijn 143).' ),
);
$uid     = 'zr-map-' . wp_unique_id();
$wrapper = get_block_wrapper_attributes( array( 'class' => 'zr-map', 'data-zr-map' => '' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-map__canvas">
		<svg class="zr-map__svg" viewBox="0 0 1000 460" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Schematische kaart van het Wilhelminakanaal bij de Watersportbaan Tilburg">
			<defs>
				<pattern id="<?php echo esc_attr( $uid ); ?>-trees" width="70" height="56" patternUnits="userSpaceOnUse">
					<circle cx="16" cy="18" r="15" fill="#5d8a55"/><circle cx="50" cy="38" r="13" fill="#4a7746"/><circle cx="40" cy="12" r="9" fill="#6f9a62"/>
				</pattern>
			</defs>
			<rect width="1000" height="460" fill="#e7dcbc"/>
			<rect x="0" y="40" width="1000" height="100" fill="url(#<?php echo esc_attr( $uid ); ?>-trees)" opacity=".55"/>
			<rect x="0" y="286" width="700" height="70" fill="url(#<?php echo esc_attr( $uid ); ?>-trees)" opacity=".55"/>
			<!-- Noorderkanaal -->
			<path d="M770 170 C 790 120, 800 70, 820 0 L 880 0 C 860 70, 845 120, 830 170 Z" fill="#00301b"/>
			<!-- Wilhelminakanaal -->
			<rect x="0" y="170" width="1000" height="96" fill="#004225"/>
			<g stroke="#f2ebdd" stroke-opacity=".35" stroke-width="2" stroke-dasharray="2 14">
				<line x1="60" y1="194" x2="730" y2="194"/><line x1="60" y1="218" x2="730" y2="218"/><line x1="60" y1="242" x2="730" y2="242"/>
			</g>
			<g fill="#daa520">
				<?php for ( $x = 60; $x <= 730; $x += 28 ) : ?><circle cx="<?php echo (int) $x; ?>" cy="194" r="2.6"/><circle cx="<?php echo (int) $x; ?>" cy="218" r="2.6"/><circle cx="<?php echo (int) $x; ?>" cy="242" r="2.6"/><?php endfor; ?>
			</g>
			<!-- Start en finish -->
			<line x1="62" y1="172" x2="62" y2="264" stroke="#f2ebdd" stroke-width="4"/>
			<g><?php for ( $i = 0; $i < 12; $i++ ) : ?><rect x="726" y="<?php echo 172 + $i * 8; ?>" width="8" height="8" fill="<?php echo $i % 2 ? '#191919' : '#f2ebdd'; ?>"/><?php endfor; ?></g>
			<rect x="738" y="276" width="22" height="34" fill="#f2ebdd" stroke="#004225" stroke-width="3"/>
			<!-- Vidar, vlotten -->
			<rect x="800" y="300" width="96" height="54" fill="#004225"/>
			<text x="848" y="333" text-anchor="middle" fill="#f2ebdd" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="20">VIDAR</text>
			<rect x="800" y="268" width="70" height="8" fill="#f2ebdd"/>
			<rect x="650" y="268" width="50" height="8" fill="#daa520"/>
			<rect x="830" y="160" width="40" height="8" fill="#f2ebdd"/>
			<!-- Ophaalbrug -->
			<rect x="930" y="156" width="14" height="124" fill="#7d1f2a"/>
			<!-- Zandpad -->
			<line x1="0" y1="276" x2="760" y2="276" stroke="#b08d4a" stroke-width="5" stroke-dasharray="14 8"/>
			<!-- Wegen -->
			<path d="M0 410 L1000 410" stroke="#f2ebdd" stroke-width="16"/>
			<text x="560" y="236" text-anchor="middle" fill="#f2ebdd" fill-opacity=".55" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="26" letter-spacing="6">WILHELMINAKANAAL</text>
			<text x="62" y="158" text-anchor="middle" fill="#004225" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="18">2000 M</text>
		</svg>
		<?php foreach ( $points as $i => $p ) : ?>
			<button type="button" class="zr-map__pin<?php echo 0 === $i ? ' is-active' : ''; ?>" style="left:<?php echo (float) $p[1]; ?>%;top:<?php echo (float) $p[2]; ?>%" aria-controls="<?php echo esc_attr( $uid ); ?>-info" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-title="<?php echo esc_attr( $p[3] ); ?>" data-text="<?php echo esc_attr( $p[4] ); ?>">
				<span class="zr-map__num"><?php echo (int) ( $i + 1 ); ?></span><span class="screen-reader-text"><?php echo esc_html( $p[3] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<div class="zr-map__info" id="<?php echo esc_attr( $uid ); ?>-info" aria-live="polite">
		<p class="zr-map__count"><span data-map-num>1</span> / <?php echo count( $points ); ?></p>
		<h3 class="zr-map__title" data-map-title><?php echo esc_html( $points[0][3] ); ?></h3>
		<p class="zr-map__text" data-map-text><?php echo esc_html( $points[0][4] ); ?></p>
		<ol class="zr-map__list">
			<?php foreach ( $points as $i => $p ) : ?>
				<li><button type="button" class="zr-map__item<?php echo 0 === $i ? ' is-active' : ''; ?>" data-index="<?php echo (int) $i; ?>"><?php echo esc_html( $p[3] ); ?></button></li>
			<?php endforeach; ?>
		</ol>
		<p class="zr-map__note">Schematische kaart, niet op schaal.</p>
	</div>
</div>
