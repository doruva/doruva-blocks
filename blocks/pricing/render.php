<?php
/**
 * Engagement models / pricing. With the switch enabled, the second price set
 * is shown by the view script; without JavaScript the first set is shown.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_plans = array_values(
	array_filter(
		(array) ( $attributes['plans'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_plans ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add plans in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_toggle  = ! empty( $attributes['toggle'] ) && ! empty( $attributes['labelA'] ) && ! empty( $attributes['labelB'] );
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-plans-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-plans cols-' . min( 4, count( $doruva_blocks_plans ) ) ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-plans>
	<?php if ( $doruva_blocks_toggle ) : ?>
		<div class="doruva-blocks-plans__switch" role="radiogroup" aria-label="<?php esc_attr_e( 'Price set', 'doruva-blocks' ); ?>" hidden>
			<button type="button" role="radio" aria-checked="true" data-set="a"><?php echo esc_html( $attributes['labelA'] ); ?></button>
			<button type="button" role="radio" aria-checked="false" data-set="b"><?php echo esc_html( $attributes['labelB'] ); ?></button>
		</div>
	<?php endif; ?>
	<ul class="doruva-blocks-plans__list" role="list">
		<?php
		foreach ( $doruva_blocks_plans as $doruva_blocks_i => $doruva_blocks_plan ) :
			$doruva_blocks_features = doruva_blocks_lines( $doruva_blocks_plan['features'] ?? '' );
			$doruva_blocks_featured = ! empty( $doruva_blocks_plan['featured'] );
			?>
			<li class="doruva-blocks-plan<?php echo $doruva_blocks_featured ? ' is-featured' : ''; ?>">
				<?php if ( ! empty( $doruva_blocks_plan['badge'] ) ) : ?>
					<p class="doruva-blocks-plan__badge"><?php echo esc_html( $doruva_blocks_plan['badge'] ); ?></p>
				<?php endif; ?>
				<h3 class="doruva-blocks-plan__name" id="<?php echo esc_attr( $doruva_blocks_uid . '-' . $doruva_blocks_i ); ?>"><?php echo esc_html( $doruva_blocks_plan['name'] ); ?></h3>
				<?php if ( ! empty( $doruva_blocks_plan['description'] ) ) : ?>
					<p class="doruva-blocks-plan__desc"><?php echo doruva_blocks_text( $doruva_blocks_plan['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<p class="doruva-blocks-plan__price">
					<span class="doruva-blocks-plan__amount" data-set="a"><?php echo esc_html( $doruva_blocks_plan['price'] ?? '' ); ?></span>
					<?php if ( $doruva_blocks_toggle ) : ?>
						<span class="doruva-blocks-plan__amount" data-set="b" hidden><?php echo esc_html( $doruva_blocks_plan['priceAlt'] ?? '' ); ?></span>
					<?php endif; ?>
					<span class="doruva-blocks-plan__period" data-set="a"><?php echo esc_html( $doruva_blocks_plan['period'] ?? '' ); ?></span>
					<?php if ( $doruva_blocks_toggle ) : ?>
						<span class="doruva-blocks-plan__period" data-set="b" hidden><?php echo esc_html( $doruva_blocks_plan['periodAlt'] ?? '' ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( $doruva_blocks_features ) : ?>
					<ul class="doruva-blocks-plan__features">
						<?php foreach ( $doruva_blocks_features as $doruva_blocks_feature ) : ?>
							<li><?php echo doruva_blocks_text( $doruva_blocks_feature ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_plan['ctaText'] ) && ! empty( $doruva_blocks_plan['ctaUrl'] ) ) : ?>
					<a class="doruva-blocks-plan__cta" href="<?php echo esc_url( $doruva_blocks_plan['ctaUrl'] ); ?>" aria-describedby="<?php echo esc_attr( $doruva_blocks_uid . '-' . $doruva_blocks_i ); ?>"><?php echo esc_html( $doruva_blocks_plan['ctaText'] ); ?><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
