# Market-based pricing for every product (November 2026).
#
# MARKET[id] = (market reference in USD, 'v' verified / 'e' estimated).
#   verified  = from a current market tracker or retailer listing found in November 2026
#               (TCGplayer market price via PokemonWizard / Out of Games / The Hobby Bin, SNKRDUNK or
#               Japanese retail for Japanese boxes, retailer asks for One Piece)
#   estimated = no current figure found; set from the verified prices of comparable products
# Products not listed here (singles, accessories, a few Japanese specials) keep the owner's price.
#
# Base price  = products still in print: a share of their US retail price (RETAIL_SHARE: ETBs 70%, Pokémon
#               Center ETBs 90%, UPCs 80%, everything else 75%); everything else: 10% under the market
#               reference (UNDER). Whichever is lower wins.
# Competitors = COMP holds the cheapest competitor offers found in November 2026 (wholesale shops such as
#               Fudakura and Pokari Store, Tokyo exporters, big retailers, TCGplayer). Every price is then kept
#               at least 2% under each of them at the same quantity (BEAT), so we stay the cheapest.
# Bulk tiers  = 5% off at 4+, 8% at 6+, 12% at 10+, 15% at 24+ (TIER_STEPS; the owner's own tier quantities
#               for products sold in multiples).
# Sealed case = always cheaper per unit than the same quantity bought loose (CASE_SAVING).
import math

UNDER = 0.90          # 10% under market
BEAT = 0.98           # 2% under the cheapest competitor offer at the same quantity
RETAIL_SHARE = {'Pokémon Center Elite Trainer Box': 0.90, 'Elite Trainer Box': 0.70, 'Ultra-Premium Collection': 0.80}   # others 0.75
CASE_SAVING = 0.97    # a case costs 3% less per unit than the same quantity at the loose tier price
TIER_STEPS = [1, 0.95, 0.92, 0.88, 0.85]   # price factor at each tier: 5%, 8%, 12%, 15% off

M = {}
def m(ids, usd, src='e'):
    for i in ids.split(): M[i] = (usd, src)

# ---- English Pokémon, Mega Evolution era (in print; market from TCGplayer trackers) ----
m('delta-reign-elite-trainer-box', 85, 'v'); m('delta-reign-pokemon-center-elite-trainer-box', 300, 'v'); m('delta-reign-booster-display-box', 192, 'v')
m('delta-reign-booster-bundle', 50); m('delta-reign-build-and-battle-box', 40); m('delta-reign-sleeved-booster-pack', 8); m('delta-reign-loose-booster-pack', 7)
m('delta-reign-3-pack-blister', 25); m('delta-reign-checklane-blister', 9)
m('delta-reign-premium-checklane-blister-ampharos delta-reign-premium-checklane-blister-delphox delta-reign-premium-checklane-blister-keldeo delta-reign-premium-checklane-blister-xerneas', 17)
m('phantasmal-flames-elite-trainer-box', 120, 'v'); m('phantasmal-flames-pokemon-center-elite-trainer-box', 250, 'v'); m('pokemon-phantasmal-flames-booster-display-box', 367, 'v')
m('pokemon-mega-evolution-elite-trainer-box-mega-lucario pokemon-mega-evolution-elite-trainer-box-mega-gardevoir', 90)
m('pokemon-mega-evolution-pokemon-center-elite-trainer-box-mega-lucario pokemon-mega-evolution-pokemon-center-elite-trainer-box-mega-gardevoir', 200)
m('pokemon-mega-evolution-booster-display-box', 280)
m('perfect-order-elite-trainer-box', 95, 'v'); m('perfect-order-pokemon-center-elite-trainer-box', 220); m('perfect-order-booster-display-box', 200)
m('perfect-order-booster-bundle', 45); m('perfect-order-build-and-battle-box', 35)
m('chaos-rising-elite-trainer-box', 64, 'v'); m('chaos-rising-pokemon-center-elite-trainer-box', 220, 'v'); m('chaos-rising-booster-display-box', 173, 'v')
m('chaos-rising-booster-bundle', 40); m('chaos-rising-build-and-battle-box', 32)
m('pitch-black-elite-trainer-box', 65, 'v'); m('pitch-black-pokemon-center-elite-trainer-box', 200); m('pitch-black-booster-display-box', 175)
m('pitch-black-booster-bundle', 40); m('pitch-black-build-and-battle-box', 32)
m('mega-evolution-ascended-heroes-elite-trainer-box', 175, 'v'); m('ascended-heroes-pokemon-center-elite-trainer-box', 400)
m('pokemon-mega-forces-tin-mega-dragonite-ex pokemon-mega-forces-tin-mega-darkrai-ex pokemon-mega-forces-tin-mega-zeraora-ex', 32)
m('pokemon-mega-greninja-ex-league-battle-deck', 35); m('pokemon-unova-heavy-hitters-premium-collection', 65); m('pokemon-mega-rayquaza-ex-premium-tournament-collection', 75)
m('pokemon-mega-charizard-x-ex-ultra-premium-collection', 231, 'v'); m('pokemon-greninja-ex-ultra-premium-collection', 180)

