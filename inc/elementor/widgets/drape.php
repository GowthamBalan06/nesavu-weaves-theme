<?php
/**
 * NW – Feel the Drape
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * NW – Feel the Drape widget. Empty photos fall back to the model photos bundled with the theme.
 */
class MH_Widget_Drape extends MH_Widget {
	protected $view   = 'drape';
	protected $layout = array( '', '' );

	public function get_name() {
		return 'mh-drape';
	}

	public function get_title() {
		return __( 'NW – Feel the Drape', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-image-rollover';
	}

	/**
	 * Repeater defaults with bundled photos.
	 *
	 * @return array
	 */
	protected function nw_items() {
		$items = nw_section_defaults( 'drape' )['items'];
		foreach ( $items as &$it ) {
			$it['image'] = array( 'url' => $it['image'] );
			if ( isset( $it['link'] ) ) {
				$it['link'] = array( 'url' => $it['link'] );
			}
		}
		return $items;
	}

	protected function mh_fields() {
		$d = nw_section_defaults( 'drape' );
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'title'    => array( 'text', __( 'Title', 'nesavu-weaves' ), $d['title'] ),
				'text'     => array( 'textarea', __( 'Text', 'nesavu-weaves' ), $d['text'] ),
				'btn'      => array( 'text', __( 'Button', 'nesavu-weaves' ), $d['btn'] ),
				'btn_link' => array( 'url', __( 'Button link ({whatsapp} = your WhatsApp)', 'nesavu-weaves' ), $d['btn_link'] ),
			),
			__( 'Points', 'nesavu-weaves' )  => array(
				'items' => array(
					'repeater',
					__( 'Points', 'nesavu-weaves' ),
					$this->nw_items(),
					array(
						'title'  => 'title',
						'fields' => array(
							'image' => array( 'media', __( 'Photo (landscape)', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
		);
	}
}
