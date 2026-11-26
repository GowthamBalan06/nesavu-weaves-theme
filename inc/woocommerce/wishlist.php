<?php
/**
 * Built-in wishlist (no plugin needed).
 *
 * - Guests: stored in a cookie. Logged-in customers: stored in user meta (cookie is merged on login).
 * - The wishlist page is any page containing the [mh_wishlist] shortcode
 *   (the theme creates "Wishlist" automatically on activation).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

const MH_WISHLIST_COOKIE = 'mh_wishlist';
const MH_WISHLIST_META   = '_mh_wishlist';

/**
 * Current wishlist product IDs.
 *
 * @return int[]
 */
function mh_wishlist_ids() {
	static $cache = null;
	if ( null !== $cache && ! did_action( 'mh_wishlist_changed' ) ) {
		return $cache;
	}
	$ids = array();
	if ( is_user_logged_in() ) {
		$ids = (array) get_user_meta( get_current_user_id(), MH_WISHLIST_META, true );
	} elseif ( isset( $_COOKIE[ MH_WISHLIST_COOKIE ] ) ) {
		$ids = explode( ',', sanitize_text_field( wp_unslash( $_COOKIE[ MH_WISHLIST_COOKIE ] ) ) );
	}
	$ids   = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	// Drop products that were deleted or unpublished.
	$ids   = array_values(
		array_filter(
			$ids,
			function ( $id ) {
				return 'product' === get_post_type( $id ) && 'publish' === get_post_status( $id );
			}
		)
	);
	$cache = $ids;
	return $ids;
}

/**
 * Save wishlist IDs.
 *
 * @param int[] $ids IDs.
 */
function mh_wishlist_save( $ids ) {
	$ids = array_values( array_unique( array_filter( array_map( 'absint', $ids ) ) ) );
	$ids = array_slice( $ids, 0, 100 );
	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), MH_WISHLIST_META, $ids );
	} else {
		$value = implode( ',', $ids );
		setcookie( MH_WISHLIST_COOKIE, $value, time() + YEAR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), false );
		$_COOKIE[ MH_WISHLIST_COOKIE ] = $value;
	}
	do_action( 'mh_wishlist_changed', $ids );
}

/**
 * Toggle a product.
 *
 * @param int $product_id Product.
 * @return bool True when added.
 */
function mh_wishlist_toggle( $product_id ) {
	$ids = mh_wishlist_ids();
	if ( in_array( $product_id, $ids, true ) ) {
		$ids   = array_diff( $ids, array( $product_id ) );
		$added = false;
	} else {
		array_unshift( $ids, $product_id );
		$added = true;
	}
	mh_wishlist_save( $ids );
	return $added;
}

/**
 * Count of products in the wishlist.
 *
 * @return int
 */
function mh_wishlist_count() {
	return count( mh_wishlist_ids() );
}

/**
 * Wishlist page ID.
 *
 * @return int
 */
function mh_wishlist_page_id() {
	$id = (int) get_option( 'mh_wishlist_page_id' );
	if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
		return $id;
	}
	return 0;
}

/**
 * Wishlist URL.
 *
 * @return string
 */
function mh_wishlist_url() {
	$id = mh_wishlist_page_id();
	return $id ? get_permalink( $id ) : home_url( '/wishlist/' );
}

/**
 * Is the current page the wishlist?
 *
 * @return bool
 */
function mh_is_wishlist_page() {
	$id = mh_wishlist_page_id();
	return $id && is_page( $id );
}

/**
 * Create the wishlist page if needed.
 *
 * @return int Page ID.
 */
function mh_wishlist_create_page() {
	$id = mh_wishlist_page_id();
	if ( $id ) {
		return $id;
	}
	$existing = get_page_by_path( 'wishlist' );
	if ( $existing ) {
		$id = $existing->ID;
		if ( false === strpos( $existing->post_content, '[mh_wishlist' ) ) {
			wp_update_post(
				array(
					'ID'           => $id,
					'post_content' => '<!-- wp:shortcode -->[mh_wishlist]<!-- /wp:shortcode -->',
				)
			);
		}
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => __( 'Wishlist', 'nesavu-weaves' ),
				'post_name'    => 'wishlist',
				'post_content' => '<!-- wp:shortcode -->[mh_wishlist]<!-- /wp:shortcode -->',
			)
		);
	}
	update_option( 'mh_wishlist_page_id', (int) $id );
	return (int) $id;
}
add_action( 'after_switch_theme', 'mh_wishlist_create_page' );

/**
 * Merge guest wishlist into the account on login.
 */
add_action(
	'wp_login',
	function ( $login, $user ) {
		if ( empty( $_COOKIE[ MH_WISHLIST_COOKIE ] ) ) {
			return;
		}
		$guest = array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_COOKIE[ MH_WISHLIST_COOKIE ] ) ) ) );
		$saved = (array) get_user_meta( $user->ID, MH_WISHLIST_META, true );
		update_user_meta( $user->ID, MH_WISHLIST_META, array_values( array_unique( array_filter( array_merge( $guest, array_map( 'absint', $saved ) ) ) ) ) );
		setcookie( MH_WISHLIST_COOKIE, '', time() - HOUR_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN );
	},
	10,
	2
);

/**
 * Bulk actions on the wishlist page: add all in-stock to bag, clear wishlist.
 */
add_action(
	'wp_loaded',
	function () {
		if ( empty( $_POST['mh_wishlist_action'] ) || empty( $_POST['mh_wishlist_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['mh_wishlist_nonce'] ) ), 'mh_wishlist_bulk' ) ) {
			return;
		}
		if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
			return;
		}
		$action = sanitize_key( wp_unslash( $_POST['mh_wishlist_action'] ) );
		if ( 'clear' === $action ) {
			mh_wishlist_save( array() );
			wc_add_notice( __( 'Your wishlist has been cleared.', 'nesavu-weaves' ) );
		} elseif ( 'add_all' === $action ) {
			$ids   = ! empty( $_POST['mh_ids'] ) ? array_map( 'absint', explode( ',', sanitize_text_field( wp_unslash( $_POST['mh_ids'] ) ) ) ) : mh_wishlist_ids();
			$added = 0;
			foreach ( $ids as $id ) {
				$p = wc_get_product( $id );
				if ( $p && $p->is_type( 'simple' ) && $p->is_purchasable() && $p->is_in_stock() && WC()->cart->add_to_cart( $id, 1 ) ) {
					++$added;
				}
			}
			if ( $added ) {
				/* translators: %d: count */
				wc_add_notice( sprintf( _n( '%d saree added to your bag.', '%d sarees added to your bag.', $added, 'nesavu-weaves' ), $added ) . ' <a class="mh-link" href="' . esc_url( wc_get_cart_url() ) . '">' . esc_html__( 'View bag', 'nesavu-weaves' ) . '</a>' );
			}
		}
		wp_safe_redirect( remove_query_arg( 'added' ) );
		exit;
	},
	30
);

add_shortcode( 'mh_wishlist', 'mh_wishlist_shortcode' );
/**
 * [mh_wishlist] – render the wishlist table.
 *
 * @return string
 */
function mh_wishlist_shortcode() {
	ob_start();
	get_template_part( 'template-parts/wishlist' );
	return ob_get_clean();
}

/**
 * Wishlist pages should never be cached.
 */
add_action(
	'template_redirect',
	function () {
		if ( mh_is_wishlist_page() ) {
			nocache_headers();
			if ( ! defined( 'DONOTCACHEPAGE' ) ) {
				define( 'DONOTCACHEPAGE', true );
			}
		}
	}
);
