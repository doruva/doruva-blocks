<?php
/**
 * Work grid: case studies as a mosaic or an index list, with discipline filters.
 *
 * The filters are ordinary links (?discipline=…). Without JavaScript the server
 * renders the filtered list; the view script filters in place, keeps the address
 * bar in sync and adds a pointer-following label on fine pointers. The second
 * frame shows on hover and on keyboard focus; with reduced motion it simply
 * swaps without a transition.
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add case studies in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_terms = array();
foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) {
	$doruva_blocks_slugs = array();
	foreach ( array_filter( array_map( 'trim', explode( ',', (string) ( $doruva_blocks_item['disciplines'] ?? '' ) ) ) ) as $doruva_blocks_name ) {
		$doruva_blocks_slug = sanitize_title( $doruva_blocks_name );
		if ( $doruva_blocks_slug ) {
			$doruva_blocks_terms[ $doruva_blocks_slug ] = $doruva_blocks_name;
			$doruva_blocks_slugs[ $doruva_blocks_slug ] = $doruva_blocks_name;
		}
	}
	$doruva_blocks_items[ $doruva_blocks_i ]['_terms'] = $doruva_blocks_slugs;
}

// Read-only filter state from the address; matched against the known slugs only.
// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Public, read-only filtering of displayed content.
$doruva_blocks_cur = isset( $_GET['discipline'] ) ? sanitize_title( wp_unslash( $_GET['discipline'] ) ) : '';
// phpcs:enable
if ( ! isset( $doruva_blocks_terms[ $doruva_blocks_cur ] ) ) {
	$doruva_blocks_cur = '';
}

$doruva_blocks_layout  = 'index' === ( $attributes['layout'] ?? 'mosaic' ) ? 'index' : 'mosaic';
$doruva_blocks_filters = ! empty( $attributes['showFilters'] ) && count( $doruva_blocks_terms ) > 1;
$doruva_blocks_all     = '' !== (string) ( $attributes['allLabel'] ?? '' ) ? $attributes['allLabel'] : __( 'All work', 'doruva-blocks' );
$doruva_blocks_cursor  = '' !== (string) ( $attributes['cursorLabel'] ?? '' ) ? $attributes['cursorLabel'] : __( 'View', 'doruva-blocks' );
$doruva_blocks_hl      = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 3 ) ) );
$doruva_blocks_shown   = 0;
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	if ( ! $doruva_blocks_cur || isset( $doruva_blocks_item['_terms'][ $doruva_blocks_cur ] ) ) {
		++$doruva_blocks_shown;
	}
}

$doruva_blocks_wrapper = get_block_wrapper_attributes(
	array(
		'class'                   => 'doruva-blocks-work is-' . $doruva_blocks_layout,
		'data-doruva-blocks-work' => $doruva_blocks_cur,
		'data-cursor'             => $doruva_blocks_cursor,
	)
);
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_filters ) : ?>
		<nav class="doruva-blocks-work__filters" aria-label="<?php echo esc_attr( ! empty( $attributes['filterLabel'] ) ? $attributes['filterLabel'] : __( 'Filter by discipline', 'doruva-blocks' ) ); ?>">
			<ul class="doruva-blocks-work__chips">
				<li><a class="doruva-blocks-work__chip" data-value="" href="?"<?php echo '' === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_all ); ?> <sup><?php echo esc_html( number_format_i18n( count( $doruva_blocks_items ) ) ); ?></sup></a></li>
				<?php
				foreach ( $doruva_blocks_terms as $doruva_blocks_slug => $doruva_blocks_name ) :
					$doruva_blocks_n = 0;
					foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
						$doruva_blocks_n += isset( $doruva_blocks_item['_terms'][ $doruva_blocks_slug ] ) ? 1 : 0;
					}
					?>
					<li><a class="doruva-blocks-work__chip" data-value="<?php echo esc_attr( $doruva_blocks_slug ); ?>" href="<?php echo esc_attr( '?discipline=' . rawurlencode( $doruva_blocks_slug ) ); ?>"<?php echo $doruva_blocks_slug === $doruva_blocks_cur ? ' aria-current="true"' : ''; ?>><?php echo esc_html( $doruva_blocks_name ); ?> <sup><?php echo esc_html( number_format_i18n( $doruva_blocks_n ) ); ?></sup></a></li>
				<?php endforeach; ?>
			</ul>
			<p class="doruva-blocks-work__count" aria-live="polite" data-one="<?php /* translators: %d: number of case studies shown. */ echo esc_attr( _n( '%d project', '%d projects', 1, 'doruva-blocks' ) ); ?>" data-many="<?php /* translators: %d: number of case studies shown. */ echo esc_attr( _n( '%d project', '%d projects', 2, 'doruva-blocks' ) ); ?>">
				<?php
				/* translators: %d: number of case studies shown. */
				echo esc_html( sprintf( _n( '%d project', '%d projects', $doruva_blocks_shown, 'doruva-blocks' ), $doruva_blocks_shown ) );
				?>
			</p>
		</nav>
	<?php endif; ?>
	<ul class="doruva-blocks-work__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_n => $doruva_blocks_item ) :
			$doruva_blocks_match = ! $doruva_blocks_cur || isset( $doruva_blocks_item['_terms'][ $doruva_blocks_cur ] );
			$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_size  = in_array( $doruva_blocks_item['size'] ?? '', array( 'wide', 'tall', 'full' ), true ) ? $doruva_blocks_item['size'] : 'normal';
			$doruva_blocks_sizes = 'mosaic' === $doruva_blocks_layout ? ( 'full' === $doruva_blocks_size ? '(min-width: 782px) 90vw, 100vw' : ( 'wide' === $doruva_blocks_size ? '(min-width: 782px) 62vw, 100vw' : '(min-width: 782px) 34vw, 100vw' ) ) : '(min-width: 782px) 26vw, 60vw';
			$doruva_blocks_img   = doruva_blocks_image(
				(int) ( $doruva_blocks_item['mediaId'] ?? 0 ),
				'large',
				array(
					'class' => 'doruva-blocks-work__img',
					'sizes' => $doruva_blocks_sizes,
				)
			);
			$doruva_blocks_alt   = doruva_blocks_image(
				(int) ( $doruva_blocks_item['hoverMediaId'] ?? 0 ),
				'large',
				array(
					'class' => 'doruva-blocks-work__img is-alt',
					'sizes' => $doruva_blocks_sizes,
					'alt'   => '',
				)
			);
			$doruva_blocks_tag   = $doruva_blocks_url ? 'a' : 'div';
			$doruva_blocks_open  = $doruva_blocks_url ? '<a class="doruva-blocks-work__card" href="' . esc_url( $doruva_blocks_url ) . '">' : '<div class="doruva-blocks-work__card">';
			?>
			<li class="doruva-blocks-work__item size-<?php echo esc_attr( $doruva_blocks_size ); ?><?php echo $doruva_blocks_alt ? ' has-alt' : ''; ?><?php echo $doruva_blocks_url ? ' has-link' : ''; ?>" data-terms="<?php echo esc_attr( implode( ' ', array_keys( $doruva_blocks_item['_terms'] ) ) ); ?>"<?php echo $doruva_blocks_match ? '' : ' hidden'; ?>>
				<?php echo $doruva_blocks_open; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from esc_url(). ?>
					<?php if ( 'index' === $doruva_blocks_layout ) : ?>
						<span class="doruva-blocks-work__num" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $doruva_blocks_n + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></span>
					<?php endif; ?>
					<?php if ( $doruva_blocks_img ) : ?>
						<div class="doruva-blocks-work__media">
							<?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
							<?php echo $doruva_blocks_alt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?>
						</div>
					<?php endif; ?>
					<div class="doruva-blocks-work__body">
						<?php if ( ! empty( $doruva_blocks_item['client'] ) ) : ?>
							<span class="doruva-blocks-work__client"><?php echo esc_html( $doruva_blocks_item['client'] ); ?></span>
						<?php endif; ?>
						<?php
						printf(
							'<h%1$d class="doruva-blocks-work__title">%2$s</h%1$d>',
							(int) $doruva_blocks_hl,
							doruva_blocks_text( $doruva_blocks_item['title'] ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses().
						);
						?>
						<?php if ( ! empty( $doruva_blocks_item['summary'] ) && 'mosaic' === $doruva_blocks_layout ) : ?>
							<p class="doruva-blocks-work__summary"><?php echo doruva_blocks_text( $doruva_blocks_item['summary'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<span class="doruva-blocks-work__meta">
							<?php if ( $doruva_blocks_item['_terms'] ) : ?>
								<span class="doruva-blocks-work__terms"><?php echo esc_html( implode( ' / ', $doruva_blocks_item['_terms'] ) ); ?></span>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_item['year'] ) ) : ?>
								<span class="doruva-blocks-work__year"><?php echo esc_html( $doruva_blocks_item['year'] ); ?></span>
							<?php endif; ?>
						</span>
						<?php if ( ! empty( $doruva_blocks_item['metric'] ) ) : ?>
							<span class="doruva-blocks-work__metric"><strong><?php echo esc_html( $doruva_blocks_item['metric'] ); ?></strong> <?php echo esc_html( $doruva_blocks_item['metricLabel'] ?? '' ); ?></span>
						<?php endif; ?>
					</div>
					<?php if ( $doruva_blocks_url ) : ?>
						<span class="doruva-blocks-work__go" aria-hidden="true"><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></span>
					<?php endif; ?>
				<?php echo 'a' === $doruva_blocks_tag ? '</a>' : '</div>'; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<p class="doruva-blocks-work__empty"<?php echo $doruva_blocks_shown ? ' hidden' : ''; ?>><?php esc_html_e( 'No project in this discipline yet.', 'doruva-blocks' ); ?> <a href="?"><?php esc_html_e( 'Show all work', 'doruva-blocks' ); ?></a></p>
</div>
