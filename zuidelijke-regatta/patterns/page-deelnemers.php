<?php
/**
 * Title: Complete pagina: Deelnemers
 * Slug: zuidelijke-regatta/page-deelnemers
 * Categories: zuidelijke-regatta-paginas
 * Post Types: page
 */
$zr_out = array();

$zr_out[] = zr_intro( 'Alles wat roeiers, stuurtjes en coaches nodig hebben voor de Zuidelijke Regatta. Begin bovenaan: die informatie geldt voor iedereen.' );

$zr_out[] = zr_rows(
	'Voor alle deelnemers',
	array(
		zr_row( 'Programma en loting', zr_event_link( 'timeteam', 'Programma & loting op Time-Team', 'Het programma en de loting voor 2027 volgen op Time-Team.' ) ),
		zr_row( 'Wedstrijdbepalingen', zr_status( 'De wedstrijdbepalingen 2027 volgen. Daarin staan de regels voor bijschrijven en terugtrekken en de telefoonnummers van de wedstrijdleiding.' ) ),
		zr_row( 'Baankaart', zr_status( 'De baankaart 2027 volgt.' ) . "\n\n" . zr_p( 'Tot die tijd: je vaart af vanaf het vertrekvlot bij Vidar en meert na je race aan bij het aankomstvlot bij TOR. Zie de vaarregels bij Stuurtjes.' ) ),
		zr_row( 'Contact met de wedstrijdleiding', zr_status( 'De contactgegevens van de wedstrijdleiding 2027 volgen.' ) . "\n\n" . zr_p( 'Wedstrijdtechnische vragen stel je bij voorkeur per e-mail aan de wedstrijdleiding.' ) ),
	),
	'',
	'Eerst dit',
	'is-white'
);

$zr_out[] = zr_bleed( 'IMG_8893.jpg', 'Aan de start liggen vasthouders plat op de startvlotten en houden de achtersteven van de gele boten vast.');

$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-band is-white zr-notice","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-band is-white zr-notice">' . zr_status( 'Vaarregels en vlotten hieronder zijn zoals in 2026. Bij verschillen gelden de wedstrijdbepalingen 2027.' ) . '</div>
<!-- /wp:group -->';

// 01 Roeiers.
$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-rows zr-band is-white","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-rows zr-band is-white"><!-- wp:group {"className":"zr-group-head","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group zr-group-head">' . zr_p( '01', 'zr-num' ) . "\n\n" . zr_h( 'Roeiers', 2, 'zr-display' ) . '</div>
<!-- /wp:group -->

' . zr_row( 'Rugnummers', zr_p( 'Elke boot start met rugnummers. Waar en wanneer je ploeg ze ophaalt en weer inlevert, staat in de wedstrijdbepalingen.' ) . "\n\n" . zr_status( 'Ophaalplek en tijden voor 2027 volgen.' ) ) . '

' . zr_row( 'Weging', zr_p( 'Roei je in een lichte klasse? Dan word je voor je race gewogen. Neem je identiteitsbewijs mee.' ) . "\n\n" . zr_status( 'Plek en tijden van de weging 2027 volgen.' ) ) . '

' . zr_row( 'Welk vlot?', zr_list( array( '<strong>Afvaren:</strong> alleen vanaf het vertrekvlot aan de wal bij Vidar.', '<strong>Aanmeren na je race:</strong> alleen aan het aankomstvlot, voor de wal bij TOR.', '<strong>Gewonnen?</strong> Dan vaar je eerst naar het erevlot voor je blik.' ) ) ) . '

<!-- wp:columns {"className":"zr-row"} -->
<div class="wp-block-columns zr-row"><!-- wp:column {"width":"32%"} -->
<div class="wp-block-column" style="flex-basis:32%">' . zr_h( 'Op weg naar het water', 3 ) . '</div>
<!-- /wp:column -->

<!-- wp:column {"width":"68%"} -->
<div class="wp-block-column" style="flex-basis:68%">' . zr_clip_block( 'clip-deelnemers.mp4', 'clip-deelnemers.jpg', 'Een ploeg draagt de boot boven het hoofd naar het vlot.', '' ) . '</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->';

