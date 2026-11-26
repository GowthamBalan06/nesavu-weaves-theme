<?php
/**
 * Showcase sections (v3.4): Try the Look, Feel the Drape, Bridal Collection, "Pick a Silk" cards,
 * "One weave, many colours" colour switcher and the "WhatsApp to Order" button on product pages.
 *
 * Every section reads live WooCommerce products, so new sarees from Supplier Import show up
 * on their own. Use them as Elementor widgets (Nesavu Weaves group) or as shortcodes:
 *   [nw_silk_picker cats="12,15,18" title="Pick a silk"]
 *   [nw_colour_story cat="12" title="One weave, many colours"]
 *   [nw_try_look]  [nw_drape]  [nw_bridal]
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */

add_action(
	'wp_enqueue_scripts',
	function () {
		$css = MH_DIR . '/assets/css/nw-sections.css';
		$js  = MH_DIR . '/assets/js/nw-sections.js';
		wp_enqueue_style( 'nw-sections', MH_URI . '/assets/css/nw-sections.css', array( 'meenatchi-theme' ), MH_VERSION . '.' . ( file_exists( $css ) ? filemtime( $css ) : 0 ) );
		wp_enqueue_script( 'nw-sections', MH_URI . '/assets/js/nw-sections.js', array(), MH_VERSION . '.' . ( file_exists( $js ) ? filemtime( $js ) : 0 ), true );
	},
	20
);

/* -------------------------------------------------------------------------
 * Colour helpers
 * ---------------------------------------------------------------------- */

/**
 * Saree colour names → swatch colour. Longest matching name wins ("navy blue" before "blue").
 *
 * @return array
 */
function nw_colour_map() {
	return apply_filters(
		'nw_colour_map',
		array(
			'bottle green'  => '#0b5a3a',
			'parrot green'  => '#8db82a',
			'mehendi green' => '#6b7a1e',
			'mehandi green' => '#6b7a1e',
			'mint green'    => '#98d8b8',
			'sea green'     => '#2e8b6f',
			'olive green'   => '#6b6b23',
			'rama green'    => '#0f7c7c',
			'peacock green' => '#0a6b73',
			'peacock blue'  => '#0a5f8a',
			'royal blue'    => '#1f3fa8',
			'navy blue'     => '#1b2a5a',
			'sky blue'      => '#6fb3e0',
			'ink blue'      => '#1c2f6b',
			'rani pink'     => '#d81b60',
			'baby pink'     => '#f4b6c2',
			'onion pink'    => '#c86a7a',
			'coffee brown'  => '#3b2420',
			'dark green'    => '#0f4d2a',
			'light green'   => '#8fd18f',
			'lemon yellow'  => '#e6e04a',
			'off white'     => '#f3eee2',
			'purple'        => '#5a1a7a',
			'violet'        => '#6a2c91',
			'lavender'      => '#b39ddb',
			'magenta'       => '#b0186e',
			'pink'          => '#e86b9a',
			'peach'         => '#f4977a',
			'maroon'        => '#6d0f1c',
			'wine'          => '#6b1530',
			'red'           => '#c0141c',
			'orange'        => '#e8701a',
			'rust'          => '#b5501c',
			'mustard'       => '#d4a017',
			'yellow'        => '#f2c230',
			'gold'          => '#c9a043',
			'golden'        => '#c9a043',
			'beige'         => '#d8c3a0',
			'cream'         => '#efe4c8',
			'sandal'        => '#e2c79a',
			'white'         => '#f8f6f0',
			'silver'        => '#c0c0c0',
			'grey'          => '#8a8a8a',
			'gray'          => '#8a8a8a',
			'black'         => '#1a1a1a',
			'brown'         => '#6d4426',
			'teal'          => '#0f7c7c',
			'green'         => '#2e7d32',
			'blue'          => '#1e5bb8',
		)
	);
}

/**
 * Swatch colour for a colour name. Unknown names get a steady colour from the name.
 *
 * @param string $name Colour name.
 * @return string Hex.
 */
function nw_swatch( $name ) {
	$n    = strtolower( (string) $name );
	$best = '';
	$hex  = '';
	foreach ( nw_colour_map() as $key => $value ) {
		if ( false !== strpos( $n, $key ) && strlen( $key ) > strlen( $best ) ) {
			$best = $key;
			$hex  = $value;
		}
	}
	if ( $hex ) {
		return $hex;
	}
	$h = hexdec( substr( md5( $n ), 0, 2 ) ) / 255 * 360;
	return 'hsl(' . (int) $h . ' 45% 42%)';
}

