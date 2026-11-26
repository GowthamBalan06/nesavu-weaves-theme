<?php
/**
 * Supplier Import, built into the theme.
 *
 * Same code as the "Nesavu Supplier Import" plugin. If that plugin is still
 * active, the plugin is used and this copy stays off, so nothing loads twice.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

if ( defined( 'NWS_VERSION' ) ) {
	return; // The separate plugin is active.
}

define( 'NWS_VERSION', '1.1.4' );
define( 'NWS_DIR', __DIR__ );
define( 'NWS_URL', trailingslashit( get_template_directory_uri() ) . 'inc/supplier-import/' );
define( 'NWS_BUNDLED', true );

require_once NWS_DIR . '/includes/lib.php';
require_once NWS_DIR . '/includes/settings.php';
require_once NWS_DIR . '/includes/store.php';
require_once NWS_DIR . '/includes/admin-page.php';
require_once NWS_DIR . '/includes/product-admin.php';
require_once NWS_DIR . '/includes/expire.php';

// Daily clean-up of unfinished uploads (themes have no activation hook, so check on admin load).
add_action(
	'admin_init',
	function () {
		if ( ! wp_next_scheduled( 'nws_cleanup' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'nws_cleanup' );
		}
	}
);
add_action(
	'switch_theme',
	function () {
		wp_clear_scheduled_hook( 'nws_cleanup' );
	}
);
add_action( 'nws_cleanup', 'nws_cleanup_old_batches' );

// After an update: re-scan products whose photos could not be read before (e.g. GD was off).
add_action(
	'admin_init',
	function () {
		if ( version_compare( (string) get_option( 'nws_db_version', '0' ), '1.0.3', '>=' ) ) {
			return;
		}
		if ( nws_gd_ok() ) {
			global $wpdb;
			$wpdb->query( "DELETE FROM {$wpdb->postmeta} WHERE meta_key = '_nws_sigs' AND meta_value = '[]'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
			update_option( 'nws_db_version', NWS_VERSION, false );
		}
	}
);
