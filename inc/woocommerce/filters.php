<?php
/**
 * Shop sidebar filters: categories, price range, attributes (incl. colour swatches), availability.
 *
 * Uses WooCommerce's own query parameters (min_price, max_price, filter_{attribute}),
 * so no filter plugin is required. Adds `stock=instock,onbackorder` for availability.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Multiple values inside one attribute = OR (e.g. Silk OR Cotton).
 */
add_filter(
	'woocommerce_layered_nav_default_query_type',
	function () {
		return 'or';
	}
);

add_action( 'woocommerce_product_query', 'mh_filter_stock_query' );
/**
 * Availability filter.
 *
 * @param WP_Query $q Query.
 */
function mh_filter_stock_query( $q ) {
	$stock = mh_get_stock_filter();
	if ( ! $stock ) {
		return;
	}
	$meta   = (array) $q->get( 'meta_query' );
	$meta[] = array(
		'key'     => '_stock_status',
		'value'   => $stock,
		'compare' => 'IN',
	);
	$q->set( 'meta_query', $meta );
}

/**
 * Selected stock statuses.
 *
 * @return string[]
 */
function mh_get_stock_filter() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( empty( $_GET['stock'] ) || ! is_string( $_GET['stock'] ) ) {
		return array();
	}
	$allowed = array( 'instock', 'onbackorder', 'outofstock' );
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	return array_values( array_intersect( $allowed, explode( ',', sanitize_text_field( wp_unslash( $_GET['stock'] ) ) ) ) );
}

/**
 * Base URL of the current archive (no filters, no page).
 *
 * @return string
 */
function mh_archive_base_url() {
	if ( is_product_taxonomy() ) {
		$link = get_term_link( get_queried_object() );
		return is_wp_error( $link ) ? wc_get_page_permalink( 'shop' ) : $link;
	}
	if ( is_search() ) {
		return add_query_arg(
			array(
				's'         => get_search_query(),
				'post_type' => 'product',
			),
			home_url( '/' )
		);
	}
	return wc_get_page_permalink( 'shop' );
}

/**
 * Current filter query args to carry across links.
 *
 * @return array
 */
function mh_current_filter_args() {
	$args = array();
	// phpcs:disable WordPress.Security.NonceVerification.Recommended
	foreach ( $_GET as $key => $value ) {
		if ( ! is_string( $value ) ) {
			continue;
		}
		if ( in_array( $key, array( 'min_price', 'max_price', 'stock', 'orderby' ), true ) || 0 === strpos( $key, 'filter_' ) || 0 === strpos( $key, 'query_type_' ) ) {
			$args[ $key ] = sanitize_text_field( wp_unslash( $value ) );
		}
	}
	// phpcs:enable
	return $args;
}

/**
 * Min/max price bounds for the current archive (cached).
 *
 * @return array [min, max]
 */
