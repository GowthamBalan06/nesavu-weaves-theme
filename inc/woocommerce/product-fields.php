<?php
/**
 * Product edit screen: "Saree Details" tab (card label, badges, craft note…).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definitions.
 *
 * @return array
 */
function mh_product_meta_fields() {
	return array(
		'_mh_kicker'         => array( 'text', __( 'Card label (above title)', 'nesavu-weaves' ), __( 'e.g. Soft Silk. Leave empty to use the category name.', 'nesavu-weaves' ) ),
		'_mh_subtitle'       => array( 'text', __( 'Card note (clock line below title)', 'nesavu-weaves' ), __( 'e.g. Lightweight, ready to drape', 'nesavu-weaves' ) ),
		'_mh_badge'          => array( 'text', __( 'Image badge', 'nesavu-weaves' ), __( 'e.g. Best Seller, New Arrival, Festive Pick', 'nesavu-weaves' ) ),
		'_mh_badge_style'    => array( 'select', __( 'Badge colour', 'nesavu-weaves' ), '', array(
				'outline' => __( 'Ivory with gold border', 'nesavu-weaves' ),
				'maroon'  => __( 'Maroon', 'nesavu-weaves' ),
				'gold'    => __( 'Antique gold', 'nesavu-weaves' ),
				'red'     => __( 'Festive red', 'nesavu-weaves' ),
			) ),
		'_mh_badge2'         => array( 'text', __( 'Second image badge (optional)', 'nesavu-weaves' ), __( 'e.g. Ready to Dispatch', 'nesavu-weaves' ) ),
		'_mh_badge2_style'   => array( 'select', __( 'Second badge colour', 'nesavu-weaves' ), '', array(
				'outline' => __( 'Ivory with gold border', 'nesavu-weaves' ),
				'maroon'  => __( 'Maroon', 'nesavu-weaves' ),
				'gold'    => __( 'Antique gold', 'nesavu-weaves' ),
				'red'     => __( 'Festive red', 'nesavu-weaves' ),
			) ),
		'_mh_edition'        => array( 'text', __( 'Product page label (above title)', 'nesavu-weaves' ), __( 'e.g. Elampillai Soft Silk Edition', 'nesavu-weaves' ) ),
		'_mh_gallery_badges' => array( 'textarea', __( 'Gallery badges (one per line)', 'nesavu-weaves' ), __( 'e.g. Sourced from Elampillai', 'nesavu-weaves' ) ),
		'_mh_craft_note'     => array( 'textarea', __( 'Craft note under the gallery', 'nesavu-weaves' ), __( 'Leave empty to use the default from the Customizer.', 'nesavu-weaves' ) ),
		'_mh_story_kicker'   => array( 'text', __( 'Description tab – label', 'nesavu-weaves' ), __( 'e.g. Mythology & Sacred Pigments', 'nesavu-weaves' ) ),
		'_mh_story_title'    => array( 'text', __( 'Description tab – heading', 'nesavu-weaves' ), '' ),
		'_mh_highlights'     => array( 'textarea', __( 'Description highlight cards (icon|title|text per line)', 'nesavu-weaves' ), __( 'e.g. handyman|Double-Warp Korvai|The body and border are woven separately…', 'nesavu-weaves' ) ),
		'_mh_oos_note'       => array( 'text', __( 'Out of stock note', 'nesavu-weaves' ), __( 'e.g. Next loom batch in 2 weeks', 'nesavu-weaves' ) ),
	);
}

add_filter(
	'woocommerce_product_data_tabs',
	function ( $tabs ) {
		$tabs['mh_details'] = array(
			'label'    => __( 'Saree Details', 'nesavu-weaves' ),
			'target'   => 'mh_product_details',
			'class'    => array(),
			'priority' => 15,
		);
		return $tabs;
	}
);

add_action(
	'woocommerce_product_data_panels',
	function () {
		echo '<div id="mh_product_details" class="panel woocommerce_options_panel hidden"><div class="options_group">';
		foreach ( mh_product_meta_fields() as $key => $field ) {
			$args = array(
				'id'          => $key,
				'label'       => $field[1],
				'description' => $field[2],
				'desc_tip'    => (bool) $field[2],
			);
			if ( 'textarea' === $field[0] ) {
				woocommerce_wp_textarea_input( $args + array( 'rows' => 3 ) );
			} elseif ( 'select' === $field[0] ) {
				woocommerce_wp_select( $args + array( 'options' => $field[3] ) );
			} else {
				woocommerce_wp_text_input( $args );
			}
		}
		echo '</div></div>';
	}
);

add_action(
	'woocommerce_admin_process_product_object',
	function ( $product ) {
		// phpcs:disable WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the product save nonce.
		foreach ( mh_product_meta_fields() as $key => $field ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$value = 'textarea' === $field[0] ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
			$product->update_meta_data( $key, $value );
		}
		// phpcs:enable
	}
);
