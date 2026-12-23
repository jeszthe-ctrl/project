<?php
/* =============================================================
   POKARUMI — wholesale Pokémon and One Piece TCG storefront. PHP 7.4+.

   Day-to-day editing — products, prices, photos, shipping rates,
   payment methods, business details, FAQ, orders — is done in
   admin.php. You should not need to edit this file. See README.md.
   ============================================================= */

define('FK_ROOT', __DIR__);
@ini_set('display_errors', '0');                    /* never print PHP messages into pages (they break redirects) */
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require FK_ROOT.'/inc/store.php';
require FK_ROOT.'/inc/bitcoin.php';
if(!ini_get('zlib.output_compression') && extension_loaded('zlib')) ob_start('ob_gzhandler');
start_session();

/* ---------------- DATA (edited in admin.php) ---------------- */
$STORE      = store_load();
$CONFIG     = $STORE['settings'];
$CURRENCIES = $STORE['currencies'];
$CATEGORIES = $STORE['categories'];
$PRODUCTS   = array_values(array_filter($STORE['products'], fn($p)=>empty($p['hidden']) && isset($CATEGORIES[$p['cat']])));
$PAYMENTS   = array_filter($STORE['payments'], fn($m)=>!empty($m['enabled']) && (!btc_method($m) || btc_ready()));   /* Bitcoin only with a valid wallet address */
$COUNTRIES  = $STORE['countries'];
$MIN_ORDER  = (float)$CONFIG['min_order_usd'];
$SERIES     = $STORE['series'] ?? [];
$COLLECTIONS= $STORE['collections'] ?? [];
$GUIDES     = $STORE['guides'] ?? [];
$INFO_PAGES = $STORE['pages'] ?? [];
$REVIEWS    = array_values(array_filter($STORE['reviews'] ?? [], fn($r)=>!empty($r['published'])));   /* added in admin.php → Reviews */

/* Settings → "This site has moved to": every visitor (and Google) goes to the same page on the new domain */
if(($moved = rtrim(trim((string)($CONFIG['moved_to'] ?? '')), '/')) !== '' && preg_match('#^https?://[^/]+$#i', $moved)
   && strcasecmp((string)parse_url($moved, PHP_URL_HOST), preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''))) !== 0){
  header('Location: '.$moved.($_SERVER['REQUEST_URI'] ?? '/'), true, 301); exit;
}

/* ---------------- HELPERS ---------------- */
/* a product by its web address (an index, built once: the shop holds thousands of products) */
function product($id){
  global $PRODUCTS; static $at = null;
  if($at === null){ $at = []; foreach($PRODUCTS as $i=>$p) $at[$p['id']] = $i; }
  return isset($at[$id]) ? $PRODUCTS[$at[$id]] : null;
}

function unit_price($p, $qty){
  $price = $p['ladder'][0][1];
  foreach($p['ladder'] as $t){ if($qty >= $t[0]) $price = $t[1]; }
  return $price;
}

function can_order($p){ return $p['status'] !== 'soldout'; }

/* the bulk tiers a buyer can actually reach: [quantity to order, unit price, % off the single price].
   A tier below the minimum quantity starts at the minimum; quantities snap up to the selling step. */
function tiers($p){
  $out = []; $single = (float)$p['ladder'][0][1];
  foreach($p['ladder'] as $t){
    $q = max((int)$t[0], (int)$p['moq']);
    $q = (int)(ceil($q / max(1, (int)$p['step'])) * max(1, (int)$p['step']));
    $price = unit_price($p, $q);
    if($out && end($out)[0] === $q) array_pop($out);
    if(!$out || end($out)[1] > $price) $out[] = [$q, $price, $single > 0 ? (int)floor(($single - $price) / $single * 100) : 0];
  }
  return $out;
}
/* new and preorder products first, otherwise in the admin's order */
function new_first($ps){
  $rank = fn($p)=>in_array($p['status'], ['new', 'preorder'], true) ? 0 : 1;
  $i = 0; $keyed = array_map(function($p) use(&$i, $rank){ return [$rank($p), $i++, $p]; }, $ps);
  sort($keyed); return array_column($keyed, 2);
}
/* a meta description of at most 160 characters: whole sentences when they fit, else cut at a word with "…" */
function meta_desc($d){
  $d = trim(preg_replace('/\s+/u', ' ', (string)$d));
  if(mb_strlen($d) <= 160) return $d;
  $head = mb_substr($d, 0, 160);
  if(preg_match('/^(.{90,}[.!?])\s/u', $head.' ', $m)) return $m[1];
  return rtrim(preg_replace('/\s+\S*$/u', '', mb_substr($d, 0, 158)), ' ,;:—–-').'…';
}
/* up to $n products that have a photo, newest first, one per set where it can (so a row of photos
   doesn't show the same set twice); fills up from the rest when there are too few sets */
function photo_picks($ps, $n){
  $out = []; $sets = []; $rest = [];
  foreach(new_first(array_values($ps)) as $p){
    if(!photos($p['id'])) continue;
    $k = $p['set'] !== '' ? $p['set'] : $p['id'];
    if(isset($sets[$k])){ $rest[] = $p; continue; }
    $sets[$k] = 1; $out[] = $p;
    if(count($out) >= $n) return $out;
  }
  return array_slice(array_merge($out, $rest), 0, $n);
}
/* ---------------- product types ----------------
   Every product falls into exactly one type, worked out from its category and name, so the shop can be browsed
   and filtered by what a buyer is looking for: booster boxes, Elite Trainer Boxes, tins… The order below is the
   order they are shown in. [label, one line for the type page and the home page] */
const PTYPES = [
  'booster-boxes'=>['Booster boxes', 'Sealed booster boxes: English 36-pack displays, Japanese 30-pack boxes and One Piece boxes.'],
  'etb'          =>['Elite Trainer Boxes', 'Nine booster packs with sleeves, dice and a storage box: the classic Pokémon gift box.'],
  'pc-etb'       =>['Pokémon Center ETBs', 'The Pokémon Center exclusive Elite Trainer Box, with two extra packs and a promo.'],
  'bundles'      =>['Booster bundles', 'Six booster packs in a sealed bundle, the cheapest way to buy loose packs.'],
  'upc'          =>['Ultra-Premium Collections', 'The top tier of sealed Pokémon: packs, metal cards and collector extras.'],
  'collections'  =>['Collection boxes', 'Premium, figure, poster and binder collections, and special sets.'],
  'tins'         =>['Tins', 'Collector tins and mini tins with booster packs inside.'],
  'build-battle' =>['Build & Battle Boxes', 'A ready-to-build deck kit with packs, released for each set’s prerelease.'],
  'decks'        =>['Decks', 'Starter decks, battle decks and deck sets, ready to play.'],
  'packs'        =>['Packs & blisters', 'Single booster packs, sleeved packs, blisters and checklane packs.'],
  'cases'        =>['Sealed cases', 'Factory-sealed cases of booster boxes, ETBs and collections, for the best price per unit.'],
  'singles'      =>['Single cards', 'Rare single cards: Special Illustration Rares, full art and gold cards.'],
  'graded'       =>['Graded cards', 'PSA graded cards, slabbed and certified.'],
  'accessories'  =>['Accessories', 'Card sleeves, binders, deck boxes, playmats and storage.'],
];
function ptype($p){
  static $memo = [];
  $id = (string)($p['id'] ?? '');
  if(isset($memo[$id])) return $memo[$id];
  $n = (string)($p['name'] ?? ''); $c = (string)($p['cat'] ?? '');
  if($c === 'singles' || !empty($p['card'])) $t = ($p['cond'] ?? '') === 'Graded' ? 'graded' : 'singles';
  elseif($c === 'accessories' || preg_match('/Deck Box|Card Sleeves|Playmat|Portfolio|Binder|Dice & Coin/i', $n)) $t = 'accessories';
  elseif(preg_match('/\bcase\b|display\s*—\s*\d+\s*tins/i', $n)) $t = 'cases';
  elseif(stripos($n, 'Pokémon Center Elite Trainer') !== false) $t = 'pc-etb';
  elseif(preg_match('/Elite Trainer|\bETB\b/i', $n)) $t = 'etb';
  elseif(preg_match('/Ultra-Premium|Super-Premium/i', $n)) $t = 'upc';
  elseif(stripos($n, 'Booster Bundle') !== false) $t = 'bundles';
  elseif(stripos($n, 'Build & Battle') !== false) $t = 'build-battle';
  elseif(preg_match('/Blister|Booster Pack|Double Pack/i', $n)) $t = 'packs';
  elseif(preg_match('/Booster Box|Booster Display|Extra Booster|Premium Booster/i', $n)) $t = 'booster-boxes';
  elseif(preg_match('/\bTins?\b/i', $n)) $t = 'tins';
  elseif(stripos($n, 'Deck') !== false) $t = 'decks';
  else $t = $c === 'boxes' ? 'booster-boxes' : 'collections';
  return $memo[$id] = $t;
}
/* the series a product's set belongs to ('' for One Piece and accessories) */
function pseries($p){
  global $SERIES;
  static $map = null;
  if($map === null){ $map = []; foreach($SERIES as $k=>$sr) foreach(series_sets($k) as $st) $map[$st['name']] = $k; }
  return $map[$p['set'] ?? ''] ?? '';
}
/* how many products of each type, optionally within a list */
function ptype_counts($ps=null){
  global $PRODUCTS;
  $n = array_fill_keys(array_keys(PTYPES), 0);
  foreach($ps ?? $PRODUCTS as $p) $n[ptype($p)]++;
  return $n;
}
require FK_ROOT.'/inc/card-text.php';   /* descriptions and SEO text for single and graded cards */
/* the page numbers a pager shows: the first, the last, and two either side of the current one */
function page_window($now, $last){
  $w = array_unique(array_filter([1, $now - 2, $now - 1, $now, $now + 1, $now + 2, $last], fn($n)=>$n >= 1 && $n <= $last));
  sort($w); return $w;
}
/* does a product pass the shop's filters? $F holds them (cat, lang, type, series, set, cond, avail, min, max, q, rate);
   $skip leaves one group out, so each filter group can count what choosing one of its options would show */
function shop_match($p, $F, $skip=''){
  global $CATEGORIES;
  if($skip !== 'game'){
    if($F['cat'] === 'onepiece' && $p['cat'] !== 'onepiece') return false;
    if($F['lang'] !== ''){
      if($F['cat'] === 'onepiece'){ if(strtolower(product_lang($p)) !== $F['lang']) return false; }
      elseif(in_array($p['cat'], ['onepiece', 'accessories'], true) || strtolower(product_lang($p)) !== $F['lang']) return false;
    }
  }
  if($skip !== 'type'){
    if($F['cat'] !== '' && $F['cat'] !== 'onepiece' && $p['cat'] !== $F['cat']) return false;
    if($F['type'] !== '' && ptype($p) !== $F['type']) return false;
  }
  if($skip !== 'series' && $F['series'] !== '' && pseries($p) !== $F['series']) return false;
  if($skip !== 'set' && $F['set'] !== '' && $p['set'] !== $F['set']) return false;
  if($skip !== 'rarity' && ($F['rarity'] ?? '') !== '' && card_rarity($p) !== $F['rarity']) return false;
  if($F['cond'] !== '' && ($p['cond'] ?? 'Sealed') !== $F['cond']) return false;
  if($skip !== 'avail'){
    if($F['avail'] === 'preorder' && $p['status'] !== 'preorder') return false;
    if($F['avail'] === 'in' && in_array($p['status'], ['preorder', 'soldout'], true)) return false;
  }
  if($skip !== 'price' && ($F['min'] !== null || $F['max'] !== null)){
    $price = unit_price($p, $p['moq']) * $F['rate'];
    if($F['min'] !== null && $price < $F['min']) return false;
    if($F['max'] !== null && $price > $F['max']) return false;
  }
  if($F['q'] !== ''){
    $hay = strtolower($p['name'].' '.$p['set'].' '.$p['sku'].' '.($CATEGORIES[$p['cat']]['label'] ?? '').' '.PTYPES[ptype($p)][0].' '.($p['cond'] ?? '')
      .(empty($p['card']) ? '' : ' '.implode(' ', array_filter([$p['card']['rarity'] ?? '', RARITY_CODES[$p['card']['rarity'] ?? ''] ?? '', $p['card']['finish'] ?? '', $p['card']['etype'] ?? '', $p['card']['ctype'] ?? '', $p['card']['sub'] ?? '']))));
    foreach(preg_split('/\s+/', strtolower($F['q'])) as $w) if($w !== '' && strpos($hay, $w) === false) return false;
  }
  return true;
}
/* the heading of a product-type page: "Japanese Pokémon booster boxes", "One Piece starter decks"… */
function type_heading($t, $lang, $cat){
  $lbl = PTYPES[$t][0];
  if(!in_array($t, ['etb', 'pc-etb', 'upc', 'build-battle'], true)) $lbl = lcfirst($lbl);
  $L = $lang !== '' ? ucfirst($lang).' ' : '';
  if($cat === 'onepiece') return $L.'One Piece '.$lbl;
  if($t === 'accessories') return 'Pokémon card '.$lbl;
  if($t === 'pc-etb') return $L !== '' ? $L.PTYPES[$t][0] : PTYPES[$t][0];
  return $L.'Pokémon '.$lbl;
}
/* the next cheaper tier above a quantity, or null at the best price */
function next_tier($p, $qty){ foreach(tiers($p) as $t){ if($t[0] > $qty) return $t; } return null; }

/* light spam check for the public forms: an empty hidden field and this session's token */
function form_token(){ return $_SESSION['form_token'] = $_SESSION['form_token'] ?? bin2hex(random_bytes(16)); }
function form_ok(){
  return ($_POST['website'] ?? '') === '' && !empty($_SESSION['form_token'])
      && hash_equals($_SESSION['form_token'], is_string($_POST['token'] ?? null) ? $_POST['token'] : '');
}
function form_guard(){ ?>
  <input type="hidden" name="token" value="<?= h(form_token()) ?>">
  <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
<?php }
/* B2B list sign-ups and quote requests: kept in data/ (newest first) and emailed to the shop */
function lead_save($list, $row){
  $all = data_read($list) ?: [];
  array_unshift($all, $row);
  return data_write($list, array_slice($all, 0, 5000));
}

/* snap a requested quantity to the MOQ and selling step; 0 = cannot be ordered */
function fit_qty($p, $qty){
  if(!can_order($p)) return 0;
  return min(99999, max($p['moq'], (int)round($qty / $p['step']) * $p['step']));
}

/* pre-select the shopper's country at checkout: the CDN's country header, else the browser's language region */
function guess_country(){
  global $COUNTRIES;
  $c = strtoupper((string)($_SERVER['HTTP_CF_IPCOUNTRY'] ?? ''));
  if(isset($COUNTRIES[$c])) return $c;
  if(preg_match('/^[a-z]{2,3}-([a-z]{2})\b/i', (string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), $m) && isset($COUNTRIES[strtoupper($m[1])])) return strtoupper($m[1]);
  return '';
}

function payment_ok($key, $country){
  global $PAYMENTS;
  if(!isset($PAYMENTS[$key])) return false;
  $c = $PAYMENTS[$key]['countries'];
  return $c==='*' || in_array($country, $c, true);
}

function flash($msg){ $_SESSION['flash'][] = $msg; }
/* ---------------- the brand menu ----------------
   Customers think brand first (English Pokémon, Japanese Pokémon, One Piece), then product type. */
function nav_links($rows){ return array_values(array_filter($rows)); }
function nav_coll($slug, $label){ return collection_by_slug($slug) && collection_products(collection_by_slug($slug)) ? [$label, url('collection', ['c'=>$slug])] : null; }
function nav_cat($k, $label, $extra=[]){ global $CATEGORIES; return isset($CATEGORIES[$k]) ? [$label, url('catalog', ['cat'=>$k] + $extra)] : null; }
function nav_series($k, $label){ global $SERIES; return isset($SERIES[$k]) && series_sets($k) ? [$label, url('series', ['s'=>$SERIES[$k]['slug']])] : null; }
function nav_set($slug, $label){ return set_by_slug($slug) ? [$label, url('set', ['s'=>$slug])] : null; }
function nav_type($t, $label=null, $extra=[]){
  global $PRODUCTS; static $types = [];
  /* the product types on sale for each game and language, found in one pass over the products */
  $k = ($extra['cat'] ?? '').'|'.($extra['lang'] ?? '');
  if(!isset($types[$k])){
    $F = ['cat'=>$extra['cat'] ?? '', 'lang'=>$extra['lang'] ?? '', 'type'=>'', 'series'=>'', 'set'=>'', 'cond'=>'', 'avail'=>'', 'min'=>null, 'max'=>null, 'q'=>'', 'rate'=>1];
    $types[$k] = [];
    foreach($PRODUCTS as $p) if(shop_match($p, $F)) $types[$k][ptype($p)] = true;
  }
  return isset($types[$k][$t]) ? [$label ?? PTYPES[$t][0], url('catalog', $extra + ['type'=>$t])] : null;
}
function main_menu(){
  global $page, $cat, $f_lang, $f_avail, $f_type, $info, $CATEGORIES;
  $on_cat = $page === 'catalog';
  $m = [];
  $m[] = ['Shop all', url('catalog'), $on_cat && !$cat && $f_lang === '' && $f_avail === '' && $f_type === '', []];
  $m[] = ['Pokémon English', url('catalog', ['lang'=>'english']), $on_cat && $cat !== 'onepiece' && $f_lang === 'english', [
    ['Products', nav_links([nav_type('booster-boxes', null, ['lang'=>'english']), nav_type('etb', null, ['lang'=>'english']), nav_type('pc-etb', null, ['lang'=>'english']),
      nav_type('bundles', null, ['lang'=>'english']), nav_type('upc', null, ['lang'=>'english']), nav_type('collections', null, ['lang'=>'english']),
      nav_type('tins', null, ['lang'=>'english']), nav_type('build-battle', null, ['lang'=>'english']), nav_type('packs', null, ['lang'=>'english']),
      nav_type('singles', null, ['lang'=>'english']), nav_type('graded', null, ['lang'=>'english'])])],
    ['Series', nav_links([nav_series('mega-en', 'Mega Evolution'), nav_series('sv-en', 'Scarlet & Violet'), nav_series('swsh-en', 'Sword & Shield'), ['All Pokémon sets', url('sets')]])],
    ['Popular sets', nav_links([nav_set('30th-celebration', '30th Celebration'), nav_set('delta-reign', 'Delta Reign'), nav_set('phantasmal-flames', 'Phantasmal Flames'),
      nav_set('prismatic-evolutions', 'Prismatic Evolutions'), nav_set('scarlet-violet-151', '151'), nav_set('destined-rivals', 'Destined Rivals')])]]];
  $m[] = ['Pokémon Japanese', url('catalog', ['lang'=>'japanese']), $on_cat && $cat !== 'onepiece' && $f_lang === 'japanese', [
    ['Products', nav_links([nav_type('booster-boxes', null, ['lang'=>'japanese']), nav_type('decks', null, ['lang'=>'japanese']), nav_type('collections', null, ['lang'=>'japanese']),
      nav_type('singles', null, ['lang'=>'japanese']), nav_type('graded', null, ['lang'=>'japanese']), ['All Japanese products', url('catalog', ['lang'=>'japanese'])]])],
    ['Series', nav_links([nav_series('exstar', 'ex★ (new)'), nav_series('mega', 'Mega Evolution'), nav_series('sv', 'Scarlet & Violet'), nav_series('swsh', 'Sword & Shield')])],
    ['Popular sets', nav_links([nav_set('eevee-heroes-s6a', 'Eevee Heroes'), nav_set('vstar-universe-s12a', 'VSTAR Universe'), nav_set('shiny-treasure-ex-sv4a', 'Shiny Treasure ex'),
      nav_set('151', '151 (SV2a)'), nav_set('storm-emeralda', 'Storm Emeralda'), nav_set('mega-dream-ex', 'Mega Dream ex'), ['30th Celebration card list', url('cardlist', ['cl'=>'30th-celebration'])]])]]];
  if(isset($CATEGORIES['onepiece'])) $m[] = ['One Piece', url('catalog', ['cat'=>'onepiece']), $on_cat && $cat === 'onepiece', [
    ['Products', nav_links([nav_type('booster-boxes', null, ['cat'=>'onepiece']), nav_type('decks', 'Starter decks', ['cat'=>'onepiece']), nav_type('collections', 'Collections & sets', ['cat'=>'onepiece']),
      nav_type('packs', 'Packs', ['cat'=>'onepiece']), nav_type('singles', 'Single cards', ['cat'=>'onepiece']), nav_type('graded', 'Graded cards', ['cat'=>'onepiece']), nav_type('accessories', 'Accessories', ['cat'=>'onepiece']), nav_cat('onepiece', 'Preorders', ['avail'=>'preorder']), nav_cat('onepiece', 'All One Piece')])],
    ['By language', nav_links([['One Piece English', url('catalog', ['cat'=>'onepiece', 'lang'=>'english'])], ['One Piece Japanese', url('catalog', ['cat'=>'onepiece', 'lang'=>'japanese'])]])],
    ['Learn', nav_links([card_lists() ? ['Card lists, OP-13 to OP-17', url('cardlists')] : null, guide_by_slug('one-piece-card-game-booster-box-guide') ? ['One Piece booster box guide', url('guide', ['g'=>'one-piece-card-game-booster-box-guide'])] : null])]]];
  $m[] = ['Product types', url('catalog'), $on_cat && ($f_type !== '' || $cat === 'accessories'), [
    ['Sealed boxes', nav_links([nav_type('booster-boxes'), nav_type('etb'), nav_type('pc-etb'), nav_type('bundles'), nav_type('cases')])],
    ['Collections & decks', nav_links([nav_type('upc'), nav_type('collections'), nav_type('tins'), nav_type('build-battle'), nav_type('decks'), nav_type('packs')])],
    ['Cards & supplies', nav_links([nav_type('singles'), nav_type('graded'), nav_type('accessories'), ['Everything we stock', url('catalog')]])]]];
  $m[] = ['Sets', url('sets'), in_array($page, ['sets', 'set', 'series'], true), sets_menu(), 'wide'];
  $m[] = ['Preorders', url('catalog', ['avail'=>'preorder']), $on_cat && !$cat && $f_avail === 'preorder', []];
  $m[] = ['Wholesale', info_page('wholesale') ? url('page', ['pg'=>'wholesale']) : url('how'),
    in_array($page, ['how','moq','b2b','track','cases'], true) || ($page === 'page' && ($info['slug'] ?? '') === 'wholesale'), [
    ['Buying wholesale', nav_links([['How it works', url('how')], info_page('wholesale') ? ['Wholesale terms', url('page', ['pg'=>'wholesale'])] : null,
      ['Minimum order quantities', url('moq')], ['Sealed cases', url('cases')]])],
    ['Get in touch', nav_links([['Request a bulk quote', url('quote')], ['Join the B2B list', url('b2b')], ['Track an order', url('track')], ['Contact', url('contact')]])]]];
  return $m;
}
/* the Sets menu: every set we stock, a column per series (English, then Japanese), newest and preorders first */
function sets_menu(){
  global $SERIES;
  $cols = [];
  foreach(['mega-en'=>'EN', 'sv-en'=>'EN', 'swsh-en'=>'EN', 'exstar'=>'JP', 'mega'=>'JP', 'sv'=>'JP', 'swsh'=>'JP'] as $sk=>$lang){
    if(!isset($SERIES[$sk]) || !($ss = array_values(series_sets($sk)))) continue;
    $fresh = fn($st)=>count(array_filter(set_products($st['name']), fn($p)=>in_array($p['status'], ['new', 'preorder'], true))) ? 0 : 1;
    $ss = array_map(fn($st, $i)=>[$fresh($st), $i, $st], $ss, array_keys($ss)); usort($ss, fn($x, $y)=>[$x[0], $x[1]] <=> [$y[0], $y[1]]);
    $ss = array_column($ss, 2);
    $links = array_map(fn($st)=>[set_name($st).(($st['code'] ?? '') !== '' ? ' · '.$st['code'] : ''), url('set', ['s'=>$st['slug']])], array_slice($ss, 0, 7));
    if(count($ss) > 7) $links[] = ['All '.count($ss).' sets →', url('series', ['s'=>$SERIES[$sk]['slug']])];
    $cols[] = [preg_replace('/\s*\((English|Japanese)\)$/', '', $SERIES[$sk]['name']).' · '.$lang, $links, url('series', ['s'=>$SERIES[$sk]['slug']])];
  }
  return $cols;
}
/* one-tap picks above a product list, for the brand being browsed */
function quick_picks($ctx, $n_pre){
  global $page, $cat, $filtered, $f_avail, $f_lang, $f_type;
  $q = []; $add = function($row, $on=false) use(&$q){ if($row) $q[] = [$row[0], $row[1], $on]; };
  if($ctx === 'english' || $ctx === 'japanese'){
    $add([$ctx === 'english' ? 'All English' : 'All Japanese', url('catalog', ['lang'=>$ctx])], !$filtered && $f_type === '');
    foreach(array_keys(PTYPES) as $t) $add(nav_type($t, null, ['lang'=>$ctx]));
  } elseif($ctx === 'onepiece'){
    $add(['All One Piece', url('catalog', ['cat'=>'onepiece'])], !$filtered && $f_type === '' && $f_lang === '');
    foreach(['booster-boxes', 'decks', 'collections', 'packs', 'singles', 'graded', 'accessories'] as $t) $add(nav_type($t, null, ['cat'=>'onepiece']));
    $add(nav_cat('onepiece', 'Preorders', ['avail'=>'preorder']), $f_avail === 'preorder');
  } else {
    $add(['All products', url('catalog')], $page === 'catalog' && !$cat && $f_lang === '' && !$filtered && $f_type === '');
    $add(['Pokémon English', url('catalog', ['lang'=>'english'])]); $add(['Pokémon Japanese', url('catalog', ['lang'=>'japanese'])]);
    $add(nav_cat('onepiece', 'One Piece'));
    foreach(['booster-boxes', 'etb', 'pc-etb', 'bundles', 'upc', 'tins', 'singles', 'graded', 'accessories'] as $t) $add(nav_type($t));
    if($n_pre) $add(['Preorders', url('catalog', ['avail'=>'preorder'])], $f_avail === 'preorder');
  }
  return $q;
}
/* customer reviews */
function reviews_for($pid){ global $REVIEWS; return array_values(array_filter($REVIEWS, fn($r)=>($r['product'] ?? '') === $pid)); }
function stars($n){ $n = max(0, min(5, (float)$n)); $full = (int)floor($n + 0.25);
  return '<span class="stars" role="img" aria-label="'.number_format($n, 1).' out of 5 stars">'.str_repeat('★', $full).'<i>'.str_repeat('★', 5 - $full).'</i></span>'; }
function review_avg($rs){ return $rs ? round(array_sum(array_column($rs, 'rating')) / count($rs), 1) : 0; }
function review_card($r, $show_product=true){
  global $COUNTRIES; $p = ($r['product'] ?? '') !== '' ? product($r['product']) : null; ?>
  <article class="rev">
    <div class="rev-top"><?= stars($r['rating']) ?><?php if(!empty($r['verified'])): ?><span class="ver">✓ Verified order</span><?php endif; ?></div>
    <?php if(($r['title'] ?? '') !== ''): ?><h3><?= h($r['title']) ?></h3><?php endif; ?>
    <p><?= nl2br(h($r['text'])) ?></p>
    <div class="rev-by"><b><?= h($r['name']) ?></b><?= ($r['country'] ?? '') !== '' && isset($COUNTRIES[$r['country']]) ? ' · '.h($COUNTRIES[$r['country']]) : '' ?> · <time datetime="<?= h($r['date']) ?>"><?= h(date('j M Y', strtotime($r['date']))) ?></time></div>
    <?php if($show_product && $p): ?><a class="rev-prod" href="<?= h(url('product', ['id'=>$p['id']])) ?>"><?= h($p['name']) ?> →</a><?php endif; ?>
  </article>
<?php }
/* this page's address relative to the shop, for "add and stay here" */
function here_path(){
  global $BASE;
  $u = (string)($_SERVER['REQUEST_URI'] ?? '');
  if(strpos($u, $BASE) === 0) $u = substr($u, strlen($BASE));
  return preg_replace('/[\r\n]/', '', $u);
}

function cur_code(){
  global $CURRENCIES;
  $c = $_GET['cur'] ?? $_SESSION['cur'] ?? 'USD';
  if(!is_string($c) || !isset($CURRENCIES[$c])) $c = 'USD';
  $_SESSION['cur'] = $c;
  return $c;
}

function money($usd){
  global $CURRENCIES;
  $c = cur_code(); $m = $CURRENCIES[$c];
  return $m['sym'] . number_format($usd * $m['rate'], $m['dec']);
}

/* whole units, for round numbers like the free-shipping threshold */
function money_whole($usd){
  global $CURRENCIES;
  $m = $CURRENCIES[cur_code()];
  return $m['sym'] . number_format(round($usd * $m['rate']), 0);
}

function cart(){ return $_SESSION['cart'] ?? []; }
function cart_units(){ $n=0; foreach(cart() as $q) $n += $q; return $n; }
function cart_lines(){
  $lines = [];
  foreach(cart() as $id=>$qty){
    $p = product($id); if(!$p) continue;
    $u = unit_price($p,$qty);
    $lines[] = ['p'=>$p,'qty'=>$qty,'unit'=>$u,'total'=>round($u*$qty, 2),'saved'=>round(($p['ladder'][0][1]-$u)*$qty, 2)];
  }
  return $lines;
}
function cart_total(){ $t=0; foreach(cart_lines() as $l) $t += $l['total']; return round($t, 2); }
function cart_saved(){ $t=0; foreach(cart_lines() as $l) $t += $l['saved']; return round($t, 2); }
function cart_weight(){ $kg=0; foreach(cart_lines() as $l) $kg += (float)($l['p']['weight'] ?? 0) * $l['qty']; return $kg; }

/* ---------------- URLS ----------------
   Clean addresses (Admin → Settings; needs .htaccess support, i.e. Apache or LiteSpeed):
     /shop  /booster-boxes  /products/{id}  /sets  /sets/{set or series}  /cards/{collection}  /guides/{guide}  /cart …
   Otherwise index.php?p=…  Links are written relative to <base href>, so the shop also works in a subfolder. */
/* the link-preview image (assets/site), until you upload your own in Settings */
const SITE_SHARE = 'assets/site/share-pokarumi.jpg';   /* 1200 x 630 */
const SITE_HERO  = 'assets/site/pokemon-30th-celebration-elite-trainer-box.webp';
const SITE_PACK  = 'assets/site/pokemon-30th-celebration-booster-pack.webp';
const SITE_ETB_IN = 'assets/site/pokemon-30th-celebration-elite-trainer-box-contents.webp';
/* a picture for the home page: the file in assets/site when it was uploaded, otherwise the first of these products'
   photos that exists, so the hero and the 30th Celebration feature never show empty when a file is missing */
function site_pic($file, $ids=[]){
  if(is_file(FK_ROOT.'/'.$file)) return $file;
  foreach($ids as $id) if($ph = photos($id)) return $ph[0];
  return '';
}
$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/').'/';
const PAGE_PATHS = ['cart'=>'cart', 'checkout'=>'checkout', 'received'=>'order-received', 'how'=>'how-it-works',
                    'shipping'=>'shipping', 'returns'=>'returns', 'payment'=>'payment-methods', 'faq'=>'faq', 'contact'=>'contact',
                    'cases'=>'sealed-cases', 'moq'=>'minimum-order-quantities', 'quote'=>'request-a-quote', 'b2b'=>'b2b-list',
                    'track'=>'track-order', 'reviews'=>'reviews', 'sets'=>'sets', 'guides'=>'guides', 'cardlists'=>'card-lists', 'sitemap'=>'sitemap.xml', 'pay'=>'pay', 'paystatus'=>'pay-status',
                    'legal'=>'legal-notice', 'legal_ja'=>'ja/legal-notice'];
/* older addresses that now live on another page: path => [page, #section] */
const MOVED_PATHS = ['shipping-returns'=>['shipping', '']];

/* the square logo mark when the brand has no drawn seal: the brand's first letter */
function brand_mark(){
  global $CONFIG;
  return mb_strtoupper(mb_substr(trim((string)$CONFIG['brand']), 0, 1));
}


function cat_slug($key){ global $CATEGORIES; return ($CATEGORIES[$key]['slug'] ?? '') ?: slugify($CATEGORIES[$key]['label'] ?? $key); }

function url($p, $extra=[]){
  global $CONFIG;
  if(empty($CONFIG['pretty_urls'])) return $p === 'home' && !$extra ? './' : 'index.php?'.http_build_query(['p'=>$p] + $extra);
  $pull = function($k) use(&$extra){ $v = (string)($extra[$k] ?? ''); unset($extra[$k]); return $v; };
  switch($p){
    case 'home':       $path = ''; break;
    case 'catalog':    $c = $pull('cat'); $path = $c !== '' ? cat_slug($c) : 'shop'; break;
    case 'product':    $path = 'products/'.rawurlencode($pull('id')); break;
    case 'set':
    case 'series':     $path = 'sets/'.rawurlencode($pull('s')); break;
    case 'collection': $path = 'cards/'.rawurlencode($pull('c')); break;
    case 'guide':      $path = 'guides/'.rawurlencode($pull('g')); break;
    case 'cardlist':   $path = 'card-lists/'.rawurlencode(card_list_key($pull('cl')).'-card-list'); break;
    case 'page':       $path = rawurlencode($pull('pg')); break;
    case 'customs':    $path = 'shipping/'.rawurlencode($pull('c')); break;
    default:           $paths = PAGE_PATHS; $path = $paths[$p] ?? '';
  }
  return ($path === '' ? './' : $path).($extra ? '?'.http_build_query($extra) : '');
}

/* absolute link for canonical tags, sitemaps and structured data */
function abs_url($p, $extra=[]){ global $CONFIG; $u = url($p, $extra); return rtrim($CONFIG['domain'], '/').'/'.($u === './' ? '' : $u); }

function go_to($p, $extra=[]){ global $BASE; $u = url($p, $extra); header('Location: '.$BASE.($u === './' ? '' : $u)); exit; }

/* request path → page, for clean addresses */
function route_from_path(){
  global $BASE, $CATEGORIES;
  $path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
  if(strpos($path, $BASE) === 0) $path = substr($path, strlen($BASE));
  $path = trim($path, '/');
  if($path === '' || $path === 'index.php') return null;
  if($path === 'rewrite-check') return ['p'=>'rewritecheck'];
  if($path === 'admin' || $path === 'login'){ header('Location: '.$BASE.'admin.php', true, 302); exit; }   /* easy to remember */
  $seg = explode('/', $path);
  if(count($seg) === 1){
    if($path === 'shop') return ['p'=>'catalog'];
    foreach($CATEGORIES as $k=>$c){ if(cat_slug($k) === $path) return ['p'=>'catalog', 'cat'=>$k]; }
    $pages = array_flip(PAGE_PATHS);
    if(isset($pages[$path])) return ['p'=>$pages[$path]];
    if(info_page($path)) return ['p'=>'page', 'pg'=>$path];
    if(isset(MOVED_PATHS[$path])) return ['p'=>MOVED_PATHS[$path][0], 'moved'=>MOVED_PATHS[$path][1]];
  } elseif(count($seg) === 2){
    [$a, $b] = $seg;
    if($a === 'products') return ['p'=>'product', 'id'=>$b];
    if($a === 'sets')     return ['p'=>series_by_slug($b) ? 'series' : 'set', 's'=>$b];
    if($a === 'cards')    return ['p'=>'collection', 'c'=>$b];
    if($a === 'guides')   return ['p'=>'guide', 'g'=>$b];
    if($a === 'card-lists') return ['p'=>'cardlist', 'cl'=>$b];
    if($a === 'shipping') return ['p'=>'customs', 'c'=>$b];
    if($a === 'ja' && $b === 'legal-notice') return ['p'=>'legal_ja'];
  }
  return ['p'=>'notfound'];
}

/* ---------------- One Piece card lists (OP-13 to OP-17, data in inc/card-lists.php) ---------------- */
const CL_RARITY = ['L'=>'Leader', 'SEC'=>'Secret Rare', 'SR'=>'Super Rare', 'R'=>'Rare', 'UC'=>'Uncommon', 'C'=>'Common', 'SP'=>'Special card', 'TR'=>'Treasure Rare'];
function card_lists(){ static $c = null; if($c === null){ $f = FK_ROOT.'/inc/card-lists.php'; $c = is_file($f) ? (array)(require $f) : []; } return $c; }
function card_list_key($s){
  $s = strtolower(trim((string)$s));
  if(isset(card_lists()[$s]) || isset(POKE_LISTS[$s])) return $s;
  return preg_match('/^(.+)-card-list$/', $s, $m) && (isset(card_lists()[$m[1]]) || isset(POKE_LISTS[$m[1]])) ? $m[1] : '';
}
function card_list_for($id){ foreach(card_lists() as $k=>$c){ if(in_array($id, $c['products'], true)) return $k; } return ''; }
function cl_norm($s){ return trim(preg_replace('/[\s.\-\/·"]+/u', ' ', mb_strtolower($s))); }
function card_list_stats($c){
  $s = ['base'=>0, 'alt'=>0, 'r'=>[], 'all'=>[], 'leaders'=>[], 'sec'=>[], 'sp'=>0, 'tr'=>[], 'colors'=>[], 'types'=>[], 'eb'=>0];
  foreach($c['cards'] as $r){
    [$no, $alt, $rar, $type, $name, , $col] = $r;
    if($alt) $s['alt']++; else { $s['base']++; $s['r'][$rar] = ($s['r'][$rar] ?? 0) + 1; }
    $s['all'][$rar] = ($s['all'][$rar] ?? 0) + 1;
    if($rar === 'L' && !$alt) $s['leaders'][] = [$no, $name, $col];
    if($rar === 'SEC' && !$alt) $s['sec'][] = $name;
    if($rar === 'SP') $s['sp']++;
    if($rar === 'TR') $s['tr'][] = $name;
    foreach(explode('/', $col) as $x) if($x !== '') $s['colors'][$x] = true;
    $s['types'][$type] = true;
    if($c['eb'] !== '' && !$alt && strpos($no, $c['eb'].'-') === 0) $s['eb']++;
  }
  return $s;
}
function cl_and($a){ $a = array_values(array_unique($a)); return count($a) > 1 ? implode(', ', array_slice($a, 0, -1)).' and '.end($a) : ($a[0] ?? ''); }
function cl_products($c){ return array_values(array_filter(array_map('product', $c['products']), fn($p)=>$p && empty($p['hidden']))); }

/* Pokarumi's wording for the card list pages: card shops, breakers and resellers */
function cl_copy($k, $c, $s){
  $code = $c['code']; $name = $c['name']; $rel = date('j F Y', strtotime($c['release']));
  $secs = cl_and($s['sec']); $tr = cl_and($s['tr']);
  $x = [];
  $x['lede'] = 'The complete '.$code.' '.$name.' checklist: '.$c['theme'].'. '.$s['base'].' cards and '.$s['alt'].' parallels from the English '.$c['en_code'].' release, searchable by name, number or trait, for pricing singles and answering customers.';
  $x['cta'] = 'Wholesale '.$code.' boxes';
  $x['h_chase'] = 'The cards that sell '.$code.' boxes';
  $x['chase'] = 'Customers open '.$code.' for the Secret Rares ('.$secs.')'.($s['sp'] ? ', the '.$s['sp'].' SP cards' : '').($tr !== '' ? ' and the Treasure Rare, '.$tr : '').'. Parallel versions of the Secret Rares are the top-priced pulls. Leaders sell steadily as singles to players building decks, while commons and uncommons move best as playsets or bulk lots.';
  $x['eb'] = 'Stocking English? The '.$c['en_code'].' box includes '.$s['eb'].' extra cards from EGGHEAD CRISIS (EB-04), numbered EB04 and listed after the '.$code.' cards. The Japanese '.$code.' box does not have them, because Japan sold EB-04 separately.';
  $x['leaders'] = 'Leaders decide which decks players build, so they drive demand for the rest of each colour. '.$code.' adds '.count($s['leaders']).':';
  $x['rar_note'] = 'A parallel is an alternate-art version with the same card number. SP cards and the Treasure Rare are parallels of cards from earlier sets and keep their original numbers.';
  $x['h_buy'] = $code.' booster boxes at trade prices';
  $x['buy'] = 'Both editions at bulk prices with no account to open: the price per box drops at every tier, and orders leave Japan tracked with a commercial invoice.';
  $x['faq'] = [
    ['How many cards are in '.$code.'?', 'The English '.$c['en_code'].' release has '.$s['base'].' cards plus '.$s['alt'].' parallel and special versions, '.count($c['cards']).' in all.'],
    ['Which '.$code.' cards sell best as singles?', 'The Secret Rares ('.$secs.') and their parallels'.($s['sp'] ? ', the SP cards' : '').($tr !== '' ? ', the Treasure Rare' : '').' and the Leaders players need for current decks. Commons and uncommons sell best as playsets or in bulk.'],
    ['When was '.$code.' released in English?', 'The English '.$c['en_code'].' set came out on '.$rel.'. The Japanese edition is released first, a few months earlier.'],
    ['Should I stock the Japanese or English '.$code.'?', $c['eb'] !== ''
      ? 'It depends on your players. The English '.$c['en_code'].' box has '.$s['eb'].' more cards, from EGGHEAD CRISIS (EB-04). The Japanese box has the '.$code.' cards only and suits collectors who prefer Japanese prints.'
      : 'It depends on your customers. The main card list is the same in both, so players can use either; collectors often prefer Japanese prints, and a few special-art cards differ between editions.'],
    ['How many packs are in a '.$code.' booster box?', 'English '.$c['en_code'].' boxes hold 24 packs of 12 cards; Japanese '.$code.' boxes hold 24 packs of 6 cards.'],
  ];
  return $x;
}
function cl_meta($c, $s){ $code = $c['code']; return [$code.' Card List & Checklist: '.$c['name'],
  'Complete '.str_replace('-', '', $code).' card list for '.$c['name'].': '.$s['base'].' cards and '.$s['alt'].' parallels by rarity, colour and number, plus the chase cards that sell boxes. Wholesale from Japan.',
  $code.' card list: '.$c['name']]; }

/* ---------------- Pokémon card lists, built from the singles in the shop (prices stay live) ---------------- */
const POKE_LISTS = ['30th-celebration'=>['set'=>'30th Celebration', 'code'=>'30th', 'name'=>'30th Celebration', 'tag'=>'Pokémon 30th Anniversary']];
const PK_RARITY = ['Special Illustration Rare'=>'SIR', 'Illustration Rare'=>'IR', 'Ultra Rare'=>'UR', 'Double Rare'=>'RR', 'Rare'=>'R', 'Uncommon'=>'U', 'Common'=>'C',
                   'Promo'=>'PR', 'Classic Collection'=>'CLC', 'Energy'=>'E'];
const PK_GROUPS = ['main'=>'Main set', 'secret'=>'Secret rares', 'energy'=>'Holofoil Energy', 'promo'=>'Promos', 'classic'=>'Classic Collection'];
function poke_list_for($p){ foreach(POKE_LISTS as $k=>$l){ if(($p['set'] ?? '') === $l['set']) return $k; } return ''; }
function poke_list_rows($k){
  global $PRODUCTS; static $cache = [];
  if(isset($cache[$k])) return $cache[$k];
  $set = POKE_LISTS[$k]['set']; $rows = [];
  foreach($PRODUCTS as $p){
    if(($p['set'] ?? '') !== $set || empty($p['card']) || !empty($p['hidden']) || ($p['cond'] ?? 'Sealed') === 'Sealed' || stripos($p['name'], 'Assorted') !== false) continue;
    $cd = $p['card']; $no = (string)($cd['no'] ?? ''); $rar = (string)($cd['rarity'] ?? '');
    $num = (int)$no; $den = strpos($no, '/') !== false ? (int)explode('/', $no)[1] : 0;
    if($rar === '' && preg_match('/\bEnergy\b/', $p['name'])) $rar = 'Energy';
    $grp = $rar === 'Classic Collection' ? 'classic' : ($rar === 'Energy' ? 'energy' : ($rar === 'Promo' ? 'promo' : ($den && $num > $den ? 'secret' : 'main')));
    $nm = preg_replace('/ — '.preg_quote($set, '/').'$/u', '', $p['name']);
    $nm = preg_replace('/ \d{3}(\/\d+)?$/', '', $nm);
    $nm = preg_replace('/^(\S+) \1\b/u', '$1', $nm);
    $rows[] = ['p'=>$p, 'no'=>$no, 'num'=>$num, 'grp'=>$grp, 'name'=>$nm, 'rar'=>$rar, 'type'=>(string)($cd['etype'] ?? ''), 'price'=>unit_price($p, $p['moq'])];
  }
  $go = array_flip(array_keys(PK_GROUPS));
  usort($rows, fn($a, $b)=>[$go[$a['grp']], $a['num'], $a['no']] <=> [$go[$b['grp']], $b['num'], $b['no']]);
  return $cache[$k] = $rows;
}
function poke_list_stats($rows){
  $s = ['n'=>count($rows), 'g'=>array_fill_keys(array_keys(PK_GROUPS), 0), 'r'=>[], 'types'=>[], 'pika'=>[], 'min'=>null, 'top'=>[], 'classic'=>[]];
  foreach($rows as $r){
    $s['g'][$r['grp']]++;
    if($r['rar'] !== '') $s['r'][$r['rar']] = ($s['r'][$r['rar']] ?? 0) + 1;
    if($r['type'] !== '') $s['types'][$r['type']] = true;
    if($r['grp'] === 'main' && $r['name'] === 'Pikachu') $s['pika'][] = $r['num'];
    if($r['grp'] === 'classic') $s['classic'][] = $r['name'];
    $s['min'] = $s['min'] === null ? $r['price'] : min($s['min'], $r['price']);
  }
  $top = $rows; usort($top, fn($a, $b)=>$b['price'] <=> $a['price']); $s['top'] = array_slice($top, 0, 6);
  return $s;
}
function poke_list_sealed($k){
  $ps = array_values(array_filter(set_products(POKE_LISTS[$k]['set']), fn($p)=>empty($p['card']) && empty($p['hidden']) && can_order($p)));
  usort($ps, fn($a, $b)=>(ptype($b) === 'booster-boxes') <=> (ptype($a) === 'booster-boxes') ?: $b['ladder'][0][1] <=> $a['ladder'][0][1]);
  return array_slice($ps, 0, 8);
}
/* the card list link on a product page: [address, sentence] or null */
function cl_product_link($p){
  if($k = card_list_for($p['id'])){ $c = card_lists()[$k]; return [url('cardlist', ['cl'=>$k]), $c['code'], count($c['cards'])]; }
  if($k = poke_list_for($p)){ $n = count(poke_list_rows($k)); return $n >= 20 ? [url('cardlist', ['cl'=>$k]), POKE_LISTS[$k]['name'], $n] : null; }
  return null;
}
function cl_js(){ ?>
  <script>
  (function(){
    var t = document.getElementById('cltable'); if(!t) return;
    var tb = t.tBodies[0], rows = [].slice.call(tb.rows), q = document.getElementById('clq'), col = document.getElementById('clcol'), typ = document.getElementById('cltype'),
        alt = document.getElementById('clalt'), srt = document.getElementById('clsort'), chips = [].slice.call(document.querySelectorAll('.clchips button')), cnt = document.getElementById('clcount'),
        empty = document.getElementById('clempty'), wrap = document.getElementById('clwrap'), rar = '', tm;
    function norm(s){ return s.toLowerCase().replace(/[\s.\-\/·"]+/g, ' ').trim(); }
    function run(){
      var v = norm(q.value), c = col.value, ty = typ.value, a = alt.checked, n = 0;
      rows.forEach(function(r){
        var d = r.dataset, ok = (!rar || d.r === rar) && (!c || (' ' + d.c + ' ').indexOf(' ' + c + ' ') > -1) && (!ty || d.t === ty) && (!a || d.a === '1') && (!v || d.s.indexOf(v) > -1);
        r.hidden = !ok; if(ok) n++;
      });
      cnt.textContent = n === rows.length ? 'Showing all ' + n + ' cards' : 'Showing ' + n + ' of ' + rows.length + ' cards';
      empty.hidden = n > 0; wrap.hidden = n === 0;
    }
    function sort(){
      var m = srt.value, s = rows.slice();
      if(m === 'hi') s.sort(function(x, y){ return y.dataset.p - x.dataset.p; });
      else if(m === 'lo') s.sort(function(x, y){ return x.dataset.p - y.dataset.p; });
      else s.sort(function(x, y){ return x.dataset.n - y.dataset.n; });
      s.forEach(function(r){ tb.appendChild(r); });
    }
    q.addEventListener('input', function(){ clearTimeout(tm); tm = setTimeout(run, 120); });
    col.addEventListener('change', run); typ.addEventListener('change', run); alt.addEventListener('change', run);
    if(srt) srt.addEventListener('change', sort);
    chips.forEach(function(b){ b.addEventListener('click', function(){ rar = b.dataset.r; chips.forEach(function(x){ x.setAttribute('aria-pressed', x === b ? 'true' : 'false'); }); run(); }); });
    document.getElementById('clreset').addEventListener('click', function(){ q.value = ''; col.value = ''; typ.value = ''; alt.checked = false; rar = ''; if(srt){ srt.value = ''; sort(); } chips.forEach(function(x, i){ x.setAttribute('aria-pressed', i ? 'false' : 'true'); }); run(); q.focus(); });
  })();
  </script>
<?php }

/* Pokarumi's wording for Pokémon card lists */
function cl_poke_meta($l, $s){ return [$l['name'].' Card List & Checklist: Pokémon 30th Anniversary',
  'Complete Pokémon '.$l['name'].' checklist with live single prices: '.$s['n'].' cards by number and rarity, the chase cards that sell boxes, and 30th Anniversary boxes wholesale.',
  'Pokémon '.$l['name'].' card list']; }
function cl_poke_copy($l, $s){
  $nm = $l['name']; $top = $s['top'][0] ?? null; $cl3 = cl_and(array_slice($s['classic'], 0, 3)); $pk = $s['pika'];
  $tn = cl_and(array_map(fn($r)=>$r['name'], array_slice($s['top'], 0, 4)));
  return [
    'lede'=>'The full English '.$nm.' checklist with our current single prices: '.$s['g']['main'].' main-set cards, '.$s['g']['secret'].' secret rares, '.count($pk).' Pikachu and the Classic Collection. Price your singles case, check a want list, or add cards to your order straight from the table.',
    'cta'=>'Wholesale '.$nm.' boxes',
    'h_top'=>'The cards that sell '.$nm.' boxes',
    'top'=>'Customers open '.$nm.' for '.$tn.'. These are the top singles by our current prices; sort the table by price for the full picture.',
    'pika'=>'Numbers '.sprintf('%03d', min($pk ?: [0])).' to '.sprintf('%03d', max($pk ?: [0])).' are '.count($pk).' different Pikachu. Collectors try to complete the run, so they sell well as singles and as full sets.',
    'classic'=>'The Classic Collection reprints '.count($s['classic']).' well-known cards, including '.$cl3.', with their original numbers. Older collectors buy these on sight, which helps a box sell through.',
    'note'=>'Secret rares are numbered past 128, the size of the main set. Holofoil Energy and promos follow the main set.',
    'h_buy'=>$nm.' boxes at trade prices',
    'buy'=>'Booster boxes, Elite Trainer Boxes and cases at bulk prices with no account to open. The price per unit drops at every tier, and orders ship tracked from Japan with a commercial invoice.',
    'faq'=>[
      ['How many cards are in '.$nm.'?', $s['g']['main'].' main-set cards plus '.$s['g']['secret'].' secret rares, '.$s['g']['classic'].' Classic Collection cards'.($s['g']['energy'] ? ', '.$s['g']['energy'].' holofoil Energy' : '').($s['g']['promo'] ? ' and '.$s['g']['promo'].' promos' : '').': '.$s['n'].' cards in all.'],
      ['Which '.$nm.' cards drive box sales?', 'The Special Illustration Rares and the other secret rares, led at our current prices by '.$tn.'. The '.count($pk).' Pikachu and the Classic Collection also pull in collectors.'],
      ['Can I buy '.$nm.' singles in bulk?', 'Yes. Add any card from this table to your order. For several copies, open the card’s page and set the quantity; sealed boxes, ETBs and cases get cheaper at every tier.'],
      ['What is the Classic Collection?', count($s['classic']).' reprints of earlier Pokémon cards, such as '.$cl3.', that keep their original numbers.'],
      ['How many Pikachu are in '.$nm.'?', count($pk).' different Pikachu, numbered '.sprintf('%03d', min($pk ?: [0])).' to '.sprintf('%03d', max($pk ?: [0])).' in the main set.'],
    ],
    'src'=>'Card numbers and rarities are for the English '.$nm.' set. Prices are our current single-card prices and change with the market. Pokémon is a trademark of its owners; Pokarumi is an independent supplier.',
  ];
}
function cl_index_meta(){ return ['Pokémon & One Piece Card Lists and Set Checklists',
  'Complete checklists for Pokémon 30th Celebration and One Piece OP-13 to OP-17: every card and parallel by rarity and number, for pricing singles and restocking.', 'Card lists'];}
function cl_index_lede(){
  return 'Full checklists for the sets your customers ask about: Pokémon’s 30th Celebration and the One Piece Card Game boosters OP-13 to OP-17. Use them to price singles, check a want list or see which chase cards will sell a set, then restock at trade prices.';
}

/* ---------------- sets, series, collections, guides ---------------- */
/* every set that has products in the shop, in admin order, with its page settings */
function sets_all(){
  global $PRODUCTS, $STORE; static $memo = null;
  if($memo !== null) return $memo;
  $names = [];
  foreach($PRODUCTS as $p){ if($p['set'] !== '') $names[$p['set']] = true; }
  /* (string): PHP turns a set called "151" into the number 151 when it is an array key */
  $order = array_map('strval', array_merge(array_keys($STORE['sets'] ?? []), array_keys($names)));
  $out = [];
  foreach($order as $name){
    if(!isset($names[$name]) || isset($out[$name])) continue;
    $out[$name] = ($STORE['sets'][$name] ?? []) + ['name'=>$name, 'slug'=>'', 'series'=>'', 'code'=>'', 'intro'=>'', 'seo_title'=>'', 'seo_desc'=>''];
    $out[$name]['name'] = $name;
    if($out[$name]['slug'] === '') $out[$name]['slug'] = slugify($name);
  }
  return $memo = $out;
}
/* what's in a set: its products' language (Japanese, English or "English & Japanese"), its game, and the
   product types, for headings and the automatic intro of sets added without one */
function set_name($s){ return preg_replace('/ \((Japanese|English)\)$/', '', $s['name']); }
function set_facts($s){
  $ps = set_products($s['name']);
  $langs = array_values(array_unique(array_map('product_lang', $ps))); sort($langs);
  $game = $ps && count(array_filter($ps, fn($p)=>$p['cat'] === 'onepiece')) === count($ps) ? 'One Piece Card Game' : 'Pokémon TCG';
  $types = [];
  foreach($ps as $p){
    foreach(['Pokémon Center Elite Trainer Box'=>'Pokémon Center Elite Trainer Boxes', 'Elite Trainer Box'=>'Elite Trainer Boxes', 'Booster Display Box'=>'booster boxes',
             'Booster Box'=>'booster boxes', 'Booster Bundle'=>'booster bundles', 'Build & Battle'=>'Build & Battle Boxes', 'Ultra-Premium'=>'Ultra-Premium Collections',
             'Blister'=>'blisters', 'Booster Pack'=>'booster packs', 'Tin'=>'tins', 'Collection'=>'collections', 'Deck'=>'decks', 'Case'=>'sealed cases'] as $k=>$v)
      if(stripos($p['name'], $k) !== false){ $types[$v] = true; break; }
    if($p['cat'] === 'singles') $types['single cards'] = true;
  }
  return ['lang'=>count($langs) === 1 ? $langs[0] : implode(' & ', array_reverse($langs)), 'game'=>$game, 'types'=>array_keys($types), 'n'=>count($ps)];
}
function set_auto_intro($s){
  $f = set_facts($s); $t = $f['types'];
  $list = count($t) > 1 ? implode(', ', array_slice($t, 0, -1)).' and '.end($t) : ($t[0] ?? 'sealed product');
  return set_name($s).' '.($s['code'] !== '' ? '('.$s['code'].') ' : '').'is '.(preg_match('/^[AEIOU]/', $f['lang']) ? 'an ' : 'a ').$f['lang'].' '.$f['game'].' set. We stock '.$f['n'].' '.set_name($s).' product'.($f['n'] === 1 ? '' : 's').': '
    .$list.', each in its factory seal. Every listing shows its bulk prices, and orders leave Japan tracked to any country.';
}

function set_by_slug($slug){ foreach(sets_all() as $s){ if($s['slug'] === $slug) return $s; } return null; }
function set_of($name){ $all = sets_all(); return $all[$name] ?? null; }
function series_by_slug($slug){ global $SERIES; foreach($SERIES as $k=>$s){ if(($s['slug'] ?? '') === $slug) return $s + ['key'=>$k]; } return null; }
function series_sets($key){ return array_filter(sets_all(), fn($s)=>$s['series'] === $key); }
function set_products($name){
  global $PRODUCTS; static $by = null;
  if($by === null){ $by = []; foreach($PRODUCTS as $p) if($p['set'] !== '') $by[(string)$p['set']][] = $p; }
  return $by[(string)$name] ?? [];
}
/* a set's single cards in card-number order */
function cards_by_number($ps){
  usort($ps, fn($a, $b)=>strnatcasecmp($a['card']['no'] ?? '', $b['card']['no'] ?? '') ?: strcmp($a['name'], $b['name']));
  return $ps;
}
/* a product grid, 48 to a page, with a pager that keeps the page's own address ($frag: where the links land) */
function grid_paged($list, $route, $args, $frag=''){
  global $pg_num;
  $per = 48; $pages = (int)ceil(count($list) / $per); $now = min(max(1, $pg_num), max(1, $pages)); ?>
  <div class="grid pgrid"><?php foreach(array_slice(array_values($list), ($now - 1) * $per, $per) as $p) include_card($p); ?></div>
  <?php if($pages > 1): $link = fn($n)=>url($route, $args + ($n > 1 ? ['page'=>$n] : [])).$frag; ?>
  <nav class="pager" aria-label="Pages">
    <?php if($now > 1): ?><a rel="prev" href="<?= h($link($now - 1)) ?>">← Previous</a><?php endif; ?>
    <?php $prev = 0; foreach(page_window($now, $pages) as $i): if($i - $prev > 1): ?><span class="gap" aria-hidden="true">…</span><?php endif; $prev = $i; ?><a href="<?= h($link($i)) ?>"<?= $i === $now ? ' aria-current="page"' : '' ?>><?= $i ?></a><?php endforeach; ?>
    <?php if($now < $pages): ?><a rel="next" href="<?= h($link($now + 1)) ?>">Next →</a><?php endif; ?>
  </nav>
  <?php endif;
}

function collection_by_slug($slug){ global $COLLECTIONS; foreach($COLLECTIONS as $c){ if(($c['slug'] ?? '') === $slug) return $c; } return null; }
function collection_products($c){
  global $PRODUCTS; static $memo = [], $low = null;
  $key = md5(json_encode([$c['match'] ?? '', $c['ids'] ?? [], $c['cond'] ?? '']));
  if(isset($memo[$key])) return $memo[$key];
  if($low === null) $low = array_map(fn($p)=>strtolower($p['name']), $PRODUCTS);   /* lower-case names, once per page */
  $terms = array_filter(array_map('trim', explode(',', strtolower($c['match'] ?? ''))));
  $ids = array_flip($c['ids'] ?? []); $cond = $c['cond'] ?? '';
  $out = [];
  foreach($PRODUCTS as $i=>$p){
    if(isset($ids[$p['id']])){ $out[] = $p; continue; }
    if($cond !== '' && ($p['cond'] ?? 'Sealed') !== $cond) continue;
    if(!$terms){ if($cond !== '') $out[] = $p; continue; }
    foreach($terms as $t){ if(strpos($low[$i], $t) !== false){ $out[] = $p; break; } }
  }
  return $memo[$key] = $out;
}
function info_page($slug){ global $INFO_PAGES; foreach($INFO_PAGES as $pg){ if(($pg['slug'] ?? '') === $slug) return $pg; } return null; }
function guide_by_slug($slug){ global $GUIDES; foreach($GUIDES as $g){ if(($g['slug'] ?? '') === $slug) return $g; } return null; }

/* ---------------- admin-written text ----------------
   blank line = paragraph, "## " / "### " heading, "- " bullet, **bold**, [text](link) — see inc/content.php */
function link_target($t){
  if(preg_match('#^(https?://|mailto:)#i', $t)) return $t;
  if(!preg_match('/^([a-z]+):([^#]+)(#[\w-]+)?$/', $t, $m)) return null;
  if($m[1] === 'page' && $m[2] === 'shipping' && isset($m[3]) && returns_anchor(substr($m[3], 1))) $m[2] = 'returns';
  $to = link_page($m[1], $m[2]);
  return $to === null ? null : $to.($m[3] ?? '');
}
function link_page($kind, $slug){
  $m = [0, $kind, $slug];
  $pages = ['home'=>'home', 'shop'=>'catalog', 'sets'=>'sets', 'guides'=>'guides', 'faq'=>'faq', 'shipping'=>'shipping',
            'returns'=>'returns', 'payment'=>'payment', 'how'=>'how', 'contact'=>'contact', 'cases'=>'cases', 'moq'=>'moq',
            'quote'=>'quote', 'b2b'=>'b2b', 'track'=>'track', 'reviews'=>'reviews', 'legal-notice'=>'legal'];
  switch($m[1]){
    case 'product':  return url('product', ['id'=>$m[2]]);
    case 'category': return url('catalog', ['cat'=>$m[2]]);
    case 'set':      return url(series_by_slug($m[2]) ? 'series' : 'set', ['s'=>$m[2]]);
    case 'cards':    return url('collection', ['c'=>$m[2]]);
    case 'guide':    return url('guide', ['g'=>$m[2]]);
    case 'page':     if($m[2] === 'preorder-list') return url('catalog', ['avail'=>'preorder']);
                     return isset($pages[$m[2]]) ? url($pages[$m[2]]) : (info_page($m[2]) ? url('page', ['pg'=>$m[2]]) : null);
  }
  return null;
}

/* The shipping policy (Admin → Settings) is one text. Its returns, refunds, cancellations and authenticity
   sections show on the Returns page; everything else on Shipping & customs. */
function policy_is_returns($heading){ return (bool)preg_match('/^((if|when) something goes wrong|returns?\b|refunds?\b|cancell?ations?\b|authenticity)/i', trim($heading)); }
function policy_split(){
  global $CONFIG;
  $out = ['ship'=>'', 'ret'=>'', 'ret_anchors'=>[]]; $into = 'ship';
  foreach(explode("\n", str_replace("\r", '', (string)($CONFIG['shipping_policy'] ?? ''))) as $line){
    if(preg_match('/^##\s+(.+)$/', $line, $m)) $into = policy_is_returns($m[1]) ? 'ret' : 'ship';
    if($into === 'ret' && preg_match('/^#{2,3}\s+(.+)$/', $line, $m)) $out['ret_anchors'][slugify($m[1])] = true;
    $out[$into] .= $line."\n";
  }
  return $out;
}
/* a link to a returns section of the shipping text, e.g. page:shipping#returns, goes to the Returns page */
function returns_anchor($a){ static $set = null; if($set === null) $set = policy_split()['ret_anchors']; return isset($set[$a]); }
function rich_inline($s){
  $bold = fn($x)=>preg_replace('/\*\*(.+?)\*\*/u', '<strong>$1</strong>', $x);
  $out = ''; $pos = 0;
  preg_match_all('/\[([^\]]+)\]\(([^)\s]+)\)/u', $s, $links, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
  foreach($links as $l){
    $out .= $bold(h(substr($s, $pos, $l[0][1] - $pos)));
    $href = link_target($l[2][0]);
    $out .= $href !== null ? '<a href="'.h($href).'">'.$bold(h($l[1][0])).'</a>' : $bold(h($l[1][0]));
    $pos = $l[0][1] + strlen($l[0][0]);
  }
  return $out.$bold(h(substr($s, $pos)));
}
function rich($text){
  $html = ''; $para = []; $list = ''; $rows = [];   /* $list: '', 'ul' or 'ol'; $rows: "| a | b |" table lines */
  $table = function() use(&$html, &$rows){
    if(!$rows) return;
    $cells = fn($r)=>array_map('trim', explode('|', trim($r, " |")));
    $head = $cells(array_shift($rows));
    $html .= '<div class="tblwrap"><table class="tbl"><thead><tr>'.implode('', array_map(fn($c)=>'<th>'.rich_inline($c).'</th>', $head)).'</tr></thead><tbody>';
    $labels = array_map(fn($c)=>trim(preg_replace('/\[([^\]]+)\]\([^)]*\)|\*\*/', '$1', $c)), $head);
    foreach($rows as $r){ if(preg_match('/^\|?[\s:|-]+$/', $r)) continue;
      $html .= '<tr>'; foreach($cells($r) as $i=>$c) $html .= ($i === 0 ? '<td class="nm">' : '<td data-label="'.h($labels[$i] ?? '').'">').rich_inline($c).'</td>'; $html .= '</tr>'; }
    $html .= '</tbody></table></div>'; $rows = [];
  };
  $flush = function() use(&$html, &$para, &$list, $table){
    if($para){ $html .= '<p>'.rich_inline(implode(' ', $para)).'</p>'; $para = []; }
    if($list){ $html .= "</$list>"; $list = ''; }
    $table();
  };
  foreach(explode("\n", str_replace("\r", '', fill((string)$text))) as $line){
    $line = trim($line);
    if($line === ''){ $flush(); continue; }
    if($line[0] === '|' && substr($line, -1) === '|'){ if($para || $list){ $f = $rows; $rows = []; $flush(); $rows = $f; } $rows[] = $line; continue; }
    if($rows) $table();
    if(preg_match('/^(#{2,3})\s+(.+)$/', $line, $m)){ $flush(); $t = strlen($m[1]); $html .= "<h$t id=\"".h(slugify($m[2]))."\">".rich_inline($m[2])."</h$t>"; continue; }
    if(preg_match('/^(?:([-*])|\d{1,2}[.)])\s+(.+)$/', $line, $m)){   /* "- item" bullets, "1. step" numbered */
      $want = $m[1] !== '' ? 'ul' : 'ol';
      if($para){ $html .= '<p>'.rich_inline(implode(' ', $para)).'</p>'; $para = []; }
      if($list !== $want){ if($list) $html .= "</$list>"; $html .= "<$want>"; $list = $want; }
      $html .= '<li>'.rich_inline($m[2]).'</li>'; continue;
    }
    if($list){ $html .= "</$list>"; $list = ''; }
    $para[] = $line;
  }
  $flush();
  return $html;
}
/* product descriptions: the first paragraph is the summary under the title, the rest is "About this product" */
function desc_parts($text){
  $parts = preg_split('/\n\s*\n/', trim(str_replace("\r", '', (string)$text)), 2);
  return [trim($parts[0] ?? ''), trim($parts[1] ?? '')];
}
/* guides that suit each product type, if they exist */
/* ---------------- internal links ----------------
   The short link text for each guide (the keyword it targets), the guides that go together, and the
   guides each kind of page links to. Guides added in the admin simply use their title. */
const GUIDE_ANCHORS = [
  'japanese-pokemon-cards'=>'Japanese Pokémon cards explained', 'most-expensive-pokemon-cards'=>'Most expensive Pokémon cards',
  'rarest-pokemon-cards'=>'Rarest Pokémon cards', 'pokemon-card-price-checker'=>'Pokémon card price checker',
  'pokemon-card-database'=>'Pokémon card database & card lists', 'where-to-buy-pokemon-cards'=>'Where to buy Pokémon cards',
  'pokemon-card-shops-near-me'=>'Pokémon card shops near me', 'pokemon-card-scanner'=>'Pokémon card scanner apps',
  'pokemon-card-template'=>'Free Pokémon card template', 'how-to-play-pokemon-cards'=>'How to play Pokémon cards',
  'how-to-read-a-pokemon-card'=>'How to read a Pokémon card', 'how-much-does-it-cost-to-grade-a-pokemon-card'=>'How much it costs to grade a Pokémon card',
  'chinese-pokemon-cards'=>'Chinese Pokémon cards', 'coolest-pokemon-cards'=>'Cool Pokémon cards',
  'mew-mewtwo-arceus-pokemon-cards'=>'Mew, Mewtwo & Arceus cards', 'where-to-sell-pokemon-cards'=>'Where to sell Pokémon cards',
  'pokemon-card-size'=>'Pokémon card size', 'how-to-tell-if-a-pokemon-card-is-fake'=>'How to tell if a Pokémon card is fake',
  'pokemon-card-rarities'=>'Pokémon card rarities', 'pokemon-card-values'=>'Pokémon card values',
  'pokemon-center-elite-trainer-box-vs-elite-trainer-box'=>'Pokémon Center ETB vs regular ETB',
  'what-is-a-pokemon-ultra-premium-collection'=>'What is a Pokémon UPC?',
  'pokemon-booster-box-vs-etb-vs-booster-bundle'=>'Booster box vs ETB vs booster bundle',
  'one-piece-card-game-booster-box-guide'=>'One Piece booster box guide',
];
const GUIDE_RELATED = [
  'japanese-pokemon-cards'=>['where-to-buy-pokemon-cards','pokemon-card-database','chinese-pokemon-cards','how-to-read-a-pokemon-card'],
  'most-expensive-pokemon-cards'=>['rarest-pokemon-cards','pokemon-card-values','pokemon-card-price-checker','how-much-does-it-cost-to-grade-a-pokemon-card'],
  'rarest-pokemon-cards'=>['most-expensive-pokemon-cards','pokemon-card-rarities','coolest-pokemon-cards','mew-mewtwo-arceus-pokemon-cards'],
  'pokemon-card-price-checker'=>['pokemon-card-values','pokemon-card-scanner','where-to-sell-pokemon-cards','how-much-does-it-cost-to-grade-a-pokemon-card'],
  'pokemon-card-database'=>['pokemon-card-rarities','pokemon-card-price-checker','japanese-pokemon-cards','how-to-read-a-pokemon-card'],
  'where-to-buy-pokemon-cards'=>['pokemon-card-shops-near-me','japanese-pokemon-cards','pokemon-card-price-checker','how-to-tell-if-a-pokemon-card-is-fake'],
  'pokemon-card-shops-near-me'=>['where-to-buy-pokemon-cards','where-to-sell-pokemon-cards','pokemon-card-scanner','how-to-play-pokemon-cards'],
  'pokemon-card-scanner'=>['pokemon-card-price-checker','pokemon-card-values','how-to-tell-if-a-pokemon-card-is-fake','where-to-sell-pokemon-cards'],
  'pokemon-card-template'=>['pokemon-card-size','how-to-read-a-pokemon-card','how-to-tell-if-a-pokemon-card-is-fake','how-to-play-pokemon-cards'],
  'how-to-play-pokemon-cards'=>['how-to-read-a-pokemon-card','pokemon-card-shops-near-me','coolest-pokemon-cards','pokemon-card-database'],
  'how-to-read-a-pokemon-card'=>['how-to-play-pokemon-cards','pokemon-card-rarities','pokemon-card-template','japanese-pokemon-cards'],
  'how-much-does-it-cost-to-grade-a-pokemon-card'=>['pokemon-card-values','most-expensive-pokemon-cards','how-to-tell-if-a-pokemon-card-is-fake','where-to-sell-pokemon-cards'],
  'chinese-pokemon-cards'=>['how-to-tell-if-a-pokemon-card-is-fake','japanese-pokemon-cards','where-to-buy-pokemon-cards','pokemon-card-database'],
  'coolest-pokemon-cards'=>['rarest-pokemon-cards','mew-mewtwo-arceus-pokemon-cards','pokemon-card-rarities','most-expensive-pokemon-cards'],
  'mew-mewtwo-arceus-pokemon-cards'=>['coolest-pokemon-cards','rarest-pokemon-cards','most-expensive-pokemon-cards','pokemon-card-values'],
  'where-to-sell-pokemon-cards'=>['pokemon-card-price-checker','pokemon-card-values','how-much-does-it-cost-to-grade-a-pokemon-card','pokemon-card-shops-near-me'],
  'pokemon-card-size'=>['pokemon-card-template','how-to-read-a-pokemon-card','how-to-play-pokemon-cards','japanese-pokemon-cards'],
  'how-to-tell-if-a-pokemon-card-is-fake'=>['chinese-pokemon-cards','how-much-does-it-cost-to-grade-a-pokemon-card','where-to-buy-pokemon-cards','pokemon-card-values'],
  'pokemon-card-rarities'=>['rarest-pokemon-cards','coolest-pokemon-cards','how-to-read-a-pokemon-card','pokemon-card-database'],
  'pokemon-card-values'=>['pokemon-card-price-checker','most-expensive-pokemon-cards','how-much-does-it-cost-to-grade-a-pokemon-card','where-to-sell-pokemon-cards'],
  'pokemon-center-elite-trainer-box-vs-elite-trainer-box'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','what-is-a-pokemon-ultra-premium-collection','where-to-buy-pokemon-cards','japanese-pokemon-cards'],
  'what-is-a-pokemon-ultra-premium-collection'=>['pokemon-center-elite-trainer-box-vs-elite-trainer-box','pokemon-booster-box-vs-etb-vs-booster-bundle','most-expensive-pokemon-cards','pokemon-card-values'],
  'pokemon-booster-box-vs-etb-vs-booster-bundle'=>['pokemon-center-elite-trainer-box-vs-elite-trainer-box','what-is-a-pokemon-ultra-premium-collection','japanese-pokemon-cards','where-to-buy-pokemon-cards'],
  'one-piece-card-game-booster-box-guide'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','where-to-buy-pokemon-cards','how-to-tell-if-a-pokemon-card-is-fake','pokemon-card-price-checker'],
];
const PAGE_GUIDES = [
  'cat:boxes'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','japanese-pokemon-cards','pokemon-card-database','pokemon-card-price-checker','where-to-buy-pokemon-cards','chinese-pokemon-cards'],
  'cat:etb'=>['pokemon-center-elite-trainer-box-vs-elite-trainer-box','pokemon-booster-box-vs-etb-vs-booster-bundle','how-to-play-pokemon-cards','where-to-buy-pokemon-cards','japanese-pokemon-cards','pokemon-card-database','pokemon-card-shops-near-me'],
  'cat:premium'=>['what-is-a-pokemon-ultra-premium-collection','pokemon-booster-box-vs-etb-vs-booster-bundle','how-to-play-pokemon-cards','how-to-read-a-pokemon-card','coolest-pokemon-cards','japanese-pokemon-cards','mew-mewtwo-arceus-pokemon-cards'],
  'cat:singles'=>['pokemon-card-values','most-expensive-pokemon-cards','rarest-pokemon-cards','how-much-does-it-cost-to-grade-a-pokemon-card','how-to-tell-if-a-pokemon-card-is-fake'],
  'cat:onepiece'=>['one-piece-card-game-booster-box-guide'],
  'coll:pokemon-center-elite-trainer-boxes'=>['pokemon-center-elite-trainer-box-vs-elite-trainer-box','pokemon-booster-box-vs-etb-vs-booster-bundle'],
  'coll:pokemon-ultra-premium-collections'=>['what-is-a-pokemon-ultra-premium-collection','pokemon-center-elite-trainer-box-vs-elite-trainer-box','most-expensive-pokemon-cards'],
  'coll:english-pokemon-booster-boxes'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','japanese-pokemon-cards','pokemon-card-database'],
  'coll:japanese-pokemon-booster-boxes'=>['japanese-pokemon-cards','pokemon-booster-box-vs-etb-vs-booster-bundle','chinese-pokemon-cards','pokemon-card-database'],
  'coll:pokemon-booster-bundles'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','pokemon-center-elite-trainer-box-vs-elite-trainer-box'],
  'coll:pokemon-tins'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','what-is-a-pokemon-ultra-premium-collection'],
  'coll:pokemon-build-and-battle-boxes'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','how-to-play-pokemon-cards'],
  'coll:pokemon-booster-packs-and-blisters'=>['pokemon-booster-box-vs-etb-vs-booster-bundle','pokemon-card-rarities'],
  'cat:accessories'=>['pokemon-card-size','pokemon-card-template','how-to-play-pokemon-cards','where-to-sell-pokemon-cards','pokemon-card-scanner'],
  'shop'=>['where-to-buy-pokemon-cards','pokemon-card-price-checker','pokemon-card-database','japanese-pokemon-cards','pokemon-card-shops-near-me','chinese-pokemon-cards'],
  'set'=>['pokemon-card-database','pokemon-card-price-checker','pokemon-card-rarities','japanese-pokemon-cards'],
  'set:151'=>['most-expensive-pokemon-cards','pokemon-card-database','mew-mewtwo-arceus-pokemon-cards','pokemon-card-price-checker'],
  'set:30th-celebration'=>['mew-mewtwo-arceus-pokemon-cards','pokemon-card-database','coolest-pokemon-cards','pokemon-card-price-checker'],
  'series'=>['pokemon-card-database','how-to-play-pokemon-cards','pokemon-card-rarities','pokemon-card-price-checker'],
  'coll'=>['pokemon-card-values','rarest-pokemon-cards','pokemon-card-price-checker'],
  'coll:charizard-pokemon-cards'=>['most-expensive-pokemon-cards','pokemon-card-values','how-much-does-it-cost-to-grade-a-pokemon-card','pokemon-card-price-checker'],
  'coll:pikachu-pokemon-cards'=>['most-expensive-pokemon-cards','coolest-pokemon-cards','rarest-pokemon-cards','pokemon-card-values'],
  'coll:gengar-pokemon-cards'=>['coolest-pokemon-cards','pokemon-card-rarities','pokemon-card-price-checker','pokemon-card-values'],
  'coll:psa-graded-pokemon-cards'=>['how-much-does-it-cost-to-grade-a-pokemon-card','pokemon-card-values','how-to-tell-if-a-pokemon-card-is-fake','where-to-sell-pokemon-cards'],
  'faq'=>['how-to-play-pokemon-cards','where-to-buy-pokemon-cards','how-much-does-it-cost-to-grade-a-pokemon-card','how-to-tell-if-a-pokemon-card-is-fake','pokemon-card-price-checker','japanese-pokemon-cards','pokemon-card-shops-near-me','chinese-pokemon-cards'],
  'home'=>['how-to-buy-pokemon-cards-wholesale','pokemon-tcg-release-dates-2027','flowing-fists','pokemon-booster-box-vs-etb-vs-booster-bundle','pokemon-center-elite-trainer-box-vs-elite-trainer-box','sword-and-shield-booster-boxes','japanese-sword-and-shield-booster-boxes','what-is-a-pokemon-ultra-premium-collection'],
];
/* where each group of guides sends readers to shop */
const GUIDE_SHOP = [
  'collect'=>'Browse [rare Pokémon cards](category:singles), [PSA graded Pokémon cards](cards:psa-graded-pokemon-cards) and [Charizard Pokémon cards](cards:charizard-pokemon-cards), all sent from Japan.',
  'play'=>'Get playing with [Elite Trainer Boxes](category:etb), [starter decks and premium sets](category:premium) and [card sleeves, binders and playmats](category:accessories), all sent from Japan.',
  'buy'=>'Browse [Japanese booster boxes](category:boxes), [Elite Trainer Boxes](category:etb) and [rare single cards](category:singles), sent from Japan to any country.',
  'sealed'=>'Browse [Elite Trainer Boxes](category:etb), [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes), [booster boxes](cards:english-pokemon-booster-boxes) and [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections) at bulk prices, sent from Japan to any country.',
  'op'=>'Browse [English One Piece Card Game booster boxes and starter decks](category:onepiece) in their factory seal, at bulk prices, sent from Japan to any country.',
];
const GUIDE_GROUP = ['most-expensive-pokemon-cards'=>'collect','rarest-pokemon-cards'=>'collect','pokemon-card-values'=>'collect','pokemon-card-price-checker'=>'collect',
  'how-much-does-it-cost-to-grade-a-pokemon-card'=>'collect','where-to-sell-pokemon-cards'=>'collect','pokemon-card-scanner'=>'collect','coolest-pokemon-cards'=>'collect',
  'mew-mewtwo-arceus-pokemon-cards'=>'collect','pokemon-card-rarities'=>'collect','how-to-play-pokemon-cards'=>'play','how-to-read-a-pokemon-card'=>'play',
  'pokemon-card-template'=>'play','pokemon-card-size'=>'play',
  'pokemon-center-elite-trainer-box-vs-elite-trainer-box'=>'sealed', 'what-is-a-pokemon-ultra-premium-collection'=>'sealed',
  'pokemon-booster-box-vs-etb-vs-booster-bundle'=>'sealed', 'one-piece-card-game-booster-box-guide'=>'op'];

function guide_anchor($g){ return GUIDE_ANCHORS[$g['slug']] ?? fill($g['title']); }
function guides_list($slugs){ return array_values(array_filter(array_map('guide_by_slug', $slugs))); }
function guides_for($cat){ return guides_list(PAGE_GUIDES['cat:'.$cat] ?? PAGE_GUIDES['shop']); }
/* related guides: the hand-picked ones first, topped up with the next guides in the list */
function guides_related($slug, $n=4){
  global $GUIDES;
  $out = guides_list(GUIDE_RELATED[$slug] ?? []);
  $at = (int)array_search($slug, array_column($GUIDES, 'slug'), true);
  for($i = 1; $i < count($GUIDES) && count($out) < $n; $i++){
    $g = $GUIDES[($at + $i) % count($GUIDES)];
    if($g['slug'] !== $slug && !in_array($g['slug'], array_column($out, 'slug'), true)) $out[] = $g;
  }
  return array_slice($out, 0, $n);
}
/* a row of guide links, e.g. at the foot of a category or set page */
function guide_links($slugs, $title='Helpful guides', $extra=[]){
  $gs = guides_list($slugs); if(!$gs && !$extra) return; ?>
  <div class="glinks"><h2 class="sub2"><?= h($title) ?></h2><div class="gchips">
    <?php foreach($gs as $g): ?><a href="<?= h(url('guide', ['g'=>$g['slug']])) ?>"><?= h(guide_anchor($g)) ?> →</a><?php endforeach; ?>
    <?php foreach($extra as [$label, $href]): ?><a href="<?= h($href) ?>"><?= h($label) ?> →</a><?php endforeach; ?>
  </div></div>
<?php }

/* plain text of admin-written text, for meta descriptions */
function plain($text, $len=155){
  $t = trim(preg_replace('/\s+/u', ' ', preg_replace(['/\[([^\]]+)\]\([^)]*\)/', '/\*\*|^#+\s*/m'], ['$1', ''], fill((string)$text))));
  if(!preg_match('/^.{'.($len + 1).'}/us', $t)) return $t;
  $cut = preg_match('/^(.{1,'.$len.'})\s/us', $t, $m) ? $m[1] : preg_replace('/^(.{'.$len.'}).*$/us', '$1', $t);
  return rtrim($cut, ' ,;:-').'…';
}

/* admin-editable text: fills {reply_hours} {hold_hours} {countries} {min_order} {brand} {company} {address} {email}
   {free_ship} {standard} {express} {standard_days} {express_days} */
function fill($text){
  global $CONFIG, $COUNTRIES, $MIN_ORDER, $STORE;
  $sm = ship_methods($STORE);
  return strtr($text, ['{reply_hours}'=>(int)$CONFIG['reply_hours'], '{hold_hours}'=>(int)$CONFIG['hold_hours'],
                       '{countries}'=>count($COUNTRIES), '{min_order}'=>money($MIN_ORDER), '{brand}'=>$CONFIG['brand'],
                       '{company}'=>$CONFIG['legal_name'], '{address}'=>$CONFIG['address'], '{email}'=>$CONFIG['email'], '{kanji}'=>$CONFIG['kanji'],
                       '{free_ship}'=>money_whole(free_ship_usd($STORE)),
                       '{standard}'=>$sm['standard']['label'], '{express}'=>$sm['express']['label'],
                       '{standard_days}'=>$sm['standard']['days'], '{express_days}'=>$sm['express']['days']]);
}

/* returns which emails went out, so a failure shows up in the admin instead of vanishing */
/* the import charges on an order, as plain text for emails: what we prepaid is already in the total;
   what the carrier collects is our estimate (orders placed before estimates existed get the old line) */
function import_text($o, $pad=''){
  if(!array_key_exists('import_est', $o)) return $pad."Import duty and taxes are not included.\n";
  $t = '';
  if(!empty($o['duty_lines']) && ($o['import_note'] ?? '') === '') $t .= $pad."The prepaid duty above is in the order total, so nothing is collected on delivery.\n";
  if(!empty($o['import_est'])){
    $t .= $pad."Import charges on delivery, estimated: about {$o['import_est_total']}, paid by the buyer to the carrier\n";
    $t .= $pad."or customs, not to us (".implode(', ', array_map(fn($l)=>$l[0].' '.$l[2], $o['import_est'])).").\n";
  }
  if(($o['import_note'] ?? '') !== '') $t .= $pad.wordwrap($o['import_note'], 96, "\n".$pad)."\n";
  return $t ?: $pad."Import duty and taxes are not included.\n";
}
/* the same, as a small box under an order's total on the order pages */
function order_import_note($o){
  global $STORE, $COUNTRIES;
  if(!array_key_exists('import_est', $o)) return;
  $cp = isset($COUNTRIES[$o['country']]) && customs_rule($STORE, $o['country']) ? url('customs', ['c'=>customs_slug($COUNTRIES[$o['country']])]) : url('shipping').'#customs-by-country'; ?>
  <div class="dcol">
    <?php if(!empty($o['import_est'])): ?><span>Import charges on delivery, estimated</span><b>≈ <?= h($o['import_est_total']) ?></b>
      <small>Paid to the carrier or customs, not to us<?= ($o['import_note'] ?? '') !== '' ? '. '.h($o['import_note']) : '' ?> · <a href="<?= h($cp) ?>">details</a></small>
    <?php else: ?><small style="font-size:12.5px"><?= h(($o['import_note'] ?? '') !== '' ? $o['import_note'] : 'Import duty and taxes are not included.') ?> <a href="<?= h($cp) ?>">Details</a></small><?php endif; ?>
  </div>
<?php }
/* ---------------- the order email you receive ----------------
   Sent to the order address in Settings for every new order: an HTML email in sections (what to do next, customer,
   delivery, products with photos and prices, totals, payment, notes) with a plain-text copy for mail apps that
   don't show HTML. Tables and inline styles only, so it reads the same in Gmail, Outlook and Apple Mail. */
const OMAIL_C = ['head'=>'#0A0A0B', 'headtx'=>'#D4B36F', 'acc'=>'#0A0A0B', 'acctx'=>'#D4B36F', 'soft'=>'#F7F1E3'];
function omail_prod_info($l){
  $p = !empty($l['id']) ? product($l['id']) : null;
  $info = []; $img = ''; $link = '';
  if($p){
    if(function_exists('ptype') && defined('PTYPES')) $info[] = PTYPES[ptype($p)][0] ?? '';
    foreach(['lang','set','cond'] as $k) if(($p[$k] ?? '') !== '') $info[] = (string)$p[$k];
    if(!empty($p['card']['no'])) $info[] = 'No. '.$p['card']['no'].(!empty($p['card']['rarity']) ? ' · '.$p['card']['rarity'] : '');
    $info[] = ['in'=>'In stock', 'low'=>'Low stock', 'pre'=>'Preorder', 'out'=>'Sold out'][$p['status'] ?? ''] ?? '';
    if(($p['weight'] ?? 0) > 0) $info[] = rtrim(rtrim(number_format((float)$p['weight'] * $l['qty'], 2), '0'), '.').' kg total';
    if($ph = photos($p['id'])) $img = rtrim($GLOBALS['CONFIG']['domain'], '/').'/'.thumb($ph[0], 300);
    $link = abs_url('product', ['id'=>$p['id']]);
  }
  return [array_values(array_filter($info, fn($x)=>$x !== '')), $img, $link];
}
function order_mail_owner($o){
  global $CONFIG;
  $C = OMAIL_C; $e = fn($s)=>htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
  $n_items = array_sum(array_column($o['lines'], 'qty'));
  $ship_txt = empty($o['free_shipping']) ? $o['shipping'] : ((float)$o['shipping_usd'] == 0 ? 'Free' : $o['shipping'].' (free Standard applied, Express difference only)');
  $admin = rtrim($CONFIG['domain'], '/').'/admin.php?'.http_build_query(['v'=>'order', 'ref'=>$o['ref']]);
  $btc = $o['btc'] ?? null;
  $todo = $btc ? (!empty($btc['sats']) ? 'Paid by Bitcoin on the site. You get a receipt email when the payment is seen on the blockchain and another when it confirms. No payment details to send.'
                                       : 'Bitcoin on the site. The price feeds did not answer, so the customer’s order page shows the amount once they do. You get a receipt email when the payment is seen.')
              : 'Send '.$o['name'].' the payment details for '.$o['payment_label'].' within '.(int)$CONFIG['reply_hours'].' hours. Their stock is held for '.(int)$CONFIG['hold_hours'].' hours.';
  $addr = array_values(array_filter([$o['address1'], $o['address2'] ?? '', trim($o['city'].', '.($o['region'] ?? '').' '.$o['postcode'], ', '), $o['country_name']], fn($x)=>trim($x) !== ''));

  /* plain text */
  $t  = "NEW ORDER {$o['ref']}  ·  {$o['total']} {$o['currency']}  ·  $n_items item".($n_items == 1 ? '' : 's')."\n".str_repeat('=', 64)."\n\n";
  $t .= "WHAT TO DO\n  ".wordwrap($todo, 90, "\n  ")."\n\n";
  $t .= "ORDER\n  Reference: {$o['ref']}\n  Placed:    {$o['time']}\n  Payment:   {$o['payment_label']}\n  Currency:  {$o['currency']}\n\n";
  $t .= "CUSTOMER\n  Name:      {$o['name']}\n".(trim($o['company'] ?? '') !== '' ? "  Company:   {$o['company']}\n" : '')."  Email:     {$o['email']}\n  Phone:     ".($o['phone'] ?: '—')."\n".(($o['ip'] ?? '') !== '' ? "  IP:        {$o['ip']}\n" : '')."\n";
  $t .= "DELIVER TO\n  ".implode("\n  ", $addr)."\n  Method:    {$o['ship_label']}\n  Zone:      {$o['ship_zone']}\n\n";
  $t .= "PRODUCTS\n";
  foreach($o['lines'] as $i=>$l){
    [$info, , $link] = omail_prod_info($l);
    $t .= '  '.($i + 1).". {$l['name']}\n     SKU {$l['sku']}".($info ? ' · '.implode(' · ', $info) : '')."\n     {$l['qty']} × {$l['unit']} = {$l['total']}\n".($link ? "     $link\n" : '');
  }
  $t .= "\nTOTALS\n  Goods:     {$o['goods']}\n  Shipping:  $ship_txt\n";
  foreach($o['duty_lines'] ?? [] as $dl) $t .= '  '.ucfirst($dl[0]).': '.$dl[2]."\n";
  $t .= "  TOTAL:     {$o['total']} ({$o['currency']})\n".import_text($o, '  ')."\n";
  if($btc){ $t .= "BITCOIN\n  Address:   {$btc['address']}\n".(!empty($btc['sats']) ? '  Amount:    '.btc_amount($btc['sats'])." BTC (1 BTC = \${$btc['rate']}, {$btc['rate_source']})\n" : '')."\n"; }
  if(trim($o['notes'] ?? '') !== '') $t .= "CUSTOMER NOTES\n  ".wordwrap($o['notes'], 90, "\n  ")."\n\n";
  $t .= "Open the order in admin: $admin\nReply to this email to write to the customer.\n";

  /* HTML */
  $sec = fn($title)=>'<tr><td style="padding:26px 28px 8px"><div style="font:700 11px/1.4 Arial,Helvetica,sans-serif;letter-spacing:.12em;text-transform:uppercase;color:'.$C['acc'].'">'.$e($title).'</div></td></tr>';
  $kv = function($rows) use($e){
    $h = '<tr><td style="padding:0 28px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse">';
    foreach($rows as [$k, $v, $raw]) $h .= '<tr><td style="padding:7px 0;border-bottom:1px solid #ECE8E1;width:34%;font:13px/1.5 Arial,Helvetica,sans-serif;color:#6B655C;vertical-align:top">'.$e($k).'</td><td style="padding:7px 0;border-bottom:1px solid #ECE8E1;font:14px/1.5 Arial,Helvetica,sans-serif;color:#1A1712;vertical-align:top">'.($raw ? $v : $e($v)).'</td></tr>';
    return $h.'</table></td></tr>';
  };
  $h  = '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>New order '.$e($o['ref']).'</title></head>';
  $h .= '<body style="margin:0;padding:0;background:#F3F1ED"><div style="display:none;max-height:0;overflow:hidden">'.$e($o['name'].' · '.$o['country_name'].' · '.$n_items.' items · '.$o['total']).'</div>';
  $h .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F3F1ED"><tr><td align="center" style="padding:24px 12px">';
  $h .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:660px;background:#FFFFFF;border-radius:10px;overflow:hidden;border:1px solid #E4DFD6">';
  /* header */
  $h .= '<tr><td style="background:'.$C['head'].';padding:22px 28px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>';
  $h .= '<td style="font:700 15px/1.3 Arial,Helvetica,sans-serif;color:'.$C['headtx'].'">'.$e($CONFIG['brand']).'<div style="font:12px/1.5 Arial,Helvetica,sans-serif;opacity:.75">New order received</div></td>';
  $h .= '<td align="right" style="font:700 13px/1.3 Arial,Helvetica,sans-serif;color:'.$C['headtx'].'">'.$e($o['ref']).'<div style="font:12px/1.5 Arial,Helvetica,sans-serif;opacity:.75">'.$e($o['time']).'</div></td></tr></table></td></tr>';
  /* total + action */
  $h .= '<tr><td style="padding:26px 28px 6px"><div style="font:13px/1.4 Arial,Helvetica,sans-serif;color:#6B655C">Order total</div><div style="font:700 34px/1.15 Arial,Helvetica,sans-serif;color:#1A1712">'.$e($o['total']).' <span style="font-size:15px;color:#6B655C;font-weight:400">'.$e($o['currency']).'</span></div>';
  $h .= '<div style="font:14px/1.5 Arial,Helvetica,sans-serif;color:#3A352E;margin-top:4px">'.$n_items.' item'.($n_items == 1 ? '' : 's').' · '.$e($o['payment_label']).' · '.$e($o['country_name']).'</div></td></tr>';
  $h .= '<tr><td style="padding:14px 28px 4px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr><td style="background:'.$C['soft'].';border-left:4px solid '.$C['acc'].';padding:14px 16px;font:14px/1.55 Arial,Helvetica,sans-serif;color:#1A1712"><b>What to do next:</b> '.$e($todo).'</td></tr></table></td></tr>';
  $h .= '<tr><td style="padding:16px 28px 0"><a href="'.$e($admin).'" style="display:inline-block;background:'.$C['acc'].';color:'.$C['acctx'].';font:700 14px/1 Arial,Helvetica,sans-serif;text-decoration:none;padding:14px 20px;border-radius:6px;margin-top:8px">Open order in admin</a>&nbsp; <a href="mailto:'.$e($o['email']).'?subject='.rawurlencode('Your order '.$o['ref']).'" style="display:inline-block;color:#1A1712;font:700 14px/1 Arial,Helvetica,sans-serif;text-decoration:none;padding:13px 18px;border-radius:6px;border:1px solid #CFC8BC;margin-top:8px">Email the customer</a></td></tr>';
  /* customer */
  $h .= $sec('Customer');
  $rows = [['Name', $o['name'], false]];
  if(trim($o['company'] ?? '') !== '') $rows[] = ['Company', $o['company'], false];
  $rows[] = ['Email', '<a href="mailto:'.$e($o['email']).'" style="color:#1A1712">'.$e($o['email']).'</a>', true];
  $rows[] = ['Phone', $o['phone'] ? '<a href="tel:'.$e(preg_replace('/[^0-9+]/', '', $o['phone'])).'" style="color:#1A1712">'.$e($o['phone']).'</a>' : '—', true];
  if(($o['ip'] ?? '') !== '') $rows[] = ['IP address', $o['ip'], false];
  $h .= $kv($rows);
  /* delivery */
  $h .= $sec('Delivery');
  $h .= $kv([['Ship to', implode('<br>', array_map($e, $addr)), true], ['Method', $o['ship_label'], false], ['Shipping zone', $o['ship_zone'], false]]);
  /* products */
  $h .= $sec('Products ('.$n_items.')');
  $h .= '<tr><td style="padding:0 28px"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse">';
  foreach($o['lines'] as $l){
    [$info, $img, $link] = omail_prod_info($l);
    $nm = $link ? '<a href="'.$e($link).'" style="color:#1A1712;text-decoration:none">'.$e($l['name']).'</a>' : $e($l['name']);
    $h .= '<tr><td width="76" style="padding:12px 12px 12px 0;border-bottom:1px solid #ECE8E1;vertical-align:top">'.($img ? '<img src="'.$e($img).'" width="64" alt="" style="display:block;width:64px;height:auto;border-radius:4px;border:1px solid #ECE8E1;background:#F7F5F1">' : '<div style="width:64px;height:64px;border-radius:4px;background:#F3F1ED"></div>').'</td>';
    $h .= '<td style="padding:12px 0;border-bottom:1px solid #ECE8E1;vertical-align:top;font:14px/1.45 Arial,Helvetica,sans-serif;color:#1A1712"><b>'.$nm.'</b>';
    $h .= '<div style="font:12px/1.55 Arial,Helvetica,sans-serif;color:#6B655C;margin-top:3px">SKU '.$e($l['sku']).($info ? ' · '.$e(implode(' · ', $info)) : '').'</div>';
    $h .= '<div style="font:13px/1.5 Arial,Helvetica,sans-serif;color:#3A352E;margin-top:4px">'.(int)$l['qty'].' × '.$e($l['unit']).'</div></td>';
    $h .= '<td align="right" style="padding:12px 0 12px 12px;border-bottom:1px solid #ECE8E1;vertical-align:top;white-space:nowrap;font:700 14px/1.45 Arial,Helvetica,sans-serif;color:#1A1712">'.$e($l['total']).'</td></tr>';
  }
  $h .= '</table></td></tr>';
  /* totals */
  $h .= '<tr><td style="padding:14px 28px 0"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;font:14px/1.5 Arial,Helvetica,sans-serif;color:#3A352E">';
  $tr = fn($k, $v, $b=false)=>'<tr><td style="padding:4px 0'.($b ? ';border-top:2px solid #1A1712;padding-top:10px;font-weight:700;color:#1A1712;font-size:16px' : '').'">'.$e($k).'</td><td align="right" style="padding:4px 0'.($b ? ';border-top:2px solid #1A1712;padding-top:10px;font-weight:700;color:#1A1712;font-size:16px' : '').'">'.$e($v).'</td></tr>';
  $h .= $tr('Goods', $o['goods']).$tr('Shipping', $ship_txt);
  foreach($o['duty_lines'] ?? [] as $dl) $h .= $tr(ucfirst($dl[0]), $dl[2]);
  $h .= $tr('Total ('.$o['currency'].')', $o['total'], true).'</table>';
  $h .= '<div style="font:12.5px/1.55 Arial,Helvetica,sans-serif;color:#6B655C;margin-top:8px">'.nl2br($e(trim(import_text($o)))).'</div></td></tr>';
  /* payment */
  $h .= $sec('Payment');
  $prow = [['Method', $o['payment_label'], false]];
  if($btc){ $prow[] = ['Bitcoin address', $btc['address'], false]; if(!empty($btc['sats'])) $prow[] = ['Amount', btc_amount($btc['sats']).' BTC (1 BTC = $'.$btc['rate'].', '.$btc['rate_source'].')', false]; }
  else $prow[] = ['Status', 'Waiting for you to send payment details', false];
  $h .= $kv($prow);
  if(trim($o['notes'] ?? '') !== ''){ $h .= $sec('Customer notes'); $h .= '<tr><td style="padding:0 28px"><div style="background:#F7F5F1;padding:14px 16px;border-radius:6px;font:14px/1.55 Arial,Helvetica,sans-serif;color:#1A1712">'.nl2br($e($o['notes'])).'</div></td></tr>'; }
  $h .= '<tr><td style="padding:26px 28px;font:12px/1.6 Arial,Helvetica,sans-serif;color:#8A8378">Reply to this email to write to '.$e($o['name']).'. This order is also saved in admin under Orders.</td></tr>';
  $h .= '</table></td></tr></table></body></html>';
  $subj = "New order {$o['ref']} · {$o['total']} · ".$o['name'].' ('.$o['country_name'].')';
  return [$t, $h, $subj];
}

function send_order_mail($order){
  global $CONFIG;
  /* free shipping over the threshold: Standard is free, Express costs only the difference */
  $ship_txt = empty($order['free_shipping']) ? $order['shipping']
            : ((float)$order['shipping_usd'] == 0 ? 'Free' : $order['shipping'].' (free Standard shipping applied: Express difference only)');

  [$otxt, $ohtml, $osubj] = order_mail_owner($order);
  $to_shop = shop_mail($CONFIG['order_email'], $osubj, $otxt, $order['email'], $ohtml);

  /* customer confirmation */
  $c  = "Thank you — we have your order.\n\n";
  $c .= "Order reference: {$order['ref']}\n";
  $c .= "Goods: {$order['goods']}\n";
  $c .= "Shipping: $ship_txt — {$order['ship_label']}\n";
  foreach($order['duty_lines'] ?? [] as $dl) $c .= ucfirst($dl[0]).": {$dl[2]}\n";
  $c .= "Order total: {$order['total']} ({$order['currency']})\n";
  $c .= import_text($order)."\n";
  $c .= "Payment method selected: {$order['payment_label']}\n\n";
  if(!empty($order['btc'])){
    $b = $order['btc'];
    $c .= "PAY WITH BITCOIN\n";
    if(!empty($b['sats'])){
      $c .= "Send exactly:  ".btc_amount($b['sats'])." BTC\n";
      $c .= "To address:    {$b['address']}\n";
      $c .= "This amount is held until ".gmdate('H:i', $b['expires'])." UTC. After that, your order page\n";
      $c .= "shows a new amount at the current rate.\n\n";
    } else $c .= "Your order page shows the exact BTC amount and a QR code.\n\n";
    $c .= "Your order page (QR code, amount and payment status):\n".btc_pay_link($order)."\n\n";
    $c .= "We email your receipt as soon as your payment reaches the blockchain,\n";
    $c .= "and dispatch within {$CONFIG['hold_hours']} hours of it confirming, from Japan with tracking.\n\n";
  } else {
    $c .= "WHAT HAPPENS NEXT\n";
    $c .= "Your stock is reserved for {$CONFIG['hold_hours']} hours. We will email you\n";
    $c .= "within {$CONFIG['reply_hours']} hours with the payment details\n";
    $c .= "for the method you selected, together with your invoice.\n\n";
    $c .= "Quote {$order['ref']} on your payment so we can match it to your order.\n";
    $c .= "Once payment clears we dispatch within {$CONFIG['hold_hours']} hours from Japan\n";
    $c .= "with tracking.\n\n";
  }
  $c .= "Questions: {$CONFIG['email']}\n";
  $c .= "{$CONFIG['legal_name']} — {$CONFIG['address']}\n";
  $to_customer = shop_mail($order['email'], "Order {$order['ref']} received — {$CONFIG['brand']}", $c, $CONFIG['email']);
  return ['shop'=>$to_shop, 'customer'=>$to_customer];
}

/* ---------------- ACTIONS (POST / redirect) ---------------- */
/* drop cart lines for products since removed, hidden or sold out; re-snap quantities to MOQ/step */
foreach(cart() as $id=>$qty){
  $p = product($id);
  $fit = $p ? fit_qty($p, $qty) : 0;
  if($fit === $qty) continue;
  if($fit) $_SESSION['cart'][$id] = $fit;
  else { unset($_SESSION['cart'][$id]); flash(($p ? $p['name'] : 'A product').' is no longer available and was removed from your order.'); }
}

$errors = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? '';

  if($action === 'add'){
    $p = product($_POST['id'] ?? '');
    if($p){
      /* a tier button ("12+") orders that tier's quantity; otherwise the quantity box */
      $want = (int)($_POST['tier'] ?? 0) ?: ((int)($_POST['qty'] ?? 0) ?: $p['moq']);
      $qty = fit_qty($p, $want);
      if($qty){
        $_SESSION['cart'][$p['id']] = $qty;
        flash('Added '.$qty.' × '.$p['name'].' at '.money(unit_price($p, $qty)).' each.');
        $_SESSION['flash_cart'] = true;
      }
      else     flash("{$p['name']} is sold out.");
    }
    /* stay on the page the product was added from, so a bulk order can be built without leaving the shop */
    $from = is_string($_POST['from'] ?? null) ? $_POST['from'] : '';
    if($from !== '' && !preg_match('#^[/\\\\]|[:\r\n]#', $from)){ header('Location: '.$BASE.$from, true, 303); exit; }
    go_to('cart');
  }

  if($action === 'update'){
    foreach(($_POST['qty'] ?? []) as $id=>$q){
      $p = product($id); if(!$p) continue;
      $q = (int)$q;
      if($q <= 0 || !can_order($p)){ unset($_SESSION['cart'][$id]); continue; }
      $_SESSION['cart'][$id] = fit_qty($p, $q);
    }
    /* "Add 6 more → $X each" buttons set one line to the next tier */
    foreach((is_array($_POST['set'] ?? null) ? $_POST['set'] : []) as $id=>$q){
      $p = product((string)$id); if($p && can_order($p) && (int)$q > 0) $_SESSION['cart'][$p['id']] = fit_qty($p, (int)$q);
    }
    go_to('cart');
  }

  if($action === 'remove'){
    unset($_SESSION['cart'][$_POST['id'] ?? '']);
    go_to('cart');
  }

  if($action === 'order'){
    $f = [];
    foreach(['name','company','email','phone','country','address1','address2','city','region','postcode','notes','payment'] as $k){
      $f[$k] = trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    }
    /* bot filter: honeypot left empty, token from this session's checkout page, not submitted instantly */
    $bot = ($_POST['website'] ?? '') !== ''
        || empty($_SESSION['co_token'])
        || !hash_equals($_SESSION['co_token'], is_string($_POST['token'] ?? null) ? $_POST['token'] : '')
        || time() - ($_SESSION['co_time'] ?? time()) < 2;
    /* each message is keyed by its field, so the checkout can show it next to that field as well */
    if($bot)                                             $errors[] = 'We could not submit your order. Please check the form and place it again.';
    if(!cart_lines())                                    $errors[] = 'Your order is empty.';
    if(!isset($COUNTRIES[$f['country']]))                $errors['country'] = 'Select the country the order ships to.';
    if($f['name'] === '')                                $errors['name'] = 'Enter the name the order ships to.';
    if(!filter_var($f['email'], FILTER_VALIDATE_EMAIL))  $errors['email'] = 'Enter a valid email address, like name@example.com.';
    if(strlen(preg_replace('/\D/', '', $f['phone'])) < 6) $errors['phone'] = 'Enter a phone number with its country code. The courier needs it for delivery and customs.';
    if($f['address1'] === '')                            $errors['address1'] = 'Enter a street address.';
    if($f['city'] === '')                                $errors['city'] = 'Enter a city.';
    if(!isset($PAYMENTS[$f['payment']]))                 $errors['payment'] = 'Choose how you want to pay.';
    elseif(isset($COUNTRIES[$f['country']]) && !payment_ok($f['payment'], $f['country']))
      $errors['payment'] = $PAYMENTS[$f['payment']]['label'].' is not available for '.$COUNTRIES[$f['country']].'. Choose another payment method.';

    /* delivery option: Standard or Express */
    $SHIPM = ship_methods($STORE);
    $method = in_array($_POST['ship_method'] ?? '', SHIP_METHODS, true) ? $_POST['ship_method'] : 'standard';
    $f['ship_method'] = $method;

    /* import charges: duty we prepay is part of the order; what the carrier collects is an estimate kept with it.
       The minimum order value counts everything paid to us: goods, shipping and any prepaid duty */
    $est = ['lines'=>[], 'prepaid'=>[], 'collect_usd'=>0.0, 'prepaid_usd'=>0.0, 'known'=>false, 'none'=>false, 'note'=>''];
    if(isset($COUNTRIES[$f['country']]) && cart_lines()){
      $ship  = shipping_usd($STORE, $f['country'], cart_weight(), $method, cart_total());
      $est   = customs_estimate($STORE, $f['country'], cart_total(), $ship, $method);
      $grand = round(cart_total() + $ship + $est['prepaid_usd'], 2);
      if($grand < $MIN_ORDER)
        $errors[] = 'The minimum order is '.money($MIN_ORDER).' including shipping. Your total is '.money($grand).', so add '.money($MIN_ORDER - $grand).' more to place this order.';
    }

    if(!$errors){
      $lines = [];
      foreach(cart_lines() as $l){
        $lines[] = ['id'=>$l['p']['id'], 'name'=>$l['p']['name'], 'sku'=>$l['p']['sku'], 'qty'=>$l['qty'],
                    'unit_usd'=>$l['unit'], 'total_usd'=>$l['total'],
                    'unit'=>money($l['unit']), 'total'=>money($l['total'])];
      }
      $goods = cart_total();
      $order = $f + [
        'ref'           => new_order_ref(),
        'status'        => 'new',
        'country_name'  => $COUNTRIES[$f['country']],
        'payment_label' => $PAYMENTS[$f['payment']]['label'],
        'ship_zone'     => ship_zone($STORE, $f['country'])['name'],
        'ship_label'    => $SHIPM[$method]['label'].(($SHIPM[$method]['carrier'] ?? '') !== '' ? ' · '.$SHIPM[$method]['carrier'] : '').' ('.ship_days($STORE, $f['country'], $method).')',
        'lines'         => $lines,
        'goods_usd'     => $goods,
        'shipping_usd'  => $ship,
        'duty_usd'      => $est['prepaid_usd'],
        'duty_lines'    => array_map(fn($l)=>[$l[0], $l[1], money($l[1])], $est['prepaid']),
        'import_est_usd'=> $est['collect_usd'],
        'import_est'    => array_map(fn($l)=>[$l[0], $l[1], money($l[1])], $est['lines']),
        'import_note'   => $est['known'] ? ($est['none'] && !$est['prepaid'] ? ($est['note'] ?: 'No import charges expected.') : $est['note']) : customs_summary($STORE, $f['country'], $COUNTRIES[$f['country']]),
        'total_usd'     => round($goods + $ship + $est['prepaid_usd'], 2),
        'goods'         => money($goods),
        'shipping'      => money($ship),
        'duty'          => money($est['prepaid_usd']),
        'import_est_total' => money($est['collect_usd']),
        'total'         => money($goods + $ship + $est['prepaid_usd']),
        'currency'      => cur_code(),
        'time'          => gmdate('Y-m-d H:i').' UTC',
        'time_iso'      => gmdate('c'),
        'ip'            => $_SERVER['REMOTE_ADDR'] ?? '',
        'free_shipping' => free_shipping($STORE, $goods),
      ];
      if(btc_method($PAYMENTS[$f['payment']])){ $order['btc'] = ['address'=>btc_settings()['address'], 'quotes'=>[]]; btc_quote($order); }
      if(!order_save($order)) error_log("shop: could not save order {$order['ref']} to data/orders");
      $sent = send_order_mail($order);
      $order['mail_shop'] = $sent['shop']; $order['mail_customer'] = $sent['customer'];
      order_save($order);
      if(!$sent['shop']) error_log("shop: order email for {$order['ref']} to {$CONFIG['order_email']} failed");
      $_SESSION['last_order'] = $order;
      $_SESSION['cart'] = [];
      if(!empty($order['btc'])) go_to('pay', ['ref'=>$order['ref'], 'k'=>order_key($order['ref'])]);
      go_to('received');
    }
    $form = $f;
  }

  /* Bitcoin: the customer pastes the transaction ID of their payment */
  if($action === 'btc_txid'){
    $ref = is_string($_POST['ref'] ?? null) ? $_POST['ref'] : ''; $k = is_string($_POST['k'] ?? null) ? $_POST['k'] : '';
    $o = order_key_ok($ref, $k) ? order_load($ref) : null;
    $txid = strtolower(trim(is_string($_POST['txid'] ?? null) ? $_POST['txid'] : ''));
    if(preg_match('#/tx/([0-9a-f]{64})#i', $txid, $m)) $txid = strtolower($m[1]);   /* a pasted explorer link works too */
    if(!$o || empty($o['btc'])) go_to('home');
    if(!empty($o['btc']['txid'])) flash('We already have your payment for this order — thank you.');
    elseif(($o['btc']['tries'] ?? 0) >= 8) flash('Too many attempts. Please email '.$CONFIG['email'].' with your order reference and transaction ID.');
    elseif(!preg_match('/^[0-9a-f]{64}$/', $txid)) flash('That doesn’t look like a transaction ID. It’s 64 letters and numbers, shown in your wallet’s payment details.');
    else {
      $o['btc']['tries'] = ($o['btc']['tries'] ?? 0) + 1;
      $claims = btc_claims();
      $r = isset($claims[$txid]) ? false : btc_lookup_tx($txid, $o['btc']['address']);
      if($r === false) flash('That transaction has already been matched to an order. If you think that’s a mistake, email '.$CONFIG['email'].'.');
      elseif($r === null){      /* explorers didn't answer: keep it, and check it again on the next status check */
        $o['btc']['reported'] = $txid;
        shop_mail($CONFIG['order_email'], "Bitcoin payment reported — {$o['ref']}",
          "The customer says they've paid order {$o['ref']} and gave this transaction ID:\n$txid\n".btc_tx_url($txid)."\n\nThe block explorers couldn't be reached to check it. The order page will keep trying, or check it yourself in the admin.\n", $o['email']);
        flash('Thanks — we’ve noted your transaction and will confirm it as soon as the Bitcoin network check comes back.');
      }
      elseif(!$r['exists']) flash('We can’t find that transaction on the Bitcoin network yet. If you’ve only just sent it, wait a minute and try again.');
      elseif(!$r['found']) flash('That transaction doesn’t send Bitcoin to our address '.$o['btc']['address'].'. Check you copied the transaction for this payment.');
      else {
        $before = btc_state($o);
        btc_attach($o, $r['found'], $r['tip']);
        $after = btc_state($o);
        if($after === 'seen') btc_mail($o, 'received');
        elseif($after !== $before){ if($after === 'confirmed' && in_array($o['status'], ['new','invoiced'], true)) $o['status'] = 'paid'; btc_mail($o, $after); }
        flash('Payment found — thank you. Your receipt is on its way by email.');
      }
      order_save($o);
    }
    go_to('pay', ['ref'=>$ref, 'k'=>$k]);
  }

  /* Join the B2B list */
  if($action === 'b2b'){
    $f = [];
    foreach(['email','company','country','type','interest'] as $k) $f[$k] = trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    if(!form_ok())                                      $errors[] = 'We could not add you just now. Please try again.';
    if(!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if(!$errors){
      $f['country_name'] = $COUNTRIES[$f['country']] ?? '';
      $f['time'] = gmdate('Y-m-d H:i').' UTC';
      $have = array_column(data_read('b2b_list') ?: [], 'email');
      if(!in_array(strtolower($f['email']), array_map('strtolower', $have), true)){
        lead_save('b2b_list', $f);
        shop_mail($CONFIG['order_email'], "B2B list: {$f['email']}".($f['company'] !== '' ? " ({$f['company']})" : ''),
          "New sign-up to the B2B list\n\nEmail:    {$f['email']}\nBusiness: {$f['company']}\nType:     {$f['type']}\nCountry:  {$f['country_name']}\nWants:    {$f['interest']}\nTime:     {$f['time']}\n", $f['email']);
      }
      flash('You’re on the list. We’ll email '.$f['email'].' when new stock, preorders and bulk deals open.');
      go_to('b2b');
    }
    $form = $f; $err_page = 'b2b';
  }

  /* Request a quote (optionally with the current order attached) */
  if($action === 'quote'){
    $f = [];
    foreach(['name','email','company','country','phone','message'] as $k) $f[$k] = trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    $with_cart = !empty($_POST['with_cart']) && cart_lines();
    if(!form_ok())                                      $errors[] = 'We could not send your request. Please try again.';
    if(!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
    if($f['message'] === '' && !$with_cart)             $errors[] = 'Tell us what you need: products and quantities.';
    if(!$errors){
      $f['country_name'] = $COUNTRIES[$f['country']] ?? '';
      $f['time'] = gmdate('Y-m-d H:i').' UTC';
      $f['ref'] = 'Q-'.gmdate('ymd').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
      $f['lines'] = [];
      if($with_cart) foreach(cart_lines() as $l) $f['lines'][] = ['name'=>$l['p']['name'], 'sku'=>$l['p']['sku'], 'qty'=>$l['qty'], 'unit_usd'=>$l['unit']];
      lead_save('quotes', $f);
      $body = "Quote request {$f['ref']}\n\nName:     {$f['name']}\nBusiness: {$f['company']}\nEmail:    {$f['email']}\nPhone:    {$f['phone']}\nCountry:  {$f['country_name']}\n\n";
      if($f['lines']){ $body .= "THEIR CURRENT ORDER\n"; foreach($f['lines'] as $l) $body .= sprintf("  %-46s %5d x $%s\n", $l['name'].' ('.$l['sku'].')', $l['qty'], number_format($l['unit_usd'], 2)); $body .= "\n"; }
      $body .= "MESSAGE\n{$f['message']}\n\nReceived {$f['time']}\n";
      $sent = shop_mail($CONFIG['order_email'], "Quote request {$f['ref']} — ".($f['company'] ?: $f['name'] ?: $f['email']), $body, $f['email']);
      shop_mail($f['email'], "We have your quote request {$f['ref']} — {$CONFIG['brand']}",
        "Thanks — we have your quote request ({$f['ref']}).\n\nWe reply within {$CONFIG['reply_hours']} hours with prices and availability for the quantities you asked about.\n\nYour message:\n{$f['message']}\n\n{$CONFIG['brand']} · {$CONFIG['email']}\n", $CONFIG['email']);
      if(!$sent) error_log("shop: quote email {$f['ref']} to {$CONFIG['order_email']} failed");
      flash('Thanks — your quote request '.$f['ref'].' is in. We reply within '.(int)$CONFIG['reply_hours'].' hours.');
      go_to('quote');
    }
    $form = $f + ['with_cart'=>$with_cart]; $err_page = 'quote';
  }

  /* Track an order: reference + the email it was placed with */
  if($action === 'track'){
    $ref = strtoupper(trim(is_string($_POST['ref'] ?? null) ? $_POST['ref'] : ''));
    $em  = strtolower(trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : ''));
    $_SESSION['track_tries'] = ($_SESSION['track_tries'] ?? 0) + 1;
    $o = ($_SESSION['track_tries'] <= 20 && valid_ref($ref)) ? order_load($ref) : null;
    if($_SESSION['track_tries'] > 20) $errors[] = 'Too many tries. Email '.$CONFIG['email'].' with your order reference and we’ll look it up.';
    elseif(!$o || strtolower(trim($o['email'] ?? '')) !== $em) $errors[] = 'We couldn’t find an order with that reference and email. Check both against your confirmation email.';
    else $tracked = $o;
    $form = ['ref'=>$ref, 'email'=>$em]; $err_page = 'track';
  }
}

/* ---------------- ROUTE ---------------- */
$from_path = isset($_GET['p']) ? null : route_from_path();
if($from_path) $_GET = $from_path + $_GET;
$page = $_GET['p'] ?? 'home';
if(!is_string($page)) $page = 'home';
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='order' && $errors) $page = 'checkout';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($err_page)) $page = $err_page;   /* a form shown again with its errors (or an order found) */
/* Clean addresses switch themselves on: the installer and the admin ask for /rewrite-check, an address that can only
   reach the shop through the host's rewrite rules. That happens once, so turning them off in the admin sticks. */
if($page === 'rewritecheck' && $from_path){
  header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if(empty($CONFIG['pretty_urls']) && empty($CONFIG['pretty_auto']) && (string)($_SERVER['REDIRECT_STATUS'] ?? '200') === '200'){
    $STORE['settings']['pretty_urls'] = $STORE['settings']['pretty_auto'] = true;
    if(store_save($STORE)) $CONFIG['pretty_urls'] = true;
  }
  echo json_encode(['clean_urls'=>!empty($CONFIG['pretty_urls'])]);
  exit;
}
$PAGES = ['home','catalog','product','sets','set','series','collection','guides','guide','cardlists','cardlist','page','cart','checkout','received',
          'how','shipping','returns','payment','faq','contact','cases','moq','quote','b2b','track','reviews','sitemap','pay','paystatus','notfound',
          'customs','legal','legal_ja'];
if(!in_array($page, $PAGES, true)) $page = 'notfound';

$gs    = fn($k)=>is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$cat   = $gs('cat');
if(!isset($CATEGORIES[$cat])) $cat = '';
$q     = $gs('q');
/* catalogue filters (prices in the shopper's currency) */
$f_set = $gs('set'); $f_cond = $gs('cond'); $f_avail = $gs('avail'); $f_sort = $gs('sort'); $f_rarity = $gs('rarity');
$pg_num = max(1, (int)$gs('page'));   /* catalogue page number (48 products a page) */
/* the English and Japanese Pokémon landing pages: a language, not a filter, so they stay indexable */
$f_lang = in_array($gs('lang'), ['english', 'japanese'], true) ? $gs('lang') : '';
const LANG_PAGES = [
  'english'=>['English Pokémon cards', 'Wholesale English Pokémon Cards: ETBs, Booster Boxes & UPCs',
    'English Pokémon TCG in its factory seal at bulk prices: Elite Trainer Boxes, Pokémon Center ETBs, booster boxes, bundles, UPCs, tins and blisters, sent from Japan.',
    'English Pokémon TCG in its factory seal: Elite Trainer Boxes, Pokémon Center ETBs, booster boxes, bundles, Ultra-Premium Collections and more.',
    "## English Pokémon cards at wholesale prices\n\nOur English Pokémon TCG range runs from today's Mega Evolution sets back through Scarlet & Violet and Sword & Shield, all sealed: [Elite Trainer Boxes](category:etb) and [Pokémon Center ETBs](cards:pokemon-center-elite-trainer-boxes), [booster boxes](cards:english-pokemon-booster-boxes), [booster bundles](cards:pokemon-booster-bundles), [Ultra-Premium Collections](cards:pokemon-ultra-premium-collections), [tins](cards:pokemon-tins), blisters and [Build & Battle Boxes](cards:pokemon-build-and-battle-boxes). Each listing shows its bulk prices, and each order leaves Japan tracked, to any country.\n\nUnsure which format suits you? Compare them in [booster box vs ETB vs booster bundle](guide:pokemon-booster-box-vs-etb-vs-booster-bundle)."],
  'japanese'=>['Japanese Pokémon cards', 'Wholesale Japanese Pokémon Cards: Booster Boxes Sent from Japan',
    'Japanese Pokémon booster boxes and singles sent direct from Japan, sealed: Mega Evolution, Scarlet & Violet and Sword & Shield sets at bulk prices.',
    'Japanese Pokémon booster boxes, sets and singles in their factory seal, sent direct from Japan.',
    "## Japanese Pokémon cards at wholesale prices\n\nJapan releases each set ahead of the English version, and collectors value Japanese cards for how well they're printed. Our sealed [Japanese booster boxes](cards:japanese-pokemon-booster-boxes) go direct from Japan to you, from the current [Mega Evolution](set:mega-evolution) sets back to [Eevee Heroes](set:eevee-heroes-s6a), along with [single cards](category:singles). A typical Japanese booster box has 30 packs of 5 cards, and high-class sets have 10 packs of 10.\n\nFirst time buying Japanese? Start with [Japanese Pokémon cards explained](guide:japanese-pokemon-cards)."]];
$f_min = is_numeric($gs('min')) ? (float)$gs('min') : null;
$f_max = is_numeric($gs('max')) ? (float)$gs('max') : null;
/* product type and series: a type on its own (or with a language or game) is a page of its own, indexed;
   with any other filter it is a filtered list like the rest */
$f_type = isset(PTYPES[$gs('type')]) ? $gs('type') : '';
$f_series = isset($SERIES[$gs('series')]) ? $gs('series') : '';
if($f_type !== '' && in_array($cat, ['boxes', 'etb', 'premium', 'singles'], true)) $cat = '';   /* those categories are types themselves */
$filtered = $f_set !== '' || $f_rarity !== '' || $f_cond !== '' || $f_avail !== '' || $f_sort !== '' || $f_min !== null || $f_max !== null || $q !== '' || $f_series !== '';

$prod = $set = $series = $coll = $guide = $info = $ccode = null;
if($page === 'product')    $prod   = ($prod = product($gs('id'))) ? card_fill($prod) : null;
if($page === 'set')        $set    = set_by_slug($gs('s'));
if($page === 'series')     $series = series_by_slug($gs('s'));
if($page === 'collection') $coll   = collection_by_slug($gs('c'));
if($page === 'guide')      $guide  = guide_by_slug($gs('g'));
$clk = $page === 'cardlist' ? card_list_key($gs('cl')) : '';
if($clk !== '' && isset(POKE_LISTS[$clk]) && count(poke_list_rows($clk)) < 20) $clk = '';
if($page === 'cardlists' && !card_lists()) $page = 'notfound';
if($page === 'page')       $info   = info_page($gs('pg'));
if($page === 'customs')    $ccode  = customs_by_slug($STORE, $COUNTRIES, $gs('c'));
if(($page === 'product' && !$prod) || ($page === 'set' && !$set) || ($page === 'series' && !$series)
   || ($page === 'collection' && !$coll) || ($page === 'guide' && !$guide) || ($page === 'cardlist' && $clk === '') || ($page === 'page' && !$info) || ($page === 'customs' && !$ccode)) $page = 'notfound';
/* addresses that moved: /shipping-returns → /shipping, and the old ?p=page&pg=returns → /returns */
if(isset($from_path['moved']) || (($_GET['p'] ?? '') === 'page' && !$info && $gs('pg') === 'returns')){
  $to = $from_path['moved'] ?? null;
  $u = $to === null ? url('returns') : url($page).($to !== '' ? '#'.$to : '');
  header('Location: '.$BASE.$u, true, 301); exit;
}

/* Bitcoin order page, opened with the key in the customer's link. The page itself never waits on the
   blockchain: it polls pay-status, which checks for the payment (at most every 15 seconds per order). */
$pay = null;
if($page === 'pay' || $page === 'paystatus'){
  $pay = order_key_ok($gs('ref'), $gs('k')) ? order_load($gs('ref')) : null;
  if(!$pay || empty($pay['btc'])){ $pay = null; if($page === 'pay') $page = 'notfound'; }
  elseif($page === 'pay'){ if(btc_quote($pay)) order_save($pay); }
  else {
    $changed = btc_quote($pay);
    if(btc_sync($pay)) $changed = true;
    if($changed) order_save($pay);
  }
}
if($page === 'paystatus'){
  header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if(!$pay){ http_response_code(404); echo '{}'; exit; }
  echo json_encode(['state'=>btc_state($pay), 'quoted'=>(int)($pay['btc']['quoted'] ?? 0), 'status'=>$pay['status'],
                    'conf'=>(int)($pay['btc']['confirmations'] ?? 0), 'need'=>btc_settings()['confs']]);
  exit;
}
if($page === 'received' && !empty($_SESSION['last_order']['btc'])) go_to('pay', ['ref'=>$_SESSION['last_order']['ref'], 'k'=>order_key($_SESSION['last_order']['ref'])]);
if($page === 'notfound') http_response_code(404);

/* with clean addresses on, old index.php?p=… links (and /shop?cat=…) move permanently to the clean address */
if(!empty($CONFIG['pretty_urls']) && $_SERVER['REQUEST_METHOD'] === 'GET' && !in_array($page, ['notfound','sitemap','paystatus'], true)
   && ((!$from_path && isset($_GET['p'])) || ($page === 'catalog' && $from_path && !isset($from_path['cat']) && $cat !== ''))){
  $extra = $_GET; unset($extra['p']);
  $u = url($page, $extra);
  header('Location: '.$BASE.($u === './' ? '' : $u), true, 301); exit;
}

/* ---------------- sitemap.xml (index.php?p=sitemap) ---------------- */
if($page === 'sitemap'){
  $abs_img = fn($f)=>rtrim($CONFIG['domain'], '/').'/'.$f;
  $urls = [[abs_url('home'), []], [abs_url('catalog'), []]];
  foreach($CATEGORIES as $k=>$c) $urls[] = [abs_url('catalog', ['cat'=>$k]), []];
  foreach(['english', 'japanese'] as $lg) $urls[] = [abs_url('catalog', ['lang'=>$lg]), []];
  /* product-type pages: each type, and each type by language and for One Piece where it holds a few products */
  $tF_ = ['cat'=>'', 'lang'=>'', 'type'=>'', 'series'=>'', 'set'=>'', 'cond'=>'', 'avail'=>'', 'min'=>null, 'max'=>null, 'q'=>'', 'rate'=>1];
  $views_ = [[], ['lang'=>'english'], ['lang'=>'japanese'], ['cat'=>'onepiece']];
  $tn_ = [];   /* products of each type in each view, counted in one pass */
  foreach($PRODUCTS as $p){ $t_ = ptype($p); foreach($views_ as $i_=>$x_) if(shop_match($p, ['type'=>$t_] + $x_ + $tF_)) $tn_[$t_][$i_] = ($tn_[$t_][$i_] ?? 0) + 1; }
  foreach(array_keys(PTYPES) as $t_){
    foreach($views_ as $i_=>$x_){
      $n_ = $tn_[$t_][$i_] ?? 0;
      if($n_ >= ($i_ ? 3 : 1) && ($i_ === 0 || $n_ < ($tn_[$t_][0] ?? 0))) $urls[] = [abs_url('catalog', $x_ + ['type'=>$t_]), []];
    }
  }
  foreach($PRODUCTS as $p) $urls[] = [abs_url('product', ['id'=>$p['id']]), array_map($abs_img, photos($p['id']))];
  $urls[] = [abs_url('sets'), []];
  foreach($SERIES as $k=>$sr){ if(series_sets($k)) $urls[] = [abs_url('series', ['s'=>$sr['slug']]), []]; }
  foreach(sets_all() as $st) $urls[] = [abs_url('set', ['s'=>$st['slug']]), []];
  foreach($COLLECTIONS as $c){ if(collection_products($c)) $urls[] = [abs_url('collection', ['c'=>$c['slug']]), []]; }
  if($GUIDES) $urls[] = [abs_url('guides'), []];
  foreach($GUIDES as $g) $urls[] = [abs_url('guide', ['g'=>$g['slug']]), []];
  if(card_lists()) $urls[] = [abs_url('cardlists'), []];
  foreach(array_keys(card_lists()) as $k_) $urls[] = [abs_url('cardlist', ['cl'=>$k_]), []];
  foreach(array_keys(POKE_LISTS) as $k_) if(count(poke_list_rows($k_)) >= 20) $urls[] = [abs_url('cardlist', ['cl'=>$k_]), []];
  foreach(['how','cases','moq','quote','b2b','shipping','returns','payment','faq','contact','legal','legal_ja'] as $pg) $urls[] = [abs_url($pg), []];
  foreach(customs_countries($STORE, $COUNTRIES) as $cc_=>$cn_) $urls[] = [abs_url('customs', ['c'=>customs_slug($cn_)]), []];
  if($REVIEWS) $urls[] = [abs_url('reviews'), []];
  foreach($INFO_PAGES as $ip) $urls[] = [abs_url('page', ['pg'=>$ip['slug']]), []];
  $x = fn($v)=>htmlspecialchars($v, ENT_XML1|ENT_QUOTES, 'UTF-8');
  $mod = gmdate('Y-m-d', @filemtime(data_file('store')) ?: time());
  header('Content-Type: application/xml; charset=utf-8');
  echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
  foreach($urls as [$loc, $imgs]){
    echo '  <url><loc>'.$x($loc).'</loc><lastmod>'.$mod.'</lastmod>';
    foreach($imgs as $img) echo '<image:image><image:loc>'.$x($img).'</image:loc></image:image>';
    echo "</url>\n";
  }
  echo "</urlset>\n";
  exit;
}

/* ---------------- titles, descriptions, headings, breadcrumbs (SEO) ---------------- */
$cinfo = $cat ? $CATEGORIES[$cat] : null;
$h1 = ''; $crumbs = [['Home', 'home', []]];
$fixed = [
  'cart'     => ['Your order', 'Your order'],
  'checkout' => ['Checkout', 'Checkout'],
  'received' => ['Order received', ''],
  'how'      => ['How to Buy Pokémon Cards Wholesale from Japan, Step by Step', 'Ordering wholesale, step by step'],
  'cases'    => ['Sealed Pokémon Cases: Booster Box & ETB Cases from Japan', 'Factory-sealed cases'],
  'moq'      => ['Minimum Orders & Case Multiples for Every Product', 'Minimum orders by product'],
  'quote'    => ['Get a Bulk Quote for Wholesale Pokémon Cards', 'Get a bulk quote'],
  'b2b'      => ['Trade Mailing List: Restock & Preorder Alerts for Shops', 'Join the trade list'],
  'track'    => ['Track Your Order', 'Track your order'],
  'reviews'  => ['Pokarumi Reviews from Card Shops & Resellers', 'What buyers say'],
  'shipping' => ['Shipping from Japan: Rates, Delivery Times & Customs', 'Shipping & customs'],
  'returns'  => ['Returns, Refunds & Cancelling an Order', 'Returns, refunds & cancellations'],
  'pay'      => ['Pay for your order', ''],
  'payment'  => ['Ways to Pay for Your Wholesale Order', 'Payment methods'],
  'legal'    => ['Legal Notice (Specified Commercial Transactions Act)', 'Legal notice'],
  'legal_ja' => ['特定商取引法に基づく表記', '特定商取引法に基づく表記'],
  'faq'      => ['Wholesale Pokémon Cards from Japan: Questions & Answers', 'Questions & answers'],
  'contact'  => ['Contact Our Wholesale Team', 'Contact'],
  'notfound' => ['Page not found', 'Page not found'],
];
/* where each support page sits in the breadcrumb trail */
$crumb_parent = ['cases'=>['Wholesale', 'how'], 'moq'=>['Wholesale', 'how'], 'quote'=>['Wholesale', 'how'], 'b2b'=>['Wholesale', 'how'],
                 'returns'=>['Shipping & customs', 'shipping'], 'legal_ja'=>['Legal notice', 'legal']];
$page_desc = '';
switch($page){
  case 'home':
    $page_title = ($CONFIG['home_seo_title'] ?? '') ?: 'Japanese Pokémon Cards Wholesale: Booster Boxes & Singles';
    $page_desc  = ($CONFIG['home_seo_desc'] ?? '') ?: 'Genuine Japanese Pokémon cards sent from Japan to the USA and beyond: sealed booster boxes, ETBs, rare singles and PSA graded cards, with open bulk prices.';
    $crumbs = [];
    break;
  case 'catalog':
    $crumbs[] = ['Shop', $cinfo || $f_type !== '' ? 'catalog' : '', []];
    if($f_type !== ''){
      $h1 = type_heading($f_type, $f_lang, $cat);
      $crumbs[] = [$h1, '', []];
      $tps_ = array_filter($PRODUCTS, fn($p)=>shop_match($p, ['cat'=>$cat, 'lang'=>$f_lang, 'type'=>$f_type, 'series'=>'', 'set'=>'', 'cond'=>'', 'avail'=>'', 'min'=>null, 'max'=>null, 'q'=>'', 'rate'=>1]));
      $from_ = $tps_ ? min(array_map(fn($p)=>min(array_column($p['ladder'], 1)), $tps_)) : 0;
      $hl_ = preg_match('/^(Japanese|English|Pokémon|One Piece|PSA)\b/u', $h1) ? $h1 : mb_strtolower(mb_substr($h1, 0, 1)).mb_substr($h1, 1);
      $page_title = 'Wholesale '.$hl_.', Bulk Prices from Japan';
      $page_desc = 'Buy '.number_format(count($tps_)).' '.$hl_.' wholesale'.($from_ ? ', from $'.number_format($from_, 2) : '').', with bulk prices on every listing. '.($f_lang !== '' ? 'Genuine, factory sealed and in stock in Japan.' : PTYPES[$f_type][1]).' Shipped worldwide.';
    } elseif($cinfo){
      $crumbs[] = [$cinfo['label'], '', []];
      $page_title = ($cinfo['seo_title'] ?? '') ?: $cinfo['label'].' — Japanese Pokémon TCG';
      $page_desc  = ($cinfo['seo_desc'] ?? '') ?: plain($cinfo['blurb']);
      $h1 = ($cinfo['h1'] ?? '') ?: $cinfo['label'];
    } elseif($f_lang !== ''){
      [$h1, $page_title, $page_desc] = LANG_PAGES[$f_lang];
      $crumbs[0] = ['Home', 'home', []]; $crumbs[1] = ['Shop', 'catalog', []]; $crumbs[] = [$h1, '', []];
    } else {
      $page_title = 'Wholesale Pokémon Cards in Bulk: Booster Boxes, ETBs & One Piece';
      $page_desc  = 'Every product at wholesale prices: English Elite Trainer Boxes, booster boxes and UPCs, Japanese booster boxes, singles and One Piece, sent from Japan to any country.';
      $h1 = 'Shop Pokémon & One Piece cards';
    }
    if($pg_num > 1) $page_title .= ' — Page '.$pg_num;
    if($q !== '') $h1 = 'Results for “'.$q.'”';
    elseif(!$cinfo && $f_type === '' && $f_set !== '') $h1 = $f_set;
    break;
  case 'product':
    $pset = $prod['set'] !== '' ? set_of($prod['set']) : null;
    $pt_ = ptype($prod);   /* the product's type page, for its game and language */
    $pt_args = ['type'=>$pt_] + ($prod['cat'] === 'onepiece' ? ['cat'=>'onepiece'] : (in_array($pt_, ['accessories'], true) ? [] : ['lang'=>strtolower(product_lang($prod))]));
    if(!nav_type($pt_, null, array_diff_key($pt_args, ['type'=>1]))) $pt_args = ['type'=>$pt_];
    $crumbs[] = [PTYPES[$pt_][0], 'catalog', $pt_args];
    if($pset) $crumbs[] = [$pset['name'], 'set', ['s'=>$pset['slug']]];
    $crumbs[] = [$prod['name'], '', []];
    $auto = $prod['name'];
    $plang = product_lang($prod);
    if(stripos($auto, $plang) === false && strlen($auto) < 34) $auto .= $plang === 'Japanese' ? ' – Japanese, Sealed from Japan' : ' – '.$plang.' Pokémon TCG, Sealed';
    $page_title = ($prod['seo_title'] ?? '') ?: $auto;
    $from = unit_price($prod, $prod['moq']);
    $sealed_ = ($prod['cond'] ?? 'Sealed') === 'Sealed';
    $page_desc  = ($prod['seo_desc'] ?? '') ?: 'Buy the '.$prod['name'].' wholesale from $'.number_format($from, 2).' each, with bulk prices at every quantity. '.$plang.($sealed_ ? ' edition, factory sealed' : ' print').', tracked from Japan.';
    if(mb_strlen($page_desc) > 165) $page_desc = 'Buy the '.$prod['name'].' wholesale from $'.number_format($from, 2).' each. '.$plang.($sealed_ ? ', factory sealed' : '').', tracked from Japan.';
    break;
  case 'sets':
    $crumbs[] = ['Sets', '', []];
    $page_title = 'Pokémon Card Sets A–Z: Mega Evolution to Sword & Shield';
    $page_desc  = 'All the English and Japanese Pokémon card sets in our range, from Mega Evolution through Scarlet & Violet to Sword & Shield: Delta Reign, 151, Eevee Heroes and more.';
    $h1 = 'Pokémon card sets';
    break;
  case 'series':
    $crumbs[] = ['Sets', 'sets', []]; $crumbs[] = [$series['name'], '', []];
    $page_title = ($series['seo_title'] ?? '') ?: 'Pokémon TCG '.$series['name'].' Sets (Japanese)';
    $page_desc  = ($series['seo_desc'] ?? '') ?: plain($series['intro'] ?? '');
    $h1 = ($series['h1'] ?? '') ?: 'Pokémon TCG '.$series['name'].' sets';
    break;
  case 'set':
    $sser = $SERIES[$set['series']] ?? null;
    $crumbs[] = ['Sets', 'sets', []];
    if($sser) $crumbs[] = [$sser['name'], 'series', ['s'=>$sser['slug']]];
    $crumbs[] = [$set['name'], '', []];
    $label = set_name($set).($set['code'] !== '' ? ' ('.$set['code'].')' : '');
    $sf = set_facts($set);
    if(trim($set['intro']) === '') $set['intro'] = set_auto_intro($set);
    $page_title = $set['seo_title'] ?: ($sf['lang'] === 'Japanese' ? 'Japanese '.$label.' Booster Boxes & Cards'
      : ($sf['game'] !== 'Pokémon TCG' ? $label.' — '.$sf['game'] : $label.' Pokémon Cards — '.($sf['lang'] === 'English' ? 'ETBs, Booster Boxes & More' : $sf['lang'])));
    $page_desc  = $set['seo_desc'] ?: plain($set['intro']);
    $h1 = $label.' — '.($sf['lang'] === 'Japanese' ? 'Japanese Pokémon cards' : $sf['lang'].' '.$sf['game']);
    break;
  case 'collection':
    $crumbs[] = ['Shop', 'catalog', []]; $crumbs[] = [$coll['title'], '', []];
    $page_title = ($coll['seo_title'] ?? '') ?: $coll['title'];
    $page_desc  = ($coll['seo_desc'] ?? '') ?: plain($coll['intro'] ?? '');
    $h1 = ($coll['h1'] ?? '') ?: $coll['title'];
    break;
  case 'guides':
    $crumbs[] = ['Guides', '', []];
    $page_title = 'Pokémon Card Guides: Prices, Rarities, Rules & Buying';
    $page_desc  = 'Clear guides to Pokémon cards: what they are worth, the rarest and priciest cards, rules and reading a card, grading, spotting fakes and where to buy.';
    $h1 = 'Pokémon card guides';
    break;
  case 'page':
    $crumbs[] = [$info['title'], '', []];
    $page_title = ($info['seo_title'] ?? '') ?: $info['title'];
    $page_desc  = ($info['seo_desc'] ?? '') ?: plain($info['body'] ?? '');
    $h1 = $info['title'];
    break;
  case 'customs':
    $cname = $COUNTRIES[$ccode];
    $crumbs[] = ['Shipping & customs', 'shipping', []]; $crumbs[] = [$cname, '', []];
    $page_title = 'Card Delivery to '.$cname.' from Japan: Duty, Tax & Transit Times';
    $page_desc  = 'Pokarumi to '.$cname.': sealed Pokémon and One Piece cards from our Japanese storehouse, tracked, in '.ship_days($STORE, $ccode, 'standard').'. Import charges: '.lcfirst(customs_brief($cr_ = customs_rule($STORE, $ccode))).($cr_ && !(isset($cr_['estimate']) && !$cr_['estimate']) ? ', estimated at checkout.' : '.');
    $h1 = 'Pokémon cards shipped to '.$cname;
    break;
  case 'cardlists':
    $crumbs[] = ['Card lists', '', []];
    [$page_title, $page_desc, $h1] = cl_index_meta();
    break;
  case 'cardlist':
    if(isset(POKE_LISTS[$clk])){
      $pl_ = POKE_LISTS[$clk]; $crumbs[] = ['Card lists', 'cardlists', []]; $crumbs[] = [$pl_['name'], '', []];
      [$page_title, $page_desc, $h1] = cl_poke_meta($pl_, poke_list_stats(poke_list_rows($clk)));
      break;
    }
    $cl_ = card_lists()[$clk];
    $crumbs[] = ['One Piece', 'catalog', ['cat'=>'onepiece']]; $crumbs[] = ['Card lists', 'cardlists', []]; $crumbs[] = [$cl_['code'], '', []];
    [$page_title, $page_desc, $h1] = cl_meta($cl_, card_list_stats($cl_));
    break;
  case 'guide':
    $crumbs[] = ['Guides', 'guides', []]; $crumbs[] = [$guide['title'], '', []];
    $page_title = ($guide['seo_title'] ?? '') ?: $guide['title'];
    $page_desc  = ($guide['seo_desc'] ?? '') ?: plain($guide['body'] ?? '');
    $h1 = $guide['title'];
    break;
  default:
    [$page_title, $h1] = $fixed[$page];
    if($page === 'checkout') $crumbs[] = ['Order', 'cart', []];
    if(isset($crumb_parent[$page])) $crumbs[] = [$crumb_parent[$page][0], $crumb_parent[$page][1], []];
    if($h1 !== '') $crumbs[] = [$h1, '', []]; else $crumbs = [];
    if($page === 'notfound') $crumbs = [];
    $page_desc = ['shipping'=>(free_ship_usd($STORE) ? 'Free shipping over '.money_whole(free_ship_usd($STORE)).'. ' : '')
                    .'How we ship Pokémon cards from Japan, tracked to any country: delivery times, rates, customs, import duty and taxes by country.',
                  'returns'=>'Damaged, missing or wrong items, how {brand} pays refunds, returning sealed product, and cancelling an order or preorder.',
                  'faq'=>'Quick answers on buying Pokémon cards wholesale from Japan: bulk prices, delivery to any country, paying, import duty and returns.',
                  'how'=>'How to buy Pokémon cards wholesale from {brand}: open bulk prices, no account or approval, landed cost shown at checkout and tracked delivery from Japan.',
                  'legal'=>'{brand} seller information under Japan\'s Act on Specified Commercial Transactions: company, address, pricing, payment, delivery and returns.',
                  'legal_ja'=>'{brand}（株式会社一歩）の特定商取引法に基づく表記：販売業者、所在地、販売価格、支払方法、引渡時期、返品について。',
                  'cases'=>'Factory-sealed booster box and Elite Trainer Box cases sent from Japan; the price per case, and per box, gets lower the more cases you order.',
                  'moq'=>'The minimum quantity and pack size for every product at {brand}: booster boxes, Elite Trainer Boxes, premium sets and singles, with best prices.',
                  'quote'=>'Ask for a bulk price on full cases, standing orders or preorder allocations of Pokémon cards, sent from Japan. Answer within '.(int)$CONFIG['reply_hours'].' hours.',
                  'b2b'=>'Emails for card shops and resellers from {brand}: new Japanese Pokémon TCG arrivals, preorder openings and bulk offers.',
                  'track'=>'See where your {brand} order is: enter your order reference and the email you ordered with.',
                  'reviews'=>'Card shops and collectors review {brand}: sealed product quality, bulk ordering and delivery from Japan.',
                  'payment'=>'Paying {brand}: which methods your country can use, when payment is due, and how invoices and stock holds work.',
                  'contact'=>'Write to {brand} about a wholesale order, case prices, delivery from Japan or an order you have placed. Answer within '.(int)$CONFIG['reply_hours'].' hours.'][$page] ?? '';
}
if($page_desc === '') $page_desc = 'Bulk Pokémon cards at wholesale prices from Japan: Japanese and English booster boxes, ETBs, cases, singles and One Piece cards. No account, tracked shipping.';
if($pg_num > 1 && in_array($page, ['set', 'collection'], true)) $page_title .= ' — Page '.$pg_num;
/* admin-written titles can use {brand} and the other placeholders, like the page text */
$page_title = fill($page_title); $page_desc = fill($page_desc); $h1 = fill($h1);
$page_desc = meta_desc($page_desc);
/* the <title>: the shop's name after it when the whole still fits in a search result (about 65 characters);
   a longer title drops the name, then its last " — " part, then "(English)", until it fits */
$doc_title = $page_title.' | '.$CONFIG['brand'];
if(mb_strlen($doc_title) > 65){
  $doc_title = $page_title;
  while(mb_strlen($doc_title) > 68 && ($cut_ = mb_strrpos($doc_title, ' — ')) !== false && $cut_ > 20) $doc_title = mb_substr($doc_title, 0, $cut_);
  if(mb_strlen($doc_title) > 68) $doc_title = str_replace(' (English)', '', $doc_title);
}
foreach($crumbs as $ci=>$cr) $crumbs[$ci][0] = fill($cr[0]);

/* one canonical URL per page, without filters, currency or search */
$pg_arg = $pg_num > 1 ? ['page'=>$pg_num] : [];
$canon_args = ['product'=>['id'=>$prod['id'] ?? ''], 'set'=>['s'=>$set['slug'] ?? ''] + $pg_arg, 'series'=>['s'=>$series['slug'] ?? ''],
               'collection'=>['c'=>$coll['slug'] ?? ''] + $pg_arg, 'guide'=>['g'=>$guide['slug'] ?? ''], 'cardlist'=>['cl'=>$clk], 'page'=>['pg'=>$info['slug'] ?? ''],
               'customs'=>['c'=>$ccode ? customs_slug($COUNTRIES[$ccode]) : ''],
               'catalog'=>($cat ? ['cat'=>$cat] : []) + ($f_lang !== '' ? ['lang'=>$f_lang] : []) + ($f_type !== '' ? ['type'=>$f_type] : []) + ($pg_num > 1 ? ['page'=>$pg_num] : [])];
$canonical = in_array($page, ['notfound','pay'], true) ? '' : abs_url($page, $canon_args[$page] ?? []);
$noindex = in_array($page, ['cart','checkout','received','pay','track','notfound'], true) || ($page === 'catalog' && $filtered);

$in_stock = array_values(array_filter($PRODUCTS, fn($p)=>!in_array($p['status'], ['preorder','soldout'], true)));
?>
<!DOCTYPE html>
<html lang="<?= $page === 'legal_ja' ? 'ja' : 'en-US' ?>">
<head>
<script>document.documentElement.classList.add('js');try{var pkv=localStorage.getItem('pk_view');if(pkv==='compact'||pkv==='list')document.documentElement.dataset.view=pkv;}catch(e){}</script>
<meta charset="utf-8">
<base href="<?= h($BASE) ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($doc_title) ?></title>
<meta name="description" content="<?= h($page_desc) ?>">
<?php if($canonical): ?><link rel="canonical" href="<?= h($canonical) ?>"><?php endif; ?>
<meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
<?php
  $abs_img = fn($f)=>rtrim($CONFIG['domain'], '/').'/'.$f;
  /* the products a set, series, collection or category page lists: its link preview shows the first one's photo,
     and its structured data lists them (an ItemList) */
  $list_ps = [];
  if($noindex) $list_ps = [];
  elseif($page === 'set' && $set) $list_ps = set_products($set['name']);
  elseif($page === 'series' && $series){ $sn_ = array_column(series_sets($series['key']), 'name'); $list_ps = array_values(array_filter($PRODUCTS, fn($p)=>in_array($p['set'], $sn_, true))); }
  elseif($page === 'collection' && $coll) $list_ps = collection_products($coll);
  elseif($page === 'catalog' && $f_type !== '') $list_ps = array_values(array_filter($PRODUCTS, fn($p)=>shop_match($p, ['cat'=>$cat, 'lang'=>$f_lang, 'type'=>$f_type, 'series'=>'', 'set'=>'', 'cond'=>'', 'avail'=>'', 'min'=>null, 'max'=>null, 'q'=>'', 'rate'=>1])));
  elseif($page === 'catalog' && $cat !== '' && $f_lang === '') $list_ps = array_values(array_filter($PRODUCTS, fn($p)=>$p['cat'] === $cat));
  $list_ps = new_first($list_ps);
  $list_ph = []; foreach($list_ps as $p_) if($list_ph = photos($p_['id'])) break;
  $og = ($prod ? photos($prod['id']) : []) ?: ($list_ph ?: (photos('hero') ?: (is_file(FK_ROOT.'/'.SITE_SHARE) ? [SITE_SHARE] : []))); ?>
<meta property="og:type" content="<?= $prod ? 'product' : ($guide ? 'article' : 'website') ?>">
<meta property="og:site_name" content="<?= h($CONFIG['brand']) ?>">
<meta property="og:locale" content="en_US">
<meta property="og:title" content="<?= h($page_title) ?>">
<meta property="og:description" content="<?= h($page_desc) ?>">
<?php if($canonical): ?><meta property="og:url" content="<?= h($canonical) ?>"><?php endif; ?>
<?php if($og): ?><meta property="og:image" content="<?= h($abs_img($og[0])) ?>">
<?php if($og[0] === SITE_SHARE): ?><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="<?= h($CONFIG['brand']) ?>: Japanese Pokémon cards at wholesale prices, sent from Japan"><?php endif; endif; ?>
<meta name="twitter:card" content="summary_large_image">
<meta name="theme-color" content="#0A0A0B">
<link rel="icon" href="favicon.ico" sizes="48x48">
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
<link rel="preload" href="assets/fonts/zen-kaku-gothic-new-400-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="assets/fonts/shippori-mincho-600-latin.woff2" as="font" type="font/woff2" crossorigin>
<?php if($page === 'home'): foreach(['google_verify'=>'google-site-verification', 'bing_verify'=>'msvalidate.01'] as $k=>$nm) if(($CONFIG[$k] ?? '') !== ''): ?><meta name="<?= $nm ?>" content="<?= h($CONFIG[$k]) ?>">
<?php endif; endif; ?>

<?php
$org_id = rtrim($CONFIG['domain'], '/').'/#org';
$graph = [
  ['@type'=>'OnlineStore','@id'=>$org_id,'name'=>$CONFIG['brand'],'legalName'=>trim(preg_replace('/\s*[(（].*$/u', '', $CONFIG['legal_name'])) ?: $CONFIG['legal_name'],
   'alternateName'=>array_values(array_filter([$CONFIG['kanji'], $CONFIG['legal_name_ja'] ?? ''])),'url'=>abs_url('home'),'email'=>$CONFIG['email'],
   'logo'=>rtrim($CONFIG['domain'], '/').'/assets/'.(is_file(FK_ROOT.'/assets/logo-512.png') ? 'logo-512.png' : 'logo.svg'),
   'address'=>['@type'=>'PostalAddress','streetAddress'=>$CONFIG['address'],'addressCountry'=>'JP'],
   'description'=>'Independent Japanese distributor of genuine Pokémon Trading Card Game and One Piece Card Game product in English and Japanese, sold wholesale in its factory seal and sent from Japan to any country.',
   'knowsAbout'=>['Pokémon Trading Card Game', 'Japanese Pokémon cards', 'Pokémon TCG wholesale', 'Pokémon booster boxes', 'Pokémon Elite Trainer Boxes', 'One Piece Card Game'],
   'areaServed'=>'Worldwide'] + (info_page('editorial-policy') ? ['publishingPrinciples'=>abs_url('page', ['pg'=>'editorial-policy'])] : [])
   + (($CONFIG['corp_number'] ?? '') !== '' ? ['identifier'=>['@type'=>'PropertyValue','propertyID'=>'Corporate Number (法人番号), National Tax Agency of Japan','value'=>$CONFIG['corp_number']]] : []),
  ['@type'=>'WebSite','@id'=>rtrim($CONFIG['domain'], '/').'/#site','url'=>abs_url('home'),'name'=>$CONFIG['brand'],'inLanguage'=>'en-US',
   'publisher'=>['@id'=>$org_id],
   'potentialAction'=>['@type'=>'SearchAction','target'=>abs_url('catalog', ['q'=>'QUERY']),'query-input'=>'required name=search_term_string']],
];
$graph[1]['potentialAction']['target'] = str_replace('QUERY', '{search_term_string}', $graph[1]['potentialAction']['target']);
if($prod){
  $offer = ['@type'=>'Offer','url'=>$canonical,'priceCurrency'=>'USD',
    'price'=>number_format(unit_price($prod, $prod['moq']), 2, '.', ''),
    'eligibleQuantity'=>['@type'=>'QuantitativeValue','minValue'=>$prod['moq']],
    'availability'=>$prod['status']==='preorder' ? 'https://schema.org/PreOrder'
                    : (can_order($prod) ? 'https://schema.org/InStock' : 'https://schema.org/OutOfStock'),
    'seller'=>['@id'=>$org_id]];
  if(($prod['cond'] ?? 'Sealed') === 'Sealed') $offer['itemCondition'] = 'https://schema.org/NewCondition';
  /* the Returns page: agreed returns within 7 days, back to Japan by post; the buyer pays
     return shipping on a change of mind, and damaged, wrong or missing items cost nothing to return */
  $offer['hasMerchantReturnPolicy'] = ['@type'=>'MerchantReturnPolicy', 'url'=>abs_url('returns'),
    'applicableCountry'=>array_slice(array_keys($COUNTRIES), 0, 50), 'returnPolicyCountry'=>'JP',
    'returnPolicyCategory'=>'https://schema.org/MerchantReturnFiniteReturnWindow', 'merchantReturnDays'=>7,
    'returnMethod'=>'https://schema.org/ReturnByMail',
    'customerRemorseReturnFees'=>'https://schema.org/ReturnFeesCustomerResponsibility',
    'itemDefectReturnFees'=>'https://schema.org/FreeReturn'];
  if(!empty($CONFIG['shipping_reviewed'])){   /* only once real rates are set */
    $offer['shippingDetails'] = [];
    foreach(ship_methods($STORE) as $mk=>$mm){
      [$dmin, $dmax] = ship_day_range($mm['days']);
      $offer['shippingDetails'][] = ['@type'=>'OfferShippingDetails',
        'shippingDestination'=>['@type'=>'DefinedRegion','addressCountry'=>'US'],
        'shippingRate'=>['@type'=>'MonetaryAmount','currency'=>'USD','value'=>number_format(shipping_usd($STORE, 'US', (float)($prod['weight'] ?? 0) * $prod['moq'], $mk, unit_price($prod, $prod['moq']) * $prod['moq']), 2, '.', '')],
        'deliveryTime'=>['@type'=>'ShippingDeliveryTime',
          'handlingTime'=>['@type'=>'QuantitativeValue','minValue'=>0,'maxValue'=>max(1, (int)ceil($CONFIG['hold_hours'] / 24)),'unitCode'=>'DAY'],
          'transitTime'=>['@type'=>'QuantitativeValue','minValue'=>$dmin,'maxValue'=>$dmax,'unitCode'=>'DAY']]];
    }
  }
  $graph[] = array_filter(['@type'=>'Product','name'=>$prod['name'],'sku'=>$prod['sku'],'url'=>$canonical,
    'image'=>array_map($abs_img, photos($prod['id'])) ?: null,
    'description'=>plain($prod['desc'], 2000),'category'=>$CATEGORIES[$prod['cat']]['label'],
    'additionalProperty'=>[['@type'=>'PropertyValue','name'=>'Language','value'=>product_lang($prod)]],
    'brand'=>['@type'=>'Brand','name'=>$prod['cat'] === 'onepiece' ? 'One Piece Card Game' : 'Pokémon'],'offers'=>$offer,
    /* star ratings only from reviews of this product, as Google's rules require */
    'aggregateRating'=>($pr_ = reviews_for($prod['id'])) ? ['@type'=>'AggregateRating','ratingValue'=>review_avg($pr_),'reviewCount'=>count($pr_),'bestRating'=>5,'worstRating'=>1] : null,
    'review'=>$pr_ ? array_map(fn($r)=>['@type'=>'Review','reviewRating'=>['@type'=>'Rating','ratingValue'=>(int)$r['rating'],'bestRating'=>5],
      'author'=>['@type'=>'Person','name'=>$r['name']],'datePublished'=>$r['date'],'reviewBody'=>$r['text']] + (($r['title'] ?? '') !== '' ? ['name'=>$r['title']] : []), array_slice($pr_, 0, 10)) : null]);
}
if($guide){
  $graph[] = ['@type'=>'Article','headline'=>fill($guide['title']),'description'=>$page_desc,'url'=>$canonical,
    'dateModified'=>$guide['updated'] ?? gmdate('Y-m-d'),'inLanguage'=>'en-US',
    'author'=>['@id'=>$org_id],'publisher'=>['@id'=>$org_id],'image'=>$og ? $abs_img($og[0]) : null];
}
if($list_ps && $canonical){
  $graph[] = ['@type'=>'CollectionPage','@id'=>$canonical.'#page','url'=>$canonical,'name'=>$page_title,'description'=>$page_desc,'inLanguage'=>'en-US',
    'isPartOf'=>['@id'=>$graph[1]['@id']],
    'mainEntity'=>['@type'=>'ItemList','numberOfItems'=>count($list_ps),'itemListElement'=>array_map(fn($i, $p)=>['@type'=>'ListItem','position'=>$i + 1,
      'url'=>abs_url('product', ['id'=>$p['id']]),'name'=>$p['name']], array_keys(array_slice($list_ps, 0, 30)), array_slice($list_ps, 0, 30))]];
}
if(count($crumbs) > 1){
  $items = [];
  foreach($crumbs as $i=>[$label, $pg, $args])
    $items[] = array_filter(['@type'=>'ListItem','position'=>$i + 1,'name'=>$label,'item'=>$pg !== '' ? abs_url($pg, $args) : $canonical]);
  $graph[] = ['@type'=>'BreadcrumbList','itemListElement'=>$items];
}
?>
<script type="application/ld+json">
<?= json_encode(['@context'=>'https://schema.org', '@graph'=>$graph], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?>
</script>

<style>
/* Pokarumi black storefront: near-black surfaces, warm off-white ink, gold-leaf (kin) accents and rules,
   seal vermilion (shu) for the one main action. Square corners, hairlines instead of shadows.
   Shippori Mincho for headlines, Zen Kaku Gothic New for text, IBM Plex Mono for prices (assets/fonts). */
:root{
  color-scheme:dark;
  --bg:#0A0A0B; --paper:#0F0F11; --card:#141416; --card2:#17171A; --tint:#2A1410; --tint2:#4A2219;
  --ink:#F4F0E8; --ink2:#CFC8BC; --muted:#A39C90; --line:#26262A; --hair:#1C1C1F; --line2:#3A3A40; --line-strong:#75706A;
  --indigo:#E5533D; --indigo2:#F06B55; --yellow:#F4F0E8; --amber:#D4B36F; --red:#F07A66; --green:#9CC48F;
  --teal:#7CC7C2; --violet:#B7A6F2; --btc:#F2A33A; --btc-text:#F2B45A;
  --brand:var(--indigo); --link:#8FB0D9; --seal:var(--green); --gold:#D4B36F;
  --shu:#E5533D; --kin:#D4B36F; --kin-soft:#2A2316; --ai:#8FB0D9; --ai-soft:#17202C; --ok-soft:#16211A; --on:#0A0A0B;
  --plate:#F1EDE5;
  --sans:"Zen Kaku Gothic New","Hiragino Sans","Hiragino Kaku Gothic ProN","Yu Gothic","Noto Sans JP",system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;
  --jp:var(--sans);
  --mono:"IBM Plex Mono",ui-monospace,"SF Mono",Menlo,Consolas,monospace;
  --r:4px;
  --lift:0 22px 44px -26px rgba(0,0,0,.95),0 0 0 1px rgba(212,179,111,.22);
}
*,*::before,*::after{box-sizing:border-box}
html{scroll-padding-top:130px;background:var(--bg)}
body{margin:0;background:var(--bg);color:var(--ink);font-family:var(--sans);font-size:16px;line-height:1.62;
  -webkit-font-smoothing:antialiased;font-variant-numeric:tabular-nums}
h1,h2,h3{font-family:var(--sans);font-weight:800;line-height:1.14;margin:0;letter-spacing:-.022em;color:var(--ink)}
p{margin:0}a{color:inherit}img{max-width:100%;display:block;height:auto}
button,input,select,textarea{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--indigo);outline-offset:3px;border-radius:4px}
.wrap{width:min(1240px,calc(100% - 40px));margin-inline:auto}
@media(max-width:640px){.wrap{width:calc(100% - 32px)}}
.holo-text{color:var(--indigo)}

/* top strip */
.strip{background:var(--card);color:var(--ink);font-size:12.5px;position:relative}
.strip .wrap{display:flex;justify-content:space-between;align-items:center;gap:16px;min-height:36px;flex-wrap:wrap}
.strip .st{color:rgba(244,240,232,.72)}.strip .st b{color:var(--ink);font-weight:600}
.strip a{color:var(--ink);text-decoration:none;font-weight:700}
.strip a.sl:hover{text-decoration:underline}

/* header */
header.site{position:sticky;top:0;z-index:60;background:rgba(10,10,11,.94);backdrop-filter:blur(12px) saturate(1.6);
  -webkit-backdrop-filter:blur(12px) saturate(1.6);border-bottom:1px solid var(--line)}
.bar{display:flex;align-items:center;gap:18px;min-height:70px}
.brand{display:flex;align-items:center;gap:11px;text-decoration:none;flex:none}
.brand svg.logo{display:block;width:42px;height:42px;flex:none}
.brand svg.word{display:block;height:19px;width:auto;aspect-ratio:555.9/70}
.brand span.logo{position:relative;width:38px;height:38px;border-radius:4px;background:var(--indigo);color:var(--on);display:grid;place-items:center;
  font-family:var(--jp);font-size:21px;font-weight:700;line-height:1;flex:none}
.brand span.logo::after{content:"";position:absolute;right:-4px;top:-4px;width:12px;height:12px;border-radius:50%;background:var(--indigo);border:2px solid var(--bg)}
.brand .wm{display:flex;flex-direction:column;line-height:1.1}
.brand .mk{font-weight:900;font-size:19px;letter-spacing:.07em;color:var(--ink)}
.brand .kj{font-family:var(--jp);font-size:11px;color:var(--muted);letter-spacing:.08em;margin-top:4px}
form.search{flex:1;max-width:500px;display:flex}
form.search input{flex:1;background:var(--card2);border:1px solid var(--card2);border-right:none;color:var(--ink);
  border-radius:4px 0 0 4px;padding:10px 15px;font-size:14px;min-width:0}
form.search input:focus{background:var(--card);border-color:var(--indigo);outline:none}
form.search input::placeholder{color:var(--muted)}
form.search button{background:var(--indigo);color:var(--on);border:1px solid var(--indigo);
  border-radius:0 4px 4px 0;padding:0 18px;font-weight:700;cursor:pointer;font-size:14px}
form.search button:hover{background:var(--indigo2)}
.tools{display:flex;align-items:center;gap:10px;margin-left:auto;flex:none}
select.pick{appearance:none;background-color:var(--card);border:1px solid var(--line);border-radius:4px;color:var(--ink);
  padding:8px 28px 8px 12px;font-size:13px;font-weight:600;cursor:pointer;
  background-image:linear-gradient(45deg,transparent 50%,var(--muted) 50%),linear-gradient(135deg,var(--muted) 50%,transparent 50%);
  background-position:calc(100% - 15px) 53%,calc(100% - 11px) 53%;background-size:4px 4px;background-repeat:no-repeat}
select.pick:hover{border-color:var(--indigo)}
.cartbtn{display:flex;align-items:center;gap:8px;background:var(--indigo);color:var(--on);text-decoration:none;border-radius:4px;
  padding:9px 14px 9px 16px;font-size:13.5px;font-weight:700}
.cartbtn:hover{background:var(--indigo2)}
.cartbtn .ct{font-weight:600;opacity:.85}
@media(max-width:760px){.cartbtn .ct,.cartbtn .cl{display:none}}
.cartbtn b{background:var(--card);color:var(--indigo);border-radius:2px;padding:0 7px;min-width:22px;text-align:center;font-size:12.5px;line-height:20px}

/* category bar */
.catbar{border-top:1px solid var(--hair)}
.catbar .wrap{display:flex;gap:2px;overflow-x:auto;scrollbar-width:none}
.catbar .wrap::-webkit-scrollbar{display:none}
.catbar a{padding:12px 7px;text-decoration:none;font-size:14px;font-weight:500;color:var(--ink2);white-space:nowrap;position:relative}
.catbar a::after{content:"";position:absolute;left:7px;right:7px;bottom:-1px;height:3px;border-radius:3px 3px 0 0;background:var(--indigo);opacity:0;transition:opacity .15s}
.catbar a:hover{color:var(--indigo)}
.catbar a.on{color:var(--indigo);font-weight:700}.catbar a.on::after{opacity:1}
@media(max-width:820px){form.search{order:3;max-width:none;flex-basis:100%;margin-bottom:12px}.bar{flex-wrap:wrap;padding-top:10px}}
@media(max-width:520px){
  .bar{gap:10px;min-height:60px}.brand{gap:8px}.brand span.logo{width:32px;height:32px;font-size:18px;border-radius:4px}
  .brand svg.logo{width:36px;height:36px}.brand svg.word{height:15px}
  .brand .mk{font-size:16px;letter-spacing:.05em}.brand .kj .x{display:none}
  select.pick{padding:7px 22px 7px 10px;font-size:12.5px;background-position:calc(100% - 12px) 53%,calc(100% - 8px) 53%}
  .cartbtn{padding:8px 10px 8px 12px;font-size:13px}.tools{gap:6px}
  .strip .st{display:none}.strip .wrap{justify-content:center;min-height:32px}
  .catbar a{padding:11px 11px;font-size:13.5px}
}

/* crumbs */
.crumbs{font-size:13px;color:var(--muted);padding:18px 0 0}
.crumbs a{text-decoration:none;color:var(--ink2)}.crumbs a:hover{color:var(--indigo);text-decoration:underline}

/* buttons */
.btn{display:inline-block;text-align:center;text-decoration:none;border:0;background:var(--indigo);color:var(--on);border-radius:4px;
  padding:12px 22px;font-size:15px;font-weight:700;cursor:pointer;box-shadow:0 6px 16px -10px rgba(229,83,61,.6);transition:transform .12s,background .12s,box-shadow .12s}
.btn:hover{background:var(--indigo2);transform:translateY(-1px);box-shadow:0 10px 20px -12px rgba(229,83,61,.7)}
.btn.g{background:var(--card);color:var(--ink);box-shadow:inset 0 0 0 1px var(--line)}
.btn.g:hover{box-shadow:inset 0 0 0 1px var(--indigo);color:var(--indigo)}
.btn.gold{background:var(--ink);color:var(--on);box-shadow:none}
.btn.gold:hover{background:#E4DDD0}
.btn.wide{width:100%;padding:15px}
.btn:disabled{opacity:.45;cursor:not-allowed;transform:none}

section{padding:60px 0}
.sechead{display:flex;justify-content:space-between;align-items:flex-end;gap:20px;margin-bottom:26px;flex-wrap:wrap}
.sechead h2{font-size:clamp(24px,2.8vw,34px)}
.sechead h1{font-size:clamp(28px,3.6vw,42px);margin:0}
.sechead p{color:var(--muted);font-size:15px;margin-top:8px;max-width:64ch}
.sechead>a{font-size:14px;font-weight:700;color:var(--indigo);text-decoration:none;white-space:nowrap}
.sechead>a:hover{text-decoration:underline}
.sechead .count{color:var(--muted);font-size:14px}
section.top{padding-top:24px}
section.rail{padding:34px 0}
section.rail+section.rail{border-top:1px solid var(--hair)}
.sub2{font-size:clamp(20px,2.4vw,27px);margin:40px 0 16px}

/* hero */
.hero{padding:56px 0 52px;position:relative;overflow:hidden;background:linear-gradient(180deg,var(--card2) 0%,var(--card) 100%);border-bottom:1px solid var(--line)}
.hero::before{content:"";position:absolute;inset:0 0 0 45%;pointer-events:none;
  background-image:radial-gradient(circle at 1px 1px,rgba(229,83,61,.09) 1.2px,transparent 0);background-size:22px 22px;
  -webkit-mask-image:linear-gradient(90deg,transparent,#000 35%,#000 70%,transparent);mask-image:linear-gradient(90deg,transparent,#000 35%,#000 70%,transparent)}
.hgrid{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:center;position:relative}
@media(max-width:960px){.hgrid{grid-template-columns:1fr;gap:36px}}
.eyebrow{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:22px}
.eyebrow span{font-size:12px;font-weight:700;letter-spacing:.02em;padding:5px 11px;border-radius:2px;border:1px solid var(--line);color:var(--ink2);background:var(--card)}
.eyebrow span:first-child{color:var(--on);border-color:transparent;background:var(--indigo)}
h1{font-size:clamp(32px,4.4vw,52px);margin-bottom:18px}
.hero h1{letter-spacing:-.03em}
@media(max-width:520px){.hero{padding:40px 0 44px}.lede{font-size:16.5px}}
.lede{font-size:17.5px;color:var(--ink2);max-width:56ch;margin-bottom:28px}
.why .whygrid{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:14px}
.why .whygrid>div{border:1px solid var(--line);border-radius:4px;padding:20px;display:flex;flex-direction:column;gap:6px;background:var(--card)}
.why .wi{width:40px;height:40px;border-radius:4px;background:var(--ink);color:var(--on);display:grid;place-items:center;margin-bottom:6px}
.why .wi svg{width:22px;height:22px}
.why b{font-size:16px;color:var(--ink)}.why .whygrid span:last-child{font-size:14px;color:var(--ink2);line-height:1.5}
@media(max-width:900px){.why .whygrid{grid-template-columns:1fr 1fr}}
@media(max-width:520px){.why .whygrid{gap:8px}.why .whygrid>div{padding:14px}.why b{font-size:14.5px}.why .whygrid span:last-child{font-size:12.5px}.why .wi{width:34px;height:34px}}
.trustbar{padding:18px 0;background:var(--card);border-bottom:1px solid var(--hair)}
.trustbar .wrap{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.trustbar .wrap>div{display:flex;flex-direction:column;gap:2px;padding:4px 0 4px 16px;border-left:3px solid var(--tint2)}
.trustbar b{font-size:14.5px;color:var(--ink)}.trustbar span{font-size:13px;color:var(--muted)}
@media(max-width:860px){.trustbar .wrap{grid-template-columns:1fr 1fr}}
.stickybuy{position:fixed;left:0;right:0;bottom:0;z-index:70;display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:10px 16px calc(10px + env(safe-area-inset-bottom));background:rgba(10,10,11,.97);border-top:1px solid var(--line);box-shadow:0 -10px 30px -20px rgba(0,0,0,0.94)}
.stickybuy[hidden]{display:none}
.stickybuy div{display:flex;flex-direction:column;min-width:0}
.stickybuy b{font-size:19px;color:var(--ink)}.stickybuy span{font-size:12px;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.stickybuy .btn{flex:none;padding:12px 20px}
@media(min-width:761px){.stickybuy{display:none!important}}
@media(max-width:760px){body:has(#stickyBuy) footer.site{padding-bottom:96px}}
.hero-cta{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:36px}
.stats{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));max-width:640px;border:1px solid var(--line);border-radius:4px;background:var(--card);overflow:hidden;font-size:12.5px;line-height:1.35;color:var(--muted)}
.stats.n3{grid-template-columns:repeat(3,minmax(0,1fr))}
.stats>div{padding:14px 16px;border-left:1px solid var(--line)}
.stats>div:first-child{border-left:0}
.stats strong{display:block;font-size:21px;font-weight:750;color:var(--ink);letter-spacing:-.02em;margin-bottom:3px;white-space:nowrap}
@media(max-width:640px){.stats,.stats.n3{grid-template-columns:1fr 1fr}.stats>div:nth-child(odd){border-left:0}.stats>div:nth-child(n+3){border-top:1px solid var(--line)}.stats>div{padding:12px 14px}.stats strong{font-size:19px}}

/* featured release */
.feature{position:relative;overflow:hidden;border-block:1px solid var(--line);background:var(--paper)}
.fgrid{display:grid;grid-template-columns:minmax(0,1.1fr) minmax(0,1fr);grid-template-rows:auto auto;column-gap:56px;row-gap:24px;align-items:center}
.fgrid .f30{grid-row:1 / span 2}
.fgrid .ftext{align-self:end}.fgrid .fbox{align-self:start}
@media(max-width:960px){.fgrid{grid-template-columns:1fr;row-gap:28px}.fgrid .f30{grid-row:auto;max-width:620px}}

/* the Elite Trainer Box's photo on a white card */
.f30{display:block;aspect-ratio:1000/869;border-radius:4px;overflow:hidden;padding:0;background:var(--card);border:1px solid var(--line);box-shadow:var(--d1);text-decoration:none;color:var(--ink);
  transition:box-shadow .3s var(--ease),translate .3s var(--ease)}
.f30:hover{box-shadow:var(--d2);translate:0 -3px}
.f30 img{width:100%;height:100%;object-fit:cover}
.f30.ph{display:grid;place-items:center;padding:28px;background:var(--card)}
.f30.ph img{object-fit:contain}
.f30-t{font-size:88px;font-weight:800;letter-spacing:-.06em;color:var(--indigo)}
.f30-t sup{font-size:.3em;letter-spacing:0}
@media(prefers-reduced-motion:reduce){.f30:hover{translate:none}}
.kicker{display:inline-block;font-size:12px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--on);background:var(--ink);padding:5px 12px;border-radius:2px;margin-bottom:14px}
.ftext h2{font-size:clamp(28px,3.6vw,44px);margin-bottom:14px}
.ftext p{color:var(--ink2);font-size:16.5px;max-width:52ch}
.fbox{background:var(--card);border-radius:4px;border:1px solid var(--line);box-shadow:var(--lift);padding:24px 24px 20px}
.fbox h3{font-size:17px;margin:0 0 14px}
.fbox ul{list-style:none;margin:0 0 16px;padding:0;display:grid;gap:10px}
.fbox li{display:grid;grid-template-columns:44px 1fr;align-items:center;gap:12px;font-size:14.5px;color:var(--ink2);line-height:1.35}
.fbox li b{display:grid;place-items:center;height:40px;border-radius:4px;background:var(--tint);color:var(--indigo);font-size:16px;font-weight:800}
.fbox a{font-size:14px;font-weight:700;color:var(--link)}

/* placeholder art (until photos are uploaded) */
.ph{width:100%;height:100%;display:flex;align-items:center;justify-content:center;flex-direction:column;gap:8px;text-align:center;padding:14px;
  color:var(--muted);font-size:12.5px;background:radial-gradient(circle at 30% 20%,var(--card) 0,var(--card2) 45%,var(--card2) 100%)}
.ph span:first-child{font-family:var(--jp);font-size:26px;font-weight:700;color:var(--shu);letter-spacing:.04em}

/* category tiles */
.cats{display:grid;grid-template-columns:repeat(5,1fr);gap:14px}
@media(max-width:1000px){.cats{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.cats{grid-template-columns:1fr}}
.cats a{--c:var(--indigo);background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px 18px 18px;text-decoration:none;display:block;position:relative;
  transition:transform .15s,border-color .15s,box-shadow .15s}
.cats a::before{content:"";position:absolute;left:18px;top:0;width:34px;height:4px;border-radius:0 0 4px 4px;background:var(--c)}

.cats a:hover{transform:translateY(-2px);border-color:var(--c);box-shadow:var(--lift)}
.cats .n{display:inline-block;font-size:11.5px;color:var(--c);font-weight:800;background:color-mix(in srgb,var(--c) 10%,var(--card));padding:2px 8px;border-radius:2px}
.cats h3{font-size:17px;margin:10px 0 6px}
.cats p{font-size:13px;color:var(--ink2)}

/* chips (collections) */
.chips{display:flex;flex-wrap:wrap;gap:10px}
.chips a{padding:9px 16px;border-radius:2px;border:1px solid var(--line);text-decoration:none;font-size:14px;font-weight:600;color:var(--ink);background:var(--card);transition:border-color .15s,color .15s}
.chips a:hover{border-color:var(--indigo);color:var(--indigo)}

/* product grid */
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
@media(max-width:1040px){.grid{grid-template-columns:repeat(2,1fr)}}
@media(max-width:520px){.grid{grid-template-columns:1fr}}
.card{background:var(--card);border:1px solid var(--line);border-radius:4px;overflow:hidden;display:flex;flex-direction:column;
  transition:transform .15s,box-shadow .15s,border-color .15s}
.card:hover{transform:translateY(-3px);border-color:var(--tint2);box-shadow:var(--lift)}
.card .art{aspect-ratio:1/1;position:relative;border-bottom:1px solid var(--hair);overflow:hidden;text-decoration:none;display:block;background:var(--paper)}
.card .art img{width:100%;height:100%;object-fit:contain;padding:16px;mix-blend-mode:multiply}
.flag{position:absolute;top:10px;left:10px;font-size:10.5px;font-weight:800;letter-spacing:.06em;padding:4px 9px;border-radius:2px;
  background:var(--ok-soft);color:var(--green);z-index:2}
.flag.new{background:var(--tint);color:var(--indigo)}
.flag.pre{background:var(--ink);color:var(--on)}
.flag.low{background:var(--tint);color:var(--red)}
.flag.out{background:var(--card2);color:var(--muted)}
.card .in{padding:15px;display:flex;flex-direction:column;gap:7px;flex:1}
.card h3{font-size:15px;font-weight:700;line-height:1.35;letter-spacing:-.005em}
.card h3 a{text-decoration:none}.card h3 a:hover{color:var(--indigo)}
.card .meta{font-size:12px;color:var(--muted)}
.card .px{display:flex;align-items:baseline;gap:8px;margin-top:auto;flex-wrap:wrap}
.card .px .u{font-size:22px;font-weight:800;color:var(--ink);letter-spacing:-.02em}
.card .px .w{font-size:12.5px;color:var(--muted);text-decoration:line-through}
.card .px .per{font-size:12px;color:var(--muted);margin-left:-4px}
.card .drop{font-size:12.5px;color:var(--ink2)}
.card .drop b{color:var(--green)}
.card form{padding:0 15px 15px;display:grid;gap:9px}
.card .buyrow{display:flex;gap:8px}
.card form .btn{flex:1;padding:10px;font-size:13.5px}
.card .live{font-size:12.5px;color:var(--ink2);min-height:1.2em}.card .live span{color:var(--muted)}.card .live .ok{color:var(--green)}
/* bulk tier buttons */
.tiers{display:flex;flex-wrap:wrap;gap:6px}
.tiers button,.tiers span{border:1px solid var(--line);background:var(--card);border-radius:2px;padding:5px 8px;font-size:12px;color:var(--ink2);cursor:pointer;line-height:1.3;white-space:nowrap}
.tiers span{cursor:default}
.tiers button:hover{border-color:var(--indigo);color:var(--indigo);background:var(--tint)}
.tiers b{color:var(--ink)}.tiers i{font-style:normal;color:var(--green);font-weight:700}
.tbl.bulk .tiers{max-width:420px}
.rowbuy{display:inline-flex;gap:8px;align-items:center}
.rowbuy .btn{padding:8px 14px;font-size:13.5px}
.nudge{display:inline-block;margin-top:8px;border:1px dashed var(--green);background:var(--ok-soft);color:var(--green);border-radius:4px;padding:6px 10px;font-size:13px;font-weight:700;cursor:pointer;text-align:left}
.nudge span{font-weight:500;color:var(--ink2)}
.nudge:hover{background:var(--ok-soft)}
.besttier{margin-top:6px;font-size:12.5px;color:var(--green);font-weight:700}
.ticks{list-style:none;padding:0;margin:0 0 14px;display:grid;gap:10px;font-size:14px;color:var(--ink2)}
.ticks li{padding-left:24px;position:relative}
.ticks li::before{content:"✓";position:absolute;left:2px;top:0;color:var(--green);font-weight:800}
.flashbar{display:flex;justify-content:space-between;align-items:center;gap:14px;flex-wrap:wrap}
.flashbar .fb-go{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.flashbar .btn{padding:8px 16px;font-size:14px;color:var(--ink);text-decoration:none}.flashbar .btn.g{color:var(--ink)}

/* catalogue filters */
.pager{display:flex;flex-wrap:wrap;gap:6px;justify-content:center;margin:26px 0 0}
.pager a{min-width:40px;text-align:center;padding:8px 12px;border:1px solid var(--line);border-radius:4px;text-decoration:none;font-size:14px;font-weight:600;color:var(--ink2);background:var(--card)}
.pager a:hover{border-color:var(--indigo);color:var(--indigo)}
.pager a[aria-current]{background:var(--indigo);border-color:var(--indigo);color:var(--on)}
.morecards{margin:18px 0 0}
.pager .gap{align-self:center;padding:0 2px;color:var(--muted)}
.quick{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;margin:0 0 14px;padding-bottom:2px}
.quick::-webkit-scrollbar{display:none}
.quick a{flex:none;padding:9px 15px;border-radius:2px;border:1px solid var(--line);background:var(--card);text-decoration:none;font-size:14px;font-weight:600;color:var(--ink2);white-space:nowrap}
.quick a:hover{border-color:var(--indigo);color:var(--indigo)}
.quick a[aria-current]{background:var(--ink);border-color:var(--ink);color:var(--on)}
.filterbox{margin-bottom:22px}
.filterbox>summary{display:none;cursor:pointer;list-style:none;font-weight:700;font-size:14.5px;padding:11px 16px;border:1px solid var(--line);border-radius:4px;background:var(--card);color:var(--ink)}
.filterbox>summary::-webkit-details-marker{display:none}
.filterbox>summary::after{content:" ▾";color:var(--muted)}
.filterbox[open]>summary{margin-bottom:10px}
@media(max-width:700px){.filterbox>summary{display:block}}
.filterbox .filters{margin-bottom:0}
.filters{display:flex;flex-wrap:wrap;gap:10px 12px;align-items:flex-end;background:var(--paper);border:1px solid var(--line);border-radius:var(--r);padding:14px;margin-bottom:22px}
.filters label{display:flex;flex-direction:column;gap:5px;font-size:11.5px;font-weight:700;letter-spacing:.03em;color:var(--muted);flex:1 1 150px;min-width:0;text-transform:uppercase}
.filters select,.filters input{background:var(--card);border:1px solid var(--line);border-radius:4px;padding:9px 10px;font-size:14px;font-weight:400;color:var(--ink);width:100%;text-transform:none;letter-spacing:0}
.filters select:focus,.filters input:focus{border-color:var(--indigo);outline:none}
.filters .price span{display:flex;gap:6px}
.filters .fbtns{display:flex;gap:8px}
.filters .fbtns .btn{padding:10px 16px;font-size:14px}
@media(max-width:560px){.filters label{flex-basis:calc(50% - 6px)}.filters label.price{flex-basis:100%}}

/* qty stepper */
.step{display:flex;border:1px solid var(--line);border-radius:4px;overflow:hidden;background:var(--card)}
.step button{background:transparent;border:none;padding:6px 12px;cursor:pointer;font-weight:700;color:var(--ink2)}
.step button:hover{background:var(--tint);color:var(--indigo)}
.step input{width:52px;border:none;border-inline:1px solid var(--line);background:transparent;text-align:center;padding:6px 0;font-size:14px;color:var(--ink);font-weight:600}

/* product page */
.pdp{display:grid;grid-template-columns:1.02fr .98fr;gap:46px;padding:24px 0 10px}
@media(max-width:900px){.pdp{grid-template-columns:1fr;gap:28px}}
.gal-main{aspect-ratio:1/1;border:1px solid var(--line);border-radius:4px;overflow:hidden;background:var(--card)}
.gal-main img{width:100%;height:100%;object-fit:contain;padding:18px}
.gal-main .ph{border-radius:0}
.gal-thumbs{display:flex;gap:9px;margin-top:10px}
.gal-thumbs button{width:72px;height:72px;border:1px solid var(--line);border-radius:4px;overflow:hidden;padding:0;cursor:pointer;background:var(--card)}
.gal-thumbs button[aria-current="true"]{border:2px solid var(--indigo)}
.gal-thumbs img{width:100%;height:100%;object-fit:contain;padding:4px}
.pdp h1{font-size:clamp(26px,3.4vw,38px);margin-bottom:10px}
.pdp .sub{font-size:13.5px;color:var(--muted);margin-bottom:16px}
.pdp .summary-line{color:var(--ink2);font-size:16px;margin-bottom:20px;max-width:60ch}
.ladder{border:1px solid var(--line);border-radius:var(--r);overflow:hidden;margin-bottom:18px;background:var(--card)}
.ladder .lh{padding:11px 16px;background:var(--paper);font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--muted)}
.ladder .row{display:grid;grid-template-columns:1fr auto auto;gap:14px;align-items:center;width:100%;text-align:left;background:var(--card);border:0;
  padding:11px 16px;font-size:14.5px;border-top:1px solid var(--hair);color:var(--ink2);cursor:pointer}
.ladder .row small{color:var(--muted);font-weight:400;font-size:12.5px}
.ladder .row i{font-style:normal;color:var(--green);font-weight:800;font-size:13px}
.ladder .row .add{font-size:12.5px;font-weight:700;color:var(--indigo);opacity:.55}
.ladder .row:hover{background:var(--paper)}.ladder .row:hover .add{opacity:1}
.ladder .row.on{color:var(--ink);font-weight:800;background:var(--tint);box-shadow:inset 3px 0 0 var(--indigo)}
.ladder .row.on .add{opacity:1}
.buybox{display:block;border:1px solid var(--tint2);border-radius:var(--r);padding:20px;background:linear-gradient(180deg,var(--card2),var(--card));position:relative;overflow:hidden}
.buybox .big{font-size:40px;font-weight:800;line-height:1.1;color:var(--ink);letter-spacing:-.03em}
.buybox .sm{font-size:13.5px;color:var(--muted);margin-bottom:14px}
.buybox .sm a{color:var(--link)}
.buybox .per{font-size:14px;color:var(--ink2);margin:-8px 0 14px}.buybox .per b{color:var(--green)}
.buybox .ladder{margin:4px 0 14px}
.buybox .buyrow{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.buybox .buyrow .btn{flex:1;min-width:150px}
.buybox .live{font-size:14px;color:var(--ink2);margin-top:10px;min-height:1.3em}.buybox .live span{color:var(--muted)}.buybox .live .ok{color:var(--green)}
@media(max-width:520px){.ladder .row{grid-template-columns:1fr auto}.ladder .row .add{display:none}}
.facts{list-style:none;margin:16px 0 0;padding:14px 0 0;border-top:1px solid var(--hair);display:grid;gap:7px;font-size:13.5px}
.facts li{display:grid;grid-template-columns:118px 1fr;gap:10px;color:var(--ink2)}
.facts b{color:var(--ink);font-weight:700}
.meta .lang,.sub .lang{display:inline-block;font-size:10.5px;font-weight:800;letter-spacing:.05em;text-transform:uppercase;color:var(--indigo);background:var(--tint);border-radius:4px;padding:1px 6px;margin-right:2px;vertical-align:1px}
.trustline{display:flex;gap:10px;flex-wrap:wrap;font-size:12.5px;margin-top:16px}
.trustline span{padding:5px 10px;border-radius:2px;background:var(--ok-soft);color:var(--green);font-weight:600}
.pinfo{display:grid;grid-template-columns:1.2fr .8fr;gap:28px;margin-top:10px}
@media(max-width:900px){.pinfo{grid-template-columns:1fr}}
.panel{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:22px}
.panel h2{font-size:21px;margin-bottom:14px}
.specs{display:grid;grid-template-columns:auto 1fr;gap:0;margin:0;font-size:14.5px}
.specs dt,.specs dd{padding:10px 0;border-bottom:1px solid var(--hair);margin:0}
.specs dt{color:var(--muted);padding-right:18px}
.specs dd{color:var(--ink);font-weight:600}
.specs dd a{color:var(--link);text-decoration:none}.specs dd a:hover{text-decoration:underline}
.specs dt:last-of-type,.specs dd:last-of-type{border-bottom:none}
.plinks{display:grid;gap:8px;margin-top:4px}
.plinks a{color:var(--link);text-decoration:none;font-weight:600;font-size:14.5px}
.plinks a:hover{text-decoration:underline}

/* tables / cart */
.tblwrap{overflow-x:auto;margin:0 0 16px}
.tbl{width:100%;border-collapse:separate;border-spacing:0;background:var(--card);border:1px solid var(--line);border-radius:var(--r);overflow:hidden}
.tbl th{text-align:left;font-size:11.5px;letter-spacing:.05em;text-transform:uppercase;color:var(--muted);font-weight:700;padding:12px 14px;border-bottom:1px solid var(--line);background:var(--paper)}
.tbl td{padding:14px;border-bottom:1px solid var(--hair);font-size:14.5px;vertical-align:top;color:var(--ink2)}
.tbl tr:last-child td{border-bottom:none}
.tbl .r{text-align:right;white-space:nowrap}
.tbl .nm{font-weight:700;color:var(--ink)}
.tbl .sk{font-size:12px;color:var(--muted);margin-top:3px}
.tbl a{color:var(--link)}
@media(max-width:700px){.tbl thead{display:none}.tbl td{display:block;border:none;padding:6px 14px}
  .tbl tr{display:block;border-bottom:1px solid var(--line);padding:10px 0}.tbl .r{text-align:left}
  .tbl td[data-label]::before{content:attr(data-label) ": ";color:var(--muted);font-weight:600}}

/* checkout */
.cogrid{display:grid;grid-template-columns:1.25fr .75fr;gap:38px;align-items:start}
@media(max-width:900px){.cogrid{grid-template-columns:1fr}}
fieldset{border:1px solid var(--line);border-radius:var(--r);padding:22px;margin:0 0 18px;background:var(--card)}
legend{font-weight:800;font-size:18px;padding:0 8px;color:var(--ink);letter-spacing:-.01em}
.fld{margin-bottom:14px}
.fld label{display:block;font-size:13px;font-weight:700;color:var(--ink2);margin-bottom:5px}
.fld input,.fld select,.fld textarea{width:100%;background:var(--card);border:1px solid var(--line2);border-radius:2px;padding:12px 13px;font-size:15px;color:var(--ink)}
.fld input:focus,.fld select:focus,.fld textarea:focus{border-color:var(--indigo);outline:none;box-shadow:0 0 0 3px rgba(229,83,61,.14)}
.fld textarea{min-height:82px;resize:vertical}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:560px){.two{grid-template-columns:1fr}}
.pay{display:grid;gap:9px}
.pay label{display:flex;gap:11px;align-items:flex-start;border:1px solid var(--line);border-radius:4px;padding:14px 15px;cursor:pointer;background:var(--card)}
.pay label:hover{border-color:var(--tint2)}
.pay label:has(input:checked){border-color:var(--indigo);background:var(--tint)}
.pay label[hidden]{display:none}
.pay input{margin-top:4px;accent-color:var(--indigo)}
.pay .t{font-weight:700;font-size:14.5px;color:var(--ink)}
.pay .n{font-size:12.5px;color:var(--muted)}
.notice{border-left:3px solid var(--indigo);background:var(--tint);padding:13px 15px;font-size:13.5px;color:var(--ink2);border-radius:0 4px 4px 0;margin:14px 0}
.notice a{color:var(--link)}
.three{display:grid;grid-template-columns:1.3fr 1fr 1fr;gap:14px}
@media(max-width:560px){.three{grid-template-columns:1fr 1fr}.three .fld:first-child{grid-column:1 / -1}}
details.more{margin-top:2px}
details.more summary{cursor:pointer;font-size:13.5px;font-weight:700;color:var(--link);margin-bottom:12px}
.fld .opt{font-weight:400;color:var(--muted)}
.payhow{font-size:13px;color:var(--ink2);margin-top:12px}
.agree{display:flex;gap:10px;align-items:flex-start;font-size:13.5px;color:var(--ink2);margin:14px 0 4px}
.agree input{margin-top:4px;accent-color:var(--indigo)}
.summary{border:1px solid var(--line);border-radius:var(--r);background:var(--card);padding:18px;position:sticky;top:130px;box-shadow:var(--lift)}
.summary h3{font-size:19px;margin-bottom:12px}
.sl{display:flex;justify-content:space-between;gap:12px;font-size:13.5px;padding:8px 0;border-bottom:1px solid var(--hair)}
.sl:last-of-type{border-bottom:none}
.sl .q{color:var(--muted);font-size:12px}
.tot{display:flex;justify-content:space-between;font-size:20px;font-weight:800;padding-top:12px;margin-top:8px;border-top:1px solid var(--line);color:var(--ink)}
.errs{border:1px solid #7A2E22;border-radius:var(--r);padding:14px 16px;margin-bottom:20px;background:var(--tint);font-size:14px;color:#F08A78}
.errs ul{margin:6px 0 0;padding-left:18px}
.hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.minwarn{border-left:3px solid var(--red);background:var(--tint);color:#F08A78;padding:11px 14px;font-size:13.5px;border-radius:0 4px 4px 0;margin-top:12px}
.minwarn[hidden]{display:none}

/* confirmation */
.done{max-width:720px;margin:0 auto;text-align:center;padding:20px 0}
.done .ref{font-size:36px;font-weight:800;letter-spacing:.05em;margin:14px 0 6px;color:var(--indigo)}
.done .card2{border:1px solid var(--line);border-radius:var(--r);background:var(--card);padding:26px;text-align:left;margin-top:26px}
.done ol{padding-left:20px;margin:12px 0 0}
.done li{margin-bottom:10px;font-size:14.5px;color:var(--ink2)}

/* feature band */
.deep{position:relative;background:var(--tint);border-block:1px solid var(--tint2);overflow:hidden}
.deep .wrap{position:relative}
.deep p{color:var(--ink2);margin-top:14px;font-size:15.5px}
.deep .two2{display:grid;grid-template-columns:1fr 1fr;gap:44px;align-items:center}
@media(max-width:860px){.deep .two2{grid-template-columns:1fr;gap:26px}}
.spec{border:1px solid var(--tint2);border-radius:var(--r);background:var(--card);box-shadow:var(--lift)}
.spec div{display:flex;justify-content:space-between;gap:12px;padding:12px 17px;font-size:14px;border-bottom:1px solid var(--hair)}
.spec div:last-child{border-bottom:none}
.spec span:first-child{color:var(--muted)}.spec span:last-child{font-weight:700;color:var(--ink);text-align:right}

/* steps */
.steps{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
@media(max-width:900px){.steps{grid-template-columns:1fr 1fr}}
@media(max-width:540px){.steps{grid-template-columns:1fr}}
.steps>div{padding:20px 18px 22px;border:1px solid var(--line);border-radius:var(--r);background:var(--card)}
.steps .n{width:36px;height:36px;border-radius:4px;background:var(--indigo);color:var(--on);font-size:16px;font-weight:800;display:grid;place-items:center;margin-bottom:12px}
.steps>div:nth-child(2) .n{background:var(--ink)}.steps>div:nth-child(3) .n{background:var(--indigo);color:var(--on)}.steps>div:nth-child(4) .n{background:var(--green)}
.steps h3{font-size:17px;margin-bottom:7px}
.steps p{font-size:14px;color:var(--ink2)}

/* faq */
.faq details{border-bottom:1px solid var(--line);padding:16px 0}
.faq summary{cursor:pointer;font-weight:700;font-size:16px;list-style:none;display:flex;justify-content:space-between;gap:14px;color:var(--ink)}
.faq summary:hover{color:var(--indigo)}
.faq summary::-webkit-details-marker{display:none}
.faq summary::after{content:"+";color:var(--indigo);font-size:22px;line-height:1;font-weight:500}
.faq details[open] summary::after{content:"–"}
.faq p{margin-top:9px;font-size:14.5px;color:var(--ink2);max-width:80ch}

/* footer */
footer.site{background:var(--paper);color:var(--ink2);padding:52px 0 30px;margin-top:30px;border-top:1px solid var(--line)}
.fg{display:grid;grid-template-columns:1.4fr repeat(4,1fr);gap:28px}
@media(max-width:860px){.fg{grid-template-columns:1fr 1fr}}
@media(max-width:520px){.fg{grid-template-columns:1fr}}
footer h4{font-size:12px;letter-spacing:.08em;text-transform:uppercase;color:var(--ink);margin:0 0 12px}
footer ul{list-style:none;margin:0;padding:0;display:grid;gap:8px}
footer a{color:var(--ink2);text-decoration:none;font-size:14px}
footer a:hover{color:var(--indigo);text-decoration:underline}
footer .bl{font-size:14px;color:var(--muted);margin-top:14px;max-width:44ch}
.popular{margin-top:30px;font-size:13px;color:var(--muted);line-height:1.9}
.popular b{color:var(--ink);font-weight:700}
.popular a{font-size:13px;color:var(--ink2)}
.catbar a.hl{color:var(--indigo);font-weight:700;margin-left:auto}
.legal{margin-top:24px;padding-top:18px;border-top:1px solid var(--line);font-size:12.5px;color:var(--muted);display:grid;gap:9px}
.legal a{color:var(--ink2);text-decoration:underline;text-underline-offset:2px}
.empty{padding:40px 0;color:var(--muted)}
.empty a{color:var(--link)}

/* long-form text */
.prose{max-width:760px;color:var(--ink2);font-size:16px;line-height:1.74}
.prose>:first-child{margin-top:0}
.prose h2{font-size:clamp(22px,2.4vw,28px);margin:36px 0 12px}
.prose h3{font-size:19px;margin:24px 0 8px}
.prose p{margin:0 0 15px}
.prose ul{margin:0 0 15px;padding-left:0;list-style:none}
.prose li{margin-bottom:8px;padding-left:22px;position:relative}
.prose li::before{content:"";position:absolute;left:5px;top:.66em;width:7px;height:7px;border-radius:50%;background:var(--indigo)}
.prose a{color:var(--link);font-weight:600;text-decoration:underline;text-decoration-color:rgba(229,83,61,.3);text-underline-offset:3px}
.prose a:hover{text-decoration-color:var(--link)}
.prose strong{color:var(--ink)}
.prose.lead{margin-bottom:26px}
.prose.after{margin-top:48px;padding-top:28px;border-top:1px solid var(--line)}

/* set tiles and guide cards */
.tiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:12px}
.tiles a{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:15px 16px;text-decoration:none;display:flex;flex-direction:column;gap:3px;position:relative;overflow:hidden;transition:border-color .15s,transform .15s,box-shadow .15s}
.tiles a::before{content:"";position:absolute;inset:0 0 auto 0;height:3px;background:var(--indigo);opacity:0;transition:opacity .15s}
.tiles a:hover{border-color:var(--tint2);transform:translateY(-2px);box-shadow:var(--lift)}.tiles a:hover::before{opacity:1}
.tiles b{font-size:15.5px;line-height:1.3;color:var(--ink);font-weight:700}
.tiles .n{font-size:12px;color:var(--muted)}
.tiles .n:first-child{color:var(--indigo);font-weight:800;letter-spacing:.05em}
.gcards{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
.gcards a{background:var(--card);border:1px solid var(--line);border-radius:var(--r);padding:20px;text-decoration:none;display:flex;flex-direction:column;gap:9px;transition:border-color .15s,transform .15s,box-shadow .15s}
.gcards a:hover{border-color:var(--tint2);transform:translateY(-2px);box-shadow:var(--lift)}
.gcards h3{font-size:18px}
.gcards p{font-size:14px;color:var(--ink2)}
.gcards span{margin-top:auto;font-size:13.5px;font-weight:700;color:var(--indigo)}

/* guides */
.article{max-width:780px}
.article h1{font-size:clamp(30px,4.2vw,46px);margin-bottom:10px}
.article .meta{font-size:13px;color:var(--muted);margin-bottom:22px}
.toc{border:1px solid var(--line);border-radius:var(--r);background:var(--paper);padding:16px 20px;margin:0 0 28px}
.toc b{display:block;font-size:12px;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:8px}
.toc ol{margin:0;padding-left:20px;display:grid;gap:5px}
.toc a{color:var(--link);text-decoration:none;font-size:14.5px}
.toc a:hover{text-decoration:underline}

/* free shipping: cart and checkout */
.fsm{margin:10px 0 12px;max-width:420px;margin-left:auto;text-align:left}
.fsm .t{font-size:13.5px;color:var(--ink2);margin-bottom:7px}.fsm .t b{color:var(--ink)}
.fsm .meter{height:8px;border-radius:4px;background:var(--hair);overflow:hidden}
.fsm .meter i{display:block;height:100%;background:linear-gradient(90deg,var(--indigo),var(--shu));border-radius:4px}
.fsm.c{max-width:none;margin:12px 0 0}

/* Bitcoin payment page */
.payhead{margin-bottom:22px}
.payhead .kick{font-size:13px;color:var(--muted);letter-spacing:.04em}.payhead .kick b{color:var(--btc-text)}
.payhead h1{font-size:clamp(28px,3.6vw,42px);margin:6px 0 10px}
.payhead .lede{margin-bottom:0}
.paygrid{display:grid;grid-template-columns:minmax(0,1fr) 360px;gap:26px;align-items:start}
@media(max-width:960px){.paygrid{grid-template-columns:1fr}.paygrid .summary{position:static}}
.paybox{border:1px solid var(--line);border-radius:4px;background:var(--card);padding:24px;position:relative;overflow:hidden;box-shadow:var(--lift)}
.paybox::before{content:"";position:absolute;inset:0 0 auto 0;height:4px;background:var(--btc)}
.payrow{display:grid;grid-template-columns:250px minmax(0,1fr);gap:26px;align-items:start}
@media(max-width:640px){.payrow{grid-template-columns:1fr}.qrcol{max-width:300px;margin:0 auto;width:100%}}
.qr{background:var(--card);border:1px solid var(--line);border-radius:4px;padding:10px;aspect-ratio:1;display:grid;place-items:center;margin-bottom:12px}
.qr svg{width:100%;height:100%;display:block}
.qr .qrph{color:var(--muted);font-size:13px}
.pf .l{font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);font-weight:700;margin-bottom:6px}
.pf .v{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.pf .amt span{font-size:clamp(26px,3.4vw,34px);font-weight:800;color:var(--ink);letter-spacing:-.01em;font-variant-numeric:tabular-nums}
.pf .amt small{font-size:16px;font-weight:800;color:var(--btc-text)}
.pf .n{font-size:13px;color:var(--muted);margin-top:6px}
.pf .addr code{font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:14.5px;color:var(--ink);background:var(--paper);border:1px solid var(--line);border-radius:4px;padding:9px 11px;word-break:break-all;flex:1;min-width:0}
.copy{background:var(--card);border:1px solid var(--line);color:var(--ink);border-radius:4px;padding:7px 14px;font-size:13px;font-weight:700;cursor:pointer;white-space:nowrap}
.copy:hover{border-color:var(--btc);color:var(--btc-text)}
.hold{font-size:13.5px;color:var(--ink2);margin-top:16px}.hold b{color:var(--ink);font-variant-numeric:tabular-nums}
.watch{display:flex;align-items:center;gap:10px;font-size:13.5px;color:var(--teal);margin-top:14px;padding:11px 13px;border-radius:4px;background:var(--ok-soft);border:1px solid #2E4A3A}
.pulse{width:9px;height:9px;border-radius:50%;background:var(--teal);flex:none;box-shadow:0 0 0 0 rgba(12,133,132,.6);animation:pulse 1.8s infinite}
@keyframes pulse{70%{box-shadow:0 0 0 10px rgba(12,133,132,0)}100%{box-shadow:0 0 0 0 rgba(12,133,132,0)}}
.paytips{list-style:none;padding:0;margin:22px 0 0;display:grid;gap:9px;font-size:13.5px;color:var(--ink2)}
.paytips li{padding-left:22px;position:relative}.paytips b{color:var(--ink)}
.paytips li::before{content:"";position:absolute;left:5px;top:.6em;width:7px;height:7px;border-radius:50%;background:var(--btc)}
.txform{margin-top:20px;border-top:1px solid var(--hair);padding-top:14px}
.txform summary{cursor:pointer;font-size:14px;font-weight:700;color:var(--link)}
.txform label{display:block;font-size:13px;color:var(--muted);margin:12px 0 6px}
.txrow{display:flex;gap:10px;flex-wrap:wrap}
.txrow input{flex:1;min-width:220px;background:var(--card);border:1px solid var(--line2);border-radius:4px;padding:11px 13px;font-family:ui-monospace,Menlo,Consolas,monospace;font-size:13px}
.txrow input:focus{border-color:var(--indigo);outline:none}
.timeline{list-style:none;margin:0;padding:0;display:grid;gap:0}
.timeline li{position:relative;padding:0 0 22px 38px;display:grid;gap:2px}
.timeline li::before{content:"";position:absolute;left:0;top:1px;width:22px;height:22px;border-radius:50%;border:2px solid var(--line);background:var(--card)}
.timeline li::after{content:"";position:absolute;left:11px;top:26px;bottom:2px;width:2px;background:var(--line)}
.timeline li:last-child::after{display:none}
.timeline li.ok::before{background:var(--green);border-color:var(--green);box-shadow:inset 0 0 0 5px var(--green)}
.timeline li.ok::after{background:var(--green)}
.timeline li.now::before{border-color:var(--btc);animation:pulse 1.8s infinite}
.timeline b{color:var(--ink);font-size:15.5px}.timeline span{font-size:13.5px;color:var(--muted)}
.txbox{margin-top:8px;padding:14px;border-radius:4px;background:var(--paper);border:1px solid var(--line);display:grid;gap:6px}
.txbox .l{font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);font-weight:700}
.txbox code{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:12.5px;color:var(--ink);word-break:break-all}
.txbox a{color:var(--link);font-weight:700;font-size:14px;text-decoration:none}
.summary .n{font-size:12.5px;color:var(--muted);margin-top:10px}.summary .n a{color:var(--link)}

/* guide links on category, set, collection and FAQ pages */
.glinks{margin-top:8px}
.gchips{display:flex;flex-wrap:wrap;gap:10px}
.gchips a{border:1px solid var(--line);background:var(--card);border-radius:2px;padding:9px 16px;font-size:14px;font-weight:600;color:var(--ink);text-decoration:none}
.gchips a:hover{border-color:var(--indigo);color:var(--indigo)}

/* guide tools */
.pcheck{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:6px 0 12px}
.pcheck label{font-weight:800;color:var(--ink)}
.pcheck input{flex:1;min-width:220px;background:var(--card);border:1px solid var(--line2);border-radius:4px;padding:11px 16px;font-size:15px;color:var(--ink)}
.pcheck input:focus{border-color:var(--indigo);outline:none;box-shadow:0 0 0 3px rgba(229,83,61,.14)}
.pcheck span{font-size:13px;color:var(--muted)}
.tbl.pc .sk{font-weight:500}
.tplbox{display:grid;grid-template-columns:200px minmax(0,1fr);gap:22px;align-items:center;border:1px solid var(--line);border-radius:4px;background:var(--paper);padding:18px;margin:6px 0 20px}
.tplbox img{width:100%;height:auto;background:var(--card);border-radius:4px;border:1px solid var(--line)}
.tplbox b{color:var(--ink);font-size:17px}.tplbox p{margin:8px 0 0}
.prose .tplbox .btn{color:var(--ink);text-decoration:none;margin:4px 6px 0 0}.prose .tplbox .btn.g{color:var(--ink)}
@media(max-width:560px){.tplbox{grid-template-columns:1fr}.tplbox img{max-width:220px}}

/* Shipping & Returns */
.srhead h1{font-size:clamp(30px,4vw,46px)}
.srhead .lede{margin:12px 0 26px}
.srcards{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:40px}
@media(max-width:900px){.srcards{grid-template-columns:1fr 1fr}}
@media(max-width:520px){.srcards{gap:10px}.srcards>div{padding:14px}.srcards .ic{width:32px;height:32px}.srcards b{font-size:15px}}
.srcards>div{--c:var(--amber);border:1px solid color-mix(in srgb,var(--c) 22%,var(--bg));border-radius:4px;padding:18px;display:grid;gap:4px;
  background:color-mix(in srgb,var(--c) 6%,var(--card))}
.srcards .k2,.srcards .k3,.srcards .k4{--c:var(--indigo)}
.srcards .ic{width:38px;height:38px;border-radius:4px;display:grid;place-items:center;color:var(--c);background:color-mix(in srgb,var(--c) 14%,var(--card));margin-bottom:6px}
.srcards .ic svg{width:21px;height:21px}
.srcards b{color:var(--ink);font-size:16px}.srcards span:last-child{font-size:13.5px;color:var(--ink2)}
.srgrid{display:grid;grid-template-columns:230px minmax(0,1fr);gap:48px;align-items:start}
.srtoc{position:sticky;top:140px;border-left:2px solid var(--line);padding-left:16px}
.srtoc b{font-size:11.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--muted)}
.srtoc ol{list-style:none;margin:10px 0 0;padding:0;display:grid;gap:2px}
.srtoc a{display:block;padding:5px 0;font-size:14px;color:var(--ink2);text-decoration:none}
.srtoc a:hover{color:var(--indigo)}
@media(max-width:960px){
  .srgrid{grid-template-columns:1fr;gap:10px}
  .srtoc{position:static;border:none;padding:0;min-width:0}
  .srtoc ol{display:flex;gap:8px;overflow-x:auto;scrollbar-width:none;padding-bottom:6px}
  .srtoc a{white-space:nowrap;border:1px solid var(--line);border-radius:2px;padding:6px 12px;font-size:13px;background:var(--card)}
}
.prose.sr{max-width:780px}
.prose.sr h2{scroll-margin-top:140px;padding-top:8px}
.prose.sr h3{scroll-margin-top:140px}
.prose ol{margin:0 0 15px;padding:0;list-style:none;counter-reset:step}
.prose ol li{counter-increment:step;padding-left:40px;margin-bottom:12px;min-height:28px}
.prose ol li::before{content:counter(step);position:absolute;left:0;top:0;width:28px;height:28px;border-radius:4px;background:var(--tint);
  color:var(--indigo);font-weight:800;font-size:13px;display:grid;place-items:center}
.prose .tblwrap{overflow-x:auto;margin:0 0 16px}
.prose .tbl small{color:var(--muted);font-weight:500}
.prose .tbl .free{color:var(--green)}
.prose p.small{font-size:13.5px;color:var(--muted)}
.prose code{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.9em;color:var(--ink);background:var(--card2);padding:2px 6px;border-radius:4px;word-break:break-all}
.srcontact{margin-top:40px;border:1px solid var(--tint2);border-radius:4px;padding:20px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;
  background:var(--tint)}
.srcontact b{display:block;color:var(--ink);font-size:17px}.srcontact span{font-size:14px;color:var(--ink2)}
.srcontact .row2{display:flex;gap:10px;flex-wrap:wrap}
.prose .srcontact .btn{color:var(--ink);text-decoration:none}.prose .srcontact .btn.g{color:var(--ink)}
.prose a.btn{color:var(--ink);text-decoration:none}.prose a.btn.g{color:var(--ink)}.prose a.btn.gold{color:var(--ink)}

/* customer reviews */
.stars{color:var(--ink);letter-spacing:1px;font-size:15px;white-space:nowrap}.stars i{font-style:normal;color:#4A4740}
.revs{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:14px}
@media(max-width:900px){.revs{grid-template-columns:1fr 1fr}}@media(max-width:600px){.revs{grid-template-columns:1fr;gap:10px}}
.rev{border:1px solid var(--line);border-radius:4px;background:var(--card);padding:18px;display:flex;flex-direction:column;gap:8px}
.rev-top{display:flex;justify-content:space-between;align-items:center;gap:10px}
.rev .ver{font-size:12px;font-weight:650;color:var(--green)}
.rev h3{font-size:16px}
.rev p{font-size:14.5px;color:var(--ink2);line-height:1.6}
.rev-by{font-size:13px;color:var(--muted);margin-top:auto}.rev-by b{color:var(--ink)}
.rev-prod{font-size:13px;font-weight:600;color:var(--indigo);text-decoration:none}.rev-prod:hover{text-decoration:underline}
details.countries{border:1px solid var(--line);border-radius:4px;padding:12px 16px;margin:0 0 16px;background:var(--card)}
details.countries summary{cursor:pointer;font-weight:650;color:var(--ink)}
details.countries p{margin:10px 0 0;font-size:14px;line-height:1.8;color:var(--ink2)}
.pstars{display:inline-flex;gap:6px;align-items:center;font-size:13.5px;color:var(--ink2);text-decoration:none;margin:-4px 0 10px}.pstars:hover{color:var(--indigo)}
.revband{background:var(--paper);border-block:1px solid var(--line)}
.sechead p .stars{font-size:14px;vertical-align:-1px}

/* ================= layout system: white first, blue for actions, black for emphasis ================= */
body{font-size:15.5px;line-height:1.6}
h1,h2,h3{font-weight:750;letter-spacing:-.018em}
.wrap{width:min(1280px,calc(100% - 48px))}
@media(max-width:640px){.wrap{width:calc(100% - 28px)}}
section{padding:48px 0}
@media(max-width:640px){section{padding:28px 0}}

/* one height for everything you can tap */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;min-height:44px;border-radius:4px;padding:10px 20px;font-size:14.5px;font-weight:650;box-shadow:none}
.btn:hover{transform:none;box-shadow:none}
.btn.g{background:var(--card);color:var(--ink);box-shadow:inset 0 0 0 1px var(--line)}
.btn.g:hover{box-shadow:inset 0 0 0 1px var(--ink);color:var(--ink)}
.btn.wide{display:flex;width:100%}

/* header */
.strip .wrap{min-height:34px}
.bar{min-height:70px;gap:16px}
form.search input{height:44px;background:var(--paper);border:1px solid var(--line);border-right:0;border-radius:4px 0 0 4px}
form.search input:focus{background:var(--card)}
form.search button{height:44px;border-radius:0 4px 4px 0;font-weight:650}
select.pick{height:44px;border-radius:4px;font-weight:600}
.cartbtn{height:44px;border-radius:4px;padding:0 14px;font-weight:650}
.catbar .wrap{gap:0}
.catbar a{padding:12px 11px;font-size:14px;font-weight:500;color:var(--ink2)}
.catbar a.on{color:var(--ink);font-weight:650}.catbar a::after{background:var(--ink)}
.catbar a.hl{color:var(--indigo);font-weight:650}
@media(max-width:820px){.bar{gap:10px;padding-top:8px}form.search{margin-bottom:10px}}
@media(max-width:520px){
  .bar{min-height:54px;gap:8px}
  .brand svg.logo{width:34px;height:34px}.brand svg.word{height:14px}.brand .kj{display:none}
  form.search input,form.search button,select.pick,.cartbtn{height:40px}
  form.search input{font-size:15px}
  .catbar a{padding:11px 9px;font-size:13.5px}
}

/* section headings: title left, one "view all" link right */
.sechead{margin-bottom:18px;align-items:flex-end}
.sechead h2{font-size:clamp(20px,2.1vw,27px)}
.sechead p{font-size:14.5px;margin-top:6px}
.sechead>a{font-size:13.5px;font-weight:650;padding:8px 14px;border:1px solid var(--line);border-radius:2px;color:var(--ink);background:var(--card)}
.sechead>a:hover{border-color:var(--ink);text-decoration:none}
@media(max-width:640px){.sechead{gap:10px;margin-bottom:14px;flex-wrap:nowrap}.sechead>a{padding:6px 12px;font-size:12.5px;flex:none;max-width:50%;white-space:normal;text-align:center;line-height:1.3}.sechead>div{min-width:0;flex:1 1 auto}
  .pg-home .sechead p{display:none}.sechead>span{display:none}}

@media(max-width:1440px){.catbar a{padding:12px 9px;font-size:13.5px}}
/* hero */
.hero h1{font-size:clamp(28px,3.9vw,48px);letter-spacing:-.025em}
.hero .lede{font-size:17px;color:var(--ink2)}
.eyebrow span{border-radius:4px;font-weight:650}
.eyebrow span:first-child{background:var(--ink)}
@media(max-width:640px){
  .hero{padding:26px 0 30px}.hgrid{gap:22px}
  .hero h1{font-size:26px;margin-bottom:12px}
  .hero .lede{font-size:15px;margin-bottom:18px}
  .eyebrow{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;margin-bottom:16px}.eyebrow::-webkit-scrollbar{display:none}.eyebrow span{flex:none}
  .hero-cta{margin-bottom:20px;flex-wrap:nowrap}.hero-cta .btn{flex:1 1 auto;white-space:nowrap;padding:10px 14px;font-size:14px}
}

/* reassurance bar */
.trustbar .wrap>div{border-left-color:var(--ink)}
@media(max-width:640px){.trustbar{padding:14px 0}.trustbar .wrap{gap:10px 12px}.trustbar b{font-size:13.5px}.trustbar span{font-size:12px}}

/* category tiles: one row on desktop, tidy grid on phones */
.cats{grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px}
.cats a{border-radius:4px;padding:18px 16px}
.cats a::before{background:var(--indigo)}
.cats a:hover{transform:none;border-color:var(--ink);box-shadow:none}
.cats .n{color:var(--indigo);background:var(--tint)}
@media(max-width:640px){.cats{grid-template-columns:1fr 1fr;gap:8px}.cats a{padding:14px 12px}.cats a p{display:none}.cats h3{font-size:15px;margin:8px 0 0}}

/* chips rows scroll in one line on phones */
@media(max-width:640px){.chips{flex-wrap:nowrap;overflow-x:auto;scrollbar-width:none;padding-bottom:2px}.chips::-webkit-scrollbar{display:none}.chips a{flex:none}}

/* product grid: 4 / 3 / 2 columns */
.grid{grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
@media(max-width:1100px){.grid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:760px){.grid{grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}}
.card{border-radius:4px}
.card:hover{transform:none;border-color:var(--line2);box-shadow:0 10px 26px -18px rgba(0,0,0,0.82)}
.card .art{background:var(--card);border-bottom:1px solid var(--hair)}
.card .in{padding:12px 13px 8px;gap:5px}
.card h3{font-size:14px;font-weight:600;line-height:1.35;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.7em}
.card .meta{font-size:12px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.card .px .u{font-size:19px;font-weight:750}
.card .drop{font-size:12px}
.card form{padding:0 13px 13px;gap:8px}
.card .buyrow .btn{min-height:38px;padding:8px 10px;font-size:13.5px}
.card .step input{width:42px}
.flag{top:8px;left:8px;font-size:10px;padding:3px 8px;border-radius:4px}
@media(max-width:760px){
  .card .in{padding:10px 10px 6px;gap:4px}
  .card h3{font-size:13px}
  .card .px{gap:5px}.card .px .u{font-size:16.5px}.card .px .per,.card .px .w{font-size:11px}
  .card .drop{font-size:11.5px}
  .card form{padding:0 10px 10px}
  .card .tiers,.card .live,.card .step{display:none}
  .card .buyrow .btn{min-height:36px;font-size:13px}
}

/* view switch */
.listbar{display:flex;justify-content:flex-end;align-items:center;gap:10px;margin:0 0 12px}
.listbar .lb{font-size:13px;color:var(--muted)}
.viewsw{display:inline-flex;border:1px solid var(--line);border-radius:4px;overflow:hidden;background:var(--card)}
.viewsw button{display:inline-flex;align-items:center;gap:6px;height:36px;border:0;background:var(--card);padding:0 12px;font-size:13px;font-weight:600;color:var(--ink2);cursor:pointer}
.viewsw button+button{border-left:1px solid var(--line)}
.viewsw button[aria-pressed=true]{background:var(--ink);color:var(--on)}
.viewsw svg{width:15px;height:15px}
@media(max-width:520px){.viewsw button span{display:none}.viewsw button{padding:0 13px}}

/* Compact: 6 / 4 / 3 columns, just picture, name, price and Add */
html[data-view=compact] .pgrid{grid-template-columns:repeat(6,minmax(0,1fr));gap:10px}
@media(max-width:1100px){html[data-view=compact] .pgrid{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:760px){html[data-view=compact] .pgrid{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}}
html[data-view=compact] .pgrid .card .tiers,html[data-view=compact] .pgrid .card .live,html[data-view=compact] .pgrid .card .drop,
html[data-view=compact] .pgrid .card .meta,html[data-view=compact] .pgrid .card .step,html[data-view=compact] .pgrid .card .px .per,
html[data-view=compact] .pgrid .card .px .w,html[data-view=compact] .pgrid .card .flag{display:none}
html[data-view=compact] .pgrid .card .art img{padding:8px}
html[data-view=compact] .pgrid .card .in{padding:8px 9px 4px}
html[data-view=compact] .pgrid .card h3{font-size:12.5px}
html[data-view=compact] .pgrid .card .px .u{font-size:15px}
html[data-view=compact] .pgrid .card form{padding:0 9px 9px}
html[data-view=compact] .pgrid .card .buyrow .btn{min-height:32px;padding:5px;font-size:12.5px}
html[data-view=compact] .pgrid .card .ph span:first-child{font-size:18px}

/* List: a price list, one product per row */
html[data-view=list] .pgrid{grid-template-columns:1fr;gap:0;border:1px solid var(--line);border-radius:4px;overflow:hidden;background:var(--card)}
html[data-view=list] .pgrid .card{display:grid;grid-template-columns:92px minmax(0,1fr) auto;align-items:center;border:0;border-radius:0;border-bottom:1px solid var(--line)}
html[data-view=list] .pgrid .card:last-child{border-bottom:0}
html[data-view=list] .pgrid .card:hover{box-shadow:none;background:var(--paper)}
html[data-view=list] .pgrid .card .art{width:92px;height:92px;aspect-ratio:auto;border-bottom:0;border-right:1px solid var(--hair)}
html[data-view=list] .pgrid .card .art img{padding:8px}
html[data-view=list] .pgrid .card .flag,html[data-view=list] .pgrid .card .live{display:none}
html[data-view=list] .pgrid .card .ph span:first-child{font-size:14px;white-space:nowrap}
html[data-view=list] .pgrid .card .ph span+span,html[data-view=compact] .pgrid .card .ph span+span{display:none}
html[data-view=list] .pgrid .card .in{padding:10px 16px;gap:3px}
html[data-view=list] .pgrid .card h3{min-height:0;-webkit-line-clamp:1;font-size:14.5px}
html[data-view=list] .pgrid .card .px{margin-top:2px}
html[data-view=list] .pgrid .card form{display:flex;align-items:center;gap:12px;padding:10px 16px}
html[data-view=list] .pgrid .card .tiers{flex-wrap:nowrap}
html[data-view=list] .pgrid .card .buyrow .btn{min-width:84px}
@media(max-width:1000px){html[data-view=list] .pgrid .card .tiers{display:none}}
@media(max-width:760px){
  html[data-view=list] .pgrid .card{grid-template-columns:76px minmax(0,1fr)}
  html[data-view=list] .pgrid .card .art{width:76px;height:76px;grid-row:span 2;align-self:start}
  html[data-view=list] .pgrid .card .in{padding:9px 12px 0}
  html[data-view=list] .pgrid .card h3{-webkit-line-clamp:2;font-size:13.5px}
  html[data-view=list] .pgrid .card .drop{display:none}
  html[data-view=list] .pgrid .card form{grid-column:2;padding:6px 12px 10px}
  html[data-view=list] .pgrid .card .buyrow .btn{min-height:34px}
}

/* product page */
.buybox{background:var(--card);border-color:var(--line)}
.ladder{border-radius:4px}
.ladder .row.on{background:var(--tint);box-shadow:inset 3px 0 0 var(--ink)}
.trustline span{border-radius:4px}

/* filters line up in a grid */
.filters{display:grid;grid-template-columns:repeat(auto-fill,minmax(165px,1fr));gap:10px 12px;align-items:end;border-radius:4px;background:var(--paper)}
.filters select,.filters input{height:42px;border-radius:4px}
.filters .fbtns .btn{min-height:42px;padding:8px 16px}
@media(max-width:560px){.filters{grid-template-columns:1fr 1fr}.filters label.price{grid-column:1 / -1}.filters .fbtns{grid-column:1 / -1}.filters .fbtns .btn{flex:1}}
.quick a[aria-current]{background:var(--ink);border-color:var(--ink)}

/* readable long text */
.prose{font-size:16.5px;line-height:1.78;color:var(--ink2);max-width:72ch}
.prose h2{font-size:clamp(20px,2.2vw,26px);margin:36px 0 10px;color:var(--ink)}
.prose h3{font-size:18px;margin:24px 0 6px}
.prose li::before{background:var(--ink)}
.pg-home .prose{margin-inline:auto}
@media(max-width:640px){.prose{font-size:16px;line-height:1.72}}

/* home: guides, steps and feature band */
.gcards a,.tiles a,.steps>div,.panel,.spec,.summary,fieldset{border-radius:4px}
.gcards a:hover,.tiles a:hover{transform:none;border-color:var(--ink);box-shadow:none}
.deep{background:var(--paper);border-block:1px solid var(--line)}
.kicker{background:var(--indigo)}
@media(max-width:640px){
  .steps{grid-template-columns:1fr 1fr;gap:10px}.steps>div{padding:14px}.steps h3{font-size:15px}.steps p{font-size:13px}.steps .n{width:30px;height:30px;font-size:14px;margin-bottom:8px}
  .gcards{grid-template-columns:1fr;gap:8px}.gcards a{padding:14px 16px}.gcards p{display:none}.gcards h3{font-size:15.5px}
  .tiles{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
}

/* footer: two columns on phones */
@media(max-width:860px){.fg{grid-template-columns:1fr 1fr;gap:24px 18px}.fg>div:first-child{grid-column:1 / -1}}
@media(max-width:520px){footer.site{padding:36px 0 24px}.popular{font-size:12.5px}}


/* brand menu: drop-down panels on desktop, one swipeable row on phones */
.catbar{position:relative}
.catbar .mi{display:flex}
.catbar a.top{display:inline-flex;align-items:center;gap:5px}
.catbar a.top svg{width:9px;height:9px;opacity:.55;transition:transform .15s}
.catbar .mm{display:none;position:absolute;left:0;right:0;top:100%;background:var(--card);border-top:1px solid var(--line);border-bottom:1px solid var(--line);
  box-shadow:0 28px 40px -30px rgba(0,0,0,0.95);z-index:90}
.catbar .mm-in{width:min(1280px,calc(100% - 48px));margin:0 auto;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:28px;padding:24px 0 28px}
.catbar .mm b{display:block;font-size:11.5px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:8px}
.catbar .mm ul{list-style:none;margin:0;padding:0;display:grid;gap:2px}
.catbar .mm a{display:block;padding:6px 0;font-size:14.5px;font-weight:500;color:var(--ink);white-space:normal}
.catbar .mm a::after{display:none}
.catbar .mm ul a:hover{color:var(--indigo)}
.catbar .mm-cta{grid-column:-2;background:var(--paper);border:1px solid var(--line);border-radius:4px;padding:18px}
.catbar .mm-cta b{color:var(--ink);text-transform:none;letter-spacing:0;font-size:15px}
.catbar .mm-cta p{font-size:13.5px;color:var(--ink2);margin:0 0 12px}
.catbar .mm-cta .btn{display:inline-flex;padding:8px 16px;min-height:38px;color:var(--ink);font-size:13.5px}
@media(min-width:1024px){
  .catbar .wrap{overflow:visible}
  .catbar .mi.has:hover>.mm,.catbar .mi.has:focus-within>.mm{display:block}
  .catbar .mi.has:hover>a.top svg{transform:rotate(180deg)}
}
@media(max-width:1023px){.catbar .mm{display:none!important}.catbar a.top svg{display:none}}
@media (prefers-reduced-motion:reduce){*{transition:none!important;animation:none!important}}

/* ---------- home page: calm rhythm, one grid, light product rows ---------- */
.hsec{padding:56px 0}
.hsec.alt{background:var(--paper);border-block:1px solid var(--hair)}
.hsec .sechead{margin-bottom:22px}
.mrail{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:14px}
.mcard{background:var(--card);border:1px solid var(--line);border-radius:4px;overflow:hidden;display:flex;flex-direction:column;transition:border-color .15s,box-shadow .15s}
.mcard:hover{border-color:color-mix(in srgb,var(--indigo) 40%,var(--line));box-shadow:var(--lift)}
.mcard .art{aspect-ratio:1/1;position:relative;display:block;background:var(--paper);border-bottom:1px solid var(--hair);text-decoration:none}
.mcard .art{overflow:hidden}
.mcard .art img{position:absolute;inset:0;width:100%;height:100%;object-fit:contain;padding:10px;mix-blend-mode:multiply}
.mcard .ph span:first-child{font-size:20px}.mcard .ph span+span{font-size:11.5px}
.mcard .in{padding:11px 12px 4px;display:flex;flex-direction:column;gap:5px;flex:1}
.mcard .meta{font-size:11.5px;color:var(--muted)}
.mcard h3{font-size:13.5px;line-height:1.35;font-weight:650;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;min-height:2.7em}
.mcard h3 a{text-decoration:none;color:var(--ink)}.mcard h3 a:hover{color:var(--indigo)}
.mcard .px{display:flex;align-items:baseline;gap:5px;margin-top:auto}
.mcard .px b{font-size:17px;font-weight:800;color:var(--ink);letter-spacing:-.01em}.mcard .px span{font-size:11.5px;color:var(--muted)}
.mcard .best{font-size:12px;color:var(--green);font-weight:650}
.mcard form{padding:8px 12px 12px}
.mcard .btn{width:100%;min-height:36px;padding:6px 10px;font-size:13.5px}
.mcard .flag{top:8px;left:8px}
.hcontent{display:grid;grid-template-columns:minmax(0,1.65fr) minmax(0,1fr);align-items:start;gap:48px}
.hprose{max-width:none}
.hprose h2{font-size:clamp(22px,2.4vw,28px);margin:0 0 12px}.hprose h2~h2{margin-top:30px}
.hprose h3{font-size:17px;margin:20px 0 6px}
.hprose p,.hprose li{font-size:16px;line-height:1.7;color:var(--ink2)}
.hlinks{display:flex;gap:10px;flex-wrap:wrap;margin-top:24px}
.hcontent .spec{position:sticky;top:90px}
.spec .spech{font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);padding:14px 16px;border-bottom:1px solid var(--line);background:var(--paper)}
.hfaq{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.65fr);align-items:start;gap:48px}
.hfaq h2{font-size:clamp(22px,2.4vw,28px);margin-bottom:10px}.hfaq .sub{color:var(--ink2);font-size:15.5px;line-height:1.6;margin-bottom:18px}
.faqlist details{border:1px solid var(--line);border-radius:4px;background:var(--card);margin-bottom:10px}
.faqlist summary{cursor:pointer;list-style:none;padding:15px 44px 15px 18px;font-weight:700;font-size:15.5px;color:var(--ink);position:relative}
.faqlist summary::-webkit-details-marker{display:none}
.faqlist summary::after{content:"+";position:absolute;right:18px;top:50%;transform:translateY(-50%);font-size:20px;font-weight:500;color:var(--muted)}
.faqlist details[open] summary::after{content:"−"}
.faqlist details>div{padding:0 18px 16px;font-size:15px;line-height:1.65;color:var(--ink2)}
.faqlist details>div p+p{margin-top:8px}
@media(max-width:1100px){.mrail{grid-template-columns:repeat(4,minmax(0,1fr))}.mrail .mcard:nth-child(n+5){display:none}}
@media(max-width:860px){.hcontent,.hfaq{grid-template-columns:1fr;gap:28px}.hcontent .spec{position:static}}
@media(max-width:760px){
  .hsec{padding:38px 0}
  .mrail{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;scroll-padding-inline:calc(50vw - 50%);gap:10px;margin-inline:calc(50% - 50vw);padding:2px calc(50vw - 50%) 8px;scrollbar-width:none}
  .mrail::-webkit-scrollbar{display:none}
  .mrail .mcard,.mrail .mcard:nth-child(n+5){display:flex;flex:0 0 44%;scroll-snap-align:start}
  .feature .fbox{display:none}
  .hprose p,.hprose li{font-size:15.5px}
}

/* Lenis smooth scroll: its recommended CSS, from assets/vendor */
<?= @file_get_contents(FK_ROOT.'/assets/vendor/lenis.css') ?>

/* ================= 2026-12 redesign: header, menu panel, depth ================= */
/* fonts (assets/fonts, SIL Open Font License): Shippori Mincho for headlines, Zen Kaku Gothic New for text, IBM Plex Mono
   for prices. Latin files plus small Japanese files cut to the characters the site uses (their unicode-range lists them). */
@font-face{font-family:"Shippori Mincho";src:url("assets/fonts/shippori-mincho-600-latin.woff2") format("woff2");font-weight:500 800;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Shippori Mincho";src:url("assets/fonts/shippori-mincho-600-jp.woff2") format("woff2");font-weight:500 800;font-style:normal;font-display:swap;unicode-range:U+3000-3002,U+300C-300D,U+3012,U+301C,U+3042,U+3044,U+3048,U+304A-304D,U+304F,U+3051,U+3053-3055,U+3057-305B,U+305D,U+305F-3061,U+3063-306B,U+306E-3070,U+3072-3073,U+3078,U+307B,U+307E-3082,U+3084,U+3088-308C,U+308F,U+3092-3093,U+30A2-30A4,U+30A6-30A8,U+30AA-30AD,U+30AF-30B1,U+30B5,U+30B7-30BB,U+30BF-30C0,U+30C3,U+30C8-30CA,U+30CD,U+30D1,U+30D5-30D7,U+30DA,U+30DD-30DF,U+30E1,U+30E3,U+30E5,U+30E7,U+30E9-30ED,U+30EF,U+30F3,U+30FB-30FC,U+4E00-4E01,U+4E0A-4E0B,U+4E0D,U+4E45,U+4E88,U+4E8B,U+4EA4,U+4EAC,U+4EBA,U+4ED5,U+4ED8,U+4EE3,U+4EE5,U+4EF6,U+4EFB,U+4F1A,U+4F4D,U+4F8B,U+4FA1,U+4FBF,U+4FDD,U+4FE1,U+5024,U+5148,U+5165,U+5168,U+516C,U+5185,U+518D,U+5199,U+51FA,U+5224-5225,U+5229,U+5230,U+5236,U+524D,U+5272,U+52A0,U+52B9,U+52D5,U+5305,U+533A,U+5343,U+5358,U+5378,U+53D6-53D7,U+53F7,U+5404,U+5408,U+540C-540D,U+542B,U+543E,U+54C1,U+5546,U+554F,U+55B6,U+56FD,U+5728,U+5730,U+57FA,U+5831,U+5834,U+58F2,U+5916,U+591A,U+5927,U+5931,U+5B9A-5B9B,U+5BA2,U+5C01,U+5C0F,U+5C4A,U+5C71,U+5C90,U+5E02,U+5E38,U+5E74,U+5E81,U+5E97,U+5EAB,U+5F0F,U+5F15,U+5F35,U+5F53,U+5F85,U+5F8B-5F8C,U+5FC5,U+5FDC,U+60C5,U+6240,U+624B,U+6255,U+627F,U+62C5,U+62E0-62E1,U+62EC,U+63DB,U+640D,U+6483,U+652F,U+653E,U+6570,U+6587,U+6599,U+65AD,U+65B0,U+65B9,U+65E5,U+65E9,U+6642,U+6697,U+66F4,U+66F8,U+66FF-6700,U+6708-6709,U+671F,U+672A,U+672C,U+6761,U+6771,U+682A,U+683C,U+6848,U+696D,U+6982,U+69D8,U+6B21,U+6B63,U+6B69,U+6C42,U+6C7A,U+6CBB,U+6CD5,U+6CE2,U+6CE8,U+6D41,U+6DFB,U+6E08,U+6E21,U+6EDE,U+70B9,U+7121,U+7248,U+7269,U+7279,U+751F,U+7523,U+7528,U+7530,U+7533,U+753A-753B,U+756A,U+7570,U+767A,U+767D,U+76EE,U+76F4,U+770C,U+771F,U+7740,U+7834,U+78BA,U+793A,U+793E,U+795E,U+7A0E,U+7A2E,U+7ACB,U+7B2C,U+7B54,U+7B97,U+7C73,U+7D04,U+7D0B,U+7D0D,U+7D1B,U+7D42,U+7D61,U+7D71,U+7D9A,U+8005,U+82F1,U+8377,U+8535,U+884C,U+885D,U+8868,U+88C5,U+8981,U+898B,U+898F,U+89A7,U+89E3,U+8A18,U+8A2D,U+8A3C,U+8A71,U+8A73,U+8A8D,U+8A9E,U+8AA4,U+8ACB,U+8AFE,U+8CA0,U+8CA8-8CA9,U+8CAC,U+8CC7,U+8DB3,U+8F09,U+8F38,U+8FBC,U+8FD4,U+9001,U+901A,U+9023,U+9045,U+904B,U+9069,U+9078,U+90F5,U+90FD,U+914D,U+91CD,U+91CF,U+91D1,U+9280,U+958B,U+9593,U+95A2,U+961C,U+9650,U+969B,U+96FB,U+9762,U+9805,U+984D,U+985E,U+9F13,U+FF08-FF09,U+FF1A}
@font-face{font-family:"Zen Kaku Gothic New";src:url("assets/fonts/zen-kaku-gothic-new-400-latin.woff2") format("woff2");font-weight:400;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Zen Kaku Gothic New";src:url("assets/fonts/zen-kaku-gothic-new-500-latin.woff2") format("woff2");font-weight:500 600;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Zen Kaku Gothic New";src:url("assets/fonts/zen-kaku-gothic-new-700-latin.woff2") format("woff2");font-weight:700 900;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"Zen Kaku Gothic New";src:url("assets/fonts/zen-kaku-gothic-new-500-jp.woff2") format("woff2");font-weight:400 900;font-style:normal;font-display:swap;unicode-range:U+3000-3002,U+300C-300D,U+3012,U+301C,U+3042,U+3044,U+3048,U+304A-304D,U+304F,U+3051,U+3053-3055,U+3057-305B,U+305D,U+305F-3061,U+3063-306B,U+306E-3070,U+3072-3073,U+3078,U+307B,U+307E-3082,U+3084,U+3088-308C,U+308F,U+3092-3093,U+30A2-30A4,U+30A6-30A8,U+30AA-30AD,U+30AF-30B1,U+30B5,U+30B7-30BB,U+30BF-30C0,U+30C3,U+30C8-30CA,U+30CD,U+30D1,U+30D5-30D7,U+30DA,U+30DD-30DF,U+30E1,U+30E3,U+30E5,U+30E7,U+30E9-30ED,U+30EF,U+30F3,U+30FB-30FC,U+4E00-4E01,U+4E0A-4E0B,U+4E0D,U+4E45,U+4E88,U+4E8B,U+4EA4,U+4EAC,U+4EBA,U+4ED5,U+4ED8,U+4EE3,U+4EE5,U+4EF6,U+4EFB,U+4F1A,U+4F4D,U+4F8B,U+4FA1,U+4FBF,U+4FDD,U+4FE1,U+5024,U+5148,U+5165,U+5168,U+516C,U+5185,U+518D,U+5199,U+51FA,U+5224-5225,U+5229,U+5230,U+5236,U+524D,U+5272,U+52A0,U+52B9,U+52D5,U+5305,U+533A,U+5343,U+5358,U+5378,U+53D6-53D7,U+53F7,U+5404,U+5408,U+540C-540D,U+542B,U+543E,U+54C1,U+5546,U+554F,U+55B6,U+56FD,U+5728,U+5730,U+57FA,U+5831,U+5834,U+58F2,U+5916,U+591A,U+5927,U+5931,U+5B9A-5B9B,U+5BA2,U+5C01,U+5C0F,U+5C4A,U+5C71,U+5C90,U+5E02,U+5E38,U+5E74,U+5E81,U+5E97,U+5EAB,U+5F0F,U+5F15,U+5F35,U+5F53,U+5F85,U+5F8B-5F8C,U+5FC5,U+5FDC,U+60C5,U+6240,U+624B,U+6255,U+627F,U+62C5,U+62E0-62E1,U+62EC,U+63DB,U+640D,U+6483,U+652F,U+653E,U+6570,U+6587,U+6599,U+65AD,U+65B0,U+65B9,U+65E5,U+65E9,U+6642,U+6697,U+66F4,U+66F8,U+66FF-6700,U+6708-6709,U+671F,U+672A,U+672C,U+6761,U+6771,U+682A,U+683C,U+6848,U+696D,U+6982,U+69D8,U+6B21,U+6B63,U+6B69,U+6C42,U+6C7A,U+6CBB,U+6CD5,U+6CE2,U+6CE8,U+6D41,U+6DFB,U+6E08,U+6E21,U+6EDE,U+70B9,U+7121,U+7248,U+7269,U+7279,U+751F,U+7523,U+7528,U+7530,U+7533,U+753A-753B,U+756A,U+7570,U+767A,U+767D,U+76EE,U+76F4,U+770C,U+771F,U+7740,U+7834,U+78BA,U+793A,U+793E,U+795E,U+7A0E,U+7A2E,U+7ACB,U+7B2C,U+7B54,U+7B97,U+7C73,U+7D04,U+7D0B,U+7D0D,U+7D1B,U+7D42,U+7D61,U+7D71,U+7D9A,U+8005,U+82F1,U+8377,U+8535,U+884C,U+885D,U+8868,U+88C5,U+8981,U+898B,U+898F,U+89A7,U+89E3,U+8A18,U+8A2D,U+8A3C,U+8A71,U+8A73,U+8A8D,U+8A9E,U+8AA4,U+8ACB,U+8AFE,U+8CA0,U+8CA8-8CA9,U+8CAC,U+8CC7,U+8DB3,U+8F09,U+8F38,U+8FBC,U+8FD4,U+9001,U+901A,U+9023,U+9045,U+904B,U+9069,U+9078,U+90F5,U+90FD,U+914D,U+91CD,U+91CF,U+91D1,U+9280,U+958B,U+9593,U+95A2,U+961C,U+9650,U+969B,U+96FB,U+9762,U+9805,U+984D,U+985E,U+9F13,U+FF08-FF09,U+FF1A}
@font-face{font-family:"IBM Plex Mono";src:url("assets/fonts/ibm-plex-mono-400-latin.woff2") format("woff2");font-weight:400;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
@font-face{font-family:"IBM Plex Mono";src:url("assets/fonts/ibm-plex-mono-500-latin.woff2") format("woff2");font-weight:500 800;font-style:normal;font-display:swap;unicode-range:U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD}
:root{
  --display:"Shippori Mincho","Hiragino Mincho ProN","Yu Mincho",Georgia,serif;
  --d1:0 0 0 1px var(--line);
  --d2:0 0 0 1px rgba(212,179,111,.35),0 24px 48px -24px rgba(0,0,0,.95);
  --d3:0 0 0 1px rgba(212,179,111,.45),0 40px 80px -36px rgba(0,0,0,1),0 18px 36px -24px rgba(229,83,61,.25);
  --ease:cubic-bezier(.2,.8,.2,1);
}
h1,h2,.sechead h2{font-family:var(--display);letter-spacing:-.025em}
h1{font-weight:750}

/* menu button: only when the menu row is folded away */
.menubtn{display:none;flex:none;width:44px;height:44px;place-items:center;border-radius:4px;border:1px solid var(--line);background:var(--card);color:var(--ink);cursor:pointer;
  transition:border-color .15s,background .15s}
.menubtn:hover{border-color:var(--ink)}
.menubtn:active{background:var(--card2)}
.catbar .mm b a{display:inline;padding:0;font-size:inherit;font-weight:inherit;color:inherit;text-decoration:none}
.catbar .mm b a:hover{color:var(--indigo)}
.catbar .mm.wide .mm-in{grid-template-columns:none;grid-auto-flow:column;grid-auto-columns:minmax(0,1fr);gap:20px;padding-top:22px}
.catbar .mm.wide ul a{font-size:13.5px;padding:5px 0;line-height:1.35}
.catbar .mm.wide ul li:last-child a[href*="series"]{font-weight:700;color:var(--indigo)}
.catbar .mm{transform-origin:top center}
@media(min-width:1024px){
  .catbar .mi.has:hover>.mm,.catbar .mi.has:focus-within>.mm{animation:mmIn .18s var(--ease)}
}
@keyframes mmIn{from{opacity:0;transform:translateY(-6px)}to{opacity:1;transform:none}}

/* phones and tablets: the menu row becomes the menu panel */
@media(max-width:1023px){
  .menubtn{display:grid}
  .catbar{display:none}
  .bar{gap:10px}
  .brand .kj .x{display:none}
}
@media(min-width:1024px) and (max-width:1180px){
  .catbar a{padding:12px 7px;font-size:13.5px}
  .catbar .mi:first-child{display:none}
}
@media(max-width:1023px) and (min-width:821px){form.search{max-width:none}}

dialog.drawer{position:fixed;inset:0 auto 0 0;width:min(88vw,390px);max-width:none;height:100%;max-height:none;margin:0;padding:0;border:0;
  background:var(--card);color:var(--ink);box-shadow:24px 0 60px -20px rgba(0,0,0,0.94);overflow-y:auto;overscroll-behavior:contain;
  transition:transform .3s var(--ease)}
dialog.drawer[open]{display:flex;flex-direction:column;transform:none}
@starting-style{dialog.drawer[open]{transform:translateX(-100%)}}
dialog.drawer::backdrop{background:rgba(0,0,0,0.95);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px)}
html:has(dialog.drawer[open]){overflow:hidden}
.dr-head{display:flex;align-items:center;justify-content:space-between;padding:10px 10px 10px 20px;border-bottom:1px solid var(--line);position:sticky;top:0;background:var(--card);z-index:2}
.dr-t{font-family:var(--display);font-weight:750;font-size:19px}
.dr-x{width:44px;height:44px;display:grid;place-items:center;border:0;background:transparent;border-radius:4px;cursor:pointer;color:var(--ink)}
.dr-x:hover{background:var(--card2)}
form.search.dr-search{margin:14px 16px 6px;max-width:none;flex:none;order:0}
.dr-search input{min-height:46px;font-size:16px}
.dr-nav{display:flex;flex-direction:column;padding:6px 0 10px;flex:1}
.dr-top{display:flex;align-items:center;justify-content:space-between;min-height:52px;padding:0 20px;font-size:16.5px;font-weight:650;color:var(--ink);text-decoration:none;
  border-bottom:1px solid var(--hair);cursor:pointer;list-style:none}
.dr-top::-webkit-details-marker{display:none}
.dr-top.on{color:var(--indigo)}
summary.dr-top::after{content:"";width:9px;height:9px;border-right:2px solid var(--muted);border-bottom:2px solid var(--muted);transform:rotate(45deg) translate(-2px,-2px);transition:transform .2s var(--ease)}
details[open]>summary.dr-top::after{transform:rotate(225deg) translate(-2px,-2px)}
details[open]>summary.dr-top{border-bottom-color:transparent}
.dr-sub{padding:2px 20px 16px;border-bottom:1px solid var(--hair);background:linear-gradient(180deg,var(--card),var(--paper))}
.dr-all{display:inline-flex;align-items:center;min-height:40px;font-weight:700;color:var(--indigo);text-decoration:none;font-size:15px}
.dr-col{padding-top:10px}
.dr-col b{display:block;font-size:11.5px;font-weight:800;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin:4px 0 2px}
.dr-col a{display:flex;align-items:center;min-height:42px;font-size:15px;color:var(--ink2);text-decoration:none;border-bottom:1px solid var(--hair)}
.dr-col a:last-child{border-bottom:0}
.dr-col a:hover,.dr-top:hover{color:var(--indigo)}
.dr-foot{display:grid;grid-template-columns:1fr 1fr;gap:6px;padding:14px 16px calc(18px + env(safe-area-inset-bottom));background:var(--paper);border-top:1px solid var(--line)}
.dr-foot a{display:flex;align-items:center;min-height:44px;padding:0 12px;border-radius:4px;background:var(--card);border:1px solid var(--line);font-size:14px;font-weight:600;color:var(--ink);text-decoration:none}
.dr-foot a:hover{border-color:var(--ink)}
@media (prefers-reduced-motion:reduce){dialog.drawer{transition:none}}

/* ---------- home: hero, with the 30th Celebration box and pack in 3D ---------- */
.hero{padding:64px 0 72px;background:radial-gradient(1100px 520px at 88% -12%,var(--tint) 0%,rgba(225,233,255,0) 62%),linear-gradient(180deg,var(--card2) 0%,var(--card) 100%)}
.hero::before{display:none}
.hgrid{gap:64px}
.hero h1{font-size:clamp(32px,4.1vw,54px);line-height:1.06}
.stage{position:relative;width:100%;max-width:580px;justify-self:end}
.st-rest{transform-style:preserve-3d;transform:perspective(2000px) rotateY(-7deg) rotateX(3deg)}
.st-in{position:relative;aspect-ratio:1/.86;transform-style:preserve-3d;will-change:transform}
/* a soft blue disc behind, and a shadow on the floor under the box */
.st-in::before{content:"";position:absolute;inset:4% 2% 8% 10%;border-radius:50%;transform:translateZ(-80px);
  background:radial-gradient(closest-side,rgba(229,83,61,.16),rgba(229,83,61,.06) 60%,rgba(229,83,61,0))}
.st-floor{position:absolute;left:24%;right:6%;bottom:13%;height:12%;border-radius:50%;transform:translateZ(-30px);
  background:radial-gradient(closest-side,rgba(0,0,0,0.77),rgba(11,15,25,0))}
.st-etb,.st-pack{position:absolute;display:block;transition:translate .5s var(--ease)}
.st-etb img,.st-pack img{width:100%;height:auto}
.st-etb{width:70%;right:6%;top:6%;transform:translateZ(0);filter:drop-shadow(0 24px 30px rgba(0,0,0,0.63)) drop-shadow(0 4px 6px rgba(0,0,0,0.29))}
.st-pack{width:26%;left:4%;bottom:9%;transform:rotate(-7deg) translateZ(36px);border-radius:4px;
  filter:drop-shadow(0 18px 22px rgba(0,0,0,0.82)) drop-shadow(0 3px 4px rgba(0,0,0,0.39));animation:stFloat 6s ease-in-out infinite}
.st-pack img{border-radius:4px}
.st-etb:hover{translate:0 -6px}
.st-etb:focus-visible,.st-pack:focus-visible{outline:3px solid var(--indigo);outline-offset:6px;border-radius:4px}
@keyframes stFloat{0%,100%{translate:0 0}50%{translate:0 -8px}}
.st-price{position:absolute;right:3%;bottom:3%;width:min(50%,240px);transform:translateZ(48px);display:flex;flex-direction:column;gap:8px;padding:16px 16px 14px;
  border-radius:4px;background:rgba(10,10,11,.96);border:1px solid rgba(0,0,0,0.24);box-shadow:var(--d3);color:var(--ink);text-decoration:none;
  backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);transition:box-shadow .25s,translate .3s var(--ease)}
.st-price:hover{translate:0 -3px}
.st-price:focus-visible{outline:3px solid var(--indigo);outline-offset:4px}
.sp-k{font-size:11.5px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--indigo)}
.sp-from{font-size:13px;color:var(--muted);line-height:1.2}
.sp-from b{font-size:22px;font-weight:800;letter-spacing:-.02em;color:var(--ink);margin-right:2px}
.sp-rows{display:grid;grid-auto-flow:column;grid-auto-columns:minmax(0,1fr);gap:4px;font-size:12px;font-weight:700;font-variant-numeric:tabular-nums}
.sp-rows span{display:flex;flex-direction:column;align-items:center;padding:6px 2px;border-radius:4px;background:var(--paper);border:1px solid var(--hair);white-space:nowrap}
.sp-rows i{font-style:normal;font-size:11px;font-weight:700;color:var(--muted)}
.sp-rows span:last-child{background:var(--tint);border-color:var(--tint2);color:var(--indigo)}
.sp-go{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:750;color:var(--indigo)}
.sp-go svg{width:15px;height:15px;transition:transform .25s var(--ease)}
.st-price:hover .sp-go svg{transform:translateX(3px)}
@media(max-width:960px){.stage{justify-self:center;max-width:520px}}
@media(max-width:640px){
  .hero{padding:26px 0 34px}
  .stage{max-width:420px}
  .st-rest{transform:perspective(1600px) rotateY(-5deg) rotateX(2deg)}
  .st-price{width:58%;padding:12px 12px 11px;gap:6px;border-radius:4px}
  .sp-from b{font-size:18px}
  .sp-rows{font-size:11px}.sp-rows span{padding:5px 1px}.sp-rows i{font-size:10px}
  .sp-go{display:none}
}
@media(prefers-reduced-motion:reduce){.st-pack{animation:none}.st-etb,.st-price{transition:none}.st-etb:hover,.st-price:hover{translate:none}}

/* ---------- home: shop by brand, six equal cards ---------- */
.brands{padding-top:68px}
.bgrid{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:24px}
.bcard{position:relative;display:flex;flex-direction:column;min-width:0;background:var(--card);border:1px solid var(--line);border-radius:4px;overflow:hidden;
  transition:border-color .25s,box-shadow .3s var(--ease),translate .3s var(--ease)}
.bcard:hover{border-color:var(--line2);box-shadow:var(--d2);translate:0 -3px}
.bc-ph{position:relative;aspect-ratio:4/3;background:var(--card2);overflow:hidden}
.bc-ph img{position:absolute;inset:0;box-sizing:border-box;width:100%;height:100%;padding:28px;object-fit:contain;mix-blend-mode:multiply;transition:transform .5s var(--ease)}
.bcard:hover .bc-ph img{transform:scale(1.04)}
.bc-body{display:flex;flex-direction:column;flex:1;padding:20px 22px 22px}
.bcard h3{font-family:var(--display);font-size:19px;font-weight:750;letter-spacing:-.02em;margin:0;color:var(--ink)}
.bcard h3 a{color:inherit;text-decoration:none}
.bcard h3 a::after{content:"";position:absolute;inset:0;z-index:1;border-radius:4px}
.bcard h3 a:focus-visible{outline:none}
.bcard h3 a:focus-visible::after{outline:3px solid var(--indigo);outline-offset:3px}
.bcard p{margin:6px 0 18px;font-size:14.5px;line-height:1.5;color:var(--ink2)}
.bc-foot{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-top:auto;padding-top:16px;border-top:1px solid var(--hair);font-size:13.5px;color:var(--muted);font-weight:600}
.bc-go{display:inline-flex;align-items:center;gap:6px;color:var(--indigo);font-weight:700}
.bc-go svg{width:16px;height:16px;transition:transform .3s var(--ease)}
.bcard:hover .bc-go svg{transform:translateX(3px)}
@media(max-width:1023px){
  .bgrid{grid-template-columns:repeat(2,minmax(0,1fr));gap:16px}
}
@media(max-width:560px){
  .brands{padding-top:40px}
  .bgrid{grid-template-columns:1fr;gap:10px}
  .bcard{flex-direction:row;align-items:stretch;min-height:116px;border-radius:4px}
  .bcard h3 a::after{border-radius:4px}
  .bc-ph{flex:none;width:104px;aspect-ratio:auto}.bc-ph img{padding:10px}
  .bc-body{padding:12px 16px;min-width:0;justify-content:center}
  .bcard h3{font-size:16px}
  .bcard p{font-size:13px;margin:2px 0 0}
  .bc-foot{border-top:0;padding-top:0;margin-top:6px;font-size:12.5px}
  .st-pack{left:7%}
}

/* ---------- home: shop by product type, small equal cards ---------- */
.types{padding-top:56px}
.tgrid{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:16px}
.tcard{position:relative;display:flex;flex-direction:column;min-width:0;background:var(--card);border:1px solid var(--line);border-radius:4px;padding:10px 10px 14px;
  transition:border-color .25s,box-shadow .3s var(--ease),translate .3s var(--ease)}
.tcard:hover{border-color:var(--line2);box-shadow:var(--d2);translate:0 -2px}
.tc-ph{position:relative;aspect-ratio:1;border-radius:4px;background:var(--card2);overflow:hidden;margin-bottom:12px}
.tc-ph img{position:absolute;inset:0;box-sizing:border-box;width:100%;height:100%;padding:12px;object-fit:contain;mix-blend-mode:multiply;transition:transform .5s var(--ease)}
.tcard:hover .tc-ph img{transform:scale(1.05)}
.tcard h3{font-family:var(--display);font-size:16px;font-weight:700;letter-spacing:-.01em;line-height:1.25;margin:0 4px;color:var(--ink)}
.tcard h3 a{color:inherit;text-decoration:none}
.tcard h3 a::after{content:"";position:absolute;inset:0;z-index:1;border-radius:4px}
.tcard h3 a:focus-visible{outline:none}
.tcard h3 a:focus-visible::after{outline:3px solid var(--indigo);outline-offset:3px}
.tcard span{margin:4px 4px 0;font-size:13px;color:var(--muted)}
@media(max-width:1023px){.tgrid{grid-template-columns:repeat(4,minmax(0,1fr));gap:12px}}
@media(max-width:560px){.types{padding-top:40px}.tgrid{grid-template-columns:repeat(3,minmax(0,1fr));gap:8px}.tcard{padding:6px 6px 10px;border-radius:4px}.tc-ph{border-radius:4px;margin-bottom:8px}.tc-ph img{padding:6px}.tcard h3{font-size:13px;margin:0 2px}.tcard span{font-size:11.5px;margin:2px 2px 0}.tcard h3 a::after{border-radius:4px}}
@media(prefers-reduced-motion:reduce){.tcard:hover{translate:none}.tcard:hover .tc-ph img{transform:none}}

/* ---------- shop: filter sidebar with counts, results bar, filter chips; a sheet from the side on tablets and phones ---------- */
.shopsec{padding-top:22px}
.shop{display:grid;grid-template-columns:252px minmax(0,1fr);gap:32px;align-items:start}
.facets{position:sticky;top:150px;max-height:calc(100vh - 170px);overflow:auto;overscroll-behavior:contain;padding:4px 6px 16px 0;scrollbar-width:thin}
.fhead,.fdone,.fopen{display:none}
.fgroup{padding:16px 0;border-bottom:1px solid var(--line)}
.fgroup:first-of-type{padding-top:0}
.fgroup h2{font-family:var(--sans);font-size:12px;font-weight:800;letter-spacing:.07em;text-transform:uppercase;color:var(--muted);margin:0 0 8px}
.fgroup ul{list-style:none;margin:0;padding:0;display:grid;gap:2px}
.fgroup li a{display:flex;align-items:center;justify-content:space-between;gap:10px;min-height:38px;padding:6px 10px;border-radius:4px;color:var(--ink);text-decoration:none;font-size:14.5px;line-height:1.3;transition:background .15s}
.fgroup li a:hover{background:var(--paper)}
.fgroup li a[aria-current]{background:var(--tint);color:var(--indigo2);font-weight:750}
.fgroup li a em{font-style:normal;font-size:12.5px;color:var(--muted);font-variant-numeric:tabular-nums;font-weight:600}
.fgroup li a[aria-current] em{color:var(--indigo2)}
.fgroup li.sub a{padding-left:26px;font-size:14px}
.fgroup select{width:100%;height:42px;border:1px solid var(--line);border-radius:4px;padding:0 10px;font:inherit;font-size:14px;background:var(--card);color:var(--ink)}
.fprice{display:flex;align-items:center;gap:6px}
.fprice input{width:100%;min-width:0;height:42px;border:1px solid var(--line);border-radius:4px;padding:0 10px;font:inherit;font-size:14px}
.fprice .btn{min-height:42px;padding:0 14px;flex:none}
.fgroup select:focus,.fprice input:focus{outline:none;border-color:var(--indigo);box-shadow:0 0 0 3px var(--tint2)}
.fclear{display:inline-block;margin-top:14px;font-size:14px;font-weight:700;color:var(--link)}
.rbar{display:flex;align-items:center;gap:12px;flex-wrap:wrap;margin:0 0 14px;padding-bottom:14px;border-bottom:1px solid var(--line)}
.rcount{margin-right:auto;font-size:14.5px;color:var(--ink2)}
.rcount b{color:var(--ink)}
.rsort{display:flex;align-items:center;gap:8px;font-size:13.5px;color:var(--muted)}
.rsort select{height:40px;border:1px solid var(--line);border-radius:4px;padding:0 10px;font:inherit;font-size:14px;color:var(--ink);background:var(--card)}
.rbar .listbar{margin:0}.rbar .listbar .lb{display:none}
.chips{list-style:none;margin:0 0 16px;padding:0;display:flex;flex-wrap:wrap;gap:8px}
.chips a{display:inline-flex;align-items:center;gap:8px;min-height:34px;padding:0 12px;border-radius:2px;background:var(--ink);color:var(--on);font-size:13.5px;font-weight:650;text-decoration:none}
.chips a span{font-size:11px;opacity:.75}
.chips a.all{background:none;color:var(--link);padding:0 6px;text-decoration:underline}
.shop .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}
html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(5,minmax(0,1fr))}
@media(max-width:1023px){
  .shop{display:block}
  .fopen{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 14px}
  .fopen svg{width:18px;height:18px}
  .rcount{order:3;flex-basis:100%;margin:0}
  html.js .facets{position:fixed;top:0;bottom:0;left:0;z-index:300;width:min(380px,90vw);max-height:none;background:var(--card);padding:0 20px 0;
    transform:translateX(-105%);transition:transform .3s var(--ease),box-shadow .3s;visibility:hidden}
  html.js.facets-open{overflow:hidden}
  html.js.facets-open .facets{transform:none;visibility:visible;box-shadow:0 0 0 100vmax rgba(0,0,0,0.95)}
  html.js .fhead{display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1;background:var(--card);padding:18px 0 12px;border-bottom:1px solid var(--line);margin-bottom:12px}
  html.js .fhead b{font-family:var(--display);font-size:20px}
  .fclose{width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:var(--card);font-size:16px;cursor:pointer}
  html.js .fdone{display:block;position:sticky;bottom:0;background:var(--card);padding:14px 0 calc(14px + env(safe-area-inset-bottom));border-top:1px solid var(--line);margin-top:12px}
  html:not(.js) .facets{position:static;max-height:none;margin-bottom:20px}
  html:not(.js) .fopen{display:none}
  .shop .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}
  html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(4,minmax(0,1fr))}
}
@media(max-width:760px){.shop .pgrid{grid-template-columns:repeat(2,minmax(0,1fr))}html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(max-width:560px){.rsort label{display:none}.rbar{gap:8px;flex-wrap:nowrap}.rsort{flex:1;min-width:0}.rsort select{width:100%;min-width:0}.rcount{display:none}}
@media(max-width:560px){.shopsec .sechead p+p,.shopsec .rcount{display:none}}
@media(prefers-reduced-motion:reduce){html.js .facets{transition:none}}

/* ---------- home: depth on the rest of the page ---------- */
.mcard{transition:border-color .25s,box-shadow .3s var(--ease),translate .3s var(--ease)}
.mcard:hover{translate:0 -3px;box-shadow:var(--d2)}
.why .wi,.steps .n{box-shadow:inset 0 -3px 0 rgba(0,0,0,.22),0 8px 16px -8px rgba(0,0,0,0.95)}
.why .whygrid>div{transition:box-shadow .3s var(--ease),translate .3s var(--ease)}
.why .whygrid>div:hover{translate:0 -3px;box-shadow:var(--d2)}
.why .whygrid span a{color:var(--link)}
.spec span:first-child small{display:block;font-size:12px;font-weight:500;color:var(--muted);opacity:.9}
.spec a{color:var(--link);text-decoration:none}.spec a:hover{text-decoration:underline}
.hcontent .spec{box-shadow:var(--d2)}
@media (prefers-reduced-motion:reduce){.bcard:hover,.mcard:hover,.why .whygrid>div:hover{translate:none}.bcard:hover .bc-ph img,.bcard:hover .bc-go svg{transform:none}}

/* ---------- checkout: three short steps, the summary beside them (above them, folded, on phones) ---------- */
.co{padding:26px 0 64px}
.cohead{margin-bottom:20px}
.cohead h1{font-size:clamp(28px,3vw,38px);margin-bottom:6px}
.cohead p{color:var(--ink2);font-size:15px}
.cogrid{grid-template-columns:minmax(0,1fr) minmax(300px,400px);gap:32px}
fieldset.cosec{padding:24px 24px 22px;margin:0 0 16px;border-radius:4px;box-shadow:var(--d1)}
fieldset.cosec>legend{float:left;width:100%;padding:0;margin:0 0 18px;display:flex;align-items:center;gap:12px;font-family:var(--display);font-size:20px;font-weight:750}
fieldset.cosec>legend+*{clear:both}
.cosec .num{flex:none;width:30px;height:30px;border-radius:4px;display:grid;place-items:center;background:var(--ink);color:var(--on);font-size:14px;font-weight:800;font-family:var(--sans);
  box-shadow:inset 0 -2px 0 rgba(0,0,0,.25)}
.fld input,.fld select,.fld textarea{min-height:48px;font-size:16px}
.fld select{appearance:none;background-image:linear-gradient(45deg,transparent 50%,var(--muted) 50%),linear-gradient(135deg,var(--muted) 50%,transparent 50%);
  background-position:calc(100% - 19px) 52%,calc(100% - 14px) 52%;background-size:5px 5px;background-repeat:no-repeat;padding-right:38px}
.fld.bad input,.fld.bad select{border-color:var(--red);box-shadow:0 0 0 3px rgba(180,35,24,.12)}
.ferr{display:flex;gap:6px;align-items:flex-start;color:var(--red);font-size:13.5px;font-weight:600;margin-top:6px;line-height:1.4}
.ferr::before{content:"!";flex:none;width:17px;height:17px;border-radius:50%;background:var(--red);color:var(--on);font-size:11px;font-weight:800;display:grid;place-items:center;margin-top:1px}
.errs{border-radius:4px}
.errs .lnk{display:block;width:100%;background:none;border:0;padding:2px 0;color:#F08A78;text-decoration:underline;text-underline-offset:2px;cursor:pointer;text-align:left;font-size:14px}
.pay label{min-height:56px;align-items:center;transition:border-color .15s,background .15s,box-shadow .2s}
.pay label:has(input:checked){box-shadow:0 0 0 1px var(--indigo),var(--d1)}
.pay input{margin-top:0;width:18px;height:18px;flex:none}
.pay.ship label{gap:14px}
.pay .o-main{flex:1;display:flex;flex-direction:column;gap:2px;min-width:0}
.pay .o-price{font-weight:800;font-size:16px;color:var(--ink);white-space:nowrap}
.duty{margin-top:14px;border:1px solid var(--line);border-radius:4px;background:var(--paper);padding:14px 16px;font-size:14px;color:var(--ink2)}
.duty .dh{display:flex;justify-content:space-between;align-items:baseline;gap:12px;flex-wrap:wrap;margin-bottom:6px}
.duty .dh b{color:var(--ink);font-size:14.5px}
.duty .dh a{font-size:13.5px;font-weight:650;color:var(--link);text-decoration:none}
.duty .dh a:hover{text-decoration:underline}
.duty p{line-height:1.55}
.duty p.ok{color:var(--green);font-weight:600}
.drows{margin:4px 0 8px}
.drows>div{display:flex;justify-content:space-between;gap:12px;padding:6px 0;border-bottom:1px dashed var(--line)}
.drows>div:last-child{border-bottom:0}
.drows .dt{font-weight:750;color:var(--ink)}
.payhow{font-size:13.5px;line-height:1.55}
#placeBtn{margin-top:16px;min-height:54px;font-size:16.5px;border-radius:4px}
.guar{display:flex;gap:12px;align-items:flex-start;margin-top:14px;padding:12px 14px;border-radius:4px;background:var(--ok-soft);color:#9CC48F;font-size:13.5px;line-height:1.5}
.guar svg{flex:none;width:22px;height:22px;margin-top:1px}
.guar b{color:#9CC48F}.guar a{color:#9CC48F;font-weight:700}
.coterms{font-size:12.5px;color:var(--muted);margin-top:10px}
.coterms a{color:var(--ink2)}
.coside{position:sticky;top:140px}
.cosum{border:1px solid var(--line);border-radius:4px;background:var(--card);box-shadow:var(--d2)}
.cosum>summary{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:12px;padding:18px 20px;cursor:pointer;font-family:var(--display);font-size:19px;font-weight:750}
.cosum>summary::-webkit-details-marker{display:none}
.cosum>summary .q{font-family:var(--sans);font-size:13px;font-weight:500;color:var(--muted);margin-left:6px}
.cosum>summary b{font-family:var(--sans);font-size:17px}
.cosum .summary{border:0;box-shadow:none;position:static;padding:0 20px 18px;border-radius:0 0 4px 4px}
.cosum .mu{color:var(--muted)}.cosum .sv{color:var(--seal)}
.cosum .cur{font-size:12.5px;color:var(--muted);margin-top:12px}
.cosum .edit{display:inline-block;margin-top:10px;font-size:13.5px;font-weight:700;color:var(--brand);text-decoration:none}
.dcol{margin-top:12px;padding:12px 14px;border-radius:4px;background:var(--paper);border:1px solid var(--line);display:grid;grid-template-columns:1fr auto;gap:2px 12px;font-size:13.5px;color:var(--ink2)}
.dcol b{color:var(--ink);font-size:15px}
.dcol small{grid-column:1 / -1;font-size:12px;color:var(--muted)}.dcol small a{color:var(--link)}
.dcol[hidden]{display:none}
@media(min-width:901px){.cosum>summary{pointer-events:none}.cosum>summary b{display:none}}
@media(max-width:900px){
  .cogrid{grid-template-columns:minmax(0,1fr);gap:14px}
  .coside{position:static;order:-1}
  .cosum>summary{font-size:16px;padding:14px 16px}
  .cosum>summary::after{content:"";width:8px;height:8px;border-right:2px solid var(--muted);border-bottom:2px solid var(--muted);transform:rotate(45deg);margin-left:4px;transition:transform .2s}
  .cosum[open]>summary::after{transform:rotate(225deg)}
  .cosum .summary{padding:0 16px 16px}
}
@media(max-width:560px){
  .co{padding:16px 0 40px}
  fieldset.cosec{padding:18px 16px 16px;border-radius:4px}
  fieldset.cosec>legend{font-size:18px;margin-bottom:14px}
}

/* ---------- customs: a page per destination, and the list of them ---------- */
.cx{padding:22px 0 56px}
.cxhead{max-width:860px;margin-bottom:26px}
.cxhead h1{font-size:clamp(28px,3.4vw,44px);margin-bottom:12px}
.cxhead .lede{font-size:17px;margin-bottom:22px}
.cxcards{margin-bottom:8px}
.cxgrid2{display:grid;grid-template-columns:minmax(0,1fr) 340px;gap:48px;align-items:start;margin-top:44px}
.cxbody h2{scroll-margin-top:140px}
.cxbody .tbl small{color:var(--muted);font-weight:500}
.cxland tr.sum td{font-weight:800;color:var(--ink);border-top:2px solid var(--line)}
.cxsrc a{color:var(--link)}
.cxbody .faqlist{margin-top:8px}
.cxside{position:sticky;top:140px;display:grid;gap:16px}
.cxside .spec{box-shadow:var(--d2)}
.cxother{border:1px solid var(--line);border-radius:4px;padding:16px;background:var(--card);display:flex;flex-wrap:wrap;gap:6px}
.cxother b{flex-basis:100%;font-size:12px;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
.cxother a{display:inline-flex;align-items:center;min-height:34px;padding:0 11px;border-radius:2px;border:1px solid var(--line);font-size:13px;font-weight:600;color:var(--ink2);text-decoration:none}
.cxother a:hover{border-color:var(--ink);color:var(--ink)}
.cxother a.all{border-color:transparent;color:var(--link)}
.cxlist{display:grid;grid-template-columns:repeat(auto-fill,minmax(200px,1fr));gap:10px;margin:18px 0 16px}
.cxlist a{display:flex;flex-direction:column;gap:3px;padding:13px 15px;border:1px solid var(--line);border-radius:4px;background:var(--card);text-decoration:none;color:var(--ink2);
  transition:border-color .2s,box-shadow .25s var(--ease),translate .25s var(--ease)}
.cxlist a:hover{border-color:var(--indigo);box-shadow:var(--d2);translate:0 -2px}
.cxlist b{font-size:15px;color:var(--ink)}
.cxlist span{font-size:13px;line-height:1.4}
.cxlist small{font-size:12px;color:var(--muted)}
.prose .cxlist a{text-decoration:none}
@media(max-width:960px){.cxgrid2{grid-template-columns:1fr;gap:28px}.cxside{position:static}}
@media(max-width:560px){.cxlist{grid-template-columns:1fr 1fr;gap:8px}.cxlist a{padding:11px 12px}}

/* company details, at the end of the pages that need them */
.coblock{display:flex;gap:16px;align-items:flex-start;margin:40px 0 0;padding:20px 22px;border:1px solid var(--line);border-radius:4px;background:var(--paper);font-size:14px;line-height:1.6;color:var(--ink2)}
.coblock .ic{flex:none;width:40px;height:40px;border-radius:4px;background:var(--ink);color:var(--on);display:grid;place-items:center;box-shadow:inset 0 -3px 0 rgba(0,0,0,.25)}
.coblock .ic svg{width:21px;height:21px}
.coblock b{display:block;font-size:15px;color:var(--ink);margin-bottom:4px}
.coblock p+p{margin-top:6px}
.coblock a{color:var(--link)}
@media(max-width:560px){.coblock{padding:16px;gap:12px}.coblock .ic{width:34px;height:34px}}
/* Legal notice (特定商取引法に基づく表記) */
.lglpage{max-width:920px}
.lgk{font-size:12.5px;font-weight:700;letter-spacing:.04em;color:var(--indigo);margin-bottom:8px}
.lglpage .lede{margin-bottom:12px;max-width:62ch}
.lgl{margin:26px 0 0;border:1px solid var(--line);border-radius:4px;background:var(--card);overflow:hidden;box-shadow:0 1px 0 rgba(0,0,0,0.17)}
.lgl>div{display:grid;grid-template-columns:230px minmax(0,1fr);gap:24px;padding:18px 24px;border-top:1px solid var(--line)}
.lgl>div:first-child{border-top:0}
.lgl>div:nth-child(even){background:var(--paper)}
.lgl dt{font-weight:700;color:var(--ink);font-size:15px;line-height:1.4}
.lgl dt small{display:block;font-weight:500;font-size:12.5px;color:var(--muted);margin-top:3px}
.lgl dd{margin:0;font-size:15px;line-height:1.65;color:var(--ink2);overflow-wrap:anywhere}
.lgl dd p+p,.lgl dd ul+p,.lgl dd p+ul{margin-top:8px}
.lgl dd ul{margin:0;padding-left:1.1em}
.lgl dd li+li{margin-top:6px}
.lgl dd b{color:var(--ink);font-weight:650}
.lgl dd a{color:var(--link)}
.lgl .nb{font-size:13.5px;color:var(--muted)}
@media(max-width:720px){.lgl>div{grid-template-columns:1fr;gap:6px;padding:16px 18px}}

/* ===== Pokarumi design layer: the original black storefront (red seal, gold leaf, square hairlines) ===== */
html{font-synthesis:none}
body{font-size:16px;line-height:1.62}
h1,h2,h3,.sechead h2,.sechead h1{font-family:var(--display);font-weight:600;letter-spacing:-.01em;color:var(--ink)}
h1{font-weight:600}
::selection{background:var(--shu);color:var(--on)}
a{text-underline-offset:3px}
:focus-visible{outline:2px solid var(--ai);outline-offset:3px;border-radius:2px}

/* gold eyebrows: English with Japanese, 12px uppercase, 0.12em */
.ey{display:block;font-family:var(--sans);font-size:12px;line-height:16px;font-weight:500;letter-spacing:.12em;text-transform:uppercase;color:var(--kin);margin:0 0 10px}
.ey.ok{color:var(--green)}

/* prices, quantities and counts in IBM Plex Mono so ladders line up */
.card .px .u,.card .px .w,.mcard .px b,.stats strong,.sp-from b,.sp-rows,.tiers,.tbl td.n,.pbuy .now,.price-now,.cartbtn b,
.facets .n,.fgroup .n,.rbar .count b,.bc-foot .n,.tc-n,.pager a,.tot,.sum b,.qty input,.cartbtn .ct,.stickybuy b,.ladder,.ptbl td{font-family:var(--mono);font-variant-numeric:tabular-nums}
.card .px .u{font-size:20px;font-weight:500;letter-spacing:0}
.stats strong{font-weight:500;letter-spacing:0}

/* top strip and header: black bar, 1px line, seal + wordmark lockup */
.strip{background:var(--card);color:var(--muted);border-bottom:1px solid var(--line)}
.strip .st{color:var(--muted)}.strip .st b{color:var(--ink);font-weight:500}
.strip a{color:var(--kin);font-weight:500}
header.site{background:rgba(10,10,11,.94);border-bottom:1px solid var(--line)}
.brand svg.logo{width:40px;height:40px}
.brand svg.word{height:16px;aspect-ratio:270/32;color:var(--ink)}
.brand .kj{font-family:var(--sans);color:var(--kin);letter-spacing:.12em;font-size:11px}
form.search input{background:var(--card);border-color:var(--line);border-radius:2px 0 0 2px}
form.search input:focus{background:var(--card2);border-color:var(--line-strong)}
form.search button{border-radius:0 2px 2px 0;color:var(--on)}
select.pick{background-color:var(--bg);border-color:var(--line);border-radius:2px;font-family:var(--mono);font-weight:400}
.cartbtn{border-radius:2px;color:var(--on)}
.cartbtn b{background:var(--on);color:var(--ink);border-radius:0;font-weight:500}
.catbar a{color:var(--muted)}
.catbar a:hover,.catbar a.on{color:var(--ink)}
.catbar a::after{height:2px;border-radius:0;background:var(--shu)}
.catbar a.hl{color:var(--kin)}
.catbar .mm{background:var(--card);box-shadow:0 16px 40px -12px rgba(0,0,0,.9)}
.catbar .mm b{color:var(--kin);letter-spacing:.12em;font-weight:500;font-size:12px;padding-bottom:10px;border-bottom:1px solid var(--line);margin-bottom:8px}
.catbar .mm b a{color:var(--kin)}
.catbar .mm-cta{background-color:var(--card2);background-image:var(--lattice);background-size:32px 32px;border-color:var(--line)}
.catbar .mm-cta b{border:0;padding:0;font-family:var(--display);font-weight:600;font-size:20px;color:var(--ink)}
.menubtn{background:var(--card);border-radius:2px}

/* the namako-kabe lattice: a 45 degree grid of hairlines, the brand's one ornament */
:root{
  --lattice:linear-gradient(45deg,transparent calc(50% - .5px),var(--line) calc(50% - .5px),var(--line) calc(50% + .5px),transparent calc(50% + .5px)),
            linear-gradient(-45deg,transparent calc(50% - .5px),var(--line) calc(50% - .5px),var(--line) calc(50% + .5px),transparent calc(50% + .5px));
  --lattice-kin:linear-gradient(45deg,transparent calc(50% - .5px),rgba(212,179,111,.38) calc(50% - .5px),rgba(212,179,111,.38) calc(50% + .5px),transparent calc(50% + .5px)),
            linear-gradient(-45deg,transparent calc(50% - .5px),rgba(212,179,111,.38) calc(50% - .5px),rgba(212,179,111,.38) calc(50% + .5px),transparent calc(50% + .5px));
}

/* buttons: vermilion for the one main action, hairline outline for the rest */
.btn{border-radius:2px;color:var(--on);box-shadow:none;font-weight:700;letter-spacing:.01em}
.btn:hover{background:var(--indigo2);box-shadow:0 10px 24px -14px rgba(229,83,61,.7)}
.btn.g{background:transparent;color:var(--ink);box-shadow:inset 0 0 0 1px var(--line-strong)}
.btn.g:hover{background:var(--card2);color:var(--ink);box-shadow:inset 0 0 0 1px var(--ink)}
.btn.gold{background:transparent;color:var(--kin);box-shadow:inset 0 0 0 1px var(--kin)}
.btn.gold:hover{background:var(--kin-soft)}

/* product photos sit on a warm paper plate inside the black card, so white-background photos stay clean */
.card .art,.mcard .art,.bc-ph,.tc-ph,.gal-main,.gal-thumbs button,.f30{background:var(--plate)!important}
.gal-main img,.gal-thumbs img,.card .art img,.mcard .art img{mix-blend-mode:multiply}
.gal-thumbs button[aria-current="true"]{border:2px solid var(--shu)}
.big,.pbox .big{font-family:var(--mono);font-weight:500;letter-spacing:-.01em}
.card .art,.mcard .art{border-bottom:1px solid var(--line)}
.ph{background:var(--card2);background-image:var(--lattice);background-size:32px 32px;color:var(--muted)}
.ph span:first-child{color:var(--shu)}

/* cards: square, hairline, gold edge and lift on hover */
.card,.mcard,.bcard,.tcard{border-radius:4px;background:var(--card);border-color:var(--line)}
.card:hover,.mcard:hover{border-color:rgba(212,179,111,.45);box-shadow:var(--lift)}
.card h3,.mcard h3{font-family:var(--display);font-weight:600;letter-spacing:0}
.card h3{font-size:17px;line-height:1.35}
.card .drop b{color:var(--green)}

/* status tags: worded, a soft ground and a square dot */
.flag{border-radius:2px;font-weight:500;letter-spacing:.08em;display:inline-flex;align-items:center;gap:6px;background:var(--ok-soft);color:var(--green)}
.flag::before{content:"";width:6px;height:6px;background:currentColor}
.flag.new{background:var(--kin-soft);color:var(--kin)}
.flag.pre{background:var(--ai-soft);color:var(--ai)}
.flag.low{background:var(--tint);color:var(--red)}
.flag.out{background:var(--card2);color:var(--muted)}
.meta .lang,.sub .lang{background:transparent;color:var(--kin);box-shadow:inset 0 0 0 1px rgba(212,179,111,.45);border-radius:2px;font-weight:500;letter-spacing:.08em}

/* chips, tabs and toggles: active state in gold leaf, never a white block */
.quick a,.chips a,.tiers button,.tiers span,.pager a{border-radius:2px;background:transparent}
.quick a[aria-current],.viewsw button[aria-pressed=true]{background:var(--kin-soft);border-color:var(--kin);color:var(--kin)}
.viewsw button{background:transparent}
.pager a[aria-current]{color:var(--on)}
.chips a:not(.all){color:var(--kin);border:1px solid rgba(212,179,111,.55);background:var(--kin-soft)}
.chips a:not(.all):hover{border-color:var(--kin);color:var(--ink)}
.tiers b{color:var(--ink)}.tiers i{color:var(--green)}
.tiers button:hover{background:var(--tint);border-color:var(--shu);color:var(--ink)}

/* forms */
input,select,textarea{color-scheme:dark}
.fld input,.fld select,.fld textarea,.filters select,.filters input,.facets input,.facets select{background:var(--bg);border-color:var(--line2);border-radius:2px;color:var(--ink)}
.fld input:focus,.fld select:focus,.fld textarea:focus{border-color:var(--ink);outline:none}

/* hero: gold eyebrow, a Mincho headline, the storehouse wall behind the product */
.hero{background:var(--bg);border-bottom:1px solid var(--line)}
.hero::before{display:none}
.hero .ey{margin-bottom:22px}
.hero h1{font-size:clamp(40px,5vw,68px);line-height:1.04;letter-spacing:-.01em;max-width:12ch}
.hero h1 .h1k{display:block;font-family:var(--sans);font-size:clamp(15px,1.4vw,18px);line-height:1.4;font-weight:500;letter-spacing:.02em;color:var(--ink2);margin-bottom:14px;max-width:none}
.lede{color:var(--muted);font-size:17px}
.stats{border-radius:0;border-inline:0;background:transparent}
.stats>div{color:var(--muted)}
.stats strong{font-size:clamp(19px,1.9vw,25px);color:var(--ink)}
.st-wall{position:absolute;top:-2%;right:-3%;width:88%;height:90%;transform:translateZ(-60px);background-color:var(--card);border:1px solid var(--line);
  background-image:var(--lattice-kin);background-size:48px 48px}
.st-seal{position:absolute;left:0;top:9%;width:20%;aspect-ratio:1;padding:2.2%;background:var(--bg);transform:translateZ(20px);box-sizing:border-box}
.st-seal svg{display:block;width:100%;height:100%}
.st-in::before{background:radial-gradient(closest-side,rgba(212,179,111,.16),transparent 70%)!important}
.st-floor{background:radial-gradient(closest-side,rgba(0,0,0,.85),transparent)!important}
.st-price{background:var(--card);border:1px solid var(--line);border-radius:4px;box-shadow:0 16px 40px -12px rgba(0,0,0,.9)}
.sp-k{color:var(--kin);font-weight:500;letter-spacing:.12em}
.sp-from b{font-weight:500;color:var(--ink)}
.sp-rows span{background:transparent;border-color:var(--line);border-radius:0}
.sp-rows span:last-child{background:var(--tint);border-color:var(--shu);color:var(--shu);box-shadow:inset 2px 0 0 var(--shu)}
.sp-go{color:var(--shu)}

/* sections: hairline rhythm, gold rule above the sourcing block */
.hsec.alt,.feature{background:var(--paper);border-color:var(--line)}
.sechead>a{color:var(--link);font-weight:500}
.sechead>a:hover{color:var(--shu)}
.kicker{background:var(--kin-soft);color:var(--kin);border-radius:0;font-weight:500;letter-spacing:.12em}
.fbox{background:var(--card);border-radius:4px;box-shadow:none}
.fbox li b{background:var(--kin-soft);color:var(--kin);border-radius:0;font-family:var(--mono);font-weight:500}
.why .wi{background:transparent;color:var(--kin);border:1px solid rgba(212,179,111,.45);border-radius:0}
.why .whygrid>div{background:var(--card);border-radius:4px}
.trustbar{background:var(--bg)}
.trustbar .wrap>div{border-left:1px solid var(--kin)}

/* footer: lockup, gold eyebrows over hairlines, the independence line */
footer.site{background:var(--bg);color:var(--muted)}
footer h4{color:var(--kin);font-weight:500;letter-spacing:.12em;padding-bottom:8px;border-bottom:1px solid var(--line)}
footer a{color:var(--ink)}
footer a:hover{color:var(--shu)}
footer .brand .kj{color:var(--kin)}

/* steps: a vermilion Plex Mono numeral over a strong hairline, as in the original */
.steps>div{border:0;border-top:1px solid var(--line-strong);border-radius:0;background:transparent;padding:20px 0 0}
.steps .n,.steps>div:nth-child(n) .n{width:auto;height:auto;background:none;color:var(--shu);font-family:var(--mono);font-weight:500;font-size:13px;display:block;margin-bottom:10px}
.steps h3{font-size:21px;line-height:1.3}
.steps p{color:var(--muted)}
.spec{border-color:var(--line);box-shadow:none}
.spec .spech{color:var(--kin);font-weight:500;letter-spacing:.12em;background:transparent}
.spec span:last-child{font-weight:500}

@media(max-width:520px){
  .brand svg.logo{width:32px;height:32px}.brand svg.word{height:11px}.brand .kj{display:none}
  .bar{flex-wrap:wrap}.tools{gap:6px}select.pick{padding:7px 20px 7px 8px}
}
@media(max-width:360px){.brand svg.word{display:none}}
.srcards>div{--c:var(--kin);background:var(--card)!important;border-color:var(--line)!important}
.srcards .k2,.srcards .k3,.srcards .k4{--c:var(--kin)}
.srcards .ic{background:transparent;border:1px solid rgba(212,179,111,.45);border-radius:0}
/* the mobile buy bar */
.stickybuy{background:rgba(10,10,11,.97);border-top:1px solid var(--line)}
@media (prefers-reduced-motion:reduce){.card:hover,.mcard:hover{translate:none}}

/* =====================================================================
   POKARUMI VAULT LAYOUT. A storehouse, not a shop window: centred lockup with a menu
   ribbon, search behind a button, a centred serif hero over a 3D fan of products,
   a bento of ranges, a numbered catalogue ledger, shelves as tabs, a gold timeline,
   expanding sections on the product page and a gold wordmark footer.
   ===================================================================== */
.strip .wrap{justify-content:center;text-align:center;gap:26px;min-height:32px}
.strip .st{font-size:12px;letter-spacing:.04em}
.strip a.sl{color:var(--kin)}

/* header: menu and search on the left, the lockup in the middle, quote, currency and order on the right */
header.vh{background:rgba(10,10,11,.96)}
.vbar{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:18px;min-height:84px}
.vl{display:flex;align-items:center;gap:14px;min-width:0}
.vh .tools{justify-content:flex-end;margin:0;gap:14px}
.vbrand{justify-self:center;gap:12px}
.vbrand svg.logo{width:46px;height:46px}
.vbrand svg.word{height:20px}
.vsbtn{display:inline-flex;align-items:center;gap:9px;height:40px;padding:0 16px 0 13px;background:transparent;border:1px solid var(--line2);border-radius:999px;
  color:var(--ink2);font-size:13.5px;cursor:pointer;transition:border-color .2s,color .2s}
.vsbtn:hover,.vsbtn[aria-expanded=true]{border-color:var(--kin);color:var(--ink)}
.vlink{font-size:12px;letter-spacing:.12em;text-transform:uppercase;color:var(--muted);text-decoration:none;white-space:nowrap}
.vlink:hover{color:var(--kin)}
.vh .cartbtn{border-radius:999px;padding:9px 16px}
.vh .cartbtn b{border-radius:999px}
.vh form.search:not(.vs-form){display:none}
.vsearch{position:absolute;left:0;right:0;top:100%;background:var(--card);border-bottom:1px solid var(--kin);padding:30px 0 26px;box-shadow:0 30px 60px -20px rgba(0,0,0,.9)}
.vsearch[hidden]{display:none}
html:not(.js) .vsearch[hidden]{display:block;position:static;box-shadow:none;padding:14px 0}
.vs-form{max-width:760px;margin:0 auto;display:flex}
.vs-form input{height:56px;font-size:18px;padding:0 22px;border-radius:999px 0 0 999px!important;background:var(--bg)!important;border:1px solid var(--line2)!important;border-right:0!important}
.vs-form input:focus{border-color:var(--kin)!important}
.vs-form button{border-radius:0 999px 999px 0!important;padding:0 28px!important;font-size:15px!important}
.vs-pop{max-width:760px;margin:14px auto 0;font-size:13px;color:var(--muted);display:flex;flex-wrap:wrap;gap:8px 14px;justify-content:center}
.vs-pop a{color:var(--ink2);text-decoration:none;border-bottom:1px solid var(--line2)}
.vs-pop a:hover{color:var(--kin);border-color:var(--kin)}
.vh .catbar{border-top:1px solid var(--hair)}
.vh .catbar .wrap{justify-content:center;gap:4px}
.vh .catbar .top{font-size:13px;letter-spacing:.08em;text-transform:uppercase;position:relative}
.vh .catbar .top::after{content:"";position:absolute;left:14px;right:14px;bottom:6px;height:1px;background:var(--kin);transform:scaleX(0);transition:transform .25s var(--ease)}
.vh .catbar .mi:hover>.top::after,.vh .catbar .top.on::after{transform:scaleX(1)}
@media(max-width:1180px){.vl .vlink{display:none}}
@media(max-width:1023px){.vbar{min-height:66px;grid-template-columns:auto 1fr auto}.vbrand{justify-self:center}.vh .tools .vlink{display:none}}
@media(max-width:640px){.vsbtn span{display:none}.vsbtn{width:40px;padding:0;justify-content:center}.vbrand svg.logo{width:34px;height:34px}.vbrand svg.word{height:13px}.vbrand .kj{display:none}
  .vbar{gap:8px}.vl{gap:6px}.vh .tools{gap:6px}.vh select.pick{display:none}.vsearch{padding:18px 0}.vs-form input{height:50px;font-size:16px}}

/* the hero: centred copy, a fan of five products in 3D, then the figures */
.vhero{position:relative;overflow:hidden;padding:76px 0 0;text-align:center;
  background:radial-gradient(60% 55% at 50% 72%,rgba(212,179,111,.14),transparent 70%),
    repeating-linear-gradient(45deg,transparent 0 23px,rgba(212,179,111,.045) 23px 24px),
    repeating-linear-gradient(-45deg,transparent 0 23px,rgba(212,179,111,.045) 23px 24px),var(--bg)}
.vhero::after{content:"";position:absolute;inset:auto 0 0;height:160px;background:linear-gradient(transparent,var(--bg));pointer-events:none}
.vh-copy{position:relative;z-index:2}
.vhero .ey{color:var(--kin)}
.vhero h1{font-family:var(--display);font-weight:500;font-size:clamp(40px,5.6vw,80px);line-height:1.04;letter-spacing:-.01em;max-width:17ch;text-wrap:balance;margin:16px auto 0}
.vhero .h1k{display:block;font-family:var(--sans);font-size:12.5px;font-weight:600;letter-spacing:.16em;text-transform:uppercase;color:var(--muted);margin-bottom:20px}
.vhero .lede{max-width:62ch;margin:22px auto 0;color:var(--ink2);font-size:16.5px}
.vhero .hero-cta{justify-content:center;margin-top:30px}
.vfan{position:relative;z-index:1;height:clamp(260px,34vw,470px);margin-top:30px;perspective:1500px}
.vf-in{position:relative;width:min(1160px,100%);height:100%;margin:0 auto;transform-style:preserve-3d}
.vf{position:absolute;bottom:13%;left:50%;translate:-50% 0;display:block;background:var(--plate);padding:12px;
  box-shadow:0 40px 60px -28px rgba(0,0,0,.95),0 0 0 1px rgba(212,179,111,.35);transform-style:preserve-3d}
.vf img{width:100%;height:100%;object-fit:contain;mix-blend-mode:multiply}
.vf-c{width:min(31%,360px);height:82%;z-index:5;bottom:9%}
.vf-l1,.vf-r1{width:min(20%,230px);height:58%;z-index:4}
.vf-l2,.vf-r2{width:min(15%,180px);height:44%;z-index:3;bottom:18%}
.vf-l1{left:29%;transform:rotateY(26deg)}.vf-r1{left:71%;transform:rotateY(-26deg)}
.vf-l2{left:13.5%;transform:rotateY(36deg)}.vf-r2{left:86.5%;transform:rotateY(-36deg)}
.vf:hover{box-shadow:0 40px 60px -28px rgba(0,0,0,.95),0 0 0 1px var(--kin)}
.vf-glow{position:absolute;left:50%;top:44%;width:62%;height:70%;translate:-50% -50%;background:radial-gradient(closest-side,rgba(212,179,111,.28),transparent);filter:blur(10px)}
.vf-floor{position:absolute;left:8%;right:8%;bottom:8%;height:1px;background:linear-gradient(90deg,transparent,rgba(212,179,111,.7),transparent)}
.vstats{position:relative;z-index:2;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));margin:0 0 0;border-top:1px solid rgba(212,179,111,.45);border-bottom:1px solid var(--line)}
.vstats>div{padding:20px 18px 22px;text-align:center}
.vstats>div+div{border-left:1px solid var(--line)}
.vstats dt{font-size:11.5px;letter-spacing:.14em;text-transform:uppercase;color:var(--muted)}
.vstats dd{margin:6px 0 0;font-family:var(--display);font-size:clamp(26px,2.6vw,36px);color:var(--ink);line-height:1}
@media(max-width:760px){.vhero{padding-top:44px}.vfan{height:250px;margin-top:22px}.vf{padding:7px}.vf-l2,.vf-r2{display:none}
  .vf-c{width:44%;height:80%}.vf-l1,.vf-r1{width:28%;height:56%}.vf-l1{left:20%}.vf-r1{left:80%}
  .vstats{grid-template-columns:repeat(2,minmax(0,1fr))}.vstats>div:nth-child(3){border-left:0}.vstats>div:nth-child(n+3){border-top:1px solid var(--line)}}

/* section heads: centred with a short gold rule, or a row with a link on the right */
.vhead{text-align:center;max-width:760px;margin:0 auto 38px}
.vhead .ey{color:var(--kin)}
.vhead h2{font-family:var(--display);font-weight:500;font-size:clamp(30px,3.5vw,48px);line-height:1.1;margin-top:10px}
.vhead h2::after{content:"";display:block;width:44px;height:1px;background:var(--kin);margin:20px auto 0}
.vhead p{color:var(--muted);margin-top:16px}
.vhead p a{color:var(--ink2)}
.vhead-row{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;text-align:left;max-width:none}
.vhead-row h2::after{margin-left:0}
.vhead-row>a,.vhead-row .car-nav>a{color:var(--kin);font-size:14px;text-decoration:none;white-space:nowrap}
.vhead-row p{max-width:62ch}
@media(max-width:760px){.vhead-row{flex-direction:column;align-items:flex-start}}

/* the collection: a bento of six unequal tiles */
.vbento{padding-top:96px}
.bento{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));grid-auto-rows:252px;gap:14px}
.bx{position:relative;background:var(--card);border:1px solid var(--line);transition:border-color .3s}
.bx:hover{border-color:rgba(212,179,111,.6)}
.bx-in{position:relative;height:100%;transform-style:preserve-3d}
.bx-ph{position:absolute;top:12px;right:12px;bottom:12px;width:46%;background:var(--plate);overflow:hidden}
.bx-ph img{width:100%;height:100%;object-fit:contain;padding:16px;mix-blend-mode:multiply;transition:transform .6s var(--ease)}
.bx:hover .bx-ph img{transform:scale(1.05)}
.bx-t{position:absolute;left:22px;bottom:20px;width:calc(54% - 40px);display:flex;flex-direction:column;gap:6px}
.bx-n{font-family:var(--mono);font-size:11.5px;color:var(--kin);letter-spacing:.04em}
.bx h3{font-family:var(--display);font-weight:500;font-size:24px;line-height:1.15}
.bx h3 a{text-decoration:none}
.bx h3 a::after{content:"";position:absolute;inset:0;z-index:2}
.bx p{font-size:13.5px;color:var(--muted);line-height:1.5}
.bx-go{display:inline-flex;align-items:center;gap:6px;font-size:12px;letter-spacing:.1em;text-transform:uppercase;color:var(--ink2);margin-top:4px}
.bx-go svg{width:16px;height:16px;transition:transform .25s}
.bx:hover .bx-go{color:var(--kin)}.bx:hover .bx-go svg{transform:translateX(4px)}
.bx1{grid-column:1/3;grid-row:1/3}
.bx1 .bx-ph{left:12px;width:auto;bottom:auto;height:calc(100% - 170px)}
.bx1 .bx-t{width:calc(100% - 44px)}
.bx1 h3{font-size:36px}
.bx2{grid-column:3/5;grid-row:1}.bx5{grid-column:1/3;grid-row:3}.bx6{grid-column:3/5;grid-row:3}
.bx3{grid-column:3;grid-row:2}.bx4{grid-column:4;grid-row:2}
.bx3 .bx-ph,.bx4 .bx-ph{left:12px;width:auto;bottom:auto;height:calc(100% - 96px)}.bx3 .bx-ph img,.bx4 .bx-ph img{padding:8px}
.bx3 .bx-t,.bx4 .bx-t{width:calc(100% - 44px)}
.bx3 p,.bx4 p{display:none}
@media(max-width:1023px){.bento{grid-auto-rows:210px}.bx h3{font-size:21px}.bx1 h3{font-size:30px}}
@media(max-width:760px){.vbento{padding-top:64px}.bento{grid-template-columns:repeat(2,minmax(0,1fr));grid-auto-rows:auto;gap:10px}.bx{height:210px}
  .bx1{grid-column:1/3;grid-row:auto;height:320px}.bx2,.bx3,.bx4,.bx5{grid-column:auto;grid-row:auto}.bx6{grid-column:1/3;grid-row:auto}
  .bx2 .bx-ph,.bx5 .bx-ph{left:12px;width:auto;bottom:auto;height:calc(100% - 112px)}.bx2 .bx-t,.bx5 .bx-t{width:calc(100% - 32px)}.bx2 p,.bx5 p{display:none}
  .bx-t{left:14px;bottom:14px}.bx h3{font-size:18px}.bx1 h3{font-size:26px}.bx-go{display:none}}

/* new in: a carousel with arrows */
.car-nav{display:flex;align-items:center;gap:10px}
.car-nav>a{margin-right:10px}
.car-b{width:44px;height:44px;display:grid;place-items:center;background:transparent;border:1px solid var(--line2);border-radius:50%;color:var(--ink);cursor:pointer;transition:border-color .2s,color .2s}
.car-b:hover{border-color:var(--kin);color:var(--kin)}.car-b svg{width:20px;height:20px}
.car{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 4*16px)/5);gap:16px;overflow-x:auto;scroll-snap-type:x mandatory;overscroll-behavior-x:contain;padding:2px 0 14px;scrollbar-width:thin;scrollbar-color:var(--line2) transparent}
.car>.mcard{scroll-snap-align:start}
.car:focus-visible{outline:1px solid var(--kin);outline-offset:6px}
@media(max-width:1023px){.car{grid-auto-columns:calc((100% - 2*16px)/3.2)}}
@media(max-width:640px){.car{grid-auto-columns:62%;gap:10px}.car-b{display:none}}

/* the ledger: a numbered list of formats, with the photo of the one under the pointer */
.vi-grid{display:grid;grid-template-columns:minmax(0,5fr) minmax(0,7fr);gap:72px;align-items:start}
.vi-side{position:sticky;top:150px}
.vi-side .ey{color:var(--kin)}
.vi-side h2{font-family:var(--display);font-weight:500;font-size:clamp(30px,3.4vw,46px);line-height:1.1;margin-top:10px}
.vi-side p{color:var(--muted);margin-top:14px;max-width:44ch}
.vi-frame{position:relative;aspect-ratio:4/3;margin-top:30px;background:var(--plate);box-shadow:0 0 0 1px rgba(212,179,111,.35)}
.vi-img{position:absolute;inset:0;opacity:0;transition:opacity .4s}
.vi-img.on{opacity:1}
.vi-img img{width:100%;height:100%;object-fit:contain;padding:28px;mix-blend-mode:multiply}
.vi-list{list-style:none;margin:0;padding:0;border-top:1px solid var(--line2)}
.vi-list a{display:grid;grid-template-columns:52px 0 minmax(0,1fr) auto 22px;align-items:center;gap:0 14px;padding:19px 4px;border-bottom:1px solid var(--line);
  text-decoration:none;transition:padding .25s var(--ease),color .2s,background .2s}
.vi-list a:hover,.vi-list a:focus-visible{padding-left:16px;color:var(--kin);background:linear-gradient(90deg,rgba(212,179,111,.06),transparent)}
.vi-n{font-family:var(--mono);font-size:12px;color:var(--muted)}
.vi-th{display:block;width:0;height:0;overflow:hidden}
.vi-t{font-family:var(--display);font-size:22px;line-height:1.2}
.vi-c{font-family:var(--mono);font-size:13px;color:var(--muted)}
.vi-list svg{width:20px;height:20px;transition:transform .25s}
.vi-list a:hover svg{transform:translateX(4px)}
@media(max-width:900px){.vi-grid{grid-template-columns:1fr;gap:26px}.vi-side{position:static}.vi-frame{display:none}
  .vi-list a{grid-template-columns:34px 52px minmax(0,1fr) auto 18px;padding:12px 2px}.vi-th{width:52px;height:52px;background:var(--plate)}
  .vi-th img{width:100%;height:100%;object-fit:contain;padding:4px;mix-blend-mode:multiply}.vi-t{font-size:18px}}

/* shelves: one section with a tab per range */
.vtabs{display:flex;justify-content:flex-start;gap:4px;border-bottom:1px solid var(--line);margin:-8px 0 30px;overflow-x:auto;scrollbar-width:none}
.vtabs button{position:relative;background:none;border:0;padding:14px 20px;color:var(--muted);font-size:14px;letter-spacing:.08em;text-transform:uppercase;cursor:pointer;white-space:nowrap}
.vtabs button:hover{color:var(--ink)}
.vtabs button[aria-selected=true]{color:var(--ink)}
.vtabs button[aria-selected=true]::after{content:"";position:absolute;left:16px;right:16px;bottom:-1px;height:2px;background:var(--kin)}
html:not(.js) .vtabs{display:none}
html.js .vpanel[data-off]{display:none}
html:not(.js) .vpanel+.vpanel{margin-top:48px}
.vp-head{display:grid;grid-template-columns:auto minmax(0,1fr) auto;align-items:baseline;gap:8px 22px;margin-bottom:20px}
.vp-head h3{font-family:var(--display);font-weight:500;font-size:24px}
.vp-head p{color:var(--muted);font-size:14.5px}
.vp-head a{color:var(--kin);font-size:14px;text-decoration:none;white-space:nowrap}
.vpanel .mrail{grid-template-columns:repeat(4,minmax(0,1fr));gap:16px}
.vpanel .mrail .mcard:nth-child(n+5){display:flex}
@media(max-width:1100px){.vpanel .mrail{grid-template-columns:repeat(3,minmax(0,1fr))}.vpanel .mrail .mcard:nth-child(n+7){display:none}}
@media(max-width:760px){.vtabs{justify-content:flex-start}.vp-head{grid-template-columns:1fr}.vpanel .mrail .mcard:nth-child(n){display:flex}}

/* the standard: four promises numbered in kanji */
.vstd-list{list-style:none;margin:0;padding:0;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));border-top:1px solid rgba(212,179,111,.45)}
.vstd-list li{padding:30px 26px 6px 0;display:flex;flex-direction:column;gap:10px}
.vstd-list li+li{padding-left:26px;border-left:1px solid var(--line)}
.vs-n{font-family:var(--display);font-size:46px;line-height:1;color:var(--kin)}
.vstd-list b{font-family:var(--display);font-weight:500;font-size:21px;line-height:1.25}
.vstd-list span:last-child{color:var(--muted);font-size:14.5px}
.vstd-list a{color:var(--ink2)}
@media(max-width:900px){.vstd-list{grid-template-columns:repeat(2,minmax(0,1fr))}.vstd-list li:nth-child(3){border-left:0;padding-left:0}.vstd-list li:nth-child(n+3){border-top:1px solid var(--line);margin-top:20px}}
@media(max-width:560px){.vstd-list{grid-template-columns:1fr}.vstd-list li{padding-left:0!important;border-left:0!important}.vstd-list li+li{border-top:1px solid var(--line);margin-top:14px}}

/* the journey: the four steps on a gold line */
.vtime .steps{position:relative;display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:28px}
.vtime .steps::before{content:"";position:absolute;left:22px;right:22px;top:22px;height:1px;background:linear-gradient(90deg,var(--kin),rgba(212,179,111,.25))}
.vtime .steps>div{position:relative;border:0!important;padding:0!important}
.vtime .steps .n{position:relative;z-index:1;width:44px!important;height:44px!important;display:grid!important;place-items:center;border:1px solid var(--kin);border-radius:50%;background:var(--bg)!important;
  color:var(--kin)!important;font-family:var(--mono);font-size:13px!important;margin-bottom:20px!important}
.vtime .steps h3{font-family:var(--display);font-weight:500;font-size:21px}
.vtime .steps p{margin-top:8px}
@media(max-width:900px){.vtime .steps{grid-template-columns:1fr;gap:26px}.vtime .steps::before{left:22px;right:auto;top:22px;bottom:22px;width:1px;height:auto;background:linear-gradient(var(--kin),rgba(212,179,111,.2))}
  .vtime .steps>div{padding-left:66px!important}.vtime .steps .n{position:absolute!important;left:0;top:0}}

/* reviews: quotation cards with a gold mark */
.vquote .revs .rev{position:relative;background:transparent;border:0;border-top:1px solid var(--line2);border-radius:0;padding:34px 0 0}
.vquote .revs .rev::before{content:"“";position:absolute;top:-6px;left:0;font-family:var(--display);font-size:64px;line-height:1;color:var(--kin)}
.vquote .rev p{font-family:var(--display);font-size:18px;line-height:1.6;color:var(--ink)}

/* questions and guides */
.vfaq .faqlist{max-width:860px;margin:0 auto}
.vguides .gcards{gap:0;border-top:1px solid var(--line2)}
.vguides .gcards a{background:transparent!important;border:0!important;border-bottom:1px solid var(--line)!important;border-radius:0!important;padding:24px 22px 24px 0!important;box-shadow:none!important}
.vguides .gcards a h3{font-family:var(--display);font-weight:500;font-size:19px}
.vguides .gcards a:hover h3{color:var(--kin)}

/* the anniversary feature on the vault */
.feature .kicker{color:var(--kin);letter-spacing:.14em}
.feature h2{font-family:var(--display);font-weight:500}

/* product cards: the price ladder shows on pointing, the Add row stays put */
@media(hover:hover) and (pointer:fine){
  .card{position:relative}
  .card .tiers{position:static;transform:none;max-height:0;overflow:hidden;opacity:0;transition:max-height .35s var(--ease),opacity .25s;margin:0!important}
  .card:hover .tiers,.card:focus-within .tiers{max-height:120px;opacity:1;margin:0 0 10px!important}
  .card:hover,.mcard:hover{box-shadow:0 0 0 1px rgba(212,179,111,.55),0 26px 50px -30px rgba(0,0,0,.95)}
}
.card,.mcard{border-color:var(--line)}

/* the shop: a Refine drawer at every width, format tabs under the title */
.shopsec .sechead{justify-content:center;text-align:center;padding:30px 0 6px}
.shopsec .sechead h1{font-family:var(--display);font-weight:500;font-size:clamp(32px,4vw,52px)}
.shopsec .sechead p{max-width:70ch;margin:12px auto 0;color:var(--muted)}
nav.quick>a:first-child,.vtabs>button:first-child{margin-left:auto}nav.quick>a:last-child,.vtabs>button:last-child{margin-right:auto}
nav.quick{justify-content:flex-start;gap:0!important;border-bottom:1px solid var(--line);margin:18px 0 22px!important;flex-wrap:nowrap!important;overflow-x:auto;scrollbar-width:none}
nav.quick a{background:none!important;border:0!important;border-radius:0!important;padding:12px 16px!important;color:var(--muted)!important;font-size:13px!important;letter-spacing:.08em;text-transform:uppercase;white-space:nowrap;position:relative}
nav.quick a:hover{color:var(--ink)!important}
nav.quick a[aria-current]{color:var(--ink)!important}
nav.quick a[aria-current]::after{content:"";position:absolute;left:12px;right:12px;bottom:-1px;height:2px;background:var(--kin)}
@media(max-width:760px){nav.quick{justify-content:flex-start}}
.shop{display:block}
.fopen{display:inline-flex!important;align-items:center;gap:8px;min-height:42px;padding:0 18px;border-color:var(--kin)!important;color:var(--ink)!important;border-radius:999px!important}
.fopen svg{width:18px;height:18px}
html:not(.js) .fopen{display:none!important}
html.js .facets{position:fixed;top:0;bottom:0;left:0;z-index:300;width:min(400px,92vw);max-height:none;background:var(--card);padding:0 24px;border-right:1px solid rgba(212,179,111,.4);
  transform:translateX(-105%);transition:transform .35s var(--ease),box-shadow .35s;visibility:hidden;overflow:auto}
html.js.facets-open{overflow:hidden}
html.js.facets-open .facets{transform:none;visibility:visible;box-shadow:0 0 0 100vmax rgba(0,0,0,.82)}
html.js .fhead{display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:1;background:var(--card);padding:20px 0 14px;border-bottom:1px solid var(--line);margin-bottom:12px}
html.js .fhead b{font-family:var(--display);font-size:24px;font-weight:500}
.fclose{width:44px;height:44px;border-radius:50%;border:1px solid var(--line);background:var(--card);font-size:16px;cursor:pointer;color:var(--ink)}
html.js .fdone{display:block;position:sticky;bottom:0;background:var(--card);padding:14px 0 calc(14px + env(safe-area-inset-bottom));border-top:1px solid var(--line);margin-top:12px}
html:not(.js) .facets{position:static;max-height:none;margin-bottom:20px}
.rbar{border-bottom:0;padding-bottom:0;margin-bottom:22px}
.shop .pgrid{grid-template-columns:repeat(4,minmax(0,1fr))}
html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(6,minmax(0,1fr))}
@media(max-width:1180px){.shop .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(4,minmax(0,1fr))}}
@media(max-width:760px){.shop .pgrid{grid-template-columns:repeat(2,minmax(0,1fr))}html[data-view=compact] .shop .pgrid{grid-template-columns:repeat(3,minmax(0,1fr))}}
@media(prefers-reduced-motion:reduce){html.js .facets{transition:none}}

/* product page: the photo stays in view; details open and close in place */
@media(min-width:901px){.pdp>div:first-child{position:sticky;top:150px;align-self:start}}
.gal-main{background:var(--plate)!important;box-shadow:0 0 0 1px rgba(212,179,111,.35)}
.pdp h1{font-family:var(--display);font-weight:500;font-size:clamp(28px,3.2vw,42px);line-height:1.12}
.vacc{display:block!important;max-width:920px}
.vacc .acc-col{display:contents}
.acc{border:0!important;border-top:1px solid var(--line2)!important;border-radius:0!important;background:transparent!important;padding:0!important}
.vacc .acc:last-child{border-bottom:1px solid var(--line2)!important}
.acc>summary{list-style:none;display:flex;align-items:center;justify-content:space-between;gap:16px;padding:22px 0;cursor:pointer}
.acc>summary::-webkit-details-marker{display:none}
.acc>summary h2{font-family:var(--display);font-weight:500;font-size:24px;margin:0!important}
.acc>summary::after{content:"";width:12px;height:12px;flex:none;border-right:1.5px solid var(--kin);border-bottom:1.5px solid var(--kin);transform:rotate(45deg) translate(-3px,-3px);transition:transform .25s}
.acc[open]>summary::after{transform:rotate(-135deg) translate(-3px,-3px)}
.acc>summary:hover h2{color:var(--kin)}
.acc>:not(summary){padding-bottom:26px}

/* footer: the wordmark in gold leaf, the list band, then the columns */
.vfoot{border-top:1px solid var(--line);overflow:hidden}
.fwm{text-align:center;padding:64px 0 6px;user-select:none}
.fwm span{display:block;font-family:var(--display);font-weight:500;font-size:clamp(56px,14.2vw,212px);line-height:.92;letter-spacing:.05em;
  background:linear-gradient(180deg,#EED9A4 0%,#C9A55E 48%,#7E6332 100%);-webkit-background-clip:text;background-clip:text;color:transparent}
.fwm i{display:block;font-style:normal;font-size:12px;letter-spacing:.42em;color:var(--muted);margin-top:14px}
.fnews{display:flex;align-items:center;justify-content:space-between;gap:20px;border:1px solid rgba(212,179,111,.4);padding:22px 26px;margin:42px 0 48px}
.fnews b{display:block;font-family:var(--display);font-weight:500;font-size:21px;color:var(--ink)}
.fnews span{display:block;color:var(--muted);font-size:14px;margin-top:4px}
@media(max-width:640px){.fnews{flex-direction:column;align-items:flex-start}.fwm{padding-top:44px}}
@media(prefers-reduced-motion:reduce){.bx:hover .bx-ph img,.vi-list a:hover svg,.bx:hover .bx-go svg{transform:none}.vi-list a{transition:none}}
/* ---- One Piece card lists ---- */
.clvh{position:absolute!important;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0}
.cl .clhead{max-width:880px;margin-bottom:8px}
.cleye{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 16px;font-size:12.5px;font-weight:700;letter-spacing:.02em}
.cleye span{padding:5px 11px;border-radius:2px;background:var(--card);box-shadow:inset 0 0 0 1px var(--line);color:var(--ink2)}
.cleye span:first-child{background:var(--gold);color:var(--on);box-shadow:none}
.cl .lede{max-width:66ch}
.clfacts{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:10px;margin:22px 0}
.clfacts div{background:var(--card);border-radius:var(--r);padding:12px 14px;box-shadow:inset 0 0 0 1px var(--line)}
.clfacts dt{font-size:12px;color:var(--muted);font-weight:700;letter-spacing:.02em}
.clfacts dd{margin:3px 0 0;font:700 21px/1.2 var(--mono);color:var(--ink);font-variant-numeric:tabular-nums}
@media(max-width:760px){.clfacts{grid-template-columns:repeat(2,minmax(0,1fr))}.clfacts div:first-child{grid-column:1/-1}}
.clacts{display:flex;flex-wrap:wrap;gap:10px}
.clacts .btn{min-height:46px;display:inline-flex;align-items:center;justify-content:center;padding:12px 20px}
.cltools{margin-top:38px;padding-top:24px;border-top:1px solid var(--line);scroll-margin-top:90px}
.clsearch label{display:block;font-weight:700;font-size:15px;margin-bottom:8px;color:var(--ink)}
.clsearch input{width:100%;max-width:560px;min-height:50px;padding:12px 16px;font:400 16px/1.3 var(--sans);border-radius:2px;border:1px solid var(--line-strong);background:var(--card);color:var(--ink)}
.clsearch input::placeholder{color:var(--muted)}
.clsearch input:focus-visible,.clsel select:focus-visible,.clchk input:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.clsel{display:flex;flex-wrap:wrap;gap:10px 18px;align-items:center;margin:14px 0}
.clsel label{display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:var(--ink2)}
.clsel select{min-height:44px;padding:8px 12px;border-radius:2px;border:1px solid var(--line-strong);background:var(--card);color:var(--ink);font:500 15px/1.2 var(--sans)}
.clchk{min-height:44px;cursor:pointer}
.clchk input{width:20px;height:20px;accent-color:var(--gold);margin:0}
.clchips{display:flex;flex-wrap:wrap;gap:8px}
.clchips button{display:inline-flex;align-items:center;gap:7px;min-height:44px;padding:6px 13px 6px 8px;border-radius:2px;border:1px solid var(--line2);background:var(--card);color:var(--ink);font:600 14px/1 var(--sans);cursor:pointer;transition:background-color .15s ease,border-color .15s ease,color .15s ease}
.clchips button:first-child{padding-left:14px}
.clchips button span{color:var(--muted);font-weight:500;font-variant-numeric:tabular-nums}
.clchips button:hover{border-color:var(--line-strong)}
.clchips button[aria-pressed="true"]{background:var(--gold);color:var(--on);border-color:var(--gold)}
.clchips button[aria-pressed="true"] span{color:inherit;opacity:.8}
.clchips button:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.clcount{margin:14px 0 0;font-size:14px;color:var(--muted)}
.clwrap{margin-top:12px;background:var(--card);border-radius:var(--r);box-shadow:inset 0 0 0 1px var(--line);overflow-x:auto}
.cltable{width:100%;border-collapse:collapse;font-size:14px;color:var(--ink)}
.cltable thead th{background:var(--card2);text-align:left;font-size:12px;font-weight:700;letter-spacing:.03em;color:var(--muted);padding:11px 12px;border-bottom:1px solid var(--line);white-space:nowrap}
.cltable thead abbr{text-decoration:none;cursor:help}
.cltable td,.cltable tbody th{padding:10px 12px;border-bottom:1px solid var(--hair);vertical-align:top;text-align:left}
.cltable tbody tr:last-child td,.cltable tbody tr:last-child th{border-bottom:0}
.cltable tbody tr:hover{background:var(--card2)}
.cltable tr[hidden]{display:none}
.cltable .cno{font:600 13px/1.4 var(--mono);white-space:nowrap;color:var(--ink2);font-variant-numeric:tabular-nums}
.cltable .cnm{font-weight:700;min-width:180px}
.cnm .ja{display:block;font-weight:400;font-size:12px;color:var(--muted);margin-top:2px}
.pa{display:inline-block;font-size:11px;font-weight:700;padding:2px 7px;border-radius:2px;vertical-align:1px;box-shadow:inset 0 0 0 1px var(--gold);color:var(--gold)}
.rb{display:inline-block;min-width:36px;text-align:center;padding:3px 6px;border-radius:2px;font:700 11.5px/1.35 var(--sans);letter-spacing:.03em;white-space:nowrap}
.ccl{white-space:nowrap}
.cdot{display:inline-block;width:10px;height:10px;border-radius:50%;margin-right:5px;vertical-align:-1px;box-shadow:inset 0 0 0 1px rgba(127,127,127,.35)}
.cdot+.cdot{margin-left:-9px}
.c-red{background:#D7263D}.c-green{background:#1E8A4C}.c-blue{background:#1F6FD1}.c-purple{background:#7B3FB5}.c-black{background:#1B1B1B}.c-yellow{background:#F2C230}
.cltable .cnum{font-variant-numeric:tabular-nums;white-space:nowrap}
.cltable .ctr{color:var(--ink2);min-width:190px;font-size:13px}
.clempty{padding:30px 20px;text-align:center;background:var(--card);border-radius:var(--r);box-shadow:inset 0 0 0 1px var(--line);margin-top:12px}
.clempty p{margin:0 0 14px;color:var(--ink2)}
@media(max-width:760px){
  .clwrap{background:none;box-shadow:none;overflow:visible;border-radius:0}
  .cltable thead{display:none}
  .cltable,.cltable tbody{display:block}
  .cltable tbody tr{display:flex;flex-wrap:wrap;align-items:center;gap:6px 12px;background:var(--card);border-radius:var(--r);box-shadow:inset 0 0 0 1px var(--line);padding:12px 14px;margin-bottom:10px}
  .cltable tbody tr:hover{background:var(--card)}
  .cltable td,.cltable tbody th{padding:0;border:0}
  .cltable .cno{order:1}.cltable .crr{order:2;margin-left:auto}
  .cltable .cnm{order:3;flex-basis:100%;min-width:0;font-size:16px}
  .cltable .ccl{order:4;font-size:13px}
  .cltable .cty,.cltable .cnum,.cltable .cat{order:5;font-size:13px;color:var(--ink2)}
  .cltable td[data-l]::before{content:attr(data-l) " ";color:var(--muted)}
  .cltable .cty::before{content:none!important}
  .cltable .ctr{order:6;flex-basis:100%;min-width:0;font-size:12.5px;color:var(--muted)}
  .cltable .ctr::before{content:none!important}
  .cltable td:empty{display:none}
}
.clmore{margin-top:44px}
.clmore .prose h2{margin-top:34px}
.clmore .prose h2:first-child{margin-top:0}
.clleaders{list-style:none;padding:0!important;margin:14px 0 0;display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:8px}
.clleaders li{margin:0!important;padding:10px 14px;background:var(--card);border-radius:var(--r);box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-wrap:wrap;gap:4px 10px;align-items:center;font-size:14.5px}
.clleaders li::before{content:none!important}
.clleaders .cno{font:600 12.5px/1.4 var(--mono);color:var(--muted)}
.clleaders b{color:var(--ink)}
.clleaders .ccl{margin-left:auto;font-size:13px;color:var(--ink2)}
@media(max-width:560px){.clleaders{grid-template-columns:1fr}}
.clrar{width:100%;max-width:520px;border-collapse:collapse;font-size:14.5px;margin:12px 0}
.clrar th,.clrar td{padding:9px 10px;border-bottom:1px solid var(--line);text-align:left}
.clrar td{font-variant-numeric:tabular-nums;font-family:var(--mono)}
.clrar thead th{font-size:12px;color:var(--muted);letter-spacing:.03em}
.clrar tbody th{font-weight:600;color:var(--ink)}
.clrar .tot th,.clrar .tot td{font-weight:800;border-bottom:0;font-size:14.5px}
.clnote{font-size:14px;color:var(--muted)}
.clbuy{margin-top:48px;scroll-margin-top:90px}
.clbuy .grid{grid-template-columns:repeat(auto-fill,minmax(240px,1fr))}
.clfaq{margin-top:48px;max-width:820px}
.clfaq details{border-bottom:1px solid var(--line);padding:4px 0}
.clfaq summary{cursor:pointer;list-style:none;padding:14px 32px 14px 0;font-weight:700;font-size:16px;color:var(--ink);position:relative;min-height:44px}
.clfaq summary::-webkit-details-marker{display:none}
.clfaq summary::after{content:"+";position:absolute;right:4px;top:12px;font-size:20px;color:var(--gold);transition:transform .2s ease}
.clfaq details[open] summary::after{transform:rotate(45deg)}
.clfaq summary:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.clfaq p{margin:0 0 16px;color:var(--ink2);line-height:1.7}
.clother{margin-top:48px}
.cltiles{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:14px}
.cltiles.sm{grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:10px;margin-top:14px}
.cltile{display:flex;flex-direction:column;gap:6px;padding:18px 18px 16px;background:var(--card);border-radius:var(--r);box-shadow:inset 0 0 0 1px var(--line);text-decoration:none;color:var(--ink);transition:transform .2s ease,box-shadow .2s ease}
.cltile:hover{transform:translateY(-3px);box-shadow:inset 0 0 0 1px var(--gold),0 18px 30px -22px rgba(0,0,0,.45)}
.cltile:focus-visible{outline:3px solid var(--gold);outline-offset:2px}
.cltile .code{font:700 12.5px/1.3 var(--mono);color:var(--gold);letter-spacing:.04em}
.cltile b{font:700 19px/1.25 var(--display);color:var(--ink)}
.cltiles.sm .cltile b{font-size:15.5px}
.cltile .ja{font-size:13px;color:var(--muted)}
.cltile .meta{font-size:13.5px;color:var(--ink2);line-height:1.5}
.cltile .go{margin-top:auto;padding-top:6px;font-size:14px;font-weight:700;color:var(--gold)}
.cltile.all{background:var(--card2)}
.clsrc{margin-top:36px;font-size:12.5px;color:var(--muted);max-width:820px}
.clcard{margin:18px 0 0}
.clcard a{font-weight:700}
.clhub{margin-top:36px}
.clhub h2{margin-bottom:4px}
.clhub>p{color:var(--ink2);margin:0}
@media(prefers-reduced-motion:reduce){.cltile,.clchips button,.clfaq summary::after{transition:none}.cltile:hover{transform:none}}
.r-L{box-shadow:inset 0 0 0 1px #D4B36F;color:#D4B36F}.r-SEC{background:#D4B36F;color:#0A0A0B}.r-SR{background:#2A1410;color:#F4A090;box-shadow:inset 0 0 0 1px #5A2A20}
.r-R{background:#17202C;color:#A9C4E6}.r-UC{background:#16211A;color:#A9D19D}.r-C{background:#1C1C1F;color:#CFC8BC;box-shadow:inset 0 0 0 1px #2E2E33}.r-SP{background:#B7A6F2;color:#0A0A0B}.r-TR{background:#E5533D;color:#0A0A0B}
.cl h1,.cltile b,.clmore .prose h2,.clfaq h2,.clother h2,.clbuy h2{font-family:var(--display);font-weight:600}
.clfacts dd{font-weight:500}
.cltile:hover{box-shadow:inset 0 0 0 1px var(--gold),0 22px 40px -26px rgba(0,0,0,.95)}
.c-black{box-shadow:inset 0 0 0 1px #75706A}
.cleye span{text-transform:uppercase;letter-spacing:.14em;font-size:11px;font-weight:600}
.cleye span[lang]{text-transform:none;letter-spacing:.04em}
.clgh{margin:30px 0 14px;font-size:clamp(19px,2vw,23px)}
.clhead+.clgh{margin-top:10px}
.cltable.pk .cnm a{color:var(--ink);text-decoration:none}
.cltable.pk .cnm a:hover{text-decoration:underline}
.cltable .cpx{font:700 14px/1.4 var(--mono);white-space:nowrap;font-variant-numeric:tabular-nums}
.cltable .cbuy{width:1%;white-space:nowrap}
.cltable .cbuy form{margin:0}
.cltable .cbuy .btn{min-height:44px;min-width:64px;padding:8px 14px;font-size:13.5px;display:inline-flex;align-items:center;justify-content:center}
.cltable.pk td,.cltable.pk tbody th{vertical-align:middle;padding-top:7px;padding-bottom:7px}
.clso{font-size:13px;color:var(--muted)}
.e-grass{background:#3FA34D}.e-fire{background:#E4572E}.e-water{background:#2F80ED}.e-lightning{background:#F2C94C}.e-psychic{background:#A259C8}.e-fighting{background:#B86B3C}.e-darkness{background:#2D2A32}.e-metal{background:#8E99A4}.e-dragon{background:#B8913A}.e-colorless{background:#E6E1D6}
.cltop{padding-left:0!important;list-style:none;counter-reset:t;margin:14px 0}
.cltop li{counter-increment:t;display:flex;flex-wrap:wrap;align-items:center;gap:6px 10px;padding:10px 0;border-bottom:1px solid var(--line);margin:0!important}
.cltop li::before{content:counter(t);font:700 13px/1 var(--mono);color:var(--gold);width:22px}
.cltop li b{margin-left:auto;font-family:var(--mono);color:var(--ink)}
.cltop .cno{font:600 12.5px/1.4 var(--mono);color:var(--muted)}
@media(max-width:760px){
  .cltable.pk .cpx{order:5;margin-left:auto;font-size:15px}
  .cltable.pk .cbuy{order:6;width:auto}
  .cltable.pk .ccl{order:4}
  .cltable.pk tbody tr{padding:10px 12px}
}
.r-SIR{background:#D4B36F;color:#0A0A0B}.r-IR{background:#2A2316;color:#E6CB8E;box-shadow:inset 0 0 0 1px #5A4A26}.r-UR{background:#E5533D;color:#0A0A0B}
.r-RR{background:#17202C;color:#A9C4E6;box-shadow:inset 0 0 0 1px #2C3E57}.r-U{background:#16211A;color:#A9D19D}.r-PR{background:#1C1C1F;color:#B7A6F2;box-shadow:inset 0 0 0 1px #3A3360}.r-CLC{background:#B7A6F2;color:#0A0A0B}.r-E{background:#1C1C1F;color:#CFC8BC}
.cltable.pk .cnm a{color:var(--ink)}
.clgh{font-family:var(--display);font-weight:600}
</style>
</head>
<body class="pg-<?= h($page) ?>">

<div class="strip"><div class="wrap">
  <span class="st"><b>We ship worldwide</b> · <?= h($CONFIG['strip_text']) ?></span>
  <?php if($CONFIG['strip_link_text']): ?><a class="sl" href="<?= h($CONFIG['strip_link_url'] ?: url('catalog')) ?>"><?= h($CONFIG['strip_link_text']) ?></a><?php endif; ?>
</div></div>

<header class="site vh">
  <div class="wrap vbar">
    <div class="vl">
      <button class="menubtn" type="button" aria-controls="mnav" aria-expanded="false" aria-label="Open the menu"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
      <button class="vsbtn" type="button" aria-controls="vsearch" aria-expanded="false" title="Search (press /)"><svg viewBox="0 0 24 24" width="19" height="19" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" d="M10.5 18a7.5 7.5 0 1 0 0-15 7.5 7.5 0 0 0 0 15Zm5.3-2.2L21 21"/></svg><span>Search</span></button>
      <a class="vlink" href="<?= url('track') ?>">Track an order</a>
    </div>
    <a class="brand vbrand" href="<?= h(url('home')) ?>" aria-label="<?= h($CONFIG['brand']) ?> home">
      <?= brand_svg('logo-mark', 'logo', 'lg-h') ?: '<span class="logo" aria-hidden="true">'.h(brand_mark()).'</span>' ?>
      <span class="wm"><?= brand_svg('wordmark', 'word') ?: '<span class="mk">'.h($CONFIG['brand']).'</span>' ?><span class="kj"><?= h($CONFIG['kanji']) ?><span class="x"> · Japan wholesale</span></span></span>
    </a>
    <div class="tools">
      <a class="vlink" href="<?= url('quote') ?>">Bulk quote</a>
      <select class="pick" onchange="location.href=this.value" aria-label="Currency">
        <?php $here_args = $_GET; unset($here_args['p'], $here_args['id'], $here_args['s'], $here_args['c'], $here_args['g'], $here_args['pg']);
        if($from_path && isset($from_path['cat'])) unset($here_args['cat']);
        $here = $page === 'notfound' ? 'home' : $page;
        foreach($CURRENCIES as $code=>$m):
          $u = $here_args; $u['cur'] = $code;
          $u += ($canon_args[$here] ?? []); ?>
          <option value="<?= h(url($here, $u)) ?>" <?= cur_code()===$code?'selected':'' ?>><?= h($code) ?></option>
        <?php endforeach; ?>
      </select>
      <a class="cartbtn" href="<?= url('cart') ?>" aria-label="Cart, <?= cart_units() ?> item<?= cart_units()===1?'':'s' ?>"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M3 4.75A.75.75 0 0 1 3.75 4h1.6a1.5 1.5 0 0 1 1.46 1.16L7.06 6.5H19.5a1 1 0 0 1 .97 1.24l-1.5 6A1 1 0 0 1 18 14.5H8.6l.3 1.5H18a.75.75 0 0 1 0 1.5H8.5a1.25 1.25 0 0 1-1.22-1l-1.9-9.4-.2-.85H3.75A.75.75 0 0 1 3 4.75ZM9 21a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Zm8 0a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3Z"/></svg><span class="cl">Order</span><?php if(cart_units()): ?><span class="ct"><?= money(cart_total()) ?></span><?php endif; ?> <b><?= cart_units() ?></b></a>
    </div>
  </div>
  <div class="vsearch" id="vsearch" hidden><div class="wrap">
    <form class="search vs-form" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" method="get" role="search">
      <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?>
      <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search a set, card or SKU" aria-label="Search products" autocomplete="off">
      <button type="submit">Search</button>
    </form>
    <p class="vs-pop"><span>Often searched:</span> <a href="<?= h(url('catalog', ['q'=>'151'])) ?>">151</a> <a href="<?= h(url('catalog', ['q'=>'Charizard'])) ?>">Charizard</a> <a href="<?= h(url('catalog', ['q'=>'30th Celebration'])) ?>">30th Celebration</a> <a href="<?= h(url('catalog', ['q'=>'Umbreon'])) ?>">Umbreon</a> <a href="<?= h(url('catalog', ['type'=>'booster-boxes', 'lang'=>'japanese'])) ?>">Japanese booster boxes</a></p>
  </div></div>
  <nav class="catbar" aria-label="Main"><div class="wrap">
    <?php $MENU = main_menu();
    foreach($MENU as $mi_): [$ml, $mu, $mon, $mcols] = $mi_; $mwide = ($mi_[4] ?? '') === 'wide'; $mcols = array_values(array_filter($mcols, fn($c)=>$c[1])); ?>
      <div class="mi<?= $mcols ? ' has' : '' ?>">
        <a class="top<?= $mon ? ' on' : '' ?>" href="<?= h($mu) ?>"<?= $mcols ? ' aria-haspopup="true"' : '' ?>><?= h($ml) ?><?php if($mcols): ?><svg viewBox="0 0 10 10" aria-hidden="true"><path d="M1.5 3.5 5 7l3.5-3.5" fill="none" stroke="currentColor" stroke-width="1.6"/></svg><?php endif; ?></a>
        <?php if($mcols): ?><div class="mm<?= $mwide ? ' wide' : '' ?>"><div class="mm-in">
          <?php foreach($mcols as $col_): [$ct, $cl] = $col_; ?><div><b><?php if(!empty($col_[2])): ?><a href="<?= h($col_[2]) ?>"><?= h($ct) ?></a><?php else: ?><?= h($ct) ?><?php endif; ?></b><ul><?php foreach($cl as [$tl, $tu]): ?><li><a href="<?= h($tu) ?>"><?= h($tl) ?></a></li><?php endforeach; ?></ul></div><?php endforeach; ?>
          <?php if(!$mwide): ?><div class="mm-cta"><b>Ordering by the case?</b><p>Every product lists its bulk prices. Need full cases or a standing order? We'll price it for you.</p><a class="btn" href="<?= url('quote') ?>">Get a quote</a></div><?php endif; ?>
        </div></div><?php endif; ?>
      </div>
    <?php endforeach; ?>
  </div></nav>
</header>
<script>(function(){var b=document.querySelector('.vsbtn'),p=document.getElementById('vsearch');if(!b||!p)return;var i=p.querySelector('input[type=search]');
function set(o){p.hidden=!o;b.setAttribute('aria-expanded',o?'true':'false');document.documentElement.classList.toggle('vs-open',o);if(o)setTimeout(function(){i.focus();i.select()},30);}
b.addEventListener('click',function(){set(p.hidden)});
document.addEventListener('keydown',function(e){if(e.key==='Escape'&&!p.hidden){set(false);b.focus()}else if(e.key==='/'&&p.hidden&&!/INPUT|TEXTAREA|SELECT/.test((document.activeElement||{}).tagName||'')){e.preventDefault();set(true)}});
document.addEventListener('click',function(e){if(!p.hidden&&!p.contains(e.target)&&!b.contains(e.target))set(false)});})();</script>

<?php /* phones and tablets: the whole menu, sets included, in a panel that slides in from the left */ ?>
<dialog class="drawer" id="mnav" aria-label="Menu" data-lenis-prevent>
  <div class="dr-head">
    <span class="dr-t">Menu</span>
    <button type="button" class="dr-x" data-close aria-label="Close the menu"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg></button>
  </div>
  <form class="search dr-search" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" method="get" role="search">
    <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?>
    <input type="search" name="q" placeholder="Search a set, card or SKU" aria-label="Search products">
    <button type="submit">Search</button>
  </form>
  <nav class="dr-nav" aria-label="Menu">
    <?php foreach($MENU as [$ml, $mu, $mon, $mcols]): $mcols = array_values(array_filter($mcols, fn($c)=>$c[1]));
      if(!$mcols): ?><a class="dr-top<?= $mon ? ' on' : '' ?>" href="<?= h($mu) ?>"><?= h($ml) ?></a>
      <?php else: ?><details<?= $mon ? ' open' : '' ?>><summary class="dr-top<?= $mon ? ' on' : '' ?>"><?= h($ml) ?></summary>
        <div class="dr-sub"><a class="dr-all" href="<?= h($mu) ?>">All <?= h($ml) ?> →</a>
          <?php foreach($mcols as $col_): ?><div class="dr-col"><b><?= h($col_[0]) ?></b><?php foreach($col_[1] as [$tl, $tu]): ?><a href="<?= h($tu) ?>"><?= h($tl) ?></a><?php endforeach; ?></div><?php endforeach; ?>
        </div></details>
      <?php endif; endforeach; ?>
    <a class="dr-top" href="<?= url('quote') ?>">Request a bulk quote</a>
  </nav>
  <div class="dr-foot">
    <a href="<?= url('shipping') ?>">Shipping &amp; customs</a>
    <?php if(info_page('delivery-guarantee')): ?><a href="<?= h(url('page', ['pg'=>'delivery-guarantee'])) ?>">Delivery guarantee</a><?php endif; ?>
    <a href="<?= url('track') ?>">Track an order</a>
    <a href="<?= url('contact') ?>">Contact</a>
  </div>
</dialog>

<main>
<?php if(!empty($_SESSION['flash'])): ?>
  <div class="wrap"><div class="notice flashbar" role="status"><div><?php foreach($_SESSION['flash'] as $msg) echo '<div>'.h($msg).'</div>'; ?></div>
    <?php if(!empty($_SESSION['flash_cart']) && $page !== 'cart' && cart_lines()): ?><div class="fb-go"><span>Order: <?= cart_units() ?> item<?= cart_units()===1?'':'s' ?> · <b><?= money(cart_total()) ?></b></span>
      <a class="btn g" href="<?= url('cart') ?>">View order</a><a class="btn" href="<?= url('checkout') ?>">Checkout</a></div><?php endif; ?></div></div>
<?php unset($_SESSION['flash'], $_SESSION['flash_cart']); endif; ?>
<?php if(count($crumbs) > 1): ?>
  <nav class="wrap crumbs" aria-label="Breadcrumb"><?php foreach($crumbs as $i=>[$label, $pg, $args]):
    echo $i ? ' / ' : '';
    echo $pg !== '' ? '<a href="'.h(url($pg, $args)).'">'.h($label).'</a>' : '<span aria-current="page">'.h($label).'</span>';
  endforeach; ?></nav>
<?php endif; ?>
<?php if($page==='home'): ?>

  <?php /* the vault hero: a centred headline over five products fanned out in 3D, the 30th Celebration ETB in the middle.
     The fan opens as the page scrolls and turns toward the pointer (assets/motion.js); with reduced motion it stays still */
  $hetb_ = product('30th-celebration-elite-trainer-box');
  $hero_ = site_pic(SITE_HERO, ['30th-celebration-elite-trainer-box', 'pokemon-30th-celebration-pokemon-center-elite-trainer-box']);
  $fan_ = []; $fseen_ = [];
  $fpick_ = function($ps) use(&$fseen_){ foreach(photo_picks(array_values($ps), 30) as $p_) if(!isset($fseen_[$p_['id']]) && ($ph_ = photos($p_['id']))){ $fseen_[$p_['id']] = 1; return [$p_, $ph_[0]]; } return null; };
  if($hetb_) $fseen_[$hetb_['id']] = 1;
  $fl2_ = $fpick_(array_filter($in_stock, fn($p)=>$p['cat'] === 'onepiece' && ptype($p) === 'booster-boxes'));
  $fl1_ = $fpick_(array_filter($in_stock, fn($p)=>product_lang($p) === 'Japanese' && ptype($p) === 'booster-boxes' && $p['cat'] !== 'onepiece'));
  $fr1_ = $fpick_(array_filter($in_stock, fn($p)=>ptype($p) === 'upc'));
  $sgl_ = array_filter($in_stock, fn($p)=>in_array(ptype($p), ['singles', 'graded'], true)); usort($sgl_, fn($a, $b)=>$b['ladder'][0][1] <=> $a['ladder'][0][1]);
  $fr2_ = $fpick_(array_slice($sgl_, 0, 40));
  if($hero_ === '' && $hetb_ && ($ph_ = photos($hetb_['id']))) $hero_ = $ph_[0];
  $fc_ = $hero_ !== '' ? [$hetb_, $hero_] : $fpick_(new_first($in_stock));
  foreach(['l2'=>$fl2_, 'l1'=>$fl1_, 'c'=>$fc_, 'r1'=>$fr1_, 'r2'=>$fr2_] as $k_=>$f_) if($f_) $fan_[$k_] = $f_;
  $max_off = 0; foreach($in_stock as $p_){ $t_ = tiers($p_); $max_off = max($max_off, (int)end($t_)[2]); } ?>
  <section class="vhero">
    <div class="wrap vh-copy">
      <span class="ey">For card shops &amp; resellers · trade prices · <span lang="ja">日本直送</span></span>
      <h1><?= h($CONFIG['hero_title']) ?></h1>
      <p class="lede"><?= h($CONFIG['hero_lede']) ?></p>
      <div class="hero-cta">
        <a class="btn" href="<?= url('catalog') ?>">Browse wholesale stock</a>
        <a class="btn g" href="<?= (info_page('wholesale') ? url('page', ['pg'=>'wholesale']) : url('how')) ?>">See trade terms</a>
      </div>
    </div>
    <?php if(count($fan_) >= 3): ?>
    <div class="vfan" data-tilt="5" data-fan>
      <div class="vf-in" data-tilt-in>
        <span class="vf-glow" aria-hidden="true"></span>
        <?php foreach($fan_ as $k_=>[$fp_, $fsrc_]): ?>
        <a class="vf vf-<?= $k_ ?>" href="<?= h($fp_ ? url('product', ['id'=>$fp_['id']]) : url('catalog')) ?>"<?= $k_ === 'c' ? '' : ' tabindex="-1"' ?>><?= img_tag($fsrc_, $fp_ ? $fp_['name'] : 'Pokémon TCG 30th Celebration Elite Trainer Box', $k_ === 'c' ? '(max-width:760px) 56vw, 360px' : '(max-width:760px) 30vw, 220px', $k_ === 'c') ?></a>
        <?php endforeach; ?>
        <span class="vf-floor" aria-hidden="true"></span>
      </div>
    </div>
    <?php endif; ?>
    <div class="wrap"><dl class="vstats">
      <div><dt>Lines in stock</dt><dd><?= number_format(count($in_stock)) ?></dd></div>
      <?php if($max_off >= 5): ?><div><dt>Bulk saving, up to</dt><dd><?= $max_off ?>%</dd></div><?php endif; ?>
      <div><dt>Dispatch after payment</dt><dd><?= (int)$CONFIG['hold_hours'] ?>h</dd></div>
      <div><dt>Approval needed</dt><dd>None</dd></div>
    </dl></div>
  </section>

  <?php /* the collection: six ranges as a bento of unequal tiles. Each tile shows one photo of its newest product, never the same product twice */
  $lang_ = fn($l)=>array_filter($PRODUCTS, fn($p)=>$p['cat'] !== 'onepiece' && $p['cat'] !== 'accessories' && product_lang($p) === $l);
  $bt_ = [];
  if($ps_ = $lang_('English')) $bt_[] = ['Pokémon English', url('catalog', ['lang'=>'english']), $ps_, 'ETBs, booster boxes, bundles, UPCs and singles in English.'];
  if($ps_ = $lang_('Japanese')) $bt_[] = ['Pokémon Japanese', url('catalog', ['lang'=>'japanese']), $ps_, 'Japanese booster boxes and singles, months ahead of English.'];
  if(isset($CATEGORIES['onepiece']) && ($ps_ = array_filter($PRODUCTS, fn($p)=>$p['cat'] === 'onepiece'))) $bt_[] = ['One Piece', url('catalog', ['cat'=>'onepiece']), $ps_, 'Booster boxes, extra boosters and starter decks.'];
  if(($c_ = collection_by_slug('pokemon-center-elite-trainer-boxes')) && ($ps_ = collection_products($c_))) $bt_[] = ['Pokémon Center ETBs', url('collection', ['c'=>'pokemon-center-elite-trainer-boxes']), $ps_, 'The Pokémon Center edition of each ETB.'];
  if(($c_ = collection_by_slug('pokemon-ultra-premium-collections')) && ($ps_ = collection_products($c_))) $bt_[] = ['Ultra-Premium Collections', url('collection', ['c'=>'pokemon-ultra-premium-collections']), $ps_, 'The flagship boxes of each era, sealed.'];
  if(isset($CATEGORIES['accessories']) && ($ps_ = array_filter($PRODUCTS, fn($p)=>$p['cat'] === 'accessories'))) $bt_[] = ['Accessories', url('catalog', ['cat'=>'accessories']), $ps_, 'Sleeves, binders, deck boxes and playmats.'];
  $used_ = $fseen_;
  foreach($bt_ as &$b_){
    $b_[4] = '';
    foreach(photo_picks($b_[2], 12) as $p_) if(!isset($used_[$p_['id']])){ $used_[$p_['id']] = 1; $b_[4] = photos($p_['id'])[0]; break; }
  } unset($b_);
  if($bt_): ?>
  <section class="hsec vbento"><div class="wrap">
    <div class="vhead" data-rv><span class="ey">The collection · 蔵</span><h2>Wholesale ranges, ready to ship</h2>
      <p>English and Japanese Pokémon, the One Piece Card Game, and the sleeves and binders your customers ask for at the counter.</p></div>
    <ul class="bento">
      <?php foreach($bt_ as $i_=>[$bl, $bu, $bps, $bd, $bph]): ?>
      <li class="bx bx<?= $i_ + 1 ?>" data-rv data-tilt="3" data-persp="1100"><div class="bx-in" data-tilt-in>
        <div class="bx-ph" aria-hidden="true"><?= $bph ? img_tag($bph, '', $i_ === 0 ? '(max-width:760px) 80vw, 520px' : '(max-width:760px) 40vw, 260px') : '' ?></div>
        <div class="bx-t">
          <span class="bx-n"><?= number_format(count($bps)) ?> products</span>
          <h3><a href="<?= h($bu) ?>"><?= h($bl) ?></a></h3>
          <p><?= h($bd) ?></p>
          <span class="bx-go" aria-hidden="true">Open shelf <svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
        </div>
      </div></li>
      <?php endforeach; ?>
    </ul>
  </div></section>
  <?php endif; ?>

  <?php /* new in: a sideways carousel of new releases and preorders */
  $coll_ = fn($slug)=>($c_ = collection_by_slug($slug)) ? collection_products($c_) : [];
  $orderable = fn($ps)=>array_values(array_filter($ps, 'can_order'));
  $new_ = new_first($orderable(array_filter($PRODUCTS, fn($p)=>in_array($p['status'], ['new', 'preorder'], true))));
  $new_ = array_merge(photo_picks($new_, count($new_)), array_values(array_filter($new_, fn($p)=>!photos($p['id']))));
  $n_pre_ = count(array_filter($PRODUCTS, fn($p)=>$p['status'] === 'preorder'));
  if(count($new_) >= 4): ?>
  <section class="hsec vcar"><div class="wrap">
    <div class="vhead vhead-row" data-rv><div><span class="ey">Just in · 新着</span><h2>New releases and preorders</h2>
      <p>Fresh stock and the sets arriving next. Reserve your allocation today; we invoice only once your stock is confirmed.</p></div>
      <div class="car-nav"><a href="<?= h(url('catalog', ['avail'=>'preorder'])) ?>">All preorders (<?= (int)$n_pre_ ?>) →</a>
        <button type="button" class="car-b" data-car="-1" aria-label="Scroll back"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6-6-6 6-6"/></svg></button>
        <button type="button" class="car-b" data-car="1" aria-label="Scroll forward"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></button></div></div>
    <div class="car" data-car-track tabindex="0" aria-label="New releases and preorders"><?php foreach(array_slice($new_, 0, 14) as $p) mini_card($p); ?></div>
  </div></section>
  <?php endif; ?>

  <?php /* the catalogue by format: a numbered index; pointing at a line shows that format's photo beside the list */
  $tc_ = ptype_counts(); $tused_ = $used_;
  $types_ = []; $tsets_ = [];
  $by_t_ = []; foreach($PRODUCTS as $p) $by_t_[ptype($p)][] = $p;
  foreach(PTYPES as $t_=>[$tl_]) if($tc_[$t_] && $t_ !== 'cases'){
    $ph_ = ''; $picks_ = photo_picks($by_t_[$t_] ?? [], 40);
    foreach([true, false] as $fresh_){
      foreach($picks_ as $p_) if(!isset($tused_[$p_['id']]) && (!$fresh_ || $p_['set'] === '' || !isset($tsets_[$p_['set']]))){
        $tused_[$p_['id']] = 1; $tsets_[$p_['set']] = 1; $ph_ = photos($p_['id'])[0]; break 2;
      }
    }
    $types_[] = [$tl_, url('catalog', ['type'=>$t_]), $tc_[$t_], $ph_];
  }
  if(count($types_) > 3): ?>
  <section class="hsec vindex"><div class="wrap vi-grid">
    <div class="vi-side" data-rv>
      <span class="ey">The ledger · 目録</span><h2>Buy wholesale by product type</h2>
      <p>Booster boxes, ETBs, cases or singles: open a format, then narrow it by game, language or set.</p>
      <div class="vi-frame" aria-hidden="true"><?php foreach($types_ as $i_=>[, , , $tp_]) if($tp_) echo '<span class="vi-img'.($i_ === 0 ? ' on' : '').'" data-vi="'.$i_.'">'.img_tag($tp_, '', '360px').'</span>'; ?></div>
    </div>
    <ol class="vi-list" data-rv>
      <?php foreach($types_ as $i_=>[$tl_, $tu_, $tn_, $tp_]): ?>
      <li><a href="<?= h($tu_) ?>" data-vi="<?= $i_ ?>"><span class="vi-n"><?= sprintf('%02d', $i_ + 1) ?></span><span class="vi-th" aria-hidden="true"><?= $tp_ ? img_tag($tp_, '', '56px') : '' ?></span><span class="vi-t"><?= h($tl_) ?></span><span class="vi-c"><?= number_format((int)$tn_) ?></span><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6"/></svg></a></li>
      <?php endforeach; ?>
    </ol>
  </div></section>
  <?php endif; ?>

  <?php /* the shelves: one section, a tab for each range. Every product is in the page, so search engines and visitors without scripts see all of them */
  $eng_ = $orderable(array_filter($PRODUCTS, fn($p)=>product_lang($p) === 'English' && in_array($p['cat'], ['etb', 'boxes', 'premium'], true) && $p['status'] !== 'preorder' && empty($p['pack'])));
  usort($eng_, fn($a, $b)=>[$a['status'] !== 'new', $b['ladder'][0][1]] <=> [$b['status'] !== 'new', $a['ladder'][0][1]]);
  $slab_ = array_values(array_filter($sgl_, fn($p)=>can_order($p) && photos($p['id'])));
  $shelves_ = [
    ['English sealed', 'Elite Trainer Boxes, Pokémon Center ETBs, booster boxes and Ultra-Premium Collections, all in English.', $eng_, 'All English', url('catalog', ['lang'=>'english'])],
    ['Japanese boxes', 'Japanese booster boxes in their shrink wrap, from the newest Mega Evolution sets back to Eevee Heroes and Blue Sky Stream.', $orderable($coll_('japanese-pokemon-booster-boxes')), 'All Japanese boxes', url('collection', ['c'=>'japanese-pokemon-booster-boxes'])],
    ['One Piece', 'One Piece Card Game boosters from OP-01 Romance Dawn onward, with extra boosters, premium boosters and starter decks.', isset($CATEGORIES['onepiece']) ? $orderable(array_filter($PRODUCTS, fn($p)=>$p['cat'] === 'onepiece')) : [], 'All One Piece', isset($CATEGORIES['onepiece']) ? url('catalog', ['cat'=>'onepiece']) : ''],
    ['Singles & slabs', 'The most sought-after single cards and graded slabs on our shelves right now.', $slab_, 'All singles', url('catalog', ['type'=>'singles'])],
  ];
  $shelves_ = array_values(array_filter($shelves_, fn($s)=>count($s[2]) >= 4));
  if($shelves_): ?>
  <section class="hsec vshelf"><div class="wrap">
    <div class="vhead" data-rv><span class="ey">From the shelves · 棚</span><h2>Pick a shelf to restock</h2></div>
    <div class="vtabs" role="tablist" aria-label="Shelves" data-rv>
      <?php foreach($shelves_ as $i_=>[$sl_]): ?><button type="button" role="tab" id="vt<?= $i_ ?>" aria-controls="vp<?= $i_ ?>" aria-selected="<?= $i_ ? 'false' : 'true' ?>"<?= $i_ ? ' tabindex="-1"' : '' ?>><?= h($sl_) ?></button><?php endforeach; ?>
    </div>
    <?php foreach($shelves_ as $i_=>[$sl_, $sd_, $sp_, $sll_, $su_]):
      $sp_ = array_merge(photo_picks($sp_, count($sp_)), array_values(array_filter($sp_, fn($p)=>!photos($p['id'])))); ?>
    <div class="vpanel" role="tabpanel" id="vp<?= $i_ ?>" aria-labelledby="vt<?= $i_ ?>"<?= $i_ ? ' data-off' : '' ?>>
      <div class="vp-head"><h3><?= h($sl_) ?></h3><p><?= h($sd_) ?></p><?php if($su_ !== ''): ?><a href="<?= h($su_) ?>"><?= h($sll_) ?> (<?= number_format(count($sp_)) ?>) →</a><?php endif; ?></div>
      <div class="mrail"><?php foreach(array_slice($sp_, 0, 8) as $p) mini_card($p); ?></div>
    </div>
    <?php endforeach; ?>
  </div></section>
  <?php endif; ?>

  <?php /* the 30th Celebration feature: what's inside the Elite Trainer Box, pictured and listed */
  $f30 = set_by_slug('30th-celebration'); $etb30 = product('30th-celebration-elite-trainer-box');
  if($f30): ?>
  <section class="feature"><div class="wrap fgrid" data-rv>
    <a data-tilt="4" data-persp="1200" class="f30<?= is_file(FK_ROOT.'/'.SITE_ETB_IN) ? '' : ' ph' ?>" href="<?= h($etb30 ? url('product', ['id'=>$etb30['id']]) : url('set', ['s'=>$f30['slug']])) ?>"><?php $fin_ = site_pic(SITE_ETB_IN, ['30th-celebration-elite-trainer-box', 'pokemon-30th-celebration-booster-bundle']); ?><?= $fin_ !== '' ? img_tag($fin_, $fin_ === SITE_ETB_IN ? 'What’s inside the Pokémon TCG 30th Celebration Elite Trainer Box' : 'Pokémon TCG 30th Celebration Elite Trainer Box', '(max-width:960px) 90vw, 620px') : '<span class="f30-t">30<sup>th</sup></span>' ?></a>
    <div class="ftext">
      <span class="kicker">The anniversary · 三十周年</span>
      <h2>Pokémon TCG: 30th Celebration</h2>
      <p>The anniversary set, thirty years in the making. Mewtwo ex and Mew ex lead a line-up with Umbreon ex, Salamence ex and Greninja ex, and a Pikachu waits in every booster pack: one of 30 different Pikachu rares.</p>
      <div class="hero-cta" style="margin:22px 0 0">
        <a class="btn gold" href="<?= h(url('set', ['s'=>$f30['slug']])) ?>">Shop 30th Celebration</a>
        <?php if($etb30): ?><a class="btn g" href="<?= h(url('product', ['id'=>$etb30['id']])) ?>">Elite Trainer Box</a><?php endif; ?>
      </div>
    </div>
    <?php if($etb30): ?>
    <div class="fbox">
      <h3>Inside the Elite Trainer Box</h3>
      <ul>
        <li><b>9</b>30th Celebration booster packs</li>
        <li><b>1</b>Full-art foil Nidorina promo card</li>
        <li><b>65</b>Card sleeves, plus 16 foil Energy cards</li>
        <li><b>7</b>Dice and a coin, with a player’s guide</li>
      </ul>
      <a href="<?= h(url('product', ['id'=>$etb30['id']])) ?>">See the Elite Trainer Box →</a>
    </div>
    <?php endif; ?>
  </div></section>
  <?php endif; ?>

  <?php if($REVIEWS): $rv0_ = $REVIEWS[0]; ?>
  <section class="hsec vquote"><div class="wrap">
    <div class="vhead" data-rv><span class="ey">In their words · 声</span><h2>What our buyers say</h2>
      <p><?= stars(review_avg($REVIEWS)) ?> <?= number_format(review_avg($REVIEWS), 1) ?> out of 5 from <?= count($REVIEWS) ?> review<?= count($REVIEWS)===1?'':'s' ?> · <a href="<?= url('reviews') ?>">Read them all</a></p></div>
    <div class="revs" data-rv><?php foreach(array_slice($REVIEWS, 0, 3) as $r) review_card($r); ?></div>
  </div></section>
  <?php endif; ?>

  <section class="hsec vstd"><div class="wrap">
    <div class="vhead" data-rv><span class="ey">The Pokarumi standard · 基準</span><h2>Why shops buy from Pokarumi</h2></div>
    <ol class="vstd-list">
      <li data-rv><span class="vs-n">一</span><b>Genuine, sealed at the source</b><span>Our stock comes through Japanese distribution in its factory film. Nothing resealed, reprinted or counterfeit<?= info_page('authenticity') ? ': <a href="'.h(url('page', ['pg'=>'authenticity'])).'">our authenticity guarantee</a>' : '' ?>.</span></li>
      <li data-rv><span class="vs-n">二</span><b>Trade prices, no application</b><span>Every listing shows its full bulk price ladder. Buy more and the lower price applies by itself: no account, no approval, no code.</span></li>
      <li data-rv><span class="vs-n">三</span><b>Your landed cost, up front</b><span>Checkout shows shipping and estimated import duty for your country, so you can price your margin before you pay. Lost or damaged in transit? Replacement or full refund<?= info_page('delivery-guarantee') ? ': <a href="'.h(url('page', ['pg'=>'delivery-guarantee'])).'">our delivery guarantee</a>' : '' ?>.</span></li>
      <li data-rv><span class="vs-n">四</span><b>Answers from real people</b><span>Questions on stock, allocations or a large order? We reply within <?= (int)$CONFIG['reply_hours'] ?> hours<?= trim($CONFIG['chat_code'] ?? '') !== '' ? ', or ask on live chat' : '' ?>.</span></li>
    </ol>
  </div></section>

  <section class="hsec vtime"><div class="wrap">
    <div class="vhead vhead-row" data-rv><div><span class="ey">The journey · ご注文の流れ</span><h2>How a wholesale order works</h2>
      <p>No account to open and no approval to wait for. Four steps, and a tracking number at the end.</p></div><a href="<?= url('how') ?>">How ordering works →</a></div>
    <?php steps_block($CONFIG); ?>
  </div></section>

  <section class="hsec"><div class="wrap two2 hcontent">
    <div class="prose hprose" data-rv>
      <?php if(trim($CONFIG['home_intro'] ?? '') !== ''): ?><?= rich($CONFIG['home_intro']) ?><?php endif; ?>
      <p class="hlinks"><a class="btn" href="<?= url('how') ?>">How ordering works</a>
        <?php if(info_page('how-we-price')): ?><a class="btn g" href="<?= h(url('page', ['pg'=>'how-we-price'])) ?>">How our prices work</a><?php endif; ?></p>
    </div>
    <aside data-rv>
      <div class="spec">
        <div class="spech">The ledger</div>
        <div><span>Ranges</span><span>Pokémon English &amp; Japanese · One Piece</span></div>
        <div><span>Bulk tiers</span><span>4+ · 6+ · 10+ · 24+</span></div>
        <div><span>Account needed</span><span>No</span></div>
        <div><span>Stock hold on order</span><span><?= (int)$CONFIG['hold_hours'] ?> hours</span></div>
        <div><span>Dispatch after payment</span><span>Within <?= (int)$CONFIG['hold_hours'] ?> hours</span></div>
        <?php if(free_ship_usd($STORE)): ?><div><span>Free shipping</span><span>Orders over <?= money_whole(free_ship_usd($STORE)) ?></span></div><?php endif; ?>
        <?php $SM = ship_methods($STORE); foreach(['standard', 'express'] as $mk_): $m_ = $SM[$mk_]; ?>
        <div><span><?= h($m_['label']) ?><?= ($m_['carrier'] ?? '') !== '' ? '<small>'.h($m_['carrier']).'</small>' : '' ?></span><span><?= h($m_['days']) ?></span></div>
        <?php endforeach; ?>
        <div><span>Import duty &amp; VAT</span><span><a href="<?= h(url('shipping')) ?>#customs-by-country">Estimated at checkout</a></span></div>
        <?php if(info_page('delivery-guarantee')): ?><div><span>Damaged or lost</span><span><a href="<?= h(url('page', ['pg'=>'delivery-guarantee'])) ?>">Replacement or refund</a></span></div><?php endif; ?>
      </div>
    </aside>
  </div></section>

  <?php /* the questions buyers ask most, answered on the page */
  $hq_ = []; foreach($STORE['faqs'] ?? [] as $f_) if(preg_match('/minimum order|have to order|wholesale account|ship worldwide|international shipping|import duty|preorder|reserve a set|authentic|genuine|English or Japanese|damaged|lost/i', $f_[0])) $hq_[] = [fill($f_[0]), fill($f_[1])];
  if($hq_): ?>
  <section class="hsec vfaq"><div class="wrap">
    <div class="vhead" data-rv><span class="ey">Questions · 質問</span><h2>Wholesale questions, answered</h2>
      <p>Something else? <a href="<?= url('contact') ?>">Write to us</a> and a member of our team replies within <?= (int)$CONFIG['reply_hours'] ?> hours, or see <a href="<?= url('faq') ?>">every question</a>.</p></div>
    <div class="faqlist" data-rv>
      <?php foreach(array_slice($hq_, 0, 7) as [$q_, $a_]): ?>
      <details><summary><?= h($q_) ?></summary><div><?= rich($a_) ?></div></details>
      <?php endforeach; ?>
    </div>
    <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
      ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(rich($x[1])), ENT_QUOTES, 'UTF-8')))]], array_slice($hq_, 0, 7))],
      JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>
  </div></section>
  <?php endif; ?>

  <?php if($GUIDES): ?>
  <section class="hsec vguides"><div class="wrap">
    <div class="vhead vhead-row" data-rv><div><span class="ey">The reading room · ガイド</span><h2>Guides for card shops and resellers</h2>
      <p>Release dates, what sets are worth, how to buy Pokémon cards wholesale and how to store sealed stock.</p></div>
      <a href="<?= url('guides') ?>">All <?= count($GUIDES) ?> guides →</a></div>
    <?php $hg_ = guides_list(PAGE_GUIDES['home']); if(count($hg_) < 8) $hg_ = array_merge($hg_, array_filter($GUIDES, fn($g)=>!in_array($g['slug'], PAGE_GUIDES['home'], true)));
    guide_cards(array_slice($hg_, 0, 8)); ?>
  </div></section>
  <?php endif; ?>
  <script>(function(){
  /* carousel arrows: scroll by most of the visible width */
  document.querySelectorAll('[data-car]').forEach(function(b){b.addEventListener('click',function(){var t=b.closest('section').querySelector('[data-car-track]');if(t)t.scrollBy({left:(+b.getAttribute('data-car'))*t.clientWidth*.85,behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'auto':'smooth'})})});
  /* shelf tabs: arrow keys move between tabs, as in any tab list */
  var tl=document.querySelector('.vtabs');
  if(tl){var tabs=[].slice.call(tl.querySelectorAll('[role=tab]'));document.documentElement.classList.add('tabs-js');
    function pick(t,f){tabs.forEach(function(x){var on=x===t;x.setAttribute('aria-selected',on?'true':'false');x.tabIndex=on?0:-1;var pn=document.getElementById(x.getAttribute('aria-controls'));if(on)pn.removeAttribute('data-off');else pn.setAttribute('data-off','')});if(f)t.focus();}
    tabs.forEach(function(t,i){t.addEventListener('click',function(){pick(t)});t.addEventListener('keydown',function(e){var k=e.key,j=k==='ArrowRight'?i+1:k==='ArrowLeft'?i-1:k==='Home'?0:k==='End'?tabs.length-1:null;if(j===null)return;e.preventDefault();pick(tabs[(j+tabs.length)%tabs.length],true)})});}
  /* the format index: the line under the pointer (or in focus) shows its photo in the frame */
  var fr=document.querySelector('.vi-frame');
  if(fr)document.querySelectorAll('.vi-list a').forEach(function(a){function on(){var n=a.getAttribute('data-vi');fr.querySelectorAll('.vi-img').forEach(function(x){x.classList.toggle('on',x.getAttribute('data-vi')===n)})}a.addEventListener('pointerenter',on);a.addEventListener('focus',on)});
})();</script>
<?php elseif($page==='catalog'):
  $rate = $CURRENCIES[cur_code()]['rate'];
  $F = ['cat'=>$cat, 'lang'=>$f_lang, 'type'=>$f_type, 'series'=>$f_series, 'set'=>$f_set, 'rarity'=>$f_rarity, 'cond'=>$f_cond, 'avail'=>$f_avail, 'min'=>$f_min, 'max'=>$f_max, 'q'=>$q, 'rate'=>$rate];
  /* each filter group counts over the products that pass every other group: worked out once per group */
  $pass = function($skip) use($F){ static $memo = []; global $PRODUCTS; return $memo[$skip] ??= array_filter($PRODUCTS, fn($p)=>shop_match($p, $F, $skip)); };
  $list = $pass('');
  if($f_sort === 'price-asc' || $f_sort === 'price-desc'){
    usort($list, fn($a, $b)=>unit_price($a, $a['moq']) <=> unit_price($b, $b['moq']));
    if($f_sort === 'price-desc') $list = array_reverse($list);
  } elseif($f_sort === 'name') usort($list, fn($a, $b)=>strcasecmp($a['name'], $b['name']));
  elseif($f_sort === 'new') $list = new_first(array_values($list));
  $n_pre = count(array_filter($PRODUCTS, fn($p)=>$p['status']==='preorder'));
  /* every filter is a link (or, for set and price, a small form) that keeps the others: the counts beside each
     option are what choosing it would show */
  $cur = ['cat'=>$cat, 'lang'=>$f_lang, 'type'=>$f_type, 'series'=>$f_series, 'set'=>$f_set, 'rarity'=>$f_rarity, 'cond'=>$f_cond, 'avail'=>$f_avail, 'sort'=>$f_sort,
          'min'=>$f_min === null ? '' : (string)$f_min, 'max'=>$f_max === null ? '' : (string)$f_max, 'q'=>$q];
  $furl = fn($ch)=>url('catalog', array_filter(array_merge($cur, $ch), fn($v)=>$v !== null && $v !== ''));
  $cnt = function($skip, $test) use($pass){ $n = 0; foreach($pass($skip) as $p) if($test($p)) $n++; return $n; };
  $game_cat = $cat === 'onepiece' ? 'onepiece' : null;   /* the categories that are a game rather than a type */
  $games = [
    ['All products', ['cat'=>$game_cat ? null : $cat, 'lang'=>null], fn($p)=>true, $cat !== 'onepiece' && $f_lang === '', 0],
    ['Pokémon English', ['cat'=>$game_cat ? null : $cat, 'lang'=>'english'], fn($p)=>!in_array($p['cat'], ['onepiece', 'accessories'], true) && product_lang($p) === 'English', $cat !== 'onepiece' && $f_lang === 'english', 0],
    ['Pokémon Japanese', ['cat'=>$game_cat ? null : $cat, 'lang'=>'japanese'], fn($p)=>!in_array($p['cat'], ['onepiece', 'accessories'], true) && product_lang($p) === 'Japanese', $cat !== 'onepiece' && $f_lang === 'japanese', 0],
    ['One Piece', ['cat'=>'onepiece', 'lang'=>null], fn($p)=>$p['cat'] === 'onepiece', $cat === 'onepiece' && $f_lang === '', 0],
    ['English', ['cat'=>'onepiece', 'lang'=>'english'], fn($p)=>$p['cat'] === 'onepiece' && product_lang($p) === 'English', $cat === 'onepiece' && $f_lang === 'english', 1],
    ['Japanese', ['cat'=>'onepiece', 'lang'=>'japanese'], fn($p)=>$p['cat'] === 'onepiece' && product_lang($p) === 'Japanese', $cat === 'onepiece' && $f_lang === 'japanese', 1]];
  if(!isset($CATEGORIES['onepiece'])) $games = array_slice($games, 0, 3);
  $type_on = $f_type !== '' ? $f_type : ($cat === 'accessories' ? 'accessories' : '');
  $type_keep = $game_cat;   /* choosing a type keeps One Piece, and drops a type-like category */
  $series_n = []; foreach($SERIES as $k=>$sr) if(series_sets($k)) $series_n[$k] = $cnt('series', fn($p)=>pseries($p) === $k);
  $sets_n = []; foreach($pass('set') as $p) if($p['set'] !== '') $sets_n[$p['set']] = ($sets_n[$p['set']] ?? 0) + 1;
  ksort($sets_n, SORT_NATURAL | SORT_FLAG_CASE);
  /* rarities, rarest first, once the list holds single cards */
  $rar_n = []; foreach($pass('rarity') as $p) if(($r_ = card_rarity($p)) !== '') $rar_n[$r_] = ($rar_n[$r_] ?? 0) + 1;
  $rar_order = array_flip(array_keys(RARITY_NOTES)); uksort($rar_n, fn($a, $b)=>($rar_order[$b] ?? -1) <=> ($rar_order[$a] ?? -1) ?: strcmp($a, $b));
  /* the filters that are on, each with a link that takes it off */
  $chips = [];
  if($f_lang !== '' || $cat === 'onepiece') foreach($games as $g) if($g[3] && $g[0] !== 'All products') $chips[] = [$g[4] ? 'One Piece '.$g[0] : $g[0], $furl(['cat'=>$game_cat ? null : $cat, 'lang'=>null])];
  if($type_on !== '') $chips[] = [PTYPES[$type_on][0], $furl(['type'=>null, 'cat'=>$game_cat])];
  elseif($cinfo && $cat !== 'onepiece') $chips[] = [$cinfo['label'], $furl(['cat'=>null])];
  if($f_series !== '') $chips[] = [$SERIES[$f_series]['name'], $furl(['series'=>null])];
  if($f_set !== '') $chips[] = [$f_set, $furl(['set'=>null])];
  if($f_rarity !== '') $chips[] = [$f_rarity, $furl(['rarity'=>null])];
  if($f_cond !== '') $chips[] = [$f_cond, $furl(['cond'=>null])];
  if($f_avail !== '') $chips[] = [$f_avail === 'preorder' ? 'Preorders' : 'In stock', $furl(['avail'=>null])];
  if($f_min !== null || $f_max !== null) $chips[] = ['Price '.($f_min !== null ? rtrim(rtrim(number_format($f_min, 2, '.', ''), '0'), '.') : '0').'–'.($f_max !== null ? rtrim(rtrim(number_format($f_max, 2, '.', ''), '0'), '.') : '∞').' '.cur_code(), $furl(['min'=>null, 'max'=>null])];
  if($q !== '') $chips[] = ['“'.$q.'”', $furl(['q'=>null])];
  $hidden = function($skip) use($cur){ foreach($cur as $k=>$v) if($v !== '' && !in_array($k, $skip, true)) echo '<input type="hidden" name="'.h($k).'" value="'.h($v).'">'; };
  $fopt = function($label, $href, $n, $on, $sub=false){ if(!$n && !$on) return; ?>
    <li<?= $sub ? ' class="sub"' : '' ?>><a href="<?= h($href) ?>"<?= $on ? ' aria-current="true"' : '' ?> rel="nofollow"><span><?= h($label) ?></span><em><?= (int)$n ?></em></a></li>
  <?php }; ?>
  <section class="shopsec"><div class="wrap">
    <div class="sechead"><div>
      <h1><?= h($h1) ?></h1>
      <p><?= $f_type !== '' ? h(PTYPES[$f_type][1]) : ($cinfo ? h($cinfo['blurb']) : ($f_lang !== '' ? h(LANG_PAGES[$f_lang][3]) : 'Pokémon and One Piece cards in English and Japanese, with bulk prices on every listing. Filter by game, product type, series or set.')) ?></p>
    </div></div>
    <?php $quick = quick_picks($f_lang !== '' && $cat !== 'onepiece' ? $f_lang : ($cat === 'onepiece' ? 'onepiece' : ''), $n_pre);
    if($f_type === '' && !$filtered): ?><nav class="quick" aria-label="Quick picks"><?php foreach($quick as [$ql, $qu, $qon]): ?><a href="<?= h($qu) ?>"<?= $qon ? ' aria-current="page"' : '' ?>><?= h($ql) ?></a><?php endforeach; ?></nav><?php endif; ?>
    <div class="shop">
      <aside class="facets" id="facets" aria-label="Filters">
        <div class="fhead"><b>Refine</b><button type="button" class="fclose" data-facets-close aria-label="Close filters">✕</button></div>
        <div class="fgroup"><h2>Game &amp; language</h2><ul>
          <?php foreach($games as [$gl, $gch, $gt, $gon, $gsub]) $fopt($gl, $furl($gch + ['series'=>null, 'set'=>null]), $cnt('game', $gt), $gon, $gsub); ?>
        </ul></div>
        <div class="fgroup"><h2>Product type</h2><ul>
          <?php if($type_on !== '') $fopt('All types', $furl(['type'=>null, 'cat'=>$type_keep]), $cnt('type', fn($p)=>$game_cat ? $p['cat'] === 'onepiece' : true), false); ?>
          <?php foreach(PTYPES as $tk=>[$tl]) $fopt($tl, $furl(['type'=>$tk, 'cat'=>$type_keep]), $cnt('type', fn($p)=>ptype($p) === $tk), $type_on === $tk); ?>
        </ul></div>
        <?php if(array_filter($series_n) || $f_series !== ''): ?><div class="fgroup"><h2>Series</h2><ul>
          <?php if($f_series !== '') $fopt('All series', $furl(['series'=>null]), $cnt('series', fn($p)=>true), false); ?>
          <?php foreach($series_n as $sk=>$sn) $fopt($SERIES[$sk]['name'], $furl(['series'=>$sk, 'set'=>null]), $sn, $f_series === $sk); ?>
        </ul></div><?php endif; ?>
        <?php if($sets_n): ?><div class="fgroup"><h2><label for="fset">Set</label></h2>
          <form method="get" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" onsubmit="fsub(this); return false">
            <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?><?php $hidden(['set']); ?>
            <select id="fset" name="set" onchange="fsub(this.form)"><option value="">All sets (<?= array_sum($sets_n) ?>)</option>
              <?php foreach($sets_n as $sk=>$sn): ?><option value="<?= h($sk) ?>"<?= $f_set === (string)$sk ? ' selected' : '' ?>><?= h($sk) ?> (<?= (int)$sn ?>)</option><?php endforeach; ?>
            </select><noscript><button class="btn g" type="submit">Show</button></noscript>
          </form></div><?php endif; ?>
        <?php if(count($rar_n) > 1 || $f_rarity !== ''): ?><div class="fgroup"><h2><label for="frar">Rarity</label></h2>
          <form method="get" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" onsubmit="fsub(this); return false">
            <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?><?php $hidden(['rarity']); ?>
            <select id="frar" name="rarity" onchange="fsub(this.form)"><option value="">All rarities (<?= number_format(array_sum($rar_n)) ?>)</option>
              <?php foreach($rar_n as $rk=>$rn): ?><option value="<?= h($rk) ?>"<?= $f_rarity === (string)$rk ? ' selected' : '' ?>><?= h($rk) ?><?= isset(RARITY_CODES[$rk]) ? ' ('.h(RARITY_CODES[$rk]).')' : '' ?> (<?= number_format($rn) ?>)</option><?php endforeach; ?>
            </select><noscript><button class="btn g" type="submit">Show</button></noscript>
          </form></div><?php endif; ?>
        <div class="fgroup"><h2>Availability</h2><ul>
          <?php $fopt('In stock and preorder', $furl(['avail'=>null]), $cnt('avail', fn($p)=>true), $f_avail === ''); ?>
          <?php $fopt('In stock', $furl(['avail'=>'in']), $cnt('avail', fn($p)=>!in_array($p['status'], ['preorder', 'soldout'], true)), $f_avail === 'in'); ?>
          <?php $fopt('Preorders', $furl(['avail'=>'preorder']), $cnt('avail', fn($p)=>$p['status'] === 'preorder'), $f_avail === 'preorder'); ?>
        </ul></div>
        <div class="fgroup"><h2>Price per unit (<?= h(cur_code()) ?>)</h2>
          <form class="fprice" method="get" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" onsubmit="fsub(this); return false">
            <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?><?php $hidden(['min', 'max']); ?>
            <input type="number" name="min" min="0" step="any" inputmode="decimal" placeholder="Min" value="<?= $f_min === null ? '' : h($f_min) ?>" aria-label="Minimum price">
            <span aria-hidden="true">–</span>
            <input type="number" name="max" min="0" step="any" inputmode="decimal" placeholder="Max" value="<?= $f_max === null ? '' : h($f_max) ?>" aria-label="Maximum price">
            <button class="btn g" type="submit">Go</button>
          </form></div>
        <?php if($chips): ?><a class="fclear" href="<?= url('catalog') ?>">Clear all filters</a><?php endif; ?>
        <div class="fdone"><button type="button" class="btn wide" data-facets-close>Show <?= number_format(count($list)) ?> product<?= count($list) === 1 ? '' : 's' ?></button></div>
      </aside>
      <div class="results">
        <div class="rbar">
          <button type="button" class="btn g fopen" data-facets-open aria-controls="facets" aria-expanded="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/></svg>Refine<?= $chips ? ' ('.count($chips).')' : '' ?></button>
          <span class="rcount"><b><?= number_format(count($list)) ?></b> product<?= count($list) === 1 ? '' : 's' ?></span>
          <form class="rsort" method="get" action="<?= empty($CONFIG['pretty_urls']) ? 'index.php' : 'shop' ?>" onsubmit="fsub(this); return false">
            <?php if(empty($CONFIG['pretty_urls'])): ?><input type="hidden" name="p" value="catalog"><?php endif; ?><?php $hidden(['sort']); ?>
            <label for="rsort">Sort</label><select id="rsort" name="sort" onchange="fsub(this.form)">
              <?php foreach([''=>'Featured', 'new'=>'Newest first', 'price-asc'=>'Price: low to high', 'price-desc'=>'Price: high to low', 'name'=>'Name A–Z'] as $k=>$lbl): ?><option value="<?= h($k) ?>"<?= $f_sort === $k ? ' selected' : '' ?>><?= h($lbl) ?></option><?php endforeach; ?>
            </select><noscript><button class="btn g" type="submit">Sort</button></noscript>
          </form>
          <?php view_switch(); ?>
        </div>
        <?php if($chips): ?><ul class="chips" aria-label="Filters on"><?php foreach($chips as [$cl, $cu]): ?><li><a href="<?= h($cu) ?>" rel="nofollow" aria-label="Remove filter: <?= h($cl) ?>"><?= h($cl) ?><span aria-hidden="true">✕</span></a></li><?php endforeach; ?>
          <li><a class="all" href="<?= url('catalog') ?>">Clear all</a></li></ul><?php endif; ?>
        <?php if($list): ?>
          <?php $per = 48; $pages_n = (int)ceil(count($list) / $per); $pg_now = min(max(1, $pg_num), max(1, $pages_n)); ?>
          <div class="grid pgrid"><?php foreach(array_slice(array_values($list), ($pg_now - 1) * $per, $per) as $p) include_card($p); ?></div>
          <?php if($pages_n > 1): $pargs = array_filter($cur, fn($v)=>$v !== ''); ?>
            <nav class="pager" aria-label="Pages">
              <?php if($pg_now > 1): ?><a rel="prev" href="<?= h(url('catalog', $pargs + ($pg_now > 2 ? ['page'=>$pg_now - 1] : []))) ?>">← Previous</a><?php endif; ?>
              <?php $prev_ = 0; foreach(page_window($pg_now, $pages_n) as $i): if($i - $prev_ > 1): ?><span class="gap" aria-hidden="true">…</span><?php endif; $prev_ = $i; ?><a href="<?= h(url('catalog', $pargs + ($i > 1 ? ['page'=>$i] : []))) ?>"<?= $i === $pg_now ? ' aria-current="page"' : '' ?>><?= $i ?></a><?php endforeach; ?>
              <?php if($pg_now < $pages_n): ?><a rel="next" href="<?= h(url('catalog', $pargs + ['page'=>$pg_now + 1])) ?>">Next →</a><?php endif; ?>
            </nav>
          <?php endif; ?>
        <?php else: ?>
          <p class="empty">Nothing matches all of those filters. Take one off above, try another word, or <a href="<?= url('catalog') ?>">browse everything</a>.</p>
        <?php endif; ?>
      </div>
    </div>
    <?php if($cinfo && $f_type === '' && !$filtered && trim($cinfo['intro'] ?? '') !== ''): ?><div class="prose after"><?= rich($cinfo['intro']) ?></div><?php endif; ?>
    <?php if($cat === 'onepiece' && !$filtered && card_lists()): ?><nav class="clhub" aria-label="One Piece card lists"><h2>One Piece card lists</h2><p>Every card, Leader, Secret Rare and parallel in the latest booster sets.</p><div class="cltiles sm"><?php foreach(array_reverse(card_lists(), true) as $ok_=>$oc_): ?><a class="cltile" href="<?= h(url('cardlist', ['cl'=>$ok_])) ?>"><span class="code"><?= h($oc_['code']) ?></span><b><?= h($oc_['name']) ?></b><span class="go">Card list →</span></a><?php endforeach; ?></div></nav><?php endif; ?>
    <?php if(!$cinfo && $f_type === '' && $f_lang !== '' && !$filtered): ?><div class="prose after"><?= rich(LANG_PAGES[$f_lang][4]) ?></div><?php endif; ?>
    <?php if($cinfo && $f_type === '' && !$filtered && ($qa = policy_questions($cinfo['intro'] ?? ''))): ?><script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
      ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $qa)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script><?php endif; ?>
    <?php if(!$filtered) guide_links(PAGE_GUIDES[$cinfo && $f_type === '' ? 'cat:'.$cat : 'shop'] ?? [], $cinfo && $f_type === '' ? 'Guides for '.strtolower($cinfo['label']) : 'Pokémon card guides'); ?>
  </div></section>
<?php elseif($page==='product'):
  $ph = photos($prod['id']); $base = unit_price($prod,$prod['moq']); $best = end($prod['ladder']);
  [$summary, $more] = desc_parts($prod['desc']);
  $sser = $pset ? ($SERIES[$pset['series']] ?? null) : null;
  ?>
  <div class="wrap pdp">
    <div>
      <div class="gal-main">
        <?php if($ph): ?><?= str_replace('<img ', '<img id="galMain" ', img_tag($ph[0], $prod['name'].' — '.product_lang($prod).($prod['cat'] === 'onepiece' ? ' One Piece Card Game' : ' Pokémon TCG'), '(max-width:900px) 100vw, 620px', true)) ?>
        <?php else: ?><div class="ph"><span><?= h($CONFIG['kanji']) ?></span><span><?= h($prod['set'] ?: $CATEGORIES[$prod['cat']]['label']) ?></span></div><?php endif; ?>
      </div>
      <?php if(count($ph)>1): ?>
      <div class="gal-thumbs">
        <?php foreach($ph as $i=>$src): ?>
          <button type="button" aria-current="<?= $i===0?'true':'false' ?>" onclick="galPick(this,'<?= h($src.'?v='.@filemtime(FK_ROOT.'/'.$src)) ?>')" aria-label="View photo <?= $i+1 ?>">
            <img src="<?= h(thumb($src, 160)) ?>" width="72" height="72" alt="<?= h($prod['name']) ?> photo <?= $i+1 ?>" loading="lazy"></button>
        <?php endforeach; ?>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <h1><?= h($prod['name']) ?></h1>
      <?php if($prv_ = reviews_for($prod['id'])): ?><a class="pstars" href="#reviews"><?= stars(review_avg($prv_)) ?> <?= number_format(review_avg($prv_), 1) ?> · <?= count($prv_) ?> review<?= count($prv_)===1?'':'s' ?></a><?php endif; ?>
      <div class="sub"><span class="lang"><?= h(product_lang($prod)) ?></span> <?= h(implode(' · ', array_filter([$prod['set'], $CATEGORIES[$prod['cat']]['label'], $prod['cond'] ?? 'Sealed',
        $prod['status']==='preorder' ? 'Releases '.$prod['release'] : status_label(PRODUCT_STATUSES, $prod['status'])]))) ?></div>
      <?php if($summary !== ''): ?><p class="summary-line"><?= rich_inline($summary) ?></p><?php endif; ?>

      <?php $tt = tiers($prod); $single = (float)$prod['ladder'][0][1]; ?>
      <form method="post" action="index.php" class="buybox" id="buyForm"<?= !empty($prod['pack'][0]) ? ' data-pack="'.(int)$prod['pack'][0].'"' : '' ?> data-tiers="<?= h(json_encode(array_map(fn($t)=>[$t[0], $t[1]], $tt))) ?>">
        <input type="hidden" name="action" value="add">
        <input type="hidden" name="id" value="<?= h($prod['id']) ?>"><input type="hidden" name="from" value="<?= h(here_path()) ?>"><button type="submit" class="hp" tabindex="-1" aria-hidden="true">Add</button>
        <div class="big" data-unit><?= money($base) ?></div>
        <div class="sm">each<?php if($single > $base): ?> · single-unit price <s><?= money($single) ?></s><?php endif; ?><?php if(count($tt) > 1): ?> · drops to <b style="color:var(--green)"><?= money(end($tt)[1]) ?></b> at <?= (int)end($tt)[0] ?>+<?php endif; ?></div>
        <?php if(!empty($prod['pack'][0])): [$pn, $pl] = $prod['pack']; ?>
        <div class="per">= <b data-per><?= money($base / $pn) ?></b> per <?= h($pl) ?> · <?= (int)$pn ?> in each case, cheaper than buying them separately</div>
        <?php endif; ?>
        <?php if(count($tt) > 1 && can_order($prod)): ?>
        <div class="ladder" role="group" aria-label="Bulk prices">
          <div class="lh">Bulk prices · tap a tier to add it</div>
          <?php foreach($tt as $i=>[$tq, $tp, $toff]): $nx = $tt[$i+1][0] ?? null; ?>
            <button class="row<?= $i===0?' on':'' ?>" type="submit" name="tier" value="<?= (int)$tq ?>" data-q="<?= (int)$tq ?>">
              <span><b><?= (int)$tq ?>+</b> <small><?= $nx ? (int)$tq.'–'.((int)$nx - 1).' units' : 'units' ?></small></span>
              <span><?= money($tp) ?> <small>each</small><?= $toff > 0 ? ' <i>−'.(int)$toff.'%</i>' : '' ?></span>
              <span class="add">Add <?= (int)$tq ?> →</span></button>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <div class="buyrow">
          <?php if(can_order($prod)): stepper($prod, 'qty', $prod['moq'], $prod['moq']); ?>
          <button class="btn" type="submit"><?= $prod['status']==='preorder'?'Reserve preorder':'Add to order' ?></button>
          <?php else: ?>
          <button class="btn" type="submit" disabled>Sold out</button>
          <?php endif; ?>
        </div>
        <div class="live" aria-live="polite"></div>
        <?php $SMq = ship_methods($STORE); ?>
        <ul class="facts">
          <li><b>Language</b><span><?= h(product_lang($prod)) ?><?= $prod['cat'] === 'etb' ? ' (the ETB is an English-only line)' : ($prod['cat'] !== 'accessories' && product_lang($prod) === 'Japanese' ? ' (cards printed in Japanese)' : '') ?></span></li>
          <li><b>Sent from</b><span>Japan, tracked to your door in any country</span></li>
          <li><b>Delivery</b><span><?= h($SMq['standard']['label'].' '.$SMq['standard']['days'].' · '.$SMq['express']['label'].' '.$SMq['express']['days']) ?></span></li>
          <li><b>Import charges</b><span>Extra, collected by the carrier; checkout shows an estimate</span></li>
          <li><b>Sold in</b><span><?= $prod['step']>1 ? 'Multiples of '.(int)$prod['step'] : 'Any quantity' ?><?= $prod['moq'] > 1 ? ', minimum '.(int)$prod['moq'] : '' ?> · no sign-up</span></li>
        </ul>
        <p class="sm" style="margin:12px 0 0">Need more than <?= (int)end($tt)[0] ?>? <a href="<?= h(url('quote')) ?>">Ask for a bulk price</a></p>
      </form>
    </div>
  </div>

  <?php if(can_order($prod)): ?>
  <div class="stickybuy" id="stickyBuy" hidden>
    <div><b data-sticky-price><?= money($base) ?></b><span><?= h(mb_strimwidth($prod['name'], 0, 46, '…', 'UTF-8')) ?></span></div>
    <button class="btn" type="submit" form="buyForm"><?= $prod['status']==='preorder' ? 'Add preorder' : 'Add to order' ?></button>
  </div>
  <?php endif; ?>
  <section class="top"><div class="wrap pinfo vacc">
    <details class="panel acc" open>
      <summary><h2>About this product</h2></summary>
      <div class="prose"><?= $more !== '' ? rich($more) : '<p>'.rich_inline($summary).'</p>' ?></div>
      <?php if($cll_ = cl_product_link($prod)): ?><p class="notice clcard"><?= empty($prod['card']) ? 'What can you pull?' : 'Building the set?' ?> <a href="<?= h($cll_[0]) ?>">See all <?= (int)$cll_[2] ?> cards in the <?= h($cll_[1]) ?> card list</a><?= empty($prod['card']) ? ', with every chase card and its rarity.' : ', with a price for every card.' ?></p><?php endif; ?>
    </details>
    <div class="acc-col">
      <details class="panel acc" open><summary><h2>Product details</h2></summary>
        <dl class="specs">
          <?php if($pset): ?><dt>Set</dt><dd><a href="<?= h(url('set', ['s'=>$pset['slug']])) ?>"><?= h($pset['name']) ?></a></dd><?php endif; ?>
          <?php if($pset && $pset['code'] !== ''): ?><dt>Set code</dt><dd><?= h($pset['code']) ?></dd><?php endif; ?>
          <?php if($cll_ = cl_product_link($prod)): ?><dt>Card list</dt><dd><a href="<?= h($cll_[0]) ?>">Every <?= h($cll_[1]) ?> card</a></dd><?php endif; ?>
          <?php if($sser): ?><dt>Series</dt><dd><a href="<?= h(url('series', ['s'=>$sser['slug']])) ?>"><?= h($sser['name']) ?></a></dd><?php endif; ?>
          <?php if(!empty($prod['card'])): $cd_ = $prod['card']; ?>
            <?php if(($cd_['no'] ?? '') !== ''): ?><dt>Card number</dt><dd><?= h($cd_['no']) ?></dd><?php endif; ?>
            <?php if(($cd_['rarity'] ?? '') !== ''): ?><dt>Rarity</dt><dd><a href="<?= h(url('catalog', ['type'=>ptype($prod), 'rarity'=>$cd_['rarity']] + ($prod['cat'] === 'onepiece' ? ['cat'=>'onepiece'] : []))) ?>" rel="nofollow"><?= h($cd_['rarity']) ?></a><?= isset(RARITY_CODES[$cd_['rarity']]) ? ' ('.h(RARITY_CODES[$cd_['rarity']]).')' : '' ?></dd><?php endif; ?>
            <?php if(($cd_['finish'] ?? '') !== ''): ?><dt>Version</dt><dd><?= h($cd_['finish']) ?></dd><?php endif; ?>
            <?php if(($cd_['sub'] ?? '') !== ''): ?><dt>Subset</dt><dd><?= h($cd_['sub']) ?></dd><?php endif; ?>
            <?php if(($cd_['etype'] ?? '') !== ''): ?><dt>Card type</dt><dd>Pokémon · <?= h($cd_['etype']) ?></dd><?php elseif(($cd_['ctype'] ?? '') !== ''): ?><dt>Card type</dt><dd><?= h(str_contains($cd_['ctype'], 'Energy') ? $cd_['ctype'] : 'Trainer · '.$cd_['ctype']) ?></dd><?php endif; ?>
            <?php if(($cd_['grader'] ?? '') !== ''): ?><dt>Grade</dt><dd><?= h(trim($cd_['grader'].' '.($cd_['grade'] ?? ''))) ?></dd><?php endif; ?>
            <?php if(($cd_['year'] ?? '') !== ''): ?><dt>Year</dt><dd><?= h($cd_['year']) ?></dd><?php endif; ?>
          <?php endif; ?>
          <dt>Product type</dt><dd><a href="<?= h(url('catalog', ['type'=>ptype($prod)] + ($prod['cat'] === 'onepiece' ? ['cat'=>'onepiece'] : []))) ?>"><?= h(PTYPES[ptype($prod)][0]) ?></a></dd>
          <dt>Language</dt><dd><?= h(product_lang($prod)) ?><?= $prod['cat'] === 'etb' ? ' <span style="font-weight:400;color:var(--muted)">(Elite Trainer Boxes are an English product)</span>' : '' ?></dd>
          <dt>Condition</dt><dd><?= h($prod['cond'] ?? 'Sealed') ?></dd>
          <dt>Availability</dt><dd><?= h($prod['status']==='preorder' ? 'Preorder · releases '.$prod['release'] : status_label(PRODUCT_STATUSES, $prod['status'])) ?></dd>
          <dt>Minimum order</dt><dd><?= (int)$prod['moq'] ?><?= $prod['step'] > 1 ? ', then in '.(int)$prod['step'].'s' : '' ?></dd>
          <?php if($prod['sku'] !== ''): ?><dt>SKU</dt><dd><?= h($prod['sku']) ?></dd><?php endif; ?>
          <dt>Ships from</dt><dd>Japan, tracked, worldwide</dd>
        </dl>
      </details>
      <details class="panel acc"><summary><h2>Shipping &amp; payment</h2></summary>
        <div class="prose" style="font-size:14.5px">
          <?php $SM = ship_methods($STORE); $one = (float)($prod['weight'] ?? 0) * $prod['moq']; ?>
          <p>Sent tracked from Japan by <b><?= h($SM['standard']['label']) ?></b> (<?= h($SM['standard']['days']) ?>) or <b><?= h($SM['express']['label']) ?></b> (<?= h($SM['express']['days']) ?>).
            Shipping goes by weight: <?= (int)$prod['moq'] ?> of these cost <?= money(shipping_usd($STORE, 'US', $one, 'standard')) ?> Standard or <?= money(shipping_usd($STORE, 'US', $one, 'express')) ?> Express to the USA.
            <?php if(free_ship_usd($STORE)): ?><b><?= h($SM['standard']['label']) ?> is free once your order passes <?= money_whole(free_ship_usd($STORE)) ?>.</b><?php endif; ?></p>
          <p><?php if(array_filter($PAYMENTS, 'btc_method')): ?>Bitcoin is paid on the spot after you order; for any other method, payment details reach you within <?= (int)$CONFIG['reply_hours'] ?> hours.<?php else: ?>Payment details for the method you pick reach you within <?= (int)$CONFIG['reply_hours'] ?> hours.<?php endif; ?>
            <a href="<?= url('shipping') ?>">Shipping &amp; customs</a> · <a href="<?= url('returns') ?>">Returns</a> · <a href="<?= url('payment') ?>">Payment methods</a> · <a href="<?= url('how') ?>">How ordering works</a><?php if(info_page('wholesale')): ?> · <a href="<?= h(url('page', ['pg'=>'wholesale'])) ?>">Wholesale terms</a><?php endif; ?> · <a href="<?= url('faq') ?>">FAQ</a> · <a href="<?= url('contact') ?>">Contact us</a></p>
        </div>
      </details>
      <?php $pg = guides_for($prod['cat']); if($pg): ?>
      <details class="panel acc"><summary><h2>Helpful guides</h2></summary>
        <div class="plinks"><?php foreach($pg as $g): ?><a href="<?= h(url('guide', ['g'=>$g['slug']])) ?>"><?= h(guide_anchor($g)) ?> →</a><?php endforeach; ?></div>
      </details>
      <?php endif; ?>
    </div>
  </div></section>

  <?php $prv = reviews_for($prod['id']); if($prv): ?>
  <section class="top" id="reviews"><div class="wrap">
    <div class="sechead"><div><h2>Customer reviews</h2><p><?= stars(review_avg($prv)) ?> <?= number_format(review_avg($prv), 1) ?> out of 5 · <?= count($prv) ?> review<?= count($prv)===1?'':'s' ?></p></div>
      <?php if(count($REVIEWS) > count($prv)): ?><a href="<?= url('reviews') ?>">All reviews →</a><?php endif; ?></div>
    <div class="revs"><?php foreach($prv as $r) review_card($r, false); ?></div>
  </div></section>
  <?php endif; ?>
  <?php $sibs = $pset ? array_values(array_filter(set_products($pset['name']), fn($x)=>$x['id'] !== $prod['id'])) : [];
  /* from the same set: sealed product first; a card's neighbours by number, or a box's most sought-after cards */
  $sib_sealed = array_values(array_filter($sibs, fn($x)=>empty($x['card'])));
  $sib_cards = array_values(array_filter($sibs, fn($x)=>!empty($x['card'])));
  if(!empty($prod['card'])){
    $all_ = cards_by_number(array_merge($sib_cards, [$prod])); $at_ = array_search($prod['id'], array_column($all_, 'id'), true);
    $near_ = array_values(array_filter(array_slice($all_, max(0, $at_ - 2), 5), fn($x)=>$x['id'] !== $prod['id']));
    $sibs = array_merge(array_slice($sib_sealed, 0, 2), $near_);
  } else {
    usort($sib_cards, fn($a, $b)=>$b['ladder'][0][1] <=> $a['ladder'][0][1]);
    $sibs = array_merge($sib_sealed, $sib_cards);
  }
  $sibs = array_slice($sibs, 0, 4);
  if($sibs): ?>
  <section><div class="wrap">
    <div class="sechead"><div><h2>More from <?= h($pset['name']) ?></h2></div>
      <a href="<?= h(url('set', ['s'=>$pset['slug']])) ?>">All <?= h($pset['name']) ?> →</a></div>
    <div class="grid"><?php foreach(array_slice($sibs, 0, 4) as $p) include_card($p); ?></div>
  </div></section>
  <?php endif; ?>
  <section<?= $sibs ? ' style="padding-top:0"' : '' ?>><div class="wrap">
    <?php $pt_ = ptype($prod); $rar_ = card_rarity($prod);
    $rel_args = ['type'=>$pt_] + ($prod['cat'] === 'onepiece' ? ['cat'=>'onepiece'] : []) + ($rar_ !== '' ? ['rarity'=>$rar_] : []); ?>
    <div class="sechead"><div><h2>More <?= h($rar_ !== '' ? $rar_.' cards' : PTYPES[$pt_][0]) ?></h2></div>
      <a href="<?= h(url('catalog', $rel_args)) ?>"<?= $rar_ !== '' ? ' rel="nofollow"' : '' ?>>See all →</a></div>
    <div class="grid">
      <?php /* the same kind of product (for a card, the same rarity), from other sets first; stops at four */
      $skip_ = array_flip(array_column($sibs, 'id')); $skip_[$prod['id']] = true; $rel = []; $later_ = [];
      foreach($PRODUCTS as $x){
        if(isset($skip_[$x['id']]) || ptype($x) !== $pt_ || ($rar_ !== '' && card_rarity($x) !== $rar_) || ($x['cat'] === 'onepiece') !== ($prod['cat'] === 'onepiece')) continue;
        if($x['set'] === $prod['set'] && $x['set'] !== ''){ if(count($later_) < 4) $later_[] = $x; continue; }
        $rel[] = $x; if(count($rel) >= 4) break;
      }
      $rel = array_slice(array_merge($rel, $later_), 0, 4);
      if(!$rel) $rel = array_slice(array_values(array_filter($PRODUCTS, fn($x)=>!isset($skip_[$x['id']]))), 0, 4);
      foreach($rel as $p) include_card($p); ?>
    </div>
  </div></section>

<?php elseif($page==='cart'): $lines = cart_lines(); ?>
  <section style="padding-top:22px"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Bulk prices update as you go: edit a quantity, or use “Add more” to reach the next price break.</p></div>
      <?php if(cart_lines()): ?><a href="<?= url('quote') ?>">Ordering a lot? Get a quote →</a><?php endif; ?></div>
    <?php if(!$lines): ?>
      <p class="empty">Nothing here yet. <a href="<?= url('catalog') ?>">Browse the catalog →</a></p>
    <?php else: ?>
      <form method="post" action="index.php">
        <input type="hidden" name="action" value="update">
        <button type="submit" class="hp" tabindex="-1" aria-hidden="true">Update</button><?php /* Enter in a quantity box updates, rather than pressing the first "Add more" */ ?>
        <table class="tbl">
          <thead><tr><th>Product</th><th>Quantity</th><th class="r">Unit</th><th class="r">Line total</th><th></th></tr></thead>
          <tbody>
          <?php foreach($lines as $l): ?>
            <tr>
              <td><div class="nm"><a href="<?= url('product',['id'=>$l['p']['id']]) ?>" style="text-decoration:none"><?= h($l['p']['name']) ?></a></div>
                  <div class="sk"><?= h($l['p']['sku']) ?> · sold in <?= h($l['p']['step']) ?>s</div>
                  <?php if($nt = next_tier($l['p'], $l['qty'])): ?><button class="nudge" type="submit" name="set[<?= h($l['p']['id']) ?>]" value="<?= (int)$nt[0] ?>">Add <?= (int)$nt[0] - $l['qty'] ?> more → <?= money($nt[1]) ?> each <span>(save <?= money(($l['unit'] - $nt[1]) * $nt[0]) ?>)</span></button>
                  <?php else: ?><div class="besttier">✓ Best bulk price</div><?php endif; ?></td>
              <td><?php stepper($l['p'], 'qty['.$l['p']['id'].']', $l['qty'], 0); ?></td>
              <td class="r"><?= money($l['unit']) ?></td>
              <td class="r"><b><?= money($l['total']) ?></b></td>
              <td class="r"><button class="btn g" style="padding:7px 12px;font-size:13px"
                    formaction="index.php" name="action" value="remove" type="submit"
                    onclick="this.form.insertAdjacentHTML('beforeend','<input type=hidden name=id value=\'<?= h($l['p']['id']) ?>\'>')">Remove</button></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
        <div style="display:flex;justify-content:space-between;gap:18px;flex-wrap:wrap;margin-top:20px;align-items:center">
          <button class="btn g" type="submit">Update quantities</button>
          <div style="text-align:right">
            <?php if(cart_saved()>0): ?><div style="font-size:14px;color:var(--green);font-weight:700">You save <?= money(cart_saved()) ?> with bulk pricing</div><?php endif; ?>
            <div style="font-size:26px;font-weight:900;margin:4px 0 4px">Goods total <?= money(cart_total()) ?></div>
            <?php free_ship_meter(cart_total()); ?>
            <div style="font-size:13.5px;color:var(--muted);margin-bottom:10px">Shipping is calculated at checkout.</div>
            <a class="btn" href="<?= url('checkout') ?>">Continue to checkout</a>
          </div>
        </div>
      </form>
    <?php endif; ?>
  </div></section>

<?php elseif($page==='checkout'): $lines = cart_lines(); $f = $form ?? [];
  $_SESSION['co_token'] = $_SESSION['co_token'] ?? bin2hex(random_bytes(16));
  $_SESSION['co_time']  = time();
  $co_country = $f['country'] ?? guess_country(); $SMc = ship_methods($STORE);
  /* a field's own error goes right under it, tied to it for screen readers */
  $fa = fn($k)=>isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="e-'.$k.'"' : '';
  $fm = fn($k)=>isset($errors[$k]) ? '<p class="ferr" id="e-'.$k.'">'.h($errors[$k]).'</p>' : '';
  $fc = fn($k)=>isset($errors[$k]) ? ' bad' : ''; ?>
  <section class="co"><div class="wrap">
    <div class="cohead">
      <h1><?= h($h1) ?></h1>
      <p>No account needed. Your stock is held for <?= (int)$CONFIG['hold_hours'] ?> hours once you place the order.</p>
    </div>

    <?php if(!$lines): ?>
      <p class="empty">Your order is empty. <a href="<?= url('catalog') ?>">Browse the catalog →</a></p>
    <?php else: ?>
    <?php if($errors): ?>
      <div class="errs" role="alert"><b><?= count($errors) === 1 ? 'One thing to fix before we can place your order:' : 'A few things to fix before we can place your order:' ?></b>
        <ul><?php foreach($errors as $k=>$e) echo '<li>'.(is_string($k) ? '<button type="button" class="lnk" data-focus="'.h($k).'">'.h($e).'</button>' : h($e)).'</li>'; ?></ul></div>
    <?php endif; ?>

    <form method="post" action="index.php" class="cogrid" id="coForm">
      <input type="hidden" name="action" value="order">
      <input type="hidden" name="token" value="<?= h($_SESSION['co_token']) ?>">
      <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label>
        <input id="website" name="website" tabindex="-1" autocomplete="off"></div>

      <div class="comain">
        <fieldset class="cosec">
          <legend><span class="num" aria-hidden="true">1</span>Ship to</legend>
          <div class="fld<?= $fc('country') ?>"><label for="country">Country</label>
            <select id="country" name="country" required autocomplete="country"<?= $fa('country') ?>>
              <option value="">Select your country…</option>
              <?php foreach($COUNTRIES as $code=>$nm): ?>
                <option value="<?= h($code) ?>" <?= $co_country===$code?'selected':'' ?>><?= h($nm) ?></option>
              <?php endforeach; ?>
            </select><?= $fm('country') ?></div>
          <div class="two">
            <div class="fld<?= $fc('name') ?>"><label for="name">Full name</label>
              <input id="name" name="name" required autocomplete="name" value="<?= h($f['name']??'') ?>"<?= $fa('name') ?>><?= $fm('name') ?></div>
            <div class="fld<?= $fc('email') ?>"><label for="email">Email</label>
              <input id="email" name="email" type="email" required autocomplete="email" inputmode="email" value="<?= h($f['email']??'') ?>"<?= $fa('email') ?>><?= $fm('email') ?></div>
          </div>
          <div class="fld<?= $fc('phone') ?>"><label for="phone">Phone <span class="opt">with country code, for the courier</span></label>
            <input id="phone" name="phone" type="tel" required autocomplete="tel" placeholder="+1 555 123 4567" value="<?= h($f['phone']??'') ?>"<?= $fa('phone') ?>><?= $fm('phone') ?></div>
          <div class="fld<?= $fc('address1') ?>"><label for="address1">Street address</label>
            <input id="address1" name="address1" required autocomplete="address-line1" value="<?= h($f['address1']??'') ?>"<?= $fa('address1') ?>><?= $fm('address1') ?></div>
          <div class="three">
            <div class="fld<?= $fc('city') ?>"><label for="city">City</label>
              <input id="city" name="city" required autocomplete="address-level2" value="<?= h($f['city']??'') ?>"<?= $fa('city') ?>><?= $fm('city') ?></div>
            <div class="fld"><label for="region">State / region</label>
              <input id="region" name="region" autocomplete="address-level1" value="<?= h($f['region']??'') ?>"></div>
            <div class="fld"><label for="postcode">Postal code</label>
              <input id="postcode" name="postcode" autocomplete="postal-code" value="<?= h($f['postcode']??'') ?>"></div>
          </div>
          <details class="more"<?= ($f['company'] ?? '') !== '' || ($f['address2'] ?? '') !== '' || ($f['notes'] ?? '') !== '' ? ' open' : '' ?>>
            <summary>Add a company, apartment or order notes</summary>
            <div class="two">
              <div class="fld"><label for="company">Company</label>
                <input id="company" name="company" autocomplete="organization" value="<?= h($f['company']??'') ?>"></div>
              <div class="fld"><label for="address2">Apartment, suite, unit</label>
                <input id="address2" name="address2" autocomplete="address-line2" value="<?= h($f['address2']??'') ?>"></div>
            </div>
            <div class="fld"><label for="notes">Order notes</label>
              <textarea id="notes" name="notes" placeholder="Delivery instructions, VAT/EORI number, anything we should know."><?= h($f['notes']??'') ?></textarea></div>
          </details>
        </fieldset>

        <fieldset class="cosec">
          <legend><span class="num" aria-hidden="true">2</span>Delivery</legend>
          <div class="pay ship" id="shipList">
            <?php foreach($SMc as $mk=>$mm): ?>
              <label>
                <input type="radio" name="ship_method" value="<?= h($mk) ?>" <?= ($f['ship_method'] ?? 'standard')===$mk?'checked':'' ?>>
                <span class="o-main"><span class="t"><?= h($mm['label']) ?></span>
                  <span class="n"><span data-ship-days="<?= h($mk) ?>"><?= h(ship_days($STORE, isset($COUNTRIES[$co_country]) ? $co_country : '', $mk)) ?></span><?= ($mm['carrier'] ?? '') !== '' ? ' · '.h($mm['carrier']) : '' ?> · tracked</span></span>
                <span class="o-price" data-ship-price="<?= h($mk) ?>"><?php if(isset($COUNTRIES[$co_country])){ $sv = shipping_usd($STORE, $co_country, cart_weight(), $mk, cart_total()); echo $sv > 0 ? money($sv) : 'Free'; } ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <?php free_ship_meter(cart_total(), true); ?>
          <div class="duty" id="dutyBox" aria-live="polite">
            <div class="dh"><b>Import duty &amp; VAT</b><a href="<?= h(url('shipping')) ?>#customs-by-country">Rates by country →</a></div>
            <p>Pick your country to see an estimate of any charges due on delivery.</p>
          </div>
        </fieldset>

        <fieldset class="cosec">
          <legend><span class="num" aria-hidden="true">3</span>Payment</legend>
          <div class="pay" id="payList">
            <?php $pay_pick = $f['payment'] ?? ''; $first_ok = true;
            foreach($PAYMENTS as $key=>$m):
              $data = $m['countries']==='*' ? '*' : implode(',', $m['countries']);
              $ok   = $co_country === '' || payment_ok($key, $co_country);
              $on   = $ok && ($pay_pick === $key || ($pay_pick === '' && $first_ok)); if($ok) $first_ok = false; ?>
              <label data-countries="<?= h($data) ?>" <?= $ok?'':'hidden' ?>>
                <input type="radio" name="payment" value="<?= h($key) ?>" <?= $on?'checked':'' ?>>
                <span><span class="t"><?= h($m['label']) ?></span><?php if(trim($m['note'] ?? '') !== ''): ?><br><span class="n"><?= h($m['note']) ?></span><?php endif; ?></span>
              </label>
            <?php endforeach; ?>
          </div>
          <?= $fm('payment') ?>
          <p class="payhow">After you order, the next page shows how to pay, or we email payment details and your invoice within <?= (int)$CONFIG['reply_hours'] ?> hours. This site never asks for card details.</p>
          <div class="minwarn" id="minWarn" hidden></div>
          <button class="btn wide" id="placeBtn" type="submit" data-btc-label="Place order and pay with Bitcoin">Place order</button>
          <?php if(info_page('delivery-guarantee')): ?>
          <p class="guar"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.6 3.1 8.2 7.5 9.5 4.4-1.3 7.5-4.9 7.5-9.5V6L12 3Z"/><path fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" d="m8.8 12.2 2.2 2.2 4.3-4.6"/></svg>
            <span><b>Protected by our delivery guarantee.</b> Damaged or lost in transit? Pick a replacement or a full refund. <a href="<?= h(url('page', ['pg'=>'delivery-guarantee'])) ?>" target="_blank">How it works</a></span></p>
          <?php endif; ?>
          <p class="coterms">By placing your order you agree to our <a href="<?= h(url('page', ['pg'=>'terms'])) ?>" target="_blank">terms of service</a> and <a href="<?= h(url('returns')) ?>" target="_blank">returns policy</a>.</p>
        </fieldset>
      </div>

      <aside class="coside">
        <details class="cosum" id="coSum" open>
          <summary><span>Order summary <span class="q"><?= cart_units() ?> item<?= cart_units()===1?'':'s' ?></span></span><b id="sumTot"><?= money(cart_total()) ?></b></summary>
          <div class="summary">
            <?php foreach($lines as $l): ?>
              <div class="sl"><span><?= h($l['p']['name']) ?><br><span class="q"><?= h($l['qty']) ?> × <?= money($l['unit']) ?></span></span>
                <span><?= money($l['total']) ?></span></div>
            <?php endforeach; ?>
            <?php if(cart_saved()>0): ?>
              <div class="sl"><span class="mu">Bulk saving</span><span class="sv">− <?= money(cart_saved()) ?></span></div>
            <?php endif; ?>
            <div class="sl"><span class="mu">Goods</span><span><?= money(cart_total()) ?></span></div>
            <div class="sl"><span class="mu" id="shipLabel">Shipping</span><span id="shipCost" class="mu">Select your country</span></div>
            <div id="dutyPre"></div>
            <div class="tot"><span>Order total</span><span id="grandTotal"><?= money(cart_total()) ?></span></div>
            <div class="dcol" id="dutyCol" hidden></div>
            <?php
            /* everything the page needs to follow the country and delivery choice: shipping, delivery days and the
               import estimate for this cart, per country. The server works it all out again when the order is placed */
            $cm = $CURRENCIES[cur_code()]; $kg = cart_weight(); $ship_by = []; $duty_by = []; $days_by = [];
            foreach($COUNTRIES as $code=>$nm) foreach(SHIP_METHODS as $mk) $ship_by[$code][$mk] = shipping_usd($STORE, $code, $kg, $mk, cart_total());
            foreach(customs_countries($STORE, $COUNTRIES) as $code=>$nm){
              $d_ = ['u'=>url('customs', ['c'=>customs_slug($nm)]), 's'=>customs_summary($STORE, $code, $nm), 'm'=>[]];
              foreach(SHIP_METHODS as $mk){
                $e_ = customs_estimate($STORE, $code, cart_total(), $ship_by[$code][$mk], $mk);
                $d_['m'][$mk] = ['k'=>$e_['known'], 'n'=>$e_['none'], 'l'=>$e_['lines'], 'p'=>$e_['prepaid'], 'c'=>$e_['collect_usd'], 'pp'=>$e_['prepaid_usd'], 'note'=>$e_['note']];
                $days_by[$code][$mk] = ship_days($STORE, $code, $mk);
              }
              $duty_by[$code] = $d_;
            }
            $duty_by['JP'] = $duty_by['JP'] ?? ['u'=>'', 's'=>'', 'm'=>array_fill_keys(SHIP_METHODS, ['k'=>true, 'n'=>true, 'l'=>[], 'p'=>[], 'c'=>0, 'pp'=>0, 'note'=>'Delivery within Japan: no import duty or tax.'])];
            $co_data = ['ship'=>$ship_by, 'duty'=>$duty_by, 'days'=>$days_by, 'mdays'=>array_map(fn($m)=>$m['days'], $SMc),
                        'labels'=>array_map(fn($m)=>$m['label'], $SMc), 'goods'=>cart_total(), 'min'=>$MIN_ORDER,
                        'customs'=>url('shipping').'#customs-by-country',
                        'btc'=>array_keys(array_filter($PAYMENTS, 'btc_method')),
                        'rate'=>$cm['rate'], 'sym'=>$cm['sym'], 'dec'=>$cm['dec']]; ?>
            <script>window.CO = <?= json_encode($co_data, JSON_HEX_TAG|JSON_HEX_AMP|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) ?>;</script>
            <p class="cur">Shown in <?= cur_code() ?>. Your invoice is issued in the same currency.</p>
            <p><a class="edit" href="<?= url('cart') ?>">← Edit order</a></p>
          </div>
        </details>
      </aside>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif($page==='received'): $o = $_SESSION['last_order'] ?? null; ?>
  <section><div class="wrap done">
    <?php if(!$o): ?>
      <h1>No recent order</h1>
      <p class="lede" style="margin:14px auto 22px">Nothing to show here. <a href="<?= url('catalog') ?>">Browse the catalog →</a></p>
    <?php else: ?>
      <div style="font-size:13px;color:var(--muted);letter-spacing:.08em">ORDER RECEIVED</div>
      <div class="ref"><?= h($o['ref']) ?></div>
      <h1 style="font-size:clamp(24px,3.4vw,34px);margin-top:10px">Thank you — we have your order.</h1>
      <p class="lede" style="margin:14px auto 0"><?php if($o['mail_customer'] ?? true): ?>A confirmation is on its way to <b><?= h($o['email']) ?></b>.<?php else: ?>We couldn’t send a confirmation email just now, so please note your order reference. We have your order and will contact you at <b><?= h($o['email']) ?></b>.<?php endif; ?> Your stock is reserved for <?= (int)$CONFIG['hold_hours'] ?> hours.</p>

      <div class="card2">
        <h3 style="font-size:19px">What happens next</h3>
        <ol>
          <li>We send the payment details for <b><?= h($o['payment_label']) ?></b> by email within <?= (int)$CONFIG['reply_hours'] ?> hours, with your invoice.</li>
          <li>Quote <b><?= h($o['ref']) ?></b> on the payment so we can match it to your order.</li>
          <li>Once your payment arrives, we pack your order and send it from Japan within <?= (int)$CONFIG['hold_hours'] ?> hours.</li>
          <li>You get your tracking number by email, and can check progress any time on <a href="<?= h(url('track')) ?>">Track an order</a>.</li>
        </ol>
        <hr style="border:none;border-top:1px solid var(--hair);margin:20px 0">
        <div class="sl" style="border:none;padding:0"><span>Goods</span><span><?= h($o['goods']) ?></span></div>
        <div class="sl" style="border:none;padding:4px 0 0"><span>Shipping<?= !empty($o['ship_label']) ? ' · '.h($o['ship_label']) : '' ?></span><span><?= h($o['shipping']) ?></span></div>
        <?php foreach($o['duty_lines'] ?? [] as $dl): ?><div class="sl" style="border:none;padding:4px 0 0"><span><?= h(ucfirst($dl[0])) ?></span><span><?= h($dl[2]) ?></span></div><?php endforeach; ?>
        <div class="sl" style="border:none;padding:4px 0 0"><span>Order total</span><b><?= h($o['total']) ?> <?= h($o['currency']) ?></b></div>
        <div class="sl" style="border:none;padding:4px 0 0"><span>Shipping to</span><span><?= h($o['city']) ?>, <?= h($o['country_name']) ?></span></div>
        <?php order_import_note($o); ?>
        <p style="font-size:13.5px;color:var(--muted);margin-top:16px">
          Nothing heard within <?= (int)$CONFIG['reply_hours'] ?> hours? Check your spam folder, then email
          <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a> quoting <?= h($o['ref']) ?>.</p>
      </div>
      <p style="margin-top:24px"><a class="btn g" href="<?= url('catalog') ?>">Continue shopping</a></p>
    <?php endif; ?>
  </div></section>

<?php elseif($page==='pay'): $o = $pay; $b = $o['btc']; $st = btc_state($o); $key = order_key($o['ref']);
  $cancelled = ($o['status'] ?? '') === 'cancelled'; $need = btc_settings()['confs']; $conf = (int)($b['confirmations'] ?? 0);
  $open = !$cancelled && in_array($st, ['awaiting','reported'], true); $uri = btc_uri($o);
  $heads = ['awaiting'=>'Pay with Bitcoin', 'reported'=>'Checking your payment', 'seen'=>'Payment received', 'confirmed'=>'Paid — thank you', 'short'=>'Payment received']; ?>
  <section style="padding-top:22px"><div class="wrap">
    <div class="payhead">
      <div class="kick">Order <b><?= h($o['ref']) ?></b> · <?= h($o['time']) ?></div>
      <h1><?= $cancelled ? 'Order cancelled' : h($heads[$st]) ?></h1>
      <?php if($open): ?><p class="lede">Your order is placed and your stock is reserved. Pay from any Bitcoin wallet: scan the code, or copy the amount and address.</p>
      <?php elseif(!$cancelled): ?><p class="lede">We’ve emailed your receipt to <b><?= h($o['email']) ?></b>. <?= $st === 'confirmed' ? 'We’re packing your order and will email your tracking number when it ships.' : 'Your payment is on the blockchain; this page updates when it confirms.' ?></p><?php endif; ?>
    </div>

    <div class="paygrid">
      <div class="paybox" id="payBox" data-state="<?= h($st) ?>" data-quoted="<?= (int)($b['quoted'] ?? 0) ?>"
           data-status="<?= h(url('paystatus', ['ref'=>$o['ref'], 'k'=>$key])) ?>">
      <?php if($cancelled): ?>
        <p>This order has been cancelled, so please don’t send a payment for it. If that’s a mistake, email <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a>.</p>
      <?php elseif($open): ?>
        <div class="payrow">
          <div class="qrcol">
            <div class="qr" id="qr" data-uri="<?= h($uri) ?>"><span class="qrph">QR code</span></div>
            <a class="btn wide gold" href="<?= h($uri) ?>">Open in wallet app</a>
          </div>
          <div class="pf">
            <?php if(!empty($b['sats'])): ?>
              <div class="l">Send exactly</div>
              <div class="v amt"><span><?= btc_amount($b['sats']) ?></span> <small>BTC</small>
                <button type="button" class="copy" data-copy="<?= btc_amount($b['sats']) ?>">Copy</button></div>
              <div class="n">Order total $<?= number_format($o['total_usd'], 2) ?> USD · 1 BTC = $<?= number_format($b['rate'], 2) ?> (<?= h($b['rate_source']) ?>)</div>
            <?php else: ?>
              <div class="l">Amount</div>
              <div class="v amt">$<?= number_format($o['total_usd'], 2) ?> <small>USD in BTC</small></div>
              <div class="n">We couldn’t get the Bitcoin price just now. This page tries again every minute, so please wait for the exact BTC amount before paying.</div>
            <?php endif; ?>
            <div class="l" style="margin-top:18px">To this Bitcoin address</div>
            <div class="v addr"><code><?= h($b['address']) ?></code>
              <button type="button" class="copy" data-copy="<?= h($b['address']) ?>">Copy</button></div>
            <?php if(!empty($b['sats'])): ?>
              <div class="hold">Amount held for <b id="countdown" data-expires="<?= (int)$b['expires'] ?>"><?= gmdate('i:s', max(0, $b['expires'] - time())) ?></b>. After that it updates to the current rate.</div>
            <?php endif; ?>
            <div class="watch"><i class="pulse"></i> <?= $st === 'reported' ? 'Checking transaction '.h(substr($b['reported'], 0, 12)).'… — this page updates by itself.' : 'Watching the blockchain for your payment. This page updates by itself.' ?></div>
          </div>
        </div>
        <ul class="paytips">
          <li><b>Send the exact amount in one payment.</b> If your exchange takes its withdrawal fee from the amount, add the fee on top.</li>
          <li><b>Bitcoin network only.</b> Not Lightning, and not wrapped “BTC” on other networks such as BEP-20 or ERC-20.</li>
          <li><b>Come back any time.</b> The link to this page is in your order email, <?= h($o['email']) ?>.</li>
        </ul>
        <details class="txform"<?= $st === 'reported' ? ' open' : '' ?>><summary>Paid already? Add your transaction ID</summary>
          <form method="post" action="index.php">
            <input type="hidden" name="action" value="btc_txid"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><input type="hidden" name="k" value="<?= h($key) ?>">
            <label for="txid">Transaction ID (or a link to it on a block explorer)</label>
            <div class="txrow"><input id="txid" name="txid" autocomplete="off" spellcheck="false" placeholder="e.g. 4a5e1e4baab89f3a32518a88c31bc87f…" required>
              <button class="btn" type="submit">Check payment</button></div>
          </form>
        </details>
      <?php else: $short = $st === 'short'; ?>
        <ol class="timeline">
          <li class="ok"><b>Order placed</b><span><?= h($o['time']) ?></span></li>
          <li class="ok"><b>Payment sent</b><span><?= btc_amount($b['paid_sats']) ?> BTC<?= $short ? ' — less than the '.btc_amount($b['expected_sats']).' BTC due' : '' ?></span></li>
          <li class="<?= $conf >= $need ? 'ok' : 'now' ?>"><b>Confirmed on the blockchain</b><span><?= $conf >= $need ? 'Confirmed' : 'Waiting for confirmation, usually 10–60 minutes' ?></span></li>
          <li class="<?= ($o['status'] ?? '') === 'shipped' ? 'ok' : ($conf >= $need && !$short ? 'now' : '') ?>"><b>Shipped from Japan</b><span><?= ($o['status'] ?? '') === 'shipped' ? 'On its way — tracking is in your email' : 'Within '.(int)$CONFIG['hold_hours'].' hours of confirmation, with tracking' ?></span></li>
        </ol>
        <?php if($short): ?><div class="errs" style="margin-top:16px">Your payment was less than the amount due. Please email <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a> and we’ll sort out the difference.</div><?php endif; ?>
        <div class="txbox"><div class="l">Transaction</div><code><?= h($b['txid']) ?></code>
          <a href="<?= h(btc_tx_url($b['txid'])) ?>" target="_blank" rel="noopener">Track it on mempool.space ↗</a></div>
      <?php endif; ?>
      </div>

      <aside class="summary">
        <h3>Your order</h3>
        <?php foreach($o['lines'] as $l): ?>
          <div class="sl"><span><?= h($l['name']) ?><br><span class="q"><?= (int)$l['qty'] ?> × <?= h($l['unit']) ?></span></span><span><?= h($l['total']) ?></span></div>
        <?php endforeach; ?>
        <div class="sl"><span style="color:var(--muted)">Goods</span><span><?= h($o['goods']) ?></span></div>
        <div class="sl"><span style="color:var(--muted)">Shipping · <?= h($o['ship_label']) ?></span><span><?= !empty($o['free_shipping']) && (float)$o['shipping_usd'] == 0 ? 'Free' : h($o['shipping']) ?></span></div>
        <?php foreach($o['duty_lines'] ?? [] as $dl): ?><div class="sl"><span style="color:var(--muted)"><?= h(ucfirst($dl[0])) ?></span><span><?= h($dl[2]) ?></span></div><?php endforeach; ?>
        <div class="tot"><span>Order total</span><span><?= h($o['total']) ?></span></div>
        <?php order_import_note($o); ?>
        <p class="n">Ships to <?= h($o['city']) ?>, <?= h($o['country_name']) ?>.<?= $o['currency'] !== 'USD' ? ' The BTC amount is worked out from the US-dollar total, $'.number_format($o['total_usd'], 2).'.' : '' ?></p>
        <p class="n">Questions? <a href="mailto:<?= h($CONFIG['email']) ?>?subject=<?= rawurlencode('Order '.$o['ref']) ?>"><?= h($CONFIG['email']) ?></a></p>
      </aside>
    </div>
  </div></section>
  <?php if($open): ?><script src="assets/qrcode.min.js?v=<?= @filemtime(FK_ROOT.'/assets/qrcode.min.js') ?>" defer></script><?php endif; ?>

<?php elseif($page==='how'): ?>
  <section style="padding-top:22px"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>No account, no application: order Pokémon cards in bulk straight away. Each product shows its price breaks, so you know the cost before checkout.<?php if(info_page('wholesale')): ?> See also our <a href="<?= h(url('page', ['pg'=>'wholesale'])) ?>">wholesale terms</a>.<?php endif; ?></p></div></div>
    <?php steps_block($CONFIG); ?>
    <div style="margin-top:40px" class="cats">
      <a href="<?= url('cases') ?>"><h3>Sealed cases</h3><p>Whole cases of booster boxes and ETBs, at our lowest per-box price.</p></a>
      <a href="<?= url('moq') ?>"><h3>Minimum orders</h3><p>The minimum, pack size and best price for each product.</p></a>
      <a href="<?= url('quote') ?>"><h3>Bulk quotes</h3><p>Quantities past our top tier, repeat orders and preorders.</p></a>
      <a href="<?= url('shipping') ?>"><h3>Shipping &amp; customs</h3><p>What delivery costs, how long it takes, and import charges.</p></a>
      <a href="<?= url('payment') ?>"><h3>Payment methods</h3><p>Which methods your country can use, and when payment is due.</p></a>
    </div>
  </div></section>

<?php elseif($page==='payment'): ?>
  <section style="padding-top:22px"><div class="wrap" style="max-width:820px">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>You pick a method at checkout. <?= array_filter($PAYMENTS, 'btc_method') ? 'Bitcoin is paid on your order page straight away. For every other method we' : 'We' ?> email payment details and your invoice within <?= (int)$CONFIG['reply_hours'] ?> hours.</p></div></div>
    <table class="tbl">
      <thead><tr><th>Method</th><th>Available to</th><th>Notes</th></tr></thead>
      <tbody>
        <?php foreach($PAYMENTS as $m):
          $where = $m['countries']==='*' ? 'All countries'
                 : implode(', ', array_map(fn($c)=>$COUNTRIES[$c] ?? $c, $m['countries'])); ?>
          <tr><td class="nm"><?= h($m['label']) ?></td><td><?= h($where) ?></td><td><?= h($m['note']) ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if(array_filter($PAYMENTS, 'btc_method')): ?>
    <h2 class="sub2">Paying with Bitcoin</h2>
    <div class="prose">
      <ol>
        <li><b>Order</b> and pick Bitcoin at checkout.</li>
        <li><b>Pay from any wallet</b> by scanning the QR code on your order page, or by copying the exact amount and our address. That amount stays fixed for <?= (int)btc_settings()['minutes'] ?> minutes at the current rate.</li>
        <li><b>Receive a receipt.</b> Once the page sees your payment on the blockchain, we email a receipt with a link to track it.</li>
        <li><b>Your order ships</b> within <?= (int)$CONFIG['hold_hours'] ?> hours of confirmation, which normally comes 10–60 minutes after paying.</li>
      </ol>
      <p>Before paying, make sure the address on your order page reads <code><?= h(btc_settings()['address']) ?></code>. No other Bitcoin address will ever come from us by email or chat.</p>
    </div>
    <?php endif; ?>
    <div class="notice" style="margin-top:22px">
      <b>No card details, passwords or wallet keys are ever requested.</b> With methods other than Bitcoin, you order first and
      we then send payment details, keeping your stock for <?= (int)$CONFIG['hold_hours'] ?> hours meanwhile. Compare any
      payment details with our email from <?= h($CONFIG['email']) ?>, and include your order reference.
    </div>
    <p style="font-size:14px;color:var(--ink2);margin-top:18px">Your invoice uses the currency selected at checkout, where shipping is also worked out. Import duty, VAT or GST and customs clearance fees are not included in our prices.</p>
  </div></section>

<?php elseif($page==='customs'):
  /* one destination: delivery times, shipping by weight, a worked landed-cost example and the customs
     rules behind the checkout estimate, with where they come from */
  $cname = $COUNTRIES[$ccode]; $cr = customs_rule($STORE, $ccode); $SM = ship_methods($STORE); $fs = free_ship_usd($STORE);
  $cfg_ = customs_cfg($STORE);
  $carrier_ = fn($mk)=>($SM[$mk]['carrier'] ?? '') !== '' ? $SM[$mk]['carrier'] : $SM[$mk]['label'];
  $ex_ = null;   /* the worked example: six of a popular sealed box at the six-unit price */
  foreach(array_merge(($c_ = collection_by_slug('japanese-pokemon-booster-boxes')) ? collection_products($c_) : [], $in_stock) as $p_)
    if(can_order($p_) && (float)($p_['weight'] ?? 0) > 0 && $p_['status'] !== 'preorder'){ $ex_ = $p_; break; }
  $cx_qty = $ex_ ? max(6, (int)$ex_['moq']) : 0;
  $cx_goods = $ex_ ? round(unit_price($ex_, $cx_qty) * $cx_qty, 2) : 0;
  $cx_kg = $ex_ ? (float)$ex_['weight'] * $cx_qty : 0;
  $rail_ = array_slice(new_first(array_values(array_filter($in_stock, 'can_order'))), 0, 6);
  $faq_ = [
    ['How quickly will my order reach '.$cname.'?', 'Counting from dispatch, '.$SM['standard']['label'].' by '.$carrier_('standard').' takes '.ship_days($STORE, $ccode, 'standard').' and '.$SM['express']['label'].' by '.$carrier_('express').' takes '.ship_days($STORE, $ccode, 'express').'. Orders leave us within '.(int)$CONFIG['hold_hours'].' hours of payment, and customs may add a day or two.'],
    ['Will '.$cname.' charge me import duty or tax?', customs_summary($STORE, $ccode, $cname).(trim($cr['note'] ?? '') !== '' ? ' '.trim($cr['note']) : '')],
    ['Do I see import charges before paying?', 'Yes. Select '.$cname.' at checkout and an estimate of duty and tax for your order appears beside the delivery options, before you pay. The estimate is in US dollars; customs uses its own exchange rate, and the carrier may charge a clearance fee on top.'],
    ['What happens if the parcel is damaged or lost?', 'All parcels are tracked. If yours turns up damaged or goes missing on the way, you pick a replacement package, sent at our cost, or a full refund.'.(info_page('delivery-guarantee') ? ' The delivery guarantee page explains how to claim.' : '')],
  ]; ?>
  <section class="cx"><div class="wrap">
    <div class="cxhead">
      <h1><?= h($h1) ?></h1>
      <p class="lede">Sealed Pokémon cards in English and Japanese<?= isset($CATEGORIES['onepiece']) ? ', plus the One Piece Card Game,' : '' ?> sent from Japan to <?= h($cname) ?> with tracking all the way.
        <?= h($SM['standard']['label']) ?> by <?= h($carrier_('standard')) ?> takes <?= h(ship_days($STORE, $ccode, 'standard')) ?>; <?= h($SM['express']['label']) ?> by <?= h($carrier_('express')) ?> <?= h(ship_days($STORE, $ccode, 'express')) ?>.
        <?= h(customs_summary($STORE, $ccode, $cname)) ?></p>
      <div class="hero-cta"><a class="btn" href="<?= url('catalog') ?>">Browse all products</a><a class="btn g" href="<?= url('quote') ?>">Get a bulk quote</a></div>
    </div>

    <div class="srcards cxcards">
      <div class="k2"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span><b><?= h(ship_days($STORE, $ccode, 'standard')) ?></b><span><?= h($SM['standard']['label'].' · '.$carrier_('standard')) ?></span></div>
      <div class="k3"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 2 4 13.5h6.5L9.5 22 20 9.5h-6.6L13.5 2Z"/></svg></span><b><?= h(ship_days($STORE, $ccode, 'express')) ?></b><span><?= h($SM['express']['label'].' · '.$carrier_('express')) ?></span></div>
      <div class="k4"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M4 7h16v12H4zM4 7l2-3h12l2 3M9 11h6"/></svg></span><b><?= h(customs_brief($cr)) ?></b><span>Import charges, estimated at checkout</span></div>
      <div class="k1"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M12 3 4.5 6v5.5c0 4.6 3.1 8.2 7.5 9.5 4.4-1.3 7.5-4.9 7.5-9.5V6L12 3Z"/></svg></span><b>Replacement or refund</b><span>For parcels damaged or lost on the way</span></div>
    </div>

    <?php if(count($rail_) >= 4): ?>
    <div class="sechead" style="margin-top:40px"><div><h2>Ready to send to <?= h($cname) ?> today</h2><p>In stock, in the factory seal, at bulk prices.</p></div><a href="<?= url('catalog') ?>">Shop all →</a></div>
    <div class="mrail"><?php foreach($rail_ as $p) mini_card($p); ?></div>
    <?php endif; ?>

    <div class="cxgrid2">
      <article class="prose cxbody">
        <h2 id="shipping-rates">Shipping from Japan to <?= h($cname) ?></h2>
        <p>Charged at checkout according to your order's packed weight. Delivery times are working days from dispatch, not counting any time in customs.</p>
        <div class="tblwrap"><table class="tbl">
          <thead><tr><th>Option</th><th>Delivery</th><?php foreach([1, 2, 5, 10] as $kg_): ?><th class="r">Up to <?= $kg_ ?> kg</th><?php endforeach; ?></tr></thead>
          <tbody><?php foreach($SM as $mk=>$mm): ?><tr><td class="nm"><?= h($mm['label']) ?><br><small><?= h($carrier_($mk)) ?></small></td><td><?= h(ship_days($STORE, $ccode, $mk)) ?></td>
            <?php foreach([1, 2, 5, 10] as $kg_): ?><td class="r"><?= money(shipping_usd($STORE, $ccode, $kg_, $mk, 0)) ?></td><?php endforeach; ?></tr><?php endforeach; ?></tbody>
        </table></div>
        <?php if($fs): ?><p class="small">Orders over <?= money_whole($fs) ?> ship free by <?= h($SM['standard']['label']) ?>; <?= h($SM['express']['label']) ?> then costs only the difference.</p><?php endif; ?>

        <?php if($ex_ && $cr): $cols_ = [];
          foreach($SM as $mk=>$mm){ $sh_ = shipping_usd($STORE, $ccode, $cx_kg, $mk, $cx_goods); $cols_[$mk] = [$sh_, customs_estimate($STORE, $ccode, $cx_goods, $sh_, $mk)]; } ?>
        <h2 id="landed-cost">What an order costs, landed in <?= h($cname) ?></h2>
        <p><?= $cx_qty ?> × <?= h($ex_['name']) ?> at <?= money(unit_price($ex_, $cx_qty)) ?> each, about <?= rtrim(rtrim(number_format($cx_kg, 1), '0'), '.') ?> kg packed. Figures in <?= cur_code() ?>, worked out the same way as at checkout.</p>
        <div class="tblwrap"><table class="tbl cxland">
          <thead><tr><th></th><?php foreach($SM as $mk=>$mm): ?><th class="r"><?= h($mm['label']) ?></th><?php endforeach; ?></tr></thead>
          <tbody>
            <tr><td>Goods</td><?php foreach($cols_ as $c__): ?><td class="r"><?= money($cx_goods) ?></td><?php endforeach; ?></tr>
            <tr><td>Shipping</td><?php foreach($cols_ as [$sh_, $e_]): ?><td class="r"><?= $sh_ > 0 ? money($sh_) : 'Free' ?></td><?php endforeach; ?></tr>
            <?php if(array_filter($cols_, fn($c__)=>$c__[1]['prepaid_usd'] > 0)): ?><tr><td>Duty prepaid with the order</td><?php foreach($cols_ as [$sh_, $e_]): ?><td class="r"><?= $e_['prepaid_usd'] > 0 ? money($e_['prepaid_usd']) : '—' ?></td><?php endforeach; ?></tr><?php endif; ?>
            <tr><td>Duty and tax on delivery, estimated</td><?php foreach($cols_ as [$sh_, $e_]): ?><td class="r"><?= !$e_['known'] ? 'Not estimated' : ($e_['collect_usd'] > 0 ? money($e_['collect_usd']) : '—') ?></td><?php endforeach; ?></tr>
            <tr class="sum"><td>Landed cost</td><?php foreach($cols_ as [$sh_, $e_]): $lc_ = $cx_goods + $sh_ + $e_['prepaid_usd'] + $e_['collect_usd']; ?><td class="r"><?= money($lc_) ?></td><?php endforeach; ?></tr>
            <tr><td>Per unit</td><?php foreach($cols_ as [$sh_, $e_]): $lc_ = $cx_goods + $sh_ + $e_['prepaid_usd'] + $e_['collect_usd']; ?><td class="r"><?= money($lc_ / $cx_qty) ?></td><?php endforeach; ?></tr>
          </tbody>
        </table></div>
        <?php $e0_ = reset($cols_)[1]; $bd_ = array_merge($e0_['prepaid'], $e0_['lines']);
        if($bd_): ?><p class="small">By <?= h($SM['standard']['label']) ?>: <?= h(implode(' · ', array_map(fn($l)=>$l[0].' '.money($l[1]), $bd_))) ?>. <?= h($e0_['note']) ?></p>
        <?php elseif($e0_['note'] !== ''): ?><p class="small"><?= h($e0_['note']) ?></p><?php endif; ?>
        <p class="small">This is our estimate, not an official customs assessment. Any clearance or handling fee the carrier charges comes on top.</p>
        <?php endif; ?>

        <h2 id="customs">Import duty and tax in <?= h($cname) ?></h2>
        <?php if($cr): ?>
          <p><?= h(customs_summary($STORE, $ccode, $cname)) ?></p>
          <?php if(trim($cr['facts'] ?? '') !== ''): ?><?= rich($cr['facts']) ?><?php endif; ?>
          <?php if(trim($cr['pref'] ?? '') !== '' && trim($cr['facts'] ?? '') === ''): ?><p><?= h(trim($cr['pref'])) ?></p><?php endif; ?>
          <?php if(trim($cr['note'] ?? '') !== ''): ?><p><?= h(trim($cr['note'])) ?></p><?php endif; ?>
          <p class="small cxsrc"><?= ($cr['checked'] ?? '') !== '' ? 'Rates checked '.h(date('j F Y', strtotime($cr['checked']))).'.' : 'Standard rates for '.h($cname).'; check with its customs before a large import.' ?>
            Rates and rules can change, and <?= h($cname) ?>'s customs authority decides.<?php if(trim($cr['sources'] ?? '') !== ''): ?> Sources: <?= rich_inline($cr['sources']) ?><?php endif; ?></p>
        <?php else: ?>
          <p><?= h(customs_summary($STORE, $ccode, $cname)) ?></p>
        <?php endif; ?>

        <h2 id="questions">Shipping to <?= h($cname) ?>: your questions</h2>
        <div class="faqlist">
          <?php foreach($faq_ as [$q_, $a_]): ?><details><summary><?= h($q_) ?></summary><div><p><?= h($a_) ?></p></div></details><?php endforeach; ?>
        </div>
      </article>
      <aside class="cxside">
        <div class="spec">
          <div class="spech"><?= h($cname) ?> at a glance</div>
          <?php foreach($SM as $mk=>$mm): ?><div><span><?= h($mm['label']) ?><small><?= h($carrier_($mk)) ?></small></span><span><?= h(ship_days($STORE, $ccode, $mk)) ?></span></div><?php endforeach; ?>
          <div><span>Import charges</span><span><?= h(customs_brief($cr)) ?></span></div>
          <?php if($ccode === 'US' && !empty($cfg_['us_prepay']['on'])): ?><div><span>US duty</span><span>Prepaid by us by <?= h($SM['standard']['label']) ?>, up to US$<?= number_format((float)$cfg_['us_prepay']['limit_usd']) ?> of goods</span></div><?php endif; ?>
          <div><span>Tracking</span><span>Every parcel</span></div>
          <div><span>Dispatch</span><span>Within <?= (int)$CONFIG['hold_hours'] ?> hours of payment</span></div>
        </div>
        <?php $oth_ = customs_countries($STORE, $COUNTRIES); unset($oth_[$ccode]); asort($oth_); if($oth_): ?>
        <nav class="cxother" aria-label="Other destinations"><b>Other destinations</b>
          <?php foreach($oth_ as $oc=>$on): ?><a href="<?= h(url('customs', ['c'=>customs_slug($on)])) ?>"><?= h($on) ?></a><?php endforeach; ?>
          <a class="all" href="<?= h(url('shipping')) ?>#customs-by-country">All countries →</a></nav>
        <?php endif; ?>
      </aside>
    </div>
    <?php company_block(); ?>
  </div></section>
  <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $faq_)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>

<?php elseif($page==='shipping' || $page==='returns'):
  $SM = ship_methods($STORE); $fs = free_ship_usd($STORE);
  $policy = policy_split()[$page === 'returns' ? 'ret' : 'ship'];
  if($page === 'returns' && trim($policy) === '') $policy = "Every order should arrive complete and undamaged. If it doesn't, email [{email}](mailto:{email}) within 7 days of delivery with your order reference and photos, and we'll fix it.";
  $parts = preg_split('/^[ \t]*\{rates\}[ \t]*$/m', $policy, 2);
  preg_match_all('/^##\s+(.+)$/m', fill($policy), $heads); ?>
  <section style="padding-top:22px"><div class="wrap">
    <div class="srhead">
      <h1><?= h($h1) ?></h1>
      <p class="lede"><?= $page === 'returns' ? 'Something damaged, missing or wrong? Let us know within 7 days and we fix it. Below: how returns, refunds and cancellations work, step by step.'
        : 'Every order leaves Japan carefully packed and tracked, with shipping priced before you pay. Here is how delivery times, customs and duty work.' ?></p>
    </div>
    <?php if($page === 'shipping'): ?>
    <div class="srcards">
      <?php if($fs): ?><div class="k1"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M3 6.5A1.5 1.5 0 0 1 4.5 5h9A1.5 1.5 0 0 1 15 6.5V8h2.6a1.5 1.5 0 0 1 1.2.6l2.4 3.2c.2.26.3.58.3.9V16a1.5 1.5 0 0 1-1.5 1.5h-.6a2.75 2.75 0 0 1-5.3 0H9.9a2.75 2.75 0 0 1-5.3 0h-.1A1.5 1.5 0 0 1 3 16V6.5Zm12 3V13h4.5l-1.9-2.5a1.5 1.5 0 0 0-1.2-.6H15ZM7.25 18.25a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm9.4 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z"/></svg></span><b>Free shipping</b><span>On orders over <?= money_whole($fs) ?></span></div><?php endif; ?>
      <div class="k2"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" d="M12 7v5l3 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg></span><b><?= h($SM['standard']['label']) ?></b><span><?= h((($SM['standard']['carrier'] ?? '') !== '' ? $SM['standard']['carrier'].' · ' : '').$SM['standard']['days']) ?></span></div>
      <div class="k3"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M13.5 2 4 13.5h6.5L9.5 22 20 9.5h-6.6L13.5 2Z"/></svg></span><b><?= h($SM['express']['label']) ?></b><span><?= h((($SM['express']['carrier'] ?? '') !== '' ? $SM['express']['carrier'].' · ' : '').$SM['express']['days']) ?></span></div>
      <div class="k4"><span class="ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5v-9ZM3.5 7.5 12 12m0 0 8.5-4.5M12 12v9"/></svg></span><b>Quick dispatch</b><span>Leaves Japan within <?= (int)$CONFIG['hold_hours'] ?> hours of payment</span></div>
    </div>
    <?php endif; ?>
    <div class="srgrid">
      <?php if(count($heads[1]) >= 3): ?>
      <nav class="srtoc" aria-label="On this page"><b>On this page</b><ol>
        <?php foreach($heads[1] as $hd): ?><li><a href="<?= h(url($page)) ?>#<?= h(slugify($hd)) ?>"><?= h(preg_replace('/\[([^\]]+)\]\([^)]*\)|\*\*/', '$1', $hd)) ?></a></li><?php endforeach; ?>
      </ol></nav>
      <?php endif; ?>
      <article class="prose sr">
        <?= rich($parts[0]) ?>
        <?php if(count($parts) === 2): ship_rates_block(); echo rich($parts[1]); endif; ?>
        <?php if($page === 'shipping') customs_grid(); ?>
        <p class="small"><?= $page === 'returns' ? 'For delivery times, rates and customs, see <a href="'.h(url('shipping')).'">Shipping &amp; customs</a>.' : 'For damaged, missing or wrong items, refunds and cancellations, see <a href="'.h(url('returns')).'">Returns</a>.' ?></p>
        <div class="srcontact">
          <div><b>Anything we haven't covered?</b><span>Our team answers within <?= (int)$CONFIG['reply_hours'] ?> hours. Try the <a href="<?= url('faq') ?>">questions page</a> or <a href="<?= url('contact') ?>">get in touch</a>.</span></div>
          <div class="row2">
            <a class="btn" href="mailto:<?= h($CONFIG['email']) ?>">Email <?= h($CONFIG['email']) ?></a>
            <?php if(trim($CONFIG['chat_code'] ?? '') !== ''): ?><button type="button" class="btn g" data-open-chat hidden>Chat with us</button><?php endif; ?>
          </div>
        </div>
      </article>
    </div>
    <?php company_block(); ?>
  </div></section>
  <?php $qa = policy_questions($policy);
  if($qa): ?><script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $qa)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script><?php endif; ?>

<?php elseif($page==='cases'):
  $is_case = fn($p)=>(bool)preg_match('/\bcases?\b/i', $p['name']);
  $sealed = array_values(array_filter($PRODUCTS, fn($p)=>($p['cond'] ?? 'Sealed') === 'Sealed'));
  $cases = array_values(array_filter($sealed, $is_case));
  $packs = array_values(array_filter($sealed, fn($p)=>!$is_case($p) && $p['step'] > 1)); ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Whole cases of Japanese booster boxes and Elite Trainer Boxes in the original factory seal, and case-pack prices on individual boxes. Each tier lowers the per-box price, and you see every tier before ordering.</p></div>
      <a href="<?= url('quote') ?>">Need a bigger quantity? Ask for a quote →</a></div>
    <?php if($cases): ?>
      <h2 class="sub2" style="margin-top:6px">Sealed cases</h2>
<?php view_switch(); ?><div class="grid pgrid"><?php foreach($cases as $p) include_card($p); ?></div>
    <?php endif; ?>
    <?php if($packs): ?>
      <h2 class="sub2">Boxes at case-pack prices</h2>
      <div class="tblwrap"><table class="tbl bulk">
        <thead><tr><th>Product</th><th>Sold in</th><th>Bulk prices per unit</th><th class="r">Order</th></tr></thead>
        <tbody>
        <?php foreach($packs as $p): ?>
          <tr><td><div class="nm"><a href="<?= h(url('product', ['id'=>$p['id']])) ?>" style="text-decoration:none"><?= h($p['name']) ?></a></div>
                <div class="sk"><?= h(implode(' · ', array_filter([$p['set'], $CATEGORIES[$p['cat']]['label'], $p['status']==='preorder' ? 'Preorder' : '']))) ?></div></td>
              <td>Packs of <?= (int)$p['step'] ?></td>
              <td><?php tier_chips($p, false); ?></td>
              <td class="r"><?php if(can_order($p)): ?><form method="post" action="index.php" class="rowbuy"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><input type="hidden" name="from" value="<?= h(here_path()) ?>">
                <?php stepper($p, 'qty', $p['moq'], $p['moq']); ?><button class="btn" type="submit">Add</button></form><?php else: ?><span class="sk">Sold out</span><?php endif; ?></td></tr>
        <?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
    <div class="prose after">
      <h2>Why buy Pokémon booster boxes by the case</h2>
      <p>No cheaper way exists to stock up on a Japanese set than a sealed case. The boxes arrive in the distributor's own carton, and each box costs less than it would bought singly. Cases suit card shops preparing for a new release, online stores selling boxes and loose packs, and breakers who open on stream.</p>
      <p>A Japanese case isn't the same size as an English one. Depending on the product, most Japanese booster box cases contain 12 or 20 boxes, and Elite Trainer Box cases contain 10. Each product name states the exact count.</p>
      <h3>Case pricing, explained</h3>
      <ul>
        <li><b>Price tiers are public.</b> Each tier reached lowers the unit price, and the cart applies it for you.</li>
        <li><b>Quantities follow the pack size.</b> A box sold in sixes is ordered six at a time, so your order always matches the packing.</li>
        <li><b>Past our top tier?</b> <a href="<?= h(url('quote')) ?>">Ask for a quote</a> on several cases, repeat orders or preorder allocations.</li>
      </ul>
      <p>The <a href="<?= h(url('moq')) ?>">minimum orders</a> page covers every product, and our <a href="<?= h(url('b2b')) ?>">trade list</a> tells you when new cases arrive.</p>
    </div>
  </div></section>

<?php elseif($page==='moq'): ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>For each product: the smallest quantity you can order, the step it's sold in, and its price at our best tier. There's nothing to sign up for; choose a quantity and the bulk price kicks in automatically.</p></div></div>
    <?php foreach($CATEGORIES as $ck=>$c): $cp = array_values(array_filter($PRODUCTS, fn($p)=>$p['cat'] === $ck)); if(!$cp) continue; ?>
      <h2 class="sub2" id="<?= h(cat_slug($ck)) ?>"><?= h($c['label']) ?></h2>
      <div class="tblwrap"><table class="tbl">
        <thead><tr><th>Product</th><th class="r">Minimum</th><th class="r">Sold in</th><th class="r">From</th><th class="r">Best price</th></tr></thead>
        <tbody><?php foreach($cp as $p): $tt = tiers($p); $top = end($tt); ?>
          <tr><td class="nm"><a href="<?= h(url('product', ['id'=>$p['id']])) ?>" style="text-decoration:none"><?= h($p['name']) ?></a></td>
            <td class="r"><?= (int)$p['moq'] ?></td><td class="r"><?= $p['step'] > 1 ? (int)$p['step'].'s' : 'Singles' ?></td>
            <td class="r"><?= money(unit_price($p, $p['moq'])) ?></td>
            <td class="r"><b style="color:var(--green)"><?= money($top[1]) ?></b> <span class="sk">at <?= (int)$top[0] ?>+</span></td></tr>
        <?php endforeach; ?></tbody></table></div>
    <?php endforeach; ?>
    <div class="prose after">
      <h2>Reading this table</h2>
      <ul>
        <li><b>Minimum:</b> the lowest quantity you can order. Sealed booster boxes normally begin at 4 or 6, to fit a case; singles begin at one.</li>
        <li><b>Sold in:</b> the step your quantity rises by, so boxes sold in sixes go 6, 12, 18 and onwards.</li>
        <li><b>Bulk tiers:</b> each tier you pass lowers the unit price. Every listing shows them, and the cart does the maths.</li>
      </ul>
      <p>Want a mixed order, or more than our top tier? <a href="<?= h(url('quote')) ?>">Ask for a bulk quote</a>. Ready to buy? Head to the <a href="<?= h(url('catalog')) ?>">shop</a> or <a href="<?= h(url('cases')) ?>">sealed cases</a>.</p>
    </div>
  </div></section>

<?php elseif($page==='quote'): $f = $form ?? []; $ql = cart_lines(); ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Whole cases, mixed pallets, repeat orders or preorder allocations: send us your list and you'll have prices and availability within <?= (int)$CONFIG['reply_hours'] ?> hours. For everyday quantities you don't need a quote; the bulk prices on each listing apply at once.</p></div></div>
    <?php if($errors): ?><div class="errs"><b>Please fix the following:</b><ul><?php foreach($errors as $e) echo '<li>'.h($e).'</li>'; ?></ul></div><?php endif; ?>
    <div class="cogrid">
      <form method="post" action="index.php">
        <input type="hidden" name="action" value="quote"><?php form_guard(); ?>
        <fieldset><legend>Your details</legend>
          <div class="two">
            <div class="fld"><label for="q_name">Name</label><input id="q_name" name="name" autocomplete="name" value="<?= h($f['name'] ?? '') ?>"></div>
            <div class="fld"><label for="q_company">Business (optional)</label><input id="q_company" name="company" autocomplete="organization" value="<?= h($f['company'] ?? '') ?>"></div>
          </div>
          <div class="two">
            <div class="fld"><label for="q_email">Email</label><input id="q_email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? '') ?>"></div>
            <div class="fld"><label for="q_country">Ships to</label><select id="q_country" name="country" autocomplete="country"><option value="">Select…</option>
              <?php foreach($COUNTRIES as $code=>$nm): ?><option value="<?= h($code) ?>" <?= ($f['country'] ?? '')===$code?'selected':'' ?>><?= h($nm) ?></option><?php endforeach; ?></select></div>
          </div>
        </fieldset>
        <fieldset><legend>What do you need?</legend>
          <?php if($ql): ?>
            <label class="agree" style="margin-top:0"><input type="checkbox" name="with_cart" value="1" <?= !$errors || !empty($f['with_cart']) ? 'checked' : '' ?>>
              <span>Include my current order (<?= count($ql) ?> product<?= count($ql)===1?'':'s' ?>, <?= money(cart_total()) ?>)</span></label>
          <?php endif; ?>
          <div class="fld"><label for="q_msg">Products and quantities</label>
            <textarea id="q_msg" name="message" rows="6" placeholder="e.g. 4 cases of Storm Emeralda booster boxes, 2 cases of 30th Celebration ETBs, monthly. Anything about timing, delivery or payment helps too."><?= h($f['message'] ?? '') ?></textarea></div>
          <button class="btn wide" type="submit">Ask for my quote</button>
          <p style="font-size:12.5px;color:var(--muted);margin-top:10px">Expect our email within <?= (int)$CONFIG['reply_hours'] ?> hours. No sign-up and no commitment.</p>
        </fieldset>
      </form>
      <aside class="summary">
        <h3>Worth knowing</h3>
        <ul class="ticks">
          <li>Listed bulk prices need no quote: order those whenever you like.</li>
          <li>We quote for quantities beyond our top tier, mixed cases, repeat orders and preorder allocations.</li>
          <li>All orders leave Japan tracked, to any country.</li>
        </ul>
        <p class="n">Rather use email? <a href="mailto:<?= h($CONFIG['email']) ?>?subject=<?= rawurlencode('Bulk quote') ?>"><?= h($CONFIG['email']) ?></a></p>
      </aside>
    </div>
  </div></section>

<?php elseif($page==='b2b'): $f = $form ?? []; ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Made for card shops, online stores, distributors and event organizers. Hear about new Japanese arrivals, preorder openings and bulk offers by email, before anyone sees them on the site.</p></div></div>
    <?php if($errors): ?><div class="errs"><b>Please fix the following:</b><ul><?php foreach($errors as $e) echo '<li>'.h($e).'</li>'; ?></ul></div><?php endif; ?>
    <div class="cogrid">
      <form method="post" action="index.php">
        <input type="hidden" name="action" value="b2b"><?php form_guard(); ?>
        <fieldset><legend>Join the list</legend>
          <div class="fld"><label for="b_email">Email</label><input id="b_email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? '') ?>"></div>
          <div class="two">
            <div class="fld"><label for="b_company">Business name (optional)</label><input id="b_company" name="company" autocomplete="organization" value="<?= h($f['company'] ?? '') ?>"></div>
            <div class="fld"><label for="b_country">Country (optional)</label><select id="b_country" name="country" autocomplete="country"><option value="">Select…</option>
              <?php foreach($COUNTRIES as $code=>$nm): ?><option value="<?= h($code) ?>" <?= ($f['country'] ?? '')===$code?'selected':'' ?>><?= h($nm) ?></option><?php endforeach; ?></select></div>
          </div>
          <div class="two">
            <div class="fld"><label for="b_type">You are (optional)</label><select id="b_type" name="type"><option value="">Select…</option>
              <?php foreach(['Card shop', 'Online retailer', 'Distributor', 'Event organizer', 'Box breaker', 'Collector'] as $t): ?><option <?= ($f['type'] ?? '')===$t?'selected':'' ?>><?= h($t) ?></option><?php endforeach; ?></select></div>
            <div class="fld"><label for="b_int">Most interested in (optional)</label><select id="b_int" name="interest"><option value="">Everything</option>
              <?php foreach(['Sealed cases & booster boxes', 'Elite Trainer Boxes & premium sets', 'Single cards', 'Preorders & new releases'] as $t): ?><option <?= ($f['interest'] ?? '')===$t?'selected':'' ?>><?= h($t) ?></option><?php endforeach; ?></select></div>
          </div>
          <button class="btn wide" type="submit">Join the trade list</button>
          <p style="font-size:12.5px;color:var(--muted);margin-top:10px">No more than a few emails a month; reply “stop” to leave at any time. Read our <?php if(info_page('privacy-policy')): ?><a href="<?= h(url('page', ['pg'=>'privacy-policy'])) ?>">privacy policy</a><?php else: ?>privacy policy<?php endif; ?>.</p>
        </fieldset>
      </form>
      <aside class="summary">
        <h3>What members receive</h3>
        <ul class="ticks">
          <li>Alerts when new Japanese sets and restocks land</li>
          <li>Early word on preorders, to lock in your allocation</li>
          <li>Case offers and clearance prices just for the list</li>
        </ul>
        <p class="n">Want to order today? <a href="<?= h(url('cases')) ?>">Sealed cases</a> · <a href="<?= h(url('quote')) ?>">Get a quote</a></p>
      </aside>
    </div>
  </div></section>

<?php elseif($page==='track'): $f = $form ?? []; $o = $tracked ?? null; ?>
  <section class="top"><div class="wrap" style="max-width:860px">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Type your order reference, which begins with PR- and appears in your confirmation email, plus the email address you used to order.</p></div></div>
    <?php if($errors): ?><div class="errs"><?php foreach($errors as $e) echo '<div>'.h($e).'</div>'; ?></div><?php endif; ?>
    <?php if($o): $st = $o['status'] ?? 'new'; $paid = in_array($st, ['paid','shipped'], true) || (!empty($o['btc']) && in_array(btc_state($o), ['seen','confirmed'], true)); ?>
      <div class="panel" style="margin-bottom:22px">
        <h2>Order <?= h($o['ref']) ?> · <?= h(status_label(ORDER_STATUSES, $st)) ?></h2>
        <?php if($st === 'cancelled'): ?><p>This order was cancelled. Questions? Email <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a>.</p>
        <?php else: ?>
        <ol class="timeline">
          <li class="ok"><b>Order placed</b><span><?= h($o['time']) ?></span></li>
          <li class="<?= $paid ? 'ok' : 'now' ?>"><b>Payment</b><span><?= $paid ? 'Received — thank you' : (!empty($o['btc']) ? 'Waiting for your Bitcoin payment' : 'Payment details are sent to your email; quote '.h($o['ref']).' when you pay') ?></span></li>
          <li class="<?= $st === 'shipped' ? 'ok' : ($paid ? 'now' : '') ?>"><b>Shipped from Japan</b><span><?= $st === 'shipped' ? 'On its way'.(!empty($o['tracking']) ? ' — tracking number <b>'.h($o['tracking']).'</b>' : ' — tracking is in your email') : 'Within '.(int)$CONFIG['hold_hours'].' hours of payment, with tracking' ?></span></li>
        </ol>
        <?php if(!empty($o['btc']) && !$paid): ?><p><a class="btn" href="<?= h(url('pay', ['ref'=>$o['ref'], 'k'=>order_key($o['ref'])])) ?>">Go to your payment page</a></p><?php endif; ?>
        <?php endif; ?>
        <div style="margin-top:16px">
          <?php foreach($o['lines'] as $l): ?><div class="sl"><span><?= h($l['name']) ?> <span class="q">× <?= (int)$l['qty'] ?></span></span><span><?= h($l['total']) ?></span></div><?php endforeach; ?>
          <div class="tot"><span>Order total</span><span><?= h($o['total']) ?></span></div>
          <p class="sk" style="margin-top:8px">Ships to <?= h($o['city']) ?>, <?= h($o['country_name']) ?> · <?= h($o['ship_label'] ?? '') ?></p>
        </div>
      </div>
    <?php endif; ?>
    <form method="post" action="index.php" class="panel trackform">
      <input type="hidden" name="action" value="track">
      <div class="two">
        <div class="fld"><label for="t_ref">Order reference</label><input id="t_ref" name="ref" required placeholder="PR-26-XXXXX" autocomplete="off" value="<?= h($f['ref'] ?? '') ?>" style="text-transform:uppercase"></div>
        <div class="fld"><label for="t_email">Email used for the order</label><input id="t_email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? '') ?>"></div>
      </div>
      <button class="btn" type="submit">Find my order</button>
    </form>
    <p style="margin-top:18px;font-size:14px;color:var(--ink2)">Lost your reference? Write to <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a> from the email you ordered with. A new tracking number may need 24–48 hours before its first scan shows; see <a href="<?= h(url('shipping')) ?>">Shipping &amp; customs</a>.</p>
  </div></section>

<?php elseif($page==='reviews'): ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <?php if($REVIEWS): ?><p><?= stars(review_avg($REVIEWS)) ?> <b><?= number_format(review_avg($REVIEWS), 1) ?> out of 5</b> from <?= count($REVIEWS) ?> review<?= count($REVIEWS)===1?'':'s' ?>. Each one comes from a customer who ordered from us.</p><?php endif; ?></div></div>
    <?php if($REVIEWS): ?><div class="revs"><?php foreach($REVIEWS as $r) review_card($r); ?></div>
    <?php else: ?><p class="empty">There are no reviews yet. Ordered from us? Write to <a href="mailto:<?= h($CONFIG['email']) ?>?subject=<?= rawurlencode('My review') ?>"><?= h($CONFIG['email']) ?></a> and share your experience.</p><?php endif; ?>
    <p style="margin-top:22px;font-size:14px;color:var(--ink2)">Placed an order with us? Tell us how it went by emailing <a href="mailto:<?= h($CONFIG['email']) ?>?subject=<?= rawurlencode('My review') ?>"><?= h($CONFIG['email']) ?></a> with your order reference.</p>
  </div></section>

<?php elseif($page==='faq'): ?>
  <section style="padding-top:22px"><div class="wrap" style="max-width:860px">
    <div class="sechead"><div><h1><?= h($h1) ?></h1></div></div>
    <div class="faq">
      <?php $faqs = array_map(fn($f)=>[fill($f[0]), fill($f[1])], $STORE['faqs']);
      foreach($faqs as $i=>$fq): ?>
        <details <?= $i===0?'open':'' ?>><summary><?= h($fq[0]) ?></summary><p><?= h($fq[1]) ?></p></details>
      <?php endforeach; ?>
    </div>
    <?php $more = [['Shipping & Returns', url('shipping')], ['How ordering works', url('how')], ['Payment methods', url('payment')]];
    foreach(['wholesale'=>'Wholesale terms', 'about'=>'About '.$CONFIG['brand'], 'terms'=>'Terms of sale', 'privacy-policy'=>'Privacy policy'] as $pg_=>$lb_) if(info_page($pg_)) $more[] = [$lb_, url('page', ['pg'=>$pg_])];
    $more[] = ['Contact us', url('contact')];
    guide_links(PAGE_GUIDES['faq'], 'More answers', $more); ?>
  </div></section>
  <script type="application/ld+json">
  <?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($f)=>
    ['@type'=>'Question','name'=>$f[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$f[1]]], $faqs)],
    JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?>
  </script>

<?php elseif($page==='contact'): ?>
  <section style="padding-top:22px"><div class="wrap" style="max-width:700px">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Questions on stock, allocation pricing or an existing order.</p></div></div>
    <table class="tbl">
      <tbody>
        <tr><td class="nm">Email</td><td><a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a></td></tr>
        <?php if($CONFIG['phone']): ?><tr><td class="nm">Phone</td><td><?= h($CONFIG['phone']) ?></td></tr><?php endif; ?>
        <tr><td class="nm">Business</td><td><?= h($CONFIG['legal_name']) ?>, <?= h($CONFIG['address']) ?></td></tr>
        <tr><td class="nm">Existing order</td><td>Quote your order reference (format PR-26-XXXXX) in the subject line.</td></tr>
      </tbody>
    </table>
    <p style="margin-top:22px;font-size:14.5px;color:var(--ink2)">For standing orders, full-case volumes or allocation on an upcoming release, email us with the sets and quantities you want and we will come back with pricing.</p>
    <?php company_block(); ?>
  </div></section>

<?php elseif($page==='sets'): ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>All the English and Japanese Pokémon card sets in our range, sorted by series. Open a set to see its Elite Trainer Boxes, booster boxes and collections together.</p></div></div>
    <?php $shown = [];
    foreach($SERIES as $k=>$sr): $ss = series_sets($k); if(!$ss) continue; $shown += $ss; ?>
      <div class="sechead" style="margin:30px 0 14px"><div><h2><?= h($sr['name']) ?></h2></div>
        <a href="<?= h(url('series', ['s'=>$sr['slug']])) ?>">About <?= h($sr['name']) ?> →</a></div>
      <?php set_tiles($ss);
    endforeach;
    $other = array_diff_key(sets_all(), $shown);
    if($other): ?><div class="sechead" style="margin:30px 0 14px"><div><h2>Other sets</h2></div></div><?php set_tiles($other); endif; ?>
  </div></section>

<?php elseif($page==='series'):
  $ss = series_sets($series['key']);
  $sp = array_values(array_filter($PRODUCTS, fn($p)=>isset($ss[$p['set']])));
  $s_cards = array_filter($sp, fn($p)=>!empty($p['card'])); $sp = array_values(array_filter($sp, fn($p)=>empty($p['card']))); ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1></div><span class="count"><?= number_format(count($sp) + count($s_cards)) ?> product<?= count($sp) + count($s_cards) === 1 ? '' : 's' ?></span></div>
    <?php if(trim($series['intro'] ?? '') !== ''): ?><div class="prose lead"><?= rich($series['intro']) ?></div><?php endif; ?>
    <?php if($ss): ?><h2 class="sub2">Sets</h2><?php set_tiles($ss); endif; ?>
    <?php if($s_cards): ?><p class="morecards"><a class="btn g" href="<?= h(url('catalog', ['series'=>$series['key'], 'type'=>'singles'])) ?>">Browse <?= number_format(count($s_cards)) ?> <?= h($series['name']) ?> single cards →</a></p><?php endif; ?>
    <?php if($sp): ?><h2 class="sub2"><?= $s_cards ? 'Sealed '.h($series['name']).' products' : 'All '.h($series['name']).' products' ?></h2><?php view_switch(); ?><div class="grid pgrid"><?php foreach($sp as $p) include_card($p); ?></div><?php endif; ?>
    <?php guide_links(PAGE_GUIDES['series'], 'Guides to '.$series['name'].' cards'); ?>
  </div></section>

<?php elseif($page==='set'):
  $sp = set_products($set['name']);
  $others = isset($SERIES[$set['series']]) ? array_diff_key(series_sets($set['series']), [$set['name']=>true]) : []; ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1></div><span class="count"><?= count($sp) ?> product<?= count($sp)===1?'':'s' ?></span></div>
    <?php if(trim($set['intro']) !== ''): ?><div class="prose lead"><?= rich($set['intro']) ?></div><?php endif; ?>
    <?php if(($psk_ = poke_list_for(['set'=>$set['name']])) && ($psn_ = count(poke_list_rows($psk_))) >= 20): ?><p class="notice clcard">Collecting the set? <a href="<?= h(url('cardlist', ['cl'=>$psk_])) ?>">See the full <?= h(POKE_LISTS[$psk_]['name']) ?> card list</a>: all <?= (int)$psn_ ?> cards by number and rarity, each with its price.</p><?php endif; ?>
    <?php $st_cards = cards_by_number(array_filter($sp, fn($p)=>!empty($p['card']))); $st_sealed = array_values(array_filter($sp, fn($p)=>empty($p['card'])));
    view_switch();
    if($st_sealed && ($pg_num <= 1 || !$st_cards)): ?>
      <?php if($st_cards): ?><h2 class="sub2">Sealed <?= h($set['name']) ?> products</h2><?php endif; ?>
      <div class="grid pgrid"><?php foreach($st_sealed as $p) include_card($p); ?></div>
    <?php endif;
    if($st_cards): ?>
      <div class="sechead sub2" id="cards"><h2 style="margin:0"><?= h($set['name']) ?> single cards</h2>
        <a class="count" href="<?= h(url('catalog', ['set'=>$set['name'], 'type'=>'singles'])) ?>" rel="nofollow"><?= number_format(count($st_cards)) ?> cards · filter by rarity or price →</a></div>
      <?php grid_paged($st_cards, 'set', ['s'=>$set['slug']], '#cards');
    endif; ?>
    <?php if($others): ?><h2 class="sub2">More <?= h($SERIES[$set['series']]['name']) ?> sets</h2><?php set_tiles($others); endif; ?>
    <?php guide_links(PAGE_GUIDES['set:'.$set['slug']] ?? PAGE_GUIDES['set'], 'Guides to '.$set['name'].' and more'); ?>
  </div></section>

<?php elseif($page==='collection'):
  $cp = collection_products($coll); ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1></div><span class="count"><?= count($cp) ?> product<?= count($cp)===1?'':'s' ?></span></div>
    <?php if(trim($coll['intro'] ?? '') !== ''): ?><div class="prose lead"><?= rich($coll['intro']) ?></div><?php endif; ?>
    <?php if($cp): ?><?php view_switch(); grid_paged($cp, 'collection', ['c'=>$coll['slug']]); ?>
    <?php else: ?><p class="empty">Nothing in stock here right now — see all <a href="<?= url('catalog', ['cat'=>'singles']) ?>">single cards</a>.</p><?php endif; ?>
    <?php guide_links(PAGE_GUIDES['coll:'.$coll['slug']] ?? PAGE_GUIDES['coll'], 'Helpful guides'); ?>
  </div></section>

<?php elseif($page==='guides'): ?>
  <section class="top"><div class="wrap">
    <div class="sechead"><div><h1><?= h($h1) ?></h1>
      <p>Clear, practical answers on Pokémon cards: values, rarity symbols, card sizes and sleeves, how to catch a fake, and buying in Japanese.</p></div></div>
    <?php guide_cards($GUIDES); ?>
  </div></section>

<?php elseif($page==='cardlist' && isset(POKE_LISTS[$clk])): $pl = POKE_LISTS[$clk]; $pr = poke_list_rows($clk); $ps = poke_list_stats($pr); $px = cl_poke_copy($pl, $ps); $pls = poke_list_sealed($clk);
  $pset_ = set_of($pl['set']); ?>
  <section class="top cl"><div class="wrap">
    <header class="clhead">
      <p class="cleye"><span>Pokémon TCG</span><span><?= h($pl['name']) ?></span><span><?= h($pl['tag']) ?></span></p>
      <h1><?= h($h1) ?></h1>
      <p class="lede"><?= h($px['lede']) ?></p>
      <dl class="clfacts">
        <div><dt>Main set</dt><dd><?= (int)$ps['g']['main'] ?></dd></div>
        <div><dt>Secret rares</dt><dd><?= (int)$ps['g']['secret'] ?></dd></div>
        <div><dt>Classic Collection</dt><dd><?= (int)$ps['g']['classic'] ?></dd></div>
        <div><dt>Pikachu cards</dt><dd><?= count($ps['pika']) ?></dd></div>
        <div><dt>Singles from</dt><dd><?= money((float)$ps['min']) ?></dd></div>
      </dl>
      <div class="clacts"><?php if($pls): ?><a class="btn" href="#cl-buy"><?= h($px['cta']) ?></a><?php endif; ?><a class="btn g" href="#cl-list">Go to the card list</a></div>
    </header>

    <div class="cltools" id="cl-list">
      <div class="clsearch"><label for="clq">Search the <?= h($pl['name']) ?> card list</label>
        <input id="clq" type="search" autocomplete="off" spellcheck="false" placeholder="Try Pikachu, Mew ex or 152"></div>
      <div class="clsel">
        <label>Type <select id="clcol"><option value="">All types</option><?php foreach(['Grass','Fire','Water','Lightning','Psychic','Fighting','Darkness','Metal','Dragon','Colorless'] as $x) if(isset($ps['types'][$x])): ?><option value="<?= strtolower($x) ?>"><?= $x ?></option><?php endif; ?></select></label>
        <label>Part of set <select id="cltype"><option value="">Whole set</option><?php foreach(PK_GROUPS as $gk=>$gl) if($ps['g'][$gk]): ?><option value="<?= $gk ?>"><?= h($gl) ?></option><?php endif; ?></select></label>
        <label>Sort <select id="clsort"><option value="">Card number</option><option value="hi">Price, high to low</option><option value="lo">Price, low to high</option></select></label>
        <label class="clchk"><input type="checkbox" id="clalt"> In stock only</label>
      </div>
      <div class="clchips" role="group" aria-label="Filter by rarity">
        <button type="button" aria-pressed="true" data-r="">All <span><?= (int)$ps['n'] ?></span></button>
        <?php foreach(PK_RARITY as $rl=>$rk) if(!empty($ps['r'][$rl])): ?><button type="button" aria-pressed="false" data-r="<?= $rk ?>"><b class="rb r-<?= $rk ?>"><?= $rk ?></b> <?= h($rl) ?> <span><?= (int)$ps['r'][$rl] ?></span></button><?php endif; ?>
      </div>
      <p class="clcount" id="clcount" aria-live="polite">Showing all <?= (int)$ps['n'] ?> cards</p>
    </div>
    <div class="clwrap" id="clwrap">
      <table class="cltable pk" id="cltable">
        <caption class="clvh">Every card in the Pokémon <?= h($pl['name']) ?> set, with number, rarity, type and price</caption>
        <thead><tr><th scope="col">No.</th><th scope="col">Card</th><th scope="col">Rarity</th><th scope="col">Type</th><th scope="col">Price</th><th scope="col"><span class="clvh">Add to cart</span></th></tr></thead>
        <tbody>
        <?php foreach($pr as $i_=>$r): $p = $r['p']; $rk = PK_RARITY[$r['rar']] ?? ''; $ok_ = can_order($p); ?>
          <tr data-n="<?= $i_ ?>" data-p="<?= h(number_format($r['price'], 2, '.', '')) ?>" data-r="<?= $rk ?>" data-c="<?= h(strtolower($r['type'])) ?>" data-t="<?= $r['grp'] ?>" data-a="<?= $ok_ ? 1 : 0 ?>" data-s="<?= h(cl_norm($r['no'].' '.ltrim(explode('/', $r['no'])[0], '0').' '.$r['name'].' '.$r['rar'].' '.$r['type'].' '.PK_GROUPS[$r['grp']])) ?>">
            <td class="cno"><?= h($r['no']) ?></td>
            <th scope="row" class="cnm"><a href="<?= h(url('product', ['id'=>$p['id']])) ?>"><?= h($r['name']) ?></a><?php if($r['grp'] === 'secret'): ?> <span class="pa">Secret</span><?php endif; ?></th>
            <td class="crr"><?php if($rk !== ''): ?><span class="rb r-<?= $rk ?>" title="<?= h($r['rar']) ?>"><?= $rk ?></span><?php endif; ?></td>
            <td class="ccl"><?php if($r['type'] !== ''): ?><i class="cdot e-<?= h(strtolower($r['type'])) ?>" aria-hidden="true"></i><?= h($r['type']) ?><?php endif; ?></td>
            <td class="cpx"><?= money($r['price']) ?></td>
            <td class="cbuy"><?php if($ok_): ?><form method="post" action="index.php"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><input type="hidden" name="qty" value="<?= (int)$p['moq'] ?>"><input type="hidden" name="from" value="<?= h(here_path()) ?>"><button class="btn" type="submit" aria-label="Add <?= h($r['name'].' '.$r['no']) ?> to cart">Add</button></form><?php else: ?><span class="clso">Sold out</span><?php endif; ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="clempty" id="clempty" hidden><p>No cards match those filters. Try fewer words, or another rarity or type.</p><button type="button" class="btn g" id="clreset">Clear all filters</button></div>

    <div class="clmore">
      <section class="prose">
        <h2><?= h($px['h_top']) ?></h2>
        <p><?= h($px['top']) ?></p>
        <ol class="cltop"><?php foreach($ps['top'] as $r): ?><li><a href="<?= h(url('product', ['id'=>$r['p']['id']])) ?>"><?= h($r['name']) ?></a> <span class="cno"><?= h($r['no']) ?></span> <span class="rb r-<?= PK_RARITY[$r['rar']] ?? 'C' ?>"><?= h(PK_RARITY[$r['rar']] ?? $r['rar']) ?></span> <b><?= money($r['price']) ?></b></li><?php endforeach; ?></ol>
        <?php if(count($ps['pika']) >= 10): ?><h2>The <?= count($ps['pika']) ?> Pikachu cards</h2><p><?= h($px['pika']) ?></p><?php endif; ?>
        <?php if($ps['classic']): ?><h2>The Classic Collection</h2><p><?= h($px['classic']) ?></p><?php endif; ?>
        <h2><?= h($pl['name']) ?> rarity breakdown</h2>
        <table class="clrar"><thead><tr><th scope="col">Rarity</th><th scope="col">Cards</th></tr></thead><tbody>
          <?php foreach(PK_RARITY as $rl=>$rk) if(!empty($ps['r'][$rl])): ?><tr><th scope="row"><span class="rb r-<?= $rk ?>"><?= $rk ?></span> <?= h($rl) ?></th><td><?= (int)$ps['r'][$rl] ?></td></tr><?php endif; ?>
          <tr class="tot"><th scope="row">Total</th><td><?= (int)$ps['n'] ?></td></tr>
        </tbody></table>
        <p class="clnote"><?= h($px['note']) ?></p>
      </section>
    </div>

    <?php if($pls): ?>
    <section class="clbuy" id="cl-buy">
      <div class="sechead"><div><h2><?= h($px['h_buy']) ?></h2><p><?= h($px['buy']) ?></p></div><?php if($pset_): ?><a class="count" href="<?= h(url('set', ['s'=>$pset_['slug']])) ?>">Everything from <?= h($pl['name']) ?> →</a><?php endif; ?></div>
      <div class="grid"><?php foreach($pls as $p) include_card($p); ?></div>
    </section>
    <?php endif; ?>

    <section class="clfaq">
      <h2><?= h($pl['name']) ?> card list questions</h2>
      <?php foreach($px['faq'] as [$fq, $fa]): ?><details><summary><?= h($fq) ?></summary><p><?= h($fa) ?></p></details><?php endforeach; ?>
    </section>

    <nav class="clother" aria-label="Other card lists"><h2>More card lists</h2><div class="cltiles sm">
      <?php foreach(array_reverse(card_lists(), true) as $ok=>$oc): ?><a class="cltile" href="<?= h(url('cardlist', ['cl'=>$ok])) ?>"><span class="code">One Piece <?= h($oc['code']) ?></span><b><?= h($oc['name']) ?></b><span class="go">Card list →</span></a><?php endforeach; ?>
      <a class="cltile all" href="<?= h(url('cardlists')) ?>"><span class="code">All</span><b>Every card list</b><span class="go">See all →</span></a>
    </div></nav>
    <p class="clsrc"><?= h($px['src']) ?></p>
  </div></section>
  <?php cl_js(); ?>
  <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $px['faq'])], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>

<?php elseif($page==='cardlist'): $cl = card_lists()[$clk]; $cs = card_list_stats($cl); $cx = cl_copy($clk, $cl, $cs); $clp = cl_products($cl);
  $cl_rel = date('j F Y', strtotime($cl['release'])); ?>
  <section class="top cl"><div class="wrap">
    <header class="clhead">
      <p class="cleye"><span>One Piece Card Game</span><span><?= h($cl['code']) ?></span><span lang="ja"><?= h($cl['name_ja']) ?></span></p>
      <h1><?= h($h1) ?></h1>
      <p class="lede"><?= h($cx['lede']) ?></p>
      <dl class="clfacts">
        <div><dt>English release</dt><dd><?= h($cl_rel) ?></dd></div>
        <div><dt>Cards</dt><dd><?= (int)$cs['base'] ?></dd></div>
        <div><dt>Parallels &amp; specials</dt><dd><?= (int)$cs['alt'] ?></dd></div>
        <div><dt>Leaders</dt><dd><?= count($cs['leaders']) ?></dd></div>
        <div><dt>Secret Rares</dt><dd><?= count($cs['sec']) ?></dd></div>
      </dl>
      <div class="clacts"><?php if($clp): ?><a class="btn" href="#cl-buy"><?= h($cx['cta']) ?></a><?php endif; ?><a class="btn g" href="#cl-list">Go to the card list</a></div>
    </header>

    <div class="cltools" id="cl-list">
      <div class="clsearch"><label for="clq">Search the <?= h($cl['code']) ?> card list</label>
        <input id="clq" type="search" autocomplete="off" spellcheck="false" placeholder="Try <?php $ex_ = preg_split('/[\s.]+/', $cs['sec'][0] ?? 'Luffy'); echo h(end($ex_)); ?> or <?= h(str_replace('-', '', $cl['code'])) ?>-001"></div>
      <div class="clsel">
        <label>Colour <select id="clcol"><option value="">All colours</option><?php foreach(['Red','Green','Blue','Purple','Black','Yellow'] as $x) if(isset($cs['colors'][$x])): ?><option value="<?= strtolower($x) ?>"><?= $x ?></option><?php endif; ?></select></label>
        <label>Card type <select id="cltype"><option value="">All types</option><?php foreach(['Leader','Character','Event','Stage'] as $x) if(isset($cs['types'][$x])): ?><option value="<?= strtolower($x) ?>"><?= $x ?></option><?php endif; ?></select></label>
        <label class="clchk"><input type="checkbox" id="clalt"> Parallels only</label>
      </div>
      <div class="clchips" role="group" aria-label="Filter by rarity">
        <button type="button" aria-pressed="true" data-r="">All <span><?= count($cl['cards']) ?></span></button>
        <?php foreach(CL_RARITY as $rk=>$rl) if(!empty($cs['all'][$rk])): ?><button type="button" aria-pressed="false" data-r="<?= $rk ?>"><b class="rb r-<?= $rk ?>"><?= $rk ?></b> <?= h($rl) ?> <span><?= (int)$cs['all'][$rk] ?></span></button><?php endif; ?>
      </div>
      <p class="clcount" id="clcount" aria-live="polite">Showing all <?= count($cl['cards']) ?> cards</p>
    </div>
    <div class="clwrap" id="clwrap">
      <table class="cltable" id="cltable">
        <caption class="clvh">Every card in <?= h($cl['code'].' '.$cl['name']) ?>, with rarity, colour, cost, power, counter, attribute and traits</caption>
        <thead><tr><th scope="col">No.</th><th scope="col">Card</th><th scope="col">Rarity</th><th scope="col">Colour</th><th scope="col">Type</th><th scope="col"><abbr title="Cost, or life for a Leader">Cost</abbr></th><th scope="col">Power</th><th scope="col">Counter</th><th scope="col">Attribute</th><th scope="col">Traits</th></tr></thead>
        <tbody>
        <?php foreach($cl['cards'] as [$no, $alt, $rar, $type, $nm, $ja, $col, $cost, $pow, $ctr, $att, $tr]):
          $cols_ = strtolower(str_replace('/', ' ', $col)); ?>
          <tr data-r="<?= $rar ?>" data-c="<?= h($cols_) ?>" data-t="<?= strtolower($type) ?>" data-a="<?= $alt ? 1 : 0 ?>" data-s="<?= h(cl_norm($no.' '.$nm.' '.$ja.' '.$tr.' '.$type.' '.(CL_RARITY[$rar] ?? $rar).' '.$col.($alt ? ' parallel alt art' : ''))) ?>">
            <td class="cno"><?= h($no) ?></td>
            <th scope="row" class="cnm"><?= h($nm) ?><?php if($alt): ?> <span class="pa">Parallel</span><?php endif; ?><?php if($ja !== ''): ?><span class="ja" lang="ja"><?= h($ja) ?></span><?php endif; ?></th>
            <td class="crr"><span class="rb r-<?= $rar ?>" title="<?= h(CL_RARITY[$rar] ?? $rar) ?>"><?= h($rar) ?></span></td>
            <td class="ccl"><?php foreach(explode('/', $col) as $x) if($x !== ''): ?><i class="cdot c-<?= strtolower($x) ?>" aria-hidden="true"></i><?php endif; ?><?= h(str_replace('/', ' / ', $col)) ?></td>
            <td class="cty" data-l="Type"><?= h($type) ?></td>
            <td class="cnum" data-l="<?= $type === 'Leader' ? 'Life' : 'Cost' ?>"><?= h($cost) ?></td>
            <td class="cnum" data-l="Power"><?= h($pow) ?></td>
            <td class="cnum" data-l="Counter"><?= h($ctr) ?></td>
            <td class="cat" data-l="Attribute"><?= h($att) ?></td>
            <td class="ctr" data-l="Traits"><?= h(str_replace('/', ' · ', $tr)) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div class="clempty" id="clempty" hidden><p>No cards match those filters. Try fewer words, or another rarity or colour.</p><button type="button" class="btn g" id="clreset">Clear all filters</button></div>

    <div class="clmore">
      <section class="prose">
        <h2><?= h($cx['h_chase']) ?></h2>
        <p><?= h($cx['chase']) ?></p>
        <?php if($cs['eb']): ?><p><?= h($cx['eb']) ?></p><?php endif; ?>
        <h2>Leaders in <?= h($cl['code']) ?></h2>
        <p><?= h($cx['leaders']) ?></p>
        <ul class="clleaders"><?php foreach($cs['leaders'] as [$no, $nm, $col]): ?><li><span class="cno"><?= h($no) ?></span> <b><?= h($nm) ?></b> <span class="ccl"><?php foreach(explode('/', $col) as $x): ?><i class="cdot c-<?= strtolower($x) ?>" aria-hidden="true"></i><?php endforeach; ?><?= h(str_replace('/', ' / ', $col)) ?></span></li><?php endforeach; ?></ul>
        <h2><?= h($cl['code']) ?> rarity breakdown</h2>
        <table class="clrar"><thead><tr><th scope="col">Rarity</th><th scope="col">Cards</th><th scope="col">Incl. parallels</th></tr></thead><tbody>
          <?php foreach(CL_RARITY as $rk=>$rl) if(!empty($cs['all'][$rk])): ?><tr><th scope="row"><span class="rb r-<?= $rk ?>"><?= $rk ?></span> <?= h($rl) ?></th><td><?= (int)($cs['r'][$rk] ?? 0) ?></td><td><?= (int)$cs['all'][$rk] ?></td></tr><?php endif; ?>
          <tr class="tot"><th scope="row">Total</th><td><?= (int)$cs['base'] ?></td><td><?= count($cl['cards']) ?></td></tr>
        </tbody></table>
        <p class="clnote"><?= h($cx['rar_note']) ?></p>
      </section>
    </div>

    <?php if($clp): ?>
    <section class="clbuy" id="cl-buy">
      <div class="sechead"><div><h2><?= h($cx['h_buy']) ?></h2><p><?= h($cx['buy']) ?></p></div></div>
      <div class="grid"><?php foreach($clp as $p) include_card($p); ?></div>
    </section>
    <?php endif; ?>

    <section class="clfaq">
      <h2><?= h($cl['code']) ?> card list questions</h2>
      <?php foreach($cx['faq'] as [$fq, $fa]): ?><details><summary><?= h($fq) ?></summary><p><?= h($fa) ?></p></details><?php endforeach; ?>
    </section>

    <nav class="clother" aria-label="Other card lists"><h2>More One Piece card lists</h2><div class="cltiles sm">
      <?php foreach(array_reverse(card_lists(), true) as $ok=>$oc) if($ok !== $clk): ?><a class="cltile" href="<?= h(url('cardlist', ['cl'=>$ok])) ?>"><span class="code"><?= h($oc['code']) ?></span><b><?= h($oc['name']) ?></b><span class="go">Card list →</span></a><?php endif; ?>
      <a class="cltile all" href="<?= h(url('cardlists')) ?>"><span class="code">All</span><b>Every card list</b><span class="go">See all →</span></a>
    </div></nav>
    <p class="clsrc">Card names, numbers and stats come from the official ONE PIECE CARD GAME card list (English and Japanese). Card effect text is not reproduced. ONE PIECE CARD GAME is a trademark of its owners; <?= h($CONFIG['brand']) ?> is an independent shop.</p>
  </div></section>
  <?php cl_js(); ?>
  <script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $cx['faq'])], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>

<?php elseif($page==='cardlists'): ?>
  <section class="top cl"><div class="wrap">
    <header class="clhead">
      <p class="cleye"><span>Pokémon</span><span>One Piece</span><span>カードリスト</span></p>
      <h1><?= h($h1) ?></h1>
      <p class="lede"><?= h(cl_index_lede()) ?></p>
    </header>
    <h2 class="clgh">Pokémon TCG</h2>
    <div class="cltiles"><?php foreach(POKE_LISTS as $pk_=>$pl_): $ps_ = poke_list_stats(poke_list_rows($pk_)); if($ps_['n'] < 20) continue; ?>
      <a class="cltile" href="<?= h(url('cardlist', ['cl'=>$pk_])) ?>">
        <span class="code">Pokémon TCG · English</span>
        <b><?= h($pl_['name']) ?></b><span class="ja"><?= h($pl_['tag']) ?></span>
        <span class="meta"><?= (int)$ps_['n'] ?> cards · <?= (int)$ps_['g']['secret'] ?> secret rares · <?= count($ps_['pika']) ?> Pikachu · singles from <?= money((float)$ps_['min']) ?></span>
        <span class="go">See the <?= h($pl_['name']) ?> card list →</span>
      </a>
    <?php endforeach; ?></div>
    <h2 class="clgh">One Piece Card Game</h2>
    <div class="cltiles">
      <?php foreach(array_reverse(card_lists(), true) as $ok=>$oc): $os = card_list_stats($oc); ?>
      <a class="cltile" href="<?= h(url('cardlist', ['cl'=>$ok])) ?>">
        <span class="code"><?= h($oc['code']) ?><?= $oc['en_code'] !== $oc['code'] ? ' · English '.h($oc['en_code']) : '' ?></span>
        <b><?= h($oc['name']) ?></b><span class="ja" lang="ja"><?= h($oc['name_ja']) ?></span>
        <span class="meta"><?= (int)$os['base'] ?> cards · <?= (int)$os['alt'] ?> parallels · <?= count($os['leaders']) ?> Leaders · English release <?= h(date('j M Y', strtotime($oc['release']))) ?></span>
        <span class="go">See the <?= h($oc['code']) ?> card list →</span>
      </a>
      <?php endforeach; ?>
    </div>
    <div class="clacts" style="margin-top:28px"><a class="btn" href="<?= h(url('catalog', ['type'=>'booster-boxes'])) ?>">Shop booster boxes</a><a class="btn g" href="<?= h(url('catalog', ['cat'=>'onepiece'])) ?>">One Piece products</a></div>
  </div></section>

<?php elseif($page==='guide'): ?>
  <section class="top"><div class="wrap">
    <article class="article">
      <h1><?= h($h1) ?></h1>
      <p class="meta">By the <?= h($CONFIG['brand']) ?> team<?php if(!empty($guide['updated'])): ?> · Updated <time datetime="<?= h($guide['updated']) ?>"><?= h(date('j F Y', strtotime($guide['updated']))) ?></time><?php endif; ?><?php if(info_page('editorial-policy')): ?> · <a href="<?= h(url('page', ['pg'=>'editorial-policy'])) ?>">How we write our guides</a><?php endif; ?></p>
      <?php preg_match_all('/^##\s+(.+)$/m', str_replace("\r", '', $guide['body'] ?? ''), $heads);
      if(count($heads[1]) >= 3): ?>
      <nav class="toc" aria-label="In this guide"><b>In this guide</b><ol>
        <?php foreach($heads[1] as $hd): $plainhd = preg_replace('/\[([^\]]+)\]\([^)]*\)|\*\*/', '$1', $hd); ?>
          <li><a href="<?= h(url('guide', ['g'=>$guide['slug']])) ?>#<?= h(slugify($hd)) ?>"><?= h($plainhd) ?></a></li>
        <?php endforeach; ?>
      </ol></nav>
      <?php endif; ?>
      <div class="prose"><?php guide_body($guide['body'] ?? ''); ?></div>
      <div class="notice" style="margin-top:28px"><?= rich_inline(GUIDE_SHOP[GUIDE_GROUP[$guide['slug']] ?? 'buy']) ?></div>
    </article>
    <?php $more = guides_related($guide['slug']);
    if($more): ?><h2 class="sub2">Related guides</h2><?php guide_cards($more); endif; ?>
  </div></section>
  <?php $qa = policy_questions($guide['body'] ?? '');
  if($qa): ?><script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $qa)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script><?php endif; ?>

<?php elseif($page==='page'): ?>
  <section class="top"><div class="wrap">
    <article class="article">
      <h1><?= h($h1) ?></h1>
      <div class="prose" style="margin-top:18px"><?= rich($info['body'] ?? '') ?></div>
    </article>
    <?php if(($info['slug'] ?? '') === 'wholesale') guide_links(PAGE_GUIDES['shop'], 'Guides for buyers'); ?>
    <?php if(in_array($info['slug'] ?? '', ['about', 'terms', 'privacy-policy', 'delivery-guarantee', 'authenticity'], true)): ?><div class="article"><?php company_block(); ?></div><?php endif; ?>
  </div></section>
  <?php $qa = policy_questions($info['body'] ?? '');
  if($qa): ?><script type="application/ld+json"><?= json_encode(['@context'=>'https://schema.org','@type'=>'FAQPage','mainEntity'=>array_map(fn($x)=>
    ['@type'=>'Question','name'=>$x[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$x[1]]], $qa)], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script><?php endif; ?>

<?php elseif($page==='legal' || $page==='legal_ja'): legal_notice($page==='legal_ja'); ?>

<?php elseif($page==='notfound'): ?>
  <section class="top"><div class="wrap" style="max-width:720px">
    <h1><?= h($h1) ?></h1>
    <p class="lede">That page doesn't exist — it may have moved. Try the <a href="<?= url('catalog') ?>">shop</a>, browse <a href="<?= url('sets') ?>">Pokémon card sets</a>, or search above.</p>
  </div></section>

<?php endif; ?>
</main>

<footer class="site vfoot"><div class="wrap">
  <div class="fwm" aria-hidden="true"><span>POKARUMI</span><i>ポカルミ · 日本の蔵から</i></div>
  <div class="fnews">
    <div><b>Restocks and preorders, first</b><span>A short email when new Japanese sets land or preorders open. For shops and collectors.</span></div>
    <a class="btn gold" href="<?= url('b2b') ?>">Join the list</a>
  </div>
  <div class="fg">
    <div>
      <div class="brand"><?= brand_svg('logo-mark', 'logo', 'lg-f') ?: '<span class="logo" aria-hidden="true">'.h(brand_mark()).'</span>' ?>
        <span class="wm"><?= brand_svg('wordmark', 'word') ?: '<span class="mk">'.h($CONFIG['brand']).'</span>' ?><span class="kj"><?= h($CONFIG['kanji']) ?> · Japan wholesale</span></span></div>
      <p class="bl"><?= h($CONFIG['footer_blurb']) ?></p>
    </div>
    <nav aria-label="Shop"><h4>Shop</h4><ul>
      <li><a href="<?= url('catalog', ['lang'=>'english']) ?>">Pokémon English</a></li>
      <li><a href="<?= url('catalog', ['lang'=>'japanese']) ?>">Pokémon Japanese</a></li>
      <?php if(isset($CATEGORIES['onepiece'])): ?><li><a href="<?= url('catalog', ['cat'=>'onepiece']) ?>">One Piece Card Game</a></li><?php endif; ?>
      <?php foreach(['booster-boxes', 'etb', 'pc-etb', 'upc', 'collections', 'tins', 'singles', 'accessories'] as $t_) if($r_ = nav_type($t_)): ?>
        <li><a href="<?= h($r_[1]) ?>"><?= h($r_[0]) ?></a></li>
      <?php endif; ?>
      <li><a href="<?= url('catalog', ['avail'=>'preorder']) ?>">Preorders</a></li>
    </ul></nav>
    <nav aria-label="Wholesale"><h4>Wholesale</h4><ul>
      <li><a href="<?= url('how') ?>">How it works</a></li>
      <li><a href="<?= url('cases') ?>">Sealed cases</a></li>
      <li><a href="<?= url('sets') ?>">Browse by set</a></li>
      <li><a href="<?= url('b2b') ?>">Join the B2B list</a></li>
      <li><a href="<?= url('quote') ?>">Request a quote</a></li>
      <li><a href="<?= url('track') ?>">Track an order</a></li>
      <li><a href="<?= url('moq') ?>">Minimum order quantities</a></li>
    </ul></nav>
    <nav aria-label="Support"><h4>Support</h4><ul>
      <li><a href="<?= url('shipping') ?>">Shipping &amp; customs</a></li>
      <li><a href="<?= url('payment') ?>">Payment methods</a></li>
      <li><a href="<?= url('returns') ?>">Returns</a></li>
      <li><a href="<?= url('contact') ?>">Contact</a></li>
      <li><a href="<?= url('faq') ?>">FAQ</a></li>
      <?php if($GUIDES): ?><li><a href="<?= url('guides') ?>">Buyer guides</a></li><?php endif; ?>
    </ul></nav>
    <nav aria-label="Company"><h4>Company</h4><ul>
      <?php if($REVIEWS): ?><li><a href="<?= url('reviews') ?>">Customer reviews</a></li><?php endif; ?>
      <?php foreach(['about'=>'About '.$CONFIG['brand'], 'terms'=>'Terms of service', 'privacy-policy'=>'Privacy policy'] as $pg_=>$lb_):
        if(info_page($pg_)): ?><li><a href="<?= h(url('page', ['pg'=>$pg_])) ?>"><?= h($lb_) ?></a></li><?php endif; endforeach; ?>
      <?php foreach($INFO_PAGES as $ip): if(in_array($ip['slug'] ?? '', ['about','wholesale','terms','privacy-policy'], true)) continue; ?><li><a href="<?= h(url('page', ['pg'=>$ip['slug']])) ?>"><?= h(fill($ip['title'])) ?></a></li><?php endforeach; ?>
      <li><a href="<?= h(url('legal')) ?>">Legal notice</a></li>
      <li><a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a></li>
    </ul></nav>
  </div>
  <?php /* popular searches: internal links to the sets, collections and guides people look for */
  $pop_ = [];
  foreach($SERIES as $k=>$sr) if(series_sets($k)) $pop_[] = [$sr['name'].' sets', url('series', ['s'=>$sr['slug']])];
  foreach($COLLECTIONS as $c) if(collection_products($c)) $pop_[] = [$c['title'], url('collection', ['c'=>$c['slug']])];
  foreach(['where-to-buy-pokemon-cards', 'pokemon-card-price-checker', 'most-expensive-pokemon-cards', 'pokemon-card-database'] as $gs_)
    if($g_ = guide_by_slug($gs_)) $pop_[] = [guide_anchor($g_), url('guide', ['g'=>$gs_])];
  if($pop_): ?><nav class="popular" aria-label="Popular"><b>Popular:</b> <?php foreach($pop_ as $i_=>[$t_, $u_]) echo ($i_ ? ' · ' : '').'<a href="'.h($u_).'">'.h($t_).'</a>'; ?></nav><?php endif; ?>
  <div class="legal">
    <div>Orders are sent from Japan; any import duty and tax is paid by the buyer.</div>
    <div><?= h($CONFIG['legal_name']) ?> independently resells genuine product and has no affiliation with, endorsement from or licence from The Pokémon Company, Nintendo, Creatures Inc., GAME FREAK Inc., Bandai or the owners of One Piece. Product names and trademarks belong to their respective owners.</div>
    <?php if(trim($CONFIG['corp_number'] ?? '') !== ''): ?><div><?= h($CONFIG['brand']) ?> is a trading name of <?= h($CONFIG['legal_name']) ?>, registered in Japan. Corporate number <?= h($CONFIG['corp_number']) ?> ·
      <a href="<?= h(url('legal')) ?>">Legal notice</a> · <a href="<?= h(url('legal_ja')) ?>" lang="ja" hreflang="ja">特定商取引法に基づく表記</a></div><?php endif; ?>
    <div>© <?= date('Y') ?> <?= h($CONFIG['legal_name']) ?>.</div>
  </div>
</div></footer>

<?php if(($chat = trim($CONFIG['chat_code'] ?? '')) !== ''): ?>
<template id="chatCode"><?= $chat ?></template>
<?php if($who = ($pay ?: ($_SESSION['last_order'] ?? null))): /* lets the chat show which customer you're talking to */ ?>
<script>window.Tawk_API = window.Tawk_API || {}; Tawk_API.visitor = <?= json_encode(['name'=>$who['name'], 'email'=>$who['email']], JSON_HEX_TAG|JSON_HEX_AMP) ?>;</script>
<?php endif; endif; ?>
<script>
/* menu panel (phones and tablets): a modal dialog, so focus stays inside and Esc closes it */
(function(){
  const d = document.getElementById('mnav'), b = document.querySelector('.menubtn');
  if(!d || !b) return;
  const open = () => { if(d.showModal) d.showModal(); else d.setAttribute('open', ''); b.setAttribute('aria-expanded', 'true'); if(window.lenis) window.lenis.stop(); };
  const shut = () => { if(d.close) d.close(); else { d.removeAttribute('open'); d.dispatchEvent(new Event('close')); } };
  b.addEventListener('click', open);
  d.addEventListener('close', () => { b.setAttribute('aria-expanded', 'false'); if(window.lenis) window.lenis.start(); });
  d.addEventListener('click', e => { if(e.target === d || e.target.closest('[data-close]')) shut(); });
  matchMedia('(min-width:1024px)').addEventListener('change', e => { if(e.matches && d.open) shut(); });
})();
/* on phones the filters start folded away (unless some are in use), so products come first */
(function(){ const fb = document.getElementById('filterbox'); if(fb && !fb.hasAttribute('data-keep') && matchMedia('(max-width:700px)').matches) fb.open = false; })();
/* product view switch: Grid / Compact / List, remembered in this browser */
(function(){
  const set = v => {
    if(v === 'grid') delete document.documentElement.dataset.view; else document.documentElement.dataset.view = v;
    document.querySelectorAll('.viewsw button').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.view === v)));
    try{ localStorage.setItem('pk_view', v); }catch(e){}
  };
  document.querySelectorAll('.viewsw button').forEach(b => b.addEventListener('click', () => set(b.dataset.view)));
  set(document.documentElement.dataset.view || 'grid');
})();
/* phones: an "Add to order" bar while the buy box is off screen */
(function(){
  const bar = document.getElementById('stickyBuy'), box = document.getElementById('buyForm');
  if(!bar || !box || !('IntersectionObserver' in window)) return;
  new IntersectionObserver(([e]) => { bar.hidden = e.isIntersecting; }).observe(box);
  const big = box.querySelector('[data-unit]'), sp = bar.querySelector('[data-sticky-price]');
  if(big && sp) new MutationObserver(() => { sp.textContent = big.textContent; }).observe(big, {childList: true, characterData: true, subtree: true});
})();
/* catalogue filters: drop empty fields so shared links stay short */
/* the filter sheet on tablets and phones */
(function(){
  const html = document.documentElement, panel = document.getElementById('facets');
  if(!panel) return;
  panel.setAttribute('data-lenis-prevent', '');
  const opener = document.querySelector('[data-facets-open]');
  const set = on => { html.classList.toggle('facets-open', on); if(opener) opener.setAttribute('aria-expanded', on ? 'true' : 'false');
    if(on){ const f = panel.querySelector('.fclose'); if(f) f.focus(); } else if(opener && document.activeElement && panel.contains(document.activeElement)) opener.focus(); };
  document.addEventListener('click', e => {
    if(e.target.closest('[data-facets-open]')){ set(true); return; }
    if(e.target.closest('[data-facets-close]') || (html.classList.contains('facets-open') && !e.target.closest('#facets'))) set(false);
  });
  document.addEventListener('keydown', e => { if(e.key === 'Escape' && html.classList.contains('facets-open')) set(false); });
})();
function fsub(f){
  [...f.elements].forEach(el => { if(el.name && el.value === '') el.disabled = true; });
  f.submit();
}
function bump(btn, delta, min){
  const input = btn.parentElement.querySelector('input');
  input.value = Math.max(min, (parseInt(input.value,10) || min) + delta);
  input.dispatchEvent(new Event('input', {bubbles: true}));
}
/* live bulk pricing on product cards and pages: unit price, line total and the next tier for the quantity typed */
window.CUR = <?= json_encode(['rate'=>$CURRENCIES[cur_code()]['rate'], 'sym'=>$CURRENCIES[cur_code()]['sym'], 'dec'=>$CURRENCIES[cur_code()]['dec']], JSON_HEX_TAG|JSON_HEX_AMP) ?>;
function cur(usd){ return CUR.sym + (usd * CUR.rate).toLocaleString('en-US', {minimumFractionDigits: CUR.dec, maximumFractionDigits: CUR.dec}); }
document.querySelectorAll('form[data-tiers]').forEach(f => {
  const tiers = JSON.parse(f.dataset.tiers || '[]'), input = f.querySelector('.step input'), live = f.querySelector('.live'), big = f.querySelector('[data-unit]');
  if(!input || !tiers.length) return;
  const step = parseInt(input.step, 10) || 1, min = tiers[0][0];
  const upd = () => {
    let q = parseInt(input.value, 10) || min;
    q = Math.max(min, Math.round(q / step) * step);
    let unit = tiers[0][1], at = 0;
    tiers.forEach((t, i) => { if(q >= t[0]){ unit = t[1]; at = i; } });
    const nx = tiers.find(t => t[0] > q);
    if(big) big.textContent = cur(unit);
    const per = f.querySelector('[data-per]'); if(per && f.dataset.pack) per.textContent = cur(unit / +f.dataset.pack);
    f.querySelectorAll('.ladder .row').forEach((r, i) => r.classList.toggle('on', i === at));
    if(live) live.innerHTML = q + ' × ' + cur(unit) + ' = <b>' + cur(unit * q) + '</b>'
      + (nx ? '<span> · ' + (nx[0] - q) + ' more drops it to ' + cur(nx[1]) + ' each</span>' : (tiers.length > 1 ? '<span class="ok"> · best bulk price</span>' : ''));
  };
  input.addEventListener('input', upd); upd();
});
function fmt(usd){
  return CO.sym + (usd * CO.rate).toLocaleString('en-US', {minimumFractionDigits: CO.dec, maximumFractionDigits: CO.dec});
}
function fmtShip(usd){ return usd > 0 ? fmt(usd) : 'Free'; }
/* shipping, delivery days, import charges, total and the minimum-order check follow the country and
   delivery choice; the server works all of it out again when the order is placed */
function esc(t){ return String(t).replace(/[&<>"]/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'})[ch]); }
function updateTotals(country){
  if(!window.CO) return;
  const rates = CO.ship[country], warn = document.getElementById('minWarn'), btn = document.getElementById('placeBtn');
  const cost = document.getElementById('shipCost'), pre = document.getElementById('dutyPre'), col = document.getElementById('dutyCol'), box = document.getElementById('dutyBox');
  const picked = (document.querySelector('input[name=ship_method]:checked') || {}).value || 'standard';
  const cSel = document.getElementById('country'), cName = cSel && cSel.selectedIndex > 0 ? cSel.options[cSel.selectedIndex].text : '';
  document.querySelectorAll('[data-ship-price]').forEach(el => { el.textContent = rates ? fmtShip(rates[el.dataset.shipPrice]) : ''; });
  document.querySelectorAll('[data-ship-days]').forEach(el => { const m = el.dataset.shipDays; el.textContent = (CO.days[country] || {})[m] || CO.mdays[m]; });
  document.getElementById('shipLabel').textContent = 'Shipping · ' + (CO.labels[picked] || '');
  const d = CO.duty[country], e = d ? d.m[picked] : null;
  /* the import box under the delivery options */
  let h = '<div class="dh"><b>Import duty &amp; VAT' + (cName ? ' · ' + esc(cName) : '') + '</b>'
        + '<a href="' + esc(d && d.u ? d.u : CO.customs) + '" target="_blank">' + (d && d.u ? 'How it works for ' + esc(cName) : 'Rates by country') + ' →</a></div>';
  if(rates === undefined) h += '<p>Pick your country to see an estimate of any charges due on delivery.</p>';
  else if(!e || !e.k) h += '<p>' + esc(d ? (e && e.note ? e.note + ' ' : '') + d.s : 'Import duty, taxes and clearance fees for ' + cName + ' are set by its customs and paid by you, usually to the carrier on delivery. They are not in our prices.') + '</p>';
  else if(e.p.length) h += '<div class="drows">' + e.p.map(l => '<div><span>' + esc(l[0]) + '</span><span>' + fmt(l[1]) + '</span></div>').join('') + '</div>'
        + '<p class="ok">Added to your order total. ' + esc(e.note) + '</p>';
  else if(e.n || !e.l.length) h += '<p class="ok">Nothing to pay at the border for this order.</p>' + (e.note && !/^No import duty or tax/.test(e.note) ? '<p>' + esc(e.note) + '</p>' : '');
  else h += '<div class="drows">' + e.l.map(l => '<div><span>' + esc(l[0]) + '</span><span>' + fmt(l[1]) + '</span></div>').join('')
        + '<div class="dt"><span>Estimated on delivery</span><span>' + fmt(e.c) + '</span></div></div>'
        + '<p>Paid to the carrier or customs when the parcel arrives, not to us.' + (e.note ? ' ' + esc(e.note) : '') + '</p>';
  if(box) box.innerHTML = h;
  /* the summary: prepaid duty is part of the total, the rest is shown under it as an estimate */
  const pp = rates !== undefined && e && e.k ? e.pp : 0;
  pre.innerHTML = pp ? e.p.map(l => '<div class="sl"><span class="mu">' + esc(l[0]) + '</span><span>' + fmt(l[1]) + '</span></div>').join('') : '';
  const coll = rates !== undefined && e && e.k && !e.p.length ? e.c : 0;
  col.hidden = !coll;
  if(coll) col.innerHTML = '<span>Import charges on delivery, estimated</span><b>≈ ' + fmt(coll) + '</b><small>Paid to the carrier, not to us · <a href="' + esc(d.u) + '" target="_blank">details</a></small>';
  if(rates === undefined){ cost.textContent = 'Select your country'; cost.classList.add('mu'); document.getElementById('grandTotal').textContent = document.getElementById('sumTot').textContent = fmt(CO.goods); warn.hidden = true; btn.disabled = false; return; }
  const ship = rates[picked];
  const total = Math.round((CO.goods + ship + pp) * 100) / 100;
  cost.textContent = fmtShip(ship); cost.classList.remove('mu');
  document.getElementById('grandTotal').textContent = document.getElementById('sumTot').textContent = fmt(total);
  const short = total < CO.min;
  warn.hidden = !short; btn.disabled = short;
  if(short) warn.textContent = 'The minimum order is ' + fmt(CO.min) + ' including shipping. Your total is ' + fmt(total) + ', so add ' + fmt(CO.min - total) + ' more to place this order.';
}
/* price checker: show rows that contain every word typed */
function pcFilter(v){
  const words = v.toLowerCase().split(/\s+/).filter(Boolean); let n = 0;
  document.querySelectorAll('#pcTable tbody tr').forEach(r => { const ok = words.every(w => r.dataset.q.includes(w)); r.hidden = !ok; if(ok) n++; });
  document.getElementById('pcCount').textContent = n + (n === 1 ? ' product' : ' products');
}
function galPick(btn, src){
  const m = document.getElementById('galMain');
  m.removeAttribute('srcset'); m.src = src;     /* drop the responsive list, or the browser keeps showing the first photo */
  btn.parentElement.querySelectorAll('button').forEach(b=>b.setAttribute('aria-current','false'));
  btn.setAttribute('aria-current','true');
}
function filterPay(country){
  let picked = null, first = null;
  document.querySelectorAll('#payList label').forEach(l=>{
    const allow = l.dataset.countries, r = l.querySelector('input');
    const ok = !country || allow === '*' || allow.split(',').includes(country);
    l.hidden = !ok;
    if(!ok){ if(r) r.checked = false; return; }
    if(r && !first) first = r;
    if(r && r.checked) picked = r;
  });
  /* one less click: keep the choice if it's still available, otherwise pick the first method */
  if(!picked && first){ first.checked = true; first.dispatchEvent(new Event('change')); }
}
const c = document.getElementById('country');
if(c && window.CO){ c.addEventListener('change', () => { filterPay(c.value); updateTotals(c.value); }); filterPay(c.value); updateTotals(c.value); }
document.querySelectorAll('input[name=ship_method]').forEach(r => r.addEventListener('change', ()=>updateTotals(c ? c.value : '')));
/* checkout: on phones the summary starts folded to one line with the total; error links jump to their field */
(function(){
  const sum = document.getElementById('coSum');
  if(sum && matchMedia('(max-width:900px)').matches) sum.open = false;
  document.querySelectorAll('[data-focus]').forEach(b => b.addEventListener('click', () => {
    const el = document.getElementById(b.dataset.focus) || document.querySelector('[name="' + b.dataset.focus + '"]:not([hidden] *)');
    if(!el) return; el.scrollIntoView({block: 'center'}); el.focus({preventScroll: true});
  }));
  /* a field marked wrong clears its message once it's changed */
  document.querySelectorAll('.fld.bad input, .fld.bad select').forEach(el => el.addEventListener('input', () => {
    el.removeAttribute('aria-invalid'); el.closest('.fld').classList.remove('bad'); const m = document.getElementById('e-' + el.id); if(m) m.remove();
  }, {once: true}));
})();
/* the button says what happens next when Bitcoin is chosen */
document.querySelectorAll('input[name=payment]').forEach(r => r.addEventListener('change', () => {
  const b = document.getElementById('placeBtn'); if(!b || !window.CO) return;
  b.textContent = CO.btc.includes(r.value) ? b.dataset.btcLabel : 'Place order';
}));
{ const r = document.querySelector('input[name=payment]:checked'); if(r) r.dispatchEvent(new Event('change')); }

/* Bitcoin order page: QR code, copy buttons, the countdown on the quoted amount, and a quiet check for the payment */
(function(){
  const box = document.getElementById('payBox'); if(!box) return;
  document.querySelectorAll('.copy').forEach(b => b.addEventListener('click', () => {
    const v = b.dataset.copy, done = () => { b.textContent = 'Copied ✓'; setTimeout(() => b.textContent = 'Copy', 1800); };
    if(navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(v).then(done, () => prompt('Copy:', v)); else prompt('Copy:', v);
  }));
  const qrEl = document.getElementById('qr');
  const draw = () => {
    if(!qrEl || !window.qrcode) return;
    const qr = qrcode(0, 'M'); qr.addData(qrEl.dataset.uri); qr.make();
    const n = qr.getModuleCount(), q = 3, w = n + q * 2; let d = '';
    for(let r = 0; r < n; r++) for(let c = 0; c < n; c++) if(qr.isDark(r, c)) d += 'M' + (c + q) + ' ' + (r + q) + 'h1v1h-1z';
    qrEl.innerHTML = '<svg viewBox="0 0 ' + w + ' ' + w + '" role="img" aria-label="QR code with our Bitcoin address and the amount" shape-rendering="crispEdges">'
      + '<rect width="' + w + '" height="' + w + '" fill="#fff"/><path d="' + d + '" fill="#000"/></svg>';
  };
  const lib = document.querySelector('script[src*="qrcode.min.js"]');
  if(qrEl && lib){ if(window.qrcode) draw(); else lib.addEventListener('load', draw); }

  const cd = document.getElementById('countdown');
  if(cd){
    const t0 = Date.now(), end = t0 + (+cd.dataset.expires - <?= time() ?>) * 1000;   /* measured from the server's clock */
    const tick = () => {
      const left = Math.max(0, Math.round((end - Date.now()) / 1000));
      cd.textContent = String(Math.floor(left / 60)).padStart(2, '0') + ':' + String(left % 60).padStart(2, '0');
      if(left > 0) setTimeout(tick, 1000);
      else if(end > t0) location.reload();          /* ran out while open: fetch the new amount */
      else cd.textContent = 'updating…';
    };
    tick();
  }

  const started = Date.now(); let fails = 0;
  const poll = () => fetch(box.dataset.status, {cache: 'no-store'}).then(r => r.json()).then(d => {
    if(d.state !== box.dataset.state || String(d.quoted) !== box.dataset.quoted){ location.reload(); return; }
    if(['confirmed','short'].includes(d.state) || d.status === 'cancelled') return;
    if(Date.now() - started < 3 * 3600e3) setTimeout(poll, d.state === 'seen' ? 30000 : 15000);
  }).catch(() => { if(++fails < 20) setTimeout(poll, 30000); });
  setTimeout(poll, 1500);
})();

/* live chat: added once the page has finished loading, so it never slows the shop down */
(function(){
  const t = document.getElementById('chatCode'); if(!t) return;
  window.Tawk_API = window.Tawk_API || {};
  Tawk_API.onLoad = function(){ document.querySelectorAll('[data-open-chat]').forEach(b => { b.hidden = false; b.onclick = () => Tawk_API.maximize(); }); };
  const go = () => [...t.content.childNodes].forEach(n => {
    if(n.nodeName !== 'SCRIPT'){ if(n.nodeType === 1) document.body.appendChild(n.cloneNode(true)); return; }
    const s = document.createElement('script');
    [...n.attributes].forEach(a => s.setAttribute(a.name, a.value));
    s.text = n.textContent; document.body.appendChild(s);
  });
  const later = () => 'requestIdleCallback' in window ? requestIdleCallback(go, {timeout: 2500}) : setTimeout(go, 1200);
  if(document.readyState === 'complete') later(); else addEventListener('load', later);
})();
</script>
<script src="assets/vendor/gsap.min.js?v=<?= @filemtime(FK_ROOT.'/assets/vendor/gsap.min.js') ?>" defer></script>
<script src="assets/vendor/ScrollTrigger.min.js?v=<?= @filemtime(FK_ROOT.'/assets/vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="assets/vendor/lenis.min.js?v=<?= @filemtime(FK_ROOT.'/assets/vendor/lenis.min.js') ?>" defer></script>
<script src="assets/motion.js?v=<?= @filemtime(FK_ROOT.'/assets/motion.js') ?>" defer></script>
</body>
</html>

<?php
/* ---------------- VIEW PARTIALS ---------------- */
function include_card($p){
  global $CATEGORIES, $CONFIG;
  $ph   = photos($p['id']);
  $base = unit_price($p, $p['moq']);
  $best = end($p['ladder']);
  $flag = $p['status']==='preorder' ? ['pre','PREORDER']
        : ($p['status']==='soldout' ? ['out','SOLD OUT']
        : ($p['status']==='new' ? ['new','NEW']
        : ($p['status']==='low' ? ['low','LOW STOCK'] : ['','IN STOCK'])));
  ?>
  <article class="card">
    <a class="art" href="<?= url('product',['id'=>$p['id']]) ?>" style="display:block">
      <span class="flag <?= $flag[0] ?>"><?= $flag[1] ?></span>
      <?php if($ph): ?>
        <?= img_tag($ph[0], $p['name'].' — '.product_lang($p).($p['cat'] === 'onepiece' ? ' One Piece Card Game' : ' Pokémon TCG')) ?>
      <?php else: ?>
        <div class="ph"><span><?= h($CONFIG['kanji']) ?></span><span><?= h($p['set'] !== '' ? preg_replace('/ \((Japanese|English)\)$/', '', $p['set']) : $CATEGORIES[$p['cat']]['label']) ?></span></div>
      <?php endif; ?>
    </a>
    <div class="in">
      <h3><a href="<?= url('product',['id'=>$p['id']]) ?>"><?= h($p['name']) ?></a></h3>
      <div class="meta"><span class="lang"><?= h(product_lang($p)) ?></span> <?= h(implode(' · ', array_filter([$p['set'], $p['card']['rarity'] ?? '', ($p['cond'] ?? 'Sealed') !== 'Sealed' ? (($p['card']['grade'] ?? '') !== '' ? ($p['card']['grader'] ?? 'PSA').' '.$p['card']['grade'] : $p['cond']) : '', $p['status']==='preorder' ? $p['release'] : '']))) ?></div>
      <div class="px"><span class="u"><?= money($base) ?></span><span class="per">each<?= $p['moq'] > 1 ? ' at '.(int)$p['moq'] : '' ?></span><?php if($p['ladder'][0][1] > $base): ?><span class="w"><?= money($p['ladder'][0][1]) ?></span><?php endif; ?></div>
      <?php if(!empty($p['pack'][0])): ?><div class="drop">= <?= money($base / $p['pack'][0]) ?> per <?= h($p['pack'][1]) ?> (<?= (int)$p['pack'][0] ?> in the case)</div><?php endif; ?>
      <?php if(count($p['ladder']) > 1 && $best[1] < $base): ?><div class="drop">Drops to <b><?= money($best[1]) ?></b> each at <?= (int)max($best[0], $p['moq']) ?>+</div><?php endif; ?>
    </div>
    <form method="post" action="index.php" data-tiers="<?= h(json_encode(array_map(fn($t)=>[$t[0], $t[1]], tiers($p)))) ?>">
      <input type="hidden" name="action" value="add">
      <input type="hidden" name="id" value="<?= h($p['id']) ?>"><input type="hidden" name="from" value="<?= h(here_path()) ?>"><button type="submit" class="hp" tabindex="-1" aria-hidden="true">Add</button>
      <?php if(can_order($p)): tier_chips($p); ?>
      <div class="buyrow"><?php stepper($p, 'qty', $p['moq'], $p['moq']); ?>
      <button class="btn" type="submit"><?= $p['status'] === 'preorder' ? 'Preorder' : 'Add to order' ?></button></div>
      <div class="live" aria-live="polite"></div>
      <?php else: ?>
      <button class="btn" type="submit" disabled>Sold out</button>
      <?php endif; ?>
    </form>
  </article>
  <?php
}

/* a light product card for the home page rows: picture, name, price, best bulk price and one Add button */
function mini_card($p){
  global $CATEGORIES, $CONFIG;
  $ph = photos($p['id']); $base = unit_price($p, $p['moq']); $best = end($p['ladder']);
  $flag = $p['status']==='preorder' ? ['pre','PREORDER'] : ($p['status']==='new' ? ['new','NEW'] : ($p['status']==='low' ? ['low','LOW STOCK'] : null)); ?>
  <article class="mcard">
    <a class="art" href="<?= url('product',['id'=>$p['id']]) ?>" tabindex="-1" aria-hidden="true">
      <?php if($flag): ?><span class="flag <?= $flag[0] ?>"><?= $flag[1] ?></span><?php endif; ?>
      <?php if($ph): ?><?= img_tag($ph[0], $p['name'].' — '.product_lang($p).($p['cat'] === 'onepiece' ? ' One Piece Card Game' : ' Pokémon TCG'), '(max-width:760px) 45vw, 200px') ?>
      <?php else: ?><div class="ph"><span><?= h($CONFIG['kanji']) ?></span><span><?= h($p['set'] !== '' ? preg_replace('/ \((Japanese|English)\)$/', '', $p['set']) : $CATEGORIES[$p['cat']]['label']) ?></span></div><?php endif; ?>
    </a>
    <div class="in">
      <div class="meta"><span class="lang"><?= h(product_lang($p)) ?></span><?= $p['status']==='preorder' && $p['release'] !== '' ? ' '.h(preg_replace('/ \(.*\)$/', '', $p['release'])) : '' ?></div>
      <h3><a href="<?= url('product',['id'=>$p['id']]) ?>"><?= h($p['name']) ?></a></h3>
      <div class="px"><b><?= money($base) ?></b><span>each<?= $p['moq'] > 1 ? ' at '.(int)$p['moq'] : '' ?></span></div>
      <?php if(count($p['ladder']) > 1 && $best[1] < $base): ?><div class="best"><?= money($best[1]) ?> at <?= (int)max($best[0], $p['moq']) ?>+</div><?php endif; ?>
    </div>
    <form method="post" action="index.php">
      <input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($p['id']) ?>">
      <input type="hidden" name="qty" value="<?= (int)$p['moq'] ?>"><input type="hidden" name="from" value="<?= h(here_path()) ?>">
      <button class="btn" type="submit"><?= $p['status']==='preorder' ? 'Preorder' : 'Add' ?><?= $p['moq'] > 1 ? ' '.(int)$p['moq'] : '' ?></button>
    </form>
  </article>
<?php }

/* quantity stepper; $min is the input floor (0 in the cart so a line can be cleared) */
/* Shipping & Returns: delivery options, rates by destination and worked examples (the {rates} line in the page text) */
/* the company behind the shop, at the end of the pages that need it (about, contact, terms, privacy,
   shipping, returns, delivery guarantee and the customs pages; the legal notice has it all in its own table) */
function company_block(){
  global $CONFIG;
  $ln = trim($CONFIG['legal_name'] ?? ''); $cn = trim($CONFIG['corp_number'] ?? ''); if($ln === '') return; ?>
  <aside class="coblock" aria-label="Company details">
    <span class="ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" d="M4 21V8l8-5 8 5v13M9 21v-6h6v6M3 21h18"/></svg></span>
    <div>
      <b>Company details</b>
      <p><?= h($CONFIG['brand']) ?> is the trading name of <?= h($ln) ?>, a company registered in Japan<?= $cn !== '' ? ', corporate number '.h($cn) : '' ?>.
        <?= trim($CONFIG['address'] ?? '') !== '' ? 'Registered office: '.h($CONFIG['address']).'.' : '' ?></p>
      <?php if($cn !== ''): ?><p>You can check these details on the <a href="https://www.houjin-bangou.nta.go.jp/henkorireki-johoto.html?selHouzinNo=<?= h(rawurlencode($cn)) ?>" target="_blank" rel="noopener">company register of Japan’s National Tax Agency</a>.
        The register is in Japanese<?= trim($CONFIG['legal_name_ja'] ?? '') !== '' ? ' and lists the company as <span lang="ja">'.h($CONFIG['legal_name_ja']).'</span>' : '' ?>.</p><?php endif; ?>
      <p>Orders ship from Japan.<?= trim($CONFIG['ship_from'] ?? '') !== '' ? ' Our Tokyo office, '.h($CONFIG['ship_from']).', is one of the places they ship from.' : '' ?>
        <a href="<?= h(url('legal')) ?>">Legal notice</a></p>
    </div>
  </aside>
<?php }

/* Legal notice (特定商取引法に基づく表記), in English ($ja false) or Japanese ($ja true). Built from Admin → Settings
   (company, addresses, email, hold and reply hours, minimum order), the enabled payment methods and the delivery
   options, so it stays in step with the shop when those change. */
function legal_notice($ja){
  global $CONFIG, $PAYMENTS, $STORE, $MIN_ORDER;
  $e = fn($s)=>h((string)$s);
  $usd = fn($v)=>'US$'.number_format((float)$v, fmod((float)$v, 1) ? 2 : 0);
  $a = fn($u, $t, $x = '')=>'<a href="'.h($u).'"'.$x.'>'.$t.'</a>';
  $cn = trim($CONFIG['corp_number'] ?? ''); $nta = 'https://www.houjin-bangou.nta.go.jp/henkorireki-johoto.html?selHouzinNo='.rawurlencode($cn);
  $ext = ' target="_blank" rel="noopener"';
  $hold = (int)$CONFIG['hold_hours']; $reply = (int)$CONFIG['reply_hours'];
  $mail = $a('mailto:'.$CONFIG['email'], $e($CONFIG['email']));
  $SM = ship_methods($STORE); $fs = free_ship_usd($STORE); $pp = customs_cfg($STORE)['us_prepay'] ?? [];
  $site = preg_replace('~^https?://~', '', rtrim($CONFIG['domain'] ?? '', '/'));
  $upd = trim($CONFIG['legal_updated'] ?? ''); $updt = $upd !== '' ? strtotime($upd) : false;
  /* payment methods as their plain names ("Bitcoin (BTC) — pay now" → "Bitcoin (BTC)") */
  $pays = array_values(array_unique(array_filter(array_map(fn($m)=>trim(preg_replace('/\s+[—–-]\s+.*$/u', '', $m['label'] ?? '')), $PAYMENTS))));
  $ln_en = trim(preg_replace('/\s*[(（].*$/u', '', $CONFIG['legal_name'])) ?: $CONFIG['legal_name'];
  $ln_ja = trim($CONFIG['legal_name_ja'] ?? '');
  $ow = trim($CONFIG['owner'] ?? ''); $ow_ja = trim($CONFIG['owner_ja'] ?? '');
  $sf = trim($CONFIG['ship_from'] ?? ''); $sf_ja = trim($CONFIG['ship_from_ja'] ?? '');
  $ad_ja = trim($CONFIG['address_ja'] ?? '') ?: $CONFIG['address'];
  $phone = trim($CONFIG['phone'] ?? '');
  /* "5–10 working days" → "5〜10営業日" */
  $jdays = fn($d)=>strtr(preg_replace(['/\s*working days?/i', '/\s*business days?/i', '/\s*days?/i'], ['営業日', '営業日', '日'], (string)$d), ['–'=>'〜', '-'=>'〜']);
  $jl = fn($l)=>['Standard'=>'スタンダード', 'Express'=>'エクスプレス'][$l] ?? $l;   /* delivery option names in Japanese */
  $other = $ja ? url('legal') : url('legal_ja');

  if(!$ja){
    $rows = [
      ['Seller', '販売業者', '<p>'.$e($CONFIG['legal_name']).', trading as '.$e($CONFIG['brand']).($CONFIG['kanji'] ? ' (<span lang="ja">'.$e($CONFIG['kanji']).'</span>)' : '').'.</p>'],
      $cn !== '' ? ['Corporate number', '法人番号', '<p>'.$e($cn).', on the '.$a($nta, 'company register of Japan’s National Tax Agency', $ext).'. The register is in Japanese'.($ln_ja !== '' ? ' and lists the company as <span lang="ja">'.$e($ln_ja).'</span>' : '').'.</p>'] : null,
      $ow !== '' ? ['Owner and person responsible for sales', '運営統括責任者', '<p>'.$e($ow).($ow_ja !== '' ? ' (<span lang="ja">'.$e($ow_ja).'</span>)' : '').'</p>'] : null,
      ['Address', '所在地', '<p><b>Registered office:</b> '.$e($CONFIG['address']).'</p>'
        .($sf !== '' ? '<p><b>Tokyo office</b>, one of the places orders ship from: '.$e($sf).'</p>' : '')
        .'<p class="nb">Nothing should be posted to these addresses unless we have agreed it first. When we accept a return, we email the address to send it to.</p>'],
      ['Telephone', '電話番号', $phone !== ''
        ? '<p>'.$e($phone).'</p><p class="nb">Email gets the quickest answer to questions about an order.</p>'
        : '<p>Disclosed by email without delay on request to '.$mail.'. Email gets the quickest answer to questions about an order.</p>'],
      ['Email', 'メールアドレス', '<p>'.$mail.'</p><p class="nb">Answered within '.$reply.' hours.</p>'],
      $site !== '' ? ['Website', 'ウェブサイト', '<p>'.$a(abs_url('home'), $e($site)).'</p>'] : null,
      ['Selling price', '販売価格', '<p>Listed on every product page. Prices are fixed in US dollars (USD); if you pick another currency, the USD price is converted at the rate displayed on the site.</p>'
        .'<p>Each product page also lists its lower bulk prices by quantity, and the cart shows the exact amount you will be invoiced.</p>'],
      ['Costs besides the price', '商品代金以外の必要料金', '<ul>'
        .'<li><b>Shipping</b>, calculated from the destination, the order weight and the delivery option, and displayed in the cart and at checkout before you order. '.$a(url('shipping'), 'Shipping rates').'.'
          .($fs > 0 ? ' '.$e($SM['standard']['label']).' shipping is free on orders with goods of '.$usd($fs).' or more.' : '').'</li>'
        .'<li><b>Payment fees</b> your bank, payment app or crypto network charges when you pay.</li>'
        .'<li><b>Import duty, import VAT or GST and clearance fees</b> in the destination country outside Japan. As the importer you pay them, normally to the carrier on arrival. Checkout estimates them for your order before you pay.'
          .(!empty($pp['on']) ? ' The exception: on orders to the United States by '.$e($SM['standard']['label']).(($SM['standard']['carrier'] ?? '') !== '' ? ' ('.$e($SM['standard']['carrier']).')' : '').' with goods of up to '.$usd($pp['limit_usd'] ?? 2500).', we prepay the US duty and add it to your order as a separate line.' : '')
          .' '.$a(url('shipping').'#customs-by-country', 'Import duty and VAT by country').'.</li>'
        .'<li><b>Return shipping</b> for a change-of-mind return we have agreed to.</li>'
        .'</ul>'],
      ['Payment methods', 'お支払い方法', ($pays ? '<p>'.$e(implode(', ', $pays)).'.</p>' : '')
        .'<p>The methods available depend on your country, and checkout lists the ones you can use. See '.$a(url('payment'), 'payment methods').'.</p>'],
      ['When you pay', 'お支払い時期', '<p>In advance of dispatch. Once you order, the next page shows how to pay, or we email payment details and the invoice within '.$reply.' hours. Your stock is held for '.$hold.' hours while payment is pending.</p>'
        .'<p>A preorder is invoiced once stock is allocated, not at the time of ordering.</p>'],
      ['How long an order stays open', 'お申込みの有効期限', '<p>When payment has not reached us within '.$hold.' hours of the order, or of a preorder invoice, we may cancel the order and put the stock back on sale.</p>'],
      ['Delivery time', '商品の引渡時期', '<p>Items in stock leave within '.$hold.' hours of payment clearing. Preorders are sent once stock arrives, normally on or shortly after the Japanese release date on the product page.</p>'
        .'<ul>'.implode('', array_map(fn($m)=>'<li><b>'.$e($m['label']).'</b>'.(($m['carrier'] ?? '') !== '' ? ' ('.$e($m['carrier']).')' : '').': normally '.$e($m['days']).' from dispatch.</li>', $SM)).'</ul>'
        .'<p>Delivery times vary by country; checkout and your '.$a(url('shipping').'#customs-by-country', 'country’s shipping page').' give the time for your address. Customs clearance may add a day or two.</p>'],
      ['Returns and exchanges', '返品・交換', '<ul>'
        .'<li><b>Lost, damaged, short, wrong or not genuine:</b> our '.$a(url('page', ['pg'=>'delivery-guarantee']), 'delivery guarantee').' covers it. Email us within 7 days of delivery with the order reference and photos (the guarantee sets the timings for a lost parcel). You decide between a replacement package at our cost and a full refund including shipping.</li>'
        .'<li><b>Change of mind:</b> email us within 7 days of delivery and before sending anything back. At our discretion, only unopened sealed product in its original shrink wrap may be returned. Return shipping is yours to pay, and the goods are refunded once received and inspected. Opened product cannot be returned.</li>'
        .'<li><b>Cancellation:</b> free at any point before dispatch.</li>'
        .'<li><b>Refunds</b> go out within 5 working days of approval, by the method you paid with.</li>'
        .'</ul><p>Full terms: '.$a(url('returns'), 'returns policy').'.</p>'],
      ['Limits on orders', '販売数量の制限など', '<ul>'
        .($MIN_ORDER > 0 ? '<li>The minimum order is '.$usd($MIN_ORDER).', shipping included.</li>' : '')
        .'<li>Certain products have a minimum quantity or are sold in case multiples, as the product page shows. See '.$a(url('moq'), 'minimum order quantities').'.</li>'
        .'<li>Quantities of allocated new releases may be limited.</li>'
        .'</ul>'],
    ];
  } else {
    $rows = [
      ['販売業者', 'Seller', '<p>'.$e($ln_ja !== '' ? $ln_ja : $CONFIG['legal_name']).($ln_ja !== '' ? '（'.$e($ln_en).'）' : '').'　ショップ名：'.$e($CONFIG['brand']).($CONFIG['kanji'] ? '（'.$e($CONFIG['kanji']).'）' : '').'</p>'],
      $cn !== '' ? ['法人番号', 'Corporate number', '<p>'.$e($cn).'（'.$a($nta, '国税庁法人番号公表サイト', $ext).'でご確認いただけます）</p>'] : null,
      ($ow_ja !== '' || $ow !== '') ? ['運営統括責任者', 'Person responsible for sales', '<p>'.$e($ow_ja !== '' ? $ow_ja : $ow).'</p>'] : null,
      ['所在地', 'Address', '<p><b>本店所在地：</b>'.$e($ad_ja).'</p>'
        .(($sf_ja !== '' || $sf !== '') ? '<p><b>東京オフィス（発送拠点のひとつ）：</b>'.$e($sf_ja !== '' ? $sf_ja : $sf).'</p>' : '')
        .'<p class="nb">事前のご連絡なく商品をお送りいただいても、お受けできません。返品をお受けする場合は、送付先をメールでご案内します。</p>'],
      ['電話番号', 'Telephone', $phone !== ''
        ? '<p>'.$e($phone).'</p><p class="nb">ご注文に関するお問い合わせは、メールが最も早くお答えできます。</p>'
        : '<p>'.$mail.' までご請求をいただければ、遅滞なくメールで開示いたします。ご注文に関するお問い合わせは、メールが最も早くお答えできます。</p>'],
      ['メールアドレス', 'Email', '<p>'.$mail.'</p><p class="nb">'.$reply.'時間以内にご返信します。</p>'],
      $site !== '' ? ['ウェブサイト', 'Website', '<p>'.$a(abs_url('home'), $e($site)).'</p>'] : null,
      ['販売価格', 'Selling price', '<p>各商品ページに表示しています。価格は米ドル（USD）で設定しており、ほかの通貨を選んだ場合は、サイトに表示するレートで米ドルから換算した金額を表示します。</p>'
        .'<p>数量に応じた卸価格も各商品ページに表示しています。ご請求額はカートに表示される金額のとおりです。</p>'],
      ['商品代金以外の必要料金', 'Costs besides the price', '<ul>'
        .'<li><b>送料</b>（お届け先、ご注文の重量、配送方法に応じて算出し、ご注文前にカートと注文手続きの画面に表示します）。'.($fs > 0 ? '商品代金が'.$usd($fs).'以上のご注文は、'.$e($jl($SM['standard']['label'])).'配送の送料が無料です。' : '').$a(url('shipping'), '送料一覧（英語）').'</li>'
        .'<li><b>お支払いの手数料</b>（お支払いの際に、銀行、決済アプリ、暗号資産ネットワークで発生するもの）。</li>'
        .'<li><b>関税、輸入付加価値税（VAT・GST）、通関手数料</b>（日本国外へのお届けの場合）。輸入者であるお客様のご負担で、通常はお届けの際に配送業者へお支払いいただきます。注文手続きの画面で、ご注文ごとの概算をお支払い前に表示します。'
          .(!empty($pp['on']) ? '例外として、米国宛てに'.$e($jl($SM['standard']['label'])).(($SM['standard']['carrier'] ?? '') !== '' ? '（'.$e(strtr($SM['standard']['carrier'], ['Japan Post EMS'=>'日本郵便EMS'])).'）' : '').'でお届けする商品代金'.$usd($pp['limit_usd'] ?? 2500).'以下のご注文は、米国の関税を当店が立て替えて納付し、ご注文に別項目として加算します。' : '')
          .'詳しくは'.$a(url('shipping').'#customs-by-country', '国別の関税・VAT（英語）').'をご覧ください。</li>'
        .'<li><b>返品の返送料</b>（当店が承諾したお客様都合の返品の場合）。</li>'
        .'</ul>'],
      ['お支払い方法', 'Payment methods', ($pays ? '<p>'.$e(implode('、', $pays)).'</p>' : '')
        .'<p>ご利用いただける方法はお届け先の国によって異なり、注文手続きの画面に表示されます。'.$a(url('payment'), 'お支払い方法（英語）').'もご覧ください。</p>'],
      ['お支払い時期', 'When you pay', '<p>前払いです。ご注文後、次の画面でお支払い方法をご案内するか、'.$reply.'時間以内にお支払い情報と請求書をメールでお送りします。お支払いをお待ちする間、在庫を'.$hold.'時間確保します。</p>'
        .'<p>予約商品は、ご注文時ではなく、在庫の割り当て時にご請求します。</p>'],
      ['お申込みの有効期限', 'How long an order stays open', '<p>ご注文（予約商品の場合はご請求）から'.$hold.'時間以内にお支払いが確認できない場合、ご注文をキャンセルし、確保した在庫を解放することがあります。</p>'],
      ['商品の引渡時期', 'Delivery time', '<p>在庫商品は、ご入金の確認後'.$hold.'時間以内に発送します。予約商品は入荷後、通常は商品ページに記載の日本での発売日当日またはその直後に発送します。</p>'
        .'<ul>'.implode('', array_map(fn($m)=>'<li><b>'.$e($jl($m['label'])).'</b>'.(($m['carrier'] ?? '') !== '' ? '（'.$e(strtr($m['carrier'], ['Japan Post EMS'=>'日本郵便EMS', ' or '=>'・'])).'）' : '').'：発送後、通常'.$e($jdays($m['days'])).'</li>', $SM)).'</ul>'
        .'<p>配送日数はお届け先の国によって異なり、注文手続きの画面と'.$a(url('shipping').'#customs-by-country', '国別の配送ページ（英語）').'に表示します。通関で1〜2日かかることがあります。</p>'],
      ['返品・交換', 'Returns and exchanges', '<ul>'
        .'<li><b>紛失、破損、数量不足、誤配送、正規品でない場合：</b>'.$a(url('page', ['pg'=>'delivery-guarantee']), '配送保証（英語）').'が適用されます。商品の到着後7日以内に、注文番号と写真を添えてメールでご連絡ください（紛失の場合の期限は配送保証をご覧ください）。代替品の再送（送料は当店負担）か、送料を含む全額返金のいずれかをお選びいただけます。</li>'
        .'<li><b>お客様のご都合による返品：</b>商品の到着後7日以内に、商品を送る前にメールでご連絡ください。未開封でシュリンク包装のままの商品に限り、当店の判断でお受けします。返送料はお客様のご負担で、商品の到着と確認の後に返金します。開封済みの商品は返品できません。</li>'
        .'<li><b>キャンセル：</b>発送前であれば、いつでも無料でキャンセルできます。</li>'
        .'<li><b>返金：</b>承認から5営業日以内に、お支払いと同じ方法でお送りします。</li>'
        .'</ul><p>詳しい条件は'.$a(url('returns'), '返品ポリシー（英語）').'をご覧ください。</p>'],
      ['販売数量の制限など', 'Limits on orders', '<ul>'
        .($MIN_ORDER > 0 ? '<li>ご注文は、送料を含めて'.$usd($MIN_ORDER).'以上から承ります。</li>' : '')
        .'<li>商品によっては、最小注文数やケース単位を商品ページに表示しています。'.$a(url('moq'), '最小注文数（英語）').'もご覧ください。</li>'
        .'<li>割り当て制の新商品は、数量を制限することがあります。</li>'
        .'</ul>'],
    ];
  }
  $rows = array_values(array_filter($rows)); ?>
  <section class="top"><div class="wrap">
    <article class="article lglpage"<?= $ja ? ' lang="ja"' : '' ?>>
      <p class="lgk"><?= $ja ? 'Legal notice' : '<span lang="ja">特定商取引法に基づく表記</span>' ?></p>
      <h1><?= $ja ? '特定商取引法に基づく表記' : 'Legal notice' ?></h1>
      <p class="lede"><?= $ja ? '特定商取引に関する法律第11条に基づき、通信販売に関する事項を以下のとおり表示します。'
        : 'What Japan’s Act on Specified Commercial Transactions (<span lang="ja">特定商取引法</span>) asks an online seller to publish, in one place.' ?></p>
      <p class="meta"><?php if($updt): ?><?= $ja ? '最終更新日 <time datetime="'.h($upd).'">'.date('Y年n月j日', $updt).'</time>' : 'Last updated <time datetime="'.h($upd).'">'.date('j F Y', $updt).'</time>' ?> · <?php endif; ?>
        <?= $ja ? 'この表記は日本語と英語で公開しています。<a href="'.h($other).'" hreflang="en" lang="en">English version</a>'
          : 'This notice is published in English and Japanese. <a href="'.h($other).'" hreflang="ja" lang="ja">日本語版はこちら</a>' ?></p>
      <dl class="lgl">
        <?php foreach($rows as [$t, $alt, $body]): ?>
          <div><dt><?= h($t) ?><small<?= $ja ? ' lang="en"' : ' lang="ja"' ?>><?= h($alt) ?></small></dt><dd><?= $body ?></dd></div>
        <?php endforeach; ?>
      </dl>
    </article>
  </div></section>
<?php }

/* every destination with its own customs page, as a grid of cards (Shipping & customs) */
function customs_grid(){
  global $STORE, $COUNTRIES;
  $cc = customs_countries($STORE, $COUNTRIES); if(!$cc) return; asort($cc);
  $cfg = customs_cfg($STORE); $SM = ship_methods($STORE); ?>
  <h2 id="customs-by-country">Import duty and VAT by country</h2>
  <p>The destination country sets its own import duty, VAT and clearance fees. Our prices don't include them; you pay them, normally to the carrier on delivery.
    Before you pay, checkout estimates them for your order<?= !empty($cfg['us_prepay']['on']) ? ', and for the United States by '.h($SM['standard']['label']).' we prepay the duty and add it to your order' : '' ?>.
    Choose a country to see its delivery times, shipping prices, a worked example and the rules the estimate uses.</p>
  <div class="cxlist">
    <?php foreach($cc as $code=>$nm): $r = customs_rule($STORE, $code); ?>
      <a href="<?= h(url('customs', ['c'=>customs_slug($nm)])) ?>"><b><?= h($nm) ?></b><span><?= h(customs_brief($r)) ?></span><small><?= h(ship_days($STORE, $code, 'standard')) ?></small></a>
    <?php endforeach; ?>
  </div>
  <p class="small">Country missing? The principle is the same: local customs sets the charges and the carrier collects them on delivery. <a href="<?= h(url('contact')) ?>">Ask us</a> and we'll share what we know.</p>
<?php }

function ship_rates_block(){
  global $STORE, $CONFIG;
  $SM = ship_methods($STORE); $fs = free_ship_usd($STORE);
  $cell = fn($r)=>money($r['base']).($r['per_kg'] > 0 ? ' <small>+ '.money($r['per_kg']).'/kg</small>' : ''); ?>
  <div class="tblwrap"><table class="tbl">
    <thead><tr><th>Option</th><th>Carrier</th><th>Delivery time</th><th>Tracking</th></tr></thead>
    <tbody>
      <?php foreach($SM as $mm): ?><tr><td class="nm"><?= h($mm['label']) ?></td><td data-label="Carrier"><?= h($mm['carrier'] ?? '') ?></td><td data-label="Delivery time"><?= h($mm['days']) ?> after dispatch</td><td data-label="Tracking">Door to door</td></tr><?php endforeach; ?>
    </tbody>
  </table></div>
  <p>Our carriers are Japan Post EMS, DHL Express and FedEx; we choose whichever suits your parcel's weight, destination and delivery option best. The price depends on weight and destination: a charge per order plus a charge per kilogram, rounded up to the next whole dollar.<?php if($fs): ?> Above <?= money_whole($fs) ?>, <?= h($SM['standard']['label']) ?> is free.<?php endif; ?></p>
  <div class="tblwrap"><table class="tbl">
    <thead><tr><th>Destination</th><?php foreach($SM as $mm): ?><th class="r"><?= h($mm['label']) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <?php foreach(array_merge($STORE['shipping']['zones'], [['name'=>'Rest of world']+$STORE['shipping']['rest']]) as $z): $zr = zone_rates($z); ?>
        <tr><td class="nm"><?= h($z['name']) ?></td><?php foreach(array_keys($SM) as $mk): ?><td class="r"><?= $cell($zr[$mk]) ?></td><?php endforeach; ?></tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php $ex = [['A single card', 0.05, 30], ['6 booster boxes (about 2.4 kg)', 2.4, 900], ['6 Elite Trainer Boxes (about 5.4 kg)', 5.4, 250]];
  if($fs) $ex[] = ['36 booster boxes (about 14.4 kg), over '.money_whole($fs), 14.4, $fs]; ?>
  <div class="tblwrap"><table class="tbl ex">
    <thead><tr><th>Examples to the USA</th><?php foreach($SM as $mm): ?><th class="r"><?= h($mm['label']) ?></th><?php endforeach; ?></tr></thead>
    <tbody>
      <?php foreach($ex as [$label, $kg, $goods]): ?>
        <tr><td><?= h($label) ?></td><?php foreach(array_keys($SM) as $mk): $v = shipping_usd($STORE, 'US', $kg, $mk, $goods); ?><td class="r"><?= $v > 0 ? money($v) : '<b class="free">Free</b>' ?></td><?php endforeach; ?></tr>
      <?php endforeach; ?>
    </tbody>
  </table></div>
  <p class="small">Roughly, a packed Japanese booster box weighs 0.4 kg and an Elite Trainer Box 0.9 kg. You see the exact shipping price at checkout, before paying.</p>
  <h3 id="countries">Countries we ship to</h3>
  <?php $cn = $GLOBALS['COUNTRIES']; asort($cn); ?>
  <p>Any country or territory listed below can order at checkout, with tracked delivery. Where a country has no zone of its own in the table above, the <b>Rest of world</b> rates apply. Not on the list? Email <a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a> and we’ll quote it.</p>
  <details class="countries"><summary>See all <?= count($cn) ?> countries and territories</summary><p><?= h(implode(' · ', $cn)) ?></p></details>
<?php }

/* A guide's text, with tool blocks where a line says {price_list}, {set_table} or {card_template} */
function guide_body($text){
  $parts = preg_split('/^[ \t]*\{(price_list|set_table|card_template)\}[ \t]*$/m', str_replace("\r", '', (string)$text), -1, PREG_SPLIT_DELIM_CAPTURE);
  foreach($parts as $i=>$part){
    if($i % 2 === 0){ echo rich($part); continue; }
    ['price_list'=>'price_list_block', 'set_table'=>'set_table_block', 'card_template'=>'card_template_block'][$part]();
  }
}

/* price checker: every product with its price at the minimum quantity and its best quantity price, searchable */
function price_list_block(){
  global $PRODUCTS, $CATEGORIES; ?>
  <div class="pcheck"><label for="pcq">Check a price</label>
    <input id="pcq" type="search" placeholder="Try 151, Charizard, Elite Trainer Box, sleeves…" oninput="pcFilter(this.value)" autocomplete="off">
    <span id="pcCount"><?= count($PRODUCTS) ?> products</span></div>
  <div class="tblwrap"><table class="tbl pc" id="pcTable">
    <thead><tr><th>Product</th><th class="r">Price</th><th class="r">Best price</th></tr></thead><tbody>
    <?php foreach($CATEGORIES as $ck=>$c): foreach($PRODUCTS as $p): if($p['cat'] !== $ck) continue;
      $top = end($p['ladder']); ?>
      <tr data-q="<?= h(strtolower($p['name'].' '.$p['set'].' '.$p['sku'].' '.$c['label'])) ?>">
        <td class="nm"><a href="<?= h(url('product', ['id'=>$p['id']])) ?>"><?= h($p['name']) ?></a>
          <div class="sk"><?= h(implode(' · ', array_filter([$c['label'], $p['set'], $p['cond'], status_label(PRODUCT_STATUSES, $p['status'])]))) ?></div></td>
        <td class="r"><?= money(unit_price($p, $p['moq'])) ?><div class="sk">each, from <?= (int)$p['moq'] ?></div></td>
        <td class="r"><?= money($top[1]) ?><div class="sk">each at <?= (int)max($p['moq'], $top[0]) ?>+</div></td></tr>
    <?php endforeach; endforeach; ?>
    </tbody></table></div>
  <p class="small">Current catalogue prices in <?= h(cur_code()) ?>; switch currency at the top of the page. Shipping costs extra, and nothing on orders above <?= money_whole(free_ship_usd($GLOBALS['STORE'])) ?>.</p>
<?php }

/* card database: every Japanese set we carry, by series */
function set_table_block(){
  global $SERIES;
  foreach($SERIES as $k=>$sr): $sets = series_sets($k); if(!$sets) continue; ?>
  <div class="tblwrap"><table class="tbl">
    <thead><tr><th><?= h($sr['name']) ?> set</th><th>Set code</th><th class="r">Products</th></tr></thead><tbody>
    <?php foreach($sets as $st): ?>
      <tr><td class="nm"><a href="<?= h(url('set', ['s'=>$st['slug']])) ?>"><?= h($st['name']) ?></a></td><td><?= h(($st['code'] ?? '') ?: '—') ?></td><td class="r"><?= count(set_products($st['name'])) ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
  <?php endforeach;
}

/* free printable template: exact card size, bleed and safe area */
function card_template_block(){ ?>
  <div class="tplbox">
    <img src="assets/site/trading-card-template-63x88mm.svg" width="276" height="376" alt="Blank trading card template, 63 × 88 mm with 3 mm bleed and a safe area" loading="lazy">
    <div>
      <b>Free printable card template</b>
      <p>63 × 88 mm (2.5 × 3.5 in), the size of a Pokémon card, with 3 mm bleed, the trim line, rounded corners and a safe area for text. Vector files: print at 100% (“actual size”), not “fit to page”.</p>
      <p><a class="btn" href="assets/site/trading-card-template-63x88mm.svg" download>Download one card (SVG)</a>
         <a class="btn g" href="assets/site/trading-card-template-sheet-letter.svg" download>Download a sheet of 9 (US Letter)</a></p>
    </div>
  </div>
<?php }

/* the "### question" / answer pairs under "## Questions", for Google's FAQ data */
function policy_questions($text){
  $out = []; $in = false; $q = null; $a = [];
  foreach(explode("\n", fill($text)) as $line){
    if(preg_match('/^##\s+(.+)$/', $line, $m)){ if($q && $a) $out[] = [$q, implode(' ', $a)]; $q = null; $a = []; $in = stripos($m[1], 'question') !== false; continue; }
    if(!$in) continue;
    if(preg_match('/^###\s+(.+)$/', $line, $m)){ if($q && $a) $out[] = [$q, implode(' ', $a)]; $q = trim($m[1]); $a = []; continue; }
    if($q && trim($line) !== '') $a[] = trim(preg_replace(['/\[([^\]]+)\]\([^)]*\)/', '/\*\*/'], ['$1', ''], $line));
  }
  if($q && $a) $out[] = [$q, implode(' ', $a)];
  return $out;
}

/* "Add $X more for free shipping" / "Your order ships free" */
function free_ship_meter($goods, $compact=false){
  global $STORE;
  $t = free_ship_usd($STORE); if(!$t) return;
  $sm = ship_methods($STORE); $pct = min(100, round($goods / $t * 100)); ?>
  <div class="fsm<?= $compact ? ' c' : '' ?>">
    <?php if($goods >= $t): ?>
      <div class="t"><b>Your order ships free.</b> Free <?= h($sm['standard']['label']) ?> shipping applied — <?= h($sm['express']['label']) ?> costs only the difference.</div>
    <?php else: ?>
      <div class="t">Add <b><?= money($t - $goods) ?></b> more for free <?= h($sm['standard']['label']) ?> shipping (orders over <?= money_whole($t) ?>).</div>
    <?php endif; ?>
    <div class="meter" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int)$pct ?>" aria-label="Progress to free shipping"><i style="width:<?= (int)$pct ?>%"></i></div>
  </div>
<?php }

/* the bulk tiers as one-tap buttons ("12+ $267 each, −18%"); inside an add form each one adds that quantity.
   $buttons = false shows them as plain labels (tables). */
function tier_chips($p, $buttons=true){
  $tt = tiers($p); if(count($tt) < 2 && $buttons) return;
  echo '<div class="tiers">';
  foreach($tt as $i=>[$q, $price, $off]){
    if($buttons && $i === 0) continue;   /* the first tier is the price already shown on the card */
    $inner = '<b>'.(int)$q.'+</b> '.money($price).($off > 0 ? ' <i>−'.(int)$off.'%</i>' : '');
    echo $buttons ? '<button type="submit" name="tier" value="'.(int)$q.'" title="Add '.(int)$q.' at '.h(money($price)).' each">'.$inner.'</button>'
                  : '<span>'.$inner.'</span>';
  }
  echo '</div>';
}

/* Grid / Compact / List: each visitor's choice is remembered in their browser */
function view_switch(){ ?>
  <div class="listbar"><span class="lb">View</span><div class="viewsw" role="group" aria-label="Product view">
    <button type="button" data-view="grid" aria-pressed="true" title="Grid"><svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M1 1h6v6H1zM9 1h6v6H9zM1 9h6v6H1zM9 9h6v6H9z"/></svg><span>Grid</span></button>
    <button type="button" data-view="compact" aria-pressed="false" title="Compact"><svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M1 1h4v4H1zM6 1h4v4H6zM11 1h4v4h-4zM1 6h4v4H1zM6 6h4v4H6zM11 6h4v4h-4zM1 11h4v4H1zM6 11h4v4H6zM11 11h4v4h-4z"/></svg><span>Compact</span></button>
    <button type="button" data-view="list" aria-pressed="false" title="List"><svg viewBox="0 0 16 16" aria-hidden="true"><path fill="currentColor" d="M1 2h3v3H1zM6 2.75h9v1.5H6zM1 6.5h3v3H1zM6 7.25h9v1.5H6zM1 11h3v3H1zM6 11.75h9v1.5H6z"/></svg><span>List</span></button>
  </div></div>
<?php }

function stepper($p, $name, $value, $min){ ?>
  <div class="step">
    <button type="button" onclick="bump(this,-<?= (int)$p['step'] ?>,<?= (int)$p['moq'] ?>)">−</button>
    <input type="number" name="<?= h($name) ?>" value="<?= (int)$value ?>" min="<?= (int)$min ?>" step="<?= (int)$p['step'] ?>" aria-label="Quantity">
    <button type="button" onclick="bump(this,<?= (int)$p['step'] ?>,<?= (int)$p['moq'] ?>)">+</button>
  </div>
<?php }

function set_tiles($sets){ ?>
  <div class="tiles"><?php foreach($sets as $st): $n = count(set_products($st['name'])); ?>
    <a href="<?= h(url('set', ['s'=>$st['slug']])) ?>"><?php if($st['code'] !== ''): ?><span class="n"><?= h($st['code']) ?></span><?php endif; ?>
      <b><?= h(set_name($st)) ?></b><span class="n"><?= $n ?> product<?= $n===1?'':'s' ?></span></a>
  <?php endforeach; ?></div>
<?php }

function guide_cards($guides){ ?>
  <div class="gcards"><?php foreach($guides as $g): ?>
    <a href="<?= h(url('guide', ['g'=>$g['slug']])) ?>"><h3><?= h(fill($g['title'])) ?></h3>
      <p><?= h(fill(($g['seo_desc'] ?? '') ?: plain($g['body'] ?? '', 140))) ?></p><span>Read the guide →</span></a>
  <?php endforeach; ?></div>
<?php }

function steps_block($CONFIG){ ?>
  <div class="steps" data-rv>
    <div><div class="n">01</div><h3>Build your order</h3>
      <p>Set a quantity on any listing. Every price break is shown up front and applies the moment you reach it.</p></div>
    <div><div class="n">02</div><h3>Check out, no account</h3>
      <p>A name, an email and a delivery address; add your business name for the invoice. Your stock is held for <?= (int)$CONFIG['hold_hours'] ?> hours while you pay.</p></div>
    <div><div class="n">03</div><h3>Pay your invoice</h3>
      <p>Pick a method at checkout. Bitcoin settles on your order page at once; for other methods, payment details arrive by email within <?= (int)$CONFIG['reply_hours'] ?> hours.</p></div>
    <div><div class="n">04</div><h3>Packed in Japan, tracked to you</h3>
      <p>We pack within <?= (int)$CONFIG['hold_hours'] ?> hours of payment and ship by EMS, DHL or FedEx with a commercial invoice. The tracking number arrives by email.</p></div>
  </div>
<?php }
