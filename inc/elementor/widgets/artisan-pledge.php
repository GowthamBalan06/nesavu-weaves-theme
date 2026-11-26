<?php
/**
 * Artisan pledge: arch portrait + quote, text and cluster cards.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Artisan pledge widget.
 */
class MH_Widget_Artisan_Pledge extends MH_Widget {
	protected $view   = 'artisan-pledge';
	protected $layout = array( 'py-16 md:py-24', '' );

	public function get_name() {
		return 'mh-artisan-pledge';
	}

	public function get_title() {
		return __( 'NW – Artisan Pledge (image + cards)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-image-box';
	}

	protected function mh_fields() {
		return array(
			__( 'Portrait & Quote', 'nesavu-weaves' ) => array(
				'image'      => array( 'media', __( 'Portrait image', 'nesavu-weaves' ), '' ),
				'quote'      => array( 'textarea', __( 'Quote', 'nesavu-weaves' ), '"Each saree takes days of careful work on the loom. We want every customer to feel that care when they open the parcel."' ),
				'name'       => array( 'text', __( 'Name', 'nesavu-weaves' ), 'Weaving partner' ),
				'role'       => array( 'text', __( 'Role', 'nesavu-weaves' ), 'Elampillai, Salem' ),
				'tag'        => array( 'text', __( 'Tag', 'nesavu-weaves' ), 'Sample quote – replace' ),
				'image_side' => array( 'select', __( 'Image side', 'nesavu-weaves' ), 'left', array( 'options' => array( 'left' => __( 'Left', 'nesavu-weaves' ), 'right' => __( 'Right', 'nesavu-weaves' ) ) ) ),
			),
			__( 'Text', 'nesavu-weaves' )             => array(
				'badge_icon' => array( 'icon', __( 'Badge icon', 'nesavu-weaves' ), 'handshake' ),
				'badge'      => array( 'text', __( 'Badge', 'nesavu-weaves' ), 'Direct Sourcing' ),
				'title'      => array( 'textarea', __( 'Title', 'nesavu-weaves' ), "Sourced Directly:\n*From the Loom to Your Home*", array( 'desc' => __( 'Wrap words in *stars* for the italic accent.', 'nesavu-weaves' ) ) ),
				'text'       => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'We buy directly from weaving units in Elampillai instead of through big wholesalers. That keeps prices fair for you and supports the local weaving community.' ),
				'items'      => array(
					'repeater',
					__( 'Cards', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Soft Silk', 'title' => 'Elampillai Soft Silk', 'text' => 'Lightweight, easy-to-drape silk sarees with rich zari borders.', 'meta' => 'Daily & festive wear', 'icon' => 'location_on' ),
						array( 'label' => 'Silk Cotton', 'title' => 'Silk Cotton Sarees', 'text' => 'Breathable blends that keep the sheen of silk with cotton comfort.', 'meta' => 'Office & occasion wear', 'icon' => 'location_on' ),
						array( 'label' => 'Pattu', 'title' => 'Pure Silk (Pattu)', 'text' => 'Heavier silk sarees with grand pallus for weddings and functions.', 'meta' => 'Wedding & muhurtham', 'icon' => 'location_on' ),
						array( 'label' => 'Cotton', 'title' => 'Cotton Sarees', 'text' => 'Comfortable cotton sarees for everyday wear, easy to wash at home.', 'meta' => 'Everyday comfort', 'icon' => 'location_on' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'location_on' ),
							'label' => array( 'text', __( 'Small label', 'nesavu-weaves' ), '' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), __( 'Title', 'nesavu-weaves' ) ),
							'text'  => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
							'meta'  => array( 'text', __( 'Bottom note', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'link_text'  => array( 'text', __( 'Link text', 'nesavu-weaves' ), 'Read Our Story' ),
				'link'       => array( 'url', __( 'Link', 'nesavu-weaves' ), '/our-story/' ),
			),
		);
	}
}
