<?php
/* Shared by index.php (storefront) and admin.php (backend):
   data storage, sessions and the few helpers both need. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

/* Every data file starts with this line, so opening one in a browser shows nothing
   even on hosts that ignore data/.htaccess. The JSON follows on the next line. */
const FK_GUARD = "<?php http_response_code(404); exit; ?>\n";

const PRODUCT_STATUSES = ['in'=>'In stock', 'new'=>'New', 'low'=>'Low stock', 'preorder'=>'Preorder', 'soldout'=>'Sold out'];
const CONDITIONS       = ['Sealed', 'Graded', 'Near Mint', 'Lightly Played'];
const LANGUAGES        = ['Japanese', 'English', 'Chinese', 'Korean'];
/* a product's card language: set on the product, else English for Elite Trainer Boxes (an English-only product)
   and anything named "(English)", else Japanese */
function product_lang($p){
  if(in_array($p['lang'] ?? '', LANGUAGES, true)) return $p['lang'];
  if(($p['cat'] ?? '') === 'etb' || stripos($p['name'] ?? '', 'elite trainer') !== false || stripos($p['name'] ?? '', '(english)') !== false) return 'English';
  return 'Japanese';
}
const ORDER_STATUSES   = ['new'=>'New', 'invoiced'=>'Payment details sent', 'paid'=>'Paid', 'shipped'=>'Shipped', 'cancelled'=>'Cancelled'];

function status_label($list, $key){ return $list[$key] ?? (string)$key; }

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }

function start_session(){
  if(session_status() === PHP_SESSION_ACTIVE) return;
  $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
  session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'secure'=>$https, 'httponly'=>true, 'samesite'=>'Lax']);
  /* some hosts' session folder isn't writable (or is outside open_basedir): keep sessions in data/ instead */
  $path = preg_replace('/^.*;/', '', (string)session_save_path()) ?: sys_get_temp_dir();
  if(!@is_dir($path) || !@is_writable($path)){
    $own = FK_ROOT.'/data/sessions';
    if(!is_dir($own)) @mkdir($own, 0700, true);
    if(is_writable($own)){ session_save_path($own); @ini_set('session.gc_probability', '1'); @ini_set('session.gc_divisor', '100'); }
  }
  @session_start();
}

/* ---------------- data files ---------------- */
function data_dir(){
  $d = FK_ROOT.'/data';
  if(!is_dir($d)) @mkdir($d, 0755, true);
  return $d;
}

function data_file($name){ return data_dir().'/'.$name.'.php'; }

function data_read($name){
  $file = data_file($name);
  if(!is_file($file)) return null;
  $raw = (string)file_get_contents($file);
  $v = json_decode(substr($raw, strpos($raw, "\n") + 1), true);
  return is_array($v) ? $v : null;
}

