<?php
/**
 * Admin-only supplier info on the product screen and on orders (never shown to customers).
 *
 * @package Nesavu_Supplier_Import
 */

defined( 'ABSPATH' ) || exit;

/**
 * Supplier info line for a product.
 *
 * @param int $product_id Product (or parent of a variation).
 * @return string HTML or ''.
 */
function nws_supplier_line( $product_id ) {
	$supplier = get_post_meta( $product_id, '_nws_supplier', true );
	$cost     = (int) get_post_meta( $product_id, '_nws_cost', true );
	if ( ! $supplier && ! $cost ) {
		return '';
	}
	$sku  = get_post_meta( $product_id, '_sku', true );
	$bits = array();
	if ( $supplier ) {
		$bits[] = esc_html( $supplier );
	}
	if ( $cost ) {
		$bits[] = esc_html__( 'cost', 'nesavu-supplier-import' ) . ' ₹' . esc_html( number_format_i18n( $cost ) );
	}
	if ( $sku ) {
		$bits[] = esc_html( $sku );
	}
	return '<span class="nws-supplier">📦 ' . implode( ' · ', $bits ) . '</span>';
}

// Product edit screen: small box in the sidebar, with a photo-matching key the supplier can recognise.
add_action(
	'add_meta_boxes_product',
	function ( $post ) {
		if ( ! get_post_meta( $post->ID, '_nws_supplier', true ) && ! get_post_meta( $post->ID, '_nws_cost', true ) ) {
			return;
		}
		add_meta_box(
			'nws_supplier',
			__( 'Supplier (only you see this)', 'nesavu-supplier-import' ),
			function ( $post ) {
				$imported = get_post_meta( $post->ID, '_nws_imported', true );
				echo '<p>' . wp_kses_post( nws_supplier_line( $post->ID ) ) . '</p>';
				if ( $imported ) {
					echo '<p class="description">' . esc_html__( 'Imported', 'nesavu-supplier-import' ) . ' ' . esc_html( mysql2date( get_option( 'date_format' ), $imported ) ) . '</p>';
				}
				wp_nonce_field( 'nws_cost', 'nws_cost_nonce' );
				echo '<p><label>' . esc_html__( 'Supplier', 'nesavu-supplier-import' ) . '<br><input type="text" name="_nws_supplier" value="' . esc_attr( get_post_meta( $post->ID, '_nws_supplier', true ) ) . '" class="widefat"></label></p>';
				echo '<p><label>' . esc_html__( 'Supplier price ₹', 'nesavu-supplier-import' ) . '<br><input type="number" min="0" name="_nws_cost" value="' . esc_attr( get_post_meta( $post->ID, '_nws_cost', true ) ) . '" class="widefat"></label></p>';
				echo '<p><label><input type="checkbox" name="_nws_keep" value="1" ' . checked( (bool) get_post_meta( $post->ID, '_nws_keep', true ), true, false ) . '> ' . esc_html__( 'Keep on website (never auto-hide / delete)', 'nesavu-supplier-import' ) . '</label></p>';
				$hidden = get_post_meta( $post->ID, '_nws_hidden', true );
				if ( $hidden ) {
					echo '<p class="description">' . esc_html__( 'Auto-hidden on', 'nesavu-supplier-import' ) . ' ' . esc_html( mysql2date( get_option( 'date_format' ), $hidden ) ) . '. ' . esc_html__( 'Publish it again to bring it back – it will not be hidden again.', 'nesavu-supplier-import' ) . '</p>';
				}
			},
			'product',
			'side'
		);
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		if ( ! isset( $_POST['nws_cost_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nws_cost_nonce'] ), 'nws_cost' ) ) {
			return;
		}
		if ( isset( $_POST['_nws_supplier'] ) ) {
			$product->update_meta_data( '_nws_supplier', sanitize_text_field( wp_unslash( $_POST['_nws_supplier'] ) ) );
		}
		if ( isset( $_POST['_nws_cost'] ) ) {
			$product->update_meta_data( '_nws_cost', (int) $_POST['_nws_cost'] );
		}
		if ( ! empty( $_POST['_nws_keep'] ) ) {
			$product->update_meta_data( '_nws_keep', 1 );
		} else {
			$product->delete_meta_data( '_nws_keep' );
		}
	}
);

// Order screen (admin): show supplier + cost under each item so you know whom to order from.
add_action(
	'woocommerce_after_order_itemmeta',
	function ( $item_id, $item ) {
		if ( ! is_admin() || ! is_a( $item, 'WC_Order_Item_Product' ) ) {
			return;
		}
		$line = nws_supplier_line( $item->get_product_id() );
		if ( $line ) {
			echo '<div style="margin-top:4px;color:#6b4b16">' . wp_kses_post( $line ) . '</div>';
		}
	},
	10,
	2
);

// Products list: "Supplier" column.
add_filter(
	'manage_edit-product_columns',
	function ( $cols ) {
		$cols['nws_supplier'] = __( 'Supplier', 'nesavu-supplier-import' );
		return $cols;
	}
);
add_action(
	'manage_product_posts_custom_column',
	function ( $col, $post_id ) {
		if ( 'nws_supplier' === $col ) {
			echo wp_kses_post( nws_supplier_line( $post_id ) );
		}
	},
	10,
	2
);
