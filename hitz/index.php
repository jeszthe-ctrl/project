<?php
/* =============================================================
   hitzdisposable.online — storefront. PHP 7.4+.
   Page copy lives in content/ (built from the SEO content files).
   Products, categories, prices, shipping, payments, emails and the
   logo are edited in admin.php. The page layout is inc/view.php.
   ============================================================= */

define('HZ_ROOT', __DIR__);
@ini_set('display_errors', '0');
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING & ~E_DEPRECATED);
require HZ_ROOT.'/inc/store.php';
if(!ini_get('zlib.output_compression') && extension_loaded('zlib')) ob_start('ob_gzhandler');
start_session();

$STORE    = store_load();
$S        = $STORE['settings'];
$CATS     = sorted_categories($STORE['categories']);
$PRODUCTS = array_filter(sorted_products($STORE['products']), fn($p)=>($p['status'] ?? 'active') !== 'hidden');
$PAYMENTS = payment_methods($S);
$SHIPPING = shipping_options($S) ?: ['regular'=>['label'=>'Regular shipping', 'note'=>'', 'price'=>20, 'free_over'=>0]];
$MIN      = (float)($S['min_order'] ?? 0);
$BASE     = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/').'/';
$DOMAIN   = rtrim($S['domain'], '/');
$logo     = $S['logo'] !== '' && (preg_match('#^https?://#', $S['logo']) || is_file(HZ_ROOT.'/'.$S['logo'])) ? $S['logo'] : '';
$BUILTIN_LOGO = $logo === '' && is_file(HZ_ROOT.'/assets/hitz-logo.jpg');   /* the Hitz mascot, used until another logo is uploaded */
if($BUILTIN_LOGO) $logo = 'assets/hitz-logo.jpg';
$logo_sm  = $BUILTIN_LOGO ? 'assets/hitz-logo-128.jpg' : $logo;
$CONTENT  = json_decode((string)@file_get_contents(HZ_ROOT.'/content/index.json'), true) ?: [];
$BLOGS    = array_filter($CONTENT, fn($p)=>($p['kind'] ?? '') === 'blog');

$SUPPORT_NAV = ['verify'=>'Verify & Lab Results', 'faq'=>'Master FAQ', 'shipping'=>'Shipping & Returns', 'contact'=>'Contact Us'];
$COMPANY_NAV = ['about'=>'About Hitz', 'privacy'=>'Privacy Policy', 'terms'=>'Terms of Service'];
$TOPICS = ['Order & Payment', 'Tracking & Delivery', 'Wholesale Masterbox Quote', '48-Hr DOA Warranty', 'Product / Authenticity Question', 'Data Privacy Request'];
$STATES = ['AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas','CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut','DE'=>'Delaware','DC'=>'District of Columbia','FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho','IL'=>'Illinois','IN'=>'Indiana','IA'=>'Iowa','KS'=>'Kansas','KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland','MA'=>'Massachusetts','MI'=>'Michigan','MN'=>'Minnesota','MS'=>'Mississippi','MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada','NH'=>'New Hampshire','NJ'=>'New Jersey','NM'=>'New Mexico','NY'=>'New York','NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma','OR'=>'Oregon','PA'=>'Pennsylvania','RI'=>'Rhode Island','SC'=>'South Carolina','SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah','VT'=>'Vermont','VA'=>'Virginia','WA'=>'Washington','WV'=>'West Virginia','WI'=>'Wisconsin','WY'=>'Wyoming'];
/* addresses that moved */
$REDIRECTS = ['collections/hitz-2g-disposables'=>'hitz-2g-disposables', 'verify-hitz-lab-results'=>'verify', 'shipping-returns'=>'shipping', 'shipping-policy'=>'shipping', 'privacy-policy'=>'privacy', 'terms-of-service'=>'terms', 'blogs'=>'blog'];

/* ---------------- HELPERS ---------------- */
function url($path=''){ global $BASE, $S; return $path === '' ? $BASE : (!empty($S['pretty_urls']) ? $BASE.$path : $BASE.'index.php?r='.$path); }
function asset($path){ global $BASE; return preg_match('#^https?://#i', $path) ? $path : $BASE.ltrim($path, '/'); }
function abs_url($path=''){ global $DOMAIN; return $DOMAIN.'/'.$path; }
function abs_asset($path){ global $DOMAIN; return preg_match('#^https?://#i', $path) ? $path : $DOMAIN.'/'.ltrim($path, '/'); }
function go($path, $code=303){ header('Location: '.url($path), true, $code); exit; }
function flash($msg, $type='ok'){ $_SESSION['flash'][] = [$type, $msg]; }
function arrow(){ return '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>'; }
function chev(){ return '<svg class="chev" viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.4" aria-hidden="true"><path d="m1 1 4 4 4-4"/></svg>'; }

