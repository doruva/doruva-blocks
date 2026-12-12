<?php
/**
 * Safety statistics: a live count of days since a date (e.g. the last
 * lost-time injury) and indicator cards with a small trend chart, a target
 * line and the change against the previous period. Every number is in the
 * text; the charts are decorative summaries of the same numbers.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_items = array_values(
	array_filter(
		(array) ( $attributes['items'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && isset( $item['value'] ) && '' !== (string) $item['value'];
		}
	)
);

$doruva_blocks_days = null;
$doruva_blocks_date = sanitize_text_field( (string) ( $attributes['sinceDate'] ?? '' ) );
if ( preg_match( '/^\d{4}-\d{2}-\d{2}$/', $doruva_blocks_date ) ) {
	$doruva_blocks_from = date_create_immutable( $doruva_blocks_date, wp_timezone() );
	$doruva_blocks_now  = current_datetime();
	if ( $doruva_blocks_from && $doruva_blocks_from <= $doruva_blocks_now ) {
		$doruva_blocks_days = (int) $doruva_blocks_from->diff( $doruva_blocks_now )->days;
	}
}

if ( ! $doruva_blocks_items && null === $doruva_blocks_days ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add indicators or a start date in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

if ( ! function_exists( 'doruva_blocks_num_list' ) ) {
	/**
	 * Parses "0,58; 0,47; 0.39" or "0.58, 0.47" into floats.
	 *
	 * @param string $text Values separated by ; or | (or commas when decimals use a dot).
	 * @return float[]
	 */
	function doruva_blocks_num_list( $text ) {
		$text  = trim( (string) $text );
		$parts = preg_split( false !== strpbrk( $text, ';|' ) ? '/[;|]/' : '/,(?=\s|\d)/', $text );
		$out   = array();
		foreach ( (array) $parts as $p ) {
			$p = trim( str_replace( ',', '.', trim( $p ) ) );
			if ( is_numeric( $p ) ) {
				$out[] = (float) $p;
			}
		}
		return $out;
	}
}

