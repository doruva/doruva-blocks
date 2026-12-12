<?php
/**
 * Changelog: releases as a dated list with tagged changes. One change per line
 * in the form "new | text", "improved | text" or "fixed | text".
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
			return is_array( $item ) && ! empty( $item['version'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add releases in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_limit = (int) ( $attributes['limit'] ?? 0 );
if ( $doruva_blocks_limit > 0 ) {
	$doruva_blocks_items = array_slice( $doruva_blocks_items, 0, $doruva_blocks_limit );
}
$doruva_blocks_types   = array(
	'new'      => __( 'New', 'doruva-blocks' ),
	'improved' => __( 'Improved', 'doruva-blocks' ),
	'fixed'    => __( 'Fixed', 'doruva-blocks' ),
	'security' => __( 'Security', 'doruva-blocks' ),
);
$doruva_blocks_alias   = array(
	'yeni'        => 'new',
	'iyileştirme' => 'improved',
	'düzeltme'    => 'fixed',
	'güvenlik'    => 'security',
);
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-changelog' . ( $doruva_blocks_limit > 0 ? ' is-compact' : '' ) ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ol class="doruva-blocks-changelog__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_ts      = ! empty( $doruva_blocks_item['date'] ) ? strtotime( $doruva_blocks_item['date'] . ' 12:00:00' ) : false;
			$doruva_blocks_anchor  = 'v-' . sanitize_title( str_replace( '.', '-', $doruva_blocks_item['version'] ) );
			$doruva_blocks_changes = array();
			foreach ( doruva_blocks_lines( $doruva_blocks_item['changes'] ?? '' ) as $doruva_blocks_line ) {
				$doruva_blocks_parts = array_map( 'trim', explode( '|', $doruva_blocks_line, 2 ) );
				$doruva_blocks_type  = 'new';
				$doruva_blocks_text  = $doruva_blocks_line;
				if ( 2 === count( $doruva_blocks_parts ) ) {
					$doruva_blocks_key  = function_exists( 'mb_strtolower' ) ? mb_strtolower( $doruva_blocks_parts[0] ) : strtolower( $doruva_blocks_parts[0] );
					$doruva_blocks_key  = $doruva_blocks_alias[ $doruva_blocks_key ] ?? $doruva_blocks_key;
					$doruva_blocks_type = isset( $doruva_blocks_types[ $doruva_blocks_key ] ) ? $doruva_blocks_key : 'new';
					$doruva_blocks_text = $doruva_blocks_parts[1];
				}
				$doruva_blocks_changes[] = array( $doruva_blocks_type, $doruva_blocks_text );
			}
			?>
			<li class="doruva-blocks-changelog__release" id="<?php echo esc_attr( $doruva_blocks_anchor ); ?>">
				<div class="doruva-blocks-changelog__meta">
					<p class="doruva-blocks-changelog__version"><a href="#<?php echo esc_attr( $doruva_blocks_anchor ); ?>"><?php echo esc_html( $doruva_blocks_item['version'] ); ?></a></p>
					<?php if ( $doruva_blocks_ts ) : ?>
						<p class="doruva-blocks-changelog__date"><time datetime="<?php echo esc_attr( gmdate( 'Y-m-d', $doruva_blocks_ts ) ); ?>"><?php echo esc_html( wp_date( get_option( 'date_format' ), $doruva_blocks_ts ) ); ?></time></p>
					<?php endif; ?>
				</div>
				<div class="doruva-blocks-changelog__body">
					<?php if ( ! empty( $doruva_blocks_item['title'] ) ) : ?>
						<h3 class="doruva-blocks-changelog__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h3>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_item['summary'] ) ) : ?>
						<p class="doruva-blocks-changelog__summary"><?php echo doruva_blocks_text( $doruva_blocks_item['summary'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
					<?php endif; ?>
					<?php if ( $doruva_blocks_changes ) : ?>
						<ul class="doruva-blocks-changelog__changes">
							<?php foreach ( $doruva_blocks_changes as $doruva_blocks_change ) : ?>
								<li class="is-<?php echo esc_attr( $doruva_blocks_change[0] ); ?>"><span class="doruva-blocks-changelog__tag"><?php echo esc_html( $doruva_blocks_types[ $doruva_blocks_change[0] ] ); ?></span> <span><?php echo doruva_blocks_text( $doruva_blocks_change[1] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ol>
	<?php
	if ( ! empty( $attributes['linkText'] ) && ! empty( $attributes['linkUrl'] ) ) {
		printf(
			'<p class="doruva-blocks-changelog__all"><a class="doruva-blocks-more" href="%1$s">%2$s%3$s</a></p>',
			esc_url( $attributes['linkUrl'] ),
			esc_html( $attributes['linkText'] ),
			doruva_blocks_arrow() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG.
		);
	}
	?>
</div>
