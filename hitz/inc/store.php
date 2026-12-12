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
    'brand'           => 'Hitz Official Store',
    'domain'          => 'https://hitzdisposable.online',
    'order_email'     => 'support@hitzdisposable.online',
    'support_email'   => 'support@hitzdisposable.online',
    'wholesale_email' => 'wholesale@hitzdisposable.online',
    'from_email'      => 'support@hitzdisposable.online',
    'from_name'       => 'Hitz Official Store',
    'smtp_host'       => 'smtp.hostinger.com',
    'smtp_port'       => 465,
    'smtp_secure'     => 'ssl',
    'smtp_user'       => 'support@hitzdisposable.online',
    'smtp_pass'       => '',
    'support_hours'   => 'Monday – Saturday, 9:00 AM – 7:00 PM EST',
    'shipping'        => [
      'regular' => ['label'=>'Regular shipping', 'note'=>'2–5 business days, tracked', 'price'=>20, 'enabled'=>true],
      'express' => ['label'=>'Express shipping', 'note'=>'Faster tracked delivery',    'price'=>40, 'enabled'=>true],
    ],
    'payment_methods' => [
      ['id'=>'zelle',   'name'=>'Zelle',    'details'=>'', 'enabled'=>true],
      ['id'=>'cashapp', 'name'=>'Cash App', 'details'=>'', 'enabled'=>true],
      ['id'=>'bitcoin', 'name'=>'Bitcoin',  'details'=>'', 'enabled'=>true],
    ],
    'payment_note'    => 'After you place your order, you will see how to pay with your chosen method, and we email it to you too. Your order ships once payment is received.',
    'google_verify'   => '',
    'bing_verify'     => '',
    'logo'            => '',
    'pretty_urls'     => true,
  ];
}

function default_categories(){
  return [
    'disposables' => ['name'=>'Hitz 2G Disposables', 'slug'=>'collections/hitz-2g-disposables', 'builtin'=>'collection', 'menu'=>true, 'home'=>true, 'order'=>1,
                      'title'=>'Hitz 2G Disposables (Gen 7 & Infinity) | Buy Online Today',
                      'desc'=>'Shop authentic Hitz 2G Disposables featuring Liquid Diamonds + Live Resin, USB-C charging & anti-clog ceramic cores. Every flavor in stock with US shipping.',
                      'h1'=>'', 'intro'=>''],
    'wholesale'   => ['name'=>'Wholesale & Bulk (10+ Packs)', 'slug'=>'wholesale', 'builtin'=>'wholesale', 'menu'=>true, 'home'=>true, 'order'=>2,
                      'title'=>'Hitz Wholesale 10+ Bulk Cases | Direct Distributor Pricing',
                      'desc'=>'Buy authentic Hitz 2G Disposables in bulk (10, 25, 50 & 100-packs). Lowest per-unit wholesale pricing, mixed-flavor master boxes & fast discreet US shipping.',
                      'h1'=>'', 'intro'=>''],
  ];
}

