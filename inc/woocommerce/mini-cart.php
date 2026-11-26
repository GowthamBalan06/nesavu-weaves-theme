<?php
/**
 * Slide-out mini cart ("Your Bag") – contents are a WooCommerce cart fragment so they stay fresh
 * on cached pages. Quantity +/− and Remove work over AJAX.
 *
 * Turn it off in Customizer → Theme Options → Header → "Open the bag drawer…".
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Free-shipping threshold: Customizer value, else the "minimum amount" of the first Free Shipping method found.
 *
 * @return float
 */
function mh_free_shipping_min() {
	$min = (float) mh_opt( 'free_shipping_min' );
	if ( $min > 0 ) {
		return $min;
	}
	static $found = null;
	if ( null !== $found ) {
		return $found;
	}
	$found = 0.0;
	if ( class_exists( 'WC_Shipping_Zones' ) ) {
		foreach ( WC_Shipping_Zones::get_zones() as $zone ) {
			foreach ( $zone['shipping_methods'] as $method ) {
				if ( 'free_shipping' === $method->id && 'yes' === $method->enabled && ! empty( $method->min_amount ) ) {
					$found = (float) $method->min_amount;
					return $found;
				}
			}
		}
	}
	return $found;
}

/**
 * Inner drawer markup (replaced as a fragment).
 */
