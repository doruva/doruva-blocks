<?php
/**
 * Office locations: a list of offices, plants and project sites with their
 * contacts, and a drawn "survey plot" map: a graticule, a schematic coastline
 * for the chosen region, the offices as pins (plotted from latitude and
 * longitude) and optional project markers. The map is decorative; every
 * address is in the list.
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
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add offices in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

if ( ! function_exists( 'doruva_blocks_region_shapes' ) ) {
	/**
	 * Schematic water bodies (lat, lon pairs) for the built-in regions. Simplified
	 * by hand for an illustration; not for navigation or measurement.
	 *
	 * @param string $region Region key.
	 * @return array{bounds: float[], water: array, land: array}
	 */
	function doruva_blocks_region_shapes( $region ) {
		$shapes = array();
		if ( 'tr-region' === $region ) {
			$shapes = array(
				'bounds' => array( 22.0, 52.0, 35.0, 47.5 ), // Lon min, lon max, lat min, lat max.
				'water'  => array(
					// Black Sea.
					array( 41.22, 29.12, 41.18, 30.30, 41.09, 31.12, 41.28, 31.42, 41.46, 31.79, 41.75, 32.39, 41.89, 33.00, 41.98, 33.76, 42.03, 35.15, 41.73, 35.95, 41.29, 36.33, 41.13, 37.29, 40.98, 37.88, 40.92, 38.39, 41.00, 39.72, 41.03, 40.52, 41.40, 41.42, 41.64, 41.63, 42.15, 41.67, 43.00, 41.02, 43.33, 40.25, 43.58, 39.72, 44.10, 39.07, 44.56, 38.08, 44.72, 37.78, 44.89, 37.32, 45.25, 36.60, 45.03, 35.38, 44.85, 34.97, 44.67, 34.41, 44.49, 34.17, 44.39, 33.78, 44.60, 33.50, 45.19, 33.37, 45.35, 32.49, 45.95, 32.90, 46.10, 32.30, 46.60, 31.90, 46.48, 30.75, 46.10, 30.40, 45.60, 29.90, 45.20, 29.70, 44.90, 29.60, 44.18, 28.66, 43.80, 28.60, 43.20, 27.95, 42.90, 27.90, 42.50, 27.47, 42.10, 27.95, 41.90, 28.00, 41.60, 28.10, 41.40, 28.60, 41.25, 29.05 ),
					// Sea of Marmara.
					array( 41.05, 29.02, 40.85, 29.30, 40.76, 29.95, 40.72, 29.40, 40.43, 29.15, 40.40, 28.80, 40.35, 27.97, 40.40, 27.30, 40.35, 26.70, 40.10, 26.35, 40.40, 26.65, 40.70, 27.20, 40.98, 27.50, 41.00, 28.60 ),
					// Aegean and eastern Mediterranean.
					array( 40.62, 22.95, 40.85, 24.60, 40.95, 25.40, 40.85, 26.05, 40.40, 26.20, 40.05, 26.20, 39.80, 26.10, 39.50, 26.40, 39.10, 26.80, 38.75, 26.85, 38.42, 27.10, 38.30, 26.30, 37.86, 27.26, 37.50, 27.20, 37.03, 27.42, 36.80, 28.20, 36.60, 29.10, 36.20, 29.60, 36.30, 30.50, 36.88, 30.70, 36.55, 32.00, 36.10, 33.00, 36.20, 33.90, 36.80, 34.60, 36.60, 35.30, 36.60, 36.20, 36.20, 35.90, 35.80, 35.80, 34.00, 35.60, 34.00, 22.00 ),
					// Caspian Sea (western shore).
					array( 47.10, 51.50, 47.00, 50.50, 46.60, 49.20, 46.20, 48.40, 45.60, 47.50, 45.00, 47.20, 44.50, 47.00, 43.80, 47.50, 42.98, 47.50, 42.06, 48.30, 41.10, 49.15, 40.60, 49.60, 40.55, 50.00, 40.45, 50.35, 40.30, 50.10, 40.37, 49.87, 40.00, 49.50, 39.50, 49.30, 38.85, 48.90, 38.40, 48.88, 37.50, 49.20, 37.40, 49.90, 36.90, 50.80, 36.70, 52.00, 36.70, 56.00, 48.00, 56.00 ),
				),
				'land'   => array(
					// Cyprus.
					array( 35.20, 32.30, 35.40, 33.00, 35.70, 34.60, 35.00, 34.00, 34.60, 33.00, 34.70, 32.40 ),
					// Eastern mainland Greece and the Peloponnese.
					array( 40.62, 21.50, 40.62, 22.95, 40.25, 22.65, 39.35, 23.10, 38.95, 23.00, 38.40, 24.10, 37.65, 24.03, 37.95, 23.40, 37.55, 23.15, 37.00, 22.95, 36.45, 23.15, 36.40, 21.50 ),
					// Crete.
					array( 35.30, 23.55, 35.55, 24.20, 35.40, 25.00, 35.30, 26.30, 35.00, 26.10, 35.00, 24.70, 35.20, 23.60 ),
				),
			);
		}
		/**
		 * Filters the schematic shapes of a map region used by the Office locations block.
		 *
		 * @param array  $shapes Bounds (lon min, lon max, lat min, lat max), water and land polygons as flat lat/lon lists.
		 * @param string $region Region key.
		 */
		return (array) apply_filters( 'doruva_blocks_map_region', $shapes, $region );
	}

	/**
	 * Formats a coordinate as degrees and minutes, e.g. 39°54′ N.
	 *
	 * @param float $v   Value.
	 * @param bool  $lat Latitude (true) or longitude.
	 * @return string
	 */
	function doruva_blocks_dms( $v, $lat ) {
		$hemi = $lat ? ( $v >= 0 ? 'N' : 'S' ) : ( $v >= 0 ? 'E' : 'W' );
		$v    = abs( $v );
		$deg  = floor( $v );
		$min  = round( ( $v - $deg ) * 60 );
		if ( 60 === (int) $min ) {
			++$deg;
			$min = 0;
		}
		return sprintf( '%d°%02d′ %s', $deg, $min, $hemi );
	}
}

