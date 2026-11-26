<?php
/**
 * One-click demo import (Appearance → Nesavu Setup).
 *
 * Steps run one after another over AJAX so slow image downloads never time out:
 * images → terms → products → pages → menus → finish.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

require_once MH_DIR . '/inc/admin/demo-data.php';

/**
 * Steps and labels.
 *
 * @return array
 */
function mh_demo_steps() {
	return array(
		'images'   => __( 'Importing your Nesavu photos', 'nesavu-weaves' ),
		'terms'    => __( 'Creating categories, sub-categories & attributes', 'nesavu-weaves' ),
		'products' => __( 'Creating 20 demo sarees with photos', 'nesavu-weaves' ),
		'pages'    => __( 'Creating pages (Home, Our Story, Contact, FAQ, Policies)', 'nesavu-weaves' ),
		'menus'    => __( 'Building header mega menu & footer menus', 'nesavu-weaves' ),
		'finish'   => __( 'Finishing setup', 'nesavu-weaves' ),
	);
}

add_action( 'wp_ajax_mh_demo_step', 'mh_ajax_demo_step' );
/**
 * Run a single import step.
 */
function mh_ajax_demo_step() {
	check_ajax_referer( 'mh_demo', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => __( 'Not allowed.', 'nesavu-weaves' ) ) );
	}
	if ( ! class_exists( 'WooCommerce' ) ) {
		wp_send_json_error( array( 'message' => __( 'Please install and activate WooCommerce first.', 'nesavu-weaves' ) ) );
	}
	wc_set_time_limit( 120 );
	$step   = isset( $_POST['step'] ) ? sanitize_key( wp_unslash( $_POST['step'] ) ) : '';
	$offset = isset( $_POST['offset'] ) ? absint( $_POST['offset'] ) : 0;

	switch ( $step ) {
		case 'images':
			$result = mh_demo_import_images( $offset );
			break;
		case 'terms':
			$result = mh_demo_import_terms();
			break;
		case 'products':
			$result = mh_demo_import_products( $offset );
			break;
		case 'pages':
			$result = mh_demo_import_pages();
			break;
		case 'menus':
			$result = mh_demo_import_menus();
			break;
		case 'finish':
			$result = mh_demo_finish();
			break;
		default:
			wp_send_json_error( array( 'message' => 'Unknown step' ) );
	}
	wp_send_json_success( $result );
}

/* ---------------------------------------------------------------------
 * Images
 * ------------------------------------------------------------------ */

/**
 * Placeholder ratio for an image key.
 *
 * @param string $key Key.
 * @return string
 */
function mh_demo_image_ratio( $key ) {
	if ( in_array( $key, array( 'n_feature', 'n_look_1', 'n_look_2', 'n_look_3', 'n_look_4' ), true ) ) {
		return 'square';
	}
	if ( in_array( $key, array( 'n_hero', 'n_heritage', 'n_map', 'n_about_1', 'n_about_2' ), true ) ) {
		return 'wide';
	}
	if ( 0 === strpos( $key, 'c_' ) || 0 === strpos( $key, 'mega_' ) && 'mega_banner' !== $key ) {
		return 'square';
	}
	if ( 0 === strpos( $key, 'b_' ) || in_array( $key, array( 'a_hero', 'ct_courtyard', 'mega_banner' ), true ) ) {
		return 'wide';
	}
	if ( in_array( $key, array( 'ct_loom', 'ct_suite', 'h_concierge', 'login' ), true ) ) {
		return 'landscape';
	}
	return 'portrait';
}

/**
 * Attachment for a bundled placeholder (created once per ratio).
 *
 * @param string $ratio Ratio.
 * @return int
 */
function mh_demo_placeholder_attachment( $ratio ) {
	$ids = (array) get_option( 'mh_demo_placeholders', array() );
	if ( ! empty( $ids[ $ratio ] ) && get_post( $ids[ $ratio ] ) ) {
		return (int) $ids[ $ratio ];
	}
	$file = MH_DIR . '/assets/images/placeholder-' . $ratio . '.jpg';
	$id   = mh_demo_sideload_file( $file, 'meenatchi-dummy-' . $ratio . '.jpg', __( 'Dummy image', 'nesavu-weaves' ) );
	if ( $id ) {
		$ids[ $ratio ] = $id;
		update_option( 'mh_demo_placeholders', $ids, false );
	}
	return (int) $id;
}

/**
 * Copy a local file into the media library.
 *
 * @param string $path  Path.
 * @param string $name  File name.
 * @param string $title Title.
 * @return int
 */
function mh_demo_sideload_file( $path, $name, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = wp_tempnam( $name );
	if ( ! $tmp || ! copy( $path, $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => $name,
			'tmp_name' => $tmp,
		),
		0,
		$title
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	update_post_meta( $id, '_mh_demo', 1 );
	return (int) $id;
}

/**
 * Import a batch of the bundled Nesavu photos into the Media Library (no internet needed).
 *
 * @param int $offset Offset.
 * @return array
 */
function mh_demo_import_images( $offset ) {
	$all   = require MH_DIR . '/inc/admin/demo-images.php';
	$keys  = array_keys( $all );
	$batch = array_slice( $keys, $offset, 8 );
	foreach ( $batch as $key ) {
		mh_demo_bundled_img( $key );
	}
	$next = $offset + count( $batch );
	return array(
		'next'    => $next < count( $keys ) ? $next : null,
		'total'   => count( $keys ),
		'message' => '',
	);
}

/**
 * Import a theme-bundled photo (path relative to assets/images/nesavu-photos/) into the Media Library once.
 *
 * @param string $rel   Relative path, e.g. "cats/kasavu-sarees.jpg".
 * @param string $title Media title.
 * @return int Attachment ID (0 if the file is missing).
 */
function mh_demo_bundled_file( $rel, $title = '' ) {
	$rel  = ltrim( (string) $rel, '/' );
	$file = MH_DIR . '/assets/images/nesavu-photos/' . $rel;
	if ( ! $rel || false !== strpos( $rel, '..' ) || ! file_exists( $file ) ) {
		return 0;
	}
	$done = (array) get_option( 'mh_demo_files', array() );
	$key  = $rel . '@' . (int) filesize( $file ); // A replaced photo (new size) is imported again.
	if ( ! empty( $done[ $key ] ) && get_post( $done[ $key ] ) ) {
		return (int) $done[ $key ];
	}
	$name  = 'nesavu-' . sanitize_title( str_replace( '/', '-', preg_replace( '/\.jpg$/', '', $rel ) ) ) . '.jpg';
	$title = $title ? $title : ucwords( str_replace( array( '-', '_', '/' ), ' ', preg_replace( '/\.jpg$/', '', $rel ) ) );
	$id    = mh_demo_sideload_file( $file, $name, $title );
	if ( $id ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $title );
		$done[ $key ] = $id;
		update_option( 'mh_demo_files', $done, false );
	}
	return (int) $id;
}

/**
 * Attachment for a design image key (bundled photo).
 *
 * @param string $key Key.
 * @return int
 */
function mh_demo_bundled_img( $key ) {
	$all = require MH_DIR . '/inc/admin/demo-images.php';
	if ( ! isset( $all[ $key ] ) ) {
		return 0;
	}
	$id = mh_demo_bundled_file( $all[ $key ] );
	if ( $id ) {
		$done         = (array) get_option( 'mh_demo_images', array() );
		$done[ $key ] = $id;
		update_option( 'mh_demo_images', $done, false );
	}
	return $id;
}

