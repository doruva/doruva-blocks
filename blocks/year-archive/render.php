<?php
/**
 * Year archive: published posts grouped by year on a timeline (newest first),
 * with optional milestones placed in their year and a year index.
 *
 * @package Doruva_Blocks
 *
 * @var array $attributes Block attributes.
 */

defined( 'ABSPATH' ) || exit;

$doruva_blocks_args = array(
	'post_type'           => 'post',
	'post_status'         => 'publish',
	'posts_per_page'      => 500,
	'orderby'             => 'date',
	'order'               => 'DESC',
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( ! empty( $attributes['category'] ) ) {
	$doruva_blocks_args['category_name'] = implode( ',', array_filter( array_map( 'sanitize_title', explode( ',', (string) $attributes['category'] ) ) ) );
}
$doruva_blocks_query = new WP_Query( $doruva_blocks_args );

$doruva_blocks_years = array();
foreach ( $doruva_blocks_query->posts as $doruva_blocks_post ) {
	$doruva_blocks_years[ (int) get_the_date( 'Y', $doruva_blocks_post ) ]['posts'][] = $doruva_blocks_post;
}
foreach ( (array) ( $attributes['milestones'] ?? array() ) as $doruva_blocks_ms ) {
	if ( is_array( $doruva_blocks_ms ) && ! empty( $doruva_blocks_ms['year'] ) && ! empty( $doruva_blocks_ms['text'] ) ) {
		$doruva_blocks_years[ (int) $doruva_blocks_ms['year'] ]['milestones'][] = $doruva_blocks_ms;
	}
}

if ( ! $doruva_blocks_years ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'No published posts yet.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

krsort( $doruva_blocks_years );
$doruva_blocks_limit = max( 0, (int) ( $attributes['limit'] ?? 0 ) );
if ( $doruva_blocks_limit ) {
	$doruva_blocks_years = array_slice( $doruva_blocks_years, 0, $doruva_blocks_limit, true );
}
$doruva_blocks_level   = max( 2, min( 4, (int) ( $attributes['headingLevel'] ?? 2 ) ) );
$doruva_blocks_counts  = ! isset( $attributes['showCounts'] ) || ! empty( $attributes['showCounts'] );
$doruva_blocks_section = ! isset( $attributes['showSection'] ) || ! empty( $attributes['showSection'] );
$doruva_blocks_mslabel = '' !== (string) ( $attributes['milestoneLabel'] ?? '' ) ? (string) $attributes['milestoneLabel'] : __( 'Milestone', 'doruva-blocks' );
$doruva_blocks_prefix  = ! empty( $attributes['anchor'] ) ? sanitize_html_class( $attributes['anchor'] ) . '-' : 'doruva-year-';
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-years' ) );
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( count( $doruva_blocks_years ) > 1 ) : ?>
		<nav class="doruva-blocks-years__index" aria-label="<?php esc_attr_e( 'Years', 'doruva-blocks' ); ?>">
			<ul>
				<?php foreach ( $doruva_blocks_years as $doruva_blocks_year => $doruva_blocks_group ) : ?>
					<li><a href="#<?php echo esc_attr( $doruva_blocks_prefix . $doruva_blocks_year ); ?>"><?php echo esc_html( (string) $doruva_blocks_year ); ?><?php if ( $doruva_blocks_counts && ! empty( $doruva_blocks_group['posts'] ) ) : ?> <span class="doruva-blocks-years__index-count"><?php echo esc_html( number_format_i18n( count( $doruva_blocks_group['posts'] ) ) ); ?></span><?php endif; ?></a></li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>
	<?php foreach ( $doruva_blocks_years as $doruva_blocks_year => $doruva_blocks_group ) : ?>
		<?php $doruva_blocks_n = count( $doruva_blocks_group['posts'] ?? array() ); ?>
		<section class="doruva-blocks-years__year" id="<?php echo esc_attr( $doruva_blocks_prefix . $doruva_blocks_year ); ?>">
			<h<?php echo (int) $doruva_blocks_level; ?> class="doruva-blocks-years__heading">
				<span class="doruva-blocks-years__num"><?php echo esc_html( (string) $doruva_blocks_year ); ?></span>
				<?php if ( $doruva_blocks_counts && $doruva_blocks_n ) : ?>
					<span class="doruva-blocks-years__count">
						<?php
						/* translators: %s: number of posts. */
						echo esc_html( sprintf( _n( '%s post', '%s posts', $doruva_blocks_n, 'doruva-blocks' ), number_format_i18n( $doruva_blocks_n ) ) );
						?>
					</span>
				<?php endif; ?>
			</h<?php echo (int) $doruva_blocks_level; ?>>
			<ol class="doruva-blocks-years__list">
				<?php foreach ( $doruva_blocks_group['posts'] ?? array() as $doruva_blocks_post ) : ?>
					<?php $doruva_blocks_cat = doruva_blocks_primary_category( $doruva_blocks_post->ID ); ?>
					<li class="doruva-blocks-years__post<?php echo $doruva_blocks_cat ? ' is-cat-' . esc_attr( sanitize_html_class( $doruva_blocks_cat->slug ) ) : ''; ?>">
						<time class="doruva-blocks-years__date" datetime="<?php echo esc_attr( get_the_date( 'c', $doruva_blocks_post ) ); ?>"><?php echo esc_html( date_i18n( 'j F', get_post_timestamp( $doruva_blocks_post ) ) ); ?></time>
						<a class="doruva-blocks-years__title" href="<?php echo esc_url( get_permalink( $doruva_blocks_post ) ); ?>"><?php echo esc_html( get_the_title( $doruva_blocks_post ) ); ?></a>
						<span class="doruva-blocks-years__meta">
							<?php if ( $doruva_blocks_section && $doruva_blocks_cat ) : ?>
								<span class="doruva-blocks-years__section"><?php echo esc_html( $doruva_blocks_cat->name ); ?></span>
							<?php endif; ?>
							<span class="doruva-blocks-years__time"><?php echo esc_html( doruva_blocks_minutes_label( doruva_blocks_reading_minutes( $doruva_blocks_post ) ) ); ?></span>
						</span>
					</li>
				<?php endforeach; ?>
				<?php foreach ( $doruva_blocks_group['milestones'] ?? array() as $doruva_blocks_ms ) : ?>
					<li class="doruva-blocks-years__milestone">
						<span class="doruva-blocks-years__date"><?php echo esc_html( (string) ( $doruva_blocks_ms['date'] ?? '' ) ); ?></span>
						<span class="doruva-blocks-years__ms-text"><span class="doruva-blocks-years__ms-label"><?php echo esc_html( $doruva_blocks_mslabel ); ?></span> <?php echo doruva_blocks_text( $doruva_blocks_ms['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></span>
					</li>
				<?php endforeach; ?>
			</ol>
		</section>
	<?php endforeach; ?>
</div>
