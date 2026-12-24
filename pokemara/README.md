# Pokemara storefront

Pokemara (ポケマーラ) is an independent card shop in Japan (pokemara.com) for players, parents and gift buyers. It sends real Pokémon and One Piece Card Game product, from booster packs to big gift boxes, worldwide. This is its shop, in plain PHP. It needs no database and runs on any PHP 7.4+ host (8.2 or 8.3 recommended). The whole site is under 1 MB.

## Files

| Path | What it is |
|---|---|
| `index.php` | The shop customers see. |
| `admin.php` | Your backend: products, photos, prices, shipping, payments, settings, FAQ, content and orders. |
| `inc/` | Shared code and the starting data. Blocked from the web. `defaults.php` holds the settings, `catalog.php` the 309 starting products (with Pokemara's own description and SEO text for each), `content.php` the text (home, pages, guides, set intros, collections, FAQ) and `card-lists.php` the One Piece card lists. |
| `data/` | Created automatically. Holds your edits (`store.php`), orders (`orders/`), the admin login (`auth.php`) and the last 30 versions of your data (`backups/`). Blocked from the web. |
| `assets/products/` | Product photos uploaded from the admin. Smaller copies for grids are kept in `thumbs/` and rebuilt automatically. |
| `assets/motion.js`, `assets/vendor/` | Page motion (GSAP, ScrollTrigger and Lenis). |
| `assets/fonts/` | Fredoka for headings and DM Sans for text, served from the shop itself (SIL Open Font Licence). |
| `inc/customs-data.php`, `inc/customs.php` | Import duty and VAT rules for 40 destinations, and the estimate checkout shows. |

You shouldn't need to edit any code. Day-to-day changes are made in `admin.php` and saved to `data/`, so uploading a newer version of the code never overwrites your products or orders.

## Product photos

Products start with a **photo link** (Admin → Products → Photo link): the product's picture is shown straight from that address, so the site itself stays tiny. Upload your own photo for a product at any time and it replaces the link. 286 of the 309 products have a link; the rest show a placeholder until you add one.

## Live chat

Paste Pokemara's own Tawk.to widget code in **Admin → Settings → Live chat** (Tawk.to: Administration → Channels → Chat Widget). Leave it empty for no chat.

## Install

`php tools/build-installer.php [admin-password] [admin-username]` builds the upload in `dist/`: `pokemara-upload.zip` (the shop), `index.php` (the same shop as one self-installing file) and `pokemara-check.php` (a one-page check that your host can run the shop). Unzip the shop into your web root and open the site: it installs itself on the first visit. Sign in at `/admin.php`.

## Design

Pokemara is a playground: a leaf-green hero (#0A8F5E) with a sunshine-yellow circle (#FFD43B), a yellow stats band and birthday feature, a fresh mint page (#F3FBF6), and an orange button (#C2410C) that presses down when tapped. Cards and panels have chunky ink outlines with offset shadows. Headings are Fredoka (rounded), text is DM Sans. Corners are soft (18–24px).

- **Home page:** a green hero with the search box and four colour tiles, a yellow stats band, "Packs, tins, ETBs or a big box?", the 30th Celebration feature on yellow, product rails, "What are you shopping for?", reviews, the four ordering steps, our promise, questions and the beginner guides.
- **Motion:** the hero tiles pop in with a little bounce, and the step numbers pop as they scroll into view (GSAP, transform and opacity only). Smooth scrolling is Lenis on GSAP's clock. Visitors who ask their device for less motion get none.

Order references start with **PM-**.
