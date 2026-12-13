<?php
/* =============================================================
   Shared data layer for index.php and admin.php.
   Everything editable lives in data/store.php (JSON behind an
   exit guard, so it can never be read from the web).
   ============================================================= */

if(!defined('HZ_ROOT')) define('HZ_ROOT', dirname(__DIR__));
define('HZ_DATA', HZ_ROOT.'/data');
define('HZ_UPLOADS', HZ_ROOT.'/uploads');

/* ---------------- defaults ---------------- */
function default_settings(){
  return [
    'version'         => 2,
    'brand'           => 'hitzdisposable.online',
    'domain'          => 'https://hitzdisposable.online',
    'order_email'     => 'sales@hitzdisposable.online',
    'support_email'   => 'sales@hitzdisposable.online',
    'wholesale_email' => 'sales@hitzdisposable.online',
    'from_email'      => 'sales@hitzdisposable.online',
    'from_name'       => 'hitzdisposable.online',
    'smtp_host'       => 'mail.hitzdisposable.online',
    'smtp_port'       => 465,
    'smtp_secure'     => 'ssl',
    'smtp_user'       => 'sales@hitzdisposable.online',
    'smtp_pass'       => '',
    'support_hours'   => 'Mon–Fri 8:00 AM – 8:00 PM PST · Sat 9:00 AM – 5:00 PM PST',
    'announcement'    => 'FREE 50-STATE TRACKED SHIPPING ON ORDERS $300+ • $100 MINIMUM ORDER • 10% OFF WITH CRYPTO • FACTORY-SEALED NFC/QR VERIFIED',
    'min_order'       => 100,
    'shipping'        => [
      'regular' => ['label'=>'Regular Tracked 50-State Shipping', 'note'=>'2–4 Business Days', 'price'=>20, 'free_over'=>300, 'enabled'=>true],
      'express' => ['label'=>'Express 24-Hour Priority',          'note'=>'Next Business Day (24-Hr Target)', 'price'=>45, 'free_over'=>0, 'enabled'=>true],
    ],
    'payment_methods' => default_payment_methods(),
    'payment_note'    => 'Our exact active payment tag or wallet confirmation is sent promptly via SMS text message or email. Orders remain reserved for 48 hours awaiting payment settlement.',
    'google_verify'   => '',
    'bing_verify'     => '',
    'logo'            => '',
    'pretty_urls'     => true,
  ];
}
function default_payment_methods(){
  $m = [['cashapp','Cash App','Fast P2P'], ['applepay','Apple Pay','Instant Text'], ['zelle','Zelle','Direct Bank Transfer'], ['chime','Chime','Instant Member Transfer'],
        ['paypal','PayPal','Direct Settlement'], ['crypto','Crypto Options — Automatic 10% Checkout Discount','BTC, ETH, or custom coins like USDT, SOL, LTC'],
        ['other','Other Payment Options','Specify your preference in the checkout note']];
  return array_map(fn($x)=>['id'=>$x[0], 'name'=>$x[1], 'note'=>$x[2], 'details'=>'', 'discount'=>$x[0] === 'crypto' ? 10 : 0, 'enabled'=>true], $m);
}

/* The 8 store departments. 'content' = the page in content/ that this category shows. */
function default_categories(){
  $c = [
    'disposables'  => ['Hitz 2G Disposables', 'hitz-2g-disposables', 'hitz-2g-disposables', true, ''],
    'carts'        => ['Hitz 1G Disposables & 510 Carts', 'collections/hitz-1g-disposables-510-carts', '', true, 'blog/hitz-carts-vs-pens-vs-disposables-yart',
                       '10 × 1G 510 Live Diamonds Carts ($17.99), 1 × 2G Full Ceramic 510 Cart ($21.99), 3 × 1G Licensed Disposables (Black Box Edition One, Blue Razz, Super Nova — $19.99)'],
    'rosin'        => ['Tier-1 Rosin Bullets & Infused Pre-Rolls', 'collections/rosin-bullets-pre-rolls', '', false, 'blog/hitz-joint-rosin-bullets-concentrates-guide',
                       '1.4G Rosin Bullet w/ Glass Airflow Tip ($16.99), Solventless Live Rosin Pre-Rolls ($38.99), HitzoCristo Dab Tip 10-Pack ($119) + 10pk–500pk Rosin Bulk'],
    'flower'       => ['Bed of Roses Indoor Flower', 'collections/bed-of-roses-flower', '', false, 'about',
                       'Living-soil slow-cured exotic flower (27–33% THCA): Blueberry Jam, Bolo Runtz & Lemon Cherry Gelato 3.5G Eighths ($34.99) + Full Ounce ($169.00)'],
    'concentrates' => ['Live Resin Concentrates & 500mg Gummies', 'collections/concentrates-gummies', '', false, 'blog/hitz-joint-rosin-bullets-concentrates-guide',
                       '500mg Full-Spectrum Live Resin Gummies (Blue Raspberry, Grape Fruit Tango, Sour Apple — $21.99) + Live Resin Badder × Sugars Ounce ($165) & Pound ($1,690)'],
    'nicotine'     => ['Hitz Nic, Aura & Xtra 12K (0% THC)', 'collections/hitz-nic-aura-xtra', '', false, 'blog/hitz-nic-aura-xtra-non-thc-guide',
                       'Strictly 0% THC • 5% Salt Nicotine: Lush Ice, Mango Peach Watermelon, Strawberry Watermelon Passionfruit 12K-Puff, Hitz Nic & Hitz Aura'],
    'merch'        => ['High In The Zone Official Merch', 'collections/high-in-the-zone-merch', '', false, 'about',
                       'Heavyweight combed cotton Logo Tee ($32.99), Character Tee Vol. 001 ($34.99), and High In The Zone Pullover Hoodie ($59.99)'],
    'wholesale'    => ['Wholesale Masterboxes (76 Bulk Tiers)', 'wholesale', 'wholesale', true, ''],
  ];
  $out = []; $o = 0;
  foreach($c as $k=>$x) $out[$k] = ['name'=>$x[0], 'slug'=>$x[1], 'content'=>$x[2], 'builtin'=>$x[2] !== '' ? 'content' : 'dept', 'menu'=>true, 'home'=>$x[3], 'order'=>++$o,
    'guide'=>$x[4], 'title'=>$x[2] === '' ? $x[0].' | hitzdisposable.online' : '', 'desc'=>$x[5] ?? '', 'h1'=>'', 'intro'=>$x[5] ?? ''];
  return $out;
}

