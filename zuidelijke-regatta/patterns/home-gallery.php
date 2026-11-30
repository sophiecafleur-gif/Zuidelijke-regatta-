<?php
/**
 * Title: Het weekend in beeld (horizontaal scrollende foto's)
 * Slug: zuidelijke-regatta/home-gallery
 * Categories: zuidelijke-regatta
 * Description: Grote foto's die zijwaarts schuiven terwijl je naar beneden scrolt.
 */
$zr_photos = array(
	array( 'IMG_8761.jpg', 'Een vier roeit recht op de camera af tussen de oranje ballen.' ),
	array( 'IMG_8893.jpg', 'Vasthouders liggen op de startvlotten en houden de gele boten vast.' ),
	array( 'IMG_8895.jpg', 'Vier ploegen naast elkaar op de baan, met een juryboot erachter.' ),
	array( 'IMG_8896.jpg', 'Supporters onder de parasols bij Vidar schreeuwen hun ploeg aan.' ),
	array( 'IMG_8760.jpg', 'Twee roeiers schudden elkaar de hand na de finish.' ),
	array( 'IMG_8897.jpg', 'Ploegen op de baan tussen de hoge bomen.' ),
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