# ---- English 30th Celebration ----
m('30th-celebration-elite-trainer-box', 180, 'v'); m('pokemon-30th-celebration-pokemon-center-elite-trainer-box', 300, 'v')
m('pokemon-30th-celebration-ultra-premium-collection-day', 330, 'v'); m('pokemon-30th-celebration-ultra-premium-collection-night', 446, 'v')
m('pokemon-30th-celebration-booster-bundle', 90); m('pokemon-30th-celebration-mini-tin-collection', 25); m('pokemon-30th-celebration-binder-collection', 60)
m('pokemon-30th-celebration-poster-collection', 45); m('pokemon-30th-celebration-ditto-premium-collection', 70)
m('pokemon-30th-celebration-mew-figure-collection pokemon-30th-celebration-mewtwo-figure-collection', 60)
m('pokemon-30th-celebration-eevee-2-pack-blister', 25); m('pokemon-30th-celebration-knock-out-collection', 35)
m('pokemon-30th-celebration-espeon-ex-battle-deck pokemon-30th-celebration-umbreon-ex-battle-deck', 30)
m('pokemon-30th-celebration-sylveon-ex-tin pokemon-30th-celebration-greninja-ex-tin', 40); m('pokemon-30th-celebration-english-booster-pack', 12)

# ---- English Scarlet & Violet (out of print) ----
m('black-bolt-elite-trainer-box white-flare-elite-trainer-box', 140, 'v'); m('black-bolt-pokemon-center-elite-trainer-box white-flare-pokemon-center-elite-trainer-box', 300)
m('pokemon-black-bolt-booster-bundle pokemon-white-flare-booster-bundle', 45, 'v')
m('destined-rivals-elite-trainer-box', 133, 'v'); m('destined-rivals-pokemon-center-elite-trainer-box', 350); m('pokemon-destined-rivals-booster-display-box', 378, 'v'); m('pokemon-destined-rivals-booster-bundle', 75)
m('journey-together-elite-trainer-box', 138, 'v'); m('journey-together-pokemon-center-elite-trainer-box', 300); m('pokemon-journey-together-booster-display-box', 255, 'v')
m('prismatic-evolutions-elite-trainer-box', 140, 'v'); m('prismatic-evolutions-pokemon-center-elite-trainer-box', 440, 'v')
m('pokemon-prismatic-evolutions-booster-bundle', 100); m('pokemon-prismatic-evolutions-super-premium-collection', 300)
m('surging-sparks-elite-trainer-box', 129, 'v'); m('surging-sparks-pokemon-center-elite-trainer-box', 280); m('pokemon-surging-sparks-booster-display-box', 295, 'v')
m('stellar-crown-elite-trainer-box', 145, 'v'); m('stellar-crown-pokemon-center-elite-trainer-box', 300); m('pokemon-stellar-crown-booster-display-box', 330, 'v')
m('shrouded-fable-elite-trainer-box', 112, 'v'); m('shrouded-fable-pokemon-center-elite-trainer-box', 250)
m('twilight-masquerade-elite-trainer-box', 140); m('twilight-masquerade-pokemon-center-elite-trainer-box', 300); m('pokemon-twilight-masquerade-booster-display-box', 320)
m('temporal-forces-elite-trainer-box', 125, 'v'); m('temporal-forces-pokemon-center-elite-trainer-box', 280); m('pokemon-temporal-forces-booster-display-box', 330)
m('paldean-fates-elite-trainer-box', 475, 'v'); m('paldean-fates-pokemon-center-elite-trainer-box', 750)
m('pokemon-scarlet-violet-151-elite-trainer-box', 605, 'v'); m('pokemon-scarlet-violet-151-pokemon-center-elite-trainer-box', 900)
m('pokemon-scarlet-violet-151-ultra-premium-collection', 450); m('pokemon-scarlet-violet-151-booster-bundle', 180); m('pokemon-scarlet-violet-151-binder-collection', 150)
m('pokemon-scarlet-violet-151-poster-collection', 120); m('pokemon-scarlet-violet-151-alakazam-ex-collection pokemon-scarlet-violet-151-zapdos-ex-collection', 80)
m('pokemon-scarlet-violet-151-mini-tin-collection', 50)
m('obsidian-flames-elite-trainer-box', 260, 'v'); m('obsidian-flames-pokemon-center-elite-trainer-box', 450); m('pokemon-obsidian-flames-booster-display-box', 450)
m('paldea-evolved-elite-trainer-box', 219, 'v'); m('paldea-evolved-pokemon-center-elite-trainer-box', 400); m('pokemon-paldea-evolved-booster-display-box', 460, 'v')
m('pokemon-scarlet-and-violet-base-set-elite-trainer-box-koraidon pokemon-scarlet-and-violet-base-set-elite-trainer-box-miraidon', 200)
m('pokemon-terapagos-ex-ultra-premium-collection', 251, 'v')

