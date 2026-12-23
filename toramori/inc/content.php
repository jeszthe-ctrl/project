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
    'strip_text' => 'Ships tracked from Japan in 48 hours · No proxy, no lottery · Bulk prices on every listing',
    'hero_title' => 'Pokémon & One Piece cards for sale, shipped from Japan.',
    'hero_lede' => 'Japanese and English Pokémon cards and One Piece cards from our own stock in Japan: booster boxes, Elite Trainer Boxes, rare singles and PSA slabs. No proxy fees, no Pokémon Center lottery, the import duty shown before you pay, and tracking all the way to your door.',
    'footer_blurb' => 'Toramori (トラモリ) is an independent card shop in Japan. Tora means tiger and mori means to guard: we look after your order from our shelf to your door.',
    'home_seo_title' => 'Japanese Pokémon & One Piece Cards for Sale',
    'home_seo_desc' => 'Pokémon and One Piece cards for sale from Japan, Japanese and English: booster boxes, ETBs, rare singles and PSA slabs. No proxy, duty shown at checkout.',
    'home_intro' => '## Buy Pokémon and One Piece cards online, straight from Japan

{brand} is a card shop in Japan that ships worldwide. We stock Japanese and English Pokémon cards and the One Piece Card Game: sealed booster boxes, Elite Trainer Boxes, single cards and PSA graded slabs. You buy from our own stock at the price on the page. No proxy service, no Pokémon Center lottery, no Japanese address.

Everyone pays the same prices, whether you want one card or a case of boxes. Add more of the same item and the unit price drops in your cart, with no code and no account.

### Japanese Pokémon booster boxes

Japanese sets come out months before their English versions, and collectors love them for their print quality and crisp card stock. Start with our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes): the newest [Mega Evolution](set:mega-evolution) sets, [30th Celebration](set:30th-celebration) and fan favourites like [Eevee Heroes](set:eevee-heroes-s6a). New to Japanese cards? Our guide to [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards) explains the differences.

### English Pokémon, factory sealed

[Elite Trainer Boxes](category:etb), their [Pokémon Center editions](cards:pokemon-center-elite-trainer-boxes), [36-pack booster boxes](cards:english-pokemon-booster-boxes) and [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections), from [Flowing Fists](set:flowing-fists) preorders back to [Evolving Skies](set:evolving-skies).

### Single cards and PSA slabs

Thousands of [single cards](category:singles), each listed by set, number, rarity and finish, so you get the exact print you want, from chase cards to the last commons you need to finish a set. [PSA graded cards](cards:psa-graded-pokemon-cards) ship in their original slabs with a certification number you can check. Not sure what a symbol means? See [Pokémon card rarities](guide:pokemon-card-rarities).

### One Piece Card Game

[One Piece booster boxes](cards:one-piece-booster-boxes) from OP-01 Romance Dawn to the newest set, Extra and Premium Boosters, and [starter decks](cards:one-piece-starter-decks) for new players and event tables.

## What happens when you order

Your cart shows the bulk price as you add items. Checkout shows shipping and an estimate of import duty for your country before you pay, so there are no surprises at the door. We hold your stock while you pay, then pack it and send it tracked from Japan. [Preorders](page:preorders) are only invoiced once your stock is confirmed. Every parcel is covered by our [delivery guarantee](page:delivery-guarantee), and everything we sell is [genuine and factory sealed](page:authenticity).',
    'shipping_policy' => 'Every {brand} order leaves Japan tracked. This page explains, in plain words, how we ship, what it costs, how long it takes and how customs works. The shipping price at checkout is the one that applies to your order.

## Rates

{rates}

## Free shipping

When the goods in your order come to more than **{free_ship}**, {standard} delivery is free to every country we ship to. There is no code: checkout applies it. Want it faster? Choose {express} and pay only the difference between the two.

The threshold counts the goods in US dollars after bulk prices, before shipping. Import duty and taxes do not count towards it.

## From order to doorstep

1. **You order** and receive an email with your order reference straight away.
2. **You pay**, either on the next page or with the invoice we email within {reply_hours} hours, depending on the method.
3. **Payment clears** and the stock is yours.
4. **We pack and ship** from Japan within {hold_hours} hours.
5. **Your tracking number arrives** by email as soon as the label exists.
6. **The parcel arrives.** Check it promptly (see below).

Delivery times count from dispatch, not from the day you order.

## Tracking

Every parcel is tracked. A new tracking number can take 24–48 hours to show its first scan. The usual steps are: label created, accepted in Japan, export customs, in transit, import customs, out for delivery, delivered. If nothing changes for 5 working days, email us and we will chase the carrier.

## Delivery times and delays

Delivery times are estimates in working days from dispatch. They can run longer when:

- customs in your country inspects the parcel
- there is a public holiday in Japan (New Year, Golden Week in early May, Obon in mid-August) or in your country
- weather or a natural disaster disrupts flights and roads
- carriers are busy, for example before Christmas
- the address is remote, incomplete or hard to reach

Need stock for a launch, an event or a stream? Choose {express} and leave a few days’ margin.

## Customs, duty and taxes

Your order comes from Japan, so it clears customs in your country. Our prices and shipping **do not include** import duty, VAT or GST, sales tax or carrier clearance fees; the buyer pays these, usually to the carrier on delivery.

