<?php
/* Starting data for a fresh install. On first load it is copied to data/store.php,
   and from then on everything is edited in admin.php — not here.
   Page and journal text lives in content.php. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

$d = [
  'settings' => [
    /* business */
    'brand'         => 'Amino Asylum Online',        /* used in titles, emails and Google data */
    'name_main'     => 'Amino Asylum',               /* the logo text: bold part … */
    'name_sub'      => 'Online',                     /* … and lighter part */
    'mark'          => 'A',                          /* the letter in the red square */
    'logo'          => '',                           /* uploaded logo (admin → Settings); empty = assets/logo.png */
    'legal_name'    => 'Amino Asylum Online',
    'address'       => '',
    'email'         => 'sales@aminoasylum.online',
    'phone'         => '',
    'order_email'   => 'sales@aminoasylum.online',
    'domain'        => 'https://aminoasylum.online',

    /* text shown on every page */
    'topbar'        => 'Strict Research Use Only (RUO · 21+)',
    'notice'        => '**Strict Compliance Notice:** All peptides, amino acid solutions, and research liquids listed on aminoasylum.online are sold strictly for **in-vitro laboratory and analytical research purposes only**. Products are **not** intended for human or veterinary consumption, medical diagnosis, or clinical treatment. Buyers must be 21 years of age or older.',
    'copyright'     => '© 2026 aminoasylum.online',
    'cta_label'     => 'Research Peptides',          /* the red button in the header */
    'cta_link'      => 'peptides',

    /* home page (its heading, opening paragraph and text are under Pages → Home) */
    'hero_eyebrow'  => 'aminoasylum.online',
    'hero_cta1_label' => 'Research Peptides', 'hero_cta1_link' => 'peptides',
    'hero_cta2_label' => 'COA Verification',  'hero_cta2_link' => 'coa-verification',
    'home_journal_title' => 'Journal',
    'home_journal_count' => 3,

    /* orders */
    'min_order_usd' => 100,              /* minimum goods subtotal, before shipping and discounts */
    'free_ship_usd' => 300,              /* the first delivery option is free from this goods subtotal; 0 = off */
    'reply_hours'   => 4,                /* how soon payment details are sent for methods without instructions */
    'hold_hours'    => 48,               /* unpaid orders are cancelled after this many hours (0 = never) */
    'purge_days'    => 30,               /* customer details are erased this many days after an order ships (0 = never) */
    'age_check'     => true,             /* checkout asks buyers to confirm they are 21+ and buying for research use only */
    'age_text'      => 'I confirm I am 21 years of age or older and that all products are purchased strictly for in-vitro laboratory and analytical research purposes only — not for human or veterinary consumption.',

    /* web */
    'pretty_urls'   => false,            /* clean addresses like /peptides: switched on by themselves when the host supports them */
    'pretty_auto'   => false,
    'force_https'   => true,             /* send visitors to https:// when the site is reached over http:// */
    'content_version' => 1,
    'moved_to'      => '',
    'google_verify' => '', 'bing_verify' => '',
    'head_code'     => '',               /* extra code for every page's <head>, e.g. analytics */

    /* SMTP for order emails (Admin → Settings → Email); blank host = the web host's mail() */
    'smtp_host' => '', 'smtp_port' => 465, 'smtp_secure' => 'ssl', 'smtp_user' => '', 'smtp_pass' => '',

    /* Bitcoin: orders paid with a "Bitcoin" payment method are paid to this address on the order page */
    'btc_address'       => '',
    'btc_quote_minutes' => 60,
    'btc_confirmations' => 1,

    'chat_code' => '',                   /* live chat snippet (e.g. Tawk.to), loaded after each page has loaded */
  ],

  /* Product categories. Each one lists its products on a page (Pages); 'page' is that page's address. */
  'categories' => [
    'peptides' => ['label'=>'Research Peptides',        'page'=>'peptides'],
    'aminos'   => ['label'=>'Amino Blends',             'page'=>'aminos'],
    'liquids'  => ['label'=>'Research Liquids & SARMs', 'page'=>'research-liquids'],
  ],

  /* Empty to start with: add products in Admin → Products. */
  'products' => [],

  /* The main menu. Each group is a dropdown; a group with just 'link' is a plain link.
     Links: a page address (peptides), blog, blog/<post>, shop, or a full https:// address.
     'journal' => true lists the latest journal posts. */
  'menu' => [
    ['label'=>'Shop',     'links'=>[['Research Peptides','peptides'], ['Amino Blends','aminos'], ['Research Liquids & SARMs','research-liquids']]],
    ['label'=>'Research', 'links'=>[['COA Verification','coa-verification'], ['Protocol Guide','protocol-guide'], ['FAQ','faq']]],
    ['label'=>'Journal',  'links'=>[['All articles','blog']], 'journal'=>true],
    ['label'=>'Company',  'links'=>[['About Us','about-us'], ['Shipping & Returns','shipping-returns'], ['Contact','contact'], ['Privacy Policy','privacy-policy'], ['Terms of Service','terms']]],
    ['label'=>'FAQ',      'link'=>'faq'],
  ],

  /* the four cards under the home page heading: [title, line under it, link] */
  'home_cards' => [
    ['Research Peptides', 'Amino Asylum Peptides: Verified Lyophilized Research Catalog', 'peptides'],
    ['Amino Blends', 'Signature Research Amino Acid Solutions & Lipotropic Blends', 'aminos'],
    ['Research Liquids & SARMs', 'Calibrated Research Liquids, SARMs & Receptor Agonist Solutions', 'research-liquids'],
    ['COA Verification', 'Analytical Purity, HPLC/LC-MS Testing & COA Verification Protocol', 'coa-verification'],
  ],

  /* Your own wording for the shop's buttons, form labels and messages (Admin → Text & labels). Empty = built-in text. */
  'labels' => [],

  /* countries: '*' = everywhere, or a list of country codes.
     type 'bitcoin' = paid on the site to the Bitcoin address; any other method shows its instructions.
     discount = % off the goods subtotal when this method is chosen. */
  'payments' => [
    'bitcoin'  => ['label'=>'Bitcoin (BTC)', 'note'=>'10% off. Pay from any Bitcoin wallet as soon as you order: the exact amount and a QR code appear on the next page.', 'countries'=>'*', 'enabled'=>true, 'type'=>'bitcoin', 'discount'=>10, 'instructions'=>''],
    'crypto'   => ['label'=>'Ethereum (ETH) or Tether (USDT)', 'note'=>'10% off. Send ETH or USDT to the wallet address shown after you order. Network fees are the sender’s.', 'countries'=>'*', 'enabled'=>true, 'discount'=>10, 'instructions'=>''],
    'cashapp'  => ['label'=>'Cash App',  'note'=>'', 'countries'=>['US'], 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
    'applepay' => ['label'=>'Apple Pay', 'note'=>'', 'countries'=>['US'], 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
    'zelle'    => ['label'=>'Zelle',     'note'=>'', 'countries'=>['US'], 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
    'chime'    => ['label'=>'Chime',     'note'=>'', 'countries'=>['US'], 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
    'paypal'   => ['label'=>'PayPal',    'note'=>'', 'countries'=>['US'], 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
    'ukbank'   => ['label'=>'UK bank transfer', 'note'=>'UK customers only. Faster Payments to a UK account in our business name.', 'countries'=>['GB'], 'enabled'=>false, 'discount'=>0, 'instructions'=>''],
    'other'    => ['label'=>'Other / discuss with us', 'note'=>'Tell us what works and we will arrange it.', 'countries'=>'*', 'enabled'=>true, 'discount'=>0, 'instructions'=>''],
  ],

  'countries' => ['US'=>'United States'],

  /* U.S. states and territories for the address form (used when the country is US) */
  'us_states' => ['AL'=>'Alabama','AK'=>'Alaska','AZ'=>'Arizona','AR'=>'Arkansas','CA'=>'California','CO'=>'Colorado','CT'=>'Connecticut','DE'=>'Delaware','DC'=>'District of Columbia','FL'=>'Florida','GA'=>'Georgia','HI'=>'Hawaii','ID'=>'Idaho','IL'=>'Illinois','IN'=>'Indiana','IA'=>'Iowa','KS'=>'Kansas','KY'=>'Kentucky','LA'=>'Louisiana','ME'=>'Maine','MD'=>'Maryland','MA'=>'Massachusetts','MI'=>'Michigan','MN'=>'Minnesota','MS'=>'Mississippi','MO'=>'Missouri','MT'=>'Montana','NE'=>'Nebraska','NV'=>'Nevada','NH'=>'New Hampshire','NJ'=>'New Jersey','NM'=>'New Mexico','NY'=>'New York','NC'=>'North Carolina','ND'=>'North Dakota','OH'=>'Ohio','OK'=>'Oklahoma','OR'=>'Oregon','PA'=>'Pennsylvania','RI'=>'Rhode Island','SC'=>'South Carolina','SD'=>'South Dakota','TN'=>'Tennessee','TX'=>'Texas','UT'=>'Utah','VT'=>'Vermont','VA'=>'Virginia','WA'=>'Washington','WV'=>'West Virginia','WI'=>'Wisconsin','WY'=>'Wyoming','PR'=>'Puerto Rico'],

  /* shipping (USD) = zone per-order price + per-kg price × order weight, for each delivery option */
  'shipping' => [
    'methods'  => ['standard'=>['label'=>'Regular Tracked Shipping', 'days'=>'3–5 business days'],
                   'express' =>['label'=>'Priority 24-Hr Express Air', 'days'=>'1–2 business days']],
    'round_up' => false,
    'zones' => [
      ['name'=>'United States', 'countries'=>['US'], 'standard'=>['base'=>20, 'per_kg'=>0], 'express'=>['base'=>45, 'per_kg'=>0]],
    ],
    'rest' => ['standard'=>['base'=>20, 'per_kg'=>0], 'express'=>['base'=>45, 'per_kg'=>0]],
  ],
];

$c = require __DIR__.'/content.php';
$d['pages']   = $c['pages'];
$d['posts']   = $c['posts'];
$d['journal'] = $c['journal'];
return $d;
