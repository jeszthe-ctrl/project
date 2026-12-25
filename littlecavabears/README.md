# Little Cava Bears website (littlecavabears.com)

The website for Little Cava Bears, a cavapoo breeder in Cincinnati, Ohio. Plain PHP, no database, runs on any PHP 7.4+ host (8.2 or 8.3 recommended). It is an independent site: it shares no code or data with any other site in this repository.

## What's in it

- **Its own design:** premium and soft: ivory, blush, taupe and rose-gold, Cormorant Garamond headings with DM Sans, a monogram logo, an arched photo frame, thin rules and small caps, and gentle motion only.
- **Home page:** available puppies with filters (girls, boys, toy, mini, standard), "Proceed now" on every puppy, the three sizes, why families choose us, how it works, the one-minute inquiry, the guide library, the breed at a glance and buyer questions (with FAQ structured data).
- **Cavapoo Puppies for Sale** (`/cavapoo-puppies-for-sale`) and a page for every puppy, with photos or video stills, price, delivery, ready date, documents and both parents. Puppies without a photo show “Photos coming soon” until one is added.
- **State delivery pages** (`/cavapoo-puppies-for-sale/{state}`) for "near me" searches.
- **Trust and E-E-A-T pages:** about, how we raise our puppies, health & testing, how we write our guides, health guarantee, how it works, what's included, puppy delivery, how to verify us, FAQ, terms, privacy. Every guide ends with an “About this guide” box.
- **34 guides and blog posts** (5 full-length) with a quick answer under each title and FAQ markup. See `docs/keyword-map.md`.
- **Inquiries only:** choose a dog, phone and email (both required), optional note. No payment methods or deposits on the site. The owner gets every inquiry at the site email and the customer gets a copy.
- **Admin** (`/admin.php`): puppies (with spreadsheet import), parents, litters, reviews (written by the owner), guides, pages, locations, delivery, email templates, inquiries.
- **Upload your puppies (CSV):** on the admin Dashboard and the Puppies page. One row per puppy; only a name column is needed (sex, color, date of birth, price, status, size and photo links are optional, and common column names are recognized). A puppy with the same name is updated, a new name is added. Photo links (https://…/photo.jpg, separated by “ | ”) are downloaded into the site. Tick “This file lists all my available puppies” to mark the ones not in the file as Sold.
- **Live chat:** paste the Tawk.to widget code in Admin → Settings → Google & social.
- **Design:** soft blush and espresso, with an arched hero photo, centred sections and fine uppercase labels. Cormorant Garamond headings and DM Sans text, served from `assets/fonts/` (SIL Open Font Licence).

## Install or update

Run `php tools/build-installer.php` and upload `dist/index.php` to the web space, then open the site. It unpacks itself and keeps existing data (puppies, inquiries, photos, admin sign-in).
