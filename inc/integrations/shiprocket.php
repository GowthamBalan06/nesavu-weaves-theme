<?php
/**
 * Shiprocket integration (official Shiprocket API v1 – apiv2.shiprocket.in).
 *
 * Settings: WooCommerce → Shiprocket.
 *  - Live PIN code serviceability + delivery date on the product page.
 *  - Push orders to Shiprocket (automatic on "Processing" or manual order action).
 *  - AWB / courier / tracking scans on My Account → Orders, order timeline follows the shipment.
 *  - Tracking webhook: Shiprocket → your site (status updates, auto-complete on delivery).
 *  - Tracking link in customer emails.
 *
 * If you connect the store through the Shiprocket dashboard "WooCommerce channel" instead,
 * keep "Push orders automatically" OFF (the channel already imports orders) – tracking,
 * PIN code check and the webhook still work.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

const MH_SR_API = 'https://apiv2.shiprocket.in/v1/external';

/**
 * Settings with defaults.
 *
 * @param string $key Optional key.
 * @return mixed
 */
function mh_sr( $key = null ) {
	$defaults = array(
		'enabled'         => '',
		'email'           => '',
		'password'        => '',
		'pickup_location' => 'Primary',
		'pickup_pincode'  => '',
		'weight'          => '0.8',
		'length'          => '35',
		'breadth'         => '25',
		'height'          => '5',
		'auto_push'       => '',
		'pincode_live'    => 'yes',
		'show_courier'    => 'yes',
		'auto_complete'   => 'yes',
		'preferred'       => 'Shadowfax',
		'auto_awb'        => '',
		'fallback'        => 'recommended',
		'auto_pickup'     => '',
		'webhook_token'   => '',
	);
	$opts = wp_parse_args( (array) get_option( 'mh_shiprocket', array() ), $defaults );
	return null === $key ? $opts : ( isset( $opts[ $key ] ) ? $opts[ $key ] : '' );
}

/**
 * Is the integration usable?
 *
 * @return bool
 */
function mh_sr_ready() {
	return 'yes' === mh_sr( 'enabled' ) && mh_sr( 'email' ) && mh_sr( 'password' );
}

/* ---------------------------------------------------------------------
 * API client
 * ------------------------------------------------------------------- */

/**
 * Auth token (cached 9 days – Shiprocket tokens last 10).
 *
 * @param bool $force Force a new login.
 * @return string|WP_Error
 */
function mh_sr_token( $force = false ) {
	$token = get_transient( 'mh_sr_token' );
	if ( $token && ! $force ) {
		return $token;
	}
	$response = wp_remote_post(
		MH_SR_API . '/auth/login',
		array(
			'timeout' => 20,
			'headers' => array( 'Content-Type' => 'application/json' ),
			'body'    => wp_json_encode(
				array(
					'email'    => mh_sr( 'email' ),
					'password' => mh_sr( 'password' ),
				)
			),
		)
	);
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( empty( $data['token'] ) ) {
		$msg = ! empty( $data['message'] ) ? $data['message'] : __( 'Shiprocket login failed. Check the API user email and password.', 'nesavu-weaves' );
		return new WP_Error( 'mh_sr_auth', $msg );
	}
	set_transient( 'mh_sr_token', $data['token'], 9 * DAY_IN_SECONDS );
	return $data['token'];
}

/**
 * API request.
 *
 * @param string     $method GET|POST.
 * @param string     $path   Path after /v1/external.
 * @param array|null $body   JSON body (POST) or query args (GET).
 * @param bool       $retry  Internal: retry once after re-login.
 * @return array|WP_Error Decoded JSON.
 */
function mh_sr_request( $method, $path, $body = null, $retry = true ) {
	$token = mh_sr_token();
	if ( is_wp_error( $token ) ) {
		return $token;
	}
	$url  = MH_SR_API . $path;
	$args = array(
		'method'  => $method,
		'timeout' => 25,
		'headers' => array(
			'Content-Type'  => 'application/json',
			'Authorization' => 'Bearer ' . $token,
		),
	);
	if ( 'GET' === $method && $body ) {
		$url = add_query_arg( array_map( 'rawurlencode', $body ), $url );
	} elseif ( $body ) {
		$args['body'] = wp_json_encode( $body );
	}
	$response = wp_remote_request( $url, $args );
	if ( is_wp_error( $response ) ) {
		return $response;
	}
	$code = (int) wp_remote_retrieve_response_code( $response );
	if ( 401 === $code && $retry ) {
		mh_sr_token( true );
		return mh_sr_request( $method, $path, $body, false );
	}
	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	if ( $code >= 400 ) {
		$msg = is_array( $data ) && ! empty( $data['message'] ) ? $data['message'] : sprintf( 'Shiprocket API error %d', $code );
		if ( is_array( $data ) && ! empty( $data['errors'] ) ) {
			$msg .= ' – ' . wp_json_encode( $data['errors'] );
		}
		return new WP_Error( 'mh_sr_api', $msg, array( 'status' => $code ) );
	}
	return is_array( $data ) ? $data : array();
}

/**
 * Log helper (WooCommerce → Status → Logs → "meenatchi-shiprocket").
 *
 * @param string $message Message.
 * @param string $level   Level.
 */
function mh_sr_log( $message, $level = 'info' ) {
	if ( function_exists( 'wc_get_logger' ) ) {
		wc_get_logger()->log( $level, $message, array( 'source' => 'meenatchi-shiprocket' ) );
	}
}

/* ---------------------------------------------------------------------
 * PIN code serviceability (product page checker)
 * ------------------------------------------------------------------- */

add_filter( 'mh_pincode_check', 'mh_sr_pincode_check', 10, 3 );
/**
 * Live serviceability from Shiprocket.
 *
 * @param array  $result     Default result.
 * @param string $pincode    Delivery PIN code.
 * @param int    $product_id Product.
 * @return array
 */
function mh_sr_pincode_check( $result, $pincode, $product_id ) {
	if ( ! mh_sr_ready() || 'yes' !== mh_sr( 'pincode_live' ) || ! mh_sr( 'pickup_pincode' ) ) {
		return $result;
	}
	$weight = (float) mh_sr( 'weight' );
	$product = $product_id ? wc_get_product( $product_id ) : null;
	if ( $product && $product->get_weight() ) {
		$weight = (float) wc_get_weight( $product->get_weight(), 'kg' );
	}
	$cache_key = 'mh_sr_pin_' . md5( $pincode . '|' . $weight . '|' . mh_sr( 'pickup_pincode' ) );
	$data      = get_transient( $cache_key );
	if ( false === $data ) {
		$data = mh_sr_request(
			'GET',
			'/courier/serviceability/',
			array(
				'pickup_postcode'   => mh_sr( 'pickup_pincode' ),
				'delivery_postcode' => $pincode,
				'weight'            => max( 0.1, $weight ),
				'cod'               => 1,
			)
		);
		if ( is_wp_error( $data ) ) {
			mh_sr_log( 'Serviceability ' . $pincode . ': ' . $data->get_error_message(), 'warning' );
			return $result; // API down → keep the default estimate.
		}
		set_transient( $cache_key, $data, 12 * HOUR_IN_SECONDS );
	}

	$couriers = isset( $data['data']['available_courier_companies'] ) ? (array) $data['data']['available_courier_companies'] : array();
	if ( ! $couriers ) {
		return array(
			'serviceable' => false,
			'message'     => __( 'Sorry, courier delivery is not available to this PIN code yet. Please WhatsApp us – we will find a way.', 'nesavu-weaves' ),
		);
	}
	// Fastest courier; COD if any courier supports it.
	usort(
		$couriers,
		function ( $a, $b ) {
			return (int) ( isset( $a['estimated_delivery_days'] ) ? $a['estimated_delivery_days'] : 99 ) - (int) ( isset( $b['estimated_delivery_days'] ) ? $b['estimated_delivery_days'] : 99 );
		}
	);
	$best = $couriers[0];
	$pref = mh_sr_pick_courier( $data, false, true ); // Shadowfax (or your preferred courier) when it serves this PIN.
	if ( $pref ) {
		$best = $pref;
	}
	$cod  = false;
	foreach ( $couriers as $c ) {
		if ( ! empty( $c['cod'] ) ) {
			$cod = true;
			break;
		}
	}
	$date = '';
	if ( ! empty( $best['etd'] ) && strtotime( $best['etd'] ) ) {
		$date = wp_date( 'l, j M', strtotime( $best['etd'] ) );
	} elseif ( ! empty( $best['estimated_delivery_days'] ) ) {
		$date = wp_date( 'l, j M', strtotime( '+' . (int) $best['estimated_delivery_days'] . ' days' ) );
	}

	/* translators: %s: date */
	$message = $date ? sprintf( __( 'Delivery by %s', 'nesavu-weaves' ), $date ) : __( 'Delivery available to this PIN code', 'nesavu-weaves' );
	if ( 'yes' === mh_sr( 'show_courier' ) && ! empty( $best['courier_name'] ) ) {
		/* translators: %s: courier */
		$message .= ' ' . sprintf( __( 'via %s', 'nesavu-weaves' ), $best['courier_name'] );
	}
	$message .= '. ' . ( $cod ? __( 'Cash on delivery available.', 'nesavu-weaves' ) : __( 'Prepaid orders only for this PIN code.', 'nesavu-weaves' ) );

	return array(
		'serviceable' => true,
		'message'     => $message,
		'cod'         => $cod,
	);
}