/* write to a temp file then rename, so a crash never leaves half a file */
function data_write($name, $value){
  $file = data_file($name);
  if(!is_dir(dirname($file))) @mkdir(dirname($file), 0755, true);
  /* the store holds thousands of products, so it is written compact; orders and the rest stay readable */
  $json = json_encode($value, ($name === 'store' ? 0 : JSON_PRETTY_PRINT)|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  if($json === false) return false;
  $tmp = $file.'.'.bin2hex(random_bytes(4)).'.tmp';
  if(@file_put_contents($tmp, FK_GUARD.$json, LOCK_EX) === false) return false;
  if(!@rename($tmp, $file)){ @unlink($tmp); return false; }
  return true;
}

/* ---------------- store (products, settings, …) ---------------- */
function store_defaults(){ return require FK_ROOT.'/inc/defaults.php'; }

function store_load(){
  $d = store_defaults();
  $s = data_read('store');
  if(!$s){
    $file = data_file('store');
    $backups = glob(data_dir().'/backups/store-*.php') ?: [];
    if(is_file($file) || $backups){
      /* the shop has data but store.php is missing or unreadable: never start over with the starting data.
         Keep the unreadable file aside and carry on from the newest readable backup. */
      rsort($backups);
      foreach($backups as $f){ $raw = (string)@file_get_contents($f); $v = json_decode(substr($raw, strpos($raw, "\n") + 1), true); if(is_array($v) && !empty($v['products'])){ $s = $v; break; } }
      if(!$s){ http_response_code(503); header('Retry-After: 300'); exit('The shop is being updated. Please try again in a few minutes.'); }
      if(is_file($file)) @rename($file, data_dir().'/store-unreadable-'.date('Ymd-His').'.php');
      data_write('store', $s);
    } else { $s = $d; data_write('store', $s); }   // first run: seed from defaults
  }
  $version = (int)($s['settings']['content_version'] ?? 1);
  $s += $d;                                       // sections added by later versions
  $s['settings'] += $d['settings'];
  if($version < CONTENT_VERSION){ $s = content_upgrade($s, $d, $version); store_save($s); }
  return $s;
}


/* Content that a newer version of the shop adds or improves, applied once to shops installed
   earlier. It only adds what's missing, and only replaces text and prices the owner hasn't edited: each
   replaced item is checked against the exact default it shipped with. Orders, reviews, payment methods,
   photos, stock status, visibility and anything else set in admin are never changed (version 24 takes off
   two rendered pictures that earlier versions put among the product photos themselves). */
const CONTENT_VERSION = 1;
/* content updates shipped with later versions of the shop go here, each replacing only text the owner has not edited */
function content_upgrade($s, $d, $version){
  $s['settings']['content_version'] = CONTENT_VERSION;
  return $s;
}

function store_save($s){
  $cur = data_file('store');
  if(is_file($cur)){
    $dir = data_dir().'/backups';
    if(!is_dir($dir)) @mkdir($dir, 0755, true);
    @copy($cur, $dir.'/store-'.date('Ymd-His').'-'.bin2hex(random_bytes(2)).'.php');
    $old = glob($dir.'/store-*.php') ?: [];
    sort($old);
    foreach(array_slice($old, 0, max(0, count($old) - 30)) as $f) @unlink($f);
  }
  return data_write('store', $s);
}

/* ---------------- products ---------------- */
function photo_slots(){ return ['', '-2', '-3', '-4']; }

/* the Kiratora logo files (assets/logo-mark.svg, assets/wordmark.svg) inlined into a page, with the
   gradient id made unique per copy; '' when the shop runs under another name or the file is missing */
function brand_svg($name, $class, $uid=''){
  global $STORE;
  if(strcasecmp((string)($STORE['settings']['brand'] ?? ''), 'KIRATORA') !== 0) return '';
  $svg = @file_get_contents(FK_ROOT.'/assets/'.$name.'.svg');
  if(!is_string($svg) || strpos($svg, '<svg') === false) return '';
  $svg = preg_replace('#<title>.*?</title>#s', '', $svg);
  if($uid !== '') $svg = str_replace(['id="mbg"', 'url(#mbg)'], ['id="'.$uid.'"', 'url(#'.$uid.')'], $svg);
  return str_replace(['<svg xmlns="http://www.w3.org/2000/svg" ', "\n"], ['<svg class="'.$class.'" aria-hidden="true" focusable="false" ', ''], $svg);
}

/* a product's photos, in slot order. The folder is listed once per request (a shop with thousands of products
   would otherwise check four slots × four file types for every card shown); photos(null) forgets the list after
   photos were added or removed. */
function photos($id){
  static $have = null, $cards = null;
  if($id === null){ $have = $cards = null; return []; }   /* (photo links are read once per request) */
  if($have === null){
    $have = [];
    foreach(@scandir(FK_ROOT.'/assets/products') ?: [] as $f) $have[$f] = true;
  }
  $out = [];
  foreach(photo_slots() as $suffix){
    foreach(['jpg','jpeg','png','webp'] as $ext){
      if(isset($have["{$id}{$suffix}.{$ext}"])){ $out[] = "assets/products/{$id}{$suffix}.{$ext}"; break; }
    }
  }
  /* a product with no photo of its own shows the one that came with the shop's catalogue (assets/catalog-photos); a photo
     added in Products takes its place */
  if(!$out){
    if($cards === null){ $cards = []; foreach(@scandir(FK_ROOT.'/assets/catalog-photos') ?: [] as $f) $cards[$f] = true; }
    if(isset($cards["{$id}.webp"])) $out[] = "assets/catalog-photos/{$id}.webp";
  }
  /* no photo file: the product's photo link (Admin → Products → Photo link), so the shop needs no photo files at all */
  if(!$out){
    static $links = null;
    if($links === null){ $links = []; foreach($GLOBALS['STORE']['products'] ?? [] as $p_) if(is_remote_img($p_['img'] ?? '')) $links[$p_['id']] = $p_['img']; }
    if(isset($links[$id])) $out[] = $links[$id];
  }
  return $out;
}

/* Shrinks photos over $max px (phone photos are often 4000px and several MB) and turns
   sideways phone JPEGs upright. Needs GD; skipped quietly without it, or when the host's
   memory limit is too small to open the image. */
function shrink_image($file, $max=1600){
  $i = @getimagesize($file);
  if(!$i || !function_exists('imagecreatetruecolor')) return;
  $type = $i[2];
  $orient = ($type === IMAGETYPE_JPEG && function_exists('exif_read_data')) ? (int)(@exif_read_data($file)['Orientation'] ?? 1) : 1;
  if(max($i[0], $i[1]) <= $max && !in_array($orient, [3,6,8], true)) return;
  $load = [IMAGETYPE_JPEG=>'imagecreatefromjpeg', IMAGETYPE_PNG=>'imagecreatefrompng', IMAGETYPE_WEBP=>'imagecreatefromwebp'][$type] ?? '';
  if(!$load || !function_exists($load)) return;
  $limit = ini_get('memory_limit');
  $bytes = (int)$limit * (['g'=>1073741824, 'm'=>1048576, 'k'=>1024][strtolower(substr($limit, -1))] ?? 1);
  if($bytes > 0 && memory_get_usage() + $i[0] * $i[1] * 5 * 2 > $bytes) return;
  $src = @$load($file);
  if(!$src) return;
  if($orient === 3) $src = imagerotate($src, 180, 0);
  if($orient === 6) $src = imagerotate($src, -90, 0);
  if($orient === 8) $src = imagerotate($src, 90, 0);
  $w0 = imagesx($src); $h0 = imagesy($src);
  $r = min(1, $max / max($w0, $h0)); $w = (int)round($w0 * $r); $h = (int)round($h0 * $r);
  $dst = imagecreatetruecolor($w, $h);
  if($type !== IMAGETYPE_JPEG){ imagealphablending($dst, false); imagesavealpha($dst, true); }
  imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $w0, $h0);
  if($type === IMAGETYPE_JPEG) imagejpeg($dst, $file, 85);
  elseif($type === IMAGETYPE_PNG) imagepng($dst, $file, 6);
  elseif(function_exists('imagewebp')) imagewebp($dst, $file, 85);
  if(PHP_VERSION_ID < 80000){ imagedestroy($src); imagedestroy($dst); }   /* freed automatically since PHP 8 */
}

