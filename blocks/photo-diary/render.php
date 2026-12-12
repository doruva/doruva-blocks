<?php
/**
 * Photo diary: photos as taped prints in a notebook, each with a date, a
 * place and a short caption.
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
			return is_array( $item ) && ! empty( $item['mediaId'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add photos in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout  = in_array( $attributes['layout'] ?? 'scatter', array( 'scatter', 'grid', 'strip' ), true ) ? $attributes['layout'] : 'scatter';
$doruva_blocks_cols    = max( 2, min( 5, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-diary is-' . $doruva_blocks_layout,
		'style' => '--doruva-blocks-diary-cols:' . $doruva_blocks_cols,
	)
);
$doruva_blocks_sizes   = 'strip' === $doruva_blocks_layout ? '(min-width: 1000px) 22vw, 60vw' : '(min-width: 1000px) ' . (int) round( 100 / $doruva_blocks_cols ) . 'vw, 50vw';
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-diary__list">
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_item ) : ?>
			<li class="doruva-blocks-diary__item">
				<figure class="doruva-blocks-diary__print">
					<?php echo doruva_blocks_image( (int) $doruva_blocks_item['mediaId'], 'large', array( 'class' => 'doruva-blocks-diary__img', 'sizes' => $doruva_blocks_sizes ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
					<?php if ( ! empty( $doruva_blocks_item['caption'] ) || ! empty( $doruva_blocks_item['date'] ) || ! empty( $doruva_blocks_item['place'] ) ) : ?>
						<figcaption class="doruva-blocks-diary__caption">
							<?php if ( ! empty( $doruva_blocks_item['date'] ) || ! empty( $doruva_blocks_item['place'] ) ) : ?>
								<span class="doruva-blocks-diary__when"><?php echo esc_html( trim( ( $doruva_blocks_item['date'] ?? '' ) . ( ! empty( $doruva_blocks_item['place'] ) ? ' · ' . $doruva_blocks_item['place'] : '' ), ' ·' ) ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_item['caption'] ) ) : ?>
								<span class="doruva-blocks-diary__text"><?php echo doruva_blocks_text( $doruva_blocks_item['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
							<?php endif; ?>
						</figcaption>
					<?php endif; ?>
				</figure>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