/**
 * Attachment ID for a demo image key.
 *
 * @param string $key Key.
 * @return int
 */
function mh_demo_img( $key ) {
	if ( ! $key ) {
		return 0;
	}
	$bundled = mh_demo_bundled_img( $key ); // Your own bundled photo always wins over images from older demo imports.
	if ( $bundled ) {
		return $bundled;
	}
	$done = (array) get_option( 'mh_demo_images', array() );
	if ( ! empty( $done[ $key ] ) && get_post( $done[ $key ] ) && ! mh_demo_is_placeholder( $done[ $key ] ) ) {
		return (int) $done[ $key ];
	}
	// No bundled photo for this key → bundled sample saree photo instead of a grey placeholder.
	$fallback = mh_demo_sample_for_key( $key );
	if ( $fallback ) {
		$id = mh_demo_sample_img( $fallback[0], $fallback[1] );
		if ( $id ) {
			return $id;
		}
	}
	return mh_demo_placeholder_attachment( mh_demo_image_ratio( $key ) );
}

/**
 * Which bundled sample photo replaces a design image that could not be downloaded.
 *
 * @param string $key Demo image key.
 * @return array|null [ sample, view ] – view 1–3, or 'wide' for the 1600×900 spread.
 */
function mh_demo_sample_for_key( $key ) {
	$map = array(
		// Wide banners / hero.
		'n_hero'        => array( 'p01', 'wide' ),
		'n_heritage'    => array( 'p05', 'wide' ),
		'n_map'         => array( 'p03', 'wide' ),
		'n_about_1'     => array( 'p12', 'wide' ),
		'n_about_2'     => array( 'p06', 'wide' ),
		'b_sarees'      => array( 'p07', 'wide' ),
		'b_kanchipuram' => array( 'p02', 'wide' ),
		'b_wedding'     => array( 'p12', 'wide' ),
		'a_hero'        => array( 'p09', 'wide' ),
		'ct_courtyard'  => array( 'p11', 'wide' ),
		'mega_banner'   => array( 'p04', 'wide' ),
		// Portrait.
		'n_mega'        => array( 'p11', 1 ),
		'n_cat_1'       => array( 'p01', 1 ),
		'n_cat_2'       => array( 'p02', 1 ),
		'n_cat_3'       => array( 'p06', 1 ),
		'n_cat_4'       => array( 'p16', 1 ),
		'n_cat_5'       => array( 'p03', 1 ),
		'n_cat_6'       => array( 'p12', 1 ),
		'n_cat_7'       => array( 'p09', 1 ),
		'n_cat_8'       => array( 'p18', 1 ),
		'n_about_3'     => array( 'p05', 3 ),
		'n_about_4'     => array( 'p08', 2 ),
		'n_about_6'     => array( 'p11', 3 ),
		'n_login'       => array( 'p12', 1 ),
		// Square / landscape.
		'n_feature'     => array( 'p17', 3 ),
		'n_look_1'      => array( 'p04', 2 ),
		'n_look_2'      => array( 'p09', 2 ),
		'n_look_3'      => array( 'p13', 2 ),
		'n_look_4'      => array( 'p15', 2 ),
		'c_softsilk'    => array( 'p01', 2 ),
		'c_cotton'      => array( 'p16', 2 ),
		'c_chettinad'   => array( 'p15', 2 ),
		'c_muhurtham'   => array( 'p11', 2 ),
		'c_reception'   => array( 'p04', 2 ),
		'c_mens'        => array( 'p19', 3 ),
		'h_concierge'   => array( 'p10', 2 ),
		'ct_loom'       => array( 'p05', 2 ),
		'ct_suite'      => array( 'p14', 2 ),
		'login'         => array( 'p12', 2 ),
	);
	return isset( $map[ $key ] ) ? $map[ $key ] : null;
}

/**
 * URL for a demo image key.
 *
 * @param string $key  Key.
 * @param string $size Size.
 * @return string
 */
function mh_demo_img_url( $key, $size = 'full' ) {
	$id  = mh_demo_img( $key );
	$url = $id ? wp_get_attachment_image_url( $id, $size ) : '';
	return $url ? $url : mh_placeholder( mh_demo_image_ratio( $key ) );
}

/**
 * Bundled sample saree photo (assets/images/demo-sarees/sample-pNN-N.jpg) as a media library item.
 * Works offline (no download) – replace these images with your own product photos.
 *
 * @param string $sample Sample key, e.g. p01.
 * @param int    $n      View 1–3.
 * @param string $title  Media title.
 * @return int Attachment id (0 if the file is missing).
 */
function mh_demo_sample_img( $sample, $n = 1, $title = '' ) {
	$key  = 'wide' === $n ? 'wide-' . sanitize_key( $sample ) : sanitize_key( $sample ) . '-' . (int) $n;
	$done = (array) get_option( 'mh_demo_samples_v3', array() );
	if ( ! empty( $done[ $key ] ) && get_post( $done[ $key ] ) ) {
		return (int) $done[ $key ];
	}
	$file = MH_DIR . '/assets/images/demo-sarees/sample-' . $key . '.jpg';
	if ( ! file_exists( $file ) ) {
		return 0;
	}
	if ( ! $title && function_exists( 'mh_demo_products' ) ) {
		foreach ( mh_demo_products() as $product ) {
			if ( isset( $product['sample'] ) && $product['sample'] === $sample ) {
				$title = $product['name'];
				break;
			}
		}
	}
	/* translators: 1: product name 2: view number */
	$label = $title ? sprintf( __( 'Photo – %1$s (%2$s)', 'nesavu-weaves' ), $title, $n ) : sprintf( __( 'Saree photo %s', 'nesavu-weaves' ), $key );
	$id    = mh_demo_sideload_file( $file, 'nesavu-sample-' . $key . '.jpg', $label );
	if ( $id ) {
		update_post_meta( $id, '_wp_attachment_image_alt', $title ? $title : __( 'Saree photo', 'nesavu-weaves' ) );
		update_post_meta( $id, '_mh_demo_sample', 1 );
		$done[ $key ] = $id;
		update_option( 'mh_demo_samples_v3', $done, false );
	}
	return (int) $id;
}

/**
 * Is this attachment one of the plain grey demo placeholders (remote image could not be downloaded)?
 *
 * @param int $id Attachment id.
 * @return bool
 */
function mh_demo_is_placeholder( $id ) {
	return ! $id || in_array( (int) $id, array_map( 'intval', (array) get_option( 'mh_demo_placeholders', array() ) ), true );
}

/**
 * Sample photo used for a category when its demo image could not be downloaded.
 *
 * @param string $slug Category slug.
 * @return string Sample key or ''.
 */
function mh_demo_category_sample( $slug ) {
	$map = array(
		'silk-sarees'          => 'p05',
		'soft-silk'            => 'p01',
		'pure-silk-pattu'      => 'p02',
		'silk-cotton'          => 'p06',
		'semi-silk'            => 'p13',
		'cotton-sarees'        => 'p16',
		'handloom-cotton'      => 'p16',
		'daily-wear-cotton'    => 'p15',
		'office-wear-cotton'   => 'p15',
		'kerala-sarees'        => 'p03',
		'kasavu-sarees'        => 'p03',
		'set-mundu'            => 'p17',
		'tissue-kasavu'        => 'p08',
		'colour-border-kasavu' => 'p11',
		'wedding-occasion'     => 'p12',
		'bridal-silk'          => 'p12',
		'muhurtham'            => 'p11',
		'festive-wear'         => 'p09',
		'gifting'              => 'p04',
		'mens-wear'            => 'p18',
		'veshti-shirt-sets'    => 'p18',
		'silk-veshti'          => 'p19',
		'cotton-dhoti'         => 'p20',
	);
	return isset( $map[ $slug ] ) ? $map[ $slug ] : '';
}

