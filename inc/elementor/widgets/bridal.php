<?php
/**
 * NW – Bridal Collection
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * NW – Bridal Collection widget. Empty photos fall back to the model photos bundled with the theme.
 */
class MH_Widget_Bridal extends MH_Widget {
	protected $view   = 'bridal';
	protected $layout = array( '', '' );

	public function get_name() {
		return 'mh-bridal';
	}

	public function get_title() {
		return __( 'NW – Bridal Collection', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-heart';
	}

	/**
	 * Repeater defaults with bundled photos.
	 *
	 * @return array
	 */
	protected function nw_items() {
		$items = nw_section_defaults( 'bridal' )['items'];
		foreach ( $items as &$it ) {
			$it['image'] = array( 'url' => $it['image'] );
			if ( isset( $it['link'] ) ) {
				$it['link'] = array( 'url' => $it['link'] );
			}
		}
		return $items;
	}

	protected function mh_fields() {
		$d = nw_section_defaults( 'bridal' );
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'title'    => array( 'text', __( 'Title', 'nesavu-weaves' ), $d['title'] ),
				'text'     => array( 'textarea', __( 'Text', 'nesavu-weaves' ), $d['text'] ),
				'image'    => array( 'media', __( 'Main photo (portrait)', 'nesavu-weaves' ), $d['image'] ),
				'btn'      => array( 'text', __( 'Button', 'nesavu-weaves' ), $d['btn'] ),
				'btn_link' => array( 'url', __( 'Button link ({cat:bridal-sarees} = Bridal category)', 'nesavu-weaves' ), $d['btn_link'] ),
			),
			__( 'Small photos', 'nesavu-weaves' ) => array(
				'items' => array(
					'repeater',
					__( 'Small photos (3)', 'nesavu-weaves' ),
					$this->nw_items(),
					array(
						'title'  => 'title',
						'fields' => array(
							'image' => array( 'media', __( 'Photo', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Label', 'nesavu-weaves' ), '' ),
							'link'  => array( 'url', __( 'Link', 'nesavu-weaves' ), '{shop}' ),
						),
					),
				),
			),
		);
	}
}
