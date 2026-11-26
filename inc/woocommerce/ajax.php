<?php
/**
 * AJAX endpoints: live search, wishlist toggle, PIN code check.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

add_action( 'wp_ajax_mh_live_search', 'mh_ajax_live_search' );
add_action( 'wp_ajax_nopriv_mh_live_search', 'mh_ajax_live_search' );
/**
 * Live product search for the search overlay.
 */
function mh_ajax_live_search() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	$q = isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => 4,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => false,
		'tax_query'           => array( // phpcs:ignore WordPress.DB.SlowDBQuery
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-search' ),
				'operator' => 'NOT IN',
			),
		),
	);
	if ( $q ) {
		$args['s'] = $q;
	} else {
		$featured = wc_get_featured_product_ids();
		if ( $featured ) {
			$args['post__in'] = $featured;
			$args['orderby']  = 'rand';
		} else {
			$args['meta_key'] = 'total_sales'; // phpcs:ignore WordPress.DB.SlowDBQuery
			$args['orderby']  = 'meta_value_num';
		}
	}
	$query = new WP_Query( $args );

	ob_start();
	foreach ( $query->posts as $post ) {
		$product = wc_get_product( $post );
		if ( ! $product ) {
			continue;
		}
		mh_search_card( $product );
	}
	$html = ob_get_clean();

	$url = $q ? add_query_arg(
		array(
			's'         => $q,
			'post_type' => 'product',
		),
		home_url( '/' )
	) : wc_get_page_permalink( 'shop' );

	wp_send_json_success(
		array(
			'html'    => $html,
			/* translators: %s: search term */
			'title'   => $q ? sprintf( __( 'Matches for “%s”', 'nesavu-weaves' ), $q ) : '',
			'url'     => $url,
			/* translators: %d: results count */
			'allText' => $q ? sprintf( _n( 'View %d matching item', 'View all %d matching items', (int) $query->found_posts, 'nesavu-weaves' ), (int) $query->found_posts ) : __( 'View all', 'nesavu-weaves' ),
		)
	);
}

/**
 * Compact product card used in the search overlay.
 *
 * @param WC_Product $product Product.
 */
function mh_search_card( $product ) {
	$kicker = mh_product_kicker( $product );
	$badge  = $product->get_meta( '_mh_badge' );
	?>
	<a class="flex flex-col gap-3 group bg-surface-container-lowest p-2.5 md:p-3 rounded border border-outline-variant/20 hover:border-outline-variant/60 transition-all hover:shadow-[0_12px_32px_-8px_rgba(107,17,36,0.08)]" href="<?php echo esc_url( $product->get_permalink() ); ?>">
		<span class="relative block w-full aspect-[4/5] rounded overflow-hidden bg-surface-container">
			<?php echo $product->get_image( 'woocommerce_thumbnail', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-500' ) ); // phpcs:ignore ?>
			<?php if ( $kicker ) : ?>
				<span class="absolute top-2 left-2 px-2 py-0.5 bg-surface-bright/90 backdrop-blur-sm text-primary font-label-sm text-[8px] uppercase tracking-wider rounded border border-outline-variant/30 max-w-[85%] truncate"><?php echo esc_html( $kicker ); ?></span>
			<?php endif; ?>
		</span>
		<span class="flex flex-col gap-1">
			<span class="font-headline-sm text-title-md text-on-surface group-hover:text-primary transition-colors line-clamp-1"><?php echo esc_html( $product->get_name() ); ?></span>
			<?php if ( mh_product_subtitle( $product ) ) : ?>
				<span class="font-body-sm text-body-sm text-on-surface-variant line-clamp-1"><?php echo esc_html( mh_product_subtitle( $product ) ); ?></span>
			<?php endif; ?>
			<span class="flex items-baseline justify-between mt-1 gap-2">
				<span class="mh-price mh-price--lg"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
				<?php if ( $badge ) : ?>
					<span class="font-label-sm text-[10px] text-tertiary font-semibold uppercase whitespace-nowrap"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
			</span>
		</span>
	</a>
	<?php
}

add_action( 'wp_ajax_mh_wishlist_toggle', 'mh_ajax_wishlist_toggle' );
add_action( 'wp_ajax_nopriv_mh_wishlist_toggle', 'mh_ajax_wishlist_toggle' );
/**
 * Add / remove a wishlist item.
 */
function mh_ajax_wishlist_toggle() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! $product_id || 'product' !== get_post_type( $product_id ) ) {
		wp_send_json_error();
	}
	$added = mh_wishlist_toggle( $product_id );
	wp_send_json_success(
		array(
			'added' => $added,
			'ids'   => mh_wishlist_ids(),
			'count' => mh_wishlist_count(),
			'url'   => mh_wishlist_url(),
			'track' => apply_filters( 'mh_track_ajax', array(), 'wishlist', array( 'product_id' => $product_id, 'added' => $added ) ),
		)
	);
}

add_action( 'wp_ajax_mh_pincode', 'mh_ajax_pincode' );
add_action( 'wp_ajax_nopriv_mh_pincode', 'mh_ajax_pincode' );
/**
 * Delivery estimate for a PIN code.
 *
 * Default: every valid Indian PIN code is serviceable and the date is today + N days
 * (Customizer). When Shiprocket is installed you can hook `mh_pincode_check` to
 * return the courier's real serviceability and ETA.
 */
function mh_ajax_pincode() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	$pincode    = isset( $_POST['pincode'] ) ? preg_replace( '/\D/', '', sanitize_text_field( wp_unslash( $_POST['pincode'] ) ) ) : '';
	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	if ( ! preg_match( '/^[1-9][0-9]{5}$/', $pincode ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid 6-digit PIN code.', 'nesavu-weaves' ) ) );
	}
	$days = max( 1, (int) mh_opt( 'pincode_days' ) );
	$date = wp_date( 'l, j M', strtotime( '+' . $days . ' days' ) );

	$result = array(
		'serviceable' => true,
		'message'     => str_replace( '{date}', $date, mh_opt( 'pincode_message' ) ),
	);
	/**
	 * Filter the PIN code check result (hook Shiprocket / courier APIs here).
	 *
	 * @param array  $result     [ 'serviceable' => bool, 'message' => string ].
	 * @param string $pincode    PIN code.
	 * @param int    $product_id Product ID.
	 */
	$result = apply_filters( 'mh_pincode_check', $result, $pincode, $product_id );

	if ( empty( $result['serviceable'] ) ) {
		wp_send_json_error( array( 'message' => ! empty( $result['message'] ) ? $result['message'] : __( 'Sorry, we do not deliver to this PIN code yet.', 'nesavu-weaves' ) ) );
	}
	wp_send_json_success( array( 'message' => $result['message'] ) );
}