$doruva_blocks_tone    = 'dark' === ( $attributes['tone'] ?? 'light' ) ? 'dark' : 'light';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-hse tone-' . $doruva_blocks_tone ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( null !== $doruva_blocks_days ) : ?>
		<div class="doruva-blocks-hse__since">
			<p class="doruva-blocks-hse__days"><span data-doruva-blocks-count="<?php echo esc_attr( $doruva_blocks_days ); ?>" data-decimals="0"><?php echo esc_html( doruva_blocks_number( $doruva_blocks_days ) ); ?></span></p>
			<div class="doruva-blocks-hse__since-text">
				<p class="doruva-blocks-hse__since-label"><?php echo esc_html( '' !== (string) ( $attributes['sinceLabel'] ?? '' ) ? $attributes['sinceLabel'] : __( 'days without a lost-time injury', 'doruva-blocks' ) ); ?></p>
				<p class="doruva-blocks-hse__since-note">
					<?php
					/* translators: %s: date. */
					echo esc_html( sprintf( __( 'Counted since %s, updated every day.', 'doruva-blocks' ), wp_date( get_option( 'date_format' ), $doruva_blocks_from->getTimestamp() ) ) );
					if ( ! empty( $attributes['sinceNote'] ) ) {
						echo ' ' . doruva_blocks_text( $attributes['sinceNote'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses().
					}
					?>
				</p>
			</div>
		</div>
	<?php endif; ?>
	<?php if ( $doruva_blocks_items ) : ?>
		<ul class="doruva-blocks-hse__list">
			<?php
			foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
				$doruva_blocks_dec    = max( 0, min( 3, (int) ( $doruva_blocks_item['decimals'] ?? 0 ) ) );
				$doruva_blocks_val    = (float) str_replace( ',', '.', (string) $doruva_blocks_item['value'] );
				$doruva_blocks_trend  = doruva_blocks_num_list( $doruva_blocks_item['trend'] ?? '' );
				$doruva_blocks_labels = array_values( array_filter( array_map( 'trim', explode( ',', (string) ( $doruva_blocks_item['trendLabels'] ?? '' ) ) ), 'strlen' ) );
				$doruva_blocks_lower  = ! empty( $doruva_blocks_item['lowerIsBetter'] );
				$doruva_blocks_target = isset( $doruva_blocks_item['target'] ) && '' !== (string) $doruva_blocks_item['target'] ? (float) str_replace( ',', '.', (string) $doruva_blocks_item['target'] ) : null;
				$doruva_blocks_delta  = '';
				$doruva_blocks_good   = '';
				if ( count( $doruva_blocks_trend ) > 1 ) {
					$doruva_blocks_prev = $doruva_blocks_trend[ count( $doruva_blocks_trend ) - 2 ];
					$doruva_blocks_last = $doruva_blocks_trend[ count( $doruva_blocks_trend ) - 1 ];
					if ( 0.0 !== $doruva_blocks_prev ) {
						$doruva_blocks_pct   = ( $doruva_blocks_last - $doruva_blocks_prev ) / abs( $doruva_blocks_prev ) * 100;
						$doruva_blocks_good  = ( $doruva_blocks_pct < 0 ) === $doruva_blocks_lower ? 'is-better' : 'is-worse';
						$doruva_blocks_since = isset( $doruva_blocks_labels[ count( $doruva_blocks_trend ) - 2 ] ) ? $doruva_blocks_labels[ count( $doruva_blocks_trend ) - 2 ] : __( 'the previous period', 'doruva-blocks' );
						/* translators: 1: signed percentage change, 2: previous period, e.g. 2024. */
						$doruva_blocks_delta = sprintf( __( '%1$s against %2$s', 'doruva-blocks' ), ( $doruva_blocks_pct > 0 ? '+' : '−' ) . doruva_blocks_number( abs( $doruva_blocks_pct ), 0 ) . ' %', $doruva_blocks_since );
					}
				}
				?>
				<li class="doruva-blocks-hse__item">
					<p class="doruva-blocks-hse__label"><?php echo doruva_blocks_text( $doruva_blocks_item['label'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<p class="doruva-blocks-hse__value">
						<span data-doruva-blocks-count="<?php echo esc_attr( $doruva_blocks_val ); ?>" data-decimals="<?php echo esc_attr( $doruva_blocks_dec ); ?>"><?php echo esc_html( doruva_blocks_number( $doruva_blocks_val, $doruva_blocks_dec ) ); ?></span>
						<?php if ( ! empty( $doruva_blocks_item['unit'] ) ) : ?>
							<span class="doruva-blocks-hse__unit"><?php echo esc_html( $doruva_blocks_item['unit'] ); ?></span>
						<?php endif; ?>
					</p>
					<?php if ( $doruva_blocks_delta ) : ?>
						<p class="doruva-blocks-hse__delta <?php echo esc_attr( $doruva_blocks_good ); ?>"><?php echo esc_html( $doruva_blocks_delta ); ?></p>
					<?php endif; ?>
					<?php
					if ( count( $doruva_blocks_trend ) > 1 ) :
						$doruva_blocks_max = max( array_merge( $doruva_blocks_trend, null !== $doruva_blocks_target ? array( $doruva_blocks_target ) : array() ) );
						$doruva_blocks_max = $doruva_blocks_max > 0 ? $doruva_blocks_max : 1;
						$doruva_blocks_n   = count( $doruva_blocks_trend );
						$doruva_blocks_bw  = 200 / $doruva_blocks_n;
						$doruva_blocks_svg = '';
						foreach ( $doruva_blocks_trend as $doruva_blocks_k => $doruva_blocks_t ) {
							$doruva_blocks_h    = max( 1.5, $doruva_blocks_t / $doruva_blocks_max * 52 );
							$doruva_blocks_svg .= sprintf( '<rect class="bar%5$s" x="%1$.1f" y="%2$.1f" width="%3$.1f" height="%4$.1f"/>', $doruva_blocks_k * $doruva_blocks_bw + 3, 58 - $doruva_blocks_h, $doruva_blocks_bw - 6, $doruva_blocks_h, $doruva_blocks_k === $doruva_blocks_n - 1 ? ' is-last' : '' );
							if ( isset( $doruva_blocks_labels[ $doruva_blocks_k ] ) ) {
								$doruva_blocks_svg .= sprintf( '<text x="%.1f" y="72" text-anchor="middle">%s</text>', $doruva_blocks_k * $doruva_blocks_bw + $doruva_blocks_bw / 2, esc_html( $doruva_blocks_labels[ $doruva_blocks_k ] ) );
							}
						}
						if ( null !== $doruva_blocks_target ) {
							$doruva_blocks_ty   = 58 - $doruva_blocks_target / $doruva_blocks_max * 52;
							$doruva_blocks_svg .= sprintf( '<path class="target" d="M0 %1$.1fH200"/>', $doruva_blocks_ty );
						}
						?>
						<svg class="doruva-blocks-hse__chart" viewBox="0 0 200 76" aria-hidden="true" focusable="false"><path class="base" d="M0 58.5H200"/><?php echo $doruva_blocks_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Numbers and esc_html() labels. ?></svg>
					<?php endif; ?>
					<?php if ( null !== $doruva_blocks_target || ! empty( $doruva_blocks_item['note'] ) ) : ?>
						<p class="doruva-blocks-hse__note">
							<?php
							if ( null !== $doruva_blocks_target ) {
								/* translators: %s: target value. */
								echo '<span class="doruva-blocks-hse__target">' . esc_html( sprintf( __( 'Target %s', 'doruva-blocks' ), doruva_blocks_number( $doruva_blocks_target, $doruva_blocks_dec ) ) ) . '</span> ';
							}
							echo doruva_blocks_text( $doruva_blocks_item['note'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses().
							?>
						</p>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</div>
