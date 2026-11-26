<?php
/**
 * Default values for every Customizer option.
 *
 * Change these in Appearance → Customize → Nesavu Theme Options.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * All theme option defaults.
 *
 * @return array
 */
function mh_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array(
		// Brand.
		'brand_name'            => 'Nesavu Weaves',
		'brand_tagline'         => 'Elampillai Silk Sarees Online • Salem',
		'brand_tagline_mobile'  => 'Elampillai Sarees',
		'brand_emblem'          => '',
		'brand_monogram'        => 'NW',
		'brand_drawer_tagline'  => 'Sarees from Elampillai, Salem',

		// Top announcement bar.
		'topbar_enable'         => true,
		'topbar_badge'          => 'Direct from Elampillai',
		'topbar_messages'       => "Free shipping across India on orders above ₹2,999\nSoft silk & silk cotton sarees – sourced direct from Elampillai, Salem\nNeed help choosing? Chat with us on WhatsApp",
		'topbar_currency'       => 'INR ₹ (India)',
		'topbar_link1_text'     => 'Track Order',
		'topbar_link1_url'      => '/my-account/orders/',
		'topbar_link2_text'     => '',
		'topbar_link2_url'      => '/my-account/orders/',

		// Header.
		'header_sticky'         => true,
		'header_show_search'    => true,
		'header_show_account'   => true,
		'header_show_wishlist'  => true,
		'header_show_cart'      => true,
		'mobile_bottom_nav'     => true,
		'header_kolam'          => true,
		'mini_cart'             => true,
		'free_shipping_min'     => 2999,
		'whatsapp_float'        => true,
		'search_placeholder'    => 'Search soft silk, silk cotton, kasavu, wedding sarees...',
		'search_popular'        => "Soft Silk Sarees\nSilk Cotton Sarees\nWedding Sarees\nKerala Kasavu Sarees\nCotton Sarees\nUnder ₹2,000",
		'search_suggest_title'  => 'Popular Searches',

		// Trust strip (footer + pages).
		'trust_1_icon'          => 'workspace_premium',
		'trust_1_title'         => 'Direct from Elampillai',
		'trust_1_text'          => 'Sourced from the weaving town near Salem',
		'trust_1_short'         => 'Sourced from weaving units',
		'trust_2_icon'          => 'local_shipping',
		'trust_2_title'         => 'Free Shipping',
		'trust_2_text'          => 'Free delivery across India on orders above ₹2,999',
		'trust_2_short'         => 'Across India above ₹2,999',
		'trust_3_icon'          => 'published_with_changes',
		'trust_3_title'         => 'Damage Protection',
		'trust_3_text'          => 'Damaged or wrong saree? Replaced or refunded (unboxing video needed)',
		'trust_3_short'         => 'Damage protection',
		'trust_4_icon'          => 'shield',
		'trust_4_title'         => 'Secure Payments',
		'trust_4_text'          => 'UPI, cards & net banking via Razorpay – 100% encrypted',
		'trust_4_short'         => '100% encrypted & secure',

		// Newsletter.
		'newsletter_enable'     => true,
		'newsletter_kicker'     => 'The Heritage Family',
		'newsletter_title'      => 'Join the Nesavu Privilege Circle',
		'newsletter_text'       => 'Get early access to new saree arrivals, festive offers and stories from the looms of Elampillai.',
		'newsletter_text_short' => 'New arrivals, offers & 10% off your first saree.',
		'newsletter_note'       => '',
		'newsletter_shortcode'  => '',

		// Footer.
		'footer_tagline'        => 'The Art of Weaving · Silk Sarees from Salem',
		'footer_about'          => 'Nesavu Weaves is an online saree store from Salem, Tamil Nadu. We bring you Elampillai soft silk, pure silk and silk cotton sarees and Kerala kasavu sarees – quality checked and delivered across India.',
		'footer_website'        => '',
		'footer_addr_label'     => 'Based In:',
		'footer_hours_label'    => 'Customer Support:',
		'footer_phone_label'    => 'Call / WhatsApp:',
		'footer_social_title'   => 'Follow Nesavu Weaves',
		'footer_col1_title'     => 'Shop Collections',
		'footer_col2_title'     => 'Customer Care',
		'footer_col3_title'     => 'Information',
		'footer_col4_title'     => 'Get in Touch',
		'footer_copyright'      => '© {year} Nesavu Weaves. All rights reserved.',
		'footer_badge_1'        => 'Secure Payments',
		'footer_badge_2'        => 'Pan-India Delivery',
		'footer_payments'       => true,

		// Contact & social.
		'contact_address'       => 'Salem, Tamil Nadu, India',
		'contact_phone'         => '+91 63817 76410',
		'contact_phone2'        => '',
		'contact_email'         => 'nesavuweaves@gmail.com',
		'contact_hours'         => 'Mon – Sat, 9:30 AM to 7:00 PM IST',
		'whatsapp_number'       => '916381776410',
		'whatsapp_label'        => 'Chat on WhatsApp',
		'whatsapp_message'      => 'Hello Nesavu Weaves, I would like help choosing a saree.',
		'social_instagram'      => 'https://www.instagram.com/nesavuweaves/',
		'social_facebook'       => 'https://www.facebook.com/nesavuweaves',
		'social_youtube'        => '',
		'social_pinterest'      => '',

		// Shop / archives.
		'shop_banner_kicker'    => 'Silk, Cotton & Kerala Sarees',
		'shop_banner_title'     => 'Shop Sarees Online',
		'shop_banner_text'      => 'Browse soft silk, pure silk, silk cotton, cotton and Kerala kasavu sarees. Every saree is quality checked, shown in real photos and delivered across India.',
		'shop_banner_image'     => '',
		'shop_usp_1'            => 'Checked Before Dispatch',
		'shop_usp_2'            => 'Real Product Photos',
		'shop_usp_3'            => 'Pan-India Delivery',
		'shop_columns'          => 3,
		'shop_per_page'         => 12,
		'shop_sidebar_note_title' => 'Direct from Elampillai',
		'shop_sidebar_note_text'  => 'We source directly from weaving units in Elampillai, so you get fair prices without middlemen. Fabric and weave details are listed on every product.',
		'subcat_tiles_title'    => 'Shop by Fabric & Occasion',
		'subcat_tiles_kicker'   => 'Our Collections',

		// Product page.
		'product_tax_note'      => 'Inclusive of all taxes.',
		'product_buy_now'       => true,
		'product_whatsapp'      => true,
		'product_pincode'       => true,
		'pincode_title'         => 'Check Delivery to Your PIN Code',
		'pincode_days'          => 5,
		'pincode_message'       => 'Estimated delivery by {date}.',
		'product_disclaimer'    => 'Product photos are styled and some are AI-generated from the real saree, so the colour, shade and design may vary slightly from the picture. Want to see the real saree? Ask us on WhatsApp for an actual photo or video before you order.',
		'product_craft_title'   => 'Sourced from Trusted Weavers',
		'product_craft_text'    => 'Picked directly from trusted weaving units • Checked for defects before dispatch.',
		'product_tab_desc'      => 'Description',
		'product_tab_info'      => 'Saree Details',
		'product_tab_reviews'   => 'Reviews',
		'product_tab_care'      => 'Care & Wash',
		'product_tab_care_text' => "Dry clean recommended for silk and soft silk sarees.\nStore folded in a soft cotton cloth, away from direct sunlight.\nRefold every few months along new lines to protect the zari.\nAvoid spraying perfume or deodorant directly on the zari.\nCotton sarees can be hand washed separately in cold water with mild detergent.",
		'product_tab_ship'      => 'Shipping & Returns',
		'product_tab_ship_text' => "Dispatched within 1–2 working days with a courier tracking number.\nFree shipping on orders above ₹2,999 across India.\nPrepaid orders only – UPI, cards and net banking through Razorpay.\nNo returns for change of mind. Damaged or wrong saree? Tell us within 48 hours with a full unboxing video for a replacement or refund.",
		'related_kicker'        => 'You May Also Like',
		'related_title'         => 'Similar Sarees',
		'related_text'          => 'More sarees picked from the same collection',

		// Cart & checkout.
		'cart_kicker'           => 'Shopping Bag',
		'cart_subtitle'         => 'Review your selected sarees before checkout',
		'cart_note_title'       => 'Packed with Care',
		'cart_note_text'        => 'Every saree is checked, folded and packed securely so it reaches you in perfect condition.',
		'cart_cross_kicker'     => 'Add More',
		'cart_cross_title'      => 'Complete Your Collection',
		'cart_cross_text'       => 'More sarees our customers love.',
		'checkout_company'      => '',
		'checkout_kicker'       => 'Secure Checkout',
		'checkout_subtitle'     => 'Pay safely with UPI, cards or net banking',
		'checkout_note_title'   => 'Tracked Delivery',
		'checkout_note_text'    => 'Your order ships with a trusted courier partner. You will get the courier tracking number by email once it is dispatched.',
		'thankyou_note_title'   => 'What Happens Next',
		'thankyou_note_text'    => 'We will check and pack your saree, hand it to our courier partner, and send you the tracking number. For any help, message us on WhatsApp.',

		// Account.
		'account_kicker'        => 'My Account',
		'account_title'         => 'My Account',
		'account_login_title'   => 'Sign In to Your Account',
		'account_login_text'    => 'Track your orders, save your addresses and keep a wishlist of sarees you love.',
		'account_perk_title'    => 'Why Create an Account?',
		'account_perk_text'     => 'Shopping with Nesavu Weaves is quicker when you are signed in.',
		'account_perks'         => "local_shipping|Track Orders|See the live courier status of every order.\nfavorite|Save Your Wishlist|Keep the sarees you love in one place.\nnotifications|Early Access|Hear about new arrivals and offers first.\nbolt|Faster Checkout|Your saved addresses fill in automatically.",
		'account_login_image'   => '',
		'account_login_badge'   => 'Elampillai, Salem',
		'account_login_quote'   => 'Woven in tradition, chosen with care – sarees from Elampillai, delivered to your doorstep.',
		'account_login_quote_by' => 'Nesavu Weaves',
		'account_promo_title'   => '',
		'account_promo_text'    => '',
		'account_promo_code'    => '',
		'account_side_title'    => 'Need Help With an Order?',
		'account_side_text'     => 'Message us on WhatsApp for order, delivery or saree questions.',

		// 404.
		'404_kicker'            => 'Page Not Found',
		'404_title'             => 'Oops! This Page Has Slipped Away',
		'404_text'              => 'The page you are looking for may have been moved or is no longer available. Explore our latest silk and cotton sarees instead.',
		'404_cta_title'         => 'Looking for a Particular Saree?',
		'404_cta_text'          => 'Send us a photo or a colour you have in mind on WhatsApp and we will help you find it.',

		// Home page curtain intro.
		'intro_enable'          => true,
		'intro_every_visit'     => false,
		'intro_seconds'         => 3,
		'intro_badge'           => 'Nesavu Weaves',
		'intro_line1'           => 'Woven by hand,',
		'intro_highlight'       => 'draped',
		'intro_line2'           => 'with love.',
		'intro_text'            => 'Silk sarees, straight from the looms of Elampillai.',
		'intro_button'          => 'Enter',

		// Cookie banner.
		'cookie_banner'         => true,
		'cookie_title'          => 'Privacy & Cookies',
		'cookie_text'           => 'We use cookies to keep your shopping bag, remember your choices and improve your shopping.',
		'cookie_policy_url'     => '',
	);

	return $defaults;
}

