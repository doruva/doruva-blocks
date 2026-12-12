<?php
/**
 * Media kit figures: platform cards (generic icon, audience size, label and a
 * line such as the engagement rate) and audience breakdowns as labelled bars.
 * Every number is written out as text; the bars only illustrate it.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_platforms = array_values(
	array_filter(
		(array) ( $attributes['platforms'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);
$doruva_blocks_charts    = array_values(
	array_filter(
		(array) ( $attributes['charts'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['rows'] );
		}
	)
);

if ( ! $doruva_blocks_platforms && ! $doruva_blocks_charts ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add platforms and audience figures in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_tone  = 'dark' === ( $attributes['tone'] ?? 'light' ) ? 'dark' : 'light';
$doruva_blocks_level = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_htag  = 'h' . $doruva_blocks_level;

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                  => 'doruva-blocks-kit is-' . $doruva_blocks_tone,
		'data-doruva-blocks-kit' => '1',
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_platforms ) : ?>
		<ul class="doruva-blocks-kit__platforms" role="list">
			<?php
			foreach ( $doruva_blocks_platforms as $doruva_blocks_i => $doruva_blocks_p ) :
				$doruva_blocks_color = sanitize_key( (string) ( $doruva_blocks_p['color'] ?? '' ) );
				$doruva_blocks_style = '--dbk-i:' . $doruva_blocks_i . ';' . ( $doruva_blocks_color ? '--dbk-kit-c:' . doruva_blocks_color( $doruva_blocks_color, '#fff' ) . ';' : '' );
				?>
				<li class="doruva-blocks-kit__platform" style="<?php echo esc_attr( $doruva_blocks_style ); ?>">
					<span class="doruva-blocks-kit__icon"><?php echo doruva_blocks_icon( $doruva_blocks_p['icon'] ?? 'photo' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
					<p class="doruva-blocks-kit__name"><?php echo esc_html( $doruva_blocks_p['name'] ); ?></p>
					<?php if ( ! empty( $doruva_blocks_p['value'] ) ) : ?>
						<p class="doruva-blocks-kit__value"><?php echo esc_html( $doruva_blocks_p['value'] ); ?> <span><?php echo esc_html( $doruva_blocks_p['label'] ?? '' ); ?></span></p>
					<?php endif; ?>
					<?php foreach ( doruva_blocks_lines( $doruva_blocks_p['meta'] ?? '' ) as $doruva_blocks_line ) : ?>
						<p class="doruva-blocks-kit__meta"><?php echo doruva_blocks_text( $doruva_blocks_line ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endforeach; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php if ( $doruva_blocks_charts ) : ?>
		<div class="doruva-blocks-kit__charts">
			<?php
			foreach ( $doruva_blocks_charts as $doruva_blocks_chart ) :
				$doruva_blocks_hid   = wp_unique_id( 'doruva-blocks-kit-' );
				$doruva_blocks_color = sanitize_key( (string) ( $doruva_blocks_chart['color'] ?? '' ) );
				?>
				<section class="doruva-blocks-kit__chart" aria-labelledby="<?php echo esc_attr( $doruva_blocks_hid ); ?>"<?php echo $doruva_blocks_color ? ' style="' . esc_attr( '--dbk-kit-c:' . doruva_blocks_color( $doruva_blocks_color, '#fff' ) ) . '"' : ''; ?>>
					<<?php echo tag_escape( $doruva_blocks_htag ); ?> class="doruva-blocks-kit__title" id="<?php echo esc_attr( $doruva_blocks_hid ); ?>"><?php echo esc_html( $doruva_blocks_chart['title'] ?? '' ); ?></<?php echo tag_escape( $doruva_blocks_htag ); ?>>
					<ul class="doruva-blocks-kit__bars" role="list">
						<?php
						foreach ( doruva_blocks_lines( $doruva_blocks_chart['rows'] ) as $doruva_blocks_j => $doruva_blocks_line ) :
							$doruva_blocks_bits = array_map( 'trim', explode( '|', $doruva_blocks_line, 2 ) );
							$doruva_blocks_num  = (float) str_replace( ',', '.', preg_replace( '/[^0-9.,]/', '', $doruva_blocks_bits[1] ?? '0' ) );
							$doruva_blocks_pct  = max( 0, min( 100, $doruva_blocks_num ) );
							?>
							<li class="doruva-blocks-kit__bar" style="<?php echo esc_attr( '--dbk-v:' . $doruva_blocks_pct . '%;--dbk-j:' . $doruva_blocks_j ); ?>">
								<span class="doruva-blocks-kit__label"><?php echo esc_html( $doruva_blocks_bits[0] ); ?></span>
								<span class="doruva-blocks-kit__track" aria-hidden="true"><span class="doruva-blocks-kit__fill"></span></span>
								<span class="doruva-blocks-kit__pct"><?php echo esc_html( $doruva_blocks_bits[1] ?? '' ); ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
					<?php if ( ! empty( $doruva_blocks_chart['note'] ) ) : ?>
						<p class="doruva-blocks-kit__cnote"><?php echo doruva_blocks_text( $doruva_blocks_chart['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-kit__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
