<?php
/**
 * Hero block. Inner blocks hold the heading, text and buttons; the block adds
 * the art-directed photo (eager, high fetch priority: it is usually the LCP
 * element) and an optional key-figures card. Variants: framed or full-bleed
 * (text over the photo) and split (text on the page colour beside the photo).
 *
 * @package Doruva_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var string   $content    Inner blocks HTML.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_variant = in_array( $attributes['variant'] ?? 'framed', array( 'framed', 'full', 'split' ), true ) ? $attributes['variant'] : 'framed';
$doruva_blocks_height  = in_array( $attributes['height'] ?? 'tall', array( 'tall', 'medium', 'short' ), true ) ? $attributes['height'] : 'tall';
$doruva_blocks_overlay = max( 0, min( 90, (int) ( $attributes['overlay'] ?? 60 ) ) ) / 100;
$doruva_blocks_fx      = max( 0, min( 100, (float) ( $attributes['focalX'] ?? 50 ) ) );
$doruva_blocks_fy      = max( 0, min( 100, (float) ( $attributes['focalY'] ?? 50 ) ) );
$doruva_blocks_items   = array_filter(
	(array) ( $attributes['asideItems'] ?? array() ),
	static function ( $item ) {
		return is_array( $item ) && ( ! empty( $item['value'] ) || ! empty( $item['label'] ) );
	}
);

// The first hero on a page is usually the LCP element: load it eagerly with high priority.
$doruva_blocks_priority = ! isset( $attributes['priority'] ) || ! empty( $attributes['priority'] );

$doruva_blocks_image = doruva_blocks_image(
	(int) ( $attributes['mediaId'] ?? 0 ),
	'full',
	array(
		'class'         => 'doruva-blocks-hero__img',
		'sizes'         => 'split' === $doruva_blocks_variant ? '(max-width: 782px) 100vw, 50vw' : ( 'framed' === $doruva_blocks_variant ? '(max-width: 782px) 100vw, calc(100vw - 32px)' : '100vw' ),
		'loading'       => $doruva_blocks_priority ? false : 'lazy',
		'fetchpriority' => $doruva_blocks_priority ? 'high' : 'auto',
		'decoding'      => $doruva_blocks_priority ? 'sync' : 'async',
		'style'         => sprintf( 'object-position:%s%% %s%%', $doruva_blocks_fx, $doruva_blocks_fy ),
	)
);

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-hero is-' . $doruva_blocks_variant . ' is-' . $doruva_blocks_height . ( $doruva_blocks_image ? ' has-media' : '' ),
		'style' => '--doruva-blocks-hero-overlay:' . $doruva_blocks_overlay . ';',
	)
);
?>
<section <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_image ) : ?>
		<div class="doruva-blocks-hero__media">
			<?php echo $doruva_blocks_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
		</div>
	<?php endif; ?>
	<div class="doruva-blocks-hero__inner">
		<div class="doruva-blocks-hero__content">
			<?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Inner blocks are rendered and escaped by their own blocks. ?>
		</div>
		<?php if ( $doruva_blocks_items ) : ?>
			<aside class="doruva-blocks-hero__aside" aria-label="<?php echo esc_attr( $attributes['asideTitle'] ? wp_strip_all_tags( $attributes['asideTitle'] ) : __( 'Key figures', 'doruva-blocks' ) ); ?>">
				<?php if ( ! empty( $attributes['asideTitle'] ) ) : ?>
					<p class="doruva-blocks-hero__aside-title"><?php echo esc_html( $attributes['asideTitle'] ); ?></p>
				<?php endif; ?>
				<dl class="doruva-blocks-hero__facts">
					<?php foreach ( $doruva_blocks_items as $doruva_blocks_item ) : ?>
						<div class="doruva-blocks-hero__fact">
							<dt><?php echo esc_html( $doruva_blocks_item['label'] ?? '' ); ?></dt>
							<dd><?php echo esc_html( $doruva_blocks_item['value'] ?? '' ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</aside>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $attributes['scrollCue'] ) ) : ?>
		<span class="doruva-blocks-hero__cue" aria-hidden="true"></span>
	<?php endif; ?>
</section>