/**
 * Get a theme option with its default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function mh_opt( $key ) {
	$defaults = mh_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return get_theme_mod( 'mh_' . $key, $default );
}

/**
 * v3.4: replace the demo contact details (if they were never changed) with Nesavu Weaves' real ones.
 * Values you typed yourself in the Customizer are left alone.
 */
add_action(
	'admin_init',
	function () {
		if ( get_option( 'mh_contacts_v34' ) ) {
			return;
		}
		$swap = array(
			'whatsapp_number'  => array( '919876543210', '916381776410' ),
			'contact_phone'    => array( '+91 98765 43210', '+91 63817 76410' ),
			'contact_email'    => array( 'support@nesavuweaves.com', 'nesavuweaves@gmail.com' ),
			'social_instagram' => array( '#', 'https://www.instagram.com/nesavuweaves/' ),
			'social_facebook'  => array( '#', 'https://www.facebook.com/nesavuweaves' ),
			'social_youtube'   => array( '#', '' ),
		);
		foreach ( $swap as $key => $pair ) {
			$saved = get_theme_mod( 'mh_' . $key, null );
			if ( null !== $saved && (string) $saved === $pair[0] ) {
				set_theme_mod( 'mh_' . $key, $pair[1] );
			}
		}
		update_option( 'mh_contacts_v34', 1, false );
	}
);
