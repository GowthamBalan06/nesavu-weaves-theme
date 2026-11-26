<?php
/**
 * WooCommerce template helpers: product card pieces, badges, swatches, prices.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Small gold label above the product title.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mh_product_kicker( $product ) {
	$kicker = $product->get_meta( '_mh_kicker' );
	if ( $kicker ) {
		return $kicker;
	}
	$terms = get_the_terms( $product->get_id(), 'product_cat' );
	if ( $terms && ! is_wp_error( $terms ) ) {
		// Prefer the deepest category.
		usort(
			$terms,
			function ( $a, $b ) {
				return count( get_ancestors( $b->term_id, 'product_cat' ) ) - count( get_ancestors( $a->term_id, 'product_cat' ) );
			}
		);
		$name = $terms[0]->name;
		$fab  = $product->get_attribute( 'pa_fabric' );
		if ( $fab && false === stripos( $name, $fab ) ) {
			$fab = trim( explode( ',', $fab )[0] );
			return $name . ' • ' . $fab;
		}
		return $name;
	}
	return '';
}

/**
 * Subtitle line below the product title.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mh_product_subtitle( $product ) {
	$subtitle = $product->get_meta( '_mh_subtitle' );
	if ( $subtitle ) {
		return $subtitle;
	}
	$parts = array();
	foreach ( array( 'pa_weave', 'pa_zari', 'pa_occasion' ) as $attr ) {
		$value = $product->get_attribute( $attr );
		if ( $value ) {
			$parts[] = trim( explode( ',', $value )[0] );
		}
		if ( count( $parts ) >= 2 ) {
			break;
		}
	}
	return implode( ' | ', $parts );
}

/**
 * Highest discount percentage of a product (works for variable products).
 *
 * @param WC_Product $product Product.
 * @return int
 */
function mh_discount_percent( $product ) {
	if ( ! $product->is_on_sale() ) {
		return 0;
	}
	$max = 0;
	if ( $product->is_type( 'variable' ) ) {
		foreach ( $product->get_visible_children() as $child_id ) {
			$child = wc_get_product( $child_id );
			if ( $child && $child->is_on_sale() && (float) $child->get_regular_price() > 0 ) {
				$max = max( $max, round( 100 - ( (float) $child->get_sale_price() / (float) $child->get_regular_price() * 100 ) ) );
			}
		}
		return (int) $max;
	}
	$regular = (float) $product->get_regular_price();
	$sale    = (float) $product->get_sale_price();
	if ( $regular > 0 && $sale > 0 ) {
		$max = round( 100 - ( $sale / $regular * 100 ) );
	}
	return (int) $max;
}

/**
 * Badge style classes.
 *
 * @param string $style Style key.
 * @return string
 */
function mh_badge_classes( $style ) {
	$map = array(
		'outline' => 'bg-surface-container-low/95 backdrop-blur-[2px] text-primary border border-secondary',
		'maroon'  => 'bg-[#6B1E2E] text-white',
		'gold'    => 'bg-[#775a19] text-white',
		'emerald' => 'bg-surface-container-low/95 text-primary border border-secondary',
		'red'     => 'bg-error text-on-error',
	);
	return isset( $map[ $style ] ) ? $map[ $style ] : $map['outline'];
}

/**
 * Card image badges (custom badge + optional second badge).
 *
 * @param WC_Product $product Product.
 */
function mh_product_badges( $product ) {
	$badges = array();
	foreach ( array( '', '2' ) as $n ) {
		$custom = $product->get_meta( '_mh_badge' . $n );
		if ( $custom ) {
			$style    = $product->get_meta( '_mh_badge' . $n . '_style' ) ? $product->get_meta( '_mh_badge' . $n . '_style' ) : 'outline';
			$badges[] = '<span class="' . esc_attr( mh_badge_classes( $style ) ) . ' px-2.5 py-1 rounded font-label-caps text-[10px] leading-3 uppercase tracking-wider w-max">' . esc_html( $custom ) . '</span>';
		}
	}
	if ( ! $badges && $product->is_on_sale() && $product->is_in_stock() ) {
		$badges[] = '<span class="' . esc_attr( mh_badge_classes( 'maroon' ) ) . ' px-2.5 py-1 rounded font-label-caps text-[10px] leading-3 uppercase tracking-wider w-max">' . esc_html__( 'Sale', 'nesavu-weaves' ) . '</span>';
	}
	if ( ! $badges ) {
		return;
	}
	echo '<div class="absolute top-3 left-3 flex flex-col gap-1.5 z-10 pointer-events-none">' . implode( '', $badges ) . '</div>'; // phpcs:ignore
}

