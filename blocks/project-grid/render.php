<?php
/**
 * Project grid with sector and country filters.
 *
 * The filters are ordinary links (?sector=…&country=…). Without JavaScript
 * the server renders the filtered grid; the view script filters in place and
 * keeps the address bar in sync. Hidden cards use the hidden attribute only.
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
			return is_array( $item ) && ! empty( $item['title'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add projects in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_sectors   = array();
$doruva_blocks_countries = array();
foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) {
	$doruva_blocks_s = sanitize_title( (string) ( $doruva_blocks_item['sector'] ?? '' ) );
	$doruva_blocks_c = sanitize_title( (string) ( $doruva_blocks_item['country'] ?? '' ) );
	if ( $doruva_blocks_s ) {
		$doruva_blocks_sectors[ $doruva_blocks_s ] = (string) $doruva_blocks_item['sector'];
	}
	if ( $doruva_blocks_c ) {
		$doruva_blocks_countries[ $doruva_blocks_c ] = (string) $doruva_blocks_item['country'];
	}
	$doruva_blocks_items[ $doruva_blocks_i ]['_s'] = $doruva_blocks_s;
	$doruva_blocks_items[ $doruva_blocks_i ]['_c'] = $doruva_blocks_c;
}

// Read-only filter state from the address; values are matched against the known slugs only.
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filtering of displayed content.
$doruva_blocks_cur_s = isset( $_GET['sector'] ) ? sanitize_title( wp_unslash( $_GET['sector'] ) ) : '';
$doruva_blocks_cur_c = isset( $_GET['country'] ) ? sanitize_title( wp_unslash( $_GET['country'] ) ) : '';
// phpcs:enable
if ( ! isset( $doruva_blocks_sectors[ $doruva_blocks_cur_s ] ) ) {
	$doruva_blocks_cur_s = '';
}
if ( ! isset( $doruva_blocks_countries[ $doruva_blocks_cur_c ] ) ) {
	$doruva_blocks_cur_c = '';
}

if ( ! function_exists( 'doruva_blocks_grid_href' ) ) {
	/**
	 * Relative link to the same page with a filter combination.
	 *
	 * @param string $sector  Sector slug.
	 * @param string $country Country slug.
	 * @return string
	 */
	function doruva_blocks_grid_href( $sector, $country ) {
		$args = array_filter(
			array(
				'sector'  => $sector,
				'country' => $country,
			)
		);
		return $args ? '?' . http_build_query( $args ) : '?';
	}
}

