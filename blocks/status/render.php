<?php
/**
 * Status strip: overall state, components with uptime and one bar per day.
 * Days are written as a string, oldest first: "o" up, "d" degraded,
 * "x" outage, "-" no data. The bars are decorative; a text summary is
 * printed for screen readers.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_items  = array_values(
	array_filter(
		(array) ( $attributes['items'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);
$doruva_blocks_states = array(
	'ok'       => __( 'All systems operational', 'doruva-blocks' ),
	'degraded' => __( 'Partial disruption', 'doruva-blocks' ),
	'outage'   => __( 'Service outage', 'doruva-blocks' ),
	'maint'    => __( 'Scheduled maintenance', 'doruva-blocks' ),
);
$doruva_blocks_state  = isset( $doruva_blocks_states[ $attributes['state'] ?? '' ] ) ? $attributes['state'] : 'ok';
$doruva_blocks_title  = trim( (string) ( $attributes['title'] ?? '' ) );
$doruva_blocks_title  = '' !== $doruva_blocks_title ? $doruva_blocks_title : $doruva_blocks_states[ $doruva_blocks_state ];
$doruva_blocks_layout = 'strip' === ( $attributes['layout'] ?? 'full' ) ? 'strip' : 'full';

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-status is-' . $doruva_blocks_layout . ' is-state-' . $doruva_blocks_state ) );

/**
 * Draws the day bars of one component.
 *
 * @param string $days Day string.
 * @return string
 */
$doruva_blocks_bars = static function ( $days ) {
	$days = preg_replace( '/[^odx\-]/', '', strtolower( (string) $days ) );
	$n    = strlen( $days );
	if ( ! $n ) {
		return '';
	}
	$out = '<svg class="doruva-blocks-status__bars" viewBox="0 0 ' . ( $n * 4 ) . ' 24" preserveAspectRatio="none" aria-hidden="true" focusable="false">';
	for ( $i = 0; $i < $n; $i++ ) {
		$c    = $days[ $i ];
		$cls  = 'o' === $c ? 'is-up' : ( 'd' === $c ? 'is-degraded' : ( 'x' === $c ? 'is-down' : 'is-none' ) );
		$out .= '<rect class="' . $cls . '" x="' . ( $i * 4 ) . '" y="0" width="3" height="24" rx="1"/>';
	}
	return $out . '</svg>';
};
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-status__head">
		<p class="doruva-blocks-status__title"><span class="doruva-blocks-status__dot" aria-hidden="true"></span><?php echo esc_html( $doruva_blocks_title ); ?></p>
		<?php if ( ! empty( $attributes['period'] ) ) : ?>
			<p class="doruva-blocks-status__period"><?php echo esc_html( $attributes['period'] ); ?></p>
		<?php endif; ?>
		<?php
		if ( 'strip' === $doruva_blocks_layout && ! empty( $attributes['linkText'] ) && ! empty( $attributes['linkUrl'] ) ) {
			printf( '<a class="doruva-blocks-status__link" href="%1$s">%2$s%3$s</a>', esc_url( $attributes['linkUrl'] ), esc_html( $attributes['linkText'] ), doruva_blocks_arrow() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		}
		?>
	</div>
	<?php if ( $doruva_blocks_items ) : ?>
		<ul class="doruva-blocks-status__list" role="list">
			<?php
			foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
				$doruva_blocks_days = preg_replace( '/[^odx\-]/', '', strtolower( (string) ( $doruva_blocks_item['days'] ?? '' ) ) );
				$doruva_blocks_deg  = substr_count( $doruva_blocks_days, 'd' );
				$doruva_blocks_down = substr_count( $doruva_blocks_days, 'x' );
				?>
				<li class="doruva-blocks-status__item">
					<p class="doruva-blocks-status__name"><?php echo esc_html( $doruva_blocks_item['name'] ); ?></p>
					<?php if ( ! empty( $doruva_blocks_item['uptime'] ) ) : ?>
						<p class="doruva-blocks-status__uptime"><?php echo esc_html( $doruva_blocks_item['uptime'] ); ?></p>
					<?php endif; ?>
					<?php echo $doruva_blocks_bars( $doruva_blocks_days ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from a sanitized day string. ?>
					<?php if ( '' !== $doruva_blocks_days ) : ?>
						<p class="doruva-blocks-sr">
							<?php
							echo esc_html(
								sprintf(
									/* translators: 1: number of days, 2: days with a disruption, 3: days with an outage. */
									__( 'Last %1$d days: %2$d with a partial disruption, %3$d with an outage.', 'doruva-blocks' ),
									strlen( $doruva_blocks_days ),
									$doruva_blocks_deg,
									$doruva_blocks_down
								)
							);
							?>
						</p>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
						<p class="doruva-blocks-status__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( 'full' === $doruva_blocks_layout && ( ! empty( $attributes['note'] ) || ! empty( $attributes['linkText'] ) ) ) : ?>
		<div class="doruva-blocks-status__foot">
			<?php if ( ! empty( $attributes['note'] ) ) : ?>
				<p class="doruva-blocks-status__legend"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php
			if ( ! empty( $attributes['linkText'] ) && ! empty( $attributes['linkUrl'] ) ) {
				printf( '<a class="doruva-blocks-more" href="%1$s">%2$s%3$s</a>', esc_url( $attributes['linkUrl'] ), esc_html( $attributes['linkText'] ), doruva_blocks_arrow() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
			}
			?>
		</div>
	<?php endif; ?>
</div>
