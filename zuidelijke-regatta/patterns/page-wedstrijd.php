<?php
/**
 * Title: Complete pagina: Wedstrijd
 * Slug: zuidelijke-regatta/page-wedstrijd
 * Categories: zuidelijke-regatta-paginas
 * Post Types: page
 */
$zr_out = array();

$zr_out[] = zr_intro( 'De Zuidelijke Regatta is de studentenroeiwedstrijd van T.S.R. Vidar op de Watersportbaan Tilburg. Twee dagen lang roeien ploegen uit het hele land boord-aan-boord over het Wilhelminakanaal, van eerstejaars in hun eerste seizoen tot ervaren wedstrijdploegen.' );

$zr_out[] = zr_bleed( 'IMG_8895.jpg', 'Vier ploegen roeien naast elkaar over de Watersportbaan, gevolgd door een juryboot, met een rij hoge bomen op de oever.');

$zr_out[] = zr_rows(
	'Zo is het weekend opgebouwd',
	array(
		zr_row( 'Twee wedstrijddagen', zr_p( 'De velden worden verdeeld over zaterdag en zondag. In 2026 gebruikte de Zuidelijke Regatta een gespiegeld standaardprogramma: de velden van zaterdag en zondag waren omgedraaid ten opzichte van het standaardprogramma. Daardoor roeiden het Eerstejaars- en het Developmentklassement op zondag.' ) ),
		zr_row( 'Boord-aan-boord over 2000 meter', zr_p( 'De meeste races zijn boord-aan-boord over 2000 meter op het Wilhelminakanaal, met vier banen naast elkaar. Heeft een veld twaalf of meer inschrijvingen, dan begint het met een time-trial over 1500 meter. De finales gaan daarna over 2000 meter.' ) . "\n\n" . zr_p( 'Beginners-, Nieuwelingen- en Gevorderdenvelden roeien voorwedstrijden en daarna A- en B-finales.' ) ),
		zr_row( 'Knock-outtoernooi', zr_p( 'Het Eerstejaars- en het Developmentklassement roeien een knock-outtoernooi in drie rondes:' ) . "\n\n" . zr_list( array( 'een time-trial over 1500 meter;', 'halve finales: de vier snelste ploegen roeien één tegen één over 1000 meter;', 'finales over 1000 meter: de A- en B-finale één tegen één, de C-finale met vier ploegen (nummers 5 tot en met 8 uit de time-trial) als het tijdschema dat toelaat.' ) ) ),
		zr_row( 'Klassementen', zr_p( 'Op de Zuidelijke Regatta worden wedstrijden verroeid voor het <a href="https://knrb.nl/evenement/eerstejaarsklassement/">Eerstejaarsklassement</a> en het <a href="https://knrb.nl/wedstrijden-evenementen/klassementen/developmentklassement/">Developmentklassement</a> van de KNRB.' ) ),
		zr_row( 'Wanneer gaat een veld door?', zr_p( 'Een veld wordt verroeid als er bij het sluiten van de inschrijving minstens drie inschrijvingen zijn. Inschrijven gaat via het inschrijfsysteem van de KNRB.' ) ),
	),
	zr_status( 'Hierboven staat de opzet van 2026. De wedstrijdbepalingen voor 2027 volgen; die zijn leidend.' ),
	'Wedstrijdvorm',
	'is-white'
);

$zr_out[] = zr_rows(
	'Programma, loting en uitslagen',
	array(
		zr_row( 'Programma en loting', zr_p( 'De wedstrijdleiding publiceert het tijdschema in stappen: eerst de verdeling van de velden over de twee dagen, na het sluiten van de inschrijving een conceptschema en na de loting de definitieve starttijden per ploeg.' ) . "\n\n" . zr_event_link( 'timeteam', 'Programma & loting op Time-Team', 'Het programma en de loting voor 2027 volgen. Zodra ze op Time-Team staan, vind je hier de link.' ) ),
		zr_row( 'Uitslagen', zr_event_link( 'results', 'Uitslagen op Time-Team', 'De uitslagen verschijnen tijdens het wedstrijdweekend op Time-Team.', 'link' ) . "\n\n" . zr_p( 'Uitslagen van eerdere edities staan op <a href="https://time-team.nl/nl/info/results">Time-Team</a> onder de naam ZRB.' ) ),
		zr_row( 'Wedstrijdbepalingen', zr_status( 'De wedstrijdbepalingen 2027 volgen.' ) ),
	),
	'',
	'Voor deelnemers en supporters',
	'is-green'
);

$zr_out[] = '<!-- wp:group {"align":"full","className":"zr-split is-reversed","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zr-split is-reversed"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%","className":"zr-split__media"} -->
<div class="wp-block-column zr-split__media" style="flex-basis:45%">' . zr_image_block( 'IMG_8761.jpg', 'Een vier roeit recht op de camera af, tussen de oranje ballen van de baan.' ) . '</div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%","className":"zr-split__text"} -->
<div class="wp-block-column zr-split__text" style="flex-basis:55%">' . zr_p( 'Van ZRB naar Zuidelijke Regatta', 'zr-kicker' ) . "\n\n" . zr_h( 'Geschiedenis' ) . "\n\n" . zr_p( 'De Zuidelijke Regatta is de nieuwe naam van de ZRB-roeiwedstrijden, jarenlang georganiseerd samen met de Zuidelijke Roeibond. Na de ontbinding van de Zuidelijke Roeibond ging de zuidelijkste roeiwedstrijd van Nederland verder onder een eigen naam.' ) . "\n\n" . zr_p( 'De wedstrijd wordt georganiseerd door het Zuidelijke Regatta-bestuur van T.S.R. Vidar, met de hulp van tientallen vrijwilligers.' ) . "\n\n" . zr_h( 'Jury en MoBo-crew', 3 ) . "\n\n" . zr_p( 'Zonder vrijwilligers geen wedstrijd. De jury zorgt voor een veilige en eerlijke race. De KNRB MoBo-crew vaart met een jurylid aan boord achter de races aan en is als eerste ter plaatse als iemand te water raakt.' ) . '</div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->';

echo implode( "\n\n", $zr_out ); // phpcs:ignore
