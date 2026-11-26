<?php
/**
 * Story split: narrative, quote, stats + staggered images.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story split widget.
 */
class MH_Widget_Story_Split extends MH_Widget {
	protected $view   = 'story-split';
	protected $layout = array( 'py-16 lg:py-24', '' );

	public function get_name() {
		return 'mh-story-split';
	}

	public function get_title() {
		return __( 'NW – Story Text + Images', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-column';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' )   => array(
				'kicker'     => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Our Story' ),
				'title'      => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'From the Looms of Elampillai to Your Doorstep' ),
				'lead'       => array( 'textarea', __( 'Lead paragraph', 'nesavu-weaves' ), 'Nesavu Weaves is an online saree store from Salem. We work directly with weaving units in Elampillai, a saree-weaving town known for soft silk and silk-cotton sarees.' ),
				'text'       => array( 'textarea', __( 'Paragraph', 'nesavu-weaves' ), 'We choose every design ourselves, check each saree by hand, and describe the fabric and zari honestly – so you know exactly what you are buying before it reaches your home.' ),
				'quote'      => array( 'textarea', __( 'Quote', 'nesavu-weaves' ), '“We only send out a saree we would happily gift to our own family.”' ),
				'quote_name' => array( 'text', __( 'Quote name', 'nesavu-weaves' ), 'Gowtham B' ),
				'quote_role' => array( 'text', __( 'Quote role', 'nesavu-weaves' ), 'Founder, Nesavu Weaves' ),
				'stats'      => array(
					'repeater',
					__( 'Stats', 'nesavu-weaves' ),
					array(
						array( 'value' => '100+', 'label' => 'Designs Online' ),
						array( 'value' => '100%', 'label' => 'Secure Prepaid' ),
						array( 'value' => 'Pan-India', 'label' => 'Tracked Delivery' ),
					),
					array(
						'title'  => 'value',
						'fields' => array(
							'value' => array( 'text', __( 'Value', 'nesavu-weaves' ), '' ),
							'label' => array( 'text', __( 'Label', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
			__( 'Images', 'nesavu-weaves' ) => array(
				'image'      => array( 'media', __( 'Main image', 'nesavu-weaves' ), '' ),
				'caption'    => array( 'text', __( 'Main caption', 'nesavu-weaves' ), 'Elampillai, Salem' ),
				'image2'     => array( 'media', __( 'Overlay image', 'nesavu-weaves' ), '' ),
				'caption2'   => array( 'text', __( 'Overlay caption', 'nesavu-weaves' ), 'Border & zari detail' ),
				'image_side' => array( 'select', __( 'Images side', 'nesavu-weaves' ), 'right', array( 'options' => array( 'left' => __( 'Left', 'nesavu-weaves' ), 'right' => __( 'Right', 'nesavu-weaves' ) ) ) ),
			),
		);
	}
}
