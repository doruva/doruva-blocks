<?php
/**
 * Issue contents ("in this issue"): issue number, theme and date, then the
 * stories, numbered. Stories come from a tag (oldest first, as in a printed
 * issue) or from the items added by hand.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_rows = array();
if ( ! empty( $attributes['tag'] ) ) {
	$doruva_blocks_posts = get_posts(
		array(
			'post_type'        => 'post',
			'post_status'      => 'publish',
			'tag'              => sanitize_title( $attributes['tag'] ),
			'posts_per_page'   => 30,
			'orderby'          => 'date',
			'order'            => 'ASC',
			'suppress_filters' => false,
		)
	);
	foreach ( $doruva_blocks_posts as $doruva_blocks_post ) {
		$doruva_blocks_cat    = doruva_blocks_primary_category( $doruva_blocks_post->ID );
		$doruva_blocks_rows[] = array(
			'section' => $doruva_blocks_cat ? $doruva_blocks_cat->name : '',
			'slug'    => $doruva_blocks_cat ? $doruva_blocks_cat->slug : '',
			'title'   => get_the_title( $doruva_blocks_post ),
			'author'  => get_the_author_meta( 'display_name', (int) $doruva_blocks_post->post_author ),
			'minutes' => doruva_blocks_reading_minutes( $doruva_blocks_post ),
			'url'     => get_permalink( $doruva_blocks_post ),
		);
	}
}
foreach ( (array) ( $attributes['items'] ?? array() ) as $doruva_blocks_item ) {
	if ( is_array( $doruva_blocks_item ) && ! empty( $doruva_blocks_item['title'] ) ) {
		$doruva_blocks_rows[] = array(
			'section' => (string) ( $doruva_blocks_item['section'] ?? '' ),
			'slug'    => sanitize_title( (string) ( $doruva_blocks_item['section'] ?? '' ) ),
			'title'   => (string) $doruva_blocks_item['title'],
			'author'  => (string) ( $doruva_blocks_item['author'] ?? '' ),
			'minutes' => (int) ( $doruva_blocks_item['minutes'] ?? 0 ),
			'url'     => (string) ( $doruva_blocks_item['url'] ?? '' ),
		);
	}
}

if ( ! $doruva_blocks_rows ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Choose a tag or add stories in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_label   = trim( __( 'In this issue', 'doruva-blocks' ) . ' ' . (string) ( $attributes['number'] ?? '' ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'      => 'doruva-blocks-toc',
		'aria-label' => $doruva_blocks_label,
	)
);
?>
<nav <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['number'] ) || ! empty( $attributes['theme'] ) ) : ?>
		<div class="doruva-blocks-toc__head">
			<p class="doruva-blocks-toc__label"><?php esc_html_e( 'In this issue', 'doruva-blocks' ); ?></p>
			<?php if ( ! empty( $attributes['number'] ) ) : ?>
				<p class="doruva-blocks-toc__number"><?php echo esc_html( $attributes['number'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['theme'] ) ) : ?>
				<p class="doruva-blocks-toc__theme"><?php echo doruva_blocks_text( $attributes['theme'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['date'] ) ) : ?>
				<p class="doruva-blocks-toc__date"><?php echo esc_html( $attributes['date'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['intro'] ) ) : ?>
				<p class="doruva-blocks-toc__intro"><?php echo doruva_blocks_text( $attributes['intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['linkText'] ) && ! empty( $attributes['linkUrl'] ) ) : ?>
				<p class="doruva-blocks-toc__more"><a href="<?php echo esc_url( $attributes['linkUrl'] ); ?>"><?php echo esc_html( $attributes['linkText'] ); ?></a></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<ol class="doruva-blocks-toc__list">
		<?php foreach ( $doruva_blocks_rows as $doruva_blocks_i => $doruva_blocks_row ) : ?>
			<li class="doruva-blocks-toc__item<?php echo $doruva_blocks_row['slug'] ? ' is-cat-' . esc_attr( sanitize_html_class( $doruva_blocks_row['slug'] ) ) : ''; ?>">
				<span class="doruva-blocks-toc__n" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="doruva-blocks-toc__main">
					<?php if ( $doruva_blocks_row['section'] ) : ?>
						<span class="doruva-blocks-toc__section"><?php echo esc_html( $doruva_blocks_row['section'] ); ?></span>
					<?php endif; ?>
					<?php if ( $doruva_blocks_row['url'] ) : ?>
						<a class="doruva-blocks-toc__title" href="<?php echo esc_url( $doruva_blocks_row['url'] ); ?>"><?php echo doruva_blocks_text( $doruva_blocks_row['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></a>
					<?php else : ?>
						<span class="doruva-blocks-toc__title"><?php echo doruva_blocks_text( $doruva_blocks_row['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
					<?php endif; ?>
					<span class="doruva-blocks-toc__meta"><?php echo esc_html( implode( ' · ', array_filter( array( $doruva_blocks_row['author'], $doruva_blocks_row['minutes'] ? doruva_blocks_minutes_label( $doruva_blocks_row['minutes'] ) : '' ) ) ) ); ?></span>
				</span>
			</li>
		<?php endforeach; ?>
	</ol>
</nav>
