<?php
/**
 * Additional information tab – full specification table.
 *
 * @package Nesavu_Weaves
 * @version 3.0.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
?>
<div class="max-w-4xl space-y-4">
	<h2 class="font-headline-sm text-headline-sm text-primary"><?php esc_html_e( 'Textile Identity & Technical Details', 'nesavu-weaves' ); ?></h2>
	<?php mh_spec_table( $product ); ?>
	<?php do_action( 'woocommerce_product_additional_information', $product ); ?>
</div>
