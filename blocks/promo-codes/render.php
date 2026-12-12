<?php
/**
 * Discount codes: product or brand cards with an offer, the code as real text
 * (selectable, readable without JavaScript) and a copy button that JavaScript
 * reveals. Optional brand logo (inline SVG), validity note and link.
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
			return is_array( $item ) && ( ! empty( $item['code'] ) || ! empty( $item['brand'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add discount codes in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_level  = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_htag   = 'h' . $doruva_blocks_level;
$doruva_blocks_copy   = trim( (string) ( $attributes['copyText'] ?? '' ) );
$doruva_blocks_copy   = '' !== $doruva_blocks_copy ? $doruva_blocks_copy : __( 'Copy', 'doruva-blocks' );
$doruva_blocks_copied = trim( (string) ( $attributes['copiedText'] ?? '' ) );
$doruva_blocks_copied = '' !== $doruva_blocks_copied ? $doruva_blocks_copied : __( 'Copied', 'doruva-blocks' );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                    => 'doruva-blocks-codes',
		'data-doruva-blocks-codes' => '1',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-codes__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_color = sanitize_key( (string) ( $doruva_blocks_item['color'] ?? '' ) );
			$doruva_blocks_style = '--dbk-i:' . $doruva_blocks_i . ';' . ( $doruva_blocks_color ? '--dbk-code-c:' . doruva_blocks_color( $doruva_blocks_color, '#fff' ) . ';' : '' );
			$doruva_blocks_code  = trim( (string) ( $doruva_blocks_item['code'] ?? '' ) );
			$doruva_blocks_brand = trim( wp_strip_all_tags( (string) ( $doruva_blocks_item['brand'] ?? '' ) ) );
			$doruva_blocks_logo  = doruva_blocks_svg( $doruva_blocks_item['logo'] ?? '' );
			$doruva_blocks_hid   = wp_unique_id( 'doruva-blocks-code-' );
			?>
			<li class="doruva-blocks-codes__item" style="<?php echo esc_attr( $doruva_blocks_style ); ?>">
				<article class="doruva-blocks-codes__card" aria-labelledby="<?php echo esc_attr( $doruva_blocks_hid ); ?>">
					<div class="doruva-blocks-codes__top">
						<?php if ( $doruva_blocks_logo ) : ?>
							<span class="doruva-blocks-codes__logo" aria-hidden="true"><?php echo $doruva_blocks_logo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() in doruva_blocks_svg(). ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['label'] ) ) : ?>
							<span class="doruva-blocks-codes__label"><?php echo esc_html( $doruva_blocks_item['label'] ); ?></span>
						<?php endif; ?>
					</div>
					<<?php echo tag_escape( $doruva_blocks_htag ); ?> class="doruva-blocks-codes__brand" id="<?php echo esc_attr( $doruva_blocks_hid ); ?>"><?php echo esc_html( $doruva_blocks_brand ); ?></<?php echo tag_escape( $doruva_blocks_htag ); ?>>
					<?php if ( ! empty( $doruva_blocks_item['product'] ) ) : ?>
						<p class="doruva-blocks-codes__product"><?php echo doruva_blocks_text( $doruva_blocks_item['product'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['offer'] ) ) : ?>
						<p class="doruva-blocks-codes__offer"><?php echo doruva_blocks_text( $doruva_blocks_item['offer'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( '' !== $doruva_blocks_code ) : ?>
						<div class="doruva-blocks-codes__code">
							<span class="doruva-blocks-sr"><?php esc_html_e( 'Code:', 'doruva-blocks' ); ?> </span>
							<code class="doruva-blocks-codes__value"><?php echo esc_html( $doruva_blocks_code ); ?></code>
							<button type="button" class="doruva-blocks-codes__copy" hidden data-code="<?php echo esc_attr( $doruva_blocks_code ); ?>" data-copied="<?php echo esc_attr( $doruva_blocks_copied ); ?>">
								<?php echo doruva_blocks_icon( 'copy' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
								<span class="doruva-blocks-codes__btn"><?php echo esc_html( $doruva_blocks_copy ); ?></span>
								<span class="doruva-blocks-sr">
									<?php
									/* translators: %s: discount code. */
									echo esc_html( sprintf( __( 'the code %s', 'doruva-blocks' ), $doruva_blocks_code ) );
									?>
								</span>
							</button>
							<span class="doruva-blocks-codes__status" role="status"></span>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
						<p class="doruva-blocks-codes__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['url'] ) ) : ?>
						<a class="doruva-blocks-codes__link" href="<?php echo esc_url( $doruva_blocks_item['url'] ); ?>" rel="sponsored noopener"><?php echo esc_html( ! empty( $doruva_blocks_item['linkText'] ) ? $doruva_blocks_item['linkText'] : __( 'Go to the shop', 'doruva-blocks' ) ); ?><span class="doruva-blocks-sr"> (<?php echo esc_html( $doruva_blocks_brand ); ?>)</span> <?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
					<?php endif; ?>
				</article>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( ! empty( $attributes['disclosure'] ) ) : ?>
		<p class="doruva-blocks-codes__disclosure"><?php echo doruva_blocks_text( $attributes['disclosure'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
