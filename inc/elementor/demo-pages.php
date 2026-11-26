<?php
/**
 * Demo import: builds the Home, Our Story, Contact and FAQ pages as Elementor layouts
 * made of the theme widgets (so every section stays editable in Elementor Free).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load widget classes outside Elementor's register hook (used during import).
 */
function mh_el_load_widget_classes() {
	if ( ! class_exists( '\Elementor\Widget_Base' ) ) {
		return false;
	}
	require_once MH_DIR . '/inc/elementor/class-mh-widget.php';
	foreach ( mh_elementor_widget_list() as $slug ) {
		$file = MH_DIR . '/inc/elementor/widgets/' . $slug . '.php';
		if ( file_exists( $file ) ) {
			require_once $file;
		}
	}
	return true;
}

/**
 * Random Elementor element id.
 *
 * @return string
 */
function mh_el_id() {
	return substr( md5( wp_generate_uuid4() ), 0, 7 );
}

/**
 * Elementor media value for a demo image key.
 *
 * @param string $key Demo image key.
 * @return array
 */
function mh_el_media( $key ) {
	$id = function_exists( 'mh_demo_img' ) ? (int) mh_demo_img( $key ) : 0;
	return array(
		'id'  => $id,
		'url' => $id ? (string) wp_get_attachment_image_url( $id, 'full' ) : '',
	);
}

/**
 * One widget wrapped in a full-width section/column.
 *
 * @param string $class    Widget class.
 * @param array  $settings Settings overrides.
 * @param array  $repeat   Repeater images: control => array of demo image keys (by item index), or item overrides.
 * @return array|null Elementor section element.
 */
function mh_el_section( $class, $settings = array(), $repeat = array() ) {
	if ( ! class_exists( $class ) ) {
		return null;
	}
	$widget   = new $class();
	$controls = $widget->get_controls();
	foreach ( $repeat as $control => $per_item ) {
		$items = isset( $settings[ $control ] ) ? $settings[ $control ] : ( isset( $controls[ $control ]['default'] ) ? $controls[ $control ]['default'] : array() );
		foreach ( $items as $i => &$item ) {
			if ( isset( $per_item[ $i ] ) ) {
				foreach ( (array) $per_item[ $i ] as $field => $value ) {
					$item[ $field ] = ( 'image' === $field && is_string( $value ) ) ? mh_el_media( $value ) : $value;
				}
			}
		}
		unset( $item );
		// Extra items beyond the widget defaults.
		foreach ( $per_item as $i => $fields ) {
			if ( ! isset( $items[ $i ] ) && is_array( $fields ) ) {
				$row = isset( $items[0] ) ? array_map( '__return_empty_string', $items[0] ) : array();
				foreach ( $fields as $field => $value ) {
					$row[ $field ] = ( 'image' === $field && is_string( $value ) ) ? mh_el_media( $value ) : $value;
				}
				$items[ $i ] = $row;
			}
		}
		$settings[ $control ] = array_values( $items );
	}
	// Repeater items need ids.
	foreach ( $settings as $key => &$value ) {
		if ( isset( $controls[ $key ]['type'] ) && 'repeater' === $controls[ $key ]['type'] && is_array( $value ) ) {
			foreach ( $value as &$row ) {
				$row['_id'] = mh_el_id();
			}
			unset( $row );
		}
	}
	unset( $value );

	return array(
		'id'       => mh_el_id(),
		'elType'   => 'section',
		'isInner'  => false,
		'settings' => array(
			'layout'  => 'full_width',
			'gap'     => 'no',
			'padding' => array( 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ),
		),
		'elements' => array(
			array(
				'id'       => mh_el_id(),
				'elType'   => 'column',
				'isInner'  => false,
				'settings' => array( '_column_size' => 100 ),
				'elements' => array(
					array(
						'id'         => mh_el_id(),
						'elType'     => 'widget',
						'widgetType' => $widget->get_name(),
						'isInner'    => false,
						'settings'   => $settings,
						'elements'   => array(),
					),
				),
			),
		),
	);
}

/**
 * Term id by slug (0 when missing).
 *
 * @param string $slug Slug.
 * @return int
 */
function mh_el_cat( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	return $term ? (int) $term->term_id : 0;
}

/**
 * Site-relative link to a product category (keeps working after moving from localhost to the live domain).
 *
 * @param string $slug Category slug.
 * @return string
 */
