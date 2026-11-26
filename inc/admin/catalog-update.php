<?php
/**
 * Appearance → Update Categories.
 *
 * One click that:
 *  1. creates / updates the product categories and sub-categories from inc/admin/catalog-data.php
 *     (existing products, pictures and your own edits are kept),
 *  2. rebuilds ONLY the mega-menu columns, the "Collections" drop-down and the footer shop links,
 *  3. lists old categories that are no longer used and can delete the empty ones.
 *
 * It does not touch pages, Elementor designs, products, orders or settings. Safe to run again.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'mh_demo_menu_item' ) ) {
	require_once MH_DIR . '/inc/admin/demo-import.php';
}

add_action(
	'admin_menu',
	function () {
		add_theme_page( __( 'Update Categories', 'nesavu-weaves' ), __( 'Update Categories', 'nesavu-weaves' ), 'manage_options', 'mh-catalog', 'mh_render_catalog_page' );
	}
);

add_action(
	'admin_post_mh_catalog_apply',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_catalog_apply' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		if ( ! class_exists( 'WooCommerce' ) ) {
			wp_die( esc_html__( 'Please activate WooCommerce first.', 'nesavu-weaves' ) );
		}
		$log = mh_catalog_apply();
		set_transient( 'mh_catalog_log_' . get_current_user_id(), $log, 10 * MINUTE_IN_SECONDS );
		wp_safe_redirect( admin_url( 'themes.php?page=mh-catalog&done=1' ) );
		exit;
	}
);

add_action(
	'admin_post_mh_catalog_cleanup',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_catalog_cleanup' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		$removed = mh_catalog_delete_empty_leftovers();
		wp_safe_redirect( admin_url( 'themes.php?page=mh-catalog&removed=' . (int) $removed ) );
		exit;
	}
);

/**
 * All slugs of the final tree.
 *
 * @return array
 */
function mh_catalog_all_slugs() {
	$slugs = array();
	foreach ( mh_catalog_tree() as $slug => $cat ) {
		$slugs[] = $slug;
		foreach ( $cat['children'] as $child_slug => $child ) {
			$slugs[] = $child_slug;
		}
	}
	return $slugs;
}

/**
 * Can a picture slot be (re)filled with a bundled photo? True when empty or still an earlier demo / placeholder image.
 *
 * @param int $attachment_id Current attachment ID (0 = empty).
 * @return bool
 */
function mh_catalog_slot_is_free( $attachment_id ) {
	$attachment_id = (int) $attachment_id;
	if ( ! $attachment_id || ! get_post( $attachment_id ) || ! wp_get_attachment_image_src( $attachment_id ) ) {
		return true; // Empty, deleted or the image file is missing.
	}
	if ( get_post_meta( $attachment_id, '_mh_demo', true ) || get_post_meta( $attachment_id, '_mh_demo_sample', true ) ) {
		return true;
	}
	return function_exists( 'mh_demo_is_placeholder' ) && mh_demo_is_placeholder( $attachment_id );
}

/**
 * Create or update one category.
 *
 * Name, parent and order always follow catalog-data.php. Texts, "from" price, kicker and pictures are only
 * written the first time (or when empty), so anything you edit later in Products → Categories is kept.
 *
 * @param string $slug      Slug.
 * @param array  $data      Data from the tree.
 * @param int    $parent_id Parent term ID.
 * @param int    $order     Position.
 * @param array  $log       Log lines (by reference).
 * @return int Term ID (0 on failure).
 */
