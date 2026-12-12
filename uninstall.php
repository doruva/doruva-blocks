<?php
/**
 * Uninstall: removes the local profile photo setting from all users.
 * Block content in posts is left untouched (it is the site owner's content).
 *
 * @package Doruva_Blocks
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

delete_metadata( 'user', 0, 'doruva_blocks_avatar_id', '', true );
