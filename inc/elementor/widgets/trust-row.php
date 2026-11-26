<?php
/**
 * Trust / assurance row – icon + title + text items.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Trust row widget.
 */
class MH_Widget_Trust_Row extends MH_Widget {
	protected $view   = 'trust-row';
	protected $layout = array( 'py-8 md:py-10', 'bg-warm-ivory' );

	public function get_name() {
		return 'mh-trust-row';
	}

	public function get_title() {
		return __( 'NW – Trust Badges Row', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-check-circle';
	}

	protected function mh_fields() {
		return array(
			__( 'Items', 'nesavu-weaves' ) => array(
				'items' => array(
					'repeater',
					__( 'Badges', 'nesavu-weaves' ),
					array(
						array( 'icon' => 'verified_user', 'title' => 'Quality Checked', 'text' => 'Every saree inspected before dispatch' ),
						array( 'icon' => 'loyalty', 'title' => 'Direct from Elampillai', 'text' => 'Sourced from weaving units near Salem' ),
						array( 'icon' => 'handshake', 'title' => 'Fair Prices', 'text' => 'No middlemen between you and the weaving units' ),
						array( 'icon' => 'shield_lock', 'title' => 'Secure Tracked Shipping', 'text' => 'Safely packed and tracked across India' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'verified' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'  => array( 'text', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