function mh_catalog_term( $slug, $data, $parent_id, $order, &$log ) {
	$desc     = isset( $data['desc'] ) ? $data['desc'] : '';
	$existing = get_term_by( 'slug', $slug, 'product_cat' );

	if ( $existing ) {
		$term_id = (int) $existing->term_id;
		$update  = array(
			'name'   => $data['name'],
			'parent' => $parent_id,
		);
		if ( ! $existing->description || ! get_term_meta( $term_id, 'mh_catalog', true ) ) {
			$update['description'] = $desc;
		}
		$result = wp_update_term( $term_id, 'product_cat', $update );
		if ( is_wp_error( $result ) ) {
			$log[] = sprintf( 'Could not update "%s": %s', $data['name'], $result->get_error_message() );
			return 0;
		}
		$log[] = sprintf( 'Updated: %s', $data['name'] );
	} else {
		$result = wp_insert_term(
			$data['name'],
			'product_cat',
			array(
				'slug'        => $slug,
				'parent'      => $parent_id,
				'description' => $desc,
			)
		);
		if ( is_wp_error( $result ) ) {
			$clash = $result->get_error_data( 'term_exists' );
			if ( $clash ) {
				$term_id = (int) $clash; // Same name already exists under this parent: reuse it.
				wp_update_term( $term_id, 'product_cat', array( 'description' => $desc ) );
				$log[] = sprintf( 'Reused existing category: %s', $data['name'] );
			} else {
				$log[] = sprintf( 'Could not create "%s": %s', $data['name'], $result->get_error_message() );
				return 0;
			}
		} else {
			$term_id = (int) $result['term_id'];
			$log[]   = sprintf( 'Created: %s', $data['name'] );
		}
	}

	$first_run = ! get_term_meta( $term_id, 'mh_catalog', true );

	// Bundled Nesavu photos: category tile (all) + wide banner (parents). Only fills empty slots or earlier demo images.
	if ( function_exists( 'mh_demo_bundled_file' ) ) {
		$thumb = (int) get_term_meta( $term_id, 'thumbnail_id', true );
		if ( mh_catalog_slot_is_free( $thumb ) ) {
			$new = mh_demo_bundled_file( 'cats/' . $slug . '.jpg', $data['name'] );
			if ( $new ) {
				update_term_meta( $term_id, 'thumbnail_id', $new );
			}
		}
		if ( ! $parent_id ) {
			$banner = (int) get_term_meta( $term_id, 'mh_banner_id', true );
			if ( mh_catalog_slot_is_free( $banner ) ) {
				$new = mh_demo_bundled_file( 'banners/' . $slug . '.jpg', $data['name'] . ' banner' );
				if ( $new ) {
					update_term_meta( $term_id, 'mh_banner_id', $new );
				}
			}
		}
	}

	// Pictures: keep what is already there, otherwise borrow from the old category named in "image_from".
	if ( ! empty( $data['image_from'] ) && $data['image_from'] !== $slug ) {
		$source = get_term_by( 'slug', $data['image_from'], 'product_cat' );
		if ( $source ) {
			if ( ! get_term_meta( $term_id, 'thumbnail_id', true ) && get_term_meta( $source->term_id, 'thumbnail_id', true ) ) {
				update_term_meta( $term_id, 'thumbnail_id', (int) get_term_meta( $source->term_id, 'thumbnail_id', true ) );
			}
			if ( ! $parent_id && ! get_term_meta( $term_id, 'mh_banner_id', true ) && get_term_meta( $source->term_id, 'mh_banner_id', true ) ) {
				update_term_meta( $term_id, 'mh_banner_id', (int) get_term_meta( $source->term_id, 'mh_banner_id', true ) );
			}
		}
	}

	if ( ! empty( $data['kicker'] ) && ( $first_run || ! get_term_meta( $term_id, 'mh_kicker', true ) ) ) {
		update_term_meta( $term_id, 'mh_kicker', $data['kicker'] );
	}
	if ( ! empty( $data['from'] ) && ( $first_run || ! get_term_meta( $term_id, 'mh_from_price', true ) ) ) {
		update_term_meta( $term_id, 'mh_from_price', (string) (int) $data['from'] );
	}
	$mh_old_badges = "Direct from Elampillai\nQuality Checked\nReal Product Photos";
	$mh_neutral    = in_array( $slug, array( 'cotton-sarees', 'kerala-sarees', 'designer-sarees', 'mens-wear' ), true );
	if ( ! $parent_id && ! $first_run && $mh_neutral && get_term_meta( $term_id, 'mh_badges', true ) === $mh_old_badges ) {
		update_term_meta( $term_id, 'mh_badges', "Handpicked Weaves\nQuality Checked\nReal Product Photos" );
	}
	if ( ! $parent_id && $first_run ) {
		// Header chips of the parent banner (3-point strip under the sub-category tiles).
		update_term_meta( $term_id, 'mh_badges', $mh_neutral ? "Handpicked Weaves\nQuality Checked\nReal Product Photos" : $mh_old_badges );
		update_term_meta( $term_id, 'mh_points', "Fabric details on every product\nFair prices – no middlemen\nTracked delivery across India" );
	}

	if ( function_exists( 'mh_seo_set_term' ) ) {
		mh_seo_set_term(
			$term_id,
			array(
				'title' => $data['name'] . ' Online | Nesavu Weaves',
				'desc'  => 'Shop ' . $data['name'] . ' online from Nesavu Weaves – direct from Elampillai, Salem. Real photos, quality checked, delivery across India.',
			)
		);
	}

	update_term_meta( $term_id, 'order', $order );
	update_term_meta( $term_id, 'mh_catalog', 1 );
	return $term_id;
}

