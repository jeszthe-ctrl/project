<?php
/* Starting data for a fresh install. On first load it is copied to data/store.php,
   and from then on everything is edited in admin.php — not here.
   Category, series, set, collection and guide text lives in content.php. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

$d = [
  'settings' => [
    'brand'         => 'Kiratora',
    'kanji'         => 'キラトラ',
    'tagline'       => 'Sealed Pokémon & One Piece cards for collectors, from Japan',
    'legal_name'    => 'Ippo Co., Ltd. (株式会社一歩)',
    'address'       => '4-7-1 Hakusancho, Tajimi-shi, Gifu 507-0038, Japan',
    /* the company behind the shop, for the Legal notice (特定商取引法に基づく表記), the footer and the company details on policy pages */
    'legal_name_ja' => '株式会社一歩',
    'corp_number'   => '6200001022959',   /* 法人番号 on the National Tax Agency's register */
    'owner'         => 'Okubo Shingo',
    'owner_ja'      => '大久保 真吾',
    'address_ja'    => '〒507-0038 岐阜県多治見市白山町4丁目7番地の1',
    'ship_from'     => '4-chōme Sotokanda, Chiyoda-ku, Tokyo 101-0021, Japan',
    'ship_from_ja'  => '〒101-0021 東京都千代田区外神田4丁目',
    'legal_updated' => '2026-11-27',
    'email'         => 'support@kiratora.com',
    'phone'         => '',
    'order_email'   => 'support@kiratora.com',
    'domain'        => 'https://kiratora.com',
    'reply_hours'   => 12,
    'hold_hours'    => 48,
    'min_order_usd' => 100,
    'strip_text'    => 'Ships tracked from Japan in 48 hours · No proxy, no lottery · Bulk prices on every listing',
    'strip_link_text' => '',
    'strip_link_url'  => '',
    'hero_title'    => 'Japanese Pokémon cards, sent straight from Japan.',
    'hero_lede'     => 'Skip the proxy fees and the Pokémon Center lottery. Order booster boxes, singles, PSA slabs and One Piece cards from our stock in Japan, see the import duty before you pay, and follow your parcel all the way to your door.',
    'footer_blurb'  => 'Kiratora (キラトラ) is an independent card shop in Japan. In Japanese, kira is the sparkle of a holo card: we look for it in every box we stock and pack each one as if it were our own.',
    'shipping_reviewed' => true,         /* the TCGplayer-based starting rates below are the shop's rates (Admin → Shipping) */
    'pretty_urls'   => false,            /* clean addresses like /products/151-booster-box: switched on by themselves when the host supports them */
    'pretty_auto'   => false,            /* set once that automatic switch has happened, so turning them off in the admin sticks */
    'free_ship_usd' => 2000,             /* free Standard shipping from this goods total (USD); 0 = off */
    'content_version' => 1,              /* set by the shop: which built-in content updates are applied */
    'moved_to'      => '',               /* an old domain running this code can send every visitor here (301) */
    'google_verify' => '', 'bing_verify' => '',   /* Search Console / Bing verification codes (Admin → Settings) */
    /* SMTP for order emails (Admin → Settings → Email); blank host = the web host's mail() */
    'smtp_host' => '', 'smtp_port' => 465, 'smtp_secure' => 'ssl', 'smtp_user' => '', 'smtp_pass' => '',

    /* Bitcoin: orders paid with a "Bitcoin" payment method are paid to this address from the order page */
    'btc_address'       => 'bc1qhvgghjapwsugh4nnckh0skqar7jcg5xmu36jpl',
    'btc_quote_minutes' => 60,           /* how long a BTC amount is held before it is renewed at the current price */
    'btc_confirmations' => 1,            /* blockchain confirmations before an order is marked Paid */

    /* live chat: paste this shop's own Tawk.to widget code in Admin → Settings → Live chat (Tawk.to: Administration →
       Channels → Chat Widget). Empty = no chat. It loads after the page has finished loading, so it never slows the shop down */
    'chat_code' => '<!--Start of Tawk.to Script-->
