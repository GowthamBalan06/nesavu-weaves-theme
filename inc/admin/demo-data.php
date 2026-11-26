<?php
/**
 * Demo catalogue for Nesavu Weaves: categories, attributes and dummy products.
 *
 * All names, prices and texts are dummy content – replace them with your real
 * sarees (Products → All Products) before going live.
 *
 * @package Nesavu_Weaves
 */

defined( 'ABSPATH' ) || exit;

/**
 * Category tree (parent => children). Matches the PRODUCTS mega menu of the design.
 *
 * @return array
 */
function mh_demo_categories() {
	return array(
		'silk-sarees'      => array(
			'name'     => 'Silk Sarees',
			'image'    => 'n_cat_2',
			'banner'   => 'b_sarees',
			'desc'     => 'Soft silk, pure silk (pattu) and silk cotton sarees sourced directly from weaving units in Elampillai, near Salem. Light to drape, rich in zari and colour, and checked by us before every dispatch.',
			'seo'      => array(
				'h1'    => 'Elampillai *Silk Sarees*',
				'title' => 'Elampillai Silk Sarees – Soft Silk & Pattu | Nesavu Weaves',
				'desc'  => 'Buy Elampillai silk sarees online – soft silk, pure silk pattu and silk cotton with zari borders. Real photos, quality checked, delivered across India.',
				'text'  => '<h2>Buy Elampillai Silk Sarees Online</h2><p>Elampillai, a weaving town near Salem in Tamil Nadu, is known across South India for its silk sarees. Our silk collection brings you three kinds of Elampillai sarees in one place, each sourced directly from weaving units and checked by hand before it is packed.</p><ul><li><strong>Soft silk sarees</strong> – featherlight, easy to drape and finished with zari borders and buttas.</li><li><strong>Pure silk (pattu) sarees</strong> – fuller body, contrast borders and grand pallus for weddings.</li><li><strong>Silk cotton sarees</strong> – the sheen of silk with the comfort of cotton for office and festivals.</li></ul><h2>How to Choose the Right Silk Saree</h2><p>Pick soft silk if you want a light saree you can wear comfortably for long hours. Choose pure silk pattu for the muhurtham, receptions and bridal functions. Silk cotton is best for poojas, office days and family visits. Fabric, zari type, length and blouse details are listed on every product, and you can ask us for extra photos or a video on WhatsApp.</p>',
			),
			'meta'     => array(
				'mh_kicker' => 'Direct from Elampillai • Silk Collection',
				'mh_badges' => "Sourced from Elampillai\nQuality Checked\nReal Product Photos",
				'mh_points' => "Fabric details on every product\nFair prices – no middlemen\nPan-India tracked delivery",
			),
			'children' => array(
				'soft-silk'       => array(
					'name'   => 'Soft Silk',
					'image'  => 'n_cat_1',
					'banner' => 'b_kanchipuram',
					'desc'   => 'Elampillai is best known for its soft silk sarees – featherlight, easy to drape and finished with rich zari borders and buttas. Perfect for weddings, functions and festive days.',
					'seo'    => array(
						'h1'    => 'Soft Silk Sarees',
						'title' => 'Elampillai Soft Silk Sarees Online | Nesavu Weaves',
						'desc'  => 'Shop Elampillai soft silk sarees online. Lightweight silk with zari borders and buttas for weddings and festivals. Blouse piece included, pan-India delivery.',
						'text'  => '<h2>Elampillai Soft Silk Sarees</h2><p>Soft silk is what Elampillai is famous for. These sarees are lighter and more fluid than traditional pattu, so they fall beautifully, hold pleats easily and stay comfortable through long weddings and functions. Most designs come with a broad or medium zari border, zari buttas across the body and a rich pallu.</p><h2>Why Choose a Soft Silk Saree?</h2><ul><li>Lightweight and easy to drape, even for first-time saree wearers.</li><li>Rich festive look at a more friendly price than heavy pattu.</li><li>Folds and stores easily – ideal for travel to weddings.</li><li>Wide choice of colours, from classic maroon and mayil green to pastels.</li></ul><p>Every soft silk saree is checked for weaving and colour defects before dispatch. For the first wash we recommend dry cleaning.</p>',
					),
					'meta'   => array(
						'mh_badges'     => "Lightweight Drape\nRich Zari Borders\nEasy to Maintain",
						'mh_points'     => "Sourced from Elampillai weaving units\nChecked before dispatch\nBlouse piece included",
						'mh_caption'    => 'Weaving Town: Elampillai, Salem',
						'mh_tile_badge' => 'Bestseller',
					),
				),
				'pure-silk-pattu' => array(
					'name'  => 'Pure Silk (Pattu)',
					'image' => 'n_cat_2',
					'desc'  => 'Traditional pattu sarees with a heavier body, contrast borders and grand pallus for weddings, muhurtham and family celebrations.',
					'seo'   => array(
						'h1'    => 'Pure Silk (Pattu) Sarees',
						'title' => 'Pure Silk Pattu Sarees Online for Weddings | Nesavu Weaves',
						'desc'  => 'Buy pure silk pattu sarees online with contrast borders, zari and grand pallus for muhurtham and receptions. Quality checked, delivered across India.',
						'text'  => '<h2>Pure Silk Pattu Sarees for Weddings &amp; Celebrations</h2><p>A pattu saree is the saree families choose for the biggest days. Our pure silk sarees have a fuller body and a firmer drape than soft silk, with contrast borders, zari work and grand pallus that photograph beautifully at the muhurtham, receptions and temple functions.</p><p>The zari type (tested zari or imitation zari) and the exact fabric are listed on every product, so you always know what you are buying. Need a matching colour for the family? Message us on WhatsApp and we will help.</p>',
					),
				),
				'silk-cotton'     => array(
					'name'  => 'Silk Cotton',
					'image' => 'n_cat_3',
					'desc'  => 'The sheen of silk with the comfort of cotton – breathable silk cotton sarees for festivals, office and long days.',
					'seo'   => array(
						'h1'    => 'Silk Cotton Sarees',
						'title' => 'Silk Cotton Sarees Online – Office & Festive | Nesavu Weaves',
						'desc'  => 'Shop Elampillai silk cotton sarees online – breathable, lightweight and festive. Ideal for office, poojas and daily wear. Real photos, pan-India delivery.',
						'text'  => '<h2>Elampillai Silk Cotton Sarees</h2><p>Silk cotton sarees blend the soft sheen of silk with the breathability of cotton. They are light, comfortable in warm weather and still look festive, which is why they are a favourite for office, poojas, family visits and festivals.</p><ul><li>Breathable and comfortable for long days.</li><li>Neat zari or thread borders that look elegant without being heavy.</li><li>Easy to drape and easy to carry.</li></ul><p>For the first wash, dry clean or hand-wash gently in cold water and dry in the shade.</p>',
					),
				),
				'semi-silk'       => array(
					'name'  => 'Semi Silk',
					'image' => 'c_softsilk',
					'desc'  => 'Budget-friendly semi silk sarees with a silky finish and zari details – great for gifting and regular functions.',
					'seo'   => array(
						'h1'    => 'Semi Silk Sarees',
						'title' => 'Semi Silk Sarees Online – Party & Gifting | Nesavu Weaves',
						'desc'  => 'Buy semi silk sarees online with a silky finish and zari details. Budget-friendly party wear and gifting sarees, delivered across India.',
					),
				),
			),
		),
		'cotton-sarees'    => array(
			'name'     => 'Cotton Sarees',
			'image'    => 'n_cat_4',
			'desc'     => 'Comfortable cotton sarees for daily wear and office – soft on skin, easy to wash and available in fresh colours.',
			'seo'      => array(
				'h1'    => 'Cotton *Sarees*',
				'title' => 'Cotton Sarees Online – Daily & Office Wear | Nesavu Weaves',
				'desc'  => 'Shop cotton sarees online for daily and office wear. Soft, breathable and easy to wash, with traditional borders. Delivered across India from Salem.',
				'text'  => '<h2>Cotton Sarees for Daily &amp; Office Wear</h2><p>A good cotton saree is the most comfortable thing you can wear on a warm day. Our cotton sarees are soft on the skin, breathable and easy to care for, with neat traditional borders that look smart at work and at home.</p><ul><li><strong>Handloom cotton</strong> – textured cotton with classic borders.</li><li><strong>Daily wear cotton</strong> – light, easy-wash sarees for every day.</li><li><strong>Office wear cotton</strong> – crisp, elegant drapes for work.</li></ul><h2>Caring for Cotton Sarees</h2><p>Hand-wash separately in cold water with a mild detergent for the first few washes, as some colour may bleed. Dry in the shade, then starch and iron for a crisp finish.</p>',
			),
			'meta'     => array( 'mh_kicker' => 'Everyday Comfort • Cotton Collection' ),
			'children' => array(
				'handloom-cotton'    => array( 'name' => 'Handloom Cotton', 'image' => 'n_cat_4', 'desc' => 'Textured handloom cotton sarees with traditional borders – breathable, comfortable and made to last.', 'seo' => array( 'h1' => 'Handloom Cotton Sarees', 'title' => 'Handloom Cotton Sarees Online | Nesavu Weaves', 'desc' => 'Buy handloom cotton sarees online – breathable, textured cotton with traditional borders for daily and office wear. Delivered across India.' ) ),
				'daily-wear-cotton'  => array( 'name' => 'Daily Wear Cotton', 'image' => 'c_cotton', 'desc' => 'Light, breathable cotton sarees that are easy to wash and comfortable to wear every day.', 'seo' => array( 'h1' => 'Daily Wear Cotton Sarees', 'title' => 'Daily Wear Cotton Sarees Online | Nesavu Weaves', 'desc' => 'Shop daily wear cotton sarees online – light, breathable and easy to wash, in fresh everyday colours. Delivered across India.' ) ),
				'office-wear-cotton' => array( 'name' => 'Office Wear Cotton', 'image' => 'c_chettinad', 'desc' => 'Neat, elegant cotton and silk cotton sarees that look smart at work and stay comfortable all day.', 'seo' => array( 'h1' => 'Office Wear Cotton Sarees', 'title' => 'Office Wear Sarees Online | Nesavu Weaves', 'desc' => 'Buy office wear sarees online – elegant cotton and silk cotton sarees that are comfortable all day. Delivered across India.' ) ),
			),
		),
		'kerala-sarees'    => array(
			'name'     => 'Kerala Sarees',
			'image'    => 'n_cat_5',
			'desc'     => 'Off-white and gold kasavu sarees and set mundu for Onam, Vishu, temple visits and auspicious days.',
			'seo'      => array(
				'h1'    => 'Kerala *Kasavu Sarees*',
				'title' => 'Kerala Kasavu Sarees & Set Mundu Online | Nesavu Weaves',
				'desc'  => 'Buy Kerala kasavu sarees and set mundu online – off-white and gold borders, tissue kasavu and colour border styles for Onam and Vishu. Pan-India delivery.',
				'text'  => '<h2>Kerala Kasavu Sarees Online</h2><p>The Kerala kasavu saree – a cream or off-white saree with a golden kasavu border – is one of India’s most loved traditional drapes. It is worn for Onam, Vishu, weddings, temple visits and every auspicious day in between.</p><ul><li><strong>Kasavu sarees</strong> – classic cream sarees with golden borders.</li><li><strong>Set mundu</strong> – the two-piece mundum neriyathum with matching borders.</li><li><strong>Tissue kasavu</strong> – a shimmering tissue finish for a festive look.</li><li><strong>Colour border kasavu</strong> – kasavu with green, red, blue or maroon borders.</li></ul><h2>Planning for Onam?</h2><p>Orders usually dispatch within 1–2 working days. To receive your kasavu saree in time for Onam or Vishu, order at least a week ahead and check delivery to your PIN code on the product page.</p>',
			),
			'meta'     => array( 'mh_kicker' => 'Off-White & Gold • Kasavu Style' ),
			'children' => array(
				'kasavu-sarees'        => array(
					'name'  => 'Kasavu Sarees',
					'image' => 'n_cat_5',
					'desc'  => 'Cream and off-white Kerala sarees with golden kasavu borders for Onam, Vishu and temple visits.',
					'seo'   => array(
						'h1'    => 'Kerala Kasavu Sarees',
						'title' => 'Kasavu Sarees Online – Kerala Onam Sarees | Nesavu Weaves',
						'desc'  => 'Shop Kerala kasavu sarees online – cream sarees with golden kasavu borders for Onam, Vishu and weddings. Delivered across India.',
						'text'  => '<h2>Traditional Kasavu Sarees for Onam &amp; Vishu</h2><p>A kasavu saree is simple, elegant and full of meaning. The cream body and golden border are the traditional dress of Kerala for festivals, weddings and temple visits. Pair it with a contrast blouse in green, red or maroon for a modern Onam look, or keep it classic with a matching gold blouse.</p>',
					),
				),
				'set-mundu'            => array(
					'name'  => 'Set Mundu',
					'image' => 'n_feature',
					'desc'  => 'Two-piece set mundu (mundum neriyathum) with matching kasavu borders – the classic Kerala drape.',
					'seo'   => array(
						'h1'    => 'Kerala Set Mundu',
						'title' => 'Set Mundu Online – Mundum Neriyathum | Nesavu Weaves',
						'desc'  => 'Buy Kerala set mundu (mundum neriyathum) online with golden kasavu borders. The classic two-piece drape for Onam and festivals.',
						'text'  => '<h2>What Is a Set Mundu?</h2><p>A set mundu, also called mundum neriyathum, is the oldest form of the Kerala saree. It comes in two pieces – the mundu worn as the lower garment and the neriyathu draped over the shoulder – both with matching kasavu borders. It is lighter than a full saree and a graceful choice for Onam and temple functions.</p>',
					),
				),
				'tissue-kasavu'        => array( 'name' => 'Tissue Kasavu', 'image' => 'n_cat_5', 'desc' => 'Shimmering tissue kasavu sarees with golden borders for a festive Kerala look.', 'seo' => array( 'h1' => 'Tissue Kasavu Sarees', 'title' => 'Tissue Kasavu Sarees Online | Nesavu Weaves', 'desc' => 'Buy tissue kasavu sarees online – shimmering off-white and gold Kerala sarees for Onam, weddings and festivals.' ) ),
				'colour-border-kasavu' => array( 'name' => 'Colour Border Kasavu', 'image' => 'n_cat_5', 'desc' => 'Kasavu sarees with green, red, blue and maroon borders – a fresh take on the Kerala classic.', 'seo' => array( 'h1' => 'Colour Border Kasavu Sarees', 'title' => 'Colour Border Kasavu Sarees Online | Nesavu Weaves', 'desc' => 'Shop Kerala kasavu sarees with coloured borders – green, red, blue and maroon on a cream body. Delivered across India.' ) ),
			),
		),
		'wedding-occasion' => array(
			'name'     => 'Wedding & Occasion',
			'image'    => 'n_cat_6',
			'banner'   => 'b_wedding',
			'desc'     => 'Bridal silks, muhurtham sarees and festive picks for the wedding season – rich colours, grand pallus and zari borders.',
			'seo'      => array(
				'h1'    => 'Wedding *Sarees*',
				'title' => 'Wedding Sarees Online – Bridal & Muhurtham | Nesavu Weaves',
				'desc'  => 'Shop wedding sarees online – bridal silk, muhurtham and festive sarees with rich zari and grand pallus. Gift-ready packing, delivery across India.',
				'text'  => '<h2>Wedding Sarees for the Bride &amp; the Family</h2><p>From the muhurtham to the reception, every wedding needs more than one saree. Our wedding collection brings together bridal silk sarees, red and maroon muhurtham sarees, festive silks for the family and gift-ready sarees for relatives – all in one place.</p><ul><li><strong>Bridal silk</strong> – rich silks with heavy zari pallus for the big day.</li><li><strong>Muhurtham sarees</strong> – auspicious red, maroon and off-white with gold.</li><li><strong>Festive wear</strong> – bright silks for the reception and functions.</li><li><strong>Gifting</strong> – sarees for mothers, sisters and relatives.</li></ul><h2>Buying for a Wedding?</h2><p>Message us on WhatsApp with your colours and dates. We can share extra photos or a video call, help match sarees for the family and suggest options within your budget.</p>',
			),
			'meta'     => array(
				'mh_kicker' => 'Wedding Season • Bridal & Muhurtham',
				'mh_badges' => "Bridal Colours\nGrand Pallus\nGift-Ready Packing",
			),
			'children' => array(
				'bridal-silk'  => array(
					'name'  => 'Bridal Silk',
					'image' => 'n_cat_6',
					'desc'  => 'Rich bridal silk sarees with heavy zari pallus and grand borders for the big day.',
					'seo'   => array(
						'h1'    => 'Bridal Silk Sarees',
						'title' => 'Bridal Silk Sarees Online | Nesavu Weaves',
						'desc'  => 'Buy bridal silk sarees online – rich silks with heavy zari pallus and grand borders for the wedding day. Video call available to see sarees.',
						'text'  => '<h2>Choosing Your Bridal Silk Saree</h2><p>A bridal saree should look grand in photos and still feel comfortable for hours of rituals. Look for a rich colour such as red, maroon or bottle green, a broad zari border and a heavy pallu. Soft silk is lighter for long ceremonies, while pure silk pattu gives a fuller, traditional look. We are happy to show any bridal saree on a WhatsApp video call before you order.</p>',
					),
				),
				'muhurtham'    => array( 'name' => 'Muhurtham', 'image' => 'c_muhurtham', 'desc' => 'Auspicious muhurtham sarees in red, maroon, off-white and gold for the wedding ceremony.', 'seo' => array( 'h1' => 'Muhurtham Sarees', 'title' => 'Muhurtham Sarees Online – Red & Maroon Silk | Nesavu Weaves', 'desc' => 'Shop muhurtham sarees online in auspicious red, maroon and off-white with gold zari – for the wedding ceremony. Delivered across India.' ) ),
				'festive-wear' => array( 'name' => 'Festive Wear', 'image' => 'n_cat_7', 'desc' => 'Bright silk and silk cotton sarees for Deepavali, Pongal, poojas and family functions.', 'seo' => array( 'h1' => 'Festive Sarees', 'title' => 'Festive Sarees Online – Deepavali & Pongal | Nesavu Weaves', 'desc' => 'Buy festive sarees online for Deepavali, Pongal and poojas – bright soft silk and silk cotton with zari. Delivered across India.' ) ),
				'gifting'      => array( 'name' => 'Gifting', 'image' => 'c_reception', 'desc' => 'Gift-ready sarees for mothers, sisters, relatives and friends – packed with care.', 'seo' => array( 'h1' => 'Sarees for Gifting', 'title' => 'Gift Sarees Online for Mother & Family | Nesavu Weaves', 'desc' => 'Shop sarees for gifting – soft silk and semi silk sarees for mothers, sisters and relatives, packed with care and delivered across India.' ) ),
			),
		),
		'mens-wear'        => array(
			'name'     => "Men's Wear",
			'image'    => 'n_cat_8',
			'desc'     => 'Silk veshtis, cotton dhotis and veshti-shirt sets to match the family for weddings and festivals.',
			'seo'      => array(
				'h1'    => "Men’s *Veshti & Dhoti*",
				'title' => 'Silk Veshti & Dhoti Online for Men | Nesavu Weaves',
				'desc'  => 'Buy silk veshtis, cotton dhotis and veshti-shirt sets online for weddings and festivals. Match the family with Nesavu Weaves. Delivered across India.',
				'text'  => '<h2>Veshti, Dhoti &amp; Shirt Sets for Men</h2><p>Complete the family look with a traditional veshti. Choose a silk veshti with a zari border for weddings and the muhurtham, a matching veshti-shirt set for receptions and functions, or a soft cotton dhoti for daily wear and poojas.</p>',
			),
			'meta'     => array( 'mh_kicker' => 'Groom & Festive Wear' ),
			'children' => array(
				'veshti-shirt-sets' => array( 'name' => 'Veshti & Shirt Sets', 'image' => 'n_cat_8', 'desc' => 'Matching veshti and shirt sets for weddings, receptions and festivals.', 'seo' => array( 'h1' => 'Veshti & Shirt Sets', 'title' => 'Veshti Shirt Sets Online for Men | Nesavu Weaves', 'desc' => 'Shop matching veshti and shirt sets online for weddings and festivals. Silk and cotton options, delivered across India.' ) ),
				'silk-veshti'       => array( 'name' => 'Silk Veshti', 'image' => 'c_mens', 'desc' => 'Silk veshtis with zari borders for the groom, weddings and festivals.', 'seo' => array( 'h1' => 'Silk Veshti', 'title' => 'Silk Veshti Online with Zari Border | Nesavu Weaves', 'desc' => 'Buy silk veshtis online with gold zari borders for the groom, weddings, poojas and festivals. Pair with a matching shirt. Delivered across India.' ) ),
				'cotton-dhoti'      => array( 'name' => 'Cotton Dhoti', 'image' => '', 'desc' => 'Soft, comfortable cotton dhotis for daily wear and poojas.', 'seo' => array( 'h1' => 'Cotton Dhoti', 'title' => 'Cotton Dhoti Online for Men | Nesavu Weaves', 'desc' => 'Shop soft cotton dhotis online for daily wear and poojas. Comfortable and easy to wash, delivered across India.' ) ),
			),
		),
	);
}

