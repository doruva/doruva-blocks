<?php
/**
 * Sidenote: a numbered margin note. Positioned in the margin by the theme on
 * wide screens; inline and smaller elsewhere.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $attributes['text'] ) ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Write the note in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-sidenote' ) );
?>
<aside <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<p class="doruva-blocks-sidenote__text">
		<?php if ( '' !== (string) ( $attributes['number'] ?? '' ) ) : ?>
			<span class="doruva-blocks-sidenote__num"><span class="screen-reader-text"><?php esc_html_e( 'Note', 'doruva-blocks' ); ?> </span><?php echo esc_html( $attributes['number'] ); ?></span>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['label'] ) ) : ?>
			<strong class="doruva-blocks-sidenote__label"><?php echo esc_html( $attributes['label'] ); ?></strong>
		<?php endif; ?>
		<?php echo doruva_blocks_text( $attributes['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
	</p>
</aside>
