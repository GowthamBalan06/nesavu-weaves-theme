<?php
/**
 * Generic helper functions used by templates.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return an inline SVG icon (Material Symbols outlined).
 *
 * Icons size with the font-size of their class (e.g. text-[18px]), exactly like
 * the icon font in the Stitch design.
 *
 * @param string $name  Icon name, e.g. 'search'. Append '-fill' for the filled variant.
 * @param string $class Extra CSS classes.
 * @return string
 */
function mh_icon( $name, $class = '' ) {
	static $icons = null;
	if ( null === $icons ) {
		$icons = require MH_DIR . '/inc/icons-data.php';
	}
	$name = preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $name ) );
	if ( ! isset( $icons[ $name ] ) ) {
		$base = str_replace( '-fill', '', $name );
		if ( isset( $icons[ $base ] ) ) {
			$name = $base;
		} else {
			return '';
		}
	}
	$path    = $icons[ $name ];
	$viewbox = '0 -960 960 960';
	if ( 0 === strpos( $path, '24|' ) ) {
		$viewbox = '0 0 24 24';
		$path    = substr( $path, 3 );
	}
	return sprintf(
		'<svg class="mh-icon %1$s" viewBox="%2$s" fill="currentColor" aria-hidden="true" focusable="false"><path d="%3$s"/></svg>',
		esc_attr( $class ),
		esc_attr( $viewbox ),
		esc_attr( $path )
	);
}

/**
 * Echo an icon.
 *
 * @param string $name  Icon name.
 * @param string $class Classes.
 */
function mh_the_icon( $name, $class = '' ) {
	echo mh_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
}

/**
 * List of icon names for select controls.
 *
 * @return array
 */
function mh_icon_choices() {
	$icons = require MH_DIR . '/inc/icons-data.php';
	$out   = array();
	foreach ( array_keys( $icons ) as $key ) {
		if ( false !== strpos( $key, '-fill' ) ) {
			continue;
		}
		$out[ $key ] = ucwords( str_replace( array( '_', '-' ), ' ', $key ) );
	}
	asort( $out );
	return $out;
}

/**
 * Split a textarea option into trimmed, non-empty lines.
 *
 * @param string $value Raw value.
 * @return array
 */
function mh_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Turn a relative URL ("/contact/") into a site URL. Full URLs pass through.
 *
 * @param string $url URL.
 * @return string
 */
function mh_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url || '#' === $url ) {
		return $url ? $url : '#';
	}
	if ( '{whatsapp}' === $url ) {
		return function_exists( 'mh_whatsapp_url' ) ? mh_whatsapp_url() : '#';
	}
	if ( '{shop}' === $url && function_exists( 'wc_get_page_permalink' ) ) {
		return wc_get_page_permalink( 'shop' );
	}
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Theme placeholder image URL (warm silk swatch).
 *
 * @param string $ratio portrait|square|landscape|wide.
 * @return string
 */
function mh_placeholder( $ratio = 'portrait' ) {
	$allowed = array( 'portrait', 'square', 'landscape', 'wide' );
	$ratio   = in_array( $ratio, $allowed, true ) ? $ratio : 'portrait';
	return MH_URI . '/assets/images/placeholder-' . $ratio . '.svg';
}

/**
 * WhatsApp chat link.
 *
 * @param string $message Optional pre-filled message.
 * @return string
 */
function mh_whatsapp_url( $message = '' ) {
	$number = preg_replace( '/\D+/', '', (string) mh_opt( 'whatsapp_number' ) );
	if ( ! $number ) {
		return '#';
	}
	$message = $message ? $message : mh_opt( 'whatsapp_message' );
	return 'https://wa.me/' . $number . ( $message ? '?text=' . rawurlencode( $message ) : '' );
}

/**
 * Telephone href.
 *
 * @param string $phone Phone.
 * @return string
 */
function mh_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', (string) $phone );
}

/**
 * Social profile links that have a URL.
 *
 * @return array network => url
 */
function mh_social_links() {
	$out = array();
	foreach ( array( 'instagram', 'facebook', 'youtube', 'whatsapp', 'pinterest' ) as $network ) {
		$url = 'whatsapp' === $network ? mh_whatsapp_url() : mh_opt( 'social_' . $network );
		if ( $url ) {
			$out[ $network ] = $url;
		}
	}
	return $out;
}

/**
 * Trust strip items from the Customizer.
 *
 * @return array
 */
