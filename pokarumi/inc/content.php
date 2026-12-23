<?php
/* Starting SEO content for a fresh install: category, series, set and collection pages, guides,
   home page text and FAQ. Copied into data/store.php on first load and edited in admin.php after.

   Formatting (intros and guides): blank line = new paragraph, "## " heading, "- " bullet, **bold**,
   [text](link). Links can be full URLs or shop pages: product:ID, category:KEY, set:SLUG (sets and
   series), cards:SLUG (collections), guide:SLUG, page:shop|sets|guides|faq|shipping|payment|how|contact.
   {min_order} {reply_hours} {hold_hours} {countries} {free_ship} {standard} {express} {standard_days} {express_days}
   {brand} {company} {address} {email} are filled in with current values. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return array (
  'settings' => 
  array (
    'strip_text' => 'Trade prices on every listing · No account, no approval · Tracked from Japan',
    'hero_title' => 'Wholesale Pokémon & One Piece cards from Japan.',
    'hero_lede' => 'Japanese and English Pokémon booster boxes, Elite Trainer Boxes, cases and singles, plus One Piece Card Game boxes, at trade prices for card shops and resellers. Prices are on every listing and drop as you buy more. No account, no application, and every order ships tracked with a commercial invoice.',
    'footer_blurb' => 'Pokarumi (ポカルミ) is an independent wholesale supplier in Japan, sending sealed Pokémon and One Piece product and singles to card shops, online sellers and event organisers worldwide.',
    'home_seo_title' => 'Wholesale Pokémon & One Piece Cards in Bulk',
    'home_seo_desc' => 'Wholesale Pokémon and One Piece cards from Japan: Japanese and English booster boxes, ETB cases and singles in bulk for card shops. Trade prices, no account.',
    'home_intro' => '## Bulk Pokémon and One Piece cards, wholesale from Japan

{brand} is an independent wholesale supplier in Japan. We sell sealed Pokémon Trading Card Game and One Piece Card Game product, Japanese and English, to card shops, online stores, box breakers, tournament organisers and collectors who buy by the box. Every listing shows its bulk prices, and every order leaves Japan tracked.

### English Pokémon booster boxes and ETBs

Restock with [Elite Trainer Boxes](category:etb), [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes), 36-pack [booster boxes](cards:english-pokemon-booster-boxes), [booster bundles](cards:pokemon-booster-bundles) and [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections). The range runs from Mega Evolution preorders such as [Delta Reign](set:delta-reign) and [Flowing Fists](set:flowing-fists) back to the out-of-print sets your customers still ask for: [151](set:scarlet-violet-151), [Prismatic Evolutions](set:prismatic-evolutions) and [Evolving Skies](set:evolving-skies).

### Japanese Pokémon booster boxes

Japanese sets come out months before their English versions, which makes them strong sellers for shops that want new cards first. Our sealed [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) ship straight from Japan: new releases like [Storm Emeralda](set:storm-emeralda) and [30th Celebration](set:30th-celebration), and proven sellers like [Eevee Heroes](set:eevee-heroes-s6a) and [VSTAR Universe](set:vstar-universe-s12a). New to stocking Japanese cards? Read our guide to [Japanese Pokémon cards](guide:japanese-pokemon-cards).

### One Piece Card Game wholesale

[One Piece booster boxes](category:onepiece) in English and Japanese, from OP-01 Romance Dawn to the latest set, with Extra Boosters, Premium Boosters, starter decks and preorders for upcoming releases. The [One Piece booster box guide](guide:one-piece-card-game-booster-box-guide) covers every set.

## How wholesale works here

There is no account to open and no approval to wait for. Each listing shows its price at 4, 6, 10 and 24 units, with lower prices again on [factory-sealed cases](page:cases), and your cart shows exactly what your invoice will say. Checkout adds shipping and an estimate of import duty for your country, so you know your landed cost before you pay. [Preorders](page:preorders) are invoiced only once stock is allocated to you. For allocations and standing orders, see our guide to [buying Pokémon cards wholesale](guide:how-to-buy-pokemon-cards-wholesale).

## Genuine stock in its factory seal

Everything we sell is genuine and arrives in the manufacturer\'s original seal, never resealed, repacked or reprinted. See our [authenticity guarantee](page:authenticity), or learn [how to spot a resealed box](guide:how-to-spot-resealed-pokemon-products) from any seller.',
    'shipping_policy' => 'Each {brand} order leaves Japan tracked. Below, in plain language: how we ship, what it costs, how long it takes and how customs works. For damaged, short or wrong deliveries, see [Returns](page:returns). Whatever this page says, the shipping price at checkout is the one that applies to your order.

## Delivery options and rates

{rates}

## Free shipping

When the goods in your order total more than **{free_ship}**, {standard} delivery is free to every country we ship to. Checkout applies it on its own; there\'s no code. Need it sooner? Pick {express} and pay only the gap between {express} and {standard}.

The threshold looks at the goods in your order in US dollars, after quantity breaks and before shipping. Import duty and taxes never count towards it.

## Order to delivery

1. **You order** and immediately receive an email with your order reference.
2. **You pay.** Depending on the method, either on the next page, or with payment details and an invoice we email within {reply_hours} hours.
3. **Payment clears** and the stock is allocated to you.
4. **We pack and ship** your order from Japan within {hold_hours} hours.
5. **Your tracking number is emailed** as soon as the label exists.
6. **The parcel arrives.** Check it promptly (see below).

Delivery times count from when the parcel leaves us, not from when you order.

## Tracking

All parcels are tracked, and your tracking number is emailed on the day the label is made. A fresh tracking number may take 24–48 hours to show its first scan; that\'s normal. The usual sequence is: label created → accepted in Japan → export customs → in transit → import customs → out for delivery → delivered.

If the tracking hasn\'t changed in 5 working days, email us and we\'ll press the carrier.

## Delivery times and delays

Delivery times are estimates in working days from dispatch, not promises. They can run longer when:

- your country\'s customs holds the parcel for inspection
- there\'s a holiday in Japan (New Year, Golden Week in early May, Obon in mid-August) or in your country
- bad weather or a natural disaster interrupts flights and roads
- carriers are behind, for instance before Christmas
- the address is remote, incomplete or difficult to reach

Stocking up for a store opening, release event or stream? Pick {express} and leave yourself a few days\' margin.

## Customs, duty and taxes

Because your order comes from Japan, it clears customs in your country. Our prices and shipping **don\'t include** import duty, VAT/GST, sales tax or carrier clearance fees. The buyer pays these, normally to the carrier at delivery.

**Checkout works out an estimate.** Choose your country and the order summary shows the import duty and VAT or GST to expect, with a link to that country\'s customs page. Each country\'s rules, with a worked example, are under [customs by country](page:shipping#customs-by-country).

**The exception: US parcels by {standard}.** For parcels with goods up to US$2,500, we pay the US duty before dispatch and add it to your order, so nothing is due at delivery. By {express}, or over US$2,500, duty is collected the normal way.

Every parcel is declared truthfully, with its real contents and value. We can\'t label orders as gifts or under-declare their value.

If the import charges are refused, the parcel returns to Japan. See [returned to sender](page:shipping#returned-to-sender).

## Delivery address

Before ordering, check the recipient\'s name, street address, apartment or suite number, city, state or region, ZIP or postal code and phone number. Carriers call that number with customs questions and to arrange delivery.

Need a different address? Email us right away with your order reference. We can change it until the parcel goes to the carrier; after that it generally can\'t be redirected.

## Packing

- **Sealed product** travels in its factory shrink wrap, boxed and padded so it can\'t shift.
- **Cases** travel in the original distributor carton, inside an outer box when the size allows.
- **Single cards** travel sleeved and toploaded, sealed against moisture, in a rigid mailer or box.
- **Graded cards** travel with the slab wrapped and boxed so the case is protected from knocks.

## When something goes wrong

### Inspect your parcel on arrival

Open the parcel promptly and check:

- the outer box for crushing, tears or water damage
- the item count against your order confirmation
- the shrink wrap and seals on sealed product
- the condition of singles, and the labels on graded slabs

If something\'s wrong, **keep it all**: the outer box and its label, the packing and the items. Photograph everything before throwing anything out, since carriers ask for photos. For high-value orders, record the unboxing on video.

### Transit damage

Email [{email}](mailto:{email}) within **7 days of delivery** with your order reference and photos of the parcel (every side, plus the label), the packing and the damage. It\'s covered by our [delivery guarantee](page:delivery-guarantee): you pick a replacement or a full refund for the damaged items, shipping included.

Light shelf wear on sealed boxes, like a small dent, scuff or crease in the wrap from factory and distributor handling, is normal and doesn\'t count as transit damage. Unsure? Send photos and ask.

### Missing or wrong items

Check what arrived against your order confirmation. If an item is missing or you got the wrong one, leave the wrong item unopened. Email us within 7 days with your order reference, what\'s missing or wrong, and photos of the delivery. We\'ll send what you ordered or refund it, and if we made the mistake we pay the return shipping as well.

### Lost parcels

If the parcel still hasn\'t arrived 10 working days after the latest delivery estimate, or tracking has been still for 7 working days, email us and we\'ll start a trace with the carrier. If the carrier confirms the loss, our [delivery guarantee](page:delivery-guarantee) applies: a replacement package or a full refund of your order, shipping included, whichever you choose.

### Shown as delivered but not received

Look around your property, ask neighbours and your building\'s reception or mailroom, and check the tracking page for a delivery photo or signature. Still nothing after 48 hours? Email us: we\'ll open a claim with the carrier and help however we can.

### Returned to sender

A parcel comes back to us if the address is wrong or incomplete, delivery attempts fail, it isn\'t collected, or import charges are refused. We\'ll contact you: we can send it again once the new shipping is paid, or refund the order minus shipping in both directions and any charges billed to us.

## Returns

Pokémon cards and sealed product are collectibles, valued on their condition and on certainty about what\'s inside. That means:

- **Talk to us within 7 days of delivery, before you send anything back.** Returns we haven\'t agreed can\'t be accepted.
- **Sealed product** can be returned only unopened, in its original shrink wrap and in the condition it arrived in.
- **Opened product** (boxes, packs, cases or tins) can\'t be returned, since its contents can\'t be verified any more.
- **Singles and graded slabs** must come back in the same holder or slab, in the same condition. Slab certification numbers are checked against what we sent.
- **Change-of-mind returns** are at our discretion. If we agree, you cover the return shipping and any import charges, and we refund the goods once they\'re back and inspected.
- **Our errors cost you nothing.** Damaged, wrong and missing items never mean return shipping for you.

## Refunds

An approved refund is sent within 5 working days, by the method you paid with:

- **Bitcoin and other crypto:** paid to a wallet address you confirm by email, for the US-dollar value of the refunded items at the rate on the refund date. Network fees are taken from the amount sent.
- **Other methods:** through the same method where it supports refunds, or otherwise by bank transfer.

Your bank, card or wallet may take a few extra days to show it. Shipping is refunded when the fault was ours.

## Cancellations and preorders

An order can be cancelled at no charge any time before dispatch: email us with the order reference. Once shipped, the returns rules above apply.

Preorders are invoiced when stock is allocated, not at the time of ordering, and ship once stock arrives, normally on or just after the Japanese release date. The Pokémon Company sets release dates and occasionally moves them. If we can\'t fulfil a preorder, it\'s refunded in full.

## Authenticity guarantee

All our stock is genuine, bought through Japanese distribution and sent exactly as it left the factory. If you ever have doubts about an item, keep it as it arrived and email us photos. We\'ll investigate immediately and put it right.

## Questions

### Can you send Pokémon cards to the USA?

Yes, tracked from Japan to the USA: {standard} takes {standard_days} and {express} takes {express_days}.

### Is shipping free?

On orders over {free_ship}, yes: {standard} delivery is free anywhere we ship, and {express} costs just the difference.

### What does shipping cost?

It depends on the weight of your order and its destination. Checkout shows the exact price before you order, and the rate table above shows how it\'s calculated.

### Where\'s my tracking number?

It\'s emailed when your order ships. A new tracking number can take 24–48 hours to show its first scan.

### Do I pay import duty or taxes?

In most cases, yes. Our prices don\'t include import duty, taxes or carrier fees: checkout estimates them for your country and the carrier collects them at delivery. The exception is US parcels by {standard} with goods up to US$2,500, where we prepay the duty and add it to your order.

### My parcel arrived damaged. What now?

Keep the parcel, packing and items, take photos, and email us within 7 days of delivery. You pick a replacement or a full refund: see our [delivery guarantee](page:delivery-guarantee).

### Can an opened booster box be returned?

No. Opened boxes, packs and cases can\'t come back because their contents can\'t be verified. Unopened sealed product can be returned by agreement.

### Can I change the delivery address?

Yes, until the parcel is handed to the carrier. Email us with your order reference as soon as you can.

### Can I cancel?

Yes, at no charge until dispatch. Email us with your order reference.

### How do Bitcoin refunds work?

They go to a wallet address you confirm by email, for the US-dollar value of the refunded items at that day\'s rate, minus network fees.

## Contact

Email [{email}](mailto:{email}) with your order reference, your tracking number if you have it, what went wrong, and photos where useful. You\'ll hear back within {reply_hours} hours.

{company} · {address}',
  ),
  'categories' => 
  array (
    'boxes' => 
    array (
      'label' => 'Booster Boxes',
      'slug' => 'booster-boxes',
      'blurb' => 'Sealed Pokémon booster boxes in English and Japanese, with bundles, loose packs and full cases.',
      'h1' => 'Pokémon booster boxes, English & Japanese',
      'seo_title' => 'Pokémon Booster Box Wholesale: Japanese & English, Bulk Prices',
      'seo_desc' => 'Buy Pokémon booster boxes wholesale from Japan: Japanese 30-pack boxes, English 36-pack displays, booster bundles and factory cases, with bulk prices at every quantity.',
      'intro' => '## Japanese Pokémon booster boxes

A booster box is one set\'s packs in a single sealed display, and it\'s the cheapest way to buy Pokémon packs in quantity. Japanese boxes run smaller than English ones. A typical Japanese main-set box has 30 packs of 5 cards; special sets vary, so a [151](set:151) box, for example, has 20 packs of 7.

Our Japanese shelf covers the current [Mega Evolution](set:mega-evolution) sets and the [Scarlet & Violet](set:scarlet-violet) sets collectors still ask for, with sealed cases for larger orders. Each box leaves Japan in its factory seal, and each listing shows how the price per box falls as the quantity rises.

First time buying Japanese? Start with [how Japanese Pokémon cards differ](guide:japanese-pokemon-cards).

## English Pokémon booster boxes

The English booster display holds 36 packs of 10 cards. We carry them from the current [Mega Evolution](set:mega-evolution-english) sets back through [Scarlet & Violet](set:scarlet-violet-english), along with factory cases of 6 boxes: browse [English Pokémon booster boxes](cards:english-pokemon-booster-boxes). Special sets such as [Prismatic Evolutions](set:prismatic-evolutions) and [151](set:scarlet-violet-151) never had an English booster box, so the 6-pack [booster bundle](cards:pokemon-booster-bundles) is the nearest equivalent.

Torn between formats? Compare them in [booster box vs ETB vs booster bundle](guide:pokemon-booster-box-vs-etb-vs-booster-bundle).

## Questions

### How many packs come in a Pokémon booster box?

English: 36 packs of 10 cards. Japanese main sets: usually 30 packs of 5 cards. Japanese high-class sets: 10 packs of 10 cards.

### Do you sell English or Japanese booster boxes?

Both, and each listing names its language. Japanese boxes ship straight from Japan.

### Can I buy a sealed case of booster boxes?

Yes. An English case holds 6 boxes. Browse our [sealed cases](page:cases), or [ask for a quote](page:quote) if you need several.

### Where do you ship booster boxes?

Anywhere in the world, from Japan, with tracking on every parcel. Details are on [Shipping & customs](page:shipping).',
    ),
    'etb' => 
    array (
      'label' => 'Elite Trainer Boxes',
      'slug' => 'elite-trainer-boxes',
      'blurb' => 'English Elite Trainer Boxes, single or by the case: packs plus sleeves, dice and storage.',
      'h1' => 'Pokémon Elite Trainer Boxes',
      'seo_title' => 'Pokémon Elite Trainer Box Wholesale: ETB Cases & Pokémon Center ETBs',
      'seo_desc' => 'Pokémon Elite Trainer Boxes wholesale, by the box or the 10-box case: Mega Evolution, 30th Celebration and Pokémon Center ETBs, factory sealed, from Japan.',
      'intro' => '## Elite Trainer Boxes

An Elite Trainer Box (ETB) puts booster packs together with sleeves, dice, damage counters and a storage box. That makes it a favourite gift and a reliable seller in any card shop.

Our ETBs span the Pokémon Trading Card Game\'s Mega Evolution series, including [Perfect Order](product:perfect-order-elite-trainer-box), [Ascended Heroes](product:mega-evolution-ascended-heroes-elite-trainer-box), [Chaos Rising](product:chaos-rising-elite-trainer-box) and [Pitch Black](product:pitch-black-elite-trainer-box), plus the [30th Celebration](set:30th-celebration) ETB and its full case.

The Elite Trainer Box is an English-language product, so every ETB here is the English edition; for Japanese product, look at our Japanese booster boxes.

ETBs sell in fours or in 10-box cases, and the price per box falls from 24. Every order ships tracked from Japan.

## Pokémon Center Elite Trainer Boxes

Each recent set also has a Pokémon Center edition, sold only through the official Pokémon Center. It carries more packs than the regular box (11 against 9 in most recent sets) and a promo you won\'t find elsewhere. Browse every [Pokémon Center Elite Trainer Box](cards:pokemon-center-elite-trainer-boxes), or read [Pokémon Center ETB vs regular ETB](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box) for the full comparison.

## Questions

### What\'s inside an Elite Trainer Box?

Booster packs (9 in most recent sets), 65 sleeves, 45 Energy cards, a player\'s guide, damage-counter dice, a coin-flip die, condition markers and a storage box with dividers.

### Are the Elite Trainer Boxes English?

Yes. ETBs are only made in English, so every one we sell is the English edition.

### Can I buy Elite Trainer Boxes in bulk?

Yes. The price per box steps down at 4, 6, 10 and 24, and the cart applies it for you. Some sets also come in sealed cases of 10.

### Where do you ship Elite Trainer Boxes?

Worldwide, tracked, from Japan.',
    ),
    'premium' => 
    array (
      'label' => 'Premium & Special Sets',
      'slug' => 'premium-special-sets',
      'blurb' => 'Ultra-Premium Collections, collection boxes, tins, blisters, decks and Build & Battle Boxes.',
      'h1' => 'Pokémon collections, UPCs, tins & blisters',
      'seo_title' => 'Pokémon Collection Boxes, Ultra-Premium Collections & Tins Wholesale',
      'seo_desc' => 'Wholesale Pokémon collection boxes, Ultra-Premium Collections, tins, mini tins, blisters, battle decks and Build & Battle Boxes, factory sealed and shipped from Japan.',
      'intro' => '## Pokémon boxes that aren\'t booster boxes

Plenty of Pokémon boxes hold more than packs. Collection boxes like the [30th Celebration Greninja ex Box](product:30th-celebration-greninja-ex-box) and the [Sylveon ex Box](product:30th-celebration-sylveon-ex-box) add a promo card to their packs. [Starter Set ex](product:starter-set-ex-eevee-ex) decks and the [MEGA Start Deck 100 Battle Collection](product:mega-start-deck-100-battle-collection) hand new players a deck they can use straight away.

Collectors marking Pokémon\'s 30th anniversary can pick up the [30th Celebration Premium Deck Set](product:30th-celebration-premium-deck-set-espeon-and-umbreon). Starter decks, meanwhile, are the gentlest way to learn the Pokémon Trading Card Game, and a cheap extra for any card shop.

## Ultra-Premium Collections, tins and blisters

The range goes further: [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections), the top tier of Pokémon sealed product; [tins and mini tins](cards:pokemon-tins); [Build & Battle Boxes](cards:pokemon-build-and-battle-boxes) for prereleases; and [booster packs and blisters](cards:pokemon-booster-packs-and-blisters) for the counter and the peg. If UPCs are new to you, read [what is a Pokémon Ultra-Premium Collection](guide:what-is-a-pokemon-ultra-premium-collection).

## Questions

### How is a collection box different from a booster box?

A collection box combines a handful of packs with promo cards and extras like a figure, binder or pin. A booster box contains packs and nothing else: 36 of them in an English box.

### What is an Ultra-Premium Collection?

The biggest Pokémon TCG collection boxes, with many packs, several foil promos and premium pieces. Our [UPC guide](guide:what-is-a-pokemon-ultra-premium-collection) goes through them.

### Are these products in English?

Yes, unless the listing says Japanese. Each product page names its language.',
    ),
    'singles' => 
    array (
      'label' => 'Single Cards',
      'slug' => 'single-cards',
      'blurb' => 'Japanese single cards at the top of each set: Special Illustration Rares, full art, gold and PSA graded.',
      'h1' => 'Rare Pokémon cards: Japanese singles',
      'seo_title' => 'Rare Pokémon Singles & PSA Graded Pokémon Cards in Bulk',
      'seo_desc' => 'Rare Pokémon single cards and PSA graded slabs: Special Illustration Rares, full art and gold cards, Japanese and English, at bulk prices for shops and resellers.',
      'intro' => '## Rare and high-value Pokémon cards

We only stock singles from the top of each set: full-art Special Illustration Rares, textured gold Hyper Rares and the highest Mega Evolution rarities, such as the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur). Browse [Charizard cards](cards:charizard-pokemon-cards), [Pikachu cards](cards:pikachu-pokemon-cards), [Gengar](cards:gengar-pokemon-cards) and a [PSA 10 Pikachu](cards:psa-graded-pokemon-cards).

Ungraded cards are Near Mint and travel in a sleeve and toploader. To decode SAR, SR, UR and the other rarity marks, see [Pokémon card rarities](guide:pokemon-card-rarities); for what moves prices, read [how much Pokémon cards are worth](guide:pokemon-card-values).',
    ),
    'accessories' => 
    array (
      'label' => 'Accessories',
      'slug' => 'accessories',
      'blurb' => 'Binders, sleeves, deck boxes, playmats and card storage.',
      'h1' => 'Pokémon card binders, sleeves & deck boxes',
      'seo_title' => 'Pokémon Card Binders, Sleeves & Deck Boxes Wholesale',
      'seo_desc' => 'Wholesale Pokémon card binders, sleeves, deck boxes and playmats for your counter, from 9-pocket Mega Evolution binders to Ultra PRO sleeves, in bulk packs.',
      'intro' => '## Pokémon card binders and sleeves

Cards stay Near Mint when they live in the right sleeve and a decent binder. Our [9-pocket Pokémon card binder](product:pokemon-tcg-9-pocket-binder-mega-evolution-series) fits nine cards to a page behind Mega Evolution artwork. For sleeves, choose from [Ultra PRO Pikachu Deck Protectors](product:ultra-pro-pikachu-deck-protector-sleeves-65-ct) or character designs such as [Celebi & Furret](product:celebi-and-furret-deck-sleeves) and [Mega Rayquaza](product:storm-emeralda-mega-rayquaza-deck-sleeves).

Pokémon cards measure 63 × 88 mm and take standard-size sleeves; the [Pokémon card size guide](guide:pokemon-card-size) explains the fit. Accessories come in bulk packs for shops, and the unit price drops as quantities rise.',
    ),
    'onepiece' => 
    array (
      'label' => 'One Piece Card Game',
      'slug' => 'one-piece-card-game',
      'blurb' => 'One Piece Card Game booster boxes, extra boosters and starter decks, in English and Japanese.',
      'h1' => 'One Piece Card Game booster boxes & starter decks',
      'seo_title' => 'One Piece Cards Wholesale: Booster Boxes & Starter Decks',
      'seo_desc' => 'Wholesale One Piece cards from Japan: One Piece Card Game booster boxes OP-01 to OP-19, Extra Boosters, Premium Boosters and starter decks, English and Japanese.',
      'intro' => '## One Piece Card Game booster boxes

Our One Piece Card Game shelf carries Bandai\'s sealed product: every main booster set from OP-01 Romance Dawn on, the Extra Booster (EB) and Premium Booster (PRB) lines, and starter decks for new players and event nights. Most of it is the English edition, with selected Japanese boxes, decks and Premium Bandai items shipped from Japan. Coming sets are open for preorder.

Each listing shows its bulk prices: the box price drops at 4, 6, 10 and 24, and the cart applies the right one. Orders leave Japan tracked to any country; see [Shipping & customs](page:shipping), or [ask for a quote](page:quote) on full cases and standing orders.

## Questions

### How many packs are in a One Piece booster box?

An English main-set box (OP-01 onwards) holds 24 packs of 12 cards; Japanese main-set boxes hold 24 packs of 6. Extra and Premium Booster boxes vary, so check the listing.

### Are your One Piece products English or Japanese?

Mostly English. Japanese editions are labelled Japanese in the product name and on the listing.

### Which One Piece sets do you carry?

The main booster sets from [OP-01 Romance Dawn](product:one-piece-op-01-romance-dawn-booster-box) onwards, Extra Boosters EB-01 to EB-06, Premium Boosters PRB-01 and PRB-02, and starter decks. Our [One Piece booster box guide](guide:one-piece-card-game-booster-box-guide) walks through them.

### Where do you ship One Piece booster boxes?

Worldwide, tracked, from Japan, and the price per box falls at 4, 6, 10 and 24.',
    ),
  ),
  'series' => 
  array (
    'mega' => 
    array (
      'name' => 'Mega Evolution',
      'slug' => 'mega-evolution',
      'h1' => 'Pokémon TCG Mega Evolution sets: Japanese booster boxes & singles',
      'seo_title' => 'Japanese Pokémon Mega Evolution Sets: Booster Boxes Wholesale',
      'seo_desc' => 'Japanese Mega Evolution sets from Japan: Mega Brave, Mega Symphonia, Inferno X, Mega Dream ex, Nihil Zero, Ninja Spinner, Abyss Eye, Storm Emeralda and more.',
      'intro' => 'Japan relaunched Mega Evolution in the Pokémon Trading Card Game in 2025 with a pair of sets, [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia). Every release since has added more Mega Pokémon ex, from Mega Gengar ex in [Mega Dream ex](set:mega-dream-ex) to Mega Rayquaza ex in [Storm Emeralda](set:storm-emeralda).

Each Mega Evolution set we carry is listed below, with its sealed booster boxes, Elite Trainer Boxes and the key singles. Japan always gets these sets first, so Japanese Mega Evolution packs land well ahead of the English editions.',
    ),
    'sv' => 
    array (
      'name' => 'Scarlet & Violet',
      'slug' => 'scarlet-violet',
      'h1' => 'Pokémon TCG Scarlet & Violet sets from Japan',
      'seo_title' => 'Japanese Scarlet & Violet Pokémon Sets: Booster Boxes Wholesale',
      'seo_desc' => 'Japanese Scarlet & Violet Pokémon sets from Japan: 151, Terastal Festival ex, Heat Wave Arena and Glory of Team Rocket booster boxes and singles, at bulk prices.',
      'intro' => 'Scarlet & Violet ran in the Pokémon Trading Card Game from 2023 until Mega Evolution took over in 2025, and it left behind some of the most collected Japanese sets of any era: [151](set:151), which returns to the first 151 Pokémon, and [Terastal Festival ex](set:terastal-festival-ex) among them.

We still have sealed Scarlet & Violet boxes from Japan, [Heat Wave Arena](set:heat-wave-arena) and [Glory of Team Rocket](set:glory-of-team-rocket) included. Once a set goes out of print, sealed boxes only get scarcer.',
    ),
    'mega-en' => 
    array (
      'name' => 'Mega Evolution (English)',
      'slug' => 'mega-evolution-english',
      'h1' => 'Pokémon TCG Mega Evolution in English: ETBs, booster boxes & bundles',
      'seo_title' => 'English Mega Evolution Pokémon Sets: ETBs & Booster Boxes Wholesale',
      'seo_desc' => 'English Mega Evolution Pokémon sets: Delta Reign, Phantasmal Flames, Ascended Heroes, Perfect Order, Chaos Rising and Pitch Black ETBs, booster boxes and bundles.',
      'intro' => 'In English, the Mega Evolution series returned Mega Pokémon to the Pokémon Trading Card Game. We carry each English Mega Evolution set across the formats: Elite Trainer Boxes, Pokémon Center ETBs, booster displays, bundles, Build & Battle Boxes and blisters, all priced lower in bulk.',
    ),
    'sv-en' => 
    array (
      'name' => 'Scarlet & Violet (English)',
      'slug' => 'scarlet-violet-english',
      'h1' => 'Pokémon TCG Scarlet & Violet in English',
      'seo_title' => 'English Scarlet & Violet Pokémon Sets: ETBs & Booster Boxes Wholesale',
      'seo_desc' => 'English Scarlet & Violet Pokémon sets: Prismatic Evolutions, 151, Destined Rivals, Surging Sparks, Black Bolt, White Flare and more, as ETBs, boxes and bundles.',
      'intro' => 'Some of the most collected English Pokémon sets of all came out of Scarlet & Violet, from 151 and Paldean Fates to Prismatic Evolutions. Across the series we carry sealed Elite Trainer Boxes, Pokémon Center ETBs, booster displays, bundles and collections, each priced lower in bulk.',
    ),
    'swsh-en' => 
    array (
      'name' => 'Sword & Shield (English)',
      'slug' => 'sword-shield-english',
      'h1' => 'Pokémon TCG Sword & Shield in English',
      'seo_title' => 'English Sword & Shield Pokémon Sets: Crown Zenith & Celebrations',
      'seo_desc' => 'Sealed English Sword & Shield Pokémon product: Crown Zenith Elite Trainer Boxes and figure collections, and the Celebrations Ultra-Premium Collection.',
      'intro' => 'Sword & Shield sealed product is no longer printed, which is exactly why collectors hold it unopened. Our stock covers Crown Zenith Elite Trainer Boxes, its premium figure collections and the Celebrations Ultra-Premium Collection.',
    ),
    'exstar' => 
    array (
      'name' => 'ex★ (Japanese)',
      'slug' => 'ex-star-japanese',
      'h1' => 'Pokémon TCG ex★ sets from Japan: booster boxes & Battle Start Decks',
      'seo_title' => 'Japanese Pokémon ex★ Sets: Magma Heartbeat Preorders & More',
      'seo_desc' => 'Preorder Japanese Pokémon ex★ booster boxes: Magma Heartbeat, Lightning Impact and Aurora Ripples, releasing May 21, 2027, shipped factory sealed from Japan.',
      'intro' => 'Japan opens the Pokémon TCG ex★ series on May 21, 2027 with three expansions on the same day, [Magma Heartbeat](set:magma-heartbeat), [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples), plus six ex★ Battle Start Decks. Booster boxes are open for preorder now, and they leave Japan as soon as they\'re released.',
    ),
    'swsh' => 
    array (
      'name' => 'Sword & Shield (Japanese)',
      'slug' => 'sword-shield-japanese',
      'h1' => 'Pokémon TCG Sword & Shield sets from Japan',
      'seo_title' => 'Japanese Sword & Shield Pokémon Booster Boxes: VSTAR Universe & More',
      'seo_desc' => 'Sealed Japanese Sword & Shield booster boxes shipped from Japan: VSTAR Universe (S12a), Lost Abyss (S11), Pokémon GO (S10b) and Eevee Heroes (S6a).',
      'intro' => 'Japan stopped printing Sword & Shield booster boxes long ago, and sets such as Eevee Heroes and VSTAR Universe now rank among the most collected Japanese boxes there are. Ours ship sealed, directly from Japan.',
    ),
  ),
  'sets' => 
  array (
    'Aura Seeker (Hadou Seeker)' => 
    array (
      'slug' => 'aura-seeker',
      'series' => 'mega',
      'code' => '',
      'intro' => 'Aura Seeker (Hadou Seeker) is a coming Japanese set in the Mega Evolution series. Booster boxes are on preorder now, and you\'re only invoiced once stock is allocated to you, not on the day you order.',
    ),
    'Storm Emeralda' => 
    array (
      'slug' => 'storm-emeralda',
      'series' => 'mega',
      'code' => 'M6',
      'intro' => 'Mega Rayquaza ex fronts Storm Emeralda (M6), a Japanese Mega Evolution expansion. Our range runs from sealed booster boxes, 12-box cases and Elite Trainer Boxes to the Mega Rayquaza ex Master Ultra Rare and Special Illustration Rare, with Mega Rayquaza sleeves to match.',
    ),
    '30th Celebration' => 
    array (
      'slug' => '30th-celebration',
      'series' => 'mega',
      'code' => 'M6a',
      'intro' => 'Pokémon turned 30 in 2026, and 30th Celebration is the set that marks it. Mewtwo ex and Mew ex lead, Umbreon ex, Salamence ex and Greninja ex follow, and each booster pack holds a Pikachu, drawn from 30 different Pikachu rares.

We carry the booster boxes, [Elite Trainer Boxes](product:30th-celebration-elite-trainer-box) and their cases, the Greninja ex and Sylveon ex boxes, the Espeon & Umbreon Premium Deck Set and the Tech Sticker Collection.',
      'seo_title' => 'Pokémon 30th Anniversary Cards Wholesale: 30th Celebration Boxes',
      'seo_desc' => 'Pokémon 30th Anniversary cards in bulk: 30th Celebration Japanese booster boxes, Elite Trainer Boxes, Ultra-Premium Collections and singles, from Japan.',
    ),
    'Abyss Eye' => 
    array (
      'slug' => 'abyss-eye',
      'series' => 'mega',
      'code' => 'M5',
      'intro' => 'Mega Darkrai ex and Mega Excadrill ex headline Abyss Eye (M5) in the Japanese Mega Evolution series. Here you\'ll find sealed Abyss Eye booster boxes and ETBs, the English Pitch Black Elite Trainer Box, and the Mega Darkrai ex and Mega Excadrill ex singles.',
    ),
    'Ninja Spinner' => 
    array (
      'slug' => 'ninja-spinner',
      'series' => 'mega',
      'code' => 'M4',
      'intro' => 'Ninja Spinner (M4) adds Mega Greninja ex and Mega Floette ex to Mega Evolution. Our stock covers a limited run of sealed Ninja Spinner booster boxes, the English Chaos Rising Elite Trainer Box, and singles of Mega Greninja ex and Mega Floette ex.',
    ),
    'Nihil Zero' => 
    array (
      'slug' => 'nihil-zero',
      'series' => 'mega',
      'code' => 'M3',
      'intro' => 'Nihil Zero (M3) belongs to the Japanese Mega Evolution series. We carry its sealed booster boxes and the English Perfect Order Elite Trainer Box.',
    ),
    'Mega Dream ex' => 
    array (
      'slug' => 'mega-dream-ex',
      'series' => 'mega',
      'code' => 'M2a',
      'intro' => 'The Mega Evolution series\' special set, Mega Dream ex (M2a), is where the Mega Gengar ex Special Illustration Rare lives. We carry sealed Mega Dream ex booster boxes, the English Ascended Heroes Elite Trainer Box and the Mega Gengar ex SIR itself.',
    ),
    'Inferno X' => 
    array (
      'slug' => 'inferno-x',
      'series' => 'mega',
      'code' => 'M2',
      'intro' => 'Inferno X (M2) is the Mega Evolution series\' second main set in Japan, stocked here as sealed booster boxes.',
    ),
    'Mega Symphonia' => 
    array (
      'slug' => 'mega-symphonia',
      'series' => 'mega',
      'code' => 'M1S',
      'intro' => 'Released in Japan in 2025 beside Mega Brave, Mega Symphonia (M1S) is one of the two sets that opened the Mega Evolution series.',
    ),
    'Mega Brave' => 
    array (
      'slug' => 'mega-brave',
      'series' => 'mega',
      'code' => 'M1L',
      'intro' => 'Mega Brave (M1L) and its twin, Mega Symphonia, opened Japan\'s Mega Evolution series in 2025.',
    ),
    'Glory of Team Rocket' => 
    array (
      'slug' => 'glory-of-team-rocket',
      'series' => 'sv',
      'code' => 'SV10',
      'intro' => 'Team Rocket\'s Pokémon return to the Pokémon TCG in Glory of Team Rocket (SV10), one of the most wanted Japanese Scarlet & Violet sets. We carry it as sealed booster boxes.',
    ),
    'Heat Wave Arena' => 
    array (
      'slug' => 'heat-wave-arena',
      'series' => 'sv',
      'code' => 'SV9a',
      'intro' => 'Heat Wave Arena (SV9a) is a Japanese expansion from the Scarlet & Violet era; we carry it as sealed booster boxes.',
    ),
    'Terastal Festival ex' => 
    array (
      'slug' => 'terastal-festival-ex',
      'series' => 'sv',
      'code' => 'SV8a',
      'intro' => 'Terastal Pokémon and every Eevee evolution fill Terastal Festival ex (SV8a), Scarlet & Violet\'s special set, which English players know as Prismatic Evolutions. A Japanese box contains 10 packs of 10 cards.',
    ),
    151 => 
    array (
      'slug' => '151',
      'series' => 'sv',
      'code' => 'SV2a',
      'seo_title' => '151 Pokémon Cards — Japanese 151 Booster Box & Charizard',
      'seo_desc' => 'Japanese 151 Pokémon cards (SV2a): sealed 151 booster boxes and the Charizard ex Special Illustration Rare, shipped from Japan to the USA.',
      'intro' => 'Pokémon Card 151 (SV2a) is the Japanese special set that goes back to the first 151 Pokémon of Red and Green, Bulbasaur through Mew. It\'s one of the most collected sets of Scarlet & Violet and came to English as Scarlet & Violet—151. A Japanese 151 box contains 20 packs of 7 cards, and the Charizard ex Special Illustration Rare is the card most people hope for.

## Pokémon 151 card list

Japanese 151 came out on 16 June 2023 with 210 cards: a 165-card main set of the original 151 Pokémon plus Trainers and Energy, then 45 secret rares, made up of 18 Art Rares (AR), 16 Super Rares (SR), 8 Special Art Rares (SAR) and 3 gold Ultra Rares (UR). Our [Pokémon card database](guide:pokemon-card-database) has more.

We carry sealed 151 booster boxes and packs, and the single cards of the set one by one, from the commons to the Charizard ex SAR, listed below in card-number order. Looking for more Charizard? See all our [Charizard Pokémon cards](cards:charizard-pokemon-cards).',
    ),
    'Delta Reign' => 
    array (
      'slug' => 'delta-reign',
      'series' => 'mega-en',
      'code' => '',
      'intro' => '',
    ),
    'Phantasmal Flames' => 
    array (
      'slug' => 'phantasmal-flames',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Mega Charizard X ex leads Phantasmal Flames, an English expansion in the Mega Evolution series, and that alone makes it one of the series\' most wanted sets. Japan saw the cards first in [Inferno X](set:inferno-x). We carry Phantasmal Flames booster boxes, Elite Trainer Boxes and the Pokémon Center ETB.',
    ),
    'Ascended Heroes' => 
    array (
      'slug' => 'ascended-heroes',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Ascended Heroes is the Mega Evolution series\' English special set, matching Japan\'s [Mega Dream ex](set:mega-dream-ex). With no booster box for special sets, the Elite Trainer Box and Pokémon Center ETB are how it gets opened.',
    ),
    'Perfect Order' => 
    array (
      'slug' => 'perfect-order',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Perfect Order is an English Mega Evolution expansion that mirrors Japan\'s [Nihil Zero](set:nihil-zero). Our range: booster boxes, bundles, Build & Battle Boxes, Elite Trainer Boxes and the Pokémon Center ETB.',
    ),
    'Chaos Rising' => 
    array (
      'slug' => 'chaos-rising',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Chaos Rising is an English Mega Evolution expansion that mirrors Japan\'s [Ninja Spinner](set:ninja-spinner), Mega Greninja ex and all. Our range: booster boxes, bundles, Build & Battle Boxes, Elite Trainer Boxes and the Pokémon Center ETB.',
    ),
    'Pitch Black' => 
    array (
      'slug' => 'pitch-black',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Pitch Black is an English Mega Evolution expansion that mirrors Japan\'s [Abyss Eye](set:abyss-eye), with Mega Darkrai ex. Our range: booster boxes, bundles, Build & Battle Boxes, Elite Trainer Boxes and the Pokémon Center ETB.',
    ),
    'Mega Evolution' => 
    array (
      'slug' => 'mega-evolution-english-base-set',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'The English Mega Evolution series began in 2025 with this set, which put Mega Pokémon back in the game through Mega Lucario ex and Mega Gardevoir ex. Japan had its cards first, in the twin sets [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia). We carry its booster boxes, both Elite Trainer Boxes (Mega Lucario and Mega Gardevoir) and their Pokémon Center editions.',
    ),
    'Black Bolt' => 
    array (
      'slug' => 'black-bolt',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Black Bolt is one half of Scarlet & Violet\'s 2025 pair of Unova special sets: Zekrom ex leads here, while Reshiram ex leads its twin, [White Flare](set:white-flare). Special sets come without booster boxes, so people open it through Elite Trainer Boxes and booster bundles. Japan\'s version uses the same name: see [Japanese Black Bolt (SV11B)](set:black-bolt-sv11b).',
    ),
    'White Flare' => 
    array (
      'slug' => 'white-flare',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'White Flare is one half of Scarlet & Violet\'s 2025 pair of Unova special sets: Reshiram ex leads here, while Zekrom ex leads its twin, [Black Bolt](set:black-bolt). Special sets come without booster boxes, so people open it through Elite Trainer Boxes and booster bundles. Japan\'s version uses the same name: see [Japanese White Flare (SV11W)](set:white-flare-sv11w).',
    ),
    'Destined Rivals' => 
    array (
      'slug' => 'destined-rivals',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Team Rocket\'s Pokémon and more Trainer\'s Pokémon returned in Destined Rivals (2025), and it soon became one of the hardest Scarlet & Violet sets to find. Japan had the cards first, in [Glory of Team Rocket](set:glory-of-team-rocket) and [Heat Wave Arena](set:heat-wave-arena).',
    ),
    'Journey Together' => 
    array (
      'slug' => 'journey-together',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'With Journey Together (2025), Trainer\'s Pokémon came back to the Pokémon TCG, pairing each Pokémon with the Trainer who raised it. Japan had the cards first, in [Battle Partners](set:battle-partners-sv9).',
    ),
    'Prismatic Evolutions' => 
    array (
      'slug' => 'prismatic-evolutions',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Eevee and its evolutions are the whole story of Prismatic Evolutions (2025), the Scarlet & Violet special set that became one of the most in-demand Pokémon releases of all. There\'s no booster box for special sets, so Elite Trainer Boxes, booster bundles and collections are how it\'s opened. Japan\'s version is [Terastal Festival ex](set:terastal-festival-ex).',
    ),
    'Surging Sparks' => 
    array (
      'slug' => 'surging-sparks',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Pikachu ex leads Surging Sparks (2024), one of the best-selling English expansions of Scarlet & Violet. Japan had the cards first, in [Super Electric Breaker](set:super-electric-breaker-sv8).',
    ),
    'Stellar Crown' => 
    array (
      'slug' => 'stellar-crown',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Stellar Crown (2024) centres on Terapagos ex and the Stellar Tera type. Japan had the cards first, in [Stellar Miracle](set:stellar-miracle-sv7).',
    ),
    'Shrouded Fable' => 
    array (
      'slug' => 'shrouded-fable',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Pecharunt ex and the Loyal Three star in Shrouded Fable (2024), a Scarlet & Violet special set. Japan had the cards first, in [Night Wanderer](set:night-wanderer-sv6a).',
    ),
    'Twilight Masquerade' => 
    array (
      'slug' => 'twilight-masquerade',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Twilight Masquerade (2024) took the Pokémon TCG to the Kitakami region and Ogerpon\'s masks. Japan had the cards first, in [Mask of Change](set:mask-of-change-sv6).',
    ),
    'Temporal Forces' => 
    array (
      'slug' => 'temporal-forces',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'ACE SPEC cards joined the Scarlet & Violet era in Temporal Forces (2024), together with Ancient and Future Pokémon. Japan had the cards first, in [Wild Force](set:wild-force-sv5k) and [Cyber Judge](set:cyber-judge-sv5m).',
    ),
    'Paldean Fates' => 
    array (
      'slug' => 'paldean-fates',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldean Fates (2024) is Scarlet & Violet\'s shiny special set, and its large shiny subset is what collectors open it for. Japan had the cards first, in the high-class set [Shiny Treasure ex](set:shiny-treasure-ex-sv4a).',
    ),
    'Scarlet & Violet—151' => 
    array (
      'slug' => 'scarlet-violet-151',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Scarlet & Violet—151 (2023) goes back to the first 151 Pokémon, Bulbasaur to Mew, and ranks among the most collected English Pokémon sets ever made. As a special set it has no English booster box, so ETBs, the Ultra-Premium Collection, bundles, mini tins and collections are the ways in. Japan\'s version is [151 (SV2a)](set:151).',
    ),
    'Obsidian Flames' => 
    array (
      'slug' => 'obsidian-flames',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'A Darkness-type Tera Charizard ex fronts Obsidian Flames (2023), a Scarlet & Violet expansion. Japan had the cards first, in [Ruler of the Black Flame](set:ruler-of-the-black-flame-sv3).',
    ),
    'Paldea Evolved' => 
    array (
      'slug' => 'paldea-evolved',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldea Evolved (2023) gave the Paldea starters their final evolutions in the Pokémon TCG. Japan had the cards first, in [Clay Burst](set:clay-burst-sv2d) and [Snow Hazard](set:snow-hazard-sv2p).',
    ),
    'Scarlet & Violet Base Set' => 
    array (
      'slug' => 'scarlet-violet-base-set',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'The Scarlet & Violet era opened with this 2023 set, led by Koraidon ex and Miraidon ex, each with an Elite Trainer Box of its own. Japan had the cards first, in [Scarlet ex](set:scarlet-ex-sv1s) and [Violet ex](set:violet-ex-sv1v).',
    ),
    'Crown Zenith' => 
    array (
      'slug' => 'crown-zenith',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Sword & Shield ended with Crown Zenith (2023) and its Galarian Gallery of full-art cards. Special sets come without booster boxes, so the Elite Trainer Box, the Pokémon Center ETB Plus and the Shiny Zacian and Zamazenta figure collections are how it\'s opened. Many of its cards appeared first in Japan\'s [VSTAR Universe](set:vstar-universe-s12a).',
    ),
    'Celebrations' => 
    array (
      'slug' => 'celebrations',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Celebrations (2021) marked 25 years of the Pokémon TCG with a Classic Collection of reprints from across the game\'s history. Sealed Celebrations product went out of print long ago, which is why collectors prize the Ultra-Premium Collection.',
    ),
    'Black Bolt (Japanese)' => 
    array (
      'slug' => 'black-bolt-sv11b',
      'series' => 'sv',
      'code' => 'SV11B',
      'intro' => 'Japan\'s Black Bolt (SV11B) is a Unova special set led by Zekrom ex, released in 2025 alongside [White Flare (SV11W)](set:white-flare-sv11w). The English set shares its name: see [Black Bolt](set:black-bolt).',
    ),
    'White Flare (Japanese)' => 
    array (
      'slug' => 'white-flare-sv11w',
      'series' => 'sv',
      'code' => 'SV11W',
      'intro' => 'Japan\'s White Flare (SV11W) is a Unova special set led by Reshiram ex, released in 2025 alongside [Black Bolt (SV11B)](set:black-bolt-sv11b). The English set shares its name: see [White Flare](set:white-flare).',
    ),
    'Battle Partners' => 
    array (
      'slug' => 'battle-partners-sv9',
      'series' => 'sv',
      'code' => 'SV9',
      'intro' => 'Trainer\'s Pokémon came back to the game in Japan with Battle Partners (SV9) in 2025. English players got the cards in [Journey Together](set:journey-together).',
    ),
    'Super Electric Breaker' => 
    array (
      'slug' => 'super-electric-breaker-sv8',
      'series' => 'sv',
      'code' => 'SV8',
      'intro' => 'Pikachu ex leads Super Electric Breaker (SV8) in Japan. English players got the cards in [Surging Sparks](set:surging-sparks).',
    ),
    'Paradise Dragona' => 
    array (
      'slug' => 'paradise-dragona-sv7a',
      'series' => 'sv',
      'code' => 'SV7a',
      'intro' => '',
    ),
    'Stellar Miracle' => 
    array (
      'slug' => 'stellar-miracle-sv7',
      'series' => 'sv',
      'code' => 'SV7',
      'intro' => 'Stellar Miracle (SV7) is the Japanese set built on Terapagos ex and the Stellar Tera type. English players got the cards in [Stellar Crown](set:stellar-crown).',
    ),
    'Night Wanderer' => 
    array (
      'slug' => 'night-wanderer-sv6a',
      'series' => 'sv',
      'code' => 'SV6a',
      'intro' => 'Pecharunt ex and the Loyal Three feature in Japan\'s Night Wanderer (SV6a). English players got the cards in [Shrouded Fable](set:shrouded-fable).',
    ),
    'Mask of Change' => 
    array (
      'slug' => 'mask-of-change-sv6',
      'series' => 'sv',
      'code' => 'SV6',
      'intro' => 'Ogerpon\'s masks entered the Pokémon TCG through Japan\'s Mask of Change (SV6). English players got the cards in [Twilight Masquerade](set:twilight-masquerade).',
    ),
    'Crimson Haze' => 
    array (
      'slug' => 'crimson-haze-sv5a',
      'series' => 'sv',
      'code' => 'SV5a',
      'intro' => '',
    ),
    'Wild Force' => 
    array (
      'slug' => 'wild-force-sv5k',
      'series' => 'sv',
      'code' => 'SV5K',
      'intro' => 'Wild Force (SV5K) and its twin [Cyber Judge](set:cyber-judge-sv5m) are the two Japanese sets whose cards became English [Temporal Forces](set:temporal-forces).',
    ),
    'Cyber Judge' => 
    array (
      'slug' => 'cyber-judge-sv5m',
      'series' => 'sv',
      'code' => 'SV5M',
      'intro' => 'Cyber Judge (SV5M) and its twin [Wild Force](set:wild-force-sv5k) are the two Japanese sets whose cards became English [Temporal Forces](set:temporal-forces).',
    ),
    'Shiny Treasure ex' => 
    array (
      'slug' => 'shiny-treasure-ex-sv4a',
      'series' => 'sv',
      'code' => 'SV4a',
      'intro' => 'Shiny Treasure ex (SV4a) is a Japanese high-class set devoted to shiny Pokémon, with 10 packs of 10 cards in every box. English players got the cards in [Paldean Fates](set:paldean-fates).',
    ),
    'Ancient Roar' => 
    array (
      'slug' => 'ancient-roar-sv4k',
      'series' => 'sv',
      'code' => 'SV4K',
      'intro' => 'Ancient Roar (SV4K) pairs with [Future Flash](set:future-flash-sv4m): two Japanese sets built on the Ancient and Future Paradox Pokémon, later combined in English as Paradox Rift.',
    ),
    'Future Flash' => 
    array (
      'slug' => 'future-flash-sv4m',
      'series' => 'sv',
      'code' => 'SV4M',
      'intro' => 'Future Flash (SV4M) pairs with [Ancient Roar](set:ancient-roar-sv4k): two Japanese sets built on the Ancient and Future Paradox Pokémon, later combined in English as Paradox Rift.',
    ),
    'Raging Surf' => 
    array (
      'slug' => 'raging-surf-sv3a',
      'series' => 'sv',
      'code' => 'SV3a',
      'intro' => '',
    ),
    'Ruler of the Black Flame' => 
    array (
      'slug' => 'ruler-of-the-black-flame-sv3',
      'series' => 'sv',
      'code' => 'SV3',
      'intro' => 'A Darkness-type Tera Charizard ex leads Japan\'s Ruler of the Black Flame (SV3). English players got the cards in [Obsidian Flames](set:obsidian-flames).',
    ),
    'Clay Burst' => 
    array (
      'slug' => 'clay-burst-sv2d',
      'series' => 'sv',
      'code' => 'SV2D',
      'intro' => 'Clay Burst (SV2D) pairs with [Snow Hazard](set:snow-hazard-sv2p); together their cards became English [Paldea Evolved](set:paldea-evolved).',
    ),
    'Snow Hazard' => 
    array (
      'slug' => 'snow-hazard-sv2p',
      'series' => 'sv',
      'code' => 'SV2P',
      'intro' => 'Snow Hazard (SV2P) pairs with [Clay Burst](set:clay-burst-sv2d); together their cards became English [Paldea Evolved](set:paldea-evolved).',
    ),
    'Triplet Beat' => 
    array (
      'slug' => 'triplet-beat-sv1a',
      'series' => 'sv',
      'code' => 'SV1a',
      'intro' => '',
    ),
    'Violet ex' => 
    array (
      'slug' => 'violet-ex-sv1v',
      'series' => 'sv',
      'code' => 'SV1V',
      'intro' => 'Violet ex (SV1V) and [Scarlet ex](set:scarlet-ex-sv1s) opened the Scarlet & Violet era in Japan. In English, their cards make up the [Scarlet & Violet base set](set:scarlet-violet-base-set).',
    ),
    'Scarlet ex' => 
    array (
      'slug' => 'scarlet-ex-sv1s',
      'series' => 'sv',
      'code' => 'SV1S',
      'intro' => 'Scarlet ex (SV1S) and [Violet ex](set:violet-ex-sv1v) opened the Scarlet & Violet era in Japan. In English, their cards make up the [Scarlet & Violet base set](set:scarlet-violet-base-set).',
    ),
    'VSTAR Universe' => 
    array (
      'slug' => 'vstar-universe-s12a',
      'series' => 'swsh',
      'code' => 'S12a',
      'intro' => 'Japan closed Sword & Shield with VSTAR Universe (S12a), a high-class set of 10 packs of 10 cards per box. Its alternate arts are some of the most collected Japanese cards there are, and many of them came to English in [Crown Zenith](set:crown-zenith).',
    ),
    'Lost Abyss' => 
    array (
      'slug' => 'lost-abyss-s11',
      'series' => 'swsh',
      'code' => 'S11',
      'intro' => 'Giratina VSTAR and the Lost Zone are at the heart of Lost Abyss (S11), from Japan\'s Sword & Shield era. English players got the cards in Lost Origin.',
    ),
    'Pokémon GO' => 
    array (
      'slug' => 'pokemon-go-s10b',
      'series' => 'swsh',
      'code' => 'S10b',
      'intro' => 'Pokémon GO (S10b) is the Japanese Sword & Shield set drawn from the Pokémon GO mobile game; the English release kept the same name.',
    ),
    'Eevee Heroes' => 
    array (
      'slug' => 'eevee-heroes-s6a',
      'series' => 'swsh',
      'code' => 'S6a',
      'intro' => 'Eevee and all its evolutions star in Eevee Heroes (S6a), the Japanese Sword & Shield set behind some of the era\'s most valuable alternate arts. English players got the cards in Evolving Skies, and sealed Japanese boxes are now serious collectibles.',
    ),
    'Flowing Fists' => 
    array (
      'slug' => 'flowing-fists',
      'series' => 'mega-en',
      'code' => 'ME07',
      'intro' => 'Flowing Fists (ME07) is the coming English expansion in the Mega Evolution series: prereleases from January 23, release on February 6, 2027. Elite Trainer Boxes, Pokémon Center ETBs, booster boxes, bundles, Build & Battle Boxes and factory cases are all open for preorder at bulk prices, and we only invoice once stock is allocated to you.',
    ),
    'Paradox Rift' => 
    array (
      'slug' => 'paradox-rift',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'The Ancient and Future Paradox Pokémon arrived in Paradox Rift (2023), fronted by Roaring Moon ex and Iron Valiant ex, which also feature on its two Elite Trainer Boxes. Japan had the cards first, in [Ancient Roar](set:ancient-roar-sv4k) and [Future Flash](set:future-flash-sv4m).',
    ),
    'Evolving Skies' => 
    array (
      'slug' => 'evolving-skies',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'No English Sword & Shield set is chased harder than Evolving Skies (2021), thanks to its Eeveelution and Dragon-type alternate arts, Umbreon VMAX and Rayquaza VMAX above all. Its sealed booster boxes and Elite Trainer Boxes have become collector pieces.',
    ),
    'Lost Origin' => 
    array (
      'slug' => 'lost-origin',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Lost Origin (2022) revolves around Giratina VSTAR and the Lost Zone, with a Trainer Gallery subset of character art. Japan had the cards first, in [Lost Abyss](set:lost-abyss-s11).',
    ),
    'Brilliant Stars' => 
    array (
      'slug' => 'brilliant-stars',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Pokémon VSTAR arrived in English with Brilliant Stars (2022), led by Charizard VSTAR and Arceus VSTAR, along with the very first Trainer Gallery subset. Japan had the cards first, in [Star Birth](set:star-birth-s9).',
    ),
    'Silver Tempest' => 
    array (
      'slug' => 'silver-tempest',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Lugia VSTAR leads Silver Tempest (2022), and its alternate art is one of the most valuable modern Pokémon cards. Japan had the cards first, in [Paradigm Trigger](set:paradigm-trigger-s12).',
    ),
    'Astral Radiance' => 
    array (
      'slug' => 'astral-radiance',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Astral Radiance (2022) took the Pokémon TCG to the Hisui region, with Origin Forme Dialga VSTAR, Origin Forme Palkia VSTAR and the first Radiant Pokémon.',
    ),
    'Fusion Strike' => 
    array (
      'slug' => 'fusion-strike',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'The biggest English Sword & Shield set, Fusion Strike (2021) is led by Mew VMAX and Gengar VMAX and holds some of the era\'s most collected alternate arts. Japan had the cards first, in [Fusion Arts](set:fusion-arts-s8).',
    ),
    'Chilling Reign' => 
    array (
      'slug' => 'chilling-reign',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Ice Rider and Shadow Rider Calyrex share Chilling Reign (2021) with the Galarian legendary birds, and its alternate arts are still in demand.',
    ),
    'Battle Styles' => 
    array (
      'slug' => 'battle-styles',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Battle Styles (2021) split Pokémon into Single Strike and Rapid Strike, with an Urshifu VMAX leading each side.',
    ),
    'Shining Fates' => 
    array (
      'slug' => 'shining-fates',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shining Fates (2021) is a special set whose Shiny Vault is packed with shiny Pokémon, Shiny Charizard VMAX among them. Special sets come without booster boxes, so the Elite Trainer Box is the usual way in.',
    ),
    'Pokémon GO (English)' => 
    array (
      'slug' => 'pokemon-go-english',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Pokémon TCG: Pokémon GO (2022) is the English special set drawn from the mobile game, with Radiant Charizard and Mewtwo VSTAR. Japan\'s equivalent is [Pokémon GO (S10b)](set:pokemon-go-s10b).',
    ),
    'Shiny Star V' => 
    array (
      'slug' => 'shiny-star-v-s4a',
      'series' => 'swsh',
      'code' => 'S4a',
      'intro' => 'Shiny Star V (S4a) is Japan\'s high-class set of shiny Pokémon, 10 packs of 10 cards in each box. English players got the cards in Shining Fates.',
    ),
    'VMAX Climax' => 
    array (
      'slug' => 'vmax-climax-s8b',
      'series' => 'swsh',
      'code' => 'S8b',
      'intro' => 'VMAX Climax (S8b) is a Japanese high-class set celebrating Pokémon VMAX, with Character Rare cards; each box holds 10 packs of 11.',
    ),
    'Star Birth' => 
    array (
      'slug' => 'star-birth-s9',
      'series' => 'swsh',
      'code' => 'S9',
      'intro' => 'Pokémon VSTAR debuted in Japan with Star Birth (S9), fronted by Charizard VSTAR and Arceus VSTAR. English players got the cards in [Brilliant Stars](set:brilliant-stars).',
    ),
    'Battle Region' => 
    array (
      'slug' => 'battle-region-s9a',
      'series' => 'swsh',
      'code' => 'S9a',
      'intro' => 'Battle Region (S9a) is a Japanese Sword & Shield expansion; English players got its cards in Astral Radiance.',
    ),
    'Dark Phantasma' => 
    array (
      'slug' => 'dark-phantasma-s10a',
      'series' => 'swsh',
      'code' => 'S10a',
      'intro' => 'Dark Phantasma (S10a) is a Japanese Sword & Shield expansion; English players got its cards in Lost Origin.',
    ),
    'Incandescent Arcana' => 
    array (
      'slug' => 'incandescent-arcana-s11a',
      'series' => 'swsh',
      'code' => 'S11a',
      'intro' => 'Incandescent Arcana (S11a) is a Japanese Sword & Shield expansion; English players got its cards in Silver Tempest.',
    ),
    'Paradigm Trigger' => 
    array (
      'slug' => 'paradigm-trigger-s12',
      'series' => 'swsh',
      'code' => 'S12',
      'intro' => 'Lugia VSTAR leads Paradigm Trigger (S12), from Japan\'s Sword & Shield era. English players got the cards in [Silver Tempest](set:silver-tempest).',
    ),
    'Fusion Arts' => 
    array (
      'slug' => 'fusion-arts-s8',
      'series' => 'swsh',
      'code' => 'S8',
      'intro' => 'Mew VMAX leads Fusion Arts (S8), from Japan\'s Sword & Shield era. English players got the cards in [Fusion Strike](set:fusion-strike).',
    ),
    'Blue Sky Stream' => 
    array (
      'slug' => 'blue-sky-stream-s7r',
      'series' => 'swsh',
      'code' => 'S7R',
      'intro' => 'Blue Sky Stream (S7R) gathers Dragon-type Pokémon behind Rayquaza VMAX, and its sealed boxes are some of the most valuable Japanese boxes of the period. English players got the cards in [Evolving Skies](set:evolving-skies).',
    ),
    'MEGA x MEGA Parade' => 
    array (
      'slug' => 'mega-x-mega-parade-m7a',
      'series' => 'mega',
      'code' => 'M7a',
      'intro' => 'MEGA x MEGA Parade (M7a) is the coming Japanese high-class set in the Mega Evolution series, reported for February 19, 2027 but not yet confirmed. Booster boxes are on preorder now, and we invoice once stock is allocated to you, not when you order.',
    ),
    'Magma Heartbeat' => 
    array (
      'slug' => 'magma-heartbeat',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Magma Heartbeat (ex★ 拡張パック「マグマの鼓動」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, with [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples). A 5-card pack costs ¥230. Sealed booster boxes are on preorder now, invoiced once stock is allocated to you.',
    ),
    'Lightning Impact' => 
    array (
      'slug' => 'lightning-impact',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Lightning Impact (ex★ 拡張パック「イナズマの衝撃」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, with [Magma Heartbeat](set:magma-heartbeat) and [Aurora Ripples](set:aurora-ripples). A 5-card pack costs ¥230. Sealed booster boxes are on preorder now, invoiced once stock is allocated to you.',
    ),
    'Aurora Ripples' => 
    array (
      'slug' => 'aurora-ripples',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Aurora Ripples (ex★ 拡張パック「オーロラの波紋」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, with [Magma Heartbeat](set:magma-heartbeat) and [Lightning Impact](set:lightning-impact). A 5-card pack costs ¥230. Sealed booster boxes are on preorder now, invoiced once stock is allocated to you.',
    ),
  ),
  'collections' => 
  array (
    0 => 
    array (
      'slug' => 'charizard-pokemon-cards',
      'title' => 'Charizard Pokémon cards',
      'h1' => 'Charizard Pokémon cards (Japanese)',
      'match' => 'charizard',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Japanese Charizard Pokémon Cards: SAR & Gold Hyper Rare',
      'seo_desc' => 'Japanese Charizard cards shipped from Japan: the 151 Charizard ex Special Illustration Rare and the gold Mega Charizard Y ex Hyper Rare, Near Mint, sleeved and toploaded.',
      'intro' => 'Few Pokémon are collected as widely as Charizard, and in most sets its cards are the ones with the highest prices. Our Japanese Charizard singles include the full-art Charizard ex Special Illustration Rare from [151](set:151) and the textured gold Mega Charizard Y ex Hyper Rare from the Mega Evolution era.

Every copy is Near Mint and travels in a sleeve and toploader. Why do some Charizard cards cost so much more than others? [How much Pokémon cards are worth](guide:pokemon-card-values) explains.',
    ),
    1 => 
    array (
      'slug' => 'pikachu-pokemon-cards',
      'title' => 'Pikachu Pokémon cards',
      'h1' => 'Pikachu Pokémon cards',
      'match' => 'pikachu',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pikachu Pokémon Cards: Special Illustration Rares & PSA 10',
      'seo_desc' => 'Pikachu ex Special Illustration Rares from Japan, a PSA 10 Gem Mint copy among them, plus Pikachu deck sleeves and an Ultra PRO Pikachu deck box, in bulk.',
      'intro' => 'Pikachu is Pokémon\'s mascot, and Pikachu cards find buyers among every type of collector. Here you\'ll find Pikachu ex Special Illustration Rares, one of them a [PSA 10 Gem Mint](cards:psa-graded-pokemon-cards) graded copy, along with Pikachu deck sleeves and an Ultra PRO Pikachu deck box.

Ungraded Pikachu cards travel in a sleeve and toploader; graded ones stay in their PSA slab.',
    ),
    2 => 
    array (
      'slug' => 'gengar-pokemon-cards',
      'title' => 'Gengar Pokémon cards',
      'h1' => 'Gengar Pokémon cards',
      'match' => 'gengar',
      'ids' => 
      array (
        0 => 'mega-dream-ex-m2a-booster-box',
      ),
      'cond' => '',
      'seo_title' => 'Mega Gengar ex Special Illustration Rare (Japanese) & Boxes',
      'seo_desc' => 'Mega Gengar ex Special Illustration Rare from Japanese Mega Dream ex, Near Mint, and sealed Mega Dream ex booster boxes for anyone who\'d rather pull it.',
      'intro' => 'Gengar\'s fans are among the most loyal in the Pokémon TCG, and the Mega Gengar ex Special Illustration Rare from [Mega Dream ex](set:mega-dream-ex) stands out even in the Mega Evolution era. Buy the card itself in Near Mint, or open sealed Mega Dream ex boxes and try your luck.',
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
      'seo_title' => 'PSA Graded Pokémon Cards: PSA 10 Slabs from Japan',
      'seo_desc' => 'PSA graded Pokémon cards from Japan, including a PSA 10 Gem Mint Pikachu ex Special Illustration Rare, shipped in the original PSA slab.',
      'intro' => 'A graded card has been inspected by a grading company and sealed in a tamper-evident holder. PSA grades from 1 to 10: PSA 10 (Gem Mint) is a card with virtually no flaws, PSA 9 is Mint and PSA 8 is Near Mint–Mint. A grade settles the question of condition, which is why graded cards, and PSA 10s above all, usually sell well above ungraded copies.

Our graded cards ship in their original PSA slab. Looking for ungraded cards? See our [rare single cards](category:singles), and read [how much Pokémon cards are worth](guide:pokemon-card-values) to see how grading moves prices.',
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
      'seo_title' => 'Pokémon Center Elite Trainer Box Wholesale: Every Recent Set',
      'seo_desc' => 'Wholesale Pokémon Center Elite Trainer Boxes for recent sets: Prismatic Evolutions, 151, Delta Reign, Phantasmal Flames and more, priced lower at 4, 6, 10 and 24.',
      'intro' => 'Each set\'s Pokémon Center Elite Trainer Box is the exclusive edition of its ETB. You get more packs than the regular box (11 against 9 in most sets) and a promo card of its own, plus the familiar sleeves, Energy and dice. Only the official Pokémon Center sells them, so they\'re the ETBs collectors want most.

Our range covers Pokémon Center ETBs from Mega Evolution and Scarlet & Violet, along with the Crown Zenith ETB Plus. The box price drops at 4, 6, 10 and 24. For the regular boxes, see every [Elite Trainer Box](category:etb).',
    ),
    5 => 
    array (
      'slug' => 'pokemon-ultra-premium-collections',
      'title' => 'Pokémon Ultra-Premium Collections',
      'h1' => 'Pokémon Ultra-Premium Collections (UPC)',
      'match' => 'ultra-premium,super-premium,upc —',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Ultra-Premium Collection Wholesale: UPCs, Sealed',
      'seo_desc' => 'Sealed Pokémon Ultra-Premium Collections: 30th Celebration Day and Night, Mega Charizard X ex, 151, Celebrations, Charizard and Arceus VSTAR UPCs, shipped from Japan.',
      'intro' => 'Ultra-Premium Collections (UPCs) sit at the top of Pokémon TCG sealed product: big boxes of booster packs, foil promos and premium collector pieces. Some buyers open them, many keep them sealed for display, and older UPCs like [Celebrations](set:celebrations) and the Sword & Shield Charizard UPC are among the most hunted Pokémon products of all.

Each UPC we sell is the English edition in its factory seal, with bulk prices on the listing. Buying by the case? Try the [30th Celebration UPC case](product:pokemon-30th-celebration-upc-factory-sealed-case-configuration).',
    ),
    6 => 
    array (
      'slug' => 'english-pokemon-booster-boxes',
      'title' => 'English Pokémon booster boxes',
      'h1' => 'English Pokémon booster boxes (36 packs)',
      'match' => 'booster display box,factory-sealed booster case',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'English Pokémon Booster Box Wholesale: 36-Pack Displays & Cases',
      'seo_desc' => 'English Pokémon booster displays of 36 packs: Delta Reign, Phantasmal Flames, Destined Rivals, Surging Sparks and more, plus factory cases of 6, at bulk prices.',
      'intro' => 'The English Pokémon booster box (booster display) holds 36 sealed packs of 10 cards. It\'s the cheapest way to open a set, and the box card shops sell packs from at the counter. We carry displays from the current Mega Evolution sets back through Scarlet & Violet, plus factory cases of 6 boxes for the lowest price per pack.

Prefer Japanese? Browse our [Japanese Pokémon booster boxes](cards:japanese-pokemon-booster-boxes).',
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
      'seo_title' => 'Japanese Pokémon Booster Box Wholesale, Shipped from Japan',
      'seo_desc' => 'Japanese Pokémon booster boxes in their original shrink wrap, shipped from Japan: Mega Evolution sets, 151, Shiny Treasure ex, VSTAR Universe, Eevee Heroes and more.',
      'intro' => 'Our Japanese Pokémon booster boxes ship directly from Japan in the factory\'s shrink wrap. Most hold 30 packs of 5 cards; high-class sets such as [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) and [VSTAR Universe](set:vstar-universe-s12a) hold 10 packs of 10. Japan gets each set before the English release, and collectors value the Japanese prints for their quality.

Buying Japanese for the first time? Read [Japanese Pokémon cards explained](guide:japanese-pokemon-cards).',
    ),
    8 => 
    array (
      'slug' => 'pokemon-booster-bundles',
      'title' => 'Pokémon booster bundles',
      'h1' => 'Pokémon booster bundles (6 packs)',
      'match' => 'booster bundle',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Booster Bundle Wholesale: 6-Pack Bundles',
      'seo_desc' => 'English Pokémon booster bundles, 6 sealed packs each: Prismatic Evolutions, 151, Destined Rivals, Black Bolt, White Flare, Delta Reign and more, at bulk prices.',
      'intro' => 'Six sealed packs from a single set: the booster bundle lets buyers open a set without paying for a whole [booster box](cards:english-pokemon-booster-boxes), and shops sell them steadily. The price per bundle drops at 4, 6, 10 and 24.',
    ),
    9 => 
    array (
      'slug' => 'pokemon-tins',
      'title' => 'Pokémon tins & mini tins',
      'h1' => 'Pokémon tins & mini tins',
      'match' => 'tin collection,ex tin,forces tin',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Tins & Mini Tins Wholesale: Packs & Promos',
      'seo_desc' => 'Sealed Pokémon TCG tins and mini tins: Mega Forces tins, 30th Celebration Sylveon ex and Greninja ex tins, and 151 and 30th Celebration mini tins, in bulk.',
      'intro' => 'A Pokémon tin packs booster packs with a promo or art card into a collectible tin. They stack neatly, make easy gifts and sell in every season.',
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
      'seo_title' => 'Pokémon Build & Battle Box Wholesale: Prerelease Kits',
      'seo_desc' => 'Sealed Pokémon Build & Battle Boxes for Delta Reign, Pitch Black, Chaos Rising and Perfect Order: 4 packs, a 40-card deck and a foil promo, priced for events.',
      'intro' => 'The Build & Battle Box is the Pokémon TCG\'s prerelease kit: 4 booster packs, a 40-card base deck and a foil promo. Organizers buy them by the case to run prerelease events.',
    ),
    11 => 
    array (
      'slug' => 'pokemon-booster-packs-and-blisters',
      'title' => 'Pokémon booster packs & blisters',
      'h1' => 'Pokémon booster packs & blisters',
      'match' => 'blister,booster pack',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Booster Packs & Blisters Wholesale',
      'seo_desc' => 'Sealed Pokémon booster packs and blisters: sleeved and loose packs, 3-pack blisters, checklane and premium checklane blisters, with bulk prices from 10 packs.',
      'intro' => 'Loose packs and blisters for the counter, the peg, opening streams and prize support. Bulk pricing starts at 10 units.',
    ),
    12 => 
    array (
      'slug' => 'one-piece-booster-boxes',
      'title' => 'One Piece booster boxes',
      'h1' => 'One Piece Card Game booster boxes (English)',
      'match' => 'one piece op,one piece eb,one piece prb,one piece peb',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'One Piece Booster Boxes in English & Japanese, Wholesale',
      'seo_desc' => 'Sealed One Piece Card Game booster boxes: OP-01 Romance Dawn to OP-19, Extra Boosters EB-01 to EB-06 and Premium Boosters, at bulk prices, shipped from Japan.',
      'intro' => 'All the One Piece Card Game booster boxes we carry, from OP-01 Romance Dawn to the newest sets on preorder, with Extra Booster and Premium Booster boxes alongside. An English main-set box holds 24 packs of 12 cards. Our [One Piece booster box guide](guide:one-piece-card-game-booster-box-guide) explains each line.',
    ),
    13 => 
    array (
      'slug' => 'one-piece-starter-decks',
      'title' => 'One Piece starter decks',
      'h1' => 'One Piece Card Game starter decks (English)',
      'match' => 'one piece st-',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'One Piece Card Game Starter Deck Wholesale: Ready to Play',
      'seo_desc' => 'One Piece Card Game starter decks with a Leader, 50 cards and DON!! cards, ready to play, including decks on preorder, at bulk prices for shops and events.',
      'intro' => 'One Piece Card Game starter decks you can play straight away: a Leader, 50 cards and DON!! cards in each. They\'re the easiest way to start the game, and shops that run tournaments sell them all year.',
    ),
  ),
  'guides' => 
  array (
    0 => 
    array (
      'slug' => 'japanese-pokemon-cards',
      'updated' => '2026-09-24',
      'title' => 'Japanese Pokémon cards: how they differ and why collectors want them',
      'seo_title' => 'Japanese Pokémon Cards Explained: Sets, Packs & Buying Them',
      'seo_desc' => 'How Japanese Pokémon cards differ from English: earlier release dates, print quality, booster box contents and price, and how to buy them in the USA.',
      'body' => 'Every modern Pokémon Trading Card Game set starts life in Japanese. The cards reach English later, yet plenty of collectors, and a good number of players, would rather have the Japanese originals. This guide covers what sets them apart and what to check before buying.

## Japan gets every set first

Pokémon card sets are created and launched in Japan before anywhere else. The English release tends to arrive months afterwards, and it\'s often a mix or rework of several Japanese sets, which is why the names don\'t always line up. Japanese [151](set:151) turned into "Scarlet & Violet—151" in English, and [Terastal Festival ex](set:terastal-festival-ex) turned into "Prismatic Evolutions". Buying Japanese is the quickest route to the newest cards. Our [Pokémon card database](guide:pokemon-card-database) lists every Japanese set we carry, with set codes.

## Identical cards, different boxes

A Japanese card and an English card are the same size, 63 × 88 mm, so both go into the same [sleeves and binders](category:accessories). The packaging is where they part ways:

- A standard Japanese main-set booster box contains 30 packs of 5 cards; an English booster box contains 36 packs of 10.
- Japanese special sets don\'t follow one pattern: 151 comes as 20 packs of 7 cards, and Terastal Festival ex as 10 packs of 10.
- A Japanese box costs less, so collectors can open more sets for the same money.

## What draws collectors to Japanese cards

Collectors often find Japanese printing, cutting and centering more consistent, and that counts when a card goes off for grading. Certain cards and promos exist only in Japanese. And since Japan releases first, the latest Mega Evolution cards can be Japanese-only for months.

## Do Japanese cards work in games?

For casual games they\'re identical to English cards: same attacks, same HP, same rules, only the text is Japanese. Sanctioned tournaments set their own rules on card language, so ask your organiser before playing Japanese cards at an event. Our guides on [reading a Pokémon card](guide:how-to-read-a-pokemon-card) and [playing Pokémon cards](guide:how-to-play-pokemon-cards) apply to both languages.

## Getting Japanese Pokémon cards in the USA

Big US retailers like Walmart and Target stock English cards ([where to buy Pokémon cards](guide:where-to-buy-pokemon-cards)), so Japanese product usually comes through importers. Official Chinese-language cards are another product altogether: see [Chinese Pokémon cards](guide:chinese-pokemon-cards).

Each [booster box](category:boxes) and [single card](category:singles) we sell is bought in Japan and shipped to the USA, tracked. Checkout calculates shipping, orders over {free_ship} ship free, and US import duty may be due on delivery; [Shipping & customs](page:shipping) has the details.',
    ),
    1 => 
    array (
      'slug' => 'most-expensive-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'Record prices: the most expensive Pokémon cards ever sold',
      'seo_title' => 'The Most Expensive Pokémon Cards Ever Sold (2026 Records)',
      'seo_desc' => 'The record for a Pokémon card is $16.49M, paid for a PSA 10 Pikachu Illustrator in 2026. The top sales, first edition prints and what drives the prices.',
      'body' => 'No Pokémon card has sold for more than the **PSA 10 Pikachu Illustrator**. Goldin Auctions sold it in February 2026 for **$16,492,000**, a figure that puts it among the priciest trading cards of any kind. Below: why it fetched that, and the other cards at the top of the price list.

## What is the most expensive Pokémon card?

The Pikachu Illustrator. You could never pull it from a pack. It was awarded to winners of illustration contests held by Japan\'s CoroCoro Comic magazine in 1997–98, and just 39 were given out. A single copy has graded PSA 10 (Gem Mint), and that copy set the record.

## The Pokémon Illustrator card (Pikachu Illustrator)

Atsuko Nishida, who drew the original Pikachu, painted the artwork. Where other cards read "Trainer", this one reads "Illustrator", a tribute to the contest winners who received it, and no Pokémon card besides it carries that word. It has never been reprinted.

## Logan Paul\'s Pokémon card

The record-breaking copy was owned by YouTuber and wrestler Logan Paul. He paid **$5,275,000** for it in a private deal, which Guinness World Records listed as the highest price for a Pokémon card in a private sale, and he wore it into the ring at WrestleMania 38 in 2022. In February 2026 he sold it through Goldin for $16.49 million, about three times his purchase price.

## Top Pokémon card sales

- **Pikachu Illustrator, PSA 10:** $16,492,000, Goldin, February 2026.
- **Pikachu Illustrator, PSA 10:** $5,275,000, private sale to Logan Paul.
- **1st Edition Base Set Charizard, PSA 10:** $420,000 at PWCC in March 2022, and a further copy reportedly made $550,000 at Heritage Auctions in late 2025.
- **Trophy cards** from the earliest official tournaments, like the Pikachu No. 3 Trainer card from Japan\'s first official Pokémon card tournament in June 1997. Very few exist and sales are rare.

With cards this scarce, a price only changes when a copy changes hands, so records fall every few years, not every season.

## First edition Pokémon cards (1st Edition)

First edition cards belong to the first print run of the early English sets. You can tell them by a small black **Edition 1** stamp just under the left corner of the artwork. The 1999 Base Set exists in three main prints:

- **1st Edition:** has the stamp, and no shadow on the right edge of the art box. The most valuable.
- **Shadowless:** no stamp, no shadow. Next in value.
- **Unlimited:** the later print, where the art box has a shadow.

Most of the value sits in the holo rares, Charizard, Blastoise and Venusaur above all. After that it comes down to condition: a PSA 10 can sell for many times a PSA 8 of the same card. Fake first edition stamps exist, so buy graded copies from sellers you trust ([how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake)).

## What makes a Pokémon card expensive?

- **Rarity:** contest and tournament prizes were produced in tiny quantities ([the rarest Pokémon cards](guide:rarest-pokemon-cards)).
- **Condition:** high grades are hard to find for older cards.
- **Which Pokémon:** Pikachu and Charizard top nearly every price chart.
- **History:** first print runs of the original sets carry decades of nostalgia.

## Valuable modern Pokémon cards

A valuable collection doesn\'t need 1990s cards. Today\'s chase cards, such as Special Illustration Rares, gold Hyper Rares and the Mega Evolution series\' highest rarities, can reach hundreds or thousands of dollars in top condition. From our own stock: the [151 Charizard ex Special Illustration Rare](product:151-charizard-ex-special-illustration-rare), the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur) and a [PSA 10 Pikachu ex Special Illustration Rare](product:pikachu-ex-sar-240-191-psa-10-gem-mint). Browse [rare Pokémon cards](category:singles), look up prices in our [Pokémon card price checker](guide:pokemon-card-price-checker), or read [what Pokémon cards are worth](guide:pokemon-card-values).

## Questions

### Which Pokémon card is the most expensive?

The PSA 10 Pikachu Illustrator, sold for $16,492,000 by Goldin Auctions in February 2026.

### What did Logan Paul pay for his Pokémon card?

$5,275,000 for the PSA 10 Pikachu Illustrator, which he then sold in February 2026 for $16.49 million.

### Do first edition Pokémon cards have value?

Yes, above all the 1999 Base Set holo rares in high grades. Price comes down to condition and authenticity, which is why graded copies are the safest buy.

### Which Charizard card costs the most?

A PSA 10 1st Edition Base Set holo Charizard, sold for $420,000 in 2022; another copy reportedly went for $550,000 in late 2025.',
    ),
    2 => 
    array (
      'slug' => 'rarest-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'The rarest Pokémon cards and the gold cards every collector hunts',
      'seo_title' => 'The Rarest Pokémon Cards, and Gold Cards Explained',
      'seo_desc' => 'Which Pokémon card is rarest? The 39-copy Pikachu Illustrator, trophy cards and Gold Stars, plus today\'s gold Hyper Rares and how hard they are to pull.',
      'body' => 'A Pokémon card can be rare for two reasons: hardly any were ever made, or it\'s difficult to pull from a pack. Cards of the first type are the rarest Pokémon cards anywhere. Cards of the second type, today\'s gold cards among them, are the chase cards of each new set.

## Which Pokémon card is the rarest?

The **Pikachu Illustrator**. Just 39 were handed out, as prizes in CoroCoro Comic illustration contests held in Japan in 1997–98, and it has never been reprinted. It\'s the most expensive too: a PSA 10 copy sold for $16.49 million in 2026 ([the most expensive Pokémon cards](guide:most-expensive-pokemon-cards)).

## The rarest Pokémon cards in existence

- **Trophy cards.** Early official tournaments awarded prize cards, like the Pikachu "No. 1", "No. 2" and "No. 3 Trainer" cards, to only a few winners each.
- **Contest and event promos.** One-off giveaways at events in the late 1990s and 2000s, mainly in Japan, made in very small runs.
- **Gold Star cards.** Printed 2004 to 2007 and marked with a gold star after the Pokémon\'s name. Most sets held only one to three, and pulling one was very hard.
- **First edition holos.** 1999 Base Set holo rares carrying the 1st Edition stamp, especially in high grades.
- **Crystal and Shining cards.** Scarce holo variants from the e-Card and Neo eras.

So few copies exist that a price only surfaces when one is sold.

## Gold Pokémon cards

People mean three separate things by "gold Pokémon cards":

- **Gold rares in current sets.** The toughest pull in a modern set is often a gold card with gold borders and textured foil. English sets call it a **Hyper Rare**; Japanese sets call it **UR**. One example is the [Mega Charizard Y ex Hyper Rare](product:mega-charizard-y-ex-hyper-rare).
- **Gold Star cards** from 2004–2007, covered above.
- **Gold-plated cards**, covered below.

Modern gold cards are tough to pull, but every print run of the set includes them, so they\'re much easier to get than a Gold Star or trophy card.

### Golden Pokémon cards (gold-plated)

Back in 1999, Burger King handed out 23-karat gold-plated metal Pokémon cards, each in a Poké Ball, with kids\' meals. They\'re souvenirs, not cards you can play. The gold metal "cards" sold online now are novelty items, not official Pokémon TCG cards.

## How hard are modern chase cards to pull?

Japanese sets mark their rarest cards **SAR** (Special Art Rare) and **UR** (gold), and the Mega Evolution series has top rarities of its own, such as the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur). Some appear less than once per booster box, and no sealed box guarantees any particular card. Every rarity symbol is covered in [Pokémon card rarities explained](guide:pokemon-card-rarities), or skip the gamble and shop [rare Pokémon cards](category:singles) for the exact card.

## Questions

### Which Pokémon card is rarest?

The Pikachu Illustrator, with just 39 ever awarded, in Japan in 1997–98.

### How rare are gold Pokémon cards?

Modern gold cards (Hyper Rares in English, UR in Japanese) rank among a set\'s hardest pulls. Vintage Gold Star cards from 2004–2007 are far rarer.

### How much are gold Pokémon cards worth?

That depends on the card, the set and its condition. Modern gold cards run from a few dollars to hundreds, popular Pokémon in high grades go for more, and Gold Star cards can reach thousands.',
    ),
    3 => 
    array (
      'slug' => 'pokemon-card-price-checker',
      'updated' => '2026-09-25',
      'title' => 'Pokémon card price checker: live prices on Japanese Pokémon cards',
      'seo_title' => 'Pokémon Card Price Checker: Live Box, ETB & Single Prices',
      'seo_desc' => 'Look up live prices for Japanese Pokémon booster boxes, Elite Trainer Boxes and rare singles, and learn how to price check any Pokémon card in 2026.',
      'body' => 'Search for a set, product or card below to see our live prices on Japanese Pokémon booster boxes, Elite Trainer Boxes, rare singles and accessories. Each figure is the per-unit price you\'d pay at checkout, quantity breaks included.

## Look up Pokémon card prices

{price_list}

## Pricing any Pokémon card yourself

If we don\'t list a card, go by what it has actually **sold** for, not by asking prices:

1. **Pin down the exact card:** name, set, card number (bottom corner) and language. Japanese and English prints of one card have separate prices.
2. **Look up recent sales** on a marketplace, such as eBay sold listings or TCGplayer\'s market price for English cards.
3. **Compare like with like.** Near Mint, played and graded copies sell for very different sums, and a PSA 10 can fetch several times an ungraded copy ([what grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card)).
4. **Scan the card** with a [Pokémon card scanner](guide:pokemon-card-scanner) app for a fast first estimate.

## What drives Pokémon card prices

Price comes down to demand for the Pokémon (Charizard, Pikachu and Umbreon lead), rarity, condition and supply. Right after a release, when boxes are plentiful, prices often dip, and they climb once the set goes out of print. [Pokémon card values](guide:pokemon-card-values) covers it all in more depth.

## Price checking sealed product

Booster boxes are priced per box, and we show every quantity break: the **Best price** column is the unit price at our biggest break. Change currency at the top of any page, and see the [shipping rates](page:shipping) for delivery to your country.

## Questions

### How can I find out what my Pokémon card is worth?

Identify the exact card (set, number and language), then check its recent sale prices in matching condition. A scanner app gives a quick estimate.

### Do these prices cover Japanese or English cards?

They\'re our prices for the Japanese products we sell, shipped from Japan.

### Why does the unit price fall in quantity?

Sealed product is sold by the case and every listing shows its quantity breaks, so the more you buy, the less each unit costs.',
    ),
    4 => 
    array (
      'slug' => 'pokemon-card-database',
      'updated' => '2026-09-25',
      'title' => 'Pokémon card database: Japanese sets, codes and card lists',
      'seo_title' => 'Japanese Pokémon Card Database: Set Codes & Card Lists',
      'seo_desc' => 'Japanese Pokémon card sets by code: Mega Evolution and Scarlet & Violet sets, the full 151 card list, and the Japanese matches for Perfect Order and Ascended Heroes.',
      'body' => 'Below is our database of the Japanese Pokémon Trading Card Game sets in our range: set codes, contents, and the English set each one corresponds to.

## Japanese Pokémon card sets

{set_table}

Open any set page for its booster boxes, Elite Trainer Boxes and singles, all with live prices.

## Pokémon database or Pokémon DB?

Looking up a Pokémon itself, with its Pokédex entry, types, moves and stats? That\'s a Pokémon games database, like the official Pokédex on pokemon.com or the fan site Pokémon DB. For cards, meaning which set a card belongs to, how rare it is and what it\'s worth, this is the right place: a card database is arranged by set, card number and rarity.

## Pokémon Mega Evolution card list

Launched in 2025, the **Mega Evolution** series revives Mega Evolution in the form of **Mega Evolution Pokémon ex**: Knock one Out and your opponent takes 3 Prize cards. The Japanese sets in release order are [Mega Brave](set:mega-brave) (M1L) and [Mega Symphonia](set:mega-symphonia) (M1S), [Inferno X](set:inferno-x) (M2), [Mega Dream ex](set:mega-dream-ex) (M2a), [Nihil Zero](set:nihil-zero) (M3), [Ninja Spinner](set:ninja-spinner) (M4), [Abyss Eye](set:abyss-eye) (M5), [Storm Emeralda](set:storm-emeralda) (M6), [30th Celebration](set:30th-celebration) (M6a) and [Aura Seeker](set:aura-seeker). The full [Mega Evolution series](set:mega-evolution) has its own page.

## Pokémon Trading Card Game Mega Evolution: Perfect Order card list

The English expansion **Mega Evolution—Perfect Order** came out on 27 March 2026. Its theme is Pokémon Legends: Z-A, and **Mega Zygarde ex** leads the set. In our range, the matching Japanese set is [Nihil Zero](set:nihil-zero), and we carry the [Perfect Order Elite Trainer Box](product:perfect-order-elite-trainer-box).

## Pokémon Trading Card Game Mega Evolution: Ascended Heroes card list

**Mega Evolution—Ascended Heroes** reached English on 30 January 2026, with over 290 cards, more than 30 of them Trainer cards. The Japanese equivalent is the special set [Mega Dream ex](set:mega-dream-ex) (M2a), which holds the [Mega Gengar ex Special Illustration Rare](product:mega-gengar-ex-sir). We carry the [Ascended Heroes Elite Trainer Box](product:mega-evolution-ascended-heroes-elite-trainer-box).

## Pokémon 151 card list

Japan\'s **Pokémon Card 151 (SV2a)** launched on 16 June 2023 with **210 cards**. The 165-card main set covers the original 151 Pokémon along with Trainer and Energy cards, and on top come 45 secret rares: 18 Art Rares (AR), 16 Super Rares (SR), 8 Special Art Rares (SAR) and 3 gold Ultra Rares (UR). The headline card is the [Charizard ex Special Art Rare](product:151-charizard-ex-special-illustration-rare). See the [151 set](set:151) and the [151 booster box](product:151-booster-box).

## Pokémon Trading Card Game: Scarlet & Violet

**Scarlet & Violet** ran from 2023 to 2025. It brought in Pokémon ex (written with a lowercase "ex"), Tera Pokémon ex, and two new rarities, Illustration Rare and Special Illustration Rare. Our Japanese Scarlet & Violet sets include [151](set:151) (SV2a), [Terastal Festival ex](set:terastal-festival-ex) (SV8a), [Heat Wave Arena](set:heat-wave-arena) (SV9a) and [Glory of Team Rocket](set:glory-of-team-rocket) (SV10). The full [Scarlet & Violet series](set:scarlet-violet) has its own page.

## Getting the most from a card database

Any useful trading card database tells you what a set contains, how rare each card is, and what it\'s worth. Our set pages handle the first, the [rarity guide](guide:pokemon-card-rarities) the second, and the [Pokémon card price checker](guide:pokemon-card-price-checker) the third.

## Questions

### How many cards does Pokémon 151 have?

Japanese 151 (SV2a) has 210: a 165-card main set plus 45 secret rares.

### What was Perfect Order\'s release date?

Mega Evolution—Perfect Order launched in English on 27 March 2026.

### How big is Ascended Heroes?

Over 290 cards, more than 30 of them Trainers. It launched in English on 30 January 2026.',
    ),
    5 => 
    array (
      'slug' => 'where-to-buy-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'Where to buy Pokémon cards: Walmart, Target, Costco, GameStop and others',
      'seo_title' => 'Where to Buy Pokémon Cards in the USA: Stores Compared',
      'seo_desc' => 'Buying Pokémon cards at Walmart, Target, Costco, GameStop, Best Buy, CVS, Walgreens, Dollar General, Barnes & Noble or TCGplayer, and ordering Japanese cards online.',
      'body' => 'In the USA you can buy Pokémon cards almost anywhere: big-box chains, pharmacies, game stores and online marketplaces. Below is what each type of store tends to stock, how restocking works, and when online is the better bet.

{brand} is an independent distributor and online store with no affiliation to any retailer named here. Store names appear only to describe where Pokémon cards are sold, and they are trademarks of their owners.

## Walmart Pokémon cards

Walmart stocks English Pokémon TCG product, including booster packs, blisters, tins, collection boxes and Elite Trainer Boxes, in the trading card section of most stores and on its website. When buying online, look at the seller: plenty of listings are from third-party Marketplace sellers, often above retail, so choose items sold and shipped by Walmart.

## Target Pokémon cards

Target stocks English Pokémon cards online and in stores, usually in the trading card aisle near electronics. Popular products and new sets go fast and may carry purchase limits.

## When does Target restock Pokémon cards?

There\'s no public restock schedule. In stores, trading cards are typically restocked by outside vendors on a weekly route, so restock day differs from store to store. Your best bet is to ask staff when the card vendor visits. Online restocks happen unannounced and sell out quickly.

## Costco Pokémon cards

Costco mainly sells Pokémon cards in bundles, several collection boxes, tins or Elite Trainer Boxes packaged together, online and occasionally in some warehouses. Availability comes and goes, and buying requires a membership.

## GameStop Pokémon cards

GameStop carries sealed Pokémon product in stores and online, preorders for new sets included.

## GameStop Pokémon drops

A "drop" is a limited release that goes on sale online at a fixed time, whether a new set, a special collection or an exclusive. Many sell out within minutes, so watch the store\'s announcements and sign in with payment details saved before it starts.

## Best Buy Pokémon cards

Best Buy sells Pokémon TCG product online, frequently as preorders and drops for big releases.

## Walgreens, CVS and Dollar General Pokémon cards

Pharmacies and discount chains like **Walgreens**, **CVS** and **Dollar General** generally keep a small selection of booster packs, blisters and mini tins by the checkout or in the toy aisle. Fine for a pack or two, though stock differs widely between stores.

## Barnes and Noble Pokémon cards

Barnes & Noble stocks Pokémon TCG product such as booster bundles, collection boxes and Elite Trainer Boxes in many stores and online, alongside its Pokémon books.

## TCGplayer Pokémon cards

TCGplayer is an online marketplace where lots of sellers list Pokémon singles and sealed product, with market prices drawn from recent sales. It\'s a good source for a particular English single; check each seller\'s rating and shipping charge.

## Ordering Japanese Pokémon cards online

All the stores above sell **English** cards. Japanese sets launch first, often months ahead of English, and many collectors prefer how they\'re printed ([why collectors buy Japanese Pokémon cards](guide:japanese-pokemon-cards)). We send sealed Japanese [booster boxes](category:boxes), [Elite Trainer Boxes](category:etb) and [rare singles](category:singles) from Japan with tracking, show every quantity break on the listing, and ship free on orders over {free_ship}. Compare prices in our [Pokémon card price checker](guide:pokemon-card-price-checker).

## Questions

### Can you buy Pokémon cards at Walmart?

Yes, in most stores and online. Online, check whether you\'re buying from Walmart or a third-party Marketplace seller.

### When does Target restock its Pokémon cards?

No schedule is published. Each store is restocked by vendors on their own weekly route, so ask your store which day. Online restocks come without warning.

### Can you buy Pokémon cards at Costco?

At times, normally as multi-product bundles online and in some warehouses.

### Where do I buy Japanese Pokémon cards in the USA?

From sellers who import them from Japan. We send Japanese booster boxes, Elite Trainer Boxes and singles from Japan to the USA, tracked.',
    ),
    6 => 
    array (
      'slug' => 'pokemon-card-shops-near-me',
      'updated' => '2026-09-25',
      'title' => 'Pokémon card shops near me: local stores, card shows or online',
      'seo_title' => 'Finding Pokémon Card Shops Near Me: Stores & Card Shows',
      'seo_desc' => 'Find trading card shops and Pokémon card shows near you, know what to check when you visit, and when buying Japanese Pokémon cards online makes more sense.',
      'body' => 'Need a Pokémon card shop nearby? This guide covers finding local trading card stores and card shows, what to check once you\'re there, and when buying online works better. {brand} sells online only, so there\'s no store to visit, but we deliver to every US state and around the world.

## How to find Pokémon card shops near me

- **Search a maps app** for "trading card store", "card shop" or "game store", and read the recent reviews.
- **Try the Play! Pokémon event locator** on pokemon.com. It lists stores that host official Pokémon TCG leagues and prereleases, and almost all of them are card shops.
- **Ask collectors locally** in Facebook or Discord community groups; they know which shops price fairly.
- **Ask around at a card show**, where local shop owners often run tables.

## Trading card shops near me: what they sell

A local trading card shop, often called a local game store, typically sells sealed English booster packs and boxes at or close to retail, keeps a display case of singles, stocks sleeves and binders, and hosts weekly play events. Many buy cards as well, handy for trading in duplicates.

## Trading card stores near me: what to check

- **Sealed product** must be factory sealed, with no loose or resealed wrap.
- **Singles prices** should sit near recent sold prices; check with a [price checker](guide:pokemon-card-price-checker) or a [scanner app](guide:pokemon-card-scanner).
- **Graded cards** need an undamaged slab and a certification number you can verify on the grading company\'s site.

## Trading card store near me or online?

A local store is ideal for playing, trading and seeing cards in person. Online shops tend to carry a much wider range, Japanese product especially, which few local stores stock, and they deliver to your door.

## Card shops: what to expect

Card shops run from a small counter inside a game store to big shops with hundreds of graded cards. New English product usually sells for about retail, while singles offer more choice and more room to negotiate.

## Pokémon card shows near me

At a card show, lots of sellers set up tables to buy, sell and trade cards, usually over a day or a weekend, in convention centres, hotel ballrooms or community halls. To find one near you, ask local card shops and collector groups, and search event listing sites and social media for trading card shows in your city.

## Pokémon card shows: tips

- **Know prices before you arrive:** a scanner app lets you check a card on the spot.
- **Carry cash and a card;** many sellers accept both.
- **Inspect before paying,** particularly graded cards and expensive singles.
- **Haggle politely,** and bundle several cards for a better deal.

## Shop Pokémon cards near me, delivered from Japan

No card shop nearby, or after Japanese cards? Buy online. We send sealed Japanese [booster boxes](category:boxes), [Elite Trainer Boxes](category:etb), [rare singles](category:singles) and [accessories](category:accessories) from Japan to the USA, tracked: {standard} delivery takes {standard_days}, {express} takes {express_days}, and orders over {free_ship} ship free. See [Shipping & customs](page:shipping).

## Questions

### How can I find a Pokémon card shop near me?

Search a maps app for trading card or game stores, and use the Play! Pokémon event locator on pokemon.com to find stores running official events.

### Is there a store I can visit?

No, {brand} is online only. We ship from Japan to every US state and worldwide, tracked.

### How can I find Pokémon card shows near me?

Ask local card shops and collector groups, and search event listings and social media for trading card shows nearby.',
    ),
    7 => 
    array (
      'slug' => 'pokemon-card-scanner',
      'updated' => '2026-09-25',
      'title' => 'Pokémon card scanner apps: scanning and pricing your cards',
      'seo_title' => 'Pokémon Card Scanner: Apps to Identify & Price Cards (2026)',
      'seo_desc' => 'How Pokémon card scanner apps such as TCGplayer and Collectr identify and price a card, how accurate they are, and how to get good scans of Japanese cards.',
      'body' => 'A Pokémon card scanner is a phone app that reads a card through your camera and gives you its name, set and market price in seconds. Nothing sorts a stack of cards and picks out the valuable ones faster.

## How a Pokémon card scanner works

Hold your phone\'s camera over a card. The app compares the image with its card database, works out the exact card and set, and shows a price drawn from recent sales. Most apps can save scanned cards into a collection that tracks its total value over time.

## Pokémon card scanner apps

- **TCGplayer app:** scans cards, shows TCGplayer market prices, and lets you buy and sell on its marketplace.
- **Collectr:** designed around tracking what a collection is worth, with built-in scanning.
- **Newer scanner apps** compete on speed, and some read an entire binder page at once.

Accuracy differs between apps, sets and languages, so try two and compare the results.

## Pokémon card scanner tips for accurate scans

- Use bright, even light, with no glare on holo or foil cards.
- Put the card flat on a plain, dark background.
- Remove the card from a glossy toploader, or angle it to avoid reflections.
- Scan cards one by one, then compare the set number the app reports with the card.

## Scanning Japanese Pokémon cards

Some apps don\'t recognise Japanese cards, and others match them to the English print, which may be priced quite differently. Make sure the result shows the Japanese set code and card number. For sealed Japanese product, use our [Pokémon card price checker](guide:pokemon-card-price-checker).

## What a scan can\'t tell you

A scanner names the card but can\'t assess its condition or detect a fake. Check the card yourself ([how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake)), and bear in mind a graded card is priced by its grade ([what grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card)).

## Questions

### Which Pokémon card scanner app is best?

The TCGplayer app is the most popular, and Collectr is a favourite for tracking a collection\'s value. Try a couple, since accuracy varies.

### Do Pokémon card scanner apps cost anything?

Most are free to download and use for scanning, with some charging for extras.

### Will a scanner spot a fake Pokémon card?

No. It tells you which card it is, not whether it\'s genuine or what condition it\'s in.',
    ),
    8 => 
    array (
      'slug' => 'pokemon-card-template',
      'updated' => '2026-09-25',
      'title' => 'Pokémon card template: design your own custom cards',
      'seo_title' => 'Free Printable Pokémon Card Template (63 × 88 mm)',
      'seo_desc' => 'Download a blank, printable Pokémon card template at true card size, 63 × 88 mm with bleed and safe area, then design, print and sleeve your own custom card.',
      'body' => 'Whether it\'s for a birthday, a school project or fun, a custom Pokémon card begins with getting the size right. The free template below matches a real Pokémon card exactly, so whatever you make fits standard sleeves, toploaders and binders.

## Free Pokémon card template

{card_template}

It\'s a blank template with no logos or artwork, so any design app can use it: bring the SVG into Canva, Photoshop, Illustrator, Affinity or Inkscape and build your card over it.

## Pokémon card size for your template

- **Finished size:** 63 × 88 mm (2.5 × 3.5 inches).
- **Bleed:** extend 3 mm past every edge (69 × 94 mm) so the background carries beyond the cut.
- **Safe area:** keep all text at least 4 mm in from the edge.
- **Corners:** rounded, about 3 mm radius.
- **Resolution:** work at 300 dpi, which is 744 × 1039 pixels, or 815 × 1110 pixels including bleed.

Our [Pokémon card size](guide:pokemon-card-size) guide goes into more detail.

## Making a custom Pokémon card

1. **Choose a Pokémon, or make one up,** and put its name and HP in the top bar.
2. **Fill the art window** with your own drawing, a photo of your pet, or an image you\'re allowed to use.
3. **Add attacks** with an Energy cost and damage, then Weakness, Resistance and Retreat. [How to read a Pokémon card](guide:how-to-read-a-pokemon-card) shows where each part goes.
4. **Print at 100% (actual size)** on heavy card stock (300 gsm or more) or matte photo paper.
5. **Trim along the cut line,** round the corners with a corner punch, then put the card in a [sleeve](product:pokemon-card-sleeves-64-ct-assorted-designs) with a real card behind it to stiffen it.

## Custom Pokémon cards: the rules

- Custom cards are just for fun and aren\'t allowed at official Pokémon tournaments.
- Never sell custom cards that use Pokémon names or artwork, or present them as genuine. That\'s counterfeiting ([how to spot a fake Pokémon card](guide:how-to-tell-if-a-pokemon-card-is-fake)).
- Use only artwork you created or have permission for.

## Questions

### What size should a Pokémon card template be?

63 × 88 mm (2.5 × 3.5 inches), with 3 mm of bleed per side for printing, making 69 × 94 mm.

### What should I print custom Pokémon cards on?

Heavy card stock (300 gsm or more) or matte photo paper. Slip a real card behind it in the sleeve and it feels genuine.

### Are custom Pokémon cards allowed in tournaments?

No. Play! Pokémon events only allow official Pokémon cards.',
    ),
    9 => 
    array (
      'slug' => 'how-to-play-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'How to play Pokémon cards: a beginner\'s guide to the rules',
      'seo_title' => 'How to Play the Pokémon Card Game: Rules for Beginners',
      'seo_desc' => 'Learn the Pokémon card game step by step: building a deck, setting up, playing a turn, attacks, Trainer cards, Prize cards and every way to win.',
      'body' => 'Two players face off in the Pokémon Trading Card Game, each with a 60-card deck, each trying to Knock Out the other\'s Pokémon. This guide takes you from setting up the table to your first win.

## What you need to play

- **One 60-card deck per player.** A ready-built deck is the simplest way in, like the [Eevee ex starter set](product:starter-set-ex-eevee-ex) or the [MEGA Start Deck 100](product:mega-start-deck-100-battle-collection).
- **Damage counters, a coin or dice, and a playmat.** [Elite Trainer Boxes](category:etb) come with counters and dice, and our [playmats](product:pokemon-playmat-assorted-designs) show where each card goes.
- **Sleeves and a deck box** to keep the deck in one piece: [deck protector sleeves](product:ultra-pro-pikachu-deck-protector-sleeves-65-ct) with a [deck box](product:pokemon-deck-box-assorted), or the [Pikachu Alcove Tower deck box](product:ultra-pro-pikachu-alcove-tower-deck-box).

## Three types of card

- **Pokémon:** Basic Pokémon are played directly; Stage 1 and Stage 2 Pokémon evolve from them.
- **Energy:** attached to Pokémon to power their attacks.
- **Trainer cards:** Items, Supporters, Stadiums and Pokémon Tools that give you an edge (see below).

## Setting up a game

1. Shuffle your deck and draw 7.
2. Place one Basic Pokémon face down as your **Active Pokémon**, plus up to 5 more Basic Pokémon face down on your **Bench**. If your hand has no Basic Pokémon, reveal it, shuffle it back in and draw 7 again; your opponent may take an extra card.
3. Set the top 6 cards of your deck aside, face down: these are your **Prize cards**.
4. Toss a coin. The winner decides who goes first, then both players flip their Pokémon face up.

## Playing a turn

1. **Draw one card.**
2. **Any number of times:** put Basic Pokémon onto your Bench, evolve Pokémon, play Item cards and use Abilities. A Pokémon can\'t evolve on the turn it came into play, or on either player\'s first turn.
3. **Once each turn:** attach one Energy, play one Supporter, play one Stadium, and retreat your Active Pokémon by discarding Energy equal to its Retreat Cost.
4. **Attack**, which ends your turn. Whoever goes first may not attack, or play a Supporter, on their opening turn.

## Attacks and Knock Outs

Every attack lists the Energy it needs and the damage it deals. Place damage counters on the Defending Pokémon, doubling the damage if it\'s Weak to your Pokémon\'s type and reducing it if it has Resistance. Once a Pokémon\'s damage equals its HP, it\'s **Knocked Out**: its owner discards it and promotes a Benched Pokémon to Active, and you take Prize cards, one for most Pokémon, two for a Pokémon ex, three for a Mega Evolution Pokémon ex.

## Pokémon Trainer cards

Trainers are your deck\'s toolkit:

- **Item:** play any number per turn, to search your deck, heal and so on.
- **Supporter:** one a turn, usually the most powerful effects, such as drawing several cards.
- **Stadium:** remains in play, affecting both players, until a new Stadium replaces it.
- **Pokémon Tool:** attach one to a Pokémon for a lasting effect.

## Winning a game

There are three ways to win:

- take all 6 of your Prize cards;
- leave your opponent with no Pokémon in play; or
- your opponent can\'t draw a card at the start of their turn.

## Special Conditions

Certain attacks make the Defending Pokémon **Asleep**, **Burned**, **Confused**, **Paralyzed** or **Poisoned**. Asleep and Paralyzed Pokémon can neither attack nor retreat; Burned and Poisoned Pokémon take damage between turns; and a Confused Pokémon\'s attack might fail. Moving the Pokémon to the Bench clears every condition.

## Where to play

Play a friend at home, join a league at a nearby card shop ([Pokémon card shops near me](guide:pokemon-card-shops-near-me)), or practise in Pokémon TCG Live, the official app.

## Questions

### How many cards go in a Pokémon deck?

60 exactly, with a maximum of 4 copies of any card with the same name, basic Energy excepted.

### How do you win a Pokémon card game?

Take all 6 Prize cards, Knock Out your opponent\'s last Pokémon in play, or leave them unable to draw at the start of their turn.

### Can Japanese Pokémon cards be played?

At home, yes: Japanese and English cards share the same rules and layout, and you can [read a Japanese card](guide:how-to-read-a-pokemon-card) from its numbers and symbols. Official tournaments set their own language rules.',
    ),
    10 => 
    array (
      'slug' => 'how-to-read-a-pokemon-card',
      'updated' => '2026-09-25',
      'title' => 'Reading a Pokémon card: what every part means',
      'seo_title' => 'How to Read a Pokémon Card: HP, Attacks, Symbols & Numbers',
      'seo_desc' => 'What each part of a Pokémon card means: name, HP, type, stage, attacks and Energy costs, Weakness, Resistance, Retreat, set code, card number, rarity and regulation mark.',
      'body' => 'English or Japanese, every Pokémon card uses the same layout. Learn where each piece of information sits and you can read any card in a second. Here they are, top to bottom.

## The top of the card

- **Stage:** Basic, Stage 1 or Stage 2. An evolved Pokémon also names the Pokémon it evolves from.
- **Name:** with any extra tag, such as "ex" or "Mega".
- **HP:** Hit Points, how much damage the Pokémon can take before being Knocked Out.
- **Type:** the coloured symbol beside the HP: Grass, Fire, Water, Lightning, Psychic, Fighting, Darkness, Metal, Dragon or Colorless.

## The artwork and the illustrator

The illustration fills the middle of the card, and the artist\'s name appears near the bottom after "Illus." Lots of collectors follow particular artists; see [cool Pokémon cards](guide:coolest-pokemon-cards).

## Abilities and attacks

- **Abilities** are labelled "Ability" and can usually be used without attacking.
- **Attacks** list the Energy symbols required on the left, then the attack name, then damage on the right, with any extra effect explained underneath. A white star is Colorless: Energy of any type pays for it.

## Weakness, Resistance and Retreat Cost

At the foot of the text box:

- **Weakness:** a type that deals double damage to this Pokémon.
- **Resistance:** a type that deals it less damage.
- **Retreat Cost:** the Energy you discard to send it to the Bench.

## Rule boxes

Special Pokémon carry a rule box at the bottom. When a Pokémon ex is Knocked Out, for instance, the opponent takes 2 Prize cards, or 3 for a Mega Evolution Pokémon ex.

## The bottom of the card

- **Regulation mark:** a small boxed letter telling you which tournament formats allow the card.
- **Set symbol or set code:** the set it comes from. Japanese cards print a set code, for example SV2a for [151](set:151).
- **Card number:** for example 185/165. When the number is higher than the set total, the card is a secret rare.
- **Rarity:** a symbol on English cards (circle for common, diamond for uncommon, stars for rares), and a letter code on Japanese cards, such as C, U, R, RR, AR, SR, SAR or UR. See [Pokémon card rarities](guide:pokemon-card-rarities).

## Trainer and Energy cards

A Trainer card names its kind at the top, Item, Supporter, Stadium or Pokémon Tool, then gives its effect. An Energy card shows its type. [How to play Pokémon cards](guide:how-to-play-pokemon-cards) explains how each is used.

## Reading Japanese Pokémon cards

Japanese cards share the layout, numbers and symbols, so HP, damage, Energy costs and card numbers read identically. Only names and effect text appear in Japanese. Our guide to [Japanese Pokémon cards](guide:japanese-pokemon-cards) has more.

## Questions

### What is HP on a Pokémon card?

Hit Points: the damage a Pokémon can absorb before it\'s Knocked Out.

### What do the numbers at the bottom mean?

That\'s the card\'s number within its set, like 185/165. If the first number is bigger than the second, it\'s a secret rare.

### What\'s the letter in the bottom corner?

The regulation mark, telling you which tournament formats the card is legal in.',
    ),
    11 => 
    array (
      'slug' => 'how-much-does-it-cost-to-grade-a-pokemon-card',
      'updated' => '2026-09-25',
      'title' => 'What does it cost to grade a Pokémon card?',
      'seo_title' => 'Pokémon Card Grading Cost in 2026: PSA, CGC & Beckett',
      'seo_desc' => 'What Pokémon card grading costs in 2026 at PSA, CGC and Beckett, the extras such as insured shipping, and how to tell whether a card is worth grading.',
      'body' => 'To grade a card, you send it to a company that confirms it\'s genuine, scores its condition from 1 to 10, and seals it in a tamper-evident case known as a slab. This guide covers the 2026 costs and when grading pays off.

## What does it cost to grade a Pokémon card?

As of September 2026, the lowest grading tiers at the major companies begin at around **$15–25 per card**. Once you add shipping in both directions and insurance, one card sent alone ends up closer to **$30–60** all in. Quicker turnaround and pricier cards cost more, with express tiers reaching hundreds of dollars a card.

Grading fees change frequently, so look at the company\'s current price list before sending anything.

## PSA grading cost

PSA is the largest grader, and PSA 10s generally command the highest prices. Fees depend on the declared value of the card and the turnaround you choose. On 2 June 2026, PSA paused its cheapest **Value** tiers (from about $20–25 a card) because of a backlog running into millions of cards. While they\'re closed, PSA submissions start at the pricier **Regular** tier, well over $50 a card. Some tiers also require a paid Collectors Club membership.

## CGC and Beckett grading cost

- **CGC:** about $15 a card on the slowest tier, no membership required.
- **Beckett (BGS):** about $20 a card on the slowest tier. Many collectors like its sub-grades for centering, corners, edges and surface.

## Costs people forget

- **Insured shipping** to the grader and back, often $20 or more per order.
- **Card savers and packing** supplies.
- **Upcharges** when a graded card turns out worth more than your tier\'s declared-value cap.
- **Waiting:** days on express tiers, months on bulk tiers.

## Should you grade a Pokémon card?

It\'s worth grading when the graded value clearly beats the ungraded value plus the cost:

- valuable cards in near-perfect condition, such as Special Illustration Rares, gold cards and vintage holos;
- cards you want verified and protected before reselling.

Don\'t grade commons, or cards with visible whitening, scratches or off-centre borders: a low grade can be worth less than the grading fee.

## Graded Pokémon cards you can buy now

Prefer a card that\'s already graded? Browse our [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards), including this [PSA 10 Pikachu ex Special Illustration Rare](product:pikachu-ex-sar-240-191-psa-10-gem-mint).

## Questions

### What does PSA charge to grade a card?

Around $20–25 a card on the cheapest Value tiers when open (paused since June 2026), and more for quicker tiers and higher-value cards, plus shipping.

### What\'s the cheapest way to grade Pokémon cards?

Submit several cards at once on the slowest tier at a grader like CGC or Beckett, so they share the shipping cost.

### How long does grading take?

Roughly a week on express tiers, up to several months on bulk tiers.',
    ),
    12 => 
    array (
      'slug' => 'chinese-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'Chinese Pokémon cards: official sets versus imitations',
      'seo_title' => 'Chinese Pokémon Cards: Official Sets or Imitations?',
      'seo_desc' => 'Real or fake? Official Simplified and Traditional Chinese Pokémon cards explained, how they compare with Japanese sets, and how to recognise imitation cards.',
      'body' => 'People use "Chinese Pokémon cards" for two quite different things: **official** Pokémon cards printed in Chinese, and **imitation** cards produced without permission. This guide shows how to tell which is which.

## Official Chinese Pokémon cards

The Pokémon Trading Card Game has two official Chinese editions:

- **Traditional Chinese,** sold in Taiwan and Hong Kong and printed since 2019. Its sets track the Japanese releases closely, with matching structure and numbering.
- **Simplified Chinese,** for mainland China, announced in September 2022, with its first three sets out on 28 October 2022. These sets frequently mix cards from several Japanese expansions and have their own box sizes and pull rates.

Both editions are genuine, licensed Pokémon cards, and collectors seek them out for their distinct products and exclusive cards.

## Imitation Pokémon cards

Imitation Pokémon cards are fakes. They sell cheaply online and in bulk lots, and many are made in unlicensed factories, which is how counterfeit cards came to be loosely called "Chinese cards". Warning signs:

- incorrect fonts, misspellings or strange wording;
- faded or over-saturated colours;
- thin or very shiny card stock, with no dark inner layer along the edge;
- HP or damage figures that don\'t make sense;
- a price well under market value.

Our complete guide on [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake) goes further.

## Chinese and Japanese Pokémon cards compared

- Japan releases every set first.
- Traditional Chinese sets closely follow the Japanese ones; Simplified Chinese sets are reorganised.
- Japanese cards are the most widely collected Pokémon cards outside English.

Our [Japanese Pokémon cards](guide:japanese-pokemon-cards) come through Japanese distribution in their original factory seal: browse our [booster boxes](category:boxes).

## Questions

### Are Chinese Pokémon cards genuine?

Official Simplified and Traditional Chinese cards are genuine. Cheap "Chinese" cards in bulk lots with odd text or colours are usually imitations.

### Do Chinese Pokémon cards have value?

The official ones are collectible, and certain exclusive cards sell well. Imitations have no collector value.

### How do I spot an imitation Pokémon card?

Put it next to a genuine card and compare the text, colours, texture and edges, then hold it up to a light. Our [fake card guide](guide:how-to-tell-if-a-pokemon-card-is-fake) lists nine checks.',
    ),
    13 => 
    array (
      'slug' => 'coolest-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'The coolest Pokémon cards to collect: best looking and cutest',
      'seo_title' => 'The Coolest Pokémon Cards to Collect: Full Arts, SIRs & More',
      'seo_desc' => 'The best looking Pokémon cards to collect: Special Illustration Rares, full arts, Tag Teams, gold cards and the cutest Pokémon art, with Japanese picks to start.',
      'body' => '"Cool" is a matter of taste, but collectors broadly agree on the kinds of card that look best, feel special and keep their value. Here\'s our pick of the best Pokémon cards to collect, and where to get them.

## Today\'s coolest Pokémon cards

- **Special Illustration Rares (SIR, or SAR in Japanese).** Artwork across the whole card that tells a little story, often with the Pokémon in its habitat. No modern cards are more sought after: try the [Mega Gengar ex Special Illustration Rare](product:mega-gengar-ex-sir) or the [151 Charizard ex](product:151-charizard-ex-special-illustration-rare).
- **Gold cards.** Gold borders, textured foil, and frequently the toughest pull in the set ([gold Pokémon cards](guide:rarest-pokemon-cards)).
- **Mega Evolution Pokémon ex.** The new Mega Pokémon ex from the [Mega Evolution sets](set:mega-evolution), like [Mega Greninja ex](product:mega-greninja-ex-japanese) and [Mega Darkrai ex](product:mega-darkrai-ex-japanese).

## Full art Pokémon cards

On a full art card the artwork fills the entire card rather than a frame, usually with a textured surface you can feel. Full arts arrived in the Black & White era in the early 2010s and have featured in almost every set since, as full art Pokémon, full art Trainers and alternate arts. Japanese full arts are especially valued for print quality and colour.

## Tag Team Pokémon cards

A Tag Team card puts two, occasionally three, Pokémon on a single card; Pikachu & Zekrom-GX, Mewtwo & Mew-GX and Charizard & Braixen-GX are the best known. They were printed in 2019, during the Sun & Moon era. They hit hard in play, and knocking one Out gives the opponent 3 Prize cards. Their alternate-art versions rank among the era\'s most loved cards.

## Cute Pokémon cards

Cute cards are a whole collecting niche. Pikachu, Eevee and its evolutions, Jigglypuff, Snorlax and Psyduck turn up on many of the most popular illustration rares. Japanese Art Rares (AR), each showing one Pokémon in a charming everyday moment, are an affordable way to fill a cute binder. The [Terastal Festival ex](set:terastal-festival-ex) set, built around every Eevee evolution, is packed with them, and our [Pikachu Pokémon cards](cards:pikachu-pokemon-cards) page gathers Pikachu cards, this [Pikachu ex Special Illustration Rare](product:pikachu-ex-special-illustration-rare-277-217) among them.

## Pokémon pictures: the art on the cards

Each Pokémon card names its illustrator near the bottom, and many collectors follow their favourite artists just as others follow favourite Pokémon. If you want Pokémon pictures to collect, not just admire, Art Rares and Special Art Rares are the cards built around the artwork. Display them in a [9-pocket binder](product:pokemon-tcg-9-pocket-binder-mega-evolution-series).

## Best Pokémon cards for new collectors

1. Choose a Pokémon or set you love instead of chasing prices.
2. Buy the chase card you want as a single, which usually costs less than opening packs for it.
3. Open a [booster box](category:boxes) for the thrill of the pull.
4. Keep everything safe in [sleeves](product:pokemon-card-sleeves-64-ct-assorted-designs) and a binder.

## Questions

### Which Pokémon card is the best?

On value, the Pikachu Illustrator, the most expensive Pokémon card ever sold. For collecting now, the Special Illustration Rares and gold cards of your favourite Pokémon are the standouts in each set.

### What is a full art Pokémon card?

A card with artwork across the whole face, usually with a textured finish, printed since the early 2010s.

### What is a Tag Team Pokémon card?

A card with two or three Pokémon together, printed in 2019. Knock one Out and the opponent takes 3 Prize cards.',
    ),
    14 => 
    array (
      'slug' => 'mew-mewtwo-arceus-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'Mew, Mewtwo and Arceus cards collectors want',
      'seo_title' => 'Best Mew, Mewtwo & Arceus Pokémon Cards to Collect',
      'seo_desc' => 'The most collected Mew, Mewtwo and Arceus Pokémon cards: Base Set Mewtwo, Ancient Mew, Arceus LV.X and VSTAR, and the new Mewtwo ex and Mew ex from 30th Celebration.',
      'body' => 'Among Legendary and Mythical Pokémon, few are collected as keenly as Mew, Mewtwo and Arceus. These are their most famous cards, plus where to get the latest ones.

## Mewtwo Pokémon card

Mewtwo has been worth chasing since the very first set:

- **Base Set Mewtwo (1999):** the original holo rare, numbered 10/102. High-grade 1st Edition copies carry the top prices.
- **Mewtwo & Mew-GX (2019):** a Tag Team card from Unified Minds whose alternate art is a fan favourite.
- **Mewtwo ex in 30th Celebration:** Japan\'s 30th anniversary set (M6a) pairs Mewtwo ex with Mew ex. See the [30th Celebration set](set:30th-celebration) and its [booster box](product:30th-celebration-m6a-booster-box).

## Mew Pokémon card

Mewtwo was cloned from Mew, the Mythical Pokémon, and Mew\'s cards are collected every bit as eagerly:

- **Ancient Mew:** a promo handed out with Pokémon: The Movie 2000, printed in a made-up "ancient" script.
- **Mew ex in 151:** the [151 set](set:151) spans the original 151 Pokémon, finishing with Mew, and its Mew ex cards are much loved.
- **Mew ex in 30th Celebration:** a fresh Mew ex for the 30th anniversary.

## Arceus Pokémon card

Arceus is the Mythical Pokémon credited with shaping the Pokémon universe, first seen in the Diamond & Pearl games:

- **Arceus LV.X (2009):** from the Platinum-era set Arceus, which printed lots of different Arceus cards designed to be played together.
- **Arceus VSTAR (2022):** from Brilliant Stars (Star Birth in Japan), released around the launch of Pokémon Legends: Arceus. Collectors especially like its gold version.

## Buying Mew, Mewtwo and Arceus cards

Buying singles is the reliable way to get one particular card; opening sealed boxes is the fun way to hunt for it. Look through our [rare Pokémon cards](category:singles) and [Pokémon card sets](page:sets), and inspect condition closely before buying: see [what grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card).

## Questions

### Which Mewtwo card is worth the most?

Of the regular cards, a high-grade 1st Edition Base Set holo Mewtwo. Early prize and promo Mewtwo cards made in small runs are scarcer still.

### What\'s Ancient Mew?

A promotional Mew card handed out with Pokémon: The Movie 2000, printed in an invented, ancient-looking script in place of normal text.

### Is Arceus a Legendary or a Mythical Pokémon?

Mythical, the same as Mew.',
    ),
    15 => 
    array (
      'slug' => 'where-to-sell-pokemon-cards',
      'updated' => '2026-09-25',
      'title' => 'Selling Pokémon cards: where to get the best price',
      'seo_title' => 'Where to Sell Pokémon Cards in 2026: Shops, eBay & Auctions',
      'seo_desc' => 'The best places to sell Pokémon cards, from card shops and shows to eBay, TCGplayer, collector groups and auction houses, with pros, cons and tips for each.',
      'body' => 'The place you sell your Pokémon cards determines both how much you make and how quickly. Below are the main routes, from fast cash to the highest prices.

## Before selling: know your cards

- **Identify every card:** set, card number and language. A [scanner app](guide:pokemon-card-scanner) makes this faster.
- **Look up recent sale prices** for the same condition ([price checker tips](guide:pokemon-card-price-checker)).
- **Judge condition honestly:** whitening, scratches and bends all reduce the price.
- **Think about grading** your best cards first ([what grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card)).

## Local card shops

Quickest of all. A shop pays immediately, in cash or store credit, though normally under market price because it has to resell at a profit. Get more than one shop\'s offer, and check whether store credit is worth more than cash. See [Pokémon card shops near me](guide:pokemon-card-shops-near-me).

## Card shows

Lots of buyers under one roof, so you can collect offers table by table. Arrive with your cards sorted, know your prices, and be ready to negotiate.

## eBay

The largest pool of buyers. You set a price or run an auction, and eBay keeps a fee from every sale. Photograph the front and back clearly, describe condition honestly, and ship tracked.

## TCGplayer

A marketplace made for trading cards, where you list singles against TCGplayer\'s market prices. A seller account is required, and each sale carries fees.

## Collector groups

Facebook groups and Discord servers can offer lower fees and eager buyers, with more risk attached. Check buyers\' references, and pay or get paid through a method with protection.

## Auction houses for valuable cards

For expensive graded cards, auction houses like Goldin and Heritage Auctions reach serious collectors and set many of the hobby\'s record prices. The seller pays a commission, and the buyer pays a premium on top.

## Shipping cards you\'ve sold

Sleeve and toploader each card, sandwich it between cardboard in a bubble mailer, and use tracked, insured shipping for anything of value.

## Questions

### Where do Pokémon cards sell for the most?

Generally online (eBay or TCGplayer) or, for high-value graded cards, at an auction house. Local shops pay less, but they pay straight away.

### Will a card shop buy my Pokémon cards?

Many will, normally below market price, in cash or store credit.

### Is it worth grading cards before selling them?

Only for valuable cards in near-perfect condition, where a high grade adds more than the grading costs.',
    ),
    16 => 
    array (
      'slug' => 'pokemon-card-size',
      'updated' => '2026-09-24',
      'title' => 'How big is a Pokémon card? Size in mm and inches',
      'seo_title' => 'Pokémon Card Dimensions: Size in mm & Inches, Sleeves That Fit',
      'seo_desc' => 'A Pokémon card is 63 × 88 mm (2.48 × 3.46 in). Standard card size, whether Japanese cards match, and the sleeves, toploaders and binders that fit them.',
      'body' => 'Standard Pokémon cards are **63 × 88 mm**, roughly **2.48 × 3.46 inches**, which most people round to 2.5 × 3.5 inches. Most trading cards share that size, Magic: The Gathering included, so Pokémon cards work with standard-size card accessories.

## Pokémon card dimensions at a glance

- Width: 63 mm (2.48 in)
- Height: 88 mm (3.46 in)
- Thickness: about 0.3 mm, so roughly 30 cards stack to 1 cm
- Corners: rounded

Designing your own? Our free [Pokémon card template](guide:pokemon-card-template) is built at exactly this size, with bleed and a safe area for print.

## Do Japanese Pokémon cards match English ones?

They do: Japanese Pokémon cards are 63 × 88 mm, just like English. People get caught out because Japanese Yu-Gi-Oh! cards are smaller, so sleeves labelled "Japanese size" (around 62 × 89 mm) are meant for Yu-Gi-Oh! and are too narrow for Pokémon.

## Sleeves that fit Pokémon cards

- **Standard sleeves** (around 66 × 91 mm) suit Pokémon cards for play and storage, such as [Ultra PRO Pikachu Deck Protectors](product:ultra-pro-pikachu-deck-protector-sleeves-65-ct) or our [assorted Pokémon card sleeves](product:pokemon-card-sleeves-64-ct-assorted-designs).
- **Perfect-fit or inner sleeves** (around 64 × 89 mm) go on first, inside a standard sleeve, for double-sleeving valuable cards.
- **Toploaders** (3 × 4 inches) hold a sleeved card in a rigid shell for posting or storage; all our rare singles ship in one.

## Binders and storage

A [9-pocket Pokémon card binder](product:pokemon-tcg-9-pocket-binder-mega-evolution-series) takes nine standard-size cards a page. Single-sleeved cards fit easily, while double-sleeved cards can be snug in some binders. For bulk, a [card storage box](product:pokemon-tcg-card-storage-box-booster-box-display) keeps cards flat and upright.

## Oversized and graded cards

Jumbo promo cards are far bigger than standard ones and need oversized sleeves or binders. Graded cards live in the grading company\'s slab; see our [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards) and [what it costs to grade a Pokémon card](guide:how-much-does-it-cost-to-grade-a-pokemon-card).',
    ),
    17 => 
    array (
      'slug' => 'how-to-tell-if-a-pokemon-card-is-fake',
      'updated' => '2026-09-24',
      'title' => 'Spotting a fake Pokémon card: nine checks',
      'seo_title' => 'Is My Pokémon Card Fake? 9 Ways to Spot a Counterfeit',
      'seo_desc' => 'Nine quick checks to catch fake or imitation Pokémon cards before you buy: compare text, colour, texture and holo, do the light test, and inspect the edges.',
      'body' => 'Counterfeit Pokémon cards turn up all over, from blatant imitation packs to convincing copies of high-value cards listed online. Nearly every fake fails one of the checks below, and the pricier the card, the more of them you should run.

## Imitation Pokémon cards

An imitation Pokémon card is an unlicensed copy. Some are openly sold as cheap bulk lots or novelty "gold" cards; others are designed to pass as genuine and priced like the real thing. Official cards in other languages, Chinese for example, are genuine and shouldn\'t be mistaken for imitations: see [Chinese Pokémon cards](guide:chinese-pokemon-cards).

## 1. Put it next to a genuine card

The quickest test is comparing it side by side with a real card from the same set, or with sharp photos from a trusted listing. Differences in colour, layout and text jump out straight away.

## 2. Read the text closely

Fakes often show misspellings, the wrong font, uneven spacing, or no accent on the "é" in Pokémon. Study attack names, damage figures and the fine print along the bottom.

## 3. Check the colours

Genuine cards have sharp, balanced colour. Fakes tend to look faded, too dark or over-saturated, and the back may be the wrong shade.

## 4. Feel the surface

Modern rares, meaning full arts, Special Illustration Rares and gold Hyper Rares, carry a fine texture you can feel under a fingertip. Plenty of fakes are perfectly smooth and glossy.

## 5. Examine the holo

Real holo foil is crisp and shifts cleanly as you tilt it. Fake holo is often fuzzy, sits on the wrong part of the card, or spreads a rainbow shimmer across the whole face.

## 6. Try the light test

Hold a phone torch behind the card. Genuine Pokémon cards use layered stock with a dark core, so little light passes through, whereas many fakes glow much more. Results differ between print eras, so test a real common card of similar age for comparison.

## 7. Inspect edges and corners

Genuine cards are cut cleanly and evenly. Rough or fuzzy edges, poorly rounded corners, or a card that\'s clearly thinner, thicker or floppier than usual should worry you.

## 8. Sanity-check the numbers

HP and damage that make no sense, such as an attack dealing 1,000 damage, give a fake away. So do Pokémon or rarities that don\'t exist in that set.

## 9. Buy sealed from a seller you trust

The surest way to avoid fakes and imitations is buying sealed product from a reputable seller. Make sure booster boxes and packs are sealed properly, and treat prices well under market as a warning.

A [Pokémon card scanner](guide:pokemon-card-scanner) app identifies the card in your hand, but can\'t confirm it\'s real. Graded cards have already been checked by the grader: see [what it costs to grade a Pokémon card](guide:how-much-does-it-cost-to-grade-a-pokemon-card).

All our stock comes through Japanese distribution and ships sealed exactly as it left the factory. Browse our [booster boxes](category:boxes), read [where to buy Pokémon cards](guide:where-to-buy-pokemon-cards) safely, or look at [graded cards](cards:psa-graded-pokemon-cards), already authenticated by the grading company.',
    ),
    18 => 
    array (
      'slug' => 'pokemon-card-rarities',
      'updated' => '2026-09-24',
      'title' => 'Pokémon card rarities: rare, full art and gold cards explained',
      'seo_title' => 'Pokémon Card Rarity Symbols & Codes: AR, SR, SAR, UR Explained',
      'seo_desc' => 'How to read Pokémon card rarity: Japanese codes AR, SR, SAR and UR and their English names, what full art and gold cards are, and which cards are rarest.',
      'body' => 'The bottom corner of every Pokémon card shows its rarity: a letter code on Japanese cards, a symbol or name on English ones. This guide explains how to read it, and which cards count as rare.

## Japanese rarity codes

- **C, U, R:** common, uncommon and rare, which make up most of every pack.
- **RR:** Double Rare, regular-art Pokémon ex cards.
- **AR:** Art Rare, a Pokémon in a full illustration. The English name is Illustration Rare.
- **SR:** Super Rare, full art Pokémon ex and Trainer cards. In English, Ultra Rare.
- **SAR:** Special Art Rare, full art Pokémon ex and Trainers with special illustrations, normally a set\'s chase cards. In English, Special Illustration Rare (SIR).
- **UR:** Ultra Rare, gold cards with a textured gold finish. In English, Hyper Rare.

The Mega Evolution series has extra top-tier rarities of its own, like the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur).

## What makes a card full art?

On a full art Pokémon card, the artwork fills the whole card rather than a frame. SR, SAR and gold cards are all full art. Special Illustration Rares are the most wanted full arts in modern sets, because every one is a unique illustration. Browse our [rare single cards](category:singles), or see collectors\' favourites in [cool Pokémon cards](guide:coolest-pokemon-cards).

## What are gold Pokémon cards?

Gold Pokémon cards, UR in Japanese and Hyper Rare in English, have a textured gold finish and are some of the toughest cards in a set to pull. One example is the [Mega Charizard Y ex Hyper Rare](product:mega-charizard-y-ex-hyper-rare). The gold metal "cards" sold online as novelties aren\'t playable Pokémon TCG cards.

## Which Pokémon cards are rarest?

The very rarest never came in packs: they were contest and tournament prizes given to a handful of people. Most famous is Pikachu Illustrator, a 1997–98 contest prize; see [the rarest Pokémon cards](guide:rarest-pokemon-cards). In modern sets, the rarest are the SAR, gold and top-rarity cards, which may appear less than once per booster box.

## Rarity is only part of the price

Cards sharing a rarity can differ hugely in value. Which Pokémon is on the card matters, with [Charizard](cards:charizard-pokemon-cards), [Pikachu](cards:pikachu-pokemon-cards) and [Gengar](cards:gengar-pokemon-cards) always in demand, and so do condition and grading. To see what cards fetch, try our [Pokémon card price checker](guide:pokemon-card-price-checker) or read about [the most expensive Pokémon cards](guide:most-expensive-pokemon-cards).',
    ),
    19 => 
    array (
      'slug' => 'pokemon-card-values',
      'updated' => '2026-09-24',
      'title' => 'What are Pokémon cards worth? A guide to card values',
      'seo_title' => 'How Much Are Pokémon Cards Worth? Card Values Explained',
      'seo_desc' => 'What makes a Pokémon card valuable: rarity, the Pokémon, condition, PSA grade and language. How to check what your cards are worth, and the record sale.',
      'body' => 'The vast majority of Pokémon cards are worth very little, but the right card in the right condition can fetch hundreds or thousands of dollars. This guide covers what sets a card\'s value and how to find out what yours is worth.

## Pokémon cards worth money: what makes a card valuable?

- **Rarity.** Special Illustration Rares, gold cards and top-rarity cards are printed in much smaller numbers than commons. See [Pokémon card rarities](guide:pokemon-card-rarities).
- **The Pokémon.** Popular Pokémon sell higher. [Charizard](cards:charizard-pokemon-cards) is often a set\'s most valuable card, with the likes of [Pikachu](cards:pikachu-pokemon-cards), Umbreon and [Gengar](cards:gengar-pokemon-cards) close behind.
- **Condition.** Whitened edges, scratches or creases cut a card\'s worth to a fraction of a clean copy\'s. Rare cards are judged against Near Mint.
- **Grading.** A PSA 10 (Gem Mint) frequently sells for several times an ungraded copy. See [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards).
- **Set and age.** Popular and out-of-print sets keep their value, and sealed booster boxes of in-demand sets like [151](set:151) are collectibles in themselves.
- **Language.** Japanese and English versions of a card have separate prices, and either can be the more valuable, depending on the card.

## How much is a Pokémon Trading Card Game card worth?

Roughly: commons and uncommons are generally worth a few cents; holo rares and regular Pokémon ex a few dollars; full arts and Illustration Rares from a few dollars to tens of dollars; and Special Illustration Rares, gold cards and chase cards of popular Pokémon from tens to hundreds of dollars, more when highly graded. Vintage holos, first edition cards and graded gems can reach thousands.

## Checking Pokémon card values

Nothing tells you a card\'s worth better than what identical copies have recently sold for. Search the exact card by name, set number and language, then filter marketplace results to sold listings, or use a price guide site. Compare like with like: a raw card and a PSA 10 of it are different items, as are the Japanese and English versions. A [Pokémon card scanner](guide:pokemon-card-scanner) app gives a fast first estimate.

## Pokémon card prices: price vs value

Price is what a seller asks; value is what buyers really pay. When researching Pokémon card prices, compare recent sold prices for the same card, set, language and condition, and disregard unsold listings. For the Japanese booster boxes, Elite Trainer Boxes and singles we sell, our [Pokémon card price checker](guide:pokemon-card-price-checker) has live prices with every quantity break.

## Which Pokémon card is the most expensive?

The **Pikachu Illustrator**, awarded as a prize in Japanese illustration contests in 1997–98, with just 39 handed out. Goldin Auctions sold a PSA 10 copy for $16,492,000 in February 2026. The seller, Logan Paul, had paid $5,275,000 for it privately. Top-grade first edition Base Set Charizards and rare tournament prize cards are also among the priciest. See [the most expensive Pokémon cards](guide:most-expensive-pokemon-cards) and [the rarest Pokémon cards](guide:rarest-pokemon-cards).

## Can modern Pokémon cards be valuable?

Yes. Chase cards from recent Japanese sets, such as the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur) or the [Mega Gengar ex Special Illustration Rare](product:mega-gengar-ex-sir), can sell for hundreds or even thousands of dollars shortly after release. Every listing among our [rare single cards](category:singles) shows its current price, which drops when you buy more. Selling some of your own? Read [where to sell Pokémon cards](guide:where-to-sell-pokemon-cards) and [what it costs to grade a Pokémon card](guide:how-much-does-it-cost-to-grade-a-pokemon-card).',
    ),
    20 => 
    array (
      'slug' => 'pokemon-center-elite-trainer-box-vs-elite-trainer-box',
      'updated' => '2026-11-08',
      'title' => 'Pokémon Center Elite Trainer Box or regular ETB: how they differ',
      'seo_title' => 'Pokémon Center ETB or Standard ETB? Packs, Promo & Value',
      'seo_desc' => 'Pokémon Center Elite Trainer Box versus the standard ETB: pack counts, the exclusive promo, where each is sold, and which one is better value to open or keep.',
      'body' => 'Each new Pokémon TCG set comes with two Elite Trainer Boxes: the standard ETB stocked by shops everywhere, and a Pokémon Center edition available only from the official Pokémon Center. On a shelf they look nearly identical, but they\'re different boxes. This guide covers what sets them apart and which to choose.

## Inside a standard Elite Trainer Box

An Elite Trainer Box (ETB) is the all-in-one way to open a new set. In recent Scarlet & Violet and Mega Evolution sets you get:

- 9 booster packs from the set
- 65 card sleeves featuring the set\'s artwork
- 45 Pokémon TCG Energy cards
- a player\'s guide to the set
- damage-counter dice, a coin-flip die and condition markers
- a collector\'s storage box with dividers

Older sets differ; the [Crown Zenith Elite Trainer Box](product:pokemon-crown-zenith-elite-trainer-box), for instance, has 10 packs.

## What the Pokémon Center edition adds

A Pokémon Center ETB has the full contents of the standard box, plus:

- **Extra booster packs.** Most recent Pokémon Center ETBs contain 11 packs rather than 9.
- **An exclusive promo card** you won\'t find in the standard box.
- **Limited availability.** Only the official Pokémon Center sells it, so fewer are produced and fewer circulate.

For those reasons collectors tend to keep Pokémon Center ETBs sealed, and they generally cost more than the standard box and hold their value better.

## Which gives better value?

**For opening:** work out the price per pack by dividing the price by the pack count. The Pokémon Center ETB often comes out near the standard box per pack, with the promo as a bonus.

**For collecting or reselling:** the Pokémon Center ETB. A smaller print run plus the exclusive promo make it the more collectible box, particularly for popular sets like [Prismatic Evolutions](product:prismatic-evolutions-pokemon-center-elite-trainer-box) and [151](product:pokemon-scarlet-violet-151-pokemon-center-elite-trainer-box).

**For a shop:** carry both. Standard ETBs sell in volume; Pokémon Center ETBs draw collectors in.

## Our Pokémon Center ETBs

We stock the Pokémon Center ETB for every recent set, from [Delta Reign](product:delta-reign-pokemon-center-elite-trainer-box) and [Phantasmal Flames](product:phantasmal-flames-pokemon-center-elite-trainer-box) back to [Destined Rivals](product:destined-rivals-pokemon-center-elite-trainer-box), [Surging Sparks](product:surging-sparks-pokemon-center-elite-trainer-box) and [Paldean Fates](product:paldean-fates-pokemon-center-elite-trainer-box), as well as the [Crown Zenith ETB Plus](product:pokemon-crown-zenith-pokemon-center-elite-trainer-box-plus). They\'re all on [Pokémon Center Elite Trainer Boxes](cards:pokemon-center-elite-trainer-boxes), and the standard boxes are on [Elite Trainer Boxes](category:etb).

## Questions

### How many packs does a Pokémon Center Elite Trainer Box contain?

Most recent Pokémon Center ETBs contain 11 booster packs, against 9 in the standard Elite Trainer Box.

### Are Pokémon Center Elite Trainer Boxes in English?

Yes. Elite Trainer Boxes are an English-language product, Pokémon Center editions included.

### Can I get Pokémon Center ETBs outside the USA?

Yes. The official Pokémon Center only ships to certain countries, but we send Pokémon Center ETBs worldwide from Japan, tracked.

### Do you sell Pokémon Center ETBs in bulk?

Yes. The per-box price falls at 4, 6, 10 and 24 boxes, and the cart applies it automatically. For larger quantities, [request a quote](page:quote).',
    ),
    21 => 
    array (
      'slug' => 'what-is-a-pokemon-ultra-premium-collection',
      'updated' => '2026-11-08',
      'title' => 'Pokémon Ultra-Premium Collections (UPC) explained',
      'seo_title' => 'Pokémon Ultra-Premium Collection (UPC): Contents & Best Boxes',
      'seo_desc' => 'What a Pokémon Ultra-Premium Collection contains, the UPCs collectors want most (Charizard, 151, Celebrations), and whether to open yours or keep it sealed.',
      'body' => 'The Ultra-Premium Collection (UPC) is the largest and most lavish box in the Pokémon Trading Card Game. An Elite Trainer Box is designed for opening a set; a UPC is designed for collectors, with plenty of booster packs, special promo cards and display-quality extras in a big presentation box.

## What a UPC contains

Every UPC is different, but most come with:

- **Booster packs**, normally many more than an Elite Trainer Box
- **Foil promo cards**, frequently full-art cards of the Pokémon on the box
- **A metal card** in many UPCs, a big draw for collectors
- **Accessories** such as a playmat, card sleeves, deck box, dice and coin

Each product page lists the box, and the complete contents are printed on the box.

## The UPCs collectors want most

Certain UPCs became favourites thanks to the Pokémon on the box, the promos inside, or simply being out of print for years:

- **[Sword & Shield Charizard UPC](product:pokemon-sword-and-shield-charizard-ultra-premium-collection)**: Charizard is the game\'s most collected Pokémon.
- **[Celebrations UPC](product:pokemon-celebrations-ultra-premium-collection)**: the 25th-anniversary collection, out of print for years.
- **[Scarlet & Violet—151 UPC](product:pokemon-scarlet-violet-151-ultra-premium-collection)**: the original 151 Pokémon.
- **[Arceus VSTAR UPC](product:pokemon-arceus-vstar-ultra-premium-collection)**: a favourite from the Sword & Shield era.
- **[30th Celebration UPC — Day](product:pokemon-30th-celebration-ultra-premium-collection-day)** and **[Night](product:pokemon-30th-celebration-ultra-premium-collection-night)**: the 30th-anniversary pair.
- **[Mega Charizard X ex UPC](product:pokemon-mega-charizard-x-ex-ultra-premium-collection)**: Charizard for the Mega Evolution era.

For the Eevee special set, the [Prismatic Evolutions Super-Premium Collection](product:pokemon-prismatic-evolutions-super-premium-collection) is a comparable top-tier box.

## Open it, or keep it sealed?

Plenty of people do each. Opening a UPC delivers a pile of packs and all the promos at once. Keeping it sealed is a long-term bet: after a UPC goes out of print, sealed copies usually get scarcer and collectors go looking for them. Lots of buyers get two, one to open and one to keep.

## UPCs in bulk

Every UPC on {brand} is the English edition in its factory seal, with lower prices from 4 boxes. For a full sealed case, see the [30th Celebration UPC case](product:pokemon-30th-celebration-upc-factory-sealed-case-configuration). Every one we carry is listed on [Pokémon Ultra-Premium Collections](cards:pokemon-ultra-premium-collections).

## Questions

### What does UPC mean in Pokémon?

Ultra-Premium Collection, the biggest and most premium Pokémon TCG collection box.

### How is a UPC different from an Elite Trainer Box?

An Elite Trainer Box is made for playing a set, with booster packs, sleeves, Energy cards and dice. A UPC is made for collectors, with more packs, special promo cards and premium extras, and a higher price.

### Are your Ultra-Premium Collections English?

Yes, every UPC we sell is the English edition in its factory seal.

### Can you ship UPCs internationally?

Yes, worldwide from Japan, tracked.',
    ),
    22 => 
    array (
      'slug' => 'pokemon-booster-box-vs-etb-vs-booster-bundle',
      'updated' => '2026-11-08',
      'title' => 'Booster box, ETB or bundle? Pokémon sealed product formats explained',
      'seo_title' => 'Booster Box, ETB or Booster Bundle? Pokémon Formats Compared',
      'seo_desc' => 'Every Pokémon sealed format compared: booster boxes, ETBs, booster bundles, Build & Battle Boxes, blisters, tins, UPCs and cases, with pack counts and who each suits.',
      'body' => 'Sealed Pokémon TCG product comes in about a dozen formats, and their names don\'t always tell you what\'s inside. Below is each format, its pack count, and who it suits best.

## Every format at a glance

- **Booster box (booster display box):** 36 booster packs. The lowest price per pack, and how shops buy packs to sell. See [English booster boxes](cards:english-pokemon-booster-boxes).
- **Elite Trainer Box (ETB):** 9 packs in most recent sets, along with sleeves, Energy cards, dice and a storage box. Ideal for opening and playing a set. See [Elite Trainer Boxes](category:etb).
- **Pokémon Center Elite Trainer Box:** normally 11 packs and an exclusive promo, sold only through the Pokémon Center. Ideal for collectors. See [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes).
- **Booster bundle:** 6 packs. An easy way into a set without a whole box, and the nearest thing to a booster box for special sets. See [booster bundles](cards:pokemon-booster-bundles).
- **Build & Battle Box:** 4 packs, a 40-card deck and a foil promo, designed for prerelease events. See [Build & Battle Boxes](cards:pokemon-build-and-battle-boxes).
- **3-pack blister:** 3 packs, a foil promo card and a coin.
- **Checklane blister:** 1 pack and a coin; premium checklane blisters add a second pack and a foil promo.
- **Sleeved booster pack:** 1 pack in an art sleeve, made for counter displays.
- **Tin and mini tin:** booster packs plus a promo or art card in a collectible tin. See [tins](cards:pokemon-tins).
- **Collection box:** a few packs with promo cards and extras like a figure, binder or poster.
- **Ultra-Premium Collection (UPC):** the largest collection box, with lots of packs, special promos and premium extras. See [our UPC guide](guide:what-is-a-pokemon-ultra-premium-collection).
- **Sealed case:** 6 English booster boxes, or 10 Elite Trainer Boxes, in the original carton. See [sealed cases](page:cases).

## Which gives the most for your money?

Per pack, a **booster box** is nearly always the cheapest way to buy Pokémon cards, and a **sealed case** of booster boxes beats it. Formats with extras (ETBs, collections, UPCs) cost more per pack, but include promo cards and accessories. Blisters and single packs are the most expensive per pack, and work best as impulse buys or presents.

Special sets like [Prismatic Evolutions](set:prismatic-evolutions), [151](set:scarlet-violet-151) and [Paldean Fates](set:paldean-fates) were released with **no English booster box**, so for them booster bundles and ETBs are the best value.

## Which one to pick

- **To open a set and chase its top cards:** a booster box, or a case for the lowest per-pack price.
- **To play the set:** an Elite Trainer Box.
- **To collect:** Pokémon Center ETBs and Ultra-Premium Collections, left sealed.
- **For a gift:** an ETB, a tin or a collection box.
- **To stock a shop:** booster boxes for loose packs, ETBs and bundles for shelves, blisters and tins for the counter and pegs.

## Japanese booster boxes work differently

Japanese booster boxes are smaller and cost less per box: most contain 30 packs of 5 cards, while high-class sets contain 10 packs of 10. Japanese sets also launch ahead of the English versions. See [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) and [Japanese Pokémon cards explained](guide:japanese-pokemon-cards).

## Questions

### Booster box or ETB: which is better value?

A booster box, per pack. An ETB costs more per pack but comes with sleeves, Energy cards, dice and a storage box.

### How many packs come in a booster bundle?

Six booster packs, all from one set.

### Why do some sets have no booster box?

Special sets such as Prismatic Evolutions, 151 and Paldean Fates come out without English booster boxes, so their packs are sold in ETBs, bundles, collections and tins.

### Can I buy all of these in bulk?

Yes. Each product lists its bulk prices, the cart applies them automatically, and we ship worldwide from Japan.',
    ),
    23 => 
    array (
      'slug' => 'one-piece-card-game-booster-box-guide',
      'updated' => '2026-11-08',
      'title' => 'One Piece Card Game booster boxes: a guide to every English set',
      'seo_title' => 'One Piece Card Game Booster Box Guide: English Sets OP-01 Onward',
      'seo_desc' => 'A guide to English One Piece Card Game booster boxes from OP-01 Romance Dawn, plus Extra Boosters, Premium Boosters and starter decks, and how each one differs.',
      'body' => 'Bandai\'s One Piece Card Game is among the fastest-growing trading card games, and its sealed range splits into four types: main booster sets, Extra Boosters, Premium Boosters and starter decks. This guide explains the differences and the sets we carry, all in English.

## Main booster sets (OP)

Main sets carry numbers OP-01, OP-02 and onwards, beginning with [OP-01 Romance Dawn](product:one-piece-op-01-romance-dawn-booster-box), the first English set. A main-set booster box contains **24 packs of 12 cards**, bringing new Leaders, alternate-art cards and each set\'s chase cards.

The early sets are out of print and collected sealed, including [OP-02 Paramount War](product:one-piece-op-02-paramount-war-booster-box), [OP-03 Pillars of Strength](product:one-piece-op-03-pillars-of-strength-booster-box), [OP-04 Kingdoms of Intrigue](product:one-piece-op-04-kingdoms-of-intrigue-booster-box) and [OP-05 Awakening of the New Era](product:one-piece-op-05-awakening-of-the-new-era-booster-box). For a playable collection, look to the newer sets and upcoming ones on preorder.

## Extra Boosters (EB) and Premium Boosters (PRB)

**Extra Booster** boxes (EB-01 onwards, beginning with [EB-01 Memorial Collection](product:one-piece-eb-01-memorial-collection-extra-booster-box)) are smaller special releases, frequently themed, featuring reprints and alternate arts. **Premium Booster** boxes (PRB-01 and PRB-02, "The Best") gather fan-favourite cards with special finishes. Their pack counts aren\'t the same as main sets, so check each listing.

## Starter decks (ST)

A starter deck is a ready-to-play 50-card deck with a Leader card, plus DON!! cards. It\'s how new players get into the game, and it sells steadily for shops that run tournaments. Every set and deck is on [One Piece Card Game](category:onepiece).

## One Piece in bulk

All our One Piece product is the English edition, factory sealed. The per-box price falls at 4, 6, 10 and 24 boxes, applied automatically in the cart, and we ship worldwide from Japan, tracked. For full cases or standing orders, [request a quote](page:quote).

## Questions

### How many packs does a One Piece booster box hold?

Main-set booster boxes (OP-01 onwards) hold 24 packs of 12 cards. Extra Booster and Premium Booster boxes are different.

### Which was the first English One Piece set?

OP-01 Romance Dawn.

### How do OP, EB and PRB differ?

OP boxes are main booster sets, EB (Extra Booster) boxes are smaller special releases, and PRB (Premium Booster) boxes gather fan-favourite cards with special finishes.

### Can you ship One Piece booster boxes internationally?

Yes, worldwide from Japan, tracked.',
    ),
    24 => 
    array (
      'slug' => 'flowing-fists',
      'updated' => '2026-11-30',
      'title' => 'Flowing Fists (ME07): release date, products and US prices',
      'seo_title' => 'Flowing Fists ME07: Release Date, Booster Box & ETB Prices',
      'seo_desc' => 'Mega Evolution—Flowing Fists (ME07) launches February 6, 2027. Every product in the release, its contents and US retail price, and how to preorder in bulk.',
      'body' => 'Flowing Fists, set code ME07, is the seventh main English expansion in the Pokémon TCG Mega Evolution series. This guide covers the release date, each launch product and its contents, and how to buy in bulk.

## Release date

- **Launch:** Saturday, February 6, 2027. English sets have moved from Friday to Saturday releases.
- **Prerelease events:** from January 23, 2027, at local game stores.
- **Pokémon TCG Live:** reports say the set reaches the online game a couple of days ahead of retail.

## Every Flowing Fists product

| Product | Contents | US retail price |
|---|---|---|
| [Elite Trainer Box](product:flowing-fists-elite-trainer-box) | 9 booster packs, a Riolu promo card, sleeves, Energy, dice and a storage box | $49.99 |
| [Pokémon Center Elite Trainer Box](product:flowing-fists-pokemon-center-elite-trainer-box) | Everything in the standard ETB plus 2 extra booster packs (11 total) | $59.99 |
| [Booster Display Box](product:flowing-fists-booster-display-box) | 36 booster packs of 10 cards | $161.64 |
| [Booster Bundle](product:flowing-fists-booster-bundle) | 6 booster packs | $26.94 |
| [Build & Battle Box](product:flowing-fists-build-and-battle-box) | 4 booster packs, a 40-card deck and a promo, first sold at prerelease events | $21.99 |

Shops and breakers get the lowest unit price from the [6-box booster case](product:flowing-fists-factory-sealed-booster-case) and the [10-ETB case](product:flowing-fists-factory-sealed-etb-case).

## Choosing a Flowing Fists product

- **Most packs per dollar:** the booster display box, or a whole case.
- **For playing:** the Elite Trainer Box, with everything needed to build a deck, or the Build & Battle Box for prerelease-style games.
- **For collecting:** the Pokémon Center Elite Trainer Box. Only the official Pokémon Center sells it, so it\'s the most collected edition. Our [Pokémon Center ETB vs regular ETB](guide:pokemon-center-elite-trainer-box-vs-elite-trainer-box) guide covers the differences.
- **As a present:** the booster bundle.

## Bulk preorders for Flowing Fists

You can [preorder](page:preorders) every Flowing Fists product at bulk prices, cheaper from 4, 6, 10 and 24 units and on full cases. Invoices go out when stock is allocated rather than when you order, and we ship worldwide from Japan the moment it lands. See all [Flowing Fists products](set:flowing-fists).',
    ),
    25 => 
    array (
      'slug' => 'pokemon-tcg-release-dates-2027',
      'updated' => '2026-11-30',
      'title' => 'Pokémon TCG release dates for 2027: English, Japanese and One Piece',
      'seo_title' => '2027 Pokémon TCG Release Dates: English, Japanese & One Piece',
      'seo_desc' => 'Upcoming Pokémon TCG releases for early 2027 in English and Japanese, confirmed or reported, plus English One Piece Card Game dates and links to preorder.',
      'body' => 'Here are the Pokémon Trading Card Game and One Piece Card Game releases due over the coming months. A date marked **confirmed** has been announced by the publisher; **reported** means it comes from retailer listings or news coverage and isn\'t official yet. We revise this page as announcements come in.

## English Pokémon TCG

| Release | Product | Status |
|---|---|---|
| December 2026 | [30th Celebration Sylveon ex Tin](product:pokemon-30th-celebration-sylveon-ex-tin) and [Greninja ex Tin](product:pokemon-30th-celebration-greninja-ex-tin) | Confirmed |
| December 4, 2026 | [Unova Heavy Hitters Premium Collection](product:pokemon-unova-heavy-hitters-premium-collection) | Confirmed |
| January 23, 2027 | Flowing Fists prerelease events and [Build & Battle Box](product:flowing-fists-build-and-battle-box) | Confirmed |
| January 29, 2027 | [Pokémon Day 2027 Collection](product:pokemon-day-2027-collection) | Reported |
| February 6, 2027 | [Mega Evolution—Flowing Fists](set:flowing-fists) (ME07) | Confirmed |
| February 12, 2027 | [Mega Rayquaza ex Premium Tournament Collection](product:pokemon-mega-rayquaza-ex-premium-tournament-collection) | Confirmed |

The [Flowing Fists guide](guide:flowing-fists) has the details.

## Japanese Pokémon TCG

| Release | Product | Status |
|---|---|---|
| November 27, 2026 | [Aura Seeker (Hadou Seeker)](set:aura-seeker) (M7) | Confirmed |
| February 19, 2027 | [MEGA x MEGA Parade](set:mega-x-mega-parade-m7a) (M7a), a high-class pack | Reported |
| March 19, 2027 | MEGA Attack Special Set | Reported |
| May 21, 2027 | First sets of the new ex★ series | Reported |

Reports say Japanese packs go up from ¥200 to ¥230 from May 2027. Japanese sets generally launch months ahead of English, frequently with different names; see [Japanese Pokémon cards](guide:japanese-pokemon-cards).

## One Piece Card Game (English)

| Release | Product | Status |
|---|---|---|
| December 18–19, 2026 | [ST-37](product:one-piece-st-37-the-desert-princess-and-the-pirates-starter-deck) and [ST-38](product:one-piece-st-38-baroque-works-starter-deck) starter decks | Confirmed |
| January 29, 2027 | [EB-06 East Blue](product:one-piece-eb-06-east-blue-extra-booster-box) extra booster | Confirmed |
| March 5, 2027 | [OP-19 Come In, World](product:one-piece-op-19-come-in-world-booster-box) | Confirmed |
| April 23, 2027 | [PEB-01 The Drawing of Your Dreams](product:one-piece-peb-01-the-drawing-of-your-dreams-premium-extra-booster) | Confirmed |
| May–June 2027 | [OP-20](product:one-piece-op-20-booster-box) | Reported |
| To be announced | [PRB-03 Premium Booster](product:one-piece-prb-03-premium-booster-box) | Reported |

## Preorders

Any release above that we list can be [preordered](page:preorders) at bulk prices. We invoice preorders when stock is allocated, not at the time of ordering, and if a date shifts, your preorder shifts with it.',
    ),
    26 => 
    array (
      'slug' => 'sword-and-shield-booster-boxes',
      'updated' => '2026-11-30',
      'title' => 'Sword & Shield booster boxes and ETBs: values and which to buy',
      'seo_title' => 'Sealed Sword & Shield Booster Boxes & ETBs: Values in 2026',
      'seo_desc' => 'What sealed Sword & Shield booster boxes and ETBs are worth now, from Evolving Skies to Silver Tempest, what each set is famous for, and which one to buy.',
      'body' => 'The Sword & Shield era ran from 2020 to 2023 and is now out of print, and its sealed booster boxes and Elite Trainer Boxes rank among the most collected modern Pokémon TCG product. Below, each main English set\'s claim to fame and its approximate sealed value.

## Sword & Shield booster boxes by value

Rough prices for a sealed 36-pack English booster box, based on recent sales and listings in late November 2026. Collectible prices change fast, so the product page has our current price.

| Set | Released | Famous for | Sealed box, approx. |
|---|---|---|---|
| [Evolving Skies](set:evolving-skies) | August 2021 | Eeveelution and Dragon-type alternate arts, Umbreon VMAX | $1,900–2,300 |
| [Fusion Strike](set:fusion-strike) | November 2021 | Mew VMAX, Gengar VMAX, the era\'s biggest set | $940–960 |
| [Lost Origin](set:lost-origin) | September 2022 | Giratina VSTAR, Lost Zone, Trainer Gallery | $730 |
| [Brilliant Stars](set:brilliant-stars) | February 2022 | Charizard VSTAR, Arceus VSTAR | $540–560 |
| [Silver Tempest](set:silver-tempest) | November 2022 | Lugia VSTAR alternate art | $490–500 |
| [Astral Radiance](set:astral-radiance) | May 2022 | Origin Forme Dialga and Palkia, Radiant Pokémon | $310–530 |
| [Battle Styles](set:battle-styles) | March 2021 | Single Strike and Rapid Strike Urshifu | $245–300 |

## Sword & Shield Elite Trainer Boxes

Main-set Sword & Shield ETBs contain 8 booster packs, while the special sets [Shining Fates](set:shining-fates), [Pokémon GO](set:pokemon-go-english) and [Crown Zenith](set:crown-zenith) contain 10. Sealed, a standard Evolving Skies ETB goes for about $450–520, Lost Origin about $195, Brilliant Stars about $165 and Silver Tempest about $158. Some sets, Evolving Skies, Chilling Reign and Battle Styles among them, came in more than one ETB design.

## Which Sword & Shield box to buy

- **Collecting for the long term:** Evolving Skies is still the yardstick for modern sealed product, though its price leaves the least headroom.
- **Opening for chase cards:** Lost Origin, Silver Tempest and Brilliant Stars pair well-loved alternate arts with a lower cost per pack.
- **Cheapest per pack:** Battle Styles and Astral Radiance.
- **Japanese options:** the Japanese editions of these sets cost much less per box. See [Japanese Sword & Shield booster boxes](guide:japanese-sword-and-shield-booster-boxes).

Out-of-print boxes rarely come back into stock, so quantities are limited. If you need more than a few boxes, [request a quote](page:quote). Browse every [Sword & Shield English set](set:sword-shield-english).',
    ),
    27 => 
    array (
      'slug' => 'japanese-sword-and-shield-booster-boxes',
      'updated' => '2026-11-30',
      'title' => 'Japanese Sword & Shield booster boxes: each set and its value',
      'seo_title' => 'Japanese Sword & Shield Booster Box Values: S1 to S12a Guide',
      'seo_desc' => 'Every Japanese Sword & Shield (S-era) booster box from Shiny Star V to VSTAR Universe: contents, the matching English set, and what each is worth sealed.',
      'body' => 'Japanese Sword & Shield boxes, set codes S1 through S12a, are smaller than their English counterparts and normally cost less per box, yet several now rank among the most valuable sealed Japanese product. Here is every Japanese S-era box in our range, with its English equivalent and rough value.

## Our Japanese Sword & Shield boxes

| Set | Code | Box | English version | Sealed, approx. |
|---|---|---|---|---|
| [Blue Sky Stream](set:blue-sky-stream-s7r) | S7R | 30 packs of 5 cards | [Evolving Skies](set:evolving-skies) | $1,600+ |
| [Eevee Heroes](set:eevee-heroes-s6a) | S6a | 30 packs of 5 cards | Evolving Skies | $700+ |
| [Fusion Arts](set:fusion-arts-s8) | S8 | 30 packs of 5 cards | [Fusion Strike](set:fusion-strike) | $255–300 |
| [VMAX Climax](set:vmax-climax-s8b) | S8b | 10 packs of 11 cards (high class) | — | $200–210 |
| [VSTAR Universe](set:vstar-universe-s12a) | S12a | 10 packs of 10 cards (high class) | Crown Zenith | $190+ |
| [Lost Abyss](set:lost-abyss-s11) | S11 | 30 packs of 5 cards | [Lost Origin](set:lost-origin) | $180–300 |
| [Pokémon GO](set:pokemon-go-s10b) | S10b | 30 packs of 5 cards | [Pokémon GO](set:pokemon-go-english) | varies |
| [Dark Phantasma](set:dark-phantasma-s10a) | S10a | 30 packs of 5 cards | Lost Origin | $145–170 |
| [Shiny Star V](set:shiny-star-v-s4a) | S4a | 10 packs of 10 cards (high class) | [Shining Fates](set:shining-fates) | $125–150 |
| [Paradigm Trigger](set:paradigm-trigger-s12) | S12 | 30 packs of 5 cards | [Silver Tempest](set:silver-tempest) | $100–170 |
| [Star Birth](set:star-birth-s9) | S9 | 30 packs of 5 cards | [Brilliant Stars](set:brilliant-stars) | $125–140 |
| [Battle Region](set:battle-region-s9a) | S9a | 30 packs of 5 cards | Astral Radiance | $65–95 |
| [Incandescent Arcana](set:incandescent-arcana-s11a) | S11a | 30 packs of 5 cards | Silver Tempest | $70–75 |

These values are approximate, drawn from Japanese retail asking prices and recent sales in late 2026, and they change quickly.

## Reasons to buy Japanese Sword & Shield boxes

- **Cheaper per box** than the English edition, with many of the same chase cards.
- **High-class sets** (Shiny Star V, VMAX Climax, VSTAR Universe) fit more hits into 10 packs, and have no English box equivalent.
- **Print quality:** Japanese cards are prized for consistent centring and finish, which counts when grading.

Most official tournaments outside Asia don\'t allow Japanese cards, so these boxes are chiefly for collecting and opening. Every box ships sealed from Japan; [Japanese Pokémon cards](guide:japanese-pokemon-cards) explains how they differ from English. Browse every [Japanese Sword & Shield set](set:sword-shield-japanese).',
    ),
    28 => 
    array (
      'slug' => 'how-to-buy-pokemon-cards-wholesale',
      'updated' => '2026-11-30',
      'title' => 'Buying Pokémon cards wholesale: a guide for shops and resellers',
      'seo_title' => 'Pokémon Cards Wholesale: How Shops & Resellers Buy in Bulk',
      'seo_desc' => 'How card shops and online sellers source Pokémon cards wholesale: distributors versus wholesalers, allocations, minimum orders, cases and comparing price per pack.',
      'body' => 'Card shops, online stores and box breakers buy Pokémon cards wholesale to get sealed product at a price that leaves room to resell. Here\'s how the wholesale market works, and what to check before a bulk order.

## Distributors, wholesalers and allocations

- **Official distributors** buy straight from The Pokémon Company and supply registered retailers. They generally want a physical store or an established business, and new releases are **allocated**, meaning each shop receives a share, frequently smaller than its order.
- **Wholesalers** sell sealed product in bulk to anyone buying to resell, with no application. That makes them the go-to source for online sellers, newer shops and anyone needing more than their allocation.

{brand} is a wholesaler: you need [no account or approval](page:how), and bulk prices apply on their own.

## Minimum orders and multiples

Sealed product ships in set multiples. Japanese booster boxes normally come in sixes and Elite Trainer Boxes in fours, while a full sealed case holds 6 English booster boxes, 10 ETBs or 12 Japanese boxes, depending on the product. The [minimum order quantities](page:moq) page lists each one.

## Comparing wholesale prices

- **Price per pack:** divide the box price by the number of packs. It\'s the fairest comparison across booster boxes, ETBs and bundles.
- **Bulk tiers:** look at the price for the quantity you\'ll really order, not only the single-unit price. See [how our prices work](page:how-we-price).
- **Cases:** a sealed case ought to cost less per box than the same number of loose boxes.
- **In print or out of print:** in-print product should sell below US retail; out-of-print product follows the market.

## Shipping, duties and taxes

Wholesale orders weigh a lot, so shipping is charged by weight. Import duty and taxes vary by country and are normally paid at delivery. Our [shipping & customs](page:shipping) page sets out the rules for the main destinations.

## Protecting yourself

- Only buy factory-sealed product, and learn [how to spot a resealed box](guide:how-to-spot-resealed-pokemon-products).
- Read the seller\'s [authenticity guarantee](page:authenticity) and [returns policy](page:returns).
- Begin with a smaller order to test delivery times and packing.

Ready to go? [Request a quote](page:quote) for mixed or large orders, or [join our B2B list](page:b2b) for restock and new-release alerts.',
    ),
    29 => 
    array (
      'slug' => 'how-to-spot-resealed-pokemon-products',
      'updated' => '2026-11-30',
      'title' => 'Spotting a resealed Pokémon booster box or ETB',
      'seo_title' => 'Resealed Pokémon Booster Box or ETB? How to Check',
      'seo_desc' => 'Signs a Pokémon booster box, Elite Trainer Box or pack has been resealed or tampered with: the shrink wrap and seams, the box, the weight, and the seller.',
      'body' => 'A resealed product has been opened, searched or swapped, then rewrapped to pass as new. It\'s the most widespread scam in sealed Pokémon TCG product, and it\'s easier to avoid than many people expect. Run through these checks.

## Inspect the shrink wrap

- **Tight, smooth and clear.** Factory wrap sits tight and even, without loose bunching, cloudiness or bubbles.
- **Neat seams.** Factory seams are thin, tidy and in the same spot on every box of that product. Thick, melted, uneven or extra seams should worry you.
- **No heat-gun marks.** Wrinkles or shiny melted patches point to wrap re-shrunk at home.
- **Compare with a reference.** Find photos of the same product from the manufacturer or a trusted seller and compare the wrap pattern and where the seams sit.

## Inspect the box

- **Flaps and tabs:** booster box and ETB lids should lie flat, with no sign of glue or tape under the wrap.
- **Weight and rattle:** a sealed box of packs feels solid and doesn\'t rattle. Packs moving around a lot can mean some are missing.
- **The packs (once opened):** genuine booster packs have even crimps at both ends. Wide, wavy or re-crimped edges suggest the pack was opened.

## Check the price and the seller

- **A low price is a warning.** Out-of-print boxes priced well under market are seldom genuine.
- **Buy from sellers who guarantee authenticity** and take returns. Ours is our [authenticity guarantee](page:authenticity).
- **Keep proof.** Film yourself opening expensive boxes from the sealed state, so you can show the seal was unbroken.

If you suspect a resealed product from any seller, contact them immediately with photos. For singles, see [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).',
    ),
    30 => 
    array (
      'slug' => 'how-to-store-sealed-pokemon-products',
      'updated' => '2026-11-30',
      'title' => 'Storing sealed Pokémon product so it holds its value',
      'seo_title' => 'Storing Sealed Pokémon Booster Boxes, ETBs & Cases Safely',
      'seo_desc' => 'Keep sealed Pokémon booster boxes, ETBs and cases mint: protect them from light, humidity and heat, use protective cases, stack safely and keep records.',
      'body' => 'Sealed Pokémon product keeps its value only as long as the box and wrap stay in good shape. A handful of easy habits keep booster boxes, Elite Trainer Boxes and cases looking new for years.

## Keep light off it

Sunlight and bright indoor light fade box art, even through shrink wrap. Keep sealed product in a closed cupboard, a box, or a room out of direct sun. For display, use UV-protective cases or keep it away from windows.

## Manage humidity and temperature

- **Dry, never damp:** humidity warps cardboard and can curl the cards inside sealed packs. A spare room beats a basement, garage or attic.
- **Stable temperature:** avoid heat, which can loosen or tighten the wrap, and large daily swings.
- **Silica gel packs** in a storage box help in humid climates.

## Protect the boxes

- **Acrylic or plastic cases** designed for booster boxes and ETBs guard corners and wrap against dents and scratches, and they\'re standard for valuable boxes.
- **Keep the outer carton.** A factory-sealed case is worth most in its original carton, so leave the case closed if you mean to sell it sealed.
- **Hold boxes by the sides**, not by the wrap seams.

## Stack with care

Stack boxes flat and square with the heaviest at the bottom, and keep stacks low, since weight crushes the corners of the boxes underneath. ETBs can go upright or flat, but never beneath heavy boxes.

## Keep records

Record what you paid and when, and photograph valuable boxes in their cases. That helps with insurance and resale, and proves their condition when you sell.

Want boxes worth keeping sealed? Read our guides to [Sword & Shield booster boxes](guide:sword-and-shield-booster-boxes) and [Japanese Sword & Shield boxes](guide:japanese-sword-and-shield-booster-boxes).',
    ),
  ),
  'pages' => 
  array (
    0 => 
    array (
      'slug' => 'about',
      'title' => 'About {brand}',
      'seo_title' => 'About Pokarumi (ポカルミ): Wholesale Pokémon Cards from Japan',
      'seo_desc' => 'Pokarumi is an independent wholesale supplier of genuine Pokémon and One Piece cards in Japan, selling at open bulk prices to shops worldwide.',
      'body' => '{brand} is an independent trading card distributor based in Japan. We sell authentic Pokémon Trading Card Game product wholesale, along with the One Piece Card Game: sealed booster boxes, Elite Trainer Boxes, premium sets, singles and accessories, sent from Japan to buyers around the world.

## Our mark

The red square in our logo is a seal, in the spirit of the hanko that people in Japan use to sign and approve. We put our name to every box we send, and nothing leaves us that we wouldn\'t seal ourselves.

## Who buys from us

Card shops, online stores, tournament organizers and independent distributors make up most of our orders, along with collectors who buy by the box. Our [wholesale terms](page:wholesale) are open to all of them.

## What we carry

- Japanese and English [booster boxes](category:boxes), from anniversary sets such as [30th Celebration](set:30th-celebration) to long-time favourites like [Pokémon Card 151](set:151)
- [Elite Trainer Boxes](category:etb) and [collections, tins and blisters](category:premium)
- [Rare single cards](category:singles), [PSA graded cards](cards:psa-graded-pokemon-cards) among them
- [Accessories](category:accessories): sleeves, binders, deck boxes and playmats
- [One Piece Card Game](category:onepiece) booster boxes and starter decks

## How we do business

- **Prices in the open.** No application, no approval wait. Each listing shows its minimum, its case multiple and every bulk price, and the cart applies them for you.
- **Bought in Japan.** Stock comes to us through Japanese distribution and goes out in the factory\'s own shrink wrap. We never sell resealed, reprinted or counterfeit product.
- **Sent anywhere.** Every parcel leaves Japan tracked; see [Shipping & customs](page:shipping).
- **A person answers.** Write to [{email}](mailto:{email}) and someone from our team replies.

## Independent

{company} is independent. We have no affiliation with, endorsement from or licence from The Pokémon Company, Nintendo, Creatures Inc., GAME FREAK Inc. or Bandai.

## Company details

{company} · {address} · [{email}](mailto:{email})',
    ),
    1 => 
    array (
      'slug' => 'wholesale',
      'title' => 'Pokémon card wholesale from Japan for shops and distributors',
      'seo_title' => 'Pokémon Card Wholesale from Japan: Terms for Shops & Distributors',
      'seo_desc' => 'Pokémon and One Piece card wholesale from Japan for card shops, online stores, event organizers and distributors: open bulk prices, case quantities, no application.',
      'body' => '{brand} sells authentic Pokémon Trading Card Game and One Piece Card Game product wholesale from Japan: sealed booster boxes, Elite Trainer Boxes, collections, singles and accessories, shipped to businesses in any country.

## No application, no price list request

With most distributors you apply, wait to be approved, then ask for prices. Here the terms are already on every listing:

- **Minimum quantity:** sealed product starts at a quantity that suits a case, usually 4 or 6 boxes. Single cards start at one.
- **Case multiple:** you order in the product\'s packing step, so quantities always match how it ships.
- **Bulk prices:** the unit price falls at each tier, such as 6+, 24+ or 36+, and the cart applies it without a code.

Want to compare? Use our [Pokémon card price checker](guide:pokemon-card-price-checker).

## Who orders from us

- **Card shops:** sealed Japanese and English boxes for the shelf and for opening nights, and singles for the display case.
- **Online stores:** case quantities of new sets from launch day, every consignment tracked.
- **Tournament organizers:** booster boxes for prize support, plus Elite Trainer Boxes and accessories for the event table.
- **Independent distributors:** larger case orders at our deepest bulk prices.

## What you can order

- **Booster boxes** from the current [Mega Evolution](set:mega-evolution) series and the [Scarlet & Violet](set:scarlet-violet) sets buyers still want, anniversary releases like [30th Celebration](set:30th-celebration) and [Pokémon Card 151](set:151) included. Browse every [booster box](category:boxes).
- **[Elite Trainer Boxes](category:etb)** and **[collections, tins and blisters](category:premium)**.
- **[Rare single cards](category:singles)**, [PSA graded cards](cards:psa-graded-pokemon-cards) included.
- **[Accessories](category:accessories):** sleeves, binders, deck boxes, playmats and storage.
- **[One Piece Card Game](category:onepiece)** booster boxes, extra boosters and starter decks.

## Shipping from Japan

Every order leaves Japan tracked, by {standard} ({standard_days}) or {express} ({express_days}). The price depends on weight and appears at checkout, and orders over {free_ship} go free by {standard}. The buyer pays import duty and taxes; checkout estimates them for your country. Full details: [Shipping & customs](page:shipping).

## Paying

You pick a payment method at checkout from those available in your country. Where a method needs them, we email payment details with your invoice within {reply_hours} hours. See [payment methods](page:payment).

## Preorders

Coming sets can be preordered at the listed prices. We invoice when stock is allocated to you and ship the moment it reaches us.

## Authentic product

Stock comes to us through Japanese distribution and goes out in the factory\'s own shrink wrap: nothing resealed, reprinted or counterfeit. Curious how fakes are spotted? Read [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).

## Placing a wholesale order

1. Add products in the quantities you need; the unit price changes at each tier.
2. At checkout, add your company name and delivery address.
3. Pay by your chosen method, either on the next page or with the details we email you.
4. We send your order from Japan within {hold_hours} hours of payment, with tracking.

The full walkthrough is on [how ordering works](page:how).

## Questions

### Do I need an account or approval to buy wholesale?

No. Bulk prices are public on each listing, and there\'s nothing to apply for.

### What\'s the minimum wholesale order?

It\'s set per product: each listing shows its minimum quantity and case multiple. Sealed product usually starts at 4 or 6 boxes, and single cards at one.

### Can you ship wholesale orders to my country?

Yes. We ship to any country from Japan, tracked; rates are on [Shipping & customs](page:shipping).

### Is there distributor pricing for large volumes?

Every bulk tier applies automatically. If you need more than our largest tier, write to [{email}](mailto:{email}).

### Are your cards authentic?

Yes. All stock comes through Japanese distribution, in the factory seal.',
    ),
    2 => 
    array (
      'slug' => 'privacy-policy',
      'title' => 'Privacy policy',
      'seo_title' => 'Privacy Policy',
      'seo_desc' => 'The information {brand} collects when you order or chat with us, what we use it for, who sees it, and how to ask for a copy, a correction or deletion.',
      'body' => 'Here is what {brand} collects about you, and what we do with it.

## Information we collect

- **Your order:** the name, company, email, phone number, delivery address, notes and payment method you give at checkout.
- **Technical data:** we store your IP address with each order, to guard against fraud and spam.
- **Cookies:** a single session cookie remembers your basket and chosen currency while you browse. We use no advertising cookies.
- **Live chat:** the chat window comes from [tawk.to](https://www.tawk.to/privacy-policy/). It sets its own cookies, and while you\'re on the site it shows us which page you\'re on, your approximate location and your browser, so we can help you. tawk.to stores the messages you send in chat.
- **Bitcoin payments:** we keep your payment\'s transaction ID and amount with your order. Like every Bitcoin transaction, it is public on the Bitcoin blockchain.

## What we use it for

Only to process and deliver your order, send you payment details and invoices, and answer your questions. Orders reach us by email and are kept on our server.

## Who sees it

The carrier delivering your order receives your name, address and phone number. To confirm Bitcoin payments, our server checks our own wallet address on public block explorers (mempool.space and blockstream.info), and no personal details are sent to them. We never sell your information or share it for marketing.

## How long we keep it

Order records are kept for as long as accounting and legal obligations require.

## Your rights

Email [{email}](mailto:{email}) to get a copy of what we hold about you, or to have it corrected or deleted.

## Contact

{company}, {address}: [{email}](mailto:{email})',
    ),
    3 => 
    array (
      'slug' => 'terms',
      'title' => 'Terms of sale',
      'seo_title' => 'Terms of Sale: Ordering Wholesale Cards from {brand}',
      'seo_desc' => 'The terms behind every {brand} order: pricing and currency, stock holds, payment, preorders, shipping and import charges, damage claims and authenticity.',
      'body' => 'Every order placed with {brand} is made on these terms.

## Pricing and currency

Our prices are fixed in US dollars. When you browse in another currency, the figures are converted at our current rates as a guide, and your invoice comes in the currency you chose at checkout.

## Placing an order

When you place an order we hold the stock for {hold_hours} hours while payment details reach you. The order is confirmed when your payment clears.

## Paying

Which payment methods appear at checkout depends on your country, and the list can change; our [payment methods](page:payment) page shows it as it stands. Some methods are paid on the order page as soon as you order, at the amount shown there. For the rest, we send payment details within {reply_hours} hours. Quote your order reference with every payment, and compare payment details with our email from {email}. We will never ask you for card details, passwords or wallet keys.

## Preorders

A preorder is invoiced once stock is allocated to it, not on the day you place it.

## Delivery and import charges

We ship from Japan with tracking, and checkout works out the shipping cost. When the goods total is over {free_ship}, Standard delivery is free. The buyer is responsible for import duty, taxes and carrier fees: checkout gives an estimate, and the carrier normally collects them when it delivers. The one exception is a US parcel sent by {standard} with goods up to US$2,500: there we prepay the US duty and add it to your order. Details are on [Shipping & customs](page:shipping).

## Damage and missing items

Tell us about damage, shortages or wrong items within seven days of delivery. Lost, damaged and short deliveries fall under our [delivery guarantee](page:delivery-guarantee), which gives you a replacement or a full refund, whichever you choose. Returns, refunds and cancellations are handled under our [returns policy](page:returns).

## Genuine product and trademarks

Everything we sell is genuine and comes through Japanese distribution. {company} is an independent distributor and reseller, with no affiliation with, endorsement from or licence from The Pokémon Company, Nintendo, Creatures Inc. or GAME FREAK Inc.',
    ),
    4 => 
    array (
      'slug' => 'authenticity',
      'title' => 'Genuine product guarantee',
      'seo_title' => 'Genuine Product Guarantee: Sealed Pokémon & One Piece TCG',
      'seo_desc' => '{brand} only sells genuine product in its original factory seal. Where our stock comes from, the checks every order gets, and what we do if something is wrong.',
      'body' => '{brand} sells only genuine product, still in the manufacturer\'s seal. We never sell anything resealed, repacked or reprinted. Below is what that promise covers, how we check it and how we put things right.

## Sealed means untouched

A product in its factory seal is just as the manufacturer packed it. The original shrink wrap or seal hasn\'t been broken, and nothing inside has been opened, weighed, searched or swapped. Booster boxes, Elite Trainer Boxes and collections all keep their own wrap, and sealed cases stay in the original carton.

## Where the stock comes from

We buy sealed Pokémon TCG and One Piece Card Game product through established distribution in Japan and, for English-language releases, through their official channels. We never buy from unknown private sellers or unsealed lots. Japanese product comes in its Japanese retail packaging, and English product is the official English release; every listing names which one you\'re buying.

## Checks before anything ships

- **The seal:** the wrap and seals are whole, tight and match the manufacturer\'s own wrapping.
- **The product:** it is exactly the set, language and version on your order, down to the box art where a set comes in more than one design.
- **The packing:** each order is padded, boxed and tracked, so it reaches you in the state it left us.

Sealed product ships in cardboard, so outer boxes can pick up light shelf wear. If you want collector-grade boxes for display or grading, say so in the order notes and we\'ll choose the best copies we hold.

## When something isn\'t right

If an item arrives damaged, short, wrong or not as described, email [{email}](mailto:{email}) within 7 days of delivery with your order reference and photos. We replace, credit or refund it under our [returns policy](page:returns). If a product isn\'t genuine, there\'s nothing to debate: we refund it in full, including shipping.

## Check for yourself

Two of our guides show you how: [spotting a resealed booster box or ETB](guide:how-to-spot-resealed-pokemon-products) and [telling if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).

## Independent

{company} is an independent business, with no affiliation with, endorsement from or licence from The Pokémon Company, Nintendo, Creatures Inc., GAME FREAK Inc. or Bandai.',
    ),
    5 => 
    array (
      'slug' => 'delivery-guarantee',
      'title' => 'Delivery guarantee',
      'seo_title' => 'Delivery Guarantee: Replacement or Full Refund, Your Choice',
      'seo_desc' => 'When a {brand} parcel is lost, damaged, short or wrong, choose a free replacement or a full refund including shipping. What\'s covered and how to claim.',
      'body' => 'From the moment your {brand} order leaves Japan until it reaches you, it\'s covered. If something goes wrong in transit, there\'s no carrier dispute or insurance claim for you to chase: **you pick a replacement package or a full refund, and we handle everything else.**

## Covered problems

- **Lost parcels:** tracking stops updating, or the carrier confirms the parcel is lost.
- **Transit damage:** the parcel turns up crushed, torn or wet, and the products inside are damaged.
- **Missing items:** something listed on your order confirmation isn\'t in the box.
- **Wrong items:** you received a different product, language or quantity from what you ordered.
- **Not genuine or not sealed:** anything that isn\'t exactly as the manufacturer packed it. See our [authenticity guarantee](page:authenticity).
- **Shown as delivered but not received**, after the checks listed below.

## You pick the remedy

- **Replacement package:** we resend the lost, damaged, missing or wrong items from Japan at our expense, tracked, with the same delivery option. It ships within {hold_hours} hours of approval.
- **Full refund:** we refund the affected items plus the shipping you paid on them, or the entire order if the parcel was lost, within 5 working days of approval, by the method you paid with.

If an item has sold out and can\'t be resent, it\'s refunded in full. A replacement never costs you shipping, and you only send damaged goods back if we ask; when we do, we cover the return.

## Making a claim

1. **Email [{email}](mailto:{email})** and include your order reference.
2. **Describe the problem** and list the affected items.
3. **Send photos** for damaged, short or wrong items: every side of the outer box with its label, the packing material and the items themselves. Keep it all until we\'ve settled the claim.
4. **We answer within {reply_hours} hours**, confirming the claim or asking for anything we still need.
5. **You choose** replacement or refund, and we send it.

## Deadlines

- **Damaged, short or wrong items:** report them within **7 days of delivery**.
- **Lost parcels:** contact us if the parcel still hasn\'t arrived 10 working days after the latest delivery estimate, or if tracking has been still for 7 working days. We start a trace with the carrier that day. If it\'s still missing 10 working days later, we treat it as lost and you choose replacement or refund, without waiting for the carrier to close its own claim.
- **Delivered but not received:** check with neighbours and with your building\'s reception or mailroom first, and look on the tracking page for a delivery photo or signature. Then contact us within 14 days of the delivery scan and we open a claim with the carrier.

## Not covered

- An address that was wrong or incomplete at checkout, or a parcel left uncollected. See [returned to sender](page:shipping#returned-to-sender).
- Parcels returned or held because import duty or tax went unpaid on delivery.
- Light shelf wear on sealed boxes, like a small dent, scuff or crease in the wrap from factory and distributor handling. Unsure? Send photos and ask us.
- The contents of sealed packs and boxes, since pull rates are random.
- Delay alone, when the parcel arrives complete and undamaged. Delivery times are estimates; see [delivery times and delays](page:shipping#delivery-times-and-delays).
- Changing your mind, which our [returns policy](page:returns) covers.

## Import charges on replacements

Replacements travel with paperwork showing they replace goods you\'ve already paid for. If customs charges import duty or tax on one anyway, send us the carrier\'s receipt and we refund those charges as well.

## Questions

### Must I take a replacement?

No, the choice is yours: a replacement package or a full refund. You can also mix them, such as a refund on one item and a replacement for another; just tell us.

### Who covers shipping on a replacement?

We do, always. A replacement costs you nothing.

### When does the refund arrive?

Within 5 working days of approving your claim, by the method you paid with. Your bank, card or wallet may need a few more days to show it.

### Should I return the damaged product?

Normally no, photos are enough. If the carrier wants to inspect it for its claim, we let you know and pay for the return.

### What if only some of my order is damaged?

Each affected item is covered. You choose a replacement or refund for those items, and the rest of your order is unaffected.

### Is my order insured?

That\'s our concern, not yours: this guarantee is ours whether or not the carrier pays us, and we make it right for you.',
    ),
    6 => 
    array (
      'slug' => 'how-we-price',
      'title' => 'How our pricing works',
      'seo_title' => 'How {brand} Prices Work: Bulk Tiers, Cases & Base Prices',
      'seo_desc' => 'How {brand} wholesale prices are set: bulk tiers from 4+, 6+, 10+ and 24+, cheaper sealed cases, in-print versus out-of-print pricing, currency and shipping.',
      'body' => 'Every {brand} price is a wholesale price, and the more you buy the lower it goes, automatically. You don\'t open an account or wait for approval. Here is how we arrive at our prices.

## Bulk tiers on each product

The bulk tiers sit on every product page. Choose your quantity and the lower price applies immediately, in the cart and at checkout.

- **Most sealed product** (Elite Trainer Boxes, booster boxes, bundles, collections): cheaper at **4+, 6+, 10+ and 24+**, up to 15% off.
- **Packs and blisters:** cheaper at **10+, 36+ and 100+**.
- **Higher-value items** (roughly $300 and up): cheaper at **2+, 4+ and 6+**.
- **Products sold in multiples** (most Japanese booster boxes come in sixes): tiers follow the multiple, and the quantity box moves in steps of it.

## Sealed cases

Per box, a factory-sealed case always costs less than the same number of loose boxes, and it costs less again at 2, 4 and 6 cases. Case listings show the price per box, ETB or collection. See [sealed cases](page:cases).

## Setting the base price

- **In-print products** sit below their US retail price, leaving room for a shop that buys from us to sell at a fair price.
- **Out-of-print and Japanese products** have no set retail price, so we price them below current market value and revisit that as the market changes.
- **Preorders** follow the same rules, starting from the announced US retail price where one exists. See [preorders](page:preorders).

## Currency, shipping and bigger orders

Prices are fixed in US dollars, and other currencies are shown at our current rates as a guide. Checkout works out shipping by weight, and Standard delivery is free on orders over {free_ship}. For mixed pallets, standing orders or quantities past the top tier, [ask for a quote](page:quote).',
    ),
    7 => 
    array (
      'slug' => 'preorders',
      'title' => 'Preorders',
      'seo_title' => 'Preorder Pokémon & One Piece Cards: How It Works',
      'seo_desc' => 'Preordering at {brand}: reserve new releases at bulk prices, pay only once stock is allocated, follow date changes, and get it shipped from Japan on release.',
      'body' => 'A preorder reserves an upcoming Pokémon TCG or One Piece Card Game release for you before launch, at bulk prices. Each preorder listing shows the release date we\'re planning around. See [all preorders](page:preorder-list).

## Step by step

1. **Check out as normal.** Put preorder items in your cart, alongside in-stock products if you want, and place the order. Nothing is charged yet.
2. **Your quantity is held.** The order confirmation shows everything you\'ve preordered.
3. **You\'re invoiced at allocation.** When the publisher confirms how much stock we\'ll get, usually just before release, we send payment details for your preorder items.
4. **It ships at release.** Paid preorders leave Japan, tracked, as soon as the stock arrives with us.

## Dates can change

The Pokémon Company and Bandai set release dates, and they do move them. When a date has been reported but not confirmed, the listing tells you. If the date changes, your preorder follows it and we let you know.

## Allocations

New sets are often allocated, meaning publishers ship less than the market asks for. We fill preorders in the order they arrive. If we can\'t supply your full quantity, we tell you before invoicing, and you only pay for what we can deliver.

## Changes and cancellations

Until a preorder is invoiced you can change or cancel it at no cost: email [{email}](mailto:{email}) with your order reference. After payment, a preorder falls under our [returns policy](page:returns).

## Japanese and English sets

Japanese sets tend to come out months ahead of their English versions, often under different names. Both appear in our guide to [Pokémon TCG release dates 2027](guide:pokemon-tcg-release-dates-2027).',
    ),
    8 => 
    array (
      'slug' => 'editorial-policy',
      'title' => 'Editorial standards',
      'seo_title' => 'Editorial Standards: How {brand} Writes Its Card Guides',
      'seo_desc' => 'How the {brand} team researches and updates its Pokémon TCG and One Piece guides, the sources behind our facts and prices, and how to send us a correction.',
      'body' => 'The {brand} team writes our buyer guides: the people who buy, check and ship sealed Pokémon TCG and One Piece Card Game product every working day. Here is how we put them together.

## Our sources

- **Products, contents and release dates** come from official announcements and product pages by The Pokémon Company, Pokémon Center and Bandai. When something is reported but not yet confirmed, we label it that way.
- **Prices and values** come from public market data, such as recent sales and listings on major marketplaces and price trackers, checked on the date the guide shows. Collectible prices change fast, so read any figure as a guide rather than a quote.
- **Card and set details** come from the cards and products themselves, which pass through our hands every day.

## Keeping guides current

Each guide carries its last-updated date. We revisit guides when a new set is announced, when prices shift noticeably, and when a reader points out a change.

## Reporting an error

If something looks wrong, email [{email}](mailto:{email}) with the page and the problem. Every report is checked, and confirmed errors are fixed quickly.

## Independence

We sell many of the products our guides cover, and the guides link to them. That doesn\'t change what we say: when something isn\'t good value, the guide tells you. {company} is independent, with no affiliation with, endorsement from or licence from The Pokémon Company, Nintendo, Creatures Inc., GAME FREAK Inc. or Bandai, and no publisher or other seller pays for or checks our guides.',
    ),
  ),
  'faqs' => 
  array (
    0 => 
    array (
      0 => 'Is an Elite Trainer Box English or Japanese?',
      1 => 'Always English. The Elite Trainer Box is an English-language product line, so every ETB on {brand} is the English edition. Booster boxes, collections and singles come in both languages, and every listing names its language in the title.',
    ),
    1 => 
    array (
      0 => 'What countries can you deliver to?',
      1 => 'All of them. Orders go out from Japan to any country, tracked. Rates and the full country list are on our Shipping & customs page, and checkout shows your exact shipping cost before you pay. If your country isn\'t listed, email {email} for a quote.',
    ),
    2 => 
    array (
      0 => 'How long will my order take to arrive?',
      1 => 'Your order leaves Japan within {hold_hours} hours of payment. From there, {standard} takes {standard_days} and {express} takes {express_days}, tracked all the way to your door.',
    ),
    3 => 
    array (
      0 => 'Where can I follow my parcel?',
      1 => 'Your tracking number is emailed the moment the order ships. You can also look up the order whenever you like on the Track an order page, using your order reference and email address.',
    ),
    4 => 
    array (
      0 => 'Can I order Japanese Pokémon cards to the United States?',
      1 => 'Yes, every order ships tracked from Japan to the US. At checkout pick {standard} by Japan Post EMS (normally 4–8 working days) or {express} by DHL or FedEx (normally 2–5 working days). Shipping is priced on the weight of the order.',
    ),
    5 => 
    array (
      0 => 'Can I buy bulk Pokémon cards without a business account?',
      1 => 'Yes. Anyone can order at the listed bulk prices: no account, no reseller certificate, no approval. Add your business name at checkout if you want it on the invoice.',
    ),
    6 => 
    array (
      0 => 'Do you sell Pokémon booster box cases?',
      1 => 'Yes. Where a factory case is available it is listed on its own (6 booster boxes or 10 Elite Trainer Boxes, for example), and it costs less per box than buying the same number loose.',
    ),
    7 => 
    array (
      0 => 'Must I open a wholesale account to see prices?',
      1 => 'No. The minimum order quantity, case multiple and every quantity-break price are public on each product, so you can cost a whole order without contacting anyone. There\'s no form to fill in and no approval to wait for.',
    ),
    8 => 
    array (
      0 => 'Who are your customers?',
      1 => 'Local card shops, online stores, tournament organizers and independent distributors, plus collectors who buy by the box. The wholesale terms are on every listing, and you don\'t need to register.',
    ),
    9 => 
    array (
      0 => 'Is international shipping available?',
      1 => 'Yes, to anywhere in the world. Each order leaves Japan tracked, by Standard or Express delivery, priced by weight and shown at checkout.',
    ),
    10 => 
    array (
      0 => 'How much do I have to order?',
      1 => 'It depends on the product: each listing shows its own minimum. Sealed product comes in case quantities, normally multiples of four or six, while single cards start from one.',
    ),
    11 => 
    array (
      0 => 'Are Japanese and English Pokémon cards the same size?',
      1 => 'Yes. Both measure 63 × 88 mm (roughly 2.5 × 3.5 inches), so standard sleeves, toploaders and binders fit either.',
    ),
    12 => 
    array (
      0 => 'What payment options are there?',
      1 => 'Pick one at checkout; which methods you see depends on your country. Some are paid on the next page right after ordering. For the rest, we email payment details with your invoice within {reply_hours} hours. Our payment methods page lists what\'s currently offered.',
    ),
    13 => 
    array (
      0 => 'Is shipping ever free?',
      1 => 'Yes. When the goods total is over {free_ship}, Standard delivery is free to every country we ship to, and checkout applies it automatically. If you pick Express, you pay only the difference.',
    ),
    14 => 
    array (
      0 => 'How long is stock held for me?',
      1 => 'The moment you order, your stock is reserved for {hold_hours} hours. Once your payment arrives it\'s yours, and it ships within {hold_hours} hours. If payment doesn\'t arrive in that time, the stock is released for sale again.',
    ),
    15 => 
    array (
      0 => 'Is there import duty on orders to the USA?',
      1 => 'Yes. US duty on Japanese-made products is 12.5% of the declared value, with no duty-free allowance. With {standard} (Japan Post EMS) and goods up to US$2,500, we prepay the duty and add it to your order, so nothing is due on delivery. With {express}, the carrier collects the duty plus its own fee when it delivers. You see the amount at checkout before ordering.',
    ),
    16 => 
    array (
      0 => 'Can I reserve a set before it comes out?',
      1 => 'Yes. Preorder at the listed bulk prices to lock in stock ahead of release. Preorders are invoiced when the stock reaches us, not at the time you order.',
    ),
    17 => 
    array (
      0 => 'Are the cards you sell genuine?',
      1 => 'Yes. All our stock comes through Japanese distribution and arrives in its original, unbroken factory shrink wrap. We never sell resealed, reprinted or counterfeit product.',
    ),
    18 => 
    array (
      0 => 'What happens if my order is damaged or incomplete?',
      1 => 'Email us within 7 days of delivery with your order reference and photos. For any damaged, missing or wrong item you decide: a replacement or a full refund including shipping. The delivery guarantee page explains it in full.',
    ),
  ),
);