/* ---------------------------------------------------------------------
 * Terms
 * ------------------------------------------------------------------ */

/**
 * Create attributes and categories.
 *
 * @return array
 */
function mh_demo_import_terms() {
	// Attributes.
	foreach ( mh_demo_attributes() as $slug => $attribute ) {
		$taxonomy = wc_attribute_taxonomy_name( $slug );
		$attr_id  = wc_attribute_taxonomy_id_by_name( $slug );
		if ( $attr_id ) {
			$current = wc_get_attribute( $attr_id );
			// Labels from the previous demo are renamed (your own renamed labels are kept).
			if ( $current && in_array( $current->name, array( 'Pure Craft Fabric', 'Heritage Colourways', 'Sacred Occasion', 'Weave' ), true ) ) {
				wc_update_attribute( $attr_id, array( 'name' => $attribute[0] ) );
			}
		}
		if ( ! $attr_id ) {
			wc_create_attribute(
				array(
					'name'         => $attribute[0],
					'slug'         => $slug,
					'type'         => 'select',
					'order_by'     => 'menu_order',
					'has_archives' => false,
				)
			);
		}
		if ( ! taxonomy_exists( $taxonomy ) ) {
			register_taxonomy( $taxonomy, array( 'product' ), array( 'hierarchical' => false ) );
		}
		foreach ( $attribute[1] as $order => $term_name ) {
			$term = term_exists( $term_name, $taxonomy );
			if ( ! $term ) {
				$term = wp_insert_term( $term_name, $taxonomy );
			}
			if ( ! is_wp_error( $term ) && 'colour' === $slug ) {
				$fake = (object) array(
					'term_id' => (int) $term['term_id'],
					'slug'    => sanitize_title( $term_name ),
					'name'    => $term_name,
				);
				update_term_meta( (int) $term['term_id'], 'mh_color', mh_term_color( $fake ) );
				if ( ! get_term_meta( (int) $term['term_id'], 'color', true ) ) {
					update_term_meta( (int) $term['term_id'], 'color', mh_term_color( $fake ) );
				}
			}
			if ( ! is_wp_error( $term ) ) {
				update_term_meta( (int) $term['term_id'], 'order', $order );
			}
		}
	}
	delete_transient( 'wc_attribute_taxonomies' );

	// Categories + sub-categories: the final Nesavu catalogue (inc/admin/catalog-data.php), with photos.
	mh_catalog_apply_terms();
	return array( 'next' => null );
}

/**
 * Create / update a product category.
 *
 * @param string $slug   Slug.
 * @param array  $data   Data.
 * @param int    $parent Parent ID.
 * @param int    $order  Order.
 * @return int
 */
function mh_demo_term( $slug, $data, $parent, $order ) {
	$existing = get_term_by( 'slug', $slug, 'product_cat' );
	if ( $existing ) {
		$term_id = $existing->term_id;
		// Refresh name / text / parent of categories created by an earlier demo import (never touches your own categories).
		if ( get_term_meta( $term_id, 'mh_demo', true ) || in_array( $slug, array( 'soft-silk', 'silk-cotton', 'cotton-sarees', 'bridal-silk', 'veshti-shirt-sets' ), true ) ) {
			update_term_meta( $term_id, 'mh_demo', 1 );
			wp_update_term(
				$term_id,
				'product_cat',
				array(
					'name'        => $data['name'],
					'parent'      => $parent,
					'description' => isset( $data['desc'] ) ? $data['desc'] : '',
				)
			);
		}
	} else {
		$term = wp_insert_term(
			$data['name'],
			'product_cat',
			array(
				'slug'        => $slug,
				'parent'      => $parent,
				'description' => isset( $data['desc'] ) ? $data['desc'] : '',
			)
		);
		if ( is_wp_error( $term ) ) {
			return 0;
		}
		$term_id = $term['term_id'];
		update_term_meta( $term_id, 'mh_demo', 1 );
	}
	$thumb = ! empty( $data['image'] ) ? mh_demo_img( $data['image'] ) : 0;
	if ( mh_demo_is_placeholder( $thumb ) && mh_demo_category_sample( $slug ) ) {
		$thumb = mh_demo_sample_img( mh_demo_category_sample( $slug ), 1 ); // Remote image unavailable → bundled sample saree.
	}
	if ( $thumb ) {
		update_term_meta( $term_id, 'thumbnail_id', $thumb );
	}
	if ( ! empty( $data['banner'] ) ) {
		update_term_meta( $term_id, 'mh_banner_id', mh_demo_img( $data['banner'] ) );
	}
	if ( ! empty( $data['meta'] ) ) {
		foreach ( $data['meta'] as $key => $value ) {
			update_term_meta( $term_id, $key, $value );
		}
	}
	if ( ! empty( $data['seo'] ) && function_exists( 'mh_seo_set_term' ) ) {
		mh_seo_set_term( (int) $term_id, $data['seo'] ); // Fills only empty SEO fields – your own edits are kept.
	}
	update_term_meta( $term_id, 'order', $order );
	return (int) $term_id;
}

/* ---------------------------------------------------------------------
 * Products
 * ------------------------------------------------------------------ */

/**
 * Old demo category slug → slug in the final catalogue (inc/admin/catalog-data.php).
 *
 * @return array
 */
function mh_demo_cat_map() {
	return array(
		'soft-silk'          => 'kanchi-style-soft-silk',
		'bridal-silk'        => 'samudrika-vastrakala',
		'pure-silk-pattu'    => 'elite-silk',
		'festive-wear'       => 'luxury-soft-silk',
		'muhurtham'          => 'banarasi-semi-silk-cotton',
		'silk-cotton'        => 'silver-silk-cotton',
		'semi-silk'          => 'party-wear-semi-silk',
		'gifting'            => 'art-silk',
		'office-wear-cotton' => 'kalyani-cotton',
		'handloom-cotton'    => 'kanchi-cotton',
		'daily-wear-cotton'  => 'malmal-cotton-silk',
		'veshti-shirt-sets'  => 'combo-single',
		'silk-veshti'        => 'combo-couple',
		'cotton-dhoti'       => 'combo-single',
	);
}

/**
 * Create demo products in batches.
 *
 * @param int $offset Offset.
 * @return array
 */
function mh_demo_import_products( $offset ) {
	$products = mh_demo_products();
	if ( 0 === (int) $offset ) {
		mh_demo_remove_legacy( $products );
	}
	$batch    = array_slice( $products, $offset, 3 );
	foreach ( $batch as $data ) {
		mh_demo_create_product( $data );
	}
	$next = $offset + count( $batch );
	return array(
		'next'  => $next < count( $products ) ? $next : null,
		'total' => count( $products ),
	);
}

/**
 * Remove products / categories left over from an older demo import
 * (only items the importer created – your own products are never touched).
 *
 * @param array $products Current demo products.
 */
