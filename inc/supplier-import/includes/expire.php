<?php
/**
 * Keeps the shop fresh: once a day
 *  - removes the "New Arrival" badge after N days,
 *  - hides (draft) imported sarees that did not sell after N days,
 *  - optionally deletes them with their photos after N more days (off by default).
 *
 * Only products created by this plugin are touched. Never touched:
 *  - products that have sold (total_sales > 0),
 *  - products with "Keep on website" ticked,
 *  - products you published again after they were hidden.
 *
 * @package Nesavu_Supplier_Import
 */

defined( 'ABSPATH' ) || exit;

const NWS_EXPIRE_BATCH = 200;

// Make sure the daily job exists (also after updating by zip upload, which skips activation).
add_action(
	'init',
	function () {
		if ( ! wp_next_scheduled( 'nws_expire' ) ) {
			wp_schedule_event( time() + 10 * MINUTE_IN_SECONDS, 'daily', 'nws_expire' );
		}
		if ( ! wp_next_scheduled( 'nws_cleanup' ) ) {
			wp_schedule_event( time() + HOUR_IN_SECONDS, 'daily', 'nws_cleanup' );
		}
	}
);
add_action( 'nws_expire', 'nws_run_expire' );

/**
 * Imported products older than N days, matching extra conditions.
 *
 * @param int    $days     Age in days.
 * @param array  $statuses Post statuses.
 * @param array  $meta     Extra meta_query clauses.
 * @param string $fields   'ids'.
 * @return int[]
 */
function nws_expire_query( $days, $statuses, $meta = array() ) {
	$before = gmdate( 'Y-m-d H:i:s', time() + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) - $days * DAY_IN_SECONDS );
	return get_posts(
		array(
			'post_type'        => 'product',
			'post_status'      => $statuses,
			'posts_per_page'   => NWS_EXPIRE_BATCH,
			'fields'           => 'ids',
			'suppress_filters' => true,
			'meta_query'       => array_merge( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'relation' => 'AND',
					array(
						'key'     => '_nws_imported',
						'value'   => $before,
						'compare' => '<',
						'type'    => 'CHAR', // Same Y-m-d H:i:s format, so text order = date order (works on MySQL and SQLite).
					),
					array(
						'relation' => 'OR',
						array(
							'key'     => 'total_sales',
							'compare' => 'NOT EXISTS',
						),
						array(
							'key'     => 'total_sales',
							'value'   => 0,
							'compare' => '<=',
							'type'    => 'NUMERIC',
						),
					),
					array(
						'key'     => '_nws_keep',
						'compare' => 'NOT EXISTS',
					),
				),
				$meta
			),
		)
	);
}

/**
 * Has this product ever been ordered (any order status)? Extra safety on top of total_sales.
 *
 * @param int $product_id Product.
 * @return bool
 */
function nws_product_has_orders( $product_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'woocommerce_order_itemmeta';
	return (bool) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare( "SELECT 1 FROM {$table} WHERE meta_key = '_product_id' AND meta_value = %d LIMIT 1", $product_id ) // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	);
}

/**
 * What the next run would do (for the Settings page).
 *
 * @return array { badge, hide, delete } counts (capped at the batch size).
 */
function nws_expire_preview() {
	$s   = nws_settings();
	$out = array(
		'badge'  => 0,
		'hide'   => 0,
		'delete' => 0,
	);
	if ( $s['badge_days'] && $s['badge'] ) {
		$out['badge'] = count( nws_badge_query( $s ) );
	}
	if ( $s['hide_days'] ) {
		$out['hide'] = count( nws_expire_query( $s['hide_days'], array( 'publish' ), array( array( 'key' => '_nws_hidden', 'compare' => 'NOT EXISTS' ) ) ) );
	}
	if ( $s['delete_days'] ) {
		$out['delete'] = count( nws_delete_candidates( $s ) );
	}
	return $out;
}

/**
 * Products still showing the import badge after N days.
 *
 * @param array $s Settings.
 * @return int[]
 */
function nws_badge_query( $s ) {
	$before = gmdate( 'Y-m-d H:i:s', time() + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) - $s['badge_days'] * DAY_IN_SECONDS );
	return get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'posts_per_page' => NWS_EXPIRE_BATCH,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'key'     => '_nws_imported',
					'value'   => $before,
					'compare' => '<',
					'type'    => 'CHAR', // Same Y-m-d H:i:s format, so text order = date order (works on MySQL and SQLite).
				),
				array(
					'key'   => '_mh_badge',
					'value' => $s['badge'],
				),
			),
		)
	);
}

