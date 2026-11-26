<?php
/**
 * FAQ: centred header with search + quick chips, group tabs, numbered accordions,
 * promise / help / tip sidebar and a "still have questions" banner.
 * Also prints FAQPage structured data for Google.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * FAQ widget.
 */
class MH_Widget_Faq extends MH_Widget {
	protected $view   = 'faq';
	protected $layout = array( 'py-10 md:py-14', '' );

	public function get_name() {
		return 'mh-faq';
	}

	public function get_title() {
		return __( 'NW – FAQ (search + groups)', 'nesavu-weaves' );
	}

	public function get_icon() {
		return 'eicon-accordion';
	}

	protected function mh_fields() {
		return array(
			__( 'Header', 'nesavu-weaves' )    => array(
				'show_header' => array( 'switch', __( 'Show header (title, search, chips)', 'nesavu-weaves' ), 'yes' ),
				'kicker'      => array( 'text', __( 'Pill label', 'nesavu-weaves' ), 'Help Centre · Nesavu Weaves' ),
				'title'       => array( 'textarea', __( 'Title (H1) – wrap words in *stars* for italic', 'nesavu-weaves' ), 'Frequently Asked *Questions*' ),
				'text'        => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Answers about Elampillai sarees, ordering online, delivery across India, payments, exchanges and saree care.' ),
				'placeholder' => array( 'text', __( 'Search placeholder', 'nesavu-weaves' ), 'Search by keyword (e.g. delivery, payment, damage, blouse)…' ),
				'chips_label' => array( 'text', __( 'Quick chips label', 'nesavu-weaves' ), 'Popular:' ),
				'chips'       => array( 'textarea', __( 'Quick search chips (one per line)', 'nesavu-weaves' ), "Soft silk\nDelivery time\nPayment\nDamaged saree\nZari\nBlouse piece" ),
				'all_label'   => array( 'text', __( '"All" tab label', 'nesavu-weaves' ), 'All Questions' ),
			),
			__( 'Groups', 'nesavu-weaves' )    => array(
				'groups' => array(
					'repeater',
					__( 'Question groups', 'nesavu-weaves' ),
					array(
						array( 'key' => 'sarees', 'icon' => 'checkroom', 'title' => 'About Our Sarees', 'text' => 'Elampillai, soft silk, pattu, zari and kasavu.' ),
						array( 'key' => 'orders', 'icon' => 'shopping_bag', 'title' => 'Orders & Products', 'text' => 'Choosing, ordering and what you receive.' ),
						array( 'key' => 'shipping', 'icon' => 'local_shipping', 'title' => 'Shipping & Delivery', 'text' => 'Dispatch, delivery times and tracking.' ),
						array( 'key' => 'payments', 'icon' => 'payments', 'title' => 'Payments', 'text' => 'Payment methods and security.' ),
						array( 'key' => 'returns', 'icon' => 'assignment_return', 'title' => 'Returns & Damage', 'text' => 'Damaged or wrong saree – what to do.' ),
						array( 'key' => 'care', 'icon' => 'spa', 'title' => 'Saree Care', 'text' => 'Washing, storing and keeping the zari bright.' ),
					),
					array(
						'fields' => array(
							'key'   => array( 'text', __( 'Group ID (no spaces, used by questions)', 'nesavu-weaves' ), 'group' ),
							'icon'  => array( 'icon', __( 'Icon', 'nesavu-weaves' ), 'help' ),
							'title' => array( 'text', __( 'Title', 'nesavu-weaves' ), __( 'Group', 'nesavu-weaves' ) ),
							'text'  => array( 'text', __( 'Short description', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
			__( 'Questions', 'nesavu-weaves' ) => array(
				'items' => array(
					'repeater',
					__( 'Questions', 'nesavu-weaves' ),
					mh_el_faq_defaults(),
					array(
						'title'  => 'q',
						'fields' => array(
							'group' => array( 'text', __( 'Group ID', 'nesavu-weaves' ), 'orders' ),
							'q'     => array( 'text', __( 'Question', 'nesavu-weaves' ), __( 'Question?', 'nesavu-weaves' ) ),
							'a'     => array( 'textarea', __( 'Answer (basic HTML allowed: <strong>, <a>, <em>, <ul>)', 'nesavu-weaves' ), '' ),
							'open'  => array( 'switch', __( 'Open by default', 'nesavu-weaves' ), '' ),
						),
					),
				),
			),
			__( 'Sidebar', 'nesavu-weaves' )   => array(
				'badge_title' => array( 'text', __( 'Promise card title', 'nesavu-weaves' ), 'The Nesavu Promise' ),
				'badge_text'  => array( 'textarea', __( 'Promise card text', 'nesavu-weaves' ), 'We check every saree by hand before it is packed, and we describe fabric and zari honestly on every product page.' ),
				'badge_list'  => array( 'textarea', __( 'Promise checklist (one per line)', 'nesavu-weaves' ), "Sourced directly from Elampillai\nQuality checked before dispatch\nDamage protection with unboxing video\nSecure, tracked delivery" ),
				'badge_link'  => array( 'text', __( 'Promise card link text', 'nesavu-weaves' ), 'Read Our Story' ),
				'badge_url'   => array( 'url', __( 'Promise card link', 'nesavu-weaves' ), '/our-story/' ),
				'help_title'  => array( 'text', __( 'Help card title', 'nesavu-weaves' ), 'Want to See a Saree Closer?' ),
				'help_text'   => array( 'textarea', __( 'Help card text', 'nesavu-weaves' ), 'Message us on WhatsApp and we will send extra photos or a short video of the saree you like.' ),
				'help_btn'    => array( 'text', __( 'Help card button', 'nesavu-weaves' ), 'Ask on WhatsApp' ),
				'help_link'   => array( 'url', __( 'Help card link', 'nesavu-weaves' ), '{whatsapp}' ),
				'tip_title'   => array( 'text', __( 'Tip card label', 'nesavu-weaves' ), 'Saree Care Tip' ),
				'tip_text'    => array( 'textarea', __( 'Tip card text', 'nesavu-weaves' ), 'Never spray perfume directly on the zari. Wrap silk sarees in a soft cotton cloth and refold them every few months.' ),
			),
			__( 'Bottom banner', 'nesavu-weaves' ) => array(
				'cta_kicker' => array( 'text', __( 'Label', 'nesavu-weaves' ), 'Customer Support' ),
				'cta_title'  => array( 'text', __( 'Title', 'nesavu-weaves' ), 'Still Have Questions? We Are Happy to Help.' ),
				'cta_text'   => array( 'textarea', __( 'Text', 'nesavu-weaves' ), 'Can’t find the answer you are looking for? Write to us or chat on WhatsApp about a saree, your order or delivery.' ),
				'cta_btn1'   => array( 'text', __( 'Button 1', 'nesavu-weaves' ), 'Contact Us' ),
				'cta_link1'  => array( 'url', __( 'Button 1 link', 'nesavu-weaves' ), '/contact/' ),
				'cta_btn2'   => array( 'text', __( 'Button 2 (WhatsApp)', 'nesavu-weaves' ), 'Chat on WhatsApp' ),
				'cta_note'   => array( 'text', __( 'Small note', 'nesavu-weaves' ), 'We usually reply within a few working hours.' ),
			),
		);
	}
}

/**
 * Default FAQ questions.
 *
 * @return array
 */
function mh_el_faq_defaults() {
	return array(
		array( 'group' => 'sarees', 'open' => 'yes', 'q' => 'What is an Elampillai saree?', 'a' => "Elampillai is a saree-weaving town near Salem, Tamil Nadu. It is best known for <strong>soft silk sarees</strong> – lightweight silk sarees with zari borders and buttas – and for <strong>silk cotton sarees</strong>.\n\nElampillai soft silk is lighter and easier to drape than heavy pattu and usually costs less, which makes it a popular choice for weddings, functions and gifting." ),
		array( 'group' => 'sarees', 'q' => 'What is the difference between soft silk and pure silk (pattu)?', 'a' => 'Soft silk sarees are lighter and more fluid, so they are comfortable for long functions. Pure silk (pattu) sarees have a heavier body, a firmer drape, contrast borders and grand pallus, and are usually chosen for the muhurtham and bridal events. The exact fabric is listed on every product page.' ),
		array( 'group' => 'sarees', 'q' => 'Are Elampillai sarees the same as Kanchipuram sarees?', 'a' => 'No. Kanchipuram is a different weaving town known for heavy pure silk pattu. Elampillai is known for soft silk and silk cotton sarees. We sell Elampillai and Kerala sarees and never label them as Kanchipuram.' ),
		array( 'group' => 'sarees', 'q' => 'Is the zari real gold?', 'a' => 'Most sarees in this price range use <strong>tested zari</strong> or <strong>imitation (art) zari</strong>, not pure gold zari. The zari type is written on every product page, so you know exactly what you are buying.' ),
		array( 'group' => 'sarees', 'q' => 'What is a Kerala kasavu saree and a set mundu?', 'a' => 'A kasavu saree is an off-white or cream saree with a golden kasavu border, traditionally worn in Kerala for Onam, Vishu, weddings and temple visits. A set mundu (mundum neriyathum) is the two-piece version – a lower cloth and an upper cloth with matching borders.' ),
		array( 'group' => 'orders', 'q' => 'Where do your sarees come from?', 'a' => "Our silk and silk cotton sarees are sourced directly from weaving units in <strong>Elampillai</strong>, near Salem, Tamil Nadu, and our kasavu sarees come from trusted Kerala suppliers. We are an online store – we pick each design, check it and ship it to you.\n\nEvery product page lists the fabric type, zari type and length so you know exactly what you are buying." ),
		array( 'group' => 'orders', 'q' => 'Will the colour look exactly like the photo?', 'a' => 'We photograph sarees in natural light and try to keep colours true. Screens differ slightly, so if colour matters for an occasion, message us on WhatsApp and we will send extra photos or a short video.' ),
		array( 'group' => 'orders', 'q' => 'Does the saree come with a blouse piece?', 'a' => 'Most of our sarees include an unstitched blouse piece. The product page says “With blouse piece” or “Without blouse piece” for each design.' ),
		array( 'group' => 'orders', 'q' => 'Can I order on WhatsApp or Instagram?', 'a' => 'Yes. Send us the saree photo or name on WhatsApp or Instagram. We will confirm availability, share a secure payment link and ship it the same way as a website order.' ),
		array( 'group' => 'shipping', 'q' => 'How long does delivery take?', 'a' => 'Orders are usually packed and dispatched within <strong>1–2 working days</strong>. After dispatch, delivery takes about 2–4 days to metro cities and 4–7 days to the rest of India.' ),
		array( 'group' => 'shipping', 'q' => 'Is shipping free?', 'a' => 'Shipping is free on orders above ₹2,999 within India. For smaller orders, the shipping charge is shown at checkout before you pay.' ),
		array( 'group' => 'shipping', 'q' => 'How do I track my order?', 'a' => 'Once your order is shipped, you will receive the tracking number by email/SMS. You can also open <strong>My Account → Orders</strong> and tap “Track” to follow your parcel.' ),
		array( 'group' => 'shipping', 'q' => 'Do you ship outside India?', 'a' => 'At the moment we ship only within India. For overseas orders, please message us and we will let you know if we can help.' ),
		array( 'group' => 'payments', 'q' => 'Which payment methods do you accept?', 'a' => 'UPI (GPay, PhonePe, Paytm), debit and credit cards, net banking and wallets through Razorpay. All orders are prepaid – cash on delivery is not available at the moment.' ),
		array( 'group' => 'payments', 'q' => 'Is online payment safe?', 'a' => 'Yes. Payments are handled by Razorpay, a PCI-DSS compliant payment gateway. We never see or store your card details.' ),
		array( 'group' => 'payments', 'q' => 'My money was debited but the order failed. What now?', 'a' => 'Failed payments are usually reversed automatically by your bank within 5–7 working days. If you see the debit, send us the payment reference on WhatsApp and we will check it for you.' ),
		array( 'group' => 'returns', 'q' => 'Can I return or exchange a saree?', 'a' => 'We do not accept returns or exchanges for change of mind or colour preference. Returns are accepted <strong>only if the saree reaches you damaged or is not the saree you ordered</strong> – see the next question. Full details are in our Return & Refund Policy.' ),
		array( 'group' => 'returns', 'q' => 'What if I receive a damaged or wrong saree?', 'a' => 'Message us within <strong>48 hours of delivery</strong> with photos and a <strong>continuous unboxing video</strong> (from the sealed parcel, without cuts or pauses). Once we verify it, we will send a replacement or give a full refund at no extra cost. Claims without an unboxing video cannot be accepted.' ),
		array( 'group' => 'returns', 'q' => 'When will I receive my refund?', 'a' => 'Once your damage or wrong-item claim is approved, refunds are processed within 5–7 working days to the original payment method.' ),
		array( 'group' => 'care', 'q' => 'How should I wash my silk saree?', 'a' => 'For silk and silk-cotton sarees we recommend dry cleaning for the first few washes. Avoid wringing and dry them in the shade.' ),
		array( 'group' => 'care', 'q' => 'How do I store my sarees?', 'a' => 'Store sarees folded in a cotton cloth, away from direct sunlight and moisture. Refold them every few months so the folds do not weaken the fabric or zari.' ),
		array( 'group' => 'care', 'q' => 'Can cotton sarees be washed at home?', 'a' => 'Yes. Hand-wash cotton sarees separately in cold water with mild detergent for the first wash, as some colour may bleed. Starch and iron for a crisp finish.' ),
	);
}
