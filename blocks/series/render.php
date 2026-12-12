<?php
/**
 * Series viewer: a photographic series as a sequence of frames, each with a
 * number, a title, a place, a date and an optional camera line.
 *
 * "sequence" paces the frames down the page (landscape frames wide and
 * alternating, two portrait frames side by side); "rail" is a horizontal,
 * snap-scrolling strip. Two native radio buttons switch the list into a
 * contact sheet with CSS only. Every frame links to the full image, so the
 * series works without JavaScript; the script turns the links into a
 * full-screen viewer (arrow keys, Home / End, Esc, and a contact-sheet grid).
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
			return is_array( $item ) && ! empty( $item['mediaId'] ) && wp_attachment_is_image( (int) $item['mediaId'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add frames in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'rail' === ( $attributes['layout'] ?? 'sequence' ) ? 'rail' : 'sequence';
$doruva_blocks_label  = trim( wp_strip_all_tags( (string) ( $attributes['label'] ?? '' ) ) );
$doruva_blocks_label  = '' !== $doruva_blocks_label ? $doruva_blocks_label : __( 'Series', 'doruva-blocks' );
$doruva_blocks_count  = count( $doruva_blocks_items );
$doruva_blocks_sheet  = ! empty( $attributes['allowSheet'] );
$doruva_blocks_start  = $doruva_blocks_sheet && 'sheet' === ( $attributes['view'] ?? 'sequence' ) ? 'sheet' : 'sequence';
$doruva_blocks_uid    = wp_unique_id( 'doruva-blocks-series-' );
$doruva_blocks_credit = trim( (string) ( $attributes['credit'] ?? '' ) );

/* Orientation of every frame, for the pacing of the sequence. */
$doruva_blocks_frames = array();
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_meta     = wp_get_attachment_metadata( (int) $doruva_blocks_item['mediaId'] );
	$doruva_blocks_w        = ! empty( $doruva_blocks_meta['width'] ) ? (int) $doruva_blocks_meta['width'] : 3;
	$doruva_blocks_h        = ! empty( $doruva_blocks_meta['height'] ) ? (int) $doruva_blocks_meta['height'] : 2;
	$doruva_blocks_frames[] = array(
		'item'     => $doruva_blocks_item,
		'portrait' => $doruva_blocks_h > $doruva_blocks_w,
		'ratio'    => $doruva_blocks_h ? round( $doruva_blocks_w / $doruva_blocks_h, 4 ) : 1.5,
	);
}

