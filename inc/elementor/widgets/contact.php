<?php
/**
 * Contact section: enquiry form + WhatsApp, phone/email and address cards.
 * Messages are emailed to the Contact email (Customizer) and saved under "Enquiries" in the dashboard.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contact widget.
 */
class MH_Widget_Contact extends MH_Widget {
	protected $view   = 'contact';
	protected $layout = array( 'py-12 md:py-16', 'bg-surface' );

	public function get_name() {
		return 'mh-contact';
	}

	public function get_title() {
		return __( 'NW – Contact Form + Details', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	protected function mh_fields() {
		return array(
			__( 'Header', 'nesavu-weaves' )          => array(
				'pill'      => array( 'text', __( 'Small pill', 'nesavu-weaves' ), 'Online Store • Salem, Tamil Nadu • Pan-India Delivery' ),
				'title'     => array( 'textarea', __( 'Title', 'nesavu-weaves' ), 'Contact Nesavu Weaves' ),
				'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Questions about a saree, your order or delivery? Call, email or chat with us on WhatsApp – we help customers across India choose the right silk, silk cotton or Kerala saree.' ),
			),
			__( 'Form', 'nesavu-weaves' )            => array(
				'form_kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'Write to Us' ),
				'form_title'  => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Send Us a Message' ),
				'form_note'   => array( 'text', __( 'Note next to title', 'nesavu-weaves' ), 'We reply within 1 working day' ),
				'subjects'    => array( 'textarea', __( 'Enquiry options (one per line)', 'nesavu-weaves' ), "Question About a Saree
Order Status & Delivery
Damaged or Wrong Saree
Bulk / Wedding Order
General Enquiry" ),
				'consent'     => array( 'textarea', __( 'Checkbox text (empty = hide)', 'nesavu-weaves' ), 'I would like to receive new arrivals and offers by email.' ),
				'button'      => array( 'text', __( 'Button text', 'nesavu-weaves' ), 'Send Message' ),
				'note'        => array( 'text', __( 'Note below button', 'nesavu-weaves' ), 'Your details are used only to reply to your message.' ),
			),
			__( 'Contact card', 'nesavu-weaves' )    => array(
				'desk_title' => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Talk to Us Directly' ),
				'desks'      => array(
					'repeater',
					__( 'Rows', 'nesavu-weaves' ),
					array(
						array( 'label' => 'Phone / WhatsApp', 'value' => '{phone}', 'note' => 'Call or message for orders and help' ),
						array( 'label' => 'Email', 'value' => '{email}', 'note' => 'Orders, delivery and general questions' ),
					),
					array(
						'title'  => 'label',
						'fields' => array(
							'label' => array( 'text', __( 'Label', 'nesavu-weaves' ), '' ),
							'value' => array( 'text', __( 'Phone or email ({phone} / {email} = Customizer values)', 'nesavu-weaves' ), '' ),
							'note'  => array( 'text', __( 'Note', 'nesavu-weaves' ), '' ),
						),
					),
				),
				'wa_btn'     => array( 'text', __( 'WhatsApp button text', 'nesavu-weaves' ), 'Chat With Us on WhatsApp' ),
				'wa_note'    => array( 'text', __( 'Under WhatsApp button', 'nesavu-weaves' ), 'Ask for more photos or a video of any saree' ),
			),
			__( 'Order online card', 'nesavu-weaves' ) => array(
				'shop_title' => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Ways to Order' ),
				'channels'   => array(
					'repeater',
					__( 'Channels', 'nesavu-weaves' ),
					array(
						array( 'badge' => 'Website', 'title' => 'Order Online, Anytime', 'text' => 'Pay securely with UPI, cards or net banking through Razorpay. Prepaid orders only.', 'link_text' => 'Shop Sarees', 'link' => '{shop}' ),
						array( 'badge' => 'WhatsApp & Instagram', 'title' => 'Order by Chat', 'text' => 'Send us the saree photo or name – we will share a secure payment link and ship it to you.', 'link_text' => 'Message Us', 'link' => '{whatsapp}' ),
					),
					array(
						'title'  => 'title',
						'fields' => array(
							'badge'     => array( 'text', __( 'Badge', 'nesavu-weaves' ), '' ),
							'title'     => array( 'text', __( 'Title', 'nesavu-weaves' ), '' ),
							'text'      => array( 'textarea', __( 'Text', 'nesavu-weaves' ), '' ),
							'link_text' => array( 'text', __( 'Link text', 'nesavu-weaves' ), '' ),
							'link'      => array( 'url', __( 'Link', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
			__( 'Hours card', 'nesavu-weaves' )      => array(
				'hours_title' => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Support Hours' ),
				'hours_rows'  => array( 'textarea', __( 'Rows: Day|Time (one per line)', 'nesavu-weaves' ), "Monday to Saturday|9:30 AM – 7:00 PM IST
Sunday|WhatsApp messages only" ),
				'hours_note'  => array( 'text', __( 'Note', 'nesavu-weaves' ), 'Orders placed on Sundays and holidays are dispatched on the next working day.' ),
			),
			__( 'Social strip', 'nesavu-weaves' )    => array(
				'social_kicker' => array( 'text', __( 'Small label', 'nesavu-weaves' ), 'New Arrivals Every Week' ),
				'social_title'  => array( 'text', __( 'Title (empty = hide strip)', 'nesavu-weaves' ), 'Follow Nesavu Weaves' ),
			),
		);
	}
}
