<?php
/**
 * Maroon call-to-action banner.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * CTA banner widget.
 */
class MH_Widget_Cta_Banner extends MH_Widget {
	protected $view   = 'cta-banner';
	protected $layout = array( 'py-8 md:py-10', '' );

	public function get_name() {
		return 'mh-cta-banner';
	}

	public function get_title() {
		return __( 'NW – CTA Banner (maroon)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' ) => array(
				'style'     => array( 'select', __( 'Colour', 'nesavu-weaves' ), 'maroon', array( 'options' => array( 'maroon' => __( 'Maroon', 'nesavu-weaves' ), 'green' => __( 'Green', 'nesavu-weaves' ) ) ) ),
				'kicker'    => array( 'text', __( 'Label', 'nesavu-weaves' ), 'We Are Here to Help' ),
				'title'     => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Have a Question Not Answered Here?' ),
				'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Message us on WhatsApp for more photos, a quick video of any saree, or help with your order. We usually reply within a few hours.' ),
				'btn1'      => array( 'text', __( 'Button 1', 'nesavu-weaves' ), 'Chat with Us on WhatsApp' ),
				'btn1_link' => array( 'url', __( 'Button 1 link', 'nesavu-weaves' ), '{whatsapp}', array( 'desc' => __( 'Tokens: {whatsapp} {phone} {email} {shop}', 'nesavu-weaves' ) ) ),
				'btn1_icon' => array( 'icon', __( 'Button 1 icon', 'nesavu-weaves' ), 'whatsapp' ),
				'btn2'      => array( 'text', __( 'Button 2', 'nesavu-weaves' ), 'Call Us' ),
				'btn2_icon' => array( 'icon', __( 'Button 2 icon', 'nesavu-weaves' ), 'call' ),
				'btn2_link' => array( 'url', __( 'Button 2 link', 'nesavu-weaves' ), '{phone}' ),
				'note'      => array( 'text', __( 'Note (empty = opening hours)', 'nesavu-weaves' ), '' ),
			),
		);
	}
}
