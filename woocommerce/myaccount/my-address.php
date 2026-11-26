<?php
/**
 * My Addresses: billing + shipping cards.
 *
 * @package Nesavu_Weaves
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'Billing address', 'woocommerce' ),
			'shipping' => __( 'Shipping address', 'woocommerce' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'Billing address', 'woocommerce' ),
		),
		$customer_id
	);
}
$mh_customer = new WC_Customer( $customer_id );
?>
<div class="bg-white border border-champagne-border rounded-lg p-5 md:p-7 shadow-sm">
	<div class="flex items-start justify-between gap-4 mb-6">
		<div>
			<h2 class="font-headline-md text-headline-sm md:text-headline-md text-primary"><?php esc_html_e( 'Saved Addresses', 'nesavu-weaves' ); ?></h2>
			<p class="font-body-sm text-body-sm text-on-surface-variant mt-1"><?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'The following addresses will be used on the checkout page by default.', 'woocommerce' ) ); // phpcs:ignore ?></p>
		</div>
	</div>

	<div class="woocommerce-Addresses addresses grid grid-cols-1 <?php echo count( $get_addresses ) > 1 ? 'md:grid-cols-2' : ''; ?> gap-5">
		<?php foreach ( $get_addresses as $name => $address_title ) : ?>
			<?php
			$address = wc_get_account_formatted_address( $name );
			$phone   = 'billing' === $name ? $mh_customer->get_billing_phone() : $mh_customer->get_shipping_phone();
			$email   = 'billing' === $name ? $mh_customer->get_billing_email() : '';
			$primary = 'shipping' === $name;
			?>
			<div class="woocommerce-Address border rounded-lg p-5 flex flex-col <?php echo $primary ? 'border-primary/40 shadow-[0_8px_24px_-12px_rgba(107,17,36,0.25)]' : 'border-outline-variant/40'; ?>">
				<header class="woocommerce-Address-title title flex items-center justify-between gap-3 mb-4">
					<h3 class="font-title-lg text-title-lg text-primary font-semibold flex items-center gap-2"><?php mh_the_icon( 'billing' === $name ? 'receipt_long' : 'local_shipping', 'text-xl' ); ?><?php echo esc_html( $address_title ); ?></h3>
					<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="edit font-label-sm text-[10px] uppercase tracking-widest text-primary font-bold inline-flex items-center gap-1 hover:underline underline-offset-4 whitespace-nowrap">
						<?php mh_the_icon( 'edit', 'text-[14px]' ); ?>
						<?php echo $address ? esc_html__( 'Edit', 'nesavu-weaves' ) : esc_html__( 'Add', 'nesavu-weaves' ); ?>
					</a>
				</header>
				<address class="not-italic font-body-md text-body-md text-on-surface-variant leading-relaxed flex-1">
					<?php
					echo $address ? wp_kses_post( $address ) : esc_html__( 'You have not set up this type of address yet.', 'woocommerce' );
					do_action( 'woocommerce_my_account_after_my_address', $name );
					?>
				</address>
				<?php if ( $address && ( $phone || $email ) ) : ?>
					<div class="mt-4 space-y-1.5 font-body-sm text-body-sm text-on-surface-variant">
						<?php if ( $phone ) : ?>
							<p class="flex items-center gap-2"><?php mh_the_icon( 'call', 'text-[16px] text-outline' ); ?><?php echo esc_html( $phone ); ?></p>
						<?php endif; ?>
						<?php if ( $email ) : ?>
							<p class="flex items-center gap-2"><?php mh_the_icon( 'mail', 'text-[16px] text-outline' ); ?><?php echo esc_html( $email ); ?></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<div class="mt-5 pt-3 border-t border-outline-variant/30 flex items-center justify-between font-label-sm text-[10px] uppercase tracking-widest">
					<span class="flex items-center gap-1.5 text-on-surface-variant font-semibold"><?php mh_the_icon( 'billing' === $name ? 'verified_user' : 'shield', 'text-[14px]' ); ?><?php echo 'billing' === $name ? esc_html__( 'Default billing', 'nesavu-weaves' ) : esc_html__( 'Delivery address', 'nesavu-weaves' ); ?></span>
					<?php if ( $primary ) : ?>
						<span class="text-secondary font-bold"><?php esc_html_e( 'Primary', 'nesavu-weaves' ); ?></span>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
