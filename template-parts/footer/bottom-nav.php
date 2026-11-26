<?php
/**
 * Mobile bottom dock (below 1024px): Home · Categories · Search · Wishlist · Account.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$is_wc = function_exists( 'wc_get_page_permalink' );
$items = array(
	array(
		'label'  => __( 'Home', 'nesavu-weaves' ),
		'icon'   => 'home',
		'url'    => home_url( '/' ),
		'active' => is_front_page(),
	),
);
if ( $is_wc ) {
	$items[] = array(
		'label'  => __( 'Categories', 'nesavu-weaves' ),
		'icon'   => 'category',
		'url'    => wc_get_page_permalink( 'shop' ),
		'active' => is_shop() || is_product_taxonomy() || is_product(),
	);
}
if ( mh_opt( 'header_show_search' ) ) {
	$items[] = array(
		'label'  => __( 'Search', 'nesavu-weaves' ),
		'icon'   => 'search',
		'url'    => '#',
		'open'   => 'search',
		'active' => is_search(),
	);
}
if ( $is_wc ) {
	$items[] = array(
		'label'  => __( 'Wishlist', 'nesavu-weaves' ),
		'icon'   => 'favorite',
		'url'    => mh_wishlist_url(),
		'active' => mh_is_wishlist_page(),
		'count'  => array( mh_wishlist_count(), 'wishlist' ),
	);
	$items[] = array(
		'label'  => __( 'Account', 'nesavu-weaves' ),
		'icon'   => 'person',
		'url'    => wc_get_page_permalink( 'myaccount' ),
		'active' => is_account_page() && ! mh_is_wishlist_page(),
	);
}
?>
<nav class="mh-bottom-nav lg:hidden fixed bottom-0 inset-x-0 z-40 bg-[#FDFBF7]/95 backdrop-blur-md px-2 pt-2 pb-[max(0.5rem,env(safe-area-inset-bottom))] flex items-center justify-around border-t border-champagne-border shadow-[0_-8px_20px_-12px_rgba(31,31,31,0.12)]" aria-label="<?php esc_attr_e( 'Quick navigation', 'nesavu-weaves' ); ?>">
	<?php foreach ( $items as $item ) : ?>
		<a class="flex flex-col items-center justify-center py-1 px-2 min-w-[56px] active:scale-95 transition-transform <?php echo $item['active'] ? 'text-[#6B1E2E]' : 'text-charcoal-muted hover:text-[#6B1E2E]'; ?>" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo ! empty( $item['open'] ) ? ' data-mh-open="' . esc_attr( $item['open'] ) . '"' : ''; ?><?php echo $item['active'] ? ' aria-current="page"' : ''; ?>>
			<span class="relative flex items-center justify-center">
				<?php mh_the_icon( $item['active'] ? $item['icon'] . '-fill' : $item['icon'], 'text-[22px]' ); ?>
				<?php
				if ( ! empty( $item['count'] ) ) {
					echo mh_count_badge( $item['count'][0], $item['count'][1], 'absolute -top-1 -right-2.5 w-4 h-4 text-[9px] leading-none' ); // phpcs:ignore
				}
				?>
			</span>
			<span class="text-[10px] tracking-wide mt-0.5 <?php echo $item['active'] ? 'font-semibold' : ''; ?>"><?php echo esc_html( $item['label'] ); ?></span>
			<span class="w-4 h-[2px] rounded-full mt-0.5 <?php echo $item['active'] ? 'bg-[#B8913A]' : 'bg-transparent'; ?>"></span>
		</a>
	<?php endforeach; ?>
</nav>
