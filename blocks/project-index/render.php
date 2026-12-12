<?php
/**
 * Project index: a typographic table of projects or a grid of images, with
 * typology filters and a view switch.
 *
 * Filters (?typology=…) and the switch (?view=table|grid) are ordinary links,
 * so the server renders the requested state without JavaScript. The view
 * script filters and switches in place, keeps the address bar in sync and,
 * on fine pointers, shows a row's image beside the pointer.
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

$doruva_blocks_limit = max( 0, (int) ( $attributes['limit'] ?? 0 ) );
if ( $doruva_blocks_limit ) {
	$doruva_blocks_items = array_slice( $doruva_blocks_items, 0, $doruva_blocks_limit );
}

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add projects in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_terms = array();
foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) {
	$doruva_blocks_name = trim( (string) ( $doruva_blocks_item['typology'] ?? '' ) );
	$doruva_blocks_slug = sanitize_title( $doruva_blocks_name );
	if ( $doruva_blocks_slug ) {
		$doruva_blocks_terms[ $doruva_blocks_slug ] = $doruva_blocks_name;
	}
	$doruva_blocks_items[ $doruva_blocks_i ]['_term'] = $doruva_blocks_slug;
}

// Read-only display state from the address, matched against known values only.
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filtering of displayed content.
$doruva_blocks_cur  = isset( $_GET['typology'] ) ? sanitize_title( wp_unslash( $_GET['typology'] ) ) : '';
$doruva_blocks_req  = isset( $_GET['view'] ) ? sanitize_key( wp_unslash( $_GET['view'] ) ) : '';
// phpcs:enable
if ( ! isset( $doruva_blocks_terms[ $doruva_blocks_cur ] ) ) {
	$doruva_blocks_cur = '';
}

$doruva_blocks_switch = ! empty( $attributes['allowSwitch'] );
$doruva_blocks_view   = 'grid' === ( $attributes['view'] ?? 'table' ) ? 'grid' : 'table';
if ( $doruva_blocks_switch && in_array( $doruva_blocks_req, array( 'table', 'grid' ), true ) ) {
	$doruva_blocks_view = $doruva_blocks_req;
}
$doruva_blocks_filters = ! empty( $attributes['showFilters'] ) && count( $doruva_blocks_terms ) > 1;
$doruva_blocks_all     = '' !== (string) ( $attributes['allLabel'] ?? '' ) ? $attributes['allLabel'] : __( 'All projects', 'doruva-blocks' );
$doruva_blocks_stages  = array(
	'built'        => __( 'Completed', 'doruva-blocks' ),
	'construction' => __( 'Under construction', 'doruva-blocks' ),
	'design'       => __( 'In design', 'doruva-blocks' ),
	'competition'  => __( 'Competition', 'doruva-blocks' ),
);

$doruva_blocks_shown = 0;
$doruva_blocks_area  = 0;
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	if ( ! $doruva_blocks_cur || $doruva_blocks_item['_term'] === $doruva_blocks_cur ) {
		++$doruva_blocks_shown;
		$doruva_blocks_area += (float) ( $doruva_blocks_item['area'] ?? 0 );
	}
}

/**
 * Builds a query string for a filter/view link.
 *
 * @param string $typology Typology slug.
 * @param string $view     View.
 * @return string
 */
