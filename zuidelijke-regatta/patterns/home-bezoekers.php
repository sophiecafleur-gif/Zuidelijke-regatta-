<?php
/**
 * Title: Bezoekers (goud vlak met schuine clip)
 * Slug: zuidelijke-regatta/home-bezoekers
 * Categories: zuidelijke-regatta
 */
?>
<!-- wp:group {"align":"wide","className":"zr-section","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-section"><!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center","width":"42%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:42%"><!-- wp:paragraph {"className":"zr-kicker"} -->
<p class="zr-kicker">Bezoekers</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"className":"zr-display"} -->
<h2 class="wp-block-heading zr-display">Langs de baan</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Je hoeft niets van roeien te weten om ervan te genieten. Sta bij de finish voor de eindsprint, of fiets over het zandpad mee met je ploeg.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zr-more"} -->
<p class="zr-more"><a href="<?php echo esc_url( zr_page_url( 'bezoekers' ) ); ?>">Info voor bezoekers</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","width":"58%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:58%"><?php echo zr_clip_block( 'clip-publiek.mp4', 'clip-publiek.jpg', 'Publiek op de kant kijkt toe terwijl een acht voorbij roeit.', '', array( 'ratio' => '16/9' ) ); // phpcs:ignore ?></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
