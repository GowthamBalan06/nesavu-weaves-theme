<?php
/**
 * Store policy update (v3.3.0): damage / wrong-item returns only, unboxing video required,
 * prepaid orders only (no COD), own courier instead of Shiprocket.
 *
 * Runs once automatically after the theme is updated (admin), and can be run again from
 * Appearance → Nesavu Setup → "Apply return & payment policy".
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

const MH_STORE_POLICY_VERSION = 1;

/**
 * Old text → new text (applied to Elementor page data, theme options, menus and page content).
 *
 * @return array
 */
function mh_store_policy_pairs() {
	return array(
		'Easy 7-day exchange'                                                 => 'Secure prepaid checkout',
		'Easy returns'                                                        => 'Secure prepaid checkout',
		'7-Day Easy Returns'                                                  => 'Damage Protection',
		'7-Day Easy Exchange'                                                 => 'Damage Protection',
		'7-Day Exchange'                                                      => 'Damage Protection',
		'Payment methods, COD and security.'                                  => 'Payment methods and security.',
		'Our 7-day exchange policy.'                                          => 'Damaged or wrong saree – what to do.',
		'Returns & Exchanges'                                                 => 'Returns & Damage',
		'7-day easy exchange'                                                 => 'Damage protection with unboxing video',
		'Search by keyword (e.g. delivery, COD, exchange, blouse)…'           => 'Search by keyword (e.g. delivery, payment, damage, blouse)…',
		"Cash on delivery\nExchange"                                          => "Payment\nDamaged saree",
		'7-day exchange for damaged or wrong items.'                          => 'Replacement or refund for damaged or wrong sarees (unboxing video needed).',
		'Easy Exchange'                                                       => 'Damage Protection',
		'Exchange or Return'                                                  => 'Damaged or Wrong Saree',
		'Orders, exchanges and general questions'                             => 'Orders, delivery and general questions',
		'Cash on delivery on selected PIN codes.'                             => 'Prepaid orders only.',
		'Cash on delivery is available on selected PIN codes.'                => 'All orders are prepaid – cash on delivery is not available at the moment.',
		', or choose cash on delivery on selected PIN codes.'                 => '; all orders are prepaid.',
		'with a tracking link'                                                => 'with a courier tracking number',
	);
}

/**
 * New FAQ answers, keyed by the original question.
 *
 * @return array question => [new question, new answer]
 */
function mh_store_policy_faq() {
	return array(
		'What is your exchange policy?'                => array( 'Can I return or exchange a saree?', 'We do not accept returns or exchanges for change of mind or colour preference. Returns are accepted <strong>only if the saree reaches you damaged or is not the saree you ordered</strong> – see the next question. Full details are in our Return & Refund Policy.' ),
		'What if I receive a damaged or wrong saree?'  => array( 'What if I receive a damaged or wrong saree?', 'Message us within <strong>48 hours of delivery</strong> with photos and a <strong>continuous unboxing video</strong> (from the sealed parcel, without cuts or pauses). Once we verify it, we will send a replacement or give a full refund at no extra cost. Claims without an unboxing video cannot be accepted.' ),
		'When will I receive my refund?'               => array( 'When will I receive my refund?', 'Once your damage or wrong-item claim is approved, refunds are processed within 5–7 working days to the original payment method.' ),
		'Which payment methods do you accept?'         => array( 'Which payment methods do you accept?', 'UPI (GPay, PhonePe, Paytm), debit and credit cards, net banking and wallets through Razorpay. All orders are prepaid – cash on delivery is not available at the moment.' ),
	);
}

/**
 * Replace text inside any nested Elementor settings array.
 *
 * @param mixed $data    Data.
 * @param bool  $changed Set to true when something changed.
 * @return mixed
 */
function mh_store_policy_walk( $data, &$changed ) {
	if ( is_array( $data ) ) {
		$faq = mh_store_policy_faq();
		if ( isset( $data['q'] ) && is_string( $data['q'] ) && isset( $faq[ $data['q'] ] ) && array_key_exists( 'a', $data ) ) {
			list( $data['q'], $data['a'] ) = $faq[ $data['q'] ];
			$changed = true;
		}
		if ( isset( $data['value'], $data['label'] ) && '7-Day' === $data['value'] && 'Easy Exchange' === $data['label'] ) {
			$data['value'] = '100%';
			$data['label'] = 'Secure Prepaid';
			$changed       = true;
		}
		foreach ( $data as $k => $v ) {
			$data[ $k ] = mh_store_policy_walk( $v, $changed );
		}
		return $data;
	}
	if ( is_string( $data ) && '' !== $data ) {
		$new = $data;
		foreach ( mh_store_policy_pairs() as $old => $rep ) {
			$new = str_replace( $old, $rep, $new );
			$new = str_replace( str_replace( "\n", "\r\n", $old ), str_replace( "\n", "\r\n", $rep ), $new );
		}
		if ( $new !== $data ) {
			$changed = true;
			return $new;
		}
	}
	return $data;
}

