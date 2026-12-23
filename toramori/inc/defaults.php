<?php
/* Starting data for a fresh install. On first load it is copied to data/store.php,
   and from then on everything is edited in admin.php — not here.
   Category, series, set, collection and guide text lives in content.php. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

$d = [
  'settings' => [
    'brand'         => 'Toramori',
    'kanji'         => 'トラモリ',
    'tagline'       => 'Sealed Pokémon & One Piece cards, wholesale from Japan',
    'legal_name'    => 'Ippo Co., Ltd. (株式会社一歩)',
    'address'       => '4-7-1 Hakusancho, Tajimi-shi, Gifu 507-0038, Japan',
    /* the company behind the shop, for the Legal notice (特定商取引法に基づく表記), the footer and the company details on policy pages */
    'legal_name_ja' => '株式会社一歩',
    'corp_number'   => '6200001022959',   /* 法人番号 on the National Tax Agency's register */
    'owner'         => 'Okubo Shingo',
    'owner_ja'      => '大久保 真吾',
    'address_ja'    => '〒507-0038 岐阜県多治見市白山町4丁目7番地の1',
    'ship_from'     => '4-chōme Sotokanda, Chiyoda-ku, Tokyo 101-0021, Japan',
    'ship_from_ja'  => '〒101-0021 東京都千代田区外神田4丁目',
    'legal_updated' => '2026-11-27',
    'email'         => 'support@toramori.com',
    'phone'         => '',
    'order_email'   => 'support@toramori.com',
    'domain'        => 'https://toramori.com',
    'reply_hours'   => 12,
    'hold_hours'    => 48,
    'min_order_usd' => 100,
    'strip_text'    => 'Tracked from Japan · Sealed Japanese & English product · Bulk prices shown on every item',
    'strip_link_text' => 'Aura Seeker preorders open →',
    'strip_link_url'  => 'index.php?p=product&id=aura-seeker-booster-box',
    'hero_title'    => 'Sealed in Japan. Priced in the open.',
    'hero_lede'     => 'Sealed Pokémon cards in Japanese and English, plus the One Piece Card Game: booster boxes, Elite Trainer Boxes, Pokémon Center ETBs, collections, sealed cases and graded singles. Built for card shops, online stores, event organizers and distributors. Nothing to apply for: each listing shows its minimum and every bulk price.',
    'footer_blurb'  => 'An independent Japanese distributor of Pokémon and One Piece trading cards, sending sealed product and singles from Japan to card shops, online stores, event organizers and distributors in every country.',
    'shipping_reviewed' => true,         /* the TCGplayer-based starting rates below are the shop's rates (Admin → Shipping) */
    'pretty_urls'   => false,            /* clean addresses like /products/151-booster-box: switched on by themselves when the host supports them */
    'pretty_auto'   => false,            /* set once that automatic switch has happened, so turning them off in the admin sticks */
    'free_ship_usd' => 2000,             /* free Standard shipping from this goods total (USD); 0 = off */
    'content_version' => 23,              /* set by the shop: which built-in content updates are applied */
    'moved_to'      => '',               /* an old domain running this code can send every visitor here (301) */
    'google_verify' => '', 'bing_verify' => '',   /* Search Console / Bing verification codes (Admin → Settings) */
    /* SMTP for order emails (Admin → Settings → Email); blank host = the web host's mail() */
    'smtp_host' => '', 'smtp_port' => 465, 'smtp_secure' => 'ssl', 'smtp_user' => '', 'smtp_pass' => '',

    /* Bitcoin: orders paid with a "Bitcoin" payment method are paid to this address from the order page */
    'btc_address'       => 'bc1qhvgghjapwsugh4nnckh0skqar7jcg5xmu36jpl',
    'btc_quote_minutes' => 60,           /* how long a BTC amount is held before it is renewed at the current price */
    'btc_confirmations' => 1,            /* blockchain confirmations before an order is marked Paid */

    /* live chat: Toramori's own Tawk.to widget (change it in Admin → Settings → Live chat; Tawk.to: Administration → Channels → Chat Widget).
       Empty = no chat. It loads after the page has finished loading, so it never slows the shop down */
    'chat_code' => '<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src=\'https://embed.tawk.to/6ad91666d1147334584a91d7/default\';
s1.charset=\'UTF-8\';
s1.setAttribute(\'crossorigin\',\'*\');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->',
  ],

  'currencies' => [
    'USD' => ['rate'=>1,    'sym'=>'$',   'dec'=>2],
    'EUR' => ['rate'=>0.87635, 'sym'=>'€', 'dec'=>2],
    'JPY' => ['rate'=>156,  'sym'=>'¥',   'dec'=>0],
    'GBP' => ['rate'=>0.79, 'sym'=>'£',   'dec'=>2],
    'CAD' => ['rate'=>1.37, 'sym'=>'CA$', 'dec'=>2],
    'AUD' => ['rate'=>1.52, 'sym'=>'A$',  'dec'=>2],
  ],


  /* status: in | new | low | preorder | soldout.  cond: Sealed | Graded | Near Mint | Lightly Played.
     ladder: [min_qty, unit_price_usd] ascending.  weight: kg per unit (used for shipping) */
  'products' => [
    ['id'=>'storm-emeralda-elite-trainer-box', 'sku'=>'PK-ETB-SE-01',
     'name'=>'Storm Emeralda Elite Trainer Box', 'set'=>'Storm Emeralda', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[6,38.00],[18,36.09],[36,34.89]],
     'desc'=>'Storm Emeralda Elite Trainer Box, English, from the Pokémon TCG\'s Mega Evolution era, in its factory seal.

In the storage box: booster packs, the set promo, card sleeves, dice, damage counters and Energy cards, so a buyer can open Storm Emeralda and play it the same evening. Shops usually stock it beside [Storm Emeralda booster boxes](product:storm-emeralda-m6-booster-box).

- Storm Emeralda Elite Trainer Box, factory sealed
- Packs, promo, sleeves, dice, damage counters and Energy
- Order in sixes; cheaper from 18 and again from 36'],
    ['id'=>'30th-celebration-m6a-booster-box', 'sku'=>'PK-BB-M6A-01',
     'name'=>'30th Celebration (M6A) Booster Box', 'set'=>'30th Celebration', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,161.99],[12,153.49],[24,148.99]],
     'desc'=>'Japanese 30th Celebration (M6A) booster box, the anniversary set for thirty years of Pokémon, in its factory seal.

The set mixes new cards with classic Pokémon artwork brought back for the anniversary, and its pull rate runs high. Collectors and openers both want it: crack a box for the hits, or put one away sealed as a piece of Pokémon history.

- Japanese 30th Celebration booster box (M6A), factory sealed
- Classic illustrations reprinted, with a high pull rate
- Cheaper from 12 boxes and again from 24
- Also in the anniversary range: the [30th Celebration Elite Trainer Box](product:30th-celebration-elite-trainer-box) and the [special boxes](set:30th-celebration)'],
    ['id'=>'mega-rayquaza-ex-mur', 'sku'=>'PK-SGL-MRAY-MUR',
     'name'=>'Mega Rayquaza ex — Master Ultra Rare (Japanese)', 'set'=>'Storm Emeralda', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,1207.30],[3,1146.49],[6,1110.49]],
     'desc'=>'Mega Rayquaza ex Master Ultra Rare, Japanese, from Storm Emeralda: the highest rarity in the set.

