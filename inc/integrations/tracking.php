<?php
/**
 * Marketing tracking: Meta Pixel + Conversions API (server-side) and Google Analytics 4
 * (+ optional Google Ads purchase conversion), with a product catalog feed for
 * Meta Advantage+ catalog / dynamic ads and Google Merchant Center.
 *
 * Settings: WooCommerce → Pixel & Analytics.
 *
 * Events
 * Meta : PageView, ViewContent, Search, AddToCart, AddToWishlist, InitiateCheckout,
 *        AddPaymentInfo, Purchase, CompleteRegistration, Lead, Contact.
 * GA4  : view_item_list, view_item, search, add_to_cart, remove_from_cart, view_cart,
 *        add_to_wishlist, begin_checkout, add_payment_info, purchase, sign_up, generate_lead.
 * Browser + server events share one event_id so Meta de-duplicates them.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/* ---------------------------------------------------------------------
 * Settings
 * ------------------------------------------------------------------- */

/**
 * Settings with defaults.
 *
 * @param string $key Optional key.
 * @return mixed
 */
function mh_trk( $key = null ) {
	$defaults = array(
		'meta_pixel'     => '',
		'meta_token'     => '',
		'meta_test_code' => '',
		'meta_advanced'  => 'yes',
		'ga4_id'         => '',
		'gads_id'        => '',
		'gads_label'     => '',
		'id_format'      => 'id',
		'exclude_admins' => 'yes',
		'consent'        => '',
		'consent_text'   => 'We use cookies to improve your shopping experience and show you relevant offers.',
		'feed_key'       => '',
		'feed_brand'     => '',
		'feed_category'  => 'Apparel & Accessories > Clothing',
	);
	$opts = wp_parse_args( (array) get_option( 'mh_tracking', array() ), $defaults );
	// Consent is controlled by the theme cookie banner (Customize → Theme Options → Cookie Banner).
	$opts['consent'] = function_exists( 'mh_cookie_enabled' ) && mh_cookie_enabled() ? 'yes' : '';
	return null === $key ? $opts : ( isset( $opts[ $key ] ) ? $opts[ $key ] : '' );
}

/**
 * Meta pixel active?
 *
 * @return bool
 */
function mh_trk_meta() {
	return (bool) preg_match( '/^\d{8,20}$/', (string) mh_trk( 'meta_pixel' ) );
}

/**
 * Server-side Conversions API active?
 *
 * @return bool
 */
function mh_trk_capi() {
	return mh_trk_meta() && strlen( (string) mh_trk( 'meta_token' ) ) > 20;
}

/**
 * GA4 active?
 *
 * @return bool
 */
function mh_trk_ga() {
	return (bool) preg_match( '/^G-[A-Z0-9]{4,}$/i', (string) mh_trk( 'ga4_id' ) );
}

/**
 * Should this request be tracked at all?
 *
 * @return bool
 */
function mh_trk_on() {
	static $on = null;
	if ( null !== $on ) {
		return $on;
	}
	$on = ( mh_trk_meta() || mh_trk_ga() ) && ( ! is_admin() || wp_doing_ajax() );
	if ( $on && 'yes' === mh_trk( 'exclude_admins' ) && current_user_can( 'manage_woocommerce' ) ) {
		$on = false;
	}
	if ( $on && ( isset( $_GET['elementor-preview'] ) || isset( $_GET['preview'] ) || is_customize_preview() ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$on = false;
	}
	return (bool) apply_filters( 'mh_tracking_enabled', $on );
}

/**
 * Has the visitor allowed marketing cookies (only matters when the consent banner is on)?
 *
 * @return bool
 */
function mh_trk_consented() {
	if ( 'yes' !== mh_trk( 'consent' ) ) {
		return true;
	}
	// Marketing consent (Meta / Conversions API): "Accept all" or Customize → Marketing on.
	return isset( $_COOKIE['mh_consent'] ) && in_array( $_COOKIE['mh_consent'], array( 'granted', 'marketing' ), true );
}

/* ---------------------------------------------------------------------
 * Product helpers
 * ------------------------------------------------------------------- */

/**
 * Catalog content ID (must match the feed / Meta catalog).
 *
 * @param WC_Product $product Product or variation.
 * @return string
 */
function mh_trk_content_id( $product ) {
	if ( ! $product ) {
		return '';
	}
	$sku = $product->get_sku();
	switch ( mh_trk( 'id_format' ) ) {
		case 'sku':
			$id = $sku ? $sku : (string) $product->get_id();
			break;
		case 'sku_id':
			$id = ( $sku ? $sku . '_' : 'wc_post_id_' ) . $product->get_id(); // Same format as "Facebook for WooCommerce".
			break;
		default:
			$id = (string) $product->get_id();
	}
	return (string) apply_filters( 'mh_tracking_content_id', $id, $product );
}

/**
 * Main category name.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mh_trk_category( $product ) {
	$id    = $product->get_parent_id() ? $product->get_parent_id() : $product->get_id();
	$terms = get_the_terms( $id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return '';
	}
	usort(
		$terms,
		function ( $a, $b ) {
			return $b->parent - $a->parent; // Deepest category first.
		}
	);
	return html_entity_decode( $terms[0]->name );
}

/**
 * Price incl. tax as float.
 *
 * @param WC_Product $product Product.
 * @return float
 */
function mh_trk_price( $product ) {
	return round( (float) wc_get_price_to_display( $product ), 2 );
}

/**
 * GA4 item.
 *
 * @param WC_Product $product  Product.
 * @param int        $qty      Quantity.
 * @param int        $index    List position.
 * @param float|null $price    Unit price override.
 * @return array
 */
function mh_trk_ga_item( $product, $qty = 1, $index = null, $price = null ) {
	$parent = $product->get_parent_id() ? wc_get_product( $product->get_parent_id() ) : $product;
	$item   = array(
		'item_id'       => mh_trk_content_id( $product ),
		'item_name'     => html_entity_decode( wp_strip_all_tags( $parent ? $parent->get_name() : $product->get_name() ) ),
		'item_brand'    => mh_trk_brand(),
		'item_category' => mh_trk_category( $product ),
		'price'         => null === $price ? mh_trk_price( $product ) : round( (float) $price, 2 ),
		'quantity'      => max( 1, (int) $qty ),
	);
	if ( $product->is_type( 'variation' ) ) {
		$item['item_variant'] = html_entity_decode( wp_strip_all_tags( wc_get_formatted_variation( $product, true, false, false ) ) );
	}
	if ( null !== $index ) {
		$item['index'] = (int) $index;
	}
	return $item;
}

/**
 * Brand name for feeds / GA.
 *
 * @return string
 */
function mh_trk_brand() {
	$brand = trim( (string) mh_trk( 'feed_brand' ) );
	return $brand ? $brand : html_entity_decode( get_bloginfo( 'name' ) );
}

/**
 * Event id (shared by browser + server for Meta de-duplication).
 *
 * @param string $prefix Prefix.
 * @return string
 */
function mh_trk_event_id( $prefix ) {
	return $prefix . '.' . substr( md5( wp_generate_uuid4() ), 0, 16 );
}

/* ---------------------------------------------------------------------
 * Event builders. Each returns [ 'meta' => [name, params, event_id], 'ga' => [name, params] ].
 * ------------------------------------------------------------------- */

/**
 * Product event (ViewContent / AddToCart / AddToWishlist).
 *
 * @param string     $meta_name Meta event.
 * @param string     $ga_name   GA4 event.
 * @param WC_Product $product   Product.
 * @param int        $qty       Quantity.
 * @return array
 */
function mh_trk_product_event( $meta_name, $ga_name, $product, $qty = 1 ) {
	$value = mh_trk_price( $product ) * max( 1, (int) $qty );
	$group = $product->is_type( 'variable' ) && 'ViewContent' === $meta_name;
	return array(
		'meta' => array(
			$meta_name,
			array(
				'content_ids'      => array( mh_trk_content_id( $product ) ),
				'content_type'     => $group ? 'product_group' : 'product',
				'content_name'     => html_entity_decode( wp_strip_all_tags( $product->get_name() ) ),
				'content_category' => mh_trk_category( $product ),
				'contents'         => array(
					array(
						'id'       => mh_trk_content_id( $product ),
						'quantity' => max( 1, (int) $qty ),
					),
				),
				'value'            => round( $value, 2 ),
				'currency'         => get_woocommerce_currency(),
			),
			mh_trk_event_id( strtolower( $meta_name ) ),
		),
		'ga'   => array(
			$ga_name,
			array(
				'currency' => get_woocommerce_currency(),
				'value'    => round( $value, 2 ),
				'items'    => array( mh_trk_ga_item( $product, $qty ) ),
			),
		),
	);
}

/**
 * Cart-wide event (InitiateCheckout / view_cart).
 *
 * @param string $meta_name Meta event ('' = none).
 * @param string $ga_name   GA4 event.
 * @return array|null
 */
function mh_trk_cart_event( $meta_name, $ga_name ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) {
		return null;
	}
	$ids      = array();
	$contents = array();
	$items    = array();
	$i        = 0;
	foreach ( WC()->cart->get_cart() as $line ) {
		$p = $line['data'];
		if ( ! $p ) {
			continue;
		}
		$ids[]      = mh_trk_content_id( $p );
		$contents[] = array(
			'id'       => mh_trk_content_id( $p ),
			'quantity' => (int) $line['quantity'],
		);
		$items[]    = mh_trk_ga_item( $p, $line['quantity'], $i++, $line['line_total'] / max( 1, $line['quantity'] ) + $line['line_tax'] / max( 1, $line['quantity'] ) );
	}
	$value = round( (float) WC()->cart->get_cart_contents_total() + (float) WC()->cart->get_cart_contents_tax(), 2 );
	$event = array(
		'ga' => array(
			$ga_name,
			array(
				'currency' => get_woocommerce_currency(),
				'value'    => $value,
				'items'    => $items,
			),
		),
	);
	if ( $meta_name ) {
		$event['meta'] = array(
			$meta_name,
			array(
				'content_ids'  => $ids,
				'content_type' => 'product',
				'contents'     => $contents,
				'num_items'    => (int) WC()->cart->get_cart_contents_count(),
				'value'        => $value,
				'currency'     => get_woocommerce_currency(),
			),
			mh_trk_event_id( strtolower( $meta_name ) ),
		);
	}
	return $event;
}

