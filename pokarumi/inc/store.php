<?php
/* Shared by index.php (storefront) and admin.php (backend):
   data storage, sessions and the few helpers both need. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

/* Every data file starts with this line, so opening one in a browser shows nothing
   even on hosts that ignore data/.htaccess. The JSON follows on the next line. */
const FK_GUARD = "<?php http_response_code(404); exit; ?>\n";

const PRODUCT_STATUSES = ['in'=>'In stock', 'new'=>'New', 'low'=>'Low stock', 'preorder'=>'Preorder', 'soldout'=>'Sold out'];
const CONDITIONS       = ['Sealed', 'Graded', 'Near Mint', 'Lightly Played'];
const LANGUAGES        = ['Japanese', 'English', 'Chinese', 'Korean'];
/* a product's card language: set on the product, else English for Elite Trainer Boxes (an English-only product)
   and anything named "(English)", else Japanese */
function product_lang($p){
  if(in_array($p['lang'] ?? '', LANGUAGES, true)) return $p['lang'];
  if(($p['cat'] ?? '') === 'etb' || stripos($p['name'] ?? '', 'elite trainer') !== false || stripos($p['name'] ?? '', '(english)') !== false) return 'English';
  return 'Japanese';
}
const ORDER_STATUSES   = ['new'=>'New', 'invoiced'=>'Payment details sent', 'paid'=>'Paid', 'shipped'=>'Shipped', 'cancelled'=>'Cancelled'];

function status_label($list, $key){ return $list[$key] ?? (string)$key; }

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

function start_session(){
  if(session_status() === PHP_SESSION_ACTIVE) return;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
  session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'secure'=>$https, 'httponly'=>true, 'samesite'=>'Lax']);
  /* some hosts' session folder isn't writable (or is outside open_basedir): keep sessions in data/ instead */
  $path = preg_replace('/^.*;/', '', (string)session_save_path()) ?: sys_get_temp_dir();
  if(!@is_dir($path) || !@is_writable($path)){
    $own = FK_ROOT.'/data/sessions';
    if(!is_dir($own)) @mkdir($own, 0700, true);
    if(is_writable($own)){ session_save_path($own); @ini_set('session.gc_probability', '1'); @ini_set('session.gc_divisor', '100'); }
  }
  @session_start();
}

/* ---------------- data files ---------------- */
function data_dir(){
  $d = FK_ROOT.'/data';
  if(!is_dir($d)) @mkdir($d, 0755, true);
  return $d;
}

function data_file($name){ return data_dir().'/'.$name.'.php'; }

function data_read($name){
  $file = data_file($name);
  if(!is_file($file)) return null;
  $raw = (string)file_get_contents($file);
  $v = json_decode(substr($raw, strpos($raw, "\n") + 1), true);
  return is_array($v) ? $v : null;
}

