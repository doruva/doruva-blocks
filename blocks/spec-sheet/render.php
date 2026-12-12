<?php
/**
 * Dimension sheet: a measured shop drawing (front view plus side view, or a
 * plan view for round tops) drawn to scale from the entered dimensions, and a
 * specification table. The drawing is an image with a full text alternative;
 * every number is also in the table.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_shapes = array( 'table', 'table-round', 'coffee-table', 'chair', 'sofa', 'bed', 'lounger', 'cabinet' );
$doruva_blocks_shape  = in_array( $attributes['shape'] ?? 'table', $doruva_blocks_shapes, true ) ? $attributes['shape'] : 'table';
$doruva_blocks_w      = max( 10, min( 600, (float) ( $attributes['width'] ?? 200 ) ) );
$doruva_blocks_d      = 'table-round' === $doruva_blocks_shape ? $doruva_blocks_w : max( 10, min( 600, (float) ( $attributes['depth'] ?? 90 ) ) );
$doruva_blocks_h      = max( 10, min( 300, (float) ( $attributes['height'] ?? 75 ) ) );
$doruva_blocks_seat   = max( 0, min( $doruva_blocks_h, (float) ( $attributes['seatHeight'] ?? 0 ) ) );
$doruva_blocks_unit   = sanitize_text_field( (string) ( $attributes['unit'] ?? 'cm' ) );
$doruva_blocks_rows   = array_values(
	array_filter(
		(array) ( $attributes['rows'] ?? array() ),
		static function ( $row ) {
			return is_array( $row ) && ! empty( $row['label'] );
		}
	)
);

if ( ! function_exists( 'doruva_blocks_spec_num' ) ) {
	/**
	 * A dimension with its unit, e.g. "120 cm".
	 *
	 * @param float  $v    Value.
	 * @param string $unit Unit.
	 * @return string
	 */
	function doruva_blocks_spec_num( $v, $unit ) {
		return trim( doruva_blocks_number( $v, floor( $v ) === $v ? 0 : 1 ) . ' ' . $unit );
	}

	/**
	 * A horizontal dimension line with end ticks and a centred label.
	 *
	 * @param float  $x1    Start.
	 * @param float  $x2    End.
	 * @param float  $y     Line height.
	 * @param string $label Label.
	 * @return string
	 */
	function doruva_blocks_spec_hdim( $x1, $x2, $y, $label ) {
		return sprintf(
			'<g class="dim"><path d="M%1$.1f %3$.1fH%2$.1fM%1$.1f %4$.1fV%5$.1fM%2$.1f %4$.1fV%5$.1f"/><text x="%6$.1f" y="%7$.1f" text-anchor="middle">%8$s</text></g>',
			$x1,
			$x2,
			$y,
			$y - 5,
			$y + 5,
			( $x1 + $x2 ) / 2,
			$y + 17,
			esc_html( $label )
		);
	}

	/**
	 * A vertical dimension line with end ticks and a rotated label.
	 *
	 * @param float  $x     Line position.
	 * @param float  $y1    Top.
	 * @param float  $y2    Bottom.
	 * @param string $label Label.
	 * @param string $class Extra class.
	 * @return string
	 */
	function doruva_blocks_spec_vdim( $x, $y1, $y2, $label, $class = '' ) {
		return sprintf(
			'<g class="dim %9$s"><path d="M%1$.1f %2$.1fV%3$.1fM%4$.1f %2$.1fH%5$.1fM%4$.1f %3$.1fH%5$.1f"/><text x="%6$.1f" y="%7$.1f" text-anchor="middle" transform="rotate(-90 %6$.1f %7$.1f)">%8$s</text></g>',
			$x,
			$y1,
			$y2,
			$x - 5,
			$x + 5,
			$x - 9,
			( $y1 + $y2 ) / 2,
			esc_html( $label ),
			esc_attr( $class )
		);
	}

	/**
	 * Outline paths for one view of a piece, drawn from the ground line up.
	 *
	 * @param string $shape Shape.
	 * @param string $view  front|side.
	 * @param float  $x     Left edge.
	 * @param float  $g     Ground line.
	 * @param float  $w     Drawn width.
	 * @param float  $h     Drawn height.
	 * @param float  $s     Scale (px per unit).
	 * @param float  $seat  Seat height in units.
	 * @return string Path data.
	 */
	function doruva_blocks_spec_shape( $shape, $view, $x, $g, $w, $h, $s, $seat ) {
		$t   = max( 2.5, 4 * $s );   // Top or seat thickness.
		$leg = max( 3, 5 * $s );     // Leg section.
		$top = $g - $h;
		$r   = $x + $w;
		$p   = array();
		switch ( $shape ) {
			case 'table':
			case 'table-round':
			case 'coffee-table':
				$in   = 'coffee-table' === $shape ? $w * .14 : $w * .08;
				$p[]  = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x, $top, $r, $top + $t, $x );
				$splay = 'table-round' === $shape ? $w * .05 : 0;
				$p[]  = sprintf( 'M%.1f %.1fL%.1f %.1fH%.1fL%.1f %.1f', $x + $in + $splay, $top + $t, $x + $in, $g, $x + $in + $leg, $x + $in + $leg + $splay, $top + $t );
				$p[]  = sprintf( 'M%.1f %.1fL%.1f %.1fH%.1fL%.1f %.1f', $r - $in - $splay, $top + $t, $r - $in, $g, $r - $in - $leg, $r - $in - $leg - $splay, $top + $t );
				if ( 'table' === $shape ) {
					$p[] = sprintf( 'M%.1f %.1fH%.1f', $x + $in + $leg, $top + $t + 7 * $s, $r - $in - $leg );
				}
				break;
			case 'cabinet':
				$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x, $top, $r, $g - 12 * $s, $x );
				$p[] = sprintf( 'M%.1f %.1fV%.1fM%.1f %.1fV%.1f', $x + $w * .06, $g - 12 * $s, $g, $r - $w * .06, $g - 12 * $s, $g );
				if ( 'front' === $view ) {
					$p[] = sprintf( 'M%.1f %.1fV%.1fM%.1f %.1fV%.1f', $x + $w / 3, $top, $g - 12 * $s, $x + 2 * $w / 3, $top, $g - 12 * $s );
				}
				break;
			case 'chair':
				$sy = $g - $seat * $s;
				if ( 'front' === $view ) {
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x, $sy - $t, $r, $sy, $x );
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1fM%.1f %.1fV%.1fH%.1fV%.1f', $x + 2, $sy, $g, $x + 2 + $leg, $sy, $r - 2, $sy, $g, $r - 2 - $leg, $sy );
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $x + 2, $sy - $t, $top, $r - 2, $sy - $t );
					$p[] = sprintf( 'M%.1f %.1fH%.1f', $x + 2, $top + 9 * $s, $r - 2 );
				} else {
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x + $w * .04, $sy - $t, $r, $sy, $x + $w * .04 );
					$p[] = sprintf( 'M%.1f %.1fL%.1f %.1fL%.1f %.1f', $x, $g, $x + $w * .1, $sy - $t, $x + $w * .02, $top );
					$p[] = sprintf( 'M%.1f %.1fV%.1f', $r - $leg, $sy, $g );
				}
				break;
			case 'sofa':
				$sy = $g - ( $seat ? $seat : 44 ) * $s;
				$lg = $g - 12 * $s;
				if ( 'front' === $view ) {
					$arm = min( $w * .14, 16 * $s );
					$ay  = $g - ( ( $seat ? $seat : 44 ) + 20 ) * $s;
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $x, $lg, $ay, $x + $arm, $lg );
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $r, $lg, $ay, $r - $arm, $lg );
					$p[] = sprintf( 'M%.1f %.1fH%.1f', $x, $lg, $r );
					$p[] = sprintf( 'M%.1f %.1fH%.1fM%.1f %.1fV%.1f', $x + $arm, $sy, $r - $arm, $x + $w / 2, $sy, $lg );
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $x + $arm, $ay, $top, $r - $arm, $ay );
					$p[] = sprintf( 'M%.1f %.1fV%.1fM%.1f %.1fV%.1f', $x + $arm * .6, $lg, $g, $r - $arm * .6, $lg, $g );
				} else {
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fQ%.1f %.1f %.1f %.1fH%.1fZ', $x, $lg, $r, $sy, $r, $sy - 3, $r - 4, $sy - 3, $x + $w * .2 );
					$p[] = sprintf( 'M%.1f %.1fV%.1fQ%.1f %.1f %.1f %.1fL%.1f %.1f', $x, $lg, $top + 4, $x, $top, $x + 4, $top, $x + $w * .24, $sy - 3 );
					$p[] = sprintf( 'M%.1f %.1fV%.1fM%.1f %.1fV%.1f', $x + 4, $lg, $g, $r - 6, $lg, $g );
				}
				break;
			case 'bed':
				$fy = $g - 34 * $s;
				$my = $g - 52 * $s;
				if ( 'front' === $view ) {
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1fZ', $x, $g - 14 * $s, $fy, $r, $g - 14 * $s );
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1f', $x + 4, $fy, $x + 4, $my ) . sprintf( 'H%.1fV%.1f', $r - 4, $fy );
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $x - 2, $my, $top, $r + 2, $my );
					$p[] = sprintf( 'M%.1f %.1fV%.1fM%.1f %.1fV%.1f', $x + 6, $g - 14 * $s, $g, $r - 6 - $leg, $g - 14 * $s, $g );
				} else {
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x + $leg, $g - 14 * $s, $r, $fy, $x + $leg );
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1f', $x + $leg + 2, $fy, $r - 2, $my, $x + $leg + 2 );
					$p[] = sprintf( 'M%.1f %.1fH%.1fV%.1fH%.1fZ', $x, $top, $x + $leg, $g, $x );
					$p[] = sprintf( 'M%.1f %.1fV%.1f', $r - 6, $g - 14 * $s, $g );
				}
				break;
			case 'lounger':
				if ( 'front' === $view ) {
					$p[] = sprintf( 'M%.1f %.1fV%.1fH%.1fV%.1f', $x, $g, $top, $r, $g );
					$p[] = sprintf( 'M%.1f %.1fH%.1fM%.1f %.1fH%.1f', $x, $top + 6 * $s, $r, $x, $g - 30 * $s, $r );
				} else {
					$p[] = sprintf( 'M%.1f %.1fL%.1f %.1f', $x, $g, $r, $top );
					$p[] = sprintf( 'M%.1f %.1fL%.1f %.1f', $x + $w * .1, $g - 4, $x + $w * .62, $g - 30 * $s );
					$p[] = sprintf( 'M%.1f %.1fL%.1f %.1f', $r - $w * .05, $g, $x + $w * .45, $g - 36 * $s );
					$p[] = sprintf( 'M%.1f %.1fQ%.1f %.1f %.1f %.1f', $x + $w * .1, $g - 32 * $s, $x + $w * .5, $g - 12 * $s, $r - $w * .08, $top + 10 * $s );
				}
				break;
		}
		return implode( '', $p );
	}
}

