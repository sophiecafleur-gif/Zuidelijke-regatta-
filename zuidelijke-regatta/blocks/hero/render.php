<?php
/**
 * Openingsvideo.
 *
 * @var array  $attributes
 * @var string $content
 */
defined( 'ABSPATH' ) || exit;

$a        = $attributes;
$vid_d    = $a['videoDesktop'] ? $a['videoDesktop'] : zr_media_url( 'hero-desktop.mp4' );
$vid_m    = $a['videoMobile'] ? $a['videoMobile'] : ( $a['videoDesktop'] ? $a['videoDesktop'] : zr_media_url( 'hero-mobile.mp4' ) );
$poster_d = $a['posterDesktop'] ? $a['posterDesktop'] : zr_media_url( 'hero-poster-desktop.jpg' );
$poster_m = $a['posterMobile'] ? $a['posterMobile'] : ( $a['posterDesktop'] ? $a['posterDesktop'] : zr_media_url( 'hero-poster-mobile.jpg' ) );
$pos      = preg_match( '/^\d{1,3}% \d{1,3}%$/', $a['mobilePosition'] ) ? $a['mobilePosition'] : '62% 50%';

$wrapper = get_block_wrapper_attributes(
	array(
		'class'        => 'zr-hero alignfull',
		'data-zr-hero' => '',
		'style'        => '--zr-mobile-pos:' . $pos,
	)
);
$intro = ! isset( $a['intro'] ) || $a['intro'];
?>
<?php if ( $intro ) : ?>
<div class="zr-intro-screen" data-zr-intro hidden aria-hidden="true">
	<div class="zr-intro-screen__logo" style="-webkit-mask-image:url(<?php echo esc_url( ZR_URI . '/assets/media/logo-mask.png' ); ?>);mask-image:url(<?php echo esc_url( ZR_URI . '/assets/media/logo-mask.png' ); ?>);background-image:url(<?php echo esc_url( $poster_d ); ?>)">
		<video muted playsinline loop preload="none" disablepictureinpicture tabindex="-1" data-src-desktop="<?php echo esc_url( $vid_d ); ?>" data-src-mobile="<?php echo esc_url( $vid_m ); ?>"></video>
	</div>
	<p class="zr-intro-screen__text"><?php echo esc_html( isset( $a['introText'] ) ? $a['introText'] : 'T.S.R. Vidar presenteert' ); ?></p>
</div>
<script>
(function(){var el=document.currentScript.previousElementSibling,show=true;try{if(sessionStorage.getItem('zr-intro'))show=false;}catch(e){}if(window.matchMedia&&matchMedia('(prefers-reduced-motion: reduce)').matches)show=false;if(show){el.hidden=false;document.documentElement.classList.add('zr-intro-on');}else{el.parentNode.removeChild(el);}})();
</script>
<?php endif; ?>
<section <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-hero__media" aria-hidden="true">
		<picture class="zr-hero__poster">
			<source media="(max-width: 700px)" srcset="<?php echo esc_url( $poster_m ); ?>">
			<img src="<?php echo esc_url( $poster_d ); ?>" alt="" fetchpriority="high" decoding="async">
		</picture>
		<video class="zr-hero__video" muted playsinline loop preload="none" disablepictureinpicture tabindex="-1"
			data-src-desktop="<?php echo esc_url( $vid_d ); ?>"
			data-src-mobile="<?php echo esc_url( $vid_m ); ?>"></video>
		<div class="zr-hero__shade"></div>
	</div>
	<div class="zr-hero__content">
		<?php echo $content; // phpcs:ignore ?>
	</div>
	<?php echo zr_toggle_button( 'Pauzeer de achtergrondvideo', 'zr-hero__toggle' ); // phpcs:ignore ?>
</section>
