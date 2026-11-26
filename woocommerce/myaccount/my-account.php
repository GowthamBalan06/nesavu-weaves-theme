<?php
/**
 * My Account layout: page header + navigation sidebar + content.
 *
 * @package Nesavu_Weaves
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

$mh_endpoint = WC()->query->get_current_endpoint();
$mh_titles   = array(
	''             => array( __( 'My Account', 'nesavu-weaves' ), __( 'Manage your orders, delivery addresses, wishlist and account details.', 'nesavu-weaves' ) ),
	'orders'       => array( __( 'My Orders', 'nesavu-weaves' ), __( 'Track your orders and reorder your favourite sarees.', 'nesavu-weaves' ) ),
	'view-order'   => array( __( 'Order Details', 'nesavu-weaves' ), __( 'Delivery progress, items and addresses for this order.', 'nesavu-weaves' ) ),
	'edit-address' => array( __( 'Addresses', 'nesavu-weaves' ), __( 'Your billing and delivery addresses used at checkout.', 'nesavu-weaves' ) ),
	'edit-account' => array( __( 'Account Details', 'nesavu-weaves' ), __( 'Update your name, email and password.', 'nesavu-weaves' ) ),
	'downloads'    => array( __( 'Downloads', 'nesavu-weaves' ), '' ),
	'payment-methods' => array( __( 'Payment Methods', 'nesavu-weaves' ), '' ),
);
$mh_title = isset( $mh_titles[ $mh_endpoint ] ) ? $mh_titles[ $mh_endpoint ] : array( wp_strip_all_tags( WC()->query->get_endpoint_title( $mh_endpoint ) ), '' );

mh_account_header( $mh_title[0], $mh_title[1] );
?>
<div class="mh-account max-w-[1240px] mx-auto px-4 md:px-8 py-6 md:py-8 pb-16 md:pb-20">
	<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
		<aside class="lg:col-span-3 space-y-5 lg:sticky lg:top-28">
			<?php
			$mh_user     = wp_get_current_user();
			$mh_name     = trim( $mh_user->first_name . ' ' . $mh_user->last_name );
			$mh_name     = $mh_name ? $mh_name : $mh_user->display_name;
			$mh_initials = strtoupper( mb_substr( $mh_user->first_name ? $mh_user->first_name : $mh_user->display_name, 0, 1 ) . mb_substr( $mh_user->last_name, 0, 1 ) );
			?>
			<div class="hidden lg:block bg-white border border-champagne-border rounded-lg overflow-hidden shadow-sm">
				<div class="h-1 bg-primary"></div>
				<div class="p-5 text-center">
					<span class="relative inline-flex w-16 h-16 rounded-lg bg-primary border-2 border-secondary text-white font-headline-sm text-[20px] items-center justify-center"><?php echo esc_html( $mh_initials ); ?><span class="absolute -bottom-1.5 -right-1.5 w-5 h-5 rounded-[9999px] bg-secondary text-white flex items-center justify-center"><?php mh_the_icon( 'check', 'text-[12px]' ); ?></span></span>
					<?php /* translators: %s: name */ ?>
					<p class="font-headline-sm text-[18px] text-primary mt-3"><?php echo esc_html( sprintf( __( 'Vanakkam, %s', 'nesavu-weaves' ), $mh_name ) ); ?></p>
					<?php /* translators: %s: date */ ?>
					<p class="text-[12px] text-charcoal-muted"><?php echo esc_html( sprintf( __( 'Customer since %s', 'nesavu-weaves' ), wp_date( 'M Y', strtotime( $mh_user->user_registered ) ) ) ); ?></p>
					<div class="grid grid-cols-2 divide-x divide-champagne-border mt-4 pt-4 border-t border-champagne-border">
						<div><div class="font-headline-sm text-[18px] text-primary"><?php echo (int) wc_get_customer_order_count( $mh_user->ID ); ?></div><div class="font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'Orders', 'nesavu-weaves' ); ?></div></div>
						<div><div class="font-headline-sm text-[18px] text-secondary"><?php echo (int) mh_wishlist_count(); ?></div><div class="font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'Wishlist', 'nesavu-weaves' ); ?></div></div>
					</div>
				</div>
			</div>

			<?php do_action( 'woocommerce_account_navigation' ); ?>

			<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
				<div class="hidden lg:block bg-white border border-champagne-border rounded-lg p-4">
					<div class="flex items-start gap-3">
						<span class="w-9 h-9 rounded bg-primary text-white flex items-center justify-center shrink-0"><?php mh_the_icon( 'support_agent', 'text-[18px]' ); ?></span>
						<div>
							<p class="font-headline-sm text-[15px] text-primary"><?php echo esc_html( mh_opt( 'account_side_title' ) ); ?></p>
							<p class="text-[12px] text-charcoal-muted leading-relaxed mt-0.5"><?php echo esc_html( mh_opt( 'account_side_text' ) ); ?></p>
							<a class="mt-2 inline-flex items-center gap-1.5 text-[13px] font-semibold text-primary hover:text-secondary" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[15px] text-[#25D366]' ); ?><?php echo esc_html( mh_opt( 'contact_phone' ) ); ?></a>
						</div>
					</div>
				</div>
			<?php endif; ?>
		</aside>

		<div class="woocommerce-MyAccount-content lg:col-span-9 min-w-0">
			<?php do_action( 'woocommerce_account_content' ); ?>
		</div>
	</div>
</div>
