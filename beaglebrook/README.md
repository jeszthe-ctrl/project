# Beagle Brook website (beaglebrook.com)

The website for Beagle Brook, a beagle breeder in Cincinnati, Ohio. It's written in plain PHP, needs no database and runs on any PHP 7.4+ host (8.2 or 8.3 recommended). It's a separate site and shares no code or data with anything else in this repository.

## What's in it

**For buyers**
- **Home page** with available puppies, guarantees, how it works, what's included, the parents, reviews and the delivery promise.
- **Beagle Puppies for Sale** (`/beagle-puppies-for-sale`): the category page. Puppies can be filtered by sex and color, and sold puppies are shown as "gone to loving homes".
- **A page for every puppy** (`/beagle-puppies-for-sale/daisy-lemon-and-white-female`). It shows the photo gallery, video, price, delivery prices, age, ready date, expected size, registration, microchip, vet check, shots, both parents, what's included and the guarantees. The **one-minute inquiry form** (choose your dog, phone and email required, optional note) is on every puppy page, the puppies page, the home page and the contact page. No payment is taken on the site.
- **Our beagles** (the parents, with registration and health testing), **Upcoming litters and waitlist**, **Reviews** (empty until you add some), **Contact**.
- **Trust pages:**
  - How it works
  - Health guarantee
  - What's included
  - Puppy delivery
  - Deposit & refund policy
  - Is Beagle Brook legit? (how to verify you)
  - About
  - FAQ
  - Beagle puppies for sale in Ohio
  - Terms of sale
  - Privacy policy
- **27 guides, 4 blog posts and a Chinese-language guide**, covering the keyword research and the questions buyers ask before choosing a beagle. See [docs/keyword-map.md](docs/keyword-map.md) for which page targets which searches.
- On phones, a bar stays at the bottom of the screen with **Text us**, **Call** and **Puppies** buttons.

**When someone sends an inquiry**
- It's saved under **Admin → Inquiries** and emailed to support@beaglebrook.com. Hit Reply to answer the customer directly.
- The customer gets a confirmation email: their reference, what happens next, and a reminder that payment details only ever come from your address.
- You get a **text message** too, if you turn on text alerts (Settings → Email & alerts).

**From an inquiry to delivery day, in one click each** (Admin → Inquiries → open an inquiry)
- **The inquiry form is the same on every page and takes a minute:** the buyer picks a dog (or "not sure yet"), gives a phone number and email (both required) and adds an optional note.
- **Edit details:** after you've talked, add their puppy, delivery address, delivery option and payment method. These go into the agreement and emails.
- **Reply to inquiry:** thanks them, with the puppy's price, delivery options and a link to the puppy's page.
- **Sales agreement:** emails a link to their agreement, which they accept online by typing their name. You're emailed and texted, and it prints cleanly with signature lines.
- **Payment instructions:** their exact deposit and your private details for their payment method (add these under Admin → Payments).
- **Record a payment:** emails a numbered receipt, marks the puppy Reserved and moves the inquiry to "Deposit received".
- **Reservation confirmed**, **Delivery scheduled** (pick the departure date) and a **friendly follow-up**.
- Every email can be previewed and edited before sending, and the wording lives in **Admin → Email templates**.

**Admin (`/admin.php`)**
- **Puppies:** **import them all from a spreadsheet (CSV)** — there's a template, and common column names like "Puppy name", "Gender", "Date of birth" and "Mother" are recognized — or add a puppy with all its details (name, sex, color, DOB, ready date, price, size, registry and number, parents, microchip, vet check date, shots, description, video and up to 12 photos). Change its status to Available, Reserved or Sold with one click. Tick "Email this puppy to the waitlist" to announce a new puppy.
- **Parents, Litters, Reviews** (add reviews your customers send you).
- **Waitlist:** email everyone, with an unsubscribe link added to each email automatically, and download a CSV.
- **Guides & blog and Pages:** edit any text or write new posts.
  Upload photos for a guide and click **Insert** to place them anywhere in the text, with an optional caption.
- **Redirects:** when you rename or delete a guide, or change a puppy's address, the old address leads to the new page automatically, so saved links and rankings aren't lost. You can add your own too.
- **Guarantees:** edit the guarantee cards, steps and "what's included".
- **Delivery:** Standard delivery $55 (2–5 days) and Express delivery $100 (within 24 hours), counted from departure. You can set different prices for particular states.
- **Payments:** PayPal, Zelle, Bank transfer, Chime and Apple Pay to start with. Add, rename, remove or switch any of them off.
- **Settings:**
  - phone number and the deposit percentage (50% minimum)
  - guarantee periods and the earliest go-home age
  - your story and photo
  - home page photo
  - Google Search Console and Analytics
  - SMTP email and text alerts
- **The dashboard** has a **launch checklist** showing what's still missing.

## SEO built in

