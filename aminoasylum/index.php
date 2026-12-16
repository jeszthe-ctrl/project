<?php
/* =============================================================
   Amino Asylum Online — storefront. PHP 7.4+, no database.

   Everything you see on the site — pages, journal posts, menu,
   products, prices, shipping, payment methods, labels and
   business details — is edited in admin.php and saved in data/.
   You should not need to edit this file. See README.md.
   ============================================================= */

define('FK_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require FK_ROOT.'/inc/store.php';
require FK_ROOT.'/inc/bitcoin.php';
require FK_ROOT.'/inc/Parsedown.php';

$STORE      = store_load();
$CONFIG     = $STORE['settings'];
$LABELS     = $STORE['labels'] ?? [];
$CATEGORIES = $STORE['categories'];
$PRODUCTS   = array_values(array_filter($STORE['products'], fn($p)=>empty($p['hidden']) && isset($CATEGORIES[$p['cat']])));
$PAYMENTS   = array_filter($STORE['payments'], fn($m)=>!empty($m['enabled']) && (!btc_method($m) || btc_ready()));
$COUNTRIES  = $STORE['countries'];
$STATES     = $STORE['us_states'] ?? [];
$PAGES      = array_values(array_filter($STORE['pages'], fn($p)=>empty($p['hidden'])));
$POSTS      = array_values(array_filter($STORE['posts'], fn($p)=>empty($p['hidden'])));
$MIN_ORDER  = (float)$CONFIG['min_order_usd'];
$BASE       = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/').'/';
$HTTPS      = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
$HOST       = preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? ''));
$LOCAL      = in_array($HOST, ['localhost', '127.0.0.1', '::1', ''], true);

/* ---------------- security: https, headers ---------------- */
if(($moved = rtrim(trim((string)($CONFIG['moved_to'] ?? '')), '/')) !== '' && preg_match('#^https?://[^/]+$#i', $moved)
   && strcasecmp((string)parse_url($moved, PHP_URL_HOST), $HOST) !== 0){
  header('Location: '.$moved.($_SERVER['REQUEST_URI'] ?? '/'), true, 301); exit;
}
if(!empty($CONFIG['force_https']) && !$HTTPS && !$LOCAL && PHP_SAPI !== 'cli'){
  header('Location: https://'.$HOST.($_SERVER['REQUEST_URI'] ?? '/'), true, 301); exit;
}
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'");
header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
if($HTTPS) header('Strict-Transport-Security: max-age=31536000');
if(!ini_get('zlib.output_compression') && extension_loaded('zlib')) ob_start('ob_gzhandler');
start_session();

/* ---------------- text ----------------
   Every button, form label and message goes through t('key', 'built-in text'), so Admin → Text & labels
   can reword it. The admin finds the list by reading this file. */
function t($key, $text){ global $LABELS; $v = $LABELS[$key] ?? ''; return is_string($v) && trim($v) !== '' ? $v : $text; }
function th($key, $text){ return h(t($key, $text)); }
function fill_vars($s, $vars){ return strtr((string)$s, $vars); }

function money($usd){ return '$'.number_format((float)$usd, 2); }
function flash($msg){ $_SESSION['flash'][] = $msg; }
function clip($s, $n=200){ $s = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', (string)$s)); return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n); }

/* ---------------- addresses ----------------
   With clean addresses (Admin → Settings): /peptides, /blog/<post>, /products/<id>, /cart …
   otherwise index.php?r=peptides. */
function url($r='', $q=[]){
  global $BASE, $CONFIG;
  $r = trim((string)$r, '/');
  if(!empty($CONFIG['pretty_urls'])) $u = $BASE.implode('/', array_map('rawurlencode', $r === '' ? [] : explode('/', $r)));
  else { $u = $BASE.($r === '' && !$q ? '' : 'index.php'); if($r !== '') $q = ['r'=>$r] + $q; }
  return $u.($q ? '?'.http_build_query($q) : '');
}
function abs_url($r='', $q=[]){
  global $BASE, $CONFIG;
  return rtrim($CONFIG['domain'], '/').'/'.ltrim(substr(url($r, $q), strlen($BASE)), '/');
}
function go_to($r='', $q=[]){ header('Location: '.url($r, $q)); exit; }
/* a link target from the admin: a page address, blog/…, products/…, shop, #anchor or a full address */
function href($target){
  $target = trim((string)$target);
  if(preg_match('#^(https?:|mailto:|tel:|\#)#i', $target)) return $target;
  $frag = ''; if(($p = strpos($target, '#')) !== false){ $frag = substr($target, $p); $target = substr($target, 0, $p); }
  return url($target).$frag;
}
function asset($rel){ global $BASE; return $BASE.$rel.'?v='.(@filemtime(FK_ROOT.'/'.$rel) ?: 1); }

/* ---------------- products & cart ---------------- */
function product($id){ global $PRODUCTS; foreach($PRODUCTS as $p){ if($p['id'] === $id) return $p; } return null; }
function unit_price($p, $qty){ $price = $p['ladder'][0][1]; foreach($p['ladder'] as $t){ if($qty >= $t[0]) $price = $t[1]; } return (float)$price; }
function can_order($p){ return ($p['status'] ?? 'in') !== 'soldout'; }
function fit_qty($p, $qty){
  if(!can_order($p)) return 0;
  $moq = max(1, (int)($p['moq'] ?? 1)); $step = max(1, (int)($p['step'] ?? 1));
  return min(9999, max($moq, (int)round($qty / $step) * $step));
}
function cart(){ return is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : []; }
function cart_units(){ return array_sum(cart()); }
function cart_lines(){
  $lines = [];
  foreach(cart() as $id=>$qty){
    $p = product((string)$id); if(!$p) continue;
    $u = unit_price($p, $qty);
    $lines[] = ['p'=>$p, 'qty'=>$qty, 'unit'=>$u, 'total'=>round($u * $qty, 2), 'saved'=>round(((float)$p['ladder'][0][1] - $u) * $qty, 2)];
  }
  return $lines;
}
function cart_total(){ return round(array_sum(array_column(cart_lines(), 'total')), 2); }
function cart_saved(){ return round(array_sum(array_column(cart_lines(), 'saved')), 2); }
function cart_weight(){ $kg = 0; foreach(cart_lines() as $l) $kg += (float)($l['p']['weight'] ?? 0) * $l['qty']; return $kg; }
function cat_products($key){ global $PRODUCTS; return array_values(array_filter($PRODUCTS, fn($p)=>$p['cat'] === $key)); }
function payment_ok($key, $country){
  global $PAYMENTS;
  if(!isset($PAYMENTS[$key])) return false;
  $c = $PAYMENTS[$key]['countries'];
  return $c === '*' || in_array($country, (array)$c, true);
}
function pay_discount($key){ global $PAYMENTS; return max(0, min(90, (float)($PAYMENTS[$key]['discount'] ?? 0))); }
/* the whole order in USD: goods, payment discount (on goods), shipping, total */
function order_totals($country, $method, $pay){
  global $STORE;
  $goods = cart_total();
  $disc  = round($goods * pay_discount($pay) / 100, 2);
  $ship  = shipping_usd($STORE, $country, cart_weight(), $method, $goods);
  return ['goods'=>$goods, 'discount'=>$disc, 'ship'=>$ship, 'total'=>round($goods - $disc + $ship, 2)];
}

/* ---------------- pages ---------------- */
function page_by_slug($slug){ global $PAGES; foreach($PAGES as $p){ if($p['slug'] === $slug) return $p; } return null; }
function post_by_slug($slug){ global $POSTS; foreach($POSTS as $p){ if($p['slug'] === $slug) return $p; } return null; }
function page_cat($pg){ global $CATEGORIES; return ($pg['cat'] ?? '') !== '' && isset($CATEGORIES[$pg['cat']]) ? $pg['cat'] : ''; }
function cat_page($key){ global $CATEGORIES; return page_by_slug($CATEGORIES[$key]['page'] ?? '') ; }

/* ---------------- Markdown → HTML ---------------- */
function md(){ static $pd; if(!$pd){ $pd = new Parsedown(); $pd->setBreaksEnabled(false); } return $pd; }
function md_inline($s){ return rewrite_links(md()->line((string)$s)); }
function math_html($src){
  $s = trim(trim(trim($src), '$'));
  $s = preg_replace('/\\\\text\{([^}]*)\}/', '$1', $s);
  $s = str_replace('\\times', '×', $s);
  $s = preg_replace_callback('/\\\\frac\{([^{}]*)\}\{([^{}]*)\}/', fn($m)=>'<span class="frac"><span>'.$m[1].'</span><span>'.$m[2].'</span></span>', $s);
  return '<div class="formula" role="math">'.$s.'</div>';
}
/* links written as full addresses on this site (or /path) become links that work on this host */
function rewrite_links($html){
  global $CONFIG;
  $hosts = array_unique(array_filter([preg_quote(rtrim($CONFIG['domain'], '/'), '#'), preg_quote('https://aminoasylum.online', '#')]));
  return preg_replace_callback('#href="(?:'.implode('|', $hosts).')?(/[^"\#]*)?(\#[^"]*)?"#', function($m){
    if(($m[1] ?? '') === '' && ($m[2] ?? '') !== '' && strpos($m[0], 'http') === false) return $m[0];   /* plain #anchor */
    return 'href="'.h(url(trim(urldecode($m[1] ?? ''), '/'))).h($m[2] ?? '').'"';
  }, $html);
}
function slug_id($s){ $s = strtolower(html_entity_decode(strip_tags($s), ENT_QUOTES, 'UTF-8')); $s = trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-'); return trim(substr($s, 0, 64), '-') ?: 'section'; }
function md_html($src){
  $f = [];
  $src = str_replace("\r", '', (string)$src);
  $src = preg_replace_callback('/\$\$(.*?)\$\$/s', function($m) use(&$f){ $f[] = math_html($m[1]); return "\n\nMATHBLOCK".(count($f) - 1)."\n\n"; }, $src);
  $src = preg_replace('/^((?![ \t]*(?:[*+-]|\d+\.)[ \t])[^\n|#>][^\n]*)\n(?=[ \t]*(?:[*+-]|\d+\.)[ \t])/m', "$1\n\n", $src);
  $src = preg_replace('/^ {2,3}(?=(?:[*+-]|\d+\.) )/m', '    ', $src);
  $out = md()->text($src);
  foreach($f as $n=>$html) $out = str_replace('<p>MATHBLOCK'.$n.'</p>', $html, $out);
  preg_match_all('/<h([1-6])/', $out, $lv);
  if($lv[1] && ($shift = min(array_map('intval', $lv[1])) - 2) !== 0)
    $out = preg_replace_callback('#<(/?)h([1-6])#', fn($m)=>'<'.$m[1].'h'.max(2, min(6, (int)$m[2] - $shift)), $out);
  $out = preg_replace('#<hr\s*/?>#', '', $out);
  $out = str_replace(['<table>', '</table>'], ['<div class="table-wrap" tabindex="0"><table>', '</table></div>'], $out);
  $out = preg_replace_callback('#<p><strong>(\d+\.\s.*?)</strong>\s*\n(.*?)</p>#s', fn($m)=>'<details class="faq"><summary><span>'.preg_replace('/^\d+\.\s*/', '', $m[1]).'</span><i aria-hidden="true"></i></summary><div class="faq-a"><p>'.$m[2].'</p></div></details>', $out);
  $out = rewrite_links($out);
  $seen = [];
  return preg_replace_callback('#<h([23])>(.*?)</h\1>#s', function($m) use(&$seen){
    $base = slug_id($m[2]); $s = $base; $n = 2;
    while(isset($seen[$s])) $s = $base.'-'.$n++;
    $seen[$s] = 1;
    return '<h'.$m[1].' id="'.$s.'">'.$m[2].'</h'.$m[1].'>';
  }, $out);
}
function toc_html($html){
  preg_match_all('#<h([23]) id="([^"]+)">(.*?)</h\1>#s', $html, $m, PREG_SET_ORDER);
  $h2 = array_filter($m, fn($x)=>$x[1] === '2');
  $use = count($h2) < 3 ? $m : $h2;
  if(count($use) < 2) return '';
  $li = '';
  foreach($use as $x) $li .= '<li><a href="#'.$x[2].'">'.h(trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($x[3]), ENT_QUOTES, 'UTF-8')))).'</a></li>';
  return '<nav class="toc" aria-label="'.th('toc_title', 'On this page').'" data-lenis-prevent><h2>'.th('toc_title', 'On this page').'</h2><ol>'.$li.'</ol></nav>';
}
function plain($html){ return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES, 'UTF-8'))); }
function excerpt($md){ $html = md_html($md); return preg_match('#<p>(.*?)</p>#s', $html, $m) ? plain($m[1]) : ''; }
function read_mins($md){ return max(1, (int)ceil(str_word_count(plain(md_html($md))) / 225)); }
function date_fmt($d){ $t = strtotime((string)$d); return $t ? date('F j, Y', $t) : (string)$d; }

