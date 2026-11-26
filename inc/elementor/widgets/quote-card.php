<?php
/**
 * Founder / brand quote card with signature panel.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Quote card widget.
 */
class MH_Widget_Quote_Card extends MH_Widget {
	protected $view   = 'quote-card';
	protected $layout = array( 'py-8 md:py-12', '' );

	public function get_name() {
		return 'mh-quote-card';
	}

	public function get_title() {
		return __( 'NW – Quote Card (founder message)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-blockquote';
	}

	protected function mh_fields() {
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'quote'     => array( 'textarea', __( 'Quote', 'nesavu-weaves' ), '“None of this would exist without my family, who backed me without a second thought, and my friend, who believed in this idea before I did. Every saree we send out carries a little of their faith.”' ),
				'name'      => array( 'text', __( 'Name', 'nesavu-weaves' ), 'Founder, Nesavu Weaves' ),
				'role'      => array( 'text', __( 'Role / line', 'nesavu-weaves' ), '' ),
				'seal'      => array( 'text', __( 'Seal text', 'nesavu-weaves' ), 'Our Promise' ),
				'signature' => array( 'text', __( 'Signature (italic)', 'nesavu-weaves' ), 'Nesavu Weaves' ),
				'sign_note' => array( 'text', __( 'Under signature', 'nesavu-weaves' ), 'Honest sarees, honest prices' ),
			),
		);
	}
}
