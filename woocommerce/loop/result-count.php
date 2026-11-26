<?php
/**
 * Result Count – "Showing 1–12 of 48 sarees".
 *
 * @package Nesavu_Weaves
 * @version 10.8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<p class="woocommerce-result-count text-charcoal-muted font-body-sm text-[13px]" role="status" aria-relevant="all">
	<?php
	if ( 1 === intval( $total ) ) {
		esc_html_e( 'Showing the single result', 'nesavu-weaves' );
	} elseif ( $total <= $per_page || -1 === $per_page ) {
		/* translators: %s: total results */
		printf( esc_html__( 'Showing all %s sarees', 'nesavu-weaves' ), '<span class="text-on-surface font-semibold">' . esc_html( $total ) . '</span>' );
	} else {
		$first = ( $per_page * $current ) - $per_page + 1;
		$last  = min( $total, $per_page * $current );
		/* translators: 1: first–last 2: total */
		printf( esc_html__( 'Showing %1$s of %2$s sarees', 'nesavu-weaves' ), '<span class="text-on-surface font-semibold">' . esc_html( $first . '–' . $last ) . '</span>', '<span class="text-on-surface font-semibold">' . esc_html( $total ) . '</span>' );
	}
	?>
</p>
