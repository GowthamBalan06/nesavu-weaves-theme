<?php
/**
 * Simple product add to cart (quantity, Add to Cart, Buy Now).
 *
 * @package Nesavu_Weaves
 * @version 10.2.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! $product->is_purchasable() ) {
	return;
}

if ( $product->is_in_stock() ) : ?>

	<?php do_action( 'woocommerce_before_add_to_cart_form' ); ?>

	<form class="cart mh-cart-form space-y-4" action="<?php echo esc_url( apply_filters( 'woocommerce_add_to_cart_form_action', $product->get_permalink() ) ); ?>" method="post" enctype='multipart/form-data'>
		<?php do_action( 'woocommerce_before_add_to_cart_button' ); ?>

		<div class="flex items-center gap-3 md:gap-4">
			<?php
			do_action( 'woocommerce_before_add_to_cart_quantity' );

			woocommerce_quantity_input(
				array(
					'min_value'   => $product->get_min_purchase_quantity(),
					'max_value'   => $product->get_max_purchase_quantity(),
					'input_value' => isset( $_POST['quantity'] ) ? wc_stock_amount( wp_unslash( $_POST['quantity'] ) ) : $product->get_min_purchase_quantity(), // phpcs:ignore WordPress.Security.NonceVerification.Missing
				)
			);

			do_action( 'woocommerce_after_add_to_cart_quantity' );
			?>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="single_add_to_cart_button button alt mh-atc flex-1 h-12 px-6 bg-primary-container text-on-primary font-label-lg text-label-lg uppercase tracking-wider rounded-lg hover:bg-primary transition-colors flex items-center justify-center gap-2 shadow-sm">
				<?php mh_the_icon( 'shopping_bag', 'text-lg' ); ?><span><?php echo esc_html( $product->single_add_to_cart_text() ); ?></span>
			</button>
		</div>

		<?php if ( mh_opt( 'product_buy_now' ) ) : ?>
			<button type="submit" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" class="mh-buy-now w-full py-3.5 px-6 border-2 border-secondary bg-secondary hover:bg-[#5d4201] hover:border-[#5d4201] text-white font-label-lg text-label-lg uppercase tracking-widest rounded-lg transition-colors flex items-center justify-center gap-2 font-bold" data-mh-buy-now>
				<?php mh_the_icon( 'bolt', 'text-lg' ); ?><span><?php esc_html_e( 'Buy Now – Secure Checkout', 'nesavu-weaves' ); ?></span>
			</button>
		<?php endif; ?>

		<?php do_action( 'woocommerce_after_add_to_cart_button' ); ?>
	</form>

	<?php do_action( 'woocommerce_after_add_to_cart_form' ); ?>

<?php endif; ?>
