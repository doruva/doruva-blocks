<?php
/**
 * Team grid: portrait, name, role, short bio and an optional profile link.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_people = array_values(
	array_filter(
		(array) ( $attributes['people'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_people ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add people in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_cols    = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-team cols-' . $doruva_blocks_cols ) );
?>
<ul <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> role="list">
	<?php
	foreach ( $doruva_blocks_people as $doruva_blocks_person ) :
		$doruva_blocks_img = doruva_blocks_image(
			(int) ( $doruva_blocks_person['mediaId'] ?? 0 ),
			'medium_large',
			array(
				'class' => 'doruva-blocks-person__img',
				'sizes' => '(max-width: 782px) 50vw, ' . (int) floor( 100 / $doruva_blocks_cols ) . 'vw',
			)
		);
		?>
		<li class="doruva-blocks-person">
			<?php if ( $doruva_blocks_img ) : ?>
				<figure class="doruva-blocks-person__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></figure>
			<?php endif; ?>
			<h3 class="doruva-blocks-person__name"><?php echo esc_html( $doruva_blocks_person['name'] ); ?></h3>
			<?php if ( ! empty( $doruva_blocks_person['role'] ) ) : ?>
				<p class="doruva-blocks-person__role"><?php echo esc_html( $doruva_blocks_person['role'] ); ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $doruva_blocks_person['bio'] ) ) : ?>
				<p class="doruva-blocks-person__bio"><?php echo doruva_blocks_text( $doruva_blocks_person['bio'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $doruva_blocks_person['url'] ) ) : ?>
				<a class="doruva-blocks-more doruva-blocks-person__link" href="<?php echo esc_url( $doruva_blocks_person['url'] ); ?>"><?php echo esc_html( ! empty( $doruva_blocks_person['linkLabel'] ) ? $doruva_blocks_person['linkLabel'] : __( 'Profile', 'doruva-blocks' ) ); ?><span class="screen-reader-text"> – <?php echo esc_html( $doruva_blocks_person['name'] ); ?></span><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
			<?php endif; ?>
		</li>
	<?php endforeach; ?>
</ul>
