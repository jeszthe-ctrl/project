<?php
/* =============================================================
   Ace Ultra Premium — admin. Open /admin.php in your browser.

   The first visit asks you to create the admin sign-in, so do that
   straight after uploading. Everything saved here goes to
   data/store.php (last 30 versions kept in data/backups/) and
   orders to data/orders/ — the site's code is never touched.
   ============================================================= */

define('FK_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require FK_ROOT.'/inc/store.php';
require FK_ROOT.'/inc/bitcoin.php';
$STORE = store_load();
force_https(!empty($STORE['settings']['force_https']));
security_headers(true);
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
start_session('auadmin');

$AUTH = data_read('auth') ?: [];
$IP   = client_ip();
const IMG_EXTS = ['jpg','jpeg','png','webp'];
const RESERVED = ['', 'shop', 'cart', 'checkout', 'order', 'order-status', 'product', 'blog', 'sitemap.xml', 'rewrite-check', 'admin.php', 'index.php', 'assets', 'inc', 'data', 'robots.txt'];
const FORMAT_HELP = 'Blank line = new paragraph · **bold** · [link text](https://…) · "## " heading · "* " bullet (indent 2 spaces for a sub-bullet) · "1. " numbered step.';

/* ---------------- helpers ---------------- */
function self_url($v='dashboard', $extra=[]){ return 'admin.php?'.http_build_query(['v'=>$v] + $extra); }
function go($v='dashboard', $extra=[]){ header('Location: '.self_url($v, $extra), true, 303); exit; }
function note($msg, $type='ok'){ $_SESSION['admin_flash'][] = [$type, $msg]; }
function str($v){ return is_string($v) ? trim(str_replace("\r\n", "\n", $v)) : ''; }
function in_str($k){ return str($_POST[$k] ?? ''); }
function in_arr($k){ $v = $_POST[$k] ?? []; return is_array($v) ? $v : []; }
function num($v, $min=0){ return is_numeric($v) && (float)$v >= $min ? (float)$v : null; }
function lines_of($s){ return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)$s)), 'strlen')); }
function is_admin(){ global $AUTH; return !empty($AUTH['key']) && hash_equals($AUTH['key'], (string)($_SESSION['admin'] ?? '')) && ($_SESSION['admin_ua'] ?? '') === md5($_SERVER['HTTP_USER_AGENT'] ?? ''); }
function admin_csrf(){ if(empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(16)); return $_SESSION['admin_csrf']; }
function admin_csrf_field(){ return '<input type="hidden" name="csrf" value="'.h(admin_csrf()).'">'; }

function recent_fails(){ global $AUTH, $IP; return array_values(array_filter($AUTH['fails'][$IP] ?? [], fn($t)=>$t > time()-900)); }
function record_fail(){
  global $AUTH, $IP;
  $AUTH['fails'][$IP] = array_merge(recent_fails(), [time()]);
  foreach($AUTH['fails'] as $ip=>$ts){ $AUTH['fails'][$ip] = array_values(array_filter($ts, fn($t)=>$t > time()-900)); if(!$AUTH['fails'][$ip]) unset($AUTH['fails'][$ip]); }
  data_write('auth', $AUTH);
}
function valid_user($u){ return (bool)preg_match('/^[A-Za-z0-9._@-]{3,40}$/', $u); }
function log_in(){
  global $AUTH, $IP;
  session_regenerate_id(true);
  unset($AUTH['fails'][$IP]); $AUTH['last_login'] = [gmdate('c'), $IP];
  data_write('auth', $AUTH);
  $_SESSION['admin'] = $AUTH['key']; $_SESSION['admin_ua'] = md5($_SERVER['HTTP_USER_AGENT'] ?? ''); $_SESSION['admin_seen'] = time();
}
function save($msg){
  global $STORE;
  if(store_save($STORE)) note($msg);
  else note('Could not save. The data folder is not writable — ask your host to make it writable by PHP.', 'err');
}
function product_index($id){ global $STORE; foreach($STORE['products'] as $i=>$p) if($p['id'] === $id) return $i; return null; }
function page_index($slug){ global $STORE; foreach($STORE['pages'] as $i=>$p) if($p['slug'] === $slug) return $i; return null; }
function site_link($path=''){ global $STORE; $c = $STORE['settings']; return !empty($c['pretty_urls']) ? ltrim($path, '/') ?: './' : 'index.php'.($path !== '' ? '?r='.rawurlencode($path) : ''); }

/* rows of a list editor: $_POST[$name][i][$key] → clean rows, empty rows dropped */
function rows_in($name, $keys, $checks=[]){
  $out = [];
  foreach(in_arr($name) as $row){
    if(!is_array($row)) continue;
    $r = [];
    foreach($keys as $k) $r[$k] = in_array($k, $checks, true) ? !empty($row[$k]) : str($row[$k] ?? '');
    $text = array_filter($r, fn($v)=>is_string($v) && $v !== '');
    if($text) $out[] = $r;
  }
  return $out;
}

