<?php
/**
 * WooCommerce: global setup, hooks clean-up and small behaviours.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * The theme styles every WooCommerce screen itself.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_action( 'wp_enqueue_scripts', 'mh_wc_scripts', 30 );
/**
 * Cart fragments keep header counts fresh on cached pages.
 */
function mh_wc_scripts() {
	wp_enqueue_script( 'wc-cart-fragments' );
	// Block styles are not needed: cart and checkout use the classic (shortcode) templates styled by the theme.
	if ( ! has_block( 'woocommerce/cart' ) && ! has_block( 'woocommerce/checkout' ) ) {
		wp_dequeue_style( 'wc-blocks-style' );
	}
}

add_filter( 'woocommerce_add_to_cart_fragments', 'mh_cart_fragments' );
/**
 * Header cart count fragment.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function mh_cart_fragments( $fragments ) {
	$fragments['span.mh-cart-data'] = '<span class="mh-cart-data hidden" data-count="' . (int) mh_cart_count() . '"></span>';
	return $fragments;
}

add_action(
	'wp_footer',
	function () {
		echo '<span class="mh-cart-data hidden" data-count="' . (int) mh_cart_count() . '"></span>';
	}
);

/**
 * Products per page / columns from the Customizer.
 */
add_filter(
	'loop_shop_per_page',
	function () {
		return max( 1, (int) mh_opt( 'shop_per_page' ) );
	},
	20
);
add_filter(
	'loop_shop_columns',
	function () {
		return (int) mh_opt( 'shop_columns' ) === 3 ? 3 : 4;
	}
);

/**
 * Remove default wrappers / sidebar / hooks replaced by theme templates.
 */
add_action(
	'init',
	function () {
		remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
		remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
		remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
		remove_action( 'woocommerce_after_shop_loop', 'woocommerce_pagination', 10 );
		remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
		remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
		remove_action( 'woocommerce_cart_collaterals', 'woocommerce_cross_sell_display' );
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_login_form', 10 );
		remove_action( 'woocommerce_before_checkout_form', 'woocommerce_checkout_coupon_form', 10 );

		// Product card pieces are rendered by woocommerce/content-product.php.
		remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
		remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
		remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
		remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

		// Single product: content-single-product.php renders these pieces itself.
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_sale_flash', 10 );
		remove_action( 'woocommerce_before_single_product_summary', 'woocommerce_show_product_images', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_title', 5 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_rating', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_price', 10 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_excerpt', 20 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_meta', 40 );
		remove_action( 'woocommerce_single_product_summary', 'woocommerce_template_single_sharing', 50 );

		// Product category tiles inside loops are rendered by the archive header instead.
		remove_filter( 'woocommerce_product_loop_start', 'woocommerce_maybe_show_product_subcategories' );
	}
);

/**
 * Breadcrumb markup to match the design.
 */
add_filter(
	'woocommerce_breadcrumb_defaults',
	function ( $args ) {
		$args['delimiter']   = '<span class="mh-breadcrumb__sep" aria-hidden="true">/</span>';
		$args['wrap_before'] = '<nav class="mh-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">';
		$args['wrap_after']  = '</nav>';
		$args['before']      = '<span>';
		$args['after']       = '</span>';
		$args['home']        = _x( 'Home', 'breadcrumb', 'nesavu-weaves' );
		return $args;
	}
);

/**
 * Theme placeholder image for products without images.
 */
add_filter(
	'woocommerce_placeholder_img_src',
	function () {
		return mh_placeholder( 'portrait' );
	}
);

/**
 * Sale flash is rendered by the theme's own badges.
 */
add_filter( 'woocommerce_sale_flash', '__return_empty_string' );

/**
 * "Buy now" → straight to checkout.
 */
add_filter(
	'woocommerce_add_to_cart_redirect',
	function ( $url ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing
		if ( ! empty( $_REQUEST['mh_buy_now'] ) ) {
			return wc_get_checkout_url();
		}
		return $url;
	}
);

/**
 * Do not show "View cart" link after AJAX add – the theme shows a toast instead.
 */
add_filter(
	'woocommerce_loop_add_to_cart_args',
	function ( $args ) {
		$args['class'] = trim( ( isset( $args['class'] ) ? $args['class'] : '' ) . ' mh-loop-cart' );
		return $args;
	}
);

/**
 * Pagination arrows.
 */
add_filter(
	'woocommerce_pagination_args',
	function ( $args ) {
		$args['prev_text'] = mh_icon( 'chevron_left', 'text-[16px]' ) . '<span class="hidden sm:inline">' . esc_html__( 'Previous', 'nesavu-weaves' ) . '</span>';
		$args['next_text'] = '<span class="hidden sm:inline">' . esc_html__( 'Next', 'nesavu-weaves' ) . '</span>' . mh_icon( 'chevron_right', 'text-[16px]' );
		$args['end_size']  = 1;
		$args['mid_size']  = 1;
		return $args;
	}
);

/**
 * Related / up-sells: 4 products.
 */
add_filter(
	'woocommerce_output_related_products_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
add_filter(
	'woocommerce_upsell_display_args',
	function ( $args ) {
		$args['posts_per_page'] = 4;
		$args['columns']        = 4;
		return $args;
	}
);
add_filter(
	'woocommerce_cross_sells_columns',
	function () {
		return 4;
	}
);
add_filter(
	'woocommerce_cross_sells_total',
	function () {
		return 4;
	}
);

/**
 * Review avatar size.
 */
add_filter(
	'woocommerce_review_gravatar_size',
	function () {
		return 48;
	}
);

/**
 * Checkout / account form fields: consistent classes.
 */
add_filter(
	'woocommerce_form_field_args',
	function ( $args ) {
		$args['class'][]       = 'mh-field';
		$args['input_class'][] = 'mh-input';
		return $args;
	}
);

/**
 * "Place order" button text.
 */
add_filter(
	'woocommerce_order_button_html',
	function ( $html ) {
		$text = esc_html__( 'Place Order', 'nesavu-weaves' );
		$html = '<button type="submit" class="button alt mh-btn-primary w-full py-4 text-[14px]' . esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ) . '" name="woocommerce_checkout_place_order" id="place_order" value="' . esc_attr( $text ) . '" data-value="' . esc_attr( $text ) . '">' . mh_icon( 'lock', 'text-[18px]' ) . '<span>' . $text . '</span></button>';
		return $html;
	}
);

/**
 * On theme activation: image crop ratio (4:5 product cards), classic cart/checkout.
 */
add_action( 'after_switch_theme', 'mh_wc_activation_defaults' );
/**
 * Apply sensible WooCommerce defaults once.
 */
function mh_wc_activation_defaults() {
	update_option( 'woocommerce_thumbnail_cropping', 'custom' );
	update_option( 'woocommerce_thumbnail_cropping_custom_width', '4' );
	update_option( 'woocommerce_thumbnail_cropping_custom_height', '5' );
	if ( ! get_option( 'mh_classic_pages_done' ) ) {
		mh_convert_cart_checkout_to_classic();
		update_option( 'mh_classic_pages_done', 1 );
	}
}

/**
 * Replace block-based Cart / Checkout pages with the classic shortcodes the theme styles.
 *
 * @return array Converted page IDs.
 */
function mh_convert_cart_checkout_to_classic() {
	$done = array();
	$map  = array(
		'cart'     => '[woocommerce_cart]',
		'checkout' => '[woocommerce_checkout]',
	);
	foreach ( $map as $page => $shortcode ) {
		$page_id = wc_get_page_id( $page );
		if ( $page_id <= 0 ) {
			continue;
		}
		$post = get_post( $page_id );
		if ( ! $post || false !== strpos( $post->post_content, $shortcode ) ) {
			continue;
		}
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => '<!-- wp:shortcode -->' . $shortcode . '<!-- /wp:shortcode -->',
			)
		);
		$done[] = $page_id;
	}
	return $done;
}

