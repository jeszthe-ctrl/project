<?php
/* =============================================================
   Amino Asylum Online — admin. Open /admin.php in your browser.

   The first visit asks you to create the admin sign-in, so do
   that straight after uploading. Everything saved here goes to
   data/store.php (last 30 versions kept in data/backups/) and
   orders to data/orders/ — no code is ever changed.
   ============================================================= */

define('FK_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require FK_ROOT.'/inc/store.php';
require FK_ROOT.'/inc/bitcoin.php';

$STORE = store_load();
$HOST  = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
$HTTPS = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
if(!$HTTPS && !empty($STORE['settings']['force_https']) && !in_array($HOST, ['localhost', '127.0.0.1', '::1', ''], true)){
  header('Location: https://'.$_SERVER['HTTP_HOST'].($_SERVER['REQUEST_URI'] ?? '/admin.php'), true, 301); exit;
}
start_session();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');
header("Content-Security-Policy: frame-ancestors 'none'; base-uri 'self'; object-src 'none'; form-action 'self'");
if($HTTPS) header('Strict-Transport-Security: max-age=31536000');

$AUTH = data_read('auth') ?: [];
$IP   = $_SERVER['REMOTE_ADDR'] ?? '';
const IMG_EXTS = ['jpg','jpeg','png','webp'];
/* first path segments the shop uses itself, so pages can't take them */
const RESERVED_SLUGS = ['blog','shop','products','cart','checkout','order','pay','pay-status','sitemap.xml','robots.txt','rewrite-check',
                        'admin.php','index.php','assets','data','inc','tools','dist'];
const MD_HELP = 'Formatting: blank line = new paragraph · "## " heading, "### " subheading · "- " bullet, "1. " numbered list · **bold** · [link text](address) — use a page address like coa-verification, blog/post-address, products/product-id, or a full https:// address · tables with | pipes | · $$ formula $$ · an FAQ is **1. Question** on one line with the answer on the next line.';

/* ---------------- helpers ---------------- */
function self_url($v='dashboard', $extra=[]){ return 'admin.php?'.http_build_query(['v'=>$v] + $extra); }
function go($v='dashboard', $extra=[]){ header('Location: '.self_url($v, $extra)); exit; }
function note($msg, $type='ok'){ $_SESSION['admin_flash'][] = [$type, $msg]; }
function str($v){ return is_string($v) ? trim($v) : ''; }
function in_str($k){ return str($_POST[$k] ?? ''); }
function in_txt($k){ return str_replace("\r", '', in_str($k)); }
function in_arr($k){ $v = $_POST[$k] ?? []; return is_array($v) ? $v : []; }
function num($v, $min=0){ return is_numeric($v) && (float)$v >= $min ? (float)$v : null; }
function codes($s){
  $out = [];
  foreach(preg_split('/[\s,]+/', strtoupper(str($s))) as $c){ if(preg_match('/^[A-Z]{2}$/', $c)) $out[] = $c; }
  return array_values(array_unique($out));
}
function usd($v){ return '$'.number_format((float)$v, 2); }
function shop_link($r=''){ global $STORE; $r = trim($r, '/'); return !empty($STORE['settings']['pretty_urls']) ? ($r === '' ? './' : $r) : ($r === '' ? './' : 'index.php?r='.rawurlencode($r)); }

function is_admin(){ global $AUTH; return !empty($AUTH['key']) && hash_equals($AUTH['key'], (string)($_SESSION['admin'] ?? '')); }
function csrf(){ if(empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(16)); return $_SESSION['admin_csrf']; }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.h(csrf()).'">'; }

/* login throttle: 5 failed attempts from one IP inside 15 minutes locks that IP until they age out */
function recent_fails(){ global $AUTH, $IP; return array_values(array_filter($AUTH['fails'][$IP] ?? [], fn($t)=>$t > time()-900)); }
function record_fail(){
  global $AUTH, $IP;
  $AUTH['fails'][$IP] = array_merge(recent_fails(), [time()]);
  foreach($AUTH['fails'] as $ip=>$ts){
    $AUTH['fails'][$ip] = array_values(array_filter($ts, fn($t)=>$t > time()-900));
    if(!$AUTH['fails'][$ip]) unset($AUTH['fails'][$ip]);
  }
  data_write('auth', $AUTH);
}
function valid_user($u){ return (bool)preg_match('/^[A-Za-z0-9._@-]{3,40}$/', $u); }
function user_ok($u){ global $AUTH; return empty($AUTH['user']) || hash_equals(strtolower($AUTH['user']), strtolower(trim((string)$u))); }
function log_in(){
  global $AUTH, $IP;
  session_regenerate_id(true);
  unset($AUTH['fails'][$IP]);
  data_write('auth', $AUTH);
  $_SESSION['admin'] = $AUTH['key'];
}

function save($msg){
  global $STORE;
  if(store_save($STORE)) note($msg);
  else note('Could not save. The data folder is not writable — ask your host to make it writable by PHP.', 'err');
}
function unique_slug($slug, $taken){
  $base = $slug; $n = 2;
  while(in_array($slug, $taken, true)) $slug = $base.'-'.$n++;
  return $slug;
}
function seo_inputs($name, $row, $ph_title='', $ph_desc=''){ ?>
  <div class="fld"><label class="f">Google title <span class="cnt" data-max="60"></span></label>
    <input type="text" name="<?= h($name) ?>[seo_title]" value="<?= h($row['seo_title'] ?? '') ?>" placeholder="<?= h($ph_title) ?>" maxlength="120" data-count>
    <div class="hint">The blue headline in Google. Under 60 characters is best.</div></div>
  <div class="fld"><label class="f">Google description <span class="cnt" data-max="155"></span></label>
    <textarea name="<?= h($name) ?>[seo_desc]" rows="2" maxlength="320" placeholder="<?= h($ph_desc) ?>" data-count><?= h($row['seo_desc'] ?? '') ?></textarea>
    <div class="hint">The snippet under the headline. 120–155 characters, with the words people search for.</div></div>
<?php }

/* structured data pasted in the admin: empty, or valid JSON (a <script> wrapper is removed) */
function jsonld_in($raw, &$errors){
  $raw = trim(preg_replace('#^\s*<script[^>]*>|</script>\s*$#i', '', str_replace("\r", '', (string)$raw)));
  if($raw === '') return '';
  $v = json_decode($raw, true);
  if(!is_array($v)){ $errors[] = 'The structured data (JSON-LD) isn’t valid JSON ('.json_last_error_msg().'). Fix it or empty the box.'; return $raw; }
  return preg_replace_callback('/^( +)/m', fn($m)=>str_repeat(' ', intdiv(strlen($m[1]), 2)), json_encode($v, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE));
}
function date_in($d){ $d = str($d); return preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) && strtotime($d) ? $d : ''; }

function product_index($id){ global $STORE; foreach($STORE['products'] as $i=>$p){ if($p['id'] === $id) return $i; } return null; }
function page_index($slug){ global $STORE; foreach($STORE['pages'] as $i=>$p){ if($p['slug'] === $slug) return $i; } return null; }
function post_index($slug){ global $STORE; foreach($STORE['posts'] as $i=>$p){ if($p['slug'] === $slug) return $i; } return null; }

/* when a page or post changes address, links to it in menus, cards and buttons follow */
function relink($old, $new){
  global $STORE;
  if($old === $new) return;
  if($old !== '' && $new !== ''){
    $STORE['redirects'] = $STORE['redirects'] ?? [];
    foreach($STORE['redirects'] as $from=>$to) if($to === $old) $STORE['redirects'][$from] = $new;
    $STORE['redirects'][$old] = $new; unset($STORE['redirects'][$new]);
  }
  foreach($STORE['menu'] as $gi=>$g){
    if(($g['link'] ?? null) === $old) $STORE['menu'][$gi]['link'] = $new;
    foreach($g['links'] ?? [] as $li=>$l) if($l[1] === $old) $STORE['menu'][$gi]['links'][$li][1] = $new;
  }
  foreach($STORE['home_cards'] as $i=>$c) if($c[2] === $old) $STORE['home_cards'][$i][2] = $new;
  foreach($STORE['categories'] as $k=>$c) if(($c['page'] ?? '') === $old) $STORE['categories'][$k]['page'] = $new;
  foreach(['cta_link','hero_cta1_link','hero_cta2_link'] as $k) if(($STORE['settings'][$k] ?? '') === $old) $STORE['settings'][$k] = $new;
}

/* "Label | target" lines ⇄ [[label, target], …] */
function pairs_in($text, $cols=2){
  $out = [];
  foreach(preg_split('/\R/', (string)$text) as $line){
    $p = array_map('trim', explode('|', $line));
    if(count($p) < $cols || $p[0] === '') continue;
    $out[] = array_slice($p, 0, $cols);
  }
  return $out;
}
function pairs_out($rows){ return implode("\n", array_map(fn($r)=>implode(' | ', $r), $rows)); }

/* every shopper-facing label in index.php: t('key', 'built-in text') */
function label_defaults(){
  static $out = null;
  if($out !== null) return $out;
  $out = [];
  $src = (string)@file_get_contents(FK_ROOT.'/index.php');
  if(preg_match_all("/\\bth?\\(\\s*'([a-z0-9_]+)'\\s*,\\s*'((?:[^'\\\\]|\\\\.)*)'\\s*\\)/", $src, $m, PREG_SET_ORDER))
    foreach($m as $x) if(!isset($out[$x[1]])) $out[$x[1]] = str_replace(["\\'", '\\\\'], ["'", '\\'], $x[2]);
  return $out;
}

