<?php
/**
 * Newsletter signup band. The form posts to the address entered in the block
 * settings (your mailing service). Without an address it is a design preview:
 * nothing is sent or stored, and the visitor is told so.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_action = esc_url( (string) ( $attributes['action'] ?? '' ) );
$doruva_blocks_points = doruva_blocks_lines( $attributes['points'] ?? '' );
$doruva_blocks_id     = wp_unique_id( 'doruva-blocks-nl-' );
$doruva_blocks_tone   = 'dark' === ( $attributes['tone'] ?? 'light' ) ? 'dark' : 'light';
$doruva_blocks_demo   = '' !== (string) ( $attributes['demoMessage'] ?? '' ) ? (string) $attributes['demoMessage'] : __( 'This form is a preview: no address was sent or stored. Connect it to your mailing service in the block settings.', 'doruva-blocks' );
$doruva_blocks_wrap   = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-newsletter is-' . $doruva_blocks_tone ) );
?>
<div <?php echo $doruva_blocks_wrap; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<div class="doruva-blocks-newsletter__text">
		<?php if ( ! empty( $attributes['title'] ) ) : ?>
			<h2 class="doruva-blocks-newsletter__title"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></h2>
		<?php endif; ?>
		<?php if ( ! empty( $attributes['text'] ) ) : ?>
			<p class="doruva-blocks-newsletter__lead"><?php echo doruva_blocks_text( $attributes['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
		<?php endif; ?>
		<?php if ( $doruva_blocks_points ) : ?>
			<ul class="doruva-blocks-newsletter__points">
				<?php foreach ( $doruva_blocks_points as $doruva_blocks_point ) : ?>
					<li><?php echo doruva_blocks_text( $doruva_blocks_point ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
	<form class="doruva-blocks-newsletter__form" method="post" <?php echo $doruva_blocks_action ? 'action="' . $doruva_blocks_action . '"' : 'data-doruva-blocks-demo="1"'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_url() above. ?>>
		<label class="doruva-blocks-newsletter__label" for="<?php echo esc_attr( $doruva_blocks_id ); ?>"><?php esc_html_e( 'Email address', 'doruva-blocks' ); ?></label>
		<span class="doruva-blocks-newsletter__row">
			<input class="doruva-blocks-newsletter__input" id="<?php echo esc_attr( $doruva_blocks_id ); ?>" type="email" name="email" autocomplete="email" required placeholder="<?php echo esc_attr( (string) ( $attributes['placeholder'] ?? '' ) ); ?>">
			<button class="doruva-blocks-newsletter__button wp-element-button" type="submit"><?php echo esc_html( '' !== (string) ( $attributes['buttonText'] ?? '' ) ? $attributes['buttonText'] : __( 'Subscribe', 'doruva-blocks' ) ); ?></button>
		</span>
		<?php if ( ! empty( $attributes['note'] ) ) : ?>
			<span class="doruva-blocks-newsletter__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
		<?php endif; ?>
		<?php if ( ! $doruva_blocks_action ) : ?>
			<span class="doruva-blocks-newsletter__status" role="status" data-message="<?php echo esc_attr( $doruva_blocks_demo ); ?>"></span>
		<?php endif; ?>
	</form>
</div>
