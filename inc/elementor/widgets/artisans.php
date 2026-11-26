<?php
/**
 * Collection cards: image with tag, title, text, footer meta (left) + highlight (right).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Collection cards widget (kept as "artisans" for compatibility).
 */
class MH_Widget_Artisans extends MH_Widget {
	protected $view   = 'artisans';
	protected $layout = array( 'py-12 md:py-16', 'bg-surface-container-low' );

	public function get_name() {
		return 'mh-artisans';
	}

	public function get_title() {
		return __( 'NW – Image Cards (collections / clusters)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'What We Bring You' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'The Sarees of Elampillai' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'The three kinds of sarees Elampillai and the weaving towns around Salem are loved for.' ),
			),
			__( 'Cards', 'nesavu-weaves' )   => array(
				'items' => array(
					'repeater',
					__( 'Cards', 'nesavu-weaves' ),
					array(
						array( 'tag' => 'Bestseller', 'name' => 'Elampillai Soft Silk Sarees', 'quote' => 'Featherlight silk sarees with rich zari borders and buttas – easy to drape for weddings and long functions.', 'place' => 'Weddings & Festivals', 'highlight' => 'Light Drape', 'link' => '/product-category/silk-sarees/soft-silk/' ),
						array( 'tag' => 'Everyday Elegance', 'name' => 'Silk Cotton Sarees', 'quote' => 'The sheen of silk with the comfort of cotton. A favourite for office, poojas and family visits.', 'place' => 'Office & Daily Wear', 'highlight' => 'Breathable', 'link' => '/product-category/silk-sarees/silk-cotton/' ),
						array( 'tag' => 'Grand Occasions', 'name' => 'Pure Silk (Pattu) Sarees', 'quote' => 'Heavier pattu sarees with contrast borders and grand pallus for muhurtham and receptions.', 'place' => 'Bridal & Muhurtham', 'highlight' => 'Rich Zari', 'link' => '/product-category/silk-sarees/pure-silk-pattu/' ),
					),
					array(
						'title'  => 'name',
						'fields' => array(
							'image'     => array( 'media', __( 'Image', 'nesavu-weaves' ), '' ),
							'tag'       => array( 'text', __( 'Tag on image', 'nesavu-weaves' ), '' ),
							'name'      => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'quote'     => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
							'place'     => array( 'text', __( 'Footer – left', 'nesavu-weaves' ), '' ),
							'highlight' => array( 'text', __( 'Footer – right (maroon)', 'nesavu-weaves' ), '' ),
							'link'      => array( 'url', __( 'Link (optional)', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
