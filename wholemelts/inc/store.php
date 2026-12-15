<?php
/* Shared by index.php (storefront) and admin.php (backend): data storage, sessions,
   security helpers, email (SMTP), text messages (Twilio), orders and product photos. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

/* Every data file starts with this line, so opening one in a browser shows nothing
   even on hosts that ignore data/.htaccess. The JSON follows on the next line. */
const FK_GUARD = "<?php http_response_code(404); exit; ?>\n";

const PRODUCT_STATUSES = ['in'=>'In stock', 'new'=>'New', 'low'=>'Low stock', 'preorder'=>'Preorder', 'soldout'=>'Sold out'];
const ORDER_STATUSES   = ['new'=>'Awaiting payment', 'reported'=>'Payment reported', 'paid'=>'Paid', 'shipped'=>'Shipped', 'cancelled'=>'Cancelled'];
const FLAVOR_KINDS     = ['dual'=>'Dual Chamber pairing', 'single'=>'V6 / V7 / Phase single tank', 'candy'=>'Candy Shop'];
const RENDERS          = ['dual'=>'Dual Chamber device', 'v7'=>'V6 / V7 single-tank device', 'phase'=>'Phase holographic device', 'candy'=>'Candy Shop device', 'jar'=>'Wax jar (28G)'];
const BADGE_STYLES     = ['green'=>'Emerald', 'dark'=>'Dark', 'candy'=>'Candy pink'];
const PAYMENT_TYPES    = ['manual'=>'Send instructions (Cash App, Zelle, Apple Pay, Chime…)', 'crypto'=>'Crypto address (ETH, USDT…)', 'bitcoin'=>'Bitcoin, paid and detected on the order page'];
const US_STATES = ['AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas','CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut',
  'DE'=>'Delaware','DC'=>'District of Columbia','FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho','IL'=>'Illinois','IN'=>'Indiana',
  'IA'=>'Iowa','KS'=>'Kansas','KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland','MA'=>'Massachusetts','MI'=>'Michigan',
  'MN'=>'Minnesota','MS'=>'Mississippi','MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada','NH'=>'New Hampshire','NJ'=>'New Jersey',
  'NM'=>'New Mexico','NY'=>'New York','NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma','OR'=>'Oregon','PA'=>'Pennsylvania',
  'RI'=>'Rhode Island','SC'=>'South Carolina','SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah','VT'=>'Vermont','VA'=>'Virginia',
  'WA'=>'Washington','WV'=>'West Virginia','WI'=>'Wisconsin','WY'=>'Wyoming'];

/* A product choice can carry its own price: "Winter Edition Wax Jar Ounce (28G) = 240". */
function opt_split($o){ return preg_match('/^(.*\S)\s*=\s*\$?\s*(\d+(?:\.\d{1,2})?)\s*$/', (string)$o, $m) ? [$m[1], round((float)$m[2], 2)] : [trim((string)$o), null]; }
function opt_labels($p){ return array_map(fn($o)=>opt_split($o)[0], (array)($p['options'] ?? [])); }
function opt_price($p, $label){ foreach((array)($p['options'] ?? []) as $o){ [$l, $pr] = opt_split($o); if($l === $label) return $pr; } return null; }

function status_label($list, $key){ return $list[$key] ?? (string)$key; }
function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }
function usd($v){ return '$'.number_format((float)$v, 2); }

