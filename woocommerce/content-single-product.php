<?php
/**
 * Single product layout: gallery (7 cols) + purchase panel (5 cols), tabs, related.
 *
 * @package Nesavu_Weaves
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // phpcs:ignore WordPress.Security.EscapeOutput
	return;
}

$mh_edition  = $product->get_meta( '_mh_edition' );
$mh_count    = (int) $product->get_review_count();
$mh_average  = (float) $product->get_average_rating();
$mh_craft    = $product->get_meta( '_mh_craft_note' ) ? $product->get_meta( '_mh_craft_note' ) : mh_opt( 'product_craft_text' );
$mh_craft_t  = mh_opt( 'product_craft_title' );
if ( ! $product->get_meta( '_mh_craft_note' ) && function_exists( 'mh_is_elampillai_product' ) && mh_is_elampillai_product( $product ) ) {
	$mh_craft_t = __( 'Woven in Elampillai', 'nesavu-weaves' );
	$mh_craft   = __( 'Picked from trusted weaving units in Elampillai, Salem • Checked for defects before dispatch.', 'nesavu-weaves' );
}
$mh_percent  = mh_discount_percent( $product );
$mh_url      = rawurlencode( get_permalink() );
$mh_title    = rawurlencode( get_the_title() );
$mh_image    = rawurlencode( (string) wp_get_attachment_image_url( $product->get_image_id(), 'large' ) );
$mh_fabric   = $product->get_attribute( 'pa_fabric' );
$mh_specs    = array_filter(
	array(
		array( 'texture', $mh_fabric, __( 'Fabric', 'nesavu-weaves' ) ),
		array( 'straighten', $product->get_attribute( 'Saree Length' ), __( 'Length', 'nesavu-weaves' ) ),
		array( 'workspace_premium', $product->get_attribute( 'pa_zari' ), __( 'Zari', 'nesavu-weaves' ) ),
		array( 'border_style', $product->get_attribute( 'pa_weave' ), __( 'Border & Design', 'nesavu-weaves' ) ),
	),
	function ( $row ) {
		return '' !== trim( (string) $row[1] );
	}
);
$mh_gateways = function_exists( 'WC' ) && WC()->payment_gateways() ? WC()->payment_gateways()->get_available_payment_gateways() : array();
$mh_assure   = array_filter(
	array(
		isset( $mh_gateways['cod'] ) ? array( 'payments', __( 'COD Available', 'nesavu-weaves' ) ) : null,
		array( 'published_with_changes', __( 'Damage Protection', 'nesavu-weaves' ) ),
		array( 'verified', __( 'Quality Checked', 'nesavu-weaves' ) ),
		array( 'lock', __( 'Secure Payment', 'nesavu-weaves' ) ),
	)
);
?>
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'mh-single', $product ); ?>>

	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 md:pt-6 pb-2">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
	</div>

	<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-5 md:py-6 pb-14 md:pb-20">
		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 xl:gap-14">

			<section class="lg:col-span-7 flex flex-col gap-6" aria-label="<?php esc_attr_e( 'Product images', 'nesavu-weaves' ); ?>">
				<?php
				do_action( 'woocommerce_before_single_product_summary' );
				wc_get_template( 'single-product/product-image.php' );
				?>
				<?php if ( $mh_craft && $mh_craft_t ) : ?>
					<div class="hidden lg:flex bg-surface-container-low border border-outline-variant/40 rounded-lg p-5 items-start gap-4">
						<div class="w-12 h-12 rounded-full bg-secondary-container/30 border border-secondary flex items-center justify-center shrink-0 text-secondary"><?php mh_the_icon( 'history_edu', 'text-2xl' ); ?></div>
						<div class="space-y-1">
							<h4 class="font-headline-sm text-title-md text-primary"><?php echo esc_html( $mh_craft_t ); ?></h4>
							<p class="font-body-md text-body-sm text-on-surface-variant leading-relaxed"><?php echo esc_html( $mh_craft ); ?></p>
						</div>
					</div>
				<?php endif; ?>
			</section>

			<section class="summary entry-summary lg:col-span-5 flex flex-col justify-start gap-5 md:gap-6 lg:sticky lg:top-28 lg:self-start" aria-label="<?php esc_attr_e( 'Product details', 'nesavu-weaves' ); ?>">
				<div class="space-y-3">
					<div class="flex items-center justify-between gap-3">
						<span class="text-label-sm font-label-sm uppercase tracking-widest text-secondary font-bold"><?php echo esc_html( $mh_edition ? $mh_edition : mh_product_kicker( $product ) ); ?></span>
						<?php if ( wc_product_sku_enabled() && $product->get_sku() ) : ?>
							<span class="text-label-sm font-label-sm text-outline"><?php esc_html_e( 'SKU:', 'nesavu-weaves' ); ?> <span class="sku"><?php echo esc_html( $product->get_sku() ); ?></span></span>
						<?php endif; ?>
					</div>
					<h1 class="product_title entry-title font-headline-lg text-headline-md-mobile md:text-headline-md lg:text-headline-lg text-primary leading-tight"><?php the_title(); ?></h1>
					<div class="flex flex-wrap items-center gap-x-3 gap-y-1 pt-1 border-b border-outline-variant/30 pb-4">
						<?php if ( $mh_count && wc_review_ratings_enabled() ) : ?>
							<span class="flex items-center text-secondary" aria-hidden="true">
								<?php
								for ( $mh_s = 1; $mh_s <= 5; $mh_s++ ) {
									$mh_icon = $mh_average >= $mh_s ? 'star-fill' : ( $mh_average >= $mh_s - 0.5 ? 'star_half-fill' : 'star' );
									mh_the_icon( $mh_icon, 'text-lg' );
								}
								?>
							</span>
							<span class="font-body-md text-body-sm font-semibold text-on-surface"><?php echo esc_html( number_format_i18n( $mh_average, 1 ) ); ?></span>
							<?php /* translators: %d: reviews */ ?>
							<a class="text-body-sm font-body-sm text-outline hover:text-primary transition-colors underline decoration-outline-variant underline-offset-2" href="#reviews"><?php echo esc_html( sprintf( _n( '(%d verified review)', '(%d verified reviews)', $mh_count, 'nesavu-weaves' ), $mh_count ) ); ?></a>
							<span class="text-outline-variant">•</span>
						<?php endif; ?>
						<?php if ( $mh_fabric ) : ?>
							<span class="inline-flex items-center gap-1 text-[11px] font-label-sm text-primary uppercase tracking-wide bg-[#FAF6EE] border border-champagne-border px-2 py-0.5 rounded"><?php mh_the_icon( 'texture', 'text-xs text-secondary' ); ?> <?php echo esc_html( $mh_fabric ); ?></span>
						<?php endif; ?>
					</div>
				</div>

				<div class="bg-surface-container-low/70 border border-outline-variant/30 rounded-lg p-4 md:p-5 space-y-2">
					<div class="flex flex-wrap items-center gap-3 md:gap-4">
						<span class="price mh-price mh-price--xl"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
						<?php if ( $mh_percent > 0 ) : ?>
							<span class="bg-primary text-on-primary text-label-sm font-label-sm uppercase px-2.5 py-1 rounded tracking-wider">
								<?php
								if ( $product->is_type( 'simple' ) && $product->get_regular_price() ) {
									$mh_save = (float) $product->get_regular_price() - (float) $product->get_sale_price();
									/* translators: 1: amount 2: percent */
									echo esc_html( sprintf( __( 'Save %1$s (%2$d%% off)', 'nesavu-weaves' ), wp_strip_all_tags( wc_price( $mh_save, array( 'decimals' => 0 ) ) ), $mh_percent ) );
								} else {
									/* translators: %d: percent */
									echo esc_html( sprintf( __( 'Up to %d%% off', 'nesavu-weaves' ), $mh_percent ) );
								}
								?>
							</span>
						<?php endif; ?>
					</div>
					<?php if ( mh_opt( 'product_tax_note' ) ) : ?>
						<p class="text-body-sm font-body-sm text-on-surface-variant flex items-center gap-1.5"><?php mh_the_icon( 'auto_fix_high', 'text-base text-secondary' ); ?><?php echo esc_html( mh_opt( 'product_tax_note' ) ); ?></p>
					<?php endif; ?>
				</div>

				<?php if ( $product->get_short_description() ) : ?>
					<div class="woocommerce-product-details__short-description font-body-md text-body-md text-on-surface-variant leading-relaxed"><?php echo wp_kses_post( apply_filters( 'woocommerce_short_description', $product->get_short_description() ) ); ?></div>
				<?php endif; ?>

				<?php get_template_part( 'template-parts/product/stock', null, array( 'product' => $product ) ); ?>

				<div class="mh-purchase">
					<?php
					// Theme renders title, price, excerpt and meta itself; add-to-cart (and plugin additions) run here.
					do_action( 'woocommerce_single_product_summary' );
					?>
				</div>

				<div class="flex flex-wrap items-center justify-center gap-x-6 gap-y-2 -mt-1">
					<?php mh_wishlist_button( $product->get_id(), 'inline' ); ?>
				</div>

				<?php if ( mh_opt( 'product_pincode' ) && $product->is_in_stock() && $product->needs_shipping() ) : ?>
					<div class="border border-outline-variant/40 rounded-lg p-4 bg-surface-container-low/40" data-mh-pincode data-product="<?php echo (int) $product->get_id(); ?>">
						<form class="space-y-2" novalidate>
							<label class="text-label-sm font-label-sm uppercase tracking-wider text-on-surface flex items-center gap-1.5 font-bold" for="mh-pincode"><?php mh_the_icon( 'local_shipping', 'text-sm text-secondary' ); ?><?php echo esc_html( mh_opt( 'pincode_title' ) ); ?></label>
							<div class="flex gap-2">
								<input class="flex-1 min-w-0 bg-surface-container-lowest border border-outline-variant/60 rounded px-3.5 py-2 text-body-sm font-body-sm focus:outline-none focus:ring-0 focus:border-primary text-on-surface" id="mh-pincode" maxlength="6" inputmode="numeric" pattern="[0-9]*" autocomplete="postal-code" placeholder="<?php esc_attr_e( 'Enter 6-digit PIN code', 'nesavu-weaves' ); ?>" type="text"/>
								<button type="submit" class="px-5 py-2 bg-secondary text-on-secondary font-label-sm text-label-sm uppercase tracking-wider rounded font-bold hover:bg-secondary/90 transition-colors"><?php esc_html_e( 'Check', 'nesavu-weaves' ); ?></button>
							</div>
							<p class="mt-2 text-[12px] text-on-surface-variant font-body-sm flex items-center gap-1" data-mh-pincode-msg><?php mh_the_icon( 'schedule', 'text-sm text-tertiary' ); ?><?php echo esc_html( str_replace( '{date}', wp_date( 'l', strtotime( '+' . max( 1, (int) mh_opt( 'pincode_days' ) ) . ' days' ) ), mh_opt( 'pincode_message' ) ) ); ?></p>
						</form>
					</div>
				<?php endif; ?>

				<?php if ( $mh_specs ) : ?>
					<div class="grid grid-cols-2 gap-x-4 gap-y-3 bg-surface-container-low border border-champagne-border rounded-lg p-4">
						<?php foreach ( $mh_specs as $mh_spec ) : ?>
							<div class="flex items-start gap-2.5">
								<span class="text-secondary inline-flex mt-0.5"><?php mh_the_icon( $mh_spec[0], 'text-[18px]' ); ?></span>
								<div class="min-w-0">
									<div class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted"><?php echo esc_html( $mh_spec[2] ); ?></div>
									<div class="font-body-sm text-[13px] font-semibold text-primary leading-5"><?php echo esc_html( $mh_spec[1] ); ?></div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<?php if ( mh_opt( 'product_disclaimer' ) ) : ?>
					<div class="flex items-start gap-2.5 bg-surface-container-low border border-champagne-border rounded-lg p-4" role="note">
						<span class="text-secondary inline-flex mt-0.5"><?php mh_the_icon( 'photo_camera', 'text-[18px]' ); ?></span>
						<div class="min-w-0">
							<div class="font-label-caps text-[10px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'About the photos', 'nesavu-weaves' ); ?></div>
							<p class="font-body-sm text-[13px] text-on-surface-variant leading-relaxed"><?php echo esc_html( mh_opt( 'product_disclaimer' ) ); ?>
							<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
								<?php /* translators: %s: product name */ ?>
								<a class="text-primary font-semibold hover:underline underline-offset-4" href="<?php echo esc_url( mh_whatsapp_url( sprintf( __( 'Hello! Please send a real photo of: %s', 'nesavu-weaves' ), get_the_title() ) . ' ' . get_permalink() ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask for a real photo', 'nesavu-weaves' ); ?> &rarr;</a>
							<?php endif; ?>
							</p>
						</div>
					</div>
				<?php endif; ?>

				<div class="grid grid-cols-<?php echo count( $mh_assure ) >= 4 ? '4' : '3'; ?> gap-2">
					<?php foreach ( $mh_assure as $mh_item ) : ?>
						<div class="flex flex-col items-center justify-center text-center gap-1 border border-champagne-border rounded-lg bg-white px-1 py-3">
							<span class="text-secondary inline-flex"><?php mh_the_icon( $mh_item[0], 'text-[20px]' ); ?></span>
							<span class="text-[10px] leading-3 text-charcoal-muted"><?php echo esc_html( $mh_item[1] ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>

				<div class="product_meta border-t border-outline-variant/30 pt-4 space-y-2.5 text-body-sm font-body-sm text-on-surface-variant">
					<?php do_action( 'woocommerce_product_meta_start' ); ?>
					<?php echo wc_get_product_category_list( $product->get_id(), ', ', '<div class="posted_in"><span class="text-outline uppercase text-[11px] font-label-sm font-bold tracking-wider mr-1">' . esc_html( _n( 'Category:', 'Categories:', count( $product->get_category_ids() ), 'nesavu-weaves' ) ) . '</span><span class="text-on-surface [&_a:hover]:text-primary">', '</span></div>' ); // phpcs:ignore ?>
					<?php echo wc_get_product_tag_list( $product->get_id(), ', ', '<div class="tagged_as"><span class="text-outline uppercase text-[11px] font-label-sm font-bold tracking-wider mr-1">' . esc_html( _n( 'Tag:', 'Tags:', count( $product->get_tag_ids() ), 'nesavu-weaves' ) ) . '</span><span class="text-on-surface [&_a:hover]:text-primary">', '</span></div>' ); // phpcs:ignore ?>
					<?php do_action( 'woocommerce_product_meta_end' ); ?>
					<div class="flex items-center gap-3 pt-2">
						<span class="text-outline uppercase text-[11px] font-label-sm font-bold tracking-wider"><?php esc_html_e( 'Share:', 'nesavu-weaves' ); ?></span>
						<div class="flex items-center gap-2 text-primary">
							<a class="w-8 h-8 rounded-full border border-outline-variant/60 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="https://wa.me/?text=<?php echo esc_attr( $mh_title . '%20' . $mh_url ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on WhatsApp', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'whatsapp', 'text-[14px]' ); ?></a>
							<a class="w-8 h-8 rounded-full border border-outline-variant/60 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_attr( $mh_url ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Share on Facebook', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'facebook', 'text-[14px]' ); ?></a>
							<a class="w-8 h-8 rounded-full border border-outline-variant/60 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" href="https://pinterest.com/pin/create/button/?url=<?php echo esc_attr( $mh_url ); ?>&media=<?php echo esc_attr( $mh_image ); ?>&description=<?php echo esc_attr( $mh_title ); ?>" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Pin it', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'pinterest', 'text-[14px]' ); ?></a>
							<button type="button" class="w-8 h-8 rounded-full border border-outline-variant/60 flex items-center justify-center hover:bg-primary hover:text-on-primary transition-colors" data-mh-copy="<?php echo esc_url( get_permalink() ); ?>" aria-label="<?php esc_attr_e( 'Copy link', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'link', 'text-[16px]' ); ?></button>
						</div>
					</div>
				</div>
			</section>
		</div>
	</div>

	<?php do_action( 'woocommerce_after_single_product_summary' ); ?>

	<?php if ( $product->is_purchasable() && $product->is_in_stock() ) : ?>
		<div class="mh-buybar fixed inset-x-0 bottom-0 z-40 bg-white/95 backdrop-blur border-t border-champagne-border shadow-[0_-8px_24px_-12px_rgba(31,31,31,.25)] translate-y-full transition-transform duration-300" data-mh-buybar aria-hidden="true">
			<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-2.5 md:py-3 flex items-center gap-3 md:gap-4">
				<span class="hidden sm:block w-11 h-14 rounded overflow-hidden border border-champagne-border shrink-0"><?php echo wp_kses_post( $product->get_image( 'thumbnail', array( 'class' => 'w-full h-full object-cover' ) ) ); ?></span>
				<div class="min-w-0 flex-1">
					<p class="hidden md:block font-headline-sm text-[15px] text-primary truncate"><?php the_title(); ?></p>
					<p class="mh-price text-[15px] font-semibold"><?php echo wp_kses_post( $product->get_price_html() ); ?></p>
				</div>
				<span class="hidden lg:inline-flex items-center gap-1.5 text-[12px] text-charcoal-muted"><?php mh_the_icon( 'local_shipping', 'text-[16px] text-secondary' ); ?><?php esc_html_e( 'Ready to dispatch', 'nesavu-weaves' ); ?></span>
				<button type="button" class="inline-flex items-center gap-2 px-4 md:px-6 py-2.5 bg-primary hover:bg-maroon-dark text-white font-label-caps text-[11px] md:text-[12px] uppercase tracking-wider rounded transition-colors" data-mh-buybar-add><?php mh_the_icon( 'shopping_bag', 'text-[16px]' ); ?><span><?php esc_html_e( 'Add to Bag', 'nesavu-weaves' ); ?></span></button>
				<?php if ( mh_opt( 'product_buy_now' ) ) : ?>
					<button type="button" class="hidden sm:inline-flex items-center gap-2 px-4 md:px-6 py-2.5 bg-secondary hover:bg-[#5d4201] text-white font-label-caps text-[11px] md:text-[12px] uppercase tracking-wider rounded transition-colors" data-mh-buybar-buy><?php mh_the_icon( 'bolt', 'text-[16px]' ); ?><span><?php esc_html_e( 'Buy Now', 'nesavu-weaves' ); ?></span></button>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
