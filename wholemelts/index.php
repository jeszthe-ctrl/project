<?php
/* =============================================================
   Whole Melt Extracts — storefront (wholemelts.online). PHP 7.4+.

   An independent U.S. online store. Everything customers see —
   homepage text, products, flavors, pages, blog, shipping, payment
   methods, emails and texts — is edited in admin.php and saved to
   data/. You should not need to edit this file. See README.md.
   ============================================================= */

define('FK_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require FK_ROOT.'/inc/store.php';
require FK_ROOT.'/inc/bitcoin.php';
require FK_ROOT.'/inc/view.php';

$STORE  = store_load();
$CONFIG = $STORE['settings'];
force_https(!empty($CONFIG['force_https']));
security_headers();
if(!ini_get('zlib.output_compression') && extension_loaded('zlib') && PHP_SAPI !== 'cli') ob_start('ob_gzhandler');
start_session();

$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/').'/';
$HOME = $STORE['home'];
$PRODUCTS = array_values(array_filter($STORE['products'], fn($p)=>empty($p['hidden'])));
$PAGES_ALL = array_values(array_filter($STORE['pages'], fn($p)=>empty($p['hidden'])));
$SHIP = [];
foreach($STORE['shipping']['methods'] as $m) if(!empty($m['enabled'])) $SHIP[$m['key']] = $m;
$PAYMENTS = [];
foreach($STORE['payments'] as $m) if(pay_available($m)) $PAYMENTS[$m['key']] = $m;

/* ---------------- helpers ---------------- */
function pay_available($m){
  if(empty($m['enabled'])) return false;
  if(($m['type'] ?? '') === 'bitcoin') return btc_ready();
  return trim($m['handle'] ?? '') !== '';
}
function product($id){ global $PRODUCTS; foreach($PRODUCTS as $p) if($p['id'] === $id) return $p; return null; }
function buyable($p){ return $p && (float)$p['price'] > 0 && $p['status'] !== 'soldout'; }
function unit_price($p, $qty, $opt=''){
  if($opt !== '' && ($own = opt_price($p, $opt)) !== null) return $own;      // a choice with its own price (e.g. the 28G wax jar)
  $price = (float)$p['price'];
  foreach($p['breaks'] ?? [] as $b) if($qty >= (int)$b[0] && (float)$b[1] > 0) $price = min($price, (float)$b[1]);
  return round($price, 2);
}
function max_qty(){ global $CONFIG; return max(1, (int)($CONFIG['max_qty'] ?? 50)); }
function flash($msg, $type='ok'){ $_SESSION['flash'][] = [$type, $msg]; }
function go($path, $q=[]){ header('Location: '.link_to($path, $q), true, 303); exit; }

function cart(){ return is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : []; }
function cart_lines(){
  $out = [];
  foreach(cart() as $key=>$qty){
    [$id, $opt] = array_pad(explode('|', (string)$key, 2), 2, '');
    $p = product($id);
    if(!buyable($p)) continue;
    $qty = max(1, min(max_qty(), (int)$qty));
    if($p['options'] && !in_array($opt, opt_labels($p), true)) continue;
    $unit = unit_price($p, $qty, $opt);
    $out[] = ['key'=>$key, 'p'=>$p, 'option'=>$opt, 'qty'=>$qty, 'unit'=>$unit, 'total'=>round($unit * $qty, 2)];
  }
  return $out;
}
function cart_total(){ return round(array_sum(array_column(cart_lines(), 'total')), 2); }
function cart_count(){ return array_sum(array_column(cart_lines(), 'qty')); }
function ship_price($key, $goods){
  global $SHIP, $STORE;
  if(!isset($SHIP[$key])) return null;
  $free = (float)($STORE['shipping']['free_over'] ?? 0);
  return $free > 0 && $goods >= $free ? 0.0 : round((float)$SHIP[$key]['price'], 2);
}
function first_name($n){ return preg_split('/\s+/', trim((string)$n))[0] ?? ''; }

/* the payment instructions for an order, with its amount and reference filled in */
function pay_vars($o, $m){
  return ['total'=>usd($o['total_usd']), 'total_plain'=>number_format((float)$o['total_usd'], 2, '.', ''), 'ref'=>$o['ref'],
          'handle'=>trim($m['handle'] ?? ''), 'name'=>$o['name'], 'first_name'=>first_name($o['name'])];
}
function pay_instructions($o, $m){ return fill_template($m['instructions'] ?? '', pay_vars($o, $m)); }
function pay_link($m){ $l = trim($m['link'] ?? ''); return $l !== '' && trim($m['handle'] ?? '') !== '' ? str_replace('{handle}', rawurlencode(trim($m['handle'])), $l) : ''; }
function order_vars($o){
  global $CONFIG;
  return ['brand'=>$CONFIG['brand'], 'ref'=>$o['ref'], 'name'=>$o['name'], 'first_name'=>first_name($o['name']), 'total'=>usd($o['total_usd']),
          'method'=>$o['payment_label'], 'handle'=>$o['payment_handle'] ?? '', 'link'=>order_link($o['ref']), 'state'=>$o['state'] ?? '',
          'hold_hours'=>(int)$CONFIG['hold_hours']];
}

function order_text($o){
  $t = "ITEMS\n";
  foreach($o['lines'] as $l) $t .= sprintf("  %d × %s%s — %s\n", $l['qty'], $l['name'], $l['option'] !== '' ? ' ('.$l['option'].')' : '', usd($l['total']));
  $t .= "\n  Goods:     ".usd($o['goods_usd'])."\n  Shipping:  ".($o['shipping_usd'] > 0 ? usd($o['shipping_usd']) : 'Free')." — {$o['ship_label']}\n  TOTAL:     ".usd($o['total_usd'])."\n";
  return $t;
}

function send_order_messages(&$o){
  global $CONFIG, $STORE;
  $m = null; foreach($STORE['payments'] as $x) if($x['key'] === $o['payment']) $m = $x;
  $vars = order_vars($o);
  /* to the shop */
  $b  = "NEW ORDER {$o['ref']}\n".str_repeat('=', 44)."\n\nPayment method: {$o['payment_label']}\n";
  $b .= !empty($o['btc']) ? "-> Bitcoin is paid on the order page. You'll get an email when the payment reaches the blockchain.\n\n"
                          : "-> The customer was sent your {$o['payment_label']} instructions. Check your account for ".usd($o['total_usd'])." with note {$o['ref']}.\n\n";
  $b .= "CUSTOMER\n  {$o['name']}\n  {$o['email']}\n  {$o['phone']}\n\nSHIP TO\n  {$o['address1']}\n".($o['address2'] !== '' ? "  {$o['address2']}\n" : '')."  {$o['city']}, {$o['state']} {$o['zip']}\n  United States\n\n";
  $b .= order_text($o);
  if($o['notes'] !== '') $b .= "\nNOTES\n  {$o['notes']}\n";
  $b .= "\nAge confirmed 21+: yes\nPlaced: {$o['time']} · IP {$o['ip']}\nOrder page: ".order_link($o['ref'])."\n";
  $o['mail_shop'] = shop_mail($CONFIG['order_email'], "New order {$o['ref']} — ".usd($o['total_usd'])." — {$o['payment_label']}", $b, $o['email']);

  /* to the customer */
  $c  = fill_template($CONFIG['mail_order_intro'], $vars)."\n\n";
  $c .= "ORDER {$o['ref']}\n".order_text($o)."\n";
  $c .= "HOW TO PAY — {$o['payment_label']}\n";
  if(!empty($o['btc'])){
    $c .= !empty($o['btc']['sats']) ? "Send exactly ".btc_amount($o['btc']['sats'])." BTC to {$o['btc']['address']}\nThis amount is held until ".gmdate('H:i', $o['btc']['expires'])." UTC; after that your order page shows a new amount.\n" : '';
    $c .= "Your order page shows the amount, a QR code and your payment status:\n";
  } elseif($m) $c .= pay_instructions($o, $m)."\n\nYour order page (amount, copy buttons and payment status):\n";
  $c .= order_link($o['ref'])."\n\n";
  $c .= "SHIPPING TO\n  {$o['name']}\n  {$o['address1']}".($o['address2'] !== '' ? ", {$o['address2']}" : '')."\n  {$o['city']}, {$o['state']} {$o['zip']}\n\n";
  $c .= mail_signature();
  $o['mail_customer'] = shop_mail($o['email'], fill_template($CONFIG['mail_order_subject'], $vars), $c, $CONFIG['email']);

  /* texts */
  if(sms_ready()){
    $o['sms_customer'] = shop_sms($o['phone'], fill_template($CONFIG['sms_order'], $vars));
    if(trim($CONFIG['sms_shop_to'] ?? '') !== '') shop_sms($CONFIG['sms_shop_to'], fill_template($CONFIG['sms_shop_new'], $vars));
  }
}

/* ---------------- route ---------------- */
$path = '';
if(isset($_GET['r']) && is_string($_GET['r'])) $path = $_GET['r'];
else {
  $uri = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/');
  if(strpos($uri, $BASE) === 0) $uri = substr($uri, strlen($BASE));
  $path = $uri === 'index.php' ? '' : $uri;
}
$path = trim(preg_replace('#/+#', '/', $path), '/');
$seg = $path === '' ? [] : explode('/', $path);

/* clean addresses switch themselves on the first time a clean address reaches the shop through the rewrite rules */
if($path === 'rewrite-check' && !isset($_GET['r'])){
  header('Content-Type: application/json'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  if(empty($CONFIG['pretty_urls']) && empty($CONFIG['pretty_auto'])){ $STORE['settings']['pretty_urls'] = $STORE['settings']['pretty_auto'] = true; store_save($STORE); }
  echo json_encode(['clean_urls'=>true]); exit;
}

/* ---------------- actions ---------------- */
$errors = []; $form = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';
  $back = is_string($_POST['back'] ?? null) ? $_POST['back'] : $path;
  if(!csrf_ok()){ flash('Your session expired. Please try again.', 'err'); go($back); }

  if($action === 'add'){
    $p = product((string)($_POST['id'] ?? ''));
    $opt = is_string($_POST['option'] ?? null) ? trim($_POST['option']) : '';
    if(!buyable($p)){ flash('That item isn’t available right now.', 'err'); go($back); }
    if($p['options'] && !in_array($opt, opt_labels($p), true)){ flash('Choose a '.strtolower($p['options_label'] ?: 'option').' first.', 'err'); go('product/'.$p['id']); }
    if(!$p['options']) $opt = '';
    $key = $p['id'].'|'.$opt;
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    $_SESSION['cart'][$key] = min(max_qty(), ($_SESSION['cart'][$key] ?? 0) + $qty);
    flash('Added to your cart: '.($p['short'] ?: $p['name']).($opt !== '' ? ' — '.$opt : '').'.');
    go('cart');
  }
  if($action === 'cart_update'){
    foreach((array)($_POST['qty'] ?? []) as $key=>$q){
      if(!isset($_SESSION['cart'][$key])) continue;
      $q = (int)$q;
      if($q <= 0) unset($_SESSION['cart'][$key]); else $_SESSION['cart'][$key] = min(max_qty(), $q);
    }
    go('cart');
  }
  if($action === 'cart_remove'){ unset($_SESSION['cart'][(string)($_POST['key'] ?? '')]); go('cart'); }

  if($action === 'order'){
    foreach(['name','email','phone','address1','address2','city','state','zip','notes','ship','payment'] as $k)
      $form[$k] = mb_substr(trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : ''), 0, $k === 'notes' ? 1000 : 160);
    $form['email'] = strtolower($form['email']);
    $form['state'] = strtoupper($form['state']);
    $bot = ($_POST['website'] ?? '') !== '' || empty($_SESSION['co_token']) || !hash_equals((string)$_SESSION['co_token'], (string)($_POST['token'] ?? ''))
        || time() - (int)($_SESSION['co_time'] ?? time()) < 3;
    $lines = cart_lines(); $goods = cart_total();
    if($bot)                                                $errors[] = 'We couldn’t submit your order. Please check the form and place it again.';
    if(!$lines)                                             $errors[] = 'Your cart is empty.';
    if($form['name'] === '')                                $errors[] = 'Enter the full name the order ships to.';
    if(!filter_var($form['email'], FILTER_VALIDATE_EMAIL))  $errors[] = 'Enter a valid email address — your payment instructions are sent there.';
    if(phone_e164($form['phone']) === '')                   $errors[] = 'Enter a valid U.S. mobile number — we text your payment instructions and tracking.';
    if($form['address1'] === '')                            $errors[] = 'Enter a street address.';
    if($form['city'] === '')                                $errors[] = 'Enter a city.';
    if(!isset(US_STATES[$form['state']]))                   $errors[] = 'Choose your state.';
    elseif(in_array($form['state'], (array)$CONFIG['blocked_states'], true)) $errors[] = US_STATES[$form['state']].': '.$CONFIG['blocked_states_note'];
    if(!preg_match('/^\d{5}(-\d{4})?$/', $form['zip']))     $errors[] = 'Enter a 5-digit ZIP code.';
    if(!isset($SHIP[$form['ship']]))                        $errors[] = 'Choose a shipping option.';
    if(!isset($PAYMENTS[$form['payment']]))                 $errors[] = 'Choose how you’ll pay.';
    if(empty($_POST['age21']))                              $errors[] = 'Confirm that you are 21 or older.';
    if(empty($_POST['agree']))                              $errors[] = 'Accept the Terms of Service and the Shipping & Returns policy.';
    $ship = isset($SHIP[$form['ship']]) ? ship_price($form['ship'], $goods) : 0;
    if($lines && (float)$CONFIG['min_order_usd'] > 0 && $goods < (float)$CONFIG['min_order_usd'])
      $errors[] = 'The minimum order is '.usd($CONFIG['min_order_usd']).' before shipping. Add '.usd($CONFIG['min_order_usd'] - $goods).' more to check out.';
    if(!$errors && !rate_ok('order', (int)$CONFIG['orders_per_hour'])) $errors[] = 'Too many orders from this connection in the last hour. Please email '.$CONFIG['email'].' and we’ll help.';

    if(!$errors){
      $pm = $PAYMENTS[$form['payment']]; $sm = $SHIP[$form['ship']];
      $o = $form + [
        'ref'=>new_order_ref(), 'status'=>'new', 'phone'=>phone_e164($form['phone']), 'state_name'=>US_STATES[$form['state']],
        'ship_label'=>$sm['label'].' ('.$sm['days'].')', 'payment_label'=>$pm['label'], 'payment_type'=>$pm['type'], 'payment_handle'=>trim($pm['handle'] ?? ''),
        'lines'=>array_map(fn($l)=>['id'=>$l['p']['id'], 'name'=>$l['p']['short'] ?: $l['p']['name'], 'option'=>$l['option'], 'qty'=>$l['qty'], 'unit'=>$l['unit'], 'total'=>$l['total']], $lines),
        'goods_usd'=>$goods, 'shipping_usd'=>$ship, 'total_usd'=>round($goods + $ship, 2),
        'time'=>gmdate('Y-m-d H:i').' UTC', 'time_iso'=>gmdate('c'), 'ip'=>client_ip(), 'age21'=>true, 'log'=>[[gmdate('c'), 'Order placed']],
      ];
      $o['total'] = usd($o['total_usd']);
      if($pm['type'] === 'bitcoin'){ $o['btc'] = ['address'=>btc_settings()['address'], 'quotes'=>[]]; btc_quote($o); }
      else $o['instructions'] = pay_instructions($o, $pm);
      if(!order_save($o)){ error_log("shop: could not save order {$o['ref']}"); $errors[] = 'We couldn’t save your order. Please try again, or email '.$CONFIG['email'].'.'; }
      else {
        send_order_messages($o);
        order_save($o);
        $_SESSION['cart'] = []; unset($_SESSION['co_token']);
        $_SESSION['orders'][] = $o['ref'];
        go('order/'.$o['ref'], ['k'=>order_key($o['ref']), 'new'=>1]);
      }
    }
    $path = 'checkout'; $seg = ['checkout'];
  }

  /* the customer tells us they've paid (screenshot by email, or a transaction ID / note here) */
  if($action === 'pay_report'){
    $ref = (string)($_POST['ref'] ?? ''); $k = (string)($_POST['k'] ?? '');
    $o = order_key_ok($ref, $k) ? order_load($ref) : null;
    if(!$o) go('');
    $note = mb_substr(trim(is_string($_POST['note'] ?? null) ? $_POST['note'] : ''), 0, 600);
    if($note === '') flash('Add the transaction ID, or the name or tag you paid from, so we can find your payment.', 'err');
    elseif(!rate_ok('report', 10)) flash('Too many messages. Please email '.$CONFIG['email'].' instead.', 'err');
    elseif(in_array($o['status'], ['paid','shipped','cancelled'], true)) flash('This order is already '.strtolower(ORDER_STATUSES[$o['status']]).'.', 'err');
    else {
      $o['payment_note'] = $note; $o['reported_iso'] = gmdate('c');
      if($o['status'] === 'new') $o['status'] = 'reported';
      $o['log'][] = [gmdate('c'), 'Customer reported payment: '.$note];
      shop_mail($CONFIG['order_email'], "Payment reported — {$o['ref']} — ".usd($o['total_usd'])." {$o['payment_label']}",
        "The customer says they've paid order {$o['ref']} ({$o['payment_label']}, ".usd($o['total_usd']).").\n\nTheir note:\n$note\n\nCheck your account, then mark the order Paid in the admin.\n", $o['email']);
      order_save($o);
      flash('Thank you — we’ve got your payment details and will confirm by email and text as soon as it’s verified.');
    }
    header('Location: '.link_to('order/'.$ref, ['k'=>$k]), true, 303); exit;
  }

  if($action === 'contact'){
    foreach(['name','email','order','message'] as $k) $form[$k] = mb_substr(trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : ''), 0, $k === 'message' ? 4000 : 160);
    if(($_POST['website'] ?? '') !== '') $errors[] = 'Your message couldn’t be sent.';
    if($form['name'] === '') $errors[] = 'Enter your name.';
    if(!filter_var($form['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address so we can reply.';
    if(mb_strlen($form['message']) < 5) $errors[] = 'Write your message.';
    if(!$errors && !rate_ok('contact', 5)) $errors[] = 'Too many messages from this connection. Please email '.$CONFIG['email'].' directly.';
    if(!$errors){
      $ok = shop_mail($CONFIG['order_email'], 'Website message from '.$form['name'].($form['order'] !== '' ? ' — order '.$form['order'] : ''),
        "Name: {$form['name']}\nEmail: {$form['email']}\nOrder: {$form['order']}\n\n{$form['message']}\n", $form['email']);
      if($ok){ flash('Thanks — your message is on its way. We reply within business hours ('.$CONFIG['support_hours'].').'); go($back); }
      $errors[] = 'Your message couldn’t be sent right now. Please email '.$CONFIG['email'].' directly.';
    }
  }
}

/* ---------------- resolve the page ---------------- */
$view = 'notfound'; $page = null; $product = null; $order = null;
if($path === '') $view = 'home';
elseif($path === 'shop') $view = 'shop';
elseif($path === 'cart') $view = 'cart';
elseif($path === 'checkout') $view = 'checkout';
elseif($path === 'blog') $view = 'blog';
elseif($path === 'sitemap.xml') $view = 'sitemap';
elseif(($seg[0] ?? '') === 'product' && count($seg) === 2 && ($product = product($seg[1]))) $view = 'product';
elseif(($seg[0] ?? '') === 'order' && count($seg) === 2){
  $k = (string)($_GET['k'] ?? '');
  if(order_key_ok($seg[1], $k) && ($order = order_load($seg[1]))) $view = 'order';
}
elseif($path === 'order-status'){
  $ref = (string)($_GET['ref'] ?? ''); $k = (string)($_GET['k'] ?? '');
  header('Content-Type: application/json'); header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
  $o = order_key_ok($ref, $k) ? order_load($ref) : null;
  if(!$o || empty($o['btc'])){ echo '{}'; exit; }
  $ch = btc_sync($o); if(btc_quote($o)) $ch = true; if($ch) order_save($o);
  echo json_encode(['state'=>btc_state($o), 'sats'=>$o['btc']['sats'] ?? 0, 'btc'=>btc_amount($o['btc']['sats'] ?? 0)]); exit;
}
else foreach($PAGES_ALL as $pg) if($pg['slug'] === $path){ $page = $pg; $view = 'page'; break; }

if($view === 'sitemap'){
  header('Content-Type: application/xml; charset=utf-8');
  echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
  $urls = ['', 'shop', 'blog'];
  foreach($PRODUCTS as $p) $urls[] = 'product/'.$p['id'];
  foreach($PAGES_ALL as $pg) $urls[] = $pg['slug'];
  $mod = date('Y-m-d', @filemtime(data_file('store')) ?: time());
  foreach($urls as $u) echo '  <url><loc>'.h(abs_link($u)).'</loc><lastmod>'.$mod.'</lastmod><priority>'.($u === '' ? '1.0' : (strpos($u, 'product/') === 0 || in_array($u, ['shop','flavors','editions','verify'], true) ? '0.9' : '0.7')).'</priority></url>'."\n";
  echo '</urlset>'; exit;
}

if($view === 'notfound') http_response_code(404);
if($view === 'checkout' && !cart_lines()){ go('cart'); }
if($view === 'checkout' && empty($_SESSION['co_token'])){ $_SESSION['co_token'] = bin2hex(random_bytes(16)); $_SESSION['co_time'] = time(); }
if($view === 'order'){
  if(!empty($order['btc'])){ $ch = btc_sync($order); if(btc_quote($order)) $ch = true; if($ch) order_save($order); }
  header('Cache-Control: no-store'); header('X-Robots-Tag: noindex');
}
if(in_array($view, ['cart','checkout'], true)) header('Cache-Control: no-store');

/* ---------------- meta ---------------- */
$meta_title = $CONFIG['brand']; $meta_desc = ''; $canon = ''; $schema = ''; $noindex = in_array($view, ['cart','checkout','order','notfound'], true);
switch($view){
  case 'home':    $meta_title = $HOME['seo_title']; $meta_desc = $HOME['seo_desc']; $canon = abs_link(''); $schema = $HOME['schema']; break;
  case 'shop':    $meta_title = 'Shop All Editions | '.$CONFIG['brand']; $meta_desc = $HOME['seo_desc']; $canon = abs_link('shop'); break;
  case 'blog':    $meta_title = 'Guides & Reviews | '.$CONFIG['brand']; $meta_desc = 'Guides, reviews and buyer checks for Whole Melt Extracts Dual Chamber, V6, V7 and 2G disposables.'; $canon = abs_link('blog'); break;
  case 'cart':    $meta_title = 'Your Cart | '.$CONFIG['brand']; break;
  case 'checkout':$meta_title = 'Secure Checkout | '.$CONFIG['brand']; break;
  case 'order':   $meta_title = 'Order '.$order['ref'].' | '.$CONFIG['brand']; break;
  case 'notfound':$meta_title = 'Page not found | '.$CONFIG['brand']; break;
  case 'product':
    $meta_title = ($product['seo_title'] ?: $product['name'].' | '.$CONFIG['brand']);
    $meta_desc = $product['seo_desc'] ?: plain_text($product['specs']);
    $canon = abs_link('product/'.$product['id']);
    $ph = photos($product['id']);
    $schema = json_encode(['@context'=>'https://schema.org', '@type'=>'Product', 'name'=>$product['name'], 'description'=>$meta_desc, 'url'=>$canon,
      'brand'=>['@type'=>'Brand', 'name'=>$CONFIG['brand']]] + ($ph ? ['image'=>array_map(fn($x)=>rtrim($CONFIG['domain'], '/').'/'.$x, $ph)] : (is_file(FK_ROOT.'/assets/og.jpg') ? ['image'=>[rtrim($CONFIG['domain'], '/').'/assets/og.jpg']] : []))
      + ((float)$product['price'] > 0 ? ['offers'=>['@type'=>'Offer', 'url'=>$canon, 'priceCurrency'=>'USD', 'price'=>number_format((float)$product['price'], 2, '.', ''),
        'availability'=>'https://schema.org/'.($product['status'] === 'soldout' ? 'OutOfStock' : ($product['status'] === 'preorder' ? 'PreOrder' : 'InStock')),
        'itemCondition'=>'https://schema.org/NewCondition']] : []), JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
    break;
  case 'page':
    $meta_title = $page['seo_title'] ?: $page['title'].' | '.$CONFIG['brand'];
    $meta_desc = $page['seo_desc'] ?: plain_text($page['body']);
    $canon = abs_link($page['slug']);
    $schema = trim($page['schema'] ?? '');
    if($schema === '' && $page['kind'] === 'blog')
      $schema = json_encode(['@context'=>'https://schema.org', '@type'=>'Article', 'headline'=>$page['title'], 'description'=>$meta_desc, 'mainEntityOfPage'=>$canon,
        'datePublished'=>$page['date'] ?? '', 'author'=>['@type'=>'Organization', 'name'=>$CONFIG['brand']], 'publisher'=>['@type'=>'Organization', 'name'=>$CONFIG['brand']]],
        JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
    break;
}
/* breadcrumbs for Google (BreadcrumbList), next to the page's own JSON-LD */
$crumbs = [];
if($view === 'product') $crumbs = [['Home', ''], ['Shop', 'shop'], [$product['short'] ?: $product['name'], 'product/'.$product['id']]];
elseif($view === 'page') $crumbs = $page['kind'] === 'blog' ? [['Home', ''], ['Guides', 'blog'], [$page['title'], $page['slug']]] : [['Home', ''], [$page['title'], $page['slug']]];
elseif($view === 'shop' || $view === 'blog') $crumbs = [['Home', ''], [$view === 'shop' ? 'Shop' : 'Guides', $view]];
$crumb_schema = $crumbs ? json_encode(['@context'=>'https://schema.org', '@type'=>'BreadcrumbList', 'itemListElement'=>array_map(fn($c, $i)=>['@type'=>'ListItem', 'position'=>$i + 1,
  'name'=>str_replace('`', '', $c[0]), 'item'=>abs_link($c[1])], $crumbs, array_keys($crumbs))], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) : '';
$og_image = is_file(FK_ROOT.'/assets/og.jpg') ? rtrim($CONFIG['domain'], '/').'/assets/og.jpg' : '';
if($view === 'product' && ($ph = photos($product['id']))) $og_image = rtrim($CONFIG['domain'], '/').'/'.$ph[0];
$flashes = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
$asset = fn($f)=>$BASE.$f.'?v='.@filemtime(FK_ROOT.'/'.$f);

/* ---------------- partials ---------------- */
function logo_html(){ global $CONFIG; ?>
  <span class="logo-mark"><svg viewBox="0 0 24 24" fill="url(#eMetalV)"><use href="#drop"/></svg></span>
  <span class="logo-word"><b class="gold-text"><?= h($CONFIG['logo_top']) ?></b><small><?= h($CONFIG['logo_sub']) ?></small></span>
<?php }

function product_visual($p, $class=''){
  $ph = photos($p['id']);
  if($ph) return '<img src="'.h($GLOBALS['BASE'].$ph[0]).'?v='.@filemtime(FK_ROOT.'/'.$ph[0]).'" alt="'.h($p['name']).'" loading="lazy">';
  return svg_device($p['render'] ?: 'dual', $class);
}
function badge($p){ return $p['badge'] !== '' ? '<span class="badge'.($p['badge_style'] !== 'green' ? ' '.h($p['badge_style']) : '').'">'.h($p['badge']).'</span>' : ''; }
function price_html($p, $small=''){
  if((float)$p['price'] <= 0) return '<div class="price on-request">'.h($p['price_note'] ?: 'Price on request').'</div>';
  return '<div class="price">'.usd($p['price']).((float)$p['compare_price'] > (float)$p['price'] ? '<span class="compare">'.usd($p['compare_price']).'</span>' : '')
        .($small !== '' ? '<small>'.h($small).'</small>' : '').'</div>';
}
function stock_html($p){ return '<span class="stock '.h($p['status']).'"><i></i>'.h(PRODUCT_STATUSES[$p['status']] ?? '').'</span>'; }

function product_card($p){ $url = link_to('product/'.$p['id']); ?>
  <article class="pcard panel reveal">
    <a class="pc-stage <?= h($p['render']) ?>" href="<?= h($url) ?>" aria-label="<?= h($p['name']) ?>"><span class="stage-floor"></span><?= badge($p) ?>
      <?= photos($p['id']) ? product_visual($p) : device3d($p['render'] ?: 'dual', 'still', 10) ?></a>
    <div class="pc-body">
      <?php if($p['edition'] !== ''): ?><span class="ed-num"><?= h($p['edition']) ?></span><?php endif; ?>
      <h3><a href="<?= h($url) ?>"><?= h($p['name']) ?></a></h3>
      <?= str_replace('<ul>', '<ul class="specs">', md($p['specs'])) ?>
      <div class="price-row">
        <?= price_html($p, (float)$p['price'] > 0 ? $p['price_note'] : '') ?>
        <a class="btn btn-gold btn-sm" href="<?= h($url) ?>"><?= h($p['cta'] ?: 'Shop Now') ?></a>
      </div>
    </div>
  </article>
<?php }

function site_header(){ global $CONFIG, $path; $n = cart_count(); ?>
<a class="skip" href="#main">Skip to content</a>
<?php if(array_filter($CONFIG['announce'])): ?>
<div class="announce"><div class="wrap"><?php foreach(array_filter($CONFIG['announce']) as $a): ?><span><i></i><?= h($a) ?></span><?php endforeach; ?></div></div>
<?php endif; ?>
<header class="site">
  <div class="wrap">
    <a class="logo" href="<?= h(link_to('')) ?>" aria-label="<?= h($CONFIG['brand']) ?> — home"><?php logo_html(); ?></a>
    <nav class="main" aria-label="Main">
      <?php foreach($CONFIG['nav'] as [$label, $href]): $u = local_href($href); ?>
        <a href="<?= h($u) ?>"<?= trim($href, '/') === $path ? ' aria-current="page"' : '' ?>><?= h($label) ?></a>
      <?php endforeach; ?>
    </nav>
    <div class="head-cta">
      <a class="icon-btn" href="<?= h(link_to('cart')) ?>" aria-label="Cart, <?= $n ?> item<?= $n === 1 ? '' : 's' ?>"><?= icon('cart') ?><?php if($n): ?><em><?= $n ?></em><?php endif; ?></a>
      <a class="btn btn-gold" href="<?= h(link_to('shop')) ?>">Shop Now</a>
      <button class="icon-btn nav-toggle" type="button" aria-label="Menu" aria-expanded="false"><?= icon('menu') ?></button>
    </div>
  </div>
</header>
<?php }

function site_footer(){ global $CONFIG; ?>
<footer class="site-footer">
  <div class="footer-container">
    <div class="footer-brand">
      <a class="logo" href="<?= h(link_to('')) ?>"><?php logo_html(); ?></a>
      <p><?= h($CONFIG['footer_tagline']) ?></p>
      <a class="btn btn-gold btn-sm" href="<?= h(link_to('shop')) ?>">Shop Now</a>
    </div>
    <?php foreach($CONFIG['footer_cols'] as $col): ?>
    <div class="footer-column">
      <h4><?= h($col['title']) ?></h4>
      <ul><?php foreach($col['links'] as [$label, $href]): ?><li><a href="<?= h(local_href($href)) ?>"><?= h($label) ?></a></li><?php endforeach; ?></ul>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="footer-disclaimer">
    <p><?= rich($CONFIG['footer_disclaimer']) ?></p>
    <?php if(trim($CONFIG['independent_notice']) !== ''): ?><p class="notice-indep"><?= rich($CONFIG['independent_notice']) ?></p><?php endif; ?>
  </div>
  <div class="footer-bottom"><span><?= h(str_replace('{year}', date('Y'), $CONFIG['copyright'])) ?></span><span><?= h($CONFIG['email']) ?></span></div>
  <div class="footer-giant" aria-hidden="true"><?= h($CONFIG['logo_top']) ?></div>
</footer>
<?php if(!empty($CONFIG['age_gate'])): ?>
<div class="age" id="age" role="dialog" aria-modal="true" aria-labelledby="ageTitle">
  <div class="card3d">
    <span class="logo-mark"><svg viewBox="0 0 24 24" fill="url(#eMetalV)"><use href="#drop"/></svg></span>
    <span class="eyebrow" style="justify-content:center">21+ Only</span>
    <h2 id="ageTitle"><?= h($CONFIG['age_title']) ?></h2>
    <p><?= h($CONFIG['age_text']) ?></p>
    <div class="row">
      <button class="btn btn-gold" id="ageYes" type="button"><?= h($CONFIG['age_yes']) ?></button>
      <a class="btn btn-dark" href="<?= h($CONFIG['age_no_url']) ?>" rel="nofollow"><?= h($CONFIG['age_no']) ?></a>
    </div>
  </div>
</div>
<?php endif; ?>
<?php }

function errors_box($errors){ if(!$errors) return; ?>
  <div class="errors" role="alert"><b>Please check:</b><ul><?php foreach($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div>
<?php }

/* ---------------- page ---------------- */
?><!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<script>document.documentElement.className+=' js'</script>
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($meta_title) ?></title>
<?php if($meta_desc !== ''): ?><meta name="description" content="<?= h($meta_desc) ?>"><?php endif; ?>
<?php if($canon !== ''): ?><link rel="canonical" href="<?= h($canon) ?>"><?php endif; ?>
<?php if($noindex): ?><meta name="robots" content="noindex, nofollow"><?php endif; ?>
<?php if(trim($CONFIG['gsc_verify']) !== ''): ?><meta name="google-site-verification" content="<?= h($CONFIG['gsc_verify']) ?>"><?php endif; ?>
<meta name="theme-color" content="#04100b">
<meta property="og:site_name" content="<?= h($CONFIG['brand']) ?>"><meta property="og:locale" content="en_US"><meta name="twitter:card" content="summary_large_image">
<?php if($og_image !== ''): ?><meta property="og:image" content="<?= h($og_image) ?>"><meta name="twitter:image" content="<?= h($og_image) ?>"><?php endif; ?>
<meta property="og:type" content="<?= $view === 'product' ? 'product' : ($view === 'page' && $page['kind'] === 'blog' ? 'article' : 'website') ?>"><meta property="og:title" content="<?= h($meta_title) ?>"><?php if($meta_desc !== ''): ?><meta property="og:description" content="<?= h($meta_desc) ?>"><?php endif; ?><?php if($canon !== ''): ?><meta property="og:url" content="<?= h($canon) ?>"><?php endif; ?>
<link rel="icon" href="<?= h($BASE) ?>assets/favicon.svg" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Inter:wght@400;500;600;700;800&family=Sora:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= h($asset('assets/site.css')) ?>">
<?php if($schema !== ''): ?><script type="application/ld+json">
<?= str_replace('</', '<\/', $schema) ?>

</script><?php endif; ?>
<?php if($crumb_schema !== ''): ?><script type="application/ld+json"><?= str_replace('</', '<\/', $crumb_schema) ?></script><?php endif; ?>
<?= $CONFIG['head_code'] ?>
</head>
<body>
<?php svg_defs(); site_header(); ?>
<?php foreach($flashes as [$t, $msg]): ?><div class="flash<?= $t === 'err' ? ' err' : '' ?>" role="status"><?= h($msg) ?></div><?php endforeach; ?>
<main id="main">
<?php
/* ======================= HOME ======================= */
if($view === 'home'):
  $feat = array_values(array_filter($PRODUCTS, fn($p)=>!empty($p['featured'])));
  $big = null; foreach($feat as $i=>$p) if(!empty($p['feature_big'])){ $big = $p; unset($feat[$i]); break; }
?>
<section class="hero" id="top">
  <div class="hero-bg" aria-hidden="true"><span class="beam"></span><span class="beam b2"></span><span class="floor-grid"></span></div>
  <div class="wrap hero-grid">
    <div class="hero-copy reveal">
      <span class="chip"><i></i><?= h($HOME['hero_eyebrow']) ?></span>
      <h1><?= gold_title($HOME['hero_title']) ?></h1>
      <div class="hero-text"><?= md($HOME['hero_text']) ?></div>
      <div class="hero-actions">
        <?php if($HOME['cta1'][0] !== ''): ?><a class="btn btn-gold btn-lg" href="<?= h(local_href($HOME['cta1'][1])) ?>"><?= h($HOME['cta1'][0]) ?> <?= icon('arrow') ?></a><?php endif; ?>
        <?php if($HOME['cta2'][0] !== ''): ?><a class="btn btn-glass btn-lg" href="<?= h(local_href($HOME['cta2'][1])) ?>"><?= h($HOME['cta2'][0]) ?></a><?php endif; ?>
      </div>
      <?php if($HOME['cta3'][0] !== ''): ?><a class="text-link" href="<?= h(local_href($HOME['cta3'][1])) ?>"><?= icon('shield') ?> <?= h($HOME['cta3'][0]) ?> <?= icon('arrow') ?></a><?php endif; ?>
    </div>
    <div class="showcase" data-viewer>
      <div class="halo" aria-hidden="true"></div>
      <div class="orbit" aria-hidden="true"></div>
      <div class="pedestal" aria-hidden="true"><span class="ped-side"></span><span class="ped-top"></span></div>
      <div class="dv dv-side" aria-hidden="true"><?= device3d('jar', '', 12) ?></div>
      <div class="dv dv-back" aria-hidden="true"><?= device3d('v7', '', 10) ?></div>
      <div class="dv dv-main" role="img" aria-label="3D view of the Whole Melt Dual Chamber 2G device"><?= device3d('dual', '', 24) ?></div>
      <?php foreach(array_slice($HOME['hero_tags'], 0, 3) as $i=>[$big_t, $small_t]): if($big_t === '') continue; ?>
        <div class="float-tag t<?= $i + 1 ?>"><b><?= h($big_t) ?></b><span><?= h($small_t) ?></span></div>
      <?php endforeach; ?>
      <span class="drag-hint" aria-hidden="true"><?= icon('arrow') ?> Drag to rotate</span>
    </div>
  </div>
  <?php if(array_filter(array_column($HOME['stats'], 0))): ?>
  <div class="wrap"><div class="stats reveal" style="--n:<?= count($HOME['stats']) ?>">
    <?php foreach($HOME['stats'] as [$a, $b]): ?><div><b><?= h($a) ?></b><span><?= h($b) ?></span></div><?php endforeach; ?>
  </div></div>
  <?php endif; ?>
</section>

<section class="block" id="why">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow"><?= h($HOME['why_eyebrow']) ?></span><h2><?= gold_title($HOME['why_title']) ?></h2></div>
    <div class="bento">
      <?php $icons = ['gem','chip','qr','truck','card','shield','lock','box']; foreach($HOME['why_items'] as $i=>[$t, $d]): ?>
      <article class="panel lift reveal"><div class="tile3d"><?= icon($icons[$i % count($icons)]) ?></div>
        <span class="idx"><?= sprintf('%02d', $i + 1) ?></span><h3><?= h(rtrim($t, ':')) ?></h3><p><?= rich($d) ?></p></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="block tight" id="what-is">
  <div class="wrap">
    <div class="answer panel reveal">
      <div class="coin" aria-hidden="true"><div class="coin-in">
        <svg viewBox="0 0 260 260"><defs><path id="circ" d="M130 130 m-104 0 a104 104 0 1 1 208 0 a104 104 0 1 1 -208 0"/></defs>
          <circle cx="130" cy="130" r="124" fill="url(#eMetalV)"/><circle cx="130" cy="130" r="116" fill="#04140c"/><circle cx="130" cy="130" r="86" fill="url(#ball)"/><circle cx="130" cy="130" r="86" fill="url(#ballSpec)" opacity=".6"/>
          <text font-family="Inter,sans-serif" font-weight="800" font-size="12.2" letter-spacing="4.6" fill="#8ff3c0"><textPath href="#circ">AUTHENTIC · WHOLE MELT EXTRACTS · LIVE DIAMOND ·</textPath></text>
          <use href="#drop" x="102" y="78" width="56" height="56" fill="#032514"/><text x="130" y="170" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-size="22" font-weight="800" letter-spacing="3" fill="#032514">WM</text></svg>
      </div></div>
      <div><span class="eyebrow"><?= h($HOME['what_eyebrow']) ?></span><h2><?= gold_title($HOME['what_title']) ?></h2><p class="lead"><?= rich($HOME['what_text']) ?></p></div>
    </div>
  </div>
</section>

<section class="block shade" id="editions">
  <div class="wrap">
    <div class="sec-head split reveal">
      <div><span class="eyebrow"><?= h($HOME['editions_eyebrow']) ?></span><h2><?= gold_title($HOME['editions_title']) ?></h2></div>
      <?php if($HOME['editions_button'][0] !== ''): ?><a class="btn btn-glass" href="<?= h(local_href($HOME['editions_button'][1])) ?>"><?= h($HOME['editions_button'][0]) ?> <?= icon('arrow') ?></a><?php endif; ?>
    </div>
    <?php if($big): ?>
    <article class="feature panel reveal">
      <a class="feature-stage <?= h($big['render']) ?>" href="<?= h(link_to('product/'.$big['id'])) ?>" aria-label="<?= h($big['name']) ?>">
        <span class="stage-floor"></span><?= photos($big['id']) ? product_visual($big) : device3d($big['render'], 'still', 16) ?></a>
      <div class="feature-body">
        <div class="meta-row"><?php if($big['edition'] !== ''): ?><span class="ed-num"><?= h($big['edition']) ?></span><?php endif; ?><?= badge($big) ?></div>
        <h3><a href="<?= h(link_to('product/'.$big['id'])) ?>"><?= h($big['name']) ?></a></h3>
        <?= str_replace('<ul>', '<ul class="specs">', md($big['specs'])) ?>
        <div class="price-row">
          <?= price_html($big, $big['price_note']) ?>
          <a class="btn btn-gold" href="<?= h(link_to('product/'.$big['id'])) ?>"><?= h($big['cta'] ?: 'Shop Now') ?> <?= icon('arrow') ?></a>
        </div>
      </div>
    </article>
    <?php endif; ?>
    <div class="card-grid"><?php foreach($feat as $p) product_card($p); ?></div>
  </div>
</section>

<section class="block" id="flavors">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow"><?= h($HOME['flavors_eyebrow']) ?></span><h2><?= gold_title($HOME['flavors_title']) ?></h2><?php if(trim($HOME['flavors_intro']) !== ''): ?><p class="lead"><?= rich($HOME['flavors_intro']) ?></p><?php endif; ?></div>
    <div class="flavor-grid">
      <?php $kinds = ['dual'=>'Dual Chamber Pairing', 'single'=>'V6 / V7 Single Tank', 'candy'=>'Candy Shop Exclusive'];
      foreach(array_filter($STORE['flavors'], fn($f)=>!empty($f['featured'])) as $f): $parts = flavor_parts($f['name']); $k = $f['kind'] ?? 'single'; ?>
      <article class="flv panel lift reveal flv-<?= h($k) ?>">
        <div class="flv-vis"><?= flavor_vials($f['name']) ?></div>
        <div class="flv-body">
          <span class="kind-chip"><?= h($kinds[$k] ?? '') ?></span>
          <h3><?php foreach($parts as $i=>[$nm, $st]): $sc = stripos($st, 'sativa') === 0 ? 's' : (stripos($st, 'indica') === 0 ? 'i' : 'h'); ?>
            <?= $i ? '<i class="x">×</i>' : '' ?><span class="flv-line"><?php if(count($parts) > 1): ?><em class="ab"><?= $i ? 'B' : 'A' ?></em><?php endif; ?><?= h($nm) ?><?php if($st !== ''): ?> <span class="strain <?= $sc ?>"><?= h($st) ?></span><?php endif; ?></span>
          <?php endforeach; ?></h3>
          <p><?= rich($f['desc']) ?></p>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if(trim($HOME['flavors_footer']) !== ''): ?><p class="after-note reveal"><?= rich($HOME['flavors_footer']) ?></p><?php endif; ?>
  </div>
</section>

<section class="block shade" id="pricing">
  <div class="wrap">
    <div class="sec-head reveal"><span class="eyebrow"><?= h($HOME['pricing_eyebrow']) ?></span><h2><?= gold_title($HOME['pricing_title']) ?></h2><?php if(trim($HOME['pricing_intro']) !== ''): ?><p class="lead"><?= rich($HOME['pricing_intro']) ?></p><?php endif; ?></div>
    <div class="ship-panel panel reveal">
      <div class="ship-intro"><div class="tile3d"><?= icon('truck') ?></div><h3><?= h(rtrim($HOME['ship_title'], ':')) ?></h3><p><?= rich($HOME['ship_text']) ?></p></div>
      <div class="ship-options" style="--n:<?= max(1, min(3, count($SHIP))) ?>">
        <?php $si = 0; foreach($SHIP as $m): $si++; ?>
        <div class="ship-opt<?= $si > 1 ? ' fast' : '' ?>">
          <div class="box3d" aria-hidden="true"><?= svg_box($si > 1) ?></div>
          <span class="badge<?= $si > 1 ? '' : ' dark' ?>"><?= $si > 1 ? 'Fastest' : 'Regular' ?></span>
          <h4><?= h($m['label']) ?></h4><div class="meta"><?= h($m['days']) ?></div>
          <div class="price"><?= '$'.rtrim(rtrim(number_format((float)$m['price'], 2), '0'), '.') ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
    <div class="trio">
      <?php $pi = ['card','shield','lock']; foreach($HOME['pricing_items'] as $i=>[$t, $d]): $age = preg_match('/^21\+/', $t); ?>
      <article class="panel lift reveal"><div class="tile3d<?= $age ? ' txt' : '' ?>"><?= $age ? '21+' : icon($pi[$i % 3]) ?></div>
        <h3><?= h(rtrim($t, ':')) ?></h3><p><?= rich($d) ?></p>
        <?php if($i === 0 && $PAYMENTS): ?><div class="pay-row"><?php foreach($PAYMENTS as $m): ?><span><?= h($m['label']) ?></span><?php endforeach; ?></div><?php endif; ?></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if(array_filter(array_column($HOME['faq_items'] ?? [], 0))): ?>
<section class="block" id="faq">
  <div class="wrap faq-wrap">
    <div class="sec-head reveal"><span class="eyebrow"><?= h($HOME['faq_eyebrow']) ?></span><h2><?= gold_title($HOME['faq_title']) ?></h2>
      <?php if(($HOME['faq_button'][0] ?? '') !== ''): ?><a class="btn btn-glass" href="<?= h(local_href($HOME['faq_button'][1])) ?>"><?= h($HOME['faq_button'][0]) ?> <?= icon('arrow') ?></a><?php endif; ?></div>
    <div class="faq-list">
      <?php foreach($HOME['faq_items'] as $i=>[$q, $a]): if($q === '') continue; ?>
      <details class="qa panel reveal"<?= $i ? '' : ' open' ?>><summary><h3><?= h($q) ?></h3><span class="pm" aria-hidden="true"></span></summary><div class="qa-a"><p><?= rich($a) ?></p></div></details>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php $posts = array_slice(array_values(array_filter($PAGES_ALL, fn($p)=>$p['kind'] === 'blog')), 0, max(0, (int)($HOME['guides_count'] ?? 6))); if($posts): ?>
<section class="block shade" id="guides">
  <div class="wrap">
    <div class="sec-head split reveal"><div><span class="eyebrow"><?= h($HOME['guides_eyebrow']) ?></span><h2><?= gold_title($HOME['guides_title']) ?></h2></div>
      <a class="btn btn-glass" href="<?= h(link_to('blog')) ?>">All Guides <?= icon('arrow') ?></a></div>
    <div class="post-grid home-posts">
      <?php foreach($posts as $pg): ?>
      <article class="post card3d tilt reveal"><span class="glare"></span><small>Buyer Guide</small>
        <h3><a href="<?= h(link_to($pg['slug'])) ?>"><?= h($pg['title']) ?></a></h3><p><?= h($pg['seo_desc'] ?: plain_text($pg['body'])) ?></p>
        <a class="more" href="<?= h(link_to($pg['slug'])) ?>">Read guide <?= icon('arrow') ?></a></article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php
/* ======================= SHOP ======================= */
elseif($view === 'shop'): ?>
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="<?= h(link_to('')) ?>">Home</a> / Shop</div>
  <span class="eyebrow"><?= h($HOME['editions_eyebrow']) ?></span>
  <h1><?= gold_title($HOME['editions_title']) ?></h1>
</div></section>
<section class="shop-wrap"><div class="wrap"><div class="shop-grid"><?php foreach($PRODUCTS as $p) product_card($p); ?></div></div></section>

<?php
/* ======================= PRODUCT ======================= */
elseif($view === 'product'): $p = $product; $ph = photos($p['id']); ?>
<div class="wrap">
  <div class="pdp">
    <div>
      <?php if($ph): ?>
        <div class="gallery">
          <div class="main"><img src="<?= h($BASE.$ph[0]) ?>" alt="<?= h($p['name']) ?>"></div>
          <?php if(count($ph) > 1): ?><div class="thumbs"><?php foreach($ph as $i=>$x): ?><button type="button" class="<?= $i ? '' : 'on' ?>" data-src="<?= h($BASE.$x) ?>" aria-label="Photo <?= $i + 1 ?>"><img src="<?= h($BASE.$x) ?>" alt=""></button><?php endforeach; ?></div><?php endif; ?>
        </div>
      <?php else: ?>
        <div class="pdp-visual showcase small" data-viewer><div class="halo" aria-hidden="true"></div><div class="pedestal" aria-hidden="true"><span class="ped-side"></span><span class="ped-top"></span></div>
          <div class="dv dv-main" role="img" aria-label="3D view of <?= h($p['name']) ?>"><?= device3d($p['render'] ?: 'dual', '', 24) ?></div><span class="drag-hint" aria-hidden="true"><?= icon('arrow') ?> Drag to rotate</span></div>
      <?php endif; ?>
    </div>
    <div>
      <div class="crumbs"><a href="<?= h(link_to('')) ?>">Home</a> / <a href="<?= h(link_to('shop')) ?>">Shop</a></div>
      <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap;margin-top:14px"><?= badge($p) ?><?= stock_html($p) ?></div>
      <h1><?= h($p['name']) ?></h1>
      <?= price_html($p) ?>
      <?php if($p['price_note'] !== '' && (float)$p['price'] > 0): ?><div class="price-note"><?= h($p['price_note']) ?></div><?php endif; ?>
      <?php if($p['breaks']): ?><div class="price-note" style="color:var(--gold-hi)"><?php foreach($p['breaks'] as [$q, $pr]): ?><?= (int)$q ?>+ units: <?= usd($pr) ?> each &nbsp; <?php endforeach; ?></div><?php endif; ?>

      <?php if(buyable($p)): ?>
      <form class="buy card3d" method="post" action="<?= h(link_to('product/'.$p['id'])) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($p['id']) ?>"><input type="hidden" name="back" value="product/<?= h($p['id']) ?>">
        <?php if($p['options']): ?>
        <label class="field"><span><?= h($p['options_label'] ?: 'Option') ?></span>
          <select name="option" required><option value="">Choose <?= h(strtolower($p['options_label'] ?: 'an option')) ?>…</option><?php foreach($p['options'] as $o): [$ol, $op] = opt_split($o); ?><option value="<?= h($ol) ?>"><?= h($ol) ?><?= $op !== null ? ' — '.usd($op) : '' ?></option><?php endforeach; ?></select></label>
        <?php endif; ?>
        <div class="buy-row">
          <div class="field" style="margin:0"><span>Quantity</span>
            <div class="qty"><button type="button" data-step="-1" aria-label="Less">−</button><input type="number" name="qty" value="1" min="1" max="<?= max_qty() ?>" aria-label="Quantity"><button type="button" data-step="1" aria-label="More">+</button></div></div>
          <button class="btn btn-gold" type="submit"><?= icon('cart') ?> Add to Cart</button>
        </div>
      </form>
      <?php else: ?>
      <div class="buy card3d"><p style="color:var(--muted);margin-bottom:16px"><?= $p['status'] === 'soldout' ? 'This edition is sold out right now.' : 'Contact us for current pricing and availability on this edition.' ?></p>
        <a class="btn btn-dark" href="<?= h(link_to('contact')) ?>">Contact Support &amp; Wholesale</a></div>
      <?php endif; ?>

      <div class="assure">
        <?php if($SHIP): $cheap = min(array_map(fn($m)=>(float)$m['price'], $SHIP)); ?><div><?= icon('truck') ?> Discreet tracked U.S. shipping from <?= usd($cheap) ?></div><?php endif; ?>
        <div><?= icon('shield') ?> 14-day hardware defect guarantee</div>
        <div><?= icon('qr') ?> Factory-sealed with first-time QR verification</div>
        <div><?= icon('lock') ?> Secure checkout · no card details stored</div>
      </div>
      <div style="margin-top:30px"><?= str_replace('<ul>', '<ul class="specs">', md($p['specs'])) ?></div>
      <?php if(trim($p['desc']) !== ''): ?><div class="prose pdp-desc"><?= md($p['desc']) ?></div><?php endif; ?>
    </div>
  </div>
  <?php $more = array_filter($PRODUCTS, fn($x)=>$x['id'] !== $p['id']); if($more): ?>
  <section style="padding:10px 0 100px"><div class="sec-head"><div><span class="eyebrow">More Editions</span><h2>Shop the <span class="gold-text">Lineup</span></h2></div></div>
    <div class="shop-grid"><?php foreach(array_slice($more, 0, 3) as $x) product_card($x); ?></div></section>
  <?php endif; ?>
</div>

<?php
/* ======================= CART ======================= */
elseif($view === 'cart'): $lines = cart_lines(); ?>
<section class="page-hero"><div class="wrap"><span class="eyebrow">Your Order</span><h1>Your <span class="gold-text">Cart</span></h1></div></section>
<section class="shop-wrap"><div class="wrap">
<?php if(!$lines): ?>
  <div class="empty card3d"><h2>Your cart is empty</h2><p>Browse the newest editions and pick your flavors.</p><a class="btn btn-gold" href="<?= h(link_to('shop')) ?>">Shop Ace Ultra Premium <?= icon('arrow') ?></a></div>
<?php else: ?>
  <div class="cart-grid">
    <form method="post" action="<?= h(link_to('cart')) ?>" id="cartForm">
      <?= csrf_field() ?><input type="hidden" name="action" value="cart_update"><input type="hidden" name="back" value="cart">
      <?php foreach($lines as $l): $p = $l['p']; ?>
      <div class="cart-line card3d">
        <a class="cart-thumb" href="<?= h(link_to('product/'.$p['id'])) ?>"><?= product_visual($p, '') ?></a>
        <div>
          <h3><a href="<?= h(link_to('product/'.$p['id'])) ?>"><?= h($p['short'] ?: $p['name']) ?></a></h3>
          <?php if($l['option'] !== ''): ?><div class="opt"><?= h($p['options_label'] ?: 'Option') ?>: <?= h($l['option']) ?></div><?php endif; ?>
          <div class="unit"><?= usd($l['unit']) ?> each</div>
        </div>
        <div class="right">
          <div class="qty"><button type="button" data-step="-1" aria-label="Less">−</button><input type="number" name="qty[<?= h($l['key']) ?>]" value="<?= $l['qty'] ?>" min="0" max="<?= max_qty() ?>" aria-label="Quantity"><button type="button" data-step="1" aria-label="More">+</button></div>
          <div class="line-total"><?= usd($l['total']) ?></div>
          <button class="linkbtn" type="submit" form="rm-<?= md5($l['key']) ?>">Remove</button>
        </div>
      </div>
      <?php endforeach; ?>
      <button class="btn btn-dark btn-sm" type="submit">Update cart</button>
    </form>
    <?php foreach($lines as $l): ?><form id="rm-<?= md5($l['key']) ?>" method="post" action="<?= h(link_to('cart')) ?>" hidden><?= csrf_field() ?><input type="hidden" name="action" value="cart_remove"><input type="hidden" name="key" value="<?= h($l['key']) ?>"><input type="hidden" name="back" value="cart"></form><?php endforeach; ?>
    <aside class="summary card3d">
      <h2>Order Summary</h2>
      <div class="sum-row"><span>Subtotal (<?= cart_count() ?> item<?= cart_count() === 1 ? '' : 's' ?>)</span><b><?= usd(cart_total()) ?></b></div>
      <div class="sum-row"><span>Shipping</span><span><?= $SHIP ? 'From '.usd(min(array_map(fn($m)=>(float)$m['price'], $SHIP))) : '—' ?></span></div>
      <div class="sum-row total"><span>Estimated total</span><b><?= usd(cart_total() + ($SHIP ? min(array_map(fn($m)=>(float)$m['price'], $SHIP)) : 0)) ?></b></div>
      <a class="btn btn-gold btn-block" href="<?= h(link_to('checkout')) ?>" style="margin-top:18px"><?= icon('lock') ?> Secure Checkout</a>
      <div class="secure"><?= icon('shield') ?> <span><?= h($CONFIG['checkout_note']) ?></span></div>
    </aside>
  </div>
<?php endif; ?>
</div></section>

<?php
/* ======================= CHECKOUT ======================= */
elseif($view === 'checkout'): $lines = cart_lines(); $goods = cart_total(); $f = $form + ['ship'=>array_key_first($SHIP), 'state'=>'']; ?>
<section class="page-hero"><div class="wrap"><span class="eyebrow"><?= icon('lock') ?> Secure Checkout</span><h1>Complete Your <span class="gold-text">Order</span></h1>
  <p class="lead">No account needed. Payment instructions arrive by email and text the moment you place your order.</p></div></section>
<section class="shop-wrap"><div class="wrap">
  <form method="post" action="<?= h(link_to('checkout')) ?>" id="checkout" class="co-grid" data-goods="<?= h($goods) ?>" data-free="<?= h((float)($STORE['shipping']['free_over'] ?? 0)) ?>" novalidate>
    <div>
      <?php errors_box($errors); ?>
      <?= csrf_field() ?><input type="hidden" name="action" value="order"><input type="hidden" name="back" value="checkout">
      <input type="hidden" name="token" value="<?= h($_SESSION['co_token'] ?? '') ?>">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

      <div class="co-section card3d">
        <h2><span class="step">1</span> Contact</h2>
        <p class="sub">Your payment instructions, receipt and tracking are sent here.</p>
        <label class="field"><span>Full name</span><input type="text" name="name" value="<?= h($f['name'] ?? '') ?>" autocomplete="name" required maxlength="160"></label>
        <div class="grid2">
          <label class="field"><span>Email</span><input type="email" name="email" value="<?= h($f['email'] ?? '') ?>" autocomplete="email" required maxlength="160"></label>
          <label class="field"><span>Mobile phone</span><input type="tel" name="phone" value="<?= h($f['phone'] ?? '') ?>" autocomplete="tel" placeholder="(555) 555-5555" required maxlength="30"></label>
        </div>
      </div>

      <div class="co-section card3d">
        <h2><span class="step">2</span> Shipping address</h2>
        <p class="sub">We ship within the United States only, in plain, unmarked, odor-proof packaging.</p>
        <label class="field"><span>Street address</span><input type="text" name="address1" value="<?= h($f['address1'] ?? '') ?>" autocomplete="address-line1" required maxlength="160"></label>
        <label class="field"><span>Apartment, suite, etc. (optional)</span><input type="text" name="address2" value="<?= h($f['address2'] ?? '') ?>" autocomplete="address-line2" maxlength="160"></label>
        <div class="grid3">
          <label class="field"><span>City</span><input type="text" name="city" value="<?= h($f['city'] ?? '') ?>" autocomplete="address-level2" required maxlength="80"></label>
          <label class="field"><span>State</span><select name="state" autocomplete="address-level1" required><option value="">State…</option>
            <?php foreach(US_STATES as $code=>$st): if(in_array($code, (array)$CONFIG['blocked_states'], true)) continue; ?><option value="<?= $code ?>"<?= $f['state'] === $code ? ' selected' : '' ?>><?= h($st) ?></option><?php endforeach; ?></select></label>
          <label class="field"><span>ZIP code</span><input type="text" name="zip" value="<?= h($f['zip'] ?? '') ?>" autocomplete="postal-code" inputmode="numeric" pattern="\d{5}(-\d{4})?" required maxlength="10"></label>
        </div>
      </div>

      <div class="co-section card3d">
        <h2><span class="step">3</span> Delivery</h2>
        <p class="sub">Every order ships in smell-proof barrier pouches inside plain, unmarked boxes.</p>
        <div class="choices">
          <?php foreach($SHIP as $k=>$m): $pr = ship_price($k, $goods); ?>
          <label class="choice"><input type="radio" name="ship" value="<?= h($k) ?>" data-price="<?= h($m['price']) ?>"<?= $f['ship'] === $k ? ' checked' : '' ?>><span class="dot"></span>
            <span><b><?= h($m['label']) ?></b><small><?= h($m['days']) ?><?= $m['note'] !== '' ? ' · '.h($m['note']) : '' ?></small></span><span class="amt"><?= $pr > 0 ? usd($pr) : 'Free' ?></span></label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="co-section card3d">
        <h2><span class="step">4</span> Payment method</h2>
        <p class="sub"><?= h($CONFIG['checkout_note']) ?></p>
        <?php if(!$PAYMENTS): ?><div class="errors">Payments aren’t set up yet. Please email <?= h($CONFIG['email']) ?> to order.</div><?php endif; ?>
        <div class="choices">
          <?php foreach($PAYMENTS as $k=>$m): ?>
          <label class="choice"><input type="radio" name="payment" value="<?= h($k) ?>"<?= ($f['payment'] ?? '') === $k ? ' checked' : '' ?>><span class="dot"></span>
            <span><b><?= h($m['label']) ?></b><small><?= $m['type'] === 'bitcoin' ? 'Pay on your order page — detected automatically' : ($m['type'] === 'crypto' ? 'Wallet address sent instantly by email & text' : 'Instructions sent instantly by email & text') ?></small></span><span></span></label>
          <?php endforeach; ?>
        </div>
        <label class="field"><span>Order notes (optional)</span><textarea name="notes" maxlength="1000" rows="3"><?= h($f['notes'] ?? '') ?></textarea></label>
      </div>
    </div>

    <aside class="summary card3d">
      <h2>Order Summary</h2>
      <div class="sum-items"><?php foreach($lines as $l): ?><div class="sum-item"><span><?= $l['qty'] ?> × <?= h($l['p']['short'] ?: $l['p']['name']) ?><?= $l['option'] !== '' ? '<br><small>'.h($l['option']).'</small>' : '' ?></span><b><?= usd($l['total']) ?></b></div><?php endforeach; ?></div>
      <div class="sum-row"><span>Subtotal</span><b><?= usd($goods) ?></b></div>
      <div class="sum-row"><span>Shipping</span><b id="sumShip">—</b></div>
      <div class="sum-row total"><span>Total</span><b id="sumTotal"><?= usd($goods) ?></b></div>
      <div style="margin-top:20px">
        <label class="check"><input type="checkbox" name="age21" value="1"<?= !empty($_POST['age21']) ? ' checked' : '' ?> required> <span>I confirm I am <b>21 years of age or older</b>.</span></label>
        <label class="check"><input type="checkbox" name="agree" value="1"<?= !empty($_POST['agree']) ? ' checked' : '' ?> required> <span>I accept the <a class="link" href="<?= h(link_to('terms')) ?>" target="_blank">Terms of Service</a> and the <a class="link" href="<?= h(link_to('shipping-returns')) ?>" target="_blank">Shipping &amp; Returns</a> policy.</span></label>
      </div>
      <button class="btn btn-gold btn-block" type="submit"<?= $PAYMENTS && $SHIP ? '' : ' disabled' ?>><?= icon('lock') ?> Place Secure Order</button>
      <div class="secure"><?= icon('lock') ?> <span>Encrypted checkout. We never ask for or store card or bank details.</span></div>
    </aside>
  </form>
</div></section>

<?php
/* ======================= ORDER ======================= */
elseif($view === 'order'): $o = $order; $k = (string)$_GET['k'];
  $m = null; foreach($STORE['payments'] as $x) if($x['key'] === $o['payment']) $m = $x;
  $st = $o['status']; $done = ['new'=>1, 'reported'=>1, 'paid'=>2, 'shipped'=>3, 'cancelled'=>0][$st] ?? 1;
?>
<section class="page-hero"><div class="wrap">
  <span class="eyebrow"><?= !empty($_GET['new']) ? 'Thank you — order placed' : 'Your order' ?></span>
  <h1>Order <span class="gold-text"><?= h($o['ref']) ?></span></h1>
  <span class="status-pill <?= h($st) ?>"><i></i><?= h(ORDER_STATUSES[$st] ?? $st) ?></span>
  <?php if($st !== 'cancelled'): ?>
  <div class="steps-line"><div class="on">Order placed</div><div class="<?= $done >= 2 ? 'on' : '' ?>">Payment verified</div><div class="<?= $done >= 3 ? 'on' : '' ?>">Shipped</div></div>
  <?php endif; ?>
</div></section>
<section class="shop-wrap"><div class="wrap">
  <?php if(in_array($st, ['new','reported'], true)): ?>
  <div class="pay-box card3d">
    <span class="eyebrow">How to pay · <?= h($o['payment_label']) ?></span>
    <?php if(!empty($o['btc'])): $b = $o['btc']; $bs = btc_state($o); ?>
      <h2>Pay with Bitcoin</h2>
      <div class="pay-cols" data-btc-status="<?= h(link_to('order-status', ['ref'=>$o['ref'], 'k'=>$k])) ?>" data-state="<?= h($bs) ?>">
        <div>
          <p style="color:var(--muted)">Status: <b style="color:var(--gold-hi)"><?= h(btc_state_label($bs)) ?></b></p>
          <?php if(!empty($b['sats'])): ?>
          <div class="pay-amount"><div class="price gold-text"><span id="btcAmt"><?= btc_amount($b['sats']) ?></span> BTC</div><button class="copy" type="button" data-copy="<?= btc_amount($b['sats']) ?>"><?= icon('copy') ?> Copy amount</button></div>
          <p style="color:var(--dim);font-size:13.5px">= <?= usd($o['total_usd']) ?> · amount held until <?= gmdate('H:i', $b['expires']) ?> UTC, then renewed at the current rate</p>
          <?php else: ?><p style="color:var(--muted)">The Bitcoin price is being fetched — refresh in a moment to see your amount.</p><?php endif; ?>
          <div class="handle"><code><?= h($b['address']) ?></code><button class="copy" type="button" data-copy="<?= h($b['address']) ?>"><?= icon('copy') ?> Copy address</button></div>
          <p style="color:var(--muted);font-size:14px;margin-top:12px">Your payment is detected automatically. This page updates by itself; we also email you a receipt.</p>
        </div>
        <?php if(!empty($b['sats'])): ?><div><div class="qr" data-qr="<?= h(btc_uri($o)) ?>"></div><div class="qr-cap">Scan with your wallet</div></div><?php endif; ?>
      </div>
    <?php elseif($m): $link = pay_link($m); $handle = trim($o['payment_handle'] ?? $m['handle']); ?>
      <h2>Send <?= usd($o['total_usd']) ?> by <?= h($o['payment_label']) ?></h2>
      <div class="pay-cols">
        <div>
          <div class="pay-amount"><div class="price gold-text"><?= usd($o['total_usd']) ?></div><button class="copy" type="button" data-copy="<?= number_format((float)$o['total_usd'], 2, '.', '') ?>"><?= icon('copy') ?> Copy amount</button></div>
          <?php if($handle !== ''): ?><div class="handle"><span class="legend" style="width:100%"><?= h($m['handle_label'] ?: 'Send to') ?></span><code><?= h($handle) ?></code><button class="copy" type="button" data-copy="<?= h($handle) ?>"><?= icon('copy') ?> Copy</button></div><?php endif; ?>
          <div class="handle"><span class="legend" style="width:100%">Payment note / memo</span><code><?= h($o['ref']) ?></code><button class="copy" type="button" data-copy="<?= h($o['ref']) ?>"><?= icon('copy') ?> Copy</button></div>
          <ol class="pay-steps"><?php foreach(preg_split('/\r?\n/', trim($o['instructions'] ?? pay_instructions($o, $m))) as $i=>$line): if(trim($line) === '') continue; ?><li><span><?= $i + 1 ?></span><div><?= h($line) ?></div></li><?php endforeach; ?></ol>
          <?php if($link): ?><a class="btn btn-gold btn-sm" href="<?= h($link) ?>" rel="noopener" target="_blank">Open <?= h($o['payment_label']) ?> <?= icon('arrow') ?></a><?php endif; ?>
          <p style="color:var(--dim);font-size:13.5px;margin-top:16px">Your order is reserved for <?= (int)$CONFIG['hold_hours'] ?> hours while we wait for payment.</p>
        </div>
        <?php if($m['type'] === 'crypto' || $link): ?><div><div class="qr" data-qr="<?= h($m['type'] === 'crypto' ? $handle : $link) ?>"></div><div class="qr-cap"><?= $m['type'] === 'crypto' ? 'Wallet address' : 'Scan to open '.h($o['payment_label']) ?></div></div><?php endif; ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if(empty($o['btc'])): ?>
  <div class="co-section card3d">
    <h2><?= $st === 'reported' ? 'Payment details received' : 'Already paid? Tell us' ?></h2>
    <?php if($st === 'reported'): ?>
      <p class="sub">Thanks — we’re verifying your payment and will confirm by email and text. Your note: “<?= h($o['payment_note'] ?? '') ?>”</p>
    <?php else: ?>
      <p class="sub">Paste the transaction ID, or the name / tag you paid from, so we can match your payment fast. You can also reply to your confirmation email with a screenshot.</p>
      <form method="post" action="<?= h(link_to('order/'.$o['ref'], ['k'=>$k])) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="pay_report"><input type="hidden" name="ref" value="<?= h($o['ref']) ?>"><input type="hidden" name="k" value="<?= h($k) ?>">
        <label class="field"><span>Payment details</span><textarea name="note" maxlength="600" rows="3" placeholder="e.g. Paid from $JaneDoe at 3:42 PM, or the crypto transaction hash"></textarea></label>
        <button class="btn btn-gold btn-sm" type="submit">Send payment details</button>
      </form>
    <?php endif; ?>
  </div>
  <?php endif; ?>
  <?php elseif($st === 'shipped' && !empty($o['tracking']['number'])): $tu = tracking_url($o['tracking']['carrier'], $o['tracking']['number']); ?>
  <div class="pay-box card3d"><span class="eyebrow">On its way</span><h2>Shipped with <?= h(CARRIERS[$o['tracking']['carrier']][0] ?? 'carrier') ?></h2>
    <div class="handle"><code><?= h($o['tracking']['number']) ?></code><?php if($tu): ?><a class="btn btn-gold btn-sm" href="<?= h($tu) ?>" target="_blank" rel="noopener">Track package <?= icon('arrow') ?></a><?php endif; ?></div></div>
  <?php elseif($st === 'paid'): ?>
  <div class="pay-box card3d"><span class="eyebrow">Payment verified</span><h2>Thank you — we’re packing your order</h2><p style="color:var(--muted)">You’ll get your tracking number by email<?= sms_ready() ? ' and text' : '' ?> as soon as it ships.</p></div>
  <?php endif; ?>

  <div class="info-grid">
    <div class="card3d"><h3>Items</h3>
      <?php foreach($o['lines'] as $l): ?><div class="sum-item"><span><?= (int)$l['qty'] ?> × <?= h($l['name']) ?><?= $l['option'] !== '' ? ' — '.h($l['option']) : '' ?></span><b><?= usd($l['total']) ?></b></div><?php endforeach; ?>
      <div class="sum-row"><span>Shipping (<?= h($o['ship_label']) ?>)</span><b><?= $o['shipping_usd'] > 0 ? usd($o['shipping_usd']) : 'Free' ?></b></div>
      <div class="sum-row total"><span>Total</span><b><?= usd($o['total_usd']) ?></b></div>
    </div>
    <div class="card3d"><h3>Shipping to</h3>
      <p><?= empty($o['purged']) ? h($o['name']).'<br>'.h($o['address1']).($o['address2'] !== '' ? '<br>'.h($o['address2']) : '').'<br>'.h($o['city']).', '.h($o['state']).' '.h($o['zip']) : 'Details erased under our privacy policy.' ?></p>
      <h3 style="margin-top:22px">Questions?</h3><p>Email <a class="link" href="mailto:<?= h($CONFIG['email']) ?>?subject=<?= rawurlencode('Order '.$o['ref']) ?>"><?= h($CONFIG['email']) ?></a> with your order number.<br><small style="color:var(--dim)"><?= h($CONFIG['support_hours']) ?></small></p>
    </div>
  </div>
</div></section>
<?php if(!empty($o['btc']) || ($m && ($m['type'] === 'crypto' || pay_link($m)))): ?><script src="<?= h($asset('assets/qrcode.min.js')) ?>" defer></script><?php endif; ?>

<?php
/* ======================= BLOG INDEX ======================= */
elseif($view === 'blog'): $posts = array_filter($PAGES_ALL, fn($p)=>$p['kind'] === 'blog'); ?>
<section class="page-hero"><div class="wrap"><span class="eyebrow">Guides &amp; Reviews</span><h1>Guides &amp; <span class="gold-text">Reviews</span></h1></div></section>
<div class="wrap"><div class="post-grid">
  <?php foreach($posts as $pg): ?>
  <article class="post card3d tilt reveal"><span class="glare"></span><small><?= h(date('F j, Y', strtotime($pg['date'] ?: 'now'))) ?></small>
    <h2><a href="<?= h(link_to($pg['slug'])) ?>"><?= h($pg['title']) ?></a></h2><p><?= h($pg['seo_desc'] ?: plain_text($pg['body'])) ?></p>
    <a class="more" href="<?= h(link_to($pg['slug'])) ?>">Read guide <?= icon('arrow') ?></a></article>
  <?php endforeach; ?>
</div></div>

<?php
/* ======================= CONTENT PAGE ======================= */
elseif($view === 'page'): $pg = $page; $isblog = $pg['kind'] === 'blog'; ?>
<section class="page-hero"><div class="wrap">
  <div class="crumbs"><a href="<?= h(link_to('')) ?>">Home</a> / <?= $isblog ? '<a href="'.h(link_to('blog')).'">Guides</a> / ' : '' ?><?= h(mb_strimwidth($pg['title'], 0, 60, '…')) ?></div>
  <span class="eyebrow"><?= $isblog ? h(date('F j, Y', strtotime($pg['date'] ?: 'now'))) : h($CONFIG['brand']) ?></span>
  <h1><?= inline($pg['title']) ?></h1>
</div></section>
<div class="wrap">
  <div class="prose-wrap">
    <article class="prose"><?= md($pg['body']) ?>
    <?php if($pg['slug'] === 'contact'): ?>
      <div class="contact-card card3d" id="message">
        <h2>Send us a <span class="gold-text">message</span></h2>
        <p style="color:var(--muted);margin-bottom:20px">We reply by email within support hours.</p>
        <?php errors_box($errors); ?>
        <form method="post" action="<?= h(link_to('contact')) ?>#message">
          <?= csrf_field() ?><input type="hidden" name="action" value="contact"><input type="hidden" name="back" value="contact">
          <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
          <div class="grid2">
            <label class="field"><span>Name</span><input type="text" name="name" value="<?= h($form['name'] ?? '') ?>" required maxlength="160"></label>
            <label class="field"><span>Email</span><input type="email" name="email" value="<?= h($form['email'] ?? '') ?>" required maxlength="160"></label>
          </div>
          <label class="field"><span>Order number (optional)</span><input type="text" name="order" value="<?= h($form['order'] ?? '') ?>" maxlength="40" placeholder="WM-26-XXXXX"></label>
          <label class="field"><span>Message</span><textarea name="message" rows="5" required maxlength="4000"><?= h($form['message'] ?? '') ?></textarea></label>
          <button class="btn btn-gold" type="submit"><?= icon('mail') ?> Send message</button>
        </form>
      </div>
    <?php endif; ?>
    </article>
    <aside class="side-card card3d">
      <h3><?= $isblog ? 'More guides' : 'Explore' ?></h3>
      <ul><?php $rel = array_filter($PAGES_ALL, fn($x)=>$x['slug'] !== $pg['slug'] && $x['kind'] === ($isblog ? 'blog' : 'page')); foreach(array_slice($rel, 0, 6) as $x): ?><li><a href="<?= h(link_to($x['slug'])) ?>"><?= h(mb_strimwidth($x['title'], 0, 70, '…')) ?></a></li><?php endforeach; ?></ul>
      <a class="btn btn-gold btn-block btn-sm" href="<?= h(link_to('shop')) ?>">Shop All Editions</a>
    </aside>
  </div>
  <?php if(!empty($pg['products']) && $PRODUCTS): ?>
  <section style="padding:0 0 100px"><div class="sec-head"><div><span class="eyebrow">Shop</span><h2>Order <span class="gold-text">Authentic Editions</span></h2></div></div>
    <div class="shop-grid"><?php foreach($PRODUCTS as $x) product_card($x); ?></div></section>
  <?php endif; ?>
</div>

<?php
/* ======================= 404 ======================= */
else: ?>
<section class="page-hero"><div class="wrap"><span class="eyebrow">404</span><h1>Page <span class="gold-text">not found</span></h1><p class="lead">That page doesn’t exist or the link has expired.</p>
  <p style="margin-top:26px"><a class="btn btn-gold" href="<?= h(link_to('')) ?>">Back to the homepage</a></p></div></section>
<div style="height:120px"></div>
<?php endif; ?>
</main>
<?php site_footer(); ?>
<script src="<?= h($asset('assets/site.js')) ?>" defer></script>
<?= $CONFIG['chat_code'] ?>
</body>
</html>
