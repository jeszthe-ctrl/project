<?php
/* =============================================================
   HITZ OFFICIAL STORE — storefront. PHP 7.4+.
   Products, categories, prices, emails, SEO and the logo are
   edited in admin.php. You should not need to edit this file.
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
$SHIPPING = [
  'standard'  => ['label'=>'Standard US delivery', 'note'=>'2–5 business days, tracked', 'price'=>(float)$S['ship_standard']],
  'expedited' => ['label'=>'Expedited',            'note'=>'Tracked',                    'price'=>(float)$S['ship_expedited']],
];
$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/').'/';
$DOMAIN = rtrim($S['domain'], '/');

/* ---------------- CONTENT ---------------- */
$SPECS = [
  'Capacity'            => '2.0 Grams (2000mg)',
  'Extract Blend'       => 'Liquid Diamonds + Live Resin',
  'Terpenes'            => '100% Cannabis-Derived Terpenes (CDT)',
  'Additives / Fillers' => '0% PG, VG, MCT Oil, or Vitamin E Acetate',
  'Heating Core'        => 'Postless Anti-Clog Ceramic Coil',
  'Charging Port'       => 'USB-C Rechargeable',
  'Verification'        => 'Factory-Sealed Box + QR COA Code',
];
$FAQ = [
  'home' => [
    ['Are all Hitz disposables on this site authentic?', 'Yes. Every unit is sourced directly from authorized production runs, arrives factory-sealed, and includes a scannable QR code linking to batch-specific third-party lab results (COAs).'],
    ['How many puffs do you get from a Hitz 2G disposable?', 'Each 2.0-gram Hitz disposable delivers approximately 700 to 900 smooth puffs depending on draw length, backed by a rechargeable USB-C battery so you never waste a drop of oil.'],
    ['Do you offer Hitz wholesale bulk pricing?', 'Yes. We stock 10-pack, 25-pack, 50-pack, and 100-pack master boxes with steep tiered discounts and priority tracked shipping.'],
  ],
  'collection' => [
    ['How do I recharge my Hitz 2G disposable without burning the oil?', 'Use a standard 5V USB-C cable (avoid high-wattage laptop fast chargers) and unplug after 25–35 minutes once the indicator light shows full charge.'],
    ['What makes Hitz Gen 7 different from earlier generations?', 'Gen 7 upgrades airflow calibration, coil heat distribution, and leak-resistant sealing, preserving delicate live resin terpenes all the way to the bottom of the 2G tank.'],
  ],
  'wholesale' => [
    ['What is the minimum order quantity (MOQ) for Hitz wholesale?', 'Our wholesale tiers start strictly at <strong>10-packs</strong>, with deeper discounts at 25-pack, 50-pack, and 100-pack master cases.'],
    ['Can I request specific flavors in a 50-pack or 100-pack order?', 'Master boxes ship with balanced assortments of our fastest-selling flavors. For custom strain splits on 100+ unit orders, leave a note at checkout or contact our wholesale desk.'],
  ],
  'faq-products' => [
    ['Why is my Hitz 2G disposable blinking?', 'A blinking LED usually means the battery needs a recharge. Connect a standard USB-C cable for 25–35 minutes.'],
    ['How should I store my Hitz disposable?', 'Store upright at room temperature away from direct sunlight or extreme heat (like a car dashboard) to prevent oil thinning or clogging.'],
  ],
  'faq-orders' => [
    ['How long does shipping take?', 'Orders are processed within 24 business hours and typically arrive in 2–5 business days across the US via tracked, discreet shipping.'],
    ['What does the package look like when it arrives?', 'All retail and wholesale orders ship in plain, unmarked boxes or mailers with a neutral return label for complete privacy.'],
  ],
];
/* path => [page, SEO title, meta description] — category pages come from admin */
$PAGES = [
  ''                        => ['home',     'Hitz Official Store | Buy Authentic Hitz 2G Disposables',      'Shop authentic Hitz 2G Disposables, Gen 7 & Infinity Editions, and wholesale 10+ cases. Lab-tested Liquid Diamonds + Live Resin with fast US shipping.'],
  'shop'                    => ['shop',     'Shop All Hitz Disposables & Bulk Cases | Official Catalog',    'Browse the full Hitz catalog: 2G Gen 7 & Infinity disposables in Indica, Sativa & Hybrid strains plus 10+ wholesale boxes. Best prices & fast US shipping.'],
  'verify-hitz-lab-results' => ['verify',   'Verify Hitz Disposable | Real vs Fake & Third-Party Lab COAs', 'Learn how to verify your Hitz 2G disposable in 30 seconds. Scan the QR code, check third-party lab COAs, and spot counterfeit red flags immediately.'],
  'about'                   => ['about',    'About Hitz Official Store | Quality, Purity & Hardware',       'Discover the story behind Hitz. Learn how we pair lab-tested Liquid Diamonds + Live Resin with next-gen ceramic hardware for unmatched 2G performance.'],
  'faq'                     => ['faq',      'Hitz FAQ | Charging, Verification, Shipping & Bulk Info',      'Get instant answers about Hitz 2G disposables: how to charge, how to verify real vs. fake, shipping times, and wholesale 10+ bulk order pricing.'],
  'shipping-returns'        => ['shipping', 'Shipping & Returns Policy | Fast Discreet US Delivery',        'Fast 24-hour processing, discreet unmarked US shipping, real-time tracking, and hassle-free support on all Hitz retail and wholesale orders.'],
  'contact'                 => ['contact',  'Contact Hitz Official Store | Retail & Wholesale Help',        'Need help with your Hitz order, tracking, product verification, or wholesale 10+ bulk pricing? Contact our US support team for a fast response.'],
  'cart'                    => ['cart',     'Cart | Hitz Official Store', ''],
  'checkout'                => ['checkout', 'Checkout | Hitz Official Store', ''],
  'order-received'          => ['received', 'Order received | Hitz Official Store', ''],
];
$SUPPORT_NAV = ['verify-hitz-lab-results'=>'Verify & Lab Results', 'faq'=>'FAQ', 'shipping-returns'=>'Shipping & Returns', 'contact'=>'Contact Us'];
$STATES = ['AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas','CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut','DE'=>'Delaware','DC'=>'District of Columbia','FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho','IL'=>'Illinois','IN'=>'Indiana','IA'=>'Iowa','KS'=>'Kansas','KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland','MA'=>'Massachusetts','MI'=>'Michigan','MN'=>'Minnesota','MS'=>'Mississippi','MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada','NH'=>'New Hampshire','NJ'=>'New Jersey','NM'=>'New Mexico','NY'=>'New York','NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma','OR'=>'Oregon','PA'=>'Pennsylvania','RI'=>'Rhode Island','SC'=>'South Carolina','SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah','VT'=>'Vermont','VA'=>'Virginia','WA'=>'Washington','WV'=>'West Virginia','WI'=>'Wisconsin','WY'=>'Wyoming'];

/* ---------------- HELPERS ---------------- */
function url($path=''){ global $BASE, $S; return $path === '' ? $BASE : (!empty($S['pretty_urls']) ? $BASE.$path : $BASE.'index.php?r='.$path); }
function asset($path){ global $BASE; return preg_match('#^https?://#i', $path) ? $path : $BASE.ltrim($path, '/'); }
function abs_url($path=''){ global $DOMAIN; return $DOMAIN.'/'.$path; }
function abs_asset($path){ global $DOMAIN; return preg_match('#^https?://#i', $path) ? $path : $DOMAIN.'/'.ltrim($path, '/'); }
function go($path){ header('Location: '.url($path), true, 303); exit; }
function flash($msg, $type='ok'){ $_SESSION['flash'][] = [$type, $msg]; }
function cart(){ return $_SESSION['cart'] ?? []; }
function cart_count(){ return array_sum(cart()); }
function cart_lines(){
  global $PRODUCTS; $out = [];
  foreach(cart() as $id=>$q) if(isset($PRODUCTS[$id]) && $q > 0 && ($PRODUCTS[$id]['status'] ?? '') !== 'soldout')
    $out[] = ['id'=>$id, 'p'=>$PRODUCTS[$id], 'qty'=>$q, 'total'=>round($PRODUCTS[$id]['price'] * $q, 2)];
  return $out;
}
function cart_total(){ return round(array_sum(array_column(cart_lines(), 'total')), 2); }
function cat_url($key){ global $CATS; return url($CATS[$key]['slug']); }
function primary_cat($p){ global $CATS; foreach($p['cats'] ?? [] as $k) if(isset($CATS[$k])) return $k; return null; }

/* ---------------- 3D OBJECTS (pure CSS) ---------------- */
function face($cls, $w, $h, $tf, $in=''){ return '<div class="f '.$cls.'" style="width:'.$w.'px;height:'.$h.'px;transform:'.$tf.'">'.$in.'</div>'; }
function box($w, $h, $d, $cls, $fr='', $bk='', $tp=''){
  $d2 = $d/2;
  return '<div class="box '.$cls.'" style="width:'.$w.'px;height:'.$h.'px">'
    .face('fr', $w, $h, "translateZ({$d2}px)", $fr)
    .face('bk', $w, $h, "rotateY(180deg) translateZ({$d2}px)", $bk)
    .face('rt', $d, $h, 'translateX('.(($w-$d)/2).'px) rotateY(90deg) translateZ('.($w/2).'px)')
    .face('lt', $d, $h, 'translateX('.(($w-$d)/2).'px) rotateY(-90deg) translateZ('.($w/2).'px)')
    .face('tp', $w, $d, 'translateY('.(($h-$d)/2).'px) rotateX(90deg) translateZ('.($h/2).'px)', $tp)
    .face('bt', $w, $d, 'translateY('.(($h-$d)/2).'px) rotateX(-90deg) translateZ('.($h/2).'px)')
    .'</div>';
}
function device($w=128, $ed='GEN 7'){
  $h = round($w*2.34); $d = round($w*.45);
  $tw = round($w*.58); $th = round($h*.18); $td = round($d*.72);
  $fr = '<div class="dv"><span class="dv-logo">HITZ</span><span class="dv-scr"><b>2.0G</b><i></i></span><span class="dv-ln"></span><span class="dv-ed">'.h(mb_strtoupper(mb_substr($ed, 0, 12))).'</span></div>';
  $bk = '<div class="dv-bk"><span>LIQUID DIAMONDS + LIVE RESIN</span></div>';
  return '<div class="device" style="width:'.$w.'px;height:'.($h+$th).'px;font-size:'.round($w/128*16, 2).'px">'
    .'<div class="part" style="left:'.(($w-$tw)/2).'px;top:0">'.box($tw, $th, $td, 'tip').'</div>'
    .'<div class="part" style="left:0;top:'.$th.'px">'.box($w, $h, $d, 'body', $fr, $bk).'</div></div>';
}
function crate($s=110, $count=10){
  $h = round($s*.6);
  $lbl = '<div class="cr-lbl"><b>'.(int)$count.'</b><span>× HITZ 2G</span></div>';
  return '<div class="crate" style="width:'.$s.'px;height:'.$h.'px;font-size:'.round($s/110*16, 2).'px">'
    .box($s, $h, $s, 'case', $lbl, $lbl, '<div class="cr-tape"></div><div class="cr-top">HITZ</div>').'</div>';
}
function qr_plate($s=220){
  mt_srand(11); $cells = '';
  for($r=0; $r<13; $r++) for($c=0; $c<13; $c++){
    $fr = $r > 8 ? $r-9 : $r; $fc = $c > 8 ? $c-9 : $c;
    $finder = ($r<4 && $c<4) || ($r<4 && $c>8) || ($r>8 && $c<4);
    $on = $finder ? ($fr !== 3 && $fc !== 3 && ($fr === 0 || $fr === 2 || $fc === 0 || $fc === 2 || ($fr === 1 && $fc === 1))) : mt_rand(0, 99) > 52;
    $cells .= $on ? '<i class="on"></i>' : '<i></i>';
  }
  return '<div class="qr">'.box($s, $s, 14, 'plate', '<div class="qr-grid">'.$cells.'</div><div class="qr-scan"></div>').'</div>';
}
/* product picture: its photo when it has one, otherwise a 3D device or master case */
function visual($p, $size='card'){
  $big = $size === 'big';
  if(($p['image'] ?? '') !== '') return '<div class="photo'.($big ? ' big' : '').'"><img src="'.h(asset($p['image'])).'" alt="'.h($p['name']).'"'.($big ? '' : ' loading="lazy"').'></div>';
  if((int)($p['pack'] ?? 0) > 0) return crate($big ? 190 : ($size === 'thumb' ? 96 : 104), $p['pack']);
  return device($big ? 128 : 66, ($p['edition'] ?? '') !== '' ? $p['edition'] : '2.0G');
}
function obj_class($p){ return ($p['image'] ?? '') !== '' ? 'obj p' : ((int)($p['pack'] ?? 0) > 0 ? 'obj c' : 'obj'); }
function product_meta($p){
  $bits = [];
  if((int)($p['pack'] ?? 0) > 0) $bits[] = (int)$p['pack'].'-Pack';
  if(($p['strain'] ?? '') !== '') $bits[] = $p['strain'];
  if(($p['edition'] ?? '') !== '') $bits[] = $p['edition'];
  return implode(' · ', $bits);
}
function product_card($id){
  global $PRODUCTS; $p = $PRODUCTS[$id]; $sold = ($p['status'] ?? '') === 'soldout';
  return '<article class="pcard"><a class="pcard-link" href="'.h(url('products/'.$id)).'">'
    .'<div class="stage-sm"><div class="'.obj_class($p).'">'.visual($p).'</div>'.($sold ? '<span class="badge">Sold out</span>' : '').'</div>'
    .'<div class="pcard-body"><h3>'.h($p['name']).'</h3>'.(product_meta($p) !== '' ? '<p>'.h(product_meta($p)).'</p>' : '').'</div></a>'
    .'<div class="pcard-foot"><span class="price">'.money($p['price']).'</span>'
    .($sold ? '<span class="sub" style="font-size:.84rem">Sold out</span>'
      : '<form method="post" action="'.h(url('cart')).'">'.csrf_field().'<input type="hidden" name="action" value="add"><input type="hidden" name="id" value="'.h($id).'"><button class="btn btn-sm" type="submit">Add to cart</button></form>')
    .'</div></article>';
}
function product_grid($ids, $empty='No products here yet.'){
  if(!$ids) return '<p class="sub">'.h($empty).'</p>';
  return '<div class="grid">'.implode('', array_map('product_card', $ids)).'</div>';
}
function faq_list($keys){
  global $FAQ; $o = '<div class="faq">';
  foreach((array)$keys as $k) foreach($FAQ[$k] as [$q, $a]) $o .= '<details><summary><h3>'.h($q).'</h3><span class="pm" aria-hidden="true"></span></summary><p>'.$a.'</p></details>';
  return $o.'</div>';
}
function crumbs($items){
  $o = '<nav class="crumbs" aria-label="Breadcrumb"><a href="'.h(url()).'">Home</a>';
  foreach($items as [$label, $href]) $o .= '<span>/</span>'.($href !== null ? '<a href="'.h($href).'">'.h($label).'</a>' : '<span aria-current="page">'.h($label).'</span>');
  return $o.'</nav>';
}
function arrow(){ return '<svg class="arr" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>'; }

