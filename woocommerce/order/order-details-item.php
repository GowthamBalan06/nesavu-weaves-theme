<?php
/**
 * Order item row.
 *
 * @package Nesavu_Weaves
 * @version 5.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! apply_filters( 'woocommerce_order_item_visible', true, $item ) ) {
	return;
}
$is_visible        = $product && $product->is_visible();
$product_permalink = apply_filters( 'woocommerce_order_item_permalink', $is_visible ? $product->get_permalink( $item ) : '', $item, $order );
$qty               = $item->get_quantity();
$refunded_qty      = $order->get_qty_refunded_for_item( $item_id );
$qty_display       = $refunded_qty ? '<del>' . esc_html( $qty ) . '</del> <ins>' . esc_html( $qty - ( $refunded_qty * -1 ) ) . '</ins>' : esc_html( $qty );
?>
<div class="<?php echo esc_attr( apply_filters( 'woocommerce_order_item_class', 'woocommerce-table__line-item order_item', $item, $order ) ); ?> px-5 md:px-6 py-4 grid grid-cols-[auto_1fr_auto] md:grid-cols-12 gap-4 items-center">
	<span class="md:col-span-1 block w-14 h-[4.5rem] rounded overflow-hidden bg-surface-container border border-outline-variant/40">
		<?php echo $product ? $product->get_image( 'woocommerce_gallery_thumbnail', array( 'class' => 'w-full h-full object-cover' ) ) : wc_placeholder_img( 'woocommerce_gallery_thumbnail' ); // phpcs:ignore ?>
	</span>
	<div class="woocommerce-table__product-name product-name md:col-span-7 min-w-0">
		<p class="font-headline-sm text-[15px] md:text-title-md text-primary leading-snug">
			<?php echo wp_kses_post( apply_filters( 'woocommerce_order_item_name', $product_permalink ? sprintf( '<a class="hover:underline underline-offset-4" href="%s">%s</a>', $product_permalink, $item->get_name() ) : $item->get_name(), $item, $is_visible ) ); ?>
		</p>
		<?php echo apply_filters( 'woocommerce_order_item_quantity_html', ' <span class="product-quantity md:hidden text-body-sm text-on-surface-variant">' . sprintf( '&times;&nbsp;%s', $qty_display ) . '</span>', $item ); // phpcs:ignore ?>
		<div class="mh-cart-meta mt-1">
			<?php
			do_action( 'woocommerce_order_item_meta_start', $item_id, $item, $order, false );
			wc_display_item_meta( $item );
			do_action( 'woocommerce_order_item_meta_end', $item_id, $item, $order, false );
			?>
		</div>
		<?php if ( $show_purchase_note && $purchase_note ) : ?>
			<div class="product-purchase-note mt-2 text-body-sm text-on-surface-variant"><?php echo wpautop( do_shortcode( wp_kses_post( $purchase_note ) ) ); // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
	<div class="hidden md:block md:col-span-2 text-center font-body-md text-on-surface"><?php echo wp_kses_post( $qty_display ); ?></div>
	<div class="woocommerce-table__product-total product-total md:col-span-2 text-right font-title-md text-title-md font-semibold text-primary"><?php echo $order->get_formatted_line_subtotal( $item ); // phpcs:ignore ?></div>
</div>