$doruva_blocks_cols    = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_filters = ! empty( $attributes['showFilters'] ) && ( count( $doruva_blocks_sectors ) > 1 || count( $doruva_blocks_countries ) > 1 );
$doruva_blocks_all     = '' !== (string) ( $attributes['allLabel'] ?? '' ) ? $attributes['allLabel'] : __( 'All', 'doruva-blocks' );
$doruva_blocks_shown   = 0;
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	if ( ( ! $doruva_blocks_cur_s || $doruva_blocks_cur_s === $doruva_blocks_item['_s'] ) && ( ! $doruva_blocks_cur_c || $doruva_blocks_cur_c === $doruva_blocks_item['_c'] ) ) {
		++$doruva_blocks_shown;
	}
}

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                    => 'doruva-blocks-pgrid cols-' . $doruva_blocks_cols,
		'data-doruva-blocks-pgrid' => '',
		'data-sector'              => $doruva_blocks_cur_s,
		'data-country'             => $doruva_blocks_cur_c,
	)
);
/* translators: %d: number of projects shown. */
$doruva_blocks_count_fmt = _n( '%d project', '%d projects', $doruva_blocks_shown, 'doruva-blocks' );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_filters ) : ?>
		<nav class="doruva-blocks-pgrid__filters" aria-label="<?php esc_attr_e( 'Filter projects', 'doruva-blocks' ); ?>">
			<?php
			foreach ( array(
				'sector'  => array( $doruva_blocks_sectors, ! empty( $attributes['sectorLabel'] ) ? $attributes['sectorLabel'] : __( 'Sector', 'doruva-blocks' ) ),
				'country' => array( $doruva_blocks_countries, ! empty( $attributes['countryLabel'] ) ? $attributes['countryLabel'] : __( 'Country', 'doruva-blocks' ) ),
			) as $doruva_blocks_dim => $doruva_blocks_def ) :
				if ( count( $doruva_blocks_def[0] ) < 2 ) {
					continue;
				}
				$doruva_blocks_cur = 'sector' === $doruva_blocks_dim ? $doruva_blocks_cur_s : $doruva_blocks_cur_c;
				?>
				<div class="doruva-blocks-pgrid__group" data-dim="<?php echo esc_attr( $doruva_blocks_dim ); ?>">
					<span class="doruva-blocks-pgrid__label"><?php echo esc_html( $doruva_blocks_def[1] ); ?></span>
					<ul class="doruva-blocks-pgrid__chips">
						<li><a class="doruva-blocks-pgrid__chip" data-value="" href="<?php echo esc_attr( 'sector' === $doruva_blocks_dim ? doruva_blocks_grid_href( '', $doruva_blocks_cur_c ) : doruva_blocks_grid_href( $doruva_blocks_cur_s, '' ) ); ?>"<?php echo '' === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_all ); ?></a></li>
						<?php foreach ( $doruva_blocks_def[0] as $doruva_blocks_slug => $doruva_blocks_name ) : ?>
							<li><a class="doruva-blocks-pgrid__chip" data-value="<?php echo esc_attr( $doruva_blocks_slug ); ?>" href="<?php echo esc_attr( 'sector' === $doruva_blocks_dim ? doruva_blocks_grid_href( $doruva_blocks_slug, $doruva_blocks_cur_c ) : doruva_blocks_grid_href( $doruva_blocks_cur_s, $doruva_blocks_slug ) ); ?>"<?php echo $doruva_blocks_slug === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>
			<p class="doruva-blocks-pgrid__count" aria-live="polite" data-one="<?php /* translators: %d: number of projects shown. */ echo esc_attr( _n( '%d project', '%d projects', 1, 'doruva-blocks' ) ); ?>" data-many="<?php /* translators: %d: number of projects shown. */ echo esc_attr( _n( '%d project', '%d projects', 2, 'doruva-blocks' ) ); ?>"><?php echo esc_html( sprintf( $doruva_blocks_count_fmt, $doruva_blocks_shown ) ); ?></p>
		</nav>
	<?php endif; ?>
	<ul class="doruva-blocks-pgrid__list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_match = ( ! $doruva_blocks_cur_s || $doruva_blocks_cur_s === $doruva_blocks_item['_s'] ) && ( ! $doruva_blocks_cur_c || $doruva_blocks_cur_c === $doruva_blocks_item['_c'] );
			$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_place = trim( implode( ' · ', array_filter( array( $doruva_blocks_item['city'] ?? '', $doruva_blocks_item['country'] ?? '' ) ) ) );
			?>
			<li class="doruva-blocks-pgrid__item<?php echo $doruva_blocks_url ? ' has-link' : ''; ?>" data-sector="<?php echo esc_attr( $doruva_blocks_item['_s'] ); ?>" data-country="<?php echo esc_attr( $doruva_blocks_item['_c'] ); ?>"<?php echo $doruva_blocks_match ? '' : ' hidden'; ?>>
				<article class="doruva-blocks-pgrid__card">
					<div class="doruva-blocks-pgrid__media">
						<?php echo doruva_blocks_image( (int) ( $doruva_blocks_item['mediaId'] ?? 0 ), 'large', array( 'class' => 'doruva-blocks-pgrid__img', 'sizes' => '(min-width: 1100px) 33vw, (min-width: 700px) 50vw, 100vw' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
						<?php if ( ! empty( $doruva_blocks_item['status'] ) ) : ?>
							<span class="doruva-blocks-pgrid__status"><?php echo esc_html( $doruva_blocks_item['status'] ); ?></span>
						<?php endif; ?>
					</div>
					<div class="doruva-blocks-pgrid__body">
						<p class="doruva-blocks-pgrid__meta">
							<?php if ( ! empty( $doruva_blocks_item['sector'] ) ) : ?>
								<span class="doruva-blocks-pgrid__sector"><?php echo esc_html( $doruva_blocks_item['sector'] ); ?></span>
							<?php endif; ?>
							<?php if ( $doruva_blocks_place ) : ?>
								<span><?php echo esc_html( $doruva_blocks_place ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_item['year'] ) ) : ?>
								<span><?php echo esc_html( $doruva_blocks_item['year'] ); ?></span>
							<?php endif; ?>
						</p>
						<h3 class="doruva-blocks-pgrid__title">
							<?php if ( $doruva_blocks_url ) : ?>
								<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></a>
							<?php else : ?>
								<?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
							<?php endif; ?>
						</h3>
						<?php if ( ! empty( $doruva_blocks_item['client'] ) ) : ?>
							<p class="doruva-blocks-pgrid__client"><?php echo esc_html( $doruva_blocks_item['client'] ); ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['metric'] ) ) : ?>
							<p class="doruva-blocks-pgrid__metric"><strong><?php echo esc_html( $doruva_blocks_item['metric'] ); ?></strong> <span><?php echo esc_html( $doruva_blocks_item['metricLabel'] ?? '' ); ?></span></p>
						<?php endif; ?>
						<?php if ( $doruva_blocks_url ) : ?>
							<span class="doruva-blocks-pgrid__more" aria-hidden="true"><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
						<?php endif; ?>
					</div>
				</article>
			</li>
		<?php endforeach; ?>
	</ul>
	<p class="doruva-blocks-pgrid__empty"<?php echo $doruva_blocks_shown ? ' hidden' : ''; ?>><?php esc_html_e( 'No project matches this combination. Choose another sector or country.', 'doruva-blocks' ); ?> <a href="?"><?php esc_html_e( 'Show all projects', 'doruva-blocks' ); ?></a></p>
</div>
