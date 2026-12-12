# Hitz Official Store — hitzdisposable.online

A self-hosted PHP storefront (PHP 7.4+, no database). Upload the contents of this folder to your website's root (`public_html` on Hostinger).

| Path | What it is |
|---|---|
| `index.php` | The shop: every page from the content plan, plus cart and checkout. |
| `admin.php` | Your backend: orders, products, CSV import, categories, email, SEO, logo. |
| `inc/` | Shared code. Blocked from the web. |
| `data/` | Created automatically: your products, categories, settings, orders and the last 30 backups. Blocked from the web. |
| `uploads/` | Logo and product photos you upload in the admin. |
| `.htaccess` | Clean addresses (`/shop`, `/wholesale`…), forces https without www, blocks `inc/` and `data/`. |

## First run

1. Upload the files, then open `https://hitzdisposable.online/admin.php`.
2. In Hostinger **File Manager**, open `public_html/data/setup-key.php` and copy the key. It proves you own the site. It is deleted once your login is created.
3. Create your admin username and password.
4. **Settings → Logo**: upload the Hitz logo (a square PNG works best).
5. **Settings → Email**: create `support@hitzdisposable.online` in hPanel → Emails, then enter it as the SMTP username with its password (smtp.hostinger.com, port 465, SSL). Click **Send test email**.
6. **Payments**: set the methods you accept (Zelle, Cash App, Venmo…) and the payment instructions for each. Turn methods on or off, reorder, add or delete them.
7. **Settings → Shipping**: Regular $20 and Express $40 are preset. Change names, delivery notes and prices, or turn one off.
8. **Import CSV**: upload your products. **Download template** shows the columns. Put image URLs in the `images` column, separated by `|`; the first is the main photo.
9. **Products**: open a product to upload several photos at once, reorder or remove them, and tick **Feature** to put its photo in the homepage hero. In the list, tick products and choose **Add to category** (or **Feature in homepage hero**), then Apply.
10. **Categories**: create categories, set their page address, SEO title and description, and choose which show in the Shop menu (**In menu**) and which get a product row on the homepage (**On homepage**).
11. Submit `https://hitzdisposable.online/sitemap.xml` in Google Search Console. Paste the verification code in **Settings → SEO**.

## Checkout

Customers enter a US shipping address and choose a shipping option (Settings) and a payment method (Payments). Each order is saved in the admin and emailed to you and the customer. If the method has payment instructions, the customer sees them straight after ordering and in their email; if not, you email them the details. No card details are taken on the site.
