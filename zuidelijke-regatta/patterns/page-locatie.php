<?php
/**
 * Title: Complete pagina: Locatie & bereikbaarheid
 * Slug: zuidelijke-regatta/page-locatie
 * Categories: zuidelijke-regatta-paginas
 * Post Types: page
 */
$zr_out = array();

$zr_out[] = zr_bleed( 'IMG_8894.jpg', 'Zicht over de Watersportbaan richting de rode ophaalbrug, met bomen aan beide oevers en boten in de verte.' );

$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-section zr-band is-white","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-section zr-band is-white"><!-- wp:columns {"style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%","className":"zr-address"} -->
<div class="wp-block-column zr-address" style="flex-basis:45%">' . zr_p( 'Navigatieadres', 'zr-kicker' ) . '

<!-- wp:zr/event-info {"show":"location"} /-->

<!-- wp:zr/event-info {"show":"address","fontSize":"large"} /-->

' . zr_event_link( 'route', 'Plan je route' ) . '</div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%">' . zr_p( 'De Watersportbaan ligt aan de zuidkant van Tilburg, vlak bij Safaripark Beekse Bergen. Sta je bij Vidar aan het water, dan ligt de baan rechts van je. De finish en het wedstrijdcentrum zijn bij het botenhuis van T.S.R. Vidar.', 'zr-lead' ) . '</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->';

$zr_out[] = zr_rows(
	'Zo kom je er',
	array(
		zr_row( 'Auto', zr_status( 'De parkeerregeling voor 2027 volgt.' ) . "\n\n" . zr_p( 'Parkeer nooit op het zandpad langs het Wilhelminakanaal. Dat is verboden en gevaarlijk voor fietsende toeschouwers en coaches.' ) ),
		zr_row( 'Fiets', zr_p( 'Vanaf station Tilburg is de baan goed met de fiets te bereiken. Op station Tilburg zijn maar weinig OV-fietsen; kijk vooraf of er genoeg beschikbaar zijn.' ) ),
		zr_row( 'Openbaar vervoer', zr_p( 'De baan is met het openbaar vervoer lastig te bereiken. Neem vanaf station Tilburg de bus richting Hilvarenbeek en Reusel (in 2026 was dat lijn 143) en stap uit bij halte Safaripark.' ) . "\n\n" . zr_p( 'Loop naar het viaduct, neem de trap naar boven en steek het viaduct over. Loop rechtdoor tot je rechts Speelland ziet en steek dan schuin links over, het pad in. Het eerste gebouw aan je rechterhand is T.S.R. Vidar.' ) . "\n\n" . zr_p( 'Let op: in het weekend rijden de eerste bussen later. Plan je reis met de <a href="https://9292.nl/">9292-reisplanner</a>.' ) ),
		zr_row( 'Pendelbus', zr_status( 'Of er in 2027 een pendelbus rijdt, volgt.' ) ),
		zr_row( 'Terreinplattegrond', zr_status( 'De plattegrond 2027 volgt, met de plekken voor bezoekers, deelnemers en botenwagens.' ) ),
	),
	'',
	'Bereikbaarheid',
	'is-white'
);

$zr_out[] = preg_replace( '/\n\n<!-- wp:paragraph \{"className":"zr-more"\} -->[\s\S]*?<!-- \/wp:paragraph -->/', '', zr_pattern_content( 'home-map' ) );

echo implode( "\n\n", $zr_out ); // phpcs:ignore
