<?php
/**
 * Title: Complete pagina: Home
 * Slug: zuidelijke-regatta/page-home
 * Categories: zuidelijke-regatta-paginas
 * Post Types: page
 * Description: Openingsvideo, praktische links met countdown, de wedstrijd in getallen, foto's, locatie met kaart, bezoekers en het roeispel.
 */
$zr_parts = array( 'home-hero', 'home-praktisch', 'home-statement', 'home-wedstrijd', 'home-marquee', 'home-gallery', 'home-reel', 'home-locatie', 'home-map', 'home-bezoekers', 'home-spel' );
echo implode( "\n\n", array_map( 'zr_pattern_content', $zr_parts ) ); // phpcs:ignore
