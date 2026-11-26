<?php
/**
 * Final category tree for Nesavu Weaves (8 main collections, sub-categories with starting prices).
 *
 * Edit this file to rename a category, change a "from" price or add a sub-category,
 * then run Appearance → Update Categories again (it is safe to run many times).
 *
 * Keys of every entry:
 *  name        Category name shown on the website and in the menu.
 *  from        Starting price in rupees (optional). Shown as "From ₹850" on the sub-category tile.
 *              If a sub-category has real products, the lowest product price is used instead.
 *  image_from  Slug of an OLD category whose picture / banner is copied (only if this one has none yet).
 *  desc        Short description under the category title.
 *  kicker      Small gold badge on the parent category banner (parents only).
 *  in_menu     false = category exists in the shop but is NOT shown in the header menu (parents only).
 *  children    Sub-categories (parents only).
 *
 * Wording rules used here (keep them when you edit):
 *  - "Kanchipuram" is a protected place name, so names say "Kanchipuram Style".
 *  - No real people's names – "Celebrity Style" / "Actress Look" instead.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * The tree: parent slug => data.
 *
 * @return array
 */
function mh_catalog_tree() {
	return array(
		'soft-silk-cotton-sarees' => array(
			'name'       => 'Soft Silk Sarees',
			'image_from' => 'silk-sarees',
			'kicker'     => 'Soft Silk Collection • Direct from Elampillai',
			'desc'       => 'Light, easy-to-drape soft silk and silk cotton sarees with zari borders, direct from Elampillai, Salem. Quality checked before every dispatch.',
			'children'   => array(
				'kanchi-style-soft-silk'  => array( 'name' => 'Kanchipuram Style Soft Silk', 'from' => 850, 'image_from' => 'soft-silk', 'desc' => 'Soft silk sarees in the classic Kanchipuram style – contrast borders and rich zari.' ),
				'vairaosi-soft-silk'      => array( 'name' => 'Vairaosi Soft Silk', 'from' => 699, 'image_from' => 'soft-silk', 'desc' => 'Vairaosi-pattern soft silk sarees – lightweight, festive and budget friendly.' ),
				'kanchi-cotton'           => array( 'name' => 'Kanchi Cotton Sarees', 'from' => 1180, 'image_from' => 'handloom-cotton', 'desc' => 'Kanchi cotton sarees with traditional temple and contrast borders – crisp and comfortable.' ),
								'mangalyam-koravai-kottanji' => array( 'name' => 'Mangalyam Koravai Kottanji Soft Silk', 'from' => 1699, 'image_from' => 'soft-silk', 'desc' => 'Koravai-style kottanji soft silk sarees with a grand, auspicious look.' ),
				'banarasi-semi-katan-soft-silk' => array( 'name' => 'Banarasi Semi Katan Soft Silk Sarees', 'from' => 1100, 'desc' => 'Banarasi semi katan soft silk sarees with mango booti all over, soft zari border and a designer pallu.' ),
				'banarasi-semi-off-white-semi-silk' => array( 'name' => 'Banarasi Semi Off White Semi Silk Sarees', 'from' => 1200, 'desc' => 'Instagram-trending Banarasi semi silk sarees with full stone work, rich pallu and brocade blouse.' ),
				'banarasi-soft-silk'      => array( 'name' => 'Banarasi Soft Silk Sarees', 'from' => 1100, 'desc' => 'Banarasi soft silk sarees with a designer pallu and designer blouse.' ),
				'tana-fancy-semi-soft-silk' => array( 'name' => 'Tana Fancy Semi Soft Silk Sarees', 'from' => 1550, 'desc' => 'Trending Tana fancy semi soft silk sarees with avar putta, rich contrast pallu and running blouse.' ),
			),
		),
		'cotton-sarees'           => array(
			'name'       => 'Cotton Sarees',
			'image_from' => 'cotton-sarees',
			'kicker'     => 'Everyday Comfort • Cotton Collection',
			'desc'       => 'Soft, breathable cotton and silk-cotton blend sarees for work, poojas and everyday wear – easy to drape, easy to care for.',
			'children'   => array(
				'malmal-cotton-silk'      => array( 'name' => 'Malmal Cotton Silk Sarees', 'from' => 650, 'image_from' => 'daily-wear-cotton', 'desc' => 'Featherlight malmal cotton silk sarees – very soft on the skin.' ),
				'kalyani-cotton'          => array( 'name' => 'Kalyani Cotton Sarees', 'from' => 799, 'image_from' => 'office-wear-cotton', 'desc' => 'Kalyani cotton sarees in checks and plain colours with neat borders.' ),
				'banarasi-semi-cotton'    => array( 'name' => 'Banarasi Semi Cotton Sarees', 'from' => 1100, 'image_from' => 'silk-cotton', 'desc' => 'Banarasi-style semi cotton sarees with woven motifs and a soft finish.' ),
				'art-silk'                => array( 'name' => 'Art Silk Sarees', 'from' => 549, 'image_from' => 'semi-silk', 'desc' => 'Silky-finish art silk sarees at friendly prices – great for gifting and parties.' ),
				'silver-silk-cotton'      => array( 'name' => 'Silver Silk Cotton Sarees', 'from' => 849, 'image_from' => 'silk-cotton', 'desc' => 'Silk cotton sarees with silver zari borders for a cool, elegant look.' ),
				'khadi-mull-cotton'       => array( 'name' => 'Khadi Mull Cotton Sarees', 'from' => 599, 'desc' => 'Premium khadi mull pure cotton sarees with floral embroidery and tassel pallu – soft, light and breathable.' ),
				'linen-cotton-office-wear' => array( 'name' => 'Linen Cotton Office Wear Sarees', 'from' => 550, 'desc' => 'Pure linen cotton sarees with digital prints – comfortable for long office hours.' ),
			),
		),
		'kerala-sarees'           => array(
			'name'       => 'Kerala Sarees',
			'image_from' => 'kerala-sarees',
			'kicker'     => 'Off-White & Gold • Kasavu Style',
			'desc'       => 'Off-white and gold kasavu sarees and set mundu for Onam, Vishu, temple visits and auspicious days.',
			'children'   => array(
				'kasavu-sarees'           => array( 'name' => 'Kasavu Sarees', 'image_from' => 'kasavu-sarees', 'desc' => 'Cream and off-white Kerala sarees with golden kasavu borders.' ),
				'set-mundu'               => array( 'name' => 'Set Mundu', 'image_from' => 'set-mundu', 'desc' => 'Two-piece set mundu (mundum neriyathum) with matching kasavu borders.' ),
				'colour-border-kasavu'    => array( 'name' => 'Colour Kasavu Sarees', 'image_from' => 'colour-border-kasavu', 'desc' => 'Kasavu sarees with green, red, blue and maroon borders.' ),
				'tissue-kasavu'           => array( 'name' => 'Tissue Kasavu Sarees', 'image_from' => 'tissue-kasavu', 'desc' => 'Shimmering tissue kasavu sarees – light and festive.' ),
				'kerala-printed-cotton'   => array( 'name' => 'Kerala Printed Cotton Sarees', 'from' => 399, 'desc' => 'Printed pure cotton Kerala sarees – weightless, soft and perfect for summer.' ),
			),
		),
		'bridal-sarees'           => array(
			'name'       => 'Bridal Sarees',
			'image_from' => 'wedding-occasion',
			'kicker'     => 'Wedding Season • Bridal & Muhurtham',
			'desc'       => 'Grand silk and tissue sarees for the bride and the family – rich colours, heavy borders and show-stopping pallus.',
			'children'   => array(
				'samudrika-vastrakala'    => array( 'name' => 'Samudrika / Vastrakala Silk', 'from' => 1299, 'image_from' => 'bridal-silk', 'desc' => 'Samudrika and Vastrakala silk sarees for weddings and receptions.' ),
				'banarasi-semi-silk-cotton' => array( 'name' => 'Banarasi Semi Silk Cotton', 'from' => 1200, 'image_from' => 'muhurtham', 'desc' => 'Banarasi-style semi silk cotton sarees with woven zari work.' ),
				'grand-wedding-tissue-silk' => array( 'name' => 'Grand Wedding Tissue Silk', 'from' => 1550, 'image_from' => 'bridal-silk', 'desc' => 'Shimmering tissue silk sarees with grand borders – a modern bridal favourite.' ),
				'elite-silk'              => array( 'name' => 'Kanchipuram Style Elite Silk', 'from' => 1699, 'image_from' => 'bridal-silk', 'desc' => 'Elite silk sarees in the Kanchipuram style with heavy zari borders.' ),
				'bridal-vairaosi-soft-silk' => array( 'name' => 'Vairaosi Soft Silk (Wedding)', 'from' => 849, 'image_from' => 'muhurtham', 'desc' => 'Light Vairaosi soft silk sarees – comfortable for long wedding days.' ),
				'elite-korvai-bridal-light-weight' => array( 'name' => 'Elite Korvai Bridal Light Weight Silk', 'from' => 699, 'desc' => 'Elite korvai bridal light weight silk sarees with a real 3D embossed body and rose gold zari.' ),
				'pallaku-soft-silk'       => array( 'name' => 'Pallaku Design Soft Silk Sarees', 'from' => 1200, 'desc' => 'Luxury pallaku design bridal soft silk sarees with rich putta work and contrast pallu.' ),
			),
		),
		'occasion-sarees'         => array(
			'name'       => 'Occasional Sarees',
			'image_from' => 'festive-wear',
			'kicker'     => 'Party • Festive • Special Occasions',
			'desc'       => 'Elegant sarees for parties, family functions and celebrations, from vintage checks to luxury soft silk.',
			'children'   => array(
				'palum-pal-check'      => array( 'name' => 'Vintage Premium Palum Pal Check Saree', 'from' => 1550, 'image_from' => 'festive-wear', 'desc' => 'Premium palum pal check sarees with a timeless vintage look.' ),
				'party-wear-semi-silk' => array( 'name' => 'Party Wear Semi-Kanchipuram Silk Saree', 'from' => 699, 'image_from' => 'semi-silk', 'desc' => 'Semi-silk sarees with Kanchipuram-inspired styling for parties and functions.' ),
				'luxury-soft-silk'     => array( 'name' => 'Party Wear Luxury Soft Silk Saree', 'from' => 850, 'image_from' => 'soft-silk', 'desc' => 'Luxury-finish soft silk sarees for parties and family celebrations.' ),
				'karizma-3d-embossed'  => array( 'name' => 'Karizma 3D Embossed Sarees', 'from' => 549, 'desc' => 'Woven Karizma silk 3D embossed sarees with contrast pallu and copper / silver zari – lovely for gifting and functions.' ),
				'royal-premium-silk'   => array( 'name' => 'Royal Premium Silk Sarees', 'from' => 2200, 'desc' => 'Deepavali special new arrival – pure-silk-type Royal Premium Silk sarees with 30 denier zari, checked and line designs, contrast borders and rich pallus.' ),
				'vintage-kolam-soft-silk' => array( 'name' => 'Vintage Kolam Soft Silk Sarees', 'from' => 700, 'desc' => 'Vintage collection premium soft silk sarees with kolam design and a rich kolam pallu – soft and light weight.' ),
			),
		),
		'designer-sarees'         => array(
			'in_menu'    => false, // shop category only – not shown in the header menu
			'name'       => 'Designer Sarees',
			'image_from' => 'festive-wear',
			'kicker'     => 'Distinctive • Modern • Statement Styles',
			'desc'       => 'Statement sarees with celebrity-inspired styling, embossed textures and distinctive traditional details.',
			'children'   => array(
				'celebrity-style-silk' => array( 'name' => 'Celebrity-Inspired Silk Sarees', 'from' => 799, 'image_from' => 'festive-wear', 'desc' => 'Silk sarees inspired by glamorous celebrity looks.' ),
				'actress-look-silk'    => array( 'name' => 'Actress-Inspired Silk Sarees', 'from' => 1999, 'image_from' => 'festive-wear', 'desc' => 'Graceful silk sarees inspired by popular on-screen styles.' ),
				'kottanchi'            => array( 'name' => 'Kottanchi Sarees', 'from' => 870, 'image_from' => 'festive-wear', 'desc' => 'Traditional Kottanchi sarees for family functions and celebrations.' ),
			),
		),
		'handloom-soft-silk-sarees' => array(
			'in_menu'    => false, // shop category only – not shown in the header menu
			'name'       => 'Handloom Soft Silk Sarees',
			'image_from' => 'soft-silk',
			'kicker'     => 'Traditional Craft • Soft Silk',
			'desc'       => 'A dedicated collection of handloom soft silk styles, including Kanchipuram-inspired Vairaosi designs.',
			'children'   => array(
				'handloom-soft-silk' => array( 'name' => 'Handloom Soft Silk Saree', 'from' => 1050, 'image_from' => 'soft-silk', 'desc' => 'Soft silk sarees with a traditional handloom-inspired look.' ),
				'kanchipuram-handloom-vairaosi-soft-silk' => array( 'name' => 'Kanchipuram Handloom Vairaosi Soft Silk', 'from' => 849, 'image_from' => 'muhurtham', 'desc' => 'Kanchipuram-inspired Vairaosi soft silk styles for festive and wedding wear.' ),
			),
		),
		'mens-wear'               => array(
			'in_menu'    => false, // shop category only – not shown in the header menu
			'name'       => "Men's Veshti Shirt Combo",
			'image_from' => 'mens-wear',
			'kicker'     => 'Match the Family • Veshti & Shirt',
			'desc'       => 'Veshti and shirt combos for single, couple and family sets – match your saree for weddings and festivals.',
			'children'   => array(
				'combo-single'            => array( 'name' => 'Single Combo', 'image_from' => 'veshti-shirt-sets', 'desc' => 'One veshti and shirt set.' ),
				'combo-couple'            => array( 'name' => 'Couple Combo', 'image_from' => 'veshti-shirt-sets', 'desc' => 'Matching saree and veshti-shirt set for a couple.' ),
				'combo-couple-kids'       => array( 'name' => 'Couple with Kids Combo', 'image_from' => 'veshti-shirt-sets', 'desc' => 'Matching sets for the whole family – couple and kids.' ),
			),
		),
	);
}
