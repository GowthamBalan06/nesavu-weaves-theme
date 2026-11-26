<?php
/**
 * Home hero – full-bleed editorial image with maroon vignette, badge, two-line title and two buttons.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hero widget.
 */
class MH_Widget_Hero extends MH_Widget {
	protected $view   = 'hero';
	protected $layout = array( 'py-space-xl', 'bg-surface-container-lowest' );

	public function get_name() {
		return 'mh-hero';
	}

	public function get_title() {
		return __( 'NW – Home Hero', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-banner';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' )              => array(
				'badge'     => array( 'text', __( 'Badge', 'nesavu-weaves' ), 'Direct from Elampillai, Salem' ),
				'title'     => array( 'textarea', __( 'Title', 'nesavu-weaves' ), "Elampillai Silk Sarees,\n*Woven for Every Occasion.*", array( 'desc' => __( 'Wrap words in *stars* for the gold italic line. Press Enter for a new line.', 'nesavu-weaves' ) ) ),
				'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Shop soft silk, pure silk and silk cotton sarees from Elampillai, the saree-weaving town near Salem – plus Kerala kasavu sarees. Rich zari borders, real photos and tracked delivery across India.' ),
				'btn1'      => array( 'text', __( 'Button 1 (gold)', 'nesavu-weaves' ), 'Shop All Sarees' ),
				'btn1_link' => array( 'url', __( 'Button 1 link', 'nesavu-weaves' ), '{shop}' ),
				'btn2'      => array( 'text', __( 'Button 2 (outline)', 'nesavu-weaves' ), 'Explore Wedding Sarees' ),
				'btn2_link' => array( 'url', __( 'Button 2 link', 'nesavu-weaves' ), '{shop}' ),
				'align'     => array(
					'select',
					__( 'Text position on mobile', 'nesavu-weaves' ),
					'center',
					array(
						'options' => array(
							'center' => __( 'Centred', 'nesavu-weaves' ),
							'left'   => __( 'Left', 'nesavu-weaves' ),
						),
					),
				),
			),
			__( 'Image', 'nesavu-weaves' )             => array(
				'image'        => array( 'media', __( 'Background image (landscape, about 1920×1080)', 'nesavu-weaves' ), '' ),
				'image_mobile' => array( 'media', __( 'Mobile image (portrait, optional)', 'nesavu-weaves' ), '' ),
				'height'       => array(
					'select',
					__( 'Height', 'nesavu-weaves' ),
					'tall',
					array(
						'options' => array(
							'tall'   => __( 'Tall (design)', 'nesavu-weaves' ),
							'medium' => __( 'Medium', 'nesavu-weaves' ),
						),
					),
				),
			),
			__( 'Trust pillars bar', 'nesavu-weaves' ) => array(
				'pillars' => array(
					'repeater',
					__( 'Pillars under the hero (leave empty to hide)', 'nesavu-weaves' ),
					array(
						array( 'icon' => 'workspace_premium', 'title' => 'Direct from Elampillai', 'text' => 'Sourced from weaving units near Salem' ),
						array( 'icon' => 'verified', 'title' => 'Quality Checked', 'text' => 'Every saree inspected before dispatch' ),
						array( 'icon' => 'design_services', 'title' => 'Fall & Pico on Request', 'text' => 'Ready-to-drape finishing' ),
						array( 'icon' => 'local_shipping', 'title' => 'Free Shipping Above ₹2,999', 'text' => 'Tracked delivery across India' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'workspace_premium' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Title' ),
							'text'  => array( 'text', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