/* ---------------------------------------------------------------------
 * Push orders
 * ------------------------------------------------------------------- */

/**
 * Build the Shiprocket "adhoc order" payload.
 *
 * @param WC_Order $order Order.
 * @return array
 */
function mh_sr_order_payload( $order ) {
	$items  = array();
	$weight = 0;
	foreach ( $order->get_items() as $item ) {
		/** @var WC_Order_Item_Product $item */
		$product = $item->get_product();
		$qty     = max( 1, (int) $item->get_quantity() );
		$items[] = array(
			'name'          => $item->get_name(),
			'sku'           => $product && $product->get_sku() ? $product->get_sku() : 'MH-' . $item->get_product_id(),
			'units'         => $qty,
			'selling_price' => wc_format_decimal( $order->get_item_subtotal( $item, true, false ), 2 ),
			'discount'      => '',
			'tax'           => '',
			'hsn'           => $product ? (string) $product->get_meta( '_mh_hsn' ) : '',
		);
		if ( $product && $product->get_weight() ) {
			$weight += (float) wc_get_weight( $product->get_weight(), 'kg' ) * $qty;
		}
	}
	if ( $weight <= 0 ) {
		$weight = (float) mh_sr( 'weight' );
	}

	$ship_same = ! $order->has_shipping_address() || $order->get_formatted_billing_address() === $order->get_formatted_shipping_address();
	$state     = function ( $country, $code ) {
		$list = WC()->countries->get_states( $country );
		return isset( $list[ $code ] ) ? html_entity_decode( $list[ $code ] ) : $code;
	};

	$payload = array(
		'order_id'               => (string) $order->get_order_number(),
		'order_date'             => $order->get_date_created() ? $order->get_date_created()->date( 'Y-m-d H:i' ) : current_time( 'Y-m-d H:i' ),
		'pickup_location'        => mh_sr( 'pickup_location' ),
		'comment'                => $order->get_customer_note(),
		'billing_customer_name'  => $order->get_billing_first_name(),
		'billing_last_name'      => $order->get_billing_last_name(),
		'billing_address'        => $order->get_billing_address_1(),
		'billing_address_2'      => $order->get_billing_address_2(),
		'billing_city'           => $order->get_billing_city(),
		'billing_pincode'        => $order->get_billing_postcode(),
		'billing_state'          => $state( $order->get_billing_country(), $order->get_billing_state() ),
		'billing_country'        => WC()->countries->countries[ $order->get_billing_country() ] ?? 'India',
		'billing_email'          => $order->get_billing_email(),
		'billing_phone'          => preg_replace( '/\D/', '', substr( preg_replace( '/\D/', '', $order->get_billing_phone() ), -10 ) ),
		'shipping_is_billing'    => $ship_same,
		'order_items'            => $items,
		'payment_method'         => 'cod' === $order->get_payment_method() ? 'COD' : 'Prepaid',
		'shipping_charges'       => wc_format_decimal( $order->get_shipping_total(), 2 ),
		'giftwrap_charges'       => 0,
		'transaction_charges'    => 0,
		'total_discount'         => wc_format_decimal( $order->get_total_discount(), 2 ),
		'sub_total'              => wc_format_decimal( $order->get_total() - $order->get_shipping_total(), 2 ),
		'length'                 => (float) mh_sr( 'length' ),
		'breadth'                => (float) mh_sr( 'breadth' ),
		'height'                 => (float) mh_sr( 'height' ),
		'weight'                 => round( max( 0.1, $weight ), 2 ),
	);
	if ( ! $ship_same ) {
		$payload += array(
			'shipping_customer_name' => $order->get_shipping_first_name(),
			'shipping_last_name'     => $order->get_shipping_last_name(),
			'shipping_address'       => $order->get_shipping_address_1(),
			'shipping_address_2'     => $order->get_shipping_address_2(),
			'shipping_city'          => $order->get_shipping_city(),
			'shipping_pincode'       => $order->get_shipping_postcode(),
			'shipping_country'       => WC()->countries->countries[ $order->get_shipping_country() ] ?? 'India',
			'shipping_state'         => $state( $order->get_shipping_country(), $order->get_shipping_state() ),
			'shipping_email'         => $order->get_billing_email(),
			'shipping_phone'         => preg_replace( '/\D/', '', substr( preg_replace( '/\D/', '', $order->get_shipping_phone() ? $order->get_shipping_phone() : $order->get_billing_phone() ), -10 ) ),
		);
	}
	/**
	 * Filter the order payload sent to Shiprocket.
	 *
	 * @param array    $payload Payload.
	 * @param WC_Order $order   Order.
	 */
	return apply_filters( 'mh_shiprocket_order_payload', $payload, $order );
}

/**
 * Create the order in Shiprocket.
 *
 * @param int|WC_Order $order Order.
 * @return true|WP_Error
 */
function mh_sr_push_order( $order ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order || ! mh_sr_ready() ) {
		return new WP_Error( 'mh_sr', __( 'Shiprocket is not configured.', 'nesavu-weaves' ) );
	}
	if ( $order->get_meta( '_mh_sr_shipment_id' ) ) {
		return true; // Already pushed.
	}
	$data = mh_sr_request( 'POST', '/orders/create/adhoc', mh_sr_order_payload( $order ) );
	if ( is_wp_error( $data ) ) {
		/* translators: %s: error */
		$order->add_order_note( sprintf( __( 'Shiprocket: order could not be created – %s', 'nesavu-weaves' ), $data->get_error_message() ) );
		mh_sr_log( 'Push #' . $order->get_order_number() . ' failed: ' . $data->get_error_message(), 'error' );
		return $data;
	}
	$order->update_meta_data( '_mh_sr_order_id', isset( $data['order_id'] ) ? (string) $data['order_id'] : '' );
	$order->update_meta_data( '_mh_sr_shipment_id', isset( $data['shipment_id'] ) ? (string) $data['shipment_id'] : '' );
	$order->update_meta_data( '_mh_sr_status', isset( $data['status'] ) ? (string) $data['status'] : 'NEW' );
	if ( ! empty( $data['awb_code'] ) ) {
		$order->update_meta_data( '_mh_sr_awb', sanitize_text_field( $data['awb_code'] ) );
	}
	if ( ! empty( $data['courier_name'] ) ) {
		$order->update_meta_data( '_mh_sr_courier', sanitize_text_field( $data['courier_name'] ) );
	}
	$auto = 'yes' === mh_sr( 'auto_awb' ) && empty( $data['awb_code'] );
	/* translators: 1: Shiprocket order id 2: shipment id */
	$note = sprintf( __( 'Shiprocket: order created (Shiprocket order %1$s, shipment %2$s).', 'nesavu-weaves' ), $data['order_id'] ?? '–', $data['shipment_id'] ?? '–' );
	$order->add_order_note( $note . ( $auto ? '' : ' ' . __( 'Assign the courier in your Shiprocket dashboard, or use "Assign courier & AWB" in Order actions.', 'nesavu-weaves' ) ) );
	$order->save();
	if ( $auto ) {
		mh_sr_assign_awb( $order );
	}
	return true;
}

