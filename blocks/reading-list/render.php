<?php
/**
 * Reading list: books, records and podcasts as a shelf of covers drawn in
 * HTML (so the text stays crisp and translatable) or as a plain list.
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add books in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout   = in_array( $attributes['layout'] ?? 'shelf', array( 'shelf', 'list' ), true ) ? $attributes['layout'] : 'shelf';
$doruva_blocks_cols     = max( 2, min( 6, (int) ( $attributes['columns'] ?? 4 ) ) );
$doruva_blocks_show     = ! isset( $attributes['showStatus'] ) || ! empty( $attributes['showStatus'] );
$doruva_blocks_statuses = array(
	'reading' => __( 'Reading now', 'doruva-blocks' ),
	'read'    => __( 'Read', 'doruva-blocks' ),
	'next'    => __( 'Up next', 'doruva-blocks' ),
	'paused'  => __( 'Set aside', 'doruva-blocks' ),
	'reread'  => __( 'Rereading', 'doruva-blocks' ),
);
$doruva_blocks_kinds    = array(
	'book'    => __( 'Book', 'doruva-blocks' ),
	'album'   => __( 'Record', 'doruva-blocks' ),
	'podcast' => __( 'Podcast', 'doruva-blocks' ),
);
$doruva_blocks_tones    = array( 'indigo', 'red', 'olive', 'sea', 'ochre', 'ink', 'paper' );
$doruva_blocks_wrapper  = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-reading is-' . $doruva_blocks_layout,
		'style' => '--doruva-blocks-reading-cols:' . $doruva_blocks_cols,
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-reading__list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_status = isset( $doruva_blocks_statuses[ $doruva_blocks_item['status'] ?? '' ] ) ? $doruva_blocks_item['status'] : '';
			$doruva_blocks_kind   = isset( $doruva_blocks_kinds[ $doruva_blocks_item['kind'] ?? '' ] ) ? $doruva_blocks_item['kind'] : 'book';
			$doruva_blocks_tone   = in_array( $doruva_blocks_item['tone'] ?? '', $doruva_blocks_tones, true ) ? $doruva_blocks_item['tone'] : $doruva_blocks_tones[ $doruva_blocks_i % 5 ];
			$doruva_blocks_rating = max( 0, min( 5, (int) ( $doruva_blocks_item['rating'] ?? 0 ) ) );
			$doruva_blocks_url    = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_class  = 'doruva-blocks-book is-' . $doruva_blocks_kind . ' is-tone-' . $doruva_blocks_tone . ( $doruva_blocks_status ? ' is-' . $doruva_blocks_status : '' );
			?>
			<li class="<?php echo esc_attr( $doruva_blocks_class ); ?>">
				<?php if ( 'shelf' === $doruva_blocks_layout ) : ?>
					<div class="doruva-blocks-book__cover" aria-hidden="true">
						<span class="doruva-blocks-book__cover-title"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></span>
						<?php if ( ! empty( $doruva_blocks_item['author'] ) ) : ?>
							<span class="doruva-blocks-book__cover-author"><?php echo esc_html( $doruva_blocks_item['author'] ); ?></span>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="doruva-blocks-book__body">
					<?php
					$doruva_blocks_parts = array();
					if ( $doruva_blocks_show && $doruva_blocks_status ) {
						$doruva_blocks_parts[] = $doruva_blocks_statuses[ $doruva_blocks_status ];
					}
					if ( 'book' !== $doruva_blocks_kind ) {
						$doruva_blocks_parts[] = $doruva_blocks_kinds[ $doruva_blocks_kind ];
					}
					?>
					<?php if ( $doruva_blocks_parts ) : ?>
						<p class="doruva-blocks-book__status"><?php echo esc_html( implode( ' · ', $doruva_blocks_parts ) ); ?></p>
					<?php endif; ?>
					<p class="doruva-blocks-book__title">
						<?php if ( $doruva_blocks_url ) : ?>
							<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $doruva_blocks_item['title'] ); ?>
						<?php endif; ?>
					</p>
					<?php if ( ! empty( $doruva_blocks_item['author'] ) || ! empty( $doruva_blocks_item['year'] ) ) : ?>
						<p class="doruva-blocks-book__author"><?php echo esc_html( trim( ( $doruva_blocks_item['author'] ?? '' ) . ( ! empty( $doruva_blocks_item['year'] ) ? ' · ' . $doruva_blocks_item['year'] : '' ), ' ·' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $doruva_blocks_rating ) : ?>
						<p class="doruva-blocks-book__rating">
							<span aria-hidden="true"><?php echo esc_html( str_repeat( "\u{2605}", $doruva_blocks_rating ) . str_repeat( "\u{2606}", 5 - $doruva_blocks_rating ) ); ?></span>
							<span class="screen-reader-text">
								<?php
								/* translators: %d: rating out of five. */
								echo esc_html( sprintf( __( '%d out of 5', 'doruva-blocks' ), $doruva_blocks_rating ) );
								?>
							</span>
						</p>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
						<p class="doruva-blocks-book__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