/**
 * Ids of all menu items below a parent item.
 *
 * @param array $items     Menu items.
 * @param int   $parent_id Parent item ID.
 * @return array
 */
function mh_catalog_menu_descendants( $items, $parent_id ) {
	$out = array();
	foreach ( $items as $item ) {
		if ( (int) $item->menu_item_parent === (int) $parent_id ) {
			$out[] = (int) $item->ID;
			$out   = array_merge( $out, mh_catalog_menu_descendants( $items, (int) $item->ID ) );
		}
	}
	return $out;
}

/**
 * Rebuild the mega-menu columns, the Collections drop-down and the footer shop links.
 *
 * @param array $log Log lines (by reference).
 */
function mh_catalog_rebuild_menus( &$log ) {
	$locations = get_nav_menu_locations();
	$menu_id   = ! empty( $locations['primary'] ) ? (int) $locations['primary'] : 0;
	if ( ! $menu_id ) {
		$obj     = wp_get_nav_menu_object( 'Primary Menu' );
		$menu_id = $obj ? (int) $obj->term_id : 0;
	}
	if ( ! $menu_id ) {
		$log[] = 'Primary menu not found – open Appearance → Nesavu Setup and import the demo first.';
		return;
	}

	$items       = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
	$items       = is_array( $items ) ? $items : array();
	$products_id = 0;
	$collect_id  = 0;
	foreach ( $items as $item ) {
		if ( 0 !== (int) $item->menu_item_parent ) {
			continue;
		}
		if ( ! $products_id && get_post_meta( $item->ID, '_mh_mega', true ) ) {
			$products_id = (int) $item->ID;
		}
		if ( ! $collect_id && 'collections' === strtolower( trim( $item->title ) ) ) {
			$collect_id = (int) $item->ID;
		}
	}

	$shop = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );

	// Products mega menu: one column per category.
	if ( $products_id ) {
		foreach ( mh_catalog_menu_descendants( $items, $products_id ) as $old_id ) {
			wp_delete_post( $old_id, true );
		}
		$columns = 0;
		foreach ( mh_catalog_tree() as $slug => $cat ) {
			if ( isset( $cat['in_menu'] ) && ! $cat['in_menu'] ) {
				continue;
			}
			$columns++;
			$column = mh_demo_menu_item( $menu_id, $cat['name'], array( 'parent' => $products_id, 'term' => $slug ) );
			foreach ( $cat['children'] as $child_slug => $child ) {
				mh_demo_menu_item( $menu_id, $child['name'], array( 'parent' => $column, 'term' => $child_slug ) );
			}
		}
		$log[] = 'Rebuilt the Products mega menu (' . $columns . ' columns).';
	} else {
		$log[] = 'No mega-menu item found in the Primary menu – tick "Mega menu" on the Products item first.';
	}

	// Collections drop-down.
	if ( $collect_id ) {
		foreach ( mh_catalog_menu_descendants( $items, $collect_id ) as $old_id ) {
			wp_delete_post( $old_id, true );
		}
		if ( get_term_by( 'slug', 'royal-premium-silk', 'product_cat' ) ) {
			mh_demo_menu_item( $menu_id, 'Deepavali Special', array( 'parent' => $collect_id, 'term' => 'royal-premium-silk', 'meta' => array( 'mh_badge' => 'Festive', 'mh_badge_style' => 'gold' ) ) );
		}
		mh_demo_menu_item( $menu_id, 'New Arrivals', array( 'parent' => $collect_id, 'url' => add_query_arg( 'orderby', 'date', $shop ), 'meta' => array( 'mh_badge' => 'New', 'mh_badge_style' => 'maroon' ) ) );
		mh_demo_menu_item( $menu_id, 'Bestsellers', array( 'parent' => $collect_id, 'url' => add_query_arg( 'orderby', 'popularity', $shop ) ) );
		mh_demo_menu_item( $menu_id, 'Bridal Collection', array( 'parent' => $collect_id, 'term' => 'bridal-sarees' ) );
		mh_demo_menu_item( $menu_id, 'Occasional Sarees', array( 'parent' => $collect_id, 'term' => 'occasion-sarees' ) );
		mh_demo_menu_item( $menu_id, 'Kerala Kasavu Collection', array( 'parent' => $collect_id, 'term' => 'kerala-sarees' ) );
		mh_demo_menu_item( $menu_id, 'Everyday Essentials', array( 'parent' => $collect_id, 'term' => 'cotton-sarees' ) );
		$log[] = 'Rebuilt the Collections drop-down.';
	}

	// Footer – shop collections.
	$footer_id = ! empty( $locations['footer_shop'] ) ? (int) $locations['footer_shop'] : 0;
	if ( $footer_id ) {
		$old = wp_get_nav_menu_items( $footer_id, array( 'post_status' => 'any' ) );
		foreach ( is_array( $old ) ? $old : array() as $item ) {
			wp_delete_post( (int) $item->ID, true );
		}
		foreach ( mh_catalog_tree() as $slug => $cat ) {
			mh_demo_menu_item( $footer_id, $cat['name'], array( 'term' => $slug ) );
		}
		$log[] = 'Rebuilt the footer shop links.';
	}
}

