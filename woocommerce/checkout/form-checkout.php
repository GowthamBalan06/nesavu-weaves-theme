<?php
/**
 * Checkout – steps bar, numbered cards on the left (1 Contact · 2 Address · 3 Delivery notes · 4 Payment)
 * and "Your Order" summary + assurances on the right.
 *
 * @package Nesavu_Weaves
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mh_items = WC()->cart->get_cart_contents_count();
?>
<div class="bg-white border-b border-champagne-border">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-2.5 flex items-center justify-between gap-4">
		<a class="inline-flex items-center gap-1.5 text-[12px] text-charcoal-muted hover:text-primary whitespace-nowrap" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php mh_the_icon( 'west', 'text-[15px]' ); ?><span class="hidden sm:inline"><?php esc_html_e( 'Return to Cart', 'nesavu-weaves' ); ?></span></a>
		<?php mh_checkout_steps( 2, 'compact' ); ?>
		<span class="inline-flex items-center gap-1 text-[11px] text-secondary whitespace-nowrap"><?php mh_the_icon( 'lock', 'text-[14px]' ); ?><span class="hidden sm:inline"><?php esc_html_e( 'Secure Checkout', 'nesavu-weaves' ); ?></span></span>
	</div>
</div>

<div class="mh-checkout-page max-w-[1240px] mx-auto px-4 md:px-8 pt-6 md:pt-8 pb-16 md:pb-20">
	<?php
	$mh_login  = ! is_user_logged_in() && 'yes' === get_option( 'woocommerce_enable_checkout_login_reminder' );
	$mh_coupon = wc_coupons_enabled();
	if ( $mh_login || $mh_coupon ) :
		?>
		<div class="flex flex-col gap-3 mb-6 md:mb-8">
			<?php if ( $mh_login ) : ?>
				<div><?php woocommerce_checkout_login_form(); ?></div>
			<?php endif; ?>
			<?php if ( $mh_coupon ) : ?>
				<div><?php woocommerce_checkout_coupon_form(); ?></div>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php
	do_action( 'woocommerce_before_checkout_form', $checkout );

	if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
		echo '<div class="woocommerce-info">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'nesavu-weaves' ) ) ) . '</div></div>';
		return;
	}
	?>

	<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php esc_attr_e( 'Checkout', 'nesavu-weaves' ); ?>">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
			<div class="lg:col-span-7 space-y-5 md:space-y-6">
				<?php if ( $checkout->get_checkout_fields() ) : ?>
					<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

					<div class="mh-checkout-card">
						<?php mh_checkout_card_head( 1, __( 'Contact Information', 'nesavu-weaves' ), __( 'Order updates by email & WhatsApp', 'nesavu-weaves' ) ); ?>
						<div class="mh-fields">
							<?php
							$mh_billing = $checkout->get_checkout_fields( 'billing' );
							foreach ( mh_checkout_contact_keys() as $mh_key ) {
								if ( isset( $mh_billing[ $mh_key ] ) ) {
									$mh_field          = $mh_billing[ $mh_key ];
									$mh_field['class'] = array( 'form-row-wide' );
									woocommerce_form_field( $mh_key, $mh_field, $checkout->get_value( $mh_key ) );
								}
							}
							?>
							<p class="form-row form-row-wide" id="mh_whatsapp_updates_field">
								<label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox mh-check text-[13px] text-charcoal-muted">
									<input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="mh_whatsapp_updates" value="1" <?php checked( null === $checkout->get_value( 'mh_whatsapp_updates' ) || '' === $checkout->get_value( 'mh_whatsapp_updates' ) || $checkout->get_value( 'mh_whatsapp_updates' ) ); ?>/>
									<span><?php echo wp_kses_post( __( 'Send me dispatch and delivery updates on <strong>WhatsApp</strong>', 'nesavu-weaves' ) ); ?></span>
								</label>
							</p>
						</div>
					</div>

					<div class="mh-checkout-card" id="customer_details">
						<?php do_action( 'woocommerce_checkout_billing' ); ?>
						<?php do_action( 'woocommerce_checkout_shipping' ); ?>
					</div>

					<?php if ( $checkout->get_checkout_fields( 'order' ) || has_action( 'woocommerce_before_order_notes' ) ) : ?>
						<div class="mh-checkout-card woocommerce-additional-fields">
							<?php mh_checkout_card_head( 3, __( 'Delivery Notes', 'nesavu-weaves' ), __( 'Optional', 'nesavu-weaves' ) ); ?>
							<?php do_action( 'woocommerce_before_order_notes', $checkout ); ?>
							<div class="woocommerce-additional-fields__field-wrapper mh-fields">
								<?php foreach ( $checkout->get_checkout_fields( 'order' ) as $mh_key => $mh_field ) : ?>
									<?php woocommerce_form_field( $mh_key, $mh_field, $checkout->get_value( $mh_key ) ); ?>
								<?php endforeach; ?>
							</div>
							<?php do_action( 'woocommerce_after_order_notes', $checkout ); ?>
							<?php if ( mh_opt( 'checkout_note_text' ) ) : ?>
								<p class="mt-3 text-[12px] text-charcoal-muted leading-relaxed"><span class="text-secondary font-semibold"><?php echo esc_html( mh_opt( 'checkout_note_title' ) ); ?>:</span> <?php echo esc_html( mh_opt( 'checkout_note_text' ) ); ?></p>
							<?php endif; ?>
						</div>
					<?php endif; ?>

					<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
				<?php endif; ?>

				<div class="mh-checkout-card">
					<?php mh_checkout_card_head( 4, __( 'Payment', 'nesavu-weaves' ), __( 'Secure Payment', 'nesavu-weaves' ), 'lock' ); ?>
					<?php woocommerce_checkout_payment(); ?>
				</div>
			</div>

			<div class="lg:col-span-5 lg:sticky lg:top-28 space-y-5">
				<div class="mh-checkout-card !p-0 overflow-hidden">
					<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
					<div id="order_review_heading" class="px-5 md:px-6 pt-5 pb-4 border-b border-champagne-border flex items-end justify-between gap-3">
						<div>
							<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php esc_html_e( 'Order Summary', 'nesavu-weaves' ); ?></span>
							<h3 class="font-headline-sm text-[20px] text-primary"><?php esc_html_e( 'Your Order', 'nesavu-weaves' ); ?></h3>
						</div>
						<?php /* translators: %d: items */ ?>
						<span class="px-2.5 py-0.5 rounded-[9999px] border border-champagne-border font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted"><?php echo esc_html( sprintf( _n( '%d Saree', '%d Sarees', $mh_items, 'nesavu-weaves' ), $mh_items ) ); ?></span>
					</div>
					<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
					<div id="order_review" class="woocommerce-checkout-review-order px-5 md:px-6 pt-4 pb-5">
						<?php do_action( 'woocommerce_checkout_order_review' ); ?>
					</div>
					<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				</div>

				<div class="mh-checkout-card">
					<h4 class="font-headline-sm text-[16px] text-primary flex items-center gap-2 pb-3 mb-3 border-b border-champagne-border"><?php mh_the_icon( 'workspace_premium', 'text-[20px] text-secondary' ); ?><?php esc_html_e( 'Shop With Confidence', 'nesavu-weaves' ); ?></h4>
					<ul class="space-y-3 text-[12px] text-charcoal-muted leading-relaxed">
						<?php
						$mh_points = array(
							array( 'verified', __( 'Direct from the weavers:', 'nesavu-weaves' ), __( 'sourced from weaving units in Elampillai and across South India – no middlemen.', 'nesavu-weaves' ) ),
							array( 'fact_check', __( 'Quality checked:', 'nesavu-weaves' ), __( 'every saree is inspected for defects before packing.', 'nesavu-weaves' ) ),
							array( 'local_shipping', __( 'Tracked delivery:', 'nesavu-weaves' ), __( 'shipped with trusted couriers, tracking number by email.', 'nesavu-weaves' ) ),
							array( 'published_with_changes', __( 'Damage protection:', 'nesavu-weaves' ), __( 'replacement or refund for damaged or wrong sarees, reported within 48 hours with an unboxing video. No change-of-mind returns.', 'nesavu-weaves' ) ),
						);
						foreach ( $mh_points as $mh_point ) :
							?>
							<li class="flex items-start gap-2.5"><?php mh_the_icon( $mh_point[0], 'text-[16px] text-secondary shrink-0 mt-0.5' ); ?><span><strong class="text-on-surface font-semibold"><?php echo esc_html( $mh_point[1] ); ?></strong> <?php echo esc_html( $mh_point[2] ); ?></span></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
						<a class="mt-4 pt-3 border-t border-champagne-border flex items-center justify-center gap-1.5 font-label-caps text-[11px] uppercase tracking-wider text-primary hover:text-secondary" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[15px]' ); ?><?php esc_html_e( 'Questions? Chat on WhatsApp', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</form>

	<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
</div>