/* ---------------------------------------------------------------------
 * Courier selection (preferred courier, e.g. Shadowfax) + AWB
 * ------------------------------------------------------------------- */

/**
 * Preferred courier names from settings ("Shadowfax, Delhivery" → array).
 *
 * @return string[]
 */
function mh_sr_preferred_names() {
	return array_values( array_filter( array_map( 'trim', explode( ',', strtolower( (string) mh_sr( 'preferred' ) ) ) ) ) );
}

/**
 * Pick a courier from a Shiprocket serviceability response.
 * Order of preference: first preferred name that is available (cheapest of its
 * services, never "reverse" services) → Shiprocket's recommended courier → none.
 *
 * @param array $data   Serviceability response.
 * @param bool  $is_cod Order is cash on delivery.
 * @param bool  $strict Only preferred couriers (no fallback).
 * @return array|null Courier company row.
 */
function mh_sr_pick_courier( $data, $is_cod = false, $strict = false ) {
	$list = isset( $data['data']['available_courier_companies'] ) ? (array) $data['data']['available_courier_companies'] : array();
	$list = array_values(
		array_filter(
			$list,
			function ( $c ) use ( $is_cod ) {
				$name = strtolower( isset( $c['courier_name'] ) ? (string) $c['courier_name'] : '' );
				if ( false !== strpos( $name, 'reverse' ) ) {
					return false;
				}
				if ( isset( $c['blocked'] ) && (int) $c['blocked'] ) {
					return false;
				}
				return ! $is_cod || ! empty( $c['cod'] );
			}
		)
	);
	if ( ! $list ) {
		return null;
	}
	$rate = function ( $c ) {
		foreach ( array( 'rate', 'freight_charge', 'charge' ) as $k ) {
			if ( isset( $c[ $k ] ) && is_numeric( $c[ $k ] ) ) {
				return (float) $c[ $k ];
			}
		}
		return 99999.0;
	};
	foreach ( mh_sr_preferred_names() as $want ) {
		$hits = array_values(
			array_filter(
				$list,
				function ( $c ) use ( $want ) {
					return false !== strpos( strtolower( (string) ( $c['courier_name'] ?? '' ) ), $want );
				}
			)
		);
		if ( $hits ) {
			usort(
				$hits,
				function ( $a, $b ) use ( $rate ) {
					return $rate( $a ) <=> $rate( $b );
				}
			);
			return $hits[0];
		}
	}
	if ( $strict || 'recommended' !== mh_sr( 'fallback' ) ) {
		return null;
	}
	$rec = 0;
	foreach ( array( 'recommended_courier_company_id', 'shiprocket_recommended_courier_id' ) as $k ) {
		if ( ! empty( $data['data'][ $k ] ) ) {
			$rec = (int) $data['data'][ $k ];
			break;
		}
	}
	foreach ( $list as $c ) {
		if ( $rec && (int) ( $c['courier_company_id'] ?? 0 ) === $rec ) {
			return $c;
		}
	}
	usort(
		$list,
		function ( $a, $b ) use ( $rate ) {
			return $rate( $a ) <=> $rate( $b );
		}
	);
	return $list[0];
}

/**
 * Assign a courier + AWB to the order's Shiprocket shipment.
 *
 * @param int|WC_Order $order Order.
 * @return true|WP_Error
 */
function mh_sr_assign_awb( $order ) {
	$order = $order instanceof WC_Order ? $order : wc_get_order( $order );
	if ( ! $order || ! mh_sr_ready() ) {
		return new WP_Error( 'mh_sr', __( 'Shiprocket is not configured.', 'nesavu-weaves' ) );
	}
	if ( $order->get_meta( '_mh_sr_awb' ) ) {
		return true; // Already has an AWB.
	}
	$shipment = (string) $order->get_meta( '_mh_sr_shipment_id' );
	if ( ! $shipment ) {
		$pushed = mh_sr_push_order( $order );
		if ( is_wp_error( $pushed ) ) {
			return $pushed;
		}
		$order    = wc_get_order( $order->get_id() );
		$shipment = (string) $order->get_meta( '_mh_sr_shipment_id' );
		if ( ! $shipment || $order->get_meta( '_mh_sr_awb' ) ) {
			return true;
		}
	}
	$is_cod = 'cod' === $order->get_payment_method();
	$sr_id  = (string) $order->get_meta( '_mh_sr_order_id' );
	$data   = $sr_id ? mh_sr_request( 'GET', '/courier/serviceability/', array( 'order_id' => $sr_id ) ) : new WP_Error( 'mh_sr', 'no order id' );
	if ( is_wp_error( $data ) || empty( $data['data']['available_courier_companies'] ) ) {
		$payload = mh_sr_order_payload( $order );
		$data    = mh_sr_request(
			'GET',
			'/courier/serviceability/',
			array(
				'pickup_postcode'   => mh_sr( 'pickup_pincode' ),
				'delivery_postcode' => $order->has_shipping_address() && $order->get_shipping_postcode() ? $order->get_shipping_postcode() : $order->get_billing_postcode(),
				'weight'            => $payload['weight'],
				'cod'               => $is_cod ? 1 : 0,
				'declared_value'    => (float) $order->get_total(),
			)
		);
	}
	if ( is_wp_error( $data ) ) {
		/* translators: %s: error */
		$order->add_order_note( sprintf( __( 'Shiprocket: could not check couriers – %s', 'nesavu-weaves' ), $data->get_error_message() ) );
		return $data;
	}
	$courier = mh_sr_pick_courier( $data, $is_cod );
	if ( ! $courier || empty( $courier['courier_company_id'] ) ) {
		/* translators: %s: preferred courier */
		$msg = sprintf( __( 'Shiprocket: %s is not available for this PIN code / payment type. Please assign a courier manually in Shiprocket.', 'nesavu-weaves' ), mh_sr( 'preferred' ) ? mh_sr( 'preferred' ) : __( 'No courier', 'nesavu-weaves' ) );
		$order->add_order_note( $msg );
		mh_sr_log( '#' . $order->get_order_number() . ' ' . $msg, 'warning' );
		return new WP_Error( 'mh_sr_courier', $msg );
	}
	$res = mh_sr_request(
		'POST',
		'/courier/assign/awb',
		array(
			'shipment_id' => (int) $shipment,
			'courier_id'  => (int) $courier['courier_company_id'],
		)
	);
	$awb = isset( $res['response']['data']['awb_code'] ) ? (string) $res['response']['data']['awb_code'] : '';
	if ( is_wp_error( $res ) || ! $awb ) {
		$err = is_wp_error( $res ) ? $res->get_error_message() : ( isset( $res['message'] ) ? $res['message'] : wp_json_encode( $res ) );
		/* translators: 1: courier 2: error */
		$order->add_order_note( sprintf( __( 'Shiprocket: AWB assignment with %1$s failed – %2$s', 'nesavu-weaves' ), $courier['courier_name'] ?? '', $err ) );
		mh_sr_log( 'AWB #' . $order->get_order_number() . ' failed: ' . $err, 'error' );
		return new WP_Error( 'mh_sr_awb', $err );
	}
	$name = isset( $res['response']['data']['courier_name'] ) ? (string) $res['response']['data']['courier_name'] : (string) ( $courier['courier_name'] ?? '' );
	$order->update_meta_data( '_mh_sr_awb', sanitize_text_field( $awb ) );
	$order->update_meta_data( '_mh_sr_courier', sanitize_text_field( $name ) );
	$order->update_meta_data( '_mh_sr_status', 'AWB ASSIGNED' );
	$order->update_meta_data( '_mh_sr_tracking_time', 0 );
	if ( ! empty( $courier['etd'] ) ) {
		$order->update_meta_data( '_mh_sr_etd', sanitize_text_field( $courier['etd'] ) );
	}
	/* translators: 1: courier 2: AWB */
	$order->add_order_note( sprintf( __( 'Shiprocket: courier %1$s assigned, AWB %2$s.', 'nesavu-weaves' ), $name, $awb ) );
	$order->save();

	if ( 'yes' === mh_sr( 'auto_pickup' ) ) {
		mh_sr_request_pickup( $order );
	}
	return true;
}

