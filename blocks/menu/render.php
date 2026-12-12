<?php
/**
 * Restaurant menu: sections of dishes with descriptions, prices, diet and
 * allergen markers and seasonal tags, set like a printed menu. Optionally
 * prints Menu / MenuSection / MenuItem structured data built from the same
 * items, so the menu on the page and the menu in search can never disagree.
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
			return is_array( $item ) && ! empty( $item['name'] );
		}
	)
);

if ( ! $doruva_blocks_items ) {
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		echo '<p class="doruva-blocks-empty">' . esc_html__( 'Add dishes in the block settings.', 'doruva-blocks' ) . '</p>';
	}
	return;
}

$doruva_blocks_diets = array(
	'vg'    => array( 'VG', __( 'Vegan', 'doruva-blocks' ), 'https://schema.org/VeganDiet' ),
	'v'     => array( 'V', __( 'Vegetarian', 'doruva-blocks' ), 'https://schema.org/VegetarianDiet' ),
	'gf'    => array( 'GF', __( 'Gluten-free', 'doruva-blocks' ), 'https://schema.org/GlutenFreeDiet' ),
	'spicy' => array( '', __( 'Spicy', 'doruva-blocks' ), '' ),
);
$doruva_blocks_allergens = array(
	1  => __( 'Gluten', 'doruva-blocks' ),
	2  => __( 'Crustaceans', 'doruva-blocks' ),
	3  => __( 'Eggs', 'doruva-blocks' ),
	4  => __( 'Fish', 'doruva-blocks' ),
	5  => __( 'Peanuts', 'doruva-blocks' ),
	6  => __( 'Soy', 'doruva-blocks' ),
	7  => __( 'Milk', 'doruva-blocks' ),
	8  => __( 'Tree nuts', 'doruva-blocks' ),
	9  => __( 'Celery', 'doruva-blocks' ),
	10 => __( 'Mustard', 'doruva-blocks' ),
	11 => __( 'Sesame', 'doruva-blocks' ),
	12 => __( 'Sulphites', 'doruva-blocks' ),
	13 => __( 'Lupin', 'doruva-blocks' ),
	14 => __( 'Molluscs', 'doruva-blocks' ),
);

/* Group the dishes by section, in the order the sections are listed. */
$doruva_blocks_groups = array();
foreach ( (array) ( $attributes['sections'] ?? array() ) as $doruva_blocks_sec ) {
	if ( is_array( $doruva_blocks_sec ) && ! empty( $doruva_blocks_sec['name'] ) ) {
		$doruva_blocks_groups[ trim( (string) $doruva_blocks_sec['name'] ) ] = array(
			'note'  => (string) ( $doruva_blocks_sec['note'] ?? '' ),
			'items' => array(),
		);
	}
}
foreach ( $doruva_blocks_items as $doruva_blocks_item ) {
	$doruva_blocks_key = trim( (string) ( $doruva_blocks_item['section'] ?? '' ) );
	if ( ! isset( $doruva_blocks_groups[ $doruva_blocks_key ] ) ) {
		$doruva_blocks_groups[ $doruva_blocks_key ] = array(
			'note'  => '',
			'items' => array(),
		);
	}
	$doruva_blocks_groups[ $doruva_blocks_key ]['items'][] = $doruva_blocks_item;
}
$doruva_blocks_groups = array_filter(
	$doruva_blocks_groups,
	static function ( $group ) {
		return ! empty( $group['items'] );
	}
);

$doruva_blocks_cols    = max( 1, min( 2, (int) ( $attributes['columns'] ?? 2 ) ) );
$doruva_blocks_used    = array();
$doruva_blocks_algs    = array();
$doruva_blocks_sign    = false;
$doruva_blocks_seasonal = false;
$doruva_blocks_uid     = wp_unique_id( 'doruva-blocks-menu-' );
$doruva_blocks_wrapper = get_block_wrapper_attributes( array( 'class' => 'doruva-blocks-menu is-cols-' . $doruva_blocks_cols ) );

