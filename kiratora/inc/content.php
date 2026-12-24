<?php
/* Kiratora wording: home, categories, series, sets, collections, guides, pages and FAQ.
   Copied into the shop's data on first run; edit it in the admin from then on. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return array (
  'settings' => 
  array (
    'strip_text' => 'Sealed stock in Japan · tracked worldwide in {hold_hours} hours · import charges shown before you pay',
    'hero_title' => 'Pokémon & One Piece cards for sale, sealed in Japan.',
    'hero_lede' => 'Japanese and English booster boxes, Elite Trainer Boxes and chase cards for collectors. Bought through Japanese distribution, never opened or resealed, packed with corner protection and sent tracked to your door.',
    'footer_blurb' => 'Kiratora (キラトラ) is an independent card shop in Japan. In Japanese, kira is the sparkle of a holo card: we look for it in every box we stock and pack each one as if it were our own.',
    'home_seo_title' => 'Pokémon & One Piece Cards for Sale, Sealed from Japan',
    'home_seo_desc' => 'Buy sealed Japanese and English Pokémon and One Piece cards from Japan: booster boxes, Elite Trainer Boxes, 30th Celebration and chase cards. Tracked worldwide.',
    'home_intro' => '## Pokémon and One Piece cards for sale, sealed in Japan

{brand} is an independent card shop in Japan for collectors of the Pokémon Trading Card Game and the One Piece Card Game. We sell sealed Japanese and English product (booster boxes, Elite Trainer Boxes, premium collections and starter decks) alongside a small selection of chase cards and graded slabs, at the price shown on each page and from our own stock.

Every box is bought through Japanese distribution and stays exactly as it left the factory. We never open, weigh, search or reseal anything we sell. Each order is checked by hand, packed with corner protection and sent tracked from Japan, and checkout shows an estimate of your import charges before you pay.

### Why collectors buy sealed cards from Japan

- **Japan prints first.** Every Pokémon set is released in Japan months before its English version, so the newest cards, artwork and chase rares appear here first.
- **A lower cost per pack.** A typical Japanese main-set booster box holds 30 packs of 5 cards, and the cost per pack is usually lower than an English box.
- **Print quality and condition.** Japanese cards are known for consistent centring and cutting, and our stock comes from domestic distribution with a short journey to our shelf.
- **Exclusive products.** Some sets, boxes and promos are only sold in Japan, or only through the Pokémon Center.

New to Japanese cards? Our guide to [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards) explains the differences that matter to a collector, from pack size and rarity symbols to tournament play.

### Japanese Pokémon booster boxes

Our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) run from the newest Mega Evolution releases back to the modern sets collectors keep sealed. The anniversary set [30th Celebration](set:30th-celebration) puts a Pikachu in every pack; [Storm Emeralda](set:storm-emeralda) is the Mega Rayquaza ex set; and [151](set:151) remains the most widely collected modern Japanese set. Special sets come in smaller boxes of larger packs, so always check the pack count on the listing.

### English Pokémon TCG, factory sealed

For English collectors we stock [36-pack booster boxes](cards:english-pokemon-booster-boxes), [Elite Trainer Boxes](category:etb), [booster bundles](cards:pokemon-booster-bundles) and [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections), from Mega Evolution sets such as [Phantasmal Flames](set:phantasmal-flames) back to Scarlet & Violet favourites like [Prismatic Evolutions](set:prismatic-evolutions), [Destined Rivals](set:destined-rivals) and [Scarlet & Violet—151](set:scarlet-violet-151), and Sword & Shield classics such as [Evolving Skies](set:evolving-skies) and [Crown Zenith](set:crown-zenith).

### Pokémon Center editions

Most English sets also get a [Pokémon Center Elite Trainer Box](cards:pokemon-center-elite-trainer-boxes), sold only through the official Pokémon Center. It holds more booster packs than the standard box and carries its own exclusive promo, and it is printed in smaller numbers, which is why collectors who keep one box sealed usually choose it. Our guide to the [Pokémon Center ETB vs the standard ETB](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box) compares them side by side.

### One Piece Card Game

We carry [One Piece booster boxes](cards:one-piece-booster-boxes) from OP-01 Romance Dawn to the newest main sets, Extra Boosters and Premium Boosters, plus [starter decks](cards:one-piece-starter-decks) for new players. Our [One Piece sets in order](guide:one-piece-card-game-sets-in-order) guide lists every release with its code, and the [card lists](page:cardlists) show what each recent set contains.

### Chase cards and graded slabs

Alongside sealed product we list a small number of singles, such as Special Illustration Rares, gold Hyper Rares and Japanese Mega ex cards, and [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards). Singles are checked under a light, sleeved, toploaded and sent flat. Before you buy a card for its value, read [how to find out what a Pokémon card is worth](guide:pokemon-card-values) and our [grading guide](guide:pokemon-card-grading-guide).

### How we check every order

1. Stock arrives from Japanese distribution in its original cartons.
2. Before packing, we check the shrink wrap, the factory seals and the corners of every box under a light.
3. Boxes are wrapped, given corner protection and packed in a rigid outer carton; singles travel sleeved and toploaded.
4. Your parcel leaves Japan within {hold_hours} hours of payment with a tracking number, sent by email.

If a parcel arrives damaged or never arrives, our [delivery guarantee](page:delivery-guarantee) gives you the choice of a replacement or a full refund. Our [authenticity guarantee](page:authenticity) explains why we can promise every item is genuine.

### Prices, bulk steps and import charges

The price on each page is the price you pay for the item. Buy more of the same product and the lower price for that quantity applies in your cart automatically; you do not need an account or a code. [How we set prices](page:how-we-price) explains where the numbers come from. Import duty and VAT depend on your country: checkout estimates them before you pay, and our [shipping page](page:shipping) lists the rules country by country.

### Keeping a collection in perfect condition

Sealed product keeps its value only while its seal, corners and shrink wrap stay perfect. Our guides cover [how to store cards and sealed boxes](guide:how-to-store-pokemon-cards), [how to spot fake cards and resealed boxes](guide:how-to-spot-fake-pokemon-cards), [what each rarity symbol means](guide:pokemon-card-rarities) and the [most expensive Pokémon cards ever sold](guide:most-expensive-pokemon-cards). For a longer view, read our guide to [collecting sealed Pokémon product](guide:sealed-pokemon-collecting). Every guide is written and checked by the team that packs your order; our [editorial policy](page:editorial-policy) explains how.

Questions about a set, a card or a larger order? [Contact us](page:contact) and a member of our team in Japan replies within {reply_hours} hours.',
    'shipping_policy' => 'Every {brand} parcel leaves Japan tracked. Here is how we ship, what it costs, how long it takes and how customs works. The price at checkout is the one that applies.

## Rates

{rates}

## Free shipping

When the goods in your order pass **{free_ship}**, {standard} delivery is free to every country we ship to, applied at checkout with no code. Prefer {express}? You pay only the difference.

The threshold counts goods in US dollars after quantity prices, before shipping and import charges.

## From order to door

1. **You order** and get an email with your order reference.
2. **You pay**, on the next page or from the invoice we send within {reply_hours} hours, depending on the method.
3. **We pack** with corner protection and ship within {hold_hours} hours of payment clearing.
4. **Your tracking number** arrives by email as soon as the label exists.
5. **The parcel arrives.** Check it straight away (see below).

Delivery times count from dispatch.

## Tracking and delays

A new tracking number can take 24–48 hours to show a first scan. If tracking stops for 5 working days, email us and we chase the carrier. Expect longer times around Japanese holidays (New Year, Golden Week in early May, Obon in mid-August), customs inspections, bad weather and the pre-Christmas rush.

## Customs, duty and taxes

Your order clears customs in your country. Our prices and shipping **do not include** import duty, VAT or GST, sales tax or carrier fees; the buyer pays these, usually to the carrier.

**Checkout estimates them for your country** and links to that country’s customs page; every country is listed under [customs by country](page:shipping#customs-by-country).

**US orders by {standard}** with goods up to US$2,500: we prepay the duty and add it to your order, so nothing is due at the door. By {express}, or above US$2,500, the carrier collects it.

We declare every parcel truthfully, with its real contents and value, and cannot mark orders as gifts. Refused import charges send a parcel back to Japan: see [returned to sender](page:shipping#returned-to-sender).

## Your address

Check the name, street, apartment, city, region, postcode and phone number before ordering; carriers use the phone number for customs and delivery. Address changes are possible only before the parcel is handed over.

## Packing

- **Sealed product** in its factory wrap, boxed with padding and corner protection.
- **Cases** in the distributor carton, inside an outer box where the size allows.
- **Singles** sleeved and toploaded in a rigid mailer, sealed against damp.
- **Graded slabs** wrapped and boxed.

## If something goes wrong

### Check your parcel on arrival

Look at the outer box, count the items against your confirmation, and check wraps, singles and slab labels. If something is wrong, keep everything, box and label included, and take photos first. Film the unboxing of high-value orders.

### Damaged, missing or wrong items

Email [{email}](mailto:{email}) within **7 days of delivery** with your order reference and photos. Our [delivery guarantee](page:delivery-guarantee) gives you a replacement or a full refund, shipping included. Keep a wrong item unopened.

Light factory or distributor shelf wear on sealed boxes is normal and is not transit damage. Unsure? Send photos.

### Lost parcels

Not arrived 10 working days after the latest estimate, or no tracking movement for 7 working days? Email us and we open a trace. A confirmed loss is covered by the [delivery guarantee](page:delivery-guarantee).

### Delivered but not received

Check around your property, with neighbours and with your mailroom, and look for a photo or signature on the tracking page. Still nothing after 48 hours? Email us and we open a claim.

### Returned to sender

Wrong addresses, failed deliveries, uncollected parcels and refused import charges send a parcel back to us. We will contact you: we resend once the new shipping is paid, or refund the order minus shipping both ways and any charges billed to us.

## Returns

Cards are collectibles valued on condition and certainty, so:

- **Contact us within 7 days of delivery before sending anything back.** Unagreed returns cannot be accepted.
- **Sealed product** returns only unopened, in its wrap and in the condition it arrived.
- **Opened boxes, packs, cases or tins** cannot be returned.
- **Singles and slabs** return in the same holder and condition; we check certification numbers.
- **Change of mind** is at our discretion; you pay return shipping and any import charges, and we refund once the item is back and checked.
- **Our mistakes cost you nothing.**

## Refunds

Approved refunds are sent within 5 working days, by the payment method where possible. Bitcoin and other crypto refunds go to a wallet you confirm by email, at the US-dollar value of the refunded items on the refund date, minus network fees. Shipping is refunded when the fault was ours.

## Cancellations and preorders

Cancel free of charge any time before dispatch. Preorders are invoiced when stock is allocated and ship on or soon after release; see [preorders](page:preorders).

## Questions

### Do you ship to the USA?

Yes, tracked from Japan: {standard} takes {standard_days} and {express} takes {express_days}.

### How much is shipping?

It depends on weight and destination. Checkout shows the exact price before you order.

### Will I pay import duty?

Usually; checkout estimates it. US {standard} orders up to US$2,500 are the exception: we prepay the duty.

### Can I return an opened box?

No: once opened, its contents can no longer be checked.

## Contact

Email [{email}](mailto:{email}) with your order reference and tracking number. We reply within {reply_hours} hours.

{company} · {address}',
  ),
  'categories' => 
  array (
    'boxes' => 
    array (
      'label' => 'Booster Boxes',
      'slug' => 'booster-boxes',
      'blurb' => 'Japanese and English booster boxes, sealed, plus factory cases.',
      'h1' => 'Pokémon booster boxes, factory sealed',
      'seo_title' => 'Pokémon Booster Boxes: Sealed Japanese & English Boxes',
      'seo_desc' => 'Factory-sealed Pokémon booster boxes from Japan: new Japanese Mega Evolution sets, out-of-print Sword & Shield boxes and English 36-pack displays.',
      'intro' => '## How a booster box is built

A booster box is one set’s packs in a factory-sealed display. It is the cheapest way to open a set, and the box most collectors keep sealed.

- **Japanese main expansions:** 30 packs of 5 cards.
- **Japanese special and high-class sets:** fewer, bigger packs, such as 10 packs of 10 cards in [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) and [Terastal Festival ex](set:terastal-festival-ex).
- **English expansions:** 36 packs of 10 cards, also sold by the sealed case.

## Sealed means sealed

Every box we sell is in its original shrink wrap. Japanese boxes have a distinctive wrap with Pokémon logos printed on it; English displays have clean factory folds. We never open, weigh or reseal a box, and we photograph seals on request for high-value orders. Our guide to [spotting fakes and resealed boxes](guide:how-to-spot-fake-pokemon-cards) shows what to look for anywhere you buy.

## Which box to choose

For opening, newer sets give you the most cards for the money. For keeping sealed, collectors look at sets whose print run has ended: see [the best boxes to buy](guide:best-pokemon-packs-to-buy) and our guide to [Japanese vs English cards](guide:japanese-pokemon-cards).',
    ),
    'etb' => 
    array (
      'label' => 'Elite Trainer Boxes',
      'slug' => 'elite-trainer-boxes',
      'blurb' => 'English ETBs and Pokémon Center editions, factory sealed.',
      'h1' => 'Pokémon Elite Trainer Boxes',
      'seo_title' => 'Pokémon Elite Trainer Boxes & Pokémon Center ETBs, Sealed',
      'seo_desc' => 'Sealed Pokémon Elite Trainer Boxes and Pokémon Center ETBs, from the newest Mega Evolution sets back to Sword & Shield, shipped tracked from Japan.',
      'intro' => '## What is inside an Elite Trainer Box

A modern English ETB holds 9 booster packs, a promo card, 65 card sleeves, 45 Energy cards, damage-counter dice, a coin-flip die, condition markers and a storage box with dividers. It is the set and the kit to play it in one package, and its box art makes it a favourite for display.

## The Pokémon Center edition

The official Pokémon Center sells its own ETB for each set, with more packs (11 in recent sets) and a promo that only this box carries. It is printed in smaller numbers and it is the version collectors put away sealed. Our [comparison of the two](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box) goes into detail.

## Keeping an ETB sealed

Store it upright, out of sunlight and away from damp. A box protector keeps the corners sharp: see [how to store cards and sealed product](guide:how-to-store-pokemon-cards).',
    ),
    'premium' => 
    array (
      'label' => 'Collections & Special Sets',
      'slug' => 'premium-special-sets',
      'blurb' => 'Ultra-Premium Collections, bundles, tins, blisters and special sets.',
      'h1' => 'Pokémon collections, bundles and special sets',
      'seo_title' => 'Pokémon Ultra-Premium Collections, Bundles & Tins',
      'seo_desc' => 'Sealed Pokémon Ultra-Premium Collections, booster bundles, tins, blisters and Build & Battle Boxes, including 151, Prismatic Evolutions and 30th Celebration.',
      'intro' => '## The showpieces and the small boxes

This is everything that is neither a booster box nor an ETB: the Ultra-Premium Collections made for display, booster bundles of 6 packs, tins, blisters, Build & Battle prerelease kits and collection boxes built around one promo card.

## Special sets have no booster box

Sets like [Scarlet & Violet—151](set:scarlet-violet-151), [Prismatic Evolutions](set:prismatic-evolutions) and [Ascended Heroes](set:ascended-heroes) are released without an English booster box. For them, bundles, collections and UPCs are the sealed way to collect, and the reason these boxes sell out fast.

## Promos worth keeping

Many collection boxes exist for their foil promo. Keep the promo sleeved and the box flat if you plan to keep it; an opened box with its promo is worth far less than a sealed one.',
    ),
    'singles' => 
    array (
      'label' => 'Single Cards',
      'slug' => 'single-cards',
      'blurb' => 'Chase cards and graded slabs, checked by hand.',
      'h1' => 'Pokémon single cards and graded slabs',
      'seo_title' => 'Pokémon Single Cards: SIRs, Hyper Rares & PSA Slabs',
      'seo_desc' => 'Pokémon chase cards from Japan: Special Illustration Rares, Hyper Rares and PSA graded slabs, checked by hand and sent sleeved and toploaded.',
      'intro' => '## The card, not the gamble

Sometimes you want one card, not a box of chances. These are the chase cards we hold: Special Illustration Rares, gold Hyper Rares and Japanese Mega ex cards, plus graded slabs.

Every raw card is checked under a light before it ships and sent Near Mint, in a sleeve and a toploader inside a rigid mailer. Graded slabs ship exactly as the grader sealed them; check the certification number on the grader’s site. Our [grading guide](guide:pokemon-card-grading-guide) explains PSA grades and when grading is worth it.',
    ),
    'accessories' => 
    array (
      'label' => 'Accessories',
      'slug' => 'accessories',
      'blurb' => 'Sleeves, binders and storage for players and collectors.',
      'h1' => 'Card storage and accessories',
      'seo_title' => 'Pokémon & One Piece Card Sleeves, Binders & Storage',
      'seo_desc' => 'Card sleeves, binders, deck boxes and storage that fit standard 63 × 88 mm Pokémon and One Piece cards, shipped from Japan.',
      'intro' => '## Storage that protects value

Pokémon and One Piece cards share the standard size of 63 × 88 mm, so standard sleeves, toploaders and binders fit both. A chase card belongs in a penny sleeve, then a toploader or a side-loading binder pocket; sealed boxes belong in protectors, out of sunlight.

Our [storage guide](guide:how-to-store-pokemon-cards) covers what to use for raw cards, slabs and sealed product, and what to avoid (PVC pages, rubber bands, damp cupboards).',
    ),
    'onepiece' => 
    array (
      'label' => 'One Piece Card Game',
      'slug' => 'one-piece-card-game',
      'blurb' => 'One Piece booster boxes, extra boosters and starter decks.',
      'h1' => 'One Piece Card Game booster boxes and decks',
      'seo_title' => 'One Piece Card Game Booster Boxes & Starter Decks',
      'seo_desc' => 'Sealed One Piece Card Game booster boxes from OP-01 Romance Dawn to the newest sets, extra and premium boosters and starter decks, from Japan.',
      'intro' => '## From Romance Dawn to today

Bandai’s One Piece Card Game launched with OP-01 Romance Dawn and has grown into one of the most collected card games in the world. Booster boxes hold 24 packs; extra boosters (EB) and premium boosters (PRB) collect reprints and new alternate arts; starter decks (ST) are ready to play.

The early sets are long sold out at the source, and sealed OP-01 to OP-05 boxes are now collector items. Our [One Piece sets guide](guide:one-piece-card-game-sets-in-order) lists every set in order, and our [card lists](page:cardlists) show the rarities of recent sets.

## Japanese and English

Japanese One Piece sets release first and carry the same card numbers as the English versions. Product names marked (Japanese) are the Japanese edition; the rest are English.',
    ),
  ),
  'faqs' => 
  array (
    0 => 
    array (
      0 => 'Is everything you sell genuine?',
      1 => 'Yes. Our sealed stock is bought through Japanese distribution and ships in its untouched factory wrap. We never open, weigh or reseal product, and graded slabs carry a certification number you can check yourself. Read our [authenticity guarantee](page:authenticity).',
    ),
    1 => 
    array (
      0 => 'Where do you ship from?',
      1 => 'From Japan. Every order leaves Japan tracked within {hold_hours} hours of payment clearing.',
    ),
    2 => 
    array (
      0 => 'Do you ship to my country?',
      1 => 'We ship to most countries worldwide. Choose your country at checkout to see the delivery options, the price and an estimate of import charges before you pay.',
    ),
    3 => 
    array (
      0 => 'Will I pay import duty or VAT?',
      1 => 'Usually, yes: duty and taxes are set by your country, not by us. Checkout shows an estimate for your country. US orders by Standard shipping with goods up to US$2,500 are the exception: we prepay the duty and add it to your order.',
    ),
    4 => 
    array (
      0 => 'How are cards and boxes packed?',
      1 => 'Sealed product is boxed with padding and corner protection. Single cards go in a sleeve and a toploader inside a rigid mailer. Slabs are wrapped and boxed. Cases travel in their distributor carton.',
    ),
    5 => 
    array (
      0 => 'What if my parcel is lost or damaged?',
      1 => 'Our [delivery guarantee](page:delivery-guarantee) covers it: you choose a replacement or a full refund for the affected items, shipping included. Tell us within 7 days of delivery, with photos.',
    ),
    6 => 
    array (
      0 => 'Can I return a sealed box?',
      1 => 'Yes, if it is unopened and in the condition it arrived, and you contact us within 7 days of delivery first. Opened boxes and packs cannot be returned, because their contents can no longer be checked.',
    ),
    7 => 
    array (
      0 => 'How do preorders work?',
      1 => 'You reserve stock at today’s price. We invoice when stock is allocated to us, close to release. If a release moves, your preorder moves with it; if we cannot fill it, you get a full refund.',
    ),
    8 => 
    array (
      0 => 'Do Japanese cards look different from English ones?',
      1 => 'The artwork and card numbers match, but the text is Japanese, the card stock and finish differ slightly, and Japanese packs hold fewer cards. Our guide to [Japanese vs English cards](guide:japanese-pokemon-cards) shows the differences.',
    ),
    9 => 
    array (
      0 => 'Why do prices drop when I add more?',
      1 => 'Every listing has quantity breaks. Add more of the same item and the price per unit falls in your cart, with no code and no account.',
    ),
    10 => 
    array (
      0 => 'How can I pay?',
      1 => 'Bitcoin on the site, and other methods by invoice, depending on your country. Checkout lists what is available for your address. We never ask for a card number by email or chat: see [paying safely](page:secure-payments).',
    ),
    11 => 
    array (
      0 => 'Do you buy cards?',
      1 => 'Not at the moment. We sell from our own stock only.',
    ),
  ),
  'series' => 
  array (
    'mega' => 
    array (
      'name' => 'Mega Evolution',
      'slug' => 'mega-evolution',
      'h1' => 'Japanese Mega Evolution sets',
      'seo_title' => 'Japanese Mega Evolution Sets: Sealed Booster Boxes',
      'seo_desc' => 'Every Japanese Mega Evolution set on our shelf, from Mega Brave and Mega Symphonia to Storm Emeralda and 30th Celebration, factory sealed from Japan.',
      'intro' => 'The Mega Evolution series began in Japan in 2025, when [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia) opened it on the same day. Each set since has added new Mega Pokémon ex: [Inferno X](set:inferno-x) with Mega Charizard X ex, [Mega Dream ex](set:mega-dream-ex) with its Mega Gengar ex Special Illustration Rare, [Ninja Spinner](set:ninja-spinner), [Abyss Eye](set:abyss-eye), [Storm Emeralda](set:storm-emeralda) and the anniversary set [30th Celebration](set:30th-celebration).

Japanese sets come out months before their English counterparts and hold 30 packs of 5 cards per box (special sets differ). Collectors buy them for the print quality and to own a set before the rest of the world opens it.',
    ),
    'sv' => 
    array (
      'name' => 'Scarlet & Violet',
      'slug' => 'scarlet-violet',
      'h1' => 'Japanese Scarlet & Violet sets',
      'seo_title' => 'Japanese Scarlet & Violet Booster Boxes, Sealed',
      'seo_desc' => 'Sealed Japanese Scarlet & Violet booster boxes: 151, Terastal Festival ex, Shiny Treasure ex, Glory of Team Rocket and more, sent tracked from Japan.',
      'intro' => 'Scarlet & Violet ran in Japan from 2023 to 2025, from [Scarlet ex](set:scarlet-ex-sv1s) and [Violet ex](set:violet-ex-sv1v) to the Unova special sets [Black Bolt](set:black-bolt-sv11b) and [White Flare](set:white-flare-sv11w). It gave collectors the Special Art Rare, and some of the most loved special sets in years: [151](set:151), [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) and [Terastal Festival ex](set:terastal-festival-ex).

Most of these boxes are no longer printed. What we hold is sealed stock bought in Japan, and when a box sells out it may not come back.',
    ),
    'mega-en' => 
    array (
      'name' => 'Mega Evolution (English)',
      'slug' => 'mega-evolution-english',
      'h1' => 'English Mega Evolution sets',
      'seo_title' => 'English Mega Evolution Sets: ETBs, Boxes & Preorders',
      'seo_desc' => 'English Pokémon Mega Evolution sets, factory sealed: Mega Evolution, Phantasmal Flames, Ascended Heroes, Perfect Order, Chaos Rising, Pitch Black, Delta Reign and more.',
      'intro' => 'The English Mega Evolution series opened in 2025 with [Mega Evolution](set:mega-evolution-english-base-set), then [Phantasmal Flames](set:phantasmal-flames) and its Mega Charizard X ex. Since then: [Ascended Heroes](set:ascended-heroes), [Perfect Order](set:perfect-order), [Chaos Rising](set:chaos-rising), [Pitch Black](set:pitch-black), [Delta Reign](set:delta-reign), and [Flowing Fists](set:flowing-fists) on preorder.

English booster boxes hold 36 packs of 10 cards. Each set also has an Elite Trainer Box and, for collectors, a Pokémon Center edition with extra packs and its own promo.',
    ),
    'sv-en' => 
    array (
      'name' => 'Scarlet & Violet (English)',
      'slug' => 'scarlet-violet-english',
      'h1' => 'English Scarlet & Violet sets',
      'seo_title' => 'English Scarlet & Violet Sets: Sealed ETBs & Boxes',
      'seo_desc' => 'Factory-sealed English Scarlet & Violet product: Prismatic Evolutions, 151, Destined Rivals, Surging Sparks, Paldean Fates, Black Bolt and White Flare.',
      'intro' => 'The English Scarlet & Violet era (2023–2025) produced the sets collectors talk about most: [Scarlet & Violet—151](set:scarlet-violet-151), [Paldean Fates](set:paldean-fates), [Prismatic Evolutions](set:prismatic-evolutions) and [Destined Rivals](set:destined-rivals). Special sets like these come without a booster box, so Elite Trainer Boxes, bundles and collections are the sealed way to own them.

The era is over and its product is no longer reprinted at the same pace. Sealed boxes from it are what many collectors are putting away now.',
    ),
    'swsh-en' => 
    array (
      'name' => 'Sword & Shield (English)',
      'slug' => 'sword-shield-english',
      'h1' => 'English Sword & Shield sets',
      'seo_title' => 'Sealed English Sword & Shield: Evolving Skies & More',
      'seo_desc' => 'Out-of-print English Sword & Shield sealed product: Evolving Skies, Fusion Strike, Brilliant Stars, Lost Origin, Silver Tempest, Crown Zenith and Celebrations.',
      'intro' => 'Sword & Shield (2020–2023) is the era of the alternate art: Umbreon VMAX in [Evolving Skies](set:evolving-skies), Lugia V in [Silver Tempest](set:silver-tempest), Gengar VMAX in [Fusion Strike](set:fusion-strike). It is out of print, and its sealed boxes are now collector pieces rather than shop stock.

We list what we can still source sealed. Quantities are small and prices follow the market.',
    ),
    'exstar' => 
    array (
      'name' => 'ex★ (Japanese)',
      'slug' => 'ex-star-japanese',
      'h1' => 'Japanese ex★ series: preorders',
      'seo_title' => 'Japanese Pokémon ex★ Series Preorders',
      'seo_desc' => 'Preorder the first Japanese ex★ booster boxes: Magma Heartbeat, Lightning Impact and Aurora Ripples, out May 21, 2027, sealed from Japan.',
      'intro' => 'The ex★ series is the next chapter of the Japanese Pokémon TCG. Three expansions open it on May 21, 2027: [Magma Heartbeat](set:magma-heartbeat), [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples), at ¥230 for a 5-card pack.

Preorders are invoiced when stock is allocated to us, not when you order. Dates can move, and a preorder we cannot fill is refunded in full.',
    ),
    'swsh' => 
    array (
      'name' => 'Sword & Shield (Japanese)',
      'slug' => 'sword-shield-japanese',
      'h1' => 'Japanese Sword & Shield sets',
      'seo_title' => 'Japanese Sword & Shield Booster Boxes, Sealed',
      'seo_desc' => 'Sealed Japanese Sword & Shield boxes: Eevee Heroes, Blue Sky Stream, VMAX Climax, VSTAR Universe, Lost Abyss and more, sent from Japan.',
      'intro' => 'Japanese Sword & Shield boxes are some of the most sought-after sealed product in the hobby. [Eevee Heroes](set:eevee-heroes-s6a) and [Blue Sky Stream](set:blue-sky-stream-s7r) hold the Japanese versions of the Evolving Skies alternate arts, and high-class sets like [VMAX Climax](set:vmax-climax-s8b), [Shiny Star V](set:shiny-star-v-s4a) and [VSTAR Universe](set:vstar-universe-s12a) pack 10 cards or more into each pack.

None of these are printed any more. Expect small quantities, and check the seal photos on request before buying a high-value box.',
    ),
  ),
  'sets' => 
  array (
    'Aura Seeker (Hadou Seeker)' => 
    array (
      'slug' => 'aura-seeker',
      'series' => 'mega',
      'code' => '',
      'intro' => 'Aura Seeker (Hadou Seeker) is a Japanese Mega Evolution expansion. An upcoming Japanese set of the Mega Evolution series, known in Japan as Hadou Seeker. On our shelf: a booster box, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
    'Storm Emeralda' => 
    array (
      'slug' => 'storm-emeralda',
      'series' => 'mega',
      'code' => 'M6',
      'intro' => 'Storm Emeralda (M6) is a Japanese Mega Evolution expansion from 2026, led by Mega Rayquaza ex. On our shelf: a booster box, an Elite Trainer Box, a factory case, single cards and a accessory. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    '30th Celebration' => 
    array (
      'slug' => '30th-celebration',
      'series' => 'mega',
      'code' => 'M6a',
      'intro' => '30th Celebration (M6a) is a Japanese Mega Evolution special set from 2026, led by Mewtwo ex and Mew ex. It marks the Pokémon franchise’s 30th anniversary; Umbreon ex, Salamence ex and Greninja ex join the line-up, and every pack holds a Pikachu, with 30 different Pikachu rares to find. On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB, Ultra-Premium Collections, a booster bundle, packs and blisters, tins, decks, collection boxes and factory cases. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Abyss Eye' => 
    array (
      'slug' => 'abyss-eye',
      'series' => 'mega',
      'code' => 'M5',
      'intro' => 'Abyss Eye (M5) is a Japanese Mega Evolution expansion from 2026, led by Mega Darkrai ex and Mega Excadrill ex. Its cards reached English in [Pitch Black](set:pitch-black). On our shelf: a booster box, an Elite Trainer Box and single cards. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Ninja Spinner' => 
    array (
      'slug' => 'ninja-spinner',
      'series' => 'mega',
      'code' => 'M4',
      'intro' => 'Ninja Spinner (M4) is a Japanese Mega Evolution expansion from 2026, led by Mega Greninja ex and Mega Floette ex. Its cards reached English in [Chaos Rising](set:chaos-rising). On our shelf: a booster box and single cards. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Nihil Zero' => 
    array (
      'slug' => 'nihil-zero',
      'series' => 'mega',
      'code' => 'M3',
      'intro' => 'Nihil Zero (M3) is a Japanese Mega Evolution expansion from 2026. Its cards reached English in [Perfect Order](set:perfect-order). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Mega Dream ex' => 
    array (
      'slug' => 'mega-dream-ex',
      'series' => 'mega',
      'code' => 'M2a',
      'intro' => 'Mega Dream ex (M2a) is a Japanese Mega Evolution special set from 2025. The special set of the Mega Evolution series, home of the Mega Gengar ex Special Illustration Rare. Its cards reached English in [Ascended Heroes](set:ascended-heroes). On our shelf: a booster box and a single card. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Inferno X' => 
    array (
      'slug' => 'inferno-x',
      'series' => 'mega',
      'code' => 'M2',
      'intro' => 'Inferno X (M2) is a Japanese Mega Evolution expansion from 2025, led by Mega Charizard X ex. Its cards reached English in [Phantasmal Flames](set:phantasmal-flames). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Mega Symphonia' => 
    array (
      'slug' => 'mega-symphonia',
      'series' => 'mega',
      'code' => 'M1S',
      'intro' => 'Mega Symphonia (M1S) is a Japanese Mega Evolution expansion from 2025, led by Mega Gardevoir ex. One of the twin sets that opened the Mega Evolution series in Japan, alongside Mega Brave. Its cards reached English in [Mega Evolution](set:mega-evolution-english-base-set). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Mega Brave' => 
    array (
      'slug' => 'mega-brave',
      'series' => 'mega',
      'code' => 'M1L',
      'intro' => 'Mega Brave (M1L) is a Japanese Mega Evolution expansion from 2025, led by Mega Lucario ex. One of the twin sets that opened the Mega Evolution series in Japan, alongside Mega Symphonia. Its cards reached English in [Mega Evolution](set:mega-evolution-english-base-set). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Glory of Team Rocket' => 
    array (
      'slug' => 'glory-of-team-rocket',
      'series' => 'sv',
      'code' => 'SV10',
      'intro' => 'Glory of Team Rocket (SV10) is a Japanese Scarlet & Violet expansion from 2025, led by Team Rocket’s Pokémon. Its cards reached English in [Destined Rivals](set:destined-rivals). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Heat Wave Arena' => 
    array (
      'slug' => 'heat-wave-arena',
      'series' => 'sv',
      'code' => 'SV9a',
      'intro' => 'Heat Wave Arena (SV9a) is a Japanese Scarlet & Violet expansion from 2025. Its cards reached English in [Destined Rivals](set:destined-rivals). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Terastal Festival ex' => 
    array (
      'slug' => 'terastal-festival-ex',
      'series' => 'sv',
      'code' => 'SV8a',
      'intro' => 'Terastal Festival ex (SV8a) is a Japanese high-class set of the Scarlet & Violet era from 2024, led by Eevee and its evolutions as Terastal Pokémon. Boxes hold 10 packs of 10 cards. Its cards reached English in [Prismatic Evolutions](set:prismatic-evolutions). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    151 => 
    array (
      'slug' => '151',
      'series' => 'sv',
      'code' => 'SV2a',
      'intro' => '151 (SV2a) is a Japanese Scarlet & Violet special set from 2023, led by the original 151 Pokémon, from Bulbasaur to Mew. One of the most collected sets of the Scarlet & Violet era. Its cards reached English in [Scarlet & Violet—151](set:scarlet-violet-151). On our shelf: a booster box and a single card. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Delta Reign' => 
    array (
      'slug' => 'delta-reign',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Delta Reign is an English Mega Evolution expansion. A new English expansion of the Mega Evolution series, with Premium Checklane Blisters featuring Ampharos, Delphox, Keldeo and Xerneas promos. On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle, a Build & Battle Box, packs and blisters and factory cases. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Phantasmal Flames' => 
    array (
      'slug' => 'phantasmal-flames',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Phantasmal Flames is an English Mega Evolution expansion from 2025, led by Mega Charizard X ex. Its cards appeared first in Japan in [Inferno X](set:inferno-x). On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Ascended Heroes' => 
    array (
      'slug' => 'ascended-heroes',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Ascended Heroes is an English Mega Evolution special set from 2026. A special set, so there is no booster box: Elite Trainer Boxes are the way to open it. Its cards appeared first in Japan in [Mega Dream ex](set:mega-dream-ex). On our shelf: an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Perfect Order' => 
    array (
      'slug' => 'perfect-order',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Perfect Order is an English Mega Evolution expansion from 2026. Its cards appeared first in Japan in [Nihil Zero](set:nihil-zero). On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Chaos Rising' => 
    array (
      'slug' => 'chaos-rising',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Chaos Rising is an English Mega Evolution expansion from 2026, led by Mega Greninja ex. Its cards appeared first in Japan in [Ninja Spinner](set:ninja-spinner). On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Pitch Black' => 
    array (
      'slug' => 'pitch-black',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Pitch Black is an English Mega Evolution expansion from 2026, led by Mega Darkrai ex. Its cards appeared first in Japan in [Abyss Eye](set:abyss-eye). On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Mega Evolution' => 
    array (
      'slug' => 'mega-evolution-english-base-set',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Mega Evolution is an English Mega Evolution expansion from 2025, led by Mega Lucario ex and Mega Gardevoir ex. It opened the English Mega Evolution series and brought Mega Pokémon back to the game. Its cards appeared first in Japan in [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia). On our shelf: a booster box, Elite Trainer Boxes, Pokémon Center ETBs and a booster bundle. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Black Bolt' => 
    array (
      'slug' => 'black-bolt',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Black Bolt is an English Scarlet & Violet special set from 2025, led by Zekrom ex. One of the twin Unova special sets, partnered with White Flare; special sets have no booster box. Its cards appeared first in Japan in [Black Bolt (SV11B)](set:black-bolt-sv11b). On our shelf: an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'White Flare' => 
    array (
      'slug' => 'white-flare',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'White Flare is an English Scarlet & Violet special set from 2025, led by Reshiram ex. One of the twin Unova special sets, partnered with Black Bolt; special sets have no booster box. Its cards appeared first in Japan in [White Flare (SV11W)](set:white-flare-sv11w). On our shelf: an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Destined Rivals' => 
    array (
      'slug' => 'destined-rivals',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Destined Rivals is an English Scarlet & Violet expansion from 2025, led by Team Rocket’s Pokémon. One of the most sought-after Scarlet & Violet sets. Its cards appeared first in Japan in [Glory of Team Rocket](set:glory-of-team-rocket) and [Heat Wave Arena](set:heat-wave-arena). On our shelf: a booster box, an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Journey Together' => 
    array (
      'slug' => 'journey-together',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Journey Together is an English Scarlet & Violet expansion from 2025, led by Trainer’s Pokémon. It pairs Pokémon with the Trainers who raise them. Its cards appeared first in Japan in [Battle Partners](set:battle-partners-sv9). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Prismatic Evolutions' => 
    array (
      'slug' => 'prismatic-evolutions',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Prismatic Evolutions is an English Scarlet & Violet special set from 2025, led by Eevee and its evolutions. One of the most in-demand Pokémon sets ever; as a special set it has no booster box. Its cards appeared first in Japan in [Terastal Festival ex](set:terastal-festival-ex). On our shelf: an Elite Trainer Box, a Pokémon Center ETB, an Ultra-Premium Collection and a booster bundle. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Surging Sparks' => 
    array (
      'slug' => 'surging-sparks',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Surging Sparks is an English Scarlet & Violet expansion from 2024, led by Pikachu ex. Its cards appeared first in Japan in [Super Electric Breaker](set:super-electric-breaker-sv8). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Stellar Crown' => 
    array (
      'slug' => 'stellar-crown',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Stellar Crown is an English Scarlet & Violet expansion from 2024, led by Terapagos ex and the Stellar Tera type. Its cards appeared first in Japan in [Stellar Miracle](set:stellar-miracle-sv7). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Shrouded Fable' => 
    array (
      'slug' => 'shrouded-fable',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shrouded Fable is an English Scarlet & Violet special set from 2024, led by Pecharunt ex and the Loyal Three. Its cards appeared first in Japan in [Night Wanderer](set:night-wanderer-sv6a). On our shelf: an Elite Trainer Box and a Pokémon Center ETB. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Twilight Masquerade' => 
    array (
      'slug' => 'twilight-masquerade',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Twilight Masquerade is an English Scarlet & Violet expansion from 2024, led by Ogerpon and its masks. It brought the Kitakami region to the game. Its cards appeared first in Japan in [Mask of Change](set:mask-of-change-sv6). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Temporal Forces' => 
    array (
      'slug' => 'temporal-forces',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Temporal Forces is an English Scarlet & Violet expansion from 2024. It introduced ACE SPEC cards to the Scarlet & Violet era, alongside Ancient and Future Pokémon. Its cards appeared first in Japan in [Wild Force](set:wild-force-sv5k) and [Cyber Judge](set:cyber-judge-sv5m). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Paldean Fates' => 
    array (
      'slug' => 'paldean-fates',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldean Fates is an English Scarlet & Violet special set from 2024, led by shiny Pokémon. Its large shiny subset is what collectors chase. Its cards appeared first in Japan in [Shiny Treasure ex](set:shiny-treasure-ex-sv4a). On our shelf: an Elite Trainer Box and a Pokémon Center ETB. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Scarlet & Violet—151' => 
    array (
      'slug' => 'scarlet-violet-151',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Scarlet & Violet—151 is an English Scarlet & Violet special set from 2023, led by the original 151 Pokémon. One of the most collected English sets of all time; there is no English booster box. Its cards appeared first in Japan in [151](set:151). On our shelf: an Elite Trainer Box, a Pokémon Center ETB, an Ultra-Premium Collection, a booster bundle, a tin and collection boxes. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Obsidian Flames' => 
    array (
      'slug' => 'obsidian-flames',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Obsidian Flames is an English Scarlet & Violet expansion from 2023, led by a Darkness-type Tera Charizard ex. Its cards appeared first in Japan in [Ruler of the Black Flame](set:ruler-of-the-black-flame-sv3). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Paldea Evolved' => 
    array (
      'slug' => 'paldea-evolved',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldea Evolved is an English Scarlet & Violet expansion from 2023, led by the final evolutions of the Paldea starters. Its cards appeared first in Japan in [Clay Burst](set:clay-burst-sv2d) and [Snow Hazard](set:snow-hazard-sv2p). On our shelf: a booster box, an Elite Trainer Box and a Pokémon Center ETB. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Scarlet & Violet Base Set' => 
    array (
      'slug' => 'scarlet-violet-base-set',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Scarlet & Violet Base Set is an English Scarlet & Violet expansion from 2023, led by Koraidon ex and Miraidon ex. It opened the Scarlet & Violet era. Its cards appeared first in Japan in [Scarlet ex](set:scarlet-ex-sv1s) and [Violet ex](set:violet-ex-sv1v). On our shelf: Elite Trainer Boxes. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Crown Zenith' => 
    array (
      'slug' => 'crown-zenith',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Crown Zenith is an English Sword & Shield special set from 2023, led by the Galarian Gallery of full-art cards. It closed the Sword & Shield era. Its cards appeared first in Japan in [VSTAR Universe](set:vstar-universe-s12a). On our shelf: an Elite Trainer Box, a Pokémon Center ETB and collection boxes. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Celebrations' => 
    array (
      'slug' => 'celebrations',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Celebrations is an English Sword & Shield special set from 2021. The Pokémon TCG’s 25th-anniversary set, with a Classic Collection of famous reprints; sealed product is long out of print. On our shelf: an Ultra-Premium Collection. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Black Bolt (Japanese)' => 
    array (
      'slug' => 'black-bolt-sv11b',
      'series' => 'sv',
      'code' => 'SV11B',
      'intro' => 'Black Bolt (Japanese) (SV11B) is a Japanese Scarlet & Violet special set from 2025, led by Zekrom ex. Released with its partner White Flare (SV11W). Its cards reached English in [Black Bolt](set:black-bolt). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'White Flare (Japanese)' => 
    array (
      'slug' => 'white-flare-sv11w',
      'series' => 'sv',
      'code' => 'SV11W',
      'intro' => 'White Flare (Japanese) (SV11W) is a Japanese Scarlet & Violet special set from 2025, led by Reshiram ex. Released with its partner Black Bolt (SV11B). Its cards reached English in [White Flare](set:white-flare). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Battle Partners' => 
    array (
      'slug' => 'battle-partners-sv9',
      'series' => 'sv',
      'code' => 'SV9',
      'intro' => 'Battle Partners (SV9) is a Japanese Scarlet & Violet expansion from 2025, led by Trainer’s Pokémon. Its cards reached English in [Journey Together](set:journey-together). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Super Electric Breaker' => 
    array (
      'slug' => 'super-electric-breaker-sv8',
      'series' => 'sv',
      'code' => 'SV8',
      'intro' => 'Super Electric Breaker (SV8) is a Japanese Scarlet & Violet expansion from 2024, led by Pikachu ex. Its cards reached English in [Surging Sparks](set:surging-sparks). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Paradise Dragona' => 
    array (
      'slug' => 'paradise-dragona-sv7a',
      'series' => 'sv',
      'code' => 'SV7a',
      'intro' => 'Paradise Dragona (SV7a) is a Japanese Scarlet & Violet expansion from 2024. On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Stellar Miracle' => 
    array (
      'slug' => 'stellar-miracle-sv7',
      'series' => 'sv',
      'code' => 'SV7',
      'intro' => 'Stellar Miracle (SV7) is a Japanese Scarlet & Violet expansion from 2024, led by Terapagos ex and the Stellar Tera type. Its cards reached English in [Stellar Crown](set:stellar-crown). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Night Wanderer' => 
    array (
      'slug' => 'night-wanderer-sv6a',
      'series' => 'sv',
      'code' => 'SV6a',
      'intro' => 'Night Wanderer (SV6a) is a Japanese Scarlet & Violet expansion from 2024, led by Pecharunt ex and the Loyal Three. Its cards reached English in [Shrouded Fable](set:shrouded-fable). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Mask of Change' => 
    array (
      'slug' => 'mask-of-change-sv6',
      'series' => 'sv',
      'code' => 'SV6',
      'intro' => 'Mask of Change (SV6) is a Japanese Scarlet & Violet expansion from 2024, led by Ogerpon and its masks. Its cards reached English in [Twilight Masquerade](set:twilight-masquerade). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Crimson Haze' => 
    array (
      'slug' => 'crimson-haze-sv5a',
      'series' => 'sv',
      'code' => 'SV5a',
      'intro' => 'Crimson Haze (SV5a) is a Japanese Scarlet & Violet expansion from 2024. On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Wild Force' => 
    array (
      'slug' => 'wild-force-sv5k',
      'series' => 'sv',
      'code' => 'SV5K',
      'intro' => 'Wild Force (SV5K) is a Japanese Scarlet & Violet expansion from 2024. The twin of Cyber Judge. Its cards reached English in [Temporal Forces](set:temporal-forces). On our shelf: a booster box. Bought in Japan, kept sealed, sent tracked.',
    ),
    'Cyber Judge' => 
    array (
      'slug' => 'cyber-judge-sv5m',
      'series' => 'sv',
      'code' => 'SV5M',
      'intro' => 'Cyber Judge (SV5M) is a Japanese Scarlet & Violet expansion from 2024. The twin of Wild Force. Its cards reached English in [Temporal Forces](set:temporal-forces). On our shelf: a booster box. Japanese edition, bought through Japanese distribution and sent straight from Japan.',
    ),
    'Shiny Treasure ex' => 
    array (
      'slug' => 'shiny-treasure-ex-sv4a',
      'series' => 'sv',
      'code' => 'SV4a',
      'intro' => 'Shiny Treasure ex (SV4a) is a Japanese high-class set of the Scarlet & Violet era from 2023, led by shiny Pokémon. Boxes hold 10 packs of 10 cards. Its cards reached English in [Paldean Fates](set:paldean-fates). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Ancient Roar' => 
    array (
      'slug' => 'ancient-roar-sv4k',
      'series' => 'sv',
      'code' => 'SV4K',
      'intro' => 'Ancient Roar (SV4K) is a Japanese Scarlet & Violet expansion from 2023, led by Ancient Paradox Pokémon. The twin of Future Flash. Its cards reached English in [Paradox Rift](set:paradox-rift). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Future Flash' => 
    array (
      'slug' => 'future-flash-sv4m',
      'series' => 'sv',
      'code' => 'SV4M',
      'intro' => 'Future Flash (SV4M) is a Japanese Scarlet & Violet expansion from 2023, led by Future Paradox Pokémon. The twin of Ancient Roar. Its cards reached English in [Paradox Rift](set:paradox-rift). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Raging Surf' => 
    array (
      'slug' => 'raging-surf-sv3a',
      'series' => 'sv',
      'code' => 'SV3a',
      'intro' => 'Raging Surf (SV3a) is a Japanese Scarlet & Violet expansion from 2023. On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Ruler of the Black Flame' => 
    array (
      'slug' => 'ruler-of-the-black-flame-sv3',
      'series' => 'sv',
      'code' => 'SV3',
      'intro' => 'Ruler of the Black Flame (SV3) is a Japanese Scarlet & Violet expansion from 2023, led by a Darkness-type Tera Charizard ex. Its cards reached English in [Obsidian Flames](set:obsidian-flames). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Clay Burst' => 
    array (
      'slug' => 'clay-burst-sv2d',
      'series' => 'sv',
      'code' => 'SV2D',
      'intro' => 'Clay Burst (SV2D) is a Japanese Scarlet & Violet expansion from 2023. The twin of Snow Hazard. Its cards reached English in [Paldea Evolved](set:paldea-evolved). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Snow Hazard' => 
    array (
      'slug' => 'snow-hazard-sv2p',
      'series' => 'sv',
      'code' => 'SV2P',
      'intro' => 'Snow Hazard (SV2P) is a Japanese Scarlet & Violet expansion from 2023. The twin of Clay Burst. Its cards reached English in [Paldea Evolved](set:paldea-evolved). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Triplet Beat' => 
    array (
      'slug' => 'triplet-beat-sv1a',
      'series' => 'sv',
      'code' => 'SV1a',
      'intro' => 'Triplet Beat (SV1a) is a Japanese Scarlet & Violet expansion from 2023. On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Violet ex' => 
    array (
      'slug' => 'violet-ex-sv1v',
      'series' => 'sv',
      'code' => 'SV1V',
      'intro' => 'Violet ex (SV1V) is a Japanese Scarlet & Violet expansion from 2023, led by Miraidon ex. One of the twin sets that opened the Scarlet & Violet era. Its cards reached English in [Scarlet & Violet Base Set](set:scarlet-violet-base-set). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Scarlet ex' => 
    array (
      'slug' => 'scarlet-ex-sv1s',
      'series' => 'sv',
      'code' => 'SV1S',
      'intro' => 'Scarlet ex (SV1S) is a Japanese Scarlet & Violet expansion from 2023, led by Koraidon ex. One of the twin sets that opened the Scarlet & Violet era. Its cards reached English in [Scarlet & Violet Base Set](set:scarlet-violet-base-set). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'VSTAR Universe' => 
    array (
      'slug' => 'vstar-universe-s12a',
      'series' => 'swsh',
      'code' => 'S12a',
      'intro' => 'VSTAR Universe (S12a) is a Japanese high-class set of the Sword & Shield era from 2022. The high-class set that closed Sword & Shield in Japan: 10 packs of 10 cards a box, with some of the most collected Japanese alternate arts. Its cards reached English in [Crown Zenith](set:crown-zenith). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Lost Abyss' => 
    array (
      'slug' => 'lost-abyss-s11',
      'series' => 'swsh',
      'code' => 'S11',
      'intro' => 'Lost Abyss (S11) is a Japanese Sword & Shield expansion from 2022, led by Giratina VSTAR and the Lost Zone. Its cards reached English in [Lost Origin](set:lost-origin). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Pokémon GO' => 
    array (
      'slug' => 'pokemon-go-s10b',
      'series' => 'swsh',
      'code' => 'S10b',
      'intro' => 'Pokémon GO (S10b) is a Japanese Sword & Shield special set from 2022. Based on the Pokémon GO mobile game. Its cards reached English in [Pokémon GO (English)](set:pokemon-go-english). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Eevee Heroes' => 
    array (
      'slug' => 'eevee-heroes-s6a',
      'series' => 'swsh',
      'code' => 'S6a',
      'intro' => 'Eevee Heroes (S6a) is a Japanese Sword & Shield expansion from 2021, led by Eevee and its evolutions. Its alternate arts are among the most valuable of the era, and sealed boxes are now highly collectible. Its cards reached English in [Evolving Skies](set:evolving-skies). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Flowing Fists' => 
    array (
      'slug' => 'flowing-fists',
      'series' => 'mega-en',
      'code' => 'ME07',
      'intro' => 'Flowing Fists (ME07) is an English Mega Evolution expansion. The next English Mega Evolution expansion, due February 6, 2027, with prerelease events from January 23. On our shelf: booster boxes, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle, a Build & Battle Box, packs and blisters and factory cases, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
    'Paradox Rift' => 
    array (
      'slug' => 'paradox-rift',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paradox Rift is an English Scarlet & Violet expansion from 2023, led by Roaring Moon ex and Iron Valiant ex. It introduced Ancient and Future Paradox Pokémon. Its cards appeared first in Japan in [Ancient Roar](set:ancient-roar-sv4k) and [Future Flash](set:future-flash-sv4m). On our shelf: a booster box, Elite Trainer Boxes and a Pokémon Center ETB. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Evolving Skies' => 
    array (
      'slug' => 'evolving-skies',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Evolving Skies is an English Sword & Shield expansion from 2021, led by Umbreon VMAX, Rayquaza VMAX and the Eeveelutions. The most sought-after English Sword & Shield set; sealed boxes are collector pieces now. Its cards appeared first in Japan in [Eevee Heroes](set:eevee-heroes-s6a) and [Blue Sky Stream](set:blue-sky-stream-s7r). On our shelf: a booster box and an Elite Trainer Box. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Lost Origin' => 
    array (
      'slug' => 'lost-origin',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Lost Origin is an English Sword & Shield expansion from 2022, led by Giratina VSTAR. With a Trainer Gallery subset of character art. Its cards appeared first in Japan in [Lost Abyss](set:lost-abyss-s11) and [Dark Phantasma](set:dark-phantasma-s10a). On our shelf: a booster box and an Elite Trainer Box. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Brilliant Stars' => 
    array (
      'slug' => 'brilliant-stars',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Brilliant Stars is an English Sword & Shield expansion from 2022, led by Charizard VSTAR and Arceus VSTAR. It introduced Pokémon VSTAR and the first Trainer Gallery. Its cards appeared first in Japan in [Star Birth](set:star-birth-s9). On our shelf: a booster box and an Elite Trainer Box. Every English box ships in its factory shrink wrap, boxed with corner protection.',
    ),
    'Silver Tempest' => 
    array (
      'slug' => 'silver-tempest',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Silver Tempest is an English Sword & Shield expansion from 2022, led by Lugia VSTAR. Its Lugia V alternate art is one of the most valuable modern cards. Its cards appeared first in Japan in [Paradigm Trigger](set:paradigm-trigger-s12) and [Incandescent Arcana](set:incandescent-arcana-s11a). On our shelf: a booster box and an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Astral Radiance' => 
    array (
      'slug' => 'astral-radiance',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Astral Radiance is an English Sword & Shield expansion from 2022, led by Origin Forme Dialga VSTAR and Palkia VSTAR. It brought Hisui and the first Radiant Pokémon. Its cards appeared first in Japan in [Battle Region](set:battle-region-s9a). On our shelf: a booster box and an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Fusion Strike' => 
    array (
      'slug' => 'fusion-strike',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Fusion Strike is an English Sword & Shield expansion from 2021, led by Mew VMAX and Gengar VMAX. The largest English Sword & Shield set. Its cards appeared first in Japan in [Fusion Arts](set:fusion-arts-s8). On our shelf: a booster box and an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Chilling Reign' => 
    array (
      'slug' => 'chilling-reign',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Chilling Reign is an English Sword & Shield expansion from 2021, led by Ice Rider and Shadow Rider Calyrex. With the Galarian legendary birds. On our shelf: an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Battle Styles' => 
    array (
      'slug' => 'battle-styles',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Battle Styles is an English Sword & Shield expansion from 2021, led by Single Strike and Rapid Strike Urshifu VMAX. It introduced Single Strike and Rapid Strike Pokémon. On our shelf: a booster box and an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Shining Fates' => 
    array (
      'slug' => 'shining-fates',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shining Fates is an English Sword & Shield special set from 2021, led by the Shiny Vault, with Shiny Charizard VMAX. A special set with no booster box. Its cards appeared first in Japan in [Shiny Star V](set:shiny-star-v-s4a). On our shelf: an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Pokémon GO (English)' => 
    array (
      'slug' => 'pokemon-go-english',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Pokémon GO (English) is an English Sword & Shield special set from 2022, led by Radiant Charizard and Mewtwo VSTAR. Based on the mobile game. Its cards appeared first in Japan in [Pokémon GO](set:pokemon-go-s10b). On our shelf: an Elite Trainer Box. Factory sealed, checked on arrival and checked again before it leaves Japan.',
    ),
    'Shiny Star V' => 
    array (
      'slug' => 'shiny-star-v-s4a',
      'series' => 'swsh',
      'code' => 'S4a',
      'intro' => 'Shiny Star V (S4a) is a Japanese high-class set of the Sword & Shield era from 2020, led by shiny Pokémon. Boxes hold 10 packs of 10 cards. Its cards reached English in [Shining Fates](set:shining-fates). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'VMAX Climax' => 
    array (
      'slug' => 'vmax-climax-s8b',
      'series' => 'swsh',
      'code' => 'S8b',
      'intro' => 'VMAX Climax (S8b) is a Japanese high-class set of the Sword & Shield era from 2021, led by Pokémon VMAX and Character Rare cards. Boxes hold 10 packs of 11 cards. On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Star Birth' => 
    array (
      'slug' => 'star-birth-s9',
      'series' => 'swsh',
      'code' => 'S9',
      'intro' => 'Star Birth (S9) is a Japanese Sword & Shield expansion from 2022, led by Charizard VSTAR and Arceus VSTAR. It introduced Pokémon VSTAR in Japan. Its cards reached English in [Brilliant Stars](set:brilliant-stars). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'Battle Region' => 
    array (
      'slug' => 'battle-region-s9a',
      'series' => 'swsh',
      'code' => 'S9a',
      'intro' => 'Battle Region (S9a) is a Japanese Sword & Shield expansion from 2022. Its cards reached English in [Astral Radiance](set:astral-radiance). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Dark Phantasma' => 
    array (
      'slug' => 'dark-phantasma-s10a',
      'series' => 'swsh',
      'code' => 'S10a',
      'intro' => 'Dark Phantasma (S10a) is a Japanese Sword & Shield expansion from 2022. Its cards reached English in [Lost Origin](set:lost-origin). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Incandescent Arcana' => 
    array (
      'slug' => 'incandescent-arcana-s11a',
      'series' => 'swsh',
      'code' => 'S11a',
      'intro' => 'Incandescent Arcana (S11a) is a Japanese Sword & Shield expansion from 2022. Its cards reached English in [Silver Tempest](set:silver-tempest). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Paradigm Trigger' => 
    array (
      'slug' => 'paradigm-trigger-s12',
      'series' => 'swsh',
      'code' => 'S12',
      'intro' => 'Paradigm Trigger (S12) is a Japanese Sword & Shield expansion from 2022, led by Lugia VSTAR. Its cards reached English in [Silver Tempest](set:silver-tempest). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Fusion Arts' => 
    array (
      'slug' => 'fusion-arts-s8',
      'series' => 'swsh',
      'code' => 'S8',
      'intro' => 'Fusion Arts (S8) is a Japanese Sword & Shield expansion from 2021, led by Mew VMAX. Its cards reached English in [Fusion Strike](set:fusion-strike). On our shelf: a booster box. Japanese boxes from these years are out of print, so each sealed one we sell is harder to replace than the last.',
    ),
    'Blue Sky Stream' => 
    array (
      'slug' => 'blue-sky-stream-s7r',
      'series' => 'swsh',
      'code' => 'S7R',
      'intro' => 'Blue Sky Stream (S7R) is a Japanese Sword & Shield expansion from 2021, led by Rayquaza VMAX and the Dragon types. One of the most valuable sealed Japanese boxes of the era. Its cards reached English in [Evolving Skies](set:evolving-skies). On our shelf: a booster box. Sealed Japanese stock of this age is getting scarce: we check every seal and corner before it ships.',
    ),
    'MEGA x MEGA Parade' => 
    array (
      'slug' => 'mega-x-mega-parade-m7a',
      'series' => 'mega',
      'code' => 'M7a',
      'intro' => 'MEGA x MEGA Parade (M7a) is a Japanese high-class set of the Mega Evolution era. A high-class pack of the Mega Evolution series, reported for February 19, 2027 but not yet confirmed. On our shelf: a booster box, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
    'Magma Heartbeat' => 
    array (
      'slug' => 'magma-heartbeat',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Magma Heartbeat is a Japanese ex★ expansion. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Lightning Impact and Aurora Ripples; packs cost ¥230 for 5 cards. On our shelf: a booster box, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
    'Lightning Impact' => 
    array (
      'slug' => 'lightning-impact',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Lightning Impact is a Japanese ex★ expansion. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Magma Heartbeat and Aurora Ripples; packs cost ¥230 for 5 cards. On our shelf: a booster box, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
    'Aurora Ripples' => 
    array (
      'slug' => 'aurora-ripples',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Aurora Ripples is a Japanese ex★ expansion. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Magma Heartbeat and Lightning Impact; packs cost ¥230 for 5 cards. On our shelf: a booster box, all on preorder. Preorders are invoiced only when stock is allocated to us, and release dates can move; if we cannot fill yours, you get a full refund.',
    ),
  ),
  'collections' => 
  array (
    0 => 
    array (
      'slug' => 'charizard-pokemon-cards',
      'title' => 'Charizard Pokémon cards',
      'h1' => 'Charizard cards and Charizard boxes',
      'match' => 'charizard',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Charizard Pokémon Cards & Sealed Boxes',
      'seo_desc' => 'Charizard Pokémon cards and the sealed boxes they come from, Japanese and English: Charizard ex, Mega Charizard ex and more, from Japan.',
      'intro' => 'Charizard has been the card collectors want most since 1999, and its rarest print is usually the most expensive card of any set it appears in. Here is every Charizard product on our shelf: singles, and the boxes and collections built around it, such as [Obsidian Flames](set:obsidian-flames), [Phantasmal Flames](set:phantasmal-flames) and [Scarlet & Violet—151](set:scarlet-violet-151).',
    ),
    1 => 
    array (
      'slug' => 'pikachu-pokemon-cards',
      'title' => 'Pikachu Pokémon cards',
      'h1' => 'Pikachu cards and Pikachu products',
      'match' => 'pikachu',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pikachu Pokémon Cards & Boxes from Japan',
      'seo_desc' => 'Pikachu Pokémon cards and sealed products: Pikachu ex chase cards, 30th Celebration and Surging Sparks product, shipped from Japan.',
      'intro' => 'Pikachu is the face of Pokémon and the star of [30th Celebration](set:30th-celebration), where every pack holds a Pikachu. Here are the Pikachu cards and the Pikachu-led sealed products we stock, including [Surging Sparks](set:surging-sparks) and its Japanese counterpart [Super Electric Breaker](set:super-electric-breaker-sv8).',
    ),
    2 => 
    array (
      'slug' => 'gengar-pokemon-cards',
      'title' => 'Gengar Pokémon cards',
      'h1' => 'Gengar cards and boxes',
      'match' => 'gengar',
      'ids' => 
      array (
        0 => 'mega-dream-ex-m2a-booster-box',
      ),
      'cond' => '',
      'seo_title' => 'Gengar Pokémon Cards: Mega Gengar ex & More',
      'seo_desc' => 'Gengar Pokémon cards and sealed product: the Mega Gengar ex Special Illustration Rare and the Mega Dream ex box it comes from.',
      'intro' => 'Gengar has a devoted following, and its Mega Gengar ex Special Illustration Rare from [Mega Dream ex](set:mega-dream-ex) is one of the chase cards of the Mega Evolution series. Here is the Gengar on our shelf.',
    ),
    3 => 
    array (
      'slug' => 'psa-graded-pokemon-cards',
      'title' => 'PSA graded Pokémon cards',
      'h1' => 'PSA graded Pokémon cards',
      'match' => '',
      'ids' => 
      array (
      ),
      'cond' => 'Graded',
      'seo_title' => 'PSA Graded Pokémon Cards from Japan',
      'seo_desc' => 'PSA graded Pokémon cards, shipped exactly as sealed by the grader. Look up every certification number before you buy.',
      'intro' => 'Graded slabs ship as the grader sealed them, wrapped and boxed. Every PSA slab carries a certification number you can check on PSA’s website. New to grades? Read our [grading guide](guide:pokemon-card-grading-guide).',
    ),
    4 => 
    array (
      'slug' => 'pokemon-center-elite-trainer-boxes',
      'title' => 'Pokémon Center Elite Trainer Boxes',
      'h1' => 'Pokémon Center Elite Trainer Boxes',
      'match' => 'pokémon center elite trainer',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Center Elite Trainer Boxes, Factory Sealed',
      'seo_desc' => 'Pokémon Center ETBs with extra packs and an exclusive promo, factory sealed: the edition collectors keep, shipped from Japan.',
      'intro' => 'The Pokémon Center edition of each Elite Trainer Box has more packs than the standard box and a promo of its own, and it is printed in smaller numbers. For a sealed collection it is the ETB to own. [How it compares with the standard ETB](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box).',
    ),
    5 => 
    array (
      'slug' => 'pokemon-ultra-premium-collections',
      'title' => 'Pokémon Ultra-Premium Collections',
      'h1' => 'Pokémon Ultra-Premium Collections',
      'match' => 'ultra-premium,super-premium,upc —',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Ultra-Premium Collections, Sealed',
      'seo_desc' => 'Sealed Pokémon Ultra-Premium Collections: foil promos, collector pieces and packs in presentation boxes, from 151 to Celebrations.',
      'intro' => 'Ultra-Premium Collections are the largest boxes Pokémon makes: several foil promos, a collector piece such as a metal card or coin, and a stack of packs. They are bought to display as much as to open.',
    ),
    6 => 
    array (
      'slug' => 'english-pokemon-booster-boxes',
      'title' => 'English Pokémon booster boxes',
      'h1' => 'English Pokémon booster boxes',
      'match' => 'booster display box,factory-sealed booster case',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'English Pokémon Booster Boxes: 36-Pack Displays',
      'seo_desc' => 'Sealed English Pokémon booster boxes of 36 packs, and factory cases, from the newest Mega Evolution sets back to Sword & Shield.',
      'intro' => 'English booster displays hold 36 packs of 10 cards. They are the cheapest way to open an English set, and out-of-print displays are the core of many sealed collections.',
    ),
    7 => 
    array (
      'slug' => 'japanese-pokemon-booster-boxes',
      'title' => 'Japanese Pokémon booster boxes',
      'h1' => 'Japanese Pokémon booster boxes',
      'match' => ') booster box',
      'ids' => 
      array (
        0 => '30th-celebration-m6a-booster-box',
        1 => 'storm-emeralda-m6-booster-box',
        2 => 'heat-wave-arena-sv9a-booster-box',
        3 => 'glory-of-team-rocket-sv10-booster-box',
        4 => '151-booster-box',
        5 => 'aura-seeker-booster-box',
        6 => 'mega-dream-ex-m2a-booster-box',
        7 => 'inferno-x-booster-box',
        8 => 'mega-symphonia-booster-box',
        9 => 'mega-brave-booster-box',
        10 => 'abyss-eye-m5-booster-box',
        11 => 'ninja-spinner-m4-booster-box',
        12 => 'nihil-zero-booster-box',
        13 => 'terastal-festival-booster-box',
        14 => 'storm-emeralda-booster-box-case-12-ct',
      ),
      'cond' => '',
      'seo_title' => 'Japanese Pokémon Booster Boxes, Sealed from Japan',
      'seo_desc' => 'Sealed Japanese Pokémon booster boxes from Japan: new Mega Evolution sets, 151, Shiny Treasure ex and out-of-print Sword & Shield boxes.',
      'intro' => 'Japan prints every Pokémon set first. Japanese boxes are smaller (usually 30 packs of 5 cards), cost less to open, and their cards are prized for print quality. Every box here is bought in Japan and sent sealed. Read [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards).',
    ),
    8 => 
    array (
      'slug' => 'pokemon-booster-bundles',
      'title' => 'Pokémon booster bundles',
      'h1' => 'Pokémon booster bundles',
      'match' => 'booster bundle',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Booster Bundles: 6 Sealed Packs',
      'seo_desc' => 'Pokémon booster bundles of 6 sealed packs, for sets with and without booster boxes, shipped tracked from Japan.',
      'intro' => 'A booster bundle is six packs of one set in a small sealed box: the way to collect special sets that have no booster box, and a lighter alternative to a display.',
    ),
    9 => 
    array (
      'slug' => 'pokemon-tins',
      'title' => 'Pokémon tins & mini tins',
      'h1' => 'Pokémon tins and mini tins',
      'match' => 'tin collection,ex tin,forces tin',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Tins & Mini Tins, Sealed',
      'seo_desc' => 'Sealed Pokémon tins and mini tins with booster packs and promo cards, shipped from Japan.',
      'intro' => 'Tins pair packs with a featured promo in a metal case that stacks neatly on a shelf. Mini tins come in sets of artwork designs that collectors like to keep together.',
    ),
    10 => 
    array (
      'slug' => 'pokemon-build-and-battle-boxes',
      'title' => 'Pokémon Build & Battle Boxes',
      'h1' => 'Pokémon Build & Battle Boxes',
      'match' => 'build & battle',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Build & Battle Boxes, Sealed',
      'seo_desc' => 'Pokémon Build & Battle Boxes: the prerelease kit with 4 packs, a 40-card deck and a stamped promo, factory sealed.',
      'intro' => 'The Build & Battle Box is the prerelease kit of each English set: four packs, a ready 40-card deck and a promo stamped for the prerelease. Collectors keep the promo; players use the deck.',
    ),
    11 => 
    array (
      'slug' => 'pokemon-booster-packs-and-blisters',
      'title' => 'Pokémon booster packs & blisters',
      'h1' => 'Pokémon booster packs and blisters',
      'match' => 'blister,booster pack',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Booster Packs & Blisters, Sealed',
      'seo_desc' => 'Sealed Pokémon booster packs, sleeved packs and blisters with promos, from sealed stock, shipped from Japan.',
      'intro' => 'Single packs and blisters are the low-cost way into a set. Blisters add a promo card and a coin; every pack comes from sealed stock and is never weighed or picked.',
    ),
    12 => 
    array (
      'slug' => 'one-piece-booster-boxes',
      'title' => 'One Piece booster boxes',
      'h1' => 'One Piece Card Game booster boxes',
      'match' => 'one piece op,one piece eb,one piece prb,one piece peb',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'One Piece Card Game Booster Boxes, Sealed',
      'seo_desc' => 'Sealed One Piece Card Game booster boxes, extra boosters and premium boosters, from OP-01 Romance Dawn to the newest sets.',
      'intro' => 'Every One Piece Card Game box on our shelf, from the first set, OP-01 Romance Dawn, to the newest releases, plus extra boosters and premium boosters. See [every One Piece set in order](guide:one-piece-card-game-sets-in-order).',
    ),
    13 => 
    array (
      'slug' => 'one-piece-starter-decks',
      'title' => 'One Piece starter decks',
      'h1' => 'One Piece Card Game starter decks',
      'match' => 'one piece st-',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'One Piece Starter Decks: Ready to Play',
      'seo_desc' => 'One Piece Card Game starter decks, ready to play, English and Japanese, shipped from Japan.',
      'intro' => 'Starter decks are complete 50-card decks with a Leader card, ready to play out of the box. Each is built around one character and colour; they are also how many collectors pick up a particular Leader.',
    ),
  ),
  'guides' => 
  array (
    0 => 
    array (
      'slug' => 'japanese-pokemon-cards',
      'title' => 'Japanese vs English Pokémon cards: the differences that matter to collectors',
      'seo_title' => 'Japanese vs English Pokémon Cards: Differences & Value',
      'seo_desc' => 'How Japanese and English Pokémon cards differ: release dates, pack sizes, rarity codes, print and value, plus a table of which Japanese set became which English set.',
      'body' => 'Every Pokémon card begins life in Japan. Japanese sets are designed and released first, and English sets follow, often months later and often in a different shape. If you collect seriously, sooner or later you will want to know which version to buy.

**In short:** Japanese sets come out first, cost less per pack, are printed to a standard many collectors prefer and use their own rarity codes. English cards are the ones legal in official tournaments outside Japan and are usually easier to resell in English-speaking markets. Neither is "better". They are two collections of the same artwork.

## Release timing

Japan releases a set first; the English version follows, typically a few months later. Japanese sets are often combined or split for English. Two small Japanese sets can become one English set, and a Japanese special set may be joined by extra cards. That is why Japanese boxes are where collectors go to own a set\'s art before anyone else.

## Packs and boxes

- **Japanese main expansions:** 30 packs of 5 cards per box.
- **Japanese high-class and special sets:** fewer, bigger packs. [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) and [Terastal Festival ex](set:terastal-festival-ex) have 10 packs of 10 cards.
- **English expansions:** 36 packs of 10 cards per display.
- **English special sets** (such as [Prismatic Evolutions](set:prismatic-evolutions) or [Scarlet & Violet—151](set:scarlet-violet-151)) have no booster box at all; you collect them through Elite Trainer Boxes, bundles and collections.

## Rarity codes

English cards show rarity as symbols; Japanese cards print a code beside the card number.

| Japanese code | English name |
| --- | --- |
| C / U / R | Common / Uncommon / Rare |
| RR | Double Rare (most Pokémon ex) |
| AR | Illustration Rare |
| SR | Ultra Rare (full-art ex and Supporters) |
| SAR | Special Illustration Rare |
| UR | Hyper Rare (gold) |

Our [rarity guide](guide:pokemon-card-rarities) shows the English symbols in full.

## Print and feel

Japanese cards use a different card stock and finish, and many collectors find their centring and print consistency better. Holo patterns can differ between the two languages. The card size is the same: 63 × 88 mm.

## Play

Outside Japan, official Play! Pokémon tournaments accept English and other Western-language cards, not Japanese ones. For play at home or among friends, a Japanese card works exactly like its English counterpart.

## Value

There is no rule that one language is worth more. English cards have a larger resale market in the US and UK; Japanese cards are prized for print quality and, for some sets, for exclusive cards and promos. Check recent sold prices in the language and grade you own. Our [card value guide](guide:pokemon-card-values) shows how.

## Which Japanese set became which English set

| Japanese set | English set |
| --- | --- |
| [Abyss Eye (M5)](set:abyss-eye) | [Pitch Black](set:pitch-black) |
| [Ninja Spinner (M4)](set:ninja-spinner) | [Chaos Rising](set:chaos-rising) |
| [Nihil Zero (M3)](set:nihil-zero) | [Perfect Order](set:perfect-order) |
| [Mega Dream ex (M2a)](set:mega-dream-ex) | [Ascended Heroes](set:ascended-heroes) |
| [Inferno X (M2)](set:inferno-x) | [Phantasmal Flames](set:phantasmal-flames) |
| [Mega Symphonia (M1S)](set:mega-symphonia) | [Mega Evolution](set:mega-evolution-english-base-set) |
| [Mega Brave (M1L)](set:mega-brave) | [Mega Evolution](set:mega-evolution-english-base-set) |
| [Glory of Team Rocket (SV10)](set:glory-of-team-rocket) | [Destined Rivals](set:destined-rivals) |
| [Heat Wave Arena (SV9a)](set:heat-wave-arena) | [Destined Rivals](set:destined-rivals) |
| [Terastal Festival ex (SV8a)](set:terastal-festival-ex) | [Prismatic Evolutions](set:prismatic-evolutions) |
| [151 (SV2a)](set:151) | [Scarlet & Violet—151](set:scarlet-violet-151) |
| [Black Bolt (SV11B)](set:black-bolt-sv11b) | [Black Bolt](set:black-bolt) |
| [White Flare (SV11W)](set:white-flare-sv11w) | [White Flare](set:white-flare) |
| [Battle Partners (SV9)](set:battle-partners-sv9) | [Journey Together](set:journey-together) |
| [Super Electric Breaker (SV8)](set:super-electric-breaker-sv8) | [Surging Sparks](set:surging-sparks) |
| [Stellar Miracle (SV7)](set:stellar-miracle-sv7) | [Stellar Crown](set:stellar-crown) |
| [Night Wanderer (SV6a)](set:night-wanderer-sv6a) | [Shrouded Fable](set:shrouded-fable) |
| [Mask of Change (SV6)](set:mask-of-change-sv6) | [Twilight Masquerade](set:twilight-masquerade) |
| [Wild Force (SV5K)](set:wild-force-sv5k) | [Temporal Forces](set:temporal-forces) |
| [Cyber Judge (SV5M)](set:cyber-judge-sv5m) | [Temporal Forces](set:temporal-forces) |
| [Shiny Treasure ex (SV4a)](set:shiny-treasure-ex-sv4a) | [Paldean Fates](set:paldean-fates) |
| [Ancient Roar (SV4K)](set:ancient-roar-sv4k) | [Paradox Rift](set:paradox-rift) |
| [Future Flash (SV4M)](set:future-flash-sv4m) | [Paradox Rift](set:paradox-rift) |
| [Ruler of the Black Flame (SV3)](set:ruler-of-the-black-flame-sv3) | [Obsidian Flames](set:obsidian-flames) |
| [Clay Burst (SV2D)](set:clay-burst-sv2d) | [Paldea Evolved](set:paldea-evolved) |
| [Snow Hazard (SV2P)](set:snow-hazard-sv2p) | [Paldea Evolved](set:paldea-evolved) |
| [Violet ex (SV1V)](set:violet-ex-sv1v) | [Scarlet & Violet Base Set](set:scarlet-violet-base-set) |
| [Scarlet ex (SV1S)](set:scarlet-ex-sv1s) | [Scarlet & Violet Base Set](set:scarlet-violet-base-set) |
| [VSTAR Universe (S12a)](set:vstar-universe-s12a) | [Crown Zenith](set:crown-zenith) |
| [Lost Abyss (S11)](set:lost-abyss-s11) | [Lost Origin](set:lost-origin) |
| [Pokémon GO (S10b)](set:pokemon-go-s10b) | [Pokémon GO (English)](set:pokemon-go-english) |
| [Eevee Heroes (S6a)](set:eevee-heroes-s6a) | [Evolving Skies](set:evolving-skies) |
| [Shiny Star V (S4a)](set:shiny-star-v-s4a) | [Shining Fates](set:shining-fates) |
| [Star Birth (S9)](set:star-birth-s9) | [Brilliant Stars](set:brilliant-stars) |
| [Battle Region (S9a)](set:battle-region-s9a) | [Astral Radiance](set:astral-radiance) |
| [Dark Phantasma (S10a)](set:dark-phantasma-s10a) | [Lost Origin](set:lost-origin) |
| [Incandescent Arcana (S11a)](set:incandescent-arcana-s11a) | [Silver Tempest](set:silver-tempest) |
| [Paradigm Trigger (S12)](set:paradigm-trigger-s12) | [Silver Tempest](set:silver-tempest) |
| [Fusion Arts (S8)](set:fusion-arts-s8) | [Fusion Strike](set:fusion-strike) |
| [Blue Sky Stream (S7R)](set:blue-sky-stream-s7r) | [Evolving Skies](set:evolving-skies) |

## Buying Japanese cards from Japan

Every Japanese box we sell is bought through Japanese distribution and sent in its factory wrap. Browse our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes), or the [Japanese Mega Evolution sets](set:mega-evolution).',
      'updated' => '2026-12-24',
    ),
    1 => 
    array (
      'slug' => 'best-pokemon-packs-to-buy',
      'title' => 'The best Pokémon booster boxes to buy: to open, and to keep sealed',
      'seo_title' => 'Best Pokémon Booster Boxes to Buy: Open or Keep Sealed',
      'seo_desc' => 'Which Pokémon booster boxes and sets to buy, whether you want to open them for chase cards or keep them sealed, from Japanese 30th Celebration to Evolving Skies.',
      'body' => '"Best" depends on what you want from a box. Opening for chase cards and putting a box away sealed are different hobbies, and the best box for one is rarely the best for the other. Here is how we think about it, set by set.

**In short:** to open, choose a set whose chase cards you love, in the language you collect, and prefer Japanese boxes for the lower cost per pack. To keep sealed, choose sets with lasting appeal (anniversaries, Eeveelutions, Charizard, the original 151) and buy them once the print run is clearly ending.

## Best to open right now

- **[30th Celebration](set:30th-celebration) (Japanese, M6a).** The anniversary set: every pack holds a Pikachu, with 30 different Pikachu rares, and Mewtwo ex and Mew ex lead the set. It is the most fun box of the year to open.
- **[Storm Emeralda](set:storm-emeralda) (Japanese, M6).** Mega Rayquaza ex is the chase, and Japanese 30-pack boxes keep the cost per pack low.
- **[Mega Dream ex](set:mega-dream-ex) (Japanese, M2a).** The Mega Evolution special set, with the Mega Gengar ex Special Illustration Rare as its headline card.
- **[Phantasmal Flames](set:phantasmal-flames) (English).** Mega Charizard X ex makes it the English Mega Evolution set people open first.

## Best to keep sealed

- **[151](set:151) (Japanese) and [Scarlet & Violet—151](set:scarlet-violet-151).** The original 151 Pokémon have the widest appeal of any modern set.
- **[Prismatic Evolutions](set:prismatic-evolutions) and [Terastal Festival ex](set:terastal-festival-ex).** Eevee sets have a long record of lasting demand.
- **[Evolving Skies](set:evolving-skies) and [Eevee Heroes](set:eevee-heroes-s6a).** Out of print and famous for their alternate arts; sealed boxes are already collector pieces.
- **[Celebrations](set:celebrations).** The 25th-anniversary set, long out of print.

Past performance is no promise. Prices can fall, and some heavily printed sets never rise. Read our guide to [collecting sealed product](guide:sealed-pokemon-collecting) before buying boxes to hold.

## Japanese or English?

Japanese boxes cost less to open per pack and arrive months earlier; English cards are the ones you can play in official events outside Japan. See [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards).

## Box, ETB or Pokémon Center ETB?

A booster box gives you the most packs for the money. An Elite Trainer Box adds sleeves, dice and a storage box, and the Pokémon Center edition adds extra packs and an exclusive promo. See [Pokémon Center ETB vs standard ETB](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box).

## One Piece

For One Piece, early boxes such as OP-01 Romance Dawn are long out of print. See [every One Piece set in order](guide:one-piece-card-game-sets-in-order).',
      'updated' => '2026-12-24',
    ),
    2 => 
    array (
      'slug' => 'pokemon-card-values',
      'title' => 'How to find out what a Pokémon card is worth',
      'seo_title' => 'Pokémon Card Values: How to Check What Your Cards Are Worth',
      'seo_desc' => 'How to value a Pokémon card from real sold prices: which sources to use, how condition, grade, language and edition change the price, and mistakes to avoid.',
      'body' => 'A Pokémon card is worth what someone recently paid for the same card, in the same condition, language and grade. Everything else (asking prices, "book values", what a friend thinks) is a guess.

**In short:** identify the exact card, judge its condition honestly, then look at *completed* sales of that exact version from the last few weeks.

## 1. Identify the exact card

Look at the bottom of the card for the set symbol and the card number (for example 199/165). The same Pokémon is printed many times, and a regular holo and a Special Illustration Rare of the same Pokémon can differ in price by a factor of a hundred. Note the language, and any stamp: 1st Edition, a prerelease stamp, a promo mark.

## 2. Judge the condition

For a raw (ungraded) card, check four things under a bright light:

- **Centering:** are the borders even on all sides?
- **Corners:** sharp, or soft and white?
- **Edges:** any whitening or chips?
- **Surface:** scratches, print lines, dents or marks on the holo?

Most cards straight from a pack are Near Mint, and only a small share would earn a PSA 10. See our [grading guide](guide:pokemon-card-grading-guide).

## 3. Look at sold prices, not asking prices

- **eBay:** filter by *Sold items*. Asking prices on active listings mean nothing.
- **TCGplayer** (US) shows a market price based on recent sales of raw cards.
- **Cardmarket** (Europe) shows price trends for raw cards by condition.
- **PriceCharting** collects sold prices for raw and graded cards over time.
- **Auction houses** such as Goldin and Heritage, for the highest-value cards.

Match the version exactly: same card number, same language, same grade from the same grader.

## What moves the price

- **Grade:** a PSA 10 can be worth many times a PSA 9 of the same card.
- **Population:** how many copies exist at each grade (the grader\'s population report).
- **Character:** Charizard, Pikachu, Umbreon and the Eeveelutions carry a premium.
- **Print run and age:** out-of-print sets get scarcer.
- **Language:** sometimes higher in English, sometimes in Japanese. Check both.

## Common mistakes

- Valuing a card by the highest price anyone has ever paid.
- Comparing a raw card with graded sales.
- Ignoring fees: selling platforms and shipping take a real share.
- Assuming a modern card will keep rising. Many fall after release as more packs are opened.

## Where to look next

The record prices are in [the most expensive Pokémon cards](guide:most-expensive-pokemon-cards). For chase cards you can buy today, see our [single cards](category:singles).',
      'updated' => '2026-12-24',
    ),
    3 => 
    array (
      'slug' => 'most-expensive-pokemon-cards',
      'title' => 'The most expensive Pokémon cards ever sold',
      'seo_title' => 'Most Expensive Pokémon Cards Ever Sold (2026 Records)',
      'seo_desc' => 'The record Pokémon card sales, from the $16.49 million PSA 10 Pikachu Illustrator to the 1st Edition Charizard, with dates, grades and sources.',
      'body' => '**The most expensive Pokémon card ever sold is the PSA 10 Pikachu Illustrator consigned by Logan Paul, which sold at Goldin for $16,492,000 including buyer\'s premium on February 16, 2026.** It is the highest price ever paid at auction for any trading card.

Almost every card near the top of this list was never sold in a pack. They are contest prizes, tournament trophies and promos given out in tiny numbers, which is why they cost what they do.

## The record sales

| Price | Card | Grade | Sale |
| --- | --- | --- | --- |
| $16,492,000 | Pikachu Illustrator (1998 illustration contest prize) | PSA 10 | Goldin, February 2026 |
| $8.4 million (reported) | "Raincoat" Pikachu, 2015 Pokémon Art Academy contest promo | not published | September 2026 |
| $3.72 million | Mudkip by Daisuke Ochiai, 2015 Art Academy contest promo | PSA 10 (reported) | Fanatics Collect, September 2026 |
| $3,000,000 | Trophy Pikachu "No. 1 Trainer" (1997–98 tournament prize) | PSA 9 | eBay, September 2025 |
| about $1.7 million (reported) | Trophy Pikachu "No. 3 Trainer" (Bronze) | PSA 10 | 2026 |
| $550,000 | 1st Edition Base Set Charizard #4 | PSA 10 | Heritage Auctions, December 2025 |

## The Pikachu Illustrator

CoroCoro Comic, a Japanese magazine, awarded the Pikachu Illustrator to winners of a 1998 illustration contest; 39 were given out. Its art is by Atsuko Nishida, who designed Pikachu, and it reads "Illustrator" where other cards read "Trainer". Logan Paul acquired the only PSA 10 in 2021 in a deal valued at $5,275,000, a PSA 9 Illustrator plus about $4 million in cash, and sold it five years later for more than three times that.

## The 1st Edition Charizard

The most famous card from a pack. Its price depends almost entirely on the grade: a few thousand dollars in low grades, far more at PSA 9, and $550,000 for a PSA 10 at Heritage in December 2025.

## What record cards have in common

- **Tiny supply:** contest and trophy cards exist in single or double digits.
- **A perfect or near-perfect grade.**
- **A famous character**, usually Pikachu or Charizard.
- **A story:** an artist, a tournament, a moment in Pokémon history.

## Chase cards you can actually buy

Modern Special Illustration Rares and gold Hyper Rares sell for hundreds to a few thousand dollars, and Japanese Mega ex chase cards sit in the same range. See our [Charizard cards](cards:charizard-pokemon-cards), [Pikachu cards](cards:pikachu-pokemon-cards) and [PSA graded cards](cards:psa-graded-pokemon-cards).

## Sources

- [Guinness World Records on the Pikachu Illustrator record sale (February 2026)](https://www.guinnessworldrecords.com/news/2026/2/logan-pauls-rare-pokemon-card-becomes-most-expensive-ever-sold-in-record-setting-auction)
- [Antique Trader on the $16.49 million sale](https://www.antiquetrader.com/logan-pauls-pikachu-illustrator-sells-for-record-16-49-million)
- [Sole Retriever\'s recap of the Fanatics Collect September Premier Auction (September 2026)](https://www.soleretriever.com/news/articles/fanatics-september-premier-auction-recap-cooper-flagg-rare-pokemon-cards-sell-for-millions)
- [Wargamer on the $3 million Trophy Pikachu No. 1 Trainer (September 2025)](https://www.wargamer.com/pokemon-trading-card-game/trophy-no-1-3-million)
- [Cllct on the $550,000 PSA 10 1st Edition Charizard](https://cllct.com/sports-collectibles/sports-cards/rare-1st-edition-charizard-pokemon-card-sells-for-record-550k)',
      'updated' => '2026-12-24',
    ),
    4 => 
    array (
      'slug' => 'pokemon-30th-anniversary-cards',
      'title' => 'Pokémon 30th anniversary cards: the 30th Celebration set explained',
      'seo_title' => 'Pokémon 30th Anniversary Cards: 30th Celebration Guide',
      'seo_desc' => 'Everything about the Pokémon 30th anniversary set, 30th Celebration: the Pikachu in every pack, Mewtwo ex and Mew ex, the Japanese box and every English product.',
      'body' => 'Pokémon turned 30 on February 27, 2026, thirty years after Pocket Monsters Red and Green came out in Japan. The trading card game marks it with **[30th Celebration](set:30th-celebration)**, the anniversary set of the Mega Evolution series.

**In short:** 30th Celebration is led by Mewtwo ex and Mew ex, every booster pack contains a Pikachu (there are 30 different Pikachu rares to find), and Umbreon ex, Salamence ex and Greninja ex round out the headline cards. In Japan it is the M6a set; in English it comes as Elite Trainer Boxes, collections, tins and Ultra-Premium Collections.

## What makes the set special

- **A Pikachu in every pack.** Thirty different Pikachu rare cards, so every pack opened gives you one.
- **The original rivals.** Mewtwo ex and Mew ex, the two Pokémon at the heart of the first generation.
- **Fan favourites:** Umbreon ex, Salamence ex and Greninja ex.

## The Japanese set (M6a)

The Japanese 30th Celebration booster box is the way to open the set first, at a lower cost per pack. We also stock the Japanese Elite Trainer Box, the Greninja ex and Sylveon ex boxes, the Espeon & Umbreon Premium Deck Set and the Tech Sticker Collection.

## The English products

English 30th Celebration comes in many forms, each with its own promos:

- **Ultra-Premium Collections, Day and Night,** the anniversary showpieces
- **The Pokémon Center Elite Trainer Box**, with extra packs and an exclusive promo
- **Booster bundles, mini tins and the Eevee 2-pack blister** for opening
- **Figure collections** (Mew and Mewtwo), the **Ditto Premium Collection**, binder and poster collections
- **Espeon ex and Umbreon ex Battle Decks**, ready to play
- **Sylveon ex and Greninja ex tins**

## Open or keep sealed?

Anniversary sets have a history of lasting appeal: the 25th-anniversary [Celebrations](set:celebrations) set is long out of print and its Ultra-Premium Collection is a collector favourite. Many collectors buy one 30th Celebration product to open and one to keep. No one can promise how prices move, but anniversaries are what collectors remember. See [collecting sealed product](guide:sealed-pokemon-collecting).

## Shop the set

Every 30th Celebration product we hold, Japanese and English, is on the [30th Celebration page](set:30th-celebration). Card lists, once the full set list is in, are on our [card lists](page:cardlists).',
      'updated' => '2026-12-24',
    ),
    5 => 
    array (
      'slug' => 'pokemon-card-rarities',
      'title' => 'Pokémon card rarity symbols, explained',
      'seo_title' => 'Pokémon Card Rarity Symbols Explained: Circle to Gold Star',
      'seo_desc' => 'What the circle, diamond and star symbols on Pokémon cards mean, how Illustration Rares and Special Illustration Rares differ, and the Japanese rarity codes.',
      'body' => 'Every Pokémon card shows its rarity at the bottom, beside the card number. Knowing the symbols tells you in a second whether you have pulled something special.

## English rarity symbols (Scarlet & Violet and Mega Evolution)

| Symbol | Rarity | What it usually is |
| --- | --- | --- |
| ● black circle | Common | Basic Pokémon and Trainers |
| ◆ black diamond | Uncommon | Evolutions and useful Trainers |
| ★ black star | Rare | The rare slot, often holo |
| ★★ two black stars | Double Rare | Most Pokémon ex |
| ★ one gold star | Illustration Rare | Full-art scene of a Pokémon |
| ★★ two silver stars | Ultra Rare | Full-art ex and Supporter cards |
| ★★ two gold stars | Special Illustration Rare | The set\'s showpiece full arts |
| ★★★ three gold stars | Hyper Rare | Gold cards |

Special sets add their own rarities, such as the shiny Pokémon of [Paldean Fates](set:paldean-fates).

## Japanese rarity codes

Japanese cards print a code instead: C, U and R for the basics, RR for Double Rare, AR for Illustration Rare, SR for Ultra Rare, SAR for Special Illustration Rare and UR for Hyper Rare. A table is in [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards).

## Older eras

Sword & Shield used a black star for rares, with V, VMAX and VSTAR cards, alternate arts and gold cards above them. Earlier sets used the same circle, diamond and star, with holo and reverse-holo versions.

## Rarity is not value

The rarest slot is not always the most valuable card. A Special Illustration Rare of a popular Pokémon often outsells a Hyper Rare of an unpopular one. Check sold prices: our [card value guide](guide:pokemon-card-values) shows how.',
      'updated' => '2026-12-24',
    ),
    6 => 
    array (
      'slug' => 'how-to-store-pokemon-cards',
      'title' => 'How to store Pokémon cards and sealed boxes',
      'seo_title' => 'How to Store Pokémon Cards & Sealed Boxes Safely',
      'seo_desc' => 'How to store Pokémon cards, graded slabs and sealed booster boxes: sleeves, toploaders, binders, box protectors, light, damp and the mistakes that cost value.',
      'body' => 'Condition is value. A card that leaves a pack Near Mint can lose most of its worth to a scratch, a bent corner or a damp cupboard, and a sealed box loses its appeal with every dent in the wrap. Good storage costs little.

**In short:** sleeve every card you care about, put valuable ones in toploaders or a side-loading binder, keep sealed product in box protectors, and store everything flat or upright in a dry, dark, cool place.

## Raw cards

1. **Penny sleeve first.** A soft, clear sleeve protects the surface.
2. **Then a toploader or a semi-rigid holder** for valuable cards, or a binder for a set.
3. **Binders:** choose side-loading, zip or strap binders with acid-free, PVC-free pages. Ring binders can dent cards near the rings.
4. **Storage boxes:** bulk cards live upright in card boxes, never under rubber bands.

All standard Pokémon and One Piece cards are 63 × 88 mm, so standard sleeves fit both.

## Graded slabs

Keep slabs upright in a slab box or a padded case, label up. Do not stack loose slabs face to face: the cases scratch. Avoid heat, which can cloud some holders.

## Sealed product

- **Box protectors** (acrylic or clear plastic) keep corners sharp and wrap intact, for booster boxes and ETBs alike.
- **Store boxes upright** or flat, never under heavy weight.
- **Keep the factory wrap on.** Once it is gone, so is the proof the box is sealed.
- **Keep cases in their carton** if you store a full case.

## The room

- **Dry:** damp warps cards and clouds wraps. Avoid basements and outside walls. A silica gel pack helps.
- **Dark:** sunlight fades box art and cards in months.
- **Cool and steady:** avoid lofts and spaces near radiators.

## Mistakes that cost value

- Rubber bands and paper clips
- PVC binder pages
- Leaving cards on a desk "for a minute"
- Peeling the wrap off a box to look inside

Shop [storage and accessories](category:accessories), or read [how to spot resealed boxes](guide:how-to-spot-fake-pokemon-cards) to keep your sealed collection honest.',
      'updated' => '2026-12-24',
    ),
    7 => 
    array (
      'slug' => 'how-to-spot-fake-pokemon-cards',
      'title' => 'How to spot fake Pokémon cards and resealed boxes',
      'seo_title' => 'How to Spot Fake Pokémon Cards & Resealed Booster Boxes',
      'seo_desc' => 'Practical checks to tell a fake Pokémon card from a real one, and a resealed booster box or ETB from a factory-sealed one, before and after you buy.',
      'body' => 'Fakes and reseals are the two risks every collector meets. A fake card is printed by a counterfeiter; a resealed box is a genuine box that someone opened, searched or emptied and wrapped again. Both are easier to spot than most people think.

## Checking a single card

- **Compare with a known genuine card** from the same set. This is the best single test.
- **Print:** under a magnifier, real cards show a fine dot pattern. Blurry text, wrong fonts and misspellings are red flags.
- **Colour and holo:** fakes are often too dark or too saturated, and their holo pattern looks flat or covers the wrong area.
- **The back:** check the blue shading and the logo against a real card.
- **Edges:** genuine cards have a thin dark layer visible inside the edge; many fakes are a single white layer.
- **Feel and thickness:** fakes are often glossier, thinner or stiffer.
- **Price:** a chase card far below market is almost always a warning.

## Checking a sealed box

- **Wrap tightness:** factory wrap is tight and smooth. Loose, baggy or wrinkled wrap is suspicious.
- **Seams and folds:** look at how the wrap is folded and sealed on the ends, and compare with photos of a known factory-sealed box.
- **Japanese boxes:** their shrink wrap is printed with repeated Pokémon logos. Plain clear wrap on a Japanese booster box is a serious warning.
- **Box flaps and corners:** signs of glue, tears or crushed tabs under the wrap.
- **Weight and rattle:** packs shifting loosely can mean missing packs.
- **The seller:** buy sealed product from sellers who source from distribution, not from anonymous resellers.

## Checking packs

Resealed or "weighed" packs have crimps that look irregular, glue marks or a slightly different foil. Loose packs from unknown sellers are the most common place to meet them.

## If you are unsure

Do not open it. Photograph it from every side and ask the seller. With us, email the photos and we look the same day: our [authenticity guarantee](page:authenticity) means a full refund if we cannot show an item is genuine and sealed.

Graded cards add a check of their own: look the certification number up on the grader\'s website and compare the card and label with the record.',
      'updated' => '2026-12-24',
    ),
    8 => 
    array (
      'slug' => 'pokemon-card-grading-guide',
      'title' => 'Pokémon card grading: PSA, BGS and CGC explained',
      'seo_title' => 'Pokémon Card Grading Guide: PSA, BGS & CGC Explained',
      'seo_desc' => 'How Pokémon card grading works, what PSA 10 Gem Mint means, how PSA, BGS and CGC differ, what graders look at and when grading a card is worth it.',
      'body' => 'Grading means sending a card to a company that judges its condition, gives it a number and seals it in a tamper-evident case (a "slab"). A high grade can multiply a card\'s value, and a slab proves the card is genuine.

**In short:** PSA is the largest grader and its 10 (Gem Mint) is the grade most collectors chase. Grade a card only if its value at the grade you expect is clearly more than the cost of grading and shipping.

## The main graders

- **PSA:** a 1–10 scale, 10 being Gem Mint. The most traded slabs and the largest population reports.
- **Beckett (BGS):** a 1–10 scale with half points and four subgrades (centering, corners, edges, surface). A BGS 10 with four perfect subgrades earns the rare **Black Label**.
- **CGC:** a 1–10 scale with half points, with a Pristine 10 above the Gem Mint 10.

## What graders look at

1. **Centering:** how even the borders are, front and back.
2. **Corners:** sharp, with no whitening.
3. **Edges:** clean, with no chips.
4. **Surface:** no scratches, print lines, dents or marks.

A card fresh from a pack can still miss a 10 because of factory centering or print lines.

## What it costs

Each grader prices by service level, and the price rises with the card\'s declared value and with faster turnaround. Fees change often, so check the grader\'s current price list, and add shipping both ways and insurance.

## When grading is worth it

- The card is valuable raw, and much more valuable at the grade you expect.
- You want to prove a high-value card is genuine before selling it.
- You want to protect a card you intend to keep long term.

It is rarely worth it for cards worth a few dollars, or for cards with visible flaws.

## Before you send

Inspect the card under a bright light, sleeve it in a new penny sleeve, put it in a semi-rigid holder and follow the grader\'s submission guide.

## Buying graded

Always check the certification number on the grader\'s website. Our [PSA graded cards](cards:psa-graded-pokemon-cards) ship exactly as the grader sealed them. For what grades do to prices, see [Pokémon card values](guide:pokemon-card-values).',
      'updated' => '2026-12-24',
    ),
    9 => 
    array (
      'slug' => 'pokemon-center-elite-trainer-box-vs-elite-trainer-box',
      'title' => 'Pokémon Center Elite Trainer Box vs standard ETB',
      'seo_title' => 'Pokémon Center ETB vs Regular ETB: What Is the Difference?',
      'seo_desc' => 'The Pokémon Center Elite Trainer Box compared with the standard ETB: packs, promo, accessories, print run and which one collectors keep sealed.',
      'body' => 'Every English set gets an Elite Trainer Box, and most get a second version sold only through the official Pokémon Center. They look alike on a shelf. They are not the same box.

**In short:** the Pokémon Center edition has more booster packs (11 instead of 9 in recent sets), a promo that only it carries and Pokémon Center branding, and it is printed in smaller numbers. The standard ETB is cheaper and easier to find. Collectors who keep one box sealed usually choose the Pokémon Center edition.

## Side by side

| | Standard ETB | Pokémon Center ETB |
| --- | --- | --- |
| Booster packs | 9 | 11 (recent sets) |
| Promo card | set promo | exclusive Pokémon Center promo |
| Sleeves, Energy, dice, markers | yes | yes |
| Storage box with dividers | yes | yes, with Pokémon Center branding |
| Where it is sold | shops everywhere | Pokémon Center only |
| Print run | large | smaller |

## Which to buy

- **To open:** the standard ETB costs less per pack; the Pokémon Center edition gives you two more packs and the exclusive promo.
- **To keep sealed:** the Pokémon Center edition, for its smaller print run and its exclusive promo.
- **As a gift:** either. The Pokémon Center edition feels more special.

## Shop both

See every [Pokémon Center Elite Trainer Box](cards:pokemon-center-elite-trainer-boxes) and all [Elite Trainer Boxes](category:etb) we hold, from the newest Mega Evolution sets back to Sword & Shield. To keep them sharp, read [how to store sealed boxes](guide:how-to-store-pokemon-cards).',
      'updated' => '2026-12-24',
    ),
    10 => 
    array (
      'slug' => 'one-piece-card-game-sets-in-order',
      'title' => 'Every One Piece Card Game set in order',
      'seo_title' => 'One Piece Card Game Sets in Order: OP-01 to OP-19 & More',
      'seo_desc' => 'Every One Piece Card Game booster set in release order, from OP-01 Romance Dawn to the newest, plus extra boosters, premium boosters and starter decks.',
      'body' => 'Bandai\'s One Piece Card Game launched in Japan in July 2022 with OP-01 Romance Dawn, and in English that December. It has released a main booster set every few months since, with extra and premium boosters in between.

## Main booster sets (OP)

| Code | Name |
| --- | --- |
| OP-01 | Romance Dawn |
| OP-02 | Paramount War |
| OP-03 | Pillars of Strength |
| OP-04 | Kingdoms of Intrigue |
| OP-05 | Awakening of the New Era |
| OP-06 | Wings of the Captain |
| OP-07 | 500 Years in the Future |
| OP-08 | Two Legends |
| OP-09 | Emperors in the New World |
| OP-10 | Royal Blood |
| OP-11 | A Fist of Divine Speed |
| OP-12 | Legacy of the Master |
| OP-13 | Carrying On His Will |
| OP-14 | The Azure Sea’s Seven |
| OP-15 | Adventure on Kami’s Island |
| OP-16 | The Time of Battle |
| OP-17 | The World’s Strongest Warriors |
| OP-18 | The Dominance of God |
| OP-19 | Come In, World |
| OP-20 | announced |

A booster box holds 24 packs. Japanese packs have 6 cards and English packs 12.

## Extra and premium boosters

| Code | Name |
| --- | --- |
| EB-01 | Memorial Collection |
| EB-02 | Anime 25th Collection |
| EB-03 | One Piece Heroines Edition |
| EB-05 | One Piece Heroines Edition Vol. 2 |
| EB-06 | East Blue |
| PRB-01 | The Best |
| PRB-02 | The Best Vol. 2 |
| PEB-01 | The Drawing of Your Dreams |

Extra boosters (EB) are smaller themed sets. Premium boosters (PRB) collect reprints in new foil treatments with new alternate arts, and are popular with collectors who missed the early sets.

## Starter decks (ST)

Starter decks are ready-to-play 50-card decks with a Leader card and DON!! cards, each built around one character and colour, such as the Green Roronoa Zoro deck (ST-32) or Baroque Works (ST-38). See our [One Piece starter decks](cards:one-piece-starter-decks).

## Rarities to know

One Piece rarities run C, UC, R, SR (Super Rare), SEC (Secret Rare) and L (Leader), with alternate-art and Manga Rare versions that collectors chase hardest. Recent sets are listed card by card in our [card lists](page:cardlists).

## Which sets are scarce

The first five sets (OP-01 to OP-05) were printed before the game\'s popularity peaked, and sealed boxes of them are now hard to find. Newer sets are easier to buy at release.

## Shop

Every One Piece box we hold is under [One Piece booster boxes](cards:one-piece-booster-boxes), Japanese and English.',
      'updated' => '2026-12-24',
    ),
    11 => 
    array (
      'slug' => 'sealed-pokemon-collecting',
      'title' => 'Collecting sealed Pokémon product: a practical guide',
      'seo_title' => 'Collecting Sealed Pokémon Boxes: Is It Worth It?',
      'seo_desc' => 'An honest guide to collecting sealed Pokémon booster boxes and ETBs: which product people keep, when to buy, storage, risks and the mistakes to avoid.',
      'body' => 'Some collectors never open their boxes. They buy sealed booster boxes, Elite Trainer Boxes and collections and keep them, for the display, for nostalgia, and in the hope that out-of-print product becomes harder to find. This guide is about doing that sensibly.

**First, the honest part:** sealed Pokémon is not a guaranteed investment. Some sets have risen sharply after leaving print; others, printed in huge numbers, have stayed flat or fallen. Buy what you would be happy to own whatever its price does.

## What collectors keep sealed

- **Booster boxes:** the core of most sealed collections, especially Japanese boxes from sets with famous chase cards.
- **Pokémon Center ETBs:** smaller print runs and exclusive promos.
- **Ultra-Premium Collections and anniversary product**, such as [Celebrations](set:celebrations) and [30th Celebration](set:30th-celebration).
- **Special sets with no booster box**, like [Prismatic Evolutions](set:prismatic-evolutions) or [Scarlet & Violet—151](set:scarlet-violet-151), where every sealed item is in demand.

## When to buy

New releases are often cheapest weeks or months after launch, once the first rush has passed and the market is full of stock. The window closes when a set stops being printed. Preorders let you lock a price before release.

## What lasts

Sets that hold demand tend to share a few things: a beloved character (Charizard, Pikachu, the Eeveelutions), a strong theme (the original 151, an anniversary), and chase cards with memorable art.

## Storing sealed product

Box protectors, a dry, dark, cool room and the factory wrap left untouched. Our [storage guide](guide:how-to-store-pokemon-cards) covers it in detail.

## Risks

- **Reprints** can bring prices down.
- **Damage:** dents, crushed corners and torn wrap all cut value.
- **Reseals and fakes:** buy from sources that buy from distribution. See [how to spot resealed boxes](guide:how-to-spot-fake-pokemon-cards).
- **Fees:** selling later costs platform fees and shipping.

## Buying sealed from Japan

Every box we sell comes through Japanese distribution in its factory wrap, packed with corner protection. Start with [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) or [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes).',
      'updated' => '2026-12-24',
    ),
  ),
  'pages' => 
  array (
    0 => 
    array (
      'slug' => 'about',
      'title' => 'About {brand}',
      'seo_title' => 'About Us: A Pokémon & One Piece Collector Shop in Japan',
      'seo_desc' => 'Kiratora is an independent card shop in Japan selling sealed Pokémon and One Piece product to collectors worldwide. Who we are and how we work.',
      'body' => '**{brand} (キラトラ) is an independent card shop in Japan for collectors.** We sell sealed Pokémon and One Piece Card Game product, Japanese and English, and a small selection of chase cards and graded slabs, and we ship it tracked to collectors around the world.

## The name

In Japan, a holo card is a *kira* card: kira (キラ) is the word for sparkle. It is the moment every collector opens a pack for. We named the shop after it because that is what we look after: the sparkle inside a sealed box, kept intact from the factory to your shelf.

## How we work

- **We sell our own stock.** Everything listed is on our shelf in Japan or allocated to us for a release. We are not a proxy service and we do not drop-ship.
- **We never open, weigh or reseal.** Sealed product leaves exactly as it arrived from Japanese distribution. See our [authenticity guarantee](page:authenticity).
- **We check before we pack.** Seals, corners and wrap are checked on arrival and again before dispatch. Singles are inspected under a light.
- **We pack for collectors.** Boxes travel with corner protection, cards in a sleeve, toploader and rigid mailer.
- **You see the full cost first.** Checkout shows shipping and an estimate of import charges for your country before you pay.

## What we write

Our [guides](page:guides) answer the questions collectors ask us most: how Japanese and English cards differ, what makes a card valuable, how to store sealed product and how to spot a resealed box. Our [editorial standards](page:editorial-policy) explain how we research and update them.

## The company

{brand} is run by {company}, a company registered in Japan. Company details, as Japanese law requires, are on our [legal notice](page:legal-notice).

## Contact

Email [{email}](mailto:{email}) or use the live chat. We reply within {reply_hours} hours.

{company} · {address}',
    ),
    1 => 
    array (
      'slug' => 'wholesale',
      'title' => 'Bulk orders',
      'seo_title' => 'Bulk Pokémon & One Piece Orders from Japan',
      'seo_desc' => 'Buying several boxes or a full case? Every Kiratora listing has quantity prices, and we quote larger orders of sealed Pokémon and One Piece product.',
      'body' => '**Every listing has quantity prices.** Add more of the same product and the unit price drops in your cart, without an account or a code.

## Cases and larger orders

Collectors buy cases to put boxes away, groups split cases between them, and shops and breakers restock. For a full case, several cases or a standing preorder, [ask for a quote](page:quote) with the products and quantities, and we reply within {reply_hours} hours with a price and a shipping estimate.

## What to expect

- Cases ship in the original distributor carton, inside an outer box where the size allows.
- Large orders ship by express with tracking and, where needed, are split across parcels.
- Import duty and taxes are paid by the buyer, except where checkout says we prepay them.

See also [how our prices work](page:how-we-price) and [preorders](page:preorders).',
    ),
    2 => 
    array (
      'slug' => 'authenticity',
      'title' => 'Authenticity guarantee',
      'seo_title' => 'Authenticity Guarantee: Genuine, Factory-Sealed Cards',
      'seo_desc' => 'Every Kiratora product is genuine and factory sealed, bought through Japanese distribution. How we check stock, and what happens if you ever doubt an item.',
      'body' => '**Everything we sell is genuine, and sealed product is exactly as it left the factory.** If you ever doubt that, we put it right.

## Where our stock comes from

Japanese product is bought through Japanese distribution. English product comes from established distribution channels. We do not buy sealed product from individuals, and we never open, weigh, search or reseal anything.

## What we check

- **On arrival:** the factory wrap, its seams and folds, the box print and the corners.
- **Before dispatch:** the same again, plus the item, language and quantity against your order.
- **Singles:** printing, edges, surface and holo pattern under a light, compared with known genuine copies.
- **Graded slabs:** the label and certification number against the grader’s database.

## If you doubt an item

Keep it exactly as it arrived, do not open it, and email [{email}](mailto:{email}) with photos. We look into it the same day. If we cannot show the item is genuine and sealed, you get a full refund, shipping included, under our [delivery guarantee](page:delivery-guarantee).

Learn the signs yourself in our guide to [spotting fake cards and resealed boxes](guide:how-to-spot-fake-pokemon-cards).',
    ),
    3 => 
    array (
      'slug' => 'delivery-guarantee',
      'title' => 'Delivery guarantee',
      'seo_title' => 'Delivery Guarantee: Replacement or Full Refund',
      'seo_desc' => 'Lost, damaged, short or wrong? Kiratora replaces the items or refunds them in full, shipping included. What is covered and how to claim.',
      'body' => '**Until your parcel reaches you, it is our responsibility.** If it is lost, or arrives damaged, short or wrong, you do not argue with a carrier: you tell us, choose a replacement or a full refund, and we handle the rest.

## Covered

- A parcel the carrier confirms lost, or that never arrives after tracking stops
- Damage in transit to the products inside
- Items missing from the parcel
- The wrong product, language or quantity
- Anything not genuine or not factory sealed
- A parcel shown as delivered but not received, after the checks below

## Your remedy

- **Replacement:** sent again from Japan at our cost, tracked, within {hold_hours} hours of approving the claim.
- **Full refund:** the affected items and their shipping (the whole order if the parcel was lost), within 5 working days.

If an item has sold out, we refund it. You can mix the two across items.

## How to claim

1. Email [{email}](mailto:{email}) with your order reference.
2. Tell us what went wrong and which items are affected.
3. For damage, missing or wrong items, send photos of the outer box and label, the packing and the items. Keep everything until we have settled.
4. We reply within {reply_hours} hours.

## Time limits

- Damaged, missing or wrong items: within 7 days of delivery.
- Lost parcels: once the parcel is 10 working days past its latest estimate, or tracking has not moved for 7 working days. We open a trace that day, and if it is still missing 10 working days later we treat it as lost.
- Delivered but not received: within 14 days of the delivery scan, after checking with neighbours, reception or the mailroom and the tracking page.

## Not covered

- An address that was wrong at checkout, or a parcel left uncollected
- Parcels refused because import charges were not paid
- Light factory or distributor shelf wear on sealed boxes, such as a small crease in the wrap; send photos if unsure
- The random contents of packs and boxes
- A delay alone, when the parcel arrives complete
- A change of mind, covered by our [returns policy](page:returns)

If customs charges you on a replacement, send us the receipt and we refund it.',
    ),
    4 => 
    array (
      'slug' => 'how-we-price',
      'title' => 'How our prices work',
      'seo_title' => 'How Our Prices Work: Quantity Breaks, Cases & Preorders',
      'seo_desc' => 'One price list for everyone, with quantity breaks on every listing. How Kiratora sets prices for sealed boxes, cases, preorders and out-of-print product.',
      'body' => '**Everyone sees the same prices.** There is no members’ list, no hidden trade price and no code to find.

## Quantity breaks

Each listing shows its breaks, for example a lower unit price from 4 or from 10. Add more of the same item and your cart recalculates at once.

## New releases and preorders

New sets are priced from our cost of stock in Japan. Preorders are held at the price you ordered at, invoiced when stock is allocated to us.

## Out-of-print product

When a set leaves print, the market decides its price. We review out-of-print prices against recent sales, and some boxes go up while others come down. We would rather show an honest market price than list stock we cannot replace at a price we cannot honour.

## What is not in the price

Shipping is added at checkout by weight and destination. Import duty and taxes are set by your country and estimated at checkout. See [shipping & customs](page:shipping).',
    ),
    5 => 
    array (
      'slug' => 'preorders',
      'title' => 'Preorders',
      'seo_title' => 'Pokémon & One Piece Preorders from Japan',
      'seo_desc' => 'Preorder upcoming Pokémon and One Piece sets from Japan. You pay when stock is allocated, keep the price you ordered at, and get a full refund if we cannot fill it.',
      'body' => '**Reserve upcoming sets at today’s price, and pay when the stock is ours.**

1. **Order** the preorder item like any other product. You receive an order email at once.
2. **We confirm allocation.** Distributors allocate new releases a few weeks before launch. When yours is confirmed, we send the invoice.
3. **You pay**, and the order ships on or soon after release day.

## Good to know

- Release dates are set by the publisher and sometimes move. Your preorder moves with them.
- Allocations can be smaller than ordered. If we can fill only part of an order, we tell you before invoicing; anything we cannot fill is cancelled at no cost.
- You can cancel a preorder free of charge any time before it ships.

See every item on [the preorder list](page:preorder-list).',
    ),
    6 => 
    array (
      'slug' => 'editorial-policy',
      'title' => 'Editorial standards',
      'seo_title' => 'Editorial Standards: How We Write Our Guides',
      'seo_desc' => 'How Kiratora researches, checks and updates its Pokémon and One Piece guides, where our facts come from, and how to report a mistake.',
      'body' => 'Our guides exist to help collectors decide well, whether or not they buy from us.

## Who writes them

Guides are written and checked by the {brand} team in Japan: the people who buy our stock, check every seal and pack every order. We write from that daily handling of Japanese and English product, and say so where a point is our own view.

## Where facts come from

- Official publisher information: product contents, release dates and set lists from The Pokémon Company and Bandai.
- Auction houses and grading companies for sale prices, grades and population figures, with the source and date.
- Our own stock for physical details such as pack counts, wrap and print.

We link our sources at the end of a guide where a fact could be disputed, and we date prices because they change.

## What we never do

- Present a sale price without its date and source.
- Promise that a product will rise in value. Collecting is a hobby first; prices can fall.
- Write a guide to push a product we have too much of.

## Updates

Every guide shows the date it was last checked. We review them when a new set or a record sale changes the facts.

## Mistakes

Spotted an error? Email [{email}](mailto:{email}). We check it and correct the guide, usually within a day.',
    ),
    7 => 
    array (
      'slug' => 'buy-with-confidence',
      'title' => 'Buy with confidence',
      'seo_title' => 'Buy Pokémon Cards with Confidence from Japan',
      'seo_desc' => 'Genuine sealed stock, tracked shipping, import charges shown before you pay and a delivery guarantee: what to expect when you order from Kiratora.',
      'body' => 'Buying cards from another country should feel as safe as buying them down the road. Here is what stands behind every order.

- **Genuine, factory-sealed stock**, bought through Japanese distribution. [Authenticity guarantee](page:authenticity).
- **Tracked shipping** from Japan within {hold_hours} hours of payment.
- **No surprises at the door:** checkout estimates duty and taxes for your country.
- **Lost or damaged?** A replacement or a full refund. [Delivery guarantee](page:delivery-guarantee).
- **Real people** on email and live chat, replying within {reply_hours} hours.
- **A registered company** behind the shop: see our [legal notice](page:legal-notice).',
    ),
    8 => 
    array (
      'slug' => 'secure-payments',
      'title' => 'Paying safely',
      'seo_title' => 'Pay Safely: How to Spot a Fake Payment Request',
      'seo_desc' => 'Kiratora will never ask for a card number, a password or a seed phrase, or send a new Bitcoin address by chat. Where genuine payment details come from.',
      'body' => '**Check that a payment request really comes from {brand} before you pay.**

## We will never

- ask for a card number, a password, a one-time code or a wallet seed phrase
- ask you to install software or allow remote access
- send a different Bitcoin address by email, chat or message
- ask you to pay anywhere but the details on your order page or invoice

## Genuine payment details

- **Bitcoin:** the amount, our address and a QR code appear on your private order page on this site right after you order. Take the address from there only.
- **Other methods:** your invoice arrives by email from {email} within {reply_hours} hours. Add your order reference to the payment.
- Our order references start with **KR-**.

Something looks wrong? Do not pay. Ask us on live chat or at [{email}](mailto:{email}) first.',
    ),
    9 => 
    array (
      'slug' => 'privacy-policy',
      'title' => 'Privacy policy',
      'seo_title' => 'Privacy Policy',
      'seo_desc' => 'What personal information Kiratora collects, why, who receives it, how long we keep it and how to see or delete it.',
      'body' => '{company}, trading as {brand}, explains here what personal information this website collects and what we do with it. Questions: [{email}](mailto:{email}).

## What we collect

- **Orders:** name, company if given, email, phone, delivery address and the items ordered.
- **Messages:** what you send us by email, the contact and quote forms, or live chat.
- **Technical data:** what every browser sends (such as IP address and browser type) and a session cookie for your basket. See the [cookie policy](page:cookie-policy).

We never see or store card numbers. Bitcoin is paid directly to our wallet; other methods are handled by the provider you choose.

## Why

To process, ship and support orders (including customs paperwork), to answer messages, and to keep the site secure. We do not sell personal data and we send no marketing email unless you ask for it.

## Who receives it

Only those needed to deliver your order and run the site: carriers and customs authorities, your payment provider, our web host and email provider, and our live chat provider if you use the chat.

## How long

Order records for as long as Japanese tax and accounting rules require; everything else is deleted on request.

## Your rights

Email us to see, correct or delete your data, or to object to its use. We reply within {reply_hours} hours.

Changes to this policy are published on this page with their date.',
    ),
    10 => 
    array (
      'slug' => 'terms',
      'title' => 'Terms of sale',
      'seo_title' => 'Terms of Sale',
      'seo_desc' => 'The terms for orders placed with Kiratora: prices, payment, stock holds, shipping, import charges, preorders, returns and liability.',
      'body' => 'These terms apply to every order placed with {company} ({brand}) on this website. Placing an order means you accept them.

## Prices

Prices are in US dollars; other currencies shown are conversions for convenience. Quantity prices apply to one product within one order, as its listing shows.

## Orders

Your stock is held for {hold_hours} hours while you pay. Unpaid orders may then be cancelled. If an item is unavailable or was listed at an obviously wrong price, we may cancel it and refund any payment in full.

## Payment

We accept the methods offered at checkout for your country. Orders ship when payment has cleared.

## Shipping and import charges

Orders ship tracked from Japan; delivery times are estimates. Import duty, taxes and carrier fees in your country are paid by you, except where checkout says we prepay them. Loss and damage are covered by our [delivery guarantee](page:delivery-guarantee).

## Cancellations, returns and preorders

You may cancel free of charge before dispatch. Returns follow our [returns policy](page:returns). Preorders follow the [preorder terms](page:preorders).

## Products

Sealed products are sold in their original packaging, and their cards are random: we make no promise about what any pack or box contains.

## Trademarks

{brand} is an independent retailer, not affiliated with or endorsed by The Pokémon Company, Nintendo, Creatures, GAME FREAK, Bandai or any other publisher. Trademarks belong to their owners.

## Liability

Our liability for an order is limited to what you paid for it, except where the law does not allow such a limit.

{company} · {address} · [{email}](mailto:{email})',
    ),
    11 => 
    array (
      'slug' => 'cookie-policy',
      'title' => 'Cookie policy',
      'seo_title' => 'Cookie Policy',
      'seo_desc' => 'The few cookies Kiratora uses to make the shop work, and how to control them. No advertising or tracking cookies.',
      'body' => '{brand} uses as few cookies as possible, only to make the shop work.

- **Session cookie:** keeps your basket and checkout working. It ends with your session.
- **Currency:** remembers the currency you chose for prices.
- **View:** your browser stores whether you prefer grid or list view; it is never sent to us.
- **Live chat:** if the chat is on, Tawk.to sets its own cookies so a conversation follows you between pages.

We use no advertising or cross-site tracking cookies. You can block or delete cookies in your browser, but the basket needs the session cookie.',
    ),
    12 => 
    array (
      'slug' => 'accessibility',
      'title' => 'Accessibility',
      'seo_title' => 'Accessibility Statement',
      'seo_desc' => 'How Kiratora makes its shop usable for everyone, and how to tell us about a barrier.',
      'body' => 'We want everyone to be able to browse and order from {brand}.

- Pages work with a keyboard and show a visible focus.
- Text and buttons meet contrast guidelines, and the layout adapts to any screen size and zoom level.
- Images carry descriptions, and motion is reduced when your device asks for it.
- Forms label every field and explain errors next to them.

Found a barrier? Email [{email}](mailto:{email}) and tell us the page and what happened. We will fix it, or take your order another way in the meantime.',
    ),
  ),
);