/**
 * Create / update only the categories and sub-categories (no menus) – used by the one-click demo import.
 *
 * @return array Log lines.
 */
function mh_catalog_apply_terms() {
	$log   = array();
	$order = 0;
	foreach ( mh_catalog_tree() as $slug => $cat ) {
		$parent_id = mh_catalog_term( $slug, $cat, 0, $order++, $log );
		if ( ! $parent_id ) {
			continue;
		}
		$child_order = 0;
		foreach ( $cat['children'] as $child_slug => $child ) {
			mh_catalog_term( $child_slug, $child, $parent_id, $child_order++, $log );
		}
	}
	delete_option( 'product_cat_children' );
	clean_taxonomy_cache( 'product_cat' );
	delete_transient( 'wc_term_counts' );
	return $log;
}

/**
 * Delete empty categories left by an older demo import (only ones the importer created, never your own).
 *
 * @return int Number deleted.
 */
function mh_catalog_delete_empty_demo_leftovers() {
	$removed = 0;
	for ( $pass = 0; $pass < 3; $pass++ ) {
		foreach ( mh_catalog_leftovers() as $term ) {
			if ( ! get_term_meta( $term->term_id, 'mh_demo', true ) ) {
				continue;
			}
			$kids = get_term_children( $term->term_id, 'product_cat' );
			if ( 0 === (int) $term->count && empty( $kids ) && ! is_wp_error( wp_delete_term( $term->term_id, 'product_cat' ) ) ) {
				++$removed;
			}
		}
	}
	return $removed;
}

/**
 * Apply the whole catalogue.
 *
 * @return array Log lines.
 */
function mh_catalog_apply() {
	$log = mh_catalog_apply_terms();
	mh_catalog_rebuild_menus( $log );
	update_option( 'mh_price_bounds_version', time() );
	return $log;
}

/**
 * Categories that are not part of the final tree.
 *
 * @return WP_Term[]
 */
function mh_catalog_leftovers() {
	$keep    = mh_catalog_all_slugs();
	$default = (int) get_option( 'default_product_cat' );
	$terms   = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
		)
	);
	$out     = array();
	foreach ( is_wp_error( $terms ) ? array() : $terms as $term ) {
		if ( (int) $term->term_id === $default || in_array( $term->slug, $keep, true ) ) {
			continue;
		}
		$out[] = $term;
	}
	return $out;
}

/**
 * Delete old categories that have no products and no sub-categories.
 *
 * @return int Number deleted.
 */
function mh_catalog_delete_empty_leftovers() {
	$removed = 0;
	for ( $pass = 0; $pass < 3; $pass++ ) { // Children first, then parents that became empty.
		foreach ( mh_catalog_leftovers() as $term ) {
			$kids = get_term_children( $term->term_id, 'product_cat' );
			if ( 0 === (int) $term->count && empty( $kids ) ) {
				if ( ! is_wp_error( wp_delete_term( $term->term_id, 'product_cat' ) ) ) {
					++$removed;
				}
			}
		}
	}
	return $removed;
}