# ---- English Sword & Shield (out of print) ----
m('pokemon-crown-zenith-elite-trainer-box', 300, 'v'); m('pokemon-crown-zenith-pokemon-center-elite-trainer-box-plus', 420, 'v')
m('pokemon-crown-zenith-shiny-zacian-premium-figure-collection', 336, 'v'); m('pokemon-crown-zenith-shiny-zamazenta-premium-figure-collection', 320)
m('pokemon-sword-and-shield-charizard-ultra-premium-collection', 580, 'v'); m('pokemon-arceus-vstar-ultra-premium-collection', 377, 'v')
m('pokemon-celebrations-ultra-premium-collection', 1250, 'v')

# ---- Japanese boxes (USD at about ¥153; Japanese retail or SNKRDUNK) ----
m('storm-emeralda-m6-booster-box', 75, 'v'); m('abyss-eye-m5-booster-box', 52, 'v'); m('nihil-zero-booster-box', 55, 'v'); m('mega-symphonia-booster-box', 55, 'v')
m('mega-brave-booster-box', 65, 'v'); m('ninja-spinner-m4-booster-box', 60, 'v'); m('mega-dream-ex-m2a-booster-box', 110, 'v'); m('inferno-x-booster-box', 90)
m('aura-seeker-booster-box', 70); m('30th-celebration-m6a-booster-box', 180); m('heat-wave-arena-sv9a-booster-box', 75); m('glory-of-team-rocket-sv10-booster-box', 150)
m('terastal-festival-booster-box', 130); m('151-booster-box', 280, 'v')
m('pokemon-japanese-black-bolt-sv11b-booster-box', 127, 'v'); m('pokemon-japanese-white-flare-sv11w-booster-box', 136, 'v')
m('pokemon-japanese-battle-partners-sv9-booster-box', 85); m('pokemon-japanese-super-electric-breaker-sv8-booster-box', 110); m('pokemon-japanese-paradise-dragona-sv7a-booster-box', 100)
m('pokemon-japanese-stellar-miracle-sv7-booster-box', 85); m('pokemon-japanese-night-wanderer-sv6a-booster-box', 110); m('pokemon-japanese-mask-of-change-sv6-booster-box', 90)
m('pokemon-japanese-crimson-haze-sv5a-booster-box', 120); m('pokemon-japanese-wild-force-sv5k-booster-box', 100); m('pokemon-japanese-cyber-judge-sv5m-booster-box', 95)
m('pokemon-japanese-shiny-treasure-ex-sv4a-booster-box', 115, 'v'); m('pokemon-japanese-ancient-roar-sv4k-booster-box pokemon-japanese-future-flash-sv4m-booster-box', 120)
m('pokemon-japanese-raging-surf-sv3a-booster-box', 140); m('pokemon-japanese-ruler-of-the-black-flame-sv3-booster-box', 180)
m('pokemon-japanese-clay-burst-sv2d-booster-box pokemon-japanese-snow-hazard-sv2p-booster-box', 170); m('pokemon-japanese-triplet-beat-sv1a-booster-box', 170)
m('pokemon-japanese-violet-ex-sv1v-booster-box pokemon-japanese-scarlet-ex-sv1s-booster-box', 210)
m('pokemon-japanese-vstar-universe-s12a-booster-box', 190, 'v'); m('pokemon-japanese-lost-abyss-s11-booster-box', 250); m('pokemon-japanese-pokemon-go-s10b-booster-box', 200)
m('pokemon-japanese-eevee-heroes-s6a-booster-box', 750); m('pokemon-japanese-special-deck-set-mega-feraligatr-dragonite-and-gengar', 75)

