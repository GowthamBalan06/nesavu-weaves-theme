<?php
/**
 * Wishlist page ([mh_wishlist] shortcode).
 *
 * Shared links (?mh_share=1,2,3) show a read-only list of someone else's wishlist.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$mh_shared = isset( $_GET['mh_share'] ) ? array_filter( array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_GET['mh_share'] ) ) ) ) ) : array();
$mh_ids    = $mh_shared ? array_slice( $mh_shared, 0, 50 ) : mh_wishlist_ids();
$mh_items  = array();
foreach ( $mh_ids as $mh_id ) {
	$mh_p = wc_get_product( $mh_id );
	if ( $mh_p && $mh_p->is_visible() ) {
		$mh_items[] = $mh_p;
	}
}
$mh_in_stock = array_filter(
	$mh_items,
	function ( $p ) {
		return $p->is_in_stock() && $p->is_purchasable() && $p->is_type( 'simple' );
	}
);
$mh_share_url = add_query_arg( 'mh_share', implode( ',', array_map( function ( $p ) { return $p->get_id(); }, $mh_items ) ), mh_wishlist_url() );
?>
<section class="border-b border-champagne-border bg-[#FDFBF7]">
	<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-8 md:pb-10">
		<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
		<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mt-6">
			<div>
				<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold flex items-center gap-3 mb-2"><span class="w-8 h-px bg-secondary"></span><?php echo $mh_shared ? esc_html__( 'Shared Wishlist', 'nesavu-weaves' ) : esc_html__( 'Your Saved Sarees', 'nesavu-weaves' ); ?></span>
				<h1 class="font-headline-lg text-headline-lg-mobile md:text-headline-lg text-primary"><?php echo $mh_shared ? esc_html__( 'A Wishlist Shared With You', 'nesavu-weaves' ) : esc_html__( 'My Wishlist', 'nesavu-weaves' ); ?></h1>
				<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl"><?php esc_html_e( 'The sarees you love, saved in one place. Popular designs sell out fast – add them to your bag before they are gone.', 'nesavu-weaves' ); ?></p>
			</div>
			<?php if ( $mh_items ) : ?>
				<span class="inline-flex items-center gap-2.5 px-4 py-2.5 rounded border border-outline-variant/40 bg-surface-container-lowest w-max">
					<?php mh_the_icon( 'verified_user', 'text-[18px] text-secondary' ); ?>
					<span class="leading-tight">
						<?php /* translators: %d: count */ ?>
						<span class="block font-label-md text-label-md text-on-surface font-semibold"><?php echo esc_html( sprintf( _n( '%d Saved Piece', '%d Saved Pieces', count( $mh_items ), 'nesavu-weaves' ), count( $mh_items ) ) ); ?></span>
						<span class="block font-label-sm text-[10px] uppercase tracking-wider text-secondary"><?php esc_html_e( 'Quality Checked', 'nesavu-weaves' ); ?></span>
					</span>
				</span>
			<?php endif; ?>
		</div>
	</div>
</section>

