<?php
/**
 * Empty cart page
 *
 * @package Nesavu_Weaves
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;

$mh_links = array();
foreach ( get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'number' => 3, 'orderby' => 'count', 'order' => 'DESC', 'exclude' => array( (int) get_option( 'default_product_cat' ) ) ) ) as $mh_term ) {
	if ( ! is_wp_error( $mh_term ) ) {
		$mh_links[] = $mh_term;
	}
}
?>
<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-6 pb-16 md:pb-24">
	<?php woocommerce_breadcrumb(); ?>
	<div class="mt-8">
		<?php do_action( 'woocommerce_cart_is_empty' ); ?>
	</div>
	<div class="max-w-2xl mx-auto mt-6 md:mt-10 bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-8 md:p-12 text-center shadow-sm">
		<div class="w-14 h-14 mx-auto rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center text-primary mb-5"><?php mh_the_icon( 'inventory_2', 'text-[28px]' ); ?></div>
		<h1 class="font-headline-md text-headline-md-mobile md:text-headline-md text-primary mb-3"><?php esc_html_e( 'Your Shopping Bag is Empty', 'nesavu-weaves' ); ?></h1>
		<p class="font-body-md text-body-md text-on-surface-variant max-w-md mx-auto"><?php esc_html_e( 'You have not added any sarees to your bag yet. Explore our Elampillai soft silk, silk cotton and festive collections.', 'nesavu-weaves' ); ?></p>
		<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
			<p class="return-to-shop mt-8">
				<a class="button wc-backward mh-btn-primary" href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>">
					<?php echo esc_html( apply_filters( 'woocommerce_return_to_shop_text', __( 'Return to Shop', 'nesavu-weaves' ) ) ); ?> <?php mh_the_icon( 'arrow_forward', 'text-[16px]' ); ?>
				</a>
			</p>
		<?php endif; ?>
		<?php if ( $mh_links ) : ?>
			<div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2 mt-8 pt-6 border-t border-outline-variant/30">
				<?php foreach ( $mh_links as $mh_i => $mh_term ) : ?>
					<?php if ( $mh_i ) : ?><span class="text-outline-variant">•</span><?php endif; ?>
					<a class="font-label-md text-label-md text-primary underline underline-offset-4" href="<?php echo esc_url( get_term_link( $mh_term ) ); ?>"><?php echo esc_html( sprintf( /* translators: %s: category */ __( 'Explore %s', 'nesavu-weaves' ), $mh_term->name ) ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</div>