// Layout: front view on the left, side (or plan) view on the right, both to one scale.
$doruva_blocks_round  = 'table-round' === $doruva_blocks_shape;
$doruva_blocks_second = $doruva_blocks_d;
$doruva_blocks_scale  = min( 300 / $doruva_blocks_w, 190 / $doruva_blocks_h, 200 / $doruva_blocks_second, $doruva_blocks_round ? 190 / $doruva_blocks_d : 999 );
$doruva_blocks_fw     = $doruva_blocks_w * $doruva_blocks_scale;
$doruva_blocks_fh     = $doruva_blocks_h * $doruva_blocks_scale;
$doruva_blocks_sw     = $doruva_blocks_second * $doruva_blocks_scale;
$doruva_blocks_ground = 230;
$doruva_blocks_x1     = 64;
$doruva_blocks_x2     = $doruva_blocks_x1 + $doruva_blocks_fw + 90;
$doruva_blocks_vbw    = (int) ceil( $doruva_blocks_x2 + $doruva_blocks_sw + 30 );

$doruva_blocks_l_w = ( $doruva_blocks_round ? 'Ø ' : '' ) . doruva_blocks_spec_num( $doruva_blocks_w, $doruva_blocks_unit );
$doruva_blocks_l_d = doruva_blocks_spec_num( $doruva_blocks_d, $doruva_blocks_unit );
$doruva_blocks_l_h = doruva_blocks_spec_num( $doruva_blocks_h, $doruva_blocks_unit );