# ---- English One Piece Card Game (retailer asks and TCGplayer analysis) ----
m('one-piece-op-01-romance-dawn-booster-box', 500); m('one-piece-op-02-paramount-war-booster-box', 350); m('one-piece-op-03-pillars-of-strength-booster-box', 320)
m('one-piece-op-04-kingdoms-of-intrigue-booster-box', 280); m('one-piece-op-05-awakening-of-the-new-era-booster-box', 550); m('one-piece-op-06-wings-of-the-captain-booster-box', 300)
m('one-piece-op-07-500-years-in-the-future-booster-box', 260); m('one-piece-op-08-two-legends-booster-box', 240); m('one-piece-op-09-emperors-in-the-new-world-booster-box', 420)
m('one-piece-op-10-royal-blood-booster-box', 280); m('one-piece-op-11-a-fist-of-divine-speed-booster-box', 300); m('one-piece-op-12-legacy-of-the-master-booster-box', 299, 'v')
m('one-piece-op-13-carrying-on-his-will-booster-box', 448, 'v'); m('one-piece-op14-eb04-the-azure-seas-seven-booster-box', 464, 'v')
m('one-piece-op15-eb04-adventure-on-kamis-island-booster-box', 350); m('one-piece-op-16-the-time-of-battle-booster-box', 221, 'v')
m('one-piece-op-17-the-worlds-strongest-warriors-booster-box', 304, 'v'); m('one-piece-op-18-the-dominance-of-god-booster-box', 160); m('one-piece-op-19-come-in-world-booster-box', 140)
m('one-piece-eb-01-memorial-collection-extra-booster-box', 350); m('one-piece-eb-02-anime-25th-collection-extra-booster-box', 330)
m('one-piece-eb-03-one-piece-heroines-edition-extra-booster-box', 305, 'v'); m('one-piece-eb-05-one-piece-heroines-edition-vol-2-extra-booster-box', 200)
m('one-piece-eb-06-east-blue-extra-booster-box', 140); m('one-piece-prb-01-the-best-premium-booster-box', 450); m('one-piece-prb-02-the-best-vol-2-premium-booster-box', 400, 'v')
m('one-piece-peb-01-the-drawing-of-your-dreams-premium-extra-booster', 170)
m('one-piece-st-32-green-roronoa-zoro-starter-deck one-piece-st-33-blue-kuzan-starter-deck one-piece-st-34-purple-charlotte-katakuri-starter-deck one-piece-st-35-red-black-sabo-starter-deck one-piece-st-36-yellow-eustass-captain-kid-starter-deck', 20, 'v')
m('one-piece-st-37-the-desert-princess-and-the-pirates-starter-deck one-piece-st-38-baroque-works-starter-deck', 16)

