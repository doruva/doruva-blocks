<?php
/**
 * Product tour: tabs with a drawn interface screen in a browser or phone
 * frame. Without JavaScript every panel is listed with its own heading; the
 * view script turns the labels into an ARIA tablist. A single item renders
 * one framed screen (for example in a hero).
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
			return is_array( $item ) && ( ! empty( $item['label'] ) || ! empty( $item['svg'] ) || ! empty( $item['mediaId'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add screens in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_single  = 1 === count( $doruva_blocks_items );
$doruva_blocks_layout  = in_array( $attributes['layout'] ?? 'side', array( 'side', 'stacked' ), true ) ? $attributes['layout'] : 'side';
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-tour-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-tour is-' . $doruva_blocks_layout . ( $doruva_blocks_single ? ' is-single' : '' ) ) );

/**
 * Prints one framed screen.
 *
 * @param array  $item  Item.
 * @param string $svg   Key of the SVG field.
 * @param string $frame Frame type.
 * @param bool   $first Whether this is the first screen of the block.
 */
$doruva_blocks_screen = static function ( $item, $svg, $frame, $first ) {
	$markup = doruva_blocks_screen_svg( $item[ $svg ] ?? '' );
	if ( '' === $markup && 'svg' === $svg ) {
		$markup = doruva_blocks_image(
			(int) ( $item['mediaId'] ?? 0 ),
			'large',
			array(
				'class'   => 'doruva-blocks-tour__img',
				'sizes'   => '(max-width: 782px) 100vw, 60vw',
				'alt'     => '',
				'loading' => $first ? false : 'lazy',
			)
		);
	} elseif ( '' !== $markup ) {
		$markup = preg_replace( '/<svg\b/i', '<svg aria-hidden="true" focusable="false"', $markup, 1 );
	}
	if ( '' === $markup ) {
		return;
	}
	$alt = trim( (string) ( 'svg' === $svg ? ( $item['alt'] ?? '' ) : ( $item['alt2'] ?? '' ) ) );
	echo '<div class="doruva-blocks-tour__frame is-' . esc_attr( $frame ) . '"' . ( '' !== $alt ? ' role="img" aria-label="' . esc_attr( $alt ) . '"' : '' ) . '>';
	if ( 'browser' === $frame ) {
		echo '<div class="doruva-blocks-tour__chrome" aria-hidden="true"><span></span><span></span><span></span>';
		if ( ! empty( $item['address'] ) ) {
			echo '<span class="doruva-blocks-tour__address">' . esc_html( $item['address'] ) . '</span>';
		}
		echo '</div>';
	}
	echo '<div class="doruva-blocks-tour__canvas">' . $markup . '</div></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized with wp_kses() / wp_get_attachment_image().
};
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-tabs>
	<?php if ( ! $doruva_blocks_single ) : ?>
		<div class="doruva-blocks-tabs__list doruva-blocks-tour__list" data-label="<?php echo esc_attr( $attributes['label'] ?? '' ); ?>" hidden>
			<?php foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) : ?>
				<button type="button" class="doruva-blocks-tabs__tab doruva-blocks-tour__tab" id="<?php echo esc_attr( $doruva_blocks_uid . '-tab-' . $doruva_blocks_i ); ?>" data-panel="<?php echo esc_attr( $doruva_blocks_uid . '-panel-' . $doruva_blocks_i ); ?>">
					<span class="doruva-blocks-tour__index"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<span class="doruva-blocks-tour__tabtext"><?php echo esc_html( $doruva_blocks_item['label'] ?? '' ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="doruva-blocks-tour__panels">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_frame  = in_array( $doruva_blocks_item['frame'] ?? 'browser', array( 'browser', 'phone', 'none' ), true ) ? ( $doruva_blocks_item['frame'] ?? 'browser' ) : 'browser';
			$doruva_blocks_points = doruva_blocks_lines( $doruva_blocks_item['points'] ?? '' );
			$doruva_blocks_body   = ! empty( $doruva_blocks_item['title'] ) || ! empty( $doruva_blocks_item['text'] ) || $doruva_blocks_points;
			?>
			<section class="doruva-blocks-tabs__panel doruva-blocks-tour__panel<?php echo $doruva_blocks_body ? ' has-body' : ''; ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-panel-' . $doruva_blocks_i ); ?>"<?php echo $doruva_blocks_body ? '' : ' aria-label="' . esc_attr( $doruva_blocks_item['label'] ?? '' ) . '"'; ?>>
				<?php if ( $doruva_blocks_body ) : ?>
					<div class="doruva-blocks-tabs__body doruva-blocks-tour__body">
						<?php if ( ! empty( $doruva_blocks_item['label'] ) ) : ?>
							<p class="doruva-blocks-tour__kicker"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
							<h3 class="doruva-blocks-tour__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
							<p class="doruva-blocks-tour__text"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_points ) : ?>
							<ul class="doruva-blocks-tour__points">
								<?php foreach ( $doruva_blocks_points as $doruva_blocks_point ) : ?>
									<li><?php echo doruva_blocks_mark( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><span><?php echo doruva_blocks_text( $doruva_blocks_point ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span></li>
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
				<?php endif; ?>
				<figure class="doruva-blocks-tour__media<?php echo ! empty( $doruva_blocks_item['svg2'] ) ? ' has-phone' : ''; ?>">
					<?php
					$doruva_blocks_screen( $doruva_blocks_item, 'svg', $doruva_blocks_frame, 0 === $doruva_blocks_i );
					if ( ! empty( $doruva_blocks_item['svg2'] ) ) {
						$doruva_blocks_screen( $doruva_blocks_item, 'svg2', 'phone', false );
					}
					?>
					<?php if ( ! empty( $doruva_blocks_item['caption'] ) ) : ?>
						<figcaption class="doruva-blocks-tour__caption"><?php echo doruva_blocks_text( $doruva_blocks_item['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></figcaption>
					<?php endif; ?>
				</figure>
			</section>
		<?php endforeach; ?>
	</div>
</div>
