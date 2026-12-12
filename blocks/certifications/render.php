<?php
/**
 * Certifications: each certificate as a drawn seal (standard family, number
 * and edition) with its title, scope, certificate number and validity. The
 * seal is decorative; every fact is also in the text.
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
			return is_array( $item ) && ( ! empty( $item['number'] ) || ! empty( $item['title'] ) );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add certificates in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

if ( ! function_exists( 'doruva_blocks_cert_seal' ) ) {
	/**
	 * A drawn seal: two rings, 72 ticks, family on top, number in the middle, edition below.
	 *
	 * @param string $family  E.g. ISO, EN.
	 * @param string $number  E.g. 9001.
	 * @param string $edition E.g. 2015.
	 * @return string SVG markup.
	 */
	function doruva_blocks_cert_seal( $family, $number, $edition ) {
		$ticks = '';
		for ( $i = 0; $i < 72; $i++ ) {
			$a      = deg2rad( $i * 5 );
			$r1     = 0 === $i % 6 ? 41.5 : 43;
			$ticks .= sprintf( 'M%.2f %.2fL%.2f %.2f', 50 + cos( $a ) * $r1, 50 + sin( $a ) * $r1, 50 + cos( $a ) * 46, 50 + sin( $a ) * 46 );
		}
		$size = strlen( $number ) > 6 ? 13 : ( strlen( $number ) > 4 ? 16 : 21 );
		return '<svg class="doruva-blocks-cert__seal" viewBox="0 0 100 100" aria-hidden="true" focusable="false">' .
			'<circle class="ring" cx="50" cy="50" r="47.5"/><circle class="ring is-inner" cx="50" cy="50" r="38"/>' .
			'<path class="ticks" d="' . esc_attr( $ticks ) . '"/>' .
			'<path class="cross" d="M50 6V12M50 88V94M6 50H12M88 50H94"/>' .
			'<text class="family" x="50" y="35" text-anchor="middle">' . esc_html( $family ) . '</text>' .
			'<text class="number" x="50" y="' . ( 50 + $size * .36 ) . '" text-anchor="middle" style="font-size:' . (int) $size . 'px">' . esc_html( $number ) . '</text>' .
			'<path class="rule" d="M34 62H66"/>' .
			'<text class="edition" x="50" y="72" text-anchor="middle">' . esc_html( $edition ) . '</text>' .
			'</svg>';
	}
}

$doruva_blocks_layout  = 'grid' === ( $attributes['layout'] ?? 'row' ) ? 'grid' : 'row';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-certs is-' . $doruva_blocks_layout ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-certs__list">
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_item ) : ?>
			<li class="doruva-blocks-cert">
				<?php echo doruva_blocks_cert_seal( (string) ( $doruva_blocks_item['family'] ?? '' ), (string) ( $doruva_blocks_item['number'] ?? '' ), (string) ( $doruva_blocks_item['edition'] ?? '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_html()/esc_attr() values. ?>
				<div class="doruva-blocks-cert__body">
					<p class="doruva-blocks-cert__code"><?php echo esc_html( trim( ( $doruva_blocks_item['family'] ?? '' ) . ' ' . ( $doruva_blocks_item['number'] ?? '' ) . ( ! empty( $doruva_blocks_item['edition'] ) ? ':' . $doruva_blocks_item['edition'] : '' ) ) ); ?></p>
					<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
						<h3 class="doruva-blocks-cert__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['scope'] ) ) : ?>
						<p class="doruva-blocks-cert__scope"><?php echo doruva_blocks_text( $doruva_blocks_item['scope'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<dl class="doruva-blocks-cert__meta">
						<?php if ( ! empty( $doruva_blocks_item['certNo'] ) ) : ?>
							<div><dt><?php esc_html_e( 'Certificate', 'doruva-blocks' ); ?></dt><dd><?php echo esc_html( $doruva_blocks_item['certNo'] ); ?></dd></div>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['validUntil'] ) ) : ?>
							<div><dt><?php esc_html_e( 'Valid until', 'doruva-blocks' ); ?></dt><dd><?php echo esc_html( $doruva_blocks_item['validUntil'] ); ?></dd></div>
						<?php endif; ?>
					</dl>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-certs__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
