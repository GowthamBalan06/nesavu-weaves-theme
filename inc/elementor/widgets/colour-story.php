<?php
/**
 * "One weave, many colours" – big saree photo with colour dots; tap a dot to switch.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Colour story widget.
 */
class MH_Widget_Colour_Story extends MH_Widget {
	protected $view   = 'colour-story';
	protected $layout = array( '', '' );

	public function get_name() {
		return 'mh-colour-story';
	}

	public function get_title() {
		return __( 'NW – One Weave, Many Colours', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-color-picker';
	}

	protected function mh_fields() {
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), 'One weave, many colours' ),
				'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Same weave, same border. Tap a colour to see it.' ),
				'cat'   => array( 'cat', __( 'Category', 'nesavu-weaves' ), '', array( 'desc' => __( 'The design with the most colours in this category is shown automatically.', 'nesavu-weaves' ) ) ),
				'ids'   => array( 'text', __( 'Or pick products (IDs, comma separated)', 'nesavu-weaves' ), '' ),
				'max'   => array( 'number', __( 'Max colours', 'nesavu-weaves' ), 10 ),
			),
		);
	}
}