function mh_demo_remove_legacy( $products ) {
	$keep = array();
	foreach ( $products as $data ) {
		$keep[] = isset( $data['slug'] ) ? $data['slug'] : sanitize_title( $data['name'] );
	}
	$old = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_mh_demo', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => 1, // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $old as $id ) {
		if ( ! in_array( get_post_field( 'post_name', $id ), $keep, true ) ) {
			$product = wc_get_product( $id );
			if ( $product ) {
				$product->delete( true );
			}
		}
	}
	if ( function_exists( 'mh_demo_legacy_categories' ) ) {
		$final = function_exists( 'mh_catalog_all_slugs' ) ? mh_catalog_all_slugs() : array();
		foreach ( mh_demo_legacy_categories() as $slug ) { // Children first, parents last.
			if ( in_array( $slug, $final, true ) ) {
				continue; // Part of the final catalogue.
			}
			$term = get_term_by( 'slug', $slug, 'product_cat' );
			if ( $term ) {
				$children = get_term_children( $term->term_id, 'product_cat' );
				$count    = (int) $term->count;
				if ( ! $count && ( ! $children || is_wp_error( $children ) ) ) {
					wp_delete_term( $term->term_id, 'product_cat' );
				}
			}
		}
	}
	wc_delete_product_transients();
}

/**
 * Build WC attribute objects.
 *
 * @param array $attrs     slug => term names.
 * @param array $variation Variation attribute slugs => term names.
 * @param array $custom    Custom (non-taxonomy) attributes name => value.
 * @return WC_Product_Attribute[]
 */
function mh_demo_attributes_objects( $attrs, $variation = array(), $custom = array() ) {
	$objects  = array();
	$position = 0;
	foreach ( array_merge( $attrs, $variation ) as $slug => $names ) {
		$taxonomy = wc_attribute_taxonomy_name( $slug );
		$ids      = array();
		foreach ( (array) $names as $name ) {
			$term = get_term_by( 'name', $name, $taxonomy );
			if ( $term ) {
				$ids[] = $term->term_id;
			}
		}
		if ( ! $ids ) {
			continue;
		}
		$attribute = new WC_Product_Attribute();
		$attribute->set_id( wc_attribute_taxonomy_id_by_name( $slug ) );
		$attribute->set_name( $taxonomy );
		$attribute->set_options( $ids );
		$attribute->set_position( $position++ );
		$attribute->set_visible( true );
		$attribute->set_variation( isset( $variation[ $slug ] ) );
		$objects[ $taxonomy ] = $attribute;
	}
	foreach ( $custom as $name => $value ) {
		$attribute = new WC_Product_Attribute();
		$attribute->set_name( $name );
		$attribute->set_options( array( $value ) );
		$attribute->set_position( $position++ );
		$attribute->set_visible( true );
		$attribute->set_variation( false );
		$objects[ sanitize_title( $name ) ] = $attribute;
	}
	return $objects;
}

/**
 * Create a single product (skips existing ones by slug).
 *
 * @param array $data Data.
 * @return int
 */
function mh_demo_create_product( $data ) {
	$slug     = isset( $data['slug'] ) ? $data['slug'] : sanitize_title( $data['name'] );
	$existing = get_page_by_path( $slug, OBJECT, 'product' );
	if ( $existing && get_post_meta( $existing->ID, '_mh_demo', true ) && 'nw3' !== get_post_meta( $existing->ID, '_mh_demo_v', true ) ) {
		$old = wc_get_product( $existing->ID ); // Product from an older demo version – rebuild it.
		if ( $old ) {
			$old->delete( true );
		}
		$existing = null;
	}
	if ( $existing ) {
		// Demo product from an earlier import that still has the old "dummy product" text → refresh its texts only (photos, prices and stock are kept).
		$current = wc_get_product( $existing->ID );
		if ( $current && get_post_meta( $existing->ID, '_mh_demo', true ) && false !== stripos( $current->get_description() . ' ' . $current->get_short_description(), 'dummy product' ) ) {
			if ( ! empty( $data['short'] ) ) {
				$current->set_short_description( $data['short'] );
			}
			$current->set_description( isset( $data['desc'] ) ? $data['desc'] : mh_demo_product_description( $data ) );
			$current->save();
		}
		return $existing->ID;
	}
	$is_variable = ! empty( $data['variable'] );
	$product     = $is_variable ? new WC_Product_Variable() : new WC_Product_Simple();
	$product->set_name( $data['name'] );
	$product->set_slug( $slug );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_featured( ! empty( $data['featured'] ) );
	$product->set_short_description( isset( $data['short'] ) ? $data['short'] : 'Sourced directly from a weaving unit in Elampillai, near Salem, and checked by us before dispatch.' );
	$product->set_description( isset( $data['desc'] ) ? $data['desc'] : mh_demo_product_description( $data ) );
	$product->set_sku( 'NW-' . strtoupper( substr( md5( $slug ), 0, 6 ) ) );

	$cat_ids = array();
	$cat_map = mh_demo_cat_map();
	$cat_src = array();
	foreach ( $data['cats'] as $cat_slug ) {
		$cat_src[] = isset( $cat_map[ $cat_slug ] ) ? $cat_map[ $cat_slug ] : $cat_slug;
	}
	foreach ( array_unique( $cat_src ) as $cat_slug ) {
		$term = get_term_by( 'slug', $cat_slug, 'product_cat' );
		if ( $term ) {
			$cat_ids[] = $term->term_id;
		}
	}
	$product->set_category_ids( $cat_ids );

	if ( ! empty( $data['sample'] ) ) {
		// Bundled sample saree photos (main + 2 gallery views) – no download needed, replace them with your own photos.
		$images = array();
		for ( $n = 1; $n <= 3; $n++ ) {
			$images[] = mh_demo_sample_img( $data['sample'], $n, $data['name'] );
		}
	} else {
		$images = array_map( 'mh_demo_img', isset( $data['images'] ) ? $data['images'] : array() );
	}
	$images = array_values( array_filter( $images ) );
	if ( $images ) {
		$product->set_image_id( $images[0] );
		$product->set_gallery_image_ids( array_slice( $images, 1 ) );
	}

	$product->set_attributes( mh_demo_attributes_objects( $data['attrs'], $is_variable ? $data['variable'] : array(), isset( $data['custom'] ) ? $data['custom'] : array() ) );

	if ( ! $is_variable ) {
		$regular = ! empty( $data['regular'] ) ? $data['regular'] : $data['price'];
		$product->set_regular_price( (string) $regular );
		if ( ! empty( $data['regular'] ) ) {
			$product->set_sale_price( (string) $data['price'] );
		}
		$stock = isset( $data['stock'] ) ? $data['stock'] : 'instock';
		if ( 'instock' === $stock ) {
			$product->set_manage_stock( true );
			$product->set_stock_quantity( wp_rand( 2, 12 ) );
		} else {
			$product->set_stock_status( $stock );
		}
	}

	foreach ( $data['meta'] as $key => $value ) {
		$product->update_meta_data( $key, $value );
	}
	$product->update_meta_data( '_mh_demo', 1 );
	$product->update_meta_data( '_mh_demo_v', 'nw3' );
	$product_id = $product->save();

	if ( $is_variable ) {
		foreach ( $data['variable'] as $slug_attr => $names ) {
			$taxonomy = wc_attribute_taxonomy_name( $slug_attr );
			foreach ( $names as $index => $name ) {
				$term = get_term_by( 'name', $name, $taxonomy );
				if ( ! $term ) {
					continue;
				}
				$variation = new WC_Product_Variation();
				$variation->set_parent_id( $product_id );
				$variation->set_attributes( array( $taxonomy => $term->slug ) );
				$variation->set_regular_price( (string) $data['regular'] );
				$variation->set_sale_price( (string) $data['price'] );
				$variation->set_manage_stock( true );
				$variation->set_stock_quantity( 0 === $index ? 3 : wp_rand( 1, 6 ) );
				if ( ! empty( $data['variation_samples'][ $name ] ) ) {
					$variation->set_image_id( mh_demo_sample_img( $data['variation_samples'][ $name ], 1 ) );
				}
				$variation->save();
			}
		}
		WC_Product_Variable::sync( $product_id );
		$variable = wc_get_product( $product_id );
		$first    = $variable->get_children();
		if ( $first ) {
			$default = wc_get_product( $first[0] );
			$variable->set_default_attributes( $default->get_attributes() );
			$variable->save();
		}
	}

	if ( ! empty( $data['reviews'] ) ) {
		foreach ( $data['reviews'] as $review ) {
			$comment_id = wp_insert_comment(
				array(
					'comment_post_ID'      => $product_id,
					'comment_author'       => $review[0],
					'comment_author_email' => sanitize_title( $review[0] ) . '@example.com',
					'comment_content'      => $review[2],
					'comment_type'         => 'review',
					'comment_approved'     => 1,
				)
			);
			if ( $comment_id ) {
				update_comment_meta( $comment_id, 'rating', $review[1] );
				update_comment_meta( $comment_id, 'verified', 1 );
			}
		}
		WC_Comments::clear_transients( $product_id );
	}
	return (int) $product_id;
}

