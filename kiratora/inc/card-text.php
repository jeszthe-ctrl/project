<?php
/* ---------------- single and graded cards ----------------
   A card's facts sit in $p['card'] (number, rarity, finish, card type, energy type; grader, grade and year for slabs).
   Its description and search text are written here from those facts, unless the owner wrote their own in admin. */
const RARITY_CODES = ['Double Rare'=>'RR', 'Illustration Rare'=>'IR', 'Special Illustration Rare'=>'SIR', 'Hyper Rare'=>'HR', 'Art Rare'=>'AR',
  'Special Art Rare'=>'SAR', 'Super Rare'=>'SR', 'Character Super Rare'=>'CSR', 'Shiny Ultra Rare'=>'SSR', 'ACE SPEC Rare'=>'ACE SPEC', 'Mega Attack Rare'=>'MA', 'Black White Rare'=>'BWR'];
const RARITY_NOTES = [
  'Common'=>'a common: the backbone of every deck and the card that completes a set list',
  'Uncommon'=>'an uncommon, usually an evolution or a Trainer that a deck needs several copies of',
  'Rare'=>'a rare from the rare slot of the pack',
  'Holo Rare'=>'a holo rare, its artwork printed in foil',
  'Double Rare'=>'a Double Rare (RR), a regular-art rule-box Pokémon of the set',
  'Ultra Rare'=>'an Ultra Rare, one of the set’s full-art foil cards',
  'Illustration Rare'=>'an Illustration Rare (IR), with artwork running edge to edge',
  'Special Illustration Rare'=>'a Special Illustration Rare (SIR), the scene-filled full-art cards that are the hardest pulls of the set',
  'Secret Rare'=>'a secret rare, numbered past the official set count',
  'Hyper Rare'=>'a Hyper Rare (HR), the textured gold cards that close the set list',
  'Shiny Rare'=>'a shiny card, the Pokémon in its rare alternate colours',
  'Shiny Holo Rare'=>'a shiny holo, the Pokémon in its rare alternate colours on foil',
  'Shiny Ultra Rare'=>'a shiny Ultra Rare: full art, alternate colours',
  'Special Art Rare'=>'a Special Art Rare (SAR), the top illustrated rarity of a Japanese set',
  'Art Rare'=>'an Art Rare (AR), a Japanese card with full-card artwork',
  'Super Rare'=>'a Super Rare (SR), a full-art card from a Japanese set',
  'ACE SPEC Rare'=>'an ACE SPEC card, limited to one per deck',
  'Promo'=>'a promo, released outside the booster packs',
  'Radiant Rare'=>'a Radiant Pokémon, limited to one per deck',
  'Amazing Rare'=>'an Amazing Rare, the artwork breaking out of a rainbow-splash frame',
  'Classic Collection'=>'a Classic Collection reprint of a famous early card',
  'Trainer Playset'=>'a Trainer card',
  'Jumbo card'=>'an oversized jumbo card, made for display',
  'Mega Attack Rare'=>'a Mega Attack Rare (MA) of the Mega Evolution era',
  'Mega Hyper Rare'=>'a Mega Hyper Rare, the top rarity of its Mega Evolution set',
  'Black White Rare'=>'a Black White Rare (BWR), the top rarity of Black Bolt and White Flare',
  'Master Ultra Rare'=>'a Master Ultra Rare, among the rarest cards of its set',
  'Character Super Rare'=>'a Character Super Rare (CSR), a Trainer pictured with their Pokémon'];