/**
 * Colour swatches of a product (from a colour attribute).
 *
 * @param WC_Product $product Product.
 * @param int        $limit   Max swatches.
 * @return array [ [name, hex], … ]
 */
function mh_product_colors( $product, $limit = 4 ) {
	$out = array();
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->is_taxonomy() || ! mh_is_colour_taxonomy( $attribute->get_name() ) ) {
			continue;
		}
		foreach ( $attribute->get_terms() as $term ) {
			$out[] = array( $term->name, mh_term_color( $term ) );
			if ( count( $out ) >= $limit ) {
				return $out;
			}
		}
	}
	return $out;
}

/**
 * Wishlist heart button.
 *
 * @param int    $product_id Product ID.
 * @param string $variant    card|single|inline.
 */
function mh_wishlist_button( $product_id, $variant = 'card' ) {
	$active = in_array( (int) $product_id, mh_wishlist_ids(), true );
	if ( 'single' === $variant ) {
		printf(
			'<button type="button" class="mh-wish w-10 h-10 rounded-full bg-surface-container-lowest/90 backdrop-blur-md text-primary flex items-center justify-center hover:bg-primary-container hover:text-on-primary transition-colors shadow-sm%3$s" data-mh-wishlist="%1$d" aria-pressed="%4$s" aria-label="%2$s">%5$s%6$s</button>',
			(int) $product_id,
			esc_attr__( 'Add to wishlist', 'nesavu-weaves' ),
			$active ? ' is-active' : '',
			$active ? 'true' : 'false',
			mh_icon( 'favorite', 'mh-wish__off text-[20px]' ),
			mh_icon( 'favorite-fill', 'mh-wish__on text-[20px]' )
		);
		return;
	}
	if ( 'inline' === $variant ) {
		printf(
			'<button type="button" class="mh-wish mh-wish--inline inline-flex items-center gap-1.5 font-label-md text-label-md text-primary hover:underline underline-offset-4%3$s" data-mh-wishlist="%1$d" aria-pressed="%4$s">%5$s%6$s<span class="mh-wish__label-off">%2$s</span><span class="mh-wish__label-on">%7$s</span></button>',
			(int) $product_id,
			esc_html__( 'Add to Wishlist', 'nesavu-weaves' ),
			$active ? ' is-active' : '',
			$active ? 'true' : 'false',
			mh_icon( 'favorite', 'mh-wish__off text-[18px]' ),
			mh_icon( 'favorite-fill', 'mh-wish__on text-[18px]' ),
			esc_html__( 'Saved to Wishlist', 'nesavu-weaves' )
		);
		return;
	}
	printf(
		'<button type="button" class="mh-wish absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 backdrop-blur-[2px] text-primary hover:text-secondary flex items-center justify-center transition-colors shadow-sm z-10%3$s" data-mh-wishlist="%1$d" aria-pressed="%4$s" aria-label="%2$s">%5$s%6$s</button>',
		(int) $product_id,
		esc_attr__( 'Add to wishlist', 'nesavu-weaves' ),
		$active ? ' is-active' : '',
		$active ? 'true' : 'false',
		mh_icon( 'favorite', 'mh-wish__off text-[18px]' ),
		mh_icon( 'favorite-fill', 'mh-wish__on text-[18px]' )
	);
}

/**
 * Add-to-cart link/button for cards (AJAX for simple products).
 *
 * @param WC_Product $product Product.
 * @param string     $variant overlay|icon|small|block.
 */
