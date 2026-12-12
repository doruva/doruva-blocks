<?php
/**
 * Product cards: a catalogue grid (or a horizontal lookbook rail) for products
 * that are presented without a shop. Each card can carry a second photo (a
 * second angle or a detail) that settles in on hover and keyboard focus.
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
			return is_array( $item ) && ! empty( $item['title'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add products in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'rail' === ( $attributes['layout'] ?? 'grid' ) ? 'rail' : 'grid';
$doruva_blocks_cols   = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_level  = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_label  = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_sizes  = 'rail' === $doruva_blocks_layout ? '(max-width: 782px) 78vw, 30vw' : '(max-width: 599px) 100vw, (max-width: 1023px) 50vw, ' . round( 100 / $doruva_blocks_cols ) . 'vw';

$doruva_blocks_extra = array( 'class' => 'doruva-blocks-products is-' . $doruva_blocks_layout . ' cols-' . $doruva_blocks_cols );
if ( 'rail' === $doruva_blocks_layout ) {
	// A scrollable region must be reachable and named for keyboard and screen reader users.
	$doruva_blocks_extra['role']       = 'region';
	$doruva_blocks_extra['tabindex']   = '0';
	$doruva_blocks_extra['aria-label'] = $doruva_blocks_label ? $doruva_blocks_label : __( 'Products', 'doruva-blocks' );
}
$doruva_blocks_wrapper = get_block_wrapper_attributes( $doruva_blocks_extra );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-products__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_url  = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_main = doruva_blocks_image( (int) ( $doruva_blocks_item['mediaId'] ?? 0 ), 'large', array( 'class' => 'doruva-blocks-product__img', 'sizes' => $doruva_blocks_sizes ) );
			$doruva_blocks_alt  = doruva_blocks_image(
				(int) ( $doruva_blocks_item['mediaAltId'] ?? 0 ),
				'large',
				array(
					'class' => 'doruva-blocks-product__img is-alt',
					'sizes' => $doruva_blocks_sizes,
					'alt'   => '',
				)
			);
			$doruva_blocks_swatches = array();
			foreach ( doruva_blocks_lines( $doruva_blocks_item['swatches'] ?? '' ) as $doruva_blocks_line ) {
				$doruva_blocks_bits = array_map( 'trim', explode( '|', $doruva_blocks_line ) );
				$doruva_blocks_hex  = isset( $doruva_blocks_bits[1] ) ? sanitize_hex_color( $doruva_blocks_bits[1] ) : '';
				if ( '' !== $doruva_blocks_bits[0] ) {
					$doruva_blocks_swatches[] = array( $doruva_blocks_bits[0], $doruva_blocks_hex ? $doruva_blocks_hex : '' );
				}
			}
			?>
			<li class="doruva-blocks-product<?php echo $doruva_blocks_alt ? ' has-alt' : ''; ?>">
				<div class="doruva-blocks-product__media">
					<?php echo $doruva_blocks_main; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
					<?php echo $doruva_blocks_alt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
					<?php if ( ! empty( $doruva_blocks_item['badge'] ) ) : ?>
						<span class="doruva-blocks-product__badge"><?php echo esc_html( $doruva_blocks_item['badge'] ); ?></span>
					<?php endif; ?>
				</div>
				<div class="doruva-blocks-product__body">
					<?php if ( ! empty( $doruva_blocks_item['collection'] ) ) : ?>
						<p class="doruva-blocks-product__collection"><?php echo esc_html( $doruva_blocks_item['collection'] ); ?></p>
					<?php endif; ?>
					<h<?php echo (int) $doruva_blocks_level; ?> class="doruva-blocks-product__title">
						<?php if ( $doruva_blocks_url ) : ?>
							<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $doruva_blocks_item['title'] ); ?>
						<?php endif; ?>
					</h<?php echo (int) $doruva_blocks_level; ?>>
					<?php if ( ! empty( $doruva_blocks_item['material'] ) ) : ?>
						<p class="doruva-blocks-product__material"><?php echo doruva_blocks_text( $doruva_blocks_item['material'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<div class="doruva-blocks-product__foot">
						<?php if ( ! empty( $doruva_blocks_item['price'] ) ) : ?>
							<p class="doruva-blocks-product__price">
								<?php if ( ! empty( $doruva_blocks_item['priceNote'] ) ) : ?>
									<span class="doruva-blocks-product__price-note"><?php echo esc_html( $doruva_blocks_item['priceNote'] ); ?></span>
								<?php endif; ?>
								<span class="doruva-blocks-product__price-value"><?php echo esc_html( $doruva_blocks_item['price'] ); ?></span>
							</p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_swatches ) : ?>
							<ul class="doruva-blocks-product__swatches" role="list" aria-label="<?php esc_attr_e( 'Available finishes', 'doruva-blocks' ); ?>">
								<?php foreach ( $doruva_blocks_swatches as $doruva_blocks_sw ) : ?>
									<li title="<?php echo esc_attr( $doruva_blocks_sw[0] ); ?>"<?php echo $doruva_blocks_sw[1] ? ' style="--doruva-blocks-sw:' . esc_attr( $doruva_blocks_sw[1] ) . '"' : ''; ?>><span class="doruva-blocks-sr"><?php echo esc_html( $doruva_blocks_sw[0] ); ?></span></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
					</div>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
