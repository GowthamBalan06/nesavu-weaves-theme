<?php
/**
 * NW – Try the Look (model line-up)
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * NW – Try the Look (model line-up) widget. Empty photos fall back to the model photos bundled with the theme.
 */
class MH_Widget_Try_Look extends MH_Widget {
	protected $view   = 'try-look';
	protected $layout = array( '', '' );

	public function get_name() {
		return 'mh-try-look';
	}

	public function get_title() {
		return __( 'NW – Try the Look (model line-up)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-person';
	}

	/**
	 * Repeater defaults with bundled photos.
	 *
	 * @return array
	 */
	protected function nw_items() {
		$items = nw_section_defaults( 'look' )['items'];
		foreach ( $items as &$it ) {
			$it['image'] = array( 'url' => $it['image'] );
			if ( isset( $it['link'] ) ) {
				$it['link'] = array( 'url' => $it['link'] );
			}
		}
		return $items;
	}

	protected function mh_fields() {
		$d = nw_section_defaults( 'look' );
		return array(
			__( 'Content', 'nesavu-weaves' ) => array(
				'title'    => array( 'text', __( 'Title', 'nesavu-weaves' ), $d['title'] ),
				'text'     => array( 'textarea', __( 'Text', 'nesavu-weaves' ), $d['text'] ),
				'btn'      => array( 'text', __( 'Second button', 'nesavu-weaves' ), $d['btn'] ),
				'btn_link' => array( 'url', __( 'Second button link', 'nesavu-weaves' ), $d['btn_link'] ),
			),
			__( 'Looks', 'nesavu-weaves' )   => array(
				'items' => array(
					'repeater',
					__( 'Looks (5 works best)', 'nesavu-weaves' ),
					$this->nw_items(),
					array(
						'title'  => 'title',
						'fields' => array(
							'image' => array( 'media', __( 'Model photo (portrait)', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Saree name', 'nesavu-weaves' ), '' ),
							'text'  => array( 'text', __( 'Short line', 'nesavu-weaves' ), '' ),
							'link'  => array( 'url', __( 'Link (product or category)', 'nesavu-weaves' ), '{shop}' ),
						),
					),
				),
			),
		);
	}
}