function default_products(){
  $f = fn($s)=>array_map(fn($n)=>['name'=>trim($n), 'sku'=>'', 'price'=>null], explode(',', $s));
  $p = [
    'hitz-gen-8-2g-disposable' => ['Hitz Gen 8 2G Disposable', 24.99, 'disposables', 'Gen 8', true,
      'Acapulco Cherry,Blue Dream,Mango Lemonade,ALV Punch,Blue Paradise,Pink Champagne,White Peach,Red Velvet,Skywalker OG,Tropical Blast,Dragon Breath,Frost Bite,Atomic Habibi,Grape Tangie,Raspberry Jam,Rocket Pop',
      'Hitz Gen 8 ($24.99) leads the numbered generational series with upgraded ceramic airflow and Live Resin Sauce + Liquid Diamonds (87–89.9% THC).'],
    'hitz-infinity-emerald-edition-2g' => ['Hitz Infinity Emerald Edition 2G', 25.99, 'disposables', 'Infinity Emerald', true,
      'NYC Sour,Mango Lemonade,Citrus Sunset,Sour Nova,Strawberry Lime,Citrus Berry,Banzeen,Pink Champagne,White Peach,KN Apple,Cherry Berry,Blue Paradise,Gummy Splash,Watermelon Slice,Sour Gush,Tropical Blast,Skywalker OG,LA Confidential,Dragon Breath,Red Velvet,Berry Gelato,Holy Grape',
      '2.0G • Live Resin Sugar + Liquid Diamonds (~87% Cannabinoids). Infinity Metallic Emerald Shell • 22 Strains • USB-C.'],
    'hitz-gen-7-2g-disposable' => ['Hitz Gen 7 2G Disposable', 21.99, 'disposables', 'Gen 7', false,
      "Abuelita's Champurrado,Ace Mazapan Fusion,Mojito Ice,Blue Gummy Bear,Horchata Explosion,Juicy Citrus,Açaí Berry,Pink Tsunami,Sparkling Strawberry",
      'Famous for its viral dessert and agua-fresca terpene innovations that put Gen 7 on the map.'],
    'hitz-gen-7-final-edition-2g' => ['Hitz Gen 7 Final Edition 2G', 22.99, 'disposables', 'Gen 7 Final Edition', false,
      'Unicorn Piss,Jelly Frosting,Kiwi Slush,Lush Ice,Something Bleu,Tangy Dabs,White Zerbert,Zour Lemon,Panty Raider',
      'Available via single-click dropdown selection before retiring the Gen 7 chassis.'],
    'hitz-1g-510-live-diamonds-cartridge' => ['Hitz 1G 510 Live Diamonds Cartridge', 17.99, 'carts', '1G 510 Cart', false,
      'Blue Slush,Blueberry Jam,Citrus Orange,Habibi Squirt,Holy Grape,NYC Sour,Rainbow Belts,Sherbert Sunset,Watermelon Crashers,Zangaria Punch',
      'Experienced vapers who already own a variable-voltage 510 battery love dialing live diamonds down to 2.2V–2.6V to maximize bright monoterpene flavor.'],
    'hitz-company-2g-full-ceramic-510-cartridge' => ['Hitz Company 2G Full Ceramic 510 Cartridge', 21.99, 'carts', '2G 510 Cart', false, '',
      'The metal-free Hitz Company 2G Full Ceramic 510-Thread Cartridge ($21.99) removes metal center posts entirely.'],
    'hitz-rosin-bullet-1-4g' => ['Hitz Rosin Bullet 1.4G', 16.99, 'rosin', 'Rosin Bullet', false, '',
      'Modular glass tip packed with 0.4G of Tier-1 solventless ice-water live hash rosin—smoke solo through the airflow collar or roll inside flower for a clean solventless core.'],
    'bed-of-roses-indoor-flower-3-5g' => ['Bed of Roses Indoor Flower 3.5G', 34.99, 'flower', 'Eighth', false, 'Blueberry Jam (Indica),Bolo Runtz (Hybrid),Lemon Cherry Gelato (Hybrid)',
      'Living-soil indoor buds slow-cured for frosted trichomes and clean white ash.'],
    'hitz-500mg-thc-gummies' => ['Hitz 500mg THC Gummies', 21.99, 'concentrates', '500mg', false, 'Blue Raspberry,Grape Fruit Tango,Sour Apple',
      'Infused with full-spectrum live resin rather than bitter raw distillate, our 500mg pouches deliver 4–6 hours of smooth edible balance. Start with 1/4 to 1/2 gummy and wait 60 minutes to evaluate full onset.'],
    'hitz-gen-8-wholesale-10-pack' => ['Hitz Gen 8 Wholesale 10-Pack', 169, 'wholesale', 'Gen 8', false, '', 'Hitz Gen 8 (2G Flagship) 10-Pack — $16.90/ea.', 10],
    'hitz-infinity-emerald-wholesale-10-pack' => ['Hitz Infinity Emerald Edition Wholesale 10-Pack', 179, 'wholesale', 'Infinity Emerald', false, '', 'Hitz Infinity Emerald Edition (2G) 10-Pack — $17.90/ea.', 10],
    'hitz-gen-8-wholesale-100-pack' => ['Hitz Gen 8 Wholesale 100-Pack Masterbox', 959, 'wholesale', 'Gen 8', false, '', 'Hitz Gen 8 (2G Flagship) 100-Pack Masterbox — $9.59/ea.', 100],
  ];
  $out = []; $o = 0;
  foreach($p as $id=>$x) $out[$id] = ['name'=>$x[0], 'price'=>$x[1], 'cats'=>[$x[2]], 'edition'=>$x[3], 'featured'=>$x[4], 'options'=>$x[5] !== '' ? $f($x[5]) : [],
    'option_label'=>$x[2] === 'flower' ? 'Strain' : 'Flavor', 'description'=>$x[6], 'pack'=>$x[7] ?? 0, 'sku'=>'', 'strain'=>'', 'images'=>[], 'status'=>'active', 'order'=>++$o];
  return $out;
}

