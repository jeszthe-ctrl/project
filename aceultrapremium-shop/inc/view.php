<?php
/* Rendering helpers shared by the storefront: links, the text formatter, gold titles and the 3D product drawings. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

/* ---------------- links ---------------- */
/* $path is a site path: '' (home), 'flavors', 'blog/my-post', 'product/id', 'cart', 'checkout', 'order/REF' … */
function link_to($path, $q=[]){
  global $BASE, $CONFIG;
  $path = ltrim((string)$path, '/');
  if(!empty($CONFIG['pretty_urls'])) return $BASE.$path.($q ? '?'.http_build_query($q) : '');
  if($path === '' && !$q) return $BASE;
  return $BASE.'index.php?'.http_build_query(($path !== '' ? ['r'=>$path] : []) + $q);
}
function abs_link($path, $q=[]){
  global $CONFIG;
  $path = ltrim((string)$path, '/');
  $d = rtrim($CONFIG['domain'], '/');
  if(!empty($CONFIG['pretty_urls'])) return $d.'/'.$path.($q ? '?'.http_build_query($q) : '');
  return $d.'/'.($path === '' && !$q ? '' : 'index.php?'.http_build_query(($path !== '' ? ['r'=>$path] : []) + $q));
}

/* links written as the full site address (https://aceultrapremium.shop/flavors) point at this copy of the site,
   so they keep working on a test domain and when clean addresses are off */
function local_href($href){
  global $CONFIG;
  $href = trim((string)$href);
  foreach(array_unique([rtrim($CONFIG['domain'], '/'), 'https://aceultrapremium.shop', 'http://aceultrapremium.shop', 'https://www.aceultrapremium.shop']) as $d){
    if($d !== '' && stripos($href, $d) === 0 && (strlen($href) === strlen($d) || in_array($href[strlen($d)], ['/', '?', '#'], true))){
      $rest = substr($href, strlen($d));
      $frag = ''; if(($p = strpos($rest, '#')) !== false){ $frag = substr($rest, $p); $rest = substr($rest, 0, $p); }
      return link_to(trim(parse_url($rest, PHP_URL_PATH) ?? '', '/')).$frag;
    }
  }
  if($href !== '' && $href[0] === '/' && (strlen($href) === 1 || $href[1] !== '/')) return link_to(trim($href, '/'));
  if(preg_match('#^(https?:|mailto:|tel:|\#)#i', $href)) return $href;
  return link_to($href);
}
function is_external($href){ return preg_match('#^https?://#i', $href) && strpos($href, $GLOBALS['BASE'] ?? '/') !== 0; }

/* ---------------- text formatting ---------------- */
/* **bold**, *italic*, `code`, [text](link) and bare https:// links, on already-escaped text */
function inline($text){
  $keep = [];
  $hold = function($html) use(&$keep){ $keep[] = $html; return "\x01".(count($keep) - 1)."\x02"; };
  $s = h($text);
  $s = preg_replace_callback('/`([^`]+)`/', fn($m)=>$hold('<code>'.$m[1].'</code>'), $s);
  $s = preg_replace_callback('/\[([^\]]+)\]\(([^)\s]+)\)/', function($m) use($hold){
    $href = local_href(html_entity_decode($m[2], ENT_QUOTES, 'UTF-8'));
    $ext = preg_match('#^https?://#i', $href) && !preg_match('#^https?://[^/]*aceultrapremium#i', $href);
    return $hold('<a class="link" href="'.h($href).'"'.($ext ? ' rel="noopener" target="_blank"' : '').'>'.$m[1].'</a>');
  }, $s);
  $s = preg_replace_callback('#\bhttps?://[^\s<]+[^\s<.,;:!?)]#', fn($m)=>$hold('<a class="link" href="'.h(local_href(html_entity_decode($m[0]))).'">'.$m[0].'</a>'), $s);
  $s = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $s);
  $s = preg_replace('/(?<![\w*])\*(?!\s)(.+?)(?<!\s)\*(?![\w*])/s', '<em>$1</em>', $s);
  return preg_replace_callback("/\x01(\d+)\x02/", fn($m)=>$keep[(int)$m[1]], $s);
}