# ---- products still in print: priced under Pokémon Center / US retail (MSRP) at wholesale level ----
# ---- added December 2026 (TCGplayer / PriceCharting / Double Holo / RiftCompare / Samurai Sword Tokyo, late November 2026) ----
m('paradox-rift-elite-trainer-box-roaring-moon', 137, 'v'); m('paradox-rift-elite-trainer-box-iron-valiant', 136, 'v')
m('paradox-rift-pokemon-center-elite-trainer-box', 200, 'v'); m('pokemon-paradox-rift-booster-display-box', 283, 'v')
m('pokemon-sword-and-shield-evolving-skies-elite-trainer-box', 470, 'v'); m('pokemon-sword-and-shield-lost-origin-elite-trainer-box', 195, 'v')
m('pokemon-sword-and-shield-brilliant-stars-elite-trainer-box', 165, 'v'); m('pokemon-sword-and-shield-silver-tempest-elite-trainer-box', 158, 'v')
m('pokemon-sword-and-shield-astral-radiance-elite-trainer-box', 170); m('pokemon-sword-and-shield-fusion-strike-elite-trainer-box', 180)
m('pokemon-sword-and-shield-chilling-reign-elite-trainer-box', 190); m('pokemon-sword-and-shield-battle-styles-elite-trainer-box', 140)
m('pokemon-sword-and-shield-shining-fates-elite-trainer-box', 135, 'v'); m('pokemon-sword-and-shield-pokemon-go-elite-trainer-box', 95)
m('pokemon-evolving-skies-booster-display-box', 2225, 'v'); m('pokemon-fusion-strike-booster-display-box', 950, 'v')
m('pokemon-lost-origin-booster-display-box', 732, 'v'); m('pokemon-brilliant-stars-booster-display-box', 561, 'v')
m('pokemon-silver-tempest-booster-display-box', 501, 'v'); m('pokemon-astral-radiance-booster-display-box', 420, 'v')
m('pokemon-battle-styles-booster-display-box', 270, 'v')
m('pokemon-japanese-shiny-star-v-s4a-booster-box', 138, 'v'); m('pokemon-japanese-vmax-climax-s8b-booster-box', 211, 'v')
m('pokemon-japanese-star-birth-s9-booster-box', 132, 'v'); m('pokemon-japanese-battle-region-s9a-booster-box', 80, 'v')
m('pokemon-japanese-dark-phantasma-s10a-booster-box', 150, 'v'); m('pokemon-japanese-incandescent-arcana-s11a-booster-box', 73, 'v')
m('pokemon-japanese-paradigm-trigger-s12-booster-box', 135, 'v'); m('pokemon-japanese-fusion-arts-s8-booster-box', 270, 'v')
m('pokemon-japanese-blue-sky-stream-s7r-booster-box', 1628, 'v'); m('pokemon-japanese-mega-x-mega-parade-m7a-booster-box', 90)
m('one-piece-prb-03-premium-booster-box', 170); m('phantasmal-flames-booster-bundle', 55, 'v'); m('ascended-heroes-booster-bundle', 76, 'v')

# ---- added late December 2026: Japanese editions and new releases (USD at about ¥153) ----
# Japanese One Piece: kakaku.com lowest price for EB-06 (¥9,700); a US retailer's ask for PEB-01 ($199); Premium Bandai
# resale for the 4th Anniversary Set (about ¥95,000); Japanese retail for the rest, plus the usual early premium (estimated)
m('one-piece-eb-06-east-blue-extra-booster-box-japanese', 63, 'v'); m('one-piece-peb-01-the-drawing-of-your-dreams-premium-extra-booster-box-japanese', 199, 'v')
m('one-piece-op-19-come-in-world-booster-box-japanese', 62)                       # ¥5,760 retail; new Japanese boxes trade at 1.5-1.7x
m('one-piece-4th-anniversary-set-japanese', 620, 'v')                              # ¥18,700 by lottery, resold at about ¥95,000
m('one-piece-st-37-the-desert-princess-and-the-pirates-starter-deck-japanese one-piece-st-38-baroque-works-starter-deck-japanese', 10.8)   # ¥1,430 retail
m('one-piece-premium-card-collection-6-assort-vol-2-japanese', 24)                 # ¥1,650 at Premium Bandai only; listed abroad at CA$38
m('one-piece-playmat-and-card-set-luffy-and-bonney-japanese', 69)                  # ¥4,730; US retailers ask $69
# Japanese Pokémon: Japanese retail (¥3,960 special set, ¥230 x 30 packs, ¥1,800 decks) plus the usual early premium (estimated)
m('pokemon-japanese-mega-attack-special-set', 34)
m('pokemon-japanese-magma-heartbeat-booster-box pokemon-japanese-lightning-impact-booster-box pokemon-japanese-aurora-ripples-booster-box', 55)
m(' '.join(f'pokemon-japanese-ex-battle-start-deck-{k}' for k in 'decidueye blaziken dondozo dedenne alcremie lucario'.split()), 14)

# ---- cheapest competitor offers found (late November 2026): id -> [(USD per unit, at quantity, who)] ----
COMP = {}
def c(ids, usd, qty, who):
    for i in ids.split(): COMP.setdefault(i, []).append((usd, qty, who))
