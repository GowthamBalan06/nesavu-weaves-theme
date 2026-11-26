<?php
/**
 * Cart page.
 *
 * @package Nesavu_Weaves
 * @version 11.2.0
 */

defined( 'ABSPATH' ) || exit;

$mh_count = WC()->cart->get_cart_contents_count();
?>
<?php
$mh_min      = function_exists( 'mh_free_shipping_min' ) ? (float) mh_free_shipping_min() : 0;
$mh_subtotal = (float) WC()->cart->get_displayed_subtotal();
$mh_left     = max( 0, $mh_min - $mh_subtotal );
$mh_pct      = $mh_min > 0 ? min( 100, round( $mh_subtotal / $mh_min * 100 ) ) : 100;
?>
<div class="mh-cart-page">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-16 md:pb-20">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>

		<header class="text-center mt-6 mb-6 md:mb-8">
			<div class="flex items-center justify-center gap-3 text-secondary mb-2" aria-hidden="true"><span class="w-10 h-px bg-secondary/50"></span><?php mh_the_icon( 'auto_awesome', 'text-[14px]' ); ?><span class="w-10 h-px bg-secondary/50"></span></div>
			<h1 class="font-headline-xl text-[30px] leading-10 md:text-headline-xl text-primary"><?php esc_html_e( 'Shopping Cart', 'nesavu-weaves' ); ?></h1>
			<?php /* translators: %d: items */ ?>
			<p class="font-body-md text-body-sm md:text-body-md text-charcoal-muted italic mt-1"><?php echo esc_html( mh_opt( 'cart_subtitle' ) ); ?> <span class="mh-cart-items-count not-italic">(<?php echo esc_html( sprintf( _n( '%d item', '%d items', $mh_count, 'nesavu-weaves' ), $mh_count ) ); ?>)</span></p>
			<?php mh_checkout_steps( 1 ); ?>
		</header>

		<?php if ( $mh_min > 0 ) : ?>
			<div class="bg-white border border-champagne-border rounded-lg px-4 md:px-5 py-3.5 mb-6 md:mb-8 shadow-sm">
				<div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
					<p class="flex items-center gap-2 text-[14px] text-on-surface">
						<?php mh_the_icon( 'local_shipping', 'text-[20px] text-primary' ); ?>
						<?php if ( $mh_left > 0 ) : ?>
							<?php /* translators: %s: amount */ ?>
							<span><?php echo wp_kses_post( sprintf( __( 'Add %s more to get <strong>FREE shipping!</strong>', 'nesavu-weaves' ), '<strong class="text-primary">' . wc_price( $mh_left ) . '</strong>' ) ); ?></span>
						<?php else : ?>
							<span><?php echo wp_kses_post( __( 'Yay! Your order qualifies for <strong>FREE shipping</strong>.', 'nesavu-weaves' ) ); ?></span>
						<?php endif; ?>
					</p>
					<span class="font-label-caps text-[10px] uppercase tracking-wider text-secondary font-semibold"><?php echo wp_kses_post( wc_price( $mh_subtotal ) . ' / ' . wc_price( $mh_min ) ); ?></span>
				</div>
				<div class="h-1.5 rounded-full bg-surface-container-high overflow-hidden"><div class="h-full rounded-full bg-gradient-to-r from-secondary to-primary transition-all" style="width: <?php echo (int) $mh_pct; ?>%"></div></div>
			</div>
		<?php endif; ?>

		<?php do_action( 'woocommerce_before_cart' ); ?>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-start">
			<section class="lg:col-span-8 flex flex-col gap-6" aria-label="<?php esc_attr_e( 'Cart items', 'nesavu-weaves' ); ?>">
				<form class="woocommerce-cart-form flex flex-col gap-6" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
					<?php do_action( 'woocommerce_before_cart_table' ); ?>

					<div class="shop_table cart woocommerce-cart-form__contents bg-white rounded-lg border border-champagne-border overflow-hidden shadow-sm">
						<div class="hidden md:grid grid-cols-12 gap-5 px-6 py-3.5 bg-surface-container-low border-b border-champagne-border font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted font-semibold">
							<div class="col-span-6"><?php esc_html_e( 'Product & Variations', 'nesavu-weaves' ); ?></div>
							<div class="col-span-2 text-center"><?php esc_html_e( 'Unit Price', 'nesavu-weaves' ); ?></div>
							<div class="col-span-2 text-center"><?php esc_html_e( 'Quantity', 'nesavu-weaves' ); ?></div>
							<div class="col-span-2 text-right pr-8"><?php esc_html_e( 'Subtotal', 'nesavu-weaves' ); ?></div>
						</div>

						<?php do_action( 'woocommerce_before_cart_contents' ); ?>

						<?php
						foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
							$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
							$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
							$visible    = apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key );

							if ( $_product instanceof WC_Product && $_product->exists() && $cart_item['quantity'] > 0 && $visible ) {
								$cart_item_name    = WC()->cart->get_item_product_name( $cart_item, $_product );
								$product_name      = apply_filters( 'woocommerce_cart_item_name', $cart_item_name, $cart_item, $cart_item_key );
								$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
								$parent            = wc_get_product( $product_id );
								$mh_badge          = $parent ? $parent->get_meta( '_mh_badge' ) : '';
								$mh_kicker         = $parent ? mh_product_kicker( $parent ) : '';
								?>
								<div class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?> p-4 md:px-6 md:py-5 border-b border-champagne-border last-of-type:border-b-0">
									<div class="relative grid grid-cols-[auto_1fr] md:grid-cols-12 gap-x-4 gap-y-3 md:gap-5 items-center md:pr-8">
										<div class="product-remove order-3 md:order-last col-start-2 md:col-start-auto md:absolute md:right-6 md:top-1/2 md:-translate-y-1/2 flex items-center justify-end -mt-1 md:mt-0">
											<?php
											echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput
												'woocommerce_cart_item_remove_link',
												sprintf(
													'<a role="button" href="%s" class="remove w-7 h-7 rounded-[9999px] flex items-center justify-center text-charcoal-muted hover:text-error hover:bg-error-container transition-all" aria-label="%s" data-product_id="%s" data-product_sku="%s">%s</a>',
													esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
													/* translators: %s is the product name */
													esc_attr( sprintf( __( 'Remove %s from cart', 'nesavu-weaves' ), wp_strip_all_tags( $product_name ) ) ),
													esc_attr( $product_id ),
													esc_attr( $_product->get_sku() ),
													mh_icon( 'close', 'text-lg' )
												),
												$cart_item_key
											);
											?>
										</div>

										<div class="product-thumbnail row-span-3 md:row-span-1 md:hidden">
											<?php
											$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'woocommerce_thumbnail', array( 'class' => 'w-full h-full object-cover' ) ), $cart_item, $cart_item_key );
											?>
											<span class="relative block w-20 h-[6.5rem] bg-surface-container rounded overflow-hidden border border-outline-variant/40"><?php echo $thumbnail; // phpcs:ignore ?></span>
										</div>

										<div class="product-name md:col-span-6 flex items-start gap-4 min-w-0" data-title="<?php esc_attr_e( 'Product', 'nesavu-weaves' ); ?>">
											<span class="hidden md:block relative w-[72px] h-24 flex-shrink-0 bg-surface-container rounded overflow-hidden border border-champagne-border">
												<?php echo $product_permalink ? '<a href="' . esc_url( $product_permalink ) . '">' . $thumbnail . '</a>' : $thumbnail; // phpcs:ignore ?>
												<?php if ( $mh_badge ) : ?>
													<span class="absolute bottom-1 left-1 bg-white/95 text-primary border border-champagne-border font-label-caps text-[8px] px-1 py-0.5 rounded uppercase max-w-[90%] truncate"><?php echo esc_html( $mh_badge ); ?></span>
												<?php endif; ?>
											</span>
											<div class="flex flex-col gap-1 min-w-0">
												<?php if ( $mh_kicker ) : ?>
													<span class="text-[10px] font-label-md uppercase tracking-widest text-secondary font-semibold"><?php echo esc_html( $mh_kicker ); ?></span>
												<?php endif; ?>
												<?php
												if ( ! $product_permalink ) {
													echo '<span class="font-headline-sm text-[17px] leading-6 text-primary">' . wp_kses_post( $product_name ) . '</span>';
												} else {
													echo '<a class="font-headline-sm text-[17px] leading-6 text-primary hover:text-secondary transition-colors" href="' . esc_url( $product_permalink ) . '">' . wp_kses_post( $product_name ) . '</a>';
												}
												do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
												echo '<div class="mh-cart-meta">' . wc_get_formatted_cart_item_data( $cart_item, false, $cart_item_name ) . '</div>'; // phpcs:ignore
												if ( $_product->get_sku() ) {
													echo '<span class="text-[11px] font-mono text-outline">' . esc_html__( 'SKU:', 'nesavu-weaves' ) . ' ' . esc_html( $_product->get_sku() ) . '</span>';
												}
												if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
													echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification text-[11px] text-secondary">' . esc_html__( 'Made to order – dispatch in 2–3 weeks', 'nesavu-weaves' ) . '</p>', $product_id ) );
												}
												?>
											</div>
										</div>

										<div class="product-price col-start-2 md:col-start-auto md:col-span-2 flex md:flex-col justify-between md:justify-center items-baseline md:items-center" data-title="<?php esc_attr_e( 'Price', 'nesavu-weaves' ); ?>">
											<span class="md:hidden font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Price', 'nesavu-weaves' ); ?></span>
											<span class="text-[15px] font-semibold text-on-surface"><?php echo apply_filters( 'woocommerce_cart_item_price', WC()->cart->get_product_price( $_product ), $cart_item, $cart_item_key ); // phpcs:ignore ?></span>
										</div>

										<div class="product-quantity col-start-2 md:col-start-auto md:col-span-2 flex md:justify-center items-center justify-between" data-title="<?php esc_attr_e( 'Quantity', 'nesavu-weaves' ); ?>">
											<span class="md:hidden font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Qty', 'nesavu-weaves' ); ?></span>
											<?php
											if ( $_product->is_sold_individually() ) {
												$min_quantity = 1;
												$max_quantity = 1;
											} else {
												$min_quantity = 0;
												$max_quantity = $_product->get_max_purchase_quantity();
											}
											$product_quantity = woocommerce_quantity_input(
												array(
													'input_name'   => "cart[{$cart_item_key}][qty]",
													'input_value'  => $cart_item['quantity'],
													'max_value'    => $max_quantity,
													'min_value'    => $min_quantity,
													'product_name' => $product_name,
												),
												$_product,
												false
											);
											echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore
											?>
										</div>

										<div class="product-subtotal col-start-2 md:col-start-auto md:col-span-2 flex md:flex-col justify-between md:justify-center items-baseline md:items-end" data-title="<?php esc_attr_e( 'Subtotal', 'nesavu-weaves' ); ?>">
											<span class="md:hidden font-label-sm text-label-sm text-on-surface-variant uppercase"><?php esc_html_e( 'Subtotal', 'nesavu-weaves' ); ?></span>
											<span class="text-[16px] font-bold text-primary"><?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // phpcs:ignore ?></span>
										</div>
									</div>
								</div>
								<?php
							}
						}
						?>

						<?php do_action( 'woocommerce_cart_contents' ); ?>
					</div>

					<div class="actions flex flex-col md:flex-row items-stretch md:items-center gap-3 md:gap-4 px-4 md:px-6 py-4 bg-white rounded-lg border border-champagne-border">
						<a class="hidden md:inline-flex items-center gap-1.5 font-headline-sm text-[14px] text-primary hover:text-secondary mr-auto" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php mh_the_icon( 'west', 'text-[16px]' ); ?><?php esc_html_e( 'Continue Shopping', 'nesavu-weaves' ); ?></a>
						<?php if ( wc_coupons_enabled() ) : ?>
							<div class="coupon w-full md:w-auto flex items-center gap-2">
								<label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'Coupon:', 'nesavu-weaves' ); ?></label>
								<span class="relative w-full md:w-56">
									<span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-outline"><?php mh_the_icon( 'redeem', 'text-base' ); ?></span>
									<input type="text" name="coupon_code" class="input-text w-full pl-9 pr-3 py-2.5 bg-surface-container-lowest border border-outline-variant/60 rounded text-sm text-on-surface focus:outline-none focus:ring-0 focus:border-primary placeholder:text-on-surface-variant/60 font-body-sm" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'Coupon code', 'nesavu-weaves' ); ?>" />
								</span>
								<button type="submit" class="button mh-coupon-btn px-5 py-2.5 bg-primary text-white text-[13px] font-medium rounded hover:bg-maroon-dark transition-colors whitespace-nowrap" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'nesavu-weaves' ); ?>"><?php esc_html_e( 'Apply Coupon', 'nesavu-weaves' ); ?></button>
								<?php do_action( 'woocommerce_cart_coupon' ); ?>
							</div>
						<?php endif; ?>
						<div class="w-full md:w-auto flex items-center justify-end gap-5">
							<button type="submit" class="button mh-update-cart px-5 py-2.5 border border-champagne-border text-on-surface text-[13px] rounded hover:border-primary hover:text-primary transition-colors" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'nesavu-weaves' ); ?>"><?php esc_html_e( 'Update Cart', 'nesavu-weaves' ); ?></button>
							<?php do_action( 'woocommerce_cart_actions' ); ?>
						</div>
						<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
					</div>

					<?php do_action( 'woocommerce_after_cart_contents' ); ?>
					<?php do_action( 'woocommerce_after_cart_table' ); ?>
				</form>

				<?php if ( mh_opt( 'cart_note_title' ) ) : ?>
					<div class="p-4 md:p-5 rounded-lg bg-[#FAF6EE] border border-champagne-border flex items-start gap-4">
						<div class="w-10 h-10 rounded-[9999px] border border-secondary/60 bg-white flex items-center justify-center flex-shrink-0 text-secondary"><?php mh_the_icon( 'inventory_2', 'text-xl' ); ?></div>
						<div>
							<h4 class="font-headline-sm text-[15px] text-primary"><?php echo esc_html( mh_opt( 'cart_note_title' ) ); ?></h4>
							<p class="font-body-sm text-[13px] text-charcoal-muted mt-0.5 leading-relaxed"><?php echo esc_html( mh_opt( 'cart_note_text' ) ); ?></p>
						</div>
					</div>
				<?php endif; ?>
			</section>

			<aside class="lg:col-span-4 lg:sticky lg:top-28" aria-label="<?php esc_attr_e( 'Order summary', 'nesavu-weaves' ); ?>">
				<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
				<div class="cart-collaterals">
					<?php do_action( 'woocommerce_cart_collaterals' ); ?>
				</div>
				<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
					<a class="mt-4 flex items-center gap-3 bg-white border border-champagne-border rounded-lg p-4 hover:border-secondary transition-colors" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener">
						<span class="text-secondary inline-flex"><?php mh_the_icon( 'diamond', 'text-[22px]' ); ?></span>
						<span>
							<span class="block font-body-sm text-[13px] font-semibold text-primary"><?php esc_html_e( 'Need help choosing?', 'nesavu-weaves' ); ?></span>
							<span class="block font-body-sm text-[12px] text-charcoal-muted"><?php esc_html_e( 'Chat with us on WhatsApp – we can share more photos or a video of any saree.', 'nesavu-weaves' ); ?></span>
						</span>
					</a>
				<?php endif; ?>
			</aside>
		</div>
	</div>

	<?php
	$mh_cross = array_map( 'absint', WC()->cart->get_cross_sells() );
	if ( ! $mh_cross ) {
		$mh_in_cart = wp_list_pluck( WC()->cart->get_cart(), 'product_id' );
		$mh_cross   = array_diff( wc_get_featured_product_ids(), $mh_in_cart );
		shuffle( $mh_cross );
	}
	$mh_cross = array_slice( array_values( $mh_cross ), 0, 4 );
	if ( $mh_cross ) :
		?>
		<section class="cross-sells py-12 md:py-14 border-t border-champagne-border">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8">
				<?php mh_section_heading( mh_opt( 'cart_cross_kicker' ), apply_filters( 'woocommerce_product_cross_sells_products_heading', mh_opt( 'cart_cross_title' ) ), mh_opt( 'cart_cross_text' ), 'left', '<a class="mh-link shrink-0" href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '">' . esc_html__( 'View all sarees', 'nesavu-weaves' ) . mh_icon( 'arrow_forward', 'text-[14px]' ) . '</a>' ); ?>
				<?php mh_render_product_grid( $mh_cross, 4, 'cross-sells' ); ?>
			</div>
		</section>
	<?php endif; ?>

	<?php do_action( 'woocommerce_after_cart' ); ?>
</div>
