<?php
/**
 * Single Product Up-Sells
 *
 * @package Nesavu_Weaves
 * @version 9.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $upsells ) : ?>
	<section class="up-sells upsells products max-w-[1240px] mx-auto px-4 md:px-8 pt-14 md:pt-20">
		<?php mh_section_heading( __( 'Handpicked for you', 'nesavu-weaves' ), apply_filters( 'woocommerce_product_upsells_products_heading', __( 'You May Also Love', 'nesavu-weaves' ) ) ); ?>
		<?php woocommerce_product_loop_start(); ?>
			<?php foreach ( $upsells as $upsell ) : ?>
				<?php
				$post_object = get_post( $upsell->get_id() );
				setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore
				wc_get_template_part( 'content', 'product' );
				?>
			<?php endforeach; ?>
		<?php woocommerce_product_loop_end(); ?>
	</section>
	<?php
endif;

wp_reset_postdata();
