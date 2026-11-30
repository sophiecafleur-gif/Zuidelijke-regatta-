<?php
/**
 * Getekende kaart van de baan. Vanaf Vidar gezien ligt de baan rechts: de start is rechts, de finish links bij Vidar.
 * De punten zijn knoppen; klikken toont de uitleg ernaast. Schematisch en niet op schaal.
 */
defined( 'ABSPATH' ) || exit;

$e      = zr_event();
$points = array(
	array( 'vidar', 21, 66, 'T.S.R. Vidar en vertrekvlot', 'Botenhuis van Vidar en het wedstrijdcentrum. Ploegen varen alleen af vanaf het vertrekvlot aan de wal bij Vidar. Sta je hier aan het water, dan ligt de baan rechts van je.' . ( $e['address'] ? ' Navigatieadres: ' . $e['address'] . '.' : '' ) ),
	array( 'finish', 27, 46, 'Finish', 'De finish ligt vlak bij Vidar. Hier zie je de eindsprint en komen de uitslagen binnen.' ),
	array( 'erevlot', 36, 70, 'Erevlot', 'Gewonnen? Dan vaar je eerst naar het erevlot en haal je je blik op.' ),
	array( 'noorder', 17, 15, 'Noorderkanaal en aankomstvlot', 'Na de finish varen ploegen het Noorderkanaal in, met de boei aan bakboord. Aanmeren gebeurt aan het aankomstvlot voor de wal bij TOR.' ),
	array( 'half', 60, 46, 'Halverwege', 'Na duizend meter weet je meestal wie er meedoet om de winst. Fiets mee over het zandpad en moedig je ploeg aan.' ),
	array( 'start', 93, 46, 'Start', 'Aan het eind van de baan, rechts gezien vanaf Vidar, starten de races. Van hier is het twee kilometer tot de finish. Bij time-trials en knock-outraces is de afstand korter.' ),
	array( 'zandpad', 72, 72, 'Zandpad', 'Langs de baan loopt het zandpad. Hier fietsen coaches en supporters mee met hun ploeg. Parkeren op het zandpad is verboden.' ),
	array( 'parkeren', 45, 91, 'Parkeren', 'De parkeerregeling voor 2027 volgt. Parkeer nooit op het zandpad langs de baan.' ),
	array( 'bus', 7, 91, 'Bushalte Safaripark', 'Vanaf station Tilburg met de bus richting Hilvarenbeek en Reusel; uitstappen bij halte Safaripark (in 2026 was dat lijn 143).' ),
);
$uid     = 'zr-map-' . wp_unique_id();
$wrapper = get_block_wrapper_attributes( array( 'class' => 'zr-map', 'data-zr-map' => '' ) );
?>
<div <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-map__canvas">
		<svg class="zr-map__svg" viewBox="0 0 1000 460" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Schematische kaart van de Watersportbaan Tilburg: Vidar en de finish links, de baan loopt naar rechts naar de start">
			<defs>
				<pattern id="<?php echo esc_attr( $uid ); ?>-trees" width="70" height="56" patternUnits="userSpaceOnUse">
					<circle cx="16" cy="18" r="15" fill="#5d8a55"/><circle cx="50" cy="38" r="13" fill="#4a7746"/><circle cx="40" cy="12" r="9" fill="#6f9a62"/>
				</pattern>
			</defs>
			<rect width="1000" height="460" fill="#e7e5dc"/>
			<rect x="0" y="40" width="1000" height="100" fill="url(#<?php echo esc_attr( $uid ); ?>-trees)" opacity=".55"/>
			<rect x="300" y="286" width="700" height="70" fill="url(#<?php echo esc_attr( $uid ); ?>-trees)" opacity=".55"/>
			<!-- Noorderkanaal -->
			<path d="M230 170 C 210 120, 200 70, 180 0 L 120 0 C 140 70, 155 120, 170 170 Z" fill="#00301b"/>
			<!-- De baan -->
			<rect x="0" y="170" width="1000" height="96" fill="#004225"/>
			<g stroke="#f8f7f3" stroke-opacity=".35" stroke-width="2" stroke-dasharray="2 14">
				<line x1="270" y1="194" x2="940" y2="194"/><line x1="270" y1="218" x2="940" y2="218"/><line x1="270" y1="242" x2="940" y2="242"/>
			</g>
			<g fill="#f8f7f3" fill-opacity=".8">
				<?php for ( $x = 270; $x <= 940; $x += 28 ) : ?><circle cx="<?php echo (int) $x; ?>" cy="194" r="2.4"/><circle cx="<?php echo (int) $x; ?>" cy="218" r="2.4"/><circle cx="<?php echo (int) $x; ?>" cy="242" r="2.4"/><?php endfor; ?>
			</g>
			<!-- Start (rechts) en finish (links, bij Vidar) -->
			<line x1="938" y1="172" x2="938" y2="264" stroke="#f8f7f3" stroke-width="4"/>
			<g><?php for ( $i = 0; $i < 12; $i++ ) : ?><rect x="266" y="<?php echo 172 + $i * 8; ?>" width="8" height="8" fill="<?php echo $i % 2 ? '#191919' : '#f8f7f3'; ?>"/><?php endfor; ?></g>
			<rect x="240" y="276" width="22" height="34" fill="#f8f7f3" stroke="#004225" stroke-width="3"/>
			<!-- Pijl: vaarrichting van de races -->
			<g stroke="#f8f7f3" stroke-opacity=".7" stroke-width="3" fill="none"><path d="M760 230 L 640 230"/><path d="M656 220 L 640 230 L 656 240"/></g>
			<!-- Vidar en vlotten -->
			<rect x="104" y="300" width="96" height="54" fill="#004225"/>
			<text x="152" y="333" text-anchor="middle" fill="#f8f7f3" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="20">VIDAR</text>
			<rect x="130" y="268" width="70" height="8" fill="#f8f7f3"/>
			<rect x="330" y="268" width="50" height="8" fill="#f8f7f3"/>
			<rect x="130" y="160" width="40" height="8" fill="#f8f7f3"/>
			<!-- Zandpad -->
			<line x1="240" y1="276" x2="1000" y2="276" stroke="#b08d4a" stroke-width="5" stroke-dasharray="14 8"/>
			<!-- Weg -->
			<path d="M0 410 L1000 410" stroke="#f8f7f3" stroke-width="16"/>
			<text x="800" y="160" text-anchor="middle" fill="#004225" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="22" letter-spacing="4">WATERSPORTBAAN</text>
			<text x="938" y="158" text-anchor="middle" fill="#004225" font-family="Barlow Condensed, sans-serif" font-weight="800" font-size="18" dy="-22">2000 M</text>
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
		<p class="zr-map__note">Schematische kaart, niet op schaal. Vanaf Vidar gezien ligt de baan rechts.</p>
	</div>
</div>