// Points: offices first, then markers ("Label|lat|lng" per line).
$doruva_blocks_pts = array();
foreach ( $doruva_blocks_items as $doruva_blocks_k => $doruva_blocks_item ) {
	if ( isset( $doruva_blocks_item['lat'], $doruva_blocks_item['lng'] ) && is_numeric( $doruva_blocks_item['lat'] ) && is_numeric( $doruva_blocks_item['lng'] ) ) {
		$doruva_blocks_pts[] = array(
			'lat'     => (float) $doruva_blocks_item['lat'],
			'lng'     => (float) $doruva_blocks_item['lng'],
			'label'   => ! empty( $doruva_blocks_item['short'] ) ? (string) $doruva_blocks_item['short'] : (string) $doruva_blocks_item['name'],
			'office'  => true,
			'primary' => ! empty( $doruva_blocks_item['primary'] ),
			'n'       => $doruva_blocks_k + 1,
		);
	}
}
foreach ( doruva_blocks_lines( $attributes['markers'] ?? '' ) as $doruva_blocks_line ) {
	$doruva_blocks_parts = array_map( 'trim', explode( '|', $doruva_blocks_line ) );
	if ( count( $doruva_blocks_parts ) >= 3 && is_numeric( $doruva_blocks_parts[1] ) && is_numeric( $doruva_blocks_parts[2] ) ) {
		$doruva_blocks_pts[] = array(
			'lat'     => (float) $doruva_blocks_parts[1],
			'lng'     => (float) $doruva_blocks_parts[2],
			'label'   => $doruva_blocks_parts[0],
			'office'  => false,
			'primary' => false,
		);
	}
}

