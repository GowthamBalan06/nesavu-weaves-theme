<?php
/**
 * Visit us: map (Google embed or stylised) + place cards.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Visit widget.
 */
class MH_Widget_Visit extends MH_Widget {
	protected $view   = 'visit';
	protected $layout = array( 'py-14 md:py-20', 'bg-surface-container-low' );

	public function get_name() {
		return 'mh-visit';
	}

	public function get_title() {
		return __( 'NW – Visit / Map', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-google-maps';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker'   => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Where We Are' ),
				'title'    => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Based in Salem, Shipping Across India' ),
				'text'     => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'We are an online store – there is no walk-in showroom. Orders are packed in Salem and shipped by tracked courier to your door.' ),
				'btn'      => array( 'text', __( 'Directions button', 'nesavu-weaves' ), 'View on Google Maps' ),
				'btn_link' => array( 'url', __( 'Directions link', 'nesavu-weaves' ), 'https://maps.google.com/?q=Elampillai,+Salem' ),
			),
			__( 'Map', 'nesavu-weaves' )     => array(
				'map'       => array( 'textarea', __( 'Google Maps embed URL (optional)', 'nesavu-weaves' ), '', array( 'desc' => __( 'Google Maps → Share → Embed a map → copy only the src="…" link. Empty = decorative map.', 'nesavu-weaves' ) ) ),
				'pin'       => array( 'text', __( 'Pin label', 'nesavu-weaves' ), 'Nesavu Weaves' ),
				'landmark1' => array( 'text', __( 'Landmark 1', 'nesavu-weaves' ), 'Elampillai' ),
				'landmark2' => array( 'text', __( 'Landmark 2', 'nesavu-weaves' ), 'Salem' ),
				'card_kick' => array( 'text', __( 'Map card label', 'nesavu-weaves' ), 'Sourcing' ),
				'card_title' => array( 'text', __( 'Map card title', 'nesavu-weaves' ), 'Elampillai Weaving Town' ),
				'card_text' => array( 'text', __( 'Map card text', 'nesavu-weaves' ), 'Sarees sourced directly from local weaving units.' ),
			),
			__( 'Cards', 'nesavu-weaves' )   => array(
				'items' => array(
					'repeater',
					__( 'Place cards', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Sourcing', 'title' => 'Direct From Elampillai', 'text' => 'We pick designs directly from weaving units near Salem.' ),
						array( 'label' => 'Quality', 'title' => 'Checked by Hand', 'text' => 'Every saree is inspected for weave, colour and zari before packing.' ),
						array( 'label' => 'Video Call', 'title' => 'See It Before You Buy', 'text' => 'Ask on WhatsApp for extra photos or a short video of any saree.' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'image' => array( 'media', __( 'Image', 'nesavu-weaves' ), '' ),
							'label' => array( 'text', __( 'Small label', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), __( 'Title', 'nesavu-weaves' ) ),
							'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
