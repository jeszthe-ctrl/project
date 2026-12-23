# Toramori storefront

Toramori (トラモリ) is an independent trading card distributor in Japan (toramori.com). It sends Pokémon and One Piece Card Game product, sealed and single, Japanese and English, to collectors, card shops, online sellers and event organisers worldwide. This is its shop, in plain PHP. It needs no database and runs on any PHP 7.4+ host (8.2 or 8.3 recommended).

## Files

| Path | What it is |
|---|---|
| `index.php` | The shop customers see. |
| `admin.php` | Your backend: products, photos, prices, shipping, payments, settings, FAQ, content and orders. |
| `inc/` | Shared code and the starting data. Blocked from the web. `defaults.php` holds the settings and sealed range, `cards.php` the single and graded cards, `content.php` the text (pages, guides, set intros, collections, FAQ), `product-text.php` Toramori's wording for each sealed product, `card-text.php` the text written for each single card, and `redirects.php` the addresses of the earlier toramori.com site. |
| `data/` | Created automatically. Holds your edits (`store.php`), orders (`orders/`), the admin login (`auth.php`) and the last 30 versions of your data (`backups/`). Blocked from the web. |
| `assets/catalog-photos/` | A photo for most of the 9,384 products, in WebP. |
| `assets/products/` | Product photos uploaded from the admin. Smaller copies for grids are kept in `thumbs/` and rebuilt automatically. |
| `assets/starter-photos/` | Photos copied in once as a product's first photo when it has none. |
| `assets/site/` | The link-preview image (`share-toramori.jpg`) and the printable trading-card templates. |
| `assets/motion.js`, `assets/vendor/` | Page motion: smooth scrolling (Lenis), reveals as you scroll and the 3D tilt (GSAP and ScrollTrigger). Visitors who ask their device for less motion get none. |
| `assets/fonts/` | Rubik for headings and Nunito Sans for text, served from the shop itself (SIL Open Font Licence). |
| `inc/customs-data.php`, `inc/customs.php` | Import duty and VAT rules for 40 destinations, and the estimate checkout shows. |

You shouldn't need to edit any code. Day-to-day changes are made in `admin.php` and saved to `data/`, so uploading a newer version of the code never overwrites your products or orders.

## Install

`php tools/build-installer.php [admin-password] [admin-username]` builds the upload in `dist/`: `toramori-upload.zip` (the shop), `toramori-photos-N.zip` (the catalogue photos, split to suit upload limits) and `toramori-check.php` (a one-page check that your host can run the shop). Unzip the shop into your web root, then the photo zips into the same folder, and open the site: it installs itself on the first visit. Sign in at `/admin.php`.

## Design