/* write to a temp file then rename, so a crash never leaves half a file */
function data_write($name, $value){
  $file = data_file($name);
  if(!is_dir(dirname($file))) @mkdir(dirname($file), 0755, true);
  /* the store holds thousands of products, so it is written compact; orders and the rest stay readable */
  $json = json_encode($value, ($name === 'store' ? 0 : JSON_PRETTY_PRINT)|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  if($json === false) return false;
  $tmp = $file.'.'.bin2hex(random_bytes(4)).'.tmp';
  if(@file_put_contents($tmp, FK_GUARD.$json, LOCK_EX) === false) return false;
  if(!@rename($tmp, $file)){ @unlink($tmp); return false; }
  return true;
}

/* ---------------- store (products, settings, …) ---------------- */
function store_defaults(){ return require FK_ROOT.'/inc/defaults.php'; }

function store_load(){
  $d = store_defaults();
  $s = data_read('store');
  if(!$s){
    $file = data_file('store');
    $backups = glob(data_dir().'/backups/store-*.php') ?: [];
    if(is_file($file) || $backups){
      /* the shop has data but store.php is missing or unreadable: never start over with the starting data.
         Keep the unreadable file aside and carry on from the newest readable backup. */
      rsort($backups);
      foreach($backups as $f){ $raw = (string)@file_get_contents($f); $v = json_decode(substr($raw, strpos($raw, "\n") + 1), true); if(is_array($v) && !empty($v['products'])){ $s = $v; break; } }
      if(!$s){ http_response_code(503); header('Retry-After: 300'); exit('The shop is being updated. Please try again in a few minutes.'); }
      if(is_file($file)) @rename($file, data_dir().'/store-unreadable-'.date('Ymd-His').'.php');
      data_write('store', $s);
    } else { $s = $d; data_write('store', $s); }   // first run: seed from defaults
  }
  $version = (int)($s['settings']['content_version'] ?? 1);
  $s += $d;                                       // sections added by later versions
  $s['settings'] += $d['settings'];
  if($version < CONTENT_VERSION){ $s = content_upgrade($s, $d, $version); store_save($s); }
  return $s;
}


/* Content that a newer version of the shop adds or improves, applied once to shops installed
   earlier. It only adds what's missing, and only replaces text and prices the owner hasn't edited: each
   replaced item is checked against the exact default it shipped with. Orders, reviews, payment methods,
   photos, stock status, visibility and anything else set in admin are never changed (version 24 takes off
   two rendered pictures that earlier versions put among the product photos themselves). */
const CONTENT_VERSION = 31;
function content_upgrade($s, $d, $version){
  $new = array_column($d['guides'], null, 'slug');
  /* replace a guide with today's default, but only if it still matches the default it shipped with */
  $refresh = function($untouched) use(&$s, $new){
    foreach($s['guides'] ?? [] as $i=>$g){
      $slug = $g['slug'] ?? '';
      if(isset($untouched[$slug], $new[$slug]) && md5(json_encode([$g['title'] ?? '', $g['seo_title'] ?? '', $g['seo_desc'] ?? '', $g['body'] ?? ''])) === $untouched[$slug])
        $s['guides'][$i] = $new[$slug];
    }
  };
  if($version < 2){   /* keyword guides (September 2026) */
    $refresh(['pokemon-card-values'=>'e1c8e64401879ebcac7b241e90fae22f', 'how-to-tell-if-a-pokemon-card-is-fake'=>'76d9a8000302730c1310037025f38a90',
              'pokemon-card-rarities'=>'e521c0cb0e9db5519b7ee1e7a71f2e76']);
    $have = array_column($s['guides'] ?? [], 'slug');
    $add = array_values(array_filter($d['guides'], fn($g)=>!in_array($g['slug'], $have, true)));
    $at = array_search('japanese-pokemon-cards', $have, true);
    array_splice($s['guides'], $at === false ? count($have) : $at + 1, 0, $add);
    foreach(['mega'=>'Pokémon TCG Mega Evolution sets (Japanese)', 'sv'=>'Pokémon TCG Scarlet & Violet sets (Japanese)'] as $k=>$old)
      if(($s['series'][$k]['h1'] ?? '') === $old && isset($d['series'][$k])) $s['series'][$k]['h1'] = $d['series'][$k]['h1'];
    if(isset($s['sets']['151'], $d['sets']['151']) && md5($s['sets']['151']['intro'] ?? '') === 'f5fcaf3d3354a7554c4bc324e1733a6e') $s['sets']['151']['intro'] = $d['sets']['151']['intro'];
  }
  if($version < 3){   /* links from the original guides to the keyword guides */
    $refresh(['japanese-pokemon-cards'=>'a8fd982a383ce3bdcc5ab6e036190916', 'pokemon-card-size'=>'1234128d8b1cbbee998b58fe1e6efc36',
              'pokemon-card-rarities'=>'73fc2cb21f9ba24cc5ce4fef927e2bd9', 'pokemon-card-values'=>'477ebb8b3fb7c80b7daefe58f72801a3',
              'how-to-tell-if-a-pokemon-card-is-fake'=>'23aa0b44bf81b80c8383baccf145b71f',
              'how-to-play-pokemon-cards'=>'b45490267d5e4fccd47b333d7f20026c', 'coolest-pokemon-cards'=>'88e6f3ed3e446bc3ec6b73d30d13246d']);
  }
  if($version < 4){   /* wholesale distributor wording, the Wholesale page, brand names from Settings */
    $refresh(['where-to-buy-pokemon-cards'=>'4fdc2230f979fc188a9d06a23266a88f', 'pokemon-card-shops-near-me'=>'8f5c69f1d5cffb3bfc5b51ec6af47666']);
    $pages = array_column($d['pages'], null, 'slug');
    foreach(['about', 'privacy-policy', 'terms'] as $slug) foreach($s['pages'] ?? [] as $i=>$pg)
      if(($pg['slug'] ?? '') === $slug && isset($pages[$slug]) && md5(json_encode([$pg['title'] ?? '', $pg['seo_title'] ?? '', $pg['seo_desc'] ?? '', $pg['body'] ?? ''])) === (['about'=>'3f57bf8a4a119889d4c9b38a8dfb6666', 'privacy-policy'=>'6be9c9e62d077e720658b7cef36b55bc', 'terms'=>'514392504c356be7be64d5314efef00d'][$slug] ?? ''))
        $s['pages'][$i] = $pages[$slug];
    if(isset($pages['wholesale']) && !in_array('wholesale', array_column($s['pages'] ?? [], 'slug'), true)){
      $at = array_search('about', array_column($s['pages'] ?? [], 'slug'), true);
      array_splice($s['pages'], $at === false ? 0 : $at + 1, 0, [$pages['wholesale']]);
    }
    foreach(['strip_text'=>'639b0e5dcdf2570e5a40852f446be957',
                 'hero_title'=>'b67f33909591fa24b4083c451f729f19',
                 'hero_lede'=>'60ad9c5e4f67a6dff88857730b107312',
                 'footer_blurb'=>'b91eecc775f89174becc6ae7a6343a4d',
                 'home_seo_title'=>'d19142018d6bb97c2405b054e57a52db',
                 'home_seo_desc'=>'a6d815b569384fa6345fa8f3efb02b6e',
                 'home_intro'=>'4bc6da20381f5dc69b7aa87e26f8928e',
                 'tagline'=>'88a66b2e6a19be0a5fd4eb4f36d5e068'] as $k=>$old)
      if(isset($d['settings'][$k]) && md5((string)($s['settings'][$k] ?? '')) === $old) $s['settings'][$k] = $d['settings'][$k];
    if(md5(json_encode($s['faqs'] ?? [])) === '0f9897f07b6679311ae3226baed0dd1b') $s['faqs'] = $d['faqs'];
  }
  if($version < 5){   /* Shipping & Returns: a stated 7-day window for returns */
    if(md5((string)($s['settings']['shipping_policy'] ?? '')) === '6fc5100a55b8ac83dbc3673897fc6bce') $s['settings']['shipping_policy'] = $d['settings']['shipping_policy'];
  }
  if($version < 7){   /* no minimum order value in the shop's text: it's still checked at checkout */
    $cut = [
      ' Orders start at {min_order} including shipping.'=>'',
      ', orders start at {min_order} including shipping, and US import duty'=>', and US import duty',
      "\n- **Minimum order:** {min_order} including shipping."=>'',
      "### What is the minimum wholesale order?\n\n{min_order} including shipping. Each product also has its own minimum quantity and case multiple, shown on the listing."
        =>"### What is the minimum wholesale order?\n\nEach product has its own minimum quantity and case multiple, shown on the listing. Sealed product usually starts at 4 or 6 boxes; single cards start at one.",
      ' Orders must total at least {min_order} including shipping.'=>'',
      ', and orders start at {min_order} including shipping.'=>'.',
      'Every order must total at least {min_order} including shipping. Sealed product'=>'Each product has its own minimum quantity, shown on the listing. Sealed product'];
    foreach($cut as $a=>$b) $cut[str_replace("\n", "\r\n", $a)] = str_replace("\n", "\r\n", $b);
    foreach(['settings', 'pages', 'guides', 'faqs', 'categories', 'series', 'sets', 'collections'] as $k)
      if(isset($s[$k]) && is_array($s[$k])) array_walk_recursive($s[$k], function(&$v) use($cut){ if(is_string($v)) $v = strtr($v, $cut); });
  }
  if($version < 8){   /* own wording throughout, the Returns page split from Shipping & customs, "Terms of service" */
    $cut = [
      'Authentic sealed booster boxes, Elite Trainer Boxes, premium sets, singles and TCG accessories for card shops, online retailers, tournament organizers and distributors. No approval process: minimum order quantities, case multiples and quantity-break prices are built into every listing.'
        => 'Japanese booster boxes, Elite Trainer Boxes, premium sets, singles and accessories for card shops, online stores, event organizers and distributors. Bulk prices are on every product: tap 6+, 12+ or 24+ and the lower price applies straight away. No account, no approval wait.',
      'Every {brand} order ships from Japan with tracking. This page explains how we ship, what it costs, how long it takes and what happens if something goes wrong, in plain English.'
        => 'Every {brand} order ships from Japan with tracking. This page explains how we ship, what it costs, how long it takes and how customs works, in plain English. If something arrives damaged, short or wrong, see [Returns](page:returns).',
      'Everything is bought through Japanese distribution and ships sealed in its original factory packaging. We never sell resealed, reprinted or fake product.'
        => 'Everything comes through Japanese distribution and reaches you in its untouched factory shrink wrap. Nothing we sell is resealed, reprinted or fake.',
      'Everything is sourced through Japanese distribution and ships sealed in its original factory packaging. We never sell resealed, reprinted or counterfeit product ('
        => 'Everything comes through Japanese distribution and reaches you in its untouched factory shrink wrap: nothing resealed, reprinted or counterfeit (',
      'Yes. Everything is sourced through Japanese distribution and ships sealed in its original factory packaging. We do not deal in resealed, reprinted or fake product.'
        => 'Yes. Everything comes through Japanese distribution and reaches you in its untouched factory shrink wrap. Nothing we sell is resealed, reprinted or fake.',
      'Report transit damage, a short shipment or a wrong item within seven days of delivery, with photos, and we replace, credit or refund the affected items and their shipping. Our Shipping & Returns page has the details.'
        => 'Email us within 7 days of delivery with your order reference and photos. If an item is damaged, missing or wrong, we send a replacement or refund it, shipping included. Our Returns page has the details.',
      'Placing an order reserves your stock for {hold_hours} hours. Once payment clears, the allocation is confirmed and we dispatch within {hold_hours} hours. If payment does not clear inside the window, high-demand stock returns to general availability.'
        => 'As soon as you place your order, we set your stock aside for {hold_hours} hours. When your payment arrives it\'s yours, and we send it within {hold_hours} hours. If payment doesn\'t arrive in time, the stock goes back on sale.',
      'Yes. Preorder lines commit an allocation ahead of release at the same published prices, and are invoiced at allocation rather than at request.'
        => 'Yes. Preorder at the listed bulk prices to secure stock before release. We invoice preorders when the stock reaches us, not when you order.',
      '[Shipping & Returns policy](page:shipping#returns)'
        => '[returns policy](page:returns)',
      '[Shipping & Returns](page:shipping)'
        => '[Shipping & customs](page:shipping)'];
    foreach(['settings', 'pages', 'guides', 'faqs', 'categories', 'series', 'sets', 'collections'] as $k)
      if(isset($s[$k]) && is_array($s[$k])) array_walk_recursive($s[$k], function(&$v) use($cut){ if(is_string($v)) $v = strtr($v, $cut); });
    foreach($s['pages'] ?? [] as $i=>$pg) if(($pg['slug'] ?? '') === 'terms'){
      if(($pg['title'] ?? '') === 'Terms of sale') $s['pages'][$i]['title'] = 'Terms of service';
      if(($pg['seo_title'] ?? '') === 'Terms of Sale') $s['pages'][$i]['seo_title'] = 'Terms of Service';
    }
  }
  if($version < 9){   /* ETB language, worldwide shipping and delivery answered up front */
    $have = array_map(fn($f)=>strtolower($f[0] ?? ''), $s['faqs'] ?? []);
    $add = array_values(array_filter([
      ['Are your Elite Trainer Boxes English or Japanese?', 'English. Elite Trainer Boxes are an English-language product (it\'s in the name), so every ETB we sell is the English edition. Our booster boxes, premium sets and single cards are Japanese unless the listing says otherwise, and every product page shows its language.'],
      ['Which countries do you ship to?', 'We ship worldwide from Japan to {countries} countries across North and South America, Europe, Asia, the Middle East, Africa and Oceania, with tracking on every parcel. The full list and the rates are on our Shipping & customs page, and checkout shows your exact shipping price before you pay. Don\'t see your country? Email {email} and we\'ll quote it.'],
      ['How long does delivery take?', 'We send your order from Japan within {hold_hours} hours of payment. {standard} delivery then takes {standard_days} and {express} takes {express_days}, door to door with tracking.'],
      ['How do I track my order?', 'We email your tracking number as soon as your order ships. You can also check your order any time on our Track an order page with your order reference and email address.']], fn($f)=>!in_array(strtolower($f[0]), $have, true)));
    $s['faqs'] = array_merge($add, $s['faqs'] ?? []);
    foreach($s['faqs'] as $i=>$f) if(($f[1] ?? '') === 'Yes. Every order ships from Japan with tracking to {countries} countries, by Standard or Express delivery, priced by weight and shown at checkout.') $s['faqs'][$i][1] = 'Yes. We ship worldwide: every order leaves Japan with tracking to {countries} countries, by Standard or Express delivery, priced by weight and shown at checkout.';
    if(($s['settings']['strip_text'] ?? '') === 'Authentic Japanese Pokémon TCG · Wholesale MOQs & case pricing · Shipped worldwide from Japan') $s['settings']['strip_text'] = 'Japanese booster boxes · English Elite Trainer Boxes · Bulk prices on every product';
    if(isset($s['categories']['etb'])){
      if(($s['categories']['etb']['blurb'] ?? '') === 'Elite Trainer Boxes and cases, with packs, sleeves and accessories inside.') $s['categories']['etb']['blurb'] = 'English Elite Trainer Boxes and cases, with packs, sleeves and accessories inside.';
      $s['categories']['etb']['intro'] = str_replace('ETBs are sold in multiples of four, or by the 10-box case, with lower prices from 24 boxes.', "Elite Trainer Boxes are an English-language product, so every ETB we sell is the English edition. Our booster boxes are Japanese.\n\nETBs are sold in multiples of four, or by the 10-box case, with lower prices from 24 boxes. We ship them worldwide from Japan with tracking.", (string)($s['categories']['etb']['intro'] ?? ''));
    }
    foreach($s['products'] ?? [] as $i=>$p) if(($p['cat'] ?? '') === 'etb')
      $s['products'][$i]['desc'] = str_replace('Elite Trainer Box from the Japanese Mega Evolution series.', 'Elite Trainer Box from the Pokémon TCG Mega Evolution series, in English.', (string)($p['desc'] ?? ''));
  }

  if($version < 10){   /* the November 2026 range: English Pokémon sealed product, more Japanese boxes, One Piece Card Game */
    foreach(['categories', 'series', 'sets'] as $k) foreach($d[$k] ?? [] as $key=>$v) if(!isset($s[$k][$key])) $s[$k][$key] = $v;
    $have = array_column($s['collections'] ?? [], 'slug');
    foreach($d['collections'] ?? [] as $c) if(!in_array($c['slug'], $have, true)) $s['collections'][] = $c;
    $have = array_column($s['products'] ?? [], 'id');
    foreach(require FK_ROOT.'/inc/catalog.php' as $p) if(!in_array($p['id'], $have, true)) $s['products'][] = $p;
    /* English ETBs move from the Japanese set they were filed under to their own English set page */
    $to = ['pitch-black-elite-trainer-box'=>['Abyss Eye', 'Pitch Black'], 'chaos-rising-elite-trainer-box'=>['Ninja Spinner', 'Chaos Rising'],
           'perfect-order-elite-trainer-box'=>['Nihil Zero', 'Perfect Order'], 'mega-evolution-ascended-heroes-elite-trainer-box'=>['Mega Dream ex', 'Ascended Heroes']];
    foreach($s['products'] as $i=>$p) if(isset($to[$p['id'] ?? '']) && ($p['set'] ?? '') === $to[$p['id']][0]) $s['products'][$i]['set'] = $to[$p['id']][1];
    foreach([
      'hero_title'=>['Wholesale Japanese Pokémon cards, shipped worldwide from Japan.', 'Pokémon cards wholesale — English & Japanese, shipped worldwide from Japan.'],
      'hero_lede'=>['Japanese booster boxes, Elite Trainer Boxes, premium sets, singles and accessories for card shops, online stores, event organizers and distributors. Bulk prices are on every product: tap 6+, 12+ or 24+ and the lower price applies straight away. No account, no approval wait.', 'Elite Trainer Boxes, Pokémon Center ETBs, booster boxes, Ultra-Premium Collections, Japanese booster boxes and One Piece Card Game for card shops, online stores and collectors. Bulk prices on every product: tap 4+, 6+ or 10+ and the lower price applies straight away. No account, no approval wait.'],
      'home_seo_title'=>['Japanese Pokémon Cards Wholesale: Booster Boxes & Singles', 'Pokémon Cards Wholesale: ETBs, Booster Boxes & UPCs'],
      'home_seo_desc'=>['Wholesale Japanese Pokémon cards from Japan: sealed booster boxes, ETBs, premium sets and singles for card shops and retailers, with MOQ and case pricing.', 'Wholesale Pokémon cards shipped worldwide from Japan: English ETBs, Pokémon Center ETBs, booster boxes, UPCs, Japanese boxes and One Piece. Bulk prices.'],
    ] as $k=>[$was, $now]) if(($s['settings'][$k] ?? '') === $was) $s['settings'][$k] = $now;
  }
  if($version < 11){   /* the November 2026 range priced 8% under market: only products whose prices the owner hasn't changed */
    $was = require FK_ROOT.'/inc/catalog-prices-v10.php';
    $now = array_column(require FK_ROOT.'/inc/catalog.php', null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? ''; if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'];
    }
  }
  if($version < 12){   /* buyer guides, real set intros, fuller category text with questions */
    $have = array_column($s['guides'] ?? [], 'slug');
    foreach($d['guides'] ?? [] as $g) if(!in_array($g['slug'], $have, true)) $s['guides'][] = $g;
    foreach($d['sets'] ?? [] as $name=>$st) if(isset($s['sets'][$name]) && trim((string)($s['sets'][$name]['intro'] ?? '')) === '' && ($st['intro'] ?? '') !== '') $s['sets'][$name]['intro'] = $st['intro'];
    $was = [
      'boxes'=>['intro'=>'893a9729c4844c0bb85ac430ea1cc9a1', 'blurb'=>'2c9dff17c6880f8b0b6e16a2c186ad90', 'h1'=>'9242e234e1a0defb16661012d1d38167', 'seo_title'=>'8e50dc48588277a6c46ebe159404ea29', 'seo_desc'=>'6244614d72c8b59c7fd306bc80c6c4f5'],
      'etb'=>['intro'=>'8891c55768c55b27565768c581ea301b', 'blurb'=>'aafcfcc0becae9ab4e7f72554acbd2b8', 'h1'=>'8e85bca151c8f5f1ac7349c81cc9a246', 'seo_title'=>'7554fd5ab16ac0a3458235ca7d24bfd1', 'seo_desc'=>'3ce0962d30ee992e51d2e315c67047fb'],
      'premium'=>['intro'=>'748486908e9dc71f6f782480976fe231', 'blurb'=>'20b421ca3c7ad8404f74816c439112bd', 'h1'=>'80c55f1c2546921cd88efbb6e6897b41', 'seo_title'=>'9c4b1207529144912e3199fe6493a2b1', 'seo_desc'=>'b9256501522a80cb327fe807fd9b4f74'],
      'onepiece'=>['intro'=>'bb065d20253266695f70b061cc90dce5', 'blurb'=>'6946d2f0f3a7ab7fa3900d225f573021', 'h1'=>'b8548c93104c66f470e3695ab65717ea', 'seo_title'=>'439571ba75d55fe3e7376ed563495047', 'seo_desc'=>'e02a141f2b5b2a6e84282c36ad1cfbb8']];
    foreach($was as $k=>$fields) foreach($fields as $f=>$h)
      if(isset($s['categories'][$k], $d['categories'][$k][$f]) && md5((string)($s['categories'][$k][$f] ?? '')) === $h) $s['categories'][$k][$f] = $d['categories'][$k][$f];
  }
  if($version < 13){   /* One Piece booster box and starter deck pages for the brand menu */
    $have = array_column($s['collections'] ?? [], 'slug');
    foreach($d['collections'] ?? [] as $c) if(!in_array($c['slug'], $have, true)) $s['collections'][] = $c;
  }
  if($version < 14){   /* worldwide shipping: every country available, and "worldwide" instead of a country count */
    $now = [];
    foreach($d['countries'] as $code=>$name) $now[$code] = $s['countries'][$code] ?? $name;   /* A–Z, keeping any names the owner changed */
    foreach($s['countries'] ?? [] as $code=>$name) if(!isset($now[$code])) $now[$code] = $name;
    $s['countries'] = $now;
    $cut = [
      'We ship worldwide from Japan to {countries} countries across North and South America, Europe, Asia, the Middle East, Africa and Oceania, with tracking on every parcel.'=>'We ship worldwide from Japan, to every country, with tracking on every parcel.',
      'Every order ships from Japan with tracking to {countries} countries.'=>'Every order ships worldwide from Japan with tracking.',
      'and we ship worldwide from Japan to {countries} countries.'=>'and we ship worldwide from Japan.',
      'but we ship Pokémon Center ETBs worldwide from Japan with tracking to {countries} countries.'=>'but we ship Pokémon Center ETBs worldwide from Japan with tracking.',
      'We ship from Japan with tracking to {countries} countries; the rates are on'=>'We ship worldwide from Japan with tracking; the rates are on',
      'every order leaves Japan with tracking to {countries} countries, by Standard'=>'every order leaves Japan with tracking, by Standard',
      'Yes, from Japan with tracking to {countries} countries, with lower prices'=>'Yes, worldwide from Japan with tracking, with lower prices',
      'Yes, from Japan with tracking to {countries} countries.'=>'Yes, worldwide from Japan with tracking.'];
    foreach(['settings', 'pages', 'guides', 'faqs', 'categories', 'series', 'sets', 'collections'] as $k)
      if(isset($s[$k]) && is_array($s[$k])) array_walk_recursive($s[$k], function(&$v) use($cut){ if(is_string($v)) $v = strtr($v, $cut); });
  }
  if($version < 15){   /* wholesale prices for the November 2026 range: only products whose prices the owner hasn't changed */
    $was = require FK_ROOT.'/inc/catalog-prices-v14.php';
    $now = array_column(require FK_ROOT.'/inc/catalog.php', null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? ''; if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'];
    }
  }
  if($version < 16){   /* market-based prices, gentle tiers, cases cheaper than loose: only prices the owner hasn't changed */
    $was = require FK_ROOT.'/inc/prices-v15.php';
    $now = array_column($d['products'], null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? ''; if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'] ?? '';
      if($id === '30th-celebration-elite-trainer-box-case-10-ct') $s['products'][$i]['desc'] = strtr((string)($p['desc'] ?? ''), [
        'with the price per case falling sharply from six cases.'=>'at a lower price per box than buying ten loose.',
        '- Price per case drops from 6 cases'=>'- Lower price per box than ten loose boxes, and lower again from 2, 4 and 6 cases']);
    }
  }
  if($version < 17){   /* deeper bulk tiers (5/8/12/15% off) */
    $was = require FK_ROOT.'/inc/prices-v16.php';
    $now = array_column($d['products'], null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? ''; if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'] ?? '';
    }
  }
  if($version < 18){   /* case contents (the 30th Celebration UPC case: 2 Day + 2 Night) and case prices */
    $was = require FK_ROOT.'/inc/prices-v17.php';
    $now = array_column($d['products'], null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? '';
      if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'] ?? '';
      if(md5((string)($p['name'] ?? '')) === $was[$id][2]) $s['products'][$i]['name'] = $now[$id]['name'];
      if(md5((string)($p['desc'] ?? '')) === $was[$id][3]) $s['products'][$i]['desc'] = $now[$id]['desc'];
      if(!empty($now[$id]['pack']) && empty($p['pack'])) $s['products'][$i]['pack'] = $now[$id]['pack'];
      if($id === 'pokemon-30th-celebration-upc-factory-sealed-case-configuration' && md5((string)($p['name'] ?? '')) === $was[$id][2]) $s['products'][$i]['seo_title'] = $now[$id]['seo_title'];
    }
  }
  if($version < 19){   /* distributor-level prices: in print 60% of US retail, the rest 20% under market */
    $was = require FK_ROOT.'/inc/prices-v18.php';
    $now = array_column($d['products'], null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? '';
      if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'] ?? '';
    }
  }
  if($version < 20){   /* prices stepped up: in print 70-90% of US retail, the rest 10% under market, 2% under the cheapest competitor */
    $was = require FK_ROOT.'/inc/prices-v19.php';
    $now = array_column($d['products'], null, 'id');
    foreach($s['products'] ?? [] as $i=>$p){
      $id = $p['id'] ?? '';
      if(!isset($was[$id], $now[$id])) continue;
      if(md5(json_encode($p['ladder'] ?? [])) === $was[$id][0]) $s['products'][$i]['ladder'] = $now[$id]['ladder'];
      if(md5((string)($p['seo_desc'] ?? '')) === $was[$id][1]) $s['products'][$i]['seo_desc'] = $now[$id]['seo_desc'] ?? '';
    }
  }
  if($version < 21){   /* December 2026: products other shops carry that we didn't, and preorders (Flowing Fists, MEGA x MEGA Parade,
                          OP-20, PRB-03, Pokémon Day 2027); added once, so a product the owner deletes stays deleted */
    $have = array_column($s['products'] ?? [], 'id');
    foreach(require FK_ROOT.'/inc/catalog.php' as $p) if(($p['added'] ?? '') === '2026-12' && !in_array($p['id'], $have, true)) $s['products'][] = $p;
    foreach($d['sets'] ?? [] as $name=>$v) if(!isset($s['sets'][$name])) $s['sets'][$name] = $v;
    /* new buyer guides (Flowing Fists, 2027 release dates, Sword & Shield boxes, buying wholesale, resealed product, storage)
       and trust pages (authenticity, how our prices work, preorders, editorial policy); added only if the slug is free */
    $have = array_column($s['guides'] ?? [], 'slug');
    foreach($d['guides'] ?? [] as $g) if(($g['updated'] ?? '') === '2026-11-30' && !in_array($g['slug'], $have, true)) $s['guides'][] = $g;
    $have = array_column($s['pages'] ?? [], 'slug');
    foreach($d['pages'] ?? [] as $pg) if(in_array($pg['slug'] ?? '', ['authenticity', 'how-we-price', 'preorders', 'editorial-policy'], true) && !in_array($pg['slug'], $have, true)) $s['pages'][] = $pg;
  }
  if($version < 22){   /* the home page text covers English, Japanese and One Piece (only if the owner hasn't edited it) */
    if(md5((string)($s['settings']['home_intro'] ?? '')) === '76e319e98e72dcdacd0d5df186d32c51') $s['settings']['home_intro'] = $d['settings']['home_intro'];
  }
  if($version < 23){   /* December 2026: delivery times from Japan as carriers quote them, import charges estimated at checkout,
                          the delivery guarantee, the company behind the shop, and payment wording that suits any payment method */
    $m = &$s['shipping']['methods'];
    foreach(['standard'=>['3–6 working days', '5–10 working days', 'Japan Post EMS'], 'express'=>['1–2 working days', '2–5 working days', 'DHL or FedEx']] as $k=>[$was, $now, $carrier]){
      if(!isset($m[$k]) || !is_array($m[$k])) continue;
      if(($m[$k]['days'] ?? '') === $was) $m[$k]['days'] = $now;
      if(!isset($m[$k]['carrier'])) $m[$k]['carrier'] = $carrier;
    }
    unset($m);
    foreach(['legal_name'=>['Pokarumi', ''], 'address'=>['Japan', '']] as $k=>$was)
      if(in_array(trim((string)($s['settings'][$k] ?? '')), $was, true)) $s['settings'][$k] = $d['settings'][$k];
    $have = array_column($s['pages'] ?? [], 'slug');
    foreach($d['pages'] ?? [] as $pg) if(($pg['slug'] ?? '') === 'delivery-guarantee' && !in_array('delivery-guarantee', $have, true)){
      $at = array_search('authenticity', $have, true);
      array_splice($s['pages'], $at === false ? count($have) : $at + 1, 0, [$pg]);
    }
    $cut = [
      '2. **You pay.** Bitcoin is paid on your order page the moment you order. For other methods, we send payment details within {reply_hours} hours.'
        => '2. **You pay.** Depending on the method you choose, you pay on the next page or we email payment details and your invoice within {reply_hours} hours.',
      'Your order ships from Japan, so it clears customs in your country. Import duty, VAT/GST, sales tax and carrier clearance fees are **not included** in our prices or shipping, and are paid by the buyer. Your carrier collects them before or on delivery. US orders of any value can be charged import duty and carrier fees.'
        => 'Your order ships from Japan, so it clears customs in your country. Import duty, VAT/GST, sales tax and carrier clearance fees are **not included** in our prices or shipping, and are paid by the buyer, usually to the carrier on delivery.

**Checkout estimates them for you.** Pick your country and the order summary shows the import duty and VAT or GST you can expect, next to a link to that country\'s customs page. The rules for each country, with a worked example, are under [customs by country](page:shipping#customs-by-country).

**One exception: US parcels by {standard}.** On parcels with goods up to US$2,500 we prepay the US duty before dispatch and add it to your order, so nothing is collected on delivery. By {express}, or above US$2,500, the duty is collected in the usual way.',
      'Possibly. Import duty, taxes and carrier fees aren\'t included in our prices, and your carrier collects them before or on delivery.'
        => 'Usually, yes. Import duty, taxes and carrier fees aren\'t included in our prices: checkout shows an estimate for your country, and the carrier collects them on delivery. US parcels by {standard} with goods up to US$2,500 are the exception: we prepay the duty and add it to your order.',
      'We\'ll replace, credit or refund the damaged items and their shipping.'
        => 'Our [delivery guarantee](page:delivery-guarantee) covers it: you choose a replacement or a full refund of the damaged items, shipping included.',
      'If the carrier confirms it\'s lost, we\'ll reship your order or refund it in full.'
        => 'If the carrier confirms it\'s lost, our [delivery guarantee](page:delivery-guarantee) applies: we send a replacement package or refund your order in full, shipping included. You choose.',
      'Keep the parcel, the packing and the items, take photos, and email us within 7 days of delivery. We\'ll replace, credit or refund the damaged items.'
        => 'Keep the parcel, the packing and the items, take photos, and email us within 7 days of delivery. You choose a replacement or a full refund: see our [delivery guarantee](page:delivery-guarantee).',
      'Pay by Bitcoin straight from your wallet on the order page, or choose another method and we send payment details with your invoice within {reply_hours} hours. See [payment methods](page:payment).'
        => 'Choose how to pay at checkout: the methods offered depend on your country, and where a method needs them we send payment details with your invoice within {reply_hours} hours. See [payment methods](page:payment).',
      '3. Pay by Bitcoin on the next page, or get payment details by email.'
        => '3. Pay by the method you chose: on the next page, or with the payment details we email you.',
      'Orders ship directly from Japan with tracking: {standard} ({standard_days}) or {express} ({express_days}), priced by weight and shown at checkout. Orders over {free_ship} ship free with {standard}. Import duty and taxes are paid by the buyer. See [Shipping & customs](page:shipping).'
        => 'Orders ship directly from Japan with tracking: {standard} ({standard_days}) or {express} ({express_days}), priced by weight and shown at checkout. Orders over {free_ship} ship free with {standard}. Import duty and taxes are paid by the buyer, and checkout estimates them for your country. See [Shipping & customs](page:shipping).',
      'Yes. Everything ships from Japan to the USA with tracking. Choose Standard delivery (3–6 working days) or Express (1–2 working days) at checkout; shipping is priced by the weight of your order.'
        => 'Yes. Everything ships from Japan to the USA with tracking. Choose {standard} delivery by Japan Post EMS (usually 4–8 working days) or {express} by DHL or FedEx (usually 2–5 working days) at checkout; shipping is priced by the weight of your order.',
      'Choose a method at checkout. Bitcoin is paid on your order page straight after you order: scan the QR code, or copy the amount and address into your wallet. For other methods, we send the details to your email and phone within {reply_hours} hours, together with your invoice.'
        => 'Choose a method at checkout: the methods offered depend on your country. Some are paid on the next page straight after you order; for the others we email the payment details within {reply_hours} hours, together with your invoice. See our payment methods page for the current list.',
      'Possibly. US imports of any value can be charged import duty and carrier fees, which your carrier collects on delivery. These are not included in our prices.'
        => 'Yes: US duty on products of Japan comes to 12.5% of the declared value, and there\'s no duty-free allowance. By {standard} (Japan Post EMS), on parcels with goods up to US$2,500, we prepay the duty and add it to your order, so nothing is collected on delivery. By {express}, the carrier collects the duty and its fee on delivery. Checkout shows the figure before you order.',
      'Email us within 7 days of delivery with your order reference and photos. If an item is damaged, missing or wrong, we send a replacement or refund it, shipping included. Our Returns page has the details.'
        => 'Email us within 7 days of delivery with your order reference and photos. If an item is damaged, missing or wrong, you choose: a replacement or a full refund, shipping included. Our delivery guarantee page has the details.',
      'Orders ship from Japan with tracking, and shipping is calculated at checkout. Orders over {free_ship} (goods total) ship free with Standard delivery. Import duty, taxes and carrier fees charged on delivery are the buyer\'s responsibility. See [Shipping & customs](page:shipping).'
        => 'Orders ship from Japan with tracking, and shipping is calculated at checkout. Orders over {free_ship} (goods total) ship free with Standard delivery. Import duty, taxes and carrier fees are the buyer\'s responsibility: checkout shows an estimate, and the carrier usually collects them on delivery. The exception is US parcels by {standard} with goods up to US$2,500, where we prepay the US duty and add it to your order. See [Shipping & customs](page:shipping).',
      'Report damage, shortages or wrong items within seven days of delivery. Returns, refunds and cancellations follow our [returns policy](page:returns).'
        => 'Report damage, shortages or wrong items within seven days of delivery. Lost, damaged and short deliveries are covered by our [delivery guarantee](page:delivery-guarantee): a replacement or a full refund, your choice. Returns, refunds and cancellations follow our [returns policy](page:returns).',
      '**Bitcoin** is paid from your order page, straight after you order, to the wallet address shown there. The BTC amount is fixed for a limited time and renewed at the current rate if it runs out before you pay; send the exact amount shown. For **other methods**, we send payment details within {reply_hours} hours: always quote your order reference, and check payment details against our email from {email}. We never ask for card details, passwords or wallet keys.'
        => 'The payment methods offered at checkout depend on your country and can change; the current list is on our [payment methods](page:payment) page. Some methods are paid on the order page straight after you order, at the amount shown there; for the others we send payment details within {reply_hours} hours. Always quote your order reference, and check payment details against our email from {email}. We never ask for card details, passwords or wallet keys.'];
    foreach($cut as $a=>$b) $cut[str_replace("\n", "\r\n", $a)] = str_replace("\n", "\r\n", $b);
    foreach(['settings', 'pages', 'guides', 'faqs'] as $k)
      if(isset($s[$k]) && is_array($s[$k])) array_walk_recursive($s[$k], function(&$v) use($cut){ if(is_string($v)) $v = strtr($v, $cut); });
  }
  if($version < 24){   /* December 2026: no rendered pictures. Earlier installs copied two rendered images of the 30th Celebration
       Elite Trainer Box into its product photos; take them off, with their small copies, but only while they are
       still exactly those files (a photo the owner uploaded in their place is kept) */
    $renders = ['fd217562424425fbfcfceea2bf6a4b1e', '79bfa822d4b638c7baabdcff455d4e65', '212bccf7752fe4de22f5b953603c527b'];
    /* the rendered pictures themselves, which an update leaves behind on the server */
    foreach(['elite-trainer-box', 'elite-trainer-box-contents', 'booster-pack'] as $n){
      $f = FK_ROOT."/assets/site/pokemon-30th-celebration-{$n}.webp";
      if(is_file($f) && in_array(md5_file($f), $renders, true)) @unlink($f);
    }
    foreach(['', '-2'] as $suffix){
      $f = FK_ROOT."/assets/products/30th-celebration-elite-trainer-box{$suffix}.webp";
      if(!is_file($f) || !in_array(md5_file($f), $renders, true)) continue;
      $tag = substr(md5(filesize($f).'-'.filemtime($f)), 0, 8);
      foreach(glob(FK_ROOT."/assets/products/thumbs/30th-celebration-elite-trainer-box{$suffix}-*-{$tag}.webp") ?: [] as $t) @unlink($t);
      @unlink($f);
    }
    /* and the small copies the home page made of the rendered pictures it used to show */
    foreach(['booster-pack', 'elite-trainer-box', 'elite-trainer-box-contents'] as $n)
      foreach(glob(FK_ROOT."/assets/products/thumbs/pokemon-30th-celebration-{$n}-600-*.webp") ?: [] as $t) @unlink($t);
  }
  if($version < 25){   /* late December 2026: new releases and Japanese editions (One Piece DP-13, GC-2026, Illustration Boxes,
                          Japanese ST-37, ST-38, EB-06, OP-19, PEB-01 and 4th Anniversary Set; Flowing Fists packs and blisters;
                          Wonderful Waters tins; Valentine's Box; Japanese ex★ sets and Battle Start Decks). Added once, so a
                          product the owner deletes stays deleted; with them the new ex★ series and its sets */
    $have = array_column($s['products'] ?? [], 'id');
    foreach(require FK_ROOT.'/inc/catalog.php' as $p) if(($p['added'] ?? '') === '2026-12b' && !in_array($p['id'], $have, true)) $s['products'][] = $p;
    foreach($d['series'] ?? [] as $k=>$v) if(!isset($s['series'][$k])) $s['series'][$k] = $v;
    foreach($d['sets'] ?? [] as $name=>$v) if(!isset($s['sets'][$name])) $s['sets'][$name] = $v;
  }
  if($version < 26){   /* product photos: the shop ships a photo for most products in assets/starter-photos. Each one is
       copied in as the product's first photo, once, and only for a product that has no photo yet, so photos the owner
       uploaded are never touched. From then on they are ordinary photos: replace, remove or add more in Products. */
    $t0 = microtime(true);
    foreach($s['products'] ?? [] as $p){
      $id = (string)($p['id'] ?? '');
      $src = FK_ROOT."/assets/starter-photos/{$id}.webp";
      if($id === '' || !is_file($src) || photos($id)) continue;
      if(!is_dir(FK_ROOT.'/assets/products')) @mkdir(FK_ROOT.'/assets/products', 0755, true);
      if(!@copy($src, FK_ROOT."/assets/products/{$id}.webp")) continue;
      if(microtime(true) - $t0 < 5) thumb("assets/products/{$id}.webp");   /* small copies now while there's time; the rest on first view */
    }
  }
  if($version < 27){   /* new wording throughout: products, categories, collections, series, sets, pages, guides, FAQs, the
       home page and shipping text and each country's customs notes. A text is replaced only while it is still exactly
       the wording the shop shipped with (inc/copy-v26.php holds its md5), so anything the owner edited stays as it is */
    $old = @include FK_ROOT.'/inc/copy-v26.php';
    if(is_array($old)){
      $same = function($v, $h){ return is_string($v) && md5($v) === $h; };
      foreach($old['settings'] ?? [] as $k=>$h)
        if(isset($d['settings'][$k]) && $same($s['settings'][$k] ?? null, $h)) $s['settings'][$k] = $d['settings'][$k];
      foreach(['categories', 'series', 'sets'] as $sec)
        foreach($old[$sec] ?? [] as $key=>$f)
          foreach($f as $k=>$h)
            if(isset($d[$sec][$key][$k], $s[$sec][$key]) && is_array($s[$sec][$key]) && $same($s[$sec][$key][$k] ?? null, $h)) $s[$sec][$key][$k] = $d[$sec][$key][$k];
      foreach(['collections'=>'slug', 'guides'=>'slug', 'pages'=>'slug', 'products'=>'id'] as $sec=>$by){
        $new = [];
        foreach($d[$sec] ?? [] as $x) if(isset($x[$by])) $new[(string)$x[$by]] = $x;
        foreach($s[$sec] ?? [] as $i=>$x){
          $f = $old[$sec][(string)($x[$by] ?? '')] ?? null;
          if(!$f) continue;
          foreach($f as $k=>$h)
            if(isset($new[(string)$x[$by]][$k]) && $same($x[$k] ?? '', $h)) $s[$sec][$i][$k] = $new[(string)$x[$by]][$k];
        }
      }
      foreach($s['faqs'] ?? [] as $i=>$f){
        $j = is_array($f) && count($f) === 2 ? ($old['faqs'][md5($f[0]."\n".$f[1])] ?? null) : null;
        if($j !== null && isset($d['faqs'][$j])) $s['faqs'][$i] = $d['faqs'][$j];
      }
      foreach($old['customs'] ?? [] as $cc=>$f)
        foreach($f as $k=>$h)
          if(isset($d['customs']['rules'][$cc][$k], $s['customs']['rules'][$cc]) && $same($s['customs']['rules'][$cc][$k] ?? '', $h)) $s['customs']['rules'][$cc][$k] = $d['customs']['rules'][$cc][$k];
    }
  }
  if($version < 28){   /* December 2026: 15 more sealed products (Japanese One Piece OP-13 to OP-17 and EB-03, Prismatic Evolutions
                          and Ascended Heroes mini tins, the 2025 World Championships Deck, Japanese special and starter
                          decks, and the 2025 Pokémon Center Fukuoka, Tohoku and Hiroshima boxes). Added once, so a product
                          the owner deletes stays deleted */
    $have = array_column($s['products'] ?? [], 'id');
    foreach(require FK_ROOT.'/inc/catalog.php' as $p) if(($p['added'] ?? '') === '2026-12c' && !in_array($p['id'], $have, true)) $s['products'][] = $p;
    $t0 = microtime(true);   /* their starter photos, the same way as content update 26: only where the product has no photo yet */
    foreach($s['products'] as $p){
      $id = (string)($p['id'] ?? '');
      if(($p['added'] ?? '') !== '2026-12c' || $id === '' || photos($id)) continue;
      $src = FK_ROOT."/assets/starter-photos/{$id}.webp";
      if(!is_file($src)) continue;
      if(!is_dir(FK_ROOT.'/assets/products')) @mkdir(FK_ROOT.'/assets/products', 0755, true);
      if(@copy($src, FK_ROOT."/assets/products/{$id}.webp") && microtime(true) - $t0 < 5) thumb("assets/products/{$id}.webp");
    }
  }
  if($version < 29){   /* December 2026: the single-card range. About 9,500 single and PSA-graded Pokémon and One Piece cards,
                          45 more sealed products (Japanese and English booster packs, Pokémon Center Japan boxes, accessories),
                          and the sets those cards belong to. Added once: a product or set the owner deletes stays deleted */
    $have = array_flip(array_column($s['products'] ?? [], 'id'));
    foreach(require FK_ROOT.'/inc/cards.php' as $p) if(!isset($have[$p['id']])) $s['products'][] = $p;
    $add = require FK_ROOT.'/inc/cards-sets.php';
    foreach($add['series'] as $k=>$v) if(!isset($s['series'][$k])) $s['series'][$k] = $v;
    foreach($add['sets'] as $k=>$v) if(!isset($s['sets'][$k])) $s['sets'][$k] = $v;
    /* their photos: linked rather than copied where the host allows it, so thousands of card pictures don't take the
       disk space twice. A linked photo is an ordinary photo all the same: replace or remove it in Products */
    /* their photos are read straight from assets/catalog-photos (see photos()), so nothing is copied */
    /* the 151 set page described only a box and one card; it now lists the whole set. Replaced only if unedited */
    if(md5((string)($s['sets']['151']['intro'] ?? '')) === '39df16218432414346c94b4fd2fca714' && isset($d['sets']['151']['intro'])) $s['sets']['151']['intro'] = $d['sets']['151']['intro'];
  }
  if($version < 30){   /* December 2026: shop wording rewritten (home, categories, the 30th Celebration set, collections, About, FAQ), replaced only where still the old default */
    foreach(array (
      'strip_text' => '76df2616d0259342da3fa2aedbb4aa01',
      'hero_title' => '102ad57251cade7b1bd54d07815d8691',
      'hero_lede' => 'cfa0d3d3d233fa9a9ffa05451ea4a0fe',
      'footer_blurb' => 'c333d478787df963b327f529cfb7dc5f',
      'home_seo_title' => '34a19d92979d5f3c19ebfcb521314f0a',
      'home_seo_desc' => '79239c3ee122b1a182cb5627a1a80024',
      'home_intro' => '4453a028244a90982879a3cbeb055dff',
    ) as $k_=>$m_) if(isset($d['settings'][$k_]) && md5((string)($s['settings'][$k_] ?? '')) === $m_) $s['settings'][$k_] = $d['settings'][$k_];
    foreach(array (
      'boxes' => 
      array (
        'seo_title' => 'e534f048485aaf9d3e56d031d7040d08',
        'seo_desc' => 'b97951cee6d7abb87d3ae708a215e38d',
      ),
      'etb' => 
      array (
        'seo_title' => '25a8b7723ba1a99175dce4cc7032abcf',
        'seo_desc' => '649f5fe73f5e00ddc6ab709668e81de2',
      ),
      'singles' => 
      array (
        'seo_title' => '2fef5a2f28d7e7e782d3391e7a136884',
        'seo_desc' => '6a0e9b3a95b6438bcec9ca6e46be7e8b',
      ),
      'accessories' => 
      array (
        'seo_title' => '217a7f3a433682847108ad7b97126de3',
        'seo_desc' => '2ab63da1adb80ea7d02a4a6aac3a5a00',
      ),
      'onepiece' => 
      array (
        'seo_title' => '40ecf65a8bf446ae3c80267527bfe036',
        'seo_desc' => 'e891893fae55003d94e8db381df41c3d',
      ),
    ) as $c_=>$fs_) foreach($fs_ as $f_=>$m_) if(isset($s['categories'][$c_], $d['categories'][$c_][$f_]) && md5((string)($s['categories'][$c_][$f_] ?? '')) === $m_) $s['categories'][$c_][$f_] = $d['categories'][$c_][$f_];
    foreach(array (
      '30th Celebration' => 
      array (
        'seo_title' => 'd41d8cd98f00b204e9800998ecf8427e',
        'seo_desc' => 'd41d8cd98f00b204e9800998ecf8427e',
      ),
    ) as $k_=>$fs_) foreach($fs_ as $f_=>$m_) if(isset($s['sets'][$k_], $d['sets'][$k_][$f_]) && md5((string)($s['sets'][$k_][$f_] ?? '')) === $m_) $s['sets'][$k_][$f_] = $d['sets'][$k_][$f_];
    $dc_ = array_column($d['collections'], null, 'slug');
    foreach(array (
      'psa-graded-pokemon-cards' => 
      array (
        'seo_title' => '70c5fb390454d5f6eb86314c5291300d',
      ),
    ) as $slug_=>$fs_) foreach($s['collections'] ?? [] as $i_=>$c_) if(($c_['slug'] ?? '') === $slug_) foreach($fs_ as $f_=>$m_) if(isset($dc_[$slug_][$f_]) && md5((string)($c_[$f_] ?? '')) === $m_) $s['collections'][$i_][$f_] = $dc_[$slug_][$f_];
    $dp_ = array_column($d['pages'], null, 'slug');
    foreach(array (
      'about' => 'c4af50ccafc7a01529b01d73fd767d46',
    ) as $slug_=>$m_) foreach($s['pages'] ?? [] as $i_=>$p_) if(($p_['slug'] ?? '') === $slug_ && isset($dp_[$slug_]) && md5(json_encode([$p_['title'] ?? '', $p_['seo_title'] ?? '', $p_['seo_desc'] ?? '', $p_['body'] ?? ''])) === $m_) $s['pages'][$i_] = $dp_[$slug_];
    $dq_ = array_column($d['faqs'], 1, 0);
    foreach(array (
      'Is an Elite Trainer Box English or Japanese?' => '156016ceb393b85f9449dc03ceb0f8a5',
    ) as $q_=>$m_) foreach($s['faqs'] ?? [] as $i_=>$f_) if(($f_[0] ?? '') === $q_ && md5((string)($f_[1] ?? '')) === $m_ && isset($dq_[$q_])) $s['faqs'][$i_][1] = $dq_[$q_];
    $have_ = array_column($s['faqs'] ?? [], 0);
    foreach(array_reverse(array (
  0 => 5,
  1 => 6,
)) as $i_) if(!in_array($d['faqs'][$i_][0], $have_, true)) array_splice($s['faqs'], min($i_, count($s['faqs'] ?? [])), 0, [$d['faqs'][$i_]]);
  }
  if($version < 31){   /* December 2026: the home page intro rewritten, replaced only where still the old default */
    foreach(['hero_title'=>['a618ddcb772c81e67687f506abfae4ad', '7159e629d853cc5970ed9954b9660bd8'], 'hero_lede'=>['226d9b2b0b487b25d26305edaa75ff6a']] as $k_=>$ms_)
      if(isset($d['settings'][$k_]) && in_array(md5((string)($s['settings'][$k_] ?? '')), $ms_, true)) $s['settings'][$k_] = $d['settings'][$k_];
  }
  $s['settings']['content_version'] = CONTENT_VERSION;
  return $s;
}

/* keeps the last 30 versions in data/backups/ */
function store_save($s){
  $cur = data_file('store');
  if(is_file($cur)){
    $dir = data_dir().'/backups';
    if(!is_dir($dir)) @mkdir($dir, 0755, true);
    @copy($cur, $dir.'/store-'.date('Ymd-His').'-'.bin2hex(random_bytes(2)).'.php');
    $old = glob($dir.'/store-*.php') ?: [];
    sort($old);
    foreach(array_slice($old, 0, max(0, count($old) - 30)) as $f) @unlink($f);
  }
  return data_write('store', $s);
}

/* ---------------- products ---------------- */
function photo_slots(){ return ['', '-2', '-3', '-4']; }

/* the POKARUMI logo files (assets/logo-mark.svg, assets/wordmark.svg) inlined into a page, with the
   gradient id made unique per copy; '' when the shop runs under another name or the file is missing */
function brand_svg($name, $class, $uid=''){
  global $STORE;
  if(strcasecmp((string)($STORE['settings']['brand'] ?? ''), 'POKARUMI') !== 0) return '';
  $svg = @file_get_contents(FK_ROOT.'/assets/'.$name.'.svg');
  if(!is_string($svg) || strpos($svg, '<svg') === false) return '';
  $svg = preg_replace('#<title>.*?</title>#s', '', $svg);
  if($uid !== '') $svg = str_replace(['id="mbg"', 'url(#mbg)'], ['id="'.$uid.'"', 'url(#'.$uid.')'], $svg);
  return str_replace(['<svg xmlns="http://www.w3.org/2000/svg" ', "\n"], ['<svg class="'.$class.'" aria-hidden="true" focusable="false" ', ''], $svg);
}

/* a product's photos, in slot order. The folder is listed once per request (a shop with thousands of products
   would otherwise check four slots × four file types for every card shown); photos(null) forgets the list after
   photos were added or removed. */
function photos($id){
  static $have = null, $cards = null;
  if($id === null){ $have = $cards = null; return []; }
  if($have === null){
    $have = [];
    foreach(@scandir(FK_ROOT.'/assets/products') ?: [] as $f) $have[$f] = true;
  }
  $out = [];
  foreach(photo_slots() as $suffix){
    foreach(['jpg','jpeg','png','webp'] as $ext){
      if(isset($have["{$id}{$suffix}.{$ext}"])){ $out[] = "assets/products/{$id}{$suffix}.{$ext}"; break; }
    }
  }
  /* a product with no photo of its own shows the one that came with the shop's catalogue (assets/catalog-photos); a photo
     added in Products takes its place */
  if(!$out){
    if($cards === null){ $cards = []; foreach(@scandir(FK_ROOT.'/assets/catalog-photos') ?: [] as $f) $cards[$f] = true; }
    if(isset($cards["{$id}.webp"])) $out[] = "assets/catalog-photos/{$id}.webp";
  }
  return $out;
}

/* Shrinks photos over $max px (phone photos are often 4000px and several MB) and turns
   sideways phone JPEGs upright. Needs GD; skipped quietly without it, or when the host's
   memory limit is too small to open the image. */
function shrink_image($file, $max=1600){
  $i = @getimagesize($file);
  if(!$i || !function_exists('imagecreatetruecolor')) return;
  $type = $i[2];
  $orient = ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) ? (int)(@exif_read_data($file)['Orientation'] ?? 1) : 1;
  if(max($i[0], $i[1]) <= $max && !in_array($orient, [3,6,8], true)) return;
  $load = [IMAGETYPE_JPEG=>'imagecreatefromjpeg', IMAGETYPE_PNG=>'imagecreatefrompng', IMAGETYPE_WEBP=>'imagecreatefromwebp'][$type] ?? '';
  if(!$load || !function_exists($load)) return;
  $limit = ini_get('memory_limit');
  $bytes = (int)$limit * (['g'=>1073741824, 'm'=>1048576, 'k'=>1024][strtolower(substr($limit, -1))] ?? 1);
  if($bytes > 0 && memory_get_usage() + $i[0] * $i[1] * 5 * 2 > $bytes) return;
  $src = @$load($file);
  if(!$src) return;
  if($orient === 3) $src = imagerotate($src, 180, 0);
  if($orient === 6) $src = imagerotate($src, -90, 0);
  if($orient === 8) $src = imagerotate($src, 90, 0);
  $w0 = imagesx($src); $h0 = imagesy($src);
  $r = min(1, $max / max($w0, $h0)); $w = (int)round($w0 * $r); $h = (int)round($h0 * $r);
  $dst = imagecreatetruecolor($w, $h);
  if($type !== IMAGETYPE_JPEG){ imagealphablending($dst, false); imagesavealpha($dst, true); }
  imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $w0, $h0);
  if($type === IMAGETYPE_JPEG) imagejpeg($dst, $file, 85);
  elseif($type === IMAGETYPE_PNG) imagepng($dst, $file, 6);
  elseif(function_exists('imagewebp')) imagewebp($dst, $file, 85);
  if(PHP_VERSION_ID < 80000){ imagedestroy($src); imagedestroy($dst); }   /* freed automatically since PHP 8 */
}

