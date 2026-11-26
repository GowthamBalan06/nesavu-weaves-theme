<?php
/**
 * Theme supports, menus, image sizes.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', 'mh_setup' );
/**
 * Register theme features.
 */
function mh_setup() {
	load_theme_textdomain( 'nesavu-weaves', MH_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	// WooCommerce.
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 1000,
			'product_grid'          => array(
				'default_rows'    => 3,
				'min_rows'        => 1,
				'default_columns' => 4,
				'min_columns'     => 2,
				'max_columns'     => 4,
			),
		)
	);

	register_nav_menus(
		array(
			'primary'       => __( 'Primary Menu (desktop + mobile drawer)', 'nesavu-weaves' ),
			'footer_shop'   => __( 'Footer – Column 1 (Shop)', 'nesavu-weaves' ),
			'footer_care'   => __( 'Footer – Column 2 (Customer Care)', 'nesavu-weaves' ),
			'footer_info'   => __( 'Footer – Bottom bar legal links', 'nesavu-weaves' ),
			'policy'        => __( 'Policy Pages Tabs', 'nesavu-weaves' ),
		)
	);

	// Image sizes used by the design (product images are WooCommerce sizes).
	add_image_size( 'mh-tile', 480, 480, array( 'center', 'top' ) );
	add_image_size( 'mh-banner', 1600, 900, true );
	add_image_size( 'mh-portrait', 900, 1125, array( 'center', 'top' ) );
	add_image_size( 'mh-card', 400, 500, array( 'center', 'top' ) ); // Phone-size product card (srcset).

	add_editor_style( 'assets/css/theme.css' );
}

add_action( 'widgets_init', 'mh_widgets_init' );
/**
 * Blog sidebar (used by the blog templates only).
 */
function mh_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Blog Sidebar', 'nesavu-weaves' ),
			'id'            => 'sidebar-blog',
			'before_widget' => '<section id="%1$s" class="widget %2$s mb-8">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="font-label-lg text-label-lg text-primary uppercase tracking-widest mb-4">',
			'after_title'   => '</h3>',
		)
	);
}

/**
 * Content width for embeds.
 */
add_action(
	'after_setup_theme',
	function () {
		$GLOBALS['content_width'] = 1280;
	},
	0
);

add_filter( 'body_class', 'mh_body_classes' );
/**
 * Extra body classes.
 *
 * @param array $classes Classes.
 * @return array
 */
function mh_body_classes( $classes ) {
	$classes[] = 'mh-theme';
	if ( mh_opt( 'header_sticky' ) ) {
		$classes[] = 'mh-sticky-header';
	}
	if ( mh_opt( 'mobile_bottom_nav' ) ) {
		$classes[] = 'mh-has-bottom-nav';
	}
	if ( mh_is_elementor_page() ) {
		$classes[] = 'mh-elementor-page';
	}
	return $classes;
}

/**
 * Is the current singular page built with Elementor?
 *
 * @param int $post_id Optional post ID.
 * @return bool
 */
function mh_is_elementor_page( $post_id = 0 ) {
	if ( ! $post_id ) {
		if ( ! is_singular() ) {
			return false;
		}
		$post_id = get_queried_object_id();
	}
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * Elementor: let the theme's header/footer wrap every Elementor page and register theme locations
 * so Elementor Free "Full Width" template keeps our header + footer.
 */
add_action(
	'elementor/theme/register_locations',
	function ( $manager ) {
		$manager->register_all_core_location();
	}
);

/**
 * Use excerpt length suited to the cards.
 */
add_filter(
	'excerpt_length',
	function () {
		return 28;
	}
);

/**
 * Generated image sizes: quality 74 (visually the same, ~35% lighter pages).
 */
add_filter(
	'wp_editor_set_quality',
	function ( $quality, $mime = '' ) {
		return in_array( $mime, array( 'image/jpeg', 'image/webp' ), true ) ? 74 : $quality;
	},
	10,
	2
);

/**
 * Front end: drop WordPress emoji scripts and block global styles that this classic theme does not use.
 */
add_action(
	'init',
	function () {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
	}
);
remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( is_admin() ) {
			return;
		}
		wp_dequeue_style( 'global-styles' );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		wp_dequeue_style( 'classic-theme-styles' );
		if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_front_page() ) ) {
			wp_dequeue_style( 'wp-block-library' ); // Shop / product / home pages are not built with blocks.
		}
	},
	100
);

/**
 * Browser tab / phone icon: the bundled Nesavu Weaves icon when no Site Icon is set in the Customizer.
 */
function mh_brand_icon_fallback() {
	if ( has_site_icon() || ! file_exists( MH_DIR . '/assets/images/brand/icon-512.png' ) ) {
		return;
	}
	$base = MH_URI . '/assets/images/brand/';
	echo '<link rel="icon" href="' . esc_url( $base . 'icon-32.png' ) . '" sizes="32x32">' . "\n";
	echo '<link rel="icon" href="' . esc_url( $base . 'icon-512.png' ) . '" sizes="192x192">' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $base . 'icon-180.png' ) . '">' . "\n";
}
add_action( 'wp_head', 'mh_brand_icon_fallback', 99 );
add_action( 'admin_head', 'mh_brand_icon_fallback', 99 );
add_action( 'login_head', 'mh_brand_icon_fallback', 99 );