function is_https(){
  return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https'
      || (int)($_SERVER['SERVER_PORT'] ?? 0) === 443;
}
function is_local_host(){
  $h = strtolower(preg_replace('/:\d+$/', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
  return $h === '' || $h === 'localhost' || $h === '127.0.0.1' || $h === '[::1]' || substr($h, -6) === '.local' || substr($h, -5) === '.test';
}

/* Security headers for every page. HSTS only once the site is already on HTTPS. */
function security_headers($admin=false){
  header('X-Content-Type-Options: nosniff');
  header('X-Frame-Options: '.($admin ? 'DENY' : 'SAMEORIGIN'));
  header('Referrer-Policy: strict-origin-when-cross-origin');
  header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=()');
  header('Cross-Origin-Opener-Policy: same-origin');
  if(is_https()) header('Strict-Transport-Security: max-age=31536000');
}

/* Settings → Security → "Always use HTTPS": every http:// visit moves to https:// (not on localhost) */
function force_https($on){
  if(!$on || is_https() || is_local_host() || PHP_SAPI === 'cli') return;
  header('Location: https://'.$_SERVER['HTTP_HOST'].($_SERVER['REQUEST_URI'] ?? '/'), true, 301); exit;
}

function start_session($name='wmsid'){
  if(session_status() === PHP_SESSION_ACTIVE) return;
  session_name($name);
  @ini_set('session.use_strict_mode', '1');
  @ini_set('session.use_only_cookies', '1');
  session_set_cookie_params(['lifetime'=>0, 'path'=>'/', 'secure'=>is_https(), 'httponly'=>true, 'samesite'=>'Lax']);
  /* some hosts' session folder isn't writable (or is outside open_basedir): keep sessions in data/ instead */
  $path = preg_replace('/^.*;/', '', (string)session_save_path()) ?: sys_get_temp_dir();
  if(!@is_dir($path) || !@is_writable($path)){
    $own = FK_ROOT.'/data/sessions';
    if(!is_dir($own)) @mkdir($own, 0700, true);
    if(is_writable($own)){ session_save_path($own); @ini_set('session.gc_probability', '1'); @ini_set('session.gc_divisor', '100'); }
  }
  @session_start();
}

/* one token per visitor session, checked on every form post */
function csrf_token(){ if(empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(){ return '<input type="hidden" name="csrf" value="'.h(csrf_token()).'">'; }
function csrf_ok(){ return is_string($_POST['csrf'] ?? null) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], $_POST['csrf']); }

function client_ip(){ return (string)($_SERVER['REMOTE_ADDR'] ?? ''); }

/* At most $max actions of one kind per IP inside $window seconds. Records the action when allowed. */
function rate_ok($bucket, $max, $window=3600){
  if($max <= 0) return true;
  $all = data_read('ratelimit') ?: [];
  $now = time(); $key = $bucket.'|'.hash('sha256', client_ip());
  foreach($all as $k=>$ts){ $all[$k] = array_values(array_filter((array)$ts, fn($t)=>$t > $now - 86400)); if(!$all[$k]) unset($all[$k]); }
  $recent = array_filter($all[$key] ?? [], fn($t)=>$t > $now - $window);
  if(count($recent) >= $max){ data_write('ratelimit', $all); return false; }
  $all[$key][] = $now;
  data_write('ratelimit', $all);
  return true;
}

/* ---------------- data files ---------------- */
function data_dir(){
  $d = getenv('AU_DATA_DIR') ?: FK_ROOT.'/data';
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
  $json = json_encode($value, JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);
  if($json === false) return false;
  $tmp = $file.'.'.bin2hex(random_bytes(4)).'.tmp';
  if(@file_put_contents($tmp, FK_GUARD.$json, LOCK_EX) === false) return false;
  if(!@rename($tmp, $file)){ @unlink($tmp); return false; }
  return true;
}

/* ---------------- store (settings, products, pages, …) ---------------- */
function store_defaults(){ return require FK_ROOT.'/inc/defaults.php'; }

function store_load(){
  $d = store_defaults();
  $s = data_read('store');
  if(!$s){ $s = $d; data_write('store', $s); }    // first run: seed from defaults
  foreach($d as $k=>$v) if(!array_key_exists($k, $s)) $s[$k] = $v;   // sections added by later versions
  foreach(['settings', 'home'] as $k) $s[$k] += $d[$k];
  return $s;
}

/* keeps the last 30 versions in data/backups/ */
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

/* ---------------- product photos ---------------- */
function photo_slots(){ return ['', '-2', '-3', '-4']; }

function photos($id){
  $out = [];
  foreach(photo_slots() as $suffix){
    foreach(['jpg','jpeg','png','webp'] as $ext){
      $rel = "assets/products/{$id}{$suffix}.{$ext}";
      if(is_file(FK_ROOT.'/'.$rel)){ $out[] = $rel; break; }
    }
  }
  return $out;
}

/* Shrinks photos over $max px and turns sideways phone JPEGs upright. Needs GD; skipped quietly without it. */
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
}

function slugify($s){
  $s = strtolower(strtr(trim((string)$s), ['é'=>'e','è'=>'e','á'=>'a','ó'=>'o','ú'=>'u','í'=>'i','ñ'=>'n','—'=>'-','–'=>'-']));
  return trim(preg_replace('/[^a-z0-9]+/', '-', $s), '-');
}
/* page addresses may have one folder, e.g. blog/my-post */
function slugify_path($s){
  $parts = array_filter(array_map('slugify', explode('/', trim((string)$s, "/ \t"))), 'strlen');
  return implode('/', array_slice($parts, 0, 2));
}

/* ---------------- phone numbers ---------------- */
/* US numbers to +1XXXXXXXXXX; numbers already starting with + are kept as typed */
function phone_e164($p){
  $p = trim((string)$p);
  if($p === '') return '';
  if($p[0] === '+'){ $d = preg_replace('/\D/', '', $p); return strlen($d) >= 8 ? '+'.$d : ''; }
  $d = preg_replace('/\D/', '', $p);
  if(strlen($d) === 11 && $d[0] === '1') $d = substr($d, 1);
  return strlen($d) === 10 ? '+1'.$d : '';
}

/* ---------------- email ---------------- */
function mail_header($s){ return preg_match('/[^\x20-\x7E]/', $s) ? '=?UTF-8?B?'.base64_encode($s).'?=' : $s; }

/* UTF-8 plain-text mail from the shop address. With an SMTP server set in Admin → Email & SMS, mail goes
   out through it (lands in inboxes more reliably); otherwise PHP's mail() is used. */
function shop_mail($to, $subject, $body, $reply_to=''){
  $cfg = $GLOBALS['STORE']['settings'];
  $GLOBALS['FK_MAIL_ERROR'] = '';
  if(!filter_var($to, FILTER_VALIDATE_EMAIL)){ $GLOBALS['FK_MAIL_ERROR'] = 'No valid address to send to.'; return false; }
  $from = filter_var($cfg['mail_from'] ?? '', FILTER_VALIDATE_EMAIL) ? $cfg['mail_from'] : (filter_var($cfg['email'], FILTER_VALIDATE_EMAIL) ? $cfg['email'] : $cfg['order_email']);
  $headers = array_values(array_filter([
    'From: '.mail_header($cfg['mail_from_name'] ?: $cfg['brand']).' <'.$from.'>',
    $reply_to && filter_var($reply_to, FILTER_VALIDATE_EMAIL) ? 'Reply-To: '.$reply_to : '',
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: quoted-printable',
  ]));
  $subject = mail_header(str_replace(["\r", "\n"], ' ', $subject));
  $body = quoted_printable_encode(str_replace("\n", "\r\n", str_replace("\r\n", "\n", $body)));
  if(getenv('AU_MAIL_LOG')){ @file_put_contents(getenv('AU_MAIL_LOG'), "TO: $to\nSUBJECT: $subject\n".quoted_printable_decode($body)."\n-----\n", FILE_APPEND); return true; }
  if(trim($cfg['smtp_host'] ?? '') !== '') return smtp_send($cfg, $from, $to, $subject, $body, $headers);
  $ok = @mail($to, $subject, $body, implode("\r\n", $headers), '-f'.$from) || @mail($to, $subject, $body, implode("\r\n", $headers));
  if(!$ok) $GLOBALS['FK_MAIL_ERROR'] = 'PHP mail() failed: the host may not allow sending mail from PHP. Set an SMTP server in Email & SMS.';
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

/* ---------------- text messages (Twilio) ---------------- */
function sms_ready(){
  $c = $GLOBALS['STORE']['settings'];
  return !empty($c['sms_enabled']) && trim($c['twilio_sid'] ?? '') !== '' && trim($c['twilio_token'] ?? '') !== '' && phone_e164($c['twilio_from'] ?? '') !== '';
}

/* Sends one text through Twilio's API. Returns true, or false with the reason in $GLOBALS['FK_SMS_ERROR']. */
function shop_sms($to, $body){
  $c = $GLOBALS['STORE']['settings'];
  $GLOBALS['FK_SMS_ERROR'] = '';
  $to = phone_e164($to);
  if(!sms_ready()){ $GLOBALS['FK_SMS_ERROR'] = 'Text messages are off or not set up.'; return false; }
  if($to === ''){ $GLOBALS['FK_SMS_ERROR'] = 'Not a valid mobile number.'; return false; }
  if(getenv('AU_MAIL_LOG')){ @file_put_contents(getenv('AU_MAIL_LOG'), "SMS TO: $to\n$body\n-----\n", FILE_APPEND); return true; }
  if(!function_exists('curl_init')){ $GLOBALS['FK_SMS_ERROR'] = 'PHP cURL is not available on this host.'; return false; }
  $sid = trim($c['twilio_sid']);
  $ch = curl_init('https://api.twilio.com/2010-04-01/Accounts/'.rawurlencode($sid).'/Messages.json');
  curl_setopt_array($ch, [CURLOPT_POST=>true, CURLOPT_RETURNTRANSFER=>true, CURLOPT_TIMEOUT=>15,
    CURLOPT_USERPWD=>$sid.':'.trim($c['twilio_token']),
    CURLOPT_POSTFIELDS=>http_build_query(['To'=>$to, 'From'=>phone_e164($c['twilio_from']), 'Body'=>mb_substr($body, 0, 1500)])]);
  $res = curl_exec($ch); $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch);
  if($code >= 200 && $code < 300) return true;
  $msg = json_decode((string)$res, true)['message'] ?? ($err ?: 'HTTP '.$code);
  $GLOBALS['FK_SMS_ERROR'] = 'Twilio said: '.$msg;
  error_log('shop sms: '.$GLOBALS['FK_SMS_ERROR']);
  return false;
}

/* {name} placeholders in the editable message templates */
function fill_template($tpl, $vars){
  return strtr((string)$tpl, array_combine(array_map(fn($k)=>'{'.$k.'}', array_keys($vars)), array_map('strval', array_values($vars))));
}

/* ---------------- orders (data/orders/{ref}.php) ---------------- */
function site_secret(){
  $s = data_read('secret');
  if(empty($s['key'])){ $s = ['key'=>bin2hex(random_bytes(32))]; data_write('secret', $s); }
  return $s['key'];
}
/* the key in a customer's order link, so order pages can't be opened by guessing references */
function order_key($ref){ return substr(hash_hmac('sha256', 'order|'.$ref, site_secret()), 0, 24); }
function order_key_ok($ref, $k){ return valid_ref($ref) && is_string($k) && hash_equals(order_key($ref), $k); }

function valid_ref($ref){ return is_string($ref) && preg_match('/^WM-\d{2}-[A-F0-9]{5}$/', $ref); }

function new_order_ref(){
  do { $ref = 'WM-'.date('y').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 5)); }
  while(is_file(data_file('orders/'.$ref)));
  return $ref;
}
function order_save($order){ return valid_ref($order['ref'] ?? '') && data_write('orders/'.$order['ref'], $order); }
function order_load($ref){ return valid_ref($ref) ? data_read('orders/'.$ref) : null; }
function order_delete($ref){ return valid_ref($ref) && @unlink(data_file('orders/'.$ref)); }