/**
 * Screen.
 */
function mh_render_catalog_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$log        = array();
	$done       = isset( $_GET['done'] ); // phpcs:ignore WordPress.Security.NonceVerification
	$removed    = isset( $_GET['removed'] ) ? absint( $_GET['removed'] ) : -1; // phpcs:ignore WordPress.Security.NonceVerification
	if ( $done ) {
		$stored = get_transient( 'mh_catalog_log_' . get_current_user_id() );
		$log    = is_array( $stored ) ? $stored : array();
	}
	$leftovers = class_exists( 'WooCommerce' ) ? mh_catalog_leftovers() : array();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Update Categories', 'nesavu-weaves' ); ?></h1>
		<p><?php esc_html_e( 'Creates the final Nesavu Weaves categories and sub-categories and rebuilds the website menus. Your products, pages, Elementor designs and pictures are not touched. You can press the button again any time.', 'nesavu-weaves' ); ?></p>

		<?php if ( $done ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Done. Categories and menus are updated.', 'nesavu-weaves' ); ?></strong> <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open the website', 'nesavu-weaves' ); ?></a></p>
				<?php if ( $log ) : ?>
					<ul style="list-style:disc;margin-left:20px"><?php foreach ( $log as $line ) : ?><li><?php echo esc_html( $line ); ?></li><?php endforeach; ?></ul>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<?php if ( $removed >= 0 ) : ?>
			<div class="notice notice-success"><p><?php echo esc_html( sprintf( /* translators: %d: number of categories */ _n( '%d empty old category deleted.', '%d empty old categories deleted.', $removed, 'nesavu-weaves' ), $removed ) ); ?></p></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Nesavu Weaves category list', 'nesavu-weaves' ); ?></h2>
		<table class="widefat striped" style="max-width:900px">
			<thead><tr><th><?php esc_html_e( 'Category', 'nesavu-weaves' ); ?></th><th><?php esc_html_e( 'Sub-categories (from price)', 'nesavu-weaves' ); ?></th></tr></thead>
			<tbody>
			<?php foreach ( mh_catalog_tree() as $cat ) : ?>
				<tr>
					<td><strong><?php echo esc_html( $cat['name'] ); ?></strong></td>
					<td>
						<?php
						$parts = array();
						foreach ( $cat['children'] as $child ) {
							$parts[] = esc_html( $child['name'] ) . ( ! empty( $child['from'] ) ? ' <em>(₹' . esc_html( number_format_i18n( $child['from'] ) ) . ')</em>' : '' );
						}
						echo wp_kses( implode( ' · ', $parts ), array( 'em' => array() ) );
						?>
					</td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:18px">
			<input type="hidden" name="action" value="mh_catalog_apply"/>
			<?php wp_nonce_field( 'mh_catalog_apply' ); ?>
			<?php submit_button( __( 'Update categories & menu', 'nesavu-weaves' ), 'primary large', 'submit', false ); ?>
		</form>

		<?php if ( $leftovers ) : ?>
			<h2 style="margin-top:32px"><?php esc_html_e( 'Old categories not in the new list', 'nesavu-weaves' ); ?></h2>
			<p><?php esc_html_e( 'These are not used by the new menu. Categories with products stay until you move or delete those products (Products → All Products).', 'nesavu-weaves' ); ?></p>
			<table class="widefat striped" style="max-width:900px">
				<thead><tr><th><?php esc_html_e( 'Category', 'nesavu-weaves' ); ?></th><th><?php esc_html_e( 'Products', 'nesavu-weaves' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( $leftovers as $term ) : ?>
					<tr><td><?php echo esc_html( $term->name ); ?></td><td><?php echo (int) $term->count; ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="margin-top:12px" onsubmit="return confirm('<?php echo esc_js( __( 'Delete all old categories that have no products? Products are never deleted.', 'nesavu-weaves' ) ); ?>');">
				<input type="hidden" name="action" value="mh_catalog_cleanup"/>
				<?php wp_nonce_field( 'mh_catalog_cleanup' ); ?>
				<?php submit_button( __( 'Delete empty old categories', 'nesavu-weaves' ), 'secondary', 'submit', false ); ?>
			</form>
		<?php endif; ?>
	</div>
	<?php
}