/* the editable text format: paragraphs, ## headings, * / - bullets (nested by 2 spaces), 1. numbered lists, --- rules */
function md($text){
  $lines = preg_split('/\r?\n/', (string)$text);
  $out = ''; $para = []; $stack = [];   // $stack: list of [type, indent]
  $flush = function() use(&$out, &$para){ if($para){ $out .= '<p>'.inline(implode(' ', $para)).'</p>'; $para = []; } };
  $close_lists = function($to=0) use(&$out, &$stack){ while(count($stack) > $to){ [$t] = array_pop($stack); $out .= '</li></'.$t.'>'; } };
  foreach($lines as $raw){
    $line = rtrim($raw);
    if(trim($line) === ''){ $flush(); $close_lists(); continue; }
    if(preg_match('/^(#{1,4})\s+(.*)$/', $line, $m)){
      $flush(); $close_lists();
      $lvl = max(2, strlen($m[1])); $id = slugify(strip_tags(inline($m[2])));
      $out .= "<h$lvl id=\"".h($id)."\">".inline($m[2])."</h$lvl>"; continue;
    }
    if(preg_match('/^\s*-{3,}\s*$/', $line)){ $flush(); $close_lists(); $out .= '<hr>'; continue; }
    if(preg_match('/^(\s*)([*-]|\d+[.)])\s+(.*)$/', $line, $m)){
      $flush();
      $indent = intdiv(strlen(str_replace("\t", '  ', $m[1])), 2);
      $type = ctype_digit($m[2][0]) ? 'ol' : 'ul';
      $depth = count($stack);
      if($depth === 0 || $indent > $stack[$depth-1][1]){
        $out .= '<'.$type.'><li>'; $stack[] = [$type, $indent];
      } else {
        while(count($stack) > 1 && $indent < $stack[count($stack)-1][1]){ [$t] = array_pop($stack); $out .= '</li></'.$t.'>'; }
        if($stack[count($stack)-1][0] !== $type){ [$t, $ind] = array_pop($stack); $out .= '</li></'.$t.'><'.$type.'><li>'; $stack[] = [$type, $ind]; }
        else $out .= '</li><li>';
      }
      $out .= inline($m[3]);
      continue;
    }
    if($stack){ $out .= ' '.inline(trim($line)); continue; }   // a wrapped list line
    $para[] = trim($line);
  }
  $flush(); $close_lists();
  return $out;
}

/* one paragraph's worth of inline text, no <p> */
function rich($text){ return inline((string)$text); }

/* titles: *words* show in gold */
function gold_title($t){ return preg_replace('/\*(.+?)\*/', '<span class="gold-text">$1</span>', h($t)); }
function plain_title($t){ return str_replace('*', '', (string)$t); }
function plain_text($md, $len=160){
  $s = preg_replace(['/\[([^\]]+)\]\([^)]*\)/', '/[*`#>]/', '/\s+/'], ['$1', '', ' '], (string)$md);
  $s = trim($s);
  return mb_strlen($s) > $len ? rtrim(mb_substr($s, 0, $len - 1)).'…' : $s;
}

/* ---------------- 3D drawings (used where a product has no photo) ---------------- */
function svg_defs(){ ?>
<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="gMetal" x1="0" x2="1" y1="0" y2="0"><stop offset="0" stop-color="#6b4f14"/><stop offset=".12" stop-color="#c9a03a"/><stop offset=".28" stop-color="#fff1bf"/><stop offset=".42" stop-color="#e2b84e"/><stop offset=".7" stop-color="#a77b22"/><stop offset=".88" stop-color="#e6c25a"/><stop offset="1" stop-color="#5a420f"/></linearGradient>
    <linearGradient id="gMetalV" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#fff1bf"/><stop offset=".35" stop-color="#e2b84e"/><stop offset="1" stop-color="#6b4f14"/></linearGradient>
    <linearGradient id="oMetal" x1="0" x2="1"><stop offset="0" stop-color="#6a2a00"/><stop offset=".14" stop-color="#d9670b"/><stop offset=".3" stop-color="#ffd2a0"/><stop offset=".45" stop-color="#ff8a1f"/><stop offset=".72" stop-color="#b94f00"/><stop offset=".88" stop-color="#ff9b3d"/><stop offset="1" stop-color="#5a2200"/></linearGradient>
    <linearGradient id="sMetal" x1="0" x2="1"><stop offset="0" stop-color="#1a1a1e"/><stop offset=".14" stop-color="#3b3b42"/><stop offset=".3" stop-color="#a9a9b4"/><stop offset=".45" stop-color="#4b4b55"/><stop offset=".72" stop-color="#26262b"/><stop offset=".88" stop-color="#5d5d68"/><stop offset="1" stop-color="#121214"/></linearGradient>
    <linearGradient id="kMetal" x1="0" x2="1"><stop offset="0" stop-color="#050505"/><stop offset=".2" stop-color="#2a2a2e"/><stop offset=".35" stop-color="#55555c"/><stop offset=".5" stop-color="#1b1b1e"/><stop offset="1" stop-color="#060606"/></linearGradient>
    <linearGradient id="oil" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#3a2203" stop-opacity=".2"/><stop offset=".18" stop-color="#ffcf5a"/><stop offset=".6" stop-color="#e08a0c"/><stop offset="1" stop-color="#7a3b00"/></linearGradient>
    <linearGradient id="glass" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".3" stop-color="#fff" stop-opacity=".55"/><stop offset=".45" stop-color="#fff" stop-opacity="0"/></linearGradient>
    <radialGradient id="ball" cx=".36" cy=".3" r=".8"><stop offset="0" stop-color="#fff6d2"/><stop offset=".18" stop-color="#f4d371"/><stop offset=".5" stop-color="#c4952c"/><stop offset=".82" stop-color="#6e4f12"/><stop offset="1" stop-color="#2e2005"/></radialGradient>
    <radialGradient id="ballSpec" cx=".33" cy=".25" r=".3"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
    <linearGradient id="panel" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#7d5b16"/><stop offset=".5" stop-color="#3d2b07"/><stop offset="1" stop-color="#1c1403"/></linearGradient>
    <symbol id="spade" viewBox="0 0 24 24"><path d="M12 2C9 6 4 8.6 4 13a4.3 4.3 0 0 0 7 3.4L10 21h4l-1-4.6A4.3 4.3 0 0 0 20 13c0-4.4-5-7-8-11z"/></symbol>
  </defs>
</svg>
<?php }