/* A $w-px copy of a product photo for grids and thumbnails, made once and kept in assets/products/thumbs.
   The name carries the source's size+date, so a replaced photo never shows a stale copy. Without GD, the full photo. */
function is_remote_img($u){ return is_string($u) && preg_match('#^https://[^\s"<>]+$#', $u); }
/* a photo's address for links, feeds and emails: photo links as they are, files under the shop's domain */
function img_abs($rel){ return is_remote_img($rel) ? $rel : rtrim($GLOBALS['CONFIG']['domain'] ?? '', '/').'/'.$rel; }
/* a photo's address on the page: files carry their date so a replaced photo shows at once */
function img_src($rel){ return is_remote_img($rel) ? $rel : $rel.'?v='.@filemtime(FK_ROOT.'/'.$rel); }
function thumb($rel, $w=600){
  if(is_remote_img($rel)) return $rel;
  $src = FK_ROOT.'/'.$rel;
  if(!function_exists('imagecreatetruecolor') || !is_file($src)) return $rel;
  if(($sz = @getimagesize($src)) && $sz[0] <= $w && $sz[1] <= $w * 1.5) return $rel;   /* already small: no second copy */
  $tag = substr(md5(filesize($src).'-'.filemtime($src)), 0, 8);
  $t = 'assets/products/thumbs/'.pathinfo($rel, PATHINFO_FILENAME)."-$w-$tag.".pathinfo($rel, PATHINFO_EXTENSION);
  if(is_file(FK_ROOT.'/'.$t)) return $t;
  $dir = FK_ROOT.'/assets/products/thumbs';
  if(!is_dir($dir) && !@mkdir($dir, 0755, true)) return $rel;
  if(!@copy($src, FK_ROOT.'/'.$t)) return $rel;
  shrink_image(FK_ROOT.'/'.$t, $w);
  return $t;
}