$doruva_blocks_q = static function ( $typology, $view ) {
	$args = array();
	if ( $typology ) {
		$args[] = 'typology=' . rawurlencode( $typology );
	}
	if ( $view ) {
		$args[] = 'view=' . rawurlencode( $view );
	}
	return '?' . implode( '&', $args );
};
$doruva_blocks_vq = $doruva_blocks_switch && 'table' !== $doruva_blocks_view ? $doruva_blocks_view : '';

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                     => 'doruva-blocks-pindex is-view-' . $doruva_blocks_view,
		'data-doruva-blocks-pindex' => $doruva_blocks_cur,
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_filters || $doruva_blocks_switch ) : ?>
		<div class="doruva-blocks-pindex__bar">
			<?php if ( $doruva_blocks_filters ) : ?>
				<nav class="doruva-blocks-pindex__filters" aria-label="<?php esc_attr_e( 'Filter by typology', 'doruva-blocks' ); ?>">
					<ul class="doruva-blocks-pindex__chips">
						<li><a class="doruva-blocks-pindex__chip" data-value="" href="<?php echo esc_attr( $doruva_blocks_q( '', $doruva_blocks_vq ) ); ?>"<?php echo '' === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_all ); ?> <sup><?php echo esc_html( number_format_i18n( count( $doruva_blocks_items ) ) ); ?></sup></a></li>
						<?php
						foreach ( $doruva_blocks_terms as $doruva_blocks_slug => $doruva_blocks_name ) :
							$doruva_blocks_n = 0;
							foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
								$doruva_blocks_n += $doruva_blocks_item['_term'] === $doruva_blocks_slug ? 1 : 0;
							}
							?>
							<li><a class="doruva-blocks-pindex__chip" data-value="<?php echo esc_attr( $doruva_blocks_slug ); ?>" href="<?php echo esc_attr( $doruva_blocks_q( $doruva_blocks_slug, $doruva_blocks_vq ) ); ?>"<?php echo $doruva_blocks_slug === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_name ); ?> <sup><?php echo esc_html( number_format_i18n( $doruva_blocks_n ) ); ?></sup></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endif; ?>
			<?php if ( $doruva_blocks_switch ) : ?>
				<nav class="doruva-blocks-pindex__views" aria-label="<?php esc_attr_e( 'View', 'doruva-blocks' ); ?>">
					<a class="doruva-blocks-pindex__view" data-view="table" href="<?php echo esc_attr( $doruva_blocks_q( $doruva_blocks_cur, '' ) ); ?>"<?php echo 'table' === $doruva_blocks_view ? ' aria-current="true"' : ''; ?>><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true" focusable="false"><path d="M2 5h16M2 10h16M2 15h16" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><?php esc_html_e( 'Index', 'doruva-blocks' ); ?></a>
					<a class="doruva-blocks-pindex__view" data-view="grid" href="<?php echo esc_attr( $doruva_blocks_q( $doruva_blocks_cur, 'grid' ) ); ?>"<?php echo 'grid' === $doruva_blocks_view ? ' aria-current="true"' : ''; ?>><svg viewBox="0 0 20 20" width="16" height="16" aria-hidden="true" focusable="false"><path d="M2.5 2.5h6v6h-6zM11.5 2.5h6v6h-6zM2.5 11.5h6v6h-6zM11.5 11.5h6v6h-6z" fill="none" stroke="currentColor" stroke-width="1.2"/></svg><?php esc_html_e( 'Images', 'doruva-blocks' ); ?></a>
				</nav>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<div class="doruva-blocks-pindex__table-wrap"<?php echo 'table' === $doruva_blocks_view ? '' : ' hidden'; ?>>
		<table class="doruva-blocks-pindex__table">
			<?php if ( ! empty( $attributes['caption'] ) ) : ?>
				<caption class="doruva-blocks-pindex__caption"><?php echo esc_html( $attributes['caption'] ); ?></caption>
			<?php endif; ?>
			<thead>
				<tr>
					<th scope="col" class="is-year"><?php esc_html_e( 'Year', 'doruva-blocks' ); ?></th>
					<th scope="col" class="is-title"><?php esc_html_e( 'Project', 'doruva-blocks' ); ?></th>
					<th scope="col" class="is-place"><?php esc_html_e( 'Location', 'doruva-blocks' ); ?></th>
					<th scope="col" class="is-type"><?php esc_html_e( 'Typology', 'doruva-blocks' ); ?></th>
					<th scope="col" class="is-status"><?php esc_html_e( 'Status', 'doruva-blocks' ); ?></th>
					<th scope="col" class="is-area"><?php esc_html_e( 'Area (m²)', 'doruva-blocks' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
					$doruva_blocks_match = ! $doruva_blocks_cur || $doruva_blocks_item['_term'] === $doruva_blocks_cur;
					$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
					$doruva_blocks_stage = isset( $doruva_blocks_stages[ $doruva_blocks_item['stage'] ?? '' ] ) ? $doruva_blocks_item['stage'] : 'built';
					$doruva_blocks_stat  = '' !== trim( (string) ( $doruva_blocks_item['status'] ?? '' ) ) ? $doruva_blocks_item['status'] : $doruva_blocks_stages[ $doruva_blocks_stage ];
					$doruva_blocks_thumb = doruva_blocks_image(
						(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
						'medium_large',
						array(
							'class' => 'doruva-blocks-pindex__peek',
							'sizes' => '22vw',
							'alt'   => '',
						)
					);
					$doruva_blocks_a     = (float) ( $doruva_blocks_item['area'] ?? 0 );
					?>
					<tr data-term="<?php echo esc_attr( $doruva_blocks_item['_term'] ); ?>"<?php echo $doruva_blocks_url ? ' class="has-link"' : ''; ?><?php echo $doruva_blocks_match ? '' : ' hidden'; ?>>
						<td class="is-year"><?php echo esc_html( $doruva_blocks_item['year'] ?? '' ); ?></td>
						<th scope="row" class="is-title">
							<?php if ( $doruva_blocks_url ) : ?>
								<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></a>
							<?php else : ?>
								<?php echo esc_html( $doruva_blocks_item['title'] ); ?>
							<?php endif; ?>
							<?php echo $doruva_blocks_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
						</th>
						<td class="is-place"><?php echo esc_html( $doruva_blocks_item['location'] ?? '' ); ?></td>
						<td class="is-type"><?php echo esc_html( $doruva_blocks_item['typology'] ?? '' ); ?></td>
						<td class="is-status"><span class="doruva-blocks-pindex__stage stage-<?php echo esc_attr( $doruva_blocks_stage ); ?>" aria-hidden="true"></span><?php echo esc_html( $doruva_blocks_stat ); ?></td>
						<td class="is-area"><?php echo $doruva_blocks_a > 0 ? esc_html( number_format_i18n( $doruva_blocks_a ) ) : '—'; ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
			<?php if ( ! empty( $attributes['showTotal'] ) ) : ?>
				<tfoot>
					<tr>
						<td colspan="5" class="doruva-blocks-pindex__count" aria-live="polite" data-one="<?php /* translators: %d: number of projects shown. */ echo esc_attr( _n( '%d project', '%d projects', 1, 'doruva-blocks' ) ); ?>" data-many="<?php /* translators: %d: number of projects shown. */ echo esc_attr( _n( '%d project', '%d projects', 2, 'doruva-blocks' ) ); ?>">
							<?php
							/* translators: %d: number of projects shown. */
							echo esc_html( sprintf( _n( '%d project', '%d projects', $doruva_blocks_shown, 'doruva-blocks' ), $doruva_blocks_shown ) );
							?>
						</td>
						<td class="is-area doruva-blocks-pindex__sum"><?php echo esc_html( number_format_i18n( $doruva_blocks_area ) ); ?></td>
					</tr>
				</tfoot>
			<?php endif; ?>
		</table>
	</div>

	<?php if ( $doruva_blocks_switch || 'grid' === $doruva_blocks_view ) : ?>
		<ul class="doruva-blocks-pindex__grid" role="list"<?php echo 'grid' === $doruva_blocks_view ? '' : ' hidden'; ?>>
			<?php
			foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
				$doruva_blocks_match = ! $doruva_blocks_cur || $doruva_blocks_item['_term'] === $doruva_blocks_cur;
				$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
				$doruva_blocks_img   = doruva_blocks_image(
					(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
					'large',
					array(
						'class' => 'doruva-blocks-pindex__img',
						'sizes' => '(min-width: 782px) 33vw, 100vw',
					)
				);
				?>
				<li class="doruva-blocks-pindex__card" data-term="<?php echo esc_attr( $doruva_blocks_item['_term'] ); ?>"<?php echo $doruva_blocks_match ? '' : ' hidden'; ?>>
					<?php echo $doruva_blocks_url ? '<a class="doruva-blocks-pindex__cardlink" href="' . esc_url( $doruva_blocks_url ) . '">' : '<div class="doruva-blocks-pindex__cardlink">'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url(). ?>
						<span class="doruva-blocks-pindex__frame">
							<?php
							if ( $doruva_blocks_img ) {
								echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image().
							} else {
								echo '<span class="doruva-blocks-pindex__blank" aria-hidden="true"></span>';
							}
							?>
						</span>
						<span class="doruva-blocks-pindex__name"><?php echo esc_html( $doruva_blocks_item['title'] ); ?></span>
						<span class="doruva-blocks-pindex__meta"><?php echo esc_html( implode( ' · ', array_filter( array( (string) ( $doruva_blocks_item['location'] ?? '' ), (string) ( $doruva_blocks_item['typology'] ?? '' ), (string) ( $doruva_blocks_item['year'] ?? '' ) ) ) ) ); ?></span>
					<?php echo $doruva_blocks_url ? '</a>' : '</div>'; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<p class="doruva-blocks-pindex__empty"<?php echo $doruva_blocks_shown ? ' hidden' : ''; ?>><?php esc_html_e( 'No project of this typology yet.', 'doruva-blocks' ); ?> <a href="?"><?php esc_html_e( 'Show all projects', 'doruva-blocks' ); ?></a></p>
</div>
