<?php
/**
 * "Pick a Silk" – bold, colourful category cards in a swipeable row.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Silk picker widget.
 */
class MH_Widget_Silk_Picker extends MH_Widget {
	protected $view   = 'silk-picker';
	protected $layout = array( '', '' );

	public function get_name() {
		return 'mh-silk-picker';
	}

	public function get_title() {
		return __( 'NW – Pick a Silk (category cards)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-slider-push';
	}

	protected function mh_fields() {
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'title'     => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Pick a silk' ),
				'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Every weave has its own feel. Start with the one you love.' ),
				'cats'      => array( 'cats', __( 'Categories (empty = your biggest categories)', 'nesavu-weaves' ), array() ),
				'limit'     => array( 'number', __( 'How many cards', 'nesavu-weaves' ), 6 ),
				'link_text' => array( 'text', __( 'Card link text', 'nesavu-weaves' ), 'See sarees' ),
			),
		);
	}
}