/* <img> with a small copy for phones and grids, the full photo for large screens, and fixed
   dimensions so nothing jumps while loading. $lcp = the page's main image (load it first). */
function img_tag($rel, $alt, $sizes='(max-width:520px) 100vw, (max-width:1040px) 50vw, 300px', $lcp=false){
  if(is_remote_img($rel)){
    /* TCGplayer photo links come in several sizes: the browser picks the smallest that is sharp enough */
    $set = '';
    if(preg_match('#^(https://tcgplayer-cdn\.tcgplayer\.com/product/\d+_in_)\d+x\d+(\.jpg)$#', $rel, $m)){
      $set = ' srcset="'.h(implode(', ', array_map(fn($w)=>$m[1].$w.'x'.$w.$m[2].' '.$w.'w', [200, 400, 600, 1000]))).'" sizes="'.h($sizes).'"';
      $rel = $m[1].'400x400'.$m[2];
    }
    return '<img src="'.h($rel).'"'.$set.' width="600" height="600" alt="'.h($alt).'" referrerpolicy="no-referrer"'.($lcp ? ' fetchpriority="high">' : ' loading="lazy" decoding="async">');
  }
  $small = thumb($rel);
  $v = '?v='.@filemtime(FK_ROOT.'/'.$rel);
  $dim = @getimagesize(FK_ROOT.'/'.$small) ?: [600, 600];
  $srcset = $small !== $rel ? ' srcset="'.h($small).' '.$dim[0].'w, '.h($rel.$v).' '.(@getimagesize(FK_ROOT.'/'.$rel)[0] ?: 1600).'w" sizes="'.h($sizes).'"' : '';
  return '<img src="'.h($small === $rel ? $rel.$v : $small).'"'.$srcset.' width="'.(int)$dim[0].'" height="'.(int)$dim[1].'" alt="'.h($alt).'"'
       .($lcp ? ' fetchpriority="high">' : ' loading="lazy" decoding="async">');   /* the main image paints as soon as it arrives */
}

function slugify($s){
  $s = strtolower(strtr(trim((string)$s), ['é'=>'e','è'=>'e','ê'=>'e','É'=>'e','á'=>'a','à'=>'a','ä'=>'a','ó'=>'o','ö'=>'o','ú'=>'u','ü'=>'u','í'=>'i','ñ'=>'n','—'=>'-','–'=>'-']));
  return trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-');
}

/* ---------------- shipping ---------------- */
function ship_zone($store, $country){
  foreach($store['shipping']['zones'] as $z){
    if(in_array($country, $z['countries'], true)) return $z;
  }
  return ['name'=>'Rest of world', 'countries'=>[]] + $store['shipping']['rest'];
}

const SHIP_METHODS = ['standard', 'express'];

/* delivery options shown at checkout, with their names and delivery times */
function ship_methods($store){
  $m = $store['shipping']['methods'] ?? [];
  return ['standard'=>($m['standard'] ?? []) + ['label'=>'Standard', 'days'=>'5–10 working days', 'carrier'=>'Japan Post EMS'],
          'express' =>($m['express'] ?? [])  + ['label'=>'Express',  'days'=>'2–5 working days', 'carrier'=>'DHL or FedEx']];
}

/* a zone's rates per method (older data had one flat rate: that becomes Standard, Express is double) */
function zone_rates($z){
  $std = $z['standard'] ?? ['base'=>(float)($z['base'] ?? 0), 'per_kg'=>(float)($z['per_kg'] ?? 0)];
  $exp = $z['express'] ?? ['base'=>$std['base'] * 2, 'per_kg'=>$std['per_kg'] * 2];
  return ['standard'=>$std, 'express'=>$exp];
}

/* USD: the zone's per-order price + per-kg price × order weight, rounded up to a whole dollar.
   Pass the goods total to apply free shipping: Standard becomes free and Express costs only the difference. */
function shipping_usd($store, $country, $kg, $method='standard', $goods=null){
  $z = zone_rates(ship_zone($store, $country));
  $price = function($m) use($z, $kg, $store){
    $v = round((float)$z[$m]['base'] + (float)$z[$m]['per_kg'] * $kg, 2);
    return empty($store['shipping']['round_up']) ? $v : ceil($v);
  };
  $m = $method === 'express' ? 'express' : 'standard';
  if($goods !== null && free_shipping($store, $goods)) return $m === 'express' ? max(0, round($price('express') - $price('standard'), 2)) : 0;
  return $price($m);
}