/* A $w-px copy of a product photo for grids and thumbnails, made once and kept in assets/products/thumbs.
   The name carries the source's size+date, so a replaced photo never shows a stale copy. Without GD, the full photo. */
function thumb($rel, $w=600){
  $src = FK_ROOT.'/'.$rel;
  if(!function_exists('imagecreatetruecolor') || !is_file($src)) return $rel;
  if(($sz = @getimagesize($src)) && $sz[0] <= $w && $sz[1] <= $w * 1.5) return $rel;   /* already small: no second copy */
  $tag = substr(md5(filesize($src).'-'.filemtime($src)), 0, 8);
  $t = 'assets/products/thumbs/'.pathinfo($rel, PATHINFO_FILENAME)."-$w-$tag.".pathinfo($rel, PATHINFO_EXTENSION);
  if(is_file(FK_ROOT.'/'.$t)) return $t;
  $dir = FK_ROOT.'/assets/products/thumbs';
  if(!is_dir($dir) && !@mkdir($dir, 0755, true)) return $rel;
  if(!@copy($src, FK_ROOT.'/'.$t)) return $rel;
  shrink_image(FK_ROOT.'/'.$t, $w);
  return $t;
}

/* <img> with a small copy for phones and grids, the full photo for large screens, and fixed
   dimensions so nothing jumps while loading. $lcp = the page's main image (load it first). */