function mh_el_cat_url( $slug ) {
	$term = get_term_by( 'slug', $slug, 'product_cat' );
	$link = $term ? get_term_link( $term ) : '';
	return $link && ! is_wp_error( $link ) ? wp_make_link_relative( $link ) : '{shop}';
}

/**
 * Build the demo Elementor pages.
 *
 * @param array $ids slug => page id (home, our-story, contact, faq).
 */
function mh_elementor_demo_pages( $ids ) {
	if ( ! mh_el_load_widget_classes() ) {
		return;
	}

	$pages = array(
		'home'      => array(
			mh_el_section(
				'MH_Widget_Hero',
				array(
					'image'        => mh_el_media( 'n_hero' ),
					'image_mobile' => mh_el_media( 'n_hero_m' ),
					'btn2_link'    => array( 'url' => mh_el_cat_url( 'bridal-sarees' ) ),
				)
			),
			mh_el_section( 'MH_Widget_Try_Look' ),
			mh_el_section(
				'MH_Widget_Categories',
				array(),
				array(
					'items' => array(
						array( 'image' => 'n_cat_1', 'cat' => mh_el_cat( 'soft-silk-cotton-sarees' ), 'title' => 'Soft Silk Sarees', 'text' => 'Rich zari and graceful drapes', 'mobile' => 'Soft Silk' ),
						array( 'image' => 'n_cat_4', 'cat' => mh_el_cat( 'cotton-sarees' ), 'title' => 'Cotton Sarees', 'text' => 'Comfort for everyday wear', 'mobile' => 'Cotton' ),
						array( 'image' => 'n_cat_5', 'cat' => mh_el_cat( 'kerala-sarees' ), 'title' => 'Kerala Sarees', 'text' => 'Kasavu, set mundu and tissue', 'mobile' => 'Kerala' ),
						array( 'image' => 'n_cat_6', 'cat' => mh_el_cat( 'bridal-sarees' ), 'title' => 'Bridal Sarees', 'text' => 'For weddings and special moments', 'mobile' => 'Bridal' ),
						array( 'image' => 'n_cat_7', 'cat' => mh_el_cat( 'occasion-sarees' ), 'title' => 'Occasional Sarees', 'text' => 'Distinctive styles for every occasion', 'mobile' => 'Designer' ),
						array( 'image' => 'n_cat_8', 'cat' => mh_el_cat( 'mens-wear' ), 'title' => "Men's Veshti & Shirt Combos", 'text' => 'Matching styles for the whole family', 'mobile' => 'Veshti Combos' ),
					),
				)
			),
			mh_el_section( 'MH_Widget_Colour_Story' ),
			mh_el_section(
				'MH_Widget_Feature_Banner',
				array(
					'image'     => mh_el_media( 'n_feature' ),
					'btn_link'  => array( 'url' => mh_el_cat_url( 'kerala-sarees' ) ),
					'img_label' => 'Kasavu Style',
				)
			),
			mh_el_section(
				'MH_Widget_Products',
				array(
					'source' => 'featured',
					'tabs'   => array_values(
						array_filter(
							array(
								mh_el_cat( 'soft-silk-cotton-sarees' ) ? array( 'label' => 'Soft Silk', 'cat' => mh_el_cat( 'soft-silk-cotton-sarees' ) ) : null,
								mh_el_cat( 'cotton-sarees' ) ? array( 'label' => 'Cotton Sarees', 'cat' => mh_el_cat( 'cotton-sarees' ) ) : null,
								mh_el_cat( 'kerala-sarees' ) ? array( 'label' => 'Kerala Kasavu', 'cat' => mh_el_cat( 'kerala-sarees' ) ) : null,
								mh_el_cat( 'bridal-sarees' ) ? array( 'label' => 'Bridal', 'cat' => mh_el_cat( 'bridal-sarees' ) ) : null,
							)
						)
					),
				)
			),
			mh_el_section( 'MH_Widget_Drape' ),
			mh_el_section( 'MH_Widget_Silk_Picker' ),
			mh_el_section( 'MH_Widget_Bridal' ),
			mh_el_section( 'MH_Widget_Heritage', array( 'image' => mh_el_media( 'n_heritage' ) ) ),
			mh_el_section(
				'MH_Widget_Lookbook',
				array(),
				array( 'items' => array( array( 'image' => 'n_look_1' ), array( 'image' => 'n_look_2' ), array( 'image' => 'n_look_3' ), array( 'image' => 'n_look_4' ) ) )
			),
			mh_el_section( 'MH_Widget_Trust_Row' ),
		),
		'our-story' => array(
			mh_el_section( 'MH_Widget_Story_Intro', array( 'image' => mh_el_media( 'n_about_1' ) ) ),
			mh_el_section(
				'MH_Widget_Story_Chapters',
				array(
					'kicker' => 'How It All Began',
					'title'  => 'The Story Behind Nesavu Weaves',
					'text'   => 'A night-shift job, a leap of faith and a lot of family support.',
				),
				array(
					'items' => array(
						array( 'image' => 'n_about_6', 'label' => 'Chapter 1', 'title' => 'The leap', 'text' => 'The first few weeks were full of questions. What could I start with no big investment and no experience? The answer was closer than I expected: sarees.', 'text2' => 'Every family function, every festival, every wedding I grew up around had a saree at its heart. So I asked myself – why not bring beautiful sarees online, straight from the weavers, at honest prices?', 'quote' => '', 'tag' => '' ),
						array( 'image' => 'n_about_3', 'label' => 'Chapter 2', 'title' => 'Finding a name', 'text' => 'Choosing a name took longer than I want to admit. Days of lists, crossed-out words and second thoughts. Finally, one word stayed: Nesavu – weaving.', 'text2' => 'Because everything we sell begins on a loom, in the hands of someone who has spent a lifetime perfecting their craft. That is how Nesavu Weaves was born.', 'quote' => '', 'tag' => '' ),
						array( 'image' => 'n_about_4', 'label' => 'Chapter 3', 'title' => 'Built by hand, like a saree', 'text' => 'I didn\'t hire an agency. I built this website myself, one page at a time, learning as I went.', 'text2' => 'It isn\'t perfect yet – and if you spot something that\'s not right, please tell me. Every message helps me make the next update better.', 'quote' => '', 'tag' => '' )
					),
				)
			),
			mh_el_section( 'MH_Widget_Quote_Card', array( 'name' => 'Founder, Nesavu Weaves', 'role' => '' ) ),
			mh_el_section( 'MH_Widget_Process' ),
			mh_el_section(
				'MH_Widget_Artisans',
				array(),
				array( 'items' => array( array( 'image' => 'n_cat_1' ), array( 'image' => 'n_cat_3' ), array( 'image' => 'n_cat_2' ) ) )
			),
			mh_el_section( 'MH_Widget_Pillars', array( 'mh_spacing' => 'small' ) ),
			mh_el_section(
				'MH_Widget_Cta_Banner',
				array(
					'kicker'    => 'Thank You',
					'title'     => 'Be Part of the Beginning',
					'text'      => 'Nesavu Weaves is still young, and we\'re growing one saree, one customer at a time. Thank you for being part of the beginning.',
					'btn1'      => 'Explore the Collection',
					'btn1_icon' => 'storefront',
					'btn1_link' => array( 'url' => '{shop}' ),
					'btn2'      => 'Chat on WhatsApp',
					'btn2_icon' => 'whatsapp',
					'btn2_link' => array( 'url' => '{whatsapp}' ),
				)
			),
		),
		'contact'   => array(
			mh_el_section( 'MH_Widget_Contact', array( 'mh_spacing' => 'small' ) ),
		),
		'faq'       => array(
			mh_el_section( 'MH_Widget_Faq' ),
		),
	);

	foreach ( $pages as $slug => $sections ) {
		if ( empty( $ids[ $slug ] ) ) {
			continue;
		}
		$post_id = (int) $ids[ $slug ];
		$data    = array_values( array_filter( $sections ) );
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.0.0' );
		update_post_meta( $post_id, '_wp_page_template', 'elementor_header_footer' );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		update_post_meta( $post_id, '_elementor_page_settings', array( 'hide_title' => 'yes' ) );
		delete_post_meta( $post_id, '_elementor_css' );
		// Plain-text fallback content (search engines / if Elementor is deactivated).
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_content' => '',
			)
		);
	}

	update_option( 'elementor_disable_color_schemes', 'yes' );
	update_option( 'elementor_disable_typography_schemes', 'yes' );
	update_option( 'elementor_cpt_support', array_unique( array_merge( (array) get_option( 'elementor_cpt_support', array( 'page', 'post' ) ), array( 'page', 'post' ) ) ) );
	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
}

/**
 * Rebuild only the Our Story page with the theme's story text (Appearance → Nesavu Setup button).
 *
 * @return bool
 */
function mh_rebuild_our_story_page() {
	$page = get_page_by_path( 'our-story' );
	if ( ! $page || ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	mh_elementor_demo_pages( array( 'our-story' => (int) $page->ID ) );
	return true;
}