/**
 * Split "Pallakku Soft Silk Saree – Royal Blue" into design + colour.
 * Supplier Import names products this way.
 *
 * @param string $title Product title.
 * @return array { design, colour }
 */
function nw_split_title( $title ) {
	$title = trim( wp_strip_all_tags( (string) $title ) );
	if ( preg_match( '/^(.*\S)\s+[–—-]\s+([^–—-]{2,40})$/u', $title, $m ) ) {
		return array(
			'design' => trim( $m[1] ),
			'colour' => trim( $m[2] ),
		);
	}
	// No dash: look for a known colour word inside the title.
	$lower = strtolower( $title );
	$found = '';
	foreach ( array_keys( nw_colour_map() ) as $key ) {
		if ( preg_match( '/\b' . preg_quote( $key, '/' ) . '\b/', $lower ) && strlen( $key ) > strlen( $found ) ) {
			$found = $key;
		}
	}
	return array(
		'design' => $title,
		'colour' => $found ? ucwords( $found ) : '',
	);
}

/* -------------------------------------------------------------------------
 * WhatsApp to Order
 * ---------------------------------------------------------------------- */

/**
 * WhatsApp link with the saree's name, price and page link filled in.
 *
 * @param WC_Product|int $product Product.
 * @return string
 */
function nw_whatsapp_order_url( $product ) {
	$product = is_numeric( $product ) ? wc_get_product( $product ) : $product;
	if ( ! $product || ! function_exists( 'mh_whatsapp_url' ) ) {
		return '#';
	}
	$price = $product->get_price();
	$lines = array(
		__( 'Hello Nesavu Weaves! I would like to order this saree:', 'nesavu-weaves' ),
		$product->get_name(),
	);
	if ( '' !== $price ) {
		/* translators: %s: price */
		$lines[] = sprintf( __( 'Price: ₹%s', 'nesavu-weaves' ), number_format_i18n( (float) $price ) );
	}
	$lines[] = get_permalink( $product->get_id() );
	return mh_whatsapp_url( implode( "\n", $lines ) );
}

/**
 * Big "WhatsApp to Order" button under Add to cart on product pages.
 */
add_action(
	'woocommerce_single_product_summary',
	function () {
		global $product;
		if ( ! $product || ! mh_opt( 'product_whatsapp' ) || ! mh_opt( 'whatsapp_number' ) ) {
			return;
		}
		echo '<a class="nw-wa-order" href="' . esc_url( nw_whatsapp_order_url( $product ) ) . '" target="_blank" rel="noopener">';
		mh_the_icon( 'whatsapp', 'nw-wa-order__icon' );
		echo '<span>' . esc_html__( 'WhatsApp to Order', 'nesavu-weaves' ) . '</span></a>';
	},
	35
);

/* -------------------------------------------------------------------------
 * Pick a Silk
 * ---------------------------------------------------------------------- */

/**
 * Card data for the silk picker.
 *
 * @param int[] $cat_ids Category ids (empty = top categories that have sarees).
 * @param int   $limit   Max cards.
 * @return array
 */
function nw_silk_cards( $cat_ids = array(), $limit = 6 ) {
	if ( ! taxonomy_exists( 'product_cat' ) ) {
		return array();
	}
	$args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => true,
	);
	if ( $cat_ids ) {
		$args['include'] = array_map( 'intval', $cat_ids );
		$args['orderby'] = 'include';
	} else {
		$args['parent']  = 0;
		$args['orderby'] = 'count';
		$args['order']   = 'DESC';
		$args['exclude'] = array( (int) get_option( 'default_product_cat' ) );
	}
	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	$cards = array();
	foreach ( array_slice( $terms, 0, max( 1, (int) $limit ) ) as $term ) {
		$img = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		if ( ! $img ) {
			$latest = wc_get_products(
				array(
					'status'   => 'publish',
					'limit'    => 1,
					'category' => array( $term->slug ),
					'orderby'  => 'date',
					'order'    => 'DESC',
					'return'   => 'ids',
				)
			);
			$img    = $latest ? (int) get_post_thumbnail_id( $latest[0] ) : 0;
		}
		$cards[] = array(
			'name'  => $term->name,
			'url'   => get_term_link( $term ),
			'count' => (int) $term->count,
			'img'   => $img,
		);
	}
	return $cards;
}

