<?php
/**
 * Departments: cards with a drawn icon, a summary, common conditions and a link.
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
			return is_array( $item ) && ! empty( $item['title'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add departments in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols    = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-depts cols-' . $doruva_blocks_cols ) );
?>
<ul <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> role="list">
	<?php
	foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
		$doruva_blocks_conditions = array_slice( doruva_blocks_lines( $doruva_blocks_item['conditions'] ?? '' ), 0, 5 );
		$doruva_blocks_icon       = doruva_blocks_icon( $doruva_blocks_item['icon'] ?? '' );
		$doruva_blocks_url        = (string) ( $doruva_blocks_item['url'] ?? '' );
		?>
		<li class="doruva-blocks-dept<?php echo $doruva_blocks_url ? ' has-link' : ''; ?>">
			<?php if ( $doruva_blocks_icon ) : ?>
				<span class="doruva-blocks-dept__icon"><?php echo $doruva_blocks_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by wp_kses() in doruva_blocks_icon(). ?></span>
			<?php endif; ?>
			<h3 class="doruva-blocks-dept__title">
				<?php if ( $doruva_blocks_url ) : ?>
					<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $doruva_blocks_item['title'] ); ?>
				<?php endif; ?>
			</h3>
			<?php if ( ! empty( $doruva_blocks_item['summary'] ) ) : ?>
				<p class="doruva-blocks-dept__summary"><?php echo doruva_blocks_text( $doruva_blocks_item['summary'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( $doruva_blocks_conditions ) : ?>
				<ul class="doruva-blocks-chips" aria-label="<?php esc_attr_e( 'Common reasons to visit', 'doruva-blocks' ); ?>">
					<?php foreach ( $doruva_blocks_conditions as $doruva_blocks_c ) : ?>
						<li><?php echo esc_html( $doruva_blocks_c ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( $doruva_blocks_url ) : ?>
				<span class="doruva-blocks-more doruva-blocks-dept__more" aria-hidden="true"><?php echo esc_html( ! empty( $doruva_blocks_item['linkText'] ) ? $doruva_blocks_item['linkText'] : __( 'Learn more', 'doruva-blocks' ) ); ?><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
