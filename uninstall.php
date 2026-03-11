<?php
/**
 * Uninstall: drop custom tables.
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

require_once plugin_dir_path( __FILE__ ) . 'includes/class-ocmb-db.php';
OCMB_DB::drop_tables();