/**
 * Render the silk picker.
 *
 * @param array $a { title, text, cats[], limit, link_text, anchor }.
 * @return string
 */
function nw_render_silk_picker( $a ) {
	$a     = wp_parse_args(
		$a,
		array(
			'title'     => __( 'Pick a silk', 'nesavu-weaves' ),
			'text'      => __( 'Every weave has its own feel. Start with the one you love.', 'nesavu-weaves' ),
			'cats'      => array(),
			'limit'     => 6,
			'link_text' => __( 'See sarees', 'nesavu-weaves' ),
			'anchor'    => '',
		)
	);
	$cards = nw_silk_cards( (array) $a['cats'], (int) $a['limit'] );
	if ( ! $cards ) {
		return '';
	}
	$tones = array( 'magenta', 'emerald', 'saffron', 'royal', 'peacock', 'wine' );
	ob_start();
	?>
	<section class="nw-silk"<?php echo $a['anchor'] ? ' id="' . esc_attr( sanitize_title( $a['anchor'] ) ) . '"' : ''; ?>>
		<div class="nw-silk__inner">
			<header class="nw-silk__head">
				<h2 class="nw-silk__title"><?php echo esc_html( $a['title'] ); ?></h2>
				<?php if ( $a['text'] ) : ?>
					<p class="nw-silk__text"><?php echo esc_html( $a['text'] ); ?></p>
				<?php endif; ?>
			</header>
			<div class="nw-silk__rail" data-nw-rail>
				<?php foreach ( $cards as $i => $card ) : ?>
					<a class="nw-silk__card nw-tone--<?php echo esc_attr( $tones[ $i % count( $tones ) ] ); ?>" href="<?php echo esc_url( is_wp_error( $card['url'] ) ? '#' : $card['url'] ); ?>">
						<span class="nw-silk__img">
							<?php
							if ( $card['img'] ) {
								echo wp_get_attachment_image( $card['img'], 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '' ) );
							}
							?>
						</span>
						<span class="nw-silk__band">
							<span class="nw-silk__name"><?php echo esc_html( $card['name'] ); ?></span>
							<span class="nw-silk__meta">
								<?php
								/* translators: %d: number of sarees */
								echo esc_html( sprintf( _n( '%d saree', '%d sarees', $card['count'], 'nesavu-weaves' ), $card['count'] ) );
								?>
								<span class="nw-silk__go"><?php echo esc_html( $a['link_text'] ); ?></span>
							</span>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/* -------------------------------------------------------------------------
 * One weave, many colours
 * ---------------------------------------------------------------------- */

/**
 * Colour options for the colour story: the design with the most colours on the site
 * (or in a category), or the products you list.
 *
 * @param int    $cat  Category id (0 = all).
 * @param string $ids  Comma separated product ids (optional, overrides $cat).
 * @param int    $max  Max colours.
 * @return array { design, items[] }
 */
