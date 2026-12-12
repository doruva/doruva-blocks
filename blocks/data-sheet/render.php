<?php
/**
 * Data sheet: grouped specification rows (label, value, unit) as a real
 * table, with an optional reference code in the header and a note below.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_rows = array_values(
	array_filter(
		(array) ( $attributes['rows'] ?? array() ),
		static function ( $row ) {
			return is_array( $row ) && ( ! empty( $row['label'] ) || ! empty( $row['group'] ) );
		}
	)
);

if ( ! $doruva_blocks_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add specification rows in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

// Split the rows into groups: a row with a group name starts a new group.
$doruva_blocks_groups = array();
$doruva_blocks_cur    = -1;
foreach ( $doruva_blocks_rows as $doruva_blocks_row ) {
	if ( ! empty( $doruva_blocks_row['group'] ) || $doruva_blocks_cur < 0 ) {
		$doruva_blocks_groups[] = array(
			'name' => (string) ( $doruva_blocks_row['group'] ?? '' ),
			'rows' => array(),
		);
		++$doruva_blocks_cur;
	}
	if ( ! empty( $doruva_blocks_row['label'] ) ) {
		$doruva_blocks_groups[ $doruva_blocks_cur ]['rows'][] = $doruva_blocks_row;
	}
}

$doruva_blocks_title   = (string) ( $attributes['title'] ?? '' );
$doruva_blocks_code    = (string) ( $attributes['code'] ?? '' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-datasheet' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<table class="doruva-blocks-datasheet__table">
		<?php if ( '' !== $doruva_blocks_title || '' !== $doruva_blocks_code ) : ?>
			<caption class="doruva-blocks-datasheet__head">
				<?php if ( '' !== $doruva_blocks_title ) : ?>
					<span class="doruva-blocks-datasheet__title"><?php echo doruva_blocks_text( $doruva_blocks_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
				<?php endif; ?>
				<?php if ( '' !== $doruva_blocks_code ) : ?>
					<span class="doruva-blocks-datasheet__code"><?php echo esc_html( $doruva_blocks_code ); ?></span>
				<?php endif; ?>
			</caption>
		<?php endif; ?>
		<?php foreach ( $doruva_blocks_groups as $doruva_blocks_group ) : ?>
			<tbody>
				<?php if ( '' !== $doruva_blocks_group['name'] ) : ?>
					<tr class="doruva-blocks-datasheet__group">
						<th colspan="2" scope="colgroup"><?php echo esc_html( $doruva_blocks_group['name'] ); ?></th>
					</tr>
				<?php endif; ?>
				<?php foreach ( $doruva_blocks_group['rows'] as $doruva_blocks_row ) : ?>
					<tr>
						<th scope="row"><?php echo doruva_blocks_text( $doruva_blocks_row['label'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></th>
						<td>
							<span class="doruva-blocks-datasheet__value"><?php echo doruva_blocks_text( $doruva_blocks_row['value'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
							<?php if ( ! empty( $doruva_blocks_row['unit'] ) ) : ?>
								<span class="doruva-blocks-datasheet__unit"><?php echo esc_html( $doruva_blocks_row['unit'] ); ?></span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		<?php endforeach; ?>
	</table>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-datasheet__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
