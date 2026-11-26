<?php
/**
 * Product category fields (banner, badges) and colour swatches for attributes.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Category field definitions.
 *
 * @return array
 */
function mh_cat_fields() {
	return array(
		'mh_banner_id'   => array( 'image', __( 'Banner image', 'nesavu-weaves' ), __( 'Wide image for the category header (recommended 1600×600). The category thumbnail is used for tiles and menus.', 'nesavu-weaves' ) ),
		'mh_kicker'      => array( 'text', __( 'Header badge', 'nesavu-weaves' ), __( 'e.g. The Sacred Weaves of India • Sarees Archive', 'nesavu-weaves' ) ),
		'mh_badges'      => array( 'textarea', __( 'Header chips (one per line)', 'nesavu-weaves' ), __( 'e.g. Direct From Elampillai', 'nesavu-weaves' ) ),
		'mh_points'      => array( 'textarea', __( 'Header points (one per line)', 'nesavu-weaves' ), __( 'e.g. Blouse piece included', 'nesavu-weaves' ) ),
		'mh_caption'     => array( 'text', __( 'Image caption', 'nesavu-weaves' ), __( 'e.g. Woven in Elampillai, Salem', 'nesavu-weaves' ) ),
		'mh_tile_badge'  => array( 'text', __( 'Tile badge', 'nesavu-weaves' ), __( 'Small badge on the category tile, e.g. New Arrivals', 'nesavu-weaves' ) ),
		'mh_from_price'  => array( 'text', __( 'Starting price (₹)', 'nesavu-weaves' ), __( 'Shown as "From ₹850" on the sub-category tile until real products are added. Once products exist, their lowest price is used automatically. Numbers only, e.g. 850', 'nesavu-weaves' ) ),
		'mh_h1'          => array( 'text', __( 'SEO heading (H1)', 'nesavu-weaves' ), __( 'Main heading on the category page, e.g. Soft Silk Sarees. Wrap a word in *stars* for the gold italic accent. Empty = category name.', 'nesavu-weaves' ) ),
		'mh_seo_title'   => array( 'text', __( 'SEO title', 'nesavu-weaves' ), __( 'Shown in Google and the browser tab (about 50–60 characters). Empty = category name.', 'nesavu-weaves' ) ),
		'mh_seo_desc'    => array( 'textarea', __( 'Meta description', 'nesavu-weaves' ), __( 'Grey text under the title in Google (about 140–160 characters). Empty = the description above.', 'nesavu-weaves' ) ),
		'mh_seo_text'    => array( 'html', __( 'SEO text below products', 'nesavu-weaves' ), __( 'Longer text shown under the product grid (first page only). Basic HTML allowed: <h2>, <p>, <ul>, <li>, <strong>, <a>.', 'nesavu-weaves' ) ),
	);
}

add_action( 'product_cat_add_form_fields', 'mh_cat_add_fields' );
/**
 * Add-term form fields.
 */
function mh_cat_add_fields() {
	wp_nonce_field( 'mh_cat_fields', 'mh_cat_nonce' );
	foreach ( mh_cat_fields() as $key => $field ) {
		echo '<div class="form-field">';
		echo '<label for="' . esc_attr( $key ) . '">' . esc_html( $field[1] ) . '</label>';
		mh_cat_field_input( $key, $field, '' );
		echo '<p>' . esc_html( $field[2] ) . '</p></div>';
	}
}

add_action( 'product_cat_edit_form_fields', 'mh_cat_edit_fields' );
/**
 * Edit-term form fields.
 *
 * @param WP_Term $term Term.
 */
function mh_cat_edit_fields( $term ) {
	wp_nonce_field( 'mh_cat_fields', 'mh_cat_nonce' );
	foreach ( mh_cat_fields() as $key => $field ) {
		echo '<tr class="form-field"><th scope="row"><label for="' . esc_attr( $key ) . '">' . esc_html( $field[1] ) . '</label></th><td>';
		mh_cat_field_input( $key, $field, get_term_meta( $term->term_id, $key, true ) );
		echo '<p class="description">' . esc_html( $field[2] ) . '</p></td></tr>';
	}
}

/**
 * Print a single input.
 *
 * @param string $key   Key.
 * @param array  $field Field.
 * @param mixed  $value Value.
 */
function mh_cat_field_input( $key, $field, $value ) {
	if ( 'textarea' === $field[0] || 'html' === $field[0] ) {
		echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="' . ( 'html' === $field[0] ? 10 : 3 ) . '">' . esc_textarea( $value ) . '</textarea>';
	} elseif ( 'image' === $field[0] ) {
		$src = $value ? wp_get_attachment_image_url( (int) $value, 'medium' ) : '';
		echo '<div class="mh-term-image"><img src="' . esc_url( $src ) . '" style="max-width:240px;height:auto;display:' . ( $src ? 'block' : 'none' ) . ';margin-bottom:8px;border-radius:4px"/>';
		echo '<input type="hidden" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"/>';
		echo '<button type="button" class="button mh-term-image-pick">' . esc_html__( 'Choose image', 'nesavu-weaves' ) . '</button> ';
		echo '<button type="button" class="button-link mh-term-image-remove">' . esc_html__( 'Remove', 'nesavu-weaves' ) . '</button></div>';
	} else {
		echo '<input type="text" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '"/>';
	}
}