function nw_colour_story_data( $cat = 0, $ids = '', $max = 10 ) {
	$args = array(
		'status'  => 'publish',
		'limit'   => 80,
		'orderby' => 'date',
		'order'   => 'DESC',
	);
	$ids  = array_filter( array_map( 'intval', preg_split( '/[\s,]+/', (string) $ids ) ) );
	if ( $ids ) {
		$args['include'] = $ids;
		$args['orderby'] = 'include';
	} elseif ( $cat ) {
		$term = get_term( (int) $cat, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			$args['category'] = array( $term->slug );
		}
	}
	$products = wc_get_products( $args );
	$groups   = array();
	foreach ( $products as $p ) {
		if ( ! $p->get_image_id() ) {
			continue;
		}
		$t   = nw_split_title( $p->get_name() );
		$key = $ids ? 'picked' : strtolower( $t['design'] );
		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = array(
				'design' => $t['design'],
				'items'  => array(),
			);
		}
		$colour                    = $t['colour'] ? $t['colour'] : $p->get_name();
		$groups[ $key ]['items'][] = array(
			'id'     => $p->get_id(),
			'colour' => $colour,
			'swatch' => nw_swatch( $colour ),
			'price'  => $p->get_price_html(),
			'img'    => wp_get_attachment_image_url( $p->get_image_id(), 'large' ),
			'srcset' => (string) wp_get_attachment_image_srcset( $p->get_image_id(), 'large' ),
			'url'    => get_permalink( $p->get_id() ),
			'wa'     => nw_whatsapp_order_url( $p ),
			'name'   => $p->get_name(),
		);
	}
	if ( ! $groups ) {
		return array();
	}
	uasort(
		$groups,
		function ( $x, $y ) {
			return count( $y['items'] ) - count( $x['items'] );
		}
	);
	$best = reset( $groups );
	if ( 1 === count( $best['items'] ) && ! $ids ) {
		// Every design has one colour: show the latest sarees as the colour row instead.
		$items = array();
		foreach ( $groups as $g ) {
			$items[] = $g['items'][0];
		}
		$best = array(
			'design' => '',
			'items'  => $items,
		);
	}
	if ( $ids && count( $best['items'] ) > 1 ) {
		$first          = nw_split_title( $best['items'][0]['name'] );
		$best['design'] = $first['design'];
	}
	$best['items'] = array_slice( $best['items'], 0, max( 2, (int) $max ) );
	return $best;
}

/**
 * Render the colour story.
 *
 * @param array $a { title, text, cat, ids, max, anchor }.
 * @return string
 */