function default_products(){
  $gen7 = 'Upgraded dual-airflow ceramic hardware paired with ultra-potent Liquid Diamonds + Live Resin across Indica, Sativa, and Hybrid strains.';
  $inf  = 'Limited-edition flavor drops crafted with exotic cannabis-derived terpenes for smooth, full-spectrum clouds from first pull to last.';
  $ws   = 'Direct-from-distributor master boxes built for smoke shops, resellers, and bulk buyers looking for maximum margins.';
  $p = []; $o = 0;
  foreach(['Indica','Sativa','Hybrid'] as $s) $p['hitz-gen-7-2g-'.strtolower($s)] = ['name'=>"Hitz Gen 7 2G Disposable — $s", 'price'=>34.99, 'strain'=>$s, 'edition'=>'Gen 7', 'description'=>$gen7, 'cats'=>['disposables']];
  foreach(['Indica','Sativa','Hybrid'] as $s) $p['hitz-infinity-2g-'.strtolower($s)] = ['name'=>"Hitz Infinity Edition 2G — $s", 'price'=>39.99, 'strain'=>$s, 'edition'=>'Infinity', 'description'=>$inf, 'cats'=>['disposables']];
  foreach([10=>250, 25=>575, 50=>1050, 100=>1900] as $n=>$pr) $p["hitz-wholesale-$n-pack"] = ['name'=>"Hitz Wholesale $n-Pack", 'price'=>$pr, 'pack'=>$n, 'description'=>$ws, 'cats'=>['wholesale']];
  foreach($p as $id=>&$x){ $x += ['sku'=>'', 'strain'=>'', 'edition'=>'', 'pack'=>0, 'images'=>[], 'featured'=>false, 'status'=>'active', 'order'=>++$o]; }
  return $p;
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
  foreach(default_categories() as $k=>$c) if(!isset($cache['categories'][$k])) $cache['categories'][$k] = $c;   /* built-in pages always exist */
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
  foreach(glob(HZ_DATA.'/orders/HZ-*.php') ?: [] as $f){ $o = guarded_read($f); if($o) $out[] = $o; }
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
];
function csv_read($file){
  $fh = @fopen($file, 'r'); if(!$fh) return [null, 'Could not read the uploaded file.'];
  $first = fgets($fh); if($first === false) return [null, 'The file is empty.'];
  $first = preg_replace('/^\xEF\xBB\xBF/', '', $first);
  $delim = substr_count($first, ';') > substr_count($first, ',') ? ';' : (substr_count($first, "\t") > substr_count($first, ',') ? "\t" : ',');
  $head = str_getcsv($first, $delim);
  $map = [];
  foreach($head as $i=>$col){
    $c = strtolower(trim(preg_replace('/\s+/', ' ', $col)));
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
    /* Shopify-style exports: extra rows for the same handle carry only images/variants */
    if(($r['name'] ?? '') === '' && $last && ($r['id'] ?? '') !== '' && slugify($r['id']) === $last){
      foreach(split_images($r['image'] ?? '') as $u) if(!in_array($u, $products[$last]['images'], true)) $products[$last]['images'][] = $u;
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
    $p = $exists ? $products[$id] : ['sku'=>'', 'strain'=>'', 'edition'=>'', 'pack'=>0, 'images'=>[], 'featured'=>false, 'description'=>'', 'cats'=>[], 'status'=>'active', 'order'=>++$order];
    $p['name'] = $name;
    if($price !== null) $p['price'] = $price;
    foreach(['sku','edition'] as $k) if(($r[$k] ?? '') !== '') $p[$k] = $r[$k];
    if(($r['description'] ?? '') !== '') $p['description'] = trim(html_entity_decode(strip_tags(preg_replace('/<\/(p|div|li)>|<br\s*\/?>/i', "\n", $r['description'])), ENT_QUOTES, 'UTF-8'));
    if(($r['image'] ?? '') !== '' && ($imgs = split_images($r['image']))) $p['images'] = $imgs;
    if(($r['pack'] ?? '') !== '') $p['pack'] = (int)preg_replace('/\D/', '', $r['pack']);
    if(($r['strain'] ?? '') !== ''){ $s = ucfirst(strtolower($r['strain'])); $p['strain'] = $s; }
    elseif(!$p['strain'] && preg_match('/\b(indica|sativa|hybrid)\b/i', $name, $m)) $p['strain'] = ucfirst(strtolower($m[1]));
    if(array_key_exists('status', $r)) $p['status'] = csv_status($r['status']);
    if(array_key_exists('featured', $r) && trim($r['featured']) !== '') $p['featured'] = in_array(strtolower(trim($r['featured'])), ['1','yes','y','true','featured','x'], true);
    if($make_cats && ($r['category'] ?? '') !== ''){
      foreach(preg_split('/\s*[|;>]\s*|\s*,\s*/', $r['category']) as $cn){
        if($cn === '') continue;
        $key = category_find($store, $cn);
        if(!$key){ $key = category_add($store, $cn); $report['cats']++; }
        if(!in_array($key, $p['cats'], true)) $p['cats'][] = $key;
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
  $store['categories'][$key] = ['name'=>trim($name), 'slug'=>'collections/'.$key, 'builtin'=>'', 'menu'=>true, 'home'=>false, 'order'=>$order, 'title'=>'', 'desc'=>'', 'h1'=>'', 'intro'=>''];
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