/** Parses "vg, gf" into known diet keys. */
$doruva_blocks_parse_diets = static function ( $value ) use ( $doruva_blocks_diets ) {
	$out = array();
	foreach ( preg_split( '/[\s,]+/', strtolower( (string) $value ) ) as $key ) {
		if ( isset( $doruva_blocks_diets[ $key ] ) ) {
			$out[] = $key;
		}
	}
	return array_values( array_unique( $out ) );
};
/** Parses "1, 7" into allergen numbers. */
$doruva_blocks_parse_algs = static function ( $value ) use ( $doruva_blocks_allergens ) {
	$out = array();
	foreach ( preg_split( '/[\s,]+/', (string) $value ) as $n ) {
		$n = absint( $n );
		if ( isset( $doruva_blocks_allergens[ $n ] ) ) {
			$out[] = $n;
		}
	}
	$out = array_values( array_unique( $out ) );
	sort( $out );
	return $out;
};
/** First number in a price string ("640", "1.150 / 2.100") as a plain decimal. */
$doruva_blocks_price_value = static function ( $price ) {
	if ( ! preg_match( '/\d[\d.,]*/', (string) $price, $m ) ) {
		return '';
	}
	$num = $m[0];
	if ( preg_match( '/,\d{1,2}$/', $num ) ) {
		$num = str_replace( array( '.', ',' ), array( '', '.' ), $num );
	} else {
		$num = str_replace( array( '.', ',' ), '', $num );
	}
	return $num;
};
?>
<div <?php echo $doruva_blocks_wrapper; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by get_block_wrapper_attributes(). ?>>
	<?php if ( ! empty( $attributes['title'] ) || ! empty( $attributes['intro'] ) ) : ?>
		<div class="doruva-blocks-menu__head">
			<?php if ( ! empty( $attributes['title'] ) ) : ?>
				<p class="doruva-blocks-menu__title" id="<?php echo esc_attr( $doruva_blocks_uid ); ?>"><?php echo doruva_blocks_text( $attributes['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
			<?php if ( ! empty( $attributes['intro'] ) ) : ?>
				<p class="doruva-blocks-menu__intro"><?php echo doruva_blocks_text( $attributes['intro'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<div class="doruva-blocks-menu__sections">
		<?php foreach ( $doruva_blocks_groups as $doruva_blocks_name => $doruva_blocks_group ) : ?>
			<section class="doruva-blocks-menu__section">
				<?php if ( '' !== $doruva_blocks_name ) : ?>
					<h3 class="doruva-blocks-menu__section-title"><?php echo esc_html( $doruva_blocks_name ); ?></h3>
				<?php endif; ?>
				<?php if ( '' !== $doruva_blocks_group['note'] ) : ?>
					<p class="doruva-blocks-menu__section-note"><?php echo doruva_blocks_text( $doruva_blocks_group['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
				<?php endif; ?>
				<ul class="doruva-blocks-menu__list" role="list">
					<?php
					foreach ( $doruva_blocks_group['items'] as $doruva_blocks_item ) :
						$doruva_blocks_d = $doruva_blocks_parse_diets( $doruva_blocks_item['diet'] ?? '' );
						$doruva_blocks_a = $doruva_blocks_parse_algs( $doruva_blocks_item['allergens'] ?? '' );
						$doruva_blocks_used = array_merge( $doruva_blocks_used, $doruva_blocks_d );
						$doruva_blocks_algs = array_merge( $doruva_blocks_algs, $doruva_blocks_a );
						$doruva_blocks_is_sign = ! empty( $doruva_blocks_item['signature'] );
						$doruva_blocks_sign = $doruva_blocks_sign || $doruva_blocks_is_sign;
						$doruva_blocks_tag = trim( (string) ( $doruva_blocks_item['tag'] ?? '' ) );
						?>
						<li class="doruva-blocks-menu__item<?php echo $doruva_blocks_is_sign ? ' is-signature' : ''; ?>">
							<div class="doruva-blocks-menu__line">
								<span class="doruva-blocks-menu__name">
									<?php if ( $doruva_blocks_is_sign ) : ?>
										<span class="doruva-blocks-menu__star" aria-hidden="true">✦</span><span class="screen-reader-text"><?php esc_html_e( 'Chef’s signature:', 'doruva-blocks' ); ?> </span>
									<?php endif; ?>
									<?php echo doruva_blocks_text( $doruva_blocks_item['name'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
									<?php foreach ( $doruva_blocks_d as $doruva_blocks_key ) : ?>
										<abbr class="doruva-blocks-menu__diet is-<?php echo esc_attr( $doruva_blocks_key ); ?>" title="<?php echo esc_attr( $doruva_blocks_diets[ $doruva_blocks_key ][1] ); ?>">
											<?php if ( 'spicy' === $doruva_blocks_key ) : ?>
												<svg viewBox="0 0 12 14" width="10" height="12" aria-hidden="true" focusable="false"><path d="M6 1c.5 2.6 4.5 4 4.5 7.6A4.5 4.5 0 0 1 1.5 8.6C1.5 6.8 2.6 5.6 3.6 5c0 1.4.6 2.2 1.5 2.4C4.6 5.2 5 3 6 1z" fill="currentColor"/></svg><span class="screen-reader-text"><?php echo esc_html( $doruva_blocks_diets[ $doruva_blocks_key ][1] ); ?></span>
											<?php else : ?>
												<?php echo esc_html( $doruva_blocks_diets[ $doruva_blocks_key ][0] ); ?>
											<?php endif; ?>
										</abbr>
									<?php endforeach; ?>
								</span>
								<span class="doruva-blocks-menu__dots" aria-hidden="true"></span>
								<?php if ( ! empty( $doruva_blocks_item['price'] ) ) : ?>
									<span class="doruva-blocks-menu__price"><?php echo esc_html( $doruva_blocks_item['price'] ); ?></span>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $doruva_blocks_item['description'] ) || $doruva_blocks_tag || $doruva_blocks_a ) : ?>
								<p class="doruva-blocks-menu__desc">
									<?php if ( $doruva_blocks_tag ) : ?>
										<?php $doruva_blocks_seasonal = true; ?>
										<span class="doruva-blocks-menu__tag"><?php echo esc_html( $doruva_blocks_tag ); ?></span>
									<?php endif; ?>
									<?php echo doruva_blocks_text( $doruva_blocks_item['description'] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?>
									<?php if ( $doruva_blocks_a ) : ?>
										<span class="doruva-blocks-menu__alg" title="<?php echo esc_attr( implode( ', ', array_map( static function ( $n ) use ( $doruva_blocks_allergens ) { return $doruva_blocks_allergens[ $n ]; }, $doruva_blocks_a ) ) ); ?>"><span class="screen-reader-text"><?php esc_html_e( 'Allergens:', 'doruva-blocks' ); ?> </span><?php echo esc_html( implode( ' · ', $doruva_blocks_a ) ); ?></span>
									<?php endif; ?>
								</p>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>
		<?php endforeach; ?>
	</div>
	<?php
	$doruva_blocks_used = array_values( array_unique( $doruva_blocks_used ) );
	$doruva_blocks_algs = array_values( array_unique( $doruva_blocks_algs ) );
	sort( $doruva_blocks_algs );
	if ( ! empty( $attributes['showLegend'] ) && ( $doruva_blocks_used || $doruva_blocks_algs || $doruva_blocks_sign ) ) :
		?>
		<div class="doruva-blocks-menu__legend">
			<ul role="list">
				<?php if ( $doruva_blocks_sign ) : ?>
					<li><span class="doruva-blocks-menu__star" aria-hidden="true">✦</span> <?php esc_html_e( 'Chef’s signature', 'doruva-blocks' ); ?></li>
				<?php endif; ?>
				<?php foreach ( array_keys( $doruva_blocks_diets ) as $doruva_blocks_key ) : ?>
					<?php if ( in_array( $doruva_blocks_key, $doruva_blocks_used, true ) ) : ?>
						<li><span class="doruva-blocks-menu__diet is-<?php echo esc_attr( $doruva_blocks_key ); ?>" aria-hidden="true"><?php echo 'spicy' === $doruva_blocks_key ? '<svg viewBox="0 0 12 14" width="10" height="12" aria-hidden="true" focusable="false"><path d="M6 1c.5 2.6 4.5 4 4.5 7.6A4.5 4.5 0 0 1 1.5 8.6C1.5 6.8 2.6 5.6 3.6 5c0 1.4.6 2.2 1.5 2.4C4.6 5.2 5 3 6 1z" fill="currentColor"/></svg>' : esc_html( $doruva_blocks_diets[ $doruva_blocks_key ][0] ); ?></span> <?php echo esc_html( $doruva_blocks_diets[ $doruva_blocks_key ][1] ); ?></li>
					<?php endif; ?>
				<?php endforeach; ?>
			</ul>
			<?php if ( $doruva_blocks_algs ) : ?>
				<p class="doruva-blocks-menu__alglegend">
					<strong><?php esc_html_e( 'Allergens', 'doruva-blocks' ); ?></strong>
					<?php
					echo esc_html(
						implode(
							' · ',
							array_map(
								static function ( $n ) use ( $doruva_blocks_allergens ) {
									return $n . ' ' . $doruva_blocks_allergens[ $n ];
								},
								$doruva_blocks_algs
							)
						)
					);
					?>
				</p>
			<?php endif; ?>
		</div>
	<?php endif; ?>
	<?php if ( ! empty( $attributes['note'] ) ) : ?>
		<p class="doruva-blocks-menu__note"><?php echo doruva_blocks_text( $attributes['note'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wp_kses(). ?></p>
	<?php endif; ?>
	<?php
	if ( ! empty( $attributes['schema'] ) && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST ) && is_singular() ) :
		$doruva_blocks_currency = strtoupper( preg_replace( '/[^A-Za-z]/', '', (string) ( $attributes['currency'] ?? 'TRY' ) ) );
		$doruva_blocks_currency = $doruva_blocks_currency ? $doruva_blocks_currency : 'TRY';
		$doruva_blocks_sid      = sanitize_title( ! empty( $attributes['schemaId'] ) ? $attributes['schemaId'] : ( ! empty( $attributes['title'] ) ? wp_strip_all_tags( $attributes['title'] ) : 'menu' ) );
		$doruva_blocks_menu     = array(
			'@context'       => 'https://schema.org',
			'@type'          => 'Menu',
			'@id'            => get_permalink() . '#' . $doruva_blocks_sid,
			'name'           => wp_strip_all_tags( (string) ( $attributes['title'] ?? '' ) ),
			'url'            => get_permalink(),
			'inLanguage'     => get_bloginfo( 'language' ),
			'hasMenuSection' => array(),
		);
		if ( '' === $doruva_blocks_menu['name'] ) {
			unset( $doruva_blocks_menu['name'] );
		}
		if ( ! empty( $attributes['intro'] ) ) {
			$doruva_blocks_menu['description'] = wp_strip_all_tags( $attributes['intro'] );
		}
		foreach ( $doruva_blocks_groups as $doruva_blocks_name => $doruva_blocks_group ) {
			$doruva_blocks_section = array(
				'@type'       => 'MenuSection',
				'name'        => '' !== $doruva_blocks_name ? $doruva_blocks_name : __( 'Menu', 'doruva-blocks' ),
				'hasMenuItem' => array(),
			);
			if ( '' !== $doruva_blocks_group['note'] ) {
				$doruva_blocks_section['description'] = wp_strip_all_tags( $doruva_blocks_group['note'] );
			}
			foreach ( $doruva_blocks_group['items'] as $doruva_blocks_item ) {
				$doruva_blocks_mi = array(
					'@type' => 'MenuItem',
					'name'  => wp_strip_all_tags( $doruva_blocks_item['name'] ),
				);
				if ( ! empty( $doruva_blocks_item['description'] ) ) {
					$doruva_blocks_mi['description'] = wp_strip_all_tags( $doruva_blocks_item['description'] );
				}
				$doruva_blocks_val = $doruva_blocks_price_value( $doruva_blocks_item['price'] ?? '' );
				if ( '' !== $doruva_blocks_val ) {
					$doruva_blocks_mi['offers'] = array(
						'@type'         => 'Offer',
						'price'         => $doruva_blocks_val,
						'priceCurrency' => $doruva_blocks_currency,
					);
				}
				$doruva_blocks_sd = array();
				foreach ( $doruva_blocks_parse_diets( $doruva_blocks_item['diet'] ?? '' ) as $doruva_blocks_key ) {
					if ( $doruva_blocks_diets[ $doruva_blocks_key ][2] ) {
						$doruva_blocks_sd[] = $doruva_blocks_diets[ $doruva_blocks_key ][2];
					}
				}
				if ( $doruva_blocks_sd ) {
					$doruva_blocks_mi['suitableForDiet'] = 1 === count( $doruva_blocks_sd ) ? $doruva_blocks_sd[0] : $doruva_blocks_sd;
				}
				$doruva_blocks_section['hasMenuItem'][] = $doruva_blocks_mi;
			}
			$doruva_blocks_menu['hasMenuSection'][] = $doruva_blocks_section;
		}
		/**
		 * Filters the Menu structured data printed by the Restaurant menu block.
		 *
		 * @param array $doruva_blocks_menu Menu node.
		 * @param array $attributes         Block attributes.
		 */
		$doruva_blocks_menu = apply_filters( 'doruva_blocks_menu_schema', $doruva_blocks_menu, $attributes );
		if ( $doruva_blocks_menu ) {
			echo '<script type="application/ld+json">' . wp_json_encode( $doruva_blocks_menu, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>';
		}
	endif;
	?>
</div>