- **Clean addresses and page titles:** keyword-led page addresses, one `<h1>` per page, and a unique title and meta description on every page (all editable).
- **Canonical tags and social previews:** a canonical tag on every page, plus Open Graph and Twitter tags.
- **Structured data:**
  - JSON-LD Organization data on every page
  - BreadcrumbList on inner pages
  - Article or BlogPosting on guides and blog posts
  - FAQPage for any page with a "## Questions" section
- **Sitemap and robots:**
  - `sitemap.xml` with images, built automatically, including every new puppy.
  - `robots.txt` that blocks the admin and thank-you pages.
  - Sold puppies and filtered lists are set to `noindex` so Google doesn't index thin or duplicate pages.
- **Internal links:** guides link to related guides and to the puppies page. Puppy pages link to the parents, guarantees and buying guides.
- **Local business data and tracking:** Google reads the business as a local business in Cincinnati serving the whole US. With a Google Analytics ID, inquiries and contact messages are tracked as `generate_lead` (with the puppy and price) and waitlist sign-ups as `sign_up`.
- **Speed:**
  - no frameworks and one small CSS file; the two fonts (78 KB in all) are served from the site itself and preloaded
  - photos resized on upload, with smaller copies for phones (`srcset`)
  - images lazy-loaded below the fold
  - fixed image sizes, so the page doesn't jump while loading

## Design

Warm and trustworthy: cream pages (#FBF8F3), a deep brook green (#1F4D43) for the logo, links, the top bar and the footer, and honey (#9C5416) only for the main buttons ("Choose your puppy", "Proceed now"). Headings are Newsreader, an editorial serif; text is Figtree. Soft rounded cards with light shadows, pill buttons, and a hero photo with a written-guarantee badge. Sections fade up gently once as they scroll into view; visitors who ask their device for less motion get none. Fonts: `assets/fonts/` (SIL Open Font Licence).

## Put it online

1. Build the site (on any computer with PHP):

   ```bash
   php tools/build-installer.php
   ```

   This creates two files in `dist/`, and either one installs the whole site:
   - `index.php`: the whole website in one file.
   - `beaglebrook-upload.zip`: the same files as a zip.

   Optionally add `'a-strong-password' yourname` to pre-set the admin sign-in. Only do that for the **first** install, because a build that includes a sign-in replaces the existing one.
2. **Easiest:** in your host's File Manager, open `public_html` and **Upload** `index.php` (with FTP, use **binary** mode). Then open `https://beaglebrook.com/index.php`. It checks your hosting (PHP version, extensions, folder permissions), unpacks the site, moves the host's placeholder page aside, and becomes the site's own `index.php`. If the file was damaged on the way, it says so and changes nothing.
   **Or:** upload `beaglebrook-upload.zip`, right-click it, choose **Extract**, then delete the zip and any placeholder `index.html`.
3. Open `https://beaglebrook.com/admin.php` **straight away** and create your admin sign-in. The first person to open that page sets it.
4. Work through the **launch checklist** on the dashboard:
   - **Settings → Business:** phone number, registry (e.g. AKC), the name on your payment accounts, any license numbers.
   - **Settings → Email & alerts:** your mailbox's SMTP details, then **Send test email** to an address at a different provider (e.g. Gmail). Turn on text alerts.
   - **Settings → About you:** your name, story and photo.
   - **Parents**, then **Puppies**, with your own photos.
   - **Guarantees and Pages:** read every guarantee and policy and change anything you won't do. They're promises to your customers.
5. **Google Search Console:** add the site, paste the HTML-tag code into Settings → Google & social, then submit `https://beaglebrook.com/sitemap.xml`.
6. Create a **Google Business Profile** as a service-area business, and paste its review link into Settings → Google & social.

Your data (puppies, inquiries, waitlist, sign-in, settings) lives in `data/`, and photos in `assets/uploads/`. Neither is in the installer or the zip. **To update the site later, upload a newer `index.php` the same way.** Your data and photos are kept. `data/backups/` keeps the last 30 versions of your settings and content.

## Files

| Path | What it is |
|---|---|
| `index.php` | The website: addresses, forms, emails, sitemap. |
| `inc/views.php` | Page templates. |
| `inc/core.php` | Data storage, email (SMTP), text alerts, photos, the text formatter. |
| `inc/deals.php` | Sales agreements, receipts and the one-click emails. |
| `inc/defaults.php` | Starting settings, guarantees, payment methods and trust pages. |
| `inc/articles/` | Starting guides and blog posts. |
| `admin.php` | The admin. |
| `assets/` | Styles, logo, icons, link-preview image; `site/` holds the starter beagle photos (home page until you upload your own, and the puppy care, beagle breed and lemon beagle guides); `uploads/` holds your photos. |
| `data/` | Your content, inquiries, waitlist and sign-in (blocked from the web). |
| `docs/keyword-map.md` | Which page targets which keywords. Not uploaded. |
| `tools/build-installer.php` | Builds the one-file installer `index.php` and the upload zip in `dist/`. |

## Run it on your computer

```bash
php -S localhost:8000
```

Run it in this folder, then open http://localhost:8000/index.php (clean addresses need Apache or LiteSpeed, which is what most hosts use).