<script type="text/javascript">
var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
(function(){
var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
s1.async=true;
s1.src=\'https://embed.tawk.to/6b2cce3640f6364424ed7bbb/default\';
s1.charset=\'UTF-8\';
s1.setAttribute(\'crossorigin\',\'*\');
s0.parentNode.insertBefore(s1,s0);
})();
</script>
<!--End of Tawk.to Script-->',
  ],

  'currencies' => [
    'USD' => ['rate'=>1,    'sym'=>'$',   'dec'=>2],
    'EUR' => ['rate'=>0.87635, 'sym'=>'€', 'dec'=>2],
    'JPY' => ['rate'=>156,  'sym'=>'¥',   'dec'=>0],
    'GBP' => ['rate'=>0.79, 'sym'=>'£',   'dec'=>2],
    'CAD' => ['rate'=>1.37, 'sym'=>'CA$', 'dec'=>2],
    'AUD' => ['rate'=>1.52, 'sym'=>'A$',  'dec'=>2],
  ],


  /* status: in | new | low | preorder | soldout.  cond: Sealed | Graded | Near Mint | Lightly Played.
     ladder: [min_qty, unit_price_usd] ascending.  weight: kg per unit (used for shipping).
     img: the photo link shown until a photo is uploaded in Admin → Products.  The range is in catalog.php */
  'products' => [],

  /* countries: '*' = everywhere, or a list of country codes */
  /* type 'bitcoin' = paid on the site to btc_address above; any other method = you send the details */
  'payments' => [
    'bitcoin'  => ['label'=>'Bitcoin (BTC) — pay now', 'note'=>'Pay from any Bitcoin wallet as soon as you order. The exact amount and a QR code appear on the next page.', 'countries'=>'*', 'enabled'=>true, 'type'=>'bitcoin'],
    'crypto'   => ['label'=>'Other crypto (ETH, USDT)', 'note'=>'ETH or USDT (TRC-20 / ERC-20). We send the wallet address with your invoice. Network fees are the sender\'s.', 'countries'=>'*', 'enabled'=>true],
    'cashapp'  => ['label'=>'Cash App',         'note'=>'US customers only.', 'countries'=>['US'], 'enabled'=>true],
    'applepay' => ['label'=>'Apple Pay',        'note'=>'US customers only.', 'countries'=>['US'], 'enabled'=>true],
    'ukbank'   => ['label'=>'UK bank transfer', 'note'=>'UK customers only. Faster Payments to a UK account in our business name.', 'countries'=>['GB'], 'enabled'=>true],
    'other'    => ['label'=>'Other / discuss with us', 'note'=>'Tell us what works and we will arrange it.', 'countries'=>'*', 'enabled'=>true],
  ],

  'countries' => [   /* every country and territory we ship to, A–Z (Admin → Settings) */
    'AF'=>'Afghanistan','AX'=>'Åland Islands','AL'=>'Albania','DZ'=>'Algeria','AS'=>'American Samoa','AD'=>'Andorra','AO'=>'Angola','AI'=>'Anguilla','AG'=>'Antigua and Barbuda','AR'=>'Argentina','AM'=>'Armenia','AW'=>'Aruba','AU'=>'Australia','AT'=>'Austria','AZ'=>'Azerbaijan','BS'=>'Bahamas','BH'=>'Bahrain','BD'=>'Bangladesh','BB'=>'Barbados','BY'=>'Belarus','BE'=>'Belgium','BZ'=>'Belize','BJ'=>'Benin','BM'=>'Bermuda','BT'=>'Bhutan','BO'=>'Bolivia','BA'=>'Bosnia and Herzegovina','BW'=>'Botswana','BR'=>'Brazil','VG'=>'British Virgin Islands','BN'=>'Brunei','BG'=>'Bulgaria','BF'=>'Burkina Faso','BI'=>'Burundi','KH'=>'Cambodia','CM'=>'Cameroon','CA'=>'Canada','CV'=>'Cape Verde','BQ'=>'Caribbean Netherlands','KY'=>'Cayman Islands','CF'=>'Central African Republic','TD'=>'Chad','CL'=>'Chile','CN'=>'China','CX'=>'Christmas Island','CC'=>'Cocos (Keeling) Islands','CO'=>'Colombia','KM'=>'Comoros','CK'=>'Cook Islands','CR'=>'Costa Rica','CI'=>'Côte d’Ivoire','HR'=>'Croatia','CU'=>'Cuba','CW'=>'Curaçao','CY'=>'Cyprus','CZ'=>'Czechia','CD'=>'Democratic Republic of the Congo','DK'=>'Denmark','DJ'=>'Djibouti','DM'=>'Dominica','DO'=>'Dominican Republic','EC'=>'Ecuador','EG'=>'Egypt','SV'=>'El Salvador','GQ'=>'Equatorial Guinea','ER'=>'Eritrea','EE'=>'Estonia','SZ'=>'Eswatini','ET'=>'Ethiopia','FK'=>'Falkland Islands','FO'=>'Faroe Islands','FJ'=>'Fiji','FI'=>'Finland','FR'=>'France','GF'=>'French Guiana','PF'=>'French Polynesia','GA'=>'Gabon','GM'=>'Gambia','GE'=>'Georgia','DE'=>'Germany','GH'=>'Ghana','GI'=>'Gibraltar','GR'=>'Greece','GL'=>'Greenland','GD'=>'Grenada','GP'=>'Guadeloupe','GU'=>'Guam','GT'=>'Guatemala','GG'=>'Guernsey','GN'=>'Guinea','GW'=>'Guinea-Bissau','GY'=>'Guyana','HT'=>'Haiti','HN'=>'Honduras','HK'=>'Hong Kong','HU'=>'Hungary','IS'=>'Iceland','IN'=>'India','ID'=>'Indonesia','IR'=>'Iran','IQ'=>'Iraq','IE'=>'Ireland','IM'=>'Isle of Man','IL'=>'Israel','IT'=>'Italy','JM'=>'Jamaica','JP'=>'Japan','JE'=>'Jersey','JO'=>'Jordan','KZ'=>'Kazakhstan','KE'=>'Kenya','KI'=>'Kiribati','XK'=>'Kosovo','KW'=>'Kuwait','KG'=>'Kyrgyzstan','LA'=>'Laos','LV'=>'Latvia','LB'=>'Lebanon','LS'=>'Lesotho','LR'=>'Liberia','LY'=>'Libya','LI'=>'Liechtenstein','LT'=>'Lithuania','LU'=>'Luxembourg','MO'=>'Macao','MG'=>'Madagascar','MW'=>'Malawi','MY'=>'Malaysia','MV'=>'Maldives','ML'=>'Mali','MT'=>'Malta','MH'=>'Marshall Islands','MQ'=>'Martinique','MR'=>'Mauritania','MU'=>'Mauritius','YT'=>'Mayotte','MX'=>'Mexico','FM'=>'Micronesia','MD'=>'Moldova','MC'=>'Monaco','MN'=>'Mongolia','ME'=>'Montenegro','MS'=>'Montserrat','MA'=>'Morocco','MZ'=>'Mozambique','MM'=>'Myanmar','NA'=>'Namibia','NR'=>'Nauru','NP'=>'Nepal','NL'=>'Netherlands','NC'=>'New Caledonia','NZ'=>'New Zealand','NI'=>'Nicaragua','NE'=>'Niger','NG'=>'Nigeria','NU'=>'Niue','NF'=>'Norfolk Island','MK'=>'North Macedonia','MP'=>'Northern Mariana Islands','NO'=>'Norway','OM'=>'Oman','PK'=>'Pakistan','PW'=>'Palau','PS'=>'Palestine','PA'=>'Panama','PG'=>'Papua New Guinea','PY'=>'Paraguay','PE'=>'Peru','PH'=>'Philippines','PN'=>'Pitcairn Islands','PL'=>'Poland','PT'=>'Portugal','PR'=>'Puerto Rico','QA'=>'Qatar','CG'=>'Republic of the Congo','RE'=>'Réunion','RO'=>'Romania','RU'=>'Russia','RW'=>'Rwanda','BL'=>'Saint Barthélemy','SH'=>'Saint Helena','KN'=>'Saint Kitts and Nevis','LC'=>'Saint Lucia','MF'=>'Saint Martin','PM'=>'Saint Pierre and Miquelon','VC'=>'Saint Vincent and the Grenadines','WS'=>'Samoa','SM'=>'San Marino','ST'=>'São Tomé and Príncipe','SA'=>'Saudi Arabia','SN'=>'Senegal','RS'=>'Serbia','SC'=>'Seychelles','SL'=>'Sierra Leone','SG'=>'Singapore','SX'=>'Sint Maarten','SK'=>'Slovakia','SI'=>'Slovenia','SB'=>'Solomon Islands','SO'=>'Somalia','ZA'=>'South Africa','KR'=>'South Korea','SS'=>'South Sudan','ES'=>'Spain','LK'=>'Sri Lanka','SD'=>'Sudan','SR'=>'Suriname','SJ'=>'Svalbard and Jan Mayen','SE'=>'Sweden','CH'=>'Switzerland','SY'=>'Syria','TW'=>'Taiwan','TJ'=>'Tajikistan','TZ'=>'Tanzania','TH'=>'Thailand','TL'=>'Timor-Leste','TG'=>'Togo','TK'=>'Tokelau','TO'=>'Tonga','TT'=>'Trinidad and Tobago','TN'=>'Tunisia','TR'=>'Turkey','TM'=>'Turkmenistan','TC'=>'Turks and Caicos Islands','TV'=>'Tuvalu','UG'=>'Uganda','UA'=>'Ukraine','AE'=>'United Arab Emirates','GB'=>'United Kingdom','US'=>'United States','UY'=>'Uruguay','VI'=>'US Virgin Islands','UZ'=>'Uzbekistan','VU'=>'Vanuatu','VA'=>'Vatican City','VE'=>'Venezuela','VN'=>'Vietnam','WF'=>'Wallis and Futuna','EH'=>'Western Sahara','YE'=>'Yemen','ZM'=>'Zambia','ZW'=>'Zimbabwe'],

  /* shipping (USD) = zone per-order price + per-kg price × order weight, for each delivery option; totals round up
     to whole dollars. A single card to the US comes to $12 Standard — TCGplayer's $11.99 international flat rate,
     rounded up — and heavier orders add per kg. Check these against your carrier's real costs from Japan. */
  'shipping' => [
    /* days: the usual time after dispatch (each destination can have its own, in Admin → Shipping → Customs) */
    'methods'  => ['standard'=>['label'=>'Standard', 'days'=>'5–10 working days', 'carrier'=>'Japan Post EMS'],
                   'express' =>['label'=>'Express',  'days'=>'2–5 working days',  'carrier'=>'DHL or FedEx']],
    'round_up' => true,
    'zones' => [
      ['name'=>'United States',  'countries'=>['US'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'Canada',         'countries'=>['CA'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'United Kingdom', 'countries'=>['GB'], 'standard'=>['base'=>11, 'per_kg'=>8], 'express'=>['base'=>22, 'per_kg'=>16]],
      ['name'=>'Europe',         'countries'=>['DE','FR','ES','IT','NL','BE','SE','NO','DK','FI','IE','PL','PT','CH','AT','CZ','GR'],
                                 'standard'=>['base'=>12, 'per_kg'=>9], 'express'=>['base'=>24, 'per_kg'=>18]],
      ['name'=>'Asia-Pacific',   'countries'=>['SG','MY','TH','PH','ID','VN','KR','TW','HK','AU','NZ'],
                                 'standard'=>['base'=>8, 'per_kg'=>6], 'express'=>['base'=>16, 'per_kg'=>12]],
      ['name'=>'Japan',          'countries'=>['JP'], 'standard'=>['base'=>5, 'per_kg'=>2], 'express'=>['base'=>10, 'per_kg'=>4]],
    ],
    'rest' => ['standard'=>['base'=>15, 'per_kg'=>11], 'express'=>['base'=>30, 'per_kg'=>22]],
  ],


];

$d['reviews'] = [];   /* customer reviews, added in the admin (Reviews) */
$d['customs'] = require __DIR__.'/customs-data.php';   /* import duty and tax by destination (Admin → Shipping → Customs) */
$c = require __DIR__.'/content.php';
$d['settings']    = $c['settings'] + $d['settings'];
$d['categories']  = $c['categories'];
$d['faqs']        = $c['faqs'];
$d['series']      = $c['series'];
$d['sets']        = $c['sets'];
$d['collections'] = $c['collections'];
$d['guides']      = $c['guides'];
$d['pages']       = $c['pages'];
$d['products']    = require __DIR__.'/catalog.php';
return $d;