FUDA_ETB = [(39.60, 4, 'Fudakura'), (29.90, 24, 'Fudakura')]   # Fudakura's English ETB ladder (4+ and 24+)
c('30th-celebration-elite-trainer-box', 44.00, 4, 'Fudakura'); c('30th-celebration-elite-trainer-box', 33.20, 24, 'Fudakura')
c('delta-reign-booster-display-box', 199.00, 1, 'Amazon'); c('delta-reign-booster-display-box', 140.00, 1, 'TCGplayer lowest listing')
c('pokemon-mega-charizard-x-ex-ultra-premium-collection', 169.91, 1, 'Amazon')
c('perfect-order-booster-display-box', 180.00, 6, 'Pokari Store'); c('pitch-black-booster-display-box', 300.00, 6, 'Pokari Store')
c('chaos-rising-booster-display-box', 300.00, 4, 'Pokari Store'); c('pokemon-surging-sparks-booster-display-box', 250.00, 4, 'Pokari Store')
c('prismatic-evolutions-elite-trainer-box', 123.99, 1, 'Walmart')
c('one-piece-op-18-the-dominance-of-god-booster-box', 199.99, 1, 'Walmart'); c('one-piece-op-18-the-dominance-of-god-booster-box', 305.00, 6, 'Pokari Store')
c('one-piece-op-13-carrying-on-his-will-booster-box', 475.00, 1, 'Stomping Grounds')
# Japanese boxes: Pokari Store (per box at 6), Fudakura, Samurai Sword Tokyo (sealed), US retailers
c('storm-emeralda-m6-booster-box', 85.00, 6, 'Pokari Store'); c('storm-emeralda-m6-booster-box', 67.00, 1, 'Samurai Sword Tokyo'); c('storm-emeralda-m6-booster-box', 170.00, 24, 'Fudakura')
c('30th-celebration-m6a-booster-box', 180.00, 6, 'Pokari Store'); c('30th-celebration-m6a-booster-box', 177.00, 1, 'Samurai Sword Tokyo'); c('30th-celebration-m6a-booster-box', 216.75, 24, 'Fudakura')
c('abyss-eye-m5-booster-box', 72.00, 6, 'Pokari Store'); c('abyss-eye-m5-booster-box', 57.39, 1, 'US retailer')
c('nihil-zero-booster-box', 85.00, 6, 'Pokari Store'); c('nihil-zero-booster-box', 76.90, 1, 'Pokene')
c('ninja-spinner-m4-booster-box', 108.00, 6, 'Pokari Store'); c('ninja-spinner-m4-booster-box', 67.00, 1, 'Samurai Sword Tokyo')
c('mega-dream-ex-m2a-booster-box', 134.00, 6, 'Pokari Store'); c('mega-dream-ex-m2a-booster-box', 112.00, 1, 'Pokene')
c('mega-symphonia-booster-box', 85.00, 6, 'Pokari Store'); c('mega-symphonia-booster-box', 46.30, 1, 'Samurai Sword Tokyo')
c('mega-brave-booster-box', 50.40, 1, 'Samurai Sword Tokyo')
c('heat-wave-arena-sv9a-booster-box', 130.00, 6, 'Pokari Store'); c('glory-of-team-rocket-sv10-booster-box', 140.00, 6, 'Pokari Store')
c('151-booster-box', 275.00, 6, 'Pokari Store'); c('151-booster-box', 292.00, 1, 'Samurai Sword Tokyo'); c('151-booster-box', 380.90, 36, 'Fudakura')
c('terastal-festival-booster-box', 109.99, 1, 'Best Buy')

c('phantasmal-flames-booster-bundle', 54.95, 1, 'Walmart'); c('ascended-heroes-booster-bundle', 65.00, 1, 'TCGplayer lowest listing')
c('pokemon-lost-origin-booster-display-box', 727.00, 1, 'TCGplayer lowest listing'); c('pokemon-brilliant-stars-booster-display-box', 540.90, 1, 'TCGplayer lowest listing')
c('pokemon-silver-tempest-booster-display-box', 491.99, 1, 'TCGplayer lowest listing')

def comp_offers(p):
    out = list(COMP.get(p['id'], []))
    if in_print(p) and 'Elite Trainer Box' in p['name'] and 'Pokémon Center' not in p['name'] and p['id'] not in COMP: out += FUDA_ETB
    return out

IN_PRINT_SETS = {'Flowing Fists', 'Delta Reign', 'Pitch Black', 'Chaos Rising', 'Perfect Order', 'Phantasmal Flames', 'Mega Evolution', 'Ascended Heroes', '30th Celebration'}
IN_PRINT_NAMES = ("Valentine's Box", 'Wonderful Waters', 'Pokémon Day 2027', 'Mega Forces Tin', 'Mega Greninja ex League Battle Deck', 'Unova Heavy Hitters', 'Mega Rayquaza ex Premium Tournament',
                  'Mega Charizard X ex Ultra-Premium', 'Greninja ex Ultra-Premium')
