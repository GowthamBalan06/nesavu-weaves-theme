<?php
/**
 * Menus: mega-menu fields on menu items + desktop/mobile renderers.
 *
 * How to build the "Sarees" mega menu in Appearance → Menus:
 *  - Top item "Sarees"  → tick "Mega menu" and (optional) fill the featured banner fields.
 *  - Its children (e.g. "By Fabric", "By Occasion", "Shop by Type") become columns.
 *  - Their children become the links in each column.
 *  - Tick "Show links as image tiles" on a column to show square images (product
 *    category thumbnails, or the image set on the link).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Custom menu item fields.
 *
 * @return array key => [ label, type, depth ]
 */
function mh_menu_fields() {
	return array(
		'mh_badge'          => array( __( 'Badge text (e.g. NEW, SALE)', 'nesavu-weaves' ), 'text', 'all' ),
		'mh_badge_style'    => array( __( 'Badge style', 'nesavu-weaves' ), 'select', 'all' ),
		'mh_subtitle'       => array( __( 'Subtitle (mobile drawer)', 'nesavu-weaves' ), 'text', 'all' ),
		'mh_icon'           => array( __( 'Icon name (mobile drawer, e.g. texture)', 'nesavu-weaves' ), 'text', 'all' ),
		'mh_image'          => array( __( 'Image URL (tiles / banner)', 'nesavu-weaves' ), 'image', 'all' ),
		'mh_mega'           => array( __( 'Mega menu (top-level only)', 'nesavu-weaves' ), 'checkbox', 0 ),
		'mh_tiles'          => array( __( 'Show links as image tiles (mega column)', 'nesavu-weaves' ), 'checkbox', 1 ),
		'mh_view_all'       => array( __( 'Column footer link label (uses this item URL)', 'nesavu-weaves' ), 'text', 1 ),
		'mh_banner_badge'   => array( __( 'Mega banner – badge', 'nesavu-weaves' ), 'text', 0 ),
		'mh_banner_kicker'  => array( __( 'Mega banner – label', 'nesavu-weaves' ), 'text', 0 ),
		'mh_banner_title'   => array( __( 'Mega banner – title', 'nesavu-weaves' ), 'text', 0 ),
		'mh_banner_text'    => array( __( 'Mega banner – text', 'nesavu-weaves' ), 'text', 0 ),
		'mh_banner_button'  => array( __( 'Mega banner – button text', 'nesavu-weaves' ), 'text', 0 ),
		'mh_banner_url'     => array( __( 'Mega banner – button URL', 'nesavu-weaves' ), 'text', 0 ),
		'mh_price_chips'    => array( __( 'Mega – "Shop by Price" chips, one per line: Label|URL (e.g. Under ₹1,000|/shop/?max_price=1000)', 'nesavu-weaves' ), 'textarea', 0 ),
		'mh_bottom_link'    => array( __( 'Mega – bottom link label (uses this item URL, e.g. View All Sarees →)', 'nesavu-weaves' ), 'text', 0 ),
		'mh_bottom_note'    => array( __( 'Mega – bottom note (e.g. Free shipping above ₹2,999 · Secure prepaid checkout)', 'nesavu-weaves' ), 'text', 0 ),
	);
}

add_action( 'wp_nav_menu_item_custom_fields', 'mh_menu_item_fields', 10, 5 );
/**
 * Print fields in Appearance → Menus.
 *
 * @param int     $item_id Item ID.
 * @param WP_Post $item    Item.
 * @param int     $depth   Depth.
 */
