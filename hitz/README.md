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
6. **Import CSV**: upload your products. **Download template** shows the columns.
7. **Products**: tick products, choose **Add to category**, Apply. **Categories**: create categories, set their page address, SEO title and description, and choose which ones show in the Shop menu.
8. Submit `https://hitzdisposable.online/sitemap.xml` in Google Search Console. Paste the verification code in **Settings → SEO**.

## Checkout

Customers enter a US shipping address, choose Standard or Expedited delivery and a payment method (edit both in Settings). Each order is saved in the admin and emailed to you and the customer. You then email the customer the payment details. No card details are taken on the site.
