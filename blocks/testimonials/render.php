<?php
/**
 * Testimonials carousel on native scroll snapping. Swipe, scroll and
 * keyboard work without JavaScript; the view script adds buttons and a counter.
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
			return is_array( $item ) && ! empty( $item['quote'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add quotes in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_tone    = 'dark' === ( $attributes['tone'] ?? 'light' ) ? 'dark' : 'light';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-quotes tone-' . $doruva_blocks_tone ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-carousel>
	<div class="doruva-blocks-quotes__track" tabindex="0" aria-label="<?php esc_attr_e( 'Client quotes', 'doruva-blocks' ); ?>" role="region">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_img = doruva_blocks_image(
				(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
				'thumbnail',
				array(
					'class' => 'doruva-blocks-quote__img',
					'sizes' => '64px',
					'alt'   => '',
				)
			);
			?>
			<figure class="doruva-blocks-quote">
				<svg class="doruva-blocks-quote__mark" viewBox="0 0 48 36" width="48" height="36" aria-hidden="true" focusable="false"><path d="M0 36V22C0 9 7 2 20 0l2 5C14 8 11 12 11 18h9v18H0zm26 0V22C26 9 33 2 46 0l2 5c-8 3-11 7-11 13h9v18H26z" fill="currentColor"/></svg>
				<blockquote class="doruva-blocks-quote__text"><p><?php echo doruva_blocks_text( $doruva_blocks_item['quote'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p></blockquote>
				<figcaption class="doruva-blocks-quote__by">
					<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
					<span class="doruva-blocks-quote__who">
						<span class="doruva-blocks-quote__name"><?php echo esc_html( $doruva_blocks_item['name'] ?? '' ); ?></span>
						<span class="doruva-blocks-quote__role"><?php echo esc_html( trim( ( $doruva_blocks_item['role'] ?? '' ) . ( ! empty( $doruva_blocks_item['company'] ) ? ', ' . $doruva_blocks_item['company'] : '' ), ', ' ) ); ?></span>
					</span>
				</figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</div>
