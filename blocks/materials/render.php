<?php
/**
 * Material palette: large samples with name, origin, finish and use.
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
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add materials in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols  = max( 2, min( 6, (int) ( $attributes['columns'] ?? 4 ) ) );
$doruva_blocks_shape = in_array( $attributes['shape'] ?? '', array( 'square', 'tall', 'arch' ), true ) ? $attributes['shape'] : 'square';
$doruva_blocks_rows  = array(
	'origin' => __( 'Origin', 'doruva-blocks' ),
	'finish' => __( 'Finish', 'doruva-blocks' ),
	'use'    => __( 'Used for', 'doruva-blocks' ),
);

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-materials shape-' . $doruva_blocks_shape,
		'style' => '--doruva-blocks-materials-cols:' . $doruva_blocks_cols . ';',
	)
);
?>
<ul <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> role="list">
	<?php foreach ( $doruva_blocks_items as $doruva_blocks_n => $doruva_blocks_item ) : ?>
		<li class="doruva-blocks-materials__item">
			<span class="doruva-blocks-materials__sample">
				<?php
				$doruva_blocks_img = doruva_blocks_image(
					(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
					'medium_large',
					array(
						'class' => 'doruva-blocks-materials__img',
						'sizes' => '(min-width: 782px) 25vw, 50vw',
						'alt'   => '',
					)
				);
				echo $doruva_blocks_img ? $doruva_blocks_img : '<span class="doruva-blocks-materials__blank" aria-hidden="true"></span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
				?>
				<span class="doruva-blocks-materials__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
			</span>
			<span class="doruva-blocks-materials__name"><?php echo doruva_blocks_text( $doruva_blocks_item['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
			<dl class="doruva-blocks-materials__data">
				<?php foreach ( $doruva_blocks_rows as $doruva_blocks_key => $doruva_blocks_label ) : ?>
					<?php if ( ! empty( $doruva_blocks_item[ $doruva_blocks_key ] ) ) : ?>
						<div><dt><?php echo esc_html( $doruva_blocks_label ); ?></dt><dd><?php echo esc_html( $doruva_blocks_item[ $doruva_blocks_key ] ); ?></dd></div>
					<?php endif; ?>
				<?php endforeach; ?>
			</dl>
		</li>
	<?php endforeach; ?>
</ul>
