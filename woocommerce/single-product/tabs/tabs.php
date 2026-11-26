<?php
/**
 * Single Product tabs – editorial band with serif tab titles.
 *
 * @package Nesavu_Weaves
 * @version 9.8.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product_tabs = apply_filters( 'woocommerce_product_tabs', array() );

if ( ! empty( $product_tabs ) ) :
	$mh_first = array_key_first( $product_tabs );
	?>
	<section class="mh-product-tabs w-full bg-surface-container-low/50 border-y border-outline-variant/30 py-10 md:py-16" data-mh-tabs>
		<div class="max-w-[1240px] mx-auto px-4 md:px-8">
			<div class="mh-tabs-nav flex border-b border-outline-variant/40 gap-6 md:gap-8 overflow-x-auto mh-no-scrollbar" role="tablist">
				<?php foreach ( $product_tabs as $key => $product_tab ) : ?>
					<button type="button" class="mh-tab <?php echo esc_attr( $key ); ?>_tab whitespace-nowrap pb-3 md:pb-4 font-headline-sm text-title-md md:text-title-lg tracking-wide border-b-2 -mb-px transition-colors <?php echo $key === $mh_first ? 'is-active' : ''; ?>" id="tab-title-<?php echo esc_attr( $key ); ?>" role="tab" aria-controls="tab-<?php echo esc_attr( $key ); ?>" aria-selected="<?php echo $key === $mh_first ? 'true' : 'false'; ?>" data-mh-tab="<?php echo esc_attr( $key ); ?>">
						<?php echo wp_kses_post( apply_filters( 'woocommerce_product_' . $key . '_tab_title', $product_tab['title'], $key ) ); ?>
					</button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $product_tabs as $key => $product_tab ) : ?>
				<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?> entry-content pt-8 md:pt-10" id="tab-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="tab-title-<?php echo esc_attr( $key ); ?>" data-mh-tab-panel="<?php echo esc_attr( $key ); ?>" <?php echo $key === $mh_first ? '' : 'hidden'; ?>>
					<?php
					if ( isset( $product_tab['callback'] ) ) {
						call_user_func( $product_tab['callback'], $key, $product_tab );
					}
					?>
				</div>
			<?php endforeach; ?>
			<?php do_action( 'woocommerce_product_after_tabs' ); ?>
		</div>
	</section>
<?php endif; ?>
