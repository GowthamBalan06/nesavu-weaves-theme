<?php
/**
 * Maroon luxury footer: trust strip · newsletter · brand + 3 columns · copyright, legal links and payment chips.
 * Desktop: 5-column grid. Mobile: centred brand block + accordions.
 *
 * Texts: Customizer → Theme Options → Footer / Contact. Links: Appearance → Menus
 * (Footer – Shop, Footer – Customer Care, Footer – Information = bottom legal links).
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

$social = mh_social_links();
$trust  = mh_trust_items();

/**
 * Fallback links until footer menus are assigned.
 *
 * @param string $location Menu location.
 * @return array [label, url]
 */
$mh_fallback_links = function ( $location ) {
	$links = array();
	if ( 'footer_shop' === $location ) {
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
				'number'     => 7,
				'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
			)
		);
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$links[] = array( $term->name, get_term_link( $term ) );
			}
		}
	} elseif ( 'footer_care' === $location ) {
		if ( function_exists( 'wc_get_page_permalink' ) ) {
			$links[] = array( __( 'Track Your Order', 'nesavu-weaves' ), wc_get_endpoint_url( 'orders', '', wc_get_page_permalink( 'myaccount' ) ) );
		}
		foreach ( array( 'shipping-policy' => __( 'Shipping & Delivery', 'nesavu-weaves' ), 'return-refund-policy' => __( 'Return & Refund Policy', 'nesavu-weaves' ), 'faq' => __( 'Frequently Asked Questions', 'nesavu-weaves' ), 'contact' => __( 'Contact Us', 'nesavu-weaves' ) ) as $slug => $label ) {
			if ( get_page_by_path( $slug ) ) {
				$links[] = array( $label, mh_page_url( $slug ) );
			}
		}
	} else {
		foreach ( array( 'privacy-policy' => __( 'Privacy Policy', 'nesavu-weaves' ), 'terms-conditions' => __( 'Terms & Conditions', 'nesavu-weaves' ), 'shipping-policy' => __( 'Shipping & Returns', 'nesavu-weaves' ) ) as $slug => $label ) {
			if ( get_page_by_path( $slug ) ) {
				$links[] = array( $label, mh_page_url( $slug ) );
			}
		}
	}
	return $links;
};

/**
 * Links of a footer menu location as [label, url].
 *
 * @param string $location Location.
 * @return array
 */
$mh_links = function ( $location ) use ( $mh_fallback_links ) {
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations[ $location ] ) ) {
		$items = wp_get_nav_menu_items( $locations[ $location ] );
		if ( $items ) {
			$out = array();
			foreach ( $items as $item ) {
				if ( ! $item->menu_item_parent ) {
					$out[] = array( $item->title, $item->url );
				}
			}
			return $out;
		}
	}
	return $mh_fallback_links( $location );
};