function card_rarity($p){ return (string)($p['card']['rarity'] ?? ''); }
/* the card's own name and number, without the set: "Charizard ex 223/197", "Umbreon V 189/203 Evolving Skies" */
function card_head($p){ return trim(preg_replace('/ \((Japanese|English)\)$/', '', explode(' — ', (string)$p['name'])[0])); }
/* [description, SEO title, SEO description] for a card, written from its facts */
function card_text($p){
  $c = $p['card']; $lang = product_lang($p); $op = $p['cat'] === 'onepiece';
  $game = $op ? 'One Piece Card Game' : 'Pokémon TCG';
  $head = card_head($p); $set = preg_replace('/ \((Japanese|English)\)$/', '', (string)$p['set']);
  $v = crc32((string)$p['id']) % 3;
  $from = money_usd_plain(unit_price($p, $p['moq']));
  $tier = count($p['ladder']) > 1 ? end($p['ladder']) : null;
  if(($p['cond'] ?? '') === 'Graded'){
    $grade = trim(($c['grader'] ?? 'PSA').' '.($c['grade'] ?? ''));
    $gtxt = ($c['grade'] ?? '') !== '' ? "graded **{$grade}**" : 'graded and slabbed by '.($c['grader'] ?? 'PSA');
    $yr = ($c['year'] ?? '') !== '' ? " ({$c['year']} release)" : '';
    $intro = [
      "{$lang} {$head}{$yr}, {$gtxt} and sealed in a tamper-evident case, the grade and certification number on the label.",
      "A {$grade} copy of {$head}{$yr}, {$lang}. The grading company has checked it and sealed it, so the condition is settled.",
      "{$head}{$yr}, {$gtxt}. {$lang} print in its original slab, ready for the shelf or the collection."][$v];
    $more = "**What the grade means.** ".($c['grader'] ?? 'PSA')." judges centring, corners, edges and surface, then seals the card in a hard case. The label carries the grade and a certification number you can check on the grader’s website before you buy, resell or file it away.\n\n"
      ."**Packed for the trip.** The slab is wrapped and boxed against knocks and sent tracked from Japan, covered by our delivery guarantee.";
    $title = $head.' '.$grade;
    $sdesc = "{$head}, {$lang}, {$grade}".(($c['year'] ?? '') !== '' ? " ({$c['year']})" : '').". Certified slab from {$from}, shipped tracked from Japan.";
  } else {
    $rar = card_rarity($p);
    $note = RARITY_NOTES[$rar] ?? ($rar !== '' ? 'a '.$rar.' card' : 'a single card from the '.$game);
    $where = $set !== '' ? $set : 'the '.$game;
    $intro = [
      "{$head}, {$lang}, from {$where}: {$note}.",
      "From {$where}, {$head} is {$note}. {$lang} print.",
      "{$head} ({$lang}) belongs to {$where}. It is {$note}."][$v].' Near Mint, sent tracked from Japan.';
    $facts = [];
    if(!empty($c['etype'])) $facts[] = $op ? '' : "A {$c['etype']}-type Pokémon card";
    elseif(!empty($c['ctype'])) $facts[] = in_array($c['ctype'], ['Basic Energy', 'Special Energy'], true) ? "A {$c['ctype']} card" : "A Trainer card: {$c['ctype']}";
    if(!empty($c['sub'])) $facts[] = "part of the {$c['sub']} subset";
    $facts = array_filter($facts);
    $more = ($facts ? ucfirst(implode(', ', $facts)).', numbered '.($c['no'] ?? '').($set !== '' ? ' in '.$set : '').".\n\n" : (($c['no'] ?? '') !== '' ? "Card number {$c['no']}".($set !== '' ? " in {$set}" : '').".\n\n" : ''))
      .(!empty($c['finish']) ? "**{$c['finish']} version.** This listing is the {$c['finish']} print, not the standard one: compare the finish and number in the photo before ordering.\n\n" : '')
      ."**Near Mint, checked by hand.** Each card is inspected before packing, then sleeved, toploaded and sealed against moisture in a rigid mailer."
      .($tier ? "\n\n**Buying several?** From {$tier[0]} copies, each one is ".money_usd_plain($tier[1]).'.' : '');
    $code = RARITY_CODES[$rar] ?? '';
    $title = $head.($code !== '' ? ' '.$code : '').($set !== '' ? ' – '.$set : '');
    $sdesc = "{$head}".($rar !== '' ? ", {$rar}" : '').($set !== '' ? " from {$set}" : '').". {$lang} print, Near Mint, {$from}".($tier ? ", {$tier[0]}+ for ".money_usd_plain($tier[1]).' each' : '').'. Shipped tracked from Japan.';
  }
  $tail = $lang === 'Japanese' ? ' (Japanese)' : '';
  /* the language stays in the title where it can: an English and a Japanese copy of a card are different products */
  $t = $title.$tail.' | '.($op ? 'One Piece' : 'Pokémon').' Card';
  if(mb_strlen($t) > 70) $t = $title.$tail;
  if(mb_strlen($t) > 70 && str_contains($title, ' #')){   /* a long product line name: the card itself first, the line after */
    [$pre_, $post_] = explode(' #', $title, 2); $lead_ = '#'.$post_.$tail.' – ';
    $t = $lead_.(mb_strlen($lead_.$pre_) > 70 ? rtrim(mb_substr($pre_, 0, max(10, 69 - mb_strlen($lead_)))).'…' : $pre_);
  }
  if(mb_strlen($t) > 70) $t = $title;
  if(mb_strlen($t) > 70) $t = rtrim(mb_substr($t, 0, 69)).'…';
  return [$intro."\n\n".$more, $t, meta_desc($sdesc)];
}
function money_usd_plain($usd){ return '$'.number_format((float)$usd, 2); }
/* fill in a card's description and SEO text where the owner left them empty */
function card_fill($p){
  if(empty($p['card'])) return $p;
  [$d, $t, $sd] = card_text($p);
  if(trim((string)($p['desc'] ?? '')) === '') $p['desc'] = $d;
  if(trim((string)($p['seo_title'] ?? '')) === '') $p['seo_title'] = $t;
  if(trim((string)($p['seo_desc'] ?? '')) === '') $p['seo_desc'] = $sd;
  return $p;
}
