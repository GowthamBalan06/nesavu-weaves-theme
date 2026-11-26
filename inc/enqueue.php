<?php
/**
 * Styles and scripts.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', 'mh_enqueue_assets', 20 );
/**
 * Enqueue front-end assets.
 */
function mh_enqueue_assets() {
	$css_file = MH_DIR . '/assets/css/theme.css';
	$js_file  = MH_DIR . '/assets/js/theme.js';
	$css_ver  = file_exists( $css_file ) ? MH_VERSION . '.' . filemtime( $css_file ) : MH_VERSION;
	$js_ver   = file_exists( $js_file ) ? MH_VERSION . '.' . filemtime( $js_file ) : MH_VERSION;

	wp_enqueue_style( 'meenatchi-theme', MH_URI . '/assets/css/theme.css', array(), $css_ver );

	wp_enqueue_script( 'meenatchi-theme', MH_URI . '/assets/js/theme.js', array(), $js_ver, array( 'in_footer' => true, 'strategy' => 'defer' ) );

	$data = array(
		'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
		'nonce'     => wp_create_nonce( 'mh_nonce' ),
		'homeUrl'   => home_url( '/' ),
		'isRtl'     => is_rtl(),
		'wishlist'  => function_exists( 'mh_wishlist_ids' ) ? array_values( mh_wishlist_ids() ) : array(),
		'shopUrl'   => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
		'cartUrl'   => function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : '',
		'i18n'      => array(
			'added'         => __( 'Added to your bag', 'nesavu-weaves' ),
			'viewBag'       => __( 'View bag', 'nesavu-weaves' ),
			'wishAdded'     => __( 'Saved to your wishlist', 'nesavu-weaves' ),
			'wishRemoved'   => __( 'Removed from your wishlist', 'nesavu-weaves' ),
			'viewWishlist'  => __( 'View wishlist', 'nesavu-weaves' ),
			'copied'        => __( 'Link copied', 'nesavu-weaves' ),
			'searching'     => __( 'Searching the looms…', 'nesavu-weaves' ),
			'noResults'     => __( 'No sarees matched your search.', 'nesavu-weaves' ),
			'pincodeError'  => __( 'Please enter a valid 6-digit PIN code.', 'nesavu-weaves' ),
			'subscribed'    => __( 'Thank you! You will now receive Nesavu Weaves updates.', 'nesavu-weaves' ),
			'error'         => __( 'Something went wrong. Please try again.', 'nesavu-weaves' ),
		),
	);
	wp_localize_script( 'meenatchi-theme', 'MH', $data );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) && ! ( function_exists( 'is_product' ) && is_product() ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

/**
 * Preload the two main font files for faster first paint.
 */
add_action(
	'wp_head',
	function () {
		$fonts = array( 'playfair-display-latin-400-normal.woff2', 'plus-jakarta-sans-latin-400-normal.woff2' );
		foreach ( $fonts as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( MH_URI . '/assets/fonts/' . $font ) );
		}
	},
	2
);

/**
 * Theme colour for mobile browsers.
 */
add_action(
	'wp_head',
	function () {
		echo '<meta name="theme-color" content="#6b1124">' . "\n";
	},
	3
);

/**
 * Load theme CSS inside the Elementor editor preview as well (it already loads with wp_head),
 * and inside the block editor for posts.
 */
add_action(
	'enqueue_block_editor_assets',
	function () {
		wp_enqueue_style( 'meenatchi-editor-fonts', MH_URI . '/assets/css/fonts.css', array(), MH_VERSION );
	}
);

/**
 * Fresh nonce for visitors on cached pages.
 * Page caches can serve a page whose nonce has expired; theme.js calls this once and retries.
 * No nonce check here on purpose – it only hands out a nonce for the current visitor.
 */
add_action( 'wp_ajax_mh_nonce', 'mh_ajax_fresh_nonce' );
add_action( 'wp_ajax_nopriv_mh_nonce', 'mh_ajax_fresh_nonce' );
function mh_ajax_fresh_nonce() {
	nocache_headers();
	wp_send_json_success( array( 'nonce' => wp_create_nonce( 'mh_nonce' ) ) );
}
