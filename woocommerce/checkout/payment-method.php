<?php
/**
 * Output a single payment method (radio card).
 *
 * @package Nesavu_Weaves
 * @version 3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?> mh-pay-option">
	<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />
	<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
		<span class="mh-pay-option__title">
			<?php echo $gateway->get_title(); // phpcs:ignore ?>
			<?php if ( 'razorpay' === $gateway->id ) : ?>
				<span class="mh-pay-option__sub"><?php esc_html_e( 'UPI · Cards · NetBanking · Wallets · EMI', 'nesavu-weaves' ); ?></span>
			<?php elseif ( 'cod' === $gateway->id ) : ?>
				<span class="mh-pay-option__sub"><?php esc_html_e( 'Pay in cash or UPI when your saree arrives', 'nesavu-weaves' ); ?></span>
			<?php endif; ?>
		</span>
		<span class="mh-pay-option__icon"><?php echo $gateway->get_icon(); // phpcs:ignore ?></span>
	</label>
	<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
		<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : ?>style="display:none;"<?php endif; ?>>
			<?php $gateway->payment_fields(); ?>
		</div>
	<?php endif; ?>
</li>