function mh_price_bounds() {
	global $wpdb;
	$term_ids = array();
	if ( is_product_taxonomy() ) {
		$term       = get_queried_object();
		$term_ids   = get_term_children( $term->term_id, $term->taxonomy );
		$term_ids   = is_wp_error( $term_ids ) ? array() : $term_ids;
		$term_ids[] = $term->term_id;
	}
	$key    = 'mh_price_bounds_' . md5( implode( ',', $term_ids ) . get_option( 'mh_price_bounds_version', 1 ) );
	$bounds = get_transient( $key );
	if ( false !== $bounds ) {
		return $bounds;
	}
	$lookup = $wpdb->prefix . 'wc_product_meta_lookup';
	if ( $term_ids ) {
		$ids = implode( ',', array_map( 'absint', $term_ids ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$row = $wpdb->get_row( "SELECT MIN(l.min_price) AS mn, MAX(l.max_price) AS mx FROM {$lookup} l INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = l.product_id INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.term_id IN ({$ids}) AND l.min_price > 0" );
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$row = $wpdb->get_row( "SELECT MIN(min_price) AS mn, MAX(max_price) AS mx FROM {$lookup} WHERE min_price > 0" );
	}
	$min    = $row && $row->mn ? floor( (float) $row->mn / 100 ) * 100 : 0;
	$max    = $row && $row->mx ? ceil( (float) $row->mx / 100 ) * 100 : 0;
	$bounds = array( (float) $min, (float) $max );
	set_transient( $key, $bounds, 12 * HOUR_IN_SECONDS );
	return $bounds;
}
add_action(
	'save_post_product',
	function () {
		update_option( 'mh_price_bounds_version', time(), false );
	}
);

/**
 * Attribute taxonomies that have products.
 *
 * @return array [ taxonomy => [label, terms, is_color] ]
 */
function mh_filter_attributes() {
	$out = array();
	foreach ( wc_get_attribute_taxonomies() as $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $attribute->attribute_name );
		if ( ! taxonomy_exists( $taxonomy ) ) {
			continue;
		}
		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => true,
			)
		);
		if ( is_wp_error( $terms ) || ! $terms ) {
			continue;
		}
		// On a category page: only options that exist in this category, with this category's counts.
		$counts = mh_filter_counts_in_archive( $taxonomy );
		if ( null !== $counts ) {
			$param    = 'filter_' . $attribute->attribute_name;
			$selected = isset( $_GET[ $param ] ) ? array_map( 'sanitize_title', explode( ',', wc_clean( wp_unslash( $_GET[ $param ] ) ) ) ) : array(); // phpcs:ignore WordPress.Security.NonceVerification
			$kept     = array();
			foreach ( $terms as $term ) {
				if ( isset( $counts[ $term->term_id ] ) || in_array( $term->slug, $selected, true ) ) {
					$term        = clone $term;
					$term->count = isset( $counts[ $term->term_id ] ) ? (int) $counts[ $term->term_id ] : 0;
					$kept[]      = $term;
				}
			}
			$terms = $kept;
			if ( ! $terms ) {
				continue;
			}
		}
		$out[ $taxonomy ] = array(
			'name'     => $attribute->attribute_name,
			'label'    => $attribute->attribute_label,
			'terms'    => $terms,
			'is_color' => mh_is_colour_taxonomy( $taxonomy ),
		);
	}
	return apply_filters( 'mh_filter_attributes', $out );
}

/**
 * Product counts per attribute term inside the current product category (and its sub-categories).
 *
 * @param string $taxonomy Attribute taxonomy (pa_*).
 * @return array|null term_id => count, or null when not on a category page.
 */
function mh_filter_counts_in_archive( $taxonomy ) {
	global $wpdb;
	if ( ! is_product_taxonomy() ) {
		return null;
	}
	$term = get_queried_object();
	if ( ! $term || empty( $term->term_id ) ) {
		return null;
	}
	$ids   = get_term_children( $term->term_id, $term->taxonomy );
	$ids   = is_wp_error( $ids ) ? array() : $ids;
	$ids[] = (int) $term->term_id;
	$ver   = class_exists( 'WC_Cache_Helper' ) ? WC_Cache_Helper::get_transient_version( 'product' ) : '1';
	$key   = 'mh_fc_' . md5( $taxonomy . '|' . implode( ',', $ids ) . '|' . $ver . '|' . get_option( 'mh_price_bounds_version', 1 ) );
	$rows  = get_transient( $key );
	if ( false === $rows ) {
		$in   = implode( ',', array_map( 'absint', $ids ) );
		$tax  = esc_sql( $term->taxonomy );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
		$res  = $wpdb->get_results( $wpdb->prepare( "SELECT tta.term_id AS id, COUNT(DISTINCT p.ID) AS c FROM {$wpdb->posts} p INNER JOIN {$wpdb->term_relationships} trc ON trc.object_id = p.ID INNER JOIN {$wpdb->term_taxonomy} ttc ON ttc.term_taxonomy_id = trc.term_taxonomy_id AND ttc.taxonomy = '{$tax}' AND ttc.term_id IN ({$in}) INNER JOIN {$wpdb->term_relationships} tra ON tra.object_id = p.ID INNER JOIN {$wpdb->term_taxonomy} tta ON tta.term_taxonomy_id = tra.term_taxonomy_id AND tta.taxonomy = %s WHERE p.post_type = 'product' AND p.post_status = 'publish' GROUP BY tta.term_id", $taxonomy ) );
		$rows = array();
		foreach ( (array) $res as $r ) {
			$rows[ (int) $r->id ] = (int) $r->c;
		}
		set_transient( $key, $rows, 6 * HOUR_IN_SECONDS );
	}
	return $rows;
}