/**
 * Request courier pickup for the shipment.
 *
 * @param WC_Order $order Order.
 * @return true|WP_Error
 */
function mh_sr_request_pickup( $order ) {
	$shipment = (string) $order->get_meta( '_mh_sr_shipment_id' );
	if ( ! $shipment || ! $order->get_meta( '_mh_sr_awb' ) ) {
		return new WP_Error( 'mh_sr', __( 'Assign an AWB first.', 'nesavu-weaves' ) );
	}
	$res = mh_sr_request( 'POST', '/courier/generate/pickup', array( 'shipment_id' => array( (int) $shipment ) ) );
	if ( is_wp_error( $res ) ) {
		/* translators: %s: error */
		$order->add_order_note( sprintf( __( 'Shiprocket: pickup request failed – %s', 'nesavu-weaves' ), $res->get_error_message() ) );
		return $res;
	}
	$when = isset( $res['response']['pickup_scheduled_date'] ) ? (string) $res['response']['pickup_scheduled_date'] : '';
	/* translators: %s: date */
	$order->add_order_note( $when ? sprintf( __( 'Shiprocket: pickup scheduled for %s.', 'nesavu-weaves' ), $when ) : __( 'Shiprocket: pickup requested.', 'nesavu-weaves' ) );
	$order->update_meta_data( '_mh_sr_status', 'PICKUP SCHEDULED' );
	$order->save();
	return true;
}

add_action( 'woocommerce_order_status_processing', 'mh_sr_maybe_queue_push', 20 );
/**
 * Queue the push when the order is paid / confirmed.
 *
 * @param int $order_id Order.
 */
function mh_sr_maybe_queue_push( $order_id ) {
	if ( ! mh_sr_ready() || 'yes' !== mh_sr( 'auto_push' ) ) {
		return;
	}
	if ( function_exists( 'as_enqueue_async_action' ) ) {
		as_enqueue_async_action( 'mh_sr_push_order_async', array( 'order_id' => (int) $order_id ), 'meenatchi' );
	} else {
		mh_sr_push_order( $order_id );
	}
}
add_action(
	'mh_sr_push_order_async',
	function ( $order_id ) {
		mh_sr_push_order( (int) $order_id );
	}
);

// Manual order actions (Edit order → "Order actions" box).
add_filter(
	'woocommerce_order_actions',
	function ( $actions ) {
		if ( mh_sr_ready() ) {
			$actions['mh_sr_push']    = __( 'Send to Shiprocket', 'nesavu-weaves' );
			/* translators: %s: preferred courier */
			$actions['mh_sr_awb']     = mh_sr( 'preferred' ) ? sprintf( __( 'Assign courier & AWB (prefer %s)', 'nesavu-weaves' ), mh_sr( 'preferred' ) ) : __( 'Assign courier & AWB', 'nesavu-weaves' );
			$actions['mh_sr_pickup']  = __( 'Request Shiprocket pickup', 'nesavu-weaves' );
			$actions['mh_sr_refresh'] = __( 'Refresh Shiprocket tracking', 'nesavu-weaves' );
		}
		return $actions;
	}
);
add_action(
	'woocommerce_order_action_mh_sr_push',
	function ( $order ) {
		mh_sr_push_order( $order );
	}
);
add_action(
	'woocommerce_order_action_mh_sr_awb',
	function ( $order ) {
		mh_sr_assign_awb( $order );
	}
);
add_action(
	'woocommerce_order_action_mh_sr_pickup',
	function ( $order ) {
		mh_sr_request_pickup( $order );
	}
);
add_action(
	'woocommerce_order_action_mh_sr_refresh',
	function ( $order ) {
		mh_sr_tracking( $order, true );
	}
);

/* ---------------------------------------------------------------------
 * Tracking
 * ------------------------------------------------------------------- */

/**
 * Tracking link for an order: the link you pasted (own courier) → Shiprocket page (when connected) → none.
 *
 * @param WC_Order $order Order.
 * @param string   $awb   AWB.
 * @return string
 */
function mh_sr_track_url( $order, $awb = '' ) {
	$own = (string) $order->get_meta( '_mh_track_url' );
	if ( $own ) {
		return $own;
	}
	$awb = $awb ? $awb : (string) $order->get_meta( '_mh_sr_awb' );
	return ( $awb && ( mh_sr_ready() || $order->get_meta( '_mh_sr_shipment_id' ) ) ) ? 'https://shiprocket.co/tracking/' . rawurlencode( $awb ) : '';
}

/**
 * Tracking data for an order (cached 1 hour).
 *
 * @param WC_Order $order Order.
 * @param bool     $force Refresh now.
 * @return array Normalised: awb, courier, status, etd, url, scans[].
 */