function mh_mini_cart_inner() {
	$cart  = WC()->cart;
	$count = $cart ? $cart->get_cart_contents_count() : 0;
	$min   = mh_free_shipping_min();
	$total = $cart ? (float) $cart->get_displayed_subtotal() : 0;
	?>
	<div class="mh-mini-cart h-full flex flex-col">
		<div class="p-5 border-b border-champagne-border bg-[#FDFBF7] flex items-center justify-between">
			<div class="flex items-baseline gap-2.5">
				<h3 id="mh-cart-title" class="font-headline-sm text-[20px] leading-7 text-[#6B1E2E] font-semibold tracking-wide"><?php esc_html_e( 'Your Bag', 'nesavu-weaves' ); ?></h3>
				<span class="font-label-caps text-[11px] text-charcoal-muted uppercase tracking-wider">(<?php echo esc_html( sprintf( /* translators: %d: items */ _n( '%d Item', '%d Items', $count, 'nesavu-weaves' ), $count ) ); ?>)</span>
			</div>
			<button type="button" class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-surface-container text-charcoal-muted hover:text-[#6B1E2E] transition-colors" data-mh-close aria-label="<?php esc_attr_e( 'Close bag', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'close', 'text-[20px]' ); ?></button>
		</div>

		<?php if ( $count && $min > 0 ) : ?>
			<div class="px-5 py-3.5 bg-[#FAF6EE] border-b border-champagne-border/60 text-center">
				<p class="font-body-sm text-[12px] leading-5 text-[#3B2418] mb-2">
					<?php
					if ( $total >= $min ) {
						echo '<span class="inline-flex items-center gap-1 font-semibold text-[#1F7A4D]">' . mh_icon( 'check_circle', 'text-[14px]' ) . esc_html__( 'You have unlocked free shipping', 'nesavu-weaves' ) . '</span>'; // phpcs:ignore
					} else {
						/* translators: %s: amount */
						echo wp_kses_post( sprintf( __( 'You\'re %s away from free shipping', 'nesavu-weaves' ), '<span class="font-semibold text-[#6B1E2E]">' . wc_price( $min - $total ) . '</span>' ) );
					}
					?>
				</p>
				<div class="w-full h-1.5 bg-[#E5DCCE] rounded-full overflow-hidden"><div class="h-full bg-[#B8913A] rounded-full transition-all duration-500" style="width:<?php echo esc_attr( min( 100, round( $total / $min * 100 ) ) ); ?>%"></div></div>
			</div>
		<?php endif; ?>

		<?php if ( ! $count ) : ?>
			<div class="flex-1 flex flex-col items-center justify-center text-center p-8 gap-4">
				<span class="w-16 h-16 rounded-full bg-[#FAF6EE] border border-champagne-border flex items-center justify-center text-[#B8913A]"><?php mh_the_icon( 'shopping_bag', 'text-[28px]' ); ?></span>
				<p class="font-headline-sm text-[18px] text-[#6B1E2E]"><?php esc_html_e( 'Your bag is empty', 'nesavu-weaves' ); ?></p>
				<p class="font-body-sm text-[13px] text-charcoal-muted max-w-[260px]"><?php esc_html_e( 'Explore our sarees and add your favourites to the bag.', 'nesavu-weaves' ); ?></p>
				<a class="mt-2 px-6 py-3 bg-[#550815] text-white font-label-caps text-[11px] uppercase tracking-wider rounded hover:bg-[#6B1E2E] transition-colors" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Shop Sarees', 'nesavu-weaves' ); ?></a>
			</div>
		<?php else : ?>
			<div class="flex-1 overflow-y-auto p-5 divide-y divide-champagne-border/70 mh-scrollbar">
				<?php
				foreach ( $cart->get_cart() as $key => $item ) :
					$product = isset( $item['data'] ) ? $item['data'] : null;
					if ( ! $product || ! $product->exists() || $item['quantity'] <= 0 ) {
						continue;
					}
					$link = $product->is_visible() ? $product->get_permalink( $item ) : '';
					$meta = wc_get_formatted_cart_item_data( $item, true );
					$max  = $product->get_max_purchase_quantity();
					?>
					<div class="py-4 first:pt-0 flex gap-4 items-start" data-mh-mc-item="<?php echo esc_attr( $key ); ?>">
						<a class="w-20 h-24 rounded border border-champagne-border overflow-hidden shrink-0 bg-warm-ivory" href="<?php echo esc_url( $link ? $link : '#' ); ?>">
							<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'w-full h-full object-cover' ) ); // phpcs:ignore ?>
						</a>
						<div class="flex-1 min-w-0 flex flex-col justify-between">
							<div class="flex justify-between items-start gap-2">
								<a class="font-headline-sm text-[15px] leading-snug text-[#6B1E2E] hover:text-[#B8913A]" href="<?php echo esc_url( $link ? $link : '#' ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
								<button type="button" class="text-[11px] font-label-caps uppercase text-charcoal-muted hover:text-[#6B1E2E] transition-colors underline shrink-0" data-mh-mc-qty="0" data-key="<?php echo esc_attr( $key ); ?>"><?php esc_html_e( 'Remove', 'nesavu-weaves' ); ?></button>
							</div>
							<?php if ( $meta ) : ?>
								<p class="font-body-sm text-[12px] leading-5 text-charcoal-muted mt-1"><?php echo esc_html( $meta ); ?></p>
							<?php endif; ?>
							<div class="flex items-center justify-between mt-3">
								<?php if ( $product->is_sold_individually() ) : ?>
									<span class="text-[12px] text-charcoal-muted"><?php esc_html_e( 'Qty: 1', 'nesavu-weaves' ); ?></span>
								<?php else : ?>
									<div class="flex items-center border border-champagne-border rounded bg-white">
										<button type="button" class="w-7 h-7 flex items-center justify-center text-charcoal-muted hover:text-[#6B1E2E] font-medium" data-mh-mc-qty="<?php echo (int) $item['quantity'] - 1; ?>" data-key="<?php echo esc_attr( $key ); ?>" aria-label="<?php esc_attr_e( 'Decrease quantity', 'nesavu-weaves' ); ?>">−</button>
										<span class="px-2 text-[12px] text-on-surface min-w-[20px] text-center"><?php echo (int) $item['quantity']; ?></span>
										<button type="button" class="w-7 h-7 flex items-center justify-center text-charcoal-muted hover:text-[#6B1E2E] font-medium disabled:opacity-30" data-mh-mc-qty="<?php echo (int) $item['quantity'] + 1; ?>" data-key="<?php echo esc_attr( $key ); ?>" aria-label="<?php esc_attr_e( 'Increase quantity', 'nesavu-weaves' ); ?>" <?php disabled( $max > 0 && $item['quantity'] >= $max ); ?>>+</button>
									</div>
								<?php endif; ?>
								<span class="font-price-lg text-[15px] font-semibold text-on-surface"><?php echo wp_kses_post( $cart->get_product_subtotal( $product, $item['quantity'] ) ); ?></span>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="p-5 bg-[#FDFBF7] border-t border-champagne-border shadow-md space-y-3">
				<div class="flex items-baseline justify-between">
					<span class="font-label-caps text-[12px] text-[#3B2418] uppercase tracking-wider font-semibold"><?php esc_html_e( 'Subtotal', 'nesavu-weaves' ); ?></span>
					<span class="font-price-lg text-[18px] font-semibold text-on-surface"><?php echo wp_kses_post( $cart->get_cart_subtotal() ); ?></span>
				</div>
				<p class="font-body-sm text-[11px] text-charcoal-muted"><?php esc_html_e( 'Shipping and discounts are calculated at checkout.', 'nesavu-weaves' ); ?></p>
				<div class="grid grid-cols-2 gap-2.5 pt-1">
					<a class="px-4 py-3 text-center border border-[#6B1E2E] text-[#6B1E2E] font-label-caps text-[11px] uppercase tracking-wider rounded hover:bg-[#FAF6EE] transition-colors" href="<?php echo esc_url( wc_get_cart_url() ); ?>"><?php esc_html_e( 'View Bag', 'nesavu-weaves' ); ?></a>
					<a class="px-4 py-3 text-center bg-[#550815] text-white font-label-caps text-[11px] uppercase tracking-wider rounded hover:bg-[#6B1E2E] transition-colors inline-flex items-center justify-center gap-1.5" href="<?php echo esc_url( wc_get_checkout_url() ); ?>"><?php esc_html_e( 'Checkout', 'nesavu-weaves' ); ?> <?php mh_the_icon( 'lock', 'text-[14px]' ); ?></a>
				</div>
				<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
					<a class="flex items-center justify-center gap-1.5 text-[12px] text-charcoal-muted hover:text-[#1F7A4D] pt-1" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'text-[13px]' ); ?> <?php esc_html_e( 'Need help? Order on WhatsApp', 'nesavu-weaves' ); ?></a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}

