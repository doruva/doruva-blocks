<?php
/**
 * Kinetic heading: "before [word] after", where the word changes in turn.
 *
 * The visible rotating words are hidden from assistive technology; a
 * screen-reader sentence lists them all. Without JavaScript, or with reduced
 * motion, the first word stays in place.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_words  = doruva_blocks_lines( $attributes['words'] ?? '' );
$doruva_blocks_before = trim( (string) ( $attributes['before'] ?? '' ) );
$doruva_blocks_after  = trim( (string) ( $attributes['after'] ?? '' ) );

if ( ! $doruva_blocks_words && '' === $doruva_blocks_before && '' === $doruva_blocks_after ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Write the heading and the changing words in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_level    = max( 1, min( 3, (int) ( $attributes['level'] ?? 1 ) ) );
$doruva_blocks_size     = in_array( $attributes['size'] ?? '', array( 'large', 'display', 'mega' ), true ) ? $attributes['size'] : 'mega';
$doruva_blocks_interval = max( 1.2, min( 8, (float) ( $attributes['interval'] ?? 2.2 ) ) );

// A custom sentence for assistive technology replaces the visible words (which are then hidden from it).
// Without one, every word stays in the heading text, separated by commas that only screen readers and
// search engines see, so the heading reads as one plain sentence.
$doruva_blocks_sr = trim( (string) ( $attributes['srText'] ?? '' ) );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                      => 'doruva-blocks-kinetic size-' . $doruva_blocks_size,
		'data-doruva-blocks-kinetic' => (string) $doruva_blocks_interval,
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php printf( '<h%d class="doruva-blocks-kinetic__heading">', (int) $doruva_blocks_level ); ?>
		<?php if ( '' !== $doruva_blocks_sr ) : ?>
			<span class="screen-reader-text"><?php echo esc_html( $doruva_blocks_sr ); ?></span>
		<?php endif; ?>
		<span class="doruva-blocks-kinetic__visual"<?php echo '' !== $doruva_blocks_sr ? ' aria-hidden="true"' : ''; ?>>
			<?php if ( '' !== $doruva_blocks_before ) : ?>
				<span class="doruva-blocks-kinetic__line"><?php echo doruva_blocks_text( $doruva_blocks_before ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
			<?php endif; ?>
			<?php if ( $doruva_blocks_words ) : ?>
				<?php
				$doruva_blocks_rot = '';
				foreach ( $doruva_blocks_words as $doruva_blocks_i => $doruva_blocks_word ) {
					$doruva_blocks_rot .= ( $doruva_blocks_i ? '<span class="doruva-blocks-kinetic__sep">, </span>' : '' ) . '<span class="doruva-blocks-kinetic__word' . ( 0 === $doruva_blocks_i ? ' is-on' : '' ) . '">' . doruva_blocks_text( $doruva_blocks_word ) . '</span>';
				}
				echo '<span class="doruva-blocks-kinetic__rot">' . $doruva_blocks_rot . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from doruva_blocks_text().
				?>
			<?php endif; ?>
			<?php if ( '' !== $doruva_blocks_after ) : ?>
				<span class="doruva-blocks-kinetic__line"><?php echo doruva_blocks_text( $doruva_blocks_after ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
			<?php endif; ?>
		</span>
	<?php printf( '</h%d>', (int) $doruva_blocks_level ); ?>
</div>
