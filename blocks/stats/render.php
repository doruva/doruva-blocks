<?php
/**
 * Key figures. The final value is always in the HTML; the view script only
 * counts up when the figure is about to enter the viewport.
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

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add figures in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols    = max( 1, min( 4, (int) ( $attributes['columns'] ?? 4 ) ) );
$doruva_blocks_tone    = 'dark' === ( $attributes['tone'] ?? 'light' ) ? 'dark' : 'light';
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array( 'class' => 'doruva-blocks-stats tone-' . $doruva_blocks_tone . ' cols-' . $doruva_blocks_cols )
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<dl class="doruva-blocks-stats__list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_dec = max( 0, min( 3, (int) ( $doruva_blocks_item['decimals'] ?? 0 ) ) );
			$doruva_blocks_val = (float) str_replace( ',', '.', (string) $doruva_blocks_item['value'] );
			?>
			<div class="doruva-blocks-stats__item">
				<dt class="doruva-blocks-stats__label"><?php echo doruva_blocks_text( $doruva_blocks_item['label'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dt>
				<dd class="doruva-blocks-stats__value">
					<?php if ( ! empty( $doruva_blocks_item['prefix'] ) ) : ?>
						<span class="doruva-blocks-stats__affix"><?php echo esc_html( $doruva_blocks_item['prefix'] ); ?></span>
					<?php endif; ?>
					<span class="doruva-blocks-stats__num" data-doruva-blocks-count="<?php echo esc_attr( $doruva_blocks_val ); ?>" data-decimals="<?php echo esc_attr( $doruva_blocks_dec ); ?>"><?php echo esc_html( doruva_blocks_number( $doruva_blocks_val, $doruva_blocks_dec ) ); ?></span>
					<?php if ( ! empty( $doruva_blocks_item['suffix'] ) ) : ?>
						<span class="doruva-blocks-stats__affix"><?php echo esc_html( $doruva_blocks_item['suffix'] ); ?></span>
					<?php endif; ?>
				</dd>
				<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
					<dd class="doruva-blocks-stats__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</dl>
</div>
