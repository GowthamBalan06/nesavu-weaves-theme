<?php
/**
 * Dark green concierge banner with steps + image.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Concierge widget.
 */
class MH_Widget_Concierge extends MH_Widget {
	protected $view   = 'concierge';
	protected $layout = array( 'py-16 md:py-20', '' );

	public function get_name() {
		return 'mh-concierge';
	}

	public function get_title() {
		return __( 'NW – Concierge Banner (dark)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-call-to-action';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' )  => array(
				'badge_icon' => array( 'icon', __( 'Badge icon', 'nesavu-weaves' ), 'auto_awesome' ),
				'badge'      => array( 'text', __( 'Badge', 'nesavu-weaves' ), 'Help Choosing' ),
				'title'      => array( 'textarea', __( 'Title', 'nesavu-weaves' ), "Shop With Help on\n*WhatsApp*", array( 'desc' => __( 'Wrap words in *stars* for the gold italic accent.', 'nesavu-weaves' ) ) ),
				'text'       => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Not sure which saree to choose? Send us the occasion, colour and budget on WhatsApp and we will shortlist designs for you – with extra photos or a short video before you order.' ),
				'steps'      => array(
					'repeater',
					__( 'Steps', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Step 01', 'title' => 'Tell Us the Occasion', 'text' => 'Share the event, colour and budget you have in mind.' ),
						array( 'label' => 'Step 02', 'title' => 'Get a Shortlist', 'text' => 'We send photos and videos of matching sarees.' ),
						array( 'label' => 'Step 03', 'title' => 'Pay & Track', 'text' => 'Secure payment link and tracked delivery across India.' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'label' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Step' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), __( 'Title', 'nesavu-weaves' ) ),
							'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'btn1'       => array( 'text', __( 'Button 1 text', 'nesavu-weaves' ), 'Chat on WhatsApp' ),
				'btn1_link'  => array( 'url', __( 'Button 1 link', 'nesavu-weaves' ), '{whatsapp}', array( 'desc' => __( 'Tokens: {whatsapp} {phone} {email} {shop} or any URL / /page-slug/', 'nesavu-weaves' ) ) ),
				'btn2'       => array( 'text', __( 'Button 2 text', 'nesavu-weaves' ), 'Browse All Sarees' ),
				'btn2_link'  => array( 'url', __( 'Button 2 link', 'nesavu-weaves' ), '{shop}' ),
			),
			__( 'Image', 'nesavu-weaves' ) => array(
				'image'     => array( 'media', __( 'Image', 'nesavu-weaves' ), '' ),
				'img_label' => array( 'text', __( 'Caption label', 'nesavu-weaves' ), 'Sample photo' ),
				'img_meta'  => array( 'text', __( 'Caption note', 'nesavu-weaves' ), 'Replace in Elementor' ),
				'img_title' => array( 'text', __( 'Caption title', 'nesavu-weaves' ), 'Soft silk with zari border' ),
			),
		);
	}
}
