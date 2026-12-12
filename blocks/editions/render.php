<?php
/**
 * Print editions: fine-art prints sold by enquiry. Every print has an image,
 * a title, the series and year, the paper and process, and a real table of
 * sizes (size | edition | price | availability). The enquiry link writes a
 * WhatsApp message (or an email) naming the print; the site sells and stores
 * nothing.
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
			return is_array( $item ) && ( ! empty( $item['title'] ) || ! empty( $item['mediaId'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add prints in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'cards' === ( $attributes['layout'] ?? 'rows' ) ? 'cards' : 'rows';
$doruva_blocks_level  = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_htag   = 'h' . $doruva_blocks_level;
$doruva_blocks_wa     = preg_replace( '/\D+/', '', (string) ( $attributes['whatsapp'] ?? '' ) );
$doruva_blocks_mail   = sanitize_email( (string) ( $attributes['email'] ?? '' ) );
$doruva_blocks_msg    = trim( (string) ( $attributes['message'] ?? '' ) );
/* translators: %s: title of the print. */
$doruva_blocks_msg = '' !== $doruva_blocks_msg ? $doruva_blocks_msg : __( 'Hello, I would like to ask about the print “%s”.', 'doruva-blocks' );
$doruva_blocks_btn = trim( (string) ( $attributes['buttonText'] ?? '' ) );
$doruva_blocks_btn = '' !== $doruva_blocks_btn ? $doruva_blocks_btn : __( 'Ask about this print', 'doruva-blocks' );

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-editions is-' . $doruva_blocks_layout ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-editions__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_title = trim( wp_strip_all_tags( (string) ( $doruva_blocks_item['title'] ?? '' ) ) );
			$doruva_blocks_meta  = array_filter( array( trim( (string) ( $doruva_blocks_item['series'] ?? '' ) ), trim( (string) ( $doruva_blocks_item['year'] ?? '' ) ) ), 'strlen' );
			$doruva_blocks_rows  = array();
			foreach ( doruva_blocks_lines( $doruva_blocks_item['sizes'] ?? '' ) as $doruva_blocks_line ) {
				$doruva_blocks_bits   = array_map( 'trim', explode( '|', $doruva_blocks_line ) );
				$doruva_blocks_avail  = $doruva_blocks_bits[3] ?? '';
				$doruva_blocks_rows[] = array(
					'size'  => $doruva_blocks_bits[0],
					'ed'    => $doruva_blocks_bits[1] ?? '',
					'price' => $doruva_blocks_bits[2] ?? '',
					'avail' => $doruva_blocks_avail,
					'sold'  => (bool) preg_match( '/^0(\D|$)/', $doruva_blocks_avail ),
				);
			}
			$doruva_blocks_text = str_replace( '%s', $doruva_blocks_title, $doruva_blocks_msg );
			if ( $doruva_blocks_wa ) {
				$doruva_blocks_href = 'https://wa.me/' . $doruva_blocks_wa . '?text=' . rawurlencode( $doruva_blocks_text );
			} elseif ( $doruva_blocks_mail ) {
				$doruva_blocks_href = 'mailto:' . $doruva_blocks_mail . '?subject=' . rawurlencode( $doruva_blocks_title ) . '&body=' . rawurlencode( $doruva_blocks_text );
			} else {
				$doruva_blocks_href = '';
			}
			$doruva_blocks_img = doruva_blocks_image(
				(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
				'large',
				array(
					'class' => 'doruva-blocks-editions__img',
					'sizes' => 'cards' === $doruva_blocks_layout ? '(max-width: 782px) 100vw, 30vw' : '(max-width: 782px) 100vw, 40vw',
				)
			);
			$doruva_blocks_hid = wp_unique_id( 'doruva-blocks-ed-' );
			?>
			<li class="doruva-blocks-editions__item">
				<article class="doruva-blocks-editions__print" aria-labelledby="<?php echo esc_attr( $doruva_blocks_hid ); ?>">
					<?php if ( $doruva_blocks_img ) : ?>
						<div class="doruva-blocks-editions__media">
							<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
						</div>
					<?php endif; ?>
					<div class="doruva-blocks-editions__body">
						<?php if ( ! empty( $doruva_blocks_item['code'] ) ) : ?>
							<p class="doruva-blocks-editions__code"><?php echo esc_html( $doruva_blocks_item['code'] ); ?></p>
						<?php endif; ?>
						<<?php echo tag_escape( $doruva_blocks_htag ); ?> class="doruva-blocks-editions__title" id="<?php echo esc_attr( $doruva_blocks_hid ); ?>"><?php echo esc_html( $doruva_blocks_title ); ?></<?php echo tag_escape( $doruva_blocks_htag ); ?>>
						<?php if ( $doruva_blocks_meta ) : ?>
							<p class="doruva-blocks-editions__meta"><?php echo esc_html( implode( ' · ', $doruva_blocks_meta ) ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['paper'] ) ) : ?>
							<p class="doruva-blocks-editions__paper"><?php echo doruva_blocks_text( $doruva_blocks_item['paper'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_rows ) : ?>
							<div class="doruva-blocks-editions__tablewrap">
								<table class="doruva-blocks-editions__table">
									<caption class="doruva-blocks-sr">
										<?php
										/* translators: %s: title of the print. */
										echo esc_html( sprintf( __( 'Sizes, editions and prices of “%s”', 'doruva-blocks' ), $doruva_blocks_title ) );
										?>
									</caption>
									<thead>
										<tr>
											<th scope="col"><?php esc_html_e( 'Size', 'doruva-blocks' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Edition', 'doruva-blocks' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Price', 'doruva-blocks' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Available', 'doruva-blocks' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $doruva_blocks_rows as $doruva_blocks_row ) : ?>
											<tr<?php echo $doruva_blocks_row['sold'] ? ' class="is-sold"' : ''; ?>>
												<th scope="row"><?php echo esc_html( $doruva_blocks_row['size'] ); ?></th>
												<td><?php echo esc_html( $doruva_blocks_row['ed'] ); ?></td>
												<td class="doruva-blocks-editions__price"><?php echo esc_html( $doruva_blocks_row['price'] ); ?></td>
												<td><?php echo esc_html( $doruva_blocks_row['avail'] ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
							<p class="doruva-blocks-editions__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_href ) : ?>
							<a class="doruva-blocks-editions__ask" href="<?php echo esc_url( $doruva_blocks_href, array( 'https', 'mailto' ) ); ?>"<?php echo $doruva_blocks_wa ? ' rel="noopener" target="_blank"' : ''; ?>><?php echo esc_html( $doruva_blocks_btn ); ?><span class="doruva-blocks-sr"> (<?php echo esc_html( $doruva_blocks_title ); ?>)</span> <?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
						<?php endif; ?>
					</div>
				</article>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( ! empty( $attributes['footnote'] ) ) : ?>
		<p class="doruva-blocks-editions__foot"><?php echo doruva_blocks_text( $attributes['footnote'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
