<?php
/**
 * Off-canvas mobile menu drawer (slides in from the right, below 1024px).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$account_url  = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$wishlist_url = function_exists( 'mh_wishlist_url' ) ? mh_wishlist_url() : '';
$orders_url   = function_exists( 'wc_get_endpoint_url' ) ? wc_get_endpoint_url( 'orders', '', $account_url ) : $account_url;
$social       = mh_social_links();
$user         = wp_get_current_user();
?>
<div id="mh-drawer" class="mh-overlay fixed inset-0 z-[100] lg:hidden" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Menu', 'nesavu-weaves' ); ?>" hidden>
	<div class="mh-overlay__backdrop absolute inset-0 bg-[#1c1b1b]/50 backdrop-blur-[2px]" data-mh-close></div>
	<aside class="mh-drawer__panel absolute top-0 right-0 h-full w-full max-w-[340px] bg-[#FCF9F8] shadow-2xl flex flex-col border-l border-champagne-border">
		<div class="p-5 border-b border-champagne-border bg-[#FDFBF7] flex items-center justify-between">
			<?php mh_logo( 'drawer' ); ?>
			<button type="button" class="w-8 h-8 rounded-full flex items-center justify-center hover:bg-surface-container text-charcoal-muted hover:text-[#6B1E2E]" data-mh-close aria-label="<?php esc_attr_e( 'Close menu', 'nesavu-weaves' ); ?>">
				<?php mh_the_icon( 'close', 'text-[20px]' ); ?>
			</button>
		</div>

		<?php if ( $user && $user->exists() ) : ?>
			<a class="mx-5 mt-4 px-4 py-3 rounded bg-[#6B1E2E] text-white flex items-center justify-between gap-3" href="<?php echo esc_url( $account_url ); ?>">
				<span>
					<span class="block font-label-caps text-[10px] uppercase tracking-widest text-antique-gold-light"><?php esc_html_e( 'Welcome back', 'nesavu-weaves' ); ?></span>
					<span class="block font-headline-sm text-[16px] leading-6"><?php echo esc_html( sprintf( /* translators: %s: name */ __( 'Hello, %s', 'nesavu-weaves' ), $user->first_name ? $user->first_name : $user->display_name ) ); ?></span>
				</span>
				<?php mh_the_icon( 'arrow_forward', 'text-[18px] text-antique-gold-light' ); ?>
			</a>
		<?php endif; ?>

		<?php mh_mobile_menu(); ?>

		<div class="px-5 pb-2 -mt-2 space-y-0 text-[13px] tracking-[0.08em] uppercase text-[#3B2418]">
			<a class="block py-3 border-b border-champagne-border/40 hover:text-[#6B1E2E]" href="<?php echo esc_url( $account_url ); ?>"><?php esc_html_e( 'Account', 'nesavu-weaves' ); ?></a>
			<?php if ( $wishlist_url ) : ?>
				<a class="block py-3 border-b border-champagne-border/40 hover:text-[#6B1E2E]" href="<?php echo esc_url( $wishlist_url ); ?>"><?php esc_html_e( 'Wishlist', 'nesavu-weaves' ); ?> (<span class="mh-count-text--wishlist"><?php echo (int) mh_wishlist_count(); ?></span>)</a>
			<?php endif; ?>
			<a class="block py-3 border-b border-champagne-border/40 hover:text-[#6B1E2E]" href="<?php echo esc_url( $orders_url ); ?>"><?php esc_html_e( 'Track Order', 'nesavu-weaves' ); ?></a>
		</div>

		<div class="p-5 border-t border-champagne-border bg-[#FDFBF7] space-y-4">
			<?php if ( mh_opt( 'whatsapp_number' ) ) : ?>
				<a class="w-full py-3 px-4 bg-[#1F7A4D] hover:bg-[#17633e] text-white rounded flex items-center justify-center gap-2.5 shadow-sm transition-colors" href="<?php echo esc_url( mh_whatsapp_url() ); ?>" target="_blank" rel="noopener">
					<?php mh_the_icon( 'whatsapp', 'text-[16px]' ); ?>
					<span class="font-label-md text-[13px] font-semibold"><?php echo esc_html( mh_opt( 'whatsapp_label' ) ); ?></span>
				</a>
			<?php endif; ?>
			<?php if ( $social ) : ?>
				<div class="flex items-center justify-center gap-3 text-[11px] uppercase tracking-wider text-charcoal-muted">
					<span><?php esc_html_e( 'Follow us:', 'nesavu-weaves' ); ?></span>
					<?php foreach ( $social as $network => $url ) : ?>
						<a class="w-8 h-8 rounded-full border border-champagne-border flex items-center justify-center text-[#6B1E2E] hover:bg-[#6B1E2E] hover:text-white transition-colors" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php mh_the_icon( $network, 'text-[13px]' ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
			<?php if ( mh_opt( 'brand_drawer_tagline' ) ) : ?>
				<p class="font-cormorant italic text-[13px] text-charcoal-muted text-center"><?php echo esc_html( mh_opt( 'brand_drawer_tagline' ) ); ?></p>
			<?php endif; ?>
		</div>
	</aside>
</div>
