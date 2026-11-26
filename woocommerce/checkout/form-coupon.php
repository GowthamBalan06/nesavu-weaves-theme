<?php
/**
 * Checkout coupon toggle card + form.
 *
 * @package Nesavu_Weaves
 * @version 9.8.0
 */

defined( 'ABSPATH' ) || exit;

if ( ! wc_coupons_enabled() ) {
	return;
}
?>
<div class="woocommerce-form-coupon-toggle mh-toggle-card bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-5 py-4 flex items-center gap-3 shadow-sm">
	<?php mh_the_icon( 'redeem', 'text-[22px] text-secondary shrink-0' ); ?>
	<p class="font-body-md text-body-md text-on-surface">
		<?php echo wp_kses_post( apply_filters( 'woocommerce_checkout_coupon_message', esc_html__( 'Have a coupon code?', 'nesavu-weaves' ) . ' <a href="#" role="button" aria-label="' . esc_attr__( 'Enter your coupon code', 'nesavu-weaves' ) . '" aria-controls="woocommerce-checkout-form-coupon" aria-expanded="false" class="showcoupon text-primary font-semibold underline underline-offset-4">' . esc_html__( 'Click here to enter your code', 'nesavu-weaves' ) . '</a>' ) ); ?>
	</p>
</div>

<form class="checkout_coupon woocommerce-form-coupon mt-3 bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 flex flex-col sm:flex-row gap-3" method="post" style="display:none" id="woocommerce-checkout-form-coupon">
	<p class="form-row form-row-first flex-1">
		<label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'Coupon:', 'nesavu-weaves' ); ?></label>
		<input type="text" name="coupon_code" class="input-text mh-input" placeholder="<?php esc_attr_e( 'Coupon code', 'nesavu-weaves' ); ?>" id="coupon_code" value="" />
	</p>
	<p class="form-row form-row-last">
		<button type="submit" class="button mh-btn-dark w-full sm:w-auto" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'nesavu-weaves' ); ?>"><?php esc_html_e( 'Apply', 'nesavu-weaves' ); ?></button>
	</p>
</form>
