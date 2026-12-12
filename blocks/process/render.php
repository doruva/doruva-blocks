<?php
/**
 * Process steps or a dated timeline. The progress line is drawn with a CSS
 * scroll-driven animation where supported and is static otherwise.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_steps = array_values(
	array_filter(
		(array) ( $attributes['steps'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['title'] );
		}
	)
);

if ( ! $doruva_blocks_steps ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add steps in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_variant = 'timeline' === ( $attributes['variant'] ?? 'steps' ) ? 'timeline' : 'steps';
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-process is-' . $doruva_blocks_variant,
		'style' => '--doruva-blocks-steps:' . count( $doruva_blocks_steps ) . ';',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<span class="doruva-blocks-process__rail" aria-hidden="true"><span class="doruva-blocks-process__fill"></span></span>
	<ol class="doruva-blocks-process__list">
		<?php foreach ( $doruva_blocks_steps as $doruva_blocks_i => $doruva_blocks_step ) : ?>
			<li class="doruva-blocks-process__step">
				<span class="doruva-blocks-process__index" aria-hidden="true"><?php echo esc_html( 'timeline' === $doruva_blocks_variant && ! empty( $doruva_blocks_step['label'] ) ? $doruva_blocks_step['label'] : str_pad( (string) ( $doruva_blocks_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<?php if ( 'steps' === $doruva_blocks_variant && ! empty( $doruva_blocks_step['label'] ) ) : ?>
					<p class="doruva-blocks-process__label"><?php echo esc_html( $doruva_blocks_step['label'] ); ?></p>
				<?php elseif ( 'timeline' === $doruva_blocks_variant && ! empty( $doruva_blocks_step['label'] ) ) : ?>
					<p class="screen-reader-text"><?php echo esc_html( $doruva_blocks_step['label'] ); ?></p>
				<?php endif; ?>
				<h3 class="doruva-blocks-process__title"><?php echo doruva_blocks_text( $doruva_blocks_step['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
				<?php if ( ! empty( $doruva_blocks_step['text'] ) ) : ?>
					<p class="doruva-blocks-process__text"><?php echo doruva_blocks_text( $doruva_blocks_step['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</div>
