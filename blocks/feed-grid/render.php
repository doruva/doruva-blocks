<?php
/**
 * Feed grid: the site's own photos as a square grid like a social profile, with
 * a hover / focus overlay (likes, comments, post type). Each tile links to the
 * full image; with JavaScript the link opens a lightbox (native dialog) with the
 * caption, previous / next, arrow keys and Esc. Nothing is fetched from any
 * platform.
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add photos in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols   = max( 2, min( 5, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_label  = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_label  = '' !== $doruva_blocks_label ? $doruva_blocks_label : __( 'Photo feed', 'doruva-blocks' );
$doruva_blocks_types  = array(
	'reel'     => array( 'short', __( 'Video', 'doruva-blocks' ) ),
	'carousel' => array( 'stack', __( 'Several photos', 'doruva-blocks' ) ),
);
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                   => 'doruva-blocks-feed',
		'style'                   => '--dbk-feed-cols:' . $doruva_blocks_cols . ';',
		'data-doruva-blocks-feed' => '1',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['handle'] ) || ! empty( $attributes['buttonText'] ) ) : ?>
		<div class="doruva-blocks-feed__head">
			<?php if ( ! empty( $attributes['handle'] ) ) : ?>
				<p class="doruva-blocks-feed__handle"><?php echo doruva_blocks_icon( 'photo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?> <?php echo esc_html( $attributes['handle'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['buttonText'] ) && ! empty( $attributes['buttonUrl'] ) ) : ?>
				<a class="doruva-blocks-feed__follow" href="<?php echo esc_url( $attributes['buttonUrl'] ); ?>" rel="me noopener"><?php echo esc_html( $attributes['buttonText'] ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<ul class="doruva-blocks-feed__grid" role="list" aria-label="<?php echo esc_attr( $doruva_blocks_label ); ?>">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_id   = (int) $doruva_blocks_item['mediaId'];
			$doruva_blocks_full = (string) wp_get_attachment_image_url( $doruva_blocks_id, 'large' );
			$doruva_blocks_cap  = trim( wp_strip_all_tags( (string) ( $doruva_blocks_item['caption'] ?? '' ) ) );
			$doruva_blocks_type = $doruva_blocks_types[ $doruva_blocks_item['type'] ?? '' ] ?? null;
			$doruva_blocks_img  = doruva_blocks_image(
				$doruva_blocks_id,
				'medium_large',
				array(
					'class' => 'doruva-blocks-feed__img',
					'sizes' => '(max-width: 782px) 33vw, ' . round( 100 / $doruva_blocks_cols ) . 'vw',
				)
			);
			$doruva_blocks_href = ! empty( $doruva_blocks_item['url'] ) ? (string) $doruva_blocks_item['url'] : $doruva_blocks_full;
			?>
			<li class="doruva-blocks-feed__item">
				<a class="doruva-blocks-feed__tile" href="<?php echo esc_url( $doruva_blocks_href ); ?>" data-full="<?php echo esc_url( $doruva_blocks_full ); ?>" data-caption="<?php echo esc_attr( $doruva_blocks_cap ); ?>" data-index="<?php echo esc_attr( (string) $doruva_blocks_i ); ?>">
					<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
					<?php if ( $doruva_blocks_type ) : ?>
						<span class="doruva-blocks-feed__type" title="<?php echo esc_attr( $doruva_blocks_type[1] ); ?>"><?php echo doruva_blocks_icon( $doruva_blocks_type[0] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?><span class="doruva-blocks-sr"><?php echo esc_html( $doruva_blocks_type[1] ); ?></span></span>
					<?php endif; ?>
					<span class="doruva-blocks-feed__over">
						<?php if ( ! empty( $doruva_blocks_item['likes'] ) ) : ?>
							<span class="doruva-blocks-feed__n"><?php echo doruva_blocks_icon( 'like' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?> <span class="doruva-blocks-sr"><?php esc_html_e( 'Likes:', 'doruva-blocks' ); ?> </span><?php echo esc_html( $doruva_blocks_item['likes'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['comments'] ) ) : ?>
							<span class="doruva-blocks-feed__n"><?php echo doruva_blocks_icon( 'comment' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?> <span class="doruva-blocks-sr"><?php esc_html_e( 'Comments:', 'doruva-blocks' ); ?> </span><?php echo esc_html( $doruva_blocks_item['comments'] ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $doruva_blocks_cap ) : ?>
							<span class="doruva-blocks-feed__cap"><?php echo esc_html( $doruva_blocks_cap ); ?></span>
						<?php endif; ?>
					</span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
