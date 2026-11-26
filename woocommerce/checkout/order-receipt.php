<?php
/**
 * Order receipt ("Pay for order" page). Razorpay and other redirect gateways render their
 * Pay Now button here through the woocommerce_receipt_{gateway} hook.
 *
 * @package Nesavu_Weaves
 * @version 3.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$mh_is_rzp = 'razorpay' === $order->get_payment_method();
?>
<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-16 md:pb-24">
	<?php woocommerce_breadcrumb(); ?>
	<div class="max-w-2xl mx-auto mt-8 md:mt-12 bg-surface-container-lowest border border-outline-variant/30 rounded-xl shadow-sm overflow-hidden">
		<div class="px-6 md:px-10 pt-8 md:pt-10 pb-6 text-center">
			<span class="w-14 h-14 mx-auto rounded-lg bg-secondary-fixed/50 border border-secondary/30 text-on-secondary-fixed-variant flex items-center justify-center mb-4"><?php mh_the_icon( 'lock', 'text-[26px]' ); ?></span>
			<span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-tertiary-fixed/50 border border-tertiary/20 font-label-sm text-[10px] uppercase tracking-widest text-on-tertiary-fixed-variant font-bold"><span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span><?php esc_html_e( 'Order reserved – complete payment', 'nesavu-weaves' ); ?></span>
			<h1 class="font-headline-md text-headline-sm md:text-headline-md text-primary mt-4"><?php esc_html_e( 'Secure Payment', 'nesavu-weaves' ); ?></h1>
			<p class="font-body-md text-body-md text-on-surface-variant mt-2">
				<?php
				echo $mh_is_rzp
					? esc_html__( 'Pay safely with UPI, cards, net banking or wallets. The secure Razorpay window opens automatically – if it does not, tap Pay Now.', 'nesavu-weaves' )
					: esc_html__( 'Please complete the payment below to confirm your order.', 'nesavu-weaves' );
				?>
			</p>
		</div>

		<ul class="order_details mh-receipt-details grid grid-cols-2 md:grid-cols-4 gap-px bg-outline-variant/30 border-y border-outline-variant/30">
			<li class="order bg-surface-container-low/60 px-4 py-3">
				<span class="block font-label-sm text-[10px] uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Order number:', 'woocommerce' ); ?></span>
				<strong class="block font-title-md text-title-md text-on-surface mt-0.5">#<?php echo esc_html( $order->get_order_number() ); ?></strong>
			</li>
			<li class="date bg-surface-container-low/60 px-4 py-3">
				<span class="block font-label-sm text-[10px] uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Date:', 'woocommerce' ); ?></span>
				<strong class="block font-title-md text-title-md text-on-surface mt-0.5"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></strong>
			</li>
			<li class="total bg-surface-container-low/60 px-4 py-3">
				<span class="block font-label-sm text-[10px] uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Total:', 'woocommerce' ); ?></span>
				<strong class="block font-title-md text-title-md text-primary mt-0.5"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong>
			</li>
			<?php if ( $order->get_payment_method_title() ) : ?>
				<li class="method bg-surface-container-low/60 px-4 py-3">
					<span class="block font-label-sm text-[10px] uppercase tracking-wider text-on-surface-variant"><?php esc_html_e( 'Payment method:', 'woocommerce' ); ?></span>
					<strong class="block font-title-md text-title-md text-on-surface mt-0.5"><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
				</li>
			<?php endif; ?>
		</ul>

		<div class="mh-receipt px-6 md:px-10 py-8 font-body-md text-body-md text-on-surface-variant text-center">
			<?php do_action( 'woocommerce_receipt_' . $order->get_payment_method(), $order->get_id() ); ?>
		</div>

		<div class="px-6 md:px-10 pb-8">
			<div class="pt-5 border-t border-outline-variant/30 flex flex-col items-center gap-3">
				<?php mh_payment_badges( 'light' ); ?>
				<p class="flex items-center gap-1.5 font-label-sm text-[10px] uppercase tracking-widest text-on-surface-variant"><?php mh_the_icon( 'shield', 'text-[14px]' ); ?><?php esc_html_e( 'PCI-DSS compliant · 256-bit SSL encrypted', 'nesavu-weaves' ); ?></p>
			</div>
		</div>
	</div>
</div>

<div class="clear"></div>
