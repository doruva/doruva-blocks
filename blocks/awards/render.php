<?php
/**
 * Awards list: year, programme (with its mark), category, project and level.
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
			return is_array( $item ) && ! empty( $item['award'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add awards in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_marks    = ! empty( $attributes['showMarks'] );
$doruva_blocks_programs = array();
$doruva_blocks_years    = array();
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_programs[ strtolower( trim( (string) $doruva_blocks_item['award'] ) ) ] = true;
	if ( ! empty( $doruva_blocks_item['year'] ) ) {
		$doruva_blocks_years[] = (int) $doruva_blocks_item['year'];
	}
}

$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-awards' . ( $doruva_blocks_marks ? ' has-marks' : '' ) ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['showSummary'] ) ) : ?>
		<p class="doruva-blocks-awards__summary">
			<strong><?php echo esc_html( number_format_i18n( count( $doruva_blocks_items ) ) ); ?></strong>
			<?php
			echo esc_html(
				sprintf(
					/* translators: 1: number of award programmes, 2: first year, 3: last year. */
					_n( 'awards from %1$d programme, %2$d–%3$d', 'awards from %1$d programmes, %2$d–%3$d', count( $doruva_blocks_programs ), 'doruva-blocks' ),
					count( $doruva_blocks_programs ),
					$doruva_blocks_years ? min( $doruva_blocks_years ) : 0,
					$doruva_blocks_years ? max( $doruva_blocks_years ) : 0
				)
			);
			?>
		</p>
	<?php endif; ?>
	<ul class="doruva-blocks-awards__list" role="list">
		<?php
		foreach ( $doruva_blocks_items as $doruva_blocks_item ) :
			$doruva_blocks_svg = $doruva_blocks_marks ? doruva_blocks_svg( $doruva_blocks_item['svg'] ?? '' ) : '';
			$doruva_blocks_url = (string) ( $doruva_blocks_item['url'] ?? '' );
			?>
			<li class="doruva-blocks-awards__item">
				<span class="doruva-blocks-awards__year"><?php echo esc_html( $doruva_blocks_item['year'] ?? '' ); ?></span>
				<span class="doruva-blocks-awards__award">
					<?php if ( $doruva_blocks_svg ) : ?>
						<span class="doruva-blocks-awards__mark" aria-hidden="true"><?php echo $doruva_blocks_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- doruva_blocks_svg(). ?></span>
					<?php endif; ?>
					<span><?php echo esc_html( $doruva_blocks_item['award'] ); ?></span>
				</span>
				<span class="doruva-blocks-awards__category"><?php echo esc_html( $doruva_blocks_item['category'] ?? '' ); ?></span>
				<span class="doruva-blocks-awards__project">
					<?php if ( $doruva_blocks_url && ! empty( $doruva_blocks_item['project'] ) ) : ?>
						<a href="<?php echo esc_url( $doruva_blocks_url ); ?>"><?php echo esc_html( $doruva_blocks_item['project'] ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $doruva_blocks_item['project'] ?? '' ); ?>
					<?php endif; ?>
				</span>
				<?php if ( ! empty( $doruva_blocks_item['level'] ) ) : ?>
					<span class="doruva-blocks-awards__level"><?php echo esc_html( $doruva_blocks_item['level'] ); ?></span>
				<?php endif; ?>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
