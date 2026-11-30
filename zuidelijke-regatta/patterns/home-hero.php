<?php
/**
 * Title: Openingsvideo met titel
 * Slug: zuidelijke-regatta/home-hero
 * Categories: zuidelijke-regatta
 * Description: Beeldvullende video met ZUIDELIJKE REGATTA, datum en de knop Praktische info.
 */
$zr_hero = zr_media_attrs(
	array(
		'videoDesktop'  => 'hero-desktop.mp4',
		'videoMobile'   => 'hero-mobile.mp4',
		'posterDesktop' => 'hero-poster-desktop.jpg',
		'posterMobile'  => 'hero-poster-mobile.jpg',
	)
);
$zr_hero['align'] = 'full';
?>
<!-- wp:zr/hero <?php echo zr_attrs( $zr_hero ); // phpcs:ignore ?> -->
<!-- wp:heading {"level":1,"className":"zr-hero__title"} -->
<h1 class="wp-block-heading zr-hero__title">Zuidelijke<br>Regatta</h1>
<!-- /wp:heading -->

<!-- wp:zr/event-info {"className":"zr-hero__meta"} /-->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"zr-hero__button"} -->
<div class="wp-block-button zr-hero__button"><a class="wp-block-button__link wp-element-button" href="#praktisch">Praktische info</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons -->
<!-- /wp:zr/hero -->
