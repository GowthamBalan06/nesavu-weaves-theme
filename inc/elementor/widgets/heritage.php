<?php
/**
 * Brand heritage 50/50 split: image with origin emblem, badge, title, pull quote, text, metrics and two buttons.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Heritage widget.
 */
class MH_Widget_Heritage extends MH_Widget {
	protected $view   = 'heritage';
	protected $layout = array( 'py-12 md:py-space-2xl', 'bg-warm-ivory' );

	public function get_name() {
		return 'mh-heritage';
	}

	public function get_title() {
		return __( 'NW – Heritage Split (image + story)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-image-before-after';
	}

	protected function mh_fields() {
		return array(
			__( 'Image', 'nesavu-weaves' )   => array(
				'image'        => array( 'media', __( 'Image (landscape / tall)', 'nesavu-weaves' ), '' ),
				'emblem_icon'  => array( 'icon', __( 'Emblem icon', 'nesavu-weaves' ), 'token' ),
				'emblem_title' => array( 'text', __( 'Emblem title', 'nesavu-weaves' ), 'Elampillai Weavers' ),
				'emblem_text'  => array( 'text', __( 'Emblem text', 'nesavu-weaves' ), 'Sourced near Salem' ),
				'position'     => array( 'select', __( 'Image side (desktop)', 'nesavu-weaves' ), 'left', array( 'options' => array( 'left' => __( 'Left', 'nesavu-weaves' ), 'right' => __( 'Right', 'nesavu-weaves' ) ) ) ),
			),
			__( 'Story', 'nesavu-weaves' )   => array(
				'badge_icon' => array( 'icon', __( 'Badge icon', 'nesavu-weaves' ), 'history_edu' ),
				'badge'      => array( 'text', __( 'Badge', 'nesavu-weaves' ), 'Rooted in Elampillai' ),
				'title'      => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'What Makes Elampillai Sarees Special?' ),
				'quote'      => array( 'textarea', __( 'Pull quote', 'nesavu-weaves' ), '“A good saree is worn for years and remembered for longer – we pick every one with that in mind.”' ),
				'text'       => array( 'textarea', __( 'Paragraph 1', 'nesavu-weaves' ), 'Elampillai, a weaving town near Salem in Tamil Nadu, has woven sarees for generations. It is best known for soft silk sarees – lighter than traditional pattu, easy to drape and finished with rich zari borders and buttas – and for comfortable silk cotton sarees.' ),
				'text2'      => array( 'textarea', __( 'Paragraph 2', 'nesavu-weaves' ), 'At Nesavu Weaves we buy directly from Elampillai weaving units, check every saree by hand and ship it to your doorstep – so you get genuine Elampillai sarees at fair prices, without visiting the looms yourself.' ),
				'stats'      => array(
					'repeater',
					__( 'Metrics', 'nesavu-weaves' ),
					array(
						array( 'value' => 'Direct', 'label' => 'No Middlemen' ),
						array( 'value' => '100%', 'label' => 'Quality Checked' ),
						array( 'value' => 'Elampillai', 'label' => 'Salem Weaving Cluster' ),
					),
					array(
						'title'  => 'label',
						'fields' => array(
							'value' => array( 'text', __( 'Value', 'nesavu-weaves' ), '100%' ),
							'label' => array( 'text', __( 'Label', 'nesavu-weaves' ), 'Label' ),
						),
					),
				),
				'btn1'       => array( 'text', __( 'Button 1 (maroon)', 'nesavu-weaves' ), 'Read Our Story' ),
				'btn1_link'  => array( 'url', __( 'Button 1 link', 'nesavu-weaves' ), '/our-story/' ),
				'btn2_icon'  => array( 'icon', __( 'Button 2 icon', 'nesavu-weaves' ), 'videocam' ),
				'btn2'       => array( 'text', __( 'Button 2 (outline)', 'nesavu-weaves' ), 'Video Call to See Sarees' ),
				'btn2_link'  => array( 'url', __( 'Button 2 link', 'nesavu-weaves' ), '{whatsapp}' ),
			),
		);
	}
}
