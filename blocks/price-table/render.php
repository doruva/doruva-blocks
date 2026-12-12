<?php
/**
 * Price table with a monthly / yearly switch. The switch is two native radio
 * buttons and CSS: it works without JavaScript, and without CSS both prices
 * are simply listed.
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

$doruva_blocks_label_a = trim( (string) ( $attributes['labelA'] ?? '' ) );
$doruva_blocks_label_b = trim( (string) ( $attributes['labelB'] ?? '' ) );
$doruva_blocks_switch  = '' !== $doruva_blocks_label_a && '' !== $doruva_blocks_label_b;
$doruva_blocks_start   = ( 'b' === ( $attributes['start'] ?? 'a' ) && $doruva_blocks_switch ) ? 'b' : 'a';
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-ptable-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-ptable cols-' . min( 4, count( $doruva_blocks_plans ) ) . ( $doruva_blocks_switch ? ' has-switch' : '' ) ) );

/**
 * Prints one price set (amount, unit, note) of a plan.
 *
 * @param array  $plan Plan.
 * @param string $set  'a' or 'b'.
 * @param bool   $both Whether the plan has a second set.
 */
$doruva_blocks_price = static function ( $plan, $set, $both ) {
	$suffix = 'b' === $set ? 'Alt' : '';
	$amount = (string) ( $plan[ 'price' . $suffix ] ?? '' );
	if ( 'b' === $set && '' === $amount ) {
		$amount = (string) ( $plan['price'] ?? '' );
	}
	$unit = (string) ( $plan[ 'unit' . $suffix ] ?? '' );
	if ( '' === $unit ) {
		$unit = (string) ( $plan['unit'] ?? '' );
	}
	$note = (string) ( $plan[ 'note' . $suffix ] ?? '' );
	echo '<div class="doruva-blocks-ptable__price' . ( $both ? ' is-' . esc_attr( $set ) : '' ) . '">';
	echo '<p class="doruva-blocks-ptable__amount"><span class="doruva-blocks-ptable__num">' . esc_html( $amount ) . '</span>';
	if ( '' !== $unit ) {
		echo ' <span class="doruva-blocks-ptable__unit">' . esc_html( $unit ) . '</span>';
	}
	echo '</p>';
	if ( '' !== $note ) {
		echo '<p class="doruva-blocks-ptable__note">' . doruva_blocks_text( $note ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses().
	}
	echo '</div>';
};
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( $doruva_blocks_switch ) : ?>
		<input class="doruva-blocks-ptable__radio is-a" type="radio" name="<?php echo esc_attr( $doruva_blocks_uid ); ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-a' ); ?>" value="a"<?php checked( 'a', $doruva_blocks_start ); ?>>
		<input class="doruva-blocks-ptable__radio is-b" type="radio" name="<?php echo esc_attr( $doruva_blocks_uid ); ?>" id="<?php echo esc_attr( $doruva_blocks_uid . '-b' ); ?>" value="b"<?php checked( 'b', $doruva_blocks_start ); ?>>
		<div class="doruva-blocks-ptable__switch">
			<span class="doruva-blocks-sr"><?php esc_html_e( 'Billing period', 'doruva-blocks' ); ?></span>
			<label class="is-a" for="<?php echo esc_attr( $doruva_blocks_uid . '-a' ); ?>"><?php echo esc_html( $doruva_blocks_label_a ); ?></label>
			<label class="is-b" for="<?php echo esc_attr( $doruva_blocks_uid . '-b' ); ?>"><?php echo esc_html( $doruva_blocks_label_b ); ?>
				<?php if ( ! empty( $attributes['saving'] ) ) : ?>
					<span class="doruva-blocks-ptable__saving"><?php echo esc_html( $attributes['saving'] ); ?></span>
				<?php endif; ?>
			</label>
		</div>
	<?php endif; ?>
	<ul class="doruva-blocks-ptable__list" role="list">
		<?php
		foreach ( $doruva_blocks_plans as $doruva_blocks_i => $doruva_blocks_plan ) :
			$doruva_blocks_features = doruva_blocks_lines( $doruva_blocks_plan['features'] ?? '' );
			$doruva_blocks_both     = $doruva_blocks_switch && ( ! empty( $doruva_blocks_plan['priceAlt'] ) || ! empty( $doruva_blocks_plan['noteAlt'] ) || ! empty( $doruva_blocks_plan['unitAlt'] ) );
			$doruva_blocks_head_id  = $doruva_blocks_uid . '-' . $doruva_blocks_i;
			?>
			<li class="doruva-blocks-ptable__plan<?php echo ! empty( $doruva_blocks_plan['featured'] ) ? ' is-featured' : ''; ?>">
				<div class="doruva-blocks-ptable__head">
					<h3 class="doruva-blocks-ptable__name" id="<?php echo esc_attr( $doruva_blocks_head_id ); ?>"><?php echo esc_html( $doruva_blocks_plan['name'] ); ?></h3>
					<?php if ( ! empty( $doruva_blocks_plan['badge'] ) ) : ?>
						<p class="doruva-blocks-ptable__badge"><?php echo esc_html( $doruva_blocks_plan['badge'] ); ?></p>
					<?php endif; ?>
				</div>
				<?php if ( ! empty( $doruva_blocks_plan['description'] ) ) : ?>
					<p class="doruva-blocks-ptable__desc"><?php echo doruva_blocks_text( $doruva_blocks_plan['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<div class="doruva-blocks-ptable__prices">
					<?php
					$doruva_blocks_price( $doruva_blocks_plan, 'a', $doruva_blocks_both );
					if ( $doruva_blocks_both ) {
						$doruva_blocks_price( $doruva_blocks_plan, 'b', true );
					}
					?>
				</div>
				<?php if ( ! empty( $doruva_blocks_plan['ctaText'] ) && ! empty( $doruva_blocks_plan['ctaUrl'] ) ) : ?>
					<a class="doruva-blocks-ptable__cta" href="<?php echo esc_url( $doruva_blocks_plan['ctaUrl'] ); ?>" aria-describedby="<?php echo esc_attr( $doruva_blocks_head_id ); ?>"><?php echo esc_html( $doruva_blocks_plan['ctaText'] ); ?></a>
				<?php endif; ?>
				<?php if ( $doruva_blocks_features ) : ?>
					<ul class="doruva-blocks-ptable__features">
						<?php foreach ( $doruva_blocks_features as $doruva_blocks_feature ) : ?>
							<li><?php echo doruva_blocks_mark( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?><span><?php echo doruva_blocks_text( $doruva_blocks_feature ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( ! empty( $attributes['footnote'] ) ) : ?>
		<p class="doruva-blocks-ptable__footnote"><?php echo doruva_blocks_text( $attributes['footnote'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