add_action( 'created_product_cat', 'mh_save_cat_fields' );
add_action( 'edited_product_cat', 'mh_save_cat_fields' );
/**
 * Save category fields.
 *
 * @param int $term_id Term ID.
 */
function mh_save_cat_fields( $term_id ) {
	if ( ! isset( $_POST['mh_cat_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mh_cat_nonce'] ) ), 'mh_cat_fields' ) ) {
		return;
	}
	foreach ( mh_cat_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw   = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		if ( 'html' === $field[0] ) {
			$value = current_user_can( 'unfiltered_html' ) ? $raw : wp_kses_post( $raw );
		} else {
			$value = 'textarea' === $field[0] ? sanitize_textarea_field( $raw ) : ( 'image' === $field[0] ? absint( $raw ) : sanitize_text_field( $raw ) );
		}
		if ( $value ) {
			update_term_meta( $term_id, $key, $value );
		} else {
			delete_term_meta( $term_id, $key );
		}
	}
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( ! in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) ) {
			return;
		}
		wp_enqueue_media();
		wp_add_inline_script(
			'jquery-core',
			"jQuery(function($){\$(document).on('click','.mh-term-image-pick',function(e){e.preventDefault();var w=\$(this).closest('.mh-term-image');var f=wp.media({title:'Choose image',multiple:false,library:{type:'image'}});f.on('select',function(){var a=f.state().get('selection').first().toJSON();w.find('input').val(a.id);w.find('img').attr('src',(a.sizes&&a.sizes.medium?a.sizes.medium.url:a.url)).show();});f.open();});\$(document).on('click','.mh-term-image-remove',function(e){e.preventDefault();var w=\$(this).closest('.mh-term-image');w.find('input').val('');w.find('img').hide();});});"
		);
	}
);

/* ------------------------------------------------------------------
 * Colour swatches for attribute terms (pa_colour / pa_color …).
 * WooCommerce 10.9+ has its own "visual" colour field – the theme uses it
 * when present and only adds its own field on older versions.
 * ------------------------------------------------------------------ */

/**
 * Is this an attribute taxonomy that holds colours?
 *
 * @param string $taxonomy Taxonomy.
 * @return bool
 */
function mh_is_colour_taxonomy( $taxonomy ) {
	return 0 === strpos( $taxonomy, 'pa_' ) && (bool) preg_match( '/colou?r|shade/i', $taxonomy );
}

add_action(
	'admin_init',
	function () {
		if ( class_exists( 'Automattic\WooCommerce\Internal\ProductAttributes\VisualAttributeTermMeta' ) || ! function_exists( 'wc_get_attribute_taxonomies' ) ) {
			return;
		}
		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$taxonomy = 'pa_' . $attribute->attribute_name;
			if ( ! mh_is_colour_taxonomy( $taxonomy ) ) {
				continue;
			}
			add_action(
				$taxonomy . '_add_form_fields',
				function () {
					echo '<div class="form-field"><label for="mh_color">' . esc_html__( 'Swatch colour', 'nesavu-weaves' ) . '</label><input type="color" name="mh_color" id="mh_color" value="#6b1124"/></div>';
				}
			);
			add_action(
				$taxonomy . '_edit_form_fields',
				function ( $term ) {
					$value = get_term_meta( $term->term_id, 'mh_color', true );
					echo '<tr class="form-field"><th><label for="mh_color">' . esc_html__( 'Swatch colour', 'nesavu-weaves' ) . '</label></th><td><input type="color" name="mh_color" id="mh_color" value="' . esc_attr( $value ? $value : '#6b1124' ) . '"/></td></tr>';
				}
			);
			$save = function ( $term_id ) {
				// phpcs:ignore WordPress.Security.NonceVerification.Missing -- core term screen nonce.
				if ( isset( $_POST['mh_color'] ) ) {
					update_term_meta( $term_id, 'mh_color', sanitize_hex_color( wp_unslash( $_POST['mh_color'] ) ) ); // phpcs:ignore
				}
			};
			add_action( 'created_' . $taxonomy, $save );
			add_action( 'edited_' . $taxonomy, $save );
		}
	}
);

/**
 * Hex colour for an attribute term.
 *
 * @param WP_Term $term Term.
 * @return string
 */
