<?php
/**
 * Related Products – "More Elampillai Sarees".
 *
 * @package Nesavu_Weaves
 * @version 10.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( $related_products ) : ?>
	<section class="related products max-w-[1240px] mx-auto px-4 md:px-8 py-14 md:py-20">
		<?php mh_section_heading( mh_opt( 'related_kicker' ), apply_filters( 'woocommerce_product_related_products_heading', mh_opt( 'related_title' ) ), mh_opt( 'related_text' ) ); ?>
		<?php woocommerce_product_loop_start(); ?>
			<?php foreach ( $related_products as $related_product ) : ?>
				<?php
				$post_object = get_post( $related_product->get_id() );
				setup_postdata( $GLOBALS['post'] = $post_object ); // phpcs:ignore
				wc_get_template_part( 'content', 'product' );
				?>
			<?php endforeach; ?>
		<?php woocommerce_product_loop_end(); ?>
	</section>
	<?php
endif;

wp_reset_postdata();
