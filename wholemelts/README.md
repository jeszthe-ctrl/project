# Whole Melt Extracts — independent U.S. store (wholemelts.online)

A plain-PHP store for wholemelts.online. It needs no database: everything is saved in `data/` and can be edited in `/admin.php`.

Design: deep forest green with an emerald accent and real 3D depth. The Dual Chamber, V6/V7, Phase, Candy Shop and 28G wax-jar products are drawn as extruded 3D models that swing slowly and can be dragged to rotate on the homepage and product pages. Flavor cards show 3D oil vials colored by strain, and the panels, tiles and buttons are layered and bevelled. Nothing is loaded from other sites except Google Fonts.

All site content is seeded word for word from the content file. That covers the homepage, 10 pages (/flavors, /editions, /verify, /user-guide, /faq, /about-us, /shipping-returns, /contact, /privacy-policy, /terms), 10 blog posts, the footer, and every JSON-LD block.

## SEO built in
- Each page has its own title, meta description, canonical URL and exactly one H1.
- Open Graph and Twitter tags, with a share image (`assets/og.jpg`).
- The content file's JSON-LD on the homepage and pages. Product pages also get Product + Offer markup, and blog posts get Article markup. Every page except the homepage gets BreadcrumbList.
- The homepage shows its FAQ questions on the page, because Google only uses FAQ markup that visitors can see.
- `sitemap.xml` (with last-modified dates) and `robots.txt`.
- Clean URLs (`/flavors`, `/blog/...`) switch on by themselves.
- The site is fast: no frameworks, gzip, and browser caching.

After launch: add the site to Google Search Console. Paste its verification code in **Settings → Code**, then submit `https://wholemelts.online/sitemap.xml`.

## Install
1. Upload this folder to the web root of a PHP 7.4+ host. Apache or LiteSpeed is recommended: the included `.htaccess` handles clean URLs and blocks `inc/` and `data/`.
2. Make `data/` and `assets/products/` writable by PHP.
3. Open **https://wholemelts.online/admin.php** right away. The first visitor creates the admin username and password.
4. In the admin:
   - **Payments**: add your Cash App tag, Zelle email/phone, Apple Pay, Chime and crypto addresses. A method only appears at checkout once its details are filled in and it is ticked.
   - **Email & SMS**: enter your SMTP mailbox (for example sales@wholemelts.online) and send a test email. You can also connect Twilio and send a test text.
   - **Products**: check the prices. Dual Chamber $38, V6/V7 $35 and the Wax Jar Ounce $240 come from the content file. Phase editions $35 and Candy Shop $35 are placeholders.
   - **Settings**: add your business name and address, the states you don't ship to, the minimum order and the hold time.

## What the admin edits
- **Orders:** status, paid/shipped notices by email and text, carrier and tracking, resending the payment instructions, private notes.
- **Lineup (products):** name, prices, quantity prices and choices. A choice can have its own price: `Winter Edition Wax Jar Ounce (28G) = 240`.
- **Products, look:** photos, badge, the 3D drawing (Dual Chamber, V6/V7, Phase, Candy Shop, wax jar) and whether the product shows on the homepage.
- **Homepage flavor cards:** write a pairing as `Strain A (Indica) × Strain B (Hybrid)` and it shows as Chamber A and Chamber B.
- **Homepage:** every section, including the FAQ and the guides strip, plus its JSON-LD.
- **Pages and blog posts:** the text (Markdown), SEO title and description, and JSON-LD.
- **Shop rules and wording:** shipping options, payment methods and their instructions, all email and text wording.
- **Site frame:** header, menu, footer, compliance notice, independent-store notice and the 21+ age gate.
- **Technical:** HTTPS, clean URLs, analytics and chat code, and the admin sign-in.

## Checkout & security
- No card or bank details are ever collected. Customers get payment instructions by email, by text, and on a private order page (secret link, copy buttons, QR code). Bitcoin payments are detected on the blockchain automatically.
- The checkout is protected by:
  - CSRF tokens
  - a honeypot field
  - a timing check
  - a limit of orders per hour per connection
- At checkout, customers must confirm they are 21+ and accept the terms. Addresses must be in U.S. states with valid ZIP codes.
- HTTPS is forced, and HSTS and other security headers are sent.
- Admin sign-in is throttled to 5 tries per 15 minutes, and sessions expire after 8 hours of inactivity.
- Customer details of shipped orders are erased after 30 days (configurable), matching the privacy policy.
- Each save keeps the last 30 versions of the store data in `data/backups/`.
- Order numbers look like `WM-26-XXXXX`.

## Local test
```bash
php -S 127.0.0.1:8000 -t wholemelts
```
- `AU_DATA_DIR=/some/dir` uses another data folder.
- `AU_MAIL_LOG=/some/file` writes emails and texts to a file instead of sending them.

This is an independent U.S. retailer, not affiliated with any manufacturer. Edit the footer notice in Settings.
