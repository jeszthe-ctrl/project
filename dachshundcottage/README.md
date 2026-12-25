# Dachshund Cottage website (dachshundcottage.com)

The website for Dachshund Cottage, a dachshund breeder in Cincinnati, Ohio. Plain PHP, no database, runs on any PHP 7.4+ host (8.2 or 8.3 recommended). It is an independent site: it shares no code or data with any other site in this repository.

## What's in it

- **Home page:** available puppies right under the hero, "Proceed now" on every puppy, the one-minute inquiry, guarantees, what's included, the breed at a glance and buyer questions (with FAQ structured data).
- **Dachshund Puppies for Sale** (`/dachshund-puppies-for-sale`) and a page for every puppy, with photos or video stills, price, delivery, ready date, documents and both parents. Puppies without a photo show “Photos coming soon” until one is added.
- **State delivery pages** (`/dachshund-puppies-for-sale/{state}`) for "near me" searches.
- **Trust and E-E-A-T pages:** about, how we raise our puppies, health & testing, how we write our guides, health guarantee, how it works, what's included, puppy delivery, how to verify us, FAQ, terms, privacy. Every guide ends with an “About this guide” box.
- **55 guides and blog posts** with a quick answer under each title and FAQ markup. See `docs/keyword-map.md`.
- **Inquiries only:** choose a dog, phone and email (both required), optional note. No payment methods or deposits on the site. The owner gets every inquiry at the site email and the customer gets a copy.
- **Admin** (`/admin.php`): puppies (with spreadsheet import), parents, litters, reviews (written by the owner), guides, pages, locations, delivery, email templates, inquiries.
- **Upload your puppies (CSV):** on the admin Dashboard and the Puppies page. One row per puppy; only a name column is needed (sex, color, date of birth, price, status, size and photo links are optional, and common column names are recognized). A puppy with the same name is updated, a new name is added. Photo links (https://…/photo.jpg, separated by “ | ”) are downloaded into the site. Tick “This file lists all my available puppies” to mark the ones not in the file as Sold.
- **Live chat:** paste the Tawk.to widget code in Admin → Settings → Google & social.
- **Design:** "classic editorial". Linen pages, ink text, oxblood (#7E2A22) for buttons and links, antique gold rules and a newspaper-style masthead (name centred, menu on its own line). Home page: headline beside an "Available now" board, a facts strip, the three coats in roman-numeral columns, puppies listed side by side, a numbered "why us" list, the steps, journal-style guide columns and a centred closing section. Playfair Display headings and Inter text, served from `assets/fonts/` (SIL Open Font Licence).

## Install or update

Run `php tools/build-installer.php` and upload `dist/index.php` to the web space, then open the site. It unpacks itself and keeps existing data (puppies, inquiries, photos, admin sign-in).