/**
 * Product loop: products per row helper for templates.
 *
 * @return int
 */
function mh_loop_columns() {
	$columns = (int) wc_get_loop_prop( 'columns' );
	return $columns ? $columns : 4;
}

/**
 * Product tabs: design titles.
 */
add_filter(
	'woocommerce_product_tabs',
	function ( $tabs ) {
		global $product;
		if ( isset( $tabs['description'] ) ) {
			$tabs['description']['title'] = mh_opt( 'product_tab_desc' );
		}
		if ( isset( $tabs['additional_information'] ) ) {
			$tabs['additional_information']['title'] = mh_opt( 'product_tab_info' );
		}
		if ( isset( $tabs['reviews'] ) && $product ) {
			$tabs['reviews']['title'] = mh_opt( 'product_tab_reviews' ) . ' (' . (int) $product->get_review_count() . ')';
		}
		$extra = array(
			'mh_care' => array( 'product_tab_care', 'product_tab_care_text', 'spa', 25 ),
			'mh_ship' => array( 'product_tab_ship', 'product_tab_ship_text', 'local_shipping', 28 ),
		);
		foreach ( $extra as $key => $conf ) {
			if ( mh_opt( $conf[0] ) && mh_opt( $conf[1] ) ) {
				$tabs[ $key ] = array(
					'title'    => mh_opt( $conf[0] ),
					'priority' => $conf[3],
					'callback' => function () use ( $conf ) {
						echo '<ul class="grid sm:grid-cols-2 gap-3 max-w-4xl">';
						foreach ( mh_lines( mh_opt( $conf[1] ) ) as $line ) {
							echo '<li class="flex items-start gap-3 bg-white border border-champagne-border rounded-lg p-4 font-body-sm text-[14px] text-on-surface-variant leading-relaxed">' . mh_icon( $conf[2], 'text-[18px] text-secondary shrink-0 mt-0.5' ) . '<span>' . esc_html( $line ) . '</span></li>'; // phpcs:ignore
						}
						echo '</ul>';
					},
				);
			}
		}
		return $tabs;
	},
	20
);

/**
 * Remove default markup the theme replaces (attribute table, review pieces).
 */
add_action(
	'init',
	function () {
		remove_action( 'woocommerce_product_additional_information', 'wc_display_product_attributes', 10 );
		remove_action( 'woocommerce_review_before', 'woocommerce_review_display_gravatar', 10 );
		remove_action( 'woocommerce_review_before_comment_meta', 'woocommerce_review_display_rating', 10 );
		remove_action( 'woocommerce_review_meta', 'woocommerce_review_display_meta', 10 );
		remove_action( 'woocommerce_review_comment_text', 'woocommerce_review_display_comment_text', 10 );
	}
);

/**
 * Product thumbnails are cropped from the top (keeps faces / pallu tops), not from the middle.
 * Applies to new uploads; existing thumbnails can be rebuilt with any "Regenerate Thumbnails" plugin.
 */
add_filter(
	'woocommerce_get_image_size_thumbnail',
	function ( $size ) {
		if ( ! empty( $size['crop'] ) ) {
			$size['crop'] = array( 'center', 'top' );
		}
		return $size;
	}
);
