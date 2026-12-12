<?php
/**
 * Lookbook hotspots: a room photo with numbered pins on the pieces in it and
 * a numbered list of those pieces. The list carries the links and the text,
 * so keyboard and screen reader users get everything without the pins; the
 * pins are a pointer-only shortcut to the same links.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_points = array_slice(
	array_values(
		array_filter(
			(array) ( $attributes['points'] ?? array() ),
			static function ( $item ) {
				return is_array( $item ) && ! empty( $item['title'] );
			}
		)
	),
	0,
	8
);

$doruva_blocks_image = doruva_blocks_image(
	(int) ( $attributes['mediaId'] ?? 0 ),
	'full',
	array(
		'class' => 'doruva-blocks-hotspots__img',
		'sizes' => '(max-width: 1023px) 100vw, 60vw',
	)
);

if ( ! $doruva_blocks_image ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Choose a photo and add points in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-hotspots' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<figure class="doruva-blocks-hotspots__figure">
		<div class="doruva-blocks-hotspots__frame">
			<?php echo $doruva_blocks_image; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
			<?php
			foreach ( $doruva_blocks_points as $doruva_blocks_i => $doruva_blocks_p ) :
				$doruva_blocks_x   = max( 3, min( 97, (float) ( $doruva_blocks_p['x'] ?? 50 ) ) );
				$doruva_blocks_y   = max( 3, min( 97, (float) ( $doruva_blocks_p['y'] ?? 50 ) ) );
				$doruva_blocks_url = (string) ( $doruva_blocks_p['url'] ?? '' );
				$doruva_blocks_tag = $doruva_blocks_url ? 'a' : 'span';
				?>
				<<?php echo esc_html( $doruva_blocks_tag ); ?> class="doruva-blocks-hotspots__pin<?php echo $doruva_blocks_x > 62 ? ' is-left' : ''; ?>" style="left:<?php echo esc_attr( $doruva_blocks_x ); ?>%;top:<?php echo esc_attr( $doruva_blocks_y ); ?>%"<?php echo $doruva_blocks_url ? ' href="' . esc_url( $doruva_blocks_url ) . '" tabindex="-1"' : ''; ?> aria-hidden="true">
					<span class="doruva-blocks-hotspots__num"><?php echo (int) ( $doruva_blocks_i + 1 ); ?></span>
					<span class="doruva-blocks-hotspots__tip"><?php echo esc_html( $doruva_blocks_p['title'] ); ?><?php echo ! empty( $doruva_blocks_p['price'] ) ? '<small>' . esc_html( $doruva_blocks_p['price'] ) . '</small>' : ''; ?></span>
				</<?php echo esc_html( $doruva_blocks_tag ); ?>>
			<?php endforeach; ?>
		</div>
		<?php if ( ! empty( $attributes['caption'] ) ) : ?>
			<figcaption class="doruva-blocks-hotspots__caption"><?php echo doruva_blocks_text( $attributes['caption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></figcaption>
		<?php endif; ?>
	</figure>
	<?php if ( $doruva_blocks_points ) : ?>
		<div class="doruva-blocks-hotspots__key">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<p class="doruva-blocks-hotspots__title"><?php echo esc_html( $attributes['title'] ); ?></p>
			<?php endif; ?>
			<ol class="doruva-blocks-hotspots__list">
				<?php foreach ( $doruva_blocks_points as $doruva_blocks_i => $doruva_blocks_p ) : ?>
					<li class="doruva-blocks-hotspots__item">
						<span class="doruva-blocks-hotspots__num" aria-hidden="true"><?php echo (int) ( $doruva_blocks_i + 1 ); ?></span>
						<span class="doruva-blocks-hotspots__text">
							<?php if ( ! empty( $doruva_blocks_p['url'] ) ) : ?>
								<a class="doruva-blocks-hotspots__name" href="<?php echo esc_url( $doruva_blocks_p['url'] ); ?>"><?php echo esc_html( $doruva_blocks_p['title'] ); ?></a>
							<?php else : ?>
								<span class="doruva-blocks-hotspots__name"><?php echo esc_html( $doruva_blocks_p['title'] ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_p['text'] ) ) : ?>
								<span class="doruva-blocks-hotspots__desc"><?php echo doruva_blocks_text( $doruva_blocks_p['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_p['price'] ) ) : ?>
								<span class="doruva-blocks-hotspots__price"><?php echo esc_html( $doruva_blocks_p['price'] ); ?></span>
							<?php endif; ?>
						</span>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	<?php endif; ?>
</div>
