<?php
/**
 * Login / Register (logged-out My Account page): image panel with quote + tabbed sign-in / create-account card.
 *
 * Texts & image: Appearance → Customize → Nesavu Theme Options → My Account.
 *
 * @package Nesavu_Weaves
 * @version 9.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

$mh_register = 'yes' === get_option( 'woocommerce_enable_myaccount_registration' );
$mh_reg_open = $mh_register && ! empty( $_POST['register'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
$mh_perks    = array();
foreach ( mh_lines( mh_opt( 'account_perks' ) ) as $mh_line ) {
	$mh_parts = array_map( 'trim', explode( '|', $mh_line ) );
	if ( count( $mh_parts ) >= 2 ) {
		$mh_perks[] = array( $mh_parts[0], $mh_parts[1], isset( $mh_parts[2] ) ? $mh_parts[2] : '' );
	}
}
$mh_image = mh_opt( 'account_login_image' );
$mh_input = 'mh-input woocommerce-Input input-text w-full bg-[#FDFBF7] border border-champagne-border rounded px-3.5 py-2.5 pl-10 font-body-sm text-[14px] text-on-surface placeholder:text-outline focus:ring-1 focus:ring-primary focus:border-primary focus:bg-white transition-colors';
$mh_label = 'block font-label-caps text-[10px] uppercase tracking-[0.14em] text-charcoal-muted mb-1.5';
$mh_icon  = 'absolute left-3 top-1/2 -translate-y-1/2 text-[18px] text-outline pointer-events-none';
$mh_tab   = 'mh-acc-tab flex-1 flex items-center justify-center gap-2 pb-3 font-label-caps text-[11px] uppercase tracking-wider border-b-2 transition-colors';
?>
<section class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-14 md:pb-20">
	<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>

	<?php do_action( 'woocommerce_before_customer_login_form' ); ?>

	<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 mt-6 md:mt-8 items-start" id="customer_login">
		<div class="hidden lg:block lg:col-span-6 relative rounded-lg overflow-hidden border border-champagne-border shadow-sm min-h-[560px] bg-primary">
			<?php echo mh_img( $mh_image ? $mh_image : mh_placeholder( 'portrait' ), 'large', 'absolute inset-0 w-full h-full object-cover', mh_opt( 'brand_name' ), 'portrait' ); // phpcs:ignore ?>
			<div class="absolute inset-0 bg-gradient-to-t from-maroon-dark via-maroon-dark/50 to-transparent"></div>
			<?php if ( mh_opt( 'account_login_badge' ) ) : ?>
				<span class="absolute top-5 left-5 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-[9999px] bg-white/95 text-primary font-label-caps text-[10px] uppercase tracking-wider shadow-sm"><?php mh_the_icon( 'location_on', 'text-[14px] text-secondary' ); ?><?php echo esc_html( mh_opt( 'account_login_badge' ) ); ?></span>
			<?php endif; ?>
			<div class="absolute inset-x-0 bottom-0 p-8 text-white">
				<div class="flex items-center gap-3 mb-4 font-label-caps text-[10px] uppercase tracking-[0.2em] text-antique-gold-light"><span class="w-8 h-px bg-antique-gold-light/70"></span><?php echo esc_html( mh_opt( 'brand_name' ) ); ?></div>
				<blockquote class="font-headline-sm italic text-[24px] leading-9 text-white">“<?php echo esc_html( mh_opt( 'account_login_quote' ) ); ?>”</blockquote>
				<div class="mt-5 pt-4 border-t border-white/20 flex items-center justify-between text-[11px] text-white/70">
					<span><?php echo esc_html( mh_opt( 'account_login_quote_by' ) ); ?></span>
					<span class="uppercase tracking-wider"><?php echo esc_html( mh_opt( 'brand_tagline_mobile' ) ); ?></span>
				</div>
			</div>
		</div>

		<div class="lg:col-span-6 space-y-4">
			<div class="bg-white border border-champagne-border rounded-lg shadow-sm p-5 md:p-8" data-mh-tabs>
				<?php if ( $mh_register ) : ?>
					<div class="flex border-b border-champagne-border mb-6" role="tablist">
						<button type="button" role="tab" class="<?php echo esc_attr( $mh_tab ); ?> <?php echo $mh_reg_open ? '' : 'is-active'; ?>" data-mh-tab="login" aria-selected="<?php echo $mh_reg_open ? 'false' : 'true'; ?>"><?php mh_the_icon( 'key', 'text-[16px]' ); ?><?php esc_html_e( 'Sign In', 'nesavu-weaves' ); ?></button>
						<button type="button" role="tab" class="<?php echo esc_attr( $mh_tab ); ?> <?php echo $mh_reg_open ? 'is-active' : ''; ?>" data-mh-tab="register" aria-selected="<?php echo $mh_reg_open ? 'true' : 'false'; ?>"><?php mh_the_icon( 'person_add', 'text-[16px]' ); ?><?php esc_html_e( 'Create Account', 'nesavu-weaves' ); ?></button>
					</div>
				<?php endif; ?>

				<div data-mh-tab-panel="login" <?php echo $mh_reg_open ? 'hidden' : ''; ?>>
					<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php esc_html_e( 'Welcome back', 'nesavu-weaves' ); ?></span>
					<h1 class="font-headline-xl text-[28px] leading-9 md:text-[32px] md:leading-10 text-primary mt-1"><?php echo esc_html( mh_opt( 'account_login_title' ) ); ?></h1>
					<p class="font-body-sm text-[14px] text-charcoal-muted mt-1 mb-6"><?php echo esc_html( mh_opt( 'account_login_text' ) ); ?></p>

					<form class="woocommerce-form woocommerce-form-login login space-y-4" method="post" novalidate>
						<?php do_action( 'woocommerce_login_form_start' ); ?>
						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							<label class="<?php echo esc_attr( $mh_label ); ?>" for="username"><?php esc_html_e( 'Email address or username', 'nesavu-weaves' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span></label>
							<span class="relative block">
								<?php mh_the_icon( 'alternate_email', $mh_icon ); ?>
								<input type="text" class="<?php echo esc_attr( $mh_input ); ?>" name="username" id="username" autocomplete="username" placeholder="<?php esc_attr_e( 'you@example.com', 'nesavu-weaves' ); ?>" value="<?php echo ( ! empty( $_POST['username'] ) && is_string( $_POST['username'] ) && empty( $_POST['register'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" required aria-required="true" />
							</span>
						</p>
						<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
							<span class="flex items-center justify-between">
								<label class="<?php echo esc_attr( $mh_label ); ?>" for="password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span></label>
								<a class="woocommerce-LostPassword lost_password text-[11px] text-secondary underline underline-offset-4 hover:text-primary mb-1.5" href="#mh-lost-password" data-mh-scroll><?php esc_html_e( 'Forgot password?', 'nesavu-weaves' ); ?></a>
							</span>
							<span class="relative block">
								<?php mh_the_icon( 'lock', $mh_icon ); ?>
								<input class="<?php echo esc_attr( $mh_input ); ?> pr-11" type="password" name="password" id="password" autocomplete="current-password" placeholder="••••••••" required aria-required="true" />
							</span>
						</p>

						<?php do_action( 'woocommerce_login_form' ); ?>

						<label class="woocommerce-form__label woocommerce-form__label-for-checkbox woocommerce-form-login__rememberme inline-flex items-center gap-2 cursor-pointer text-[13px] text-charcoal-muted">
							<input class="woocommerce-form__input woocommerce-form__input-checkbox rounded-sm border-outline-variant text-primary focus:ring-primary" name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'Keep me signed in', 'nesavu-weaves' ); ?></span>
						</label>

						<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
						<button type="submit" class="woocommerce-button button woocommerce-form-login__submit mh-btn-primary w-full" name="login" value="<?php esc_attr_e( 'Log in', 'woocommerce' ); ?>"><?php esc_html_e( 'Sign In to Account', 'nesavu-weaves' ); ?> <?php mh_the_icon( 'east', 'text-[18px]' ); ?></button>

						<?php do_action( 'woocommerce_login_form_end' ); ?>
					</form>
				</div>

				<?php if ( $mh_register ) : ?>
					<div data-mh-tab-panel="register" <?php echo $mh_reg_open ? '' : 'hidden'; ?>>
						<span class="font-label-caps text-[10px] uppercase tracking-[0.16em] text-secondary"><?php esc_html_e( 'New here?', 'nesavu-weaves' ); ?></span>
						<h2 class="font-headline-xl text-[28px] leading-9 md:text-[32px] md:leading-10 text-primary mt-1"><?php esc_html_e( 'Create Your Account', 'nesavu-weaves' ); ?></h2>
						<p class="font-body-sm text-[14px] text-charcoal-muted mt-1 mb-6"><?php echo esc_html( mh_opt( 'account_perk_text' ) ); ?></p>

						<form method="post" class="woocommerce-form woocommerce-form-register register space-y-4" <?php do_action( 'woocommerce_register_form_tag' ); ?> >
							<?php do_action( 'woocommerce_register_form_start' ); ?>

							<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>
								<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
									<label class="<?php echo esc_attr( $mh_label ); ?>" for="reg_username"><?php esc_html_e( 'Username', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span></label>
									<span class="relative block"><?php mh_the_icon( 'person', $mh_icon ); ?><input type="text" class="<?php echo esc_attr( $mh_input ); ?>" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) && ! empty( $_POST['register'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" required aria-required="true" /></span>
								</p>
							<?php endif; ?>

							<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
								<label class="<?php echo esc_attr( $mh_label ); ?>" for="reg_email"><?php esc_html_e( 'Email address', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span></label>
								<span class="relative block"><?php mh_the_icon( 'alternate_email', $mh_icon ); ?><input type="email" class="<?php echo esc_attr( $mh_input ); ?>" name="email" id="reg_email" autocomplete="email" placeholder="you@example.com" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Missing ?>" required aria-required="true" /></span>
							</p>

							<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
								<p class="woocommerce-form-row woocommerce-form-row--wide form-row form-row-wide">
									<label class="<?php echo esc_attr( $mh_label ); ?>" for="reg_password"><?php esc_html_e( 'Password', 'woocommerce' ); ?>&nbsp;<span class="required text-error" aria-hidden="true">*</span></label>
									<span class="relative block"><?php mh_the_icon( 'lock', $mh_icon ); ?><input type="password" class="<?php echo esc_attr( $mh_input ); ?> pr-11" name="password" id="reg_password" autocomplete="new-password" placeholder="<?php esc_attr_e( 'Minimum 8 characters', 'nesavu-weaves' ); ?>" required aria-required="true" /></span>
								</p>
							<?php else : ?>
								<p class="text-[12px] text-charcoal-muted bg-surface-container-low rounded px-3 py-2"><?php esc_html_e( 'A link to set a new password will be sent to your email address.', 'woocommerce' ); ?></p>
							<?php endif; ?>

							<div class="text-[12px] text-charcoal-muted [&_a]:text-primary [&_a]:underline">
								<?php do_action( 'woocommerce_register_form' ); ?>
							</div>

							<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
							<button type="submit" class="woocommerce-Button woocommerce-button button woocommerce-form-register__submit mh-btn-primary w-full" name="register" value="<?php esc_attr_e( 'Register', 'woocommerce' ); ?>"><?php esc_html_e( 'Create Account', 'nesavu-weaves' ); ?> <?php mh_the_icon( 'how_to_reg', 'text-[18px]' ); ?></button>

							<?php do_action( 'woocommerce_register_form_end' ); ?>
						</form>
					</div>
				<?php endif; ?>
			</div>

			<?php if ( $mh_perks ) : ?>
				<div class="bg-white border border-champagne-border rounded-lg p-4 md:p-5">
					<div class="flex items-center justify-between mb-3">
						<span class="font-label-caps text-[10px] uppercase tracking-[0.14em] text-secondary font-semibold"><?php echo esc_html( mh_opt( 'account_perk_title' ) ); ?></span>
					</div>
					<div class="grid grid-cols-2 md:grid-cols-4 gap-4">
						<?php foreach ( $mh_perks as $mh_perk ) : ?>
							<div class="flex items-start gap-2">
								<?php mh_the_icon( $mh_perk[0], 'text-[18px] text-primary shrink-0' ); ?>
								<div>
									<p class="text-[12px] font-semibold text-on-surface leading-4"><?php echo esc_html( $mh_perk[1] ); ?></p>
									<?php if ( $mh_perk[2] ) : ?>
										<p class="text-[11px] text-charcoal-muted leading-4 mt-0.5"><?php echo esc_html( $mh_perk[2] ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( wc_lostpassword_url() ); ?>" id="mh-lost-password" class="woocommerce-ResetPassword lost_reset_password bg-[#FAF6EE] border border-champagne-border rounded-lg p-4 md:p-5 scroll-mt-32">
				<p class="font-headline-sm text-[16px] text-primary mb-1"><?php esc_html_e( 'Forgot your password?', 'nesavu-weaves' ); ?></p>
				<p class="text-[12px] text-charcoal-muted mb-3"><?php esc_html_e( 'Enter your email and we will send you a link to create a new password.', 'nesavu-weaves' ); ?></p>
				<div class="flex gap-2">
					<label class="sr-only" for="mh_user_login"><?php esc_html_e( 'Username or email', 'woocommerce' ); ?></label>
					<input class="flex-1 min-w-0 bg-white border border-champagne-border rounded px-3 py-2 text-[14px] focus:ring-1 focus:ring-primary focus:border-primary" type="text" name="user_login" id="mh_user_login" autocomplete="username" placeholder="you@example.com" required aria-required="true" />
					<input type="hidden" name="wc_reset_password" value="true" />
					<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>
					<button type="submit" class="px-4 py-2 bg-primary text-white rounded text-[12px] font-label-caps uppercase tracking-wider hover:bg-maroon-dark" value="<?php esc_attr_e( 'Reset password', 'woocommerce' ); ?>"><?php esc_html_e( 'Send Link', 'nesavu-weaves' ); ?></button>
				</div>
			</form>
		</div>
	</div>

	<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
</section>
