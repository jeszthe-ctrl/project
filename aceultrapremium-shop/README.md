# Ace Ultra Premium — independent U.S. store (aceultrapremium.shop)

A plain-PHP store for aceultrapremium.shop. It needs no database: everything is saved in `data/` and can be edited in `/admin.php`.
Design: graphite and champagne gold with real 3D depth. The products are extruded 3D models that swing slowly and can be dragged to rotate on the homepage and product pages; panels, tiles and buttons are layered and bevelled. Nothing is loaded from outside except Google Fonts.

All site content (homepage, 10 pages, 10 blog posts, footer, JSON-LD) is seeded word for word from the content file, with every aceultrapremium.sale address changed to aceultrapremium.shop.

## Install
1. Upload this folder to the web root of a PHP 7.4+ host (Apache or LiteSpeed recommended; the included `.htaccess` handles clean URLs and blocks `inc/` and `data/`).
2. Make `data/` and `assets/products/` writable by PHP.
3. Open **https://aceultrapremium.shop/admin.php** right away. The first visitor creates the admin username and password.
4. In the admin:
   - **Payments**: add your Cash App tag, Zelle email/phone, Apple Pay, Chime and crypto addresses. A method only appears at checkout once its details are filled in and it is ticked.
   - **Email & SMS**: enter your SMTP mailbox and send a test email. Optionally connect Twilio (a U.S. number registered for A2P 10DLC) and send a test text.
   - **Settings**: add your registered business name and U.S. business address, the states you don't ship to, the minimum order and the hold time.

## What the admin edits
Orders (status, paid/shipped notices by email and text, carrier and tracking, re-send instructions, private notes), products (prices, quantity prices, flavor choices, photos, badges, 3D drawing), flavors, every homepage section and its JSON-LD, pages and blog posts (Markdown, SEO, JSON-LD), shipping options, payment methods and instructions, all email and text wording, header, menu, footer, compliance notice, independent-store notice, 21+ age gate, HTTPS and clean URLs, analytics and chat code, and the admin sign-in.

## Checkout & security
- No card or bank details are ever collected. Customers receive payment instructions by email, by text, and on a private order page (secret link, copy buttons, QR code). Bitcoin payments are detected on the blockchain automatically.
- The checkout is protected by CSRF tokens, a honeypot field, a timing check and a per-connection limit of orders per hour. Customers must confirm 21+ and accept the terms. Addresses must be U.S. states with valid ZIP codes.
- HTTPS is forced and HSTS and security headers are sent. Admin sign-in is throttled (5 tries per 15 minutes) and sessions expire after 8 hours of inactivity.
- Customer details of shipped orders are erased after 30 days (configurable), matching the privacy policy.
- Each save keeps the last 30 versions of the store data in `data/backups/`.

## Local test
```bash
php -S 127.0.0.1:8000 -t aceultrapremium-shop
```
`AU_DATA_DIR=/some/dir` uses another data folder. `AU_MAIL_LOG=/some/file` writes emails and texts to a file instead of sending them.

This is an independent U.S. retailer, not affiliated with any manufacturer. Edit the footer notice in Settings.
