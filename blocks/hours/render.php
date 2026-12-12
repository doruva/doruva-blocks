<?php
/**
 * Opening hours and appointment card. Today's row is highlighted by the view
 * script (in the visitor's own week, so a cached page is never wrong); without
 * JavaScript the full week is shown as it is.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_rows = array_values(
	array_filter(
		(array) ( $attributes['rows'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] );
		}
	)
);

$doruva_blocks_phone = (string) ( $attributes['phone'] ?? '' );
$doruva_blocks_wa    = (string) ( $attributes['whatsapp'] ?? '' );

if ( ! $doruva_blocks_rows && '' === $doruva_blocks_phone ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add opening hours in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-hours-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-hours' ) );
$doruva_blocks_title   = ! empty( $attributes['title'] ) ? $attributes['title'] : __( 'Opening hours', 'doruva-blocks' );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-hours>
	<div class="doruva-blocks-hours__head">
		<span class="doruva-blocks-hours__icon"><?php echo doruva_blocks_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?></span>
		<h3 class="doruva-blocks-hours__title" id="<?php echo esc_attr( $doruva_blocks_uid ); ?>"><?php echo esc_html( $doruva_blocks_title ); ?></h3>
	</div>
	<?php if ( $doruva_blocks_rows ) : ?>
		<table class="doruva-blocks-hours__table" aria-labelledby="<?php echo esc_attr( $doruva_blocks_uid ); ?>">
			<tbody>
				<?php
				foreach ( $doruva_blocks_rows as $doruva_blocks_row ) :
					$doruva_blocks_days   = array();
					foreach ( preg_split( '/[\s,]+/', (string) ( $doruva_blocks_row['days'] ?? '' ) ) as $doruva_blocks_d ) {
						$doruva_blocks_d = absint( $doruva_blocks_d );
						if ( $doruva_blocks_d >= 1 && $doruva_blocks_d <= 7 ) {
							$doruva_blocks_days[] = $doruva_blocks_d;
						}
					}
					$doruva_blocks_closed = ! empty( $doruva_blocks_row['closed'] );
					?>
					<tr<?php echo $doruva_blocks_days ? ' data-days="' . esc_attr( implode( ',', $doruva_blocks_days ) ) . '"' : ''; ?><?php echo $doruva_blocks_closed ? ' class="is-closed"' : ''; ?>>
						<th scope="row"><?php echo esc_html( $doruva_blocks_row['label'] ); ?></th>
						<td>
							<?php echo esc_html( $doruva_blocks_row['hours'] ?? '' ); ?>
							<?php if ( ! empty( $doruva_blocks_row['note'] ) ) : ?>
								<span class="doruva-blocks-hours__note"><?php echo esc_html( $doruva_blocks_row['note'] ); ?></span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	<?php endif; ?>
	<?php if ( $doruva_blocks_phone || $doruva_blocks_wa ) : ?>
		<div class="doruva-blocks-hours__actions">
			<?php if ( $doruva_blocks_phone ) : ?>
				<a class="doruva-blocks-btn" href="<?php echo esc_url( 'tel:' . doruva_blocks_phone_digits( $doruva_blocks_phone ) ); ?>"><?php echo doruva_blocks_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php echo esc_html( $doruva_blocks_phone ); ?></span></a>
			<?php endif; ?>
			<?php
			if ( $doruva_blocks_wa ) :
				$doruva_blocks_wa_url = 'https://wa.me/' . ltrim( doruva_blocks_phone_digits( $doruva_blocks_wa ), '+' );
				if ( ! empty( $attributes['whatsappText'] ) ) {
					$doruva_blocks_wa_url = add_query_arg( 'text', rawurlencode( $attributes['whatsappText'] ), $doruva_blocks_wa_url );
				}
				?>
				<a class="doruva-blocks-btn is-secondary" href="<?php echo esc_url( $doruva_blocks_wa_url ); ?>" target="_blank" rel="noopener"><?php echo doruva_blocks_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php esc_html_e( 'Write on WhatsApp', 'doruva-blocks' ); ?></span><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-blocks' ); ?></span></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-hours__foot"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
