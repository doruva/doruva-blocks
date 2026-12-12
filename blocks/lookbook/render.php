<?php
/**
 * Lookbook viewer: a sequence of looks. Each look has a photo, a look number,
 * a title, the pieces it is made of (with links) and a shop-the-look link.
 * "rail" is a horizontal, snap-scrolling sequence with a counter and previous /
 * next buttons (the buttons appear only when the script runs; without it the
 * rail is still a keyboard-scrollable region). "stack" is an editorial,
 * alternating vertical sequence.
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
			return is_array( $item ) && ( ! empty( $item['mediaId'] ) || ! empty( $item['title'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add looks in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'stack' === ( $attributes['layout'] ?? 'rail' ) ? 'stack' : 'rail';
$doruva_blocks_label  = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_label  = $doruva_blocks_label ? $doruva_blocks_label : __( 'Lookbook', 'doruva-blocks' );
$doruva_blocks_cta    = trim( (string) ( $attributes['linkText'] ?? '' ) );
$doruva_blocks_cta    = $doruva_blocks_cta ? $doruva_blocks_cta : __( 'Shop the look', 'doruva-blocks' );
$doruva_blocks_count  = count( $doruva_blocks_items );
$doruva_blocks_sizes  = 'rail' === $doruva_blocks_layout ? '(max-width: 782px) 84vw, 38vw' : '(max-width: 782px) 100vw, 56vw';

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-lookbook is-' . $doruva_blocks_layout ) );
?>
<section <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> aria-label="<?php echo esc_attr( $doruva_blocks_label ); ?>">
	<?php if ( 'rail' === $doruva_blocks_layout ) : ?>
		<div class="doruva-blocks-lookbook__bar">
			<p class="doruva-blocks-lookbook__counter" aria-hidden="true"><span class="doruva-blocks-lookbook__current">01</span> / <?php echo esc_html( sprintf( '%02d', $doruva_blocks_count ) ); ?></p>
			<div class="doruva-blocks-lookbook__nav" hidden>
				<button type="button" class="doruva-blocks-lookbook__btn is-prev" aria-label="<?php esc_attr_e( 'Previous look', 'doruva-blocks' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
				<button type="button" class="doruva-blocks-lookbook__btn is-next" aria-label="<?php esc_attr_e( 'Next look', 'doruva-blocks' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="1.6"/></svg></button>
			</div>
		</div>
	<?php endif; ?>
	<ol class="doruva-blocks-lookbook__list"<?php echo 'rail' === $doruva_blocks_layout ? ' tabindex="0" role="list" aria-label="' . esc_attr( $doruva_blocks_label ) . '"' : ' role="list"'; ?>>
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_num   = trim( (string) ( $doruva_blocks_item['number'] ?? '' ) );
			$doruva_blocks_num   = '' !== $doruva_blocks_num ? $doruva_blocks_num : sprintf( '%02d', $doruva_blocks_i + 1 );
			$doruva_blocks_attr  = array(
				'class' => 'doruva-blocks-lookbook__img',
				'sizes' => $doruva_blocks_sizes,
			);
			if ( ! empty( $attributes['priority'] ) && 0 === $doruva_blocks_i ) {
				$doruva_blocks_attr['loading']       = false;
				$doruva_blocks_attr['fetchpriority'] = 'high';
			}
			$doruva_blocks_img    = doruva_blocks_image( (int) ( $doruva_blocks_item['mediaId'] ?? 0 ), 'large', $doruva_blocks_attr );
			$doruva_blocks_pieces = array();
			foreach ( doruva_blocks_lines( $doruva_blocks_item['pieces'] ?? '' ) as $doruva_blocks_line ) {
				$doruva_blocks_bits     = array_map( 'trim', explode( '|', $doruva_blocks_line ) );
				$doruva_blocks_pieces[] = array( $doruva_blocks_bits[0], $doruva_blocks_bits[1] ?? '', $doruva_blocks_bits[2] ?? '' );
			}
			$doruva_blocks_url = (string) ( $doruva_blocks_item['url'] ?? '' );
			?>
			<li class="doruva-blocks-lookbook__look" data-look="<?php echo esc_attr( $doruva_blocks_i + 1 ); ?>">
				<figure class="doruva-blocks-lookbook__figure">
					<div class="doruva-blocks-lookbook__media">
						<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
						<span class="doruva-blocks-lookbook__num" aria-hidden="true"><?php echo esc_html( $doruva_blocks_num ); ?></span>
					</div>
					<figcaption class="doruva-blocks-lookbook__caption">
						<p class="doruva-blocks-lookbook__label">
							<?php
							/* translators: %s: look number, e.g. 04. */
							echo esc_html( sprintf( __( 'Look %s', 'doruva-blocks' ), $doruva_blocks_num ) );
							?>
						</p>
						<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
							<p class="doruva-blocks-lookbook__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_pieces ) : ?>
							<ul class="doruva-blocks-lookbook__pieces" role="list">
								<?php foreach ( $doruva_blocks_pieces as $doruva_blocks_piece ) : ?>
									<li>
										<?php if ( $doruva_blocks_piece[2] ) : ?>
											<a href="<?php echo esc_url( $doruva_blocks_piece[2] ); ?>"><?php echo esc_html( $doruva_blocks_piece[0] ); ?></a>
										<?php else : ?>
											<span><?php echo esc_html( $doruva_blocks_piece[0] ); ?></span>
										<?php endif; ?>
										<?php if ( $doruva_blocks_piece[1] ) : ?>
											<span class="doruva-blocks-lookbook__price"><?php echo esc_html( $doruva_blocks_piece[1] ); ?></span>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
							<p class="doruva-blocks-lookbook__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_url ) : ?>
							<a class="doruva-blocks-lookbook__cta" href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_cta ); ?><span class="doruva-blocks-sr"> <?php echo esc_html( sprintf( '(%s)', sprintf( /* translators: %s: look number, e.g. 04. */ __( 'Look %s', 'doruva-blocks' ), $doruva_blocks_num ) ) ); ?></span> <?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
						<?php endif; ?>
					</figcaption>
				</figure>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
