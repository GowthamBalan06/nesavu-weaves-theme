<?php
/**
 * Order details card (thank you page + My Account → View order).
 *
 * @package Nesavu_Weaves
 * @version 10.9.0
 */

defined( 'ABSPATH' ) || exit;

$order = wc_get_order( $order_id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited

if ( ! $order ) {
	return;
}

$order_items        = $order->get_items( apply_filters( 'woocommerce_purchase_order_item_types', 'line_item' ) );
$show_purchase_note = $order->has_status( apply_filters( 'woocommerce_purchase_note_order_statuses', array( 'completed', 'processing' ) ) );
$downloads          = $order->get_downloadable_items();
$actions            = array_filter(
	wc_get_account_orders_actions( $order ),
	function ( $key ) {
		return 'view' !== $key;
	},
	ARRAY_FILTER_USE_KEY
);
$show_customer_details = $order->get_user_id() === get_current_user_id();

if ( $show_downloads ) {
	wc_get_template(
		'order/order-downloads.php',
		array(
			'downloads'  => $downloads,
			'show_title' => true,
		)
	);
}
?>
<section class="woocommerce-order-details bg-surface-container-lowest border border-outline-variant/30 rounded-xl overflow-hidden shadow-sm">
	<?php do_action( 'woocommerce_order_details_before_order_table', $order ); ?>

	<div class="px-5 md:px-6 py-4 md:py-5 border-b border-outline-variant/30 flex items-center justify-between gap-3">
		<h2 class="woocommerce-order-details__title font-headline-sm text-headline-sm text-primary flex items-center gap-2"><?php mh_the_icon( 'receipt_long', 'text-secondary' ); ?><?php esc_html_e( 'Order Details', 'nesavu-weaves' ); ?></h2>
		<?php /* translators: %d: items */ ?>
		<span class="font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant"><?php echo esc_html( sprintf( _n( '%d item', '%d items', $order->get_item_count(), 'nesavu-weaves' ), $order->get_item_count() ) ); ?></span>
	</div>

	<div class="woocommerce-table woocommerce-table--order-details order_details">
		<div class="hidden md:grid grid-cols-12 px-6 py-3 bg-surface-container-low/60 border-b border-outline-variant/30 font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
			<div class="col-span-8"><?php esc_html_e( 'Product', 'nesavu-weaves' ); ?></div>
			<div class="col-span-2 text-center"><?php esc_html_e( 'Qty', 'nesavu-weaves' ); ?></div>
			<div class="col-span-2 text-right"><?php esc_html_e( 'Subtotal', 'nesavu-weaves' ); ?></div>
		</div>
		<div class="divide-y divide-outline-variant/20">
			<?php
			do_action( 'woocommerce_order_details_before_order_table_items', $order );
			foreach ( $order_items as $item_id => $item ) {
				$product = $item->get_product();
				wc_get_template(
					'order/order-details-item.php',
					array(
						'order'              => $order,
						'item_id'            => $item_id,
						'item'               => $item,
						'show_purchase_note' => $show_purchase_note,
						'purchase_note'      => $product ? $product->get_purchase_note() : '',
						'product'            => $product,
					)
				);
			}
			do_action( 'woocommerce_order_details_after_order_table_items', $order );
			?>
		</div>

		<div class="border-t border-outline-variant/30 bg-surface-container-low/40 px-5 md:px-6 py-5">
			<dl class="ml-auto max-w-md space-y-2.5 font-body-md text-body-md">
				<?php foreach ( $order->get_order_item_totals() as $key => $total ) : ?>
					<div class="flex items-baseline justify-between gap-4 <?php echo 'order_total' === $key ? 'pt-3 mt-1 border-t border-outline-variant/30' : ''; ?>">
						<dt class="<?php echo 'order_total' === $key ? 'font-headline-sm text-title-lg text-primary' : 'text-on-surface-variant'; ?>"><?php echo esc_html( rtrim( $total['label'], ':' ) ); ?></dt>
						<dd class="text-right <?php echo 'order_total' === $key ? 'font-headline-sm text-headline-sm text-primary font-bold' : 'text-on-surface font-medium'; ?>"><?php echo wp_kses_post( $total['value'] ); ?></dd>
					</div>
				<?php endforeach; ?>
				<?php if ( $order->get_customer_note() ) : ?>
					<div class="pt-3 mt-1 border-t border-outline-variant/30">
						<dt class="text-on-surface-variant mb-1"><?php esc_html_e( 'Note', 'nesavu-weaves' ); ?></dt>
						<dd class="text-on-surface text-body-sm bg-secondary-fixed/20 border border-secondary/20 rounded p-3 italic"><?php echo wp_kses( nl2br( wc_wptexturize_order_note( $order->get_customer_note() ) ), array( 'br' => array() ) ); ?></dd>
					</div>
				<?php endif; ?>
			</dl>
			<?php if ( ! empty( $actions ) ) : ?>
				<div class="mt-5 flex flex-wrap justify-end gap-2">
					<?php foreach ( $actions as $key => $action ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
						<?php
						/* translators: %1$s Action name, %2$s Order number. */
						$action_aria_label = empty( $action['aria-label'] ) ? sprintf( __( '%1$s order number %2$s', 'nesavu-weaves' ), $action['name'], $order->get_order_number() ) : $action['aria-label'];
						?>
						<a href="<?php echo esc_url( $action['url'] ); ?>" class="woocommerce-button button <?php echo sanitize_html_class( $key ); ?> order-actions-button mh-btn-secondary mh-btn-sm" aria-label="<?php echo esc_attr( $action_aria_label ); ?>"><?php echo esc_html( $action['name'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php do_action( 'woocommerce_order_details_after_order_table', $order ); ?>
</section>

<?php
do_action( 'woocommerce_after_order_details', $order );

if ( $show_customer_details ) {
	wc_get_template( 'order/order-details-customer.php', array( 'order' => $order ) );
}
