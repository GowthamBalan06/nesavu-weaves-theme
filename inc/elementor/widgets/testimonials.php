<?php
/**
 * Testimonials / real brides cards.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Testimonials widget.
 */
class MH_Widget_Testimonials extends MH_Widget {
	protected $view   = 'testimonials';
	protected $layout = array( 'py-16 md:py-24', '' );

	public function get_name() {
		return 'mh-testimonials';
	}

	public function get_title() {
		return __( 'NW – Testimonials (image cards)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Customer Love' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'What Our Customers Say' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Real words from real customers. Replace these sample cards with genuine reviews.' ),
				'align'  => array( 'select', __( 'Heading alignment', 'nesavu-weaves' ), 'center', array( 'options' => array( 'center' => __( 'Center', 'nesavu-weaves' ), 'left' => __( 'Left', 'nesavu-weaves' ) ) ) ),
			),
			__( 'Cards', 'nesavu-weaves' )   => array(
				'items'     => array(
					'repeater',
					__( 'Testimonials', 'nesavu-weaves' ),
					array(
						array( 'place' => 'Sample review', 'rating' => 5, 'quote' => '"Replace this with a real customer review – e.g. a message a customer sent you on WhatsApp or Instagram (ask their permission first)."', 'name' => 'Customer name', 'meta' => 'Saree purchased' ),
						array( 'place' => 'Sample review', 'rating' => 5, 'quote' => '"Only show genuine reviews here. Fake or invented testimonials can break consumer-protection rules and Meta / Google ad policies."', 'name' => 'Customer name', 'meta' => 'Saree purchased' ),
						array( 'place' => 'Sample review', 'rating' => 5, 'quote' => '"Add a photo of the customer wearing the saree (with permission) to make the card stand out."', 'name' => 'Customer name', 'meta' => 'Saree purchased' ),
					),
					array(
						'title'  => 'name',
						'fields' => array(
							'image'  => array( 'media', __( 'Photo', 'nesavu-weaves' ), '' ),
							'place'  => array( 'text', __( 'Location tag', 'nesavu-weaves' ), '' ),
							'rating' => array( 'number', __( 'Stars (0–5)', 'nesavu-weaves' ), 5 ),
							'quote'  => array( 'textarea', __( 'Quote', 'nesavu-weaves' ), '' ),
							'name'   => array( 'text', __( 'Name', 'nesavu-weaves' ), __( 'Customer', 'nesavu-weaves' ) ),
							'meta'   => array( 'text', __( 'Below name', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'show_img'  => array( 'switch', __( 'Show photos', 'nesavu-weaves' ), 'yes' ),
				'link_text' => array( 'text', __( 'Bottom link text', 'nesavu-weaves' ), 'Tag @nesavuweaves on Instagram to be featured' ),
				'link'      => array( 'url', __( 'Bottom link', 'nesavu-weaves' ), '#' ),
			),
		);
	}
}