function mh_term_color( $term ) {
	foreach ( array( 'color', 'mh_color' ) as $key ) {
		$value = get_term_meta( $term->term_id, $key, true );
		if ( $value && preg_match( '/^#[0-9a-f]{3,8}$/i', $value ) ) {
			return $value;
		}
	}
	$names = array(
		'maroon'   => '#6b1124',
		'arakku'   => '#911b2b',
		'red'      => '#a3182b',
		'crimson'  => '#8c1129',
		'gold'     => '#c59b27',
		'mustard'  => '#d4a017',
		'haldi'    => '#eec14b',
		'yellow'   => '#eec14b',
		'green'    => '#163c31',
		'emerald'  => '#1e4338',
		'mayil'    => '#0f5257',
		'peacock'  => '#0f5257',
		'blue'     => '#1b263b',
		'midnight' => '#1b263b',
		'navy'     => '#1b263b',
		'pink'     => '#e89ca5',
		'gulabi'   => '#e89ca5',
		'rani'     => '#c2185b',
		'magenta'  => '#b0185d',
		'purple'   => '#5b2a6e',
		'violet'   => '#5b2a6e',
		'orange'   => '#d9661f',
		'ivory'    => '#fbf9f5',
		'cream'    => '#f3e9d2',
		'white'    => '#ffffff',
		'black'    => '#1b1c1a',
		'grey'     => '#9e9e9e',
		'silver'   => '#c0c0c0',
		'beige'    => '#d8c3a5',
		'brown'    => '#6d4c41',
		'wine'     => '#5a0f22',
	);
	$slug = strtolower( $term->slug . ' ' . $term->name );
	foreach ( $names as $needle => $hex ) {
		if ( false !== strpos( $slug, $needle ) ) {
			return $hex;
		}
	}
	return '#dbdad6';
}

/* ------------------------------------------------------------------
 * Category tile helpers (parent category page: "From ₹…" and picture fallback).
 * ------------------------------------------------------------------ */

/**
 * Lowest price for a category tile.
 *
 * Order: lowest price of published products in the category (and its children),
 * then the "Starting price" field, then the lowest "Starting price" of its sub-categories.
 *
 * @param int $term_id Category ID.
 * @return float 0 when unknown.
 */
function mh_term_from_price( $term_id ) {
	global $wpdb;
	$term_id = (int) $term_id;
	if ( ! $term_id ) {
		return 0;
	}
	$children = get_term_children( $term_id, 'product_cat' );
	$children = is_wp_error( $children ) ? array() : $children;
	$ids      = implode( ',', array_map( 'absint', array_merge( array( $term_id ), $children ) ) );
	$lookup   = $wpdb->prefix . 'wc_product_meta_lookup';
	// phpcs:ignore WordPress.DB.DirectDatabaseQuery, WordPress.DB.PreparedSQL.InterpolatedNotPrepared
	$min = (float) $wpdb->get_var( "SELECT MIN(l.min_price) FROM {$lookup} l INNER JOIN {$wpdb->posts} p ON p.ID = l.product_id INNER JOIN {$wpdb->term_relationships} tr ON tr.object_id = l.product_id INNER JOIN {$wpdb->term_taxonomy} tt ON tt.term_taxonomy_id = tr.term_taxonomy_id WHERE tt.term_id IN ({$ids}) AND l.min_price > 0 AND p.post_status = 'publish'" );
	if ( $min > 0 ) {
		return $min;
	}
	$own = (float) get_term_meta( $term_id, 'mh_from_price', true );
	if ( $own > 0 ) {
		return $own;
	}
	$lowest = 0;
	foreach ( $children as $child_id ) {
		$value = (float) get_term_meta( (int) $child_id, 'mh_from_price', true );
		if ( $value > 0 && ( ! $lowest || $value < $lowest ) ) {
			$lowest = $value;
		}
	}
	return $lowest;
}

/**
 * Picture for a category tile: its own picture, else the first product's photo, else the parent's picture.
 *
 * @param WP_Term $term Category.
 * @return int Attachment ID (0 = use placeholder).
 */
function mh_term_tile_image( $term ) {
	// 1. The category's own picture (only if the image file really exists).
	$thumb = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	if ( $thumb && wp_get_attachment_image_src( $thumb ) ) {
		return $thumb;
	}
	// 2. The theme's bundled photo for this category.
	$file = '/assets/images/nesavu-photos/cats/' . $term->slug . '.jpg';
	if ( file_exists( MH_DIR . $file ) ) {
		return MH_URI . $file;
	}
	// 3. A photo of a product in this category (or its sub-categories).
	$ids = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'no_found_rows'  => true,
			'meta_key'       => '_thumbnail_id', // phpcs:ignore WordPress.DB.SlowDBQuery
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery
				array(
					'taxonomy'         => 'product_cat',
					'terms'            => (int) $term->term_id,
					'include_children' => true,
				),
			),
		)
	);
	if ( $ids ) {
		$image = (int) get_post_thumbnail_id( (int) $ids[0] );
		if ( $image ) {
			return $image;
		}
	}
	// 4. The parent category's picture.
	if ( $term->parent ) {
		$parent = get_term( (int) $term->parent, 'product_cat' );
		if ( $parent && ! is_wp_error( $parent ) ) {
			return mh_term_tile_image( $parent );
		}
	}
	return 0;
}
