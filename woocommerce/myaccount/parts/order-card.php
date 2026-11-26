<?php
/**
 * One order as a card (dashboard "Recent Orders" + Orders endpoint).
 *
 * @package Nesavu_Weaves
 * @version 1.0.0
 *
 * @var WC_Order $order Order.
 */

defined( 'ABSPATH' ) || exit;

if ( empty( $order ) || ! $order instanceof WC_Order ) {
	return;
}
$items      = $order->get_items();
$first      = current( $items );
$product    = $first ? $first->get_product() : null;
$more       = max( 0, count( $items ) - 1 );
$status     = $order->get_status();
$active     = in_array( $status, array( 'processing', 'on-hold', 'pending' ), true );
$awb        = (string) $order->get_meta( '_mh_sr_awb' );
$courier    = (string) $order->get_meta( '_mh_sr_courier' );
$track_url  = function_exists( 'mh_sr_track_url' ) ? mh_sr_track_url( $order, $awb ) : '';
$kicker     = $product ? mh_product_kicker( $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product ) : '';
$actions    = wc_get_account_orders_actions( $order );
$btn        = 'woocommerce-button button mh-ocard-btn inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded text-[12px] border transition-colors whitespace-nowrap';
?>
<article class="mh-order-card relative bg-white border <?php echo $active ? 'border-secondary/70 shadow-sm' : 'border-champagne-border'; ?> rounded-lg overflow-hidden" data-mh-order-search="<?php echo esc_attr( strtolower( $order->get_order_number() . ' ' . implode( ' ', array_map( function ( $i ) { return $i->get_name(); }, $items ) ) ) ); ?>">
	<div class="flex flex-wrap items-center justify-between gap-4 px-4 md:px-5 pt-4 md:pt-5 pb-3 border-b border-champagne-border">
		<div class="flex flex-wrap items-end gap-x-8 gap-y-2">
			<div><span class="block font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'Order', 'nesavu-weaves' ); ?></span><a class="font-headline-sm text-[17px] text-primary hover:underline" href="<?php echo esc_url( $order->get_view_order_url() ); ?>"><span class="text-outline">#</span><?php echo esc_html( $order->get_order_number() ); ?></a></div>
			<div><span class="block font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'Placed On', 'nesavu-weaves' ); ?></span><time class="text-[13px] text-on-surface" datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>"><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></time></div>
			<div><span class="block font-label-caps text-[9px] uppercase tracking-wider text-charcoal-muted"><?php esc_html_e( 'Total', 'nesavu-weaves' ); ?></span><span class="text-[15px] font-bold text-primary"><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></span></div>
		</div>
		<div><?php echo mh_order_status_pill( $status ); // phpcs:ignore ?></div>
	</div>

	<div class="flex flex-col md:flex-row md:items-center gap-4 px-4 md:px-5 py-4">
		<div class="flex items-start gap-4 flex-1 min-w-0">
			<span class="w-14 h-[72px] rounded overflow-hidden border border-champagne-border bg-surface-container shrink-0">
				<?php echo $product ? wp_kses_post( $product->get_image( 'thumbnail', array( 'class' => 'w-full h-full object-cover' ) ) ) : ''; ?>
			</span>
			<div class="min-w-0">
				<?php if ( $kicker ) : ?>
					<span class="inline-block px-1.5 py-0.5 mb-1 border border-champagne-border rounded font-label-caps text-[9px] uppercase tracking-wider text-secondary"><?php echo esc_html( $kicker ); ?></span>
				<?php endif; ?>
				<p class="font-headline-sm text-[15px] text-primary truncate"><?php echo esc_html( $first ? $first->get_name() : '' ); ?></p>
				<p class="text-[12px] text-charcoal-muted">
					<?php
					/* translators: %d: quantity */
					echo esc_html( sprintf( __( 'Qty: %d', 'nesavu-weaves' ), $first ? $first->get_quantity() : 0 ) );
					if ( $more ) {
						/* translators: %d: number of other items */
						echo ' • ' . esc_html( sprintf( _n( '+ %d more item', '+ %d more items', $more, 'nesavu-weaves' ), $more ) );
					}
					?>
				</p>
			</div>
		</div>
		<div class="flex flex-wrap items-center gap-2 md:justify-end">
			<?php if ( $track_url ) : ?>
				<a class="<?php echo esc_attr( $btn ); ?> bg-secondary border-secondary text-white hover:bg-[#5d4201]" href="<?php echo esc_url( $track_url ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'local_shipping', 'text-[15px]' ); ?><?php esc_html_e( 'Track', 'nesavu-weaves' ); ?></a>
			<?php endif; ?>
			<?php foreach ( $actions as $key => $action ) : // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited ?>
				<?php $solid = 'view' === $key || 'pay' === $key; ?>
				<?php /* translators: %1$s Action name, %2$s Order number. */ ?>
				<a href="<?php echo esc_url( $action['url'] ); ?>" class="<?php echo esc_attr( $btn . ' ' . sanitize_html_class( $key ) . ( $solid ? ' bg-primary border-primary text-white hover:bg-maroon-dark' : ' bg-white border-champagne-border text-on-surface hover:border-primary hover:text-primary' ) ); ?>" aria-label="<?php echo esc_attr( empty( $action['aria-label'] ) ? sprintf( __( '%1$s order number %2$s', 'nesavu-weaves' ), $action['name'], $order->get_order_number() ) : $action['aria-label'] ); ?>"><?php echo esc_html( 'view' === $key ? __( 'View Order', 'nesavu-weaves' ) : $action['name'] ); ?></a>
			<?php endforeach; ?>
			<?php if ( $order->has_status( 'completed' ) ) : ?>
				<a class="<?php echo esc_attr( $btn ); ?> bg-white border-champagne-border text-on-surface hover:border-primary hover:text-primary" href="<?php echo esc_url( wp_nonce_url( add_query_arg( 'order_again', $order->get_id(), wc_get_cart_url() ), 'woocommerce-order_again' ) ); ?>"><?php mh_the_icon( 'refresh', 'text-[15px]' ); ?><?php esc_html_e( 'Order Again', 'nesavu-weaves' ); ?></a>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $active || $awb ) : ?>
		<div class="px-4 md:px-5 py-2.5 bg-surface-container-low border-t border-champagne-border text-[12px] text-charcoal-muted flex items-center gap-2">
			<?php mh_the_icon( 'local_shipping', 'text-[15px] text-secondary' ); ?>
			<?php if ( $awb ) : ?>
				<?php /* translators: 1: courier 2: AWB */ ?>
				<span><?php echo wp_kses_post( sprintf( __( 'Shipped via %1$s • AWB %2$s', 'nesavu-weaves' ), '<strong class="text-on-surface">' . esc_html( $courier ? $courier : __( 'courier', 'nesavu-weaves' ) ) . '</strong>', '<strong class="text-on-surface">' . esc_html( $awb ) . '</strong>' ) ); ?></span>
			<?php else : ?>
				<span><?php esc_html_e( 'We are checking and packing your order – tracking details will appear here once it ships.', 'nesavu-weaves' ); ?></span>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</article>
