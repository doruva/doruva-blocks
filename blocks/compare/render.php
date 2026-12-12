<?php
/**
 * Feature comparison matrix: a real table with plans as columns and grouped
 * feature rows. "yes" / "no" (or ✓ / —) become a mark with a text equivalent
 * for screen readers; anything else is printed as a short value.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_cols = array_values( array_filter( array_map( 'trim', explode( '|', (string) ( $attributes['plans'] ?? '' ) ) ), 'strlen' ) );
$doruva_blocks_rows = array_values(
	array_filter(
		(array) ( $attributes['rows'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ( ! empty( $item['label'] ) || ! empty( $item['group'] ) );
		}
	)
);

if ( ! $doruva_blocks_cols || ! $doruva_blocks_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add the plan names and the feature rows in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_hi      = (int) ( $attributes['highlight'] ?? 0 );
$doruva_blocks_ncols   = count( $doruva_blocks_cols );
$doruva_blocks_yes     = array( 'yes', 'y', '1', 'true', '✓', '✔', 'var', 'evet' );
$doruva_blocks_no      = array( 'no', 'n', '0', 'false', '-', '—', '–', 'yok', 'hayır' );
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-compare-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-compare cols-' . $doruva_blocks_ncols ) );

$doruva_blocks_groups = array();
$doruva_blocks_cur    = -1;
foreach ( $doruva_blocks_rows as $doruva_blocks_row ) {
	if ( ! empty( $doruva_blocks_row['group'] ) || $doruva_blocks_cur < 0 ) {
		$doruva_blocks_groups[] = array(
			'title' => (string) ( $doruva_blocks_row['group'] ?? '' ),
			'rows'  => array(),
		);
		$doruva_blocks_cur      = count( $doruva_blocks_groups ) - 1;
	}
	if ( ! empty( $doruva_blocks_row['label'] ) ) {
		$doruva_blocks_groups[ $doruva_blocks_cur ]['rows'][] = $doruva_blocks_row;
	}
}
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-compare__scroll" role="region" tabindex="0" aria-labelledby="<?php echo esc_attr( $doruva_blocks_uid ); ?>">
		<table class="doruva-blocks-compare__table">
			<caption id="<?php echo esc_attr( $doruva_blocks_uid ); ?>" class="<?php echo empty( $attributes['caption'] ) ? 'doruva-blocks-sr' : 'doruva-blocks-compare__caption'; ?>"><?php echo esc_html( ! empty( $attributes['caption'] ) ? $attributes['caption'] : __( 'Feature comparison', 'doruva-blocks' ) ); ?></caption>
			<thead>
				<tr>
					<td class="doruva-blocks-compare__corner"></td>
					<?php foreach ( $doruva_blocks_cols as $doruva_blocks_c => $doruva_blocks_col ) : ?>
						<th scope="col"<?php echo ( $doruva_blocks_c + 1 ) === $doruva_blocks_hi ? ' class="is-hi"' : ''; ?>><?php echo esc_html( $doruva_blocks_col ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<?php foreach ( $doruva_blocks_groups as $doruva_blocks_group ) : ?>
				<tbody>
					<?php if ( '' !== $doruva_blocks_group['title'] ) : ?>
						<tr class="doruva-blocks-compare__group">
							<th scope="colgroup" colspan="<?php echo esc_attr( $doruva_blocks_ncols + 1 ); ?>"><?php echo esc_html( $doruva_blocks_group['title'] ); ?></th>
						</tr>
					<?php endif; ?>
					<?php
					foreach ( $doruva_blocks_group['rows'] as $doruva_blocks_row ) :
						$doruva_blocks_vals = array_map( 'trim', explode( '|', (string) ( $doruva_blocks_row['values'] ?? '' ) ) );
						?>
						<tr>
							<th scope="row">
								<span class="doruva-blocks-compare__label"><?php echo doruva_blocks_text( $doruva_blocks_row['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
								<?php if ( ! empty( $doruva_blocks_row['hint'] ) ) : ?>
									<span class="doruva-blocks-compare__hint"><?php echo doruva_blocks_text( $doruva_blocks_row['hint'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
								<?php endif; ?>
							</th>
							<?php
							for ( $doruva_blocks_c = 0; $doruva_blocks_c < $doruva_blocks_ncols; $doruva_blocks_c++ ) :
								$doruva_blocks_v   = $doruva_blocks_vals[ $doruva_blocks_c ] ?? '';
								$doruva_blocks_low = function_exists( 'mb_strtolower' ) ? mb_strtolower( $doruva_blocks_v ) : strtolower( $doruva_blocks_v );
								?>
								<td<?php echo ( $doruva_blocks_c + 1 ) === $doruva_blocks_hi ? ' class="is-hi"' : ''; ?>>
									<?php
									if ( in_array( $doruva_blocks_low, $doruva_blocks_yes, true ) ) {
										echo doruva_blocks_mark( true ) . '<span class="doruva-blocks-sr">' . esc_html__( 'Included', 'doruva-blocks' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
									} elseif ( '' === $doruva_blocks_v || in_array( $doruva_blocks_low, $doruva_blocks_no, true ) ) {
										echo doruva_blocks_mark( false ) . '<span class="doruva-blocks-sr">' . esc_html__( 'Not included', 'doruva-blocks' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
									} else {
										echo '<span class="doruva-blocks-compare__value">' . doruva_blocks_text( $doruva_blocks_v ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses().
									}
									?>
								</td>
							<?php endfor; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			<?php endforeach; ?>
		</table>
	</div>
</div>
