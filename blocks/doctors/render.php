<?php
/**
 * Doctors: compact cards or full profiles (portrait, specialty, areas of
 * focus, education, clinic days, languages and an appointment link).
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_doctors = array_values(
	array_filter(
		(array) ( $attributes['doctors'] ?? array() ),
		static function ( $item ) {
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_doctors ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add doctors in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_layout  = 'profiles' === ( $attributes['layout'] ?? 'cards' ) ? 'profiles' : 'cards';
$doruva_blocks_cols    = max( 2, min( 4, (int) ( $attributes['columns'] ?? 3 ) ) );
$doruva_blocks_cta     = (string) ( $attributes['ctaText'] ?? '' );
$doruva_blocks_cta_url = (string) ( $attributes['ctaUrl'] ?? '' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-doctors is-' . $doruva_blocks_layout . ' cols-' . $doruva_blocks_cols ) );

if ( 'cards' === $doruva_blocks_layout ) :
	?>
	<ul <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?> role="list">
		<?php
		foreach ( $doruva_blocks_doctors as $doruva_blocks_doc ) :
			$doruva_blocks_focus = array_slice( doruva_blocks_lines( $doruva_blocks_doc['focus'] ?? '' ), 0, 3 );
			$doruva_blocks_img   = doruva_blocks_image(
				(int) ( $doruva_blocks_doc['mediaId'] ?? 0 ),
				'medium_large',
				array(
					'class' => 'doruva-blocks-doctor__img',
					'sizes' => '(max-width: 600px) 80vw, (max-width: 1024px) 45vw, ' . (int) floor( 100 / $doruva_blocks_cols ) . 'vw',
				)
			);
			?>
			<li class="doruva-blocks-doctor">
				<?php if ( $doruva_blocks_img ) : ?>
					<figure class="doruva-blocks-doctor__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></figure>
				<?php endif; ?>
				<div class="doruva-blocks-doctor__body">
					<?php if ( ! empty( $doruva_blocks_doc['specialty'] ) ) : ?>
						<p class="doruva-blocks-doctor__specialty"><?php echo esc_html( $doruva_blocks_doc['specialty'] ); ?></p>
					<?php endif; ?>
					<h3 class="doruva-blocks-doctor__name">
						<?php if ( ! empty( $doruva_blocks_doc['title'] ) ) : ?>
							<span class="doruva-blocks-doctor__title"><?php echo esc_html( $doruva_blocks_doc['title'] ); ?></span>
						<?php endif; ?>
						<?php echo esc_html( $doruva_blocks_doc['name'] ); ?>
					</h3>
					<?php if ( $doruva_blocks_focus ) : ?>
						<ul class="doruva-blocks-chips" aria-label="<?php esc_attr_e( 'Areas of focus', 'doruva-blocks' ); ?>">
							<?php foreach ( $doruva_blocks_focus as $doruva_blocks_f ) : ?>
								<li><?php echo esc_html( $doruva_blocks_f ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_doc['url'] ) ) : ?>
						<a class="doruva-blocks-more doruva-blocks-doctor__link" href="<?php echo esc_url( $doruva_blocks_doc['url'] ); ?>"><?php echo esc_html( ! empty( $doruva_blocks_doc['linkLabel'] ) ? $doruva_blocks_doc['linkLabel'] : __( 'View profile', 'doruva-blocks' ) ); ?><span class="screen-reader-text"> – <?php echo esc_html( trim( ( $doruva_blocks_doc['title'] ?? '' ) . ' ' . $doruva_blocks_doc['name'] ) ); ?></span><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
					<?php endif; ?>
				</div>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php
	foreach ( $doruva_blocks_doctors as $doruva_blocks_doc ) :
		$doruva_blocks_focus = doruva_blocks_lines( $doruva_blocks_doc['focus'] ?? '' );
		$doruva_blocks_edu   = doruva_blocks_lines( $doruva_blocks_doc['education'] ?? '' );
		$doruva_blocks_id    = ! empty( $doruva_blocks_doc['anchor'] ) ? sanitize_title( $doruva_blocks_doc['anchor'] ) : '';
		$doruva_blocks_full  = trim( ( $doruva_blocks_doc['title'] ?? '' ) . ' ' . $doruva_blocks_doc['name'] );
		$doruva_blocks_img   = doruva_blocks_image(
			(int) ( $doruva_blocks_doc['mediaId'] ?? 0 ),
			'medium_large',
			array(
				'class' => 'doruva-blocks-doctor__img',
				'sizes' => '(max-width: 782px) 90vw, 420px',
			)
		);
		$doruva_blocks_book  = ! empty( $doruva_blocks_doc['ctaUrl'] ) ? $doruva_blocks_doc['ctaUrl'] : $doruva_blocks_cta_url;
		$doruva_blocks_btext = ! empty( $doruva_blocks_doc['ctaText'] ) ? $doruva_blocks_doc['ctaText'] : $doruva_blocks_cta;
		?>
		<article class="doruva-blocks-profile"<?php echo $doruva_blocks_id ? ' id="' . esc_attr( $doruva_blocks_id ) . '"' : ''; ?>>
			<div class="doruva-blocks-profile__aside">
				<?php if ( $doruva_blocks_img ) : ?>
					<figure class="doruva-blocks-doctor__media"><?php echo $doruva_blocks_img; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_get_attachment_image(). ?></figure>
				<?php endif; ?>
				<dl class="doruva-blocks-profile__facts">
					<?php if ( ! empty( $doruva_blocks_doc['days'] ) ) : ?>
						<div><dt><?php esc_html_e( 'Clinic days', 'doruva-blocks' ); ?></dt><dd><?php echo esc_html( $doruva_blocks_doc['days'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( ! empty( $doruva_blocks_doc['languages'] ) ) : ?>
						<div><dt><?php esc_html_e( 'Languages', 'doruva-blocks' ); ?></dt><dd><?php echo esc_html( $doruva_blocks_doc['languages'] ); ?></dd></div>
					<?php endif; ?>
				</dl>
			</div>
			<div class="doruva-blocks-profile__main">
				<?php if ( ! empty( $doruva_blocks_doc['specialty'] ) ) : ?>
					<p class="doruva-blocks-doctor__specialty"><?php echo esc_html( $doruva_blocks_doc['specialty'] ); ?></p>
				<?php endif; ?>
				<h2 class="doruva-blocks-profile__name"><?php echo esc_html( $doruva_blocks_full ); ?></h2>
				<?php if ( ! empty( $doruva_blocks_doc['bio'] ) ) : ?>
					<p class="doruva-blocks-profile__bio"><?php echo doruva_blocks_text( $doruva_blocks_doc['bio'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<?php if ( $doruva_blocks_focus ) : ?>
					<h3 class="doruva-blocks-profile__label"><?php esc_html_e( 'Areas of focus', 'doruva-blocks' ); ?></h3>
					<ul class="doruva-blocks-chips">
						<?php foreach ( $doruva_blocks_focus as $doruva_blocks_f ) : ?>
							<li><?php echo esc_html( $doruva_blocks_f ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( $doruva_blocks_edu ) : ?>
					<h3 class="doruva-blocks-profile__label"><?php esc_html_e( 'Education and experience', 'doruva-blocks' ); ?></h3>
					<ol class="doruva-blocks-profile__cv">
						<?php
						foreach ( $doruva_blocks_edu as $doruva_blocks_line ) :
							$doruva_blocks_parts = array_map( 'trim', explode( '·', $doruva_blocks_line, 2 ) );
							?>
							<li>
								<?php if ( 2 === count( $doruva_blocks_parts ) ) : ?>
									<span class="doruva-blocks-profile__year"><?php echo esc_html( $doruva_blocks_parts[0] ); ?></span>
									<span><?php echo esc_html( $doruva_blocks_parts[1] ); ?></span>
								<?php else : ?>
									<span><?php echo esc_html( $doruva_blocks_line ); ?></span>
								<?php endif; ?>
							</li>
						<?php endforeach; ?>
					</ol>
				<?php endif; ?>
				<?php if ( ( $doruva_blocks_btext && $doruva_blocks_book ) || ! empty( $doruva_blocks_doc['url'] ) ) : ?>
					<p class="doruva-blocks-profile__actions">
						<?php if ( $doruva_blocks_btext && $doruva_blocks_book ) : ?>
							<a class="doruva-blocks-btn" href="<?php echo esc_url( $doruva_blocks_book ); ?>"><?php echo esc_html( $doruva_blocks_btext ); ?><span class="screen-reader-text"> – <?php echo esc_html( $doruva_blocks_full ); ?></span></a>
						<?php endif; ?>
						<?php if ( ! empty( $doruva_blocks_doc['url'] ) ) : ?>
							<a class="doruva-blocks-more" href="<?php echo esc_url( $doruva_blocks_doc['url'] ); ?>"><?php echo esc_html( ! empty( $doruva_blocks_doc['linkLabel'] ) ? $doruva_blocks_doc['linkLabel'] : __( 'View profile', 'doruva-blocks' ) ); ?><?php echo doruva_blocks_arrow(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG. ?></a>
						<?php endif; ?>
					</p>
				<?php endif; ?>
			</div>
		</article>
	<?php endforeach; ?>
</div>