function svg_trophy($class='trophy'){
  return '<svg class="'.h($class).'" viewBox="0 0 300 360" aria-hidden="true">'
   .'<ellipse cx="150" cy="340" rx="96" ry="12" fill="#000" opacity=".6"/><path d="M92 290h116l14 40H78z" fill="url(#gMetal)"/>'
   .'<rect x="78" y="326" width="144" height="12" rx="3" fill="#5a420f"/><path d="M112 250h76l-8 40h-60z" fill="url(#gMetal)"/>'
   .'<rect x="104" y="244" width="92" height="10" rx="4" fill="url(#gMetalV)"/>'
   .'<text x="150" y="312" text-anchor="middle" font-family="Cinzel,serif" font-size="8.6" font-weight="700" letter-spacing="1.4" fill="#2a1d03">WORLD CHAMPIONS</text>'
   .'<circle cx="150" cy="132" r="118" fill="url(#ball)"/><g fill="none" stroke="#5c4210" stroke-width="2.4" opacity=".75">'
   .'<path d="M150 92l38 27-14 44h-48l-14-44z" fill="url(#panel)" fill-opacity=".85"/><path d="M150 92V30M188 119l52-22M174 163l34 50M126 163l-34 50M112 119L60 97"/>'
   .'<path d="M150 30l-46 8-44 59M150 30l46 8 44 59M60 97l-24 70 32 58M240 97l24 70-32 58M92 213l58 36 58-36"/><path d="M36 167l32-2M264 167l-32-2M150 249v-10"/></g>'
   .'<circle cx="150" cy="132" r="118" fill="url(#ballSpec)"/><circle cx="150" cy="132" r="117" fill="none" stroke="#fff3c4" stroke-opacity=".35" stroke-width="1.5"/></svg>';
}

