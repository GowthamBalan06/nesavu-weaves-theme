<?php
/**
 * Appearance → Nesavu Setup: requirements check, one-click demo import, helpers.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

if ( is_admin() || wp_doing_ajax() ) {
	require_once MH_DIR . '/inc/admin/demo-import.php';
	require_once MH_DIR . '/inc/admin/catalog-data.php';
	require_once MH_DIR . '/inc/admin/catalog-update.php';
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Nesavu Weaves Setup', 'nesavu-weaves' ), __( 'Nesavu Setup', 'nesavu-weaves' ), 'manage_options', 'mh-setup', 'mh_render_setup_page' );
	}
);

/**
 * Redirect to the setup screen right after activating the theme.
 */
add_action(
	'after_switch_theme',
	function () {
		if ( ! get_option( 'mh_demo_imported' ) ) {
			set_transient( 'mh_setup_redirect', 1, 60 );
		}
	}
);
add_action(
	'admin_init',
	function () {
		if ( get_transient( 'mh_setup_redirect' ) && current_user_can( 'manage_options' ) && ! wp_doing_ajax() ) {
			delete_transient( 'mh_setup_redirect' );
			wp_safe_redirect( admin_url( 'themes.php?page=mh-setup' ) );
			exit;
		}
	}
);

/**
 * Admin notice until the demo was imported.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( ! current_user_can( 'manage_options' ) || ( $screen && 'appearance_page_mh-setup' === $screen->id ) || get_option( 'mh_demo_imported' ) || get_option( 'mh_setup_dismissed' ) ) {
			return;
		}
		printf(
			'<div class="notice notice-info is-dismissible"><p><strong>%1$s</strong> %2$s <a class="button button-primary" style="margin-left:8px" href="%3$s">%4$s</a></p></div>',
			esc_html__( 'Nesavu Weaves theme:', 'nesavu-weaves' ),
			esc_html__( 'finish setup and import the demo design in one click.', 'nesavu-weaves' ),
			esc_url( admin_url( 'themes.php?page=mh-setup' ) ),
			esc_html__( 'Open setup', 'nesavu-weaves' )
		);
	}
);

add_action(
	'admin_post_mh_remove_demo_products',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_remove_demo_products' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		$ids = get_posts(
			array(
				'post_type'      => 'product',
				'post_status'    => 'any',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_mh_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value'     => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$removed = 0;
		foreach ( $ids as $id ) {
			$product = function_exists( 'wc_get_product' ) ? wc_get_product( $id ) : null;
			if ( $product ) {
				foreach ( $product->get_children() as $child_id ) {
					wp_delete_post( $child_id, true );
				}
				$product->delete( true );
				++$removed;
			}
		}
		if ( function_exists( 'wc_delete_product_transients' ) ) {
			wc_delete_product_transients();
		}
		wp_safe_redirect( admin_url( 'themes.php?page=mh-setup&demo_removed=' . $removed ) );
		exit;
	}
);

add_action(
	'admin_post_mh_reset_tiles',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_reset_tiles' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		$n = function_exists( 'mh_reset_home_tiles' ) ? mh_reset_home_tiles() : 0;
		wp_safe_redirect( admin_url( 'themes.php?page=mh-setup&tiles=' . (int) $n ) );
		exit;
	}
);

add_action(
	'admin_post_mh_apply_story',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_apply_story' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		if ( ! function_exists( 'mh_rebuild_our_story_page' ) && file_exists( MH_DIR . '/inc/elementor/demo-pages.php' ) ) {
			require_once MH_DIR . '/inc/elementor/demo-pages.php';
		}
		$ok = function_exists( 'mh_rebuild_our_story_page' ) && mh_rebuild_our_story_page();
		wp_safe_redirect( admin_url( 'themes.php?page=mh-setup&story=' . ( $ok ? '1' : '0' ) ) );
		exit;
	}
);

add_action(
	'admin_post_mh_classic_pages',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_classic_pages' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		if ( function_exists( 'mh_convert_cart_checkout_to_classic' ) ) {
			mh_convert_cart_checkout_to_classic();
		}
		wp_safe_redirect( admin_url( 'themes.php?page=mh-setup&classic=1' ) );
		exit;
	}
);

/**
 * Plugin install / activate link.
 *
 * @param string $slug Plugin slug.
 * @param string $file Main file.
 * @return array [ state, url ]
 */