/* Placement classes: a lone landscape frame is wide and alternates sides, two portrait frames in a row share it. */
$doruva_blocks_place = array();
$doruva_blocks_side  = 0;
for ( $doruva_blocks_i = 0; $doruva_blocks_i < $doruva_blocks_count; $doruva_blocks_i++ ) {
	$doruva_blocks_f = $doruva_blocks_frames[ $doruva_blocks_i ];
	if ( 0 === $doruva_blocks_i && ! $doruva_blocks_f['portrait'] ) {
		$doruva_blocks_place[ $doruva_blocks_i ] = 'is-full';
		continue;
	}
	if ( $doruva_blocks_f['portrait'] ) {
		$doruva_blocks_next = $doruva_blocks_frames[ $doruva_blocks_i + 1 ] ?? null;
		if ( $doruva_blocks_next && $doruva_blocks_next['portrait'] ) {
			$doruva_blocks_place[ $doruva_blocks_i ]     = 'is-pair is-pair-a';
			$doruva_blocks_place[ $doruva_blocks_i + 1 ] = 'is-pair is-pair-b';
			++$doruva_blocks_i;
			continue;
		}
		$doruva_blocks_place[ $doruva_blocks_i ] = 'is-solo ' . ( $doruva_blocks_side % 2 ? 'is-right' : 'is-left' );
	} else {
		$doruva_blocks_place[ $doruva_blocks_i ] = 'is-wide ' . ( $doruva_blocks_side % 2 ? 'is-right' : 'is-left' );
	}
	++$doruva_blocks_side;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-series is-' . $doruva_blocks_layout . ( ! empty( $attributes['viewer'] ) ? ' has-viewer' : '' ),
	)
);
$doruva_blocks_sizes   = 'rail' === $doruva_blocks_layout ? '(max-width: 782px) 88vw, 60vw' : '(max-width: 782px) 100vw, 80vw';
?>
<section <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> aria-label="<?php echo esc_attr( $doruva_blocks_label ); ?>" data-label="<?php echo esc_attr( $doruva_blocks_label ); ?>">
	<?php if ( $doruva_blocks_sheet ) : ?>
		<input class="doruva-blocks-series__radio is-seq" type="radio" name="<?php echo esc_attr( $doruva_blocks_uid ); ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-seq' ); ?>" <?php checked( 'sequence', $doruva_blocks_start ); ?>>
		<input class="doruva-blocks-series__radio is-sheet" type="radio" name="<?php echo esc_attr( $doruva_blocks_uid ); ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-sheet' ); ?>" <?php checked( 'sheet', $doruva_blocks_start ); ?>>
	<?php endif; ?>
	<div class="doruva-blocks-series__bar">
		<p class="doruva-blocks-series__count">
			<?php
			/* translators: %s: number of frames in the series. */
			echo esc_html( sprintf( _n( '%s frame', '%s frames', $doruva_blocks_count, 'doruva-blocks' ), number_format_i18n( $doruva_blocks_count ) ) );
			if ( $doruva_blocks_credit ) {
				echo ' <span class="doruva-blocks-series__credit">· ' . esc_html( $doruva_blocks_credit ) . '</span>';
			}
			?>
		</p>
		<?php if ( $doruva_blocks_sheet ) : ?>
			<div class="doruva-blocks-series__views">
				<span class="doruva-blocks-sr"><?php esc_html_e( 'View', 'doruva-blocks' ); ?></span>
				<label for="<?php echo esc_attr( $doruva_blocks_uid . '-seq' ); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M2 3h12v4H2zM2 9h12v4H2z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><?php esc_html_e( 'Sequence', 'doruva-blocks' ); ?></label>
				<label for="<?php echo esc_attr( $doruva_blocks_uid . '-sheet' ); ?>"><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M2 2h3v3H2zM6.5 2h3v3h-3zM11 2h3v3h-3zM2 6.5h3v3H2zM6.5 6.5h3v3h-3zM11 6.5h3v3h-3zM2 11h3v3H2zM6.5 11h3v3h-3zM11 11h3v3h-3z" fill="none" stroke="currentColor" stroke-width="1.1"/></svg><?php esc_html_e( 'Contact sheet', 'doruva-blocks' ); ?></label>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['viewer'] ) ) : ?>
			<button type="button" class="doruva-blocks-series__play" hidden><svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false"><path d="M1.5 5.5v-4h4M10.5 1.5h4v4M14.5 10.5v4h-4M5.5 14.5h-4v-4" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><?php esc_html_e( 'Full screen', 'doruva-blocks' ); ?></button>
		<?php endif; ?>
	</div>
	<ol class="doruva-blocks-series__list" role="list"<?php echo 'rail' === $doruva_blocks_layout ? ' tabindex="0" aria-label="' . esc_attr( $doruva_blocks_label ) . '"' : ''; ?>>
		<?php
		foreach ( $doruva_blocks_frames as $doruva_blocks_i => $doruva_blocks_f ) :
			$doruva_blocks_item  = $doruva_blocks_f['item'];
			$doruva_blocks_id    = (int) $doruva_blocks_item['mediaId'];
			$doruva_blocks_num   = sprintf( '%02d', $doruva_blocks_i + 1 );
			$doruva_blocks_title = trim( (string) ( $doruva_blocks_item['title'] ?? '' ) );
			$doruva_blocks_where = array_filter( array( trim( (string) ( $doruva_blocks_item['place'] ?? '' ) ), trim( (string) ( $doruva_blocks_item['date'] ?? '' ) ) ), 'strlen' );
			$doruva_blocks_cam   = trim( (string) ( $doruva_blocks_item['camera'] ?? '' ) );
			$doruva_blocks_attr  = array(
				'class' => 'doruva-blocks-series__img',
				'sizes' => $doruva_blocks_sizes,
			);
			if ( ! empty( $attributes['priority'] ) && 0 === $doruva_blocks_i ) {
				$doruva_blocks_attr['loading']       = false;
				$doruva_blocks_attr['fetchpriority'] = 'high';
			}
			$doruva_blocks_img  = doruva_blocks_image( $doruva_blocks_id, 'large', $doruva_blocks_attr );
			$doruva_blocks_full = wp_get_attachment_image_url( $doruva_blocks_id, 'full' );
			$doruva_blocks_set  = wp_get_attachment_image_srcset( $doruva_blocks_id, 'full' );
			$doruva_blocks_cls  = 'doruva-blocks-series__frame ' . ( $doruva_blocks_f['portrait'] ? 'is-p ' : 'is-l ' ) . ( $doruva_blocks_place[ $doruva_blocks_i ] ?? '' );
			?>
			<li class="<?php echo esc_attr( trim( $doruva_blocks_cls ) ); ?>" style="--doruva-blocks-ar:<?php echo esc_attr( $doruva_blocks_f['ratio'] ); ?>">
				<figure class="doruva-blocks-series__figure">
					<a class="doruva-blocks-series__open" href="<?php echo esc_url( $doruva_blocks_full ); ?>" data-index="<?php echo esc_attr( $doruva_blocks_i ); ?>"<?php echo $doruva_blocks_set ? ' data-srcset="' . esc_attr( $doruva_blocks_set ) . '"' : ''; ?>>
						<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by wp_get_attachment_image(). ?>
						<span class="doruva-blocks-sr">
							<?php
							/* translators: 1: frame number, 2: number of frames. */
							echo esc_html( sprintf( __( 'Open frame %1$s of %2$s', 'doruva-blocks' ), $doruva_blocks_i + 1, $doruva_blocks_count ) );
							?>
						</span>
					</a>
					<figcaption class="doruva-blocks-series__caption">
						<span class="doruva-blocks-series__num"><?php echo esc_html( $doruva_blocks_num ); ?><span class="doruva-blocks-series__of"> / <?php echo esc_html( sprintf( '%02d', $doruva_blocks_count ) ); ?></span></span>
						<?php if ( $doruva_blocks_title ) : ?>
							<span class="doruva-blocks-series__title"><?php echo doruva_blocks_text( $doruva_blocks_title ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
						<?php endif; ?>
						<?php if ( $doruva_blocks_where ) : ?>
							<span class="doruva-blocks-series__where"><?php echo esc_html( implode( ' · ', $doruva_blocks_where ) ); ?></span>
						<?php endif; ?>
						<?php if ( $doruva_blocks_cam ) : ?>
							<span class="doruva-blocks-series__cam"><?php echo esc_html( $doruva_blocks_cam ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
							<span class="doruva-blocks-series__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
						<?php endif; ?>
					</figcaption>
				</figure>
			</li>
		<?php endforeach; ?>
	</ol>
</section>