function svg_device($kind='gold', $class='', $label=null){
  if($kind === 'trophy') return svg_trophy($class ?: 'troph');
  if($kind === 'dual') return '<svg class="'.h($class).'" viewBox="0 0 200 340" aria-hidden="true">'
    .'<rect x="20" y="10" width="44" height="40" rx="14" fill="url(#gMetal)"/><rect x="136" y="10" width="44" height="40" rx="14" fill="url(#gMetal)"/>'
    .'<rect x="6" y="36" width="188" height="296" rx="40" fill="url(#sMetal)"/><rect x="6" y="36" width="188" height="296" rx="40" fill="none" stroke="#c9c9d4" stroke-opacity=".3"/>'
    .'<rect x="30" y="72" width="34" height="120" rx="17" fill="#09090b"/><rect x="33" y="94" width="28" height="95" rx="14" fill="url(#oil)"/>'
    .'<rect x="136" y="72" width="34" height="120" rx="17" fill="#09090b"/><rect x="139" y="104" width="28" height="85" rx="14" fill="url(#oil)" opacity=".85"/>'
    .'<rect x="96" y="80" width="8" height="200" rx="4" fill="#0a0a0c" opacity=".6"/><circle cx="100" cy="230" r="20" fill="url(#gMetalV)"/><circle cx="100" cy="230" r="14" fill="#141416"/>'
    .'<path d="M100 222v8l5 3" stroke="#e6c35c" stroke-width="2.4" fill="none" stroke-linecap="round"/>'
    .'<text x="100" y="290" text-anchor="middle" font-family="Cinzel,serif" font-weight="700" font-size="17" letter-spacing="3" fill="#e6c35c">'.h($label ?? 'ACE · 4G').'</text>'
    .'<rect x="20" y="56" width="8" height="260" rx="4" fill="#fff" opacity=".18"/></svg>';
  $k = ['gold'=>['url(#kMetal)','url(#gMetal)','#1a1205','#2a1d03','ULTRA PREMIUM'], 'black'=>['url(#gMetal)','url(#kMetal)','#0a0703','url(#gMetalV)','GEN 6 · 2G'],
        'orange'=>['url(#kMetal)','url(#oMetal)','#1f0c00','#2a0f00','ORANGE · 2G']][$kind] ?? null;
  if(!$k) $k = ['url(#kMetal)','url(#gMetal)','#1a1205','#2a1d03','ULTRA PREMIUM'];
  [$cap, $body, $win, $ink, $def] = $k;
  $text = $kind === 'black' ? '#e8c460' : $ink;
  return '<svg class="'.h($class).'" viewBox="0 0 120 340" aria-hidden="true">'
    .'<rect x="36" y="0" width="48" height="46" rx="16" fill="'.$cap.'"/><rect x="12" y="32" width="96" height="300" rx="32" fill="'.$body.'"/>'
    .($kind === 'black' ? '<rect x="12" y="32" width="96" height="300" rx="32" fill="none" stroke="#e2b84e" stroke-opacity=".7" stroke-width="2"/>' : '<rect x="12" y="32" width="96" height="300" rx="32" fill="none" stroke="#fff5cf" stroke-opacity=".3"/>')
    .'<rect x="43" y="66" width="34" height="118" rx="17" fill="'.$win.'"/><rect x="46" y="88" width="28" height="93" rx="14" fill="url(#oil)"/>'
    .'<circle cx="56" cy="120" r="3" fill="#fff3c2" opacity=".7"/><circle cx="64" cy="146" r="2" fill="#fff3c2" opacity=".6"/>'
    .'<rect x="46" y="70" width="10" height="110" rx="5" fill="url(#glass)"/>'
    .'<use href="#spade" x="44" y="206" width="32" height="32" fill="'.$ink.'"/>'
    .'<text x="60" y="262" text-anchor="middle" font-family="Cinzel,serif" font-weight="700" font-size="17" letter-spacing="2" fill="'.$text.'">ACE</text>'
    .'<text x="60" y="277" text-anchor="middle" font-family="Manrope,sans-serif" font-weight="800" font-size="6.5" letter-spacing="2" fill="'.$text.'">'.h($label ?? $def).'</text>'
    .'<rect x="22" y="48" width="7" height="268" rx="3.5" fill="#fff" opacity="'.($kind === 'black' ? '.14' : '.28').'"/>'
    .'<rect x="50" y="318" width="20" height="5" rx="2.5" fill="'.($kind === 'black' ? '#c9a03a' : $ink).'"/></svg>';
}

/* A solid 3D device: the front drawing plus stacked silhouette layers that give it real thickness when it turns.
   $kind gold|black|orange|dual|trophy; size and depth are set in CSS (.d3 --w). */
