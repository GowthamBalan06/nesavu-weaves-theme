<?php
/**
 * My Account dashboard: greeting, quick cards, recent orders.
 *
 * @package Nesavu_Weaves
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mh_orders = wc_get_orders(
	array(
		'customer' => get_current_user_id(),
		'limit'    => 3,
		'orderby'  => 'date',
		'order'    => 'DESC',
		'status'   => array_keys( wc_get_order_statuses() ),
	)
);
$mh_order_count = wc_get_customer_order_count( get_current_user_id() );
$mh_pending     = wc_get_orders(
	array(
		'customer' => get_current_user_id(),
		'limit'    => -1,
		'status'   => array( 'processing', 'on-hold', 'pending' ),
		'return'   => 'ids',
	)
);
$mh_addresses   = count( array_filter( array( WC()->customer->get_billing_address_1(), WC()->customer->get_shipping_address_1() ) ) );
$mh_city        = WC()->customer->get_shipping_city() ? WC()->customer->get_shipping_city() : WC()->customer->get_billing_city();
$mh_stats       = array(
	array( __( 'Total Orders', 'nesavu-weaves' ), $mh_order_count, 'deployed_code', wc_get_endpoint_url( 'orders' ), __( 'View order history', 'nesavu-weaves' ), 'text-primary' ),
	array( __( 'In Progress', 'nesavu-weaves' ), count( $mh_pending ), 'schedule', add_query_arg( 'status', 'processing', wc_get_endpoint_url( 'orders' ) ), __( 'Being packed or shipped', 'nesavu-weaves' ), 'text-secondary' ),
	array( __( 'Saved Wishlist', 'nesavu-weaves' ), mh_wishlist_count(), 'favorite', mh_wishlist_url(), __( 'Sarees you love', 'nesavu-weaves' ), 'text-primary' ),
	array( __( 'Saved Addresses', 'nesavu-weaves' ), $mh_addresses, 'location_on', wc_get_endpoint_url( 'edit-address' ), $mh_city ? sprintf( /* translators: %s: city */ __( 'Primary: %s', 'nesavu-weaves' ), $mh_city ) : __( 'Add your address', 'nesavu-weaves' ), 'text-primary' ),
);
?>
<div class="space-y-5 md:space-y-6">
	<div class="relative overflow-hidden bg-white border border-champagne-border rounded-lg p-5 md:p-7 shadow-sm">
		<span class="absolute -right-6 -bottom-8 text-[#F3ECE0] pointer-events-none hidden md:block"><?php mh_the_icon( 'temple_hindu', 'text-[160px]' ); ?></span>
		<div class="relative max-w-2xl">
			<span class="flex items-center gap-2 font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><span class="w-6 h-px bg-secondary"></span><?php esc_html_e( 'Your Dashboard', 'nesavu-weaves' ); ?></span>
			<?php /* translators: %s: first name */ ?>
			<h2 class="font-headline-xl text-[26px] leading-9 md:text-[32px] md:leading-10 text-primary mt-2"><?php echo esc_html( sprintf( __( 'Welcome back, %s', 'nesavu-weaves' ), $current_user->first_name ? $current_user->first_name : $current_user->display_name ) ); ?></h2>
			<p class="font-body-sm text-[14px] text-charcoal-muted mt-2 leading-relaxed"><?php esc_html_e( 'From your dashboard you can track your orders, manage delivery addresses, update your account details and see the sarees you have saved.', 'nesavu-weaves' ); ?></p>
			<?php /* translators: %s: logout url */ ?>
			<p class="text-[12px] text-charcoal-muted mt-3"><?php echo wp_kses_post( sprintf( __( 'Not you? <a class="text-primary underline underline-offset-4" href="%s">Log out</a>', 'nesavu-weaves' ), esc_url( wc_logout_url() ) ) ); ?></p>
		</div>
	</div>

	<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
		<?php foreach ( $mh_stats as $mh_stat ) : ?>
			<a class="group bg-white border border-champagne-border rounded-lg p-4 hover:border-secondary hover:shadow-sm transition-all" href="<?php echo esc_url( $mh_stat[3] ); ?>">
				<span class="flex items-start justify-between gap-2">
					<span class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted leading-4"><?php echo esc_html( $mh_stat[0] ); ?></span>
					<span class="w-7 h-7 rounded bg-[#FAF6EE] border border-champagne-border flex items-center justify-center <?php echo esc_attr( $mh_stat[5] ); ?>"><?php mh_the_icon( $mh_stat[2], 'text-[16px]' ); ?></span>
				</span>
				<span class="block font-headline-xl text-[30px] leading-10 mt-2 <?php echo esc_attr( $mh_stat[5] ); ?>"><?php echo esc_html( str_pad( (string) $mh_stat[1], 2, '0', STR_PAD_LEFT ) ); ?></span>
				<span class="block text-[11px] text-charcoal-muted group-hover:text-primary truncate"><?php echo esc_html( $mh_stat[4] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>

	<?php if ( mh_opt( 'account_promo_title' ) ) : ?>
		<div class="relative overflow-hidden rounded-lg bg-primary text-white p-5 md:p-6 flex flex-col md:flex-row md:items-center gap-4 md:gap-6">
			<div class="absolute inset-0 mh-dots opacity-10 pointer-events-none"></div>
			<div class="relative flex-1">
				<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-antique-gold-light flex items-center gap-1.5"><?php mh_the_icon( 'redeem', 'text-[14px]' ); ?><?php esc_html_e( 'Members Offer', 'nesavu-weaves' ); ?></span>
				<p class="font-headline-sm text-[20px] md:text-[22px] leading-7 mt-1"><?php echo esc_html( mh_opt( 'account_promo_title' ) ); ?></p>
				<?php if ( mh_opt( 'account_promo_text' ) ) : ?>
					<p class="text-[12px] text-white/75 mt-1"><?php echo esc_html( mh_opt( 'account_promo_text' ) ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( mh_opt( 'account_promo_code' ) ) : ?>
				<button type="button" class="relative px-4 py-2 rounded bg-maroon-dark border border-dashed border-antique-gold-light/60 text-center" data-mh-copy="<?php echo esc_attr( mh_opt( 'account_promo_code' ) ); ?>">
					<span class="block text-[9px] uppercase tracking-wider text-white/60"><?php esc_html_e( 'Tap to copy code', 'nesavu-weaves' ); ?></span>
					<span class="block font-mono text-[15px] tracking-widest"><?php echo esc_html( mh_opt( 'account_promo_code' ) ); ?></span>
				</button>
			<?php endif; ?>
			<a class="relative mh-btn-gold mh-btn-sm shrink-0" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop Now', 'nesavu-weaves' ); ?> →</a>
		</div>
	<?php endif; ?>

	<div class="bg-white border border-champagne-border rounded-lg shadow-sm">
		<div class="px-5 md:px-6 py-4 border-b border-champagne-border flex items-center justify-between gap-3">
			<div>
				<h3 class="font-headline-sm text-[20px] text-primary"><?php esc_html_e( 'Recent Orders', 'nesavu-weaves' ); ?></h3>
				<p class="text-[12px] text-charcoal-muted"><?php esc_html_e( 'Track your sarees from packing to your doorstep.', 'nesavu-weaves' ); ?></p>
			</div>
			<?php if ( $mh_orders ) : ?>
				<?php /* translators: %d: number of orders */ ?>
				<a class="font-label-caps text-[11px] uppercase tracking-wider text-primary hover:text-secondary whitespace-nowrap" href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php echo esc_html( sprintf( __( 'View All Orders (%d)', 'nesavu-weaves' ), $mh_order_count ) ); ?> →</a>
			<?php endif; ?>
		</div>
		<div class="p-4 md:p-5 space-y-4">
			<?php if ( $mh_orders ) : ?>
				<?php foreach ( $mh_orders as $mh_order ) : ?>
					<?php wc_get_template( 'myaccount/parts/order-card.php', array( 'order' => $mh_order ) ); ?>
				<?php endforeach; ?>
			<?php else : ?>
				<div class="text-center py-8">
					<p class="font-headline-sm text-[17px] text-primary"><?php esc_html_e( 'No orders yet', 'nesavu-weaves' ); ?></p>
					<p class="text-[13px] text-charcoal-muted mt-1 mb-4"><?php esc_html_e( 'Your first Elampillai saree is waiting for you.', 'nesavu-weaves' ); ?></p>
					<a class="mh-btn-primary mh-btn-sm" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse Sarees', 'nesavu-weaves' ); ?></a>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
		<?php
		$mh_services = array(
			array( 'local_shipping', __( 'Track an Order', 'nesavu-weaves' ), __( 'See the live courier status of your orders.', 'nesavu-weaves' ), wc_get_endpoint_url( 'orders' ) ),
			array( 'badge', __( 'Edit Profile', 'nesavu-weaves' ), __( 'Update your name, email and password.', 'nesavu-weaves' ), wc_get_endpoint_url( 'edit-account' ) ),
			array( 'location_on', __( 'Manage Addresses', 'nesavu-weaves' ), __( 'Add or edit your delivery addresses.', 'nesavu-weaves' ), wc_get_endpoint_url( 'edit-address' ) ),
		);
		foreach ( $mh_services as $mh_service ) :
			?>
			<a class="group bg-white border border-champagne-border rounded-lg p-5 hover:border-secondary transition-colors" href="<?php echo esc_url( $mh_service[3] ); ?>">
				<span class="w-9 h-9 rounded bg-[#FAF6EE] border border-champagne-border text-primary flex items-center justify-center"><?php mh_the_icon( $mh_service[0], 'text-[18px]' ); ?></span>
				<span class="block font-headline-sm text-[17px] text-primary mt-3"><?php echo esc_html( $mh_service[1] ); ?></span>
				<span class="block text-[12px] text-charcoal-muted mt-1"><?php echo esc_html( $mh_service[2] ); ?></span>
			</a>
		<?php endforeach; ?>
	</div>

	<?php
	do_action( 'woocommerce_account_dashboard' );
	do_action( 'woocommerce_before_my_account' );
	do_action( 'woocommerce_after_my_account' );
	?>
</div>