$doruva_blocks_svg  = '<path class="ground" d="M' . ( $doruva_blocks_x1 - 20 ) . ' ' . $doruva_blocks_ground . 'H' . ( $doruva_blocks_x1 + $doruva_blocks_fw + 20 ) . '"/>';
$doruva_blocks_svg .= '<path class="piece" d="' . esc_attr( doruva_blocks_spec_shape( $doruva_blocks_shape, 'front', $doruva_blocks_x1, $doruva_blocks_ground, $doruva_blocks_fw, $doruva_blocks_fh, $doruva_blocks_scale, $doruva_blocks_seat ) ) . '"/>';
$doruva_blocks_svg .= doruva_blocks_spec_hdim( $doruva_blocks_x1, $doruva_blocks_x1 + $doruva_blocks_fw, $doruva_blocks_ground + 22, $doruva_blocks_l_w );
$doruva_blocks_svg .= doruva_blocks_spec_vdim( $doruva_blocks_x1 - 26, $doruva_blocks_ground - $doruva_blocks_fh, $doruva_blocks_ground, $doruva_blocks_l_h );
if ( $doruva_blocks_seat > 0 && in_array( $doruva_blocks_shape, array( 'chair', 'sofa' ), true ) ) {
	$doruva_blocks_svg .= doruva_blocks_spec_vdim( $doruva_blocks_x1 + $doruva_blocks_fw + 22, $doruva_blocks_ground - $doruva_blocks_seat * $doruva_blocks_scale, $doruva_blocks_ground, doruva_blocks_spec_num( $doruva_blocks_seat, $doruva_blocks_unit ), 'is-seat' );
}
$doruva_blocks_svg .= '<text class="view" x="' . $doruva_blocks_x1 . '" y="18">' . esc_html__( 'Front', 'doruva-blocks' ) . '</text>';

