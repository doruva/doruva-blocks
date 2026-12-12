<?php
/**
 * Author cards: contributors read from the site's users (by login), with
 * photo, role, biography, article count and latest article.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_people = array();
foreach ( (array) ( $attributes['items'] ?? array() ) as $doruva_blocks_item ) {
	if ( ! is_array( $doruva_blocks_item ) ) {
		continue;
	}
	$doruva_blocks_user = ! empty( $doruva_blocks_item['login'] ) ? get_user_by( 'login', sanitize_user( (string) $doruva_blocks_item['login'], true ) ) : false;
	if ( ! $doruva_blocks_user && empty( $doruva_blocks_item['name'] ) ) {
		continue;
	}
	$doruva_blocks_people[] = array(
		'user' => $doruva_blocks_user,
		'item' => $doruva_blocks_item,
	);
}

if ( ! $doruva_blocks_people ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add authors by their username in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout  = 'list' === ( $attributes['layout'] ?? 'grid' ) ? 'list' : 'grid';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-authors is-' . $doruva_blocks_layout ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-authors__list">
		<?php
		foreach ( $doruva_blocks_people as $doruva_blocks_person ) :
			$doruva_blocks_user = $doruva_blocks_person['user'];
			$doruva_blocks_item = $doruva_blocks_person['item'];
			$doruva_blocks_name = $doruva_blocks_user ? $doruva_blocks_user->display_name : (string) $doruva_blocks_item['name'];
			$doruva_blocks_url  = $doruva_blocks_user ? get_author_posts_url( $doruva_blocks_user->ID ) : '';
			$doruva_blocks_bio  = ! empty( $doruva_blocks_item['note'] ) ? (string) $doruva_blocks_item['note'] : ( $doruva_blocks_user ? (string) $doruva_blocks_user->description : '' );
			$doruva_blocks_n    = $doruva_blocks_user ? (int) count_user_posts( $doruva_blocks_user->ID, 'post', true ) : 0;
			$doruva_blocks_last = array();
			if ( $doruva_blocks_user && ! empty( $attributes['showLatest'] ) && $doruva_blocks_n ) {
				$doruva_blocks_last = get_posts(
					array(
						'author'           => $doruva_blocks_user->ID,
						'posts_per_page'   => 1,
						'post_status'      => 'publish',
						'suppress_filters' => false,
					)
				);
			}
			?>
			<li class="doruva-blocks-author">
				<div class="doruva-blocks-author__photo">
					<?php
					if ( $doruva_blocks_user ) {
						echo get_avatar( $doruva_blocks_user->ID, 240, '', '', array( 'class' => 'doruva-blocks-author__img', 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- get_avatar() escapes.
					} elseif ( ! empty( $doruva_blocks_item['mediaId'] ) ) {
						echo doruva_blocks_image( (int) $doruva_blocks_item['mediaId'], 'medium', array( 'class' => 'doruva-blocks-author__img', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
					}
					?>
				</div>
				<div class="doruva-blocks-author__body">
					<?php if ( ! empty( $doruva_blocks_item['role'] ) ) : ?>
						<p class="doruva-blocks-author__role"><?php echo esc_html( $doruva_blocks_item['role'] ); ?></p>
					<?php endif; ?>
					<h3 class="doruva-blocks-author__name">
						<?php if ( $doruva_blocks_url && $doruva_blocks_n ) : ?>
							<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_name ); ?></a>
						<?php else : ?>
							<?php echo esc_html( $doruva_blocks_name ); ?>
						<?php endif; ?>
					</h3>
					<?php if ( $doruva_blocks_bio ) : ?>
						<p class="doruva-blocks-author__bio"><?php echo doruva_blocks_text( $doruva_blocks_bio ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( ! empty( $attributes['showCount'] ) && $doruva_blocks_n ) : ?>
						<p class="doruva-blocks-author__count">
							<?php
							/* translators: %d: number of articles. */
							echo esc_html( sprintf( _n( '%d article', '%d articles', $doruva_blocks_n, 'doruva-blocks' ), $doruva_blocks_n ) );
							?>
						</p>
					<?php endif; ?>
					<?php if ( $doruva_blocks_last ) : ?>
						<p class="doruva-blocks-author__latest"><span><?php esc_html_e( 'Latest', 'doruva-blocks' ); ?></span> <a href="<?php echo esc_url( get_permalink( $doruva_blocks_last[0] ) ); ?>"><?php echo esc_html( get_the_title( $doruva_blocks_last[0] ) ); ?></a></p>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
