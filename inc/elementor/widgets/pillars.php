<?php
/**
 * Promise strip: icon + title + text items in one bordered card, optional stats row below.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Pillars widget.
 */
class MH_Widget_Pillars extends MH_Widget {
	protected $view   = 'pillars';
	protected $layout = array( 'py-10 md:py-14', 'bg-surface-container-low' );

	public function get_name() {
		return 'mh-pillars';
	}

	public function get_title() {
		return __( 'NW – Promise Strip (+ optional stats)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-info-box';
	}

	protected function mh_fields() {
		return array(
			__( 'Promises', 'nesavu-weaves' ) => array(
				'items' => array(
					'repeater',
					__( 'Items', 'nesavu-weaves' ),
					array(
						array( 'icon' => 'verified', 'title' => 'Direct from Elampillai', 'text' => 'Sourced from weaving units near Salem – no middlemen.' ),
						array( 'icon' => 'fact_check', 'title' => 'Checked by Hand', 'text' => 'Every saree inspected for weaving and colour defects.' ),
						array( 'icon' => 'handshake', 'title' => 'Fair & Honest Prices', 'text' => 'Clear prices, fabric details and real photos.' ),
						array( 'icon' => 'published_with_changes', 'title' => 'Damage Protection', 'text' => 'Replacement or refund for damaged or wrong sarees (unboxing video needed).' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'verified' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'stats' => array(
					'repeater',
					__( 'Stats row (optional – use real numbers only)', 'nesavu-weaves' ),
					array(),
					array(
						'title'  => 'label',
						'fields' => array(
							'value' => array( 'text', __( 'Value', 'nesavu-weaves' ), '' ),
							'label' => array( 'text', __( 'Label', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