/* content pages */
function content($key){ global $CONTENT; return $CONTENT[$key] ?? null; }
function content_body($key){ return local_links((string)@file_get_contents(HZ_ROOT.'/content/'.str_replace('/', '__', $key).'.html')); }
/* content links are written for the site root with clean addresses */
function local_links($html){
  global $BASE, $S;
  if($BASE === '/' && !empty($S['pretty_urls'])) return $html;
  return preg_replace_callback('/href="\/([^"#]*)(#[^"]*)?"/', fn($m)=>'href="'.h(url(trim($m[1], '/'))).($m[2] ?? '').'"', $html);
}
function short_title($t){
  $t = trim(preg_replace('/\s*(:| — ).*$/u', '', $t));
  if(mb_strlen($t) > 55) return trim(preg_replace('/\s*\([^)]*\)/', '', $t));
  $s = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $t));
  return mb_strlen($s) >= 15 ? $s : $t;
}
function money0($n){ return preg_replace('/\.00$/', '', money($n)); }
function pay_short($name){ return trim(preg_replace('/\s*(—|Options\b).*$/u', '', $name)); }
function h1_html($h1){ $p = explode(' — ', $h1, 2); return h($p[0]).(isset($p[1]) ? ' <span class="t2">— '.h($p[1]).'</span>' : ''); }

/* cart: keys are "productid" or "productid::flavor-slug" */
function cart(){ return $_SESSION['cart'] ?? []; }
function cart_count(){ return array_sum(cart()); }
function cart_lines(){
  global $PRODUCTS; $out = [];
  foreach(cart() as $key=>$q){
    [$id, $os] = array_pad(explode('::', (string)$key, 2), 2, '');
    if(!isset($PRODUCTS[$id]) || $q <= 0 || ($PRODUCTS[$id]['status'] ?? '') === 'soldout') continue;
    $p = $PRODUCTS[$id]; $o = $os !== '' ? product_option($p, $os) : null;
    if($os !== '' && !$o) continue;
    $unit = option_price($p, $o);
    $out[] = ['key'=>$key, 'id'=>$id, 'p'=>$p, 'opt'=>$o['name'] ?? '', 'sku'=>($o['sku'] ?? '') !== '' ? $o['sku'] : ($p['sku'] ?? ''), 'unit'=>$unit, 'qty'=>$q, 'total'=>round($unit * $q, 2)];
  }
  return $out;
}
function cart_total(){ return round(array_sum(array_column(cart_lines(), 'total')), 2); }
function primary_cat($p){ global $CATS; foreach($p['cats'] ?? [] as $k) if(isset($CATS[$k])) return $k; return null; }
function price_range($p){
  $prices = array_unique(array_map(fn($o)=>option_price($p, $o), $p['options'] ?? [])) ?: [(float)$p['price']];
  return [min($prices), max($prices)];
}
function price_label($p){ [$lo, $hi] = price_range($p); return $lo == $hi ? money($lo) : money($lo).' – '.money($hi); }

