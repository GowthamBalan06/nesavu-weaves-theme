<?php
/**
 * Pagination – Shop
 *
 * @package Nesavu_Weaves
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$total   = isset( $total ) ? $total : wc_get_loop_prop( 'total_pages' );
$current = isset( $current ) ? $current : wc_get_loop_prop( 'current_page' );
$base    = isset( $base ) ? $base : esc_url_raw( str_replace( 999999999, '%#%', remove_query_arg( 'add-to-cart', get_pagenum_link( 999999999, false ) ) ) );
$format  = isset( $format ) ? $format : '';

if ( $total <= 1 ) {
	return;
}
$mh_total_items = (int) wc_get_loop_prop( 'total' );
?>
<nav class="woocommerce-pagination mh-pagination mt-10 md:mt-14 pt-8 border-t border-outline-variant/30 flex flex-col sm:flex-row items-center justify-between gap-4" aria-label="<?php esc_attr_e( 'Product Pagination', 'nesavu-weaves' ); ?>">
	<span class="text-body-sm font-body-sm text-on-surface-variant order-2 sm:order-1">
		<?php
		/* translators: 1: current page 2: total pages 3: total products */
		echo esc_html( sprintf( __( 'Displaying page %1$d of %2$d (%3$d sarees)', 'nesavu-weaves' ), max( 1, $current ), $total, $mh_total_items ) );
		?>
	</span>
	<div class="order-1 sm:order-2">
		<?php
		echo paginate_links( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			apply_filters(
				'woocommerce_pagination_args',
				array(
					'base'      => $base,
					'format'    => $format,
					'add_args'  => false,
					'current'   => max( 1, $current ),
					'total'     => $total,
					'prev_text' => '&larr;',
					'next_text' => '&rarr;',
					'type'      => 'list',
					'end_size'  => 1,
					'mid_size'  => 1,
				)
			)
		);
		?>
	</div>
</nav>