function mh_menu_item_fields( $item_id, $item, $depth ) {
	wp_nonce_field( 'mh_menu_fields', 'mh_menu_fields_nonce' );
	echo '<div class="mh-menu-fields" style="clear:both;padding:10px 0;border-top:1px dashed #dcc0c1;margin-top:8px">';
	echo '<p style="margin:0 0 6px;font-weight:600;color:#6b1124">' . esc_html__( 'Theme menu options', 'nesavu-weaves' ) . '</p>';
	foreach ( mh_menu_fields() as $key => $field ) {
		if ( 'all' !== $field[2] && (int) $field[2] !== (int) $depth ) {
			continue;
		}
		$value = get_post_meta( $item_id, '_' . $key, true );
		$name  = esc_attr( $key . '[' . $item_id . ']' );
		$id    = esc_attr( 'edit-' . $key . '-' . $item_id );
		echo '<p class="description description-wide">';
		if ( 'checkbox' === $field[1] ) {
			printf( '<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>', $id, $name, checked( $value, '1', false ), esc_html( $field[0] ) ); // phpcs:ignore
		} elseif ( 'select' === $field[1] ) {
			$choices = array(
				'maroon'  => __( 'Maroon', 'nesavu-weaves' ),
				'emerald' => __( 'Emerald (light)', 'nesavu-weaves' ),
				'gold'    => __( 'Gold (light)', 'nesavu-weaves' ),
				'dot'     => __( 'Gold dot only', 'nesavu-weaves' ),
			);
			printf( '<label for="%1$s">%2$s<br><select id="%1$s" name="%3$s" class="widefat">', $id, esc_html( $field[0] ), $name ); // phpcs:ignore
			foreach ( $choices as $c_key => $c_label ) {
				printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $c_key ), selected( $value, $c_key, false ), esc_html( $c_label ) );
			}
			echo '</select></label>';
		} elseif ( 'textarea' === $field[1] ) {
			printf( '<label for="%1$s">%2$s<br><textarea id="%1$s" class="widefat" rows="4" name="%3$s">%4$s</textarea></label>', $id, esc_html( $field[0] ), $name, esc_textarea( $value ) ); // phpcs:ignore
		} else {
			$button = 'image' === $field[1] ? ' <button type="button" class="button mh-media-pick" data-target="' . $id . '">' . esc_html__( 'Choose', 'nesavu-weaves' ) . '</button>' : '';
			printf( '<label for="%1$s">%2$s<br><input type="text" id="%1$s" class="widefat" name="%3$s" value="%4$s">%5$s</label>', $id, esc_html( $field[0] ), $name, esc_attr( $value ), $button ); // phpcs:ignore
		}
		echo '</p>';
	}
	echo '</div>';
}

add_action( 'wp_update_nav_menu_item', 'mh_save_menu_item_fields', 10, 2 );
/**
 * Save menu item fields.
 *
 * @param int $menu_id Menu ID.
 * @param int $item_id Item ID.
 */
function mh_save_menu_item_fields( $menu_id, $item_id ) {
	if ( ! isset( $_POST['mh_menu_fields_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mh_menu_fields_nonce'] ) ), 'mh_menu_fields' ) ) {
		return;
	}
	foreach ( mh_menu_fields() as $key => $field ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput
		$raw = isset( $_POST[ $key ][ $item_id ] ) ? wp_unslash( $_POST[ $key ][ $item_id ] ) : '';
		if ( 'checkbox' === $field[1] ) {
			$value = $raw ? '1' : '';
		} elseif ( 'image' === $field[1] ) {
			$value = esc_url_raw( $raw );
		} elseif ( 'textarea' === $field[1] ) {
			$value = sanitize_textarea_field( $raw );
		} else {
			$value = sanitize_text_field( $raw );
		}
		if ( '' === $value ) {
			delete_post_meta( $item_id, '_' . $key );
		} else {
			update_post_meta( $item_id, '_' . $key, $value );
		}
	}
}

add_action(
	'admin_enqueue_scripts',
	function ( $hook ) {
		if ( 'nav-menus.php' !== $hook ) {
			return;
		}
		wp_enqueue_media();
		wp_add_inline_script(
			'nav-menu',
			"jQuery(function($){\$(document).on('click','.mh-media-pick',function(e){e.preventDefault();var t=\$('#'+\$(this).data('target'));var f=wp.media({title:'Choose image',multiple:false,library:{type:'image'}});f.on('select',function(){t.val(f.state().get('selection').first().toJSON().url).trigger('change');});f.open();});});"
		);
	}
);

/**
 * Build a nested menu tree for a theme location (with automatic fallback).
 *
 * @param string $location Theme location.
 * @return array
 */
