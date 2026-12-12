<?php
/**
 * Case study cards: image, client and sector, title and the headline result.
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add case studies in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout  = 'list' === ( $attributes['layout'] ?? 'grid' ) ? 'list' : 'grid';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-cases is-' . $doruva_blocks_layout ) );
?>
<ul <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> role="list">
	<?php
	foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
		$doruva_blocks_url = (string) ( $doruva_blocks_item['url'] ?? '' );
		$doruva_blocks_img = doruva_blocks_image(
			(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
			'large',
			array(
				'class' => 'doruva-blocks-case__img',
				'sizes' => 'list' === $doruva_blocks_layout ? '(max-width: 782px) 100vw, 45vw' : '(max-width: 782px) 100vw, 33vw',
			)
		);
		$doruva_blocks_meta = array_filter( array( $doruva_blocks_item['client'] ?? '', $doruva_blocks_item['sector'] ?? '' ) );
		?>
		<li class="doruva-blocks-case">
			<article class="doruva-blocks-case__card">
				<?php if ( $doruva_blocks_img ) : ?>
					<div class="doruva-blocks-case__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></div>
				<?php endif; ?>
				<div class="doruva-blocks-case__body">
					<?php if ( $doruva_blocks_meta ) : ?>
						<p class="doruva-blocks-case__meta"><?php echo esc_html( implode( ' · ', $doruva_blocks_meta ) ); ?></p>
					<?php endif; ?>
					<h3 class="doruva-blocks-case__title">
						<?php if ( $doruva_blocks_url ) : ?>
							<a class="doruva-blocks-case__link" href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></a>
						<?php else : ?>
							<?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
						<?php endif; ?>
					</h3>
					<?php if ( ! empty( $doruva_blocks_item['metric'] ) ) : ?>
						<p class="doruva-blocks-case__result">
							<span class="doruva-blocks-case__metric"><?php echo esc_html( $doruva_blocks_item['metric'] ); ?></span>
							<span class="doruva-blocks-case__metric-label"><?php echo esc_html( $doruva_blocks_item['metricLabel'] ?? '' ); ?></span>
						</p>
					<?php endif; ?>
					<?php if ( $doruva_blocks_url ) : ?>
						<span class="doruva-blocks-case__cta" aria-hidden="true"><?php echo esc_html( ! empty( $doruva_blocks_item['linkText'] ) ? $doruva_blocks_item['linkText'] : __( 'Read the case', 'doruva-blocks' ) ); ?><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
					<?php endif; ?>
				</div>
			</article>
		</li>
	<?php endforeach; ?>
</ul>
