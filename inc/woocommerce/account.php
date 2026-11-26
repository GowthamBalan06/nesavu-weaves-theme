<?php
/**
 * My Account: navigation items, icons and small helpers.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_account_menu_items', 'mh_account_menu_items', 20 );
/**
 * Menu order: Dashboard, Orders, Addresses, Account details, Wishlist, Logout.
 *
 * @param array $items Items.
 * @return array
 */
function mh_account_menu_items( $items ) {
	$out = array();
	foreach ( array( 'dashboard', 'orders', 'edit-address', 'edit-account' ) as $key ) {
		if ( isset( $items[ $key ] ) ) {
			$out[ $key ] = $items[ $key ];
			unset( $items[ $key ] );
		}
	}
	if ( isset( $out['edit-address'] ) ) {
		$out['edit-address'] = __( 'Addresses', 'nesavu-weaves' );
	}
	if ( isset( $out['edit-account'] ) ) {
		$out['edit-account'] = __( 'Account Details', 'nesavu-weaves' );
	}
	$logout = isset( $items['customer-logout'] ) ? $items['customer-logout'] : __( 'Logout', 'nesavu-weaves' );
	unset( $items['customer-logout'] );
	$out             = array_merge( $out, $items ); // Keep extra endpoints added by plugins (downloads, etc.).
	$out['mh-wishlist'] = __( 'Wishlist', 'nesavu-weaves' );
	$out['customer-logout'] = $logout;
	return $out;
}

add_filter(
	'woocommerce_get_endpoint_url',
	function ( $url, $endpoint ) {
		if ( 'mh-wishlist' === $endpoint ) {
			return mh_wishlist_url();
		}
		return $url;
	},
	10,
	2
);

/**
 * Icon for an account menu endpoint.
 *
 * @param string $endpoint Endpoint.
 * @return string
 */
function mh_account_icon( $endpoint ) {
	$icons = array(
		'dashboard'       => 'dashboard',
		'orders'          => 'receipt_long',
		'downloads'       => 'download',
		'edit-address'    => 'location_on',
		'edit-account'    => 'badge',
		'payment-methods' => 'credit_card',
		'mh-wishlist'     => 'favorite',
		'customer-logout' => 'logout',
	);
	return isset( $icons[ $endpoint ] ) ? $icons[ $endpoint ] : 'chevron_right';
}

/**
 * Status pill for an order status.
 *
 * @param string $status Status slug (without wc-).
 * @return string
 */
function mh_order_status_pill( $status ) {
	$map = array(
		'pending'    => 'bg-secondary-fixed/50 text-on-secondary-fixed-variant border-secondary/40',
		'processing' => 'bg-secondary-fixed/60 text-on-secondary-fixed-variant border-secondary/50',
		'on-hold'    => 'bg-secondary-fixed/40 text-on-secondary-fixed-variant border-secondary/40',
		'completed'  => 'bg-tertiary-fixed/70 text-on-tertiary-fixed-variant border-tertiary/30',
		'cancelled'  => 'bg-surface-container text-on-surface-variant border-outline-variant/50',
		'refunded'   => 'bg-surface-container text-on-surface-variant border-outline-variant/50',
		'failed'     => 'bg-error-container text-on-error-container border-error/30',
	);
	$cls = isset( $map[ $status ] ) ? $map[ $status ] : $map['pending'];
	return '<span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full border font-label-sm text-[10px] uppercase tracking-wider font-bold whitespace-nowrap ' . esc_attr( $cls ) . '"><span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>' . esc_html( wc_get_order_status_name( $status ) ) . '</span>';
}

/**
 * Account area page header.
 *
 * @param string $title Title.
 * @param string $text  Text.
 */
function mh_account_header( $title = '', $text = '' ) {
	$user  = wp_get_current_user();
	$since = $user && $user->ID ? wp_date( 'Y', strtotime( $user->user_registered ) ) : '';
	?>
	<section class="border-b border-champagne-border bg-[#FDFBF7]">
		<div class="max-w-[1240px] mx-auto px-4 md:px-8 pt-5 pb-6 md:pb-7">
			<?php woocommerce_breadcrumb( array( 'wrap_before' => '<nav class="mh-breadcrumb mh-breadcrumb--sm" aria-label="' . esc_attr__( 'Breadcrumb', 'nesavu-weaves' ) . '">' ) ); ?>
			<div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mt-5">
				<div class="flex items-start gap-3">
					<span class="hidden sm:flex w-10 h-10 rounded-lg border border-champagne-border bg-white text-secondary items-center justify-center shrink-0 mt-1"><?php mh_the_icon( 'shield_person', 'text-[22px]' ); ?></span>
					<div>
						<h1 class="font-headline-xl text-[26px] leading-9 md:text-[32px] md:leading-10 text-primary flex flex-wrap items-center gap-3"><?php echo esc_html( $title ? $title : mh_opt( 'account_title' ) ); ?>
							<?php if ( $since ) : ?>
								<?php /* translators: %s: year */ ?>
								<span class="self-center px-2 py-1 leading-3 border border-secondary rounded font-label-caps text-[9px] uppercase tracking-wider text-secondary"><?php echo esc_html( sprintf( __( 'Member since %s', 'nesavu-weaves' ), $since ) ); ?></span>
							<?php endif; ?>
						</h1>
						<?php if ( $text ) : ?>
							<p class="font-body-sm text-[13px] text-charcoal-muted mt-1 max-w-2xl"><?php echo esc_html( $text ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
					<a class="inline-flex items-center gap-2 px-3 py-1.5 rounded border border-champagne-border bg-white text-[12px] text-on-surface w-max hover:border-primary" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener"><span class="w-2 h-2 rounded-[9999px] bg-[#25D366]"></span><?php esc_html_e( 'WhatsApp Support', 'nesavu-weaves' ); ?><span class="pl-2 ml-1 border-l border-champagne-border text-charcoal-muted"><?php echo esc_html( mh_opt( 'contact_hours' ) ); ?></span></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
}