function mh_get_menu_tree( $location = 'primary' ) {
	$locations = get_nav_menu_locations();
	$items     = array();
	if ( ! empty( $locations[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locations[ $location ], array( 'update_post_term_cache' => false ) );
	}

	if ( empty( $items ) ) {
		return 'primary' === $location ? mh_fallback_menu_tree() : array();
	}

	_wp_menu_item_classes_by_context( $items );

	$nodes = array();
	foreach ( $items as $item ) {
		$meta = array();
		foreach ( array_keys( mh_menu_fields() ) as $key ) {
			$meta[ $key ] = get_post_meta( $item->ID, '_' . $key, true );
		}
		$classes            = array_filter( (array) $item->classes );
		$nodes[ $item->ID ] = array(
			'id'        => $item->ID,
			'parent'    => (int) $item->menu_item_parent,
			'title'     => $item->title,
			'url'       => $item->url,
			'target'    => $item->target,
			'object'    => $item->object,
			'object_id' => (int) $item->object_id,
			'type'      => $item->type,
			'current'   => in_array( 'current-menu-item', $classes, true ) || in_array( 'current-menu-ancestor', $classes, true ) || in_array( 'current-menu-parent', $classes, true ),
			'classes'   => $classes,
			'meta'      => $meta,
			'children'  => array(),
		);
	}

	$tree = array();
	foreach ( $nodes as $id => &$node ) {
		if ( $node['parent'] && isset( $nodes[ $node['parent'] ] ) ) {
			$nodes[ $node['parent'] ]['children'][] = &$node;
		} else {
			$tree[] = &$node;
		}
	}
	unset( $node );
	if ( 'primary' === $location ) {
		$tree = mh_menu_prune_hidden( $tree );
	}
	return $tree;
}

/**
 * Product categories that stay in the shop but are NOT shown in the header / drawer menu.
 * Change with the `mh_menu_hidden_categories` filter.
 *
 * @return string[] Category slugs.
 */
function mh_menu_hidden_categories() {
	return (array) apply_filters( 'mh_menu_hidden_categories', array( 'designer-sarees', 'handloom-soft-silk-sarees', 'mens-wear' ) );
}

/**
 * Remove hidden categories (and everything below them) from nested menu levels.
 * Top-level items are never removed.
 *
 * @param array $nodes Nodes.
 * @param int   $depth Depth.
 * @return array
 */
function mh_menu_prune_hidden( $nodes, $depth = 0 ) {
	$hidden = mh_menu_hidden_categories();
	$out    = array();
	foreach ( $nodes as $node ) {
		if ( $depth > 0 && 'product_cat' === $node['object'] && $node['object_id'] ) {
			$term = get_term( (int) $node['object_id'], 'product_cat' );
			if ( $term && ! is_wp_error( $term ) && in_array( $term->slug, $hidden, true ) ) {
				continue;
			}
		}
		$had_children = ! empty( $node['children'] );
		if ( $had_children ) {
			$node['children'] = mh_menu_prune_hidden( $node['children'], $depth + 1 );
		}
		if ( $depth > 0 && 'product_cat' === $node['object'] && $node['object_id'] && function_exists( 'mh_hide_empty_categories' ) && mh_hide_empty_categories() ) {
			if ( ! mh_cat_has_products( (int) $node['object_id'] ) ) {
				continue; // No products yet – keep the menu clean.
			}
		}
		$out[] = $node;
	}
	return $out;
}

/**
 * Fallback menu built from pages + product categories (used until a menu is assigned).
 *
 * @return array
 */
function mh_fallback_menu_tree() {
	$make = function ( $title, $url, $extra = array() ) {
		return array_merge(
			array(
				'id'        => 0,
				'title'     => $title,
				'url'       => $url,
				'target'    => '',
				'object'    => '',
				'object_id' => 0,
				'type'      => 'custom',
				'current'   => false,
				'classes'   => array(),
				'meta'      => array(),
				'children'  => array(),
			),
			$extra
		);
	};

	$tree   = array();
	$tree[] = $make( __( 'Home', 'nesavu-weaves' ), home_url( '/' ), array( 'current' => is_front_page() ) );
	if ( function_exists( 'wc_get_page_permalink' ) ) {
		$tree[] = $make( __( 'Shop', 'nesavu-weaves' ), wc_get_page_permalink( 'shop' ), array( 'current' => function_exists( 'is_shop' ) && is_shop() ) );

		$parents = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
				'number'     => 3,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $parents ) ) {
			foreach ( $parents as $parent ) {
				$children = get_terms(
					array(
						'taxonomy'   => 'product_cat',
						'parent'     => $parent->term_id,
						'hide_empty' => false,
					)
				);
				$node     = $make(
					$parent->name,
					get_term_link( $parent ),
					array(
						'object'    => 'product_cat',
						'object_id' => $parent->term_id,
						'type'      => 'taxonomy',
						'current'   => is_tax( 'product_cat', $parent->term_id ),
					)
				);
				if ( ! is_wp_error( $children ) && $children ) {
					$column = $make( $parent->name, get_term_link( $parent ), array( 'meta' => array( 'mh_view_all' => __( 'View all', 'nesavu-weaves' ) ) ) );
					foreach ( $children as $child ) {
						$column['children'][] = $make(
							$child->name,
							get_term_link( $child ),
							array(
								'object'    => 'product_cat',
								'object_id' => $child->term_id,
								'type'      => 'taxonomy',
							)
						);
					}
					$node['children'][] = $column;
					$node['meta']       = array( 'mh_mega' => '1' );
				}
				$tree[] = $node;
			}
		}
	}
	foreach ( array( 'our-story' => __( 'Our Story', 'nesavu-weaves' ), 'contact' => __( 'Contact', 'nesavu-weaves' ) ) as $slug => $label ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			$tree[] = $make( $label, get_permalink( $page ), array( 'current' => is_page( $page->ID ) ) );
		}
	}
	return $tree;
}