function img_tag($rel, $alt, $sizes='(max-width:520px) 100vw, (max-width:1040px) 50vw, 300px', $lcp=false){
  $small = thumb($rel);
  $v = '?v='.@filemtime(FK_ROOT.'/'.$rel);
  $dim = @getimagesize(FK_ROOT.'/'.$small) ?: [600, 600];
  $srcset = $small !== $rel ? ' srcset="'.h($small).' '.$dim[0].'w, '.h($rel.$v).' '.(@getimagesize(FK_ROOT.'/'.$rel)[0] ?: 1600).'w" sizes="'.h($sizes).'"' : '';
  return '<img src="'.h($small === $rel ? $rel.$v : $small).'"'.$srcset.' width="'.(int)$dim[0].'" height="'.(int)$dim[1].'" alt="'.h($alt).'"'
       .($lcp ? ' fetchpriority="high">' : ' loading="lazy" decoding="async">');   /* the main image paints as soon as it arrives */
}

function slugify($s){
  $s = strtolower(strtr(trim((string)$s), ['é'=>'e','è'=>'e','ê'=>'e','É'=>'e','á'=>'a','à'=>'a','ä'=>'a','ó'=>'o','ö'=>'o','ú'=>'u','ü'=>'u','í'=>'i','ñ'=>'n','—'=>'-','–'=>'-']));
  return trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-');
}