function mh_sr_tracking( $order, $force = false ) {
	$awb      = (string) $order->get_meta( '_mh_sr_awb' );
	$shipment = (string) $order->get_meta( '_mh_sr_shipment_id' );
	$cached   = $order->get_meta( '_mh_sr_tracking' );
	$fresh    = (int) $order->get_meta( '_mh_sr_tracking_time' ) > time() - HOUR_IN_SECONDS;

	$base = array(
		'awb'     => $awb,
		'courier' => (string) $order->get_meta( '_mh_sr_courier' ),
		'status'  => (string) $order->get_meta( '_mh_sr_status' ),
		'etd'     => (string) $order->get_meta( '_mh_sr_etd' ),
		'url'     => mh_sr_track_url( $order, $awb ),
		'scans'   => array(),
	);
	if ( is_array( $cached ) && ( $fresh && ! $force ) ) {
		return wp_parse_args( $cached, $base );
	}
	if ( ! mh_sr_ready() || ( ! $awb && ! $shipment ) || in_array( $order->get_status(), array( 'cancelled', 'refunded', 'failed' ), true ) ) {
		return is_array( $cached ) ? wp_parse_args( $cached, $base ) : $base;
	}

	$data = $awb ? mh_sr_request( 'GET', '/courier/track/awb/' . rawurlencode( $awb ) ) : mh_sr_request( 'GET', '/courier/track/shipment/' . rawurlencode( $shipment ) );
	if ( is_wp_error( $data ) ) {
		$order->update_meta_data( '_mh_sr_tracking_time', time() - HOUR_IN_SECONDS + 10 * MINUTE_IN_SECONDS ); // Retry in 10 min.
		$order->save();
		return is_array( $cached ) ? wp_parse_args( $cached, $base ) : $base;
	}
	$t = isset( $data['tracking_data'] ) ? $data['tracking_data'] : ( isset( $data[ $shipment ]['tracking_data'] ) ? $data[ $shipment ]['tracking_data'] : array() );
	if ( ! $t && is_array( $data ) ) {
		$first = reset( $data );
		$t     = is_array( $first ) && isset( $first['tracking_data'] ) ? $first['tracking_data'] : array();
	}
	$track = isset( $t['shipment_track'][0] ) ? $t['shipment_track'][0] : array();
	$scans = array();
	foreach ( array_slice( (array) ( $t['shipment_track_activities'] ?? array() ), 0, 12 ) as $scan ) {
		$scans[] = array(
			'date'     => isset( $scan['date'] ) ? (string) $scan['date'] : '',
			'activity' => isset( $scan['activity'] ) ? (string) $scan['activity'] : ( $scan['sr-status-label'] ?? '' ),
			'location' => isset( $scan['location'] ) ? (string) $scan['location'] : '',
		);
	}
	$result = array(
		'awb'     => ! empty( $track['awb_code'] ) ? (string) $track['awb_code'] : $awb,
		'courier' => ! empty( $track['courier_name'] ) ? (string) $track['courier_name'] : $base['courier'],
		'status'  => ! empty( $track['current_status'] ) ? (string) $track['current_status'] : $base['status'],
		'etd'     => ! empty( $t['etd'] ) ? (string) $t['etd'] : ( ! empty( $track['edd'] ) ? (string) $track['edd'] : $base['etd'] ),
		'url'     => ! empty( $t['track_url'] ) ? (string) $t['track_url'] : $base['url'],
		'scans'   => $scans,
	);
	if ( ! $result['url'] && $result['awb'] ) {
		$result['url'] = 'https://shiprocket.co/tracking/' . rawurlencode( $result['awb'] );
	}
	mh_sr_store_status( $order, $result );
	$order->update_meta_data( '_mh_sr_tracking', $result );
	$order->update_meta_data( '_mh_sr_tracking_time', time() );
	$order->save();
	return $result;
}

/**
 * Save status fields + auto-complete on delivery.
 *
 * @param WC_Order $order  Order.
 * @param array    $result awb, courier, status, etd.
 */
function mh_sr_store_status( $order, $result ) {
	foreach ( array( 'awb' => '_mh_sr_awb', 'courier' => '_mh_sr_courier', 'status' => '_mh_sr_status', 'etd' => '_mh_sr_etd' ) as $field => $meta ) {
		if ( ! empty( $result[ $field ] ) ) {
			$order->update_meta_data( $meta, sanitize_text_field( $result[ $field ] ) );
		}
	}
	if ( 'yes' === mh_sr( 'auto_complete' ) && 4 === mh_sr_status_step( $result['status'] ?? '' ) && $order->has_status( array( 'processing', 'on-hold' ) ) ) {
		$order->update_status( 'completed', __( 'Shiprocket: shipment delivered.', 'nesavu-weaves' ) );
	}
}

/**
 * Map a Shiprocket status to the theme's timeline step (0 Placed … 4 Delivered). -1 = unknown.
 *
 * @param string $status Shiprocket status text.
 * @return int
 */
function mh_sr_status_step( $status ) {
	$s = strtoupper( (string) $status );
	if ( ! $s ) {
		return -1;
	}
	if ( false !== strpos( $s, 'DELIVERED' ) && false === strpos( $s, 'UNDELIVERED' ) && false === strpos( $s, 'RTO' ) ) {
		return 4;
	}
	foreach ( array( 'PICKED', 'SHIPPED', 'TRANSIT', 'OUT FOR DELIVERY', 'REACHED', 'DISPATCH', 'IN-TRANSIT' ) as $k ) {
		if ( false !== strpos( $s, $k ) ) {
			return 3;
		}
	}
	foreach ( array( 'NEW', 'AWB', 'PICKUP', 'MANIFEST', 'LABEL', 'READY', 'INVOICED' ) as $k ) {
		if ( false !== strpos( $s, $k ) ) {
			return 2;
		}
	}
	return -1;
}

add_filter(
	'mh_order_timeline_step',
	function ( $step, $order ) {
		$sr = mh_sr_status_step( (string) $order->get_meta( '_mh_sr_status' ) );
		return $sr > $step ? $sr : $step;
	},
	10,
	2
);

add_action( 'woocommerce_view_order', 'mh_sr_tracking_card', 5 );
/**
 * Tracking card on My Account → View order.
 *
 * @param int $order_id Order.
 */
function mh_sr_tracking_card( $order_id ) {
	$order = wc_get_order( $order_id );
	if ( ! $order || ( ! $order->get_meta( '_mh_sr_awb' ) && ! $order->get_meta( '_mh_sr_shipment_id' ) ) ) {
		return;
	}
	$t = mh_sr_tracking( $order );
	?>
	<div class="mh-tracking bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-7 shadow-sm mb-6">
		<div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
			<div>
				<span class="font-label-sm text-label-sm uppercase tracking-widest text-secondary font-bold"><?php esc_html_e( 'Shipment Tracking', 'nesavu-weaves' ); ?></span>
				<h2 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2"><?php mh_the_icon( 'local_shipping', 'text-2xl' ); ?><?php echo esc_html( $t['status'] ? ucwords( strtolower( $t['status'] ) ) : __( 'Preparing your shipment', 'nesavu-weaves' ) ); ?></h2>
				<p class="font-body-sm text-body-sm text-on-surface-variant mt-1">
					<?php
					$bits = array();
					if ( $t['courier'] ) {
						$bits[] = esc_html( $t['courier'] );
					}
					if ( $t['awb'] ) {
						/* translators: %s: AWB number */
						$bits[] = sprintf( esc_html__( 'AWB %s', 'nesavu-weaves' ), '<strong class="text-on-surface">' . esc_html( $t['awb'] ) . '</strong>' );
					}
					if ( $t['etd'] && strtotime( $t['etd'] ) && mh_sr_status_step( $t['status'] ) < 4 ) {
						/* translators: %s: date */
						$bits[] = sprintf( esc_html__( 'Expected by %s', 'nesavu-weaves' ), esc_html( wp_date( 'j M Y', strtotime( $t['etd'] ) ) ) );
					}
					echo wp_kses_post( implode( ' · ', $bits ) );
					?>
				</p>
			</div>
			<?php if ( $t['url'] ) : ?>
				<a class="mh-btn-primary mh-btn-sm shrink-0" href="<?php echo esc_url( $t['url'] ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'travel_explore', 'text-[16px]' ); ?><?php esc_html_e( 'Track Shipment', 'nesavu-weaves' ); ?></a>
			<?php endif; ?>
		</div>
		<?php if ( $t['scans'] ) : ?>
			<ol class="mt-6 border-l border-outline-variant/40 pl-5 space-y-4">
				<?php foreach ( $t['scans'] as $i => $scan ) : ?>
					<li class="relative">
						<span class="absolute -left-[25px] top-1.5 w-2.5 h-2.5 rounded-[9999px] <?php echo 0 === $i ? 'bg-primary-container ring-4 ring-primary-container/15' : 'bg-outline-variant'; ?>" aria-hidden="true"></span>
						<p class="font-body-md text-body-md <?php echo 0 === $i ? 'text-on-surface font-semibold' : 'text-on-surface-variant'; ?>"><?php echo esc_html( $scan['activity'] ); ?></p>
						<p class="font-label-sm text-[11px] uppercase tracking-wider text-on-surface-variant mt-0.5"><?php echo esc_html( trim( $scan['location'] . ( $scan['location'] && $scan['date'] ? ' · ' : '' ) . ( $scan['date'] && strtotime( $scan['date'] ) ? wp_date( 'j M, g:i a', strtotime( $scan['date'] ) ) : $scan['date'] ) ) ); ?></p>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
	<?php
}

