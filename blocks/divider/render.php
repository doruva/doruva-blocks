<?php
/**
 * Section transition: a shaped edge that blends the colour of the section
 * above ("from") into the section below ("to"). Purely decorative.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_shape  = in_array( $attributes['shape'] ?? 'contour', array( 'contour', 'wave', 'slant', 'arc', 'dovetail', 'truss' ), true ) ? $attributes['shape'] : 'contour';
$doruva_blocks_height = max( 24, min( 320, (int) ( $attributes['height'] ?? 120 ) ) );
$doruva_blocks_flip   = ! empty( $attributes['flip'] );

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'       => 'doruva-blocks-divider is-' . $doruva_blocks_shape . ( $doruva_blocks_flip ? ' is-flipped' : '' ),
		'style'       => sprintf(
			'--doruva-blocks-divider-from:%1$s;--doruva-blocks-divider-to:%2$s;--doruva-blocks-divider-h:%3$dpx;',
			doruva_blocks_color( $attributes['from'] ?? 'base', '#fff' ),
			doruva_blocks_color( $attributes['to'] ?? 'contrast', '#000' ),
			$doruva_blocks_height
		),
		'aria-hidden' => 'true',
	)
);

// Each shape: a filled edge in the "to" colour plus fine contour lines that echo it.
if ( 'wave' === $doruva_blocks_shape ) {
	$doruva_blocks_fill  = 'M0 78C240 46 480 44 720 64s480 44 720 8V120H0z';
	$doruva_blocks_lines = array(
		array( 0.35, 'M0 54C240 22 480 20 720 40s480 44 720 8' ),
	);
} elseif ( 'arc' === $doruva_blocks_shape ) {
	// Arc: one long, slightly asymmetric curve (a leaf's edge or a calm horizon) with a single echo line.
	$doruva_blocks_fill  = 'M0 120V84C300 40 760 18 1440 70V120z';
	$doruva_blocks_lines = array(
		array( 0.28, 'M0 58C300 14 760 -8 1440 44' ),
	);
} elseif ( 'dovetail' === $doruva_blocks_shape ) {
	// Dovetail: the edge is a row of dovetail tails, as on a drawer side; the hairline is the scribed baseline.
	$doruva_blocks_fill  = 'M0 120V78H52L36 36H124L108 78H212L196 36H284L268 78H372L356 36H444L428 78H532L516 36H604L588 78H692L676 36H764L748 78H852L836 36H924L908 78H1012L996 36H1084L1068 78H1172L1156 36H1244L1228 78H1332L1316 36H1404L1388 78H1440V120z';
	$doruva_blocks_lines = array(
		array( 0.3, 'M0 22H1440' ),
	);
} elseif ( 'truss' === $doruva_blocks_shape ) {
	// Truss: a Warren girder in elevation; its bottom chord is the edge of the next section.
	$doruva_blocks_fill  = 'M0 120V72H1440V120z';
	$doruva_blocks_lines = array(
		array( 0.85, 'M0 24H1440' ),
		array( 0.6, 'M0 72L40 24L80 72M80 72L120 24L160 72M160 72L200 24L240 72M240 72L280 24L320 72M320 72L360 24L400 72M400 72L440 24L480 72M480 72L520 24L560 72M560 72L600 24L640 72M640 72L680 24L720 72M720 72L760 24L800 72M800 72L840 24L880 72M880 72L920 24L960 72M960 72L1000 24L1040 72M1040 72L1080 24L1120 72M1120 72L1160 24L1200 72M1200 72L1240 24L1280 72M1280 72L1320 24L1360 72M1360 72L1400 24L1440 72' ),
		array( 0.35, 'M40 24V72M120 24V72M200 24V72M280 24V72M360 24V72M440 24V72M520 24V72M600 24V72M680 24V72M760 24V72M840 24V72M920 24V72M1000 24V72M1080 24V72M1160 24V72M1240 24V72M1320 24V72M1400 24V72' ),
	);
} elseif ( 'slant' === $doruva_blocks_shape ) {
	$doruva_blocks_fill  = 'M0 120L1440 52V120z';
	$doruva_blocks_lines = array(
		array( 0.3, 'M0 96L1440 28' ),
	);
} else {
	// Contour: the edge is the lowest of three contour lines of the same hillside.
	$doruva_blocks_fill  = 'M0 92C190 78 360 70 560 82s330 30 520 22 250-30 360-28V120H0z';
	$doruva_blocks_lines = array(
		array( 0.22, 'M0 40C200 24 370 16 560 30s340 42 520 32 240-38 360-36' ),
		array( 0.4, 'M0 66C196 52 366 44 560 56s334 36 520 26 246-34 360-32' ),
	);
}
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<svg viewBox="0 0 1440 120" preserveAspectRatio="none" focusable="false">
		<?php foreach ( $doruva_blocks_lines as $doruva_blocks_line ) : ?>
			<path class="doruva-blocks-divider__line" d="<?php echo esc_attr( $doruva_blocks_line[1] ); ?>" stroke-opacity="<?php echo esc_attr( $doruva_blocks_line[0] ); ?>"/>
		<?php endforeach; ?>
		<path d="<?php echo esc_attr( $doruva_blocks_fill ); ?>"/>
	</svg>
</div>