add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		if ( mh_opt( 'mini_cart' ) ) {
			ob_start();
			mh_mini_cart_inner();
			$fragments['div.mh-mini-cart'] = ob_get_clean();
		}
		return $fragments;
	}
);

add_action( 'wp_ajax_mh_cart_qty', 'mh_ajax_cart_qty' );
add_action( 'wp_ajax_nopriv_mh_cart_qty', 'mh_ajax_cart_qty' );
/**
 * Change a cart line quantity (0 = remove) and return fresh fragments.
 */
function mh_ajax_cart_qty() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	$key = isset( $_POST['key'] ) ? sanitize_text_field( wp_unslash( $_POST['key'] ) ) : '';
	$qty = isset( $_POST['qty'] ) ? max( 0, (int) $_POST['qty'] ) : 0;
	if ( ! WC()->cart || ! $key || ! WC()->cart->get_cart_item( $key ) ) {
		wp_send_json_error( array( 'message' => __( 'This item is no longer in your bag.', 'nesavu-weaves' ) ) );
	}
	if ( 0 === $qty ) {
		WC()->cart->remove_cart_item( $key );
	} else {
		WC()->cart->set_quantity( $key, $qty, true );
	}
	WC()->cart->calculate_totals();
	wc_clear_notices();
	wp_send_json_success(
		array(
			'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array() ),
			'cart_hash' => WC()->cart->get_cart_hash(),
		)
	);
}
