# Pokarumi storefront

Pokarumi (ポカルミ) is an independent distributor of Japanese and English trading card games, shipping sealed product and singles worldwide from Japan to card shops, online retailers, tournament organizers and distributors (pokarumi.com). This is its shop, in plain PHP. It needs no database and runs on any PHP 7.4+ host.

## Files

| Path | What it is |
|---|---|
| `index.php` | The shop customers see. |
| `admin.php` | Your backend: products, photos, prices, shipping, payments, settings, FAQ and orders. |
| `inc/` | Shared code and the starting data (`defaults.php`). Blocked from the web. |
| `data/` | Created automatically. Holds your edits (`store.php`), orders (`orders/`), the admin login (`auth.php`) and the last 30 versions of your data (`backups/`). Blocked from the web. |
| `assets/products/` | Product photos uploaded from the admin. Smaller copies for grids are kept in `thumbs/` and rebuilt automatically. |
| `assets/starter-photos/` | A photo for 278 of the products, named after the product ID. Content update 26 copies each one in as that product's first photo, once, and only if the product has no photo yet; from then on it's an ordinary photo you can replace, remove or add to in **Products**. |
| `assets/site/` | The link-preview image (`share-pokarumi.jpg`: the seal, the headline and the gold lattice, no photos) and the printable trading-card templates. Products get their photos from `assets/starter-photos/` and the admin, and show the lattice with ポカルミ when they have none. |
| `assets/qrcode.min.js` | Draws the Bitcoin QR code on the payment page (MIT-licensed qrcode-generator). |
| `assets/motion.js`, `assets/vendor/` | Page motion: smooth scrolling (Lenis), reveals as you scroll and the 3D tilt on the home page (GSAP and ScrollTrigger). Licences in `assets/vendor/LICENSES.txt`. Visitors who ask their device for less motion get none. |
| `assets/fonts/` | The fonts, served from the shop itself (SIL Open Font Licence, see `LICENSE.txt`): Shippori Mincho for headlines and product names, Zen Kaku Gothic New for text, IBM Plex Mono for prices and quantities, plus small Japanese files holding only the characters the site uses. |
| `inc/customs-data.php`, `inc/customs.php` | Import duty and VAT rules for 40 destinations, and the estimate checkout shows. Edited in **Shipping → Import duty & VAT**. |

You shouldn't need to edit any code. Day-to-day changes are made in `admin.php` and saved to `data/`, so uploading a newer version of the code never overwrites your products or orders.

## Logo

`assets/logo.svg` is the lockup (the seal and the POKARUMI wordmark) for light backgrounds, `assets/logo-white.svg` the same for dark ones, `assets/logo-mark.svg` the seal alone and `assets/wordmark.svg` the name alone. The seal is a hanko: a vermilion square with a knocked-out frame and P, echoing the lattice of a Japanese kura storehouse wall. It is always vermilion (#E5533D); never outline, rotate, shadow or recolour it. Below 160px wide use the seal alone. The browser icons are `favicon.ico`, `assets/favicon.svg` and `assets/apple-touch-icon.png`; `assets/logo-512.png` is the logo Google shows for the business, and `assets/site/share-pokarumi.jpg` is the picture shown when a page is shared.

## Install

`php tools/build-installer.php [admin-password] [admin-username]` builds two things in `dist/` (with a password, both include that admin sign-in; the username is `admin` unless you give one). Needs PHP 7.4 or newer (8.2 or 8.3 recommended).

**Easiest: the zip.** In your host's File Manager, open `public_html`, **Upload** `pokarumi-upload.zip`, right-click it and choose **Extract**, then delete the zip. If the host put a placeholder page there (`index.html`, `default.php`), delete it too. Then open `https://your-domain/admin.php`.

**Or one file:** upload `index.php` with File Manager's **Upload** button (FTP: *binary* mode) and open `https://your-domain/index.php` (with `/index.php`, in case the host's placeholder page would show first). It checks your hosting (PHP version and extensions, folder permissions), unpacks everything next to itself, keeps your host's own `.htaccess` rules, moves placeholder pages (`index.html`, `default.php`, …) aside, and becomes the shop's normal `index.php`. The site travels inside it as text with a fingerprint: if the file was damaged on the way (text-mode transfer, opened in an editor, cut off), it says so and changes nothing. Your data in `data/` is never overwritten, so uploading a newer one later updates the shop.