OP_IN_PRINT = ('One Piece OP-20', 'One Piece OP-13', 'One Piece OP14', 'One Piece OP15', 'One Piece OP-16', 'One Piece OP-17', 'One Piece OP-18', 'One Piece OP-19',
               'One Piece EB-05', 'One Piece EB-06', 'One Piece ST-', 'One Piece DP-13', 'One Piece GC-2026', 'One Piece Illustration Box')
# US retail prices (MSRP) by product type, name contains → price, first match wins; in print = RETAIL_SHARE of these
MSRP_RULES = [("Valentine's Box", 14.99), ('Double Pack Set', 11.99), ('Heroines Gift Collection', 44.99), ('Illustration Box', 22.99),
  ('Half Booster Display', 18 * 4.49), ('Single-Pack Blister', 4.99), ('Flowing Fists Checklane Blister —', 6.99),   # two-promo Target blisters: estimated
  ('Pokémon Day 2027 Collection', 14.99), ('30th Celebration Ultra-Premium Collection', 179.99), ('Mega Charizard X ex Ultra-Premium', 249.99), ('Pokémon Center Elite Trainer Box', 59.99), ('Elite Trainer Box', 49.99), ('Booster Display Box', 161.64),
  ('Booster Bundle', 26.94), ('Build & Battle', 21.99), ('Sleeved Booster Pack', 4.49), ('Booster Pack', 4.49),
  ('3-Pack Blister', 14.99), ('2-Pack Blister', 9.99), ('Premium Checklane', 9.99), ('Checklane', 4.99),
  ('Ultra-Premium Collection', 119.99), ('Figure Collection', 29.99), ('Binder Collection', 29.99), ('Poster Collection', 19.99),
  ('Mini Tin', 9.99), ('League Battle Deck', 29.99), ('Battle Deck', 14.99), ('Tin', 26.99), ('Ditto Premium', 39.99),
  ('Knock Out', 14.99), ('Unova Heavy Hitters', 49.99), ('Premium Tournament', 59.99),
  ('Booster Box', 24 * 4.99), ('Starter Deck', 11.99)]

def in_print(p):
    if p.get('lang') == 'Japanese' or 'Case' in p['name']: return False
    if p['cat'] == 'onepiece': return p['name'].startswith(OP_IN_PRINT)
    return p.get('set') in IN_PRINT_SETS or any(k in p['name'] for k in IN_PRINT_NAMES)

def retail_rule(p):
    for key, msrp in MSRP_RULES:
        if key in p['name']: return msrp, next((s for k, s in RETAIL_SHARE.items() if k in p['name']), 0.75)
    return None

# sealed cases: (unit product, units per case). Priced from the unit, never above buying loose.
CASES = {'delta-reign-factory-sealed-booster-case': [('delta-reign-booster-display-box', 6)],
         'flowing-fists-factory-sealed-booster-case': [('flowing-fists-booster-display-box', 6)],
         'flowing-fists-factory-sealed-etb-case': [('flowing-fists-elite-trainer-box', 10)],
         'delta-reign-factory-sealed-etb-case': [('delta-reign-elite-trainer-box', 10)],
         'storm-emeralda-booster-box-case-12-ct': [('storm-emeralda-m6-booster-box', 12)],
         '30th-celebration-elite-trainer-box-case-10-ct': [('30th-celebration-elite-trainer-box', 10)],
         'pokemon-wonderful-waters-mini-tin-display-10-tins': [('pokemon-wonderful-waters-mini-tin', 10)],
         'pokemon-30th-celebration-upc-factory-sealed-case-configuration': [('pokemon-30th-celebration-ultra-premium-collection-day', 2),
                                                                            ('pokemon-30th-celebration-ultra-premium-collection-night', 2)]}
# what's in each case, for "per unit" prices on the shop: [units, what one unit is called]
PACKS = {'pokemon-wonderful-waters-mini-tin-display-10-tins': [10, 'mini tin'], 'flowing-fists-factory-sealed-booster-case': [6, 'booster box'], 'flowing-fists-factory-sealed-etb-case': [10, 'Elite Trainer Box'],
         'delta-reign-factory-sealed-booster-case': [6, 'booster box'], 'delta-reign-factory-sealed-etb-case': [10, 'Elite Trainer Box'],
         'storm-emeralda-booster-box-case-12-ct': [12, 'booster box'], '30th-celebration-elite-trainer-box-case-10-ct': [10, 'Elite Trainer Box'],
         'pokemon-30th-celebration-upc-factory-sealed-case-configuration': [4, 'collection']}