/* photos */
function photo_paths($id){ $o = []; foreach(photos($id) as $rel) $o[] = FK_ROOT.'/'.$rel; return $o; }
function image_ext($file){ $t = @getimagesize($file)[2] ?? 0; return [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'][$t] ?? ''; }
function photos_arrange($id, $files){
  $dir = FK_ROOT.'/assets/products'; $tmp = [];
  foreach(array_values($files) as $i=>$f){ $t = "$dir/.mv-$i-".bin2hex(random_bytes(3)).'.'.pathinfo($f, PATHINFO_EXTENSION); if(@rename($f, $t)) $tmp[] = $t; }
  foreach(photo_paths($id) as $f) @unlink($f);
  foreach($tmp as $i=>$t){ $ext = pathinfo($t, PATHINFO_EXTENSION); @rename($t, "$dir/{$id}".photo_slots()[$i].".$ext"); }
}
function take_uploads($field, $limit){
  $out = []; $f = $_FILES[$field] ?? null;
  if(!$f || !is_array($f['name'])) return $out;
  $dir = FK_ROOT.'/assets/products'; if(!is_dir($dir)) @mkdir($dir, 0755, true);
  foreach($f['name'] as $i=>$name){
    $err = $f['error'][$i] ?? UPLOAD_ERR_NO_FILE;
    if($err === UPLOAD_ERR_NO_FILE) continue;
    if(count($out) >= $limit){ note("Skipped “{$name}”: a product can have 4 photos.", 'err'); continue; }
    if($err !== UPLOAD_ERR_OK){ note("“{$name}” did not upload (it may be larger than your host allows).", 'err'); continue; }
    if($f['size'][$i] > 8*1024*1024){ note("Skipped “{$name}”: photos must be under 8 MB.", 'err'); continue; }
    $ext = image_ext($f['tmp_name'][$i]);
    if(!$ext){ note("Skipped “{$name}”: use a JPG, PNG or WebP image.", 'err'); continue; }
    $dest = "$dir/.up-".bin2hex(random_bytes(5)).".$ext";
    if(move_uploaded_file($f['tmp_name'][$i], $dest)){ shrink_image($dest); $out[] = $dest; }
    else note("Could not store “{$name}”. Make sure assets/products is writable.", 'err');
  }
  return $out;
}

/* customer notices when an order moves on */
function order_vars_admin($o){
  global $STORE; $c = $STORE['settings'];
  $tr = $o['tracking'] ?? [];
  return ['brand'=>$c['brand'], 'ref'=>$o['ref'], 'name'=>$o['name'], 'first_name'=>preg_split('/\s+/', trim($o['name']))[0] ?? '', 'total'=>usd($o['total_usd']),
          'method'=>$o['payment_label'], 'handle'=>$o['payment_handle'] ?? '', 'link'=>order_link($o['ref']), 'state'=>$o['state'] ?? '', 'hold_hours'=>(int)$c['hold_hours'],
          'carrier'=>CARRIERS[$tr['carrier'] ?? ''][0] ?? ($tr['carrier'] ?? ''), 'tracking'=>$tr['number'] ?? '', 'tracking_url'=>tracking_url($tr['carrier'] ?? '', $tr['number'] ?? '') ?: order_link($o['ref'])];
}
function notify_customer(&$o, $kind){
  global $STORE; $c = $STORE['settings'];
  $v = order_vars_admin($o);
  if($kind === 'paid'){
    $body = fill_template($c['mail_paid_intro'], $v)."\n\nYour order page: {$v['link']}\n\n".mail_signature();
    $m = shop_mail($o['email'], fill_template($c['mail_paid_subject'], $v), $body, $c['email']);
    $s = sms_ready() ? shop_sms($o['phone'], fill_template($c['sms_paid'], $v)) : null;
  } elseif($kind === 'shipped'){
    $body = fill_template($c['mail_shipped_intro'], $v)."\n\nCarrier: {$v['carrier']}\nTracking number: {$v['tracking']}\nTrack it: {$v['tracking_url']}\n\nYour order page: {$v['link']}\n\n".mail_signature();
    $m = shop_mail($o['email'], fill_template($c['mail_shipped_subject'], $v), $body, $c['email']);
    $s = sms_ready() ? shop_sms($o['phone'], fill_template($c['sms_shipped'], $v)) : null;
  } else { // cancelled
    $m = shop_mail($o['email'], "Order {$o['ref']} cancelled", "Hi {$v['first_name']},\n\nYour order {$o['ref']} has been cancelled. If you think this is a mistake, or you'd like to place it again, just reply to this email.\n\n".mail_signature(), $c['email']);
    $s = null;
  }
  $o['log'][] = [gmdate('c'), ucfirst($kind).' notice: email '.($m ? 'sent' : 'failed').($s === null ? '' : ', text '.($s ? 'sent' : 'failed'))];
  return [$m, $s];
}

/* ---------------- setup / login / logout ---------------- */
$do = in_str('do');
$v  = str($_GET['v'] ?? '') ?: 'dashboard';
$form_errors = [];

if($_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0){
  note('That upload was too large for your hosting plan (limit '.ini_get('post_max_size').'). Try smaller photos, or fewer at once.', 'err');
  go(is_admin() ? $v : 'login', array_filter(['id'=>str($_GET['id'] ?? '')]));
}
if($_SERVER['REQUEST_METHOD'] === 'POST' && $do !== '' && !hash_equals(admin_csrf(), in_str('csrf'))){
  note('Your session expired. Please try again.', 'err');
  go(is_admin() ? $v : 'login');
}
/* signed-in sessions end after 8 hours without activity */
if(is_admin() && time() - ($_SESSION['admin_seen'] ?? 0) > 8 * 3600){ unset($_SESSION['admin']); note('You were signed out after 8 hours without activity.', 'err'); }
if(is_admin()) $_SESSION['admin_seen'] = time();

if(empty($AUTH['hash'])){
  if($do === 'setup'){
    $pw = (string)($_POST['password'] ?? ''); $user = in_str('user');
    if(!valid_user($user))                            $form_errors[] = 'Choose a username of 3–40 letters or numbers (dots, dashes, _ and @ are fine).';
    elseif(strlen($pw) < 10)                          $form_errors[] = 'Use a password of at least 10 characters.';
    elseif($pw !== (string)($_POST['confirm'] ?? '')) $form_errors[] = 'The two passwords do not match.';
    else {
      $AUTH = ['user'=>$user, 'hash'=>password_hash($pw, PASSWORD_DEFAULT), 'key'=>bin2hex(random_bytes(16)), 'fails'=>[]];
      if(data_write('auth', $AUTH)){ log_in(); note('Sign-in created. Welcome to your store admin.'); go(); }
      $form_errors[] = 'Could not save. The data folder is not writable — ask your host to make it writable by PHP.';
    }
  }
  $v = 'setup';
} elseif(!is_admin()){
  if($do === 'login'){
    if(count(recent_fails()) >= 5) $form_errors[] = 'Too many attempts. Wait 15 minutes and try again.';
    elseif(password_verify((string)($_POST['password'] ?? ''), $AUTH['hash']) && hash_equals(strtolower($AUTH['user'] ?? ''), strtolower(in_str('user')))){ log_in(); $to = str($_GET['v'] ?? ''); go(in_array($to, ['', 'login', 'setup', 'logout'], true) ? 'dashboard' : $to); }
    else { record_fail(); usleep(400000); $form_errors[] = 'Wrong username or password.'; }
  }
  $v = 'login';
}
if(is_admin() && $v === 'logout'){ unset($_SESSION['admin']); session_regenerate_id(true); go('login'); }

/* daily housekeeping: erase customer details of delivered orders after the privacy-policy period */
if(is_admin()){
  $maint = data_read('maint') ?: [];
  if(($maint['purge'] ?? 0) < time() - 86400){
    $n = purge_old_orders((int)$STORE['settings']['purge_days']);
    if($n) note("Privacy rule: erased the customer details of $n shipped order(s) older than {$STORE['settings']['purge_days']} days.");
    $maint['purge'] = time(); data_write('maint', $maint);
  }
}

/* ---------------- actions (signed-in only) ---------------- */
if(is_admin() && $_SERVER['REQUEST_METHOD'] === 'POST'){
  $S = &$STORE['settings'];

  /* ----- orders ----- */
  if(in_array($do, ['order_status','order_ship','order_note','order_resend','order_delete'], true)){
    $ref = in_str('ref'); $o = order_load($ref);
    if(!$o){ note('That order no longer exists.', 'err'); go('orders'); }
    if($do === 'order_status'){
      $new = in_str('status');
      if(isset(ORDER_STATUSES[$new]) && $new !== $o['status']){
        $o['log'][] = [gmdate('c'), 'Status: '.ORDER_STATUSES[$o['status']].' → '.ORDER_STATUSES[$new]];
        $o['status'] = $new;
        if($new === 'paid') $o['paid_iso'] = gmdate('c');
        if(!empty($_POST['notify']) && in_array($new, ['paid','cancelled'], true)){ [$m] = notify_customer($o, $new); note($m ? 'Customer notified.' : 'The email to the customer failed: '.($GLOBALS['FK_MAIL_ERROR'] ?? ''), $m ? 'ok' : 'err'); }
        order_save($o); note("Order {$ref} is now ".ORDER_STATUSES[$new].'.');
      }
    }
    if($do === 'order_ship'){
      $carrier = in_str('carrier'); $numb = preg_replace('/\s+/', '', in_str('tracking'));
      if(!isset(CARRIERS[$carrier]) || $numb === ''){ note('Choose the carrier and enter the tracking number.', 'err'); go('order', ['ref'=>$ref]); }
      $o['tracking'] = ['carrier'=>$carrier, 'number'=>$numb];
      $o['log'][] = [gmdate('c'), 'Shipped with '.CARRIERS[$carrier][0].' '.$numb];
      $o['status'] = 'shipped'; $o['shipped_iso'] = gmdate('c');
      if(!empty($_POST['notify'])){ [$m, $s] = notify_customer($o, 'shipped'); note('Marked shipped. Email '.($m ? 'sent' : 'FAILED').($s === null ? '' : ', text '.($s ? 'sent' : 'FAILED')).'.', $m ? 'ok' : 'err'); }
      else note('Marked shipped.');
      order_save($o);
    }
    if($do === 'order_note'){ $o['admin_note'] = in_str('admin_note'); order_save($o); note('Note saved.'); }
    if($do === 'order_resend'){
      $m = null; foreach($STORE['payments'] as $x) if($x['key'] === $o['payment']) $m = $x;
      $body = "Hi ".(preg_split('/\s+/', $o['name'])[0] ?? '').",\n\nHere are the payment instructions for order {$o['ref']} again.\n\nTOTAL: ".usd($o['total_usd'])."\n\n"
            .(!empty($o['btc']) ? "Pay with Bitcoin on your order page:\n" : ($o['instructions'] ?? '')."\n\nYour order page:\n").order_link($o['ref'])."\n\n".mail_signature();
      $ok = shop_mail($o['email'], "Payment instructions — order {$o['ref']}", $body, $S['email']);
      if(sms_ready()) shop_sms($o['phone'], fill_template($S['sms_order'], order_vars_admin($o)));
      $o['log'][] = [gmdate('c'), 'Payment instructions re-sent'.($ok ? '' : ' (email failed)')]; order_save($o);
      note($ok ? 'Payment instructions sent again.' : 'The email failed: '.($GLOBALS['FK_MAIL_ERROR'] ?? ''), $ok ? 'ok' : 'err');
    }
    if($do === 'order_delete'){ order_delete($ref); note("Order {$ref} deleted."); go('orders'); }
    go('order', ['ref'=>$ref]);
  }

  /* ----- products ----- */
  if($do === 'product_save'){
    $old = in_str('old_id'); $idx = $old === '' ? null : product_index($old);
    $name = in_str('name'); $id = slugify(in_str('id') ?: $name);
    $breaks = [];
    foreach(lines_of(in_str('breaks')) as $ln) if(preg_match('/^(\d+)\s*[=:+]?\s*\$?\s*([\d.]+)$/', $ln, $m)) $breaks[(int)$m[1]] = [(int)$m[1], round((float)$m[2], 2)];
    ksort($breaks);
    $p = ['id'=>$id, 'name'=>$name, 'short'=>in_str('short'), 'edition'=>in_str('edition'), 'badge'=>in_str('badge'),
      'badge_style'=>isset(BADGE_STYLES[in_str('badge_style')]) ? in_str('badge_style') : 'gold', 'render'=>isset(RENDERS[in_str('render')]) ? in_str('render') : 'gold',
      'status'=>isset(PRODUCT_STATUSES[in_str('status')]) ? in_str('status') : 'in', 'price'=>num(in_str('price')) ?? 0, 'compare_price'=>num(in_str('compare_price')) ?? 0,
      'price_note'=>in_str('price_note'), 'breaks'=>array_values($breaks), 'options_label'=>in_str('options_label'), 'options'=>lines_of(in_str('options')),
      'cta'=>in_str('cta'), 'featured'=>!empty($_POST['featured']), 'feature_big'=>!empty($_POST['feature_big']), 'hidden'=>!empty($_POST['hidden']),
      'specs'=>in_str('specs'), 'desc'=>in_str('desc'), 'seo_title'=>in_str('seo_title'), 'seo_desc'=>in_str('seo_desc')];
    if($name === '') $form_errors[] = 'Enter a product name.';
    if($id === '') $form_errors[] = 'Enter a web address (letters and numbers).';
    elseif(($c = product_index($id)) !== null && $c !== $idx) $form_errors[] = "Another product already uses the web address “{$id}”.";
    if(in_str('price') !== '' && num(in_str('price')) === null) $form_errors[] = 'The price must be a number (0 = not sold online yet).';
    if($form_errors){ $_SESSION['admin_form'] = $p + ['old_id'=>$old]; foreach($form_errors as $e) note($e, 'err'); go('product', ['id'=>$old ?: 'new']); }
    $cur = photo_paths($old !== '' ? $old : $id); $rm = array_map('intval', in_arr('rm')); $main = (int)in_str('main'); $keep = [];
    foreach($cur as $i=>$f){ if(in_array($i, $rm, true)) @unlink($f); else $keep[$i] = $f; }
    if(isset($keep[$main])) $keep = [$main=>$keep[$main]] + $keep;
    $new = take_uploads('photos', count(photo_slots()) - count($keep));
    photos_arrange($id, array_merge(array_values($keep), $new));
    if($p['feature_big']) foreach($STORE['products'] as $i=>$x) if($i !== $idx) $STORE['products'][$i]['feature_big'] = false;
    if($idx === null) $STORE['products'][] = $p; else $STORE['products'][$idx] = $p;
    save($idx === null ? "Added “{$name}”." : "Saved “{$name}”.");
    go('product', ['id'=>$id]);
  }
  if($do === 'product_delete'){
    $idx = product_index(in_str('id'));
    if($idx !== null){ $p = $STORE['products'][$idx]; foreach(photo_paths($p['id']) as $f) @unlink($f); array_splice($STORE['products'], $idx, 1); save("Deleted “{$p['name']}”."); }
    go('products');
  }
  if($do === 'product_move'){
    $idx = product_index(in_str('id')); $to = $idx === null ? null : $idx + (in_str('dir') === 'up' ? -1 : 1);
    if($idx !== null && isset($STORE['products'][$to])){ [$STORE['products'][$idx], $STORE['products'][$to]] = [$STORE['products'][$to], $STORE['products'][$idx]]; save('Order updated.'); }
    go('products');
  }
  if($do === 'product_copy'){
    $idx = product_index(in_str('id'));
    if($idx !== null){
      $p = $STORE['products'][$idx]; $base = $p['id'].'-copy'; $id = $base; $n = 2;
      while(product_index($id) !== null) $id = $base.'-'.$n++;
      $p['id'] = $id; $p['name'] .= ' (copy)'; $p['hidden'] = true; $p['feature_big'] = false;
      array_splice($STORE['products'], $idx + 1, 0, [$p]); save('Copied. The copy is hidden until you edit it and untick “Hide”.'); go('product', ['id'=>$id]);
    }
    go('products');
  }

  /* ----- flavors ----- */
  if($do === 'flavors_save'){
    $rows = rows_in('fl', ['name','tier','strain','desc','featured'], ['featured']);
    $STORE['flavors'] = array_values(array_map(fn($r)=>$r + ['tier'=>'signature'], array_filter($rows, fn($r)=>$r['name'] !== '')));
    foreach($STORE['flavors'] as &$f) if(!isset(TIERS[$f['tier']])) $f['tier'] = 'signature'; unset($f);
    save('Flavors saved.'); go('flavors');
  }

  /* ----- homepage ----- */
  if($do === 'home_save'){
    $H = &$STORE['home'];
    foreach(['seo_title','seo_desc','hero_eyebrow','hero_title','hero_text','why_eyebrow','why_title','what_eyebrow','what_title','what_text','editions_eyebrow','editions_title',
             'flavors_eyebrow','flavors_title','flavors_intro','flavors_footer','compare_eyebrow','compare_title','rvf_eyebrow','rvf_title','rvf_intro','rvf_footer',
             'pricing_eyebrow','pricing_title','pricing_intro','ship_title','ship_text'] as $k) $H[$k] = in_str($k);
    foreach(['cta1','cta2','cta3','editions_button'] as $k) $H[$k] = [str(in_arr($k)[0] ?? ''), str(in_arr($k)[1] ?? '')];
    $pairs = fn($n)=>array_map(fn($r)=>[$r['a'], $r['b']], rows_in($n, ['a','b']));
    $H['hero_tags'] = $pairs('hero_tags'); $H['stats'] = $pairs('stats'); $H['why_items'] = $pairs('why_items');
    $H['rvf_items'] = $pairs('rvf_items'); $H['pricing_items'] = $pairs('pricing_items');
    foreach(array_keys(TIERS) as $t) $H['tiers'][$t] = [str(in_arr('tiers')[$t][0] ?? ''), str(in_arr('tiers')[$t][1] ?? ''), str(in_arr('tiers')[$t][2] ?? '')];
    $H['gens'] = array_map(fn($r)=>$r + ['render'=>'gold'], rows_in('gens', ['badge','title','render','rows','hot'], ['hot']));
    $schema = in_str('schema');
    if($schema !== '' && json_decode($schema) === null){ note('The homepage JSON-LD isn’t valid JSON, so the previous version was kept. Everything else was saved.', 'err'); }
    else $H['schema'] = $schema;
    unset($H);
    save('Homepage saved.'); go('home');
  }

  /* ----- pages ----- */
  if($do === 'page_save'){
    $old = in_str('old_slug'); $idx = $old === '' ? null : page_index($old);
    $kind = in_str('kind') === 'blog' ? 'blog' : 'page';
    $slug = slugify_path(in_str('slug') ?: ($kind === 'blog' ? 'blog/' : '').slugify(in_str('title')));
    if($kind === 'blog' && strpos($slug, 'blog/') !== 0) $slug = 'blog/'.str_replace('/', '-', $slug);
    $pg = ['slug'=>$slug, 'kind'=>$kind, 'title'=>in_str('title'), 'seo_title'=>in_str('seo_title'), 'seo_desc'=>in_str('seo_desc'), 'body'=>in_str('body'),
           'schema'=>in_str('schema'), 'products'=>!empty($_POST['products']), 'hidden'=>!empty($_POST['hidden']), 'date'=>preg_match('/^\d{4}-\d{2}-\d{2}$/', in_str('date')) ? in_str('date') : gmdate('Y-m-d')];
    if($pg['title'] === '') $form_errors[] = 'Enter a title.';
    if(in_array(explode('/', $slug)[0], RESERVED, true) && $slug !== 'blog' && strpos($slug, 'blog/') !== 0 || $slug === '' || $slug === 'blog' || in_array($slug, RESERVED, true)) $form_errors[] = "The web address “{$slug}” is used by the store itself. Choose another.";
    elseif(($c = page_index($slug)) !== null && $c !== $idx) $form_errors[] = "Another page already uses “{$slug}”.";
    if($pg['schema'] !== '' && json_decode($pg['schema']) === null) $form_errors[] = 'The JSON-LD isn’t valid JSON. Fix it or leave the box empty.';
    if($form_errors){ $_SESSION['admin_form'] = $pg + ['old_slug'=>$old]; foreach($form_errors as $e) note($e, 'err'); go('page', ['slug'=>$old ?: 'new']); }
    if($idx === null) $STORE['pages'][] = $pg; else $STORE['pages'][$idx] = $pg;
    save('Saved “'.str_replace('*', '', $pg['title']).'”.'); go('page', ['slug'=>$slug]);
  }
  if($do === 'page_delete'){ $idx = page_index(in_str('slug')); if($idx !== null){ $t = $STORE['pages'][$idx]['title']; array_splice($STORE['pages'], $idx, 1); save("Deleted “{$t}”."); } go('pages'); }

  /* ----- shipping ----- */
  if($do === 'shipping_save'){
    $rows = rows_in('ship', ['key','label','price','days','note','enabled'], ['enabled']); $out = []; $keys = [];
    foreach($rows as $r){
      if($r['label'] === '') continue;
      $k = slugify($r['key'] ?: $r['label']); $base = $k; $n = 2; while(in_array($k, $keys, true)) $k = $base.'-'.$n++; $keys[] = $k;
      $out[] = ['key'=>$k, 'label'=>$r['label'], 'price'=>num($r['price']) ?? 0, 'days'=>$r['days'], 'note'=>$r['note'], 'enabled'=>$r['enabled']];
    }
    $STORE['shipping']['methods'] = $out; $STORE['shipping']['free_over'] = num(in_str('free_over')) ?? 0;
    save('Shipping saved.'); go('shipping');
  }

  /* ----- payments ----- */
  if($do === 'payments_save'){
    $rows = rows_in('pay', ['key','label','type','enabled','handle_label','handle','link','instructions'], ['enabled']); $out = []; $keys = [];
    foreach($rows as $r){
      if($r['label'] === '') continue;
      $k = slugify($r['key'] ?: $r['label']); $base = $k; $n = 2; while(in_array($k, $keys, true)) $k = $base.'-'.$n++; $keys[] = $k;
      $out[] = ['key'=>$k, 'type'=>isset(PAYMENT_TYPES[$r['type']]) ? $r['type'] : 'manual'] + $r;
      $out[count($out)-1]['key'] = $k;
    }
    $STORE['payments'] = $out;
    $addr = btc_norm(in_str('btc_address'));
    if($addr !== '' && !btc_valid_address($addr)) note('That Bitcoin address isn’t valid (check for typos), so it wasn’t saved.', 'err');
    else $S['btc_address'] = $addr;
    $S['btc_quote_minutes'] = max(10, (int)in_str('btc_quote_minutes') ?: 60); $S['btc_confirmations'] = max(1, (int)in_str('btc_confirmations') ?: 1);
    save('Payment methods saved.'); go('payments');
  }

  /* ----- email & text messages ----- */
  if($do === 'messages_save' || $do === 'test_email' || $do === 'test_sms'){
    foreach(['order_email','mail_from','mail_from_name','smtp_host','smtp_user','twilio_sid','twilio_from','sms_shop_to',
             'mail_order_subject','mail_order_intro','mail_paid_subject','mail_paid_intro','mail_shipped_subject','mail_shipped_intro',
             'sms_order','sms_paid','sms_shipped','sms_shop_new','checkout_note'] as $k) if(isset($_POST[$k])) $S[$k] = in_str($k);
    if(isset($_POST['smtp_port'])) $S['smtp_port'] = (int)in_str('smtp_port') ?: 587;
    if(isset($_POST['smtp_secure'])) $S['smtp_secure'] = in_array(in_str('smtp_secure'), ['tls','ssl','none'], true) ? in_str('smtp_secure') : 'tls';
    if(in_str('smtp_pass') !== '') $S['smtp_pass'] = (string)$_POST['smtp_pass'];
    if(!empty($_POST['smtp_pass_clear'])) $S['smtp_pass'] = '';
    if(in_str('twilio_token') !== '') $S['twilio_token'] = in_str('twilio_token');
    $S['sms_enabled'] = !empty($_POST['sms_enabled']);
    if(!filter_var($S['order_email'], FILTER_VALIDATE_EMAIL)) note('The order notifications address isn’t a valid email address.', 'err');
    save('Email & text settings saved.');
    if($do === 'test_email'){
      $to = in_str('test_to') ?: $S['order_email'];
      $ok = shop_mail($to, 'Test email from '.$S['brand'], "This is a test from your store admin.\n\nIf you're reading this in your inbox (not spam), order emails will arrive too.\n\n".mail_signature());
      note($ok ? "Test email sent to $to. Check the inbox and the spam folder." : 'The test email failed: '.($GLOBALS['FK_MAIL_ERROR'] ?? 'unknown error'), $ok ? 'ok' : 'err');
    }
    if($do === 'test_sms'){
      $to = in_str('test_sms_to') ?: $S['sms_shop_to'];
      $ok = shop_sms($to, 'Test text from '.$S['brand'].' — text messages are working.');
      note($ok ? 'Test text sent to '.phone_e164($to).'.' : 'The test text failed: '.($GLOBALS['FK_SMS_ERROR'] ?? 'unknown error'), $ok ? 'ok' : 'err');
    }
    go('messages');
  }

  /* ----- settings ----- */
  if($do === 'settings_save'){
    foreach(['brand','logo_top','logo_sub','email','phone','support_hours','legal_name','address','independent_notice','copyright','footer_tagline','footer_disclaimer',
             'blocked_states_note','age_title','age_text','age_yes','age_no','age_no_url','gsc_verify'] as $k) $S[$k] = in_str($k);
    $S['domain'] = rtrim(in_str('domain'), '/');
    if(!preg_match('#^https?://[^/\s]+$#', $S['domain'])){ note('The website address should look like https://aceultrapremium.shop', 'err'); $S['domain'] = 'https://aceultrapremium.shop'; }
    $S['head_code'] = str($_POST['head_code'] ?? ''); $S['chat_code'] = str($_POST['chat_code'] ?? '');
    foreach(['min_order_usd'=>0, 'max_qty'=>50, 'hold_hours'=>48, 'orders_per_hour'=>5, 'purge_days'=>30] as $k=>$d) $S[$k] = num(in_str($k)) ?? $d;
    $S['max_qty'] = max(1, (int)$S['max_qty']);
    $S['blocked_states'] = array_values(array_intersect(array_keys(US_STATES), in_arr('blocked_states')));
    foreach(['age_gate','force_https','pretty_urls'] as $k) $S[$k] = !empty($_POST[$k]);
    if($S['pretty_urls']) $S['pretty_auto'] = true;
    $S['announce'] = lines_of(in_str('announce'));
    $S['nav'] = array_map(fn($r)=>[$r['a'], $r['b']], array_filter(rows_in('nav', ['a','b']), fn($r)=>$r['a'] !== ''));
    $cols = [];
    foreach(in_arr('cols') as $c){
      if(!is_array($c) || str($c['title'] ?? '') === '') continue;
      $links = [];
      foreach(lines_of($c['links'] ?? '') as $ln){ [$a, $b] = array_pad(array_map('trim', explode('|', $ln, 2)), 2, ''); if($a !== '') $links[] = [$a, $b ?: '#']; }
      $cols[] = ['title'=>str($c['title']), 'links'=>$links];
    }
    $S['footer_cols'] = $cols;
    save('Settings saved.'); go('settings');
  }

  /* ----- sign-in ----- */
  if($do === 'password_save'){
    $user = in_str('user'); $pw = (string)($_POST['password'] ?? '');
    if(!password_verify((string)($_POST['current'] ?? ''), $AUTH['hash'])) note('Your current password is wrong.', 'err');
    elseif(!valid_user($user)) note('Choose a username of 3–40 letters or numbers.', 'err');
    elseif($pw !== '' && strlen($pw) < 10) note('Use a password of at least 10 characters.', 'err');
    elseif($pw !== '' && $pw !== (string)($_POST['confirm'] ?? '')) note('The new passwords do not match.', 'err');
    else {
      $AUTH['user'] = $user;
      if($pw !== ''){ $AUTH['hash'] = password_hash($pw, PASSWORD_DEFAULT); $AUTH['key'] = bin2hex(random_bytes(16)); }
      data_write('auth', $AUTH); log_in(); note('Sign-in updated. Other devices have been signed out.');
    }
    go('password');
  }
}

/* ---------------- view data ---------------- */
$flash = $_SESSION['admin_flash'] ?? []; unset($_SESSION['admin_flash']);
$F = $_SESSION['admin_form'] ?? null; unset($_SESSION['admin_form']);
$S = $STORE['settings'];
$NAV = ['dashboard'=>'Dashboard', 'orders'=>'Orders', 'products'=>'Products', 'flavors'=>'Flavors', 'home'=>'Homepage', 'pages'=>'Pages & Blog',
        'shipping'=>'Shipping', 'payments'=>'Payments', 'messages'=>'Email & SMS', 'settings'=>'Settings', 'password'=>'Sign-in'];
$active = ['order'=>'orders', 'product'=>'products', 'page'=>'pages'][$v] ?? $v;
$ORDERS = is_admin() && in_array($v, ['dashboard','orders'], true) ? orders_all() : [];

/* form field helpers */
function fld($name, $label, $value, $hint='', $type='text', $attrs=''){ ?>
  <label class="f"><span><?= h($label) ?></span><input type="<?= $type ?>" name="<?= h($name) ?>" value="<?= h($value) ?>" <?= $attrs ?>><?php if($hint): ?><small><?= $hint ?></small><?php endif; ?></label>
<?php }
function area($name, $label, $value, $rows=4, $hint='', $attrs=''){ ?>
  <label class="f"><span><?= h($label) ?></span><textarea name="<?= h($name) ?>" rows="<?= (int)$rows ?>" <?= $attrs ?>><?= h($value) ?></textarea><?php if($hint): ?><small><?= $hint ?></small><?php endif; ?></label>
<?php }
function chk($name, $label, $on, $hint=''){ ?>
  <label class="c"><input type="checkbox" name="<?= h($name) ?>" value="1"<?= $on ? ' checked' : '' ?>> <span><?= h($label) ?><?php if($hint): ?><small><?= $hint ?></small><?php endif; ?></span></label>
<?php }
function sel($name, $label, $opts, $value){ ?>
  <label class="f"><span><?= h($label) ?></span><select name="<?= h($name) ?>"><?php foreach($opts as $k=>$t): ?><option value="<?= h($k) ?>"<?= (string)$k === (string)$value ? ' selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?></select></label>
<?php }
/* a repeatable list of rows; $cols = [key => [label, type, options]] with type text|area|check|select */
function rows_editor($name, $rows, $cols, $add='Add row'){
  $cell = function($i, $k, $c, $val) use($name){
    [$label, $type] = $c; $n = $name.'['.$i.']['.$k.']';
    if($type === 'check') return '<label class="c"><input type="checkbox" name="'.h($n).'" value="1"'.($val ? ' checked' : '').'> <span>'.h($label).'</span></label>';
    if($type === 'select'){ $o = ''; foreach($c[2] as $ok=>$ot) $o .= '<option value="'.h($ok).'"'.((string)$ok === (string)$val ? ' selected' : '').'>'.h($ot).'</option>'; return '<label class="f"><span>'.h($label).'</span><select name="'.h($n).'">'.$o.'</select></label>'; }
    if($type === 'area') return '<label class="f wide"><span>'.h($label).'</span><textarea name="'.h($n).'" rows="'.($c[2] ?? 3).'">'.h($val).'</textarea></label>';
    return '<label class="f"><span>'.h($label).'</span><input type="text" name="'.h($n).'" value="'.h($val).'"></label>';
  };
  $row = function($i, $r) use($cols, $cell){
    $h = '<div class="row-item"><div class="row-tools"><button type="button" class="mini" data-up title="Move up">↑</button><button type="button" class="mini" data-down title="Move down">↓</button><button type="button" class="mini danger" data-del title="Remove">✕</button></div><div class="row-fields">';
    foreach($cols as $k=>$c) $h .= $cell($i, $k, $c, $r[$k] ?? ($c[1] === 'check' ? false : ''));
    return $h.'</div></div>';
  };
  echo '<div class="rows" data-rows="'.h($name).'">';
  foreach(array_values($rows) as $i=>$r) echo $row($i, $r);
  echo '</div><template data-tpl="'.h($name).'">'.$row('__i__', []).'</template><button type="button" class="btn ghost" data-add="'.h($name).'">+ '.h($add).'</button>';
}
function status_badge($s){ return '<span class="st st-'.h($s).'">'.h(ORDER_STATUSES[$s] ?? $s).'</span>'; }
function overdue($o){ global $S; return in_array($o['status'], ['new','reported'], true) && strtotime($o['time_iso']) < time() - (int)$S['hold_hours'] * 3600; }
function orders_table($orders){ ?>
  <table class="tbl"><thead><tr><th>Order</th><th>Placed</th><th>Customer</th><th>State</th><th>Payment</th><th class="r">Total</th><th>Status</th></tr></thead><tbody>
  <?php foreach($orders as $o): ?><tr onclick="location.href='<?= h(self_url('order', ['ref'=>$o['ref']])) ?>'">
    <td><a href="<?= h(self_url('order', ['ref'=>$o['ref']])) ?>"><b><?= h($o['ref']) ?></b></a></td><td><?= h(date('M j, H:i', strtotime($o['time_iso']))) ?></td>
    <td><?= h($o['name'] ?: '—') ?><br><small><?= h($o['email']) ?></small></td><td><?= h($o['state']) ?></td><td><?= h($o['payment_label']) ?></td>
    <td class="r"><?= usd($o['total_usd']) ?></td><td><?= status_badge($o['status']) ?><?= overdue($o) ? ' <span class="st st-cancelled">Overdue</span>' : '' ?></td></tr>
  <?php endforeach; ?></tbody></table>
<?php }
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex, nofollow">
<title><?= h(($NAV[$active] ?? 'Admin').' · '.$S['brand'].' admin') ?></title>
<link rel="icon" href="assets/favicon.svg" type="image/svg+xml">
<link rel="stylesheet" href="assets/admin.css?v=<?= @filemtime(FK_ROOT.'/assets/admin.css') ?>">
</head>
<body class="<?= is_admin() ? 'in' : 'out' ?>">
<?php if(!is_admin()): ?>
<main class="auth">
  <form method="post" action="<?= h(self_url($v === 'login' && !empty($_GET['v']) ? $_GET['v'] : $v)) ?>" class="panel">
    <div class="brand"><img src="assets/favicon.svg" alt=""><div><b><?= h($S['brand']) ?></b><small>Store admin</small></div></div>
    <?= admin_csrf_field() ?>
    <?php foreach($flash as [$t, $m]): ?><div class="note <?= $t ?>"><?= h($m) ?></div><?php endforeach; ?>
    <?php foreach($form_errors as $e): ?><div class="note err"><?= h($e) ?></div><?php endforeach; ?>
    <?php if($v === 'setup'): ?>
      <h1>Create your sign-in</h1><p class="muted">The first person to open this page sets the admin sign-in, so do it now.</p>
      <input type="hidden" name="do" value="setup">
      <?php fld('user', 'Username', in_str('user'), '', 'text', 'required autocomplete="username"'); ?>
      <?php fld('password', 'Password (10+ characters)', '', '', 'password', 'required autocomplete="new-password"'); ?>
      <?php fld('confirm', 'Repeat password', '', '', 'password', 'required autocomplete="new-password"'); ?>
      <button class="btn">Create sign-in</button>
    <?php else: ?>
      <h1>Sign in</h1>
      <input type="hidden" name="do" value="login">
      <?php fld('user', 'Username', in_str('user'), '', 'text', 'required autocomplete="username" autofocus'); ?>
      <?php fld('password', 'Password', '', '', 'password', 'required autocomplete="current-password"'); ?>
      <button class="btn">Sign in</button>
    <?php endif; ?>
  </form>
</main>
<?php else: ?>
<aside class="side">
  <div class="brand"><img src="assets/favicon.svg" alt=""><div><b><?= h($S['brand']) ?></b><small>Store admin</small></div></div>
  <nav><?php foreach($NAV as $k=>$t): ?><a href="<?= h(self_url($k)) ?>"<?= $active === $k ? ' class="on"' : '' ?>><?= h($t) ?></a><?php endforeach; ?></nav>
  <div class="side-foot"><a href="<?= h(site_link()) ?>" target="_blank">View store ↗</a><a href="<?= h(self_url('logout')) ?>">Sign out</a></div>
</aside>
<main class="content">
<?php foreach($flash as [$t, $m]): ?><div class="note <?= $t ?>"><?= h($m) ?></div><?php endforeach; ?>

<?php if($v === 'dashboard'):
  $open = array_filter($ORDERS, fn($o)=>in_array($o['status'], ['new','reported'], true));
  $toship = array_filter($ORDERS, fn($o)=>$o['status'] === 'paid');
  $rev = array_sum(array_map(fn($o)=>in_array($o['status'], ['paid','shipped'], true) && strtotime($o['time_iso']) > time() - 30*86400 ? $o['total_usd'] : 0, $ORDERS));
  $live = array_filter($STORE['payments'], fn($m)=>!empty($m['enabled']) && ($m['type'] === 'bitcoin' ? btc_ready() : trim($m['handle']) !== ''));
  $todo = [];
  if(!$live) $todo[] = ['Add your payment details (Cash App tag, Zelle, crypto addresses…) so customers can check out.', 'payments'];
  if(trim($S['smtp_host']) === '') $todo[] = ['Set up email sending (SMTP) so order emails reach inboxes, then send a test email.', 'messages'];
  if(empty($S['sms_enabled'])) $todo[] = ['Optional: connect Twilio to text payment instructions and tracking to customers.', 'messages'];
  if(trim($S['legal_name']) === '' || trim($S['address']) === '') $todo[] = ['Add your business name and U.S. business address (shown in customer emails).', 'settings'];
  if(!is_https() && !is_local_host()) $todo[] = ['This admin was opened without HTTPS. Install an SSL certificate on your hosting (most hosts do it for free).', 'settings'];
?>
  <h1>Dashboard</h1>
  <div class="kpis">
    <a class="kpi" href="<?= h(self_url('orders', ['s'=>'open'])) ?>"><b><?= count($open) ?></b><span>Awaiting / reported payment</span></a>
    <a class="kpi" href="<?= h(self_url('orders', ['s'=>'paid'])) ?>"><b><?= count($toship) ?></b><span>Paid — ready to ship</span></a>
    <div class="kpi"><b><?= usd($rev) ?></b><span>Paid sales, last 30 days</span></div>
    <div class="kpi"><b><?= count($ORDERS) ?></b><span>Orders in total</span></div>
  </div>
  <?php if($todo): ?><div class="panel"><h2>Finish setting up</h2><ul class="todo"><?php foreach($todo as [$t, $l]): ?><li><a href="<?= h(self_url($l)) ?>"><?= h($t) ?></a></li><?php endforeach; ?></ul></div><?php endif; ?>
  <div class="panel"><h2>Latest orders</h2><?php if($ORDERS): orders_table(array_slice($ORDERS, 0, 10)); else: ?><p class="muted">No orders yet. They’ll appear here, and you’ll get an email<?= sms_ready() && trim($S['sms_shop_to']) !== '' ? ' and a text' : '' ?> for each one.</p><?php endif; ?></div>
  <?php if(empty($S['pretty_urls'])): ?><img src="rewrite-check" alt="" width="1" height="1" style="position:absolute;opacity:0"><?php endif; ?>

<?php elseif($v === 'orders'):
  $s = str($_GET['s'] ?? ''); $q = strtolower(str($_GET['q'] ?? ''));
  $list = array_filter($ORDERS, function($o) use($s, $q){
    if($s === 'open' && !in_array($o['status'], ['new','reported'], true)) return false;
    if($s !== '' && $s !== 'open' && $o['status'] !== $s) return false;
    return $q === '' || strpos(strtolower($o['ref'].' '.$o['name'].' '.$o['email'].' '.$o['phone']), $q) !== false;
  }); ?>
  <h1>Orders</h1>
  <form class="filters" method="get"><input type="hidden" name="v" value="orders">
    <select name="s" onchange="this.form.submit()"><option value="">All statuses</option><option value="open"<?= $s === 'open' ? ' selected' : '' ?>>Needs payment check</option><?php foreach(ORDER_STATUSES as $k=>$t): ?><option value="<?= $k ?>"<?= $s === $k ? ' selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?></select>
    <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search name, email, phone or order no."><button class="btn ghost">Search</button></form>
  <div class="panel"><?php if($list): orders_table($list); else: ?><p class="muted">No orders match.</p><?php endif; ?></div>

<?php elseif($v === 'order'): $o = order_load(str($_GET['ref'] ?? ''));
  if(!$o): ?><h1>Order not found</h1><p><a href="<?= h(self_url('orders')) ?>">Back to orders</a></p><?php else:
  if(!empty($o['btc'])){ if(btc_sync($o)) order_save($o); } ?>
  <p class="back"><a href="<?= h(self_url('orders')) ?>">← Orders</a></p>
  <h1><?= h($o['ref']) ?> <?= status_badge($o['status']) ?><?= overdue($o) ? ' <span class="st st-cancelled">Overdue — unpaid after '.(int)$S['hold_hours'].'h</span>' : '' ?></h1>
  <p class="muted">Placed <?= h(date('l, F j Y, H:i', strtotime($o['time_iso']))) ?> · <?= usd($o['total_usd']) ?> by <b><?= h($o['payment_label']) ?></b> · <a href="<?= h(order_link($o['ref'])) ?>" target="_blank">Customer’s order page ↗</a></p>
  <div class="cols">
    <div>
      <div class="panel"><h2>Items</h2>
        <table class="tbl"><tbody><?php foreach($o['lines'] as $l): ?><tr><td class="nowrap"><?= (int)$l['qty'] ?> ×</td><td><?= h($l['name']) ?><?= $l['option'] !== '' ? '<br><small>'.h($l['option']).'</small>' : '' ?></td><td class="r"><?= usd($l['unit']) ?></td><td class="r"><b><?= usd($l['total']) ?></b></td></tr><?php endforeach; ?>
          <tr><td></td><td>Shipping — <?= h($o['ship_label']) ?></td><td></td><td class="r"><?= $o['shipping_usd'] > 0 ? usd($o['shipping_usd']) : 'Free' ?></td></tr>
          <tr class="tot"><td></td><td>Total</td><td></td><td class="r"><?= usd($o['total_usd']) ?></td></tr></tbody></table></div>
      <?php if(!empty($o['btc'])): $b = $o['btc']; ?>
      <div class="panel"><h2>Bitcoin</h2><p><?= h(btc_state_label(btc_state($o))) ?><?= !empty($b['sats']) ? ' · quoted '.btc_amount($b['sats']).' BTC' : '' ?></p>
        <?php if(!empty($b['txid'])): ?><p><a href="<?= h(btc_tx_url($b['txid'])) ?>" target="_blank">View transaction ↗</a> · <?= (int)($b['confirmations'] ?? 0) ?> confirmation(s)</p><?php endif; ?></div>
      <?php endif; ?>
      <?php if(!empty($o['payment_note'])): ?><div class="panel hl"><h2>Customer’s payment details</h2><p><?= nl2br(h($o['payment_note'])) ?></p><small class="muted"><?= h(date('M j, H:i', strtotime($o['reported_iso'] ?? $o['time_iso']))) ?></small></div><?php endif; ?>
      <div class="panel"><h2>Payment instructions sent</h2><pre class="pre"><?= h($o['instructions'] ?? (!empty($o['btc']) ? 'Bitcoin — paid on the order page.' : '')) ?></pre>
        <form method="post"><?= admin_csrf_field() ?><input type="hidden" name="do" value="order_resend"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><button class="btn ghost">Send the payment instructions again</button></form></div>
      <div class="panel"><h2>History</h2><ul class="log"><?php foreach(array_reverse($o['log'] ?? []) as [$t, $m]): ?><li><small><?= h(date('M j, H:i', strtotime($t))) ?></small> <?= h($m) ?></li><?php endforeach; ?>
        <li><small>Emails at checkout</small> shop <?= !empty($o['mail_shop']) ? 'sent' : 'FAILED' ?>, customer <?= !empty($o['mail_customer']) ? 'sent' : 'FAILED' ?><?= isset($o['sms_customer']) ? ', text '.($o['sms_customer'] ? 'sent' : 'FAILED') : '' ?></li></ul></div>
    </div>
    <div>
      <div class="panel"><h2>Customer</h2>
        <?php if(!empty($o['purged'])): ?><p class="muted">Details erased under the <?= (int)$S['purge_days'] ?>-day privacy rule.</p><?php else: ?>
        <p><b><?= h($o['name']) ?></b><br><a href="mailto:<?= h($o['email']) ?>"><?= h($o['email']) ?></a><br><a href="tel:<?= h($o['phone']) ?>"><?= h($o['phone']) ?></a></p>
        <p class="addr"><?= h($o['address1']) ?><?= $o['address2'] !== '' ? '<br>'.h($o['address2']) : '' ?><br><?= h($o['city']) ?>, <?= h($o['state']) ?> <?= h($o['zip']) ?></p>
        <button class="btn ghost" type="button" data-copy="<?= h($o['name']."\n".$o['address1'].($o['address2'] !== '' ? "\n".$o['address2'] : '')."\n".$o['city'].', '.$o['state'].' '.$o['zip']) ?>">Copy address</button>
        <?php if($o['notes'] !== ''): ?><p class="hl" style="margin-top:12px"><b>Notes:</b> <?= nl2br(h($o['notes'])) ?></p><?php endif; ?>
        <p class="muted" style="margin-top:12px">21+ confirmed at checkout · IP <?= h($o['ip']) ?></p><?php endif; ?></div>
      <div class="panel"><h2>Status</h2>
        <form method="post"><?= admin_csrf_field() ?><input type="hidden" name="do" value="order_status"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
          <?php sel('status', 'Order status', ORDER_STATUSES, $o['status']); ?>
          <?php chk('notify', 'Email / text the customer (for Paid or Cancelled)', true); ?>
          <button class="btn">Update status</button></form></div>
      <div class="panel"><h2>Ship it</h2>
        <form method="post"><?= admin_csrf_field() ?><input type="hidden" name="do" value="order_ship"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
          <?php sel('carrier', 'Carrier', array_map(fn($c)=>$c[0], CARRIERS), $o['tracking']['carrier'] ?? 'usps'); ?>
          <?php fld('tracking', 'Tracking number', $o['tracking']['number'] ?? ''); ?>
          <?php chk('notify', 'Email'.(sms_ready() ? ' and text' : '').' the tracking number to the customer', true); ?>
          <button class="btn">Mark shipped</button></form></div>
      <div class="panel"><h2>Private note</h2>
        <form method="post"><?= admin_csrf_field() ?><input type="hidden" name="do" value="order_note"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
          <textarea name="admin_note" rows="3"><?= h($o['admin_note'] ?? '') ?></textarea><button class="btn ghost">Save note</button></form></div>
      <form method="post" onsubmit="return confirm('Delete order <?= h($o['ref']) ?> for good?')"><?= admin_csrf_field() ?><input type="hidden" name="do" value="order_delete"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><button class="btn danger">Delete order</button></form>
    </div>
  </div>
  <?php endif; ?>

<?php elseif($v === 'products'): ?>
  <h1>Products <a class="btn" href="<?= h(self_url('product', ['id'=>'new'])) ?>">+ Add product</a></h1>
  <div class="panel"><table class="tbl"><thead><tr><th></th><th>Product</th><th>Status</th><th class="r">Price</th><th>Homepage</th><th></th></tr></thead><tbody>
  <?php foreach($STORE['products'] as $i=>$p): $ph = photos($p['id']); ?>
    <tr><td><?php if($ph): ?><img class="thumb" src="<?= h($ph[0]) ?>" alt=""><?php else: ?><span class="thumb ph"><?= h(RENDERS[$p['render']] ?? '') ?></span><?php endif; ?></td>
      <td><a href="<?= h(self_url('product', ['id'=>$p['id']])) ?>"><b><?= h($p['short'] ?: $p['name']) ?></b></a><?= !empty($p['hidden']) ? ' <span class="st st-cancelled">Hidden</span>' : '' ?><br><small><?= h($p['id']) ?></small></td>
      <td><?= h(PRODUCT_STATUSES[$p['status']] ?? '') ?></td><td class="r"><?= (float)$p['price'] > 0 ? usd($p['price']) : '<small>not sold online</small>' ?></td>
      <td><?= !empty($p['feature_big']) ? 'Big feature' : (!empty($p['featured']) ? 'Yes' : '—') ?></td>
      <td class="r nowrap">
        <form method="post" class="inline"><?= admin_csrf_field() ?><input type="hidden" name="do" value="product_move"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><button class="mini" name="dir" value="up" <?= $i ? '' : 'disabled' ?>>↑</button><button class="mini" name="dir" value="down" <?= $i < count($STORE['products']) - 1 ? '' : 'disabled' ?>>↓</button></form>
        <form method="post" class="inline"><?= admin_csrf_field() ?><input type="hidden" name="do" value="product_copy"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><button class="mini">Copy</button></form>
      </td></tr>
  <?php endforeach; ?></tbody></table></div>

<?php elseif($v === 'product'):
  $id = str($_GET['id'] ?? ''); $idx = $id === 'new' ? null : product_index($id);
  $p = $F ?: ($idx !== null ? $STORE['products'][$idx] : ['id'=>'', 'name'=>'', 'short'=>'', 'edition'=>'', 'badge'=>'', 'badge_style'=>'gold', 'render'=>'gold', 'status'=>'in', 'price'=>'', 'compare_price'=>'', 'price_note'=>'', 'breaks'=>[], 'options_label'=>'Flavor', 'options'=>[], 'cta'=>'Shop Now', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false, 'specs'=>'', 'desc'=>'', 'seo_title'=>'', 'seo_desc'=>'']);
  $ph = $p['id'] !== '' ? photos($p['id']) : []; ?>
  <p class="back"><a href="<?= h(self_url('products')) ?>">← Products</a></p>
  <h1><?= $idx === null ? 'Add product' : h($p['short'] ?: $p['name']) ?><?php if($idx !== null): ?> <a class="btn ghost" target="_blank" href="<?= h(site_link('product/'.$p['id'])) ?>">View ↗</a><?php endif; ?></h1>
  <form method="post" enctype="multipart/form-data" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="product_save"><input type="hidden" name="old_id" value="<?= h($idx === null ? '' : $p['id']) ?>">
    <div class="g2"><?php fld('name', 'Product name (page heading)', $p['name'], '', 'text', 'required'); fld('short', 'Short name (cart, emails)', $p['short']); ?></div>
    <div class="g3"><?php fld('price', 'Price (USD)', $p['price'], '0 = not sold online (shows the price note and a contact button)', 'text', 'inputmode="decimal"'); fld('compare_price', 'Compare-at price', $p['compare_price'] ?: '', 'Shown crossed out if higher', 'text', 'inputmode="decimal"'); fld('price_note', 'Price note', $p['price_note'], 'e.g. 2 × Mini 2G Gen 6 · 4G Total'); ?></div>
    <div class="g3"><?php sel('status', 'Stock status', PRODUCT_STATUSES, $p['status']); fld('options_label', 'Choice label', $p['options_label'], 'e.g. Flavor'); fld('cta', 'Button text', $p['cta']); ?></div>
    <?php area('options', 'Choices customers pick from (one per line)', implode("\n", $p['options']), 5, 'Leave empty if there’s nothing to choose.'); ?>
    <?php area('breaks', 'Quantity prices (optional, one per line)', implode("\n", array_map(fn($b)=>$b[0].' = '.$b[1], $p['breaks'])), 3, 'e.g. <code>10 = 30</code> means $30 each when buying 10 or more (10-count master box).'); ?>
    <?php area('specs', 'Key details (bullets on cards and the product page)', $p['specs'], 7, FORMAT_HELP); ?>
    <?php area('desc', 'Long description (product page, optional)', $p['desc'], 6, FORMAT_HELP); ?>
    <h2>Look</h2>
    <div class="g3"><?php fld('edition', 'Edition label', $p['edition'], 'e.g. EDITION 01'); fld('badge', 'Badge', $p['badge'], 'e.g. ★ Newest 2026 Flagship'); sel('badge_style', 'Badge style', BADGE_STYLES, $p['badge_style']); ?></div>
    <?php sel('render', '3D drawing (shown when there’s no photo)', RENDERS, $p['render']); ?>
    <div class="f"><span>Photos (up to 4 · JPG, PNG or WebP · the first is the main photo)</span>
      <?php if($ph): ?><div class="photos"><?php foreach($ph as $i=>$x): ?><label class="photo"><img src="<?= h($x) ?>?v=<?= @filemtime(FK_ROOT.'/'.$x) ?>" alt=""><span><input type="radio" name="main" value="<?= $i ?>"<?= $i ? '' : ' checked' ?>> Main</span><span><input type="checkbox" name="rm[]" value="<?= $i ?>"> Remove</span></label><?php endforeach; ?></div><?php endif; ?>
      <input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple></div>
    <h2>Where it shows</h2>
    <?php chk('featured', 'Show in the homepage “Editions” section', !empty($p['featured'])); chk('feature_big', 'Show it as the big featured card at the top of that section', !empty($p['feature_big'])); chk('hidden', 'Hide from the store', !empty($p['hidden'])); ?>
    <h2>Search engines</h2>
    <div class="g2"><?php fld('id', 'Web address', $p['id'], 'product/<b>this-part</b>'); fld('seo_title', 'Page title for Google (optional)', $p['seo_title']); ?></div>
    <?php area('seo_desc', 'Description for Google', $p['seo_desc'], 2); ?>
    <div class="actions"><button class="btn">Save product</button></div>
  </form>
  <?php if($idx !== null): ?><form method="post" onsubmit="return confirm('Delete this product and its photos?')"><?= admin_csrf_field() ?><input type="hidden" name="do" value="product_delete"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><button class="btn danger">Delete product</button></form><?php endif; ?>

<?php elseif($v === 'flavors'): ?>
  <h1>Flavors</h1>
  <p class="muted">The flavors in the homepage “Flavors by Tier” section. To change what customers can pick for a product, edit its “Choices” on the product.</p>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="flavors_save">
    <?php rows_editor('fl', $STORE['flavors'], ['name'=>['Flavor', 'text'], 'tier'=>['Tier', 'select', TIERS], 'strain'=>['Strain', 'text'], 'featured'=>['Show on homepage', 'check'], 'desc'=>['Description', 'area', 2]], 'Add flavor'); ?>
    <div class="actions"><button class="btn">Save flavors</button></div></form>

<?php elseif($v === 'home'): $H = $STORE['home']; $pair = fn($rows)=>array_map(fn($r)=>['a'=>$r[0] ?? '', 'b'=>$r[1] ?? ''], $rows); ?>
  <h1>Homepage <a class="btn ghost" target="_blank" href="<?= h(site_link()) ?>">View ↗</a></h1>
  <p class="muted">In titles, put <code>*asterisks*</code> around the words that should show in gold. <?= FORMAT_HELP ?></p>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="home_save">
    <details open><summary>Hero</summary>
      <?php fld('hero_eyebrow', 'Small line above the title', $H['hero_eyebrow']); area('hero_title', 'Main title (H1)', $H['hero_title'], 2); area('hero_text', 'Introduction', $H['hero_text'], 8); ?>
      <?php foreach(['cta1'=>'Main button', 'cta2'=>'Second button', 'cta3'=>'Third link'] as $k=>$t): ?><div class="g2"><?php fld($k.'[0]', $t.' — text', $H[$k][0]); fld($k.'[1]', $t.' — link', $H[$k][1]); ?></div><?php endforeach; ?>
      <h3>Floating labels (up to 3)</h3><?php rows_editor('hero_tags', $pair($H['hero_tags']), ['a'=>['Big text', 'text'], 'b'=>['Small text', 'text']], 'Add label'); ?>
      <h3>Numbers strip</h3><?php rows_editor('stats', $pair($H['stats']), ['a'=>['Number', 'text'], 'b'=>['Label', 'text']], 'Add number'); ?>
    </details>
    <details><summary>Why buyers choose us</summary>
      <div class="g2"><?php fld('why_eyebrow', 'Small line', $H['why_eyebrow']); fld('why_title', 'Title', $H['why_title']); ?></div>
      <?php rows_editor('why_items', $pair($H['why_items']), ['a'=>['Heading', 'text'], 'b'=>['Text', 'area', 3]], 'Add point'); ?></details>
    <details><summary>What is Ace Ultra Premium</summary>
      <div class="g2"><?php fld('what_eyebrow', 'Small line', $H['what_eyebrow']); fld('what_title', 'Title', $H['what_title']); ?></div><?php area('what_text', 'Answer', $H['what_text'], 6); ?></details>
    <details><summary>Editions (products)</summary>
      <p class="muted">The cards come from <a href="<?= h(self_url('products')) ?>">Products</a> marked “Show in the homepage Editions section”.</p>
      <div class="g2"><?php fld('editions_eyebrow', 'Small line', $H['editions_eyebrow']); fld('editions_title', 'Title', $H['editions_title']); fld('editions_button[0]', 'Button text', $H['editions_button'][0]); fld('editions_button[1]', 'Button link', $H['editions_button'][1]); ?></div></details>
    <details><summary>Flavors by tier</summary>
      <div class="g2"><?php fld('flavors_eyebrow', 'Small line', $H['flavors_eyebrow']); fld('flavors_title', 'Title', $H['flavors_title']); ?></div>
      <?php area('flavors_intro', 'Introduction', $H['flavors_intro'], 2); ?>
      <?php foreach(TIERS as $tk=>$tn): ?><div class="g3"><?php fld("tiers[$tk][0]", "$tn — small line", $H['tiers'][$tk][0]); fld("tiers[$tk][1]", "$tn — title", $H['tiers'][$tk][1]); fld("tiers[$tk][2]", "$tn — subtitle", $H['tiers'][$tk][2]); ?></div><?php endforeach; ?>
      <?php area('flavors_footer', 'Line under the tiers', $H['flavors_footer'], 2); ?>
      <p class="muted">The flavors themselves are edited in <a href="<?= h(self_url('flavors')) ?>">Flavors</a>.</p></details>
    <details><summary>Generation comparison</summary>
      <div class="g2"><?php fld('compare_eyebrow', 'Small line', $H['compare_eyebrow']); fld('compare_title', 'Title', $H['compare_title']); ?></div>
      <?php rows_editor('gens', $H['gens'], ['badge'=>['Badge', 'text'], 'title'=>['Title', 'text'], 'render'=>['Drawing', 'select', RENDERS], 'hot'=>['Highlight this one', 'check'], 'rows'=>['Rows — “Label: value”, one per line', 'area', 4]], 'Add generation'); ?></details>
    <details><summary>Real vs. fake</summary>
      <div class="g2"><?php fld('rvf_eyebrow', 'Small line', $H['rvf_eyebrow']); fld('rvf_title', 'Title', $H['rvf_title']); ?></div>
      <?php area('rvf_intro', 'Introduction', $H['rvf_intro'], 3); rows_editor('rvf_items', $pair($H['rvf_items']), ['a'=>['Heading', 'text'], 'b'=>['Text', 'area', 3]], 'Add check'); area('rvf_footer', 'Line under the checks', $H['rvf_footer'], 2); ?></details>
    <details><summary>Pricing, shipping &amp; guarantee</summary>
      <div class="g2"><?php fld('pricing_eyebrow', 'Small line', $H['pricing_eyebrow']); fld('pricing_title', 'Title', $H['pricing_title']); ?></div>
      <?php area('pricing_intro', 'Introduction', $H['pricing_intro'], 3); fld('ship_title', 'Shipping box heading', $H['ship_title']); area('ship_text', 'Shipping box text', $H['ship_text'], 3, 'The prices and delivery times in the boxes come from <a href="'.h(self_url('shipping')).'">Shipping</a>.'); ?>
      <?php rows_editor('pricing_items', $pair($H['pricing_items']), ['a'=>['Heading', 'text'], 'b'=>['Text', 'area', 3]], 'Add item'); ?></details>
    <details><summary>Search engines</summary>
      <?php fld('seo_title', 'Page title', $H['seo_title']); area('seo_desc', 'Description', $H['seo_desc'], 2); area('schema', 'JSON-LD structured data', $H['schema'], 14, 'Checked before saving. If you change prices, update them here too.', 'class="code"'); ?></details>
    <div class="actions sticky"><button class="btn">Save homepage</button></div>
  </form>

<?php elseif($v === 'pages'): ?>
  <h1>Pages &amp; Blog <a class="btn" href="<?= h(self_url('page', ['slug'=>'new'])) ?>">+ New page</a> <a class="btn ghost" href="<?= h(self_url('page', ['slug'=>'new', 'kind'=>'blog'])) ?>">+ New blog post</a></h1>
  <?php foreach(['page'=>'Pages', 'blog'=>'Blog posts'] as $kind=>$t): ?>
  <div class="panel"><h2><?= $t ?></h2><table class="tbl"><tbody>
    <?php foreach($STORE['pages'] as $pg): if($pg['kind'] !== $kind) continue; ?>
    <tr><td><a href="<?= h(self_url('page', ['slug'=>$pg['slug']])) ?>"><b><?= h($pg['title']) ?></b></a><?= !empty($pg['hidden']) ? ' <span class="st st-cancelled">Hidden</span>' : '' ?><br><small>/<?= h($pg['slug']) ?></small></td>
      <td class="r"><a target="_blank" href="<?= h(site_link($pg['slug'])) ?>">View ↗</a></td></tr>
    <?php endforeach; ?></tbody></table></div>
  <?php endforeach; ?>

<?php elseif($v === 'page'):
  $slug = str($_GET['slug'] ?? ''); $idx = $slug === 'new' ? null : page_index($slug);
  $pg = $F ?: ($idx !== null ? $STORE['pages'][$idx] : ['slug'=>'', 'kind'=>str($_GET['kind'] ?? '') === 'blog' ? 'blog' : 'page', 'title'=>'', 'seo_title'=>'', 'seo_desc'=>'', 'body'=>'', 'schema'=>'', 'products'=>false, 'hidden'=>false, 'date'=>gmdate('Y-m-d')]); ?>
  <p class="back"><a href="<?= h(self_url('pages')) ?>">← Pages &amp; Blog</a></p>
  <h1><?= $idx === null ? ($pg['kind'] === 'blog' ? 'New blog post' : 'New page') : h($pg['title']) ?><?php if($idx !== null): ?> <a class="btn ghost" target="_blank" href="<?= h(site_link($pg['slug'])) ?>">View ↗</a><?php endif; ?></h1>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="page_save"><input type="hidden" name="old_slug" value="<?= h($idx === null ? '' : $pg['slug']) ?>">
    <?php area('title', 'Title (H1)', $pg['title'], 2); ?>
    <div class="g3"><?php sel('kind', 'Type', ['page'=>'Page', 'blog'=>'Blog post'], $pg['kind']); fld('slug', 'Web address', $pg['slug'], 'e.g. <code>shipping-returns</code> or <code>blog/my-guide</code>. Changing it breaks old links.'); fld('date', 'Date', $pg['date'], '', 'date'); ?></div>
    <?php area('body', 'Content', $pg['body'], 22, FORMAT_HELP, 'class="code"'); ?>
    <?php chk('products', 'Show the product cards under the content', !empty($pg['products'])); chk('hidden', 'Hide this page', !empty($pg['hidden'])); ?>
    <h2>Search engines</h2>
    <?php fld('seo_title', 'Page title', $pg['seo_title']); area('seo_desc', 'Description', $pg['seo_desc'], 2); area('schema', 'JSON-LD structured data (optional)', $pg['schema'], 8, 'Blog posts without it get Article data automatically.', 'class="code"'); ?>
    <div class="actions sticky"><button class="btn">Save</button></div></form>
  <?php if($idx !== null): ?><form method="post" onsubmit="return confirm('Delete this page?')"><?= admin_csrf_field() ?><input type="hidden" name="do" value="page_delete"><input type="hidden" name="slug" value="<?= h($pg['slug']) ?>"><button class="btn danger">Delete</button></form><?php endif; ?>

<?php elseif($v === 'shipping'): ?>
  <h1>Shipping</h1><p class="muted">U.S. delivery options shown at checkout and on the homepage.</p>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="shipping_save">
    <?php rows_editor('ship', $STORE['shipping']['methods'], ['label'=>['Name', 'text'], 'price'=>['Price (USD)', 'text'], 'days'=>['Delivery time', 'text'], 'note'=>['Detail (carrier)', 'text'], 'enabled'=>['Offer at checkout', 'check'], 'key'=>['Code (internal)', 'text']], 'Add shipping option'); ?>
    <?php fld('free_over', 'Free shipping when the goods total reaches (USD, 0 = never)', $STORE['shipping']['free_over']); ?>
    <p class="muted">States you don’t ship to are set in <a href="<?= h(self_url('settings')) ?>#rules">Settings → Store rules</a>.</p>
    <div class="actions"><button class="btn">Save shipping</button></div></form>

<?php elseif($v === 'payments'): ?>
  <h1>Payments</h1>
  <p class="muted">Customers choose a method at checkout and instantly get its instructions by email<?= sms_ready() ? ' and text' : '' ?> and on their order page. A method only shows at checkout once it’s ticked and its details are filled in. In instructions, <code>{total}</code>, <code>{total_plain}</code>, <code>{ref}</code> and <code>{handle}</code> are filled in for each order. In the link, <code>{handle}</code> becomes the tag (e.g. <code>https://cash.app/{handle}</code>).</p>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="payments_save">
    <?php rows_editor('pay', $STORE['payments'], ['label'=>['Name', 'text'], 'type'=>['Type', 'select', PAYMENT_TYPES], 'enabled'=>['Offer at checkout', 'check'], 'handle_label'=>['What the details are', 'text'], 'handle'=>['Your details (tag, email, phone or wallet address)', 'text'], 'link'=>['App link (optional)', 'text'], 'instructions'=>['Instructions', 'area', 4], 'key'=>['Code (internal)', 'text']], 'Add payment method'); ?>
    <h2>Bitcoin on the order page</h2>
    <p class="muted">For a method of type “Bitcoin”: the customer sees the exact BTC amount and a QR code, and the payment is detected on the blockchain automatically. Only your public address is stored — never keys or recovery words.</p>
    <div class="g3"><?php fld('btc_address', 'Your Bitcoin address', $S['btc_address'], btc_ready() ? '✓ Valid address' : 'bc1…, 1… or 3…'); fld('btc_quote_minutes', 'Hold the BTC amount for (minutes)', $S['btc_quote_minutes']); fld('btc_confirmations', 'Confirmations before Paid', $S['btc_confirmations']); ?></div>
    <div class="actions"><button class="btn">Save payments</button></div></form>

<?php elseif($v === 'messages'): ?>
  <h1>Email &amp; SMS</h1>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="messages_save">
    <h2>Email sending</h2>
    <p class="muted">Order emails go to customers from this address. For reliable delivery, enter your mailbox’s SMTP details (from your email provider). Without SMTP, your host’s PHP mail is used.</p>
    <div class="g3"><?php fld('order_email', 'New orders are emailed to', $S['order_email'], '', 'email'); fld('mail_from', 'Send emails from', $S['mail_from'], 'Blank = '.$S['email'], 'email'); fld('mail_from_name', 'Sender name', $S['mail_from_name']); ?></div>
    <div class="g3"><?php fld('smtp_host', 'SMTP server', $S['smtp_host'], 'e.g. smtp.gmail.com, smtp.zoho.com, mail.yourhost.com'); fld('smtp_port', 'Port', $S['smtp_port']); sel('smtp_secure', 'Security', ['tls'=>'STARTTLS (587)', 'ssl'=>'SSL (465)'], $S['smtp_secure']); ?></div>
    <div class="g3"><?php fld('smtp_user', 'SMTP username', $S['smtp_user'], '', 'text', 'autocomplete="off"'); fld('smtp_pass', 'SMTP password', '', $S['smtp_pass'] !== '' ? 'Saved — leave empty to keep it' : 'Often an “app password”', 'password', 'autocomplete="new-password"'); ?><div><?php chk('smtp_pass_clear', 'Forget the saved password', false); ?></div></div>
    <div class="testrow"><input type="email" name="test_to" placeholder="Send a test to… (blank = <?= h($S['order_email']) ?>)"><button class="btn ghost" name="do" value="test_email">Save &amp; send test email</button></div>

    <h2>Text messages (Twilio)</h2>
    <p class="muted">Texts customers their payment instructions, payment confirmation and tracking — and texts you each new order. Needs a Twilio account (twilio.com) with a U.S. number; register it for A2P 10DLC business texting as Twilio requires.</p>
    <?php chk('sms_enabled', 'Send text messages', !empty($S['sms_enabled'])); ?>
    <div class="g3"><?php fld('twilio_sid', 'Account SID', $S['twilio_sid'], '', 'text', 'autocomplete="off"'); fld('twilio_token', 'Auth token', '', $S['twilio_token'] !== '' ? 'Saved — leave empty to keep it' : '', 'password', 'autocomplete="new-password"'); fld('twilio_from', 'Your Twilio number', $S['twilio_from'], 'e.g. +1 555 555 5555'); ?></div>
    <?php fld('sms_shop_to', 'Text me new orders at (optional)', $S['sms_shop_to']); ?>
    <div class="testrow"><input type="tel" name="test_sms_to" placeholder="Send a test text to… (blank = the number above)"><button class="btn ghost" name="do" value="test_sms">Save &amp; send test text</button></div>

    <h2>Message wording</h2>
    <p class="muted">Fill-ins: <code>{first_name}</code> <code>{name}</code> <code>{ref}</code> <code>{total}</code> <code>{method}</code> <code>{handle}</code> <code>{link}</code> (customer’s order page) <code>{hold_hours}</code> <code>{brand}</code> <code>{state}</code> · shipping: <code>{carrier}</code> <code>{tracking}</code> <code>{tracking_url}</code>. Order items, totals and payment instructions are added to emails automatically.</p>
    <?php fld('mail_order_subject', 'Order email — subject', $S['mail_order_subject']); area('mail_order_intro', 'Order email — opening', $S['mail_order_intro'], 4); ?>
    <?php fld('mail_paid_subject', 'Payment confirmed — subject', $S['mail_paid_subject']); area('mail_paid_intro', 'Payment confirmed — text', $S['mail_paid_intro'], 3); ?>
    <?php fld('mail_shipped_subject', 'Shipped — subject', $S['mail_shipped_subject']); area('mail_shipped_intro', 'Shipped — opening', $S['mail_shipped_intro'], 3); ?>
    <div class="g2"><?php area('sms_order', 'Text: order placed', $S['sms_order'], 3); area('sms_paid', 'Text: payment confirmed', $S['sms_paid'], 3); area('sms_shipped', 'Text: shipped', $S['sms_shipped'], 3); area('sms_shop_new', 'Text to you: new order', $S['sms_shop_new'], 3); ?></div>
    <?php area('checkout_note', 'Note under “Payment method” at checkout and in the cart', $S['checkout_note'], 2); ?>
    <div class="actions sticky"><button class="btn">Save</button></div></form>

<?php elseif($v === 'settings'): ?>
  <h1>Settings</h1>
  <form method="post" class="panel"><?= admin_csrf_field() ?><input type="hidden" name="do" value="settings_save">
    <h2>Business</h2>
    <div class="g3"><?php fld('brand', 'Store name', $S['brand']); fld('logo_top', 'Logo — big text', $S['logo_top']); fld('logo_sub', 'Logo — small text', $S['logo_sub']); ?></div>
    <div class="g3"><?php fld('domain', 'Website address', $S['domain'], 'Used in emails, links and Google data'); fld('email', 'Customer email', $S['email'], '', 'email'); fld('phone', 'Phone (optional)', $S['phone']); ?></div>
    <div class="g3"><?php fld('legal_name', 'Registered business name', $S['legal_name']); fld('address', 'U.S. business address', $S['address']); fld('support_hours', 'Support hours', $S['support_hours']); ?></div>
    <?php area('independent_notice', 'Independent-store notice (footer)', $S['independent_notice'], 2, 'Leave empty to hide it.'); ?>
    <h2>Header &amp; footer</h2>
    <?php area('announce', 'Top bar (one item per line)', implode("\n", $S['announce']), 4); ?>
    <h3>Menu</h3><?php rows_editor('nav', array_map(fn($r)=>['a'=>$r[0], 'b'=>$r[1]], $S['nav']), ['a'=>['Text', 'text'], 'b'=>['Link (page address or full URL)', 'text']], 'Add menu link'); ?>
    <?php fld('footer_tagline', 'Footer line under the logo', $S['footer_tagline']); ?>
    <h3>Footer columns</h3>
    <div class="g3"><?php for($i = 0; $i < 3; $i++): $c = $S['footer_cols'][$i] ?? ['title'=>'', 'links'=>[]]; ?><div><?php fld("cols[$i][title]", 'Column '.($i + 1).' heading', $c['title']); area("cols[$i][links]", 'Links — “Text | link”, one per line', implode("\n", array_map(fn($l)=>$l[0].' | '.$l[1], $c['links'])), 7); ?></div><?php endfor; ?></div>
    <?php area('footer_disclaimer', 'Footer compliance notice', $S['footer_disclaimer'], 3); fld('copyright', 'Copyright line', $S['copyright'], '{year} = the current year'); ?>
    <h2 id="rules">Store rules</h2>
    <div class="g3"><?php fld('min_order_usd', 'Minimum order before shipping (USD, 0 = none)', $S['min_order_usd']); fld('max_qty', 'Most units of one item per order', $S['max_qty']); fld('hold_hours', 'Unpaid orders are held for (hours)', $S['hold_hours']); ?></div>
    <div class="g3"><?php fld('orders_per_hour', 'Most orders per connection per hour (anti-spam)', $S['orders_per_hour']); fld('purge_days', 'Erase customer details this many days after shipping (0 = never)', $S['purge_days'], 'Your privacy policy promises 30.'); ?></div>
    <div class="f"><span>States you don’t ship to (hidden at checkout)</span><div class="states"><?php foreach(US_STATES as $k=>$n): ?><label><input type="checkbox" name="blocked_states[]" value="<?= $k ?>"<?= in_array($k, $S['blocked_states'], true) ? ' checked' : '' ?>> <?= $k ?></label><?php endforeach; ?></div></div>
    <?php fld('blocked_states_note', 'Message for a blocked state', $S['blocked_states_note']); ?>
    <h2>21+ age check</h2>
    <?php chk('age_gate', 'Ask visitors to confirm they are 21+ before entering (remembered for 30 days)', !empty($S['age_gate'])); ?>
    <div class="g2"><?php fld('age_title', 'Question', $S['age_title']); fld('age_no_url', '“No” goes to', $S['age_no_url']); fld('age_yes', '“Yes” button', $S['age_yes']); fld('age_no', '“No” button', $S['age_no']); ?></div>
    <?php area('age_text', 'Text', $S['age_text'], 2); ?>
    <h2>Security &amp; addresses</h2>
    <?php chk('force_https', 'Always use HTTPS (sends every http:// visit to https://)', !empty($S['force_https']), 'Needs an SSL certificate on your hosting.'); chk('pretty_urls', 'Clean page addresses (/flavors instead of /index.php?r=flavors)', !empty($S['pretty_urls']), 'Needs Apache or LiteSpeed (the included .htaccess). Switches on by itself when the dashboard sees it working.'); ?>
    <h2>Code</h2>
    <?php fld('gsc_verify', 'Google Search Console verification code', $S['gsc_verify'], 'Only the content="…" part of the HTML tag'); area('head_code', 'Code in &lt;head&gt; (analytics)', $S['head_code'], 3, '', 'class="code"'); area('chat_code', 'Live chat code (end of page)', $S['chat_code'], 3, '', 'class="code"'); ?>
    <div class="actions sticky"><button class="btn">Save settings</button></div></form>

<?php elseif($v === 'password'): ?>
  <h1>Sign-in</h1>
  <form method="post" class="panel narrow"><?= admin_csrf_field() ?><input type="hidden" name="do" value="password_save">
    <?php fld('user', 'Username', $AUTH['user'] ?? '', '', 'text', 'required autocomplete="username"'); fld('password', 'New password (leave empty to keep it)', '', '', 'password', 'autocomplete="new-password"'); fld('confirm', 'Repeat new password', '', '', 'password', 'autocomplete="new-password"'); fld('current', 'Current password', '', '', 'password', 'required autocomplete="current-password"'); ?>
    <div class="actions"><button class="btn">Save</button></div>
    <?php if(!empty($AUTH['last_login'])): ?><p class="muted">Last sign-in: <?= h(date('M j Y, H:i', strtotime($AUTH['last_login'][0]))) ?> from <?= h($AUTH['last_login'][1]) ?></p><?php endif; ?></form>
<?php else: ?><h1>Not found</h1><?php endif; ?>
</main>
<script src="assets/admin.js?v=<?= @filemtime(FK_ROOT.'/assets/admin.js') ?>" defer></script>
<?php endif; ?>
</body>
</html>