/**
 * Apply the policy to an existing site.
 *
 * @return array Counts of what changed.
 */
function mh_apply_store_policy() {
	$done = array( 'pages' => 0, 'elementor' => 0, 'menus' => 0 );

	// 1. Theme options (Customizer) → new wording.
	$defaults = mh_defaults();
	foreach ( array( 'trust_3_title', 'trust_3_text', 'trust_3_short', 'product_tab_ship_text' ) as $key ) {
		if ( isset( $defaults[ $key ] ) ) {
			set_theme_mod( 'mh_' . $key, $defaults[ $key ] );
		}
	}

	// 2. Policy pages (rebuilt) + SEO text.
	if ( ! function_exists( 'mh_demo_policy_pages' ) && file_exists( MH_DIR . '/inc/admin/demo-import.php' ) ) {
		require_once MH_DIR . '/inc/admin/demo-import.php';
	}
	if ( function_exists( 'mh_demo_policy_pages' ) ) {
		$seo = function_exists( 'mh_demo_page_seo' ) ? mh_demo_page_seo() : array();
		foreach ( mh_demo_policy_pages() as $slug => $page ) {
			if ( ! in_array( $slug, array( 'return-refund-policy', 'shipping-policy', 'terms-conditions' ), true ) ) {
				continue;
			}
			$post = get_page_by_path( $slug );
			if ( ! $post ) {
				continue;
			}
			wp_update_post( array( 'ID' => $post->ID, 'post_content' => $page[1] ) );
			if ( isset( $seo[ $slug ] ) && function_exists( 'mh_seo_set_post' ) ) {
				mh_seo_set_post( $post->ID, $seo[ $slug ][0], $seo[ $slug ][1] );
			}
			++$done['pages'];
		}
		foreach ( array( 'faq', 'shop', 'contact' ) as $slug ) {
			if ( isset( $seo[ $slug ] ) && function_exists( 'mh_seo_set_post' ) ) {
				$post = 'shop' === $slug && function_exists( 'wc_get_page_id' ) ? get_post( wc_get_page_id( 'shop' ) ) : get_page_by_path( $slug );
				if ( $post ) {
					mh_seo_set_post( $post->ID, $seo[ $slug ][0], $seo[ $slug ][1] );
				}
			}
		}
	}

	// 3. Plain page content (Shop page SEO text etc.).
	$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'any', 'posts_per_page' => -1 ) );
	foreach ( $pages as $post ) {
		$changed = false;
		$content = mh_store_policy_walk( $post->post_content, $changed );
		if ( $changed ) {
			wp_update_post( array( 'ID' => $post->ID, 'post_content' => $content ) );
		}
	}

	// 4. Elementor page data (FAQ, pillars, contact, story widgets…).
	global $wpdb;
	$ids = $wpdb->get_col( "SELECT post_id FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $ids as $id ) {
		$raw  = get_post_meta( (int) $id, '_elementor_data', true );
		$data = is_string( $raw ) ? json_decode( $raw, true ) : $raw;
		if ( ! is_array( $data ) ) {
			continue;
		}
		$changed = false;
		$data    = mh_store_policy_walk( $data, $changed );
		if ( $changed ) {
			update_post_meta( (int) $id, '_elementor_data', wp_slash( wp_json_encode( $data ) ) );
			delete_post_meta( (int) $id, '_elementor_element_cache' );
			++$done['elementor'];
		}
	}
	if ( did_action( 'elementor/loaded' ) && class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	// 5. Mega-menu bottom notes.
	$notes = $wpdb->get_results( "SELECT post_id, meta_value FROM {$wpdb->postmeta} WHERE meta_key = '_mh_bottom_note'" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery
	foreach ( $notes as $row ) {
		$changed = false;
		$new     = mh_store_policy_walk( (string) $row->meta_value, $changed );
		if ( $changed ) {
			update_post_meta( (int) $row->post_id, '_mh_bottom_note', $new );
			++$done['menus'];
		}
	}

	// 6. Prepaid only: switch off Cash on Delivery.
	$cod = get_option( 'woocommerce_cod_settings' );
	if ( is_array( $cod ) && isset( $cod['enabled'] ) && 'yes' === $cod['enabled'] ) {
		$cod['enabled'] = 'no';
		update_option( 'woocommerce_cod_settings', $cod );
	}

	update_option( 'mh_store_policy_version', MH_STORE_POLICY_VERSION );
	return $done;
}

// Run once automatically after the theme update.
add_action(
	'admin_init',
	function () {
		if ( wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		if ( (int) get_option( 'mh_store_policy_version', 0 ) >= MH_STORE_POLICY_VERSION ) {
			return;
		}
		mh_apply_store_policy();
	}
);

add_action(
	'admin_post_mh_apply_policy',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_apply_policy' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		$done = mh_apply_store_policy();
		wp_safe_redirect( admin_url( 'themes.php?page=mh-setup&policy=' . (int) ( $done['pages'] + $done['elementor'] ) ) );
		exit;
	}
);
