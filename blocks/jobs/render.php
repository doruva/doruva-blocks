<?php
/**
 * Job listings: each open position is a native disclosure (details/summary),
 * so it opens without JavaScript. Positions past their closing date stay
 * listed but are marked closed and lose the apply button.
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
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add positions in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_today = current_datetime()->format( 'Y-m-d' );
$doruva_blocks_mail  = sanitize_email( (string) ( $attributes['applyEmail'] ?? '' ) );

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-jobs' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<ul class="doruva-blocks-jobs__list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_i => $doruva_blocks_item ) :
			$doruva_blocks_until  = sanitize_text_field( (string) ( $doruva_blocks_item['validThrough'] ?? '' ) );
			$doruva_blocks_closed = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $doruva_blocks_until ) && $doruva_blocks_until < $doruva_blocks_today;
			$doruva_blocks_until_txt = preg_match( '/^\d{4}-\d{2}-\d{2}$/', $doruva_blocks_until ) ? wp_date( get_option( 'date_format' ), strtotime( $doruva_blocks_until . ' 12:00:00' ) ) : $doruva_blocks_until;
			$doruva_blocks_apply  = (string) ( $doruva_blocks_item['applyUrl'] ?? '' );
			if ( '' === $doruva_blocks_apply && $doruva_blocks_mail ) {
				$doruva_blocks_apply = 'mailto:' . $doruva_blocks_mail . '?subject=' . rawurlencode( trim( ( $doruva_blocks_item['ref'] ?? '' ) . ' ' . wp_strip_all_tags( $doruva_blocks_item['title'] ) ) );
			}
			$doruva_blocks_anchor = ! empty( $doruva_blocks_item['ref'] ) ? sanitize_title( $doruva_blocks_item['ref'] ) : '';
			$doruva_blocks_meta   = array_filter( array( $doruva_blocks_item['department'] ?? '', $doruva_blocks_item['location'] ?? '', $doruva_blocks_item['type'] ?? '', $doruva_blocks_item['experience'] ?? '' ) );
			?>
			<li class="doruva-blocks-job<?php echo $doruva_blocks_closed ? ' is-closed' : ''; ?>"<?php echo $doruva_blocks_anchor ? ' id="' . esc_attr( $doruva_blocks_anchor ) . '"' : ''; ?>>
				<details>
					<summary>
						<span class="doruva-blocks-job__head">
							<?php if ( ! empty( $doruva_blocks_item['ref'] ) ) : ?>
								<span class="doruva-blocks-job__ref"><?php echo esc_html( $doruva_blocks_item['ref'] ); ?></span>
							<?php endif; ?>
							<span class="doruva-blocks-job__title"><?php echo doruva_blocks_text( $doruva_blocks_item['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
							<?php if ( $doruva_blocks_meta ) : ?>
								<span class="doruva-blocks-job__meta"><?php echo esc_html( implode( ' · ', $doruva_blocks_meta ) ); ?></span>
							<?php endif; ?>
						</span>
						<span class="doruva-blocks-job__until">
							<?php
							if ( $doruva_blocks_closed ) {
								esc_html_e( 'Closed', 'doruva-blocks' );
							} elseif ( $doruva_blocks_until_txt ) {
								/* translators: %s: closing date. */
								echo esc_html( sprintf( __( 'Apply by %s', 'doruva-blocks' ), $doruva_blocks_until_txt ) );
							}
							?>
						</span>
						<span class="doruva-blocks-job__toggle" aria-hidden="true"></span>
					</summary>
					<div class="doruva-blocks-job__body">
						<?php if ( ! empty( $doruva_blocks_item['summary'] ) ) : ?>
							<p class="doruva-blocks-job__summary"><?php echo doruva_blocks_text( $doruva_blocks_item['summary'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
						<?php endif; ?>
						<div class="doruva-blocks-job__cols">
							<?php
							foreach ( array(
								'duties'       => __( 'What you will do', 'doruva-blocks' ),
								'requirements' => __( 'What we look for', 'doruva-blocks' ),
							) as $doruva_blocks_key => $doruva_blocks_head ) :
								$doruva_blocks_lines = doruva_blocks_lines( $doruva_blocks_item[ $doruva_blocks_key ] ?? '' );
								if ( ! $doruva_blocks_lines ) {
									continue;
								}
								?>
								<div>
									<h3 class="doruva-blocks-job__h"><?php echo esc_html( $doruva_blocks_head ); ?></h3>
									<ul>
										<?php foreach ( $doruva_blocks_lines as $doruva_blocks_line ) : ?>
											<li><?php echo doruva_blocks_text( $doruva_blocks_line ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endforeach; ?>
						</div>
						<?php if ( ! $doruva_blocks_closed && $doruva_blocks_apply ) : ?>
							<p class="doruva-blocks-job__apply"><a class="wp-element-button" href="<?php echo esc_url( $doruva_blocks_apply ); ?>"><?php echo esc_html( ! empty( $doruva_blocks_item['applyText'] ) ? $doruva_blocks_item['applyText'] : __( 'Apply for this position', 'doruva-blocks' ) ); ?></a></p>
						<?php endif; ?>
					</div>
				</details>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-jobs__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
