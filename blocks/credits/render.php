<?php
/**
 * Credits: groups of "Role — Name" lines.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_groups = array();
foreach ( (array) ( $attributes['groups'] ?? array() ) as $doruva_blocks_group ) {
	if ( ! is_array( $doruva_blocks_group ) ) {
		continue;
	}
	$doruva_blocks_rows = array();
	foreach ( doruva_blocks_lines( $doruva_blocks_group['lines'] ?? '' ) as $doruva_blocks_line ) {
		$doruva_blocks_parts = preg_split( '/\s+[—–|]\s+/u', $doruva_blocks_line, 2 );
		$doruva_blocks_rows[] = 2 === count( $doruva_blocks_parts ) ? $doruva_blocks_parts : array( '', $doruva_blocks_line );
	}
	if ( $doruva_blocks_rows ) {
		$doruva_blocks_groups[] = array(
			'label' => (string) ( $doruva_blocks_group['label'] ?? '' ),
			'rows'  => $doruva_blocks_rows,
		);
	}
}

if ( ! $doruva_blocks_groups ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add credit groups in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols    = max( 1, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-credits cols-' . $doruva_blocks_cols ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) ) : ?>
		<p class="doruva-blocks-credits__title"><?php echo esc_html( $attributes['title'] ); ?></p>
	<?php endif; ?>
	<div class="doruva-blocks-credits__grid">
		<?php foreach ( $doruva_blocks_groups as $doruva_blocks_group ) : ?>
			<section class="doruva-blocks-credits__group">
				<?php if ( '' !== $doruva_blocks_group['label'] ) : ?>
					<h3 class="doruva-blocks-credits__label"><?php echo esc_html( $doruva_blocks_group['label'] ); ?></h3>
				<?php endif; ?>
				<dl class="doruva-blocks-credits__list">
					<?php foreach ( $doruva_blocks_group['rows'] as $doruva_blocks_row ) : ?>
						<div class="doruva-blocks-credits__row">
							<dt><?php echo esc_html( $doruva_blocks_row[0] ); ?></dt>
							<dd><?php echo doruva_blocks_text( $doruva_blocks_row[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</section>
		<?php endforeach; ?>
	</div>
</div>
