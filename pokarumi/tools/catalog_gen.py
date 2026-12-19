# Generates inc/catalog.php: the product range added in November 2026.
import re, json, math, sys, os

def slug(s):
    s = s.strip()
    for a, b in {'é':'e','É':'e','—':'-','–':'-','&':'and',"'":''}.items(): s = s.replace(a, b)
    return re.sub(r'[^a-z0-9]+', '-', s.lower()).strip('-')

# ---------------------------------------------------------------- the list
# (name as shown, type, set, price USD single unit, extras)
P = []
def add(name, typ, st, price, **kw): P.append(dict(name=name, typ=typ, set=st, price=price, **kw))

C30 = '30th Celebration'
add('Pokémon 30th Celebration Ultra-Premium Collection — Day', 'upc', C30, 189.99, status='new')
add('Pokémon 30th Celebration Ultra-Premium Collection — Night', 'upc', C30, 189.99, status='new')
add('Pokémon 30th Celebration Pokémon Center Elite Trainer Box', 'pcetb', C30, 139.99, status='new')
add('Pokémon 30th Celebration Ditto Premium Collection', 'premium', C30, 44.99, status='new', poke='Ditto')
add('Pokémon 30th Celebration Mew Figure Collection', 'figure', C30, 39.99, status='new', poke='Mew')
add('Pokémon 30th Celebration Mewtwo Figure Collection', 'figure', C30, 39.99, status='new', poke='Mewtwo')
add('Pokémon 30th Celebration Booster Bundle', 'bundle', C30, 49.99, status='new')
add('Pokémon 30th Celebration Mini Tin Collection', 'minitin', C30, 14.99, status='new')
add('Pokémon 30th Celebration Binder Collection', 'binder', C30, 39.99, status='new')
add('Pokémon 30th Celebration Poster Collection', 'poster', C30, 29.99, status='new')
add('Pokémon 30th Celebration Eevee 2-Pack Blister', 'blister2', C30, 14.99, status='new', poke='Eevee')
add('Pokémon 30th Celebration Knock Out Collection', 'premium', C30, 24.99, status='new')
add('Pokémon 30th Celebration Espeon ex Battle Deck', 'deck', C30, 21.99, status='new', poke='Espeon ex')
add('Pokémon 30th Celebration Umbreon ex Battle Deck', 'deck', C30, 21.99, status='new', poke='Umbreon ex')
add('Pokémon 30th Celebration Sylveon ex Tin', 'tin', C30, 29.99, status='preorder', release='December 2026', poke='Sylveon ex')
add('Pokémon 30th Celebration Greninja ex Tin', 'tin', C30, 29.99, status='preorder', release='December 2026', poke='Greninja ex')
add('Pokémon 30th Celebration English Booster Pack', 'loose', C30, 6.99, status='new')

