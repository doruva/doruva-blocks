<?php
/**
 * Finish swatches: a radio group styled as material samples. Choosing a
 * swatch shows its description; nothing is ordered or priced. Works without
 * JavaScript (CSS :checked / :has); without :has support every description
 * stays visible.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_items = array_slice(
	array_values(
		array_filter(
			(array) ( $attributes['items'] ?? array() ),
			static function ( $item ) {
				return is_array( $item ) && ! empty( $item['name'] );
			}
		)
	),
	0,
	10
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add finishes in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_uid   = wp_unique_id( 'doruva-blocks-sw-' );
$doruva_blocks_size  = in_array( $attributes['size'] ?? 'medium', array( 'small', 'medium', 'large' ), true ) ? $attributes['size'] : 'medium';
$doruva_blocks_label = trim( (string) ( $attributes['label'] ?? '' ) );

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-swatches is-' . $doruva_blocks_size ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<fieldset class="doruva-blocks-swatches__set">
		<legend class="doruva-blocks-swatches__legend"><?php echo esc_html( $doruva_blocks_label ? $doruva_blocks_label : __( 'Finishes', 'doruva-blocks' ) ); ?></legend>
		<div class="doruva-blocks-swatches__options">
			<?php
			foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
				$doruva_blocks_id    = $doruva_blocks_uid . '-' . $doruva_blocks_i;
				$doruva_blocks_hex   = sanitize_hex_color( (string) ( $doruva_blocks_item['color'] ?? '' ) );
				$doruva_blocks_thumb = doruva_blocks_image(
					(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
					'thumbnail',
					array(
						'class' => 'doruva-blocks-swatch__img',
						'alt'   => '',
						'sizes' => '96px',
					)
				);
				?>
				<div class="doruva-blocks-swatch">
					<input class="doruva-blocks-swatch__input" type="radio" name="<?php echo esc_attr( $doruva_blocks_uid ); ?>" id="<?php echo esc_attr( $doruva_blocks_id ); ?>" value="<?php echo esc_attr( $doruva_blocks_i ); ?>"<?php checked( 0, $doruva_blocks_i ); ?> aria-describedby="<?php echo esc_attr( $doruva_blocks_id ); ?>-d">
					<label class="doruva-blocks-swatch__label" for="<?php echo esc_attr( $doruva_blocks_id ); ?>">
						<span class="doruva-blocks-swatch__chip"<?php echo $doruva_blocks_hex ? ' style="--doruva-blocks-sw:' . esc_attr( $doruva_blocks_hex ) . '"' : ''; ?>><?php echo $doruva_blocks_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?></span>
						<span class="doruva-blocks-swatch__name"><?php echo esc_html( $doruva_blocks_item['name'] ); ?></span>
					</label>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="doruva-blocks-swatches__details">
			<?php foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) : ?>
				<div class="doruva-blocks-swatches__detail" id="<?php echo esc_attr( $doruva_blocks_uid . '-' . $doruva_blocks_i ); ?>-d">
					<p class="doruva-blocks-swatches__detail-name"><?php echo esc_html( $doruva_blocks_item['name'] ); ?><?php echo ! empty( $doruva_blocks_item['tag'] ) ? ' <span>' . esc_html( $doruva_blocks_item['tag'] ) . '</span>' : ''; ?></p>
					<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
						<p class="doruva-blocks-swatches__detail-text"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</fieldset>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-swatches__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
