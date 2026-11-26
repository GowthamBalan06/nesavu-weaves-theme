<?php
/**
 * Basic SEO: meta description, Open Graph / Twitter cards and Organization schema.
 *
 * Switches itself off when a real SEO plugin (Rank Math, Yoast, AIOSEO, SEOPress) is active,
 * so tags are never duplicated. WooCommerce already prints Product schema on product pages.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a dedicated SEO plugin handling meta tags?
 *
 * @return bool
 */
function mh_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
	return (bool) apply_filters( 'mh_seo_plugin_active', $active );
}

/**
 * Custom SEO title + description for the current request.
 *
 * Pages / posts: "SEO – Title & Description" box in the editor (shop page included).
 * Product categories: SEO fields in Products → Categories → edit.
 * Products: the short description is used as the meta description.
 *
 * @return array { title, desc }
 */
function mh_seo_custom() {
	$out = array(
		'title' => '',
		'desc'  => '',
	);
	$id  = 0;
	if ( function_exists( 'is_shop' ) && is_shop() ) {
		$id = (int) wc_get_page_id( 'shop' );
	} elseif ( is_singular() ) {
		$id = (int) get_queried_object_id();
	}
	if ( $id > 0 ) {
		$out['title'] = (string) get_post_meta( $id, '_mh_seo_title', true );
		$out['desc']  = (string) get_post_meta( $id, '_mh_seo_desc', true );
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$term         = get_queried_object();
		$out['title'] = (string) get_term_meta( $term->term_id, 'mh_seo_title', true );
		$out['desc']  = (string) get_term_meta( $term->term_id, 'mh_seo_desc', true );
	}
	return $out;
}

add_filter( 'pre_get_document_title', 'mh_seo_document_title', 20 );
/**
 * Use the custom SEO title in the browser tab / Google result (page 1 only).
 *
 * @param string $title Title.
 * @return string
 */
function mh_seo_document_title( $title ) {
	if ( mh_seo_plugin_active() || is_paged() ) {
		return $title;
	}
	$custom = mh_seo_custom();
	return $custom['title'] ? $custom['title'] : $title;
}

/**
 * Build title / description / image / url / type for the current request.
 *
 * @return array
 */
function mh_seo_data() {
	$site  = get_bloginfo( 'name' );
	$title = wp_get_document_title();
	$desc  = '';
	$img   = '';
	$type  = 'website';
	$url   = home_url( '/' );

	if ( is_singular() ) {
		$id   = get_queried_object_id();
		$url  = get_permalink( $id );
		$desc = has_excerpt( $id ) ? get_the_excerpt( $id ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $id ) ) ), 30, '…' );
		$img  = get_the_post_thumbnail_url( $id, 'large' );
		if ( function_exists( 'is_product' ) && is_product() ) {
			$type = 'product';
			$p    = wc_get_product( $id );
			if ( $p && $p->get_short_description() ) {
				$desc = wp_trim_words( wp_strip_all_tags( $p->get_short_description() ), 30, '…' );
			}
		} elseif ( is_single() ) {
			$type = 'article';
		}
	} elseif ( function_exists( 'is_product_category' ) && is_product_category() ) {
		$term = get_queried_object();
		$url  = get_term_link( $term );
		$desc = wp_trim_words( wp_strip_all_tags( term_description( $term->term_id, 'product_cat' ) ), 30, '…' );
		$tid  = (int) get_term_meta( $term->term_id, 'thumbnail_id', true );
		$img  = $tid ? wp_get_attachment_image_url( $tid, 'large' ) : '';
	} elseif ( function_exists( 'is_shop' ) && is_shop() ) {
		$url = wc_get_page_permalink( 'shop' );
	}

	$custom = mh_seo_custom();
	if ( $custom['desc'] ) {
		$desc = $custom['desc'];
	}
	if ( ! $desc ) {
		$desc = get_bloginfo( 'description' );
	}
	if ( ! $desc ) {
		$desc = mh_opt( 'brand_tagline' );
	}
	if ( ! $img ) {
		$logo = get_theme_mod( 'custom_logo' );
		$img  = $logo ? wp_get_attachment_image_url( $logo, 'large' ) : '';
	}
	if ( is_wp_error( $url ) ) {
		$url = home_url( '/' );
	}

	return array(
		'site'  => $site,
		'title' => $title,
		'desc'  => trim( preg_replace( '/\s+/', ' ', (string) $desc ) ),
		'img'   => (string) $img,
		'url'   => $url,
		'type'  => $type,
	);
}

add_action( 'wp_head', 'mh_seo_head', 4 );
/**
 * Print meta description + Open Graph + Twitter tags.
 */