/**
 * Products to delete: hidden by this plugin (or never published) and old enough.
 *
 * @param array $s Settings.
 * @return int[]
 */
function nws_delete_candidates( $s ) {
	return nws_expire_query( $s['delete_days'], array( 'draft', 'pending', 'private' ) );
}

/**
 * The daily job.
 *
 * @return array Log { badge, hidden, deleted, photos }.
 */
function nws_run_expire() {
	$s   = nws_settings();
	$log = array(
		'badge'   => 0,
		'hidden'  => 0,
		'deleted' => 0,
		'photos'  => 0,
	);
	if ( ! class_exists( 'WooCommerce' ) ) {
		return $log;
	}

	// 1. Badge.
	if ( $s['badge_days'] && $s['badge'] ) {
		foreach ( nws_badge_query( $s ) as $id ) {
			delete_post_meta( $id, '_mh_badge' );
			delete_post_meta( $id, '_mh_badge_style' );
			$log['badge']++;
		}
	}

	// 2. Hide unsold imports. A product you publish again after this keeps its "_nws_hidden" mark and is left alone.
	if ( $s['hide_days'] ) {
		$ids = nws_expire_query( $s['hide_days'], array( 'publish' ), array( array( 'key' => '_nws_hidden', 'compare' => 'NOT EXISTS' ) ) );
		foreach ( $ids as $id ) {
			if ( nws_product_has_orders( $id ) ) {
				update_post_meta( $id, '_nws_keep', 1 );
				continue;
			}
			wp_update_post(
				array(
					'ID'          => $id,
					'post_status' => 'draft',
				)
			);
			update_post_meta( $id, '_nws_hidden', current_time( 'mysql' ) );
			$log['hidden']++;
		}
	}

	// 3. Delete (off unless you set the days).
	if ( $s['delete_days'] ) {
		// A saree stays hidden for at least (delete days − hide days) before it is deleted (10 → 15 = 5 days to rescue it).
		$gap   = max( 1, (int) $s['delete_days'] - (int) $s['hide_days'] );
		$grace = gmdate( 'Y-m-d H:i:s', time() + (int) ( get_option( 'gmt_offset' ) * HOUR_IN_SECONDS ) - $gap * DAY_IN_SECONDS );
		foreach ( nws_delete_candidates( $s ) as $id ) {
			$hidden = get_post_meta( $id, '_nws_hidden', true );
			if ( $hidden && $hidden > $grace ) {
				continue;
			}
			if ( nws_product_has_orders( $id ) ) {
				update_post_meta( $id, '_nws_keep', 1 );
				continue;
			}
			$product = wc_get_product( $id );
			if ( ! $product ) {
				continue;
			}
			$photos = array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) );
			$product->delete( true );
			foreach ( $photos as $att ) {
				// Only photos this plugin uploaded, and only if no other product uses them.
				if ( get_post_meta( $att, '_nws_import', true ) && ! nws_attachment_in_use( $att ) ) {
					wp_delete_attachment( $att, true );
					$log['photos']++;
				}
			}
			$log['deleted']++;
		}
	}

	update_option(
		'nws_expire_last',
		array(
			'time' => current_time( 'mysql' ),
			'log'  => $log,
		),
		false
	);
	return $log;
}

/**
 * Is an image still used by any product (featured or gallery)?
 *
 * @param int $att Attachment id.
 * @return bool
 */
function nws_attachment_in_use( $att ) {
	global $wpdb;
	$att = (int) $att;
	return (bool) $wpdb->get_var( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$wpdb->prepare(
			"SELECT 1 FROM {$wpdb->postmeta} WHERE ( meta_key = '_thumbnail_id' AND meta_value = %d ) OR ( meta_key = '_product_image_gallery' AND FIND_IN_SET( %d, meta_value ) ) LIMIT 1",
			$att,
			$att
		)
	);
}

// "Run now" button on the Settings tab.
add_action(
	'admin_post_nws_expire_now',
	function () {
		if ( ! current_user_can( 'manage_woocommerce' ) || ! check_admin_referer( 'nws_expire_now' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-supplier-import' ) );
		}
		nws_run_expire();
		wp_safe_redirect( add_query_arg( array( 'tab' => 'settings', 'expired' => 1 ), admin_url( 'edit.php?post_type=product&page=nws-import' ) ) );
		exit;
	}
);