function mh_trust_items() {
	$items = array();
	for ( $i = 1; $i <= 4; $i++ ) {
		$title = mh_opt( "trust_{$i}_title" );
		if ( ! $title ) {
			continue;
		}
		$items[] = array(
			'icon'  => mh_opt( "trust_{$i}_icon" ),
			'title' => $title,
			'text'  => mh_opt( "trust_{$i}_text" ),
			'short' => mh_opt( "trust_{$i}_short" ),
		);
	}
	return $items;
}

/**
 * Brand name split for the two-line wordmark.
 *
 * @return string
 */
function mh_brand_name() {
	$name = mh_opt( 'brand_name' );
	return $name ? $name : get_bloginfo( 'name' );
}

/**
 * Replace {year} placeholder.
 *
 * @param string $text Text.
 * @return string
 */
function mh_replace_tokens( $text ) {
	return str_replace( array( '{year}', '{site}' ), array( gmdate( 'Y' ), get_bloginfo( 'name' ) ), (string) $text );
}

/**
 * Image markup from an attachment ID or URL, falling back to a placeholder.
 *
 * @param int|string $image Attachment ID or URL.
 * @param string     $size  Image size.
 * @param string     $class Classes.
 * @param string     $alt   Alt text.
 * @param string     $ratio Placeholder ratio.
 * @return string
 */
function mh_img( $image, $size = 'large', $class = '', $alt = '', $ratio = 'portrait' ) {
	if ( is_numeric( $image ) && $image ) {
		$html = wp_get_attachment_image(
			(int) $image,
			$size,
			false,
			array(
				'class'   => $class,
				'alt'     => $alt ? $alt : get_post_meta( (int) $image, '_wp_attachment_image_alt', true ),
				'loading' => 'lazy',
			)
		);
		if ( $html ) {
			return $html;
		}
	}
	$src = is_string( $image ) && $image ? $image : mh_placeholder( $ratio );
	return sprintf( '<img class="%1$s" src="%2$s" alt="%3$s" loading="lazy" decoding="async"/>', esc_attr( $class ), esc_url( $src ), esc_attr( $alt ) );
}

/**
 * Simple breadcrumb for non-WooCommerce pages (WooCommerce pages use the WC breadcrumb, styled the same).
 *
 * @param string $class Wrapper classes.
 */
function mh_breadcrumb( $class = '' ) {
	if ( function_exists( 'woocommerce_breadcrumb' ) ) {
		woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb ' . esc_attr( $class ) . '" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) );
		return;
	}
	echo '<nav class="mh-breadcrumb ' . esc_attr( $class ) . '"><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'nesavu-weaves' ) . '</a><span class="mh-breadcrumb__sep">/</span><span>' . esc_html( wp_strip_all_tags( get_the_title() ) ) . '</span></nav>';
}

/**
 * Payment method chips (footer, bag, checkout).
 *
 * @param string $variant light|dark.
 */
function mh_payment_badges( $variant = 'light' ) {
	$base = 'dark' === $variant
		? 'px-2 py-0.5 bg-black/40 border border-[#B8913A]/40 rounded text-[#FAF6EE]/80'
		: 'px-2.5 py-1 bg-white border border-champagne-border rounded text-[#3B2418]';
	$list = array( 'UPI', 'GPay', 'PhonePe', 'Visa', 'Mastercard', 'RuPay' );
	if ( function_exists( 'WC' ) && WC()->payment_gateways() ) {
		$gateways = WC()->payment_gateways()->get_available_payment_gateways();
		if ( isset( $gateways['cod'] ) ) {
			$list[] = __( 'COD Available', 'nesavu-weaves' );
		}
	}
	echo '<div class="mh-pay flex flex-wrap items-center justify-center gap-2 text-[10px] font-sans tracking-wider uppercase font-medium">';
	foreach ( apply_filters( 'mh_payment_badges', $list ) as $label ) {
		echo '<span class="' . esc_attr( $base ) . '">' . esc_html( $label ) . '</span>';
	}
	echo '</div>';
}

/**
 * Section kicker (small uppercase gold label).
 *
 * @param string $text  Text.
 * @param string $class Extra classes.
 */
function mh_kicker( $text, $class = '' ) {
	if ( ! $text ) {
		return;
	}
	echo '<span class="font-label-md text-label-md text-secondary uppercase tracking-widest font-semibold block ' . esc_attr( $class ) . '">' . esc_html( $text ) . '</span>';
}