function nw_render_colour_story( $a ) {
	$a    = wp_parse_args(
		$a,
		array(
			'title'  => __( 'One weave, many colours', 'nesavu-weaves' ),
			'text'   => __( 'Same weave, same border. Tap a colour to see it.', 'nesavu-weaves' ),
			'cat'    => 0,
			'ids'    => '',
			'max'    => 10,
			'anchor' => '',
		)
	);
	$data = nw_colour_story_data( (int) $a['cat'], (string) $a['ids'], (int) $a['max'] );
	if ( empty( $data['items'] ) ) {
		return '';
	}
	$first = $data['items'][0];
	$json  = array();
	foreach ( $data['items'] as $it ) {
		$json[] = array(
			'colour' => $it['colour'],
			'price'  => wp_kses_post( $it['price'] ),
			'img'    => $it['img'],
			'srcset' => $it['srcset'],
			'url'    => $it['url'],
			'wa'     => $it['wa'],
			'name'   => $it['name'],
		);
	}
	ob_start();
	?>
	<section class="nw-colours" data-nw-colours<?php echo $a['anchor'] ? ' id="' . esc_attr( sanitize_title( $a['anchor'] ) ) . '"' : ''; ?>>
		<script type="application/json" data-nw-colours-data><?php echo wp_json_encode( $json ); ?></script>
		<div class="nw-colours__inner">
			<figure class="nw-colours__stage">
				<img class="nw-colours__img" data-nw-img src="<?php echo esc_url( $first['img'] ); ?>" srcset="<?php echo esc_attr( $first['srcset'] ); ?>" sizes="(min-width: 900px) 50vw, 100vw" alt="<?php echo esc_attr( $first['name'] ); ?>" loading="lazy">
			</figure>
			<div class="nw-colours__info">
				<h2 class="nw-colours__title"><?php echo esc_html( $a['title'] ); ?></h2>
				<?php if ( $a['text'] ) : ?>
					<p class="nw-colours__text"><?php echo esc_html( $a['text'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $data['design'] ) ) : ?>
					<p class="nw-colours__design"><?php echo esc_html( $data['design'] ); ?></p>
				<?php endif; ?>
				<p class="nw-colours__colour" data-nw-colour aria-live="polite"><?php echo esc_html( $first['colour'] ); ?></p>
				<div class="nw-colours__price" data-nw-price><?php echo wp_kses_post( $first['price'] ); ?></div>
				<div class="nw-colours__swatches" role="radiogroup" aria-label="<?php esc_attr_e( 'Choose a colour', 'nesavu-weaves' ); ?>">
					<?php foreach ( $data['items'] as $i => $it ) : ?>
						<button type="button" class="nw-swatch" role="radio" aria-checked="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-nw-swatch="<?php echo (int) $i; ?>" style="--nw-sw:<?php echo esc_attr( $it['swatch'] ); ?>" title="<?php echo esc_attr( $it['colour'] ); ?>">
							<span class="screen-reader-text"><?php echo esc_html( $it['colour'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<p class="nw-colours__count">
					<?php
					/* translators: %d: number of colours */
					echo esc_html( sprintf( _n( '%d colour', '%d colours', count( $data['items'] ), 'nesavu-weaves' ), count( $data['items'] ) ) );
					?>
				</p>
				<div class="nw-colours__actions">
					<a class="nw-btn nw-btn--solid" data-nw-link href="<?php echo esc_url( $first['url'] ); ?>"><?php esc_html_e( 'View saree', 'nesavu-weaves' ); ?></a>
					<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
						<a class="nw-btn nw-btn--wa" data-nw-wa href="<?php echo esc_url( $first['wa'] ); ?>" target="_blank" rel="noopener"><?php mh_the_icon( 'whatsapp', 'nw-btn__icon' ); ?><span><?php esc_html_e( 'WhatsApp to Order', 'nesavu-weaves' ); ?></span></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/* -------------------------------------------------------------------------
 * Model photo sections: Try the Look, Feel the Drape, Bridal Collection
 * ---------------------------------------------------------------------- */

/**
 * Bundled model photo URL (assets/images/nesavu-photos/look/).
 *
 * @param string $file File name.
 * @return string
 */
function nw_look_img( $file ) {
	return MH_URI . '/assets/images/nesavu-photos/look/' . $file;
}

/**
 * Image URL from a media setting / attachment id / URL, with a bundled fallback.
 *
 * @param mixed  $media    Media.
 * @param string $fallback Fallback URL.
 * @param string $size     Size.
 * @return string
 */
function nw_media_url( $media, $fallback = '', $size = 'large' ) {
	$id  = 0;
	$url = '';
	if ( is_array( $media ) ) {
		$id  = ! empty( $media['id'] ) ? (int) $media['id'] : 0;
		$url = ! empty( $media['url'] ) ? (string) $media['url'] : '';
	} elseif ( is_numeric( $media ) ) {
		$id = (int) $media;
	} elseif ( is_string( $media ) ) {
		$url = $media;
	}
	if ( $id ) {
		$src = wp_get_attachment_image_url( $id, $size );
		if ( $src ) {
			return $src;
		}
	}
	if ( $url && false !== strpos( $url, '/nesavu-photos/look/' ) ) {
		return nw_look_img( basename( $url ) ); // Bundled photo: keep working after the site moves.
	}
	if ( $url && false === strpos( $url, 'placeholder.png' ) ) {
		return $url;
	}
	return $fallback;
}

/**
 * Link from a URL setting or token ({shop}, {whatsapp}, /path, full URL).
 *
 * @param mixed $link Link.
 * @return string
 */
function nw_link( $link ) {
	$url = is_array( $link ) ? ( isset( $link['url'] ) ? $link['url'] : '' ) : (string) $link;
	if ( '' === $url || '{shop}' === $url ) {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}
	if ( '{whatsapp}' === $url ) {
		return mh_whatsapp_url();
	}
	if ( 0 === strpos( $url, '{cat:' ) ) {
		$slug = trim( substr( $url, 5 ), '}' );
		$term = get_term_by( 'slug', $slug, 'product_cat' );
		if ( $term && ! is_wp_error( $term ) ) {
			return get_term_link( $term );
		}
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	}
	if ( 0 === strpos( $url, '/' ) && 0 !== strpos( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Default content for the three sections.
 *
 * @param string $which look|drape|bridal.
 * @return array
 */
function nw_section_defaults( $which ) {
	$d = array(
		'look'   => array(
			'title'    => __( 'Try the look', 'nesavu-weaves' ),
			'text'     => __( 'See how our sarees drape before you choose. Tap a look to shop it.', 'nesavu-weaves' ),
			'btn'      => __( 'Shop all sarees', 'nesavu-weaves' ),
			'btn_link' => '{shop}',
			'items'    => array(
				array( 'image' => nw_look_img( 'look_magenta.jpg' ), 'title' => 'Magenta soft silk', 'text' => 'For festive evenings', 'link' => '{shop}' ),
				array( 'image' => nw_look_img( 'look_teal.jpg' ), 'title' => 'Teal Kanchipuram style', 'text' => 'For temple mornings', 'link' => '{shop}' ),
				array( 'image' => nw_look_img( 'look_blue.jpg' ), 'title' => 'Royal blue & gold', 'text' => 'For family functions', 'link' => '{shop}' ),
				array( 'image' => nw_look_img( 'look_red.jpg' ), 'title' => 'Red bridal silk', 'text' => 'For the wedding day', 'link' => '{cat:bridal-sarees}' ),
				array( 'image' => nw_look_img( 'look_emerald.jpg' ), 'title' => 'Emerald zari silk', 'text' => 'For every celebration', 'link' => '{shop}' ),
			),
		),
		'drape'  => array(
			'title' => __( 'Feel the drape', 'nesavu-weaves' ),
			'text'  => __( 'What you will notice the first time you wear one.', 'nesavu-weaves' ),
			'btn'      => __( 'Ask for a real video', 'nesavu-weaves' ),
			'btn_link' => '{whatsapp}',
			'items' => array(
				array( 'image' => nw_look_img( 'drape_fabric.jpg' ), 'title' => 'Soft to the touch', 'text' => 'Light soft silk that falls in clean pleats and stays comfortable all day.' ),
				array( 'image' => nw_look_img( 'drape_border.jpg' ), 'title' => 'Zari that catches the light', 'text' => 'Gold-copper jari borders woven into the saree, not printed on.' ),
				array( 'image' => nw_look_img( 'drape_banarasi.jpg' ), 'title' => 'The look of pure silk', 'text' => 'Rich colour and sheen at a gentle weight and price.' ),
				array( 'image' => nw_look_img( 'drape_silk.jpg' ), 'title' => 'Easy through long functions', 'text' => 'From muhurtham to reception without feeling heavy.' ),
			),
		),
		'bridal' => array(
			'title'    => __( 'The Bridal Collection', 'nesavu-weaves' ),
			'text'     => __( 'Deep colours, temple borders and rich zari for your muhurtham, reception and every ritual in between.', 'nesavu-weaves' ),
			'btn'      => __( 'Explore bridal sarees', 'nesavu-weaves' ),
			'btn_link' => '{cat:bridal-sarees}',
			'image'    => nw_look_img( 'bridal_main.jpg' ),
			'items'    => array(
				array( 'image' => nw_look_img( 'bridal_mauve.jpg' ), 'title' => 'Reception', 'link' => '{cat:bridal-sarees}' ),
				array( 'image' => nw_look_img( 'bridal_handloom.jpg' ), 'title' => 'Muhurtham', 'link' => '{cat:bridal-sarees}' ),
				array( 'image' => nw_look_img( 'bridal_kasavu.jpg' ), 'title' => 'Kerala bride', 'link' => '{cat:kerala-sarees}' ),
			),
		),
	);
	return $d[ $which ];
}

/**
 * Merge settings over defaults; empty repeater = default items.
 *
 * @param string $which Section.
 * @param array  $a     Settings.
 * @return array
 */
function nw_section_args( $which, $a ) {
	$d = nw_section_defaults( $which );
	foreach ( $d as $k => $v ) {
		if ( ! isset( $a[ $k ] ) || '' === $a[ $k ] || ( 'items' === $k && empty( $a[ $k ] ) ) ) {
			$a[ $k ] = $v;
		}
	}
	return $a;
}

/**
 * Try the Look.
 *
 * @param array $a Settings.
 * @return string
 */
function nw_render_try_look( $a ) {
	$a     = nw_section_args( 'look', $a );
	$items = array_values( (array) $a['items'] );
	$def   = nw_section_defaults( 'look' );
	$mid   = (int) floor( ( count( $items ) - 1 ) / 2 );
	ob_start();
	?>
	<section class="nw-look" data-nw-look<?php echo ! empty( $a['anchor'] ) ? ' id="' . esc_attr( sanitize_title( $a['anchor'] ) ) . '"' : ''; ?>>
		<div class="nw-look__inner">
			<div class="nw-look__copy">
				<h2 class="nw-look__title"><?php echo esc_html( $a['title'] ); ?></h2>
				<p class="nw-look__text"><?php echo esc_html( $a['text'] ); ?></p>
				<div class="nw-look__caption" aria-live="polite">
					<p class="nw-look__name" data-nw-look-name><?php echo esc_html( $items[ $mid ]['title'] ); ?></p>
					<p class="nw-look__note" data-nw-look-note><?php echo esc_html( isset( $items[ $mid ]['text'] ) ? $items[ $mid ]['text'] : '' ); ?></p>
				</div>
				<div class="nw-look__actions">
					<a class="nw-btn nw-btn--solid" data-nw-look-link href="<?php echo esc_url( nw_link( isset( $items[ $mid ]['link'] ) ? $items[ $mid ]['link'] : '' ) ); ?>"><?php esc_html_e( 'Shop this look', 'nesavu-weaves' ); ?></a>
					<?php if ( ! empty( $a['btn'] ) ) : ?>
						<a class="nw-btn nw-btn--line" href="<?php echo esc_url( nw_link( $a['btn_link'] ) ); ?>"><?php echo esc_html( $a['btn'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>
			<div class="nw-look__line" role="list">
				<?php foreach ( $items as $i => $it ) : ?>
					<?php
					$fallback = isset( $def['items'][ $i ] ) ? $def['items'][ $i ]['image'] : nw_look_img( 'look_magenta.jpg' );
					$src      = nw_media_url( isset( $it['image'] ) ? $it['image'] : '', $fallback );
					$off      = $i - $mid;
					?>
					<button type="button" role="listitem" class="nw-look__card<?php echo $i === $mid ? ' is-active' : ''; ?>" style="--nw-off:<?php echo (int) $off; ?>" data-nw-look-card data-name="<?php echo esc_attr( $it['title'] ); ?>" data-note="<?php echo esc_attr( isset( $it['text'] ) ? $it['text'] : '' ); ?>" data-link="<?php echo esc_url( nw_link( isset( $it['link'] ) ? $it['link'] : '' ) ); ?>" aria-pressed="<?php echo $i === $mid ? 'true' : 'false'; ?>">
						<img src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" loading="lazy">
						<span class="nw-look__tag"><?php echo esc_html( $it['title'] ); ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Feel the Drape.
 *
 * @param array $a Settings.
 * @return string
 */
function nw_render_drape( $a ) {
	$a     = nw_section_args( 'drape', $a );
	$items = array_values( (array) $a['items'] );
	$def   = nw_section_defaults( 'drape' );
	$srcs  = array();
	foreach ( $items as $i => $it ) {
		$fallback = isset( $def['items'][ $i ] ) ? $def['items'][ $i ]['image'] : nw_look_img( 'drape_fabric.jpg' );
		$srcs[]   = nw_media_url( isset( $it['image'] ) ? $it['image'] : '', $fallback, 'full' );
	}
	ob_start();
	?>
	<section class="nw-drape" data-nw-drape<?php echo ! empty( $a['anchor'] ) ? ' id="' . esc_attr( sanitize_title( $a['anchor'] ) ) . '"' : ''; ?>>
		<div class="nw-drape__inner">
			<figure class="nw-drape__stage">
				<?php foreach ( $srcs as $i => $src ) : ?>
					<img class="nw-drape__img<?php echo 0 === $i ? ' is-active' : ''; ?>" data-nw-drape-img="<?php echo (int) $i; ?>" src="<?php echo esc_url( $src ); ?>" alt="<?php echo esc_attr( $items[ $i ]['title'] ); ?>" loading="lazy">
				<?php endforeach; ?>
			</figure>
			<div class="nw-drape__copy">
				<h2 class="nw-drape__title"><?php echo esc_html( $a['title'] ); ?></h2>
				<p class="nw-drape__text"><?php echo esc_html( $a['text'] ); ?></p>
				<ul class="nw-drape__list">
					<?php foreach ( $items as $i => $it ) : ?>
						<li>
							<button type="button" class="nw-drape__item<?php echo 0 === $i ? ' is-active' : ''; ?>" data-nw-drape-item="<?php echo (int) $i; ?>" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>">
								<span class="nw-drape__name"><?php echo esc_html( $it['title'] ); ?></span>
								<?php if ( ! empty( $it['text'] ) ) : ?>
									<span class="nw-drape__desc"><?php echo esc_html( $it['text'] ); ?></span>
								<?php endif; ?>
							</button>
						</li>
					<?php endforeach; ?>
				</ul>
				<?php if ( ! empty( $a['btn'] ) ) : ?>
					<a class="nw-btn nw-btn--wa" href="<?php echo esc_url( nw_link( $a['btn_link'] ) ); ?>"<?php echo '{whatsapp}' === ( is_array( $a['btn_link'] ) ? ( isset( $a['btn_link']['url'] ) ? $a['btn_link']['url'] : '' ) : $a['btn_link'] ) ? ' target="_blank" rel="noopener"' : ''; ?>><?php mh_the_icon( 'whatsapp', 'nw-btn__icon' ); ?><span><?php echo esc_html( $a['btn'] ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/**
 * Bridal Collection.
 *
 * @param array $a Settings.
 * @return string
 */
function nw_render_bridal( $a ) {
	$a     = nw_section_args( 'bridal', $a );
	$def   = nw_section_defaults( 'bridal' );
	$items = array_values( (array) $a['items'] );
	ob_start();
	?>
	<section class="nw-bridal"<?php echo ! empty( $a['anchor'] ) ? ' id="' . esc_attr( sanitize_title( $a['anchor'] ) ) . '"' : ''; ?>>
		<div class="nw-bridal__inner">
			<figure class="nw-bridal__hero">
				<img src="<?php echo esc_url( nw_media_url( $a['image'], $def['image'], 'full' ) ); ?>" alt="<?php echo esc_attr( $a['title'] ); ?>" loading="lazy">
			</figure>
			<div class="nw-bridal__copy">
				<h2 class="nw-bridal__title"><?php echo esc_html( $a['title'] ); ?></h2>
				<p class="nw-bridal__text"><?php echo esc_html( $a['text'] ); ?></p>
				<?php if ( ! empty( $a['btn'] ) ) : ?>
					<a class="nw-btn nw-btn--wa" href="<?php echo esc_url( nw_link( $a['btn_link'] ) ); ?>"><?php echo esc_html( $a['btn'] ); ?></a>
				<?php endif; ?>
				<div class="nw-bridal__minis">
					<?php foreach ( $items as $i => $it ) : ?>
						<a class="nw-bridal__mini" href="<?php echo esc_url( nw_link( isset( $it['link'] ) ? $it['link'] : '' ) ); ?>">
							<img src="<?php echo esc_url( nw_media_url( isset( $it['image'] ) ? $it['image'] : '', isset( $def['items'][ $i ] ) ? $def['items'][ $i ]['image'] : $def['image'] ) ); ?>" alt="" loading="lazy">
							<span><?php echo esc_html( $it['title'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

/* -------------------------------------------------------------------------
 * Shortcodes
 * ---------------------------------------------------------------------- */

add_action(
	'init',
	function () {
		add_shortcode(
			'nw_silk_picker',
			function ( $atts ) {
				$atts         = shortcode_atts(
					array(
						'title'     => __( 'Pick a silk', 'nesavu-weaves' ),
						'text'      => __( 'Every weave has its own feel. Start with the one you love.', 'nesavu-weaves' ),
						'cats'      => '',
						'limit'     => 6,
						'link_text' => __( 'See sarees', 'nesavu-weaves' ),
					),
					$atts
				);
				$atts['cats'] = array_filter( array_map( 'intval', explode( ',', (string) $atts['cats'] ) ) );
				return class_exists( 'WooCommerce' ) ? nw_render_silk_picker( $atts ) : '';
			}
		);
		add_shortcode(
			'nw_try_look',
			function ( $atts ) {
				return nw_render_try_look( shortcode_atts( array( 'title' => '', 'text' => '' ), $atts ) );
			}
		);
		add_shortcode(
			'nw_drape',
			function ( $atts ) {
				return nw_render_drape( shortcode_atts( array( 'title' => '', 'text' => '' ), $atts ) );
			}
		);
		add_shortcode(
			'nw_bridal',
			function ( $atts ) {
				return nw_render_bridal( shortcode_atts( array( 'title' => '', 'text' => '', 'btn_link' => '' ), $atts ) );
			}
		);
		add_shortcode(
			'nw_colour_story',
			function ( $atts ) {
				$atts = shortcode_atts(
					array(
						'title' => __( 'One weave, many colours', 'nesavu-weaves' ),
						'text'  => __( 'Same weave, same border. Tap a colour to see it.', 'nesavu-weaves' ),
						'cat'   => 0,
						'ids'   => '',
						'max'   => 10,
					),
					$atts
				);
				return class_exists( 'WooCommerce' ) ? nw_render_colour_story( $atts ) : '';
			}
		);
	}
);
