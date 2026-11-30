<?php
/**
 * Title: Praktische links + countdown
 * Slug: zuidelijke-regatta/home-praktisch
 * Categories: zuidelijke-regatta
 * Description: Strook direct onder de video: Deelnemers, Bezoekers, Locatie en de countdown met de link naar programma en uitslagen.
 */
?>
<!-- wp:group {"anchor":"praktisch","align":"full","className":"zr-praktisch","layout":{"type":"constrained","contentSize":"88rem"}} -->
<div id="praktisch" class="wp-block-group alignfull zr-praktisch"><!-- wp:columns {"className":"zr-praktisch__cols"} -->
<div class="wp-block-columns zr-praktisch__cols"><!-- wp:column {"width":"64%"} -->
<div class="wp-block-column" style="flex-basis:64%"><?php echo zr_pattern_content( 'quicklinks-plain' ); // phpcs:ignore ?></div>
<!-- /wp:column -->

<!-- wp:column {"width":"36%"} -->
<div class="wp-block-column" style="flex-basis:36%"><!-- wp:zr/countdown /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
