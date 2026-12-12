<?php
/**
 * Now list: what the author is doing at the moment (a "now" page), with the
 * date of the last update and the place.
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
			return is_array( $item ) && ( ! empty( $item['label'] ) || ! empty( $item['text'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add what you are doing now in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout  = in_array( $attributes['layout'] ?? 'list', array( 'list', 'cards', 'compact' ), true ) ? $attributes['layout'] : 'list';
$doruva_blocks_level   = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_updated = (string) ( $attributes['updated'] ?? '' );
$doruva_blocks_place   = (string) ( $attributes['place'] ?? '' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-now is-' . $doruva_blocks_layout ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_updated || $doruva_blocks_place ) : ?>
		<p class="doruva-blocks-now__meta">
			<?php if ( $doruva_blocks_updated ) : ?>
				<span class="doruva-blocks-now__updated"><span class="doruva-blocks-now__meta-label"><?php esc_html_e( 'Last updated', 'doruva-blocks' ); ?></span> <?php echo esc_html( $doruva_blocks_updated ); ?></span>
			<?php endif; ?>
			<?php if ( $doruva_blocks_place ) : ?>
				<span class="doruva-blocks-now__place"><?php echo esc_html( $doruva_blocks_place ); ?></span>
			<?php endif; ?>
		</p>
	<?php endif; ?>
	<ul class="doruva-blocks-now__list">
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_item ) : ?>
			<li class="doruva-blocks-now__item">
				<?php if ( ! empty( $doruva_blocks_item['label'] ) ) : ?>
					<?php if ( 'cards' === $doruva_blocks_layout ) : ?>
						<h<?php echo (int) $doruva_blocks_level; ?> class="doruva-blocks-now__label"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></h<?php echo (int) $doruva_blocks_level; ?>>
					<?php else : ?>
						<span class="doruva-blocks-now__label"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></span>
					<?php endif; ?>
				<?php endif; ?>
				<div class="doruva-blocks-now__body">
					<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
						<p class="doruva-blocks-now__text"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['note'] ) && 'compact' !== $doruva_blocks_layout ) : ?>
						<p class="doruva-blocks-now__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