if ( $doruva_blocks_round ) {
	$doruva_blocks_cx   = $doruva_blocks_x2 + $doruva_blocks_sw / 2;
	$doruva_blocks_cy   = $doruva_blocks_ground - $doruva_blocks_sw / 2;
	$doruva_blocks_svg .= sprintf( '<circle class="piece" cx="%.1f" cy="%.1f" r="%.1f"/><path class="axis" d="M%.1f %.1fH%.1fM%.1f %.1fV%.1f"/>', $doruva_blocks_cx, $doruva_blocks_cy, $doruva_blocks_sw / 2, $doruva_blocks_cx - $doruva_blocks_sw / 2 - 8, $doruva_blocks_cy, $doruva_blocks_cx + $doruva_blocks_sw / 2 + 8, $doruva_blocks_cx, $doruva_blocks_cy - $doruva_blocks_sw / 2 - 8, $doruva_blocks_cy + $doruva_blocks_sw / 2 + 8 );
	$doruva_blocks_svg .= doruva_blocks_spec_hdim( $doruva_blocks_x2, $doruva_blocks_x2 + $doruva_blocks_sw, $doruva_blocks_ground + 22, $doruva_blocks_l_w );
	$doruva_blocks_svg .= '<text class="view" x="' . round( $doruva_blocks_x2 ) . '" y="18">' . esc_html__( 'Plan', 'doruva-blocks' ) . '</text>';
} else {
	$doruva_blocks_svg .= '<path class="ground" d="M' . ( $doruva_blocks_x2 - 20 ) . ' ' . $doruva_blocks_ground . 'H' . round( $doruva_blocks_x2 + $doruva_blocks_sw + 20 ) . '"/>';
	$doruva_blocks_svg .= '<path class="piece" d="' . esc_attr( doruva_blocks_spec_shape( $doruva_blocks_shape, 'side', $doruva_blocks_x2, $doruva_blocks_ground, $doruva_blocks_sw, $doruva_blocks_fh, $doruva_blocks_scale, $doruva_blocks_seat ) ) . '"/>';
	$doruva_blocks_svg .= doruva_blocks_spec_hdim( $doruva_blocks_x2, $doruva_blocks_x2 + $doruva_blocks_sw, $doruva_blocks_ground + 22, $doruva_blocks_l_d );
	$doruva_blocks_svg .= '<text class="view" x="' . round( $doruva_blocks_x2 ) . '" y="18">' . esc_html__( 'Side', 'doruva-blocks' ) . '</text>';
}