$doruva_blocks_region = sanitize_key( (string) ( $attributes['region'] ?? 'tr-region' ) );
$doruva_blocks_shapes = doruva_blocks_region_shapes( $doruva_blocks_region );
$doruva_blocks_svg    = '';
if ( $doruva_blocks_pts ) {
	if ( ! empty( $doruva_blocks_shapes['bounds'] ) ) {
		list( $doruva_blocks_x0, $doruva_blocks_x1, $doruva_blocks_y0, $doruva_blocks_y1 ) = $doruva_blocks_shapes['bounds'];
	} else {
		$doruva_blocks_lats = wp_list_pluck( $doruva_blocks_pts, 'lat' );
		$doruva_blocks_lngs = wp_list_pluck( $doruva_blocks_pts, 'lng' );
		$doruva_blocks_pad  = max( 1.5, ( max( $doruva_blocks_lngs ) - min( $doruva_blocks_lngs ) ) * .12 );
		$doruva_blocks_x0   = min( $doruva_blocks_lngs ) - $doruva_blocks_pad;
		$doruva_blocks_x1   = max( $doruva_blocks_lngs ) + $doruva_blocks_pad;
		$doruva_blocks_y0   = min( $doruva_blocks_lats ) - $doruva_blocks_pad;
		$doruva_blocks_y1   = max( $doruva_blocks_lats ) + $doruva_blocks_pad;
	}
	$doruva_blocks_k  = cos( deg2rad( ( $doruva_blocks_y0 + $doruva_blocks_y1 ) / 2 ) );
	$doruva_blocks_vw = 1000;
	$doruva_blocks_sc = $doruva_blocks_vw / ( ( $doruva_blocks_x1 - $doruva_blocks_x0 ) * $doruva_blocks_k );
	$doruva_blocks_vh = (int) round( ( $doruva_blocks_y1 - $doruva_blocks_y0 ) * $doruva_blocks_sc );
	$doruva_blocks_px = static function ( $lat, $lng ) use ( $doruva_blocks_x0, $doruva_blocks_y1, $doruva_blocks_k, $doruva_blocks_sc ) {
		return array( ( $lng - $doruva_blocks_x0 ) * $doruva_blocks_k * $doruva_blocks_sc, ( $doruva_blocks_y1 - $lat ) * $doruva_blocks_sc );
	};
	$doruva_blocks_poly = static function ( $flat, $close = true ) use ( $doruva_blocks_px ) {
		$d = '';
		for ( $i = 0; $i + 1 < count( $flat ); $i += 2 ) {
			list( $x, $y ) = $doruva_blocks_px( $flat[ $i ], $flat[ $i + 1 ] );
			$d            .= ( $i ? 'L' : 'M' ) . round( $x, 1 ) . ' ' . round( $y, 1 );
		}
		return $d . ( $close ? 'Z' : '' );
	};

	// Graticule every 2 degrees, labelled every 4.
	$doruva_blocks_grid = '';
	$doruva_blocks_lab  = '';
	for ( $doruva_blocks_g = ceil( $doruva_blocks_x0 / 2 ) * 2; $doruva_blocks_g <= $doruva_blocks_x1; $doruva_blocks_g += 2 ) {
		list( $doruva_blocks_gx ) = $doruva_blocks_px( $doruva_blocks_y0, $doruva_blocks_g );
		$doruva_blocks_grid      .= 'M' . round( $doruva_blocks_gx, 1 ) . ' 0V' . $doruva_blocks_vh;
		if ( 0 === (int) $doruva_blocks_g % 4 ) {
			$doruva_blocks_lab .= sprintf( '<text class="grat" x="%.1f" y="%d">%d°E</text>', $doruva_blocks_gx + 4, $doruva_blocks_vh - 8, $doruva_blocks_g );
		}
	}
	for ( $doruva_blocks_g = ceil( $doruva_blocks_y0 / 2 ) * 2; $doruva_blocks_g <= $doruva_blocks_y1; $doruva_blocks_g += 2 ) {
		list( , $doruva_blocks_gy ) = $doruva_blocks_px( $doruva_blocks_g, $doruva_blocks_x0 );
		$doruva_blocks_grid        .= 'M0 ' . round( $doruva_blocks_gy, 1 ) . 'H' . $doruva_blocks_vw;
		if ( 0 === (int) $doruva_blocks_g % 4 ) {
			$doruva_blocks_lab .= sprintf( '<text class="grat" x="8" y="%.1f">%d°N</text>', $doruva_blocks_gy - 6, $doruva_blocks_g );
		}
	}

	$doruva_blocks_svg .= '<rect class="land" width="' . $doruva_blocks_vw . '" height="' . $doruva_blocks_vh . '"/>';
	foreach ( (array) ( $doruva_blocks_shapes['water'] ?? array() ) as $doruva_blocks_w ) {
		$doruva_blocks_svg .= '<path class="water" d="' . esc_attr( $doruva_blocks_poly( $doruva_blocks_w ) ) . '"/>';
	}
	foreach ( (array) ( $doruva_blocks_shapes['land'] ?? array() ) as $doruva_blocks_l ) {
		$doruva_blocks_svg .= '<path class="island" d="' . esc_attr( $doruva_blocks_poly( $doruva_blocks_l ) ) . '"/>';
	}
	$doruva_blocks_svg .= '<path class="grid" d="' . esc_attr( $doruva_blocks_grid ) . '"/>' . $doruva_blocks_lab;

	// Routes from the primary office to the others.
	$doruva_blocks_hq = null;
	foreach ( $doruva_blocks_pts as $doruva_blocks_p ) {
		if ( $doruva_blocks_p['primary'] ) {
			$doruva_blocks_hq = $doruva_blocks_px( $doruva_blocks_p['lat'], $doruva_blocks_p['lng'] );
			break;
		}
	}
	if ( $doruva_blocks_hq ) {
		$doruva_blocks_routes = '';
		foreach ( $doruva_blocks_pts as $doruva_blocks_p ) {
			if ( $doruva_blocks_p['primary'] ) {
				continue;
			}
			list( $doruva_blocks_tx, $doruva_blocks_ty ) = $doruva_blocks_px( $doruva_blocks_p['lat'], $doruva_blocks_p['lng'] );
			$doruva_blocks_mx                           = ( $doruva_blocks_hq[0] + $doruva_blocks_tx ) / 2;
			$doruva_blocks_my                           = ( $doruva_blocks_hq[1] + $doruva_blocks_ty ) / 2 - abs( $doruva_blocks_tx - $doruva_blocks_hq[0] ) * .16;
			$doruva_blocks_routes                      .= sprintf( '<path class="route%s" pathLength="1" d="M%.1f %.1fQ%.1f %.1f %.1f %.1f"/>', $doruva_blocks_p['office'] ? ' is-office' : '', $doruva_blocks_hq[0], $doruva_blocks_hq[1], $doruva_blocks_mx, $doruva_blocks_my, $doruva_blocks_tx, $doruva_blocks_ty );
		}
		$doruva_blocks_svg .= '<g class="routes">' . $doruva_blocks_routes . '</g>';
	}

	// Markers, then offices on top.
	foreach ( array( false, true ) as $doruva_blocks_pass ) {
		foreach ( $doruva_blocks_pts as $doruva_blocks_p ) {
			if ( $doruva_blocks_p['office'] !== $doruva_blocks_pass ) {
				continue;
			}
			list( $doruva_blocks_x, $doruva_blocks_y ) = $doruva_blocks_px( $doruva_blocks_p['lat'], $doruva_blocks_p['lng'] );
			$doruva_blocks_left                       = $doruva_blocks_x > $doruva_blocks_vw * .78;
			if ( $doruva_blocks_p['office'] ) {
				$doruva_blocks_svg .= sprintf(
					'<g class="pin%1$s"><circle class="halo" cx="%2$.1f" cy="%3$.1f" r="14"/><circle class="dot" cx="%2$.1f" cy="%3$.1f" r="6"/><path class="tick" d="M%4$.1f %3$.1fH%5$.1fM%2$.1f %6$.1fV%7$.1f"/><text class="num" x="%2$.1f" y="%8$.1f" text-anchor="middle">%9$02d</text><text class="name" x="%10$.1f" y="%11$.1f" text-anchor="%12$s">%13$s</text><text class="coord" x="%10$.1f" y="%14$.1f" text-anchor="%12$s">%15$s</text></g>',
					$doruva_blocks_p['primary'] ? ' is-primary' : '',
					$doruva_blocks_x,
					$doruva_blocks_y,
					$doruva_blocks_x - 22,
					$doruva_blocks_x + 22,
					$doruva_blocks_y - 22,
					$doruva_blocks_y + 22,
					$doruva_blocks_y - 20,
					(int) $doruva_blocks_p['n'],
					$doruva_blocks_left ? $doruva_blocks_x - 26 : $doruva_blocks_x + 26,
					$doruva_blocks_y + 5,
					$doruva_blocks_left ? 'end' : 'start',
					esc_html( $doruva_blocks_p['label'] ),
					$doruva_blocks_y + 22,
					esc_html( doruva_blocks_dms( $doruva_blocks_p['lat'], true ) . '  ' . doruva_blocks_dms( $doruva_blocks_p['lng'], false ) )
				);
			} else {
				$doruva_blocks_svg .= sprintf( '<g class="marker"><path d="M%1$.1f %2$.1fl6 6M%1$.1f %2$.1fl-6 6M%1$.1f %2$.1fl6 -6M%1$.1f %2$.1fl-6 -6"/><text x="%3$.1f" y="%4$.1f" text-anchor="%5$s">%6$s</text></g>', $doruva_blocks_x, $doruva_blocks_y, $doruva_blocks_left ? $doruva_blocks_x - 11 : $doruva_blocks_x + 11, $doruva_blocks_y + 4, $doruva_blocks_left ? 'end' : 'start', esc_html( $doruva_blocks_p['label'] ) );
			}
		}
	}
	$doruva_blocks_svg = '<svg class="doruva-blocks-offices__svg" viewBox="0 0 ' . $doruva_blocks_vw . ' ' . $doruva_blocks_vh . '" aria-hidden="true" focusable="false">' . $doruva_blocks_svg . '</svg>';
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-offices' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_svg ) : ?>
		<figure class="doruva-blocks-offices__map">
			<?php echo $doruva_blocks_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from numbers and esc_html() labels above. ?>
			<?php if ( ! empty( $attributes['mapCaption'] ) ) : ?>
				<figcaption><?php echo doruva_blocks_text( $attributes['mapCaption'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['title'] ) ) : ?>
		<h3 class="doruva-blocks-offices__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
	<?php endif; ?>
	<ol class="doruva-blocks-offices__list">
		<?php foreach ( $doruva_blocks_items as $doruva_blocks_k => $doruva_blocks_item ) : ?>
			<li class="doruva-blocks-office<?php echo ! empty( $doruva_blocks_item['primary'] ) ? ' is-primary' : ''; ?>">
				<p class="doruva-blocks-office__type"><span class="doruva-blocks-office__n"><?php echo esc_html( sprintf( '%02d', $doruva_blocks_k + 1 ) ); ?></span> <?php echo esc_html( $doruva_blocks_item['type'] ?? '' ); ?></p>
				<p class="doruva-blocks-office__name"><?php echo doruva_blocks_text( $doruva_blocks_item['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php if ( ! empty( $doruva_blocks_item['address'] ) ) : ?>
					<address class="doruva-blocks-office__address"><?php echo implode( '<br>', array_map( 'esc_html', doruva_blocks_lines( $doruva_blocks_item['address'] ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Each line esc_html(). ?></address>
				<?php endif; ?>
				<ul class="doruva-blocks-office__contact">
					<?php if ( ! empty( $doruva_blocks_item['phone'] ) ) : ?>
						<li><a href="<?php echo esc_url( 'tel:' . doruva_blocks_phone_digits( $doruva_blocks_item['phone'] ) ); ?>"><?php echo esc_html( $doruva_blocks_item['phone'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['email'] ) && is_email( $doruva_blocks_item['email'] ) ) : ?>
						<li><a href="<?php echo esc_url( 'mailto:' . $doruva_blocks_item['email'] ); ?>"><?php echo esc_html( $doruva_blocks_item['email'] ); ?></a></li>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['hours'] ) ) : ?>
						<li class="doruva-blocks-office__hours"><?php echo esc_html( $doruva_blocks_item['hours'] ); ?></li>
					<?php endif; ?>
				</ul>
				<?php if ( ! empty( $doruva_blocks_item['note'] ) ) : ?>
					<p class="doruva-blocks-office__note"><?php echo doruva_blocks_text( $doruva_blocks_item['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<?php if ( isset( $doruva_blocks_item['lat'], $doruva_blocks_item['lng'] ) && is_numeric( $doruva_blocks_item['lat'] ) && is_numeric( $doruva_blocks_item['lng'] ) ) : ?>
					<p class="doruva-blocks-office__geo"><a href="<?php echo esc_url( 'https://www.openstreetmap.org/?mlat=' . (float) $doruva_blocks_item['lat'] . '&mlon=' . (float) $doruva_blocks_item['lng'] . '#map=15/' . (float) $doruva_blocks_item['lat'] . '/' . (float) $doruva_blocks_item['lng'] ); ?>" target="_blank" rel="noopener"><?php echo esc_html( doruva_blocks_dms( (float) $doruva_blocks_item['lat'], true ) . ' · ' . doruva_blocks_dms( (float) $doruva_blocks_item['lng'], false ) ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens a map in a new tab)', 'doruva-blocks' ); ?></span></a></p>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ol>
</div>