/* ---------------- housekeeping: unpaid orders cancel, shipped orders' details are erased (at most twice an hour) ---------------- */
function housekeeping(){
  global $CONFIG;
  $m = data_read('maint') ?: [];
  if(($m['t'] ?? 0) > time() - 1800) return;
  data_write('maint', ['t'=>time()]);
  $hold = (int)($CONFIG['hold_hours'] ?? 0); $purge = (int)($CONFIG['purge_days'] ?? 0);
  foreach(orders_all() as $o){
    $changed = false; $st = $o['status'] ?? 'new';
    $age = time() - (strtotime($o['time_iso'] ?? '') ?: time());
    $btc_paid = !empty($o['btc']) && in_array(btc_state($o), ['seen', 'confirmed', 'short'], true);
    if($hold > 0 && in_array($st, ['new', 'invoiced'], true) && !$btc_paid && $age > $hold * 3600){
      $o['status'] = 'cancelled'; $o['auto_cancelled'] = time(); $changed = true;
    }
    if($st === 'shipped' && empty($o['shipped_at'])){ $o['shipped_at'] = time(); $changed = true; }
    if($purge > 0 && $st === 'shipped' && empty($o['purged']) && ($o['shipped_at'] ?? time()) < time() - $purge * 86400){
      foreach(['name','company','email','phone','address1','address2','city','postcode','notes','ip'] as $k) $o[$k] = '';
      $o['purged'] = time(); $changed = true;
    }
    if($changed) order_save($o);
  }
}
housekeeping();

/* ---------------- order emails ---------------- */
function pay_instructions($o){
  global $STORE;
  $m = $STORE['payments'][$o['payment']] ?? [];
  $txt = trim((string)($m['instructions'] ?? ''));
  return $txt === '' ? '' : fill_vars($txt, ['{total}'=>$o['total'], '{ref}'=>$o['ref'], '{name}'=>$o['name']]);
}
function order_link($o){ return abs_url('order/'.$o['ref'], ['k'=>order_key($o['ref'])]); }
function send_order_mail($o){
  global $CONFIG;
  $ins = pay_instructions($o);
  $items = '';
  foreach($o['lines'] as $l) $items .= sprintf("  %-44s %4d x %10s = %10s\n", $l['name'].($l['sku'] !== '' ? ' ('.$l['sku'].')' : ''), $l['qty'], $l['unit'], $l['total']);
  $sums  = "\n  Subtotal: {$o['goods']}\n";
  if((float)$o['discount_usd'] > 0) $sums .= "  Discount: -{$o['discount']} ({$o['discount_pct']}% {$o['payment_label']})\n";
  $sums .= "  Shipping: ".((float)$o['shipping_usd'] > 0 ? $o['shipping'] : 'FREE')." ({$o['ship_label']})\n";
  $sums .= "  TOTAL:    {$o['total']}\n";

  $b  = "NEW ORDER  {$o['ref']}\n".str_repeat('=', 50)."\n\n";
  $b .= "PAYMENT METHOD: {$o['payment_label']}\n";
  $b .= !empty($o['btc']) ? "-> Paid by Bitcoin on the site. You'll get a receipt email when the payment is seen on the blockchain.\n\n"
                          : ($ins !== '' ? "-> The customer was shown your payment instructions for this method.\n\n" : "-> Send payment details to this customer (email and text).\n\n");
  $b .= "CONTACT\n  Name:  {$o['name']}\n  Email: {$o['email']}\n  Phone: {$o['phone']}\n\n";
  $b .= "SHIP TO\n  {$o['address1']}\n".($o['address2'] ? "  {$o['address2']}\n" : '')."  {$o['city']}, {$o['region']} {$o['postcode']}\n  {$o['country_name']}\n\n";
  $b .= "ITEMS\n$items$sums\n";
  if($o['notes']) $b .= "NOTES\n  {$o['notes']}\n\n";
  $b .= "Submitted: {$o['time']}\nOrder page: ".order_link($o)."\n";
  $shop = shop_mail($CONFIG['order_email'], "New order {$o['ref']} — {$o['payment_label']} — {$o['total']}", $b, $o['email']);

  $c  = "Thank you — we have your order.\n\nOrder reference: {$o['ref']}\n\nITEMS\n$items$sums\n";
  if(!empty($o['btc'])) $c .= "PAY WITH BITCOIN\nYour order page shows the exact BTC amount and a QR code:\n".btc_pay_link($o)."\n\n";
  elseif($ins !== '') $c .= "HOW TO PAY ({$o['payment_label']})\n$ins\n\nQuote {$o['ref']} with your payment.\n\n";
  else $c .= "HOW TO PAY\nWe will send the payment details for {$o['payment_label']} to your email and phone within {$CONFIG['reply_hours']} hours.\nQuote {$o['ref']} with your payment.\n\n";
  if((int)$CONFIG['hold_hours'] > 0 && empty($o['btc'])) $c .= "Your order is reserved for {$CONFIG['hold_hours']} hours awaiting payment.\n";
  $c .= "Your private order page (status and payment details):\n".order_link($o)."\n\n";
  $c .= "Shipping to: {$o['city']}, {$o['region']} {$o['postcode']}\n\n";
  $c .= "Questions: {$CONFIG['email']}\n".trim($CONFIG['legal_name'].($CONFIG['address'] !== '' ? ' — '.$CONFIG['address'] : ''))."\n";
  $cus = shop_mail($o['email'], "Order {$o['ref']} received — {$CONFIG['brand']}", $c, $CONFIG['email']);
  return ['shop'=>$shop, 'customer'=>$cus];
}