Uploading the files by hand instead:

1. Upload everything to your web space. Keep the folder structure.
2. Make sure PHP can write to `data/` and `assets/products/` (most hosts allow this by default; otherwise set them to 755 or 775).
3. Open `https://your-domain/admin.php` (or just `/admin`). If the installer was built with a sign-in, use that username and password, and change them under **Sign-in**. Otherwise, **straight away**, create your admin username and password there: the first person to open that page sets them.
4. In the admin:
   - **Settings**: your registered company name, full business address, emails and website address, and the company details for the Legal notice (Japanese name, corporate number, person responsible, Tokyo office). Then **Send a test email** (Settings, bottom) to your business address and to a personal one to check order emails arrive. If they don't, or land in spam, enter your mailbox's SMTP details under **Email**.
   - **Shipping**: your real shipping rates, the free-shipping amount and the Shipping & customs / Returns page text. The site ships with starting rates, and the dashboard warns you until you save this page.
   - **Payments**: check the Bitcoin address is yours (it's checked for typos before saving).
   - **Products**: add photos, check prices and add the rest of your range.

## How the shop works

- **Card language** is shown on every product (a badge on cards, the product details and a quick-answers box). It's automatic — English for Elite Trainer Boxes, Japanese for everything else — or set it per product in **Products → Card language**.
- **Prices** are set in USD per unit, with bulk tiers (e.g. 1+, 6+, 12+, 24+) in **Products**. Each tier is shown as a one-tap button on product cards and pages ("12+ $267 each −18%"): tapping it adds that quantity. The price updates live as the quantity changes, and the cart offers "Add 6 more → $X each" to reach the next tier. Other currencies are converted using the rates in **Settings**.
- **Minimum order value** (**Settings**, $100 by default) isn't advertised on the shop pages. Checkout only mentions it if an order's total falls below it, and the Legal notice lists it under limits on orders, as the law asks. Set it to 0 to turn it off.
- **Checkout** is one page in three steps: **Ship to** (country first, then name, email, phone for the courier and address), **Delivery** (Standard or Express, with the carrier, the time to that country and the price) and **Payment**. Company, apartment and notes are optional and folded away; the country is pre-selected from the visitor's browser, and the first available payment method is picked. The order summary updates as the country and delivery option change, including import duty and VAT (see below). Mistakes are shown next to each field and listed at the top. There is no terms tick-box: the button text says that placing the order accepts the terms and returns policy.
- **Wholesale pages**: Sealed cases (`/sealed-cases`), Minimum order quantities (`/minimum-order-quantities`), Request a quote (`/request-a-quote`), Join the B2B list (`/b2b-list`) and Track an order (`/track-order`). Quote requests and B2B sign-ups are emailed to your order address and listed under **Leads** in the admin (the B2B list downloads as CSV). Track an order finds an order by its reference and email; put the carrier's tracking number on the order in the admin and mark it Shipped, and the page shows the number with a button to that carrier's own tracking page (Japan Post, DHL or FedEx, worked out from the number or picked under **Carrier**; separate several parcels with commas). It shows the country the order ships to, never the name or address.
- **Shipping** is by weight, with two options at checkout: **Standard** (Japan Post EMS, usually 5–10 working days after dispatch) and **Express** (DHL or FedEx, usually 2–5 working days). The label, carrier and usual time of each are set in **Shipping**, and each country in **Shipping → Import duty & VAT** can have its own times (the United States and Canada, for example, are 4–8 working days by Standard). For each zone and option, the price is the per-order amount + the per-kg rate × the order weight (each product's weight × quantity). It is rounded up to a whole dollar unless you untick that in **Shipping**. Set per-kg to 0 for flat-rate shipping. Countries not in any zone use the "Rest of world" rates. The Shipping tab previews what US customers pay for typical orders.
- **No stock limits.** Customers can order any quantity (in the product's multiples, from its minimum). To stop orders for a product, set its status to **Sold out**, or tick **Hide from the shop**.
- **Orders** are saved in `data/orders/` and listed under **Orders** in the admin. Each one is also emailed to your order address and to the customer. Order statuses are: New → Payment details sent → Paid → Shipped (or Cancelled).
- **Free shipping**: orders whose goods total reaches the amount in **Shipping** ($2,000 by default) get free Standard shipping, and Express costs only the difference. It's shown in the cart, at checkout and on the Shipping & customs page. Set it to 0 to turn it off.
- **Payments**: the customer picks a method (each can be limited to certain countries). For ordinary methods you send them the details. **Bitcoin** is paid on the site — see below.
- **Shipping & customs and Returns pages** (`/shipping`, `/returns`): both come from the one policy text in **Shipping**. Sections headed *If something goes wrong*, *Returns*, *Refunds*, *Cancellations…* and *Authenticity…* show on Returns; everything else on Shipping & customs. The line `{rates}` is where the rate tables go, and questions under `## Questions` written as `### Question` are given to Google as FAQs. The old `/shipping-returns` address redirects.

## Import duty and VAT

Checkout estimates the import charges for the exact order before the customer pays: duty and VAT (or GST) at the destination's rates, on the goods and, where that country counts it, the shipping, with the thresholds below which nothing is charged. The customer pays them to the carrier on delivery, and the estimate is shown as "Import charges on delivery, estimated", not added to the total.

- **United States by Standard** (Japan Post EMS) with goods up to US$2,500: the US duty is prepaid. It is added to the order as its own line, included in the total, and the admin order page says to pay it to US customs before dispatch. A clearance fee can be added to it in **Shipping → Import duty & VAT** (US$0 at first: set it to what your carrier charges). By Express, or above US$2,500, the carrier collects it on delivery and checkout says so.
- **Every country with rules** has its own page, `/shipping/{country}` (for example `/shipping/germany`): delivery times and prices, the duty and VAT rules, a worked example on a real order, the sources and the date they were checked, and questions sent to Google as FAQs. Shipping & customs lists them under *Import duty and VAT by country*, and checkout links to the customer's country.
- **Countries without rules** get a plain line: duty and tax are set by their customs and collected by the carrier.
- Each order, its emails and the admin order page keep the estimate the customer saw.

Rates change. The starting rules were checked in November 2026 (each country shows its date); check them before relying on them, and update them in **Shipping → Import duty & VAT**. The UK sets VAT on parcels of £135 or less to be charged by the seller at the point of sale: checkout only tells UK customers this and doesn't charge it.

## Delivery guarantee and Legal notice

- **Delivery guarantee** (`/delivery-guarantee`, Admin → Pages): if a parcel is lost, damaged, short, wrong or not genuine, the customer chooses a replacement package at the shop's cost or a full refund, shipping included. It says what's covered, how to claim, the time limits and what isn't covered. It's linked from checkout, the home page, Shipping & customs, Returns and the footer.
- **Legal notice** (`/legal-notice`) and its Japanese version, **特定商取引法に基づく表記** (`/ja/legal-notice`): what Japan's Act on Specified Commercial Transactions asks an online seller to publish. It is built from **Settings** (company, corporate number, person responsible, addresses, email, hours, minimum order), the payment methods switched on in **Payments** and the delivery options in **Shipping**, so it changes with them. Change **Legal notice last updated** in Settings when you change it.
- **Company details** close the About, Contact, Terms, Privacy, Shipping, Returns, Delivery guarantee, Authenticity and country customs pages: the trading name, the corporate number with a link to the National Tax Agency's register, the registered office and the Tokyo office orders ship from. The footer carries the same line with links to both versions of the Legal notice.

These texts are drafts: check them against how you actually work.

## Product range (November 2026)

`inc/catalog.php` holds the 257 products added in November and December 2026 (December: Flowing Fists, MEGA x MEGA Parade, One Piece OP-20 and PRB-03 and Pokémon Day 2027 preorders; Paradox Rift; Sword & Shield English ETBs and booster boxes; Japanese Sword & Shield boxes; Mega Evolution booster bundles. Late December, content update 25: English One Piece DP-13, Heroines Gift Collection and Illustration Boxes Vol. 9 and 10; Japanese One Piece ST-37, ST-38, EB-06, OP-19, PEB-01, Premium Card Collection Vol. 2, Luffy & Bonney playmat set and 4th Anniversary Set; Flowing Fists sleeved packs, half display and blisters; Wonderful Waters mini tins and display; the Valentine's Box; and the Japanese ex★ series — Magma Heartbeat, Lightning Impact, Aurora Ripples, six Battle Start Decks — with the MEGA Attack Special Set): English Pokémon sealed product (30th Celebration, Delta Reign and the other Mega Evolution sets, Scarlet & Violet ETBs and Pokémon Center ETBs, booster boxes, bundles, UPCs, tins, blisters), Japanese booster boxes and English One Piece Card Game. Each has its own description, SEO title and description, bulk tiers (4+, 6+, 10+, 24+; 10+, 36+, 100+ for packs and blisters; 2+, 4+, 6+ for items over $300), weight and language. **Prices** come from `tools/pricing.py`: products still in print cost 70–90% of their US retail price (ETBs 70%, Pokémon Center ETBs 90%, UPCs 80%, the rest 75%; under Pokémon Center); everything else — out-of-print English, Japanese and early One Piece — sits 10% under a market reference; and every product is kept at least 2% under the cheapest competitor offer found (`COMP` in `tools/pricing.py`: wholesale shops, Japanese exporters and big retailers) at the same quantity (TCGplayer, SNKRDUNK or Japanese retail), marked verified or estimated. Bulk tiers give 5% off at 4+, 8% at 6+, 12% at 10+ and 15% at 24+ (on their own tier quantities for products sold in multiples); sealed cases cost less than the same contents bought loose at every case tier, and case pages show the price per unit (cases list their contents in `PACKS`; the 30th Celebration UPC case holds 2 Day and 2 Night). Every product stays on sale. Singles, accessories and anything without a market figure keep your price. The full list with sources is `dist/pokarumi-prices.csv` when you build. Check them in **Products**. Japanese One Piece items are separate products from the English editions and are listed under One Piece. Shops installed earlier receive any of these products they don't already have once, on the first page load (nothing you added or edited is changed). New set pages, the One Piece Card Game category and collection pages (Pokémon Center ETBs, UPCs, English and Japanese booster boxes, bundles, tins, Build & Battle Boxes, packs and blisters) come with them, and the home page features the new ranges. 278 products come with a photo (content update 26); 31 still need one: add or change photos in **Products** (the dashboard shows how many have none). `tools/catalog_gen.py` regenerates the file.

## Worldwide shipping

Checkout offers every country and territory (242, A–Z; Admin → Settings → Countries). North Korea is left out because of sanctions, as are uninhabited territories such as Antarctica. Countries without their own zone in **Shipping** use the **Rest of world** rates, and the site says "We ship worldwide" rather than giving a country count. Shipping & customs lists every country under "See all countries and territories". Content update 14 adds the full list to shops installed earlier, keeping any country names you changed.

## Menu

The top menu is organised by brand: **Shop all · Pokémon English · Pokémon Japanese · One Piece · Sets · Accessories · Preorders · Sealed cases · Wholesale**, with **Bulk quote** on the right. On screens 1024px and wider, the brand items open a panel of product types, series and popular sets, and **Sets** opens every set by series, English and Japanese. On phones and tablets the menu button (☰) opens the same menu as a panel from the side. "Pokémon English" and "Pokémon Japanese" open landing pages (`/shop?lang=english`, `/shop?lang=japanese`) with their own titles, intro text and one-tap picks for that brand's product types, and are in the sitemap. The home page's "Shop by brand" cards (six cards of the same size and the same white style, so no brand is favoured: three across on desktop, two on tablets, one per row on phones, each with a photo, the name, one line, the product count and "Shop") and the footer's Shop column follow the same order. Sets are in the menu, not on the home page.

## Customer reviews

Add the reviews customers send you in **Reviews**: their name as they agreed to have it shown, country, rating, an optional title, their words, the product (or the shop in general), the date and, optionally, their order reference (shown as "Verified order" when it matches an order). Reviews show on the home page ("What our customers say", the latest three), on the product they're about (with a star summary under the title), and on `/reviews`, linked from the footer. Untick **Show on the shop** to hide one. Product pages with reviews give Google the star rating for that product; shop-wide reviews are not marked up, because Google doesn't show stars for a business's reviews of itself. Only add real reviews.

## Design

**Layout (December 2026).** Pokarumi has a layout of its own, built as a storehouse:

- **Header:** the seal and wordmark sit in the middle. Search opens a full-width panel from the Search button, or by pressing `/`. Bulk quote, currency and Order are on the right, and the menu runs as a ribbon underneath.
- **Hero:** a centred serif headline over five products fanned out in 3D. The fan opens as you scroll and turns toward the pointer. A row of figures sits below it.
- **Home page, top to bottom:**
  - "Six shelves, one storehouse": a grid of six tiles in different sizes.
  - A carousel of new arrivals and preorders.
  - "The catalogue, by format": a numbered list. Pointing at a line shows its photo.
  - "Browse a shelf": tabs for English sealed, Japanese boxes, One Piece, and singles & slabs. All products are in the page, so search engines see every tab.
  - The 30th Celebration feature.
  - Reviews as quotations.
  - "Four promises on every order", numbered 一 to 四.
  - The ordering steps on a gold timeline.
  - Questions and guides.
- **Footer:** opens with POKARUMI in gold leaf and a band to join the restock list.
- **Shop:** a centred title, format tabs, and a **Refine** button that opens the filters as a side drawer at every screen size. Product cards show the full price ladder when you point at them.
- **Product page:** the photo stays in view while you scroll. About, Details, Shipping and Guides open and close in place.

The Pokarumi storefront is black, calm and square: a storehouse, not a hype shop. Pages are near-black (#0A0A0B) with raised panels (#141416) and warm off-white text (#F4F0E8). **Gold leaf** (#D4B36F) is the premium accent: eyebrow labels such as "JAPAN DIRECT · 日本直送", 1px rules, language tags and the active filter. **Seal vermilion** (#E5533D) is kept for the seal and the one main action on a page (Add to order, Search, Cart). Links and info notes are pale indigo (#8FB0D9); green only ever means in stock. Corners are square (at most 4px), and cards and rows are separated by hairlines rather than shadows. The one ornament is the namako-kabe lattice, a 45° grid of fine lines, behind the hero, in menu feature tiles and where a product has no photo yet.

Headlines and product names are set in Shippori Mincho, text in Zen Kaku Gothic New, and every price, quantity and count in IBM Plex Mono so price ladders line up. Product photos sit on a warm paper plate (#F1EDE5) inside the black cards, so photos with white backgrounds stay clean. The admin stays white.

The hero is a 3D scene: the gold lattice wall, the seal, the 30th Celebration Elite Trainer Box, a booster pack and a card with the box's bulk prices, each at its own depth. On a mouse or trackpad it turns a few degrees toward the pointer (`assets/motion.js`); brand cards, product-type cards and the 30th Celebration photo tilt the same way, and cards lift with a gold edge on hover. The hero pictures are `assets/site/pokemon-30th-celebration-*.webp`; if one is missing, the product photos are used instead. Phones, tablets and visitors who ask for less motion get the same page without tilt and motion. Product lists have a **Grid / Compact / List** switch, remembered in each visitor's browser. Settings › **Link-preview image** replaces `assets/site/share-pokarumi.jpg` for shared links.

## Shopping and content (content update 12)

- **Shop pages** have quick picks (Elite Trainer Boxes, booster boxes, collections, One Piece, Pokémon Center ETBs, UPCs, Japanese boxes, preorders, sealed cases), a **Newest first** sort, and filters that fold away on phones.
- **Product pages on phones** keep an "Add to order" bar at the bottom while the buy box is off screen. The header button shows **Cart**, the item count and the order total.
- **Content:** real intros on the English and Japanese set pages (with the matching English or Japanese set), questions and answers on the main category pages (sent to Google as FAQ data), and four buyer guides — Pokémon Center ETB vs regular ETB, what a UPC is, booster box vs ETB vs booster bundle, and One Piece booster boxes — linked from the categories, collections and home page. Existing shops get them once; text you've edited is kept.

## Bitcoin payments

Customers who choose Bitcoin are taken straight to their order's payment page. It shows the exact BTC amount (worked out from the US-dollar total at the live price, held for 60 minutes and then renewed if unpaid), a QR code for their wallet, your address and copy buttons. The same page link is in their order email.

The page watches the blockchain for the payment. When it appears, you and the customer each get a **receipt email** with a link to follow the transaction on mempool.space, and a second email when it **confirms**; the order is then marked **Paid**. If a customer pays a different amount (for example an exchange took its fee from it), they can paste their transaction ID on the page, and you can attach one yourself on the order in the admin. Payments that come up short are flagged, never marked Paid.

- Set the address, how long an amount is held and how many confirmations to wait for in **Payments**. Only your address is stored: never your wallet's keys or recovery words.
- The server needs to reach the public price and blockchain services (mempool.space, blockstream.info, Coinbase, Kraken). Every normal host allows this (PHP's cURL, or `allow_url_fopen`).
- Every order uses the same address, so anyone who looks it up on a block explorer can see the payments it has received.

## Live chat

The Tawk.to chat code is in **Settings → Live chat**. It loads after each page has finished loading, so it doesn't slow the shop down. To see visitors live and answer chats on your phone, install the Tawk.to app and sign in. To use a different chat service, paste its code instead; leave the box empty to turn chat off.

## Search engines (SEO)

- **Changing domain:** if you ever move this shop to a new domain of your own, keep a copy on the old one and set **Settings → This site has moved to** to the new address. Every old page then 301-redirects to the same page there, and in Search Console you can use *Change of address*.
- **Clean addresses:** most hosts (Apache or LiteSpeed) support addresses like `/products/151-booster-box`. The shop checks this when it's installed (and again from the admin dashboard) and switches them on by itself when they work. To check by hand, open `https://your-domain/shop`: if the shop appears, **Clean page addresses** can be ticked in **Settings**. Old `index.php?p=…` links then redirect permanently to the clean ones. If you untick it, it stays off.
- **What Google sees:** every product, category, set, collection, guide and page has its own title, description and main heading. You can edit all of them in the admin; blank fields fall back to sensible defaults.
- **Length limits:** a page title gets " | Pokarumi" after it only while the whole fits in a search result (about 65 characters); a longer title drops the shop name, then its last " — " part. Meta descriptions over 160 characters are cut at the last full sentence that fits, or at a word with "…".
- **Structured data:** every page describes the company (Organization, with the corporate number) and the site (WebSite, with search). Products add Product with price, bulk minimum, stock, shipping times and costs, return policy and, when it has reviews, its star rating; set, series, collection and category pages add a CollectionPage listing their products; guides add Article; FAQ sections add FAQPage; every page below the home page has breadcrumbs. Link previews use the product's photo, or the first product photo of a set, collection or category page.
- **Google Search Console:** check clean addresses are on first (above), then add your site as a *URL prefix* property, choose *HTML tag*, paste the tag into **Settings → Google Search Console verification**, save and press Verify. Bing has a matching box, or can import from Search Console.
- **Sitemap:** `index.php?p=sitemap` (or `/sitemap.xml` with clean addresses). Submit it in Google Search Console. `robots.txt` already points to it; if your domain changes, update the Sitemap line in `robots.txt`.
- **Keyword guides:** 20 guides (Admin → Guides) cover every target keyword, including retailer, "near me" and tool searches: the most expensive and rarest cards, card values and a live **price checker**, a Japanese **card database**, where to buy (Walmart, Target, Costco, GameStop and others, as comparisons only), card shops and shows, how to play and read cards, grading costs, Chinese cards, a **free printable card template**, scanner apps and where to sell. Retailer names are used only to describe where cards are sold; keep the "not affiliated" line if you edit that guide.
- **Internal links:** every product, category, set, series, collection and FAQ page links to the guides that fit it, each guide links to four related guides and to the right products, and link text uses the keyword each guide targets. The map lives in `index.php` (GUIDE_RELATED and PAGE_GUIDES); guides you add in the admin appear on the Guides page and in "Related guides" automatically.
- **Updates keep your edits:** when a newer version adds or improves built-in content, it's applied once on the first page load, and only to text you haven't changed yourself.
- **Content tabs in the admin:** **Sets** (a page per set and series), **Collections** (e.g. Charizard cards), **Guides** (articles), and **Pages** (About, Wholesale, Privacy, Terms of service).
- **Footer:** four columns — Shop (the categories), Wholesale (How it works, Sealed cases, Browse by set, Join the B2B list, Request a quote, Track an order, Minimum order quantities), Support (Shipping & customs, Payment methods, Returns, Contact, FAQ, Buyer guides) and Company (About, Terms of service, Privacy policy) — plus a line of popular sets, collections and guides for search engines.
- **Formatting in intros, guides and descriptions:** a blank line starts a new paragraph, `## ` makes a heading, `- ` makes a bullet, `**bold**`. Links look like `[text](product:ID)`; you can also link to `category:KEY`, `set:SLUG`, `cards:SLUG`, `guide:SLUG`, `page:about` or a full `https://` address. In product descriptions, the first paragraph is the summary shown under the title.

### Keyword targets (December 2026, US search volumes)

Pokarumi speaks to card shops and resellers. Each main keyword has one page:

- Home: "bulk Pokémon cards" (4,400/month, low competition), "wholesale Pokémon cards" and "Pokémon booster box".
- Booster Boxes: "Pokémon booster box wholesale".
- Elite Trainer Boxes and Cases: "ETB case", "booster box case".
- 30th Celebration set: "30th anniversary Pokémon cards" (27,100).
- Singles and the PSA collection: "PSA graded Pokémon cards".
- Accessories: "Pokémon card binders wholesale".
- One Piece: "One Piece cards wholesale", "One Piece booster box".
- How it works: "how to buy Pokémon cards wholesale" and "Pokémon card distributor".

When you edit text in the admin, keep these phrases in each page's SEO title and description.

## One Piece card lists

`/card-lists` lists the One Piece booster sets, and each set has a checklist page, such as `/card-lists/op14-card-list`. A page shows every card and parallel with its number, rarity, colour, cost, power, counter, attribute and traits, and visitors can search and filter it. Each page also names the chase cards that sell boxes, links to that set's booster boxes at trade prices, and answers common questions. The booster box product pages link back to their card list.

The card facts are in `inc/card-lists.php`, taken from the official ONE PIECE CARD GAME card lists in December 2026. Card effect text is not included. To add a set, add a block to that file in the same format. The pages target searches such as "OP14 card list" (about 4,000 a month in the US).

The Pokémon 30th Celebration list (`/card-lists/30th-celebration-card-list`) is built from the shop's own 30th Celebration single cards, so every row shows the current price and an Add button, and it updates when you change products in admin. It needs at least 20 singles from the set to appear. To give another Pokémon set a list, add it to `POKE_LISTS` near the top of the card list code in `index.php`.

## Backups

Every save keeps the previous version in `data/backups/`. To restore one, copy it over `data/store.php`. To back up everything, download the `data/` and `assets/products/` folders.

### December 2026 content

- 7 buyer guides: Flowing Fists, Pokémon TCG release dates 2027, Sword & Shield booster boxes, Japanese Sword & Shield booster boxes, how to buy Pokémon cards wholesale, how to spot resealed product, and how to store sealed product.
- 4 trust pages (Admin → Pages): Authenticity guarantee, How our prices work, Preorders and Editorial policy. They are listed in the footer and the editorial policy is linked from every guide and in the site's structured data (`publishingPrinciples`). Review their wording against how you actually work.
- Guides show "By the {brand} team · Updated …" and support Markdown tables (`| a | b |`), which turn into labelled cards on phones.
- `README.md` is no longer uploaded with the shop; the installer removes a copy an earlier version left on the server.
