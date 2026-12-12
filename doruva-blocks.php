<?php
/**
 * Plugin Name:       Doruva Blocks
 * Plugin URI:        https://doruva.com/en/products/wordpress-plugins/doruva-blocks/
 * Description:       Server-rendered design blocks for agency sites: corporate, clinic, product, engineering, magazine, blog, agency, architecture, restaurant, fashion, software, photography and content-creator blocks. Edited from the block sidebar, so content never breaks in the editor.
 * Version:           1.12.2
 * Requires at least: 6.4
 * Requires PHP:      7.4
 * Author:            Doruva
 * Author URI:        https://doruva.com
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       doruva-blocks
 * Domain Path:       /languages
 *
 * @package Doruva_Blocks
 */

defined( 'ABSPATH' ) || exit;

define( 'DORUVA_BLOCKS_VERSION', '1.12.2' );
define( 'DORUVA_BLOCKS_FILE', __FILE__ );
define( 'DORUVA_BLOCKS_DIR', plugin_dir_path( __FILE__ ) );
define( 'DORUVA_BLOCKS_URL', plugin_dir_url( __FILE__ ) );

require_once DORUVA_BLOCKS_DIR . 'includes/helpers.php';
require_once DORUVA_BLOCKS_DIR . 'includes/class-plugin.php';
require_once DORUVA_BLOCKS_DIR . 'includes/class-avatars.php';

add_action( 'plugins_loaded', array( 'Doruva_Blocks_Plugin', 'init' ) );
add_action( 'plugins_loaded', array( 'Doruva_Blocks_Avatars', 'init' ) );
