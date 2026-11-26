<?php
/**
 * Page hero (label pill, H1, text, trust items) – Contact, FAQ, any page.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Page hero widget.
 */
class MH_Widget_Page_Hero extends MH_Widget {
	protected $view   = 'page-hero';
	protected $layout = array( 'pt-10 pb-10 md:pt-16 md:pb-12', 'bg-surface' );

	public function get_name() {
		return 'mh-page-hero';
	}

	public function get_title() {
		return __( 'NW – Page Hero', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-header';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' ) => array(
				'breadcrumb' => array( 'switch', __( 'Show breadcrumb', 'nesavu-weaves' ), 'yes' ),
				'kicker'     => array( 'text', __( 'Label', 'nesavu-weaves' ), 'Nesavu Weaves' ),
				'title'      => array( 'textarea', __( 'Title (H1)', 'nesavu-weaves' ), 'We Are Happy to Help' ),
				'text'       => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Questions about a saree, your order or delivery? Write to us or chat on WhatsApp.' ),
				'align'      => array( 'select', __( 'Alignment', 'nesavu-weaves' ), 'left', array( 'options' => array( 'left' => __( 'Left', 'nesavu-weaves' ), 'center' => __( 'Center', 'nesavu-weaves' ) ) ) ),
				'items'      => array(
					'repeater',
					__( 'Trust items', 'nesavu-weaves' ),
					array(
						array( 'icon' => 'storefront', 'title' => 'Direct From Elampillai' ),
						array( 'icon' => 'fact_check', 'title' => 'Quality Checked Before Dispatch' ),
						array( 'icon' => 'local_shipping', 'title' => 'Tracked Delivery Across India' ),
					),
					array(
						'fields' => array(
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'verified' ),
							'title' => array( 'text', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