/**
 * Brand emblem (Customizer → Theme Options → Brand → Emblem image). Falls back to a gold monogram tile.
 *
 * @param string $class Size classes.
 * @param string $tone  light|dark (dark = on maroon backgrounds).
 * @return string HTML.
 */
function mh_emblem( $class = 'h-[44px] w-[44px]', $tone = 'light' ) {
	$emblem = mh_opt( 'brand_emblem' );
	if ( $emblem ) {
		$src = is_numeric( $emblem ) ? wp_get_attachment_image_url( (int) $emblem, 'medium' ) : $emblem;
		if ( $src ) {
			return '<img class="mh-emblem ' . esc_attr( $class ) . ' object-contain shrink-0 transition-transform duration-300 group-hover:scale-105" src="' . esc_url( $src ) . '" alt="" />';
		}
	}
	$mono = mh_opt( 'brand_monogram' ) ? mh_opt( 'brand_monogram' ) : 'NW';
	$cls  = 'dark' === $tone ? 'border-[#B8913A]/60 bg-black/30 text-[#B8913A]' : 'border-[#B8913A]/70 bg-[#F3E9D2] text-[#6B1E2E]';
	return '<span class="mh-emblem ' . esc_attr( $class . ' ' . $cls ) . ' shrink-0 rounded-sm border flex items-center justify-center font-cinzel font-semibold text-[13px] tracking-[0.08em] transition-transform duration-300 group-hover:scale-105" aria-hidden="true">' . esc_html( $mono ) . '</span>';
}

/**
 * Site logo lockup: emblem + two-line Cinzel wordmark ("NESAVU" / "WEAVES").
 * If a Custom Logo is set in Appearance → Customize → Site Identity it replaces the whole lockup.
 *
 * @param string $variant desktop|mobile|drawer|footer.
 */