/* ---------------------------------------------------------------------
 * Pages
 * ------------------------------------------------------------------ */

/**
 * Create a page if missing.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $content  Content.
 * @param string $template Page template.
 * @return int
 */
function mh_demo_page( $slug, $title, $content = '', $template = '' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		$id = $page->ID;
		$update = array( 'ID' => $id );
		if ( 'publish' !== $page->post_status ) {
			$update['post_status'] = 'publish';
		}
		$old_demo = in_array( md5( $page->post_content ), mh_demo_legacy_hashes(), true ) || get_post_meta( $id, '_mh_demo_md5', true ) === md5( $page->post_content );
		if ( $content && ( ! trim( $page->post_content ) || $old_demo || ( 'privacy-policy' === $slug && false !== strpos( $page->post_content, 'wp-block' ) && false !== strpos( $page->post_content, 'Suggested text' ) ) ) ) {
			$update['post_content'] = $content;
			$update['post_title']   = $title;
		}
		if ( count( $update ) > 1 ) {
			wp_update_post( $update );
		}
	} else {
		$id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_name'    => $slug,
				'post_content' => $content,
			)
		);
	}
	if ( $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	if ( $content && get_post_field( 'post_content', $id ) === $content ) {
		update_post_meta( $id, '_mh_demo_md5', md5( $content ) ); // Lets a later import refresh it while you have not edited it.
	}
	return (int) $id;
}

/**
 * Fingerprints of policy texts from the previous (Meenatchi) demo – replaced on re-import if unedited.
 *
 * @return array
 */
function mh_demo_legacy_hashes() {
	return array( '2e45e0522e95be13bd5470cf3fa94502', 'fd265c0a4cb5fb1f37d31f0c6458c9cb', '3b850563877b34945b0993c87417026c', 'a0cc92dbd3b6af85433e7fc4b8561ead', 'b877ae6918557757a97a218dcd19537e' );
}

/**
 * Pages: content pages (Elementor if active) + policy pages.
 *
 * @return array
 */
function mh_demo_import_pages() {
	$elementor = did_action( 'elementor/loaded' ) && function_exists( 'mh_elementor_demo_pages' );
	$pages     = array(
		'home'      => __( 'Home', 'nesavu-weaves' ),
		'our-story' => __( 'Our Story', 'nesavu-weaves' ),
		'contact'   => __( 'Contact', 'nesavu-weaves' ),
		'faq'       => __( 'FAQ', 'nesavu-weaves' ),
	);
	$ids       = array();
	foreach ( $pages as $slug => $title ) {
		$ids[ $slug ] = mh_demo_page( $slug, $title );
	}
	if ( $elementor ) {
		mh_elementor_demo_pages( $ids );
	} else {
		foreach ( $ids as $slug => $id ) {
			if ( ! get_post_field( 'post_content', $id ) ) {
				wp_update_post(
					array(
						'ID'           => $id,
						'post_content' => '<!-- wp:paragraph --><p>' . esc_html__( 'Install Elementor (free) and run the demo import again to get the designed layout for this page.', 'nesavu-weaves' ) . '</p><!-- /wp:paragraph -->',
					)
				);
			}
		}
	}

	foreach ( mh_demo_policy_pages() as $slug => $policy ) {
		$ids[ $slug ] = mh_demo_page( $slug, $policy[0], $policy[1], 'page-templates/policy.php' );
	}

	// SEO titles + meta descriptions (only filled where empty – your own edits are kept).
	$shop_id = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	if ( $shop_id > 0 ) {
		$ids['shop'] = $shop_id;
		if ( ! trim( (string) get_post_field( 'post_content', $shop_id ) ) ) {
			wp_update_post(
				array(
					'ID'           => $shop_id,
					'post_content' => mh_demo_shop_seo_text(),
				)
			);
		}
	}
	if ( function_exists( 'mh_seo_set_post' ) ) {
		foreach ( mh_demo_page_seo() as $slug => $seo ) {
			if ( ! empty( $ids[ $slug ] ) ) {
				mh_seo_set_post( (int) $ids[ $slug ], $seo[0], $seo[1] );
			}
		}
	}
	// Old demo policy pages that are now merged into "Return & Refund Policy" (only if never edited).
	foreach ( array( 'returns-exchange', 'refund-policy' ) as $slug ) {
		$old = get_page_by_path( $slug );
		if ( $old && in_array( md5( $old->post_content ), mh_demo_legacy_hashes(), true ) ) {
			wp_trash_post( $old->ID );
		}
	}

	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $ids['home'] );
	mh_wishlist_create_page();

	return array( 'next' => null );
}

/**
 * SEO title + meta description for each page (about 60 / 155 characters).
 *
 * @return array slug => [title, description]
 */
function mh_demo_page_seo() {
	return array(
		'home'                 => array( 'Elampillai Silk Sarees Online | Nesavu Weaves', 'Shop Elampillai soft silk, pure silk and silk cotton sarees and Kerala kasavu sarees online. Real photos, quality checked, free shipping above ₹2,999.' ),
		'our-story'            => array( 'Our Story – Elampillai Sarees from Salem | Nesavu Weaves', 'Nesavu Weaves brings Elampillai soft silk and silk cotton sarees from the weaving town near Salem to homes across India – hand-picked and fairly priced.' ),
		'contact'              => array( 'Contact Us – Call, Email or WhatsApp | Nesavu Weaves', 'Contact Nesavu Weaves for help choosing a saree, order status, delivery or a damaged parcel. Call, email or chat with us on WhatsApp, Monday to Saturday.' ),
		'faq'                  => array( 'Saree FAQs – Delivery, Payment & Care | Nesavu Weaves', 'Answers about Elampillai soft silk, pattu and kasavu sarees, delivery across India, UPI and card payments, damaged-item claims and saree care.' ),
		'shop'                 => array( 'Buy Sarees Online – Silk, Cotton & Kasavu | Nesavu Weaves', 'Buy sarees online – Elampillai soft silk, pure silk pattu, silk cotton, cotton and Kerala kasavu sarees. Real photos, secure payment, pan-India delivery.' ),
		'return-refund-policy' => array( 'Return & Refund Policy | Nesavu Weaves', 'Our return policy for sarees – replacement or refund for damaged or wrong items with an unboxing video, how to report it, refund timelines and order cancellation.' ),
		'shipping-policy'      => array( 'Shipping Policy – Delivery Across India | Nesavu Weaves', 'Nesavu Weaves ships sarees across India. Dispatch in 1–2 working days, free shipping above ₹2,999, tracked courier delivery and secure prepaid payment.' ),
		'privacy-policy'       => array( 'Privacy Policy | Nesavu Weaves', 'How Nesavu Weaves collects, uses and protects your personal information when you shop for sarees on our website, including payments and cookies.' ),
		'terms-conditions'     => array( 'Terms & Conditions | Nesavu Weaves', 'Terms and conditions for buying sarees from Nesavu Weaves – products and colours, pricing and payment, orders, returns and governing law.' ),
	);
}

