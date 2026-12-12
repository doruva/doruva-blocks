<?php
/**
 * Integrations grid with a category filter. The filter buttons are added
 * hidden and revealed by the view script, so every item is listed without
 * JavaScript.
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
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add integrations in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cats = array();
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_cat = trim( (string) ( $doruva_blocks_item['category'] ?? '' ) );
	if ( '' !== $doruva_blocks_cat ) {
		$doruva_blocks_key                        = sanitize_title( $doruva_blocks_cat );
		$doruva_blocks_cats[ $doruva_blocks_key ] = array(
			'name'  => $doruva_blocks_cat,
			'count' => ( $doruva_blocks_cats[ $doruva_blocks_key ]['count'] ?? 0 ) + 1,
		);
	}
}
$doruva_blocks_label   = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-integrations' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['filter'] ) && count( $doruva_blocks_cats ) > 1 ) : ?>
		<div class="doruva-blocks-integrations__filter" role="group" aria-label="<?php echo esc_attr( $doruva_blocks_label ? $doruva_blocks_label : __( 'Filter by category', 'doruva-blocks' ) ); ?>" hidden>
			<button type="button" data-cat="" aria-pressed="true"><?php esc_html_e( 'All', 'doruva-blocks' ); ?> <span><?php echo esc_html( count( $doruva_blocks_items ) ); ?></span></button>
			<?php foreach ( $doruva_blocks_cats as $doruva_blocks_key => $doruva_blocks_cat ) : ?>
				<button type="button" data-cat="<?php echo esc_attr( $doruva_blocks_key ); ?>" aria-pressed="false"><?php echo esc_html( $doruva_blocks_cat['name'] ); ?> <span><?php echo esc_html( $doruva_blocks_cat['count'] ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<p class="doruva-blocks-integrations__status doruva-blocks-sr" aria-live="polite"></p>
	<?php endif; ?>
	<ul class="doruva-blocks-integrations__grid" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_cat  = trim( (string) ( $doruva_blocks_item['category'] ?? '' ) );
			$doruva_blocks_icon = doruva_blocks_svg( $doruva_blocks_item['svg'] ?? '' );
			if ( '' !== $doruva_blocks_icon ) {
				$doruva_blocks_icon = preg_replace( '/<svg\b/i', '<svg aria-hidden="true" focusable="false"', $doruva_blocks_icon, 1 );
			}
			?>
			<li class="doruva-blocks-integration" data-cat="<?php echo esc_attr( sanitize_title( $doruva_blocks_cat ) ); ?>">
				<div class="doruva-blocks-integration__top">
					<span class="doruva-blocks-integration__icon"><?php echo $doruva_blocks_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized with wp_kses(). ?></span>
					<?php if ( ! empty( $doruva_blocks_item['status'] ) ) : ?>
						<span class="doruva-blocks-integration__status"><?php echo esc_html( $doruva_blocks_item['status'] ); ?></span>
					<?php endif; ?>
				</div>
				<p class="doruva-blocks-integration__name"><?php echo doruva_blocks_link( $doruva_blocks_item['name'], $doruva_blocks_item['url'] ?? '', 'doruva-blocks-integration__link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></p>
				<?php if ( '' !== $doruva_blocks_cat ) : ?>
					<p class="doruva-blocks-integration__cat"><?php echo esc_html( $doruva_blocks_cat ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
					<p class="doruva-blocks-integration__text"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
