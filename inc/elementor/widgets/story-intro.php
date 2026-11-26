<?php
/**
 * Our Story hero card: 3-line title, text, stats row and arched image with caption + badge.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Story intro widget.
 */
class MH_Widget_Story_Intro extends MH_Widget {
	protected $view   = 'story-intro';
	protected $layout = array( 'pt-5 pb-12 md:pb-16', '' );

	public function get_name() {
		return 'mh-story-intro';
	}

	public function get_title() {
		return __( 'NW – Story Hero (title + arch image)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function mh_fields() {
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'crumb'   => array( 'switch', __( 'Show breadcrumb', 'nesavu-weaves' ), 'yes' ),
				'title'   => array( 'textarea', __( 'Title (*gold italic*, Enter = new line)', 'nesavu-weaves' ), "Our Story\n*From night shifts*\nto Nesavu Weaves" ),
				'text'    => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'For four years, my days began when the city went to sleep. I worked night shifts at a corporate job – steady, safe, and slowly draining. On 14 August, I walked away from it. No business plan, no backup idea. Just a feeling that I had to build something of my own.' ),
				'stats'   => array(
					'repeater',
					__( 'Stats', 'nesavu-weaves' ),
					array(
						array( 'value' => 'Elampillai', 'label' => 'Weaving Town, Salem' ),
						array( 'value' => 'Direct', 'label' => 'From Weaving Units' ),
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
			__( 'Image', 'nesavu-weaves' )   => array(
				'image'       => array( 'media', __( 'Image (portrait)', 'nesavu-weaves' ), '' ),
				'img_kicker'  => array( 'text', __( 'Caption label', 'nesavu-weaves' ), 'Nesavu Weaves' ),
				'img_caption' => array( 'text', __( 'Caption', 'nesavu-weaves' ), 'Built one saree at a time' ),
				'badge_title' => array( 'text', __( 'Badge title', 'nesavu-weaves' ), 'Quality Checked' ),
				'badge_text'  => array( 'text', __( 'Badge text', 'nesavu-weaves' ), 'Every saree inspected by us' ),
			),
		);
	}
}
