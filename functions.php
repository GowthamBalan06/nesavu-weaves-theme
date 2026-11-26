<?php
/**
 * Nesavu Weaves theme bootstrap (internal prefix: mh_).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

define( 'MH_VERSION', '3.4.0' );
define( 'MH_DIR', get_template_directory() );
define( 'MH_URI', get_template_directory_uri() );

$mh_includes = array(
	'inc/defaults.php',
	'inc/helpers.php',
	'inc/setup.php',
	'inc/enqueue.php',
	'inc/customizer.php',
	'inc/menus.php',
	'inc/forms.php',
	'inc/intro.php',
	'inc/cookie-consent.php',
	'inc/seo.php',
	'inc/admin/setup-page.php',
	'inc/admin/store-policy.php',
);

foreach ( $mh_includes as $mh_file ) {
	require_once MH_DIR . '/' . $mh_file;
}

/**
 * WooCommerce integration (loaded only when WooCommerce is active).
 */
if ( class_exists( 'WooCommerce' ) ) {
	require_once MH_DIR . '/inc/woocommerce/setup.php';
	require_once MH_DIR . '/inc/woocommerce/template-functions.php';
	require_once MH_DIR . '/inc/woocommerce/product-fields.php';
	require_once MH_DIR . '/inc/woocommerce/term-fields.php';
	require_once MH_DIR . '/inc/woocommerce/filters.php';
	require_once MH_DIR . '/inc/woocommerce/wishlist.php';
	require_once MH_DIR . '/inc/woocommerce/ajax.php';
	require_once MH_DIR . '/inc/woocommerce/mini-cart.php';
	require_once MH_DIR . '/inc/woocommerce/account.php';
	require_once MH_DIR . '/inc/integrations/shiprocket.php';
	require_once MH_DIR . '/inc/integrations/tracking.php';

	// Pick a Silk, One weave many colours, WhatsApp to Order.
	require_once MH_DIR . '/inc/nw-sections.php';

	// Supplier Import (WhatsApp album → products). Products → Supplier Import.
	require_once MH_DIR . '/inc/supplier-import/loader.php';
}

/**
 * Elementor widgets (loaded only when Elementor is active).
 */
if ( did_action( 'elementor/loaded' ) ) {
	require_once MH_DIR . '/inc/elementor/loader.php';
}
