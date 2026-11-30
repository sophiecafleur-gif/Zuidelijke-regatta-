<?php
/**
 * Title: Het weekend in beeld (horizontaal scrollende foto's)
 * Slug: zuidelijke-regatta/home-gallery
 * Categories: zuidelijke-regatta
 * Description: Grote foto's die zijwaarts schuiven terwijl je naar beneden scrolt.
 */
$zr_photos = array(
	array( 'zr26-vier.jpg', 'Een vier roeit langs het riet tussen de oranje ballen.' ),
	array( 'IMG_8761.jpg', 'Een vier roeit recht op de camera af tussen de oranje ballen.' ),
	array( 'zr26-shirt.jpg', 'Een winnaar wordt zijn shirt afgescheurd voor de banner van de Zuidelijke Regatta.' ),
	array( 'zr26-jury.jpg', 'De jury volgt de race in de motorboot en steekt de witte vlag op.' ),
	array( 'IMG_8893.jpg', 'Vasthouders liggen op de startvlotten en houden de gele boten vast.' ),
	array( 'zr26-fiets.jpg', 'Een coach fietst over het zandpad mee met zijn ploeg.' ),
	array( 'IMG_8896.jpg', 'Supporters onder de parasols bij Vidar schreeuwen hun ploeg aan.' ),
	array( 'zr26-munt.jpg', 'De munt van de Zuidelijke Regatta 2026.' ),
);
?>
<!-- wp:group {"align":"full","className":"zr-hscroll","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull zr-hscroll"><!-- wp:group {"className":"zr-hscroll__sticky","layout":{"type":"default"}} -->
<div class="wp-block-group zr-hscroll__sticky"><!-- wp:group {"className":"zr-hscroll__head","layout":{"type":"default"}} -->
<div class="wp-block-group zr-hscroll__head"><!-- wp:paragraph {"className":"zr-kicker"} -->
<p class="zr-kicker">Het weekend in beeld</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zr-display"} -->
<h2 class="wp-block-heading zr-display">Twee dagen<br>op de baan</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"zr-hscroll__track","layout":{"type":"default"}} -->
<div class="wp-block-group zr-hscroll__track"><?php foreach ( $zr_photos as $zr_ph ) { echo zr_image_block( $zr_ph[0], $zr_ph[1], array( 'className' => 'zr-hscroll__item' ) ) . "\n\n"; } // phpcs:ignore ?></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