/* ---------------- photos: assets/products/{id}.ext, {id}-2.ext … {id}-4.ext ---------------- */
function photo_paths($id){
  $out = [];
  foreach(photo_slots() as $suf){
    foreach(IMG_EXTS as $e){
      $f = FK_ROOT."/assets/products/{$id}{$suf}.{$e}";
      if(is_file($f)){ $out[] = $f; break; }
    }
  }
  return $out;
}
function photos_arrange($id, $files){
  $dir = FK_ROOT.'/assets/products'; $tmp = [];
  foreach(glob("$dir/thumbs/{$id}-*") ?: [] as $old) @unlink($old);
  foreach($files as $f){
    $t = "$dir/.tmp-".bin2hex(random_bytes(5)).'.'.pathinfo($f, PATHINFO_EXTENSION);
    if(@rename($f, $t)) $tmp[] = $t;
  }
  foreach(array_slice($tmp, 0, count(photo_slots())) as $k=>$t){
    @rename($t, "$dir/{$id}".photo_slots()[$k].'.'.pathinfo($t, PATHINFO_EXTENSION));
  }
}
function image_ext($file){
  $i = @getimagesize($file);
  $map = [IMAGETYPE_JPEG=>'jpg', IMAGETYPE_PNG=>'png', IMAGETYPE_WEBP=>'webp'];
  return $i ? ($map[$i[2]] ?? null) : null;
}
function take_uploads($field, $limit){
  $f = $_FILES[$field] ?? null; $out = [];
  if(!$f || !is_array($f['name'])) return $out;
  $dir = FK_ROOT.'/assets/products';
  if(!is_dir($dir)) @mkdir($dir, 0755, true);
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

/* ---------------- setup / login / logout ---------------- */
$do = in_str('do');
$v  = str($_GET['v'] ?? '') ?: 'dashboard';
$form_errors = []; $form = null;

if($_SERVER['REQUEST_METHOD'] === 'POST' && !$_POST && (int)($_SERVER['CONTENT_LENGTH'] ?? 0) > 0){
  note('That upload was too large for your hosting plan (limit '.ini_get('post_max_size').'). Try smaller photos, or fewer at once.', 'err');
  go(is_admin() ? $v : 'login', array_filter(['id'=>str($_GET['id'] ?? '')]));
}
if($_SERVER['REQUEST_METHOD'] === 'POST' && $do !== '' && !hash_equals(csrf(), in_str('csrf'))){
  note('Your session expired. Please try again.', 'err');
  go(is_admin() ? $v : 'login');
}

if(empty($AUTH['hash'])){
  if($do === 'setup'){
    $pw = (string)($_POST['password'] ?? ''); $user = in_str('user');
    if(!valid_user($user))                            $form_errors[] = 'Choose a username of 3–40 letters or numbers (dots, dashes, _ and @ are fine).';
    elseif(strlen($pw) < 10)                          $form_errors[] = 'Use at least 10 characters.';
    elseif($pw !== (string)($_POST['confirm'] ?? '')) $form_errors[] = 'The two passwords do not match.';
    else {
      $AUTH = ['user'=>$user, 'hash'=>password_hash($pw, PASSWORD_DEFAULT), 'key'=>bin2hex(random_bytes(16)), 'fails'=>[]];
      if(data_write('auth', $AUTH)){ log_in(); note('Sign-in created. Welcome to your shop admin.'); go(); }
      $form_errors[] = 'Could not save. The data folder is not writable — ask your host to make it writable by PHP.';
    }
  }
  $v = 'setup';
} elseif(!is_admin()){
  if($do === 'login'){
    if(count(recent_fails()) >= 5) $form_errors[] = 'Too many attempts. Wait 15 minutes and try again.';
    elseif(password_verify((string)($_POST['password'] ?? ''), $AUTH['hash']) && user_ok($_POST['user'] ?? '')){ log_in(); go(); }
    else { record_fail(); usleep(400000); $form_errors[] = 'Wrong username or password.'; }
  }
  $v = 'login';
}
if(is_admin() && $v === 'logout'){
  unset($_SESSION['admin']); session_regenerate_id(true);
  go('login');
}

/* ---------------- actions (signed-in only) ---------------- */
if(is_admin() && $_SERVER['REQUEST_METHOD'] === 'POST'){

  /* ----- products ----- */
  if($do === 'product_save'){
    $old_id = in_str('old_id');
    $idx = $old_id === '' ? null : product_index($old_id);
    $name = in_str('name');
    $id = slugify(in_str('id') ?: $name);
    $ladder = [];
    foreach(in_arr('lq') as $i=>$q){
      $q = num($q, 1); $pr = num(in_arr('lp')[$i] ?? '', 0);
      if($q !== null && $pr !== null) $ladder[(int)$q] = [(int)$q, round($pr, 2)];
    }
    ksort($ladder);
    $p = [
      'id'=>$id, 'sku'=>in_str('sku'), 'name'=>$name, 'cat'=>in_str('cat'),
      'moq'=>(int)(num(in_str('moq'), 1) ?? 0), 'step'=>(int)(num(in_str('step'), 1) ?? 0),
      'status'=>in_str('status'), 'weight'=>num(in_str('weight'), 0),
      'hidden'=>!empty($_POST['hidden']), 'ladder'=>array_values($ladder), 'desc'=>in_txt('desc'),
      'seo_title'=>str(in_arr('seo')['seo_title'] ?? ''), 'seo_desc'=>str(in_arr('seo')['seo_desc'] ?? ''),
    ];
    if($name === '')                              $form_errors[] = 'Enter a product name.';
    if($id === '')                                $form_errors[] = 'Enter a web address (letters and numbers).';
    elseif(($clash = product_index($id)) !== null && $clash !== $idx) $form_errors[] = "Another product already uses the web address “{$id}”.";
    if(!isset($STORE['categories'][$p['cat']]))   $form_errors[] = 'Choose a category.';
    if(!array_key_exists($p['status'], PRODUCT_STATUSES)) $form_errors[] = 'Choose a status.';
    if($p['moq'] < 1)                             $form_errors[] = 'Minimum order quantity must be 1 or more.';
    if($p['step'] < 1)                            $form_errors[] = 'Sold-in-multiples-of must be 1 or more.';
    if($p['weight'] === null)                     $form_errors[] = 'Enter the weight in kg (0 if unknown).';
    if(!$p['ladder'])                             $form_errors[] = 'Enter at least one price (quantity and unit price).';
    if($old_id !== '' && $idx === null)           $form_errors[] = 'That product no longer exists.';

    if($form_errors){ $form = $p + ['old_id'=>$old_id]; $v = 'product'; }
    else {
      $cur  = photo_paths($old_id !== '' ? $old_id : $id);
      $rm   = array_map('intval', in_arr('rm'));
      $main = (int)in_str('main');
      $keep = [];
      foreach($cur as $i=>$f){ if(in_array($i, $rm, true)) @unlink($f); else $keep[$i] = $f; }
      if(isset($keep[$main])) $keep = [$main=>$keep[$main]] + $keep;
      $new = take_uploads('photos', count(photo_slots()) - count($keep));
      photos_arrange($id, array_merge(array_values($keep), $new));
      foreach(photos($id) as $rel){ thumb($rel); thumb($rel, 160); }
      if($idx === null) $STORE['products'][] = $p; else $STORE['products'][$idx] = $p;
      save($idx === null ? "Added “{$name}”." : "Saved “{$name}”.");
      go('product', ['id'=>$id]);
    }
  }
  if($do === 'product_delete'){
    $idx = product_index(in_str('id'));
    if($idx !== null){
      $p = $STORE['products'][$idx];
      foreach(photo_paths($p['id']) as $f) @unlink($f);
      array_splice($STORE['products'], $idx, 1);
      save("Deleted “{$p['name']}”.");
    }
    go('products');
  }
  if($do === 'product_move'){
    $idx = product_index(in_str('id')); $to = $idx === null ? null : $idx + (in_str('dir') === 'up' ? -1 : 1);
    if($idx !== null && isset($STORE['products'][$to])){
      [$STORE['products'][$idx], $STORE['products'][$to]] = [$STORE['products'][$to], $STORE['products'][$idx]];
      save('Order updated.');
    }
    go('products');
  }
  if($do === 'product_copy'){
    $idx = product_index(in_str('id'));
    if($idx !== null){
      $p = $STORE['products'][$idx];
      $base = $p['id'].'-copy'; $id = $base; $n = 2;
      while(product_index($id) !== null) $id = $base.'-'.$n++;
      $p['id'] = $id; $p['name'] .= ' (copy)'; $p['hidden'] = true;
      array_splice($STORE['products'], $idx + 1, 0, [$p]);
      save('Copied. The copy is hidden until you edit and un-hide it.');
      go('product', ['id'=>$id]);
    }
    go('products');
  }

  /* ----- categories ----- */
  if($do === 'categories_save'){
    $used = array_count_values(array_column($STORE['products'], 'cat'));
    $cats = [];
    foreach(in_arr('cats') as $row){
      if(!is_array($row)) continue;
      $label = str($row['label'] ?? ''); $given = str($row['key'] ?? '');
      $key = $given !== '' ? $given : slugify($label);
      if($key === '' || $label === ''){ continue; }
      if($given === ''){ $base = $key; $n = 2; while(isset($cats[$key]) || isset($STORE['categories'][$key])) $key = $base.'-'.$n++; }
      if(!empty($row['delete'])){
        if(!empty($used[$key])) note("“{$label}” still has {$used[$key]} product(s), so it was kept. Move them first.", 'err');
        else continue;
      }
      $page = str($row['page'] ?? '');
      $cats[$key] = ['label'=>$label, 'page'=>page_index($page) !== null ? $page : ''];
      if($page !== '' && page_index($page) === null) note("“{$label}”: there is no page at “{$page}”, so its products show only on the Shop page.", 'err');
    }
    foreach($used as $key=>$n){ if(!isset($cats[$key]) && isset($STORE['categories'][$key])) $cats[$key] = $STORE['categories'][$key]; }
    $STORE['categories'] = $cats;
    foreach($STORE['pages'] as $i=>$pg) if(($pg['cat'] ?? '') !== '' && !isset($cats[$pg['cat']])) $STORE['pages'][$i]['cat'] = '';
    foreach($cats as $k=>$c) if($c['page'] !== '') $STORE['pages'][page_index($c['page'])]['cat'] = $k;
    save('Categories saved.');
    go('products');
  }

  /* ----- pages (including the home page) ----- */
  if($do === 'page_save' || $do === 'page_delete'){
    $old = in_str('old'); $is_new = in_str('is_new') === '1';
    $idx = $is_new ? null : page_index($old);
    if(!$is_new && $idx === null){ note('That page no longer exists.', 'err'); go('pages'); }
    if($do === 'page_delete'){
      if($old === '') note('The home page can’t be deleted.', 'err');
      else { $t = $STORE['pages'][$idx]['nav'] ?: $STORE['pages'][$idx]['h1']; array_splice($STORE['pages'], $idx, 1); save("Deleted “{$t}”. Remove it from the menu too if it was there."); }
      go('pages');
    }
    $home = !$is_new && $old === '';
    $pg = ['slug'=>$home ? '' : slugify(in_str('slug') ?: in_str('h1')), 'nav'=>in_str('nav'), 'h1'=>in_str('h1'),
           'seo_title'=>str(in_arr('seo')['seo_title'] ?? ''), 'seo_desc'=>str(in_arr('seo')['seo_desc'] ?? ''),
           'body'=>in_txt('body'), 'jsonld'=>jsonld_in($_POST['jsonld'] ?? '', $form_errors),
           'cat'=>isset($STORE['categories'][in_str('cat')]) ? in_str('cat') : '', 'hidden'=>!$home && !empty($_POST['hidden'])];
    if($home) $pg['lede'] = in_txt('lede');
    if($pg['h1'] === '')   $form_errors[] = 'Enter the page headline (H1).';
    if($pg['body'] === '') $form_errors[] = 'Write the page text.';
    if(!$home){
      if($pg['slug'] === '') $form_errors[] = 'Enter a web address for the page.';
      elseif(in_array($pg['slug'], RESERVED_SLUGS, true)) $form_errors[] = "“{$pg['slug']}” is used by the shop itself. Choose another web address.";
      elseif(($c = page_index($pg['slug'])) !== null && $c !== $idx) $form_errors[] = "Another page already uses “{$pg['slug']}”.";
    }
    if($form_errors){ $form = $pg + ['old'=>$old, 'is_new'=>$is_new]; $v = 'page'; }
    else {
      if($idx === null) $STORE['pages'][] = $pg;
      else { $STORE['pages'][$idx] = $pg + $STORE['pages'][$idx]; relink($old, $pg['slug']); }
      foreach($STORE['categories'] as $k=>$c){
        if(($c['page'] ?? '') === $pg['slug'] && $pg['cat'] !== $k) $STORE['categories'][$k]['page'] = '';
        if($pg['cat'] === $k) $STORE['categories'][$k]['page'] = $pg['slug'];
      }
      save('Saved “'.($pg['nav'] ?: $pg['h1']).'”.'.($idx !== null && $old !== $pg['slug'] ? ' The menu and buttons now link to the new address; links written inside page text still need updating by hand.' : ''));
      go('page', ['s'=>$pg['slug']]);
    }
  }

  /* ----- journal posts ----- */
  if($do === 'post_save' || $do === 'post_delete'){
    $old = in_str('old'); $idx = $old === '' ? null : post_index($old);
    if($old !== '' && $idx === null){ note('That post no longer exists.', 'err'); go('posts'); }
    if($do === 'post_delete'){
      if($idx !== null){ $t = $STORE['posts'][$idx]['h1']; array_splice($STORE['posts'], $idx, 1); save("Deleted “{$t}”."); }
      go('posts');
    }
    $p = ['slug'=>slugify(in_str('slug') ?: in_str('h1')), 'h1'=>in_str('h1'), 'short'=>in_str('short'),
          'date'=>date_in(in_str('date')) ?: gmdate('Y-m-d'), 'modified'=>!empty($_POST['bump']) ? gmdate('Y-m-d') : (date_in(in_str('modified')) ?: ''),
          'seo_title'=>str(in_arr('seo')['seo_title'] ?? ''), 'seo_desc'=>str(in_arr('seo')['seo_desc'] ?? ''),
          'body'=>in_txt('body'), 'jsonld'=>jsonld_in($_POST['jsonld'] ?? '', $form_errors), 'hidden'=>!empty($_POST['hidden'])];
    if($p['h1'] === '')   $form_errors[] = 'Enter the headline.';
    if($p['body'] === '') $form_errors[] = 'Write the post.';
    if($p['slug'] === '') $form_errors[] = 'Enter a web address.';
    elseif(($c = post_index($p['slug'])) !== null && $c !== $idx) $form_errors[] = "Another post already uses “{$p['slug']}”.";
    if($form_errors){ $form = $p + ['old'=>$old]; $v = 'post'; }
    else {
      if($idx === null) $STORE['posts'][] = $p;
      else { $STORE['posts'][$idx] = $p + $STORE['posts'][$idx]; relink('blog/'.$old, 'blog/'.$p['slug']); }
      $order = array_flip(array_column($STORE['posts'], 'slug'));
      usort($STORE['posts'], fn($a, $b)=>strcmp($b['date'], $a['date']) ?: $order[$a['slug']] <=> $order[$b['slug']]);
      save("Saved “{$p['h1']}”.");
      go('post', ['s'=>$p['slug']]);
    }
  }
  if($do === 'journal_save'){
    $STORE['journal'] = ['title'=>in_str('title') ?: 'Journal', 'seo_title'=>str(in_arr('seo')['seo_title'] ?? ''), 'seo_desc'=>str(in_arr('seo')['seo_desc'] ?? '')];
    save('Journal page saved.');
    go('posts');
  }

  /* ----- menu, header button, home page hero and cards ----- */
  if($do === 'menu_save'){
    $rows = [];
    foreach(in_arr('groups') as $i=>$row){
      if(!is_array($row) || !empty($row['delete'])) continue;
      $label = str($row['label'] ?? ''); if($label === '') continue;
      $pos = is_numeric($row['pos'] ?? '') ? (float)$row['pos'] : 99 + $i;
      if(($row['type'] ?? '') === 'link') $g = ['label'=>$label, 'link'=>str($row['link'] ?? '') ?: '#'];
      else { $g = ['label'=>$label, 'links'=>pairs_in($row['links'] ?? '')]; if(!empty($row['journal'])) $g['journal'] = true;
             if(!$g['links'] && empty($g['journal'])){ note("“{$label}” has no links, so it was left out.", 'err'); continue; } }
      $rows[] = [$pos, $i, $g];
    }
    usort($rows, fn($a, $b)=>$a[0] <=> $b[0] ?: $a[1] <=> $b[1]);
    $STORE['menu'] = array_column($rows, 2);
    $s = &$STORE['settings'];
    foreach(['cta_label','cta_link','hero_eyebrow','hero_cta1_label','hero_cta1_link','hero_cta2_label','hero_cta2_link','home_journal_title'] as $k) $s[$k] = in_str($k);
    $s['home_journal_count'] = (int)min(12, num(in_str('home_journal_count'), 0) ?? 3);
    unset($s);
    $STORE['home_cards'] = pairs_in(in_str('home_cards'), 3);
    save('Menu and home page saved.');
    go('menu');
  }

  /* ----- text & labels ----- */
  if($do === 'labels_save'){
    $defs = label_defaults(); $labels = [];
    foreach(in_arr('labels') as $k=>$val){
      $val = str($val);
      if(isset($defs[$k]) && $val !== '' && $val !== $defs[$k]) $labels[$k] = $val;
    }
    $STORE['labels'] = $labels;
    save(count($labels).' label'.(count($labels) === 1 ? '' : 's').' changed from the built-in text.');
    go('labels');
  }

  /* ----- shipping ----- */
  if($do === 'shipping_save'){
    $zones = []; $seen = [];
    $rates = function($row, $what){
      $out = [];
      foreach(SHIP_METHODS as $m){
        $base = num($row[$m]['base'] ?? '', 0); $kg = num($row[$m]['per_kg'] ?? '', 0);
        if($base === null || $kg === null){ note("$what was skipped: fill in all four prices.", 'err'); return null; }
        $out[$m] = ['base'=>round($base, 2), 'per_kg'=>round($kg, 2)];
      }
      return $out;
    };
    $countries = [];
    foreach(preg_split('/\R/', (string)($_POST['countries'] ?? '')) as $line){
      if(preg_match('/^\s*([A-Za-z]{2})\s*[=:,|]\s*(.+?)\s*$/', $line, $m)) $countries[strtoupper($m[1])] = $m[2];
    }
    if($countries) $STORE['countries'] = $countries; else note('The country list was empty, so the old list was kept.', 'err');
    $states = [];
    foreach(preg_split('/\R/', (string)($_POST['us_states'] ?? '')) as $line){
      if(preg_match('/^\s*([A-Za-z]{2})\s*[=:,|]\s*(.+?)\s*$/', $line, $m)) $states[strtoupper($m[1])] = $m[2];
    }
    if($states) $STORE['us_states'] = $states;
    foreach(in_arr('zones') as $row){
      if(!is_array($row) || !empty($row['delete'])) continue;
      $name = str($row['name'] ?? ''); $cc = codes($row['countries'] ?? '');
      if($name === '' && !$cc) continue;
      if($name === '' || !$cc){ note('A zone was skipped: it needs a name and country codes.', 'err'); continue; }
      $r = $rates($row, "“{$name}”"); if(!$r) continue;
      foreach($cc as $i=>$c){
        if(!isset($STORE['countries'][$c])){ note("$c in “{$name}” isn’t in your country list, so it was left out.", 'err'); unset($cc[$i]); continue; }
        if(isset($seen[$c])) note("$c is in both “{$seen[$c]}” and “{$name}” — the first zone is used.", 'err');
        $seen[$c] = $seen[$c] ?? $name;
      }
      $zones[] = ['name'=>$name, 'countries'=>array_values($cc)] + $r;
    }
    $rest = $rates(in_arr('rest'), 'Everywhere else') ?? zone_rates($STORE['shipping']['rest']);
    $methods = [];
    foreach(ship_methods($STORE) as $m=>$old){
      $row = in_arr('methods')[$m] ?? [];
      $methods[$m] = ['label'=>str($row['label'] ?? '') ?: $old['label'], 'days'=>str($row['days'] ?? '') ?: $old['days']];
    }
    $STORE['shipping'] = ['methods'=>$methods, 'round_up'=>!empty($_POST['round_up']), 'express_diff'=>!empty($_POST['express_diff']), 'zones'=>$zones, 'rest'=>$rest];
    foreach(['free_ship_usd'=>'Free shipping', 'min_order_usd'=>'Minimum order'] as $k=>$what){
      $n = num(in_str($k), 0);
      if($n !== null) $STORE['settings'][$k] = round($n, 2); else note("$what: enter an amount in USD (0 turns it off). The old amount was kept.", 'err');
    }
    save('Shipping saved.');
    go('shipping');
  }

  /* ----- payments ----- */
  if($do === 'payments_save'){
    $pays = [];
    foreach(in_arr('pays') as $row){
      if(!is_array($row) || !empty($row['delete'])) continue;
      $label = str($row['label'] ?? '');
      if($label === '') continue;
      $key = slugify(str($row['key'] ?? '') ?: $label); $base = $key; $n = 2;
      while(isset($pays[$key])) $key = $base.'-'.$n++;
      $where = str($row['countries'] ?? '');
      $pays[$key] = ['label'=>$label, 'note'=>str($row['note'] ?? ''),
                     'countries'=>($where === '' || $where === '*') ? '*' : codes($where),
                     'enabled'=>!empty($row['enabled']), 'discount'=>max(0, min(90, (float)(num($row['discount'] ?? '', 0) ?? 0))),
                     'instructions'=>str_replace("\r", '', str($row['instructions'] ?? ''))];
      if(($row['type'] ?? '') === 'bitcoin') $pays[$key]['type'] = 'bitcoin';
    }
    $STORE['payments'] = $pays;
    $addr = btc_norm(in_str('btc_address'));
    if($addr === '' || btc_valid_address($addr)) $STORE['settings']['btc_address'] = $addr;
    else note("“{$addr}” isn’t a valid Bitcoin address (check for a missing or mistyped character), so the old address was kept.", 'err');
    foreach(['btc_quote_minutes'=>[10, 1440], 'btc_confirmations'=>[1, 6]] as $k=>[$lo, $hi]){ $n = num(in_str($k), $lo); if($n !== null) $STORE['settings'][$k] = (int)min($hi, $n); }
    if(array_filter($pays, fn($m)=>btc_method($m) && !empty($m['enabled'])) && !btc_ready()) note('Bitcoin is switched on, but there’s no valid wallet address yet, so it’s hidden from checkout.', 'err');
    save('Payment methods saved.');
    go('payments');
  }

  /* ----- settings ----- */
  if($do === 'settings_save'){
    $s = &$STORE['settings'];
    foreach(['email','order_email'] as $k){
      if(in_str($k) !== '' && !filter_var(in_str($k), FILTER_VALIDATE_EMAIL)){ note("“".in_str($k)."” isn’t a valid email address, so the old one was kept.", 'err'); $_POST[$k] = $s[$k]; }
    }
    foreach(['brand','legal_name','address','email','phone','order_email','domain','topbar','copyright'] as $k) $s[$k] = in_str($k);
    if($s['brand'] === '') $s['brand'] = 'Amino Asylum Online';
    /* logo: a new upload replaces the old one; "use the original" goes back to assets/logo.png */
    $own = fn($rel)=>is_string($rel) && preg_match('#^assets/products/site-logo-[a-f0-9]{6,20}\.(png|jpg|webp)$#', $rel);
    $lf = $_FILES['logo_file'] ?? null;
    if($lf && is_array($lf) && !is_array($lf['name']) && ($lf['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE){
      $ext = ($lf['error'] === UPLOAD_ERR_OK && $lf['size'] <= 4*1024*1024) ? image_ext($lf['tmp_name']) : null;
      if(!$ext) note('The logo did not upload: use a PNG, JPG or WebP under 4 MB. A PNG with a transparent background looks best.', 'err');
      else {
        $dir = FK_ROOT.'/assets/products';
        if(!is_dir($dir)) @mkdir($dir, 0755, true);
        $rel = 'assets/products/site-logo-'.bin2hex(random_bytes(5)).'.'.$ext;
        if(move_uploaded_file($lf['tmp_name'], FK_ROOT.'/'.$rel)){
          shrink_image(FK_ROOT.'/'.$rel, 1200);
          if($own($s['logo'] ?? '')) @unlink(FK_ROOT.'/'.$s['logo']);
          $s['logo'] = $rel;
        } else note('Could not store the logo. Make sure assets/products is writable.', 'err');
      }
    } elseif(!empty($_POST['logo_reset'])){
      if($own($s['logo'] ?? '')) @unlink(FK_ROOT.'/'.$s['logo']);
      $s['logo'] = '';
    }
    $s['domain'] = rtrim($s['domain'], '/');
    if(!preg_match('#^https?://[a-z0-9.-]+(:\d+)?$#i', $s['domain'])) note('“Website address” should look like https://aminoasylum.online — Google links and emails use it.', 'err');
    $s['notice'] = in_txt('notice');
    $s['age_check'] = !empty($_POST['age_check']);
    $s['age_text'] = in_txt('age_text');
    foreach(['reply_hours'=>1, 'hold_hours'=>0, 'purge_days'=>0] as $k=>$lo){ $n = num(in_str($k), $lo); if($n !== null) $s[$k] = (int)$n; }
    $mv = rtrim(in_str('moved_to'), '/');
    if($mv === '' || preg_match('#^https?://[a-z0-9.-]+(:\d+)?$#i', $mv)) $s['moved_to'] = $mv;
    else note('“This site has moved to” needs just the new address, like https://example.com, so it was left unchanged.', 'err');
    $s['pretty_urls'] = !empty($_POST['pretty_urls']);
    $s['force_https'] = !empty($_POST['force_https']);
    $s['head_code']   = in_txt('head_code');
    $s['chat_code']   = in_txt('chat_code');
    foreach(['google_verify', 'bing_verify'] as $k){
      $vv = in_str($k); if(preg_match('/content=["\']([^"\']+)["\']/i', $vv, $m)) $vv = $m[1];
      $s[$k] = preg_replace('/[^A-Za-z0-9_\-]/', '', $vv);
    }
    $s['smtp_host']   = preg_replace('/[^A-Za-z0-9.\-]/', '', in_str('smtp_host'));
    $s['smtp_secure'] = in_array(in_str('smtp_secure'), ['ssl', 'tls', 'none'], true) ? in_str('smtp_secure') : 'ssl';
    $s['smtp_port']   = (int)(num(in_str('smtp_port'), 1) ?? 465);
    $s['smtp_user']   = in_str('smtp_user');
    if((string)($_POST['smtp_pass'] ?? '') !== '') $s['smtp_pass'] = (string)$_POST['smtp_pass'];
    if(!empty($_POST['smtp_clear'])) $s['smtp_pass'] = '';
    if(trim($s['chat_code']) !== '' && stripos($s['chat_code'], '<script') === false) note('The live chat code has no <script> tag, so it probably won’t work. Paste the whole snippet from your chat provider.', 'err');
    unset($s);
    save('Settings saved.');
    go('settings');
  }
  if($do === 'mail_test'){
    $to = in_str('to') ?: $STORE['settings']['order_email'];
    if(!filter_var($to, FILTER_VALIDATE_EMAIL)) note('Enter a valid email address to send the test to.', 'err');
    else {
      $how = trim($STORE['settings']['smtp_host'] ?? '') !== '' ? 'your SMTP server ('.$STORE['settings']['smtp_host'].')' : 'your web host’s mail (PHP mail)';
      $ok = shop_mail($to, 'Test email from '.$STORE['settings']['brand'],
        "This is a test from your shop admin.\n\nIf you're reading this, order emails reach this address: new orders go to "
        .$STORE['settings']['order_email']." and confirmations to each customer the moment an order is placed.\n\nSent through $how at ".gmdate('Y-m-d H:i')." UTC.\n");
      data_write('mail-test', ['time'=>time(), 'to'=>$to, 'ok'=>$ok, 'error'=>$GLOBALS['FK_MAIL_ERROR'] ?? '']);
      if($ok) note("Test email handed to $how for $to. Check that inbox (and spam) in the next minute or two.");
      else note('The test email couldn’t be sent. '.($GLOBALS['FK_MAIL_ERROR'] ?? ''), 'err');
    }
    go('settings');
  }

  /* ----- orders ----- */
  if($do === 'order_update'){
    $o = order_load(in_str('ref'));
    if($o){
      $st = in_str('status');
      if(array_key_exists($st, ORDER_STATUSES)){
        if($st === 'shipped' && ($o['status'] ?? '') !== 'shipped') $o['shipped_at'] = time();
        if($st !== 'shipped') unset($o['shipped_at']);
        $o['status'] = $st;
      }
      $o['tracking']   = in_str('tracking');
      $o['admin_note'] = in_txt('admin_note');
      if(order_save($o)) note("Order {$o['ref']} updated."); else note('Could not save the order.', 'err');
      go('order', ['ref'=>$o['ref']]);
    }
    go('orders');
  }
  if($do === 'btc_check' || $do === 'btc_attach'){
    $o = order_load(in_str('ref'));
    if($o && !empty($o['btc'])){
      if($do === 'btc_attach'){
        $txid = strtolower(in_str('txid'));
        if(preg_match('#/tx/([0-9a-f]{64})#i', $txid, $m)) $txid = strtolower($m[1]);
        $claims = btc_claims();
        if(!preg_match('/^[0-9a-f]{64}$/', $txid)) note('That isn’t a transaction ID (64 letters and numbers).', 'err');
        elseif(isset($claims[$txid]) && $claims[$txid] !== $o['ref']) note("That transaction is already matched to order {$claims[$txid]}.", 'err');
        elseif(!($r = btc_lookup_tx($txid, $o['btc']['address']))) note('The block explorers didn’t answer. Try again in a minute.', 'err');
        elseif(!$r['exists']) note('That transaction isn’t on the Bitcoin network (yet).', 'err');
        elseif(!$r['found']) note('That transaction doesn’t pay '.$o['btc']['address'].'.', 'err');
        else { $before = btc_state($o); btc_attach($o, $r['found'], $r['tip']); $after = btc_state($o);
               if($after === 'seen') btc_mail($o, 'received');
               elseif($after !== $before){ if($after === 'confirmed' && in_array($o['status'] ?? 'new', ['new','invoiced'], true)) $o['status'] = 'paid'; btc_mail($o, $after); }
               note('Transaction attached and receipts emailed.'); }
      } else { btc_quote($o); btc_sync($o, true); note('Checked the blockchain: '.btc_state_label(btc_state($o)).'.'); }
      order_save($o);
      go('order', ['ref'=>$o['ref']]);
    }
    go('orders');
  }
  if($do === 'order_delete'){
    $ref = in_str('ref');
    if(valid_ref($ref) && @unlink(data_file('orders/'.$ref))) note("Order $ref deleted.");
    go('orders');
  }

  /* ----- sign-in ----- */
  if($do === 'password'){
    $new = (string)($_POST['new'] ?? ''); $user = in_str('user');
    if(!password_verify((string)($_POST['current'] ?? ''), $AUTH['hash'])) $form_errors[] = 'Your current password is wrong.';
    elseif(!valid_user($user))                                   $form_errors[] = 'Choose a username of 3–40 letters or numbers (dots, dashes, _ and @ are fine).';
    elseif($new !== '' && strlen($new) < 10)                     $form_errors[] = 'Use at least 10 characters for the new password.';
    elseif($new !== (string)($_POST['confirm'] ?? ''))           $form_errors[] = 'The two new passwords do not match.';
    else {
      $AUTH['user'] = $user;
      if($new !== ''){ $AUTH['hash'] = password_hash($new, PASSWORD_DEFAULT); $AUTH['key'] = bin2hex(random_bytes(16)); }
      if(data_write('auth', $AUTH)){ $_SESSION['admin'] = $AUTH['key']; note($new !== '' ? 'Sign-in details saved. Other devices have been signed out.' : 'Username saved.'); go(); }
      $form_errors[] = 'Could not save your sign-in details.';
    }
    $v = 'password';
  }
}

/* ---------------- view data ---------------- */
$NAV = ['dashboard'=>'Dashboard', 'orders'=>'Orders', 'products'=>'Products', 'pages'=>'Pages', 'posts'=>'Journal',
        'menu'=>'Menu & home', 'labels'=>'Text & labels', 'shipping'=>'Shipping', 'payments'=>'Payments', 'settings'=>'Settings', 'password'=>'Sign-in'];
if(is_admin() && !isset($NAV[$v]) && !in_array($v, ['product','order','page','post'], true)) $v = 'dashboard';
$nav_on = ['product'=>'products', 'order'=>'orders', 'page'=>'pages', 'post'=>'posts'][$v] ?? $v;
$flash = $_SESSION['admin_flash'] ?? []; unset($_SESSION['admin_flash']);
$writable = is_writable(data_dir()) && (is_dir(FK_ROOT.'/assets/products') ? is_writable(FK_ROOT.'/assets/products') : is_writable(FK_ROOT.'/assets'));
$S = $STORE['settings'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= h(($NAV[$nav_on] ?? 'Sign in').' · '.$S['brand'].' admin') ?></title>
<link rel="icon" href="assets/favicon.png" type="image/png">
<style>
@font-face{font-family:"Plus Jakarta Sans";src:url(assets/fonts/PlusJakartaSans.woff2) format("woff2");font-weight:400 800;font-display:swap}
:root{--paper:#F7F7F8;--card:#FFF;--ink:#18181B;--ink2:#3F3F46;--muted:#71717A;--line:#E4E4E7;--hair:#F0F0F2;
  --red:#B91C1C;--red2:#991B1B;--tint:#FEF2F2;--ok:#15803D;--warn:#B45309}
*,*::before,*::after{box-sizing:border-box}
body{margin:0;background:var(--paper);color:var(--ink);font:15px/1.55 "Plus Jakarta Sans",system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-variant-numeric:tabular-nums}
a{color:var(--red)} h1,h2,h3{line-height:1.25;margin:0}
button,input,select,textarea{font:inherit;color:inherit}
:focus-visible{outline:2px solid var(--red);outline-offset:2px}
.top{background:#fff;border-bottom:1px solid var(--line)}
.top .in{max-width:1180px;margin:auto;padding:0 16px;display:flex;align-items:center;gap:10px;min-height:58px}
.top .lg{display:block;height:30px;width:auto}
.top b{font-weight:800}.top .sp{margin-left:auto;display:flex;gap:16px;font-size:14px}
.top .sp a{color:var(--ink2);text-decoration:none;font-weight:600}.top .sp a:hover{color:var(--red)}
nav.tabs{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
nav.tabs .in{max-width:1180px;margin:auto;padding:0 8px;display:flex;overflow-x:auto;scrollbar-width:none}
nav.tabs a{padding:13px 12px;text-decoration:none;color:var(--muted);white-space:nowrap;border-bottom:2px solid transparent;font-size:14px;font-weight:600}
nav.tabs a:hover{color:var(--ink)}
nav.tabs a.on{color:var(--ink);border-bottom-color:var(--red)}
nav.tabs a .ct{background:var(--red);color:#fff;border-radius:9px;padding:0 6px;font-size:11.5px;margin-left:4px}
main{max-width:1180px;margin:auto;padding:26px 16px 70px}
h1{font-size:26px;font-weight:800;letter-spacing:-.02em;margin-bottom:6px}
.sub{color:var(--muted);font-size:14px;margin:0 0 18px}
.card{background:var(--card);border:1px solid var(--line);border-radius:12px;padding:20px;margin-bottom:16px}
.card h2{font-size:17px;font-weight:800;margin-bottom:12px}
.msg{border-radius:8px;padding:11px 14px;margin-bottom:12px;font-size:14px;border:1px solid #BBF7D0;border-left:4px solid var(--ok);background:#F0FDF4}
.msg.err{border-color:#FECACA;border-left-color:var(--red);background:var(--tint)}
.msg.warn{border-color:#FDE68A;border-left-color:var(--warn);background:#FFFBEB}
.btn{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--red);background:var(--red);color:#fff;border-radius:8px;
  padding:9px 16px;font-weight:700;cursor:pointer;text-decoration:none;font-size:14px}
.btn:hover{background:var(--red2);color:#fff}
.btn.g{background:#fff;color:var(--ink);border-color:var(--line)}.btn.g:hover{border-color:var(--ink)}
.btn.d{background:#fff;color:var(--red);border-color:var(--red)}
.btn.s{padding:5px 10px;font-size:13px;font-weight:600}
.btn[disabled]{opacity:.4;cursor:default}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center}
.between{justify-content:space-between}
.grid2{display:grid;grid-template-columns:1fr 1fr;gap:0 16px}
.grid3{display:grid;grid-template-columns:repeat(3,1fr);gap:0 16px}
.grid4{display:grid;grid-template-columns:repeat(4,1fr);gap:0 16px}
@media(max-width:760px){.grid2,.grid3,.grid4{grid-template-columns:1fr}}
label.f{display:flex;justify-content:space-between;gap:8px;font-size:13px;font-weight:700;color:var(--ink2);margin-bottom:5px}
.cnt{font-weight:600;color:var(--muted)}.cnt.over{color:var(--red)}
.fld{margin-bottom:14px}
.hint{font-size:12.5px;color:var(--muted);margin-top:4px}
.logo-row{display:flex;gap:16px;align-items:center;flex-wrap:wrap}.logo-prev{display:grid;place-items:center;width:200px;height:84px;padding:10px;border:1px solid var(--line);border-radius:10px;background:#fff}.logo-prev img{max-width:100%;max-height:100%}
input[type=text],input[type=email],input[type=password],input[type=number],input[type=url],input[type=date],select,textarea{
  width:100%;background:#fff;border:1px solid #D4D4D8;border-radius:8px;padding:9px 11px;font-size:14.5px}
input:focus,select:focus,textarea:focus{outline:none;border-color:var(--red);box-shadow:0 0 0 3px var(--tint)}
textarea{min-height:90px;resize:vertical}
textarea.code,.code{font:13px/1.55 ui-monospace,SFMono-Regular,Menlo,Consolas,monospace}
textarea.big{min-height:460px}
table.t{width:100%;border-collapse:collapse;font-size:14px}
table.t th{text-align:left;font-size:12px;color:var(--muted);padding:8px;border-bottom:1px solid var(--line);white-space:nowrap;font-weight:700}
table.t td{padding:9px 8px;border-bottom:1px solid var(--hair);vertical-align:middle}
table.t td.r,table.t th.r{text-align:right}
table.t input,table.t select,table.t textarea{min-width:70px}
table.t tr.hid td{opacity:.55}
.scroll{overflow-x:auto}
.thumb{width:46px;height:46px;border-radius:6px;object-fit:cover;background:var(--hair);display:block}
.pill{display:inline-block;font-size:11.5px;font-weight:700;padding:2px 9px;border-radius:10px;background:var(--hair);color:var(--ink2);white-space:nowrap}
.pill.s-new{background:var(--red);color:#fff}
.pill.s-soldout,.pill.s-cancelled{background:#A1A1AA;color:#fff}
.pill.s-preorder,.pill.s-invoiced{background:#FDE68A;color:#78350F}
.pill.s-low{background:#FED7AA;color:#7C2D12}
.pill.s-paid,.pill.s-shipped,.pill.s-in{background:#DCFCE7;color:#166534}
.pill.hid{background:transparent;border:1px dashed var(--muted)}
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;margin-bottom:16px}
@media(max-width:760px){.stats{grid-template-columns:1fr 1fr}}
.stats div{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px}
.stats b{display:block;font-size:26px;font-weight:800}
.stats span{font-size:13px;color:var(--muted)}
.photos{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:10px}
.photos figure{margin:0;width:120px;font-size:12.5px}
.photos img{width:120px;height:120px;object-fit:cover;border-radius:8px;border:1px solid var(--line);display:block;margin-bottom:5px}
.photos label{display:flex;gap:5px;align-items:center}
.ladder td{padding:4px 6px 4px 0}
.ladder input{width:130px}
.inline{display:inline}
details.card>summary{cursor:pointer;list-style:none;font-weight:800}
details.card>summary::-webkit-details-marker{display:none}
details.card>summary::before{content:"▸ ";color:var(--muted)}
details.card[open]>summary::before{content:"▾ "}
details.card[open]>summary{margin-bottom:14px}
.auth{max-width:400px;margin:60px auto}
.muted{color:var(--muted)} .small{font-size:13px}
dl.kv{display:grid;grid-template-columns:120px 1fr;gap:7px 12px;margin:0;font-size:14px}
dl.kv dt{color:var(--muted)} dl.kv dd{margin:0;word-break:break-word}
.big-phone{font-size:18px;font-weight:800}
.chk{display:flex;gap:8px;align-items:flex-start;font-size:14px;margin-bottom:10px}
.chk input{margin-top:4px;accent-color:var(--red)}
.lbl-k{font:12px ui-monospace,Menlo,monospace;color:var(--muted)}
.lbl-d{font-size:13px;color:var(--ink2);max-width:420px}
.filter{max-width:340px;margin-bottom:12px}
.savebar{position:sticky;bottom:0;background:linear-gradient(transparent,var(--paper) 30%);padding:18px 0 6px;z-index:4}
</style>
</head>
<body>

<div class="top"><div class="in">
  <img class="lg" src="<?= h(site_logo()[0]) ?>" alt="<?= h($S['brand']) ?>" height="30"><span class="muted small">admin</span>
  <?php if(is_admin()): ?>
  <div class="sp"><a href="<?= h(shop_link()) ?>" target="_blank" rel="noopener">View site ↗</a><a href="<?= h(self_url('logout')) ?>">Sign out</a></div>
  <?php endif; ?>
</div></div>

<?php if(is_admin()):
  $new_orders = count(array_filter(orders_all(), fn($o)=>($o['status'] ?? 'new') === 'new')); ?>
<nav class="tabs" aria-label="Admin"><div class="in">
  <?php foreach($NAV as $k=>$label): ?>
    <a href="<?= h(self_url($k)) ?>" class="<?= $nav_on === $k ? 'on' : '' ?>"<?= $nav_on === $k ? ' aria-current="page"' : '' ?>><?= h($label) ?><?php if($k === 'orders' && $new_orders): ?><span class="ct"><?= $new_orders ?></span><?php endif; ?></a>
  <?php endforeach; ?>
</div></nav>
<?php endif; ?>

<main>
<?php foreach($flash as [$type, $msg]): ?><div class="msg <?= $type === 'err' ? 'err' : '' ?>" role="status"><?= h($msg) ?></div><?php endforeach; ?>
<?php if($form_errors): ?><div class="msg err" role="alert"><?php foreach($form_errors as $e) echo '<div>'.h($e).'</div>'; ?></div><?php endif; ?>
<?php if(!$writable): ?><div class="msg err">The <b>data</b> or <b>assets/products</b> folder is not writable, so changes can’t be saved. Ask your host to make them writable by PHP.</div><?php endif; ?>

<?php if($v === 'setup'): ?>
  <div class="auth card">
    <h1>Create your admin sign-in</h1>
    <p class="sub">This is the first visit to your shop admin. Choose a username and a password of at least 10 characters.</p>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="setup">
      <div class="fld"><label class="f" for="un">Username</label><input type="text" id="un" name="user" value="<?= h(in_str('user')) ?>" autocomplete="username" required minlength="3" maxlength="40" autocapitalize="none" spellcheck="false"></div>
      <div class="fld"><label class="f" for="pw">Password</label><input type="password" id="pw" name="password" autocomplete="new-password" required minlength="10"></div>
      <div class="fld"><label class="f" for="pw2">Repeat password</label><input type="password" id="pw2" name="confirm" autocomplete="new-password" required minlength="10"></div>
      <button class="btn" type="submit">Create sign-in</button>
    </form>
  </div>

<?php elseif($v === 'login'): ?>
  <div class="auth card">
    <h1>Sign in</h1>
    <p class="sub"><?= h($S['brand']) ?> admin</p>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="login">
      <div class="fld"><label class="f" for="un">Username</label><input type="text" id="un" name="user" value="<?= h(in_str('user')) ?>" autocomplete="username" autocapitalize="none" spellcheck="false" autofocus required></div>
      <div class="fld"><label class="f" for="pw">Password</label><input type="password" id="pw" name="password" autocomplete="current-password" required></div>
      <button class="btn" type="submit">Sign in</button>
    </form>
  </div>

<?php elseif($v === 'dashboard'):
  $orders = orders_all();
  $by = array_count_values(array_map(fn($o)=>$o['status'] ?? 'new', $orders));
  $visible = array_filter($STORE['products'], fn($p)=>empty($p['hidden']));
  $on = array_filter($STORE['payments'], fn($m)=>!empty($m['enabled']));
  $no_ins = array_filter($on, fn($m)=>!btc_method($m) && trim($m['instructions'] ?? '') === ''); ?>
  <h1>Dashboard</h1>
  <p class="sub">Everything you change here updates the site straight away.</p>
  <?php if(!$STORE['products']): ?><div class="msg warn">The catalog is empty. <a href="<?= h(self_url('product')) ?>">Add your first product</a> — it appears on its category page and in the Shop straight away.</div><?php endif; ?>
  <?php if(array_filter($on, 'btc_method') && !btc_ready()): ?><div class="msg warn">Bitcoin is switched on but has no wallet address, so it’s hidden from checkout. Add your address in <a href="<?= h(self_url('payments')) ?>">Payments</a>.</div><?php endif; ?>
  <?php if($no_ins): ?><div class="msg warn"><?= h(implode(', ', array_column($no_ins, 'label'))) ?> <?= count($no_ins) === 1 ? 'has' : 'have' ?> no payment instructions yet. Customers see the instructions (your $cashtag, Zelle details, wallet address…) right after ordering — add them in <a href="<?= h(self_url('payments')) ?>">Payments</a>, or switch those methods off.</div><?php endif; ?>
  <?php $failed = array_filter(array_slice($orders, 0, 20), fn($o)=>isset($o['mail_shop']) && !$o['mail_shop']);
  if($failed): ?><div class="msg err"><?= count($failed) ?> recent order email<?= count($failed) === 1 ? '' : 's' ?> to <?= h($S['order_email']) ?> failed to send. The orders are safe here, but set up email in <a href="<?= h(self_url('settings')) ?>#email-settings">Settings → Email</a>.</div><?php endif; ?>
  <?php if(!data_read('mail-test')): ?><div class="msg warn">Send yourself a test email in <a href="<?= h(self_url('settings')) ?>#email-settings">Settings → Email</a> to check that order emails reach <?= h($S['order_email']) ?> and your customers.</div><?php endif; ?>
  <?php if(empty($S['pretty_urls'])): ?><div class="msg warn">Clean page addresses (/peptides instead of index.php?r=peptides) are off. They switch on by themselves when your host supports them — see <a href="<?= h(self_url('settings')) ?>#web">Settings → Google &amp; web</a>.</div>
  <?php if(empty($S['pretty_auto'])): ?><script>fetch('rewrite-check', {cache:'no-store'}).then(function(r){ return r.ok ? r.json() : {}; }).then(function(j){ if(j.clean_urls) location.reload(); }).catch(function(){});</script><?php endif; endif; ?>
  <div class="stats">
    <div><b><?= (int)($by['new'] ?? 0) ?></b><span>New orders</span></div>
    <div><b><?= (int)($by['invoiced'] ?? 0) ?></b><span>Awaiting payment</span></div>
    <div><b><?= (int)($by['paid'] ?? 0) ?></b><span>Paid, to ship</span></div>
    <div><b><?= count($visible) ?></b><span>Products live</span></div>
  </div>
  <div class="card">
    <div class="row between" style="margin-bottom:8px"><h2 style="margin:0">Latest orders</h2><a href="<?= h(self_url('orders')) ?>">All orders →</a></div>
    <?php if(!$orders): ?><p class="muted">No orders yet. New orders appear here the moment they’re placed, and are emailed to <?= h($S['order_email']) ?>.</p>
    <?php else: orders_table(array_slice($orders, 0, 6)); endif; ?>
  </div>
  <div class="row"><a class="btn" href="<?= h(self_url('product')) ?>">+ Add a product</a><a class="btn g" href="<?= h(self_url('post')) ?>">+ Write a journal post</a><a class="btn g" href="<?= h(self_url('pages')) ?>">Edit pages</a></div>

<?php elseif($v === 'orders'):
  $orders = orders_all(); $f = str($_GET['status'] ?? '');
  if(array_key_exists($f, ORDER_STATUSES)) $orders = array_filter($orders, fn($o)=>($o['status'] ?? 'new') === $f); ?>
  <h1>Orders</h1>
  <p class="sub">Newest first. Unpaid orders cancel themselves after <?= (int)$S['hold_hours'] ?> hours; customer details are erased <?= (int)$S['purge_days'] ?> days after an order ships (Settings → Orders).</p>
  <div class="row" style="margin-bottom:14px">
    <a class="btn s <?= $f === '' ? '' : 'g' ?>" href="<?= h(self_url('orders')) ?>">All</a>
    <?php foreach(ORDER_STATUSES as $k=>$label): ?><a class="btn s <?= $f === $k ? '' : 'g' ?>" href="<?= h(self_url('orders', ['status'=>$k])) ?>"><?= h($label) ?></a><?php endforeach; ?>
  </div>
  <div class="card"><?php if(!$orders): ?><p class="muted">No orders here.</p><?php else: orders_table($orders); endif; ?></div>

<?php elseif($v === 'order'):
  $o = order_load(str($_GET['ref'] ?? ''));
  if($o && !empty($o['btc']) && in_array(btc_state($o), ['awaiting','reported','seen'], true) && btc_sync($o)) order_save($o);
  if(!$o): ?><p>That order doesn’t exist. <a href="<?= h(self_url('orders')) ?>">Back to orders</a></p>
  <?php else: $st = $o['status'] ?? 'new';
    $link = rtrim($S['domain'], '/').'/'.ltrim(shop_link('order/'.$o['ref']), './').(empty($S['pretty_urls']) ? '&' : '?').'k='.order_key($o['ref']);
    $ins = trim(strtr((string)($STORE['payments'][$o['payment']]['instructions'] ?? ''), ['{total}'=>$o['total'], '{ref}'=>$o['ref'], '{name}'=>$o['name']]));
    $sms = "Hi {$o['name']}, thanks for your {$S['brand']} order {$o['ref']} ({$o['total']}). ".($ins !== '' ? "To pay by {$o['payment_label']}: ".preg_replace('/\s+/', ' ', strip_tags($ins)).' ' : '')."Order page: $link";
    $digits = preg_replace('/[^0-9+]/', '', (string)$o['phone']); ?>
  <p class="small"><a href="<?= h(self_url('orders')) ?>">← Orders</a></p>
  <h1>Order <?= h($o['ref']) ?> <span class="pill s-<?= h($st) ?>"><?= h(status_label(ORDER_STATUSES, $st)) ?></span></h1>
  <p class="sub">Placed <?= h($o['time']) ?> · pays by <b><?= h($o['payment_label']) ?></b><?= !empty($o['auto_cancelled']) ? ' · cancelled automatically (unpaid after '.(int)$S['hold_hours'].' hours)' : '' ?></p>
  <?php if(isset($o['mail_shop']) && (!$o['mail_shop'] || !$o['mail_customer'])): ?><div class="msg err">
    <?= !$o['mail_shop'] ? 'The new-order email to you did not send. ' : '' ?><?= !$o['mail_customer'] ? 'The customer’s confirmation email did not send, so text or email them the details below.' : '' ?></div><?php endif; ?>
  <?php if(!empty($o['purged'])): ?><div class="msg warn">This order shipped more than <?= (int)$S['purge_days'] ?> days ago, so the customer’s personal details were erased as promised in the Privacy Policy.</div><?php endif; ?>
  <div class="grid2">
    <div class="card"><h2>Customer</h2><dl class="kv">
      <dt>Name</dt><dd><?= h($o['name']) ?></dd>
      <dt>Mobile</dt><dd><?php if($digits !== ''): ?><a class="big-phone" href="tel:<?= h($digits) ?>"><?= h($o['phone']) ?></a>
        <div class="row" style="margin-top:6px"><a class="btn s" href="sms:<?= h($digits) ?>?&amp;body=<?= h(rawurlencode($sms)) ?>">Text payment details</a><a class="btn g s" href="tel:<?= h($digits) ?>">Call</a></div><?php else: ?>—<?php endif; ?></dd>
      <dt>Email</dt><dd><?php if($o['email'] !== ''): ?><a href="mailto:<?= h($o['email']) ?>?subject=<?= rawurlencode('Your order '.$o['ref']) ?>"><?= h($o['email']) ?></a><?php else: ?>—<?php endif; ?></dd>
      <dt>Ship to</dt><dd><?= nl2br(h(implode("\n", array_filter([$o['address1'], $o['address2'], trim($o['city'].', '.$o['region'].' '.$o['postcode'], ', '), $o['country_name']])))) ?></dd>
      <?php if(($o['notes'] ?? '') !== ''): ?><dt>Their notes</dt><dd><?= nl2br(h($o['notes'])) ?></dd><?php endif; ?>
      <dt>21+ / RUO</dt><dd><?= !empty($o['age_confirmed']) ? 'Confirmed at checkout' : '<span class="muted">not asked</span>' ?></dd>
      <dt>Order page</dt><dd><a href="<?= h($link) ?>" target="_blank" rel="noopener">Customer’s order page ↗</a> <span class="muted small">(private link from their email)</span></dd>
    </dl></div>
    <div class="card"><h2>Status</h2>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="order_update"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
        <div class="fld"><select name="status" aria-label="Status"><?php foreach(ORDER_STATUSES as $k=>$label): ?><option value="<?= h($k) ?>" <?= $st === $k ? 'selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?></select>
          <div class="hint">The customer’s order page shows this. “Shipped” starts the <?= (int)$S['purge_days'] ?>-day countdown to erase their details.</div></div>
        <div class="fld"><label class="f" for="tr">Tracking number</label><input type="text" id="tr" name="tracking" value="<?= h($o['tracking'] ?? '') ?>"></div>
        <div class="fld"><label class="f" for="an">Private note</label><textarea id="an" name="admin_note" placeholder="Payment received from…, what you sent, anything to remember"><?= h($o['admin_note'] ?? '') ?></textarea></div>
        <button class="btn" type="submit">Save</button>
      </form>
    </div>
  </div>
  <?php if(!empty($o['btc'])): $b = $o['btc']; $bst = btc_state($o); ?>
  <div class="card"><h2>Bitcoin payment <span class="pill <?= $bst === 'confirmed' ? 's-paid' : ($bst === 'short' ? 's-low' : ($bst === 'seen' ? 's-invoiced' : 's-new')) ?>"><?= h(btc_state_label($bst)) ?></span></h2>
    <dl class="kv">
      <dt>Amount due</dt><dd><?= !empty($b['sats']) ? h(btc_amount($b['expected_sats'] ?? $b['sats'])).' BTC <span class="muted small">at $'.number_format($b['rate'], 2).' ('.h($b['rate_source']).')'.(!empty($b['txid']) ? '' : ', held until '.h(gmdate('H:i', $b['expires'])).' UTC').'</span>' : '<span class="muted">not quoted yet (price feeds unavailable)</span>' ?></dd>
      <dt>To address</dt><dd><a href="<?= h(btc_addr_url($b['address'])) ?>" target="_blank" rel="noopener"><code><?= h($b['address']) ?></code></a></dd>
      <?php if(!empty($b['txid'])): ?>
        <dt>Paid</dt><dd><b><?= h(btc_amount($b['paid_sats'])) ?> BTC</b> · <?= (int)($b['confirmations'] ?? 0) ?> confirmation<?= ($b['confirmations'] ?? 0) == 1 ? '' : 's' ?></dd>
        <dt>Transaction</dt><dd><a href="<?= h(btc_tx_url($b['txid'])) ?>" target="_blank" rel="noopener"><code><?= h($b['txid']) ?></code> ↗</a></dd>
      <?php elseif(!empty($b['reported'])): ?>
        <dt>Customer says</dt><dd>paid with <a href="<?= h(btc_tx_url($b['reported'])) ?>" target="_blank" rel="noopener"><code><?= h($b['reported']) ?></code> ↗</a> (not checked yet)</dd>
      <?php endif; ?>
      <dt>Payment page</dt><dd><a href="<?= h(btc_pay_link($o)) ?>" target="_blank" rel="noopener">Customer’s payment page ↗</a></dd>
      <?php if(!empty($b['mails'])): ?><dt>Receipts</dt><dd class="small"><?php foreach($b['mails'] as [$kind, $t, $ok1, $ok2]) echo h(ucfirst($kind)).' · '.h(gmdate('j M H:i', $t)).' UTC'.($ok1 && $ok2 ? '' : ' <span style="color:var(--red)">(email failed)</span>').'<br>'; ?></dd><?php endif; ?>
    </dl>
    <div class="row" style="margin-top:12px">
      <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="btc_check"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><button class="btn s" type="submit">Check the blockchain now</button></form>
      <?php if(empty($b['txid'])): ?>
      <form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="do" value="btc_attach"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
        <input type="text" name="txid" placeholder="Transaction ID the customer sent you" class="code" style="width:340px;max-width:100%" aria-label="Transaction ID"><button class="btn g s" type="submit">Attach</button></form>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>
  <div class="card"><h2>Items</h2><div class="scroll"><table class="t">
    <thead><tr><th>Product</th><th>SKU</th><th class="r">Qty</th><th class="r">Unit</th><th class="r">Total</th></tr></thead><tbody>
    <?php foreach($o['lines'] as $l): ?>
      <tr><td><?= h($l['name']) ?></td><td class="muted"><?= h($l['sku']) ?></td><td class="r"><?= (int)$l['qty'] ?></td><td class="r"><?= usd($l['unit_usd']) ?></td><td class="r"><?= usd($l['total_usd']) ?></td></tr>
    <?php endforeach; ?>
      <tr><td colspan="4" class="r">Goods</td><td class="r"><?= usd($o['goods_usd']) ?></td></tr>
      <?php if((float)($o['discount_usd'] ?? 0) > 0): ?><tr><td colspan="4" class="r"><?= h($o['payment_label']) ?> discount (<?= h($o['discount_pct']) ?>%)</td><td class="r">−<?= usd($o['discount_usd']) ?></td></tr><?php endif; ?>
      <tr><td colspan="4" class="r">Shipping<?= !empty($o['ship_label']) ? ' · '.h($o['ship_label']) : '' ?><?= !empty($o['free_shipping']) ? ' · free-shipping order' : '' ?></td><td class="r"><?= usd($o['shipping_usd']) ?></td></tr>
      <tr><td colspan="4" class="r"><b>Order total</b></td><td class="r"><b><?= usd($o['total_usd']) ?></b></td></tr>
    </tbody></table></div></div>
  <form method="post" onsubmit="return confirm('Delete order <?= h($o['ref']) ?> permanently?')"><?= csrf_field() ?>
    <input type="hidden" name="do" value="order_delete"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>">
    <button class="btn d s" type="submit">Delete order</button> <span class="muted small">Only for test or spam orders.</span></form>
  <?php endif; ?>

<?php elseif($v === 'products'): ?>
  <div class="row between"><div><h1>Products</h1><p class="sub">Products show on their category’s page and in the Shop, in this order. Hidden products stay here but don’t appear on the site.</p></div>
    <a class="btn" href="<?= h(self_url('product')) ?>">+ Add a product</a></div>
  <div class="card scroll"><table class="t">
    <thead><tr><th></th><th>Product</th><th>Category</th><th>Status</th><th class="r">From</th><th class="r">Min. qty</th><th></th></tr></thead><tbody>
    <?php foreach($STORE['products'] as $i=>$p): $ph = photos($p['id']); ?>
      <tr class="<?= !empty($p['hidden']) ? 'hid' : '' ?>">
        <td><?php if($ph): ?><img class="thumb" src="<?= h($ph[0]) ?>?v=<?= @filemtime(FK_ROOT.'/'.$ph[0]) ?>" alt=""><?php else: ?><div class="thumb"></div><?php endif; ?></td>
        <td><a href="<?= h(self_url('product', ['id'=>$p['id']])) ?>"><b><?= h($p['name']) ?></b></a><br><span class="muted small"><?= h($p['sku']) ?></span>
            <?php if(!empty($p['hidden'])): ?> <span class="pill hid">Hidden</span><?php endif; ?></td>
        <td><?= h($STORE['categories'][$p['cat']]['label'] ?? '—') ?></td>
        <td><span class="pill s-<?= h($p['status']) ?>"><?= h(status_label(PRODUCT_STATUSES, $p['status'])) ?></span></td>
        <td class="r"><?= usd(min(array_column($p['ladder'], 1))) ?></td>
        <td class="r"><?= (int)$p['moq'] ?></td>
        <td class="r" style="white-space:nowrap">
          <?php foreach(['up'=>'↑','down'=>'↓'] as $dir=>$arrow): ?>
            <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="product_move"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><input type="hidden" name="dir" value="<?= $dir ?>">
              <button class="btn g s" type="submit" aria-label="Move <?= $dir ?>" <?= ($dir === 'up' && $i === 0) || ($dir === 'down' && $i === count($STORE['products']) - 1) ? 'disabled' : '' ?>><?= $arrow ?></button></form>
          <?php endforeach; ?>
          <a class="btn g s" href="<?= h(self_url('product', ['id'=>$p['id']])) ?>">Edit</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody></table>
    <?php if(!$STORE['products']): ?><p class="muted">No products yet. Click “Add a product” to list your first one.</p><?php endif; ?>
  </div>
  <details class="card" id="categories"><summary>Categories</summary>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="categories_save">
      <p class="small muted" style="margin-top:0">Each category’s products are listed near the top of its page. Ticking “Delete” only works once no product uses the category.</p>
      <div class="scroll"><table class="t"><thead><tr><th>Name</th><th>Shown on page</th><th>Delete</th></tr></thead><tbody>
      <?php $ci = 0; foreach($STORE['categories'] + ['' => ['label'=>'', 'page'=>'']] as $k=>$c): ?>
        <tr><td><input type="hidden" name="cats[<?= $ci ?>][key]" value="<?= h($k) ?>"><input type="text" name="cats[<?= $ci ?>][label]" value="<?= h($c['label']) ?>" placeholder="<?= $k === '' ? 'New category name' : '' ?>" aria-label="Category name"></td>
          <td><select name="cats[<?= $ci ?>][page]" aria-label="Page"><option value="">— Shop page only —</option>
            <?php foreach($STORE['pages'] as $pg) if($pg['slug'] !== ''): ?><option value="<?= h($pg['slug']) ?>" <?= ($c['page'] ?? '') === $pg['slug'] ? 'selected' : '' ?>><?= h($pg['nav'] ?: $pg['h1']) ?></option><?php endif; ?></select></td>
          <td><?php if($k !== ''): ?><input type="checkbox" name="cats[<?= $ci ?>][delete]" value="1" aria-label="Delete"><?php endif; ?></td></tr>
      <?php $ci++; endforeach; ?>
      </tbody></table></div>
      <button class="btn" type="submit" style="margin-top:12px">Save categories</button>
    </form>
  </details>

<?php elseif($v === 'product'):
  $id = str($_GET['id'] ?? '');
  $idx = $id === '' ? null : product_index($id);
  $p = $form ?? ($idx !== null ? $STORE['products'][$idx] + ['old_id'=>$id] : null);
  $is_new = !$p || ($p['old_id'] ?? '') === '';
  $p = ($p ?? []) + ['old_id'=>'', 'id'=>'', 'sku'=>'', 'name'=>'', 'cat'=>array_key_first($STORE['categories']),
                     'moq'=>1, 'step'=>1, 'status'=>'in', 'weight'=>0.05, 'hidden'=>false, 'ladder'=>[], 'desc'=>''];
  $ph = $p['old_id'] !== '' ? photos($p['old_id']) : []; ?>
  <p class="small"><a href="<?= h(self_url('products')) ?>">← Products</a></p>
  <h1><?= $is_new ? 'Add a product' : h($p['name']) ?></h1>
  <p class="sub"><?php if(!$is_new): ?><a href="<?= h(shop_link('products/'.$p['old_id'])) ?>" target="_blank" rel="noopener">View on site ↗</a><?php else: ?>Fill this in and save — the product appears on the site straight away unless you tick “Hide”.<?php endif; ?></p>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?>
    <input type="hidden" name="do" value="product_save"><input type="hidden" name="old_id" value="<?= h($p['old_id']) ?>">
    <div class="card"><h2>Details</h2>
      <div class="fld"><label class="f" for="name">Product name</label><input type="text" id="name" name="name" value="<?= h($p['name']) ?>" required placeholder="e.g. BPC-157 10mg"></div>
      <div class="grid3">
        <div class="fld"><label class="f" for="cat">Category</label><select id="cat" name="cat">
          <?php foreach($STORE['categories'] as $k=>$c): ?><option value="<?= h($k) ?>" <?= $p['cat'] === $k ? 'selected' : '' ?>><?= h($c['label']) ?></option><?php endforeach; ?></select></div>
        <div class="fld"><label class="f" for="status">Status</label><select id="status" name="status">
          <?php foreach(PRODUCT_STATUSES as $k=>$label): ?><option value="<?= h($k) ?>" <?= $p['status'] === $k ? 'selected' : '' ?>><?= h($label) ?></option><?php endforeach; ?></select>
          <div class="hint">“Sold out” shows the product but stops orders.</div></div>
        <div class="fld"><label class="f" for="sku">SKU / batch</label><input type="text" id="sku" name="sku" value="<?= h($p['sku']) ?>"></div>
      </div>
      <div class="fld"><label class="f" for="pid">Web address</label><input type="text" id="pid" name="id" value="<?= h($p['id']) ?>" placeholder="made from the name if blank">
        <div class="hint">Lowercase words and dashes, e.g. bpc-157-10mg. Changing it breaks old links to this product.</div></div>
      <div class="fld"><label class="f" for="desc">Description</label><textarea id="desc" name="desc" rows="8"><?= h($p['desc']) ?></textarea>
        <div class="hint"><?= h(MD_HELP) ?> Purity, batch COA, storage and research context help Google. The RUO notice is added automatically.</div></div>
      <label class="chk"><input type="checkbox" name="hidden" value="1" <?= !empty($p['hidden']) ? 'checked' : '' ?>> Hide from the site</label>
    </div>
    <div class="card"><h2>Ordering &amp; price</h2>
      <div class="grid3">
        <div class="fld"><label class="f" for="moq">Minimum quantity</label><input type="number" id="moq" name="moq" min="1" step="1" value="<?= (int)$p['moq'] ?>"></div>
        <div class="fld"><label class="f" for="step">Sold in multiples of</label><input type="number" id="step" name="step" min="1" step="1" value="<?= (int)$p['step'] ?>"></div>
        <div class="fld"><label class="f" for="weight">Weight per unit (kg)</label><input type="number" id="weight" name="weight" min="0" step="0.01" value="<?= h($p['weight']) ?>">
          <div class="hint">Only used if you charge shipping per kg.</div></div>
      </div>
      <label class="f">Bulk quantity breaks (USD per unit)</label>
      <p class="hint" style="margin:0 0 6px">From this many units, each unit costs this much. One row is enough for a single price. Leave spare rows empty.</p>
      <table class="ladder"><tr><th class="small muted" style="text-align:left">From qty</th><th class="small muted" style="text-align:left">Unit price $</th></tr>
        <?php for($i = 0; $i < max(5, count($p['ladder']) + 2); $i++): $t = $p['ladder'][$i] ?? ['', '']; ?>
          <tr><td><input type="number" name="lq[<?= $i ?>]" min="1" step="1" value="<?= h($t[0]) ?>" aria-label="From quantity"></td>
              <td><input type="number" name="lp[<?= $i ?>]" min="0" step="0.01" value="<?= h($t[1]) ?>" aria-label="Unit price"></td></tr>
        <?php endfor; ?>
      </table>
    </div>
    <div class="card"><h2>Google</h2>
      <p class="small muted" style="margin-top:0">Leave blank to use the product name and the start of the description.</p>
      <?php seo_inputs('seo', $p, $p['name'] ?: 'e.g. BPC-157 10mg Research Peptide | ≥99% HPLC', 'e.g. Lyophilized BPC-157 10mg, batch COA, bulk breaks…'); ?>
    </div>
    <div class="card"><h2>Photos</h2>
      <?php if($ph): ?>
        <div class="photos"><?php foreach($ph as $i=>$src): ?>
          <figure><img src="<?= h($src) ?>?v=<?= @filemtime(FK_ROOT.'/'.$src) ?>" alt="">
            <label><input type="radio" name="main" value="<?= $i ?>" <?= $i === 0 ? 'checked' : '' ?>> Main photo</label>
            <label><input type="checkbox" name="rm[]" value="<?= $i ?>"> Remove</label></figure>
        <?php endforeach; ?></div>
      <?php endif; ?>
      <div class="fld"><label class="f" for="photos">Add photos</label><input type="file" id="photos" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple>
        <div class="hint">Up to 4. JPG, PNG or WebP under 8 MB; square photos around 1200×1200 look best. Without a photo the product shows the red 3D badge.</div></div>
    </div>
    <div class="row savebar"><button class="btn" type="submit"><?= $is_new ? 'Add product' : 'Save changes' ?></button><a class="btn g" href="<?= h(self_url('products')) ?>">Cancel</a></div>
  </form>
  <?php if(!$is_new): ?>
  <div class="row" style="margin-top:26px">
    <form method="post" class="inline"><?= csrf_field() ?><input type="hidden" name="do" value="product_copy"><input type="hidden" name="id" value="<?= h($p['old_id']) ?>"><button class="btn g s" type="submit">Duplicate</button></form>
    <form method="post" class="inline" onsubmit="return confirm('Delete this product and its photos?')"><?= csrf_field() ?><input type="hidden" name="do" value="product_delete"><input type="hidden" name="id" value="<?= h($p['old_id']) ?>"><button class="btn d s" type="submit">Delete product</button></form>
  </div>
  <?php endif; ?>

<?php elseif($v === 'pages'): ?>
  <div class="row between"><div><h1>Pages</h1><p class="sub">Every page of the site, with its text, Google title and description, and structured data. Add a page to the menu in <a href="<?= h(self_url('menu')) ?>">Menu &amp; home</a>.</p></div>
    <a class="btn" href="<?= h(self_url('page', ['new'=>1])) ?>">+ Add a page</a></div>
  <div class="card scroll"><table class="t">
    <thead><tr><th>Page</th><th>Address</th><th>Google title</th><th>Products</th><th></th></tr></thead><tbody>
    <?php foreach($STORE['pages'] as $pg): $tl = mb_strlen($pg['seo_title'] ?? ''); ?>
      <tr class="<?= !empty($pg['hidden']) ? 'hid' : '' ?>"><td><a href="<?= h(self_url('page', ['s'=>$pg['slug']])) ?>"><b><?= h($pg['slug'] === '' ? 'Home page' : ($pg['nav'] ?: $pg['h1'])) ?></b></a><?= !empty($pg['hidden']) ? ' <span class="pill hid">Hidden</span>' : '' ?></td>
        <td class="small code">/<?= h($pg['slug']) ?></td>
        <td class="small"><?= h($pg['seo_title'] ?: '—') ?> <?php if($tl > 60): ?><span class="pill s-low"><?= $tl ?> chars</span><?php endif; ?></td>
        <td class="small"><?= h($STORE['categories'][$pg['cat'] ?? '']['label'] ?? '') ?></td>
        <td class="r"><a class="btn g s" href="<?= h(self_url('page', ['s'=>$pg['slug']])) ?>">Edit</a></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>

<?php elseif($v === 'page'):
  $is_new = !empty($_GET['new']) || ($form['is_new'] ?? false);
  $s = str($_GET['s'] ?? '');
  $idx = $is_new ? null : page_index($s);
  if(!$is_new && $idx === null && !$form): ?><p>That page doesn’t exist. <a href="<?= h(self_url('pages')) ?>">Back to pages</a></p>
  <?php else:
  $pg = $form ?? ($idx !== null ? $STORE['pages'][$idx] + ['old'=>$s] : []);
  $pg += ['old'=>'', 'slug'=>'', 'nav'=>'', 'h1'=>'', 'seo_title'=>'', 'seo_desc'=>'', 'body'=>'', 'jsonld'=>'', 'cat'=>'', 'hidden'=>false, 'lede'=>''];
  $home = !$is_new && $pg['old'] === ''; ?>
  <p class="small"><a href="<?= h(self_url('pages')) ?>">← Pages</a></p>
  <h1><?= $is_new ? 'Add a page' : h($home ? 'Home page' : ($pg['nav'] ?: $pg['h1'])) ?></h1>
  <p class="sub"><?php if(!$is_new): ?><a href="<?= h(shop_link($pg['old'])) ?>" target="_blank" rel="noopener">View on site ↗</a><?php else: ?>New pages are live as soon as you save. Add them to the menu afterwards.<?php endif; ?></p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="page_save"><input type="hidden" name="old" value="<?= h($pg['old']) ?>"><input type="hidden" name="is_new" value="<?= $is_new ? '1' : '' ?>">
    <div class="card"><h2>Page</h2>
      <div class="fld"><label class="f" for="h1">Headline (H1)</label><input type="text" id="h1" name="h1" value="<?= h($pg['h1']) ?>" required></div>
      <div class="grid2">
        <div class="fld"><label class="f" for="nav">Short name</label><input type="text" id="nav" name="nav" value="<?= h($pg['nav']) ?>">
          <div class="hint">Used in breadcrumbs and lists, e.g. “COA Verification”.</div></div>
        <?php if(!$home): ?><div class="fld"><label class="f" for="slug">Web address</label><input type="text" id="slug" name="slug" value="<?= h($pg['slug']) ?>" placeholder="made from the headline if blank">
          <div class="hint">aminoasylum.online/<b>this-part</b>. Changing it moves the page; the menu follows automatically.</div></div><?php endif; ?>
      </div>
      <?php if($home): ?><div class="fld"><label class="f" for="lede">Intro paragraph (under the headline)</label><textarea id="lede" name="lede" rows="4"><?= h($pg['lede']) ?></textarea></div><?php endif; ?>
      <div class="fld"><label class="f" for="body">Page text</label><textarea id="body" name="body" class="code big"><?= h($pg['body']) ?></textarea>
        <div class="hint"><?= h(MD_HELP) ?> The table of contents is built from the ## headings.</div></div>
      <?php if(!$home): ?>
      <div class="grid2">
        <div class="fld"><label class="f" for="cat">List products from category</label><select id="cat" name="cat"><option value="">— none —</option>
          <?php foreach($STORE['categories'] as $k=>$c): ?><option value="<?= h($k) ?>" <?= $pg['cat'] === $k ? 'selected' : '' ?>><?= h($c['label']) ?></option><?php endforeach; ?></select>
          <div class="hint">Shows that category’s products between the headline and the text.</div></div>
        <div class="fld"><label class="f">&nbsp;</label><label class="chk"><input type="checkbox" name="hidden" value="1" <?= !empty($pg['hidden']) ? 'checked' : '' ?>> Hide this page (shows “not found” and leaves the sitemap)</label></div>
      </div>
      <?php endif; ?>
    </div>
    <div class="card"><h2>Google</h2><?php seo_inputs('seo', $pg, $pg['h1']); ?></div>
    <details class="card"<?= $pg['jsonld'] !== '' && $form ? ' open' : '' ?>><summary>Structured data (JSON-LD)</summary>
      <div class="fld"><textarea name="jsonld" class="code" rows="14" spellcheck="false" aria-label="JSON-LD"><?= h($pg['jsonld']) ?></textarea>
        <div class="hint">Schema.org data for Google rich results (FAQPage, Organization, Article…). It’s checked when you save. A breadcrumb is added automatically if yours has none.</div></div>
    </details>
    <div class="row savebar"><button class="btn" type="submit"><?= $is_new ? 'Add page' : 'Save page' ?></button><a class="btn g" href="<?= h(self_url('pages')) ?>">Cancel</a></div>
  </form>
  <?php if(!$is_new && !$home): ?>
  <form method="post" style="margin-top:22px" onsubmit="return confirm('Delete this page?')"><?= csrf_field() ?><input type="hidden" name="do" value="page_delete"><input type="hidden" name="old" value="<?= h($pg['old']) ?>"><button class="btn d s" type="submit">Delete page</button></form>
  <?php endif; endif; ?>

<?php elseif($v === 'posts'): $J = $STORE['journal']; ?>
  <div class="row between"><div><h1>Journal</h1><p class="sub">Articles at /blog, newest first. The Journal menu lists them automatically.</p></div>
    <a class="btn" href="<?= h(self_url('post')) ?>">+ Write a post</a></div>
  <div class="card scroll"><table class="t">
    <thead><tr><th>Post</th><th>Published</th><th>Updated</th><th></th></tr></thead><tbody>
    <?php foreach($STORE['posts'] as $p): ?>
      <tr class="<?= !empty($p['hidden']) ? 'hid' : '' ?>"><td><a href="<?= h(self_url('post', ['s'=>$p['slug']])) ?>"><b><?= h($p['h1']) ?></b></a><?= !empty($p['hidden']) ? ' <span class="pill hid">Hidden</span>' : '' ?><br><span class="muted small code">/blog/<?= h($p['slug']) ?></span></td>
        <td class="small"><?= h($p['date']) ?></td><td class="small"><?= h($p['modified'] ?: '—') ?></td>
        <td class="r"><a class="btn g s" href="<?= h(self_url('post', ['s'=>$p['slug']])) ?>">Edit</a></td></tr>
    <?php endforeach; ?>
    </tbody></table><?php if(!$STORE['posts']): ?><p class="muted">No posts yet.</p><?php endif; ?></div>
  <details class="card"><summary>Journal page (/blog)</summary>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="journal_save">
      <div class="fld"><label class="f" for="jt">Page headline</label><input type="text" id="jt" name="title" value="<?= h($J['title'] ?? 'Journal') ?>"></div>
      <?php seo_inputs('seo', $J); ?>
      <button class="btn" type="submit">Save</button>
    </form>
  </details>

<?php elseif($v === 'post'):
  $s = str($_GET['s'] ?? ''); $idx = $s === '' ? null : post_index($s);
  $p = $form ?? ($idx !== null ? $STORE['posts'][$idx] + ['old'=>$s] : []);
  $p += ['old'=>'', 'slug'=>'', 'h1'=>'', 'short'=>'', 'date'=>gmdate('Y-m-d'), 'modified'=>'', 'seo_title'=>'', 'seo_desc'=>'', 'body'=>'', 'jsonld'=>'', 'hidden'=>false];
  $is_new = $p['old'] === ''; ?>
  <p class="small"><a href="<?= h(self_url('posts')) ?>">← Journal</a></p>
  <h1><?= $is_new ? 'Write a post' : h($p['h1']) ?></h1>
  <p class="sub"><?php if(!$is_new): ?><a href="<?= h(shop_link('blog/'.$p['old'])) ?>" target="_blank" rel="noopener">View on site ↗</a><?php else: ?>Posts are live as soon as you save, unless you tick “Hide”.<?php endif; ?></p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="post_save"><input type="hidden" name="old" value="<?= h($p['old']) ?>">
    <div class="card"><h2>Post</h2>
      <div class="fld"><label class="f" for="h1">Headline (H1)</label><input type="text" id="h1" name="h1" value="<?= h($p['h1']) ?>" required></div>
      <div class="grid2">
        <div class="fld"><label class="f" for="short">Short title</label><input type="text" id="short" name="short" value="<?= h($p['short']) ?>"><div class="hint">For menus and breadcrumbs, e.g. “Did Amino Asylum Shut Down?”</div></div>
        <div class="fld"><label class="f" for="slug">Web address</label><input type="text" id="slug" name="slug" value="<?= h($p['slug']) ?>" placeholder="made from the headline if blank"><div class="hint">/blog/<b>this-part</b></div></div>
      </div>
      <div class="grid3">
        <div class="fld"><label class="f" for="date">Published</label><input type="date" id="date" name="date" value="<?= h($p['date']) ?>"></div>
        <div class="fld"><label class="f" for="mod">Last updated</label><input type="date" id="mod" name="modified" value="<?= h($p['modified']) ?>"></div>
        <div class="fld"><label class="f">&nbsp;</label><label class="chk"><input type="checkbox" name="bump" value="1" <?= $is_new ? '' : 'checked' ?>> Set “last updated” to today</label></div>
      </div>
      <div class="fld"><label class="f" for="body">Article</label><textarea id="body" name="body" class="code big"><?= h($p['body']) ?></textarea><div class="hint"><?= h(MD_HELP) ?></div></div>
      <label class="chk"><input type="checkbox" name="hidden" value="1" <?= !empty($p['hidden']) ? 'checked' : '' ?>> Hide this post</label>
    </div>
    <div class="card"><h2>Google</h2><?php seo_inputs('seo', $p, $p['h1']); ?></div>
    <details class="card"><summary>Structured data (JSON-LD)</summary>
      <div class="fld"><textarea name="jsonld" class="code" rows="14" spellcheck="false" aria-label="JSON-LD"><?= h($p['jsonld']) ?></textarea>
        <div class="hint">Optional extra schema.org data. Article and breadcrumb data are added automatically.</div></div>
    </details>
    <div class="row savebar"><button class="btn" type="submit"><?= $is_new ? 'Publish post' : 'Save post' ?></button><a class="btn g" href="<?= h(self_url('posts')) ?>">Cancel</a></div>
  </form>
  <?php if(!$is_new): ?>
  <form method="post" style="margin-top:22px" onsubmit="return confirm('Delete this post?')"><?= csrf_field() ?><input type="hidden" name="do" value="post_delete"><input type="hidden" name="old" value="<?= h($p['old']) ?>"><button class="btn d s" type="submit">Delete post</button></form>
  <?php endif; ?>

<?php elseif($v === 'menu'): $home_pg = $STORE['pages'][page_index('')] ?? null; ?>
  <h1>Menu &amp; home</h1>
  <p class="sub">The header menu (also used for the mobile menu and the footer columns), the red header button, and the home page hero and cards. The home page text itself is in <a href="<?= h(self_url('page', ['s'=>''])) ?>">Pages → Home page</a>.</p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="menu_save">
    <div class="card"><h2>Header menu</h2>
      <p class="small muted" style="margin-top:0">A <b>dropdown</b> lists links, one per line as <code>Label | address</code>. An address is a page address (peptides, blog, shop, blog/post-address, products/product-id) or a full https:// link. A <b>single link</b> goes straight to one address. Lower “Order” numbers come first.</p>
      <?php $groups = $STORE['menu']; $groups[] = ['label'=>'', 'links'=>[]]; foreach($groups as $i=>$g): $single = isset($g['link']); ?>
      <div class="card" style="background:var(--paper)">
        <div class="grid4">
          <div class="fld"><label class="f">Menu label</label><input type="text" name="groups[<?= $i ?>][label]" value="<?= h($g['label']) ?>" placeholder="<?= $g['label'] === '' ? 'New menu item' : '' ?>"></div>
          <div class="fld"><label class="f">Type</label><select name="groups[<?= $i ?>][type]"><option value="menu">Dropdown</option><option value="link" <?= $single ? 'selected' : '' ?>>Single link</option></select></div>
          <div class="fld"><label class="f">Order</label><input type="number" name="groups[<?= $i ?>][pos]" value="<?= $i + 1 ?>" step="1"></div>
          <div class="fld"><label class="f">&nbsp;</label><?php if($g['label'] !== ''): ?><label class="chk"><input type="checkbox" name="groups[<?= $i ?>][delete]" value="1"> Remove</label><?php endif; ?></div>
        </div>
        <div class="grid2">
          <div class="fld"><label class="f">Dropdown links</label><textarea name="groups[<?= $i ?>][links]" class="code" rows="4"><?= h(pairs_out($g['links'] ?? [])) ?></textarea>
            <label class="chk" style="margin-top:6px"><input type="checkbox" name="groups[<?= $i ?>][journal]" value="1" <?= !empty($g['journal']) ? 'checked' : '' ?>> Also list every journal post</label></div>
          <div class="fld"><label class="f">Single-link address</label><input type="text" name="groups[<?= $i ?>][link]" value="<?= h($g['link'] ?? '') ?>" placeholder="e.g. faq"></div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="grid2">
        <div class="fld"><label class="f" for="cl">Red header button: text</label><input type="text" id="cl" name="cta_label" value="<?= h($S['cta_label']) ?>"></div>
        <div class="fld"><label class="f" for="ck">Red header button: address</label><input type="text" id="ck" name="cta_link" value="<?= h($S['cta_link']) ?>"></div>
      </div>
    </div>
    <div class="card"><h2>Home page hero</h2>
      <div class="fld"><label class="f" for="he">Small line above the headline</label><input type="text" id="he" name="hero_eyebrow" value="<?= h($S['hero_eyebrow']) ?>"></div>
      <div class="grid2">
        <div class="fld"><label class="f">Main button: text</label><input type="text" name="hero_cta1_label" value="<?= h($S['hero_cta1_label']) ?>"></div>
        <div class="fld"><label class="f">Main button: address</label><input type="text" name="hero_cta1_link" value="<?= h($S['hero_cta1_link']) ?>"></div>
        <div class="fld"><label class="f">Second button: text <span class="muted">(blank hides it)</span></label><input type="text" name="hero_cta2_label" value="<?= h($S['hero_cta2_label']) ?>"></div>
        <div class="fld"><label class="f">Second button: address</label><input type="text" name="hero_cta2_link" value="<?= h($S['hero_cta2_link']) ?>"></div>
      </div>
      <p class="small muted">The headline and intro are the home page’s <a href="<?= h(self_url('page', ['s'=>''])) ?>">H1 and intro paragraph</a><?= $home_pg ? ': “'.h($home_pg['h1']).'”' : '' ?>.</p>
    </div>
    <div class="card"><h2>Home page cards</h2>
      <div class="fld"><textarea name="home_cards" class="code" rows="6" aria-label="Home page cards"><?= h(pairs_out($STORE['home_cards'])) ?></textarea>
        <div class="hint">One card per line: <code>Title | Small text | address</code>. Leave empty for no cards.</div></div>
      <div class="grid2">
        <div class="fld"><label class="f">Journal section heading</label><input type="text" name="home_journal_title" value="<?= h($S['home_journal_title']) ?>"></div>
        <div class="fld"><label class="f">Posts shown on the home page</label><input type="number" name="home_journal_count" min="0" max="12" value="<?= (int)$S['home_journal_count'] ?>"><div class="hint">0 hides the section.</div></div>
      </div>
    </div>
    <div class="row savebar"><button class="btn" type="submit">Save menu &amp; home</button></div>
  </form>

<?php elseif($v === 'labels'): $defs = label_defaults(); $L = $STORE['labels'] ?? []; ?>
  <h1>Text &amp; labels</h1>
  <p class="sub">Every button, form label and message the site shows (<?= count($defs) ?> in all). Type over the built-in text to change it; empty a box to go back to the built-in text. Words in {curly brackets} are filled in by the site — keep them.</p>
  <input type="search" class="filter" id="lf" placeholder="Filter, e.g. checkout, phone, cart…" aria-label="Filter labels" style="width:100%;padding:9px 11px;border:1px solid #D4D4D8;border-radius:8px">
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="labels_save">
    <div class="card scroll"><table class="t" id="lt"><thead><tr><th>Built-in text</th><th style="width:45%">Your text</th></tr></thead><tbody>
    <?php foreach($defs as $k=>$d): ?>
      <tr data-s="<?= h(strtolower($k.' '.$d.' '.($L[$k] ?? ''))) ?>"><td><div class="lbl-d"><?= h($d) ?></div><div class="lbl-k"><?= h($k) ?></div></td>
        <td><?php if(mb_strlen($d) > 70): ?><textarea name="labels[<?= h($k) ?>]" rows="2" placeholder="<?= h($d) ?>" aria-label="<?= h($k) ?>"><?= h($L[$k] ?? '') ?></textarea>
          <?php else: ?><input type="text" name="labels[<?= h($k) ?>]" value="<?= h($L[$k] ?? '') ?>" placeholder="<?= h($d) ?>" aria-label="<?= h($k) ?>"><?php endif; ?></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
    <div class="row savebar"><button class="btn" type="submit">Save labels</button></div>
  </form>
  <script>document.getElementById('lf').addEventListener('input', function(){ var q = this.value.toLowerCase().trim(); document.querySelectorAll('#lt tbody tr').forEach(function(r){ r.hidden = q !== '' && r.dataset.s.indexOf(q) < 0; }); });</script>

<?php elseif($v === 'shipping'): $sh = $STORE['shipping']; $M = ship_methods($STORE); ?>
  <h1>Shipping</h1>
  <p class="sub">Prices per order in USD. Shipping = base price + price per kg × order weight. Leave per-kg at 0 for a flat rate.</p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="shipping_save">
    <div class="card"><h2>Order rules</h2>
      <div class="grid3">
        <div class="fld"><label class="f" for="mo">Minimum order (USD, before shipping)</label><input type="number" id="mo" name="min_order_usd" min="0" step="0.01" value="<?= h($S['min_order_usd']) ?>"><div class="hint">0 = no minimum.</div></div>
        <div class="fld"><label class="f" for="fs">Free shipping from (USD)</label><input type="number" id="fs" name="free_ship_usd" min="0" step="0.01" value="<?= h($S['free_ship_usd']) ?>"><div class="hint">Makes the first method free. 0 = off.</div></div>
      </div>
      <label class="chk"><input type="checkbox" name="express_diff" value="1" <?= !empty($sh['express_diff']) ? 'checked' : '' ?>> On free-shipping orders, the faster method costs only the difference (otherwise it keeps its full price)</label>
      <label class="chk"><input type="checkbox" name="round_up" value="1" <?= !empty($sh['round_up']) ? 'checked' : '' ?>> Round shipping up to whole dollars</label>
    </div>
    <div class="card"><h2>Delivery methods</h2>
      <?php foreach($M as $m=>$mm): ?><div class="grid2">
        <div class="fld"><label class="f"><?= $m === 'standard' ? 'First method' : 'Faster method' ?>: name</label><input type="text" name="methods[<?= $m ?>][label]" value="<?= h($mm['label']) ?>"></div>
        <div class="fld"><label class="f">Delivery time</label><input type="text" name="methods[<?= $m ?>][days]" value="<?= h($mm['days']) ?>"></div></div>
      <?php endforeach; ?>
    </div>
    <div class="card"><h2>Rates</h2><div class="scroll"><table class="t">
      <thead><tr><th>Zone</th><th>Countries (codes)</th><?php foreach($M as $mm): ?><th><?= h($mm['label']) ?><br>base $</th><th>per kg $</th><?php endforeach; ?><th>Delete</th></tr></thead><tbody>
      <?php $zones = $sh['zones']; $zones[] = ['name'=>'', 'countries'=>[], 'standard'=>['base'=>'', 'per_kg'=>''], 'express'=>['base'=>'', 'per_kg'=>'']];
      foreach($zones as $i=>$z): $r = $z['name'] === '' ? $z : zone_rates($z); ?>
        <tr><td><input type="text" name="zones[<?= $i ?>][name]" value="<?= h($z['name']) ?>" placeholder="<?= $z['name'] === '' ? 'New zone' : '' ?>"></td>
          <td><input type="text" name="zones[<?= $i ?>][countries]" value="<?= h(implode(', ', $z['countries'])) ?>" placeholder="US"></td>
          <?php foreach(SHIP_METHODS as $m): ?><td><input type="number" step="0.01" min="0" name="zones[<?= $i ?>][<?= $m ?>][base]" value="<?= h($r[$m]['base']) ?>" style="width:90px"></td><td><input type="number" step="0.01" min="0" name="zones[<?= $i ?>][<?= $m ?>][per_kg]" value="<?= h($r[$m]['per_kg']) ?>" style="width:80px"></td><?php endforeach; ?>
          <td><?php if($z['name'] !== ''): ?><input type="checkbox" name="zones[<?= $i ?>][delete]" value="1" aria-label="Delete zone"><?php endif; ?></td></tr>
      <?php endforeach; $rr = zone_rates($sh['rest']); ?>
        <tr><td><b>Everywhere else</b></td><td class="muted small">countries in no zone</td>
          <?php foreach(SHIP_METHODS as $m): ?><td><input type="number" step="0.01" min="0" name="rest[<?= $m ?>][base]" value="<?= h($rr[$m]['base']) ?>" style="width:90px"></td><td><input type="number" step="0.01" min="0" name="rest[<?= $m ?>][per_kg]" value="<?= h($rr[$m]['per_kg']) ?>" style="width:80px"></td><?php endforeach; ?><td></td></tr>
    </tbody></table></div></div>
    <details class="card"><summary>Countries &amp; states you ship to</summary>
      <div class="grid2">
        <div class="fld"><label class="f">Countries at checkout</label><textarea name="countries" class="code" rows="6"><?php foreach($STORE['countries'] as $c=>$n) echo h("$c = $n")."\n"; ?></textarea>
          <div class="hint">One per line: <code>US = United States</code>. With only one country, checkout doesn’t ask for it.</div></div>
        <div class="fld"><label class="f">U.S. states</label><textarea name="us_states" class="code" rows="6"><?php foreach($STORE['us_states'] ?? [] as $c=>$n) echo h("$c = $n")."\n"; ?></textarea>
          <div class="hint">Remove a line to stop shipping to that state.</div></div>
      </div>
    </details>
    <div class="row savebar"><button class="btn" type="submit">Save shipping</button></div>
  </form>

<?php elseif($v === 'payments'): ?>
  <h1>Payments</h1>
  <p class="sub">Customers choose one of these at checkout. No card details are ever collected on the site. The <b>instructions</b> appear on the order page and in the confirmation email the moment the order is placed — put your $cashtag, Zelle email/phone, wallet address and so on there. <code>{total}</code>, <code>{ref}</code> and <code>{name}</code> are filled in for each order.</p>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="payments_save">
    <?php $pays = $STORE['payments'] + ['' => ['label'=>'', 'note'=>'', 'countries'=>'*', 'enabled'=>true, 'discount'=>0, 'instructions'=>'']]; $i = 0;
    foreach($pays as $k=>$m): $btc = btc_method($m); ?>
    <div class="card">
      <div class="row between"><h2 style="margin:0"><?= $k === '' ? 'Add a payment method' : h($m['label']) ?><?= $btc ? ' <span class="pill">automatic</span>' : '' ?></h2>
        <div class="row"><label class="chk" style="margin:0"><input type="checkbox" name="pays[<?= $i ?>][enabled]" value="1" <?= !empty($m['enabled']) ? 'checked' : '' ?>> Offered at checkout</label>
          <?php if($k !== ''): ?><label class="chk" style="margin:0"><input type="checkbox" name="pays[<?= $i ?>][delete]" value="1"> Delete</label><?php endif; ?></div></div>
      <input type="hidden" name="pays[<?= $i ?>][key]" value="<?= h($k) ?>"><?php if($btc): ?><input type="hidden" name="pays[<?= $i ?>][type]" value="bitcoin"><?php endif; ?>
      <div class="grid3" style="margin-top:12px">
        <div class="fld"><label class="f">Name at checkout</label><input type="text" name="pays[<?= $i ?>][label]" value="<?= h($m['label']) ?>"></div>
        <div class="fld"><label class="f">Discount %</label><input type="number" name="pays[<?= $i ?>][discount]" min="0" max="90" step="0.5" value="<?= h($m['discount'] ?? 0) ?>"><div class="hint">Taken off the goods total, e.g. 10 for crypto.</div></div>
        <div class="fld"><label class="f">Countries</label><input type="text" name="pays[<?= $i ?>][countries]" value="<?= h(is_array($m['countries']) ? implode(', ', $m['countries']) : $m['countries']) ?>"><div class="hint">* for all, or codes like US.</div></div>
      </div>
      <div class="fld"><label class="f">Short note under the name</label><input type="text" name="pays[<?= $i ?>][note]" value="<?= h($m['note']) ?>"></div>
      <?php if($btc): ?><p class="small muted">Bitcoin is automatic: the customer sees the exact BTC amount, a QR code and your address, and the site watches the blockchain and marks the order paid. Set your address below.</p>
      <?php else: ?><div class="fld"><label class="f">Payment instructions</label><textarea name="pays[<?= $i ?>][instructions]" rows="3" placeholder="e.g. Send {total} to $YourCashtag with note {ref}. Then reply to your confirmation email with a screenshot."><?= h($m['instructions'] ?? '') ?></textarea>
        <div class="hint">Leave empty to say “we’ll send payment details within <?= (int)$S['reply_hours'] ?> hours” instead.</div></div><?php endif; ?>
    </div>
    <?php $i++; endforeach; ?>
    <div class="card" id="btc"><h2>Bitcoin settings</h2>
      <div class="fld"><label class="f" for="ba">Your Bitcoin address</label><input type="text" id="ba" name="btc_address" value="<?= h($S['btc_address']) ?>" class="code" placeholder="bc1q…" spellcheck="false">
        <div class="hint">A receiving address from your own wallet (bc1…, 1… or 3…). Never enter a private key or seed phrase. Payments are matched to orders by their exact amount.</div></div>
      <div class="grid2">
        <div class="fld"><label class="f" for="bq">Hold the BTC price for (minutes)</label><input type="number" id="bq" name="btc_quote_minutes" min="10" max="1440" value="<?= (int)$S['btc_quote_minutes'] ?>"></div>
        <div class="fld"><label class="f" for="bc">Confirmations before “paid”</label><input type="number" id="bc" name="btc_confirmations" min="1" max="6" value="<?= (int)$S['btc_confirmations'] ?>"></div>
      </div>
    </div>
    <div class="row savebar"><button class="btn" type="submit">Save payments</button></div>
  </form>

<?php elseif($v === 'settings'): $mt = data_read('mail-test'); ?>
  <h1>Settings</h1>
  <p class="sub">Business details, the text shown on every page, order rules, Google and email.</p>
  <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="do" value="settings_save">
    <div class="card"><h2>Business</h2>
      <div class="grid3">
        <div class="fld"><label class="f">Site name</label><input type="text" name="brand" value="<?= h($S['brand']) ?>"><div class="hint">Used in Google titles, emails, and read out for the logo.</div></div>
        <div class="fld"><label class="f">Legal name</label><input type="text" name="legal_name" value="<?= h($S['legal_name']) ?>"></div>
        <div class="fld"><label class="f">Website address</label><input type="url" name="domain" value="<?= h($S['domain']) ?>"></div>
        <div class="fld"><label class="f">Public email</label><input type="email" name="email" value="<?= h($S['email']) ?>"></div>
        <div class="fld"><label class="f">New orders are emailed to</label><input type="email" name="order_email" value="<?= h($S['order_email']) ?>"></div>
        <div class="fld"><label class="f">Public phone <span class="muted">(optional)</span></label><input type="text" name="phone" value="<?= h($S['phone']) ?>"></div>
      </div>
      <div class="fld"><label class="f">Business address <span class="muted">(optional)</span></label><input type="text" name="address" value="<?= h($S['address']) ?>"></div>
      <div class="fld logo-fld"><label class="f" for="logo_file">Logo</label>
        <div class="logo-row"><span class="logo-prev"><img src="<?= h(site_logo()[0]) ?>?v=<?= @filemtime(FK_ROOT.'/'.site_logo()[0]) ?>" alt="Current logo"></span>
          <div><input type="file" id="logo_file" name="logo_file" accept="image/png,image/jpeg,image/webp">
            <?php if(($S['logo'] ?? '') !== ''): ?><label class="chk"><input type="checkbox" name="logo_reset" value="1"> Go back to the original logo</label><?php endif; ?>
            <div class="hint">Shown in the header, footer and mobile menu, and on products that have no photo yet. PNG with a transparent background, about 3× wider than tall, works best.</div></div></div></div>
    </div>
    <div class="card"><h2>On every page</h2>
      <div class="fld"><label class="f">Black bar at the top</label><input type="text" name="topbar" value="<?= h($S['topbar']) ?>"></div>
      <div class="fld"><label class="f">Compliance notice (footer and product pages)</label><textarea name="notice" rows="4"><?= h($S['notice']) ?></textarea><div class="hint">**bold** and [links](address) work here.</div></div>
      <div class="fld"><label class="f">Copyright line</label><input type="text" name="copyright" value="<?= h($S['copyright']) ?>"></div>
    </div>
    <div class="card"><h2>Orders</h2>
      <label class="chk"><input type="checkbox" name="age_check" value="1" <?= !empty($S['age_check']) ? 'checked' : '' ?>> Customers must tick the age &amp; research-use box to order</label>
      <div class="fld"><label class="f">Age &amp; research-use box text</label><textarea name="age_text" rows="3"><?= h($S['age_text']) ?></textarea></div>
      <div class="grid3">
        <div class="fld"><label class="f">Unpaid orders cancel after (hours)</label><input type="number" name="hold_hours" min="0" value="<?= (int)$S['hold_hours'] ?>"><div class="hint">0 = never.</div></div>
        <div class="fld"><label class="f">Erase customer details after shipping (days)</label><input type="number" name="purge_days" min="0" value="<?= (int)$S['purge_days'] ?>"><div class="hint">Your Privacy Policy says 30. 0 = keep.</div></div>
        <div class="fld"><label class="f">You reply with payment details within (hours)</label><input type="number" name="reply_hours" min="1" value="<?= (int)$S['reply_hours'] ?>"><div class="hint">For methods without instructions.</div></div>
      </div>
      <p class="small muted">The mobile phone number is always required at checkout. Minimum order and free shipping are in <a href="<?= h(self_url('shipping')) ?>">Shipping</a>.</p>
    </div>
    <div class="card" id="web"><h2>Google &amp; web</h2>
      <label class="chk"><input type="checkbox" name="pretty_urls" value="1" <?= !empty($S['pretty_urls']) ? 'checked' : '' ?>> Clean page addresses (/peptides). Needs the .htaccess file; switches on by itself when your host supports it.</label>
      <label class="chk"><input type="checkbox" name="force_https" value="1" <?= !empty($S['force_https']) ? 'checked' : '' ?>> Always use the secure https:// address (keep on once your SSL certificate works)</label>
      <div class="grid2">
        <div class="fld"><label class="f">Google Search Console verification</label><input type="text" name="google_verify" value="<?= h($S['google_verify']) ?>" placeholder="paste the meta tag or its code"></div>
        <div class="fld"><label class="f">Bing Webmaster verification</label><input type="text" name="bing_verify" value="<?= h($S['bing_verify']) ?>" placeholder="paste the meta tag or its code"></div>
      </div>
      <div class="fld"><label class="f">This site has moved to</label><input type="url" name="moved_to" value="<?= h($S['moved_to']) ?>" placeholder="leave empty"><div class="hint">Only if you move domains: every page then redirects to the same page there.</div></div>
      <div class="fld"><label class="f">Extra code in &lt;head&gt; (analytics)</label><textarea name="head_code" class="code" rows="3"><?= h($S['head_code']) ?></textarea></div>
      <div class="fld"><label class="f">Live chat code</label><textarea name="chat_code" class="code" rows="3"><?= h($S['chat_code']) ?></textarea><div class="hint">The snippet from Tawk.to, Crisp or similar. It loads after the page and never on checkout.</div></div>
    </div>
    <div class="card" id="email-settings"><h2>Email</h2>
      <p class="small muted" style="margin-top:0">Order emails go out the moment an order is placed. Leave the server empty to use your host’s PHP mail; for reliable delivery use your mailbox’s SMTP details.</p>
      <div class="grid4">
        <div class="fld"><label class="f">SMTP server</label><input type="text" name="smtp_host" value="<?= h($S['smtp_host']) ?>" placeholder="mail.aminoasylum.online"></div>
        <div class="fld"><label class="f">Port</label><input type="number" name="smtp_port" value="<?= (int)$S['smtp_port'] ?>"></div>
        <div class="fld"><label class="f">Security</label><select name="smtp_secure"><?php foreach(['ssl'=>'SSL (465)','tls'=>'STARTTLS (587)','none'=>'None'] as $k=>$l): ?><option value="<?= $k ?>" <?= $S['smtp_secure'] === $k ? 'selected' : '' ?>><?= $l ?></option><?php endforeach; ?></select></div>
        <div class="fld"><label class="f">Username</label><input type="text" name="smtp_user" value="<?= h($S['smtp_user']) ?>" autocomplete="off"></div>
      </div>
      <div class="grid2">
        <div class="fld"><label class="f">Password</label><input type="password" name="smtp_pass" value="" autocomplete="new-password" placeholder="<?= $S['smtp_pass'] !== '' ? '•••••• saved — type to replace' : '' ?>"></div>
        <div class="fld"><label class="f">&nbsp;</label><?php if($S['smtp_pass'] !== ''): ?><label class="chk"><input type="checkbox" name="smtp_clear" value="1"> Forget the saved password</label><?php endif; ?></div>
      </div>
    </div>
    <div class="row savebar"><button class="btn" type="submit">Save settings</button></div>
  </form>
  <div class="card"><h2>Send a test email</h2>
    <?php if($mt): ?><p class="small <?= $mt['ok'] ? '' : 'muted' ?>">Last test: <?= h(gmdate('j M Y H:i', $mt['time'])) ?> UTC to <?= h($mt['to']) ?> — <?= $mt['ok'] ? 'sent' : 'failed: '.h($mt['error']) ?></p><?php endif; ?>
    <form method="post" class="row"><?= csrf_field() ?><input type="hidden" name="do" value="mail_test">
      <input type="email" name="to" value="<?= h($S['order_email']) ?>" style="max-width:320px" aria-label="Send test to"><button class="btn g" type="submit">Send test</button></form>
  </div>

<?php elseif($v === 'password'): ?>
  <h1>Sign-in details</h1>
  <p class="sub">Change your username, your password, or both. A new password signs out every other device.</p>
  <div class="card" style="max-width:440px">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="do" value="password">
      <div class="fld"><label class="f" for="un">Username</label><input type="text" id="un" name="user" value="<?= h($AUTH['user'] ?? '') ?>" autocomplete="username" required minlength="3" maxlength="40" autocapitalize="none" spellcheck="false"></div>
      <div class="fld"><label class="f" for="new">New password <span class="muted">(empty keeps the current one)</span></label><input type="password" id="new" name="new" autocomplete="new-password" minlength="10"></div>
      <div class="fld"><label class="f" for="conf">Repeat new password</label><input type="password" id="conf" name="confirm" autocomplete="new-password" minlength="10"></div>
      <div class="fld"><label class="f" for="cur">Current password</label><input type="password" id="cur" name="current" autocomplete="current-password" required></div>
      <button class="btn" type="submit">Save</button>
    </form>
  </div>
<?php endif; ?>
</main>
<script>
/* character counters for Google titles and descriptions */
document.querySelectorAll('[data-count]').forEach(function(el){
  var c = el.closest('.fld').querySelector('.cnt'); if(!c) return;
  var max = +c.dataset.max, up = function(){ var n = el.value.length; c.textContent = n + ' / ' + max; c.classList.toggle('over', n > max); };
  el.addEventListener('input', up); up();
});
/* warn before leaving a form with unsaved changes */
(function(){
  var dirty = false;
  document.querySelectorAll('form').forEach(function(f){ f.addEventListener('input', function(){ dirty = true; }); f.addEventListener('submit', function(){ dirty = false; }); });
  window.addEventListener('beforeunload', function(e){ if(dirty){ e.preventDefault(); e.returnValue = ''; } });
})();
</script>
</body>
</html>
<?php
function orders_table($orders){ ?>
  <div class="scroll"><table class="t">
    <thead><tr><th>Order</th><th>Placed</th><th>Customer</th><th>Mobile</th><th>Payment</th><th class="r">Total</th><th>Status</th></tr></thead><tbody>
    <?php foreach($orders as $o): $st = $o['status'] ?? 'new'; ?>
      <tr><td><a href="<?= h(self_url('order', ['ref'=>$o['ref']])) ?>"><b><?= h($o['ref']) ?></b></a></td>
          <td class="small"><?= h($o['time']) ?></td>
          <td><?= h($o['name'] ?: '—') ?><?php if(($o['region'] ?? '') !== ''): ?><br><span class="muted small"><?= h($o['region']) ?></span><?php endif; ?></td>
          <td class="small"><?= h($o['phone'] ?: '—') ?></td>
          <td><?= h($o['payment_label']) ?><?php if(!empty($o['btc'])): ?><br><span class="muted small">₿ <?= h(btc_state_label(btc_state($o))) ?></span><?php endif; ?></td>
          <td class="r"><?= usd($o['total_usd'] ?? 0) ?></td>
          <td><span class="pill s-<?= h($st) ?>"><?= h(status_label(ORDER_STATUSES, $st)) ?></span></td></tr>
    <?php endforeach; ?>
    </tbody></table></div>
<?php }
