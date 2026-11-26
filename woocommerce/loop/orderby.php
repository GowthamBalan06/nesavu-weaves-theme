<?php
/**
 * Show options for ordering
 *
 * @package Nesavu_Weaves
 * @version 9.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$id_suffix = wp_unique_id();
?>
<form class="woocommerce-ordering flex items-center gap-2" method="get">
	<label class="hidden sm:inline font-label-caps text-[10px] uppercase tracking-[0.14em] text-charcoal-muted whitespace-nowrap" for="woocommerce-orderby-<?php echo esc_attr( $id_suffix ); ?>"><?php esc_html_e( 'Sort by:', 'nesavu-weaves' ); ?></label>
	<span class="relative">
		<select name="orderby" class="orderby appearance-none bg-white border border-champagne-border rounded pl-3 pr-9 py-1.5 text-[13px] font-body-sm text-on-surface focus:outline-none focus:border-primary-container focus:ring-0 cursor-pointer transition-colors shadow-sm bg-none" id="woocommerce-orderby-<?php echo esc_attr( $id_suffix ); ?>">
			<?php foreach ( $catalog_orderby_options as $id => $name ) : ?>
				<option value="<?php echo esc_attr( $id ); ?>" <?php selected( $orderby, $id ); ?>><?php echo esc_html( $name ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php mh_the_icon( 'expand_more', 'absolute right-2.5 top-1/2 -translate-y-1/2 pointer-events-none text-outline text-[20px]' ); ?>
	</span>
	<input type="hidden" name="paged" value="1" />
	<?php wc_query_string_form_fields( null, array( 'orderby', 'submit', 'paged', 'product-page' ) ); ?>
</form>
