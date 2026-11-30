<?php
/**
 * Roeispel 'Sprint naar de finish'. De logica staat in assets/js/game.js.
 *
 * @var array  $attributes
 * @var string $content
 */
defined( 'ABSPATH' ) || exit;

if ( ! zr_event()['show_game'] ) {
	return;
}
$label   = $attributes['buttonLabel'] ? $attributes['buttonLabel'] : 'Speel de race';
$wrapper = get_block_wrapper_attributes( array( 'class' => 'zr-game alignfull', 'data-zr-game' => '' ) );
?>
<section <?php echo $wrapper; // phpcs:ignore ?>>
	<div class="zr-game__inner">
		<div class="zr-game__intro">
			<?php echo $content; // phpcs:ignore ?>
			<p class="zr-game__actions"><button type="button" class="wp-element-button zr-game__start"><?php echo esc_html( $label ); ?></button></p>
			<p class="zr-game__keys"><kbd>Spatie</kbd> op je toetsenbord of tik op <strong>Roei</strong>. Ritme wint van snel tikken.</p>
		</div>

		<div class="zr-game__stage" tabindex="-1" role="group" aria-roledescription="spel" aria-label="Roeispel Sprint naar de finish">
			<div class="zr-game__hud" aria-hidden="true">
				<div class="zr-game__stat"><span class="zr-game__stat-lbl">Nog</span><span class="zr-game__stat-val" data-hud="dist">250 m</span></div>
				<div class="zr-game__stat"><span class="zr-game__stat-lbl">Tijd</span><span class="zr-game__stat-val" data-hud="time">0:00,0</span></div>
				<div class="zr-game__stat"><span class="zr-game__stat-lbl">Tempo</span><span class="zr-game__stat-val" data-hud="rate">–</span></div>
				<div class="zr-game__progress" data-hud="progress"><span class="zr-game__finishflag">Finish</span></div>
			</div>

			<div class="zr-game__view">
				<canvas class="zr-game__canvas" aria-hidden="true"></canvas>
				<div class="zr-game__overlay" data-overlay="intro">
					<p class="zr-game__overlay-kicker">Wilhelminakanaal · baan 2</p>
					<p class="zr-game__overlay-title">De laatste 250 meter</p>
					<p class="zr-game__overlay-text">Pik in als de streep in het groene vak staat. Een goede slag geeft snelheid, een slag te vroeg of te laat kost je vaart.</p>
				</div>
				<div class="zr-game__overlay" data-overlay="pause" hidden>
					<p class="zr-game__overlay-title">Gepauzeerd</p>
					<p><button type="button" class="wp-element-button zr-game__resume">Verder roeien</button></p>
				</div>
				<div class="zr-game__overlay zr-game__result" data-overlay="result" hidden>
					<p class="zr-game__overlay-kicker">Finish</p>
					<p class="zr-game__result-time" data-result="time">0:00,0</p>
					<p class="zr-game__result-place" data-result="place"></p>
					<p class="zr-game__result-detail" data-result="detail"></p>
					<p><button type="button" class="wp-element-button zr-game__again">Opnieuw spelen</button></p>
				</div>
				<p class="zr-game__call" data-call aria-hidden="true"></p>
			</div>

			<div class="zr-game__controls">
				<div class="zr-game__timing" aria-hidden="true">
					<div class="zr-game__timing-track">
						<span class="zr-game__zone zr-game__zone--good"></span>
						<span class="zr-game__zone zr-game__zone--perfect"><span class="zr-game__zone-lbl">Inpikken</span></span>
						<span class="zr-game__marker"></span>
					</div>
					<p class="zr-game__feedback" data-feedback><span class="zr-game__fb-shape"></span><span class="zr-game__fb-text">Wacht op de start</span></p>
				</div>
				<button type="button" class="zr-game__row" disabled>Roei</button>
			</div>
			<p class="screen-reader-text" aria-live="polite" data-live></p>
		</div>
	</div>
</section>