function mh_plugin_state( $slug, $file ) {
	if ( ! function_exists( 'get_plugins' ) ) {
		require_once ABSPATH . 'wp-admin/includes/plugin.php';
	}
	if ( 0 === strpos( $slug, 'search:' ) ) {
		return array( 'missing', admin_url( 'plugin-install.php?tab=search&type=term&s=' . rawurlencode( substr( $slug, 7 ) ) ) );
	}
	$plugins = get_plugins();
	if ( is_plugin_active( $file ) ) {
		return array( 'active', '' );
	}
	if ( isset( $plugins[ $file ] ) ) {
		return array( 'installed', wp_nonce_url( admin_url( 'plugins.php?action=activate&plugin=' . rawurlencode( $file ) ), 'activate-plugin_' . $file ) );
	}
	return array( 'missing', wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=' . $slug ), 'install-plugin_' . $slug ) );
}

/**
 * Razorpay / COD / Shiprocket status rows for the setup page.
 *
 * @return array
 */
function mh_integration_status() {
	$rows = array();
	$rzp  = mh_plugin_state( 'woo-razorpay', 'woo-razorpay/woo-razorpay.php' );
	$set  = (array) get_option( 'woocommerce_razorpay_settings', array() );
	$key  = isset( $set['key_id'] ) ? (string) $set['key_id'] : '';
	if ( 'active' !== $rzp[0] ) {
		$rows[] = array( 'name' => 'Razorpay', 'text' => __( 'Install the official "Razorpay for WooCommerce" plugin.', 'nesavu-weaves' ), 'state' => __( 'Not installed', 'nesavu-weaves' ), 'pill' => 'no', 'url' => $rzp[1], 'button' => 'installed' === $rzp[0] ? __( 'Activate', 'nesavu-weaves' ) : __( 'Install', 'nesavu-weaves' ) );
	} else {
		$enabled = isset( $set['enabled'] ) && 'yes' === $set['enabled'];
		$mode    = 0 === strpos( $key, 'rzp_live_' ) ? __( 'Live', 'nesavu-weaves' ) : ( 0 === strpos( $key, 'rzp_test_' ) ? __( 'Test mode', 'nesavu-weaves' ) : '' );
		$rows[]  = array(
			'name'   => 'Razorpay',
			'text'   => $key ? __( 'Paste Live keys (rzp_live_…) before you start selling.', 'nesavu-weaves' ) : __( 'Add your Key ID and Key Secret (Razorpay Dashboard → Account & Settings → API Keys).', 'nesavu-weaves' ),
			'state'  => ( $enabled && $key ) ? $mode : __( 'Needs keys', 'nesavu-weaves' ),
			'pill'   => ( $enabled && $key ) ? ( 'Live' === $mode ? 'ok' : 'warn' ) : 'no',
			'url'    => admin_url( 'admin.php?page=wc-settings&tab=checkout&section=razorpay' ),
			'button' => __( 'Settings', 'nesavu-weaves' ),
		);
	}
	$cod    = (array) get_option( 'woocommerce_cod_settings', array() );
	$rows[] = array(
		'name'   => __( 'Cash on delivery', 'nesavu-weaves' ),
		'text'   => __( 'Optional – WooCommerce built-in.', 'nesavu-weaves' ),
		'state'  => ( isset( $cod['enabled'] ) && 'yes' === $cod['enabled'] ) ? __( 'On', 'nesavu-weaves' ) : __( 'Off', 'nesavu-weaves' ),
		'pill'   => ( isset( $cod['enabled'] ) && 'yes' === $cod['enabled'] ) ? 'ok' : 'warn',
		'url'    => admin_url( 'admin.php?page=wc-settings&tab=checkout&section=cod' ),
		'button' => __( 'Settings', 'nesavu-weaves' ),
	);
	if ( function_exists( 'mh_trk_meta' ) ) {
		$bits   = array_filter( array( mh_trk_meta() ? 'Pixel' : '', mh_trk_capi() ? 'CAPI' : '', mh_trk_ga() ? 'GA4' : '' ) );
		$rows[] = array(
			'name'   => __( 'Meta Pixel & Google Analytics', 'nesavu-weaves' ),
			'text'   => __( 'Ad tracking, Conversions API and the catalog feed for Meta catalog ads.', 'nesavu-weaves' ),
			'state'  => $bits ? implode( ' + ', $bits ) : __( 'Not set up', 'nesavu-weaves' ),
			'pill'   => mh_trk_capi() && mh_trk_ga() ? 'ok' : ( $bits ? 'warn' : 'no' ),
			'url'    => admin_url( 'admin.php?page=mh-tracking' ),
			'button' => __( 'Set up', 'nesavu-weaves' ),
		);
	}
	if ( function_exists( 'mh_sr_ready' ) ) {
		$ok     = mh_sr_ready() && get_transient( 'mh_sr_token' );
		$rows[] = array(
			'name'   => 'Shiprocket',
			'text'   => __( 'Built into the theme: live PIN code check, order push, tracking & webhook.', 'nesavu-weaves' ),
			'state'  => $ok ? __( 'Connected', 'nesavu-weaves' ) : ( mh_sr_ready() ? __( 'Saved – test it', 'nesavu-weaves' ) : __( 'Not set up', 'nesavu-weaves' ) ),
			'pill'   => $ok ? 'ok' : ( mh_sr_ready() ? 'warn' : 'no' ),
			'url'    => admin_url( 'admin.php?page=mh-shiprocket' ),
			'button' => __( 'Set up', 'nesavu-weaves' ),
		);
	}
	return $rows;
}

/**
 * Render the setup page.
 */
function mh_render_setup_page() {
	$plugins = array(
		array( 'woocommerce', 'woocommerce/woocommerce.php', 'WooCommerce', __( 'Required – shop, cart, checkout.', 'nesavu-weaves' ) ),
		array( 'elementor', 'elementor/elementor.php', 'Elementor', __( 'Required for editing Home, Our Story, Contact and FAQ (free version is enough).', 'nesavu-weaves' ) ),
	);
	$imported = get_option( 'mh_demo_imported' );
	$cart     = function_exists( 'wc_get_page_id' ) ? get_post( wc_get_page_id( 'cart' ) ) : null;
	$classic  = $cart && false !== strpos( $cart->post_content, '[woocommerce_cart' );
	?>
	<div class="wrap mh-setup">
		<style>
			.mh-setup{max-width:980px}
			.mh-setup .mh-hero{background:#6b1124;color:#fbf9f5;border-radius:10px;padding:28px 32px;margin:16px 0 24px;position:relative;overflow:hidden}
			.mh-setup .mh-hero h1{color:#fbf9f5;font-family:Georgia,serif;font-weight:400;font-size:30px;margin:0 0 6px;letter-spacing:.06em;text-transform:uppercase}
			.mh-setup .mh-hero p{margin:0;color:#ffdf98;font-size:14px}
			.mh-setup .mh-grid{display:grid;grid-template-columns:1fr 1fr;gap:20px}
			.mh-setup .mh-box{background:#fff;border:1px solid #dcc0c1;border-radius:10px;padding:22px 24px}
			.mh-setup .mh-box h2{margin-top:0;font-family:Georgia,serif;font-weight:400;color:#4a0012}
			.mh-setup table{width:100%;border-collapse:collapse}
			.mh-setup td{padding:9px 0;border-bottom:1px solid #f0e6e6;vertical-align:top}
			.mh-pill{display:inline-block;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.06em}
			.mh-pill.ok{background:#c3ebdc;color:#002018}.mh-pill.warn{background:#ffdf98;color:#5a4300}.mh-pill.no{background:#ffdad6;color:#93000a}
			.mh-progress{height:8px;background:#efeeea;border-radius:8px;overflow:hidden;margin:14px 0 8px}
			.mh-progress span{display:block;height:100%;width:0;background:#6b1124;transition:width .3s}
			.mh-log{font-size:13px;color:#564243;margin:0;padding-left:18px}
			.mh-steps li{margin-bottom:6px}
			@media(max-width:900px){.mh-setup .mh-grid{grid-template-columns:1fr}}
		</style>
		<h1 class="screen-reader-text">Nesavu Weaves Setup</h1>
		<hr class="wp-header-end">
		<div class="mh-hero">
			<h1>Nesavu Weaves</h1>
			<p><?php esc_html_e( 'Elampillai saree WooCommerce theme – setup & demo import', 'nesavu-weaves' ); ?></p>
		</div>

		<?php if ( isset( $_GET['classic'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification.Recommended ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Cart and Checkout pages now use the theme design.', 'nesavu-weaves' ); ?></p></div>
		<?php endif; ?>

		<div class="mh-grid">
			<div class="mh-box">
				<h2><?php esc_html_e( '1. Plugins', 'nesavu-weaves' ); ?></h2>
				<table>
					<?php foreach ( $plugins as $plugin ) : ?>
						<?php $state = mh_plugin_state( $plugin[0], $plugin[1] ); ?>
						<tr>
							<td><strong><?php echo esc_html( $plugin[2] ); ?></strong><br><span style="color:#564243;font-size:12px"><?php echo esc_html( $plugin[3] ); ?></span></td>
							<td style="text-align:right;white-space:nowrap">
								<?php if ( 'active' === $state[0] ) : ?>
									<span class="mh-pill ok"><?php esc_html_e( 'Active', 'nesavu-weaves' ); ?></span>
								<?php elseif ( 'installed' === $state[0] ) : ?>
									<a class="button" href="<?php echo esc_url( $state[1] ); ?>"><?php esc_html_e( 'Activate', 'nesavu-weaves' ); ?></a>
								<?php else : ?>
									<a class="button" href="<?php echo esc_url( $state[1] ); ?>"><?php esc_html_e( 'Install', 'nesavu-weaves' ); ?></a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			</div>

			<div class="mh-box">
				<h2><?php esc_html_e( 'Payments, Shipping & Ads', 'nesavu-weaves' ); ?></h2>
				<table>
					<?php foreach ( mh_integration_status() as $row ) : ?>
						<tr>
							<td><strong><?php echo esc_html( $row['name'] ); ?></strong><br><span style="color:#564243;font-size:12px"><?php echo esc_html( $row['text'] ); ?></span></td>
							<td style="text-align:right;white-space:nowrap">
								<span class="mh-pill <?php echo esc_attr( $row['pill'] ); ?>"><?php echo esc_html( $row['state'] ); ?></span><br>
								<?php if ( $row['url'] ) : ?>
									<a class="button" style="margin-top:6px" href="<?php echo esc_url( $row['url'] ); ?>"><?php echo esc_html( $row['button'] ); ?></a>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</table>
			</div>

			<div class="mh-box">
				<h2><?php esc_html_e( '2. Import demo design', 'nesavu-weaves' ); ?></h2>
				<p><?php esc_html_e( 'Creates the categories & subcategories, 20 demo products with dummy images, the Home / Our Story / Contact / FAQ pages (Elementor), policy pages, the mega menu and footer menus – exactly like the Stitch design.', 'nesavu-weaves' ); ?></p>
				<?php if ( $imported ) : ?>
					<p><span class="mh-pill ok"><?php esc_html_e( 'Imported', 'nesavu-weaves' ); ?></span> <?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $imported ) ); ?> – <?php esc_html_e( 'running it again only adds what is missing.', 'nesavu-weaves' ); ?></p>
				<?php endif; ?>
				<p>
					<button type="button" class="button button-primary button-hero" id="mh-run-import" <?php disabled( ! class_exists( 'WooCommerce' ) ); ?>><?php esc_html_e( 'Import demo content', 'nesavu-weaves' ); ?></button>
				</p>
				<?php if ( ! class_exists( 'WooCommerce' ) ) : ?>
					<p><span class="mh-pill no"><?php esc_html_e( 'Activate WooCommerce first', 'nesavu-weaves' ); ?></span></p>
				<?php elseif ( ! did_action( 'elementor/loaded' ) ) : ?>
					<p><span class="mh-pill warn"><?php esc_html_e( 'Activate Elementor first to get the designed pages', 'nesavu-weaves' ); ?></span></p>
				<?php endif; ?>
				<div class="mh-progress" hidden><span></span></div>
				<ol class="mh-log mh-steps" id="mh-import-log"></ol>
				<?php
				$mh_demo_left = function_exists( 'wc_get_products' ) ? count( get_posts( array( 'post_type' => 'product', 'post_status' => 'any', 'posts_per_page' => -1, 'fields' => 'ids', 'meta_key' => '_mh_demo', 'meta_value' => 1 ) ) ) : 0; // phpcs:ignore WordPress.DB.SlowDBQuery
				?>
				<?php if ( isset( $_GET['demo_removed'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
					<p><span class="mh-pill ok"><?php echo esc_html( sprintf( /* translators: %d: number */ __( '%d demo sarees removed', 'nesavu-weaves' ), absint( $_GET['demo_removed'] ) ) ); // phpcs:ignore WordPress.Security.NonceVerification ?></span></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Replace the Our Story page with the Nesavu Weaves story text? Changes you made to that page in Elementor will be overwritten.', 'nesavu-weaves' ) ); ?>');">
					<input type="hidden" name="action" value="mh_apply_story">
					<?php wp_nonce_field( 'mh_apply_story' ); ?>
					<?php if ( isset( $_GET['story'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
						<p><span class="mh-pill <?php echo '1' === $_GET['story'] ? 'ok' : 'no'; // phpcs:ignore ?>"><?php echo '1' === $_GET['story'] ? esc_html__( 'Our Story page updated', 'nesavu-weaves' ) : esc_html__( 'Our Story page or Elementor not found', 'nesavu-weaves' ); // phpcs:ignore ?></span></p>
					<?php endif; ?>
					<p><button type="submit" class="button"><?php esc_html_e( 'Apply Our Story text', 'nesavu-weaves' ); ?></button></p>
				</form>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Rewrite the Return & Refund, Shipping and Terms pages, the FAQ answers and the trust badges for: damaged / wrong saree returns only (unboxing video), prepaid orders only? Cash on Delivery will be switched off.', 'nesavu-weaves' ) ); ?>');">
					<input type="hidden" name="action" value="mh_apply_policy">
					<?php wp_nonce_field( 'mh_apply_policy' ); ?>
					<?php if ( isset( $_GET['policy'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
						<p><span class="mh-pill ok"><?php esc_html_e( 'Return & payment policy applied', 'nesavu-weaves' ); ?></span></p>
					<?php endif; ?>
					<p><button type="submit" class="button"><?php esc_html_e( 'Apply return & payment policy', 'nesavu-weaves' ); ?></button> <span class="description"><?php esc_html_e( 'Damage / wrong item only · unboxing video · prepaid only. Already applied once automatically after the update.', 'nesavu-weaves' ); ?></span></p>
				</form>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Replace the category cards on the Home page with the 8 Nesavu collections (photos included)? You can edit every card in Elementor afterwards.', 'nesavu-weaves' ) ); ?>');">
					<input type="hidden" name="action" value="mh_reset_tiles">
					<?php wp_nonce_field( 'mh_reset_tiles' ); ?>
					<?php if ( isset( $_GET['tiles'] ) ) : // phpcs:ignore WordPress.Security.NonceVerification ?>
						<p><span class="mh-pill <?php echo absint( $_GET['tiles'] ) ? 'ok' : 'no'; // phpcs:ignore ?>"><?php echo absint( $_GET['tiles'] ) ? esc_html__( 'Home category cards updated – edit them in Elementor', 'nesavu-weaves' ) : esc_html__( 'Home page category widget not found', 'nesavu-weaves' ); // phpcs:ignore ?></span></p>
					<?php endif; ?>
					<p><button type="submit" class="button"><?php esc_html_e( 'Reset home category tiles', 'nesavu-weaves' ); ?></button></p>
				</form>
				<?php if ( $mh_demo_left ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Delete the demo sarees? Your own products are not touched.', 'nesavu-weaves' ) ); ?>');">
						<input type="hidden" name="action" value="mh_remove_demo_products">
						<?php wp_nonce_field( 'mh_remove_demo_products' ); ?>
						<p><?php echo esc_html( sprintf( /* translators: %d: number */ __( 'Added your real products? Remove the %d demo sarees so only your sarees show in the shop.', 'nesavu-weaves' ), $mh_demo_left ) ); ?></p>
						<p><button type="submit" class="button"><?php esc_html_e( 'Remove demo sarees', 'nesavu-weaves' ); ?></button></p>
					</form>
				<?php endif; ?>
			</div>

			<div class="mh-box">
				<h2><?php esc_html_e( '3. Shop pages', 'nesavu-weaves' ); ?></h2>
				<table>
					<tr>
						<td><?php esc_html_e( 'Cart & Checkout use the theme design (classic shortcodes)', 'nesavu-weaves' ); ?></td>
						<td style="text-align:right">
							<?php if ( $classic ) : ?>
								<span class="mh-pill ok"><?php esc_html_e( 'Yes', 'nesavu-weaves' ); ?></span>
							<?php else : ?>
								<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=mh_classic_pages' ), 'mh_classic_pages' ) ); ?>"><?php esc_html_e( 'Fix now', 'nesavu-weaves' ); ?></a>
							<?php endif; ?>
						</td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Pretty permalinks', 'nesavu-weaves' ); ?></td>
						<td style="text-align:right"><?php echo get_option( 'permalink_structure' ) ? '<span class="mh-pill ok">' . esc_html__( 'Yes', 'nesavu-weaves' ) . '</span>' : '<a class="button" href="' . esc_url( admin_url( 'options-permalink.php' ) ) . '">' . esc_html__( 'Set "Post name"', 'nesavu-weaves' ) . '</a>'; ?></td>
					</tr>
					<tr>
						<td><?php esc_html_e( 'Wishlist page', 'nesavu-weaves' ); ?></td>
						<td style="text-align:right"><?php echo function_exists( 'mh_wishlist_page_id' ) && mh_wishlist_page_id() ? '<span class="mh-pill ok">' . esc_html__( 'Yes', 'nesavu-weaves' ) . '</span>' : '<span class="mh-pill warn">' . esc_html__( 'Created on import', 'nesavu-weaves' ) . '</span>'; ?></td>
					</tr>
					<?php if ( class_exists( 'WooCommerce' ) ) : ?>
						<tr>
							<td><?php esc_html_e( 'Store visibility', 'nesavu-weaves' ); ?><br><small style="color:#646970"><?php esc_html_e( 'New WooCommerce stores start in "Coming soon" mode – visitors only see a holding page until you switch it to Live.', 'nesavu-weaves' ); ?></small></td>
							<td style="text-align:right"><?php echo 'yes' === get_option( 'woocommerce_coming_soon' ) ? '<a class="button" href="' . esc_url( admin_url( 'admin.php?page=wc-settings&tab=site-visibility' ) ) . '">' . esc_html__( 'Coming soon – change', 'nesavu-weaves' ) . '</a>' : '<span class="mh-pill ok">' . esc_html__( 'Live', 'nesavu-weaves' ) . '</span>'; ?></td>
						</tr>
					<?php endif; ?>
				</table>
			</div>

			<div class="mh-box">
				<h2><?php esc_html_e( '4. Edit the design', 'nesavu-weaves' ); ?></h2>
				<ul class="mh-steps" style="list-style:disc;padding-left:18px">
					<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=mh_panel' ) ); ?>"><?php esc_html_e( 'Header, footer, shop & product texts', 'nesavu-weaves' ); ?></a> (Customize → Theme Options)</li>
					<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=title_tagline' ) ); ?>"><?php esc_html_e( 'Logo & site icon', 'nesavu-weaves' ); ?></a></li>
					<li><a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Mega menu & footer links', 'nesavu-weaves' ); ?></a> (Appearance → Menus)</li>
					<li><?php esc_html_e( 'Homepage & content pages: Pages → Edit with Elementor → "Nesavu Weaves" widgets', 'nesavu-weaves' ); ?></li>
					<li><?php esc_html_e( 'Category banner/badges: Products → Categories → edit a category', 'nesavu-weaves' ); ?></li>
					<li><?php esc_html_e( 'Card label, badge & craft note: Products → edit → "Saree Details" tab', 'nesavu-weaves' ); ?></li>
				</ul>
			</div>
		</div>
	</div>
	<script>
	(function(){
		var btn=document.getElementById('mh-run-import'); if(!btn){return;}
		var steps=<?php echo wp_json_encode( mh_demo_steps() ); ?>;
		var keys=Object.keys(steps), log=document.getElementById('mh-import-log');
		var bar=document.querySelector('.mh-progress'), fill=bar.querySelector('span');
		function li(text){var l=document.createElement('li');l.textContent=text;log.appendChild(l);return l;}
		function run(i,offset,item){
			if(i>=keys.length){fill.style.width='100%';li('<?php echo esc_js( __( 'Done! Your site now matches the design.', 'nesavu-weaves' ) ); ?>');btn.disabled=false;btn.textContent='<?php echo esc_js( __( 'View site', 'nesavu-weaves' ) ); ?>';btn.onclick=function(){window.open('<?php echo esc_js( home_url( '/' ) ); ?>','_blank');};return;}
			item=item||li(steps[keys[i]]+'…');
			var body=new FormData();body.append('action','mh_demo_step');body.append('nonce','<?php echo esc_js( wp_create_nonce( 'mh_demo' ) ); ?>');body.append('step',keys[i]);body.append('offset',offset||0);
			fetch(ajaxurl,{method:'POST',credentials:'same-origin',body:body}).then(function(r){return r.json();}).then(function(res){
				if(!res||!res.success){item.textContent+=' ✕ '+((res&&res.data&&res.data.message)||'error');btn.disabled=false;return;}
				var d=res.data||{};
				if(d.message&&!item.dataset.msg){item.dataset.msg=1;item.textContent+=' ('+d.message+')';}
				if(d.next!==null&&d.next!==undefined){item.textContent=item.textContent.replace(/ \d+\/\d+$/,'')+' '+d.next+'/'+d.total;fill.style.width=Math.round((i+d.next/d.total)/keys.length*100)+'%';run(i,d.next,item);return;}
				item.textContent=item.textContent.replace(/ \d+\/\d+$/,'')+' ✓';fill.style.width=Math.round((i+1)/keys.length*100)+'%';run(i+1,0);
			}).catch(function(){item.textContent+=' ✕ network error – click Import again to continue';btn.disabled=false;});
		}
		btn.addEventListener('click',function(){if(btn.textContent!=='<?php echo esc_js( __( 'Import demo content', 'nesavu-weaves' ) ); ?>'){return;}btn.disabled=true;bar.hidden=false;log.innerHTML='';run(0,0);});
	})();
	</script>
	<?php
}