/**
 * Count products in the current archive by stock status (cached).
 *
 * @param string $status Stock status.
 * @return int
 */
function mh_stock_count( $status ) {
	global $wpdb;
	$term_ids = array();
	if ( is_product_taxonomy() ) {
		$term       = get_queried_object();
		$term_ids   = get_term_children( $term->term_id, $term->taxonomy );
		$term_ids   = is_wp_error( $term_ids ) ? array() : $term_ids;
		$term_ids[] = $term->term_id;
	}
	$key   = 'mh_stock_' . $status . '_' . md5( implode( ',', $term_ids ) . get_option( 'mh_price_bounds_version', 1 ) );
	$count = get_transient( $key );
	if ( false !== $count ) {
		return (int) $count;
	}
	$lookup = $wpdb->prefix . 'wc_product_meta_lookup';
	if ( $term_ids ) {
		$ids = implode( ',', array_map( 'absint', $term_ids ) );
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(DISTINCT l.product_id) FROM {$lookup} l INNER JOIN {$wpdb->posts} p ON p.ID = l.product_id AND p.post_status = 'publish' AND p.post_type = 'product' INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = l.product_id INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.term_id IN ({$ids}) AND l.stock_status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	} else {
		// phpcs:ignore WordPress.DB.DirectDatabaseQuery
		$count = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$lookup} l INNER JOIN {$wpdb->posts} p ON p.ID = l.product_id AND p.post_status = 'publish' AND p.post_type = 'product' WHERE l.stock_status = %s", $status ) ); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	}
	set_transient( $key, (int) $count, 12 * HOUR_IN_SECONDS );
	return (int) $count;
}

/**
 * Active filters as removable chips.
 *
 * @return array [ [label, remove_url], … ]
 */
function mh_active_filters() {
	$base   = mh_archive_base_url();
	$args   = mh_current_filter_args();
	$chips  = array();
	$remove = function ( $key, $value = null ) use ( $base, $args ) {
		$new = $args;
		if ( null === $value ) {
			unset( $new[ $key ] );
		} else {
			$values = array_diff( explode( ',', $new[ $key ] ), array( $value ) );
			if ( $values ) {
				$new[ $key ] = implode( ',', $values );
			} else {
				unset( $new[ $key ] );
			}
		}
		return add_query_arg( $new, $base );
	};

	if ( isset( $args['min_price'] ) || isset( $args['max_price'] ) ) {
		$bounds = mh_price_bounds();
		$min    = isset( $args['min_price'] ) ? (float) $args['min_price'] : $bounds[0];
		$max    = isset( $args['max_price'] ) ? (float) $args['max_price'] : $bounds[1];
		$new    = $args;
		unset( $new['min_price'], $new['max_price'] );
		$chips[] = array( wp_strip_all_tags( wc_price( $min, array( 'decimals' => 0 ) ) . ' – ' . wc_price( $max, array( 'decimals' => 0 ) ) ), add_query_arg( $new, $base ) );
	}
	foreach ( $args as $key => $value ) {
		if ( 0 !== strpos( $key, 'filter_' ) ) {
			continue;
		}
		$taxonomy = wc_attribute_taxonomy_name( substr( $key, 7 ) );
		foreach ( explode( ',', $value ) as $slug ) {
			$term = get_term_by( 'slug', $slug, $taxonomy );
			if ( $term ) {
				$chips[] = array( $term->name, $remove( $key, $slug ) );
			}
		}
	}
	if ( ! empty( $args['stock'] ) ) {
		$labels = array(
			'instock'     => __( 'In Stock', 'nesavu-weaves' ),
			'onbackorder' => __( 'Made to Order', 'nesavu-weaves' ),
			'outofstock'  => __( 'Out of Stock', 'nesavu-weaves' ),
		);
		foreach ( mh_get_stock_filter() as $status ) {
			$chips[] = array( $labels[ $status ], $remove( 'stock', $status ) );
		}
	}
	return $chips;
}

/**
 * Render the filter sidebar (desktop card + mobile bottom sheet use the same markup).
 */
function mh_render_filters() {
	get_template_part( 'template-parts/shop/filters' );
}
