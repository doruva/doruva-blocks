<?php
/**
 * Reservation: a band (status, hours, call / WhatsApp / booking buttons), a
 * request form that composes a WhatsApp message (no booking service, nothing
 * stored), or a sticky action bar for phones. Every layout works without
 * JavaScript; the script only adds the live "open now" line and fills the
 * WhatsApp message from the form.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_layout = in_array( $attributes['layout'] ?? 'band', array( 'band', 'form', 'bar' ), true ) ? $attributes['layout'] : 'band';
$doruva_blocks_phone  = trim( (string) ( $attributes['phone'] ?? '' ) );
$doruva_blocks_wa     = trim( (string) ( $attributes['whatsapp'] ?? '' ) );
$doruva_blocks_book   = trim( (string) ( $attributes['bookUrl'] ?? '' ) );

if ( '' === $doruva_blocks_phone && '' === $doruva_blocks_wa && '' === $doruva_blocks_book ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add a phone number, a WhatsApp number or a booking page in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_wa_base = $doruva_blocks_wa ? 'https://wa.me/' . ltrim( doruva_blocks_phone_digits( $doruva_blocks_wa ), '+' ) : '';
$doruva_blocks_wa_text = (string) ( $attributes['whatsappText'] ?? '' );
$doruva_blocks_wa_url  = $doruva_blocks_wa_base && '' !== $doruva_blocks_wa_text ? add_query_arg( 'text', rawurlencode( $doruva_blocks_wa_text ), $doruva_blocks_wa_base ) : $doruva_blocks_wa_base;
$doruva_blocks_tel     = $doruva_blocks_phone ? 'tel:' . doruva_blocks_phone_digits( $doruva_blocks_phone ) : '';
$doruva_blocks_label   = ! empty( $attributes['bookLabel'] ) ? $attributes['bookLabel'] : __( 'Book a table', 'doruva-blocks' );
$doruva_blocks_newtab  = '<span class="screen-reader-text"> ' . esc_html__( '(opens in a new tab)', 'doruva-blocks' ) . '</span>';

/* Schedule lines: "2,3,4 | 18:00 | 00:00" (1 = Monday). */
$doruva_blocks_rules = array();
foreach ( doruva_blocks_lines( $attributes['schedule'] ?? '' ) as $doruva_blocks_line ) {
	$doruva_blocks_parts = array_map( 'trim', explode( '|', $doruva_blocks_line ) );
	if ( 3 !== count( $doruva_blocks_parts ) || ! preg_match( '/^\d{1,2}[:.]\d{2}$/', $doruva_blocks_parts[1] ) || ! preg_match( '/^\d{1,2}[:.]\d{2}$/', $doruva_blocks_parts[2] ) ) {
		continue;
	}
	$doruva_blocks_days = array();
	foreach ( preg_split( '/[\s,]+/', $doruva_blocks_parts[0] ) as $doruva_blocks_d ) {
		$doruva_blocks_d = absint( $doruva_blocks_d );
		if ( $doruva_blocks_d >= 1 && $doruva_blocks_d <= 7 ) {
			$doruva_blocks_days[] = $doruva_blocks_d;
		}
	}
	if ( $doruva_blocks_days ) {
		$doruva_blocks_rules[] = array( $doruva_blocks_days, str_replace( '.', ':', $doruva_blocks_parts[1] ), str_replace( '.', ':', $doruva_blocks_parts[2] ) );
	}
}
$doruva_blocks_status_attrs = $doruva_blocks_rules ? ' data-schedule="' . esc_attr( wp_json_encode( $doruva_blocks_rules ) ) . '" data-tz="' . esc_attr( wp_timezone_string() ) . '"' : '';

$doruva_blocks_classes = 'doruva-blocks-resv is-' . $doruva_blocks_layout;
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => $doruva_blocks_classes ) );