function mh_seo_head() {
	if ( mh_seo_plugin_active() || is_404() || is_search() ) {
		return;
	}
	$d = mh_seo_data();
	if ( $d['desc'] ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $d['desc'] ) );
	}
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $d['type'] ) );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( $d['site'] ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $d['title'] ) );
	if ( $d['desc'] ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $d['desc'] ) );
	}
	printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $d['url'] ) );
	if ( $d['img'] ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $d['img'] ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $d['img'] ? 'summary_large_image' : 'summary' );
	printf( '<meta name="twitter:title" content="%s">' . "\n", esc_attr( $d['title'] ) );
	if ( $d['desc'] ) {
		printf( '<meta name="twitter:description" content="%s">' . "\n", esc_attr( $d['desc'] ) );
	}
	if ( $d['img'] ) {
		printf( '<meta name="twitter:image" content="%s">' . "\n", esc_url( $d['img'] ) );
	}
}

add_action( 'wp_head', 'mh_seo_schema', 5 );
/**
 * Organization + WebSite schema on the home page.
 */
function mh_seo_schema() {
	if ( mh_seo_plugin_active() || ! is_front_page() ) {
		return;
	}
	$same = array();
	foreach ( array( 'social_instagram', 'social_facebook', 'social_youtube' ) as $k ) {
		$u = (string) mh_opt( $k );
		if ( $u && '#' !== $u && 0 === strpos( $u, 'http' ) ) {
			$same[] = $u;
		}
	}
	$logo = get_theme_mod( 'custom_logo' );
	// Build address from WooCommerce store settings if available, else from Customizer contact_address.
	$address_schema = array( '@type' => 'PostalAddress' );
	if ( function_exists( 'WC' ) ) {
		$wc_city    = get_option( 'woocommerce_store_city', '' );
		$wc_state   = get_option( 'woocommerce_store_state', '' );
		$wc_country = get_option( 'woocommerce_default_country', 'IN' );
		if ( strpos( $wc_country, ':' ) !== false ) {
			list( $wc_country, $wc_state_code ) = explode( ':', $wc_country, 2 );
			if ( ! $wc_state ) {
				$wc_state = $wc_state_code;
			}
		}
		$states = WC()->countries->get_states( $wc_country );
		if ( $states && isset( $states[ $wc_state ] ) ) {
			$wc_state = $states[ $wc_state ];
		}
		if ( $wc_city ) {
			$address_schema['addressLocality'] = $wc_city;
		}
		if ( $wc_state ) {
			$address_schema['addressRegion'] = $wc_state;
		}
		$address_schema['addressCountry'] = $wc_country ? $wc_country : 'IN';
	} else {
		$contact_addr = (string) mh_opt( 'contact_address' );
		if ( $contact_addr ) {
			$address_schema['addressLocality'] = $contact_addr;
		}
		$address_schema['addressCountry'] = 'IN';
	}

	$org  = array(
		'@type'        => 'Organization',
		'@id'          => home_url( '/#organization' ),
		'name'         => get_bloginfo( 'name' ),
		'url'          => home_url( '/' ),
		'email'        => (string) mh_opt( 'contact_email' ),
		'telephone'    => (string) mh_opt( 'contact_phone' ),
		'address'      => $address_schema,
	);
	if ( $logo ) {
		$org['logo'] = wp_get_attachment_image_url( $logo, 'full' );
	}
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	$graph = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$org,
			array(
				'@type'           => 'WebSite',
				'@id'             => home_url( '/#website' ),
				'url'             => home_url( '/' ),
				'name'            => get_bloginfo( 'name' ),
				'publisher'       => array( '@id' => home_url( '/#organization' ) ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => home_url( '/?post_type=product&s={search_term_string}' ),
					'query-input' => 'required name=search_term_string',
				),
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

/* ---------------------------------------------------------------------
 * "SEO – Title & Description" box on pages and posts.
 * Values are also copied into Rank Math / Yoast fields when those are empty,
 * so nothing is lost if you install an SEO plugin later.
 * ------------------------------------------------------------------ */

add_action( 'add_meta_boxes', 'mh_seo_add_box' );
/**
 * Register the meta box.
 */
function mh_seo_add_box() {
	if ( mh_seo_plugin_active() ) {
		return; // The SEO plugin has its own box.
	}
	foreach ( array( 'page', 'post' ) as $type ) {
		add_meta_box( 'mh_seo', __( 'SEO – Title & Description', 'nesavu-weaves' ), 'mh_seo_box', $type, 'normal', 'low' );
	}
}

/**
 * Meta box markup.
 *
 * @param WP_Post $post Post.
 */
function mh_seo_box( $post ) {
	wp_nonce_field( 'mh_seo_box', 'mh_seo_nonce' );
	$title = get_post_meta( $post->ID, '_mh_seo_title', true );
	$desc  = get_post_meta( $post->ID, '_mh_seo_desc', true );
	?>
	<p><label for="mh_seo_title"><strong><?php esc_html_e( 'SEO title', 'nesavu-weaves' ); ?></strong> <span class="description"><?php esc_html_e( '(shown in Google and the browser tab – about 50–60 characters)', 'nesavu-weaves' ); ?></span></label>
	<input type="text" class="widefat" id="mh_seo_title" name="mh_seo_title" value="<?php echo esc_attr( $title ); ?>" maxlength="90"></p>
	<p><label for="mh_seo_desc"><strong><?php esc_html_e( 'Meta description', 'nesavu-weaves' ); ?></strong> <span class="description"><?php esc_html_e( '(the grey text under the title in Google – about 140–160 characters)', 'nesavu-weaves' ); ?></span></label>
	<textarea class="widefat" id="mh_seo_desc" name="mh_seo_desc" rows="3" maxlength="320"><?php echo esc_textarea( $desc ); ?></textarea></p>
	<p class="description"><?php esc_html_e( 'Leave empty to use the page title and an automatic description.', 'nesavu-weaves' ); ?></p>
	<?php
}

add_action( 'save_post', 'mh_seo_save_box' );
/**
 * Save the meta box.
 *
 * @param int $post_id Post ID.
 */
function mh_seo_save_box( $post_id ) {
	if ( ! isset( $_POST['mh_seo_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mh_seo_nonce'] ) ), 'mh_seo_box' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$values = array(
		'_mh_seo_title' => isset( $_POST['mh_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['mh_seo_title'] ) ) : '',
		'_mh_seo_desc'  => isset( $_POST['mh_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['mh_seo_desc'] ) ) : '',
	);
	foreach ( $values as $key => $value ) {
		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

/**
 * Save an SEO title + description on a page (theme fields, plus Rank Math / Yoast fields when empty).
 * Used by the demo import; never overwrites values you have already written.
 *
 * @param int    $post_id Post ID.
 * @param string $title   SEO title.
 * @param string $desc    Meta description.
 */
function mh_seo_set_post( $post_id, $title, $desc ) {
	if ( ! $post_id ) {
		return;
	}
	$map = array(
		'_mh_seo_title'          => $title,
		'_mh_seo_desc'           => $desc,
		'rank_math_title'        => $title,
		'rank_math_description'  => $desc,
		'_yoast_wpseo_title'     => $title,
		'_yoast_wpseo_metadesc'  => $desc,
	);
	foreach ( $map as $key => $value ) {
		if ( $value && ! get_post_meta( $post_id, $key, true ) ) {
			update_post_meta( $post_id, $key, $value );
		}
	}
}

/**
 * Same for a product category (theme fields + Rank Math term fields when empty).
 *
 * @param int   $term_id Term ID.
 * @param array $seo     Keys: h1, title, desc, text.
 */
function mh_seo_set_term( $term_id, $seo ) {
	if ( ! $term_id || ! is_array( $seo ) ) {
		return;
	}
	$map = array(
		'mh_h1'                 => isset( $seo['h1'] ) ? $seo['h1'] : '',
		'mh_seo_title'          => isset( $seo['title'] ) ? $seo['title'] : '',
		'mh_seo_desc'           => isset( $seo['desc'] ) ? $seo['desc'] : '',
		'mh_seo_text'           => isset( $seo['text'] ) ? $seo['text'] : '',
		'rank_math_title'       => isset( $seo['title'] ) ? $seo['title'] : '',
		'rank_math_description' => isset( $seo['desc'] ) ? $seo['desc'] : '',
	);
	foreach ( $map as $key => $value ) {
		if ( $value && ! get_term_meta( $term_id, $key, true ) ) {
			update_term_meta( $term_id, $key, $value );
		}
	}
}

/**
 * Category heading (H1): the "SEO heading" field if set, otherwise the category name.
 * Words wrapped in *stars* get the italic accent.
 *
 * @param WP_Term $term   Term.
 * @param string  $accent CSS classes for the accent.
 * @param string  $suffix Text added after the plain name when no SEO heading is set (escaped HTML).
 * @return string HTML.
 */
function mh_term_h1( $term, $accent = 'italic font-normal', $suffix = '' ) {
	$h1 = $term ? (string) get_term_meta( $term->term_id, 'mh_h1', true ) : '';
	if ( '' === trim( $h1 ) ) {
		return esc_html( $term ? $term->name : '' ) . $suffix;
	}
	return preg_replace( '/\*(.+?)\*/s', '<em class="' . esc_attr( $accent ) . '">$1</em>', esc_html( $h1 ) );
}
