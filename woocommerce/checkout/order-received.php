<?php
/**
 * "Order received" message.
 *
 * @package Nesavu_Weaves
 * @version 8.8.0
 */

defined( 'ABSPATH' ) || exit;
?>
<h1 class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary">
	<?php
	$message = apply_filters( 'woocommerce_thankyou_order_received_text', esc_html( __( 'Thank you. Your order has been received.', 'nesavu-weaves' ) ), $order );
	echo $message; // phpcs:ignore WordPress.Security.EscapeOutput
	?>
</h1>
