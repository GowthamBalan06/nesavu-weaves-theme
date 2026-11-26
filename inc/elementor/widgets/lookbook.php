<?php
/**
 * Lookbook mosaic – customer / styling photos with hover caption & "Shop this saree" link.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Lookbook widget.
 */
class MH_Widget_Lookbook extends MH_Widget {
	protected $view   = 'lookbook';
	protected $layout = array( 'py-12 md:py-space-2xl', 'bg-surface-container-low' );

	public function get_name() {
		return 'mh-lookbook';
	}

	public function get_title() {
		return __( 'NW – Lookbook / Instagram Grid', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-gallery-grid';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker'  => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Styled by You' ),
				'title'   => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Draped in Nesavu Weaves' ),
				'text'    => array( 'textarea', __( 'Text (use *word* for bold)', 'nesavu-weaves' ), 'Wearing a Nesavu saree to a wedding, pooja or festival? Tag *#NesavuWeaves* on Instagram to be featured here.' ),
			),
			__( 'Photos', 'nesavu-weaves' )  => array(
				'items'   => array(
					'repeater',
					__( 'Photos', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Wedding Look', 'title' => 'Soft Silk for the Muhurtham', 'link' => '{shop}' ),
						array( 'label' => 'Festive Look', 'title' => 'Deepavali in Silk Cotton', 'link' => '{shop}' ),
						array( 'label' => 'Reception', 'title' => 'Evening in Zari Butta', 'link' => '{shop}' ),
						array( 'label' => 'Everyday', 'title' => 'Office-Ready Cotton Drape', 'link' => '{shop}' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'image'     => array( 'media', __( 'Photo (square)', 'nesavu-weaves' ), '' ),
							'label'     => array( 'text', __( 'Small label', 'nesavu-weaves' ), '' ),
							'title'     => array( 'text', __( 'Caption', 'nesavu-weaves' ), '' ),
							'link_text' => array( 'text', __( 'Link text', 'nesavu-weaves' ), 'Shop This Saree' ),
							'link'      => array( 'url', __( 'Link (product or category)', 'nesavu-weaves' ), '{shop}' ),
						),
					),
				),
				'columns' => array( 'select', __( 'Columns (desktop)', 'nesavu-weaves' ), '4', array( 'options' => array( '3' => '3', '4' => '4', '6' => '6' ) ) ),
				'btn'      => array( 'text', __( 'Button below (optional)', 'nesavu-weaves' ), 'Follow @nesavuweaves' ),
				'btn_link' => array( 'url', __( 'Button link', 'nesavu-weaves' ), '{instagram}' ),
			),
		);
	}
}