/**
 * SEO text shown under the product grid on the Shop page (it is the Shop page's own content – edit it in Pages → Shop).
 *
 * @return string
 */
function mh_demo_shop_seo_text() {
	return '<!-- wp:heading --><h2 class="wp-block-heading">Buy Sarees Online from Nesavu Weaves</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Nesavu Weaves is an online saree store from Salem, Tamil Nadu. We bring you the soft silk and silk cotton sarees of Elampillai – a saree-weaving town near Salem – together with Kerala kasavu sarees and cotton sarees for everyday wear. Every saree is checked by hand, photographed in natural light and delivered to your doorstep across India.</p><!-- /wp:paragraph -->'
		. '<!-- wp:heading --><h2 class="wp-block-heading">Sarees for Every Occasion</h2><!-- /wp:heading -->'
		. '<!-- wp:list --><ul class="wp-block-list"><!-- wp:list-item --><li><strong>Weddings &amp; muhurtham:</strong> bridal silk, pure silk pattu and soft silk sarees with rich zari.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Festivals &amp; poojas:</strong> bright soft silk and silk cotton sarees for Deepavali, Pongal and Onam.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Office &amp; daily wear:</strong> breathable silk cotton and cotton sarees that are easy to care for.</li><!-- /wp:list-item --><!-- wp:list-item --><li><strong>Kerala traditions:</strong> kasavu sarees and set mundu with golden borders.</li><!-- /wp:list-item --></ul><!-- /wp:list -->'
		. '<!-- wp:heading --><h2 class="wp-block-heading">Easy, Secure Shopping</h2><!-- /wp:heading -->'
		. '<!-- wp:paragraph --><p>Pay securely with UPI, debit or credit cards, net banking or wallets through Razorpay, all orders are prepaid. Orders are dispatched within 1–2 working days with a courier tracking number, and shipping is free on orders above ₹2,999. Want to see a saree more closely? Message us on WhatsApp for extra photos or a short video.</p><!-- /wp:paragraph -->';
}

/**
 * Policy pages content.
 *
 * @return array slug => [title, content]
 */
function mh_demo_policy_pages() {
	$h    = function ( $title ) {
		return '<!-- wp:heading --><h2 class="wp-block-heading">' . $title . '</h2><!-- /wp:heading -->';
	};
	$p    = function ( $text ) {
		return '<!-- wp:paragraph --><p>' . $text . '</p><!-- /wp:paragraph -->';
	};
	$l    = function ( $items, $class = '' ) {
		$html = '<!-- wp:list ' . ( $class ? '{"className":"' . $class . '"} ' : '' ) . '--><ul class="wp-block-list' . ( $class ? ' ' . $class : '' ) . '">';
		foreach ( $items as $item ) {
			$html .= '<!-- wp:list-item --><li>' . $item . '</li><!-- /wp:list-item -->';
		}
		return $html . '</ul><!-- /wp:list -->';
	};
	$note = function ( $title, $text ) {
		return '<!-- wp:html --><div class="mh-note"><p class="mh-note__title">' . $title . '</p><p>' . $text . '</p></div><!-- /wp:html -->';
	};
	$steps = function ( $items ) {
		$html = '<!-- wp:html --><ol class="mh-steps">';
		foreach ( $items as $item ) {
			$html .= '<li><strong>' . $item[0] . '</strong><span>' . $item[1] . '</span></li>';
		}
		return $html . '</ol><!-- /wp:html -->';
	};
	$table = function ( $head, $rows ) {
		$html = '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr>';
		foreach ( $head as $cell ) {
			$html .= '<th>' . $cell . '</th>';
		}
		$html .= '</tr></thead><tbody>';
		foreach ( $rows as $row ) {
			$html .= '<tr>';
			foreach ( $row as $cell ) {
				$html .= '<td>' . $cell . '</td>';
			}
			$html .= '</tr>';
		}
		return $html . '</tbody></table></figure><!-- /wp:table -->';
	};
	$wa = '<a href="' . esc_url( mh_whatsapp_url() ) . '">WhatsApp</a>';
	$em = esc_html( mh_opt( 'contact_email' ) );

	return array(
		'return-refund-policy' => array(
			'Return & Refund Policy',
			$note( 'An Unboxing Video Is Required', 'Please record one continuous video while opening your parcel – start with the sealed parcel and the shipping label visible, without cuts or pauses. Claims for damaged or wrong items are accepted only with this video.' )
			. $h( 'No Change-of-Mind Returns' ) . $p( 'Every saree is checked before it is packed. We do not accept returns or exchanges for change of mind, colour preference or a different look from what you expected.' )
			. $h( 'When We Replace or Refund' ) . $l( array( '<strong>Damaged saree:</strong> torn, stained, or with a weaving or zari defect when it reaches you.', '<strong>Wrong saree:</strong> a different colour or design from the one you ordered.', '<strong>Reported in 48 hours:</strong> tell us within 48 hours of delivery, with photos and the unboxing video.', '<strong>Unused:</strong> the saree must not be worn, washed, or have fall &amp; pico done.' ), 'mh-checks' )
			. $h( 'Not Covered' ) . $p( 'Change of mind, small colour differences caused by screen settings or lighting, minor weaving irregularities that are natural to woven sarees, sarees that have been worn, washed or tailored, and claims made after 48 hours or without an unboxing video.' )
			. $h( 'How to Report a Problem' ) . $steps(
				array(
					array( 'Step 1: Message us within 48 hours', 'Send your order number, clear photos and the unboxing video on ' . $wa . ' or to ' . $em . '.' ),
					array( 'Step 2: We verify', 'We check the video and photos and reply within 1 working day.' ),
					array( 'Step 3: Send the saree back', 'If approved, we share our address and the courier details to return the saree. Return shipping for an approved claim is paid by us.' ),
					array( 'Step 4: Replacement or refund', 'Once the saree reaches us, we ship a replacement, or refund the full amount if the same saree is not available.' ),
				)
			)
			. $h( 'Refund Timelines' ) . $table(
				array( 'Payment Mode', 'Refund To', 'Time After Approval' ),
				array(
					array( 'UPI (GPay / PhonePe / Paytm)', 'Same UPI account', '3–5 working days' ),
					array( 'Credit / Debit Card', 'Same card', '5–7 working days' ),
					array( 'Net Banking / Wallet', 'Same account', '5–7 working days' ),
				)
			)
			. $h( 'Order Cancellation' ) . $p( 'Orders can be cancelled before dispatch for a full refund. Once a saree is shipped, it cannot be cancelled.' )
			. $h( 'Parcel Damaged in Transit' ) . $p( 'If the parcel looks torn, wet or tampered with at delivery, please do not accept it and tell us right away. If you accept it, record the unboxing video and inform us within 48 hours.' ),
		),
		'shipping-policy'      => array(
			'Shipping Policy',
			$h( 'Where We Ship' ) . $p( 'We ship across India to all PIN codes served by our courier partners.' )
			. $h( 'Dispatch & Delivery Time' ) . $l( array( '<strong>Dispatch:</strong> within 1–2 working days of payment', '<strong>Tamil Nadu &amp; South India:</strong> usually 2–4 working days', '<strong>Rest of India:</strong> usually 4–7 working days', 'Remote areas may take a little longer' ) )
			. $h( 'Shipping Charges' ) . $p( 'Free shipping on orders above ₹' . number_format_i18n( (float) mh_opt( 'free_shipping_min' ) ) . '. A small shipping fee applies to smaller orders and is shown at checkout before you pay.' )
			. $h( 'Courier Partners & Tracking' ) . $p( 'We ship through trusted courier partners such as India Post (Speed Post), ST Courier, DTDC and Professional Courier, depending on your PIN code. Once your saree is dispatched, we send the courier name and tracking number by email, and you can also see it in My Account → Orders.' )
			. $h( 'Payment' ) . $p( 'All orders are prepaid through Razorpay – UPI, debit or credit cards, net banking and wallets. Cash on delivery is not available at the moment.' ),
		),
		'privacy-policy'       => array(
			'Privacy Policy',
			$h( 'Information We Collect' ) . $p( 'We collect the details you give us when you place an order, create an account or contact us – your name, address, phone number and email – along with your order history.' )
			. $h( 'How We Use It' ) . $l( array( 'To process, ship and deliver your orders', 'To send order and delivery updates by email, SMS or WhatsApp', 'To answer your questions and improve our service', 'To send offers and new arrivals – only if you subscribe' ) )
			. $h( 'Payments' ) . $p( 'Online payments are processed securely by Razorpay. We never see or store your card or UPI details.' )
			. $h( 'Cookies & Advertising' ) . $p( 'We use cookies and tools such as Google Analytics and the Meta Pixel to understand how our website is used and to show relevant ads. You can accept or decline these cookies in the banner shown on your first visit.' )
			. $h( 'Sharing With Others' ) . $p( 'We share your delivery details only with our courier partners to deliver your order. We do not sell your personal data.' )
			. $h( 'Your Choices' ) . $p( 'You can update your details from My Account, unsubscribe from emails at any time, or ask us to delete your account by writing to ' . $em . '.' ),
		),
		'terms-conditions'     => array(
			'Terms & Conditions',
			$h( 'About Us' ) . $p( 'Nesavu Weaves is an online saree store. We source sarees directly from weaving units in Elampillai, Salem, Tamil Nadu and sell them across India.' )
			. $h( 'Products & Colours' ) . $p( 'We try to show every saree as accurately as possible. Small differences in colour or weave may occur because of screen settings, lighting and the nature of woven fabric – these are not defects.' )
			. $h( 'Pricing & Payment' ) . $p( 'All prices are in Indian Rupees (₹) and include applicable taxes unless stated otherwise. We accept UPI, cards, net banking and wallets through Razorpay. All orders are prepaid; cash on delivery is not available at the moment.' )
			. $h( 'Orders' ) . $p( 'An order is confirmed once payment is received. If an item is out of stock after you order, we will inform you and refund the amount in full.' )
			. $h( 'Returns' ) . $p( 'Returns and refunds are handled as described in our Return &amp; Refund Policy.' )
			. $h( 'Governing Law' ) . $p( 'These terms are governed by the laws of India, with jurisdiction in Salem, Tamil Nadu.' ),
		),
	);
}