DR = 'Delta Reign'
add('Pokémon Mega Evolution—Delta Reign Elite Trainer Box', 'etb', DR, 64.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Pokémon Center Elite Trainer Box', 'pcetb', DR, 119.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Booster Display Box', 'display', DR, 219.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Booster Bundle', 'bundle', DR, 39.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Build & Battle Box', 'bb', DR, 26.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Sleeved Booster Pack', 'sleeved', DR, 6.49, status='new')
add('Pokémon Mega Evolution—Delta Reign 3-Pack Blister', 'blister3', DR, 19.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Checklane Blister', 'checklane', DR, 7.49, status='new')
for pk in ['Ampharos', 'Delphox', 'Keldeo', 'Xerneas']:
    add(f'Pokémon Mega Evolution—Delta Reign Premium Checklane Blister — {pk}', 'pchecklane', DR, 13.99, status='new', poke=pk)
add('Pokémon Mega Evolution—Delta Reign Loose Booster Pack', 'loose', DR, 5.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Factory-Sealed Booster Case', 'case_display', DR, 1249.99, status='new')
add('Pokémon Mega Evolution—Delta Reign Factory-Sealed ETB Case', 'case_etb', DR, 619.99, status='new')

for st, pc, disp in [('Pitch Black', 124.99, 219.99), ('Chaos Rising', 124.99, 214.99), ('Perfect Order', 124.99, 214.99)]:
    pass
add('Pokémon Mega Evolution—Pitch Black Pokémon Center Elite Trainer Box', 'pcetb', 'Pitch Black', 124.99)
add('Pokémon Mega Evolution—Chaos Rising Pokémon Center Elite Trainer Box', 'pcetb', 'Chaos Rising', 124.99)
add('Pokémon Mega Evolution—Perfect Order Pokémon Center Elite Trainer Box', 'pcetb', 'Perfect Order', 124.99)
add('Pokémon Mega Evolution—Ascended Heroes Pokémon Center Elite Trainer Box', 'pcetb', 'Ascended Heroes', 159.99)
add('Pokémon Mega Evolution—Pitch Black Booster Display Box', 'display', 'Pitch Black', 219.99)
add('Pokémon Mega Evolution—Chaos Rising Booster Display Box', 'display', 'Chaos Rising', 214.99)
add('Pokémon Mega Evolution—Perfect Order Booster Display Box', 'display', 'Perfect Order', 214.99)
add('Pokémon Mega Evolution—Pitch Black Booster Bundle', 'bundle', 'Pitch Black', 39.99)
add('Pokémon Mega Evolution—Chaos Rising Booster Bundle', 'bundle', 'Chaos Rising', 39.99)
add('Pokémon Mega Evolution—Perfect Order Booster Bundle', 'bundle', 'Perfect Order', 39.99)
add('Pokémon Mega Evolution—Pitch Black Build & Battle Box', 'bb', 'Pitch Black', 26.99)
add('Pokémon Mega Evolution—Chaos Rising Build & Battle Box', 'bb', 'Chaos Rising', 26.99)
add('Pokémon Mega Evolution—Perfect Order Build & Battle Box', 'bb', 'Perfect Order', 26.99)
for pk, pr in [('Mega Dragonite ex', 29.99), ('Mega Darkrai ex', 29.99), ('Mega Zeraora ex', 29.99)]:
    add(f'Pokémon Mega Forces Tin — {pk}', 'tin', '', pr, poke=pk)
add('Pokémon Mega Greninja ex League Battle Deck', 'leaguedeck', '', 32.99, status='preorder', release='November 13, 2026', poke='Mega Greninja ex')
add('Pokémon Unova Heavy Hitters Premium Collection', 'premium', '', 64.99, status='preorder', release='December 4, 2026')
add('Pokémon Mega Rayquaza ex Premium Tournament Collection', 'premium', '', 74.99, status='preorder', release='February 12, 2027', poke='Mega Rayquaza ex')
add('Pokémon Japanese Special Deck Set MEGA — Feraligatr, Dragonite & Gengar', 'jpdeckset', '', 69.99, status='preorder', release='November 13, 2026')
PF = 'Phantasmal Flames'
add('Pokémon Mega Evolution—Phantasmal Flames Elite Trainer Box', 'etb', PF, 74.99)
add('Pokémon Mega Evolution—Phantasmal Flames Pokémon Center Elite Trainer Box', 'pcetb', PF, 149.99)
ME = 'Mega Evolution'
add('Pokémon Mega Evolution Elite Trainer Box — Mega Lucario', 'etb', ME, 69.99, poke='Mega Lucario')
add('Pokémon Mega Evolution Elite Trainer Box — Mega Gardevoir', 'etb', ME, 69.99, poke='Mega Gardevoir')
add('Pokémon Mega Evolution Pokémon Center Elite Trainer Box — Mega Lucario', 'pcetb', ME, 139.99, poke='Mega Lucario')
add('Pokémon Mega Evolution Pokémon Center Elite Trainer Box — Mega Gardevoir', 'pcetb', ME, 139.99, poke='Mega Gardevoir')

SVETB = [  # set, ETB price, PC ETB price
    ('Black Bolt', 79.99, 159.99), ('White Flare', 79.99, 159.99), ('Destined Rivals', 109.99, 219.99),
    ('Journey Together', 79.99, 149.99), ('Prismatic Evolutions', 119.99, 329.99), ('Surging Sparks', 84.99, 169.99),
    ('Stellar Crown', 69.99, 139.99), ('Shrouded Fable', 74.99, 149.99), ('Twilight Masquerade', 79.99, 149.99),
    ('Temporal Forces', 74.99, 139.99), ('Paldean Fates', 124.99, 259.99), ('151', 139.99, 299.99),
    ('Obsidian Flames', 89.99, 169.99), ('Paldea Evolved', 94.99, 179.99)]
for st, e, pc in SVETB:
    setname = 'Scarlet & Violet—151' if st == '151' else st
    add(f'Pokémon Scarlet & Violet—{st} Elite Trainer Box', 'etb', setname, e)
    add(f'Pokémon Scarlet & Violet—{st} Pokémon Center Elite Trainer Box', 'pcetb', setname, pc)
add('Pokémon Scarlet & Violet Base Set Elite Trainer Box — Koraidon', 'etb', 'Scarlet & Violet Base Set', 84.99, poke='Koraidon')
add('Pokémon Scarlet & Violet Base Set Elite Trainer Box — Miraidon', 'etb', 'Scarlet & Violet Base Set', 84.99, poke='Miraidon')
add('Pokémon Crown Zenith Elite Trainer Box', 'etb', 'Crown Zenith', 109.99)
add('Pokémon Crown Zenith Pokémon Center Elite Trainer Box Plus', 'pcetb', 'Crown Zenith', 299.99)
add('Pokémon 30th Celebration Ultra-Premium Collection Case — 2 Day & 2 Night', 'case_upc', C30, 749.99, status='in',
    id='pokemon-30th-celebration-upc-factory-sealed-case-configuration')
add('Pokémon Mega Charizard X ex Ultra-Premium Collection', 'upc', '', 169.99, poke='Mega Charizard X ex')
add('Pokémon Greninja ex Ultra-Premium Collection', 'upc', '', 139.99, poke='Greninja ex')
add('Pokémon Terapagos ex Ultra-Premium Collection', 'upc', '', 139.99, poke='Terapagos ex')
add('Pokémon Scarlet & Violet—151 Ultra-Premium Collection', 'upc', 'Scarlet & Violet—151', 159.99)
add('Pokémon Sword & Shield Charizard Ultra-Premium Collection', 'upc', '', 299.99, poke='Charizard')
add('Pokémon Arceus VSTAR Ultra-Premium Collection', 'upc', '', 189.99, poke='Arceus VSTAR')
add('Pokémon Celebrations Ultra-Premium Collection', 'upc', 'Celebrations', 319.99)
add('Pokémon Prismatic Evolutions Super-Premium Collection', 'upc', 'Prismatic Evolutions', 189.99)
add('Pokémon Crown Zenith Shiny Zacian Premium Figure Collection', 'figure', 'Crown Zenith', 94.99, poke='Shiny Zacian')
add('Pokémon Crown Zenith Shiny Zamazenta Premium Figure Collection', 'figure', 'Crown Zenith', 94.99, poke='Shiny Zamazenta')
for st, pr in [('Phantasmal Flames', 249.99), ('Mega Evolution', 219.99), ('Destined Rivals', 339.99), ('Journey Together', 249.99),
               ('Surging Sparks', 269.99), ('Stellar Crown', 199.99), ('Twilight Masquerade', 239.99), ('Temporal Forces', 219.99),
               ('Obsidian Flames', 229.99), ('Paldea Evolved', 239.99)]:
    add(f'Pokémon {st} Booster Display Box', 'display', st, pr)
for st, pr in [('Black Bolt', 59.99), ('White Flare', 59.99), ('Prismatic Evolutions', 74.99), ('Destined Rivals', 79.99)]:
    add(f'Pokémon {st} Booster Bundle', 'bundle', st, pr)
add('Pokémon Scarlet & Violet—151 Booster Bundle', 'bundle', 'Scarlet & Violet—151', 74.99)
add('Pokémon Scarlet & Violet—151 Binder Collection', 'binder', 'Scarlet & Violet—151', 64.99)
add('Pokémon Scarlet & Violet—151 Poster Collection', 'poster', 'Scarlet & Violet—151', 49.99)
add('Pokémon Scarlet & Violet—151 Alakazam ex Collection', 'premium', 'Scarlet & Violet—151', 39.99, poke='Alakazam ex')
add('Pokémon Scarlet & Violet—151 Zapdos ex Collection', 'premium', 'Scarlet & Violet—151', 39.99, poke='Zapdos ex')
add('Pokémon Scarlet & Violet—151 Mini Tin Collection', 'minitin', 'Scarlet & Violet—151', 21.99)

JP = [  # name, code, price, packs x cards (None = unknown)
    ('Black Bolt', 'SV11B', 119.99), ('White Flare', 'SV11W', 119.99), ('Battle Partners', 'SV9', 84.99),
    ('Super Electric Breaker', 'SV8', 94.99), ('Paradise Dragona', 'SV7a', 84.99), ('Stellar Miracle', 'SV7', 74.99),
    ('Night Wanderer', 'SV6a', 99.99), ('Mask of Change', 'SV6', 74.99), ('Crimson Haze', 'SV5a', 94.99),
    ('Wild Force', 'SV5K', 84.99), ('Cyber Judge', 'SV5M', 84.99), ('Shiny Treasure ex', 'SV4a', 144.99),
    ('Ancient Roar', 'SV4K', 99.99), ('Future Flash', 'SV4M', 99.99), ('Raging Surf', 'SV3a', 104.99),
    ('Ruler of the Black Flame', 'SV3', 134.99), ('Clay Burst', 'SV2D', 124.99), ('Snow Hazard', 'SV2P', 124.99),
    ('Triplet Beat', 'SV1a', 134.99), ('Violet ex', 'SV1V', 144.99), ('Scarlet ex', 'SV1S', 144.99),
    ('VSTAR Universe', 'S12a', 229.99), ('Lost Abyss', 'S11', 154.99), ('Pokémon GO', 'S10b', 144.99), ('Eevee Heroes', 'S6a', 649.99)]
for st, code, pr in JP:
    add(f'Pokémon Japanese {st} ({code}) Booster Box', 'jpbox', f'{st} (Japanese)' if st in ('Black Bolt', 'White Flare') else st, pr, code=code)

OP = [  # code, title, type, price, status, release
    ('PEB-01', 'The Drawing of Your Dreams Premium Extra Booster', 'opextra', 159.99, 'preorder', 'April 23, 2027'),
    ('OP-19', 'Come In, World Booster Box', 'opbox', 109.99, 'preorder', 'March 5, 2027'),
    ('EB-06', 'East Blue Extra Booster Box', 'opextra', 119.99, 'preorder', 'January 29, 2027'),
    ('OP-18', 'The Dominance of God Booster Box', 'opbox', 109.99, 'preorder', 'November 20, 2026'),
    ('EB-05', 'One Piece Heroines Edition Vol. 2 Extra Booster Box', 'opextra', 139.99, 'in', ''),
    ('OP-17', "The World's Strongest Warriors Booster Box", 'opbox', 114.99, 'in', ''),
    ('OP-16', 'The Time of Battle Booster Box', 'opbox', 114.99, 'in', ''),
    ('OP15-EB04', "Adventure on Kami's Island Booster Box", 'opbox', 119.99, 'in', ''),
    ('OP14-EB04', "The Azure Sea's Seven Booster Box", 'opbox', 119.99, 'in', ''),
    ('OP-13', 'Carrying On His Will Booster Box', 'opbox', 149.99, 'in', ''),
    ('OP-12', 'Legacy of the Master Booster Box', 'opbox', 124.99, 'in', ''),
    ('OP-11', 'A Fist of Divine Speed Booster Box', 'opbox', 134.99, 'in', ''),
    ('OP-10', 'Royal Blood Booster Box', 'opbox', 124.99, 'in', ''),
    ('OP-09', 'Emperors in the New World Booster Box', 'opbox', 249.99, 'in', ''),
    ('OP-08', 'Two Legends Booster Box', 'opbox', 139.99, 'in', ''),
    ('OP-07', '500 Years in the Future Booster Box', 'opbox', 164.99, 'in', ''),
    ('OP-06', 'Wings of the Captain Booster Box', 'opbox', 189.99, 'in', ''),
    ('OP-05', 'Awakening of the New Era Booster Box', 'opbox', 299.99, 'in', ''),
    ('OP-04', 'Kingdoms of Intrigue Booster Box', 'opbox', 169.99, 'in', ''),
    ('OP-03', 'Pillars of Strength Booster Box', 'opbox', 209.99, 'in', ''),
    ('OP-02', 'Paramount War Booster Box', 'opbox', 249.99, 'in', ''),
    ('OP-01', 'Romance Dawn Booster Box', 'opbox', 399.99, 'in', ''),
    ('EB-03', 'One Piece Heroines Edition Extra Booster Box', 'opextra', 169.99, 'in', ''),
    ('EB-02', 'Anime 25th Collection Extra Booster Box', 'opextra', 189.99, 'in', ''),
    ('EB-01', 'Memorial Collection Extra Booster Box', 'opextra', 209.99, 'in', ''),
    ('PRB-02', 'The Best Vol. 2 Premium Booster Box', 'opextra', 169.99, 'in', ''),
    ('PRB-01', 'The Best Premium Booster Box', 'opextra', 279.99, 'in', ''),
    ('ST-38', 'Baroque Works Starter Deck', 'opstarter', 15.99, 'preorder', 'December 19, 2026'),
    ('ST-37', 'The Desert Princess and the Pirates Starter Deck', 'opstarter', 15.99, 'preorder', 'December 18, 2026'),
    ('ST-36', 'Yellow Eustass Captain Kid Starter Deck', 'opstarter', 15.99, 'in', ''),
    ('ST-35', 'Red/Black Sabo Starter Deck', 'opstarter', 15.99, 'in', ''),
    ('ST-34', 'Purple Charlotte Katakuri Starter Deck', 'opstarter', 15.99, 'in', ''),
    ('ST-33', 'Blue Kuzan Starter Deck', 'opstarter', 15.99, 'in', ''),
    ('ST-32', 'Green Roronoa Zoro Starter Deck', 'opstarter', 15.99, 'in', ''),
]
for code, title, typ, pr, status, rel in OP:
    add(f'One Piece {code} — {title}', typ, '', pr, status=status, release=rel, code=code, title=title)

# ---------------------------------------------------------------- added December 2026: gaps against other shops and preorders
START_DEC = len(P)
FF = 'Flowing Fists'   # ME07, English release February 6, 2027 (prereleases from January 23)
FFREL = 'February 6, 2027'
add('Pokémon Mega Evolution—Flowing Fists Elite Trainer Box', 'etb', FF, 49.99, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Pokémon Center Elite Trainer Box', 'pcetb', FF, 59.99, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Booster Display Box', 'display', FF, 161.64, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Booster Bundle', 'bundle', FF, 26.94, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Build & Battle Box', 'bb', FF, 21.99, status='preorder', release='January 23, 2027 (prerelease)')
add('Pokémon Mega Evolution—Flowing Fists Factory-Sealed Booster Case', 'case_display', FF, 969.84, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Factory-Sealed ETB Case', 'case_etb', FF, 499.90, status='preorder', release=FFREL)
add('Pokémon Day 2027 Collection', 'premium', '', 14.99, status='preorder', release='January 29, 2027 (expected)')
add('Pokémon Mega Evolution Booster Bundle', 'bundle', 'Mega Evolution', 26.94)
add('Pokémon Mega Evolution—Phantasmal Flames Booster Bundle', 'bundle', 'Phantasmal Flames', 26.94)
add('Pokémon Mega Evolution—Ascended Heroes Booster Bundle', 'bundle', 'Ascended Heroes', 26.94)
PR_ = 'Paradox Rift'
add('Pokémon Scarlet & Violet—Paradox Rift Elite Trainer Box — Roaring Moon', 'etb', PR_, 137, poke='Roaring Moon')
add('Pokémon Scarlet & Violet—Paradox Rift Elite Trainer Box — Iron Valiant', 'etb', PR_, 136, poke='Iron Valiant')
add('Pokémon Scarlet & Violet—Paradox Rift Pokémon Center Elite Trainer Box', 'pcetb', PR_, 200)
add('Pokémon Paradox Rift Booster Display Box', 'display', PR_, 283)
for st, e in [('Evolving Skies', 470), ('Lost Origin', 195), ('Brilliant Stars', 165), ('Silver Tempest', 158), ('Astral Radiance', 170),
              ('Fusion Strike', 180), ('Chilling Reign', 190), ('Battle Styles', 140), ('Shining Fates', 135), ('Pokémon GO', 95)]:
    add(f'Pokémon Sword & Shield—{st} Elite Trainer Box', 'etb', st if st != 'Pokémon GO' else 'Pokémon GO (English)', e)
for st, pr in [('Evolving Skies', 2225), ('Fusion Strike', 950), ('Lost Origin', 732), ('Brilliant Stars', 561), ('Silver Tempest', 501),
               ('Astral Radiance', 420), ('Battle Styles', 270)]:
    add(f'Pokémon {st} Booster Display Box', 'display', st, pr)
JP2 = [('Shiny Star V', 'S4a', 138), ('VMAX Climax', 'S8b', 211), ('Star Birth', 'S9', 132), ('Battle Region', 'S9a', 80),
       ('Dark Phantasma', 'S10a', 150), ('Incandescent Arcana', 'S11a', 73), ('Paradigm Trigger', 'S12', 135), ('Fusion Arts', 'S8', 270),
       ('Blue Sky Stream', 'S7R', 1628)]
for st, code, pr in JP2:
    add(f'Pokémon Japanese {st} ({code}) Booster Box', 'jpbox', st, pr, code=code)
add('Pokémon Japanese MEGA x MEGA Parade (M7a) Booster Box', 'jpbox', 'MEGA x MEGA Parade', 90, code='M7a', status='preorder',
    release='February 19, 2027 (reported, not yet confirmed)')
OP[:0] = [('OP-20', 'Booster Box', 'opbox', 119.76, 'preorder', 'May–June 2027 (set name and date not yet confirmed by Bandai)'),
          ('PRB-03', 'Premium Booster Box', 'opextra', 170, 'preorder', 'to be announced')]
for code, title, typ, pr, status, rel in OP[:2]:
    add(f'One Piece {code} — {title}', typ, '', pr, status=status, release=rel, code=code, title=title)
for x in P[START_DEC:]: x['added'] = '2026-12'

# ---------------------------------------------------------------- added late December 2026: new releases and Japanese editions
START_DEC2 = len(P)
OPJ = dict(lang='Japanese')
add('One Piece DP-13 — Double Pack Set Vol. 13', 'opdp', '', 11.99, status='new', code='DP-13', title='Double Pack Set Vol. 13')
add('One Piece GC-2026 — Heroines Gift Collection', 'opgift', '', 44.99, status='new', code='GC-2026', title='Heroines Gift Collection')
add('One Piece Illustration Box Vol. 9', 'opillus', '', 22.99, status='new', code='', title='Illustration Box Vol. 9')
add('One Piece Illustration Box Vol. 10', 'opillus', '', 22.99, status='new', code='', title='Illustration Box Vol. 10')
add('One Piece ST-37 — The Desert Princess and the Pirates Starter Deck (Japanese)', 'opstarter', '', 9.35, status='preorder', release='December 19, 2026',
    code='ST-37', title='The Desert Princess and the Pirates Starter Deck', **OPJ)
add('One Piece ST-38 — Baroque Works Starter Deck (Japanese)', 'opstarter', '', 9.35, status='preorder', release='December 19, 2026',
    code='ST-38', title='Baroque Works Starter Deck', **OPJ)
add('One Piece Premium Card Collection — 6 Assort Vol. 2 (Japanese)', 'opcoll', '', 10.78, status='preorder',
    release='early 2027 (Premium Bandai preorders January 8–17, 2027)', code='', title='Premium Card Collection 6 Assort Vol. 2', **OPJ)
add('One Piece Playmat & Card Set — Luffy & Bonney (Japanese)', 'opmat', '', 30.91, status='preorder',
    release='early 2027 (Premium Bandai preorders January 8–17, 2027)', code='', title='Playmat & Card Set Luffy & Bonney', **OPJ)
add("Pokémon Valentine's Box (2027)", 'valentine', '', 14.99, status='preorder', release='January 15, 2027')
add('Pokémon Wonderful Waters Mini Tin', 'minitin', '', 9.99, status='preorder', release='January 29, 2027 (UK; US March 6, 2027)')
add('Pokémon Wonderful Waters Mini Tin Display — 10 Tins', 'minitin_display', '', 99.90, status='preorder', release='January 29, 2027 (UK)')
add('One Piece EB-06 — East Blue Extra Booster Box (Japanese)', 'opextra', '', 37.65, status='preorder', release='January 30, 2027',
    code='EB-06', title='East Blue Extra Booster Box', **OPJ)
add('Pokémon Mega Evolution—Flowing Fists Sleeved Booster Pack', 'sleeved', FF, 4.49, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists 18-Pack Half Booster Display', 'half_display', FF, 80.82, status='preorder', release=FFREL)
add('Pokémon Mega Evolution—Flowing Fists Single-Pack Blister — Tynamo', 'blister1', FF, 4.99, status='preorder', release=FFREL, poke='Tynamo')
add('Pokémon Mega Evolution—Flowing Fists 3-Pack Blister — Wimpod', 'blister3', FF, 14.99, status='preorder', release=FFREL, poke='Wimpod')
add('Pokémon Mega Evolution—Flowing Fists Premium Checklane Blister — Bastiodon', 'pchecklane', FF, 9.99, status='preorder', release=FFREL, poke='Bastiodon')
add('Pokémon Mega Evolution—Flowing Fists Premium Checklane Blister — Primarina', 'pchecklane', FF, 9.99, status='preorder', release=FFREL, poke='Primarina')
add('Pokémon Mega Evolution—Flowing Fists Checklane Blister — Charcadet & Armarouge', 'checklane2', FF, 6.99, status='preorder', release=FFREL, poke='Charcadet & Armarouge')
add('Pokémon Mega Evolution—Flowing Fists Checklane Blister — Type: Null & Silvally', 'checklane2', FF, 6.99, status='preorder', release=FFREL, poke='Type: Null & Silvally')
add('One Piece OP-19 — Come In, World Booster Box (Japanese)', 'opbox', '', 37.65, status='preorder', release='February 27, 2027',
    code='OP-19', title='Come In, World Booster Box', **OPJ)
add('One Piece 4th Anniversary Set (Japanese)', 'opanniv', '', 122.22, status='preorder',
    release='February 2027 (first batch; second batch May 2027)', code='', title='4th Anniversary Set', **OPJ)
add('Pokémon Japanese MEGA Attack Special Set', 'jpspecial', '', 25.88, status='preorder', release='March 19, 2027')
add('One Piece PEB-01 — The Drawing of Your Dreams Premium Extra Booster Box (Japanese)', 'opextra', '', 199, status='preorder', release='April 24, 2027',
    code='PEB-01', title='The Drawing of Your Dreams Premium Extra Booster Box', **OPJ)
for st in ['Magma Heartbeat', 'Lightning Impact', 'Aurora Ripples']:
    add(f'Pokémon Japanese {st} Booster Box', 'jpbox', st, 45.10, status='preorder', release='May 21, 2027', code='')
for pk in ['Decidueye', 'Blaziken', 'Dondozo', 'Dedenne', 'Alcremie', 'Lucario']:
    add(f'Pokémon Japanese ex★ Battle Start Deck — {pk}', 'jpstarter', '', 11.76, status='preorder', release='May 21, 2027', poke=pk)
for x in P[START_DEC2:]: x['added'] = '2026-12b'

# ---------------------------------------------------------------- facts per set
ERA = {}
for s in ['Delta Reign', 'Pitch Black', 'Chaos Rising', 'Perfect Order', 'Ascended Heroes', 'Phantasmal Flames', 'Mega Evolution']: ERA[s] = 'Mega Evolution'
for s in ['Black Bolt', 'White Flare', 'Destined Rivals', 'Journey Together', 'Prismatic Evolutions', 'Surging Sparks', 'Stellar Crown',
          'Shrouded Fable', 'Twilight Masquerade', 'Temporal Forces', 'Paldean Fates', 'Scarlet & Violet—151', 'Obsidian Flames',
          'Paldea Evolved', 'Scarlet & Violet Base Set']: ERA[s] = 'Scarlet & Violet'
for s in ['Crown Zenith', 'Celebrations']: ERA[s] = 'Sword & Shield'
ERA['30th Celebration'] = 'Mega Evolution'
ERA['Flowing Fists'] = 'Mega Evolution'; ERA['Paradox Rift'] = 'Scarlet & Violet'
for s in ['Evolving Skies', 'Lost Origin', 'Brilliant Stars', 'Silver Tempest', 'Astral Radiance', 'Fusion Strike', 'Chilling Reign',
          'Battle Styles', 'Shining Fates', 'Pokémon GO (English)']: ERA[s] = 'Sword & Shield'
ETB_PACKS = {s: 9 for s in ['Black Bolt', 'White Flare', 'Destined Rivals', 'Journey Together', 'Prismatic Evolutions', 'Surging Sparks',
             'Stellar Crown', 'Shrouded Fable', 'Twilight Masquerade', 'Temporal Forces', 'Paldean Fates', 'Scarlet & Violet—151',
             'Obsidian Flames', 'Paldea Evolved', 'Scarlet & Violet Base Set', 'Phantasmal Flames', 'Mega Evolution']}
ETB_PACKS['Crown Zenith'] = 10
ETB_PACKS.update({'Flowing Fists': 9, 'Paradox Rift': 9, 'Shining Fates': 10, 'Pokémon GO (English)': 10})
ETB_PACKS.update({s: 8 for s in ['Evolving Skies', 'Lost Origin', 'Brilliant Stars', 'Silver Tempest', 'Astral Radiance', 'Fusion Strike', 'Chilling Reign', 'Battle Styles']})
HIGH_CLASS = {'Shiny Treasure ex', 'VSTAR Universe', 'Shiny Star V', 'VMAX Climax'}
JP_PACKS = {'VMAX Climax': '10 packs of 11 cards', 'MEGA x MEGA Parade': '10-card packs (box size to be confirmed)',
            'Magma Heartbeat': '5-card packs (box size to be confirmed)', 'Lightning Impact': '5-card packs (box size to be confirmed)', 'Aurora Ripples': '5-card packs (box size to be confirmed)'}   # Japanese high-class sets: 10 packs of 10 cards

# what each December 2026 set is, for the product descriptions (only the products added in December use these)
SET_FACTS = {
 'Flowing Fists': "Flowing Fists (ME07) is the seventh main English expansion of the Pokémon TCG Mega Evolution series. It releases on February 6, 2027, with prerelease events from January 23, 2027.",
 'Paradox Rift': "Paradox Rift (November 2023) is the Scarlet & Violet expansion that introduced the Ancient and Future Paradox Pokémon, led by Roaring Moon ex and Iron Valiant ex. Its cards first appeared in Japan in Ancient Roar and Future Flash.",
 'Evolving Skies': "Evolving Skies (August 2021) is the most sought-after English Sword & Shield set: Eevee's evolutions as Pokémon V and VMAX, Dragon-type Pokémon such as Rayquaza VMAX, and alternate-art cards like Umbreon VMAX that are among the most valuable modern cards.",
 'Lost Origin': "Lost Origin (September 2022) is built around Giratina VSTAR and the Lost Zone, with a Trainer Gallery subset of character art. Its cards first appeared in Japan in Lost Abyss.",
 'Brilliant Stars': "Brilliant Stars (February 2022) introduced Pokémon VSTAR to the English game, led by Charizard VSTAR and Arceus VSTAR, along with the first Trainer Gallery subset. Its cards first appeared in Japan in Star Birth.",
 'Silver Tempest': "Silver Tempest (November 2022) is headlined by Lugia VSTAR, whose alternate-art card is one of the most valuable of the Sword & Shield era. Its cards first appeared in Japan in Paradigm Trigger.",
 'Astral Radiance': "Astral Radiance (May 2022) brought the Hisui region of Pokémon Legends: Arceus to the TCG, with Origin Forme Dialga VSTAR and Origin Forme Palkia VSTAR and the first Radiant Pokémon.",
 'Fusion Strike': "Fusion Strike (November 2021) is the largest English Sword & Shield expansion, led by Mew VMAX and Gengar VMAX and the Fusion Strike battle style. Its cards first appeared in Japan in Fusion Arts.",
 'Chilling Reign': "Chilling Reign (June 2021) features Ice Rider and Shadow Rider Calyrex VMAX and the Galarian legendary birds, with alternate-art cards that collectors still chase.",
 'Battle Styles': "Battle Styles (March 2021) introduced Single Strike and Rapid Strike Pokémon, led by Single Strike Urshifu VMAX and Rapid Strike Urshifu VMAX.",
 'Shining Fates': "Shining Fates (February 2021) is a Sword & Shield special set with a Shiny Vault of shiny Pokémon, including Shiny Charizard VMAX. Special sets have no booster boxes, so the Elite Trainer Box is the main way to open it.",
 'Pokémon GO (English)': "Pokémon TCG: Pokémon GO (July 2022) is the English special set based on the Pokémon GO mobile game, with Radiant Charizard, Mewtwo VSTAR and Mewtwo V-UNION. Special sets have no booster boxes, so the Elite Trainer Box is the main way to open it.",
 'Shiny Star V': "Shiny Star V (S4a, 2020) is the Japanese high-class set of shiny Pokémon, including Shiny Charizard VMAX. Its cards reached English in Shining Fates.",
 'VMAX Climax': "VMAX Climax (S8b, 2021) is the Japanese high-class set that celebrated Pokémon VMAX, with Character Rare cards pairing Pokémon with their Trainers. Each box holds 10 packs of 11 cards.",
 'Star Birth': "Star Birth (S9, 2022) introduced Pokémon VSTAR in Japan, led by Charizard VSTAR and Arceus VSTAR. Its cards reached English in Brilliant Stars.",
 'Battle Region': "Battle Region (S9a, 2022) is a Japanese Sword & Shield expansion whose cards reached English in Astral Radiance.",
 'Dark Phantasma': "Dark Phantasma (S10a, 2022) is a Japanese Sword & Shield expansion whose cards reached English in Lost Origin.",
 'Incandescent Arcana': "Incandescent Arcana (S11a, 2022) is a Japanese Sword & Shield expansion whose cards reached English in Silver Tempest.",
 'Paradigm Trigger': "Paradigm Trigger (S12, 2022) is the Japanese Sword & Shield set led by Lugia VSTAR. Its cards reached English in Silver Tempest.",
 'Fusion Arts': "Fusion Arts (S8, 2021) is the Japanese Sword & Shield set led by Mew VMAX and the Fusion Strike battle style. Its cards reached English in Fusion Strike.",
 'Blue Sky Stream': "Blue Sky Stream (S7R, 2021) is the Japanese set of Dragon-type Pokémon led by Rayquaza VMAX. Its alternate-art cards reached English in Evolving Skies, and sealed boxes are among the most valuable Japanese boxes of the era.",
 'MEGA x MEGA Parade': "MEGA x MEGA Parade (M7a) is the next Japanese high-class pack of the Mega Evolution series. It is reported for February 19, 2027 at ¥550 per 10-card pack; Pokémon has not yet confirmed the date or the box contents.",
}
# notes for single products
ABOUT = {
 'Pokémon Mega Evolution—Flowing Fists Elite Trainer Box': "The standard Flowing Fists Elite Trainer Box holds 9 booster packs and a Riolu promo card, with the usual sleeves, Energy, dice and storage box. US retail price: $49.99.",
 'Pokémon Mega Evolution—Flowing Fists Pokémon Center Elite Trainer Box': "The Pokémon Center edition has the same contents as the standard Flowing Fists ETB plus 2 extra booster packs, 11 in all. Pokémon Center is its only retailer; its US retail price is $59.99.",
 'Pokémon Mega Evolution—Flowing Fists Booster Display Box': "36 Flowing Fists booster packs, US retail price $161.64. Order a full 6-box case for the lowest price per box.",
 'Pokémon Mega Evolution—Flowing Fists Booster Bundle': "6 Flowing Fists booster packs, US retail price $26.94.",
 'Pokémon Mega Evolution—Flowing Fists Build & Battle Box': "Build & Battle Boxes are sold first at Flowing Fists prerelease events from January 23, 2027. US retail price: $21.99.",
 'Pokémon Day 2027 Collection': "Each year Pokémon releases a Pokémon Day collection to mark the anniversary of the first Pokémon games, celebrated on February 27. The 2027 collection is expected on January 29, 2027; its contents and price are still to be confirmed, so the final contents may differ from earlier years'.",
 'Pokémon Mega Evolution Booster Bundle': "6 booster packs from the first English Mega Evolution expansion, the set that brought Mega Evolution back to the Pokémon TCG in 2025.",
 'Pokémon Mega Evolution—Phantasmal Flames Booster Bundle': "6 Phantasmal Flames booster packs, the Mega Evolution expansion headlined by Mega Charizard X ex.",
 'Pokémon Mega Evolution—Ascended Heroes Booster Bundle': "6 Ascended Heroes booster packs. Ascended Heroes is a special Mega Evolution set with no booster box, so bundles and the Elite Trainer Box are the main ways to open it.",
 'One Piece OP-20 — Booster Box': "OP-20 is the next main English One Piece Card Game booster set after OP-19. Retailers expect it in May or June 2027; Bandai has not yet confirmed its name or date. Main One Piece booster boxes hold 24 packs of 12 cards.",
 'One Piece PRB-03 — Premium Booster Box': "PRB-03 is the third One Piece Card Game Premium Booster, after The Best (PRB-01) and The Best Vol. 2 (PRB-02). Premium boosters reprint popular cards with new foil and alternate-art treatments. The English release date is still to be announced.",
}
# late December 2026 additions: what each new set and product is (sources: Bandai, Pokémon and retailer announcements, December 2026)
EXSTAR = ("{s} ({jp}) is one of the three Japanese expansions that launch the Pokémon TCG ex★ series on May 21, 2027, alongside {o}. "
          "Packs cost ¥230 for 5 cards, after the Japanese price rise for May 2027 products; the box size is still to be confirmed (Japanese expansion boxes usually hold 30 packs).")
for st, jp, o in [('Magma Heartbeat', 'ex★ 拡張パック「マグマの鼓動」', 'Lightning Impact and Aurora Ripples'),
                  ('Lightning Impact', 'ex★ 拡張パック「イナズマの衝撃」', 'Magma Heartbeat and Aurora Ripples'),
                  ('Aurora Ripples', 'ex★ 拡張パック「オーロラの波紋」', 'Magma Heartbeat and Lightning Impact')]:
    SET_FACTS[st] = EXSTAR.format(s=st, jp=jp, o=o)
FFPROMO = {'Tynamo': 'a Tynamo promo card', 'Wimpod': 'a Wimpod promo card and a coin',
           'Bastiodon': 'Shieldon, Bastiodon and Antique Armor Fossil promo cards and an Eevee coin',
           'Primarina': 'Popplio, Brionne and Primarina promo cards and an Eevee coin',
           'Charcadet & Armarouge': 'Charcadet and Armarouge promo cards and an Eevee coin',
           'Type: Null & Silvally': 'Type: Null and Silvally promo cards and an Eevee coin'}
JPDECK = "Japanese ex★ Battle Start Decks are ready-to-play 60-card decks that launch with the ex★ series on May 21, 2027, six decks in all: Decidueye, Blaziken, Dondozo, Dedenne, Alcremie and Lucario. Japanese retail price: ¥1,800 each."
ABOUT.update({
 'One Piece DP-13 — Double Pack Set Vol. 13': "Double Pack Set Vol. 13 (DP-13) holds 2 sealed OP-18 The Dominance of God booster packs and 1 DON!! card (one of two designs), in packaging that doubles as a card case. English, released November 20, 2026; US retail price $11.99.",
 'One Piece GC-2026 — Heroines Gift Collection': "The Heroines Gift Collection (GC-2026) holds 2 sealed EB-05 One Piece Heroines Edition Vol. 2 booster packs, 10 promo cards (one of each of ten designs) and 70 card sleeves. English, released November 20, 2026; US retail price $44.99.",
 'One Piece Illustration Box Vol. 9': "Illustration Box Vol. 9 holds 2 sealed OP-17 booster packs, 2 sealed OP-18 booster packs and 2 promo cards. English, released December 4, 2026 (December 11 in the US); US retail price $22.99.",
 'One Piece Illustration Box Vol. 10': "Illustration Box Vol. 10 holds 2 sealed OP-17 booster packs, 2 sealed OP-18 booster packs and 2 promo cards of Shanks and Benn Beckman. English, released December 4, 2026 (December 11 in the US); US retail price $22.99.",
 'One Piece ST-37 — The Desert Princess and the Pirates Starter Deck (Japanese)': "ST-37 is the red and blue Japanese starter deck built around Nefeltari Vivi. It releases in Japan on December 19, 2026 at ¥1,430. The English edition is a separate product.",
 'One Piece ST-38 — Baroque Works Starter Deck (Japanese)': "ST-38 is the blue and black Japanese starter deck built around Baroque Works. It releases in Japan on December 19, 2026 at ¥1,430. The English edition is a separate product.",
 'One Piece Premium Card Collection — 6 Assort Vol. 2 (Japanese)': "Premium Card Collection -6 assort vol.2- holds 6 special-art cards, one of each design, with characters such as Luffy, Sanji, Shirahoshi and Queen, and a card booklet. It's a Bandai Card Games Fest 26-27 product, sold in Japan through Premium Bandai at ¥1,650.",
 'One Piece Playmat & Card Set — Luffy & Bonney (Japanese)': "The Playmat & Card Set -Luffy & Bonney- holds an official playmat with Luffy and Bonney artwork and 1 card. It's a Bandai Card Games Fest 26-27 product; Japanese advance sales on Premium Bandai run January 8–17, 2027, at ¥4,730.",
 'One Piece EB-06 — East Blue Extra Booster Box (Japanese)': "EB-06 East Blue is a Japanese One Piece Card Game extra booster set. It releases in Japan on January 30, 2027: 24 packs of 6 cards at ¥240 a pack. The English edition is a separate product.",
 'One Piece OP-19 — Come In, World Booster Box (Japanese)': "OP-19 Come In, World is the nineteenth main Japanese One Piece Card Game booster set. It releases in Japan on February 27, 2027: 24 packs of 6 cards at ¥240 a pack. The English edition is a separate product.",
 'One Piece 4th Anniversary Set (Japanese)': "The One Piece Card Game 4th Anniversary Set holds 9 promo cards, including special Shanks and Nami cards, 70 card sleeves, a playmat and a card case. It was sold in Japan by Premium Bandai lottery at ¥18,700, so stock is limited. The first batch ships in February 2027 and the second in May 2027.",
 'One Piece PEB-01 — The Drawing of Your Dreams Premium Extra Booster Box (Japanese)': "PEB-01 The Drawing of Your Dreams is the first One Piece Card Game Premium Extra Booster. Every card is foil, in 8-card packs at ¥440 a pack. It releases in Japan on April 24, 2027; the number of packs per box is still to be confirmed. The English edition is a separate product.",
 "Pokémon Valentine's Box (2027)": "The 2027 Valentine's Box holds 20 Collect & Share booster packs of 3 cards, To/From sticker sheets, 3 more sticker sheets and a mailbox for swapping cards. English, releasing January 15, 2027; US retail price $14.99. A display holds 6 boxes.",
 'Pokémon Wonderful Waters Mini Tin': "Each Wonderful Waters mini tin holds 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card. There are five tin designs, and their five art cards join into one water scene. English, releasing January 29, 2027 in the UK and March 6, 2027 in the US; US retail price $9.99, UK £12.99. Tins ship in assorted designs.",
 'Pokémon Wonderful Waters Mini Tin Display — 10 Tins': "A sealed counter display of 10 Wonderful Waters mini tins, in the distributor's assortment of the five designs. Each tin holds 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card, and the five art cards join into one scene. English, releasing January 29, 2027 in the UK.",
 'Pokémon Mega Evolution—Flowing Fists Sleeved Booster Pack': "US retail price: $4.49 a pack.",
 'Pokémon Mega Evolution—Flowing Fists 18-Pack Half Booster Display': "18 Flowing Fists booster packs in a half-size counter display, the same packs as the full 36-pack booster box. US retail value: $80.82 (18 × $4.49).",
 'Pokémon Mega Evolution—Flowing Fists 3-Pack Blister — Wimpod': "US retail price: $14.99.",
 'Pokémon Mega Evolution—Flowing Fists Checklane Blister — Charcadet & Armarouge': "In the US this blister is sold at Target.",
 'Pokémon Mega Evolution—Flowing Fists Checklane Blister — Type: Null & Silvally': "In the US this blister is sold at Target.",
 'Pokémon Japanese MEGA Attack Special Set': "The MEGA Attack Special Set is a Japanese Mega Evolution special set with booster packs and promo cards, releasing in Japan on March 19, 2027 at ¥3,960. Its full contents are still to be announced.",
})
for pk in ['Decidueye', 'Blaziken', 'Dondozo', 'Dedenne', 'Alcremie', 'Lucario']: ABOUT[f'Pokémon Japanese ex★ Battle Start Deck — {pk}'] = JPDECK
NEW_TAGS = ('2026-12', '2026-12b')
ART_VARIES = {'Evolving Skies', 'Chilling Reign', 'Battle Styles'}   # sets whose ETBs were printed in more than one design

def setlabel(s): return '151' if s == 'Scarlet & Violet—151' else s.replace(' (Japanese)', '').replace(' (English)', '')

TYPES = {  # type: (category, weight kg, sku code, label)
 'etb': ('etb', 0.95, 'ETB', 'Elite Trainer Box'), 'pcetb': ('etb', 1.3, 'PCETB', 'Pokémon Center Elite Trainer Box'),
 'case_etb': ('etb', 10.0, 'ETBC', 'Elite Trainer Box case'), 'display': ('boxes', 0.75, 'BD', 'booster display box'),
 'bundle': ('boxes', 0.3, 'BB', 'booster bundle'), 'sleeved': ('boxes', 0.04, 'SBP', 'sleeved booster pack'),
 'loose': ('boxes', 0.03, 'BP', 'booster pack'), 'case_display': ('boxes', 5.0, 'BDC', 'booster box case'),
 'jpbox': ('boxes', 0.45, 'JBB', 'Japanese booster box'), 'bb': ('premium', 0.35, 'BNB', 'Build & Battle Box'),
 'blister3': ('premium', 0.15, 'BL3', '3-pack blister'), 'blister2': ('premium', 0.12, 'BL2', '2-pack blister'),
 'checklane': ('premium', 0.06, 'CLB', 'checklane blister'), 'pchecklane': ('premium', 0.1, 'PCLB', 'premium checklane blister'),
 'upc': ('premium', 2.0, 'UPC', 'Ultra-Premium Collection'), 'case_upc': ('premium', 8.0, 'UPCC', 'Ultra-Premium Collection case'),
 'premium': ('premium', 0.8, 'PC', 'premium collection'), 'figure': ('premium', 0.9, 'FIG', 'figure collection'),
 'binder': ('premium', 0.9, 'BIN', 'binder collection'), 'poster': ('premium', 0.6, 'POS', 'poster collection'),
 'tin': ('premium', 0.35, 'TIN', 'tin'), 'minitin': ('premium', 0.12, 'MT', 'mini tin'),
 'deck': ('premium', 0.3, 'DK', 'battle deck'), 'leaguedeck': ('premium', 0.5, 'LBD', 'League Battle Deck'),
 'jpdeckset': ('premium', 0.8, 'JDS', 'Japanese special deck set'),
 'opbox': ('onepiece', 0.7, 'OPB', 'booster box'), 'opextra': ('onepiece', 0.6, 'OPX', 'booster box'),
 'opstarter': ('onepiece', 0.18, 'OPS', 'starter deck'),
 'opdp': ('onepiece', 0.08, 'OPDP', 'double pack set'), 'opgift': ('onepiece', 0.6, 'OPGC', 'gift collection'),
 'opillus': ('onepiece', 0.3, 'OPIB', 'illustration box'), 'opcoll': ('onepiece', 0.1, 'OPCC', 'premium card collection'),
 'opmat': ('onepiece', 0.5, 'OPPM', 'playmat and card set'), 'opanniv': ('onepiece', 1.2, 'OPAS', 'anniversary set'),
 'valentine': ('premium', 0.4, 'VAL', "Valentine's box"), 'minitin_display': ('premium', 1.4, 'MTD', 'mini tin display'),
 'half_display': ('boxes', 0.45, 'HBD', 'half booster display'), 'blister1': ('premium', 0.05, 'BL1', 'single-pack blister'),
 'checklane2': ('premium', 0.07, 'CLB2', 'checklane blister'), 'jpspecial': ('premium', 0.5, 'JSP', 'Japanese special set'),
 'jpstarter': ('premium', 0.25, 'JST', 'Japanese Battle Start Deck'),
}
JP_TYPES = ('jpbox', 'jpdeckset', 'jpspecial', 'jpstarter')
def lang_of(p): return p.get('lang') or ('Japanese' if p['typ'] in JP_TYPES else 'English')

# ---------------------------------------------------------------- pricing (wholesale)
# Products still in print are priced from their US retail price (MSRP) at wholesale level; out-of-print
# products have no wholesale channel, so they sit 15% under the market estimates in the list above.
IN_PRINT_SETS = {'Delta Reign', 'Pitch Black', 'Chaos Rising', 'Perfect Order', 'Phantasmal Flames', 'Mega Evolution', '30th Celebration'}
IN_PRINT_NAMES = ('Mega Forces Tin', 'Mega Greninja ex League Battle Deck', 'Unova Heavy Hitters', 'Mega Rayquaza ex Premium Tournament',
                  'Mega Charizard X ex Ultra-Premium', 'Greninja ex Ultra-Premium')
OP_IN_PRINT = ('OP-13', 'OP14', 'OP15', 'OP-16', 'OP-17', 'OP-18', 'OP-19', 'EB-05', 'EB-06', 'ST-')
MSRP = {'etb': 49.99, 'pcetb': 59.99, 'display': 161.64, 'bundle': 26.94, 'bb': 21.99, 'sleeved': 4.49, 'loose': 4.49,
        'blister3': 14.99, 'checklane': 4.99, 'pchecklane': 9.99, 'case_display': 6 * 161.64, 'case_etb': 10 * 49.99,
        'upc': 119.99, 'figure': 29.99, 'binder': 29.99, 'poster': 19.99, 'minitin': 9.99, 'blister2': 9.99, 'deck': 14.99,
        'leaguedeck': 29.99, 'tin': 26.99, 'opbox': 24 * 4.49, 'opextra': 24 * 4.49, 'opstarter': 11.99}
PREMIUM_MSRP = {'Ditto Premium': 39.99, 'Knock Out': 14.99, 'Unova Heavy Hitters': 49.99, 'Premium Tournament': 59.99}
WHOLESALE = {'display': 0.70, 'case_display': 0.68, 'case_etb': 0.72, 'pcetb': 0.90, 'upc': 0.80, 'opbox': 0.72, 'opextra': 0.72}
UNDER_MARKET = 0.85

def in_print(p):
    if p['typ'] in ('opbox', 'opextra', 'opstarter'): return p.get('code', '').startswith(OP_IN_PRINT)
    if p['typ'] in ('jpbox', 'jpdeckset', 'case_upc'): return False
    return p['set'] in IN_PRINT_SETS or any(k in p['name'] for k in IN_PRINT_NAMES)

def wholesale_price(p):
    if in_print(p):
        msrp = MSRP.get(p['typ'])
        if p['typ'] == 'premium': msrp = next((v for k, v in PREMIUM_MSRP.items() if k in p['name']), None)
        if msrp: return nice(msrp * WHOLESALE.get(p['typ'], 0.75)), 'wholesale'
    return nice(p['price'] * UNDER_MARKET), 'under market'

def nice(x):
    if x < 10: return round(math.floor((x + 0.01) * 10) / 10 - 0.01, 2)   # 6.39, 5.49 …
    return math.floor(x * 2) / 2 - 0.01        # 52.49, 52.99 …

def ladder(p):   # gentle bulk tiers: prices already sit at wholesale level
    if p < 15:  tiers = [(1, 1), (10, .95), (36, .92), (100, .88)]
    elif p < 300: tiers = [(1, 1), (4, .97), (6, .95), (10, .93), (24, .90)]
    else: tiers = [(1, 1), (2, .98), (4, .96), (6, .94)]
    return [[q, p if f == 1 else nice(p * f)] for q, f in tiers]

def clean_name(n): return n
def short(n):  # name without the brand prefix, for titles
    if n.startswith('Pokémon Day'): return n
    return re.sub(r'^Pokémon (Mega Evolution—|Scarlet & Violet—)?', '', n)

SHIP = 'Ships worldwide from Japan with tracking.'
BULK = 'Buying for a shop or a break? The unit price drops at each bulk tier on this page, applied automatically.'

def desc(p):
    t, s, n = p['typ'], p['set'], p['name']; sl = setlabel(s) if s else ''
    era = ERA.get(s, ''); poke = p.get('poke', '')
    era_txt = f' from the Pokémon TCG {era} series' if era else ''
    pre = f"\n\nThis is a preorder: it ships as soon as stock arrives (release {p['release'].replace(' (', ', ').rstrip(')') if '(' in p['release'] else p['release']}). Preorders are invoiced when stock is allocated, not when you order." if p.get('status') == 'preorder' else ''
    if t == 'etb':
        k = ETB_PACKS.get(s)
        lead = f"The English {sl} Elite Trainer Box{' featuring ' + poke if poke else ''}{era_txt}: {str(k) + ' ' if k else ''}{sl} booster packs plus everything a player needs, in a collector's storage box. Factory sealed."
        body = (f"An Elite Trainer Box (ETB) is the complete way to open {sl}: booster packs plus sleeves, Energy cards and dice to build and play a deck. "
                "It's one of the best-selling Pokémon products for card shops and online stores, and a favourite gift.\n\n"
                f"- {str(k) + ' ' if k else ''}{sl} booster packs\n- 65 card sleeves and 45 Pokémon TCG Energy cards\n- Player's guide, damage-counter dice, a coin-flip die and condition markers\n"
                "- Collector's box with dividers to store your cards\n- English edition, factory sealed")
    elif t == 'pcetb':
        lead = (f"The Pokémon Center exclusive version of the {sl} Elite Trainer Box{' featuring ' + poke if poke else ''}: more booster packs than the standard ETB, "
                "a Pokémon Center exclusive promo card, and the usual sleeves, Energy, dice and storage box. English, factory sealed.")
        body = (f"Pokémon Center Elite Trainer Boxes are sold only through the official Pokémon Center, which makes them the most collected version of each ETB. "
                f"The {sl} Pokémon Center ETB keeps everything in the regular box and adds extra booster packs and an exclusive promo, so it's a favourite to open and to keep sealed.\n\n"
                f"- {sl} booster packs (11 in most Pokémon Center ETBs, compared with 9 in the standard box)\n- Pokémon Center exclusive promo card\n- Card sleeves, Pokémon TCG Energy cards, player's guide, dice and condition markers\n"
                "- Collector's storage box\n- English edition, factory sealed")
    elif t == 'display':
        lead = f"A factory-sealed English {sl} booster display box{era_txt}: 36 {sl} booster packs, the best-value way to open the set or stock it by the pack."
        body = (f"A booster display box (booster box) is how card shops sell {sl} packs at the counter, and how collectors open a set for the best chance at its chase cards. "
                f"Each pack holds 10 cards.\n\n- 36 {sl} booster packs, 10 cards each\n- Factory-sealed display box\n- English edition")
    elif t == 'bundle':
        lead = f"The English {sl} Booster Bundle: 6 {sl} booster packs in one sealed bundle, a simple way to open the set without buying a full box."
        body = (f"Booster bundles are a steady seller for shops and a popular gift. Each bundle holds 6 sealed {sl} booster packs.\n\n- 6 {sl} booster packs\n- English edition, factory sealed")
    elif t == 'bb':
        lead = f"The {sl} Build & Battle Box: a ready-to-play deck, 4 {sl} booster packs and a foil promo card. English, factory sealed."
        body = (f"Build & Battle Boxes are made for prerelease events and new players: open the packs, add the cards to the 40-card deck inside and play straight away. "
                f"Tournament organizers buy them in bulk for {sl} events.\n\n- 4 {sl} booster packs\n- 40-card deck to build on\n- 1 foil promo card\n- Deck-building guide\n- English edition, factory sealed")
    elif t == 'sleeved':
        lead = f"One English {sl} booster pack in a protective artwork sleeve, factory sealed."
        body = f"Sleeved booster packs are the classic counter display item for card shops. Each holds one sealed {sl} booster pack of 10 cards.\n\n- 1 {sl} booster pack in an artwork sleeve\n- English edition"
    elif t == 'loose':
        lead = f"A single sealed English {sl} booster pack{' from the Pokémon TCG ' + era + ' series' if era else ''}."
        body = f"Loose booster packs are great for pack-opening streams, prize support and filling out orders. Each pack is factory sealed.\n\n- 1 sealed {sl} booster pack\n- English edition"
    elif t == 'blister3':
        pr_ = f'foil {poke} promo card' if poke else 'foil promo card'
        lead = f"The {sl} 3-Pack Blister{' with ' + poke if poke else ''}: 3 {sl} booster packs with a {pr_} and a coin, factory sealed. English."
        body = f"3-pack blisters are a popular peg item for shops and a low-cost way to open a few packs.\n\n- 3 {sl} booster packs\n- 1 {pr_}\n- 1 coin\n- English edition"
    elif t == 'checklane':
        lead = f"The {sl} Checklane Blister: a sealed {sl} booster pack with a Pokémon coin. English."
        body = f"Checklane blisters are the classic impulse buy next to the till.\n\n- 1 {sl} booster pack\n- 1 Pokémon coin\n- English edition"
    elif t == 'pchecklane':
        lead = f"The {sl} Premium Checklane Blister with {poke}: {sl} booster packs, a foil {poke} promo card and a coin. English, factory sealed."
        nn = sum(1 for q in P if q['typ'] == 'pchecklane' and q['set'] == s); nw = {2: 'two', 3: 'three', 4: 'four'}.get(nn, str(nn))
        if poke in FFPROMO:
            lead = f"The {sl} Premium Checklane Blister with {poke}: a {sl} booster pack, {FFPROMO[poke]}. English, factory sealed."
            body = (f"One of {nw} Premium Checklane Blisters for {sl}, this one featuring {poke}. A popular peg item, and collectors buy {'both' if nn == 2 else 'all ' + nw} for the promo cards.\n\n"
                    f"- 1 {sl} booster pack\n- " + FFPROMO[poke].replace(' and an Eevee coin', '').replace(' promo cards', ' promo cards') + "\n- Eevee coin\n- English edition")
        else:
            body = f"One of {nw} Premium Checklane Blisters for {sl}, this one featuring {poke}. A popular peg item, and collectors buy all {nw} for the promo cards.\n\n- {sl} booster packs\n- Foil {poke} promo card\n- Coin\n- English edition"
    elif t == 'case_display':
        lead = f"A factory-sealed case of 6 English {sl} booster display boxes: 216 booster packs in the original distributor carton."
        body = (f"The best price per pack for {sl}. A sealed case is how shops stock a new release and how breakers buy for streams.\n\n"
                f"- 6 sealed {sl} booster display boxes\n- 36 packs per box, 216 packs in total\n- Original sealed case\n- English edition")
    elif t == 'case_etb':
        lead = f"A factory-sealed case of 10 English {sl} Elite Trainer Boxes, in the original distributor carton."
        body = f"The lowest price per {sl} ETB for shops and resellers.\n\n- 10 sealed {sl} Elite Trainer Boxes\n- Original sealed case\n- English edition"
    elif t == 'case_upc':
        lead = f"A factory-sealed case of 4 English {sl} Ultra-Premium Collections: 2 Day and 2 Night, in the original carton."
        body = ("The 30th Celebration Ultra-Premium Collections, Day and Night, two of each in their factory-sealed case. "
                "The case costs less than buying the four collections separately, and less again from 2, 4 and 6 cases.\n\n"
                f"- 2 {sl} Ultra-Premium Collection — Day\n- 2 {sl} Ultra-Premium Collection — Night\n- Original sealed case\n- English edition")
    elif t == 'upc':
        what = poke
        lead = f"The {short(n)}: a premium Pokémon TCG collection{' featuring ' + poke if poke else ''} with booster packs, foil promo cards and collector extras. English, factory sealed."
        body = (f"Ultra-Premium Collections are the top tier of Pokémon TCG sealed product and some of the most collected boxes of all — "
                f"opened for the packs and promos, or kept sealed as a display piece.\n\n- Booster packs\n- Foil promo cards{' of ' + what if what else ''}\n- Premium collector extras (see the box for the full contents)\n- English edition, factory sealed")
    elif t in ('premium', 'figure', 'binder', 'poster'):
        extra = {'figure': f"a {poke} figure" if poke else 'a figure', 'binder': 'a collector binder', 'poster': 'a poster', 'premium': 'collector extras'}[t]
        lead = f"The {short(n)}: booster packs, foil promo cards{' of ' + poke if poke else ''} and {extra}. English, factory sealed."
        body = (f"A collector's set that's easy to sell and easy to gift{', from ' + sl if sl else ''}.\n\n- Booster packs\n- Foil promo card{'s' if not poke else ''}{' of ' + poke if poke else ''}\n- {extra[0].upper() + extra[1:]}\n- English edition, factory sealed")
    elif t in ('tin', 'minitin'):
        lead = f"The {short(n)}: booster packs and a {'foil ' + poke + ' promo card' if poke else 'art card'} in a collectible {'mini ' if t == 'minitin' else ''}tin. English, factory sealed."
        body = f"Tins are a year-round best seller: easy to stack, easy to gift and great value per pack.\n\n- Booster packs\n- {'Foil ' + poke + ' promo card' if poke else 'Art card'}\n- Collectible {'mini ' if t == 'minitin' else ''}tin\n- English edition"
    elif t == 'blister2':
        lead = f"The {short(n)}: 2 booster packs and a foil {poke} promo card, factory sealed. English."
        body = f"A low-cost way to open {sl} and collect the {poke} promo.\n\n- 2 booster packs\n- Foil {poke} promo card\n- English edition"
    elif t == 'deck':
        lead = f"The {short(n)}: a ready-to-play 60-card Pokémon TCG deck built around {poke}. English, factory sealed."
        body = f"Battle Decks are the easiest way into the Pokémon TCG: shuffle and play. A great add-on for shops running league nights.\n\n- Ready-to-play 60-card deck featuring {poke}\n- Deck box and play accessories\n- English edition"
    elif t == 'leaguedeck':
        lead = f"The {short(n)}: a tournament-ready 60-card Pokémon TCG deck built around {poke}, with accessories. English."
        body = f"League Battle Decks are built for competitive play straight out of the box, with a deck list tuned around {poke}.\n\n- Tournament-ready 60-card deck featuring {poke}\n- Deck accessories (see the box for the full contents)\n- English edition, factory sealed"
    elif t == 'jpdeckset':
        lead = "The Japanese Special Deck Set MEGA featuring Mega Feraligatr, Mega Dragonite and Mega Gengar: a premium deck set for the Japanese Pokémon TCG. Japanese, factory sealed."
        body = "A Japanese-exclusive deck set from the Mega Evolution era, popular with collectors of Japanese product.\n\n- Japanese special deck set: Feraligatr, Dragonite and Gengar\n- Japanese edition, factory sealed"
    elif t == 'jpbox':
        hc = s in HIGH_CLASS
        cd = f" ({p['code']})" if p.get('code') else ''
        lead = f"A factory-sealed Japanese {sl}{cd} booster box from Japan: {JP_PACKS.get(s) or ('10 packs of 10 cards' if hc else '30 packs of 5 cards')}, in its original shrink wrap."
        body = (f"Japanese {sl} is sourced in Japan and ships to you directly, sealed exactly as it left the factory. Japanese boxes are a favourite with collectors and box breakers for their print quality and pull rates.\n\n"
                f"- Japanese {sl}{cd} booster box\n- {JP_PACKS.get(s) or ('10 booster packs, 10 cards each (high-class set)' if hc else '30 booster packs, 5 cards each')}\n- Japanese edition, factory sealed")
    elif t == 'opbox':
        nm = p['title'].replace('Booster Box', '').strip(' —'); L = lang_of(p); k = 6 if L == 'Japanese' else 12
        lead = f"A factory-sealed {L} One Piece Card Game {p['code']}{' ' + nm if nm else ''} booster box{' from Japan' if L == 'Japanese' else ''}: 24 packs of {k} cards."
        body = (f"{p['code']}{' — ' + nm if nm else ''} is {'a' if L == 'Japanese' else 'an'} {L} One Piece Card Game booster set from Bandai. A sealed booster box is the best-value way to open the set and chase its Leaders and alternate arts."
                + (" Japanese boxes are sourced in Japan and ship to you directly, sealed exactly as they left the factory." if L == 'Japanese' else '') + "\n\n"
                f"- 24 {p['code']} booster packs, {k} cards each\n- {L} edition, factory sealed")
    elif t == 'opextra':
        L = lang_of(p)
        lead = f"A factory-sealed {L} One Piece Card Game {p['code']} {p['title']}{' from Japan' if L == 'Japanese' else ''}: a special Bandai release full of alternate-art and reprint cards."
        body = (f"{p['code']} is one of the One Piece Card Game's special releases, and its alternate-art and reprint cards make it a favourite with collectors and box breakers.\n\n"
                f"- Sealed {p['code']} booster box ({'24 packs of 6 cards' if p['code'] == 'EB-06' and L == 'Japanese' else 'see the box for the pack count'})\n- {L} edition, factory sealed")
    elif t == 'opstarter':
        L = lang_of(p)
        lead = f"The {L} One Piece Card Game {p['code']} {p['title']}: a ready-to-play 51-card deck with its Leader card."
        if L == 'Japanese':
            body = ("Starter decks are the way into the One Piece Card Game and a steady seller for shops running tournaments. Japanese starter decks come with a bonus booster pack and a play sheet.\n\n"
                    "- Ready-to-play 51-card deck (17 card types) with its Leader card\n- 10 DON!! cards\n- 1 bonus booster pack and 1 play sheet\n- Japanese edition, factory sealed")
        else:
            body = f"Starter decks are the way into the One Piece Card Game and a steady seller for shops running tournaments.\n\n- Ready-to-play deck: 1 Leader card and 50 cards\n- DON!! cards\n- English edition, factory sealed"
    elif t == 'opdp':
        lead = "The English One Piece Card Game Double Pack Set Vol. 13 (DP-13): 2 sealed OP-18 booster packs and a DON!! card in a case-style pack."
        body = ("Double Pack Sets are a low-cost way to open the newest One Piece set and a popular peg item for shops.\n\n"
                "- 2 OP-18 The Dominance of God booster packs\n- 1 DON!! card (one of two designs)\n- Packaging that doubles as a card case\n- English edition, factory sealed")
    elif t == 'opgift':
        lead = "The English One Piece Card Game Heroines Gift Collection (GC-2026): 2 EB-05 booster packs, 10 promo cards and 70 sleeves."
        body = ("A gift box for fans of the One Piece heroines, and a collector favourite for its ten promo cards.\n\n"
                "- 2 EB-05 One Piece Heroines Edition Vol. 2 booster packs\n- 10 promo cards, one of each design\n- 70 card sleeves\n- English edition, factory sealed")
    elif t == 'opillus':
        lead = f"The English One Piece Card Game {p['title']}: 4 booster packs (2 OP-17 and 2 OP-18) and 2 promo cards."
        body = ("Illustration Boxes pair booster packs from the latest sets with promo cards, which makes them a favourite with collectors.\n\n"
                "- 2 OP-17 booster packs and 2 OP-18 booster packs\n- 2 promo cards\n- English edition, factory sealed")
    elif t == 'opcoll':
        lead = "The Japanese One Piece Card Game Premium Card Collection -6 assort vol.2-: 6 special-art cards and a booklet, from Japan."
        body = ("A fixed set of special-art cards, not a booster, so you get all six designs. Japanese Premium Bandai products are hard to buy outside Japan; we source them in Japan and ship them to you sealed.\n\n"
                "- 6 special-art cards, one of each design\n- 1 card booklet\n- Japanese edition, factory sealed")
    elif t == 'opmat':
        lead = "The Japanese One Piece Card Game Playmat & Card Set -Luffy & Bonney-: an official playmat and a card, from Japan."
        body = ("Official One Piece Card Game playmats are made for tournament play and are collected for their artwork. We source this Premium Bandai set in Japan and ship it to you sealed.\n\n"
                "- Official playmat with Luffy and Bonney artwork\n- 1 card\n- Japanese edition, factory sealed")
    elif t == 'opanniv':
        lead = "The Japanese One Piece Card Game 4th Anniversary Set: 9 promo cards, 70 sleeves, a playmat and a card case. Limited Premium Bandai release."
        body = ("Anniversary sets are among the most collected One Piece Card Game products, and this one was sold in Japan only by lottery. We source it in Japan and ship it to you sealed.\n\n"
                "- 9 promo cards, including special Shanks and Nami cards\n- 70 card sleeves\n- 1 playmat\n- 1 card case\n- Japanese edition, factory sealed")
    elif t == 'valentine':
        lead = "The English Pokémon TCG Valentine's Box 2027: 20 Collect & Share packs of 3 cards, sticker sheets and a mailbox for swapping cards."
        body = ("Valentine's boxes are a seasonal best seller for shops and a simple way to share Pokémon cards.\n\n"
                "- 20 Collect & Share booster packs, 3 cards each\n- To/From sticker sheets and 3 sticker sheets\n- Mailbox\n- English edition, factory sealed")
    elif t == 'minitin_display':
        lead = "A sealed display of 10 English Pokémon TCG Wonderful Waters mini tins: 20 booster packs, art cards and stickers."
        body = ("Mini tin displays are how shops stock tins at the counter, and the lowest price per tin.\n\n"
                "- 10 Wonderful Waters mini tins in the distributor's assortment\n- Each tin: 2 booster packs, a sticker sheet, an art card and a Pokémon TCG Live code card\n- English edition, factory sealed")
    elif t == 'half_display':
        lead = f"A sealed English {sl} 18-pack half booster display: 18 {sl} booster packs for the counter."
        body = (f"A half display is a smaller way to stock {sl} packs by the pack, or to open the set without a full box.\n\n"
                f"- 18 {sl} booster packs, 10 cards each\n- Counter display box\n- English edition, factory sealed")
    elif t == 'blister1':
        lead = f"The {sl} Single-Pack Blister with a {poke} promo: a sealed {sl} booster pack and {FFPROMO.get(poke, 'a promo card')}. English."
        body = f"Single-pack blisters are the classic impulse buy next to the till.\n\n- 1 {sl} booster pack\n- {FFPROMO.get(poke, 'Promo card')[0].upper() + FFPROMO.get(poke, 'Promo card')[1:]}\n- English edition, factory sealed"
    elif t == 'checklane2':
        lead = f"The {sl} Checklane Blister with {poke}: a sealed {sl} booster pack, {FFPROMO[poke]}. English."
        body = (f"A peg item with two promo cards, collected alongside the other {sl} blisters.\n\n- 1 {sl} booster pack\n- "
                + FFPROMO[poke].replace(' and an Eevee coin', '\n- Eevee coin')[0].upper() + FFPROMO[poke].replace(' and an Eevee coin', '\n- Eevee coin')[1:] + "\n- English edition, factory sealed")
    elif t == 'jpspecial':
        lead = "The Japanese Pokémon TCG MEGA Attack Special Set: booster packs and promo cards from the Mega Evolution series. Japanese, factory sealed."
        body = ("A Japanese-exclusive special set, popular with collectors of Japanese product. We source it in Japan and ship it to you sealed.\n\n"
                "- Japanese booster packs\n- Promo cards\n- Japanese edition, factory sealed (full contents to be announced)")
    elif t == 'jpstarter':
        lead = f"The Japanese Pokémon TCG ex★ Battle Start Deck — {poke}: a ready-to-play 60-card deck built around {poke}. Japanese, factory sealed."
        body = (f"Battle Start Decks are the easiest way into the Japanese Pokémon TCG: shuffle and play. Shops buy all six for league nights and new players.\n\n"
                f"- Ready-to-play 60-card deck featuring {poke}\n- Japanese edition, factory sealed")
    else:
        raise Exception(t)
    if p.get('added') in NEW_TAGS:
        extra = [x for x in (SET_FACTS.get(s), ABOUT.get(n)) if x]
        if t == 'etb' and s in ART_VARIES: extra.append(f"{sl} Elite Trainer Boxes were printed with more than one box design; the artwork of the box you receive may vary.")
        if extra: body = '\n\n'.join(extra) + '\n\n' + body
    return lead + '\n\n' + body + pre + '\n\n' + BULK + ' ' + SHIP

def seo_title(p):
    t, s = p['typ'], p['set']; sl = setlabel(s) if s else ''
    if t == 'etb': x = f"{sl} Elite Trainer Box{' — ' + p['poke'] if p.get('poke') else ''} (English) — Pokémon ETB"
    elif t == 'pcetb': x = f"{sl} Pokémon Center Elite Trainer Box{' — ' + p['poke'] if p.get('poke') else ''}"
    elif t == 'display': x = f"{sl} Booster Box — 36 Packs, English Pokémon TCG"
    elif t == 'bundle': x = f"{sl} Booster Bundle — 6 Packs, Pokémon TCG"
    elif t == 'bb': x = f"{sl} Build & Battle Box — Pokémon TCG"
    elif t == 'jpbox': x = f"Japanese {sl}{' ' + p['code'] if p.get('code') else ''} Booster Box — Pokémon TCG"
    elif t in ('opbox', 'opextra', 'opstarter') and lang_of(p) == 'Japanese':
        x = f"Japanese One Piece {p['code']} {p['title'].replace('The Drawing of Your Dreams ', '').replace('The Desert Princess and the Pirates', 'Desert Princess')}"
    elif t in ('opbox', 'opextra'): x = f"One Piece {p['code']} {p['title']} (English)"
    elif t == 'opstarter': x = f"One Piece {p['code']} {p['title']} (English)"
    elif t in ('opdp', 'opgift'): x = f"One Piece {p['title']} {p['code']} (English)"
    elif t == 'opillus': x = f"One Piece Card Game {p['title']} (English)"
    elif t == 'opcoll': x = "One Piece Premium Card Collection 6 Assort Vol. 2 (Japanese)"
    elif t == 'opmat': x = "One Piece Luffy & Bonney Playmat & Card Set (Japanese)"
    elif t == 'opanniv': x = "One Piece Card Game 4th Anniversary Set (Japanese)"
    elif t == 'valentine': x = "Pokémon TCG Valentine's Box 2027 — 20 Packs"
    elif t == 'minitin_display': x = "Pokémon Wonderful Waters Mini Tin Display — 10 Tins"
    elif t == 'half_display': x = f"{sl} Half Booster Display — 18 Packs, Pokémon TCG"
    elif t in ('blister1', 'checklane2', 'pchecklane', 'blister3') and p.get('added') == '2026-12b': x = short(p['name']).replace(' — ', ' ') + ' — Pokémon'
    elif t == 'jpspecial': x = "Japanese MEGA Attack Special Set — Pokémon TCG"
    elif t == 'jpstarter': x = f"Japanese ex★ Battle Start Deck {p['poke']} — Pokémon TCG"
    else:
        x = short(p['name'])
        if len(x) < 46: x += ' — Pokémon TCG'
    if p.get('status') == 'preorder': x = x.replace(' (English)', '') + ' — Preorder'
    return x

def seo_lead(p):
    """a short snippet for the products added in December 2026: what it is, in one line"""
    t, s = p['typ'], p['set']; sl = setlabel(s) if s else ''
    pre = 'Preorder: ' if p.get('status') == 'preorder' else ''
    k = ETB_PACKS.get(s)
    L = {'etb': f"{'' if pre else 'English '}{sl} Elite Trainer Box{' (' + p['poke'] + ')' if p.get('poke') else ''}: {str(k) + ' ' if k else ''}booster packs, sleeves, Energy and dice. Factory sealed.",
         'pcetb': f"{sl} Pokémon Center Elite Trainer Box: {'11 booster packs' if pre else 'extra booster packs'} and an exclusive promo. English, factory sealed.",
         'display': f"Sealed English {sl} booster box: 36 booster packs of 10 cards.",
         'bundle': f"English {sl} Booster Bundle: 6 sealed booster packs.",
         'bb': f"{sl} Build & Battle Box: 4 booster packs, a 40-card deck and a promo.",
         'case_display': f"Factory-sealed case of 6 English {sl} booster boxes, 216 packs.",
         'case_etb': f"Factory-sealed case of 10 English {sl} Elite Trainer Boxes.",
         'jpbox': f"Sealed Japanese {sl}{' (' + p['code'] + ')' if p.get('code') else ''} booster box from Japan" + ('' if pre else ', ' + (JP_PACKS.get(s) or ('10 packs of 10 cards' if s in HIGH_CLASS else '30 packs of 5 cards'))) + '.',
         'opbox': f"Sealed English One Piece Card Game {p.get('code', '')} booster box: 24 packs of 12 cards.",
         'opextra': f"Sealed English One Piece Card Game {p.get('code', '')} {p.get('title', '')}.",
         'premium': f"{short(p['name'])}, the yearly English Pokémon Day collection.",
         'sleeved': f"Sleeved English {sl} booster pack, factory sealed.",
         'opdp': "One Piece DP-13 Double Pack Set: 2 OP-18 booster packs and a DON!! card. English.",
         'opgift': "One Piece Heroines Gift Collection GC-2026: 2 EB-05 packs, 10 promos, 70 sleeves. English.",
         'opillus': f"One Piece {p.get('title', '')}: 2 OP-17 and 2 OP-18 packs plus 2 promo cards. English.",
         'opstarter': f"Japanese One Piece {p.get('code', '')} starter deck: 51 cards, 10 DON!!, a bonus pack.",
         'opcoll': "Japanese One Piece Premium Card Collection 6 Assort Vol. 2: 6 special-art cards.",
         'opmat': "Japanese One Piece Luffy & Bonney official playmat and card set.",
         'opanniv': "Japanese One Piece 4th Anniversary Set: 9 promos, playmat, sleeves, case.",
         'valentine': "Pokémon Valentine's Box 2027: 20 three-card packs, stickers, mailbox.",
         'minitin': "Wonderful Waters mini tin: 2 booster packs, an art card and stickers.",
         'minitin_display': "Display of 10 Wonderful Waters mini tins, 20 booster packs.",
         'half_display': f"English {sl} half booster display: 18 booster packs.",
         'blister1': f"{sl} single-pack blister: 1 booster pack and a {p.get('poke', '')} promo.",
         'blister3': f"{sl} 3-pack blister: 3 booster packs and a {p.get('poke', '')} promo.",
         'pchecklane': f"{sl} premium checklane blister with {p.get('poke', '')} promos.",
         'checklane2': f"{sl} checklane blister with {p.get('poke', '')} promos.",
         'jpspecial': "Japanese MEGA Attack Special Set: booster packs and promo cards.",
         'jpstarter': f"Japanese ex★ Battle Start Deck {p.get('poke', '')}: a ready-to-play 60-card deck."}
    if p.get('lang') == 'Japanese' and t in ('opbox', 'opextra'):
        L[t] = f"Japanese One Piece {p.get('code', '')} {p.get('title', '')}" + (', 24 packs.' if p.get('code') in ('OP-19', 'EB-06') else '.')
        if p.get('code') == 'PEB-01': L[t] = "Japanese One Piece PEB-01 The Drawing of Your Dreams box, all-foil packs."
    if p.get('added') != '2026-12b':   # products added before keep their snippets
        for kk in ('sleeved', 'minitin', 'blister3', 'pchecklane', 'opstarter'): L.pop(kk, None)
    if pre:   # shorter, so the release date fits in the snippet
        L.update({'etb': f"{sl} Elite Trainer Box with {k} booster packs, sleeves and dice.", 'pcetb': f"{sl} Pokémon Center ETB: 11 packs and an exclusive promo.",
                  'bb': f"{sl} Build & Battle Box with 4 booster packs and a promo.", 'premium': "Pokémon Day 2027 Collection, the yearly Pokémon Day release.",
                  'opbox': f"English One Piece {p.get('code', '')} booster box, 24 packs."})
        if p.get('lang') == 'Japanese' and t in ('opbox', 'opextra'):
            L[t] = f"Japanese One Piece {p.get('code', '')} {p.get('title', '')}" + (', 24 packs.' if p.get('code') in ('OP-19', 'EB-06') else '.')
            if p.get('code') == 'PEB-01': L[t] = "Japanese One Piece PEB-01 The Drawing of Your Dreams box, all-foil packs."
    x = L.get(t)
    if not x: return None
    if pre:
        rel = re.sub(r' \(.*\)$', '', p.get('release', ''))
        x = re.sub(r' (English, factory sealed|Factory sealed|English)\.$', '', x)
        when = 'expected' if re.search(r'reported|expected|not yet confirmed', p.get('release', '')) else 'out'
        x = (f'Preorder, {when} {rel}: ' if rel and rel[0].isupper() else 'Preorder: ') + x
    return x

def seo_desc(p, price, first=None):
    lead = (seo_lead(p) if p.get('added') in NEW_TAGS else None) or desc(p).split('\n\n')[0]
    lead = re.sub(r'\s+', ' ', lead)
    tail = f" From ${price:,.2f}" + (f", lower prices from {first}+" if first else '') + ". Ships worldwide."
    room = 158 - len(tail)
    if len(lead) > room and p.get('added') in NEW_TAGS: lead = re.sub(r' (English, factory sealed|Factory sealed)\.$', '', lead)
    if len(lead) > room: lead = lead[:room].rsplit(' ', 1)[0].rstrip(',;:—-') + '…'
    return lead + tail

def php(v, ind=0):
    if isinstance(v, bool): return 'true' if v else 'false'
    if isinstance(v, (int, float)) and not isinstance(v, bool):
        return repr(v) if isinstance(v, float) else str(v)
    if isinstance(v, str): return "'" + v.replace('\\', '\\\\').replace("'", "\\'") + "'"
    if isinstance(v, list):
        if all(not isinstance(x, (dict, list)) for x in v) or all(isinstance(x, list) for x in v):
            return '[' + ','.join(php(x) for x in v) + ']'
        return '[\n' + ',\n'.join(' ' * (ind + 2) + php(x, ind + 2) for x in v) + '\n' + ' ' * ind + ']'
    if isinstance(v, dict):
        return '[' + ', '.join(php(k) + '=>' + php(x, ind + 2) for k, x in v.items()) + ']'
    raise TypeError(v)

seen, out, counters, srcs = set(), [], {}, []
existing = set(sys.argv[1].split(',')) if len(sys.argv) > 1 else set()
for p in P:
    key = p['name']
    if key in seen: continue
    seen.add(key)
    pid = p.get('id') or slug(re.sub(r'^Pokémon (Mega Evolution—|Scarlet & Violet—(?!151))', '', p['name']).replace('Scarlet & Violet—151', 'Scarlet Violet 151'))
    assert pid not in existing, pid
    cat, kg, code, _ = TYPES[p['typ']]
    counters[code] = counters.get(code, 0) + 1
    lang = lang_of(p)
    lad = [[1, p['price']]]                    # priced below, from tools/pricing.py
    srcs.append(p)
    out.append({'id': pid, 'sku': f"PK-{code}-{counters[code]:03d}", 'name': p['name'], 'set': p['set'], 'cat': cat, 'cond': 'Sealed', 'lang': lang,
                'moq': 1, 'step': 1, 'status': p.get('status', 'in'), 'release': p.get('release', ''), 'weight': kg, 'hidden': False,
                'ladder': lad, 'desc': desc(p), 'seo_title': seo_title(p), 'seo_desc': '', 'added': p.get('added', '2026-11')})
ids = [o['id'] for o in out]; assert len(ids) == len(set(ids))
# prices: tools/pricing.py (in print 70-90% of US retail; otherwise 10% under market; under the cheapest competitor; bulk tiers; cases under loose)
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__))); import pricing as PR
res = PR.reprice([{'id': o['id'], 'name': o['name'], 'moq': 1, 'step': 1, 'ladder': o['ladder'], 'cat': o['cat'], 'set': o['set'], 'lang': o['lang']} for o in out])
for o, p in zip(out, srcs):
    lad, mk, src, rule = res[o['id']]
    o['ladder'] = lad
    o['seo_desc'] = seo_desc(p, lad[0][1], lad[1][0] if len(lad) > 1 else None)
    if o['id'] in PR.HIDE: o['hidden'] = True
    if o['id'] in PR.PACKS: o['pack'] = PR.PACKS[o['id']]
    o['_rule'], o['_market'], o['_src'] = rule, mk, src
for o in out: assert len(o['seo_desc']) <= 160, (o['id'], len(o['seo_desc']))
src = ("<?php\n/* The product range added in November 2026: English Pokémon TCG sealed product (30th Celebration, Mega Evolution,\n"
       "   Scarlet & Violet, Sword & Shield), Japanese booster boxes and English One Piece Card Game. New shops get these\n"
       "   with the starting data; shops installed earlier get any that are missing, once (content updates 10, 21 and 25; the last adds\n"
       "   Japanese One Piece, Japanese ex★ and new English releases).\n"
       "   Prices come from tools/pricing.py: in-print products at 70-90% of US retail, the rest 10% under market, and 2% under the cheapest competitor found.\n"
       "   USD; check them in Admin → Products. */\n"
       "if(!defined('FK_ROOT')){ http_response_code(404); exit; }\n\nreturn [\n")
import csv
with open(os.environ.get('PRICING_REPORT', os.devnull), 'w', newline='') as fh:
    w = csv.writer(fh); w.writerow(['name', 'rule', 'market', 'source', 'new price'])
    for o in out: w.writerow([o['name'], o['_rule'], o['_market'] or '', o['_src'], o['ladder'][0][1]])
for o in out: o.pop('_rule'); o.pop('_market'); o.pop('_src')
src += ',\n'.join('  ' + php(o, 2) for o in out) + '\n];\n'
open('inc/catalog.php', 'w').write(src)
print(len(out), 'products;', sum(1 for o in out if o['cat'] == 'onepiece'), 'One Piece;', sum(1 for o in out if o['status'] == 'preorder'), 'preorders')
mx = max(out, key=lambda o: len(o['seo_title'])); print('longest seo title', len(mx['seo_title']), mx['seo_title'])
