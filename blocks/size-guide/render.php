<?php
/**
 * Size guide: a chart of body measurements per size. Values are entered in
 * centimetres ("84–88" or "84"); each numeric cell carries its centimetre value
 * so the view script can show inches when the visitor switches units. The
 * switch is added hidden and revealed by the script, so the chart is complete
 * (in centimetres) without JavaScript.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_headers = doruva_blocks_lines( $attributes['headers'] ?? '' );
$doruva_blocks_rows    = array();
foreach ( (array) ( $attributes['rows'] ?? array() ) as $doruva_blocks_row ) {
	if ( ! is_array( $doruva_blocks_row ) || '' === trim( (string) ( $doruva_blocks_row['size'] ?? '' ) ) ) {
		continue;
	}
	$doruva_blocks_rows[] = array(
		'size'   => trim( (string) $doruva_blocks_row['size'] ),
		'alt'    => trim( (string) ( $doruva_blocks_row['alt'] ?? '' ) ),
		'values' => array_map( 'trim', explode( '|', (string) ( $doruva_blocks_row['values'] ?? '' ) ) ),
	);
}

if ( ! $doruva_blocks_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add sizes in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

if ( ! $doruva_blocks_headers ) {
	$doruva_blocks_headers = array( __( 'Size', 'doruva-blocks' ) );
}
$doruva_blocks_cols = count( $doruva_blocks_headers ) - 1;
foreach ( $doruva_blocks_rows as $doruva_blocks_r ) {
	$doruva_blocks_cols = max( $doruva_blocks_cols, count( $doruva_blocks_r['values'] ) );
}
$doruva_blocks_hl      = trim( (string) ( $attributes['highlight'] ?? '' ) );
$doruva_blocks_measure = array();
foreach ( doruva_blocks_lines( $attributes['measure'] ?? '' ) as $doruva_blocks_line ) {
	$doruva_blocks_bits      = array_map( 'trim', explode( '|', $doruva_blocks_line, 2 ) );
	$doruva_blocks_measure[] = array( $doruva_blocks_bits[0], $doruva_blocks_bits[1] ?? '' );
}

/**
 * Prints one measurement cell: numbers become data-cm spans.
 */
$doruva_blocks_cell = static function ( $value ) {
	if ( '' === $value ) {
		return '<span aria-hidden="true">—</span>';
	}
	if ( preg_match( '/^(\d+(?:[.,]\d+)?)(?:\s*[–-]\s*(\d+(?:[.,]\d+)?))?$/u', $value, $m ) ) {
		$a   = (float) str_replace( ',', '.', $m[1] );
		$out = '<span class="doruva-blocks-size__v" data-cm="' . esc_attr( $a ) . '">' . esc_html( doruva_blocks_number( $a, floor( $a ) === $a ? 0 : 1 ) ) . '</span>';
		if ( isset( $m[2] ) && '' !== $m[2] ) {
			$b    = (float) str_replace( ',', '.', $m[2] );
			$out .= '–<span class="doruva-blocks-size__v" data-cm="' . esc_attr( $b ) . '">' . esc_html( doruva_blocks_number( $b, floor( $b ) === $b ? 0 : 1 ) ) . '</span>';
		}
		return $out;
	}
	return esc_html( $value );
};

$doruva_blocks_uid     = wp_unique_id( 'doruva-size-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-size' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-unit="cm">
	<div class="doruva-blocks-size__top">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<p class="doruva-blocks-size__title" id="<?php echo esc_attr( $doruva_blocks_uid ); ?>"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
		<p class="doruva-blocks-size__unit-static"><?php esc_html_e( 'All measurements in centimetres (1 inch = 2.54 cm).', 'doruva-blocks' ); ?></p>
		<?php if ( false !== ( $attributes['toggle'] ?? true ) ) : ?>
			<div class="doruva-blocks-size__switch" role="group" aria-label="<?php esc_attr_e( 'Units', 'doruva-blocks' ); ?>" hidden>
				<button type="button" data-unit="cm" aria-pressed="true"><?php esc_html_e( 'cm', 'doruva-blocks' ); ?></button>
				<button type="button" data-unit="in" aria-pressed="false"><?php esc_html_e( 'inch', 'doruva-blocks' ); ?></button>
			</div>
		<?php endif; ?>
	</div>
	<div class="doruva-blocks-size__scroll" role="region" tabindex="0" aria-label="<?php echo esc_attr( ! empty( $attributes['title'] ) ? wp_strip_all_tags( $attributes['title'] ) : __( 'Size guide', 'doruva-blocks' ) ); ?>">
		<table class="doruva-blocks-size__table">
			<?php if ( ! empty( $attributes['caption'] ) ) : ?>
				<caption><?php echo doruva_blocks_text( $attributes['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></caption>
			<?php endif; ?>
			<thead>
				<tr>
					<?php for ( $doruva_blocks_c = 0; $doruva_blocks_c <= $doruva_blocks_cols; $doruva_blocks_c++ ) : ?>
						<th scope="col"><?php echo esc_html( $doruva_blocks_headers[ $doruva_blocks_c ] ?? '' ); ?><?php echo $doruva_blocks_c > 0 ? ' <span class="doruva-blocks-size__u">(<span class="doruva-blocks-size__uname">cm</span>)</span>' : ''; ?></th>
					<?php endfor; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $doruva_blocks_rows as $doruva_blocks_r ) : ?>
					<?php $doruva_blocks_is = '' !== $doruva_blocks_hl && $doruva_blocks_hl === $doruva_blocks_r['size']; ?>
					<tr<?php echo $doruva_blocks_is ? ' class="is-highlight"' : ''; ?>>
						<th scope="row">
							<span class="doruva-blocks-size__size"><?php echo esc_html( $doruva_blocks_r['size'] ); ?></span>
							<?php if ( $doruva_blocks_r['alt'] ) : ?>
								<span class="doruva-blocks-size__alt"><?php echo esc_html( $doruva_blocks_r['alt'] ); ?></span>
							<?php endif; ?>
							<?php if ( $doruva_blocks_is && ! empty( $attributes['highlightNote'] ) ) : ?>
								<span class="doruva-blocks-size__flag"><?php echo esc_html( $attributes['highlightNote'] ); ?></span>
							<?php endif; ?>
						</th>
						<?php for ( $doruva_blocks_c = 0; $doruva_blocks_c < $doruva_blocks_cols; $doruva_blocks_c++ ) : ?>
							<td><?php echo $doruva_blocks_cell( $doruva_blocks_r['values'][ $doruva_blocks_c ] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?></td>
						<?php endfor; ?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php if ( $doruva_blocks_measure ) : ?>
		<ol class="doruva-blocks-size__measure">
			<?php foreach ( $doruva_blocks_measure as $doruva_blocks_m ) : ?>
				<li><strong><?php echo esc_html( $doruva_blocks_m[0] ); ?></strong><?php echo $doruva_blocks_m[1] ? ' <span>' . doruva_blocks_text( $doruva_blocks_m[1] ) . '</span>' : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></li>
			<?php endforeach; ?>
		</ol>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-size__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
