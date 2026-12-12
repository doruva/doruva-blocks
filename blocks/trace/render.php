<?php
/**
 * Traceability panel: the stages a product goes through (fibre → yarn → cloth →
 * dye → cut and sew), each with a partner, a place and the distance from the
 * previous stage, drawn as one thread with a knot per stage. The total distance
 * is added up from the numeric distances.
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
			return is_array( $item ) && ( ! empty( $item['stage'] ) || ! empty( $item['partner'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add the stages in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_unit  = trim( (string) ( $attributes['unit'] ?? 'km' ) );
$doruva_blocks_sum   = 0.0;
$doruva_blocks_known = 0;
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_d = str_replace( array( '.', ',' ), array( '', '.' ), (string) ( $doruva_blocks_item['distance'] ?? '' ) );
	if ( is_numeric( $doruva_blocks_d ) ) {
		$doruva_blocks_sum += (float) $doruva_blocks_d;
		++$doruva_blocks_known;
	}
}
$doruva_blocks_layout  = 'column' === ( $attributes['layout'] ?? 'row' ) ? 'column' : 'row';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-trace is-' . $doruva_blocks_layout ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['product'] ) ) : ?>
		<div class="doruva-blocks-trace__head">
			<?php if ( ! empty( $attributes['product'] ) ) : ?>
				<p class="doruva-blocks-trace__product"><?php echo doruva_blocks_text( $attributes['product'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<p class="doruva-blocks-trace__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<ol class="doruva-blocks-trace__list">
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) : ?>
			<li class="doruva-blocks-trace__step">
				<span class="doruva-blocks-trace__knot" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $doruva_blocks_i + 1 ) ); ?></span>
				<?php if ( ! empty( $doruva_blocks_item['stage'] ) ) : ?>
					<p class="doruva-blocks-trace__stage"><?php echo esc_html( $doruva_blocks_item['stage'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_item['partner'] ) ) : ?>
					<p class="doruva-blocks-trace__partner"><?php echo doruva_blocks_text( $doruva_blocks_item['partner'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_item['place'] ) ) : ?>
					<p class="doruva-blocks-trace__place"><?php echo esc_html( $doruva_blocks_item['place'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_item['detail'] ) ) : ?>
					<p class="doruva-blocks-trace__detail"><?php echo doruva_blocks_text( $doruva_blocks_item['detail'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<?php if ( isset( $doruva_blocks_item['distance'] ) && '' !== (string) $doruva_blocks_item['distance'] ) : ?>
					<p class="doruva-blocks-trace__km">
						<?php
						if ( is_numeric( $doruva_blocks_item['distance'] ) && 0.0 === (float) $doruva_blocks_item['distance'] ) {
							esc_html_e( 'The next step is in the same place', 'doruva-blocks' );
						} else {
							/* translators: 1: distance, 2: unit (km). */
							echo esc_html( sprintf( __( '+%1$s %2$s to the next step', 'doruva-blocks' ), $doruva_blocks_item['distance'], $doruva_blocks_unit ) );
						}
						?>
					</p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php if ( ( ! empty( $attributes['total'] ) && $doruva_blocks_known ) || ! empty( $attributes['note'] ) ) : ?>
		<div class="doruva-blocks-trace__foot">
			<?php if ( ! empty( $attributes['total'] ) && $doruva_blocks_known ) : ?>
				<p class="doruva-blocks-trace__total">
					<span class="doruva-blocks-trace__total-label"><?php esc_html_e( 'Distance travelled', 'doruva-blocks' ); ?></span>
					<span class="doruva-blocks-trace__total-value"><?php echo esc_html( doruva_blocks_number( $doruva_blocks_sum ) . ' ' . $doruva_blocks_unit ); ?></span>
				</p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['note'] ) ) : ?>
				<p class="doruva-blocks-trace__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</div>
