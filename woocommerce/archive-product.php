<?php
/**
 * Shop, product category, tag and product search archive.
 *
 * Header variants (template-parts/shop/):
 *  - header-shop.php    Shop page, tags, attributes
 *  - header-parent.php  Category that has sub-categories (banner + sub-category tiles)
 *  - header-sub.php     Sub-category (compact card + sibling chips)
 *  - header-search.php  Product search
 *
 * @package Nesavu_Weaves
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );

$mh_variant = 'shop';
if ( is_search() ) {
	$mh_variant = 'search';
} elseif ( is_product_category() ) {
	$mh_term     = get_queried_object();
	$mh_children = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'parent'     => $mh_term->term_id,
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	$mh_variant  = ( ! is_wp_error( $mh_children ) && $mh_children ) ? 'parent' : ( $mh_term->parent ? 'sub' : 'shop' );
}
?>
<?php get_template_part( 'template-parts/shop/header', $mh_variant ); ?>

<div id="mh-products" class="mh-archive max-w-[1240px] mx-auto px-4 md:px-8 pt-6 md:pt-8 pb-16 scroll-mt-28">
	<?php if ( woocommerce_product_loop() ) : ?>

		<?php do_action( 'woocommerce_before_shop_loop' ); ?>

		<div class="flex flex-col lg:flex-row gap-6 lg:gap-8 items-start">
			<aside class="mh-shop-sidebar w-full lg:w-[260px] xl:w-[270px] shrink-0" aria-label="<?php esc_attr_e( 'Product filters', 'nesavu-weaves' ); ?>">
				<?php mh_render_filters(); ?>
			</aside>

			<section class="flex-1 w-full min-w-0">
				<?php get_template_part( 'template-parts/shop/toolbar' ); ?>
				<?php
				woocommerce_product_loop_start();

				if ( wc_get_loop_prop( 'total' ) ) {
					while ( have_posts() ) {
						the_post();
						do_action( 'woocommerce_shop_loop' );
						wc_get_template_part( 'content', 'product' );
					}
				}

				woocommerce_product_loop_end();

				do_action( 'woocommerce_after_shop_loop' );
				woocommerce_pagination();
				?>
			</section>
		</div>

	<?php else : ?>
		<?php do_action( 'woocommerce_no_products_found' ); ?>
	<?php endif; ?>

	<?php
	// SEO text under the product grid (first page only): category field "SEO text below products", or the Shop page's own content.
	if ( ! is_paged() && ! is_search() ) {
		$mh_seo_text = '';
		if ( is_product_category() ) {
			$mh_seo_text = (string) get_term_meta( get_queried_object_id(), 'mh_seo_text', true );
		} elseif ( is_shop() && wc_get_page_id( 'shop' ) > 0 ) {
			$mh_seo_text = (string) get_post_field( 'post_content', wc_get_page_id( 'shop' ) );
		}
		if ( trim( $mh_seo_text ) ) {
			echo '<div class="mh-prose mh-seo-text max-w-3xl mt-12 pt-10 border-t border-champagne-border">' . wp_kses_post( wpautop( $mh_seo_text ) ) . '</div>';
		}
	}
	if ( is_product_taxonomy() ) {
		$mh_desc = term_description();
		if ( $mh_desc && 'parent' !== $mh_variant && 'sub' !== $mh_variant && 'shop' !== $mh_variant ) {
			echo '<div class="mh-prose max-w-3xl mt-12">' . wp_kses_post( $mh_desc ) . '</div>';
		}
	}
	?>
</div>
<?php
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