HIDE = set()   # every product stays on sale


def nice(x):
    if x < 100: return round(math.floor((x + 0.01) * 10) / 10 - 0.01, 2)  # 6.39, 52.79 …
    return round(math.floor(x * 2) / 2 - 0.01, 2)                          # 152.49, 152.99 …

def tier_qty(base, moq, step, old, keep=False):
    """the tier quantities: the owner's own tiers for products sold in multiples or kept at the owner's price, a standard set otherwise"""
    if keep or moq > 1 or step > 1:
        qs = sorted({int(t[0]) for t in old if int(t[0]) >= moq} | {moq})
        return qs[:5]
    if base < 15: return [1, 10, 36, 100]
    if base >= 300: return [1, 2, 4, 6]
    return [1, 4, 6, 10, 24]

def ladder(base, moq, step, old, keep=False):
    qs = tier_qty(base, moq, step, old, keep)
    lad = []
    for i, q in enumerate(qs):
        price = base if i == 0 else nice(base * TIER_STEPS[i])
        if lad and price >= lad[-1][1]: continue      # no real saving at this quantity: skip the tier
        lad.append([q, price])
    check(lad, step)
    return lad

def check(lad, step):
    """every tier is cheaper per unit than the one before (bigger orders get bigger discounts)"""
    for (q0, p0), (q1, p1) in zip(lad, lad[1:]):
        assert q1 > q0 and p1 < p0, lad

def at(lad, q):
    p = lad[0][1]
    for t in lad:
        if q >= t[0]: p = t[1]
    return p

def reprice(products, owner_ids=()):
    """products: list of dicts with id, moq, step, ladder. Returns {id: (ladder, market, src, rule)}.
    owner_ids: products priced by the owner — an estimated market figure never raises their price."""
    by = {p['id']: p for p in products}
    out = {}
    for p in products:
        if p['id'] in CASES: continue
        moq, step = int(p['moq']), int(p['step'])
        mk, src = M.get(p['id'], (None, '-'))
        rr = retail_rule(p) if in_print(p) else None
        if rr:
            base = nice(rr[0] * rr[1]); rule = f'{int(round(rr[1] * 100))}% of US retail (in print)'
            if mk and nice(mk * UNDER) < base: base = nice(mk * UNDER); rule = '10% under market'
        elif mk:
            base = nice(mk * UNDER); rule = '10% under market'
        else:
            mk, src = None, '-'
            base = at(p['ladder'], moq); rule = 'owner price kept'
        for usd, q, who in comp_offers(p):   # stay at least 2% under every competitor offer, at its own quantity
            keep = rule.startswith('owner price kept') and p['id'] in owner_ids
            for _ in range(40):
                lad = ladder(base, moq, step, p['ladder'], keep)
                if at(lad, max(q, moq)) <= usd * BEAT + 0.001: break
                nb = nice(base * usd * BEAT / at(lad, max(q, moq)))
                base = nb if nb < base else nice(base - 0.11)
                if '2% under' not in rule: rule += f', 2% under {who}'
        if p['id'] in owner_ids and src != 'v' and rule != 'owner price kept' and base > at(p['ladder'], moq):
            base = at(p['ladder'], moq); rule = 'owner price kept (already under market)'
        out[p['id']] = (ladder(base, moq, step, p['ladder'], rule.startswith('owner price kept') and p['id'] in owner_ids), mk, src, rule)
    for cid, comps in CASES.items():
        if cid not in by or any(u not in out for u, n in comps): continue
        loose = lambda k: sum(k * n * at(out[u][0], k * n) for u, n in comps)   # k cases' contents bought loose
        base = nice(loose(1) * CASE_SAVING)
        lad = []
        for q, f in [(1, 1), (2, 0.97), (4, 0.94), (6, 0.91)]:
            price = nice(min(base * f, loose(q) / q * CASE_SAVING))   # never more than 3% under the same contents loose
            if lad and price >= lad[-1][1]: price = round(lad[-1][1] - 0.5, 2)
            lad.append([q, price])
        check(lad, 1)
        for q, price in lad:   # a case is always cheaper than the same contents bought loose
            assert q * price < loose(q) - 0.005, (cid, q, q * price, loose(q))
        n = sum(n for u, n in comps)
        out[cid] = (lad, None, '-', f'case of {n}: {int((1 - CASE_SAVING) * 100)}% under {n} loose')
    return out
