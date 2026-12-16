# Amino Asylum Online — website, shop and admin

Plain PHP (7.4 or newer), no database. Everything is saved as files in `data/`.

## Put it online

**Easiest:** upload `dist/index.php` to your web space (for example `public_html`) with your host's File Manager, then open `https://your-domain/index.php`. It checks the hosting, unpacks the site next to itself and becomes the site's own `index.php`.

**Or:** upload `dist/aminoasylum-upload.zip`, right-click it in File Manager and choose **Extract**.

Then open `https://your-domain/admin.php` and create your admin sign-in (username and a password of at least 10 characters). Do this straight away.

Updating later works the same way: upload a newer `index.php` installer. Your products, pages, orders and sign-in in `data/` are never overwritten.

## First steps in the admin

1. **Payments**: add your Bitcoin receiving address and write the **instructions** for every other method you accept ($cashtag, Zelle email, ETH/USDT wallet…). Use `{total}`, `{ref}` and `{name}`. Switch off the methods you don't use.
2. **Settings → Email**: enter your mailbox's SMTP details and send a test email.
3. **Products**: add your products with prices, quantity breaks and photos. The catalog starts empty.
4. **Settings → Google & web**: paste the Google Search Console verification, then submit `https://your-domain/sitemap.xml` in Search Console.

## What the admin edits

| Tab | What it changes |
|---|---|
| Orders | Every order, with the customer's mobile number, a "Text payment details" button, status, tracking number, Bitcoin checks |
| Products | Products, prices, quantity breaks, photos, Google title/description, categories |
| Pages | All pages including the home page: headline, text (Markdown), Google title/description, JSON-LD structured data |
| Journal | Blog posts at /blog, plus the /blog page itself |
| Menu & home | Header menu and dropdowns (also the footer and mobile menu), red header button, home hero buttons and cards |
| Text & labels | Every button, form label and message on the site |
| Shipping | Minimum order ($100), free shipping ($300), the two delivery methods and their prices |
| Payments | Methods, discounts (10% for crypto), countries, payment instructions, Bitcoin settings |
| Settings | Business details, logo upload, top bar, compliance notice, age checkbox, order hold and data-erase times, Google, live chat, email |

Renaming a page or post moves its address: menu links follow automatically and the old address redirects permanently (301) to the new one.

## Checkout and security

- Mobile phone is required (checked in the browser **and** on the server, 10–15 digits), as are email, U.S. address with state and ZIP, the 21+/research-use box and the terms box.
- No card numbers, passwords or wallet keys are ever collected. Prices, discounts and shipping are recalculated on the server; the browser's totals are only a preview.
- Every form has a CSRF token; checkout also has a spam trap, a minimum fill time and a limit of 6 orders per hour per visitor.
- HTTPS is enforced, with HSTS, clickjacking protection and other security headers. `data/` and `inc/` are blocked from the web.
- Admin: hashed password, 5 failed sign-ins locks that visitor out for 15 minutes, session cookies are HttpOnly, SameSite and Secure on HTTPS.
- Unpaid orders cancel themselves after 48 hours. Customer details are erased 30 days after an order ships, as the Privacy Policy says. Both are adjustable in Settings.
- Text messages are not sent automatically: the order page in the admin has a "Text payment details" button that opens your phone's messages app with the text filled in.

## Files

```
index.php            the website (pages, journal, shop, cart, checkout, order pages, sitemap.xml, robots.txt)
admin.php            the admin
inc/                 engine: storage, shipping, email, Bitcoin, Markdown (Parsedown, MIT licence)
inc/content.php      the original text of all pages and posts (used to set the site up the first time)
assets/              styles, scripts, font, icons
assets/products/     product photos (uploaded in the admin)
data/                your content, orders, sign-in and backups (last 30 saves) — keep this backed up
tools/build-installer.php   builds dist/ (php tools/build-installer.php)
```

## Logo and product photos

- The logo (`assets/logo.png`) shows in the header, footer, mobile menu and admin. Upload a new one in **Settings → Business**; "Go back to the original logo" restores it. The favicon, home-screen icon and social share image (`assets/og.jpg`) are made from the same logo.
- The site uses no stock or generated images. A product with no photo shows the logo, small and centred on light grey, until you upload real photos in **Products**.