function orders_all(){
  $out = [];
  foreach(glob(data_dir().'/orders/WM-*.php') ?: [] as $f){
    $o = order_load(basename($f, '.php'));
    if($o) $out[] = $o;
  }
  usort($out, fn($a, $b) => strcmp($b['time_iso'] ?? '', $a['time_iso'] ?? ''));
  return $out;
}

/* The privacy policy promises customer details are erased N days after delivery: shipped orders older than
   that keep only the reference, items and totals. Runs when the admin is opened. Returns how many were erased. */
function purge_old_orders($days){
  $days = (int)$days; if($days <= 0) return 0;
  $n = 0;
  foreach(orders_all() as $o){
    if(($o['status'] ?? '') !== 'shipped' || !empty($o['purged'])) continue;
    $since = strtotime($o['shipped_iso'] ?? $o['time_iso'] ?? 'now');
    if($since > time() - $days * 86400) continue;
    foreach(['name','email','phone','address1','address2','city','zip','notes','ip','payment_note'] as $k) if(isset($o[$k])) $o[$k] = '';
    $o['purged'] = gmdate('c'); $o['log'][] = [gmdate('c'), 'Customer details erased ('.$days.'-day privacy rule)'];
    order_save($o); $n++;
  }
  return $n;
}

/* tracking links for the carriers in the shipping notice */
const CARRIERS = ['usps'=>['USPS', 'https://tools.usps.com/go/TrackConfirmAction?tLabels='], 'ups'=>['UPS', 'https://www.ups.com/track?tracknum='],
                  'fedex'=>['FedEx', 'https://www.fedex.com/fedextrack/?trknbr='], 'dhl'=>['DHL', 'https://www.dhl.com/us-en/home/tracking.html?tracking-id='],
                  'other'=>['Other', '']];
function tracking_url($carrier, $num){ $c = CARRIERS[$carrier] ?? null; return $c && $c[1] !== '' && $num !== '' ? $c[1].rawurlencode($num) : ''; }

/* the customer's private order page (payment instructions and status), as a full link for emails and texts */
function order_link($ref){
  $c = $GLOBALS['STORE']['settings'];
  $d = rtrim($c['domain'], '/');
  return !empty($c['pretty_urls']) ? $d.'/order/'.rawurlencode($ref).'?k='.order_key($ref)
                                   : $d.'/index.php?'.http_build_query(['r'=>'order/'.$ref, 'k'=>order_key($ref)]);
}

/* the closing lines of every customer email */
function mail_signature(){
  $c = $GLOBALS['STORE']['settings'];
  $lines = array_filter([$c['brand'].' — '.rtrim($c['domain'], '/'), 'Questions: '.$c['email'].($c['support_hours'] !== '' ? ' ('.$c['support_hours'].')' : ''),
                         trim(($c['legal_name'] ?? '').(($c['address'] ?? '') !== '' ? ', '.$c['address'] : ''), ', ')]);
  return implode("\n", $lines)."\n";
}