/* ---------------------------------------------------------------------
 * Menus
 * ------------------------------------------------------------------ */

/**
 * Create a menu item.
 *
 * @param int    $menu_id Menu.
 * @param string $title   Title.
 * @param array  $args    Args: url | object+object_id | parent, meta.
 * @return int
 */
function mh_demo_menu_item( $menu_id, $title, $args = array() ) {
	$item = array(
		'menu-item-title'     => $title,
		'menu-item-status'    => 'publish',
		'menu-item-parent-id' => isset( $args['parent'] ) ? $args['parent'] : 0,
	);
	if ( ! empty( $args['term'] ) ) {
		$term = get_term_by( 'slug', $args['term'], 'product_cat' );
		if ( $term ) {
			$item['menu-item-type']      = 'taxonomy';
			$item['menu-item-object']    = 'product_cat';
			$item['menu-item-object-id'] = $term->term_id;
		}
	} elseif ( ! empty( $args['page'] ) ) {
		$item['menu-item-type']      = 'post_type';
		$item['menu-item-object']    = 'page';
		$item['menu-item-object-id'] = $args['page'];
	}
	if ( empty( $item['menu-item-type'] ) ) {
		$item['menu-item-type'] = 'custom';
		$item['menu-item-url']  = isset( $args['url'] ) ? $args['url'] : '#';
	}
	$id = wp_update_nav_menu_item( $menu_id, 0, $item );
	if ( ! is_wp_error( $id ) && ! empty( $args['meta'] ) ) {
		foreach ( $args['meta'] as $key => $value ) {
			update_post_meta( $id, '_' . $key, $value );
		}
	}
	return is_wp_error( $id ) ? 0 : (int) $id;
}

/**
 * Fresh menu by name.
 *
 * @param string $name Name.
 * @return int
 */
function mh_demo_menu( $name ) {
	$menu = wp_get_nav_menu_object( $name );
	if ( $menu ) {
		wp_delete_nav_menu( $menu->term_id );
	}
	return (int) wp_create_nav_menu( $name );
}

/**
 * Primary mega menu + footer menus.
 *
 * @return array
 */