/* ---------------- shipping ---------------- */
function ship_zone($store, $country){
  foreach($store['shipping']['zones'] as $z){
    if(in_array($country, $z['countries'], true)) return $z;
  }
  return ['name'=>'Rest of world', 'countries'=>[]] + $store['shipping']['rest'];
}

const SHIP_METHODS = ['standard', 'express'];

/* delivery options shown at checkout, with their names and delivery times */
function ship_methods($store){
  $m = $store['shipping']['methods'] ?? [];
  return ['standard'=>($m['standard'] ?? []) + ['label'=>'Standard', 'days'=>'5–10 working days', 'carrier'=>'Japan Post EMS'],
          'express' =>($m['express'] ?? [])  + ['label'=>'Express',  'days'=>'2–5 working days', 'carrier'=>'DHL or FedEx']];
}

/* a zone's rates per method (older data had one flat rate: that becomes Standard, Express is double) */
function zone_rates($z){
  $std = $z['standard'] ?? ['base'=>(float)($z['base'] ?? 0), 'per_kg'=>(float)($z['per_kg'] ?? 0)];
  $exp = $z['express'] ?? ['base'=>$std['base'] * 2, 'per_kg'=>$std['per_kg'] * 2];
  return ['standard'=>$std, 'express'=>$exp];
}

