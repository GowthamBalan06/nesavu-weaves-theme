# Nesavu Weaves – WooCommerce Theme

A saree-store theme for **Nesavu Weaves** (Elampillai sarees, online store, Salem), built from the Google Stitch design.
The header and footer are coded into the theme; you edit them from the Customizer and Menus.
The Home, Our Story, Contact and FAQ pages are built with **Elementor (Free)** using the theme's own "NW –" widgets.

Built in: full WooCommerce design (shop, filters, product page, cart, checkout, account, wishlist, order tracking),
**Razorpay** styling, **Shiprocket** with **Shadowfax** as preferred courier, **Meta Pixel + Conversions API**, **GA4**, **Google Ads**
purchase tracking and a **product catalog feed** for Meta / Google Merchant Center.

---

## 1. Install (localhost or live)

1. **Plugins → Add New** → install and activate:
   - **WooCommerce** (required)
   - **Elementor** (free – required for the designed Home / Our Story / Contact / FAQ pages)
2. **Appearance → Themes → Add New → Upload Theme** → choose `nesavu-weaves.zip` → **Install** → **Activate**.
   (Upload the zip itself – do not unzip it first. The zip is about 9 MB because it includes the sample saree photos;
   if WordPress says it "exceeds the maximum upload size", raise `upload_max_filesize` / `post_max_size` to 64M in your
   hosting PHP settings – or in XAMPP's `php.ini` – or upload the unzipped folder to `wp-content/themes/` by FTP/File Manager.)
3. **Settings → Permalinks** → choose **Post name** → **Save**.
4. **Appearance → Nesavu Setup** → click **Import demo content** (one click, no internet needed).
   It imports your bundled Nesavu photos, creates the **final categories with all sub-categories (each with its own photo)**,
   20 demo sarees with photos, the menus (header **Products mega menu with every sub-category**, Collections drop-down, footer links),
   all pages (Home, Our Story, Contact, FAQ), the 4 policy pages and the wishlist page, and sets the Home page as your front page.
   It also sets the site name to "Nesavu Weaves" if it still has a default name.
5. **WooCommerce → Settings → General**: set your store address, currency **Indian rupee (₹)**.
6. **Appearance → Customize → Theme Options → Contact, WhatsApp & Social**: replace the sample phone, email,
   WhatsApp number and Instagram / Facebook / YouTube links with your real ones.
7. **WooCommerce → Settings → Site visibility**: new WooCommerce stores start in **Coming soon** mode (visitors only see a
   holding page). Switch it to **Live** when you are ready – the Nesavu Setup page shows the current status.

The theme switches WooCommerce Cart and Checkout to the classic layout automatically (needed for this design).

### Re-importing on a site that had the old (Meenatchi Heritage) theme
Running **Import demo content** again is safe:
- The Home, Our Story, Contact and FAQ pages are **replaced** with the new Nesavu design.
- Old demo products and old demo categories (Kanchipuram, Chettinad …) are **removed**; your own products are never touched.
- Policy pages are replaced only if you never edited them. Old "Returns & Exchange" / "Refund Policy" demo pages are moved to Trash
  (only if unedited) – the new pages are **Return & Refund Policy, Shipping Policy, Privacy Policy, Terms & Conditions**.

### Sample content you must replace
- **Testimonials / reviews:** the theme ships with *no* fake reviews. The "NW – Testimonials" widget contains sample cards that say
  "Replace this…". Only publish genuine customer reviews (fake reviews break consumer law and Meta / Google ad rules).
- **Product photos and prices** of the 20 demo sarees. They use the Nesavu model photos so the shop looks finished from day one,
  but the saree names, colours and prices are demo values. Replace them with your real products in
  **Products → edit → Product image / Product gallery** (or delete the demo products and add yours – the product import CSV template is included).
- **Men's Veshti & Shirt combos** have no model photo yet (a fabric close-up is used). Add a men's photo under
  **Products → Categories → Men's Veshti Shirt Combo → Thumbnail**.
- **Story / founder quote** on Our Story, and the WhatsApp number everywhere (Customizer).

---

## 1b. Categories & sub-categories (v3.0)

The final categories and sub-categories live in `inc/admin/catalog-data.php` and are created by **Import demo content**.
Their photos are in `assets/images/nesavu-photos/cats/<slug>.jpg` (tiles) and `assets/images/nesavu-photos/banners/<slug>.jpg` (category banners).
To rename a category, change a "from" price or add a sub-category later: edit that file, then open **Appearance → Update Categories**
and press **Update categories & menu** (safe to run again; your own edited texts and pictures are kept).
Categories marked `in_menu => false` (Designer Sarees, Handloom Soft Silk, Men's Veshti Combo) are in the shop but not in the header menu.
"From ₹…" on each sub-category tile comes from **Products → Categories → (category) → Starting price**; once real products
are added the lowest product price is used automatically.

---

## 2. Edit the header & footer

| What | Where |
|---|---|
| Logo | Appearance → Customize → Site Identity → Logo (leave empty to use the text wordmark) |
| Wordmark, tagline, monogram | Customize → **Theme Options → Brand & Logo** |
| Top announcement bar | Customize → Theme Options → **Header – Announcement Bar** |
| Header search, sticky header, mobile bottom bar | Customize → Theme Options → **Header – Layout & Search** |
| Main menu + mega menu | Appearance → **Menus → "Primary"** |
| Footer columns | Appearance → Menus → **Footer – Shop Collections / Footer – Customer Care / Footer – Legal Links** |
| Footer text, copyright, payment badges | Customize → Theme Options → **Footer – Columns & Bottom Bar** |
| Phone, email, address, hours, WhatsApp, social links | Customize → Theme Options → **Contact, WhatsApp & Social** |
| Trust strip & newsletter (above footer) | Customize → Theme Options → **Trust Strip (4 items)** / **Footer – Newsletter** |
| Shop, product page, cart/checkout, account, 404 texts | Customize → Theme Options → (matching section) |
| Login page image + quote, dashboard promo banner | Customize → Theme Options → **My Account** |
| "Care" and "Shipping" tabs on product pages | Customize → Theme Options → **Single Product Page** |
| Show / hide the optional "Company name" checkout field (hidden by default) | Customize → Theme Options → **Cart, Checkout & Thank You** |

**Mega menu:** in Appearance → Menus, open a top-level item (e.g. "Products") and tick **Mega menu**.
Its sub-items become columns; tick **Show links as image tiles** on a column to show category pictures.
Each item also has: badge text (e.g. NEW), subtitle, icon and image fields.
(If you don't see the fields, open **Screen Options** at the top of the Menus page.)

---

## 3. Edit pages with Elementor

Open **Pages → Home → Edit with Elementor**. Every section is one widget from the **"Nesavu Weaves"** group
(search "NW" in the Elementor widget panel):

| Widget | Used on |
|---|---|
| NW – Home Hero, NW – Category Tiles, NW – Feature Banner | Home |
| NW – Product Showcase (tabs) | Home (featured / latest / sale / best sellers + category tabs) |
| NW – Heritage, NW – Lookbook, NW – Trust Row | Home |
| NW – Story Intro, NW – Story Chapters, NW – Quote Card, NW – Process Steps, NW – People / Artisans, NW – Values / Pillars, NW – CTA Banner | Our Story |
| NW – Contact Form + Details | Contact (form, phone/email card, "Ways to Order", support hours, social strip) |
| NW – FAQ (search + groups) | FAQ (search, quick chips, tabs, sidebar cards, bottom help banner; adds FAQ rich results for Google) |
| NW – Testimonials, NW – Concierge Banner, NW – Artisan Pledge, NW – Story Text + Images, NW – Page Hero, NW – Visit / Map, NW – Section Heading | extra – drag onto any page |

Tips:
- **Titles:** wrap words in `*stars*` for the italic accent, press Enter for a new line.
- **Links:** type `/page-slug/` (works on localhost and live) or a token: `{shop}` `{whatsapp}` `{phone}` `{email}` `{account}`
  `{instagram}` `{facebook}` `{youtube}`.
- **Images:** hero 900×1125, category tiles 900×1125 (portrait), wide banners 1600×900, squares 600×600.
- **Section Layout** (last panel in every widget): spacing, background and an anchor ID for `#links`.
- **Contact form** messages are emailed to the contact email (Customizer) and saved under **Enquiries** in the dashboard.
  Newsletter sign-ups are saved under **Subscribers** (export CSV from that screen).

**Policy pages** (Return & Refund, Shipping, Privacy, Terms) use the template *Policy Page*. Write them in the normal editor:
every **Heading 2** becomes a numbered section and appears in the Table of Contents. The tabs at the top come from
Appearance → Menus → **Policy Tabs**. Styled blocks (paste into a *Custom HTML* block):
- Note box: `<div class="mh-note"><p class="mh-note__title">Title</p><p>Text</p></div>`
- Steps: `<ol class="mh-steps"><li><strong>Step 1</strong><span>Text</span></li></ol>`
- Tick list: a normal List block with the extra CSS class `mh-checks` (Block → Advanced → Additional CSS class).

---

## 4. Products – extra fields

On each product (Product data → **Saree Details** tab) you can set: label line, subtitle, badges, spec rows
(fabric, zari, length, blouse piece …), out-of-stock note and the description story.
Colour swatches come from the **Colour Palette** attribute (set a colour per term in Products → Attributes → Configure terms).
Category headers (banner image, badge, chips) are edited in Products → Categories → edit a category.
Please describe fabric and zari honestly (e.g. "soft silk", "tested zari / imitation zari") – this is also what Meta and Google check.

---

## 5. Payments – Razorpay

The theme styles Razorpay's checkout option and its "Pay for order" page. You only add your keys.

1. **Appearance → Nesavu Setup → Payments & Shipping → Razorpay → Install** (or Plugins → Add New → "Razorpay for WooCommerce").
2. Razorpay Dashboard → **Account & Settings → API Keys** → generate **Test** keys first (`rzp_test_…`).
3. **WooCommerce → Settings → Payments → Razorpay → Manage**:
   - Enable ✔, Title: `UPI, Cards, NetBanking & Wallets`, Description: `Pay securely via Razorpay.`
   - Paste **Key ID** and **Key Secret** → Save.
   - Payment Action: **Authorize and Capture**.
4. Place a test order using Razorpay's test cards / UPI IDs (Razorpay docs → "Test card details").
5. Before going live: switch to **Live keys** (`rzp_live_…`). On a live HTTPS site the plugin sets up its webhook automatically
   (it cannot on localhost – that is normal).
6. Cash on Delivery (optional): WooCommerce → Settings → Payments → Cash on delivery → Enable.

On the checkout page, payment is shown as step **4 – Payment** in the left column (the design's layout); the WhatsApp
updates tick-box is saved on the order (shown in the order screen).

## 6. Shipping – Shiprocket + Shadowfax (built into the theme)

You ship with Shiprocket and choose **Shadowfax** inside it – the theme can now do that choice for you.
Settings: **WooCommerce → Shiprocket**.

**In your Shiprocket account (one time):**
1. Settings → **Pickup Addresses** → add your pickup address in Salem. Note its nickname (e.g. `Primary`).
2. Settings → **API → Configure → Create an API User** – use a *different* email from your main Shiprocket login.
3. Make sure **Shadowfax** is active for your account (Settings → Couriers / Courier Priority).
4. Keep some balance in the Shiprocket **wallet** – AWB assignment is charged from it.
5. (Live site) Settings → **API → Webhooks** → paste the **Webhook URL** and **Security token** shown on the theme's Shiprocket page,
   enable tracking updates.

**In WordPress → WooCommerce → Shiprocket:**
1. Tick Enable, paste the API user email + password, pickup nickname and pickup PIN code → **Save & test connection**.
2. **Courier (Shadowfax)** section:
   - *Preferred courier*: `Shadowfax` (you can list backups in order: `Shadowfax, Delhivery, Xpressbees`).
   - *If not available*: use Shiprocket's recommended courier, or do nothing (you assign manually).
   - Tick **Assign the courier + AWB automatically** and, if you like, **Also request pickup automatically**.
3. In **Features → Orders** tick **Push orders to Shiprocket automatically**.

What happens for each order once it becomes *Processing* (paid by Razorpay, or COD confirmed):
1. The order is created in Shiprocket.
2. The theme asks Shiprocket which couriers serve that PIN code and picks **Shadowfax** (its cheapest service; never a
   "reverse" service; for COD orders only services that accept COD).
3. The AWB is assigned, saved on the order and e-mailed to the customer with the tracking link.
4. Optional: pickup is requested.
Every step writes an order note, so you can see what happened. If Shadowfax doesn't serve the PIN code, the fallback runs
(or a note asks you to assign manually).

Manual buttons: Edit order → **Order actions** → *Send to Shiprocket* / *Assign courier & AWB (prefer Shadowfax)* /
*Request Shiprocket pickup* / *Refresh Shiprocket tracking*.

| Feature | Details |
|---|---|
| Product page PIN code check | Live serviceability, delivery date, courier name (shows Shadowfax when it serves the PIN), COD availability. Falls back to the Customizer estimate if Shiprocket is unreachable. |
| AWB & tracking | Saved on the order (side box "Shiprocket Shipment" – you can also type an AWB by hand). Customers see courier, AWB, expected date, scan history and a Track button in **My Account → Orders**; the thank-you page tracker moves Placed → Packed → Shipped → Delivered. |
| Webhook | Shiprocket pushes status changes; delivered orders are marked *Completed* automatically (optional). Needs the live HTTPS site. |
| Emails | Customer emails include the courier, AWB and tracking link once an AWB exists. |

**Two ways to connect – pick one for orders:**
- *Theme module only* (recommended – needed for automatic Shadowfax): keep "Push orders automatically" ON.
- *Shiprocket WooCommerce channel* (Shiprocket → Channels → Add → WooCommerce): Shiprocket imports orders itself –
  keep "Push orders automatically" **OFF** to avoid duplicates, and set Shadowfax as courier priority inside Shiprocket instead.
  Still fill in the API user so the PIN code check, tracking and webhook work.

Parcel size/weight: set each product's weight (Product data → Shipping); otherwise the default parcel (0.8 kg, 35×25×5 cm) is used.
Problems are logged in WooCommerce → Status → Logs (source `meenatchi-shiprocket`).
Note: Shiprocket rejects webhook URLs containing "shiprocket", "kartrocket", "sr" or "kr" – the theme's URL avoids these,
but if your **domain** contains them, contact Shiprocket support.

For developers: filters `mh_shiprocket_order_payload`, `mh_pincode_check`, `mh_order_timeline_step`;
functions `mh_sr_assign_awb( $order )`, `mh_sr_request_pickup( $order )`.

---

## 7. Meta Pixel, Conversions API, GA4 & Google Ads (built into the theme)

Settings: **WooCommerce → Pixel & Analytics**. Do **not** also install "Facebook for WooCommerce", PixelYourSite or another
GA4 e-commerce plugin – events would be counted twice.

**Meta (Facebook & Instagram ads)**
1. Meta **Events Manager → Connect data → Web → Meta Pixel** → create the pixel (dataset). Copy the **ID** → paste in *Pixel / Dataset ID*.
2. Same pixel → **Settings → Conversions API → Generate access token** → paste in *Conversions API access token*.
3. Events Manager → **Test events** → copy the test code (e.g. TEST12345) → paste in *Test event code* →
   **Save & send Meta test event**, browse your site in another tab and watch events arrive. **Clear the test code** afterwards.
4. Verify your domain (Business Settings → Brand safety → Domains) – needed for iOS conversions.

Events sent (browser + server, de-duplicated): PageView, ViewContent, Search, AddToCart, AddToWishlist, InitiateCheckout,
AddPaymentInfo, Purchase (with order value, product IDs and hashed customer email/phone/name/city/PIN for matching),
CompleteRegistration, Lead (newsletter), Contact (contact form).

**Catalog for Advantage+ catalog ads, Instagram Shopping and Google Shopping**
1. Meta **Commerce Manager → Create catalog → E-commerce**.
2. Catalog → **Data sources → Data feed → Scheduled feed** → paste the *Catalog feed URL* from the Pixel & Analytics page → **Daily**.
3. Catalog → **Settings → Event sources** → connect your pixel.
4. Ads Manager → **Sales** campaign → *Advantage+ catalog ads*. Use square/portrait photos (1080×1080 or 1080×1350).
   The same feed URL works in **Google Merchant Center**.

**Google Analytics 4 + Google Ads**
1. Google Analytics → **Admin → Data streams → Web** → copy the **Measurement ID** (G-…) → paste in *GA4 Measurement ID*.
2. Google Ads → Goals → Conversions → **Purchase** action → *Install the tag yourself* → copy the **AW-… ID** and the **label** → paste both.

**Privacy**: admins are not tracked by default. Tick *Show a cookie consent banner* to track only after the visitor accepts.
If you use a page-cache plugin, keep cart / checkout / my-account excluded from cache.

---

## 8. Changing the design code (developers)

The CSS is Tailwind, compiled to `assets/css/theme.css`. After editing any template classes:

```bash
cd wp-content/themes/nesavu-weaves
npm install
npm run build      # or: npm run watch
```

- Design tokens (colours, fonts, sizes): `tailwind.config.js`
- Custom components: `assets/css/src/main.css`
- `tools/postcss-elementor-img.js` makes image sizes/radius win over Elementor's `.elementor img` reset (keep it in `postcss.config.js`).
- WooCommerce templates: `woocommerce/` (overrides keep all WooCommerce hooks, so plugins keep working)
- Elementor widgets: `inc/elementor/widgets/` (fields) + `inc/elementor/views/` (markup)
- Icons: `mh_icon( 'name' )` – Google Material Symbols as inline SVG (`inc/icons-data.php`)
- Internal code prefix stays `mh_` (so saved settings carry over). The text domain is now `nesavu-weaves`; the REST route `/meenatchi/v1/courier-update` is kept so an existing Shiprocket webhook keeps working.
- Sample saree photos: `assets/images/demo-sarees/` (regenerate with `python3 tools/gen_sarees.py assets/images/demo-sarees`).

Fonts (Playfair Display, Plus Jakarta Sans) are bundled locally – no Google Fonts request.

---

## SEO – titles, descriptions and headings

- **Pages** (Home, Our Story, Contact, FAQ, Shop, policy pages): edit the page → box **"SEO – Title & Description"** below the editor.
  The demo import fills these for you. The Shop page's own content (Pages → Shop → normal editor) is shown as SEO text under the product grid.
- **Categories**: Products → Categories → edit → **SEO heading (H1)**, **SEO title**, **Meta description** and **SEO text below products**.
  The short *Description* stays at the top of the page; the longer SEO text appears below the products (first page only).
  Menu and tile names stay short ("Soft Silk") while the page heading carries the keyword ("Soft Silk Sarees").
- **Products**: the product title is the H1 and the **short description** is used as the meta description – write each one in your own words
  (colour, fabric, border, occasion). Use descriptive image file names and alt text, e.g. `maroon-soft-silk-saree-gold-zari-border.jpg`.
- **Using Rank Math or Yoast?** The theme's own SEO tags switch off automatically, and the import also copies the titles/descriptions into
  Rank Math (pages + categories) and Yoast (pages) when their fields are empty – nothing is lost.
- Re-running **Import demo content** never overwrites SEO fields you have edited.

---

## Changelog 3.3.1
- Gold Nesavu Weaves logo in the footer; header logo shown larger (62px desktop, 44px mobile).
- Nesavu Weaves site icon (browser tab / phone) built in – used automatically when no Site Icon is set in the Customizer.

## Changelog 3.3.0
- Return policy: no change-of-mind returns. Replacement or refund only for damaged or wrong sarees, reported within 48 hours with a continuous unboxing video. Return, Shipping and Terms pages, FAQ, trust badges, checkout and product page updated.
- Prepaid only: Cash on Delivery switched off and all COD wording removed.
- Own courier: order screen box "Courier & Tracking" (courier, tracking number, optional link, Shipped / Delivered). Choosing Shipped emails the customer the tracking details; Delivered completes the order.
- The new policy is applied automatically once after updating (also available as a button on Appearance -> Nesavu Setup).

## Changelog 3.2.0
- Karizma 3D Embossed Sarees moved under Occasional Sarees (run Appearance -> Update Categories once).
- Filters re-tested: 39 categories, 621 colour/fabric clicks, 0 mismatches; desktop filter URLs cleaned.
- Speed: first product cards load first, hover photos load only on mouse devices, lighter 400x500 card thumbnails (top crop), JPEG quality 74, emoji / global-styles / block CSS removed on shop pages. Mobile layout shift fixed (CLS 0.17 -> 0.001).
- Faces kept in view in every photo crop (Our Story collection cards, testimonials, banners).

## Changelog 3.1.2
- No more cut-off heads: all 49 category photos re-cropped from the originals with headroom; arch tiles and product cards show the top of the photo (CSS); new product thumbnails are cropped from the top.

## Changelog 3.1.1
- Shop filters on category pages show only the fabrics and colours that exist in that category, with that category's counts (no more "No sarees match" from options that are not in the category).

## Changelog 3.1.0
- Appearance → Nesavu Setup → **Reset home category tiles** saves the 8 collection cards (with photos) into the Home page, so each card and its photo can be changed in Elementor.

## Changelog 3.0.9
- New sub-category **Royal Premium Silk Sarees** (Occasional) + "Deepavali Special" in the Collections menu and as the first home tile.
- Home tiles: 8 fixed collections with rich photos (Deepavali, Soft Silk, Bridal, Occasional, Cotton, Kerala, Handloom, Men's);
  duplicate or broken tiles are rebuilt automatically (filter `mh_home_tiles_auto` to turn off).
- Trending products section shows only your saree collections and fills up with the newest sarees.
- Single Combo and Couple Combo have their own photos.

## Changelog 3.0.8
- Home category tiles: if a saved category was deleted / re-created, the tile finds it again by its title (correct link + photo instead of staying on the home page).

## Changelog 3.0.7
- Category tiles never show the empty placeholder: missing/broken category pictures fall back to the bundled category photo, then a product photo, then the parent's picture. Update Categories also refills broken pictures.

## Changelog 3.0.6
- Our Story page text (founder story, 3 chapters, quote, closing). Existing sites: Appearance → Nesavu Setup → **Apply Our Story text**.
- Photo disclaimer on every product page ("About the photos" + "Ask for a real photo" on WhatsApp).
  Edit or hide in Customize → Theme Options → Single Product Page → Photo disclaimer.

## Changelog 3.0.5
- Brand name is "Nesavu Weaves" everywhere (theme name, admin pages, templates).

## Changelog 3.0.4
- Cookie notice is a compact 2-line bar on phones; shorter default text.
- Category tiles: clean photo with the name and price below it (easier to read).
- Home intro curtain shows once per browser every 7 days (was every new visit); 3 seconds.
- "Woven in Elampillai" only on Elampillai soft-silk families (`mh_elampillai_categories` filter); other sarees say
  "Sourced from Trusted Weavers". Cotton / Kerala / Designer / Men's banners use neutral chips (run Update Categories once).

## Changelog 3.0.3
- 7 more sub-categories with photos: Banarasi Soft Silk, Tana Fancy Semi Soft Silk, Khadi Mull Cotton, Linen Cotton Office Wear,
  Kerala Printed Cotton, Elite Korvai Bridal Light Weight Silk, Pallaku Design Soft Silk. Model photos on most category tiles.
- Menus and category tiles hide sub-categories that have no products yet (once the shop has 30+ products).
  Change with the `mh_hide_empty_categories` filter.
- Appearance → Nesavu Setup → **Remove demo sarees** deletes the 20 demo products (your own products are never touched).
- Fixed: product-page lightbox image had an empty src (the browser loaded the page twice).
- Tested on WordPress 7.1 + WooCommerce 11.2 with 1,046 imported products.

## Changelog 3.0.2
- New sub-categories: **Banarasi Semi Katan Soft Silk Sarees** and **Banarasi Semi Off White Semi Silk Sarees** (Soft Silk), **Vintage Kolam Soft Silk Sarees** (Occasional).
- Real photos on the Art Silk, Karizma 3D Embossed and the 3 new sub-category tiles.
- A replaced bundled photo is now picked up again by Update Categories.
- Works with `nesavu-products-import.csv` (152 sarees) – see the import guide.

## Changelog 3.0.0
- **Merged theme**: v2.7 mega menu + final categories with the Nesavu photo set, in one theme.
- **Photos bundled in the theme** (hero desktop + mobile, category tiles, every sub-category, banners, story sections, 20 demo sarees) – no internet needed.
- **One-click import** creates the final categories and sub-categories with photos, demo sarees, the header mega menu, footer links and all pages. Safe to re-run.
- **Fixed** the home page "Occasional Sarees" tile that pointed to a category that did not exist.
- **Organization schema** reads the store address from WooCommerce settings (set the store city under WooCommerce → Settings → General).
- **SVG placeholders** for products / posts without a photo, a `.pot` translation template, and `theme.json` colour palette / layout widths.
- **Version sync**: `style.css`, `MH_VERSION` and `package.json` are all `3.0.0`.

## Changelog 2.3.0
- **SEO content rewrite** for every page: keyword-focused H1s and section headings (Home, Our Story, Contact, FAQ, Shop, categories),
  less repetition of "Elampillai", and new FAQ group "About Our Sarees" (Elampillai vs Kanchipuram, soft silk vs pattu, zari, kasavu) –
  these also appear in Google's FAQ rich results.
- **SEO titles + meta descriptions** for all pages and categories (new "SEO – Title & Description" box; new category SEO fields).
- **Category SEO text** under the product grid, and Shop page text from the Shop page content.
- **Product descriptions**: all 20 demo products have real short descriptions and structured long descriptions (fabric, occasions, good to know)
  instead of "dummy product" text. Re-importing refreshes old demo products that still have the dummy text (photos, prices and stock are kept).
- Customizer defaults reworded (top bar, search, shop banner, footer, related products).

## Changelog 2.2.0
- **Security:** contact form no longer allows line breaks in name / subject / email (email header injection fix).
- **Spam protection:** contact + newsletter forms are rate-limited to 5 submissions per visitor per hour (change with the `mh_form_rate_limit` filter), messages over 5000 characters or with more than 2 links are rejected, and the honeypot stays.
  For stronger protection add a free CAPTCHA plugin (e.g. Cloudflare Turnstile).
- **Page caching:** if a cached page carries an expired security token, the theme now fetches a fresh one and retries automatically (wishlist, search, cart, PIN check, contact, newsletter). Still, exclude **Cart, Checkout and My Account** from page caching.
- **SEO:** added meta description, Open Graph / Twitter tags and Organization + WebSite schema (`inc/seo.php`). They switch off automatically if Rank Math, Yoast, AIOSEO or SEOPress is active. WooCommerce already prints Product schema.
- Added the missing `assets/css/fonts.css` (editor fonts).
- Text domain renamed to `nesavu-weaves`.

## Supplier Import (built in from v3.4.0)

The "Nesavu Supplier Import" plugin is now part of the theme. With WooCommerce active, open
**Products → Supplier Import** (same screens, settings and data as the plugin).

- If you had the plugin installed: you can deactivate and delete it. Settings and products stay.
  While the plugin is still active, the theme's copy stays off so nothing runs twice.
- The WhatsApp Chrome extension is included: Products → Supplier Import → Settings →
  *Chrome extension connection* → **Download the Chrome extension**. Unzip, open
  `chrome://extensions`, turn on Developer mode, **Load unpacked**, pick the folder.
- Code: `inc/supplier-import/` (extension zip in `inc/supplier-import/extension/`).

## Showcase sections & WhatsApp to Order (v3.4.0)

New Elementor widgets (group "Nesavu Weaves"), also usable as shortcodes on any page:

- **NW – Try the Look** – `[nw_try_look]`. Five model photos in an arched line-up; tap/hover a look
  to bring it forward and get its "Shop this look" link. Swipe row on mobile.
- **NW – Feel the Drape** – `[nw_drape]`. Big photo + list of fabric points; tapping a point swaps
  the photo. Button goes to WhatsApp ("Ask for a real video").
- **NW – Bridal Collection** – `[nw_bridal]`. Maroon section with an arched bridal portrait, three
  small looks and a button to the Bridal category (`{cat:bridal-sarees}`).
  These three ship with model photos from the Nesavu Drive (assets/images/nesavu-photos/look/);
  choose your own in Elementor any time.

- **NW – One Weave, Many Colours** – `[nw_colour_story cat="12"]`. Big saree photo with colour dots;
  tapping a dot swaps the photo, colour name, price and links, and tints the section. It finds the
  design with the most colours by itself: Supplier Import names products "Design – Colour", so
  every colour of a design is grouped. Or list products: `[nw_colour_story ids="101,102,103"]`.
- **NW – Pick a Silk** – `[nw_silk_picker cats="12,15,18"]`. Bold colour cards per category with
  a swipeable row on mobile. Empty = your biggest categories. Card photo = category image, or the
  newest saree in it.
- **WhatsApp to Order** – a gold button under Add to cart on every product page. The message
  carries the saree name, price and link. Turn off in Customizer → Product page → WhatsApp.

Contact defaults: WhatsApp 916381776410, +91 63817 76410, nesavuweaves@gmail.com,
instagram.com/nesavuweaves, facebook.com/nesavuweaves. Demo values still saved in the
Customizer are replaced once; anything you typed yourself is kept.

Files: `inc/nw-sections.php`, `assets/css/nw-sections.css`, `assets/js/nw-sections.js`,
`inc/elementor/widgets/{colour-story,silk-picker}.php`, `inc/elementor/views/{colour-story,silk-picker}.php`.
