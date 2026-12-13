# hitzdisposable.online

A self-hosted PHP storefront (PHP 7.4+, no database). On Namecheap, upload the contents of this folder into the domain's own folder, `/home/<cpanel-user>/hitzdisposable.online` (not `public_html`, which belongs to the main domain).

| Path | What it is |
|---|---|
| `index.php` | The shop's logic: page routing, cart, checkout, contact form, sitemap, structured data. |
| `inc/view.php` | The design: header with drop-down menus, every page template, styles and scripts. |
| `inc/store.php` | Shared code: settings, products, CSV import, email. |
| `content/` | The written SEO pages and the 15 blog guides (built from the content files). Blocked from direct access. |
| `admin.php` | Your backend: orders, products, CSV import, categories, payments, email, SEO, logo. |
| `data/` | Created automatically: your products, categories, settings, orders and the last 30 backups. Blocked from the web. |
| `assets/` | The built-in Hitz mascot logo, favicon and app icon. |
| `uploads/` | Product photos (and a replacement logo, if you upload one) from the admin. |
| `.htaccess` | Clean addresses (`/shop`, `/blog/…`), forces https without www, blocks `inc/`, `data/` and `content/`. |

## First run

1. Upload the files, then open `https://hitzdisposable.online/admin.php`.
2. In cPanel **File Manager**, open `hitzdisposable.online/data/setup-key.php` and copy the key. It proves you own the site. It is deleted once your login is created.
3. Create your admin username and password.
4. **Settings → Logo**: the Hitz mascot logo is built in. Upload a different image only if you want to replace it.
5. **Settings → Email**: create `sales@hitzdisposable.online` in cPanel → Email Accounts. Enter its password as the SMTP password (server `mail.hitzdisposable.online`, port 465, SSL). Click **Send test email**.
6. **Payments**: Cash App, Apple Pay, Zelle, Chime, PayPal, Crypto (10% off) and Other are preset in that order. Add your payment tag or wallet to each method's instructions, or leave them empty to text/email them yourself. Each method can have its own discount %.
7. **Settings → Shipping**: Regular $20 (free from $300) and Express 24-Hour Priority $45 are preset, with a $100 minimum order. All of these can be changed.
8. **Import CSV**: upload your products. **Download template** shows the columns. Flavors go in `options` separated by `|`, or one row per flavor with the same `id` (Shopify style), each with its own price and SKU if needed.
9. **Products**: upload photos, edit flavors, feature a product's photo in the homepage hero.
10. **Categories**: the 8 departments are preset. Hitz 2G Disposables and Wholesale show their written SEO page; the other departments have their own page with editable heading, intro, SEO title and description.
11. Submit `https://hitzdisposable.online/sitemap.xml` in Google Search Console. Paste the verification code in **Settings → SEO**.

## Checkout

The customer enters a mobile phone, email and US address, and chooses shipping and payment. Each order gets an Order ID (HITZ-10001, HITZ-10002…), is saved in the admin and is emailed to you and the customer. If the payment method has instructions, the customer sees them straight away; if not, they see the payment note and you send your payment tag or wallet. No card details are taken on the site.

## Editing the written pages

The page copy is built from the markdown content files with `hitz-src/build_content.py` (kept outside the upload). After changing a content file, run `python3 hitz-src/build_content.py` and upload the new `content/` folder.
