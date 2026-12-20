<?php
/* Import duty and tax: the estimate shown at checkout, saved with each order and explained on the
   "Shipping to …" page for each destination. The rules live in the store (Admin → Shipping → Customs),
   starting from inc/customs-data.php. Every figure is an estimate in US dollars, not a customs assessment. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

function customs_cfg($store){
  $c = $store['customs'] ?? [];
  $c += ['checked'=>'', 'us_prepay'=>[], 'rules'=>[]];
  $c['us_prepay'] += ['on'=>false, 'limit_usd'=>2500, 'fee_usd'=>0];
  return $c;
}
function customs_rule($store, $cc){ $r = customs_cfg($store)['rules'][$cc] ?? null; return is_array($r) ? $r : null; }

/* the countries that have a customs page, in the order the admin keeps them */
function customs_countries($store, $countries){
  $out = [];
  foreach(customs_cfg($store)['rules'] as $cc=>$r) if(isset($countries[$cc])) $out[$cc] = $countries[$cc];
  return $out;
}
function customs_slug($name){ return slugify($name); }
function customs_by_slug($store, $countries, $slug){
  foreach(customs_countries($store, $countries) as $cc=>$name) if(customs_slug($name) === $slug) return $cc;
  return null;
}

/* "2.7%" / "8.1%" / "12.5%" */
function pct($n){ return rtrim(rtrim(number_format((float)$n, 2, '.', ''), '0'), '.').'%'; }

/* delivery time to a country: its own estimate if it has one, else the delivery option's */
function ship_days($store, $cc, $method){
  $sm = ship_methods($store);
  $r = $cc !== '' ? customs_rule($store, $cc) : null;
  return trim((string)($r['days'][$method] ?? '')) ?: $sm[$method]['days'];
}

/* The import charges on an order of $goods (USD, after bulk prices) with $ship shipping, by $method.
   known    false when there's no rule for the country (or it isn't estimated): show the country's page instead
   none     true when nothing is due at the border (Hong Kong, under a threshold, within Japan)
   lines    [label, usd] collected from the buyer by the carrier or customs on delivery, not paid to us
   prepaid  [label, usd] we pay before dispatch and add to the order (US parcels by Standard up to the limit)
   note     one plain sentence that goes with the figures */
function customs_estimate($store, $cc, $goods, $ship, $method='standard'){
  $out = ['known'=>false, 'none'=>false, 'lines'=>[], 'prepaid'=>[], 'collect_usd'=>0.0, 'prepaid_usd'=>0.0, 'note'=>''];
  if($cc === 'JP'){ $out['known'] = $out['none'] = true; $out['note'] = 'Delivery within Japan: no import duty or tax.'; return $out; }
  $r = customs_rule($store, $cc);
  if(!$r || (isset($r['estimate']) && !$r['estimate'])) return $out;
  $goods = max(0, (float)$goods); $ship = max(0, (float)$ship);
  $out['known'] = true;
  $out['note'] = trim((string)($r['note'] ?? ''));
  if(!empty($r['below_usd']) && $goods <= (float)$r['below_usd']){
    $out['none'] = true; $out['note'] = trim((string)($r['below_note'] ?? '')) ?: 'Below this value no duty or tax is collected at the border.';
    return $out;
  }
  if(!empty($r['flat'])){
    $v = $goods + $ship;
    if(!empty($r['flat_limit']) && $v > (float)$r['flat_limit']){
      $out['known'] = false; $out['note'] = 'Above US$'.number_format((float)$r['flat_limit']).' the order clears through a customs broker, so we can’t estimate it here.';
      return $out;
    }
    $out['lines'][] = [($r['flat_label'] ?? 'Duty and tax').' ('.pct($r['flat']).')', round($v * (float)$r['flat'] / 100, 2)];
  } else {
    $duty = round(($goods + (!empty($r['duty_ship']) ? $ship : 0)) * (float)($r['duty'] ?? 0) / 100, 2);
    if((float)($r['duty'] ?? 0) > 0) $out['lines'][] = ['Import duty ('.pct($r['duty']).')', $duty];
    if((float)($r['tax_rate'] ?? 0) > 0){
      $base = ($goods + (!empty($r['tax_ship']) ? $ship : 0)) * (1 + (float)($r['uplift'] ?? 0) / 100) + $duty;
      $out['lines'][] = [(trim((string)($r['tax'] ?? '')) ?: 'Import tax').' ('.pct($r['tax_rate']).')', round($base * (float)$r['tax_rate'] / 100, 2)];
    }
    if(!$out['lines']){ $out['none'] = true; if($out['note'] === '') $out['note'] = 'No import duty or tax on trading cards.'; }
  }
  /* US: Standard (Japan Post EMS) parcels up to the limit have their duty prepaid by us and added to the order */
  $pp = customs_cfg($store)['us_prepay'];
  if($cc === 'US' && !empty($pp['on']) && $method === 'standard' && $goods <= (float)$pp['limit_usd'] && $out['lines']){
    $out['prepaid'] = array_map(fn($l)=>['US '.lcfirst($l[0]).', prepaid', $l[1]], $out['lines']);
    if((float)$pp['fee_usd'] > 0) $out['prepaid'][] = ['US clearance fee, prepaid', round((float)$pp['fee_usd'], 2)];
    $out['lines'] = [];
    $out['note'] = 'We pay the US duty before dispatch, so nothing is collected on delivery.';
  } elseif($cc === 'US' && !empty($pp['on']) && $out['lines']){
    $out['note'] = $method === 'standard'
      ? 'Above US$'.number_format((float)$pp['limit_usd']).' of goods the parcel clears by formal entry, and the importer pays the duty.'
      : 'The carrier collects the duty and its own fee on delivery. Choose '.ship_methods($store)['standard']['label'].' and, up to US$'.number_format((float)$pp['limit_usd']).' of goods, we prepay it for you.';
  }
  $out['collect_usd'] = round(array_sum(array_column($out['lines'], 1)), 2);
  $out['prepaid_usd'] = round(array_sum(array_column($out['prepaid'], 1)), 2);
  return $out;
}

