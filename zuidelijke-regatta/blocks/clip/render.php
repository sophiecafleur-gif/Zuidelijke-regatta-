<?php
/**
 * Korte clip.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$a = $attributes;
if ( empty( $a['video'] ) ) {
	return;
}
$ratio   = in_array( $a['ratio'], array( '16/9', '4/5', '1/1', '9/16', '21/9', '3/2' ), true ) ? $a['ratio'] : '16/9';
$wrapper = get_block_wrapper_attributes( array( 'class' => 'zr-clip', 'data-zr-clip' => '' ) );
?>
<figure <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-clip__frame" style="aspect-ratio:<?php echo esc_attr( $ratio ); ?>">
		<?php if ( $a['poster'] ) : ?>
			<img class="zr-clip__poster" src="<?php echo esc_url( $a['poster'] ); ?>" alt="" loading="lazy" decoding="async">
		<?php endif; ?>
		<video class="zr-clip__video" muted loop playsinline preload="none" disablepictureinpicture
			<?php echo $a['label'] ? 'aria-label="' . esc_attr( $a['label'] ) . '"' : 'aria-hidden="true"'; ?>
			<?php echo $a['poster'] ? 'poster="' . esc_url( $a['poster'] ) . '"' : ''; ?>
			data-src="<?php echo esc_url( $a['video'] ); ?>"></video>
		<?php echo zr_toggle_button( 'Pauzeer de clip' ); // phpcs:ignore ?>
	</div>
	<?php if ( $a['caption'] ) : ?>
		<figcaption class="wp-element-caption"><?php echo esc_html( $a['caption'] ); ?></figcaption>
	<?php endif; ?>
</figure>