/**
 * Purchase event for an order.
 *
 * @param WC_Order $order Order.
 * @return array
 */
function mh_trk_purchase_event( $order ) {
	$ids      = array();
	$contents = array();
	$items    = array();
	$i        = 0;
	foreach ( $order->get_items() as $item ) {
		/** @var WC_Order_Item_Product $item */
		$p = $item->get_product();
		if ( ! $p ) {
			continue;
		}
		$qty        = max( 1, (int) $item->get_quantity() );
		$ids[]      = mh_trk_content_id( $p );
		$contents[] = array(
			'id'         => mh_trk_content_id( $p ),
			'quantity'   => $qty,
			'item_price' => round( (float) $order->get_item_total( $item, true ), 2 ),
		);
		$items[]    = mh_trk_ga_item( $p, $qty, $i++, $order->get_item_total( $item, true ) );
	}
	$coupons = $order->get_coupon_codes();
	return array(
		'meta' => array(
			'Purchase',
			array(
				'content_ids'  => $ids,
				'content_type' => 'product',
				'contents'     => $contents,
				'num_items'    => (int) $order->get_item_count(),
				'value'        => round( (float) $order->get_total(), 2 ),
				'currency'     => $order->get_currency(),
				'order_id'     => (string) $order->get_order_number(),
			),
			'purchase.' . $order->get_id(), // Stable id: browser + server de-duplicate.
		),
		'ga'   => array(
			'purchase',
			array(
				'transaction_id' => (string) $order->get_order_number(),
				'currency'       => $order->get_currency(),
				'value'          => round( (float) $order->get_total(), 2 ),
				'tax'            => round( (float) $order->get_total_tax(), 2 ),
				'shipping'       => round( (float) $order->get_shipping_total(), 2 ),
				'coupon'         => $coupons ? implode( ',', $coupons ) : '',
				'items'          => $items,
			),
		),
	);
}

/* ---------------------------------------------------------------------
 * Queue (events created during a request that redirects / AJAX add to cart)
 * ------------------------------------------------------------------- */

/**
 * Add an event to the visitor's queue (shown on the next page or in cart fragments).
 *
 * @param array $event Event.
 */
function mh_trk_queue( $event ) {
	if ( ! $event || ! function_exists( 'WC' ) || ! WC()->session ) {
		return;
	}
	$q   = (array) WC()->session->get( 'mh_trk_q', array() );
	$q[] = $event;
	WC()->session->set( 'mh_trk_q', array_slice( $q, -10 ) );
}

/**
 * Take all queued events.
 *
 * @return array
 */
function mh_trk_flush() {
	if ( ! function_exists( 'WC' ) || ! WC()->session ) {
		return array();
	}
	$q = (array) WC()->session->get( 'mh_trk_q', array() );
	if ( $q ) {
		WC()->session->set( 'mh_trk_q', array() );
	}
	return $q;
}

