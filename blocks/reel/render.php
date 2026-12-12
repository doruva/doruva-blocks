<?php
/**
 * Still reel: frames that cross-fade in turn, with a frame counter and a
 * progress line. The first frame is a normal image; the others are layered
 * behind it. Without JavaScript or with reduced motion only the first frame
 * is visible, and it is complete on its own.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_frames = array_values(
	array_filter(
		(array) ( $attributes['frames'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['mediaId'] ) && wp_attachment_is_image( (int) $item['mediaId'] );
		}
	)
);

if ( ! $doruva_blocks_frames ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add frames in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_aspects  = array( '16/10', '16/9', '4/5', '1/1', '3/2', '21/9' );
$doruva_blocks_aspect   = in_array( $attributes['aspect'] ?? '', $doruva_blocks_aspects, true ) ? $attributes['aspect'] : '16/10';
$doruva_blocks_interval = max( 1.2, min( 10, (float) ( $attributes['interval'] ?? 2.4 ) ) );
$doruva_blocks_priority = ! empty( $attributes['priority'] );
$doruva_blocks_total    = count( $doruva_blocks_frames );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                   => 'doruva-blocks-reel',
		'style'                   => '--doruva-blocks-reel-aspect:' . $doruva_blocks_aspect . ';--doruva-blocks-reel-t:' . $doruva_blocks_interval . 's;',
		'data-doruva-blocks-reel' => (string) $doruva_blocks_interval,
	)
);
?>
<figure <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-reel__stage">
		<?php
		foreach ( $doruva_blocks_frames as $doruva_blocks_i => $doruva_blocks_frame ) :
			$doruva_blocks_attr = array(
				'class' => 'doruva-blocks-reel__img',
				'sizes' => '(min-width: 1200px) 1100px, 100vw',
			);
			if ( 0 === $doruva_blocks_i && $doruva_blocks_priority ) {
				$doruva_blocks_attr['loading']       = false;
				$doruva_blocks_attr['fetchpriority'] = 'high';
			}
			?>
			<div class="doruva-blocks-reel__frame<?php echo 0 === $doruva_blocks_i ? ' is-on' : ''; ?>" data-caption="<?php echo esc_attr( $doruva_blocks_frame['caption'] ?? '' ); ?>">
				<?php echo doruva_blocks_image( (int) $doruva_blocks_frame['mediaId'], 'large', $doruva_blocks_attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
			</div>
		<?php endforeach; ?>
		<?php if ( $doruva_blocks_total > 1 ) : ?>
			<span class="doruva-blocks-reel__bar" aria-hidden="true"><span></span></span>
		<?php endif; ?>
	</div>
	<figcaption class="doruva-blocks-reel__caption">
		<?php if ( ! empty( $attributes['label'] ) ) : ?>
			<span class="doruva-blocks-reel__label"><?php echo esc_html( $attributes['label'] ); ?></span>
		<?php endif; ?>
		<span class="doruva-blocks-reel__text"><?php echo esc_html( $doruva_blocks_frames[0]['caption'] ?? '' ); ?></span>
		<?php if ( $doruva_blocks_total > 1 ) : ?>
			<span class="doruva-blocks-reel__count" aria-hidden="true"><span class="doruva-blocks-reel__now">01</span> / <?php echo esc_html( str_pad( (string) $doruva_blocks_total, 2, '0', STR_PAD_LEFT ) ); ?></span>
		<?php endif; ?>
	</figcaption>
</figure>
