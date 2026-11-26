<?php
/**
 * Batches (temporary uploads), the fingerprint index of existing products,
 * and product creation.
 *
 * @package Nesavu_Supplier_Import
 */

defined( 'ABSPATH' ) || exit;

const NWS_IMAGE_TYPES = array( 'jpg', 'jpeg', 'png', 'webp' );

/* -------------------------------------------------------------------------
 * Batches
 * ---------------------------------------------------------------------- */

/**
 * Temporary file name (wp_tempnam() is not loaded on REST requests).
 *
 * @param string $prefix Prefix.
 * @return string
 */
function nws_tempnam( $prefix = 'nws' ) {
	if ( ! function_exists( 'wp_tempnam' ) ) {
		require_once ABSPATH . 'wp-admin/includes/file.php';
	}
	return wp_tempnam( $prefix );
}

/**
 * Base folder for temporary uploads.
 *
 * @return array { dir, url }
 */
function nws_temp_base() {
	$up   = wp_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'nws-temp';
	$url  = trailingslashit( $up['baseurl'] ) . 'nws-temp';
	if ( ! is_dir( $dir ) ) {
		wp_mkdir_p( $dir );
		file_put_contents( $dir . '/index.php', "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	}
	return array(
		'dir' => $dir,
		'url' => $url,
	);
}

/**
 * Is this a valid batch id?
 *
 * @param string $id Batch id.
 * @return bool
 */
function nws_valid_batch_id( $id ) {
	return is_string( $id ) && (bool) preg_match( '/^[a-z0-9]{16}$/', $id );
}

/**
 * Create a new batch.
 *
 * @return string Batch id.
 */
function nws_new_batch() {
	$id   = strtolower( wp_generate_password( 16, false, false ) );
	$base = nws_temp_base();
	wp_mkdir_p( $base['dir'] . '/' . $id );
	file_put_contents( $base['dir'] . '/' . $id . '/index.php', "<?php\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	update_option(
		'nws_batch_' . $id,
		array(
			'created'  => time(),
			'user'     => get_current_user_id(),
			'files'    => array(),
			'message'  => '',
			'supplier' => '',
		),
		false
	);
	return $id;
}

/**
 * Batch data.
 *
 * @param string $id Batch id.
 * @return array|false
 */
function nws_get_batch( $id ) {
	if ( ! nws_valid_batch_id( $id ) ) {
		return false;
	}
	$b = get_option( 'nws_batch_' . $id );
	return is_array( $b ) ? $b : false;
}

/**
 * Save batch data.
 *
 * @param string $id   Batch id.
 * @param array  $data Data.
 */
function nws_put_batch( $id, $data ) {
	update_option( 'nws_batch_' . $id, $data, false );
}

/**
 * Batch folder path.
 *
 * @param string $id Batch id.
 * @return string
 */
function nws_batch_dir( $id ) {
	$base = nws_temp_base();
	return $base['dir'] . '/' . $id;
}

/**
 * Add one image file to a batch (moves / copies it in, checks it is a real image).
 *
 * @param string $id        Batch id.
 * @param string $tmp_path  Source file.
 * @param string $orig_name Original name.
 * @return true|WP_Error
 */
function nws_batch_add_image( $id, $tmp_path, $orig_name ) {
	$batch = nws_get_batch( $id );
	if ( ! $batch ) {
		return new WP_Error( 'nws_batch', __( 'Upload session expired. Please start again.', 'nesavu-supplier-import' ) );
	}
	$info = @getimagesize( $tmp_path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	$map  = array(
		IMAGETYPE_JPEG => 'jpg',
		IMAGETYPE_PNG  => 'png',
		IMAGETYPE_WEBP => 'webp',
	);
	if ( ! $info || ! isset( $map[ $info[2] ] ) ) {
		return new WP_Error( 'nws_type', __( 'Not a JPG / PNG / WEBP image.', 'nesavu-supplier-import' ) );
	}
	if ( count( $batch['files'] ) >= 200 ) {
		return new WP_Error( 'nws_many', __( 'Too many images in one batch (max 200).', 'nesavu-supplier-import' ) );
	}
	$n    = count( $batch['files'] ) + 1;
	$name = sprintf( '%03d.%s', $n, $map[ $info[2] ] );
	$dest = nws_batch_dir( $id ) . '/' . $name;
	if ( ! @copy( $tmp_path, $dest ) ) { // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
		return new WP_Error( 'nws_copy', __( 'Could not save the image.', 'nesavu-supplier-import' ) );
	}
	if ( ! nws_gd_ok() ) {
		@unlink( $dest ); // phpcs:ignore
		return new WP_Error( 'nws_gd', __( 'This server cannot read photos: the PHP "gd" extension is off. In XAMPP: open php.ini, remove the ; before extension=gd, save and restart Apache.', 'nesavu-supplier-import' ) );
	}
	$sig = nws_signature( $dest );
	if ( ! $sig ) {
		@unlink( $dest ); // phpcs:ignore
		return new WP_Error( 'nws_read', __( 'Could not read the image.', 'nesavu-supplier-import' ) );
	}
	// Exact same picture twice in this batch? Ignore the second one silently.
	foreach ( $batch['files'] as $f ) {
		if ( $f['sig']['d'] === $sig['d'] && nws_colour_distance( $f['sig']['c'], $sig['c'] ) < 3 ) {
			@unlink( $dest ); // phpcs:ignore
			return true;
		}
	}
	$batch['files'][] = array(
		'file' => $name,
		'orig' => sanitize_file_name( $orig_name ),
		'sig'  => $sig,
	);
	nws_put_batch( $id, $batch );
	return true;
}

/**
 * Add an uploaded file (image or .zip of images).
 *
 * @param string $id        Batch id.
 * @param string $tmp_path  Uploaded tmp file.
 * @param string $orig_name Original name.
 * @return int|WP_Error Number of images added.
 */
function nws_batch_add_upload( $id, $tmp_path, $orig_name ) {
	$ext = strtolower( pathinfo( $orig_name, PATHINFO_EXTENSION ) );
	if ( 'zip' !== $ext ) {
		$r = nws_batch_add_image( $id, $tmp_path, $orig_name );
		return is_wp_error( $r ) ? $r : 1;
	}
	if ( ! class_exists( 'ZipArchive' ) ) {
		return new WP_Error( 'nws_zip', __( 'ZIP files are not supported on this hosting. Upload the images instead.', 'nesavu-supplier-import' ) );
	}
	$zip = new ZipArchive();
	if ( true !== $zip->open( $tmp_path ) ) {
		return new WP_Error( 'nws_zip', __( 'Could not open the ZIP file.', 'nesavu-supplier-import' ) );
	}
	$added = 0;
	$tmp   = nws_tempnam( 'nws' );
	for ( $i = 0; $i < $zip->numFiles; $i++ ) { // phpcs:ignore WordPress.NamingConventions.ValidVariableName
		$entry = $zip->getNameIndex( $i );
		$e_ext = strtolower( pathinfo( $entry, PATHINFO_EXTENSION ) );
		if ( '/' === substr( $entry, -1 ) || ! in_array( $e_ext, NWS_IMAGE_TYPES, true ) || 0 === strpos( basename( $entry ), '.' ) ) {
			continue;
		}
		$stat = $zip->statIndex( $i );
		if ( ! $stat || $stat['size'] > 25 * MB_IN_BYTES ) {
			continue;
		}
		$data = $zip->getFromIndex( $i );
		if ( false === $data ) {
			continue;
		}
		file_put_contents( $tmp, $data ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( true === nws_batch_add_image( $id, $tmp, basename( $entry ) ) ) {
			$added++;
		}
	}
	$zip->close();
	@unlink( $tmp ); // phpcs:ignore
	return $added;
}

/**
 * Delete a batch and its files.
 *
 * @param string $id Batch id.
 */
function nws_delete_batch( $id ) {
	if ( ! nws_valid_batch_id( $id ) ) {
		return;
	}
	$dir = nws_batch_dir( $id );
	if ( is_dir( $dir ) ) {
		foreach ( (array) glob( $dir . '/*' ) as $f ) {
			@unlink( $f ); // phpcs:ignore
		}
		@rmdir( $dir ); // phpcs:ignore
	}
	delete_option( 'nws_batch_' . $id );
}

/**
 * Remove batches older than a day.
 */
function nws_cleanup_old_batches() {
	global $wpdb;
	// Photos uploaded by this plugin that ended up in no product (e.g. a failed create): remove after a day.
	$orphans = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'date_query'     => array( array( 'before' => '1 day ago' ) ),
			'meta_key'       => '_nws_import', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		)
	);
	foreach ( $orphans as $att ) {
		if ( function_exists( 'nws_attachment_in_use' ) && ! nws_attachment_in_use( $att ) ) {
			wp_delete_attachment( $att, true );
		}
	}
	$names = $wpdb->get_col( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE 'nws\\_batch\\_%'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $names as $name ) {
		$id = substr( $name, 10 );
		$b  = get_option( $name );
		if ( ! is_array( $b ) || empty( $b['created'] ) || $b['created'] < time() - DAY_IN_SECONDS ) {
			nws_delete_batch( $id );
		}
	}
}

/* -------------------------------------------------------------------------
 * Fingerprint index of products already on the website
 * ---------------------------------------------------------------------- */

/**
 * All fingerprints of existing (not trashed) products.
 *
 * @return array list of { product_id, d, c }
 */
function nws_existing_signatures() {
	global $wpdb;
	$rows = $wpdb->get_results( // phpcs:ignore WordPress.DB.DirectDatabaseQuery
		"SELECT pm.post_id, pm.meta_value FROM {$wpdb->postmeta} pm
		 INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
		 WHERE pm.meta_key = '_nws_sigs' AND p.post_type = 'product' AND p.post_status NOT IN ('trash','auto-draft')"
	);
	$out = array();
	foreach ( $rows as $r ) {
		$sigs = json_decode( $r->meta_value, true );
		if ( ! is_array( $sigs ) ) {
			continue;
		}
		foreach ( $sigs as $s ) {
			if ( ! empty( $s['d'] ) && ! empty( $s['c'] ) ) {
				$out[] = array(
					'product_id' => (int) $r->post_id,
					'd'          => $s['d'],
					'c'          => $s['c'],
				);
			}
		}
	}
	return $out;
}

/**
 * Which existing product (if any) shows the same saree?
 *
 * @param array $sig      Signature.
 * @param array $existing From nws_existing_signatures().
 * @return int Product id or 0.
 */
function nws_find_existing( $sig, $existing ) {
	foreach ( $existing as $e ) {
		if ( nws_is_same( $sig, $e ) ) {
			return $e['product_id'];
		}
	}
	return 0;
}

/**
 * Fingerprint one product's images and store them (used for products added by hand or before this plugin).
 *
 * @param int $product_id Product.
 * @return int Number of images fingerprinted.
 */
function nws_index_product( $product_id ) {
	$product = wc_get_product( $product_id );
	if ( ! $product ) {
		return 0;
	}
	$ids  = array_filter( array_merge( array( (int) $product->get_image_id() ), array_map( 'intval', $product->get_gallery_image_ids() ) ) );
	$sigs = array();
	foreach ( $ids as $att ) {
		$cached = get_post_meta( $att, '_nws_sig', true );
		if ( is_array( $cached ) && ! empty( $cached['d'] ) ) {
			$sigs[] = $cached;
			continue;
		}
		$path = get_attached_file( $att );
		// Use a medium-size copy when there is one: faster, same result.
		$meta = wp_get_attachment_metadata( $att );
		if ( $path && ! empty( $meta['sizes']['medium_large']['file'] ) ) {
			$alt = path_join( dirname( $path ), $meta['sizes']['medium_large']['file'] );
			if ( file_exists( $alt ) ) {
				$path = $alt;
			}
		}
		$sig = $path ? nws_signature( $path ) : false;
		if ( $sig ) {
			$sig = array(
				'd' => $sig['d'],
				'c' => $sig['c'],
			);
			update_post_meta( $att, '_nws_sig', $sig );
			$sigs[] = $sig;
		}
	}
	if ( $ids && ! $sigs && ! nws_gd_ok() ) {
		return 0; // Cannot read photos on this server – leave it for a later scan.
	}
	update_post_meta( $product_id, '_nws_sigs', wp_json_encode( $sigs ) );
	return count( $sigs );
}

/**
 * Re-index a product when it is added or its images change in the editor
 * (fingerprints are cached per image, so this is quick).
 *
 * @param int $product_id Product.
 */
function nws_reindex_on_save( $product_id ) {
	static $busy = array();
	if ( ! empty( $busy[ $product_id ] ) || ! empty( $GLOBALS['nws_creating'] ) ) {
		return;
	}
	$busy[ $product_id ] = true;
	nws_index_product( $product_id );
}
add_action( 'woocommerce_update_product', 'nws_reindex_on_save' );
add_action( 'woocommerce_new_product', 'nws_reindex_on_save' );

/* -------------------------------------------------------------------------
 * Product creation
 * ---------------------------------------------------------------------- */

/**
 * Description HTML for customers.
 *
 * @param string $title    Title.
 * @param array  $features Feature lines.
 * @param string $colour   Colour.
 * @return array { short, long }
 */
function nws_build_description( $title, $features, $colour ) {
	$s     = nws_settings();
	$items = '';
	foreach ( $features as $f ) {
		$items .= '<li>' . esc_html( $f ) . '</li>';
	}
	$short = $items ? '<ul>' . $items . '</ul>' : '<p>' . esc_html( $title ) . '</p>';
	$name  = $colour ? trim( preg_replace( '/\s[–-]\s[^–-]+$/u', '', $title ) ) : $title;
	$long  = '<p>' . esc_html( $name ) . ( $colour ? ' in a beautiful ' . esc_html( strtolower( $colour ) ) . ' shade.' : '.' ) . '</p>';
	if ( $items ) {
		$long .= '<ul>' . $items . '</ul>';
	}
	if ( ! empty( $s['care_note'] ) ) {
		$long .= '<p><em>' . esc_html( $s['care_note'] ) . '</em></p>';
	}
	return array(
		'short' => $short,
		'long'  => $long,
	);
}

/**
 * Put a batch image into the Media Library.
 *
 * @param string $path  File.
 * @param string $title Title / alt text.
 * @return int|WP_Error Attachment id.
 */
function nws_sideload( $path, $title ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$ext = strtolower( pathinfo( $path, PATHINFO_EXTENSION ) );
	$tmp = nws_tempnam( 'nws' );
	copy( $path, $tmp );

	// Shrink big photos (saves 3–4× storage; looks the same on the website).
	$s = nws_settings();
	if ( ! empty( $s['compress'] ) ) {
		$work = $tmp . '.jpg';
		if ( @rename( $tmp, $work ) ) { // phpcs:ignore
			$tmp    = $work;
			$editor = wp_get_image_editor( $tmp );
			if ( ! is_wp_error( $editor ) ) {
				$size = $editor->get_size();
				if ( $size['width'] > 1600 || $size['height'] > 1600 ) {
					$editor->resize( 1600, 1600, false );
				}
				$editor->set_quality( 82 );
				$saved = $editor->save( $tmp, 'image/jpeg' );
				if ( ! is_wp_error( $saved ) && ! empty( $saved['path'] ) ) {
					if ( $saved['path'] !== $tmp ) {
						@unlink( $tmp ); // phpcs:ignore
						$tmp = $saved['path'];
					}
					$ext = 'jpg';
				}
			}
		}
	}

	$file = array(
		'name'     => sanitize_title( $title ) . '.' . $ext,
		'tmp_name' => $tmp,
	);
	$id = media_handle_sideload( $file, 0, $title );
	if ( is_wp_error( $id ) ) {
		@unlink( $tmp ); // phpcs:ignore
		return $id;
	}
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_nws_import', 1 ); // Photo added by this plugin (safe to delete with its product).
	return $id;
}

/**
 * Create one product.
 *
 * @param array $p {
 *   title, price, cost, category_ids[], features[], colour, sku, supplier, status,
 *   images: list of { path, sig }
 * }
 * @return int|WP_Error Product id.
 */
function nws_create_product( $p ) {
	$s = nws_settings();
	if ( empty( $p['images'] ) ) {
		return new WP_Error( 'nws_noimg', 'No images.' );
	}
	$att_ids = array();
	$sigs    = array();
	foreach ( $p['images'] as $i => $img ) {
		$label = $p['title'] . ( $i ? ' ' . ( $i + 1 ) : '' );
		$att   = nws_sideload( $img['path'], $label );
		if ( is_wp_error( $att ) ) {
			continue;
		}
		$sig = array(
			'd' => $img['sig']['d'],
			'c' => $img['sig']['c'],
		);
		update_post_meta( $att, '_nws_sig', $sig );
		$att_ids[] = $att;
		$sigs[]    = $sig;
	}
	if ( ! $att_ids ) {
		return new WP_Error( 'nws_upload', __( 'Images could not be saved to the Media Library.', 'nesavu-supplier-import' ) );
	}
	$all_atts = $att_ids;

	$desc    = nws_build_description( $p['title'], $p['features'], $p['colour'] );
	$product = new WC_Product_Simple();
	$product->set_name( $p['title'] );
	$product->set_status( 'draft' === $p['status'] ? 'draft' : 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_regular_price( (string) (int) $p['price'] );
	$product->set_short_description( $desc['short'] );
	$product->set_description( $desc['long'] );
	$product->set_category_ids( array_map( 'intval', (array) $p['category_ids'] ) );
	$product->set_image_id( array_shift( $att_ids ) );
	$product->set_gallery_image_ids( $att_ids );
	$product->set_stock_status( 'instock' );
	$product->set_manage_stock( false );
	if ( ! empty( $p['sku'] ) ) {
		try {
			$product->set_sku( nws_unique_sku( $p['sku'] ) );
		} catch ( Exception $e ) {
			unset( $e ); // No SKU is better than no product.
		}
	}
	if ( ! empty( $s['badge'] ) ) {
		$product->update_meta_data( '_mh_badge', $s['badge'] );
		$product->update_meta_data( '_mh_badge_style', 'red' );
	}
	// Private (admin-only) info.
	$product->update_meta_data( '_nws_cost', (int) $p['cost'] );
	$product->update_meta_data( '_nws_supplier', $p['supplier'] );
	$product->update_meta_data( '_nws_imported', current_time( 'mysql' ) );
	$product->update_meta_data( '_nws_sigs', wp_json_encode( $sigs ) );
	$GLOBALS['nws_creating'] = true;
	try {
		$id = $product->save();
	} catch ( Throwable $e ) {
		$id = new WP_Error( 'nws_save', $e->getMessage() );
	}
	$GLOBALS['nws_creating'] = false;
	if ( is_wp_error( $id ) || ! $id ) {
		// Do not leave orphan photos behind.
		foreach ( $all_atts as $att ) {
			wp_delete_attachment( $att, true );
		}
		return is_wp_error( $id ) ? $id : new WP_Error( 'nws_save', __( 'The product could not be saved.', 'nesavu-supplier-import' ) );
	}
	return $id;
}

/**
 * A SKU nobody uses yet: NW-ABC, then NW-ABC-2, NW-ABC-3…
 *
 * @param string $base Wanted SKU.
 * @return string
 */
function nws_unique_sku( $base ) {
	$try = $base;
	for ( $n = 2; $n < 200 && wc_get_product_id_by_sku( $try ); $n++ ) {
		$try = $base . '-' . $n;
	}
	return $try;
}
