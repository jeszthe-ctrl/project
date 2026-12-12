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
$PAYMENTS = payment_methods($S);                       /* id => [name, details] */
$SHIPPING = shipping_options($S) ?: ['regular'=>['label'=>'Regular shipping', 'note'=>'', 'price'=>20]];
$BASE = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/').'/';
$DOMAIN = rtrim($S['domain'], '/');
$logo = $S['logo'] !== '' && (preg_match('#^https?://#', $S['logo']) || is_file(HZ_ROOT.'/'.$S['logo'])) ? $S['logo'] : '';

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

/* ---------------- PRODUCT IMAGES ---------------- */
function first_image($p){ $i = product_images($p); return $i[0] ?? ''; }
/* a product's photo, or a clean branded tile while it has none */
function pic($p, $lazy=true, $alt_img=true){
  global $logo; $imgs = product_images($p);
  if($imgs){
    $o = '<img class="im" src="'.h(asset($imgs[0])).'" alt="'.h($p['name']).'"'.($lazy ? ' loading="lazy"' : '').' decoding="async">';
    if($alt_img && isset($imgs[1])) $o .= '<img class="im im2" src="'.h(asset($imgs[1])).'" alt="" loading="lazy" decoding="async">';
    return $o;
  }
  $meta = (int)($p['pack'] ?? 0) > 0 ? (int)$p['pack'].'-Pack' : (($p['edition'] ?? '') !== '' ? $p['edition'] : '2.0G');
  return '<span class="ph-tile" role="img" aria-label="'.h($p['name']).'">'.($logo ? '<img src="'.h(asset($logo)).'" alt="" loading="lazy">' : '<b>HITZ</b>').'<small>'.h($meta).'</small></span>';
}
/* first product image in a category (optionally matching a test), used on collection cards */
function cat_image($key, $test=null){
  global $STORE, $PRODUCTS;
  foreach(cat_products($STORE, $key) as $id=>$p) if(isset($PRODUCTS[$id]) && first_image($p) !== '' && (!$test || $test($p))) return $p;
  return null;
}
/* images for the homepage hero: featured products first, then any product with a photo */
function hero_images($max=3){
  global $PRODUCTS; $out = [];
  foreach([true, false] as $feat) foreach($PRODUCTS as $id=>$p){
    if(count($out) >= $max) break 2;
    if(isset($out[$id]) || first_image($p) === '' || ($feat && empty($p['featured']))) continue;
    $out[$id] = $p;
  }
  return $out;
}
function product_meta($p){
  $bits = [];
  if((int)($p['pack'] ?? 0) > 0) $bits[] = (int)$p['pack'].'-Pack';
  if(($p['strain'] ?? '') !== '') $bits[] = $p['strain'];
  if(($p['edition'] ?? '') !== '') $bits[] = $p['edition'];
  return implode(' · ', $bits);
}
function product_card($id){
  global $PRODUCTS; $p = $PRODUCTS[$id]; $sold = ($p['status'] ?? '') === 'soldout';
  return '<article class="pcard" data-tilt><a class="pcard-link" href="'.h(url('products/'.$id)).'">'
    .'<div class="pimg">'.pic($p).'<span class="glare"></span>'.($sold ? '<span class="badge">Sold out</span>' : '').'</div>'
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
function collection_card($href, $p, $title, $text, $cta){
  return '<a class="col rv" href="'.h($href).'" data-tilt><div class="pimg">'.($p ? pic($p, true, false) : pic(['name'=>$title, 'pack'=>0, 'edition'=>''], true)).'<span class="glare"></span></div>'
    .'<div class="col-body"><h3>'.$title.'</h3><p>'.$text.'</p><span class="go">'.h($cta).' '.arrow().'</span></div></a>';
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
    if($PAYMENTS && !isset($PAYMENTS[$form['payment']]))    $errors[] = 'Choose a payment method.';
    if(empty($_POST['age']))                                $errors[] = 'Confirm that you are 21 or older.';
    if(empty($_POST['agree']))                              $errors[] = 'Accept the shipping & returns policy.';
    if(!$errors){
      $ship = (float)$SHIPPING[$form['ship']]['price']; $goods = cart_total();
      $pm = $PAYMENTS[$form['payment']] ?? ['name'=>'To be arranged', 'details'=>''];
      $form['payment_id'] = $form['payment']; $form['payment'] = $pm['name']; $form['payment_details'] = trim($pm['details'] ?? '');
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
        "Thank you for your order.\n\n$sum\n".($order['payment_details'] !== ''
          ? "How to pay ({$order['payment']}):\n{$order['payment_details']}\n\nPlease quote {$order['ref']} with your payment. Your order ships once payment is received."
          : "We will email the {$order['payment']} payment details for this order shortly. Please quote {$order['ref']} with your payment.")."\n\nQuestions: {$S['support_email']}\n{$S['brand']} · ".preg_replace('#^https?://#', '', $DOMAIN)."\n", $S['support_email']);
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
    + (product_images($prod) ? ['image'=>array_map('abs_asset', product_images($prod))] : ($logo ? ['image'=>abs_asset($logo)] : []))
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
$share = $page === 'product' && first_image($prod) !== '' ? abs_asset(first_image($prod)) : ($logo ? abs_asset($logo) : '');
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

/* product imagery: photo tiles with depth */
.pimg{position:relative;aspect-ratio:1/1;border-radius:14px;overflow:hidden;background:radial-gradient(120% 90% at 50% 15%,#1c1c1f 0%,#0b0b0c 70%);box-shadow:inset 0 0 0 1px var(--line);transform:translateZ(30px)}
.pimg .im{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:opacity .5s,transform 1s var(--ease)}
.pimg .im2{opacity:0}
[data-tilt]:hover .pimg .im{transform:scale(1.045)}
[data-tilt]:hover .pimg .im2{opacity:1}
.glare{position:absolute;inset:0;pointer-events:none;background:radial-gradient(60% 50% at var(--gx,50%) var(--gy,0%),rgba(255,255,255,.14),transparent 60%);opacity:0;transition:opacity .4s}
[data-tilt]:hover .glare{opacity:1}
.ph-tile{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px}
.ph-tile img{width:44%;height:44%;object-fit:contain;opacity:.9}
.ph-tile b{font-size:clamp(1.6rem,3vw,2.4rem);font-weight:900;letter-spacing:-.06em;background:linear-gradient(180deg,var(--gold2),var(--gold) 60%,#9c7426);-webkit-background-clip:text;background-clip:text;color:transparent}
.ph-tile small{font-size:.66rem;letter-spacing:.26em;text-transform:uppercase;color:var(--dim);font-weight:600}
[data-tilt]{transform:perspective(900px) rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transform-style:preserve-3d;transition:transform .6s var(--ease),box-shadow .5s;will-change:transform}

/* hero */
.hero{padding:64px 0 48px;overflow:hidden}
.hero-grid{display:grid;grid-template-columns:1.05fr .95fr;align-items:center;gap:40px;min-height:min(76vh,700px)}
.hero-grid.solo{grid-template-columns:1fr;min-height:0;padding:56px 0 40px}
.hero-copy{display:flex;flex-direction:column;gap:26px;position:relative;z-index:2}
.hero h1 .t2{display:block;margin-top:14px;font-size:.5em;letter-spacing:-.025em;color:var(--muted);font-weight:500;line-height:1.2}
.ctas{display:flex;gap:12px;flex-wrap:wrap;margin-top:6px}
.fan{position:relative;height:600px;perspective:1600px;display:grid;place-items:center}
.fan::before{content:"";position:absolute;inset:6% 4% 2%;background:radial-gradient(50% 45% at 50% 50%,rgba(214,166,73,.12),transparent 70%);pointer-events:none}
.fan-in{position:relative;width:min(340px,62%);aspect-ratio:4/5;transform-style:preserve-3d;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transition:transform .9s var(--ease)}
.fan-card{position:absolute;inset:0;border-radius:24px;overflow:hidden;background:#0d0d0e;box-shadow:inset 0 0 0 1px var(--line2),0 50px 80px -30px rgba(0,0,0,1);animation:float 7s ease-in-out infinite}
.fan-card img{width:100%;height:100%;object-fit:cover}
.fan-card.logo{background:radial-gradient(90% 70% at 50% 30%,#1d1d20,#080809);display:grid;place-items:center}
.fan-card.logo img{width:78%;height:78%;object-fit:contain}
.fan-card:nth-child(1){transform:translateZ(60px)}
.fan-card:nth-child(2){transform:translate3d(-30%,4%,-60px) rotateY(24deg) rotateZ(-6deg);animation-delay:-2.3s;filter:brightness(.7)}
.fan-card:nth-child(3){transform:translate3d(30%,6%,-60px) rotateY(-24deg) rotateZ(6deg);animation-delay:-4.6s;filter:brightness(.7)}
.fan-card:nth-child(1){z-index:3}
@keyframes float{0%,100%{translate:0 -8px}50%{translate:0 8px}}
.fan .floor{position:absolute;left:50%;bottom:4%;width:60%;height:40px;transform:translateX(-50%);background:radial-gradient(closest-side,rgba(0,0,0,.95),transparent);filter:blur(6px)}

/* trust */
.trust{display:grid;grid-template-columns:repeat(4,1fr);border-top:1px solid var(--line);border-bottom:1px solid var(--line)}
.trust div{padding:34px 28px 36px;display:flex;flex-direction:column;gap:10px}
.trust div+div{border-left:1px solid var(--line)}
.trust svg{width:22px;height:22px;stroke:var(--gold);margin-bottom:8px}
.trust h3{font-size:.98rem}
.trust p{font-size:.88rem}

/* collection cards */
.cols{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}
.col,.pcard{border-radius:var(--r);background:linear-gradient(180deg,var(--s2),var(--s1));box-shadow:inset 0 0 0 1px var(--line)}
.col:hover,.pcard:hover{box-shadow:inset 0 0 0 1px var(--line2),0 40px 70px -30px rgba(0,0,0,.95)}
.col{display:flex;flex-direction:column;padding:12px}
.col .pimg{aspect-ratio:4/3.4}
.col-body{padding:22px 18px 18px;display:flex;flex-direction:column;gap:10px;flex:1}
.col-body p{font-size:.92rem}
.col-body .go{margin-top:auto;padding-top:14px;display:flex;align-items:center;gap:8px;font-size:.88rem;font-weight:500}

/* homepage product sections */
.shelf + .shelf{padding-top:0}
.shelf-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:36px}
.shelf-head a{display:inline-flex;align-items:center;gap:8px;font-size:.9rem;color:var(--muted);white-space:nowrap}
.shelf-head a:hover{color:var(--text)}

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
.ph{padding:76px 0 84px;border-bottom:1px solid var(--line);overflow:hidden;background:radial-gradient(60% 120% at 85% 0%,rgba(214,166,73,.07),transparent 60%)}
.ph-copy{display:flex;flex-direction:column;gap:22px;max-width:820px}
.ph h1{font-size:clamp(2.2rem,4.6vw,3.9rem)}
.ph h1 .t2{display:block;margin-top:10px;font-size:.52em;color:var(--muted);font-weight:500;letter-spacing:-.025em}
.crumbs{display:flex;flex-wrap:wrap;gap:8px;font-size:.8rem;color:var(--dim)}
.crumbs a:hover{color:var(--text)}

/* shop */
.filters{display:flex;flex-wrap:wrap;gap:8px;margin-bottom:40px}
.filters a{height:36px;padding:0 16px;display:inline-flex;align-items:center;border-radius:999px;font-size:.85rem;color:var(--muted);box-shadow:inset 0 0 0 1px var(--line);transition:all .2s}
.filters a:hover{color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.filters a[aria-current]{background:#f5f5f7;color:#000;box-shadow:none}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.pcard{display:flex;flex-direction:column;padding:10px}
.pcard-link{display:flex;flex-direction:column;flex:1}
.badge{position:absolute;top:12px;left:12px;font-size:.72rem;padding:4px 10px;border-radius:999px;background:rgba(0,0,0,.7);box-shadow:inset 0 0 0 1px var(--line2);color:var(--text);backdrop-filter:blur(8px)}
.pcard-body{padding:16px 8px 0;display:flex;flex-direction:column;gap:4px}
.pcard-body h3{font-size:.98rem}
.pcard-body p{font-size:.82rem;color:var(--dim)}
.pcard-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:14px 8px 8px;margin-top:auto}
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
.pd{display:grid;grid-template-columns:1.05fr .95fr;gap:56px;align-items:start;padding:40px 0 100px}
.gal{position:sticky;top:96px;display:flex;flex-direction:column;gap:12px}
.gal .pimg{border-radius:24px;aspect-ratio:1/1;transform:none}
.gal .pimg .im{object-fit:cover}
.gal-main{perspective:1400px}
.gal-main [data-tilt]{border-radius:24px}
.thumbs{display:flex;gap:10px;flex-wrap:wrap}
.thumbs button{width:76px;height:76px;border-radius:12px;overflow:hidden;background:var(--s1);box-shadow:inset 0 0 0 1px var(--line);opacity:.55;transition:opacity .2s,box-shadow .2s}
.thumbs button img{width:100%;height:100%;object-fit:cover}
.thumbs button:hover{opacity:.85}
.thumbs button[aria-current]{opacity:1;box-shadow:inset 0 0 0 1.5px var(--gold)}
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
.thumb{width:96px}
.thumb .pimg{border-radius:12px;transform:none}
.thumb .ph-tile b{font-size:1.1rem}
.thumb .ph-tile small{display:none}
.pay{padding:22px 24px;border-radius:var(--r);background:rgba(214,166,73,.05);box-shadow:inset 0 0 0 1px rgba(214,166,73,.35);display:flex;flex-direction:column;gap:10px}
.pay h2{font-size:1.1rem;letter-spacing:-.02em}
.pay pre{font-family:inherit;white-space:pre-wrap;color:var(--text);font-size:.95rem;line-height:1.6}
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
  .hero-grid,.why,.faq-wrap,.pd,.co,.contact{grid-template-columns:1fr}
  .hero-grid{min-height:0}
  .fan{height:500px}
  .grid{grid-template-columns:repeat(3,1fr)}
  .gal{position:static}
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
}
@media (max-width:640px){
  .wrap{width:min(1180px,100% - 36px)}
  .sec{padding:84px 0}
  .brand small{display:none}
  .brand img{height:40px;width:40px}
  .fan{height:400px}
  .fan-in{width:62%}
  .grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .pcard{padding:6px}
  .pcard-body{padding:12px 6px 0}
  .pcard-foot{flex-direction:column;align-items:stretch;gap:10px;padding:12px 6px 6px}
  .pcard-foot .btn{width:100%}
  .cols{gap:14px}
  .shelf-head{flex-direction:column;align-items:flex-start;gap:10px}
  .trust{grid-template-columns:1fr}
  .trust div+div{border-left:0;border-top:1px solid var(--line)}
  .two,.three{grid-template-columns:1fr}
  .cart-table .thumb{display:none}
  .cart-foot .sumbox{min-width:0;width:100%}
  .foot-grid{grid-template-columns:1fr}
}
@media (prefers-reduced-motion:reduce){
  .fan-card{animation:none}
  [data-tilt]{transform:none}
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
  $disp = $CATS['disposables']; $ws = $CATS['wholesale'];
  $heroes = hero_images(3); ?>

  <section class="hero" id="hero">
    <div class="wrap hero-grid<?= !$heroes && !$logo ? ' solo' : '' ?>">
      <div class="hero-copy">
        <h1>Authentic Hitz 2G Disposables <span class="t2">— Engineered for Pure Flavor &amp; Maximum Potency</span></h1>
        <p class="lead">Experience the next generation of Liquid Diamonds + Live Resin. Every Hitz Gen 7 and Infinity 2G disposable is third-party lab tested, QR-verifiable, and shipped discreetly across the US.</p>
        <div class="ctas">
          <a class="btn" href="<?= h(url('shop')) ?>">Shop All Hitz 2G Flavors <?= arrow() ?></a>
          <a class="btn btn-line" href="<?= h(url($ws['slug'])) ?>">Wholesale 10+ Master Cases</a>
        </div>
      </div>
      <?php if($heroes || $logo): ?>
      <div class="fan" aria-hidden="true">
        <div class="floor"></div>
        <div class="fan-in" id="tilt">
          <?php if($heroes): foreach($heroes as $hp): ?><div class="fan-card"><img src="<?= h(asset(first_image($hp))) ?>" alt="" decoding="async"></div><?php endforeach;
          else: ?><div class="fan-card logo"><img src="<?= h(asset($logo)) ?>" alt=""></div><?php endif; ?>
        </div>
      </div>
      <?php endif; ?>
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
        <?= collection_card(url($disp['slug']), cat_image('disposables', fn($p)=>stripos(($p['edition'] ?? '').' '.$p['name'], 'gen 7') !== false) ?: cat_image('disposables'),
              'Hitz Gen 7 2G Disposables', 'Upgraded dual-airflow ceramic hardware paired with ultra-potent Liquid Diamonds + Live Resin across Indica, Sativa, and Hybrid strains.', 'Shop Gen 7') ?>
        <?= collection_card(url($disp['slug']), cat_image('disposables', fn($p)=>stripos(($p['edition'] ?? '').' '.$p['name'], 'infinity') !== false) ?: cat_image('disposables'),
              'Hitz Infinity Edition 2G', 'Limited-edition flavor drops crafted with exotic cannabis-derived terpenes for smooth, full-spectrum clouds from first pull to last.', 'Shop Infinity') ?>
        <?= collection_card(url($ws['slug']), cat_image('wholesale'),
              'Hitz Wholesale (10–100 Packs)', 'Direct-from-distributor master boxes built for smoke shops, resellers, and bulk buyers looking for maximum margins.', 'Shop Wholesale') ?>
      </div>
    </div>
  </section>

  <?php foreach($CATS as $k=>$c): if(empty($c['home'])) continue;
    $ids = array_slice(array_keys(array_intersect_key(cat_products($STORE, $k), $PRODUCTS)), 0, 8); if(!$ids) continue; ?>
  <section class="sec shelf">
    <div class="wrap">
      <div class="shelf-head rv"><h2><?= h($c['name']) ?></h2><a href="<?= h(url($c['slug'])) ?>">View all <?= arrow() ?></a></div>
      <?= product_grid($ids) ?>
    </div>
  </section>
  <?php endforeach; ?>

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

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
    <h1>Hitz 2G Disposables <span class="t2">— Gen 7 &amp; Infinity Editions</span></h1>
    <p class="lead">Engineered for heavy hitters and flavor chasers alike, the <strong>Hitz 2G Disposable</strong> lineup packs two full grams of lab-tested Liquid Diamonds and Live Resin into a sleek, pocket-ready device.</p>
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

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
    <h1>Hitz Wholesale &amp; Bulk Master Cases (10+ Packs)</h1>
    <p class="lead">Maximize your retail margins with factory-sealed Hitz 2G master boxes. Starting at 10-packs and scaling to 100-pack cases, every wholesale order ships fast, discreet, and ready for display.</p>
    <div class="ctas"><a class="btn" href="#cases">Browse Wholesale Cases <?= arrow() ?></a></div>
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

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['Verify & Lab Results', null]]) ?>
    <h1>Hitz Authenticity Verification &amp; Third-Party Lab Results</h1>
    <p class="lead">Your safety comes first. Every authentic Hitz 2G disposable is backed by independent, ISO-accredited third-party laboratory testing and tamper-evident packaging.</p>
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

  <section class="ph"><div class="wrap ph-copy">
    <?= crumbs([['About', null]]) ?>
    <h1>Setting the Gold Standard in 2G Cannabis Vapes</h1>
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
  $imgs = product_images($prod); ?>

  <section><div class="wrap pd">
    <div class="gal">
      <div class="gal-main"><div data-tilt><div class="pimg" id="galMain"><?= pic($prod, false, false) ?><span class="glare"></span></div></div></div>
      <?php if(count($imgs) > 1): ?><div class="thumbs" id="galThumbs"><?php foreach($imgs as $i=>$src): ?><button type="button" data-src="<?= h(asset($src)) ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?> aria-label="Image <?= $i + 1 ?>"><img src="<?= h(asset($src)) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div><?php endif; ?>
    </div>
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
          <td style="width:120px"><div class="thumb"><div class="pimg"><?= pic($p, true, false) ?></div></div></td>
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

<?php elseif($page === 'checkout'): $lines = cart_lines(); $f = $form; $ship0 = isset($SHIPPING[$f['ship'] ?? '']) ? $f['ship'] : array_key_first($SHIPPING); ?>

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
            <?php foreach($PAYMENTS as $id=>$m): ?>
            <label class="opt"><input type="radio" name="payment" value="<?= h($id) ?>"<?= ($f['payment'] ?? '') === (string)$id || count($PAYMENTS) === 1 ? ' checked' : '' ?> required><span class="t"><?= h($m['name']) ?></span></label>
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
    <?php if(($o['payment_details'] ?? '') !== ''): ?>
    <p class="lead">Your order reference is <span class="ref"><?= h($o['ref']) ?></span>. A confirmation has been sent to <strong><?= h($o['email']) ?></strong>.</p>
    <div class="pay"><h2>How to pay · <?= h($o['payment']) ?></h2><pre><?= h($o['payment_details']) ?></pre><p style="font-size:.9rem">Please quote <strong><?= h($o['ref']) ?></strong> with your payment. Your order ships once payment is received.</p></div>
    <?php else: ?>
    <p class="lead">Your order reference is <span class="ref"><?= h($o['ref']) ?></span>. A confirmation has been sent to <strong><?= h($o['email']) ?></strong>, and we will email the <?= h($o['payment']) ?> payment details shortly. Please quote your order reference with your payment.</p>
    <?php endif; ?>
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

  var fine = matchMedia('(hover:hover) and (pointer:fine)').matches && !matchMedia('(prefers-reduced-motion:reduce)').matches;
  var hero = document.getElementById('hero'), tilt = document.getElementById('tilt');
  if(hero && tilt && fine){
    hero.addEventListener('pointermove', function(e){
      var r = hero.getBoundingClientRect();
      tilt.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 26 + 'deg');
      tilt.style.setProperty('--rx', -((e.clientY - r.top) / r.height - .5) * 14 + 'deg');
    });
    hero.addEventListener('pointerleave', function(){ tilt.style.setProperty('--ry', '0deg'); tilt.style.setProperty('--rx', '0deg'); });
  }
  if(fine) document.querySelectorAll('[data-tilt]').forEach(function(c){
    c.addEventListener('pointermove', function(e){
      var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      c.style.setProperty('--ry', (x - .5) * 10 + 'deg'); c.style.setProperty('--rx', -(y - .5) * 10 + 'deg');
      c.style.setProperty('--gx', x * 100 + '%'); c.style.setProperty('--gy', y * 100 + '%');
    });
    c.addEventListener('pointerleave', function(){ c.style.setProperty('--ry', '0deg'); c.style.setProperty('--rx', '0deg'); });
  });
  var gt = document.getElementById('galThumbs');
  if(gt) gt.addEventListener('click', function(e){
    var b = e.target.closest('button'); if(!b) return;
    var im = document.querySelector('#galMain .im'); if(im) im.src = b.dataset.src;
    gt.querySelectorAll('button').forEach(function(x){ x.removeAttribute('aria-current'); }); b.setAttribute('aria-current', 'true');
  });

  var els = document.querySelectorAll('.rv');
  if('IntersectionObserver' in window){
    var io = new IntersectionObserver(function(es){ es.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target); } }); }, {rootMargin:'0px 0px -8% 0px'});
    els.forEach(function(el){ io.observe(el); });
  } else els.forEach(function(el){ el.classList.add('in'); });
})();
</script>
</body>
</html>
