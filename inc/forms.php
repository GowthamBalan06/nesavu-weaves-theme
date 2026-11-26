<?php
/**
 * Built-in newsletter + contact form handlers (AJAX).
 *
 * Newsletter subscribers are stored privately and listed in Tools → Subscribers
 * (with CSV export). Contact enquiries are emailed to the store email and kept
 * under Tools → Enquiries.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', 'mh_register_form_post_types' );
/**
 * Private post types for subscribers & enquiries.
 */
function mh_register_form_post_types() {
	register_post_type(
		'mh_subscriber',
		array(
			'labels'       => array(
				'name'          => __( 'Subscribers', 'nesavu-weaves' ),
				'singular_name' => __( 'Subscriber', 'nesavu-weaves' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => 'tools.php',
			'supports'     => array( 'title' ),
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);
	register_post_type(
		'mh_enquiry',
		array(
			'labels'       => array(
				'name'          => __( 'Enquiries', 'nesavu-weaves' ),
				'singular_name' => __( 'Enquiry', 'nesavu-weaves' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => 'tools.php',
			'supports'     => array( 'title', 'editor' ),
			'capabilities' => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap' => true,
		)
	);
}

/**
 * Simple per-visitor rate limit for public forms (uses transients, no plugin needed).
 *
 * @param string $action Form key, e.g. "contact".
 * @param int    $limit  Max submissions per window.
 * @param int    $window Window in seconds.
 * @return bool True when the visitor is over the limit.
 */
function mh_form_rate_limited( $action, $limit = 5, $window = HOUR_IN_SECONDS ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'mh_rl_' . md5( $action . '|' . $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= (int) apply_filters( 'mh_form_rate_limit', $limit, $action ) ) {
		return true;
	}
	set_transient( $key, $n + 1, $window );
	return false;
}

/**
 * Count links in a text (link-heavy messages are almost always spam).
 *
 * @param string $text Text.
 * @return int
 */
function mh_count_links( $text ) {
	return (int) preg_match_all( '#https?://|www\.#i', (string) $text );
}

add_action( 'wp_ajax_mh_newsletter', 'mh_ajax_newsletter' );
add_action( 'wp_ajax_nopriv_mh_newsletter', 'mh_ajax_newsletter' );
/**
 * Save a newsletter subscriber.
 */
function mh_ajax_newsletter() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	if ( ! empty( $_POST['website'] ) ) { // Honeypot.
		wp_send_json_success( array( 'message' => __( 'Thank you!', 'nesavu-weaves' ) ) );
	}
	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => __( 'Please enter a valid email address.', 'nesavu-weaves' ) ) );
	}
	if ( mh_form_rate_limited( 'newsletter', 5 ) ) {
		wp_send_json_error( array( 'message' => __( 'Too many attempts. Please try again in a little while.', 'nesavu-weaves' ) ) );
	}
	$existing = get_posts(
		array(
			'post_type'      => 'mh_subscriber',
			'title'          => $email,
			'posts_per_page' => 1,
			'fields'         => 'ids',
			'post_status'    => 'any',
		)
	);
	if ( ! $existing ) {
		wp_insert_post(
			array(
				'post_type'   => 'mh_subscriber',
				'post_title'  => $email,
				'post_status' => 'publish',
			)
		);
		/**
		 * Fires after a newsletter signup – hook your email service here.
		 *
		 * @param string $email Email.
		 */
		do_action( 'mh_newsletter_subscribed', $email );
	}
	wp_send_json_success(
		array(
			'message' => __( 'Thank you! You are now part of the Nesavu family.', 'nesavu-weaves' ),
			'track'   => apply_filters( 'mh_track_ajax', array(), 'newsletter', array( 'email' => $email ) ),
		)
	);
}

add_action( 'wp_ajax_mh_contact', 'mh_ajax_contact' );
add_action( 'wp_ajax_nopriv_mh_contact', 'mh_ajax_contact' );
/**
 * Contact form submission.
 */
function mh_ajax_contact() {
	check_ajax_referer( 'mh_nonce', 'nonce' );
	if ( ! empty( $_POST['website'] ) ) { // Honeypot.
		wp_send_json_success( array( 'message' => __( 'Thank you!', 'nesavu-weaves' ) ) );
	}
	$fields = array( 'name', 'email', 'phone', 'order', 'subject', 'message' );
	$data   = array();
	foreach ( $fields as $field ) {
		if ( ! isset( $_POST[ $field ] ) ) {
			$data[ $field ] = '';
			continue;
		}
		$raw = wp_unslash( $_POST[ $field ] );
		// Only the message may contain line breaks. Everything else is single-line text, which also
		// stops header injection (line breaks in the Reply-To / subject lines).
		$data[ $field ] = 'message' === $field ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
	}
	$data['email'] = sanitize_email( $data['email'] );
	if ( ! $data['name'] || ! is_email( $data['email'] ) || ! $data['message'] ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, a valid email and your message.', 'nesavu-weaves' ) ) );
	}
	if ( strlen( $data['message'] ) > 5000 || mh_count_links( $data['message'] ) > 2 ) {
		wp_send_json_error( array( 'message' => __( 'Your message is too long or has too many links. Please shorten it, or WhatsApp us instead.', 'nesavu-weaves' ) ) );
	}
	if ( mh_form_rate_limited( 'contact', 5 ) ) {
		wp_send_json_error( array( 'message' => __( 'Too many messages from your connection. Please try again in an hour or WhatsApp us.', 'nesavu-weaves' ) ) );
	}

	$to      = mh_opt( 'contact_email' ) ? mh_opt( 'contact_email' ) : get_option( 'admin_email' );
	$subject = sprintf( '[%1$s] %2$s – %3$s', get_bloginfo( 'name' ), $data['subject'] ? $data['subject'] : __( 'New enquiry', 'nesavu-weaves' ), $data['name'] );
	$body    = '';
	foreach ( $data as $key => $value ) {
		if ( $value ) {
			$body .= ucfirst( $key ) . ': ' . $value . "\n";
		}
	}
	wp_insert_post(
		array(
			'post_type'    => 'mh_enquiry',
			'post_title'   => $subject,
			'post_content' => $body,
			'post_status'  => 'publish',
		)
	);
	wp_mail( $to, $subject, $body, array( 'Reply-To: ' . str_replace( array( '<', '>', ',', '"' ), '', $data['name'] ) . ' <' . $data['email'] . '>' ) );

	// "Send me invitations" checkbox on the Elementor contact form → add to newsletter subscribers.
	if ( ! empty( $_POST['newsletter'] ) && ! get_posts( array( 'post_type' => 'mh_subscriber', 'title' => $data['email'], 'posts_per_page' => 1, 'fields' => 'ids', 'post_status' => 'any' ) ) ) {
		wp_insert_post(
			array(
				'post_type'   => 'mh_subscriber',
				'post_title'  => $data['email'],
				'post_status' => 'publish',
			)
		);
		do_action( 'mh_newsletter_subscribed', $data['email'] );
	}
	wp_send_json_success(
		array(
			'message' => __( 'Thank you – we will reply within one working day.', 'nesavu-weaves' ),
			'track'   => apply_filters( 'mh_track_ajax', array(), 'contact', $data ),
		)
	);
}

/**
 * CSV export link for subscribers.
 */
add_action(
	'admin_notices',
	function () {
		$screen = get_current_screen();
		if ( $screen && 'edit-mh_subscriber' === $screen->id ) {
			$url = wp_nonce_url( admin_url( 'admin-post.php?action=mh_export_subscribers' ), 'mh_export' );
			echo '<div class="notice notice-info"><p><a class="button button-primary" href="' . esc_url( $url ) . '">' . esc_html__( 'Export subscribers (CSV)', 'nesavu-weaves' ) . '</a></p></div>';
		}
	}
);
add_action(
	'admin_post_mh_export_subscribers',
	function () {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'mh_export' ) ) {
			wp_die( esc_html__( 'Not allowed.', 'nesavu-weaves' ) );
		}
		$ids = get_posts(
			array(
				'post_type'      => 'mh_subscriber',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=subscribers.csv' );
		$out = fopen( 'php://output', 'w' );
		fputcsv( $out, array( 'email', 'date' ) );
		foreach ( $ids as $id ) {
			fputcsv( $out, array( get_the_title( $id ), get_the_date( 'Y-m-d H:i', $id ) ) );
		}
		fclose( $out ); // phpcs:ignore
		exit;
	}
);
