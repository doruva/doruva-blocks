<?php
/**
 * Package comparison: summary cards with transparent prices, followed by an
 * accessible comparison table (real table headers, text for screen readers in
 * every tick/dash cell, a focusable scroll region on small screens).
 *
 * Cell values, separated by "|": yes / ✓ / + = included; no / - / – / — =
 * not included; anything else is shown as text.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_packs = array_values(
	array_filter(
		(array) ( $attributes['packages'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);
$doruva_blocks_rows  = array_values(
	array_filter(
		(array) ( $attributes['rows'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] );
		}
	)
);

if ( ! $doruva_blocks_packs ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add packages in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_count   = count( $doruva_blocks_packs );
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-pk-' );
$doruva_blocks_caption = ! empty( $attributes['caption'] ) ? $attributes['caption'] : __( 'What each package includes', 'doruva-blocks' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-packages cols-' . min( 4, $doruva_blocks_count ) ) );
$doruva_blocks_yes     = array( 'yes', '✓', '+' );
$doruva_blocks_no      = array( 'no', '-', '–', '—', '' );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-packages__cards" role="list">
		<?php foreach ( $doruva_blocks_packs as $doruva_blocks_i => $doruva_blocks_p ) : ?>
			<li class="doruva-blocks-package<?php echo ! empty( $doruva_blocks_p['featured'] ) ? ' is-featured' : ''; ?>">
				<?php if ( ! empty( $doruva_blocks_p['badge'] ) ) : ?>
					<p class="doruva-blocks-package__badge"><?php echo esc_html( $doruva_blocks_p['badge'] ); ?></p>
				<?php endif; ?>
				<h3 class="doruva-blocks-package__name" id="<?php echo esc_attr( $doruva_blocks_uid . '-' . $doruva_blocks_i ); ?>"><?php echo esc_html( $doruva_blocks_p['name'] ); ?></h3>
				<?php if ( ! empty( $doruva_blocks_p['description'] ) ) : ?>
					<p class="doruva-blocks-package__desc"><?php echo doruva_blocks_text( $doruva_blocks_p['description'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<p class="doruva-blocks-package__price">
					<span class="doruva-blocks-package__amount"><?php echo esc_html( $doruva_blocks_p['price'] ?? '' ); ?></span>
					<?php if ( ! empty( $doruva_blocks_p['priceNote'] ) ) : ?>
						<span class="doruva-blocks-package__note"><?php echo esc_html( $doruva_blocks_p['priceNote'] ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( ! empty( $doruva_blocks_p['duration'] ) ) : ?>
					<p class="doruva-blocks-package__meta"><?php echo doruva_blocks_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php echo esc_html( $doruva_blocks_p['duration'] ); ?></span></p>
				<?php endif; ?>
				<?php if ( ! empty( $doruva_blocks_p['ctaText'] ) && ! empty( $doruva_blocks_p['ctaUrl'] ) ) : ?>
					<a class="doruva-blocks-btn<?php echo empty( $doruva_blocks_p['featured'] ) ? ' is-secondary' : ''; ?>" href="<?php echo esc_url( $doruva_blocks_p['ctaUrl'] ); ?>" aria-describedby="<?php echo esc_attr( $doruva_blocks_uid . '-' . $doruva_blocks_i ); ?>"><?php echo esc_html( $doruva_blocks_p['ctaText'] ); ?></a>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( $doruva_blocks_rows ) : ?>
		<div class="doruva-blocks-packages__scroll" role="region" aria-labelledby="<?php echo esc_attr( $doruva_blocks_uid ); ?>-cap" tabindex="0">
			<table class="doruva-blocks-packages__table">
				<caption id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-cap"><?php echo esc_html( $doruva_blocks_caption ); ?></caption>
				<thead>
					<tr>
						<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Examination or test', 'doruva-blocks' ); ?></span></th>
						<?php foreach ( $doruva_blocks_packs as $doruva_blocks_p ) : ?>
							<th scope="col"><?php echo esc_html( $doruva_blocks_p['name'] ); ?></th>
						<?php endforeach; ?>
					</tr>
				</thead>
				<tbody>
					<?php
					$doruva_blocks_group = null;
					foreach ( $doruva_blocks_rows as $doruva_blocks_row ) :
						$doruva_blocks_g = trim( (string) ( $doruva_blocks_row['group'] ?? '' ) );
						if ( '' !== $doruva_blocks_g && $doruva_blocks_g !== $doruva_blocks_group ) :
							$doruva_blocks_group = $doruva_blocks_g;
							?>
							<tr class="doruva-blocks-packages__group"><th scope="colgroup" colspan="<?php echo esc_attr( (string) ( $doruva_blocks_count + 1 ) ); ?>"><?php echo esc_html( $doruva_blocks_g ); ?></th></tr>
							<?php
						endif;
						$doruva_blocks_cells = array_map( 'trim', explode( '|', (string) ( $doruva_blocks_row['cells'] ?? '' ) ) );
						?>
						<tr>
							<th scope="row">
								<?php echo esc_html( $doruva_blocks_row['label'] ); ?>
								<?php if ( ! empty( $doruva_blocks_row['detail'] ) ) : ?>
									<span class="doruva-blocks-packages__detail"><?php echo esc_html( $doruva_blocks_row['detail'] ); ?></span>
								<?php endif; ?>
							</th>
							<?php
							for ( $doruva_blocks_c = 0; $doruva_blocks_c < $doruva_blocks_count; $doruva_blocks_c++ ) :
								$doruva_blocks_v  = isset( $doruva_blocks_cells[ $doruva_blocks_c ] ) ? $doruva_blocks_cells[ $doruva_blocks_c ] : '';
								$doruva_blocks_lv = strtolower( $doruva_blocks_v );
								if ( in_array( $doruva_blocks_lv, $doruva_blocks_yes, true ) ) :
									?>
									<td class="is-yes"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M5 12.5l4.2 4.2L19 7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg><span class="screen-reader-text"><?php esc_html_e( 'Included', 'doruva-blocks' ); ?></span></td>
								<?php elseif ( in_array( $doruva_blocks_lv, $doruva_blocks_no, true ) ) : ?>
									<td class="is-no"><span aria-hidden="true">–</span><span class="screen-reader-text"><?php esc_html_e( 'Not included', 'doruva-blocks' ); ?></span></td>
								<?php else : ?>
									<td><?php echo esc_html( $doruva_blocks_v ); ?></td>
									<?php
								endif;
							endfor;
							?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-packages__foot"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