/* legal ways to pay less at import in a country, as [title, text] pairs: the lower duty a trade agreement with
   Japan gives goods made in Japan, and the import VAT or GST a registered business can reclaim. Shown at checkout,
   on the country's page and on Shipping & customs */
function customs_tips($r){
  $out = [];
  if(!$r) return $out;
  $pref = trim((string)($r['pref'] ?? ''));
  if($pref !== '' && (float)($r['duty'] ?? 0) > 0)
    $out[] = ['Made in Japan, lower duty.', rtrim($pref, '.').'. Your carrier or customs broker makes the claim when the parcel clears, and it needs proof that the goods were made in Japan: ask us before dispatch and we add an origin statement to the invoice for the items that qualify.'];
  $tax = trim(preg_replace('/^Import\s+/i', '', (string)($r['tax'] ?? '')));
  if((float)($r['tax_rate'] ?? 0) > 0 && preg_match('/\b(VAT|GST|HST)\b/i', $tax))
    $out[] = ['Registered for '.$tax.'?', 'A business can usually reclaim the import '.$tax.' on its '.$tax.' return, as for any business purchase, so it isn’t a final cost. Keep the import document from the carrier or customs as proof.'];
  return $out;
}

/* one plain sentence about import charges in a country, for its page, its questions and the checkout */
function customs_summary($store, $cc, $country){
  $r = customs_rule($store, $cc);
  if(!$r) return 'Import duty, taxes and clearance fees are set by '.$country.' and are paid by the buyer, usually to the carrier on delivery.';
  if(isset($r['estimate']) && !$r['estimate']) return 'Import charges in '.$country.' depend on how you import, so they aren’t estimated at checkout. They are the buyer’s, and not in our prices.';
  if(!empty($r['flat'])) return 'Courier parcels to '.$country.' up to US$'.number_format((float)($r['flat_limit'] ?? 0)).' usually clear at a flat '.pct($r['flat']).' for duty and tax, paid by the buyer.';
  $bits = [];
  if((float)($r['tax_rate'] ?? 0) > 0) $bits[] = ($r['tax'] ?: 'Import tax').' of '.pct($r['tax_rate']);
  if((float)($r['duty'] ?? 0) > 0) $bits[] = 'duty of '.pct($r['duty']);
  if(!$bits) return $country.' charges no import duty or tax on trading cards.';
  $s = ucfirst(implode(' and ', $bits)).' '.(count($bits) > 1 ? 'are' : 'is').' charged at import in '.$country;
  $pp = customs_cfg($store)['us_prepay'];
  if($cc === 'US' && !empty($pp['on'])) return $s.'. By '.ship_methods($store)['standard']['label'].', on parcels with goods up to US$'.number_format((float)$pp['limit_usd']).', we prepay it and add it to your order; otherwise the carrier collects it on delivery.';
  return $s.', paid by the buyer when the parcel arrives. It isn’t in our prices, and checkout shows an estimate.';
}

/* a few words on a country's import charges, for cards and tables: "Import VAT 19% + duty 2.7%" */
function customs_brief($r){
  if(!$r) return 'Paid by the buyer on delivery';
  if(isset($r['estimate']) && !$r['estimate']) return 'Depends on how you import';
  if(!empty($r['flat'])) return pct($r['flat']).' flat, duty and tax';
  $bits = [];
  if((float)($r['tax_rate'] ?? 0) > 0) $bits[] = (trim((string)($r['tax'] ?? '')) ?: 'Tax').' '.pct($r['tax_rate']);
  if((float)($r['duty'] ?? 0) > 0) $bits[] = 'duty '.pct($r['duty']);
  if(!$bits) return 'None on trading cards';
  return implode(' + ', $bits).(!empty($r['below_usd']) ? ' over US$'.number_format((float)$r['below_usd']) : '');
}