/* USD: the zone's per-order price + per-kg price × order weight, rounded up to a whole dollar.
   Pass the goods total to apply free shipping: Standard becomes free and Express costs only the difference. */
function shipping_usd($store, $country, $kg, $method='standard', $goods=null){
  $z = zone_rates(ship_zone($store, $country));
  $price = function($m) use($z, $kg, $store){
    $v = round((float)$z[$m]['base'] + (float)$z[$m]['per_kg'] * $kg, 2);
    return empty($store['shipping']['round_up']) ? $v : ceil($v);
  };
  $m = $method === 'express' ? 'express' : 'standard';
  if($goods !== null && free_shipping($store, $goods)) return $m === 'express' ? max(0, round($price('express') - $price('standard'), 2)) : 0;
  return $price($m);
}

/* free Standard shipping once the goods total reaches this (USD; 0 = off) */
function free_ship_usd($store){ return max(0, (float)($store['settings']['free_ship_usd'] ?? 0)); }
function free_shipping($store, $goods){ $t = free_ship_usd($store); return $t > 0 && round($goods, 2) >= $t; }

/* "3–6 working days" → [3, 6], for Google's delivery-time data */
function ship_day_range($days){ return preg_match('/(\d+)\D+(\d+)/', (string)$days, $m) ? [(int)$m[1], (int)$m[2]] : [5, 10]; }

