<?php
/**
 * Product card (shop, categories, search, related, Elementor product widgets).
 *
 * Two looks from the design:
 *  - "shop" (default): % off + full-width Add to Cart button.
 *  - "showcase" (home "Trending" grid): craft note + "Inclusive of taxes", no button.
 * Pick with wc_set_loop_prop( 'mh_card', 'showcase' ).
 *
 * @package Nesavu_Weaves
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, WC_Product::class ) || ! $product->is_visible() ) {
	return;
}

$mh_style    = wc_get_loop_prop( 'mh_card' ) ? wc_get_loop_prop( 'mh_card' ) : 'shop';
$mh_in_stock = $product->is_in_stock();
$mh_kicker   = mh_product_kicker( $product );
$mh_note     = mh_product_subtitle( $product );
$mh_link     = $product->get_permalink();
$mh_rating   = (float) $product->get_average_rating();
$mh_reviews  = (int) $product->get_review_count();
$mh_percent  = mh_discount_percent( $product );
?>
<li <?php wc_product_class( 'mh-product-card list-none', $product ); ?>>
	<article class="group h-full bg-white border border-champagne-border rounded-lg overflow-hidden flex flex-col transition-all duration-300 hover:shadow-md hover:border-secondary<?php echo $mh_in_stock ? '' : ' opacity-90'; ?>">
		<?php do_action( 'woocommerce_before_shop_loop_item' ); ?>

		<div class="relative aspect-[3/4] bg-warm-ivory overflow-hidden">
			<a class="block w-full h-full" href="<?php echo esc_url( $mh_link ); ?>" tabindex="-1" aria-hidden="true">
				<?php
				$mh_pos  = (int) wc_get_loop_prop( 'loop' );
				$mh_main = wc_get_loop_prop( 'is_shortcode' ) ? false : ( is_shop() || is_product_taxonomy() || is_search() );
				$mh_args = array(
					'class'   => 'w-full h-full object-cover transition-transform duration-700 ' . ( $mh_in_stock ? 'group-hover:scale-105' : 'grayscale-[35%]' ),
					'loading' => ( $mh_main && $mh_pos > 0 && $mh_pos <= 4 ) ? 'eager' : 'lazy',
					'sizes'   => '(max-width: 640px) 50vw, (max-width: 1280px) 33vw, 300px',
				);
				if ( $mh_main && $mh_pos > 0 && $mh_pos <= 2 ) {
					$mh_args['fetchpriority'] = 'high'; // First cards are above the fold – load them first.
				}
				echo $product->get_image( 'woocommerce_thumbnail', $mh_args ); // phpcs:ignore WordPress.Security.EscapeOutput
				if ( $mh_in_stock ) {
					echo mh_card_hover_image( $product ); // phpcs:ignore
				}
				?>
			</a>

			<?php if ( ! $mh_in_stock ) : ?>
				<div class="absolute inset-0 bg-[#1c1b1b]/35 backdrop-blur-[1px] flex flex-col items-center justify-center p-4 text-center z-10 pointer-events-none">
					<span class="bg-white text-[#6B1E2E] font-label-caps text-[11px] px-3 py-1.5 rounded uppercase tracking-widest shadow border border-champagne-border"><?php esc_html_e( 'Out of Stock', 'nesavu-weaves' ); ?></span>
					<?php if ( $product->get_meta( '_mh_oos_note' ) ) : ?>
						<span class="text-white text-[11px] mt-2"><?php echo esc_html( $product->get_meta( '_mh_oos_note' ) ); ?></span>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php
			mh_product_badges( $product );
			mh_wishlist_button( $product->get_id() );
			do_action( 'woocommerce_before_shop_loop_item_title' );
			?>
		</div>

		<div class="p-4 md:p-5 flex-1 flex flex-col justify-between">
			<div>
				<div class="flex items-center justify-between gap-2 text-secondary mb-1">
					<?php if ( $mh_kicker ) : ?>
						<span class="font-label-caps text-[10px] leading-4 uppercase tracking-wider line-clamp-1"><?php echo esc_html( $mh_kicker ); ?></span>
					<?php endif; ?>
					<?php if ( $mh_reviews && wc_review_ratings_enabled() ) : ?>
						<span class="flex items-center gap-0.5 shrink-0">
							<?php mh_the_icon( 'star-fill', 'text-[13px]' ); ?>
							<span class="font-label-caps text-[11px] leading-4"><?php echo esc_html( number_format_i18n( $mh_rating, 1 ) . ' (' . $mh_reviews . ')' ); ?></span>
						</span>
					<?php endif; ?>
				</div>
				<?php do_action( 'woocommerce_shop_loop_item_title' ); ?>
				<h3 class="woocommerce-loop-product__title font-headline-sm text-[16px] md:text-[17px] leading-snug font-medium text-primary group-hover:text-secondary transition-colors mb-1.5 line-clamp-2">
					<a href="<?php echo esc_url( $mh_link ); ?>"><?php echo esc_html( $product->get_name() ); ?></a>
				</h3>
				<?php if ( $mh_note ) : ?>
					<p class="font-body-sm text-[12px] leading-5 text-charcoal-muted mb-3 flex items-start gap-1.5">
						<?php mh_the_icon( 'schedule', 'text-[14px] mt-[3px] shrink-0' ); ?>
						<span class="line-clamp-1"><?php echo esc_html( $mh_note ); ?></span>
					</p>
				<?php endif; ?>
				<?php do_action( 'woocommerce_after_shop_loop_item_title' ); ?>
			</div>

			<div>
				<div class="pt-3 border-t border-champagne-border/60 flex items-baseline justify-between gap-2">
					<span class="mh-price mh-price--card <?php echo $mh_in_stock ? '' : 'is-muted'; ?>"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
					<?php if ( 'shop' === $mh_style && $mh_percent > 0 && $mh_in_stock ) : ?>
						<?php /* translators: %d: discount percent */ ?>
						<span class="font-label-caps text-[10px] text-[#1F7A4D] font-semibold whitespace-nowrap"><?php echo esc_html( sprintf( __( '%d%% Off', 'nesavu-weaves' ), $mh_percent ) ); ?></span>
					<?php elseif ( 'showcase' === $mh_style ) : ?>
						<span class="font-label-caps text-[10px] text-secondary font-semibold uppercase whitespace-nowrap hidden sm:inline"><?php esc_html_e( 'Inclusive of taxes', 'nesavu-weaves' ); ?></span>
					<?php endif; ?>
				</div>
				<?php if ( 'shop' === $mh_style ) : ?>
					<div class="mt-3">
						<?php
						if ( $mh_in_stock ) {
							mh_card_cart_button( $product, 'block' );
						} else {
							echo '<a class="w-full py-2.5 border border-[#6B1E2E] text-[#6B1E2E] font-label-caps text-[11px] uppercase tracking-wider rounded flex items-center justify-center gap-1.5 hover:bg-[#FAF6EE] transition-colors" href="' . esc_url( $mh_link ) . '">' . mh_icon( 'notifications', 'text-[15px]' ) . esc_html__( 'Notify Me', 'nesavu-weaves' ) . '</a>'; // phpcs:ignore
						}
						?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php do_action( 'woocommerce_after_shop_loop_item' ); ?>
	</article>
</li>
