<?php
/**
 * Project data: large figures ("value | label" lines), labelled rows
 * ("label | value" lines) and a note.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_split = static function ( $text ) {
	$out = array();
	foreach ( doruva_blocks_lines( $text ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = 2 === count( $parts ) ? $parts : array( $parts[0], '' );
	}
	return $out;
};

$doruva_blocks_figures = $doruva_blocks_split( $attributes['figures'] ?? '' );
$doruva_blocks_rows    = $doruva_blocks_split( $attributes['rows'] ?? '' );

if ( ! $doruva_blocks_figures && ! $doruva_blocks_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add figures and rows in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-pdata' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) ) : ?>
		<p class="doruva-blocks-pdata__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
	<?php if ( $doruva_blocks_figures ) : ?>
		<dl class="doruva-blocks-pdata__figures">
			<?php foreach ( $doruva_blocks_figures as $doruva_blocks_f ) : ?>
				<div><dt><?php echo esc_html( $doruva_blocks_f[1] ); ?></dt><dd><?php echo doruva_blocks_text( $doruva_blocks_f[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>
	<?php if ( $doruva_blocks_rows ) : ?>
		<dl class="doruva-blocks-pdata__rows">
			<?php foreach ( $doruva_blocks_rows as $doruva_blocks_r ) : ?>
				<div><dt><?php echo esc_html( $doruva_blocks_r[0] ); ?></dt><dd><?php echo doruva_blocks_text( $doruva_blocks_r[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-pdata__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
