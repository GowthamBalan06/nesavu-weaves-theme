<?php
/**
 * Settings (margin, rounding, publish status…).
 *
 * @package Nesavu_Supplier_Import
 */

defined( 'ABSPATH' ) || exit;

/**
 * Settings with defaults.
 *
 * @return array
 */
function nws_settings() {
	$defaults = array(
		'margin_type'  => 'fixed',   // fixed | percent.
		'margin_value' => 300,
		'ship_add'     => 0,         // ₹ added to price to cover shipping.
		'rounding'     => '9',       // none | 9 | 99.
		'status'       => 'publish', // publish | draft.
		'badge'        => 'New Arrival',
		'add_colour'   => 1,         // Add colour name to the product title.
		'care_note'    => 'Colour may vary slightly due to photography lighting and screen settings.',
		'suppliers'    => array(),
		'compress'     => 1,         // Shrink photos to 1600 px / quality 82 before saving.
		'badge_days'   => 7,         // Remove the "New Arrival" badge after N days (0 = keep).
		'hide_days'    => 10,        // Hide imported, unsold products after N days (0 = off).
		'delete_days'  => 15,        // Delete imported, unsold products + photos after N days (0 = off).
	);
	$saved = get_option( 'nws_settings', array() );
	return wp_parse_args( is_array( $saved ) ? $saved : array(), $defaults );
}

/**
 * Save settings from the form.
 *
 * @param array $in Raw POST.
 */
function nws_save_settings( $in ) {
	$s                 = nws_settings();
	$s['margin_type']  = ( isset( $in['margin_type'] ) && 'percent' === $in['margin_type'] ) ? 'percent' : 'fixed';
	$s['margin_value'] = isset( $in['margin_value'] ) ? max( 0, (float) $in['margin_value'] ) : $s['margin_value'];
	$s['ship_add']     = isset( $in['ship_add'] ) ? max( 0, (float) $in['ship_add'] ) : 0;
	$s['rounding']     = ( isset( $in['rounding'] ) && in_array( $in['rounding'], array( 'none', '9', '99' ), true ) ) ? $in['rounding'] : '9';
	$s['status']       = ( isset( $in['status'] ) && 'draft' === $in['status'] ) ? 'draft' : 'publish';
	$s['badge']        = isset( $in['badge'] ) ? sanitize_text_field( wp_unslash( $in['badge'] ) ) : '';
	$s['add_colour']   = empty( $in['add_colour'] ) ? 0 : 1;
	$s['care_note']    = isset( $in['care_note'] ) ? sanitize_text_field( wp_unslash( $in['care_note'] ) ) : '';
	$s['compress']     = empty( $in['compress'] ) ? 0 : 1;
	$s['badge_days']   = isset( $in['badge_days'] ) ? max( 0, (int) $in['badge_days'] ) : 7;
	$s['hide_days']    = isset( $in['hide_days'] ) ? max( 0, (int) $in['hide_days'] ) : 0;
	$s['delete_days']  = isset( $in['delete_days'] ) ? max( 0, (int) $in['delete_days'] ) : 0;
	// Deleting must come after hiding.
	if ( $s['delete_days'] && $s['hide_days'] && $s['delete_days'] <= $s['hide_days'] ) {
		$s['delete_days'] = $s['hide_days'] + 5;
	}
	update_option( 'nws_settings', $s, false );
}

/**
 * Remember a supplier name for the drop-down.
 *
 * @param string $name Supplier.
 */
function nws_remember_supplier( $name ) {
	$name = trim( $name );
	if ( '' === $name ) {
		return;
	}
	$s = nws_settings();
	$list = array_values( array_diff( (array) $s['suppliers'], array( $name ) ) );
	array_unshift( $list, $name );
	$s['suppliers'] = array_slice( $list, 0, 30 );
	update_option( 'nws_settings', $s, false );
}