/* ---------------- email ---------------- */
/* =?UTF-8?B?…?= so names like “Pokémon” and dashes survive in subjects and sender names */
function mail_header($s){ return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?'.base64_encode($s).'?=' : $s; }

/* UTF-8 plain-text mail from the shop address. With an SMTP server set in Admin → Settings → Email
   (e.g. your mailbox provider), mail goes out through it and lands in inboxes more reliably;
   otherwise PHP's mail() is used, with the envelope sender (-f) set to the shop address so SPF
   checks line up (hosts that refuse -f get a second try without it). */
function shop_mail($to, $subject, $body, $reply_to=''){
  $cfg = $GLOBALS['STORE']['settings'];
  $from = filter_var($cfg['email'], FILTER_VALIDATE_EMAIL) ? $cfg['email'] : $cfg['order_email'];
  $headers = array_values(array_filter([
    'From: '.mail_header($cfg['brand']).' <'.$from.'>',
    $reply_to ? 'Reply-To: '.$reply_to : '',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: quoted-printable',
  ]));
  $subject = mail_header($subject);
  $body = quoted_printable_encode(str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body)));   /* real line breaks, not =0A */
  $GLOBALS['FK_MAIL_ERROR'] = '';
  if(trim($cfg['smtp_host'] ?? '') !== '') return smtp_send($cfg, $from, $to, $subject, $body, $headers);
  $ok = @mail($to, $subject, $body, implode("\r\n", $headers), '-f'.$from) || @mail($to, $subject, $body, implode("\r\n", $headers));
  if(!$ok) $GLOBALS['FK_MAIL_ERROR'] = 'PHP mail() failed: the host may not allow sending mail from PHP. Set an SMTP server in Settings → Email.';
  return $ok;
}