<div class="max-w-[1240px] mx-auto px-4 md:px-8 py-8 md:py-12 pb-16 md:pb-20">
	<?php if ( function_exists( 'wc_print_notices' ) ) { wc_print_notices(); } ?>

	<?php if ( $mh_items ) : ?>
		<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3 md:gap-5">
			<?php foreach ( $mh_items as $mh_p ) : ?>
				<?php
				$mh_link   = $mh_p->get_permalink();
				$mh_kicker = mh_product_kicker( $mh_p );
				$mh_off    = mh_discount_percent( $mh_p );
				$mh_qty    = $mh_p->managing_stock() ? (int) $mh_p->get_stock_quantity() : 0;
				$mh_badge  = $mh_p->get_meta( '_mh_badge' );
				?>
				<article class="relative flex flex-col bg-white border border-champagne-border rounded-lg overflow-hidden hover:shadow-md transition-shadow" data-mh-wishlist-row>
					<a class="relative block aspect-[4/5] bg-surface-container overflow-hidden" href="<?php echo esc_url( $mh_link ); ?>">
						<?php echo $mh_p->get_image( 'woocommerce_thumbnail', array( 'class' => 'w-full h-full object-cover transition-transform duration-500 hover:scale-105' ) ); // phpcs:ignore ?>
						<?php if ( $mh_badge || $mh_kicker ) : ?>
							<span class="absolute bottom-2 left-2 px-2 py-0.5 bg-white/95 border border-champagne-border rounded-sm font-label-caps text-[9px] uppercase tracking-wider text-primary max-w-[85%] truncate"><?php echo esc_html( $mh_badge ? $mh_badge : $mh_kicker ); ?></span>
						<?php endif; ?>
					</a>
					<?php if ( ! $mh_shared ) : ?>
						<button type="button" class="absolute top-2 right-2 w-8 h-8 rounded-[9999px] bg-white/95 shadow-sm flex items-center justify-center text-charcoal-muted hover:text-error transition-colors" data-mh-wishlist="<?php echo esc_attr( $mh_p->get_id() ); ?>" aria-label="<?php esc_attr_e( 'Remove from wishlist', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'close', 'text-[16px]' ); ?></button>
					<?php endif; ?>
					<div class="flex flex-col flex-1 p-3 md:p-4">
						<h2 class="font-headline-sm text-[14px] md:text-[15px] leading-5 text-primary line-clamp-2"><a class="hover:underline underline-offset-4" href="<?php echo esc_url( $mh_link ); ?>"><?php echo esc_html( $mh_p->get_name() ); ?></a></h2>
						<div class="mh-price mt-2 text-[16px] md:text-[18px] font-semibold flex flex-wrap items-baseline gap-x-2"><?php echo wp_kses_post( $mh_p->get_price_html() ); ?><?php if ( $mh_off ) : ?><span class="text-[10px] text-primary">(<?php echo (int) $mh_off; ?>% <?php esc_html_e( 'off', 'nesavu-weaves' ); ?>)</span><?php endif; ?></div>
						<p class="mt-1.5 mb-3 text-[11px] flex items-center gap-1.5 <?php echo $mh_p->is_in_stock() ? 'text-[#1e6b4f]' : 'text-error'; ?>">
							<span class="w-1.5 h-1.5 rounded-[9999px] <?php echo $mh_p->is_in_stock() ? 'bg-[#1e6b4f]' : 'bg-error'; ?>"></span>
							<?php
							if ( ! $mh_p->is_in_stock() ) {
								esc_html_e( 'Out of stock', 'nesavu-weaves' );
							} elseif ( $mh_qty && $mh_qty <= 3 ) {
								/* translators: %d: qty */
								echo esc_html( sprintf( __( 'In stock (only %d left)', 'nesavu-weaves' ), $mh_qty ) );
							} else {
								esc_html_e( 'In stock', 'nesavu-weaves' );
							}
							?>
						</p>
						<div class="mt-auto">
							<?php if ( ! $mh_p->is_in_stock() ) : ?>
								<a class="w-full inline-flex items-center justify-center gap-1.5 py-2 border border-primary text-primary rounded text-[11px] font-label-caps uppercase tracking-wider hover:bg-primary hover:text-white transition-colors" href="<?php echo esc_url( mh_opt( 'whatsapp_number' ) ? mh_whatsapp_url( sprintf( /* translators: %s: product */ __( 'Please notify me when %s is back in stock.', 'nesavu-weaves' ), $mh_p->get_name() ) ) : $mh_link ); ?>"><?php mh_the_icon( 'notifications', 'text-[15px]' ); ?><?php esc_html_e( 'Notify Me', 'nesavu-weaves' ); ?></a>
							<?php elseif ( $mh_p->is_type( 'simple' ) && $mh_p->is_purchasable() ) : ?>
								<a href="<?php echo esc_url( $mh_p->add_to_cart_url() ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $mh_p->get_id() ); ?>" data-product_sku="<?php echo esc_attr( $mh_p->get_sku() ); ?>" class="button add_to_cart_button ajax_add_to_cart mh-card-cart-block w-full py-2 bg-primary text-white rounded text-[11px] font-label-caps uppercase tracking-wider flex items-center justify-center gap-1.5 hover:bg-maroon-dark transition-colors" rel="nofollow"><?php mh_the_icon( 'shopping_bag', 'text-[15px]' ); ?><?php esc_html_e( 'Add to Bag', 'nesavu-weaves' ); ?></a>
							<?php else : ?>
								<a href="<?php echo esc_url( $mh_link ); ?>" class="w-full py-2 bg-primary text-white rounded text-[11px] font-label-caps uppercase tracking-wider flex items-center justify-center gap-1.5 hover:bg-maroon-dark"><?php mh_the_icon( 'tune', 'text-[15px]' ); ?><?php esc_html_e( 'Select Options', 'nesavu-weaves' ); ?></a>
							<?php endif; ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mt-6 bg-white border border-champagne-border rounded-lg px-5 md:px-6 py-4 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
			<div class="flex flex-wrap items-center gap-4">
				<?php if ( $mh_in_stock ) : ?>
					<form method="post">
						<?php wp_nonce_field( 'mh_wishlist_bulk', 'mh_wishlist_nonce' ); ?>
						<input type="hidden" name="mh_wishlist_action" value="add_all" />
						<?php if ( $mh_shared ) : ?>
							<input type="hidden" name="mh_ids" value="<?php echo esc_attr( implode( ',', array_map( function ( $p ) { return $p->get_id(); }, $mh_in_stock ) ) ); ?>" />
						<?php endif; ?>
						<?php /* translators: %d: count */ ?>
						<button type="submit" class="mh-btn-primary mh-btn-sm"><?php mh_the_icon( 'add_shopping_cart', 'text-[16px]' ); ?><?php echo esc_html( sprintf( __( 'Add all in-stock to bag (%d)', 'nesavu-weaves' ), count( $mh_in_stock ) ) ); ?></button>
					</form>
				<?php endif; ?>
				<?php if ( ! $mh_shared ) : ?>
					<form method="post" onsubmit="return confirm('<?php echo esc_js( __( 'Remove all items from your wishlist?', 'nesavu-weaves' ) ); ?>');">
						<?php wp_nonce_field( 'mh_wishlist_bulk', 'mh_wishlist_nonce' ); ?>
						<input type="hidden" name="mh_wishlist_action" value="clear" />
						<button type="submit" class="inline-flex items-center gap-1.5 font-label-lg text-label-lg text-on-surface-variant hover:text-error underline underline-offset-4"><?php mh_the_icon( 'delete_sweep', 'text-[18px]' ); ?><?php esc_html_e( 'Clear Wishlist', 'nesavu-weaves' ); ?></button>
					</form>
				<?php endif; ?>
			</div>
			<?php if ( ! $mh_shared ) : ?>
				<div class="flex flex-wrap items-center gap-2.5">
					<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant font-semibold mr-1"><?php esc_html_e( 'Share your wishlist:', 'nesavu-weaves' ); ?></span>
					<?php
					$mh_shares = array(
						array( 'whatsapp', 'https://wa.me/?text=' . rawurlencode( __( 'My saree wishlist', 'nesavu-weaves' ) . ' ' . $mh_share_url ), 'WhatsApp' ),
						array( 'pinterest', 'https://pinterest.com/pin/create/button/?url=' . rawurlencode( $mh_share_url ), 'Pinterest' ),
						array( 'mail', 'mailto:?subject=' . rawurlencode( __( 'My saree wishlist', 'nesavu-weaves' ) ) . '&body=' . rawurlencode( $mh_share_url ), __( 'Email', 'nesavu-weaves' ) ),
					);
					foreach ( $mh_shares as $mh_s ) :
						?>
						<a class="w-9 h-9 rounded-full border border-outline-variant/50 bg-surface-container-lowest flex items-center justify-center text-on-surface-variant hover:text-primary hover:border-primary transition-colors" href="<?php echo esc_url( $mh_s[1] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $mh_s[2] ); ?>"><?php mh_the_icon( $mh_s[0], 'text-[16px]' ); ?></a>
					<?php endforeach; ?>
					<button type="button" class="inline-flex items-center gap-1.5 px-3 py-2 rounded border border-secondary/60 text-on-secondary-fixed-variant font-label-md text-label-md hover:bg-secondary-fixed/30" data-mh-copy="<?php echo esc_url( $mh_share_url ); ?>"><?php mh_the_icon( 'link', 'text-[16px]' ); ?><?php esc_html_e( 'Copy shareable link', 'nesavu-weaves' ); ?></button>
				</div>
			<?php endif; ?>
		</div>
	<?php else : ?>
		<div class="relative max-w-2xl mx-auto bg-surface-container-low border border-outline-variant/30 rounded-xl px-6 py-14 md:py-16 text-center overflow-hidden">
			<span class="absolute -top-2 -right-2 text-primary/5 pointer-events-none" aria-hidden="true"><?php mh_the_icon( 'temple_hindu', 'text-[120px]' ); ?></span>
			<span class="relative w-14 h-14 mx-auto rounded-lg bg-surface-container-lowest border border-outline-variant/40 flex items-center justify-center text-primary mb-5 shadow-sm"><?php mh_the_icon( 'favorite', 'text-[28px]' ); ?></span>
			<h2 class="relative font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Your Wishlist is Empty', 'nesavu-weaves' ); ?></h2>
			<p class="relative font-body-md text-body-md text-on-surface-variant mt-3 max-w-md mx-auto"><?php esc_html_e( 'You have not saved any sarees yet. Tap the heart on any saree to keep it here for later.', 'nesavu-weaves' ); ?></p>
			<a class="relative mh-btn-primary mt-8" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php mh_the_icon( 'explore', 'text-[18px]' ); ?><?php esc_html_e( 'Browse Sarees', 'nesavu-weaves' ); ?></a>
		</div>
	<?php endif; ?>
</div>
