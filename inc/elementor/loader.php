<?php
/**
 * Elementor (free) integration: "Nesavu Weaves" widget category + design widgets.
 *
 * Every widget renders the exact Stitch design markup from inc/elementor/views/{name}.php.
 * All texts, images, links and list items are editable from the Elementor panel.
 *
 * Title tip (all widgets): wrap words in *stars* to get the italic accent, press Enter for a new line.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the widget category.
 */
add_action(
	'elementor/elements/categories_registered',
	function ( $manager ) {
		$manager->add_category(
			'meenatchi',
			array(
				'title' => __( 'Nesavu Weaves', 'nesavu-weaves' ),
				'icon'  => 'eicon-star',
			)
		);
	}
);

/**
 * Widgets list: slug => class file.
 *
 * @return string[]
 */
function mh_elementor_widget_list() {
	return array(
		'hero',
		'try-look',
		'drape',
		'bridal',
		'categories',
		'silk-picker',
		'colour-story',
		'feature-banner',
		'products',
		'heritage',
		'lookbook',
		'trust-row',
		'artisan-pledge',
		'concierge',
		'testimonials',
		'section-heading',
		'page-hero',
		'story-intro',
		'story-chapters',
		'quote-card',
		'story-split',
		'process',
		'pillars',
		'artisans',
		'contact',
		'visit',
		'faq',
		'cta-banner',
	);
}

/**
 * Register widgets.
 */
add_action(
	'elementor/widgets/register',
	function ( $widgets_manager ) {
		require_once MH_DIR . '/inc/elementor/class-mh-widget.php';
		foreach ( mh_elementor_widget_list() as $slug ) {
			$file = MH_DIR . '/inc/elementor/widgets/' . $slug . '.php';
			if ( ! file_exists( $file ) ) {
				continue;
			}
			require_once $file;
			$class = 'MH_Widget_' . str_replace( ' ', '_', ucwords( str_replace( '-', ' ', $slug ) ) );
			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}
);

/**
 * Elementor should not override the theme's fonts and colours.
 */
add_action(
	'after_switch_theme',
	function () {
		update_option( 'elementor_disable_color_schemes', 'yes' );
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}
);

/**
 * Editor tweak: the theme's own scripts (tabs, accordions) re-run when a widget re-renders.
 */
add_action(
	'elementor/frontend/after_enqueue_scripts',
	function () {
		if ( ! \Elementor\Plugin::$instance->preview->is_preview_mode() ) {
			return;
		}
		wp_add_inline_script(
			'elementor-frontend',
			'jQuery(window).on("elementor/frontend/init",function(){elementorFrontend.hooks.addAction("frontend/element_ready/global",function(){if(window.MHInit){window.MHInit();}});});'
		);
	}
);

/**
 * Image from an Elementor media control (or attachment ID / URL), with design placeholder fallback.
 *
 * @param mixed  $media Media setting array, ID or URL.
 * @param string $size  Image size.
 * @param string $class Classes.
 * @param string $alt   Alt text.
 * @param string $ratio Placeholder ratio: portrait|landscape|square|wide.
 * @return string
 */
function mh_el_img( $media, $size = 'large', $class = '', $alt = '', $ratio = 'portrait' ) {
	$id  = 0;
	$url = '';
	if ( is_array( $media ) ) {
		$id  = ! empty( $media['id'] ) ? (int) $media['id'] : 0;
		$url = ! empty( $media['url'] ) ? $media['url'] : '';
		if ( false !== strpos( $url, 'placeholder.png' ) ) {
			$url = ''; // Elementor's default grey placeholder → use the design placeholder.
		}
	} elseif ( is_numeric( $media ) ) {
		$id = (int) $media;
	} elseif ( is_string( $media ) ) {
		$url = $media;
	}
	if ( $id && wp_get_attachment_image_src( $id ) ) {
		return mh_img( $id, $size, $class, $alt, $ratio );
	}
	return mh_img( $url, $size, $class, $alt, $ratio );
}

/**
 * Link attributes from an Elementor URL control.
 *
 * @param mixed  $link    URL setting array or string.
 * @param string $default Fallback URL.
 * @return string href="" target="" rel="" (escaped).
 */
function mh_el_link( $link, $default = '#' ) {
	$url = is_array( $link ) ? ( isset( $link['url'] ) ? $link['url'] : '' ) : (string) $link;
	$url = mh_replace_tokens( $url ? $url : $default );
	$map = array(
		'{shop}'     => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ),
		'{account}'  => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/' ),
		'{whatsapp}' => function_exists( 'mh_whatsapp_url' ) ? mh_whatsapp_url() : '#',
		'{phone}'    => function_exists( 'mh_tel' ) ? mh_tel( mh_opt( 'contact_phone' ) ) : '#',
		'{email}'    => 'mailto:' . mh_opt( 'contact_email' ),
		'{instagram}' => mh_opt( 'social_instagram' ) ? mh_opt( 'social_instagram' ) : '#',
		'{facebook}'  => mh_opt( 'social_facebook' ) ? mh_opt( 'social_facebook' ) : '#',
		'{youtube}'   => mh_opt( 'social_youtube' ) ? mh_opt( 'social_youtube' ) : '#',
	);
	$url = strtr( $url, $map );
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		$url = home_url( $url ); // Relative links keep working when the site moves from localhost to live.
	}
	$out = 'href="' . esc_url( $url ) . '"';
	if ( is_array( $link ) && ! empty( $link['is_external'] ) ) {
		$out .= ' target="_blank"';
	}
	$rel = array();
	if ( is_array( $link ) && ! empty( $link['nofollow'] ) ) {
		$rel[] = 'nofollow';
	}
	if ( is_array( $link ) && ! empty( $link['is_external'] ) ) {
		$rel[] = 'noopener';
	}
	if ( $rel ) {
		$out .= ' rel="' . esc_attr( implode( ' ', $rel ) ) . '"';
	}
	return $out;
}

/**
 * Title markup: *words* → italic accent span, new lines → <br>.
 *
 * @param string $text   Raw title.
 * @param string $accent Classes for the italic part.
 * @return string Safe HTML.
 */
function mh_el_title( $text, $accent = 'italic font-normal' ) {
	$html = esc_html( (string) $text );
	$html = preg_replace( '/\*(.+?)\*/s', '<span class="' . esc_attr( $accent ) . '">$1</span>', $html );
	return nl2br( $html, false );
}

/**
 * Does a setting have text?
 *
 * @param array  $s   Settings.
 * @param string $key Key.
 * @return bool
 */
function mh_el_has( $s, $key ) {
	return isset( $s[ $key ] ) && '' !== trim( (string) ( is_array( $s[ $key ] ) ? ( isset( $s[ $key ]['url'] ) ? $s[ $key ]['url'] : '' ) : $s[ $key ] ) );
}

/**
 * Product categories for select controls.
 *
 * @return array id => name
 */
function mh_el_product_cats() {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$out   = array();
	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	foreach ( $terms as $term ) {
		$out[ $term->term_id ] = ( $term->parent ? '— ' : '' ) . $term->name;
	}
	return $out;
}

require_once MH_DIR . '/inc/elementor/demo-pages.php';
