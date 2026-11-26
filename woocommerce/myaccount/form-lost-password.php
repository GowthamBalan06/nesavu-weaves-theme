<?php
/**
 * Lost password form.
 *
 * @package Nesavu_Weaves
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
$mh_input = 'mh-input woocommerce-Input input-text w-full bg-surface-container-low border border-outline-variant/50 rounded px-4 py-3 font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-1 focus:ring-primary focus:border-primary focus:bg-surface-container-lowest transition-colors';
?>
<section class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-16 md:pb-24">
	<?php woocommerce_breadcrumb(); ?>
	<div class="relative max-w-2xl mx-auto mt-10 md:mt-14 bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 md:p-12 shadow-sm overflow-hidden">
		<div class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-secondary-fixed/40 blur-3xl pointer-events-none"></div>
		<div class="relative text-center">
			<span class="w-12 h-12 mx-auto rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center text-primary mb-4"><?php mh_the_icon( 'lock_reset', 'text-2xl' ); ?></span>
			<h1 class="font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Lost Your Password?', 'nesavu-weaves' ); ?></h1>
			<p class="font-body-md text-body-md text-on-surface-variant mt-2 max-w-md mx-auto"><?php echo apply_filters( 'woocommerce_lost_password_message', esc_html__( 'Lost your password? Please enter your username or email address. You will receive a link to create a new password via email.', 'woocommerce' ) ); // phpcs:ignore ?></p>
		</div>
		<form method="post" class="woocommerce-ResetPassword lost_reset_password relative max-w-md mx-auto mt-8 space-y-5">
			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
				<label class="block font-label-lg text-label-lg text-on-surface mb-2" for="user_login"><?php esc_html_e( 'Username or email', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<input class="<?php echo esc_attr( $mh_input ); ?>" type="text" name="user_login" id="user_login" autocomplete="username" placeholder="you@example.com" required aria-required="true" />
			</p>

			<?php do_action( 'woocommerce_lostpassword_form' ); ?>

			<input type="hidden" name="wc_reset_password" value="true" />
			<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>
			<button type="submit" class="woocommerce-Button button mh-btn-primary w-full" value="<?php esc_attr_e( 'Reset password', 'woocommerce' ); ?>"><?php esc_html_e( 'Reset password', 'woocommerce' ); ?> <?php mh_the_icon( 'send', 'text-[16px]' ); ?></button>
			<p class="text-center"><a class="mh-link" href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>"><?php mh_the_icon( 'arrow_back', 'text-[14px]' ); ?> <?php esc_html_e( 'Back to Sign In', 'nesavu-weaves' ); ?></a></p>
		</form>
	</div>
</section>
<?php
do_action( 'woocommerce_after_lost_password_form' );
