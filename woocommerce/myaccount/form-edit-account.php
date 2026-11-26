<?php
/**
 * Edit account form.
 *
 * @package Nesavu_Weaves
 * @version 11.0.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Hook - woocommerce_before_edit_account_form.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_before_edit_account_form' );

$mh_label = 'block font-label-lg text-label-lg text-on-surface mb-2';
$mh_input = 'woocommerce-Input input-text mh-input';
$mh_eye   = '<button type="button" class="mh-pass-toggle absolute right-2 top-1/2 -translate-y-1/2 w-8 h-8 flex items-center justify-center text-outline hover:text-primary" aria-label="' . esc_attr__( 'Show password', 'nesavu-weaves' ) . '">' . mh_icon( 'visibility', 'text-[18px]' ) . '</button>';
?>

<form class="woocommerce-EditAccountForm edit-account bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-8 shadow-sm" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?> >

	<div class="mb-6 pb-5 border-b border-outline-variant/30">
		<h2 class="font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Account Details & Credentials', 'nesavu-weaves' ); ?></h2>
		<p class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?php esc_html_e( 'Update your name, display name, email and password.', 'nesavu-weaves' ); ?></p>
	</div>

	<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

	<h3 class="font-title-lg text-title-lg text-on-surface font-semibold flex items-center gap-2 mb-4"><?php mh_the_icon( 'person', 'text-xl text-secondary' ); ?><?php esc_html_e( 'Personal Details', 'nesavu-weaves' ); ?></h3>

	<div class="mh-fields">
		<p class="woocommerce-form-row woocommerce-form-row--first form-row form-row-first mh-field">
			<label class="<?php echo esc_attr( $mh_label ); ?>" for="account_first_name"><?php esc_html_e( 'First name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
			<input type="text" class="<?php echo esc_attr( $mh_input ); ?>" name="account_first_name" id="account_first_name" autocomplete="given-name" value="<?php echo esc_attr( $user->first_name ); ?>" aria-required="true" />
		</p>
		<p class="woocommerce-form-row woocommerce-form-row--last form-row form-row-last mh-field">
			<label class="<?php echo esc_attr( $mh_label ); ?>" for="account_last_name"><?php esc_html_e( 'Last name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
			<input type="text" class="<?php echo esc_attr( $mh_input ); ?>" name="account_last_name" id="account_last_name" autocomplete="family-name" value="<?php echo esc_attr( $user->last_name ); ?>" aria-required="true" />
		</p>

		<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide mh-field">
			<label class="<?php echo esc_attr( $mh_label ); ?>" for="account_display_name"><?php esc_html_e( 'Display name', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
			<input type="text" class="<?php echo esc_attr( $mh_input ); ?>" name="account_display_name" id="account_display_name" aria-describedby="account_display_name_description" value="<?php echo esc_attr( $user->display_name ); ?>" aria-required="true" />
			<span id="account_display_name_description" class="block mt-1.5 font-body-sm text-[12px] text-on-surface-variant"><em><?php echo wc_reviews_enabled() ? esc_html__( 'This will be how your name will be displayed in the account section and in reviews', 'woocommerce' ) : esc_html__( 'This will be how your name will be displayed in the account section', 'woocommerce' ); ?></em></span>
		</p>

		<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide mh-field">
			<label class="<?php echo esc_attr( $mh_label ); ?>" for="account_email"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required" aria-hidden="true">*</span></label>
			<input type="email" class="<?php echo esc_attr( $mh_input ); ?>" name="account_email" id="account_email" autocomplete="email" value="<?php echo esc_attr( $user->user_email ); ?>" aria-required="true" />
		</p>

		<?php
		/**
		 * Hook where additional fields should be rendered.
		 *
		 * @since 8.7.0
		 */
		do_action( 'woocommerce_edit_account_form_fields' );
		?>
	</div>

	<fieldset class="mt-8 pt-6 border-t border-outline-variant/30">
		<legend class="sr-only"><?php esc_html_e( 'Password change', 'woocommerce' ); ?></legend>
		<h3 class="font-title-lg text-title-lg text-on-surface font-semibold flex items-center gap-2 mb-4" aria-hidden="true"><?php mh_the_icon( 'shield_lock', 'text-xl text-secondary' ); ?><?php esc_html_e( 'Password change', 'woocommerce' ); ?></h3>

		<div class="mh-fields">
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide mh-field">
				<label class="<?php echo esc_attr( $mh_label ); ?>" for="password_current"><?php esc_html_e( 'Current password (leave blank to leave unchanged)', 'woocommerce' ); ?></label>
				<span class="relative block mh-pass"><input type="password" class="<?php echo esc_attr( $mh_input ); ?> pr-11" name="password_current" id="password_current" autocomplete="current-password" /><?php echo $mh_eye; // phpcs:ignore ?></span>
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide mh-field">
				<label class="<?php echo esc_attr( $mh_label ); ?>" for="password_1"><?php esc_html_e( 'New password (leave blank to leave unchanged)', 'woocommerce' ); ?></label>
				<span class="relative block mh-pass"><input type="password" class="<?php echo esc_attr( $mh_input ); ?> pr-11" name="password_1" id="password_1" autocomplete="new-password" /><?php echo $mh_eye; // phpcs:ignore ?></span>
			</p>
			<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide mh-field">
				<label class="<?php echo esc_attr( $mh_label ); ?>" for="password_2"><?php esc_html_e( 'Confirm new password', 'woocommerce' ); ?></label>
				<span class="relative block mh-pass"><input type="password" class="<?php echo esc_attr( $mh_input ); ?> pr-11" name="password_2" id="password_2" autocomplete="new-password" /><?php echo $mh_eye; // phpcs:ignore ?></span>
			</p>
		</div>
	</fieldset>

	<?php
	/**
	 * My Account edit account form.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_edit_account_form' );
	?>

	<p class="flex flex-wrap items-center gap-4 mt-8">
		<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
		<button type="submit" class="woocommerce-Button button mh-btn-primary" name="save_account_details" value="<?php esc_attr_e( 'Save changes', 'woocommerce' ); ?>"><?php esc_html_e( 'Save changes', 'woocommerce' ); ?> <?php mh_the_icon( 'check', 'text-[16px]' ); ?></button>
		<button type="reset" class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary"><?php esc_html_e( 'Revert changes', 'nesavu-weaves' ); ?></button>
		<input type="hidden" name="action" value="save_account_details" />
	</p>

	<?php do_action( 'woocommerce_edit_account_form_end' ); ?>
</form>

<?php do_action( 'woocommerce_after_edit_account_form' ); ?>
