<?php
/**
 * Customizer: Appearance → Customize → Theme Options.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Customizer structure: section => [ title, fields ].
 * Field: key => [ label, type, extra ].
 *
 * @return array
 */
function mh_customizer_sections() {
	$icons = array();
	foreach ( array( 'verified', 'lock', 'published_with_changes', 'public', 'local_shipping', 'workspace_premium', 'verified_user', 'diamond', 'auto_awesome', 'support_agent', 'redeem', 'shield', 'handshake', 'flight_takeoff', 'inventory_2', 'currency_rupee', 'star', 'favorite' ) as $icon ) {
		$icons[ $icon ] = ucwords( str_replace( '_', ' ', $icon ) );
	}

	return array(
		'mh_brand'      => array(
			__( 'Brand & Logo', 'nesavu-weaves' ),
			array(
				'brand_name'           => array( __( 'Wordmark text (used when no logo image is set)', 'nesavu-weaves' ), 'text' ),
				'brand_tagline'        => array( __( 'Tagline under the wordmark (desktop)', 'nesavu-weaves' ), 'text' ),
				'brand_tagline_mobile' => array( __( 'Tagline (mobile header)', 'nesavu-weaves' ), 'text' ),
				'brand_emblem'         => array( __( 'Emblem image beside the wordmark (e.g. your peacock logo, square PNG/SVG)', 'nesavu-weaves' ), 'image' ),
				'brand_monogram'       => array( __( 'Monogram shown when no emblem image is set', 'nesavu-weaves' ), 'text' ),
				'brand_drawer_tagline' => array( __( 'Mobile drawer tagline', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_topbar'     => array(
			__( 'Header – Announcement Bar', 'nesavu-weaves' ),
			array(
				'topbar_enable'     => array( __( 'Show announcement bar', 'nesavu-weaves' ), 'checkbox' ),
				'topbar_badge'      => array( __( 'Left badge text', 'nesavu-weaves' ), 'text' ),
				'topbar_messages'   => array( __( 'Rotating messages (one per line)', 'nesavu-weaves' ), 'textarea' ),
				'topbar_currency'   => array( __( 'Currency label (leave empty to hide)', 'nesavu-weaves' ), 'text' ),
				'topbar_link1_text' => array( __( 'Right link 1 – text', 'nesavu-weaves' ), 'text' ),
				'topbar_link1_url'  => array( __( 'Right link 1 – URL', 'nesavu-weaves' ), 'text' ),
				'topbar_link2_text' => array( __( 'Right link 2 – text', 'nesavu-weaves' ), 'text' ),
				'topbar_link2_url'  => array( __( 'Right link 2 – URL', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_header'     => array(
			__( 'Header – Layout & Search', 'nesavu-weaves' ),
			array(
				'header_sticky'        => array( __( 'Sticky slim header on scroll', 'nesavu-weaves' ), 'checkbox' ),
				'header_show_search'   => array( __( 'Show search icon', 'nesavu-weaves' ), 'checkbox' ),
				'header_show_account'  => array( __( 'Show account icon', 'nesavu-weaves' ), 'checkbox' ),
				'header_show_wishlist' => array( __( 'Show wishlist icon', 'nesavu-weaves' ), 'checkbox' ),
				'header_show_cart'     => array( __( 'Show cart icon', 'nesavu-weaves' ), 'checkbox' ),
				'mobile_bottom_nav'    => array( __( 'Mobile bottom navigation bar', 'nesavu-weaves' ), 'checkbox' ),
				'header_kolam'         => array( __( 'Temple / kolam divider under the mobile header', 'nesavu-weaves' ), 'checkbox' ),
				'mini_cart'            => array( __( 'Open the bag drawer (mini cart) instead of going to the cart page', 'nesavu-weaves' ), 'checkbox' ),
				'free_shipping_min'    => array( __( 'Free shipping from (₹) – drives the bag progress bar. Leave 0 to read it from WooCommerce → Shipping', 'nesavu-weaves' ), 'number' ),
				'whatsapp_float'       => array( __( 'Floating WhatsApp button (bottom-right)', 'nesavu-weaves' ), 'checkbox' ),
				'search_placeholder'   => array( __( 'Search placeholder', 'nesavu-weaves' ), 'text' ),
				'search_popular'       => array( __( 'Popular search chips (one per line)', 'nesavu-weaves' ), 'textarea' ),
				'search_suggest_title' => array( __( 'Suggested products title', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_trust'      => array(
			__( 'Trust Strip (4 items)', 'nesavu-weaves' ),
			array(
				'trust_1_icon'  => array( __( 'Item 1 icon', 'nesavu-weaves' ), 'select', $icons ),
				'trust_1_title' => array( __( 'Item 1 title', 'nesavu-weaves' ), 'text' ),
				'trust_1_text'  => array( __( 'Item 1 text', 'nesavu-weaves' ), 'textarea' ),
				'trust_1_short' => array( __( 'Item 1 short text (mobile)', 'nesavu-weaves' ), 'text' ),
				'trust_2_icon'  => array( __( 'Item 2 icon', 'nesavu-weaves' ), 'select', $icons ),
				'trust_2_title' => array( __( 'Item 2 title', 'nesavu-weaves' ), 'text' ),
				'trust_2_text'  => array( __( 'Item 2 text', 'nesavu-weaves' ), 'textarea' ),
				'trust_2_short' => array( __( 'Item 2 short text (mobile)', 'nesavu-weaves' ), 'text' ),
				'trust_3_icon'  => array( __( 'Item 3 icon', 'nesavu-weaves' ), 'select', $icons ),
				'trust_3_title' => array( __( 'Item 3 title', 'nesavu-weaves' ), 'text' ),
				'trust_3_text'  => array( __( 'Item 3 text', 'nesavu-weaves' ), 'textarea' ),
				'trust_3_short' => array( __( 'Item 3 short text (mobile)', 'nesavu-weaves' ), 'text' ),
				'trust_4_icon'  => array( __( 'Item 4 icon', 'nesavu-weaves' ), 'select', $icons ),
				'trust_4_title' => array( __( 'Item 4 title', 'nesavu-weaves' ), 'text' ),
				'trust_4_text'  => array( __( 'Item 4 text', 'nesavu-weaves' ), 'textarea' ),
				'trust_4_short' => array( __( 'Item 4 short text (mobile)', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_newsletter' => array(
			__( 'Footer – Newsletter', 'nesavu-weaves' ),
			array(
				'newsletter_enable'     => array( __( 'Show newsletter section', 'nesavu-weaves' ), 'checkbox' ),
				'newsletter_kicker'     => array( __( 'Small label above the title', 'nesavu-weaves' ), 'text' ),
				'newsletter_title'      => array( __( 'Title', 'nesavu-weaves' ), 'text' ),
				'newsletter_text'       => array( __( 'Text (desktop)', 'nesavu-weaves' ), 'textarea' ),
				'newsletter_note'       => array( __( 'Privacy note', 'nesavu-weaves' ), 'text' ),
				'newsletter_shortcode'  => array( __( 'Optional form shortcode (Mailchimp / MailPoet / CF7). Leave empty to use the built-in form – subscribers appear under Tools → Subscribers.', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_footer'     => array(
			__( 'Footer – Columns & Bottom Bar', 'nesavu-weaves' ),
			array(
				'footer_tagline'      => array( __( 'Italic tagline under the logo', 'nesavu-weaves' ), 'text' ),
				'footer_about'        => array( __( 'Brand description', 'nesavu-weaves' ), 'textarea' ),
				'footer_website'      => array( __( 'Website shown under the description (optional)', 'nesavu-weaves' ), 'text' ),
				'footer_addr_label'   => array( __( 'Contact column – address label', 'nesavu-weaves' ), 'text' ),
				'footer_hours_label'  => array( __( 'Contact column – timings label', 'nesavu-weaves' ), 'text' ),
				'footer_phone_label'  => array( __( 'Contact column – phone label', 'nesavu-weaves' ), 'text' ),
				'footer_col1_title'   => array( __( 'Column 1 title (menu: Footer – Column 1)', 'nesavu-weaves' ), 'text' ),
				'footer_col2_title'   => array( __( 'Column 2 title (menu: Footer – Column 2)', 'nesavu-weaves' ), 'text' ),
				'footer_col4_title'   => array( __( 'Contact column title', 'nesavu-weaves' ), 'text' ),
				'footer_copyright'    => array( __( 'Copyright ({year} = current year)', 'nesavu-weaves' ), 'text' ),
				'footer_payments'     => array( __( 'Show payment badges', 'nesavu-weaves' ), 'checkbox' ),
			),
		),
		'mh_contact'    => array(
			__( 'Contact, WhatsApp & Social', 'nesavu-weaves' ),
			array(
				'contact_address'  => array( __( 'Address', 'nesavu-weaves' ), 'textarea' ),
				'contact_phone'    => array( __( 'Phone', 'nesavu-weaves' ), 'text' ),
				'contact_phone2'   => array( __( 'Phone 2 / toll free', 'nesavu-weaves' ), 'text' ),
				'contact_email'    => array( __( 'Email', 'nesavu-weaves' ), 'text' ),
				'contact_hours'    => array( __( 'Store timings', 'nesavu-weaves' ), 'text' ),
				'whatsapp_number'  => array( __( 'WhatsApp number with country code (e.g. 919876543210)', 'nesavu-weaves' ), 'text' ),
				'whatsapp_label'   => array( __( 'WhatsApp button label', 'nesavu-weaves' ), 'text' ),
				'whatsapp_message' => array( __( 'WhatsApp pre-filled message', 'nesavu-weaves' ), 'text' ),
				'social_instagram' => array( __( 'Instagram URL', 'nesavu-weaves' ), 'url' ),
				'social_facebook'  => array( __( 'Facebook URL', 'nesavu-weaves' ), 'url' ),
				'social_youtube'   => array( __( 'YouTube URL', 'nesavu-weaves' ), 'url' ),
				'social_pinterest' => array( __( 'Pinterest URL', 'nesavu-weaves' ), 'url' ),
			),
		),
		'mh_shop'       => array(
			__( 'Shop & Category Pages', 'nesavu-weaves' ),
			array(
				'shop_banner_kicker'      => array( __( 'Shop banner badge', 'nesavu-weaves' ), 'text' ),
				'shop_banner_title'       => array( __( 'Shop banner title', 'nesavu-weaves' ), 'text' ),
				'shop_banner_text'        => array( __( 'Shop banner text', 'nesavu-weaves' ), 'textarea' ),
				'shop_banner_image'       => array( __( 'Shop banner background image (optional)', 'nesavu-weaves' ), 'image' ),
				'shop_usp_1'              => array( __( 'Banner point 1', 'nesavu-weaves' ), 'text' ),
				'shop_usp_2'              => array( __( 'Banner point 2', 'nesavu-weaves' ), 'text' ),
				'shop_usp_3'              => array( __( 'Banner point 3', 'nesavu-weaves' ), 'text' ),
				'shop_columns'            => array( __( 'Products per row (desktop)', 'nesavu-weaves' ), 'select', array( 3 => '3', 4 => '4' ) ),
				'shop_per_page'           => array( __( 'Products per page', 'nesavu-weaves' ), 'number' ),
				'subcat_tiles_kicker'     => array( __( 'Subcategory tiles – label', 'nesavu-weaves' ), 'text' ),
				'subcat_tiles_title'      => array( __( 'Subcategory tiles – title', 'nesavu-weaves' ), 'text' ),
				'shop_sidebar_note_title' => array( __( 'Sidebar note – title', 'nesavu-weaves' ), 'text' ),
				'shop_sidebar_note_text'  => array( __( 'Sidebar note – text', 'nesavu-weaves' ), 'textarea' ),
			),
		),
		'mh_product'    => array(
			__( 'Single Product Page', 'nesavu-weaves' ),
			array(
				'product_tax_note'    => array( __( 'Price note', 'nesavu-weaves' ), 'text' ),
				'product_buy_now'     => array( __( 'Show "Buy Now" button', 'nesavu-weaves' ), 'checkbox' ),
				'product_whatsapp'    => array( __( 'Show "Enquire on WhatsApp" link', 'nesavu-weaves' ), 'checkbox' ),
				'product_pincode'     => array( __( 'Show PIN code delivery checker', 'nesavu-weaves' ), 'checkbox' ),
				'pincode_title'       => array( __( 'PIN code box title', 'nesavu-weaves' ), 'text' ),
				'pincode_days'        => array( __( 'Estimated delivery days', 'nesavu-weaves' ), 'number' ),
				'pincode_message'     => array( __( 'PIN code success message ({date} = estimated date)', 'nesavu-weaves' ), 'text' ),
				'product_disclaimer'  => array( __( 'Photo disclaimer on every product (empty = hide)', 'nesavu-weaves' ), 'textarea' ),
				'product_craft_title' => array( __( 'Craft note title (under gallery)', 'nesavu-weaves' ), 'text' ),
				'product_craft_text'  => array( __( 'Craft note default text (each product can override)', 'nesavu-weaves' ), 'textarea' ),
				'product_tab_desc'    => array( __( 'Description tab label', 'nesavu-weaves' ), 'text' ),
				'product_tab_info'    => array( __( 'Additional information tab label', 'nesavu-weaves' ), 'text' ),
				'product_tab_reviews' => array( __( 'Reviews tab label', 'nesavu-weaves' ), 'text' ),
				'product_tab_care'      => array( __( 'Care tab label (empty = hide)', 'nesavu-weaves' ), 'text' ),
				'product_tab_care_text' => array( __( 'Care tab text (one tip per line)', 'nesavu-weaves' ), 'textarea' ),
				'product_tab_ship'      => array( __( 'Shipping tab label (empty = hide)', 'nesavu-weaves' ), 'text' ),
				'product_tab_ship_text' => array( __( 'Shipping tab text (one point per line)', 'nesavu-weaves' ), 'textarea' ),
				'related_kicker'      => array( __( 'Related products – label', 'nesavu-weaves' ), 'text' ),
				'related_title'       => array( __( 'Related products – title', 'nesavu-weaves' ), 'text' ),
				'related_text'        => array( __( 'Related products – text', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_cart'       => array(
			__( 'Cart, Checkout & Thank You', 'nesavu-weaves' ),
			array(
				'cart_kicker'         => array( __( 'Cart – label', 'nesavu-weaves' ), 'text' ),
				'cart_subtitle'       => array( __( 'Cart – subtitle', 'nesavu-weaves' ), 'text' ),
				'cart_note_title'     => array( __( 'Cart note – title', 'nesavu-weaves' ), 'text' ),
				'cart_note_text'      => array( __( 'Cart note – text', 'nesavu-weaves' ), 'textarea' ),
				'cart_cross_kicker'   => array( __( 'Cart suggestions – label', 'nesavu-weaves' ), 'text' ),
				'cart_cross_title'    => array( __( 'Cart suggestions – title', 'nesavu-weaves' ), 'text' ),
				'cart_cross_text'     => array( __( 'Cart suggestions – text', 'nesavu-weaves' ), 'text' ),
				'checkout_company'    => array( __( 'Checkout – show the optional "Company name" field', 'nesavu-weaves' ), 'checkbox' ),
				'checkout_kicker'     => array( __( 'Checkout – label', 'nesavu-weaves' ), 'text' ),
				'checkout_subtitle'   => array( __( 'Checkout – subtitle', 'nesavu-weaves' ), 'text' ),
				'checkout_note_title' => array( __( 'Checkout note – title', 'nesavu-weaves' ), 'text' ),
				'checkout_note_text'  => array( __( 'Checkout note – text', 'nesavu-weaves' ), 'textarea' ),
				'thankyou_note_title' => array( __( 'Thank you note – title', 'nesavu-weaves' ), 'text' ),
				'thankyou_note_text'  => array( __( 'Thank you note – text', 'nesavu-weaves' ), 'textarea' ),
			),
		),
		'mh_account'    => array(
			__( 'My Account', 'nesavu-weaves' ),
			array(
				'account_kicker'      => array( __( 'Account – label', 'nesavu-weaves' ), 'text' ),
				'account_title'       => array( __( 'Account – title', 'nesavu-weaves' ), 'text' ),
				'account_login_title' => array( __( 'Login page – title', 'nesavu-weaves' ), 'text' ),
				'account_login_text'  => array( __( 'Login page – text', 'nesavu-weaves' ), 'textarea' ),
				'account_perk_title'  => array( __( 'Login perks – title', 'nesavu-weaves' ), 'text' ),
				'account_perk_text'   => array( __( 'Login perks – text', 'nesavu-weaves' ), 'textarea' ),
				'account_login_image' => array( __( 'Login perks – image', 'nesavu-weaves' ), 'image' ),
				'account_login_badge' => array( __( 'Login perks – image label', 'nesavu-weaves' ), 'text' ),
				'account_login_quote'    => array( __( 'Login page – quote on the image', 'nesavu-weaves' ), 'textarea' ),
				'account_login_quote_by' => array( __( 'Login page – quote author / line', 'nesavu-weaves' ), 'text' ),
				'account_perks'       => array( __( 'Login perks (one per line: icon|title|text)', 'nesavu-weaves' ), 'textarea' ),
				'account_promo_title' => array( __( 'Dashboard offer banner – title (empty = hide)', 'nesavu-weaves' ), 'text' ),
				'account_promo_text'  => array( __( 'Dashboard offer banner – text', 'nesavu-weaves' ), 'text' ),
				'account_promo_code'  => array( __( 'Dashboard offer banner – coupon code (create it in Marketing → Coupons)', 'nesavu-weaves' ), 'text' ),
				'account_side_title'  => array( __( 'Sidebar card – title', 'nesavu-weaves' ), 'text' ),
				'account_side_text'   => array( __( 'Sidebar card – text', 'nesavu-weaves' ), 'textarea' ),
			),
		),
		'mh_intro'      => array(
			__( 'Home – Curtain Intro', 'nesavu-weaves' ),
			array(
				'intro_enable'      => array( __( 'Show the curtain intro on the home page', 'nesavu-weaves' ), 'checkbox' ),
				'intro_every_visit' => array( __( 'Show on every home page visit (unticked = once per browser session)', 'nesavu-weaves' ), 'checkbox' ),
				'intro_seconds'     => array( __( 'Open automatically after (seconds)', 'nesavu-weaves' ), 'number' ),
				'intro_badge'       => array( __( 'Badge text', 'nesavu-weaves' ), 'text' ),
				'intro_line1'       => array( __( 'Heading – line 1', 'nesavu-weaves' ), 'text' ),
				'intro_highlight'   => array( __( 'Heading – gold italic word (line 2)', 'nesavu-weaves' ), 'text' ),
				'intro_line2'       => array( __( 'Heading – rest of line 2', 'nesavu-weaves' ), 'text' ),
				'intro_text'        => array( __( 'Small text under the heading (empty = hide)', 'nesavu-weaves' ), 'text' ),
				'intro_button'      => array( __( 'Button text', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_cookies'    => array(
			__( 'Cookie Banner', 'nesavu-weaves' ),
			array(
				'cookie_banner'     => array( __( 'Show the cookie banner (Meta Pixel & GA4 wait for consent)', 'nesavu-weaves' ), 'checkbox' ),
				'cookie_title'      => array( __( 'Title (shown after the brand name)', 'nesavu-weaves' ), 'text' ),
				'cookie_text'       => array( __( 'Message', 'nesavu-weaves' ), 'textarea' ),
				'cookie_policy_url' => array( __( 'Cookie policy link (empty = your Privacy Policy page)', 'nesavu-weaves' ), 'text' ),
			),
		),
		'mh_404'        => array(
			__( '404 Page', 'nesavu-weaves' ),
			array(
				'404_kicker'    => array( __( 'Italic line', 'nesavu-weaves' ), 'text' ),
				'404_title'     => array( __( 'Title', 'nesavu-weaves' ), 'text' ),
				'404_text'      => array( __( 'Text', 'nesavu-weaves' ), 'textarea' ),
				'404_cta_title' => array( __( 'Help box title', 'nesavu-weaves' ), 'text' ),
				'404_cta_text'  => array( __( 'Help box text', 'nesavu-weaves' ), 'textarea' ),
			),
		),
	);
}

add_action( 'customize_register', 'mh_customize_register' );
/**
 * Register panel, sections and controls.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function mh_customize_register( $wp_customize ) {
	$defaults = mh_defaults();

	$wp_customize->add_panel(
		'mh_panel',
		array(
			'title'       => __( 'Theme Options', 'nesavu-weaves' ),
			'description' => __( 'Edit header, footer, shop, product, cart and account texts. Menus are under Customize → Menus.', 'nesavu-weaves' ),
			'priority'    => 30,
		)
	);

	$priority = 10;
	foreach ( mh_customizer_sections() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			array(
				'title'    => $section[0],
				'panel'    => 'mh_panel',
				'priority' => $priority,
			)
		);
		$priority += 10;

		foreach ( $section[1] as $key => $field ) {
			$type    = $field[1];
			$setting = 'mh_' . $key;
			$wp_customize->add_setting(
				$setting,
				array(
					'default'           => isset( $defaults[ $key ] ) ? $defaults[ $key ] : '',
					'sanitize_callback' => mh_customizer_sanitizer( $type ),
					'transport'         => 'refresh',
				)
			);

			if ( 'image' === $type ) {
				$wp_customize->add_control(
					new WP_Customize_Image_Control(
						$wp_customize,
						$setting,
						array(
							'label'   => $field[0],
							'section' => $section_id,
						)
					)
				);
				continue;
			}

			$args = array(
				'label'   => $field[0],
				'section' => $section_id,
				'type'    => $type,
			);
			if ( 'select' === $type && ! empty( $field[2] ) ) {
				$args['choices'] = $field[2];
			}
			$wp_customize->add_control( $setting, $args );
		}
	}
}

/**
 * Pick a sanitizer per control type.
 *
 * @param string $type Control type.
 * @return callable
 */
function mh_customizer_sanitizer( $type ) {
	switch ( $type ) {
		case 'checkbox':
			return function ( $value ) {
				return (bool) $value;
			};
		case 'number':
			return 'absint';
		case 'url':
		case 'image':
			return 'esc_url_raw';
		case 'textarea':
			return 'sanitize_textarea_field';
		case 'select':
			return 'sanitize_text_field';
		default:
			return 'sanitize_text_field';
	}
}
