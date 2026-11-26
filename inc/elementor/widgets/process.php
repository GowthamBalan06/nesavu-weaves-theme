<?php
/**
 * Numbered steps row (e.g. "How your saree reaches you").
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Process steps widget.
 */
class MH_Widget_Process extends MH_Widget {
	protected $view   = 'process';
	protected $layout = array( 'py-12 md:py-16', '' );

	public function get_name() {
		return 'mh-process';
	}

	public function get_title() {
		return __( 'NW – Numbered Steps / Milestones', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-time-line';
	}

	protected function mh_fields() {
		return array(
			__( 'Heading', 'nesavu-weaves' ) => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'From Loom to Doorstep' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'How Your Saree Reaches You' ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
			),
			__( 'Steps', 'nesavu-weaves' )   => array(
				'items' => array(
					'repeater',
					__( 'Steps', 'nesavu-weaves' ),
					array(
						array( 'meta' => 'Step 1', 'title' => 'Hand-Picked in Elampillai', 'text' => 'We select designs directly from weaving units near Salem.', 'highlight' => '' ),
						array( 'meta' => 'Step 2', 'title' => 'Quality Checked', 'text' => 'Fabric, zari, border and finishing are inspected one by one.', 'highlight' => '' ),
						array( 'meta' => 'Step 3', 'title' => 'Real Photos', 'text' => 'Photographed in natural light so you see the true colour.', 'highlight' => '' ),
						array( 'meta' => 'Step 4', 'title' => 'Packed with Care', 'text' => 'Folded neatly and packed securely for the journey.', 'highlight' => '' ),
						array( 'meta' => 'Step 5', 'title' => 'Tracked Delivery', 'text' => 'Shipped with a trusted courier, tracking link by email.', 'highlight' => 'yes' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'meta'      => array( 'text', __( 'Small label (e.g. year / step)', 'nesavu-weaves' ), '' ),
							'title'     => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
							'highlight' => array( 'switch', __( 'Highlight (gold border)', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
