# Kiratora storefront

Kiratora (キラトラ) is an independent collector shop in Japan (kiratora.com). It sells sealed Pokémon and One Piece Card Game product, Japanese and English, to collectors worldwide. This is its shop, in plain PHP. It needs no database and runs on any PHP 7.4+ host (8.2 or 8.3 recommended). The whole site is under 1 MB.

## Files

| Path | What it is |
|---|---|
| `index.php` | The shop customers see. |
| `admin.php` | Your backend: products, photos, prices, shipping, payments, settings, FAQ, content and orders. |
| `inc/` | Shared code and the starting data. Blocked from the web. `defaults.php` holds the settings, `catalog.php` the 309 starting products (with Kiratora's own description and SEO text for each), `content.php` the text (home, pages, guides, set intros, collections, FAQ) and `card-lists.php` the One Piece card lists. |
| `data/` | Created automatically. Holds your edits (`store.php`), orders (`orders/`), the admin login (`auth.php`) and the last 30 versions of your data (`backups/`). Blocked from the web. |
| `assets/products/` | Product photos uploaded from the admin. Smaller copies for grids are kept in `thumbs/` and rebuilt automatically. |
| `assets/motion.js`, `assets/vendor/` | Page motion (GSAP, ScrollTrigger and Lenis). |
| `assets/fonts/` | Inter for headings and text, served from the shop itself (SIL Open Font Licence). |
| `inc/customs-data.php`, `inc/customs.php` | Import duty and VAT rules for 40 destinations, and the estimate checkout shows. |

You shouldn't need to edit any code. Day-to-day changes are made in `admin.php` and saved to `data/`, so uploading a newer version of the code never overwrites your products or orders.

## Product photos

Products start with a **photo link** (Admin → Products → Photo link): the product's picture is shown straight from that address, so the site itself stays tiny. Upload your own photo for a product at any time and it replaces the link. 286 of the 309 products have a link; the rest show a placeholder until you add one.

## Live chat

Paste Kiratora's own Tawk.to widget code in **Admin → Settings → Live chat** (Tawk.to: Administration → Channels → Chat Widget). Leave it empty for no chat.

## Install

`php tools/build-installer.php [admin-password] [admin-username]` builds the upload in `dist/`: `kiratora-upload.zip` (the shop), `index.php` (the same shop as one self-installing file) and `kiratora-check.php` (a one-page check that your host can run the shop). Unzip the shop into your web root and open the site: it installs itself on the first visit. Sign in at `/admin.php`.

## Design

Kiratora is a quiet collector's shop: white pages and warm stone panels (#F7F6F4), near-black ink (#1C1917) for text, the cart and the footer, and one garnet accent (#8C1D3A) for buttons and active states. Hairline rules instead of shadows, no gradients, 6–8px corners. Inter throughout.

- **Header:** two rows. Logo, search and cart on top; the full menu centred beneath. Every page is in a dropdown: Pokémon, One Piece, Shop, Sets, Guides (every guide by topic) and Help (ordering, our promises, bulk buying and the legal pages).
- **Home page:** a stone hero with the search box and four product frames; the numbers; the 30th Celebration feature; "Choose your shelf"; product rails; browse by format; the sets collectors are buying; a format comparison table with today's lowest prices; reviews; the four ordering steps; the Kiratora standard; a long collector's guide to buying sealed cards from Japan; questions and the collector guides.
- **Motion:** the hero tiles fade in once and sections rise gently as they scroll into view (GSAP, opacity and transform only). Smooth scrolling is Lenis on GSAP's clock. Visitors who ask their device for less motion get none.

Order references start with **KR-**.