function mh_card_cart_button( $product, $variant = 'overlay' ) {
	$ajax    = $product->supports( 'ajax_add_to_cart' ) && $product->is_purchasable() && $product->is_in_stock();
	$classes = array( 'button', 'product_type_' . $product->get_type() );
	if ( $ajax ) {
		$classes[] = 'add_to_cart_button';
		$classes[] = 'ajax_add_to_cart';
	}
	$label = $product->add_to_cart_text();
	$attrs = sprintf(
		'href="%1$s" data-quantity="1" data-product_id="%2$d" data-product_sku="%3$s" aria-label="%4$s" rel="nofollow"',
		esc_url( $product->add_to_cart_url() ),
		(int) $product->get_id(),
		esc_attr( $product->get_sku() ),
		esc_attr( wp_strip_all_tags( $product->add_to_cart_description() ) )
	);

	if ( 'icon' === $variant ) {
		echo '<a ' . $attrs . ' class="' . esc_attr( implode( ' ', $classes ) ) . ' mh-card-cart-icon w-8 h-8 shrink-0 rounded bg-primary-container text-on-primary flex items-center justify-center hover:bg-primary transition-colors">' . mh_icon( $ajax ? 'add' : 'arrow_forward', 'text-[18px]' ) . '</a>'; // phpcs:ignore
		return;
	}
	if ( 'block' === $variant ) {
		echo '<a ' . $attrs . ' class="' . esc_attr( implode( ' ', $classes ) ) . ' mh-card-cart-block w-full py-2.5 bg-[#550815] text-white font-label-caps text-[11px] leading-4 uppercase tracking-wider rounded flex items-center justify-center gap-1.5 hover:bg-[#6B1E2E] transition-colors">' . mh_icon( 'shopping_bag', 'text-[15px]' ) . '<span>' . esc_html( $ajax ? __( 'Add to Cart', 'nesavu-weaves' ) : $label ) . '</span></a>'; // phpcs:ignore
		return;
	}
	if ( 'small' === $variant ) {
		echo '<a ' . $attrs . ' class="' . esc_attr( implode( ' ', $classes ) ) . ' inline-flex items-center gap-1 bg-primary-container text-on-primary px-3 py-1.5 rounded font-label-sm text-label-sm uppercase tracking-wider hover:bg-primary transition-colors">' . mh_icon( 'shopping_bag', 'text-[14px]' ) . '<span>' . esc_html( $ajax ? __( 'Add', 'nesavu-weaves' ) : $label ) . '</span></a>'; // phpcs:ignore
		return;
	}
	echo '<div class="mh-card-cart absolute inset-x-3 bottom-3 opacity-0 translate-y-1 group-hover:opacity-100 group-hover:translate-y-0 focus-within:opacity-100 transition-all duration-300 z-10 hidden lg:block">';
	echo '<a ' . $attrs . ' class="' . esc_attr( implode( ' ', $classes ) ) . ' w-full bg-primary-container/95 text-on-primary font-label-md text-label-md py-2.5 rounded uppercase tracking-wider shadow-md hover:bg-primary transition-colors flex items-center justify-center gap-1.5">' . mh_icon( 'shopping_bag', 'text-[18px]' ) . '<span>' . esc_html( $label ) . '</span></a>'; // phpcs:ignore
	echo '</div>';
}

/**
 * Hover (second) image for cards.
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mh_card_hover_image( $product ) {
	$ids = $product->get_gallery_image_ids();
	if ( ! $ids ) {
		return '';
	}
	$src = wp_get_attachment_image_url( $ids[0], 'woocommerce_thumbnail' );
	if ( ! $src ) {
		return '';
	}
	// Loaded by theme.js on the first mouse hover (never downloaded on phones).
	return sprintf(
		'<img class="mh-card__hover absolute inset-0 w-full h-full object-cover opacity-0 group-hover:opacity-100 transition-opacity duration-500" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7" data-mh-hover-src="%s" alt="" aria-hidden="true" decoding="async"/>',
		esc_url( $src )
	);
}

/**
 * Category tile (used by parent category pages, search no-results, 404).
 *
 * @param WP_Term $term  Term.
 * @param string  $style compact|overlay.
 */
