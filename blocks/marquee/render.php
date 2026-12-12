<?php
/**
 * Text marquee: a looping band of words. The first copy carries the words for
 * assistive technology; the second copy is decorative and hidden from it.
 * The loop is pure CSS and stops with prefers-reduced-motion.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_words = doruva_blocks_lines( $attributes['words'] ?? '' );
if ( ! $doruva_blocks_words ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add words in the block settings, one per line.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_seps  = array(
	'slash' => '/',
	'star'  => '✱',
	'dot'   => '●',
	'dash'  => '—',
);
$doruva_blocks_sep   = $doruva_blocks_seps[ $attributes['separator'] ?? 'slash' ] ?? '/';
$doruva_blocks_size  = in_array( $attributes['size'] ?? '', array( 'medium', 'large', 'huge' ), true ) ? $attributes['size'] : 'large';
$doruva_blocks_style = in_array( $attributes['style'] ?? '', array( 'solid', 'outline', 'mixed' ), true ) ? $attributes['style'] : 'mixed';
$doruva_blocks_dir   = 'right' === ( $attributes['direction'] ?? 'left' ) ? 'right' : 'left';
$doruva_blocks_speed = max( 8, min( 120, (int) ( $attributes['speed'] ?? 32 ) ) );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-marquee size-' . $doruva_blocks_size . ' style-' . $doruva_blocks_style . ' dir-' . $doruva_blocks_dir,
		'style' => '--doruva-blocks-marquee-speed:' . $doruva_blocks_speed . 's;',
	)
);

$doruva_blocks_row = '';
foreach ( $doruva_blocks_words as $doruva_blocks_i => $doruva_blocks_word ) {
	$doruva_blocks_row .= '<span class="doruva-blocks-marquee__word' . ( $doruva_blocks_i % 2 ? ' is-alt' : '' ) . '">' . doruva_blocks_text( $doruva_blocks_word ) . '</span><span class="doruva-blocks-marquee__sep" aria-hidden="true">' . esc_html( $doruva_blocks_sep ) . '</span>';
}
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['label'] ) ) : ?>
		<p class="screen-reader-text"><?php echo esc_html( $attributes['label'] ); ?></p>
	<?php endif; ?>
	<div class="doruva-blocks-marquee__track">
		<p class="doruva-blocks-marquee__group"<?php echo empty( $attributes['label'] ) ? '' : ' aria-hidden="true"'; ?>><?php echo $doruva_blocks_row; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></p>
		<p class="doruva-blocks-marquee__group" aria-hidden="true"><?php echo $doruva_blocks_row; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?></p>
	</div>
</div>