/* ---------------- load / save ---------------- */
function data_prepare(){
  foreach([HZ_DATA, HZ_DATA.'/orders', HZ_DATA.'/backups', HZ_UPLOADS] as $d) if(!is_dir($d)) @mkdir($d, 0755, true);
  $deny = "<IfModule mod_authz_core.c>\n  Require all denied\n</IfModule>\n<IfModule !mod_authz_core.c>\n  Order deny,allow\n  Deny from all\n</IfModule>\n";
  if(!is_file(HZ_DATA.'/.htaccess')) @file_put_contents(HZ_DATA.'/.htaccess', $deny);
  if(!is_file(HZ_DATA.'/index.html')) @file_put_contents(HZ_DATA.'/index.html', '');
  if(!is_file(HZ_UPLOADS.'/.htaccess')) @file_put_contents(HZ_UPLOADS.'/.htaccess', "<FilesMatch \"\\.(php|phtml|phar|pl|py|cgi|sh)$\">\n  Require all denied\n</FilesMatch>\nOptions -Indexes\n");
}
function guarded_read($file){
  if(!is_file($file)) return null;
  $raw = (string)@file_get_contents($file);
  $raw = preg_replace('/^<\?php exit; \?>\n/', '', $raw);
  $d = json_decode($raw, true);
  return is_array($d) ? $d : null;
}
function guarded_write($file, $data){
  $json = json_encode($data, JSON_PRETTY_PRINT|JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
  return $json !== false && @file_put_contents($file, "<?php exit; ?>\n".$json, LOCK_EX) !== false;
}
function store_load(){
  static $cache = null;
  if($cache !== null) return $cache;
  $s = guarded_read(HZ_DATA.'/store.php') ?? [];
  $cache = [
    'settings'   => ($s['settings'] ?? []) + default_settings(),
    'categories' => $s['categories'] ?? default_categories(),
    'products'   => $s['products'] ?? default_products(),
  ];
  if((int)($s['settings']['version'] ?? 1) < 2 && $s) store_migrate_v2($cache);
  foreach(default_categories() as $k=>$c) if(!isset($cache['categories'][$k]) && $c['builtin'] === 'content') $cache['categories'][$k] = $c;   /* content pages always exist */
  foreach($cache['categories'] as $k=>&$c) $c += ['content'=>'', 'guide'=>'', 'builtin'=>'']; unset($c);
  foreach($cache['products'] as &$p) $p += ['options'=>[], 'option_label'=>'Flavor']; unset($p);
  foreach($cache['settings']['payment_methods'] as &$m) $m += ['note'=>'', 'discount'=>0]; unset($m);
  foreach($cache['settings']['shipping'] as &$o) $o += ['free_over'=>0]; unset($o);
  /* older saves: one image per product, payment methods as plain lines, no homepage flag */
  foreach($cache['categories'] as &$c) $c += ['home'=>$c['builtin'] !== '']; unset($c);
  foreach($cache['products'] as &$p){ if(!isset($p['images'])) $p['images'] = ($p['image'] ?? '') !== '' ? [$p['image']] : []; unset($p['image']); } unset($p);
  if(!isset($s['settings']['payment_methods']) && is_string($s['settings']['payments'] ?? null)){
    $cache['settings']['payment_methods'] = [];
    foreach(array_filter(array_map('trim', preg_split('/\R/', $s['settings']['payments']))) as $n) $cache['settings']['payment_methods'][] = ['id'=>slugify($n), 'name'=>$n, 'details'=>'', 'enabled'=>true];
  }
  unset($cache['settings']['payments'], $cache['settings']['ship_standard'], $cache['settings']['ship_expedited']);
  return $cache;
}
/* the first version used support@/wholesale@, $40 express, 3 payment methods and /collections/hitz-2g-disposables */
function store_migrate_v2(&$c){
  $S = &$c['settings']; $D = default_settings();
  foreach(['order_email','support_email','wholesale_email','from_email','smtp_user'] as $k) if(preg_match('/^(support|wholesale)@hitzdisposable\.online$/i', $S[$k] ?? '')) $S[$k] = $D[$k];
  if(($S['smtp_host'] ?? '') === 'smtp.hostinger.com') $S['smtp_host'] = $D['smtp_host'];
  if(in_array($S['brand'] ?? '', ['Hitz Official Store', ''], true)){ $S['brand'] = $D['brand']; $S['from_name'] = $D['from_name']; }
  if((float)($S['shipping']['express']['price'] ?? 0) === 40.0) $S['shipping']['express'] = $D['shipping']['express'];
  if((float)($S['shipping']['regular']['price'] ?? 0) === 20.0) $S['shipping']['regular'] = $D['shipping']['regular'] + ['enabled'=>true];
  $ids = array_column($S['payment_methods'] ?? [], 'id'); $details = implode('', array_column($S['payment_methods'] ?? [], 'details'));
  if($details === '' && !array_diff($ids, ['zelle','cashapp','bitcoin'])) $S['payment_methods'] = $D['payment_methods'];
  if(strpos((string)($S['payment_note'] ?? ''), 'After you place your order') === 0) $S['payment_note'] = $D['payment_note'];
  $S['version'] = 2;
  $cats = default_categories();
  if(isset($c['categories']['disposables'])) $c['categories']['disposables'] = ['name'=>$c['categories']['disposables']['name'] === 'Hitz 2G Disposables' ? 'Hitz 2G Disposables' : $c['categories']['disposables']['name']] + $cats['disposables'];
  if(isset($c['categories']['wholesale'])) $c['categories']['wholesale'] = $cats['wholesale'] + ['menu'=>true];
  foreach($cats as $k=>$cat) if(!isset($c['categories'][$k])) $c['categories'][$k] = $cat;
}
function store_save($store){
  data_prepare();
  $file = HZ_DATA.'/store.php';
  if(is_file($file)){
    @copy($file, HZ_DATA.'/backups/store-'.gmdate('Ymd-His').'.php');
    $b = glob(HZ_DATA.'/backups/store-*.php') ?: []; sort($b);
    foreach(array_slice($b, 0, max(0, count($b) - 30)) as $old) @unlink($old);
  }
  return guarded_write($file, $store);
}

/* ---------------- helpers ---------------- */
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function money($n){ return '$'.number_format((float)$n, 2); }
function slugify($s){
  $s = strtolower(trim((string)$s));
  $s = strtr($s, ['&'=>' and ', '+'=>' plus ', '—'=>' ', '–'=>' ']);
  $s = preg_replace('/[^a-z0-9]+/', '-', $s);
  return trim($s, '-');
}
function parse_price($v){ $v = preg_replace('/[^0-9.]/', '', (string)$v); return $v === '' ? null : round((float)$v, 2); }
function sorted_products($products){
  uasort($products, fn($a, $b)=>[(int)($a['order'] ?? 0), $a['name']] <=> [(int)($b['order'] ?? 0), $b['name']]);
  return $products;
}
function sorted_categories($cats){
  uasort($cats, fn($a, $b)=>[(int)($a['order'] ?? 0), $a['name']] <=> [(int)($b['order'] ?? 0), $b['name']]);
  return $cats;
}
/* enabled payment methods, keyed by id */
function payment_methods($settings){
  $out = [];
  foreach($settings['payment_methods'] as $m) if(!empty($m['enabled']) && trim($m['name']) !== '') $out[$m['id']] = $m;
  return $out;
}
/* shipping price for a goods subtotal (free over the option's threshold) */
function shipping_price($opt, $goods){ return !empty($opt['free_over']) && $goods >= (float)$opt['free_over'] ? 0.0 : (float)$opt['price']; }
/* a product's chosen option; cart lines are keyed "productid" or "productid::optionslug" */
function cart_key($id, $opt=''){ return $opt === '' ? $id : $id.'::'.slugify($opt); }
function product_option($p, $slug){ foreach($p['options'] ?? [] as $o) if(slugify($o['name']) === $slug) return $o; return null; }
function option_price($p, $o){ return $o && isset($o['price']) && $o['price'] !== null && $o['price'] !== '' ? (float)$o['price'] : (float)$p['price']; }
/* next order number: HITZ-10001, HITZ-10002 … */
function next_order_ref(){
  data_prepare(); $max = 10000;
  foreach(glob(HZ_DATA.'/orders/HITZ-*.php') ?: [] as $f) if(preg_match('/HITZ-(\d+)\.php$/', $f, $m)) $max = max($max, (int)$m[1]);
  $n = $max + 1; while(is_file(HZ_DATA.'/orders/HITZ-'.$n.'.php')) $n++;
  return 'HITZ-'.$n;
}
/* enabled delivery options, keyed by id */
function shipping_options($settings){ return array_filter($settings['shipping'], fn($o)=>!empty($o['enabled'])); }
/* every picture of a product; the first is the main one */
function product_images($p){ return array_values(array_filter((array)($p['images'] ?? []), fn($i)=>is_string($i) && trim($i) !== '')); }
function split_images($v){ return array_values(array_filter(preg_split('/[\s,|;]+/', (string)$v), fn($u)=>preg_match('#^(https?://|uploads/)#i', $u))); }
function start_session(){
  if(session_status() === PHP_SESSION_ACTIVE) return;
  session_name('hitz');
  session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
  session_start();
}
function csrf(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.h(csrf()).'">'; }
function csrf_ok(){ return hash_equals(csrf(), is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : ''); }

/* ---------------- orders ---------------- */
function order_save($o){ data_prepare(); return guarded_write(HZ_DATA.'/orders/'.preg_replace('/[^A-Z0-9-]/', '', $o['ref']).'.php', $o); }
function order_load($ref){ return guarded_read(HZ_DATA.'/orders/'.preg_replace('/[^A-Z0-9-]/', '', (string)$ref).'.php'); }
function orders_all(){
  $out = [];
  foreach(array_merge(glob(HZ_DATA.'/orders/HITZ-*.php') ?: [], glob(HZ_DATA.'/orders/HZ-*.php') ?: []) as $f){ $o = guarded_read($f); if($o) $out[] = $o; }
  usort($out, fn($a, $b)=>strcmp($b['time_iso'] ?? '', $a['time_iso'] ?? ''));
  return $out;
}

/* ---------------- email (SMTP when configured, PHP mail() otherwise) ---------------- */
$GLOBALS['MAIL_ERROR'] = '';
function shop_mail($to, $subject, $body, $reply=''){
  $S = store_load()['settings'];
  $from = $S['from_email'] ?: $S['support_email'];
  $name = $S['from_name'] ?: $S['brand'];
  $enc  = fn($t)=>'=?UTF-8?B?'.base64_encode($t).'?=';
  $domain = preg_replace('/^.*@/', '', $from);
  $headers = [
    'Date: '.date('r'),
    'From: '.$enc($name).' <'.$from.'>',
    'To: <'.$to.'>',
    'Subject: '.$enc($subject),
    'Message-ID: <'.bin2hex(random_bytes(12)).'@'.$domain.'>',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
  ];
  if($reply) $headers[] = 'Reply-To: <'.$reply.'>';
  $body = str_replace(["\r\n", "\r"], "\n", $body);

  if(trim($S['smtp_host']) !== '' && trim($S['smtp_user']) !== '' && $S['smtp_pass'] !== '') return smtp_send($S, $from, $to, $headers, $body);

  $hd = array_filter($headers, fn($l)=>!preg_match('/^(To|Subject):/', $l));
  $ok = @mail($to, $enc($subject), $body, implode("\r\n", $hd), '-f'.$from);
  if(!$ok) $GLOBALS['MAIL_ERROR'] = 'PHP mail() failed. Add your SMTP login in Admin → Settings → Email.';
  return $ok;
}
function smtp_send($S, $from, $to, $headers, $body){
  $err = function($m) use (&$fp){ $GLOBALS['MAIL_ERROR'] = $m; if(is_resource($fp)) @fclose($fp); return false; };
  $secure = $S['smtp_secure'];
  $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://').$S['smtp_host'].':'.(int)$S['smtp_port'], $no, $str, 15);
  if(!$fp) return $err("Could not connect to {$S['smtp_host']}:{$S['smtp_port']} ($str).");
  stream_set_timeout($fp, 15);
  $read = function() use ($fp){ $all = ''; while(($l = fgets($fp, 515)) !== false){ $all .= $l; if(isset($l[3]) && $l[3] === ' ') break; } return $all; };
  $cmd  = function($c, $want) use ($fp, $read){ if($c !== null) fwrite($fp, $c."\r\n"); $r = $read(); return [in_array((int)substr($r, 0, 3), (array)$want, true), trim($r)]; };
  $host = preg_replace('/^.*@/', '', $from);
  [$ok, $r] = $cmd(null, 220);                if(!$ok) return $err("SMTP greeting: $r");
  [$ok, $r] = $cmd("EHLO $host", 250);        if(!$ok) return $err("EHLO: $r");
  if($secure === 'tls'){
    [$ok, $r] = $cmd('STARTTLS', 220);        if(!$ok) return $err("STARTTLS: $r");
    if(!@stream_socket_enable_crypto($fp, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) return $err('TLS negotiation failed.');
    [$ok, $r] = $cmd("EHLO $host", 250);      if(!$ok) return $err("EHLO: $r");
  }
  [$ok, $r] = $cmd('AUTH LOGIN', 334);        if(!$ok) return $err("AUTH: $r");
  [$ok, $r] = $cmd(base64_encode($S['smtp_user']), 334); if(!$ok) return $err("Username rejected: $r");
  [$ok, $r] = $cmd(base64_encode($S['smtp_pass']), 235); if(!$ok) return $err("Password rejected: $r");
  [$ok, $r] = $cmd("MAIL FROM:<$from>", 250); if(!$ok) return $err("MAIL FROM: $r");
  [$ok, $r] = $cmd("RCPT TO:<$to>", [250, 251]); if(!$ok) return $err("RCPT TO: $r");
  [$ok, $r] = $cmd('DATA', 354);              if(!$ok) return $err("DATA: $r");
  $msg = implode("\r\n", $headers)."\r\n\r\n".preg_replace('/^\./m', '..', str_replace("\n", "\r\n", $body));
  [$ok, $r] = $cmd($msg."\r\n.", 250);        if(!$ok) return $err("Message rejected: $r");
  $cmd('QUIT', 221); @fclose($fp);
  return true;
}

/* ---------------- CSV import ---------------- */
const CSV_FIELDS = [
  'id'          => ['id','handle','slug','url handle','product id'],
  'name'        => ['name','title','product','product name','product title'],
  'price'       => ['price','variant price','sale price','regular price','retail price','unit price'],
  'sku'         => ['sku','variant sku','item number','code'],
  'description' => ['description','body','body (html)','body html','short description','details'],
  'image'       => ['image','images','image src','image url','image urls','photo','photos','picture','variant image'],
  'category'    => ['category','categories','collection','collections','product category','type','product type'],
  'strain'      => ['strain','strain type','effect'],
  'edition'     => ['edition','line','series','generation'],
  'pack'        => ['pack','pack size','units','case size','quantity per pack'],
  'status'      => ['status','published','availability','in stock','stock','inventory','variant inventory qty'],
  'featured'    => ['featured','feature','homepage','hero'],
  'option'      => ['option1 value','option value','option values','option','options','variant','variant name','variant title','flavor','flavour','flavors','flavours','strain name'],
  'option_name' => ['option1 name','option name'],
];
function csv_read($file){
  $fh = @fopen($file, 'r'); if(!$fh) return [null, 'Could not read the uploaded file.'];
  $first = fgets($fh); if($first === false) return [null, 'The file is empty.'];
  $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
  $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : (substr_count($first, "\t") > substr_count($first, ',') ? "\t" : ',');
  $head = str_getcsv($first, $delim);
  $map = [];
  foreach($head as $i=>$col){
    $c = strtolower(trim(preg_replace('/[\s_]+/', ' ', $col)));
    foreach(CSV_FIELDS as $field=>$aliases) if(!isset($map[$field]) && in_array($c, $aliases, true)){ $map[$field] = $i; break; }
  }
  if(!isset($map['name'])) return [null, 'No product name column found. Name a column "name" or "title".'];
  $rows = [];
  while(($r = fgetcsv($fh, 0, $delim)) !== false){
    if(count(array_filter($r, fn($x)=>trim((string)$x) !== '')) === 0) continue;
    $row = [];
    foreach($map as $field=>$i) $row[$field] = trim((string)($r[$i] ?? ''));
    $rows[] = $row;
  }
  fclose($fh);
  return [['map'=>$map, 'rows'=>$rows], null];
}
function csv_status($v){
  $v = strtolower(trim($v));
  if($v === '') return 'active';
  if(in_array($v, ['hidden','draft','archived','false','no','0 published','unpublished'], true)) return 'hidden';
  if(in_array($v, ['sold out','soldout','out of stock','outofstock','oos'], true)) return 'soldout';
  if(is_numeric($v)) return (float)$v > 0 ? 'active' : 'soldout';
  return 'active';
}
/* $mode: merge (add new + update matches) | replace (products become exactly the CSV) */
function csv_import(&$store, $data, $mode='merge', $make_cats=true, $assign_cat=''){
  $products = $mode === 'replace' ? [] : $store['products'];
  $bySku = []; foreach($products as $id=>$p) if(($p['sku'] ?? '') !== '') $bySku[strtolower($p['sku'])] = $id;
  $report = ['added'=>0, 'updated'=>0, 'skipped'=>[], 'cats'=>0];
  $order = $products ? max(array_map(fn($p)=>(int)($p['order'] ?? 0), $products)) : 0;
  $last = null; $line = 1;
  foreach($data['rows'] as $r){
    $line++;
    /* extra rows for the same product (Shopify/Hostinger style) carry flavor variants and images */
    $same = $last && ((($r['id'] ?? '') !== '' && slugify($r['id']) === $last) || (($r['id'] ?? '') === '' && ($r['name'] ?? '') !== '' && slugify($r['name']) === slugify($products[$last]['name'])));
    if($same && (($r['name'] ?? '') === '' || ($r['option'] ?? '') !== '')){
      foreach(split_images($r['image'] ?? '') as $u) if(!in_array($u, $products[$last]['images'], true)) $products[$last]['images'][] = $u;
      csv_add_options($products[$last], $r);
      continue;
    }
    $name = $r['name'] ?? '';
    if($name === ''){ $report['skipped'][] = "Row $line: no product name"; continue; }
    $price = parse_price($r['price'] ?? '');
    $id = slugify(($r['id'] ?? '') !== '' ? $r['id'] : $name);
    if($id === ''){ $report['skipped'][] = "Row $line: could not make a web address from “{$name}”"; continue; }
    if(($r['sku'] ?? '') !== '' && isset($bySku[strtolower($r['sku'])])) $id = $bySku[strtolower($r['sku'])];
    $exists = isset($products[$id]);
    if($price === null && !$exists){ $report['skipped'][] = "Row $line: “{$name}” has no price"; continue; }
    $p = $exists ? $products[$id] : ['sku'=>'', 'strain'=>'', 'edition'=>'', 'pack'=>0, 'images'=>[], 'featured'=>false, 'description'=>'', 'cats'=>[], 'options'=>[], 'option_label'=>'Flavor', 'status'=>'active', 'order'=>++$order];
    $p['name'] = $name;
    if($price !== null) $p['price'] = $price;
    if(($r['option'] ?? '') !== ''){ $p['options'] = []; csv_add_options($p, $r); }
    if(($r['option_name'] ?? '') !== '' && strtolower($r['option_name']) !== 'title') $p['option_label'] = $r['option_name'];
    foreach(['sku','edition'] as $k) if(($r[$k] ?? '') !== '') $p[$k] = $r[$k];
    if(($r['description'] ?? '') !== '') $p['description'] = trim(html_entity_decode(strip_tags(preg_replace('/<\/(p|div|li)>|<br\s*\/?>/i', "\n", $r['description'])), ENT_QUOTES, 'UTF-8'));
    if(($r['image'] ?? '') !== '' && ($imgs = split_images($r['image']))) $p['images'] = $imgs;
    if(($r['pack'] ?? '') !== '') $p['pack'] = (int)preg_replace('/\D/', '', $r['pack']);
    if(($r['strain'] ?? '') !== ''){ $s = ucfirst(strtolower($r['strain'])); $p['strain'] = $s; }
    elseif(!$p['strain'] && preg_match('/\b(indica|sativa|hybrid)\b/i', $name, $m)) $p['strain'] = ucfirst(strtolower($m[1]));
    if(array_key_exists('status', $r)) $p['status'] = csv_status($r['status']);
    if(array_key_exists('featured', $r) && trim($r['featured']) !== '') $p['featured'] = in_array(strtolower(trim($r['featured'])), ['1','yes','y','true','featured','x'], true);
    if($make_cats && ($r['category'] ?? '') !== ''){
      foreach(preg_split('/\s*[|;>]\s*/', $r['category']) as $cn){
        if($cn === '') continue;
        /* "A, B" means two categories only when both already exist; otherwise it is one name with a comma */
        $parts = [$cn];
        if(!category_find($store, $cn) && strpos($cn, ',') !== false){
          $split = array_filter(array_map('trim', explode(',', $cn)));
          if(count(array_filter($split, fn($x)=>category_find($store, $x))) === count($split)) $parts = $split;
        }
        foreach($parts as $pn){
          $key = category_find($store, $pn);
          if(!$key){ $key = category_add($store, $pn); $report['cats']++; }
          if(!in_array($key, $p['cats'], true)) $p['cats'][] = $key;
        }
      }
    }
    if($assign_cat !== '' && isset($store['categories'][$assign_cat]) && !in_array($assign_cat, $p['cats'], true)) $p['cats'][] = $assign_cat;
    $products[$id] = $p;
    if(($p['sku'] ?? '') !== '') $bySku[strtolower($p['sku'])] = $id;
    $exists ? $report['updated']++ : $report['added']++;
    $last = $id;
  }
  $store['products'] = $products;
  return $report;
}

/* "Blue Dream | Mango Lemonade" on one row, or one flavor per row with its own price/SKU */
function csv_add_options(&$p, $r){
  $vals = array_filter(array_map('trim', preg_split('/\s*[|;]\s*/', (string)($r['option'] ?? ''))), fn($v)=>$v !== '' && strtolower($v) !== 'default title');
  $one = count($vals) === 1;
  foreach($vals as $v){
    if(product_option($p, slugify($v))) continue;
    $p['options'][] = ['name'=>$v, 'sku'=>$one ? ($r['sku'] ?? '') : '', 'price'=>$one && ($pr = parse_price($r['price'] ?? '')) !== null && $pr != $p['price'] ? $pr : null];
  }
}

/* ---------------- categories ---------------- */
function category_find($store, $name){
  $n = slugify($name);
  foreach($store['categories'] as $k=>$c) if(slugify($c['name']) === $n || $k === $n || basename($c['slug']) === $n) return $k;
  return null;
}
function category_add(&$store, $name){
  $base = slugify($name) ?: 'category'; $key = $base; $i = 2;
  while(isset($store['categories'][$key])) $key = $base.'-'.$i++;
  $order = $store['categories'] ? max(array_map(fn($c)=>(int)($c['order'] ?? 0), $store['categories'])) + 1 : 1;
  $store['categories'][$key] = ['name'=>trim($name), 'slug'=>'collections/'.$key, 'builtin'=>'', 'content'=>'', 'guide'=>'', 'menu'=>true, 'home'=>false, 'order'=>$order, 'title'=>'', 'desc'=>'', 'h1'=>'', 'intro'=>''];
  return $key;
}
function cat_products($store, $key, $all=false){
  return array_filter(sorted_products($store['products']), fn($p)=>in_array($key, $p['cats'] ?? [], true) && ($all || ($p['status'] ?? 'active') !== 'hidden'));
}

/* ---------------- uploads ---------------- */
function save_upload($field, $name_base){ return isset($_FILES[$field]) && !is_array($_FILES[$field]['tmp_name']) ? save_upload_file($_FILES[$field], $name_base) : [null, null]; }
/* several files from one <input type="file" multiple name="field[]"> */
function save_uploads($field, $name_base){
  $out = []; $errs = [];
  if(!isset($_FILES[$field]) || !is_array($_FILES[$field]['tmp_name'])) return [$out, $errs];
  foreach($_FILES[$field]['tmp_name'] as $i=>$tmp){
    [$path, $err] = save_upload_file(['tmp_name'=>$tmp, 'size'=>$_FILES[$field]['size'][$i], 'name'=>$_FILES[$field]['name'][$i]], $name_base);
    if($path) $out[] = $path; if($err) $errs[] = $_FILES[$field]['name'][$i].': '.$err;
  }
  return [$out, $errs];
}
function save_upload_file($f, $name_base){
  if(empty($f['tmp_name']) || !is_uploaded_file($f['tmp_name'])) return [null, null];
  if($f['size'] > 8 * 1024 * 1024) return [null, 'Image is larger than 8 MB.'];
  $info = @getimagesize($f['tmp_name']);
  $ext = ['image/png'=>'png', 'image/jpeg'=>'jpg', 'image/webp'=>'webp', 'image/gif'=>'gif'][$info['mime'] ?? ''] ?? null;
  if(!$ext) return [null, 'Upload a PNG, JPG, WebP or GIF image.'];
  data_prepare();
  $file = slugify($name_base).'-'.substr(bin2hex(random_bytes(4)), 0, 6).'.'.$ext;
  if(!@move_uploaded_file($f['tmp_name'], HZ_UPLOADS.'/'.$file)) return [null, 'Could not save the image. Check that the uploads folder is writable.'];
  return ['uploads/'.$file, null];
}