/**
 * Category slugs from the previous (Meenatchi) demo – removed on re-import when empty.
 *
 * @return array
 */
function mh_demo_legacy_categories() {
	return array( 'kanchipuram-silk', 'chettinad-cotton', 'handloom-sarees', 'festive-sarees', 'muhurtham-sarees', 'reception-sarees', 'wedding', 'mens', 'dhoti', 'traditional-shirts', 'sarees' );
}

/**
 * Attributes and their terms.
 *
 * @return array
 */
function mh_demo_attributes() {
	return array(
		'fabric'   => array( 'Fabric Type', array( 'Soft Silk', 'Pure Silk', 'Silk Cotton', 'Semi Silk', 'Cotton', 'Kasavu Cotton', 'Tissue' ) ),
		'colour'   => array( 'Colour Palette', array( 'Maroon', 'Red', 'Mayil Green', 'Bottle Green', 'Navy Blue', 'Pink', 'Mustard', 'Purple', 'Off-White', 'Gold', 'Black' ) ),
		'occasion' => array( 'Occasion', array( 'Wedding', 'Festive', 'Party Wear', 'Daily Wear', 'Office Wear', 'Gifting' ) ),
		'zari'     => array( 'Zari', array( 'Gold Zari', 'Silver Zari', 'Copper Zari', 'Thread Work' ) ),
		'weave'    => array( 'Border & Design', array( 'Big Border', 'Small Border', 'Contrast Border', 'Temple Border', 'Butta', 'Plain Body' ) ),
	);
}

