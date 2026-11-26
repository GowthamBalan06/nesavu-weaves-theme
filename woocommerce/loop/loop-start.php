<?php
/**
 * Product Loop Start – theme grid (2 columns mobile → 3/4 desktop).
 *
 * @package Nesavu_Weaves
 * @version 3.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$mh_columns = mh_loop_columns();
$mh_grid    = 3 === $mh_columns ? 'lg:grid-cols-3' : 'lg:grid-cols-3 xl:grid-cols-4';
$mh_is_main = wc_get_loop_prop( 'is_paginated' ) && ( is_shop() || is_product_taxonomy() || is_search() );
$mh_scroll  = wc_get_loop_prop( 'mh_scroll' ) ? 'mh-products--scroll ' : '';
?>
<ul class="products mh-products <?php echo esc_attr( $mh_scroll ); ?>grid grid-cols-2 md:grid-cols-3 <?php echo esc_attr( $mh_grid ); ?> gap-3 sm:gap-4 md:gap-6 lg:gap-8 columns-<?php echo esc_attr( $mh_columns ); ?>"<?php echo $mh_is_main ? ' data-mh-grid data-cols="' . esc_attr( $mh_columns ) . '"' : ''; ?>>