/* ---------------------------------------------------------------------
 * Meta Conversions API (server-side)
 * ------------------------------------------------------------------- */

/**
 * SHA-256 hash for Meta user data (normalised).
 *
 * @param string $value Value.
 * @param string $type  em|ph|zp|other.
 * @return string
 */
function mh_trk_hash( $value, $type = 'other' ) {
	$value = strtolower( trim( (string) $value ) );
	if ( 'ph' === $type ) {
		$value = preg_replace( '/\D/', '', $value );
		if ( 10 === strlen( $value ) ) {
			$value = '91' . $value; // Indian mobile without country code.
		}
	} elseif ( 'zp' === $type ) {
		$value = preg_replace( '/\s/', '', $value );
	} elseif ( 'other' === $type ) {
		$value = preg_replace( '/[^\p{L}\p{N}]/u', '', $value );
	}
	return '' === $value ? '' : hash( 'sha256', $value );
}

/**
 * Customer data (hashed) from an order or the logged-in customer.
 *
 * @param WC_Order|null $order Order.
 * @return array Meta user_data keys.
 */
function mh_trk_user_data( $order = null ) {
	$d = array();
	if ( $order ) {
		$src = array(
			'em'      => array( $order->get_billing_email(), 'em' ),
			'ph'      => array( $order->get_billing_phone(), 'ph' ),
			'fn'      => array( $order->get_billing_first_name(), 'other' ),
			'ln'      => array( $order->get_billing_last_name(), 'other' ),
			'ct'      => array( $order->get_billing_city(), 'other' ),
			'st'      => array( $order->get_billing_state(), 'other' ),
			'zp'      => array( $order->get_billing_postcode(), 'zp' ),
			'country' => array( $order->get_billing_country(), 'other' ),
		);
		$uid = $order->get_customer_id();
	} elseif ( is_user_logged_in() && function_exists( 'WC' ) && WC()->customer ) {
		$c   = WC()->customer;
		$src = array(
			'em'      => array( $c->get_billing_email() ? $c->get_billing_email() : wp_get_current_user()->user_email, 'em' ),
			'ph'      => array( $c->get_billing_phone(), 'ph' ),
			'fn'      => array( $c->get_billing_first_name() ? $c->get_billing_first_name() : $c->get_first_name(), 'other' ),
			'ln'      => array( $c->get_billing_last_name() ? $c->get_billing_last_name() : $c->get_last_name(), 'other' ),
			'ct'      => array( $c->get_billing_city(), 'other' ),
			'st'      => array( $c->get_billing_state(), 'other' ),
			'zp'      => array( $c->get_billing_postcode(), 'zp' ),
			'country' => array( $c->get_billing_country(), 'other' ),
		);
		$uid = get_current_user_id();
	} else {
		$src = array();
		$uid = 0;
	}
	foreach ( $src as $key => $pair ) {
		$h = mh_trk_hash( $pair[0], $pair[1] );
		if ( $h ) {
			$d[ $key ] = $h;
		}
	}
	if ( $uid ) {
		$d['external_id'] = hash( 'sha256', (string) $uid );
	}
	return $d;
}

/**
 * Send an event to the Meta Conversions API.
 *
 * @param array         $event  Event from a builder (uses ['meta']).
 * @param WC_Order|null $order  Order (purchase) for user data.
 * @param string|null   $url    Page URL.
 * @param bool          $wait   Blocking request (tests).
 * @param bool          $consent_checked Consent already verified by the caller (e.g. stored on the order).
 * @return array|WP_Error|null
 */
