<?php
/**
 * Tabs. Without JavaScript every panel is visible with its own heading;
 * the view script turns the list into an ARIA tablist.
 *
 * @package Doruva_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_items = array_values(
	array_filter(
		(array) ( $attributes['items'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add tabs in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-tabs-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-tabs' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-tabs>
	<div class="doruva-blocks-tabs__list" data-label="<?php echo esc_attr( $attributes['label'] ?? '' ); ?>" hidden>
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) : ?>
			<button type="button" class="doruva-blocks-tabs__tab" id="<?php echo esc_attr( $doruva_blocks_uid . '-tab-' . $doruva_blocks_i ); ?>" data-panel="<?php echo esc_attr( $doruva_blocks_uid . '-panel-' . $doruva_blocks_i ); ?>">
				<span class="doruva-blocks-tabs__index"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="doruva-blocks-tabs__text"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></span>
			</button>
		<?php endforeach; ?>
	</div>
	<div class="doruva-blocks-tabs__panels">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_points = doruva_blocks_lines( $doruva_blocks_item['points'] ?? '' );
			$doruva_blocks_img    = doruva_blocks_image(
				(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
				'large',
				array(
					'class' => 'doruva-blocks-tabs__img',
					'sizes' => '(max-width: 782px) 100vw, 40vw',
				)
			);
			?>
			<section class="doruva-blocks-tabs__panel<?php echo $doruva_blocks_img ? ' has-media' : ''; ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-panel-' . $doruva_blocks_i ); ?>">
				<div class="doruva-blocks-tabs__body">
					<p class="doruva-blocks-tabs__kicker"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></p>
					<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
						<h3 class="doruva-blocks-tabs__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
						<p class="doruva-blocks-tabs__desc"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( $doruva_blocks_points ) : ?>
						<ul class="doruva-blocks-tabs__points">
							<?php foreach ( $doruva_blocks_points as $doruva_blocks_point ) : ?>
								<li><?php echo doruva_blocks_text( $doruva_blocks_point ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php
					if ( ! empty( $doruva_blocks_item['linkText'] ) && ! empty( $doruva_blocks_item['linkUrl'] ) ) {
						printf(
							'<a class="doruva-blocks-more" href="%1$s">%2$s%3$s</a>',
							esc_url( $doruva_blocks_item['linkUrl'] ),
							esc_html( $doruva_blocks_item['linkText'] ),
							doruva_blocks_arrow() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
						);
					}
					?>
				</div>
				<?php if ( $doruva_blocks_img ) : ?>
					<figure class="doruva-blocks-tabs__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></figure>
				<?php endif; ?>
			</section>
		<?php endforeach; ?>
	</div>
</div>
