<?php
/**
 * My Account navigation card.
 *
 * @package Nesavu_Weaves
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

do_action( 'woocommerce_before_account_navigation' );
?>
<nav class="woocommerce-MyAccount-navigation bg-white border border-champagne-border rounded-lg p-2 shadow-sm" aria-label="<?php esc_attr_e( 'Account pages', 'nesavu-weaves' ); ?>">
	<ul class="flex lg:flex-col gap-1 overflow-x-auto mh-no-scrollbar">
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<?php
			$mh_active = 'mh-wishlist' === $endpoint ? mh_is_wishlist_page() : wc_is_current_account_menu_item( $endpoint );
			$mh_count  = '';
			if ( 'orders' === $endpoint ) {
				$mh_count = wc_get_customer_order_count( get_current_user_id() );
			} elseif ( 'mh-wishlist' === $endpoint ) {
				$mh_count = mh_wishlist_count();
			}
			$mh_logout = 'customer-logout' === $endpoint;
			?>
			<li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); // phpcs:ignore ?> shrink-0 <?php echo $mh_logout ? 'lg:mt-2 lg:pt-2 lg:border-t lg:border-outline-variant/20' : ''; ?>">
				<a class="flex items-center justify-between gap-3 px-3 py-2.5 rounded font-body-sm text-[14px] whitespace-nowrap transition-colors <?php echo $mh_active ? 'bg-primary text-white shadow-sm lg:border-l-4 lg:border-secondary' : ( $mh_logout ? 'text-error hover:bg-error-container/40' : 'text-on-surface hover:bg-surface-container-low hover:text-primary' ); ?>" href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo $mh_active ? 'aria-current="page"' : ''; ?>>
					<span class="flex items-center gap-3"><?php mh_the_icon( mh_account_icon( $endpoint ), 'text-[20px] ' . ( $mh_active ? 'text-secondary-fixed' : 'text-outline' ) ); ?><?php echo esc_html( $label ); ?></span>
					<?php if ( '' !== $mh_count && $mh_count ) : ?>
						<span class="hidden lg:inline-flex min-w-[1.5rem] h-6 px-1.5 rounded-full items-center justify-center text-[11px] font-bold <?php echo $mh_active ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-surface-container text-on-surface-variant'; ?>"><?php echo (int) $mh_count; ?></span>
					<?php elseif ( ! $mh_logout ) : ?>
						<?php mh_the_icon( 'chevron_right', 'hidden lg:inline-block text-[18px] ' . ( $mh_active ? 'text-on-primary/80' : 'text-outline-variant' ) ); ?>
					<?php endif; ?>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
<?php do_action( 'woocommerce_after_account_navigation' ); ?>
