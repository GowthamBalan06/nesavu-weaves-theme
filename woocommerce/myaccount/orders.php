<?php
/**
 * Orders endpoint: status filter tabs + orders table + pagination.
 *
 * @package Nesavu_Weaves
 * @version 9.5.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );

// phpcs:ignore WordPress.Security.NonceVerification.Recommended
$mh_current = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
$mh_tabs    = array(
	''           => __( 'All', 'nesavu-weaves' ),
	'processing' => __( 'Processing', 'nesavu-weaves' ),
	'completed'  => __( 'Completed', 'nesavu-weaves' ),
	'on-hold'    => __( 'On hold', 'nesavu-weaves' ),
	'cancelled'  => __( 'Cancelled', 'nesavu-weaves' ),
);
?>
<div class="bg-white border border-champagne-border rounded-lg shadow-sm mb-5">
	<div class="px-5 md:px-6 pt-5 flex flex-col md:flex-row md:items-start justify-between gap-3">
		<div>
			<h3 class="font-headline-sm text-[20px] text-primary"><?php esc_html_e( 'Order History & Tracking', 'nesavu-weaves' ); ?></h3>
			<p class="text-[13px] text-charcoal-muted mt-0.5"><?php esc_html_e( 'All your orders, their delivery status and invoices in one place.', 'nesavu-weaves' ); ?></p>
		</div>
		<label class="relative w-full md:w-64">
			<span class="sr-only"><?php esc_html_e( 'Search orders', 'nesavu-weaves' ); ?></span>
			<?php mh_the_icon( 'search', 'absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-outline pointer-events-none' ); ?>
			<input type="search" class="w-full bg-[#FDFBF7] border border-champagne-border rounded pl-9 pr-3 py-2 text-[13px] focus:ring-1 focus:ring-primary focus:border-primary" placeholder="<?php esc_attr_e( 'Search order # or saree…', 'nesavu-weaves' ); ?>" data-mh-order-filter/>
		</label>
	</div>
	<div class="px-5 md:px-6 mt-4 border-b border-champagne-border">
		<div class="flex gap-5 overflow-x-auto mh-no-scrollbar">
			<?php foreach ( $mh_tabs as $mh_status => $mh_label ) : ?>
				<?php
				$mh_count = wc_get_orders(
					array(
						'customer' => get_current_user_id(),
						'status'   => $mh_status ? array( $mh_status ) : array_keys( wc_get_order_statuses() ),
						'limit'    => -1,
						'return'   => 'ids',
					)
				);
				if ( $mh_status && ! $mh_count ) {
					continue;
				}
				$mh_url = $mh_status ? add_query_arg( 'status', $mh_status, wc_get_endpoint_url( 'orders' ) ) : wc_get_endpoint_url( 'orders' );
				?>
				<a class="inline-flex items-center gap-2 pb-3 whitespace-nowrap font-label-caps text-[11px] uppercase tracking-wider border-b-2 transition-colors <?php echo $mh_current === $mh_status ? 'border-primary text-primary font-semibold' : 'border-transparent text-charcoal-muted hover:text-primary'; ?>" href="<?php echo esc_url( $mh_url ); ?>"><?php echo esc_html( $mh_label ); ?><span class="px-1.5 rounded bg-surface-container text-[10px]"><?php echo (int) count( $mh_count ); ?></span></a>
			<?php endforeach; ?>
		</div>
	</div>
</div>

<div class="space-y-4">
	<?php if ( $has_orders ) : ?>
		<?php foreach ( $customer_orders->orders as $mh_order ) : ?>
			<?php wc_get_template( 'myaccount/parts/order-card.php', array( 'order' => wc_get_order( $mh_order ) ) ); ?>
		<?php endforeach; ?>
		<p class="hidden text-center text-[13px] text-charcoal-muted py-6" data-mh-order-empty><?php esc_html_e( 'No orders match your search.', 'nesavu-weaves' ); ?></p>

		<?php do_action( 'woocommerce_before_account_orders_pagination' ); ?>

		<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
			<div class="woocommerce-pagination woocommerce-Pagination px-5 py-4 bg-white border border-champagne-border rounded-lg flex items-center justify-between">
				<?php /* translators: 1: page 2: pages */ ?>
				<span class="text-body-sm text-on-surface-variant"><?php echo esc_html( sprintf( __( 'Page %1$d of %2$d', 'nesavu-weaves' ), $current_page, $customer_orders->max_num_pages ) ); ?></span>
				<span class="flex gap-2">
					<?php if ( 1 !== $current_page ) : ?>
						<a class="woocommerce-button woocommerce-button--previous button mh-order-btn" href="<?php echo esc_url( add_query_arg( 'status', $mh_current ?: null, wc_get_endpoint_url( 'orders', $current_page - 1 ) ) ); ?>"><?php esc_html_e( 'Previous', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
					<?php if ( intval( $customer_orders->max_num_pages ) !== $current_page ) : ?>
						<a class="woocommerce-button woocommerce-button--next button mh-order-btn" href="<?php echo esc_url( add_query_arg( 'status', $mh_current ?: null, wc_get_endpoint_url( 'orders', $current_page + 1 ) ) ); ?>"><?php esc_html_e( 'Next', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
				</span>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<div class="px-6 py-12 text-center bg-white border border-champagne-border rounded-lg">
			<div class="w-14 h-14 mx-auto rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center text-primary mb-4"><?php mh_the_icon( 'receipt_long', 'text-[28px]' ); ?></div>
			<p class="font-headline-sm text-title-lg text-primary"><?php esc_html_e( 'No orders yet', 'nesavu-weaves' ); ?></p>
			<p class="font-body-md text-body-md text-on-surface-variant mt-1 mb-6"><?php esc_html_e( 'Your first Elampillai saree is waiting for you.', 'nesavu-weaves' ); ?></p>
			<a class="mh-btn-primary" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>"><?php esc_html_e( 'Browse Sarees', 'nesavu-weaves' ); ?></a>
		</div>
	<?php endif; ?>
</div>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
