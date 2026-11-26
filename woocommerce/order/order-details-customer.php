<?php
/**
 * Order customer details (billing & shipping cards).
 *
 * @package Nesavu_Weaves
 * @version 8.7.0
 */

defined( 'ABSPATH' ) || exit;

$show_shipping = ! wc_ship_to_billing_address_only() && $order->needs_shipping_address();
?>
<section class="woocommerce-customer-details mt-6">
	<h2 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2 mb-4"><?php mh_the_icon( 'location_on', 'text-secondary' ); ?><?php esc_html_e( 'Billing & Delivery', 'nesavu-weaves' ); ?></h2>
	<div class="grid grid-cols-1 <?php echo $show_shipping ? 'md:grid-cols-2' : ''; ?> gap-4 md:gap-6">
		<div class="woocommerce-column woocommerce-column--billing-address bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-6">
			<h3 class="woocommerce-column__title font-title-md text-title-md text-on-surface font-semibold flex items-center gap-2 mb-3"><?php mh_the_icon( 'receipt_long', 'text-[18px] text-secondary' ); ?><?php esc_html_e( 'Billing Address', 'nesavu-weaves' ); ?></h3>
			<address class="not-italic font-body-md text-body-md text-on-surface-variant leading-relaxed">
				<?php echo wp_kses_post( $order->get_formatted_billing_address( esc_html__( 'N/A', 'nesavu-weaves' ) ) ); ?>
				<?php if ( $order->get_billing_phone() ) : ?>
					<p class="woocommerce-customer-details--phone mt-3 flex items-center gap-2"><?php mh_the_icon( 'call', 'text-[16px] text-outline' ); ?><?php echo esc_html( $order->get_billing_phone() ); ?></p>
				<?php endif; ?>
				<?php if ( $order->get_billing_email() ) : ?>
					<p class="woocommerce-customer-details--email mt-1 flex items-center gap-2 break-all"><?php mh_the_icon( 'mail', 'text-[16px] text-outline' ); ?><?php echo esc_html( $order->get_billing_email() ); ?></p>
				<?php endif; ?>
				<?php do_action( 'woocommerce_order_details_after_customer_address', 'billing', $order ); ?>
			</address>
		</div>
		<?php if ( $show_shipping ) : ?>
			<div class="woocommerce-column woocommerce-column--shipping-address bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-6">
				<h3 class="woocommerce-column__title font-title-md text-title-md text-on-surface font-semibold flex items-center gap-2 mb-3"><?php mh_the_icon( 'local_shipping', 'text-[18px] text-secondary' ); ?><?php esc_html_e( 'Shipping Address', 'nesavu-weaves' ); ?></h3>
				<address class="not-italic font-body-md text-body-md text-on-surface-variant leading-relaxed">
					<?php echo wp_kses_post( $order->get_formatted_shipping_address( esc_html__( 'N/A', 'nesavu-weaves' ) ) ); ?>
					<?php if ( $order->get_shipping_phone() ) : ?>
						<p class="woocommerce-customer-details--phone mt-3 flex items-center gap-2"><?php mh_the_icon( 'call', 'text-[16px] text-outline' ); ?><?php echo esc_html( $order->get_shipping_phone() ); ?></p>
					<?php endif; ?>
					<?php do_action( 'woocommerce_order_details_after_customer_address', 'shipping', $order ); ?>
				</address>
			</div>
		<?php endif; ?>
	</div>
	<?php do_action( 'woocommerce_order_details_after_customer_details', $order ); ?>
</section>
