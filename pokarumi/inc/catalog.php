<?php
/* The product range added in November 2026: English Pokémon TCG sealed product (30th Celebration, Mega Evolution,
   Scarlet & Violet, Sword & Shield), Japanese booster boxes and English One Piece Card Game. New shops get these
   with the starting data; shops installed earlier get any that are missing, once (content updates 10, 21, 25 and 28; 25 adds
   Japanese One Piece, Japanese ex★ and new English releases; 28 adds Japanese One Piece OP-13 to OP-17 and EB-03, mini tins,
   decks and the 2025 Pokémon Center boxes).
   Prices come from tools/pricing.py: in-print products at 70-90% of US retail, the rest 10% under market, and 2% under the cheapest competitor found.
   USD; check them in Admin → Products. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return [
  ['id'=>'pokemon-30th-celebration-ultra-premium-collection-day', 'sku'=>'PK-UPC-001', 'name'=>'Pokémon 30th Celebration Ultra-Premium Collection — Day', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,143.49],[4,135.99],[6,131.99],[10,125.99],[24,121.49]], 'desc'=>'30th Celebration Ultra-Premium Collection, Day edition: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and foil promos
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Ultra-Premium Collection – Day', 'seo_desc'=>'30th Celebration Ultra-Premium Collection, Day edition: booster packs, foil promos and collector pieces in a… $143.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-ultra-premium-collection-night', 'sku'=>'PK-UPC-002', 'name'=>'Pokémon 30th Celebration Ultra-Premium Collection — Night', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,143.49],[4,135.99],[6,131.99],[10,125.99],[24,121.49]], 'desc'=>'30th Celebration Ultra-Premium Collection, Night edition: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and foil promos
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Ultra-Premium Collection – Night', 'seo_desc'=>'30th Celebration Ultra-Premium Collection, Night edition: booster packs, foil promos and collector pieces in… $143.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-001', 'name'=>'Pokémon 30th Celebration Pokémon Center Elite Trainer Box', 'set'=>'30th Celebration', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'30th Celebration Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The 30th Celebration version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of 30th Celebration: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Pokémon Center Elite Trainer Box', 'seo_desc'=>'30th Celebration Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-ditto-premium-collection', 'sku'=>'PK-PC-001', 'name'=>'Pokémon 30th Celebration Ditto Premium Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,29.99],[4,28.49],[6,27.59],[10,26.39],[24,25.49]], 'desc'=>'30th Celebration Ditto Premium Collection: booster packs, foil Ditto promos and collector pieces. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Ditto promo
- Collector pieces
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Ditto Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Ditto Premium Collection: booster packs, foil Ditto promos and collector pieces. English… $29.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-mew-figure-collection', 'sku'=>'PK-FIG-001', 'name'=>'Pokémon 30th Celebration Mew Figure Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,22.49],[4,21.29],[6,20.69],[10,19.79],[24,19.09]], 'desc'=>'30th Celebration Mew Figure Collection: booster packs, foil Mew promos and a Mew figure. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Mew promo
- Mew figure
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Mew Figure Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Mew Figure Collection: booster packs, foil Mew promos and a Mew figure. English, factory… $22.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-mewtwo-figure-collection', 'sku'=>'PK-FIG-002', 'name'=>'Pokémon 30th Celebration Mewtwo Figure Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,22.49],[4,21.29],[6,20.69],[10,19.79],[24,19.09]], 'desc'=>'30th Celebration Mewtwo Figure Collection: booster packs, foil Mewtwo promos and a Mewtwo figure. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Mewtwo promo
- Mewtwo figure
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Mewtwo Figure Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Mewtwo Figure Collection: booster packs, foil Mewtwo promos and a Mewtwo figure. English… $22.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-booster-bundle', 'sku'=>'PK-BB-001', 'name'=>'Pokémon 30th Celebration Booster Bundle', 'set'=>'30th Celebration', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'30th Celebration Booster Bundle, English: 6 packs of 30th Celebration sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed 30th Celebration packs.

- 6 packs of 30th Celebration
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'30th Celebration Booster Bundle, English: 6 packs of 30th Celebration sealed together, for opening the set… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-mini-tin-collection', 'sku'=>'PK-MT-001', 'name'=>'Pokémon 30th Celebration Mini Tin Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.12, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'30th Celebration Mini Tin Collection: booster packs and an art card in a collectible mini tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and an art card
- Collectible mini tin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Mini Tin Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Mini Tin Collection: booster packs and an art card in a collectible mini tin. English… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-binder-collection', 'sku'=>'PK-BIN-001', 'name'=>'Pokémon 30th Celebration Binder Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,22.49],[4,21.29],[6,20.69],[10,19.79],[24,19.09]], 'desc'=>'30th Celebration Binder Collection: booster packs, foil promos and a collector binder. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Collector binder
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Binder Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Binder Collection: booster packs, foil promos and a collector binder. English, factory sealed. $22.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-poster-collection', 'sku'=>'PK-POS-001', 'name'=>'Pokémon 30th Celebration Poster Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,14.99],[10,14.19],[36,13.79],[100,13.19]], 'desc'=>'30th Celebration Poster Collection: booster packs, foil promos and a poster. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Poster
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Poster Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Poster Collection: booster packs, foil promos and a poster. English, factory sealed. $14.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-eevee-2-pack-blister', 'sku'=>'PK-BL2-001', 'name'=>'Pokémon 30th Celebration Eevee 2-Pack Blister', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.12, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'30th Celebration Eevee 2-Pack Blister, English: two booster packs and a foil Eevee promo, factory sealed.

An inexpensive way to try 30th Celebration and pick up the Eevee promo along the way.

- 2 booster packs
- Foil Eevee promo
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Eevee 2-Pack Blister – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Eevee 2-Pack Blister, English: two booster packs and a foil Eevee promo, factory sealed. $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-knock-out-collection', 'sku'=>'PK-PC-002', 'name'=>'Pokémon 30th Celebration Knock Out Collection', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'30th Celebration Knock Out Collection: booster packs, foil promos and collector pieces. English, factory sealed.

From 30th Celebration: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Collector pieces
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Knock Out Collection – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Knock Out Collection: booster packs, foil promos and collector pieces. English, factory… $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-espeon-ex-battle-deck', 'sku'=>'PK-DK-001', 'name'=>'Pokémon 30th Celebration Espeon ex Battle Deck', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'30th Celebration Espeon ex Battle Deck: a 60-card Pokémon TCG deck around Espeon ex, ready to play. English, factory sealed.

Open, shuffle, play: Battle Decks are the gentlest start in the Pokémon TCG, and an easy extra for shops that run league nights.

- 60-card deck around Espeon ex, ready to play
- Deck box and play accessories
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Espeon ex Battle Deck – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Espeon ex Battle Deck: a 60-card Pokémon TCG deck around Espeon ex, ready to play. English… $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-umbreon-ex-battle-deck', 'sku'=>'PK-DK-002', 'name'=>'Pokémon 30th Celebration Umbreon ex Battle Deck', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'30th Celebration Umbreon ex Battle Deck: a 60-card Pokémon TCG deck around Umbreon ex, ready to play. English, factory sealed.

Open, shuffle, play: Battle Decks are the gentlest start in the Pokémon TCG, and an easy extra for shops that run league nights.

- 60-card deck around Umbreon ex, ready to play
- Deck box and play accessories
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Umbreon ex Battle Deck – Sealed Pokémon TCG', 'seo_desc'=>'30th Celebration Umbreon ex Battle Deck: a 60-card Pokémon TCG deck around Umbreon ex, ready to play.… $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-sylveon-ex-tin', 'sku'=>'PK-TIN-001', 'name'=>'Pokémon 30th Celebration Sylveon ex Tin', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 2026', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'30th Celebration Sylveon ex Tin: booster packs and a foil Sylveon ex promo, packed in a collectible tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and a foil Sylveon ex promo
- Collectible tin
- English

Preorder: releases December 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Sylveon ex Tin – Pokémon TCG Preorder', 'seo_desc'=>'30th Celebration Sylveon ex Tin: booster packs and a foil Sylveon ex promo, packed in a collectible tin.… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-greninja-ex-tin', 'sku'=>'PK-TIN-002', 'name'=>'Pokémon 30th Celebration Greninja ex Tin', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 2026', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'30th Celebration Greninja ex Tin: booster packs and a foil Greninja ex promo, packed in a collectible tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and a foil Greninja ex promo
- Collectible tin
- English

Preorder: releases December 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Greninja ex Tin – Pokémon TCG Preorder', 'seo_desc'=>'30th Celebration Greninja ex Tin: booster packs and a foil Greninja ex promo, packed in a collectible tin.… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-english-booster-pack', 'sku'=>'PK-BP-001', 'name'=>'Pokémon 30th Celebration English Booster Pack', 'set'=>'30th Celebration', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.03, 'hidden'=>false, 'ladder'=>[[1,3.29],[10,3.09],[36,2.99],[100,2.89]], 'desc'=>'One English booster pack of 30th Celebration, Mega Evolution era, factory sealed.

Single packs earn their keep as stream openers, prize support and order top-ups. Every pack is still in its factory seal.

- 1 sealed pack of 30th Celebration
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration English Booster Pack – Sealed Pokémon TCG', 'seo_desc'=>'One English booster pack of 30th Celebration, Mega Evolution era, factory sealed. $3.29 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-elite-trainer-box', 'sku'=>'PK-ETB-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Elite Trainer Box', 'set'=>'Delta Reign', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,34.49],[4,32.69],[6,31.69],[10,30.29],[24,29.29]], 'desc'=>'Delta Reign Elite Trainer Box, English, from the Mega Evolution era: packs of Delta Reign and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Delta Reign: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- Booster packs of Delta Reign
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Delta Reign Elite Trainer Box, English, from the Mega Evolution era: packs of Delta Reign and the full player… $34.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-002', 'name'=>'Pokémon Mega Evolution—Delta Reign Pokémon Center Elite Trainer Box', 'set'=>'Delta Reign', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Delta Reign Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Delta Reign version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Delta Reign: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Pokémon Center Elite Trainer Box', 'seo_desc'=>'Delta Reign Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-booster-display-box', 'sku'=>'PK-BD-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Booster Display Box', 'set'=>'Delta Reign', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Delta Reign booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Delta Reign packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Delta Reign, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Delta Reign booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-booster-bundle', 'sku'=>'PK-BB-002', 'name'=>'Pokémon Mega Evolution—Delta Reign Booster Bundle', 'set'=>'Delta Reign', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Delta Reign Booster Bundle, English: 6 packs of Delta Reign sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Delta Reign packs.

- 6 packs of Delta Reign
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Delta Reign Booster Bundle, English: 6 packs of Delta Reign sealed together, for opening the set without… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-build-and-battle-box', 'sku'=>'PK-BNB-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Build & Battle Box', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,16.49],[4,15.59],[6,15.09],[10,14.49],[24,13.99]], 'desc'=>'Delta Reign Build & Battle Box: a deck you can play straight away, 4 packs of Delta Reign and a foil promo. English, factory sealed.

Build & Battle Boxes were designed for prereleases: crack the packs, fold the pulls into the 40-card deck inside, and you\'re playing. Organizers order them by the case for Delta Reign events.

- 4 packs of Delta Reign
- A 40-card base deck
- 1 foil promo
- Deck-building guide
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Build & Battle Box – Sealed Pokémon TCG', 'seo_desc'=>'Delta Reign Build & Battle Box: a deck you can play straight away, 4 packs of Delta Reign and a foil promo.… $16.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-sleeved-booster-pack', 'sku'=>'PK-SBP-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Sleeved Booster Pack', 'set'=>'Delta Reign', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.04, 'hidden'=>false, 'ladder'=>[[1,3.29],[10,3.09],[36,2.99],[100,2.89]], 'desc'=>'A single English pack of Delta Reign, factory sealed inside an illustrated protective sleeve.

Sleeved packs are the card shop\'s classic counter item. Each sleeve holds one sealed 10-card pack of Delta Reign.

- 1 pack of Delta Reign in an illustrated sleeve
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Sleeved Booster Pack – Sealed Pokémon TCG', 'seo_desc'=>'A single English pack of Delta Reign, factory sealed inside an illustrated protective sleeve. $3.29 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-3-pack-blister', 'sku'=>'PK-BL3-001', 'name'=>'Pokémon Mega Evolution—Delta Reign 3-Pack Blister', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.15, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'Delta Reign 3-Pack Blister, English: three packs of Delta Reign, a foil promo and a coin, factory sealed.

A 3-pack blister hangs well on a peg and lets buyers open a few packs for little outlay.

- 3 packs of Delta Reign
- 1 foil promo
- 1 coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign 3-Pack Blister – Sealed Pokémon TCG', 'seo_desc'=>'Delta Reign 3-Pack Blister, English: three packs of Delta Reign, a foil promo and a coin, factory sealed. $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-checklane-blister', 'sku'=>'PK-CLB-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Checklane Blister', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.06, 'hidden'=>false, 'ladder'=>[[1,3.69],[10,3.49],[36,3.39],[100,3.19]], 'desc'=>'Delta Reign Checklane Blister, English: one sealed Delta Reign pack and a Pokémon coin.

Checklane blisters are the impulse buy that sits by the till.

- 1 pack of Delta Reign
- 1 Pokémon coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Checklane Blister – Sealed Pokémon TCG', 'seo_desc'=>'Delta Reign Checklane Blister, English: one sealed Delta Reign pack and a Pokémon coin. $3.69 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-premium-checklane-blister-ampharos', 'sku'=>'PK-PCLB-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Premium Checklane Blister — Ampharos', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Delta Reign Premium Checklane Blister, Ampharos: Delta Reign packs with a foil Ampharos promo and a coin. English, factory sealed.

Delta Reign has four Premium Checklane Blisters; this is the Ampharos one. It does well on the peg, and promo collectors buy the full set.

- Packs of Delta Reign
- Foil Ampharos promo
- Coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Premium Checklane Blister – Ampharos', 'seo_desc'=>'Delta Reign Premium Checklane Blister, Ampharos: Delta Reign packs with a foil Ampharos promo and a coin.… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-premium-checklane-blister-delphox', 'sku'=>'PK-PCLB-002', 'name'=>'Pokémon Mega Evolution—Delta Reign Premium Checklane Blister — Delphox', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Delta Reign Premium Checklane Blister, Delphox: Delta Reign packs with a foil Delphox promo and a coin. English, factory sealed.

Delta Reign has four Premium Checklane Blisters; this is the Delphox one. It does well on the peg, and promo collectors buy the full set.

- Packs of Delta Reign
- Foil Delphox promo
- Coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Premium Checklane Blister – Delphox', 'seo_desc'=>'Delta Reign Premium Checklane Blister, Delphox: Delta Reign packs with a foil Delphox promo and a coin.… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-premium-checklane-blister-keldeo', 'sku'=>'PK-PCLB-003', 'name'=>'Pokémon Mega Evolution—Delta Reign Premium Checklane Blister — Keldeo', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Delta Reign Premium Checklane Blister, Keldeo: Delta Reign packs with a foil Keldeo promo and a coin. English, factory sealed.

Delta Reign has four Premium Checklane Blisters; this is the Keldeo one. It does well on the peg, and promo collectors buy the full set.

- Packs of Delta Reign
- Foil Keldeo promo
- Coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Premium Checklane Blister – Keldeo', 'seo_desc'=>'Delta Reign Premium Checklane Blister, Keldeo: Delta Reign packs with a foil Keldeo promo and a coin. English… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-premium-checklane-blister-xerneas', 'sku'=>'PK-PCLB-004', 'name'=>'Pokémon Mega Evolution—Delta Reign Premium Checklane Blister — Xerneas', 'set'=>'Delta Reign', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Delta Reign Premium Checklane Blister, Xerneas: Delta Reign packs with a foil Xerneas promo and a coin. English, factory sealed.

Delta Reign has four Premium Checklane Blisters; this is the Xerneas one. It does well on the peg, and promo collectors buy the full set.

- Packs of Delta Reign
- Foil Xerneas promo
- Coin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Premium Checklane Blister – Xerneas', 'seo_desc'=>'Delta Reign Premium Checklane Blister, Xerneas: Delta Reign packs with a foil Xerneas promo and a coin.… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-loose-booster-pack', 'sku'=>'PK-BP-002', 'name'=>'Pokémon Mega Evolution—Delta Reign Loose Booster Pack', 'set'=>'Delta Reign', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.03, 'hidden'=>false, 'ladder'=>[[1,3.29],[10,3.09],[36,2.99],[100,2.89]], 'desc'=>'One English booster pack of Delta Reign, Mega Evolution era, factory sealed.

Single packs earn their keep as stream openers, prize support and order top-ups. Every pack is still in its factory seal.

- 1 sealed pack of Delta Reign
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Loose Booster Pack – Sealed Pokémon TCG', 'seo_desc'=>'One English booster pack of Delta Reign, Mega Evolution era, factory sealed. $3.29 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'delta-reign-factory-sealed-booster-case', 'sku'=>'PK-BDC-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Factory-Sealed Booster Case', 'set'=>'Delta Reign', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>5.0, 'hidden'=>false, 'ladder'=>[[1,644.99],[2,616.49],[4,595.99],[6,586.99]], 'desc'=>'A sealed distributor case holding 6 English Delta Reign booster displays: 216 packs in all, carton unopened.

No cheaper way per pack into Delta Reign. Shops stock new releases by the case, and breakers buy it this way for streams.

- 6 sealed booster displays of Delta Reign
- 36 packs per display, 216 in the case
- Distributor case, unopened
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Factory-Sealed Booster Case – Sealed Pokémon TCG', 'seo_desc'=>'A sealed distributor case holding 6 English Delta Reign booster displays: 216 packs in all, carton unopened. $644.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11', 'pack'=>[6,'booster box']],
  ['id'=>'delta-reign-factory-sealed-etb-case', 'sku'=>'PK-ETBC-001', 'name'=>'Pokémon Mega Evolution—Delta Reign Factory-Sealed ETB Case', 'set'=>'Delta Reign', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>10.0, 'hidden'=>false, 'ladder'=>[[1,292.99],[2,284.49],[4,275.49],[6,266.99]], 'desc'=>'A sealed distributor case of 10 English Delta Reign Elite Trainer Boxes, carton unopened.

For shops and resellers, the cheapest way to buy Delta Reign ETBs.

- 10 sealed Elite Trainer Boxes of Delta Reign
- Distributor case, unopened
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Delta Reign Factory-Sealed ETB Case – Sealed Pokémon TCG', 'seo_desc'=>'A sealed distributor case of 10 English Delta Reign Elite Trainer Boxes, carton unopened. $292.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11', 'pack'=>[10,'Elite Trainer Box']],
  ['id'=>'pitch-black-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-003', 'name'=>'Pokémon Mega Evolution—Pitch Black Pokémon Center Elite Trainer Box', 'set'=>'Pitch Black', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Pitch Black Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Pitch Black version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Pitch Black: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pitch Black Pokémon Center Elite Trainer Box', 'seo_desc'=>'Pitch Black Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'chaos-rising-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-004', 'name'=>'Pokémon Mega Evolution—Chaos Rising Pokémon Center Elite Trainer Box', 'set'=>'Chaos Rising', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Chaos Rising Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Chaos Rising version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Chaos Rising: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Chaos Rising Pokémon Center Elite Trainer Box', 'seo_desc'=>'Chaos Rising Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'perfect-order-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-005', 'name'=>'Pokémon Mega Evolution—Perfect Order Pokémon Center Elite Trainer Box', 'set'=>'Perfect Order', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Perfect Order Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Perfect Order version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Perfect Order: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Perfect Order Pokémon Center Elite Trainer Box', 'seo_desc'=>'Perfect Order Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'ascended-heroes-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-006', 'name'=>'Pokémon Mega Evolution—Ascended Heroes Pokémon Center Elite Trainer Box', 'set'=>'Ascended Heroes', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Ascended Heroes Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Ascended Heroes version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Ascended Heroes: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Ascended Heroes Pokémon Center Elite Trainer Box', 'seo_desc'=>'Ascended Heroes Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pitch-black-booster-display-box', 'sku'=>'PK-BD-002', 'name'=>'Pokémon Mega Evolution—Pitch Black Booster Display Box', 'set'=>'Pitch Black', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Pitch Black booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Pitch Black packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Pitch Black, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pitch Black Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Pitch Black booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'chaos-rising-booster-display-box', 'sku'=>'PK-BD-003', 'name'=>'Pokémon Mega Evolution—Chaos Rising Booster Display Box', 'set'=>'Chaos Rising', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Chaos Rising booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Chaos Rising packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Chaos Rising, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Chaos Rising Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Chaos Rising booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'perfect-order-booster-display-box', 'sku'=>'PK-BD-004', 'name'=>'Pokémon Mega Evolution—Perfect Order Booster Display Box', 'set'=>'Perfect Order', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Perfect Order booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Perfect Order packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Perfect Order, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Perfect Order Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Perfect Order booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pitch-black-booster-bundle', 'sku'=>'PK-BB-003', 'name'=>'Pokémon Mega Evolution—Pitch Black Booster Bundle', 'set'=>'Pitch Black', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Pitch Black Booster Bundle, English: 6 packs of Pitch Black sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Pitch Black packs.

- 6 packs of Pitch Black
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pitch Black Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Pitch Black Booster Bundle, English: 6 packs of Pitch Black sealed together, for opening the set without… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'chaos-rising-booster-bundle', 'sku'=>'PK-BB-004', 'name'=>'Pokémon Mega Evolution—Chaos Rising Booster Bundle', 'set'=>'Chaos Rising', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Chaos Rising Booster Bundle, English: 6 packs of Chaos Rising sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Chaos Rising packs.

- 6 packs of Chaos Rising
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Chaos Rising Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Chaos Rising Booster Bundle, English: 6 packs of Chaos Rising sealed together, for opening the set without… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'perfect-order-booster-bundle', 'sku'=>'PK-BB-005', 'name'=>'Pokémon Mega Evolution—Perfect Order Booster Bundle', 'set'=>'Perfect Order', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Perfect Order Booster Bundle, English: 6 packs of Perfect Order sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Perfect Order packs.

- 6 packs of Perfect Order
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Perfect Order Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Perfect Order Booster Bundle, English: 6 packs of Perfect Order sealed together, for opening the set without… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pitch-black-build-and-battle-box', 'sku'=>'PK-BNB-002', 'name'=>'Pokémon Mega Evolution—Pitch Black Build & Battle Box', 'set'=>'Pitch Black', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,16.49],[4,15.59],[6,15.09],[10,14.49],[24,13.99]], 'desc'=>'Pitch Black Build & Battle Box: a deck you can play straight away, 4 packs of Pitch Black and a foil promo. English, factory sealed.

Build & Battle Boxes were designed for prereleases: crack the packs, fold the pulls into the 40-card deck inside, and you\'re playing. Organizers order them by the case for Pitch Black events.

- 4 packs of Pitch Black
- A 40-card base deck
- 1 foil promo
- Deck-building guide
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pitch Black Build & Battle Box – Sealed Pokémon TCG', 'seo_desc'=>'Pitch Black Build & Battle Box: a deck you can play straight away, 4 packs of Pitch Black and a foil promo.… $16.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'chaos-rising-build-and-battle-box', 'sku'=>'PK-BNB-003', 'name'=>'Pokémon Mega Evolution—Chaos Rising Build & Battle Box', 'set'=>'Chaos Rising', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,16.49],[4,15.59],[6,15.09],[10,14.49],[24,13.99]], 'desc'=>'Chaos Rising Build & Battle Box: a deck you can play straight away, 4 packs of Chaos Rising and a foil promo. English, factory sealed.

Build & Battle Boxes were designed for prereleases: crack the packs, fold the pulls into the 40-card deck inside, and you\'re playing. Organizers order them by the case for Chaos Rising events.

- 4 packs of Chaos Rising
- A 40-card base deck
- 1 foil promo
- Deck-building guide
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Chaos Rising Build & Battle Box – Sealed Pokémon TCG', 'seo_desc'=>'Chaos Rising Build & Battle Box: a deck you can play straight away, 4 packs of Chaos Rising and a foil promo.… $16.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'perfect-order-build-and-battle-box', 'sku'=>'PK-BNB-004', 'name'=>'Pokémon Mega Evolution—Perfect Order Build & Battle Box', 'set'=>'Perfect Order', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,16.49],[4,15.59],[6,15.09],[10,14.49],[24,13.99]], 'desc'=>'Perfect Order Build & Battle Box: a deck you can play straight away, 4 packs of Perfect Order and a foil promo. English, factory sealed.

Build & Battle Boxes were designed for prereleases: crack the packs, fold the pulls into the 40-card deck inside, and you\'re playing. Organizers order them by the case for Perfect Order events.

- 4 packs of Perfect Order
- A 40-card base deck
- 1 foil promo
- Deck-building guide
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Perfect Order Build & Battle Box – Sealed Pokémon TCG', 'seo_desc'=>'Perfect Order Build & Battle Box: a deck you can play straight away, 4 packs of Perfect Order and a foil… $16.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-forces-tin-mega-dragonite-ex', 'sku'=>'PK-TIN-003', 'name'=>'Pokémon Mega Forces Tin — Mega Dragonite ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Mega Forces Tin — Mega Dragonite ex: booster packs and a foil Mega Dragonite ex promo, packed in a collectible tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and a foil Mega Dragonite ex promo
- Collectible tin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Forces Tin – Mega Dragonite ex – Sealed Pokémon TCG', 'seo_desc'=>'Mega Forces Tin — Mega Dragonite ex: booster packs and a foil Mega Dragonite ex promo, packed in a collectible… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-forces-tin-mega-darkrai-ex', 'sku'=>'PK-TIN-004', 'name'=>'Pokémon Mega Forces Tin — Mega Darkrai ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Mega Forces Tin — Mega Darkrai ex: booster packs and a foil Mega Darkrai ex promo, packed in a collectible tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and a foil Mega Darkrai ex promo
- Collectible tin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Forces Tin – Mega Darkrai ex – Sealed Pokémon TCG', 'seo_desc'=>'Mega Forces Tin — Mega Darkrai ex: booster packs and a foil Mega Darkrai ex promo, packed in a collectible… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-forces-tin-mega-zeraora-ex', 'sku'=>'PK-TIN-005', 'name'=>'Pokémon Mega Forces Tin — Mega Zeraora ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Mega Forces Tin — Mega Zeraora ex: booster packs and a foil Mega Zeraora ex promo, packed in a collectible tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and a foil Mega Zeraora ex promo
- Collectible tin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Forces Tin – Mega Zeraora ex – Sealed Pokémon TCG', 'seo_desc'=>'Mega Forces Tin — Mega Zeraora ex: booster packs and a foil Mega Zeraora ex promo, packed in a collectible… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-greninja-ex-league-battle-deck', 'sku'=>'PK-LBD-001', 'name'=>'Pokémon Mega Greninja ex League Battle Deck', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'November 13, 2026', 'weight'=>0.5, 'hidden'=>false, 'ladder'=>[[1,22.49],[4,21.29],[6,20.69],[10,19.79],[24,19.09]], 'desc'=>'Mega Greninja ex League Battle Deck, English: a 60-card Pokémon TCG deck around Mega Greninja ex, ready for tournament play, with accessories.

League Battle Decks come ready to compete, with a list tuned around Mega Greninja ex from the first shuffle.

- 60-card tournament-ready deck around Mega Greninja ex
- Deck accessories (full contents printed on the box)
- English, in the factory seal

Preorder: releases November 13, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Greninja ex League Battle Deck – Pokémon TCG Preorder', 'seo_desc'=>'Mega Greninja ex League Battle Deck, English: a 60-card Pokémon TCG deck around Mega Greninja ex, ready for… $22.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-unova-heavy-hitters-premium-collection', 'sku'=>'PK-PC-003', 'name'=>'Pokémon Unova Heavy Hitters Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 4, 2026', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,37.49],[4,35.59],[6,34.49],[10,32.99],[24,31.79]], 'desc'=>'Unova Heavy Hitters Premium Collection: booster packs, foil promos and collector pieces. English, factory sealed.

A collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Collector pieces
- English, in the factory seal

Preorder: releases December 4, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Unova Heavy Hitters Premium Collection – Pokémon TCG Preorder', 'seo_desc'=>'Unova Heavy Hitters Premium Collection: booster packs, foil promos and collector pieces. English, factory… $37.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-rayquaza-ex-premium-tournament-collection', 'sku'=>'PK-PC-004', 'name'=>'Pokémon Mega Rayquaza ex Premium Tournament Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 12, 2027', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,44.99],[4,42.69],[6,41.39],[10,39.59],[24,38.19]], 'desc'=>'Mega Rayquaza ex Premium Tournament Collection: booster packs, foil Mega Rayquaza ex promos and collector pieces. English, factory sealed.

A collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Mega Rayquaza ex promo
- Collector pieces
- English, in the factory seal

Preorder: releases February 12, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Rayquaza ex Premium Tournament Collection (Preorder)', 'seo_desc'=>'Mega Rayquaza ex Premium Tournament Collection: booster packs, foil Mega Rayquaza ex promos and collector… $44.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-special-deck-set-mega-feraligatr-dragonite-and-gengar', 'sku'=>'PK-JDS-001', 'name'=>'Pokémon Japanese Special Deck Set MEGA — Feraligatr, Dragonite & Gengar', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'November 13, 2026', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,67.49],[4,64.09],[6,62.09],[10,59.39],[24,57.29]], 'desc'=>'Japanese Special Deck Set MEGA with Mega Feraligatr, Mega Dragonite and Mega Gengar: a premium deck set for the Japanese Pokémon TCG. Japanese, factory sealed.

A deck set released only in Japan during the Mega Evolution era, and a favourite with collectors of Japanese product.

- Japanese special deck set: Feraligatr, Dragonite and Gengar
- Japanese, in the factory seal

Preorder: releases November 13, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Special Deck Set MEGA: Feraligatr, Dragonite & Gengar', 'seo_desc'=>'Japanese Special Deck Set MEGA with Mega Feraligatr, Mega Dragonite and Mega Gengar: a premium deck set for… $67.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'phantasmal-flames-elite-trainer-box', 'sku'=>'PK-ETB-002', 'name'=>'Pokémon Mega Evolution—Phantasmal Flames Elite Trainer Box', 'set'=>'Phantasmal Flames', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,34.49],[4,32.69],[6,31.69],[10,30.29],[24,29.29]], 'desc'=>'Phantasmal Flames Elite Trainer Box, English, from the Mega Evolution era: 9 packs of Phantasmal Flames and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Phantasmal Flames: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Phantasmal Flames
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Phantasmal Flames Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Phantasmal Flames Elite Trainer Box, English, from the Mega Evolution era: 9 packs of Phantasmal Flames and… $34.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'phantasmal-flames-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-007', 'name'=>'Pokémon Mega Evolution—Phantasmal Flames Pokémon Center Elite Trainer Box', 'set'=>'Phantasmal Flames', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Phantasmal Flames Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Phantasmal Flames version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Phantasmal Flames: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Phantasmal Flames Pokémon Center Elite Trainer Box', 'seo_desc'=>'Phantasmal Flames Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-evolution-elite-trainer-box-mega-lucario', 'sku'=>'PK-ETB-003', 'name'=>'Pokémon Mega Evolution Elite Trainer Box — Mega Lucario', 'set'=>'Mega Evolution', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,34.49],[4,32.69],[6,31.69],[10,30.29],[24,29.29]], 'desc'=>'Mega Evolution Elite Trainer Box with Mega Lucario on the box, English, from the Mega Evolution era: 9 packs of Mega Evolution and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Mega Evolution: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Mega Evolution
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Elite Trainer Box – Mega Lucario (English) – Sealed Pokémon ETB', 'seo_desc'=>'Mega Evolution Elite Trainer Box with Mega Lucario on the box, English, from the Mega Evolution era: 9 packs… $34.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-evolution-elite-trainer-box-mega-gardevoir', 'sku'=>'PK-ETB-004', 'name'=>'Pokémon Mega Evolution Elite Trainer Box — Mega Gardevoir', 'set'=>'Mega Evolution', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,34.49],[4,32.69],[6,31.69],[10,30.29],[24,29.29]], 'desc'=>'Mega Evolution Elite Trainer Box with Mega Gardevoir on the box, English, from the Mega Evolution era: 9 packs of Mega Evolution and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Mega Evolution: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Mega Evolution
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Elite Trainer Box – Mega Gardevoir (English) – Sealed Pokémon ETB', 'seo_desc'=>'Mega Evolution Elite Trainer Box with Mega Gardevoir on the box, English, from the Mega Evolution era: 9 packs… $34.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-evolution-pokemon-center-elite-trainer-box-mega-lucario', 'sku'=>'PK-PCETB-008', 'name'=>'Pokémon Mega Evolution Pokémon Center Elite Trainer Box — Mega Lucario', 'set'=>'Mega Evolution', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Mega Evolution Elite Trainer Box featuring Mega Lucario, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Mega Evolution version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Mega Evolution: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Pokémon Center Elite Trainer Box – Mega Lucario', 'seo_desc'=>'Mega Evolution Elite Trainer Box featuring Mega Lucario, Pokémon Center edition: extra booster packs over the… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-evolution-pokemon-center-elite-trainer-box-mega-gardevoir', 'sku'=>'PK-PCETB-009', 'name'=>'Pokémon Mega Evolution Pokémon Center Elite Trainer Box — Mega Gardevoir', 'set'=>'Mega Evolution', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Mega Evolution Elite Trainer Box featuring Mega Gardevoir, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Mega Evolution version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Mega Evolution: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Pokémon Center Elite Trainer Box – Mega Gardevoir', 'seo_desc'=>'Mega Evolution Elite Trainer Box featuring Mega Gardevoir, Pokémon Center edition: extra booster packs over… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'black-bolt-elite-trainer-box', 'sku'=>'PK-ETB-005', 'name'=>'Pokémon Scarlet & Violet—Black Bolt Elite Trainer Box', 'set'=>'Black Bolt', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,125.99],[4,119.49],[6,115.49],[10,110.49],[24,106.99]], 'desc'=>'Black Bolt Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Black Bolt and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Black Bolt: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Black Bolt
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Black Bolt Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Black Bolt Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Black Bolt and the full… $125.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'black-bolt-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-010', 'name'=>'Pokémon Scarlet & Violet—Black Bolt Pokémon Center Elite Trainer Box', 'set'=>'Black Bolt', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Black Bolt Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Black Bolt version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Black Bolt: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Black Bolt Pokémon Center Elite Trainer Box', 'seo_desc'=>'Black Bolt Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'white-flare-elite-trainer-box', 'sku'=>'PK-ETB-006', 'name'=>'Pokémon Scarlet & Violet—White Flare Elite Trainer Box', 'set'=>'White Flare', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,125.99],[4,119.49],[6,115.49],[10,110.49],[24,106.99]], 'desc'=>'White Flare Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of White Flare and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into White Flare: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of White Flare
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'White Flare Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'White Flare Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of White Flare and the full… $125.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'white-flare-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-011', 'name'=>'Pokémon Scarlet & Violet—White Flare Pokémon Center Elite Trainer Box', 'set'=>'White Flare', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'White Flare Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The White Flare version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of White Flare: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'White Flare Pokémon Center Elite Trainer Box', 'seo_desc'=>'White Flare Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'destined-rivals-elite-trainer-box', 'sku'=>'PK-ETB-007', 'name'=>'Pokémon Scarlet & Violet—Destined Rivals Elite Trainer Box', 'set'=>'Destined Rivals', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,119.49],[4,113.49],[6,109.49],[10,104.99],[24,101.49]], 'desc'=>'Destined Rivals Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Destined Rivals and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Destined Rivals: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Destined Rivals
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Destined Rivals Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Destined Rivals Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Destined Rivals and the… $119.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'destined-rivals-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-012', 'name'=>'Pokémon Scarlet & Violet—Destined Rivals Pokémon Center Elite Trainer Box', 'set'=>'Destined Rivals', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,314.99],[2,298.99],[4,289.49],[6,276.99]], 'desc'=>'Destined Rivals Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Destined Rivals version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Destined Rivals: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Destined Rivals Pokémon Center Elite Trainer Box', 'seo_desc'=>'Destined Rivals Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $314.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'journey-together-elite-trainer-box', 'sku'=>'PK-ETB-008', 'name'=>'Pokémon Scarlet & Violet—Journey Together Elite Trainer Box', 'set'=>'Journey Together', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,123.99],[4,117.49],[6,113.99],[10,108.99],[24,104.99]], 'desc'=>'Journey Together Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Journey Together and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Journey Together: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Journey Together
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Journey Together Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Journey Together Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Journey Together and… $123.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'journey-together-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-013', 'name'=>'Pokémon Scarlet & Violet—Journey Together Pokémon Center Elite Trainer Box', 'set'=>'Journey Together', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Journey Together Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Journey Together version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Journey Together: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Journey Together Pokémon Center Elite Trainer Box', 'seo_desc'=>'Journey Together Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'prismatic-evolutions-elite-trainer-box', 'sku'=>'PK-ETB-009', 'name'=>'Pokémon Scarlet & Violet—Prismatic Evolutions Elite Trainer Box', 'set'=>'Prismatic Evolutions', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,121.49],[4,114.99],[6,111.49],[10,106.49],[24,102.99]], 'desc'=>'Prismatic Evolutions Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Prismatic Evolutions and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Prismatic Evolutions: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Prismatic Evolutions
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Prismatic Evolutions Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Prismatic Evolutions Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Prismatic… $121.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'prismatic-evolutions-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-014', 'name'=>'Pokémon Scarlet & Violet—Prismatic Evolutions Pokémon Center Elite Trainer Box', 'set'=>'Prismatic Evolutions', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,395.99],[2,375.99],[4,363.99],[6,347.99]], 'desc'=>'Prismatic Evolutions Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Prismatic Evolutions version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Prismatic Evolutions: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Prismatic Evolutions Pokémon Center Elite Trainer Box', 'seo_desc'=>'Prismatic Evolutions Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its… $395.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'surging-sparks-elite-trainer-box', 'sku'=>'PK-ETB-010', 'name'=>'Pokémon Scarlet & Violet—Surging Sparks Elite Trainer Box', 'set'=>'Surging Sparks', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,115.99],[4,109.99],[6,106.49],[10,101.99],[24,98.59]], 'desc'=>'Surging Sparks Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Surging Sparks and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Surging Sparks: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Surging Sparks
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Surging Sparks Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Surging Sparks Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Surging Sparks and the… $115.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'surging-sparks-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-015', 'name'=>'Pokémon Scarlet & Violet—Surging Sparks Pokémon Center Elite Trainer Box', 'set'=>'Surging Sparks', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,251.99],[4,238.99],[6,231.49],[10,221.49],[24,213.99]], 'desc'=>'Surging Sparks Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Surging Sparks version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Surging Sparks: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Surging Sparks Pokémon Center Elite Trainer Box', 'seo_desc'=>'Surging Sparks Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $251.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'stellar-crown-elite-trainer-box', 'sku'=>'PK-ETB-011', 'name'=>'Pokémon Scarlet & Violet—Stellar Crown Elite Trainer Box', 'set'=>'Stellar Crown', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,130.49],[4,123.49],[6,119.99],[10,114.49],[24,110.49]], 'desc'=>'Stellar Crown Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Stellar Crown and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Stellar Crown: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Stellar Crown
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Stellar Crown Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Stellar Crown Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Stellar Crown and the… $130.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'stellar-crown-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-016', 'name'=>'Pokémon Scarlet & Violet—Stellar Crown Pokémon Center Elite Trainer Box', 'set'=>'Stellar Crown', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Stellar Crown Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Stellar Crown version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Stellar Crown: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Stellar Crown Pokémon Center Elite Trainer Box', 'seo_desc'=>'Stellar Crown Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'shrouded-fable-elite-trainer-box', 'sku'=>'PK-ETB-012', 'name'=>'Pokémon Scarlet & Violet—Shrouded Fable Elite Trainer Box', 'set'=>'Shrouded Fable', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,100.49],[4,95.39],[6,92.39],[10,88.39],[24,85.39]], 'desc'=>'Shrouded Fable Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Shrouded Fable and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Shrouded Fable: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Shrouded Fable
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Shrouded Fable Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Shrouded Fable Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Shrouded Fable and the… $100.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'shrouded-fable-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-017', 'name'=>'Pokémon Scarlet & Violet—Shrouded Fable Pokémon Center Elite Trainer Box', 'set'=>'Shrouded Fable', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,224.99],[4,213.49],[6,206.49],[10,197.49],[24,190.99]], 'desc'=>'Shrouded Fable Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Shrouded Fable version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Shrouded Fable: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Shrouded Fable Pokémon Center Elite Trainer Box', 'seo_desc'=>'Shrouded Fable Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $224.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'twilight-masquerade-elite-trainer-box', 'sku'=>'PK-ETB-013', 'name'=>'Pokémon Scarlet & Violet—Twilight Masquerade Elite Trainer Box', 'set'=>'Twilight Masquerade', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,125.99],[4,119.49],[6,115.49],[10,110.49],[24,106.99]], 'desc'=>'Twilight Masquerade Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Twilight Masquerade and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Twilight Masquerade: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Twilight Masquerade
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Twilight Masquerade Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Twilight Masquerade Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Twilight Masquerade… $125.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'twilight-masquerade-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-018', 'name'=>'Pokémon Scarlet & Violet—Twilight Masquerade Pokémon Center Elite Trainer Box', 'set'=>'Twilight Masquerade', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Twilight Masquerade Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Twilight Masquerade version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Twilight Masquerade: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Twilight Masquerade Pokémon Center Elite Trainer Box', 'seo_desc'=>'Twilight Masquerade Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'temporal-forces-elite-trainer-box', 'sku'=>'PK-ETB-014', 'name'=>'Pokémon Scarlet & Violet—Temporal Forces Elite Trainer Box', 'set'=>'Temporal Forces', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,112.49],[4,106.49],[6,102.99],[10,98.99],[24,95.59]], 'desc'=>'Temporal Forces Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Temporal Forces and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Temporal Forces: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Temporal Forces
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Temporal Forces Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Temporal Forces Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Temporal Forces and the… $112.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'temporal-forces-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-019', 'name'=>'Pokémon Scarlet & Violet—Temporal Forces Pokémon Center Elite Trainer Box', 'set'=>'Temporal Forces', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,251.99],[4,238.99],[6,231.49],[10,221.49],[24,213.99]], 'desc'=>'Temporal Forces Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Temporal Forces version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Temporal Forces: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Temporal Forces Pokémon Center Elite Trainer Box', 'seo_desc'=>'Temporal Forces Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $251.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'paldean-fates-elite-trainer-box', 'sku'=>'PK-ETB-015', 'name'=>'Pokémon Scarlet & Violet—Paldean Fates Elite Trainer Box', 'set'=>'Paldean Fates', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,427.49],[2,405.99],[4,392.99],[6,375.99]], 'desc'=>'Paldean Fates Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Paldean Fates and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Paldean Fates: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Paldean Fates
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paldean Fates Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Paldean Fates Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Paldean Fates and the… $427.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'paldean-fates-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-020', 'name'=>'Pokémon Scarlet & Violet—Paldean Fates Pokémon Center Elite Trainer Box', 'set'=>'Paldean Fates', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,674.99],[2,640.99],[4,620.49],[6,593.49]], 'desc'=>'Paldean Fates Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Paldean Fates version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Paldean Fates: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paldean Fates Pokémon Center Elite Trainer Box', 'seo_desc'=>'Paldean Fates Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $674.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-elite-trainer-box', 'sku'=>'PK-ETB-016', 'name'=>'Pokémon Scarlet & Violet—151 Elite Trainer Box', 'set'=>'Scarlet & Violet—151', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,544.49],[2,516.99],[4,500.49],[6,478.99]], 'desc'=>'151 Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of 151 and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into 151: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of 151
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'151 Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of 151 and the full player kit, packed… $544.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-021', 'name'=>'Pokémon Scarlet & Violet—151 Pokémon Center Elite Trainer Box', 'set'=>'Scarlet & Violet—151', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,809.99],[2,768.99],[4,744.99],[6,712.49]], 'desc'=>'151 Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The 151 version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of 151: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Pokémon Center Elite Trainer Box', 'seo_desc'=>'151 Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive… $809.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'obsidian-flames-elite-trainer-box', 'sku'=>'PK-ETB-017', 'name'=>'Pokémon Scarlet & Violet—Obsidian Flames Elite Trainer Box', 'set'=>'Obsidian Flames', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,233.99],[4,221.99],[6,214.99],[10,205.49],[24,198.49]], 'desc'=>'Obsidian Flames Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Obsidian Flames and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Obsidian Flames: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Obsidian Flames
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Obsidian Flames Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Obsidian Flames Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Obsidian Flames and the… $233.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'obsidian-flames-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-022', 'name'=>'Pokémon Scarlet & Violet—Obsidian Flames Pokémon Center Elite Trainer Box', 'set'=>'Obsidian Flames', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,404.99],[2,384.49],[4,372.49],[6,355.99]], 'desc'=>'Obsidian Flames Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Obsidian Flames version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Obsidian Flames: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Obsidian Flames Pokémon Center Elite Trainer Box', 'seo_desc'=>'Obsidian Flames Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $404.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'paldea-evolved-elite-trainer-box', 'sku'=>'PK-ETB-018', 'name'=>'Pokémon Scarlet & Violet—Paldea Evolved Elite Trainer Box', 'set'=>'Paldea Evolved', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,196.99],[4,186.99],[6,180.99],[10,172.99],[24,166.99]], 'desc'=>'Paldea Evolved Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Paldea Evolved and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Paldea Evolved: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Paldea Evolved
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paldea Evolved Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Paldea Evolved Elite Trainer Box, English, from the Scarlet & Violet era: 9 packs of Paldea Evolved and the… $196.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'paldea-evolved-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-023', 'name'=>'Pokémon Scarlet & Violet—Paldea Evolved Pokémon Center Elite Trainer Box', 'set'=>'Paldea Evolved', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,359.99],[2,341.49],[4,330.99],[6,316.49]], 'desc'=>'Paldea Evolved Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Paldea Evolved version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Paldea Evolved: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paldea Evolved Pokémon Center Elite Trainer Box', 'seo_desc'=>'Paldea Evolved Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $359.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-and-violet-base-set-elite-trainer-box-koraidon', 'sku'=>'PK-ETB-019', 'name'=>'Pokémon Scarlet & Violet Base Set Elite Trainer Box — Koraidon', 'set'=>'Scarlet & Violet Base Set', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,179.99],[4,170.49],[6,165.49],[10,157.99],[24,152.49]], 'desc'=>'Scarlet & Violet Base Set Elite Trainer Box with Koraidon on the box, English, from the Scarlet & Violet era: 9 packs of Scarlet & Violet Base Set and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Scarlet & Violet Base Set: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Scarlet & Violet Base Set
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Scarlet & Violet Base Set Elite Trainer Box (Koraidon), English', 'seo_desc'=>'Scarlet & Violet Base Set Elite Trainer Box with Koraidon on the box, English, from the Scarlet & Violet era… $179.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-and-violet-base-set-elite-trainer-box-miraidon', 'sku'=>'PK-ETB-020', 'name'=>'Pokémon Scarlet & Violet Base Set Elite Trainer Box — Miraidon', 'set'=>'Scarlet & Violet Base Set', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,179.99],[4,170.49],[6,165.49],[10,157.99],[24,152.49]], 'desc'=>'Scarlet & Violet Base Set Elite Trainer Box with Miraidon on the box, English, from the Scarlet & Violet era: 9 packs of Scarlet & Violet Base Set and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Scarlet & Violet Base Set: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Scarlet & Violet Base Set
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Scarlet & Violet Base Set Elite Trainer Box (Miraidon), English', 'seo_desc'=>'Scarlet & Violet Base Set Elite Trainer Box with Miraidon on the box, English, from the Scarlet & Violet era… $179.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-crown-zenith-elite-trainer-box', 'sku'=>'PK-ETB-021', 'name'=>'Pokémon Crown Zenith Elite Trainer Box', 'set'=>'Crown Zenith', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Crown Zenith Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Crown Zenith and the full player kit, packed in a storage box. Factory sealed.

The Elite Trainer Box is the all-in-one way into Crown Zenith: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 10 booster packs of Crown Zenith
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Crown Zenith Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Crown Zenith Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Crown Zenith and the full… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-crown-zenith-pokemon-center-elite-trainer-box-plus', 'sku'=>'PK-PCETB-024', 'name'=>'Pokémon Crown Zenith Pokémon Center Elite Trainer Box Plus', 'set'=>'Crown Zenith', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,377.99],[2,358.99],[4,347.49],[6,332.49]], 'desc'=>'Crown Zenith Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Crown Zenith version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Crown Zenith: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Crown Zenith Pokémon Center Elite Trainer Box', 'seo_desc'=>'Crown Zenith Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $377.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-30th-celebration-upc-factory-sealed-case-configuration', 'sku'=>'PK-UPCC-001', 'name'=>'Pokémon 30th Celebration Ultra-Premium Collection Case — 2 Day & 2 Night', 'set'=>'30th Celebration', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>8.0, 'hidden'=>false, 'ladder'=>[[1,555.99],[2,527.49],[4,511.99],[6,488.49]], 'desc'=>'Sealed case of 4 English 30th Celebration Ultra-Premium Collections: 2 Day and 2 Night, carton unopened.

Both anniversary Ultra-Premium Collections, Day and Night, two of each in the factory case. The case comes in under the price of four collections bought separately, and drops again from 2, 4 and 6 cases.

- 2 × 30th Celebration Ultra-Premium Collection, Day
- 2 × 30th Celebration Ultra-Premium Collection, Night
- Distributor case, unopened
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'30th Celebration Ultra-Premium Collection Case – 2 Day & 2 Night', 'seo_desc'=>'Sealed case of 4 English 30th Celebration Ultra-Premium Collections: 2 Day and 2 Night, carton unopened. $555.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11', 'pack'=>[4,'collection']],
  ['id'=>'pokemon-mega-charizard-x-ex-ultra-premium-collection', 'sku'=>'PK-UPC-003', 'name'=>'Pokémon Mega Charizard X ex Ultra-Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,166.49],[4,157.99],[6,152.99],[10,146.49],[24,141.49]], 'desc'=>'Mega Charizard X ex Ultra-Premium Collection, built around Mega Charizard X ex: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and a foil Mega Charizard X ex promo
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Charizard X ex Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Mega Charizard X ex Ultra-Premium Collection, built around Mega Charizard X ex: booster packs, foil promos… $166.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-greninja-ex-ultra-premium-collection', 'sku'=>'PK-UPC-004', 'name'=>'Pokémon Greninja ex Ultra-Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,95.99],[4,91.19],[6,88.29],[10,84.39],[24,81.59]], 'desc'=>'Greninja ex Ultra-Premium Collection, built around Greninja ex: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and a foil Greninja ex promo
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Greninja ex Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Greninja ex Ultra-Premium Collection, built around Greninja ex: booster packs, foil promos and collector… $95.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-terapagos-ex-ultra-premium-collection', 'sku'=>'PK-UPC-005', 'name'=>'Pokémon Terapagos ex Ultra-Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,225.49],[4,213.99],[6,206.99],[10,197.99],[24,191.49]], 'desc'=>'Terapagos ex Ultra-Premium Collection, built around Terapagos ex: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and a foil Terapagos ex promo
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Terapagos ex Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Terapagos ex Ultra-Premium Collection, built around Terapagos ex: booster packs, foil promos and collector… $225.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-ultra-premium-collection', 'sku'=>'PK-UPC-006', 'name'=>'Pokémon Scarlet & Violet—151 Ultra-Premium Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,404.99],[2,384.49],[4,372.49],[6,355.99]], 'desc'=>'151 Ultra-Premium Collection: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and foil promos
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Ultra-Premium Collection: booster packs, foil promos and collector pieces in a premium box. English… $404.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-sword-and-shield-charizard-ultra-premium-collection', 'sku'=>'PK-UPC-007', 'name'=>'Pokémon Sword & Shield Charizard Ultra-Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,521.99],[2,495.49],[4,479.99],[6,458.99]], 'desc'=>'Sword & Shield Charizard Ultra-Premium Collection, built around Charizard: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and a foil Charizard promo
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Sword & Shield Charizard Ultra-Premium Collection', 'seo_desc'=>'Sword & Shield Charizard Ultra-Premium Collection, built around Charizard: booster packs, foil promos and… $521.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-arceus-vstar-ultra-premium-collection', 'sku'=>'PK-UPC-008', 'name'=>'Pokémon Arceus VSTAR Ultra-Premium Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,338.99],[2,321.99],[4,311.49],[6,297.99]], 'desc'=>'Arceus VSTAR Ultra-Premium Collection, built around Arceus VSTAR: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and a foil Arceus VSTAR promo
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Arceus VSTAR Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Arceus VSTAR Ultra-Premium Collection, built around Arceus VSTAR: booster packs, foil promos and collector… $338.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-celebrations-ultra-premium-collection', 'sku'=>'PK-UPC-009', 'name'=>'Pokémon Celebrations Ultra-Premium Collection', 'set'=>'Celebrations', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,1124.99],[2,1068.49],[4,1034.49],[6,989.49]], 'desc'=>'Celebrations Ultra-Premium Collection: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and foil promos
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Celebrations Ultra-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Celebrations Ultra-Premium Collection: booster packs, foil promos and collector pieces in a premium box.… $1,124.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-prismatic-evolutions-super-premium-collection', 'sku'=>'PK-UPC-010', 'name'=>'Pokémon Prismatic Evolutions Super-Premium Collection', 'set'=>'Prismatic Evolutions', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>2.0, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'Prismatic Evolutions Super-Premium Collection: booster packs, foil promos and collector pieces in a premium box. English, factory sealed.

An Ultra-Premium Collection sits at the very top of Pokémon sealed product. Some buyers open them for the packs and promos; many keep them sealed on the shelf as the centrepiece of a collection.

- Booster packs and foil promos
- Premium collector pieces (full contents printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Prismatic Evolutions Super-Premium Collection – Sealed Pokémon TCG', 'seo_desc'=>'Prismatic Evolutions Super-Premium Collection: booster packs, foil promos and collector pieces in a premium… $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-crown-zenith-shiny-zacian-premium-figure-collection', 'sku'=>'PK-FIG-003', 'name'=>'Pokémon Crown Zenith Shiny Zacian Premium Figure Collection', 'set'=>'Crown Zenith', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,301.99],[2,286.49],[4,277.49],[6,265.49]], 'desc'=>'Crown Zenith Shiny Zacian Premium Figure Collection: booster packs, foil Shiny Zacian promos and a Shiny Zacian figure. English, factory sealed.

From Crown Zenith: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Shiny Zacian promo
- Shiny Zacian figure
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Crown Zenith Shiny Zacian Premium Figure Collection', 'seo_desc'=>'Crown Zenith Shiny Zacian Premium Figure Collection: booster packs, foil Shiny Zacian promos and a Shiny… $301.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-crown-zenith-shiny-zamazenta-premium-figure-collection', 'sku'=>'PK-FIG-004', 'name'=>'Pokémon Crown Zenith Shiny Zamazenta Premium Figure Collection', 'set'=>'Crown Zenith', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,287.99],[4,273.49],[6,264.49],[10,252.99],[24,244.49]], 'desc'=>'Crown Zenith Shiny Zamazenta Premium Figure Collection: booster packs, foil Shiny Zamazenta promos and a Shiny Zamazenta figure. English, factory sealed.

From Crown Zenith: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Shiny Zamazenta promo
- Shiny Zamazenta figure
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Crown Zenith Shiny Zamazenta Premium Figure Collection', 'seo_desc'=>'Crown Zenith Shiny Zamazenta Premium Figure Collection: booster packs, foil Shiny Zamazenta promos and a… $287.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-phantasmal-flames-booster-display-box', 'sku'=>'PK-BD-005', 'name'=>'Pokémon Phantasmal Flames Booster Display Box', 'set'=>'Phantasmal Flames', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Phantasmal Flames booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Phantasmal Flames packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Phantasmal Flames, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Phantasmal Flames Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Phantasmal Flames booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-mega-evolution-booster-display-box', 'sku'=>'PK-BD-006', 'name'=>'Pokémon Mega Evolution Booster Display Box', 'set'=>'Mega Evolution', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Mega Evolution booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Mega Evolution packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Mega Evolution, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Mega Evolution booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-destined-rivals-booster-display-box', 'sku'=>'PK-BD-007', 'name'=>'Pokémon Destined Rivals Booster Display Box', 'set'=>'Destined Rivals', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,339.99],[2,322.49],[4,312.49],[6,298.99]], 'desc'=>'Destined Rivals booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Destined Rivals packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Destined Rivals, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Destined Rivals Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Destined Rivals booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest… $339.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-journey-together-booster-display-box', 'sku'=>'PK-BD-008', 'name'=>'Pokémon Journey Together Booster Display Box', 'set'=>'Journey Together', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,229.49],[4,217.99],[6,210.99],[10,201.49],[24,194.99]], 'desc'=>'Journey Together booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Journey Together packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Journey Together, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Journey Together Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Journey Together booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest… $229.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-surging-sparks-booster-display-box', 'sku'=>'PK-BD-009', 'name'=>'Pokémon Surging Sparks Booster Display Box', 'set'=>'Surging Sparks', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,257.99],[4,244.99],[6,236.99],[10,226.99],[24,218.99]], 'desc'=>'Surging Sparks booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Surging Sparks packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Surging Sparks, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Surging Sparks Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Surging Sparks booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way… $257.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-stellar-crown-booster-display-box', 'sku'=>'PK-BD-010', 'name'=>'Pokémon Stellar Crown Booster Display Box', 'set'=>'Stellar Crown', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,296.99],[4,281.99],[6,272.99],[10,260.99],[24,251.99]], 'desc'=>'Stellar Crown booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Stellar Crown packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Stellar Crown, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Stellar Crown Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Stellar Crown booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way… $296.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-twilight-masquerade-booster-display-box', 'sku'=>'PK-BD-011', 'name'=>'Pokémon Twilight Masquerade Booster Display Box', 'set'=>'Twilight Masquerade', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,287.99],[4,273.49],[6,264.49],[10,252.99],[24,244.49]], 'desc'=>'Twilight Masquerade booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Twilight Masquerade packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Twilight Masquerade, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Twilight Masquerade Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Twilight Masquerade booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The… $287.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-temporal-forces-booster-display-box', 'sku'=>'PK-BD-012', 'name'=>'Pokémon Temporal Forces Booster Display Box', 'set'=>'Temporal Forces', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,296.99],[4,281.99],[6,272.99],[10,260.99],[24,251.99]], 'desc'=>'Temporal Forces booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Temporal Forces packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Temporal Forces, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Temporal Forces Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Temporal Forces booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest… $296.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-obsidian-flames-booster-display-box', 'sku'=>'PK-BD-013', 'name'=>'Pokémon Obsidian Flames Booster Display Box', 'set'=>'Obsidian Flames', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,404.99],[2,384.49],[4,372.49],[6,355.99]], 'desc'=>'Obsidian Flames booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Obsidian Flames packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Obsidian Flames, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Obsidian Flames Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Obsidian Flames booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest… $404.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-paldea-evolved-booster-display-box', 'sku'=>'PK-BD-014', 'name'=>'Pokémon Paldea Evolved Booster Display Box', 'set'=>'Paldea Evolved', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,413.99],[2,392.99],[4,380.49],[6,363.99]], 'desc'=>'Paldea Evolved booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Shops break the display open to sell Paldea Evolved packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Paldea Evolved, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paldea Evolved Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Paldea Evolved booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way… $413.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-black-bolt-booster-bundle', 'sku'=>'PK-BB-006', 'name'=>'Pokémon Black Bolt Booster Bundle', 'set'=>'Black Bolt', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,40.49],[4,38.39],[6,37.19],[10,35.59],[24,34.39]], 'desc'=>'Black Bolt Booster Bundle, English: 6 packs of Black Bolt sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Black Bolt packs.

- 6 packs of Black Bolt
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Black Bolt Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Black Bolt Booster Bundle, English: 6 packs of Black Bolt sealed together, for opening the set without… $40.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-white-flare-booster-bundle', 'sku'=>'PK-BB-007', 'name'=>'Pokémon White Flare Booster Bundle', 'set'=>'White Flare', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,40.49],[4,38.39],[6,37.19],[10,35.59],[24,34.39]], 'desc'=>'White Flare Booster Bundle, English: 6 packs of White Flare sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed White Flare packs.

- 6 packs of White Flare
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'White Flare Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'White Flare Booster Bundle, English: 6 packs of White Flare sealed together, for opening the set without… $40.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-prismatic-evolutions-booster-bundle', 'sku'=>'PK-BB-008', 'name'=>'Pokémon Prismatic Evolutions Booster Bundle', 'set'=>'Prismatic Evolutions', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,89.99],[4,85.49],[6,82.79],[10,79.19],[24,76.49]], 'desc'=>'Prismatic Evolutions Booster Bundle, English: 6 packs of Prismatic Evolutions sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Prismatic Evolutions packs.

- 6 packs of Prismatic Evolutions
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Prismatic Evolutions Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Prismatic Evolutions Booster Bundle, English: 6 packs of Prismatic Evolutions sealed together, for opening the… $89.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-destined-rivals-booster-bundle', 'sku'=>'PK-BB-009', 'name'=>'Pokémon Destined Rivals Booster Bundle', 'set'=>'Destined Rivals', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,67.49],[4,64.09],[6,62.09],[10,59.39],[24,57.29]], 'desc'=>'Destined Rivals Booster Bundle, English: 6 packs of Destined Rivals sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Destined Rivals packs.

- 6 packs of Destined Rivals
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Destined Rivals Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Destined Rivals Booster Bundle, English: 6 packs of Destined Rivals sealed together, for opening the set… $67.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-booster-bundle', 'sku'=>'PK-BB-010', 'name'=>'Pokémon Scarlet & Violet—151 Booster Bundle', 'set'=>'Scarlet & Violet—151', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,161.99],[4,153.49],[6,148.99],[10,142.49],[24,137.49]], 'desc'=>'151 Booster Bundle, English: 6 packs of 151 sealed together, for opening the set without committing to a full box.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed 151 packs.

- 6 packs of 151
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'151 Booster Bundle, English: 6 packs of 151 sealed together, for opening the set without committing to a full… $161.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-binder-collection', 'sku'=>'PK-BIN-002', 'name'=>'Pokémon Scarlet & Violet—151 Binder Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1,134.99],[4,127.99],[6,123.99],[10,118.49],[24,114.49]], 'desc'=>'151 Binder Collection: booster packs, foil promos and a collector binder. English, factory sealed.

From 151: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Collector binder
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Binder Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Binder Collection: booster packs, foil promos and a collector binder. English, factory sealed. $134.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-poster-collection', 'sku'=>'PK-POS-002', 'name'=>'Pokémon Scarlet & Violet—151 Poster Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,107.99],[4,102.49],[6,99.29],[10,94.99],[24,91.79]], 'desc'=>'151 Poster Collection: booster packs, foil promos and a poster. English, factory sealed.

From 151: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Poster
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Poster Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Poster Collection: booster packs, foil promos and a poster. English, factory sealed. $107.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-alakazam-ex-collection', 'sku'=>'PK-PC-005', 'name'=>'Pokémon Scarlet & Violet—151 Alakazam ex Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,71.99],[4,68.39],[6,66.19],[10,63.29],[24,61.19]], 'desc'=>'151 Alakazam ex Collection: booster packs, foil Alakazam ex promos and collector pieces. English, factory sealed.

From 151: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Alakazam ex promo
- Collector pieces
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Alakazam ex Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Alakazam ex Collection: booster packs, foil Alakazam ex promos and collector pieces. English, factory… $71.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-zapdos-ex-collection', 'sku'=>'PK-PC-006', 'name'=>'Pokémon Scarlet & Violet—151 Zapdos ex Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,71.99],[4,68.39],[6,66.19],[10,63.29],[24,61.19]], 'desc'=>'151 Zapdos ex Collection: booster packs, foil Zapdos ex promos and collector pieces. English, factory sealed.

From 151: a collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and a foil Zapdos ex promo
- Collector pieces
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Zapdos ex Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Zapdos ex Collection: booster packs, foil Zapdos ex promos and collector pieces. English, factory sealed. $71.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-scarlet-violet-151-mini-tin-collection', 'sku'=>'PK-MT-002', 'name'=>'Pokémon Scarlet & Violet—151 Mini Tin Collection', 'set'=>'Scarlet & Violet—151', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.12, 'hidden'=>false, 'ladder'=>[[1,44.99],[4,42.69],[6,41.39],[10,39.59],[24,38.19]], 'desc'=>'151 Mini Tin Collection: booster packs and an art card in a collectible mini tin. English, factory sealed.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and an art card
- Collectible mini tin
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'151 Mini Tin Collection – Sealed Pokémon TCG', 'seo_desc'=>'151 Mini Tin Collection: booster packs and an art card in a collectible mini tin. English, factory sealed. $44.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-black-bolt-sv11b-booster-box', 'sku'=>'PK-JBB-001', 'name'=>'Pokémon Japanese Black Bolt (SV11B) Booster Box', 'set'=>'Black Bolt (Japanese)', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,113.99],[4,107.99],[6,104.49],[10,99.99],[24,96.89]], 'desc'=>'Japanese Black Bolt (SV11B) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Black Bolt inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Black Bolt booster box (SV11B)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Black Bolt SV11B Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Black Bolt (SV11B) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $113.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-white-flare-sv11w-booster-box', 'sku'=>'PK-JBB-002', 'name'=>'Pokémon Japanese White Flare (SV11W) Booster Box', 'set'=>'White Flare (Japanese)', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,121.99],[4,115.49],[6,111.99],[10,106.99],[24,103.49]], 'desc'=>'Japanese White Flare (SV11W) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese White Flare inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese White Flare booster box (SV11W)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese White Flare SV11W Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese White Flare (SV11W) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $121.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-battle-partners-sv9-booster-box', 'sku'=>'PK-JBB-003', 'name'=>'Pokémon Japanese Battle Partners (SV9) Booster Box', 'set'=>'Battle Partners', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,76.49],[4,72.59],[6,70.29],[10,67.29],[24,64.99]], 'desc'=>'Japanese Battle Partners (SV9) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Battle Partners inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Battle Partners booster box (SV9)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Battle Partners SV9 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Battle Partners (SV9) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $76.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-super-electric-breaker-sv8-booster-box', 'sku'=>'PK-JBB-004', 'name'=>'Pokémon Japanese Super Electric Breaker (SV8) Booster Box', 'set'=>'Super Electric Breaker', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,98.99],[4,93.99],[6,90.99],[10,87.09],[24,84.09]], 'desc'=>'Japanese Super Electric Breaker (SV8) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Super Electric Breaker inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Super Electric Breaker booster box (SV8)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Super Electric Breaker SV8 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Super Electric Breaker (SV8) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5… $98.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-paradise-dragona-sv7a-booster-box', 'sku'=>'PK-JBB-005', 'name'=>'Pokémon Japanese Paradise Dragona (SV7a) Booster Box', 'set'=>'Paradise Dragona', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,89.99],[4,85.49],[6,82.79],[10,79.19],[24,76.49]], 'desc'=>'Japanese Paradise Dragona (SV7a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Paradise Dragona inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Paradise Dragona booster box (SV7a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Paradise Dragona SV7a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Paradise Dragona (SV7a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5… $89.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-stellar-miracle-sv7-booster-box', 'sku'=>'PK-JBB-006', 'name'=>'Pokémon Japanese Stellar Miracle (SV7) Booster Box', 'set'=>'Stellar Miracle', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,76.49],[4,72.59],[6,70.29],[10,67.29],[24,64.99]], 'desc'=>'Japanese Stellar Miracle (SV7) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Stellar Miracle inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Stellar Miracle booster box (SV7)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Stellar Miracle SV7 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Stellar Miracle (SV7) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $76.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-night-wanderer-sv6a-booster-box', 'sku'=>'PK-JBB-007', 'name'=>'Pokémon Japanese Night Wanderer (SV6a) Booster Box', 'set'=>'Night Wanderer', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,98.99],[4,93.99],[6,90.99],[10,87.09],[24,84.09]], 'desc'=>'Japanese Night Wanderer (SV6a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Night Wanderer inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Night Wanderer booster box (SV6a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Night Wanderer SV6a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Night Wanderer (SV6a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $98.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-mask-of-change-sv6-booster-box', 'sku'=>'PK-JBB-008', 'name'=>'Pokémon Japanese Mask of Change (SV6) Booster Box', 'set'=>'Mask of Change', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,80.99],[4,76.89],[6,74.49],[10,71.19],[24,68.79]], 'desc'=>'Japanese Mask of Change (SV6) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Mask of Change inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Mask of Change booster box (SV6)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Mask of Change SV6 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Mask of Change (SV6) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $80.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-crimson-haze-sv5a-booster-box', 'sku'=>'PK-JBB-009', 'name'=>'Pokémon Japanese Crimson Haze (SV5a) Booster Box', 'set'=>'Crimson Haze', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,107.99],[4,102.49],[6,99.29],[10,94.99],[24,91.79]], 'desc'=>'Japanese Crimson Haze (SV5a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Crimson Haze inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Crimson Haze booster box (SV5a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Crimson Haze SV5a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Crimson Haze (SV5a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $107.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-wild-force-sv5k-booster-box', 'sku'=>'PK-JBB-010', 'name'=>'Pokémon Japanese Wild Force (SV5K) Booster Box', 'set'=>'Wild Force', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,89.99],[4,85.49],[6,82.79],[10,79.19],[24,76.49]], 'desc'=>'Japanese Wild Force (SV5K) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Wild Force inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Wild Force booster box (SV5K)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Wild Force SV5K Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Wild Force (SV5K) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $89.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-cyber-judge-sv5m-booster-box', 'sku'=>'PK-JBB-011', 'name'=>'Pokémon Japanese Cyber Judge (SV5M) Booster Box', 'set'=>'Cyber Judge', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,85.49],[4,81.19],[6,78.59],[10,75.19],[24,72.59]], 'desc'=>'Japanese Cyber Judge (SV5M) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Cyber Judge inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Cyber Judge booster box (SV5M)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Cyber Judge SV5M Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Cyber Judge (SV5M) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $85.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-shiny-treasure-ex-sv4a-booster-box', 'sku'=>'PK-JBB-012', 'name'=>'Pokémon Japanese Shiny Treasure ex (SV4a) Booster Box', 'set'=>'Shiny Treasure ex', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,103.49],[4,98.29],[6,95.19],[10,90.99],[24,87.89]], 'desc'=>'Japanese Shiny Treasure ex (SV4a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10 cards in each.

We buy Japanese Shiny Treasure ex inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Shiny Treasure ex booster box (SV4a)
- 10 packs, 10 cards per pack (a high-class set)
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Shiny Treasure ex SV4a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Shiny Treasure ex (SV4a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10… $103.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-ancient-roar-sv4k-booster-box', 'sku'=>'PK-JBB-013', 'name'=>'Pokémon Japanese Ancient Roar (SV4K) Booster Box', 'set'=>'Ancient Roar', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,107.99],[4,102.49],[6,99.29],[10,94.99],[24,91.79]], 'desc'=>'Japanese Ancient Roar (SV4K) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Ancient Roar inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Ancient Roar booster box (SV4K)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Ancient Roar SV4K Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Ancient Roar (SV4K) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $107.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-future-flash-sv4m-booster-box', 'sku'=>'PK-JBB-014', 'name'=>'Pokémon Japanese Future Flash (SV4M) Booster Box', 'set'=>'Future Flash', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,107.99],[4,102.49],[6,99.29],[10,94.99],[24,91.79]], 'desc'=>'Japanese Future Flash (SV4M) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Future Flash inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Future Flash booster box (SV4M)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Future Flash SV4M Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Future Flash (SV4M) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $107.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-raging-surf-sv3a-booster-box', 'sku'=>'PK-JBB-015', 'name'=>'Pokémon Japanese Raging Surf (SV3a) Booster Box', 'set'=>'Raging Surf', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,125.99],[4,119.49],[6,115.49],[10,110.49],[24,106.99]], 'desc'=>'Japanese Raging Surf (SV3a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Raging Surf inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Raging Surf booster box (SV3a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Raging Surf SV3a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Raging Surf (SV3a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $125.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-ruler-of-the-black-flame-sv3-booster-box', 'sku'=>'PK-JBB-016', 'name'=>'Pokémon Japanese Ruler of the Black Flame (SV3) Booster Box', 'set'=>'Ruler of the Black Flame', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,161.99],[4,153.49],[6,148.99],[10,142.49],[24,137.49]], 'desc'=>'Japanese Ruler of the Black Flame (SV3) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Ruler of the Black Flame inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Ruler of the Black Flame booster box (SV3)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Ruler of the Black Flame SV3 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Ruler of the Black Flame (SV3) booster box, shipped from Japan in its original shrink wrap: 30… $161.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-clay-burst-sv2d-booster-box', 'sku'=>'PK-JBB-017', 'name'=>'Pokémon Japanese Clay Burst (SV2D) Booster Box', 'set'=>'Clay Burst', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'Japanese Clay Burst (SV2D) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Clay Burst inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Clay Burst booster box (SV2D)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Clay Burst SV2D Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Clay Burst (SV2D) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-snow-hazard-sv2p-booster-box', 'sku'=>'PK-JBB-018', 'name'=>'Pokémon Japanese Snow Hazard (SV2P) Booster Box', 'set'=>'Snow Hazard', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'Japanese Snow Hazard (SV2P) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Snow Hazard inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Snow Hazard booster box (SV2P)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Snow Hazard SV2P Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Snow Hazard (SV2P) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-triplet-beat-sv1a-booster-box', 'sku'=>'PK-JBB-019', 'name'=>'Pokémon Japanese Triplet Beat (SV1a) Booster Box', 'set'=>'Triplet Beat', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'Japanese Triplet Beat (SV1a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Triplet Beat inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Triplet Beat booster box (SV1a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Triplet Beat SV1a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Triplet Beat (SV1a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-violet-ex-sv1v-booster-box', 'sku'=>'PK-JBB-020', 'name'=>'Pokémon Japanese Violet ex (SV1V) Booster Box', 'set'=>'Violet ex', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,188.99],[4,179.49],[6,173.49],[10,165.99],[24,160.49]], 'desc'=>'Japanese Violet ex (SV1V) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Violet ex inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Violet ex booster box (SV1V)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Violet ex SV1V Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Violet ex (SV1V) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $188.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-scarlet-ex-sv1s-booster-box', 'sku'=>'PK-JBB-021', 'name'=>'Pokémon Japanese Scarlet ex (SV1S) Booster Box', 'set'=>'Scarlet ex', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,188.99],[4,179.49],[6,173.49],[10,165.99],[24,160.49]], 'desc'=>'Japanese Scarlet ex (SV1S) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Scarlet ex inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Scarlet ex booster box (SV1S)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Scarlet ex SV1S Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Scarlet ex (SV1S) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $188.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-vstar-universe-s12a-booster-box', 'sku'=>'PK-JBB-022', 'name'=>'Pokémon Japanese VSTAR Universe (S12a) Booster Box', 'set'=>'VSTAR Universe', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,170.99],[4,161.99],[6,156.99],[10,149.99],[24,144.99]], 'desc'=>'Japanese VSTAR Universe (S12a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10 cards in each.

We buy Japanese VSTAR Universe inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese VSTAR Universe booster box (S12a)
- 10 packs, 10 cards per pack (a high-class set)
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese VSTAR Universe S12a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese VSTAR Universe (S12a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10… $170.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-lost-abyss-s11-booster-box', 'sku'=>'PK-JBB-023', 'name'=>'Pokémon Japanese Lost Abyss (S11) Booster Box', 'set'=>'Lost Abyss', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,224.99],[4,213.49],[6,206.49],[10,197.49],[24,190.99]], 'desc'=>'Japanese Lost Abyss (S11) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Lost Abyss inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Lost Abyss booster box (S11)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Lost Abyss S11 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Lost Abyss (S11) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $224.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-pokemon-go-s10b-booster-box', 'sku'=>'PK-JBB-024', 'name'=>'Pokémon Japanese Pokémon GO (S10b) Booster Box', 'set'=>'Pokémon GO', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,179.99],[4,170.49],[6,165.49],[10,157.99],[24,152.49]], 'desc'=>'Japanese Pokémon GO (S10b) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Pokémon GO inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Pokémon GO booster box (S10b)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Pokémon GO S10b Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Pokémon GO (S10b) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $179.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'pokemon-japanese-eevee-heroes-s6a-booster-box', 'sku'=>'PK-JBB-025', 'name'=>'Pokémon Japanese Eevee Heroes (S6a) Booster Box', 'set'=>'Eevee Heroes', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,674.99],[2,640.99],[4,620.49],[6,593.49]], 'desc'=>'Japanese Eevee Heroes (S6a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

We buy Japanese Eevee Heroes inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Eevee Heroes booster box (S6a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Eevee Heroes S6a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Eevee Heroes (S6a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $674.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-peb-01-the-drawing-of-your-dreams-premium-extra-booster', 'sku'=>'PK-OPX-001', 'name'=>'One Piece PEB-01 — The Drawing of Your Dreams Premium Extra Booster', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'April 23, 2027', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'One Piece Card Game PEB-01 The Drawing of Your Dreams Premium Extra Booster, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

PEB-01 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- PEB-01 booster box (pack count printed on the box)
- English, in the factory seal

Preorder: releases April 23, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece PEB-01 The Drawing of Your Dreams Premium Extra Booster', 'seo_desc'=>'One Piece Card Game PEB-01 The Drawing of Your Dreams Premium Extra Booster, English, factory sealed: a… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-19-come-in-world-booster-box', 'sku'=>'PK-OPB-001', 'name'=>'One Piece OP-19 — Come In, World Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'March 5, 2027', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-19 Come In, World booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-19 (Come In, World) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-19, 12 cards per pack
- English, in the factory seal

Preorder: releases March 5, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-19 Come In, World Booster Box (Preorder)', 'seo_desc'=>'One Piece Card Game OP-19 Come In, World booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-eb-06-east-blue-extra-booster-box', 'sku'=>'PK-OPX-002', 'name'=>'One Piece EB-06 — East Blue Extra Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 29, 2027', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game EB-06 East Blue Extra Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

EB-06 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-06 booster box (pack count printed on the box)
- English, in the factory seal

Preorder: releases January 29, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece EB-06 East Blue Extra Booster Box (Preorder)', 'seo_desc'=>'One Piece Card Game EB-06 East Blue Extra Booster Box, English, factory sealed: a Bandai special release… $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-18-the-dominance-of-god-booster-box', 'sku'=>'PK-OPB-002', 'name'=>'One Piece OP-18 — The Dominance of God Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'November 20, 2026', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-18 The Dominance of God booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-18 (The Dominance of God) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-18, 12 cards per pack
- English, in the factory seal

Preorder: releases November 20, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-18 The Dominance of God Booster Box (Preorder)', 'seo_desc'=>'One Piece Card Game OP-18 The Dominance of God booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-eb-05-one-piece-heroines-edition-vol-2-extra-booster-box', 'sku'=>'PK-OPX-003', 'name'=>'One Piece EB-05 — One Piece Heroines Edition Vol. 2 Extra Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game EB-05 One Piece Heroines Edition Vol. 2 Extra Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

EB-05 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-05 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece EB-05 One Piece Heroines Edition Vol. 2 Extra Booster Box (English)', 'seo_desc'=>'One Piece Card Game EB-05 One Piece Heroines Edition Vol. 2 Extra Booster Box, English, factory sealed: a… $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-17-the-worlds-strongest-warriors-booster-box', 'sku'=>'PK-OPB-003', 'name'=>'One Piece OP-17 — The World\'s Strongest Warriors Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-17 The World\'s Strongest Warriors booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-17 (The World\'s Strongest Warriors) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-17, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-17 The World\'s Strongest Warriors Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-17 The World\'s Strongest Warriors booster box, English, factory sealed: 24 packs of 12… $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-16-the-time-of-battle-booster-box', 'sku'=>'PK-OPB-004', 'name'=>'One Piece OP-16 — The Time of Battle Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-16 The Time of Battle booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-16 (The Time of Battle) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-16, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-16 The Time of Battle Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-16 The Time of Battle booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op15-eb04-adventure-on-kamis-island-booster-box', 'sku'=>'PK-OPB-005', 'name'=>'One Piece OP15-EB04 — Adventure on Kami\'s Island Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP15-EB04 Adventure on Kami\'s Island booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP15-EB04 (Adventure on Kami\'s Island) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP15-EB04, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP15-EB04 Adventure on Kami\'s Island Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP15-EB04 Adventure on Kami\'s Island booster box, English, factory sealed: 24 packs of 12… $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op14-eb04-the-azure-seas-seven-booster-box', 'sku'=>'PK-OPB-006', 'name'=>'One Piece OP14-EB04 — The Azure Sea\'s Seven Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP14-EB04 The Azure Sea\'s Seven booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP14-EB04 (The Azure Sea\'s Seven) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP14-EB04, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP14-EB04 The Azure Sea\'s Seven Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP14-EB04 The Azure Sea\'s Seven booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-13-carrying-on-his-will-booster-box', 'sku'=>'PK-OPB-007', 'name'=>'One Piece OP-13 — Carrying On His Will Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-13 Carrying On His Will booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-13 (Carrying On His Will) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-13, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-13 Carrying On His Will Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-13 Carrying On His Will booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-12-legacy-of-the-master-booster-box', 'sku'=>'PK-OPB-008', 'name'=>'One Piece OP-12 — Legacy of the Master Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,268.99],[4,255.49],[6,246.99],[10,236.49],[24,228.49]], 'desc'=>'One Piece Card Game OP-12 Legacy of the Master booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-12 (Legacy of the Master) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-12, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-12 Legacy of the Master Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-12 Legacy of the Master booster box, English, factory sealed: 24 packs of 12 cards. $268.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-11-a-fist-of-divine-speed-booster-box', 'sku'=>'PK-OPB-009', 'name'=>'One Piece OP-11 — A Fist of Divine Speed Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'One Piece Card Game OP-11 A Fist of Divine Speed booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-11 (A Fist of Divine Speed) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-11, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-11 A Fist of Divine Speed Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-11 A Fist of Divine Speed booster box, English, factory sealed: 24 packs of 12 cards. $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-10-royal-blood-booster-box', 'sku'=>'PK-OPB-010', 'name'=>'One Piece OP-10 — Royal Blood Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,251.99],[4,238.99],[6,231.49],[10,221.49],[24,213.99]], 'desc'=>'One Piece Card Game OP-10 Royal Blood booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-10 (Royal Blood) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-10, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-10 Royal Blood Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-10 Royal Blood booster box, English, factory sealed: 24 packs of 12 cards. $251.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-09-emperors-in-the-new-world-booster-box', 'sku'=>'PK-OPB-011', 'name'=>'One Piece OP-09 — Emperors in the New World Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,377.99],[2,358.99],[4,347.49],[6,332.49]], 'desc'=>'One Piece Card Game OP-09 Emperors in the New World booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-09 (Emperors in the New World) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-09, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-09 Emperors in the New World Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-09 Emperors in the New World booster box, English, factory sealed: 24 packs of 12… $377.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-08-two-legends-booster-box', 'sku'=>'PK-OPB-012', 'name'=>'One Piece OP-08 — Two Legends Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,215.99],[4,204.99],[6,198.49],[10,189.99],[24,183.49]], 'desc'=>'One Piece Card Game OP-08 Two Legends booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-08 (Two Legends) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-08, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-08 Two Legends Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-08 Two Legends booster box, English, factory sealed: 24 packs of 12 cards. $215.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-07-500-years-in-the-future-booster-box', 'sku'=>'PK-OPB-013', 'name'=>'One Piece OP-07 — 500 Years in the Future Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,233.99],[4,221.99],[6,214.99],[10,205.49],[24,198.49]], 'desc'=>'One Piece Card Game OP-07 500 Years in the Future booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-07 (500 Years in the Future) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-07, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-07 500 Years in the Future Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-07 500 Years in the Future booster box, English, factory sealed: 24 packs of 12 cards. $233.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-06-wings-of-the-captain-booster-box', 'sku'=>'PK-OPB-014', 'name'=>'One Piece OP-06 — Wings of the Captain Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,269.99],[4,255.99],[6,247.99],[10,237.49],[24,228.99]], 'desc'=>'One Piece Card Game OP-06 Wings of the Captain booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-06 (Wings of the Captain) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-06, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-06 Wings of the Captain Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-06 Wings of the Captain booster box, English, factory sealed: 24 packs of 12 cards. $269.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-05-awakening-of-the-new-era-booster-box', 'sku'=>'PK-OPB-015', 'name'=>'One Piece OP-05 — Awakening of the New Era Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,494.99],[2,469.99],[4,454.99],[6,435.49]], 'desc'=>'One Piece Card Game OP-05 Awakening of the New Era booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-05 (Awakening of the New Era) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-05, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-05 Awakening of the New Era Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-05 Awakening of the New Era booster box, English, factory sealed: 24 packs of 12 cards. $494.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-04-kingdoms-of-intrigue-booster-box', 'sku'=>'PK-OPB-016', 'name'=>'One Piece OP-04 — Kingdoms of Intrigue Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,251.99],[4,238.99],[6,231.49],[10,221.49],[24,213.99]], 'desc'=>'One Piece Card Game OP-04 Kingdoms of Intrigue booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-04 (Kingdoms of Intrigue) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-04, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-04 Kingdoms of Intrigue Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-04 Kingdoms of Intrigue booster box, English, factory sealed: 24 packs of 12 cards. $251.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-03-pillars-of-strength-booster-box', 'sku'=>'PK-OPB-017', 'name'=>'One Piece OP-03 — Pillars of Strength Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,287.99],[4,273.49],[6,264.49],[10,252.99],[24,244.49]], 'desc'=>'One Piece Card Game OP-03 Pillars of Strength booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-03 (Pillars of Strength) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-03, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-03 Pillars of Strength Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-03 Pillars of Strength booster box, English, factory sealed: 24 packs of 12 cards. $287.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-02-paramount-war-booster-box', 'sku'=>'PK-OPB-018', 'name'=>'One Piece OP-02 — Paramount War Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,314.99],[2,298.99],[4,289.49],[6,276.99]], 'desc'=>'One Piece Card Game OP-02 Paramount War booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-02 (Paramount War) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-02, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-02 Paramount War Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-02 Paramount War booster box, English, factory sealed: 24 packs of 12 cards. $314.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-op-01-romance-dawn-booster-box', 'sku'=>'PK-OPB-019', 'name'=>'One Piece OP-01 — Romance Dawn Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,449.99],[2,426.99],[4,413.49],[6,395.49]], 'desc'=>'One Piece Card Game OP-01 Romance Dawn booster box, English, factory sealed: 24 packs of 12 cards.

Bandai\'s OP-01 (Romance Dawn) is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-01, 12 cards per pack
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-01 Romance Dawn Booster Box (English)', 'seo_desc'=>'One Piece Card Game OP-01 Romance Dawn booster box, English, factory sealed: 24 packs of 12 cards. $449.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-eb-03-one-piece-heroines-edition-extra-booster-box', 'sku'=>'PK-OPX-004', 'name'=>'One Piece EB-03 — One Piece Heroines Edition Extra Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,274.49],[4,260.49],[6,252.49],[10,241.49],[24,232.99]], 'desc'=>'One Piece Card Game EB-03 One Piece Heroines Edition Extra Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

EB-03 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-03 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece EB-03 One Piece Heroines Edition Extra Booster Box (English)', 'seo_desc'=>'One Piece Card Game EB-03 One Piece Heroines Edition Extra Booster Box, English, factory sealed: a Bandai… $274.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-eb-02-anime-25th-collection-extra-booster-box', 'sku'=>'PK-OPX-005', 'name'=>'One Piece EB-02 — Anime 25th Collection Extra Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,296.99],[4,281.99],[6,272.99],[10,260.99],[24,251.99]], 'desc'=>'One Piece Card Game EB-02 Anime 25th Collection Extra Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

EB-02 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-02 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece EB-02 Anime 25th Collection Extra Booster Box (English)', 'seo_desc'=>'One Piece Card Game EB-02 Anime 25th Collection Extra Booster Box, English, factory sealed: a Bandai special… $296.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-eb-01-memorial-collection-extra-booster-box', 'sku'=>'PK-OPX-006', 'name'=>'One Piece EB-01 — Memorial Collection Extra Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,314.99],[2,298.99],[4,289.49],[6,276.99]], 'desc'=>'One Piece Card Game EB-01 Memorial Collection Extra Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

EB-01 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-01 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece EB-01 Memorial Collection Extra Booster Box (English)', 'seo_desc'=>'One Piece Card Game EB-01 Memorial Collection Extra Booster Box, English, factory sealed: a Bandai special… $314.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-prb-02-the-best-vol-2-premium-booster-box', 'sku'=>'PK-OPX-007', 'name'=>'One Piece PRB-02 — The Best Vol. 2 Premium Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,359.99],[2,341.49],[4,330.99],[6,316.49]], 'desc'=>'One Piece Card Game PRB-02 The Best Vol. 2 Premium Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

PRB-02 is a One Piece Card Game premium release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- PRB-02 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece PRB-02 The Best Vol. 2 Premium Booster Box (English)', 'seo_desc'=>'One Piece Card Game PRB-02 The Best Vol. 2 Premium Booster Box, English, factory sealed: a Bandai special… $359.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-prb-01-the-best-premium-booster-box', 'sku'=>'PK-OPX-008', 'name'=>'One Piece PRB-01 — The Best Premium Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,404.99],[2,384.49],[4,372.49],[6,355.99]], 'desc'=>'One Piece Card Game PRB-01 The Best Premium Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

PRB-01 is a One Piece Card Game premium release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- PRB-01 booster box (pack count printed on the box)
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece PRB-01 The Best Premium Booster Box (English)', 'seo_desc'=>'One Piece Card Game PRB-01 The Best Premium Booster Box, English, factory sealed: a Bandai special release… $404.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-38-baroque-works-starter-deck', 'sku'=>'PK-OPS-001', 'name'=>'One Piece ST-38 — Baroque Works Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 19, 2026', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-38 Baroque Works Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Preorder: releases December 19, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-38 Baroque Works Starter Deck (Preorder)', 'seo_desc'=>'One Piece Card Game ST-38 Baroque Works Starter Deck, English: a 51-card deck with its Leader, ready to play. $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-37-the-desert-princess-and-the-pirates-starter-deck', 'sku'=>'PK-OPS-002', 'name'=>'One Piece ST-37 — The Desert Princess and the Pirates Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 18, 2026', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-37 The Desert Princess and the Pirates Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Preorder: releases December 18, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-37 The Desert Princess and the Pirates Starter Deck', 'seo_desc'=>'One Piece Card Game ST-37 The Desert Princess and the Pirates Starter Deck, English: a 51-card deck with its… $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-36-yellow-eustass-captain-kid-starter-deck', 'sku'=>'PK-OPS-003', 'name'=>'One Piece ST-36 — Yellow Eustass Captain Kid Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-36 Yellow Eustass Captain Kid Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-36 Yellow Eustass Captain Kid Starter Deck (English)', 'seo_desc'=>'One Piece Card Game ST-36 Yellow Eustass Captain Kid Starter Deck, English: a 51-card deck with its Leader… $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-35-red-black-sabo-starter-deck', 'sku'=>'PK-OPS-004', 'name'=>'One Piece ST-35 — Red/Black Sabo Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-35 Red/Black Sabo Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-35 Red/Black Sabo Starter Deck (English)', 'seo_desc'=>'One Piece Card Game ST-35 Red/Black Sabo Starter Deck, English: a 51-card deck with its Leader, ready to play. $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-34-purple-charlotte-katakuri-starter-deck', 'sku'=>'PK-OPS-005', 'name'=>'One Piece ST-34 — Purple Charlotte Katakuri Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-34 Purple Charlotte Katakuri Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-34 Purple Charlotte Katakuri Starter Deck (English)', 'seo_desc'=>'One Piece Card Game ST-34 Purple Charlotte Katakuri Starter Deck, English: a 51-card deck with its Leader… $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-33-blue-kuzan-starter-deck', 'sku'=>'PK-OPS-006', 'name'=>'One Piece ST-33 — Blue Kuzan Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-33 Blue Kuzan Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-33 Blue Kuzan Starter Deck (English)', 'seo_desc'=>'One Piece Card Game ST-33 Blue Kuzan Starter Deck, English: a 51-card deck with its Leader, ready to play. $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'one-piece-st-32-green-roronoa-zoro-starter-deck', 'sku'=>'PK-OPS-007', 'name'=>'One Piece ST-32 — Green Roronoa Zoro Starter Deck', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game ST-32 Green Roronoa Zoro Starter Deck, English: a 51-card deck with its Leader, ready to play.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events.

- Play straight from the box: 1 Leader card and a 50-card deck
- DON!! cards included
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece ST-32 Green Roronoa Zoro Starter Deck (English)', 'seo_desc'=>'One Piece Card Game ST-32 Green Roronoa Zoro Starter Deck, English: a 51-card deck with its Leader, ready to… $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-11'],
  ['id'=>'flowing-fists-elite-trainer-box', 'sku'=>'PK-ETB-022', 'name'=>'Pokémon Mega Evolution—Flowing Fists Elite Trainer Box', 'set'=>'Flowing Fists', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,34.49],[4,32.69],[6,31.69],[10,30.29],[24,29.29]], 'desc'=>'Flowing Fists Elite Trainer Box, English, from the Mega Evolution era: 9 packs of Flowing Fists and the full player kit, packed in a storage box. Factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

The regular Flowing Fists Elite Trainer Box has 9 booster packs and a Riolu promo alongside the sleeves, Energy, dice and storage box. US retail: $49.99.

The Elite Trainer Box is the all-in-one way into Flowing Fists: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Flowing Fists
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Elite Trainer Box – Pokémon ETB (Preorder)', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Elite Trainer Box, English, from the Mega Evolution era: 9 packs… $34.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'flowing-fists-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-025', 'name'=>'Pokémon Mega Evolution—Flowing Fists Pokémon Center Elite Trainer Box', 'set'=>'Flowing Fists', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,53.99],[4,51.29],[6,49.59],[10,47.49],[24,45.89]], 'desc'=>'Flowing Fists Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

The Pokémon Center edition matches the regular Flowing Fists ETB and adds 2 more packs, for 11 in total. Only Pokémon Center sells it, at a US retail price of $59.99.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Flowing Fists version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Flowing Fists: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Pokémon Center Elite Trainer Box (Preorder)', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Elite Trainer Box, Pokémon Center edition: extra booster packs… $53.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'flowing-fists-booster-display-box', 'sku'=>'PK-BD-015', 'name'=>'Pokémon Mega Evolution—Flowing Fists Booster Display Box', 'set'=>'Flowing Fists', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,120.99],[4,114.49],[6,110.99],[10,105.99],[24,102.49]], 'desc'=>'Flowing Fists booster display, English, Mega Evolution era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

36 packs of Flowing Fists; US retail $161.64. A full 6-box case gets the lowest price per box.

Shops break the display open to sell Flowing Fists packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Flowing Fists, 10 cards per pack
- Display box in its factory seal
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Booster Box – 36 Packs, English Pokémon TCG (Preorder)', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists booster display, English, Mega Evolution era: 36 packs in the… $120.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'flowing-fists-booster-bundle', 'sku'=>'PK-BB-011', 'name'=>'Pokémon Mega Evolution—Flowing Fists Booster Bundle', 'set'=>'Flowing Fists', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Flowing Fists Booster Bundle, English: 6 packs of Flowing Fists sealed together, for opening the set without committing to a full box.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

6 packs of Flowing Fists; US retail $26.94.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Flowing Fists packs.

- 6 packs of Flowing Fists
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Booster Bundle – 6 Packs, Pokémon TCG (Preorder)', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Booster Bundle, English: 6 packs of Flowing Fists sealed… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'flowing-fists-build-and-battle-box', 'sku'=>'PK-BNB-005', 'name'=>'Pokémon Mega Evolution—Flowing Fists Build & Battle Box', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 23, 2027 (prerelease)', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1,16.49],[4,15.59],[6,15.09],[10,14.49],[24,13.99]], 'desc'=>'Flowing Fists Build & Battle Box: a deck you can play straight away, 4 packs of Flowing Fists and a foil promo. English, factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

Build & Battle Boxes go on sale first at Flowing Fists prereleases, from January 23, 2027. US retail: $21.99.

Build & Battle Boxes were designed for prereleases: crack the packs, fold the pulls into the 40-card deck inside, and you\'re playing. Organizers order them by the case for Flowing Fists events.

- 4 packs of Flowing Fists
- A 40-card base deck
- 1 foil promo
- Deck-building guide
- English, in the factory seal

Preorder: releases January 23, 2027, prerelease. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Build & Battle Box – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for January 23, 2027: Flowing Fists Build & Battle Box: a deck you can play straight away, 4 packs of… $16.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'flowing-fists-factory-sealed-booster-case', 'sku'=>'PK-BDC-002', 'name'=>'Pokémon Mega Evolution—Flowing Fists Factory-Sealed Booster Case', 'set'=>'Flowing Fists', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>5.0, 'hidden'=>false, 'ladder'=>[[1,644.99],[2,616.49],[4,595.99],[6,586.99]], 'desc'=>'A sealed distributor case holding 6 English Flowing Fists booster displays: 216 packs in all, carton unopened.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

No cheaper way per pack into Flowing Fists. Shops stock new releases by the case, and breakers buy it this way for streams.

- 6 sealed booster displays of Flowing Fists
- 36 packs per display, 216 in the case
- Distributor case, unopened
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Factory-Sealed Booster Case – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for February 6, 2027: A sealed distributor case holding 6 English Flowing Fists booster displays… $644.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12', 'pack'=>[6,'booster box']],
  ['id'=>'flowing-fists-factory-sealed-etb-case', 'sku'=>'PK-ETBC-002', 'name'=>'Pokémon Mega Evolution—Flowing Fists Factory-Sealed ETB Case', 'set'=>'Flowing Fists', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>10.0, 'hidden'=>false, 'ladder'=>[[1,292.99],[2,284.49],[4,275.49],[6,266.99]], 'desc'=>'A sealed distributor case of 10 English Flowing Fists Elite Trainer Boxes, carton unopened.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

For shops and resellers, the cheapest way to buy Flowing Fists ETBs.

- 10 sealed Elite Trainer Boxes of Flowing Fists
- Distributor case, unopened
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Factory-Sealed ETB Case – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for February 6, 2027: A sealed distributor case of 10 English Flowing Fists Elite Trainer Boxes… $292.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12', 'pack'=>[10,'Elite Trainer Box']],
  ['id'=>'pokemon-day-2027-collection', 'sku'=>'PK-PC-007', 'name'=>'Pokémon Day 2027 Collection', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 29, 2027 (expected)', 'weight'=>0.8, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'Pokémon Day 2027 Collection: booster packs, foil promos and collector pieces. English, factory sealed.

Every year a Pokémon Day collection marks the anniversary of the first Pokémon games on February 27. The 2027 box is expected on January 29, 2027. Its contents and price aren\'t confirmed yet, so it may not match earlier years.

A collector box that sells itself on the shelf and wraps up as an easy gift.

- Booster packs and foil promos
- Collector pieces
- English, in the factory seal

Preorder: releases January 29, 2027, expected. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon Day 2027 Collection – Pokémon TCG Preorder', 'seo_desc'=>'Pokémon Day 2027 Collection: booster packs, foil promos and collector pieces. English, factory sealed. $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-mega-evolution-booster-bundle', 'sku'=>'PK-BB-012', 'name'=>'Pokémon Mega Evolution Booster Bundle', 'set'=>'Mega Evolution', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Mega Evolution Booster Bundle, English: 6 packs of Mega Evolution sealed together, for opening the set without committing to a full box.

6 packs from the first English Mega Evolution expansion: the set that returned Mega Evolution to the Pokémon TCG in 2025.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Mega Evolution packs.

- 6 packs of Mega Evolution
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Mega Evolution Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Mega Evolution Booster Bundle, English: 6 packs of Mega Evolution sealed together, for opening the set without… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'phantasmal-flames-booster-bundle', 'sku'=>'PK-BB-013', 'name'=>'Pokémon Mega Evolution—Phantasmal Flames Booster Bundle', 'set'=>'Phantasmal Flames', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Phantasmal Flames Booster Bundle, English: 6 packs of Phantasmal Flames sealed together, for opening the set without committing to a full box.

6 packs of Phantasmal Flames, the Mega Evolution expansion fronted by Mega Charizard X ex.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Phantasmal Flames packs.

- 6 packs of Phantasmal Flames
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Phantasmal Flames Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Phantasmal Flames Booster Bundle, English: 6 packs of Phantasmal Flames sealed together, for opening the set… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'ascended-heroes-booster-bundle', 'sku'=>'PK-BB-014', 'name'=>'Pokémon Mega Evolution—Ascended Heroes Booster Bundle', 'set'=>'Ascended Heroes', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,20.19],[4,19.09],[6,18.49],[10,17.69],[24,17.09]], 'desc'=>'Ascended Heroes Booster Bundle, English: 6 packs of Ascended Heroes sealed together, for opening the set without committing to a full box.

6 packs of Ascended Heroes. As a special Mega Evolution set it has no booster box, so bundles and the Elite Trainer Box are how most people open it.

Bundles sell steadily at the counter and as gifts. Inside each one: 6 sealed Ascended Heroes packs.

- 6 packs of Ascended Heroes
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Ascended Heroes Booster Bundle – 6 Sealed Packs', 'seo_desc'=>'Ascended Heroes Booster Bundle, English: 6 packs of Ascended Heroes sealed together, for opening the set… $20.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'paradox-rift-elite-trainer-box-roaring-moon', 'sku'=>'PK-ETB-023', 'name'=>'Pokémon Scarlet & Violet—Paradox Rift Elite Trainer Box — Roaring Moon', 'set'=>'Paradox Rift', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,122.99],[4,116.49],[6,112.99],[10,107.99],[24,104.49]], 'desc'=>'Paradox Rift Elite Trainer Box with Roaring Moon on the box, English, from the Scarlet & Violet era: 9 packs of Paradox Rift and the full player kit, packed in a storage box. Factory sealed.

Released November 2023, Paradox Rift brought Ancient and Future Paradox Pokémon into Scarlet & Violet, fronted by Roaring Moon ex and Iron Valiant ex. Japan saw these cards first, split across Ancient Roar and Future Flash.

The Elite Trainer Box is the all-in-one way into Paradox Rift: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Paradox Rift
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paradox Rift Elite Trainer Box – Roaring Moon (English) – Sealed Pokémon ETB', 'seo_desc'=>'Paradox Rift Elite Trainer Box with Roaring Moon on the box, English, from the Scarlet & Violet era: 9 packs… $122.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'paradox-rift-elite-trainer-box-iron-valiant', 'sku'=>'PK-ETB-024', 'name'=>'Pokémon Scarlet & Violet—Paradox Rift Elite Trainer Box — Iron Valiant', 'set'=>'Paradox Rift', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,121.99],[4,115.49],[6,111.99],[10,106.99],[24,103.49]], 'desc'=>'Paradox Rift Elite Trainer Box with Iron Valiant on the box, English, from the Scarlet & Violet era: 9 packs of Paradox Rift and the full player kit, packed in a storage box. Factory sealed.

Released November 2023, Paradox Rift brought Ancient and Future Paradox Pokémon into Scarlet & Violet, fronted by Roaring Moon ex and Iron Valiant ex. Japan saw these cards first, split across Ancient Roar and Future Flash.

The Elite Trainer Box is the all-in-one way into Paradox Rift: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 9 booster packs of Paradox Rift
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paradox Rift Elite Trainer Box – Iron Valiant (English) – Sealed Pokémon ETB', 'seo_desc'=>'Paradox Rift Elite Trainer Box with Iron Valiant on the box, English, from the Scarlet & Violet era: 9 packs… $121.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'paradox-rift-pokemon-center-elite-trainer-box', 'sku'=>'PK-PCETB-026', 'name'=>'Pokémon Scarlet & Violet—Paradox Rift Pokémon Center Elite Trainer Box', 'set'=>'Paradox Rift', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.3, 'hidden'=>false, 'ladder'=>[[1,179.99],[4,170.49],[6,165.49],[10,157.99],[24,152.49]], 'desc'=>'Paradox Rift Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own exclusive promo, and the familiar sleeves, Energy, dice and storage box. English, factory sealed.

Released November 2023, Paradox Rift brought Ancient and Future Paradox Pokémon into Scarlet & Violet, fronted by Roaring Moon ex and Iron Valiant ex. Japan saw these cards first, split across Ancient Roar and Future Flash.

The Pokémon Center edition is only sold through the official Pokémon Center, so it\'s the ETB collectors chase for each set. The Paradox Rift version has everything from the regular box, plus extra packs and a promo you can\'t get elsewhere: as good to open as it is to keep sealed.

- Booster packs of Paradox Rift: usually 11 in a Pokémon Center ETB, against 9 in the regular one
- A promo card only found in the Pokémon Center edition
- Sleeves, Energy cards, dice, condition markers and a player\'s guide
- Storage box
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paradox Rift Pokémon Center Elite Trainer Box', 'seo_desc'=>'Paradox Rift Elite Trainer Box, Pokémon Center edition: extra booster packs over the regular ETB, its own… $179.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-paradox-rift-booster-display-box', 'sku'=>'PK-BD-016', 'name'=>'Pokémon Paradox Rift Booster Display Box', 'set'=>'Paradox Rift', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,254.49],[4,241.49],[6,233.99],[10,223.49],[24,215.99]], 'desc'=>'Paradox Rift booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Released November 2023, Paradox Rift brought Ancient and Future Paradox Pokémon into Scarlet & Violet, fronted by Roaring Moon ex and Iron Valiant ex. Japan saw these cards first, split across Ancient Roar and Future Flash.

Shops break the display open to sell Paradox Rift packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Paradox Rift, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Paradox Rift Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Paradox Rift booster display, English, Scarlet & Violet era: 36 packs in the factory seal. The cheapest way… $254.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-evolving-skies-elite-trainer-box', 'sku'=>'PK-ETB-025', 'name'=>'Pokémon Sword & Shield—Evolving Skies Elite Trainer Box', 'set'=>'Evolving Skies', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,422.99],[2,401.49],[4,388.99],[6,371.99]], 'desc'=>'Evolving Skies Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Evolving Skies and the full player kit, packed in a storage box. Factory sealed.

No English Sword & Shield set is chased harder than Evolving Skies (August 2021). It gave Eevee\'s evolutions their V and VMAX cards, added Dragon types such as Rayquaza VMAX, and holds alternate arts like Umbreon VMAX, one of the most valuable cards of the modern era.

Evolving Skies ETBs came in more than one box design, so the artwork on yours may differ from the photo.

The Elite Trainer Box is the all-in-one way into Evolving Skies: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Evolving Skies
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Evolving Skies Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Evolving Skies Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Evolving Skies and the… $422.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-lost-origin-elite-trainer-box', 'sku'=>'PK-ETB-026', 'name'=>'Pokémon Sword & Shield—Lost Origin Elite Trainer Box', 'set'=>'Lost Origin', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,175.49],[4,166.49],[6,160.99],[10,153.99],[24,148.99]], 'desc'=>'Lost Origin Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Lost Origin and the full player kit, packed in a storage box. Factory sealed.

Lost Origin (September 2022) centres on Giratina VSTAR and Lost Zone decks, and carries a Trainer Gallery subset of character art. Japan had these cards first, in Lost Abyss.

The Elite Trainer Box is the all-in-one way into Lost Origin: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Lost Origin
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Lost Origin Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Lost Origin Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Lost Origin and the full… $175.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-brilliant-stars-elite-trainer-box', 'sku'=>'PK-ETB-027', 'name'=>'Pokémon Sword & Shield—Brilliant Stars Elite Trainer Box', 'set'=>'Brilliant Stars', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,148.49],[4,140.99],[6,136.49],[10,130.49],[24,125.99]], 'desc'=>'Brilliant Stars Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Brilliant Stars and the full player kit, packed in a storage box. Factory sealed.

Brilliant Stars (February 2022) brought VSTAR Pokémon into the English game, with Charizard VSTAR and Arceus VSTAR up front, and debuted the Trainer Gallery subset. Japan had these cards first, in Star Birth.

The Elite Trainer Box is the all-in-one way into Brilliant Stars: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Brilliant Stars
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Brilliant Stars Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Brilliant Stars Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Brilliant Stars and the… $148.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-silver-tempest-elite-trainer-box', 'sku'=>'PK-ETB-028', 'name'=>'Pokémon Sword & Shield—Silver Tempest Elite Trainer Box', 'set'=>'Silver Tempest', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,141.99],[4,134.49],[6,130.49],[10,124.49],[24,120.49]], 'desc'=>'Silver Tempest Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Silver Tempest and the full player kit, packed in a storage box. Factory sealed.

Lugia VSTAR leads Silver Tempest (November 2022), and its alternate art ranks among the most valuable cards of Sword & Shield. Japan had these cards first, in Paradigm Trigger.

The Elite Trainer Box is the all-in-one way into Silver Tempest: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Silver Tempest
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Silver Tempest Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Silver Tempest Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Silver Tempest and the… $141.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-astral-radiance-elite-trainer-box', 'sku'=>'PK-ETB-029', 'name'=>'Pokémon Sword & Shield—Astral Radiance Elite Trainer Box', 'set'=>'Astral Radiance', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'Astral Radiance Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Astral Radiance and the full player kit, packed in a storage box. Factory sealed.

Astral Radiance (May 2022) carried the Hisui region of Pokémon Legends: Arceus into the card game, with Origin Forme Dialga VSTAR, Origin Forme Palkia VSTAR and the very first Radiant Pokémon.

The Elite Trainer Box is the all-in-one way into Astral Radiance: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Astral Radiance
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Astral Radiance Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Astral Radiance Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Astral Radiance and the… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-fusion-strike-elite-trainer-box', 'sku'=>'PK-ETB-030', 'name'=>'Pokémon Sword & Shield—Fusion Strike Elite Trainer Box', 'set'=>'Fusion Strike', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,161.99],[4,153.49],[6,148.99],[10,142.49],[24,137.49]], 'desc'=>'Fusion Strike Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Fusion Strike and the full player kit, packed in a storage box. Factory sealed.

The biggest English expansion of Sword & Shield, Fusion Strike (November 2021) is led by Mew VMAX and Gengar VMAX and adds the Fusion Strike battle style. Japan had these cards first, in Fusion Arts.

The Elite Trainer Box is the all-in-one way into Fusion Strike: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Fusion Strike
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Fusion Strike Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Fusion Strike Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Fusion Strike and the full… $161.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-chilling-reign-elite-trainer-box', 'sku'=>'PK-ETB-031', 'name'=>'Pokémon Sword & Shield—Chilling Reign Elite Trainer Box', 'set'=>'Chilling Reign', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,170.99],[4,161.99],[6,156.99],[10,149.99],[24,144.99]], 'desc'=>'Chilling Reign Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Chilling Reign and the full player kit, packed in a storage box. Factory sealed.

Chilling Reign (June 2021) brings Ice Rider and Shadow Rider Calyrex VMAX and the Galarian legendary birds, and its alternate arts are still hunted today.

Chilling Reign ETBs came in more than one box design, so the artwork on yours may differ from the photo.

The Elite Trainer Box is the all-in-one way into Chilling Reign: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Chilling Reign
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Chilling Reign Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Chilling Reign Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Chilling Reign and the… $170.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-battle-styles-elite-trainer-box', 'sku'=>'PK-ETB-032', 'name'=>'Pokémon Sword & Shield—Battle Styles Elite Trainer Box', 'set'=>'Battle Styles', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,125.99],[4,119.49],[6,115.49],[10,110.49],[24,106.99]], 'desc'=>'Battle Styles Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Battle Styles and the full player kit, packed in a storage box. Factory sealed.

Battle Styles (March 2021) split Pokémon into Single Strike and Rapid Strike styles, with the two Urshifu VMAX leading each side.

Battle Styles ETBs came in more than one box design, so the artwork on yours may differ from the photo.

The Elite Trainer Box is the all-in-one way into Battle Styles: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 8 booster packs of Battle Styles
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Battle Styles Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Battle Styles Elite Trainer Box, English, from the Sword & Shield era: 8 packs of Battle Styles and the full… $125.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-shining-fates-elite-trainer-box', 'sku'=>'PK-ETB-033', 'name'=>'Pokémon Sword & Shield—Shining Fates Elite Trainer Box', 'set'=>'Shining Fates', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,121.49],[4,114.99],[6,111.49],[10,106.49],[24,102.99]], 'desc'=>'Shining Fates Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Shining Fates and the full player kit, packed in a storage box. Factory sealed.

Shining Fates (February 2021) is a Sword & Shield special set with a Shiny Vault full of shiny Pokémon, Shiny Charizard VMAX among them. Special sets come without booster boxes, so the Elite Trainer Box is the main way in.

The Elite Trainer Box is the all-in-one way into Shining Fates: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 10 booster packs of Shining Fates
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Shining Fates Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Shining Fates Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Shining Fates and the full… $121.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-sword-and-shield-pokemon-go-elite-trainer-box', 'sku'=>'PK-ETB-034', 'name'=>'Pokémon Sword & Shield—Pokémon GO Elite Trainer Box', 'set'=>'Pokémon GO (English)', 'cat'=>'etb', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.95, 'hidden'=>false, 'ladder'=>[[1,85.49],[4,81.19],[6,78.59],[10,75.19],[24,72.59]], 'desc'=>'Pokémon GO Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Pokémon GO and the full player kit, packed in a storage box. Factory sealed.

Pokémon TCG: Pokémon GO (July 2022) is the English special set drawn from the Pokémon GO mobile game, with Radiant Charizard, Mewtwo VSTAR and Mewtwo V-UNION. Special sets come without booster boxes, so the Elite Trainer Box is the main way in.

The Elite Trainer Box is the all-in-one way into Pokémon GO: packs to open, and the sleeves, Energy and dice to turn the pulls into a playable deck. Card shops and web stores move ETBs all year, and they top gift lists every holiday.

- 10 booster packs of Pokémon GO
- 65 sleeves and 45 Energy cards
- Damage-counter dice, coin-flip die, condition markers and a player\'s guide
- Storage box with card dividers
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon GO Elite Trainer Box (English) – Sealed Pokémon ETB', 'seo_desc'=>'Pokémon GO Elite Trainer Box, English, from the Sword & Shield era: 10 packs of Pokémon GO and the full player… $85.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-evolving-skies-booster-display-box', 'sku'=>'PK-BD-017', 'name'=>'Pokémon Evolving Skies Booster Display Box', 'set'=>'Evolving Skies', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,2002.49],[2,1901.99],[4,1841.99],[6,1761.99]], 'desc'=>'Evolving Skies booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

No English Sword & Shield set is chased harder than Evolving Skies (August 2021). It gave Eevee\'s evolutions their V and VMAX cards, added Dragon types such as Rayquaza VMAX, and holds alternate arts like Umbreon VMAX, one of the most valuable cards of the modern era.

Shops break the display open to sell Evolving Skies packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Evolving Skies, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Evolving Skies Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Evolving Skies booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $2,002.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-fusion-strike-booster-display-box', 'sku'=>'PK-BD-018', 'name'=>'Pokémon Fusion Strike Booster Display Box', 'set'=>'Fusion Strike', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,854.99],[2,811.99],[4,786.49],[6,751.99]], 'desc'=>'Fusion Strike booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

The biggest English expansion of Sword & Shield, Fusion Strike (November 2021) is led by Mew VMAX and Gengar VMAX and adds the Fusion Strike battle style. Japan had these cards first, in Fusion Arts.

Shops break the display open to sell Fusion Strike packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Fusion Strike, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Fusion Strike Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Fusion Strike booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $854.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-lost-origin-booster-display-box', 'sku'=>'PK-BD-019', 'name'=>'Pokémon Lost Origin Booster Display Box', 'set'=>'Lost Origin', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,658.49],[2,625.49],[4,605.49],[6,578.99]], 'desc'=>'Lost Origin booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Lost Origin (September 2022) centres on Giratina VSTAR and Lost Zone decks, and carries a Trainer Gallery subset of character art. Japan had these cards first, in Lost Abyss.

Shops break the display open to sell Lost Origin packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Lost Origin, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Lost Origin Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Lost Origin booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per… $658.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-brilliant-stars-booster-display-box', 'sku'=>'PK-BD-020', 'name'=>'Pokémon Brilliant Stars Booster Display Box', 'set'=>'Brilliant Stars', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,504.49],[2,478.99],[4,463.99],[6,443.49]], 'desc'=>'Brilliant Stars booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Brilliant Stars (February 2022) brought VSTAR Pokémon into the English game, with Charizard VSTAR and Arceus VSTAR up front, and debuted the Trainer Gallery subset. Japan had these cards first, in Star Birth.

Shops break the display open to sell Brilliant Stars packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Brilliant Stars, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Brilliant Stars Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Brilliant Stars booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $504.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-silver-tempest-booster-display-box', 'sku'=>'PK-BD-021', 'name'=>'Pokémon Silver Tempest Booster Display Box', 'set'=>'Silver Tempest', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,450.49],[2,427.49],[4,413.99],[6,395.99]], 'desc'=>'Silver Tempest booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Lugia VSTAR leads Silver Tempest (November 2022), and its alternate art ranks among the most valuable cards of Sword & Shield. Japan had these cards first, in Paradigm Trigger.

Shops break the display open to sell Silver Tempest packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Silver Tempest, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Silver Tempest Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Silver Tempest booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $450.49 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-astral-radiance-booster-display-box', 'sku'=>'PK-BD-022', 'name'=>'Pokémon Astral Radiance Booster Display Box', 'set'=>'Astral Radiance', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,377.99],[2,358.99],[4,347.49],[6,332.49]], 'desc'=>'Astral Radiance booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Astral Radiance (May 2022) carried the Hisui region of Pokémon Legends: Arceus into the card game, with Origin Forme Dialga VSTAR, Origin Forme Palkia VSTAR and the very first Radiant Pokémon.

Shops break the display open to sell Astral Radiance packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Astral Radiance, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Astral Radiance Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Astral Radiance booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $377.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-battle-styles-booster-display-box', 'sku'=>'PK-BD-023', 'name'=>'Pokémon Battle Styles Booster Display Box', 'set'=>'Battle Styles', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.75, 'hidden'=>false, 'ladder'=>[[1,242.99],[4,230.49],[6,223.49],[10,213.49],[24,206.49]], 'desc'=>'Battle Styles booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way per pack to open the set, or to sell it pack by pack.

Battle Styles (March 2021) split Pokémon into Single Strike and Rapid Strike styles, with the two Urshifu VMAX leading each side.

Shops break the display open to sell Battle Styles packs one at a time at the counter; collectors open the whole box for their best shot at the set\'s chase cards. Every pack holds 10 cards.

- 36 packs of Battle Styles, 10 cards per pack
- Display box in its factory seal
- English

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Battle Styles Booster Box – English, 36 Sealed Packs', 'seo_desc'=>'Battle Styles booster display, English, Sword & Shield era: 36 packs in the factory seal. The cheapest way… $242.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-shiny-star-v-s4a-booster-box', 'sku'=>'PK-JBB-026', 'name'=>'Pokémon Japanese Shiny Star V (S4a) Booster Box', 'set'=>'Shiny Star V', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,123.99],[4,117.49],[6,113.99],[10,108.99],[24,104.99]], 'desc'=>'Japanese Shiny Star V (S4a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10 cards in each.

Shiny Star V (S4a, 2020) is Japan\'s high-class set of shiny Pokémon, with Shiny Charizard VMAX at its peak. English players met these cards in Shining Fates.

We buy Japanese Shiny Star V inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Shiny Star V booster box (S4a)
- 10 packs, 10 cards per pack (a high-class set)
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Shiny Star V S4a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Shiny Star V (S4a) booster box, shipped from Japan in its original shrink wrap: 10 packs, 10 cards… $123.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-vmax-climax-s8b-booster-box', 'sku'=>'PK-JBB-027', 'name'=>'Pokémon Japanese VMAX Climax (S8b) Booster Box', 'set'=>'VMAX Climax', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,189.49],[4,179.99],[6,173.99],[10,166.49],[24,160.99]], 'desc'=>'Japanese VMAX Climax (S8b) booster box, shipped from Japan in its original shrink wrap: 10 packs, 11 cards in each.

VMAX Climax (S8b, 2021) is the Japanese high-class set built to celebrate Pokémon VMAX, with Character Rares that show Pokémon beside their Trainers. A box holds 10 packs of 11 cards.

We buy Japanese VMAX Climax inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese VMAX Climax booster box (S8b)
- 10 packs, 11 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese VMAX Climax S8b Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese VMAX Climax (S8b) booster box, shipped from Japan in its original shrink wrap: 10 packs, 11 cards in… $189.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-star-birth-s9-booster-box', 'sku'=>'PK-JBB-028', 'name'=>'Pokémon Japanese Star Birth (S9) Booster Box', 'set'=>'Star Birth', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,118.49],[4,112.49],[6,108.99],[10,103.99],[24,100.49]], 'desc'=>'Japanese Star Birth (S9) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Star Birth (S9, 2022) brought Pokémon VSTAR to Japan, with Charizard VSTAR and Arceus VSTAR in the lead. English players met these cards in Brilliant Stars.

We buy Japanese Star Birth inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Star Birth booster box (S9)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Star Birth S9 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Star Birth (S9) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $118.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-battle-region-s9a-booster-box', 'sku'=>'PK-JBB-029', 'name'=>'Pokémon Japanese Battle Region (S9a) Booster Box', 'set'=>'Battle Region', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,71.99],[4,68.39],[6,66.19],[10,63.29],[24,61.19]], 'desc'=>'Japanese Battle Region (S9a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Battle Region (S9a, 2022) is a Japanese Sword & Shield expansion; its cards came to English in Astral Radiance.

We buy Japanese Battle Region inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Battle Region booster box (S9a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Battle Region S9a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Battle Region (S9a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $71.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-dark-phantasma-s10a-booster-box', 'sku'=>'PK-JBB-030', 'name'=>'Pokémon Japanese Dark Phantasma (S10a) Booster Box', 'set'=>'Dark Phantasma', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,134.99],[4,127.99],[6,123.99],[10,118.49],[24,114.49]], 'desc'=>'Japanese Dark Phantasma (S10a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Dark Phantasma (S10a, 2022) is a Japanese Sword & Shield expansion; its cards came to English in Lost Origin.

We buy Japanese Dark Phantasma inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Dark Phantasma booster box (S10a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Dark Phantasma S10a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Dark Phantasma (S10a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards… $134.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-incandescent-arcana-s11a-booster-box', 'sku'=>'PK-JBB-031', 'name'=>'Pokémon Japanese Incandescent Arcana (S11a) Booster Box', 'set'=>'Incandescent Arcana', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,65.69],[4,62.39],[6,60.39],[10,57.79],[24,55.79]], 'desc'=>'Japanese Incandescent Arcana (S11a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Incandescent Arcana (S11a, 2022) is a Japanese Sword & Shield expansion; its cards came to English in Silver Tempest.

We buy Japanese Incandescent Arcana inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Incandescent Arcana booster box (S11a)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Incandescent Arcana S11a Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Incandescent Arcana (S11a) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5… $65.69 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-paradigm-trigger-s12-booster-box', 'sku'=>'PK-JBB-032', 'name'=>'Pokémon Japanese Paradigm Trigger (S12) Booster Box', 'set'=>'Paradigm Trigger', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,121.49],[4,114.99],[6,111.49],[10,106.49],[24,102.99]], 'desc'=>'Japanese Paradigm Trigger (S12) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Paradigm Trigger (S12, 2022) is the Japanese Sword & Shield set fronted by Lugia VSTAR; its cards came to English in Silver Tempest.

We buy Japanese Paradigm Trigger inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Paradigm Trigger booster box (S12)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Paradigm Trigger S12 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Paradigm Trigger (S12) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5… $121.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-fusion-arts-s8-booster-box', 'sku'=>'PK-JBB-033', 'name'=>'Pokémon Japanese Fusion Arts (S8) Booster Box', 'set'=>'Fusion Arts', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,242.99],[4,230.49],[6,223.49],[10,213.49],[24,206.49]], 'desc'=>'Japanese Fusion Arts (S8) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Fusion Arts (S8, 2021) is the Japanese Sword & Shield set fronted by Mew VMAX and the Fusion Strike battle style; its cards came to English in Fusion Strike.

We buy Japanese Fusion Arts inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Fusion Arts booster box (S8)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Fusion Arts S8 Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Fusion Arts (S8) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in… $242.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-blue-sky-stream-s7r-booster-box', 'sku'=>'PK-JBB-034', 'name'=>'Pokémon Japanese Blue Sky Stream (S7R) Booster Box', 'set'=>'Blue Sky Stream', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,1464.99],[2,1391.49],[4,1347.49],[6,1288.99]], 'desc'=>'Japanese Blue Sky Stream (S7R) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5 cards in each.

Blue Sky Stream (S7R, 2021) gathers Dragon-type Pokémon behind Rayquaza VMAX. Its alternate arts later came to English in Evolving Skies, and sealed boxes are among the most valuable Japanese boxes of the period.

We buy Japanese Blue Sky Stream inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Blue Sky Stream booster box (S7R)
- 30 packs, 5 cards per pack
- Japanese, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Blue Sky Stream S7R Booster Box – Sealed Pokémon TCG', 'seo_desc'=>'Japanese Blue Sky Stream (S7R) booster box, shipped from Japan in its original shrink wrap: 30 packs, 5… $1,464.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'pokemon-japanese-mega-x-mega-parade-m7a-booster-box', 'sku'=>'PK-JBB-035', 'name'=>'Pokémon Japanese MEGA x MEGA Parade (M7a) Booster Box', 'set'=>'MEGA x MEGA Parade', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 19, 2027 (reported, not yet confirmed)', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,80.99],[4,76.89],[6,74.49],[10,71.19],[24,68.79]], 'desc'=>'Japanese MEGA x MEGA Parade (M7a) booster box, shipped from Japan in its original shrink wrap: 10-card packs, with the pack count per box still to be announced.

MEGA x MEGA Parade (M7a) is the coming Japanese high-class set of the Mega Evolution series. Reports point to February 19, 2027, at ¥550 for a 10-card pack; Pokémon hasn\'t yet confirmed the date or what each box holds.

We buy Japanese MEGA x MEGA Parade inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese MEGA x MEGA Parade booster box (M7a)
- 10 cards per pack; packs per box to be confirmed
- Japanese, in the factory seal

Preorder: releases February 19, 2027, reported, not yet confirmed. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese MEGA x MEGA Parade M7a Booster Box – Pokémon TCG Preorder', 'seo_desc'=>'Japanese MEGA x MEGA Parade (M7a) booster box, shipped from Japan in its original shrink wrap: 10-card packs… $80.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'one-piece-op-20-booster-box', 'sku'=>'PK-OPB-020', 'name'=>'One Piece OP-20 — Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May–June 2027 (set name and date not yet confirmed by Bandai)', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,89.79],[4,85.29],[6,82.59],[10,78.99],[24,76.29]], 'desc'=>'One Piece Card Game OP-20 booster box, English, factory sealed: 24 packs of 12 cards.

OP-20 is the next main English One Piece Card Game booster set after OP-19. Retailers are expecting it in May or June 2027, though Bandai hasn\'t confirmed a name or date. Main One Piece boxes hold 24 packs of 12 cards.

Bandai\'s OP-20 is an English One Piece Card Game booster set. Buying the sealed box is the cheapest way per pack to open it and hunt its Leaders and alternate arts.

- 24 packs of OP-20, 12 cards per pack
- English, in the factory seal

Preorder: releases May–June 2027, set name and date not yet confirmed by Bandai. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece OP-20 Booster Box (Preorder)', 'seo_desc'=>'One Piece Card Game OP-20 booster box, English, factory sealed: 24 packs of 12 cards. $89.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'one-piece-prb-03-premium-booster-box', 'sku'=>'PK-OPX-009', 'name'=>'One Piece PRB-03 — Premium Booster Box', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'to be announced', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,152.99],[4,144.99],[6,140.49],[10,134.49],[24,129.99]], 'desc'=>'One Piece Card Game PRB-03 Premium Booster Box, English, factory sealed: a Bandai special release packed with alternate arts and reprints.

PRB-03 is the third One Piece Card Game Premium Booster, following The Best (PRB-01) and The Best Vol. 2 (PRB-02). Premium boosters bring back popular cards with new foil and alternate-art finishes. No English release date has been announced yet.

PRB-03 is a One Piece Card Game premium release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- PRB-03 booster box (pack count printed on the box)
- English, in the factory seal

Preorder: releases to be announced. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece PRB-03 Premium Booster Box (Preorder)', 'seo_desc'=>'One Piece Card Game PRB-03 Premium Booster Box, English, factory sealed: a Bandai special release packed with… $152.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12'],
  ['id'=>'one-piece-dp-13-double-pack-set-vol-13', 'sku'=>'PK-OPDP-001', 'name'=>'One Piece DP-13 — Double Pack Set Vol. 13', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.08, 'hidden'=>false, 'ladder'=>[[1,8.99],[10,8.49],[36,8.19],[100,7.89]], 'desc'=>'One Piece Card Game Double Pack Set Vol. 13 (DP-13), English: two sealed OP-18 packs and a DON!! card in a case-style pack.

DP-13 contains 2 sealed OP-18 The Dominance of God packs and 1 DON!! card (one of two designs), and the packaging works as a card case. English; released November 20, 2026; US retail $11.99.

Double Pack Sets are a cheap way into the newest One Piece set, and they move well from a peg.

- 2 packs of OP-18 The Dominance of God
- 1 DON!! card (one of two designs)
- Packaging that works as a card case
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Double Pack Set Vol. 13 DP-13 (English)', 'seo_desc'=>'One Piece Card Game Double Pack Set Vol. 13 (DP-13), English: two sealed OP-18 packs and a DON!! card in a… $8.99 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-gc-2026-heroines-gift-collection', 'sku'=>'PK-OPGC-001', 'name'=>'One Piece GC-2026 — Heroines Gift Collection', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,33.69],[4,31.99],[6,30.99],[10,29.59],[24,28.59]], 'desc'=>'One Piece Card Game Heroines Gift Collection (GC-2026), English: two EB-05 packs, 10 promo cards and 70 sleeves.

GC-2026 contains 2 sealed EB-05 One Piece Heroines Edition Vol. 2 packs, all ten promo card designs (one of each) and 70 sleeves. English; released November 20, 2026; US retail $44.99.

Made for fans of One Piece\'s heroines, and collectors want it for the full run of ten promos.

- 2 packs of EB-05 One Piece Heroines Edition Vol. 2
- 10 promo cards, one of each design
- 70 sleeves
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Heroines Gift Collection GC-2026 (English)', 'seo_desc'=>'One Piece Card Game Heroines Gift Collection (GC-2026), English: two EB-05 packs, 10 promo cards and 70… $33.69 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-illustration-box-vol-9', 'sku'=>'PK-OPIB-001', 'name'=>'One Piece Illustration Box Vol. 9', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,17.19],[4,16.29],[6,15.79],[10,15.09],[24,14.59]], 'desc'=>'One Piece Card Game Illustration Box Vol. 9, English: 4 booster packs (2 of OP-17, 2 of OP-18) and 2 promo cards.

Vol. 9 contains 2 sealed OP-17 packs, 2 sealed OP-18 packs and 2 promo cards. English; released December 4, 2026 (December 11 in the US); US retail $22.99.

Each Illustration Box teams packs from recent sets with promo cards, and collectors snap them up for the promos.

- 2 packs of OP-17 and 2 packs of OP-18
- 2 promo cards
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Card Game Illustration Box Vol. 9 (English)', 'seo_desc'=>'One Piece Card Game Illustration Box Vol. 9, English: 4 booster packs (2 of OP-17, 2 of OP-18) and 2 promo… $17.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-illustration-box-vol-10', 'sku'=>'PK-OPIB-002', 'name'=>'One Piece Illustration Box Vol. 10', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'new', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1,17.19],[4,16.29],[6,15.79],[10,15.09],[24,14.59]], 'desc'=>'One Piece Card Game Illustration Box Vol. 10, English: 4 booster packs (2 of OP-17, 2 of OP-18) and 2 promo cards.

Vol. 10 contains 2 sealed OP-17 packs, 2 sealed OP-18 packs and 2 promo cards featuring Shanks and Benn Beckman. English; released December 4, 2026 (December 11 in the US); US retail $22.99.

Each Illustration Box teams packs from recent sets with promo cards, and collectors snap them up for the promos.

- 2 packs of OP-17 and 2 packs of OP-18
- 2 promo cards
- English, in the factory seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Card Game Illustration Box Vol. 10 (English)', 'seo_desc'=>'One Piece Card Game Illustration Box Vol. 10, English: 4 booster packs (2 of OP-17, 2 of OP-18) and 2 promo… $17.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-st-37-the-desert-princess-and-the-pirates-starter-deck-japanese', 'sku'=>'PK-OPS-008', 'name'=>'One Piece ST-37 — The Desert Princess and the Pirates Starter Deck (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 19, 2026', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,9.69],[10,9.19],[36,8.89],[100,8.49]], 'desc'=>'One Piece Card Game ST-37 The Desert Princess and the Pirates Starter Deck, Japanese: a 51-card deck with its Leader, ready to play.

ST-37 is a red and blue Japanese starter deck led by Nefeltari Vivi, out in Japan on December 19, 2026 at ¥1,430. The English version is sold as its own product.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events. The Japanese versions add a bonus booster pack and a play sheet.

- 51-card deck with its Leader, ready to play (17 different cards)
- 10 DON!! cards
- 1 bonus booster pack and 1 play sheet
- Japanese, in the factory seal

Preorder: releases December 19, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece ST-37 Desert Princess Starter Deck (Preorder)', 'seo_desc'=>'Preorder for December 19, 2026: One Piece Card Game ST-37 The Desert Princess and the Pirates Starter Deck… $9.69 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-st-38-baroque-works-starter-deck-japanese', 'sku'=>'PK-OPS-009', 'name'=>'One Piece ST-38 — Baroque Works Starter Deck (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'December 19, 2026', 'weight'=>0.18, 'hidden'=>false, 'ladder'=>[[1,9.69],[10,9.19],[36,8.89],[100,8.49]], 'desc'=>'One Piece Card Game ST-38 Baroque Works Starter Deck, Japanese: a 51-card deck with its Leader, ready to play.

ST-38 is a blue and black Japanese starter deck built on Baroque Works, out in Japan on December 19, 2026 at ¥1,430. The English version is sold as its own product.

New One Piece players start with a starter deck, which keeps them moving for any shop that runs events. The Japanese versions add a bonus booster pack and a play sheet.

- 51-card deck with its Leader, ready to play (17 different cards)
- 10 DON!! cards
- 1 bonus booster pack and 1 play sheet
- Japanese, in the factory seal

Preorder: releases December 19, 2026. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece ST-38 Baroque Works Starter Deck (Preorder)', 'seo_desc'=>'Preorder for December 19, 2026: One Piece Card Game ST-38 Baroque Works Starter Deck, Japanese: a 51-card deck… $9.69 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-premium-card-collection-6-assort-vol-2-japanese', 'sku'=>'PK-OPCC-001', 'name'=>'One Piece Premium Card Collection — 6 Assort Vol. 2 (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'early 2027 (Premium Bandai preorders January 8–17, 2027)', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,21.59],[4,20.49],[6,19.79],[10,18.99],[24,18.29]], 'desc'=>'One Piece Card Game Premium Card Collection -6 assort vol.2-, Japanese: six special-art cards and a booklet, shipped from Japan.

It contains all six special-art designs, one of each, featuring characters such as Luffy, Sanji, Shirahoshi and Queen, plus a card booklet. Made for Bandai Card Games Fest 26-27, it sells in Japan through Premium Bandai at ¥1,650.

This is a fixed set, not a random booster, so all six designs come in every pack. Premium Bandai items are hard to get outside Japan; we buy them there and send them to you sealed.

- 6 special-art cards, all six designs
- 1 card booklet
- Japanese, in the factory seal

Preorder: releases early 2027, Premium Bandai preorders January 8–17, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Premium Card Collection 6 Assort Vol. 2, Japanese Preorder', 'seo_desc'=>'One Piece Card Game Premium Card Collection -6 assort vol.2-, Japanese: six special-art cards and a booklet… $21.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-playmat-and-card-set-luffy-and-bonney-japanese', 'sku'=>'PK-OPPM-001', 'name'=>'One Piece Playmat & Card Set — Luffy & Bonney (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'early 2027 (Premium Bandai preorders January 8–17, 2027)', 'weight'=>0.5, 'hidden'=>false, 'ladder'=>[[1,62.09],[4,58.89],[6,57.09],[10,54.59],[24,52.69]], 'desc'=>'One Piece Card Game Playmat & Card Set -Luffy & Bonney-, Japanese: an official playmat plus a card, shipped from Japan.

Inside: an official playmat printed with Luffy and Bonney, and 1 card. It\'s a Bandai Card Games Fest 26-27 item; Japanese advance sales on Premium Bandai run from January 8 to 17, 2027, at ¥4,730.

Official One Piece Card Game playmats are built for tournament use, and fans collect them for the art. We buy this Premium Bandai set in Japan and send it to you sealed.

- Official playmat with Luffy and Bonney art
- 1 card
- Japanese, in the factory seal

Preorder: releases early 2027, Premium Bandai preorders January 8–17, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Luffy & Bonney Playmat & Card Set (Japanese) (Preorder)', 'seo_desc'=>'One Piece Card Game Playmat & Card Set -Luffy & Bonney-, Japanese: an official playmat plus a card, shipped… $62.09 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-valentines-box-2027', 'sku'=>'PK-VAL-001', 'name'=>'Pokémon Valentine\'s Box (2027)', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 15, 2027', 'weight'=>0.4, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'Pokémon TCG Valentine\'s Box 2027, English: 20 Collect & Share packs of 3 cards, sticker sheets and a mailbox for trading cards.

Inside the 2027 box: 20 Collect & Share packs of 3 cards, To/From sticker sheets, 3 further sticker sheets and a mailbox for swapping cards. English; releases January 15, 2027; US retail $14.99. Six boxes come to a display.

Valentine\'s boxes sell fast every season, and they make sharing Pokémon cards easy.

- 20 Collect & Share packs, 3 cards in each
- To/From sticker sheets plus 3 sticker sheets
- Mailbox
- English, in the factory seal

Preorder: releases January 15, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon TCG Valentine\'s Box 2027 – 20 Packs (Preorder)', 'seo_desc'=>'Preorder for January 15, 2027: Pokémon TCG Valentine\'s Box 2027, English: 20 Collect & Share packs of 3… $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-wonderful-waters-mini-tin', 'sku'=>'PK-MT-003', 'name'=>'Pokémon Wonderful Waters Mini Tin', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 29, 2027 (UK; US March 6, 2027)', 'weight'=>0.12, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Wonderful Waters Mini Tin: booster packs and an art card in a collectible mini tin. English, factory sealed.

Inside each Wonderful Waters mini tin: 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card. The tin comes in five designs, and the five art cards fit together into one water scene. English; releases January 29, 2027 in the UK and March 6, 2027 in the US; US retail $9.99, UK £12.99. Designs are assorted.

Tins sell in every season: they stack neatly, gift well and work out cheap per pack.

- Booster packs and an art card
- Collectible mini tin
- English

Preorder: releases January 29, 2027, UK; US March 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Wonderful Waters Mini Tin – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for January 29, 2027: Wonderful Waters Mini Tin: booster packs and an art card in a collectible mini… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-wonderful-waters-mini-tin-display-10-tins', 'sku'=>'PK-MTD-001', 'name'=>'Pokémon Wonderful Waters Mini Tin Display — 10 Tins', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 29, 2027 (UK)', 'weight'=>1.4, 'hidden'=>false, 'ladder'=>[[1,68.69],[2,66.59],[4,64.49],[6,62.49]], 'desc'=>'Sealed display of 10 English Pokémon TCG Wonderful Waters mini tins: 20 booster packs in all, with art cards and stickers.

Ten Wonderful Waters mini tins in a sealed counter display, mixed across the five designs as the distributor packs them. Each tin holds 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card, and the five art cards make one picture together. English; releases January 29, 2027 in the UK.

Shops stock mini tins at the counter by the display, and it\'s the cheapest way to buy them per tin.

- 10 Wonderful Waters mini tins, distributor\'s mix of designs
- Per tin: 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card
- English, in the factory seal

Preorder: releases January 29, 2027, UK. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon Wonderful Waters Mini Tin Display – 10 Tins (Preorder)', 'seo_desc'=>'Preorder for January 29, 2027: Sealed display of 10 English Pokémon TCG Wonderful Waters mini tins: 20 booster… $68.69 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12b', 'pack'=>[10,'mini tin']],
  ['id'=>'one-piece-eb-06-east-blue-extra-booster-box-japanese', 'sku'=>'PK-OPX-010', 'name'=>'One Piece EB-06 — East Blue Extra Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'January 30, 2027', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,56.69],[4,53.79],[6,52.09],[10,49.79],[24,48.09]], 'desc'=>'One Piece Card Game EB-06 East Blue Extra Booster Box, Japanese, shipped factory sealed from Japan: a Bandai special release packed with alternate arts and reprints.

EB-06 East Blue is a Japanese One Piece Card Game extra booster, out in Japan on January 30, 2027: 24 packs of 6 cards at ¥240 per pack. The English version is sold as its own product.

EB-06 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- EB-06 booster box: 24 packs of 6 cards
- Japanese, in the factory seal

Preorder: releases January 30, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece EB-06 East Blue Extra Booster Box (Preorder)', 'seo_desc'=>'Preorder for January 30, 2027: One Piece Card Game EB-06 East Blue Extra Booster Box, Japanese, shipped… $56.69 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-sleeved-booster-pack', 'sku'=>'PK-SBP-002', 'name'=>'Pokémon Mega Evolution—Flowing Fists Sleeved Booster Pack', 'set'=>'Flowing Fists', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.04, 'hidden'=>false, 'ladder'=>[[1,3.29],[10,3.09],[36,2.99],[100,2.89]], 'desc'=>'A single English pack of Flowing Fists, factory sealed inside an illustrated protective sleeve.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

US retail: $4.49 per pack.

Sleeved packs are the card shop\'s classic counter item. Each sleeve holds one sealed 10-card pack of Flowing Fists.

- 1 pack of Flowing Fists in an illustrated sleeve
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Sleeved Booster Pack – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for February 6, 2027: A single English pack of Flowing Fists, factory sealed inside an illustrated… $3.29 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-18-pack-half-booster-display', 'sku'=>'PK-HBD-001', 'name'=>'Pokémon Mega Evolution—Flowing Fists 18-Pack Half Booster Display', 'set'=>'Flowing Fists', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,60.59],[4,57.49],[6,55.69],[10,53.29],[24,51.49]], 'desc'=>'Flowing Fists 18-pack half booster display, English, factory sealed: 18 packs of Flowing Fists made for the counter.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

Half the size of the 36-pack booster box, with the same Flowing Fists packs inside. US retail value: $80.82 (18 × $4.49).

Smaller than a full box: a lighter way to sell Flowing Fists by the pack, or to open the set without committing to 36.

- 18 packs of Flowing Fists, 10 cards per pack
- Counter display box
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Half Booster Display – 18 Packs, Pokémon TCG (Preorder)', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists 18-pack half booster display, English, factory sealed: 18 packs… $60.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-single-pack-blister-tynamo', 'sku'=>'PK-BL1-001', 'name'=>'Pokémon Mega Evolution—Flowing Fists Single-Pack Blister — Tynamo', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.05, 'hidden'=>false, 'ladder'=>[[1,3.69],[10,3.49],[36,3.39],[100,3.19]], 'desc'=>'Flowing Fists Single-Pack Blister with Tynamo, English: one sealed Flowing Fists pack and a Tynamo promo.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

Single-pack blisters are the impulse buy that sits by the till.

- 1 pack of Flowing Fists
- Tynamo promo
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Single-Pack Blister Tynamo – Pokémon Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Single-Pack Blister with Tynamo, English: one sealed Flowing… $3.69 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-3-pack-blister-wimpod', 'sku'=>'PK-BL3-002', 'name'=>'Pokémon Mega Evolution—Flowing Fists 3-Pack Blister — Wimpod', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.15, 'hidden'=>false, 'ladder'=>[[1,11.19],[10,10.59],[36,10.29],[100,9.79]], 'desc'=>'Flowing Fists 3-Pack Blister with Wimpod, English: three Flowing Fists packs, a foil Wimpod promo and a coin, factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

US retail: $14.99.

A 3-pack blister hangs well on a peg and lets buyers open a few packs for little outlay.

- 3 packs of Flowing Fists
- 1 foil Wimpod promo
- 1 coin
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists 3-Pack Blister Wimpod – Pokémon Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists 3-Pack Blister with Wimpod, English: three Flowing Fists packs… $11.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-premium-checklane-blister-bastiodon', 'sku'=>'PK-PCLB-005', 'name'=>'Pokémon Mega Evolution—Flowing Fists Premium Checklane Blister — Bastiodon', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Flowing Fists Premium Checklane Blister, Bastiodon: a Flowing Fists pack, Shieldon, Bastiodon and Antique Armor Fossil promos, and an Eevee coin. English, factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

Flowing Fists has two Premium Checklane Blisters; this is the Bastiodon one. It does well on the peg, and promo collectors buy both.

- 1 pack of Flowing Fists
- Shieldon, Bastiodon and Antique Armor Fossil promos
- Eevee coin
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Premium Checklane Blister Bastiodon – Pokémon Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Premium Checklane Blister, Bastiodon: a Flowing Fists pack… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-premium-checklane-blister-primarina', 'sku'=>'PK-PCLB-006', 'name'=>'Pokémon Mega Evolution—Flowing Fists Premium Checklane Blister — Primarina', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.1, 'hidden'=>false, 'ladder'=>[[1,7.49],[10,7.09],[36,6.89],[100,6.59]], 'desc'=>'Flowing Fists Premium Checklane Blister, Primarina: a Flowing Fists pack, Popplio, Brionne and Primarina promos, and an Eevee coin. English, factory sealed.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

Flowing Fists has two Premium Checklane Blisters; this is the Primarina one. It does well on the peg, and promo collectors buy both.

- 1 pack of Flowing Fists
- Popplio, Brionne and Primarina promos
- Eevee coin
- English

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Premium Checklane Blister Primarina – Pokémon Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Premium Checklane Blister, Primarina: a Flowing Fists pack… $7.49 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-checklane-blister-charcadet-and-armarouge', 'sku'=>'PK-CLB2-001', 'name'=>'Pokémon Mega Evolution—Flowing Fists Checklane Blister — Charcadet & Armarouge', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.07, 'hidden'=>false, 'ladder'=>[[1,5.19],[10,4.89],[36,4.69],[100,4.49]], 'desc'=>'Flowing Fists Checklane Blister, Charcadet & Armarouge, English: one sealed Flowing Fists pack, Charcadet and Armarouge promos, and an Eevee coin.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

In the United States, this blister is a Target release.

Made for the peg, with two promo cards; collectors hunt it down with the other Flowing Fists blisters.

- 1 pack of Flowing Fists
- Charcadet and Armarouge promos
- Eevee coin
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Checklane Blister: Charcadet & Armarouge Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Checklane Blister, Charcadet & Armarouge, English: one sealed… $5.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'flowing-fists-checklane-blister-type-null-and-silvally', 'sku'=>'PK-CLB2-002', 'name'=>'Pokémon Mega Evolution—Flowing Fists Checklane Blister — Type: Null & Silvally', 'set'=>'Flowing Fists', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 6, 2027', 'weight'=>0.07, 'hidden'=>false, 'ladder'=>[[1,5.19],[10,4.89],[36,4.69],[100,4.49]], 'desc'=>'Flowing Fists Checklane Blister, Type: Null & Silvally, English: one sealed Flowing Fists pack, Type: Null and Silvally promos, and an Eevee coin.

Flowing Fists (ME07) is the Mega Evolution series\' seventh main English expansion: prereleases start January 23, 2027, and the set itself lands on February 6, 2027.

In the United States, this blister is a Target release.

Made for the peg, with two promo cards; collectors hunt it down with the other Flowing Fists blisters.

- 1 pack of Flowing Fists
- Type: Null and Silvally promos
- Eevee coin
- English, in the factory seal

Preorder: releases February 6, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Flowing Fists Checklane Blister: Type: Null & Silvally Preorder', 'seo_desc'=>'Preorder for February 6, 2027: Flowing Fists Checklane Blister, Type: Null & Silvally, English: one sealed… $5.19 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-op-19-come-in-world-booster-box-japanese', 'sku'=>'PK-OPB-021', 'name'=>'One Piece OP-19 — Come In, World Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 27, 2027', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1,55.79],[4,52.99],[6,51.29],[10,49.09],[24,47.39]], 'desc'=>'One Piece Card Game OP-19 Come In, World booster box, Japanese, shipped factory sealed from Japan: 24 packs of 6 cards.

Come In, World is the nineteenth main Japanese One Piece booster set, out in Japan on February 27, 2027: 24 packs of 6 cards at ¥240 per pack. The English version is sold as its own product.

Buying the sealed box is the cheapest way per pack to open OP-19 and hunt its Leaders and alternate arts. We buy Japanese boxes inside Japan and send them straight to you in the factory\'s own seal.

- 24 packs of OP-19, 6 cards per pack
- Japanese, in the factory seal

Preorder: releases February 27, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-19 Come In, World Booster Box (Preorder)', 'seo_desc'=>'Preorder for February 27, 2027: One Piece Card Game OP-19 Come In, World booster box, Japanese, shipped… $55.79 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-4th-anniversary-set-japanese', 'sku'=>'PK-OPAS-001', 'name'=>'One Piece 4th Anniversary Set (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'February 2027 (first batch; second batch May 2027)', 'weight'=>1.2, 'hidden'=>false, 'ladder'=>[[1,557.99],[2,529.99],[4,512.99],[6,490.99]], 'desc'=>'One Piece Card Game 4th Anniversary Set, Japanese: 9 promo cards, 70 sleeves, a playmat and a card case. A limited Premium Bandai release.

The set includes 9 promo cards (special Shanks and Nami cards among them), 70 sleeves, a playmat and a card case. Japan sold it through a Premium Bandai lottery at ¥18,700, so supply is tight. Batch one ships in February 2027, batch two in May 2027.

One Piece anniversary sets are some of the most collected products in the game, and in Japan this one was only available by lottery. We buy it there and send it to you sealed.

- 9 promo cards, special Shanks and Nami cards among them
- 70 sleeves
- 1 playmat
- 1 card case
- Japanese, in the factory seal

Preorder: releases February 2027, first batch; second batch May 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'One Piece Card Game 4th Anniversary Set (Japanese) (Preorder)', 'seo_desc'=>'Preorder for February 2027: One Piece Card Game 4th Anniversary Set, Japanese: 9 promo cards, 70 sleeves, a… $557.99 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-mega-attack-special-set', 'sku'=>'PK-JSP-001', 'name'=>'Pokémon Japanese MEGA Attack Special Set', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'March 19, 2027', 'weight'=>0.5, 'hidden'=>false, 'ladder'=>[[1,30.59],[4,28.99],[6,28.09],[10,26.89],[24,25.99]], 'desc'=>'Japanese Pokémon TCG MEGA Attack Special Set: booster packs and promo cards from the Mega Evolution era. Japanese, factory sealed.

A Japanese Mega Evolution special set of booster packs and promos, out in Japan on March 19, 2027 at ¥3,960. The complete contents haven\'t been announced yet.

A special set sold only in Japan, and a favourite with collectors of Japanese product. We buy it there and send it to you sealed.

- Japanese booster packs
- Promo cards
- Japanese, in the factory seal (full contents still to be announced)

Preorder: releases March 19, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese MEGA Attack Special Set – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for March 19, 2027: Japanese Pokémon TCG MEGA Attack Special Set: booster packs and promo cards from… $30.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-peb-01-the-drawing-of-your-dreams-premium-extra-booster-box-japanese', 'sku'=>'PK-OPX-011', 'name'=>'One Piece PEB-01 — The Drawing of Your Dreams Premium Extra Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'April 24, 2027', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1,178.99],[4,169.99],[6,164.49],[10,157.49],[24,151.99]], 'desc'=>'One Piece Card Game PEB-01 The Drawing of Your Dreams Premium Extra Booster Box, Japanese, shipped factory sealed from Japan: a Bandai special release packed with alternate arts and reprints.

The Drawing of Your Dreams (PEB-01) is the first One Piece Card Game Premium Extra Booster: every card is foil, in 8-card packs at ¥440 each. It\'s out in Japan on April 24, 2027, with the pack count per box not yet confirmed. The English version is sold as its own product.

PEB-01 is a One Piece Card Game special release. Its alternate arts and reprints draw collectors, and it\'s a regular on breaking streams.

- PEB-01 booster box (pack count printed on the box)
- Japanese, in the factory seal

Preorder: releases April 24, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece PEB-01 Premium Extra Booster Box (Preorder)', 'seo_desc'=>'Preorder for April 24, 2027: One Piece Card Game PEB-01 The Drawing of Your Dreams Premium Extra Booster Box… $178.99 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-magma-heartbeat-booster-box', 'sku'=>'PK-JBB-036', 'name'=>'Pokémon Japanese Magma Heartbeat Booster Box', 'set'=>'Magma Heartbeat', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,49.49],[4,46.99],[6,45.49],[10,43.49],[24,41.99]], 'desc'=>'Japanese Magma Heartbeat booster box, shipped from Japan in its original shrink wrap: 5-card packs, with the pack count per box still to be announced.

Magma Heartbeat (ex★ 拡張パック「マグマの鼓動」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, together with Lightning Impact and Aurora Ripples. A 5-card pack costs ¥230 under Japan\'s new pricing for May 2027 releases. Box size isn\'t confirmed yet; Japanese expansion boxes normally hold 30 packs.

We buy Japanese Magma Heartbeat inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Magma Heartbeat booster box
- 5 cards per pack; packs per box to be confirmed
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Magma Heartbeat Booster Box – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese Magma Heartbeat booster box, shipped from Japan in its original shrink… $49.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-lightning-impact-booster-box', 'sku'=>'PK-JBB-037', 'name'=>'Pokémon Japanese Lightning Impact Booster Box', 'set'=>'Lightning Impact', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,49.49],[4,46.99],[6,45.49],[10,43.49],[24,41.99]], 'desc'=>'Japanese Lightning Impact booster box, shipped from Japan in its original shrink wrap: 5-card packs, with the pack count per box still to be announced.

Lightning Impact (ex★ 拡張パック「イナズマの衝撃」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, together with Magma Heartbeat and Aurora Ripples. A 5-card pack costs ¥230 under Japan\'s new pricing for May 2027 releases. Box size isn\'t confirmed yet; Japanese expansion boxes normally hold 30 packs.

We buy Japanese Lightning Impact inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Lightning Impact booster box
- 5 cards per pack; packs per box to be confirmed
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Lightning Impact Booster Box – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese Lightning Impact booster box, shipped from Japan in its original shrink… $49.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-aurora-ripples-booster-box', 'sku'=>'PK-JBB-038', 'name'=>'Pokémon Japanese Aurora Ripples Booster Box', 'set'=>'Aurora Ripples', 'cat'=>'boxes', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.45, 'hidden'=>false, 'ladder'=>[[1,49.49],[4,46.99],[6,45.49],[10,43.49],[24,41.99]], 'desc'=>'Japanese Aurora Ripples booster box, shipped from Japan in its original shrink wrap: 5-card packs, with the pack count per box still to be announced.

Aurora Ripples (ex★ 拡張パック「オーロラの波紋」) is one of three Japanese expansions opening the Pokémon TCG ex★ series on May 21, 2027, together with Magma Heartbeat and Lightning Impact. A 5-card pack costs ¥230 under Japan\'s new pricing for May 2027 releases. Box size isn\'t confirmed yet; Japanese expansion boxes normally hold 30 packs.

We buy Japanese Aurora Ripples inside Japan and send it straight to you, still in the factory\'s own shrink wrap. Collectors and breakers rate Japanese boxes for their sharp print quality and steady pull rates.

- Japanese Aurora Ripples booster box
- 5 cards per pack; packs per box to be confirmed
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Aurora Ripples Booster Box – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese Aurora Ripples booster box, shipped from Japan in its original shrink… $49.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-decidueye', 'sku'=>'PK-JST-001', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Decidueye', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Decidueye: a 60-card Pokémon TCG deck around Decidueye, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Decidueye, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Decidueye – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Decidueye: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-blaziken', 'sku'=>'PK-JST-002', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Blaziken', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Blaziken: a 60-card Pokémon TCG deck around Blaziken, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Blaziken, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Blaziken – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Blaziken: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-dondozo', 'sku'=>'PK-JST-003', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Dondozo', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Dondozo: a 60-card Pokémon TCG deck around Dondozo, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Dondozo, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Dondozo – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Dondozo: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-dedenne', 'sku'=>'PK-JST-004', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Dedenne', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Dedenne: a 60-card Pokémon TCG deck around Dedenne, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Dedenne, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Dedenne – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Dedenne: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-alcremie', 'sku'=>'PK-JST-005', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Alcremie', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Alcremie: a 60-card Pokémon TCG deck around Alcremie, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Alcremie, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Alcremie – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Alcremie: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'pokemon-japanese-ex-battle-start-deck-lucario', 'sku'=>'PK-JST-006', 'name'=>'Pokémon Japanese ex★ Battle Start Deck — Lucario', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'preorder', 'release'=>'May 21, 2027', 'weight'=>0.25, 'hidden'=>false, 'ladder'=>[[1,12.59],[10,11.89],[36,11.49],[100,10.99]], 'desc'=>'Japanese ex★ Battle Start Deck, Lucario: a 60-card Pokémon TCG deck around Lucario, ready to play. Japanese, factory sealed.

The Japanese ex★ Battle Start Decks arrive with the ex★ series on May 21, 2027: six 60-card decks, ready to play, built around Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Each retails in Japan at ¥1,800.

Open, shuffle, play: Battle Start Decks are the gentlest start in Japanese Pokémon TCG. Shops take the full set of six for league nights and newcomers.

- 60-card deck around Lucario, ready to play
- Japanese, in the factory seal

Preorder: releases May 21, 2027. It leaves Japan as soon as the stock reaches us, and we invoice once your allocation is confirmed rather than on the day you order.

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese ex★ Battle Start Deck Lucario – Pokémon TCG Preorder', 'seo_desc'=>'Preorder for May 21, 2027: Japanese ex★ Battle Start Deck, Lucario: a 60-card Pokémon TCG deck around… $12.59 each, less from 10+. Tracked from Japan.', 'added'=>'2026-12b'],
  ['id'=>'one-piece-op-13-carrying-on-his-will-booster-box-japanese', 'sku'=>'PK-OPB-022', 'name'=>'One Piece OP-13 — Carrying On His Will Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1, 153.49], [4, 145.79], [6, 141.19], [10, 135.09], [24, 130.49]], 'desc'=>'Japanese One Piece Card Game OP-13 Carrying On His Will (受け継がれる意志) booster box: 24 sealed packs of 6 cards, sent from Japan.

OP-13 is the game\'s third-anniversary set, built on the anniversary\'s flame theme, and it is the only set with red Super Parallel cards. Bandai released it in Japan on August 23, 2025, at ¥220 a pack. The Japanese edition comes out months before the English one and opens with its own pull rates; we list the English OP-13 separately.

Boxes are bought from Japanese distribution and shipped to you in the factory film.

- 24 packs of OP-13, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-13 Carrying On His Will Booster Box', 'seo_desc'=>'Japanese One Piece Card Game OP-13 Carrying On His Will (受け継がれる意志) booster box: 24 sealed packs of 6 cards… $153.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'one-piece-op-14-the-azure-seas-seven-booster-box-japanese', 'sku'=>'PK-OPB-023', 'name'=>'One Piece OP-14 — The Azure Sea\'s Seven Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1, 95.59], [4, 90.79], [6, 87.89], [10, 84.09], [24, 81.29]], 'desc'=>'Japanese One Piece Card Game OP-14 The Azure Sea\'s Seven (蒼海の七傑) booster box: 24 sealed packs of 6 cards, sent from Japan.

OP-14 brings new Leaders, Mihawk the world\'s strongest swordsman among them, and a new black Baroque Works build. Bandai released it in Japan on November 22, 2025, at ¥220 a pack. The Japanese edition comes out months before the English one and opens with its own pull rates; we list the English OP-14 separately.

Boxes are bought from Japanese distribution and shipped to you in the factory film.

- 24 packs of OP-14, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-14 The Azure Sea\'s Seven Booster Box', 'seo_desc'=>'Japanese One Piece Card Game OP-14 The Azure Sea\'s Seven (蒼海の七傑) booster box: 24 sealed packs of 6 cards, sent… $95.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'one-piece-op-15-adventure-on-kamis-island-booster-box-japanese', 'sku'=>'PK-OPB-024', 'name'=>'One Piece OP-15 — Adventure on Kami\'s Island Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1, 95.59], [4, 90.79], [6, 87.89], [10, 84.09], [24, 81.29]], 'desc'=>'Japanese One Piece Card Game OP-15 Adventure on Kami\'s Island (神の島の冒険) booster box: 24 sealed packs of 6 cards, sent from Japan.

OP-15 takes its theme from the Skypiea arc, the Straw Hats\' adventure on the island in the sky. Bandai released it in Japan on February 28, 2026, at ¥220 a pack. The Japanese edition comes out months before the English one and opens with its own pull rates; we list the English OP-15 separately.

Boxes are bought from Japanese distribution and shipped to you in the factory film.

- 24 packs of OP-15, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-15 Adventure on Kami\'s Island Booster Box', 'seo_desc'=>'Japanese One Piece Card Game OP-15 Adventure on Kami\'s Island (神の島の冒険) booster box: 24 sealed packs of 6 cards… $95.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'one-piece-op-16-the-time-of-battle-booster-box-japanese', 'sku'=>'PK-OPB-025', 'name'=>'One Piece OP-16 — The Time of Battle Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1, 95.59], [4, 90.79], [6, 87.89], [10, 84.09], [24, 81.29]], 'desc'=>'Japanese One Piece Card Game OP-16 The Time of Battle (決戦の刻) booster box: 24 sealed packs of 6 cards, sent from Japan.

OP-16 is themed on the Summit War at Marineford, with many of the characters who fought in it. Bandai released it in Japan on May 30, 2026, at ¥220 a pack. The Japanese edition comes out months before the English one and opens with its own pull rates; we list the English OP-16 separately.

Boxes are bought from Japanese distribution and shipped to you in the factory film.

- 24 packs of OP-16, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-16 The Time of Battle Booster Box', 'seo_desc'=>'Japanese One Piece Card Game OP-16 The Time of Battle (決戦の刻) booster box: 24 sealed packs of 6 cards, sent from… $95.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'one-piece-op-17-the-worlds-strongest-warriors-booster-box-japanese', 'sku'=>'PK-OPB-026', 'name'=>'One Piece OP-17 — The World\'s Strongest Warriors Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.7, 'hidden'=>false, 'ladder'=>[[1, 122.09], [4, 115.99], [6, 112.29], [10, 107.39], [24, 103.79]], 'desc'=>'Japanese One Piece Card Game OP-17 The World\'s Strongest Warriors (世界最強の戦士) booster box: 24 sealed packs of 6 cards, sent from Japan.

OP-17 brings the Four Emperors together in one set. Bandai released it in Japan on August 22, 2026, at ¥240 a pack. The Japanese edition comes out months before the English one and opens with its own pull rates; we list the English OP-17 separately.

Boxes are bought from Japanese distribution and shipped to you in the factory film.

- 24 packs of OP-17, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece OP-17 The World\'s Strongest Warriors Booster Box', 'seo_desc'=>'Japanese One Piece Card Game OP-17 The World\'s Strongest Warriors (世界最強の戦士) booster box: 24 sealed packs of 6… $122.09 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'one-piece-eb-03-one-piece-heroines-edition-extra-booster-box-japanese', 'sku'=>'PK-OPX-012', 'name'=>'One Piece EB-03 — One Piece Heroines Edition Extra Booster Box (Japanese)', 'set'=>'', 'cat'=>'onepiece', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.6, 'hidden'=>false, 'ladder'=>[[1, 143.39], [4, 136.19], [6, 131.89], [10, 126.19], [24, 121.89]], 'desc'=>'Japanese One Piece Card Game EB-03 Heroines Edition extra booster box: 24 sealed packs of 6 cards, sent from Japan.

Heroines Edition is the extra booster themed on the heroines of One Piece, Nefertari Vivi among them. Bandai released it in Japan on October 25, 2025, at ¥220 a pack, and its parallel arts are what most buyers open it for. The English EB-03 has its own listing.

Bought inside Japan and shipped in the original factory film.

- 24 packs of EB-03, 6 cards each
- Japanese text
- Factory-sealed box

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese One Piece EB-03 Heroines Edition Extra Booster Box', 'seo_desc'=>'Japanese One Piece Card Game EB-03 Heroines Edition extra booster box: 24 sealed packs of 6 cards, sent from… $143.39 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-prismatic-evolutions-mini-tin-display-8-tins', 'sku'=>'PK-MTD-002', 'name'=>'Pokémon Prismatic Evolutions Mini Tin Display (8 Tins)', 'set'=>'Prismatic Evolutions', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.1, 'hidden'=>false, 'ladder'=>[[1, 254.89], [2, 247.19], [4, 239.59], [6, 231.89]], 'desc'=>'A sealed display of eight Prismatic Evolutions mini tins, one for Eevee and each of its evolutions.

Every tin holds two Prismatic Evolutions booster packs, an Eevee coin in one of eight colours and an art card; put all eight art cards side by side and they form one picture. The tins launched on February 7, 2025.

A full display is the easy way to sell the whole run of eight designs, or to split them across a counter.

- 8 mini tins, one of each design
- 2 Prismatic Evolutions packs, a coin and an art card per tin
- English, in the display\'s seal

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Prismatic Evolutions Mini Tin Display, 8 Tins (English)', 'seo_desc'=>'A sealed display of eight Prismatic Evolutions mini tins, one for Eevee and each of its evolutions. $254.89 each, less from 2+. Tracked from Japan.', 'added'=>'2026-12c', 'pack'=>[8, 'mini tin']],
  ['id'=>'pokemon-ascended-heroes-mini-tin', 'sku'=>'PK-MT-004', 'name'=>'Pokémon Mega Evolution—Ascended Heroes Mini Tin', 'set'=>'Ascended Heroes', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.12, 'hidden'=>false, 'ladder'=>[[1, 31.89], [4, 30.29], [6, 29.29], [10, 28.09], [24, 27.09]], 'desc'=>'An Ascended Heroes mini tin with two booster packs and an art card. Designs vary.

The Ascended Heroes mini tins came out on February 20, 2026, alongside the set\'s Elite Trainer Box. Each design\'s art joins up with the others into one larger picture, so collectors tend to buy them in runs.

Ordered in quantity, you get a spread of designs as they come from the case.

- 2 Ascended Heroes booster packs
- Pokémon art card and extras
- English, factory sealed; designs vary

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Ascended Heroes Mini Tin – Pokémon Mega Evolution (English)', 'seo_desc'=>'An Ascended Heroes mini tin with two booster packs and an art card. Designs vary. $31.89 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-2025-world-championships-deck', 'sku'=>'PK-DK-003', 'name'=>'Pokémon TCG 2025 World Championships Deck', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'English', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1, 26.59], [4, 25.29], [6, 24.49], [10, 23.39], [24, 22.59]], 'desc'=>'A 2025 World Championships deck: a card-for-card copy of a list played at the 2025 Pokémon TCG Worlds.

Each year four top lists from the World Championships are reprinted as ready-made decks, with gold-bordered cards and the player\'s signature on them. The 2025 decks reached shops on June 5, 2026; Riley McKay won the 2025 title with Gardevoir ex. The decks are not legal for tournament play.

They sell to players who want to learn a winning list, and to collectors of the series.

- One of the four 2025 decks; designs vary
- Gold-bordered cards from a real Worlds list
- English, factory sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon 2025 World Championships Deck (English)', 'seo_desc'=>'A 2025 World Championships deck: a card-for-card copy of a list played at the 2025 Pokémon TCG Worlds. $26.59 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-japanese-special-deck-set-zacian-zamazenta-vs-eternatus', 'sku'=>'PK-JDS-002', 'name'=>'Pokémon Japanese Special Deck Set — Zacian & Zamazenta vs Eternatus', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.9, 'hidden'=>false, 'ladder'=>[[1, 47.69], [4, 45.29], [6, 43.89], [10, 41.99], [24, 40.49]], 'desc'=>'Japanese Special Deck Set Zacian & Zamazenta vs Eternatus: two ready-to-play decks with shiny Zacian V and Zamazenta V.

Released in Japan on November 5, 2021 at ¥5,500, the set pairs a Zacian V and Zamazenta V deck against an Eternatus VMAX deck, so two people can play straight from the box. Shiny Zacian V and Zamazenta V are guaranteed, and a playmat, deck cases and coins come with it.

Long out of production, it is now bought mostly by Sword & Shield collectors.

- Zacian V & Zamazenta V deck and Eternatus VMAX deck
- Shiny Zacian V and Zamazenta V
- Playmat, deck cases and coins; Japanese, sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Special Deck Set Zacian & Zamazenta vs Eternatus', 'seo_desc'=>'Japanese Special Deck Set Zacian & Zamazenta vs Eternatus: two ready-to-play decks with shiny Zacian V and… $47.69 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-japanese-starter-set-ex-sprigatito-meowscarada-ex', 'sku'=>'PK-PRM-SSSPR-01', 'name'=>'Pokémon Japanese MEGA Starter Set ex — Sprigatito & Meowscarada ex', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.35, 'hidden'=>false, 'ladder'=>[[1, 21.29], [4, 20.19], [6, 19.59], [10, 18.69], [24, 18.09]], 'desc'=>'Japanese MEGA Starter Set ex Sprigatito & Meowscarada ex: a 60-card deck with a playmat and coin, ready to play.

Out in Japan on July 31, 2026 at ¥1,800, it is one of the MEGA-era starter sets: a full 60-card deck around Meowscarada ex, with damage counters, a Pokémon coin and a playmat so a new player needs nothing else.

A cheap first deck to put next to the booster boxes.

- 60-card Sprigatito & Meowscarada ex deck
- Playmat, coin and damage counters
- Japanese, factory sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese MEGA Starter Set ex Sprigatito & Meowscarada ex', 'seo_desc'=>'Japanese MEGA Starter Set ex Sprigatito & Meowscarada ex: a 60-card deck with a playmat and coin, ready to play. $21.29 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-japanese-start-deck-generations-special-battle-set', 'sku'=>'PK-JST-007', 'name'=>'Pokémon Japanese Start Deck Generations Special Battle Set', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>1.0, 'hidden'=>false, 'ladder'=>[[1, 106.19], [4, 100.89], [6, 97.69], [10, 93.39], [24, 90.29]], 'desc'=>'Japanese Start Deck Generations Special Battle Set: four 60-card decks, four foil promos and a playmat.

Released in Japan on November 22, 2024 at ¥4,620, it brings together four of the Generations start decks: Pikachu ex & Snorlax ex, Lugia ex & Tyranitar ex, Zacian ex & Alcremie ex, and Koraidon ex & Paldean Clodsire ex. Four foil promo cards, two coins, a playmat, damage counters and a card box complete it.

Everything two to four players need, in one sealed box.

- 4 Generations start decks, 60 cards each
- 4 foil promo cards, 2 coins, playmat and card box
- Japanese, factory sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Japanese Start Deck Generations Special Battle Set', 'seo_desc'=>'Japanese Start Deck Generations Special Battle Set: four 60-card decks, four foil promos and a playmat. $106.19 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-center-fukuoka-special-box-2025', 'sku'=>'PK-PC-008', 'name'=>'Pokémon Center Fukuoka Special Box (2025, Japanese)', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1, 67.49], [4, 64.09], [6, 62.09], [10, 59.39], [24, 57.39]], 'desc'=>'Pokémon Center Fukuoka Special Box: the 2025 store box with a Fukuoka\'s Pikachu promo card, sleeves and a deck case.

Pokémon Center Fukuoka (フクオカ) reopened in 2025, and this box marked it: sold by lottery from June 2025 at ¥2,090, with a further run in March 2026. Its promo, Fukuoka\'s Pikachu, is drawn at a Fukuoka food festival. The box also holds 64 sleeves, a deck case and a card box.

Regional Pikachu promos are sold only through Pokémon Center Japan, which is why collectors abroad ask for them.

- Promo card: Fukuoka\'s Pikachu
- 64 sleeves, deck case and card box
- Japanese, sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon Center Fukuoka Special Box 2025 – Pikachu Promo', 'seo_desc'=>'Pokémon Center Fukuoka Special Box: the 2025 store box with a Fukuoka\'s Pikachu promo card, sleeves and a deck… $67.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-center-tohoku-special-box-2025', 'sku'=>'PK-PC-009', 'name'=>'Pokémon Center Tohoku Special Box (2025, Japanese)', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1, 67.49], [4, 64.09], [6, 62.09], [10, 59.39], [24, 57.39]], 'desc'=>'Pokémon Center Tohoku Special Box: the 2025 store box with a Tohoku\'s Pikachu promo card, sleeves and a deck case.

Pokémon Center Tohoku (トウホク) reopened in 2025, and this box marked it: sold by lottery from June 2025 at ¥2,090, with a further run in March 2026. Its promo, Tohoku\'s Pikachu (260/SV-P), wears costumes from the Tohoku summer festivals. The box also holds 64 sleeves, a deck case and a card box.

Regional Pikachu promos are sold only through Pokémon Center Japan, which is why collectors abroad ask for them.

- Promo card: Tohoku\'s Pikachu
- 64 sleeves, deck case and card box
- Japanese, sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon Center Tohoku Special Box 2025 – Pikachu Promo', 'seo_desc'=>'Pokémon Center Tohoku Special Box: the 2025 store box with a Tohoku\'s Pikachu promo card, sleeves and a deck case. $67.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c'],
  ['id'=>'pokemon-center-hiroshima-special-box-2025', 'sku'=>'PK-PC-010', 'name'=>'Pokémon Center Hiroshima Special Box (2025, Japanese)', 'set'=>'', 'cat'=>'premium', 'cond'=>'Sealed', 'lang'=>'Japanese', 'moq'=>1, 'step'=>1, 'status'=>'in', 'release'=>'', 'weight'=>0.3, 'hidden'=>false, 'ladder'=>[[1, 94.49], [4, 89.79], [6, 86.89], [10, 83.19], [24, 80.29]], 'desc'=>'Pokémon Center Hiroshima Special Box: the 2025 store box with a Hiroshima\'s Pikachu promo card, sleeves and a deck case.

Pokémon Center Hiroshima (ヒロシマ) reopened in 2025, and this box marked it: sold by lottery from June 2025 at ¥2,090, with a further run in March 2026. Its promo is Hiroshima\'s Pikachu (261/SV-P), and the box art shows okonomiyaki and momiji manju. The box also holds 64 sleeves, a deck case and a card box.

Regional Pikachu promos are sold only through Pokémon Center Japan, which is why collectors abroad ask for them.

- Promo card: Hiroshima\'s Pikachu
- 64 sleeves, deck case and card box
- Japanese, sealed

Stocking a shop or planning a break? The price per unit steps down at every tier listed here, and the cart applies it for you. Tracked shipping from Japan to any country.', 'seo_title'=>'Pokémon Center Hiroshima Special Box 2025 – Pikachu Promo', 'seo_desc'=>'Pokémon Center Hiroshima Special Box: the 2025 store box with a Hiroshima\'s Pikachu promo card, sleeves and a… $94.49 each, less from 4+. Tracked from Japan.', 'added'=>'2026-12c']
];
