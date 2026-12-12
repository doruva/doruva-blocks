<?php
/**
 * Key facts as a definition list (plain, quotable entity facts).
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
			return is_array( $item ) && ! empty( $item['term'] ) && isset( $item['value'] ) && '' !== $item['value'];
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add facts in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols    = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-facts cols-' . $doruva_blocks_cols ) );
?>
<dl <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php foreach ( $doruva_blocks_items as $doruva_blocks_item ) : ?>
		<div class="doruva-blocks-facts__item">
			<dt><?php echo esc_html( $doruva_blocks_item['term'] ); ?></dt>
			<dd><?php echo doruva_blocks_text( $doruva_blocks_item['value'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd>
		</div>
	<?php endforeach; ?>
</dl>