/* product imagery */
function first_image($p){ $i = product_images($p); return $i[0] ?? ''; }
function pic($p, $lazy=true, $alt_img=true){
  global $logo; $imgs = product_images($p);
  if($imgs){
    $o = '<img class="im" src="'.h(asset($imgs[0])).'" alt="'.h($p['name']).'" width="600" height="600"'.($lazy ? ' loading="lazy"' : ' fetchpriority="high"').' decoding="async">';
    if($alt_img && isset($imgs[1])) $o .= '<img class="im im2" src="'.h(asset($imgs[1])).'" alt="" width="600" height="600" loading="lazy" decoding="async">';
    return $o;
  }
  $meta = (int)($p['pack'] ?? 0) > 0 ? (int)$p['pack'].'-Pack' : (($p['edition'] ?? '') !== '' ? $p['edition'] : 'Hitz');
  return '<span class="ph-tile" role="img" aria-label="'.h($p['name']).'">'.($logo ? '<img src="'.h(asset($logo)).'" alt="" loading="lazy">' : '<b>HITZ</b>').'<small>'.h($meta).'</small></span>';
}
function hero_images($max=3){
  global $PRODUCTS; $out = [];
  foreach([true, false] as $feat) foreach($PRODUCTS as $id=>$p){
    if(count($out) >= $max) break 2;
    if(isset($out[$id]) || first_image($p) === '' || ($feat && empty($p['featured']))) continue;
    $out[$id] = $p;
  }
  return $out;
}
function opt_word($p){ return strtolower(($p['option_label'] ?? 'Flavor') ?: 'Flavor'); }
function product_meta($p){
  $bits = [];
  if((int)($p['pack'] ?? 0) > 0) $bits[] = (int)$p['pack'].'-Pack';
  if(($p['edition'] ?? '') !== '') $bits[] = $p['edition'];
  if(count($p['options'] ?? []) > 1) $bits[] = count($p['options']).' '.opt_word($p).'s';
  elseif(($p['strain'] ?? '') !== '') $bits[] = $p['strain'];
  return implode(' · ', $bits);
}
function add_form($id, $label='Add to cart', $cls='btn btn-sm'){
  return '<form method="post" action="'.h(url('cart')).'">'.csrf_field().'<input type="hidden" name="action" value="add"><input type="hidden" name="id" value="'.h($id).'"><button class="'.$cls.'" type="submit">'.$label.'</button></form>';
}
function product_card($id){
  global $PRODUCTS; $p = $PRODUCTS[$id]; $sold = ($p['status'] ?? '') === 'soldout'; $opts = !empty($p['options']);
  return '<article class="pcard" data-tilt><a class="pcard-link" href="'.h(url('products/'.$id)).'">'
    .'<div class="pimg">'.pic($p).'<span class="glare"></span>'.($sold ? '<span class="badge">Sold out</span>' : '').'</div>'
    .'<div class="pcard-body"><h3>'.h($p['name']).'</h3>'.(product_meta($p) !== '' ? '<p>'.h(product_meta($p)).'</p>' : '').'</div></a>'
    .'<div class="pcard-foot"><span class="price">'.h(price_label($p)).'</span>'
    .($sold ? '<span class="muted sm">Sold out</span>'
      : ($opts ? '<a class="btn btn-sm btn-line" href="'.h(url('products/'.$id)).'">Choose '.h(opt_word($p)).'</a>' : add_form($id)))
    .'</div></article>';
}
function product_grid($ids, $empty='No products here yet.'){
  if(!$ids) return '<p class="muted">'.h($empty).'</p>';
  return '<div class="grid">'.implode('', array_map('product_card', $ids)).'</div>';
}
function crumbs($items){
  $o = '<nav class="crumbs" aria-label="Breadcrumb"><a href="'.h(url()).'">Home</a>';
  foreach($items as [$label, $href]) $o .= '<span aria-hidden="true">/</span>'.($href !== null ? '<a href="'.h($href).'">'.h($label).'</a>' : '<span aria-current="page">'.h($label).'</span>');
  return $o.'</nav>';
}
/* page header from a content page: H1, quick answer, intro, buttons; KPI cards below */
function page_hero($c, $crumbs='', $extra='', $side=''){
  if(!$c) return '';
  $o = '<header class="ph'.($side !== '' ? ' ph-split' : '').'"><div class="wrap ph-grid"><div class="ph-in">'.$crumbs.'<h1>'.h1_html($c['h1']).'</h1>'.$extra;
  if(!empty($c['quick'])){
    $q = preg_replace('/^Quick Answer\s*—\s*/u', '', $c['quick_title'] ?? '');
    $o .= '<div class="qa"><span class="label">Quick Answer</span>'.($q !== '' ? '<p class="qa-q">'.h($q).'</p>' : '').'<p>'.local_links($c['quick']).'</p></div>';
  }
  if(!empty($c['intro'])) $o .= '<div class="intro">'.local_links($c['intro']).'</div>';
  if(!empty($c['ctas'])){
    $o .= '<div class="ctas">';
    foreach($c['ctas'] as $i=>$b) $o .= '<a class="btn'.($i ? ' btn-line' : '').'" href="'.h(url(trim($b['href'], '/'))).'">'.h(trim(str_replace('→', '', $b['label']))).($i ? '' : ' '.arrow()).'</a>';
    $o .= '</div>';
  }
  return $o.'</div>'.$side.'</div></header>'.kpi_strip($c);
}
function kpi_strip($c){
  if(empty($c['kpis'])) return '';
  $o = '<div class="wrap"><div class="kpis">';
  foreach($c['kpis'] as $k) $o .= '<div class="kpi" data-tilt><b>'.strip_tags($k['title'], '<em>').'</b><span>'.strip_tags($k['sub'], '<em><strong>').'</span></div>';
  return $o.'</div></div>';
}
/* long copy with a sticky "On this page" list */
function doc($key, $toc=true){
  $c = content($key); if(!$c) return '';
  $body = content_body($key);
  $items = $toc ? array_filter($c['toc'] ?? [], fn($t)=>$t['name'] !== '') : [];
  if(count($items) < 3) return '<div class="wrap"><article class="prose solo">'.$body.'</article></div>';
  $nav = '';
  foreach($items as $t) $nav .= '<li><a href="#'.h($t['id']).'">'.h(preg_replace('/^(CHAPTER \d+|\d+\.)\s*:?\s*/i', '', $t['name'])).'</a></li>';
  return '<div class="wrap doc"><aside class="toc"><details open><summary>On this page</summary><ol>'.$nav.'</ol></details></aside><article class="prose">'.$body.'</article></div>';
}
function blog_card($key){
  global $CONTENT; $b = $CONTENT[$key];
  return '<a class="bcard" href="'.h(url($key)).'" data-tilt><span class="label">Guide · '.(int)($b['minutes'] ?? 5).' min read</span><h3>'.h($b['h1']).'</h3><p>'.h($b['description']).'</p><span class="go">Read the guide '.arrow().'</span></a>';
}