$doruva_blocks_buttons = static function ( $with_book ) use ( $doruva_blocks_book, $doruva_blocks_label, $doruva_blocks_wa_url, $doruva_blocks_tel, $doruva_blocks_phone, $doruva_blocks_newtab ) {
	$out = '';
	if ( $with_book && $doruva_blocks_book ) {
		$out .= '<a class="doruva-blocks-resv__btn is-primary" href="' . esc_url( $doruva_blocks_book ) . '">' . doruva_blocks_icon( 'calendar' ) . '<span>' . esc_html( $doruva_blocks_label ) . '</span></a>';
	}
	if ( $doruva_blocks_wa_url ) {
		$out .= '<a class="doruva-blocks-resv__btn is-wa" href="' . esc_url( $doruva_blocks_wa_url ) . '" target="_blank" rel="noopener">' . doruva_blocks_icon( 'message' ) . '<span>' . esc_html__( 'WhatsApp', 'doruva-blocks' ) . '</span>' . $doruva_blocks_newtab . '</a>';
	}
	if ( $doruva_blocks_tel ) {
		$out .= '<a class="doruva-blocks-resv__btn is-call" href="' . esc_url( $doruva_blocks_tel ) . '">' . doruva_blocks_icon( 'phone' ) . '<span>' . esc_html( $doruva_blocks_phone ) . '</span></a>';
	}
	return $out;
};

if ( 'bar' === $doruva_blocks_layout ) :
	?>
	<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-resv>
		<nav class="doruva-blocks-resv__bar" aria-label="<?php esc_attr_e( 'Reservations', 'doruva-blocks' ); ?>">
			<?php if ( $doruva_blocks_book ) : ?>
				<a class="doruva-blocks-resv__bar-btn is-primary" href="<?php echo esc_url( $doruva_blocks_book ); ?>"><?php echo doruva_blocks_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php echo esc_html( $doruva_blocks_label ); ?></span></a>
			<?php endif; ?>
			<?php if ( $doruva_blocks_wa_url ) : ?>
				<a class="doruva-blocks-resv__bar-btn" href="<?php echo esc_url( $doruva_blocks_wa_url ); ?>" target="_blank" rel="noopener"><?php echo doruva_blocks_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php esc_html_e( 'WhatsApp', 'doruva-blocks' ); ?></span><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-blocks' ); ?></span></a>
			<?php endif; ?>
			<?php if ( $doruva_blocks_tel ) : ?>
				<a class="doruva-blocks-resv__bar-btn" href="<?php echo esc_url( $doruva_blocks_tel ); ?>"><?php echo doruva_blocks_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php esc_html_e( 'Call', 'doruva-blocks' ); ?></span></a>
			<?php endif; ?>
		</nav>
	</div>
	<?php
	return;
