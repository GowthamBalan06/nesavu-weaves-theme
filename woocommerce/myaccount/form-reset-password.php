<?php
/**
 * Reset password form.
 *
 * @package Nesavu_Weaves
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_reset_password_form' );
$mh_input = 'mh-input woocommerce-Input input-text w-full bg-surface-container-low border border-outline-variant/50 rounded px-4 py-3 pr-11 font-body-md text-body-md text-on-surface placeholder:text-outline focus:ring-1 focus:ring-primary focus:border-primary focus:bg-surface-container-lowest transition-colors';
?>
<section class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-16 md:pb-24">
	<div class="max-w-2xl mx-auto mt-10 bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-6 md:p-12 shadow-sm">
		<div class="text-center">
			<span class="w-12 h-12 mx-auto rounded-lg bg-surface-container-low border border-outline-variant/40 flex items-center justify-center text-primary mb-4"><?php mh_the_icon( 'password', 'text-2xl' ); ?></span>
			<h1 class="font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Set a New Password', 'nesavu-weaves' ); ?></h1>
			<p class="font-body-md text-body-md text-on-surface-variant mt-2"><?php echo apply_filters( 'woocommerce_reset_password_message', esc_html__( 'Enter a new password below.', 'woocommerce' ) ); // phpcs:ignore ?></p>
		</div>
		<form method="post" class="woocommerce-ResetPassword lost_reset_password max-w-md mx-auto mt-8 space-y-5">
			<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first">
				<label class="block font-label-lg text-label-lg text-on-surface mb-2" for="password_1"><?php esc_html_e( 'New password', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<span class="relative block mh-pass">
					<input type="password" class="<?php echo esc_attr( $mh_input ); ?>" name="password_1" id="password_1" autocomplete="new-password" required aria-required="true" />
					<button type="button" class="mh-pass-toggle absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-outline hover:text-primary" aria-label="<?php esc_attr_e( 'Show password', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'visibility', 'text-[18px]' ); ?></button>
				</span>
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last">
				<label class="block font-label-lg text-label-lg text-on-surface mb-2" for="password_2"><?php esc_html_e( 'Re-enter new password', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
				<span class="relative block mh-pass">
					<input type="password" class="<?php echo esc_attr( $mh_input ); ?>" name="password_2" id="password_2" autocomplete="new-password" required aria-required="true" />
					<button type="button" class="mh-pass-toggle absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-outline hover:text-primary" aria-label="<?php esc_attr_e( 'Show password', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'visibility', 'text-[18px]' ); ?></button>
				</span>
			</p>

			<input type="hidden" name="reset_key" value="<?php echo esc_attr( $args['key'] ); ?>" />
			<input type="hidden" name="reset_login" value="<?php echo esc_attr( $args['login'] ); ?>" />

			<?php do_action( 'woocommerce_resetpassword_form' ); ?>

			<input type="hidden" name="wc_reset_password" value="true" />
			<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>
			<button type="submit" class="woocommerce-Button button mh-btn-primary w-full" value="<?php esc_attr_e( 'Save', 'woocommerce' ); ?>"><?php esc_html_e( 'Save new password', 'nesavu-weaves' ); ?> <?php mh_the_icon( 'check', 'text-[16px]' ); ?></button>
		</form>
	</div>
</section>
<?php
do_action( 'woocommerce_after_reset_password_form' );
