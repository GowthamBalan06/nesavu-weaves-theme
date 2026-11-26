<?php
/**
 * Cart totals – "Order Summary" card.
 *
 * @package Nesavu_Weaves
 * @version 2.3.6
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="cart_totals <?php echo ( WC()->customer->has_calculated_shipping() ) ? 'calculated_shipping' : ''; ?> mh-corners bg-[#FDFBF7] rounded-lg border border-champagne-border p-5 md:p-7 shadow-sm relative">

	<?php do_action( 'woocommerce_before_cart_totals' ); ?>

	<div class="text-center pb-4 mb-1 border-b border-champagne-border">
		<h2 class="font-headline-md text-[22px] text-primary"><?php esc_html_e( 'Order Summary', 'nesavu-weaves' ); ?></h2>
		<span class="font-label-caps text-[10px] uppercase tracking-[0.18em] text-secondary"><?php esc_html_e( 'Review & Pay Securely', 'nesavu-weaves' ); ?></span>
	</div>

	<table cellspacing="0" class="shop_table mh-totals w-full">
		<tbody>
			<tr class="cart-subtotal">
				<th><?php esc_html_e( 'Subtotal', 'nesavu-weaves' ); ?></th>
				<td data-title="<?php esc_attr_e( 'Subtotal', 'nesavu-weaves' ); ?>"><?php wc_cart_totals_subtotal_html(); ?></td>
			</tr>

			<?php foreach ( WC()->cart->get_coupons() as $code => $coupon ) : ?>
				<tr class="cart-discount coupon-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
					<th><?php wc_cart_totals_coupon_label( $coupon ); ?></th>
					<td data-title="<?php echo esc_attr( wc_cart_totals_coupon_label( $coupon, false ) ); ?>"><?php wc_cart_totals_coupon_html( $coupon ); ?></td>
				</tr>
			<?php endforeach; ?>

			<?php if ( WC()->cart->needs_shipping() && WC()->cart->show_shipping() ) : ?>
				<?php do_action( 'woocommerce_cart_totals_before_shipping' ); ?>
				<?php wc_cart_totals_shipping_html(); ?>
				<?php do_action( 'woocommerce_cart_totals_after_shipping' ); ?>
			<?php elseif ( WC()->cart->needs_shipping() && 'yes' === get_option( 'woocommerce_enable_shipping_calc' ) ) : ?>
				<tr class="shipping">
					<th><?php esc_html_e( 'Shipping', 'nesavu-weaves' ); ?></th>
					<td data-title="<?php esc_attr_e( 'Shipping', 'nesavu-weaves' ); ?>"><?php woocommerce_shipping_calculator(); ?></td>
				</tr>
			<?php endif; ?>

			<?php foreach ( WC()->cart->get_fees() as $fee ) : ?>
				<tr class="fee">
					<th><?php echo esc_html( $fee->name ); ?></th>
					<td data-title="<?php echo esc_attr( $fee->name ); ?>"><?php wc_cart_totals_fee_html( $fee ); ?></td>
				</tr>
			<?php endforeach; ?>

			<?php
			if ( wc_tax_enabled() && ! WC()->cart->display_prices_including_tax() ) {
				if ( 'itemized' === get_option( 'woocommerce_tax_total_display' ) ) {
					foreach ( WC()->cart->get_tax_totals() as $code => $tax ) { // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
						?>
						<tr class="tax-rate tax-rate-<?php echo esc_attr( sanitize_title( $code ) ); ?>">
							<th><?php echo esc_html( $tax->label ); ?></th>
							<td data-title="<?php echo esc_attr( $tax->label ); ?>"><?php echo wp_kses_post( $tax->formatted_amount ); ?></td>
						</tr>
						<?php
					}
				} else {
					?>
					<tr class="tax-total">
						<th><?php echo esc_html( WC()->countries->tax_or_vat() ); ?></th>
						<td data-title="<?php echo esc_attr( WC()->countries->tax_or_vat() ); ?>"><?php wc_cart_totals_taxes_total_html(); ?></td>
					</tr>
					<?php
				}
			}
			?>

			<?php do_action( 'woocommerce_cart_totals_before_order_total' ); ?>

			<tr class="order-total">
				<th><?php esc_html_e( 'Total', 'nesavu-weaves' ); ?></th>
				<td data-title="<?php esc_attr_e( 'Total', 'nesavu-weaves' ); ?>"><?php wc_cart_totals_order_total_html(); ?></td>
			</tr>

			<?php do_action( 'woocommerce_cart_totals_after_order_total' ); ?>
		</tbody>
	</table>

	<div class="wc-proceed-to-checkout mt-6 flex flex-col gap-3">
		<?php do_action( 'woocommerce_proceed_to_checkout' ); ?>
		<p class="text-center text-[11px] text-charcoal-muted flex items-center justify-center gap-1"><?php mh_the_icon( 'lock', 'text-xs text-secondary' ); ?><span><?php esc_html_e( 'Secure payments by Razorpay – UPI, cards & net banking', 'nesavu-weaves' ); ?></span></p>
	</div>

	<div class="mt-6 pt-5 border-t border-outline-variant/30">
		<div class="text-center font-label-caps text-[10px] text-charcoal-muted uppercase tracking-wider mb-3"><?php esc_html_e( 'Accepted payment modes', 'nesavu-weaves' ); ?></div>
		<?php mh_payment_badges(); ?>
	</div>

	<?php do_action( 'woocommerce_after_cart_totals' ); ?>
</div>