/* translators: 1: width, 2: depth, 3: height. */
$doruva_blocks_desc = sprintf( __( 'Measured drawing: width %1$s, depth %2$s, height %3$s.', 'doruva-blocks' ), $doruva_blocks_l_w, $doruva_blocks_l_d, $doruva_blocks_l_h );
if ( $doruva_blocks_seat > 0 ) {
	/* translators: %s: seat height. */
	$doruva_blocks_desc .= ' ' . sprintf( __( 'Seat height %s.', 'doruva-blocks' ), doruva_blocks_spec_num( $doruva_blocks_seat, $doruva_blocks_unit ) );
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-spec is-' . $doruva_blocks_shape ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<figure class="doruva-blocks-spec__drawing">
		<svg viewBox="0 0 <?php echo (int) $doruva_blocks_vbw; ?> 270" role="img" aria-label="<?php echo esc_attr( $doruva_blocks_desc ); ?>" focusable="false"><?php echo $doruva_blocks_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from numbers and esc_html() labels above. ?></svg>
		<figcaption class="doruva-blocks-spec__caption"><?php echo esc_html( ! empty( $attributes['title'] ) ? $attributes['title'] : __( 'Dimensions', 'doruva-blocks' ) ); ?> · <?php echo esc_html( $doruva_blocks_l_w . ' × ' . ( $doruva_blocks_round ? $doruva_blocks_l_h : $doruva_blocks_l_d . ' × ' . $doruva_blocks_l_h ) ); ?></figcaption>
	</figure>
	<dl class="doruva-blocks-spec__table">
		<div class="doruva-blocks-spec__row is-dims">
			<dt><?php esc_html_e( 'Dimensions', 'doruva-blocks' ); ?></dt>
			<dd>
				<?php
				if ( $doruva_blocks_round ) {
					/* translators: 1: diameter, 2: height. */
					echo esc_html( sprintf( __( 'Diameter %1$s · height %2$s', 'doruva-blocks' ), $doruva_blocks_l_w, $doruva_blocks_l_h ) );
				} else {
					/* translators: 1: width, 2: depth, 3: height. */
					echo esc_html( sprintf( __( 'W %1$s · D %2$s · H %3$s', 'doruva-blocks' ), $doruva_blocks_l_w, $doruva_blocks_l_d, $doruva_blocks_l_h ) );
				}
				if ( $doruva_blocks_seat > 0 ) {
					/* translators: %s: seat height. */
					echo esc_html( ' · ' . sprintf( __( 'seat %s', 'doruva-blocks' ), doruva_blocks_spec_num( $doruva_blocks_seat, $doruva_blocks_unit ) ) );
				}
				?>
			</dd>
		</div>
		<?php foreach ( $doruva_blocks_rows as $doruva_blocks_row ) : ?>
			<div class="doruva-blocks-spec__row">
				<dt><?php echo esc_html( $doruva_blocks_row['label'] ); ?></dt>
				<dd><?php echo doruva_blocks_text( $doruva_blocks_row['value'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></dd>
			</div>
		<?php endforeach; ?>
	</dl>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-spec__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
