<?php
/**
 * Thank you page.
 *
 * @package Nesavu_Weaves
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="bg-white border-b border-champagne-border">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-2.5 flex justify-center"><?php mh_checkout_steps( 3, 'compact' ); ?></div>
</div>
<div class="woocommerce-order mh-thankyou max-w-[1240px] mx-auto px-4 md:px-8 pt-2 md:pt-4 pb-16 md:pb-20">

	<?php if ( $order ) : ?>
		<?php do_action( 'woocommerce_before_thankyou', $order->get_id() ); ?>

		<?php if ( $order->has_status( 'failed' ) ) : ?>
			<div class="mt-8 max-w-3xl mx-auto bg-surface-container-lowest border border-error/30 rounded-xl p-8 text-center">
				<div class="w-14 h-14 mx-auto rounded-lg bg-error-container text-on-error-container flex items-center justify-center mb-4"><?php mh_the_icon( 'error', 'text-[28px]' ); ?></div>
				<?php
				$default_order_failed_text = esc_html__( 'Unfortunately your order cannot be processed as the originating bank/merchant has declined your transaction. Please attempt your purchase again.', 'nesavu-weaves' );
				$order_failed_text         = apply_filters( 'woocommerce_thankyou_order_failed_text', $default_order_failed_text, $order );
				$order_failed_text         = is_string( $order_failed_text ) ? $order_failed_text : $default_order_failed_text;
				?>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed font-body-lg text-body-lg text-on-surface"><?php echo wp_kses_post( $order_failed_text ); ?></p>
				<p class="woocommerce-notice woocommerce-notice--error woocommerce-thankyou-order-failed-actions mt-6 flex flex-wrap justify-center gap-3">
					<a href="<?php echo esc_url( $order->get_checkout_payment_url() ); ?>" class="button pay mh-btn-primary"><?php esc_html_e( 'Pay', 'nesavu-weaves' ); ?></a>
					<?php if ( is_user_logged_in() ) : ?>
						<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="button pay mh-btn-secondary"><?php esc_html_e( 'My account', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
				</p>
			</div>
		<?php else : ?>
			<section class="mt-6 md:mt-8 relative overflow-hidden bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-6 py-10 md:p-14 text-center shadow-sm">
				<div class="absolute top-0 right-0 w-40 h-40 mh-filigree opacity-60 pointer-events-none"></div>
				<div class="relative w-16 h-16 mx-auto rounded-xl bg-[#FAF6EE] border border-dashed border-secondary flex items-center justify-center text-secondary mb-4"><?php mh_the_icon( 'inventory_2', 'text-[30px]' ); ?><span class="absolute -bottom-1.5 -right-1.5 w-6 h-6 rounded-[9999px] bg-primary text-white flex items-center justify-center"><?php mh_the_icon( 'check', 'text-[14px]' ); ?></span></div>
				<div class="flex items-center justify-center gap-3 mb-3 font-label-caps text-[10px] uppercase tracking-[0.2em] text-secondary"><span class="w-8 h-px bg-secondary/50"></span><?php esc_html_e( 'Order Confirmed', 'nesavu-weaves' ); ?><span class="w-8 h-px bg-secondary/50"></span></div>
				<?php wc_get_template( 'checkout/order-received.php', array( 'order' => $order ) ); ?>
				<p class="font-body-md text-body-md text-on-surface-variant max-w-2xl mx-auto mt-3"><?php /* translators: %s: email */ ?><?php echo wp_kses_post( sprintf( __( 'We have received your order. A confirmation has been sent to %s – we will message you again with the tracking link once your saree is dispatched.', 'nesavu-weaves' ), '<strong class="text-on-surface">' . esc_html( $order->get_billing_email() ) . '</strong>' ) ); ?></p>
				<div class="mt-6 inline-flex flex-wrap items-center justify-center gap-x-4 gap-y-2 px-5 py-3 rounded-lg bg-surface-container-low border border-outline-variant/40 font-label-md text-label-md text-primary">
					<?php /* translators: %s: order number */ ?>
					<span class="flex items-center gap-1.5"><?php mh_the_icon( 'receipt_long', 'text-[18px]' ); ?><?php echo esc_html( sprintf( __( 'Order Reference: #%s', 'nesavu-weaves' ), $order->get_order_number() ) ); ?></span>
					<span class="hidden sm:inline text-outline-variant">•</span>
					<span class="flex items-center gap-1.5"><?php mh_the_icon( 'local_shipping', 'text-[18px]' ); ?><?php esc_html_e( 'Dispatch within 1–2 working days', 'nesavu-weaves' ); ?></span>
				</div>
			</section>

			<ul class="woocommerce-order-overview woocommerce-thankyou-order-details order_details mt-6 grid grid-cols-2 md:grid-cols-[repeat(auto-fit,minmax(170px,1fr))] gap-3 p-3 bg-surface-container-low rounded-xl border border-outline-variant/30">
				<li class="woocommerce-order-overview__order order bg-surface-container-lowest rounded-lg p-4 border border-outline-variant/20">
					<span class="block text-label-sm font-label-sm uppercase tracking-wider text-on-surface-variant mb-1"><?php esc_html_e( 'Order number', 'nesavu-weaves' ); ?></span>
					<strong class="font-title-lg text-title-lg text-primary">#<?php echo $order->get_order_number(); // phpcs:ignore ?></strong>
				</li>
				<li class="woocommerce-order-overview__date date bg-surface-container-lowest rounded-lg p-4 border border-outline-variant/20">
					<span class="block text-label-sm font-label-sm uppercase tracking-wider text-on-surface-variant mb-1"><?php esc_html_e( 'Order date', 'nesavu-weaves' ); ?></span>
					<strong class="font-title-md text-title-md text-on-surface"><?php echo wc_format_datetime( $order->get_date_created() ); // phpcs:ignore ?></strong>
				</li>
				<?php if ( is_user_logged_in() && $order->get_user_id() === get_current_user_id() && $order->get_billing_email() ) : ?>
					<li class="woocommerce-order-overview__email email bg-surface-container-lowest rounded-lg p-4 border border-outline-variant/20 min-w-0">
						<span class="block text-label-sm font-label-sm uppercase tracking-wider text-on-surface-variant mb-1"><?php esc_html_e( 'Email', 'nesavu-weaves' ); ?></span>
						<strong class="font-title-md text-title-md text-on-surface block truncate"><?php echo esc_html( $order->get_billing_email() ); ?></strong>
					</li>
				<?php endif; ?>
				<li class="woocommerce-order-overview__total total bg-surface-container-lowest rounded-lg p-4 border border-outline-variant/20">
					<span class="block text-label-sm font-label-sm uppercase tracking-wider text-on-surface-variant mb-1"><?php esc_html_e( 'Total', 'nesavu-weaves' ); ?></span>
					<strong class="font-title-lg text-title-lg text-primary"><?php echo $order->get_formatted_order_total(); // phpcs:ignore ?></strong>
				</li>
				<?php if ( $order->get_payment_method_title() ) : ?>
					<li class="woocommerce-order-overview__payment-method method bg-surface-container-lowest rounded-lg p-4 border border-outline-variant/20">
						<span class="block text-label-sm font-label-sm uppercase tracking-wider text-on-surface-variant mb-1"><?php esc_html_e( 'Payment', 'nesavu-weaves' ); ?></span>
						<strong class="font-title-md text-title-md text-on-surface flex items-center gap-1.5"><?php mh_the_icon( 'verified_user', 'text-[16px] text-secondary' ); ?><?php echo wp_kses_post( $order->get_payment_method_title() ); ?></strong>
					</li>
				<?php endif; ?>
			</ul>
		<?php endif; ?>

		<?php if ( ! $order->has_status( 'failed' ) ) : ?>
			<?php
			$mh_stage  = $order->has_status( 'completed' ) ? 4 : ( $order->get_meta( '_mh_sr_awb' ) ? 3 : 2 );
			$mh_ship   = $order->get_shipping_city() ? $order->get_shipping_city() : $order->get_billing_city();
			$mh_pin    = $order->get_shipping_postcode() ? $order->get_shipping_postcode() : $order->get_billing_postcode();
			$mh_days   = max( 2, (int) mh_opt( 'pincode_days' ) );
			$mh_eta    = wp_date( 'D, j M', strtotime( '+' . $mh_days . ' days', $order->get_date_created() ? $order->get_date_created()->getTimestamp() : time() ) );
			$mh_stages = array(
				1 => array( 'done_all', __( 'Order Placed', 'nesavu-weaves' ), wc_format_datetime( $order->get_date_created(), 'j M, g:i A' ) ),
				2 => array( 'fact_check', __( 'Quality Check & Packing', 'nesavu-weaves' ), __( 'Within 1–2 working days', 'nesavu-weaves' ) ),
				3 => array( 'local_shipping', __( 'Shipped', 'nesavu-weaves' ), __( 'Tracking number by email', 'nesavu-weaves' ) ),
				4 => array( 'home', __( 'Delivered', 'nesavu-weaves' ), $mh_ship ? $mh_ship : __( 'At your doorstep', 'nesavu-weaves' ) ),
			);
			?>
			<section class="mt-6 bg-white border border-champagne-border rounded-lg p-5 md:p-7 shadow-sm">
				<div class="flex flex-col md:flex-row md:items-end justify-between gap-3 pb-4 mb-6 border-b border-champagne-border">
					<div>
						<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary flex items-center gap-1.5"><?php mh_the_icon( 'schedule', 'text-[14px]' ); ?><?php esc_html_e( 'Delivery Progress', 'nesavu-weaves' ); ?></span>
						<?php /* translators: %s: date */ ?>
						<h2 class="font-headline-sm text-[20px] md:text-[22px] text-primary mt-1"><?php echo esc_html( sprintf( __( 'Estimated Delivery: %s', 'nesavu-weaves' ), $mh_eta ) ); ?></h2>
					</div>
					<?php if ( $mh_ship ) : ?>
						<span class="inline-flex items-center gap-2 px-3 py-2 border border-champagne-border rounded text-[12px] text-charcoal-muted"><?php mh_the_icon( 'location_on', 'text-[16px] text-primary' ); ?><?php esc_html_e( 'Delivering to:', 'nesavu-weaves' ); ?> <strong class="text-on-surface"><?php echo esc_html( trim( $mh_ship . ' – ' . $mh_pin, ' –' ) ); ?></strong></span>
					<?php endif; ?>
				</div>
				<ol class="grid grid-cols-2 md:grid-cols-4 gap-y-6">
					<?php foreach ( $mh_stages as $mh_n => $mh_st ) : ?>
						<?php
						$mh_done = $mh_n < $mh_stage || 4 === $mh_stage;
						$mh_on   = $mh_n === $mh_stage && 4 !== $mh_stage;
						?>
						<li class="relative flex flex-col items-center text-center px-2">
							<?php if ( $mh_n < 4 ) : ?><span class="hidden md:block absolute top-5 left-1/2 w-full h-px <?php echo $mh_n < $mh_stage ? 'bg-primary' : 'bg-champagne-border'; ?>"></span><?php endif; ?>
							<span class="relative z-10 w-10 h-10 rounded-lg flex items-center justify-center <?php echo $mh_done ? 'bg-primary text-white' : ( $mh_on ? 'bg-white border-2 border-primary text-primary' : 'bg-white border border-champagne-border text-outline' ); ?>"><?php mh_the_icon( $mh_st[0], 'text-[20px]' ); ?></span>
							<span class="mt-3 font-label-caps text-[9px] uppercase tracking-wider <?php echo $mh_on ? 'text-primary font-bold' : 'text-charcoal-muted'; ?>"><?php /* translators: %d: stage */ echo esc_html( sprintf( __( 'Stage %02d', 'nesavu-weaves' ), $mh_n ) ); ?></span>
							<span class="font-headline-sm text-[15px] md:text-[16px] <?php echo $mh_done || $mh_on ? 'text-primary' : 'text-charcoal-muted'; ?>"><?php echo esc_html( $mh_st[1] ); ?></span>
							<span class="text-[11px] text-charcoal-muted"><?php echo esc_html( $mh_st[2] ); ?></span>
							<span class="mt-1.5 px-2 py-0.5 rounded text-[9px] uppercase tracking-wider <?php echo $mh_done ? 'bg-surface-container text-charcoal-muted' : ( $mh_on ? 'bg-error-container text-primary font-semibold' : 'bg-surface-container-low text-outline' ); ?>"><?php echo esc_html( $mh_done ? __( 'Completed', 'nesavu-weaves' ) : ( $mh_on ? __( 'Current Status', 'nesavu-weaves' ) : __( 'Upcoming', 'nesavu-weaves' ) ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ol>
				<?php if ( mh_opt( 'thankyou_note_text' ) ) : ?>
					<p class="mt-6 p-3 rounded bg-surface-container-low text-[12px] text-charcoal-muted flex items-start gap-2"><?php mh_the_icon( 'spa', 'text-[16px] text-secondary shrink-0' ); ?><span><strong class="text-on-surface"><?php echo esc_html( mh_opt( 'thankyou_note_title' ) ); ?>:</strong> <?php echo esc_html( mh_opt( 'thankyou_note_text' ) ); ?></span></p>
				<?php endif; ?>
			</section>
		<?php endif; ?>

		<div class="mt-8 grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
			<div class="lg:col-span-8 space-y-6">
				<?php do_action( 'woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id() ); ?>
				<?php do_action( 'woocommerce_thankyou', $order->get_id() ); ?>
			</div>
			<aside class="lg:col-span-4 space-y-5">
				<div class="bg-white border border-champagne-border rounded-lg p-5 md:p-6">
					<h3 class="font-headline-sm text-[17px] text-primary mb-3"><?php esc_html_e( 'Good to Know', 'nesavu-weaves' ); ?></h3>
					<ul class="space-y-3 font-body-sm text-[13px]">
						<li class="flex items-start gap-2"><?php mh_the_icon( 'videocam', 'text-[18px] text-secondary shrink-0' ); ?><span><strong class="text-on-surface"><?php esc_html_e( 'Record an unboxing video', 'nesavu-weaves' ); ?></strong><br><span class="text-charcoal-muted"><?php esc_html_e( 'Needed for any damage or exchange request.', 'nesavu-weaves' ); ?></span></span></li>
						<li class="flex items-start gap-2"><?php mh_the_icon( 'local_shipping', 'text-[18px] text-secondary shrink-0' ); ?><span><strong class="text-on-surface"><?php esc_html_e( 'Tracking link', 'nesavu-weaves' ); ?></strong><br><span class="text-charcoal-muted"><?php esc_html_e( 'Sent by email as soon as your parcel is shipped.', 'nesavu-weaves' ); ?></span></span></li>
					</ul>
				</div>
				<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
					<div class="bg-tertiary-container text-on-tertiary rounded-xl p-5 md:p-6">
						<h3 class="font-headline-sm text-title-lg text-on-tertiary flex items-center gap-2 mb-2"><?php mh_the_icon( 'support_agent', 'text-secondary-fixed' ); ?><?php esc_html_e( 'Need help with your order?', 'nesavu-weaves' ); ?></h3>
						<p class="font-body-sm text-body-sm text-on-tertiary/80 mb-4"><?php esc_html_e( 'Questions about your order, fall & pico or delivery? Message us on WhatsApp.', 'nesavu-weaves' ); ?></p>
						<?php /* translators: %s: order number */ ?>
						<a class="mh-btn-gold mh-btn-sm w-full" href="<?php echo esc_url( mh_whatsapp_url( sprintf( __( 'Hello! I need help with my order #%s', 'nesavu-weaves' ), $order->get_order_number() ) ) ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[16px]' ); ?><?php esc_html_e( 'Chat on WhatsApp', 'nesavu-weaves' ); ?></a>
					</div>
				<?php endif; ?>
			</aside>
		</div>

		<div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
			<?php if ( is_user_logged_in() ) : ?>
				<a class="mh-btn-primary" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><?php mh_the_icon( 'local_shipping', 'text-[18px]' ); ?><?php esc_html_e( 'Track Order', 'nesavu-weaves' ); ?></a>
			<?php endif; ?>
			<a class="mh-btn-secondary" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php mh_the_icon( 'storefront', 'text-[18px]' ); ?><?php esc_html_e( 'Continue Shopping', 'nesavu-weaves' ); ?></a>
		</div>
	<?php else : ?>
		<div class="mt-8 max-w-3xl mx-auto bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-8 text-center">
			<?php wc_get_template( 'checkout/order-received.php', array( 'order' => false ) ); ?>
		</div>
	<?php endif; ?>
</div>