**Checkout shows an estimate.** Choose your country and the order summary shows the duty and VAT or GST to expect, with a link to that country’s customs page. Every country’s rules, with a worked example, are under [customs by country](page:shipping#customs-by-country).

**US orders by {standard}:** for goods up to US$2,500 we pay the US duty before dispatch and add it to your order, so nothing is due on delivery. By {express}, or above US$2,500, the carrier collects the duty in the normal way.

Every parcel is declared truthfully, with its real contents and value. We cannot mark orders as gifts or declare a lower value.

If import charges are refused, the parcel comes back to Japan: see [returned to sender](page:shipping#returned-to-sender).

## Your address

Before you order, check the name, street, apartment or suite, city, state or region, postcode and phone number. Carriers use the phone number for customs questions and delivery arrangements. To change the address, email us with your order reference before the parcel is handed to the carrier; after that, it usually cannot be redirected.

## Packing

- **Sealed product** stays in its factory shrink wrap, boxed with padding so it cannot move.
- **Cases** travel in the original distributor carton, inside an outer box when the size allows.
- **Single cards** are sleeved, toploaded and sealed against moisture in a rigid mailer or box.
- **Graded slabs** are wrapped and boxed against knocks.

## If something goes wrong

### Check your parcel when it arrives

Open it promptly and check the outer box for crushing, tears or water, the item count against your order confirmation, the shrink wrap on sealed product, and the condition of singles and slab labels. If something is wrong, **keep everything**: the box with its label, the packing and the items, and take photos before you throw anything away. For high-value orders, film the unboxing.

### Damaged, missing or wrong items

Email [{email}](mailto:{email}) within **7 days of delivery** with your order reference and photos. Our [delivery guarantee](page:delivery-guarantee) applies: you choose a replacement or a full refund for the affected items, shipping included. Keep a wrong item unopened.

Light shelf wear on sealed boxes, such as a small dent or a crease in the wrap from factory and distributor handling, is normal and does not count as transit damage. Unsure? Send photos and ask.

### Lost parcels

If your parcel has not arrived 10 working days after the latest estimate, or tracking has not moved for 7 working days, email us and we will open a trace. A confirmed loss is covered by the [delivery guarantee](page:delivery-guarantee): a replacement or a full refund, shipping included.

### Shown as delivered but not received

Look around your property, ask neighbours and your building’s mailroom, and check the tracking page for a photo or signature. Still nothing after 48 hours? Email us and we will open a claim with the carrier.

### Returned to sender

A parcel comes back to us if the address is wrong or incomplete, delivery fails, it is not collected or import charges are refused. We will contact you: we can resend it once the new shipping is paid, or refund the order minus shipping both ways and any charges billed to us.

## Returns

Trading cards are collectibles, valued on their condition and on certainty about what is inside, so:

- **Contact us within 7 days of delivery, before sending anything back.** Returns we have not agreed cannot be accepted.
- **Sealed product** can come back only unopened, in its original shrink wrap and in the condition it arrived.
- **Opened boxes, packs, cases or tins** cannot be returned, because their contents can no longer be checked.
- **Singles and graded slabs** must come back in the same holder or slab and condition; we check slab certification numbers.
- **Change-of-mind returns** are at our discretion. If we agree, you pay the return shipping and any import charges, and we refund the goods once they are back and checked.
- **Our mistakes cost you nothing:** damaged, wrong and missing items never mean return shipping for you.

## Refunds

Approved refunds are sent within 5 working days, by the method you paid with where possible:

- **Bitcoin and other crypto:** to a wallet address you confirm by email, for the US-dollar value of the refunded items on the refund date, minus network fees.
- **Other methods:** through the same method where it allows refunds, otherwise by bank transfer.

Your bank, card or wallet may take a few more days to show it. Shipping is refunded when the fault was ours.

## Cancellations and preorders

You can cancel at no charge any time before dispatch: email us with your order reference. After dispatch, the returns rules above apply.

Preorders are invoiced when stock is allocated and ship on or soon after release. Release dates can move. A preorder we cannot fill is refunded in full. See [preorders](page:preorders).

## Authenticity

Everything we sell is genuine, bought through Japanese distribution and sent exactly as it left the factory. If you ever doubt an item, keep it as it arrived and email us photos: we will look into it straight away and put it right. See our [authenticity guarantee](page:authenticity).

## Questions

### Do you ship Pokémon cards to the USA?

Yes, tracked from Japan: {standard} takes {standard_days} and {express} takes {express_days}.

### Is shipping free?

Yes, on goods over {free_ship}: {standard} is free everywhere we ship, and {express} costs only the difference.

### How much is shipping?

It depends on the weight of your order and where it is going. Checkout shows the exact price before you order.

### Where is my tracking number?

In the email we send when your order ships. A new number can take 24–48 hours to show its first scan.

### Will I pay import duty?

Usually yes; checkout estimates it for your country. US orders by {standard} with goods up to US$2,500 are the exception: we prepay the duty and add it to your order.

### Can I return an opened booster box?

No. Opened boxes, packs and cases cannot come back because their contents can no longer be checked.

## Contact

Email [{email}](mailto:{email}) with your order reference, your tracking number if you have one, what went wrong and photos where useful. We reply within {reply_hours} hours.

{company} · {address}',
  ),
  'faqs' => 
  array (
    0 => 
    array (
      0 => 'Do I need an account to order?',
      1 => 'No. You can see every price, minimum and bulk break without signing up, and you check out with just a delivery address and an email. Collectors and card shops order through the same pages.',
    ),
    1 => 
    array (
      0 => 'Are your cards genuine?',
      1 => 'Yes. Sealed product comes through Japanese distribution and ships in its untouched factory shrink wrap. Resealed, reprinted or fake product never enters our stock. Graded slabs carry a certification number you can look up yourself.',
    ),
    2 => 
    array (
      0 => 'Why does a Japanese booster box have fewer packs than an English one?',
      1 => 'Japanese main-set boxes hold 30 packs of 5 cards, English boxes 36 packs of 10. Special Japanese sets use smaller boxes, often 20 packs of 7 cards. Japanese boxes cost less, come out months earlier and are loved for their print quality.',
    ),
    3 => 
    array (
      0 => 'Do I need a proxy service to buy Japanese Pokémon cards?',
      1 => 'No. {brand} is a shop in Japan, so you buy straight from our stock and we ship to you. There is no proxy fee, no Japanese address, no Pokémon Center lottery and no second shipping leg through a forwarding warehouse.',
    ),
    4 => 
    array (
      0 => 'Do you sell Japanese or English Pokémon cards?',
      1 => 'Both. Every listing names its language in the title and the details. Elite Trainer Boxes only exist in English; most booster boxes and singles come in both languages, and the two versions are listed separately.',
    ),
    5 => 
    array (
      0 => 'Which countries do you ship to?',
      1 => 'Every country we can reach by post or courier. Orders leave Japan tracked, and checkout shows the exact shipping cost for your address before you pay. If your country is missing from the list, email {email} and we will quote it.',
    ),
    6 => 
    array (
      0 => 'How long does delivery take?',
      1 => 'We ship within {hold_hours} hours of payment. After that, {standard} takes {standard_days} and {express} takes {express_days}, tracked door to door. Customs checks and public holidays can add a few days.',
    ),
    7 => 
    array (
      0 => 'What does shipping cost?',
      1 => 'It depends on the packed weight and where it is going. Checkout works it out for your order before you pay, and {standard} delivery is free once the goods come to more than {free_ship}.',
    ),
    8 => 
    array (
      0 => 'Will I pay import duty or VAT?',
      1 => 'Usually, yes: our prices do not include import charges. Checkout shows an estimate for your country. For US orders sent by {standard} with goods up to US$2,500, we prepay the duty and add it to the order, so nothing is due when the parcel arrives.',
    ),
    9 => 
    array (
      0 => 'How do bulk prices work?',
      1 => 'Each listing shows its price ladder, for example cheaper at 4, 6, 10 and 24 units. Change the quantity and the unit price changes with it, in the cart and on the invoice. There is no code to enter.',
    ),
    10 => 
    array (
      0 => 'Is there a minimum order?',
      1 => 'Each product sets its own minimum. Single cards and most accessories start at one; sealed boxes usually start at the quantity they are packed in, often 4 or 6. The quantity box only lets you pick amounts that ship cleanly.',
    ),
    11 => 
    array (
      0 => 'How can I pay?',
      1 => 'Choose at checkout from the methods offered for your country. Some are paid straight away on the next page; for the rest we email an invoice with payment details within {reply_hours} hours. Our payment page lists every option.',
    ),
    12 => 
    array (
      0 => 'How long is my stock held?',
      1 => 'From the moment you order, the stock is reserved in your name for {hold_hours} hours while you pay. If payment does not arrive in that time, it goes back on sale.',
    ),
    13 => 
    array (
      0 => 'Can I preorder new sets?',
      1 => 'Yes. Coming sets are marked Preorder. You lock in the quantity and price now, we invoice once stock is allocated to you, and the order ships as soon as it reaches us.',
    ),
    14 => 
    array (
      0 => 'Where is my order?',
      1 => 'The tracking number is emailed the moment your label is created. You can also look up your order at any time on the Track an order page with your order reference and email address.',
    ),
    15 => 
    array (
      0 => 'What if my parcel arrives damaged or something is missing?',
      1 => 'Email us within 7 days of delivery with your order reference and photos. For each damaged, missing or wrong item you choose a replacement or a full refund, shipping included. Our delivery guarantee page explains it in full.',
    ),
    16 => 
    array (
      0 => 'Can I return an item I no longer want?',
      1 => 'Unopened sealed product can come back if you ask within 7 days of delivery and we agree. Opened boxes and packs cannot be returned, because their contents can no longer be checked.',
    ),
    17 => 
    array (
      0 => 'Can I cancel an order?',
      1 => 'Yes, free of charge at any time before it ships. Email {email} with your order reference.',
    ),
    18 => 
    array (
      0 => 'Do Japanese and English cards fit the same sleeves?',
      1 => 'Yes. Both are 63 × 88 mm, about 2.5 × 3.5 inches, so standard sleeves, toploaders and binders fit either.',
    ),
  ),
  'categories' => 
  array (
    'boxes' => 
    array (
      'label' => 'Booster Boxes',
      'slug' => 'booster-boxes',
      'blurb' => 'Japanese and English booster boxes, bundles, loose packs and factory cases.',
      'h1' => 'Pokémon booster boxes from Japan, Japanese and English',
      'seo_title' => 'Pokémon Booster Boxes for Sale: Japanese & English, Shipped from Japan',
      'seo_desc' => 'Buy sealed Pokémon booster boxes: Japanese 30-pack boxes, English 36-pack displays, bundles and factory cases. Cheaper per box when you buy more.',
      'intro' => '## What a booster box is

A booster box is a sealed display of one set’s packs, and it is the cheapest way to open a set: per pack, it always beats buying loose. The box size depends on the language.

- **Japanese main sets:** 30 packs of 5 cards.
- **Japanese special and high-class sets:** fewer, bigger packs. [151](set:151) has 20 packs of 7, and [VSTAR Universe](set:vstar-universe-s12a) 10 packs of 10.
- **English sets:** 36 packs of 10 cards, also sold by the factory case of 6 boxes.

## Japanese booster boxes

Japan prints every set first, so the newest [Mega Evolution](set:mega-evolution) boxes reach our shelf well before their English versions. We also keep [Scarlet & Violet](set:scarlet-violet) and [Sword & Shield](set:sword-shield-japanese) boxes that are no longer printed. See them all in [Japanese Pokémon booster boxes](cards:japanese-pokemon-booster-boxes), and read [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards) if you are new to them.

## English booster boxes and bundles

The English shelf runs from the current [Mega Evolution](set:mega-evolution-english) sets back through [Scarlet & Violet](set:scarlet-violet-english): browse [English booster boxes](cards:english-pokemon-booster-boxes). Special sets such as [Prismatic Evolutions](set:prismatic-evolutions) never had an English booster box, so the 6-pack [booster bundle](cards:pokemon-booster-bundles) takes its place.

## Questions

### Which is better value, a booster box or loose packs?

The box. Per pack it costs less, and a sealed box rules out packs that have been weighed or searched. Our guide to the [best Pokémon packs to buy](guide:best-pokemon-packs-to-buy) compares the options.

### Can I buy a whole case?

Yes. Factory cases are listed next to their boxes, and they cost less per box than the same number bought loose. Need several? [Ask for a quote](page:quote).

### Do booster boxes ship in their shrink wrap?

Always. Each box leaves Japan in its original factory seal, padded so it cannot shift in the parcel.',
    ),
    'etb' => 
    array (
      'label' => 'Elite Trainer Boxes',
      'slug' => 'elite-trainer-boxes',
      'blurb' => 'Elite Trainer Boxes and Pokémon Center editions, one box or a full case.',
      'h1' => 'Pokémon Elite Trainer Boxes and Pokémon Center ETBs',
      'seo_title' => 'Pokémon Elite Trainer Boxes & Pokémon Center ETBs for Sale',
      'seo_desc' => 'Sealed Pokémon Elite Trainer Boxes and Pokémon Center ETBs, from the newest Mega Evolution sets to 30th Celebration. One box or a case, shipped tracked.',
      'intro' => '## What comes in an Elite Trainer Box

An Elite Trainer Box (ETB) is a set’s booster packs plus everything a player needs to use them: 65 card sleeves, 45 Energy cards, damage-counter dice, a coin-flip die, condition markers, a player’s guide and a sturdy storage box with dividers. Most recent ETBs hold 9 packs. They sell all year as gifts, and they are the easiest way into a special set that has no booster box.

ETBs are an English-only product line, so every box here is English. Current sets include [Perfect Order](set:perfect-order), [Chaos Rising](set:chaos-rising), [Pitch Black](set:pitch-black) and [Ascended Heroes](set:ascended-heroes), with [30th Celebration](set:30th-celebration) and older sets such as [Evolving Skies](set:evolving-skies) alongside.

## Pokémon Center Elite Trainer Boxes

The Pokémon Center edition of each ETB is sold only through the official Pokémon Center. It adds packs (11 instead of 9 in most recent sets) and a promo card of its own, which makes it the version collectors keep sealed. Browse every [Pokémon Center ETB](cards:pokemon-center-elite-trainer-boxes).

## Questions

### Is there a Japanese Elite Trainer Box?

No. Japan has its own products instead, such as booster boxes and special decks. For Japanese cards, see [Japanese booster boxes](cards:japanese-pokemon-booster-boxes).

### Can I order ETBs in bulk?

Yes. The price per box falls at 4, 6, 10 and 24, and several sets also come in sealed cases of 10. The cart applies the right price automatically.

### How are ETBs packed for shipping?

In their factory shrink wrap, boxed with padding on every side. Cases travel in the original distributor carton.',
    ),
    'premium' => 
    array (
      'label' => 'Premium & Special Sets',
      'slug' => 'premium-special-sets',
      'blurb' => 'Ultra-Premium Collections, collection boxes, tins, blisters, decks and Build & Battle Boxes.',
      'h1' => 'Pokémon collections, Ultra-Premium Collections, tins and decks',
      'seo_title' => 'Pokémon Ultra-Premium Collections, Collection Boxes & Tins',
      'seo_desc' => 'Sealed Pokémon Ultra-Premium Collections, collection boxes, tins, blisters and Build & Battle Boxes. Genuine stock, shipped tracked from Japan.',
      'intro' => '## Boxes with more than packs

Not every Pokémon box is about the packs alone. These products pair booster packs with something extra: a foil promo card, a figure, a pin, a binder or a ready-to-play deck.

- **[Ultra-Premium Collections](cards:pokemon-ultra-premium-collections):** the biggest boxes, with many packs, several foil promos and premium pieces. Older UPCs like [Celebrations](set:celebrations) are now serious collectibles.
- **Collection boxes:** a few packs with a featured promo, such as the [30th Celebration Greninja ex Box](product:30th-celebration-greninja-ex-box).
- **[Tins and mini tins](cards:pokemon-tins):** packs and a promo in a tin that stacks well on a shelf.
- **[Build & Battle Boxes](cards:pokemon-build-and-battle-boxes):** the prerelease kit, with 4 packs, a 40-card deck and a promo.
- **[Packs and blisters](cards:pokemon-booster-packs-and-blisters):** loose packs and blister packs for the counter, the peg or an opening stream.
- **Decks:** ready-built decks such as [Starter Set ex](product:starter-set-ex-eevee-ex), the easiest way to learn the game. Our guide on [how to play Pokémon cards](guide:how-to-play-pokemon-cards) explains the rules.

## Questions

### Are these English or Japanese?

Mostly English. Each listing names its language, and Japanese products say so in the title.

### Do collection boxes keep their value sealed?

Many do, especially once a product goes out of print, but nothing is guaranteed. Our guide to [Pokémon card values](guide:pokemon-card-values) explains what drives prices.',
    ),
    'singles' => 
    array (
      'label' => 'Single Cards',
      'slug' => 'single-cards',
      'blurb' => 'Single cards and PSA graded slabs, listed by set, number and rarity.',
      'h1' => 'Pokémon single cards and graded slabs',
      'seo_title' => 'Pokémon Single Cards & PSA Graded Pokémon Cards for Sale',
      'seo_desc' => 'Buy the exact Pokémon card you want: Japanese and English singles by set, number and rarity, from commons to Special Illustration Rares, plus PSA slabs.',
      'intro' => '## Buy the card, not the pack

Opening packs is fun, but if you want one particular card, buying it as a single is cheaper and certain. Each listing names the set, the card number, the rarity and the finish (regular, reverse holo, Poké Ball or Master Ball pattern), so you get exactly the print you are after. Filter by set and rarity to finish a set, build a deck or hunt a chase card.

Ungraded singles are Near Mint and travel sleeved, in a toploader, inside a rigid mailer. [PSA graded cards](cards:psa-graded-pokemon-cards) ship in their original slab, with a certification number you can look up.

Popular searches: [Charizard](cards:charizard-pokemon-cards), [Pikachu](cards:pikachu-pokemon-cards), [Umbreon](cards:umbreon-pokemon-cards), [Gengar](cards:gengar-pokemon-cards) and [Mew](cards:mew-pokemon-cards). To read the rarity marks, see [Pokémon card rarities](guide:pokemon-card-rarities); to check a price, see [how to check Pokémon card prices](guide:pokemon-card-price-checker).',
    ),
    'accessories' => 
    array (
      'label' => 'Accessories',
      'slug' => 'accessories',
      'blurb' => 'Card sleeves, binders, deck boxes, playmats and storage.',
      'h1' => 'Pokémon card sleeves, binders and deck boxes',
      'seo_title' => 'Pokémon Card Binders, Sleeves & Deck Boxes',
      'seo_desc' => 'Pokémon card binders, 9-pocket binders, card sleeves and deck boxes that keep your cards mint. Buy one or stock up, shipped tracked from Japan.',
      'intro' => '## Keep cards in the condition they arrived in

A card stays Near Mint when it goes straight into a sleeve and then into a binder or deck box. Our accessories cover the basics: character sleeves such as [Ultra PRO Pikachu Deck Protectors](product:ultra-pro-pikachu-deck-protector-sleeves-65-ct), [9-pocket binders](product:pokemon-tcg-9-pocket-binder-mega-evolution-series), deck boxes and playmats.

Pokémon and One Piece cards are both standard size, 63 × 88 mm, so standard sleeves fit both; the [Pokémon card size guide](guide:pokemon-card-size) has every measurement. Shops can buy accessories in bulk, and the unit price falls as the quantity rises.',
    ),
    'onepiece' => 
    array (
      'label' => 'One Piece Card Game',
      'slug' => 'one-piece-card-game',
      'blurb' => 'One Piece Card Game booster boxes, extra and premium boosters and starter decks.',
      'h1' => 'One Piece Card Game booster boxes and starter decks',
      'seo_title' => 'One Piece Cards: Booster Boxes & Starter Decks, Japanese & English',
      'seo_desc' => 'Buy One Piece cards from Japan: One Piece Card Game booster boxes from OP-01 Romance Dawn to the newest set, Extra Boosters and starter decks.',
      'intro' => '## Bandai’s One Piece Card Game

The One Piece Card Game has become one of the biggest trading card games in Japan and abroad, and its booster boxes sell out quickly at release. Our shelf has the main sets from [OP-01 Romance Dawn](product:one-piece-op-01-romance-dawn-booster-box) onwards, the Extra Booster (EB) and Premium Booster (PRB) lines, and [starter decks](cards:one-piece-starter-decks) built around a single Leader. Most stock is the English edition; Japanese boxes and decks say Japanese in the title. Coming sets are open for preorder.

## Questions

### How many packs are in a One Piece booster box?

An English main-set box holds 24 packs of 12 cards; a Japanese main-set box holds 24 packs of 6. Extra and Premium Booster boxes differ, so check the listing.

### Which product should a new player start with?

A starter deck. Each one has a Leader, 50 cards and DON!! cards, ready to play out of the box.

### Can I buy One Piece boxes in bulk?

Yes. The box price falls at 4, 6, 10 and 24, and full cases are available on request: [ask for a quote](page:quote).',
    ),
  ),
  'series' => 
  array (
    'mega' => 
    array (
      'name' => 'Mega Evolution',
      'slug' => 'mega-evolution',
      'h1' => 'Japanese Mega Evolution sets: booster boxes and singles',
      'seo_title' => 'Japanese Mega Evolution Pokémon Sets: Boxes & Singles',
      'seo_desc' => 'Every Japanese Mega Evolution set: Mega Brave, Mega Symphonia, Inferno X, Mega Dream ex, Nihil Zero, Ninja Spinner, Abyss Eye, Storm Emeralda and preorders.',
      'intro' => 'Mega Pokémon came back to the Pokémon TCG in Japan in 2025, when [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia) opened the Mega Evolution series on the same day. Each set since has brought new Mega Pokémon ex: Mega Gengar ex in [Mega Dream ex](set:mega-dream-ex), Mega Darkrai ex in [Abyss Eye](set:abyss-eye), Mega Rayquaza ex in [Storm Emeralda](set:storm-emeralda).

Japan gets these sets months before the English versions. Below are all the Japanese Mega Evolution sets on our shelf, newest first, with booster boxes, cases and singles.',
    ),
    'sv' => 
    array (
      'name' => 'Scarlet & Violet',
      'slug' => 'scarlet-violet',
      'h1' => 'Japanese Scarlet & Violet sets: booster boxes and singles',
      'seo_title' => 'Japanese Scarlet & Violet Pokémon Sets: Boxes & Singles',
      'seo_desc' => 'Japanese Scarlet & Violet sets from 2023 to 2025: 151, Terastal Festival ex, Shiny Treasure ex, Glory of Team Rocket and more, sealed boxes and singles.',
      'intro' => 'Scarlet & Violet was the Japanese Pokémon TCG series from 2023 to 2025. It brought Tera Pokémon ex and Special Art Rares, and some of its sets, [151](set:151) and [Terastal Festival ex](set:terastal-festival-ex) above all, are among the most collected Japanese sets ever printed.

The series is finished, so sealed boxes only get harder to find. Here are the Scarlet & Violet sets we still carry, from [Scarlet ex](set:scarlet-ex-sv1s) to [Glory of Team Rocket](set:glory-of-team-rocket).',
    ),
    'mega-en' => 
    array (
      'name' => 'Mega Evolution (English)',
      'slug' => 'mega-evolution-english',
      'h1' => 'English Mega Evolution sets: ETBs, booster boxes and bundles',
      'seo_title' => 'English Mega Evolution Pokémon Sets: ETBs, Boxes & Bundles',
      'seo_desc' => 'English Mega Evolution sets: Mega Evolution, Phantasmal Flames, Ascended Heroes, Perfect Order, Chaos Rising, Pitch Black and Flowing Fists preorders.',
      'intro' => 'The English Mega Evolution series started in 2025 and brought Mega Pokémon ex back to the game. For each set we carry the formats people actually buy: Elite Trainer Boxes and their Pokémon Center editions, 36-pack booster boxes, bundles, Build & Battle Boxes and blisters, with the price falling at every bulk tier.',
    ),
    'sv-en' => 
    array (
      'name' => 'Scarlet & Violet (English)',
      'slug' => 'scarlet-violet-english',
      'h1' => 'English Scarlet & Violet sets: ETBs, booster boxes and singles',
      'seo_title' => 'English Scarlet & Violet Pokémon Sets: ETBs, Boxes & Singles',
      'seo_desc' => 'English Scarlet & Violet sets from the base set to Black Bolt and White Flare: 151, Prismatic Evolutions, Surging Sparks and more, sealed and as singles.',
      'intro' => 'Scarlet & Violet ran in English from 2023 to 2025 and produced some of the best-selling Pokémon sets ever, from [151](set:scarlet-violet-151) to [Prismatic Evolutions](set:prismatic-evolutions). We carry its sealed Elite Trainer Boxes, booster boxes, bundles and collections, and single cards set by set.',
    ),
    'swsh-en' => 
    array (
      'name' => 'Sword & Shield (English)',
      'slug' => 'sword-shield-english',
      'h1' => 'English Sword & Shield sets: sealed product and singles',
      'seo_title' => 'English Sword & Shield Pokémon Sets: Sealed & Singles',
      'seo_desc' => 'English Sword & Shield Pokémon sets from 2020 to 2023: Evolving Skies, Crown Zenith, Celebrations, Brilliant Stars and more, sealed product and singles.',
      'intro' => 'Sword & Shield was the English Pokémon TCG series from 2020 to 2023, the era of Pokémon V, VMAX and VSTAR and of the alternate arts collectors still chase. Its sealed product is out of print, which is why boxes from [Evolving Skies](set:evolving-skies), [Crown Zenith](set:crown-zenith) and [Celebrations](set:celebrations) are held sealed. Single cards are listed set by set.',
    ),
    'exstar' => 
    array (
      'name' => 'ex★ (Japanese)',
      'slug' => 'ex-star-japanese',
      'h1' => 'Japanese ex★ sets: booster box preorders',
      'seo_title' => 'Japanese Pokémon ex★ Sets: Booster Box Preorders',
      'seo_desc' => 'Preorder the first Japanese Pokémon ex★ booster boxes, Magma Heartbeat, Lightning Impact and Aurora Ripples, released on May 21, 2027 and sent from Japan.',
      'intro' => 'The ex★ series begins in Japan on May 21, 2027, with three expansions released on the same day: [Magma Heartbeat](set:magma-heartbeat), [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples), along with six ex★ Battle Start Decks. Preorder booster boxes now; we invoice once stock is allocated and ship from Japan on release.',
    ),
    'swsh' => 
    array (
      'name' => 'Sword & Shield (Japanese)',
      'slug' => 'sword-shield-japanese',
      'h1' => 'Japanese Sword & Shield sets: booster boxes and singles',
      'seo_title' => 'Japanese Sword & Shield Pokémon Sets: Boxes & Singles',
      'seo_desc' => 'Japanese Sword & Shield sets: VSTAR Universe, Eevee Heroes, Blue Sky Stream, Lost Abyss, Pokémon GO and more, sealed booster boxes and singles from Japan.',
      'intro' => 'Japanese Sword & Shield sets ran from 2019 to early 2023, and they are long out of print. Boxes like [Eevee Heroes](set:eevee-heroes-s6a), [Blue Sky Stream](set:blue-sky-stream-s7r) and [VSTAR Universe](set:vstar-universe-s12a) hold the alternate arts of the era and have become collector pieces in their own right. What we have ships sealed, straight from Japan.',
    ),
  ),
  'collections' => 
  array (
    0 => 
    array (
      'slug' => 'charizard-pokemon-cards',
      'title' => 'Charizard Pokémon cards',
      'h1' => 'Charizard Pokémon cards',
      'match' => 'charizard',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Charizard Pokémon Cards: ex, VMAX & SIR Singles from Japan',
      'seo_desc' => 'Charizard Pokémon cards in Japanese and English: Charizard ex Special Illustration Rares, VMAX, VSTAR and gold Hyper Rares, sleeved and shipped from Japan.',
      'intro' => 'Charizard has been the card every collector wants since Base Set in 1999, and in nearly every set its rarest card is the most expensive one. Here you will find every Charizard on our shelf, Japanese and English: Charizard ex from [151](set:151) and [Obsidian Flames](set:obsidian-flames), Mega Charizard X and Y ex, the Sword & Shield VMAX and VSTAR cards and plenty of lower-cost prints to fill a binder.

Why do two Charizard cards differ so much in price? [Pokémon card values](guide:pokemon-card-values) explains rarity, condition and grading.',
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
      'seo_title' => 'Pikachu Pokémon Cards: ex, Illustration Rares & PSA Slabs',
      'seo_desc' => 'Pikachu Pokémon cards from Japan: Pikachu ex Special Illustration Rares, Illustration Rares, promos and PSA slabs, plus Pikachu sleeves and deck boxes.',
      'intro' => 'Pikachu is the face of Pokémon, and Pikachu cards sell to every kind of collector, from first-time buyers to people chasing a PSA 10. This page gathers every Pikachu on our shelf: Pikachu ex from [Surging Sparks](set:surging-sparks), the 30 Pikachu rares of [30th Celebration](set:30th-celebration), Illustration Rares, graded slabs and Pikachu accessories.

The record price for any Pokémon card belongs to a Pikachu: read [the story of the Pikachu Illustrator](guide:logan-paul-pikachu-illustrator).',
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
      'seo_title' => 'Gengar Pokémon Cards: Mega Gengar ex SIR & Gengar VMAX',
      'seo_desc' => 'Gengar Pokémon cards from Japan, including the Mega Gengar ex Special Illustration Rare from Mega Dream ex, Gengar VMAX and sealed Mega Dream ex boxes.',
      'intro' => 'Gengar has one of the most loyal followings in the Pokémon TCG, and its best cards are among the most collected of their sets. Look for the Mega Gengar ex Special Illustration Rare from [Mega Dream ex](set:mega-dream-ex), Gengar VMAX from [Fusion Strike](set:fusion-strike), and sealed Mega Dream ex boxes if you would rather pull one. More ghostly cards are in [Pokémon Halloween cards](guide:halloween-pokemon-cards).',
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
      'seo_title' => 'PSA Graded Pokémon Cards for Sale: PSA 10 & PSA 9 Slabs',
      'seo_desc' => 'PSA graded Pokémon cards in their original slabs, PSA 10 Gem Mint and PSA 9 Mint, each with a certification number you can check on the PSA website.',
      'intro' => 'A graded card has been inspected by a grading company and sealed in a tamper-evident case with its grade on the label. On the PSA scale, 10 (Gem Mint) means a card with virtually no flaws, 9 is Mint and 8 is Near Mint–Mint. The grade settles the question of condition, which is why PSA 10s often sell for several times the price of an ungraded copy.

Each slab here ships in its original PSA case, wrapped and boxed. Look the certification number up on the PSA website to confirm the card and the grade. Thinking of grading your own cards? Read [how to grade Pokémon cards](guide:how-to-grade-pokemon-cards) and [what grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card).',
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
      'seo_title' => 'Pokémon Center Elite Trainer Boxes: Every Recent Set',
      'seo_desc' => 'Pokémon Center Elite Trainer Boxes with extra packs and an exclusive promo: Prismatic Evolutions, 151, Perfect Order, Chaos Rising and more, from Japan.',
      'intro' => 'The Pokémon Center Elite Trainer Box is the official-store edition of each set’s ETB. It carries more packs than the regular box (11 instead of 9 in most recent sets) and a promo card you cannot get elsewhere, alongside the usual sleeves, Energy and dice. Because only the Pokémon Center sells them, they are the ETBs most collectors keep sealed.

We carry Pokémon Center ETBs from the Mega Evolution and Scarlet & Violet sets and the Crown Zenith ETB Plus, cheaper at 4, 6, 10 and 24. For standard boxes, see all [Elite Trainer Boxes](category:etb).',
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
      'seo_title' => 'Pokémon Ultra-Premium Collections (UPC), Sealed, from Japan',
      'seo_desc' => 'Sealed Pokémon Ultra-Premium Collections: 30th Celebration, Mega Charizard X ex, 151, Celebrations and Sword & Shield UPCs, shipped tracked from Japan.',
      'intro' => 'Ultra-Premium Collections (UPCs) are the largest boxes the Pokémon TCG makes: stacks of booster packs, several foil promos and collector pieces such as metal cards, playmats or figures. Some are opened on stream, many stay sealed on a shelf, and older UPCs from [Celebrations](set:celebrations) and Sword & Shield are now hard to find.

Every UPC here is the English edition in its factory seal. For a whole case, see the [30th Celebration UPC case](product:pokemon-30th-celebration-upc-factory-sealed-case-configuration).',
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
      'seo_title' => 'English Pokémon Booster Boxes: 36-Pack Displays & Cases',
      'seo_desc' => 'English Pokémon booster boxes of 36 packs and factory cases of 6, from the latest Mega Evolution sets back through Scarlet & Violet, cheaper by the box.',
      'intro' => 'An English Pokémon booster box, also called a booster display, holds 36 packs of 10 cards from one set. It is the lowest price per pack you can get without buying a whole case, and it is the box card shops sell single packs from. Our English displays run from the current Mega Evolution sets back through Scarlet & Violet, with factory cases of 6 boxes for the best price of all.

Want the Japanese versions? See [Japanese Pokémon booster boxes](cards:japanese-pokemon-booster-boxes).',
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
      'seo_title' => 'Japanese Pokémon Booster Boxes, Sealed and Sent from Japan',
      'seo_desc' => 'Japanese Pokémon booster boxes in their factory shrink wrap: Mega Evolution, 151, Terastal Festival ex, VSTAR Universe, Eevee Heroes and more, from Japan.',
      'intro' => 'These boxes come to you straight from Japan, still in the factory’s shrink wrap. A Japanese main-set box holds 30 packs of 5 cards, while special and high-class sets such as [Terastal Festival ex](set:terastal-festival-ex), [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) and [VSTAR Universe](set:vstar-universe-s12a) hold 10 packs of 10. Japanese sets release first, and many collectors prefer their print quality.

New to Japanese cards? Read [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards).',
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
      'seo_title' => 'Pokémon Booster Bundles: 6 Packs of One Set',
      'seo_desc' => 'English Pokémon booster bundles of 6 sealed packs: Prismatic Evolutions, 151, Destined Rivals, Black Bolt, White Flare and the Mega Evolution sets.',
      'intro' => 'A booster bundle is six sealed packs of one set in a small box. It costs far less than a [booster box](cards:english-pokemon-booster-boxes), and for special sets with no booster box it is the cheapest way to buy packs. The price per bundle falls at 4, 6, 10 and 24.',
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
      'seo_title' => 'Pokémon Tins & Mini Tins: Packs and Promos in a Tin',
      'seo_desc' => 'Sealed Pokémon tins and mini tins with booster packs and promo or art cards: Mega tins, 30th Celebration tins and 151 mini tins, cheaper in bulk.',
      'intro' => 'A Pokémon tin holds booster packs and a promo or art card in a metal tin you can keep. Mini tins hold two packs and a coin or art card, and they come in sets of designs that people like to collect in full. Easy gifts, easy to stack on a shelf.',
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
      'seo_title' => 'Pokémon Build & Battle Boxes: Prerelease Kits',
      'seo_desc' => 'Pokémon Build & Battle Boxes with 4 booster packs, a 40-card deck and a foil promo: Perfect Order, Chaos Rising, Pitch Black and more, for events.',
      'intro' => 'The Build & Battle Box is the kit used at Pokémon prerelease events: 4 booster packs of the new set, a 40-card evolution pack to build a deck around and a foil promo card. Event organisers buy them in quantity; players use them to try a set before release.',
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
      'seo_desc' => 'Sealed Pokémon booster packs and blister packs: loose Japanese packs, 3-pack blisters and checklane blisters, with lower prices from 10 packs.',
      'intro' => 'Single packs and blisters for counters, pegs, giveaways and opening streams. Japanese packs come straight from sealed Japanese boxes, and the price per pack drops from 10.',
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
      'seo_title' => 'One Piece Booster Boxes: OP Main Sets, Extra & Premium',
      'seo_desc' => 'Sealed One Piece Card Game booster boxes from OP-01 Romance Dawn onwards, plus Extra Booster and Premium Booster boxes, English and Japanese, from Japan.',
      'intro' => 'Every One Piece Card Game booster box we carry, from OP-01 Romance Dawn to the newest sets on preorder, with the Extra Booster and Premium Booster lines next to them. An English main-set box holds 24 packs of 12 cards, a Japanese one 24 packs of 6.',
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
      'seo_title' => 'One Piece Card Game Starter Decks, Ready to Play',
      'seo_desc' => 'One Piece Card Game starter decks with a Leader card, 50 cards and DON!! cards, ready to play, including decks on preorder, cheaper in bulk.',
      'intro' => 'One Piece Card Game starter decks are built around one Leader and come with 50 cards and DON!! cards, ready to play. They are the easiest way into the game, and shops that run tournaments sell them all year.',
    ),
    14 => 
    array (
      'slug' => 'umbreon-pokemon-cards',
      'title' => 'Umbreon Pokémon cards',
      'h1' => 'Umbreon Pokémon cards',
      'match' => 'umbreon',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Umbreon Pokémon Cards: Umbreon ex SIR, VMAX & Promos',
      'seo_desc' => 'Umbreon Pokémon cards from Japan: Umbreon ex from Prismatic Evolutions and 30th Celebration, Umbreon VMAX and Moonbreon prints, sleeved and tracked.',
      'intro' => 'Umbreon is the most collected of Eevee’s evolutions, and its best cards, from the Evolving Skies alternate art known as “Moonbreon” to the Umbreon ex Special Illustration Rare in [Prismatic Evolutions](set:prismatic-evolutions), set record prices for modern cards. Every Umbreon on our shelf is here, Japanese and English.',
    ),
    15 => 
    array (
      'slug' => 'mew-pokemon-cards',
      'title' => 'Mew Pokémon cards',
      'h1' => 'Mew Pokémon cards',
      'match' => 'mew ex,mew v,mew vmax,mew gx,mew 0,mew 1,mew 2,mew (,ancient mew',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Mew Pokémon Cards: Mew ex, Mew VMAX & 151 Singles',
      'seo_desc' => 'Mew Pokémon cards from Japan: Mew ex from 151 and 30th Celebration, Mew VMAX from Fusion Strike and more, each listed by set, number and rarity.',
      'intro' => 'Mew closes the original Pokédex at number 151, and its cards have been favourites since the first movie promos. Find Mew ex from [151](set:151) and [30th Celebration](set:30th-celebration), Mew VMAX from [Fusion Strike](set:fusion-strike) and more below. The history of Mew cards is in [Mew, Mewtwo and Arceus cards](guide:mew-mewtwo-arceus-pokemon-cards).',
    ),
    16 => 
    array (
      'slug' => 'mewtwo-pokemon-cards',
      'title' => 'Mewtwo Pokémon cards',
      'h1' => 'Mewtwo Pokémon cards',
      'match' => 'mewtwo',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Mewtwo Pokémon Cards: Mewtwo ex, VSTAR & Promos',
      'seo_desc' => 'Mewtwo Pokémon cards from Japan: Mewtwo ex from 30th Celebration, Mewtwo VSTAR from Pokémon GO and more, Japanese and English, sent tracked.',
      'intro' => 'Mewtwo has led sets since the very first expansion, and it fronts [30th Celebration](set:30th-celebration) as Mewtwo ex. Every Mewtwo card on our shelf is listed here, along with sealed products that feature it.',
    ),
    17 => 
    array (
      'slug' => 'eevee-pokemon-cards',
      'title' => 'Eevee Pokémon cards',
      'h1' => 'Eevee and Eeveelution Pokémon cards',
      'match' => 'eevee,vaporeon,jolteon,flareon,espeon,leafeon,glaceon,sylveon',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Eevee & Eeveelution Pokémon Cards: Singles and Boxes',
      'seo_desc' => 'Eevee, Espeon, Sylveon, Vaporeon and every Eeveelution card from Japan, plus Eevee Heroes and Prismatic Evolutions sealed product.',
      'intro' => 'Eevee and its eight evolutions are the theme of two of the most loved sets ever made, Japan’s [Eevee Heroes](set:eevee-heroes-s6a) and English [Prismatic Evolutions](set:prismatic-evolutions). This page gathers Eevee, Vaporeon, Jolteon, Flareon, Espeon, Leafeon, Glaceon and Sylveon cards, plus sealed products built around them. Umbreon has [a page of its own](cards:umbreon-pokemon-cards).',
    ),
    18 => 
    array (
      'slug' => 'snorlax-pokemon-cards',
      'title' => 'Snorlax Pokémon cards',
      'h1' => 'Snorlax Pokémon cards',
      'match' => 'snorlax',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Snorlax Pokémon Cards: Illustration Rares & Promos',
      'seo_desc' => 'Snorlax Pokémon cards from Japan: Illustration Rares, promos and regular prints, Japanese and English, each listed by set and number.',
      'intro' => 'Snorlax cards are a favourite of binder collectors: the Illustration Rares show it asleep in all sorts of scenes, and most cost far less than the headline chase cards.',
    ),
    19 => 
    array (
      'slug' => 'bulbasaur-pokemon-cards',
      'title' => 'Bulbasaur Pokémon cards',
      'h1' => 'Bulbasaur, Ivysaur and Venusaur cards',
      'match' => 'bulbasaur,ivysaur,venusaur',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Bulbasaur, Ivysaur & Venusaur Pokémon Cards',
      'seo_desc' => 'Bulbasaur, Ivysaur and Venusaur Pokémon cards from Japan, from 151 Illustration Rares to Pokémon TCG Classic, Japanese and English.',
      'intro' => 'Pokédex number one and its evolutions. The [151](set:151) Bulbasaur line, the Venusaur ex cards and the [Pokémon TCG Classic](set:pokemon-tcg-classic) Venusaur deck reprints are all here.',
    ),
    20 => 
    array (
      'slug' => 'arceus-pokemon-cards',
      'title' => 'Arceus Pokémon cards',
      'h1' => 'Arceus Pokémon cards',
      'match' => 'arceus',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Arceus Pokémon Cards: Arceus VSTAR & Gold Cards',
      'seo_desc' => 'Arceus Pokémon cards from Japan: Arceus VSTAR from Brilliant Stars and Star Birth, gold and alternate prints, Japanese and English.',
      'intro' => 'Arceus VSTAR was one of the strongest cards of the Sword & Shield era, from [Brilliant Stars](set:brilliant-stars) and Japan’s [Star Birth](set:star-birth-s9). Every Arceus card we have is listed here.',
    ),
  ),
  'sets' => 
  array (
    'Aura Seeker (Hadou Seeker)' => 
    array (
      'slug' => 'aura-seeker',
      'series' => 'mega',
      'code' => '',
      'intro' => 'Aura Seeker, known in Japan as Hadou Seeker, is an upcoming Japanese expansion in the Mega Evolution series. Booster boxes are open for preorder: you reserve your quantity now and pay when stock is allocated to you.',
    ),
    'Storm Emeralda' => 
    array (
      'slug' => 'storm-emeralda',
      'series' => 'mega',
      'code' => 'M6',
      'intro' => 'Storm Emeralda (M6) is the Japanese Mega Evolution set of Mega Rayquaza ex. On our shelf: sealed booster boxes and 12-box cases, Elite Trainer Boxes, the Mega Rayquaza ex Master Ultra Rare and Special Illustration Rare, and matching Mega Rayquaza sleeves.',
    ),
    '30th Celebration' => 
    array (
      'slug' => '30th-celebration',
      'series' => 'mega',
      'code' => 'M6a',
      'intro' => 'Pokémon’s 30th birthday set (M6a). Mewtwo ex and Mew ex lead the list, with Umbreon ex, Salamence ex and Greninja ex close behind, and every pack carries one of 30 different Pikachu rares.

We stock the booster boxes, [Elite Trainer Boxes](product:30th-celebration-elite-trainer-box) and full cases, the Greninja ex and Sylveon ex boxes, the Espeon & Umbreon Premium Deck Set and the Tech Sticker Collection.',
      'seo_title' => 'Pokémon 30th Anniversary Cards: 30th Celebration Boxes & Singles',
      'seo_desc' => 'Shop Pokémon 30th Anniversary cards from the 30th Celebration set: Japanese booster boxes, Elite Trainer Boxes, UPCs and single cards, shipped from Japan.',
    ),
    'Abyss Eye' => 
    array (
      'slug' => 'abyss-eye',
      'series' => 'mega',
      'code' => 'M5',
      'intro' => 'Abyss Eye (M5) brings Mega Darkrai ex and Mega Excadrill ex to the Japanese Mega Evolution series. Find sealed booster boxes, the English version’s Pitch Black Elite Trainer Box, and singles of both Mega Pokémon.',
    ),
    'Ninja Spinner' => 
    array (
      'slug' => 'ninja-spinner',
      'series' => 'mega',
      'code' => 'M4',
      'intro' => 'Mega Greninja ex and Mega Floette ex are the stars of Ninja Spinner (M4). We have a limited number of sealed Japanese boxes, the English Chaos Rising ETB that shares its cards, and singles from the set.',
    ),
    'Nihil Zero' => 
    array (
      'slug' => 'nihil-zero',
      'series' => 'mega',
      'code' => 'M3',
      'intro' => 'Nihil Zero (M3) is a Japanese Mega Evolution expansion. Its cards reached English players as Perfect Order, whose Elite Trainer Box is listed here next to the sealed Japanese booster boxes.',
    ),
    'Mega Dream ex' => 
    array (
      'slug' => 'mega-dream-ex',
      'series' => 'mega',
      'code' => 'M2a',
      'intro' => 'Mega Dream ex (M2a) is the special set of the Japanese Mega Evolution series and home of the Mega Gengar ex Special Illustration Rare. Pick up sealed boxes, the card itself, or the English Ascended Heroes ETB with the same cards.',
    ),
    'Inferno X' => 
    array (
      'slug' => 'inferno-x',
      'series' => 'mega',
      'code' => 'M2',
      'intro' => 'Inferno X (M2), the second Japanese Mega Evolution expansion, introduced Mega Charizard X ex. We carry it as sealed booster boxes.',
    ),
    'Mega Symphonia' => 
    array (
      'slug' => 'mega-symphonia',
      'series' => 'mega',
      'code' => 'M1S',
      'intro' => 'One of the twin sets that started the Japanese Mega Evolution series in 2025, led by Mega Gardevoir ex. Its partner is [Mega Brave](set:mega-brave).',
    ),
    'Mega Brave' => 
    array (
      'slug' => 'mega-brave',
      'series' => 'mega',
      'code' => 'M1L',
      'intro' => 'Mega Brave (M1L) launched the Japanese Mega Evolution series in 2025 alongside [Mega Symphonia](set:mega-symphonia), with Mega Lucario ex at the front.',
    ),
    'Glory of Team Rocket' => 
    array (
      'slug' => 'glory-of-team-rocket',
      'series' => 'sv',
      'code' => 'SV10',
      'intro' => 'Glory of Team Rocket (SV10) brought back Team Rocket’s Pokémon, and it became one of the hardest Japanese Scarlet & Violet boxes to find. Sealed boxes are listed below.',
    ),
    'Heat Wave Arena' => 
    array (
      'slug' => 'heat-wave-arena',
      'series' => 'sv',
      'code' => 'SV9a',
      'intro' => 'Heat Wave Arena (SV9a) is a late Scarlet & Violet expansion from Japan, available as sealed booster boxes.',
    ),
    'Terastal Festival ex' => 
    array (
      'slug' => 'terastal-festival-ex',
      'series' => 'sv',
      'code' => 'SV8a',
      'intro' => 'Terastal Festival ex (SV8a) is the Eevee set of Japanese Scarlet & Violet: every Eeveelution as a Tera Pokémon ex, in boxes of 10 packs of 10 cards. English players know it as [Prismatic Evolutions](set:prismatic-evolutions).',
    ),
    151 => 
    array (
      'slug' => '151',
      'series' => 'sv',
      'code' => 'SV2a',
      'seo_title' => 'Pokémon Card 151 (SV2a): Japanese Boxes, Packs & Singles',
      'seo_desc' => 'Japanese Pokémon Card 151 (SV2a) from Japan: sealed booster boxes of 20 packs, loose packs and every single from the commons to the Charizard ex SAR.',
      'intro' => 'Pokémon Card 151 (SV2a) revisits the original 151 Pokémon of Red and Green, from Bulbasaur to Mew. It is the most collected Japanese set of the Scarlet & Violet era, and its English version is [Scarlet & Violet—151](set:scarlet-violet-151). A Japanese box holds 20 packs of 7 cards, and the Charizard ex Special Art Rare is the card everyone hopes to pull.

## The 151 card list

Released in Japan on 16 June 2023, the set has 210 cards: 165 in the main list (the first 151 Pokémon, Trainers and Energy) and 45 secret rares, split into 18 Art Rares, 16 Super Rares, 8 Special Art Rares and 3 gold Ultra Rares.

We sell sealed boxes and packs, and the singles one by one in card-number order, from commons to the Charizard ex SAR. More Charizard: [Charizard Pokémon cards](cards:charizard-pokemon-cards).',
    ),
    'Delta Reign' => 
    array (
      'slug' => 'delta-reign',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Delta Reign is an English expansion in the Mega Evolution series. Its Elite Trainer Boxes, booster boxes, bundles and Build & Battle Boxes are listed below at bulk prices.',
    ),
    'Phantasmal Flames' => 
    array (
      'slug' => 'phantasmal-flames',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Phantasmal Flames is the English Mega Evolution set with Mega Charizard X ex, which makes it one of the most wanted sets of the series. Japan had the cards first in [Inferno X](set:inferno-x). Booster boxes, ETBs and the Pokémon Center ETB are listed here.',
    ),
    'Ascended Heroes' => 
    array (
      'slug' => 'ascended-heroes',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'The English special set of the Mega Evolution series, matching Japan’s [Mega Dream ex](set:mega-dream-ex). Special sets have no booster box, so the Elite Trainer Box and the Pokémon Center edition are the main ways to open it.',
    ),
    'Perfect Order' => 
    array (
      'slug' => 'perfect-order',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Perfect Order is an English Mega Evolution expansion built from Japan’s [Nihil Zero](set:nihil-zero). Booster boxes, bundles, Build & Battle Boxes, Elite Trainer Boxes and the Pokémon Center ETB are all here.',
    ),
    'Chaos Rising' => 
    array (
      'slug' => 'chaos-rising',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Chaos Rising brings Japan’s [Ninja Spinner](set:ninja-spinner) to English, Mega Greninja ex included. Choose from booster boxes, bundles, Build & Battle Boxes, ETBs and the Pokémon Center ETB.',
    ),
    'Pitch Black' => 
    array (
      'slug' => 'pitch-black',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Pitch Black is the English version of Japan’s [Abyss Eye](set:abyss-eye), led by Mega Darkrai ex. Booster boxes, bundles, Build & Battle Boxes, ETBs and the Pokémon Center ETB are listed below.',
    ),
    'Mega Evolution' => 
    array (
      'slug' => 'mega-evolution-english-base-set',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'The first English Mega Evolution set (2025) returned Mega Pokémon to the game with Mega Lucario ex and Mega Gardevoir ex. Its cards came from Japan’s [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia). We carry booster boxes and both ETBs with their Pokémon Center editions.',
    ),
    'Black Bolt' => 
    array (
      'slug' => 'black-bolt',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Black Bolt and its twin [White Flare](set:white-flare) are the 2025 Unova special sets of English Scarlet & Violet; Zekrom ex leads Black Bolt. With no booster box, it is opened through ETBs and bundles. The Japanese edition is [Black Bolt (SV11B)](set:black-bolt-sv11b).',
    ),
    'White Flare' => 
    array (
      'slug' => 'white-flare',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'White Flare, led by Reshiram ex, is the twin of [Black Bolt](set:black-bolt) among the 2025 Unova special sets. Open it through Elite Trainer Boxes and booster bundles. The Japanese edition is [White Flare (SV11W)](set:white-flare-sv11w).',
    ),
    'Destined Rivals' => 
    array (
      'slug' => 'destined-rivals',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Destined Rivals (2025) returned Team Rocket’s Pokémon and Trainer’s Pokémon to English, and it quickly became one of the scarcest Scarlet & Violet sets. Its cards appeared first in Japan’s [Glory of Team Rocket](set:glory-of-team-rocket) and [Heat Wave Arena](set:heat-wave-arena).',
    ),
    'Journey Together' => 
    array (
      'slug' => 'journey-together',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Journey Together (2025) brought back Trainer’s Pokémon, each card pairing a Pokémon with the Trainer who raised it. Japan printed the cards first in [Battle Partners](set:battle-partners-sv9).',
    ),
    'Prismatic Evolutions' => 
    array (
      'slug' => 'prismatic-evolutions',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Prismatic Evolutions (2025) is all about Eevee and its evolutions, and demand for it outran supply for months. There is no booster box, so ETBs, bundles and collections are the way in. The Japanese version is [Terastal Festival ex](set:terastal-festival-ex). Umbreon fans: see [Umbreon cards](cards:umbreon-pokemon-cards).',
    ),
    'Surging Sparks' => 
    array (
      'slug' => 'surging-sparks',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Surging Sparks (2024) is led by Pikachu ex and ranks among the best-selling English Scarlet & Violet sets. Japan’s version is [Super Electric Breaker](set:super-electric-breaker-sv8).',
    ),
    'Stellar Crown' => 
    array (
      'slug' => 'stellar-crown',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Stellar Crown (2024) is built around Terapagos ex and the Stellar Tera type. Japanese players met the cards in [Stellar Miracle](set:stellar-miracle-sv7).',
    ),
    'Shrouded Fable' => 
    array (
      'slug' => 'shrouded-fable',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shrouded Fable (2024) is a Scarlet & Violet special set starring Pecharunt ex and the Loyal Three. Its Japanese counterpart is [Night Wanderer](set:night-wanderer-sv6a).',
    ),
    'Twilight Masquerade' => 
    array (
      'slug' => 'twilight-masquerade',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Twilight Masquerade (2024) visits Kitakami, with Ogerpon and its four masks. Japan’s version is [Mask of Change](set:mask-of-change-sv6).',
    ),
    'Temporal Forces' => 
    array (
      'slug' => 'temporal-forces',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Temporal Forces (2024) added ACE SPEC cards to Scarlet & Violet, along with Ancient and Future Pokémon. It combines Japan’s [Wild Force](set:wild-force-sv5k) and [Cyber Judge](set:cyber-judge-sv5m).',
    ),
    'Paldean Fates' => 
    array (
      'slug' => 'paldean-fates',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldean Fates (2024) is the shiny special set of Scarlet & Violet, opened for its large shiny subset. The Japanese version is [Shiny Treasure ex](set:shiny-treasure-ex-sv4a).',
    ),
    'Scarlet & Violet—151' => 
    array (
      'slug' => 'scarlet-violet-151',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Scarlet & Violet—151 (2023) takes the game back to the first 151 Pokémon, and it is one of the most collected English sets ever. Being a special set, it has no English booster box: ETBs, the Ultra-Premium Collection, bundles, mini tins and collections are the ways to open it. The Japanese version is [151 (SV2a)](set:151).',
    ),
    'Obsidian Flames' => 
    array (
      'slug' => 'obsidian-flames',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Obsidian Flames (2023) is the set of the Darkness-type Tera Charizard ex. Japan had the cards first in [Ruler of the Black Flame](set:ruler-of-the-black-flame-sv3).',
    ),
    'Paldea Evolved' => 
    array (
      'slug' => 'paldea-evolved',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paldea Evolved (2023) gave the Paldea starters their final forms and introduced many popular Illustration Rares. It combines Japan’s [Clay Burst](set:clay-burst-sv2d) and [Snow Hazard](set:snow-hazard-sv2p).',
    ),
    'Scarlet & Violet Base Set' => 
    array (
      'slug' => 'scarlet-violet-base-set',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'The 2023 set that opened the English Scarlet & Violet era, with Koraidon ex and Miraidon ex each on an Elite Trainer Box. Japan’s versions are [Scarlet ex](set:scarlet-ex-sv1s) and [Violet ex](set:violet-ex-sv1v).',
    ),
    'Crown Zenith' => 
    array (
      'slug' => 'crown-zenith',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Crown Zenith (2023) closed English Sword & Shield, famous for its Galarian Gallery of full-art cards. Open it through the Elite Trainer Box, the Pokémon Center ETB Plus or the Shiny Zacian and Zamazenta figure collections. Many of its cards first appeared in Japan’s [VSTAR Universe](set:vstar-universe-s12a).',
    ),
    'Celebrations' => 
    array (
      'slug' => 'celebrations',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Celebrations (2021) marked 25 years of the Pokémon TCG and reprinted famous cards from the game’s history in its Classic Collection. Its sealed product went out of print long ago, and the Ultra-Premium Collection is now a prized collector piece. Read more in [vintage Pokémon cards](guide:vintage-pokemon-cards).',
    ),
    'Black Bolt (Japanese)' => 
    array (
      'slug' => 'black-bolt-sv11b',
      'series' => 'sv',
      'code' => 'SV11B',
      'intro' => 'Black Bolt (SV11B) is a Japanese Unova special set led by Zekrom ex, released in 2025 with [White Flare (SV11W)](set:white-flare-sv11w). The English edition is [Black Bolt](set:black-bolt).',
    ),
    'White Flare (Japanese)' => 
    array (
      'slug' => 'white-flare-sv11w',
      'series' => 'sv',
      'code' => 'SV11W',
      'intro' => 'White Flare (SV11W) is a Japanese Unova special set led by Reshiram ex, released in 2025 with [Black Bolt (SV11B)](set:black-bolt-sv11b). The English edition is [White Flare](set:white-flare).',
    ),
    'Battle Partners' => 
    array (
      'slug' => 'battle-partners-sv9',
      'series' => 'sv',
      'code' => 'SV9',
      'intro' => 'Battle Partners (SV9, 2025) returned Trainer’s Pokémon to the Japanese game. The English version is [Journey Together](set:journey-together).',
    ),
    'Super Electric Breaker' => 
    array (
      'slug' => 'super-electric-breaker-sv8',
      'series' => 'sv',
      'code' => 'SV8',
      'intro' => 'Super Electric Breaker (SV8) is Japan’s Pikachu ex set. The English version is [Surging Sparks](set:surging-sparks).',
    ),
    'Paradise Dragona' => 
    array (
      'slug' => 'paradise-dragona-sv7a',
      'series' => 'sv',
      'code' => 'SV7a',
      'intro' => 'Paradise Dragona (SV7a) is a Japanese Scarlet & Violet expansion from 2024, built around Dragon-type Pokémon. Its singles are listed here by card number.',
    ),
    'Stellar Miracle' => 
    array (
      'slug' => 'stellar-miracle-sv7',
      'series' => 'sv',
      'code' => 'SV7',
      'intro' => 'Stellar Miracle (SV7) is the Japanese set that introduced Terapagos ex and the Stellar Tera type. The English version is [Stellar Crown](set:stellar-crown).',
    ),
    'Night Wanderer' => 
    array (
      'slug' => 'night-wanderer-sv6a',
      'series' => 'sv',
      'code' => 'SV6a',
      'intro' => 'Night Wanderer (SV6a) is the Japanese set of Pecharunt ex and the Loyal Three. The English version is [Shrouded Fable](set:shrouded-fable).',
    ),
    'Mask of Change' => 
    array (
      'slug' => 'mask-of-change-sv6',
      'series' => 'sv',
      'code' => 'SV6',
      'intro' => 'Mask of Change (SV6) is where Ogerpon’s masks first appeared in the Pokémon TCG. The English version is [Twilight Masquerade](set:twilight-masquerade).',
    ),
    'Crimson Haze' => 
    array (
      'slug' => 'crimson-haze-sv5a',
      'series' => 'sv',
      'code' => 'SV5a',
      'intro' => 'Crimson Haze (SV5a) is a Japanese Scarlet & Violet expansion from 2024. Its singles are listed here by card number.',
    ),
    'Wild Force' => 
    array (
      'slug' => 'wild-force-sv5k',
      'series' => 'sv',
      'code' => 'SV5K',
      'intro' => 'Wild Force (SV5K) is one of the twin Japanese sets, with [Cyber Judge](set:cyber-judge-sv5m), whose cards make up English [Temporal Forces](set:temporal-forces).',
    ),
    'Cyber Judge' => 
    array (
      'slug' => 'cyber-judge-sv5m',
      'series' => 'sv',
      'code' => 'SV5M',
      'intro' => 'Cyber Judge (SV5M) is one of the twin Japanese sets, with [Wild Force](set:wild-force-sv5k), whose cards make up English [Temporal Forces](set:temporal-forces).',
    ),
    'Shiny Treasure ex' => 
    array (
      'slug' => 'shiny-treasure-ex-sv4a',
      'series' => 'sv',
      'code' => 'SV4a',
      'intro' => 'Shiny Treasure ex (SV4a) is a Japanese high-class set of shiny Pokémon, with 10 packs of 10 cards per box. The English version is [Paldean Fates](set:paldean-fates).',
    ),
    'Ancient Roar' => 
    array (
      'slug' => 'ancient-roar-sv4k',
      'series' => 'sv',
      'code' => 'SV4K',
      'intro' => 'Ancient Roar (SV4K) holds the Ancient Paradox Pokémon. With [Future Flash](set:future-flash-sv4m) it became English [Paradox Rift](set:paradox-rift).',
    ),
    'Future Flash' => 
    array (
      'slug' => 'future-flash-sv4m',
      'series' => 'sv',
      'code' => 'SV4M',
      'intro' => 'Future Flash (SV4M) holds the Future Paradox Pokémon. With [Ancient Roar](set:ancient-roar-sv4k) it became English [Paradox Rift](set:paradox-rift).',
    ),
    'Raging Surf' => 
    array (
      'slug' => 'raging-surf-sv3a',
      'series' => 'sv',
      'code' => 'SV3a',
      'intro' => 'Raging Surf (SV3a) is a Japanese Scarlet & Violet expansion from 2023. Its singles are listed here by card number.',
    ),
    'Ruler of the Black Flame' => 
    array (
      'slug' => 'ruler-of-the-black-flame-sv3',
      'series' => 'sv',
      'code' => 'SV3',
      'intro' => 'Ruler of the Black Flame (SV3) is the Japanese set of the Darkness-type Tera Charizard ex. The English version is [Obsidian Flames](set:obsidian-flames).',
    ),
    'Clay Burst' => 
    array (
      'slug' => 'clay-burst-sv2d',
      'series' => 'sv',
      'code' => 'SV2D',
      'intro' => 'Clay Burst (SV2D) is one of the two Japanese sets, with [Snow Hazard](set:snow-hazard-sv2p), behind English [Paldea Evolved](set:paldea-evolved).',
    ),
    'Snow Hazard' => 
    array (
      'slug' => 'snow-hazard-sv2p',
      'series' => 'sv',
      'code' => 'SV2P',
      'intro' => 'Snow Hazard (SV2P) is one of the two Japanese sets, with [Clay Burst](set:clay-burst-sv2d), behind English [Paldea Evolved](set:paldea-evolved).',
    ),
    'Triplet Beat' => 
    array (
      'slug' => 'triplet-beat-sv1a',
      'series' => 'sv',
      'code' => 'SV1a',
      'intro' => 'Triplet Beat (SV1a) is an early Japanese Scarlet & Violet expansion from 2023. Its singles are listed here by card number.',
    ),
    'Violet ex' => 
    array (
      'slug' => 'violet-ex-sv1v',
      'series' => 'sv',
      'code' => 'SV1V',
      'intro' => 'Violet ex (SV1V) opened Japanese Scarlet & Violet together with [Scarlet ex](set:scarlet-ex-sv1s). In English their cards form the [Scarlet & Violet base set](set:scarlet-violet-base-set).',
    ),
    'Scarlet ex' => 
    array (
      'slug' => 'scarlet-ex-sv1s',
      'series' => 'sv',
      'code' => 'SV1S',
      'intro' => 'Scarlet ex (SV1S) opened Japanese Scarlet & Violet together with [Violet ex](set:violet-ex-sv1v). In English their cards form the [Scarlet & Violet base set](set:scarlet-violet-base-set).',
    ),
    'VSTAR Universe' => 
    array (
      'slug' => 'vstar-universe-s12a',
      'series' => 'swsh',
      'code' => 'S12a',
      'intro' => 'VSTAR Universe (S12a) is the high-class set that closed Japanese Sword & Shield, with 10 packs of 10 cards per box. Its alternate arts are among the most collected Japanese cards of all, and many reached English in [Crown Zenith](set:crown-zenith).',
    ),
    'Lost Abyss' => 
    array (
      'slug' => 'lost-abyss-s11',
      'series' => 'swsh',
      'code' => 'S11',
      'intro' => 'Lost Abyss (S11) is the Japanese set of Giratina VSTAR and the Lost Zone. The English version is [Lost Origin](set:lost-origin).',
    ),
    'Pokémon GO' => 
    array (
      'slug' => 'pokemon-go-s10b',
      'series' => 'swsh',
      'code' => 'S10b',
      'intro' => 'Pokémon GO (S10b) is the Japanese Sword & Shield set based on the mobile game. The English edition is [Pokémon GO](set:pokemon-go-english).',
    ),
    'Eevee Heroes' => 
    array (
      'slug' => 'eevee-heroes-s6a',
      'series' => 'swsh',
      'code' => 'S6a',
      'intro' => 'Eevee Heroes (S6a) is the Japanese Sword & Shield set of Eevee and all its evolutions, behind some of the most valuable alternate arts of the era. Its cards came to English in [Evolving Skies](set:evolving-skies), and sealed Japanese boxes are now serious collectibles.',
    ),
    'Flowing Fists' => 
    array (
      'slug' => 'flowing-fists',
      'series' => 'mega-en',
      'code' => 'ME07',
      'intro' => 'Flowing Fists (ME07) is the next English Mega Evolution expansion: prereleases from January 23 and release on February 6, 2027. ETBs, Pokémon Center ETBs, booster boxes, bundles, Build & Battle Boxes and cases are open for preorder; we invoice when stock is allocated.',
    ),
    'Paradox Rift' => 
    array (
      'slug' => 'paradox-rift',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Paradox Rift (2023) introduced the Ancient and Future Paradox Pokémon, led by Roaring Moon ex and Iron Valiant ex, each on an Elite Trainer Box. Japan’s versions are [Ancient Roar](set:ancient-roar-sv4k) and [Future Flash](set:future-flash-sv4m).',
    ),
    'Evolving Skies' => 
    array (
      'slug' => 'evolving-skies',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Evolving Skies (2021) is the most sought-after English Sword & Shield set, thanks to its Eeveelution and Dragon-type alternate arts, Umbreon VMAX and Rayquaza VMAX above all. Sealed boxes and ETBs are now collector pieces. Japan’s versions are [Eevee Heroes](set:eevee-heroes-s6a) and [Blue Sky Stream](set:blue-sky-stream-s7r).',
    ),
    'Lost Origin' => 
    array (
      'slug' => 'lost-origin',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Lost Origin (2022) centres on Giratina VSTAR and the Lost Zone and includes a Trainer Gallery of character art. Japan had the cards first in [Lost Abyss](set:lost-abyss-s11).',
    ),
    'Brilliant Stars' => 
    array (
      'slug' => 'brilliant-stars',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Brilliant Stars (2022) brought Pokémon VSTAR to English with Charizard VSTAR and Arceus VSTAR, and started the Trainer Gallery. Japan’s version is [Star Birth](set:star-birth-s9).',
    ),
    'Silver Tempest' => 
    array (
      'slug' => 'silver-tempest',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Silver Tempest (2022) is led by Lugia VSTAR, whose alternate art is one of the most valuable modern cards. Japan’s version is [Paradigm Trigger](set:paradigm-trigger-s12).',
    ),
    'Astral Radiance' => 
    array (
      'slug' => 'astral-radiance',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Astral Radiance (2022) went to the Hisui region with Origin Forme Dialga and Palkia VSTAR, and introduced Radiant Pokémon.',
    ),
    'Fusion Strike' => 
    array (
      'slug' => 'fusion-strike',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Fusion Strike (2021) is the largest English Sword & Shield set, led by Mew VMAX and Gengar VMAX, with many sought-after alternate arts. Japan’s version is [Fusion Arts](set:fusion-arts-s8).',
    ),
    'Chilling Reign' => 
    array (
      'slug' => 'chilling-reign',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Chilling Reign (2021) features Ice Rider and Shadow Rider Calyrex and the Galarian legendary birds, and its alternate arts are still in demand.',
    ),
    'Battle Styles' => 
    array (
      'slug' => 'battle-styles',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Battle Styles (2021) split Pokémon into Single Strike and Rapid Strike, each side led by an Urshifu VMAX.',
    ),
    'Shining Fates' => 
    array (
      'slug' => 'shining-fates',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shining Fates (2021) is the special set with the Shiny Vault, full of shiny Pokémon including Shiny Charizard VMAX. With no booster box, the Elite Trainer Box is the usual way in.',
    ),
    'Pokémon GO (English)' => 
    array (
      'slug' => 'pokemon-go-english',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Pokémon TCG: Pokémon GO (2022) is the English special set based on the mobile game, with Radiant Charizard and Mewtwo VSTAR. The Japanese edition is [Pokémon GO (S10b)](set:pokemon-go-s10b).',
    ),
    'Shiny Star V' => 
    array (
      'slug' => 'shiny-star-v-s4a',
      'series' => 'swsh',
      'code' => 'S4a',
      'intro' => 'Shiny Star V (S4a) is Japan’s high-class shiny set, 10 packs of 10 cards per box. English players got the cards in [Shining Fates](set:shining-fates).',
    ),
    'VMAX Climax' => 
    array (
      'slug' => 'vmax-climax-s8b',
      'series' => 'swsh',
      'code' => 'S8b',
      'intro' => 'VMAX Climax (S8b) is a Japanese high-class set celebrating Pokémon VMAX, with Character Rare cards and 10 packs of 11 per box.',
    ),
    'Star Birth' => 
    array (
      'slug' => 'star-birth-s9',
      'series' => 'swsh',
      'code' => 'S9',
      'intro' => 'Star Birth (S9) introduced Pokémon VSTAR in Japan, led by Charizard VSTAR and Arceus VSTAR. The English version is [Brilliant Stars](set:brilliant-stars).',
    ),
    'Battle Region' => 
    array (
      'slug' => 'battle-region-s9a',
      'series' => 'swsh',
      'code' => 'S9a',
      'intro' => 'Battle Region (S9a) is a Japanese Sword & Shield expansion whose cards went into English [Astral Radiance](set:astral-radiance).',
    ),
    'Dark Phantasma' => 
    array (
      'slug' => 'dark-phantasma-s10a',
      'series' => 'swsh',
      'code' => 'S10a',
      'intro' => 'Dark Phantasma (S10a) is a Japanese Sword & Shield expansion whose cards went into English [Lost Origin](set:lost-origin).',
    ),
    'Incandescent Arcana' => 
    array (
      'slug' => 'incandescent-arcana-s11a',
      'series' => 'swsh',
      'code' => 'S11a',
      'intro' => 'Incandescent Arcana (S11a) is a Japanese Sword & Shield expansion whose cards went into English [Silver Tempest](set:silver-tempest).',
    ),
    'Paradigm Trigger' => 
    array (
      'slug' => 'paradigm-trigger-s12',
      'series' => 'swsh',
      'code' => 'S12',
      'intro' => 'Paradigm Trigger (S12) is the Japanese set of Lugia VSTAR. The English version is [Silver Tempest](set:silver-tempest).',
    ),
    'Fusion Arts' => 
    array (
      'slug' => 'fusion-arts-s8',
      'series' => 'swsh',
      'code' => 'S8',
      'intro' => 'Fusion Arts (S8) is the Japanese Mew VMAX set. The English version is [Fusion Strike](set:fusion-strike).',
    ),
    'Blue Sky Stream' => 
    array (
      'slug' => 'blue-sky-stream-s7r',
      'series' => 'swsh',
      'code' => 'S7R',
      'intro' => 'Blue Sky Stream (S7R) gathers Dragon-type Pokémon behind Rayquaza VMAX, and its sealed boxes are among the most valuable Japanese boxes of the era. The English version is [Evolving Skies](set:evolving-skies).',
    ),
    'MEGA x MEGA Parade' => 
    array (
      'slug' => 'mega-x-mega-parade-m7a',
      'series' => 'mega',
      'code' => 'M7a',
      'intro' => 'MEGA x MEGA Parade (M7a) is an upcoming Japanese high-class set in the Mega Evolution series, reported for February 19, 2027 and not yet confirmed. Booster boxes are open for preorder and invoiced once stock is allocated.',
    ),
    'Magma Heartbeat' => 
    array (
      'slug' => 'magma-heartbeat',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Magma Heartbeat (ex★ 拡張パック「マグマの鼓動」) is one of the three expansions that open the Japanese ex★ series on May 21, 2027, with [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples). Packs hold 5 cards at ¥230. Booster boxes are on preorder.',
    ),
    'Lightning Impact' => 
    array (
      'slug' => 'lightning-impact',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Lightning Impact (ex★ 拡張パック「イナズマの衝撃」) is one of the three expansions that open the Japanese ex★ series on May 21, 2027, with [Magma Heartbeat](set:magma-heartbeat) and [Aurora Ripples](set:aurora-ripples). Packs hold 5 cards at ¥230. Booster boxes are on preorder.',
    ),
    'Aurora Ripples' => 
    array (
      'slug' => 'aurora-ripples',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Aurora Ripples (ex★ 拡張パック「オーロラの波紋」) is one of the three expansions that open the Japanese ex★ series on May 21, 2027, with [Magma Heartbeat](set:magma-heartbeat) and [Lightning Impact](set:lightning-impact). Packs hold 5 cards at ¥230. Booster boxes are on preorder.',
    ),
  ),
  'pages' => 
  array (
    0 => 
    array (
      'slug' => 'about',
      'title' => 'About {brand}',
      'seo_title' => 'About Us: A Pokémon & One Piece Card Shop in Japan',
      'seo_desc' => 'Toramori is an independent Pokémon and One Piece card shop in Japan. See how we source genuine stock, price for everyone and look after every order.',
      'body' => '**{brand} (トラモリ) is an independent card shop in Japan.** We send Pokémon and One Piece cards, sealed and single, Japanese and English, from our shelf to collectors, players and card shops all over the world.

## Why we started

Buying cards from Japan used to be hard work. You needed a proxy service, a Japanese address, luck in the Pokémon Center lottery, and patience for the extra fees that turned up along the way. We set up {brand} to make it simple: real stock, real prices, one checkout and a parcel that leaves Japan tracked.

## Where the name comes from

In Japanese, tora (虎) means tiger and mori (守) means to guard. A tiger looking after your order is the job we give ourselves, from the moment you click order until the parcel is in your hands.

## What you can count on

- **Genuine cards only.** Our sealed stock comes through Japanese distribution and ships in its factory wrap. Resealed, reprinted or fake items never make it onto our shelf. Read our [authenticity guarantee](page:authenticity).
- **Prices for everyone.** Every visitor sees every price, including the bulk breaks. There is no account to apply for and no trade-only list.
- **Fast, tracked shipping.** Paid orders leave Japan within {hold_hours} hours, and every parcel is covered by our [delivery guarantee](page:delivery-guarantee).
- **No surprises at the door.** Checkout shows the import duty for your country before you pay.

## Who buys from us

Collectors who want Japanese sets the week they come out. Players finishing a deck. Card shops restocking their shelves, online sellers buying by the case, and organisers stocking prize support. Everyone gets the same prices, and the more you buy, the less each unit costs.

## Say hello

Questions about a card, a delivery or a big order? Email [{email}](mailto:{email}) or open the live chat on any page. We reply within {reply_hours} hours.

{company} · {address}',
    ),
    1 => 
    array (
      'slug' => 'wholesale',
      'title' => 'Wholesale and bulk orders',
      'seo_title' => 'Bulk Pokémon & One Piece Cards from Japan for Shops',
      'seo_desc' => 'Buy Pokémon and One Piece cards in bulk from Japan with no application: public price ladders, case quantities, stock held while you pay and tracked delivery.',
      'body' => '**{brand} sells to card shops, online stores, tournament organisers, show vendors and distributors with nothing to apply for.** Every listing shows its minimum quantity, its pack multiple and each price break, so you can cost a full order before you place it.

## Trade terms at a glance

- **Minimum quantity:** set per product. Sealed boxes usually start at the quantity they ship in, often 4 or 6; singles and accessories from 1.
- **Bulk prices:** the unit price falls at each tier shown on the listing and is applied in the cart automatically. Factory cases cost less per box than the same number of loose boxes. See [how our prices work](page:how-we-price).
- **Stock hold:** your items are reserved for {hold_hours} hours from the moment you order, while you pay.
- **Dispatch:** within {hold_hours} hours of payment, tracked, by {standard} ({standard_days}) or {express} ({express_days}).
- **Free shipping:** {standard} is free once the goods come to more than {free_ship}.
- **Payment:** choose at checkout from the methods offered in your country. See [payment methods](page:payment).

## What shops buy from us

- Japanese and English [booster boxes](category:boxes) and [factory cases](page:cases), including new sets on preorder.
- [Elite Trainer Boxes](category:etb), [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes) and [collections](category:premium) for the shelf.
- [Single cards](category:singles) for the display case, with lower prices on playsets.
- [One Piece Card Game](category:onepiece) boxes and starter decks.
- [Sleeves, binders and deck boxes](category:accessories) to sell at the counter.

## Ordering many lines

Switch any shop page to list view to add many products quickly, or send us a list and we will build the order for you: [ask for a quote](page:quote). Standing orders for new releases are welcome.

## Customs and paperwork

Every parcel is declared truthfully with a commercial invoice. Import duty and taxes are paid by the buyer; checkout estimates them for your country, and for US orders by {standard} with goods up to US$2,500 we prepay the duty. Details: [shipping & customs](page:shipping).

## Questions

### Do I need a resale certificate or business account?

No. Anyone can order at the listed prices. Add your company name at checkout if you want it on the invoice.

### Can I get a better price than the top tier?

For quantities past the top tier, mixed pallets or regular orders, [ask for a quote](page:quote) and we will price the whole order.

### Do you ship wholesale orders to my country?

Yes, to almost every country, tracked from Japan. The exact shipping cost appears at checkout.',
    ),
    2 => 
    array (
      'slug' => 'privacy-policy',
      'title' => 'Privacy policy',
      'seo_title' => 'Privacy Policy | Toramori',
      'seo_desc' => 'What personal information Toramori collects when you order or contact us, why we use it, who receives it, how long we keep it and how to see or delete it.',
      'body' => 'This policy explains what personal information {company}, trading as {brand} ("we", "us"), collects through this website, how we use it and the choices you have. Questions go to [{email}](mailto:{email}).

## What we collect

- **When you place an order:** your name, company (if you give one), email address, phone number, delivery address and the items you buy.
- **When you contact us:** what you write in emails, the contact and quote forms, and live chat.
- **Automatically:** the information every browser sends, such as IP address and browser type, and one session cookie that keeps your order basket working. See our [cookie policy](page:cookie-policy).

We never see or store card numbers. Bitcoin payments go straight to our wallet, and other payment methods are handled by the provider you choose.

## How we use it

- To process, pack, ship and support your order, including the customs paperwork international parcels need.
- To answer your messages and quote requests.
- To keep the website working and secure.

We do not sell personal information, and we do not send marketing emails unless you ask for them.

## Who receives it

Only the people needed to deliver your order and run the site: carriers (Japan Post, DHL, FedEx) and customs authorities, the payment provider you choose, our web host, our email provider, and our live chat provider (Tawk.to) if you use the chat.

## How long we keep it

Order records are kept for as long as Japanese accounting and tax rules require. Messages and anything else can be deleted whenever you ask.

## Your rights

Email us to see, correct or delete the personal information we hold about you, or to object to how we use it. We reply within {reply_hours} hours.

## Changes

If this policy changes, this page will show the new version and the date it took effect.',
    ),
    3 => 
    array (
      'slug' => 'terms',
      'title' => 'Terms of sale',
      'seo_title' => 'Terms of Sale | Toramori',
      'seo_desc' => 'The terms for buying from Toramori: prices and currency, stock holds, payment, shipping and import charges, returns, preorders and liability.',
      'body' => 'These terms apply to every order placed with {company} ({brand}) through this website. By placing an order, you accept them.

## Prices and currency

Prices are set in US dollars. Prices shown in other currencies are conversions for convenience; your invoice is in US dollars unless it says otherwise. Bulk prices apply to the quantity of one product in a single order, as shown on its listing.

## Orders and stock holds

When you place an order, the stock is reserved for you for {hold_hours} hours while you pay. Orders still unpaid after that may be cancelled and the stock released. If an item turns out to be unavailable, or was listed at an obviously wrong price, we may cancel it and refund any payment in full.

## Payment

We accept the payment methods shown at checkout for your country, as described on [payment methods](page:payment). Orders ship once payment has cleared.

## Shipping, import charges and risk

Orders ship from Japan with tracking. Delivery times are estimates. The buyer pays import duty, taxes and carrier fees in the destination country, except where checkout states that we prepay them. Lost, damaged, missing and wrong items are covered by our [delivery guarantee](page:delivery-guarantee) if reported within its deadlines.

## Returns and cancellations

You can cancel free of charge before your order ships. Returns are explained on [returns & refunds](page:returns).

## Preorders

Preorders are invoiced when stock is allocated and ship on or soon after release. Release dates are set by the publisher and can change. A preorder we cannot fill is refunded in full. See [preorders](page:preorders).

## Products

Sealed products are sold in their original factory packaging. Packs and boxes contain random cards, and we make no promise about which cards they hold. Photos of singles show the card or a representative copy, as the listing states.

## Trademarks

{brand} is an independent retailer, not affiliated with or endorsed by The Pokémon Company, Nintendo, Creatures, GAME FREAK, Bandai or any other publisher. All trademarks belong to their owners.

## Liability

Our liability for an order is limited to the amount you paid for it, except where the law does not allow such a limit.

## Contact

{company} · {address} · [{email}](mailto:{email})',
    ),
    4 => 
    array (
      'slug' => 'authenticity',
      'title' => 'Authenticity guarantee',
      'seo_title' => 'Authentic Pokémon & One Piece Cards, Guaranteed | Toramori',
      'seo_desc' => 'Everything Toramori sells is genuine: factory-sealed product that is never resealed, singles checked by hand, and graded slabs with certification numbers you can verify.',
      'body' => '**Everything {brand} sells is genuine.** Resealed, reprinted or counterfeit product never enters our stock, and if you ever have a doubt, we put it right.

## Sealed product

- Booster boxes, Elite Trainer Boxes, packs, tins and cases come through Japanese distribution and leave in their original factory packaging, shrink wrap intact. Nothing is opened, weighed or resealed.
- Factory cases ship in the original distributor carton, inside an outer box where the size allows.
- Packs and boxes contain random cards. We make no promise about which cards are inside.

## Single cards

- Every single is checked by hand before it is packed, and ships sleeved, toploaded and sealed against moisture in a rigid mailer.
- Listing photos show the actual card or a representative copy, as the listing says. Want a closer look before you buy? Ask us.

## Graded cards

- Slabs come in the grading company’s original case with the certification number on the label.
- Look the number up on the grader’s own website to confirm the card, the grade and the label.
- Slabs are wrapped and boxed against knocks, and a returned slab is checked against the number we sent.

## If you have any doubt

Email [{email}](mailto:{email}) within 7 days of delivery with your order reference and clear photos, and keep the item exactly as it arrived. If it is not what we sold you, it counts as a wrong item under our [delivery guarantee](page:delivery-guarantee): you choose a replacement or a full refund, and any return shipping is on us.

Checking a card yourself? Read [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).',
    ),
    5 => 
    array (
      'slug' => 'delivery-guarantee',
      'title' => 'Delivery guarantee',
      'seo_title' => 'Delivery Guarantee: Replacement or Full Refund | Toramori',
      'seo_desc' => 'If a Toramori parcel is lost, damaged, short or wrong, you choose a free replacement or a full refund including shipping. What is covered, deadlines and how to claim.',
      'body' => '**Your parcel is our responsibility until it reaches you.** If it goes missing or arrives damaged, short or wrong, you do not deal with the carrier or an insurer. You tell us, you pick a replacement or a full refund, and we do the rest.

## What is covered

- **Lost parcels:** the carrier confirms the loss, or tracking stops and the parcel never arrives.
- **Damage in transit:** the box arrives crushed, torn or wet and the products inside are damaged.
- **Missing items:** something on your order confirmation is not in the parcel.
- **Wrong items:** a different product, language or quantity from what you ordered.
- **Anything not genuine or not factory sealed.** See our [authenticity guarantee](page:authenticity).
- **Shown as delivered but not received**, after the checks below.

## Your choice of remedy

- **Replacement:** we send the affected items again from Japan at our cost, tracked, by the same delivery option, within {hold_hours} hours of approving your claim.
- **Full refund:** we refund the affected items and the shipping you paid on them (the whole order if the parcel was lost) within 5 working days, by the method you paid with.

If an item has sold out, it is refunded in full. You can mix the two: a replacement for one item, a refund for another.

## How to claim

1. Email [{email}](mailto:{email}) with your order reference.
2. Say what went wrong and which items are affected.
3. For damaged, missing or wrong items, attach photos of every side of the outer box with its label, the packing and the items. Keep everything until the claim is settled.
4. We reply within {reply_hours} hours to confirm, or to ask for anything we still need.
5. You choose replacement or refund, and we send it.

## Deadlines

- **Damaged, missing or wrong items:** within 7 days of delivery.
- **Lost parcels:** contact us if the parcel has not arrived 10 working days after the latest delivery estimate, or tracking has not moved for 7 working days. We open a trace that day; if it is still missing 10 working days later, we treat it as lost and you choose your remedy, without waiting for the carrier.
- **Delivered but not received:** check with neighbours, your building’s reception or mailroom and the tracking page for a photo or signature, then contact us within 14 days of the delivery scan.

## What is not covered

- An address that was wrong or incomplete at checkout, or a parcel left uncollected. See [returned to sender](page:shipping#returned-to-sender).
- Parcels refused or returned because import charges were not paid.
- Light shelf wear on sealed boxes from factory and distributor handling, such as a small dent or a crease in the wrap. Not sure? Send photos and ask.
- The cards inside sealed packs and boxes, which are random.
- A delay on its own, if the parcel arrives complete and undamaged. See [delivery times and delays](page:shipping#delivery-times-and-delays).
- A change of mind, which our [returns policy](page:returns) covers.

## Import charges on replacements

Replacements travel with paperwork showing they replace goods you have already paid for. If customs charges you anyway, send us the receipt and we refund it.

## Questions

### Do I have to send damaged goods back?

Usually not: photos are enough. If the carrier asks to inspect them, we tell you and pay for the return.

### Who pays shipping on a replacement?

We do, always.

### Is my order insured?

That is our concern, not yours. The guarantee stands whether or not the carrier pays us.',
    ),
    6 => 
    array (
      'slug' => 'how-we-price',
      'title' => 'How our prices work',
      'seo_title' => 'How Toramori Prices Work: Bulk Tiers, Cases & Preorders',
      'seo_desc' => 'How Toramori sets its prices: bulk tiers on every listing, cheaper factory cases, in-print and out-of-print pricing, preorders, currency and shipping.',
      'body' => '**Every price on {brand} is public, and every price drops as you buy more.** There is no account level, no member price and no code. Here is how it works.

## Bulk tiers

Each product page shows its price ladder. Change the quantity and the lower price applies straight away, in the cart and on the invoice.

- **Most sealed product** (booster boxes, ETBs, bundles, collections): cheaper at **4, 6, 10 and 24** units, up to 15% off.
- **Packs and blisters:** cheaper at **10, 36 and 100**.
- **Higher-value items** (roughly $300 and up): cheaper at **2, 4 and 6**.
- **Single cards:** cheaper per copy when you buy a playset, where the listing shows it.
- **Products packed in multiples**, such as Japanese booster boxes in sixes: the quantity moves in that step, and the tiers follow it.

## Factory cases

A sealed case always costs less per box than the same number of loose boxes, and less again at 2, 4 and 6 cases. Case listings show the price per box. See [sealed cases](page:cases).

## Where the base price comes from

- **In-print products** are priced below their retail price, so a shop buying from us still has a margin.
- **Out-of-print and Japanese products** have no fixed retail price. We price them below the current market, using recent sales as the reference, and review them as the market moves.
- **Single cards** follow recent market prices for the same card, language and condition.
- **Preorders** start from the announced retail price where one exists. See [preorders](page:preorders).

## Currency and shipping

Prices are set in US dollars; other currencies are shown at our current rate as a guide. Shipping is worked out by weight at checkout, and {standard} delivery is free on goods over {free_ship}. For quantities past the top tier, [ask for a quote](page:quote).',
    ),
    7 => 
    array (
      'slug' => 'preorders',
      'title' => 'Preorders',
      'seo_title' => 'Pokémon & One Piece Preorders from Japan | Toramori',
      'seo_desc' => 'How Toramori preorders work: reserve new Japanese and English sets at bulk prices, pay when stock is allocated, ship on release, full refund if we cannot fill it.',
      'body' => '**Preorders let you reserve new sets before they reach the shelves**, at the same bulk prices as everything else. Products open for preorder are marked Preorder in the shop: see [everything on preorder](page:preorder-list).

## How it works

1. Order the quantity you want, as with any product.
2. We confirm your preorder by email. You pay nothing yet.
3. When the publisher allocates stock to us, we allocate it to you and send your invoice.
4. Your order ships from Japan on or soon after the release date, tracked.

## Release dates can move

The Pokémon Company and Bandai set release dates, and they sometimes change them. If that happens, your preorder ships on or soon after the new date, and we email you.

## Allocations

Very popular sets are sometimes allocated in smaller quantities than ordered. If we receive less than expected, preorders are filled in the order they were placed, and anything we cannot fill is cancelled at no cost to you.

## Cancelling

You can cancel a preorder free of charge at any time before it ships: email [{email}](mailto:{email}) with your order reference.',
    ),
    8 => 
    array (
      'slug' => 'editorial-policy',
      'title' => 'Editorial standards',
      'seo_title' => 'Editorial Standards: How Toramori Writes Its Guides',
      'seo_desc' => 'How the Toramori team researches, writes and updates its Pokémon and One Piece card guides, the sources behind the facts and prices, and how to report an error.',
      'body' => 'Our guides are written by the {brand} team, the people who buy, check, pack and ship cards from Japan every working day. This is how we put them together.

## Sources

- **Products, contents and release dates** come from official announcements by The Pokémon Company, Pokémon Center and Bandai. Anything reported but not yet confirmed is labelled that way.
- **Prices and values** come from public market data, such as recent completed sales on major marketplaces and price trackers, checked on the date shown. Card prices move quickly, so treat any figure as a guide, not a quote.
- **Card details** come from the cards themselves, which pass through our hands daily.

## Keeping guides current

Every guide shows when it was last updated. We revisit guides when new sets are announced, when prices change noticeably and when a reader points something out.

## Corrections

Spotted a mistake? Email [{email}](mailto:{email}) with the page and the problem. We check every report and fix confirmed errors quickly.

## Independence

We sell many of the products our guides mention, and the guides link to them, but that does not change what we write. No publisher or other seller pays for or reviews our guides. {company} is independent and not affiliated with The Pokémon Company, Nintendo, Creatures, GAME FREAK or Bandai.',
    ),
    9 => 
    array (
      'slug' => 'buy-with-confidence',
      'title' => 'Buy with confidence',
      'seo_title' => 'Buy Pokémon Cards with Confidence | Toramori',
      'seo_desc' => 'What Toramori promises on every order: genuine sealed product, public prices, stock held while you pay, tracked shipping from Japan and a replacement-or-refund guarantee.',
      'body' => '**Every order comes with the same promises**, whether you buy one single or a case of booster boxes.

## What we promise

- **Genuine product only.** Sealed items leave in their original factory packaging; resealed, reprinted or fake product never enters our stock. [Authenticity guarantee](page:authenticity)
- **The price you see is the price you pay.** Every listing shows its full price ladder to everyone, and checkout shows shipping and an import estimate before you pay. [How our prices work](page:how-we-price)
- **Stock held for you.** Your items are reserved for {hold_hours} hours from the moment you order, while you pay.
- **Tracked from Japan.** Paid orders leave within {hold_hours} hours, tracked door to door. [Track an order](page:track)
- **Problems put right.** Lost, damaged, missing or wrong items: you choose a replacement or a full refund, shipping included. [Delivery guarantee](page:delivery-guarantee)
- **Free cancellation** at any time before your order ships.
- **Safe payment.** We never ask for card details, passwords or wallet keys. [Paying safely](page:secure-payments)
- **Real people.** Email {email} or use the live chat. We reply within {reply_hours} hours.

## No account, no application

You do not need an account or trade approval. Collectors and shops see the same prices and order the same way. [How ordering works](page:how)',
    ),
    10 => 
    array (
      'slug' => 'secure-payments',
      'title' => 'Paying safely',
      'seo_title' => 'Pay Safely: How to Spot a Fake Payment Request | Toramori',
      'seo_desc' => 'How to pay Toramori safely: where real payment details come from, what we will never ask for, and what to do if a payment request looks wrong.',
      'body' => '**Before you send money, make sure the request really comes from {brand}.** These rules never change.

## What we will never do

- Ask for your card number, passwords, one-time codes, wallet seed phrase or private keys.
- Ask you to install software or give anyone remote access to your device.
- Send a different Bitcoin address by email, chat or text.
- Ask you to pay anywhere other than the details on your order page or invoice.

## Where real payment details come from

- **Bitcoin:** the exact amount, our address and a QR code appear on your private order page on this website straight after you order. That page is the only place to take the address from.
- **Every other method:** your invoice and payment details arrive by email from {email} within {reply_hours} hours. Put your order reference on the payment.
- Our order references start with **TM-**. The link to your order page is private, so keep it to yourself.

## If something looks wrong

Do not pay. Open the live chat or write to [{email}](mailto:{email}) and we will tell you whether the request is genuine.

More on [payment methods](page:payment) and our [privacy policy](page:privacy-policy).',
    ),
    11 => 
    array (
      'slug' => 'cookie-policy',
      'title' => 'Cookie policy',
      'seo_title' => 'Cookie Policy | Toramori',
      'seo_desc' => 'The few cookies and browser storage Toramori uses: a session cookie for your order basket, your display choices, and the live chat. No advertising cookies.',
      'body' => 'Cookies are small files a website stores in your browser. {brand} uses as few as possible, and only to make the shop work.

## What we use

- **Session cookie:** keeps your order basket and checkout working while you shop. It expires when the session ends.
- **Currency choice:** remembers the currency you picked for displaying prices.
- **Display choice:** your browser remembers whether you prefer grid or list view on shop pages (stored on your device, never sent to us).

## Live chat

The chat window is provided by Tawk.to, which sets its own cookies so a conversation continues as you move between pages. Our [privacy policy](page:privacy-policy) explains what the chat provider receives.

## No advertising or tracking cookies

We do not use advertising cookies or cross-site tracking. If that ever changes, this page will say so first.

## Managing cookies

You can block or delete cookies in your browser settings. The basket and checkout will not work without the session cookie.',
    ),
    12 => 
    array (
      'slug' => 'accessibility',
      'title' => 'Accessibility',
      'seo_title' => 'Accessibility Statement | Toramori',
      'seo_desc' => 'How the Toramori website is built to work with keyboards, screen readers and zoom, and how to get help if anything stops you from ordering.',
      'body' => 'We want everyone to be able to browse and order from {brand}, whatever device or assistive technology they use.

## What we do

- Every product photo has a text alternative, and prices, stock and delivery details are always written as text.
- Pages use clear headings, labelled form fields and a logical reading order.
- Menus, filters, quantity buttons, tabs and checkout all work with a keyboard, with a visible focus outline.
- Text and buttons meet WCAG contrast ratios, and the layout adapts to small screens and to text zoomed up to 200%.
- If your system asks for reduced motion, the site turns its animations off.

We aim to meet the Web Content Accessibility Guidelines (WCAG) 2.2 at level AA, and we keep improving.

## Need help?

If anything gets in your way, email [{email}](mailto:{email}) or use the live chat, and we will help you place your order. Please tell us what did not work so we can fix it.',
    ),
  ),
  'guides' => 
  array (
    0 => 
    array (
      'slug' => 'japanese-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Japanese vs English Pokémon cards',
      'seo_title' => 'Japanese vs English Pokémon Cards: Which to Buy?',
      'seo_desc' => 'Japanese and English Pokémon cards compared on release dates, print quality, set names, rarity marks and value, to help you choose what to collect.',
      'body' => '**Japanese cards come out first, often months earlier, have fewer cards per pack, use letter codes like SAR and SR for rarity, and are known for sharp printing and good centering. They are the same size as English cards.** English cards are the ones sold in US stores and required at North American tournaments. Many collectors buy both.

## The differences at a glance

-  · Japanese · English

- When sets come out · First, often months ahead · Later, and English sets often combine Japanese releases 
- Cards in a pack · Usually 5 in main sets · 10 
- Rarity marks · Letter codes: C, U, R, RR, AR, SR, SAR, UR · Symbols: circle, diamond, stars 
- Card size · 63 x 88 mm · 63 x 88 mm 
- Allowed at US tournaments · No · Yes 

## Why many collectors choose Japanese

- **Earlier access.** New cards are available in Japan well before they reach US stores. 
- **Print quality.** Consistent centering and clean surfaces make Japanese cards popular for grading. 
- **Sets only Japan gets.** Releases like 151, Terastal Festival ex and 30th Celebration come with their own products and strong hit rates. 
- **Lower box prices.** A Japanese booster box often costs less than an English one, even after shipping. 

## How Japanese sets become English sets

Many English sets are built from one or two Japanese sets. In the Mega Evolution series, for example, English [Phantasmal Flames](set:phantasmal-flames) is based on Japanese [Inferno X](set:inferno-x), [Chaos Rising](set:chaos-rising) on [Ninja Spinner](set:ninja-spinner), [Pitch Black](set:pitch-black) on [Abyss Eye](set:abyss-eye), and [Ascended Heroes](set:ascended-heroes) on [Mega Dream ex](set:mega-dream-ex).

## Common questions

### Are Japanese Pokémon cards worth more than English?

It varies by card. Some Japanese chase cards sell for more than the English version because of print quality, an earlier release or art only Japan got; others sell for less because demand for English cards is larger in the US. Compare the exact version, as explained in our [card value guide](guide:pokemon-card-values).

### Are Japanese Pokémon cards real?

Yes. The Pokémon Company produces official Japanese cards in Japan, where the game started. Fakes exist in every language, so buy from sellers you trust.

### Can I use Japanese cards in the US?

For casual play, yes. Official tournaments in North America require English cards.

Shop Japanese Pokémon cards or English Pokémon cards, priced in US dollars and shipped tracked from Japan.',
    ),
    1 => 
    array (
      'slug' => 'pokemon-card-rarities',
      'updated' => '2026-10-30',
      'title' => 'Pokémon card rarity symbols explained',
      'seo_title' => 'Pokémon Rarity Symbols Explained, Incl. Rainbow Rares',
      'seo_desc' => 'What every Pokémon rarity symbol means, from Common to Special Illustration Rare, plus rainbow rare cards, gold Hyper Rares and the Japanese rarity codes.',
      'body' => '**Check the bottom corner of the card: a circle is Common, a diamond is Uncommon, and stars mark the rarer cards.** In current sets, one black star means Rare, two black stars Double Rare, two silver stars Ultra Rare, one gold star Illustration Rare, two gold stars Special Illustration Rare and three gold stars Hyper Rare.

## The rarity ladder in Scarlet & Violet and Mega Evolution

- Rarity · Symbol · What the card looks like

- Common · ● · Regular card 
- Uncommon · ◆ · Regular card 
- Rare · ★ black · Regular or holo card 
- Double Rare · ★★ black · Pokémon ex with standard artwork 
- Ultra Rare · ★★ silver · Full-art ex or Supporter 
- Illustration Rare · ★ gold · An ordinary Pokémon illustrated across the whole card 
- Special Illustration Rare · ★★ gold · Alternate full-art version of an ex or Supporter 
- Hyper Rare · ★★★ gold · Gold foil card 

The Mega Evolution series adds Mega Hyper Rare above all of these. Some sets also have their own extra rarities, such as ACE SPEC Rares (one per deck) and the Shiny Rares in shiny sets.

## Japanese rarity codes

Instead of stars, Japanese cards use letter codes:

- Code · Stands for · English equivalent

- C / U / R · Common / Uncommon / Rare · The same 
- RR · Double Rare · Standard-art ex 
- AR · Art Rare · Illustration Rare 
- SR · Super Rare · Ultra Rare (full art) 
- SAR · Special Art Rare · Special Illustration Rare 
- UR · Ultra Rare · Hyper Rare (gold) 

See these codes on real cards among our [single cards](category:singles).

## Rainbow rares and older rarities

In the Sun & Moon and Sword & Shield eras, the top rarity was the **Rainbow Rare**: a secret rare printing of a Pokémon-GX, V, VMAX or Trainer in rainbow-colored foil, numbered after the end of the set. Scarlet & Violet replaced them with Special Illustration Rares. In our Sword & Shield sets you will also find Amazing Rares, Radiant Rares, alternate-art secret rares and Trainer Gallery cards.

## What makes a card a secret rare?

A secret rare has a number higher than the set\'s printed total, such as 201/165. Because they fall outside the official list, they are almost always the hardest cards to pull in a set.

## Common questions

### What is the rarest Pokémon card rarity?

In current sets, Special Illustration Rares and Hyper Rares, plus Mega Hyper Rares in Mega Evolution sets. Read more in [the rarest Pokémon cards](guide:rarest-pokemon-cards).

### What does a black star mean on a Pokémon card?

One black star means Rare; two black stars mean Double Rare, used for standard-art Pokémon ex.

### What are rainbow Pokémon cards?

Secret rares printed in rainbow foil during Sun & Moon and Sword & Shield, mostly Pokémon-GX, V, VMAX and Supporter cards.',
    ),
    2 => 
    array (
      'slug' => 'pokemon-card-values',
      'updated' => '2026-10-30',
      'title' => 'How much is my Pokémon card worth?',
      'seo_title' => 'Pokémon Card Value: How Much Is My Card Worth?',
      'seo_desc' => 'How to find a Pokémon card value step by step: what makes cards valuable, raw vs graded prices, where to see real sold prices, and which cards to check.',
      'body' => '**A Pokémon card is worth what the same card, in the same version and condition, has recently sold for.** To find that, identify exactly which card it is (name, set and number), confirm the version (holo, reverse holo or a special stamp), judge the condition honestly, and compare completed sales, not asking prices. Most cards are worth only cents; the money is in full arts, alternate arts, gold cards and vintage holos.

## Value any card in four steps

- **Find the set symbol and card number.** Both are at the bottom of the card, for example 199/165 next to the set symbol. Together with the name, they identify one specific card. Our set pages list every card in number order. 
- **Identify the version.** Holo, reverse holo, Poké Ball or Master Ball pattern, 1st Edition, shadowless and promo stamps all have different prices. 
- **Estimate the condition.** Check the corners and edges, look for scratches on the surface, and see how centered the borders are. Whitening or a crease lowers the value a lot compared with a near-mint copy. 
- **Look up sold prices.** eBay sold listings, TCGplayer\'s market price, PriceCharting and 130point all show real sales. Current listings don\'t tell you much, since sellers can ask any price. 

## What makes a Pokémon card valuable

- Factor · Why it matters

- Rarity · Special Illustration Rares, gold Hyper Rares and secret rares are much harder to find. Our [rarity guide](guide:pokemon-card-rarities) explains the symbols. 
- The Pokémon · Charizard, Pikachu, Umbreon, Gengar, Mew and Eevee sell for more. Compare our [Charizard](cards:charizard-pokemon-cards) and [Umbreon](cards:umbreon-pokemon-cards) pages. 
- Artwork · An eye-catching full-art or alternate-art card sells for more than a standard card of the same Pokémon. 
- Age and edition · Wizards of the Coast cards from 1999 to 2003, especially 1st Edition and shadowless prints, are scarce in good condition. 
- Grade · A PSA 10 can be worth several times the raw card, while a PSA 8 may add little. 
- Language · Japanese cards sometimes sell for more than English and sometimes less, so check both. 

## Raw vs graded value

Price guides show a "raw" price for ungraded cards and separate prices for PSA 10, PSA 9 and lower grades. PSA charges about $25 to $80 or more per card in 2026, so it is only worth grading when the graded price is clearly higher than the raw value plus the fees. Our [grading cost guide](guide:how-much-does-it-cost-to-grade-a-pokemon-card) has the details.

## Cards worth checking

When going through a collection, check full art and alternate art cards, gold cards, 1st Edition and shadowless Base Set holos, Gold Stars, Shining and Crystal cards from the early 2000s, event and contest promos, and modern chase cards from sets like 151, Evolving Skies and Prismatic Evolutions. Our single cards show live US dollar prices for more than 9,000 Pokémon cards.

## Common questions

### How do I know if my Pokémon card is worth money?

Start with the rarity symbol and the style of the card. Stars, full-art designs, gold cards and special stamps are worth looking up. Then search for the exact name and number in sold listings.

### Are old Pokémon cards worth anything?

Some are worth a lot. Holos from the 1999 Base Set, Jungle and Fossil, 1st Edition prints and early promos can be valuable in good condition, while commons from those sets usually sell for a few dollars at most. Our [vintage card guide](guide:vintage-pokemon-cards) covers this in detail.

### What is TCGplayer\'s market price?

An average of recent completed sales on TCGplayer for that card and condition. It is reliable for raw cards; for expensive cards, also look at the latest individual sales.

### Are Japanese and English cards worth the same?

Not always. Some Japanese chase cards sell for more because of print quality and earlier release, others for less. Check each language separately; see [Japanese vs English cards](guide:japanese-pokemon-cards).',
    ),
    3 => 
    array (
      'slug' => 'best-pokemon-packs-to-buy',
      'updated' => '2026-10-30',
      'title' => 'The best Pokémon packs to buy in 2026',
      'seo_title' => 'Best Pokémon Packs to Buy in 2026, Ranked',
      'seo_desc' => 'The best Pokémon packs to buy in 2026, ranked by chase cards, pull rates and cost per pack, whether you plan to open them, collect or keep them sealed.',
      'body' => '**If you collect, 151, Prismatic Evolutions and Evolving Skies are the strongest sets to buy in 2026. If you want new cards to rip, open the current Mega Evolution sets: Phantasmal Flames, Ascended Heroes, Perfect Order, Chaos Rising and Pitch Black.** Opening more than a few packs? A sealed booster box is almost always cheaper per pack.

## Our ranking

- Rank · Set · What makes it worth buying

- 1 · [151](set:151) · All of the original 151 Pokémon, with Charizard, Blastoise, Venusaur, Mew and Mewtwo as the chase. The Japanese version adds Poké Ball and Master Ball pattern cards for every Pokémon. 
- 2 · [Prismatic Evolutions](set:prismatic-evolutions) · Every Eeveelution gets a Special Illustration Rare, and Umbreon ex leads the way. 
- 3 · [Evolving Skies](set:evolving-skies) · Home of the Umbreon, Rayquaza and Dragonite alternate arts. It is older and pricier, but the chase is legendary. 
- 4 · [Ascended Heroes](set:ascended-heroes) · A big Mega Evolution special set with 13 Mega Evolution ex, among them Mega Dragonite ex. 
- 5 · [Phantasmal Flames](set:phantasmal-flames) · Mega Charizard X ex is the card everyone wants. 
- 6 · [Pitch Black](set:pitch-black), [Chaos Rising](set:chaos-rising), [Perfect Order](set:perfect-order) · The newest Mega Evolution sets, with Mega Darkrai ex, Mega Greninja ex and Mega Zygarde ex. 

## Boxes versus loose packs

Pack for pack, a sealed booster box costs less than buying the same number of loose packs. It also removes the risk of weighed or searched packs, and it keeps its value if you leave it sealed. Stores and resellers save even more by buying boxes by the case. See our [booster boxes](category:boxes) and [booster packs](cards:pokemon-booster-packs-and-blisters), priced in the open with bulk breaks for everyone.

## Japanese or English packs?

A Japanese main-set pack normally has 5 cards, comes out months earlier and is valued for its print quality, and Japanese special sets such as 151 and Terastal Festival ex are known for good hit rates per box. English packs have 10 cards and are the version US stores and tournaments use. Read our [Japanese vs English comparison](guide:japanese-pokemon-cards) for the details.

## Open it or keep it sealed?

For opening, choose a set with lots of affordable Illustration Rares so most boxes feel rewarding. For keeping sealed, popular special sets with big chase cards have held their value best. There are no guarantees, so buy sets you will enjoy.

## Common questions

### What is the best pack to buy right now?

151 or Prismatic Evolutions if you collect; the most recent Mega Evolution set if you want the newest cards.

### Are booster boxes cheaper than packs?

Yes. A sealed box nearly always costs less per pack.

### Which packs have the best pulls?

Japanese special sets have a reputation for strong hits per box. In English, special sets with long secret rare lists give you more chances at a chase card, but every pack is still random.',
    ),
    4 => 
    array (
      'slug' => 'how-to-tell-if-a-pokemon-card-is-fake',
      'updated' => '2026-10-30',
      'title' => 'How to tell if a Pokémon card is fake',
      'seo_title' => 'How to Tell If a Pokémon Card Is Fake: 9 Checks',
      'seo_desc' => 'How to spot a fake Pokémon card: the light test, fonts and spelling, the card back, texture, holo pattern, and the signs of fake sealed product.',
      'body' => '**The best test is a comparison: hold the card you are unsure about next to one you know is genuine.** Fakes usually show themselves through the wrong font or a spelling mistake, colors that are too pale or too strong, a back in the wrong shade, a smooth surface where a real card has texture, a shiny and flimsy feel, and light passing straight through. One check alone isn\'t proof, so use several.

## Nine checks, quickest first

- What to check · Genuine card · Common fake

- Font and spelling · The right typeface, with the é in Pokémon · Wrong font, typos, odd attack names or damage numbers 
- Color · Deep and accurate · Washed out, oversaturated or blurry 
- The back · Several shades of blue with a crisp swirl · A flat or purple-tinged blue, slightly off-center 
- Light test (phone flashlight) · Dark middle layer, little light gets through · Lights up 
- Texture · Fingerprint-like ridges on full arts, Illustration Rares and gold cards · Smooth 
- Holo · The pattern moves as you tilt the card · A flat rainbow shine over the whole card 
- Thickness and feel · Stiff · Thinner, shinier and easy to bend 
- Edge · A thin dark line through the middle · No line 
- Details · Set symbol, number, rarity and HP match the official list · Something doesn\'t match. Check against our [set pages](page:sets). 

Avoid the "rip test". Tearing a card does show its inner layer, but the card is destroyed.

## Fake singles and sealed product

- **The biggest red flag is a price far below the market.** A booster box at half the usual price is very rarely real. 
- **Look closely at the shrink wrap.** English boxes have Poké Ball logos along the factory seams. Loose, bubbled or heat-shrunk wrap suggests the box was resealed. 
- **Japanese singles** are often faked. Buy from sellers who show the exact card in real photos. 
- **Chinese writing doesn\'t mean a card is fake:** there are official Simplified Chinese sets. Read about [Chinese Pokémon cards](guide:chinese-pokemon-cards). 

## How to buy safely

Buy from established shops and sellers with a clear returns policy, and for expensive singles choose cards graded by PSA, CGC or Beckett, so you can check the certification number. All the sealed product we sell comes in untouched factory packaging, and each of our PSA graded cards has a certification number you can look up. Our [authenticity guarantee](page:authenticity) explains what happens if you ever have doubts.

## Common questions

### How can I be sure my card is genuine?

Compare it with a card you know is real: the font, color, back, texture and thickness should all match. If you are still unsure about a valuable card, have it graded.

### Are fake cards worth anything?

No, collectors don\'t value them, and selling a fake as genuine is illegal.

### Do fake Pokémon cards feel different?

Usually, yes. They tend to be shinier, thinner and bend more easily.',
    ),
    5 => 
    array (
      'slug' => 'where-to-buy-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Where can I buy Pokémon cards?',
      'seo_title' => 'Where to Buy Pokémon Cards: Stores & Online',
      'seo_desc' => 'Where to buy Pokémon cards: Target, Walmart, Costco, GameStop, Best Buy, Amazon, CVS and Dollar Tree compared, plus buying direct from Japan.',
      'body' => '**You can buy Pokémon cards at major US chains (Target, Walmart, Costco, GameStop, Best Buy, Walgreens, CVS, Dollar General and Dollar Tree), at local card shops, from the official Pokémon Center website, and from online card stores and marketplaces.** The chains have the lowest retail prices but sell out first. Card shops and online stores have the biggest selection, including singles, Japanese product and older sets.

## Where to buy, compared

- Store · Good for · Downsides

- [Target](guide:pokemon-cards-at-target) · New sets at retail price, online drops · Sells out fast, purchase limits 
- [Walmart](guide:pokemon-cards-at-walmart) · Packs, blisters, ETBs and tins · Overpriced third-party sellers online 
- [Costco](guide:pokemon-cards-at-costco) · Discounted bundles of several products · Small range, membership needed 
- GameStop, Best Buy · New releases and pre-orders · Limited stock 
- Walgreens, CVS, Dollar General, Dollar Tree · Single packs and small boxes · Older or random stock, and some searched packs 
- Amazon, eBay · Almost everything, including older sets · Third-party prices and a risk of resealed product 
- Pokémon Center online · Exclusive ETBs and merchandise · Queues and instant sell-outs for big releases 
- [Local card shops](guide:pokemon-card-shops-near-me) · Singles, events, advice and trade-ins · Prices vary from shop to shop 
- Online card stores like Toramori · Complete checklists, singles, Japanese product and case prices · Check delivery times and the returns policy 

## Japanese and hard-to-find cards

US chains only sell English products, so for Japanese booster boxes, Japanese singles and older sets you need a specialist store. Toramori ships from Japan to the US and worldwide with Japan Post, DHL or FedEx tracking. Start with our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) or [single cards](category:singles).

## How to pay less

- Compare the price per pack: a sealed booster box almost always beats blisters and loose packs. 
- Don\'t panic-buy far above retail in launch week; prices usually settle. 
- Want one specific card? Buy the single, which is nearly always cheaper than opening packs to find it. 
- Check that sealed product is really factory sealed. Our guide to [spotting fakes and resealed product](guide:how-to-tell-if-a-pokemon-card-is-fake) shows how. 

## Common questions

### Where can I buy Pokémon cards near me?

Start with Target, Walmart, GameStop and local card shops. Search "card shop near me" on Google Maps, or use the Play! Pokémon event locator to find stores that run Pokémon events.

### Where are Pokémon cards cheapest?

For retail prices, Target, Walmart and Costco bundles. Per pack, a sealed booster box. For one particular card, buying the single.

### Do Dollar Tree and CVS sell Pokémon cards?

Often, mainly single packs or small boxes, and stock varies a lot from store to store.',
    ),
    6 => 
    array (
      'slug' => 'pokemon-card-price-checker',
      'updated' => '2026-10-30',
      'title' => 'How to check Pokémon card prices',
      'seo_title' => 'Pokémon Card Prices: How to Check Any Card',
      'seo_desc' => 'How to check Pokémon card prices fast: use sold listings, compare raw and graded copies, read price guides correctly, and see live prices on 13,000 cards.',
      'body' => '**Look up the card\'s exact name and number on TCGplayer, PriceCharting or eBay\'s sold listings, and read the price for the same version and condition as yours.** Only recent completed sales matter; asking prices are just hopes.

## Free tools for checking prices

- Tool · Use it for · What you get

- TCGplayer · Ungraded cards · The largest US marketplace for singles, with a market price based on recent sales. 
- eBay sold listings · Graded and rare versions · Search for the card, then filter by "Sold items". 
- PriceCharting · Comparing raw and graded · Raw and graded prices next to each other, plus price history charts. 
- 130point · True eBay prices · eBay sales including accepted best offers, which eBay itself doesn\'t show. 
- PSA Auction Prices Realized · PSA slabs · Past sales broken down by grade. 
- Scanner apps · Quick look-ups · Apps like the TCGplayer app and Collectr identify a card from a photo. See our [comparison of scanner apps](guide:pokemon-card-scanner). 

## Five mistakes to avoid

- **Checking the wrong version.** Reverse holo and Master Ball pattern cards have different prices from the standard card. 
- **Checking the wrong language.** Japanese and English cards are separate markets. 
- **Ignoring condition.** Near Mint and Lightly Played can differ by half the price or more, and Damaged is lower still. 
- **Relying on one sale.** One sale can be an outlier, so look at three to five recent ones. 
- **Leaving out fees.** Selling through a marketplace typically costs about 10–16% of the sale price. 

## Prices on our site

Each card we stock shows its price, and every set page lists its singles in number order with prices alongside. Start with the newest sets, [Perfect Order](set:perfect-order), [Chaos Rising](set:chaos-rising), [Pitch Black](set:pitch-black), [Ascended Heroes](set:ascended-heroes) and [Phantasmal Flames](set:phantasmal-flames), or favorites like [151](set:151) and [Evolving Skies](set:evolving-skies). Use the currency switch at the top of the page to see prices in another currency.

## Common questions

### What is the most accurate Pokémon card price checker?

TCGplayer\'s market price for ungraded English cards; eBay sold listings and 130point for graded and rare cards. For anything valuable, compare more than one source.

### Why do price guides give different numbers?

They use different sales data. TCGplayer uses its own marketplace, PriceCharting combines several sources and eBay includes auctions. All of them lag behind a fast-moving market.

### How fast do Pokémon card prices change?

Popular new sets can change every day for the first few weeks, while older cards change slowly. Check again on the day you buy or sell.',
    ),
    7 => 
    array (
      'slug' => 'how-to-grade-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'How to grade Pokémon cards, step by step',
      'seo_title' => 'How to Grade Pokémon Cards: Step-by-Step Guide',
      'seo_desc' => 'How to get Pokémon cards graded: choose PSA, CGC or Beckett, check centering, corners and surface, submit online, pack safely and track turnaround.',
      'body' => '**In short: choose a grading company (PSA, CGC or Beckett), check your card carefully, create an account and an online submission, pick a service tier that suits the card\'s value, put the card in a penny sleeve and card saver, and ship it with tracking.** The grader checks the card is genuine, gives it a score from 1 to 10 and returns it sealed in a slab.

## Step 1: Choose a grading company

- Grader · Best known for

- PSA · The most popular for Pokémon, and PSA 10s usually sell for the highest prices. 
- CGC · Lower fees, plus a "Pristine 10" grade above Gem Mint 10; popular for modern cards. 
- Beckett (BGS) · Separate subgrades for centering, corners, edges and surface; a Black Label 10 is the hardest grade to get. 
- TAG and others · Newer graders that provide detailed scoring reports. 

## Step 2: Check the card

- **Centering:** compare the borders left to right and top to bottom. A PSA 10 allows only a small difference on the front. 
- **Corners:** look for whitening or rounded corners under a bright light. 
- **Edges:** inspect the back edges for white flecks, known as silvering. 
- **Surface:** tilt the card in the light to find scratches, print lines, dents and fingerprints. 

Only send cards that look nearly perfect, unless you just want them authenticated rather than valued.

## Step 3: Set up the submission

Create an account on the grader\'s website, start a submission and add each card with its year, set, number, name and declared value. Then pick a tier. The declared value decides which tiers you can use and how the return shipment is insured. Current prices are in our [grading cost guide](guide:how-much-does-it-cost-to-grade-a-pokemon-card).

## Step 4: Pack the cards properly

- Put each card in a new penny sleeve and then a semi-rigid card saver. PSA asks for no toploaders. 
- Stack the cards between two pieces of cardboard and secure them with a rubber band. 
- Pack them in a padded box with the printed submission form, and ship with tracking and insurance. 

## Step 5: Track the order and see your grades

You can follow progress online. Turnaround depends on the tier: a few days on expensive express tiers, several weeks on value tiers. Cards come back in tamper-evident slabs with a label and a certification number you can check on the grader\'s website.

## Grading Japanese cards

PSA, CGC and Beckett all grade Japanese Pokémon cards, and many collectors choose Japanese cards for grading because of their print quality and centering. Our Japanese singles ship from Japan.

## Common questions

### How do I get cards graded?

Pick a grading company, submit online, send the cards with the printed form, and they return in slabs.

### Can a local card shop grade cards for me?

Some local shops collect customers\' cards and send them in bulk for a fee, which can save you the membership and shipping costs.

### Which company is best for Pokémon cards?

PSA for resale value, CGC for lower cost, Beckett for subgrades.',
    ),
    8 => 
    array (
      'slug' => 'how-much-does-it-cost-to-grade-a-pokemon-card',
      'updated' => '2026-10-30',
      'title' => 'How much does it cost to grade a Pokémon card?',
      'seo_title' => 'How Much Does It Cost to Grade a Pokémon Card?',
      'seo_desc' => 'The cost to grade a Pokémon card at PSA, CGC and Beckett in 2026: fees by service tier, shipping both ways, and when grading is worth paying for.',
      'body' => '**At PSA in 2026, plan on about $25 to $80 per card depending on the service tier, plus shipping to and from the grader.** PSA Value Bulk is $24.99 a card (Collectors Club members only), Value is $32.99 and Regular is $79.99. CGC\'s trading card grading starts at $15 a card for Bulk. Express and faster tiers cost more and are priced by the card\'s value.

## PSA prices (from February 10, 2026)

- Service tier · Price per card · Estimated turnaround

- Value Bulk (Collectors Club members) · $24.99 · Slowest 
- Value · $32.99 · Slow 
- Value Plus · $49.99 · 45 business days 
- Value Max · $64.99 · 35 business days 
- Regular · $79.99 · 25 business days 
- Express and above · Based on declared value · Quicker 

Source: PSA, "An Update on Pricing and Services" (February 2026). Each tier has a maximum declared value, so more valuable cards must go in a higher tier. Fees change, so check psacard.com before you submit.

## CGC prices (from January 6, 2026)

- Service tier · Price per card

- Bulk · $15 
- Economy · $18 
- Standard · $55 
- Express · $100 
- WalkThrough · $300 

Source: CGC, "CGC Price Updates 2026", for submissions from the US.

## The other costs

- Shipping to the grader · A padded box, sent tracked and insured 
- Shipping back · Charged by the grader and insured at your declared value 
- Upcharges · Applied if the card grades above the value you declared 
- Membership · Needed for bulk tiers such as PSA Collectors Club 
- Supplies · Penny sleeves and semi-rigid card savers 

All in, a single modern card sent through one of PSA\'s cheaper tiers typically costs $40–60 including shipping. Putting several cards in one shipment spreads that shipping cost.

## When is grading worth it?

Only when the graded card, after all the costs, is worth clearly more than the raw card. That usually means a valuable card in near-perfect condition, where PSA 10 copies sell for far more than ungraded ones. For many modern cards, a PSA 8 or 9 adds little to the raw price. Check recent sales by grade first; our [card value guide](guide:pokemon-card-values) shows you how. Or skip the wait and buy cards already graded: see our PSA graded Pokémon cards and PSA 10 cards.

## Common questions

### How much does PSA charge for a Pokémon card?

From February 2026: $24.99 per card for Value Bulk (members only), $32.99 for Value and up to $79.99 for Regular, before shipping.

### What is the cheapest way to grade?

Use a bulk tier, CGC Bulk at $15 or PSA Value Bulk at $24.99, and send several cards together.

### How long does PSA grading take?

PSA estimates 25 business days for Regular, 35 for Value Max and 45 for Value Plus, and the cheapest tiers take longest. Actual times vary.

Ready to submit? Follow our [step-by-step guide to grading](guide:how-to-grade-pokemon-cards).',
    ),
    9 => 
    array (
      'slug' => 'most-expensive-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'The most expensive Pokémon cards ever sold',
      'seo_title' => 'Most Expensive Pokémon Cards Ever Sold (2026)',
      'seo_desc' => 'The most expensive Pokémon cards ever sold, ranked by price with grade, auction house and date, and the four things every record card has in common.',
      'body' => 'In short: **the most expensive Pokémon card is the PSA 10 Pikachu Illustrator consigned by Logan Paul to Goldin, which sold for $16,492,000 including buyer\'s premium on February 16, 2026.** It is the highest auction price ever paid for any trading card. The other top sales are contest and tournament prize cards, Gold Star cards and graded 1st Edition Charizards.

This list covers public sales reported up to October 2026, including buyer\'s premium where the auction house published it. Prices move fast, so treat it as a snapshot rather than a final ranking.

## The biggest Pokémon card sales

- Price · Card · Grade · Where and when

- $16,492,000 · Pikachu Illustrator, prize from the 1998 illustration contest · PSA 10 · Goldin, February 2026 
- $8.4 million (reported) · "Raincoat" Pikachu, promo from the 2015 Pokémon Art Academy contest · Not published · September 2026 
- $3.72 million · Mudkip by Daisuke Ochiai, promo from the 2015 Pokémon Art Academy contest · PSA 10 (reported) · Fanatics Collect, September 2026 
- $3,000,000 · Trophy Pikachu "No. 1 Trainer", 1997–98 tournament prize · PSA 9 · eBay, September 2025 
- About $1.7 million (reported) · Trophy Pikachu "No. 3 Trainer" (Bronze) · PSA 10 · 2026 
- $550,000 · 1st Edition Base Set Charizard #4 · PSA 10 · Heritage Auctions, December 2025 

"Reported" means only one outlet covered the sale. Sources are listed at the end of this page.

## Why the Pikachu Illustrator is worth $16.5 million

The Pikachu Illustrator was never in a booster pack. The Japanese magazine CoroCoro Comic awarded it as a prize in a 1998 illustration contest. The artwork is by Atsuko Nishida, the original designer of Pikachu, and the card says "Illustrator" where other cards say "Trainer". Only 39 were given out. Logan Paul bought the only PSA 10 copy for $5,275,000 in 2021, and both that purchase and the 2026 sale are in Guinness World Records. Read the full story in Logan Paul\'s Pikachu Illustrator.

## What record-breaking cards have in common

- **Tiny print runs.** Prize cards like the Illustrator, the Trophy Pikachus and the Art Academy promos exist in dozens of copies, a few hundred at most. 
- **A high grade.** For a well-known card, a PSA 10 can be worth several times a PSA 9. The population report, which shows how many copies exist at each grade, affects the price more than anything else. 
- **A popular Pokémon.** Charizard and Pikachu are the most collected Pokémon, and almost any card featuring them sells for a premium. 
- **Nostalgia.** Most adult collectors grew up opening the 1999 1st Edition Base Set, which keeps demand strong. 

## Chase cards for a normal budget

You don\'t need millions to own a real chase card. Special Illustration Rares and gold Hyper Rares from [151](set:151), [Prismatic Evolutions](set:prismatic-evolutions) and [Evolving Skies](set:evolving-skies) sell for hundreds to thousands of dollars. See current prices on our [Charizard](cards:charizard-pokemon-cards), [Pikachu](cards:pikachu-pokemon-cards), [Umbreon](cards:umbreon-pokemon-cards) and [PSA graded](cards:psa-graded-pokemon-cards) pages.

## Common questions

### What is the most expensive Pokémon card?

Logan Paul\'s PSA 10 Pikachu Illustrator, sold for $16,492,000 at Goldin on February 16, 2026, the auction record for any trading card.

### What is the most expensive Charizard card?

The best-known is the 1st Edition Base Set Charizard. A PSA 10 sold for $550,000 at Heritage Auctions in December 2025, and higher prices were reported during 2026. Prize and error Charizards, such as the 1995 Topsun Charizard, have also sold for hundreds of thousands.

### How much is a 1st Edition Charizard worth?

It depends almost entirely on the grade: thousands of dollars in low grades, tens to hundreds of thousands at PSA 9, and over half a million at PSA 10. Always check recent sales at the same grade.

### Can modern Pokémon cards be valuable?

Yes. Popular Special Illustration Rares and alternate arts sell for more than $1,000 ungraded and much more at PSA 10, particularly Charizard, Pikachu and Umbreon. Our [card value guide](guide:pokemon-card-values) shows how to check.

## Sources

- [Guinness World Records on the Pikachu Illustrator record sale (February 2026)](https://www.guinnessworldrecords.com/news/2026/2/logan-pauls-rare-pokemon-card-becomes-most-expensive-ever-sold-in-record-setting-auction) 
- [Wargamer on the Raincoat Pikachu sale (September 2026)](https://www.wargamer.com/pokemon-trading-card-game/raincoat-pikachu-big-sale) 
- [Sole Retriever\'s recap of the Fanatics Collect September Premier Auction (September 2026)](https://www.soleretriever.com/news/articles/fanatics-september-premier-auction-recap-cooper-flagg-rare-pokemon-cards-sell-for-millions) 
- [Wargamer on the $3 million Trophy Pikachu No. 1 Trainer (September 2025)](https://www.wargamer.com/pokemon-trading-card-game/trophy-no-1-3-million) 
- [Cllct on the $550,000 PSA 10 1st Edition Charizard](https://cllct.com/sports-collectibles/sports-cards/rare-1st-edition-charizard-pokemon-card-sells-for-record-550k)',
    ),
    10 => 
    array (
      'slug' => 'rarest-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'The rarest Pokémon cards in the world',
      'seo_title' => 'Rarest Pokémon Cards in the World, Explained',
      'seo_desc' => 'The rarest Pokémon cards in the world: trophy cards, contest prizes, tiny print runs and Gold Stars, and why the rarest card is not always the priciest.',
      'body' => 'Ask most collectors and they will say **the rarest Pokémon card is the Pikachu Illustrator, with only 39 copies, all awarded as contest prizes in 1998.** Tournament trophy cards like the No. 1 Trainer are also contenders, since only a handful of champions received them. None of the cards on this list came from a booster pack.

Rarity and price are different things. Rarity is about how many copies exist; price is about how many people want one. Most cards here are both rare and valuable, but some obscure promos are scarcer than famous chase cards and still sell for less.

## The rarest Pokémon cards ever made

- Card · Year · How people got one

- Pikachu Illustrator · 1998 · Prize in a CoroCoro Comic illustration contest, with 39 awarded. The most famous card in the hobby. 
- Trophy Pikachu (Gold No. 1, Silver No. 2, Bronze No. 3 Trainer) · 1997–98 · Given to the top players at early Japanese tournaments; only a few of each exist. 
- Pokémon Art Academy promos · 2015 · Winning contest artwork printed in very small numbers, including the "Raincoat" Pikachu and Daisuke Ochiai\'s Mudkip. 
- Tropical Mega Battle and World Championships trophies · Various · Prizes for players at international events, such as Tropical Wind. 
- Prerelease Raichu · 1999 · A Base Set Raichu stamped "Prerelease", believed to be just a few test prints. 
- Pokémon Snap contest cards · 1999 · Japanese prize cards printed with the winners\' own photographs. 
- Staff and judge promos · Various · Versions stamped "Staff" for event workers, printed in much smaller numbers than the normal promo. 

## Gold Star cards

From 2004 to 2007, in the EX era, the hardest card to pull was a Gold Star: a shiny-colored Pokémon marked with a gold star next to its name, found roughly once in every several booster boxes. The Charizard, Rayquaza, Umbreon and Espeon Gold Stars are the most wanted, and PSA 10 copies have sold for six figures and more in 2026. Today\'s gold Hyper Rares and shiny cards carry on that tradition.

## The hardest cards to pull from current sets

In sets you can still open, the rarest cards sit at the top of each set\'s rarity ladder:

- **Special Illustration Rares (SAR in Japan).** Full alternate artwork; finding one specific card can take several boxes. 
- **Hyper Rares and Mega Hyper Rares.** The gold cards, and the highest tier in the Mega Evolution series. 
- **Master Ball pattern reverse holos.** In Japanese [151](set:151) and in [Prismatic Evolutions](set:prismatic-evolutions), they are far scarcer than the Poké Ball versions. 

Our [guide to rarity symbols](guide:pokemon-card-rarities) explains each symbol, and you can browse the rare cards we have in our [single cards](category:singles).

## Common questions

### What is the rarest Pokémon card in the world?

Usually the Pikachu Illustrator, with 39 copies from 1998. Trophy cards like the No. 1 Trainer exist in even smaller numbers, but they were made in several versions.

### What is the rarest Pokémon card you can pull from a pack?

From vintage sets, Gold Stars and 1st Edition holos. From modern sets, each set\'s Special Illustration Rares, gold Hyper Rares and Master Ball pattern cards.

### Are all rare Pokémon cards valuable?

No. A card needs both scarcity and demand, so a rare card of an unpopular Pokémon can sell for less than a common printing of a favorite. Read [what makes Pokémon cards valuable](guide:pokemon-card-values).',
    ),
    11 => 
    array (
      'slug' => 'coolest-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'The best Pokémon cards to collect in 2026',
      'seo_title' => 'Best Pokémon Cards to Collect in 2026',
      'seo_desc' => 'Which Pokémon cards are worth collecting in 2026? Today’s chase cards, affordable art cards, cute favorites and vintage classics, and why each stands out.',
      'body' => '**The cards collectors keep coming back to have three things in common: a much-loved Pokémon, outstanding artwork and real scarcity.** That leads to the Special Illustration Rares of Charizard, Pikachu, Umbreon and Gengar, the Evolving Skies alternate arts, the 151 chase cards and the original Base Set holos. Here is our shortlist, grouped by what you want from your collection.

## Today\'s chase cards

- Card · Found in · Why collectors want it

- Charizard ex Special Illustration Rares · [151](set:151), [Obsidian Flames](set:obsidian-flames) · Charizard demand combined with superb art. See every Charizard card. 
- Umbreon ex SIR and the Umbreon VMAX alternate art · [Prismatic Evolutions](set:prismatic-evolutions), [Evolving Skies](set:evolving-skies) · Collectors\' favorite Eeveelution. See our [Umbreon cards](cards:umbreon-pokemon-cards). 
- Pikachu ex Special Illustration Rares · [Surging Sparks](set:surging-sparks) and the Mega Evolution sets · The mascot at its finest. See our [Pikachu cards](cards:pikachu-pokemon-cards). 
- Mega Pokémon ex and Mega Hyper Rares · The Mega Evolution series · The latest cards to chase. See our [Japanese Mega Evolution sets](set:mega-evolution). 

## Affordable art cards

Illustration Rares show everyday Pokémon in full-card scenes and usually cost a fraction of the headline chase cards, so many collectors fill entire binders with them. Good places to start are the Illustration Rares from 151, Paldea Evolved and Prismatic Evolutions, the Trainer Gallery, and the Galarian Gallery in Crown Zenith. See what we have among our [single cards](category:singles).

## Classic cards

- **The 1999 Base Set holos:** Charizard, Blastoise and Venusaur. Read more in our [vintage card guide](guide:vintage-pokemon-cards). 
- **Gold Star cards** from the EX era, 2004 to 2007. 
- **Shining and Crystal cards** from the Neo and e-Card eras. 

## Great cards on a small budget

Poké Ball and Master Ball pattern reverse holos, Illustration Rares of lesser-known Pokémon and Japanese printings of popular cards often cost far less than the big names. Sort any set page by price to find them.

## Common questions

### What is the best Pokémon card ever?

By price, the Pikachu Illustrator. For a card you can actually buy, a clean Charizard or Umbreon Special Illustration Rare.

### What should I collect?

Pick a theme you enjoy, such as a single Pokémon, a set or an illustrator, and collect its full art and Illustration Rare versions. A themed collection usually stays rewarding longer than a random pile.

### Which Pokémon cards are the cutest?

Illustration Rares of small Pokémon like Pikachu, Eevee, Snorlax and Bulbasaur. Have a look at our [Eevee](cards:eevee-pokemon-cards), [Snorlax](cards:snorlax-pokemon-cards) and [Bulbasaur](cards:bulbasaur-pokemon-cards) pages.',
    ),
    12 => 
    array (
      'slug' => 'vintage-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Vintage Pokémon cards: a collector’s guide',
      'seo_title' => 'Vintage Pokémon Cards: A Guide to the WOTC Era',
      'seo_desc' => 'Vintage Pokémon cards from Base Set, Jungle and Fossil through the Wizards of the Coast era: which old cards are valuable and how to collect them.',
      'body' => '**"Vintage" usually means the Wizards of the Coast cards from 1999 to 2003, starting with Base Set, and often the e-Card and EX era cards that followed.** Base Set arrived in US stores on January 9, 1999, with 102 cards, and its holos, especially Charizard, Blastoise and Venusaur, are the best-known Pokémon cards ever made.

## Wizards of the Coast era sets

- Set · Year · Notes

- Base Set · 1999 · 102 cards including the first 16 holos (Base Set 2 came in 2000) 
- Jungle, Fossil · 1999 · The first two expansions 
- Team Rocket · 2000 · Brought in Dark Pokémon 
- Gym Heroes, Gym Challenge · 2000 · Pokémon belonging to the Gym Leaders 
- Neo Genesis to Neo Destiny · 2000–2002 · Gold and Silver Pokémon, plus Shining Pokémon 
- Legendary Collection · 2002 · A reprint set 
- Expedition, Aquapolis, Skyridge (e-Card) · 2002–2003 · Crystal Pokémon 

In 2003 Nintendo took over the English card game through what is now The Pokémon Company International, starting the EX era and its Gold Star cards.

## Which old Pokémon cards are valuable

- High-grade Base Set holos, Charizard above all. 
- Any 1st Edition card (read our [1st Edition guide](guide:first-edition-pokemon-cards)). 
- Shadowless Base Set cards. 
- Shining Pokémon (Neo), Crystal Pokémon (Skyridge, Aquapolis) and Gold Stars (EX era). 
- Japanese vintage cards, including the "No Rarity" Base Set and early promos. 

Condition is everything: a near-mint holo can be worth ten times as much as a heavily played copy. Our guides to [card values](guide:pokemon-card-values) and [grading](guide:how-to-grade-pokemon-cards) explain how to judge condition.

## How to collect vintage today

For expensive vintage cards, buy graded so the authenticity and condition are confirmed. Reprints are another good way in: the 2021 Celebrations Classic Collection and the 2023 Pokémon TCG Classic boxes brought back favorites from Base Set. See our [Celebrations](set:celebrations) and [Pokémon TCG Classic](set:pokemon-tcg-classic) cards and our [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards).

## Common questions

### How many cards are in the original Base Set?

102 cards, including 16 holo rares.

### Are old Pokémon cards worth money?

Holos, 1st Edition and shadowless cards in good condition can be. Played commons from the same era usually sell for a few dollars or less.

### Which Pokémon cards count as vintage?

Most collectors mean cards from 1999 to 2003, the Wizards of the Coast era, and many also include the EX era up to 2007.',
    ),
    13 => 
    array (
      'slug' => 'first-edition-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'How to identify 1st Edition Pokémon cards',
      'seo_title' => '1st Edition Pokémon Cards: How to Spot Them',
      'seo_desc' => 'How to recognize 1st Edition Pokémon cards by the stamp, which sets had a 1st Edition print run, how shadowless cards differ, and what they are worth.',
      'body' => '**Check the left side of the card, just under the picture: 1st Edition cards have a small black "Edition 1" stamp in that spot.** 1st Edition was the first print run of the early Wizards of the Coast sets, from Base Set in 1999 to Neo Destiny in 2002, and these cards sell for much more than the Unlimited prints that came later.

## Which sets had a 1st Edition run

- Year · Sets

- 1999 · Base Set, Jungle, Fossil 
- 2000 · Team Rocket, Gym Heroes, Gym Challenge 
- 2000–2002 · Neo Genesis, Neo Discovery, Neo Revelation, Neo Destiny 

Base Set 2 and Legendary Collection never had a 1st Edition print, and the stamp disappeared from English cards when the Wizards of the Coast era ended.

## The three Base Set printings

- **1st Edition:** has the stamp and no shadow next to the art box. The rarest printing. 
- **Shadowless:** no stamp, and no shadow along the right side of the art box. An early print that is scarcer than Unlimited. 
- **Unlimited:** the main print run, with a shadow on the art box and no stamp. 

## What they are worth

Value depends on the card and, most of all, its grade. A 1st Edition common can sell for a few dollars, while holos such as Charizard, Blastoise and Venusaur range from thousands to hundreds of thousands. In December 2025, a PSA 10 1st Edition Base Set Charizard sold for $550,000 at Heritage Auctions. See [the most expensive Pokémon cards](guide:most-expensive-pokemon-cards) and our [vintage guide](guide:vintage-pokemon-cards) for more.

## First prints in Japan

Japanese cards follow different rules. Some Japanese sets from the XY and Sun & Moon eras carry a small "1st Edition" mark on the first print run, and the first printing of the Japanese Base Set has no rarity symbol at all. These "No Rarity" cards are collected in their own right.

## Common questions

### How can I tell if my card is 1st Edition?

Look for the black "Edition 1" stamp on the left, directly below the artwork.

### Are all 1st Edition cards valuable?

No. Many commons and uncommons are worth little; the money is in holos and popular Pokémon in good condition.',
    ),
    14 => 
    array (
      'slug' => 'how-to-read-a-pokemon-card',
      'updated' => '2026-10-30',
      'title' => 'How to read a Pokémon card',
      'seo_title' => 'How to Read a Pokémon Card: Every Symbol Explained',
      'seo_desc' => 'What every part of a Pokémon card means: HP, type, attacks, weakness, retreat cost, set symbol, card number, rarity symbol and regulation mark.',
      'body' => '**Work down the card from the top: the stage and name, the HP and type, the artwork, then any Abilities and attacks with their Energy costs and damage, and finally weakness, resistance and retreat cost.** The fine print at the bottom shows the illustrator, the set symbol, the card number, the rarity and the regulation mark.

## The top of the card

- Stage · Basic, Stage 1 or Stage 2. Evolved Pokémon also show which Pokémon they evolve from. 
- Name · Can include a tag like ex, V or VMAX, or the word Mega. These Pokémon give up extra Prize cards when they are Knocked Out. 
- HP · The amount of damage the Pokémon can take. 
- Type · Shown by the Energy symbol in the corner: Grass, Fire, Water, Lightning, Psychic, Fighting, Darkness, Metal, Dragon or Colorless. 

## Attacks and Abilities

Each attack shows the Energy it needs on the left, its name in the middle, the damage on the right and any effect in the text below. A plus or times sign next to the damage means it can go up or down. Abilities are not attacks, and in most cases using one doesn\'t end your turn.

## Weakness, resistance and retreat cost

- **Weakness:** attacks of that type do double damage. 
- **Resistance:** attacks of that type do less damage, usually 30 less. 
- **Retreat cost:** how many Energy you must discard to move this Pokémon to the Bench. 

## The fine print collectors check

- **Illustrator:** the name of the artist. Many collectors follow favorite illustrators. 
- **Set symbol:** tells you which set the card is from. Modern cards also show a set code such as SV2a or MEW. 
- **Card number:** printed like 199/165. If the first number is higher than the second, the card is a secret rare. 
- **Rarity:** a circle, diamond or stars, or letter codes such as SAR and SR on Japanese cards. Our [guide to rarities](guide:pokemon-card-rarities) explains each one. 
- **Regulation mark:** a letter in a small box (G, H, I and so on) that determines whether the card can be used in Standard tournaments. 

You can look up a card by its set and number on our [set pages](page:sets), where singles are listed in card-number order with a price.

## Trainer and Energy cards

A Trainer card says at the top whether it is an Item, Supporter, Stadium or Pokémon Tool, and its effect is in the text box. Energy is either basic Energy of one type or Special Energy with an extra effect.

## Common questions

### What does HP mean on a Pokémon card?

Hit Points: how much damage the Pokémon can take before it is Knocked Out.

### Where do I find the card number?

In the bottom left or bottom right corner, next to the set symbol, written like 025/165.

### What is the letter in the bottom corner?

The regulation mark, which decides which cards are allowed in Standard each season.',
    ),
    15 => 
    array (
      'slug' => 'how-to-play-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'How to play Pokémon cards: a beginner’s guide',
      'seo_title' => 'How to Play Pokémon Cards: Rules for Beginners',
      'seo_desc' => 'Learn to play Pokémon cards: the 60-card deck, setup, what you can do on each turn, attacking, Prize cards and the three ways to win a game.',
      'body' => '**Both players use a 60-card deck. On each turn you attach Energy to your Pokémon and use it to attack the other player\'s Active Pokémon. Every time you knock one out, you take one of your six Prize cards.** You win by taking your last Prize card, by knocking out your opponent\'s last Pokémon in play, or when your opponent has no card to draw at the start of their turn.

## What you need

- Two decks of 60 cards. A pre-built deck is the easiest way to start: see our [decks and collections](category:premium). 
- Damage counters, a coin and markers for Special Conditions. Most decks and Elite Trainer Boxes come with them. 

## The three kinds of card

- Card · Its job

- Pokémon · Basic Pokémon go straight into play; Stage 1 and Stage 2 Pokémon evolve from them. 
- Energy · Attached to Pokémon to power their attacks.  
- Trainer · Items, Supporters, Stadiums and Pokémon Tools that let you draw, search your deck and swap Pokémon.  

## Setting up a game

- Shake hands and flip a coin to decide who goes first. 
- Shuffle your decks and each draw seven cards. 
- Put one Basic Pokémon face down as your Active Pokémon and up to five more face down on your Bench. If you have no Basic Pokémon, show your hand, shuffle it into your deck and draw seven again; your opponent may draw an extra card. 
- Place the top six cards of your deck face down as your Prize cards. 
- Flip your Pokémon face up and start playing. 

## What happens on a turn

- **Draw a card.** 
- **Do any of these, in any order:** put Basic Pokémon on your Bench; evolve Pokémon that didn\'t come into play this turn; attach one Energy card from your hand; play as many Items as you like; play one Supporter; play one Stadium; use Abilities; and retreat your Active Pokémon once by paying its retreat cost. 
- **Attack**, if your Active Pokémon has the Energy it needs. Attacking ends your turn. The player who goes first can\'t attack or play a Supporter on the first turn of the game. 

## Damage and Knock Outs

Put damage counters on the Defending Pokémon to match the attack\'s damage. If the Defending Pokémon is weak to the attacker\'s type, the damage doubles; resistance reduces it. When the damage equals or exceeds its HP, that Pokémon is Knocked Out, and its owner moves a Benched Pokémon into the Active Spot. The attacker takes one Prize card, two for most Pokémon ex and V, and three for some VMAX and Mega Pokémon ex.

## Special Conditions

Asleep, Burned, Confused, Paralyzed and Poisoned only affect the Active Pokémon. They go away when the Pokémon moves to the Bench or evolves.

## Common questions

### How many cards are in a Pokémon deck?

Exactly 60, with no more than four copies of any card with the same name, except basic Energy.

### How many Prize cards does each player have?

Six. Take your last one and you win.

### Can you attack on the first turn?

Only if you go second; the first player can\'t attack on their first turn.

### What is the quickest way to learn?

Play a few games using two pre-built decks, then practice in the free Pokémon TCG Live app. When you are ready, local stores host Play! Pokémon events: see [how to find a card shop near you](guide:pokemon-card-shops-near-me).',
    ),
    16 => 
    array (
      'slug' => 'banned-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Banned Pokémon cards: tournament bans and recalled art',
      'seo_title' => 'Banned Pokémon Cards: Ban List & Recalled Cards',
      'seo_desc' => 'Which Pokémon cards are banned from tournaments, which were changed or withdrawn over their artwork, and whether a ban makes a card worth more.',
      'body' => '**When collectors say a Pokémon card is "banned", they mean one of two things.** Either the card is not allowed in official tournaments because it is too powerful or slows games to a crawl, or it was changed or taken off sale because of its artwork or text. In both cases the card is a real, collectible card.

## Cards banned in Expanded

The Expanded format accepts cards back to Black & White, so it needs a ban list to stay balanced. These cards are on it:

- Series · Cards on the ban list

- Black & White · Archeops (Noble Victories), Sableye (Dark Explorers), Ghetsis (Plasma Freeze) 
- XY · Red Card (XY), Lysandre\'s Trump Card (Phantom Forces), Shaymin-EX (Roaring Skies), Forest of Giant Plants and Hex Maniac (Ancient Origins), Delinquent and Puzzle of Time (BREAKpoint) 
- Sun & Moon · Marshadow (Shining Legends), Oranguru (Ultra Prism), Chip-Chip Ice Axe and Lt. Surge\'s Strategy (Unbroken Bonds), Reset Stamp (Unified Minds), Jessie & James (Hidden Fates), Island Challenge Amulet (Cosmic Eclipse) 
- Sword & Shield · Scoop Up Net (Rebel Clash), Medicham V (Evolving Skies) 

The Standard format rarely needs bans, because older cards rotate out each year. The official list is published on pokemon.com and does change, so check it before you enter an event.

## Cards changed or withdrawn over their artwork

A handful of cards, most of them from the early years, had their art or name altered, or were withdrawn altogether. Collectors enjoy the stories behind them, and the original printings are sought after. The same reasons can explain why a Japanese card and its English version sometimes look different.

## Common questions

### Is a banned card worth more?

A ban alone doesn\'t raise the price; rarity and demand still decide value. Cards that were altered or withdrawn can be worth more because fewer copies exist.

### Can I play banned cards?

In casual games with friends, yes. In official tournaments, no.

### Why do cards get banned?

To stop combos that make games unfair or drag them out, for example cards that effectively give one player extra turns or lock the other player out of the game.

Putting a deck together? Read [how to play the Pokémon TCG](guide:how-to-play-pokemon-cards) and browse our [single cards](category:singles).',
    ),
    17 => 
    array (
      'slug' => 'pokemon-card-size',
      'updated' => '2026-10-30',
      'title' => 'Pokémon card size: the exact dimensions',
      'seo_title' => 'Pokémon Card Size in Inches and mm, With Sleeve Sizes',
      'seo_desc' => 'Pokémon card size: 2.5 x 3.5 inches or 63 x 88 mm. Which sleeves, toploaders and binders fit, Japanese vs English cards, and jumbo card sizes.',
      'body' => '**A Pokémon card is 63 x 88 millimeters, about 2.5 x 3.5 inches (2.48 x 3.46 in exactly).** Every Pokémon card is this size, whatever the language: Japanese, English, Chinese or Korean. Cards are about 0.3 mm thick with rounded corners, and Magic: The Gathering, the One Piece Card Game and most sports cards share the same standard size.

## Key measurements

- Item · Millimeters · Inches

- Pokémon card · 63 x 88 · 2.5 x 3.5 (2.48 x 3.46) 
- Card thickness · about 0.3 · about 0.012 
- Standard sleeve · about 66 x 91 · about 2.6 x 3.6 
- Perfect-fit inner sleeve · about 64 x 89 · about 2.5 x 3.5 
- Standard toploader · about 76 x 101 · 3 x 4 
- "Japanese size" sleeve (for Yu-Gi-Oh!) · about 62 x 89, too narrow · about 2.4 x 3.5 
- PSA slab · about 84 x 137 · about 3.3 x 5.4 

## Are Japanese Pokémon cards smaller?

No. The confusion comes from sleeves: "Japanese size" sleeves are made for Yu-Gi-Oh! cards, which are 59 x 86 mm, and a Pokémon card won\'t fit in one. Japanese Pokémon cards are exactly 63 x 88 mm, so standard sleeves, toploaders and binders fit them. Our [Japanese vs English guide](guide:japanese-pokemon-cards) explains the other differences.

## Choosing protection that fits

- **Standard sleeves (66 x 91 mm):** for decks and everyday storage. We sell Pokémon card sleeves, including Japanese Pokémon Center designs. 
- **Perfect-fit sleeves (64 x 89 mm):** go on first, under a standard sleeve, when double-sleeving a valuable card. 
- **3 x 4 inch toploaders** and magnetic one-touch cases: for shipping and display. See toploaders and card holders. 
- **9-pocket binders:** hold nine standard cards per page. See card binders. 

## Jumbo Pokémon cards

Jumbo cards are oversized display promos that can\'t be used in play. They range from slightly bigger than normal to around 6 x 8 inches or more, and need an oversized sleeve or a frame. English jumbo cards mostly come in premium collection boxes. 

## Graded slabs

A PSA slab measures about 3.3 x 5.4 inches. Protect it with slab sleeves or bumpers made for that grading company\'s case.

## Common questions

### What size is a Pokémon card in inches?

2.5 x 3.5 inches, or 2.48 x 3.46 inches exactly.

### What size is a Pokémon card in centimeters?

6.3 x 8.8 cm.

### What size sleeves fit Pokémon cards?

Standard sleeves of about 66 x 91 mm, with 64 x 89 mm perfect-fit sleeves inside if you double-sleeve.

### What size toploader fits a Pokémon card?

A standard 3 x 4 inch toploader fits a sleeved Pokémon card.',
    ),
    18 => 
    array (
      'slug' => 'pokemon-card-database',
      'updated' => '2026-10-30',
      'title' => 'Pokémon card database: every set we carry',
      'seo_title' => 'Pokémon Card Database: Sets, Codes & Card Lists',
      'seo_desc' => 'A Pokémon card database of Japanese and English sets with set codes, release order and full card lists with prices for more than 13,000 cards.',
      'body' => '**Our set pages cover every Japanese and English Pokémon set we stock.** Each one lists its sealed products and its single cards in number order, with a price next to each. Pick a set below, or search for a card by name or number using the search bar.

## Mega Evolution series (2025–2026)

**Japanese sets:** [30th Celebration (M6a)](set:30th-celebration), [Storm Emeralda (M6)](set:storm-emeralda), [Abyss Eye (M5)](set:abyss-eye), [Ninja Spinner (M4)](set:ninja-spinner), [Nihil Zero (M3)](set:nihil-zero), [Mega Dream ex (M2a)](set:mega-dream-ex), [Inferno X (M2)](set:inferno-x).

**English sets:** [Pitch Black](set:pitch-black), [Chaos Rising](set:chaos-rising), [Perfect Order](set:perfect-order), [Ascended Heroes](set:ascended-heroes), [Phantasmal Flames](set:phantasmal-flames), Mega Evolution base set.

All Mega Evolution sets: [Mega Evolution series](set:mega-evolution).

## Scarlet & Violet series (2023–2025)

**Japanese sets:** [151 (SV2a)](set:151), [Terastal Festival ex (SV8a)](set:terastal-festival-ex).

**English sets:** [White Flare](set:white-flare), [Black Bolt](set:black-bolt), [Destined Rivals](set:destined-rivals), [Journey Together](set:journey-together), [Prismatic Evolutions](set:prismatic-evolutions), [Surging Sparks](set:surging-sparks), [Stellar Crown](set:stellar-crown), [Shrouded Fable](set:shrouded-fable), [Twilight Masquerade](set:twilight-masquerade), [Temporal Forces](set:temporal-forces), [Paldean Fates](set:paldean-fates), [Paradox Rift](set:paradox-rift), [Obsidian Flames](set:obsidian-flames), [Paldea Evolved](set:paldea-evolved), Scarlet & Violet base set.

All Scarlet & Violet sets: [Scarlet & Violet series](set:scarlet-violet).

## Sword & Shield series (2020–2023)

[Crown Zenith](set:crown-zenith), [Silver Tempest](set:silver-tempest), [Lost Origin](set:lost-origin), Pokémon GO, [Astral Radiance](set:astral-radiance), [Brilliant Stars](set:brilliant-stars), [Fusion Strike](set:fusion-strike), [Celebrations](set:celebrations), [Evolving Skies](set:evolving-skies), [Chilling Reign](set:chilling-reign), [Battle Styles](set:battle-styles), [Shining Fates](set:shining-fates), [Vivid Voltage](set:vivid-voltage), [Champion\'s Path](set:champions-path), [Darkness Ablaze](set:darkness-ablaze), [Rebel Clash](set:rebel-clash), Sword & Shield base set.

All Sword & Shield sets: Sword & Shield series. Every set we carry is on our [complete list of sets](page:sets).

## How set codes work

A Japanese set code such as SV2a or M4 combines the series (SV for Scarlet & Violet, S for Sword & Shield, M for Mega Evolution), the release number, and sometimes a lowercase letter that marks a special set. English cards use a three-letter set code instead, plus a regulation mark letter for tournament play.

## Want the video game Pokédex instead?

For game stats, moves and evolutions, Pokémon Database (pokemondb.net) and Bulbapedia are the best places to look. This database covers the trading card game.

## Common questions

### What is the best Pokémon card database?

For complete card lists, the official Pokémon TCG card database and fan wikis like Bulbapedia. For card lists with prices and cards you can buy, our [set pages](page:sets).

### How do I find out which set my card is from?

Check the set symbol and card number at the bottom of the card, then look for the match on our [set pages](page:sets).',
    ),
    19 => 
    array (
      'slug' => 'pokemon-card-scanner',
      'updated' => '2026-10-30',
      'title' => 'Pokémon card scanner apps compared',
      'seo_title' => 'Best Pokémon Card Scanner Apps, Compared',
      'seo_desc' => 'How Pokémon card scanner apps identify cards and prices, how much you can trust them, and how to double-check any scanned value in three steps.',
      'body' => '**A scanner app identifies a card from your phone camera and shows its market price. The best-known free options are the TCGplayer app, Collectr, Ludex and Pokellector.** They are excellent for sorting through bulk quickly, but they often get the exact version wrong (reverse holo, pattern, promo stamp), so double-check anything valuable yourself.

## The most popular apps

- App · Best for · Worth knowing

- TCGplayer app · Buying and selling on TCGplayer · Free on iOS and Android, with prices from TCGplayer sales 
- Collectr · Tracking the value of a collection · Free basic version, several games, paid analytics 
- Ludex · Sports cards and Pokémon together · Limited number of free scans 
- Pokellector · Completing sets and keeping wishlists · Mainly a checklist app with a scanner added 

Features and prices change often, so check the app store listing before paying for anything.

## Where scanner apps make mistakes

They usually identify the right card but the wrong version. To a camera, the standard card, the reverse holo and the Master Ball pattern look almost the same, yet their prices can differ tenfold. Even lighting, a flat card and a dark background give better results.

## Check a scanned price in three steps

- Read the card number and set symbol from the card itself. 
- Confirm the version: holo, reverse holo, pattern, stamp and language. 
- Look at recent sold listings in the same condition; our [guide to checking prices](guide:pokemon-card-price-checker) shows how. 

Every card we stock shows its price, and our [set pages](page:sets) list cards in number order, which makes it quick to confirm a scan.

## Common questions

### What is the best Pokémon card scanner?

The TCGplayer app for quick prices and Collectr for tracking a collection. Neither replaces checking sold prices for valuable cards.

### Are Pokémon card scanner apps free?

Most offer a free version and charge for larger collections or extra features.',
    ),
    20 => 
    array (
      'slug' => 'where-to-sell-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Where to sell Pokémon cards',
      'seo_title' => 'Where to Sell Pokémon Cards for the Most Money',
      'seo_desc' => 'Where to sell Pokémon cards: local shops, card shows, eBay, TCGplayer, Whatnot and auction houses compared on payout, fees and speed.',
      'body' => '**For valuable cards, selling them yourself on eBay or TCGplayer gets you the most money, and auction houses are best for very valuable slabs. A local card shop or a vendor at a card show is the quickest and easiest option, usually paying about 50–70% of market value.** On eBay and TCGplayer, expect fees of about 13–16% of the sale price.

## Ways to sell, compared

- Where to sell · What you receive · Best for

- eBay · Market price minus about 13–16% in fees · Graded cards and rare versions 
- TCGplayer · Market price minus about 13% · Lots of raw singles 
- Whatnot (live auctions) · Auction price minus about 11% · Sellers who livestream 
- Auction houses (Goldin, Heritage, Fanatics Collect) · Final price minus seller fees · Very valuable graded cards 
- Local card shop · About 50–70% of market value in cash, more in store credit · Selling fast without shipping 
- Card shows · Varies and is negotiable · Selling a whole binder in one day 
- Facebook groups · Market price minus payment fees · Local and community sales 

Fee estimates as of 2026; check each platform for its current fees.

## Before you list

- Identify each card exactly and check recent sold prices (see our [card value guide](guide:pokemon-card-values)). 
- Separate the valuable cards from the bulk, and sell the bulk as one lot. 
- Decide whether to get any cards graded first; see [how much grading costs](guide:how-much-does-it-cost-to-grade-a-pokemon-card). 
- Take clear photos of the front and back, and describe the condition honestly. 

## Common questions

### Where can I sell Pokémon cards near me?

At local card shops and card shows. Call ahead to check they are buying and what they pay.

### What is the best website to sell Pokémon cards?

eBay for graded and rare cards, TCGplayer for raw singles.

### How much do card shops pay for Pokémon cards?

Usually 50–70% of market value in cash, and often more in store credit.',
    ),
    21 => 
    array (
      'slug' => 'pokemon-card-shops-near-me',
      'updated' => '2026-10-30',
      'title' => 'How to find Pokémon cards near you',
      'seo_title' => 'Pokémon Cards Near Me: How to Find a Card Shop',
      'seo_desc' => 'Pokémon cards near me: how to find a local card shop with real stock, what makes a good store, and where to buy when your local shop sells out.',
      'body' => '**Search Google Maps for "card shop" or "TCG store", use the official Play! Pokémon event locator to find stores that run Pokémon events, and ask in local Pokémon TCG Facebook groups and Discord servers.** Local game stores sell singles, sealed product and accessories, and many also buy cards and host weekly leagues.

## Four ways to find a store

- **Google Maps:** search "Pokémon card shop", "TCG store" and "game store", and read what reviewers say. 
- **The Play! Pokémon event locator:** found on pokemon.com, it lists stores that run official leagues, prereleases and tournaments. 
- **Local groups:** city Facebook groups and Discord servers know which stores have stock and which price fairly. 
- **Card shows:** many store owners have tables at shows. Read [finding Pokémon card shows near you](guide:pokemon-card-shows-near-me). 

## What a good card shop looks like

- Singles priced near market value. 
- Fair sealed prices year-round, not only once the hype has passed. 
- A clear policy on buying and trading cards. 
- Regular events, prereleases and a friendly community. 

## If your local shop has sold out

Buy online. Every card we list shows its stock and price, and orders ship tracked from Japan to the US and worldwide. List view on any shop page lets you add many items quickly.

## Store owners: stock up here

Stores can buy sealed product by the case and singles in volume at open quantity prices, with no application. See our [wholesale terms](page:wholesale) and [sealed cases](page:cases).

## Common questions

### How do I find a Pokémon card shop near me?

Search Google Maps for card or game stores and use the Play! Pokémon event locator on pokemon.com.

### Do card shops buy Pokémon cards?

Many do, usually paying 50–70% of market value in cash and more in store credit. Our [guide to selling cards](guide:where-to-sell-pokemon-cards) compares your options.

### Will my local shop have stock?

Most stock current sets and singles, but new releases sell out quickly. Call ahead on release days.',
    ),
    22 => 
    array (
      'slug' => 'pokemon-card-shows-near-me',
      'updated' => '2026-10-30',
      'title' => 'How to find Pokémon card shows near you',
      'seo_title' => 'Pokémon Card Shows Near Me: Find One & Buy Safely',
      'seo_desc' => 'How to find Pokémon card shows near you in the US, what to bring, how to check prices at the show, and how to buy, sell and trade safely.',
      'body' => '**Search Facebook Events and Instagram for "card show" plus your city, check card show listing sites and convention calendars, and ask your local card shop.** Big multi-day shows such as Collect-A-Con tour several US cities every year, and many towns have a smaller monthly show.

## Where to hear about shows

- Facebook Events and local collector groups 
- Instagram accounts of show organizers and vendors 
- Card show calendar websites and convention listings 
- The notice board or Discord of your local card shop 

## What to bring

- Cash, plus a payment app as backup 
- Your phone to check sold prices (see [how to check card prices](guide:pokemon-card-price-checker)) 
- A trade binder with cards sleeved and in toploaders 
- A small flashlight to check condition 

## How to deal safely

- Base prices on recent sales, not on what sellers are asking. 
- Take raw cards out of their sleeves to check the corners, edges and surface. 
- Buy expensive cards graded, and check the certification number. 
- Vendors buying your cards will offer a percentage of market value, so visit several tables. 

## Selling at a show

A vendor table can sell a lot of stock in one weekend. Many vendors buy sealed product and singles in bulk ahead of a show; see our [wholesale terms](page:wholesale).

## Common questions

### How do I find a Pokémon card show near me?

Search Facebook Events for "card show" in your area, follow local organizers and ask at your card shop.

### Are card shows a good place to buy?

Yes, especially for singles and slabs you can inspect in person, and prices are often negotiable.',
    ),
    23 => 
    array (
      'slug' => 'mew-mewtwo-arceus-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'The best Mew, Mewtwo and Arceus cards',
      'seo_title' => 'Best Mew, Mewtwo & Arceus Pokémon Cards',
      'seo_desc' => 'From the Ancient Mew movie promo to today’s Special Illustration Rares: the Mew, Mewtwo and Arceus cards collectors want most, and why.',
      'body' => '**The cards to know are the Ancient Mew movie promo from 2000, the 1999 Base Set Mewtwo holo, the Gold Star Mew from EX Dragon Frontiers, the 151 Mew ex Special Illustration Rare, and the gold and alternate-art Arceus VSTAR cards from Brilliant Stars and Crown Zenith.**

## Mew

- Card · What makes it special

- Ancient Mew (2000) · Given out with Pokémon: The Movie 2000 and printed in a strange "ancient" script. Famous and inexpensive, since millions were made. 
- Gold Star Mew (EX Dragon Frontiers) · One of the most valuable cards of the EX era. 
- Mew ex Special Illustration Rare (151) · The Mew collectors chase today, in both Japanese and English. 
- Mew VMAX alternate art (Fusion Strike) · A much-loved card from Sword & Shield. 

Browse our [Mew cards](cards:mew-pokemon-cards).

## Mewtwo

- Card · What makes it special

- Base Set Mewtwo holo (1999) · One of the first 16 holo cards ever printed. 
- Mewtwo from 151 and Mewtwo ex from the 30th Celebration sets · The Mewtwo cards modern collectors chase. 
- Mewtwo VSTAR (Pokémon GO, Crown Zenith) · Popular cards from the Sword & Shield era. 

Browse our [Mewtwo cards](cards:mewtwo-pokemon-cards).

## Arceus

- Card · What makes it special

- Arceus VSTAR (Brilliant Stars) · A tournament favorite, printed in regular, rainbow and gold versions. 
- Gold Arceus VSTAR (Crown Zenith Galarian Gallery) · Among the best cards in the set. 
- Arceus LV.X (Platinum era) · The classic Arceus card to chase. 

Browse our [Arceus cards](cards:arceus-pokemon-cards).

## Common questions

### Is the Ancient Mew card worth anything?

Ungraded copies sell for very little because so many exist. PSA 10 copies and the rare error versions are worth more.

### What is the most valuable Mew card?

Of the cards most collectors can actually buy, the Gold Star Mew and high-grade 151 Mew ex Special Illustration Rares.',
    ),
    24 => 
    array (
      'slug' => 'halloween-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Pokémon Halloween cards and Trick or Trade',
      'seo_title' => 'Pokémon Halloween Cards: Trick or Trade Explained',
      'seo_desc' => 'Pokémon Halloween cards explained: the Trick or Trade BOOster Bundles, the pumpkin stamp, which cards came in each year and what they are worth.',
      'body' => '**In 2022, 2023 and 2024, Pokémon released Trick or Trade BOOster Bundles for Halloween: bags of mini packs with three cards each, made to hand out instead of candy.** Each card has a small Pikachu jack-o\'-lantern stamp printed on the artwork.

## What came in each year

- Year · Bundle size · The cards

- 2022 · 40 three-card mini packs · 30 cards from Sword & Shield sets, including 10 holos 
- 2023 · 50 three-card mini packs · 30 cards, with the first Scarlet & Violet cards, including 10 holos 
- 2024 · 35 three-card mini packs · 30 cards, with all 10 holos in Cosmos holofoil 

Larger 120-pack bundles were also sold. Gengar, Pikachu and Mimikyu are pictured on the bags and are the cards people want most. There was no new bundle in 2025; instead, Play! Pokémon stores ran "Pokéween" events in October with a stamped Spiritomb promo.

## Why they are collected

All the cards are reprints with their original set symbols and numbers, but the Halloween stamp makes each one a separate version. Most singles are worth very little, and the holo Gengar from each year is usually the top card. Complete stamped sets and sealed bundles from earlier years are what collectors really look for.

## Spooky cards all year round

Ghost types fit the season in any month. Browse our [Gengar cards](cards:gengar-pokemon-cards), or the eerie full arts in [Twilight Masquerade](set:twilight-masquerade) and [Shrouded Fable](set:shrouded-fable).

## Common questions

### Are Trick or Trade cards valuable?

Most sell for well under a dollar. Holos, especially Gengar, sell for a few dollars, and sealed bundles keep their value better.

### How do I know a card is from Trick or Trade?

Look for the little Pikachu jack-o\'-lantern stamp on the artwork.

### Will there be a bundle this year?

Keep an eye on The Pokémon Company\'s announcements in late summer, when Halloween products are usually revealed.',
    ),
    25 => 
    array (
      'slug' => 'chinese-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Chinese Pokémon cards: the official sets',
      'seo_title' => 'Official Chinese Pokémon Cards Explained',
      'seo_desc' => 'Are Chinese Pokémon cards real? The official Simplified and Traditional Chinese sets, how they differ from Japanese and English, and how to spot fakes.',
      'body' => '**Yes, official Chinese Pokémon cards exist. The Pokémon Company publishes a Simplified Chinese Pokémon TCG for mainland China, with its own sets and products, and Traditional Chinese cards for Taiwan and Hong Kong.** Many counterfeits are also made in China, which causes the confusion, but official Chinese cards are made to the same size and print standard as Japanese and English ones.

## Simplified vs Traditional Chinese

-  · Simplified Chinese · Traditional Chinese

- Sold in · Mainland China · Taiwan and Hong Kong 
- Set structure · Frequently its own set names and line-up · Usually mirrors the Japanese sets 
- Products only found here · Slim booster boxes, gift sets and more · Fewer 

## What draws collectors to them

- Products and promos that were never released in another language. 
- Often a lower price per pack than Japanese or English product. 
- A growing market for graded Chinese cards. 

Our Chinese Pokémon products include Simplified Chinese booster boxes and display sets.

## Official cards vs fakes

Because so many fakes come from China, people sometimes call any counterfeit a "Chinese card". The real differences:

- Official cards have correct, consistent Chinese text, proper card backs, quality card stock and sealed retail packaging with official logos. 
- Fakes mix languages, have spelling errors (in English too), use the wrong fonts and are printed on thin, glossy stock. 

Use the full checklist in [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).

## Common questions

### Are Chinese Pokémon cards real?

The official Simplified and Traditional Chinese cards are. Cheap cards with garbled English and typos are not.

### Are Chinese cards valuable?

Official ones can be. They usually sell for less than the Japanese or English version of the same card, but rare China-only promos and graded chase cards command good prices.

### Can I play with Chinese cards?

In casual games, yes. Official events in each region use that region\'s language.',
    ),
    26 => 
    array (
      'slug' => 'korean-pokemon-cards',
      'updated' => '2026-10-30',
      'title' => 'Korean Pokémon cards explained',
      'seo_title' => 'Korean Pokémon Cards: Are They Real and Worth It?',
      'seo_desc' => 'Korean Pokémon cards explained: the official Korean releases, how they compare with Japanese and English cards, prices, and how to spot fakes.',
      'body' => '**Korean Pokémon cards are real, official cards produced for South Korea.** Modern Korean sets closely follow the Japanese releases, with Korean text, the same card size and similar print quality, and they usually cost less than Japanese or English cards.

## Korean cards compared

- Sets · Recent Korean sets generally match the Japanese releases, including special sets like 151. 
- Size · 63 x 88 mm, the same as cards in every other language. 
- Price · Korean boxes and singles are usually much cheaper than Japanese or English ones. 
- Demand · Lower outside Korea, so values are smaller and prices harder to research. 

## Are they worth collecting?

Korean cards are a low-cost way to open sets with Japanese-style art and chase cards, and some collectors love them for their own sake. For resale, though, Japanese and English cards have much bigger markets in the US. If value is your goal, compare the same card in each language first; our [card value guide](guide:pokemon-card-values) explains how.

## Checking Korean cards for fakes

Use the same checks as for any language: font and spelling, the color of the back, texture on full arts, thickness and the light test. See [how to tell if a Pokémon card is fake](guide:how-to-tell-if-a-pokemon-card-is-fake).

## Our stock

Toramori doesn\'t currently sell Korean cards. If you like the Japanese-style sets, take a look at our [Japanese Pokémon booster boxes](cards:japanese-pokemon-booster-boxes), shipped from Japan, or read [Japanese vs English Pokémon cards](guide:japanese-pokemon-cards).

## Common questions

### Are Korean Pokémon cards real?

Yes. Official Korean cards are printed for the South Korean market.

### Are Korean Pokémon cards cheaper?

Usually. Sealed product and singles both tend to cost less than Japanese or English.',
    ),
    27 => 
    array (
      'slug' => 'pokemon-card-template',
      'updated' => '2026-10-30',
      'title' => 'How to make your own Pokémon card',
      'seo_title' => 'Pokémon Card Maker: How to Design Your Own Card',
      'seo_desc' => 'How to make your own Pokémon card with a card maker or template: the layout, card size, what to do about the back, and tips for a custom gift card.',
      'body' => '**Design at the real card size of 63 x 88 mm (2.5 x 3.5 in). Put the name and HP at the top, the artwork in the middle and the attacks below, then print on thick card stock, trim it and round the corners.** An online Pokémon card maker does the layout for you, while a design app gives you more control.

## File settings

- Finished size · 63 x 88 mm (2.5 x 3.5 in) 
- Bleed · Add about 3 mm (1/8 in) on each side if a print shop will trim it, for a canvas of about 69 x 94 mm 
- Safe area · Keep all text at least 3 mm from the edge 
- Resolution · 300 dpi: about 744 x 1039 px trimmed, or 815 x 1110 px with bleed 
- Corners · Rounded, like a real card; a corner-rounding punch makes this easy 

Every measurement is listed in our [Pokémon card size guide](guide:pokemon-card-size).

## The layout, from top to bottom

- **Top line:** the stage (Basic, Stage 1 or Stage 2), the Pokémon\'s name, its HP and the type symbol. 
- **Artwork:** the picture inside a thin frame, or reaching the edges for a full-art design. 
- **Info strip:** a short line of flavor details just below the picture. 
- **Attacks:** for each one, the Energy cost on the left, the name, the damage on the right and any effect text underneath. 
- **Stats line:** weakness, resistance and retreat cost. 
- **Bottom line:** the illustrator credit, set symbol, card number, rarity and a short piece of flavor text. 

Our guide to [reading a Pokémon card](guide:how-to-read-a-pokemon-card) explains what each part does.

## Design your own card back

The blue swirl and Poké Ball on the back of official cards is a trademark of The Pokémon Company. For a gift, make your own back with a photo, a name or a simple pattern. That also makes it clear at a glance that the card is homemade, so nobody mistakes it for a real one.

## Ideas for a gift card

- A birthday card that turns the person into a trainer, with their age as the HP. 
- A card that makes your pet a Pokémon, with attacks based on its habits. 
- A card for a team or wedding party, with everyone\'s names as the attacks. 

## Printing and finishing

Print on matte or glossy card stock of 300–350 gsm (about 110–130 lb cover). Cut it with a craft knife and a steel ruler, then round the corners. Protect the finished card with a standard sleeve and a toploader.

## Common questions

### Is it legal to make custom Pokémon cards?

Making a card for yourself or as a gift is normal fan activity. Selling custom cards that copy official designs, logos or the card back, or passing them off as genuine, is not allowed, and custom cards must never be swapped for real ones in a trade or sale.

### Can I play with a custom card?

In friendly games, if everyone agrees. Official tournaments only allow real, legal cards.',
    ),
    28 => 
    array (
      'slug' => 'pokemon-cards-at-target',
      'updated' => '2026-10-30',
      'title' => 'Target Pokémon cards: restocks and limits',
      'seo_title' => 'Target Pokémon Cards: Restock Days, Limits & Prices',
      'seo_desc' => 'Target Pokémon cards: what Target stocks, how store restocks and Target.com drops work, purchase limits, and what to do when shelves are empty.',
      'body' => '**Target sells Pokémon booster packs, blisters, Elite Trainer Boxes, tins and collection boxes in its stores and on Target.com.** There is no single restock day across the country: each store gets restocked on its own vendor day, and Target.com drops often happen overnight. Many stores keep Pokémon cards behind the counter or at guest services and limit how many each customer can buy.

## How Target restocks

- Stores · An outside vendor normally restocks the card section on a set weekday, which differs from store to store. Ask the staff when the card vendor visits. 
- Target.com · New stock usually appears overnight, and popular products can sell out in minutes. 
- New releases · Usually on the shelf on or shortly after the official release date. 

## Purchase limits and counter stock

Many Target stores limit how many Pokémon products each customer can buy, and some only sell them from behind a counter, to discourage scalpers. Rules vary by store and product, so ask at yours.

## What Target sells

Target stocks English sealed products: booster packs, 3-pack blisters, Elite Trainer Boxes, booster bundles, tins and collection boxes. It doesn\'t sell booster boxes, Japanese cards or singles.

## Shelves empty?

Instead of hunting restocks, buy a sealed booster box or get the exact card you want as a single. Toramori ships tracked from Japan to the US and worldwide, with bulk prices open to everyone.

## Common questions

### What day does Target restock Pokémon cards?

On your store\'s card vendor day. Ask in store, and look out for overnight drops on Target.com.

### Can I buy Pokémon cards on Target.com?

Yes, usually with order limits, and popular items sell out quickly.

### Why are Pokémon cards kept behind the counter?

To prevent theft and stop resellers buying everything. Ask at guest services or the electronics counter.',
    ),
    29 => 
    array (
      'slug' => 'pokemon-cards-at-walmart',
      'updated' => '2026-10-30',
      'title' => 'Walmart Pokémon cards: restocks and prices',
      'seo_title' => 'Walmart Pokémon Cards: Restock Times & Prices',
      'seo_desc' => 'Walmart Pokémon cards in store and online: what Walmart sells, how restocks work, normal prices, and how to avoid paying third-party markups.',
      'body' => '**Walmart sells Pokémon booster packs, blisters, Elite Trainer Boxes, tins and collection boxes in its stores and on Walmart.com.** Like Target, each store is restocked by a card vendor on its own schedule, so restocks don\'t happen everywhere at once. Online, always check who the seller is: many Pokémon listings on Walmart.com come from third-party sellers charging above retail.

## How restocks work

- **In stores:** the vendor usually restocks the card aisle once or twice a week on fixed days. Staff in electronics or toys can often tell you which days. 
- **Walmart.com:** items "sold and shipped by Walmart" are listed at retail price, while marketplace sellers list year-round at higher prices. 

## Three ways to avoid overpaying

- Filter Walmart.com to show only items sold by Walmart. 
- Compare the price per pack with a sealed booster box. 
- Read the reviews and check the photos for signs of resealing. 

## What Walmart stocks

Only English sealed retail products: packs, blisters, ETBs, tins, bundles and collection boxes. For Japanese cards, singles and booster boxes, see our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) and [single cards](category:singles).

## Common questions

### When does Walmart restock Pokémon cards?

On your store\'s vendor day, often once or twice a week. Ask at your local store.

### Is Walmart cheaper for Pokémon cards?

Products sold by Walmart itself are at retail price, which is about as low as it goes. Third-party sellers on Walmart.com usually charge more.',
    ),
    30 => 
    array (
      'slug' => 'pokemon-cards-at-costco',
      'updated' => '2026-10-30',
      'title' => 'Costco Pokémon cards: are the bundles worth it?',
      'seo_title' => 'Costco Pokémon Cards: Are the Bundles Worth It?',
      'seo_desc' => 'Costco Pokémon cards: what bundles Costco sells, how to work out the cost per pack compared with a booster box, and whether they are good value.',
      'body' => '**Costco sells Pokémon cards as bundles: sets of collection boxes, tins, blisters or Elite Trainer Boxes, and seasonal items like the 120-pack Trick or Trade bundles.** The range changes often and varies between warehouses and Costco.com. A bundle usually costs less than buying the same items separately, but it isn\'t always cheaper per pack than a booster box.

## Are Costco bundles good value?

Work it out: divide the bundle price by the number of booster packs inside to get the price per pack, then compare it with a booster box. Bundles also come with promo cards, coins and storage boxes, which matter if you collect them. If you only want packs to open, a booster box usually comes out ahead.

## What Costco usually stocks

- Collection bundles with several products 
- Tin and ETB bundles around new sets and the holidays 
- Seasonal items such as the Halloween [Trick or Trade bundles](guide:halloween-pokemon-cards) 

You need a Costco membership to buy in the warehouse and for most online orders.

## Common questions

### Does Costco sell Pokémon cards?

Yes, mostly in bundles, both in warehouses and online, and the products change often.

### Are Costco Pokémon cards real?

Yes. Costco sells official, factory-sealed products.',
    ),
    31 => 
    array (
      'slug' => 'logan-paul-pikachu-illustrator',
      'updated' => '2026-10-30',
      'title' => 'Logan Paul’s Pikachu Illustrator: the $16.5 million card',
      'seo_title' => 'Logan Paul’s Pokémon Card: the Pikachu Illustrator',
      'seo_desc' => 'The Logan Paul Pokémon card: what he paid for the PSA 10 Pikachu Illustrator, the record $16.49 million auction, and why this card is so famous.',
      'body' => '**On February 16, 2026, Logan Paul\'s PSA 10 Pikachu Illustrator sold at Goldin for $16,492,000**, a new auction record for a Pokémon card and for any trading card. The hammer price was $13.3 million before the buyer\'s premium. Paul had bought the card five years earlier for $5,275,000.

## A card that was never for sale

The Pikachu Illustrator is a 1998 Japanese promo that was never sold in stores. The Japanese magazine CoroCoro Comic gave it to the winners of an illustration contest, 39 copies in all. The artwork is by Atsuko Nishida, who originally designed Pikachu, and the card says "Illustrator" where other cards say "Trainer". Collectors see it as the holy grail of the hobby.

## How Paul got it in 2021

Paul bought the card privately in a deal worth $5,275,000: he traded a PSA 9 Pikachu Illustrator and paid about $4 million in cash. Guinness World Records recognized it as the most expensive Pokémon card ever sold in a private sale. In 2022 he wore the slab on a chain around his neck as he walked out at WrestleMania 38, which made it the most recognizable Pokémon card in the world.

## The 2026 sale in numbers

- Price with buyer\'s premium · $16,492,000 
- Date · February 16, 2026 
- Auction house · Goldin 
- Grade · PSA 10 Gem Mint, the only Illustrator known at that grade 
- Buyer · AJ Scaramucci, according to Guinness World Records 

That is more than triple what Paul paid in 2021, and a new auction record for any trading card.

## Why it sold for so much

No other card combines all three of these: just 39 original copies, a direct connection to the artist who created Pikachu, and a PSA 10 grade that no other copy has. At the very top of the market, buyers compete hardest for unique pieces, and this is the most famous unique card in Pokémon. Other record sales are in [our list of the most expensive Pokémon cards](guide:most-expensive-pokemon-cards).

## Can you buy a Pikachu Illustrator?

Lower-grade copies come up a few times a year, through private sales or the big auction houses, and usually sell for millions. For most collectors, a modern Pikachu chase card is the realistic choice: see our [Pikachu cards](cards:pikachu-pokemon-cards) and [PSA graded cards](cards:psa-graded-pokemon-cards).

## Common questions

### How much did Logan Paul pay for his Pokémon card?

About $5,275,000 in 2021: a PSA 9 Pikachu Illustrator plus roughly $4 million in cash.

### How much did Logan Paul\'s Pikachu Illustrator sell for?

$16,492,000 including buyer\'s premium, at Goldin on February 16, 2026.

### How many Pikachu Illustrator cards exist?

39 were awarded as contest prizes in 1998. Some have never been graded, and Paul\'s is the only known PSA 10.

## Sources

- [Guinness World Records on the record sale (February 2026)](https://www.guinnessworldrecords.com/news/2026/2/logan-pauls-rare-pokemon-card-becomes-most-expensive-ever-sold-in-record-setting-auction) 
- [Antique Trader on the $16.49 million sale](https://www.antiquetrader.com/logan-pauls-pikachu-illustrator-sells-for-record-16-49-million)',
    ),
  ),
);
