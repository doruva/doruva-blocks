<?php
/**
 * Story grid: real posts laid out as a magazine front (lead + smaller stories),
 * a row of equal cards, a numbered list or a compact text index.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_layout = in_array( $attributes['layout'] ?? 'front', array( 'front', 'row', 'list', 'index' ), true ) ? $attributes['layout'] : 'front';
$doruva_blocks_count  = max( 1, min( 24, (int) ( $attributes['count'] ?? 5 ) ) );
$doruva_blocks_level  = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );

$doruva_blocks_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => $doruva_blocks_count,
	'offset'              => max( 0, (int) ( $attributes['offset'] ?? 0 ) ),
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( ! empty( $attributes['category'] ) ) {
	$doruva_blocks_args['category_name'] = sanitize_title( $attributes['category'] );
}
if ( ! empty( $attributes['tag'] ) ) {
	$doruva_blocks_args['tag'] = sanitize_title( $attributes['tag'] );
}
$doruva_blocks_slugs = array_filter( array_map( 'sanitize_title', explode( ',', (string) ( $attributes['posts'] ?? '' ) ) ) );
if ( $doruva_blocks_slugs ) {
	$doruva_blocks_args['post_name__in'] = array_values( $doruva_blocks_slugs );
	$doruva_blocks_args['orderby']       = 'post_name__in';
	$doruva_blocks_args['offset']        = 0;
}
if ( ! empty( $attributes['excludeCurrent'] ) && is_singular( 'post' ) ) {
	$doruva_blocks_args['post__not_in'] = array( get_queried_object_id() ); // phpcs:ignore WordPressVIPMinimum.Performance.WPQueryParams.PostNotIn_post__not_in -- Excludes the story being read.
}
$doruva_blocks_query = new WP_Query( $doruva_blocks_args );

if ( ! $doruva_blocks_query->have_posts() ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'No published stories match these settings yet.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-stories is-' . $doruva_blocks_layout ) );
$doruva_blocks_tag     = 'list' === $doruva_blocks_layout ? 'ol' : 'div';
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<<?php echo esc_html( $doruva_blocks_tag ); ?> class="doruva-blocks-stories__grid">
	<?php
	$doruva_blocks_i = 0;
	while ( $doruva_blocks_query->have_posts() ) :
		$doruva_blocks_query->the_post();
		$doruva_blocks_id      = get_the_ID();
		$doruva_blocks_lead    = 'front' === $doruva_blocks_layout && 0 === $doruva_blocks_i;
		$doruva_blocks_cat     = doruva_blocks_primary_category( $doruva_blocks_id );
		$doruva_blocks_minutes = doruva_blocks_reading_minutes( $doruva_blocks_id );
		$doruva_blocks_link    = get_permalink();
		$doruva_blocks_classes = array( 'doruva-blocks-story' );
		if ( $doruva_blocks_lead ) {
			$doruva_blocks_classes[] = 'is-lead';
		}
		if ( $doruva_blocks_cat ) {
			$doruva_blocks_classes[] = 'is-cat-' . sanitize_html_class( $doruva_blocks_cat->slug );
		}
		$doruva_blocks_img_attr = array(
			'class' => 'doruva-blocks-story__img',
			'sizes' => $doruva_blocks_lead ? '(min-width: 1000px) 60vw, 100vw' : '(min-width: 1000px) 30vw, 100vw',
			'alt'   => '',
		);
		if ( $doruva_blocks_lead && ! empty( $attributes['priority'] ) ) {
			$doruva_blocks_img_attr['loading']       = false;
			$doruva_blocks_img_attr['fetchpriority'] = 'high';
		}
		$doruva_blocks_thumb = 'index' === $doruva_blocks_layout ? 0 : (int) get_post_thumbnail_id();
		$doruva_blocks_item  = 'list' === $doruva_blocks_layout ? 'li' : 'article';
		?>
		<<?php echo esc_html( $doruva_blocks_item ); ?> class="<?php echo esc_attr( implode( ' ', $doruva_blocks_classes ) ); ?>">
			<?php if ( $doruva_blocks_thumb ) : ?>
				<a class="doruva-blocks-story__media" href="<?php echo esc_url( $doruva_blocks_link ); ?>" tabindex="-1" aria-hidden="true">
					<?php echo doruva_blocks_image( $doruva_blocks_thumb, $doruva_blocks_lead ? 'full' : 'large', $doruva_blocks_img_attr ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
				</a>
			<?php endif; ?>
			<div class="doruva-blocks-story__body">
				<?php if ( 'list' === $doruva_blocks_layout ) : ?>
					<span class="doruva-blocks-story__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<?php endif; ?>
				<?php if ( $doruva_blocks_cat ) : ?>
					<p class="doruva-blocks-story__kicker"><a href="<?php echo esc_url( get_category_link( $doruva_blocks_cat ) ); ?>"><?php echo esc_html( $doruva_blocks_cat->name ); ?></a></p>
				<?php endif; ?>
				<h<?php echo (int) ( $doruva_blocks_lead ? max( 2, $doruva_blocks_level - 1 ) : $doruva_blocks_level ); ?> class="doruva-blocks-story__title"><a href="<?php echo esc_url( $doruva_blocks_link ); ?>"><?php echo esc_html( get_the_title() ); ?></a></h<?php echo (int) ( $doruva_blocks_lead ? max( 2, $doruva_blocks_level - 1 ) : $doruva_blocks_level ); ?>>
				<?php if ( ! empty( $attributes['showExcerpt'] ) && 'index' !== $doruva_blocks_layout && has_excerpt() ) : ?>
					<p class="doruva-blocks-story__dek"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				<?php endif; ?>
				<p class="doruva-blocks-story__byline">
					<?php if ( ! empty( $attributes['showAuthor'] ) ) : ?>
						<?php echo get_avatar( get_the_author_meta( 'ID' ), 56, '', '', array( 'class' => 'doruva-blocks-story__avatar', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() escapes. ?>
						<span class="doruva-blocks-story__author"><?php echo esc_html( get_the_author() ); ?></span>
					<?php endif; ?>
					<span class="doruva-blocks-story__time"><?php echo esc_html( doruva_blocks_minutes_label( $doruva_blocks_minutes ) ); ?></span>
				</p>
			</div>
		</<?php echo esc_html( $doruva_blocks_item ); ?>>
		<?php
		++$doruva_blocks_i;
	endwhile;
	wp_reset_postdata();
	?>
	</<?php echo esc_html( $doruva_blocks_tag ); ?>>
</div>
