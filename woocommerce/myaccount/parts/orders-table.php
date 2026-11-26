<?php
/**
 * Orders table (dashboard + orders endpoint).
 *
 * @package Nesavu_Weaves
 * @version 1.0.0
 */

defined( 'ABSPATH' ) || exit;

$orders = isset( $orders ) ? $orders : array();
?>
<div class="overflow-x-auto">
	<table class="woocommerce-orders-table woocommerce-MyAccount-orders my_account_orders account-orders-table w-full min-w-[640px] text-left">
		<thead>
			<tr class="bg-surface-container-low/60 font-label-sm text-label-sm uppercase tracking-wider text-on-surface-variant">
				<?php foreach ( wc_get_account_orders_columns() as $column_id => $column_name ) : ?>
					<th scope="col" class="woocommerce-orders-table__header woocommerce-orders-table__header-<?php echo esc_attr( $column_id ); ?> px-5 md:px-6 py-3 font-semibold <?php echo 'order-actions' === $column_id ? 'text-right' : ''; ?>"><?php echo esc_html( $column_name ); ?></th>
				<?php endforeach; ?>
			</tr>
		</thead>
		<tbody class="divide-y divide-outline-variant/20">
			<?php foreach ( $orders as $customer_order ) : ?>
				<?php
				$order      = wc_get_order( $customer_order ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				$item_count = $order->get_item_count() - $order->get_item_count_refunded();
				$first_item = current( $order->get_items() );
				?>
				<tr class="woocommerce-orders-table__row woocommerce-orders-table__row--status-<?php echo esc_attr( $order->get_status() ); ?> order hover:bg-surface-container-low/30 transition-colors">
					<?php foreach ( wc_get_account_orders_columns() as $column_id => $column_name ) : ?>
						<td class="woocommerce-orders-table__cell woocommerce-orders-table__cell-<?php echo esc_attr( $column_id ); ?> px-5 md:px-6 py-4 align-middle font-body-md text-body-md <?php echo 'order-actions' === $column_id ? 'text-right' : ''; ?>" data-title="<?php echo esc_attr( $column_name ); ?>">
							<?php if ( has_action( 'woocommerce_my_account_my_orders_column_' . $column_id ) ) : ?>
								<?php do_action( 'woocommerce_my_account_my_orders_column_' . $column_id, $order ); ?>
							<?php elseif ( 'order-number' === $column_id ) : ?>
								<a class="font-headline-sm text-title-lg text-primary font-semibold hover:underline underline-offset-4" href="<?php echo esc_url( $order->get_view_order_url() ); ?>">#<?php echo esc_html( $order->get_order_number() ); ?></a>
								<?php if ( $first_item ) : ?>
									<span class="block text-body-sm text-on-surface-variant truncate max-w-[200px]"><?php echo esc_html( $first_item->get_name() ); ?></span>
								<?php endif; ?>
							<?php elseif ( 'order-date' === $column_id ) : ?>
								<time class="text-on-surface" datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></time>
							<?php elseif ( 'order-status' === $column_id ) : ?>
								<?php echo mh_order_status_pill( $order->get_status() ); // phpcs:ignore ?>
							<?php elseif ( 'order-total' === $column_id ) : ?>
								<span class="font-semibold text-on-surface"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span>
								<?php /* translators: %d: items */ ?>
								<span class="text-body-sm text-on-surface-variant"><?php echo esc_html( sprintf( _n( 'for %d item', 'for %d items', $item_count, 'nesavu-weaves' ), $item_count ) ); ?></span>
							<?php elseif ( 'order-actions' === $column_id ) : ?>
								<span class="inline-flex flex-wrap justify-end gap-2">
									<?php foreach ( wc_get_account_orders_actions( $order ) as $key => $action ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
										<?php /* translators: %1$s Action name, %2$s Order number. */ ?>
										<a href="<?php echo esc_url( $action['url'] ); ?>" class="woocommerce-button button <?php echo sanitize_html_class( $key ); ?> <?php echo in_array( $key, array( 'pay', 'view' ), true ) && 'view' !== $key ? 'mh-order-btn--solid' : 'mh-order-btn'; ?>" aria-label="<?php echo esc_attr( empty( $action['aria-label'] ) ? sprintf( __( '%1$s order number %2$s', 'nesavu-weaves' ), $action['name'], $order->get_order_number() ) : $action['aria-label'] ); ?>"><?php echo esc_html( $action['name'] ); ?></a>
									<?php endforeach; ?>
								</span>
							<?php endif; ?>
						</td>
					<?php endforeach; ?>
				</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
</div>
