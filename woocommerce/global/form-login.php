<?php
/**
 * Login form (checkout "returning customer" and other inline logins).
 *
 * @package Nesavu_Weaves
 * @version 9.2.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

if ( is_user_logged_in() ) {
	return;
}

?>
<form class="woocommerce-form woocommerce-form-login login mh-inline-login" method="post" <?php echo ( $hidden ) ? 'style="display:none;"' : ''; ?>>

	<?php do_action( 'woocommerce_login_form_start' ); ?>

	<?php echo ( $message ) ? '<div class="font-body-sm text-body-sm text-on-surface-variant mb-4">' . wpautop( wptexturize( $message ) ) . '</div>' : ''; // @codingStandardsIgnoreLine ?>

	<div class="mh-fields">
		<p class="form-row form-row-first mh-field">
			<label for="username"><?php esc_html_e( 'Username or email', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
			<input type="text" class="input-text mh-input" name="username" id="username" autocomplete="username" required aria-required="true" />
		</p>
		<p class="form-row form-row-last mh-field">
			<label for="password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span><span class="screen-reader-text"><?php esc_html_e( 'Required', 'woocommerce' ); ?></span></label>
			<span class="relative block mh-pass">
				<input class="input-text woocommerce-Input mh-input pr-11" type="password" name="password" id="password" autocomplete="current-password" required aria-required="true" />
				<button type="button" class="mh-pass-toggle absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-outline hover:text-primary" aria-label="<?php esc_attr_e( 'Show password', 'nesavu-weaves' ); ?>"><?php mh_the_icon( 'visibility', 'text-[18px]' ); ?></button>
			</span>
		</p>
	</div>

	<?php do_action( 'woocommerce_login_form' ); ?>

	<div class="flex flex-wrap items-center justify-between gap-4 mt-5">
		<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme inline-flex items-center gap-2 font-body-sm text-body-sm text-on-surface cursor-pointer">
			<input class="woocommerce-form__input woocommerce-form__input-checkbox rounded-sm border-outline-variant text-primary-container focus:ring-primary" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Remember me', 'woocommerce' ); ?></span>
		</label>
		<a class="lost_password font-label-md text-label-md text-primary font-semibold hover:underline underline-offset-4" href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'Lost your password?', 'woocommerce' ); ?></a>
	</div>

	<p class="form-row mt-5">
		<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
		<input type="hidden" name="redirect" value="<?php echo esc_url( $redirect ); ?>" />
		<button type="submit" class="woocommerce-button button woocommerce-form-login__submit mh-btn-primary mh-btn-sm" name="login" value="<?php esc_attr_e( 'Login', 'woocommerce' ); ?>"><?php esc_html_e( 'Login', 'woocommerce' ); ?> <?php mh_the_icon( 'login', 'text-[16px]' ); ?></button>
	</p>

	<?php do_action( 'woocommerce_login_form_end' ); ?>

</form>
