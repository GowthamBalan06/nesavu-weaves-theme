<?php
/**
 * Edit address form.
 *
 * @package Nesavu_Weaves
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$page_title = ( 'billing' === $load_address ) ? esc_html__( 'Billing address', 'woocommerce' ) : esc_html__( 'Shipping address', 'woocommerce' );

do_action( 'woocommerce_before_edit_account_address_form' ); ?>

<?php if ( ! $load_address ) : ?>
	<?php wc_get_template( 'myaccount/my-address.php' ); ?>
<?php else : ?>

	<form method="post" novalidate class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-5 md:p-8 shadow-sm">
		<div class="mb-6 pb-5 border-b border-outline-variant/30">
			<h2 class="font-headline-sm text-headline-sm text-primary flex items-center gap-2"><?php mh_the_icon( 'edit_location', 'text-2xl' ); ?><?php echo apply_filters( 'woocommerce_my_account_edit_address_title', $page_title, $load_address ); // phpcs:ignore ?></h2>
			<p class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?php esc_html_e( 'Fields marked with * are required.', 'nesavu-weaves' ); ?></p>
		</div>

		<div class="woocommerce-address-fields">
			<?php do_action( "woocommerce_before_edit_address_form_{$load_address}" ); ?>

			<div class="woocommerce-address-fields__field-wrapper mh-fields">
				<?php
				foreach ( $address as $key => $field ) {
					woocommerce_form_field( $key, $field, wc_get_post_data_by_key( $key, $field['value'] ) );
				}
				?>
			</div>

			<?php do_action( "woocommerce_after_edit_address_form_{$load_address}" ); ?>

			<p class="flex flex-wrap items-center gap-4 mt-8">
				<button type="submit" class="button mh-btn-primary" name="save_address" value="<?php esc_attr_e( 'Save address', 'woocommerce' ); ?>"><?php esc_html_e( 'Save address', 'woocommerce' ); ?> <?php mh_the_icon( 'check', 'text-[16px]' ); ?></button>
				<a class="font-label-lg text-label-lg text-on-surface-variant hover:text-primary" href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>"><?php esc_html_e( 'Cancel', 'nesavu-weaves' ); ?></a>
				<?php wp_nonce_field( 'woocommerce-edit_address', 'woocommerce-edit-address-nonce' ); ?>
				<input type="hidden" name="action" value="edit_address" />
			</p>
		</div>

	</form>

<?php endif; ?>

<?php do_action( 'woocommerce_after_edit_account_address_form' ); ?>