/* a small SMTP client: SSL (port 465) or STARTTLS (587), AUTH PLAIN/LOGIN, certificate checked */
function smtp_send($cfg, $from, $to, $subject, $body, $headers){
  $host = trim($cfg['smtp_host']); $secure = $cfg['smtp_secure'] ?? 'tls';
  $port = (int)($cfg['smtp_port'] ?? 0) ?: ($secure === 'ssl' ? 465 : 587);
  $ctx = stream_context_create(['ssl'=>['verify_peer'=>true, 'verify_peer_name'=>true, 'peer_name'=>$host, 'SNI_enabled'=>true]]);
  $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://').$host.':'.$port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
  if(!$fp){ $GLOBALS['FK_MAIL_ERROR'] = "Couldn’t connect to $host:$port ($errstr)."; error_log('shop smtp: '.$GLOBALS['FK_MAIL_ERROR']); return false; }
  stream_set_timeout($fp, 20);
  $talk = function($line, $want) use($fp){
    if($line !== null) fwrite($fp, $line."\r\n");
    $reply = '';
    while(($l = fgets($fp, 2048)) !== false){ $reply .= $l; if(strlen($l) < 4 || $l[3] !== '-') break; }
    if(!in_array((int)substr($reply, 0, 3), (array)$want, true)) throw new RuntimeException(trim($reply) ?: 'no answer from the server');
    return $reply;
  };
  $me = preg_replace('/[^a-z0-9.-]/i', '', parse_url($cfg['domain'] ?? '', PHP_URL_HOST) ?: 'localhost');
  try {
    $talk(null, 220);
    $caps = $talk("EHLO $me", 250);
    if($secure === 'tls'){
      $talk('STARTTLS', 220);
      $method = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0);
      if(!@stream_socket_enable_crypto($fp, true, $method)) throw new RuntimeException('STARTTLS failed (certificate or TLS version)');
      $caps = $talk("EHLO $me", 250);
    }
    if(($cfg['smtp_user'] ?? '') !== ''){
      if(preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $caps)) $talk('AUTH PLAIN '.base64_encode("\0".$cfg['smtp_user']."\0".($cfg['smtp_pass'] ?? '')), 235);
      else { $talk('AUTH LOGIN', 334); $talk(base64_encode($cfg['smtp_user']), 334); $talk(base64_encode($cfg['smtp_pass'] ?? ''), 235); }
    }
    $talk("MAIL FROM:<$from>", 250);
    $talk("RCPT TO:<$to>", [250, 251]);
    $talk('DATA', 354);
    $msg = implode("\r\n", array_merge(['Date: '.date('r'), 'Message-ID: <'.bin2hex(random_bytes(12)).'@'.$me.'>', "To: <$to>", "Subject: $subject"], $headers))
         ."\r\n\r\n".preg_replace("/\r?\n/", "\r\n", $body);
    fwrite($fp, preg_replace('/^\./m', '..', $msg)."\r\n.\r\n");
    $talk(null, 250);
    try { $talk('QUIT', 221); } catch(RuntimeException $e){}
    fclose($fp);
    return true;
  } catch(RuntimeException $e){
    $GLOBALS['FK_MAIL_ERROR'] = "The mail server said: ".$e->getMessage();
    error_log('shop smtp: '.$GLOBALS['FK_MAIL_ERROR']);
    @fclose($fp);
    return false;
  }
}

/* ---------------- orders (data/orders/{ref}.php) ---------------- */
/* a random key made on first use, for links that only the customer should be able to open */
function site_secret(){
  $s = data_read('secret');
  if(empty($s['key'])){ $s = ['key'=>bin2hex(random_bytes(32))]; data_write('secret', $s); }
  return $s['key'];
}
/* the key in a customer's payment link, so order pages can't be opened by guessing references */
function order_key($ref){ return substr(hash_hmac('sha256', 'order|'.$ref, site_secret()), 0, 24); }
function order_key_ok($ref, $k){ return valid_ref($ref) && is_string($k) && hash_equals(order_key($ref), $k); }

function valid_ref($ref){ return is_string($ref) && preg_match('/^[FP][KR]-\d{2}-[A-F0-9]{5}$/', $ref); }   /* PR-…; PK- and FK- from earlier versions */

function new_order_ref(){
  do { $ref = 'PR-'.date('y').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)); }
  while(is_file(data_file('orders/'.$ref)));
  return $ref;
}

function order_save($order){ return valid_ref($order['ref'] ?? '') && data_write('orders/'.$order['ref'], $order); }
function order_load($ref){ return valid_ref($ref) ? data_read('orders/'.$ref) : null; }

function orders_all(){
  $out = [];
  foreach(array_merge(glob(data_dir().'/orders/PR-*.php') ?: [], glob(data_dir().'/orders/PK-*.php') ?: [], glob(data_dir().'/orders/FK-*.php') ?: []) as $f){
    $o = order_load(basename($f, '.php'));
    if($o) $out[] = $o;
  }
  usort($out, fn($a, $b) => strcmp($b['time_iso'] ?? '', $a['time_iso'] ?? ''));
  return $out;
}

/* ---------------- Track an order ---------------- */
const CARRIERS = ['jp'=>'Japan Post', 'dhl'=>'DHL Express', 'fedex'=>'FedEx'];

/* The parcels on an order: each tracking number with its carrier and the link to that carrier's own tracking page.
   The carrier picked in the admin wins; otherwise it is worked out from the number. An unknown format gets no link. */
function order_parcels($o){
  $out = [];
  foreach(preg_split('/[,;\r\n]+/', (string)($o['tracking'] ?? '')) as $raw){
    $no = strtoupper(preg_replace('/[\s-]+/', '', $raw));
    if($no === '') continue;
    $c = $o['carrier'] ?? '';
    if(!isset(CARRIERS[$c])) $c = preg_match('/^[A-Z]{2}\d{9}JP$/', $no) ? 'jp'
      : (preg_match('/^(\d{10}|JJ?D\d{10,})$/', $no) ? 'dhl' : (preg_match('/^(\d{12}|\d{15})$/', $no) ? 'fedex' : ''));
    $q = rawurlencode($no);
    $out[] = ['no'=>$no, 'carrier'=>CARRIERS[$c] ?? '', 'link'=>[
      'jp'    => 'https://trackings.post.japanpost.jp/services/srv/search/direct?locale=en&reqCodeNo1='.$q,
      'dhl'   => 'https://www.dhl.com/global-en/home/tracking/tracking-express.html?submit=1&tracking-id='.$q,
      'fedex' => 'https://www.fedex.com/fedextrack/?trknbr='.$q][$c] ?? ''];
  }
  return $out;
}

/* What the customer sees: a headline, one line of explanation and four steps (ok = done, now = in progress, '' = to come).
   Only dates the shop has recorded are shown. */
function track_view($o, $email, $hours){
  $st = $o['status'] ?? 'new'; $btc = !empty($o['btc']) ? btc_state($o) : ''; $at = $o['status_at'] ?? [];
  $day = fn($t)=>$t && ($t = is_int($t) ? $t : strtotime($t)) ? gmdate('j F Y', $t) : '';
  if($st === 'cancelled') return ['title'=>'This order was cancelled', 'text'=>"If you weren’t expecting this, email $email and we’ll look into it.", 'steps'=>[], 'pay'=>false];
  $shipped = $st === 'shipped';
  $paid = $shipped || $st === 'paid' || $btc === 'confirmed';
  $payday = $day($at['paid'] ?? ($o['btc']['seen_at'] ?? ''));
  if($shipped)                 [$title, $text] = ['Your order is on its way', order_parcels($o) ? 'It has left Japan. Follow it with the carrier below.' : "It has left Japan. If you haven’t had your tracking number by email yet, write to $email."];
  elseif($paid)                [$title, $text] = ['We’re packing your order', "Your payment is in. Orders leave Japan within $hours hours of payment, and your tracking number will appear here."];
  elseif($btc === 'seen')      [$title, $text] = ['Your payment is confirming', 'We can see your Bitcoin payment. We’ll start packing once the network confirms it, usually within an hour.'];
  elseif($btc === 'reported')  [$title, $text] = ['We’re checking your payment', 'You told us you’ve paid. We’ll update this page when your payment shows on the Bitcoin network.'];
  elseif($btc === 'short')     [$title, $text] = ['Your payment was less than the total', "Email $email and we’ll help you complete it."];
  elseif($btc === 'awaiting')  [$title, $text] = ['Waiting for your payment', 'Your payment page has the amount and address. We pack your order once the payment is confirmed.'];
  else                         [$title, $text] = ['Waiting for your payment', "Payment details are sent to your email. Quote {$o['ref']} when you pay."];
  return ['title'=>$title, 'text'=>$text, 'pay'=>in_array($btc, ['awaiting', 'reported', 'seen'], true) && !$paid, 'steps'=>[
    ['Order placed', $day($o['time_iso'] ?? ($o['time'] ?? '')), 'ok'],
    ['Payment', $paid ? ($payday ?: 'Received') : ($btc === 'seen' ? 'Confirming' : ($btc === 'reported' ? 'Checking' : ($btc === 'short' ? 'Part paid' : 'Waiting'))), $paid ? 'ok' : 'now'],
    ['Packing', $shipped ? 'Done' : ($paid ? 'In progress' : 'After payment'), $shipped ? 'ok' : ($paid ? 'now' : '')],
    ['Shipped from Japan', $shipped ? ($day($at['shipped'] ?? '') ?: 'On its way') : "Within $hours hours of payment", $shipped ? 'ok' : ''],
  ]];
}

require FK_ROOT.'/inc/customs.php';