/* ---------------- POST ACTIONS ---------------- */
$errors = []; $form = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? '';
  $str = fn($k)=>trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
  if(!csrf_ok()){ flash('Your session expired. Please try again.', 'err'); go($action === 'contact' ? 'contact' : 'cart'); }

  if($action === 'add' && isset($PRODUCTS[$str('id')]) && ($PRODUCTS[$str('id')]['status'] ?? '') !== 'soldout'){
    $id = $str('id'); $p = $PRODUCTS[$id]; $q = max(1, min(999, (int)($_POST['qty'] ?? 1)));
    $opt = '';
    if(!empty($p['options'])){
      $o = product_option($p, slugify($str('opt')));
      if(!$o){ flash('Choose a '.opt_word($p).' first.', 'err'); go('products/'.$id); }
      $opt = $o['name'];
    }
    $key = cart_key($id, $opt);
    $_SESSION['cart'][$key] = min(999, ($_SESSION['cart'][$key] ?? 0) + $q);
    flash($p['name'].($opt !== '' ? ' — '.$opt : '').' added to your cart.');
    go('cart');
  }
  if($action === 'update'){
    foreach((array)($_POST['qty'] ?? []) as $key=>$q){
      if(!isset($_SESSION['cart'][$key])) continue;
      $q = (int)$q;
      if($q <= 0) unset($_SESSION['cart'][$key]); else $_SESSION['cart'][$key] = min(999, $q);
    }
    if(isset($_POST['remove'])) unset($_SESSION['cart'][(string)$_POST['remove']]);
    go('cart');
  }
  if($action === 'order'){
    foreach(['name','email','phone','address1','address2','city','state','zip','notes','payment','ship'] as $k) $form[$k] = $str($k);
    $goods = cart_total();
    if(($_POST['website'] ?? '') !== '')                    $errors[] = 'We could not submit your order. Please try again.';
    if(!cart_lines())                                       $errors[] = 'Your cart is empty.';
    elseif($goods < $MIN)                                   $errors[] = 'The minimum order is '.money($MIN).'. Add '.money($MIN - $goods).' more to check out.';
    if($form['name'] === '')                                $errors[] = 'Enter your full name.';
    if(!filter_var($form['email'], FILTER_VALIDATE_EMAIL))  $errors[] = 'Enter a valid email address.';
    if(strlen(preg_replace('/\D/', '', $form['phone'])) < 10) $errors[] = 'Enter your mobile phone number (payment details and tracking are sent by text).';
    if($form['address1'] === '')                            $errors[] = 'Enter a street address.';
    if($form['city'] === '')                                $errors[] = 'Enter a city.';
    if(!isset($STATES[$form['state']]))                     $errors[] = 'Select a state.';
    if(!preg_match('/^\d{5}(-\d{4})?$/', $form['zip']))     $errors[] = 'Enter a valid ZIP code.';
    if(!isset($SHIPPING[$form['ship']]))                    $errors[] = 'Choose a shipping speed.';
    if($PAYMENTS && !isset($PAYMENTS[$form['payment']]))    $errors[] = 'Choose a payment method.';
    if(empty($_POST['age']))                                $errors[] = 'Confirm that you are 21 or older.';
    if(empty($_POST['agree']))                              $errors[] = 'Accept the terms of service and the shipping & returns policy.';
    if(!$errors){
      $sh = $SHIPPING[$form['ship']]; $ship = shipping_price($sh, $goods);
      $pm = $PAYMENTS[$form['payment']] ?? ['name'=>'To be arranged', 'details'=>'', 'discount'=>0];
      $pct = max(0, min(90, (float)($pm['discount'] ?? 0)));
      $disc = round(round($goods * 100) * $pct / 100) / 100;   /* in cents, same as the checkout script */
      $form['payment_id'] = $form['payment']; $form['payment'] = $pm['name']; $form['payment_details'] = trim($pm['details'] ?? '');
      $order = $form + [
        'ref'        => next_order_ref(),
        'status'     => 'new',
        'time'       => (new DateTime('now', new DateTimeZone('America/Los_Angeles')))->format('M j, Y g:i A T'),
        'time_iso'   => gmdate('c'),
        'lines'      => array_map(fn($l)=>['id'=>$l['id'], 'name'=>$l['p']['name'], 'option'=>$l['opt'], 'sku'=>$l['sku'], 'qty'=>$l['qty'], 'unit'=>$l['unit'], 'total'=>$l['total']], cart_lines()),
        'goods'      => $goods, 'discount'=>$disc, 'discount_pct'=>$pct, 'shipping'=>$ship, 'total'=>round($goods - $disc + $ship, 2),
        'ship_label' => $sh['label'],
        'ip'         => $_SERVER['REMOTE_ADDR'] ?? '',
      ];
      order_save($order);
      $lines = ''; foreach($order['lines'] as $l) $lines .= "  {$l['qty']} × {$l['name']}".($l['option'] !== '' ? " — {$l['option']}" : '').($l['sku'] ? " ({$l['sku']})" : '')." — ".money($l['total'])."\n";
      $addr  = "{$order['name']}\n{$order['address1']}\n".($order['address2'] !== '' ? "{$order['address2']}\n" : '')."{$order['city']}, {$order['state']} {$order['zip']}\nUnited States";
      $sum   = "Order ID: {$order['ref']}\n{$order['time']}\n\n$lines\nSubtotal: ".money($goods)."\n".($disc > 0 ? "{$order['payment']} discount ({$pct}%): −".money($disc)."\n" : '')
             ."Shipping ({$order['ship_label']}): ".($ship > 0 ? money($ship) : 'FREE')."\nTotal: ".money($order['total'])."\n\nPayment method: {$order['payment']}\n\nShip to:\n$addr\nMobile: {$order['phone']}\n";
      $order['mail_shop'] = shop_mail($S['order_email'], "New order {$order['ref']} — ".money($order['total']),
        $sum."\nEmail: {$order['email']}\nNotes: ".($order['notes'] !== '' ? $order['notes'] : '—')."\n\nManage orders: ".abs_url('admin.php')."\n", $order['email']);
      $order['mail_customer'] = shop_mail($order['email'], "Order {$order['ref']} received — {$S['brand']}",
        "Thank you for your order.\n\n$sum\n".($order['payment_details'] !== ''
          ? "How to pay ({$order['payment']}):\n{$order['payment_details']}\n\nPlease quote {$order['ref']} with your payment."
          : trim($S['payment_note']))."\n\nQuestions: {$S['support_email']}\n".preg_replace('#^https?://#', '', $DOMAIN)."\n", $S['support_email']);
      order_save($order);
      $_SESSION['last_order'] = $order; $_SESSION['cart'] = [];
      go('order-received');
    }
  }
  if($action === 'contact'){
    $cf = []; foreach(['name','email','phone','order','topic','message'] as $k) $cf[$k] = $str($k);
    $_SESSION['contact_form'] = $cf;
    $needs_phone = in_array($cf['topic'], ['Order & Payment', 'Tracking & Delivery'], true);
    if(($_POST['website'] ?? '') !== '') go('contact');
    elseif($cf['name'] === '' || !filter_var($cf['email'], FILTER_VALIDATE_EMAIL) || $cf['message'] === '') flash('Please enter your name, email address and a message.', 'err');
    elseif($needs_phone && strlen(preg_replace('/\D/', '', $cf['phone'])) < 10) flash('Please add your mobile phone number for order and payment questions.', 'err');
    else {
      $topic = in_array($cf['topic'], $TOPICS, true) ? $cf['topic'] : 'General';
      $ok = shop_mail($S['support_email'], strtoupper($topic).($cf['order'] !== '' ? ' – '.$cf['order'] : '').' — '.$cf['name'],
        "Topic: $topic\nName: {$cf['name']}\nEmail: {$cf['email']}\nMobile: ".($cf['phone'] ?: '—')."\nOrder ID: ".($cf['order'] ?: '—')."\n\n{$cf['message']}\n", $cf['email']);
      if($ok){ unset($_SESSION['contact_form']); flash('Thank you. Your message has been sent to '.$S['support_email'].'.'); }
      else flash('Your message could not be sent. Please email '.$S['support_email'].' directly.', 'err');
    }
    go('contact');
  }
}