// Tracking link in customer emails (processing / completed / notes).
add_action(
	'woocommerce_email_order_meta',
	function ( $order, $sent_to_admin, $plain_text ) {
		$awb = (string) $order->get_meta( '_mh_sr_awb' );
		if ( ! $awb ) {
			return;
		}
		$url     = mh_sr_track_url( $order, $awb );
		$courier = (string) $order->get_meta( '_mh_sr_courier' );
		if ( $plain_text ) {
			/* translators: 1: courier 2: tracking number */
			echo "\n" . esc_html( sprintf( __( 'Shipped via %1$s – tracking number %2$s.', 'nesavu-weaves' ), $courier ? $courier : __( 'courier', 'nesavu-weaves' ), $awb ) ) . ( $url ? ' ' . esc_html( $url ) : '' ) . "\n";
			return;
		}
		echo '<h2>' . esc_html__( 'Track your shipment', 'nesavu-weaves' ) . '</h2><p>';
		/* translators: 1: courier 2: tracking number */
		echo esc_html( sprintf( __( 'Courier: %1$s · Tracking number: %2$s', 'nesavu-weaves' ), $courier ? $courier : '–', $awb ) );
		if ( $url ) {
			echo '<br><a href="' . esc_url( $url ) . '">' . esc_html__( 'Track your saree', 'nesavu-weaves' ) . '</a>';
		}
		echo '</p>';
	},
	20,
	3
);

/* ---------------------------------------------------------------------
 * Webhook (Shiprocket → Settings → API → Webhooks)
 * URL must not contain "shiprocket", "kartrocket", "sr" or "kr" – so the route is /meenatchi/v1/courier-update.
 * ------------------------------------------------------------------- */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'meenatchi/v1',
			'/courier-update',
			array(
				'methods'             => array( 'POST', 'GET' ),
				'callback'            => 'mh_sr_webhook',
				'permission_callback' => '__return_true', // Verified with the x-api-key token below.
			)
		);
	}
);

/**
 * Webhook handler.
 *
 * @param WP_REST_Request $request Request.
 * @return WP_REST_Response
 */
function mh_sr_webhook( WP_REST_Request $request ) {
	if ( 'GET' === $request->get_method() ) {
		return new WP_REST_Response( array( 'ok' => true ), 200 ); // Shiprocket "test" ping.
	}
	$token = (string) mh_sr( 'webhook_token' );
	if ( ! $token || ! hash_equals( $token, (string) $request->get_header( 'x-api-key' ) ) ) {
		return new WP_REST_Response( array( 'ok' => false, 'message' => 'invalid token' ), 401 );
	}
	$p = $request->get_json_params();
	if ( ! is_array( $p ) ) {
		$p = $request->get_body_params();
	}
	$awb   = isset( $p['awb'] ) ? sanitize_text_field( (string) $p['awb'] ) : '';
	$order = null;
	if ( $awb ) {
		$found = wc_get_orders(
			array(
				'limit'      => 1,
				'meta_key'   => '_mh_sr_awb', // phpcs:ignore WordPress.DB.SlowDBQuery
				'meta_value' => $awb, // phpcs:ignore WordPress.DB.SlowDBQuery
			)
		);
		$order = $found ? $found[0] : null;
	}
	if ( ! $order && ! empty( $p['order_id'] ) ) {
		$ref   = preg_replace( '/[^0-9]/', '', (string) $p['order_id'] );
		$order = $ref ? wc_get_order( (int) $ref ) : null;
	}
	if ( ! $order ) {
		return new WP_REST_Response( array( 'ok' => true, 'message' => 'order not found' ), 200 );
	}
	$status = isset( $p['current_status'] ) ? sanitize_text_field( (string) $p['current_status'] ) : ( isset( $p['shipment_status'] ) ? sanitize_text_field( (string) $p['shipment_status'] ) : '' );
	$prev   = (string) $order->get_meta( '_mh_sr_status' );
	$result = array(
		'awb'     => $awb,
		'courier' => isset( $p['courier_name'] ) ? sanitize_text_field( (string) $p['courier_name'] ) : '',
		'status'  => $status,
		'etd'     => isset( $p['etd'] ) ? sanitize_text_field( (string) $p['etd'] ) : '',
	);
	mh_sr_store_status( $order, $result );
	$order->update_meta_data( '_mh_sr_tracking_time', 0 ); // Force a fresh scan list on next view.
	if ( $status && strtoupper( $status ) !== strtoupper( $prev ) ) {
		/* translators: 1: status 2: awb */
		$order->add_order_note( sprintf( __( 'Shiprocket: %1$s (AWB %2$s)', 'nesavu-weaves' ), $status, $awb ? $awb : '–' ) );
	}
	$order->save();
	return new WP_REST_Response( array( 'ok' => true ), 200 );
}

/* ---------------------------------------------------------------------
 * Admin: order box (AWB / courier – also works with the Shiprocket channel)
 * ------------------------------------------------------------------- */

add_action(
	'add_meta_boxes',
	function () {
		foreach ( array( 'shop_order', 'woocommerce_page_wc-orders' ) as $screen ) {
			add_meta_box( 'mh-shiprocket', __( 'Courier & Tracking', 'nesavu-weaves' ), 'mh_sr_order_box', $screen, 'side', 'default' );
		}
	}
);

/**
 * Order meta box.
 *
 * @param WP_Post|WC_Order $post_or_order Post or order.
 */
