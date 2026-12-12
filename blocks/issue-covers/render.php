<?php
/**
 * Issue covers: back issues drawn as magazine covers in HTML (photo,
 * masthead, number, date, theme and cover lines), so the text stays crisp,
 * translatable and editable.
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
			return is_array( $item ) && ( ! empty( $item['theme'] ) || ! empty( $item['number'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add issues in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols     = max( 2, min( 6, (int) ( $attributes['columns'] ?? 4 ) ) );
$doruva_blocks_masthead = (string) ( $attributes['masthead'] ?? '' );
$doruva_blocks_current  = '' !== (string) ( $attributes['currentLabel'] ?? '' ) ? (string) $attributes['currentLabel'] : __( 'Current issue', 'doruva-blocks' );
$doruva_blocks_wrapper  = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-covers',
		'style' => '--doruva-blocks-covers-cols:' . $doruva_blocks_cols,
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-covers__list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_lines = doruva_blocks_lines( $doruva_blocks_item['lines'] ?? '' );
			$doruva_blocks_is    = ! empty( $doruva_blocks_item['current'] );
			?>
			<li class="doruva-blocks-cover<?php echo $doruva_blocks_is ? ' is-current' : ''; ?>">
				<div class="doruva-blocks-cover__page">
					<?php if ( ! empty( $doruva_blocks_item['mediaId'] ) ) : ?>
						<?php echo doruva_blocks_image( (int) $doruva_blocks_item['mediaId'], 'large', array( 'class' => 'doruva-blocks-cover__img', 'alt' => '', 'sizes' => '(min-width: 1000px) 25vw, 50vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
					<?php endif; ?>
					<div class="doruva-blocks-cover__print" aria-hidden="true">
						<?php if ( $doruva_blocks_masthead ) : ?>
							<span class="doruva-blocks-cover__masthead"><?php echo esc_html( $doruva_blocks_masthead ); ?></span>
						<?php endif; ?>
						<span class="doruva-blocks-cover__issue"><?php echo esc_html( trim( ( $doruva_blocks_item['number'] ?? '' ) . ' · ' . ( $doruva_blocks_item['date'] ?? '' ), ' ·' ) ); ?></span>
						<?php if ( ! empty( $doruva_blocks_item['theme'] ) ) : ?>
							<span class="doruva-blocks-cover__theme"><?php echo esc_html( $doruva_blocks_item['theme'] ); ?></span>
						<?php endif; ?>
						<?php if ( $doruva_blocks_lines ) : ?>
							<span class="doruva-blocks-cover__lines">
								<?php foreach ( $doruva_blocks_lines as $doruva_blocks_line ) : ?>
									<span><?php echo esc_html( $doruva_blocks_line ); ?></span>
								<?php endforeach; ?>
							</span>
						<?php endif; ?>
					</div>
					<?php if ( $doruva_blocks_is ) : ?>
						<span class="doruva-blocks-cover__badge"><?php echo esc_html( $doruva_blocks_current ); ?></span>
					<?php endif; ?>
				</div>
				<p class="doruva-blocks-cover__caption">
					<?php if ( $doruva_blocks_url ) : ?>
						<a href="<?php echo esc_url( $doruva_blocks_url ); ?>">
					<?php endif; ?>
					<span class="doruva-blocks-cover__cap-number"><?php echo esc_html( (string) ( $doruva_blocks_item['number'] ?? '' ) ); ?></span>
					<span class="doruva-blocks-cover__cap-theme"><?php echo esc_html( (string) ( $doruva_blocks_item['theme'] ?? '' ) ); ?></span>
					<?php if ( $doruva_blocks_url ) : ?>
						</a>
					<?php endif; ?>
					<span class="doruva-blocks-cover__cap-date"><?php echo esc_html( (string) ( $doruva_blocks_item['date'] ?? '' ) ); ?></span>
				</p>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