/* free Standard shipping once the goods total reaches this (USD; 0 = off) */
function free_ship_usd($store){ return max(0, (float)($store['settings']['free_ship_usd'] ?? 0)); }
function free_shipping($store, $goods){ $t = free_ship_usd($store); return $t > 0 && round($goods, 2) >= $t; }

/* "3–6 working days" → [3, 6], for Google's delivery-time data */
function ship_day_range($days){ return preg_match('/(\d+)\D+(\d+)/', (string)$days, $m) ? [(int)$m[1], (int)$m[2]] : [5, 10]; }

/* ---------------- email ---------------- */
/* =?UTF-8?B?…?= so names like “Pokémon” and dashes survive in subjects and sender names */
function mail_header($s){ return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?'.base64_encode($s).'?=' : $s; }

/* UTF-8 plain-text mail from the shop address. With an SMTP server set in Admin → Settings → Email
   (e.g. your mailbox provider), mail goes out through it and lands in inboxes more reliably;
   otherwise PHP's mail() is used, with the envelope sender (-f) set to the shop address so SPF
   checks line up (hosts that refuse -f get a second try without it). */
function shop_mail($to, $subject, $body, $reply_to='', $html=''){
  $cfg = $GLOBALS['STORE']['settings'];
  $from = filter_var($cfg['email'], FILTER_VALIDATE_EMAIL) ? $cfg['email'] : $cfg['order_email'];
  $headers = array_values(array_filter([
    'From: '.mail_header($cfg['brand']).' <'.$from.'>',
    $reply_to ? 'Reply-To: '.$reply_to : '',
    'MIME-Version: 1.0',
  ]));
  $subject = mail_header($subject);
  $qp = fn($t)=>quoted_printable_encode(str_replace("\n", "\r\n", str_replace("\r\n", "\n", $t)));   /* real line breaks, not =0A */
  if($html !== ''){   /* HTML with the plain text alongside, for mail apps that don't show HTML */
    $b = 'b'.bin2hex(random_bytes(12));
    $headers[] = 'Content-Type: multipart/alternative; boundary="'.$b.'"';
    $body = "--$b\r\nContent-Type: text/plain; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n".$qp($body)
          ."\r\n--$b\r\nContent-Type: text/html; charset=UTF-8\r\nContent-Transfer-Encoding: quoted-printable\r\n\r\n".$qp($html)."\r\n--$b--\r\n";
  } else {
    $headers[] = 'Content-Type: text/plain; charset=UTF-8';
    $headers[] = 'Content-Transfer-Encoding: quoted-printable';
    $body = $qp($body);
  }
  $GLOBALS['FK_MAIL_ERROR'] = '';
  if(trim($cfg['smtp_host'] ?? '') !== '') return smtp_send($cfg, $from, $to, $subject, $body, $headers);
  $ok = @mail($to, $subject, $body, implode("\r\n", $headers), '-f'.$from) || @mail($to, $subject, $body, implode("\r\n", $headers));
  if(!$ok) $GLOBALS['FK_MAIL_ERROR'] = 'PHP mail() failed: the host may not allow sending mail from PHP. Set an SMTP server in Settings → Email.';
  return $ok;
}

/* a small SMTP client: SSL (port 465) or STARTTLS (587), AUTH PLAIN/LOGIN, certificate checked */
function smtp_send($cfg, $from, $to, $subject, $body, $headers){
  $host = trim($cfg['smtp_host']); $secure = $cfg['smtp_secure'] ?? 'tls';
  $port = (int)($cfg['smtp_port'] ?? 0) ?: ($secure === 'ssl' ? 465 : 587);
  $ctx = stream_context_create(['ssl'=>['verify_peer'=>true, 'verify_peer_name'=>true, 'peer_name'=>$host, 'SNI_enabled'=>true]]);
  $fp = @stream_socket_client(($secure === 'ssl' ? 'ssl://' : 'tcp://').$host.':'.$port, $errno, $errstr, 15, STREAM_CLIENT_CONNECT, $ctx);
  if(!$fp){ $GLOBALS['FK_MAIL_ERROR'] = "Couldn’t connect to $host:$port ($errstr)."; error_log('shop smtp: '.$GLOBALS['FK_MAIL_ERROR']); return false; }
  stream_set_timeout($fp, 20);
  $talk = function($line, $want) use($fp){
    if($line !== null) fwrite($fp, $line."\r\n");
    $reply = '';
    while(($l = fgets($fp, 2048)) !== false){ $reply .= $l; if(strlen($l) < 4 || $l[3] !== '-') break; }
    if(!in_array((int)substr($reply, 0, 3), (array)$want, true)) throw new RuntimeException(trim($reply) ?: 'no answer from the server');
    return $reply;
  };
  $me = preg_replace('/[^a-z0-9.-]/i', '', parse_url($cfg['domain'] ?? '', PHP_URL_HOST) ?: 'localhost');
  try {
    $talk(null, 220);
    $caps = $talk("EHLO $me", 250);
    if($secure === 'tls'){
      $talk('STARTTLS', 220);
      $method = STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | (defined('STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT') ? STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT : 0);
      if(!@stream_socket_enable_crypto($fp, true, $method)) throw new RuntimeException('STARTTLS failed (certificate or TLS version)');
      $caps = $talk("EHLO $me", 250);
    }
    if(($cfg['smtp_user'] ?? '') !== ''){
      if(preg_match('/AUTH[ =][^\r\n]*PLAIN/i', $caps)) $talk('AUTH PLAIN '.base64_encode("\0".$cfg['smtp_user']."\0".($cfg['smtp_pass'] ?? '')), 235);
      else { $talk('AUTH LOGIN', 334); $talk(base64_encode($cfg['smtp_user']), 334); $talk(base64_encode($cfg['smtp_pass'] ?? ''), 235); }
    }
    $talk("MAIL FROM:<$from>", 250);
    $talk("RCPT TO:<$to>", [250, 251]);
    $talk('DATA', 354);
    $msg = implode("\r\n", array_merge(['Date: '.date('r'), 'Message-ID: <'.bin2hex(random_bytes(12)).'@'.$me.'>', "To: <$to>", "Subject: $subject"], $headers))
         ."\r\n\r\n".preg_replace("/\r?\n/", "\r\n", $body);
    fwrite($fp, preg_replace('/^\./m', '..', $msg)."\r\n.\r\n");
    $talk(null, 250);
    try { $talk('QUIT', 221); } catch(RuntimeException $e){}
    fclose($fp);
    return true;
  } catch(RuntimeException $e){
    $GLOBALS['FK_MAIL_ERROR'] = "The mail server said: ".$e->getMessage();
    error_log('shop smtp: '.$GLOBALS['FK_MAIL_ERROR']);
    @fclose($fp);
    return false;
  }
}

/* ---------------- orders (data/orders/{ref}.php) ---------------- */
/* a random key made on first use, for links that only the customer should be able to open */
function site_secret(){
  $s = data_read('secret');
  if(empty($s['key'])){ $s = ['key'=>bin2hex(random_bytes(32))]; data_write('secret', $s); }
  return $s['key'];
}
/* the key in a customer's payment link, so order pages can't be opened by guessing references */
function order_key($ref){ return substr(hash_hmac('sha256', 'order|'.$ref, site_secret()), 0, 24); }
function order_key_ok($ref, $k){ return valid_ref($ref) && is_string($k) && hash_equals(order_key($ref), $k); }

function valid_ref($ref){ return is_string($ref) && preg_match('/^KR-\d{2}-[A-F0-9]{5}$/', $ref); }

function new_order_ref(){
  do { $ref = 'KR-'.date('y').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)); }
  while(is_file(data_file('orders/'.$ref)));
  return $ref;
}

function order_save($order){ return valid_ref($order['ref'] ?? '') && data_write('orders/'.$order['ref'], $order); }
function order_load($ref){ return valid_ref($ref) ? data_read('orders/'.$ref) : null; }

function orders_all(){
  $out = [];
  foreach(array_merge(glob(data_dir().'/orders/PR-*.php') ?: [], glob(data_dir().'/orders/PK-*.php') ?: [], glob(data_dir().'/orders/FK-*.php') ?: []) as $f){
    $o = order_load(basename($f, '.php'));
    if($o) $out[] = $o;
  }
  usort($out, fn($a, $b) => strcmp($b['time_iso'] ?? '', $a['time_iso'] ?? ''));
  return $out;
}

require FK_ROOT.'/inc/customs.php';