endif;
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> data-doruva-blocks-resv>
	<div class="doruva-blocks-resv__info">
		<?php if ( $doruva_blocks_rules || ! empty( $attributes['hoursText'] ) ) : ?>
			<p class="doruva-blocks-resv__status"<?php echo $doruva_blocks_status_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped above. ?>>
				<span class="doruva-blocks-resv__dot" aria-hidden="true"></span>
				<span class="doruva-blocks-resv__status-text"><?php echo esc_html( (string) ( $attributes['hoursText'] ?? '' ) ); ?></span>
			</p>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="doruva-blocks-resv__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['text'] ) ) : ?>
			<p class="doruva-blocks-resv__text"><?php echo doruva_blocks_text( $attributes['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
		<?php if ( 'band' === $doruva_blocks_layout ) : ?>
			<div class="doruva-blocks-resv__actions"><?php echo $doruva_blocks_buttons( true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the closure. ?></div>
		<?php endif; ?>
	</div>
	<?php
	if ( 'form' === $doruva_blocks_layout ) :
		$doruva_blocks_uid   = wp_unique_id( 'doruva-blocks-resv-' );
		$doruva_blocks_times = array();
		foreach ( preg_split( '/[\s,]+/', (string) ( $attributes['times'] ?? '' ) ) as $doruva_blocks_t ) {
			if ( preg_match( '/^\d{1,2}[:.]\d{2}$/', $doruva_blocks_t ) ) {
				$doruva_blocks_times[] = $doruva_blocks_t;
			}
		}
		$doruva_blocks_max = max( 2, min( 30, (int) ( $attributes['partyMax'] ?? 10 ) ) );
		$doruva_blocks_occ = doruva_blocks_lines( $attributes['occasions'] ?? '' );
		?>
		<form class="doruva-blocks-resv__form" action="<?php echo esc_url( $doruva_blocks_wa_base ? $doruva_blocks_wa_base : $doruva_blocks_tel ); ?>" method="get" target="_blank" data-doruva-blocks-resv-form>
			<div class="doruva-blocks-resv__grid">
				<p class="doruva-blocks-resv__field">
					<label for="<?php echo esc_attr( $doruva_blocks_uid ); ?>-date"><?php esc_html_e( 'Date', 'doruva-blocks' ); ?></label>
					<input type="date" id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-date" data-field min="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>">
				</p>
				<?php if ( $doruva_blocks_times ) : ?>
					<p class="doruva-blocks-resv__field">
						<label for="<?php echo esc_attr( $doruva_blocks_uid ); ?>-time"><?php esc_html_e( 'Time', 'doruva-blocks' ); ?></label>
						<select id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-time" data-field>
							<?php foreach ( $doruva_blocks_times as $doruva_blocks_t ) : ?>
								<option><?php echo esc_html( $doruva_blocks_t ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				<?php endif; ?>
				<p class="doruva-blocks-resv__field">
					<label for="<?php echo esc_attr( $doruva_blocks_uid ); ?>-guests"><?php esc_html_e( 'Guests', 'doruva-blocks' ); ?></label>
					<select id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-guests" data-field>
						<?php for ( $doruva_blocks_i = 1; $doruva_blocks_i <= $doruva_blocks_max; $doruva_blocks_i++ ) : ?>
							<option<?php selected( 2, $doruva_blocks_i ); ?>><?php echo esc_html( number_format_i18n( $doruva_blocks_i ) ); ?></option>
						<?php endfor; ?>
						<option><?php echo esc_html( sprintf( /* translators: %d: largest party size in the list. */ __( 'More than %d', 'doruva-blocks' ), $doruva_blocks_max ) ); ?></option>
					</select>
				</p>
				<?php if ( $doruva_blocks_occ ) : ?>
					<p class="doruva-blocks-resv__field">
						<label for="<?php echo esc_attr( $doruva_blocks_uid ); ?>-occ"><?php esc_html_e( 'Occasion', 'doruva-blocks' ); ?></label>
						<select id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-occ" data-field>
							<?php foreach ( $doruva_blocks_occ as $doruva_blocks_o ) : ?>
								<option><?php echo esc_html( $doruva_blocks_o ); ?></option>
							<?php endforeach; ?>
						</select>
					</p>
				<?php endif; ?>
				<p class="doruva-blocks-resv__field is-wide">
					<label for="<?php echo esc_attr( $doruva_blocks_uid ); ?>-note"><?php echo esc_html( ! empty( $attributes['notesLabel'] ) ? $attributes['notesLabel'] : __( 'Requests (allergies, a high chair, a table by the fire)', 'doruva-blocks' ) ); ?></label>
					<input type="text" id="<?php echo esc_attr( $doruva_blocks_uid ); ?>-note" data-field maxlength="240">
				</p>
			</div>
			<input type="hidden" name="text" value="<?php echo esc_attr( $doruva_blocks_wa_text ); ?>" data-base="<?php echo esc_attr( $doruva_blocks_wa_text ); ?>">
			<div class="doruva-blocks-resv__submit">
				<?php if ( $doruva_blocks_wa_base ) : ?>
					<button type="submit" class="doruva-blocks-resv__btn is-primary"><?php echo doruva_blocks_icon( 'message' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php esc_html_e( 'Send the request on WhatsApp', 'doruva-blocks' ); ?></span><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-blocks' ); ?></span></button>
				<?php endif; ?>
				<?php if ( $doruva_blocks_tel ) : ?>
					<a class="doruva-blocks-resv__btn is-call" href="<?php echo esc_url( $doruva_blocks_tel ); ?>"><?php echo doruva_blocks_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sanitized icon. ?><span><?php echo esc_html( $doruva_blocks_phone ); ?></span></a>
				<?php endif; ?>
			</div>
			<p class="doruva-blocks-resv__privacy"><?php esc_html_e( 'Nothing is stored on this site: the button opens WhatsApp with your request written out, and you decide whether to send it.', 'doruva-blocks' ); ?></p>
		</form>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-resv__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
