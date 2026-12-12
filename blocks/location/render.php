<?php
/**
 * Location card with a drawn map artwork (not a real map, no third-party
 * embed, no cookies) and a link that opens the address in a map app.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_address = doruva_blocks_lines( $attributes['address'] ?? '' );
$doruva_blocks_hours   = doruva_blocks_lines( $attributes['hours'] ?? '' );

if ( ! $doruva_blocks_address && empty( $attributes['title'] ) ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add the address in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-location' ) );
$doruva_blocks_phone   = (string) ( $attributes['phone'] ?? '' );
$doruva_blocks_email   = (string) ( $attributes['email'] ?? '' );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-location__map" aria-hidden="true">
		<svg viewBox="0 0 640 480" preserveAspectRatio="xMidYMid slice" focusable="false">
			<rect width="640" height="480" class="doruva-blocks-map__land"/>
			<g class="doruva-blocks-map__contours" fill="none">
				<path d="M60 60c60-30 150-20 190 20s10 90-60 100-170-10-170-60 0-40 40-60z"/>
				<path d="M95 78c45-20 110-12 135 15s5 60-45 66-120-8-118-42c1-18 8-28 28-39z"/>
				<path d="M128 96c28-11 66-6 80 9s2 33-27 36-68-5-67-23c1-10 4-15 14-22z"/>
				<path d="M40 400c50-40 140-50 200-30s70 70 0 90-180 10-210-20c-10-15-5-28 10-40z"/>
				<path d="M80 410c35-25 100-30 140-16s45 46-5 58-125 6-142-14c-6-10-4-19 7-28z"/>
				<path d="M250 40c40-12 100-8 120 18s-10 55-60 58-90-14-90-40c0-16 12-29 30-36z"/>
			</g>
			<path class="doruva-blocks-map__water" d="M640 0H470c-30 80-40 150-70 190-40 40-160 35-280 60-60 12-100 30-120 50v45c60-27 160-45 260-53 80-6 120 8 140 38 30 50 40 100 50 150h190z"/>
			<g class="doruva-blocks-map__routes" fill="none">
				<path d="M520 40c-40 90-30 200 10 300s40 120 60 140"/>
				<path d="M600 110c-80 30-140 90-170 150"/>
			</g>
			<g class="doruva-blocks-map__streets" fill="none">
				<path d="M180 214l200-24M210 150l30 70M270 120l40 92M330 110l25 95M150 180l250-30M120 236l140-12"/>
				<path d="M120 330l230-22M150 380l200-30M200 300l20 140M280 300l30 130"/>
			</g>
			<path class="doruva-blocks-map__bridge" d="M300 222l6 76"/>
			<g class="doruva-blocks-map__pin">
				<circle class="doruva-blocks-map__pulse" cx="352" cy="196" r="22"/>
				<circle cx="352" cy="196" r="9"/>
				<circle class="doruva-blocks-map__dot" cx="352" cy="196" r="3.5"/>
			</g>
			<?php if ( ! empty( $attributes['pinLabel'] ) ) : ?>
				<g class="doruva-blocks-map__label">
					<rect x="372" y="160" width="<?php echo esc_attr( 24 + 7.4 * mb_strlen( $attributes['pinLabel'] ) ); ?>" height="28" rx="14"/>
					<text x="384" y="179"><?php echo esc_html( $attributes['pinLabel'] ); ?></text>
				</g>
			<?php endif; ?>
		</svg>
	</div>
	<div class="doruva-blocks-location__info">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h3 class="doruva-blocks-location__title"><?php echo esc_html( $attributes['title'] ); ?></h3>
		<?php endif; ?>
		<?php if ( $doruva_blocks_address ) : ?>
			<address class="doruva-blocks-location__address">
				<?php echo implode( '<br>', array_map( 'esc_html', $doruva_blocks_address ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each line escaped. ?>
			</address>
		<?php endif; ?>
		<dl class="doruva-blocks-location__list">
			<?php if ( $doruva_blocks_hours ) : ?>
				<div><dt><?php esc_html_e( 'Hours', 'doruva-blocks' ); ?></dt><dd><?php echo implode( '<br>', array_map( 'esc_html', $doruva_blocks_hours ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each line escaped. ?></dd></div>
			<?php endif; ?>
			<?php if ( $doruva_blocks_phone ) : ?>
				<div><dt><?php esc_html_e( 'Phone', 'doruva-blocks' ); ?></dt><dd><a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $doruva_blocks_phone ) ); ?>"><?php echo esc_html( $doruva_blocks_phone ); ?></a></dd></div>
			<?php endif; ?>
			<?php if ( $doruva_blocks_email && is_email( $doruva_blocks_email ) ) : ?>
				<div><dt><?php esc_html_e( 'Email', 'doruva-blocks' ); ?></dt><dd><a href="<?php echo esc_url( 'mailto:' . antispambot( $doruva_blocks_email ) ); ?>"><?php echo esc_html( antispambot( $doruva_blocks_email ) ); ?></a></dd></div>
			<?php endif; ?>
		</dl>
		<?php if ( ! empty( $attributes['mapUrl'] ) ) : ?>
			<a class="doruva-blocks-more doruva-blocks-location__link" href="<?php echo esc_url( $attributes['mapUrl'] ); ?>" rel="noopener" target="_blank"><?php echo esc_html( ! empty( $attributes['mapLabel'] ) ? $attributes['mapLabel'] : __( 'Open in maps', 'doruva-blocks' ) ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-blocks' ); ?></span><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['note'] ) ) : ?>
			<p class="doruva-blocks-location__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
	</div>
</div>
