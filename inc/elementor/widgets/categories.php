<?php
/**
 * Shop by Category – arched (jharokha) image cards.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Categories widget.
 */
class MH_Widget_Categories extends MH_Widget {
	protected $view   = 'categories';
	protected $layout = array( 'py-12 md:py-space-2xl', 'bg-warm-ivory' );

	public function get_name() {
		return 'mh-categories';
	}

	public function get_title() {
		return __( 'NW – Shop by Category (arches)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Curated Collections' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Shop Sarees by Category' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'From featherlight soft silk sarees for weddings to breathable silk cotton and cotton sarees for office and daily wear – find the right drape for every occasion.' ),
				'align'  => array( 'select', __( 'Heading alignment', 'nesavu-weaves' ), 'center', array( 'options' => array( 'center' => __( 'Center', 'nesavu-weaves' ), 'left' => __( 'Left', 'nesavu-weaves' ) ) ) ),
			),
			__( 'Cards', 'nesavu-weaves' )   => array(
				'columns' => array( 'select', __( 'Columns (desktop)', 'nesavu-weaves' ), '4', array( 'options' => array( '3' => '3', '4' => '4' ) ) ),
				'items'   => array(
					'repeater',
					__( 'Cards', 'nesavu-weaves' ),
					array(
						array( 'title' => 'Soft Silk Sarees', 'text' => 'Rich zari and graceful drapes', 'mobile' => 'Soft Silk' ),
						array( 'title' => 'Cotton Sarees', 'text' => 'Light, breathable everyday comfort', 'mobile' => 'Cotton' ),
						array( 'title' => 'Kerala Sarees', 'text' => 'Kasavu, set mundu and tissue styles', 'mobile' => 'Kerala Collection' ),
						array( 'title' => 'Bridal Sarees', 'text' => 'Beautiful drapes for weddings', 'mobile' => 'Bridal' ),
						array( 'title' => 'Occasional Sarees', 'text' => 'Elegant styles for special occasions', 'mobile' => 'Occasional' ),
						array( 'title' => 'Designer Sarees', 'text' => 'Distinctive statement styles', 'mobile' => 'Designer' ),
						array( 'title' => 'Handloom Soft Silk Sarees', 'text' => 'Traditional soft silk styles', 'mobile' => 'Handloom Soft Silk' ),
						array( 'title' => "Men's Veshti & Shirt Combos", 'text' => 'Matching looks for singles and families', 'mobile' => 'Veshti Combos' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'cat'    => array( 'cat', __( 'Product category (fills link & image)', 'nesavu-weaves' ), '' ),
							'image'  => array( 'media', __( 'Image (portrait 3:4) – leave empty to use the category image', 'nesavu-weaves' ), '' ),
							'title'  => array( 'text', __( 'Title', 'nesavu-weaves' ), __( 'Category', 'nesavu-weaves' ) ),
							'text'   => array( 'text', __( 'Subtitle (desktop)', 'nesavu-weaves' ), '' ),
							'mobile' => array( 'text', __( 'Short label (mobile)', 'nesavu-weaves' ), '' ),
							'cta'    => array( 'text', __( 'Link text (empty = "Explore {title}")', 'nesavu-weaves' ), '' ),
							'link'   => array( 'url', __( 'Link (leave empty to use the category)', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