/**
 * Small badge next to a menu label.
 *
 * @param array  $meta Item meta.
 * @param string $size sm|md.
 * @return string
 */
function mh_menu_badge( $meta, $size = 'sm' ) {
	if ( empty( $meta['mh_badge'] ) && ( empty( $meta['mh_badge_style'] ) || 'dot' !== $meta['mh_badge_style'] ) ) {
		return '';
	}
	$style = ! empty( $meta['mh_badge_style'] ) ? $meta['mh_badge_style'] : 'maroon';
	if ( 'dot' === $style ) {
		return '<span class="w-1.5 h-1.5 rounded-full bg-secondary shrink-0"></span>';
	}
	$styles = array(
		'maroon'  => 'bg-primary-container text-on-primary',
		'emerald' => 'bg-tertiary-fixed text-on-tertiary-fixed',
		'gold'    => 'bg-secondary-fixed text-on-secondary-fixed',
	);
	$cls  = isset( $styles[ $style ] ) ? $styles[ $style ] : $styles['maroon'];
	$text = 'md' === $size ? 'text-[9px] px-2 py-0.5' : 'text-[8px] px-1.5 py-px';
	return '<span class="' . esc_attr( $cls . ' ' . $text ) . ' font-label-sm rounded uppercase tracking-wider font-bold whitespace-nowrap">' . esc_html( $meta['mh_badge'] ) . '</span>';
}

/**
 * Image for a menu item (custom image → product category thumbnail → placeholder).
 *
 * @param array  $node Node.
 * @param string $size Image size.
 * @return string URL.
 */
function mh_menu_item_image( $node, $size = 'mh-tile' ) {
	if ( ! empty( $node['meta']['mh_image'] ) ) {
		return $node['meta']['mh_image'];
	}
	if ( 'product_cat' === $node['object'] && $node['object_id'] ) {
		$thumb = get_term_meta( $node['object_id'], 'thumbnail_id', true );
		if ( $thumb ) {
			$src = wp_get_attachment_image_url( (int) $thumb, $size );
			if ( $src ) {
				return $src;
			}
		}
	}
	return mh_placeholder( 'square' );
}

