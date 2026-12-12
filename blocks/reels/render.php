<?php
/**
 * Reels rail: vertical 9:16 video cards. Each card shows a poster image; the
 * muted clip (preload="none") plays on hover or with its play button, which
 * stays visible as a pause button while it plays. Reduced motion: nothing plays
 * by itself. Without JavaScript each card links to its video file (or to the
 * poster, or to the card's link when there is no video).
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
			return is_array( $item ) && ( ! empty( $item['posterId'] ) || ! empty( $item['videoId'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add videos and poster images in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'grid' === ( $attributes['layout'] ?? 'rail' ) ? 'grid' : 'rail';
$doruva_blocks_level  = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_htag   = 'h' . $doruva_blocks_level;
$doruva_blocks_label  = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_label  = '' !== $doruva_blocks_label ? $doruva_blocks_label : __( 'Short videos', 'doruva-blocks' );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                    => 'doruva-blocks-reels is-' . $doruva_blocks_layout,
		'data-doruva-blocks-reels' => '1',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-reels__list" role="list" aria-label="<?php echo esc_attr( $doruva_blocks_label ); ?>"<?php echo 'rail' === $doruva_blocks_layout ? ' tabindex="0"' : ''; ?>>
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_title  = trim( wp_strip_all_tags( (string) ( $doruva_blocks_item['title'] ?? '' ) ) );
			$doruva_blocks_vid    = (int) ( $doruva_blocks_item['videoId'] ?? 0 );
			$doruva_blocks_vurl   = '';
			$doruva_blocks_vtype  = '';
			if ( $doruva_blocks_vid ) {
				$doruva_blocks_mime = (string) get_post_mime_type( $doruva_blocks_vid );
				if ( 0 === strpos( $doruva_blocks_mime, 'video/' ) ) {
					$doruva_blocks_vurl  = (string) wp_get_attachment_url( $doruva_blocks_vid );
					$doruva_blocks_vtype = $doruva_blocks_mime;
				}
			}
			$doruva_blocks_pid    = (int) ( $doruva_blocks_item['posterId'] ?? 0 );
			$doruva_blocks_purl   = $doruva_blocks_pid ? (string) wp_get_attachment_image_url( $doruva_blocks_pid, 'large' ) : '';
			$doruva_blocks_poster = doruva_blocks_image(
				$doruva_blocks_pid,
				'large',
				array(
					'class' => 'doruva-blocks-reels__poster',
					'sizes' => 'rail' === $doruva_blocks_layout ? '(max-width: 782px) 62vw, 300px' : '(max-width: 782px) 50vw, 25vw',
				)
			);
			$doruva_blocks_open = $doruva_blocks_vurl ? $doruva_blocks_vurl : ( ! empty( $doruva_blocks_item['url'] ) ? (string) $doruva_blocks_item['url'] : $doruva_blocks_purl );
			$doruva_blocks_hid  = wp_unique_id( 'doruva-blocks-reel-' );
			?>
			<li class="doruva-blocks-reels__item" style="<?php echo esc_attr( '--dbk-i:' . $doruva_blocks_i ); ?>">
				<article class="doruva-blocks-reels__card" aria-labelledby="<?php echo esc_attr( $doruva_blocks_hid ); ?>">
					<div class="doruva-blocks-reels__media">
						<?php echo $doruva_blocks_poster; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
						<?php if ( $doruva_blocks_vurl ) : ?>
							<video class="doruva-blocks-reels__video" muted loop playsinline preload="none" disablepictureinpicture aria-hidden="true" tabindex="-1">
								<source src="<?php echo esc_url( $doruva_blocks_vurl ); ?>" type="<?php echo esc_attr( $doruva_blocks_vtype ); ?>">
							</video>
						<?php endif; ?>
						<?php if ( $doruva_blocks_open ) : ?>
							<a class="doruva-blocks-reels__open" href="<?php echo esc_url( $doruva_blocks_open ); ?>">
								<span class="doruva-blocks-reels__badge" aria-hidden="true"><?php echo doruva_blocks_icon( 'play' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
								<span class="doruva-blocks-sr">
									<?php
									/* translators: %s: video title. */
									echo esc_html( sprintf( $doruva_blocks_vurl ? __( 'Watch: %s', 'doruva-blocks' ) : __( 'Open: %s', 'doruva-blocks' ), $doruva_blocks_title ) );
									?>
								</span>
							</a>
						<?php endif; ?>
						<?php if ( $doruva_blocks_vurl ) : ?>
							<button type="button" class="doruva-blocks-reels__toggle" hidden aria-pressed="false" data-title="<?php echo esc_attr( $doruva_blocks_title ); ?>">
								<span class="doruva-blocks-reels__i-play" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" focusable="false"><path d="M8 5.5v13l10-6.5z" fill="currentColor"/></svg></span>
								<span class="doruva-blocks-reels__i-pause" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" focusable="false"><path d="M7 5h3.5v14H7zM13.5 5H17v14h-3.5z" fill="currentColor"/></svg></span>
								<span class="doruva-blocks-sr doruva-blocks-reels__state">
									<?php
									/* translators: %s: video title. */
									echo esc_html( sprintf( __( 'Play: %s', 'doruva-blocks' ), $doruva_blocks_title ) );
									?>
								</span>
							</button>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['duration'] ) ) : ?>
							<span class="doruva-blocks-reels__dur"><span class="doruva-blocks-sr"><?php esc_html_e( 'Length:', 'doruva-blocks' ); ?> </span><?php echo esc_html( $doruva_blocks_item['duration'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="doruva-blocks-reels__body">
						<?php if ( ! empty( $doruva_blocks_item['series'] ) ) : ?>
							<p class="doruva-blocks-reels__series"><?php echo esc_html( $doruva_blocks_item['series'] ); ?></p>
						<?php endif; ?>
						<<?php echo tag_escape( $doruva_blocks_htag ); ?> class="doruva-blocks-reels__title" id="<?php echo esc_attr( $doruva_blocks_hid ); ?>">
							<?php if ( ! empty( $doruva_blocks_item['url'] ) ) : ?>
								<a href="<?php echo esc_url( $doruva_blocks_item['url'] ); ?>"><?php echo esc_html( $doruva_blocks_title ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $doruva_blocks_title ); ?>
							<?php endif; ?>
						</<?php echo tag_escape( $doruva_blocks_htag ); ?>>
						<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
							<p class="doruva-blocks-reels__text"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['views'] ) ) : ?>
							<p class="doruva-blocks-reels__views"><?php echo doruva_blocks_icon( 'eye' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?> <?php echo esc_html( $doruva_blocks_item['views'] ); ?></p>
						<?php endif; ?>
					</div>
				</article>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
