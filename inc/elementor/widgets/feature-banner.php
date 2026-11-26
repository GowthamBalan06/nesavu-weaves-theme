<?php
/**
 * Feature banner card (e.g. "Kerala Kasavu Collection") – text left, image right.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Feature banner widget.
 */
class MH_Widget_Feature_Banner extends MH_Widget {
	protected $view   = 'feature-banner';
	protected $layout = array( 'py-8 md:py-12', 'bg-[#FAF6EE]' );

	public function get_name() {
		return 'mh-feature-banner';
	}

	public function get_title() {
		return __( 'NW – Feature Banner Card', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	protected function mh_fields() {
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'kicker'    => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Kerala Kasavu Collection' ),
				'title'     => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Kerala Kasavu Sarees & Set Mundu — Off-White and Gold' ),
				'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Classic cream sarees with shimmering golden kasavu borders, tissue kasavu sarees and two-piece set mundu (mundum neriyathum) – made for Onam, Vishu, temple visits and weddings.' ),
				'btn'       => array( 'text', __( 'Button text', 'nesavu-weaves' ), 'Shop Kerala Sarees' ),
				'btn_link'  => array( 'url', __( 'Button link', 'nesavu-weaves' ), '{shop}' ),
				'image'     => array( 'media', __( 'Image (square)', 'nesavu-weaves' ), '' ),
				'img_label' => array( 'text', __( 'Label on the image (mobile)', 'nesavu-weaves' ), '' ),
			),
		);
	}
}
