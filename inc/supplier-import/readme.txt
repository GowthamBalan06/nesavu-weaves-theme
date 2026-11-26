=== Nesavu Supplier Import ===

Turns a supplier's WhatsApp saree album into WooCommerce products.

INSTALL
Plugins → Add New → Upload Plugin → choose nesavu-supplier-import.zip → Install → Activate.

FIRST TIME
1. Products → Supplier Import → Settings: set your margin (₹ or %), rounding, badge.
2. Products → Supplier Import: click "Scan existing products" once, so sarees already on
   the website are recognised and skipped.

EVERY DAY (without the Chrome extension)
1. Products → Supplier Import.
2. Drop the WhatsApp photos (or a ZIP) in box 1, paste the supplier message in box 2.
3. Next → check the sarees: green "New" = will be created, grey = already on website.
   Two photos of the same saree? Click "Same saree as previous" on the second one.
4. Create products.

WHAT IT DOES
- Reads the reseller price from the message, adds your margin, rounds it (₹1,300 → ₹1,599).
- Removes the reseller price, shipping, phone numbers and emojis from what customers see.
- Guesses the colour from the photo and the category from the message (you can change both).
- Recognises a saree already on the website even if the photo was resized or re-sent;
  the same design in a NEW colour is treated as new.
- Saves the supplier name and supplier price on the product (only admins see it, also on orders).