function mh_category_tile( $term, $style = 'compact' ) {
	$thumb = function_exists( 'mh_term_tile_image' ) ? mh_term_tile_image( $term ) : (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
	$badge = get_term_meta( $term->term_id, 'mh_tile_badge', true );
	$url   = get_term_link( $term );
	if ( 'overlay' === $style ) {
		?>
		<a class="group relative block aspect-[4/5] rounded-lg overflow-hidden bg-surface-container-high border border-outline-variant/30" href="<?php echo esc_url( $url ); ?>">
			<?php echo mh_img( $thumb, 'woocommerce_thumbnail', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', $term->name, 'portrait' ); // phpcs:ignore ?>
			<span class="absolute inset-0 bg-gradient-to-t from-primary/90 via-primary/30 to-transparent"></span>
			<span class="absolute bottom-0 inset-x-0 p-4">
				<?php if ( $term->parent ) : ?>
					<span class="block font-label-sm text-[10px] uppercase tracking-widest text-secondary-fixed mb-1"><?php echo esc_html( get_term( $term->parent )->name ); ?></span>
				<?php endif; ?>
				<span class="block font-headline-sm text-title-lg text-on-primary leading-tight"><?php echo esc_html( $term->name ); ?></span>
			</span>
		</a>
		<?php
		return;
	}
	?>
	<a class="group block shrink-0 w-[150px] md:w-auto bg-surface-container-lowest border border-outline-variant/30 rounded-lg p-2 hover:border-primary/40 hover:shadow-[0_12px_32px_-8px_rgba(107,17,36,0.08)] transition-all" href="<?php echo esc_url( $url ); ?>">
		<span class="relative block aspect-square rounded overflow-hidden bg-surface-container">
			<?php echo mh_img( $thumb, 'mh-tile', 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500', $term->name, 'square' ); // phpcs:ignore ?>
			<?php if ( $badge ) : ?>
				<span class="absolute top-2 left-2 bg-tertiary-container text-on-tertiary-container px-1.5 py-0.5 rounded text-[9px] font-label-sm font-bold uppercase tracking-wider"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
		</span>
		<span class="block px-1.5 pt-3 pb-1">
			<span class="block font-headline-sm text-[16px] text-primary group-hover:underline underline-offset-4 leading-tight"><?php echo esc_html( $term->name ); ?></span>
			<?php /* translators: %d: products count */ ?>
			<span class="block font-body-sm text-body-sm text-on-surface-variant mt-0.5"><?php echo esc_html( sprintf( _n( '%d Product', '%d Products', (int) $term->count, 'nesavu-weaves' ), (int) $term->count ) ); ?></span>
		</span>
	</a>
	<?php
}

/**
 * Stock status pill (wishlist, cart).
 *
 * @param WC_Product $product Product.
 * @return string
 */
function mh_stock_pill( $product ) {
	if ( ! $product->is_in_stock() ) {
		return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-surface-container text-on-surface-variant font-label-sm text-[10px] uppercase tracking-wider font-semibold border border-outline-variant/40"><span class="w-1.5 h-1.5 rounded-full bg-outline"></span>' . esc_html__( 'Out of stock', 'nesavu-weaves' ) . '</span>';
	}
	$qty = $product->get_stock_quantity();
	if ( $product->managing_stock() && $qty && $qty <= 3 ) {
		/* translators: %d: stock left */
		return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-secondary-fixed/60 text-on-secondary-fixed-variant font-label-sm text-[10px] uppercase tracking-wider font-semibold border border-secondary/30">' . mh_icon( 'hourglass_top', 'text-[12px]' ) . esc_html( sprintf( __( 'Only %d left', 'nesavu-weaves' ), $qty ) ) . '</span>';
	}
	return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-tertiary-fixed/60 text-on-tertiary-fixed-variant font-label-sm text-[10px] uppercase tracking-wider font-semibold border border-tertiary/20"><span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>' . esc_html__( 'In stock', 'nesavu-weaves' ) . '</span>';
}

/**
 * Section heading block used by related products, cart suggestions, etc.
 *
 * @param string $kicker Kicker.
 * @param string $title  Title.
 * @param string $text   Text.
 * @param string $align  center|left.
 * @param string $link   Optional link HTML (left aligned only).
 */
function mh_section_heading( $kicker, $title, $text = '', $align = 'center', $link = '' ) {
	if ( 'left' === $align ) {
		echo '<div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8 md:mb-10">';
		echo '<div>';
		mh_kicker( $kicker, 'mb-2' );
		echo '<h2 class="font-headline-md text-headline-md-mobile md:text-headline-lg text-primary">' . esc_html( $title ) . '</h2>';
		if ( $text ) {
			echo '<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-2xl">' . esc_html( $text ) . '</p>';
		}
		echo '</div>';
		echo $link; // phpcs:ignore
		echo '</div>';
		return;
	}
	echo '<div class="text-center max-w-2xl mx-auto mb-8 md:mb-12">';
	mh_kicker( $kicker, 'mb-3' );
	echo '<h2 class="font-headline-md text-headline-md-mobile md:text-headline-lg text-primary">' . esc_html( $title ) . '</h2>';
	echo '<div class="w-12 h-px bg-secondary mx-auto my-4"></div>';
	if ( $text ) {
		echo '<p class="font-body-md text-body-md text-on-surface-variant">' . esc_html( $text ) . '</p>';
	}
	echo '</div>';
}

/**
 * Render a list of products with the theme card (used by widgets, search, cart).
 *
 * @param int[]  $ids     Product IDs.
 * @param int    $columns Columns (desktop).
 * @param string $context Loop name.
 */
function mh_render_product_grid( $ids, $columns = 4, $context = 'mh_grid', $props = array() ) {
	if ( ! $ids ) {
		return;
	}
	global $post;
	$original = $post;
	wc_set_loop_prop( 'name', $context );
	wc_set_loop_prop( 'columns', $columns );
	foreach ( (array) $props as $prop => $value ) {
		wc_set_loop_prop( $prop, $value );
	}
	woocommerce_product_loop_start();
	foreach ( $ids as $id ) {
		$post = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride
		if ( ! $post ) {
			continue;
		}
		setup_postdata( $post );
		wc_get_template_part( 'content', 'product' );
	}
	woocommerce_product_loop_end();
	$post = $original; // phpcs:ignore WordPress.WP.GlobalVariablesOverride
	wp_reset_postdata();
	wc_reset_loop();
}

/**
 * Product specifications (attributes + weight/dimensions) for the spec tables.
 *
 * @param WC_Product $product Product.
 * @return array label => value
 */
function mh_product_specs( $product ) {
	$specs = array();
	foreach ( $product->get_attributes() as $attribute ) {
		if ( ! $attribute->get_visible() ) {
			continue;
		}
		if ( $attribute->is_taxonomy() ) {
			$values = wc_get_product_terms( $product->get_id(), $attribute->get_name(), array( 'fields' => 'names' ) );
			$label  = wc_attribute_label( $attribute->get_name() );
		} else {
			$values = $attribute->get_options();
			$label  = $attribute->get_name();
		}
		if ( $values ) {
			$specs[ $label ] = implode( ', ', array_map( 'wp_strip_all_tags', $values ) );
		}
	}
	if ( $product->has_weight() ) {
		$specs[ __( 'Weight', 'nesavu-weaves' ) ] = wc_format_weight( $product->get_weight() );
	}
	if ( $product->has_dimensions() ) {
		$specs[ __( 'Dimensions', 'nesavu-weaves' ) ] = wc_format_dimensions( $product->get_dimensions( false ) );
	}
	return apply_filters( 'mh_product_specs', $specs, $product );
}

/**
 * Spec table markup.
 *
 * @param WC_Product $product Product.
 */
function mh_spec_table( $product ) {
	$specs = mh_product_specs( $product );
	if ( ! $specs ) {
		return;
	}
	echo '<div class="bg-surface-container-lowest rounded-lg border border-outline-variant/30 overflow-hidden text-body-sm font-body-sm">';
	$i = 0;
	foreach ( $specs as $label => $value ) {
		$bg = 0 === $i % 2 ? ' bg-surface-container-low/50' : '';
		echo '<div class="grid grid-cols-3 gap-3 p-3.5' . ( $i < count( $specs ) - 1 ? ' border-b border-outline-variant/20' : '' ) . esc_attr( $bg ) . '"><span class="font-semibold text-primary">' . esc_html( $label ) . '</span><span class="col-span-2 text-on-surface">' . esc_html( $value ) . '</span></div>';
		++$i;
	}
	echo '</div>';
}

/**
 * Star icons for a rating.
 *
 * @param float  $rating Rating.
 * @param string $class  Icon classes.
 */
function mh_stars( $rating, $class = 'text-sm' ) {
	echo '<span class="inline-flex text-secondary" role="img" aria-label="' . esc_attr( sprintf( /* translators: %s: rating */ __( 'Rated %s out of 5', 'nesavu-weaves' ), number_format_i18n( $rating, 1 ) ) ) . '">';
	for ( $s = 1; $s <= 5; $s++ ) {
		mh_the_icon( $rating >= $s ? 'star-fill' : ( $rating >= $s - 0.5 ? 'star_half-fill' : 'star' ), $class );
	}
	echo '</span>';
}

/**
 * Rating summary card (average + distribution bars).
 *
 * @param WC_Product $product Product.
 */
function mh_rating_summary( $product ) {
	$count = (int) $product->get_review_count();
	if ( ! $count || ! wc_review_ratings_enabled() ) {
		return;
	}
	$counts  = $product->get_rating_counts();
	$average = (float) $product->get_average_rating();
	?>
	<div class="bg-surface-container-lowest p-5 md:p-6 rounded-lg border border-outline-variant/30 space-y-4">
		<div class="flex items-center justify-between gap-4">
			<div>
				<span class="text-4xl font-headline-sm font-bold text-primary"><?php echo esc_html( number_format_i18n( $average, 1 ) ); ?></span>
				<span class="text-body-sm text-outline">/ 5.0</span>
				<?php /* translators: %d: count */ ?>
				<p class="text-label-sm font-label-sm text-on-surface-variant uppercase mt-1"><?php echo esc_html( sprintf( _n( 'Based on %d review', 'Based on %d reviews', $count, 'nesavu-weaves' ), $count ) ); ?></p>
			</div>
			<div class="text-right">
				<?php mh_stars( $average, 'text-[22px]' ); ?>
				<span class="block text-label-sm font-label-sm text-tertiary font-semibold"><?php esc_html_e( 'Quality Checked Sarees', 'nesavu-weaves' ); ?></span>
			</div>
		</div>
		<div class="space-y-2 pt-2 text-body-sm font-body-sm">
			<?php for ( $star = 5; $star >= 1; $star-- ) : ?>
				<?php
				$n   = isset( $counts[ $star ] ) ? (int) $counts[ $star ] : 0;
				$pct = $count ? round( $n / $count * 100 ) : 0;
				if ( $star < 3 && ! $n ) {
					continue;
				}
				?>
				<div class="flex items-center gap-3">
					<?php /* translators: %d: stars */ ?>
					<span class="w-12 text-outline"><?php echo esc_html( sprintf( __( '%d Star', 'nesavu-weaves' ), $star ) ); ?></span>
					<div class="flex-1 bg-surface-container h-2 rounded-full overflow-hidden"><div class="bg-primary h-full rounded-full" style="width: <?php echo (int) $pct; ?>%"></div></div>
					<span class="w-9 text-right <?php echo $n ? 'font-semibold text-on-surface' : 'text-outline'; ?>"><?php echo (int) $pct; ?>%</span>
				</div>
			<?php endfor; ?>
		</div>
	</div>
	<?php
}

/**
 * Cart → Checkout → Confirmation progress steps.
 *
 * @param int    $current 1, 2 or 3.
 * @param string $style   full|compact.
 */
function mh_checkout_steps( $current, $style = 'full' ) {
	$steps = array(
		1 => __( 'Cart', 'nesavu-weaves' ),
		2 => __( 'Checkout', 'nesavu-weaves' ),
		3 => __( 'Confirmation', 'nesavu-weaves' ),
	);
	if ( 'compact' === $style ) {
		echo '<ol class="flex items-center gap-3 md:gap-6 text-[11px]">';
		foreach ( $steps as $n => $label ) {
			$done  = $n < $current;
			$on    = $n === $current;
			$dot   = $done ? 'bg-secondary text-white' : ( $on ? 'bg-primary text-white' : 'border border-champagne-border text-outline' );
			$text  = $on ? 'text-primary font-semibold border-b border-primary' : ( $done ? 'text-on-surface' : 'text-outline' );
			$inner = $done ? mh_icon( 'check', 'text-[12px]' ) : (string) $n;
			printf( '<li class="flex items-center gap-1.5"><span class="w-5 h-5 rounded-[9999px] flex items-center justify-center text-[10px] %1$s">%2$s</span><span class="hidden sm:inline pb-0.5 %3$s">%4$s</span></li>', esc_attr( $dot ), $inner, esc_attr( $text ), esc_html( $n . '. ' . $label ) ); // phpcs:ignore
		}
		echo '</ol>';
		return;
	}
	echo '<ol class="flex items-start justify-center max-w-xl mx-auto mt-6">';
	foreach ( $steps as $n => $label ) {
		$done = $n < $current;
		$on   = $n === $current;
		$dot  = ( $on || $done ) ? 'bg-primary text-white border-primary' : 'bg-white text-outline border-champagne-border';
		$line = $n < count( $steps ) ? '<span class="absolute top-4 left-1/2 w-full h-px ' . ( $n < $current ? 'bg-primary' : 'bg-champagne-border' ) . '"></span>' : '';
		printf(
			'<li class="relative flex-1 flex flex-col items-center text-center">%1$s<span class="relative z-10 w-8 h-8 rounded-lg border flex items-center justify-center text-[11px] font-semibold %2$s">%3$s</span><span class="mt-2 font-label-caps text-[10px] md:text-[11px] tracking-wider %4$s">%5$s</span></li>',
			$line, // phpcs:ignore
			esc_attr( $dot ),
			$on ? mh_icon( 'check', 'text-[14px]' ) : esc_html( str_pad( (string) $n, 2, '0', STR_PAD_LEFT ) ), // phpcs:ignore
			$on ? 'text-primary font-semibold' : 'text-charcoal-muted',
			esc_html( $n . '. ' . $label )
		);
	}
	echo '</ol>';
}

/**
 * Billing fields shown in the checkout "Contact Information" card.
 *
 * @return array
 */
function mh_checkout_contact_keys() {
	return apply_filters( 'mh_checkout_contact_keys', array( 'billing_email', 'billing_phone' ) );
}

/**
 * Numbered checkout card heading.
 *
 * @param int    $number Step number.
 * @param string $title  Title.
 * @param string $note   Right-hand note.
 * @param string $icon   Note icon.
 */
function mh_checkout_card_head( $number, $title, $note = '', $icon = 'verified' ) {
	echo '<div class="flex items-center justify-between gap-3 pb-4 mb-5 border-b border-champagne-border">';
	echo '<h3 class="font-headline-sm text-[19px] md:text-[21px] text-primary flex items-center gap-3"><span class="w-7 h-7 rounded-[9999px] border border-primary text-[13px] flex items-center justify-center font-headline-sm shrink-0">' . (int) $number . '</span>' . esc_html( $title ) . '</h3>';
	if ( $note ) {
		echo '<span class="hidden sm:inline-flex items-center gap-1 font-label-caps text-[10px] uppercase tracking-wider text-secondary">' . mh_icon( $icon, 'text-[14px]' ) . esc_html( $note ) . '</span>'; // phpcs:ignore
	}
	echo '</div>';
}

/**
 * Keep the payment box out of the order review (it is printed in the "Payment" card instead).
 */
add_action(
	'woocommerce_checkout_init',
	function () {
		remove_action( 'woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20 );
	}
);

/**
 * Save the WhatsApp updates opt-in on the order (Edit order → Custom fields "WhatsApp updates").
 */
add_action(
	'woocommerce_checkout_create_order',
	function ( $order ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- WooCommerce verifies the checkout nonce.
		$order->update_meta_data( '_mh_whatsapp_updates', empty( $_POST['mh_whatsapp_updates'] ) ? 'no' : 'yes' );
	}
);
add_action(
	'woocommerce_admin_order_data_after_billing_address',
	function ( $order ) {
		if ( $order->get_meta( '_mh_whatsapp_updates' ) ) {
			echo '<p><strong>' . esc_html__( 'WhatsApp updates:', 'nesavu-weaves' ) . '</strong> ' . esc_html( 'yes' === $order->get_meta( '_mh_whatsapp_updates' ) ? __( 'Yes', 'nesavu-weaves' ) : __( 'No', 'nesavu-weaves' ) ) . '</p>';
		}
	}
);

/**
 * Hide the optional "Company name" checkout fields unless enabled in
 * Customize → Theme Options → Cart, Checkout & Thank You.
 */
add_filter(
	'woocommerce_checkout_fields',
	function ( $fields ) {
		if ( ! mh_opt( 'checkout_company' ) ) {
			unset( $fields['billing']['billing_company'], $fields['shipping']['shipping_company'] );
		}
		return $fields;
	},
	20
);