/**
 * Demo products.
 *
 * Keys: name, cats, price, regular, stock (instock|outofstock|onbackorder), images, attrs, meta, featured, desc, short, custom.
 *
 * @return array
 */
function mh_demo_products() {
	$care = 'Dry clean recommended for the first wash. Store folded in a cotton cloth, away from direct sunlight and perfume.';

	return array(
		array(
			'name'     => 'Aadrika Crimson Soft Silk Saree with Gold Zari Border',
			'sample'     => 'p01',
			'slug'     => 'aadrika-crimson-soft-silk-saree',
			'cats'     => array( 'soft-silk', 'bridal-silk' ),
			'price'    => 4850,
			'regular'  => 5400,
			'images'   => array( 'n_cat_1', 'p_pdp_1', 'p_pdp_2', 'p_pdp_3', 'p_pdp_4' ),
			'variable' => array( 'colour' => array( 'Red', 'Maroon', 'Mayil Green', 'Navy Blue' ) ),
			'variation_samples' => array( 'Red' => 'p01', 'Maroon' => 'p05', 'Mayil Green' => 'p06', 'Navy Blue' => 'p07' ),
			'attrs'    => array(
				'fabric'   => array( 'Soft Silk' ),
				'occasion' => array( 'Wedding', 'Festive' ),
				'zari'     => array( 'Gold Zari' ),
				'weave'    => array( 'Big Border', 'Butta' ),
			),
			'custom'   => array(
				'Saree Length'  => '5.5 metres (without blouse)',
				'Blouse Piece'  => 'Included – 0.8 metre, running blouse',
				'Sourced From'  => 'Elampillai, Salem, Tamil Nadu',
				'Care'          => $care,
			),
			'meta'     => array(
				'_mh_kicker'         => 'Soft Silk • Gold Zari',
				'_mh_subtitle'       => 'Lightweight drape | Big zari border',
				'_mh_badge'          => 'Bestseller',
				'_mh_badge_style'    => 'maroon',
				'_mh_edition'        => 'Elampillai Soft Silk Edit',
				'_mh_gallery_badges' => "Sourced from Elampillai\nQuality Checked",
				'_mh_craft_note'     => 'Sourced directly from a weaving unit in Elampillai, Salem • Checked for defects before dispatch.',
				'_mh_story_kicker'   => 'About This Saree',
				'_mh_story_title'    => 'A Light, Festive Drape in Crimson & Gold',
				'_mh_highlights'     => "texture|Featherlight Soft Silk|Easy to drape and comfortable to wear for long functions.\nworkspace_premium|Rich Zari Border|A broad zari border and buttas across the body for a festive look.",
			),
			'featured' => true,
			'short'    => 'A featherlight Elampillai soft silk saree in crimson with a broad gold zari border, zari buttas and a rich pallu. Blouse piece included.',
		),
		array(
			'name'     => 'Noorani Emerald Pure Silk Saree with Zari Border',
			'short'    => 'An emerald green pure silk pattu saree with a contrast gold zari border and a rich pallu – a festive choice for weddings and family celebrations.',
			'sample'     => 'p02',
			'cats'     => array( 'pure-silk-pattu', 'festive-wear' ),
			'price'    => 8900,
			'regular'  => 9800,
			'images'   => array( 'n_cat_7', 'p_mayilkan', 'p_mayilkan_2', 'p_mayilkan_3' ),
			'attrs'    => array( 'fabric' => array( 'Pure Silk' ), 'colour' => array( 'Mayil Green', 'Gold' ), 'occasion' => array( 'Festive', 'Wedding' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Contrast Border' ) ),
			'meta'     => array( '_mh_kicker' => 'Pure Silk (Pattu)', '_mh_subtitle' => 'Contrast border | Rich pallu', '_mh_badge' => 'New Arrival', '_mh_badge_style' => 'outline' ),
			'featured' => true,
		),
		array(
			'name'     => 'Vaikuntha Off-White Tissue Kasavu Saree',
			'short'    => 'A Kerala-style off-white tissue kasavu saree with a shimmering gold border – made for Onam, Vishu, temple visits and festive mornings.',
			'sample'     => 'p03',
			'cats'     => array( 'tissue-kasavu', 'kasavu-sarees' ),
			'price'    => 3650,
			'regular'  => 4200,
			'images'   => array( 'n_cat_5', 'n_feature' ),
			'attrs'    => array( 'fabric' => array( 'Tissue', 'Kasavu Cotton' ), 'colour' => array( 'Off-White', 'Gold' ), 'occasion' => array( 'Festive' ), 'zari' => array( 'Gold Zari' ) ),
			'meta'     => array( '_mh_kicker' => 'Kerala Kasavu Style', '_mh_subtitle' => 'Off-white & gold tissue', '_mh_badge' => 'Festive Pick', '_mh_badge_style' => 'maroon' ),
			'featured' => true,
		),
		array(
			'name'     => 'Gulbano Pastel Pink Soft Silk Saree',
			'short'    => 'A pastel pink soft silk saree with silver zari buttas – light, pretty and easy to drape for parties, engagements and gifting.',
			'sample'     => 'p04',
			'cats'     => array( 'soft-silk', 'festive-wear' ),
			'price'    => 3950,
			'regular'  => 4500,
			'images'   => array( 'n_cat_8', 'p_gulabi', 'p_gulabi_2', 'p_gulabi_3' ),
			'attrs'    => array( 'fabric' => array( 'Soft Silk' ), 'colour' => array( 'Pink', 'Gold' ), 'occasion' => array( 'Party Wear', 'Gifting' ), 'zari' => array( 'Silver Zari' ), 'weave' => array( 'Butta' ) ),
			'meta'     => array( '_mh_kicker' => 'Soft Silk • Pastel', '_mh_subtitle' => 'Silver zari buttas', '_mh_badge' => 'Bestseller', '_mh_badge_style' => 'gold' ),
			'featured' => true,
		),
		array(
			'name'    => 'Swarna Maroon Soft Silk Saree with Temple Border',
			'short'    => 'A maroon soft silk saree with a gold temple border – auspicious muhurtham colours in a lightweight drape that is comfortable for long ceremonies.',
			'sample'    => 'p05',
			'cats'    => array( 'soft-silk', 'muhurtham' ),
			'price'   => 5250,
			'regular' => 5900,
			'images'  => array( 'p_swarnachari', 'p_swarnachari_2', 'p_swarnachari_3' ),
			'attrs'   => array( 'fabric' => array( 'Soft Silk' ), 'colour' => array( 'Maroon', 'Gold' ), 'occasion' => array( 'Wedding' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Temple Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Soft Silk • Temple Border', '_mh_subtitle' => 'Muhurtham colours', '_mh_badge' => 'Wedding Pick', '_mh_badge_style' => 'maroon' ),
		),
		array(
			'name'    => 'Mayil Green Silk Cotton Saree',
			'short'    => 'A mayil (peacock) green silk cotton saree with a mustard copper-zari border – breathable and elegant for office days, poojas and festivals.',
			'sample'    => 'p06',
			'cats'    => array( 'silk-cotton' ),
			'price'   => 1890,
			'regular' => 2150,
			'images'  => array( 'n_cat_3', 'p_silkcotton' ),
			'attrs'   => array( 'fabric' => array( 'Silk Cotton' ), 'colour' => array( 'Mayil Green', 'Mustard' ), 'occasion' => array( 'Office Wear', 'Festive' ), 'zari' => array( 'Copper Zari' ), 'weave' => array( 'Small Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Silk Cotton • Breathable', '_mh_subtitle' => 'Copper zari border' ),
		),
		array(
			'name'    => 'Nila Navy Blue Pure Silk Saree',
			'short'    => 'A navy blue pure silk saree with gold zari buttas all over the body – a rich, classic pattu for receptions, weddings and evening functions.',
			'sample'    => 'p07',
			'cats'    => array( 'pure-silk-pattu' ),
			'price'   => 9450,
			'images'  => array( 'p_nilambari', 'p_nilambari_2', 'p_nilambari_3' ),
			'attrs'   => array( 'fabric' => array( 'Pure Silk' ), 'colour' => array( 'Navy Blue', 'Gold' ), 'occasion' => array( 'Party Wear', 'Wedding' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Butta' ) ),
			'meta'    => array( '_mh_kicker' => 'Pure Silk (Pattu)', '_mh_subtitle' => 'Zari butta body', '_mh_badge' => 'Limited Stock', '_mh_badge_style' => 'outline' ),
		),
		array(
			'name'    => 'Rukmini Gold Tissue Soft Silk Saree',
			'short'    => 'A gold tissue soft silk saree with a shimmering finish – a light yet glamorous drape for weddings, receptions and festive evenings.',
			'sample'    => 'p08',
			'cats'    => array( 'soft-silk', 'festive-wear' ),
			'price'   => 6200,
			'regular' => 6900,
			'images'  => array( 'p_rukmini', 'p_rukmini_2', 'p_rukmini_3' ),
			'attrs'   => array( 'fabric' => array( 'Soft Silk', 'Tissue' ), 'colour' => array( 'Gold' ), 'occasion' => array( 'Festive', 'Wedding' ), 'zari' => array( 'Gold Zari' ) ),
			'meta'    => array( '_mh_kicker' => 'Soft Silk • Tissue Finish', '_mh_subtitle' => 'Shimmering gold body', '_mh_badge' => 'Festive Pick', '_mh_badge_style' => 'gold' ),
		),
		array(
			'name'    => 'Meenu Lime Green Soft Silk Saree with Maroon Border',
			'short'    => 'A lime green soft silk saree with a contrast maroon border and gold zari – a bright, traditional pairing for festivals and functions.',
			'sample'    => 'p09',
			'cats'    => array( 'soft-silk' ),
			'price'   => 4350,
			'regular' => 4800,
			'images'  => array( 'p_meenakshi', 'p_meenakshi_2', 'p_meenakshi_3' ),
			'attrs'   => array( 'fabric' => array( 'Soft Silk' ), 'colour' => array( 'Mayil Green', 'Maroon' ), 'occasion' => array( 'Festive' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Contrast Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Soft Silk • Contrast Border', '_mh_subtitle' => 'Lime body, maroon border' ),
		),
		array(
			'name'    => 'Marigold Orange Pure Silk Saree with Copper Zari',
			'short'    => 'A marigold orange pure silk saree with antique copper zari – a vibrant, festive pattu for parties, receptions and gifting.',
			'sample'    => 'p10',
			'cats'    => array( 'pure-silk-pattu', 'gifting' ),
			'price'   => 7800,
			'regular' => 8600,
			'stock'   => 'onbackorder',
			'images'  => array( 'p_wine', 'p_wine_2' ),
			'attrs'   => array( 'fabric' => array( 'Pure Silk' ), 'colour' => array( 'Mustard' ), 'occasion' => array( 'Party Wear', 'Gifting' ), 'zari' => array( 'Copper Zari' ) ),
			'meta'    => array( '_mh_kicker' => 'Pure Silk • Copper Zari', '_mh_subtitle' => 'Antique-finish zari', '_mh_badge' => 'Pre-Order', '_mh_badge_style' => 'outline' ),
		),
		array(
			'name'     => 'Vaishnavi Off-White & Red Muhurtham Silk Saree',
			'short'    => 'An off-white pure silk saree with a broad red and gold border – the classic muhurtham combination for the wedding ceremony.',
			'sample'     => 'p11',
			'cats'     => array( 'muhurtham', 'pure-silk-pattu' ),
			'price'    => 11500,
			'images'   => array( 'p_vaishnavi', 'p_vaishnavi_2', 'p_vaishnavi_3' ),
			'attrs'    => array( 'fabric' => array( 'Pure Silk' ), 'colour' => array( 'Off-White', 'Red' ), 'occasion' => array( 'Wedding' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Big Border' ) ),
			'meta'     => array( '_mh_kicker' => 'Muhurtham • Pure Silk', '_mh_subtitle' => 'Off-white body, red border', '_mh_badge' => 'Bridal', '_mh_badge_style' => 'maroon' ),
			'featured' => true,
		),
		array(
			'name'    => 'Rani Pink & Royal Blue Bridal Silk Saree',
			'short'    => 'A rani pink and royal blue bridal silk saree with a heavy zari pallu and a grand temple border – made for the bride on her wedding day.',
			'sample'    => 'p12',
			'cats'    => array( 'bridal-silk' ),
			'price'   => 14900,
			'stock'   => 'outofstock',
			'images'  => array( 'p_vermilion', 'p_vermilion_2', 'p_vermilion_3' ),
			'attrs'   => array( 'fabric' => array( 'Pure Silk' ), 'colour' => array( 'Pink', 'Navy Blue' ), 'occasion' => array( 'Wedding' ), 'zari' => array( 'Gold Zari' ), 'weave' => array( 'Big Border', 'Temple Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Bridal • Heavy Zari Pallu', '_mh_subtitle' => 'Grand bridal pallu', '_mh_badge' => 'Bridal', '_mh_badge_style' => 'maroon', '_mh_oos_note' => 'Restocking soon – WhatsApp us' ),
		),
		array(
			'name'    => 'Mauve Semi Silk Party Wear Saree',
			'short'    => 'A mauve semi silk saree with fine zari buttas – a silky, budget-friendly party wear saree that also makes a lovely gift.',
			'sample'    => 'p13',
			'cats'    => array( 'semi-silk', 'gifting' ),
			'price'   => 1450,
			'regular' => 1750,
			'images'  => array( 'p_reception', 'p_reception_2', 'p_reception_3' ),
			'attrs'   => array( 'fabric' => array( 'Semi Silk' ), 'colour' => array( 'Purple' ), 'occasion' => array( 'Party Wear', 'Gifting' ), 'zari' => array( 'Silver Zari' ), 'weave' => array( 'Butta' ) ),
			'meta'    => array( '_mh_kicker' => 'Semi Silk • Party Wear', '_mh_subtitle' => 'Silver zari buttas', '_mh_badge' => 'Value Pick', '_mh_badge_style' => 'gold' ),
		),
		array(
			'name'    => 'Lavender Soft Silk Saree with Zari Butta',
			'short'    => 'A lavender soft silk saree with delicate zari buttas – featherlight and fluid, ideal for parties, engagements and gifting.',
			'sample'    => 'p14',
			'cats'    => array( 'soft-silk' ),
			'price'   => 3600,
			'images'  => array( 'p_softsilk' ),
			'attrs'   => array( 'fabric' => array( 'Soft Silk' ), 'colour' => array( 'Purple' ), 'occasion' => array( 'Party Wear', 'Gifting' ), 'weave' => array( 'Butta' ) ),
			'meta'    => array( '_mh_kicker' => 'Soft Silk • Featherlight', '_mh_subtitle' => 'Fluid drape | Zari butta' ),
		),
		array(
			'name'    => 'Cream & Pink Silk Cotton Saree',
			'short'    => 'A cream silk cotton saree with a pink zari border – breathable, office-ready and smart enough for festive days.',
			'sample'    => 'p15',
			'cats'    => array( 'silk-cotton', 'office-wear-cotton' ),
			'price'   => 1650,
			'images'  => array( 'p_ahalya', 'p_ahalya_2', 'p_ahalya_3' ),
			'attrs'   => array( 'fabric' => array( 'Silk Cotton' ), 'colour' => array( 'Off-White', 'Pink' ), 'occasion' => array( 'Office Wear', 'Daily Wear' ), 'weave' => array( 'Contrast Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Silk Cotton • Dual Tone', '_mh_subtitle' => 'Breathable, office-ready' ),
		),
		array(
			'name'    => 'Turquoise Handloom Cotton Saree',
			'short'    => 'A turquoise handloom cotton saree with a thread-work border – soft, breathable and easy to wash for daily and office wear.',
			'sample'    => 'p16',
			'cats'    => array( 'handloom-cotton', 'daily-wear-cotton' ),
			'price'   => 950,
			'regular' => 1150,
			'images'  => array( 'n_cat_4', 'p_cotton' ),
			'attrs'   => array( 'fabric' => array( 'Cotton' ), 'colour' => array( 'Navy Blue' ), 'occasion' => array( 'Daily Wear', 'Office Wear' ), 'zari' => array( 'Thread Work' ), 'weave' => array( 'Small Border' ) ),
			'meta'    => array( '_mh_kicker' => 'Cotton • Daily Wear', '_mh_subtitle' => 'Soft, easy-wash cotton' ),
		),
		array(
			'name'    => 'Ivory Kasavu Set Mundu',
			'short'    => 'An ivory Kerala set mundu (mundum neriyathum) with golden kasavu borders – the classic two-piece drape for Onam and temple visits.',
			'sample'    => 'p17',
			'cats'    => array( 'set-mundu', 'kerala-sarees' ),
			'price'   => 1850,
			'images'  => array( 'n_feature', 'p_madhubani', 'p_madhubani_2' ),
			'attrs'   => array( 'fabric' => array( 'Kasavu Cotton' ), 'colour' => array( 'Off-White', 'Gold' ), 'occasion' => array( 'Festive' ), 'zari' => array( 'Gold Zari' ) ),
			'meta'    => array( '_mh_kicker' => 'Kerala Style • Set Mundu', '_mh_subtitle' => 'Two-piece set' ),
		),
		array(
			'name'    => 'Silk Veshti & Shirt Set – Ivory Gold',
			'short'    => 'An ivory silk cotton veshti with a gold border and a matching shirt – a ready-to-wear set for weddings, receptions and festivals.',
			'sample'    => 'p18',
			'cats'    => array( 'veshti-shirt-sets' ),
			'price'   => 2450,
			'images'  => array( 'p_dhoti' ),
			'attrs'   => array( 'fabric' => array( 'Silk Cotton' ), 'colour' => array( 'Off-White', 'Gold' ), 'occasion' => array( 'Wedding', 'Festive' ) ),
			'meta'    => array( '_mh_kicker' => 'Men • Veshti Set', '_mh_subtitle' => 'Matching shirt included' ),
		),
		array(
			'name'    => 'Silk Veshti with 1" Zari Border',
			'short'    => 'An off-white silk cotton veshti with a 1-inch gold zari border – a neat traditional veshti for weddings, poojas and festivals.',
			'sample'    => 'p19',
			'cats'    => array( 'silk-veshti' ),
			'price'   => 1350,
			'images'  => array( 'p_dhoti' ),
			'attrs'   => array( 'fabric' => array( 'Silk Cotton' ), 'colour' => array( 'Off-White' ), 'occasion' => array( 'Festive' ), 'zari' => array( 'Gold Zari' ) ),
			'meta'    => array( '_mh_kicker' => 'Men • Silk Veshti', '_mh_subtitle' => '4 metre veshti' ),
		),
		array(
			'name'    => 'Cotton Dhoti – Daily Wear',
			'short'    => 'A soft off-white cotton dhoti for daily wear and poojas – comfortable, breathable and easy to wash.',
			'sample'    => 'p20',
			'cats'    => array( 'cotton-dhoti' ),
			'price'   => 550,
			'images'  => array(),
			'attrs'   => array( 'fabric' => array( 'Cotton' ), 'colour' => array( 'Off-White' ), 'occasion' => array( 'Daily Wear' ) ),
			'meta'    => array( '_mh_kicker' => 'Men • Cotton Dhoti', '_mh_subtitle' => 'Soft cotton' ),
		),
	);
}

/**
 * SEO-friendly long description for a demo product, built from its fabric, occasions and zari.
 *
 * Replace it with your own words for each real saree (Products → edit → Description).
 *
 * @param array $data Product data from mh_demo_products().
 * @return string HTML.
 */
function mh_demo_product_description( $data ) {
	$attrs   = isset( $data['attrs'] ) ? $data['attrs'] : array();
	$fabrics = isset( $attrs['fabric'] ) ? (array) $attrs['fabric'] : array();
	$cats    = isset( $data['cats'] ) ? (array) $data['cats'] : array();
	$is_mens = (bool) array_intersect( $cats, array( 'veshti-shirt-sets', 'silk-veshti', 'cotton-dhoti', 'mens-wear' ) );
	$is_ker  = (bool) array_intersect( $fabrics, array( 'Kasavu Cotton', 'Tissue' ) ) && ! in_array( 'Soft Silk', $fabrics, true );
	$item    = $is_mens ? 'veshti' : 'saree';

	$fabric_text = array(
		'Soft Silk'     => 'Elampillai soft silk is lighter and more fluid than traditional pattu. It drapes easily, holds pleats well and stays comfortable through long weddings and functions.',
		'Pure Silk'     => 'This pure silk (pattu) saree has a fuller body and a firmer drape, with a rich pallu that stands out at the muhurtham, receptions and family celebrations.',
		'Silk Cotton'   => $is_mens ? 'Silk cotton gives the veshti a soft sheen with the comfort of cotton, so it looks festive and stays comfortable all day.' : 'Silk cotton blends the soft sheen of silk with the breathability of cotton, so it is easy to wear through office days, poojas and festivals.',
		'Semi Silk'     => 'Semi silk gives you a silky look and zari detail at a friendly price – a smart choice for parties, regular functions and gifting.',
		'Cotton'        => $is_mens ? 'Soft, breathable cotton that is comfortable in warm weather and easy to wash at home.' : 'Soft, breathable cotton that is comfortable in warm weather and easy to care for – ideal for daily and office wear.',
		'Kasavu Cotton' => 'A classic Kerala-style cream drape with a golden kasavu border, traditionally worn for Onam, Vishu, weddings and temple visits.',
		'Tissue'        => 'The tissue finish adds a gentle shimmer to the drape, giving it a festive look that catches the light beautifully.',
	);
	$occasion_text = array(
		'Wedding'     => 'Weddings, the muhurtham and receptions',
		'Festive'     => $is_ker ? 'Onam, Vishu and temple visits' : 'Festivals such as Deepavali, Pongal and Onam',
		'Party Wear'  => 'Parties, engagements and evening functions',
		'Daily Wear'  => 'Everyday wear at home and outside',
		'Office Wear' => 'Office and long work days',
		'Gifting'     => 'Gifting to mothers, sisters and relatives',
	);

	$html = '<p>' . esc_html( isset( $data['short'] ) ? $data['short'] : $data['name'] ) . '</p>';

	$about = array();
	foreach ( $fabrics as $fabric ) {
		if ( isset( $fabric_text[ $fabric ] ) ) {
			$about[] = $fabric_text[ $fabric ];
		}
	}
	if ( $about ) {
		$heading = ( $is_mens || $is_ker ) ? 'About the Fabric' : 'About This ' . $fabrics[0] . ' Saree';
		$html   .= '<h2>' . esc_html( $heading ) . '</h2><p>' . esc_html( implode( ' ', $about ) ) . '</p>';
	}

	$occasions = array();
	foreach ( isset( $attrs['occasion'] ) ? (array) $attrs['occasion'] : array() as $occasion ) {
		if ( isset( $occasion_text[ $occasion ] ) ) {
			$occasions[] = '<li>' . esc_html( $occasion_text[ $occasion ] ) . '</li>';
		}
	}
	if ( $occasions ) {
		$html .= '<h2>Perfect For</h2><ul>' . implode( '', $occasions ) . '</ul>';
	}

	$notes = array();
	if ( $is_mens ) {
		$notes[] = 'Checked for weaving defects before it is packed.';
	} elseif ( $is_ker ) {
		$notes[] = 'Sourced from trusted Kerala suppliers and checked for weaving defects before dispatch.';
	} else {
		$notes[] = 'Sourced directly from a weaving unit in Elampillai, near Salem, and checked for weaving and colour defects before dispatch.';
	}
	if ( ! empty( $attrs['zari'] ) && ! in_array( 'Thread Work', (array) $attrs['zari'], true ) ) {
		$notes[] = 'Zari colour: ' . strtolower( str_replace( ' Zari', '', implode( ', ', (array) $attrs['zari'] ) ) ) . '. See our FAQ for how tested and imitation zari differ from pure gold zari.';
	}
	if ( ! empty( $data['custom']['Saree Length'] ) ) {
		$notes[] = 'Length: ' . $data['custom']['Saree Length'] . ( ! empty( $data['custom']['Blouse Piece'] ) ? '. Blouse piece: ' . $data['custom']['Blouse Piece'] : '' ) . '.';
	}
	$notes[] = 'Colours can look slightly different on different screens – message us on WhatsApp for extra photos or a short video of this ' . $item . '.';
	$html   .= '<h2>Good to Know</h2><ul><li>' . implode( '</li><li>', array_map( 'esc_html', $notes ) ) . '</li></ul>';

	return $html;
}
