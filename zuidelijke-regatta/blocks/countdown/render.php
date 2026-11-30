<?php
/**
 * Countdown. Server rendert de beginstand, assets/js/countdown.js houdt hem bij.
 *
 * @var array $attributes
 */
defined( 'ABSPATH' ) || exit;

$e     = zr_event();
$now   = zr_now();
$state = zr_countdown_state( $now );
$title = $attributes['title'] ? $attributes['title'] : 'Aftellen naar de start';

if ( ! $e['show_countdown'] ) {
	// Countdown verborgen: toon alleen de programmalink, als die er is.
	if ( $state['link'] ) {
		printf(
			'<div %s><p class="zr-countdown__link"><a class="zr-arrowlink" href="%s">Programma &amp; uitslagen</a></p></div>',
			get_block_wrapper_attributes( array( 'class' => 'zr-countdown is-link-only' ) ), // phpcs:ignore
			esc_url( $state['link'] )
		);
	}
	return;
}

$data = array(
	'data-zr-countdown' => '',
	'data-start'        => $e['start_date'],
	'data-end'          => $e['end_date'],
	'data-start-ms'     => (string) $e['start_ms'],
	'data-has-time'     => $e['has_time'] ? '1' : '0',
	'data-year'         => $e['year'],
	'data-program'      => $e['timeteam_url'],
	'data-results'      => $e['results_url'],
	'data-title'        => $title,
	'data-location'     => $e['location_name'],
	'class'             => 'zr-countdown',
);
if ( isset( $_GET['zr_now'] ) && current_user_can( 'edit_pages' ) ) { // phpcs:ignore
	$data['data-now-ms'] = (string) ( $now->getTimestamp() * 1000 );
}
$wrapper = get_block_wrapper_attributes( $data );

$pad = function ( $n ) {
	return str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
};
?>
<div <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-countdown__body" data-phase="<?php echo esc_attr( $state['phase'] ); ?>">
		<?php if ( 'before' === $state['phase'] || 'today' === $state['phase'] ) : ?>
			<h2 class="zr-countdown__title"><?php echo esc_html( $title ); ?></h2>
			<?php if ( 'today' === $state['phase'] ) : ?>
				<p class="zr-countdown__status">Vandaag start de Zuidelijke Regatta</p>
			<?php endif; ?>
			<?php if ( isset( $state['days'] ) ) : ?>
				<p class="zr-countdown__board" role="timer">
					<span class="zr-countdown__unit"><span class="zr-countdown__num"><?php echo esc_html( $state['days'] ); ?></span><span class="zr-countdown__lbl"><?php echo 1 === $state['days'] ? 'dag' : 'dagen'; ?></span></span>
				</p>
			<?php elseif ( isset( $state['clock'] ) ) : ?>
				<p class="zr-countdown__board" role="timer">
					<?php if ( 'before' === $state['phase'] ) : ?>
						<span class="zr-countdown__unit"><span class="zr-countdown__num"><?php echo esc_html( $state['clock']['d'] ); ?></span><span class="zr-countdown__lbl"><?php echo 1 === $state['clock']['d'] ? 'dag' : 'dagen'; ?></span></span>
					<?php endif; ?>
					<span class="zr-countdown__unit"><span class="zr-countdown__num"><?php echo esc_html( $pad( $state['clock']['h'] ) ); ?></span><span class="zr-countdown__lbl">uur</span></span>
					<span class="zr-countdown__unit"><span class="zr-countdown__num"><?php echo esc_html( $pad( $state['clock']['m'] ) ); ?></span><span class="zr-countdown__lbl">min</span></span>
					<span class="zr-countdown__unit"><span class="zr-countdown__num"><?php echo esc_html( $pad( $state['clock']['s'] ) ); ?></span><span class="zr-countdown__lbl">sec</span></span>
				</p>
			<?php endif; ?>
			<?php if ( $e['has_time'] ) : ?>
				<p class="zr-countdown__meta">Eerste race <?php echo esc_html( zr_format_dates_first() ); ?> om <?php echo esc_html( $e['start_time'] ); ?></p>
			<?php endif; ?>
		<?php elseif ( 'live' === $state['phase'] ) : ?>
			<h2 class="zr-countdown__title">Wedstrijddag <?php echo esc_html( $state['day'] ); ?></h2>
			<p class="zr-countdown__status is-live"><span class="zr-live-dot" aria-hidden="true"></span>De races zijn bezig op de <?php echo esc_html( $e['location_name'] ); ?></p>
		<?php else : ?>
			<h2 class="zr-countdown__title">Tot volgend jaar</h2>
			<p class="zr-countdown__status">De Zuidelijke Regatta <?php echo esc_html( $e['year'] ); ?> is verreden. Bedankt aan alle roeiers, vrijwilligers en de jury.</p>
		<?php endif; ?>
		<?php if ( $state['link'] ) : ?>
			<p class="zr-countdown__link"><a class="zr-arrowlink" href="<?php echo esc_url( $state['link'] ); ?>"><?php echo 'after' === $state['phase'] ? 'Uitslagen' : 'Programma &amp; uitslagen'; ?></a></p>
		<?php endif; ?>
	</div>
</div>
