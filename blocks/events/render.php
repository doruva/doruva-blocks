<?php
/**
 * Events: upcoming dated events (tasting nights, workshops) as a list or as
 * cards, sorted by date. Past dates are left out unless "show past" is on, so
 * the list never advertises an evening that is over. Optionally prints Event
 * structured data for the events shown.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_today = wp_date( 'Y-m-d' );
$doruva_blocks_past  = ! empty( $attributes['showPast'] );
$doruva_blocks_items = array();
foreach ( (array) ( $attributes['items'] ?? array() ) as $doruva_blocks_item ) {
	if ( ! is_array( $doruva_blocks_item ) || empty( $doruva_blocks_item['title'] ) || empty( $doruva_blocks_item['date'] ) || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $doruva_blocks_item['date'] ) ) {
		continue;
	}
	if ( ! $doruva_blocks_past && $doruva_blocks_item['date'] < $doruva_blocks_today ) {
		continue;
	}
	$doruva_blocks_items[] = $doruva_blocks_item;
}
usort(
	$doruva_blocks_items,
	static function ( $a, $b ) {
		return strcmp( $a['date'] . ( $a['time'] ?? '' ), $b['date'] . ( $b['time'] ?? '' ) );
	}
);
$doruva_blocks_limit = (int) ( $attributes['limit'] ?? 0 );
if ( $doruva_blocks_limit > 0 ) {
	$doruva_blocks_items = array_slice( $doruva_blocks_items, 0, $doruva_blocks_limit );
}

$doruva_blocks_layout  = 'cards' === ( $attributes['layout'] ?? 'list' ) ? 'cards' : 'list';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-events is-' . $doruva_blocks_layout ) );

if ( ! $doruva_blocks_items ) {
	$doruva_blocks_empty = ! empty( $attributes['empty'] ) ? $attributes['empty'] : '';
	if ( $doruva_blocks_empty ) {
		echo '<div ' . $doruva_blocks_wrapper . '><p class="doruva-blocks-events__empty">' . doruva_blocks_text( $doruva_blocks_empty ) . '</p></div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes() and wp_kses().
	} elseif ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add upcoming events in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_status = array(
	'available' => array( __( 'Seats available', 'doruva-blocks' ), 'https://schema.org/InStock' ),
	'few'       => array( __( 'Last seats', 'doruva-blocks' ), 'https://schema.org/LimitedAvailability' ),
	'soldout'   => array( __( 'Sold out', 'doruva-blocks' ), 'https://schema.org/SoldOut' ),
);
$doruva_blocks_currency = strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) ( $attributes['currency'] ?? 'TRY' ) ) );
$doruva_blocks_currency = $doruva_blocks_currency ? $doruva_blocks_currency : 'TRY';
$doruva_blocks_tz       = wp_timezone();
$doruva_blocks_nodes    = array();
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ol class="doruva-blocks-events__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_time  = preg_match( '/^\d{1,2}[:.]\d{2}$/', (string) ( $doruva_blocks_item['time'] ?? '' ) ) ? str_replace( '.', ':', $doruva_blocks_item['time'] ) : '';
			$doruva_blocks_dt    = date_create_immutable( $doruva_blocks_item['date'] . ' ' . ( $doruva_blocks_time ? $doruva_blocks_time : '00:00' ), $doruva_blocks_tz );
			if ( ! $doruva_blocks_dt ) {
				continue;
			}
			$doruva_blocks_ts    = $doruva_blocks_dt->getTimestamp();
			$doruva_blocks_state = isset( $doruva_blocks_status[ $doruva_blocks_item['status'] ?? '' ] ) ? $doruva_blocks_item['status'] : 'available';
			$doruva_blocks_is_past = $doruva_blocks_item['date'] < $doruva_blocks_today;
			$doruva_blocks_url   = (string) ( $doruva_blocks_item['url'] ?? '' );
			$doruva_blocks_img   = ! empty( $doruva_blocks_item['mediaId'] ) ? doruva_blocks_image( $doruva_blocks_item['mediaId'], 'large', array( 'class' => 'doruva-blocks-events__img', 'sizes' => '(min-width: 1024px) 30vw, 100vw' ) ) : '';
			?>
			<li class="doruva-blocks-events__item is-<?php echo esc_attr( $doruva_blocks_state ); ?><?php echo $doruva_blocks_is_past ? ' is-past' : ''; ?><?php echo $doruva_blocks_img ? ' has-image' : ''; ?>">
				<?php if ( $doruva_blocks_img && 'cards' === $doruva_blocks_layout ) : ?>
					<div class="doruva-blocks-events__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></div>
				<?php endif; ?>
				<time class="doruva-blocks-events__date" datetime="<?php echo esc_attr( $doruva_blocks_dt->format( $doruva_blocks_time ? 'c' : 'Y-m-d' ) ); ?>">
					<span class="doruva-blocks-events__day"><?php echo esc_html( wp_date( 'j', $doruva_blocks_ts ) ); ?></span>
					<span class="doruva-blocks-events__month"><?php echo esc_html( wp_date( 'F', $doruva_blocks_ts ) ); ?></span>
					<span class="doruva-blocks-events__weekday"><?php echo esc_html( wp_date( 'l', $doruva_blocks_ts ) . ( $doruva_blocks_time ? ' · ' . $doruva_blocks_time : '' ) ); ?></span>
				</time>
				<div class="doruva-blocks-events__body">
					<?php if ( ! empty( $doruva_blocks_item['kind'] ) ) : ?>
						<p class="doruva-blocks-events__kind"><?php echo esc_html( $doruva_blocks_item['kind'] ); ?></p>
					<?php endif; ?>
					<h3 class="doruva-blocks-events__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
					<?php if ( ! empty( $doruva_blocks_item['text'] ) ) : ?>
						<p class="doruva-blocks-events__text"><?php echo doruva_blocks_text( $doruva_blocks_item['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<p class="doruva-blocks-events__meta">
						<?php if ( ! empty( $doruva_blocks_item['price'] ) ) : ?>
							<span class="doruva-blocks-events__price"><?php echo esc_html( $doruva_blocks_item['price'] ); ?></span>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_item['seats'] ) ) : ?>
							<span class="doruva-blocks-events__seats"><?php echo esc_html( $doruva_blocks_item['seats'] ); ?></span>
						<?php endif; ?>
						<span class="doruva-blocks-events__state"><?php echo esc_html( $doruva_blocks_is_past ? __( 'Past event', 'doruva-blocks' ) : $doruva_blocks_status[ $doruva_blocks_state ][0] ); ?></span>
					</p>
				</div>
				<?php if ( $doruva_blocks_url && ! $doruva_blocks_is_past && 'soldout' !== $doruva_blocks_state ) : ?>
					<a class="doruva-blocks-events__link" href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( ! empty( $doruva_blocks_item['linkText'] ) ? $doruva_blocks_item['linkText'] : __( 'Reserve a seat', 'doruva-blocks' ) ); ?><span class="screen-reader-text">: <?php echo esc_html( wp_strip_all_tags( $doruva_blocks_item['title'] ) ); ?></span><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
				<?php endif; ?>
			</li>
			<?php
			if ( ! empty( $attributes['schema'] ) && ! $doruva_blocks_is_past ) {
				$doruva_blocks_node = array(
					'@type'               => 'Event',
					'name'                => wp_strip_all_tags( $doruva_blocks_item['title'] ),
					'startDate'           => $doruva_blocks_dt->format( $doruva_blocks_time ? 'c' : 'Y-m-d' ),
					'eventStatus'         => 'https://schema.org/EventScheduled',
					'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
				);
				if ( ! empty( $doruva_blocks_item['duration'] ) && $doruva_blocks_time ) {
					$doruva_blocks_node['endDate'] = $doruva_blocks_dt->modify( '+' . absint( $doruva_blocks_item['duration'] ) . ' minutes' )->format( 'c' );
				}
				if ( ! empty( $doruva_blocks_item['text'] ) ) {
					$doruva_blocks_node['description'] = wp_strip_all_tags( $doruva_blocks_item['text'] );
				}
				if ( ! empty( $doruva_blocks_item['mediaId'] ) ) {
					$doruva_blocks_src = wp_get_attachment_image_url( absint( $doruva_blocks_item['mediaId'] ), 'large' );
					if ( $doruva_blocks_src ) {
						$doruva_blocks_node['image'] = $doruva_blocks_src;
					}
				}
				if ( ! empty( $attributes['locationName'] ) ) {
					$doruva_blocks_node['location'] = array(
						'@type' => 'Place',
						'name'  => wp_strip_all_tags( $attributes['locationName'] ),
					);
					if ( ! empty( $attributes['locationAddress'] ) ) {
						$doruva_blocks_node['location']['address'] = wp_strip_all_tags( $attributes['locationAddress'] );
					}
				}
				if ( ! empty( $attributes['organizer'] ) ) {
					$doruva_blocks_node['organizer'] = array(
						'@type' => 'Organization',
						'name'  => wp_strip_all_tags( $attributes['organizer'] ),
						'url'   => home_url( '/' ),
					);
				}
				$doruva_blocks_price = preg_replace( '/[^\d]/', '', (string) ( $doruva_blocks_item['price'] ?? '' ) );
				if ( '' !== $doruva_blocks_price ) {
					$doruva_blocks_node['offers'] = array(
						'@type'         => 'Offer',
						'price'         => $doruva_blocks_price,
						'priceCurrency' => $doruva_blocks_currency,
						'availability'  => $doruva_blocks_status[ $doruva_blocks_state ][1],
						'url'           => $doruva_blocks_url ? $doruva_blocks_url : get_permalink(),
						'validFrom'     => wp_date( 'Y-m-d', $doruva_blocks_ts - 60 * DAY_IN_SECONDS ),
					);
				}
				$doruva_blocks_nodes[] = $doruva_blocks_node;
			}
		endforeach;
		?>
	</ol>
	<?php
	if ( $doruva_blocks_nodes && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) {
		/**
		 * Filters the Event structured data printed by the Events block.
		 *
		 * @param array $doruva_blocks_nodes Event nodes.
		 * @param array $attributes          Block attributes.
		 */
		$doruva_blocks_nodes = apply_filters( 'doruva_blocks_events_schema', $doruva_blocks_nodes, $attributes );
		if ( $doruva_blocks_nodes ) {
			echo '<script type="application/ld+json">' . wp_json_encode(
				array(
					'@context' => 'https://schema.org',
					'@graph'   => array_values( $doruva_blocks_nodes ),
				),
				JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
			) . '</script>';
		}
	}
	?>
</div>
