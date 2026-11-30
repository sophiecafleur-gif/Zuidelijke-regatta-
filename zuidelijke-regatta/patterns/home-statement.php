<?php
/**
 * Title: De wedstrijd in drie getallen
 * Slug: zuidelijke-regatta/home-statement
 * Categories: zuidelijke-regatta
 * Description: Drie grote getallen over de wedstrijd, als een scorebord.
 */
$zr_facts = array(
	array( '2', 'wedstrijddagen', 'zaterdag en zondag' ),
	array( '4', 'banen', 'boord aan boord' ),
	array( '2000', 'meter', 'van start tot finish' ),
);
?>
<!-- wp:group {"align":"wide","className":"zr-facts","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide zr-facts"><!-- wp:columns {"className":"zr-facts__row"} -->
<div class="wp-block-columns zr-facts__row"><?php foreach ( $zr_facts as $zr_f ) : ?><!-- wp:column -->
<div class="wp-block-column"><!-- wp:paragraph {"className":"zr-facts__num"} -->
<p class="zr-facts__num"><?php echo esc_html( $zr_f[0] ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zr-facts__lbl"} -->
<p class="zr-facts__lbl"><strong><?php echo esc_html( $zr_f[1] ); ?></strong><br><?php echo esc_html( $zr_f[2] ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --><?php endforeach; ?></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