// 02 Stuurtjes.
$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-rows zr-band is-green","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-rows zr-band is-green"><!-- wp:group {"className":"zr-group-head","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group zr-group-head">' . zr_p( '02', 'zr-num' ) . "\n\n" . zr_h( 'Stuurtjes', 2, 'zr-display' ) . '</div>
<!-- /wp:group -->

' . zr_row( 'Oproeien', zr_p( 'Na het afvaren houd je direct goed stuurboordwal en roei je naar de start met de ballenrij aan bakboord. Inroeien in het Noorderkanaal mag met coach; houd de boei daar aan bakboord.' ) ) . '

' . zr_row( 'Na de finish', zr_p( 'Ga na de finish direct stuurboordwal houden het Noorderkanaal in, met de boei aan bakboord. Vanuit het Noorderkanaal houd je meteen stuurboord aan richting het aankomstvlot.' ) . "\n\n" . zr_p( 'Alleen bij blik keer je direct rond de boei (aan bakboord) en vaar je naar het erevlot, met de ballenrij aan bakboord. Vanaf het erevlot steek je eerst recht over voordat je naar het aankomstvlot gaat.' ) ) . '

' . zr_row( 'Vaarregels in het kort', zr_details( 'Vertrek', zr_list( array( 'Afvaren alleen vanaf het vertrekvlot (wal bij Vidar).', 'Bij oproeien richting start: direct goed stuurboordwal houden, ballenrij aan bakboord.', 'Bij inroeien in het Noorderkanaal (met coach): de boei aan bakboord houden.' ) ) ) . "\n\n" . zr_details( 'Doorgaand verkeer', zr_list( array( 'Na een race direct stuurboordwal houden als je het Noorderkanaal in gaat.', 'De boei aan bakboord houden.', 'Vanuit het Noorderkanaal richting oproeibaan: de boei en de ballenrij aan bakboord.' ) ) ) . "\n\n" . zr_details( 'Aankomst', zr_list( array( 'Na een race dezelfde richting aanhouden als het doorgaand verkeer.', 'Aanmeren alleen aan het aankomstvlot (voor de wal bij TOR).', 'Vanuit het Noorderkanaal direct stuurboord houden richting het vlot.' ) ) ) ) . '

' . zr_row( 'Palaver', zr_status( 'Of er een stuurliedenpalaver is, en waar en wanneer, volgt in de wedstrijdbepalingen 2027.' ) ) . '</div>
<!-- /wp:group -->';

// 03 Coaches.
$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-rows zr-band is-white","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-rows zr-band is-white"><!-- wp:group {"className":"zr-group-head","layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"bottom"}} -->
<div class="wp-block-group zr-group-head">' . zr_p( '03', 'zr-num' ) . "\n\n" . zr_h( 'Coaches', 2, 'zr-display' ) . '</div>
<!-- /wp:group -->

' . zr_row( 'Begeleiden en volgen', zr_p( 'Begeleid je ploeg bij het inroeien in het Noorderkanaal en fiets tijdens de race mee over het zandpad langs het Wilhelminakanaal. Fiets rustig: op het pad lopen en fietsen ook toeschouwers.' ) ) . '

' . zr_row( 'Fietsroute en fietsverhuur', zr_p( 'In eerdere edities waren er op het terrein fietsen te huur om mee te fietsen.' ) . "\n\n" . zr_status( 'Fietsroute en eventuele fietsverhuur 2027 volgen.' ) ) . '

' . zr_row( 'Botenwagens', zr_status( 'Waar botenwagens parkeren en hoe je het terrein op rijdt, volgt zodra de terreinindeling 2027 rond is.' ) . "\n\n" . zr_p( 'Parkeer nooit op het zandpad langs het Wilhelminakanaal. Dat is verboden en gevaarlijk voor fietsende coaches en toeschouwers.' ) ) . '</div>
<!-- /wp:group -->';

echo implode( "\n\n", $zr_out ); // phpcs:ignore