/**
 * Link attributes.
 *
 * @param array $node Node.
 * @return string
 */
function mh_menu_link_attrs( $node ) {
	$attrs = ' href="' . esc_url( $node['url'] ? $node['url'] : '#' ) . '"';
	if ( ! empty( $node['target'] ) ) {
		$attrs .= ' target="' . esc_attr( $node['target'] ) . '" rel="noopener"';
	}
	if ( ! empty( $node['current'] ) ) {
		$attrs .= ' aria-current="page"';
	}
	return $attrs;
}

/**
 * Desktop navigation (with mega menu + dropdowns).
 */
function mh_desktop_menu() {
	$tree = mh_get_menu_tree( 'primary' );
	if ( ! $tree ) {
		return;
	}
	echo '<ul class="mh-nav flex items-center justify-center gap-5 xl:gap-7 2xl:gap-[36px] text-[12px] tracking-[0.14em] uppercase font-medium text-[#3B2418] whitespace-nowrap">';
	foreach ( $tree as $node ) {
		$has_children = ! empty( $node['children'] );
		$is_mega      = $has_children && ! empty( $node['meta']['mh_mega'] );
		$li_class     = 'mh-nav__item' . ( $has_children ? ' mh-has-dropdown' : '' ) . ( $is_mega ? ' mh-has-mega' : ' relative' ) . ( $node['current'] ? ' is-current' : '' );
		echo '<li class="' . esc_attr( $li_class ) . '">';
		echo '<a class="mh-nav__link relative flex items-center gap-1 py-2 transition-colors hover:text-[#6B1E2E]"' . mh_menu_link_attrs( $node ) . ( $has_children ? ' aria-haspopup="true" aria-expanded="false"' : '' ) . '>'; // phpcs:ignore
		echo '<span>' . esc_html( $node['title'] ) . '</span>';
		echo mh_menu_badge( $node['meta'] ); // phpcs:ignore
		if ( $has_children ) {
			mh_the_icon( 'expand_more', 'mh-nav__caret text-[15px] transition-transform duration-200' );
		}
		echo '<span class="mh-nav__bar absolute bottom-0 left-0 h-[2px] bg-[#B8913A] transition-all duration-200"></span>';
		echo '</a>';
		if ( $is_mega ) {
			mh_render_mega_panel( $node );
		} elseif ( $has_children ) {
			mh_render_dropdown( $node['children'] );
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Simple dropdown (240px, thin gold top border).
 *
 * @param array $children Children.
 */
function mh_render_dropdown( $children ) {
	echo '<div class="mh-dropdown absolute left-0 top-full z-50">';
	echo '<ul class="mh-dropdown__list normal-case">';
	foreach ( $children as $child ) {
		echo '<li><a class="mh-dropdown__link"' . mh_menu_link_attrs( $child ) . '><span>' . esc_html( $child['title'] ) . '</span>' . mh_menu_badge( $child['meta'], 'md' ) . '</a></li>'; // phpcs:ignore
	}
	echo '</ul></div>';
}

/**
 * Parse "Label|URL" lines.
 *
 * @param string $value Raw.
 * @return array
 */
function mh_menu_pairs( $value ) {
	$out = array();
	foreach ( mh_lines( $value ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( $parts[0] ) {
			$out[] = array( $parts[0], isset( $parts[1] ) ? mh_url( $parts[1] ) : '#' );
		}
	}
	return $out;
}

/**
 * Full-width mega menu: one clean row of category columns, optional feature card, price chips and bottom bar.
 *
 * @param array $node Top-level node.
 */
function mh_render_mega_panel( $node ) {
	$meta       = $node['meta'];
	$has_banner = ! empty( $meta['mh_banner_title'] ) || ! empty( $meta['mh_image'] );
	$columns    = array_values(
		array_filter(
			$node['children'],
			function ( $c ) {
				return empty( $c['meta']['mh_tiles'] );
			}
		)
	);
	$columns    = array_slice( $columns, 0, 6 );
	$chips      = ! empty( $meta['mh_price_chips'] ) ? mh_menu_pairs( $meta['mh_price_chips'] ) : array();
	?>
	<div class="mh-mega absolute left-0 right-0 top-full z-50">
		<div class="mh-mega__panel normal-case tracking-normal font-normal whitespace-normal">
			<div class="mh-mega__inner<?php echo $has_banner ? ' has-card' : ''; ?>">
				<div class="mh-mega__main">
					<div class="mh-mega__cols" style="--mh-cols:<?php echo (int) max( 1, count( $columns ) ); ?>">
						<?php foreach ( $columns as $column ) : ?>
							<div class="mh-mega__col">
								<?php if ( $column['url'] && '#' !== $column['url'] ) : ?>
									<a class="mh-mega__title" href="<?php echo esc_url( $column['url'] ); ?>"><?php echo esc_html( $column['title'] ); ?></a>
								<?php else : ?>
									<h4 class="mh-mega__title"><?php echo esc_html( $column['title'] ); ?></h4>
								<?php endif; ?>
								<ul class="mh-mega__links">
									<?php foreach ( $column['children'] as $link ) : ?>
										<li><a<?php echo mh_menu_link_attrs( $link ); // phpcs:ignore ?>><span><?php echo esc_html( $link['title'] ); ?></span><?php echo mh_menu_badge( $link['meta'] ); // phpcs:ignore ?></a></li>
									<?php endforeach; ?>
								</ul>
								<?php if ( ! empty( $column['children'] ) && $column['url'] && '#' !== $column['url'] ) : ?>
									<a class="mh-mega__all" href="<?php echo esc_url( $column['url'] ); ?>"><?php esc_html_e( 'View all', 'nesavu-weaves' ); ?> <span aria-hidden="true">&rarr;</span></a>
								<?php endif; ?>
							</div>
						<?php endforeach; ?>
					</div>
					<?php if ( $chips || ! empty( $meta['mh_bottom_link'] ) || ! empty( $meta['mh_bottom_note'] ) ) : ?>
						<div class="mh-mega__foot">
							<?php if ( $chips ) : ?>
								<div class="mh-mega__chips">
									<span><?php esc_html_e( 'Shop by price', 'nesavu-weaves' ); ?></span>
									<?php foreach ( $chips as $chip ) : ?>
										<a href="<?php echo esc_url( $chip[1] ); ?>"><?php echo esc_html( $chip[0] ); ?></a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
							<?php if ( ! empty( $meta['mh_bottom_link'] ) ) : ?>
								<a class="mh-mega__shopall"<?php echo mh_menu_link_attrs( $node ); // phpcs:ignore ?>><?php echo esc_html( $meta['mh_bottom_link'] ); ?></a>
							<?php elseif ( ! empty( $meta['mh_bottom_note'] ) ) : ?>
								<span class="mh-mega__note"><?php echo esc_html( $meta['mh_bottom_note'] ); ?></span>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
				<?php if ( $has_banner ) : ?>
					<a class="mh-mega__card" href="<?php echo esc_url( mh_url( ! empty( $meta['mh_banner_url'] ) ? $meta['mh_banner_url'] : $node['url'] ) ); ?>">
						<span class="mh-mega__card-img">
							<img src="<?php echo esc_url( ! empty( $meta['mh_image'] ) ? $meta['mh_image'] : mh_placeholder( 'portrait' ) ); ?>" alt="" loading="lazy"/>
							<?php if ( ! empty( $meta['mh_banner_badge'] ) ) : ?>
								<span class="mh-mega__card-badge"><?php echo esc_html( $meta['mh_banner_badge'] ); ?></span>
							<?php endif; ?>
						</span>
						<span class="mh-mega__card-title"><?php echo esc_html( $meta['mh_banner_title'] ); ?></span>
						<?php if ( ! empty( $meta['mh_banner_button'] ) ) : ?>
							<span class="mh-mega__card-btn"><?php echo esc_html( $meta['mh_banner_button'] ); ?></span>
						<?php endif; ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Mobile drawer accordion menu (uppercase links, <details> accordions, mega columns become groups).
 */
function mh_mobile_menu() {
	$tree = mh_get_menu_tree( 'primary' );
	echo '<nav class="mh-mobile-nav flex-1 overflow-y-auto p-5 space-y-1 text-[13px] tracking-[0.08em] uppercase text-[#3B2418] mh-scrollbar" aria-label="' . esc_attr__( 'Mobile menu', 'nesavu-weaves' ) . '">';
	foreach ( $tree as $node ) {
		if ( empty( $node['children'] ) ) {
			echo '<a class="flex items-center justify-between gap-2 py-3 border-b border-champagne-border/40 hover:text-[#6B1E2E]' . ( $node['current'] ? ' text-[#6B1E2E] font-semibold' : '' ) . '"' . mh_menu_link_attrs( $node ) . '><span>' . esc_html( $node['title'] ) . '</span>' . mh_menu_badge( $node['meta'], 'md' ) . '</a>'; // phpcs:ignore
			continue;
		}
		$is_mega = ! empty( $node['meta']['mh_mega'] );
		echo '<details class="group border-b border-champagne-border/40"' . ( $node['current'] ? ' open' : '' ) . '>';
		echo '<summary class="flex items-center justify-between py-3 cursor-pointer hover:text-[#6B1E2E] list-none"><span>' . esc_html( $node['title'] ) . '</span>' . mh_icon( 'expand_more', 'text-[16px] transition-transform group-open:rotate-180' ) . '</summary>'; // phpcs:ignore
		echo '<div class="pl-4 pb-3 space-y-3 text-[12px] normal-case tracking-normal text-charcoal-muted">';
		if ( $node['url'] && '#' !== $node['url'] ) {
			echo '<a class="block font-semibold text-[#6B1E2E] uppercase text-[11px] tracking-wider" href="' . esc_url( $node['url'] ) . '">' . esc_html__( 'View all', 'nesavu-weaves' ) . ' ' . esc_html( $node['title'] ) . ' →</a>';
		}
		foreach ( $node['children'] as $child ) {
			if ( $is_mega && ! empty( $child['children'] ) ) {
				if ( ! empty( $child['meta']['mh_tiles'] ) ) {
					continue;
				}
				echo '<div><a class="font-semibold text-[#6B1E2E] uppercase text-[11px] block mb-1"' . mh_menu_link_attrs( $child ) . '>' . esc_html( $child['title'] ) . '</a><div class="space-y-1.5 pl-2">'; // phpcs:ignore
				foreach ( $child['children'] as $link ) {
					echo '<a class="block hover:text-[#6B1E2E] py-0.5"' . mh_menu_link_attrs( $link ) . '>' . esc_html( $link['title'] ) . '</a>'; // phpcs:ignore
				}
				echo '</div></div>';
			} else {
				echo '<a class="flex items-center gap-2 hover:text-[#6B1E2E] py-0.5"' . mh_menu_link_attrs( $child ) . '><span>' . esc_html( $child['title'] ) . '</span>' . mh_menu_badge( $child['meta'] ) . '</a>'; // phpcs:ignore
			}
		}
		echo '</div></details>';
	}
	echo '</nav>';
}

/**
 * Mobile: flatten mega columns into one list of links.
 *
 * @param array $node Node.
 * @return array
 */
function mh_flatten_mobile_children( $node ) {
	if ( empty( $node['children'] ) ) {
		return array();
	}
	if ( empty( $node['meta']['mh_mega'] ) ) {
		return $node['children'];
	}
	$out = array();
	foreach ( $node['children'] as $column ) {
		if ( ! empty( $column['meta']['mh_tiles'] ) ) {
			continue; // Tiles duplicate the links on mobile.
		}
		foreach ( $column['children'] as $child ) {
			$out[] = $child;
		}
	}
	return $out;
}

/**
 * Simple vertical menu for footer columns.
 *
 * @param string $location Location.
 * @param string $class    UL classes.
 */
function mh_footer_menu( $location, $class = '' ) {
	if ( ! has_nav_menu( $location ) ) {
		return;
	}
	wp_nav_menu(
		array(
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => 1,
			'fallback_cb'    => false,
		)
	);
}
