<?php
/* What a fresh install starts with. Everything here is edited in admin.php afterwards and saved to
   data/store.php, so updating this file never overwrites your edits.

   Text formatting (homepage, products, pages): blank line = new paragraph · **bold** · [text](https://…)
   · "## " heading · "* " bullet. In titles, *words between asterisks* show in gold. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return [
  'settings' => [
    'brand'          => 'Ace Ultra Premium',
    'logo_top'       => 'ACE ULTRA',
    'logo_sub'       => 'PREMIUM',
    'domain'         => 'https://aceultrapremium.sale',
    'email'          => 'sales@aceultrapremium.sale',
    'order_email'    => 'sales@aceultrapremium.sale',
    'phone'          => '',
    'support_hours'  => 'Monday through Saturday, 9:00 AM to 7:00 PM EST',
    'legal_name'     => '',
    'address'        => '',
    'independent_notice' => 'aceultrapremium.sale is an independently owned and operated online store based in the United States.',
    'copyright'      => '© {year} aceultrapremium.sale',

    /* store rules */
    'min_order_usd'  => 0,
    'max_qty'        => 50,
    'hold_hours'     => 48,
    'blocked_states' => [],
    'blocked_states_note' => 'We can’t ship to this state. Please choose another delivery address.',
    'orders_per_hour'=> 5,
    'purge_days'     => 30,

    /* 21+ age check */
    'age_gate'       => true,
    'age_title'      => 'Are you 21 or older?',
    'age_text'       => 'Products sold on aceultrapremium.sale are strictly for adults aged 21 and older. Please confirm your age to enter.',
    'age_yes'        => 'Yes, I am 21+',
    'age_no'         => 'No, take me back',
    'age_no_url'     => 'https://www.google.com/',

    /* email & text messages */
    'mail_from'      => '',
    'mail_from_name' => 'Ace Ultra Premium',
    'smtp_host'      => '', 'smtp_port' => 587, 'smtp_secure' => 'tls', 'smtp_user' => '', 'smtp_pass' => '',
    'sms_enabled'    => false, 'twilio_sid' => '', 'twilio_token' => '', 'twilio_from' => '', 'sms_shop_to' => '',
    'mail_order_subject'  => 'Order {ref} received — payment instructions inside',
    'mail_order_intro'    => "Thank you for your order, {first_name}.\n\nYour order is reserved for {hold_hours} hours while we wait for your payment. Pay with the instructions below, then reply to this email (or use your order page) with your payment screenshot or transaction ID so we can verify it quickly.",
    'mail_shipped_subject'=> 'Order {ref} has shipped',
    'mail_shipped_intro'  => "Good news, {first_name}: your order {ref} is on its way in plain, unmarked, odor-proof packaging.",
    'mail_paid_subject'   => 'Payment confirmed — order {ref}',
    'mail_paid_intro'     => "We’ve verified your payment for order {ref}, {first_name}. Thank you! We’re packing it now and will send your tracking number as soon as it ships.",
    'sms_order'      => '{brand}: order {ref} received. Total {total}. Pay by {method}: {handle}. Note: {ref}. Details: {link}',
    'sms_shipped'    => '{brand}: order {ref} shipped via {carrier}. Tracking: {tracking_url}',
    'sms_paid'       => '{brand}: payment for order {ref} confirmed. We’ll text your tracking number when it ships.',
    'sms_shop_new'   => 'New order {ref}: {total} by {method} from {name}, {state}.',

    /* bitcoin (on-site payment) */
    'btc_address' => '', 'btc_quote_minutes' => 60, 'btc_confirmations' => 1,

    /* site */
    'force_https'    => true,
    'pretty_urls'    => false,
    'head_code'      => '',
    'chat_code'      => '',
    'gsc_verify'     => '',
    'announce'       => ['Regular Tracked Shipping ($20)', 'Priority Express Shipping ($45)', '14-Day Hardware Defect Guarantee', '21+ Adult Compliance'],
    'nav'            => [['Flavors', 'flavors'], ['Editions', 'editions'], ['Verify NFC', 'verify'], ['User Guide', 'user-guide'], ['FAQ', 'faq']],
    'footer_tagline' => 'Ace Ultra Premium Official Store | Newest Gen 5, Gen 6 & 2G Disposables',
    'footer_cols'    => [
      ['title'=>'Shop Ace Ultra Premium', 'links'=>[
        ['Ace Ultra Premium Official (Home)', 'https://aceultrapremium.sale/'],
        ['Complete Flavors & Tiers Directory', 'https://aceultrapremium.sale/flavors'],
        ['Newest Editions: Gen 5, Gen 6 & Gold Box', 'https://aceultrapremium.sale/editions'],
        ['Real vs. Fake NFC Verification Hub', 'https://aceultrapremium.sale/verify'],
        ['Charging Light & Anti-Clog User Guide', 'https://aceultrapremium.sale/user-guide']]],
      ['title'=>'Featured Guides & Reviews', 'links'=>[
        ['FIFA World Cup Ace Trophy Guide', 'https://aceultrapremium.sale/blog/fifa-world-cup-ace-champions-edition'],
        ['Ace Muha Real or Fake Comparison', 'https://aceultrapremium.sale/blog/ace-muha-real-or-fake-comparison'],
        ['Ace Charging Light Color Guide', 'https://aceultrapremium.sale/blog/what-color-is-ace-premium-when-charged'],
        ['Signature Banana & Ultra Berry Review', 'https://aceultrapremium.sale/blog/signature-banana-ultra-berry-flavor-review'],
        ['2026 Ace Ultra Price & Master Box Guide', 'https://aceultrapremium.sale/blog/how-much-is-an-ace-ultra-premium-price-guide']]],
      ['title'=>'Support & Compliance', 'links'=>[
        ['Master Ace Ultra FAQ', 'https://aceultrapremium.sale/faq'],
        ['About Us & Extraction Standards', 'https://aceultrapremium.sale/about-us'],
        ['Discreet Shipping ($20/$45) & 14-Day Guarantee', 'https://aceultrapremium.sale/shipping-returns'],
        ['Contact Support & Wholesale', 'https://aceultrapremium.sale/contact'],
        ['Privacy Policy & 30-Day Data Purge', 'https://aceultrapremium.sale/privacy-policy'],
        ['Terms of Service (21+ Compliance)', 'https://aceultrapremium.sale/terms']]],
    ],
    'footer_disclaimer' => '**21+ ADULT COMPLIANCE NOTICE:** Products sold on aceultrapremium.sale are strictly for adults aged 21 and older. Keep out of reach of children and pets. Statements regarding cannabinoid products have not been evaluated by the FDA and are not intended to diagnose, treat, cure, or prevent any disease.',
    'checkout_note'  => 'Payment instructions for Cash App, Apple Pay, Zelle, Chime, and direct Cryptocurrency (BTC, ETH, USDT) dispatch immediately via SMS and email after checkout.',
  ],

  /* ---------------- homepage ---------------- */
  'home' => [
    'seo_title' => 'Ace Ultra Premium Official Store | Newest Gen 5, Gen 6 & 2G Disposables',
    'seo_desc'  => 'Shop authentic Ace Ultra Premium 2G disposables, Gold Ace carts, Mini 2G Gen 5, and the FIFA World Champions Gen 6 Trophy. Verified NFC + QR auth with fast US shipping.',
    'schema'    => require __DIR__.'/default-schema.php',

    'hero_eyebrow' => 'Official U.S. Storefront · aceultrapremium.sale',
    'hero_title'   => 'Authentic Ace Ultra Premium: *Newest Gen 5, Gen 6 & 2G Disposables*',
    'hero_text'    => "Welcome to the official U.S. storefront for **Ace Ultra Premium** (widely searched as **ace ultra**, **ace cart**, **ace ultra premium vape**, **aceultra**, **ace yart**, **aces disposable**, and **ace karts**). Engineered for experienced consumers who refuse to settle for burnt cotton wicks, clogged airways, or diluted distillate, every authentic **ace ultra premium 2g disposable** pairs 90%+ potency Liquid Diamond Sauce and fresh-frozen live resin terpenes with calibrated quad-core ceramic heating technology.\n\nWhether you are securing the **newest ace** release—the limited **FIFA World Cup Ace** golden soccer-ball trophy holding two Mini 2G Gen 6 devices—or stocking up on the flagship **Mini 2G Gen 5 Signature Gold Collection**, **Gold Ace Carts**, or seasonal **Orange Aces**, every single unit on `aceultrapremium.sale` ships factory-sealed with embedded NFC tap and single-scan QR authentication.",
    'cta1' => ['Shop Authentic Ace Ultra Premium 2G Disposables', '#editions'],
    'cta2' => ['Explore All Ace Ultra Flavors & Tiers', 'https://aceultrapremium.sale/flavors'],
    'cta3' => ['Verify NFC & Check Real vs. Fake Guide', 'https://aceultrapremium.sale/verify'],
    'hero_tags' => [['4.0 Grams', 'World Champions · Mini 2G Gen 6'], ['NFC + QR', 'Tap-to-Verify Authentication'], ['90%+', 'Liquid Diamond Sauce']],
    'stats'     => [['90%+', 'Potency Liquid Diamond Oil'], ['350mAh', 'USB-C Rechargeable Battery'], ['600–800', 'Draws per 2-Gram Device'], ['14-Day', 'Hardware Defect Guarantee']],

    'why_eyebrow' => 'The Standard',
    'why_title'   => 'Why Experienced Buyers Choose *aceultrapremium.sale*',
    'why_items'   => [
      ['90%+ Potency Liquid Diamond Oil:', 'Filled exclusively with lab-tested live resin diamond sauce and native cannabis-derived terpenes (CDT). Zero PG, zero VG, zero MCT oil, and zero vitamin E acetate.'],
      ['Upgraded Quad-Core Ceramic Atomizers:', 'Low-temperature calibrated heating elements paired with a regulated 350mAh USB-C rechargeable battery deliver thick, terpene-rich clouds from hit #1 to the final 0.1 gram.'],
      ['Embedded NFC + 16-Digit QR Authentication:', 'Tap your smartphone directly on authentic collector boxes or scan the scratch-off security seal to confirm first-time batch verification in seconds.'],
      ['Fast Discreet USA Tracked Shipping:', 'Delivered in plain, unmarked, odor-proof packaging via Regular Tracked Shipping ($20) or Priority Express Shipping ($45) with instant SMS and email tracking.'],
      ['Zero-Friction Checkout & 14-Day Guarantee:', 'Settle smoothly via Cash App, Apple Pay, Zelle, Chime, or direct Cryptocurrency without forced third-party exchange accounts—backed by our 14-day hardware defect replacement guarantee.'],
    ],

    'what_eyebrow' => 'Direct Answer',
    'what_title'   => 'What Is *Ace Ultra Premium?*',
    'what_text'    => '**Ace Ultra Premium** is a luxury 2-gram cannabis concentrate vaporizer brand known for its signature metallic gold collector packaging (including the Gold Suitcase Box and World Champions Golden Trophy), 90%+ THC Liquid Diamond Sauce formulations, and three-tier flavor system spanning Signature, Ultra, and True strain profiles. Frequently searched as **ace premium cart**, **ace weed pen**, **ace wax pen**, and **ace of spades ultra premium cartridge**, authentic Ace hardware utilizes lead-free ceramic heating cores, anti-clog dual airways, and USB-C charging to vaporize thick, uncut concentrates cleanly.',

    'editions_eyebrow' => '2026 Lineup',
    'editions_title'   => 'Shop the Newest *Ace Ultra Premium Editions*',
    'editions_button'  => ['View All Editions', 'https://aceultrapremium.sale/editions'],

    'flavors_eyebrow' => 'Three Tiers',
    'flavors_title'   => 'Featured Ace Ultra Premium *Flavors by Tier*',
    'flavors_intro'   => 'Every **ace ultra premium disposable** is organized into three structured flavor tiers so you can dial in exact terpene intensity and strain effects:',
    'flavors_footer'  => 'Explore every strain and terpene breakdown on our [Complete Ace Ultra Premium Flavors Directory](https://aceultrapremium.sale/flavors).',
    'tiers' => [
      'signature' => ['Tier I', 'Signature Tier', 'Bold Candy Classics & Balanced Hybrids'],
      'ultra'     => ['Tier II', 'Ultra Tier', 'High-Terpene Fruit & Dessert Cuts'],
      'true'      => ['Tier III', 'True Tier', 'Deep Strain & Gas-Forward Blends'],
    ],

    'compare_eyebrow' => 'Gen 3 → Gen 5 → Gen 6',
    'compare_title'   => 'Ace Ultra Premium *Generation Comparison*',
    'gens' => [
      ['badge'=>'Legacy', 'title'=>'Gen 3 Ace Cart / Early Series', 'render'=>'dual', 'hot'=>false,
       'rows'=>"Capacity: 1G / 2G standard and dual-chamber formats\nCharging: USB-C\nVerification: Scratch-off QR code seal\nIdeal For: Legacy strain enthusiasts and dual-flavor switchers"],
      ['badge'=>'Signature Gold', 'title'=>'Mini 2G Gen 5 (Signature Gold Collection)', 'render'=>'gold', 'hot'=>false,
       'rows'=>"Capacity: 2.0 Grams (600 to 800 draws)\nBattery: 350mAh USB-C rechargeable\nVerification: Holographic QR + NFC batch packaging\nIdeal For: Pocket-friendly daily carry and Gold Suitcase collectors"],
      ['badge'=>'★ Newest', 'title'=>'World Champions Edition (Mini 2G Gen 6 Trophy)', 'render'=>'black', 'hot'=>true,
       'rows'=>"Capacity: 4.0 Grams Total (Two 2G Gen 6 units inside one golden trophy)\nHeating Core: 6th-Gen Quad-Core Ceramic\nVerification: Embedded Tap-to-Verify NFC Chip\nIdeal For: Maximum value, newest 2026 coil engineering, and exclusive World Edition flavors"],
    ],

    'rvf_eyebrow' => 'Buyer Protection',
    'rvf_title'   => 'Real vs. Fake Alerts & *Essential Buyer Checks*',
    'rvf_intro'   => 'High demand for **ace carts**, **ace wax**, and **aces 2g disposables** has flooded street markets with empty counterfeit shells. Protect yourself with three fast checks:',
    'rvf_items'   => [
      ['Reject Fake "Ace Muha" Collabs:', 'Thousands search **ace muha** and **muha ace** after seeing dual-branded "Ace Ultra × Muha Meds" vapes online. Neither brand has ever released a joint collab—every dual-logo Ace Muha vape is a counterfeit shell filled with untested oil. Read our full [Ace Muha Real vs. Fake & Brand Comparison Guide](https://aceultrapremium.sale/blog/ace-muha-real-or-fake-comparison).'],
      ['Verify NFC & First-Time Scan Status:', 'Genuine **ace ultra premium box** releases feature an embedded NFC chip or single-use QR seal. Authentic scans confirm first-time verification with matching strain details—never warnings of dozens of prior scans.'],
      ['Check USB-C & Charging Light Behavior:', 'Authentic Ace hardware exclusively uses **USB-C** (never Micro-USB). Wondering **what color is the ace premium when charged**? Genuine OEM boards glow solid while charging on a 5V/1A cable and turn off (or switch to solid green/white on select Gen 6 boards) at 100%.'],
    ],
    'rvf_footer' => 'Inspect the complete checklist on our [Real vs. Fake NFC Verification Hub](https://aceultrapremium.sale/verify) and [LED Charging & Hardware Guide](https://aceultrapremium.sale/user-guide).',

    'pricing_eyebrow' => 'Checkout & Delivery',
    'pricing_title'   => 'Transparent Pricing, Discreet Shipping *& 14-Day Guarantee*',
    'pricing_intro'   => 'Checking **how much is an ace** or comparing **ace ultra premium price** tiers? We maintain transparent, direct-to-consumer pricing on single 2G units, World Champions 4G Trophy packs, and 10-count master boxes with zero login walls.',
    'ship_title'      => 'Flat-Rate Discreet Shipping:',
    'ship_text'       => 'Choose Regular Tracked Shipping ($20, 3 to 5 business days) or Priority Express Shipping ($45, 1 to 2 business days). Every order ships in smell-proof barrier pouches inside plain, unmarked boxes.',
    'pricing_items'   => [
      ['Seamless Payment Settlement:', 'Payment instructions for Cash App, Apple Pay, Zelle, Chime, and direct Cryptocurrency (BTC, ETH, USDT) dispatch immediately via SMS and email after checkout.'],
      ['14-Day Hardware Defect Guarantee:', 'Protected against dead-on-arrival batteries, unresponsive draw sensors, or factory seal leaks for 14 calendar days from delivery.'],
      ['21+ Adult Compliance:', 'All hardware and hemp-derived concentrate products on `aceultrapremium.sale` are sold strictly to verified adults aged 21 and older.'],
    ],
  ],

  /* ---------------- products ---------------- */
  'products' => [
    ['id'=>'world-champions-collection', 'name'=>'FIFA World Cup Ace / World Champions Collection (Mini 2G Gen 6 Trophy)',
     'short'=>'World Champions Collection', 'edition'=>'EDITION 01', 'badge'=>'★ Newest 2026 Flagship', 'badge_style'=>'gold', 'render'=>'trophy',
     'status'=>'new', 'price'=>65, 'compare_price'=>0, 'price_note'=>'2 × Mini 2G Gen 6 · 4G Total', 'breaks'=>[],
     'options_label'=>'Flavor', 'options'=>['Signature White Gummi (Sativa)', 'Ultra Snozzberry (Sativa)', 'True Midnight Berry (Hybrid)', 'True Tropical Thunder (Hybrid)'],
     'cta'=>'Shop World Champions', 'featured'=>true, 'feature_big'=>true, 'hidden'=>false,
     'specs'=>"* **Release Status:** The newest 2026 flagship collector drop (searched as **world cup aces**, **fifa world cup ace**, **fifa ace**, and **ace fifa edition**).\n* **Collector Packaging:** Gold honeycomb-textured outer box housing a hinged metallic golden soccer-ball trophy that opens to reveal **two Mini 2G Gen 6 devices (4.0 grams total)**.\n* **Hardware Upgrades:** 6th-generation quad-core ceramic heating core, 350mAh USB-C fast-recovery battery, precision pneumatic draw sensor, and an embedded tap-to-verify NFC chip.\n* **Exclusive World Edition Strains:** Signature White Gummi (Sativa), Ultra Snozzberry (Sativa), True Midnight Berry (Hybrid), and True Tropical Thunder (Hybrid).",
     'desc'=>'', 'seo_title'=>'', 'seo_desc'=>'Limited edition FIFA World Cup Ace collector box featuring a golden soccer-ball trophy holding two Mini 2G Gen 6 USB-C rechargeable devices (4G total) with NFC verification.'],
    ['id'=>'mini-2g-gen-5-signature-gold', 'name'=>'Mini 2G Gen 5 — Signature Gold Collection (Gold Ace Cart & Suitcase Box)',
     'short'=>'Mini 2G Gen 5 Signature Gold', 'edition'=>'EDITION 02', 'badge'=>'Signature Gold', 'badge_style'=>'dark', 'render'=>'gold',
     'status'=>'in', 'price'=>35, 'compare_price'=>0, 'price_note'=>'', 'breaks'=>[],
     'options_label'=>'Flavor', 'options'=>['Signature Banana Taffy (Hybrid)', 'Signature White Gummi (Sativa)', 'Signature Bubblegum Burst (Hybrid)', 'Signature Watermelon Frost (Indica)', 'Signature Tropic Tango (Sativa)', 'Ultra Berry (Indica-Leaning Hybrid)', 'Ultra Snozzberry (Sativa)', 'Ultra Peach Paradise (Hybrid)', 'Ultra Fruit Loops (Indica)', 'True Midnight Berry (Hybrid)', 'True Tropical Thunder (Hybrid)', 'True Berry Bash (Hybrid)', 'True Grape Stars (Hybrid)', 'True Mango Bliss (Hybrid)'],
     'cta'=>'Shop Gen 5', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Release Status:** The iconic everyday 2-gram standard (searched as **ace ultra premium gen 5**, **ace ultra premium mini 2g gen 5**, **gold ace cart**, **golden ace cart**, **ace ultra suitcase**, and **ace case vape**).\n* **Hardware Specs:** Ultra-compact ergonomic matte gold chassis, wide oil viewing window, dual anti-clog airflow vents, calibrated low-temp ceramic core, and flush USB-C charging port.\n* **Puff Capacity:** Engineered for 600 to 800 smooth, consistent draws per 2-gram device.\n* **Featured Strains:** Curated across Signature, Ultra, and True tiers, including **Signature Banana Taffy (Signature Banana Ace)**, **Ultra Berry**, and **Ace Signature Hybrid** favorites.",
     'desc'=>'', 'seo_title'=>'', 'seo_desc'=>'Authentic 2-gram Signature Gold Ace Ultra Premium Gen 5 disposable featuring quad-core ceramic heating, 350mAh USB-C battery, and Signature Banana Taffy, Ultra Berry, and True Tier strains.'],
    ['id'=>'orange-aces-limited-drop', 'name'=>'Orange Aces & Seasonal Limited Drops',
     'short'=>'Orange Aces 2G', 'edition'=>'EDITION 03', 'badge'=>'Limited Drop', 'badge_style'=>'orange', 'render'=>'orange',
     'status'=>'low', 'price'=>35, 'compare_price'=>0, 'price_note'=>'', 'breaks'=>[],
     'options_label'=>'Flavor', 'options'=>[],
     'cta'=>'Shop Orange Aces', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Release Status:** High-demand small-batch releases (searched as **orange aces** and **new aces 2g**).\n* **Design & Oil:** Bold matte orange hardware loaded with fresh-run citrus, tropical, and candy-hybrid live diamond batches, complete with tamper-evident verification seals.",
     'desc'=>'', 'seo_title'=>'', 'seo_desc'=>'Limited seasonal Orange Aces 2G disposable loaded with high-terpene liquid diamond sauce and verified authenticity packaging.'],
    ['id'=>'gen-3-ace-cart-dual-chamber', 'name'=>'Gen 3 Ace Cart & Dual-Chamber Series',
     'short'=>'Gen 3 Ace Cart & Dual-Chamber', 'edition'=>'EDITION 04', 'badge'=>'Classic & Dual-Chamber', 'badge_style'=>'dark', 'render'=>'dual',
     'status'=>'in', 'price'=>0, 'compare_price'=>0, 'price_note'=>'1G / 2G & 4G Dual', 'breaks'=>[],
     'options_label'=>'Format', 'options'=>['2G Single-Chamber', '4G Dual-Pod'],
     'cta'=>'Shop Gen 3', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Release Status:** Classic and extended-capacity formats (searched as **gen 3 ace cart**, **ace cartridges**, and **ace ultra 2g**).\n* **Design & Oil:** Built for legacy Ace fans and heavy daily consumers who appreciate classic 2G single-chamber pens and 4G dual-pod switch hardware with zero cross-chamber leaking.",
     'desc'=>'', 'seo_title'=>'', 'seo_desc'=>''],
  ],

  /* ---------------- flavors (homepage tiers) ---------------- */
  'flavors' => [
    ['name'=>'Signature Banana Taffy', 'tier'=>'signature', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Our #1 searched **signature banana ace** and **ace signature hybrid** pick. Smooth, creamy banana taffy sweetness finished with subtle earthy OG gas.'],
    ['name'=>'Signature White Gummi', 'tier'=>'signature', 'strain'=>'Sativa', 'featured'=>true, 'desc'=>'Bright tropical pineapple gummy candy launched in the World Champions lineup for crisp daytime focus.'],
    ['name'=>'Signature Bubblegum Burst', 'tier'=>'signature', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Classic pink bubblegum aroma balanced with clean piney undertones.'],
    ['name'=>'Signature Watermelon Frost', 'tier'=>'signature', 'strain'=>'Indica', 'featured'=>true, 'desc'=>'Chilled summer watermelon paired with a refreshing, calming nighttime exhale.'],
    ['name'=>'Signature Tropic Tango', 'tier'=>'signature', 'strain'=>'Sativa', 'featured'=>true, 'desc'=>'Tangy island citrus and ripe golden mango nectar with zero throat harshness.'],
    ['name'=>'Ultra Berry', 'tier'=>'ultra', 'strain'=>'Indica-Leaning Hybrid', 'featured'=>true, 'desc'=>'Widely searched as **ultra berry ace**, delivering dense wild blackberry, blueberry, and sweet raspberry live resin clouds.'],
    ['name'=>'Ultra Snozzberry', 'tier'=>'ultra', 'strain'=>'Sativa', 'featured'=>true, 'desc'=>'Zesty blue-berry candy burst with bright citrus top notes from the World Edition collection.'],
    ['name'=>'Ultra Peach Paradise', 'tier'=>'ultra', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Juicy Georgia peach nectar balanced with smooth herbaceous calm.'],
    ['name'=>'Ultra Fruit Loops', 'tier'=>'ultra', 'strain'=>'Indica', 'featured'=>true, 'desc'=>'Sweet citrus cereal milk nostalgia engineered for heavy evening relaxation.'],
    ['name'=>'True Midnight Berry', 'tier'=>'true', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Dark blackberry and warm herbal kush notes crafted for smooth, grounded versatility.'],
    ['name'=>'True Tropical Thunder', 'tier'=>'true', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Punchy passion fruit, pineapple, and light diesel fuel undertones.'],
    ['name'=>'True Berry Bash', 'tier'=>'true', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Layered tart raspberry and sweet blueberry jam with crisp resin depth.'],
    ['name'=>'True Grape Stars', 'tier'=>'true', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Bold Concord grape soda aroma backed by classic earthy kush.'],
    ['name'=>'True Mango Bliss', 'tier'=>'true', 'strain'=>'Hybrid', 'featured'=>true, 'desc'=>'Velvety sun-ripened mango nectar with clean, balanced vapor production.'],
  ],

  /* ---------------- shipping (US only) ---------------- */
  'shipping' => [
    'methods' => [
      ['key'=>'regular', 'label'=>'Regular Tracked Shipping', 'price'=>20, 'days'=>'3 to 5 business days', 'note'=>'USPS Ground Advantage or UPS Ground with full digital tracking.', 'enabled'=>true],
      ['key'=>'express', 'label'=>'Priority Express Shipping', 'price'=>45, 'days'=>'1 to 2 business days', 'note'=>'Priority air dispatch for rapid arrival.', 'enabled'=>true],
    ],
    'free_over' => 0,
  ],

  /* ---------------- payment methods ---------------- */
  'payments' => [
    ['key'=>'cashapp', 'label'=>'Cash App', 'type'=>'manual', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'Cashtag', 'link'=>'https://cash.app/{handle}',
     'instructions'=>"Open Cash App and send exactly {total} to {handle}.\nWrite only your order number {ref} in the note (nothing else).\nThen send us a screenshot of the completed payment."],
    ['key'=>'applepay', 'label'=>'Apple Pay', 'type'=>'manual', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'Apple Cash phone number', 'link'=>'',
     'instructions'=>"Open Messages or Wallet and send exactly {total} with Apple Cash to {handle}.\nPut your order number {ref} in the message.\nThen send us a screenshot of the completed payment."],
    ['key'=>'zelle', 'label'=>'Zelle', 'type'=>'manual', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'Zelle email or phone', 'link'=>'',
     'instructions'=>"In your banking app, send exactly {total} by Zelle to {handle}.\nPut your order number {ref} in the memo.\nThen send us a screenshot of the completed payment."],
    ['key'=>'chime', 'label'=>'Chime', 'type'=>'manual', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'$ChimeSign', 'link'=>'',
     'instructions'=>"In the Chime app, use Pay Anyone to send exactly {total} to {handle}.\nPut your order number {ref} in the note.\nThen send us a screenshot of the completed payment."],
    ['key'=>'btc', 'label'=>'Bitcoin (BTC)', 'type'=>'bitcoin', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'', 'link'=>'',
     'instructions'=>"Send the exact BTC amount shown on your order page to the address shown there. Your payment is detected automatically."],
    ['key'=>'eth', 'label'=>'Ethereum (ETH)', 'type'=>'crypto', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'ETH address', 'link'=>'',
     'instructions'=>"Send ETH worth exactly {total} (at the current rate) to:\n{handle}\nThen send us the transaction hash so we can verify it."],
    ['key'=>'usdt', 'label'=>'Tether (USDT)', 'type'=>'crypto', 'enabled'=>true, 'handle'=>'', 'handle_label'=>'USDT address (ERC-20)', 'link'=>'',
     'instructions'=>"Send exactly {total_plain} USDT on the Ethereum (ERC-20) network to:\n{handle}\nThen send us the transaction hash so we can verify it."],
  ],

  'pages' => require __DIR__.'/default-pages.php',
];
