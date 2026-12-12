<?php
/**
 * Drawing viewer: line drawings (site plan, plans, sections, elevations) on
 * one sheet, each with a caption, a written scale, a drawn scale bar and an
 * optional north arrow.
 *
 * Without JavaScript every drawing is shown, one after the other. The view
 * script turns the labels into tabs (arrow keys move between them) and shows
 * one drawing at a time.
 *
 * @package Doruva_Blocks
 *
 * @var array    $attributes Block attributes.
 * @var WP_Block $block      Block instance.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_items = array();
foreach ( (array) ( $attributes['items'] ?? array() ) as $doruva_blocks_item ) {
	if ( ! is_array( $doruva_blocks_item ) ) {
		continue;
	}
	$doruva_blocks_svg = doruva_blocks_svg( $doruva_blocks_item['svg'] ?? '' );
	if ( '' === $doruva_blocks_svg ) {
		continue;
	}
	$doruva_blocks_item['_svg'] = $doruva_blocks_svg;
	$doruva_blocks_items[]      = $doruva_blocks_item;
}

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add drawings (SVG) in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_uid     = wp_unique_id( 'doruva-drw-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                       => 'doruva-blocks-drawings' . ( count( $doruva_blocks_items ) > 1 ? ' has-tabs' : '' ),
		'data-doruva-blocks-drawings' => '1',
	)
);
$doruva_blocks_north   = '<svg class="doruva-blocks-drawings__north-mark" viewBox="0 0 40 52" width="30" height="39" aria-hidden="true" focusable="false"><circle cx="20" cy="32" r="15" fill="none" stroke="currentColor" stroke-width=".9"/><path d="M20 4 L26.5 38 L20 33.5 L13.5 38 Z" fill="none" stroke="currentColor" stroke-width=".9" stroke-linejoin="round"/><path d="M20 4 L20 33.5 L13.5 38 Z" fill="currentColor"/></svg>';
?>
<figure <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['sheet'] ) ) : ?>
		<div class="doruva-blocks-drawings__head">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<p class="doruva-blocks-drawings__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['sheet'] ) ) : ?>
				<p class="doruva-blocks-drawings__sheet-no"><?php echo esc_html( $attributes['sheet'] ); ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( count( $doruva_blocks_items ) > 1 ) : ?>
		<div class="doruva-blocks-drawings__tabs" role="tablist" aria-label="<?php echo esc_attr( ! empty( $attributes['label'] ) ? $attributes['label'] : __( 'Drawings', 'doruva-blocks' ) ); ?>" hidden>
			<?php foreach ( $doruva_blocks_items as $doruva_blocks_n => $doruva_blocks_item ) : ?>
				<button type="button" role="tab" class="doruva-blocks-drawings__tab" id="<?php echo esc_attr( $doruva_blocks_uid . '-t' . $doruva_blocks_n ); ?>" aria-controls="<?php echo esc_attr( $doruva_blocks_uid . '-p' . $doruva_blocks_n ); ?>" aria-selected="<?php echo 0 === $doruva_blocks_n ? 'true' : 'false'; ?>"<?php echo 0 === $doruva_blocks_n ? '' : ' tabindex="-1"'; ?>><span class="doruva-blocks-drawings__tabnum" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span><?php echo esc_html( $doruva_blocks_item['label'] ?? '' ); ?></button>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<div class="doruva-blocks-drawings__panels">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_n => $doruva_blocks_item ) :
			$doruva_blocks_label = (string) ( $doruva_blocks_item['label'] ?? '' );
			$doruva_blocks_bar   = (float) ( $doruva_blocks_item['barMeters'] ?? 0 );
			$doruva_blocks_width = (float) ( $doruva_blocks_item['widthMeters'] ?? 0 );
			$doruva_blocks_pct   = ( $doruva_blocks_bar > 0 && $doruva_blocks_width > 0 ) ? min( 60, max( 4, $doruva_blocks_bar / $doruva_blocks_width * 100 ) ) : 0;
			$doruva_blocks_angle = (float) ( $doruva_blocks_item['northAngle'] ?? 0 );
			?>
			<div class="doruva-blocks-drawings__panel" id="<?php echo esc_attr( $doruva_blocks_uid . '-p' . $doruva_blocks_n ); ?>" data-index="<?php echo esc_attr( (string) $doruva_blocks_n ); ?>">
				<div class="doruva-blocks-drawings__sheet">
					<div class="doruva-blocks-drawings__art" role="img" aria-label="<?php echo esc_attr( trim( $doruva_blocks_label . ( ! empty( $doruva_blocks_item['alt'] ) ? '. ' . $doruva_blocks_item['alt'] : '' ) ) ); ?>">
						<?php echo $doruva_blocks_item['_svg']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by doruva_blocks_svg(). ?>
					</div>
					<div class="doruva-blocks-drawings__legend" aria-hidden="true">
						<?php if ( ! empty( $doruva_blocks_item['north'] ) ) : ?>
							<span class="doruva-blocks-drawings__north" style="<?php echo esc_attr( '--doruva-blocks-north:' . $doruva_blocks_angle . 'deg' ); ?>"><?php echo $doruva_blocks_north; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><span>N</span></span>
						<?php endif; ?>
						<?php if ( $doruva_blocks_pct ) : ?>
							<span class="doruva-blocks-drawings__bar" style="<?php echo esc_attr( '--doruva-blocks-bar:' . round( $doruva_blocks_pct, 3 ) . '%' ); ?>">
								<span class="doruva-blocks-drawings__ticks"><i></i><i></i><i></i><i></i></span>
								<span class="doruva-blocks-drawings__nums"><span>0</span><span><?php echo esc_html( number_format_i18n( $doruva_blocks_bar ) ); ?> m</span></span>
							</span>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['scale'] ) ) : ?>
							<span class="doruva-blocks-drawings__scale"><?php echo esc_html( $doruva_blocks_item['scale'] ); ?></span>
						<?php endif; ?>
					</div>
				</div>
				<p class="doruva-blocks-drawings__caption">
					<span class="doruva-blocks-drawings__label"><?php echo esc_html( $doruva_blocks_label ); ?></span>
					<?php if ( ! empty( $doruva_blocks_item['caption'] ) ) : ?>
						<span class="doruva-blocks-drawings__text"><?php echo doruva_blocks_text( $doruva_blocks_item['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
					<?php endif; ?>
				</p>
			</div>
		<?php endforeach; ?>
	</div>
</figure>