$columns = array(
	'footer_shop' => mh_opt( 'footer_col1_title' ),
	'footer_care' => mh_opt( 'footer_col2_title' ),
);
$legal   = $mh_links( 'footer_info' );
$contact = array(
	array( mh_opt( 'footer_addr_label' ), mh_opt( 'contact_address' ), '' ),
	array( mh_opt( 'footer_hours_label' ), mh_opt( 'contact_hours' ), '' ),
	array( mh_opt( 'footer_phone_label' ), mh_opt( 'contact_phone' ), mh_opt( 'contact_phone' ) ? mh_tel( mh_opt( 'contact_phone' ) ) : '' ),
);
$email   = mh_opt( 'contact_email' );
$website = mh_opt( 'footer_website' );
?>
<footer class="mh-footer bg-[#6B1E2E] text-[#FAF6EE] border-t border-[#B8913A]/30" aria-label="<?php esc_attr_e( 'Site footer', 'nesavu-weaves' ); ?>">

	<?php if ( $trust ) : ?>
		<div class="border-b border-[#FAF6EE]/15 bg-black/20">
			<div class="max-w-[1440px] mx-auto px-4 md:px-margin-desktop py-6">
				<div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
					<?php foreach ( $trust as $item ) : ?>
						<div class="flex flex-col md:flex-row items-center md:items-center justify-center md:justify-start gap-2 md:gap-3 text-center md:text-left">
							<?php mh_the_icon( $item['icon'], 'text-[#B8913A] text-[26px] md:text-[28px] shrink-0' ); ?>
							<div>
								<div class="font-label-caps text-[11px] leading-4 uppercase tracking-wider text-[#FAF6EE] font-bold"><?php echo esc_html( $item['title'] ); ?></div>
								<div class="font-body-sm text-[11px] md:text-[12px] leading-4 md:leading-5 text-[#FAF6EE]/70"><?php echo esc_html( $item['short'] ? $item['short'] : $item['text'] ); ?></div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	<?php endif; ?>

	<div class="w-full max-w-[1440px] mx-auto px-4 md:px-margin-desktop pt-10 md:pt-space-xl pb-[calc(5.5rem+env(safe-area-inset-bottom))] lg:pb-space-xl">

		<?php if ( mh_opt( 'newsletter_enable' ) ) : ?>
			<?php $shortcode = trim( (string) mh_opt( 'newsletter_shortcode' ) ); ?>
			<div class="mh-newsletter pb-10 md:pb-12 border-b border-[#FAF6EE]/15 flex flex-col lg:flex-row items-center justify-between gap-6 text-center lg:text-left">
				<div>
					<?php if ( mh_opt( 'newsletter_kicker' ) ) : ?>
						<span class="font-label-caps text-[11px] uppercase tracking-[0.2em] text-[#B8913A] font-semibold block mb-1"><?php echo esc_html( mh_opt( 'newsletter_kicker' ) ); ?></span>
					<?php endif; ?>
					<h3 class="font-headline-sm text-[22px] md:text-2xl leading-8 text-white"><?php echo esc_html( mh_opt( 'newsletter_title' ) ); ?></h3>
					<p class="font-body-sm text-[13px] leading-5 text-[#FAF6EE]/80 mt-1"><?php echo esc_html( mh_opt( 'newsletter_text' ) ); ?></p>
				</div>
				<div class="w-full lg:w-auto lg:min-w-[340px] max-w-md">
					<?php if ( $shortcode ) : ?>
						<div class="mh-newsletter__shortcode"><?php echo do_shortcode( $shortcode ); ?></div>
					<?php else : ?>
						<form class="flex flex-col sm:flex-row gap-2.5" method="post" data-mh-newsletter>
							<label class="sr-only" for="mh-newsletter-email"><?php esc_html_e( 'Enter your email address', 'nesavu-weaves' ); ?></label>
							<input class="flex-1 bg-black/30 border border-[#B8913A]/50 text-white placeholder:text-[#FAF6EE]/60 px-4 py-3 text-[13px] rounded focus:border-[#B8913A] focus:ring-0 outline-none" id="mh-newsletter-email" name="email" placeholder="<?php esc_attr_e( 'Enter your email address', 'nesavu-weaves' ); ?>" required type="email"/>
							<input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true"/>
							<button class="px-6 py-3 bg-[#B8913A] hover:bg-antique-gold-deep text-white font-label-caps text-[11px] uppercase tracking-wider rounded transition-colors duration-200 shrink-0 font-semibold shadow-sm" type="submit"><?php esc_html_e( 'Subscribe', 'nesavu-weaves' ); ?></button>
						</form>
						<p class="mh-newsletter-msg font-body-sm text-[12px] text-antique-gold-light mt-2 hidden" role="status"></p>
					<?php endif; ?>
					<?php if ( mh_opt( 'newsletter_note' ) ) : ?>
						<p class="font-body-sm text-[11px] text-[#FAF6EE]/60 mt-2 flex items-center justify-center lg:justify-start gap-1"><?php mh_the_icon( 'shield', 'text-[12px] text-[#B8913A]' ); ?> <?php echo esc_html( mh_opt( 'newsletter_note' ) ); ?></p>
					<?php endif; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="grid grid-cols-1 lg:grid-cols-5 lg:gap-10 py-10 lg:py-12 border-b border-[#FAF6EE]/15 text-[13px]">
			<div class="lg:col-span-2 space-y-4 lg:pr-4 text-center lg:text-left flex flex-col items-center lg:items-start pb-8 lg:pb-0 border-b lg:border-0 border-[#FAF6EE]/15">
				<div class="mb-1"><?php mh_logo( 'footer' ); ?></div>
				<?php if ( mh_opt( 'footer_tagline' ) ) : ?>
					<p class="font-cormorant italic text-[15px] text-[#B8913A] tracking-wide"><?php echo esc_html( mh_opt( 'footer_tagline' ) ); ?></p>
				<?php endif; ?>
				<?php if ( mh_opt( 'footer_about' ) ) : ?>
					<p class="font-body-sm text-[13px] leading-relaxed text-[#FAF6EE]/80 max-w-sm"><?php echo esc_html( mh_opt( 'footer_about' ) ); ?></p>
				<?php endif; ?>
				<?php if ( $email || $website ) : ?>
					<div class="pt-1 text-[13px] text-[#FAF6EE]/70 space-y-1">
						<?php if ( $email ) : ?>
							<p><?php esc_html_e( 'Email:', 'nesavu-weaves' ); ?> <a class="text-[#B8913A] hover:underline" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a></p>
						<?php endif; ?>
						<?php if ( $website ) : ?>
							<p><?php esc_html_e( 'Website:', 'nesavu-weaves' ); ?> <a class="text-[#B8913A] hover:underline" href="<?php echo esc_url( mh_url( $website ) ); ?>"><?php echo esc_html( preg_replace( '#^https?://#', '', untrailingslashit( $website ) ) ); ?></a></p>
						<?php endif; ?>
					</div>
				<?php endif; ?>
				<?php if ( $social ) : ?>
					<div class="flex items-center gap-3 pt-2">
						<?php foreach ( $social as $network => $url ) : ?>
							<a class="w-9 h-9 rounded-full border border-[#FAF6EE]/30 flex items-center justify-center hover:bg-[#B8913A] hover:border-[#B8913A] transition-colors" href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( ucfirst( $network ) ); ?>"><?php mh_the_icon( $network, 'text-[15px]' ); ?></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<?php foreach ( $columns as $location => $title ) : ?>
				<?php $links = $mh_links( $location ); ?>
				<div class="mh-footer-col border-b lg:border-0 border-[#FAF6EE]/15 py-4 lg:py-0 <?php echo 'footer_shop' === $location ? 'is-open' : ''; ?>" data-mh-footer-col>
					<button type="button" class="mh-footer-col__toggle w-full flex items-center justify-between text-left lg:cursor-default" aria-expanded="<?php echo 'footer_shop' === $location ? 'true' : 'false'; ?>">
						<span class="font-label-caps text-[11px] leading-4 uppercase tracking-widest text-[#B8913A] font-bold lg:mb-4"><?php echo esc_html( $title ); ?></span>
						<?php mh_the_icon( 'expand_more', 'mh-footer-col__icon text-[#FAF6EE]/60 text-[20px] lg:hidden transition-transform' ); ?>
					</button>
					<ul class="mh-footer-col__body hidden lg:block mt-3 lg:mt-0 space-y-2.5 text-[13px] text-[#FAF6EE]/80 <?php echo 'footer_shop' === $location ? 'grid grid-cols-2 gap-x-4 lg:grid-cols-1 space-y-0 gap-y-2.5 lg:space-y-2.5' : ''; ?>">
						<?php foreach ( $links as $link ) : ?>
							<li><a class="hover:text-white transition-colors" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endforeach; ?>

			<div class="mh-footer-col py-4 lg:py-0" data-mh-footer-col>
				<button type="button" class="mh-footer-col__toggle w-full flex items-center justify-between text-left lg:cursor-default" aria-expanded="false">
					<span class="font-label-caps text-[11px] leading-4 uppercase tracking-widest text-[#B8913A] font-bold lg:mb-4"><?php echo esc_html( mh_opt( 'footer_col4_title' ) ); ?></span>
					<?php mh_the_icon( 'expand_more', 'mh-footer-col__icon text-[#FAF6EE]/60 text-[20px] lg:hidden transition-transform' ); ?>
				</button>
				<div class="mh-footer-col__body hidden lg:block mt-3 lg:mt-0 space-y-3 text-[13px] text-[#FAF6EE]/80">
					<?php foreach ( $contact as $row ) : ?>
						<?php
						if ( ! $row[1] ) {
							continue;
						}
						?>
						<p>
							<?php if ( $row[0] ) : ?>
								<strong class="text-[#B8913A] font-semibold block"><?php echo esc_html( $row[0] ); ?></strong>
							<?php endif; ?>
							<?php if ( $row[2] ) : ?>
								<a class="hover:text-white" href="<?php echo esc_attr( $row[2] ); ?>"><?php echo esc_html( $row[1] ); ?></a>
							<?php else : ?>
								<?php echo nl2br( esc_html( $row[1] ) ); ?>
							<?php endif; ?>
						</p>
					<?php endforeach; ?>
				</div>
			</div>
		</div>

		<div class="pt-8 flex flex-col lg:flex-row items-center justify-between gap-5 text-[12px] text-[#FAF6EE]/70 text-center lg:text-left">
			<div class="order-3 lg:order-1"><?php echo esc_html( mh_replace_tokens( mh_opt( 'footer_copyright' ) ) ); ?></div>
			<?php $mh_cookie_link = function_exists( 'mh_cookie_enabled' ) && mh_cookie_enabled(); ?>
			<?php if ( $legal || $mh_cookie_link ) : ?>
				<div class="order-2 flex flex-wrap items-center justify-center gap-x-6 gap-y-2 font-label-caps text-[11px] uppercase tracking-wider text-[#FAF6EE]/80">
					<?php foreach ( $legal as $link ) : ?>
						<a class="hover:text-white transition-colors" href="<?php echo esc_url( $link[1] ); ?>"><?php echo esc_html( $link[0] ); ?></a>
					<?php endforeach; ?>
					<?php if ( $mh_cookie_link ) : ?>
						<a class="hover:text-white transition-colors" href="#cookie-settings" data-mh-cookie-settings><?php esc_html_e( 'Cookie Settings', 'nesavu-weaves' ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
			<?php if ( mh_opt( 'footer_payments' ) ) : ?>
				<div class="order-1 lg:order-3"><?php mh_payment_badges( 'dark' ); ?></div>
			<?php endif; ?>
		</div>
	</div>
</footer>
