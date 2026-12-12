<?php
/**
 * Logo wall: inline SVG logos in one tone, as a grid or a marquee.
 * Without JavaScript (or with reduced motion) the marquee is a static row.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_logos = array();
foreach ( (array) ( $attributes['logos'] ?? array() ) as $doruva_blocks_logo ) {
	if ( ! is_array( $doruva_blocks_logo ) ) {
		continue;
	}
	$doruva_blocks_svg = doruva_blocks_svg( $doruva_blocks_logo['svg'] ?? '' );
	$doruva_blocks_nm  = trim( (string) ( $doruva_blocks_logo['name'] ?? '' ) );
	if ( '' === $doruva_blocks_svg && '' === $doruva_blocks_nm ) {
		continue;
	}
	$doruva_blocks_logos[] = array(
		'svg'  => $doruva_blocks_svg,
		'name' => $doruva_blocks_nm,
		'url'  => (string) ( $doruva_blocks_logo['url'] ?? '' ),
	);
}

if ( ! $doruva_blocks_logos ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add logos in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout = 'grid' === ( $attributes['layout'] ?? 'marquee' ) ? 'grid' : 'marquee';
$doruva_blocks_tone   = 'contrast' === ( $attributes['tone'] ?? 'muted' ) ? 'contrast' : 'muted';
$doruva_blocks_speed  = max( 10, min( 120, (int) ( $attributes['speed'] ?? 40 ) ) );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class' => 'doruva-blocks-logos is-' . $doruva_blocks_layout . ' tone-' . $doruva_blocks_tone,
		'style' => '--doruva-blocks-logos-speed:' . $doruva_blocks_speed . 's;',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['label'] ) ) : ?>
		<p class="doruva-blocks-logos__label"><?php echo esc_html( $attributes['label'] ); ?></p>
	<?php endif; ?>
	<div class="doruva-blocks-logos__viewport">
		<ul class="doruva-blocks-logos__track" role="list">
			<?php foreach ( $doruva_blocks_logos as $doruva_blocks_logo ) : ?>
				<li class="doruva-blocks-logos__item">
					<?php
					$doruva_blocks_inner = $doruva_blocks_logo['svg'] ? $doruva_blocks_logo['svg'] : '<span class="doruva-blocks-logos__name">' . esc_html( $doruva_blocks_logo['name'] ) . '</span>';
					if ( $doruva_blocks_logo['url'] ) {
						printf(
							'<a href="%1$s" aria-label="%2$s">%3$s</a>',
							esc_url( $doruva_blocks_logo['url'] ),
							esc_attr( $doruva_blocks_logo['name'] ),
							$doruva_blocks_inner // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by doruva_blocks_svg() / esc_html().
						);
					} else {
						printf(
							'<span class="doruva-blocks-logos__logo" role="img" aria-label="%1$s">%2$s</span>',
							esc_attr( $doruva_blocks_logo['name'] ),
							$doruva_blocks_inner // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized by doruva_blocks_svg() / esc_html().
						);
					}
					?>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
