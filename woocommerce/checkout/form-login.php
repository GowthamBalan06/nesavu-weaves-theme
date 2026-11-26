<?php
/**
 * Checkout login toggle card + form.
 *
 * @package Nesavu_Weaves
 * @version 10.0.0
 */

defined( 'ABSPATH' ) || exit;

$registration_at_checkout   = WC_Checkout::instance()->is_registration_enabled();
$login_reminder_at_checkout = 'yes' === get_option( 'woocommerce_enable_checkout_login_reminder' );

if ( is_user_logged_in() ) {
	return;
}

if ( $login_reminder_at_checkout ) : ?>
	<div class="woocommerce-form-login-toggle mh-toggle-card bg-surface-container-lowest border border-outline-variant/30 rounded-xl px-5 py-4 flex items-center gap-3 shadow-sm">
		<?php mh_the_icon( 'person', 'text-[22px] text-secondary shrink-0' ); ?>
		<p class="font-body-md text-body-md text-on-surface"><?php echo esc_html( apply_filters( 'woocommerce_checkout_login_message', __( 'Returning customer?', 'nesavu-weaves' ) ) ); ?> <a href="#" class="showlogin text-primary font-semibold underline underline-offset-4"><?php esc_html_e( 'Click here to login', 'nesavu-weaves' ); ?></a></p>
	</div>
	<?php
endif;

if ( $registration_at_checkout || $login_reminder_at_checkout ) :
	$show_form = isset( $_POST['login'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	woocommerce_login_form(
		array(
			'message'  => esc_html__( 'If you have shopped with us before, please enter your details below. If you are a new customer, please proceed to the Billing section.', 'nesavu-weaves' ),
			'redirect' => wc_get_checkout_url(),
			'hidden'   => ! $show_form,
		)
	);
endif;