function mh_sr_order_box( $post_or_order ) {
	$order = $post_or_order instanceof WC_Order ? $post_or_order : wc_get_order( $post_or_order->ID );
	if ( ! $order ) {
		return;
	}
	wp_nonce_field( 'mh_sr_box', 'mh_sr_box_nonce' );
	$fields = array(
		'_mh_sr_courier' => __( 'Courier', 'nesavu-weaves' ),
		'_mh_sr_awb'     => __( 'Tracking / AWB number', 'nesavu-weaves' ),
		'_mh_track_url'  => __( 'Tracking link (optional)', 'nesavu-weaves' ),
	);
	foreach ( $fields as $key => $label ) {
		printf(
			'<p><label for="%1$s" style="display:block;font-weight:600;margin-bottom:3px">%2$s</label><input type="%5$s" class="widefat" id="%1$s" name="%1$s" value="%3$s"%4$s></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( (string) $order->get_meta( $key ) ),
			'_mh_sr_courier' === $key ? ' list="mh-couriers" placeholder="' . esc_attr__( 'e.g. India Post (Speed Post)', 'nesavu-weaves' ) . '"' : ( '_mh_track_url' === $key ? ' placeholder="https://"' : '' ),
			'_mh_track_url' === $key ? 'url' : 'text'
		);
	}
	echo '<datalist id="mh-couriers">';
	foreach ( array( 'India Post (Speed Post)', 'ST Courier', 'DTDC', 'Professional Courier', 'Delhivery', 'Tirupati Courier', 'Franch Express', 'Trackon' ) as $c ) {
		echo '<option value="' . esc_attr( $c ) . '">';
	}
	echo '</datalist>';
	if ( ! mh_sr_ready() ) {
		$state = strtoupper( (string) $order->get_meta( '_mh_sr_status' ) );
		echo '<p><label for="_mh_ship_state" style="display:block;font-weight:600;margin-bottom:3px">' . esc_html__( 'Shipment status', 'nesavu-weaves' ) . '</label><select class="widefat" id="_mh_ship_state" name="_mh_ship_state">';
		foreach ( array( '' => __( 'Not shipped yet', 'nesavu-weaves' ), 'SHIPPED' => __( 'Shipped', 'nesavu-weaves' ), 'DELIVERED' => __( 'Delivered (completes the order)', 'nesavu-weaves' ) ) as $v => $l ) {
			echo '<option value="' . esc_attr( $v ) . '"' . selected( $state, $v, false ) . '>' . esc_html( $l ) . '</option>';
		}
		echo '</select></p>';
		echo '<p style="color:#646970;font-size:12px">' . esc_html__( 'Own courier: fill the courier and tracking number, choose "Shipped" and click Update. The customer gets an email with the tracking details and sees them in My Account → Orders.', 'nesavu-weaves' ) . '</p>';
	}
	$info = array(
		__( 'Status', 'nesavu-weaves' )            => $order->get_meta( '_mh_sr_status' ),
		__( 'Shiprocket order', 'nesavu-weaves' )  => $order->get_meta( '_mh_sr_order_id' ),
		__( 'Shipment ID', 'nesavu-weaves' )       => $order->get_meta( '_mh_sr_shipment_id' ),
	);
	echo '<p style="margin:0;color:#646970">';
	foreach ( $info as $label => $value ) {
		if ( $value ) {
			echo esc_html( $label ) . ': <strong>' . esc_html( $value ) . '</strong><br>';
		}
	}
	echo '</p>';
	$mh_url = mh_sr_track_url( $order );
	if ( $mh_url ) {
		echo '<p><a href="' . esc_url( $mh_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open tracking page', 'nesavu-weaves' ) . ' ↗</a></p>';
	}
	if ( mh_sr_ready() ) {
		echo '<p style="color:#646970;font-size:12px">' . esc_html__( 'Use "Order actions" (top right) → Send to Shiprocket / Refresh Shiprocket tracking.', 'nesavu-weaves' ) . '</p>';
	}
}

add_action(
	'woocommerce_process_shop_order_meta',
	function ( $order_id ) {
		if ( ! isset( $_POST['mh_sr_box_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['mh_sr_box_nonce'] ) ), 'mh_sr_box' ) ) {
			return;
		}
		$order = wc_get_order( $order_id );
		if ( ! $order ) {
			return;
		}
		$old_awb   = (string) $order->get_meta( '_mh_sr_awb' );
		$old_state = strtoupper( (string) $order->get_meta( '_mh_sr_status' ) );
		foreach ( array( '_mh_sr_awb', '_mh_sr_courier' ) as $key ) {
			if ( isset( $_POST[ $key ] ) ) {
				$order->update_meta_data( $key, sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) );
			}
		}
		if ( isset( $_POST['_mh_track_url'] ) ) {
			$order->update_meta_data( '_mh_track_url', esc_url_raw( wp_unslash( $_POST['_mh_track_url'] ) ) );
		}
		$awb = (string) $order->get_meta( '_mh_sr_awb' );
		if ( $old_awb !== $awb ) {
			$order->update_meta_data( '_mh_sr_tracking_time', 0 );
			$order->delete_meta_data( '_mh_sr_tracking' );
		}
		// Own courier (Shiprocket not connected): manual shipment status.
		if ( ! mh_sr_ready() && isset( $_POST['_mh_ship_state'] ) ) {
			$state = strtoupper( sanitize_key( wp_unslash( $_POST['_mh_ship_state'] ) ) );
			if ( '' === $state && $awb ) {
				$state = 'SHIPPED';
			}
			$order->update_meta_data( '_mh_sr_status', $state );
			if ( 'SHIPPED' === $state && 'SHIPPED' !== $old_state && $awb ) {
				$courier = (string) $order->get_meta( '_mh_sr_courier' );
				$url     = mh_sr_track_url( $order, $awb );
				/* translators: 1: courier 2: tracking number */
				$note = sprintf( __( 'Your saree has been shipped via %1$s. Tracking number: %2$s.', 'nesavu-weaves' ), $courier ? $courier : __( 'courier', 'nesavu-weaves' ), $awb );
				if ( $url ) {
					$note .= ' ' . __( 'Track it here:', 'nesavu-weaves' ) . ' ' . $url;
				}
				$order->add_order_note( $note, 1 ); // Emails the customer.
			}
			$order->save();
			if ( 'DELIVERED' === $state && $order->has_status( array( 'processing', 'on-hold' ) ) ) {
				$order->update_status( 'completed', __( 'Marked as delivered.', 'nesavu-weaves' ) );
			}
			return;
		}
		$order->save();
	},
	50
);

/* ---------------------------------------------------------------------
 * Settings page: WooCommerce → Shiprocket
 * ------------------------------------------------------------------- */

add_action(
	'admin_menu',
	function () {
		add_submenu_page( 'woocommerce', __( 'Shiprocket', 'nesavu-weaves' ), __( 'Shiprocket', 'nesavu-weaves' ), 'manage_woocommerce', 'mh-shiprocket', 'mh_sr_settings_page' );
	},
	60
);

add_action(
	'admin_post_mh_sr_save',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		check_admin_referer( 'mh_sr_save' );
		$in   = isset( $_POST['mh_sr'] ) ? (array) wp_unslash( $_POST['mh_sr'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$old  = mh_sr();
		$opts = array();
		foreach ( array( 'email', 'pickup_location', 'preferred' ) as $k ) {
			$opts[ $k ] = isset( $in[ $k ] ) ? sanitize_text_field( $in[ $k ] ) : '';
		}
		$opts['fallback'] = isset( $in['fallback'] ) && 'none' === $in['fallback'] ? 'none' : 'recommended';
		$opts['email']          = sanitize_email( $opts['email'] );
		$opts['pickup_pincode'] = isset( $in['pickup_pincode'] ) ? preg_replace( '/\D/', '', $in['pickup_pincode'] ) : '';
		foreach ( array( 'weight', 'length', 'breadth', 'height' ) as $k ) {
			$opts[ $k ] = isset( $in[ $k ] ) ? (string) max( 0, (float) $in[ $k ] ) : $old[ $k ];
		}
		foreach ( array( 'enabled', 'auto_push', 'pincode_live', 'show_courier', 'auto_complete', 'auto_awb', 'auto_pickup' ) as $k ) {
			$opts[ $k ] = ! empty( $in[ $k ] ) ? 'yes' : '';
		}
		// Keep the saved password when the field is left blank.
		$opts['password']      = ! empty( $in['password'] ) ? (string) $in['password'] : $old['password'];
		$opts['webhook_token'] = $old['webhook_token'] ? $old['webhook_token'] : wp_generate_password( 32, false );
		if ( ! empty( $_POST['regen_token'] ) ) {
			$opts['webhook_token'] = wp_generate_password( 32, false );
		}
		update_option( 'mh_shiprocket', $opts, false );
		delete_transient( 'mh_sr_token' );

		$notice = 'saved';
		if ( ! empty( $_POST['test'] ) && $opts['email'] && $opts['password'] ) {
			$token  = mh_sr_token( true );
			$notice = is_wp_error( $token ) ? 'fail:' . $token->get_error_message() : 'ok';
		}
		set_transient( 'mh_sr_notice', $notice, 60 );
		wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'admin.php?page=mh-shiprocket' ) );
		exit;
	}
);

/**
 * Render settings page.
 */
function mh_sr_settings_page() {
	$o = mh_sr();
	if ( ! $o['webhook_token'] ) {
		$o['webhook_token'] = wp_generate_password( 32, false );
		update_option( 'mh_shiprocket', $o, false );
	}
	$notice = get_transient( 'mh_sr_notice' );
	delete_transient( 'mh_sr_notice' );
	$check = function ( $key, $label, $help = '' ) use ( $o ) {
		printf(
			'<label style="display:block;margin:6px 0"><input type="checkbox" name="mh_sr[%1$s]" value="1" %2$s> %3$s</label>%4$s',
			esc_attr( $key ),
			checked( 'yes', $o[ $key ], false ),
			esc_html( $label ),
			$help ? '<p class="description" style="margin:0 0 8px 24px">' . esc_html( $help ) . '</p>' : ''
		);
	};
	$text = function ( $key, $label, $type = 'text', $help = '', $placeholder = '' ) use ( $o ) {
		$value = 'password' === $type ? '' : $o[ $key ];
		printf(
			'<tr><th scope="row"><label for="mh_sr_%1$s">%2$s</label></th><td><input type="%3$s" id="mh_sr_%1$s" name="mh_sr[%1$s]" value="%4$s" class="regular-text" placeholder="%6$s" autocomplete="off">%5$s</td></tr>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( $type ),
			esc_attr( $value ),
			$help ? '<p class="description">' . wp_kses_post( $help ) . '</p>' : '',
			esc_attr( $placeholder )
		);
	};
	$webhook = rest_url( 'meenatchi/v1/courier-update' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Shiprocket – Nesavu Weaves', 'nesavu-weaves' ); ?></h1>
		<?php if ( 'ok' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Connected to Shiprocket successfully.', 'nesavu-weaves' ); ?></p></div>
		<?php elseif ( $notice && 0 === strpos( $notice, 'fail:' ) ) : ?>
			<div class="notice notice-error"><p><?php echo esc_html( substr( $notice, 5 ) ); ?></p></div>
		<?php elseif ( 'saved' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Settings saved.', 'nesavu-weaves' ); ?></p></div>
		<?php endif; ?>

		<div style="background:#fff;border:1px solid #dcdcde;border-left:4px solid #6b1124;padding:12px 16px;margin:16px 0;max-width:900px">
			<p style="margin:0 0 6px"><strong><?php esc_html_e( 'One-time setup in Shiprocket:', 'nesavu-weaves' ); ?></strong></p>
			<ol style="margin:0 0 0 18px">
				<li><?php esc_html_e( 'Settings → Pickup Addresses: add your shop address (note its nickname, e.g. "Primary").', 'nesavu-weaves' ); ?></li>
				<li><?php esc_html_e( 'Settings → API → Configure → Create an API User (use a different email from your main login). Paste that email and password below.', 'nesavu-weaves' ); ?></li>
				<li><?php esc_html_e( 'Settings → API → Webhooks: paste the Webhook URL and token shown below, then enable tracking webhooks.', 'nesavu-weaves' ); ?></li>
			</ol>
		</div>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="mh_sr_save">
			<?php wp_nonce_field( 'mh_sr_save' ); ?>
			<h2><?php esc_html_e( 'Connection', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Enable', 'nesavu-weaves' ); ?></th><td><?php $check( 'enabled', __( 'Use Shiprocket on this store', 'nesavu-weaves' ) ); ?></td></tr>
				<?php
				$text( 'email', __( 'API user email', 'nesavu-weaves' ), 'email' );
				$text( 'password', __( 'API user password', 'nesavu-weaves' ), 'password', $o['password'] ? __( 'Saved – leave blank to keep it.', 'nesavu-weaves' ) : '' );
				$text( 'pickup_location', __( 'Pickup location nickname', 'nesavu-weaves' ), 'text', __( 'Exactly as in Shiprocket → Settings → Pickup Addresses.', 'nesavu-weaves' ) );
				$text( 'pickup_pincode', __( 'Pickup PIN code', 'nesavu-weaves' ), 'text', __( 'Used for the delivery-date check on product pages.', 'nesavu-weaves' ), '631502' );
				?>
			</table>

			<h2><?php esc_html_e( 'Features', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Product page', 'nesavu-weaves' ); ?></th><td>
					<?php
					$check( 'pincode_live', __( 'Live PIN code check (courier serviceability, delivery date, COD availability)', 'nesavu-weaves' ) );
					$check( 'show_courier', __( 'Show the courier name in the delivery message', 'nesavu-weaves' ) );
					?>
				</td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Orders', 'nesavu-weaves' ); ?></th><td>
					<?php
					$check( 'auto_push', __( 'Push orders to Shiprocket automatically when they become "Processing"', 'nesavu-weaves' ), __( 'Leave OFF if you connected the store via the Shiprocket WooCommerce channel (it imports orders itself).', 'nesavu-weaves' ) );
					$check( 'auto_complete', __( 'Mark orders "Completed" when Shiprocket reports Delivered', 'nesavu-weaves' ) );
					?>
				</td></tr>
			</table>

			<h2><?php esc_html_e( 'Courier (Shadowfax)', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php $text( 'preferred', __( 'Preferred courier', 'nesavu-weaves' ), 'text', __( 'Matched against the courier names in your Shiprocket account, e.g. <code>Shadowfax</code>. You can list backups in order: <code>Shadowfax, Delhivery, Xpressbees</code>. Shadowfax must be active in Shiprocket → Settings → Courier Priority / Couriers.', 'nesavu-weaves' ), 'Shadowfax' ); ?>
				<tr><th scope="row"><?php esc_html_e( 'If not available', 'nesavu-weaves' ); ?></th><td>
					<label style="display:block;margin:6px 0"><input type="radio" name="mh_sr[fallback]" value="recommended" <?php checked( 'none' !== $o['fallback'] ); ?>> <?php esc_html_e( 'Use Shiprocket’s recommended courier', 'nesavu-weaves' ); ?></label>
					<label style="display:block;margin:6px 0"><input type="radio" name="mh_sr[fallback]" value="none" <?php checked( 'none', $o['fallback'] ); ?>> <?php esc_html_e( 'Do nothing – I will assign the courier manually', 'nesavu-weaves' ); ?></label>
				</td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Automation', 'nesavu-weaves' ); ?></th><td>
					<?php
					$check( 'auto_awb', __( 'Assign the courier + AWB automatically after the order is sent to Shiprocket', 'nesavu-weaves' ), __( 'Uses your Shiprocket wallet balance. Needs "Push orders automatically" ON, or use "Send to Shiprocket" / "Assign courier & AWB" in Order actions.', 'nesavu-weaves' ) );
					$check( 'auto_pickup', __( 'Also request pickup automatically after the AWB is assigned', 'nesavu-weaves' ) );
					?>
				</td></tr>
			</table>

			<h2><?php esc_html_e( 'Default parcel (used when products have no weight)', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<?php
				$text( 'weight', __( 'Weight (kg)', 'nesavu-weaves' ), 'number' );
				$text( 'length', __( 'Length (cm)', 'nesavu-weaves' ), 'number' );
				$text( 'breadth', __( 'Breadth (cm)', 'nesavu-weaves' ), 'number' );
				$text( 'height', __( 'Height (cm)', 'nesavu-weaves' ), 'number' );
				?>
			</table>

			<h2><?php esc_html_e( 'Tracking webhook', 'nesavu-weaves' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr><th scope="row"><?php esc_html_e( 'Webhook URL', 'nesavu-weaves' ); ?></th><td><input type="text" class="large-text code" readonly value="<?php echo esc_attr( $webhook ); ?>" onclick="this.select()"><p class="description"><?php esc_html_e( 'Your site must be live on HTTPS for Shiprocket to reach it.', 'nesavu-weaves' ); ?></p></td></tr>
				<tr><th scope="row"><?php esc_html_e( 'Security token (x-api-key)', 'nesavu-weaves' ); ?></th><td><input type="text" class="regular-text code" readonly value="<?php echo esc_attr( $o['webhook_token'] ); ?>" onclick="this.select()"> <label><input type="checkbox" name="regen_token" value="1"> <?php esc_html_e( 'Generate a new token', 'nesavu-weaves' ); ?></label></td></tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Save settings', 'nesavu-weaves' ); ?></button>
				<button type="submit" name="test" value="1" class="button"><?php esc_html_e( 'Save & test connection', 'nesavu-weaves' ); ?></button>
			</p>
		</form>
		<p class="description"><?php esc_html_e( 'Errors are logged in WooCommerce → Status → Logs (source: meenatchi-shiprocket).', 'nesavu-weaves' ); ?></p>
	</div>
	<?php
}
