<?php
/**
 * Title: Locatie (beeldvullende foto)
 * Slug: zuidelijke-regatta/home-locatie
 * Categories: zuidelijke-regatta
 */
$zr_id  = zr_media_id( 'IMG_8894.jpg' );
$zr_url = zr_media_url( 'IMG_8894.jpg' );
$zr_cov = array(
	'url'             => $zr_url,
	'alt'             => 'Zicht over de Watersportbaan richting de rode ophaalbrug, met bomen aan beide oevers.',
	'dimRatio'        => 50,
	'overlayColor'    => 'night',
	'isUserOverlayColor' => true,
	'focalPoint'      => array( 'x' => 0.5, 'y' => 0.55 ),
	'minHeight'       => 86,
	'minHeightUnit'   => 'vh',
	'contentPosition' => 'bottom left',
	'align'           => 'full',
	'className'       => 'zr-locband',
	'layout'          => array( 'type' => 'constrained', 'contentSize' => '88rem' ),
);
if ( $zr_id ) {
	$zr_cov = array( 'url' => $zr_url, 'id' => $zr_id ) + $zr_cov;
}
?>
<!-- wp:cover <?php echo zr_attrs( $zr_cov ); // phpcs:ignore ?> -->
<div class="wp-block-cover alignfull has-custom-content-position is-position-bottom-left zr-locband" style="min-height:86vh"><span aria-hidden="true" class="wp-block-cover__background has-night-background-color has-background-dim"></span><img class="wp-block-cover__image-background<?php echo $zr_id ? ' wp-image-' . (int) $zr_id : ''; ?>" alt="Zicht over de Watersportbaan richting de rode ophaalbrug, met bomen aan beide oevers." src="<?php echo esc_url( $zr_url ); ?>" style="object-position:50% 55%" data-object-fit="cover" data-object-position="50% 55%"/><div class="wp-block-cover__inner-container"><!-- wp:paragraph {"className":"zr-kicker","style":{"color":{"text":"#ffffff"}}} -->
<p class="zr-kicker has-text-color" style="color:#ffffff">Watersportbaan Tilburg</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Wilhelminakanaal</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Een kaarsrecht stuk kanaal aan de zuidkant van Tilburg, met bomen langs beide oevers en de finish bij T.S.R. Vidar.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"zr-more"} -->
<p class="zr-more"><a href="<?php echo esc_url( zr_page_url( 'locatie' ) ); ?>">Locatie &amp; bereikbaarheid</a></p>
<!-- /wp:paragraph --></div></div>
<!-- /wp:cover -->