Toramori is bright and block-based: tiger orange (#E8681A) for the hero, buttons and active states, deep ink (#16130F) for text, the top strip, the stats band and the footer, and a warm cream page (#FBF7F1) with white cards. Orange text uses a darker shade (#B4470A) so it is easy to read. A diagonal tiger-stripe pattern appears in the hero, the bulk-order band above the footer and the shop header. Corners are rounded (12–20px).

- **Header:** logo, a menu of Pokémon, One Piece, Singles & graded, Sealed, Sets, New & preorders and Wholesale (each opens a panel on desktop), a compact search and the cart.
- **Home page:** an orange hero with the search box and four photo tiles, a stats band, "Pick your game and language", product rails (new and coming soon, English sealed, Japanese booster boxes, One Piece), browse by format, the 30th Celebration feature, reviews, the four ordering steps, why order from Toramori, questions and guides.
- **Shop:** on desktop, filters sit in a bar of pill buttons above the products, each opening its own panel; on phones they fold into a drawer. Grid, compact and list views.
- **Product page:** large photo, buy box with the bulk price tiers as tap-to-add tiles, and Description / Details / Shipping / Guides tabs.

## Old toramori.com addresses

`inc/redirects.php` maps 13,243 addresses from the earlier site. When an address isn't found, the shop looks it up there:

- 8,528 old card pages go straight to the same card (matched by set, number and language), 74 sealed products to the same product, and the rest to their set or category, all with a permanent (301) redirect.
- Old set, collection and info pages (`/pre-orders`, `/returns-refunds`, `/shipping-returns`, `/blog/…`) go to their new pages.
- Products and pages for games Toramori no longer sells (Lorcana, Riftbound, Dragon Ball, Magic and others) answer **410 Gone**, so Google drops them quickly.

## Search engines (SEO)

- Every product, category, set, collection, guide and page has its own title, description and main heading, written for Toramori. All of them can be edited in the admin; blank fields fall back to sensible defaults.
- **Clean addresses** (`/products/…`, `/sets/…`, `/guides/…`) switch on by themselves when the host supports them.
- **Structured data:** Organization, WebSite with search, Product with price, stock, shipping and returns, CollectionPage, Article, FAQPage and breadcrumbs.
- **Sitemap:** `/sitemap.xml`. Submit it in Google Search Console; `robots.txt` already points to it.
- **Guides:** 32 guides (Admin → Guides) on card values, rarity, grading, fakes, Japanese vs English, where to buy and sell, plus the Logan Paul Pikachu Illustrator story.
- **Pages:** About, Wholesale, Privacy, Terms, Authenticity, Delivery guarantee, How our prices work, Preorders, Editorial policy, Buy with confidence, Paying safely, Cookies and Accessibility.

### Keyword targets (December 2026, US search volumes)

Toramori speaks to collectors and players, and to shops that buy from the same pages. Each main keyword has one page:

- Home: "Japanese Pokémon cards" (14,800/month) and "Pokémon booster box" (40,500).
- Booster Boxes: "Pokémon booster box(es)", "Pokémon booster box for sale".
- Japanese language page and Japanese booster boxes: "Japanese Pokémon cards for sale", "where to buy Japanese Pokémon cards".
- 30th Celebration set: "30th anniversary Pokémon cards" (27,100).
- Elite Trainer Boxes: "Pokémon Elite Trainer Box", "Pokémon ETB for sale".
- Single Cards and the PSA collection: "PSA graded Pokémon cards" (8,100), "graded Pokémon cards".
- Accessories: "Pokémon card binder" (about 22,000).
- One Piece: "One Piece cards" (40,500), "One Piece card game starter decks" (6,600).
- How it works: "order Pokémon cards from Japan", with no proxy and no lottery as the hook.

When you edit text in the admin, keep these phrases in each page's SEO title and description.

## One Piece card lists

`/card-lists` lists the One Piece booster sets, and each set has its own page, such as `/card-lists/op14-card-list`. A page shows every card and parallel with its number, rarity, colour, cost, power, counter, attribute and traits, and visitors can search and filter it. It also links to that set's booster boxes and answers common questions. The booster box product pages link back to their card list.

The card facts are in `inc/card-lists.php`, taken from the official ONE PIECE CARD GAME card lists in December 2026. Card effect text is not included. To add a set, add a block to that file in the same format. The pages target searches such as "OP14 card list" (about 4,000 a month in the US).

The Pokémon 30th Celebration list (`/card-lists/30th-celebration-card-list`) is built from the shop's own 30th Celebration single cards, so every row shows the current price and an Add button, and it updates when you change products in admin. It needs at least 20 singles from the set to appear. To give another Pokémon set a list, add it to `POKE_LISTS` near the top of the card list code in `index.php`.

## Payments

Bitcoin (paid on the order page, watched on the blockchain), other crypto, Cash App and Apple Pay (US), UK bank transfer, and "other" (we email details). Set them in **Payments**.

## Live chat

The Tawk.to chat code is in **Settings → Live chat** and loads after each page has finished loading. Install the Tawk.to app to answer chats on your phone.

## Company details

The legal name, corporate number and address shown in the footer and legal notice are in **Settings**. Check they match your business before going live.

## Backups

Every save keeps the previous version in `data/backups/`. To restore one, copy it over `data/store.php`. To back up everything, download the `data/` and `assets/products/` folders.