/* ---------------- actions (POST) ---------------- */
foreach(cart() as $id=>$qty){          /* drop lines for products since removed or sold out; re-snap quantities */
  $p = product((string)$id); $fit = $p ? fit_qty($p, $qty) : 0;
  if($fit === $qty) continue;
  if($fit) $_SESSION['cart'][$id] = $fit;
  else { unset($_SESSION['cart'][$id]); flash(($p ? $p['name'] : t('msg_a_product', 'A product')).' '.t('msg_removed', 'is no longer available and was removed from your cart.')); }
}
if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
function csrf_input(){ return '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }

$errors = []; $form = null;
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
  if(!hash_equals($_SESSION['csrf'], is_string($_POST['csrf'] ?? null) ? $_POST['csrf'] : '')){
    flash(t('msg_expired', 'Your session expired. Please try again.'));
    header('Location: '.($_SERVER['REQUEST_URI'] ?? url())); exit;
  }

  if($action === 'add'){
    $p = product(is_string($_POST['id'] ?? null) ? $_POST['id'] : '');
    if($p){
      $qty = fit_qty($p, (int)($_POST['qty'] ?? 0) ?: (int)($p['moq'] ?? 1));
      if($qty){ $_SESSION['cart'][$p['id']] = min(9999, (cart()[$p['id']] ?? 0) + $qty); $_SESSION['cart'][$p['id']] = fit_qty($p, $_SESSION['cart'][$p['id']]); flash($p['name'].' '.t('msg_added', 'was added to your cart.')); }
      else flash($p['name'].' '.t('msg_soldout', 'is sold out.'));
    }
    go_to('cart');
  }
  if($action === 'update'){
    foreach((array)($_POST['qty'] ?? []) as $id=>$q){
      $p = product((string)$id); if(!$p) continue;
      if((int)$q <= 0 || !can_order($p)) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id] = fit_qty($p, (int)$q);
    }
    if(isset($_POST['remove']) && is_string($_POST['remove'])) unset($_SESSION['cart'][$_POST['remove']]);
    go_to('cart');
  }

  if($action === 'order'){
    $f = [];
    foreach(['name'=>120,'email'=>160,'phone'=>40,'country'=>2,'address1'=>160,'address2'=>160,'city'=>100,'region'=>100,'postcode'=>20,'notes'=>1000,'payment'=>40,'ship_method'=>20] as $k=>$n)
      $f[$k] = clip(is_string($_POST[$k] ?? null) ? $_POST[$k] : '', $n);
    if(count($COUNTRIES) === 1) $f['country'] = (string)array_key_first($COUNTRIES);
    $digits = preg_replace('/\D/', '', $f['phone']);
    $bot = ($_POST['website'] ?? '') !== '' || time() - (int)($_SESSION['co_time'] ?? time()) < 3;
    if($bot)                                            $errors[] = t('err_bot', 'We could not submit your order. Please check the form and place it again.');
    if(!cart_lines())                                   $errors[] = t('err_empty', 'Your cart is empty.');
    if($f['name'] === '')                               $errors[] = t('err_name', 'Enter the full name the order ships to.');
    if(!filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $errors[] = t('err_email', 'Enter a valid email address.');
    if($f['phone'] === '')                              $errors[] = t('err_phone', 'Enter your mobile number — it is required for payment instructions and tracking updates.');
    elseif(strlen($digits) < 10 || strlen($digits) > 15) $errors[] = t('err_phone_bad', 'Enter a valid mobile number with area code (10 digits for U.S. numbers).');
    if(!isset($COUNTRIES[$f['country']]))               $errors[] = t('err_country', 'Select your country.');
    if($f['address1'] === '')                           $errors[] = t('err_address', 'Enter a street address.');
    if($f['city'] === '')                               $errors[] = t('err_city', 'Enter a city.');
    if($f['country'] === 'US'){
      if(!isset($STATES[$f['region']]))                 $errors[] = t('err_state', 'Select your state.');
      if(!preg_match('/^\d{5}(-\d{4})?$/', $f['postcode'])) $errors[] = t('err_zip', 'Enter a valid 5-digit ZIP code.');
    } elseif($f['postcode'] === '')                     $errors[] = t('err_postcode', 'Enter a postal code.');
    if(!isset($PAYMENTS[$f['payment']]))                $errors[] = t('err_payment', 'Choose how you want to pay.');
    elseif(isset($COUNTRIES[$f['country']]) && !payment_ok($f['payment'], $f['country'])) $errors[] = t('err_payment_country', 'That payment method is not available for your country. Choose another one.');
    if(!empty($CONFIG['age_check']) && empty($_POST['age']))  $errors[] = t('err_age', 'Please confirm you are 21 or older and buying for research use only.');
    if(empty($_POST['agree']))                          $errors[] = t('err_terms', 'Please accept the Terms of Service and the Shipping & Returns policy.');
    $method = in_array($f['ship_method'], SHIP_METHODS, true) ? $f['ship_method'] : 'standard';
    $f['ship_method'] = $method;
    if(cart_lines() && cart_total() < $MIN_ORDER)
      $errors[] = fill_vars(t('err_min', 'The minimum order is {min} before shipping. Add {more} more to place this order.'), ['{min}'=>money($MIN_ORDER), '{more}'=>money($MIN_ORDER - cart_total())]);
    if(!$errors && !rate_ok('order', 6, 3600)) $errors[] = t('err_rate', 'Too many orders from your connection in the last hour. Please email us to complete this order.');

    if(!$errors){
      $SHIPM = ship_methods($STORE);
      $tot = order_totals($f['country'], $method, $f['payment']);
      $lines = [];
      foreach(cart_lines() as $l)
        $lines[] = ['id'=>$l['p']['id'], 'name'=>$l['p']['name'], 'sku'=>(string)($l['p']['sku'] ?? ''), 'qty'=>$l['qty'],
                    'unit_usd'=>$l['unit'], 'total_usd'=>$l['total'], 'unit'=>money($l['unit']), 'total'=>money($l['total'])];
      $o = $f + [
        'ref'=>new_order_ref(), 'status'=>'new', 'company'=>'',
        'country_name'=>$COUNTRIES[$f['country']], 'payment_label'=>$PAYMENTS[$f['payment']]['label'],
        'ship_zone'=>ship_zone($STORE, $f['country'])['name'], 'ship_label'=>$SHIPM[$method]['label'].' ('.$SHIPM[$method]['days'].')',
        'lines'=>$lines, 'goods_usd'=>$tot['goods'], 'discount_usd'=>$tot['discount'], 'discount_pct'=>pay_discount($f['payment']),
        'shipping_usd'=>$tot['ship'], 'total_usd'=>$tot['total'],
        'goods'=>money($tot['goods']), 'discount'=>money($tot['discount']), 'shipping'=>money($tot['ship']), 'total'=>money($tot['total']),
        'currency'=>'USD', 'time'=>gmdate('Y-m-d H:i').' UTC', 'time_iso'=>gmdate('c'), 'ip'=>$_SERVER['REMOTE_ADDR'] ?? '',
        'free_shipping'=>free_shipping($STORE, $tot['goods']), 'age_confirmed'=>!empty($_POST['age']),
      ];
      if(btc_method($PAYMENTS[$f['payment']])){ $o['btc'] = ['address'=>btc_settings()['address'], 'quotes'=>[]]; btc_quote($o); }
      if(!order_save($o)) error_log("shop: could not save order {$o['ref']}");
      $sent = send_order_mail($o);
      $o['mail_shop'] = $sent['shop']; $o['mail_customer'] = $sent['customer'];
      order_save($o);
      $_SESSION['cart'] = []; $_SESSION['last_order'] = $o['ref'];
      unset($_SESSION['co_time']);
      session_regenerate_id(true);
      if(!empty($o['btc'])) go_to('pay', ['ref'=>$o['ref'], 'k'=>order_key($o['ref'])]);
      go_to('order/'.$o['ref'], ['k'=>order_key($o['ref'])]);
    }
    $form = $f;
  }

  /* Bitcoin: the customer pastes the transaction ID of their payment */
  if($action === 'btc_txid'){
    $ref = is_string($_POST['ref'] ?? null) ? $_POST['ref'] : ''; $k = is_string($_POST['k'] ?? null) ? $_POST['k'] : '';
    $o = order_key_ok($ref, $k) ? order_load($ref) : null;
    $txid = strtolower(trim(is_string($_POST['txid'] ?? null) ? $_POST['txid'] : ''));
    if(preg_match('#/tx/([0-9a-f]{64})#i', $txid, $m)) $txid = strtolower($m[1]);
    if(!$o || empty($o['btc'])) go_to();
    if(!empty($o['btc']['txid'])) flash(t('btc_have', 'We already have your payment for this order — thank you.'));
    elseif(($o['btc']['tries'] ?? 0) >= 8) flash(t('btc_tries', 'Too many attempts. Please email us with your order reference and transaction ID.'));
    elseif(!preg_match('/^[0-9a-f]{64}$/', $txid)) flash(t('btc_bad', 'That doesn’t look like a transaction ID. It’s 64 letters and numbers, shown in your wallet’s payment details.'));
    else {
      $o['btc']['tries'] = ($o['btc']['tries'] ?? 0) + 1;
      $r = isset(btc_claims()[$txid]) ? false : btc_lookup_tx($txid, $o['btc']['address']);
      if($r === false) flash(t('btc_used', 'That transaction has already been matched to an order.'));
      elseif($r === null){ $o['btc']['reported'] = $txid; flash(t('btc_noted', 'Thanks — we’ve noted your transaction and will confirm it as soon as the Bitcoin network check comes back.')); }
      elseif(!$r['exists']) flash(t('btc_notyet', 'We can’t find that transaction on the Bitcoin network yet. If you’ve only just sent it, wait a minute and try again.'));
      elseif(!$r['found']) flash(t('btc_wrong', 'That transaction doesn’t send Bitcoin to our address. Check you copied the transaction for this payment.'));
      else {
        $before = btc_state($o); btc_attach($o, $r['found'], $r['tip']); $after = btc_state($o);
        if($after === 'seen') btc_mail($o, 'received');
        elseif($after !== $before){ if($after === 'confirmed' && in_array($o['status'], ['new','invoiced'], true)) $o['status'] = 'paid'; btc_mail($o, $after); }
        flash(t('btc_found', 'Payment found — thank you. Your receipt is on its way by email.'));
      }
      order_save($o);
    }
    go_to('pay', ['ref'=>$ref, 'k'=>$k]);
  }
}

/* ---------------- route ---------------- */
if(isset($_GET['r']) && is_string($_GET['r'])) $R = trim($_GET['r'], '/');
else {
  $path = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
  if(strpos($path, $BASE) === 0) $path = substr($path, strlen($BASE));
  $R = trim(preg_replace('#^index\.php#', '', $path), '/');
  $FROM_PATH = $R !== '';
}
$gs = fn($k)=>is_string($_GET[$k] ?? null) ? trim($_GET[$k]) : '';
$view = 'notfound'; $pg = $post = $prod = $order = $pay = null;
$parts = explode('/', $R);
if($R === '')                                              { $view = 'home'; $pg = page_by_slug(''); }
elseif($R === 'blog')                                      $view = 'blog';
elseif($parts[0] === 'blog' && count($parts) === 2)        { $post = post_by_slug($parts[1]); if($post) $view = 'post'; }
elseif($R === 'shop')                                      $view = 'shop';
elseif($parts[0] === 'products' && count($parts) === 2)    { $prod = product($parts[1]); if($prod) $view = 'product'; }
elseif(in_array($R, ['cart', 'checkout', 'pay', 'pay-status', 'sitemap.xml', 'robots.txt', 'rewrite-check'], true)) $view = $R;
elseif($parts[0] === 'order' && count($parts) === 2)       { $order = order_key_ok($parts[1], $gs('k')) ? order_load($parts[1]) : null; if($order) $view = 'order'; }
elseif(count($parts) === 1)                                { $pg = page_by_slug($R); if($pg) $view = 'page'; }
if($view === 'home' && !$pg) $view = 'notfound';
/* pages and posts renamed in the admin: the old address moves permanently to the new one */
if($view === 'notfound' && isset(($STORE['redirects'] ?? [])[$R]) && $_SERVER['REQUEST_METHOD'] === 'GET'){ header('Location: '.url($STORE['redirects'][$R]), true, 301); exit; }

/* clean addresses switch themselves on once /rewrite-check reaches this file through the host's rewrite rules */
if($view === 'rewrite-check'){
  header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if(!empty($FROM_PATH) && empty($CONFIG['pretty_urls']) && empty($CONFIG['pretty_auto'])){
    $STORE['settings']['pretty_urls'] = $STORE['settings']['pretty_auto'] = true;
    if(store_save($STORE)) $CONFIG['pretty_urls'] = true;
  }
  echo json_encode(['clean_urls'=>!empty($CONFIG['pretty_urls'])]); exit;
}
/* with clean addresses on, old index.php?r=… links move permanently */
if(!empty($CONFIG['pretty_urls']) && $_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['r']) && $view !== 'notfound' && $view !== 'pay-status'){
  $q = $_GET; unset($q['r']); header('Location: '.url($R, $q), true, 301); exit;
}

