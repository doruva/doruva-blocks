<?php
/**
 * Link in bio: a creator's profile card (round photo, name, handle, bio, a few
 * figures, social links drawn as generic icons) and big link buttons, each in a
 * palette colour. Plain links; nothing is tracked or fetched.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_links = array_values(
	array_filter(
		(array) ( $attributes['links'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] );
		}
	)
);
$doruva_blocks_name = trim( wp_strip_all_tags( (string) ( $attributes['name'] ?? '' ) ) );

if ( ! $doruva_blocks_links && '' === $doruva_blocks_name ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add a name and links in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_level = max( 1, min( 3, (int) ( $attributes['headingLevel'] ?? 1 ) ) );
$doruva_blocks_htag  = 'h' . $doruva_blocks_level;
$doruva_blocks_attr  = array(
	'class' => 'doruva-blocks-bio__photo',
	'sizes' => '(max-width: 782px) 40vw, 220px',
	'alt'   => $doruva_blocks_name,
);
if ( ! empty( $attributes['priority'] ) ) {
	$doruva_blocks_attr['loading']       = false;
	$doruva_blocks_attr['fetchpriority'] = 'high';
}
$doruva_blocks_photo = doruva_blocks_image( (int) ( $attributes['mediaId'] ?? 0 ), 'medium_large', $doruva_blocks_attr );

$doruva_blocks_stats = array();
foreach ( doruva_blocks_lines( $attributes['stats'] ?? '' ) as $doruva_blocks_line ) {
	$doruva_blocks_bits    = array_map( 'trim', explode( '|', $doruva_blocks_line, 2 ) );
	$doruva_blocks_stats[] = array( $doruva_blocks_bits[0], $doruva_blocks_bits[1] ?? '' );
}

$doruva_blocks_socials = array_values(
	array_filter(
		(array) ( $attributes['socials'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] ) && ! empty( $item['url'] );
		}
	)
);

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-bio' ) );
?>
<section <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-bio__card">
		<?php if ( $doruva_blocks_photo ) : ?>
			<div class="doruva-blocks-bio__avatar">
				<?php echo $doruva_blocks_photo; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
			</div>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['sticker'] ) ) : ?>
			<p class="doruva-blocks-bio__sticker"><?php echo doruva_blocks_text( $attributes['sticker'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
		<?php if ( '' !== $doruva_blocks_name ) : ?>
			<<?php echo tag_escape( $doruva_blocks_htag ); ?> class="doruva-blocks-bio__name"><?php echo doruva_blocks_text( $attributes['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></<?php echo tag_escape( $doruva_blocks_htag ); ?>>
		<?php endif; ?>
		<?php
		$doruva_blocks_meta = array_filter( array( trim( (string) ( $attributes['handle'] ?? '' ) ), trim( (string) ( $attributes['location'] ?? '' ) ) ), 'strlen' );
		if ( $doruva_blocks_meta ) :
			?>
			<p class="doruva-blocks-bio__handle"><?php echo esc_html( implode( ' · ', $doruva_blocks_meta ) ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['bio'] ) ) : ?>
			<p class="doruva-blocks-bio__text"><?php echo doruva_blocks_text( $attributes['bio'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
		<?php if ( $doruva_blocks_stats ) : ?>
			<dl class="doruva-blocks-bio__stats">
				<?php foreach ( $doruva_blocks_stats as $doruva_blocks_stat ) : ?>
					<div class="doruva-blocks-bio__stat">
						<dt><?php echo esc_html( $doruva_blocks_stat[1] ); ?></dt>
						<dd><?php echo esc_html( $doruva_blocks_stat[0] ); ?></dd>
					</div>
				<?php endforeach; ?>
			</dl>
		<?php endif; ?>
		<?php if ( $doruva_blocks_socials ) : ?>
			<ul class="doruva-blocks-bio__socials" role="list">
				<?php foreach ( $doruva_blocks_socials as $doruva_blocks_social ) : ?>
					<li>
						<a class="doruva-blocks-bio__social" href="<?php echo esc_url( $doruva_blocks_social['url'] ); ?>" rel="me noopener">
							<?php echo doruva_blocks_icon( $doruva_blocks_social['icon'] ?? 'link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() in doruva_blocks_icon(). ?>
							<span class="doruva-blocks-sr"><?php echo esc_html( $doruva_blocks_social['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<?php if ( $doruva_blocks_links ) : ?>
		<ul class="doruva-blocks-bio__links" role="list">
			<?php
			foreach ( $doruva_blocks_links as $doruva_blocks_i => $doruva_blocks_link ) :
				$doruva_blocks_color = sanitize_key( (string) ( $doruva_blocks_link['color'] ?? '' ) );
				$doruva_blocks_style = $doruva_blocks_color ? '--dbk-bio-c:' . doruva_blocks_color( $doruva_blocks_color, '#fff' ) . ';' : '';
				$doruva_blocks_cls   = 'doruva-blocks-bio__link' . ( ! empty( $doruva_blocks_link['featured'] ) ? ' is-featured' : '' );
				$doruva_blocks_url   = (string) ( $doruva_blocks_link['url'] ?? '' );
				?>
				<li style="<?php echo esc_attr( $doruva_blocks_style . '--dbk-i:' . $doruva_blocks_i ); ?>">
					<a class="<?php echo esc_attr( $doruva_blocks_cls ); ?>" href="<?php echo esc_url( '' !== $doruva_blocks_url ? $doruva_blocks_url : '#' ); ?>">
						<?php if ( ! empty( $doruva_blocks_link['icon'] ) ) : ?>
							<span class="doruva-blocks-bio__icon"><?php echo doruva_blocks_icon( $doruva_blocks_link['icon'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses() in doruva_blocks_icon(). ?></span>
						<?php endif; ?>
						<span class="doruva-blocks-bio__label">
							<strong><?php echo esc_html( $doruva_blocks_link['label'] ); ?></strong>
							<?php if ( ! empty( $doruva_blocks_link['sub'] ) ) : ?>
								<small><?php echo esc_html( $doruva_blocks_link['sub'] ); ?></small>
							<?php endif; ?>
						</span>
						<?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
