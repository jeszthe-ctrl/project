<?php
/* What a fresh install starts with. Everything here is edited in admin.php afterwards and saved to
   data/store.php, so updating this file never overwrites your edits.

   Text formatting (homepage, products, pages): blank line = new paragraph · **bold** · [text](https://…)
   · "## " heading · "* " bullet. In titles, *words between asterisks* show in green. */
if(!defined('FK_ROOT')){ http_response_code(404); exit; }

return [
  'settings' => [
    'brand'          => 'Whole Melt Extracts',
    'logo_top'       => 'WHOLE MELT',
    'logo_sub'       => 'EXTRACTS',
    'domain'         => 'https://wholemelts.online',
    'email'          => 'sales@wholemelts.online',
    'order_email'    => 'sales@wholemelts.online',
    'phone'          => '',
    'support_hours'  => 'Monday through Saturday, 9:00 AM to 7:00 PM EST',
    'legal_name'     => '',
    'address'        => '',
    'independent_notice' => 'wholemelts.online is an independently owned and operated online store based in the United States.',
    'copyright'      => '© {year} wholemelts.online',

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
    'age_text'       => 'Products sold on wholemelts.online are strictly for adults aged 21 and older. Please confirm your age to enter.',
    'age_yes'        => 'Yes, I am 21+',
    'age_no'         => 'No, take me back',
    'age_no_url'     => 'https://www.google.com/',

    /* email & text messages */
    'mail_from'      => '',
    'mail_from_name' => 'Whole Melt Extracts',
    'smtp_host'      => '', 'smtp_port' => 587, 'smtp_secure' => 'tls', 'smtp_user' => '', 'smtp_pass' => '',
    'sms_enabled'    => false, 'twilio_sid' => '', 'twilio_token' => '', 'twilio_from' => '', 'sms_shop_to' => '',
    'mail_order_subject'  => 'Order {ref} received — payment instructions inside',
    'mail_order_intro'    => "Thank you for your order, {first_name}.\n\nYour order is reserved for {hold_hours} hours while we wait for your payment. Pay with the instructions below, then reply to this email (or use your order page) with your payment screenshot or crypto transaction hash so we can verify it quickly.",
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
    'nav'            => [['Flavors', 'flavors'], ['Editions', 'editions'], ['Real vs. Fake', 'verify'], ['User Guide', 'user-guide'], ['Guides', 'blog'], ['FAQ', 'faq']],
    'footer_tagline' => 'Whole Melt Extracts | Dual Chamber, V6, V7 & 2G Disposables',
    'footer_cols'    => [
      ['title'=>'Shop Whole Melt Extracts', 'links'=>[
        ['Whole Melt Extracts Official (Home)', 'https://wholemelts.online/'],
        ['Flavors & Dual Chamber Menu', 'https://wholemelts.online/flavors'],
        ['Editions: Dual Chamber, V6, V7 & Phase 5', 'https://wholemelts.online/editions'],
        ['Real vs. Fake Verification Hub', 'https://wholemelts.online/verify'],
        ['Dual Chamber & Charging User Guide', 'https://wholemelts.online/user-guide']]],
      ['title'=>'Featured Guides & Reviews', 'links'=>[
        ['Whole Melt Dual Chamber How to Use', 'https://wholemelts.online/blog/whole-melt-dual-chamber-how-to-use'],
        ['Whole Melt V6 vs V7 vs V5 Comparison', 'https://wholemelts.online/blog/whole-melt-v6-vs-v7-vs-v5'],
        ['Chrome Hearts Whole Melt Real or Fake', 'https://wholemelts.online/blog/chrome-hearts-whole-melt-real-or-fake'],
        ['Whole Melt x Candy Shop Review', 'https://wholemelts.online/blog/whole-melt-candy-shop-review'],
        ['Winter Edition Wax Jar Ounce Guide', 'https://wholemelts.online/blog/whole-melt-winter-edition-wax-jar-ounce']]],
      ['title'=>'Support & Compliance', 'links'=>[
        ['Master Whole Melt FAQ', 'https://wholemelts.online/faq'],
        ['About Us & Extraction Standards', 'https://wholemelts.online/about-us'],
        ['Discreet Shipping ($20/$45) & 14-Day Guarantee', 'https://wholemelts.online/shipping-returns'],
        ['Contact Support & Wholesale', 'https://wholemelts.online/contact'],
        ['Privacy Policy & 30-Day Data Purge', 'https://wholemelts.online/privacy-policy'],
        ['Terms of Service (21+ Compliance)', 'https://wholemelts.online/terms']]],
    ],
    'footer_disclaimer' => '**21+ ADULT COMPLIANCE NOTICE:** Products sold on wholemelts.online are strictly for adults aged 21 and older. Keep out of reach of children and pets. Statements regarding cannabinoid products have not been evaluated by the FDA and are not intended to diagnose, treat, cure, or prevent any disease.',
    'checkout_note'  => 'Payment instructions for Cash App, Apple Pay, Zelle, Chime, and direct Cryptocurrency (BTC, ETH, USDT) dispatch immediately via SMS and email after checkout.',
  ],

  /* ---------------- homepage ---------------- */
  'home' => [
    'seo_title' => 'Whole Melt Extracts Official Store | Dual Chamber, V6, V7 & 2G Disposables',
    'seo_desc'  => 'Shop authentic Whole Melt Extracts (Whole Melts) 2G disposables, Dual Chamber switch vapes, V6, V7, Phase 5, and Winter Edition wax jars. Verified QR auth and fast US shipping.',
    'schema'    => require __DIR__.'/default-schema.php',

    'hero_eyebrow' => 'U.S. Storefront · wholemelts.online',
    'hero_title'   => 'Authentic Whole Melt Extracts: *Dual Chamber, V6, V7 & 2G Disposables*',
    'hero_text'    => "Welcome to the official U.S. storefront for **Whole Melt Extracts** (widely searched as **whole melts**, **whole melt**, **wholemelts**, **wholemelt**, **wm extracts**, **whole meltz**, and **whole melt yart**). Engineered for experienced concentrate consumers who refuse to settle for burnt cotton wicks, clogged airways, or diluted distillate, every authentic **whole melt 2g disposable** and **whole melt dual chamber** device unites 88%–95% potency Live Diamond Sauce and fresh-frozen live resin terpenes with calibrated, lead-free ceramic heating technology.\n\nWhether you are upgrading to the **new whole melts** lineup—including the flagship **Whole Melt Dual Chamber** 2-in-1 switchable disposable, **Whole Melt V6**, **Whole Melt V7**, **Phase 4 / Phase 5 / Phase 6** collector waves, **Whole Melt × Candy Shop** editions, or **Whole Melt Winter Edition Wax Jar Ounce** (28g) live resin jars—every single unit on `wholemelts.online` ships factory-sealed with tamper-evident verification.",
    'cta1' => ['Shop Authentic Whole Melt 2G & Dual Chamber Vapes', '#editions'],
    'cta2' => ['Explore All Whole Melt Dual Chamber & V6/V7 Flavors', 'https://wholemelts.online/flavors'],
    'cta3' => ['Check Real vs. Fake Authentication Hub', 'https://wholemelts.online/verify'],
    'hero_tags' => [['2 Strains in 1', 'Dual Chamber · 2.0g Total'], ['QR Verified', 'First-Time Scan Authentication'], ['88%–95%', 'Live Diamond Sauce']],
    'stats'     => [['88%–95%', 'Potency Live Diamond Oil'], ['350mAh', 'USB-C Fast-Recovery Battery'], ['600–800', 'Draws per 2-Gram Device'], ['14-Day', 'Hardware Defect Guarantee']],

    'why_eyebrow' => 'The Standard',
    'why_title'   => 'Why Experienced Buyers Choose *wholemelts.online*',
    'why_items'   => [
      ['88%–95% Potency Live Diamond Oil:', 'Filled exclusively with lab-screened live resin diamond sauce and native cannabis-derived terpenes (CDT). Strictly zero PG, zero VG, zero MCT oil, and zero vitamin E acetate.'],
      ['Upgraded Ceramic & Dual-Chamber Hardware:', 'Independent isolated chambers in our **whole melt dual chamber** units and enlarged anti-clog ceramic cores in V6 and V7 disposables deliver dense, flavorful vapor from hit #1 to the final 0.1 gram.'],
      ['Verified Authenticity & Batch Transparency:', 'Every authentic collector box features raised embossed foil typography, flush USB-C charging, and first-time scannable QR verification—zero counterfeit overseas shells.'],
      ['Fast Discreet USA Tracked Shipping:', 'Delivered in plain, unmarked, odor-proof packaging via Regular Tracked Shipping ($20) or Priority Express Shipping ($45) with instant SMS and email carrier tracking.'],
      ['Zero-Friction Checkout & 14-Day Guarantee:', 'Settle smoothly via Cash App, Apple Pay, Zelle, Chime, or direct Cryptocurrency without forced third-party exchange accounts—backed by our 14-day hardware defect replacement guarantee.'],
    ],

    'what_eyebrow' => 'Direct Answer',
    'what_title'   => 'What Is *Whole Melt Extracts?*',
    'what_text'    => '**Whole Melt Extracts** (also known as **Whole Melts** or **WM Extracts**) is a premier cannabis concentrate and vaporizer brand recognized for its 2-gram live diamond disposables, **Whole Melt Dual Chamber** multi-strain switch hardware, phased collector waves (Phase 3, Phase 4, Phase 5, Phase 6, V5, V6, and V7), and bulk live resin wax jars. Authentic Whole Melt carts and disposables utilize lead-free ceramic atomizers, regulated USB-C rechargeable batteries, and thick golden live resin oil with zero thinning agents.',

    'editions_eyebrow' => '2026 Lineup',
    'editions_title'   => 'Shop the Newest *Whole Melt Editions & Hardware*',
    'editions_button'  => ['Compare All Editions', 'https://wholemelts.online/editions'],

    'flavors_eyebrow' => 'Strain Pairings',
    'flavors_title'   => 'Featured Whole Melt Flavors *& Dual Chamber Pairings*',
    'flavors_intro'   => '',
    'flavors_footer'  => 'Browse every strain pairing on our [Complete Whole Melt Flavors Directory](https://wholemelts.online/flavors).',

    'pricing_eyebrow' => 'Checkout & Delivery',
    'pricing_title'   => 'Transparent Pricing, Discreet Shipping *& 14-Day Guarantee*',
    'pricing_intro'   => '',
    'ship_title'      => 'Flat-Rate Discreet Shipping:',
    'ship_text'       => 'Choose Regular Tracked Shipping ($20, 3 to 5 business days) or Priority Express Shipping ($45, 1 to 2 business days). Every order ships in smell-proof barrier pouches inside plain, unmarked boxes.',
    'pricing_items'   => [
      ['Seamless Payment Settlement:', 'Payment instructions for Cash App, Apple Pay, Zelle, Chime, and direct Cryptocurrency (BTC, ETH, USDT) dispatch immediately via SMS and email after checkout.'],
      ['14-Day Hardware Defect Guarantee:', 'Protected against dead-on-arrival batteries, unresponsive draw sensors, or factory seal leaks for 14 calendar days from delivery.'],
      ['21+ Adult Compliance:', 'All hardware and hemp-derived concentrate products on `wholemelts.online` are sold strictly to verified adults aged 21 and older.'],
    ],

    /* visible answers for the FAQ in the homepage JSON-LD (Google wants FAQ markup to be on the page) */
    'faq_eyebrow' => 'Quick Answers',
    'faq_title'   => 'Whole Melt Extracts *Questions, Answered*',
    'faq_items'   => [
      ['How does the Whole Melt Dual Chamber disposable work?', 'The Whole Melt Dual Chamber houses two isolated 1-gram oil tanks (2G total) in one USB-C device. Use the selector switch or button clicks to vape Chamber A, Chamber B, or fire both chambers together to blend flavors.'],
      ['Are Whole Melt Extracts real or fake?', 'Authentic Whole Melt Extracts feature embossed holographic packaging, flush USB-C ports (never Micro-USB), first-time scannable QR verification codes, and thick golden live diamond oil. Avoid fake street clones like unauthorized Chrome Hearts collabs.'],
      ['What is the difference between Whole Melt V6, V7, and Phase 5?', 'Phase 3 through Phase 6 represent sequential strain and packaging waves, while V5, V6, and V7 denote upgraded 2G hardware revisions featuring improved ceramic heating coils, wider oil windows, and stronger anti-clog airflow.'],
    ],
    'faq_button' => ['Read the Full Whole Melt FAQ', 'https://wholemelts.online/faq'],

    'guides_eyebrow' => 'Guides & Reviews',
    'guides_title'   => 'Whole Melt *Buyer Guides*',
    'guides_count'   => 6,
  ],

  /* ---------------- products ---------------- */
  'products' => [
    ['id'=>'whole-melt-dual-chamber', 'name'=>'Whole Melt Dual Chamber (Flagship 2G Switchable Flavor Hardware)',
     'short'=>'Whole Melt Dual Chamber 2G', 'edition'=>'EDITION 01', 'badge'=>'★ Flagship · Highest Demand', 'badge_style'=>'green', 'render'=>'dual',
     'status'=>'new', 'price'=>38, 'compare_price'=>0, 'price_note'=>'2 Strains in 1 · 2.0g Total', 'breaks'=>[],
     'options_label'=>'Dual Chamber pairing', 'options'=>['Blueberry Muffin (Indica) × Lemon Cherry Gelato (Hybrid)', 'Tropical Zkittlez (Sativa) × Mango Kush (Indica)', 'Strawberry Cough (Sativa) × Granddaddy Purple (Indica)', 'Sour Diesel (Sativa) × OG Kush (Indica)', 'Peach Ringz (Hybrid) × Watermelon Z (Indica)', 'Pineapple Express (Sativa) × Gelato 41 (Hybrid)'],
     'cta'=>'Shop Dual Chamber', 'featured'=>true, 'feature_big'=>true, 'hidden'=>false,
     'specs'=>"* **Release Status:** Our highest-demand hardware upgrade (searched as **whole melt dual chamber**, **whole melts dual chamber**, **dual chamber whole melt**, **wholemelt dual chamber**, and **whole melt extracts dual chamber**).\n* **How It Works:** Houses two completely isolated 1.0-gram oil reservoirs (2.0g total) inside one sleek USB-C rechargeable chassis. Toggle seamlessly between Strain A, Strain B, or engage dual-fire mode to blend both terpene profiles in the vapor path without cross-chamber contamination.\n* **Why Buyers Switch:** Zero flavor fatigue—run an uplifting Sativa for daytime focus and flip to a heavy Indica at night on a single pocketable device.",
     'desc'=>'', 'seo_title'=>'Whole Melt Dual Chamber 2G Disposable | Switchable 2-in-1 Live Diamond', 'seo_desc'=>'Authentic 2-gram dual-chamber switchable live diamond disposable featuring two isolated 1G tanks, USB-C charging, and dual-fire flavor blending.'],
    ['id'=>'whole-melt-v6-v7', 'name'=>'Whole Melt V6 & Whole Melt V7 (Newest Gen Single-Tank 2G Disposables)',
     'short'=>'Whole Melt V6 / V7 2G', 'edition'=>'EDITION 02', 'badge'=>'Newest Gen', 'badge_style'=>'dark', 'render'=>'v7',
     'status'=>'in', 'price'=>35, 'compare_price'=>0, 'price_note'=>'', 'breaks'=>[],
     'options_label'=>'Flavor', 'options'=>['White Gummy (Sativa)', 'Pink Runtz (Hybrid)', 'Bacio Gelato (Indica)', 'Super Lemon Haze (Sativa)', 'Zkittlez Cake (Indica)', 'Gush Mintz (Hybrid)', 'Cherry Pie (Indica)', 'Blue Dream (Sativa)'],
     'cta'=>'Shop V6 / V7', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Release Status:** The latest single-tank evolutions (searched as **whole melt v6**, **whole melts v6**, **v6 whole melt**, **whole melt v7**, **whole melts v7**, **v7 whole melt**, and **wholemelt v7**).\n* **Hardware Specs:** Upgraded low-temp ceramic heating core, wider oil viewing window, enlarged dual intake ports to prevent cold-weather clogging, and a regulated 350mAh USB-C fast-recovery battery.\n* **Puff Capacity:** Engineered for 600 to 800 smooth, consistent draws per 2-gram device.",
     'desc'=>'', 'seo_title'=>'Whole Melt V6 & V7 2G Live Diamond Disposables | Newest Gen', 'seo_desc'=>'Newest generation Whole Melt 2G disposable loaded with 88%-95% potency live diamond sauce, anti-clog ceramic core, and USB-C charging.'],
    ['id'=>'whole-melt-phase-editions', 'name'=>'Whole Melt Phase 3, Phase 4, Phase 5 & Phase 6 Editions',
     'short'=>'Whole Melt Phase Editions 2G', 'edition'=>'EDITION 03', 'badge'=>'Collector Waves', 'badge_style'=>'dark', 'render'=>'phase',
     'status'=>'in', 'price'=>35, 'compare_price'=>0, 'price_note'=>'', 'breaks'=>[],
     'options_label'=>'Phase', 'options'=>['Phase 6', 'Phase 5', 'Phase 4', 'Phase 3'],
     'cta'=>'Shop Phase Editions', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Release Status:** The iconic generational collector drops (searched as **whole melt phase 4**, **whole melt phase 5**, **phase 5 whole melt**, **phase five whole melt**, **whole melt phase 3**, and **whole melt phase 6**).\n* **Design & Oil:** Each Phase release introduces refined exotic genetics, sharper embossed holographic collector packaging, tighter silicone gasket seals, and improved ceramic coil resistance to vaporize thick live diamond sauce cleanly.",
     'desc'=>'', 'seo_title'=>'Whole Melt Phase 4, Phase 5 & Phase 6 Editions | 2G Collector Waves', 'seo_desc'=>'Whole Melt Phase 3, Phase 4, Phase 5 and Phase 6 2G collector editions with refined exotic genetics, embossed holographic packaging and upgraded ceramic coils.'],
    ['id'=>'whole-melt-candy-shop-wax-jars', 'name'=>'Limited Collabs & Bulk Concentrates (Candy Shop, Winter Wax Jars & Chrome Hearts Alert)',
     'short'=>'Candy Shop & Winter Wax Jars', 'edition'=>'EDITION 04', 'badge'=>'Limited Drops', 'badge_style'=>'candy', 'render'=>'jar',
     'status'=>'low', 'price'=>35, 'compare_price'=>0, 'price_note'=>'Candy Shop 2G · Wax Jar Ounce $240', 'breaks'=>[],
     'options_label'=>'Choose', 'options'=>['Candy Shop Rainbow Belts (Hybrid)', 'Candy Shop Blue Raz Slush (Sativa)', 'Candy Shop Cotton Candy Kush (Indica)', 'Candy Shop Sour Apple Rings (Hybrid)', 'Winter Edition Wax Jar Ounce (28G) = 240'],
     'cta'=>'Shop Limited Drops', 'featured'=>true, 'feature_big'=>false, 'hidden'=>false,
     'specs'=>"* **Whole Melt × Candy Shop (`whole melt candy shop` / `whole melts x candy shop`):** Sweet, high-terpene candy-hybrid flavor drops crafted for maximum aroma and smooth vapor density.\n* **Whole Melt Winter Edition Wax Jar Ounce (`whole melt winter edition wax jar ounce` / `whole melts wax`):** Full-ounce (28g) live resin badder and sugar wax jars curated for dab rig and e-rig enthusiasts seeking wholesale value.\n* **Chrome Hearts Whole Melt Alert (`chrome hearts whole melt`):** Searching for Chrome Hearts × Whole Melt vapes? High-fashion brand Chrome Hearts has never officially partnered with Whole Melt Extracts—read our authenticity breakdown on `/verify` and our dedicated blog to avoid unauthorized street-printed empty shells.",
     'desc'=>'', 'seo_title'=>'Whole Melt × Candy Shop & Winter Edition Wax Jar Ounce (28G)', 'seo_desc'=>'Whole Melt × Candy Shop 2G flavors and the full 28-gram Whole Melt Winter Edition Wax Jar Ounce of live resin badder and sugar wax for dab rigs and e-rigs.'],
  ],

  /* ---------------- featured flavors (homepage) ---------------- */
  'flavors' => [
    ['name'=>'Blueberry Muffin (Indica) × Lemon Cherry Gelato (Hybrid)', 'kind'=>'dual', 'featured'=>true, 'desc'=>'Warm baked blueberry pastry paired with sweet-tart cherry citrus gas.'],
    ['name'=>'Tropical Zkittlez (Sativa) × Mango Kush (Indica)', 'kind'=>'dual', 'featured'=>true, 'desc'=>'Bright island fruit candy for daytime energy with heavy mango relaxation for evening sessions.'],
    ['name'=>'Strawberry Cough (Sativa) × Granddaddy Purple (Indica)', 'kind'=>'dual', 'featured'=>true, 'desc'=>'Classic sweet berry uplift balanced by deep grape-berry sedation.'],
    ['name'=>'Candy Shop Rainbow Belts (Hybrid)', 'kind'=>'candy', 'featured'=>true, 'desc'=>'Punchy confectioner fruit-candy notes exclusive to the **Whole Melt × Candy Shop** series.'],
    ['name'=>'White Gummy (Sativa)', 'kind'=>'single', 'featured'=>true, 'desc'=>'Crisp pineapple gummy flavor delivering clean mental focus and zero throat harshness.'],
    ['name'=>'Pink Runtz (Hybrid)', 'kind'=>'single', 'featured'=>true, 'desc'=>'Creamy sweet candy aroma with balanced all-day euphoria.'],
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
