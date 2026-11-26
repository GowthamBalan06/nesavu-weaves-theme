<?php
/**
 * Section heading (label, title with italic accent, divider, text).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Section heading widget.
 */
class MH_Widget_Section_Heading extends MH_Widget {
	protected $view   = 'section-heading';
	protected $layout = array( 'pt-14 md:pt-20 pb-0', '' );

	public function get_name() {
		return 'mh-section-heading';
	}

	public function get_title() {
		return __( 'NW – Section Heading', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-t-letter';
	}

	protected function mh_fields() {
		return array(
			__( 'Text', 'nesavu-weaves' ) => array(
				'kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Our Collections' ),
				'title'  => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Section *Title*', array( 'desc' => __( 'Wrap words in *stars* for the italic accent.', 'nesavu-weaves' ) ) ),
				'text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
				'align'  => array( 'select', __( 'Alignment', 'nesavu-weaves' ), 'center', array( 'options' => array( 'center' => __( 'Center', 'nesavu-weaves' ), 'left' => __( 'Left', 'nesavu-weaves' ) ) ) ),
			),
		);
	}
}