Rayquaza has drawn collectors since its very first cards, and this Master Ultra Rare tops Storm Emeralda\'s rarity ladder. We send every copy Near Mint in a sleeve and toploader, and note any condition details on the invoice.

- Japanese print, Storm Emeralda (M6)
- Master Ultra Rare
- Near Mint; ships in a sleeve and toploader
- Cheaper from 3 copies and again from 6'],
    ['id'=>'mega-gengar-ex-sir', 'sku'=>'PK-SGL-MGEN-SIR',
     'name'=>'Mega Gengar ex — Special Illustration Rare', 'set'=>'Mega Dream ex', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,1033.50],[3,981.49],[6,950.49]],
     'desc'=>'Mega Gengar ex Special Illustration Rare, Japanese, from Mega Dream ex.

Few Pokémon have a fan base as loyal as Gengar\'s, and this full-art Special Illustration Rare is one of the best Gengar cards of the Mega Evolution era. Ships Near Mint in a sleeve and toploader.

- Japanese print, Mega Dream ex (M2A)
- Special Illustration Rare, full art
- Cheaper from 3 copies and again from 6
- Browse more [Gengar Pokémon cards](cards:gengar-pokemon-cards)'],
    ['id'=>'30th-celebration-elite-trainer-box', 'sku'=>'PK-ETB-30C-01',
     'name'=>'30th Celebration Elite Trainer Box', 'set'=>'30th Celebration', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,34.29],[24,32.49]],
     'desc'=>'Pokémon TCG: 30th Celebration Elite Trainer Box: nine packs of the 30th-anniversary expansion and the complete kit to play them.

Thirty years of Pokémon, in one set. Mewtwo ex and Mew ex lead, with Umbreon ex, Salamence ex and Greninja ex close behind, and every pack carries a Pikachu: there are 30 different Pikachu rares to find. Buying by volume? The [sealed 10-box case](product:30th-celebration-elite-trainer-box-case-10-ct) is cheaper per box.

- 9 booster packs of Pokémon TCG: 30th Celebration
- Full-art foil Nidorina promo
- 65 sleeves and 16 foil Basic Energy cards
- Player\'s guide to the expansion
- 6 damage-counter dice, a competition-legal coin-flip die and a plastic coin
- Storage box with 6 dividers and a Pokémon TCG Live code card
- Order in fours; best price from 24'],
    ['id'=>'storm-emeralda-m6-booster-box', 'sku'=>'PK-BB-M6-01',
     'name'=>'Storm Emeralda (M6) Booster Box', 'set'=>'Storm Emeralda', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,65.59],[24,62.29]],
     'desc'=>'Japanese Storm Emeralda (M6) booster box, factory sealed: the Mega Evolution set fronted by Mega Rayquaza ex.

The [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur) and its [Special Illustration Rare](product:mega-rayquaza-ex-sar-245-191-near-mint) are the cards everyone opens Storm Emeralda for, so sealed boxes stay in demand with collectors and breakers. Buy in sixes, or take a [sealed 12-box case](product:storm-emeralda-booster-box-case-12-ct) for the lowest price per box.

- Japanese Mega Evolution booster box (M6), factory sealed
- Hits to chase: Mega Rayquaza ex Master Ultra Rare and Special Illustration Rare
- Lowest price per box from 24'],
    ['id'=>'abyss-eye-elite-trainer-box', 'sku'=>'PK-ETB-AE-01',
     'name'=>'Abyss Eye Elite Trainer Box', 'set'=>'Abyss Eye', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[6,35.50],[18,33.69],[36,32.59]],
     'desc'=>'Abyss Eye Elite Trainer Box, English, from the Pokémon TCG\'s Mega Evolution era, in its factory seal.

Packs, a promo card, sleeves, dice and damage counters in a storage box: the friendly way into Abyss Eye, and a natural partner to [booster boxes](product:abyss-eye-m5-booster-box) on the shelf.

- Abyss Eye Elite Trainer Box, factory sealed
- Order in sixes; cheaper from 18 and again from 36'],
    ['id'=>'30th-celebration-greninja-ex-box', 'sku'=>'PK-PRM-GRE-01',
     'name'=>'30th Celebration Greninja ex Box', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false,
     'ladder'=>[[6,19.40],[18,18.39],[36,17.79]],
     'desc'=>'30th Celebration collection box with a Greninja ex promo card and booster packs.

Boxes like this sell one at a time and as gifts, and the case prices at 18 and 36 leave a healthy margin. Stock it next to the [Sylveon ex Box](product:30th-celebration-sylveon-ex-box).

- Greninja ex promo and booster packs
- From the [30th Celebration](set:30th-celebration) range
- Order in sixes; cheaper from 18 and again from 36'],
    ['id'=>'heat-wave-arena-sv9a-booster-box', 'sku'=>'PK-BB-SV9A-01',
     'name'=>'Heat Wave Arena (SV9a) Booster Box', 'set'=>'Heat Wave Arena', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,67.49],[18,64.09],[36,62.09]],
     'desc'=>'Japanese Heat Wave Arena (SV9a) booster box from the Scarlet & Violet era, factory sealed.

Shops that run drafts and league nights reorder Heat Wave Arena again and again, and collectors of Japanese Scarlet & Violet product keep opening it.

- Japanese Heat Wave Arena booster box (SV9a), factory sealed
- One of the [Scarlet & Violet sets](set:scarlet-violet)
- Cheaper from 18 boxes and again from 36'],
    ['id'=>'glory-of-team-rocket-sv10-booster-box', 'sku'=>'PK-BB-SV10-01',
     'name'=>'Glory of Team Rocket (SV10) Booster Box', 'set'=>'Glory of Team Rocket', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,134.99],[18,127.99],[36,123.99]],
     'desc'=>'Team Rocket\'s Pokémon return in Glory of Team Rocket (SV10). This is the Japanese booster box, factory sealed and shipped from Japan.

It\'s one of the most requested Japanese sets of the Scarlet & Violet era, and our allocation of it tends to sell out fast.