function device3d($kind='gold', $class='', $layers=14){
  if($kind === 'trophy') return '<div class="d3 d3-trophy '.h($class).'"><div class="d3-rot">'.svg_trophy('troph').'</div><span class="d3-shadow"></span></div>';
  $dual = $kind === 'dual';
  $vb = $dual ? '0 0 200 340' : '0 0 120 340';
  $shape = $dual
    ? '<rect x="20" y="10" width="44" height="40" rx="14"/><rect x="136" y="10" width="44" height="40" rx="14"/><rect x="6" y="36" width="188" height="296" rx="40"/>'
    : '<rect x="36" y="0" width="48" height="46" rx="16"/><rect x="12" y="32" width="96" height="300" rx="32"/>';
  $edge = ['gold'=>['#5c430f','#b8913e'], 'black'=>['#09090b','#2a2a30'], 'orange'=>['#5a2205','#c2581b'], 'dual'=>['#55555e','#a9a9b6']][$kind] ?? ['#5c430f','#b8913e'];
  $out = '<div class="d3 '.($dual ? 'd3-dual ' : '').h($class).'"><div class="d3-rot">';
  for($i = 0; $i < $layers; $i++){
    $t = $layers > 1 ? $i / ($layers - 1) : 0; $mid = 1 - abs($t - .5) * 2;          // lighter in the middle of the edge = rounded look
    $c = mix_hex($edge[0], $edge[1], .25 + .75 * $mid);
    $out .= '<svg class="d3-l" viewBox="'.$vb.'" style="--z:'.round($t - .5, 3).'" fill="'.$c.'" aria-hidden="true">'.$shape.'</svg>';
  }
  $out .= '<div class="d3-back">'.svg_device($kind).'</div>'.'<div class="d3-front">'.svg_device($kind).'<span class="d3-sheen"></span></div>';
  return $out.'</div><span class="d3-shadow"></span></div>';
}
function mix_hex($a, $b, $t){
  $a = sscanf($a, '#%02x%02x%02x'); $b = sscanf($b, '#%02x%02x%02x');
  return sprintf('#%02x%02x%02x', ...array_map(fn($x, $y)=>(int)round($x + ($y - $x) * $t), $a, $b));
}

function svg_box($fast=false){
  return '<svg viewBox="0 0 220 170" aria-hidden="true"><ellipse cx="110" cy="152" rx="86" ry="12" fill="#000" opacity=".6"/>'
    .'<path d="M110 14l88 42-88 42-88-42z" fill="#26262b"/><path d="M22 56l88 42v62l-88-42z" fill="#141417"/><path d="M110 98l88-42v62l-88 42z" fill="#0c0c0e"/>'
    .'<path d="M110 14l88 42-88 42-88-42z M22 56l88 42v62 M198 56v62l-88 42-88-42V56" fill="none" stroke="#d4af37" stroke-opacity=".55" stroke-width="1.2"/>'
    .'<path d="M62 33l88 42v12L62 45z" fill="url(#gMetal)" opacity=".9"/><path d="M150 75v66l-12 6V81z" fill="url(#gMetalV)" opacity=".75"/>'
    .($fast ? '<g stroke="#e6c35c" stroke-width="3" stroke-linecap="round" opacity=".8"><path d="M0 92h12M2 104h14M8 116h10"/></g>' : '').'</svg>';
}

/* small line icons */
function icon($name){
  $p = [
    'gem'=>'<path d="M6 3h12l3 6-9 12L3 9z"/><path d="M3 9h18M9 3l3 18 3-18"/>',
    'chip'=>'<rect x="6" y="6" width="12" height="12" rx="2"/><path d="M9 2v4M15 2v4M9 18v4M15 18v4M2 9h4M2 15h4M18 9h4M18 15h4"/>',
    'nfc'=>'<path d="M7 8a6 6 0 0 1 0 8M11 5a10 10 0 0 1 0 14M15 2a14 14 0 0 1 0 20"/><circle cx="3.5" cy="12" r="1.2"/>',
    'box'=>'<path d="M3 7l9-4 9 4v10l-9 4-9-4z"/><path d="M3 7l9 4 9-4M12 11v10"/>',
    'shield'=>'<path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6l8-3z"/><path d="M8.5 12l2.5 2.5 4.5-5"/>',
    'ban'=>'<circle cx="12" cy="12" r="9"/><path d="M5.6 5.6l12.8 12.8"/>',
    'qr'=>'<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/>',
    'usb'=>'<rect x="7" y="2" width="10" height="20" rx="3"/><path d="M12 6v4M10.5 17h3"/>',
    'card'=>'<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20M6 15h4"/>',
    'cart'=>'<path d="M6 7h12l-1 13H7L6 7z"/><path d="M9 7a3 3 0 0 1 6 0"/>',
    'arrow'=>'<path d="M5 12h14M13 6l6 6-6 6"/>',
    'lock'=>'<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
    'copy'=>'<rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 0 1 2-2h8"/>',
    'menu'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
    'x'=>'<path d="M6 6l12 12M18 6L6 18"/>',
    'mail'=>'<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
    'truck'=>'<path d="M3 6h11v10H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>',
    'check'=>'<path d="M5 12l5 5 9-11"/>',
  ][$name] ?? '';
  return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.$p.'</svg>';
}
