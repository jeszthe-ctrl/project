<?php
/* Pokemara wording: home, categories, series, sets, collections, guides, pages and FAQ.
   Copied into the shop's data on first run; edit it in the admin from then on. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return array (
  'settings' => 
  array (
    'strip_text' => 'Real cards, posted tracked from Japan · ships in {hold_hours} hours · import charges shown before you pay',
    'hero_title' => 'Pokémon & One Piece cards for sale, posted from Japan.',
    'hero_lede' => 'Booster packs, Elite Trainer Boxes, tins and starter decks for players, families and collectors. Real cards only, fair prices, friendly help, and tracked delivery to your door.',
    'footer_blurb' => 'Pokemara is an independent card shop in Japan for players, parents and gift buyers. Real cards, honest prices and friendly help, posted tracked to your door.',
    'home_seo_title' => 'Pokémon & One Piece Cards for Sale, Posted from Japan',
    'home_seo_desc' => 'Buy real Pokémon and One Piece cards from Japan: booster boxes, Elite Trainer Boxes, tins, starter decks and 30th Celebration gifts. Tracked delivery worldwide.',
    'home_intro' => '## Pokémon cards and One Piece cards for sale, posted from Japan

{brand} is a card shop in Japan for players, parents, gift buyers and collectors. We sell real, factory-sealed Pokémon Trading Card Game and One Piece Card Game products, from a single booster pack to a full booster box, and post them tracked to your door. Prices are shown on every page, there is no account to create, and a real person answers if you have a question.

### New to Pokémon cards? Start here

If you are buying for someone who is just starting, these are the easiest ways in:

- **A starter deck or Build & Battle Box.** A ready-to-play deck means you can learn the game on day one. See our [Build & Battle Boxes](cards:pokemon-build-and-battle-boxes).
- **An Elite Trainer Box.** Nine booster packs plus sleeves, dice, Energy cards and a sturdy box to keep everything in. It is the classic first box and the most popular present. Browse [Elite Trainer Boxes](category:etb).
- **A tin or a small collection.** A few packs plus a foil promo card of one Pokémon, which is perfect for a fan of Pikachu, Charizard or Eevee. See [Pokémon tins](cards:pokemon-tins).

Our guide on [how to play the Pokémon Trading Card Game](guide:how-to-play-pokemon-cards) explains the rules in plain words, step by step.

### Pokémon cards for every budget

- **Pocket money:** [booster packs and blisters](cards:pokemon-booster-packs-and-blisters) are the cheapest way to open new cards.
- **A small gift:** a [booster bundle](cards:pokemon-booster-bundles) has six packs from one set.
- **A birthday or holiday present:** an Elite Trainer Box or a collection box.
- **A big moment:** a 36-pack [English booster box](cards:english-pokemon-booster-boxes) or an [Ultra-Premium Collection](cards:pokemon-ultra-premium-collections).

Still unsure? Our [Pokémon card gift guide](guide:pokemon-gift-guide) suggests the right box for every age and budget, and [booster box, ETB or bundle?](guide:booster-box-vs-etb-vs-bundle) compares the three most popular choices.

### English or Japanese Pokémon cards?

English cards are the ones used in official tournaments outside Japan, and the easiest to read if you play. Japanese cards come out months earlier, often cost less per pack and are beautifully printed; most Japanese boxes hold 30 smaller packs of 5 cards. You can play with Japanese cards at home and with friends. Our guide [can you use Japanese Pokémon cards?](guide:japanese-pokemon-cards) explains the difference simply.

### This year\'s favourite sets

The anniversary set [30th Celebration](set:30th-celebration) puts a Pikachu in every pack. The newest English sets include [Mega Evolution](set:mega-evolution-english-base-set) and [Flowing Fists](set:flowing-fists), and favourites like [Prismatic Evolutions](set:prismatic-evolutions) and [Scarlet & Violet—151](set:scarlet-violet-151) are still in demand. To see what is inside each box, read [how many cards are in a booster box, ETB and pack](guide:how-many-cards-in-a-pokemon-booster-box).

### One Piece Card Game for beginners

The One Piece Card Game is easy to start: buy a [starter deck](cards:one-piece-starter-decks) built around one Leader, then add cards from [booster boxes](cards:one-piece-booster-boxes) as you go. Read [One Piece Card Game for beginners](guide:one-piece-card-game-for-beginners) for the basics, and [which starter deck should I buy?](guide:one-piece-starter-decks) to choose your first Leader. Our [card lists](page:cardlists) show every card in the newest sets.

### Are your cards real?

Yes, always. Everything we sell comes through official Japanese distribution and arrives in its original factory seal. We never open, search or reseal boxes. Read our [authenticity promise](page:authenticity), and learn [how to spot fake Pokémon cards](guide:how-to-spot-fake-pokemon-cards) wherever you buy.

### Delivery, tracking and import charges

1. Choose your cards and check out as a guest: just your name, email and address.
2. Checkout shows delivery and an estimate of any import charges for your country before you pay.
3. We pack your order with care and send it within {hold_hours} hours of payment.
4. Your tracking number arrives by email so you can follow the parcel from Japan.

If a parcel is lost or arrives damaged, our [delivery guarantee](page:delivery-guarantee) means you choose a replacement or your money back. See [shipping and customs](page:shipping) for delivery times and the rules for your country.

### What are my Pokémon cards worth?

Found a shiny card in a pack? Our guides explain [how to tell if a Pokémon card is rare](guide:rare-pokemon-cards), [how much your Pokémon cards are worth](guide:how-much-are-my-pokemon-cards-worth) and [the best way to keep them safe](guide:pokemon-card-binder-guide) in binders and sleeves.

### Friendly help, before and after you buy

Questions about a gift, a set or your order? [Write to us](page:contact) and our team in Japan replies within {reply_hours} hours. You can also read the [frequently asked questions](page:faq) or [track your order](page:track) at any time.',
    'shipping_policy' => 'Every {brand} order is posted tracked from Japan. Here is everything about delivery, costs, timings and customs, in plain English. The price you see at checkout is the price you pay.

## Delivery prices

{rates}

## Free delivery

Spend more than **{free_ship}** on goods and {standard} delivery is free, everywhere we post to. It\'s applied at checkout automatically. Want {express} instead? You only pay the difference.

## What happens after you order

1. **You order**, and we email your order reference straight away.
2. **You pay**, on the next page or from the invoice we send within {reply_hours} hours.
3. **We pack it carefully** and post it within {hold_hours} hours of payment.
4. **Your tracking number** arrives by email.
5. **It arrives!** Please check it straight away.

Delivery times start from the day it\'s posted.

## Tracking and delays

A new tracking number can take a day or two to show anything. If nothing changes for 5 working days, tell us and we\'ll chase the courier. Parcels can be slower around Japanese holidays (New Year, Golden Week in early May and Obon in mid-August), at busy times like Christmas, or if customs checks the parcel.

## Customs, duty and tax

Your parcel comes from Japan, so your country\'s customs may charge import duty or tax. These **aren\'t included** in our prices or postage, and you usually pay them to the courier.

**Checkout shows an estimate for your country** before you pay, with a link to your country\'s page under [customs by country](page:shipping#customs-by-country).

**US orders by {standard}** with goods up to US$2,500: we pay the duty for you and add it to your order, so there\'s nothing to pay at the door. By {express}, or above US$2,500, the courier collects it.

We always declare parcels honestly and can\'t mark orders as gifts. If import charges are refused, the parcel comes back to Japan (see [returned to sender](page:shipping#returned-to-sender)).

## Your address

Please double-check your name, street, flat or apartment number, town, postcode and phone number. Couriers use your phone number if customs or delivery need to reach you. We can change the address only before the parcel is posted.

## How we pack

- **Boxes** stay in their factory wrap, padded so they can\'t move.
- **Cases** stay in their original carton, inside another box where possible.
- **Single cards** go in a sleeve and toploader, in a stiff mailer.
- **Graded cards** are wrapped and boxed.

## If something goes wrong

### Check your parcel

Open it soon after it arrives and check the box, the items and the wrapping. If something\'s wrong, keep everything, including the box and label, and take photos.

### Damaged, missing or wrong

Email [{email}](mailto:{email}) within **7 days of delivery** with your order reference and photos. Our [delivery guarantee](page:delivery-guarantee) means a replacement or your money back, postage included.

Tiny factory marks on sealed boxes are normal and not damage. Not sure? Send us a photo.

### Lost parcels

If it hasn\'t arrived 10 working days after the latest estimate, or tracking hasn\'t moved for 7 working days, tell us and we\'ll trace it. If it\'s lost, our [delivery guarantee](page:delivery-guarantee) covers it.

### Marked delivered but not here

Have a look around, ask neighbours or your building\'s reception, and check the tracking page for a photo or signature. Still nothing after 48 hours? Tell us and we\'ll open a claim.

### Returned to sender

If the address was wrong, delivery failed, the parcel wasn\'t collected or import charges were refused, it comes back to us. We\'ll get in touch: we can post it again once the new postage is paid, or refund the order minus postage both ways and any charges we were billed.

## Returns

- **Tell us within 7 days of delivery** before sending anything back.
- **Unopened, sealed items** can come back in the condition they arrived.
- **Opened packs, boxes and tins** can\'t, because we can no longer check what\'s inside.
- **Single and graded cards** must come back in the same holder and condition.
- **Changed your mind?** We\'ll try to help; you pay the return postage and any import charges.
- **Our mistake?** It costs you nothing.

## Refunds

Approved refunds are sent within 5 working days, to the payment method you used where possible. Bitcoin and other crypto refunds go to a wallet you confirm by email, at the US-dollar value on the refund date, minus network fees.

## Cancelling and preorders

Cancel free of charge before your order is posted. Preorders are invoiced when stock arrives and posted on or soon after release: see [preorders](page:preorders).

## Quick answers

### Do you post to the USA?

Yes, tracked: {standard} takes {standard_days} and {express} takes {express_days}.

### How much is postage?

It depends on weight and country. Checkout shows the exact price before you order.

### Will I pay import charges?

Maybe; checkout shows an estimate. US {standard} orders up to US$2,500 are covered by us.

## Contact us

Email [{email}](mailto:{email}) with your order reference. We reply within {reply_hours} hours.

{company} · {address}',
  ),
  'categories' => 
  array (
    'boxes' => 
    array (
      'label' => 'Booster Boxes',
      'slug' => 'booster-boxes',
      'blurb' => 'Lots of packs, best price per pack. Japanese and English.',
      'h1' => 'Pokémon booster boxes',
      'seo_title' => 'Pokémon Booster Boxes for Sale: Japanese & English',
      'seo_desc' => 'Pokémon booster boxes for sale: Japanese 30-pack boxes and English 36-pack boxes, factory sealed and posted tracked from Japan. Best price per pack.',
      'intro' => '## What is a booster box?

A booster box is a big sealed box full of booster packs from one set. It is the cheapest way to buy packs, and opening one with friends or family is a great night in.

- **Japanese boxes:** 30 packs of 5 cards (special sets have fewer, bigger packs).
- **English boxes:** 36 packs of 10 cards.

## Which one should I get?

Pick the set with the Pokémon you love most. Japanese boxes cost less and come out first; English cards can be used at official tournaments outside Japan. Still unsure? Read [booster box, ETB or bundle?](guide:booster-box-vs-etb-vs-bundle) and [how many cards are in a booster box](guide:how-many-cards-in-a-pokemon-booster-box).',
    ),
    'etb' => 
    array (
      'label' => 'Elite Trainer Boxes',
      'slug' => 'elite-trainer-boxes',
      'blurb' => 'Packs plus sleeves, dice and a storage box. The perfect gift.',
      'h1' => 'Pokémon Elite Trainer Boxes',
      'seo_title' => 'Pokémon Elite Trainer Boxes (ETB) for Sale',
      'seo_desc' => 'Pokémon Elite Trainer Boxes for sale: 9 packs, a promo, 65 sleeves, Energy, dice and a storage box. The perfect Pokémon gift, posted from Japan.',
      'intro' => '## The perfect Pokémon gift

An Elite Trainer Box (ETB) has everything a player needs: 9 booster packs, a promo card, 65 card sleeves, 45 Energy cards, dice, condition markers and a sturdy storage box with dividers.

The **Pokémon Center edition** has extra packs and a special promo card you can only get in that box.

New to the game? Our [how to play guide](guide:how-to-play-pokemon-cards) gets you started in ten minutes.',
    ),
    'premium' => 
    array (
      'label' => 'Gift Boxes, Tins & Bundles',
      'slug' => 'premium-special-sets',
      'blurb' => 'Collections, tins, bundles, blisters and big gift boxes.',
      'h1' => 'Pokémon gift boxes, tins and bundles',
      'seo_title' => 'Pokémon Gift Boxes, Tins, Bundles & Collections',
      'seo_desc' => 'Pokémon gift boxes for every budget: Ultra-Premium Collections, tins, booster bundles, blisters and collection boxes with promo cards.',
      'intro' => '## Something for every budget

- **Blisters and packs:** pocket-money treats and party bags.
- **Tins:** packs plus a promo card in a tin kids love to keep.
- **Booster bundles:** six packs in one small box.
- **Collection boxes:** a featured promo card with packs and extras.
- **Ultra-Premium Collections:** the big wow gift, full of packs and shiny promos.

Shopping for someone? Our [Pokémon gift guide](guide:pokemon-gift-guide) suggests the right box by age and budget.',
    ),
    'singles' => 
    array (
      'label' => 'Single Cards',
      'slug' => 'single-cards',
      'blurb' => 'Buy the exact card you want.',
      'h1' => 'Pokémon single cards',
      'seo_title' => 'Buy Pokémon Single Cards: Rare & Graded Cards',
      'seo_desc' => 'Buy the exact Pokémon card you want: Special Illustration Rares, gold cards and PSA graded cards, sleeved, toploaded and posted from Japan.',
      'intro' => '## The card you actually want

Opening packs is fun, but sometimes you just want that one card. Here are the rare cards we have in stock. Each one is checked by hand, put in a sleeve and toploader and posted in a stiff mailer.

Wondering if a card you own is rare? See [how to tell if your Pokémon card is rare](guide:rare-pokemon-cards).',
    ),
    'accessories' => 
    array (
      'label' => 'Sleeves & Binders',
      'slug' => 'accessories',
      'blurb' => 'Keep cards safe: sleeves, binders, deck boxes and playmats.',
      'h1' => 'Card sleeves, binders and accessories',
      'seo_title' => 'Pokémon Card Sleeves, Binders, Deck Boxes & Playmats',
      'seo_desc' => 'Keep Pokémon and One Piece cards safe: card sleeves, 9-pocket binders, deck boxes and playmats that fit standard cards.',
      'intro' => '## Keep those cards safe

Pokémon and One Piece cards are the same standard size (63 × 88 mm), so all of these fit both. Sleeves stop scratches, binders keep a collection tidy and a deck box keeps a deck together on the way to a game night.

Which binder should you buy? See our [binder and sleeves guide](guide:pokemon-card-binder-guide).',
    ),
    'onepiece' => 
    array (
      'label' => 'One Piece',
      'slug' => 'one-piece-card-game',
      'blurb' => 'One Piece booster boxes and starter decks.',
      'h1' => 'One Piece Card Game',
      'seo_title' => 'One Piece Card Game Booster Boxes & Starter Decks for Sale',
      'seo_desc' => 'One Piece Card Game booster boxes and starter decks for sale, English and Japanese, from Romance Dawn to the newest sets. Posted tracked from Japan.',
      'intro' => '## Set sail with the One Piece Card Game

Bandai\'s One Piece Card Game is a fast, fun card game starring Luffy and the Straw Hats. Start with a **starter deck**, which is ready to play straight away, then add **booster packs** to build your own deck.

New to the game? Read our [One Piece beginner guide](guide:one-piece-card-game-for-beginners) and [which starter deck to buy](guide:one-piece-starter-decks).',
    ),
  ),
  'faqs' => 
  array (
    0 => 
    array (
      0 => 'Are your cards real?',
      1 => 'Yes, always. Everything comes sealed from official distribution and is posted in its factory wrap. Read our [authenticity promise](page:authenticity).',
    ),
    1 => 
    array (
      0 => 'Where do you post from?',
      1 => 'From Japan. Orders leave within {hold_hours} hours of payment, tracked all the way.',
    ),
    2 => 
    array (
      0 => 'How long will it take?',
      1 => 'It depends on where you live and the delivery option you pick. Checkout shows the estimated time for your country, and you get a tracking number as soon as it ships.',
    ),
    3 => 
    array (
      0 => 'Will I have to pay anything when it arrives?',
      1 => 'Possibly: your country may charge import duty or tax. Checkout shows an estimate before you pay. For US orders by Standard shipping up to US$2,500, we pay the duty for you, so there is nothing to pay at the door.',
    ),
    4 => 
    array (
      0 => 'Which box should I buy for a child?',
      1 => 'For a new player, an Elite Trainer Box or a Build & Battle Box. For a collector, a booster box or a tin. Our [gift guide](guide:pokemon-gift-guide) has ideas by age and budget.',
    ),
    5 => 
    array (
      0 => 'Can you play Japanese cards?',
      1 => 'Yes, at home and with friends they work exactly like English cards. Official tournaments outside Japan need English cards. More in [can you use Japanese Pokémon cards?](guide:japanese-pokemon-cards)',
    ),
    6 => 
    array (
      0 => 'What if it arrives damaged?',
      1 => 'Send us photos within 7 days and choose a replacement or your money back. That is our [delivery guarantee](page:delivery-guarantee).',
    ),
    7 => 
    array (
      0 => 'Can I return something?',
      1 => 'Unopened items can come back if you tell us within 7 days of delivery. Opened packs and boxes cannot, because we can no longer check what is inside.',
    ),
    8 => 
    array (
      0 => 'Do I need an account?',
      1 => 'No. Just add to cart and check out with your email and address.',
    ),
    9 => 
    array (
      0 => 'How do I pay?',
      1 => 'Checkout shows the payment options for your country. We never ask for card details by email or chat: see [paying safely](page:secure-payments).',
    ),
    10 => 
    array (
      0 => 'Do you sell in bulk?',
      1 => 'Yes. Prices drop automatically when you buy more of the same item, and we quote for full cases: see [bulk orders](page:wholesale).',
    ),
  ),
  'series' => 
  array (
    'mega' => 
    array (
      'name' => 'Mega Evolution',
      'slug' => 'mega-evolution',
      'h1' => 'Japanese Mega Evolution sets',
      'seo_title' => 'Japanese Mega Evolution Pokémon Sets: Boxes & Packs',
      'seo_desc' => 'Shop Japanese Mega Evolution Pokémon sets: 30th Celebration, Storm Emeralda, Abyss Eye, Ninja Spinner, Mega Dream ex and more, posted from Japan.',
      'intro' => 'Mega Pokémon are back! The Mega Evolution series started in Japan in 2025 with [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia), and every set since has added new Mega Pokémon ex, like Mega Charizard X ex in [Inferno X](set:inferno-x) and Mega Rayquaza ex in [Storm Emeralda](set:storm-emeralda). The big one for 2026 is [30th Celebration](set:30th-celebration), with a Pikachu in every pack.

Japanese boxes have 30 small packs of 5 cards, so they cost less to open than English boxes.',
    ),
    'sv' => 
    array (
      'name' => 'Scarlet & Violet',
      'slug' => 'scarlet-violet',
      'h1' => 'Japanese Scarlet & Violet sets',
      'seo_title' => 'Japanese Scarlet & Violet Pokémon Booster Boxes',
      'seo_desc' => 'Japanese Scarlet & Violet booster boxes: 151, Terastal Festival ex, Shiny Treasure ex, Glory of Team Rocket and more, posted tracked from Japan.',
      'intro' => 'Scarlet & Violet ran in Japan from 2023 to 2025 and gave us some all-time favourite sets: [151](set:151) with the original Pokémon, [Shiny Treasure ex](set:shiny-treasure-ex-sv4a) full of shiny Pokémon, and the Eevee set [Terastal Festival ex](set:terastal-festival-ex).

These boxes are no longer being made, so when one sells out it may not come back.',
    ),
    'mega-en' => 
    array (
      'name' => 'Mega Evolution (English)',
      'slug' => 'mega-evolution-english',
      'h1' => 'English Mega Evolution sets',
      'seo_title' => 'English Mega Evolution Pokémon Sets: ETBs & Boxes',
      'seo_desc' => 'English Mega Evolution Pokémon sets: Phantasmal Flames, Pitch Black, Chaos Rising, Perfect Order, Ascended Heroes, Delta Reign and Flowing Fists preorders.',
      'intro' => 'The newest English Pokémon sets. It began in 2025 with [Mega Evolution](set:mega-evolution-english-base-set), then [Phantasmal Flames](set:phantasmal-flames) with Mega Charizard X ex, and the sets keep coming: [Ascended Heroes](set:ascended-heroes), [Perfect Order](set:perfect-order), [Chaos Rising](set:chaos-rising), [Pitch Black](set:pitch-black), [Delta Reign](set:delta-reign) and [Flowing Fists](set:flowing-fists) (preorder).

English boxes have 36 packs of 10 cards. Elite Trainer Boxes add sleeves, dice and a storage box, perfect for new players.',
    ),
    'sv-en' => 
    array (
      'name' => 'Scarlet & Violet (English)',
      'slug' => 'scarlet-violet-english',
      'h1' => 'English Scarlet & Violet sets',
      'seo_title' => 'English Scarlet & Violet Pokémon Sets & ETBs',
      'seo_desc' => 'English Scarlet & Violet Pokémon products: Prismatic Evolutions, 151, Destined Rivals, Surging Sparks, Paldean Fates, Black Bolt and White Flare.',
      'intro' => 'From [the Scarlet & Violet base set](set:scarlet-violet-base-set) in 2023 to [Black Bolt](set:black-bolt) and [White Flare](set:white-flare) in 2025. Fan favourites include [Scarlet & Violet—151](set:scarlet-violet-151), [Prismatic Evolutions](set:prismatic-evolutions) (all about Eevee) and [Destined Rivals](set:destined-rivals) with Team Rocket.',
    ),
    'swsh-en' => 
    array (
      'name' => 'Sword & Shield (English)',
      'slug' => 'sword-shield-english',
      'h1' => 'English Sword & Shield sets',
      'seo_title' => 'English Sword & Shield Pokémon Sets, Sealed',
      'seo_desc' => 'Sealed English Sword & Shield Pokémon products: Evolving Skies, Fusion Strike, Brilliant Stars, Lost Origin, Silver Tempest, Crown Zenith and Celebrations.',
      'intro' => 'Sword & Shield (2020–2023) is the era of VMAX, VSTAR and beautiful alternate-art cards. It is no longer printed, so these boxes are getting rarer: [Evolving Skies](set:evolving-skies), [Fusion Strike](set:fusion-strike), [Crown Zenith](set:crown-zenith) and the 25th-anniversary [Celebrations](set:celebrations).',
    ),
    'exstar' => 
    array (
      'name' => 'ex★ (Japanese)',
      'slug' => 'ex-star-japanese',
      'h1' => 'Japanese ex★ series',
      'seo_title' => 'Japanese Pokémon ex★ Preorders: Magma Heartbeat & More',
      'seo_desc' => 'Preorder the first Japanese Pokémon ex★ sets, Magma Heartbeat, Lightning Impact and Aurora Ripples, out May 21, 2027. Pay when stock arrives.',
      'intro' => 'The next Japanese series starts on May 21, 2027 with three sets at once: [Magma Heartbeat](set:magma-heartbeat), [Lightning Impact](set:lightning-impact) and [Aurora Ripples](set:aurora-ripples). Packs cost ¥230 for 5 cards.

Preorder now and pay when the stock arrives with us.',
    ),
    'swsh' => 
    array (
      'name' => 'Sword & Shield (Japanese)',
      'slug' => 'sword-shield-japanese',
      'h1' => 'Japanese Sword & Shield sets',
      'seo_title' => 'Japanese Sword & Shield Pokémon Booster Boxes',
      'seo_desc' => 'Japanese Sword & Shield booster boxes: Eevee Heroes, Blue Sky Stream, VMAX Climax, VSTAR Universe, Lost Abyss and more, posted from Japan.',
      'intro' => 'Japanese Sword & Shield boxes are hard to find now. [Eevee Heroes](set:eevee-heroes-s6a) has the Japanese versions of the famous Evolving Skies Eevee cards, and premium sets like [VMAX Climax](set:vmax-climax-s8b) and [VSTAR Universe](set:vstar-universe-s12a) pack 10 or more cards into every pack.',
    ),
  ),
  'sets' => 
  array (
    'Aura Seeker (Hadou Seeker)' => 
    array (
      'slug' => 'aura-seeker',
      'series' => 'mega',
      'code' => '',
      'intro' => 'Shop Aura Seeker (Hadou Seeker): a Japanese Mega Evolution set. An upcoming Japanese set of the Mega Evolution series, known in Japan as Hadou Seeker. Here you’ll find a booster box, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
    'Storm Emeralda' => 
    array (
      'slug' => 'storm-emeralda',
      'series' => 'mega',
      'code' => 'M6',
      'intro' => 'Shop Storm Emeralda (M6): a Japanese Mega Evolution set, released in 2026. The stars of the set are Mega Rayquaza ex. Here you’ll find a booster box, an Elite Trainer Box, a factory case, single cards and a accessory. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    '30th Celebration' => 
    array (
      'slug' => '30th-celebration',
      'series' => 'mega',
      'code' => 'M6a',
      'intro' => 'Shop 30th Celebration (M6a): a Japanese Mega Evolution special set, released in 2026. The stars of the set are Mewtwo ex and Mew ex. It marks the Pokémon franchise’s 30th anniversary; Umbreon ex, Salamence ex and Greninja ex join the line-up, and every pack holds a Pikachu, with 30 different Pikachu rares to find. Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB, Ultra-Premium Collections, a booster bundle, packs and blisters, tins, decks, collection boxes and factory cases. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Abyss Eye' => 
    array (
      'slug' => 'abyss-eye',
      'series' => 'mega',
      'code' => 'M5',
      'intro' => 'Shop Abyss Eye (M5): a Japanese Mega Evolution set, released in 2026. The stars of the set are Mega Darkrai ex and Mega Excadrill ex. Know it in English? The same cards came out as [Pitch Black](set:pitch-black). Here you’ll find a booster box, an Elite Trainer Box and single cards. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Ninja Spinner' => 
    array (
      'slug' => 'ninja-spinner',
      'series' => 'mega',
      'code' => 'M4',
      'intro' => 'Shop Ninja Spinner (M4): a Japanese Mega Evolution set, released in 2026. The stars of the set are Mega Greninja ex and Mega Floette ex. Know it in English? The same cards came out as [Chaos Rising](set:chaos-rising). Here you’ll find a booster box and single cards. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Nihil Zero' => 
    array (
      'slug' => 'nihil-zero',
      'series' => 'mega',
      'code' => 'M3',
      'intro' => 'Shop Nihil Zero (M3): a Japanese Mega Evolution set, released in 2026. Know it in English? The same cards came out as [Perfect Order](set:perfect-order). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Mega Dream ex' => 
    array (
      'slug' => 'mega-dream-ex',
      'series' => 'mega',
      'code' => 'M2a',
      'intro' => 'Shop Mega Dream ex (M2a): a Japanese Mega Evolution special set, released in 2025. The special set of the Mega Evolution series, home of the Mega Gengar ex Special Illustration Rare. Know it in English? The same cards came out as [Ascended Heroes](set:ascended-heroes). Here you’ll find a booster box and a single card. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Inferno X' => 
    array (
      'slug' => 'inferno-x',
      'series' => 'mega',
      'code' => 'M2',
      'intro' => 'Shop Inferno X (M2): a Japanese Mega Evolution set, released in 2025. The stars of the set are Mega Charizard X ex. Know it in English? The same cards came out as [Phantasmal Flames](set:phantasmal-flames). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Mega Symphonia' => 
    array (
      'slug' => 'mega-symphonia',
      'series' => 'mega',
      'code' => 'M1S',
      'intro' => 'Shop Mega Symphonia (M1S): a Japanese Mega Evolution set, released in 2025. The stars of the set are Mega Gardevoir ex. One of the twin sets that opened the Mega Evolution series in Japan, alongside Mega Brave. Know it in English? The same cards came out as [Mega Evolution](set:mega-evolution-english-base-set). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Mega Brave' => 
    array (
      'slug' => 'mega-brave',
      'series' => 'mega',
      'code' => 'M1L',
      'intro' => 'Shop Mega Brave (M1L): a Japanese Mega Evolution set, released in 2025. The stars of the set are Mega Lucario ex. One of the twin sets that opened the Mega Evolution series in Japan, alongside Mega Symphonia. Know it in English? The same cards came out as [Mega Evolution](set:mega-evolution-english-base-set). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Glory of Team Rocket' => 
    array (
      'slug' => 'glory-of-team-rocket',
      'series' => 'sv',
      'code' => 'SV10',
      'intro' => 'Shop Glory of Team Rocket (SV10): a Japanese Scarlet & Violet set, released in 2025. The stars of the set are Team Rocket’s Pokémon. Know it in English? The same cards came out as [Destined Rivals](set:destined-rivals). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Heat Wave Arena' => 
    array (
      'slug' => 'heat-wave-arena',
      'series' => 'sv',
      'code' => 'SV9a',
      'intro' => 'Shop Heat Wave Arena (SV9a): a Japanese Scarlet & Violet set, released in 2025. Know it in English? The same cards came out as [Destined Rivals](set:destined-rivals). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Terastal Festival ex' => 
    array (
      'slug' => 'terastal-festival-ex',
      'series' => 'sv',
      'code' => 'SV8a',
      'intro' => 'Shop Terastal Festival ex (SV8a): a Japanese premium set from the Scarlet & Violet years, released in 2024. The stars of the set are Eevee and its evolutions as Terastal Pokémon. Boxes hold 10 packs of 10 cards. Know it in English? The same cards came out as [Prismatic Evolutions](set:prismatic-evolutions). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    151 => 
    array (
      'slug' => '151',
      'series' => 'sv',
      'code' => 'SV2a',
      'intro' => 'Shop 151 (SV2a): a Japanese Scarlet & Violet special set, released in 2023. The stars of the set are the original 151 Pokémon, from Bulbasaur to Mew. One of the most collected sets of the Scarlet & Violet era. Know it in English? The same cards came out as [Scarlet & Violet—151](set:scarlet-violet-151). Here you’ll find a booster box and a single card. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Delta Reign' => 
    array (
      'slug' => 'delta-reign',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Delta Reign: an English Mega Evolution set. A new English expansion of the Mega Evolution series, with Premium Checklane Blisters featuring Ampharos, Delphox, Keldeo and Xerneas promos. Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle, a Build & Battle Box, packs and blisters and factory cases. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Phantasmal Flames' => 
    array (
      'slug' => 'phantasmal-flames',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Phantasmal Flames: an English Mega Evolution set, released in 2025. The stars of the set are Mega Charizard X ex. The Japanese version came out first, as [Inferno X](set:inferno-x). Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Ascended Heroes' => 
    array (
      'slug' => 'ascended-heroes',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Ascended Heroes: an English Mega Evolution special set, released in 2026. A special set, so there is no booster box: Elite Trainer Boxes are the way to open it. The Japanese version came out first, as [Mega Dream ex](set:mega-dream-ex). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Perfect Order' => 
    array (
      'slug' => 'perfect-order',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Perfect Order: an English Mega Evolution set, released in 2026. The Japanese version came out first, as [Nihil Zero](set:nihil-zero). Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Chaos Rising' => 
    array (
      'slug' => 'chaos-rising',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Chaos Rising: an English Mega Evolution set, released in 2026. The stars of the set are Mega Greninja ex. The Japanese version came out first, as [Ninja Spinner](set:ninja-spinner). Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Pitch Black' => 
    array (
      'slug' => 'pitch-black',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Pitch Black: an English Mega Evolution set, released in 2026. The stars of the set are Mega Darkrai ex. The Japanese version came out first, as [Abyss Eye](set:abyss-eye). Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle and a Build & Battle Box. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Mega Evolution' => 
    array (
      'slug' => 'mega-evolution-english-base-set',
      'series' => 'mega-en',
      'code' => '',
      'intro' => 'Shop Mega Evolution: an English Mega Evolution set, released in 2025. The stars of the set are Mega Lucario ex and Mega Gardevoir ex. It opened the English Mega Evolution series and brought Mega Pokémon back to the game. The Japanese version came out first, as [Mega Brave](set:mega-brave) and [Mega Symphonia](set:mega-symphonia). Here you’ll find a booster box, Elite Trainer Boxes, Pokémon Center ETBs and a booster bundle. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Black Bolt' => 
    array (
      'slug' => 'black-bolt',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Black Bolt: an English Scarlet & Violet special set, released in 2025. The stars of the set are Zekrom ex. One of the twin Unova special sets, partnered with White Flare; special sets have no booster box. The Japanese version came out first, as [Black Bolt (SV11B)](set:black-bolt-sv11b). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'White Flare' => 
    array (
      'slug' => 'white-flare',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop White Flare: an English Scarlet & Violet special set, released in 2025. The stars of the set are Reshiram ex. One of the twin Unova special sets, partnered with Black Bolt; special sets have no booster box. The Japanese version came out first, as [White Flare (SV11W)](set:white-flare-sv11w). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Destined Rivals' => 
    array (
      'slug' => 'destined-rivals',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Destined Rivals: an English Scarlet & Violet set, released in 2025. The stars of the set are Team Rocket’s Pokémon. One of the most sought-after Scarlet & Violet sets. The Japanese version came out first, as [Glory of Team Rocket](set:glory-of-team-rocket) and [Heat Wave Arena](set:heat-wave-arena). Here you’ll find a booster box, an Elite Trainer Box, a Pokémon Center ETB and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Journey Together' => 
    array (
      'slug' => 'journey-together',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Journey Together: an English Scarlet & Violet set, released in 2025. The stars of the set are Trainer’s Pokémon. It pairs Pokémon with the Trainers who raise them. The Japanese version came out first, as [Battle Partners](set:battle-partners-sv9). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Prismatic Evolutions' => 
    array (
      'slug' => 'prismatic-evolutions',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Prismatic Evolutions: an English Scarlet & Violet special set, released in 2025. The stars of the set are Eevee and its evolutions. One of the most in-demand Pokémon sets ever; as a special set it has no booster box. The Japanese version came out first, as [Terastal Festival ex](set:terastal-festival-ex). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB, an Ultra-Premium Collection and a booster bundle. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Surging Sparks' => 
    array (
      'slug' => 'surging-sparks',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Surging Sparks: an English Scarlet & Violet set, released in 2024. The stars of the set are Pikachu ex. The Japanese version came out first, as [Super Electric Breaker](set:super-electric-breaker-sv8). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Stellar Crown' => 
    array (
      'slug' => 'stellar-crown',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Stellar Crown: an English Scarlet & Violet set, released in 2024. The stars of the set are Terapagos ex and the Stellar Tera type. The Japanese version came out first, as [Stellar Miracle](set:stellar-miracle-sv7). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Shrouded Fable' => 
    array (
      'slug' => 'shrouded-fable',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Shrouded Fable: an English Scarlet & Violet special set, released in 2024. The stars of the set are Pecharunt ex and the Loyal Three. The Japanese version came out first, as [Night Wanderer](set:night-wanderer-sv6a). Here you’ll find an Elite Trainer Box and a Pokémon Center ETB. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Twilight Masquerade' => 
    array (
      'slug' => 'twilight-masquerade',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Twilight Masquerade: an English Scarlet & Violet set, released in 2024. The stars of the set are Ogerpon and its masks. It brought the Kitakami region to the game. The Japanese version came out first, as [Mask of Change](set:mask-of-change-sv6). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Temporal Forces' => 
    array (
      'slug' => 'temporal-forces',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Temporal Forces: an English Scarlet & Violet set, released in 2024. It introduced ACE SPEC cards to the Scarlet & Violet era, alongside Ancient and Future Pokémon. The Japanese version came out first, as [Wild Force](set:wild-force-sv5k) and [Cyber Judge](set:cyber-judge-sv5m). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Paldean Fates' => 
    array (
      'slug' => 'paldean-fates',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Paldean Fates: an English Scarlet & Violet special set, released in 2024. The stars of the set are shiny Pokémon. Its large shiny subset is what collectors chase. The Japanese version came out first, as [Shiny Treasure ex](set:shiny-treasure-ex-sv4a). Here you’ll find an Elite Trainer Box and a Pokémon Center ETB. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Scarlet & Violet—151' => 
    array (
      'slug' => 'scarlet-violet-151',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Scarlet & Violet—151: an English Scarlet & Violet special set, released in 2023. The stars of the set are the original 151 Pokémon. One of the most collected English sets of all time; there is no English booster box. The Japanese version came out first, as [151](set:151). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB, an Ultra-Premium Collection, a booster bundle, a tin and collection boxes. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Obsidian Flames' => 
    array (
      'slug' => 'obsidian-flames',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Obsidian Flames: an English Scarlet & Violet set, released in 2023. The stars of the set are a Darkness-type Tera Charizard ex. The Japanese version came out first, as [Ruler of the Black Flame](set:ruler-of-the-black-flame-sv3). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Paldea Evolved' => 
    array (
      'slug' => 'paldea-evolved',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Paldea Evolved: an English Scarlet & Violet set, released in 2023. The stars of the set are the final evolutions of the Paldea starters. The Japanese version came out first, as [Clay Burst](set:clay-burst-sv2d) and [Snow Hazard](set:snow-hazard-sv2p). Here you’ll find a booster box, an Elite Trainer Box and a Pokémon Center ETB. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Scarlet & Violet Base Set' => 
    array (
      'slug' => 'scarlet-violet-base-set',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Scarlet & Violet Base Set: an English Scarlet & Violet set, released in 2023. The stars of the set are Koraidon ex and Miraidon ex. It opened the Scarlet & Violet era. The Japanese version came out first, as [Scarlet ex](set:scarlet-ex-sv1s) and [Violet ex](set:violet-ex-sv1v). Here you’ll find Elite Trainer Boxes. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Crown Zenith' => 
    array (
      'slug' => 'crown-zenith',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Crown Zenith: an English Sword & Shield special set, released in 2023. The stars of the set are the Galarian Gallery of full-art cards. It closed the Sword & Shield era. The Japanese version came out first, as [VSTAR Universe](set:vstar-universe-s12a). Here you’ll find an Elite Trainer Box, a Pokémon Center ETB and collection boxes. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Celebrations' => 
    array (
      'slug' => 'celebrations',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Celebrations: an English Sword & Shield special set, released in 2021. The Pokémon TCG’s 25th-anniversary set, with a Classic Collection of famous reprints; sealed product is long out of print. Here you’ll find an Ultra-Premium Collection. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Black Bolt (Japanese)' => 
    array (
      'slug' => 'black-bolt-sv11b',
      'series' => 'sv',
      'code' => 'SV11B',
      'intro' => 'Shop Black Bolt (Japanese) (SV11B): a Japanese Scarlet & Violet special set, released in 2025. The stars of the set are Zekrom ex. Released with its partner White Flare (SV11W). Know it in English? The same cards came out as [Black Bolt](set:black-bolt). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'White Flare (Japanese)' => 
    array (
      'slug' => 'white-flare-sv11w',
      'series' => 'sv',
      'code' => 'SV11W',
      'intro' => 'Shop White Flare (Japanese) (SV11W): a Japanese Scarlet & Violet special set, released in 2025. The stars of the set are Reshiram ex. Released with its partner Black Bolt (SV11B). Know it in English? The same cards came out as [White Flare](set:white-flare). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Battle Partners' => 
    array (
      'slug' => 'battle-partners-sv9',
      'series' => 'sv',
      'code' => 'SV9',
      'intro' => 'Shop Battle Partners (SV9): a Japanese Scarlet & Violet set, released in 2025. The stars of the set are Trainer’s Pokémon. Know it in English? The same cards came out as [Journey Together](set:journey-together). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Super Electric Breaker' => 
    array (
      'slug' => 'super-electric-breaker-sv8',
      'series' => 'sv',
      'code' => 'SV8',
      'intro' => 'Shop Super Electric Breaker (SV8): a Japanese Scarlet & Violet set, released in 2024. The stars of the set are Pikachu ex. Know it in English? The same cards came out as [Surging Sparks](set:surging-sparks). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Paradise Dragona' => 
    array (
      'slug' => 'paradise-dragona-sv7a',
      'series' => 'sv',
      'code' => 'SV7a',
      'intro' => 'Shop Paradise Dragona (SV7a): a Japanese Scarlet & Violet set, released in 2024. Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Stellar Miracle' => 
    array (
      'slug' => 'stellar-miracle-sv7',
      'series' => 'sv',
      'code' => 'SV7',
      'intro' => 'Shop Stellar Miracle (SV7): a Japanese Scarlet & Violet set, released in 2024. The stars of the set are Terapagos ex and the Stellar Tera type. Know it in English? The same cards came out as [Stellar Crown](set:stellar-crown). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Night Wanderer' => 
    array (
      'slug' => 'night-wanderer-sv6a',
      'series' => 'sv',
      'code' => 'SV6a',
      'intro' => 'Shop Night Wanderer (SV6a): a Japanese Scarlet & Violet set, released in 2024. The stars of the set are Pecharunt ex and the Loyal Three. Know it in English? The same cards came out as [Shrouded Fable](set:shrouded-fable). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Mask of Change' => 
    array (
      'slug' => 'mask-of-change-sv6',
      'series' => 'sv',
      'code' => 'SV6',
      'intro' => 'Shop Mask of Change (SV6): a Japanese Scarlet & Violet set, released in 2024. The stars of the set are Ogerpon and its masks. Know it in English? The same cards came out as [Twilight Masquerade](set:twilight-masquerade). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Crimson Haze' => 
    array (
      'slug' => 'crimson-haze-sv5a',
      'series' => 'sv',
      'code' => 'SV5a',
      'intro' => 'Shop Crimson Haze (SV5a): a Japanese Scarlet & Violet set, released in 2024. Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Wild Force' => 
    array (
      'slug' => 'wild-force-sv5k',
      'series' => 'sv',
      'code' => 'SV5K',
      'intro' => 'Shop Wild Force (SV5K): a Japanese Scarlet & Violet set, released in 2024. The twin of Cyber Judge. Know it in English? The same cards came out as [Temporal Forces](set:temporal-forces). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Cyber Judge' => 
    array (
      'slug' => 'cyber-judge-sv5m',
      'series' => 'sv',
      'code' => 'SV5M',
      'intro' => 'Shop Cyber Judge (SV5M): a Japanese Scarlet & Violet set, released in 2024. The twin of Wild Force. Know it in English? The same cards came out as [Temporal Forces](set:temporal-forces). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Shiny Treasure ex' => 
    array (
      'slug' => 'shiny-treasure-ex-sv4a',
      'series' => 'sv',
      'code' => 'SV4a',
      'intro' => 'Shop Shiny Treasure ex (SV4a): a Japanese premium set from the Scarlet & Violet years, released in 2023. The stars of the set are shiny Pokémon. Boxes hold 10 packs of 10 cards. Know it in English? The same cards came out as [Paldean Fates](set:paldean-fates). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Ancient Roar' => 
    array (
      'slug' => 'ancient-roar-sv4k',
      'series' => 'sv',
      'code' => 'SV4K',
      'intro' => 'Shop Ancient Roar (SV4K): a Japanese Scarlet & Violet set, released in 2023. The stars of the set are Ancient Paradox Pokémon. The twin of Future Flash. Know it in English? The same cards came out as [Paradox Rift](set:paradox-rift). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Future Flash' => 
    array (
      'slug' => 'future-flash-sv4m',
      'series' => 'sv',
      'code' => 'SV4M',
      'intro' => 'Shop Future Flash (SV4M): a Japanese Scarlet & Violet set, released in 2023. The stars of the set are Future Paradox Pokémon. The twin of Ancient Roar. Know it in English? The same cards came out as [Paradox Rift](set:paradox-rift). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Raging Surf' => 
    array (
      'slug' => 'raging-surf-sv3a',
      'series' => 'sv',
      'code' => 'SV3a',
      'intro' => 'Shop Raging Surf (SV3a): a Japanese Scarlet & Violet set, released in 2023. Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Ruler of the Black Flame' => 
    array (
      'slug' => 'ruler-of-the-black-flame-sv3',
      'series' => 'sv',
      'code' => 'SV3',
      'intro' => 'Shop Ruler of the Black Flame (SV3): a Japanese Scarlet & Violet set, released in 2023. The stars of the set are a Darkness-type Tera Charizard ex. Know it in English? The same cards came out as [Obsidian Flames](set:obsidian-flames). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Clay Burst' => 
    array (
      'slug' => 'clay-burst-sv2d',
      'series' => 'sv',
      'code' => 'SV2D',
      'intro' => 'Shop Clay Burst (SV2D): a Japanese Scarlet & Violet set, released in 2023. The twin of Snow Hazard. Know it in English? The same cards came out as [Paldea Evolved](set:paldea-evolved). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Snow Hazard' => 
    array (
      'slug' => 'snow-hazard-sv2p',
      'series' => 'sv',
      'code' => 'SV2P',
      'intro' => 'Shop Snow Hazard (SV2P): a Japanese Scarlet & Violet set, released in 2023. The twin of Clay Burst. Know it in English? The same cards came out as [Paldea Evolved](set:paldea-evolved). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Triplet Beat' => 
    array (
      'slug' => 'triplet-beat-sv1a',
      'series' => 'sv',
      'code' => 'SV1a',
      'intro' => 'Shop Triplet Beat (SV1a): a Japanese Scarlet & Violet set, released in 2023. Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Violet ex' => 
    array (
      'slug' => 'violet-ex-sv1v',
      'series' => 'sv',
      'code' => 'SV1V',
      'intro' => 'Shop Violet ex (SV1V): a Japanese Scarlet & Violet set, released in 2023. The stars of the set are Miraidon ex. One of the twin sets that opened the Scarlet & Violet era. Know it in English? The same cards came out as [Scarlet & Violet Base Set](set:scarlet-violet-base-set). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Scarlet ex' => 
    array (
      'slug' => 'scarlet-ex-sv1s',
      'series' => 'sv',
      'code' => 'SV1S',
      'intro' => 'Shop Scarlet ex (SV1S): a Japanese Scarlet & Violet set, released in 2023. The stars of the set are Koraidon ex. One of the twin sets that opened the Scarlet & Violet era. Know it in English? The same cards came out as [Scarlet & Violet Base Set](set:scarlet-violet-base-set). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'VSTAR Universe' => 
    array (
      'slug' => 'vstar-universe-s12a',
      'series' => 'swsh',
      'code' => 'S12a',
      'intro' => 'Shop VSTAR Universe (S12a): a Japanese premium set from the Sword & Shield years, released in 2022. The high-class set that closed Sword & Shield in Japan: 10 packs of 10 cards a box, with some of the most collected Japanese alternate arts. Know it in English? The same cards came out as [Crown Zenith](set:crown-zenith). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Lost Abyss' => 
    array (
      'slug' => 'lost-abyss-s11',
      'series' => 'swsh',
      'code' => 'S11',
      'intro' => 'Shop Lost Abyss (S11): a Japanese Sword & Shield set, released in 2022. The stars of the set are Giratina VSTAR and the Lost Zone. Know it in English? The same cards came out as [Lost Origin](set:lost-origin). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Pokémon GO' => 
    array (
      'slug' => 'pokemon-go-s10b',
      'series' => 'swsh',
      'code' => 'S10b',
      'intro' => 'Shop Pokémon GO (S10b): a Japanese Sword & Shield special set, released in 2022. Based on the Pokémon GO mobile game. Know it in English? The same cards came out as [Pokémon GO (English)](set:pokemon-go-english). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Eevee Heroes' => 
    array (
      'slug' => 'eevee-heroes-s6a',
      'series' => 'swsh',
      'code' => 'S6a',
      'intro' => 'Shop Eevee Heroes (S6a): a Japanese Sword & Shield set, released in 2021. The stars of the set are Eevee and its evolutions. Its alternate arts are among the most valuable of the era, and sealed boxes are now highly collectible. Know it in English? The same cards came out as [Evolving Skies](set:evolving-skies). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Flowing Fists' => 
    array (
      'slug' => 'flowing-fists',
      'series' => 'mega-en',
      'code' => 'ME07',
      'intro' => 'Shop Flowing Fists (ME07): an English Mega Evolution set. The next English Mega Evolution expansion, due February 6, 2027, with prerelease events from January 23. Here you’ll find booster boxes, an Elite Trainer Box, a Pokémon Center ETB, a booster bundle, a Build & Battle Box, packs and blisters and factory cases, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
    'Paradox Rift' => 
    array (
      'slug' => 'paradox-rift',
      'series' => 'sv-en',
      'code' => '',
      'intro' => 'Shop Paradox Rift: an English Scarlet & Violet set, released in 2023. The stars of the set are Roaring Moon ex and Iron Valiant ex. It introduced Ancient and Future Paradox Pokémon. The Japanese version came out first, as [Ancient Roar](set:ancient-roar-sv4k) and [Future Flash](set:future-flash-sv4m). Here you’ll find a booster box, Elite Trainer Boxes and a Pokémon Center ETB. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Evolving Skies' => 
    array (
      'slug' => 'evolving-skies',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Evolving Skies: an English Sword & Shield set, released in 2021. The stars of the set are Umbreon VMAX, Rayquaza VMAX and the Eeveelutions. The most sought-after English Sword & Shield set; sealed boxes are collector pieces now. The Japanese version came out first, as [Eevee Heroes](set:eevee-heroes-s6a) and [Blue Sky Stream](set:blue-sky-stream-s7r). Here you’ll find a booster box and an Elite Trainer Box. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Lost Origin' => 
    array (
      'slug' => 'lost-origin',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Lost Origin: an English Sword & Shield set, released in 2022. The stars of the set are Giratina VSTAR. With a Trainer Gallery subset of character art. The Japanese version came out first, as [Lost Abyss](set:lost-abyss-s11) and [Dark Phantasma](set:dark-phantasma-s10a). Here you’ll find a booster box and an Elite Trainer Box. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Brilliant Stars' => 
    array (
      'slug' => 'brilliant-stars',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Brilliant Stars: an English Sword & Shield set, released in 2022. The stars of the set are Charizard VSTAR and Arceus VSTAR. It introduced Pokémon VSTAR and the first Trainer Gallery. The Japanese version came out first, as [Star Birth](set:star-birth-s9). Here you’ll find a booster box and an Elite Trainer Box. Everything is factory sealed and posted tracked from Japan.',
    ),
    'Silver Tempest' => 
    array (
      'slug' => 'silver-tempest',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Silver Tempest: an English Sword & Shield set, released in 2022. The stars of the set are Lugia VSTAR. Its Lugia V alternate art is one of the most valuable modern cards. The Japanese version came out first, as [Paradigm Trigger](set:paradigm-trigger-s12) and [Incandescent Arcana](set:incandescent-arcana-s11a). Here you’ll find a booster box and an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Astral Radiance' => 
    array (
      'slug' => 'astral-radiance',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Astral Radiance: an English Sword & Shield set, released in 2022. The stars of the set are Origin Forme Dialga VSTAR and Palkia VSTAR. It brought Hisui and the first Radiant Pokémon. The Japanese version came out first, as [Battle Region](set:battle-region-s9a). Here you’ll find a booster box and an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Fusion Strike' => 
    array (
      'slug' => 'fusion-strike',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Fusion Strike: an English Sword & Shield set, released in 2021. The stars of the set are Mew VMAX and Gengar VMAX. The largest English Sword & Shield set. The Japanese version came out first, as [Fusion Arts](set:fusion-arts-s8). Here you’ll find a booster box and an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Chilling Reign' => 
    array (
      'slug' => 'chilling-reign',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Chilling Reign: an English Sword & Shield set, released in 2021. The stars of the set are Ice Rider and Shadow Rider Calyrex. With the Galarian legendary birds. Here you’ll find an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Battle Styles' => 
    array (
      'slug' => 'battle-styles',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Battle Styles: an English Sword & Shield set, released in 2021. The stars of the set are Single Strike and Rapid Strike Urshifu VMAX. It introduced Single Strike and Rapid Strike Pokémon. Here you’ll find a booster box and an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Shining Fates' => 
    array (
      'slug' => 'shining-fates',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Shining Fates: an English Sword & Shield special set, released in 2021. The stars of the set are the Shiny Vault, with Shiny Charizard VMAX. A special set with no booster box. The Japanese version came out first, as [Shiny Star V](set:shiny-star-v-s4a). Here you’ll find an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Pokémon GO (English)' => 
    array (
      'slug' => 'pokemon-go-english',
      'series' => 'swsh-en',
      'code' => '',
      'intro' => 'Shop Pokémon GO (English): an English Sword & Shield special set, released in 2022. The stars of the set are Radiant Charizard and Mewtwo VSTAR. Based on the mobile game. The Japanese version came out first, as [Pokémon GO](set:pokemon-go-s10b). Here you’ll find an Elite Trainer Box. Great for opening with friends, and posted tracked from Japan.',
    ),
    'Shiny Star V' => 
    array (
      'slug' => 'shiny-star-v-s4a',
      'series' => 'swsh',
      'code' => 'S4a',
      'intro' => 'Shop Shiny Star V (S4a): a Japanese premium set from the Sword & Shield years, released in 2020. The stars of the set are shiny Pokémon. Boxes hold 10 packs of 10 cards. Know it in English? The same cards came out as [Shining Fates](set:shining-fates). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'VMAX Climax' => 
    array (
      'slug' => 'vmax-climax-s8b',
      'series' => 'swsh',
      'code' => 'S8b',
      'intro' => 'Shop VMAX Climax (S8b): a Japanese premium set from the Sword & Shield years, released in 2021. The stars of the set are Pokémon VMAX and Character Rare cards. Boxes hold 10 packs of 11 cards. Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Star Birth' => 
    array (
      'slug' => 'star-birth-s9',
      'series' => 'swsh',
      'code' => 'S9',
      'intro' => 'Shop Star Birth (S9): a Japanese Sword & Shield set, released in 2022. The stars of the set are Charizard VSTAR and Arceus VSTAR. It introduced Pokémon VSTAR in Japan. Know it in English? The same cards came out as [Brilliant Stars](set:brilliant-stars). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'Battle Region' => 
    array (
      'slug' => 'battle-region-s9a',
      'series' => 'swsh',
      'code' => 'S9a',
      'intro' => 'Shop Battle Region (S9a): a Japanese Sword & Shield set, released in 2022. Know it in English? The same cards came out as [Astral Radiance](set:astral-radiance). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Dark Phantasma' => 
    array (
      'slug' => 'dark-phantasma-s10a',
      'series' => 'swsh',
      'code' => 'S10a',
      'intro' => 'Shop Dark Phantasma (S10a): a Japanese Sword & Shield set, released in 2022. Know it in English? The same cards came out as [Lost Origin](set:lost-origin). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Incandescent Arcana' => 
    array (
      'slug' => 'incandescent-arcana-s11a',
      'series' => 'swsh',
      'code' => 'S11a',
      'intro' => 'Shop Incandescent Arcana (S11a): a Japanese Sword & Shield set, released in 2022. Know it in English? The same cards came out as [Silver Tempest](set:silver-tempest). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Paradigm Trigger' => 
    array (
      'slug' => 'paradigm-trigger-s12',
      'series' => 'swsh',
      'code' => 'S12',
      'intro' => 'Shop Paradigm Trigger (S12): a Japanese Sword & Shield set, released in 2022. The stars of the set are Lugia VSTAR. Know it in English? The same cards came out as [Silver Tempest](set:silver-tempest). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Fusion Arts' => 
    array (
      'slug' => 'fusion-arts-s8',
      'series' => 'swsh',
      'code' => 'S8',
      'intro' => 'Shop Fusion Arts (S8): a Japanese Sword & Shield set, released in 2021. The stars of the set are Mew VMAX. Know it in English? The same cards came out as [Fusion Strike](set:fusion-strike). Here you’ll find a booster box. Japanese packs are smaller and cheaper, and the cards are just as much fun to collect.',
    ),
    'Blue Sky Stream' => 
    array (
      'slug' => 'blue-sky-stream-s7r',
      'series' => 'swsh',
      'code' => 'S7R',
      'intro' => 'Shop Blue Sky Stream (S7R): a Japanese Sword & Shield set, released in 2021. The stars of the set are Rayquaza VMAX and the Dragon types. One of the most valuable sealed Japanese boxes of the era. Know it in English? The same cards came out as [Evolving Skies](set:evolving-skies). Here you’ll find a booster box. Japanese cards look gorgeous in a binder, and you can play them at home just like English ones.',
    ),
    'MEGA x MEGA Parade' => 
    array (
      'slug' => 'mega-x-mega-parade-m7a',
      'series' => 'mega',
      'code' => 'M7a',
      'intro' => 'Shop MEGA x MEGA Parade (M7a): a Japanese premium set from the Mega Evolution years. A high-class pack of the Mega Evolution series, reported for February 19, 2027 but not yet confirmed. Here you’ll find a booster box, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
    'Magma Heartbeat' => 
    array (
      'slug' => 'magma-heartbeat',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Shop Magma Heartbeat: a Japanese ex★ set. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Lightning Impact and Aurora Ripples; packs cost ¥230 for 5 cards. Here you’ll find a booster box, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
    'Lightning Impact' => 
    array (
      'slug' => 'lightning-impact',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Shop Lightning Impact: a Japanese ex★ set. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Magma Heartbeat and Aurora Ripples; packs cost ¥230 for 5 cards. Here you’ll find a booster box, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
    'Aurora Ripples' => 
    array (
      'slug' => 'aurora-ripples',
      'series' => 'exstar',
      'code' => '',
      'intro' => 'Shop Aurora Ripples: a Japanese ex★ set. One of the three expansions that open the Japanese ex★ series on May 21, 2027, with Magma Heartbeat and Lightning Impact; packs cost ¥230 for 5 cards. Here you’ll find a booster box, all on preorder. You pay when the stock arrives with us, not before. If the release date moves, your order moves with it.',
    ),
  ),
  'collections' => 
  array (
    0 => 
    array (
      'slug' => 'charizard-pokemon-cards',
      'title' => 'Charizard Pokémon cards',
      'h1' => 'Charizard cards and products',
      'match' => 'charizard',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Charizard Pokémon Cards & Charizard Boxes',
      'seo_desc' => 'Shop Charizard Pokémon cards and the boxes Charizard stars in: Charizard ex, Mega Charizard ex and more, posted from Japan.',
      'intro' => 'Charizard is the most popular Pokémon card of all time, and every Charizard fan needs one in their binder. Here is everything Charizard we have, including boxes from [Obsidian Flames](set:obsidian-flames) and [Phantasmal Flames](set:phantasmal-flames).',
    ),
    1 => 
    array (
      'slug' => 'pikachu-pokemon-cards',
      'title' => 'Pikachu Pokémon cards',
      'h1' => 'Pikachu cards and products',
      'match' => 'pikachu',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pikachu Pokémon Cards & Pikachu Products',
      'seo_desc' => 'Shop Pikachu Pokémon cards and products, including 30th Celebration (a Pikachu in every pack) and Surging Sparks, posted from Japan.',
      'intro' => 'Everyone loves Pikachu! In [30th Celebration](set:30th-celebration) there is a Pikachu in every single pack. Here are all our Pikachu cards and products.',
    ),
    2 => 
    array (
      'slug' => 'gengar-pokemon-cards',
      'title' => 'Gengar Pokémon cards',
      'h1' => 'Gengar cards',
      'match' => 'gengar',
      'ids' => 
      array (
        0 => 'mega-dream-ex-m2a-booster-box',
      ),
      'cond' => '',
      'seo_title' => 'Gengar Pokémon Cards: Mega Gengar ex',
      'seo_desc' => 'Shop Gengar Pokémon cards: the Mega Gengar ex Special Illustration Rare and the Mega Dream ex box it comes from.',
      'intro' => 'Spooky, cheeky Gengar. The Mega Gengar ex from [Mega Dream ex](set:mega-dream-ex) is one of the most wanted cards of the Mega Evolution sets.',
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
      'seo_title' => 'PSA Graded Pokémon Cards for Sale',
      'seo_desc' => 'PSA graded Pokémon cards in their sealed cases. Check the certificate number on PSA’s website before you buy.',
      'intro' => 'A graded card has been checked by a grading company and sealed in a hard case with its grade on the label. PSA 10 is the top grade. You can look up the certificate number on PSA’s website.',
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
      'seo_title' => 'Pokémon Center Elite Trainer Boxes for Sale',
      'seo_desc' => 'Pokémon Center ETBs: extra packs and an exclusive promo card you only get in this box. A special gift for a Pokémon fan.',
      'intro' => 'The Pokémon Center version of the Elite Trainer Box has extra packs and a promo card you can only get in this box. It is the extra-special version of the most popular Pokémon gift.',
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
      'seo_title' => 'Pokémon Ultra-Premium Collections (UPC) for Sale',
      'seo_desc' => 'Pokémon Ultra-Premium Collections: the biggest Pokémon gift boxes, full of packs, shiny promo cards and special extras.',
      'intro' => 'The biggest, most impressive Pokémon boxes: lots of packs, shiny promo cards and extras like metal cards or coins. The ultimate birthday or holiday gift.',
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
      'seo_title' => 'English Pokémon Booster Boxes: 36 Packs',
      'seo_desc' => 'English Pokémon booster boxes with 36 packs of 10 cards, factory sealed and posted tracked from Japan.',
      'intro' => 'English booster boxes have 36 packs of 10 cards: plenty for a family opening night, or for building decks with friends.',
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
      'seo_title' => 'Japanese Pokémon Booster Boxes, Posted from Japan',
      'seo_desc' => 'Japanese Pokémon booster boxes, sealed and posted from Japan: smaller packs, lower prices and beautiful cards.',
      'intro' => 'Japanese boxes have 30 smaller packs and cost less to open, and the cards look stunning. Can you play them? At home, yes! Read [can you use Japanese Pokémon cards?](guide:japanese-pokemon-cards)',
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
      'seo_title' => 'Pokémon Booster Bundles: 6 Packs',
      'seo_desc' => 'Pokémon booster bundles: 6 sealed booster packs in one box, a great mid-price gift. Posted tracked from Japan.',
      'intro' => 'Six booster packs in one small box. More than a blister, less than a box: a great mid-price gift.',
    ),
    9 => 
    array (
      'slug' => 'pokemon-tins',
      'title' => 'Pokémon tins',
      'h1' => 'Pokémon tins and mini tins',
      'match' => 'tin collection,ex tin,forces tin',
      'ids' => 
      array (
      ),
      'cond' => '',
      'seo_title' => 'Pokémon Tins & Mini Tins for Sale',
      'seo_desc' => 'Pokémon tins and mini tins with booster packs and promo cards: an easy gift kids love. Posted from Japan.',
      'intro' => 'Packs and a promo card in a collectable tin. Easy to wrap, fun to open, and the tin is great for storing cards afterwards.',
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
      'seo_title' => 'Pokémon Build & Battle Boxes for Sale',
      'seo_desc' => 'Pokémon Build & Battle Boxes: a ready-made deck plus 4 packs to make it your own. The best way to start playing a new set.',
      'intro' => 'A ready-made 40-card deck, four packs to add your best pulls and a promo card. Two boxes make a great game for two.',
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
      'seo_title' => 'Pokémon Booster Packs & Blisters for Sale',
      'seo_desc' => 'Pokémon booster packs and blisters with promo cards: pocket-money treats, party bags and stocking fillers.',
      'intro' => 'Little treats: single packs, sleeved packs and blisters with a promo card and a coin. Perfect for party bags and stocking fillers.',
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
      'seo_title' => 'One Piece Card Game Booster Boxes for Sale',
      'seo_desc' => 'One Piece Card Game booster boxes, extra boosters and premium boosters, English and Japanese, posted from Japan.',
      'intro' => 'Every One Piece booster box we have, from Romance Dawn to the newest sets. Not sure where to start? Read our [One Piece beginner guide](guide:one-piece-card-game-for-beginners).',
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
      'seo_title' => 'One Piece Starter Decks for Sale: Ready to Play',
      'seo_desc' => 'One Piece Card Game starter decks, ready to play out of the box. The easiest way to start the game.',
      'intro' => 'The easiest way to start the One Piece Card Game: each deck is ready to play, with a Leader card and all you need. See [which starter deck to buy](guide:one-piece-starter-decks).',
    ),
  ),
  'guides' => 
  array (
    0 => 
    array (
      'slug' => 'japanese-pokemon-cards',
      'title' => 'Can you use Japanese Pokémon cards? A simple guide',
      'seo_title' => 'Can You Use Japanese Pokémon Cards? Japanese vs English',
      'seo_desc' => 'Yes, you can play Japanese Pokémon cards at home. How they differ from English cards, why they cost less, and when you need English cards instead.',
      'body' => '**Yes! At home and with friends, Japanese Pokémon cards play exactly like English ones.** Same rules, same card size, same Pokémon. The only big difference: official tournaments outside Japan need English (or other Western-language) cards.

## What\'s the same

- The size: 63 × 88 mm, so they fit the same sleeves and binders.
- The rules and the attacks: a card does the same thing in either language.
- The artwork and the card numbers.

## What\'s different

- **The writing is in Japanese.** Look up any card\'s English text online by its set and number.
- **Smaller packs.** Japanese packs have 5 cards (English have 10), and a Japanese box has 30 packs instead of 36.
- **Lower prices.** Japanese packs cost less, so opening is cheaper.
- **They come out first.** Japanese sets are released months before the English versions.
- **Many people think they look nicer:** the card stock and print are a little different, and collectors love them.

## So which should I buy?

- **For a child who goes to official tournaments:** English.
- **For playing at home, collecting or filling a binder:** Japanese is great value.
- **For a gift:** either, but English cards are easier to read for young players.

## Are Japanese cards worth more?

Not always. Some cards are worth more in English, some in Japanese. Check what the same card in the same language has actually sold for: our guide [how much are my Pokémon cards worth?](guide:how-much-are-my-pokemon-cards-worth) shows how.

## Japanese sets with English twins

The same cards often come out in English under a different name. A few examples:

- [151](set:151) (Japanese) is [Scarlet & Violet—151](set:scarlet-violet-151) in English
- [Terastal Festival ex](set:terastal-festival-ex) became [Prismatic Evolutions](set:prismatic-evolutions)
- [Super Electric Breaker](set:super-electric-breaker-sv8) became [Surging Sparks](set:surging-sparks)
- [Inferno X](set:inferno-x) became [Phantasmal Flames](set:phantasmal-flames)
- [Eevee Heroes](set:eevee-heroes-s6a) became part of [Evolving Skies](set:evolving-skies)

Browse all our [Japanese booster boxes](cards:japanese-pokemon-booster-boxes).',
      'updated' => '2026-12-24',
    ),
    1 => 
    array (
      'slug' => 'best-pokemon-packs-to-buy',
      'title' => 'The best Pokémon packs and boxes to buy right now',
      'seo_title' => 'Best Pokémon Packs to Buy: For Kids, Players & Collectors',
      'seo_desc' => 'Which Pokémon packs and boxes to buy right now, for young fans, new players, binder collectors and gifts, with our picks from 30th Celebration to 151.',
      'body' => 'There are a lot of Pokémon products out there. Here are our picks, depending on who they\'re for.

## For young fans

- **[30th Celebration](set:30th-celebration)**: every pack has a Pikachu in it, so every pack feels like a win. There are 30 different Pikachu cards to find.
- **Tins and mini tins**: packs plus a shiny promo card and a tin to keep cards in.
- **Blisters**: a couple of packs with a promo card and a coin, great for pocket money.

## For new players

- **An Elite Trainer Box**: packs, sleeves, Energy, dice and a storage box. Everything to start.
- **A Build & Battle Box**: a ready-made deck plus four packs to improve it.
- **Battle Decks**, like the 30th Celebration Espeon ex and Umbreon ex decks: ready to play straight away. Buy two and play each other!

## For filling a binder

- **[Scarlet & Violet—151](set:scarlet-violet-151) or the Japanese [151](set:151)**: the original 151 Pokémon, from Bulbasaur to Mew.
- **[Prismatic Evolutions](set:prismatic-evolutions)**: all about Eevee and its evolutions.
- **Japanese booster boxes**: 30 packs at a lower price per pack.

## For a big gift

- **An Ultra-Premium Collection**, such as the 30th Celebration Day or Night collection.
- **A Pokémon Center Elite Trainer Box**: extra packs and a promo you only get in that box.

## For opening with the family

A **booster box** gives you the most packs for your money: 36 packs in English, 30 smaller packs in Japanese. Take turns, trade duplicates and make a binder together.

## Not sure what the difference is?

Read [booster box, ETB or bundle?](guide:booster-box-vs-etb-vs-bundle) or our [Pokémon gift guide](guide:pokemon-gift-guide). And if your player wants One Piece instead, start with our [One Piece starter decks guide](guide:one-piece-starter-decks).',
      'updated' => '2026-12-24',
    ),
    2 => 
    array (
      'slug' => 'how-to-play-pokemon-cards',
      'title' => 'How to play the Pokémon Trading Card Game: a beginner’s guide',
      'seo_title' => 'How to Play Pokémon Cards: Easy Beginner’s Guide',
      'seo_desc' => 'Learn to play the Pokémon Trading Card Game in ten minutes: what you need, how to set up, what happens on a turn, how to win and how to build a first deck.',
      'body' => 'The Pokémon Trading Card Game is easier to learn than it looks. Here\'s everything you need for a first game.

## What you need

- A **60-card deck** each. The easiest start is a ready-made deck, like a Battle Deck or the deck in a Build & Battle Box.
- Something to count damage: dice or damage counters (they come in Elite Trainer Boxes).
- A coin to flip.

## The three kinds of card

- **Pokémon:** Basic Pokémon can be played straight away; Stage 1 and Stage 2 Pokémon evolve from them.
- **Energy:** attached to Pokémon so they can attack.
- **Trainer cards:** Items, Supporters and Stadiums that help you, like drawing cards or healing.

## Setting up

1. Shuffle and draw **7 cards**.
2. Put one Basic Pokémon face down as your **Active Pokémon**, and up to 5 more on your **Bench**.
3. Put the top **6 cards** of your deck aside face down: these are your **Prize cards**.
4. Flip a coin to see who goes first, then turn your Pokémon face up.

## On your turn

1. **Draw a card.**
2. Then, in any order:
   - put Basic Pokémon on your Bench
   - evolve your Pokémon (not on the turn you played them)
   - attach **one Energy** card
   - play any number of Item cards and **one Supporter**
   - retreat your Active Pokémon by paying its retreat cost
3. **Attack** to end your turn: check the Energy the attack needs, then put damage on your opponent\'s Active Pokémon.

The player who goes first can\'t attack or play a Supporter on their very first turn.

## Knocking Out and winning

When a Pokémon has as much damage as its HP, it\'s **Knocked Out**, and you take a Prize card (two for a Pokémon ex; three for a Mega Evolution Pokémon ex). You win when:

- you take all 6 of your Prize cards, or
- your opponent has no Pokémon left in play, or
- your opponent can\'t draw a card at the start of their turn.

## Handy extras

- **Weakness:** if a Pokémon is weak to the attacker\'s type, the damage is doubled.
- **Special Conditions:** Asleep, Burned, Confused, Paralysed and Poisoned. Check the rule book for each.

## Building your own deck

Start with a ready deck, then swap cards in from your packs. A good first deck has about 15–20 Pokémon, 10–15 Energy and 25–30 Trainers. You can have at most 4 copies of a card with the same name (except basic Energy).

## Where to start

Grab a [Build & Battle Box](cards:pokemon-build-and-battle-boxes) or an [Elite Trainer Box](category:etb), and keep your cards safe with our [binder and sleeves guide](guide:pokemon-card-binder-guide).',
      'updated' => '2026-12-24',
    ),
    3 => 
    array (
      'slug' => 'one-piece-card-game-for-beginners',
      'title' => 'One Piece Card Game for beginners: how to play',
      'seo_title' => 'How to Play the One Piece Card Game: Beginner’s Guide',
      'seo_desc' => 'Learn the One Piece Card Game: Leaders, DON!! cards, Life, attacking and blocking, how to win, and the best way to start with a starter deck.',
      'body' => 'The One Piece Card Game from Bandai is fast, colourful and great fun. Here\'s how it works.

## What you need

- A **deck of 50 cards** plus **1 Leader card**. A starter deck has all of this, ready to play.
- **10 DON!! cards** (included in starter decks).

## The cards

- **Leader:** your captain. It sets your deck\'s colours and your number of Life cards.
- **Characters:** the crew you play to attack and defend.
- **Events:** one-off effects.
- **Stages:** places that stay in play.
- **DON!!:** your energy. You use it to play cards or give a card +1000 power.

## Setting up

1. Put your Leader face up.
2. Shuffle your deck and draw **5 cards** (you may redraw once).
3. Put cards from the top of your deck face down as **Life cards**: as many as your Leader\'s Life number.

## On your turn

1. **Refresh** your rested cards.
2. **Draw** a card (not on the first player\'s first turn).
3. **Add 2 DON!!** from your DON!! deck (the first player adds just 1 on their first turn).
4. **Play** Characters, Events and Stages by resting DON!! equal to their cost. You can have up to 5 Characters.
5. **Attach DON!!** to your Leader or Characters: +1000 power each.
6. **Attack:** rest your Leader or a Character to attack your opponent\'s Leader or one of their rested Characters. The defender can block with a Blocker or use Counter cards from hand to raise power.

If the attack hits a Leader, the defender takes a Life card into their hand (and may use its Trigger).

## How to win

Land a hit on your opponent\'s Leader when they have **no Life cards left**, or win if your opponent has to draw from an empty deck.

## Deck building basics

Your cards must match your Leader\'s colour(s), and you can have up to 4 copies of any card number. The colours are Red, Green, Blue, Purple, Black and Yellow, each with its own style.

## The best way to start

Pick a [starter deck](cards:one-piece-starter-decks) with a character you love, and read [which One Piece starter deck to buy](guide:one-piece-starter-decks). When you\'re ready to build your own, add [booster packs](cards:one-piece-booster-boxes).',
      'updated' => '2026-12-24',
    ),
    4 => 
    array (
      'slug' => 'one-piece-starter-decks',
      'title' => 'Which One Piece starter deck should I buy?',
      'seo_title' => 'Best One Piece Starter Decks: Which One to Buy First',
      'seo_desc' => 'A simple guide to One Piece Card Game starter decks: what is inside, how the colours play, and how to choose your first deck from Zoro, Sabo, Kid and more.',
      'body' => 'Starter decks are the best way into the One Piece Card Game: open the box, shuffle and play. Here\'s how to choose.

## What\'s inside a starter deck

A ready-to-play **50-card deck**, a **Leader card** and **10 DON!! cards**, plus a rules guide. Each deck is built around one character or crew.

## Choose by colour

- **Red:** fast and aggressive, with lots of power boosts.
- **Green:** resting your opponent\'s cards and controlling the board.
- **Blue:** moving cards back to hand and drawing.
- **Purple:** big plays powered by lots of DON!!.
- **Black:** knocking out Characters with cost-based effects.
- **Yellow:** Life cards and Triggers.

## Recent starter decks

- **ST-32 Green Roronoa Zoro**: a great pick for Zoro fans.
- **ST-33 Blue Kuzan**: icy control.
- **ST-34 Purple Charlotte Katakuri**: DON!!-powered plays.
- **ST-35 Red/Black Sabo**: two colours in one deck.
- **ST-36 Yellow Eustass Captain Kid**.
- **ST-37 The Desert Princess and the Pirates** and **ST-38 Baroque Works**: Alabasta-themed decks, in English and Japanese.

## Our tips

1. **Pick a character you love.** You\'ll play it more.
2. **Buy two different decks** and you have a game for two, straight away.
3. **Ready to customise?** Add packs from a [booster box](cards:one-piece-booster-boxes); cards must match your Leader\'s colour.

New to the rules? Start with [how to play the One Piece Card Game](guide:one-piece-card-game-for-beginners). Shop all [starter decks](cards:one-piece-starter-decks).',
      'updated' => '2026-12-24',
    ),
    5 => 
    array (
      'slug' => 'pokemon-card-binder-guide',
      'title' => 'The best way to keep Pokémon cards safe: binders, sleeves and boxes',
      'seo_title' => 'Pokémon Card Binder & Sleeves Guide: Keep Cards Safe',
      'seo_desc' => 'Which Pokémon card binder to buy, how to use sleeves and toploaders, and how to store cards and boxes so they stay mint. A simple guide for families.',
      'body' => 'Cards get bent, scratched and lost fast, especially in a busy house. Here\'s how to keep them looking new.

## Sleeves: the first step

A **sleeve** is a thin plastic pocket for one card. It stops scratches and fingerprints. Put your favourite cards in a sleeve as soon as you pull them. Pokémon and One Piece cards are the same size (63 × 88 mm), so standard sleeves fit both. Deck sleeves (like the 65 in an Elite Trainer Box) are thicker and great for playing.

## Toploaders: for the special ones

A **toploader** is a stiff plastic holder. Put a sleeved card inside to stop it bending. Use them for your rarest cards.

## Binders: show off your collection

- **9-pocket binders** show 9 cards per page: perfect for collecting a set.
- **Side-loading pockets** keep cards from sliding out.
- **Zip binders** keep everything inside, great for school bags.
- **Avoid ring binders** with cheap pages: the rings can dent cards, and some old pages contain PVC, which damages cards over time.

## Deck boxes

Keep a deck together in a **deck box** so it\'s ready for game night.

## Storing boxes

Keep sealed boxes upright or flat, out of the sun and away from damp. Don\'t put heavy things on top.

## Five things not to do

1. Rubber bands around cards
2. Leaving cards in the sun
3. Storing them somewhere damp, like a garage
4. Writing on cards or their sleeves
5. Carrying loose cards in a pocket

Shop [sleeves, binders and deck boxes](category:accessories).',
      'updated' => '2026-12-24',
    ),
    6 => 
    array (
      'slug' => 'booster-box-vs-etb-vs-bundle',
      'title' => 'Booster box, Elite Trainer Box or booster bundle: which should I buy?',
      'seo_title' => 'Booster Box vs ETB vs Booster Bundle: Which to Buy?',
      'seo_desc' => 'The difference between a Pokémon booster box, an Elite Trainer Box and a booster bundle: how many packs, what else is inside and which one is right for you.',
      'body' => 'Three of the most popular Pokémon products, side by side.

| | Booster box | Elite Trainer Box | Booster bundle |
| --- | --- | --- | --- |
| Packs | 36 English (30 Japanese) | 9 | 6 |
| Extras | none | promo, 65 sleeves, 45 Energy, dice, markers, storage box | none |
| Price per pack | lowest | higher | in between |
| Best for | opening lots of packs | gifts and new players | a smaller treat |

## Booster box

Lots of packs at the best price per pack. Perfect for a family opening night or a serious collector. Japanese boxes have 30 smaller packs and cost less.

## Elite Trainer Box (ETB)

The classic gift. Fewer packs, but it comes with everything a player needs: sleeves, Energy cards, dice, markers and a sturdy storage box. The **Pokémon Center edition** adds extra packs and a special promo.

## Booster bundle

Six packs in a small box: a nice middle option, and a popular way to open special sets that don\'t have a booster box at all.

## Other options

- **Build & Battle Box:** a ready deck plus 4 packs. Great for learning.
- **Tins and blisters:** packs plus a promo card, at a small price.
- **Ultra-Premium Collection:** the biggest gift box of all.

## Our quick answer

- Buying for a new player? **ETB.**
- Want the most packs? **Booster box.**
- Want a small gift? **Bundle or tin.**

See our [best Pokémon packs to buy](guide:best-pokemon-packs-to-buy) and [how many cards are in a booster box](guide:how-many-cards-in-a-pokemon-booster-box).',
      'updated' => '2026-12-24',
    ),
    7 => 
    array (
      'slug' => 'how-many-cards-in-a-pokemon-booster-box',
      'title' => 'How many cards are in a Pokémon booster box, ETB and pack?',
      'seo_title' => 'How Many Cards in a Pokémon Booster Box, Pack & ETB?',
      'seo_desc' => 'How many packs and cards come in a Pokémon booster box, Elite Trainer Box, bundle and pack, English and Japanese, plus One Piece booster boxes.',
      'body' => 'Quick answers, then the details.

| Product | Packs | Cards |
| --- | --- | --- |
| English booster box | 36 | 360 (10 per pack) |
| Japanese booster box (main sets) | 30 | 150 (5 per pack) |
| Japanese premium sets (like Shiny Treasure ex) | 10 | 100 (10 per pack) |
| Elite Trainer Box | 9 | 90, plus a promo and 45 Energy |
| Pokémon Center Elite Trainer Box | 11 (recent sets) | 110, plus a promo and 45 Energy |
| Booster bundle | 6 | 60 |
| Build & Battle Box | 4 | 40, plus a 40-card deck and a promo |
| English booster case | 6 boxes, 216 packs | 2,160 |
| One Piece booster box | 24 | 288 English (12 per pack), 144 Japanese (6 per pack) |

## Why Japanese boxes have fewer cards

Japanese packs are smaller and cheaper. Five cards a pack means you open more often for less money, and every pack still has a chance at the rare cards.

## How many rare cards are in a box?

Every pack has at least one rare slot, but the really special cards (Illustration Rares, Special Illustration Rares and gold Hyper Rares) are random. Some boxes have several, some only one or two. That\'s the fun of opening!

## Special sets

Some special sets, like [Prismatic Evolutions](set:prismatic-evolutions), don\'t have a booster box at all, so bundles, ETBs and collections are the way to open them.

More help: [booster box, ETB or bundle?](guide:booster-box-vs-etb-vs-bundle) and [how to tell if a card is rare](guide:rare-pokemon-cards).',
      'updated' => '2026-12-24',
    ),
    8 => 
    array (
      'slug' => 'rare-pokemon-cards',
      'title' => 'How to tell if your Pokémon card is rare',
      'seo_title' => 'How to Tell if a Pokémon Card Is Rare: Symbols Explained',
      'seo_desc' => 'Find out if your Pokémon card is rare in seconds: the rarity symbols, shiny and full-art cards, gold cards, 1st Edition stamps and what makes a card valuable.',
      'body' => 'Pulled something shiny? Here\'s how to tell what you\'ve got.

## Look at the bottom corner

Every card has a small **rarity symbol** next to the card number:

- **● Circle:** common
- **◆ Diamond:** uncommon
- **★ Black star:** rare
- **★★ Two black stars:** Double Rare (most Pokémon ex)
- **★ One gold star:** Illustration Rare, a beautiful full-art scene
- **★★ Two silver stars:** Ultra Rare, full-art ex and Trainer cards
- **★★ Two gold stars:** Special Illustration Rare, the stars of the set
- **★★★ Three gold stars:** Hyper Rare, a gold card

Japanese cards show letters instead: RR, AR, SR, SAR and UR are the rare ones.

## Check the card number

If the first number is higher than the second (like 210/191), it\'s a **secret rare**, numbered beyond the main set. Those are usually the special ones.

## Other things that can make a card special

- **Shiny Pokémon** (different colours), in sets like [Paldean Fates](set:paldean-fates)
- **A 1st Edition stamp** on very old cards
- **Promo stamps** from events or special boxes
- **Popular Pokémon**: Charizard, Pikachu, Umbreon and the Eeveelutions

## Rare doesn\'t always mean valuable

Lots of rare cards are printed. A card\'s value depends on how many people want it and its condition. To find out what yours is worth, read [how much are my Pokémon cards worth?](guide:how-much-are-my-pokemon-cards-worth)

## Keep it safe!

Put a rare card in a sleeve and a toploader straight away: see our [binder and sleeves guide](guide:pokemon-card-binder-guide).',
      'updated' => '2026-12-24',
    ),
    9 => 
    array (
      'slug' => 'how-much-are-my-pokemon-cards-worth',
      'title' => 'How much are my Pokémon cards worth?',
      'seo_title' => 'How Much Are My Pokémon Cards Worth? Easy Price Check',
      'seo_desc' => 'A simple way to check what your Pokémon cards are worth: find the card number, check the condition and look up real sold prices. Plus which cards are worth money.',
      'body' => 'Found a pile of old cards, or just pulled something shiny? Here\'s how to find out what they\'re worth in three steps.

## 1. Find the exact card

Look at the bottom of the card for the **card number** (like 25/102) and the **set symbol**. Write down the name, the number and the language. The same Pokémon can be printed many times, and the versions can be worth very different amounts.

## 2. Check its condition

Look at it under a bright light:

- Are the **corners** sharp?
- Are the **edges** clean, with no white marks?
- Is the **front** free of scratches?
- Is it **centred**, with even borders?

A card straight from a pack, kept in a sleeve, is usually "Near Mint". Bends, creases and scratches lower the value a lot.

## 3. Look up what it actually sold for

- On **eBay**, search for the card and tick **"Sold items"**, so you see real prices, not wishful asking prices.
- **TCGplayer** (US) and **Cardmarket** (Europe) show market prices for cards.
- **PriceCharting** tracks prices over time, including graded cards.

## Which cards are worth money?

- Old cards in great condition, especially **1st Edition** Base Set cards
- Modern **Special Illustration Rares** and **gold Hyper Rares** of popular Pokémon
- **Charizard**, **Pikachu**, **Umbreon** and the **Eeveelutions**
- **Graded cards** with a high grade, like PSA 10

Most common cards are worth very little on their own, but they\'re perfect for playing and trading!

## Should I get a card graded?

Only if it\'s worth quite a lot already and in excellent condition: grading costs money. The record-breakers are in [the most expensive Pokémon cards ever sold](guide:most-expensive-pokemon-cards).',
      'updated' => '2026-12-24',
    ),
    10 => 
    array (
      'slug' => 'most-expensive-pokemon-cards',
      'title' => 'The most expensive Pokémon cards ever sold',
      'seo_title' => 'The Most Expensive Pokémon Cards Ever Sold',
      'seo_desc' => 'The record-breaking Pokémon cards, from the $16.49 million Pikachu Illustrator to the famous 1st Edition Charizard, explained simply, with sources.',
      'body' => '**The most expensive Pokémon card ever sold is a Pikachu Illustrator graded PSA 10. It sold for $16,492,000 at Goldin on February 16, 2026**, the most anyone has paid at auction for any trading card. It belonged to Logan Paul.

## The top sales

- **$16,492,000: Pikachu Illustrator** (PSA 10), a prize from a 1998 drawing contest. Goldin, February 2026.
- **$8.4 million (reported): "Raincoat" Pikachu**, a prize card from the 2015 Pokémon Art Academy contest. September 2026.
- **$3.72 million: Mudkip by Daisuke Ochiai**, from the same 2015 contest (PSA 10, reported). Fanatics Collect, September 2026.
- **$3,000,000: Trophy Pikachu "No. 1 Trainer"** (PSA 9), a 1997–98 tournament prize. eBay, September 2025.
- **About $1.7 million (reported): Trophy Pikachu "No. 3 Trainer"** (PSA 10). 2026.
- **$550,000: 1st Edition Base Set Charizard** (PSA 10). Heritage Auctions, December 2025.

## Why is the Pikachu Illustrator so special?

It was never sold in shops. A Japanese magazine, CoroCoro Comic, gave it to the winners of an illustration contest in 1998, and only 39 were handed out. The art is by Atsuko Nishida, the artist who designed Pikachu. Logan Paul\'s copy is the only one with a perfect PSA 10 grade.

## What these cards have in common

They\'re incredibly rare (often only a handful exist), in near-perfect condition, and they feature Pokémon everyone loves: Pikachu and Charizard.

## Could I have a valuable card?

Maybe! Old cards in great condition and modern chase cards can be worth a lot. Check yours with [how much are my Pokémon cards worth?](guide:how-much-are-my-pokemon-cards-worth) and [how to tell if your card is rare](guide:rare-pokemon-cards).

## Sources

- [Guinness World Records on the record sale (February 2026)](https://www.guinnessworldrecords.com/news/2026/2/logan-pauls-rare-pokemon-card-becomes-most-expensive-ever-sold-in-record-setting-auction)
- [Sole Retriever on the Fanatics Collect September 2026 auction](https://www.soleretriever.com/news/articles/fanatics-september-premier-auction-recap-cooper-flagg-rare-pokemon-cards-sell-for-millions)
- [Wargamer on the $3 million Trophy Pikachu](https://www.wargamer.com/pokemon-trading-card-game/trophy-no-1-3-million)
- [Cllct on the $550,000 1st Edition Charizard](https://cllct.com/sports-collectibles/sports-cards/rare-1st-edition-charizard-pokemon-card-sells-for-record-550k)',
      'updated' => '2026-12-24',
    ),
    11 => 
    array (
      'slug' => 'pokemon-gift-guide',
      'title' => 'Pokémon card gift guide: the right box for every age and budget',
      'seo_title' => 'Pokémon Card Gift Guide: Best Gifts by Age & Budget',
      'seo_desc' => 'The best Pokémon card gifts by age and budget: stocking fillers, tins, Elite Trainer Boxes, Ultra-Premium Collections and gifts for players and collectors.',
      'body' => 'Buying Pokémon cards for someone? Here\'s what to pick, whatever their age and your budget.

## Small treats and stocking fillers

- **Booster packs** and **blisters**: a few packs, often with a promo card and a coin.
- **Mini tins**: a couple of packs in a little tin to keep.

## Mid-price gifts

- **Tins**: packs plus a big shiny promo card.
- **Booster bundles**: six packs in one box.
- **Battle Decks** and **Build & Battle Boxes**: ready to play.

## The classic present

- **An Elite Trainer Box**: 9 packs, a promo, sleeves, dice and a storage box. The most popular Pokémon gift for a reason.
- **A Pokémon Center Elite Trainer Box**: the extra-special version, with more packs.

## The big wow gift

- **An Ultra-Premium Collection**: packs, several shiny promos and collector extras in a huge box.
- **A booster box**: lots and lots of packs to open together.

## By age

- **Ages 6–8:** tins, blisters and [30th Celebration](set:30th-celebration) products (a Pikachu in every pack!). Pick English cards so they can read them.
- **Ages 8–12:** Elite Trainer Boxes and Battle Decks, so they can start playing properly. Add a binder for their collection.
- **Teens and adults:** Pokémon Center ETBs, Ultra-Premium Collections, Japanese booster boxes or a single chase card.

## Don\'t forget

- **A binder or sleeves** to keep the cards safe: see our [binder guide](guide:pokemon-card-binder-guide).
- **Order early before holidays.** Parcels from Japan take longer around Christmas.

More ideas: [the best Pokémon packs to buy](guide:best-pokemon-packs-to-buy).',
      'updated' => '2026-12-24',
    ),
    12 => 
    array (
      'slug' => 'how-to-spot-fake-pokemon-cards',
      'title' => 'How to spot fake Pokémon cards',
      'seo_title' => 'How to Spot Fake Pokémon Cards: 8 Easy Checks',
      'seo_desc' => 'Eight easy ways to tell a fake Pokémon card from a real one, plus how to avoid fake and resealed packs and boxes when you buy.',
      'body' => 'Fake Pokémon cards are everywhere online and at markets. Here are eight easy checks.

1. **Compare it with a real card.** Put it next to a card you know is genuine. Fakes often look "off" straight away.
2. **Check the spelling and the font.** Typos, odd fonts and wrong symbols are a giveaway.
3. **Look at the colours.** Fakes are often too dark, too bright or blurry.
4. **Check the shine.** Real holo cards shine in a pattern; fakes often have a flat, rainbow-everywhere shine.
5. **Look at the back.** The blue swirls and the Poké Ball should match a real card exactly.
6. **Feel it.** Fakes can feel too glossy, too thin or too stiff.
7. **Check the edge.** Real cards usually show a thin dark line inside the edge.
8. **Too cheap?** A rare card for almost nothing is almost always fake.

## Fake and resealed packs and boxes

- **Packs:** crimped ends should be neat and even. Messy edges, glue or odd foil are warnings.
- **Boxes:** the wrap should be tight and smooth. Loose or wrinkled wrap can mean it was opened and wrapped again.
- **Japanese boxes:** the wrap has little Pokémon logos printed all over it.

## Buy from a shop you trust

The safest way is to buy from a shop that gets its stock from official distribution. Every product at {brand} is real and sealed: see our [authenticity promise](page:authenticity). If you\'re ever unsure about something you bought from us, send a photo and we\'ll check it.',
      'updated' => '2026-12-24',
    ),
    13 => 
    array (
      'slug' => 'pokemon-30th-anniversary',
      'title' => 'Pokémon 30th anniversary: what is 30th Celebration?',
      'seo_title' => 'Pokémon 30th Anniversary Cards: 30th Celebration Explained',
      'seo_desc' => 'What is in the Pokémon 30th Celebration set: a Pikachu in every pack, Mewtwo ex and Mew ex, and which 30th Celebration box to buy for a fan.',
      'body' => 'Pokémon turned 30 in 2026! The first games, Pocket Monsters Red and Green, came out in Japan on February 27, 1996. To celebrate, the trading card game has a special set: **[30th Celebration](set:30th-celebration)**.

## What\'s special about it?

- **A Pikachu in every pack.** There are 30 different Pikachu cards to collect.
- **Mewtwo ex and Mew ex** lead the set: the two famous Pokémon from the very first games.
- **Fan favourites** like Umbreon ex, Salamence ex and Greninja ex.

## Which 30th Celebration box should I buy?

- **For a young fan:** the Eevee 2-Pack Blister, a mini tin, or the Sylveon ex or Greninja ex tin.
- **For a new player:** the Espeon ex or Umbreon ex Battle Deck, ready to play. Get both and play each other.
- **For a classic gift:** the Elite Trainer Box, or the Pokémon Center Elite Trainer Box with extra packs.
- **For a big surprise:** the Ultra-Premium Collection, Day or Night.
- **For opening lots of packs:** the Japanese 30th Celebration booster box, or English booster bundles.
- **Extras:** the Mew and Mewtwo figure collections, the Ditto Premium Collection, and binder and poster collections.

## Should I keep one sealed?

Some families buy one box to open and one to keep as a souvenir. Special anniversary sets are remembered for years: the 25th-anniversary set, [Celebrations](set:celebrations), is still loved today.

Shop everything on the [30th Celebration page](set:30th-celebration).',
      'updated' => '2026-12-24',
    ),
  ),
  'pages' => 
  array (
    0 => 
    array (
      'slug' => 'about',
      'title' => 'About {brand}',
      'seo_title' => 'About Us: A Friendly Pokémon & One Piece Card Shop in Japan',
      'seo_desc' => 'Pokemara is an independent card shop in Japan for players, parents and gift buyers: real Pokémon and One Piece cards, fair prices and friendly help.',
      'body' => '**{brand} is a friendly, independent card shop in Japan.** We send real Pokémon and One Piece cards, from pocket-money packs to big gift boxes, to players, parents and collectors all over the world.

## Why we do this

Pokémon cards are meant to be fun: ripping open a pack, finding your favourite Pokémon, playing a game at the kitchen table. Buying them should be fun too. No fakes, no confusing jargon, no surprise charges. That is the shop we wanted, so we built it.

## Our promises

- **Only real cards.** Everything comes sealed from official distribution. We never open, weigh or reseal anything. [Our authenticity promise](page:authenticity).
- **Fair prices for everyone.** The more of something you buy, the less each one costs, automatically.
- **Help when you need it.** Not sure which box to buy? Ask us on live chat or by email. We reply within {reply_hours} hours.
- **Safe delivery.** Every parcel is tracked, and if something goes wrong you choose a replacement or your money back. [Delivery guarantee](page:delivery-guarantee).
- **No surprises.** Checkout shows any import charges for your country before you pay.

## New to Pokémon cards?

Our [guides](page:guides) explain it all in plain English: [how to play](guide:how-to-play-pokemon-cards), [which box to buy](guide:booster-box-vs-etb-vs-bundle), [the best gifts](guide:pokemon-gift-guide) and [how to keep cards safe](guide:pokemon-card-binder-guide).

## Who we are

{brand} is run by {company}, a company registered in Japan. Our full company details are on the [legal notice](page:legal-notice).

Say hello at [{email}](mailto:{email}) or on the live chat.

{company} · {address}',
    ),
    1 => 
    array (
      'slug' => 'wholesale',
      'title' => 'Bulk orders',
      'seo_title' => 'Buy Pokémon Cards in Bulk: Shops, Clubs & Events',
      'seo_desc' => 'Buying for a shop, a club, a school or an event? Pokemara prices drop automatically as you buy more, and we quote for full cases.',
      'body' => '**Buying lots? Prices drop automatically.** Every product shows its quantity prices, and your cart works them out for you.

## Who buys in bulk

Card shops and clubs, league organisers buying prize packs, schools and libraries running game clubs, and families stocking up for the holidays.

## Full cases and big orders

Send us a [quote request](page:quote) with what you need, and we reply within {reply_hours} hours with a price and the delivery cost. Cases come in their original carton, and big orders ship express with tracking.

See also [how our prices work](page:how-we-price).',
    ),
    2 => 
    array (
      'slug' => 'authenticity',
      'title' => 'Our authenticity promise',
      'seo_title' => 'Real Pokémon Cards Only: Our Authenticity Promise',
      'seo_desc' => 'Every Pokémon and One Piece product at Pokemara is real and factory sealed. Where our stock comes from, and what we do if you are ever unsure.',
      'body' => '**Every card and box we sell is real.** Sealed products arrive exactly as they left the factory.

## Where it comes from

We buy from official distribution in Japan and established distributors. We never buy sealed product from strangers, and we never open, weigh or reseal anything.

## What we check

Every box is checked when it arrives and again before it is posted: the wrap, the box and the corners. Single cards are checked by hand under a bright light. Graded cards are checked against the grading company\'s records.

## If you are ever unsure

Keep the item as it arrived, don\'t open it, and send us photos at [{email}](mailto:{email}). We\'ll look straight away, and if we can\'t show it is real and sealed, you get all your money back, postage included.

Want to know what to look for? See [how to spot fake Pokémon cards](guide:how-to-spot-fake-pokemon-cards).',
    ),
    3 => 
    array (
      'slug' => 'delivery-guarantee',
      'title' => 'Delivery guarantee',
      'seo_title' => 'Delivery Guarantee: Replacement or Your Money Back',
      'seo_desc' => 'Lost, damaged or wrong? Pokemara sends a replacement or gives your money back, postage included. How to claim, step by step.',
      'body' => '**If your parcel is lost, damaged or wrong, we put it right.** You choose: a replacement, or your money back. You never have to deal with the courier.

## What\'s covered

- Lost parcels
- Damage on the way
- Missing items
- The wrong item, language or quantity
- Anything that isn\'t real or isn\'t factory sealed
- Parcels marked delivered that never reached you (after the checks below)

## What you get

- **A replacement**, posted again from Japan at our cost within {hold_hours} hours, or
- **Your money back** for the affected items and their postage (the whole order if the parcel was lost), within 5 working days.

## How to claim

1. Email [{email}](mailto:{email}) with your order reference.
2. Tell us what happened.
3. If something is damaged, missing or wrong, send photos of the box, the label and the items, and keep everything until we\'ve sorted it.
4. We reply within {reply_hours} hours.

## Time limits

- Damaged, missing or wrong items: tell us within 7 days of delivery.
- Lost parcels: tell us once it\'s 10 working days past the latest delivery estimate, or tracking hasn\'t moved for 7 working days.
- Marked delivered but not received: check with neighbours and the tracking page, then tell us within 14 days.

## Not covered

- A wrong address entered at checkout, or a parcel not collected
- Parcels refused because import charges weren\'t paid
- Small factory marks on sealed boxes, like a crease in the wrap (send photos if unsure)
- Which cards are inside packs: that\'s the surprise!
- A late parcel that arrives complete
- Changing your mind, which our [returns policy](page:returns) covers',
    ),
    4 => 
    array (
      'slug' => 'how-we-price',
      'title' => 'How our prices work',
      'seo_title' => 'How Our Prices Work: Buy More, Pay Less Each',
      'seo_desc' => 'Same prices for everyone, automatic quantity discounts, no codes and no account. How Pokemara prices new releases, preorders and older sets.',
      'body' => '**Same prices for everyone, and the more you buy, the less each one costs.**

- **Quantity prices** are shown on every product and applied in your cart automatically. No codes.
- **New sets** are priced from what the stock costs us in Japan.
- **Preorders** keep the price you ordered at.
- **Older sets** that are no longer made follow the market, so their prices can go up or down.
- **Postage** is added at checkout by weight and country, and checkout shows an estimate of any import charges before you pay.',
    ),
    5 => 
    array (
      'slug' => 'preorders',
      'title' => 'Preorders',
      'seo_title' => 'Pokémon & One Piece Preorders: Pay When It Arrives',
      'seo_desc' => 'Preorder new Pokémon and One Piece sets from Japan. Keep today’s price, pay only when stock arrives, and get a full refund if we can’t fill your order.',
      'body' => '**Get new sets first, and pay only when they arrive.**

1. **Order the preorder** like anything else. You get an email straight away.
2. **When the stock is ours**, usually a few weeks before release, we send your invoice.
3. **You pay**, and we post it on or soon after release day.

Good to know: release dates sometimes move, and your order moves with them. If we get less stock than expected, we tell you before you pay. You can cancel free of charge any time before it ships.

See everything on [the preorder list](page:preorder-list).',
    ),
    6 => 
    array (
      'slug' => 'editorial-policy',
      'title' => 'How we write our guides',
      'seo_title' => 'How We Write Our Guides: Editorial Standards',
      'seo_desc' => 'Who writes the Pokemara guides, where our facts come from, how we keep them up to date and how to tell us about a mistake.',
      'body' => 'Our guides are here to help, whether or not you buy from us.

## Who writes them

The {brand} team in Japan: the people who unpack, check and post every order, and who answer your questions on chat every day. Many guides start from those questions.

## Where our facts come from

Official information from The Pokémon Company and Bandai for product contents, rules and release dates; grading companies and auction houses for prices and grades, always with a date; and our own stock for details like pack counts.

## Our rules

- Plain English, no jargon without an explanation.
- No promises that cards will go up in value.
- No guide written just to sell something.
- Every guide shows when it was last checked.

Spotted a mistake? Tell us at [{email}](mailto:{email}) and we\'ll fix it, usually within a day.',
    ),
    7 => 
    array (
      'slug' => 'buy-with-confidence',
      'title' => 'Buy with confidence',
      'seo_title' => 'Buy Pokémon Cards Safely Online from Japan',
      'seo_desc' => 'Real cards, tracked delivery, import charges shown before you pay, a delivery guarantee and friendly help: why it is safe to order from Pokemara.',
      'body' => '- **Real cards only**, sealed from official distribution. [Authenticity promise](page:authenticity)
- **Tracked delivery** from Japan within {hold_hours} hours of payment
- **No surprise charges:** checkout estimates import duty and tax for your country
- **Lost or damaged?** A replacement or your money back. [Delivery guarantee](page:delivery-guarantee)
- **Friendly people** on email and live chat, replying within {reply_hours} hours
- **A registered company** in Japan: [legal notice](page:legal-notice)',
    ),
    8 => 
    array (
      'slug' => 'secure-payments',
      'title' => 'Paying safely',
      'seo_title' => 'Pay Safely: How to Spot a Fake Payment Request',
      'seo_desc' => 'Pokemara never asks for card numbers, passwords or seed phrases, and never sends a new Bitcoin address by chat. Where real payment details come from.',
      'body' => '**Before you pay, make sure the request really comes from {brand}.**

We will **never**: ask for your card number, passwords, one-time codes or wallet seed phrase; ask you to install anything; send a different Bitcoin address by email or chat; or ask you to pay anywhere except the details on your order page or invoice.

**Real payment details** are on your private order page on this website (for Bitcoin), or in the invoice we email from {email} within {reply_hours} hours (for everything else). Our order references start with **PM-**.

Not sure? Don\'t pay: ask us on live chat or at [{email}](mailto:{email}) first.',
    ),
    9 => 
    array (
      'slug' => 'privacy-policy',
      'title' => 'Privacy policy',
      'seo_title' => 'Privacy Policy',
      'seo_desc' => 'What personal information Pokemara collects, why, who sees it, how long we keep it and how to see or delete it.',
      'body' => 'This page explains what personal information {company}, trading as {brand}, collects on this website and what we do with it. Questions? [{email}](mailto:{email}).

## What we collect

- **When you order:** your name, email, phone number, delivery address, company if you give one, and what you buy.
- **When you contact us:** what you write by email, in our forms or on live chat.
- **Automatically:** basic information every browser sends (like your IP address) and one session cookie that keeps your cart working. See the [cookie policy](page:cookie-policy).

We never see or store card numbers.

## What we use it for

Packing, posting and supporting your order (including customs forms), answering your messages and keeping the site safe. We don\'t sell your information, and we don\'t send marketing emails unless you ask.

## Who sees it

Only who needs to: couriers and customs, your payment provider, our web host and email provider, and our live chat provider if you use the chat.

## How long we keep it

Order records for as long as Japanese tax rules require. Anything else, we delete when you ask.

## Your rights

Email us to see, correct or delete your information. We reply within {reply_hours} hours.

If this policy changes, the new version and its date appear here.',
    ),
    10 => 
    array (
      'slug' => 'terms',
      'title' => 'Terms of sale',
      'seo_title' => 'Terms of Sale',
      'seo_desc' => 'The terms for orders placed with Pokemara: prices, payment, delivery, import charges, preorders, returns and liability.',
      'body' => 'These terms apply to every order you place with {company} ({brand}) on this website. Placing an order means you accept them.

**Prices** are in US dollars; other currencies are shown for convenience. Quantity prices apply to one product in one order.

**Orders.** We hold your items for {hold_hours} hours while you pay; unpaid orders may then be cancelled. If something is out of stock or was listed at an obviously wrong price, we may cancel it and refund you in full.

**Payment.** You can pay with the methods shown at checkout for your country. We post your order once payment has cleared.

**Delivery and import charges.** Orders are posted tracked from Japan; delivery times are estimates. You pay any import duty, tax and courier fees in your country, unless checkout says we pay them. Our [delivery guarantee](page:delivery-guarantee) covers loss and damage.

**Cancelling and returns.** Cancel free of charge before your order ships. Returns follow our [returns policy](page:returns), and preorders our [preorder terms](page:preorders).

**What\'s inside packs** is random, so we can\'t promise which cards a pack or box contains.

**Trademarks.** {brand} is an independent shop, not connected with or endorsed by The Pokémon Company, Nintendo, Creatures, GAME FREAK, Bandai or any other publisher. Trademarks belong to their owners.

**Liability.** Our liability for an order is limited to what you paid for it, except where the law says otherwise.

{company} · {address} · [{email}](mailto:{email})',
    ),
    11 => 
    array (
      'slug' => 'cookie-policy',
      'title' => 'Cookie policy',
      'seo_title' => 'Cookie Policy',
      'seo_desc' => 'The few cookies Pokemara uses to make the shop work. No advertising or tracking cookies.',
      'body' => 'We only use cookies to make the shop work.

- **Session cookie:** keeps your cart and checkout working, and ends with your visit.
- **Currency:** remembers the currency you picked.
- **View:** your browser remembers grid or list view (kept on your device only).
- **Live chat:** if the chat is switched on, Tawk.to uses its own cookies so a chat carries on between pages.

No advertising cookies and no tracking across other websites. You can delete cookies in your browser settings, but the cart needs the session cookie.',
    ),
    12 => 
    array (
      'slug' => 'accessibility',
      'title' => 'Accessibility',
      'seo_title' => 'Accessibility Statement',
      'seo_desc' => 'How Pokemara makes its shop easy to use for everyone, and how to tell us if something gets in your way.',
      'body' => 'We want everyone to be able to shop at {brand} easily.

- Everything works with a keyboard, with a clear focus outline.
- Text is easy to read, with strong contrast, and pages fit any screen and zoom level.
- Images have descriptions, and animations calm down if your device asks for less motion.
- Every form field has a label, and errors are explained right next to the field.

Something in your way? Email [{email}](mailto:{email}) and tell us where. We\'ll fix it, and help you order another way in the meantime.',
    ),
  ),
);