function mh_logo( $variant = 'desktop' ) {
	$name  = mh_brand_name();
	$home  = esc_url( home_url( '/' ) );
	$parts = preg_split( '/\s+/', trim( $name ), 2 );
	$line1 = $parts[0];
	$line2 = isset( $parts[1] ) ? $parts[1] : '';

	// Footer: the gold Nesavu Weaves logo bundled with the theme (filter mh_footer_logo_url to change it, '' = text lockup).
	if ( 'footer' === $variant ) {
		$gold = file_exists( MH_DIR . '/assets/images/brand/logo-gold.png' ) ? MH_URI . '/assets/images/brand/logo-gold.png' : '';
		$gold = apply_filters( 'mh_footer_logo_url', $gold );
		if ( $gold ) {
			echo '<a class="mh-logo inline-flex items-center" href="' . $home . '" rel="home"><img class="mh-footer-logo" src="' . esc_url( $gold ) . '" alt="' . esc_attr( $name ) . '" width="424" height="160" loading="lazy" decoding="async"></a>'; // phpcs:ignore
			return;
		}
	}

	if ( has_custom_logo() && 'footer' !== $variant ) {
		$logo_id = get_theme_mod( 'custom_logo' );
		$height  = 'desktop' === $variant ? 'max-h-[52px] mh-logo-img' : 'max-h-10 mh-logo-img-m';
		echo '<a class="mh-logo inline-flex items-center" href="' . $home . '" rel="home">' . wp_get_attachment_image( $logo_id, 'medium', false, array( 'class' => 'w-auto ' . $height, 'alt' => esc_attr( $name ) ) ) . '</a>'; // phpcs:ignore
		return;
	}

	$sizes = array(
		'desktop' => array( 'h-[44px] w-[44px]', 'text-2xl', 'text-[10px]', 'gap-[14px]' ),
		'mobile'  => array( 'h-[30px] w-[30px]', 'text-[18px]', 'text-[8px]', 'gap-2.5' ),
		'drawer'  => array( 'h-10 w-10', 'text-[18px]', 'text-[9px]', 'gap-2.5' ),
		'footer'  => array( 'h-12 w-12', 'text-2xl', 'text-[10px]', 'gap-3.5' ),
	);
	$size  = isset( $sizes[ $variant ] ) ? $sizes[ $variant ] : $sizes['desktop'];
	$dark  = 'footer' === $variant;
	$c1    = $dark ? 'text-[#B8913A]' : 'text-[#6B1E2E]';
	$c2    = $dark ? 'text-[#FAF6EE]' : 'text-[#B8913A]';
	?>
	<a class="mh-logo group inline-flex items-center <?php echo esc_attr( $size[3] ); ?>" href="<?php echo $home; // phpcs:ignore ?>" rel="home" aria-label="<?php echo esc_attr( $name ); ?>">
		<?php echo mh_emblem( $size[0] . ( $dark ? ' p-1' : '' ), $dark ? 'dark' : 'light' ); // phpcs:ignore ?>
		<span class="flex flex-col text-left justify-center">
			<span class="mh-logo__name font-cinzel <?php echo esc_attr( $size[1] . ' ' . $c1 ); ?> font-bold tracking-[0.28em] uppercase leading-none whitespace-nowrap"><?php echo esc_html( $line1 ); ?></span>
			<?php if ( $line2 ) : ?>
				<span class="mh-logo__sub font-cinzel <?php echo esc_attr( $size[2] . ' ' . $c2 ); ?> font-medium tracking-[0.6em] uppercase leading-none mt-1 whitespace-nowrap"><?php echo esc_html( $line2 ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/**
 * Cart item count.
 *
 * @return int
 */
function mh_cart_count() {
	return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
}

/**
 * Header counter badge.
 *
 * @param int    $count Count.
 * @param string $type  cart|wishlist.
 * @param string $class Position classes.
 * @return string
 */
function mh_count_badge( $count, $type, $class = 'absolute top-1 right-1 w-4 h-4 text-[10px]' ) {
	return sprintf(
		'<span class="mh-count mh-count--%1$s %2$s bg-primary-container text-on-primary font-bold rounded-full flex items-center justify-center font-label-sm" data-count="%3$d"%4$s>%3$d</span>',
		esc_attr( $type ),
		esc_attr( $class ),
		(int) $count,
		$count ? '' : ' hidden'
	);
}

/**
 * Get a page URL by its slug (fallback to home).
 *
 * @param string $slug Page slug.
 * @return string
 */
function mh_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' );
}

/**
 * Hide categories without products (menus, category tiles) once the shop has a real catalogue.
 * Before that (fresh demo install) every category stays visible. Change with the `mh_hide_empty_categories` filter.
 *
 * @return bool
 */
function mh_hide_empty_categories() {
	static $hide = null;
	if ( null === $hide ) {
		$count = wp_count_posts( 'product' );
		$hide  = (bool) apply_filters( 'mh_hide_empty_categories', ( $count && (int) $count->publish >= 30 ) );
	}
	return $hide;
}

/**
 * Does a product category (or any of its sub-categories) contain at least one visible product?
 *
 * @param int $term_id Term ID.
 * @return bool
 */
function mh_cat_has_products( $term_id ) {
	static $cache = array();
	$term_id = (int) $term_id;
	if ( ! isset( $cache[ $term_id ] ) ) {
		$ids = get_posts(
			array(
				'post_type'        => 'product',
				'post_status'      => 'publish',
				'posts_per_page'   => 1,
				'fields'           => 'ids',
				'no_found_rows'    => true,
				'suppress_filters' => false,
				'tax_query'        => array( // phpcs:ignore WordPress.DB.SlowDBQuery
					array(
						'taxonomy'         => 'product_cat',
						'terms'            => $term_id,
						'include_children' => true,
					),
				),
			)
		);
		$cache[ $term_id ] = ! empty( $ids );
	}
	return $cache[ $term_id ];
}

/**
 * Remove empty categories from a list of terms (when mh_hide_empty_categories() is on).
 *
 * @param array|WP_Error $terms Terms.
 * @return array|WP_Error
 */
function mh_visible_cats( $terms ) {
	if ( is_wp_error( $terms ) || ! is_array( $terms ) || ! mh_hide_empty_categories() ) {
		return $terms;
	}
	return array_values(
		array_filter(
			$terms,
			function ( $t ) {
				return mh_cat_has_products( $t->term_id );
			}
		)
	);
}

/**
 * Category slugs whose sarees are woven in Elampillai (soft silk families). Change with the `mh_elampillai_categories` filter.
 *
 * @return string[]
 */
function mh_elampillai_categories() {
	return (array) apply_filters(
		'mh_elampillai_categories',
		array( 'kanchi-style-soft-silk', 'vairaosi-soft-silk', 'mangalyam-koravai-kottanji', 'tana-fancy-semi-soft-silk', 'samudrika-vastrakala', 'grand-wedding-tissue-silk', 'elite-silk', 'elite-korvai-bridal-light-weight', 'pallaku-soft-silk', 'bridal-vairaosi-soft-silk', 'luxury-soft-silk', 'party-wear-semi-silk', 'palum-pal-check', 'vintage-kolam-soft-silk', 'kottanchi' )
	);
}

/**
 * Is this product in an Elampillai-woven category?
 *
 * @param WC_Product $product Product.
 * @return bool
 */
function mh_is_elampillai_product( $product ) {
	$slugs = wp_get_post_terms( $product->get_id(), 'product_cat', array( 'fields' => 'slugs' ) );
	return ! is_wp_error( $slugs ) && (bool) array_intersect( $slugs, mh_elampillai_categories() );
}

/**
 * Home page "Shop by Category" collections: slug => [ title, subtitle, mobile label ]. The first 8 that exist are used.
 *
 * @return array
 */
function mh_home_tile_collections() {
	return (array) apply_filters(
		'mh_home_tile_collections',
		array(
			'royal-premium-silk'        => array( 'Deepavali Special', 'Royal Premium Silk – new arrivals', 'Deepavali' ),
			'soft-silk-cotton-sarees'   => array( 'Soft Silk Sarees', 'Rich zari and graceful drapes', 'Soft Silk' ),
			'bridal-sarees'             => array( 'Bridal Sarees', 'Pallaku, grand tissue and wedding silks', 'Bridal' ),
			'occasion-sarees'           => array( 'Occasional Sarees', 'Elegant styles for special occasions', 'Occasional' ),
			'cotton-sarees'             => array( 'Cotton Sarees', 'Comfort for everyday wear', 'Cotton' ),
			'kerala-sarees'             => array( 'Kerala Sarees', 'Kasavu, set mundu and tissue styles', 'Kerala Collection' ),
			'handloom-soft-silk-sarees' => array( 'Handloom Soft Silk Sarees', 'Traditional soft silk styles', 'Handloom Soft Silk' ),
			'mens-wear'                 => array( "Men's Veshti & Shirt Combos", 'Matching looks for singles and families', 'Veshti Combos' ),
			'designer-sarees'           => array( 'Designer Sarees', 'Distinctive statement styles', 'Designer' ),
		)
	);
}

/**
 * Write the 8 collection cards (with photos from the Media Library) into the home page's Elementor
 * "NW – Category Tiles" widget, so every card can be edited in Elementor.
 *
 * @return int Number of widgets updated (0 = home page / widget not found).
 */
function mh_reset_home_tiles() {
	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		$page = get_page_by_path( 'home' );
		$home = $page ? (int) $page->ID : 0;
	}
	$raw  = $home ? get_post_meta( $home, '_elementor_data', true ) : '';
	$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
	if ( ! is_array( $data ) ) {
		return 0;
	}
	$items = array();
	foreach ( mh_home_tile_collections() as $slug => $labels ) {
		if ( count( $items ) >= 8 ) {
			break;
		}
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( ! $term || is_wp_error( $term ) ) {
			continue;
		}
		$img_id = function_exists( 'mh_demo_bundled_file' ) ? mh_demo_bundled_file( 'tiles/' . $slug . '.jpg', $labels[0] ) : 0;
		if ( ! $img_id ) {
			$img_id = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		}
		$items[] = array(
			'_id'    => substr( md5( wp_generate_uuid4() ), 0, 7 ),
			'cat'    => (string) $term->term_id,
			'image'  => array(
				'id'  => $img_id,
				'url' => $img_id ? (string) wp_get_attachment_url( $img_id ) : '',
			),
			'title'  => $labels[0],
			'text'   => $labels[1],
			'mobile' => $labels[2],
			'cta'    => '',
			'link'   => array(
				'url'         => '',
				'is_external' => '',
				'nofollow'    => '',
			),
		);
	}
	$count = 0;
	$walk  = function ( &$elements ) use ( &$walk, &$count, $items ) {
		foreach ( $elements as &$el ) {
			if ( isset( $el['widgetType'] ) && 'mh-categories' === $el['widgetType'] ) {
				$el['settings']['items'] = $items;
				++$count;
			}
			if ( ! empty( $el['elements'] ) ) {
				$walk( $el['elements'] );
			}
		}
		unset( $el );
	};
	$walk( $data );
	if ( $count ) {
		update_post_meta( $home, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
		delete_post_meta( $home, '_elementor_css' );
		if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
			\Elementor\Plugin::$instance->files_manager->clear_cache();
		}
	}
	return $count;
}
