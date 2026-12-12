<?php
/**
 * Registers assets, the block category and every block in /blocks.
 *
 * @package Doruva_Blocks
 */

defined( 'ABSPATH' ) || exit;

/**
 * Plugin bootstrap.
 */
class Doruva_Blocks_Plugin {

	/**
	 * Block folder names, in inserter order.
	 *
	 * @var string[]
	 */
	const BLOCKS = array( 'hero', 'logo-wall', 'stats', 'tabs', 'testimonials', 'case-cards', 'process', 'pricing', 'team', 'facts', 'location', 'divider', 'doctors', 'departments', 'hours', 'packages', 'products', 'swatches', 'spec-sheet', 'hotspots', 'data-sheet', 'project-grid', 'certifications', 'hse-stats', 'jobs', 'offices', 'story-grid', 'issue-toc', 'sidenote', 'author-cards', 'issue-covers', 'newsletter', 'now-list', 'reading-list', 'year-archive', 'photo-diary', 'work-grid', 'kinetic', 'marquee', 'reel', 'credits', 'awards', 'project-index', 'drawings', 'materials', 'project-data', 'menu', 'reservation', 'events', 'lookbook', 'size-guide', 'trace', 'stockists', 'price-table', 'compare', 'tour', 'changelog', 'status', 'integrations', 'request-form', 'series', 'contact-sheet', 'editions', 'link-bio', 'reels', 'feed-grid', 'promo-codes', 'media-kit' );

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'load_textdomain' ), 1 );
		add_action( 'init', array( __CLASS__, 'register' ) );
		add_filter( 'block_categories_all', array( __CLASS__, 'category' ), 10, 1 );
	}

	/**
	 * Loads translations.
	 */
	public static function load_textdomain() {
		load_plugin_textdomain( 'doruva-blocks', false, dirname( plugin_basename( DORUVA_BLOCKS_FILE ) ) . '/languages' ); // phpcs:ignore PluginCheck.CodeAnalysis.DiscouragedFunctions.load_plugin_textdomainFound -- Loads the bundled Turkish translation shipped in /languages.
	}

	/**
	 * Adds the "Doruva" inserter category.
	 *
	 * @param array $categories Categories.
	 * @return array
	 */
	public static function category( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'doruva',
				'title' => __( 'Doruva', 'doruva-blocks' ),
				'icon'  => null,
			)
		);
		return $categories;
	}

	/**
	 * Registers the shared assets and the blocks.
	 */
	public static function register() {
		wp_register_style(
			'doruva-blocks',
			DORUVA_BLOCKS_URL . 'assets/css/blocks.css',
			array(),
			DORUVA_BLOCKS_VERSION
		);
		wp_style_add_data( 'doruva-blocks', 'path', DORUVA_BLOCKS_DIR . 'assets/css/blocks.css' );

		wp_register_style(
			'doruva-blocks-editor',
			DORUVA_BLOCKS_URL . 'assets/css/editor.css',
			array(),
			DORUVA_BLOCKS_VERSION
		);

		wp_register_script(
			'doruva-blocks-view',
			DORUVA_BLOCKS_URL . 'assets/js/view.js',
			array(),
			DORUVA_BLOCKS_VERSION,
			array(
				'in_footer' => true,
				'strategy'  => 'defer',
			)
		);

		wp_add_inline_script(
			'doruva-blocks-view',
			'window.doruvaBlocksView = ' . wp_json_encode(
				array(
					'prev'  => __( 'Previous', 'doruva-blocks' ),
					'next'  => __( 'Next', 'doruva-blocks' ),
					'slide' => __( 'slide', 'doruva-blocks' ),
					'today' => __( 'Today', 'doruva-blocks' ),
					'pause' => __( 'Pause the reel', 'doruva-blocks' ),
					'play'  => __( 'Play the reel', 'doruva-blocks' ),
					'pauseBand' => __( 'Pause', 'doruva-blocks' ),
					'playBand'  => __( 'Play', 'doruva-blocks' ),
					/* translators: %s: closing time, e.g. 00:00. */
					'openNow'   => __( 'Open now · closes at %s', 'doruva-blocks' ),
					/* translators: 1: day (today, tomorrow or a weekday), 2: opening time. */
					'opensAt'   => __( 'Closed now · opens %1$s at %2$s', 'doruva-blocks' ),
					'todayLow'  => __( 'today', 'doruva-blocks' ),
					'tomorrow'  => __( 'tomorrow', 'doruva-blocks' ),
					'viewerLabel' => __( 'Image viewer', 'doruva-blocks' ),
					'viewerClose' => __( 'Close', 'doruva-blocks' ),
					'viewerPrev'  => __( 'Previous frame', 'doruva-blocks' ),
					'viewerNext'  => __( 'Next frame', 'doruva-blocks' ),
					'viewerSheet' => __( 'Contact sheet', 'doruva-blocks' ),
					/* translators: 1: frame number, 2: number of frames. */
					'viewerFrame' => __( 'Frame %1$s of %2$s', 'doruva-blocks' ),
					'viewerKeys'  => __( '← → previous and next · G contact sheet · Esc close', 'doruva-blocks' ),
					/* translators: %s: video title. */
					'reelPlay'    => __( 'Play: %s', 'doruva-blocks' ),
					/* translators: %s: video title. */
					'reelPause'   => __( 'Pause: %s', 'doruva-blocks' ),
					'feedLabel'   => __( 'Photo', 'doruva-blocks' ),
					'copyFail'    => __( 'Select the code and copy it', 'doruva-blocks' ),
				)
			) . ';',
			'before'
		);

		wp_register_script(
			'doruva-blocks-editor',
			DORUVA_BLOCKS_URL . 'assets/js/editor.js',
			array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n', 'wp-server-side-render', 'wp-data' ),
			DORUVA_BLOCKS_VERSION,
			true
		);
		wp_set_script_translations( 'doruva-blocks-editor', 'doruva-blocks', DORUVA_BLOCKS_DIR . 'languages' );
		wp_add_inline_script(
			'doruva-blocks-editor',
			'window.doruvaBlocks = ' . wp_json_encode(
				array(
					'palette' => self::palette(),
				)
			) . ';',
			'before'
		);

		foreach ( self::BLOCKS as $block ) {
			register_block_type( DORUVA_BLOCKS_DIR . 'blocks/' . $block );
		}
	}

	/**
	 * Theme palette slugs for colour pickers (falls back to a neutral set).
	 *
	 * @return array[]
	 */
	public static function palette() {
		$out = array();
		if ( function_exists( 'wp_get_global_settings' ) ) {
			$palette = wp_get_global_settings( array( 'color', 'palette' ) );
			foreach ( array( 'theme', 'custom' ) as $origin ) {
				if ( ! empty( $palette[ $origin ] ) && is_array( $palette[ $origin ] ) ) {
					foreach ( $palette[ $origin ] as $color ) {
						if ( isset( $color['slug'], $color['color'] ) ) {
							$out[] = array(
								'slug'  => $color['slug'],
								'name'  => isset( $color['name'] ) ? $color['name'] : $color['slug'],
								'color' => $color['color'],
							);
						}
					}
				}
			}
		}
		return $out;
	}
}
