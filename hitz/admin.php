<?php
/* =============================================================
   hitzdisposable.online — admin.
   Orders, products (CSV import), categories, email and SEO.
   ============================================================= */

define('HZ_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require HZ_ROOT.'/inc/store.php';
start_session();
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');

$AUTH_FILE = HZ_DATA.'/auth.php';
$auth = guarded_read($AUTH_FILE);
$STORE = store_load();
$S = $STORE['settings'];
$RESERVED = ['', 'shop', 'cart', 'checkout', 'order-received', 'blog', 'verify', 'about', 'faq', 'shipping', 'privacy', 'terms', 'contact', 'wholesale', 'hitz-2g-disposables',
             'verify-hitz-lab-results', 'shipping-returns', 'shipping-policy', 'privacy-policy', 'terms-of-service', 'blogs', 'collections/hitz-2g-disposables',
             'sitemap.xml', 'robots.txt', 'admin', 'login', 'admin.php', 'index.php'];
$STATUSES = ['active'=>'Active', 'soldout'=>'Sold out', 'hidden'=>'Hidden'];
$ORDER_STATUSES = ['new'=>'New', 'invoiced'=>'Payment details sent', 'paid'=>'Paid', 'shipped'=>'Shipped', 'cancelled'=>'Cancelled'];

function back($tab, $extra=[]){ header('Location: admin.php?'.http_build_query(['t'=>$tab] + $extra), true, 303); exit; }
function note($msg, $type='ok'){ $_SESSION['admin_flash'][] = [$type, $msg]; }
function site_url($path=''){ $b = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/').'/'; return $b.$path; }
function img_src($p){ return preg_match('#^https?://#i', $p) ? $p : site_url(ltrim($p, '/')); }
function clean_path($p){ $p = strtolower(trim((string)$p, " /")); $p = preg_replace('#[^a-z0-9/-]+#', '-', $p); $p = preg_replace('#/+#', '/', $p); return trim(preg_replace('#-+#', '-', $p), '-/'); }
function path_taken($store, $path, $except_key){
  global $RESERVED;
  if(in_array($path, $RESERVED, true) || strpos($path, 'products/') === 0 || preg_match('#^(uploads|data|inc|content|blog)(/|$)#', $path)) return true;
  foreach($store['categories'] as $k=>$c) if($k !== $except_key && $c['slug'] === $path) return true;
  return false;
}

/* ---------------- sign-in ---------------- */
if($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['action'] ?? '', ['setup', 'login'], true)){
  if(!csrf_ok()){ note('Your session expired. Please try again.', 'err'); back('orders'); }
  $u = trim((string)($_POST['user'] ?? '')); $pw = (string)($_POST['pass'] ?? '');
  if($_POST['action'] === 'setup' && !$auth){
    $key = guarded_read(HZ_DATA.'/setup-key.php')['key'] ?? '';
    if($key === '' || !hash_equals($key, trim((string)($_POST['key'] ?? '')))){ sleep(1); note('That setup key is not right. Copy it from data/setup-key.php in your hosting File Manager.', 'err'); back('orders'); }
    if($u === '' || strlen($pw) < 10) { note('Choose a username and a password of at least 10 characters.', 'err'); back('orders'); }
    data_prepare(); guarded_write($AUTH_FILE, ['user'=>$u, 'hash'=>password_hash($pw, PASSWORD_DEFAULT)]); @unlink(HZ_DATA.'/setup-key.php');
    session_regenerate_id(true); $_SESSION['admin'] = true; back('products');
  }
  if($_POST['action'] === 'login' && $auth){
    $_SESSION['tries'] = ($_SESSION['tries'] ?? 0) + 1;
    if($_SESSION['tries'] > 5) sleep(2);
    if(hash_equals(strtolower($auth['user']), strtolower($u)) && password_verify($pw, $auth['hash'])){
      session_regenerate_id(true); $_SESSION['admin'] = true; $_SESSION['tries'] = 0; back('orders');
    }
    note('Wrong username or password.', 'err'); back('orders');
  }
}
if(isset($_POST['action']) && $_POST['action'] === 'logout' && csrf_ok()){ $_SESSION = []; session_destroy(); header('Location: admin.php'); exit; }
$signed_in = !empty($_SESSION['admin']) && $auth;
/* first visit: a one-time setup key is written to data/setup-key.php, readable only from the hosting file manager */
if(!$auth && !is_file(HZ_DATA.'/setup-key.php')){ data_prepare(); guarded_write(HZ_DATA.'/setup-key.php', ['key'=>strtoupper(substr(bin2hex(random_bytes(8)), 0, 12))]); }

/* ---------------- downloads ---------------- */
if($signed_in && ($_GET['dl'] ?? '') !== ''){
  $cols = ['id','name','price','sku','category','option_name','options','strain','edition','pack','description','images','status','featured'];
  header('Content-Type: text/csv; charset=utf-8');
  $out = fopen('php://output', 'w');
  if($_GET['dl'] === 'template'){
    header('Content-Disposition: attachment; filename="hitz-products-template.csv"');
    fputcsv($out, $cols);
    /* flavors: all on one row separated by |, or one row per flavor with its own price/SKU (Shopify style) */
    fputcsv($out, ['hitz-gen-8-2g-disposable', 'Hitz Gen 8 2G Disposable', '24.99', 'HITZ-G8', 'Hitz 2G Disposables', 'Flavor', 'Blue Dream | Mango Lemonade | Pink Champagne', '', 'Gen 8', '', 'Live Resin Sauce + Liquid Diamonds (87–89.9% THC).', 'https://hitzdisposable.online/uploads/gen8-front.jpg | https://hitzdisposable.online/uploads/gen8-box.jpg', 'active', 'yes']);
    fputcsv($out, ['hitz-1g-510-live-diamonds-cartridge', 'Hitz 1G 510 Live Diamonds Cartridge', '17.99', 'HITZ-510-BS', 'Hitz 1G Disposables & 510 Carts', 'Flavor', 'Blue Slush', '', '1G 510 Cart', '', '1G 510-thread live diamonds cartridge.', '', 'active', '']);
    fputcsv($out, ['hitz-1g-510-live-diamonds-cartridge', '', '17.99', 'HITZ-510-HG', '', '', 'Holy Grape', '', '', '', '', '', '', '']);
    fputcsv($out, ['hitz-gen-8-wholesale-10-pack', 'Hitz Gen 8 Wholesale 10-Pack', '169.00', 'HITZ-G8-10', 'Wholesale Masterboxes (76 Bulk Tiers)', '', '', '', 'Gen 8', '10', 'Hitz Gen 8 (2G Flagship) 10-Pack — $16.90/ea.', '', 'active', '']);
  } else {
    header('Content-Disposition: attachment; filename="hitz-products-'.gmdate('Y-m-d').'.csv"');
    fputcsv($out, $cols);
    foreach(sorted_products($STORE['products']) as $id=>$p){
      $cn = implode(' | ', array_map(fn($k)=>$STORE['categories'][$k]['name'] ?? $k, $p['cats'] ?? []));
      $opts = $p['options'] ?? [];
      $own = array_filter($opts, fn($o)=>($o['sku'] ?? '') !== '' || (isset($o['price']) && $o['price'] !== null && $o['price'] !== ''));
      $first = $own ? array_slice($opts, 0, 1) : $opts;
      fputcsv($out, [$id, $p['name'], number_format((float)$p['price'], 2, '.', ''), $own ? (($opts[0]['sku'] ?? '') ?: ($p['sku'] ?? '')) : ($p['sku'] ?? ''), $cn, $opts ? ($p['option_label'] ?? 'Flavor') : '', implode(' | ', array_column($first, 'name')),
        $p['strain'] ?? '', $p['edition'] ?? '', $p['pack'] ?: '', $p['description'] ?? '', implode(' | ', product_images($p)), $p['status'] ?? 'active', !empty($p['featured']) ? 'yes' : '']);
      /* flavors with their own price or SKU: one extra row each */
      if($own) foreach(array_slice($opts, 1) as $o) fputcsv($out, [$id, '', number_format(option_price($p, $o), 2, '.', ''), $o['sku'] ?? '', '', '', $o['name'], '', '', '', '', '', '', '']);
    }
  }
  exit;
}

/* ---------------- actions ---------------- */
if($signed_in && $_SERVER['REQUEST_METHOD'] === 'POST'){
  $a = $_POST['action'] ?? '';
  if(!csrf_ok()){ note('Your session expired. Please try again.', 'err'); back($_POST['t'] ?? 'orders'); }
  $str = fn($k)=>trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');

  if($a === 'import'){
    if(empty($_FILES['csv']['tmp_name']) || !is_uploaded_file($_FILES['csv']['tmp_name'])){ note('Choose a CSV file to upload.', 'err'); back('import'); }
    [$data, $err] = csv_read($_FILES['csv']['tmp_name']);
    if($err){ note($err, 'err'); back('import'); }
    if(!$data['rows']){ note('The CSV has a header row but no products.', 'err'); back('import'); }
    $mode = $str('mode') === 'replace' ? 'replace' : 'merge';
    $r = csv_import($STORE, $data, $mode, !empty($_POST['make_cats']), $str('assign'));
    store_save($STORE);
    $_SESSION['import_report'] = $r + ['columns'=>array_keys($data['map'])];
    note("Import finished: {$r['added']} added, {$r['updated']} updated".($r['skipped'] ? ', '.count($r['skipped']).' skipped' : '').($r['cats'] ? ", {$r['cats']} new categories" : '').'.');
    back('import');
  }

  if($a === 'bulk'){
    $ids = array_values(array_filter((array)($_POST['ids'] ?? []), fn($id)=>isset($STORE['products'][$id])));
    $op = $str('op'); $ck = $str('cat');
    if(!$ids){ note('Select at least one product.', 'err'); back('products', array_filter(['cat'=>$_POST['f_cat'] ?? '', 'q'=>$_POST['f_q'] ?? ''])); }
    foreach($ids as $id){
      $p = &$STORE['products'][$id];
      if($op === 'addcat' && isset($STORE['categories'][$ck]) && !in_array($ck, $p['cats'], true)) $p['cats'][] = $ck;
      elseif($op === 'removecat') $p['cats'] = array_values(array_diff($p['cats'], [$ck]));
      elseif($op === 'movecat' && isset($STORE['categories'][$ck])) $p['cats'] = [$ck];
      elseif(isset($STATUSES[$op])) $p['status'] = $op;
      elseif($op === 'feature' || $op === 'unfeature') $p['featured'] = $op === 'feature';
      elseif($op === 'delete') unset($STORE['products'][$id]);
      unset($p);
    }
    store_save($STORE);
    $labels = ['addcat'=>'added to', 'removecat'=>'removed from', 'movecat'=>'moved to'];
    note(count($ids).' product'.(count($ids) === 1 ? '' : 's').' '.(isset($labels[$op]) ? $labels[$op].' '.($STORE['categories'][$ck]['name'] ?? 'category') : ($op === 'delete' ? 'deleted' : ($op === 'feature' ? 'featured on the homepage' : ($op === 'unfeature' ? 'no longer featured' : 'set to '.($STATUSES[$op] ?? $op))))).'.');
    back('products', array_filter(['cat'=>$_POST['f_cat'] ?? '', 'q'=>$_POST['f_q'] ?? '']));
  }

  if($a === 'product_save'){
    $old = $str('id'); $new = $old === '' ? slugify($str('slug') ?: $str('name')) : $old;
    if($str('name') === '' || parse_price($str('price')) === null){ note('A product needs a name and a price.', 'err'); back('product', ['id'=>$old]); }
    if($old === '' && ($new === '' || isset($STORE['products'][$new]))){ note('That page address is already used by another product.', 'err'); back('product'); }
    $p = $STORE['products'][$new] ?? ['order'=>count($STORE['products']) + 1, 'images'=>[]];
    $p['name'] = $str('name'); $p['price'] = parse_price($str('price'));
    foreach(['sku','strain','edition','description'] as $k) $p[$k] = $str($k);
    $p['pack'] = (int)$str('pack'); $p['order'] = (int)$str('order');
    $p['status'] = isset($STATUSES[$str('status')]) ? $str('status') : 'active';
    $p['cats'] = array_values(array_filter((array)($_POST['cats'] ?? []), fn($k)=>isset($STORE['categories'][$k])));
    $p['featured'] = !empty($_POST['featured']);
    /* flavors: one per line, optionally "Name | price | SKU" */
    $p['options'] = []; $seen = [];
    foreach(preg_split('/\R/', $str('options')) as $ln){
      $bits = array_map('trim', explode('|', $ln)); if($bits[0] === '' || isset($seen[slugify($bits[0])])) continue; $seen[slugify($bits[0])] = 1;
      $op = isset($bits[1]) ? parse_price($bits[1]) : null;
      $p['options'][] = ['name'=>$bits[0], 'sku'=>$bits[2] ?? '', 'price'=>$op !== null && $op != $p['price'] ? $op : null];
    }
    $p['option_label'] = $str('option_label') ?: 'Flavor';
    /* images: one per line, first is the main photo; uploads are added to the end */
    $p['images'] = array_values(array_unique(array_filter(array_map('trim', preg_split('/\R/', $str('images'))), fn($u)=>preg_match('#^(https?://|uploads/)#i', $u))));
    [$ups, $uerrs] = save_uploads('upload', $new);
    foreach($uerrs as $e) note($e, 'err');
    $p['images'] = array_merge($p['images'], $ups);
    $STORE['products'][$new] = $p;
    store_save($STORE);
    note('Saved '.$p['name'].'.');
    back('product', ['id'=>$new]);
  }

  if($a === 'product_delete' && isset($STORE['products'][$str('id')])){
    $n = $STORE['products'][$str('id')]['name']; unset($STORE['products'][$str('id')]); store_save($STORE);
    note("Deleted $n."); back('products');
  }

  if($a === 'cat_add'){
    if($str('name') === ''){ note('Enter a category name.', 'err'); back('categories'); }
    $k = category_add($STORE, $str('name')); store_save($STORE);
    note('Category created. Add products to it below, or from the Products list.'); back('category', ['k'=>$k]);
  }

  if($a === 'cat_save' && isset($STORE['categories'][$str('k')])){
    $k = $str('k'); $c = &$STORE['categories'][$k];
    if($str('name') === ''){ note('Enter a category name.', 'err'); back('category', ['k'=>$k]); }
    $c['name'] = $str('name'); $c['menu'] = !empty($_POST['menu']); $c['home'] = !empty($_POST['home']); $c['order'] = (int)$str('order');
    foreach(['title','desc','h1','intro'] as $f) $c[$f] = $str($f);
    if(($c['content'] ?? '') === '') $c['guide'] = $str('guide');
    if(empty($c['builtin'])){
      $path = clean_path($str('slug')) ?: 'collections/'.$k;
      if(path_taken($STORE, $path, $k)) note("The address /$path is already used, so the page address was not changed.", 'err');
      else $c['slug'] = $path;
    }
    unset($c);
    if(isset($_POST['members'])){
      $in = array_flip((array)($_POST['in'] ?? []));
      foreach($STORE['products'] as $id=>&$p){
        $has = in_array($k, $p['cats'] ?? [], true);
        if(isset($in[$id]) && !$has) $p['cats'][] = $k;
        if(!isset($in[$id]) && $has) $p['cats'] = array_values(array_diff($p['cats'], [$k]));
      }
      unset($p);
    }
    store_save($STORE); note('Category saved.'); back('category', ['k'=>$k]);
  }

  if($a === 'cat_list'){
    foreach((array)($_POST['order'] ?? []) as $k=>$o) if(isset($STORE['categories'][$k])){
      $STORE['categories'][$k]['order'] = (int)$o;
      $STORE['categories'][$k]['menu'] = !empty($_POST['menu'][$k]);
      $STORE['categories'][$k]['home'] = !empty($_POST['home'][$k]);
    }
    store_save($STORE); note('Categories saved.'); back('categories');
  }

  if($a === 'cat_delete' && isset($STORE['categories'][$str('k')]) && empty($STORE['categories'][$str('k')]['builtin'])){
    $k = $str('k'); $n = $STORE['categories'][$k]['name']; unset($STORE['categories'][$k]);
    foreach($STORE['products'] as &$p) $p['cats'] = array_values(array_diff($p['cats'] ?? [], [$k])); unset($p);
    store_save($STORE); note("Deleted the category $n. Its products are still in the shop."); back('categories');
  }

  if($a === 'settings'){
    $s = &$STORE['settings'];
    foreach(['brand','support_hours','google_verify','bing_verify','from_name','smtp_host','smtp_user'] as $k) $s[$k] = $str($k);
    /* a pasted full <meta …> tag or "google-site-verification=…" record: keep only the code */
    foreach(['google_verify','bing_verify'] as $k){
      if(preg_match('/content\s*=\s*["\']([^"\']+)["\']/i', $s[$k], $m)) $s[$k] = $m[1];
      $s[$k] = trim(preg_replace('/^google-site-verification\s*[=:]\s*/i', '', $s[$k]), " \"'");
    }
    foreach(['order_email','support_email','wholesale_email','from_email'] as $k){
      $v = $str($k); if(filter_var($v, FILTER_VALIDATE_EMAIL)) $s[$k] = $v; else note('“'.$v.'” is not a valid email address, so it was not saved.', 'err');
    }
    $d = strtolower(rtrim($str('domain'), '/')); if(!preg_match('#^https?://#i', $d)) $d = 'https://'.$d;
    $d = preg_replace('#^(https?://[^/]+).*$#', '$1', $d);
    if(filter_var($d, FILTER_VALIDATE_URL)){
      /* moving to a new domain: addresses still on the old domain follow it */
      $oh = preg_replace('#^www\.#', '', (string)parse_url($s['domain'], PHP_URL_HOST)); $nh = preg_replace('#^www\.#', '', (string)parse_url($d, PHP_URL_HOST));
      if($oh !== '' && $oh !== $nh) foreach(['order_email','support_email','wholesale_email','from_email','smtp_user'] as $k) $s[$k] = preg_replace('#@'.preg_quote($oh, '#').'$#i', '@'.$nh, $s[$k]);
      $s['domain'] = $d;
    } else note('The website address is not valid, so it was not changed.', 'err');
    $s['smtp_port'] = (int)$str('smtp_port') ?: 465;
    $s['smtp_secure'] = in_array($str('smtp_secure'), ['ssl','tls','none'], true) ? $str('smtp_secure') : 'ssl';
    if($str('smtp_pass') !== '') $s['smtp_pass'] = $_POST['smtp_pass'];
    if(!empty($_POST['smtp_clear'])) $s['smtp_pass'] = '';
    foreach(['regular','express'] as $k){
      $in = (array)($_POST['ship'][$k] ?? []); $cur = $s['shipping'][$k] ?? [];
      $s['shipping'][$k] = ['label'=>trim((string)($in['label'] ?? '')) ?: ($cur['label'] ?? ucfirst($k).' shipping'), 'note'=>trim((string)($in['note'] ?? '')),
        'price'=>parse_price((string)($in['price'] ?? '')) ?? (float)($cur['price'] ?? 0), 'free_over'=>parse_price((string)($in['free_over'] ?? '')) ?? 0, 'enabled'=>!empty($in['enabled'])];
    }
    $s['min_order'] = parse_price($str('min_order')) ?? 0;
    $s['announcement'] = $str('announcement');
    if(!array_filter(array_column($s['shipping'], 'enabled'))){ $s['shipping']['regular']['enabled'] = true; note('At least one shipping option must stay on, so Regular shipping was kept on.', 'err'); }
    $s['pretty_urls'] = !empty($_POST['pretty_urls']);
    if(!empty($_POST['remove_logo'])) $s['logo'] = '';
    [$up, $uerr] = save_upload('logo', 'logo');
    if($uerr) note($uerr, 'err');
    if($up) $s['logo'] = $up;
    unset($s);
    store_save($STORE); note('Settings saved.'); back('settings');
  }

  if($a === 'payments'){
    $list = []; $seen = [];
    foreach((array)($_POST['pm'] ?? []) as $m){
      $name = trim((string)($m['name'] ?? '')); if($name === '' || !empty($m['delete'])) continue;
      $id = slugify((string)($m['id'] ?? '')) ?: slugify($name); while(isset($seen[$id])) $id .= '-2'; $seen[$id] = 1;
      $list[] = ['id'=>$id, 'name'=>$name, 'note'=>trim((string)($m['note'] ?? '')), 'details'=>trim((string)($m['details'] ?? '')),
        'discount'=>max(0, min(90, (float)preg_replace('/[^0-9.]/', '', (string)($m['discount'] ?? '0')))), 'enabled'=>!empty($m['enabled']), 'order'=>(int)($m['order'] ?? 0)];
    }
    usort($list, fn($x, $y)=>$x['order'] <=> $y['order']);
    $STORE['settings']['payment_methods'] = array_map(function($m){ unset($m['order']); return $m; }, $list);
    $STORE['settings']['payment_note'] = $str('payment_note');
    store_save($STORE);
    note(array_filter(array_column($list, 'enabled')) ? 'Payment methods saved.' : 'Saved. No payment method is turned on, so checkout tells customers you will email payment details.');
    back('payments');
  }

  if($a === 'test_email'){
    $ok = shop_mail($STORE['settings']['order_email'], 'Test email from '.$STORE['settings']['brand'], "This is a test email from your store admin.\nIf you can read this, order emails will reach this inbox.\n");
    $ok ? note('Test email sent to '.$STORE['settings']['order_email'].'. Check that inbox (and its spam folder).') : note('The test email failed: '.$GLOBALS['MAIL_ERROR'], 'err');
    back('settings');
  }

  if($a === 'password'){
    if(!password_verify((string)($_POST['current'] ?? ''), $auth['hash'])){ note('Your current password is wrong.', 'err'); back('settings'); }
    if(strlen((string)($_POST['new'] ?? '')) < 10){ note('Use at least 10 characters for the new password.', 'err'); back('settings'); }
    $auth['hash'] = password_hash($_POST['new'], PASSWORD_DEFAULT); if($str('user') !== '') $auth['user'] = $str('user');
    guarded_write($AUTH_FILE, $auth); note('Admin login updated.'); back('settings');
  }

  if($a === 'order_status' && ($o = order_load($str('ref'))) && isset($ORDER_STATUSES[$str('status')])){
    $o['status'] = $str('status'); order_save($o); note("Order {$o['ref']} marked {$ORDER_STATUSES[$o['status']]}.");
    back($str('back') === 'order' ? 'order' : 'orders', $str('back') === 'order' ? ['ref'=>$o['ref']] : []);
  }
}

$tab = $_GET['t'] ?? 'orders';
$flash = $_SESSION['admin_flash'] ?? []; unset($_SESSION['admin_flash']);
$CATS = sorted_categories($STORE['categories']);
$S = $STORE['settings'];
?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Admin · <?= h($S['brand']) ?></title>
<link rel="icon" href="<?= h($S['logo'] ? img_src($S['logo']) : 'assets/favicon.png') ?>">
<style>
:root{--bg:#000;--s1:#0b0b0c;--s2:#121214;--s3:#1a1a1d;--line:rgba(255,255,255,.08);--line2:rgba(255,255,255,.16);--text:#f5f5f7;--muted:#a1a1a6;--dim:#6e6e73;--gold:#d6a649;--red:#ff8a7a;--green:#8be0a4;
  --font:-apple-system,BlinkMacSystemFont,"SF Pro Text","Inter","Segoe UI",Roboto,Helvetica,Arial,sans-serif}
*{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font:14.5px/1.55 var(--font);-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none}
button,input,select,textarea{font:inherit;color:inherit}
.wrap{width:min(1240px,100% - 40px);margin-inline:auto}
header{border-bottom:1px solid var(--line);background:rgba(0,0,0,.85);backdrop-filter:blur(16px);position:sticky;top:0;z-index:10}
.bar{display:flex;align-items:center;gap:22px;height:62px}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:-.04em;font-size:1.15rem}
.brand img{width:34px;height:34px;object-fit:contain}
.brand small{font-size:.62rem;letter-spacing:.18em;color:var(--gold);font-weight:600;text-transform:uppercase}
nav.tabs{display:flex;gap:2px;flex:1;overflow-x:auto}
nav.tabs a{padding:8px 14px;border-radius:9px;color:var(--muted);white-space:nowrap}
nav.tabs a:hover{color:var(--text)}
nav.tabs a.on{color:var(--text);background:var(--s3)}
.right{display:flex;gap:8px;align-items:center}
main{padding:34px 0 80px}
h1{font-size:1.7rem;letter-spacing:-.03em;font-weight:600;margin-bottom:6px}
h2{font-size:1.1rem;letter-spacing:-.02em;font-weight:600;margin-bottom:14px}
.muted{color:var(--muted)} .dim{color:var(--dim)} .small{font-size:.85rem}
.head{display:flex;justify-content:space-between;align-items:flex-end;gap:16px;flex-wrap:wrap;margin-bottom:24px}
.card{background:var(--s1);border:1px solid var(--line);border-radius:16px;padding:24px;margin-bottom:18px}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;height:38px;padding:0 16px;border-radius:999px;background:#f5f5f7;color:#000;font-weight:500;font-size:.88rem;border:0;cursor:pointer;white-space:nowrap}
.btn:hover{background:#fff}
.btn.line{background:transparent;color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.btn.line:hover{background:var(--s3)}
.btn.red{background:transparent;color:var(--red);box-shadow:inset 0 0 0 1px rgba(255,138,122,.4)}
.btn.sm{height:32px;padding:0 12px;font-size:.82rem}
input[type=text],input[type=email],input[type=password],input[type=number],input[type=url],input[type=search],select,textarea{height:40px;padding:0 12px;background:var(--s2);border:1px solid var(--line2);border-radius:10px;outline:none;width:100%}
textarea{height:auto;min-height:110px;padding:10px 12px;resize:vertical}
input:focus,select:focus,textarea:focus{border-color:var(--gold)}
input[type=checkbox],input[type=radio]{accent-color:var(--gold);width:16px;height:16px}
label.f{display:flex;flex-direction:column;gap:6px;font-size:.82rem;color:var(--muted)}
label.f .hint{color:var(--dim);font-size:.78rem}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.stack{display:flex;flex-direction:column;gap:14px}
.row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
.check{display:flex;gap:10px;align-items:center;cursor:pointer}
table{width:100%;border-collapse:collapse}
th,td{text-align:left;padding:12px 10px;border-bottom:1px solid var(--line);vertical-align:middle}
th{font-size:.72rem;letter-spacing:.12em;text-transform:uppercase;color:var(--dim);font-weight:600}
tr:hover td{background:rgba(255,255,255,.015)}
td.r,th.r{text-align:right}
.thumb{width:44px;height:44px;border-radius:10px;background:var(--s3);overflow:hidden;display:grid;place-items:center;font-size:.7rem;color:var(--dim)}
.thumb img{width:100%;height:100%;object-fit:cover}
.chip{display:inline-block;padding:2px 9px;border-radius:999px;font-size:.75rem;background:var(--s3);color:var(--muted);margin:2px 4px 2px 0;white-space:nowrap}
.st{font-size:.78rem;padding:3px 9px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2);color:var(--muted);white-space:nowrap}
.st.active,.st.paid,.st.shipped{color:var(--green);box-shadow:inset 0 0 0 1px rgba(139,224,164,.35)}
.st.soldout,.st.cancelled{color:var(--red);box-shadow:inset 0 0 0 1px rgba(255,138,122,.35)}
.st.new{color:var(--gold);box-shadow:inset 0 0 0 1px rgba(214,166,73,.4)}
.flash{padding:12px 16px;border-radius:12px;margin-bottom:12px;background:rgba(139,224,164,.07);border:1px solid rgba(139,224,164,.25)}
.flash.err{background:rgba(255,138,122,.07);border-color:rgba(255,138,122,.3);color:#ffc2b8}
.bulk{position:sticky;top:62px;z-index:5;display:flex;gap:10px;align-items:center;flex-wrap:wrap;padding:12px 14px;margin-bottom:14px;border-radius:14px;background:rgba(18,18,20,.96);border:1px solid var(--line2)}
.bulk select{width:auto;min-width:180px}
.filters{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:14px}
.filters input,.filters select{width:auto;min-width:200px}
.login{max-width:400px;margin:10vh auto;padding:36px}
.logo-prev{width:120px;height:120px;border-radius:16px;background:var(--s3);display:grid;place-items:center;overflow:hidden}
.logo-prev img{width:100%;height:100%;object-fit:contain}
.memb{max-height:420px;overflow:auto;border:1px solid var(--line);border-radius:12px;padding:6px 12px}
.memb label{display:flex;gap:10px;align-items:center;padding:8px 0;border-bottom:1px solid var(--line);cursor:pointer}
.memb label:last-child{border-bottom:0}
code{font-family:ui-monospace,Menlo,monospace;font-size:.85em;background:var(--s3);padding:2px 6px;border-radius:6px}
.report li{margin:3px 0 3px 18px}
.chip.gold{background:rgba(214,166,73,.14);color:var(--gold)}
.gallery{display:flex;flex-wrap:wrap;gap:8px}
.gi{position:relative;width:86px;height:86px;border-radius:12px;overflow:hidden;background:var(--s3)}
.gi img{width:100%;height:100%;object-fit:cover}
.gi .chip{position:absolute;left:4px;bottom:4px;margin:0;font-size:.68rem}
.ship{padding:14px 0;border-top:1px solid var(--line);display:flex;flex-direction:column;gap:10px}
.ship:first-of-type{border-top:0;padding-top:0}
.pm-new{border-style:dashed}
@media (max-width:820px){.grid2,.grid3{grid-template-columns:1fr}.hide-sm{display:none}}
</style>
</head>
<body>
<?php if(!$signed_in): ?>
  <div class="card login">
    <div class="brand" style="margin-bottom:22px"><img src="<?= h($S['logo'] ? img_src($S['logo']) : 'assets/hitz-logo-128.jpg') ?>" alt="" style="mix-blend-mode:lighten">HITZ <small>Admin</small></div>
    <?php foreach($flash as [$t, $m]): ?><div class="flash <?= $t === 'err' ? 'err' : '' ?>"><?= h($m) ?></div><?php endforeach; ?>
    <form method="post" class="stack">
      <?= csrf_field() ?><input type="hidden" name="action" value="<?= $auth ? 'login' : 'setup' ?>">
      <?php if(!$auth): ?><p class="muted small">Create your admin login. To prove you own this website, open <b>data/setup-key.php</b> in your hosting File Manager and copy the key shown there.</p>
      <label class="f">Setup key<input type="text" name="key" required autocomplete="off" spellcheck="false"></label><?php endif; ?>
      <label class="f">Username<input type="text" name="user" required autocomplete="username"></label>
      <label class="f">Password<input type="password" name="pass" required autocomplete="<?= $auth ? 'current-password' : 'new-password' ?>" <?= $auth ? '' : 'minlength="10"' ?>><?php if(!$auth): ?><span class="hint">At least 10 characters.</span><?php endif; ?></label>
      <button class="btn" type="submit"><?= $auth ? 'Sign in' : 'Create login' ?></button>
    </form>
  </div>
<?php else: ?>
<header><div class="wrap bar">
  <a class="brand" href="admin.php"><img src="<?= h($S['logo'] ? img_src($S['logo']) : 'assets/hitz-logo-128.jpg') ?>" alt="" style="mix-blend-mode:lighten">HITZ <small>Admin</small></a>
  <nav class="tabs">
    <?php foreach(['orders'=>'Orders', 'products'=>'Products', 'import'=>'Import CSV', 'categories'=>'Categories', 'payments'=>'Payments', 'settings'=>'Settings'] as $k=>$l):
      $on = $tab === $k || ($tab === 'product' && $k === 'products') || ($tab === 'category' && $k === 'categories') || ($tab === 'order' && $k === 'orders'); ?>
      <a href="admin.php?t=<?= $k ?>" class="<?= $on ? 'on' : '' ?>"><?= $l ?></a>
    <?php endforeach; ?>
  </nav>
  <div class="right">
    <a class="btn line sm" href="<?= h(site_url()) ?>" target="_blank">View site</a>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="logout"><button class="btn line sm" type="submit">Sign out</button></form>
  </div>
</div></header>
<main class="wrap">
<?php foreach($flash as [$t, $m]): ?><div class="flash <?= $t === 'err' ? 'err' : '' ?>"><?= h($m) ?></div><?php endforeach; ?>

<?php if($tab === 'orders'): $orders = orders_all(); ?>
  <div class="head"><div><h1>Orders</h1><p class="muted"><?= count($orders) ?> order<?= count($orders) === 1 ? '' : 's' ?>. New orders are also emailed to <?= h($S['order_email']) ?>.</p></div></div>
  <?php if(!$orders): ?><div class="card muted">No orders yet.</div><?php else: ?>
  <div class="card" style="padding:8px 14px"><table>
    <thead><tr><th>Order</th><th class="hide-sm">Date</th><th>Customer</th><th class="hide-sm">Payment</th><th class="r">Total</th><th>Status</th></tr></thead>
    <tbody><?php foreach($orders as $o): ?>
      <tr>
        <td><a href="admin.php?t=order&amp;ref=<?= h($o['ref']) ?>"><b><?= h($o['ref']) ?></b></a></td>
        <td class="hide-sm dim"><?= h($o['time']) ?></td>
        <td><?= h($o['name']) ?><div class="dim small"><?= h($o['city'].', '.$o['state']) ?></div></td>
        <td class="hide-sm"><?= h($o['payment']) ?></td>
        <td class="r"><?= money($o['total']) ?></td>
        <td><form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="action" value="order_status"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
          <select name="status" onchange="this.form.submit()" style="width:auto"><?php foreach($ORDER_STATUSES as $k=>$l): ?><option value="<?= $k ?>"<?= ($o['status'] ?? 'new') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></form></td>
      </tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php endif; ?>

<?php elseif($tab === 'order' && ($o = order_load($_GET['ref'] ?? ''))): ?>
  <div class="head"><div><a class="dim small" href="admin.php?t=orders">← Orders</a><h1><?= h($o['ref']) ?></h1><p class="muted"><?= h($o['time']) ?></p></div>
    <form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="action" value="order_status"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><input type="hidden" name="back" value="order">
      <select name="status" onchange="this.form.submit()" style="width:auto"><?php foreach($ORDER_STATUSES as $k=>$l): ?><option value="<?= $k ?>"<?= ($o['status'] ?? 'new') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></form></div>
  <div class="grid2">
    <div class="card"><h2>Items</h2><table><tbody>
      <?php foreach($o['lines'] as $l): ?><tr><td><?= (int)$l['qty'] ?> × <?= h($l['name']) ?><?php if(($l['option'] ?? '') !== ''): ?> — <b><?= h($l['option']) ?></b><?php endif; ?><div class="dim small"><?= money($l['unit'] ?? 0) ?> each<?= !empty($l['sku']) ? ' · '.h($l['sku']) : '' ?></div></td><td class="r"><?= money($l['total']) ?></td></tr><?php endforeach; ?>
      <?php if(isset($o['goods'])): ?><tr><td class="muted">Subtotal</td><td class="r"><?= money($o['goods']) ?></td></tr><?php endif; ?>
      <?php if(!empty($o['discount'])): ?><tr><td class="muted">Payment discount (<?= (float)$o['discount_pct'] ?>%)</td><td class="r">−<?= money($o['discount']) ?></td></tr><?php endif; ?>
      <tr><td class="muted">Shipping · <?= h($o['ship_label']) ?></td><td class="r"><?= $o['shipping'] > 0 ? money($o['shipping']) : 'Free' ?></td></tr>
      <tr><td><b>Total</b></td><td class="r"><b><?= money($o['total']) ?></b></td></tr>
    </tbody></table>
    <p class="small muted" style="margin-top:14px">Payment method: <b><?= h($o['payment']) ?></b>. <?= ($o['payment_details'] ?? '') !== '' ? 'The customer was shown your payment instructions for this method.' : 'Text or email the customer your payment tag or wallet for this method and quote '.h($o['ref']).'. The order is held for 48 hours.' ?></p></div>
    <div class="card"><h2>Customer</h2>
      <p><?= h($o['name']) ?><br><a href="mailto:<?= h($o['email']) ?>?subject=<?= rawurlencode('Your order '.$o['ref']) ?>"><?= h($o['email']) ?></a><br><?= h($o['phone']) ?></p>
      <p style="margin-top:14px" class="muted"><?= h($o['address1']) ?><br><?php if($o['address2'] !== ''): ?><?= h($o['address2']) ?><br><?php endif; ?><?= h($o['city'].', '.$o['state'].' '.$o['zip']) ?><br>United States</p>
      <?php if($o['notes'] !== ''): ?><p style="margin-top:14px"><b>Notes</b><br><span class="muted" style="white-space:pre-line"><?= h($o['notes']) ?></span></p><?php endif; ?>
      <p class="small dim" style="margin-top:14px">Email to shop: <?= !empty($o['mail_shop']) ? 'sent' : 'failed' ?> · Email to customer: <?= !empty($o['mail_customer']) ? 'sent' : 'failed' ?></p>
    </div>
  </div>

<?php elseif($tab === 'products'):
  $fq = trim((string)($_GET['q'] ?? '')); $fc = (string)($_GET['cat'] ?? '');
  $list = array_filter(sorted_products($STORE['products']), function($p) use ($fq, $fc){
    if($fq !== '' && stripos($p['name'].' '.($p['sku'] ?? ''), $fq) === false) return false;
    if($fc === '_none') return empty($p['cats']);
    if($fc !== '' && !in_array($fc, $p['cats'] ?? [], true)) return false;
    return true;
  }); ?>
  <div class="head"><div><h1>Products</h1><p class="muted"><?= count($STORE['products']) ?> products. Tick products, then add them to a category.</p></div>
    <div class="row"><a class="btn line" href="admin.php?t=import">Import CSV</a><a class="btn" href="admin.php?t=product">Add product</a></div></div>
  <form class="filters" method="get"><input type="hidden" name="t" value="products">
    <input type="search" name="q" value="<?= h($fq) ?>" placeholder="Search name or SKU">
    <select name="cat" onchange="this.form.submit()"><option value="">All categories</option><option value="_none"<?= $fc === '_none' ? ' selected' : '' ?>>Not in any category</option>
      <?php foreach($CATS as $k=>$c): ?><option value="<?= h($k) ?>"<?= $fc === $k ? ' selected' : '' ?>><?= h($c['name']) ?></option><?php endforeach; ?></select>
    <button class="btn line" type="submit">Filter</button>
  </form>
  <form method="post" id="bulkForm">
    <?= csrf_field() ?><input type="hidden" name="action" value="bulk"><input type="hidden" name="f_cat" value="<?= h($fc) ?>"><input type="hidden" name="f_q" value="<?= h($fq) ?>">
    <div class="bulk">
      <b id="selCount">0 selected</b>
      <select name="op" id="bulkOp">
        <option value="addcat">Add to category</option>
        <option value="movecat">Move to category (only this one)</option>
        <option value="removecat">Remove from category</option>
        <option value="active">Mark active</option>
        <option value="soldout">Mark sold out</option>
        <option value="hidden">Hide from shop</option>
        <option value="feature">Feature in homepage hero</option>
        <option value="unfeature">Remove from homepage hero</option>
        <option value="delete">Delete</option>
      </select>
      <select name="cat" id="bulkCat"><?php foreach($CATS as $k=>$c): ?><option value="<?= h($k) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select>
      <button class="btn" type="submit">Apply</button>
      <a class="btn line sm" href="admin.php?t=categories" style="margin-left:auto">New category</a>
    </div>
    <div class="card" style="padding:8px 14px">
    <?php if(!$list): ?><p class="muted" style="padding:14px 0">No products match.</p><?php else: ?>
    <table>
      <thead><tr><th style="width:30px"><input type="checkbox" id="all" aria-label="Select all"></th><th style="width:56px"></th><th>Product</th><th class="r">Price</th><th class="hide-sm">Categories</th><th>Status</th></tr></thead>
      <tbody><?php foreach($list as $id=>$p): ?>
        <tr>
          <td><input type="checkbox" name="ids[]" value="<?= h($id) ?>" class="pick"></td>
          <td><div class="thumb"><?= ($im = product_images($p)) ? '<img src="'.h(img_src($im[0])).'" alt="" loading="lazy">' : 'No photo' ?></div></td>
          <td><a href="admin.php?t=product&amp;id=<?= h($id) ?>"><b><?= h($p['name']) ?></b></a><?= !empty($p['featured']) ? ' <span class="chip gold">Featured</span>' : '' ?><?= count($im) > 1 ? ' <span class="dim small">'.count($im).' photos</span>' : '' ?><div class="dim small"><?= h(($p['sku'] ?? '') !== '' ? $p['sku'].' · ' : '') ?>/products/<?= h($id) ?></div></td>
          <td class="r"><?php $pr = array_map(fn($o)=>option_price($p, $o), $p['options'] ?? []) ?: [(float)$p['price']]; echo min($pr) == max($pr) ? money(min($pr)) : money(min($pr)).'–'.money(max($pr)); ?><?php if(!empty($p['options'])): ?><div class="dim small"><?= count($p['options']) ?> <?= h(strtolower($p['option_label'] ?? 'flavor')) ?>s</div><?php endif; ?></td>
          <td class="hide-sm"><?php foreach($p['cats'] ?? [] as $k) if(isset($CATS[$k])) echo '<span class="chip">'.h($CATS[$k]['name']).'</span>'; if(empty($p['cats'])) echo '<span class="dim small">—</span>'; ?></td>
          <td><span class="st <?= h($p['status'] ?? 'active') ?>"><?= h($STATUSES[$p['status'] ?? 'active']) ?></span></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table>
    <?php endif; ?>
    </div>
  </form>
  <script>
  (function(){
    var picks = document.querySelectorAll('.pick'), all = document.getElementById('all'), cnt = document.getElementById('selCount'), op = document.getElementById('bulkOp'), cat = document.getElementById('bulkCat');
    function upd(){ var n = document.querySelectorAll('.pick:checked').length; cnt.textContent = n + ' selected'; }
    picks.forEach(function(p){ p.addEventListener('change', upd); });
    if(all) all.addEventListener('change', function(){ picks.forEach(function(p){ p.checked = all.checked; }); upd(); });
    function vis(){ cat.style.display = /cat$/.test(op.value) ? '' : 'none'; }
    op.addEventListener('change', vis); vis();
    document.getElementById('bulkForm').addEventListener('submit', function(e){ if(op.value === 'delete' && !confirm('Delete the selected products? This cannot be undone.')) e.preventDefault(); });
  })();
  </script>

<?php elseif($tab === 'product'):
  $pid = (string)($_GET['id'] ?? ''); $p = $STORE['products'][$pid] ?? null; $isnew = !$p;
  $p = $p ?? ['name'=>'', 'price'=>'', 'sku'=>'', 'strain'=>'', 'edition'=>'', 'pack'=>0, 'description'=>'', 'images'=>[], 'featured'=>false, 'cats'=>[], 'options'=>[], 'option_label'=>'Flavor', 'status'=>'active', 'order'=>count($STORE['products']) + 1];
  $imgs = product_images($p); ?>
  <div class="head"><div><a class="dim small" href="admin.php?t=products">← Products</a><h1><?= $isnew ? 'Add product' : h($p['name']) ?></h1>
    <?php if(!$isnew): ?><p class="muted small"><a href="<?= h(site_url('products/'.$pid)) ?>" target="_blank"><?= h(rtrim($S['domain'], '/').'/products/'.$pid) ?></a></p><?php endif; ?></div></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="action" value="product_save"><input type="hidden" name="id" value="<?= h($isnew ? '' : $pid) ?>">
    <div class="grid2" style="align-items:start">
      <div class="card stack">
        <label class="f">Product name<input type="text" name="name" required value="<?= h($p['name']) ?>"></label>
        <?php if($isnew): ?><label class="f">Page address (optional)<input type="text" name="slug" placeholder="made from the name"><span class="hint">The product page is /products/<i>address</i>.</span></label><?php endif; ?>
        <div class="grid2">
          <label class="f">Price (USD)<input type="text" name="price" required inputmode="decimal" value="<?= $p['price'] === '' ? '' : h(number_format((float)$p['price'], 2, '.', '')) ?>"></label>
          <label class="f">SKU<input type="text" name="sku" value="<?= h($p['sku'] ?? '') ?>"></label>
        </div>
        <div class="grid3">
          <label class="f">Strain type<select name="strain"><option value="">—</option><?php foreach(['Indica','Sativa','Hybrid'] as $s): ?><option<?= ($p['strain'] ?? '') === $s ? ' selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select></label>
          <label class="f">Edition<input type="text" name="edition" value="<?= h($p['edition'] ?? '') ?>" placeholder="Gen 7, Infinity…"></label>
          <label class="f">Pack size<input type="number" name="pack" min="0" value="<?= (int)($p['pack'] ?? 0) ?: '' ?>" placeholder="10, 25…"></label>
        </div>
        <label class="f">Description<textarea name="description" rows="6"><?= h($p['description'] ?? '') ?></textarea></label>
        <div class="grid2" style="grid-template-columns:1fr 2fr">
          <label class="f">Option name<input type="text" name="option_label" value="<?= h($p['option_label'] ?? 'Flavor') ?>" placeholder="Flavor"><span class="hint">Flavor, Strain, Size…</span></label>
          <label class="f">Flavors / options<textarea name="options" rows="6" placeholder="Blue Dream&#10;Mango Lemonade&#10;Pink Champagne | 26.99 | HITZ-G8-PC"><?= h(implode("\n", array_map(fn($o)=>$o['name'].((isset($o['price']) && $o['price'] !== null && $o['price'] !== '') || ($o['sku'] ?? '') !== '' ? ' | '.((isset($o['price']) && $o['price'] !== null && $o['price'] !== '') ? number_format((float)$o['price'], 2, '.', '') : '').(($o['sku'] ?? '') !== '' ? ' | '.$o['sku'] : '') : ''), $p['options'] ?? []))) ?></textarea><span class="hint">One per line. Shoppers must pick one before adding to cart. Add “| price” for a different price and “| price | SKU” for its own SKU. Leave empty for no choice.</span></label>
        </div>
        <div class="grid2">
          <label class="f">Status<select name="status"><?php foreach($STATUSES as $k=>$l): ?><option value="<?= $k ?>"<?= ($p['status'] ?? 'active') === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
          <label class="f">Sort order<input type="number" name="order" value="<?= (int)($p['order'] ?? 0) ?>"><span class="hint">Lower numbers show first.</span></label>
        </div>
      </div>
      <div>
        <div class="card stack"><h2>Categories</h2>
          <?php foreach($CATS as $k=>$c): ?><label class="check"><input type="checkbox" name="cats[]" value="<?= h($k) ?>"<?= in_array($k, $p['cats'] ?? [], true) ? ' checked' : '' ?>><?= h($c['name']) ?> <span class="dim small">/<?= h($c['slug']) ?></span></label><?php endforeach; ?>
          <a class="small dim" href="admin.php?t=categories">Manage categories →</a>
        </div>
        <div class="card stack"><h2>Photos</h2>
          <?php if($imgs): ?><div class="gallery"><?php foreach($imgs as $i=>$src): ?><div class="gi"><img src="<?= h(img_src($src)) ?>" alt=""><?php if($i === 0): ?><span class="chip gold">Main</span><?php endif; ?></div><?php endforeach; ?></div>
          <?php else: ?><p class="small dim">No photos yet. Until you add one, the shop shows a plain black tile with your logo.</p><?php endif; ?>
          <label class="f">Upload photos<input type="file" name="upload[]" multiple accept="image/png,image/jpeg,image/webp,image/gif"><span class="hint">PNG, JPG, WebP or GIF, up to 8 MB each. You can pick several; they are added after the current photos.</span></label>
          <label class="f">Photo list<textarea name="images" rows="4" placeholder="https://… or uploads/…"><?= h(implode("\n", $imgs)) ?></textarea><span class="hint">One per line. The first is the main photo; the second shows when a shopper hovers. Delete a line to remove a photo, or move a line to the top to make it the main photo.</span></label>
          <label class="check small"><input type="checkbox" name="featured" value="1"<?= !empty($p['featured']) ? ' checked' : '' ?>>Feature this product’s main photo in the homepage hero</label>
        </div>
      </div>
    </div>
    <div class="row"><button class="btn" type="submit"><?= $isnew ? 'Add product' : 'Save product' ?></button></div>
  </form>
  <?php if(!$isnew): ?>
  <form method="post" style="margin-top:30px" onsubmit="return confirm('Delete this product?')"><?= csrf_field() ?><input type="hidden" name="action" value="product_delete"><input type="hidden" name="id" value="<?= h($pid) ?>"><button class="btn red sm" type="submit">Delete product</button></form>
  <?php endif; ?>

<?php elseif($tab === 'import'): $rep = $_SESSION['import_report'] ?? null; unset($_SESSION['import_report']); ?>
  <div class="head"><div><h1>Import products from CSV</h1><p class="muted">Upload a spreadsheet saved as CSV. Shopify and WooCommerce exports work too.</p></div>
    <div class="row"><a class="btn line" href="admin.php?dl=template">Download template</a><a class="btn line" href="admin.php?dl=products">Export current products</a></div></div>
  <?php if($rep): ?>
    <div class="card"><h2>Import result</h2>
      <p><?= (int)$rep['added'] ?> added · <?= (int)$rep['updated'] ?> updated · <?= count($rep['skipped']) ?> skipped<?= $rep['cats'] ? ' · '.(int)$rep['cats'].' new categories' : '' ?></p>
      <p class="small dim" style="margin-top:6px">Columns recognised: <?= h(implode(', ', $rep['columns'])) ?></p>
      <?php if($rep['skipped']): ?><ul class="report small muted" style="margin-top:10px"><?php foreach(array_slice($rep['skipped'], 0, 50) as $s): ?><li><?= h($s) ?></li><?php endforeach; ?></ul><?php endif; ?>
      <p style="margin-top:14px"><a class="btn sm" href="admin.php?t=products&amp;cat=_none">Categorise products not in a category →</a></p>
    </div>
  <?php endif; ?>
  <div class="grid2" style="align-items:start">
    <form class="card stack" method="post" enctype="multipart/form-data">
      <?= csrf_field() ?><input type="hidden" name="action" value="import">
      <label class="f">CSV file<input type="file" name="csv" accept=".csv,text/csv" required></label>
      <div class="stack small">
        <label class="check"><input type="radio" name="mode" value="merge" checked>Add new products and update existing ones (matched by ID/handle or SKU)</label>
        <label class="check"><input type="radio" name="mode" value="replace">Replace all products with this file</label>
      </div>
      <label class="check small"><input type="checkbox" name="make_cats" value="1" checked>Create categories from the file’s category column</label>
      <label class="f">Also add every imported product to<select name="assign"><option value="">— no category —</option><?php foreach($CATS as $k=>$c): ?><option value="<?= h($k) ?>"><?= h($c['name']) ?></option><?php endforeach; ?></select></label>
      <div><button class="btn" type="submit">Upload and import</button></div>
    </form>
    <div class="card small">
      <h2>Columns</h2>
      <p class="muted">Only <code>name</code> and <code>price</code> are required. Column names are not case-sensitive.</p>
      <table style="margin-top:10px"><tbody>
        <tr><td><code>name</code></td><td class="muted">Product name (or <code>title</code>)</td></tr>
        <tr><td><code>price</code></td><td class="muted">USD, e.g. 34.99</td></tr>
        <tr><td><code>id</code></td><td class="muted">Page address (or <code>handle</code>). Made from the name if empty.</td></tr>
        <tr><td><code>sku</code></td><td class="muted">Used to match and update existing products</td></tr>
        <tr><td><code>category</code></td><td class="muted">One or more, separated by <code>|</code></td></tr>
        <tr><td><code>options</code></td><td class="muted">Flavors, separated by <code>|</code>. Or one row per flavor with the same <code>id</code>, each with its own price and SKU (Shopify style: <code>Option1 Value</code>).</td></tr>
        <tr><td><code>option_name</code></td><td class="muted">What the choice is called: Flavor, Strain… (Shopify: <code>Option1 Name</code>)</td></tr>
        <tr><td><code>strain</code></td><td class="muted">Indica, Sativa or Hybrid</td></tr>
        <tr><td><code>edition</code></td><td class="muted">e.g. Gen 7, Infinity</td></tr>
        <tr><td><code>pack</code></td><td class="muted">Units per case for wholesale (10, 25…)</td></tr>
        <tr><td><code>description</code></td><td class="muted">Text shown on the product page</td></tr>
        <tr><td><code>images</code></td><td class="muted">One or more image URLs (https://…), separated by <code>|</code>. The first is the main photo. Also read from <code>image</code>, <code>image src</code>, <code>photos</code>.</td></tr>
        <tr><td><code>status</code></td><td class="muted">active, sold out or hidden; a stock number of 0 means sold out</td></tr>
      </tbody></table>
    </div>
  </div>

<?php elseif($tab === 'categories'): ?>
  <div class="head"><div><h1>Categories</h1><p class="muted">Each category is its own page. “In menu” adds it to the Shop drop-down; “On homepage” adds a row of its products to the homepage. Both follow this order.</p></div></div>
  <form class="card row" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="cat_add">
    <input type="text" name="name" placeholder="New category name, e.g. Gen 7 Indica" required style="flex:1;min-width:220px"><button class="btn" type="submit">Create category</button></form>
  <form method="post" class="card" style="padding:8px 14px"><?= csrf_field() ?><input type="hidden" name="action" value="cat_list">
    <table>
      <thead><tr><th style="width:90px">Order</th><th>Category</th><th class="hide-sm">Page</th><th class="r">Products</th><th>In menu</th><th>On homepage</th><th></th></tr></thead>
      <tbody><?php foreach($CATS as $k=>$c): ?>
        <tr>
          <td><input type="number" name="order[<?= h($k) ?>]" value="<?= (int)$c['order'] ?>" style="width:70px"></td>
          <td><a href="admin.php?t=category&amp;k=<?= h($k) ?>"><b><?= h($c['name']) ?></b></a><?= ($c['content'] ?? '') !== '' ? ' <span class="chip">SEO page</span>' : (!empty($c['builtin']) ? ' <span class="chip">Department</span>' : '') ?></td>
          <td class="hide-sm"><a class="dim" href="<?= h(site_url($c['slug'])) ?>" target="_blank">/<?= h($c['slug']) ?></a></td>
          <td class="r"><?= count(cat_products($STORE, $k, true)) ?></td>
          <td><input type="checkbox" name="menu[<?= h($k) ?>]" value="1"<?= !empty($c['menu']) ? ' checked' : '' ?> aria-label="Show in menu"></td>
          <td><input type="checkbox" name="home[<?= h($k) ?>]" value="1"<?= !empty($c['home']) ? ' checked' : '' ?> aria-label="Show on homepage"></td>
          <td class="r"><a class="btn line sm" href="admin.php?t=category&amp;k=<?= h($k) ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?></tbody>
    </table>
    <div style="padding:14px 0 8px"><button class="btn" type="submit">Save order, menu and homepage</button></div>
  </form>

<?php elseif($tab === 'category' && isset($STORE['categories'][$_GET['k'] ?? ''])): $k = $_GET['k']; $c = $STORE['categories'][$k]; $built = !empty($c['builtin']); $written = ($c['content'] ?? '') !== ''; ?>
  <div class="head"><div><a class="dim small" href="admin.php?t=categories">← Categories</a><h1><?= h($c['name']) ?></h1>
    <p class="muted small"><a href="<?= h(site_url($c['slug'])) ?>" target="_blank"><?= h(rtrim($S['domain'], '/').'/'.$c['slug']) ?></a></p></div></div>
  <form method="post">
    <?= csrf_field() ?><input type="hidden" name="action" value="cat_save"><input type="hidden" name="k" value="<?= h($k) ?>"><input type="hidden" name="members" value="1">
    <div class="grid2" style="align-items:start">
      <div class="card stack">
        <label class="f">Name (shown in the menu)<input type="text" name="name" required value="<?= h($c['name']) ?>"></label>
        <?php if($written): ?>
          <p class="small muted">This page shows its written SEO content (title, description, headings, FAQ and schema) from the content files, with this category’s products in a grid. Its address is fixed: <code>/<?= h($c['slug']) ?></code></p>
          <input type="hidden" name="title" value="<?= h($c['title']) ?>"><input type="hidden" name="desc" value="<?= h($c['desc']) ?>"><input type="hidden" name="h1" value="<?= h($c['h1']) ?>"><input type="hidden" name="intro" value="<?= h($c['intro']) ?>">
        <?php else: ?>
          <?php if($built): ?><p class="small muted">Store department. Its address is fixed: <code>/<?= h($c['slug']) ?></code></p>
          <?php else: ?><label class="f">Page address<input type="text" name="slug" value="<?= h($c['slug']) ?>"><span class="hint">e.g. collections/gen-7-indica</span></label><?php endif; ?>
          <label class="f">Page heading (H1)<input type="text" name="h1" value="<?= h($c['h1']) ?>" placeholder="<?= h($c['name']) ?>"></label>
          <label class="f">Intro text<textarea name="intro" rows="4"><?= h($c['intro']) ?></textarea></label>
          <label class="f">Guide button<select name="guide"><option value="">— none —</option><?php foreach(json_decode((string)@file_get_contents(__DIR__.'/content/index.json'), true) ?: [] as $gk=>$gc) if($gk !== 'home'): ?><option value="<?= h($gk) ?>"<?= ($c['guide'] ?? '') === $gk ? ' selected' : '' ?>><?= h(mb_strimwidth($gc['h1'], 0, 80, '…')) ?></option><?php endif; ?></select><span class="hint">A button on the department page linking to a guide.</span></label>
          <label class="f">SEO title<input type="text" name="title" value="<?= h($c['title']) ?>" maxlength="70" data-count="60"><span class="hint"><span data-for="title"></span> characters · aim for 60 or fewer</span></label>
          <label class="f">Meta description<textarea name="desc" rows="3" maxlength="200" data-count="155"><?= h($c['desc']) ?></textarea><span class="hint"><span data-for="desc"></span> characters · aim for 155 or fewer</span></label>
        <?php endif; ?>
        <div class="grid2">
          <div class="stack">
            <label class="check"><input type="checkbox" name="menu" value="1"<?= !empty($c['menu']) ? ' checked' : '' ?>>Show in the Shop menu</label>
            <label class="check"><input type="checkbox" name="home" value="1"<?= !empty($c['home']) ? ' checked' : '' ?>>Show a product row on the homepage</label>
          </div>
          <label class="f">Order<input type="number" name="order" value="<?= (int)$c['order'] ?>"></label>
        </div>
      </div>
      <div class="card">
        <h2>Products in this category</h2>
        <p class="small muted" style="margin-bottom:12px">Tick the products that belong here.</p>
        <div class="memb">
          <?php foreach(sorted_products($STORE['products']) as $id=>$p): ?>
            <label><input type="checkbox" name="in[]" value="<?= h($id) ?>"<?= in_array($k, $p['cats'] ?? [], true) ? ' checked' : '' ?>><?= h($p['name']) ?> <span class="dim small" style="margin-left:auto"><?= money($p['price']) ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
    <div class="row"><button class="btn" type="submit">Save category</button></div>
  </form>
  <?php if(!$built): ?>
  <form method="post" style="margin-top:30px" onsubmit="return confirm('Delete this category? Its products stay in the shop.')"><?= csrf_field() ?><input type="hidden" name="action" value="cat_delete"><input type="hidden" name="k" value="<?= h($k) ?>"><button class="btn red sm" type="submit">Delete category</button></form>
  <?php endif; ?>
  <script>document.querySelectorAll('[data-count]').forEach(function(i){ var o = document.querySelector('[data-for="' + i.name + '"]'); function u(){ o.textContent = i.value.length; o.style.color = i.value.length > +i.dataset.count ? 'var(--red)' : ''; } i.addEventListener('input', u); u(); });</script>

<?php elseif($tab === 'payments'): $pms = $S['payment_methods']; $blank = ['id'=>'', 'name'=>'', 'note'=>'', 'details'=>'', 'discount'=>0, 'enabled'=>true]; ?>
  <div class="head"><div><h1>Payments</h1><p class="muted">Customers choose one of the methods that are on. After the order, they see its payment instructions on screen and in their confirmation email.</p></div></div>
  <form method="post" id="pmForm">
    <?= csrf_field() ?><input type="hidden" name="action" value="payments">
    <div class="stack" id="pmList">
    <?php foreach(array_merge($pms, [$blank]) as $i=>$m): $new = $m['name'] === ''; ?>
      <div class="card pm<?= $new ? ' pm-new' : '' ?>">
        <input type="hidden" name="pm[<?= $i ?>][id]" value="<?= h($m['id']) ?>">
        <div class="row" style="margin-bottom:12px">
          <?php if($new): ?><h2 style="margin:0">Add a payment method</h2><?php else: ?>
          <label class="check"><input type="checkbox" name="pm[<?= $i ?>][enabled]" value="1"<?= !empty($m['enabled']) ? ' checked' : '' ?>>On at checkout</label>
          <label class="f" style="flex-direction:row;align-items:center;gap:8px;margin-left:auto">Order<input type="number" name="pm[<?= $i ?>][order]" value="<?= $i + 1 ?>" style="width:70px"></label>
          <label class="check small" style="color:var(--red)"><input type="checkbox" name="pm[<?= $i ?>][delete]" value="1">Delete</label>
          <?php endif; ?>
        </div>
        <?php if($new): ?><input type="hidden" name="pm[<?= $i ?>][enabled]" value="1"><input type="hidden" name="pm[<?= $i ?>][order]" value="<?= $i + 1 ?>"><?php endif; ?>
        <div class="grid2" style="grid-template-columns:1fr 2fr">
          <div class="stack">
            <label class="f">Name shown to customers<input type="text" name="pm[<?= $i ?>][name]" value="<?= h($m['name']) ?>" placeholder="e.g. Zelle, Cash App, Venmo, Bitcoin"></label>
            <label class="f">Short note under the name<input type="text" name="pm[<?= $i ?>][note]" value="<?= h($m['note'] ?? '') ?>" placeholder="e.g. Fast P2P"></label>
            <label class="f">Discount for paying this way (%)<input type="number" name="pm[<?= $i ?>][discount]" min="0" max="90" step="0.5" value="<?= h((float)($m['discount'] ?? 0) ?: '') ?>" placeholder="0"><span class="hint">Taken off the products subtotal at checkout.</span></label>
          </div>
          <label class="f">Payment instructions<textarea name="pm[<?= $i ?>][details]" rows="3" placeholder="e.g. Send to $YourCashtag. Put your order number in the note."><?= h($m['details']) ?></textarea><span class="hint">Shown after the order is placed and in the confirmation email. Leave empty to send your payment tag or wallet yourself by text or email; customers then see the note below instead.</span></label>
        </div>
      </div>
    <?php endforeach; ?>
    </div>
    <div class="card stack">
      <label class="f">Note shown under the payment methods at checkout (and after the order when a method has no instructions)<textarea name="payment_note" rows="3"><?= h($S['payment_note']) ?></textarea></label>
    </div>
    <div class="row"><button class="btn" type="submit">Save payments</button></div>
  </form>

<?php elseif($tab === 'settings'): ?>
  <div class="head"><div><h1>Settings</h1></div></div>
  <form method="post" enctype="multipart/form-data">
    <?= csrf_field() ?><input type="hidden" name="action" value="settings">
    <div class="grid2" style="align-items:start">
      <div>
        <div class="card stack"><h2>Store</h2>
          <label class="f">Store name<input type="text" name="brand" value="<?= h($S['brand']) ?>"></label>
          <label class="f">Website address<input type="text" name="domain" value="<?= h($S['domain']) ?>"><span class="hint">Used for Google, the sitemap and links in emails. Changing it also moves email addresses on the old domain to the new one.</span></label>
          <label class="f">Support hours<input type="text" name="support_hours" value="<?= h($S['support_hours']) ?>"></label>
          <label class="f">Announcement bar (top of every page)<input type="text" name="announcement" value="<?= h($S['announcement'] ?? '') ?>"><span class="hint">Leave empty to hide the bar.</span></label>
          <label class="check small"><input type="checkbox" name="pretty_urls" value="1"<?= !empty($S['pretty_urls']) ? ' checked' : '' ?>>Clean page addresses (/shop, /wholesale…). Needs the included .htaccess file.</label>
        </div>
        <div class="card stack"><h2>Logo</h2>
          <div class="row" style="align-items:flex-start">
            <div class="logo-prev"><?= $S['logo'] ? '<img src="'.h(img_src($S['logo'])).'" alt="">' : '<img src="assets/hitz-logo-128.jpg" alt="Built-in Hitz logo">' ?></div>
            <div class="stack" style="flex:1">
              <label class="f">Upload logo<input type="file" name="logo" accept="image/png,image/jpeg,image/webp"><span class="hint">The Hitz mascot logo is built in. Upload a square image only to replace it. Used in the header, age check, browser tab and Google results.</span></label>
              <?php if($S['logo']): ?><label class="check small"><input type="checkbox" name="remove_logo" value="1">Remove uploaded logo (go back to the built-in one)</label><?php endif; ?>
            </div>
          </div>
        </div>
        <div class="card stack"><h2>Shipping (United States)</h2>
          <?php foreach(['regular'=>'Regular', 'express'=>'Express'] as $k=>$l): $o = $S['shipping'][$k]; ?>
          <div class="ship">
            <label class="check"><input type="checkbox" name="ship[<?= $k ?>][enabled]" value="1"<?= !empty($o['enabled']) ? ' checked' : '' ?>><b><?= $l ?></b></label>
            <div class="grid2">
              <label class="f">Name at checkout<input type="text" name="ship[<?= $k ?>][label]" value="<?= h($o['label']) ?>"></label>
              <label class="f">Delivery note<input type="text" name="ship[<?= $k ?>][note]" value="<?= h($o['note']) ?>"></label>
            </div>
            <div class="grid2">
              <label class="f">Price (USD)<input type="text" name="ship[<?= $k ?>][price]" inputmode="decimal" value="<?= h(number_format((float)$o['price'], 2, '.', '')) ?>"></label>
              <label class="f">Free on orders from (USD)<input type="text" name="ship[<?= $k ?>][free_over]" inputmode="decimal" value="<?= !empty($o['free_over']) ? h(number_format((float)$o['free_over'], 2, '.', '')) : '' ?>" placeholder="never free"></label>
            </div>
          </div>
          <?php endforeach; ?>
          <label class="f">Minimum order (USD, products subtotal)<input type="text" name="min_order" inputmode="decimal" value="<?= h(number_format((float)($S['min_order'] ?? 0), 2, '.', '')) ?>"><span class="hint">Checkout is blocked below this amount. 0 = no minimum.</span></label>
          <p class="small dim">A price of 0 shows as Free. Payment methods and discounts are on the <a href="admin.php?t=payments" style="text-decoration:underline">Payments</a> tab.</p>
        </div>
      </div>
      <div>
        <div class="card stack"><h2>Email</h2>
          <label class="f">New orders are sent to<input type="email" name="order_email" value="<?= h($S['order_email']) ?>"></label>
          <div class="grid2">
            <label class="f">Support email (shown on site)<input type="email" name="support_email" value="<?= h($S['support_email']) ?>"></label>
            <label class="f">Wholesale email (shown on site)<input type="email" name="wholesale_email" value="<?= h($S['wholesale_email']) ?>"></label>
          </div>
          <div class="grid2">
            <label class="f">Send emails from<input type="email" name="from_email" value="<?= h($S['from_email']) ?>"></label>
            <label class="f">Sender name<input type="text" name="from_name" value="<?= h($S['from_name']) ?>"></label>
          </div>
          <p class="small muted" style="margin-top:6px">Outgoing mail server (SMTP). Recommended, so emails don’t land in spam. On Namecheap hosting: create the mailbox in cPanel → Email Accounts, then use mail.hitzdisposable.online (or your server name, e.g. premium68.web-hosting.com), port 465, SSL, with the full mailbox address and its password.</p>
          <div class="grid3">
            <label class="f">SMTP server<input type="text" name="smtp_host" value="<?= h($S['smtp_host']) ?>"></label>
            <label class="f">Port<input type="number" name="smtp_port" value="<?= (int)$S['smtp_port'] ?>"></label>
            <label class="f">Security<select name="smtp_secure"><?php foreach(['ssl'=>'SSL','tls'=>'STARTTLS','none'=>'None'] as $k=>$l): ?><option value="<?= $k ?>"<?= $S['smtp_secure'] === $k ? ' selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></label>
          </div>
          <div class="grid2">
            <label class="f">SMTP username<input type="text" name="smtp_user" value="<?= h($S['smtp_user']) ?>" placeholder="sales@hitzdisposable.online" autocomplete="off"></label>
            <label class="f">SMTP password<input type="password" name="smtp_pass" placeholder="<?= $S['smtp_pass'] !== '' ? 'Saved. Type to change' : '' ?>" autocomplete="new-password"></label>
          </div>
          <p class="small dim">Until the SMTP password is saved, the site uses the server’s built-in mail, which often lands in spam. In cPanel → Email Deliverability, make sure SPF and DKIM show as valid for your domain (press Repair if not).</p>
        </div>
        <div class="card stack"><h2>SEO</h2>
          <p class="small muted">Sitemap: <a href="<?= h(site_url('sitemap.xml')) ?>" target="_blank"><?= h(rtrim($S['domain'], '/')) ?>/sitemap.xml</a> · Robots: <a href="<?= h(site_url('robots.txt')) ?>" target="_blank">/robots.txt</a>. Submit the sitemap in Google Search Console.</p>
          <label class="f">Google Search Console verification code<input type="text" name="google_verify" value="<?= h($S['google_verify']) ?>" placeholder="content value of the google-site-verification tag"></label>
          <label class="f">Bing Webmaster verification code<input type="text" name="bing_verify" value="<?= h($S['bing_verify']) ?>"></label>
          <p class="small dim">Page titles and descriptions for categories are set on each category.</p>
        </div>
      </div>
    </div>
    <div class="row"><button class="btn" type="submit">Save settings</button></div>
  </form>
  <div class="grid2" style="margin-top:22px;align-items:start">
    <form class="card stack" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="test_email">
      <h2>Test email</h2><p class="small muted">Sends a test message to <?= h($S['order_email']) ?> using the saved settings.</p>
      <div><button class="btn line" type="submit">Send test email</button></div></form>
    <form class="card stack" method="post"><?= csrf_field() ?><input type="hidden" name="action" value="password">
      <h2>Admin login</h2>
      <label class="f">Username<input type="text" name="user" value="<?= h($auth['user']) ?>" autocomplete="username"></label>
      <div class="grid2"><label class="f">Current password<input type="password" name="current" required autocomplete="current-password"></label>
      <label class="f">New password<input type="password" name="new" required minlength="10" autocomplete="new-password"></label></div>
      <div><button class="btn line" type="submit">Update login</button></div></form>
  </div>

<?php else: ?>
  <div class="card muted">Not found. <a href="admin.php">Back to admin</a></div>
<?php endif; ?>
</main>
<?php endif; ?>
</body>
</html>
