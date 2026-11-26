<?php
/**
 * Lost password confirmation.
 *
 * @package Nesavu_Weaves
 * @version 3.9.0
 */

defined( 'ABSPATH' ) || exit;

wc_print_notice( esc_html__( 'Password reset email has been sent.', 'woocommerce' ) );
?>
<section class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-16 md:pb-24">
	<div class="max-w-2xl mx-auto mt-10 bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 md:p-12 shadow-sm text-center">
		<span class="w-14 h-14 mx-auto rounded-lg bg-tertiary-fixed/50 text-tertiary flex items-center justify-center mb-4"><?php mh_the_icon( 'mark_email_read', 'text-[28px]' ); ?></span>
		<h1 class="font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Check Your Inbox', 'nesavu-weaves' ); ?></h1>
		<?php do_action( 'woocommerce_before_lost_password_confirmation_message' ); ?>
		<p class="font-body-md text-body-md text-on-surface-variant mt-3 max-w-md mx-auto"><?php echo esc_html( apply_filters( 'woocommerce_lost_password_confirmation_message', esc_html__( 'A password reset email has been sent to the email address on file for your account, but may take several minutes to show up in your inbox. Please wait at least 10 minutes before attempting another reset.', 'woocommerce' ) ) ); ?></p>
		<?php do_action( 'woocommerce_after_lost_password_confirmation_message' ); ?>
		<a class="mh-btn-primary mt-8" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php esc_html_e( 'Return to Login', 'nesavu-weaves' ); ?></a>
	</div>
</section>