- Japanese SV10 booster box, factory sealed
- From our [Scarlet & Violet](set:scarlet-violet) range
- Cheaper from 18 boxes, and again from 36'],
    ['id'=>'mega-start-deck-100-battle-collection', 'sku'=>'PK-PRM-MSD100-01',
     'name'=>'MEGA Start Deck 100 Battle Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>12, 'step'=>12, 'status'=>'in', 'release'=>'', 'weight'=>1.2, 'hidden'=>false,
     'ladder'=>[[12,35.40],[72,33.59]],
     'desc'=>'MEGA Start Deck 100 Battle Collection: Pokémon TCG decks for new players, ready to play out of the box.

No deck building, no rules homework: open a start deck and play. That makes it the easiest way to learn the Pokémon card game, and for shops a cheap entry product for league nights and beginner events.

- Ready-to-play Mega Evolution-era decks
- Sold in cases of 12; best price from 72'],
    ['id'=>'starter-set-ex-zorua-and-zoroark-ex', 'sku'=>'PK-PRM-SSZOR-01',
     'name'=>'Starter Set ex — Zorua & Zoroark ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>12, 'step'=>12, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false,
     'ladder'=>[[12,35.40],[72,33.59]],
     'desc'=>'Starter Set ex: a Zorua and Zoroark ex deck, ready to play.

A full deck around Zoroark ex that plays straight from the box. It makes a good first deck for a new player, and an easy add-on sale next to booster boxes.

- Zorua & Zoroark ex deck, ready to play
- Sold in cases of 12; best price from 72'],
    ['id'=>'premium-trainer-box-mega', 'sku'=>'PK-PRM-PTBM-01',
     'name'=>'Premium Trainer Box MEGA', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,87.20],[24,82.79]],
     'desc'=>'Premium Trainer Box MEGA, from the Mega Evolution era of the Pokémon TCG.

It pairs booster packs with play accessories for players putting together their first Mega Evolution deck, and it makes a generous gift.

- Premium trainer box, Mega Evolution era
- Order in fours; best price per unit from 24'],
    ['id'=>'151-booster-box', 'sku'=>'PK-BB-SV2A-01',
     'name'=>'151 Booster Box', 'set'=>'151', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,251.99],[36,238.99]],
     'desc'=>'Japanese 151 (SV2a) booster box, factory sealed: 20 packs of 7 cards from the set that returns to the first 151 Pokémon.

From Bulbasaur to Mew, 151 redraws the original Pokémon in modern art with full-art rares, and it\'s among the most collected sets of Scarlet & Violet. The card to pull is the [Charizard ex Special Illustration Rare](product:151-charizard-ex-special-illustration-rare). An English version followed as Scarlet & Violet—151, but Japan\'s came out first and many collectors still prefer it.

- Japanese 151 booster box (SV2a), factory sealed: 20 packs of 7 cards
- Hit to chase: Charizard ex Special Illustration Rare
- Order in sixes; best price from 36 boxes
- First Japanese box? Here\'s [how Japanese Pokémon cards differ](guide:japanese-pokemon-cards)'],
    ['id'=>'151-charizard-ex-special-illustration-rare', 'sku'=>'PK-SGL-CHAR-151',
     'name'=>'151 Charizard ex — Special Illustration Rare', 'set'=>'151', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,328.80],[6,311.99]],
     'desc'=>'Charizard ex Special Illustration Rare, Japanese, from 151 (SV2a).

Charizard ranks among the most collected Pokémon in the card game, and its 151 Special Illustration Rare is one of the defining Charizard cards of Scarlet & Violet. Ships Near Mint in a sleeve and toploader.

- Japanese print, 151 (SV2a)
- Special Illustration Rare, full art
- Cheaper from 6 copies
- Browse more [Charizard Pokémon cards](cards:charizard-pokemon-cards)'],
    ['id'=>'storm-emeralda-booster-box-case-12-ct', 'sku'=>'PK-BB-M6-C12',
     'name'=>'Storm Emeralda Booster Box Case (12-ct)', 'set'=>'Storm Emeralda', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>5.6, 'hidden'=>false,
     'pack'=>[12,'booster box'], 'ladder'=>[[1,762.49],[2,724.99],[4,716.99],[6,693.99]],
     'desc'=>'Twelve Japanese Storm Emeralda (M6) booster boxes in one sealed case, sold and priced by the case.

Shops and breakers buying Storm Emeralda in quantity save on every box compared with single-box prices, and save again from six cases. The draw is the [Mega Rayquaza ex Master Ultra Rare](product:mega-rayquaza-ex-mur).

- 12 Japanese Storm Emeralda booster boxes per case
- Cheaper per box than buying singly; a further step down from 6 cases
- Top card: Mega Rayquaza ex Master Ultra Rare'],
    ['id'=>'aura-seeker-booster-box', 'sku'=>'PK-BB-MLZ-01',
     'name'=>'Aura Seeker (Hadou Seeker) Booster Box', 'set'=>'Aura Seeker (Hadou Seeker)', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'preorder', 'release'=>'November 2026', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,62.99],[18,59.79],[36,57.89]],
     'desc'=>'Preorder for the Japanese Aura Seeker (Hadou Seeker) booster box, a coming Mega Evolution set.

Preordering holds your allocation before release at the bulk prices listed. We invoice when the stock is allocated to you, not when you order, and boxes leave Japan once released and paid for.

