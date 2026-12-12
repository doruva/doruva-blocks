<?php
/**
 * Stockists: the brand's own showroom and the shops that carry the collection,
 * grouped by city. A row of city buttons filters the list (added hidden and
 * revealed by the view script, so every shop is listed without JavaScript).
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add shops in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_groups = array();
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_city = trim( (string) ( $doruva_blocks_item['city'] ?? '' ) );
	$doruva_blocks_city = '' !== $doruva_blocks_city ? $doruva_blocks_city : __( 'Other', 'doruva-blocks' );
	$doruva_blocks_groups[ $doruva_blocks_city ][] = $doruva_blocks_item;
}
$doruva_blocks_kinds = array(
	'own'         => __( 'Own showroom', 'doruva-blocks' ),
	'stockist'    => __( 'Stockist', 'doruva-blocks' ),
	'appointment' => __( 'By appointment', 'doruva-blocks' ),
	'online'      => __( 'Online', 'doruva-blocks' ),
);
$doruva_blocks_map     = trim( (string) ( $attributes['mapText'] ?? '' ) );
$doruva_blocks_map     = $doruva_blocks_map ? $doruva_blocks_map : __( 'Map', 'doruva-blocks' );
$doruva_blocks_label   = trim( (string) ( $attributes['label'] ?? '' ) );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-stockists' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['filter'] ) && count( $doruva_blocks_groups ) > 1 ) : ?>
		<div class="doruva-blocks-stockists__filter" role="group" aria-label="<?php echo esc_attr( $doruva_blocks_label ? $doruva_blocks_label : __( 'Filter by city', 'doruva-blocks' ) ); ?>" hidden>
			<button type="button" data-city="" aria-pressed="true"><?php esc_html_e( 'All', 'doruva-blocks' ); ?> <span><?php echo esc_html( count( $doruva_blocks_items ) ); ?></span></button>
			<?php foreach ( $doruva_blocks_groups as $doruva_blocks_city => $doruva_blocks_list ) : ?>
				<button type="button" data-city="<?php echo esc_attr( sanitize_title( $doruva_blocks_city ) ); ?>" aria-pressed="false"><?php echo esc_html( $doruva_blocks_city ); ?> <span><?php echo esc_html( count( $doruva_blocks_list ) ); ?></span></button>
			<?php endforeach; ?>
		</div>
		<p class="doruva-blocks-stockists__status doruva-blocks-sr" aria-live="polite"></p>
	<?php endif; ?>
	<?php foreach ( $doruva_blocks_groups as $doruva_blocks_city => $doruva_blocks_list ) : ?>
		<section class="doruva-blocks-stockists__city" data-city="<?php echo esc_attr( sanitize_title( $doruva_blocks_city ) ); ?>">
			<p class="doruva-blocks-stockists__cityname"><span><?php echo esc_html( $doruva_blocks_city ); ?></span> <span class="doruva-blocks-stockists__n"><?php echo esc_html( sprintf( '%02d', count( $doruva_blocks_list ) ) ); ?></span></p>
			<ul class="doruva-blocks-stockists__list" role="list">
				<?php
				foreach ( $doruva_blocks_list as $doruva_blocks_s ) :
					$doruva_blocks_kind = isset( $doruva_blocks_kinds[ $doruva_blocks_s['kind'] ?? '' ] ) ? $doruva_blocks_s['kind'] : 'stockist';
					$doruva_blocks_tel  = doruva_blocks_phone_digits( (string) ( $doruva_blocks_s['phone'] ?? '' ) );
					?>
					<li class="doruva-blocks-stockist is-<?php echo esc_attr( $doruva_blocks_kind ); ?>">
						<p class="doruva-blocks-stockist__kind"><?php echo esc_html( $doruva_blocks_kinds[ $doruva_blocks_kind ] ); ?></p>
						<p class="doruva-blocks-stockist__name"><?php echo doruva_blocks_link( $doruva_blocks_s['name'], $doruva_blocks_s['url'] ?? '', 'doruva-blocks-stockist__link' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the helper. ?></p>
						<?php if ( ! empty( $doruva_blocks_s['address'] ) ) : ?>
							<p class="doruva-blocks-stockist__address"><?php echo doruva_blocks_text( $doruva_blocks_s['address'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_s['carries'] ) ) : ?>
							<p class="doruva-blocks-stockist__carries"><?php echo doruva_blocks_text( $doruva_blocks_s['carries'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<p class="doruva-blocks-stockist__meta">
							<?php if ( ! empty( $doruva_blocks_s['hours'] ) ) : ?>
								<span><?php echo esc_html( $doruva_blocks_s['hours'] ); ?></span>
							<?php endif; ?>
							<?php if ( $doruva_blocks_tel ) : ?>
								<a href="<?php echo esc_url( 'tel:' . $doruva_blocks_tel ); ?>"><?php echo esc_html( $doruva_blocks_s['phone'] ); ?></a>
							<?php endif; ?>
							<?php if ( ! empty( $doruva_blocks_s['mapUrl'] ) ) : ?>
								<a href="<?php echo esc_url( $doruva_blocks_s['mapUrl'] ); ?>"><?php echo esc_html( $doruva_blocks_map ); ?><span class="doruva-blocks-sr"> <?php echo esc_html( sprintf( '(%s)', $doruva_blocks_s['name'] ) ); ?></span></a>
							<?php endif; ?>
						</p>
					</li>
				<?php endforeach; ?>
			</ul>
		</section>
	<?php endforeach; ?>
</div>