/* ---------------- POST ACTIONS ---------------- */
$errors = []; $form = [];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
  $action = $_POST['action'] ?? '';
  if(!csrf_ok()){ flash('Your session expired. Please try again.', 'err'); go($action === 'contact' ? 'contact' : 'cart'); }
  if($action === 'add' && isset($PRODUCTS[$_POST['id'] ?? '']) && ($PRODUCTS[$_POST['id']]['status'] ?? '') !== 'soldout'){
    $id = $_POST['id']; $q = max(1, min(999, (int)($_POST['qty'] ?? 1)));
    $_SESSION['cart'][$id] = min(999, ($_SESSION['cart'][$id] ?? 0) + $q);
    flash($PRODUCTS[$id]['name'].' added to your cart.');
    go('cart');
  }
  if($action === 'update'){
    foreach((array)($_POST['qty'] ?? []) as $id=>$q){
      if(!isset($PRODUCTS[$id])) continue;
      $q = (int)$q;
      if($q <= 0) unset($_SESSION['cart'][$id]); else $_SESSION['cart'][$id] = min(999, $q);
    }
    if(isset($_POST['remove'])) unset($_SESSION['cart'][$_POST['remove']]);
    go('cart');
  }
  if($action === 'order'){
    foreach(['name','email','phone','address1','address2','city','state','zip','notes','payment','ship'] as $k) $form[$k] = trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    if(($_POST['website'] ?? '') !== '')                    $errors[] = 'We could not submit your order. Please try again.';
    if(!cart_lines())                                       $errors[] = 'Your cart is empty.';
    if($form['name'] === '')                                $errors[] = 'Enter your full name.';
    if(!filter_var($form['email'], FILTER_VALIDATE_EMAIL))  $errors[] = 'Enter a valid email address.';
    if($form['phone'] === '')                               $errors[] = 'Enter a phone number.';
    if($form['address1'] === '')                            $errors[] = 'Enter a street address.';
    if($form['city'] === '')                                $errors[] = 'Enter a city.';
    if(!isset($STATES[$form['state']]))                     $errors[] = 'Select a state.';
    if(!preg_match('/^\d{5}(-\d{4})?$/', $form['zip']))     $errors[] = 'Enter a valid ZIP code.';
    if(!isset($SHIPPING[$form['ship']]))                    $errors[] = 'Choose a delivery option.';
    if(!in_array($form['payment'], $PAYMENTS, true))        $errors[] = 'Choose a payment method.';
    if(empty($_POST['age']))                                $errors[] = 'Confirm that you are 21 or older.';
    if(empty($_POST['agree']))                              $errors[] = 'Accept the shipping & returns policy.';
    if(!$errors){
      $ship = $SHIPPING[$form['ship']]['price']; $goods = cart_total();
      $order = $form + [
        'ref'        => 'HZ-'.gmdate('ymd').'-'.strtoupper(bin2hex(random_bytes(2))),
        'status'     => 'new',
        'time'       => (new DateTime('now', new DateTimeZone('America/New_York')))->format('M j, Y g:i A T'),
        'time_iso'   => gmdate('c'),
        'lines'      => array_map(fn($l)=>['id'=>$l['id'], 'name'=>$l['p']['name'], 'sku'=>$l['p']['sku'] ?? '', 'qty'=>$l['qty'], 'unit'=>$l['p']['price'], 'total'=>$l['total']], cart_lines()),
        'goods'      => $goods, 'shipping'=>$ship, 'total'=>round($goods + $ship, 2),
        'ship_label' => $SHIPPING[$form['ship']]['label'],
        'ip'         => $_SERVER['REMOTE_ADDR'] ?? '',
      ];
      order_save($order);
      $lines = ''; foreach($order['lines'] as $l) $lines .= "  {$l['qty']} × {$l['name']}".($l['sku'] ? " ({$l['sku']})" : '')." — ".money($l['total'])."\n";
      $addr  = "{$order['name']}\n{$order['address1']}\n".($order['address2'] !== '' ? "{$order['address2']}\n" : '')."{$order['city']}, {$order['state']} {$order['zip']}\nUnited States";
      $sum   = "Order {$order['ref']}\n{$order['time']}\n\n$lines\nSubtotal: ".money($goods)."\nShipping ({$order['ship_label']}): ".money($ship)."\nTotal: ".money($order['total'])."\n\nPayment method: {$order['payment']}\n\nShip to:\n$addr\n";
      $order['mail_shop'] = shop_mail($S['order_email'], "New order {$order['ref']} — ".money($order['total']),
        $sum."\nEmail: {$order['email']}\nPhone: {$order['phone']}\nNotes: ".($order['notes'] !== '' ? $order['notes'] : '—')."\n\nManage orders: ".abs_url('admin.php')."\n", $order['email']);
      $order['mail_customer'] = shop_mail($order['email'], "Order {$order['ref']} received — {$S['brand']}",
        "Thank you for your order.\n\n$sum\nWe will email the {$order['payment']} payment details for this order shortly. Please quote {$order['ref']} with your payment.\n\nQuestions: {$S['support_email']}\n{$S['brand']} · ".preg_replace('#^https?://#', '', $DOMAIN)."\n", $S['support_email']);
      order_save($order);
      $_SESSION['last_order'] = $order; $_SESSION['cart'] = [];
      go('order-received');
    }
  }
  if($action === 'contact'){
    $c = []; foreach(['name','email','order','message'] as $k) $c[$k] = trim(is_string($_POST[$k] ?? null) ? $_POST[$k] : '');
    if(($_POST['website'] ?? '') === '' && filter_var($c['email'], FILTER_VALIDATE_EMAIL) && $c['message'] !== ''){
      $ok = shop_mail($S['support_email'], 'Website message from '.($c['name'] ?: $c['email']), "Name: {$c['name']}\nEmail: {$c['email']}\nOrder number: ".($c['order'] ?: '—')."\n\n{$c['message']}\n", $c['email']);
      $ok ? flash('Thank you. Your message has been sent.') : flash('Your message could not be sent. Please email '.$S['support_email'].' directly.', 'err');
    } else flash('Please enter your email address and a message.', 'err');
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

if($path === 'admin' || $path === 'login'){ header('Location: '.$BASE.'admin.php', true, 302); exit; }
if($path === 'robots.txt'){
  header('Content-Type: text/plain; charset=utf-8');
  echo "User-agent: *\nDisallow: /admin.php\nDisallow: /cart\nDisallow: /checkout\nDisallow: /order-received\nDisallow: /inc/\nDisallow: /data/\n\nSitemap: ".abs_url('sitemap.xml')."\n";
  exit;
}
if($path === 'sitemap.xml'){
  header('Content-Type: application/xml; charset=utf-8');
  $locs = ['', 'shop'];
  foreach($CATS as $c) $locs[] = $c['slug'];
  foreach(['verify-hitz-lab-results','about','faq','shipping-returns','contact'] as $p) $locs[] = $p;
  foreach($PRODUCTS as $id=>$p) $locs[] = 'products/'.$id;
  echo '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
  foreach(array_unique($locs) as $l) echo '  <url><loc>'.h(abs_url($l)).'</loc></url>'."\n";
  echo "</urlset>\n";
  exit;
}

$prod = null; $prod_id = ''; $cat = null; $cat_key = '';
if(preg_match('#^products/([a-z0-9-]+)$#', $path, $m) && isset($PRODUCTS[$m[1]])){
  $prod_id = $m[1]; $prod = $PRODUCTS[$prod_id]; $page = 'product';
  $title = $prod['name'].' | '.$S['brand'];
  $desc  = mb_substr(trim(preg_replace('/\s+/', ' ', $prod['description'] ?? '')), 0, 155);
} elseif(isset($PAGES[$path])){
  [$page, $title, $desc] = $PAGES[$path];
} else {
  foreach($CATS as $k=>$c) if($c['slug'] === $path){ $cat_key = $k; $cat = $c; break; }
  if($cat){
    $page  = $cat['builtin'] ?: 'category';
    $title = $cat['title'] !== '' ? $cat['title'] : $cat['name'].' | '.$S['brand'];
    $desc  = $cat['desc'];
  } else {
    $page = 'notfound'; $title = 'Page not found | '.$S['brand']; $desc = ''; http_response_code(404);
  }
}
if($page === 'received' && empty($_SESSION['last_order'])) go('');
if($_SERVER['REQUEST_METHOD'] === 'POST' && $errors){ $page = 'checkout'; [, $title, $desc] = $PAGES['checkout']; }
$noindex = in_array($page, ['cart','checkout','received','notfound'], true);
$canon = $page === 'product' ? 'products/'.$prod_id : $path;
$flashes = $_SESSION['flash'] ?? []; unset($_SESSION['flash']);
$logo = $S['logo'] !== '' && (preg_match('#^https?://#', $S['logo']) || is_file(HZ_ROOT.'/'.$S['logo'])) ? $S['logo'] : '';

/* ---------------- STRUCTURED DATA ---------------- */
$schema = [[
  '@context'=>'https://schema.org', '@type'=>'Store', 'name'=>'Hitz Official Store',
  'description'=>'Shop authentic Hitz 2G Disposables, Gen 7 & Infinity Editions, and wholesale 10+ master cases. Third-party lab tested with QR COA verification and fast discreet US shipping.',
  'url'=>$DOMAIN, 'priceRange'=>'$', 'areaServed'=>'US', 'currenciesAccepted'=>'USD', 'email'=>$S['support_email'], 'sameAs'=>[],
] + ($logo ? ['logo'=>abs_asset($logo), 'image'=>abs_asset($logo)] : [])];
if($page === 'home') $schema[] = ['@context'=>'https://schema.org', '@type'=>'WebSite', 'name'=>'Hitz Official Store', 'url'=>$DOMAIN.'/'];
$faq_for = ['home'=>['home'], 'collection'=>['collection'], 'wholesale'=>['wholesale'], 'faq'=>['faq-products','faq-orders']];
if(isset($faq_for[$page])){
  $q = []; foreach($faq_for[$page] as $k) foreach($FAQ[$k] as [$qq, $aa]) $q[] = ['@type'=>'Question', 'name'=>$qq, 'acceptedAnswer'=>['@type'=>'Answer', 'text'=>strip_tags($aa)]];
  $schema[] = ['@context'=>'https://schema.org', '@type'=>'FAQPage', 'mainEntity'=>$q];
}
if($page === 'product'){
  $schema[] = ['@context'=>'https://schema.org', '@type'=>'Product', 'name'=>$prod['name'], 'description'=>$prod['description'] ?? '',
    'brand'=>['@type'=>'Brand', 'name'=>'Hitz'], 'url'=>abs_url($canon)]
    + (($prod['sku'] ?? '') !== '' ? ['sku'=>$prod['sku']] : [])
    + (($prod['image'] ?? '') !== '' ? ['image'=>abs_asset($prod['image'])] : ($logo ? ['image'=>abs_asset($logo)] : []))
    + ['offers'=>['@type'=>'Offer', 'price'=>number_format($prod['price'], 2, '.', ''), 'priceCurrency'=>'USD', 'url'=>abs_url($canon),
       'availability'=>($prod['status'] ?? '') === 'soldout' ? 'https://schema.org/OutOfStock' : 'https://schema.org/InStock',
       'shippingDetails'=>['@type'=>'OfferShippingDetails', 'shippingDestination'=>['@type'=>'DefinedRegion', 'addressCountry'=>'US']]]];
}
$bc = [];
if($page === 'product' && ($pc = primary_cat($prod))) $bc = [[$CATS[$pc]['name'], $CATS[$pc]['slug']], [$prod['name'], $canon]];
elseif($cat) $bc = [[$cat['name'], $cat['slug']]];
elseif(!$noindex && $path !== '') $bc = [[preg_replace('/ \|.*$/', '', $title), $path]];
if($bc){
  $items = [['@type'=>'ListItem', 'position'=>1, 'name'=>'Home', 'item'=>$DOMAIN.'/']];
  foreach($bc as $i=>[$n, $p]) $items[] = ['@type'=>'ListItem', 'position'=>$i + 2, 'name'=>$n, 'item'=>abs_url($p)];
  $schema[] = ['@context'=>'https://schema.org', '@type'=>'BreadcrumbList', 'itemListElement'=>$items];
}
$share = $page === 'product' && ($prod['image'] ?? '') !== '' ? abs_asset($prod['image']) : ($logo ? abs_asset($logo) : '');
$age_ok = ($_COOKIE['hitz21'] ?? '') === '1';
$menu_cats = array_filter($CATS, fn($c)=>!empty($c['menu']));
$in_shop = $page === 'shop' || $cat || $page === 'product';
?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($title) ?></title>
<?php if($desc !== ''): ?><meta name="description" content="<?= h($desc) ?>">
<?php endif; ?>
<meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
<?php if(!$noindex): ?>
<link rel="canonical" href="<?= h(abs_url($canon)) ?>">
<link rel="alternate" hreflang="en-US" href="<?= h(abs_url($canon)) ?>">
<meta property="og:type" content="<?= $page === 'product' ? 'product' : 'website' ?>">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="<?= h($S['brand']) ?>">
<meta property="og:title" content="<?= h($title) ?>">
<?php if($desc !== ''): ?><meta property="og:description" content="<?= h($desc) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= h(abs_url($canon)) ?>">
<?php if($share): ?><meta property="og:image" content="<?= h($share) ?>">
<?php endif; ?>
<meta name="twitter:card" content="<?= $share ? 'summary_large_image' : 'summary' ?>">
<?php endif; ?>
<?php if($page === 'home'): foreach(['google_verify'=>'google-site-verification', 'bing_verify'=>'msvalidate.01'] as $k=>$n) if(trim($S[$k]) !== ''): ?><meta name="<?= $n ?>" content="<?= h(trim($S[$k])) ?>">
<?php endif; endif; ?>
<meta name="theme-color" content="#000000">
<?php if($logo): ?><link rel="icon" href="<?= h(asset($logo)) ?>"><link rel="apple-touch-icon" href="<?= h(asset($logo)) ?>">
<?php else: ?><link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23000'/%3E%3Ctext x='32' y='45' font-family='Arial' font-weight='900' font-size='36' fill='%23d6a649' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
<?php endif; ?>
<?php foreach($schema as $sc): ?><script type="application/ld+json"><?= json_encode($sc, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<style>
:root{
  --bg:#000;--s1:#0a0a0b;--s2:#111113;--s3:#18181b;
  --line:rgba(255,255,255,.08);--line2:rgba(255,255,255,.15);
  --text:#f5f5f7;--muted:#a1a1a6;--dim:#6e6e73;
  --gold:#d6a649;--gold2:#f1cd7c;
  --r:18px;
  --font:-apple-system,BlinkMacSystemFont,"SF Pro Display","Inter","Segoe UI",Roboto,Helvetica,Arial,sans-serif;
  --ease:cubic-bezier(.2,.7,.2,1);
}
*{box-sizing:border-box;margin:0;padding:0}
html{-webkit-text-size-adjust:100%}
body{background:var(--bg);color:var(--text);font-family:var(--font);font-size:16px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
button,input,select,textarea{font:inherit;color:inherit}
button{cursor:pointer;background:none;border:0}
::selection{background:var(--gold);color:#000}
.wrap{width:min(1180px,100% - 48px);margin-inline:auto}
h1,h2,h3{font-weight:600;letter-spacing:-.035em;line-height:1.08}
h1{font-size:clamp(2.4rem,5.4vw,4.6rem)}
h2{font-size:clamp(1.8rem,3.4vw,2.75rem)}
h3{font-size:1.1rem;letter-spacing:-.015em;line-height:1.3}
p{color:var(--muted)}
strong{color:var(--text);font-weight:600}
.label{font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:var(--gold);font-weight:600}
.lead{font-size:clamp(1.05rem,1.4vw,1.2rem);max-width:60ch}
.sub{color:var(--muted)}
section{position:relative}
.sec{padding:120px 0}
.sec-head{display:flex;flex-direction:column;gap:14px;margin-bottom:56px;max-width:720px}
.hair{border-top:1px solid var(--line)}

/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;height:50px;padding:0 26px;border-radius:999px;font-size:.95rem;font-weight:500;letter-spacing:-.01em;
  background:#f5f5f7;color:#000;transition:background .2s,transform .2s var(--ease);box-shadow:inset 0 1px 0 #fff,0 1px 2px rgba(0,0,0,.4)}
.btn:hover{background:#fff;transform:translateY(-1px)}
.btn:active{transform:translateY(0)}
.btn-line{background:transparent;color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.btn-line:hover{background:rgba(255,255,255,.06)}
.btn-sm{height:38px;padding:0 16px;font-size:.84rem}
.btn-wide{width:100%}
.arr{width:17px;height:17px;transition:transform .25s var(--ease)}
a:hover .arr,.btn:hover .arr{transform:translateX(3px)}

/* header + dropdown navigation */
.top{position:sticky;top:0;z-index:40;background:rgba(0,0,0,.8);backdrop-filter:saturate(160%) blur(20px);-webkit-backdrop-filter:saturate(160%) blur(20px);border-bottom:1px solid var(--line)}
.nav{height:72px;display:flex;align-items:center;justify-content:space-between;gap:24px}
.brand{display:flex;align-items:center;gap:12px;font-weight:800;font-size:1.35rem;letter-spacing:-.05em}
.brand img{height:46px;width:46px;object-fit:contain}
.brand small{display:block;font-size:.6rem;font-weight:600;letter-spacing:.2em;color:var(--gold);text-transform:uppercase;line-height:1}
.brand .bt{display:flex;flex-direction:column;gap:4px;line-height:1}
.menu{display:flex;gap:2px;list-style:none;align-items:center}
.menu > li{position:relative}
.menu > li > a,.menu .dd-btn{display:flex;align-items:center;gap:6px;height:40px;padding:0 14px;font-size:.88rem;color:var(--muted);border-radius:10px;transition:color .2s}
.menu > li > a:hover,.menu .dd-btn:hover,.menu > li > a[aria-current],.menu .dd-btn.on{color:var(--text)}
.dd-btn svg{width:10px;height:10px;transition:transform .25s var(--ease)}
.dd-panel{position:absolute;top:calc(100% + 10px);left:50%;min-width:250px;padding:8px;border-radius:16px;background:#111113;
  box-shadow:inset 0 0 0 1px var(--line2),0 30px 60px -20px rgba(0,0,0,.95);opacity:0;visibility:hidden;transform:translate(-50%,-6px);transition:opacity .2s,transform .25s var(--ease),visibility .2s}
.dd-panel::before{content:"";position:absolute;left:0;right:0;top:-12px;height:12px}
.dd-panel a{display:flex;justify-content:space-between;align-items:center;gap:14px;padding:11px 14px;border-radius:10px;font-size:.9rem;color:var(--muted);white-space:nowrap;transition:background .15s,color .15s}
.dd-panel a:hover,.dd-panel a[aria-current]{background:rgba(255,255,255,.06);color:var(--text)}
.dd-panel a small{font-size:.75rem;color:var(--dim)}
.dd-panel hr{border:0;border-top:1px solid var(--line);margin:6px 8px}
.dd:hover .dd-panel,.dd:focus-within .dd-panel,.dd.open .dd-panel{opacity:1;visibility:visible;transform:translate(-50%,0)}
.dd:hover .dd-btn svg,.dd.open .dd-btn svg{transform:rotate(180deg)}
.tools{display:flex;align-items:center;gap:8px}
.cart-link{display:flex;align-items:center;gap:8px;height:40px;padding:0 16px;border-radius:999px;font-size:.86rem;box-shadow:inset 0 0 0 1px var(--line2);transition:box-shadow .2s}
.cart-link:hover{box-shadow:inset 0 0 0 1px rgba(255,255,255,.35)}
.cart-link svg{width:16px;height:16px}
.cart-link b{font-weight:600;color:var(--gold2)}
.burger{display:none;width:40px;height:40px;place-items:center;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2)}
.burger svg{width:17px;height:17px}
.flash{padding:14px 0;font-size:.9rem;border-bottom:1px solid var(--line);background:var(--s1)}
.flash.err{color:#ffb4ab}

/* 3D primitives */
.box,.part{position:absolute;transform-style:preserve-3d}
.device,.crate,.qr{position:relative;transform-style:preserve-3d}
.f{position:absolute;left:0;top:0;overflow:hidden;backface-visibility:hidden;-webkit-backface-visibility:hidden}
.body .fr,.body .bk{background:linear-gradient(155deg,#2a2a2e 0%,#141416 35%,#070708 100%)}
.body .fr::after,.body .bk::after{content:"";position:absolute;inset:0;background:linear-gradient(105deg,transparent 30%,rgba(255,255,255,.08) 44%,transparent 58%)}
.body .lt,.body .rt{background:linear-gradient(90deg,#0a0a0b,#232326 50%,#0a0a0b)}
.body .tp{background:#2a2a2e}
.body .bt{background:#0c0c0d;display:grid;place-items:center}
.body .bt::before{content:"";width:34%;height:24%;border-radius:20px;background:#000;box-shadow:inset 0 0 0 1px #3a3a3e}
.tip .fr,.tip .bk,.tip .lt,.tip .rt{background:linear-gradient(90deg,#6a6a70,#ececf0 32%,#a4a4aa 55%,#f7f7f9 76%,#66666c)}
.tip .tp{background:linear-gradient(#dcdce0,#9c9ca2);display:grid;place-items:center}
.tip .tp::before{content:"";width:46%;height:28%;border-radius:20px;background:#111;box-shadow:inset 0 2px 3px #000}
.tip .bt{background:#1c1c1e}
.dv{position:absolute;inset:0;z-index:1;display:flex;flex-direction:column;align-items:center;padding:1.1em .7em 1em;gap:.85em}
.dv-logo{font-weight:900;font-size:2.1em;letter-spacing:-.06em;line-height:1;background:linear-gradient(180deg,var(--gold2),var(--gold) 60%,#9c7426);-webkit-background-clip:text;background-clip:text;color:transparent}
.dv-scr{width:74%;border-radius:.5em;background:#030303;border:1px solid #2c2c30;padding:.5em .4em;display:flex;flex-direction:column;align-items:center;gap:.4em;box-shadow:0 0 1em rgba(241,205,124,.12)}
.dv-scr b{font-size:.95em;font-weight:600;letter-spacing:.02em;color:var(--gold2);text-shadow:0 0 .6em rgba(241,205,124,.6);line-height:1}
.dv-scr i{display:block;width:80%;height:.32em;border-radius:1em;background:linear-gradient(90deg,var(--gold2) 78%,#1d1d20 78%);box-shadow:0 0 .5em rgba(241,205,124,.35)}
.dv-ln{flex:1;width:1px;max-height:5em;background:linear-gradient(transparent,rgba(255,255,255,.22),transparent)}
.dv-ed{font-size:.52em;letter-spacing:.3em;color:#8e8e94;font-weight:600;white-space:nowrap}
.dv-bk{position:absolute;inset:0;z-index:1;display:grid;place-items:center}
.dv-bk span{writing-mode:vertical-rl;transform:rotate(180deg);font-size:.56em;letter-spacing:.34em;color:#7c7c82;font-weight:600;white-space:nowrap}
.case .fr,.case .bk,.case .lt,.case .rt{background:linear-gradient(160deg,#26262a,#0d0d0e);box-shadow:inset 0 0 0 1px rgba(255,255,255,.08);display:grid;place-items:center}
.case .tp{background:linear-gradient(135deg,#323236,#161618);box-shadow:inset 0 0 0 1px rgba(255,255,255,.12);display:grid;place-items:center}
.case .bt{background:#050505}
.cr-lbl{text-align:center;line-height:1}
.cr-lbl b{display:block;font-size:1.7em;font-weight:800;letter-spacing:-.05em;color:#f0f0f2}
.cr-lbl span{display:block;margin-top:.35em;font-size:.45em;letter-spacing:.24em;color:var(--gold);font-weight:600}
.cr-tape{position:absolute;left:44%;width:12%;top:0;bottom:0;background:linear-gradient(90deg,#9c7426,var(--gold2),#9c7426);opacity:.85}
.cr-top{position:relative;font-weight:900;font-size:1.05em;letter-spacing:-.05em;color:#e9e9ec;transform:rotate(-90deg)}
.plate .fr{background:linear-gradient(155deg,#202023,#0b0b0c);box-shadow:inset 0 0 0 1px rgba(255,255,255,.1);padding:20px}
.plate .bk{background:#0b0b0c}
.plate .lt,.plate .rt,.plate .tp,.plate .bt{background:linear-gradient(90deg,#3a3a3e,#1a1a1c)}
.qr-grid{display:grid;grid-template-columns:repeat(13,1fr);gap:2px;width:100%;height:100%}
.qr-grid i{background:#1c1c1f;border-radius:1px}
.qr-grid i.on{background:#ececef}
.qr-scan{position:absolute;left:14px;right:14px;height:1px;top:16%;background:var(--gold2);box-shadow:0 0 14px 2px rgba(241,205,124,.55);animation:scan 3.2s ease-in-out infinite}
@keyframes scan{0%,100%{top:14%}50%{top:84%}}
.photo{width:180px;height:180px;border-radius:16px;overflow:hidden;background:#0e0e10;box-shadow:inset 0 0 0 1px var(--line2),0 30px 40px -20px rgba(0,0,0,.9)}
.photo img{width:100%;height:100%;object-fit:cover}
.photo.big{width:380px;height:380px;border-radius:22px}

/* stages */
.stage{position:relative;display:grid;place-items:center;perspective:1500px}
.stage::before{content:"";position:absolute;inset:8% 10% 0;background:radial-gradient(50% 45% at 50% 45%,rgba(255,255,255,.085),transparent 70%);pointer-events:none}
.stage .floor{position:absolute;left:50%;bottom:8%;width:58%;height:40px;transform:translateX(-50%);background:radial-gradient(closest-side,rgba(0,0,0,.95),transparent);filter:blur(6px)}
.stage .floor::after{content:"";position:absolute;inset:-6px -10%;border-radius:50%;background:radial-gradient(closest-side,rgba(214,166,73,.08),transparent)}
.tilt{transform-style:preserve-3d;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transition:transform .8s var(--ease)}
.spin{transform-style:preserve-3d;animation:spin 26s linear infinite}
.sway{transform-style:preserve-3d;animation:sway 9s ease-in-out infinite}
.float{transform-style:preserve-3d;animation:float 7s ease-in-out infinite}
.obj{transform-style:preserve-3d}
@keyframes spin{from{transform:rotateX(-7deg) rotateY(0)}to{transform:rotateX(-7deg) rotateY(360deg)}}
@keyframes sway{0%,100%{transform:rotateX(-18deg) rotateY(-34deg)}50%{transform:rotateX(-14deg) rotateY(-14deg)}}
@keyframes float{0%,100%{transform:translateY(-8px)}50%{transform:translateY(8px)}}
.sway .photo,.spin .photo{animation:none}

/* hero */
.hero{padding:64px 0 40px;overflow:hidden}
.hero-grid{display:grid;grid-template-columns:1.1fr .9fr;align-items:center;gap:32px;min-height:min(78vh,720px)}
.hero-copy{display:flex;flex-direction:column;gap:26px}
.hero h1 .t2{display:block;margin-top:14px;font-size:.5em;letter-spacing:-.025em;color:var(--muted);font-weight:500;line-height:1.2}
.ctas{display:flex;gap:12px;flex-wrap:wrap;margin-top:6px}
.hero .stage{height:620px}
.hero .scale{transform:scale(1.25);transform-style:preserve-3d}

/* trust */
.trust{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.trust div{padding:34px 28px 36px;display:flex;flex-direction:column;gap:10px}
.trust div+div{border-left:1px solid var(--line)}
.trust svg{width:22px;height:22px;stroke:var(--gold);margin-bottom:8px}
.trust h3{font-size:.98rem}
.trust p{font-size:.88rem}

/* collection cards */
.cols{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.col,.pcard{border-radius:var(--r);background:linear-gradient(180deg,var(--s2),var(--s1));box-shadow:inset 0 0 0 1px var(--line);transition:transform .5s var(--ease),box-shadow .5s}
.col:hover,.pcard:hover{transform:translateY(-4px);box-shadow:inset 0 0 0 1px var(--line2),0 30px 60px -30px rgba(0,0,0,.9)}
.col{display:flex;flex-direction:column;overflow:hidden}
.col .stage{height:300px}
.col .obj,.pcard .obj{transform:rotateX(-10deg) rotateY(-28deg);transition:transform 1.1s var(--ease)}
.col:hover .obj,.pcard:hover .obj{transform:rotateX(-10deg) rotateY(152deg)}
.col .obj.c,.pcard .obj.c{transform:rotateX(-22deg) rotateY(-38deg)}
.col:hover .obj.c,.pcard:hover .obj.c{transform:rotateX(-22deg) rotateY(-218deg)}
.pcard .obj.p{transform:rotateX(8deg) rotateY(-14deg)}
.pcard:hover .obj.p{transform:rotateX(0) rotateY(10deg)}
.col-body{padding:4px 30px 30px;display:flex;flex-direction:column;gap:10px;flex:1}
.col-body p{font-size:.92rem}
.col-body .go{margin-top:auto;padding-top:14px;display:flex;align-items:center;gap:8px;font-size:.88rem;font-weight:500}

/* why */
.why{display:grid;grid-template-columns:.9fr 1.1fr;gap:64px;align-items:start}
.why p{font-size:clamp(1.05rem,1.5vw,1.25rem);line-height:1.65}

/* faq */
.faq{border-top:1px solid var(--line)}
.faq details{border-bottom:1px solid var(--line)}
.faq summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:24px;padding:26px 0}
.faq summary::-webkit-details-marker{display:none}
.faq summary h3{font-size:1.08rem;font-weight:500}
.pm{position:relative;flex:none;width:14px;height:14px}
.pm::before,.pm::after{content:"";position:absolute;left:0;top:6.5px;width:14px;height:1px;background:var(--text);transition:transform .3s var(--ease)}
.pm::after{transform:rotate(90deg)}
.faq details[open] .pm::after{transform:rotate(0)}
.faq details p{padding:0 48px 28px 0;max-width:72ch}
.faq-wrap{display:grid;grid-template-columns:.8fr 1.2fr;gap:64px;align-items:start}

/* page header */
.ph{padding:76px 0 84px;border-bottom:1px solid var(--line);overflow:hidden}
.ph-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:40px;align-items:center}
.ph-copy{display:flex;flex-direction:column;gap:22px;max-width:780px}
.ph h1{font-size:clamp(2.2rem,4.6vw,3.9rem)}
.ph h1 .t2{display:block;margin-top:10px;font-size:.52em;color:var(--muted);font-weight:500;letter-spacing:-.025em}
.ph .stage{height:420px}
.crumbs{display:flex;flex-wrap:wrap;gap:8px;font-size:.8rem;color:var(--dim)}
.crumbs a:hover{color:var(--text)}

/* shop */
.filters{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:40px}
.filters a{height:36px;padding:0 16px;display:inline-flex;align-items:center;border-radius:999px;font-size:.85rem;color:var(--muted);box-shadow:inset 0 0 0 1px var(--line);transition:all .2s}
.filters a:hover{color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.filters a[aria-current]{background:#f5f5f7;color:#000;box-shadow:none}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:18px}
.pcard{display:flex;flex-direction:column}
.pcard-link{display:flex;flex-direction:column;flex:1}
.stage-sm{height:250px;display:grid;place-items:center;perspective:1000px;position:relative}
.stage-sm::before{content:"";position:absolute;inset:10%;background:radial-gradient(closest-side,rgba(255,255,255,.07),transparent);pointer-events:none}
.badge{position:absolute;top:16px;left:16px;font-size:.72rem;padding:4px 10px;border-radius:999px;background:var(--s3);box-shadow:inset 0 0 0 1px var(--line2);color:var(--muted)}
.pcard-body{padding:0 22px;display:flex;flex-direction:column;gap:4px}
.pcard-body h3{font-size:1rem}
.pcard-body p{font-size:.84rem;color:var(--dim)}
.pcard-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:18px 22px 22px}
.price{font-weight:600;font-size:1.02rem;letter-spacing:-.01em}
.guide{display:grid;grid-template-columns:repeat(3,1fr);border-top:1px solid var(--line)}
.guide div{padding:36px 32px 8px 0;display:flex;flex-direction:column;gap:12px}
.guide div+div{padding-left:32px;border-left:1px solid var(--line)}
.guide p{font-size:.94rem}

/* specs */
.specs{width:100%;border-collapse:collapse;border-top:1px solid var(--line)}
.specs th,.specs td{text-align:left;padding:20px 0;border-bottom:1px solid var(--line);font-size:.95rem;vertical-align:top}
.specs thead th{font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dim);font-weight:600}
.specs tbody th{font-weight:500;width:42%;padding-right:20px}
.specs td{color:var(--muted)}

/* product page */
.pd{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center;padding:40px 0 100px}
.pd .stage{height:600px;border-radius:24px;background:linear-gradient(180deg,var(--s1),#000);box-shadow:inset 0 0 0 1px var(--line)}
.pd .scale{transform:scale(1.2);transform-style:preserve-3d}
.pd .scale.p{transform:none}
.pd-info{display:flex;flex-direction:column;gap:22px}
.pd-info h1{font-size:clamp(2rem,3.6vw,3rem)}
.pd-info .desc{white-space:pre-line}
.pd-price{font-size:1.6rem;font-weight:600;letter-spacing:-.02em}
.tags{display:flex;gap:8px;flex-wrap:wrap}
.tag{font-size:.75rem;padding:5px 12px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2);color:var(--muted)}
.buy{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.qty{display:inline-flex;align-items:center;height:50px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2)}
.qty button{width:44px;height:100%;font-size:1.2rem;color:var(--muted)}
.qty button:hover{color:var(--text)}
.qty input{width:44px;text-align:center;background:none;border:0;outline:none;font-weight:600;-moz-appearance:textfield}
.qty input::-webkit-inner-spin-button{-webkit-appearance:none}
.pd .specs th,.pd .specs td{padding:13px 0;font-size:.88rem}

/* rows / steps */
.rows{border-top:1px solid var(--line)}
.row{display:grid;grid-template-columns:.85fr 1.15fr;gap:48px;padding:40px 0;border-bottom:1px solid var(--line)}
.row p{font-size:1.02rem;max-width:62ch}
.row h2{font-size:clamp(1.4rem,2.2vw,1.8rem)}
.row h3{font-size:1.25rem}
.steps{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.step{padding:34px 30px 38px;border-radius:var(--r);background:linear-gradient(180deg,var(--s2),var(--s1));box-shadow:inset 0 0 0 1px var(--line);display:flex;flex-direction:column;gap:12px}
.step .n{font-size:3.4rem;font-weight:700;letter-spacing:-.06em;line-height:1;color:transparent;-webkit-text-stroke:1px var(--gold);margin-bottom:18px}
.step p{font-size:.93rem}

/* forms / cart / checkout */
.form{display:flex;flex-direction:column;gap:14px}
.fs{border:0;padding:0 0 34px;margin-bottom:34px;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:14px}
.fs legend{font-size:1.15rem;font-weight:600;letter-spacing:-.02em;margin-bottom:18px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.three{display:grid;grid-template-columns:2fr 1.2fr 1fr;gap:14px}
.fld{display:flex;flex-direction:column;gap:7px}
.fld label{font-size:.8rem;color:var(--muted)}
.fld input,.fld select,.fld textarea{height:50px;padding:0 16px;background:var(--s1);border:1px solid var(--line2);border-radius:12px;outline:none;transition:border-color .2s,box-shadow .2s;font-size:.95rem;width:100%}
.fld select{appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%23a1a1a6' stroke-width='1.5'%3E%3Cpath d='m1 1.5 5 5 5-5'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center;padding-right:40px}
.fld textarea{height:auto;min-height:120px;padding:14px 16px;resize:vertical}
.fld input:focus,.fld select:focus,.fld textarea:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(214,166,73,.12)}
.opts{display:flex;flex-direction:column;gap:10px}
.opt{display:flex;align-items:center;gap:14px;padding:16px 18px;border-radius:12px;border:1px solid var(--line2);cursor:pointer;transition:border-color .2s,background .2s}
.opt:has(input:checked){border-color:var(--gold);background:rgba(214,166,73,.05)}
.opt input{accent-color:var(--gold);width:18px;height:18px}
.opt .t{flex:1;display:flex;flex-direction:column}
.opt .t small{color:var(--dim);font-size:.82rem}
.check{display:flex;gap:12px;align-items:flex-start;font-size:.9rem;color:var(--muted);cursor:pointer}
.check input{accent-color:var(--gold);width:18px;height:18px;margin-top:2px;flex:none}
.check a{color:var(--text);text-decoration:underline;text-underline-offset:3px}
.note{font-size:.85rem;color:var(--muted);padding:16px 18px;border-radius:12px;background:var(--s1);border:1px solid var(--line)}
.errs{padding:18px 22px;border-radius:12px;border:1px solid rgba(255,140,120,.35);background:rgba(255,90,60,.06);margin-bottom:34px;font-size:.92rem}
.errs ul{margin:8px 0 0 18px;color:#ffb4ab}
.hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.co{display:grid;grid-template-columns:1.25fr .75fr;gap:64px;align-items:start}
.summary{position:sticky;top:100px;padding:28px;border-radius:var(--r);background:linear-gradient(180deg,var(--s2),var(--s1));box-shadow:inset 0 0 0 1px var(--line)}
.summary h2{font-size:1.15rem;letter-spacing:-.02em;margin-bottom:18px}
.sl{display:flex;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid var(--line);font-size:.9rem}
.sl small{display:block;color:var(--dim);font-size:.8rem}
.sl .m{color:var(--muted)}
.tot{display:flex;justify-content:space-between;padding-top:18px;font-size:1.2rem;font-weight:600;letter-spacing:-.02em}
.cart-table{width:100%;border-collapse:collapse;border-top:1px solid var(--line)}
.cart-table td{padding:22px 0;border-bottom:1px solid var(--line);vertical-align:middle}
.thumb{width:96px;height:96px;border-radius:14px;background:var(--s1);box-shadow:inset 0 0 0 1px var(--line);display:grid;place-items:center;perspective:700px;overflow:hidden}
.thumb .obj{transform:rotateX(-10deg) rotateY(-28deg) scale(.55)}
.thumb .obj.c{transform:rotateX(-22deg) rotateY(-38deg) scale(.6)}
.thumb .obj.p{transform:scale(.5)}
.cart-table .nm{font-weight:500}
.cart-table .nm small{display:block;color:var(--dim);font-size:.82rem;font-weight:400}
.cart-table .r{text-align:right;white-space:nowrap}
.cart-table .qty{height:42px}
.cart-table .qty button{width:38px}
.rm{font-size:.8rem;color:var(--dim);text-decoration:underline;text-underline-offset:3px;margin-top:6px}
.rm:hover{color:var(--text)}
.cart-foot{display:flex;justify-content:space-between;align-items:flex-start;gap:30px;margin-top:30px;flex-wrap:wrap}
.cart-foot .sumbox{min-width:320px;display:flex;flex-direction:column;gap:12px}
.empty{padding:60px 0;display:flex;flex-direction:column;align-items:flex-start;gap:20px}
.contact{display:grid;grid-template-columns:.9fr 1.1fr;gap:64px;align-items:start}
.ch{padding:24px 0;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:4px}
.ch:first-child{border-top:1px solid var(--line)}
.ch span{font-size:.82rem;color:var(--dim)}
.ch a,.ch b{font-size:1.05rem;font-weight:500}
.ch a:hover{color:var(--gold2)}
.done{max-width:720px;padding:80px 0 120px;display:flex;flex-direction:column;gap:22px}
.ref{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:1rem;padding:6px 12px;border-radius:8px;background:var(--s2);box-shadow:inset 0 0 0 1px var(--line2);color:var(--gold2)}

/* footer */
.foot{border-top:1px solid var(--line);padding:72px 0 36px;margin-top:40px}
.foot-grid{display:grid;grid-template-columns:1.6fr 1fr 1fr 1fr;gap:40px}
.foot-grid p{font-size:.88rem;max-width:36ch;margin-top:16px}
.foot h4{font-size:.72rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dim);font-weight:600;margin-bottom:16px}
.foot ul{list-style:none;display:flex;flex-direction:column;gap:10px}
.foot ul a{font-size:.9rem;color:var(--muted)}
.foot ul a:hover{color:var(--text)}
.legal{margin-top:64px;padding-top:24px;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:.8rem;color:var(--dim)}

/* age gate */
.age{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:24px;background:rgba(0,0,0,.86);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.age[hidden]{display:none}
.age-card{width:min(420px,100%);padding:40px 36px;border-radius:24px;background:linear-gradient(180deg,var(--s2),var(--s1));box-shadow:inset 0 0 0 1px var(--line2),0 40px 80px -20px #000;text-align:center;display:flex;flex-direction:column;align-items:center;gap:16px}
.age-card img{width:120px;height:120px;object-fit:contain}
.age-card .word{font-weight:800;font-size:1.6rem;letter-spacing:-.05em}
.age-card h2{font-size:1.6rem}
.age-card .ctas{justify-content:center}

/* reveal */
.rv{opacity:0;transform:translateY(18px);transition:opacity .9s var(--ease),transform .9s var(--ease)}
.rv.in{opacity:1;transform:none}

@media (max-width:1040px){
  .burger{display:grid}
  .menu{display:none}
  .menu.open{display:flex;flex-direction:column;align-items:stretch;position:absolute;top:72px;left:0;right:0;max-height:calc(100vh - 72px);overflow:auto;padding:8px 24px 28px;background:#000;border-bottom:1px solid var(--line)}
  .menu.open > li{border-bottom:1px solid var(--line)}
  .menu.open > li > a,.menu.open .dd-btn{height:56px;padding:0;font-size:1.02rem;color:var(--text);width:100%;justify-content:space-between}
  .menu.open .dd-panel{position:static;opacity:1;visibility:visible;transform:none;box-shadow:none;background:none;padding:0 0 12px;display:none;min-width:0}
  .menu.open .dd.open .dd-panel{display:block}
  .menu.open .dd-panel a{padding:10px 0}
  .menu.open .dd-panel a:hover{background:none}
  .hero-grid,.ph-grid,.why,.faq-wrap,.pd,.co,.contact{grid-template-columns:1fr}
  .hero-grid{min-height:0}
  .hero .stage{height:520px}
  .hero .scale{transform:scale(1.05)}
  .trust{grid-template-columns:1fr 1fr}
  .trust div:nth-child(3){border-left:0}
  .trust div:nth-child(n+3){border-top:1px solid var(--line)}
  .cols,.steps{grid-template-columns:1fr}
  .guide{grid-template-columns:1fr}
  .guide div,.guide div+div{padding:28px 0;border-left:0}
  .guide div+div{border-top:1px solid var(--line)}
  .row{grid-template-columns:1fr;gap:12px}
  .foot-grid{grid-template-columns:1fr 1fr}
  .summary{position:static}
  .pd .stage{height:460px}
  .photo.big{width:300px;height:300px}
}
@media (max-width:640px){
  .wrap{width:min(1180px,100% - 36px)}
  .sec{padding:84px 0}
  .brand small{display:none}
  .brand img{height:40px;width:40px}
  .hero .stage{height:430px}
  .hero .scale{transform:scale(.9)}
  .ph .stage{height:340px}
  .trust{grid-template-columns:1fr}
  .trust div+div{border-left:0;border-top:1px solid var(--line)}
  .two,.three{grid-template-columns:1fr}
  .cart-table .thumb{display:none}
  .cart-foot .sumbox{min-width:0;width:100%}
  .foot-grid{grid-template-columns:1fr}
  .pd .stage{height:400px}
  .pd .scale{transform:scale(.95)}
  .photo.big{width:260px;height:260px}
}
@media (prefers-reduced-motion:reduce){
  .spin,.sway,.float,.qr-scan{animation:none}
  .rv{opacity:1;transform:none}
}
</style>
</head>
<body>

<?php if(!$age_ok): ?>
<div class="age" id="age">
  <div class="age-card">
    <?= $logo ? '<img src="'.h(asset($logo)).'" alt="Hitz">' : '<span class="word">HITZ</span>' ?>
    <h2>Are you 21 or older?</h2>
    <p>You must be 21 or older to enter this website.</p>
    <div class="ctas"><button class="btn" id="ageYes" type="button">I’m 21 or older</button><a class="btn btn-line" href="https://www.google.com">Exit</a></div>
  </div>
</div>
<?php endif; ?>

<header class="top">
  <div class="wrap nav">
    <a class="brand" href="<?= h(url()) ?>" aria-label="<?= h($S['brand']) ?> home">
      <?php if($logo): ?><img src="<?= h(asset($logo)) ?>" alt="" width="46" height="46"><?php endif; ?>
      <span class="bt">HITZ<small>Official Store</small></span>
    </a>
    <ul class="menu" id="menu">
      <li class="dd">
        <button class="dd-btn<?= $in_shop ? ' on' : '' ?>" type="button" aria-expanded="false">Shop <svg viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.4"><path d="m1 1 4 4 4-4"/></svg></button>
        <div class="dd-panel">
          <a href="<?= h(url('shop')) ?>"<?= $path === 'shop' ? ' aria-current="page"' : '' ?>>Shop All <small><?= count($PRODUCTS) ?></small></a>
          <?php if($menu_cats): ?><hr><?php endif; ?>
          <?php foreach($menu_cats as $k=>$c): ?><a href="<?= h(url($c['slug'])) ?>"<?= $cat_key === $k ? ' aria-current="page"' : '' ?>><?= h($c['name']) ?> <small><?= count(cat_products($STORE, $k)) ?></small></a><?php endforeach; ?>
        </div>
      </li>
      <li class="dd">
        <button class="dd-btn<?= isset($SUPPORT_NAV[$path]) ? ' on' : '' ?>" type="button" aria-expanded="false">Support <svg viewBox="0 0 10 6" fill="none" stroke="currentColor" stroke-width="1.4"><path d="m1 1 4 4 4-4"/></svg></button>
        <div class="dd-panel">
          <?php foreach($SUPPORT_NAV as $p=>$label): ?><a href="<?= h(url($p)) ?>"<?= $path === $p ? ' aria-current="page"' : '' ?>><?= h($label) ?></a><?php endforeach; ?>
        </div>
      </li>
      <li><a href="<?= h(url('about')) ?>"<?= $path === 'about' ? ' aria-current="page"' : '' ?>>About</a></li>
    </ul>
    <div class="tools">
      <a class="cart-link" href="<?= h(url('cart')) ?>" aria-label="Cart, <?= cart_count() ?> items"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 7h14l-1.2 11.1a2 2 0 0 1-2 1.9H8.2a2 2 0 0 1-2-1.9Z"/><path d="M9 10V6a3 3 0 0 1 6 0v4"/></svg>Cart <b><?= cart_count() ?></b></a>
      <button class="burger" id="burger" type="button" aria-label="Menu" aria-controls="menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 8h16M4 16h16"/></svg></button>
    </div>
  </div>
</header>
<?php foreach($flashes as [$type, $msg]): ?><div class="flash <?= $type === 'err' ? 'err' : '' ?>"><div class="wrap"><?= h($msg) ?></div></div><?php endforeach; ?>

<main>
<?php if($page === 'home'):
  $disp = $CATS['disposables']; $ws = $CATS['wholesale']; ?>

  <section class="hero" id="hero">
    <div class="wrap hero-grid">
      <div class="hero-copy">
        <h1>Authentic Hitz 2G Disposables <span class="t2">— Engineered for Pure Flavor &amp; Maximum Potency</span></h1>
        <p class="lead">Experience the next generation of Liquid Diamonds + Live Resin. Every Hitz Gen 7 and Infinity 2G disposable is third-party lab tested, QR-verifiable, and shipped discreetly across the US.</p>
        <div class="ctas">
          <a class="btn" href="<?= h(url('shop')) ?>">Shop All Hitz 2G Flavors <?= arrow() ?></a>
          <a class="btn btn-line" href="<?= h(url($ws['slug'])) ?>">Wholesale 10+ Master Cases</a>
        </div>
      </div>
      <div class="stage" aria-hidden="true">
        <div class="floor"></div>
        <div class="scale"><div class="tilt" id="tilt"><div class="float"><div class="spin"><?= device(128, 'GEN 7') ?></div></div></div></div>
      </div>
    </div>
  </section>

  <div class="wrap">
    <div class="trust">
      <div class="rv"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6Z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></svg><h3>100% Authentic &amp; QR Verified</h3><p>Scratch-and-scan COA verification on every factory-sealed box.</p></div>
      <div class="rv"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3s6 6.4 6 11a6 6 0 0 1-12 0c0-4.6 6-11 6-11Z"/></svg><h3>Zero Fillers, Ever</h3><p>0% PG, VG, MCT oil, or Vitamin E acetate. Pure cannabis extract + cannabis-derived terpenes.</p></div>
      <div class="rv"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="7" y="7" width="10" height="10" rx="2"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/></svg><h3>Next-Gen Postless Hardware</h3><p>Anti-clog ceramic core with USB-C fast charging and digital battery/oil display.</p></div>
      <div class="rv"><svg viewBox="0 0 24 24" fill="none" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8 12 3 3 8v8l9 5 9-5Z"/><path d="m3 8 9 5 9-5M12 13v8"/></svg><h3>Fast, Discreet US Shipping</h3><p>Unmarked packaging with full tracking dispatched within 24 hours.</p></div>
    </div>
  </div>

  <section class="sec">
    <div class="wrap">
      <div class="sec-head rv"><h2>Explore the Complete Hitz Lineup</h2></div>
      <div class="cols">
        <a class="col rv" href="<?= h(url($disp['slug'])) ?>">
          <div class="stage"><div class="obj"><?= device(78, 'GEN 7') ?></div></div>
          <div class="col-body"><h3>Hitz Gen 7 2G Disposables</h3><p>Upgraded dual-airflow ceramic hardware paired with ultra-potent Liquid Diamonds + Live Resin across Indica, Sativa, and Hybrid strains.</p><span class="go">Shop Gen 7 <?= arrow() ?></span></div>
        </a>
        <a class="col rv" href="<?= h(url($disp['slug'])) ?>">
          <div class="stage"><div class="obj"><?= device(78, 'INFINITY') ?></div></div>
          <div class="col-body"><h3>Hitz Infinity Edition 2G</h3><p>Limited-edition flavor drops crafted with exotic cannabis-derived terpenes for smooth, full-spectrum clouds from first pull to last.</p><span class="go">Shop Infinity <?= arrow() ?></span></div>
        </a>
        <a class="col rv" href="<?= h(url($ws['slug'])) ?>">
          <div class="stage"><div class="obj c"><?= crate(130, 100) ?></div></div>
          <div class="col-body"><h3>Hitz Wholesale (10–100 Packs)</h3><p>Direct-from-distributor master boxes built for smoke shops, resellers, and bulk buyers looking for maximum margins.</p><span class="go">Shop Wholesale <?= arrow() ?></span></div>
        </a>
      </div>
    </div>
  </section>

  <section class="sec hair">
    <div class="wrap why">
      <div class="rv" style="display:flex;flex-direction:column;gap:14px"><span class="label">Why Choose Hitz?</span><h2>Why Vapers &amp; Retailers Trust Hitz 2G Disposables</h2></div>
      <p class="rv">Not all 2-gram disposables are built the same. Cheap distillate pens burn hot, clog halfway through, and rely on harsh botanical flavorings. Hitz solves every one of those pain points by combining high-purity <strong>THCA Liquid Diamonds</strong> with terpene-rich <strong>Live Resin</strong>, housed inside precision-calibrated low-voltage ceramic hardware. The result is strain-authentic flavor, consistent vapor density, and lab-verified purity in every 2.0G device.</p>
    </div>
  </section>

  <section class="sec hair">
    <div class="wrap faq-wrap">
      <h2 class="rv">Frequently Asked Questions About Hitz</h2>
      <div class="rv"><?= faq_list('home') ?></div>
    </div>
  </section>

<?php elseif($page === 'shop'):
  $strains = array_values(array_unique(array_filter(array_map(fn($p)=>$p['strain'] ?? '', $PRODUCTS))));
  usort($strains, fn($a, $b)=>array_search($a, ['Indica','Sativa','Hybrid']) <=> array_search($b, ['Indica','Sativa','Hybrid']));
  $fs = is_string($_GET['strain'] ?? null) && in_array($_GET['strain'], $strains, true) ? $_GET['strain'] : '';
  $fc = is_string($_GET['cat'] ?? null) && isset($CATS[$_GET['cat']]) ? $_GET['cat'] : '';
  $ids = array_keys(array_filter($PRODUCTS, fn($p)=>($fs === '' || ($p['strain'] ?? '') === $fs) && ($fc === '' || in_array($fc, $p['cats'] ?? [], true))));
  $q = fn($k, $v)=>h(url('shop').(!empty($S['pretty_urls']) ? '?' : '&').$k.'='.rawurlencode($v)); ?>

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Shop All', null]]) ?>
    <h1>Shop All Hitz Products</h1>
    <p class="lead">Browse our complete, in-stock catalog of authentic <strong>Hitz 2G Disposables</strong> and <strong>Wholesale Master Cases</strong>. Filter by strain type (Indica, Sativa, Hybrid), edition, or pack size to find your exact match—all backed by our authenticity guarantee and competitive direct pricing.</p>
  </div></section>

  <section class="sec" style="padding-top:56px"><div class="wrap">
    <nav class="filters" aria-label="Filter products">
      <a href="<?= h(url('shop')) ?>"<?= $fs === '' && $fc === '' ? ' aria-current="true"' : '' ?>>All</a>
      <?php foreach($strains as $s): ?><a href="<?= $q('strain', $s) ?>"<?= $fs === $s ? ' aria-current="true"' : '' ?>><?= h($s) ?></a><?php endforeach; ?>
      <?php foreach($menu_cats as $k=>$c): ?><a href="<?= $q('cat', $k) ?>"<?= $fc === $k ? ' aria-current="true"' : '' ?>><?= h($c['name']) ?></a><?php endforeach; ?>
    </nav>
    <?= product_grid($ids) ?>
  </div></section>

  <section class="sec hair"><div class="wrap">
    <div class="sec-head rv"><h2>How to Choose the Right Hitz 2G Strain</h2></div>
    <div class="guide">
      <div class="rv"><h3>Indica Strains — Deep Relaxation &amp; Evening Unwind</h3><p>Ideal for nighttime sessions, body relief, and stress-free winding down. Expect rich, earthy, dessert, and berry terpene profiles.</p></div>
      <div class="rv"><h3>Sativa Strains — Uplifting Energy &amp; Daytime Focus</h3><p>Crafted for creative momentum, social energy, and clear-headed elevation with bright citrus, tropical, and piney notes.</p></div>
      <div class="rv"><h3>Hybrid Strains — Balanced Euphoria Anytime</h3><p>The best of both worlds—delivering an upbeat mental lift paired with smooth physical calm suitable for morning, afternoon, or night.</p></div>
    </div>
  </div></section>

<?php elseif($page === 'collection'): ?>

  <section class="ph"><div class="wrap ph-grid">
    <div class="ph-copy">
      <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
      <h1>Hitz 2G Disposables <span class="t2">— Gen 7 &amp; Infinity Editions</span></h1>
      <p class="lead">Engineered for heavy hitters and flavor chasers alike, the <strong>Hitz 2G Disposable</strong> lineup packs two full grams of lab-tested Liquid Diamonds and Live Resin into a sleek, pocket-ready device.</p>
    </div>
    <div class="stage" aria-hidden="true"><div class="floor"></div><div class="float"><div class="spin"><?= device(108, 'INFINITY') ?></div></div></div>
  </div></section>

  <section class="sec" style="padding-top:72px"><div class="wrap"><?= product_grid(array_keys(cat_products($STORE, $cat_key))) ?></div></section>

  <section class="sec hair"><div class="wrap faq-wrap">
    <h2 class="rv">Hardware &amp; Extract Specs</h2>
    <table class="specs rv">
      <thead><tr><th>Specification</th><th>Hitz 2G Standard</th></tr></thead>
      <tbody><?php foreach($SPECS as $k=>$v): ?><tr><th><?= h($k) ?></th><td><?= h($v) ?></td></tr><?php endforeach; ?></tbody>
    </table>
  </div></section>

  <section class="sec hair"><div class="wrap faq-wrap">
    <h2 class="rv">Category FAQ</h2>
    <div class="rv"><?= faq_list('collection') ?></div>
  </div></section>

<?php elseif($page === 'wholesale'): ?>

  <section class="ph"><div class="wrap ph-grid">
    <div class="ph-copy">
      <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
      <h1>Hitz Wholesale &amp; Bulk Master Cases (10+ Packs)</h1>
      <p class="lead">Maximize your retail margins with factory-sealed Hitz 2G master boxes. Starting at 10-packs and scaling to 100-pack cases, every wholesale order ships fast, discreet, and ready for display.</p>
      <div class="ctas"><a class="btn" href="#cases">Browse Wholesale Cases <?= arrow() ?></a></div>
    </div>
    <div class="stage" aria-hidden="true"><div class="floor"></div><div class="float"><div class="sway"><?= crate(200, 100) ?></div></div></div>
  </div></section>

  <section class="sec" id="cases" style="padding-top:72px"><div class="wrap"><?= product_grid(array_keys(cat_products($STORE, $cat_key))) ?></div></section>

  <section class="sec hair"><div class="wrap">
    <div class="sec-head rv"><h2>Built for High-Volume Retailers &amp; Resellers</h2></div>
    <div class="rows">
      <div class="row rv"><h3>Tiered Per-Unit Savings</h3><p>The larger your case size (10, 25, 50, or 100-pack), the lower your landed unit cost—giving you room to beat local competitors while keeping healthy margins.</p></div>
      <div class="row rv"><h3>Assorted Best-Selling Flavors</h3><p>Master boxes come curated with top-moving Indica, Sativa, and Hybrid strains so you never sit on slow-moving inventory.</p></div>
      <div class="row rv"><h3>100% Retail-Ready Packaging</h3><p>Every unit arrives individually boxed, tamper-sealed, and QR-verifiable for immediate shelf placement.</p></div>
      <div class="row rv"><h3>24-Hour Discreet Fulfillment</h3><p>All bulk orders ship in plain, unmarked double-walled cartons with full tracking and signature-optional delivery.</p></div>
    </div>
  </div></section>

  <section class="sec hair"><div class="wrap faq-wrap">
    <h2 class="rv">Wholesale FAQ</h2>
    <div class="rv"><?= faq_list('wholesale') ?></div>
  </div></section>

<?php elseif($page === 'category'): $ids = array_keys(cat_products($STORE, $cat_key)); ?>

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
    <h1><?= h($cat['h1'] !== '' ? $cat['h1'] : $cat['name']) ?></h1>
    <?php if(trim($cat['intro']) !== ''): ?><p class="lead" style="white-space:pre-line"><?= h($cat['intro']) ?></p><?php endif; ?>
  </div></section>
  <section class="sec" style="padding-top:56px"><div class="wrap"><?= product_grid($ids, 'No products in this category yet.') ?></div></section>

<?php elseif($page === 'verify'): ?>

  <section class="ph"><div class="wrap ph-grid">
    <div class="ph-copy">
      <?= crumbs([['Verify & Lab Results', null]]) ?>
      <h1>Hitz Authenticity Verification &amp; Third-Party Lab Results</h1>
      <p class="lead">Your safety comes first. Every authentic Hitz 2G disposable is backed by independent, ISO-accredited third-party laboratory testing and tamper-evident packaging.</p>
    </div>
    <div class="stage" aria-hidden="true"><div class="floor"></div><div class="float"><div class="sway"><?= qr_plate(220) ?></div></div></div>
  </div></section>

  <section class="sec"><div class="wrap">
    <div class="sec-head rv"><h2>How to Verify Your Hitz 2G Disposable</h2></div>
    <div class="steps">
      <div class="step rv"><span class="n">01</span><h3>Inspect the Factory Seal</h3><p>Confirm the outer box is crisp, high-resolution, and sealed with an intact tamper-evident sticker.</p></div>
      <div class="step rv"><span class="n">02</span><h3>Scratch &amp; Scan the QR Code</h3><p>Locate the verification label on the packaging, reveal the security code, and scan the QR code with your smartphone camera.</p></div>
      <div class="step rv"><span class="n">03</span><h3>Confirm the Batch COA</h3><p>Verify that the batch number, strain name, and cannabinoid potency match your device.</p></div>
    </div>
  </div></section>

  <section class="sec hair"><div class="wrap">
    <div class="sec-head rv"><span class="label">What Our Lab Tests (COAs) Screen For</span><h2>Full-Panel Safety &amp; Potency Testing</h2></div>
    <div class="rows">
      <div class="row rv"><h3>Potency Profile</h3><p>Verified cannabinoid percentages for consistent, predictable effects.</p></div>
      <div class="row rv"><h3>Heavy Metals</h3><p>Passed for lead, arsenic, cadmium, and mercury.</p></div>
      <div class="row rv"><h3>Pesticides &amp; Microbials</h3><p>100% free of harmful agricultural residues, mold, and yeast.</p></div>
      <div class="row rv"><h3>Residual Solvents</h3><p>Clean-extraction verified with zero toxic solvent leftovers.</p></div>
    </div>
  </div></section>

<?php elseif($page === 'about'): ?>

  <section class="ph"><div class="wrap ph-grid">
    <div class="ph-copy">
      <?= crumbs([['About', null]]) ?>
      <h1>Setting the Gold Standard in 2G Cannabis Vapes</h1>
    </div>
    <div class="stage" aria-hidden="true"><div class="floor"></div><div class="float"><div class="spin"><?= device(100, 'GEN 7') ?></div></div></div>
  </div></section>

  <section class="sec" style="padding-top:72px"><div class="wrap rows">
    <div class="row rv"><h2>Our Mission</h2><p>Hitz was built on a simple promise: deliver dispensary-grade flavor, verified potency, and clog-free hardware at a fair price—without cutting corners.</p></div>
    <div class="row rv"><h2>Craft Extraction Meets Smart Hardware</h2><p>Every batch starts with fresh-frozen cannabis flower preserved at peak terpene maturity, blended with high-purity Liquid Diamonds. By pairing our oil with custom-tuned ceramic heating elements, we eliminate burnt hits and preserve true-to-strain flavor from the first puff to the last.</p></div>
  </div></section>

<?php elseif($page === 'faq'): ?>

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['FAQ', null]]) ?>
    <h1>Hitz Frequently Asked Questions</h1>
  </div></section>
  <section class="sec" style="padding-top:72px"><div class="wrap faq-wrap">
    <h2 class="rv">Products &amp; Hardware</h2>
    <div class="rv"><?= faq_list('faq-products') ?></div>
  </div></section>
  <section class="sec hair"><div class="wrap faq-wrap">
    <h2 class="rv">Orders &amp; Shipping</h2>
    <div class="rv"><?= faq_list('faq-orders') ?></div>
  </div></section>

<?php elseif($page === 'shipping'): ?>

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Shipping & Returns', null]]) ?>
    <h1>Shipping, Discreet Delivery &amp; Returns Policy</h1>
  </div></section>
  <section class="sec" style="padding-top:72px"><div class="wrap rows">
    <div class="row rv"><h2>Processing &amp; Transit Times</h2><p>Orders placed before 2:00 PM EST ship the same business day. Standard US delivery takes 2–5 business days; expedited options are available at checkout.</p></div>
    <div class="row rv"><h2>100% Discreet Packaging</h2><p>Every package is smell-proof, double-sealed, and shipped in plain packaging with no external brand logos or product descriptions.</p></div>
    <div class="row rv" id="returns"><h2>Damaged or Defective Items</h2><p>If a device arrives damaged or DOA (Dead on Arrival), contact our support team within 7 days of delivery with your order number and a brief photo/video for a fast replacement.</p></div>
  </div></section>

<?php elseif($page === 'contact'): ?>

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Contact', null]]) ?>
    <h1>Contact Our Support &amp; Wholesale Team</h1>
    <p class="lead">Have a question about an existing order, need help verifying a product, or want custom pricing on a 100+ unit wholesale order? Reach out below—our team responds within 2–6 business hours.</p>
  </div></section>
  <section class="sec" style="padding-top:72px"><div class="wrap contact">
    <div>
      <div class="ch"><span>Order &amp; Retail Support</span><a href="mailto:<?= h($S['support_email']) ?>"><?= h($S['support_email']) ?></a></div>
      <div class="ch"><span>Wholesale &amp; Distributor Desk</span><a href="mailto:<?= h($S['wholesale_email']) ?>"><?= h($S['wholesale_email']) ?></a></div>
      <div class="ch"><span>Support Hours</span><b><?= h($S['support_hours']) ?></b></div>
    </div>
    <form class="form" method="post" action="<?= h(url('contact')) ?>">
      <?= csrf_field() ?><input type="hidden" name="action" value="contact">
      <div class="hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
      <div class="two">
        <div class="fld"><label for="c-name">Name</label><input id="c-name" name="name" autocomplete="name"></div>
        <div class="fld"><label for="c-email">Email</label><input id="c-email" name="email" type="email" required autocomplete="email"></div>
      </div>
      <div class="fld"><label for="c-order">Order number (optional)</label><input id="c-order" name="order"></div>
      <div class="fld"><label for="c-msg">Message</label><textarea id="c-msg" name="message" required></textarea></div>
      <div><button class="btn" type="submit">Send message</button></div>
    </form>
  </div></section>

<?php elseif($page === 'product'):
  $pc = primary_cat($prod); $sold = ($prod['status'] ?? '') === 'soldout';
  $is2g = in_array('disposables', $prod['cats'] ?? [], true);
  $motion = ($prod['image'] ?? '') !== '' ? 'sway' : ((int)($prod['pack'] ?? 0) > 0 ? 'sway' : 'spin'); ?>

  <section><div class="wrap pd">
    <div class="stage" aria-hidden="true"><div class="floor"></div><div class="scale<?= ($prod['image'] ?? '') !== '' ? ' p' : '' ?>"><div class="float"><div class="<?= $motion ?>"><?= visual($prod, 'big') ?></div></div></div></div>
    <div class="pd-info">
      <?= crumbs($pc ? [[$CATS[$pc]['name'], url($CATS[$pc]['slug'])], [$prod['name'], null]] : [['Shop All', url('shop')], [$prod['name'], null]]) ?>
      <h1><?= h($prod['name']) ?></h1>
      <?php $tags = array_filter([(int)($prod['pack'] ?? 0) > 0 ? (int)$prod['pack'].'-Pack' : '', $prod['strain'] ?? '', $prod['edition'] ?? '', $prod['sku'] ?? '' ? 'SKU '.$prod['sku'] : '']);
      if($tags): ?><div class="tags"><?php foreach($tags as $t): ?><span class="tag"><?= h($t) ?></span><?php endforeach; ?></div><?php endif; ?>
      <div class="pd-price"><?= money($prod['price']) ?></div>
      <?php if(trim($prod['description'] ?? '') !== ''): ?><p class="desc"><?= h($prod['description']) ?></p><?php endif; ?>
      <?php if($sold): ?>
        <div class="note">This product is sold out.</div>
      <?php else: ?>
      <form class="buy" method="post" action="<?= h(url('cart')) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($prod_id) ?>">
        <div class="qty"><button type="button" data-step="-1" aria-label="Decrease quantity">−</button><input name="qty" type="number" value="1" min="1" max="999" inputmode="numeric" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase quantity">+</button></div>
        <button class="btn" type="submit">Add to cart</button>
      </form>
      <?php endif; ?>
      <?php if($is2g): ?><table class="specs"><tbody><?php foreach($SPECS as $k=>$v): ?><tr><th><?= h($k) ?></th><td><?= h($v) ?></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
    </div>
  </div></section>

<?php elseif($page === 'cart'): $lines = cart_lines(); ?>

  <section class="sec" style="padding-top:64px"><div class="wrap">
    <h1 style="font-size:clamp(2rem,4vw,3rem);margin-bottom:40px">Cart</h1>
    <?php if(!$lines): ?>
      <div class="empty"><p>Your cart is empty.</p><a class="btn" href="<?= h(url('shop')) ?>">Shop All Hitz Products <?= arrow() ?></a></div>
    <?php else: ?>
    <form method="post" action="<?= h(url('cart')) ?>">
      <?= csrf_field() ?><input type="hidden" name="action" value="update">
      <table class="cart-table"><tbody>
      <?php foreach($lines as $l): $p = $l['p']; ?>
        <tr>
          <td style="width:120px"><div class="thumb"><div class="<?= obj_class($p) ?>"><?= visual($p, 'thumb') ?></div></div></td>
          <td><div class="nm"><a href="<?= h(url('products/'.$l['id'])) ?>"><?= h($p['name']) ?></a><small><?= money($p['price']) ?> each</small></div>
              <button class="rm" type="submit" name="remove" value="<?= h($l['id']) ?>">Remove</button></td>
          <td><div class="qty"><button type="button" data-step="-1" aria-label="Decrease quantity">−</button><input name="qty[<?= h($l['id']) ?>]" type="number" value="<?= (int)$l['qty'] ?>" min="0" max="999" inputmode="numeric" aria-label="Quantity" data-autosubmit><button type="button" data-step="1" aria-label="Increase quantity">+</button></div></td>
          <td class="r"><b><?= money($l['total']) ?></b></td>
        </tr>
      <?php endforeach; ?>
      </tbody></table>
      <div class="cart-foot">
        <a class="sub" href="<?= h(url('shop')) ?>">← Continue shopping</a>
        <div class="sumbox">
          <div class="tot" style="padding-top:0"><span>Subtotal</span><span><?= money(cart_total()) ?></span></div>
          <p style="font-size:.85rem">Shipping is calculated at checkout.</p>
          <a class="btn btn-wide" href="<?= h(url('checkout')) ?>">Checkout</a>
          <noscript><button class="btn btn-line btn-wide" type="submit">Update cart</button></noscript>
        </div>
      </div>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif($page === 'checkout'): $lines = cart_lines(); $f = $form; $ship0 = isset($SHIPPING[$f['ship'] ?? '']) ? $f['ship'] : 'standard'; ?>

  <section class="sec" style="padding-top:64px"><div class="wrap">
    <h1 style="font-size:clamp(2rem,4vw,3rem);margin-bottom:40px">Checkout</h1>
    <?php if(!$lines): ?>
      <div class="empty"><p>Your cart is empty.</p><a class="btn" href="<?= h(url('shop')) ?>">Shop All Hitz Products <?= arrow() ?></a></div>
    <?php else: ?>
    <?php if($errors): ?><div class="errs"><b>Please check the following:</b><ul><?php foreach($errors as $e) echo '<li>'.h($e).'</li>'; ?></ul></div><?php endif; ?>
    <form method="post" action="<?= h(url('checkout')) ?>" class="co" id="coForm">
      <div>
        <?= csrf_field() ?><input type="hidden" name="action" value="order">
        <div class="hp" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
        <fieldset class="fs"><legend>Contact</legend>
          <div class="fld"><label for="name">Full name</label><input id="name" name="name" required autocomplete="name" value="<?= h($f['name'] ?? '') ?>"></div>
          <div class="two">
            <div class="fld"><label for="email">Email</label><input id="email" name="email" type="email" required autocomplete="email" value="<?= h($f['email'] ?? '') ?>"></div>
            <div class="fld"><label for="phone">Phone</label><input id="phone" name="phone" type="tel" required autocomplete="tel" value="<?= h($f['phone'] ?? '') ?>"></div>
          </div>
        </fieldset>
        <fieldset class="fs"><legend>Shipping address · United States</legend>
          <div class="fld"><label for="address1">Street address</label><input id="address1" name="address1" required autocomplete="address-line1" value="<?= h($f['address1'] ?? '') ?>"></div>
          <div class="fld"><label for="address2">Apartment, suite, unit (optional)</label><input id="address2" name="address2" autocomplete="address-line2" value="<?= h($f['address2'] ?? '') ?>"></div>
          <div class="three">
            <div class="fld"><label for="city">City</label><input id="city" name="city" required autocomplete="address-level2" value="<?= h($f['city'] ?? '') ?>"></div>
            <div class="fld"><label for="state">State</label><select id="state" name="state" required autocomplete="address-level1"><option value="">Select…</option><?php foreach($STATES as $k=>$v): ?><option value="<?= $k ?>"<?= ($f['state'] ?? '') === $k ? ' selected' : '' ?>><?= h($v) ?></option><?php endforeach; ?></select></div>
            <div class="fld"><label for="zip">ZIP code</label><input id="zip" name="zip" required inputmode="numeric" autocomplete="postal-code" value="<?= h($f['zip'] ?? '') ?>"></div>
          </div>
        </fieldset>
        <fieldset class="fs"><legend>Delivery</legend>
          <div class="opts">
            <?php foreach($SHIPPING as $k=>$s): ?>
            <label class="opt"><input type="radio" name="ship" value="<?= $k ?>" data-price="<?= h($s['price']) ?>"<?= $ship0 === $k ? ' checked' : '' ?>><span class="t"><?= h($s['label']) ?><small><?= h($s['note']) ?></small></span><span><?= $s['price'] > 0 ? money($s['price']) : 'Free' ?></span></label>
            <?php endforeach; ?>
          </div>
          <p style="font-size:.85rem">Orders placed before 2:00 PM EST ship the same business day.</p>
        </fieldset>
        <fieldset class="fs"><legend>Payment</legend>
          <div class="opts">
            <?php foreach($PAYMENTS as $m): ?>
            <label class="opt"><input type="radio" name="payment" value="<?= h($m) ?>"<?= ($f['payment'] ?? '') === $m ? ' checked' : '' ?> required><span class="t"><?= h($m) ?></span></label>
            <?php endforeach; ?>
          </div>
          <?php if(trim($S['payment_note']) !== ''): ?><p class="note"><?= h($S['payment_note']) ?></p><?php endif; ?>
        </fieldset>
        <fieldset class="fs" style="border-bottom:0;margin-bottom:0"><legend>Order notes</legend>
          <div class="fld"><label for="notes">Notes (optional)</label><textarea id="notes" name="notes" placeholder="For custom strain splits on 100+ unit orders, leave a note here."><?= h($f['notes'] ?? '') ?></textarea></div>
          <label class="check"><input type="checkbox" name="age" value="1"<?= !empty($_POST['age']) ? ' checked' : '' ?> required><span>I confirm that I am 21 years of age or older.</span></label>
          <label class="check"><input type="checkbox" name="agree" value="1"<?= !empty($_POST['agree']) ? ' checked' : '' ?> required><span>I agree to the <a href="<?= h(url('shipping-returns')) ?>" target="_blank">shipping &amp; returns policy</a>.</span></label>
          <button class="btn btn-wide" type="submit" style="margin-top:12px">Place order</button>
        </fieldset>
      </div>
      <aside class="summary">
        <h2>Order summary</h2>
        <?php foreach($lines as $l): ?><div class="sl"><span><?= h($l['p']['name']) ?><small><?= (int)$l['qty'] ?> × <?= money($l['p']['price']) ?></small></span><span><?= money($l['total']) ?></span></div><?php endforeach; ?>
        <div class="sl"><span class="m">Subtotal</span><span id="goods" data-v="<?= cart_total() ?>"><?= money(cart_total()) ?></span></div>
        <div class="sl"><span class="m">Shipping</span><span id="shipCost"><?= $SHIPPING[$ship0]['price'] > 0 ? money($SHIPPING[$ship0]['price']) : 'Free' ?></span></div>
        <div class="tot"><span>Total</span><span id="grand"><?= money(cart_total() + $SHIPPING[$ship0]['price']) ?></span></div>
        <p style="font-size:.85rem;margin-top:16px"><a href="<?= h(url('cart')) ?>" class="sub">← Edit cart</a></p>
      </aside>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif($page === 'received'): $o = $_SESSION['last_order']; ?>

  <section><div class="wrap done">
    <span class="label">Order received</span>
    <h1 style="font-size:clamp(2rem,4vw,3rem)">Thank you, <?= h(strtok($o['name'], ' ')) ?>.</h1>
    <p class="lead">Your order reference is <span class="ref"><?= h($o['ref']) ?></span>. A confirmation has been sent to <strong><?= h($o['email']) ?></strong>, and we will email the <?= h($o['payment']) ?> payment details shortly. Please quote your order reference with your payment.</p>
    <div class="summary" style="position:static">
      <?php foreach($o['lines'] as $l): ?><div class="sl"><span><?= h($l['name']) ?><small><?= (int)$l['qty'] ?> × <?= money($l['unit']) ?></small></span><span><?= money($l['total']) ?></span></div><?php endforeach; ?>
      <div class="sl"><span class="m">Shipping · <?= h($o['ship_label']) ?></span><span><?= $o['shipping'] > 0 ? money($o['shipping']) : 'Free' ?></span></div>
      <div class="tot"><span>Total</span><span><?= money($o['total']) ?></span></div>
    </div>
    <div class="ctas"><a class="btn btn-line" href="<?= h(url('shop')) ?>">Continue shopping</a></div>
  </div></section>

<?php else: ?>

  <section><div class="wrap done">
    <h1 style="font-size:clamp(2rem,4vw,3rem)">Page not found</h1>
    <div class="ctas"><a class="btn" href="<?= h(url()) ?>">Go to the homepage</a><a class="btn btn-line" href="<?= h(url('shop')) ?>">Shop All</a></div>
  </div></section>

<?php endif; ?>
</main>

<footer class="foot">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="brand" href="<?= h(url()) ?>"><?php if($logo): ?><img src="<?= h(asset($logo)) ?>" alt="" width="46" height="46" loading="lazy"><?php endif; ?><span class="bt">HITZ<small>Official Store</small></span></a>
        <p>Shop authentic Hitz 2G Disposables, Gen 7 &amp; Infinity Editions, and wholesale 10+ master cases. Third-party lab tested with QR COA verification and fast discreet US shipping.</p>
      </div>
      <div><h4>Shop</h4><ul><li><a href="<?= h(url('shop')) ?>">Shop All</a></li><?php foreach($menu_cats as $c): ?><li><a href="<?= h(url($c['slug'])) ?>"><?= h($c['name']) ?></a></li><?php endforeach; ?></ul></div>
      <div><h4>Support</h4><ul><?php foreach($SUPPORT_NAV as $p=>$label): ?><li><a href="<?= h(url($p)) ?>"><?= h($label) ?></a></li><?php endforeach; ?></ul></div>
      <div><h4>Company</h4><ul><li><a href="<?= h(url('about')) ?>">About Us</a></li><li><a href="mailto:<?= h($S['support_email']) ?>"><?= h($S['support_email']) ?></a></li><li><a href="mailto:<?= h($S['wholesale_email']) ?>"><?= h($S['wholesale_email']) ?></a></li></ul></div>
    </div>
    <div class="legal"><span>© <?= gmdate('Y') ?> <?= h($S['brand']) ?> · United States</span><span>For adults 21+ only.</span></div>
  </div>
</footer>

<script>
(function(){
  var age = document.getElementById('ageYes');
  if(age) age.addEventListener('click', function(){ document.cookie = 'hitz21=1; path=/; max-age=2592000; SameSite=Lax'; document.getElementById('age').hidden = true; });

  var menu = document.getElementById('menu');
  document.getElementById('burger').addEventListener('click', function(){ menu.classList.toggle('open'); });
  menu.querySelectorAll('.dd-btn').forEach(function(b){
    b.addEventListener('click', function(){
      var li = b.parentNode, open = !li.classList.contains('open');
      menu.querySelectorAll('.dd.open').forEach(function(x){ if(x !== li){ x.classList.remove('open'); x.firstElementChild.setAttribute('aria-expanded', 'false'); } });
      li.classList.toggle('open', open); b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function(e){ if(!e.target.closest('.dd') && !menu.classList.contains('open')) menu.querySelectorAll('.dd.open').forEach(function(x){ x.classList.remove('open'); }); });
  document.addEventListener('keydown', function(e){ if(e.key === 'Escape') menu.querySelectorAll('.dd.open').forEach(function(x){ x.classList.remove('open'); }); });

  document.addEventListener('click', function(e){
    var b = e.target.closest('[data-step]'); if(!b) return;
    var inp = b.parentNode.querySelector('input'), min = +inp.min || 0;
    inp.value = Math.max(min, Math.min(999, (+inp.value || 0) + (+b.dataset.step)));
    if(inp.hasAttribute('data-autosubmit')) inp.form.submit();
  });
  document.querySelectorAll('[data-autosubmit]').forEach(function(i){ i.addEventListener('change', function(){ i.form.submit(); }); });

  var co = document.getElementById('coForm');
  if(co){
    var goods = +document.getElementById('goods').dataset.v;
    var fmt = function(n){ return '$' + n.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}); };
    co.addEventListener('change', function(e){
      if(e.target.name !== 'ship') return;
      var s = +e.target.dataset.price;
      document.getElementById('shipCost').textContent = s > 0 ? fmt(s) : 'Free';
      document.getElementById('grand').textContent = fmt(goods + s);
    });
  }

  var hero = document.getElementById('hero'), tilt = document.getElementById('tilt');
  if(hero && tilt && matchMedia('(hover:hover)').matches){
    hero.addEventListener('pointermove', function(e){
      var r = hero.getBoundingClientRect();
      tilt.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 22 + 'deg');
      tilt.style.setProperty('--rx', -((e.clientY - r.top) / r.height - .5) * 12 + 'deg');
    });
    hero.addEventListener('pointerleave', function(){ tilt.style.setProperty('--ry', '0deg'); tilt.style.setProperty('--rx', '0deg'); });
  }

  var els = document.querySelectorAll('.rv');
  if('IntersectionObserver' in window){
    var io = new IntersectionObserver(function(es){ es.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); } }); }, {rootMargin:'0px 0px -8% 0px'});
    els.forEach(function(el){ io.observe(el); });
  } else els.forEach(function(el){ el.classList.add('in'); });
})();
</script>
</body>
</html>
