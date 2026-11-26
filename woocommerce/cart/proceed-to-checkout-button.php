<?php
/**
 * Proceed to checkout button
 *
 * @package Nesavu_Weaves
 * @version 7.0.1
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<a href="<?php echo esc_url( wc_get_checkout_url() ); ?>" class="checkout-button button alt wc-forward w-full py-4 px-6 bg-primary-container hover:bg-primary text-on-primary font-label-lg text-label-lg tracking-widest uppercase rounded flex items-center justify-center gap-3 transition-all duration-200 shadow-md group">
	<?php mh_the_icon( 'lock', 'text-secondary-fixed text-lg' ); ?>
	<span><?php esc_html_e( 'Proceed to Checkout', 'nesavu-weaves' ); ?></span>
	<?php mh_the_icon( 'arrow_forward', 'text-sm group-hover:translate-x-1 transition-transform' ); ?>
</a>