function mh_demo_import_menus() {
	$shop    = wc_get_page_permalink( 'shop' );
	$account = wc_get_page_permalink( 'myaccount' );
	$page    = function ( $slug ) {
		$p = get_page_by_path( $slug );
		return $p ? $p->ID : 0;
	};
	$cat_url = function ( $slug ) use ( $shop ) {
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		$link = $term ? get_term_link( $term ) : '';
		return $link && ! is_wp_error( $link ) ? $link : $shop;
	};

	// Primary: HOME · OUR STORY · COLLECTIONS ▾ · PRODUCTS (mega) ▾ · CONTACT US.
	$menu = mh_demo_menu( 'Primary Menu' );
	mh_demo_menu_item( $menu, 'Home', array( 'url' => home_url( '/' ), 'meta' => array( 'mh_icon' => 'home' ) ) );
	mh_demo_menu_item( $menu, 'Our Story', array( 'page' => $page( 'our-story' ), 'meta' => array( 'mh_icon' => 'auto_stories' ) ) );

	$col = mh_demo_menu_item( $menu, 'Collections', array( 'url' => $shop, 'meta' => array( 'mh_icon' => 'collections_bookmark' ) ) );
	mh_demo_menu_item( $menu, 'New Arrivals', array( 'parent' => $col, 'url' => add_query_arg( 'orderby', 'date', $shop ), 'meta' => array( 'mh_badge' => 'New', 'mh_badge_style' => 'maroon' ) ) );
	mh_demo_menu_item( $menu, 'Bestsellers', array( 'parent' => $col, 'url' => add_query_arg( 'orderby', 'popularity', $shop ) ) );
	mh_demo_menu_item( $menu, 'Bridal Collection', array( 'parent' => $col, 'term' => 'bridal-sarees' ) );
	mh_demo_menu_item( $menu, 'Occasional Sarees', array( 'parent' => $col, 'term' => 'occasion-sarees' ) );
	mh_demo_menu_item( $menu, 'Kerala Kasavu Collection', array( 'parent' => $col, 'term' => 'kerala-sarees' ) );
	mh_demo_menu_item( $menu, 'Everyday Essentials', array( 'parent' => $col, 'term' => 'cotton-sarees' ) );

	$products = mh_demo_menu_item(
		$menu,
		'Products',
		array(
			'url'  => $shop,
			'meta' => array(
				'mh_mega'          => '1',
				'mh_icon'          => 'storefront',
				'mh_image'         => mh_demo_img_url( 'n_mega', 'large' ),
				'mh_banner_badge'  => 'New Arrivals',
				'mh_banner_title'  => 'Fresh from Elampillai',
				'mh_banner_button' => 'Shop the Edit →',
				'mh_banner_url'    => add_query_arg( 'orderby', 'date', $shop ),
				'mh_price_chips'   => "Under ₹1,000|/shop/?max_price=1000\n₹1,000 – ₹2,500|/shop/?min_price=1000&max_price=2500\n₹2,500 – ₹5,000|/shop/?min_price=2500&max_price=5000\nAbove ₹5,000|/shop/?min_price=5000",
				'mh_bottom_link'   => 'View All Sarees →',
				'mh_bottom_note'   => 'Free shipping above ₹' . number_format_i18n( (float) mh_opt( 'free_shipping_min' ) ) . ' · Secure prepaid checkout',
			),
		)
	);
	foreach ( mh_catalog_tree() as $slug => $cat ) {
		if ( isset( $cat['in_menu'] ) && ! $cat['in_menu'] ) {
			continue; // Shop-only category (not in the header menu).
		}
		$column = mh_demo_menu_item( $menu, $cat['name'], array( 'parent' => $products, 'term' => $slug ) );
		foreach ( $cat['children'] as $child_slug => $child ) {
			mh_demo_menu_item( $menu, $child['name'], array( 'parent' => $column, 'term' => $child_slug ) );
		}
	}
	mh_demo_menu_item( $menu, 'Contact Us', array( 'page' => $page( 'contact' ), 'meta' => array( 'mh_icon' => 'call' ) ) );

	// Footer – Shop collections.
	$f1 = mh_demo_menu( 'Footer – Shop Collections' );
	foreach ( mh_catalog_tree() as $slug => $cat ) {
		mh_demo_menu_item( $f1, $cat['name'], array( 'term' => $slug ) );
	}

	// Footer – Customer care.
	$f2 = mh_demo_menu( 'Footer – Customer Care' );
	mh_demo_menu_item( $f2, 'Track Your Order', array( 'url' => wc_get_endpoint_url( 'orders', '', $account ) ) );
	mh_demo_menu_item( $f2, 'My Account', array( 'url' => $account ) );
	mh_demo_menu_item( $f2, 'Shipping & Delivery', array( 'page' => $page( 'shipping-policy' ) ) );
	mh_demo_menu_item( $f2, 'Returns & Refunds', array( 'page' => $page( 'return-refund-policy' ) ) );
	mh_demo_menu_item( $f2, 'Saree Care Guide', array( 'url' => get_permalink( $page( 'faq' ) ) . '#care' ) );
	mh_demo_menu_item( $f2, 'Frequently Asked Questions', array( 'page' => $page( 'faq' ) ) );

	// Footer – bottom legal links.
	$f3 = mh_demo_menu( 'Footer – Legal Links' );
	mh_demo_menu_item( $f3, 'Privacy Policy', array( 'page' => $page( 'privacy-policy' ) ) );
	mh_demo_menu_item( $f3, 'Terms & Conditions', array( 'page' => $page( 'terms-conditions' ) ) );
	mh_demo_menu_item( $f3, 'Shipping & Returns', array( 'page' => $page( 'return-refund-policy' ) ) );

	// Policy tabs (top of every policy page).
	$fp = mh_demo_menu( 'Policy Tabs' );
	foreach ( array( 'return-refund-policy' => 'assignment_return', 'privacy-policy' => 'lock', 'terms-conditions' => 'gavel', 'shipping-policy' => 'local_shipping' ) as $slug => $icon ) {
		if ( $page( $slug ) ) {
			mh_demo_menu_item( $fp, get_the_title( $page( $slug ) ), array( 'page' => $page( $slug ), 'meta' => array( 'mh_icon' => $icon ) ) );
		}
	}

	// Remove menus from the previous demo.
	foreach ( array( 'Footer – Shop', 'Footer – Information' ) as $old ) {
		$obj = wp_get_nav_menu_object( $old );
		if ( $obj ) {
			wp_delete_nav_menu( $obj->term_id );
		}
	}

	$locations                = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary']     = $menu;
	$locations['footer_shop'] = $f1;
	$locations['footer_care'] = $f2;
	$locations['footer_info'] = $f3;
	$locations['policy']      = $fp;
	set_theme_mod( 'nav_menu_locations', $locations );

	return array( 'next' => null );
}

/**
 * Final touches.
 *
 * @return array
 */
function mh_demo_finish() {
	update_option( 'woocommerce_currency', 'INR' );
	update_option( 'woocommerce_price_num_decimals', 0 );
	update_option( 'woocommerce_default_country', 'IN:TN' );
	update_option( 'woocommerce_thumbnail_cropping', 'custom' );
	update_option( 'woocommerce_thumbnail_cropping_custom_width', '4' );
	update_option( 'woocommerce_thumbnail_cropping_custom_height', '5' );
	update_option( 'woocommerce_enable_reviews', 'yes' );
	update_option( 'woocommerce_review_rating_verification_label', 'yes' );
	update_option( 'woocommerce_enable_myaccount_registration', 'yes' );
	update_option( 'woocommerce_enable_checkout_login_reminder', 'yes' );
	if ( 'yes' !== get_option( 'woocommerce_enable_coupons' ) ) {
		update_option( 'woocommerce_enable_coupons', 'yes' );
	}
	mh_convert_cart_checkout_to_classic();
	if ( ! get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	update_option( 'mh_price_bounds_version', time(), false );
	$mh_login = (string) get_theme_mod( 'mh_account_login_image' );
	if ( ! $mh_login || preg_match( '/(meenatchi-dummy|placeholder-|nesavu-sample-)/', $mh_login ) ) {
		set_theme_mod( 'mh_account_login_image', mh_demo_img_url( 'n_login', 'large' ) );
	}
	// Store name + tagline (only replaces WordPress / old demo defaults, never a custom name).
	$mh_name = trim( (string) get_option( 'blogname' ) );
	if ( '' === $mh_name || preg_match( '/^(my wordpress|wordpress|meenatchi heritage|shoppable furnish|woodmart.*)$/i', $mh_name ) ) {
		update_option( 'blogname', 'Nesavu Weaves' );
	}
	$mh_tag = trim( (string) get_option( 'blogdescription' ) );
	if ( '' === $mh_tag || preg_match( '/^(just another wordpress site|.*kanchipuram.*|.*handloom.*)$/i', $mh_tag ) ) {
		update_option( 'blogdescription', 'Elampillai sarees, delivered across India' );
	}
	if ( function_exists( 'mh_catalog_delete_empty_demo_leftovers' ) ) {
		mh_catalog_delete_empty_demo_leftovers(); // Old demo categories that are now empty.
	}
	update_option( 'mh_demo_imported', time() );
	flush_rewrite_rules();
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return array(
		'next' => null,
		'url'  => home_url( '/' ),
	);
}