- Japanese booster box, factory sealed, on preorder
- Pay nothing today: invoiced at allocation
- Order in sixes; best price from 36 boxes'],
    ['id'=>'starter-set-ex-eevee-ex', 'sku'=>'PK-PRM-SSEEV-01',
     'name'=>'Starter Set ex — Eevee ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>10, 'step'=>10, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false,
     'ladder'=>[[10,59.00],[60,55.99]],
     'desc'=>'Starter Set ex: an Eevee ex deck, ready to play.

A full deck around Eevee ex that plays straight from the box: an easy first buy for a new player, and a gift that goes down well.

- Eevee ex deck, ready to play
- Sold in cases of 10; best price from 60'],
    ['id'=>'pokemon-tcg-card-storage-box-booster-box-display', 'sku'=>'PK-ACC-STOR-01',
     'name'=>'Pokémon TCG Card Storage Box — Booster Box Display', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.25, 'hidden'=>false,
     'ladder'=>[[6,7.90],[36,7.49]],
     'desc'=>'Pokémon TCG card storage box, styled after a booster box display.

Cards stand upright and flat inside, sleeved or loose, and the box looks good enough to leave on the counter. Pokémon cards measure 63 × 88 mm: our [Pokémon card size guide](guide:pokemon-card-size) has the details.

- Card storage box styled as a booster display
- Order in sixes; best price from 36'],
    ['id'=>'pokemon-tcg-9-pocket-binder-mega-evolution-series', 'sku'=>'PK-ACC-BIND-ME',
     'name'=>'Pokémon TCG 9-Pocket Binder — Mega Evolution Series', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false,
     'ladder'=>[[6,27.90],[36,26.49]],
     'desc'=>'Pokémon card binder with 9-pocket pages and Mega Evolution artwork.

Nine standard Pokémon cards per page, so a growing collection stays in order and full-art pulls get shown off properly. Cards in a single sleeve fit with room to spare; the [card size guide](guide:pokemon-card-size) lists sleeve sizes.

- 9-pocket card binder
- Mega Evolution artwork
- Order in sixes; best price from 36'],
    ['id'=>'celebi-and-furret-deck-sleeves', 'sku'=>'PK-ACC-SLV-CELF',
     'name'=>'Celebi & Furret Deck Sleeves', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>24, 'step'=>24, 'status'=>'in', 'release'=>'', 'weight'=>0.06, 'hidden'=>false,
     'ladder'=>[[24,11.50],[144,10.89]],
     'desc'=>'Celebi and Furret deck sleeves, sized for standard Pokémon cards.

Sleeves keep cards safe at the table and in the binder, and character designs like these are easy add-on sales at the till.

- Sized for standard 63 × 88 mm cards
- Order in 24s; best price from 144'],
    ['id'=>'pikachu-ditto-ver-deck-sleeves', 'sku'=>'PK-ACC-SLV-PIKD',
     'name'=>'Pikachu (Ditto Ver.) Deck Sleeves', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>24, 'step'=>24, 'status'=>'in', 'release'=>'', 'weight'=>0.06, 'hidden'=>false,
     'ladder'=>[[24,11.50],[144,10.89]],
     'desc'=>'Pikachu deck sleeves in its Ditto-version artwork, sized for standard Pokémon cards.

Sleeves keep cards safe at the table and in the binder, and character designs like these are easy add-on sales at the till.

- Sized for standard 63 × 88 mm cards
- Order in 24s; best price from 144'],
    ['id'=>'storm-emeralda-mega-rayquaza-deck-sleeves', 'sku'=>'PK-ACC-SLV-MRAY',
     'name'=>'Storm Emeralda Mega Rayquaza Deck Sleeves', 'set'=>'Storm Emeralda', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>24, 'step'=>24, 'status'=>'in', 'release'=>'', 'weight'=>0.06, 'hidden'=>false,
     'ladder'=>[[24,11.50],[144,10.89]],
     'desc'=>'Mega Rayquaza deck sleeves from the Storm Emeralda release, sized for standard Pokémon cards.

Sleeves keep cards safe at the table and in the binder, and character designs like these are easy add-on sales at the till. They go naturally with [Storm Emeralda booster boxes](product:storm-emeralda-m6-booster-box).

- Sized for standard 63 × 88 mm cards
- Order in 24s; best price from 144'],
    ['id'=>'ultra-pro-pikachu-alcove-tower-deck-box', 'sku'=>'PK-ACC-UP-ALCT',
     'name'=>'Ultra PRO Pikachu Alcove Tower Deck Box', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>12, 'step'=>12, 'status'=>'in', 'release'=>'', 'weight'=>0.2, 'hidden'=>false,
     'ladder'=>[[12,18.50],[72,17.49]],
     'desc'=>'Ultra PRO Alcove Tower deck box with Pikachu artwork.

A tough box for carrying a sleeved deck to league nights and tournaments, and the Pikachu art does the selling.

- Ultra PRO Alcove Tower deck box
- Pikachu design
- Order in 12s; best price from 72'],
    ['id'=>'ultra-pro-pikachu-deck-protector-sleeves-65-ct', 'sku'=>'PK-ACC-UP-SLV65',
     'name'=>'Ultra PRO Pikachu Deck Protector Sleeves (65 ct)', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>24, 'step'=>24, 'status'=>'in', 'release'=>'', 'weight'=>0.06, 'hidden'=>false,
     'ladder'=>[[24,9.10],[144,8.59]],
     'desc'=>'A pack of 65 Ultra PRO Deck Protector sleeves printed with Pikachu, sized for standard Pokémon cards.

They suit a 60-card deck with spares, and protect cards in a binder or box just as well. Not sure which sleeve fits which card? The [Pokémon card size guide](guide:pokemon-card-size) explains it.

- 65 Pikachu sleeves per pack
- Standard size, for 63 × 88 mm cards
- Order in 24s; lowest price at 144'],
    ['id'=>'pokemon-playmat-assorted-designs', 'sku'=>'PK-ACC-MAT-AST',
     'name'=>'Pokémon Playmat — Assorted Designs', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>10, 'step'=>5, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false,
     'ladder'=>[[10,22.00],[50,20.89]],
     'desc'=>'Pokémon playmats, mixed designs.

A playmat keeps cards clean during a game and marks out the play area. Players pick them up as add-ons and shops sell them steadily. Designs vary from shipment to shipment.

- Mixed Pokémon designs
- Minimum 10, then in fives; best price from 50'],
    ['id'=>'pokemon-deck-box-assorted', 'sku'=>'PK-ACC-DBX-AST',
     'name'=>'Pokémon Deck Box — Assorted', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>20, 'step'=>10, 'status'=>'in', 'release'=>'', 'weight'=>0.1, 'hidden'=>false,
     'ladder'=>[[20,9.40],[100,8.89]],
     'desc'=>'Pokémon deck boxes, mixed designs.

A deck box protects a sleeved deck in a bag or pocket, and it sells steadily next to sleeves and playmats. Designs vary from shipment to shipment.

- Mixed Pokémon designs
- Minimum 20, then in tens; best price from 100'],
    ['id'=>'pokemon-card-sleeves-64-ct-assorted-designs', 'sku'=>'PK-ACC-SLV64-AST',
     'name'=>'Pokémon Card Sleeves (64 ct) — Assorted Designs', 'set'=>'', 'cat'=>'accessories', 'cond'=>'Sealed',
     'moq'=>20, 'step'=>10, 'status'=>'in', 'release'=>'', 'weight'=>0.06, 'hidden'=>false,
     'ladder'=>[[20,6.20],[100,5.79]],
     'desc'=>'Packs of 64 Pokémon card sleeves, with the designs mixed across each order.

Japanese and English Pokémon cards are the same 63 × 88 mm size, so one sleeve fits both and keeps them Near Mint in play or in storage. The mix of designs depends on the shipment.

- 64 sleeves per pack
- For Japanese and English Pokémon cards alike
- Minimum 20, then in tens; lowest price at 100'],
    ['id'=>'mega-rayquaza-ex-sar-245-191-near-mint', 'sku'=>'PK-SGL-MRAY-SAR245',
     'name'=>'Mega Rayquaza ex SAR #245/191 — Near Mint', 'set'=>'Storm Emeralda', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>3, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[3,102.00],[25,96.89]],
     'desc'=>'Card 245/191 from Japanese Storm Emeralda: Mega Rayquaza ex as a full-art Special Illustration Rare, in Near Mint condition.

If the [Master Ultra Rare](product:mega-rayquaza-ex-mur) is out of budget, this is the other way to own the set\'s centrepiece Pokémon in full art, at a fraction of the price.

- Set: Storm Emeralda (M6), Japanese
- Number 245/191, Special Illustration Rare
- Condition: Near Mint; packed in a sleeve and toploader
- Sold from 3 copies; lowest price at 25'],
    ['id'=>'pikachu-ex-sar-240-191-psa-10-gem-mint', 'sku'=>'PK-SGL-PIKA-PSA10',
     'name'=>'Pikachu ex SAR #240/191 — PSA 10 Gem Mint', 'set'=>'', 'cat'=>'singles', 'cond'=>'Graded',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.15, 'hidden'=>false,
     'ladder'=>[[1,495.00],[3,469.99]],
     'desc'=>'Pikachu ex, Special Illustration Rare #240/191, in a PSA 10 Gem Mint slab.

A 10 is the top of PSA\'s scale: the card has been inspected, judged virtually flawless and sealed in a tamper-evident holder. Pikachu appeals to every kind of buyer, and at this grade it\'s a card people keep rather than trade.

- Card: Pikachu ex SIR #240/191
- Grade: PSA 10 Gem Mint
- Sent in its original PSA slab
- See the rest of our [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards)'],
    ['id'=>'mega-floette-ex-japanese', 'sku'=>'PK-SGL-MFLO',
     'name'=>'Mega Floette ex (Japanese)', 'set'=>'Ninja Spinner', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,56.40],[6,53.49]],
     'desc'=>'Mega Floette ex, Japanese, from Ninja Spinner (M4), Near Mint.

One of the new Mega Pokémon ex that debuted in Ninja Spinner. Ships in a sleeve and toploader.

- Japanese print, from [Ninja Spinner](set:ninja-spinner) (M4)
- Near Mint; ships in a sleeve and toploader
- Cheaper from 6 copies'],
    ['id'=>'mega-excadrill-ex-japanese', 'sku'=>'PK-SGL-MEXC',
     'name'=>'Mega Excadrill ex (Japanese)', 'set'=>'Abyss Eye', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,65.80],[6,62.49]],
     'desc'=>'Mega Excadrill ex, Japanese, from Abyss Eye (M5), Near Mint.

One of the Mega Pokémon ex that debuted in Abyss Eye. Ships in a sleeve and toploader.

- Japanese print, from [Abyss Eye](set:abyss-eye) (M5)
- Near Mint; ships in a sleeve and toploader
- Cheaper from 6 copies'],
    ['id'=>'mega-greninja-ex-japanese', 'sku'=>'PK-SGL-MGRE',
     'name'=>'Mega Greninja ex (Japanese)', 'set'=>'Ninja Spinner', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,84.60],[6,80.29]],
     'desc'=>'Mega Greninja ex, Japanese, from Ninja Spinner (M4), Near Mint.

Greninja has been a fan favourite for years, and Mega Greninja ex is one of the stars of Ninja Spinner. Ships in a sleeve and toploader.

- Japanese print, from [Ninja Spinner](set:ninja-spinner) (M4)
- Near Mint; ships in a sleeve and toploader
- Cheaper from 6 copies'],
    ['id'=>'mega-darkrai-ex-japanese', 'sku'=>'PK-SGL-MDRK',
     'name'=>'Mega Darkrai ex (Japanese)', 'set'=>'Abyss Eye', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,182.30],[6,172.99]],
     'desc'=>'Mega Darkrai ex, Japanese, from Abyss Eye (M5), Near Mint.

Darkrai is a much-loved Mythical Pokémon, and Mega Darkrai ex is one of the lead cards of Abyss Eye. Ships in a sleeve and toploader.

- Japanese print, from [Abyss Eye](set:abyss-eye) (M5)
- Near Mint; ships in a sleeve and toploader
- Cheaper from 6 copies'],
    ['id'=>'pikachu-ex-special-illustration-rare-277-217', 'sku'=>'PK-SGL-PIKA-SAR277',
     'name'=>'Pikachu ex — Special Illustration Rare #277/217', 'set'=>'', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,362.70],[6,344.49]],
     'desc'=>'Number 277/217: Pikachu ex as a Special Illustration Rare, in Near Mint condition.

The full-art treatment of Pokémon\'s own mascot, and a card that can anchor a binder page or a display case on its own. We pack it in a sleeve and toploader before it leaves.

- Pikachu ex, card 277/217
- Special Illustration Rare with full-art design
- Condition: Near Mint
- More of the mascot: [Pikachu Pokémon cards](cards:pikachu-pokemon-cards)'],
    ['id'=>'mega-charizard-y-ex-hyper-rare', 'sku'=>'PK-SGL-MCHY-HR',
     'name'=>'Mega Charizard Y ex — Hyper Rare', 'set'=>'', 'cat'=>'singles', 'cond'=>'Near Mint',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.05, 'hidden'=>false,
     'ladder'=>[[1,410.60],[6,389.99]],
     'desc'=>'Mega Charizard Y ex Hyper Rare: a gold Charizard card from the Mega Evolution era.

Hyper Rares are the textured gold cards that sit above everything else in a set, and a Charizard one is always near the top of want lists. Ships Near Mint in a sleeve and toploader.

- Hyper Rare, textured gold
- Near Mint
- Cheaper from 6 copies
- Why [gold Pokémon cards](guide:pokemon-card-rarities) are so scarce'],
    ['id'=>'30th-celebration-premium-deck-set-espeon-and-umbreon', 'sku'=>'PK-PRM-30C-ESUM',
     'name'=>'30th Celebration Premium Deck Set — Espeon & Umbreon', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.2, 'hidden'=>false,
     'ladder'=>[[1,432.80],[6,410.99]],
     'desc'=>'30th Celebration Premium Deck Set with Espeon and Umbreon: an anniversary piece made for collectors.

Espeon and Umbreon are two of the best-loved Eevee evolutions, and this premium set makes them the centrepiece of Pokémon\'s 30th anniversary. Buy one at a time, or six or more for a lower price.

- 30th Celebration Premium Deck Set: Espeon & Umbreon
- Anniversary collectible
- Sold singly; cheaper from 6'],
    ['id'=>'30th-celebration-sylveon-ex-box', 'sku'=>'PK-PRM-SYL-01',
     'name'=>'30th Celebration Sylveon ex Box', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false,
     'ladder'=>[[6,19.40],[36,18.39]],
     'desc'=>'Sylveon ex leads this 30th Celebration collection box, which pairs a promo with sealed booster packs.

Stock it with its partner, the [Greninja ex Box](product:30th-celebration-greninja-ex-box): both sell easily one at a time and make ready-made gifts, and the price per box falls once you reach 36.

- Sylveon ex box: promo plus booster packs
- Part of the [30th Celebration](set:30th-celebration) anniversary range
- Order in sixes; lowest price at 36'],
    ['id'=>'30th-celebration-tech-sticker-collection', 'sku'=>'PK-PRM-30C-STK',
     'name'=>'30th Celebration Tech Sticker Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed',
     'moq'=>12, 'step'=>12, 'status'=>'in', 'release'=>'', 'weight'=>0.25, 'hidden'=>false,
     'ladder'=>[[12,13.20],[72,12.49]],
     'desc'=>'Anniversary stickers for the price of a pack or two: the 30th Celebration Tech Sticker Collection.

It\'s the item buyers add at the last moment, at the counter or in an online basket, beside the bigger 30th Celebration boxes.

- Sticker collection from the 30th Celebration range
- Order in 12s; lowest price at 72'],
    ['id'=>'pitch-black-elite-trainer-box', 'sku'=>'PK-ETB-PB-01',
     'name'=>'Pitch Black Elite Trainer Box', 'set'=>'Pitch Black', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,30.89],[24,29.29]],
     'desc'=>'Pitch Black Elite Trainer Box from the Mega Evolution era of the Pokémon TCG, in its factory seal.

Pitch Black belongs to the Mega Evolution series of the Pokémon Trading Card Game. Starting a set with an Elite Trainer Box gets you packs plus sleeves, dice, damage counters and a storage box in one go. For the Japanese side, see our [Abyss Eye](set:abyss-eye) range.

- Pitch Black Elite Trainer Box, Mega Evolution era, factory sealed
- Packs, sleeves, dice, damage counters and a storage box
- Order in fours; best price from 24'],
    ['id'=>'chaos-rising-elite-trainer-box', 'sku'=>'PK-ETB-CR-01',
     'name'=>'Chaos Rising Elite Trainer Box', 'set'=>'Chaos Rising', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,30.89],[24,29.29]],
     'desc'=>'Chaos Rising Elite Trainer Box from the Mega Evolution era of the Pokémon TCG, in its factory seal.

Chaos Rising belongs to the Mega Evolution series of the Pokémon Trading Card Game. Starting a set with an Elite Trainer Box gets you packs plus sleeves, dice, damage counters and a storage box in one go. For the Japanese side, see our [Ninja Spinner](set:ninja-spinner) range.

- Chaos Rising Elite Trainer Box, Mega Evolution era, factory sealed
- Packs, sleeves, dice, damage counters and a storage box
- Order in fours; best price from 24'],
    ['id'=>'perfect-order-elite-trainer-box', 'sku'=>'PK-ETB-PO-01',
     'name'=>'Perfect Order Elite Trainer Box', 'set'=>'Perfect Order', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,30.89],[24,29.29]],
     'desc'=>'Perfect Order Elite Trainer Box from the Mega Evolution era of the Pokémon TCG, in its factory seal.

Perfect Order belongs to the Mega Evolution series of the Pokémon Trading Card Game. Starting a set with an Elite Trainer Box gets you packs plus sleeves, dice, damage counters and a storage box in one go. For the Japanese side, see our [Nihil Zero](set:nihil-zero) range.

- Perfect Order Elite Trainer Box, Mega Evolution era, factory sealed
- Packs, sleeves, dice, damage counters and a storage box
- Order in fours; best price from 24'],
    ['id'=>'mega-evolution-ascended-heroes-elite-trainer-box', 'sku'=>'PK-ETB-AH-01',
     'name'=>'Mega Evolution: Ascended Heroes Elite Trainer Box', 'set'=>'Ascended Heroes', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>4, 'step'=>4, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false,
     'ladder'=>[[4,30.89],[24,29.29]],
     'desc'=>'Ascended Heroes Elite Trainer Box from the Mega Evolution era of the Pokémon TCG, in its factory seal.

Ascended Heroes belongs to the Mega Evolution series of the Pokémon Trading Card Game. Starting a set with an Elite Trainer Box gets you packs plus sleeves, dice, damage counters and a storage box in one go. For the Japanese side, see our [Mega Dream ex](set:mega-dream-ex) range.

- Ascended Heroes Elite Trainer Box, Mega Evolution era, factory sealed
- Packs, sleeves, dice, damage counters and a storage box
- Order in fours; best price from 24'],
    ['id'=>'30th-celebration-elite-trainer-box-case-10-ct', 'sku'=>'PK-ETB-30C-C10',
     'name'=>'30th Celebration Elite Trainer Box Case (10-ct)', 'set'=>'30th Celebration', 'cat'=>'etb', 'cond'=>'Sealed',
     'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>10, 'hidden'=>false,
     'pack'=>[10,'Elite Trainer Box'], 'ladder'=>[[1,331.99],[2,322.49],[4,312.49],[6,302.49]],
     'desc'=>'Ten 30th Celebration Elite Trainer Boxes, still in the distributor\'s sealed case: the format most shops stock the anniversary ETB in.

Buying the case brings each box below the price of ten singles, with further steps down at 2, 4 and 6 cases. Every ETB inside is the standard English box: 9 packs of the 30th-anniversary expansion, a full-art Nidorina promo and the player kit.

- Case quantity: 10 Elite Trainer Boxes, English
- In each box: 9 packs, Nidorina promo, 16 foil Energy, 65 sleeves, dice, coin and storage box
- Price per case falls again at 2, 4 and 6 cases
- Want fewer? Single boxes sell [in fours](product:30th-celebration-elite-trainer-box)'],
    ['id'=>'mega-dream-ex-m2a-booster-box', 'sku'=>'PK-BB-M2A-01',
     'name'=>'Mega Dream ex (M2A) Booster Box', 'set'=>'Mega Dream ex', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,98.99],[24,93.99]],
     'desc'=>'Mega Dream ex (M2A) is the special set of the Mega Evolution era, and home of the [Mega Gengar ex Special Illustration Rare](product:mega-gengar-ex-sir). This is the Japanese booster box, sealed at the factory.

Gengar collectors drive demand for this box, so it rarely sits on a shelf for long.

- Japanese edition, factory seal intact
- The card to find: Mega Gengar ex Special Illustration Rare
- Lowest price per box at 24
- Every [Gengar Pokémon card](cards:gengar-pokemon-cards) we carry'],
    ['id'=>'inferno-x-booster-box', 'sku'=>'PK-BB-INFX-01',
     'name'=>'Inferno X Booster Box', 'set'=>'Inferno X', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,80.99],[36,76.89]],
     'desc'=>'Japanese Inferno X (M2) booster box, factory sealed: the second main set of Mega Evolution.

Inferno X carries the Mega Evolution era forward with fresh Mega Pokémon ex and full-art rares. Players building decks, collectors hunting the rares and shops restocking current Japanese product all buy it sealed.

- Japanese Inferno X booster box (M2), factory sealed
- One of the [Mega Evolution sets](set:mega-evolution)
- Order in sixes; best price from 36 boxes'],
    ['id'=>'mega-symphonia-booster-box', 'sku'=>'PK-BB-M1S-01',
     'name'=>'Mega Symphonia Booster Box', 'set'=>'Mega Symphonia', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,45.29],[36,42.99]],
     'desc'=>'Japanese Mega Symphonia (M1S) booster box, factory sealed: one half of the twin launch of Mega Evolution in 2025.

Together with [Mega Brave](product:mega-brave-booster-box), Mega Symphonia returned Mega Evolution to the Pokémon TCG, and plenty of collectors buy the pair to own the whole launch.

- Japanese Mega Symphonia booster box (M1S), factory sealed
- Twin of Mega Brave (M1L)
- Order in sixes; best price from 36 boxes'],
    ['id'=>'mega-brave-booster-box', 'sku'=>'PK-BB-M1L-01',
     'name'=>'Mega Brave Booster Box', 'set'=>'Mega Brave', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,49.39],[36,46.89]],
     'desc'=>'Japanese Mega Brave (M1L) booster box, factory sealed: one half of the twin launch of Mega Evolution in 2025.

Together with [Mega Symphonia](product:mega-symphonia-booster-box), Mega Brave returned Mega Evolution to the Pokémon TCG, and plenty of collectors buy the pair to own the whole launch.

- Japanese Mega Brave booster box (M1L), factory sealed
- Twin of Mega Symphonia (M1S)
- Order in sixes; best price from 36 boxes'],
    ['id'=>'abyss-eye-m5-booster-box', 'sku'=>'PK-BB-M5-01',
     'name'=>'Abyss Eye (M5) Booster Box', 'set'=>'Abyss Eye', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,46.79],[24,44.39]],
     'desc'=>'Abyss Eye (M5) is the Japanese Mega Evolution set where [Mega Darkrai ex](product:mega-darkrai-ex-japanese) and [Mega Excadrill ex](product:mega-excadrill-ex-japanese) made their debut. This is the full booster box, factory sealed, shipped from Japan.

Breakers open it for those two Mega Pokémon ex; players who only want the cards can buy the singles outright. Shops tend to stock it beside the [Abyss Eye Elite Trainer Box](product:abyss-eye-elite-trainer-box).

- Japanese edition, factory seal intact
- Headline Pokémon: Mega Darkrai ex, Mega Excadrill ex
- Lowest price per box at 24'],
    ['id'=>'ninja-spinner-m4-booster-box', 'sku'=>'PK-BB-M4-01',
     'name'=>'Ninja Spinner (M4) Booster Box', 'set'=>'Ninja Spinner', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'low', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,53.99],[24,51.29]],
     'desc'=>'Japanese Ninja Spinner (M4) booster box, factory sealed. Only a little stock left.

Ninja Spinner adds [Mega Greninja ex](product:mega-greninja-ex-japanese) and [Mega Floette ex](product:mega-floette-ex-japanese) to Mega Evolution. Greninja fans have been loyal for years, and sealed boxes are running short.

- Japanese Ninja Spinner booster box (M4), factory sealed
- With Mega Greninja ex and Mega Floette ex
- Lowest price per box from 24'],
    ['id'=>'nihil-zero-booster-box', 'sku'=>'PK-BB-NZ-01',
     'name'=>'Nihil Zero Booster Box', 'set'=>'Nihil Zero', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,49.49],[36,46.99]],
     'desc'=>'Japanese Nihil Zero (M3) booster box from the Mega Evolution era, factory sealed.

A budget-friendly route into Mega Evolution, and with one flat price at every quantity it slots easily into a bigger order.

- Japanese Nihil Zero booster box (M3), factory sealed
- One of the [Mega Evolution sets](set:mega-evolution)
- Order in sixes'],
    ['id'=>'terastal-festival-booster-box', 'sku'=>'PK-BB-SV8A-01',
     'name'=>'Terastal Festival Booster Box', 'set'=>'Terastal Festival ex', 'cat'=>'boxes', 'cond'=>'Sealed',
     'moq'=>6, 'step'=>6, 'status'=>'in', 'release'=>'', 'weight'=>0.4, 'hidden'=>false,
     'ladder'=>[[6,85.10],[36,80.79]],
     'desc'=>'Terastal Festival ex (SV8a) is the Japanese Scarlet & Violet special set devoted to Eevee and all of its evolutions. Booster box, factory sealed, shipped from Japan.

In English the set became Prismatic Evolutions. The Japanese box is compact, 10 packs of 10 cards, and its Special Art Rares are some of the most wanted cards of recent years, with Umbreon ex the one everyone hopes to pull.

- Japanese SV8a booster box: 10 packs × 10 cards, factory sealed
- Same set as English Prismatic Evolutions
- Order in sixes; lowest price at 36 boxes'],
  ],

  /* countries: '*' = everywhere, or a list of country codes */
  /* type 'bitcoin' = paid on the site to btc_address above; any other method = you send the details */
  'payments' => [
    'bitcoin'  => ['label'=>'Bitcoin (BTC) — pay now', 'note'=>'Pay from any Bitcoin wallet as soon as you order. The exact amount and a QR code appear on the next page.', 'countries'=>'*', 'enabled'=>true, 'type'=>'bitcoin'],
    'crypto'   => ['label'=>'Other crypto (ETH, USDT)', 'note'=>'ETH or USDT (TRC-20 / ERC-20). We send the wallet address with your invoice. Network fees are the sender\'s.', 'countries'=>'*', 'enabled'=>true],
    'cashapp'  => ['label'=>'Cash App',         'note'=>'US customers only.', 'countries'=>['US'], 'enabled'=>true],
    'applepay' => ['label'=>'Apple Pay',        'note'=>'US customers only.', 'countries'=>['US'], 'enabled'=>true],
    'ukbank'   => ['label'=>'UK bank transfer', 'note'=>'UK customers only. Faster Payments to a UK account in our business name.', 'countries'=>['GB'], 'enabled'=>true],
    'other'    => ['label'=>'Other / discuss with us', 'note'=>'Tell us what works and we will arrange it.', 'countries'=>'*', 'enabled'=>true],
  ],

  'countries' => [   /* every country and territory we ship to, A–Z (Admin → Settings) */
    'AF'=>'Afghanistan','AX'=>'Åland Islands','AL'=>'Albania','DZ'=>'Algeria','AS'=>'American Samoa','AD'=>'Andorra','AO'=>'Angola','AI'=>'Anguilla','AG'=>'Antigua and Barbuda','AR'=>'Argentina','AM'=>'Armenia','AW'=>'Aruba','AU'=>'Australia','AT'=>'Austria','AZ'=>'Azerbaijan','BS'=>'Bahamas','BH'=>'Bahrain','BD'=>'Bangladesh','BB'=>'Barbados','BY'=>'Belarus','BE'=>'Belgium','BZ'=>'Belize','BJ'=>'Benin','BM'=>'Bermuda','BT'=>'Bhutan','BO'=>'Bolivia','BA'=>'Bosnia and Herzegovina','BW'=>'Botswana','BR'=>'Brazil','VG'=>'British Virgin Islands','BN'=>'Brunei','BG'=>'Bulgaria','BF'=>'Burkina Faso','BI'=>'Burundi','KH'=>'Cambodia','CM'=>'Cameroon','CA'=>'Canada','CV'=>'Cape Verde','BQ'=>'Caribbean Netherlands','KY'=>'Cayman Islands','CF'=>'Central African Republic','TD'=>'Chad','CL'=>'Chile','CN'=>'China','CX'=>'Christmas Island','CC'=>'Cocos (Keeling) Islands','CO'=>'Colombia','KM'=>'Comoros','CK'=>'Cook Islands','CR'=>'Costa Rica','CI'=>'Côte d’Ivoire','HR'=>'Croatia','CU'=>'Cuba','CW'=>'Curaçao','CY'=>'Cyprus','CZ'=>'Czechia','CD'=>'Democratic Republic of the Congo','DK'=>'Denmark','DJ'=>'Djibouti','DM'=>'Dominica','DO'=>'Dominican Republic','EC'=>'Ecuador','EG'=>'Egypt','SV'=>'El Salvador','GQ'=>'Equatorial Guinea','ER'=>'Eritrea','EE'=>'Estonia','SZ'=>'Eswatini','ET'=>'Ethiopia','FK'=>'Falkland Islands','FO'=>'Faroe Islands','FJ'=>'Fiji','FI'=>'Finland','FR'=>'France','GF'=>'French Guiana','PF'=>'French Polynesia','GA'=>'Gabon','GM'=>'Gambia','GE'=>'Georgia','DE'=>'Germany','GH'=>'Ghana','GI'=>'Gibraltar','GR'=>'Greece','GL'=>'Greenland','GD'=>'Grenada','GP'=>'Guadeloupe','GU'=>'Guam','GT'=>'Guatemala','GG'=>'Guernsey','GN'=>'Guinea','GW'=>'Guinea-Bissau','GY'=>'Guyana','HT'=>'Haiti','HN'=>'Honduras','HK'=>'Hong Kong','HU'=>'Hungary','IS'=>'Iceland','IN'=>'India','ID'=>'Indonesia','IR'=>'Iran','IQ'=>'Iraq','IE'=>'Ireland','IM'=>'Isle of Man','IL'=>'Israel','IT'=>'Italy','JM'=>'Jamaica','JP'=>'Japan','JE'=>'Jersey','JO'=>'Jordan','KZ'=>'Kazakhstan','KE'=>'Kenya','KI'=>'Kiribati','XK'=>'Kosovo','KW'=>'Kuwait','KG'=>'Kyrgyzstan','LA'=>'Laos','LV'=>'Latvia','LB'=>'Lebanon','LS'=>'Lesotho','LR'=>'Liberia','LY'=>'Libya','LI'=>'Liechtenstein','LT'=>'Lithuania','LU'=>'Luxembourg','MO'=>'Macao','MG'=>'Madagascar','MW'=>'Malawi','MY'=>'Malaysia','MV'=>'Maldives','ML'=>'Mali','MT'=>'Malta','MH'=>'Marshall Islands','MQ'=>'Martinique','MR'=>'Mauritania','MU'=>'Mauritius','YT'=>'Mayotte','MX'=>'Mexico','FM'=>'Micronesia','MD'=>'Moldova','MC'=>'Monaco','MN'=>'Mongolia','ME'=>'Montenegro','MS'=>'Montserrat','MA'=>'Morocco','MZ'=>'Mozambique','MM'=>'Myanmar','NA'=>'Namibia','NR'=>'Nauru','NP'=>'Nepal','NL'=>'Netherlands','NC'=>'New Caledonia','NZ'=>'New Zealand','NI'=>'Nicaragua','NE'=>'Niger','NG'=>'Nigeria','NU'=>'Niue','NF'=>'Norfolk Island','MK'=>'North Macedonia','MP'=>'Northern Mariana Islands','NO'=>'Norway','OM'=>'Oman','PK'=>'Pakistan','PW'=>'Palau','PS'=>'Palestine','PA'=>'Panama','PG'=>'Papua New Guinea','PY'=>'Paraguay','PE'=>'Peru','PH'=>'Philippines','PN'=>'Pitcairn Islands','PL'=>'Poland','PT'=>'Portugal','PR'=>'Puerto Rico','QA'=>'Qatar','CG'=>'Republic of the Congo','RE'=>'Réunion','RO'=>'Romania','RU'=>'Russia','RW'=>'Rwanda','BL'=>'Saint Barthélemy','SH'=>'Saint Helena','KN'=>'Saint Kitts and Nevis','LC'=>'Saint Lucia','MF'=>'Saint Martin','PM'=>'Saint Pierre and Miquelon','VC'=>'Saint Vincent and the Grenadines','WS'=>'Samoa','SM'=>'San Marino','ST'=>'São Tomé and Príncipe','SA'=>'Saudi Arabia','SN'=>'Senegal','RS'=>'Serbia','SC'=>'Seychelles','SL'=>'Sierra Leone','SG'=>'Singapore','SX'=>'Sint Maarten','SK'=>'Slovakia','SI'=>'Slovenia','SB'=>'Solomon Islands','SO'=>'Somalia','ZA'=>'South Africa','KR'=>'South Korea','SS'=>'South Sudan','ES'=>'Spain','LK'=>'Sri Lanka','SD'=>'Sudan','SR'=>'Suriname','SJ'=>'Svalbard and Jan Mayen','SE'=>'Sweden','CH'=>'Switzerland','SY'=>'Syria','TW'=>'Taiwan','TJ'=>'Tajikistan','TZ'=>'Tanzania','TH'=>'Thailand','TL'=>'Timor-Leste','TG'=>'Togo','TK'=>'Tokelau','TO'=>'Tonga','TT'=>'Trinidad and Tobago','TN'=>'Tunisia','TR'=>'Turkey','TM'=>'Turkmenistan','TC'=>'Turks and Caicos Islands','TV'=>'Tuvalu','UG'=>'Uganda','UA'=>'Ukraine','AE'=>'United Arab Emirates','GB'=>'United Kingdom','US'=>'United States','UY'=>'Uruguay','VI'=>'US Virgin Islands','UZ'=>'Uzbekistan','VU'=>'Vanuatu','VA'=>'Vatican City','VE'=>'Venezuela','VN'=>'Vietnam','WF'=>'Wallis and Futuna','EH'=>'Western Sahara','YE'=>'Yemen','ZM'=>'Zambia','ZW'=>'Zimbabwe'],

  /* shipping (USD) = zone per-order price + per-kg price × order weight, for each delivery option; totals round up
     to whole dollars. A single card to the US comes to $12 Standard — TCGplayer's $11.99 international flat rate,
     rounded up — and heavier orders add per kg. Check these against your carrier's real costs from Japan. */
  'shipping' => [
    /* days: the usual time after dispatch (each destination can have its own, in Admin → Shipping → Customs) */
    'methods'  => ['standard'=>['label'=>'Standard', 'days'=>'5–10 working days', 'carrier'=>'Japan Post EMS'],
                   'express' =>['label'=>'Express',  'days'=>'2–5 working days',  'carrier'=>'DHL or FedEx']],
    'round_up' => true,
    'zones' => [
      ['name'=>'United States',  'countries'=>['US'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'Canada',         'countries'=>['CA'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'United Kingdom', 'countries'=>['GB'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'Europe',         'countries'=>['DE','FR','ES','IT','NL','BE','SE','NO','DK','FI','IE','PL','PT','CH','AT','CZ','GR'],
                                 'standard'=>['base'=>12, 'per_kg'=>9], 'express'=>['base'=>24, 'per_kg'=>18]],
      ['name'=>'Asia-Pacific',   'countries'=>['SG','MY','TH','PH','ID','VN','KR','TW','HK','AU','NZ'],
                                 'standard'=>['base'=>8, 'per_kg'=>6], 'express'=>['base'=>16, 'per_kg'=>12]],
      ['name'=>'Japan',          'countries'=>['JP'], 'standard'=>['base'=>5, 'per_kg'=>2], 'express'=>['base'=>10, 'per_kg'=>4]],
    ],
    'rest' => ['standard'=>['base'=>15, 'per_kg'=>11], 'express'=>['base'=>30, 'per_kg'=>22]],
  ],


];

$d['reviews'] = [];   /* customer reviews, added in the admin (Reviews) */
$d['customs'] = require __DIR__.'/customs-data.php';   /* import duty and tax by destination (Admin → Shipping → Customs) */
$c = require __DIR__.'/content.php';
$d['settings']    = $c['settings'] + $d['settings'];
$d['categories']  = $c['categories'];
$d['faqs']        = $c['faqs'];
$d['series']      = $c['series'];
$d['sets']        = $c['sets'];
$d['collections'] = $c['collections'];
$d['guides']      = $c['guides'];
$d['pages']       = $c['pages'];
$d['products']    = array_merge($d['products'], require __DIR__.'/catalog.php');   /* the November 2026 range */
$tm_text = require __DIR__.'/product-text.php';   /* Toramori's own wording for each sealed product */
foreach($d['products'] as $i=>$p) if(isset($tm_text[$p['id']])) $d['products'][$i] = $tm_text[$p['id']] + $p;
return $d;
