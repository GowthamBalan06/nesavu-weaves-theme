<?php
/**
 * Header row (all breakpoints): logo · centred navigation (≥1024px) · utility icons.
 *
 * Navigation comes from Appearance → Menus → "Primary Menu".
 * Tick "Mega menu" on a top item to get the full-width PRODUCTS panel.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$account_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$wishlist_url = function_exists( 'mh_wishlist_url' ) ? mh_wishlist_url() : '#';
$cart_url     = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '#';
$wish_count   = function_exists( 'mh_wishlist_count' ) ? mh_wishlist_count() : 0;
$btn          = 'mh-header-btn p-1 text-[#3B2418] hover:text-[#6B1E2E] transition-colors relative inline-flex items-center justify-center active:scale-95';
$badge        = 'absolute -top-1.5 -right-1.5 w-4 h-4 text-[9px] leading-none';
?>
<div class="mh-header-desktop bg-[#FAF6EE] border-b border-champagne-border shadow-sm transition-shadow">
	<div class="mh-header-bar max-w-[1320px] mx-auto h-[64px] md:h-[74px] lg:h-[84px] px-4 md:px-10 flex items-center justify-between">
		<div class="flex items-center gap-1 shrink-0">
			<button type="button" class="lg:hidden w-9 h-9 -ml-2 flex items-center justify-center text-[#3B2418] hover:text-[#6B1E2E] active:scale-95" data-mh-open="drawer" aria-label="<?php esc_attr_e( 'Open menu', 'nesavu-weaves' ); ?>" aria-controls="mh-drawer" aria-expanded="false">
				<?php mh_the_icon( 'menu', 'text-[24px]' ); ?>
			</button>
			<span class="hidden lg:inline-flex"><?php mh_logo( 'desktop' ); ?></span>
		</div>

		<div class="lg:hidden flex-1 flex justify-center min-w-0"><?php mh_logo( 'mobile' ); ?></div>

		<nav class="hidden lg:flex flex-1 min-w-0 justify-center mx-6 2xl:mx-16" aria-label="<?php esc_attr_e( 'Primary', 'nesavu-weaves' ); ?>">
			<?php mh_desktop_menu(); ?>
		</nav>

		<div class="flex items-center justify-end gap-3 md:gap-6 shrink-0">
			<?php if ( mh_opt( 'header_show_search' ) ) : ?>
				<button type="button" class="<?php echo esc_attr( $btn ); ?>" data-mh-open="search" aria-label="<?php esc_attr_e( 'Search products', 'nesavu-weaves' ); ?>" aria-controls="mh-search" aria-expanded="false">
					<?php mh_the_icon( 'search', 'text-[20px]' ); ?>
				</button>
			<?php endif; ?>
			<?php if ( mh_opt( 'header_show_account' ) ) : ?>
				<a class="<?php echo esc_attr( $btn ); ?> hidden md:inline-flex" href="<?php echo esc_url( $account_url ); ?>" aria-label="<?php esc_attr_e( 'My account', 'nesavu-weaves' ); ?>">
					<?php mh_the_icon( 'person', 'text-[20px]' ); ?>
				</a>
			<?php endif; ?>
			<?php if ( mh_opt( 'header_show_wishlist' ) && function_exists( 'mh_wishlist_url' ) ) : ?>
				<a class="<?php echo esc_attr( $btn ); ?> hidden md:inline-flex" href="<?php echo esc_url( $wishlist_url ); ?>" aria-label="<?php esc_attr_e( 'Wishlist', 'nesavu-weaves' ); ?>">
					<?php mh_the_icon( 'favorite', 'text-[20px]' ); ?>
					<?php echo mh_count_badge( $wish_count, 'wishlist', $badge ); // phpcs:ignore ?>
				</a>
			<?php endif; ?>
			<?php if ( mh_opt( 'header_show_cart' ) && function_exists( 'WC' ) ) : ?>
				<a class="<?php echo esc_attr( $btn ); ?>" href="<?php echo esc_url( $cart_url ); ?>" <?php echo mh_opt( 'mini_cart' ) ? 'data-mh-open="cart" aria-controls="mh-cart" aria-expanded="false"' : ''; ?> aria-label="<?php esc_attr_e( 'Shopping bag', 'nesavu-weaves' ); ?>">
					<?php mh_the_icon( 'shopping_bag', 'text-[20px]' ); ?>
					<?php echo mh_count_badge( mh_cart_count(), 'cart', $badge ); // phpcs:ignore ?>
				</a>
			<?php endif; ?>
		</div>
	</div>
	<?php if ( mh_opt( 'header_kolam' ) ) : ?>
		<div class="mh-kolam lg:hidden" aria-hidden="true"></div>
	<?php endif; ?>
</div>
