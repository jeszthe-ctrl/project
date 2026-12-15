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

/* links written as the full site address (https://wholemelts.online/flavors) point at this copy of the site,
   so they keep working on a test domain and when clean addresses are off */
function local_href($href){
  global $CONFIG;
  $href = trim((string)$href);
  foreach(array_unique([rtrim($CONFIG['domain'], '/'), 'https://wholemelts.online', 'http://wholemelts.online', 'https://www.wholemelts.online']) as $d){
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
    $ext = preg_match('#^https?://#i', $href) && !preg_match('#^https?://[^/]*wholemelts#i', $href);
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
    <linearGradient id="eMetal" x1="0" x2="1"><stop offset="0" stop-color="#03301b"/><stop offset=".12" stop-color="#0d7444"/><stop offset=".28" stop-color="#8ff3c0"/><stop offset=".42" stop-color="#27b670"/><stop offset=".7" stop-color="#0b5d36"/><stop offset=".88" stop-color="#3fd68f"/><stop offset="1" stop-color="#03281a"/></linearGradient>
    <linearGradient id="eMetalV" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#d4fde8"/><stop offset=".38" stop-color="#3fd68f"/><stop offset="1" stop-color="#0a5a34"/></linearGradient>
    <linearGradient id="kMetal" x1="0" x2="1"><stop offset="0" stop-color="#030605"/><stop offset=".2" stop-color="#1d2723"/><stop offset=".35" stop-color="#44514b"/><stop offset=".5" stop-color="#141c18"/><stop offset="1" stop-color="#030504"/></linearGradient>
    <linearGradient id="holo" x1="0" x2="1" y1="0" y2="1"><stop offset="0" stop-color="#6ff3c8"/><stop offset=".22" stop-color="#7fb4ff"/><stop offset=".45" stop-color="#c79bff"/><stop offset=".62" stop-color="#ffa9d6"/><stop offset=".8" stop-color="#ffe39a"/><stop offset="1" stop-color="#5fe0b5"/></linearGradient>
    <linearGradient id="holoShade" x1="0" x2="1"><stop offset="0" stop-color="#000" stop-opacity=".45"/><stop offset=".3" stop-color="#fff" stop-opacity=".25"/><stop offset=".5" stop-color="#000" stop-opacity="0"/><stop offset="1" stop-color="#000" stop-opacity=".5"/></linearGradient>
    <linearGradient id="candy" x1="0" x2="1"><stop offset="0" stop-color="#4a1240"/><stop offset=".14" stop-color="#c73f92"/><stop offset=".3" stop-color="#ffc4e7"/><stop offset=".45" stop-color="#ee62b4"/><stop offset=".72" stop-color="#8d2e8a"/><stop offset=".88" stop-color="#c06cff"/><stop offset="1" stop-color="#2e0d38"/></linearGradient>
    <linearGradient id="oil" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#3a2203" stop-opacity=".2"/><stop offset=".18" stop-color="#ffd76a"/><stop offset=".6" stop-color="#e3970f"/><stop offset="1" stop-color="#7a4100"/></linearGradient>
    <linearGradient id="oil2" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="#3a1203" stop-opacity=".2"/><stop offset=".18" stop-color="#ffb36a"/><stop offset=".6" stop-color="#d9620f"/><stop offset="1" stop-color="#6e2600"/></linearGradient>
    <linearGradient id="glass" x1="0" x2="1"><stop offset="0" stop-color="#fff" stop-opacity="0"/><stop offset=".3" stop-color="#fff" stop-opacity=".55"/><stop offset=".45" stop-color="#fff" stop-opacity="0"/></linearGradient>
    <linearGradient id="jarGlass" x1="0" x2="1"><stop offset="0" stop-color="#0a1f16"/><stop offset=".18" stop-color="#1d3a2d"/><stop offset=".3" stop-color="#5f8a76"/><stop offset=".42" stop-color="#16302a"/><stop offset=".85" stop-color="#0f261c"/><stop offset="1" stop-color="#06120c"/></linearGradient>
    <radialGradient id="badder" cx=".4" cy=".3" r=".9"><stop offset="0" stop-color="#fff1b8"/><stop offset=".35" stop-color="#f6cf5f"/><stop offset=".75" stop-color="#d79a1c"/><stop offset="1" stop-color="#8a5a06"/></radialGradient>
    <radialGradient id="ball" cx=".36" cy=".3" r=".8"><stop offset="0" stop-color="#e6fff2"/><stop offset=".18" stop-color="#8ff3c0"/><stop offset=".5" stop-color="#22a866"/><stop offset=".82" stop-color="#0a5232"/><stop offset="1" stop-color="#03200f"/></radialGradient>
    <radialGradient id="ballSpec" cx=".33" cy=".25" r=".3"><stop offset="0" stop-color="#fff" stop-opacity=".9"/><stop offset="1" stop-color="#fff" stop-opacity="0"/></radialGradient>
    <symbol id="drop" viewBox="0 0 24 24"><path d="M12 1.6C9.4 5.6 4.6 9.7 4.6 14.6a7.4 7.4 0 0 0 14.8 0C19.4 9.7 14.6 5.6 12 1.6z"/></symbol>
  </defs>
</svg>
<?php }

/* each drawing: [viewBox, silhouette (for the 3D edge), edge colours dark→light] */
function device_shape($kind){
  $single = ['0 0 120 340', '<rect x="36" y="0" width="48" height="46" rx="16"/><rect x="12" y="32" width="96" height="300" rx="32"/>'];
  switch($kind){
    case 'dual': return ['0 0 200 340', '<rect x="72" y="0" width="56" height="48" rx="18"/><rect x="6" y="34" width="188" height="298" rx="42"/>', ['#032a18', '#1f9a5e']];
    case 'jar':  return ['0 0 200 214', '<rect x="22" y="6" width="156" height="50" rx="12"/><rect x="12" y="44" width="176" height="164" rx="30"/>', ['#0a231a', '#3c7a5e']];
    case 'phase':return array_merge($single, [['#3a3170', '#a99fe6']]);
    case 'candy':return array_merge($single, [['#4d1243', '#cf5ea9']]);
    default:     return array_merge($single, [['#040706', '#26332d']]);   // v7
  }
}

function svg_device($kind='dual', $class='', $label=null){
  [$vb] = device_shape($kind);
  $o = '<svg class="'.h($class).'" viewBox="'.$vb.'" aria-hidden="true">';
  if($kind === 'dual') return $o
    .'<rect x="72" y="0" width="56" height="48" rx="18" fill="url(#kMetal)"/><rect x="88" y="8" width="24" height="6" rx="3" fill="#000" opacity=".7"/>'
    .'<rect x="6" y="34" width="188" height="298" rx="42" fill="url(#eMetal)"/><rect x="6" y="34" width="188" height="298" rx="42" fill="none" stroke="#d4fde8" stroke-opacity=".35"/>'
    .'<rect x="28" y="70" width="44" height="132" rx="22" fill="#04140c"/><rect x="32" y="96" width="36" height="102" rx="18" fill="url(#oil)"/><rect x="34" y="76" width="10" height="120" rx="5" fill="url(#glass)"/>'
    .'<rect x="128" y="70" width="44" height="132" rx="22" fill="#04140c"/><rect x="132" y="108" width="36" height="90" rx="18" fill="url(#oil2)"/><rect x="134" y="76" width="10" height="120" rx="5" fill="url(#glass)"/>'
    .'<circle cx="44" cy="140" r="3.4" fill="#fff6cf" opacity=".75"/><circle cx="152" cy="160" r="2.6" fill="#ffe2c4" opacity=".7"/>'
    .'<text x="50" y="222" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-weight="700" font-size="13" fill="#032514">A</text><text x="150" y="222" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-weight="700" font-size="13" fill="#032514">B</text>'
    .'<rect x="84" y="86" width="32" height="96" rx="16" fill="#03180d"/><rect x="88" y="90" width="24" height="88" rx="12" fill="#06261a"/><rect x="89" y="118" width="22" height="30" rx="11" fill="url(#eMetalV)"/><rect x="92" y="129" width="16" height="2.4" rx="1.2" fill="#03301b" opacity=".7"/>'
    .'<use href="#drop" x="86" y="228" width="28" height="28" fill="#032514"/>'
    .'<text x="100" y="282" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-weight="800" font-size="20" letter-spacing="3" fill="#032514">WM</text>'
    .'<text x="100" y="298" text-anchor="middle" font-family="Inter,sans-serif" font-weight="800" font-size="7.4" letter-spacing="2.4" fill="#032514">'.h($label ?? 'DUAL CHAMBER · 2G').'</text>'
    .'<rect x="20" y="56" width="8" height="260" rx="4" fill="#fff" opacity=".22"/></svg>';
  if($kind === 'jar') return $o
    .'<rect x="12" y="44" width="176" height="164" rx="30" fill="url(#jarGlass)"/>'
    .'<rect x="24" y="96" width="152" height="100" rx="22" fill="url(#badder)"/><path d="M24 112c20-10 38 6 58-2s34-12 52-2 28 6 42-2v-6H24z" fill="#fff4c9" opacity=".55"/>'
    .'<circle cx="60" cy="150" r="5" fill="#fff8dc" opacity=".55"/><circle cx="132" cy="168" r="3.5" fill="#fff8dc" opacity=".5"/><circle cx="100" cy="132" r="2.6" fill="#fff8dc" opacity=".6"/>'
    .'<rect x="12" y="44" width="176" height="164" rx="30" fill="none" stroke="#bfeed6" stroke-opacity=".35" stroke-width="1.5"/>'
    .'<rect x="22" y="6" width="156" height="50" rx="12" fill="url(#eMetal)"/>'
    .'<g stroke="#032514" stroke-opacity=".35" stroke-width="2">'.implode('', array_map(fn($x)=>'<path d="M'.$x.' 12v38"/>', range(34, 170, 12))).'</g>'
    .'<rect x="22" y="48" width="156" height="8" rx="3" fill="#032514" opacity=".45"/>'
    .'<rect x="34" y="116" width="132" height="62" rx="10" fill="#04140c" fill-opacity=".92" stroke="#3fd68f" stroke-opacity=".6"/>'
    .'<use href="#drop" x="62" y="126" width="22" height="22" fill="#3fd68f"/>'
    .'<text x="114" y="145" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-weight="800" font-size="18" letter-spacing="2" fill="#e9fff4">WM</text>'
    .'<text x="100" y="166" text-anchor="middle" font-family="Inter,sans-serif" font-weight="800" font-size="6.6" letter-spacing="1" fill="#8ff3c0">'.h($label ?? 'WINTER EDITION · 28G').'</text>'
    .'<rect x="24" y="58" width="12" height="136" rx="6" fill="#fff" opacity=".18"/></svg>';
  $cfg = ['v7'=>['url(#eMetal)', 'url(#kMetal)', '#3fd68f', '#e9fff4', 'V7 · 2G'], 'phase'=>['url(#kMetal)', 'url(#holo)', '#1b1340', '#1b1340', 'PHASE 5 · 2G'],
          'candy'=>['url(#kMetal)', 'url(#candy)', '#2b0828', '#2b0828', 'CANDY SHOP']][$kind] ?? ['url(#eMetal)', 'url(#kMetal)', '#3fd68f', '#e9fff4', 'V7 · 2G'];
  [$cap, $body, $mark, $ink, $def] = $cfg;
  return $o
    .'<rect x="36" y="0" width="48" height="46" rx="16" fill="'.$cap.'"/><rect x="12" y="32" width="96" height="300" rx="32" fill="'.$body.'"/>'
    .($kind === 'phase' ? '<rect x="12" y="32" width="96" height="300" rx="32" fill="url(#holoShade)"/>' : '')
    .($kind === 'candy' ? '<g opacity=".16" fill="#fff"><path d="M12 200l96-40v14l-96 40zM12 236l96-40v14l-96 40zM12 272l96-40v14l-96 40z"/></g>' : '')
    .'<rect x="12" y="32" width="96" height="300" rx="32" fill="none" stroke="'.($kind === 'v7' ? '#3fd68f' : '#fff').'" stroke-opacity="'.($kind === 'v7' ? '.55' : '.3').'" stroke-width="1.6"/>'
    .'<rect x="40" y="64" width="40" height="122" rx="20" fill="#05120c"/><rect x="44" y="88" width="32" height="94" rx="16" fill="url(#oil)"/>'
    .'<circle cx="56" cy="122" r="3" fill="#fff3c2" opacity=".7"/><circle cx="66" cy="150" r="2" fill="#fff3c2" opacity=".6"/>'
    .'<rect x="46" y="68" width="10" height="114" rx="5" fill="url(#glass)"/>'
    .'<use href="#drop" x="46" y="200" width="28" height="28" fill="'.$mark.'"/>'
    .'<text x="60" y="258" text-anchor="middle" font-family="Sora,Inter,sans-serif" font-weight="800" font-size="19" letter-spacing="2" fill="'.$ink.'">WM</text>'
    .'<text x="60" y="273" text-anchor="middle" font-family="Inter,sans-serif" font-weight="800" font-size="6.6" letter-spacing="1.8" fill="'.$ink.'">'.h($label ?? $def).'</text>'
    .'<rect x="22" y="48" width="7" height="268" rx="3.5" fill="#fff" opacity="'.($kind === 'v7' ? '.13' : '.3').'"/>'
    .'<rect x="50" y="318" width="20" height="5" rx="2.5" fill="'.$mark.'"/></svg>';
}

/* A solid 3D object: the front drawing plus stacked silhouette layers that give it real thickness when it turns.
   $kind dual|v7|phase|candy|jar; size and depth are set in CSS (.d3 --w). */
function device3d($kind='dual', $class='', $layers=14){
  if(!in_array($kind, ['dual','v7','phase','candy','jar'], true)) $kind = 'v7';
  [$vb, $shape, $edge] = device_shape($kind);
  $out = '<div class="d3 d3-'.$kind.' '.h($class).'"><div class="d3-rot">';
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

/* flavor colours from the strain name, for the little oil vials on flavor cards */
function flavor_color($name){
  $n = strtolower($name);
  $map = ['blue raz'=>'#3fa9ff', 'zkittlez'=>'#ff7ad1', 'blueberry'=>'#6c7dff', 'blue dream'=>'#6c7dff', 'lemon'=>'#ffe14d', 'cherry'=>'#ff4d6d', 'strawberry'=>'#ff5e7a', 'watermelon'=>'#ff6f91',
    'grape'=>'#9b5cff', 'purple'=>'#9b5cff', 'mango'=>'#ffa62b', 'peach'=>'#ffa36c', 'pineapple'=>'#ffd23f', 'white gummy'=>'#ffe9a8', 'tropical'=>'#ffb02e',
    'rainbow'=>'#ff7ad1', 'runtz'=>'#ff8fc8', 'cotton candy'=>'#ffa8df', 'apple'=>'#9be15d', 'mint'=>'#5ff2c2', 'diesel'=>'#c9b458',
    'og'=>'#b7a25a', 'kush'=>'#8fbf5a', 'gelato'=>'#d39bff', 'haze'=>'#f7e463', 'chocolate'=>'#a86b3c', 'bacio'=>'#a86b3c'];
  foreach($map as $k=>$c) if(strpos($n, $k) !== false) return $c;
  return '#f0b43c';
}
/* "Blueberry Muffin (Indica) × Lemon Cherry Gelato (Hybrid)" → [[Blueberry Muffin, Indica], [Lemon Cherry Gelato, Hybrid]] */
function flavor_parts($name){
  $out = [];
  foreach(preg_split('/\s+[×x]\s+/u', (string)$name) as $part){
    $part = trim($part, " :");
    $strain = preg_match('/\(([^)]+)\)\s*$/', $part, $m) ? $m[1] : '';
    $out[] = [trim(preg_replace('/\s*\([^)]+\)\s*$/', '', $part)), $strain];
  }
  return $out;
}
function flavor_vials($name){
  $parts = flavor_parts($name); $n = count($parts); $w = $n > 1 ? 92 : 50;
  $o = '<svg class="vials" viewBox="0 0 '.$w.' 96" aria-hidden="true">';
  foreach($parts as $i=>[$label]){
    $x = 6 + $i * 44; $c = flavor_color($label); $id = 'v'.substr(md5($name.$i), 0, 8);
    $o .= '<defs><linearGradient id="'.$id.'" x1="0" x2="0" y1="0" y2="1"><stop offset="0" stop-color="'.$c.'" stop-opacity=".55"/><stop offset=".25" stop-color="'.$c.'"/><stop offset="1" stop-color="'.mix_hex($c, '#000000', .55).'"/></linearGradient></defs>'
      .'<rect x="'.($x + 9).'" y="2" width="20" height="14" rx="5" fill="url(#eMetal)"/>'
      .'<rect x="'.$x.'" y="12" width="38" height="80" rx="19" fill="#05120c" stroke="#bfeed6" stroke-opacity=".3"/>'
      .'<rect x="'.($x + 4).'" y="'.(30 + $i * 8).'" width="30" height="'.(58 - $i * 8).'" rx="15" fill="url(#'.$id.')"/>'
      .'<rect x="'.($x + 6).'" y="18" width="7" height="66" rx="3.5" fill="#fff" opacity=".28"/>';
  }
  return $o.'</svg>';
}

function svg_box($fast=false){
  return '<svg viewBox="0 0 220 170" aria-hidden="true"><ellipse cx="110" cy="152" rx="86" ry="12" fill="#000" opacity=".6"/>'
    .'<path d="M110 14l88 42-88 42-88-42z" fill="#16302a"/><path d="M22 56l88 42v62l-88-42z" fill="#0b1d16"/><path d="M110 98l88-42v62l-88 42z" fill="#06120d"/>'
    .'<path d="M110 14l88 42-88 42-88-42z M22 56l88 42v62 M198 56v62l-88 42-88-42V56" fill="none" stroke="#3fd68f" stroke-opacity=".55" stroke-width="1.2"/>'
    .'<path d="M62 33l88 42v12L62 45z" fill="url(#eMetal)" opacity=".9"/><path d="M150 75v66l-12 6V81z" fill="url(#eMetalV)" opacity=".75"/>'
    .($fast ? '<g stroke="#6ee7b7" stroke-width="3" stroke-linecap="round" opacity=".8"><path d="M0 92h12M2 104h14M8 116h10"/></g>' : '').'</svg>';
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