/* ---------------- ROUTE ---------------- */
if(isset($_GET['r']) && is_string($_GET['r'])) $path = trim($_GET['r'], '/');
else {
  $p = rawurldecode((string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
  if(strpos($p, $BASE) === 0) $p = substr($p, strlen($BASE));
  $path = trim($p, '/');
  if($path === 'index.php') $path = '';
}
if(isset($REDIRECTS[$path])) go($REDIRECTS[$path], 301);
if($path === 'admin' || $path === 'login'){ header('Location: '.$BASE.'admin.php', true, 302); exit; }
if($path === 'robots.txt'){
  header('Content-Type: text/plain; charset=utf-8');
  echo "User-agent: *\nDisallow: /admin.php\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order-received\nDisallow: /inc/\nDisallow: /data/\nDisallow: /content/\n\nSitemap: ".abs_url('sitemap.xml')."\n";
  exit;
}
if($path === 'sitemap.xml'){
  header('Content-Type: application/xml; charset=utf-8');
  $built = gmdate('Y-m-d', (int)@filemtime(HZ_ROOT.'/content/index.json') ?: time());
  $locs = [];
  foreach($CONTENT as $k=>$x) $locs[$k === 'home' ? '' : $k] = $x['modified'] ?? $built;
  $locs['blog'] = $built;
  foreach($CATS as $x) $locs[$x['slug']] = $locs[$x['slug']] ?? $built;
  foreach($PRODUCTS as $id=>$p) $locs['products/'.$id] = $built;
  echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
  foreach($locs as $l=>$d) echo '  <url><loc>'.h(abs_url($l)).'</loc><lastmod>'.h($d).'</lastmod></url>'."\n";
  echo "</urlset>\n";
  exit;
}

$prod = null; $prod_id = ''; $cat = null; $cat_key = ''; $c = null; $noindex = false;
$SYSTEM = ['cart'=>'Cart', 'checkout'=>'Checkout', 'order-received'=>'Order received'];
if(preg_match('#^products/([a-z0-9-]+)$#', $path, $m) && isset($PRODUCTS[$m[1]])){
  $prod_id = $m[1]; $prod = $PRODUCTS[$prod_id]; $page = 'product';
  $title = $prod['name'].' | '.$S['brand'];
  $desc  = mb_substr(trim(preg_replace('/\s+/', ' ', $prod['description'] ?? '')), 0, 155);
} elseif(isset($SYSTEM[$path])){
  $page = $path; $title = $SYSTEM[$path].' | '.$S['brand']; $desc = ''; $noindex = true;
} elseif($path === 'blog'){
  $page = 'blog'; $title = 'Hitz Guides & Reviews | hitzdisposable.online Blog';
  $desc = 'Every hitzdisposable.online guide in one place: Hitz carts vs. 2G disposables, real vs. fake checks, Gen 8, Infinity, Emerald, Safari, Classic & more.';
} else {
  foreach($CATS as $k=>$x) if($x['slug'] === $path){ $cat_key = $k; $cat = $x; break; }
  $ckey = $path === '' ? 'home' : ($cat && $cat['content'] !== '' ? $cat['content'] : $path);
  $c = content($ckey);
  if($c && (!$cat || $cat['content'] !== '')){
    $page = $c['kind'] === 'blog' ? 'post' : ($cat ? 'catpage' : $ckey);
    $title = $c['title']; $desc = $c['description'];
  } elseif($cat){
    $c = null; $page = 'dept';
    $title = $cat['title'] !== '' ? $cat['title'] : $cat['name'].' | '.$S['brand'];
    $desc  = mb_substr($cat['desc'] !== '' ? $cat['desc'] : $cat['intro'], 0, 160);
  } else {
    $c = null; $page = 'notfound'; $title = 'Page not found | '.$S['brand']; $desc = ''; $noindex = true; http_response_code(404);
  }
}
if($page === 'order-received' && empty($_SESSION['last_order'])) go('');
if($_SERVER['REQUEST_METHOD'] === 'POST' && $errors){ $page = 'checkout'; $title = 'Checkout | '.$S['brand']; $noindex = true; }
$canon = $page === 'product' ? 'products/'.$prod_id : $path;
$flashes = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
$q = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
if($page === 'shop' && ($q !== '' || isset($_GET['cat']))) $noindex = true;   /* filtered views: the main page is the one Google ranks */

/* ---------------- STRUCTURED DATA ---------------- */
$schema = [];
if($c && !empty($c['schema'])) $schema[] = $c['schema'];   /* written with the page copy */
if($page === 'product'){
  [$lo, $hi] = price_range($prod);
  $avail = ($prod['status'] ?? '') === 'soldout' ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock';
  $offer = $lo == $hi
    ? ['@type'=>'Offer', 'price'=>number_format($lo, 2, '.', ''), 'priceCurrency'=>'USD', 'availability'=>$avail, 'url'=>abs_url($canon)]
    : ['@type'=>'AggregateOffer', 'lowPrice'=>number_format($lo, 2, '.', ''), 'highPrice'=>number_format($hi, 2, '.', ''), 'offerCount'=>count($prod['options']), 'priceCurrency'=>'USD', 'availability'=>$avail];
  $schema[] = ['@context'=>'https://schema.org', '@type'=>'Product', 'name'=>$prod['name'], 'description'=>$prod['description'] ?? '', 'brand'=>['@type'=>'Brand', 'name'=>'Hitz'], 'url'=>abs_url($canon)]
    + (($prod['sku'] ?? '') !== '' ? ['sku'=>$prod['sku']] : [])
    + (product_images($prod) ? ['image'=>array_map('abs_asset', product_images($prod))] : ($logo ? ['image'=>abs_asset($logo)] : []))
    + ['offers'=>$offer];
}
$bc = [];
if($page === 'product' && ($pc = primary_cat($prod))) $bc = [[$CATS[$pc]['name'], $CATS[$pc]['slug']], [$prod['name'], $canon]];
elseif($page === 'dept') $bc = [['Shop All', 'shop'], [$cat['name'], $cat['slug']]];
elseif($page === 'blog') $bc = [['Guides', 'blog']];
if($bc){
  $items = [['@type'=>'ListItem', 'position'=>1, 'name'=>'Home', 'item'=>$DOMAIN.'/']];
  foreach($bc as $i=>[$n, $pp]) $items[] = ['@type'=>'ListItem', 'position'=>$i + 2, 'name'=>$n, 'item'=>abs_url($pp)];
  $schema[] = ['@context'=>'https://schema.org', '@type'=>'BreadcrumbList', 'itemListElement'=>$items];
}
if(!$c && !$noindex) $schema[] = ['@context'=>'https://schema.org', '@type'=>'OnlineStore', '@id'=>$DOMAIN.'/#store', 'name'=>$S['brand'], 'url'=>$DOMAIN.'/', 'email'=>$S['support_email']] + ($logo ? ['logo'=>abs_asset($logo)] : []);
$share = $page === 'product' && first_image($prod) !== '' ? abs_asset(first_image($prod)) : ($logo ? abs_asset($logo) : '');
$age_ok = ($_COOKIE['hitz21'] ?? '') === '1';
$menu_cats = array_filter($CATS, fn($x)=>!empty($x['menu']));
$counts = []; foreach($CATS as $k=>$x) $counts[$k] = count(array_intersect_key(cat_products($STORE, $k), $PRODUCTS));
$in_shop = in_array($page, ['shop','catpage','dept','product'], true);
$in_blog = in_array($page, ['blog','post'], true);
$in_help = isset($SUPPORT_NAV[$path]) || isset($COMPANY_NAV[$path]);
include HZ_ROOT.'/inc/view.php';
