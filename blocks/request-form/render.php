<?php
/**
 * Request form: the answers are written into a WhatsApp message (or an email)
 * that the visitor sends. Nothing is stored or sent by the site. Without
 * JavaScript the form still opens WhatsApp with the introduction text.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_fields = array_values(
	array_filter(
		(array) ( $attributes['fields'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['label'] );
		}
	)
);
$doruva_blocks_wa     = doruva_blocks_phone_digits( (string) ( $attributes['whatsapp'] ?? '' ) );
$doruva_blocks_mail   = sanitize_email( (string) ( $attributes['email'] ?? '' ) );

if ( ! $doruva_blocks_fields || ( ! $doruva_blocks_wa && ! $doruva_blocks_mail ) ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add fields and a WhatsApp number or an email address in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_intro   = (string) ( $attributes['intro'] ?? '' );
$doruva_blocks_phone   = trim( (string) ( $attributes['phone'] ?? '' ) );
$doruva_blocks_tel     = $doruva_blocks_phone ? 'tel:' . doruva_blocks_phone_digits( $doruva_blocks_phone ) : '';
$doruva_blocks_button  = trim( (string) ( $attributes['buttonText'] ?? '' ) );
$doruva_blocks_button  = '' !== $doruva_blocks_button ? $doruva_blocks_button : ( $doruva_blocks_wa ? __( 'Write the message on WhatsApp', 'doruva-blocks' ) : __( 'Write the email', 'doruva-blocks' ) );
$doruva_blocks_action  = $doruva_blocks_wa ? 'https://wa.me/' . ltrim( $doruva_blocks_wa, '+' ) : 'mailto:' . $doruva_blocks_mail;
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-req-' );
$doruva_blocks_types   = array( 'text', 'email', 'tel', 'number', 'select', 'textarea' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-request' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['text'] ) ) : ?>
		<div class="doruva-blocks-request__intro">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<h2 class="doruva-blocks-request__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['text'] ) ) : ?>
				<p class="doruva-blocks-request__text"><?php echo doruva_blocks_text( $attributes['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<form class="doruva-blocks-request__form" action="<?php echo esc_url( $doruva_blocks_action, array( 'https', 'mailto' ) ); ?>" method="get"<?php echo $doruva_blocks_wa ? ' target="_blank"' : ''; ?> data-doruva-blocks-request="<?php echo esc_attr( $doruva_blocks_wa ? 'wa' : 'mail' ); ?>" data-subject="<?php echo esc_attr( $attributes['subject'] ?? '' ); ?>">
		<div class="doruva-blocks-request__grid">
			<?php
			foreach ( $doruva_blocks_fields as $doruva_blocks_i => $doruva_blocks_f ) :
				$doruva_blocks_type = in_array( $doruva_blocks_f['type'] ?? 'text', $doruva_blocks_types, true ) ? ( $doruva_blocks_f['type'] ?? 'text' ) : 'text';
				$doruva_blocks_id   = $doruva_blocks_uid . '-' . $doruva_blocks_i;
				$doruva_blocks_req  = ! empty( $doruva_blocks_f['required'] );
				$doruva_blocks_wide = ! empty( $doruva_blocks_f['wide'] ) || 'textarea' === $doruva_blocks_type;
				?>
				<p class="doruva-blocks-request__field<?php echo $doruva_blocks_wide ? ' is-wide' : ''; ?>">
					<label for="<?php echo esc_attr( $doruva_blocks_id ); ?>"><?php echo esc_html( $doruva_blocks_f['label'] ); ?><?php echo $doruva_blocks_req ? ' <span aria-hidden="true">*</span>' : ''; ?></label>
					<?php if ( 'select' === $doruva_blocks_type ) : ?>
						<select id="<?php echo esc_attr( $doruva_blocks_id ); ?>" data-field<?php echo $doruva_blocks_req ? ' required' : ''; ?>>
							<?php foreach ( doruva_blocks_lines( str_replace( '|', "\n", (string) ( $doruva_blocks_f['options'] ?? '' ) ) ) as $doruva_blocks_o ) : ?>
								<option><?php echo esc_html( $doruva_blocks_o ); ?></option>
							<?php endforeach; ?>
						</select>
					<?php elseif ( 'textarea' === $doruva_blocks_type ) : ?>
						<textarea id="<?php echo esc_attr( $doruva_blocks_id ); ?>" rows="3" maxlength="600" data-field<?php echo $doruva_blocks_req ? ' required' : ''; ?> placeholder="<?php echo esc_attr( $doruva_blocks_f['placeholder'] ?? '' ); ?>"></textarea>
					<?php else : ?>
						<input type="<?php echo esc_attr( $doruva_blocks_type ); ?>" id="<?php echo esc_attr( $doruva_blocks_id ); ?>" maxlength="160" data-field<?php echo $doruva_blocks_req ? ' required' : ''; ?> placeholder="<?php echo esc_attr( $doruva_blocks_f['placeholder'] ?? '' ); ?>"<?php echo 'email' === $doruva_blocks_type ? ' autocomplete="email"' : ( 'tel' === $doruva_blocks_type ? ' autocomplete="tel"' : '' ); ?>>
					<?php endif; ?>
				</p>
			<?php endforeach; ?>
		</div>
		<?php if ( $doruva_blocks_wa ) : ?>
			<input type="hidden" name="text" value="<?php echo esc_attr( $doruva_blocks_intro ); ?>" data-base="<?php echo esc_attr( $doruva_blocks_intro ); ?>">
		<?php else : ?>
			<input type="hidden" name="subject" value="<?php echo esc_attr( $attributes['subject'] ?? '' ); ?>">
			<input type="hidden" name="body" value="<?php echo esc_attr( $doruva_blocks_intro ); ?>" data-base="<?php echo esc_attr( $doruva_blocks_intro ); ?>">
		<?php endif; ?>
		<div class="doruva-blocks-request__submit">
			<button type="submit" class="doruva-blocks-request__btn"><?php echo esc_html( $doruva_blocks_button ); ?><?php if ( $doruva_blocks_wa ) : ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'doruva-blocks' ); ?></span><?php endif; ?></button>
			<?php if ( $doruva_blocks_tel ) : ?>
				<a class="doruva-blocks-request__call" href="<?php echo esc_url( $doruva_blocks_tel ); ?>"><?php echo esc_html( $doruva_blocks_phone ); ?></a>
			<?php endif; ?>
		</div>
		<p class="doruva-blocks-request__privacy"><?php echo $doruva_blocks_wa ? esc_html__( 'Nothing is stored on this site: the button opens WhatsApp with your answers written out, and you decide whether to send it.', 'doruva-blocks' ) : esc_html__( 'Nothing is stored on this site: the button opens your email app with your answers written out, and you decide whether to send it.', 'doruva-blocks' ); ?></p>
	</form>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-request__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
</div>