if($view === 'pay' || $view === 'pay-status'){
  $pay = order_key_ok($gs('ref'), $gs('k')) ? order_load($gs('ref')) : null;
  if(!$pay || empty($pay['btc'])){ $pay = null; if($view === 'pay') $view = 'notfound'; }
  elseif($view === 'pay'){ if(btc_quote($pay)) order_save($pay); }
  else { $ch = btc_quote($pay); if(btc_sync($pay)) $ch = true; if($ch) order_save($pay); }
}
if($view === 'pay-status'){
  header('Content-Type: application/json; charset=utf-8'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if(!$pay){ http_response_code(404); echo '{}'; exit; }
  echo json_encode(['state'=>btc_state($pay), 'quoted'=>(int)($pay['btc']['quoted'] ?? 0), 'status'=>$pay['status']]); exit;
}
if($view === 'order' && !empty($order['btc'])) go_to('pay', ['ref'=>$order['ref'], 'k'=>order_key($order['ref'])]);

/* ---------------- sitemap.xml and robots.txt ---------------- */
if($view === 'sitemap.xml'){
  $mod = gmdate('Y-m-d', @filemtime(data_file('store')) ?: time());
  $urls = [];
  foreach($PAGES as $p) $urls[] = [abs_url($p['slug']), $mod, []];
  if($POSTS) $urls[] = [abs_url('blog'), $mod, []];
  foreach($POSTS as $p) $urls[] = [abs_url('blog/'.$p['slug']), $p['modified'] ?: $p['date'], []];
  if($PRODUCTS) $urls[] = [abs_url('shop'), $mod, []];
  foreach($PRODUCTS as $p) $urls[] = [abs_url('products/'.$p['id']), $mod, array_map(fn($f)=>rtrim($CONFIG['domain'], '/').'/'.$f, photos($p['id']))];
  $x = fn($v)=>htmlspecialchars($v, ENT_XML1|ENT_QUOTES, 'UTF-8');
  header('Content-Type: application/xml; charset=utf-8');
  echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">'."\n";
  foreach($urls as [$loc, $lm, $imgs]){
    echo '  <url><loc>'.$x($loc).'</loc><lastmod>'.$x($lm).'</lastmod>';
    foreach($imgs as $img) echo '<image:image><image:loc>'.$x($img).'</image:loc></image:image>';
    echo "</url>\n";
  }
  echo "</urlset>\n"; exit;
}
if($view === 'robots.txt'){
  header('Content-Type: text/plain; charset=utf-8');
  echo "User-agent: *\nAllow: /\nDisallow: /admin.php\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order/\nDisallow: /pay\n\nSitemap: ".abs_url('sitemap.xml')."\n"; exit;
}
if($view === 'notfound') http_response_code(404);

/* ---------------- titles, descriptions, structured data ---------------- */
$brand = $CONFIG['brand'];
$robots = 'index,follow,max-image-preview:large,max-snippet:-1';
$ld = []; $og_type = 'website'; $canon = ''; $section = '';
$crumb = function(array $trail){
  return ['@context'=>'https://schema.org', '@type'=>'BreadcrumbList', 'itemListElement'=>array_map(
    fn($i, $c)=>['@type'=>'ListItem', 'position'=>$i + 1, 'name'=>$c[0], 'item'=>abs_url($c[1])], array_keys($trail), $trail)];
};
$page_ld = function($json){ $v = json_decode((string)$json, true); return is_array($v) ? (isset($v['@context']) || isset($v['@type']) ? [$v] : $v) : []; };
$has_type = fn($lds, $type)=>strpos(json_encode($lds), '"@type":"'.$type.'"') !== false;
/* which menu group a page belongs to (highlights it in the menu) */
$group_of = function($target){
  global $STORE;
  foreach($STORE['menu'] as $g){
    if(!empty($g['journal']) && ($target === 'blog' || strpos($target, 'blog/') === 0)) return slugify($g['label']);
    foreach($g['links'] ?? [] as $l) if(trim($l[1], '/') === $target) return slugify($g['label']);
  }
  return '';
};

switch($view){
  case 'home':
    $title = $pg['seo_title'] ?: $pg['h1']; $desc = $pg['seo_desc']; $canon = abs_url(''); $ld = $page_ld($pg['jsonld']); break;
  case 'page':
    $title = $pg['seo_title'] ?: $pg['h1'].' | '.$brand; $desc = $pg['seo_desc']; $canon = abs_url($pg['slug']);
    $trail = [['Home', ''], [$pg['nav'] ?: $pg['h1'], $pg['slug']]];
    $ld = $page_ld($pg['jsonld']); if(!$has_type($ld, 'BreadcrumbList')) $ld[] = $crumb($trail);
    $section = $group_of($pg['slug']); break;
  case 'post':
    $title = $post['seo_title'] ?: $post['h1']; $desc = $post['seo_desc']; $canon = abs_url('blog/'.$post['slug']); $og_type = 'article';
    $trail = [['Home', ''], [$STORE['journal']['title'] ?? 'Journal', 'blog'], [$post['short'] ?: $post['h1'], 'blog/'.$post['slug']]];
    $ld = $page_ld($post['jsonld']); if(!$has_type($ld, 'BreadcrumbList')) $ld[] = $crumb($trail);
    if(!$has_type($ld, 'BlogPosting') && !$has_type($ld, 'Article')) $ld[] = ['@context'=>'https://schema.org', '@type'=>'BlogPosting', 'headline'=>$post['h1'],
      'datePublished'=>$post['date'], 'dateModified'=>$post['modified'] ?: $post['date'], 'mainEntityOfPage'=>abs_url('blog/'.$post['slug']),
      'author'=>['@type'=>'Organization', 'name'=>$brand], 'publisher'=>['@type'=>'Organization', 'name'=>$brand]];
    $section = $group_of('blog'); break;
  case 'blog':
    $J = $STORE['journal'] ?? [];
    $title = ($J['seo_title'] ?? '') ?: ($J['title'] ?? 'Journal').' | '.$brand; $desc = $J['seo_desc'] ?? ''; $canon = abs_url('blog');
    $trail = [['Home', ''], [$J['title'] ?? 'Journal', 'blog']];
    $ld = [$crumb($trail), ['@context'=>'https://schema.org', '@type'=>'CollectionPage', 'name'=>$J['title'] ?? 'Journal', 'url'=>abs_url('blog'), 'description'=>$desc,
      'mainEntity'=>['@type'=>'ItemList', 'itemListElement'=>array_map(fn($i, $p)=>['@type'=>'ListItem', 'position'=>$i + 1, 'url'=>abs_url('blog/'.$p['slug']), 'name'=>$p['h1']], array_keys($POSTS), $POSTS)]]];
    $section = $group_of('blog'); break;
  case 'shop':
    $title = t('shop_seo_title', 'Shop Research Peptides, Amino Blends & Research Liquids').' | '.$brand;
    $desc = t('shop_seo_desc', 'Every research product at aminoasylum.online with batch COAs, bulk quantity breaks and fast U.S. shipping.');
    $canon = abs_url('shop'); if(!$PRODUCTS) $robots = 'noindex,follow';
    $ld = [$crumb([['Home', ''], [t('shop_title', 'Shop'), 'shop']])]; $section = 'shop'; break;
  case 'product':
    $cp = cat_page($prod['cat']);
    $title = ($prod['seo_title'] ?? '') ?: $prod['name'].' | '.$brand;
    $desc = ($prod['seo_desc'] ?? '') ?: clip(excerpt($prod['desc'] ?? '') ?: $prod['name'], 155);
    $canon = abs_url('products/'.$prod['id']); $og_type = 'product';
    $trail = [['Home', '']]; if($cp) $trail[] = [$cp['nav'] ?: $cp['h1'], $cp['slug']]; $trail[] = [$prod['name'], 'products/'.$prod['id']];
    $ph = photos($prod['id']); $avail = ['in'=>'InStock', 'new'=>'InStock', 'low'=>'LimitedAvailability', 'preorder'=>'PreOrder', 'soldout'=>'OutOfStock'][$prod['status'] ?? 'in'] ?? 'InStock';
    $offer = ['@type'=>'Offer', 'url'=>$canon, 'priceCurrency'=>'USD', 'price'=>number_format((float)$prod['ladder'][0][1], 2, '.', ''),
              'availability'=>'https://schema.org/'.$avail, 'itemCondition'=>'https://schema.org/NewCondition', 'seller'=>['@type'=>'Organization', 'name'=>$brand],
              'shippingDetails'=>['@type'=>'OfferShippingDetails', 'shippingDestination'=>['@type'=>'DefinedRegion', 'addressCountry'=>array_keys($COUNTRIES)[0] ?? 'US'],
                'shippingRate'=>['@type'=>'MonetaryAmount', 'value'=>shipping_usd($STORE, array_keys($COUNTRIES)[0] ?? 'US', (float)($prod['weight'] ?? 0), 'standard', unit_price($prod, (int)($prod['moq'] ?? 1))), 'currency'=>'USD']]];
    if(count($prod['ladder']) > 1) $offer = ['@type'=>'AggregateOffer', 'priceCurrency'=>'USD', 'lowPrice'=>number_format((float)min(array_column($prod['ladder'], 1)), 2, '.', ''),
      'highPrice'=>number_format((float)max(array_column($prod['ladder'], 1)), 2, '.', ''), 'offerCount'=>count($prod['ladder']), 'availability'=>'https://schema.org/'.$avail, 'offers'=>[$offer]];
    $ld = [$crumb($trail), array_filter(['@context'=>'https://schema.org', '@type'=>'Product', 'name'=>$prod['name'], 'sku'=>$prod['sku'] ?? '', 'description'=>excerpt($prod['desc'] ?? '') ?: $desc,
      'image'=>array_map(fn($f)=>rtrim($CONFIG['domain'], '/').'/'.$f, $ph), 'brand'=>['@type'=>'Brand', 'name'=>$brand], 'category'=>$CATEGORIES[$prod['cat']]['label'] ?? '', 'offers'=>$offer])];
    $section = $cp ? $group_of($cp['slug']) : ''; break;
  case 'cart':     $title = t('cart_title', 'Your cart').' | '.$brand; $desc = ''; $robots = 'noindex,follow'; break;
  case 'checkout': $title = t('checkout_title', 'Secure checkout').' | '.$brand; $desc = ''; $robots = 'noindex,nofollow'; break;
  case 'order':    $title = t('order_title', 'Order').' '.$order['ref'].' | '.$brand; $desc = ''; $robots = 'noindex,nofollow'; break;
  case 'pay':      $title = t('pay_title', 'Pay with Bitcoin').' | '.$brand; $desc = ''; $robots = 'noindex,nofollow'; break;
  default:         $title = t('nf_title', 'Page not found').' | '.$brand; $desc = t('nf_desc', 'The page you requested could not be found.'); $robots = 'noindex,follow';
}
if(in_array($view, ['cart', 'checkout', 'order', 'pay'], true)) header('Cache-Control: no-store');
$org_ld = ['@context'=>'https://schema.org', '@type'=>'Organization', '@id'=>rtrim($CONFIG['domain'], '/').'/#organization', 'name'=>$brand, 'url'=>rtrim($CONFIG['domain'], '/').'/',
           'logo'=>rtrim($CONFIG['domain'], '/').'/assets/apple-touch-icon.png', 'email'=>$CONFIG['email']];
if($view === 'home' && !$has_type($ld, 'Organization') && !$has_type($ld, 'OnlineStore')) $ld[] = $org_ld;

/* ---------------- view helpers ---------------- */
const ICONS = [
  'chev'=>'<path d="m6 9 6 6 6-6"/>', 'arrow'=>'<path d="M5 12h14M13 6l6 6-6 6"/>', 'menu'=>'<path d="M4 7h16M4 12h16M4 17h16"/>',
  'close'=>'<path d="M6 6l12 12M18 6 6 18"/>', 'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
  'shield'=>'<path d="M12 3 4 6v6c0 5 3.5 8 8 9 4.5-1 8-4 8-9V6z"/>', 'bag'=>'<path d="M6 7h12l1 13H5z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
  'lock'=>'<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/>', 'check'=>'<path d="m5 12 5 5 9-10"/>',
  'minus'=>'<path d="M5 12h14"/>', 'plus'=>'<path d="M12 5v14M5 12h14"/>',
];
function ico($n, $cls=''){ return '<svg class="ico '.$cls.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">'.ICONS[$n].'</svg>'; }
function stack3d($n=3, $cls='small'){
  $pl = ''; for($i = 0; $i < $n; $i++) $pl .= '<i class="plate p'.($i + 1).'" style="--i:'.$i.'">'.($i === $n - 1 ? '<b class="chip"></b>' : '').'</i>';
  return '<div class="stack '.$cls.'" aria-hidden="true"><div class="stack-tilt"><div class="stack-in">'.$pl.'</div></div></div>';
}
function brand_link(){ global $CONFIG; return '<a class="brand" href="'.h(url()).'"><span class="mark" aria-hidden="true">'.h($CONFIG['mark']).'</span><span class="name">'.h($CONFIG['name_main']).' <span>'.h($CONFIG['name_sub']).'</span></span></a>'; }
function cur_attr($target){ global $R; return trim($target, '/') === $R ? ' aria-current="page"' : ''; }
function group_links($g){
  global $POSTS;
  $out = [];
  if(!empty($g['journal'])) foreach($POSTS as $p) $out[] = [$p['short'] ?: $p['h1'], 'blog/'.$p['slug']];
  foreach($g['links'] ?? [] as $l) $out[] = $l;
  return $out;
}
function crumbs_html($trail){
  $li = '';
  foreach($trail as $i=>$c) $li .= $i === count($trail) - 1 ? '<li><span aria-current="page">'.h($c[0]).'</span></li>' : '<li><a href="'.h(url($c[1])).'">'.h($c[0]).'</a></li>';
  return '<nav class="crumbs" aria-label="Breadcrumb"><ol>'.$li.'</ol></nav>';
}
function page_head($trail, $h1, $meta=''){ ?>
  <section class="page-head has-3d"><div class="floor" aria-hidden="true"></div><div class="wrap head-grid"><div>
    <?= crumbs_html($trail) ?><h1 class="split"><?= h($h1) ?></h1><?= $meta ?></div><?= stack3d(3, 'small') ?></div></section>
<?php }
function article_html($body){ $toc = toc_html($body); ?>
  <div class="wrap article-grid<?= $toc ? '' : ' solo' ?>"><article class="prose" id="article"><?= $body ?></article><?php if($toc): ?><aside class="side"><?= $toc ?></aside><?php endif; ?></div>
<?php }
function post_row($p, $tag='h3'){ ?>
  <li class="post"><a class="tilt" href="<?= h(url('blog/'.$p['slug'])) ?>"><<?= $tag ?>><?= h($p['h1']) ?></<?= $tag ?>><p><?= h(excerpt($p['body'])) ?></p>
    <span class="post-meta"><time datetime="<?= h($p['date']) ?>"><?= h(date_fmt($p['date'])) ?></time> · <?= read_mins($p['body']) ?> <?= th('min_read', 'min read') ?></span></a></li>
<?php }
function status_badge($p){
  $s = $p['status'] ?? 'in';
  $txt = ['in'=>t('st_in', 'In stock'), 'new'=>t('st_new', 'New batch'), 'low'=>t('st_low', 'Low stock'), 'preorder'=>t('st_preorder', 'Preorder'), 'soldout'=>t('st_soldout', 'Sold out')][$s] ?? '';
  return '<span class="stock s-'.h($s).'">'.h($txt).'</span>';
}
function product_card($p){
  $ph = photos($p['id']); $from = min(array_column($p['ladder'], 1)); ?>
  <li class="pcard"><a class="tilt" href="<?= h(url('products/'.$p['id'])) ?>">
    <span class="pimg"><?php if($ph): echo img_tag($ph[0], $p['name']); else: ?><span class="pimg-3d"><?= stack3d(3, 'mini') ?></span><?php endif; ?></span>
    <span class="pbody"><?= status_badge($p) ?><b class="pname"><?= h($p['name']) ?></b>
      <span class="pprice"><?= count($p['ladder']) > 1 ? th('from', 'From').' ' : '' ?><?= money($from) ?></span></span></a></li>
<?php }
function product_grid($list, $heading='', $id='products'){ if(!$list) return; ?>
  <section class="shop-band" aria-labelledby="<?= h($id) ?>-h"><div class="wrap">
    <div class="sec-head"><h2 id="<?= h($id) ?>-h"><?= h($heading ?: t('products_heading', 'Products')) ?></h2><span class="count"><?= count($list) ?></span></div>
    <ul class="pgrid"><?php foreach($list as $p) product_card($p); ?></ul></div></section>
<?php }
function stepper($name, $value, $min, $step, $label){ ?>
  <span class="stepper"><button type="button" class="st-btn" data-step="-<?= (int)$step ?>" data-min="<?= (int)$min ?>" aria-label="<?= th('qty_less', 'Decrease quantity') ?>"><?= ico('minus') ?></button>
  <input type="number" name="<?= h($name) ?>" value="<?= (int)$value ?>" min="<?= (int)$min ?>" step="<?= (int)$step ?>" inputmode="numeric" aria-label="<?= h($label) ?>">
  <button type="button" class="st-btn" data-step="<?= (int)$step ?>" data-min="<?= (int)$min ?>" aria-label="<?= th('qty_more', 'Increase quantity') ?>"><?= ico('plus') ?></button></span>
<?php }
$flash = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
$shop_js = in_array($view, ['product', 'cart', 'checkout', 'pay', 'order'], true);
$cart_n = cart_units();
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($title) ?></title>
<?php if($desc !== ''): ?><meta name="description" content="<?= h($desc) ?>">
<?php endif; if($canon !== '' && strpos($robots, 'noindex') !== 0): ?><link rel="canonical" href="<?= h($canon) ?>">
<?php endif; ?><meta name="robots" content="<?= h($robots) ?>">
<meta name="theme-color" content="#FFFFFF">
<meta name="color-scheme" content="light">
<meta property="og:site_name" content="<?= h($brand) ?>">
<meta property="og:type" content="<?= h($og_type) ?>">
<meta property="og:title" content="<?= h($title) ?>">
<?php if($desc !== ''): ?><meta property="og:description" content="<?= h($desc) ?>">
<?php endif; if($canon !== ''): ?><meta property="og:url" content="<?= h($canon) ?>">
<?php endif; $og_img = ($view === 'product' && ($ph ?? [])) ? rtrim($CONFIG['domain'], '/').'/'.$ph[0] : rtrim($CONFIG['domain'], '/').'/assets/og.jpg'; ?>
<meta property="og:image" content="<?= h($og_img) ?>">
<meta property="og:locale" content="en_US">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= h($title) ?>">
<?php if($desc !== ''): ?><meta name="twitter:description" content="<?= h($desc) ?>">
<?php endif; ?><meta name="twitter:image" content="<?= h($og_img) ?>">
<?php if($view === 'home'): foreach(['google_verify'=>'google-site-verification', 'bing_verify'=>'msvalidate.01'] as $k=>$nm) if(($CONFIG[$k] ?? '') !== ''): ?><meta name="<?= $nm ?>" content="<?= h($CONFIG[$k]) ?>">
<?php endif; endif; ?>
<link rel="icon" href="<?= h(asset('assets/favicon.svg')) ?>" type="image/svg+xml">
<link rel="apple-touch-icon" href="<?= h(asset('assets/apple-touch-icon.png')) ?>">
<link rel="preload" href="<?= h($BASE) ?>assets/fonts/PlusJakartaSans.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= h(asset('assets/css/site.css')) ?>">
<script>document.documentElement.className+=' js'</script>
<?php foreach($ld as $x): ?><script type="application/ld+json"><?= str_replace('</', '<\/', json_encode($x, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)) ?></script>
<?php endforeach; ?>
<script defer src="<?= h(asset('assets/js/vendor/gsap.min.js')) ?>"></script>
<script defer src="<?= h(asset('assets/js/vendor/ScrollTrigger.min.js')) ?>"></script>
<script defer src="<?= h(asset('assets/js/vendor/SplitText.min.js')) ?>"></script>
<script defer src="<?= h(asset('assets/js/vendor/CustomEase.min.js')) ?>"></script>
<script defer src="<?= h(asset('assets/js/vendor/lenis.min.js')) ?>"></script>
<script defer src="<?= h(asset('assets/js/site.js')) ?>"></script>
<?php if($shop_js): ?><script defer src="<?= h(asset('assets/js/shop.js')) ?>"></script>
<?php endif; if($view === 'pay'): ?><script defer src="<?= h(asset('assets/qrcode.min.js')) ?>"></script>
<?php endif; echo trim((string)($CONFIG['head_code'] ?? '')) !== '' ? $CONFIG['head_code']."\n" : ''; ?>
</head>
<body>
<a class="skip" href="#main"><?= th('skip', 'Skip to content') ?></a>
<div class="topbar"><div class="wrap"><span><?= ico('shield') ?><?= h($CONFIG['topbar']) ?></span><a href="mailto:<?= h($CONFIG['email']) ?>"><?= ico('mail') ?><?= h($CONFIG['email']) ?></a></div></div>
<header class="site-head"><div class="wrap head-row"><?= brand_link() ?>
  <nav class="nav" aria-label="Main"><ul class="nav-list">
  <?php foreach($STORE['menu'] as $g): $key = slugify($g['label']);
    if(isset($g['link'])): ?>
    <li class="nav-item"><a class="nav-link" href="<?= h(href($g['link'])) ?>"<?= cur_attr($g['link']) ?>><?= h($g['label']) ?></a></li>
    <?php else: ?>
    <li class="nav-item<?= $section === $key ? ' is-current' : '' ?>"><button class="nav-trigger" type="button" aria-expanded="false" aria-controls="dd-<?= h($key) ?>"><?= h($g['label']) ?><?= ico('chev') ?></button>
      <div class="dd<?= !empty($g['journal']) ? ' wide' : '' ?>" id="dd-<?= h($key) ?>"><ul><?php foreach(group_links($g) as $l): ?><li><a href="<?= h(href($l[1])) ?>"<?= cur_attr($l[1]) ?>><?= h($l[0]) ?></a></li><?php endforeach; ?></ul></div></li>
  <?php endif; endforeach; ?>
  </ul></nav>
  <div class="head-cta">
    <a class="cart-link" href="<?= h(url('cart')) ?>" aria-label="<?= h(t('cart_title', 'Your cart').($cart_n ? ' ('.$cart_n.')' : '')) ?>"><?= ico('bag') ?><?php if($cart_n): ?><span class="cart-n"><?= (int)$cart_n ?></span><?php endif; ?></a>
    <a class="btn btn-red btn-sm" href="<?= h(href($CONFIG['cta_link'])) ?>"><?= h($CONFIG['cta_label']) ?></a>
    <button class="menu-btn" type="button" aria-expanded="false" aria-controls="drawer" aria-label="<?= th('menu_open', 'Open menu') ?>"><?= ico('menu') ?></button>
  </div>
</div></header>

<main id="main" tabindex="-1">
<?php if($flash): ?><div class="wrap flash-wrap" role="status"><?php foreach($flash as $m): ?><p class="flash"><?= h($m) ?></p><?php endforeach; ?></div><?php endif; ?>

<?php if($view === 'home'): $body = md_html($pg['body']); ?>
  <section class="hero"><div class="floor" aria-hidden="true"></div><div class="wrap hero-grid"><div class="hero-copy">
    <p class="eyebrow"><?= h($CONFIG['hero_eyebrow']) ?></p><h1 class="split"><?= h($pg['h1']) ?></h1>
    <p class="lede"><?= md_inline($pg['lede'] ?? '') ?></p>
    <div class="ctas"><a class="btn btn-red magnetic" href="<?= h(href($CONFIG['hero_cta1_link'])) ?>"><?= h($CONFIG['hero_cta1_label']) ?><?= ico('arrow') ?></a>
      <?php if(($CONFIG['hero_cta2_label'] ?? '') !== ''): ?><a class="btn btn-line" href="<?= h(href($CONFIG['hero_cta2_link'])) ?>"><?= h($CONFIG['hero_cta2_label']) ?></a><?php endif; ?></div></div>
    <?= stack3d(4, 'big') ?></div></section>
  <?php if($STORE['home_cards']): ?>
  <section class="band" aria-label="<?= th('departments', 'Departments') ?>"><div class="wrap"><ul class="dept">
    <?php foreach($STORE['home_cards'] as $c): ?><li><a class="card3d tilt" href="<?= h(href($c[2])) ?>"><span class="glare" aria-hidden="true"></span><b><?= h($c[0]) ?></b><span class="sub"><?= h($c[1]) ?></span><?= ico('arrow') ?></a></li><?php endforeach; ?>
  </ul></div></section>
  <?php endif; ?>
  <?php article_html($body); ?>
  <?php $n = (int)$CONFIG['home_journal_count']; if($POSTS && $n > 0): ?>
  <section class="journal-teaser" aria-labelledby="j-h"><div class="wrap"><div class="sec-head"><h2 id="j-h"><?= h($CONFIG['home_journal_title']) ?></h2>
    <a class="more" href="<?= h(url('blog')) ?>"><?= th('all_articles', 'All articles') ?><?= ico('arrow') ?></a></div>
    <ul class="posts"><?php foreach(array_slice($POSTS, 0, $n) as $p) post_row($p); ?></ul></div></section>
  <?php endif; ?>

<?php elseif($view === 'page'): $body = md_html($pg['body']); $ck = page_cat($pg); ?>
  <div class="progress" aria-hidden="true"><i></i></div>
  <?php page_head($trail, $pg['h1']); ?>
  <?php if($ck) product_grid(cat_products($ck), $CATEGORIES[$ck]['label']); ?>
  <?php article_html($body); ?>

<?php elseif($view === 'post'): $body = md_html($post['body']); ?>
  <div class="progress" aria-hidden="true"><i></i></div>
  <?php page_head($trail, $post['h1'], '<p class="meta"><time datetime="'.h($post['date']).'">'.h(date_fmt($post['date'])).'</time> · '.read_mins($post['body']).' '.th('min_read', 'min read').'</p>'); ?>
  <?php article_html($body);
  $i = array_search($post['slug'], array_column($POSTS, 'slug'), true); $rel = [];
  if(count($POSTS) > 1){ $rel[] = $POSTS[($i + 1) % count($POSTS)]; foreach($POSTS as $p) if(count($rel) < 3 && $p['slug'] !== $post['slug'] && !in_array($p, $rel, true)) $rel[] = $p; }
  if($rel): ?>
  <section class="journal-teaser" aria-labelledby="rel-h"><div class="wrap"><div class="sec-head"><h2 id="rel-h"><?= th('more_journal', 'More from the journal') ?></h2>
    <a class="more" href="<?= h(url('blog')) ?>"><?= th('all_articles', 'All articles') ?><?= ico('arrow') ?></a></div>
    <ul class="posts"><?php foreach($rel as $p) post_row($p); ?></ul></div></section>
  <?php endif; ?>

<?php elseif($view === 'blog'): ?>
  <?php page_head($trail, $STORE['journal']['title'] ?? 'Journal'); ?>
  <section class="journal-list"><div class="wrap"><ul class="posts"><?php foreach($POSTS as $p) post_row($p, 'h2'); ?></ul></div></section>

<?php elseif($view === 'shop'): ?>
  <?php page_head([['Home', ''], [t('shop_title', 'Shop'), 'shop']], t('shop_title', 'Shop')); ?>
  <?php if(!$PRODUCTS): ?><div class="wrap shop-empty"><p><?= th('shop_empty', 'No products are listed yet.') ?></p></div><?php endif; ?>
  <?php foreach($CATEGORIES as $k=>$c) product_grid(cat_products($k), $c['label'], 'cat-'.$k); ?>

<?php elseif($view === 'product'): $min = max(1, (int)($prod['moq'] ?? 1)); $step = max(1, (int)($prod['step'] ?? 1)); ?>
  <?php page_head($trail, $prod['name'], '<p class="meta">'.status_badge($prod).(($prod['sku'] ?? '') !== '' ? ' · '.th('sku', 'SKU').' '.h($prod['sku']) : '').'</p>'); ?>
  <section class="pdp"><div class="wrap pdp-grid">
    <div class="gallery">
      <?php if($ph): ?><div class="gal-main"><?= img_tag($ph[0], $prod['name'], '(max-width:860px) 100vw, 560px', true) ?></div>
        <?php if(count($ph) > 1): ?><div class="gal-thumbs"><?php foreach($ph as $i=>$f): ?><button type="button" class="gal-t" data-src="<?= h($f) ?>?v=<?= @filemtime(FK_ROOT.'/'.$f) ?>" aria-current="<?= $i ? 'false' : 'true' ?>" aria-label="<?= th('photo', 'Photo') ?> <?= $i + 1 ?>"><img src="<?= h(thumb($f, 160)) ?>" alt="" width="80" height="80" loading="lazy"></button><?php endforeach; ?></div><?php endif; ?>
      <?php else: ?><div class="gal-3d"><?= stack3d(4, 'big') ?></div><?php endif; ?>
    </div>
    <div class="buybox">
      <div class="price-now" data-ladder="<?= h(json_encode($prod['ladder'])) ?>"><span class="amt"><?= money(unit_price($prod, $min)) ?></span> <span class="per"><?= th('per_unit', 'per unit') ?></span></div>
      <?php if(count($prod['ladder']) > 1): ?>
      <div class="table-wrap ladder" tabindex="0"><table><caption><?= th('qty_breaks', 'Bulk quantity breaks') ?></caption><thead><tr><th scope="col"><?= th('qty', 'Quantity') ?></th><th scope="col"><?= th('unit_price', 'Unit price') ?></th></tr></thead><tbody>
        <?php foreach($prod['ladder'] as $i=>$t): $next = $prod['ladder'][$i + 1][0] ?? null; ?><tr><td><?= (int)$t[0] ?><?= $next ? '–'.((int)$next - 1) : '+' ?></td><td><?= money($t[1]) ?></td></tr><?php endforeach; ?>
      </tbody></table></div>
      <?php endif; ?>
      <?php if(can_order($prod)): ?>
      <form method="post" action="<?= h(url('cart')) ?>" class="addform"><?= csrf_input() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($prod['id']) ?>">
        <label class="lbl" for="qty"><?= th('qty', 'Quantity') ?><?= $step > 1 ? ' <span class="hint">('.h(fill_vars(t('sold_in', 'sold in multiples of {n}'), ['{n}'=>$step])).')</span>' : '' ?></label>
        <div class="add-row"><?php stepper('qty', $min, $min, $step, t('qty', 'Quantity')); ?>
          <button class="btn btn-red" type="submit"><?= ico('bag') ?><?= th('add_to_cart', 'Add to cart') ?></button></div>
      </form>
      <?php else: ?><p class="soldout-note"><?= th('soldout_note', 'This product is sold out.') ?></p><?php endif; ?>
      <ul class="assure">
        <li><?= ico('check') ?><?= h(fill_vars(t('assure_ship', 'Free U.S. shipping on orders over {free}'), ['{free}'=>money(free_ship_usd($STORE))])) ?></li>
        <li><?= ico('lock') ?><?= th('assure_secure', 'Secure checkout · no card details collected') ?></li>
      </ul>
      <div class="ruo"><?= md_inline($CONFIG['notice']) ?></div>
    </div>
  </div></section>
  <?php if(trim($prod['desc'] ?? '') !== ''): article_html(md_html($prod['desc'])); endif; ?>
  <?php $more = array_values(array_filter(cat_products($prod['cat']), fn($p)=>$p['id'] !== $prod['id'])); product_grid(array_slice($more, 0, 4), t('related', 'Related research products'), 'rel'); ?>

<?php elseif($view === 'cart'): $lines = cart_lines(); ?>
  <section class="shop-page"><div class="wrap">
    <h1 class="shop-h1"><?= th('cart_title', 'Your cart') ?></h1>
    <?php if(!$lines): ?><p class="empty"><?= th('cart_empty', 'Your cart is empty.') ?> <a href="<?= h(url($PRODUCTS ? 'shop' : '')) ?>"><?= th('continue_shopping', 'Continue shopping') ?></a></p>
    <?php else: ?>
    <form method="post" action="<?= h(url('cart')) ?>" class="cart-grid"><?= csrf_input() ?><input type="hidden" name="action" value="update">
      <div class="cart-lines">
        <?php foreach($lines as $l): $p = $l['p']; ?>
        <div class="cline">
          <a class="cl-name" href="<?= h(url('products/'.$p['id'])) ?>"><?= h($p['name']) ?></a>
          <span class="cl-unit"><?= money($l['unit']) ?> <?= th('each', 'each') ?></span>
          <?php stepper('qty['.$p['id'].']', $l['qty'], max(1, (int)($p['moq'] ?? 1)), max(1, (int)($p['step'] ?? 1)), t('qty', 'Quantity').' — '.$p['name']); ?>
          <b class="cl-total"><?= money($l['total']) ?></b>
          <button class="linkbtn" type="submit" name="remove" value="<?= h($p['id']) ?>"><?= th('remove', 'Remove') ?></button>
        </div>
        <?php endforeach; ?>
        <button class="btn btn-line btn-sm" type="submit"><?= th('update_cart', 'Update cart') ?></button>
      </div>
      <aside class="summary">
        <h2><?= th('summary', 'Order summary') ?></h2>
        <?php if(cart_saved() > 0): ?><div class="sl"><span><?= th('bulk_saving', 'Bulk quantity savings') ?></span><span class="good">−<?= money(cart_saved()) ?></span></div><?php endif; ?>
        <div class="sl"><span><?= th('subtotal', 'Subtotal') ?></span><b><?= money(cart_total()) ?></b></div>
        <?php $fs = free_ship_usd($STORE); if($fs > 0): $left = $fs - cart_total(); ?>
          <p class="meter"><?= $left > 0 ? h(fill_vars(t('free_ship_left', 'Add {more} more for free shipping.'), ['{more}'=>money($left)])) : th('free_ship_ok', 'Your order ships free.') ?></p>
          <div class="bar" aria-hidden="true"><i style="width:<?= min(100, round(cart_total() / $fs * 100)) ?>%"></i></div>
        <?php endif; ?>
        <?php if(cart_total() < $MIN_ORDER): ?><p class="warn"><?= h(fill_vars(t('err_min', 'The minimum order is {min} before shipping. Add {more} more to place this order.'), ['{min}'=>money($MIN_ORDER), '{more}'=>money($MIN_ORDER - cart_total())])) ?></p>
        <?php else: ?><a class="btn btn-red wide" href="<?= h(url('checkout')) ?>"><?= ico('lock') ?><?= th('to_checkout', 'Secure checkout') ?></a><?php endif; ?>
        <p class="fine"><?= th('cart_fine', 'Shipping and any payment discount are shown at checkout.') ?></p>
      </aside>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif($view === 'checkout'): $lines = cart_lines(); $f = $form ?? []; $_SESSION['co_time'] = $_SESSION['co_time'] ?? time();
  $one_country = count($COUNTRIES) === 1 ? (string)array_key_first($COUNTRIES) : '';
  $country = $f['country'] ?? $one_country; $SHIPM = ship_methods($STORE); ?>
  <section class="shop-page"><div class="wrap">
    <h1 class="shop-h1"><?= ico('lock') ?><?= th('checkout_title', 'Secure checkout') ?></h1>
    <?php if(!$lines): ?><p class="empty"><?= th('cart_empty', 'Your cart is empty.') ?> <a href="<?= h(url($PRODUCTS ? 'shop' : '')) ?>"><?= th('continue_shopping', 'Continue shopping') ?></a></p>
    <?php elseif(cart_total() < $MIN_ORDER): ?><p class="warn"><?= h(fill_vars(t('err_min', 'The minimum order is {min} before shipping. Add {more} more to place this order.'), ['{min}'=>money($MIN_ORDER), '{more}'=>money($MIN_ORDER - cart_total())])) ?></p>
    <?php else: ?>
    <?php if($errors): ?><div class="errs" role="alert" tabindex="-1" id="errs"><b><?= th('fix_these', 'Please fix the following:') ?></b><ul><?php foreach($errors as $e) echo '<li>'.h($e).'</li>'; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= h(url('checkout')) ?>" class="co-grid" id="coForm" novalidate>
      <?= csrf_input() ?><input type="hidden" name="action" value="order">
      <div class="hp" aria-hidden="true"><label for="website">Leave this empty</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
      <div class="co-main">
        <fieldset><legend><span class="n">1</span><?= th('co_contact', 'Contact') ?></legend>
          <div class="fld"><label for="name"><?= th('f_name', 'Full name') ?> <abbr title="required">*</abbr></label><input id="name" name="name" autocomplete="name" required maxlength="120" value="<?= h($f['name'] ?? '') ?>"></div>
          <div class="two">
            <div class="fld"><label for="email"><?= th('f_email', 'Email') ?> <abbr title="required">*</abbr></label><input id="email" name="email" type="email" autocomplete="email" required maxlength="160" value="<?= h($f['email'] ?? '') ?>"></div>
            <div class="fld"><label for="phone"><?= th('f_phone', 'Mobile phone') ?> <abbr title="required">*</abbr></label><input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required minlength="10" maxlength="40" value="<?= h($f['phone'] ?? '') ?>" aria-describedby="phone-h">
              <p class="hint" id="phone-h"><?= th('f_phone_hint', 'Required. We text your payment instructions and tracking updates to this number.') ?></p></div>
          </div>
        </fieldset>
        <fieldset><legend><span class="n">2</span><?= th('co_ship', 'Shipping address') ?></legend>
          <?php if($one_country): ?><input type="hidden" name="country" id="country" value="<?= h($one_country) ?>">
          <?php else: ?><div class="fld"><label for="country"><?= th('f_country', 'Country') ?> <abbr title="required">*</abbr></label><select id="country" name="country" autocomplete="country" required><option value=""><?= th('f_select', 'Select…') ?></option>
            <?php foreach($COUNTRIES as $code=>$nm): ?><option value="<?= h($code) ?>"<?= $country === $code ? ' selected' : '' ?>><?= h($nm) ?></option><?php endforeach; ?></select></div><?php endif; ?>
          <div class="fld"><label for="address1"><?= th('f_address1', 'Street address') ?> <abbr title="required">*</abbr></label><input id="address1" name="address1" autocomplete="address-line1" required maxlength="160" value="<?= h($f['address1'] ?? '') ?>"></div>
          <div class="fld"><label for="address2"><?= th('f_address2', 'Apartment, suite, unit (optional)') ?></label><input id="address2" name="address2" autocomplete="address-line2" maxlength="160" value="<?= h($f['address2'] ?? '') ?>"></div>
          <div class="three">
            <div class="fld"><label for="city"><?= th('f_city', 'City') ?> <abbr title="required">*</abbr></label><input id="city" name="city" autocomplete="address-level2" required maxlength="100" value="<?= h($f['city'] ?? '') ?>"></div>
            <div class="fld"><label for="region"><?= th('f_state', 'State') ?><?= $country === 'US' ? ' <abbr title="required">*</abbr>' : '' ?></label>
              <?php if($country === 'US' || $one_country === 'US'): ?><select id="region" name="region" autocomplete="address-level1" required><option value=""><?= th('f_select', 'Select…') ?></option><?php foreach($STATES as $code=>$nm): ?><option value="<?= h($code) ?>"<?= ($f['region'] ?? '') === $code ? ' selected' : '' ?>><?= h($nm) ?></option><?php endforeach; ?></select>
              <?php else: ?><input id="region" name="region" autocomplete="address-level1" maxlength="100" value="<?= h($f['region'] ?? '') ?>"><?php endif; ?></div>
            <div class="fld"><label for="postcode"><?= th('f_zip', 'ZIP code') ?> <abbr title="required">*</abbr></label><input id="postcode" name="postcode" autocomplete="postal-code" inputmode="numeric" required maxlength="20" value="<?= h($f['postcode'] ?? '') ?>"></div>
          </div>
        </fieldset>
        <fieldset><legend><span class="n">3</span><?= th('co_delivery', 'Delivery') ?></legend>
          <div class="choices" id="shipList">
            <?php foreach($SHIPM as $mk=>$mm): ?>
            <label class="choice"><input type="radio" name="ship_method" value="<?= h($mk) ?>"<?= ($f['ship_method'] ?? 'standard') === $mk ? ' checked' : '' ?>>
              <span class="c-txt"><b><?= h($mm['label']) ?></b><span><?= h($mm['days']) ?></span></span><b class="c-price" data-ship="<?= h($mk) ?>"></b></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <fieldset><legend><span class="n">4</span><?= th('co_payment', 'Payment method') ?></legend>
          <div class="choices" id="payList">
            <?php foreach($PAYMENTS as $key=>$m): $cc = $m['countries'] === '*' ? '*' : implode(',', (array)$m['countries']); $ok = $country === '' || payment_ok($key, $country); ?>
            <label class="choice" data-countries="<?= h($cc) ?>"<?= $ok ? '' : ' hidden' ?>><input type="radio" name="payment" value="<?= h($key) ?>"<?= ($f['payment'] ?? '') === $key ? ' checked' : '' ?> required>
              <span class="c-txt"><b><?= h($m['label']) ?><?php if(pay_discount($key) > 0): ?> <span class="tag"><?= h(fill_vars(t('pct_off', '{pct}% off'), ['{pct}'=>rtrim(rtrim(number_format(pay_discount($key), 2), '0'), '.')])) ?></span><?php endif; ?></b><?php if(($m['note'] ?? '') !== ''): ?><span><?= h($m['note']) ?></span><?php endif; ?></span></label>
            <?php endforeach; ?>
          </div>
          <p class="hint"><?= ico('lock') ?><?= th('co_nocard', 'We never ask for card numbers, passwords or wallet keys. Payment instructions appear as soon as you place your order, and are sent to your email and phone.') ?></p>
        </fieldset>
        <fieldset><legend><span class="n">5</span><?= th('co_confirm', 'Confirm') ?></legend>
          <div class="fld"><label for="notes"><?= th('f_notes', 'Order notes (optional)') ?></label><textarea id="notes" name="notes" maxlength="1000" rows="3"><?= h($f['notes'] ?? '') ?></textarea></div>
          <?php if(!empty($CONFIG['age_check'])): ?><label class="agree"><input type="checkbox" name="age" value="1" required<?= !empty($_POST['age']) ? ' checked' : '' ?>><span><?= h($CONFIG['age_text']) ?></span></label><?php endif; ?>
          <label class="agree"><input type="checkbox" name="agree" value="1" required<?= !empty($_POST['agree']) ? ' checked' : '' ?>><span><?= md_inline(fill_vars(t('f_agree', 'I agree to the [Terms of Service]({terms}) and the [Shipping & Returns policy]({ship}).'), ['{terms}'=>url('terms'), '{ship}'=>url('shipping-returns')])) ?></span></label>
          <button class="btn btn-red wide place" id="placeBtn" type="submit" data-btc="<?= th('place_btc', 'Place order and pay with Bitcoin') ?>"><?= ico('lock') ?><span><?= th('place_order', 'Place order') ?></span></button>
        </fieldset>
      </div>
      <aside class="summary co-sum" aria-live="polite">
        <h2><?= th('summary', 'Order summary') ?></h2>
        <?php foreach($lines as $l): ?><div class="sl item"><span><?= h($l['p']['name']) ?><small><?= (int)$l['qty'] ?> × <?= money($l['unit']) ?></small></span><span><?= money($l['total']) ?></span></div><?php endforeach; ?>
        <div class="sl"><span><?= th('subtotal', 'Subtotal') ?></span><span><?= money(cart_total()) ?></span></div>
        <div class="sl" id="discRow" hidden><span id="discLbl"><?= th('discount', 'Discount') ?></span><span class="good" id="discAmt"></span></div>
        <div class="sl"><span id="shipLbl"><?= th('shipping', 'Shipping') ?></span><span id="shipAmt"></span></div>
        <div class="sl tot"><span><?= th('total', 'Total') ?></span><b id="totAmt"><?= money(cart_total()) ?></b></div>
        <a class="back" href="<?= h(url('cart')) ?>"><?= th('edit_cart', 'Edit cart') ?></a>
      </aside>
      <?php $ship_by = []; foreach($COUNTRIES as $code=>$nm) foreach(SHIP_METHODS as $mk) $ship_by[$code][$mk] = shipping_usd($STORE, $code, cart_weight(), $mk, cart_total());
      $disc = []; foreach($PAYMENTS as $k=>$m) $disc[$k] = pay_discount($k); ?>
      <script type="application/json" id="coData"><?= json_encode(['ship'=>$ship_by, 'goods'=>cart_total(), 'disc'=>$disc, 'btc'=>array_keys(array_filter($PAYMENTS, 'btc_method')), 'free'=>t('free', 'FREE'), 'discLabel'=>t('discount', 'Discount')], JSON_HEX_TAG|JSON_HEX_AMP) ?></script>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif($view === 'order'): $o = $order; $st = $o['status'] ?? 'new'; $ins = pay_instructions($o);
  $steps = ['new'=>t('os_new', 'Order placed'), 'paid'=>t('os_paid', 'Payment verified'), 'shipped'=>t('os_shipped', 'Shipped')];
  $done = ['new'=>1, 'invoiced'=>1, 'paid'=>2, 'shipped'=>3, 'cancelled'=>0][$st] ?? 1; ?>
  <section class="shop-page"><div class="wrap">
    <p class="kicker"><?= th('order_title', 'Order') ?> <b><?= h($o['ref']) ?></b> · <?= h($o['time']) ?></p>
    <h1 class="shop-h1"><?= $st === 'cancelled' ? th('order_cancelled', 'Order cancelled') : ($st === 'shipped' ? th('order_shipped_h', 'Your order has shipped') : ($done >= 2 ? th('order_paid_h', 'Thank you — payment verified') : th('order_placed_h', 'Thank you — your order is placed'))) ?></h1>
    <div class="order-grid">
      <div>
        <?php if($st !== 'cancelled'): ?><ol class="steps"><?php $i = 0; foreach($steps as $k=>$lbl): $i++; ?><li class="<?= $i <= $done ? 'ok' : ($i === $done + 1 ? 'now' : '') ?>"><?= $i <= $done ? ico('check') : '<span>'.$i.'</span>' ?><?= h($lbl) ?></li><?php endforeach; ?></ol><?php endif; ?>
        <?php if($st === 'cancelled'): ?><div class="box"><p><?= h(fill_vars(t('order_cancelled_p', 'This order was cancelled. Please don’t send a payment for it. Questions? Email {email}.'), ['{email}'=>$CONFIG['email']])) ?></p></div>
        <?php elseif($done < 2): ?>
        <div class="box pay-box"><h2><?= h(fill_vars(t('how_to_pay', 'How to pay with {method}'), ['{method}'=>$o['payment_label']])) ?></h2>
          <p class="due"><span><?= th('amount_due', 'Amount due') ?></span><b><?= h($o['total']) ?></b></p>
          <?php if($ins !== ''): ?><div class="ins"><?= nl2br(md_inline($ins)) ?></div>
          <?php else: ?><p><?= h(fill_vars(t('ins_pending', 'We will send the payment details for {method} to {email} and your phone within {hours} hours.'), ['{method}'=>$o['payment_label'], '{email}'=>$o['email'], '{hours}'=>$CONFIG['reply_hours']])) ?></p><?php endif; ?>
          <p class="refnote"><?= h(fill_vars(t('quote_ref', 'Include your order number {ref} with your payment, then reply to your confirmation email with a screenshot or transaction ID.'), ['{ref}'=>$o['ref']])) ?></p>
          <?php if((int)$CONFIG['hold_hours'] > 0): ?><p class="fine"><?= h(fill_vars(t('hold_note', 'Your order is reserved for {hours} hours awaiting payment.'), ['{hours}'=>$CONFIG['hold_hours']])) ?></p><?php endif; ?>
        </div>
        <?php else: ?><div class="box"><p><?= $st === 'shipped' ? th('order_shipped_p', 'Your order is on its way. Tracking details were sent to your email and phone.') : th('order_paid_p', 'We’re packing your order. Tracking details will be sent to your email and phone as soon as it ships.') ?></p>
          <?php if($st === 'shipped' && trim($o['tracking'] ?? '') !== ''): ?><p class="due"><span><?= th('tracking_no', 'Tracking number') ?></span><b class="code"><?= h($o['tracking']) ?></b></p><?php endif; ?></div><?php endif; ?>
        <p class="fine"><?= ($o['mail_customer'] ?? true) ? h(fill_vars(t('mail_sent', 'A confirmation was sent to {email}. Bookmark this page to check your order status.'), ['{email}'=>$o['email']])) : h(fill_vars(t('mail_failed', 'We couldn’t email your confirmation just now, so please bookmark this page. Questions: {email}'), ['{email}'=>$CONFIG['email']])) ?></p>
      </div>
      <aside class="summary">
        <h2><?= th('your_order', 'Your order') ?></h2>
        <?php foreach($o['lines'] as $l): ?><div class="sl item"><span><?= h($l['name']) ?><small><?= (int)$l['qty'] ?> × <?= h($l['unit']) ?></small></span><span><?= h($l['total']) ?></span></div><?php endforeach; ?>
        <div class="sl"><span><?= th('subtotal', 'Subtotal') ?></span><span><?= h($o['goods']) ?></span></div>
        <?php if((float)($o['discount_usd'] ?? 0) > 0): ?><div class="sl"><span><?= th('discount', 'Discount') ?> (<?= h($o['discount_pct']) ?>%)</span><span class="good">−<?= h($o['discount']) ?></span></div><?php endif; ?>
        <div class="sl"><span><?= th('shipping', 'Shipping') ?><small><?= h($o['ship_label']) ?></small></span><span><?= (float)$o['shipping_usd'] > 0 ? h($o['shipping']) : th('free', 'FREE') ?></span></div>
        <div class="sl tot"><span><?= th('total', 'Total') ?></span><b><?= h($o['total']) ?></b></div>
        <?php if(empty($o['purged'])): ?><p class="fine"><?= th('ships_to', 'Ships to') ?> <?= h($o['city']) ?>, <?= h($o['region']) ?> <?= h($o['postcode']) ?></p><?php endif; ?>
      </aside>
    </div>
  </div></section>

<?php elseif($view === 'pay'): $o = $pay; $b = $o['btc']; $st = btc_state($o); $key = order_key($o['ref']);
  $cancelled = ($o['status'] ?? '') === 'cancelled'; $open = !$cancelled && in_array($st, ['awaiting', 'reported'], true); $uri = btc_uri($o); ?>
  <section class="shop-page"><div class="wrap">
    <p class="kicker"><?= th('order_title', 'Order') ?> <b><?= h($o['ref']) ?></b> · <?= h($o['time']) ?></p>
    <h1 class="shop-h1"><?= $cancelled ? th('order_cancelled', 'Order cancelled') : h(['awaiting'=>t('pay_title', 'Pay with Bitcoin'), 'reported'=>t('pay_checking', 'Checking your payment'), 'seen'=>t('pay_seen', 'Payment received'), 'confirmed'=>t('pay_done', 'Paid — thank you'), 'short'=>t('pay_seen', 'Payment received')][$st]) ?></h1>
    <div class="order-grid">
      <div class="box paybox" id="payBox" data-state="<?= h($st) ?>" data-quoted="<?= (int)($b['quoted'] ?? 0) ?>" data-status="<?= h(url('pay-status', ['ref'=>$o['ref'], 'k'=>$key])) ?>">
      <?php if($cancelled): ?><p><?= h(fill_vars(t('order_cancelled_p', 'This order was cancelled. Please don’t send a payment for it. Questions? Email {email}.'), ['{email}'=>$CONFIG['email']])) ?></p>
      <?php elseif($open): ?>
        <div class="payrow">
          <div class="qrcol"><div class="qr" id="qr" data-uri="<?= h($uri) ?>"><span class="qrph">QR</span></div><a class="btn btn-line wide" href="<?= h($uri) ?>"><?= th('open_wallet', 'Open in wallet app') ?></a></div>
          <div class="pf">
            <?php if(!empty($b['sats'])): ?>
              <span class="l"><?= th('send_exactly', 'Send exactly') ?></span>
              <div class="v amt"><span><?= btc_amount($b['sats']) ?></span> <small>BTC</small><button type="button" class="copy" data-copy="<?= btc_amount($b['sats']) ?>"><?= th('copy', 'Copy') ?></button></div>
              <p class="n"><?= th('total', 'Total') ?> $<?= number_format($o['total_usd'], 2) ?> · 1 BTC = $<?= number_format($b['rate'], 2) ?> (<?= h($b['rate_source']) ?>)</p>
            <?php else: ?>
              <span class="l"><?= th('amount_due', 'Amount due') ?></span><div class="v amt">$<?= number_format($o['total_usd'], 2) ?></div>
              <p class="n"><?= th('btc_noprice', 'We couldn’t get the Bitcoin price just now. This page tries again every minute, so please wait for the exact BTC amount before paying.') ?></p>
            <?php endif; ?>
            <span class="l"><?= th('to_address', 'To this Bitcoin address') ?></span>
            <div class="v addr"><code><?= h($b['address']) ?></code><button type="button" class="copy" data-copy="<?= h($b['address']) ?>"><?= th('copy', 'Copy') ?></button></div>
            <?php if(!empty($b['sats'])): ?><p class="n"><?= th('held_for', 'Amount held for') ?> <b id="countdown" data-left="<?= max(0, (int)$b['expires'] - time()) ?>"><?= gmdate('i:s', max(0, $b['expires'] - time())) ?></b></p><?php endif; ?>
            <p class="watch"><i class="pulse"></i><?= th('watching', 'Watching the blockchain for your payment. This page updates by itself.') ?></p>
          </div>
        </div>
        <details class="txform"<?= $st === 'reported' ? ' open' : '' ?>><summary><?= th('paid_already', 'Paid already? Add your transaction ID') ?></summary>
          <form method="post" action="<?= h(url('pay', ['ref'=>$o['ref'], 'k'=>$key])) ?>"><?= csrf_input() ?><input type="hidden" name="action" value="btc_txid"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><input type="hidden" name="k" value="<?= h($key) ?>">
            <label for="txid"><?= th('txid', 'Transaction ID') ?></label><div class="txrow"><input id="txid" name="txid" autocomplete="off" spellcheck="false" required><button class="btn btn-red" type="submit"><?= th('check_payment', 'Check payment') ?></button></div></form></details>
      <?php else: ?>
        <p><?= $st === 'confirmed' ? th('order_paid_p', 'We’re packing your order. Tracking details will be sent to your email and phone as soon as it ships.') : th('pay_wait', 'Your payment is on the blockchain; this page updates when it confirms.') ?></p>
        <p class="n"><?= th('txid', 'Transaction ID') ?>: <a href="<?= h(btc_tx_url($b['txid'])) ?>" target="_blank" rel="noopener"><code><?= h(substr($b['txid'], 0, 20)) ?>…</code></a></p>
      <?php endif; ?>
      </div>
      <aside class="summary">
        <h2><?= th('your_order', 'Your order') ?></h2>
        <?php foreach($o['lines'] as $l): ?><div class="sl item"><span><?= h($l['name']) ?><small><?= (int)$l['qty'] ?> × <?= h($l['unit']) ?></small></span><span><?= h($l['total']) ?></span></div><?php endforeach; ?>
        <div class="sl"><span><?= th('subtotal', 'Subtotal') ?></span><span><?= h($o['goods']) ?></span></div>
        <?php if((float)($o['discount_usd'] ?? 0) > 0): ?><div class="sl"><span><?= th('discount', 'Discount') ?> (<?= h($o['discount_pct']) ?>%)</span><span class="good">−<?= h($o['discount']) ?></span></div><?php endif; ?>
        <div class="sl"><span><?= th('shipping', 'Shipping') ?></span><span><?= (float)$o['shipping_usd'] > 0 ? h($o['shipping']) : th('free', 'FREE') ?></span></div>
        <div class="sl tot"><span><?= th('total', 'Total') ?></span><b><?= h($o['total']) ?></b></div>
      </aside>
    </div>
  </div></section>

<?php else: ?>
  <section class="page-head notfound"><div class="wrap"><p class="eyebrow">404</p><h1><?= th('nf_title', 'Page not found') ?></h1>
    <div class="ctas"><a class="btn btn-red" href="<?= h(url()) ?>"><?= th('nf_home', 'Home') ?><?= ico('arrow') ?></a><a class="btn btn-line" href="<?= h(href($CONFIG['cta_link'])) ?>"><?= h($CONFIG['cta_label']) ?></a><?php if($POSTS): ?><a class="btn btn-line" href="<?= h(url('blog')) ?>"><?= h($STORE['journal']['title'] ?? 'Journal') ?></a><?php endif; ?></div></div></section>
<?php endif; ?>
</main>

<footer class="site-foot"><div class="wrap"><div class="fgrid">
  <div class="fbrand"><?= brand_link() ?><p><a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a></p><?php if($CONFIG['phone'] !== ''): ?><p><a href="tel:<?= h(preg_replace('/[^0-9+]/', '', $CONFIG['phone'])) ?>"><?= h($CONFIG['phone']) ?></a></p><?php endif; ?></div>
  <?php foreach($STORE['menu'] as $g): if(isset($g['link'])) continue; $links = group_links($g); if(!empty($g['journal'])) $links = array_merge(array_slice($links, 0, 5), array_slice($links, -count($g['links'] ?? []))); ?>
  <div><h2><?= h($g['label']) ?></h2><ul><?php foreach($links as $l): ?><li><a href="<?= h(href($l[1])) ?>"><?= h($l[0]) ?></a></li><?php endforeach; ?></ul></div>
  <?php endforeach; ?>
</div>
<p class="fnotice"><?= md_inline($CONFIG['notice']) ?></p>
<div class="legal"><span><?= h($CONFIG['copyright']) ?></span><span><a href="<?= h(url('privacy-policy')) ?>"><?= h((page_by_slug('privacy-policy')['nav'] ?? '') ?: 'Privacy Policy') ?></a> · <a href="<?= h(url('terms')) ?>"><?= h((page_by_slug('terms')['nav'] ?? '') ?: 'Terms of Service') ?></a></span></div>
</div></footer>

<div class="drawer" id="drawer" role="dialog" aria-modal="true" aria-label="<?= th('menu', 'Menu') ?>" hidden>
  <div class="drawer-top"><?= brand_link() ?><button class="drawer-close" type="button" aria-label="<?= th('menu_close', 'Close menu') ?>"><?= ico('close') ?></button></div>
  <div class="drawer-body" data-lenis-prevent><a class="acc-link" href="<?= h(url()) ?>"><?= h((page_by_slug('')['nav'] ?? '') ?: 'Home') ?></a>
  <?php foreach($STORE['menu'] as $g): $key = slugify($g['label']);
    if(isset($g['link'])): ?><a class="acc-link" href="<?= h(href($g['link'])) ?>"><?= h($g['label']) ?></a>
    <?php else: $open = $section === $key; ?>
    <div class="acc"><button class="acc-btn" type="button" aria-expanded="<?= $open ? 'true' : 'false' ?>" aria-controls="acc-<?= h($key) ?>"><?= h($g['label']) ?><?= ico('chev') ?></button>
      <div class="acc-panel" id="acc-<?= h($key) ?>"<?= $open ? '' : ' hidden' ?>><ul><?php foreach(group_links($g) as $l): ?><li><a href="<?= h(href($l[1])) ?>"<?= cur_attr($l[1]) ?>><?= h($l[0]) ?></a></li><?php endforeach; ?></ul></div></div>
  <?php endif; endforeach; ?>
  <a class="acc-link" href="<?= h(url('cart')) ?>"><?= th('cart_title', 'Your cart') ?><?= $cart_n ? ' ('.(int)$cart_n.')' : '' ?></a></div>
  <div class="drawer-foot"><a class="btn btn-red" href="<?= h(href($CONFIG['cta_link'])) ?>"><?= h($CONFIG['cta_label']) ?></a><a href="mailto:<?= h($CONFIG['email']) ?>"><?= h($CONFIG['email']) ?></a></div>
</div>
<?php if(trim((string)($CONFIG['chat_code'] ?? '')) !== '' && !in_array($view, ['checkout'], true)): ?><template id="chatCode"><?= $CONFIG['chat_code'] ?></template><?php endif; ?>
</body>
</html>
