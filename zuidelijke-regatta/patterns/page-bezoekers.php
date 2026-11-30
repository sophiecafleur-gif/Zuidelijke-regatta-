<?php
/**
 * Title: Complete pagina: Bezoekers
 * Slug: zuidelijke-regatta/page-bezoekers
 * Categories: zuidelijke-regatta-paginas
 * Post Types: page
 */
$zr_out = array();

$zr_out[] = zr_intro( 'Nog nooit bij een roeiwedstrijd geweest? Geen probleem. Hier lees je wanneer je het beste komt, waar je je ploeg goed ziet en wat er op het terrein geregeld is.' );

$zr_out[] = zr_bleed( 'IMG_8896.jpg', 'Supporters in roeikleding en gewone kleren staan onder groene parasols aan de waterkant en schreeuwen hun ploeg aan.', 'Supporters bij de baan, onder de parasols bij Vidar.' );

$zr_out[] = zr_rows(
	'Je bezoek',
	array(
		zr_row( 'Wanneer kom je?', zr_p( 'Er wordt op beide dagen de hele dag geroeid en om de paar minuten start een race. Roeiwedstrijden plannen hun programma normaal tussen 9.00 en 18.00 uur. Kom je voor een bepaalde ploeg? Zoek de starttijd op in het programma en kom ruim op tijd: een race over 2000 meter duurt zes tot acht minuten.' ) . "\n\n" . zr_event_link( 'timeteam', 'Bekijk het programma', 'Het programma volgt. De starttijden per ploeg staan erin zodra er geloot is.', 'link' ) ),
		zr_row( 'Waar sta je goed?', zr_p( 'Bij de finish bij T.S.R. Vidar zie je de eindsprint en de ploegen die na hun race aanleggen. Wil je je ploeg de hele race volgen? Fiets dan mee over het jaagpad langs de baan, en laat ruimte voor coaches op de fiets.' ) ),
		zr_row( 'Toegang', zr_status( 'Hoe de toegang in 2027 geregeld is, volgt.' ) ),
		zr_row( 'Eten en drinken', zr_p( 'In eerdere edities was er bij Vidar eten en drinken te koop, betaald met munten die je op het terrein koopt.' ) . "\n\n" . zr_status( 'Wat er in 2027 is, volgt.' ) ),
		zr_row( 'Toegankelijkheid', zr_status( 'Informatie over de toegankelijkheid van het terrein, parkeren voor mindervaliden en toiletten volgt.' ) ),
		zr_row( 'Bereikbaarheid', zr_p( 'De baan is met het openbaar vervoer lastig te bereiken. Kom bij voorkeur met de fiets of de auto.' ) . "\n\n" . zr_p( '<a href="' . esc_url( zr_page_url( 'locatie' ) ) . '">Locatie &amp; bereikbaarheid</a>', 'zr-more' ) ),
	),
	'',
	'Voor het eerst?'
);

$zr_out[] = '<!-- wp:group {"align":"wide","className":"zr-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-section">' . zr_clip_block( 'clip-publiek.mp4', 'clip-publiek.jpg', 'Publiek op de kant kijkt toe terwijl een acht voorbij roeit.', 'Langs de kant bij de finish.', array( 'ratio' => '16/9' ) ) . '</div>
<!-- /wp:group -->';

echo implode( "\n\n", $zr_out ); // phpcs:ignore
