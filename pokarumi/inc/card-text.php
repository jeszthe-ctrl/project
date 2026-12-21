<?php
/* ---------------- single and graded cards ----------------
   A card's facts sit in $p['card'] (number, rarity, finish, card type, energy type; grader, grade and year for slabs).
   Its description and search text are written here from those facts, unless the owner wrote their own in admin. */
const RARITY_CODES = ['Double Rare'=>'RR', 'Illustration Rare'=>'IR', 'Special Illustration Rare'=>'SIR', 'Hyper Rare'=>'HR', 'Art Rare'=>'AR',
  'Special Art Rare'=>'SAR', 'Super Rare'=>'SR', 'Character Super Rare'=>'CSR', 'Shiny Ultra Rare'=>'SSR', 'ACE SPEC Rare'=>'ACE SPEC', 'Mega Attack Rare'=>'MA', 'Black White Rare'=>'BWR'];
const RARITY_NOTES = [
  'Common'=>'a common, one of the cards every deck and every complete set is built on',
  'Uncommon'=>'an uncommon, the evolutions and Trainers that fill out a deck',
  'Rare'=>'a rare, from the rare slot of the pack',
  'Holo Rare'=>'a holo rare, with a foil finish across the artwork',
  'Double Rare'=>'a Double Rare (RR), one of the set’s regular-art rule-box cards',
  'Ultra Rare'=>'an Ultra Rare, one of the premium foil cards of the set',
  'Illustration Rare'=>'an Illustration Rare (IR), where the artwork fills the whole card',
  'Special Illustration Rare'=>'a Special Illustration Rare (SIR), among the hardest pulls in the set, with artwork that tells a scene across the whole card',
  'Secret Rare'=>'a secret rare, numbered above the set’s official card count',
  'Hyper Rare'=>'a Hyper Rare (HR), the gold-etched foil cards at the very end of the set list',
  'Shiny Rare'=>'a shiny card, showing the Pokémon in its rare alternate colours',
  'Shiny Holo Rare'=>'a shiny holo, showing the Pokémon in its rare alternate colours',
  'Shiny Ultra Rare'=>'a shiny Ultra Rare, a full-art card of a shiny Pokémon',
  'Special Art Rare'=>'a Special Art Rare (SAR), the top illustrated rarity of a Japanese set',
  'Art Rare'=>'an Art Rare (AR), a Japanese full-artwork card',
  'Super Rare'=>'a Super Rare (SR), one of the full-art cards of a Japanese set',
  'ACE SPEC Rare'=>'an ACE SPEC card; a deck may hold only one ACE SPEC',
  'Promo'=>'a promo card, released outside the booster packs',
  'Radiant Rare'=>'a Radiant Pokémon; a deck may hold only one Radiant card',
  'Amazing Rare'=>'an Amazing Rare, its artwork bursting out of a rainbow-splash frame',
  'Classic Collection'=>'a Classic Collection card, a reprint of a famous card from the early years of the game',
  'Trainer Playset'=>'a Trainer card',
  'Jumbo card'=>'an oversized jumbo card, made for display rather than play',
  'Mega Attack Rare'=>'a Mega Attack Rare (MA) from the Mega Evolution era',
  'Mega Hyper Rare'=>'a Mega Hyper Rare, the top rarity of its Mega Evolution set',
  'Black White Rare'=>'a Black White Rare (BWR), the top rarity of Black Bolt and White Flare',
  'Master Ultra Rare'=>'a Master Ultra Rare, one of the rarest cards of its set',
  'Character Super Rare'=>'a Character Super Rare (CSR), showing a Trainer alongside a Pokémon'];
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
      "{$head}{$yr}, {$lang}, {$gtxt}. The card is sealed in its tamper-evident slab with the certification label on top.",
      ($lang === 'English' ? 'An' : 'A')." {$lang} {$head}{$yr}, {$gtxt}: sealed in the grading company’s slab, its grade printed on the label.",
      "{$head}{$yr} in a {$grade} slab. {$lang} printing, sealed and certified, ready for a showcase or a collection."][$v];
    $more = "**About grading.** ".($c['grader'] ?? 'PSA')." checks a card’s centring, corners, edges and surface and seals it in a hard case with a label that gives its grade and certification number. The number can be looked up on the grader’s website, so you can confirm the card before you resell it or add it to a collection.\n\n"
      ."**Sent from Japan.** Slabs are wrapped and boxed so they travel without knocks, and every parcel is tracked to your door.";
    $title = $head.' '.$grade;
    $sdesc = "{$head}, {$lang}, {$grade}".(($c['year'] ?? '') !== '' ? " ({$c['year']})" : '').". Sealed, certified slab from {$from}, sent tracked from Japan.";
  } else {
    $rar = card_rarity($p);
    $note = RARITY_NOTES[$rar] ?? ($rar !== '' ? 'a '.$rar.' card' : 'a single card from the '.$game);
    $where = $set !== '' ? $set : 'the '.$game;
    $intro = [
      "{$head} from {$where} is {$note}.",
      "This is {$head}, {$note}, from {$where}.",
      "{$head} comes from {$where}: {$note}."][$v].' '.$lang.', Near Mint, sent from Japan.';
    $facts = [];
    if(!empty($c['etype'])) $facts[] = $op ? '' : "A {$c['etype']}-type Pokémon card";
    elseif(!empty($c['ctype'])) $facts[] = in_array($c['ctype'], ['Basic Energy', 'Special Energy'], true) ? "A {$c['ctype']} card" : "A Trainer card: {$c['ctype']}";
    if(!empty($c['sub'])) $facts[] = "part of the {$c['sub']} subset";
    $facts = array_filter($facts);
    $more = ($facts ? ucfirst(implode(', ', $facts)).', numbered '.($c['no'] ?? '').($set !== '' ? ' in '.$set : '').".\n\n" : (($c['no'] ?? '') !== '' ? "Card number {$c['no']}".($set !== '' ? " in {$set}" : '').".\n\n" : ''))
      .(!empty($c['finish']) ? "**This is the {$c['finish']} version**, not the regular print. Check the finish and the number in the photo before you order.\n\n" : '')
      ."**Condition: Near Mint.** Clean and flat, as it came out of the pack. Every card is looked over by hand before it is packed, and sent tracked from Japan."
      .($tier ? "\n\n**Playset price.** Order {$tier[0]} or more and each costs ".money_usd_plain($tier[1]).'.' : '');
    $code = RARITY_CODES[$rar] ?? '';
    $title = $head.($code !== '' ? ' '.$code : '').($set !== '' ? ' – '.$set : '');
    $sdesc = "{$head}".($rar !== '' ? ", {$rar}" : '').($set !== '' ? " from {$set}" : '').". {$lang}, Near Mint, from {$from}".($tier ? ", {$tier[0]}+ for ".money_usd_plain($tier[1]).' each' : '').'. Sent tracked from Japan.';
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