function mh_trk_capi_send( $event, $order = null, $url = null, $wait = false, $consent_checked = false ) {
	if ( ! mh_trk_capi() || empty( $event['meta'] ) || ( ! $consent_checked && ! mh_trk_consented() ) ) {
		return null;
	}
	list( $name, $custom, $event_id ) = $event['meta'];

	$user = mh_trk_user_data( $order );
	// Browser identifiers (cookies are on the request for normal page loads; for orders use stored values).
	$ip = $order ? $order->get_customer_ip_address() : WC_Geolocation::get_ip_address();
	$ua = $order ? $order->get_customer_user_agent() : ( isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '' );
	$fbp = isset( $_COOKIE['_fbp'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_fbp'] ) ) : ( $order ? (string) $order->get_meta( '_mh_fbp' ) : '' );
	$fbc = isset( $_COOKIE['_fbc'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_fbc'] ) ) : ( $order ? (string) $order->get_meta( '_mh_fbc' ) : '' );
	if ( ! $fbc && ! empty( $_GET['fbclid'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		$fbc = 'fb.1.' . (int) round( microtime( true ) * 1000 ) . '.' . sanitize_text_field( wp_unslash( $_GET['fbclid'] ) ); // phpcs:ignore
	}
	if ( $ip ) {
		$user['client_ip_address'] = $ip;
	}
	if ( $ua ) {
		$user['client_user_agent'] = $ua;
	}
	if ( $fbp ) {
		$user['fbp'] = $fbp;
	}
	if ( $fbc ) {
		$user['fbc'] = $fbc;
	}
	if ( ! $url ) {
		$url = ( is_ssl() ? 'https://' : 'http://' ) . ( isset( $_SERVER['HTTP_HOST'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) : '' ) . ( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/' );
		if ( wp_doing_ajax() && ! empty( $_SERVER['HTTP_REFERER'] ) ) {
			$url = esc_url_raw( wp_unslash( $_SERVER['HTTP_REFERER'] ) );
		}
	}
	unset( $custom['order_id'] );
	$body = array(
		'data' => array(
			array(
				'event_name'       => $name,
				'event_time'       => time(),
				'event_id'         => $event_id,
				'event_source_url' => $url,
				'action_source'    => 'website',
				'user_data'        => $user,
				'custom_data'      => $custom,
			),
		),
	);
	if ( $order ) {
		$body['data'][0]['custom_data']['order_id'] = (string) $order->get_order_number();
	}
	if ( mh_trk( 'meta_test_code' ) ) {
		$body['test_event_code'] = (string) mh_trk( 'meta_test_code' );
	}
	$version  = apply_filters( 'mh_meta_graph_version', 'v23.0' );
	$response = wp_remote_post(
		'https://graph.facebook.com/' . $version . '/' . rawurlencode( (string) mh_trk( 'meta_pixel' ) ) . '/events?access_token=' . rawurlencode( (string) mh_trk( 'meta_token' ) ),
		array(
			'timeout'  => $wait ? 15 : 3,
			'blocking' => $wait,
			'headers'  => array( 'Content-Type' => 'application/json' ),
			'body'     => wp_json_encode( $body ),
		)
	);
	if ( ! $wait ) {
		return null;
	}
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	return json_decode( wp_remote_retrieve_body( $response ), true );
}

/* ---------------------------------------------------------------------
 * Hooks that create events
 * ------------------------------------------------------------------- */

add_action( 'woocommerce_add_to_cart', 'mh_trk_on_add_to_cart', 20, 6 );
/**
 * AddToCart (AJAX and normal).
 *
 * @param string $key          Cart key.
 * @param int    $product_id   Product.
 * @param int    $quantity     Qty.
 * @param int    $variation_id Variation.
 */
function mh_trk_on_add_to_cart( $key, $product_id, $quantity, $variation_id = 0 ) {
	if ( ! mh_trk_on() ) {
		return;
	}
	$product = wc_get_product( $variation_id ? $variation_id : $product_id );
	if ( ! $product ) {
		return;
	}
	$event = mh_trk_product_event( 'AddToCart', 'add_to_cart', $product, $quantity );
	mh_trk_queue( $event );
	mh_trk_capi_send( $event );
}

add_action(
	'woocommerce_remove_cart_item',
	function ( $key, $cart ) {
		if ( ! mh_trk_on() || ! mh_trk_ga() || empty( $cart->cart_contents[ $key ]['data'] ) ) {
			return;
		}
		$line = $cart->cart_contents[ $key ];
		mh_trk_queue(
			array(
				'ga' => array(
					'remove_from_cart',
					array(
						'currency' => get_woocommerce_currency(),
						'value'    => round( mh_trk_price( $line['data'] ) * $line['quantity'], 2 ),
						'items'    => array( mh_trk_ga_item( $line['data'], $line['quantity'] ) ),
					),
				),
			)
		);
	},
	10,
	2
);

// Registration.
add_action(
	'woocommerce_created_customer',
	function ( $customer_id ) {
		if ( ! mh_trk_on() ) {
			return;
		}
		$event = array(
			'meta' => array( 'CompleteRegistration', array( 'status' => 'registered', 'currency' => get_woocommerce_currency(), 'value' => 0 ), mh_trk_event_id( 'reg' ) ),
			'ga'   => array( 'sign_up', array( 'method' => 'email' ) ),
		);
		mh_trk_queue( $event );
		mh_trk_capi_send( $event );
	}
);

// Store browser ids on the order so server-side Purchase (e.g. Razorpay webhook) can match the visitor.
add_action(
	'woocommerce_checkout_order_created',
	function ( $order ) {
		foreach ( array( '_fbp' => '_mh_fbp', '_fbc' => '_mh_fbc' ) as $cookie => $meta ) {
			if ( ! empty( $_COOKIE[ $cookie ] ) ) {
				$order->update_meta_data( $meta, sanitize_text_field( wp_unslash( $_COOKIE[ $cookie ] ) ) );
			}
		}
		if ( 'yes' === mh_trk( 'consent' ) ) {
			$order->update_meta_data( '_mh_consent', mh_trk_consented() ? 'granted' : 'denied' );
		}
		$order->save();
	}
);

/**
 * Server-side Purchase once per paid / confirmed order.
 *
 * @param int $order_id Order.
 */
function mh_trk_server_purchase( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ! mh_trk_capi() || $order->get_meta( '_mh_capi_purchase' ) || 'denied' === $order->get_meta( '_mh_consent' ) ) {
		return;
	}
	$order->update_meta_data( '_mh_capi_purchase', time() );
	$order->save();
	$url = $order->get_checkout_order_received_url();
	// Consent cookie may not be on this request (webhook): use the decision stored on the order.
	if ( 'yes' === mh_trk( 'consent' ) && 'granted' !== $order->get_meta( '_mh_consent' ) ) {
		return;
	}
	mh_trk_capi_send( mh_trk_purchase_event( $order ), $order, $url, false, true );
}
add_action( 'woocommerce_payment_complete', 'mh_trk_server_purchase', 20 );
add_action( 'woocommerce_order_status_processing', 'mh_trk_server_purchase', 30 );
add_action( 'woocommerce_order_status_on-hold', 'mh_trk_server_purchase', 30 );

// AJAX: wishlist / newsletter / contact responses carry events for the browser.
add_filter(
	'mh_track_ajax',
	function ( $events, $context, $data ) {
		if ( ! mh_trk_on() ) {
			return $events;
		}
		if ( 'wishlist' === $context && ! empty( $data['added'] ) && ( $p = wc_get_product( $data['product_id'] ) ) ) { // phpcs:ignore
			$events[] = mh_trk_product_event( 'AddToWishlist', 'add_to_wishlist', $p );
		}
		if ( 'newsletter' === $context || 'contact' === $context ) {
			$event = array(
				'meta' => array( 'contact' === $context ? 'Contact' : 'Lead', array( 'content_name' => 'contact' === $context ? 'Contact form' : 'Newsletter' ), mh_trk_event_id( $context ) ),
				'ga'   => array( 'generate_lead', array( 'lead_source' => $context ) ),
			);
			mh_trk_capi_send( $event );
			$events[] = $event;
		}
		return $events;
	},
	10,
	3
);

// Cart fragments: deliver queued events after AJAX add to cart.
add_filter(
	'woocommerce_add_to_cart_fragments',
	function ( $fragments ) {
		if ( mh_trk_on() ) {
			$fragments['div.mh-trk-q'] = '<div class="mh-trk-q" hidden data-events="' . esc_attr( wp_json_encode( mh_trk_flush() ) ) . '"></div>';
		}
		return $fragments;
	}
);

/* ---------------------------------------------------------------------
 * Front-end output
 * ------------------------------------------------------------------- */

add_action( 'wp_head', 'mh_trk_head', 2 );
/**
 * Base codes (Meta pixel + gtag) in <head>.
 */
function mh_trk_head() {
	if ( ! mh_trk_on() ) {
		return;
	}
	// Consent is read in the browser (works with page caching). Cookie values: granted | analytics | marketing | denied.
	$consent = 'yes' === mh_trk( 'consent' );
	if ( mh_trk_ga() ) {
		$ga = (string) mh_trk( 'ga4_id' );
		?>
<!-- Google tag (GA4) – Nesavu Weaves theme -->
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $ga ); ?>"></script>
<script>
window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}
<?php if ( $consent ) : ?>
(function(){var c=(document.cookie.match(/(?:^|;\s*)mh_consent=([^;]+)/)||[])[1]||'',a=(c==='granted'||c==='analytics')?'granted':'denied',m=(c==='granted'||c==='marketing')?'granted':'denied';gtag('consent','default',{analytics_storage:a,ad_storage:m,ad_user_data:m,ad_personalization:m,wait_for_update:500});})();
<?php endif; ?>
gtag('js',new Date());
gtag('config','<?php echo esc_js( $ga ); ?>');
<?php if ( mh_trk( 'gads_id' ) ) : ?>
gtag('config','<?php echo esc_js( mh_trk( 'gads_id' ) ); ?>');
<?php endif; ?>
</script>
		<?php
	}
	if ( mh_trk_meta() ) {
		$advanced = 'yes' === mh_trk( 'meta_advanced' ) ? mh_trk_user_data() : array();
		unset( $advanced['client_ip_address'], $advanced['client_user_agent'] );
		?>
<!-- Meta Pixel – Nesavu Weaves theme -->
<script>
!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');
<?php if ( $consent ) : ?>
if(!/(?:^|;\s*)mh_consent=(granted|marketing)(;|$)/.test(document.cookie)){fbq('consent','revoke');}
<?php endif; ?>
fbq('init','<?php echo esc_js( mh_trk( 'meta_pixel' ) ); ?>'<?php echo $advanced ? ',' . wp_json_encode( $advanced ) : ''; ?>);
fbq('track','PageView');
</script>
<?php if ( ! $consent ) : ?>
<noscript><img height="1" width="1" style="display:none" alt="" src="https://www.facebook.com/tr?id=<?php echo esc_attr( mh_trk( 'meta_pixel' ) ); ?>&amp;ev=PageView&amp;noscript=1"></noscript>
<?php endif; ?>
		<?php
	}
}

add_action( 'wp_footer', 'mh_trk_footer', 30 );
/**
 * Page events + queued events + runner script.
 */
function mh_trk_footer() {
	if ( ! mh_trk_on() || ! function_exists( 'WC' ) ) {
		return;
	}
	$events = mh_trk_flush();

	if ( is_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		if ( $product ) {
			$event    = mh_trk_product_event( 'ViewContent', 'view_item', $product );
			$events[] = $event;
			mh_trk_capi_send( $event );
		}
	} elseif ( is_shop() || is_product_taxonomy() || is_search() ) {
		global $wp_query;
		$items = array();
		$i     = 0;
		foreach ( (array) $wp_query->posts as $post ) {
			$p = wc_get_product( $post );
			if ( $p ) {
				$items[] = mh_trk_ga_item( $p, 1, $i++ );
			}
		}
		if ( $items ) {
			$list     = is_search() ? 'search' : ( is_product_taxonomy() ? single_term_title( '', false ) : 'shop' );
			$events[] = array( 'ga' => array( 'view_item_list', array( 'item_list_name' => html_entity_decode( (string) $list ), 'items' => array_slice( $items, 0, 30 ) ) ) );
		}
		if ( is_search() ) {
			$q        = get_search_query();
			$event    = array(
				'meta' => array( 'Search', array( 'search_string' => $q, 'content_type' => 'product' ), mh_trk_event_id( 'search' ) ),
				'ga'   => array( 'search', array( 'search_term' => $q ) ),
			);
			$events[] = $event;
			mh_trk_capi_send( $event );
		}
	} elseif ( is_cart() ) {
		$e = mh_trk_cart_event( '', 'view_cart' );
		if ( $e ) {
			$events[] = $e;
		}
	} elseif ( is_checkout() && ! is_order_received_page() && ! is_checkout_pay_page() ) {
		$e = mh_trk_cart_event( 'InitiateCheckout', 'begin_checkout' );
		if ( $e ) {
			$events[] = $e;
			mh_trk_capi_send( $e );
		}
	} elseif ( is_order_received_page() ) {
		global $wp;
		$order_id = isset( $wp->query_vars['order-received'] ) ? absint( $wp->query_vars['order-received'] ) : 0;
		$order    = $order_id ? wc_get_order( $order_id ) : null;
		$key      = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( $order && hash_equals( $order->get_order_key(), $key ) && ! $order->has_status( array( 'failed', 'cancelled' ) ) && ! $order->get_meta( '_mh_px_purchase' ) ) {
			$order->update_meta_data( '_mh_px_purchase', time() );
			$order->save();
			$event    = mh_trk_purchase_event( $order );
			$events[] = $event;
			mh_trk_server_purchase( $order->get_id() ); // Same event_id → Meta keeps one.
			if ( mh_trk( 'gads_id' ) && mh_trk( 'gads_label' ) ) {
				$events[] = array(
					'ga' => array(
						'conversion',
						array(
							'send_to'        => mh_trk( 'gads_id' ) . '/' . mh_trk( 'gads_label' ),
							'value'          => round( (float) $order->get_total(), 2 ),
							'currency'       => $order->get_currency(),
							'transaction_id' => (string) $order->get_order_number(),
						),
					),
				);
			}
		}
	}
	?>
<div class="mh-trk-q" hidden data-events="[]"></div>
<script>
(function(){
var W=window,D=document,done={};
try{done=JSON.parse(sessionStorage.getItem('mh_trk_done')||'{}');}catch(e){}
function mark(id){done[id]=1;try{sessionStorage.setItem('mh_trk_done',JSON.stringify(done));}catch(e){}}
function run(list){
 (list||[]).forEach(function(ev){
  if(!ev)return;
  if(ev.meta&&W.fbq){var m=ev.meta,id=m[2]||'';if(id&&done[id])return;W.fbq(/^(Lead|Contact|PageView|ViewContent|Search|AddToCart|AddToWishlist|InitiateCheckout|AddPaymentInfo|Purchase|CompleteRegistration)$/.test(m[0])?'track':'trackCustom',m[0],m[1]||{},id?{eventID:id}:{});if(id)mark(id);}
  if(ev.ga&&W.gtag){W.gtag('event',ev.ga[0],ev.ga[1]||{});}
 });
}
W.MHTrack={run:run};
run(<?php echo wp_json_encode( $events ); ?>);
function drain(){var q=D.querySelector('.mh-trk-q');if(!q)return;var raw=q.getAttribute('data-events');if(raw&&raw!=='[]'){try{run(JSON.parse(raw));}catch(e){}q.setAttribute('data-events','[]');}}
if(W.jQuery){W.jQuery(D.body).on('added_to_cart removed_from_cart wc_fragments_refreshed wc_fragments_loaded updated_cart_totals',function(){setTimeout(drain,50);});
 W.jQuery(D.body).on('payment_method_selected',function(){var c=D.querySelector('input[name="payment_method"]:checked');if(!c||W.__mhPayInfo)return;W.__mhPayInfo=1;run([{meta:['AddPaymentInfo',{currency:'<?php echo esc_js( get_woocommerce_currency() ); ?>'},'pay.'+Date.now()],ga:['add_payment_info',{currency:'<?php echo esc_js( get_woocommerce_currency() ); ?>',payment_type:c.value}]}]);});}
})();
</script>
	<?php
	// The cookie banner itself lives in inc/cookie-consent.php.
}

/* ---------------------------------------------------------------------
 * Product catalog feed (Meta Commerce Manager / Google Merchant Center)
 * URL: https://your-site/?mh_feed=products&key=XXXX
 * ------------------------------------------------------------------- */

add_action(
	'template_redirect',
	function () {
		if ( empty( $_GET['mh_feed'] ) || 'products' !== $_GET['mh_feed'] ) { // phpcs:ignore WordPress.Security.NonceVerification
			return;
		}
		$key = isset( $_GET['key'] ) ? sanitize_text_field( wp_unslash( $_GET['key'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
		if ( ! mh_trk( 'feed_key' ) || ! hash_equals( (string) mh_trk( 'feed_key' ), $key ) ) {
			status_header( 403 );
			exit( 'Invalid feed key' );
		}
		$xml = get_transient( 'mh_feed_xml' );
		if ( false === $xml ) {
			$xml = mh_trk_build_feed();
			set_transient( 'mh_feed_xml', $xml, HOUR_IN_SECONDS );
		}
		nocache_headers();
		header( 'Content-Type: application/xml; charset=utf-8' );
		echo $xml; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	},
	1
);
// Rebuild the feed cache when products change.
foreach ( array( 'woocommerce_update_product', 'woocommerce_new_product', 'woocommerce_delete_product', 'woocommerce_product_set_stock', 'woocommerce_variation_set_stock' ) as $mh_hook ) {
	add_action(
		$mh_hook,
		function () {
			delete_transient( 'mh_feed_xml' );
		}
	);
}

/**
 * Build the RSS 2.0 (g: namespace) product feed.
 *
 * @return string
 */
function mh_trk_build_feed() {
	$x = function ( $v ) {
		return htmlspecialchars( (string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8' );
	};
	$out  = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
	$out .= '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0"><channel>';
	$out .= '<title>' . $x( get_bloginfo( 'name' ) ) . '</title><link>' . $x( home_url( '/' ) ) . '</link><description>' . $x( get_bloginfo( 'description' ) ) . '</description>';

	$ids = wc_get_products(
		array(
			'status'     => 'publish',
			'limit'      => -1,
			'return'     => 'ids',
			'visibility' => 'catalog',
		)
	);
	foreach ( $ids as $id ) {
		$product = wc_get_product( $id );
		if ( ! $product || ! $product->get_price() && ! $product->is_type( 'variable' ) ) {
			continue;
		}
		if ( $product->is_type( 'variable' ) ) {
			foreach ( $product->get_children() as $vid ) {
				$v = wc_get_product( $vid );
				if ( $v && $v->get_price() && $v->variation_is_visible() ) {
					$out .= mh_trk_feed_item( $v, $product, $x );
				}
			}
		} else {
			$out .= mh_trk_feed_item( $product, null, $x );
		}
	}
	return $out . '</channel></rss>';
}

/**
 * One feed <item>.
 *
 * @param WC_Product      $p      Product / variation.
 * @param WC_Product|null $parent Parent (variations).
 * @param callable        $x      XML escaper.
 * @return string
 */
function mh_trk_feed_item( $p, $parent, $x ) {
	$base  = $parent ? $parent : $p;
	$desc  = $base->get_short_description() ? $base->get_short_description() : $base->get_description();
	$desc  = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( do_shortcode( $desc ) ) ) );
	$desc  = $desc ? mb_substr( $desc, 0, 4900 ) : $base->get_name();
	$image = wp_get_attachment_image_url( $p->get_image_id() ? $p->get_image_id() : $base->get_image_id(), 'full' );
	if ( ! $image ) {
		return '';
	}
	$stock = $p->is_in_stock() ? ( $p->is_on_backorder() ? 'preorder' : 'in stock' ) : 'out of stock';
	$cur   = get_woocommerce_currency();
	$reg   = (float) wc_get_price_including_tax( $p, array( 'price' => $p->get_regular_price() ? $p->get_regular_price() : $p->get_price() ) );
	$sale  = $p->is_on_sale() ? (float) wc_get_price_including_tax( $p, array( 'price' => $p->get_sale_price() ) ) : 0;

	$o  = '<item>';
	$o .= '<g:id>' . $x( mh_trk_content_id( $p ) ) . '</g:id>';
	$o .= '<g:title>' . $x( mb_substr( html_entity_decode( wp_strip_all_tags( $p->get_name() ) ), 0, 150 ) ) . '</g:title>';
	$o .= '<g:description>' . $x( $desc ) . '</g:description>';
	$o .= '<g:link>' . $x( $p->get_permalink() ) . '</g:link>';
	$o .= '<g:image_link>' . $x( $image ) . '</g:image_link>';
	$n  = 0;
	foreach ( $base->get_gallery_image_ids() as $gid ) {
		$g = wp_get_attachment_image_url( $gid, 'full' );
		if ( $g && $n++ < 10 ) {
			$o .= '<g:additional_image_link>' . $x( $g ) . '</g:additional_image_link>';
		}
	}
	$o .= '<g:availability>' . $stock . '</g:availability>';
	$o .= '<g:condition>new</g:condition>';
	$o .= '<g:price>' . number_format( $reg, 2, '.', '' ) . ' ' . $cur . '</g:price>';
	if ( $sale && $sale < $reg ) {
		$o .= '<g:sale_price>' . number_format( $sale, 2, '.', '' ) . ' ' . $cur . '</g:sale_price>';
	}
	$o .= '<g:brand>' . $x( mh_trk_brand() ) . '</g:brand>';
	if ( mh_trk( 'feed_category' ) ) {
		$o .= '<g:google_product_category>' . $x( mh_trk( 'feed_category' ) ) . '</g:google_product_category>';
	}
	$cat = mh_trk_category( $p );
	if ( $cat ) {
		$o .= '<g:product_type>' . $x( $cat ) . '</g:product_type>';
	}
	if ( $parent ) {
		$o .= '<g:item_group_id>' . $x( mh_trk_content_id( $parent ) ) . '</g:item_group_id>';
	}
	foreach ( array( 'color' => array( 'pa_colour', 'pa_color' ), 'material' => array( 'pa_fabric', 'pa_material' ) ) as $tag => $taxes ) {
		foreach ( $taxes as $tax ) {
			$val = $p->is_type( 'variation' ) ? $p->get_attribute( $tax ) : $base->get_attribute( $tax );
			if ( $val ) {
				$o .= '<g:' . $tag . '>' . $x( mb_substr( str_replace( ', ', '/', $val ), 0, 100 ) ) . '</g:' . $tag . '>';
				break;
			}
		}
	}
	$gender = 'female';
	foreach ( (array) get_the_terms( $base->get_id(), 'product_cat' ) as $term ) {
		$slug = is_object( $term ) ? $term->slug : '';
		$par  = is_object( $term ) && $term->parent ? get_term( $term->parent, 'product_cat' ) : null;
		foreach ( array( $slug, $par && ! is_wp_error( $par ) ? $par->slug : '' ) as $sl ) {
			if ( $sl && preg_match( '/(^|-)men(s)?(-|$)|veshti|dhoti|kurta|shirt/', $sl ) && false === strpos( $sl, 'women' ) ) {
				$gender = 'male';
			}
		}
	}
	$gender = apply_filters( 'mh_feed_gender', $gender, $base );
	$o     .= '<g:gender>' . $gender . '</g:gender><g:age_group>adult</g:age_group>';
	$o .= '<g:identifier_exists>no</g:identifier_exists>';
	return $o . '</item>';
}

/* ---------------------------------------------------------------------
 * Settings page: WooCommerce → Pixel & Analytics
 * ------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'woocommerce', __( 'Pixel & Analytics', 'nesavu-weaves' ), __( 'Pixel & Analytics', 'nesavu-weaves' ), 'manage_woocommerce', 'mh-tracking', 'mh_trk_settings_page' );
	},
	61
);

add_action(
	'admin_post_mh_trk_save',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		check_admin_referer( 'mh_trk_save' );
		$in  = isset( $_POST['mh_trk'] ) ? (array) wp_unslash( $_POST['mh_trk'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$old = mh_trk();
		$o   = array(
			'meta_pixel'     => preg_replace( '/\D/', '', (string) ( $in['meta_pixel'] ?? '' ) ),
			'meta_token'     => ! empty( $in['meta_token'] ) ? trim( sanitize_text_field( $in['meta_token'] ) ) : $old['meta_token'],
			'meta_test_code' => sanitize_text_field( (string) ( $in['meta_test_code'] ?? '' ) ),
			'ga4_id'         => strtoupper( sanitize_text_field( (string) ( $in['ga4_id'] ?? '' ) ) ),
			'gads_id'        => strtoupper( sanitize_text_field( (string) ( $in['gads_id'] ?? '' ) ) ),
			'gads_label'     => sanitize_text_field( (string) ( $in['gads_label'] ?? '' ) ),
			'id_format'      => in_array( $in['id_format'] ?? 'id', array( 'id', 'sku', 'sku_id' ), true ) ? $in['id_format'] : 'id',
			'feed_brand'     => sanitize_text_field( (string) ( $in['feed_brand'] ?? '' ) ),
			'feed_category'  => sanitize_text_field( (string) ( $in['feed_category'] ?? '' ) ),
			'feed_key'       => $old['feed_key'] ? $old['feed_key'] : wp_generate_password( 20, false ),
		);
		foreach ( array( 'meta_advanced', 'exclude_admins' ) as $k ) {
			$o[ $k ] = ! empty( $in[ $k ] ) ? 'yes' : '';
		}
		if ( ! empty( $_POST['clear_token'] ) ) {
			$o['meta_token'] = '';
		}
		update_option( 'mh_tracking', $o, false );
		delete_transient( 'mh_feed_xml' );

		$notice = 'saved';
		if ( ! empty( $_POST['test_capi'] ) ) {
			if ( ! mh_trk_capi() ) {
				$notice = 'fail:' . __( 'Add the Pixel ID and Conversions API access token first.', 'nesavu-weaves' );
			} elseif ( ! $o['meta_test_code'] ) {
				$notice = 'fail:' . __( 'Add a Test event code (Events Manager → your dataset → Test events) to send a test.', 'nesavu-weaves' );
			} else {
				$res = mh_trk_capi_send(
					array( 'meta' => array( 'PageView', array(), mh_trk_event_id( 'test' ) ) ),
					null,
					home_url( '/' ),
					true
				);
				if ( is_wp_error( $res ) ) {
					$notice = 'fail:' . $res->get_error_message();
				} elseif ( ! empty( $res['events_received'] ) ) {
					$notice = 'capi_ok';
				} else {
					$notice = 'fail:' . ( $res['error']['message'] ?? __( 'Meta did not accept the event.', 'nesavu-weaves' ) );
				}
			}
		}
		set_transient( 'mh_trk_notice', $notice, 60 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=mh-tracking' ) );
		exit;
	}
);

/**
 * Settings page.
 */
function mh_trk_settings_page() {
	$o = mh_trk();
	if ( ! $o['feed_key'] ) {
		$o['feed_key'] = wp_generate_password( 20, false );
		update_option( 'mh_tracking', $o, false );
	}
	$notice = get_transient( 'mh_trk_notice' );
	delete_transient( 'mh_trk_notice' );
	$field = function ( $key, $label, $help = '', $placeholder = '', $type = 'text' ) use ( $o ) {
		printf(
			'<tr><th scope="row"><label for="mh_trk_%1$s">%2$s</label></th><td><input type="%6$s" id="mh_trk_%1$s" name="mh_trk[%1$s]" value="%3$s" class="regular-text" placeholder="%4$s" autocomplete="off">%5$s</td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( 'password' === $type ? '' : $o[ $key ] ),
			esc_attr( $placeholder ),
			$help ? '<p class="description">' . wp_kses_post( $help ) . '</p>' : '',
			esc_attr( $type )
		);
	};
	$check = function ( $key, $label, $help = '' ) use ( $o ) {
		printf(
			'<label style="display:block;margin:4px 0"><input type="checkbox" name="mh_trk[%1$s]" value="1" %2$s> %3$s</label>%4$s',
			esc_attr( $key ),
			checked( 'yes', $o[ $key ], false ),
			esc_html( $label ),
			$help ? '<p class="description" style="margin:0 0 8px 24px">' . esc_html( $help ) . '</p>' : ''
		);
	};
	$feed = add_query_arg(
		array(
			'mh_feed' => 'products',
			'key'     => $o['feed_key'],
		),
		home_url( '/' )
	);
	$pill = function ( $ok, $yes, $no ) {
		printf( '<span style="display:inline-block;padding:2px 9px;border-radius:20px;font-size:11px;font-weight:600;background:%s;color:%s">%s</span>', $ok ? '#c3ebdc' : '#ffdad6', $ok ? '#002018' : '#93000a', esc_html( $ok ? $yes : $no ) );
	};
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Pixel & Analytics', 'nesavu-weaves' ); ?></h1>
		<?php if ( 'capi_ok' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Meta received the test event. Open Events Manager → Test events to see it.', 'nesavu-weaves' ); ?></p></div>
		<?php elseif ( $notice && 0 === strpos( $notice, 'fail:' ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( substr( $notice, 5 ) ); ?></p></div>
		<?php elseif ( 'saved' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Settings saved.', 'nesavu-weaves' ); ?></p></div>
		<?php endif; ?>

		<p style="max-width:900px">
			<?php $pill( mh_trk_meta(), __( 'Meta Pixel on', 'nesavu-weaves' ), __( 'Meta Pixel off', 'nesavu-weaves' ) ); ?>
			<?php $pill( mh_trk_capi(), __( 'Conversions API on', 'nesavu-weaves' ), __( 'Conversions API off', 'nesavu-weaves' ) ); ?>
			<?php $pill( mh_trk_ga(), __( 'GA4 on', 'nesavu-weaves' ), __( 'GA4 off', 'nesavu-weaves' ) ); ?>
		</p>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mh_trk_save">
			<?php wp_nonce_field( 'mh_trk_save' ); ?>

			<h2><?php esc_html_e( 'Meta (Facebook & Instagram ads)', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$field( 'meta_pixel', __( 'Pixel / Dataset ID', 'nesavu-weaves' ), __( 'Meta Events Manager → Data sources → your pixel → ID (numbers only).', 'nesavu-weaves' ), '123456789012345' );
				$field( 'meta_token', __( 'Conversions API access token', 'nesavu-weaves' ), $o['meta_token'] ? __( 'Saved – leave blank to keep it.', 'nesavu-weaves' ) . ' <label><input type="checkbox" name="clear_token" value="1"> ' . esc_html__( 'Remove token', 'nesavu-weaves' ) . '</label>' : __( 'Events Manager → your pixel → Settings → Conversions API → Generate access token. Sends events from the server too – far better ad matching (iOS, ad blockers).', 'nesavu-weaves' ), '', 'password' );
				$field( 'meta_test_code', __( 'Test event code (optional)', 'nesavu-weaves' ), __( 'Only while testing (Events Manager → Test events, e.g. TEST12345). Clear it when done.', 'nesavu-weaves' ), 'TEST12345' );
				?>
				<tr><th scope="row"><?php esc_html_e( 'Matching', 'nesavu-weaves' ); ?></th><td><?php $check( 'meta_advanced', __( 'Advanced matching (hashed email/phone of logged-in customers)', 'nesavu-weaves' ) ); ?></td></tr>
			</table>

			<h2><?php esc_html_e( 'Google', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$field( 'ga4_id', __( 'GA4 Measurement ID', 'nesavu-weaves' ), __( 'Google Analytics → Admin → Data streams → Web → Measurement ID.', 'nesavu-weaves' ), 'G-XXXXXXXXXX' );
				$field( 'gads_id', __( 'Google Ads conversion ID (optional)', 'nesavu-weaves' ), '', 'AW-123456789' );
				$field( 'gads_label', __( 'Google Ads purchase label (optional)', 'nesavu-weaves' ), __( 'From the Google Ads "Purchase" conversion action → Tag setup.', 'nesavu-weaves' ), 'AbCdEfGhIj' );
				?>
			</table>

			<h2><?php esc_html_e( 'Product catalog (Advantage+ catalog / dynamic ads, Google Shopping)', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Catalog feed URL', 'nesavu-weaves' ); ?></th><td><input type="text" class="large-text code" readonly value="<?php echo esc_attr( $feed ); ?>" onclick="this.select()"><p class="description"><?php esc_html_e( 'Meta Commerce Manager → Catalog → Data sources → Add items → Data feed → Scheduled feed → paste this URL (daily). Google Merchant Center accepts the same URL.', 'nesavu-weaves' ); ?> <a href="<?php echo esc_url( $feed ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open feed', 'nesavu-weaves' ); ?></a></p></td></tr>
				<tr><th scope="row"><label for="mh_trk_id_format"><?php esc_html_e( 'Content ID format', 'nesavu-weaves' ); ?></label></th><td>
					<select id="mh_trk_id_format" name="mh_trk[id_format]">
						<option value="id" <?php selected( 'id', $o['id_format'] ); ?>><?php esc_html_e( 'Product ID (recommended with this feed)', 'nesavu-weaves' ); ?></option>
						<option value="sku" <?php selected( 'sku', $o['id_format'] ); ?>><?php esc_html_e( 'SKU', 'nesavu-weaves' ); ?></option>
						<option value="sku_id" <?php selected( 'sku_id', $o['id_format'] ); ?>><?php esc_html_e( 'SKU_ID (same as "Facebook for WooCommerce")', 'nesavu-weaves' ); ?></option>
					</select>
					<p class="description"><?php esc_html_e( 'Pixel events and the catalog must use the same IDs. Do not change this after ads are running.', 'nesavu-weaves' ); ?></p>
				</td></tr>
				<?php
				$field( 'feed_brand', __( 'Brand', 'nesavu-weaves' ), __( 'Empty = site title.', 'nesavu-weaves' ), get_bloginfo( 'name' ) );
				$field( 'feed_category', __( 'Google product category', 'nesavu-weaves' ) );
				?>
			</table>

			<h2><?php esc_html_e( 'Privacy', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Options', 'nesavu-weaves' ); ?></th><td>
					<?php
					$check( 'exclude_admins', __( 'Do not track logged-in admins / shop managers', 'nesavu-weaves' ) );
					?>
				</td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Cookie banner', 'nesavu-weaves' ); ?></th><td>
					<?php $pill( 'yes' === $o['consent'], __( 'On – Pixel & GA4 wait for consent', 'nesavu-weaves' ), __( 'Off – tracking runs for everyone', 'nesavu-weaves' ) ); ?>
					<p class="description"><?php esc_html_e( 'Turn it on/off and edit its texts in Appearance → Customize → Theme Options → Cookie Banner.', 'nesavu-weaves' ); ?> <a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[section]=mh_cookies' ) ); ?>"><?php esc_html_e( 'Open', 'nesavu-weaves' ); ?></a></p>
				</td></tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Save settings', 'nesavu-weaves' ); ?></button>
				<button type="submit" name="test_capi" value="1" class="button"><?php esc_html_e( 'Save & send Meta test event', 'nesavu-weaves' ); ?></button>
			</p>
		</form>
		<p class="description" style="max-width:900px"><?php esc_html_e( 'Using a caching plugin? Exclude cart, checkout and my-account pages (most do this automatically). Do not also install another pixel plugin (e.g. "Facebook for WooCommerce" or "Site Kit" with e-commerce events) – events would be counted twice.', 'nesavu-weaves' ); ?></p>
	</div>
	<?php
}
