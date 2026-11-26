<?php
/**
 * Product grid with category filter pills ("Trending Elegance"). Uses the theme product card.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Products widget.
 */
class MH_Widget_Products extends MH_Widget {
	protected $view   = 'products';
	protected $layout = array( 'py-12 md:py-space-2xl', 'bg-surface-bright' );

	public function get_name() {
		return 'mh-products';
	}

	public function get_title() {
		return __( 'NW – Product Grid (filter pills)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-products';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' )  => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Bestsellers & New Arrivals' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Trending Silk Sarees' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Our most-loved soft silk, pure silk and kasavu sarees – picked for weddings, festivals and family functions.' ),
				'align'  => array( 'select', __( 'Heading alignment', 'nesavu-weaves' ), 'left', array( 'options' => array( 'center' => __( 'Center', 'nesavu-weaves' ), 'left' => __( 'Left', 'nesavu-weaves' ) ) ) ),
			),
			__( 'Products', 'nesavu-weaves' ) => array(
				'source'    => array(
					'select',
					__( 'Show', 'nesavu-weaves' ),
					'featured',
					array(
						'options' => array(
							'featured' => __( 'Featured products (star in Products list)', 'nesavu-weaves' ),
							'latest'   => __( 'Latest products', 'nesavu-weaves' ),
							'sale'     => __( 'On sale', 'nesavu-weaves' ),
							'best'     => __( 'Best sellers', 'nesavu-weaves' ),
						),
					),
				),
				'all_label' => array( 'text', __( 'First pill label', 'nesavu-weaves' ), 'All' ),
				'tabs'      => array(
					'repeater',
					__( 'Category pills (optional)', 'nesavu-weaves' ),
					array(),
					array(
						'title'  => 'label',
						'fields' => array(
							'label' => array( 'text', __( 'Pill label', 'nesavu-weaves' ), 'Soft Silk' ),
							'cat'   => array( 'cat', __( 'Category', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'limit'     => array( 'number', __( 'Products per pill', 'nesavu-weaves' ), 4 ),
				'columns'   => array( 'select', __( 'Columns (desktop)', 'nesavu-weaves' ), '4', array( 'options' => array( '3' => '3', '4' => '4' ) ) ),
				'card'      => array( 'select', __( 'Card style', 'nesavu-weaves' ), 'showcase', array( 'options' => array( 'showcase' => __( 'Showcase (craft note, no button)', 'nesavu-weaves' ), 'shop' => __( 'Shop (Add to Cart button)', 'nesavu-weaves' ) ) ) ),
				'scroll'    => array( 'switch', __( 'Swipe carousel on mobile', 'nesavu-weaves' ), 'yes' ),
				'btn'       => array( 'text', __( 'Button text', 'nesavu-weaves' ), 'View All Sarees' ),
				'btn_link'  => array( 'url', __( 'Button link', 'nesavu-weaves' ), '{shop}' ),
			),
		);
	}
}
