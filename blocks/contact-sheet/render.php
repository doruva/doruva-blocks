<?php
/**
 * Contact sheet: frames in rows like a printed contact sheet, with frame
 * numbers, an edge print line and grease-pencil marks — a hand-drawn circle
 * for a chosen frame, a dot for "maybe", a stroke for a rejected one. Every
 * mark has a text equivalent and the legend counts them.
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
			return is_array( $item ) && ! empty( $item['mediaId'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add frames in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols  = max( 3, min( 8, (int) ( $attributes['columns'] ?? 6 ) ) );
$doruva_blocks_tone  = 'light' === ( $attributes['tone'] ?? 'dark' ) ? 'light' : 'dark';
$doruva_blocks_edge  = trim( wp_strip_all_tags( (string) ( $attributes['edge'] ?? '' ) ) );
$doruva_blocks_notes = ! empty( $attributes['showNotes'] );
$doruva_blocks_marks = array(
	'select' => __( 'Chosen', 'doruva-blocks' ),
	'maybe'  => __( 'Maybe', 'doruva-blocks' ),
	'reject' => __( 'Rejected', 'doruva-blocks' ),
);
$doruva_blocks_tally = array_fill_keys( array_keys( $doruva_blocks_marks ), 0 );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-sheet is-' . $doruva_blocks_tone,
		'style' => '--doruva-blocks-sheet-cols:' . $doruva_blocks_cols,
	)
);

/* Hand-drawn shapes (one per mark), slightly different on every frame so the pencil looks human. */
$doruva_blocks_draw = static function ( $mark, $seed ) {
	$j = static function ( $n ) use ( $seed ) {
		return round( ( ( ( $seed * 37 + $n * 11 ) % 9 ) - 4 ) * 0.6, 1 );
	};
	if ( 'select' === $mark ) {
		return '<svg class="doruva-blocks-sheet__mark" viewBox="0 0 100 70" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M' . ( 12 + $j( 1 ) ) . ' ' . ( 38 + $j( 2 ) ) . 'C' . ( 10 + $j( 3 ) ) . ' 10 ' . ( 88 + $j( 4 ) ) . ' ' . ( 4 + $j( 5 ) ) . ' ' . ( 94 + $j( 6 ) ) . ' 32C' . ( 99 + $j( 7 ) ) . ' 60 ' . ( 20 + $j( 8 ) ) . ' 70 6 ' . ( 46 + $j( 9 ) ) . 'C2 34 ' . ( 30 + $j( 10 ) ) . ' 8 ' . ( 58 + $j( 2 ) ) . ' 10" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>';
	}
	if ( 'reject' === $mark ) {
		return '<svg class="doruva-blocks-sheet__mark" viewBox="0 0 100 70" preserveAspectRatio="none" aria-hidden="true" focusable="false"><path d="M' . ( 10 + $j( 1 ) ) . ' ' . ( 62 + $j( 3 ) ) . 'L' . ( 90 + $j( 2 ) ) . ' ' . ( 8 + $j( 4 ) ) . '" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" vector-effect="non-scaling-stroke"/></svg>';
	}
	if ( 'maybe' === $mark ) {
		return '<svg class="doruva-blocks-sheet__mark is-dot" viewBox="0 0 20 20" aria-hidden="true" focusable="false"><circle cx="10" cy="10" r="6" fill="currentColor"/></svg>';
	}
	return '';
};
?>
<figure <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_edge ) : ?>
		<p class="doruva-blocks-sheet__edge" aria-hidden="true"><span><?php echo esc_html( $doruva_blocks_edge ); ?></span><span><?php echo esc_html( $doruva_blocks_edge ); ?></span></p>
	<?php endif; ?>
	<ol class="doruva-blocks-sheet__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_mark = (string) ( $doruva_blocks_item['mark'] ?? '' );
			$doruva_blocks_mark = isset( $doruva_blocks_marks[ $doruva_blocks_mark ] ) ? $doruva_blocks_mark : '';
			if ( $doruva_blocks_mark ) {
				++$doruva_blocks_tally[ $doruva_blocks_mark ];
			}
			$doruva_blocks_lbl = trim( (string) ( $doruva_blocks_item['label'] ?? '' ) );
			$doruva_blocks_lbl = '' !== $doruva_blocks_lbl ? $doruva_blocks_lbl : (string) ( $doruva_blocks_i + 1 );
			$doruva_blocks_img = doruva_blocks_image(
				(int) $doruva_blocks_item['mediaId'],
				'medium_large',
				array(
					'class' => 'doruva-blocks-sheet__img',
					'sizes' => '(max-width: 782px) 33vw, ' . (int) ceil( 100 / $doruva_blocks_cols ) . 'vw',
				)
			);
			$doruva_blocks_url = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_tag = $doruva_blocks_url ? 'a' : 'div';
			?>
			<li class="doruva-blocks-sheet__frame<?php echo $doruva_blocks_mark ? ' is-' . esc_attr( $doruva_blocks_mark ) : ''; ?>">
				<<?php echo tag_escape( $doruva_blocks_tag ); ?> class="doruva-blocks-sheet__pic"<?php echo $doruva_blocks_url ? ' href="' . esc_url( $doruva_blocks_url ) . '"' : ''; ?>>
					<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
					<?php echo $doruva_blocks_draw( $doruva_blocks_mark, $doruva_blocks_i + 3 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG built from numbers. ?>
					<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
						<span class="doruva-blocks-sr"><?php echo esc_html( wp_strip_all_tags( $doruva_blocks_item['title'] ) ); ?></span>
					<?php endif; ?>
				</<?php echo tag_escape( $doruva_blocks_tag ); ?>>
				<span class="doruva-blocks-sheet__num"><?php echo esc_html( $doruva_blocks_lbl ); ?><?php echo $doruva_blocks_mark ? '<span class="doruva-blocks-sr"> · ' . esc_html( $doruva_blocks_marks[ $doruva_blocks_mark ] ) . '</span>' : ''; ?></span>
				<?php if ( $doruva_blocks_notes && ! empty( $doruva_blocks_item['note'] ) ) : ?>
					<span class="doruva-blocks-sheet__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php if ( ! empty( $attributes['showLegend'] ) && array_sum( $doruva_blocks_tally ) ) : ?>
		<figcaption class="doruva-blocks-sheet__legend">
			<?php
			foreach ( $doruva_blocks_tally as $doruva_blocks_key => $doruva_blocks_n ) :
				if ( ! $doruva_blocks_n ) {
					continue;
				}
				?>
				<span class="doruva-blocks-sheet__key is-<?php echo esc_attr( $doruva_blocks_key ); ?>"><?php echo $doruva_blocks_draw( $doruva_blocks_key, 1 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><?php echo esc_html( sprintf( '%s: %s', $doruva_blocks_marks[ $doruva_blocks_key ], number_format_i18n( $doruva_blocks_n ) ) ); ?></span>
			<?php endforeach; ?>
			<span class="doruva-blocks-sheet__total">
				<?php
				/* translators: %s: number of frames on the sheet. */
				echo esc_html( sprintf( _n( '%s frame on the sheet', '%s frames on the sheet', count( $doruva_blocks_items ), 'doruva-blocks' ), number_format_i18n( count( $doruva_blocks_items ) ) ) );
				?>
			</span>
		</figcaption>
	<?php endif; ?>
</figure>
