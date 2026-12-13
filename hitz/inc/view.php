<?php
/* Page layout for index.php: head, styles, header, page templates, footer, scripts. */
if(!defined('HZ_ROOT')) exit;
$f = $form;
$nic_warn = '<p class="warn"><b>WARNING:</b> This product contains nicotine. Nicotine is an addictive chemical.</p>';
$is_nic = ($page === 'dept' && $cat_key === 'nicotine') || ($page === 'product' && in_array('nicotine', $prod['cats'] ?? [], true));
$spec = ['prerender'=>[['where'=>['and'=>[
  ['href_matches'=>$BASE.'*'],
  ['not'=>['href_matches'=>[$BASE.'cart', $BASE.'checkout', $BASE.'order-received', $BASE.'admin.php', $BASE.'*\\?*', $BASE.'index.php*']]],
  ['not'=>['selector_matches'=>'[rel~=nofollow],[target]']],
]], 'eagerness'=>'moderate']]];
?><!DOCTYPE html>
<html lang="en-US">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= h($title) ?></title>
<?php if($desc !== ''): ?><meta name="description" content="<?= h($desc) ?>">
<?php endif; ?>
<meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1' ?>">
<?php if(!$noindex): ?>
<link rel="canonical" href="<?= h(abs_url($canon)) ?>">
<link rel="alternate" hreflang="en-US" href="<?= h(abs_url($canon)) ?>">
<link rel="alternate" hreflang="x-default" href="<?= h(abs_url($canon)) ?>">
<meta property="og:type" content="<?= $page === 'product' ? 'product' : ($page === 'post' ? 'article' : 'website') ?>">
<meta property="og:locale" content="en_US">
<meta property="og:site_name" content="<?= h($S['brand']) ?>">
<meta property="og:title" content="<?= h($title) ?>">
<?php if($desc !== ''): ?><meta property="og:description" content="<?= h($desc) ?>">
<?php endif; ?>
<meta property="og:url" content="<?= h(abs_url($canon)) ?>">
<?php if($share): ?><meta property="og:image" content="<?= h($share) ?>">
<?php endif; ?>
<?php if($page === 'post' && !empty($c['date'])): ?><meta property="article:published_time" content="<?= h($c['date']) ?>">
<meta property="article:modified_time" content="<?= h($c['modified'] ?? $c['date']) ?>">
<?php endif; ?>
<meta name="twitter:card" content="<?= $share ? 'summary_large_image' : 'summary' ?>">
<meta name="twitter:title" content="<?= h($title) ?>">
<?php if($desc !== ''): ?><meta name="twitter:description" content="<?= h($desc) ?>">
<?php endif; ?>
<?php endif; ?>
<?php if($page === 'home'): foreach(['google_verify'=>'google-site-verification', 'bing_verify'=>'msvalidate.01'] as $k=>$n) if(trim($S[$k]) !== ''): ?><meta name="<?= $n ?>" content="<?= h(trim($S[$k])) ?>">
<?php endif; endif; ?>
<meta name="theme-color" content="#000000">
<meta name="color-scheme" content="dark">
<meta name="format-detection" content="telephone=no">
<?php if($BUILTIN_LOGO): ?><link rel="icon" type="image/png" href="<?= h(asset('assets/favicon.png')) ?>"><link rel="apple-touch-icon" href="<?= h(asset('assets/apple-touch-icon.png')) ?>">
<?php elseif($logo): ?><link rel="icon" href="<?= h(asset($logo)) ?>"><link rel="apple-touch-icon" href="<?= h(asset($logo)) ?>">
<?php else: ?><link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%23000'/%3E%3Ctext x='32' y='45' font-family='Arial' font-weight='900' font-size='36' fill='%23d6a649' text-anchor='middle'%3EH%3C/text%3E%3C/svg%3E">
<?php endif; ?>
<?php foreach($schema as $sc): ?><script type="application/ld+json"><?= json_encode($sc, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
<script type="speculationrules"><?= json_encode($spec, JSON_UNESCAPED_SLASHES) ?></script>
<style>
@view-transition{navigation:auto}
::view-transition-old(root),::view-transition-new(root){animation-duration:.16s}
:root{
  --bg:#000;--s1:#0a0a0b;--s2:#111113;--s3:#18181b;--s4:#202024;
  --line:rgba(255,255,255,.075);--line2:rgba(255,255,255,.14);--line3:rgba(255,255,255,.24);
  --text:#f5f5f7;--muted:#a6a6ab;--dim:#6e6e73;
  --gold:#d6a649;--gold2:#f1cd7c;--goldbg:rgba(214,166,73,.08);
  --r:20px;--hd:68px;
  --font:-apple-system,BlinkMacSystemFont,"SF Pro Display","Segoe UI Variable","Segoe UI",Inter,Roboto,Helvetica,Arial,sans-serif;
  --ease:cubic-bezier(.2,.7,.2,1);
  --card:linear-gradient(180deg,#131315 0%,#0b0b0c 100%);
  --lift:inset 0 1px 0 rgba(255,255,255,.06),inset 0 0 0 1px var(--line),0 1px 2px rgba(0,0,0,.6),0 24px 48px -28px rgba(0,0,0,.9);
  --lift2:inset 0 1px 0 rgba(255,255,255,.09),inset 0 0 0 1px var(--line2),0 2px 4px rgba(0,0,0,.6),0 40px 80px -30px rgba(0,0,0,1);
}
*{box-sizing:border-box;margin:0;padding:0}
html{-webkit-text-size-adjust:100%;scroll-padding-top:calc(var(--hd) + 24px)}
body{background:var(--bg);color:var(--text);font-family:var(--font);font-size:16px;line-height:1.6;-webkit-font-smoothing:antialiased;overflow-x:hidden;text-rendering:optimizeLegibility}
a{color:inherit;text-decoration:none}
img{display:block;max-width:100%}
button,input,select,textarea{font:inherit;color:inherit}
button{cursor:pointer;background:none;border:0}
::selection{background:var(--gold);color:#000}
:focus-visible{outline:2px solid var(--gold);outline-offset:2px;border-radius:6px}
.skip{position:absolute;left:-9999px}.skip:focus{left:16px;top:12px;z-index:200;background:#fff;color:#000;padding:8px 14px;border-radius:8px}
.wrap{width:min(1240px,100% - 48px);margin-inline:auto}
h1,h2,h3,h4{font-weight:650;letter-spacing:-.03em;line-height:1.1;text-wrap:balance}
h1{font-size:clamp(2.1rem,4.4vw,3.7rem)}
h2{font-size:clamp(1.55rem,2.6vw,2.2rem)}
h3{font-size:1.12rem;letter-spacing:-.015em;line-height:1.3}
p{color:var(--muted)}
strong,b{color:var(--text);font-weight:600}
.label{font-size:.7rem;letter-spacing:.16em;text-transform:uppercase;color:var(--gold);font-weight:650}
.muted{color:var(--muted)}.sm{font-size:.86rem}
.sec{padding:96px 0}
.sec-sm{padding:56px 0}
.sec-head{display:flex;justify-content:space-between;align-items:flex-end;gap:24px;margin-bottom:32px}
.sec-head > div{display:flex;flex-direction:column;gap:10px;max-width:760px}
.sec-head p{font-size:.95rem}
.more{display:inline-flex;align-items:center;gap:8px;font-size:.9rem;color:var(--muted);white-space:nowrap;transition:color .2s}
.more:hover{color:var(--text)}

/* buttons */
.btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;height:48px;padding:0 24px;border-radius:999px;font-size:.93rem;font-weight:550;letter-spacing:-.01em;white-space:nowrap;
  background:linear-gradient(180deg,#fff,#e4e4e7);color:#000;transition:transform .2s var(--ease),box-shadow .2s;box-shadow:inset 0 1px 0 #fff,0 1px 2px rgba(0,0,0,.5),0 10px 24px -12px rgba(255,255,255,.35)}
.btn:hover{transform:translateY(-1px);box-shadow:inset 0 1px 0 #fff,0 2px 4px rgba(0,0,0,.5),0 16px 30px -12px rgba(255,255,255,.45)}
.btn:active{transform:translateY(0)}
.btn-gold{background:linear-gradient(180deg,var(--gold2),var(--gold));box-shadow:inset 0 1px 0 rgba(255,255,255,.5),0 10px 24px -12px rgba(214,166,73,.6)}
.btn-line{background:rgba(255,255,255,.02);color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.btn-line:hover{background:rgba(255,255,255,.06);box-shadow:inset 0 0 0 1px var(--line3)}
.btn-sm{height:36px;padding:0 15px;font-size:.82rem}
.btn-wide{width:100%}
.btn[disabled]{opacity:.4;pointer-events:none}
.arr{width:16px;height:16px;flex:none;transition:transform .25s var(--ease)}
a:hover .arr,.btn:hover .arr{transform:translateX(3px)}

/* announcement + header */
.ann{background:linear-gradient(90deg,#0d0b06,#18130a 50%,#0d0b06);border-bottom:1px solid rgba(214,166,73,.18);font-size:.72rem;letter-spacing:.09em;font-weight:600;color:var(--gold2);text-align:center;padding:9px 16px;line-height:1.4}
.top{position:sticky;top:0;z-index:50;background:rgba(0,0,0,.82);backdrop-filter:saturate(170%) blur(20px);-webkit-backdrop-filter:saturate(170%) blur(20px);border-bottom:1px solid var(--line);view-transition-name:top}
.nav{position:relative;height:var(--hd);display:flex;align-items:center;justify-content:space-between;gap:20px}
.brand{display:flex;align-items:center;gap:11px;font-weight:800;font-size:1.25rem;letter-spacing:-.05em;flex:none}
.brand img{height:52px;width:52px;object-fit:contain;mix-blend-mode:lighten;transition:transform .4s var(--ease)}
.brand:hover img{transform:rotate(-6deg) scale(1.06)}
.foot .brand img{height:64px;width:64px}
.ph-tile img,.card3d.emb img,.age-card img,.mcard-logo{mix-blend-mode:lighten}
.brand .bt{display:flex;flex-direction:column;gap:4px;line-height:1}
.brand small{display:block;font-size:.56rem;font-weight:650;letter-spacing:.2em;color:var(--gold);text-transform:uppercase;line-height:1}
.menu{display:flex;gap:2px;list-style:none;align-items:center}
.menu > li > a,.dd-btn{display:flex;align-items:center;gap:7px;height:38px;padding:0 13px;font-size:.87rem;font-weight:500;color:var(--muted);border-radius:10px;transition:color .15s,background .15s}
.menu > li > a:hover,.dd-btn:hover,.menu > li > a[aria-current],.dd-btn.on,.dd.open .dd-btn{color:var(--text)}
.dd-btn.on::after,.menu > li > a[aria-current]::after{content:"";position:absolute;left:13px;right:13px;bottom:-15px;height:2px;border-radius:2px;background:var(--gold)}
.menu > li{position:static}.menu > li > a,.dd-btn{position:relative}
.chev{width:9px;height:9px;transition:transform .25s var(--ease)}
.dd.open .chev{transform:rotate(180deg)}
.mega{position:absolute;left:0;right:0;top:100%;padding-top:10px;opacity:0;visibility:hidden;transform:translateY(-6px);transition:opacity .18s,transform .22s var(--ease),visibility .18s;z-index:60}
.dd.open .mega{opacity:1;visibility:visible;transform:none}
@media (hover:hover) and (min-width:1081px){.dd:hover .mega{opacity:1;visibility:visible;transform:none;transition-delay:.06s}.dd:hover .chev{transform:rotate(180deg)}.dd:hover .dd-btn{color:var(--text)}}
.mega-in{background:#0c0c0e;border-radius:22px;box-shadow:var(--lift2);padding:26px;display:grid;gap:28px}
.mega-shop{grid-template-columns:1fr 300px}
.mega-guides{grid-template-columns:1fr 280px}
.mega-help{grid-template-columns:1fr 1fr 300px}
.mega h4{font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dim);font-weight:650;margin:0 0 10px 12px}
.mlist{list-style:none;display:grid;gap:2px}
.mlist.c2{grid-template-columns:1fr 1fr}.mlist.c3{grid-template-columns:repeat(3,1fr)}
.mlist a{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:10px 12px;border-radius:12px;font-size:.89rem;color:var(--muted);transition:background .15s,color .15s;line-height:1.3}
.mlist a:hover,.mlist a[aria-current]{background:rgba(255,255,255,.055);color:var(--text)}
.mlist a small{font-size:.72rem;color:var(--dim);flex:none;font-variant-numeric:tabular-nums;padding:2px 8px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line)}
.mcard{border-radius:16px;padding:20px;background:radial-gradient(120% 90% at 100% 0%,rgba(214,166,73,.13),transparent 55%),var(--card);box-shadow:var(--lift);display:flex;flex-direction:column;gap:12px}
.mcard h3{font-size:1.02rem}
.mcard p{font-size:.84rem;line-height:1.5}
.mcard .btn{align-self:flex-start}
.msearch{display:flex;height:42px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2);background:var(--s1);overflow:hidden}
.msearch input{flex:1;min-width:0;background:none;border:0;outline:none;padding:0 16px;font-size:.88rem}
.msearch button{width:44px;display:grid;place-items:center;color:var(--muted)}
.msearch button:hover{color:var(--text)}
.msearch svg{width:16px;height:16px}
.mfoot{grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;gap:16px;padding:14px 12px 0;border-top:1px solid var(--line);font-size:.82rem;color:var(--dim)}
.mfoot a{color:var(--text);display:inline-flex;gap:8px;align-items:center}
.tools{display:flex;align-items:center;gap:8px}
.cart-link{display:flex;align-items:center;gap:8px;height:38px;padding:0 15px;border-radius:999px;font-size:.85rem;box-shadow:inset 0 0 0 1px var(--line2);background:rgba(255,255,255,.02);transition:box-shadow .2s,background .2s}
.cart-link:hover{box-shadow:inset 0 0 0 1px var(--line3);background:rgba(255,255,255,.05)}
.cart-link svg{width:16px;height:16px}
.cart-link b{min-width:20px;height:20px;padding:0 6px;border-radius:999px;background:var(--gold);color:#000;font-size:.72rem;display:grid;place-items:center}
.burger{display:none;width:40px;height:40px;place-items:center;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2)}
.burger svg{width:17px;height:17px}
.flash{padding:13px 0;font-size:.9rem;border-bottom:1px solid var(--line);background:#07130b;color:#b9f0c6}
.flash.err{background:#170807;color:#ffb4ab}

/* imagery + 3D surfaces */
[data-tilt]{transform:perspective(1000px) rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg)) translateZ(0);transform-style:preserve-3d;transition:transform .5s var(--ease),box-shadow .4s}
.pimg{position:relative;aspect-ratio:1/1;border-radius:14px;overflow:hidden;background:radial-gradient(120% 90% at 50% 12%,#1e1e21 0%,#0b0b0c 72%);box-shadow:inset 0 0 0 1px var(--line)}
.pimg .im{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:opacity .45s,transform .9s var(--ease)}
.pimg .im2{opacity:0}
[data-tilt]:hover .pimg .im{transform:scale(1.04)}
[data-tilt]:hover .pimg .im2{opacity:1}
.glare{position:absolute;inset:0;pointer-events:none;background:radial-gradient(60% 50% at var(--gx,50%) var(--gy,0%),rgba(255,255,255,.13),transparent 60%);opacity:0;transition:opacity .35s}
[data-tilt]:hover .glare{opacity:1}
.ph-tile{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:10px}
.ph-tile img{width:44%;height:44%;object-fit:contain;opacity:.9}
.ph-tile b{font-size:clamp(1.5rem,2.6vw,2.2rem);font-weight:900;letter-spacing:-.06em;background:linear-gradient(180deg,var(--gold2),var(--gold) 60%,#9c7426);-webkit-background-clip:text;background-clip:text;color:transparent}
.ph-tile small{font-size:.62rem;letter-spacing:.24em;text-transform:uppercase;color:var(--dim);font-weight:650;text-align:center;padding:0 10px}

/* page header */
.ph{position:relative;padding:56px 0 48px;overflow:hidden;background:radial-gradient(55% 90% at 88% -10%,rgba(214,166,73,.10),transparent 60%),radial-gradient(40% 60% at 0% 0%,rgba(255,255,255,.035),transparent 70%)}
.ph::after{content:"";position:absolute;left:0;right:0;bottom:0;height:1px;background:linear-gradient(90deg,transparent,var(--line2),transparent)}
.ph-grid{display:grid;grid-template-columns:minmax(0,1fr);gap:48px;align-items:center}
.ph-split .ph-grid{grid-template-columns:minmax(0,1.1fr) minmax(0,.9fr)}
.ph-in{display:flex;flex-direction:column;gap:20px;max-width:880px;position:relative;z-index:2}
.ph h1 .t2{display:block;margin-top:12px;font-size:.5em;color:var(--muted);font-weight:500;letter-spacing:-.02em;line-height:1.3}
.crumbs{display:flex;flex-wrap:wrap;gap:8px;font-size:.78rem;color:var(--dim)}
.crumbs a:hover{color:var(--text)}
.meta{display:flex;flex-wrap:wrap;gap:8px 16px;font-size:.82rem;color:var(--dim);align-items:center}
.meta .label{font-size:.66rem}
.qa{position:relative;padding:20px 22px 20px 24px;border-radius:16px;background:linear-gradient(180deg,rgba(214,166,73,.07),rgba(214,166,73,.02));box-shadow:inset 0 0 0 1px rgba(214,166,73,.22),0 20px 40px -30px rgba(0,0,0,1);display:flex;flex-direction:column;gap:8px}
.qa::before{content:"";position:absolute;left:0;top:18px;bottom:18px;width:3px;border-radius:0 3px 3px 0;background:linear-gradient(180deg,var(--gold2),var(--gold))}
.qa-q{color:var(--text);font-weight:600;font-size:.98rem;line-height:1.4}
.qa p:not(.qa-q){font-size:.94rem;line-height:1.65}
.intro p{font-size:1.02rem;line-height:1.7;max-width:74ch}
.intro p+p{margin-top:12px}
.intro a,.qa a{color:var(--text);text-decoration:underline;text-decoration-color:rgba(214,166,73,.5);text-underline-offset:3px}
.ctas{display:flex;gap:10px;flex-wrap:wrap}
.kpis{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:28px}
.kpi{padding:22px 22px 20px;border-radius:18px;background:var(--card);box-shadow:var(--lift);display:flex;flex-direction:column;gap:6px}
.kpi b{font-size:1.06rem;letter-spacing:-.02em;line-height:1.25;background:linear-gradient(180deg,#fff,#cfcfd4);-webkit-background-clip:text;background-clip:text;color:transparent}
.kpi span{font-size:.82rem;color:var(--muted);line-height:1.45}
.kpi:hover{box-shadow:var(--lift2)}

/* home hero stage */
.stage{position:relative;height:540px;perspective:1600px;display:grid;place-items:center}
.stage::before{content:"";position:absolute;inset:4% 2% 0;background:radial-gradient(50% 45% at 50% 50%,rgba(214,166,73,.14),transparent 70%);pointer-events:none}
.stage-in{position:relative;width:min(320px,62%);aspect-ratio:4/5;transform-style:preserve-3d;transform:rotateX(var(--rx,0deg)) rotateY(var(--ry,0deg));transition:transform .9s var(--ease)}
.card3d{position:absolute;inset:0;border-radius:26px;overflow:hidden;background:#0d0d0e;box-shadow:inset 0 0 0 1px var(--line2),0 50px 80px -30px rgba(0,0,0,1);animation:float 7s ease-in-out infinite}
.card3d img{width:100%;height:100%;object-fit:cover}
.card3d:nth-child(1){transform:translateZ(60px);z-index:3}
.card3d:nth-child(2){transform:translate3d(-32%,4%,-60px) rotateY(24deg) rotateZ(-6deg);animation-delay:-2.3s;filter:brightness(.62)}
.card3d:nth-child(3){transform:translate3d(32%,6%,-60px) rotateY(-24deg) rotateZ(6deg);animation-delay:-4.6s;filter:brightness(.62)}
.card3d.emb{display:flex;flex-direction:column;align-items:center;justify-content:center;gap:14px;background:radial-gradient(90% 70% at 50% 25%,#202024,#09090a 75%)}
.card3d.emb img{width:72%;height:auto;object-fit:contain}
.card3d.emb b{font-size:4.6rem;font-weight:900;letter-spacing:-.07em;line-height:1;background:linear-gradient(180deg,var(--gold2),var(--gold) 55%,#8b6620);-webkit-background-clip:text;background-clip:text;color:transparent}
.card3d.emb small{font-size:.66rem;letter-spacing:.3em;text-transform:uppercase;color:var(--dim);font-weight:650}
.card3d.emb.sm b{font-size:2.6rem}
@keyframes float{0%,100%{translate:0 -8px}50%{translate:0 8px}}
.stage .floor{position:absolute;left:50%;bottom:3%;width:60%;height:40px;transform:translateX(-50%);background:radial-gradient(closest-side,rgba(0,0,0,.95),transparent);filter:blur(6px)}

/* cards + grids */
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}
.pcard{display:flex;flex-direction:column;padding:10px;border-radius:var(--r);background:var(--card);box-shadow:var(--lift)}
.pcard:hover{box-shadow:var(--lift2)}
.pcard-link{display:flex;flex-direction:column;flex:1}
.badge{position:absolute;top:12px;left:12px;font-size:.7rem;padding:4px 10px;border-radius:999px;background:rgba(0,0,0,.72);box-shadow:inset 0 0 0 1px var(--line2);backdrop-filter:blur(8px)}
.pcard-body{padding:14px 8px 0;display:flex;flex-direction:column;gap:3px}
.pcard-body h3{font-size:.96rem}
.pcard-body p{font-size:.8rem;color:var(--dim)}
.pcard-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;padding:14px 8px 6px;margin-top:auto}
.price{font-weight:650;font-size:1rem;letter-spacing:-.01em;font-variant-numeric:tabular-nums}
.bgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.bcard{display:flex;flex-direction:column;gap:12px;padding:26px 26px 24px;border-radius:var(--r);background:radial-gradient(100% 60% at 100% 0%,rgba(214,166,73,.07),transparent 60%),var(--card);box-shadow:var(--lift);min-height:260px}
.bcard:hover{box-shadow:var(--lift2)}
.bcard h3{font-size:1.06rem;line-height:1.35}
.bcard p{font-size:.87rem;line-height:1.55;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
.bcard .go{margin-top:auto;display:flex;align-items:center;gap:8px;font-size:.86rem;font-weight:550}
.shelf + .shelf{padding-top:0}
.filters{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-bottom:28px}
.chip{height:36px;padding:0 15px;display:inline-flex;align-items:center;gap:8px;border-radius:999px;font-size:.84rem;color:var(--muted);box-shadow:inset 0 0 0 1px var(--line);transition:all .18s;white-space:nowrap}
.chip small{font-size:.72rem;color:var(--dim)}
.chip:hover{color:var(--text);box-shadow:inset 0 0 0 1px var(--line2)}
.chip[aria-current]{background:#f5f5f7;color:#000;box-shadow:none}
.chip[aria-current] small{color:#555}
.filters .msearch{margin-left:auto;width:min(320px,100%)}

/* long copy */
.doc{display:grid;grid-template-columns:250px minmax(0,1fr);gap:48px;align-items:start;padding:56px 0 40px}
.toc{position:sticky;top:calc(var(--hd) + 24px);max-height:calc(100vh - var(--hd) - 48px);overflow:auto}
.toc summary{list-style:none;cursor:pointer;font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dim);font-weight:650;padding:0 0 12px 14px}
.toc summary::-webkit-details-marker{display:none}
.toc ol{list-style:none;display:flex;flex-direction:column;gap:2px;border-left:1px solid var(--line)}
.toc a{display:block;padding:7px 14px;margin-left:-1px;border-left:1px solid transparent;font-size:.83rem;line-height:1.4;color:var(--dim);transition:color .15s,border-color .15s}
.toc a:hover{color:var(--text)}
.toc a[aria-current]{color:var(--text);border-left-color:var(--gold)}
.prose{display:flex;flex-direction:column;gap:16px;min-width:0}
.prose.solo{padding:56px 0 40px;max-width:980px;margin-inline:auto}
.blk{padding:36px clamp(20px,3.4vw,44px) 38px;border-radius:24px;background:var(--card);box-shadow:var(--lift);display:flex;flex-direction:column;gap:16px;min-width:0}
.prose h2{font-size:clamp(1.35rem,2.1vw,1.8rem);line-height:1.2;padding-bottom:6px}
.prose h3{font-size:1.08rem;margin-top:10px;color:var(--text)}
.prose p,.prose li{font-size:.98rem;line-height:1.75;color:var(--muted);max-width:80ch}
.prose ul,.prose ol{padding-left:22px;display:flex;flex-direction:column;gap:8px}
.prose ul ul,.prose ol ul,.prose ul ol{margin-top:8px}
.prose li::marker{color:var(--gold)}
.prose a{color:var(--text);text-decoration:underline;text-decoration-color:rgba(214,166,73,.55);text-underline-offset:3px;transition:text-decoration-color .15s}
.prose a:hover{text-decoration-color:var(--gold2)}
.prose code{font-family:inherit;font-weight:600;color:var(--gold2)}
.prose code a{color:var(--gold2)}
.prose blockquote{padding:16px 20px;border-radius:14px;background:var(--goldbg);box-shadow:inset 0 0 0 1px rgba(214,166,73,.2)}
.tbl{overflow-x:auto;border-radius:16px;box-shadow:inset 0 0 0 1px var(--line);background:#070708;-webkit-overflow-scrolling:touch}
.tbl table{width:100%;border-collapse:collapse;min-width:620px;font-size:.86rem}
.tbl th{text-align:left;font-size:.68rem;letter-spacing:.1em;text-transform:uppercase;color:var(--dim);font-weight:650;padding:14px 16px;background:#101012;border-bottom:1px solid var(--line2);white-space:nowrap}
.tbl td{padding:13px 16px;border-bottom:1px solid var(--line);color:var(--muted);vertical-align:top;line-height:1.5}
.tbl tr:last-child td{border-bottom:0}
.tbl tbody tr:hover td{background:rgba(255,255,255,.02)}
.tbl td:first-child{color:var(--text)}
.tbl a{white-space:nowrap}

/* product page */
.pd{display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,.95fr);gap:56px;align-items:start;padding:28px 0 72px}
.gal{position:sticky;top:calc(var(--hd) + 20px);display:flex;flex-direction:column;gap:12px;perspective:1400px}
.gal .pimg{border-radius:26px}
.gal-main{border-radius:26px;box-shadow:var(--lift2)}
.thumbs{display:flex;gap:10px;flex-wrap:wrap}
.thumbs button{width:72px;height:72px;border-radius:12px;overflow:hidden;background:var(--s1);box-shadow:inset 0 0 0 1px var(--line);opacity:.55;transition:opacity .2s,box-shadow .2s}
.thumbs button img{width:100%;height:100%;object-fit:cover}
.thumbs button:hover{opacity:.85}
.thumbs button[aria-current]{opacity:1;box-shadow:inset 0 0 0 1.5px var(--gold)}
.pd-info{display:flex;flex-direction:column;gap:20px}
.pd-info h1{font-size:clamp(1.9rem,3.2vw,2.7rem)}
.pd-info .desc{white-space:pre-line;font-size:.98rem;line-height:1.7}
.pd-price{font-size:1.7rem;font-weight:650;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.tags{display:flex;gap:8px;flex-wrap:wrap}
.tag{font-size:.74rem;padding:5px 12px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2);color:var(--muted)}
.buybox{padding:22px;border-radius:20px;background:var(--card);box-shadow:var(--lift);display:flex;flex-direction:column;gap:16px}
.buy{display:flex;gap:12px;align-items:center;flex-wrap:wrap}
.buy .btn{flex:1;min-width:180px}
.qty{display:inline-flex;align-items:center;height:48px;border-radius:999px;box-shadow:inset 0 0 0 1px var(--line2);background:var(--s1)}
.qty button{width:42px;height:100%;font-size:1.15rem;color:var(--muted)}
.qty button:hover{color:var(--text)}
.qty input{width:42px;text-align:center;background:none;border:0;outline:none;font-weight:600;-moz-appearance:textfield}
.qty input::-webkit-inner-spin-button{-webkit-appearance:none}
.perks{list-style:none;display:grid;grid-template-columns:1fr 1fr;gap:10px}
.perks li{display:flex;gap:10px;align-items:flex-start;font-size:.84rem;color:var(--muted);line-height:1.45}
.perks svg{width:16px;height:16px;flex:none;stroke:var(--gold);margin-top:2px}
.warn{padding:14px 18px;border-radius:12px;border:2px solid #fff;color:#fff;font-size:.92rem;font-weight:500;background:#000}

/* forms / cart / checkout */
.fs{border:0;padding:0 0 30px;margin-bottom:30px;border-bottom:1px solid var(--line);display:flex;flex-direction:column;gap:14px}
.fs legend{font-size:1.12rem;font-weight:650;letter-spacing:-.02em;margin-bottom:16px}
.two{display:grid;grid-template-columns:1fr 1fr;gap:14px}
.three{display:grid;grid-template-columns:2fr 1.2fr 1fr;gap:14px}
.fld{display:flex;flex-direction:column;gap:7px}
.fld label{font-size:.79rem;color:var(--muted)}
.fld label i{font-style:normal;color:var(--gold)}
.fld input,.fld select,.fld textarea{height:50px;padding:0 16px;background:var(--s1);border:1px solid var(--line2);border-radius:12px;outline:none;transition:border-color .2s,box-shadow .2s;font-size:.95rem;width:100%}
.fld select{appearance:none;-webkit-appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%23a1a1a6' stroke-width='1.5'%3E%3Cpath d='m1 1.5 5 5 5-5'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center;padding-right:40px}
.fld textarea{height:auto;min-height:130px;padding:14px 16px;resize:vertical}
.fld input:focus,.fld select:focus,.fld textarea:focus{border-color:var(--gold);box-shadow:0 0 0 4px rgba(214,166,73,.12)}
.opts{display:flex;flex-direction:column;gap:10px}
.opt{display:flex;align-items:center;gap:14px;padding:15px 18px;border-radius:14px;border:1px solid var(--line2);cursor:pointer;transition:border-color .2s,background .2s;background:var(--s1)}
.opt:has(input:checked){border-color:var(--gold);background:rgba(214,166,73,.06)}
.opt input{accent-color:var(--gold);width:18px;height:18px;flex:none}
.opt .t{flex:1;display:flex;flex-direction:column;line-height:1.35}
.opt .t small{color:var(--dim);font-size:.8rem}
.opt .pr{font-weight:600;font-size:.9rem;white-space:nowrap}
.disc{font-size:.68rem;font-weight:700;letter-spacing:.06em;padding:3px 8px;border-radius:999px;background:var(--gold);color:#000;white-space:nowrap}
.check{display:flex;gap:12px;align-items:flex-start;font-size:.9rem;color:var(--muted);cursor:pointer}
.check input{accent-color:var(--gold);width:18px;height:18px;margin-top:2px;flex:none}
.check a{color:var(--text);text-decoration:underline;text-underline-offset:3px}
.note{font-size:.86rem;color:var(--muted);padding:15px 18px;border-radius:12px;background:var(--s1);border:1px solid var(--line);line-height:1.55}
.errs{padding:18px 22px;border-radius:14px;border:1px solid rgba(255,140,120,.35);background:rgba(255,90,60,.06);margin-bottom:30px;font-size:.92rem}
.errs ul{margin:8px 0 0 18px;color:#ffb4ab}
.hp{position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden}
.co{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:56px;align-items:start;padding:40px 0 96px}
.summary{position:sticky;top:calc(var(--hd) + 24px);padding:26px;border-radius:var(--r);background:var(--card);box-shadow:var(--lift2)}
.summary h2{font-size:1.12rem;letter-spacing:-.02em;margin-bottom:14px}
.sl{display:flex;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid var(--line);font-size:.9rem;font-variant-numeric:tabular-nums}
.sl small{display:block;color:var(--dim);font-size:.79rem}
.sl .m{color:var(--muted)}
.sl.gold span:last-child{color:var(--gold2)}
.tot{display:flex;justify-content:space-between;padding-top:16px;font-size:1.22rem;font-weight:650;letter-spacing:-.02em;font-variant-numeric:tabular-nums}
.bar{display:flex;flex-direction:column;gap:8px;font-size:.84rem;color:var(--muted)}
.bar i{display:block;height:6px;border-radius:999px;background:var(--s3);overflow:hidden;box-shadow:inset 0 0 0 1px var(--line)}
.bar i::before{content:"";display:block;height:100%;width:var(--p,0%);border-radius:inherit;background:linear-gradient(90deg,var(--gold),var(--gold2));transition:width .4s var(--ease)}
.bar.ok{color:#b9f0c6}
.cart-table{width:100%;border-collapse:collapse}
.cart-table td{padding:20px 0;border-bottom:1px solid var(--line);vertical-align:middle}
.cart-table tr:first-child td{border-top:1px solid var(--line)}
.thumb{width:92px}
.thumb .pimg{width:76px;border-radius:12px}
.thumb .ph-tile b{font-size:1rem}.thumb .ph-tile small{display:none}
.cart-table .nm{font-weight:550;padding-right:16px}
.cart-table .nm small{display:block;color:var(--dim);font-size:.8rem;font-weight:400}
.cart-table .r{text-align:right;white-space:nowrap;font-variant-numeric:tabular-nums}
.cart-table .qty{height:40px}
.cart-table .qty button{width:36px}
.rm{font-size:.78rem;color:var(--dim);text-decoration:underline;text-underline-offset:3px;margin-top:6px}
.rm:hover{color:var(--text)}
.cart-grid{display:grid;grid-template-columns:minmax(0,1.3fr) minmax(0,.7fr);gap:48px;align-items:start;padding:36px 0 96px}
.sumbox{display:flex;flex-direction:column;gap:14px}
.empty{padding:40px 0 100px;display:flex;flex-direction:column;align-items:flex-start;gap:18px}
.pay{padding:22px 24px;border-radius:var(--r);background:var(--goldbg);box-shadow:inset 0 0 0 1px rgba(214,166,73,.32);display:flex;flex-direction:column;gap:10px}
.pay h2{font-size:1.08rem;letter-spacing:-.02em}
.pay pre{font-family:inherit;white-space:pre-wrap;color:var(--text);font-size:.95rem;line-height:1.6}
.done{max-width:760px;padding:64px 0 110px;display:flex;flex-direction:column;gap:22px}
.ref{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:1rem;padding:5px 11px;border-radius:8px;background:var(--s2);box-shadow:inset 0 0 0 1px var(--line2);color:var(--gold2)}
.contact{display:grid;grid-template-columns:minmax(0,1.2fr) minmax(0,.8fr);gap:40px;align-items:start;padding:48px 0 8px}
.cform{padding:30px;border-radius:24px;background:var(--card);box-shadow:var(--lift2);display:flex;flex-direction:column;gap:14px}
.cform h2{font-size:1.3rem}
.chan{display:flex;flex-direction:column;gap:12px}
.ch{padding:20px 22px;border-radius:18px;background:var(--card);box-shadow:var(--lift);display:flex;flex-direction:column;gap:4px}
.ch span{font-size:.76rem;color:var(--dim);letter-spacing:.04em}
.ch a,.ch b{font-size:1rem;font-weight:550}
.ch a:hover{color:var(--gold2)}

/* footer */
.foot{border-top:1px solid var(--line);padding:64px 0 32px;margin-top:40px;background:linear-gradient(180deg,#050506,#000)}
.foot-grid{display:grid;grid-template-columns:1.4fr 1fr 1.3fr 1fr 1fr;gap:36px}
.foot-grid > div > p{font-size:.86rem;max-width:34ch;margin-top:16px;line-height:1.6}
.foot h4{font-size:.68rem;letter-spacing:.16em;text-transform:uppercase;color:var(--dim);font-weight:650;margin-bottom:14px}
.foot ul{list-style:none;display:flex;flex-direction:column;gap:9px}
.foot ul a{font-size:.86rem;color:var(--muted);line-height:1.35;display:inline-block}
.foot ul a:hover{color:var(--text)}
.legal{margin-top:52px;padding-top:22px;border-top:1px solid var(--line);display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap;font-size:.78rem;color:var(--dim)}

/* age gate */
.age{position:fixed;inset:0;z-index:100;display:grid;place-items:center;padding:24px;background:rgba(0,0,0,.86);backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px)}
.age[hidden]{display:none}
.age-card{width:min(420px,100%);padding:40px 34px;border-radius:26px;background:var(--card);box-shadow:var(--lift2);text-align:center;display:flex;flex-direction:column;align-items:center;gap:16px}
.age-card img{width:150px;height:150px;object-fit:contain}
.age-card .word{font-weight:800;font-size:1.6rem;letter-spacing:-.05em}
.age-card h2{font-size:1.55rem}
.age-card .ctas{justify-content:center}

@media (max-width:1180px){
  .menu > li > a,.dd-btn{padding:0 10px;font-size:.84rem}
  .foot-grid{grid-template-columns:1fr 1fr 1fr}
  .foot-grid > div:first-child{grid-column:1/-1}
}
@media (max-width:1080px){
  .burger{display:grid}
  .menu{display:none}
  .menu.open{display:flex;flex-direction:column;align-items:stretch;gap:0;position:absolute;top:var(--hd);left:-24px;right:-24px;height:calc(100dvh - var(--hd));overflow:auto;padding:8px 24px 40px;background:#000;border-top:1px solid var(--line)}
  .menu.open > li{border-bottom:1px solid var(--line)}
  .menu.open > li > a,.menu.open .dd-btn{height:56px;padding:0;font-size:1.02rem;color:var(--text);width:100%;justify-content:space-between}
  .menu.open .dd-btn.on::after,.menu.open > li > a[aria-current]::after{display:none}
  .menu.open .mega{position:static;opacity:1;visibility:visible;transform:none;padding:0 0 16px;display:none}
  .menu.open .dd.open .mega{display:block}
  .menu.open .mega-in{grid-template-columns:1fr;padding:0;background:none;box-shadow:none;gap:18px}
  .menu.open .mlist.c2,.menu.open .mlist.c3{grid-template-columns:1fr}
  .menu.open .mlist a{padding:10px 0}
  .menu.open .mega h4{margin-left:0}
  .menu.open .mfoot{padding:14px 0 0}
  .ph-split .ph-grid,.pd,.co,.contact,.cart-grid{grid-template-columns:minmax(0,1fr)}
  .stage{height:440px}
  .grid{grid-template-columns:repeat(3,1fr)}
  .bgrid{grid-template-columns:1fr 1fr}
  .kpis{grid-template-columns:1fr 1fr}
  .gal,.summary{position:static}
  .doc{grid-template-columns:minmax(0,1fr);gap:20px;padding-top:36px}
  .toc{position:static;max-height:none;padding:16px 18px;border-radius:16px;background:var(--card);box-shadow:var(--lift)}
  .toc summary{padding:0}
  .toc details[open] summary{padding-bottom:12px}
}
@media (max-width:640px){
  .wrap{width:min(1240px,100% - 32px)}
  .menu.open{left:-16px;right:-16px;padding:8px 16px 40px}
  .sec{padding:64px 0}
  .ann{font-size:.6rem;letter-spacing:.05em;padding:7px 12px}
  .ph{padding:36px 0 34px}
  .brand small{display:none}
  .brand img{height:44px;width:44px}
  .stage{height:340px}
  .grid{grid-template-columns:repeat(2,1fr);gap:10px}
  .bgrid{grid-template-columns:1fr}
  .pcard{padding:6px;border-radius:16px}
  .pcard-body{padding:12px 6px 0}
  .pcard-foot{flex-direction:column;align-items:stretch;gap:10px;padding:12px 6px 6px}
  .pcard-foot .btn,.pcard-foot form{width:100%}
  .sec-head{flex-direction:column;align-items:flex-start;gap:12px}
  .kpis{gap:10px}
  .kpi{padding:16px}
  .kpi b{font-size:.95rem}
  .two,.three{grid-template-columns:1fr}
  .perks{grid-template-columns:1fr}
  .cart-table .thumb{display:none}
  .blk{border-radius:18px}
  .filters .msearch{margin-left:0;width:100%}
  .foot-grid{grid-template-columns:1fr 1fr}
  .cform{padding:22px}
}
@media (prefers-reduced-motion:reduce){
  .card3d{animation:none}
  [data-tilt]{transform:none!important}
  ::view-transition-old(root),::view-transition-new(root){animation:none}
}
</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<?php if(!$age_ok): ?>
<div class="age" id="age" role="dialog" aria-modal="true" aria-labelledby="ageTitle">
  <div class="age-card">
    <?php if($logo): ?><img src="<?= h(asset($logo)) ?>" alt="Hitz"><?php else: ?><span class="word">HITZ</span><?php endif; ?>
    <h2 id="ageTitle">Are you 21 or older?</h2>
    <p>You must be 21 years of age or older to enter this site.</p>
    <div class="ctas"><button class="btn" id="ageYes" type="button">Yes, I am 21+</button><a class="btn btn-line" href="https://www.google.com" rel="nofollow">No</a></div>
  </div>
</div>
<script>(function(){function c(){if(document.cookie.indexOf('hitz21=1')>-1){var a=document.getElementById('age');if(a)a.hidden=true}}c();document.addEventListener('prerenderingchange',c);addEventListener('pageshow',c)})()</script>
<?php endif; ?>
<?php if(trim($S['announcement'] ?? '') !== ''): ?><div class="ann"><?= h($S['announcement']) ?></div><?php endif; ?>
<header class="top">
  <div class="wrap nav">
    <a class="brand" href="<?= h(url()) ?>" aria-label="<?= h($S['brand']) ?> home"><?php if($logo): ?><img src="<?= h(asset($logo_sm)) ?>" alt="" width="52" height="52"><?php endif; ?><span class="bt">HITZ<small>hitzdisposable.online</small></span></a>
    <nav aria-label="Main">
      <ul class="menu" id="menu">
        <li class="dd">
          <button class="dd-btn<?= $in_shop ? ' on' : '' ?>" type="button" aria-expanded="false" aria-controls="mShop">Shop <?= chev() ?></button>
          <div class="mega" id="mShop"><div class="mega-in mega-shop">
            <div><h4>Departments</h4><ul class="mlist c2">
              <?php foreach($menu_cats as $k=>$x): ?><li><a href="<?= h(url($x['slug'])) ?>"<?= $cat_key === $k ? ' aria-current="page"' : '' ?>><?= h($x['name']) ?><?php if($counts[$k]): ?><small><?= $counts[$k] ?></small><?php endif; ?></a></li>
              <?php endforeach; ?>
            </ul></div>
            <div class="mcard">
              <span class="label">Full catalog</span>
              <h3>Shop All Hitz Products</h3>
              <form class="msearch" action="<?= h(url('shop')) ?>" method="get" role="search"><?php if(empty($S['pretty_urls'])): ?><input type="hidden" name="r" value="shop"><?php endif; ?><input type="search" name="q" placeholder="Search Gen 8, Emerald, carts…" aria-label="Search products"><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button></form>
              <a class="btn btn-sm" href="<?= h(url('shop')) ?>">Shop All <?= arrow() ?></a>
            </div>
            <div class="mfoot"><a href="<?= h(url('wholesale')) ?>">Buying 10+ units? Wholesale masterboxes <?= arrow() ?></a><a href="<?= h(url('verify')) ?>">Verify authenticity <?= arrow() ?></a></div>
          </div></div>
        </li>
        <li><a href="<?= h(url('hitz-2g-disposables')) ?>"<?= $path === 'hitz-2g-disposables' ? ' aria-current="page"' : '' ?>>2G Disposables</a></li>
        <li><a href="<?= h(url('wholesale')) ?>"<?= $path === 'wholesale' ? ' aria-current="page"' : '' ?>>Wholesale</a></li>
        <li class="dd">
          <button class="dd-btn<?= $in_blog ? ' on' : '' ?>" type="button" aria-expanded="false" aria-controls="mGuides">Guides <?= chev() ?></button>
          <div class="mega" id="mGuides"><div class="mega-in mega-guides">
            <div><h4>Buyer guides &amp; reviews</h4><ul class="mlist c3">
              <?php foreach($BLOGS as $k=>$b): ?><li><a href="<?= h(url($k)) ?>"<?= $path === $k ? ' aria-current="page"' : '' ?>><?= h(short_title($b['h1'])) ?></a></li>
              <?php endforeach; ?>
            </ul></div>
            <div class="mcard">
              <span class="label">Start here</span>
              <h3>Real or fake? The 9-point check</h3>
              <p>Batch codes, NFC/QR scans and the packaging details counterfeits get wrong.</p>
              <a class="btn btn-sm" href="<?= h(url('blog/hitz-disposable-real-or-fake')) ?>">Read the guide <?= arrow() ?></a>
            </div>
            <div class="mfoot"><span><?= count($BLOGS) ?> guides</span><a href="<?= h(url('blog')) ?>">All guides <?= arrow() ?></a></div>
          </div></div>
        </li>
        <li><a href="<?= h(url('verify')) ?>"<?= $path === 'verify' ? ' aria-current="page"' : '' ?>>Verify</a></li>
        <li class="dd">
          <button class="dd-btn<?= $in_help ? ' on' : '' ?>" type="button" aria-expanded="false" aria-controls="mHelp">Support <?= chev() ?></button>
          <div class="mega" id="mHelp"><div class="mega-in mega-help">
            <div><h4>Support</h4><ul class="mlist">
              <?php foreach($SUPPORT_NAV as $p=>$label): ?><li><a href="<?= h(url($p)) ?>"<?= $path === $p ? ' aria-current="page"' : '' ?>><?= h($label) ?></a></li>
              <?php endforeach; ?>
            </ul></div>
            <div><h4>Company</h4><ul class="mlist">
              <?php foreach($COMPANY_NAV as $p=>$label): ?><li><a href="<?= h(url($p)) ?>"<?= $path === $p ? ' aria-current="page"' : '' ?>><?= h($label) ?></a></li>
              <?php endforeach; ?>
            </ul></div>
            <div class="mcard">
              <span class="label">Contact</span>
              <h3><a href="mailto:<?= h($S['support_email']) ?>"><?= h($S['support_email']) ?></a></h3>
              <p><?= h($S['support_hours']) ?></p>
              <a class="btn btn-sm btn-line" href="<?= h(url('contact')) ?>">Contact us <?= arrow() ?></a>
            </div>
          </div></div>
        </li>
      </ul>
    </nav>
    <div class="tools">
      <a class="cart-link" href="<?= h(url('cart')) ?>" rel="nofollow" aria-label="Cart, <?= cart_count() ?> items"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg><span>Cart</span><?php if(cart_count()): ?><b><?= cart_count() ?></b><?php endif; ?></a>
      <button class="burger" id="burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"><path d="M4 8h16M4 16h16"/></svg></button>
    </div>
  </div>
</header>
<?php foreach($flashes as [$type, $msg]): ?><div class="flash<?= $type === 'err' ? ' err' : '' ?>" role="status"><div class="wrap"><?= h($msg) ?></div></div><?php endforeach; ?>

<main id="main">
<?php if($page === 'home'):
  $heroes = hero_images(3);
  ob_start(); ?>
  <div class="stage" id="stage" aria-hidden="true"><div class="stage-in" id="tilt">
    <?php if($heroes): $i = 0; foreach($heroes as $p): ?><div class="card3d"><img src="<?= h(asset(first_image($p))) ?>" alt="" width="600" height="750"<?= $i++ ? ' loading="lazy"' : ' fetchpriority="high"' ?> decoding="async"></div><?php endforeach;
    else: ?><div class="card3d emb"><?php if($logo): ?><img src="<?= h(asset($logo)) ?>" alt=""><?php else: ?><b>HITZ</b><?php endif; ?><small>2.0G · Live Resin</small></div><div class="card3d emb sm"><b>Gen 8</b><small>2026 Flagship</small></div><div class="card3d emb sm"><b>Infinity</b><small>Emerald Edition</small></div><?php endif; ?>
  </div><span class="floor"></span></div>
  <?php $stage = ob_get_clean(); ?>
  <?= page_hero($c, '', '', $stage) ?>

  <?php foreach($CATS as $k=>$x): if(empty($x['home'])) continue; $ids = array_slice(array_keys(array_intersect_key(cat_products($STORE, $k), $PRODUCTS)), 0, 8); if(!$ids) continue; ?>
  <section class="sec shelf" aria-labelledby="sh-<?= h($k) ?>"><div class="wrap">
    <div class="sec-head"><div><span class="label">Shop</span><h2 id="sh-<?= h($k) ?>"><?= h($x['name']) ?></h2><?php if(($x['intro'] ?? '') !== '' && $x['content'] === ''): ?><p><?= h($x['intro']) ?></p><?php endif; ?></div><a class="more" href="<?= h(url($x['slug'])) ?>">View all <?= $counts[$k] ?> <?= arrow() ?></a></div>
    <?= product_grid($ids) ?>
  </div></section>
  <?php endforeach; ?>

  <section class="sec-sm"><div class="wrap">
    <div class="sec-head"><div><span class="label">Guides</span><h2>Hitz buyer guides &amp; reviews</h2></div><a class="more" href="<?= h(url('blog')) ?>">All <?= count($BLOGS) ?> guides <?= arrow() ?></a></div>
    <div class="bgrid"><?php foreach(array_slice(array_keys($BLOGS), 0, 3) as $k) echo blog_card($k); ?></div>
  </div></section>
  <?= doc('home') ?>

<?php elseif($page === 'shop'):
  $fc = isset($_GET['cat']) && isset($CATS[$_GET['cat']]) ? $_GET['cat'] : '';
  $ids = array_keys(array_filter($PRODUCTS, function($p) use($fc, $q){
    if($fc !== '' && !in_array($fc, $p['cats'] ?? [], true)) return false;
    if($q === '') return true;
    $hay = mb_strtolower($p['name'].' '.($p['edition'] ?? '').' '.($p['description'] ?? '').' '.implode(' ', array_column($p['options'] ?? [], 'name')));
    foreach(preg_split('/\s+/', mb_strtolower($q)) as $w) if($w !== '' && mb_strpos($hay, $w) === false) return false;
    return true;
  }));
  $shopurl = function($k) use($q){ $u = url('shop'); $qs = http_build_query(array_filter(['cat'=>$k, 'q'=>$q])); return $qs === '' ? $u : $u.(strpos($u, '?') === false ? '?' : '&').$qs; }; ?>
  <?= page_hero($c, crumbs([['Shop All', null]])) ?>
  <section class="sec-sm" id="catalog"><div class="wrap">
    <div class="filters">
      <a class="chip" href="<?= h($shopurl('')) ?>"<?= $fc === '' ? ' aria-current="page"' : '' ?>>All <small><?= count($PRODUCTS) ?></small></a>
      <?php foreach($CATS as $k=>$x): if(!$counts[$k]) continue; ?><a class="chip" href="<?= h($shopurl($k)) ?>"<?= $fc === $k ? ' aria-current="page"' : '' ?>><?= h($x['name']) ?> <small><?= $counts[$k] ?></small></a><?php endforeach; ?>
      <form class="msearch" action="<?= h(url('shop')) ?>" method="get" role="search"><?php if(empty($S['pretty_urls'])): ?><input type="hidden" name="r" value="shop"><?php endif; ?><?php if($fc !== ''): ?><input type="hidden" name="cat" value="<?= h($fc) ?>"><?php endif; ?><input type="search" name="q" value="<?= h($q) ?>" placeholder="Search products" aria-label="Search products"><button type="submit" aria-label="Search"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg></button></form>
    </div>
    <?php if($q !== ''): ?><p class="muted sm" style="margin:-12px 0 20px"><?= count($ids) ?> result<?= count($ids) === 1 ? '' : 's' ?> for “<?= h($q) ?>” · <a href="<?= h($shopurl($fc)) ?>" style="text-decoration:underline">clear</a></p><?php endif; ?>
    <?= product_grid($ids, $q !== '' ? 'No products match your search.' : 'No products in this department yet.') ?>
  </div></section>
  <?= doc('shop') ?>

<?php elseif($page === 'catpage'): $ids = array_keys(array_intersect_key(cat_products($STORE, $cat_key), $PRODUCTS)); ?>
  <?= page_hero($c, crumbs([['Shop All', url('shop')], [$cat['name'], null]])) ?>
  <section class="sec-sm" id="catalog"><div class="wrap">
    <div class="sec-head"><div><span class="label">Shop</span><h2><?= h($cat['name']) ?></h2></div><span class="more"><?= count($ids) ?> product<?= count($ids) === 1 ? '' : 's' ?></span></div>
    <?= product_grid($ids) ?>
  </div></section>
  <?= doc($cat['content']) ?>

<?php elseif($page === 'dept'): $ids = array_keys(array_intersect_key(cat_products($STORE, $cat_key), $PRODUCTS)); $g = $cat['guide'] ?? ''; ?>
  <header class="ph"><div class="wrap ph-grid"><div class="ph-in">
    <?= crumbs([['Shop All', url('shop')], [$cat['name'], null]]) ?>
    <h1><?= h1_html($cat['h1'] !== '' ? $cat['h1'] : $cat['name']) ?></h1>
    <?php if($cat['intro'] !== ''): ?><div class="intro"><p><?= nl2br(h($cat['intro'])) ?></p></div><?php endif; ?>
    <?php if($is_nic) echo $nic_warn; ?>
    <?php if($g !== '' && ($gc = content($g))): ?><div class="ctas"><a class="btn btn-line" href="<?= h(url($g)) ?>"><?= h($gc['kind'] === 'blog' ? 'Read: '.short_title($gc['h1']) : short_title($gc['h1'])) ?> <?= arrow() ?></a></div><?php endif; ?>
  </div></div></header>
  <section class="sec-sm"><div class="wrap"><?= product_grid($ids, 'New products for this department are coming soon.') ?></div></section>

<?php elseif($page === 'blog'): ?>
  <header class="ph"><div class="wrap ph-grid"><div class="ph-in">
    <?= crumbs([['Guides', null]]) ?>
    <h1>Hitz Guides &amp; Reviews <span class="t2">— Every lineup, edition and buyer question, answered</span></h1>
  </div></div></header>
  <section class="sec-sm"><div class="wrap"><div class="bgrid"><?php foreach(array_keys($BLOGS) as $k) echo blog_card($k); ?></div></div></section>

<?php elseif($page === 'post'):
  $d = !empty($c['modified']) ? $c['modified'] : ($c['date'] ?? '');
  $meta = '<div class="meta"><span class="label">Guide</span><span>'.(int)($c['minutes'] ?? 5).' min read</span>'.($d !== '' ? '<span>Updated <time datetime="'.h($d).'">'.h(date('F j, Y', strtotime($d))).'</time></span>' : '').'</div>';
  $keys = array_keys($BLOGS); $i = array_search($path, $keys, true); $rel = [];
  for($n = 1; count($rel) < 3 && $n < count($keys); $n++) $rel[] = $keys[($i + $n) % count($keys)]; ?>
  <?= page_hero($c, crumbs([['Guides', url('blog')], [short_title($c['h1']), null]]), $meta) ?>
  <?= doc($path) ?>
  <section class="sec-sm"><div class="wrap">
    <div class="sec-head"><div><span class="label">Keep reading</span><h2>More Hitz guides</h2></div><a class="more" href="<?= h(url('blog')) ?>">All guides <?= arrow() ?></a></div>
    <div class="bgrid"><?php foreach($rel as $k) echo blog_card($k); ?></div>
  </div></section>

<?php elseif($page === 'contact'): $cf = $_SESSION['contact_form'] ?? []; unset($_SESSION['contact_form']); ?>
  <?= page_hero($c, crumbs([['Contact', null]])) ?>
  <div class="wrap contact">
    <form class="cform" method="post" action="<?= h(url('contact')) ?>" id="contactForm">
      <?= csrf_field() ?><input type="hidden" name="action" value="contact">
      <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <h2>Send us a message</h2>
      <div class="two">
        <div class="fld"><label for="cn">Full name <i>*</i></label><input id="cn" name="name" autocomplete="name" required value="<?= h($cf['name'] ?? '') ?>"></div>
        <div class="fld"><label for="ce">Email address <i>*</i></label><input id="ce" type="email" name="email" autocomplete="email" required value="<?= h($cf['email'] ?? '') ?>"></div>
      </div>
      <div class="two">
        <div class="fld"><label for="cp">Mobile phone <span id="cpReq">(required for order &amp; tracking questions)</span></label><input id="cp" type="tel" name="phone" autocomplete="tel" inputmode="tel" value="<?= h($cf['phone'] ?? '') ?>"></div>
        <div class="fld"><label for="co">Order ID (if any)</label><input id="co" name="order" placeholder="HITZ-10482" value="<?= h($cf['order'] ?? '') ?>"></div>
      </div>
      <div class="fld"><label for="ct">Topic <i>*</i></label><select id="ct" name="topic" required><?php foreach($TOPICS as $t): ?><option<?= ($cf['topic'] ?? '') === $t ? ' selected' : '' ?>><?= h($t) ?></option><?php endforeach; ?></select></div>
      <div class="fld"><label for="cm">Message <i>*</i></label><textarea id="cm" name="message" required><?= h($cf['message'] ?? '') ?></textarea></div>
      <button class="btn btn-wide" type="submit">Send message <?= arrow() ?></button>
    </form>
    <div class="chan">
      <div class="ch"><span>Email · orders, tracking &amp; wholesale</span><a href="mailto:<?= h($S['support_email']) ?>"><?= h($S['support_email']) ?></a></div>
      <div class="ch"><span>Support hours</span><b><?= h($S['support_hours']) ?></b></div>
      <div class="ch"><span>Before you write</span><a href="<?= h(url('faq')) ?>">Master FAQ →</a><a href="<?= h(url('shipping')) ?>">Shipping &amp; 48-Hour DOA Returns →</a></div>
    </div>
  </div>
  <?= doc('contact') ?>

<?php elseif($c && in_array($page, ['about','verify','faq','shipping','privacy','terms','wholesale','hitz-2g-disposables'], true)): ?>
  <?= page_hero($c, crumbs([[short_title($c['h1']), null]])) ?>
  <?= doc($path) ?>

<?php elseif($page === 'product'):
  $imgs = product_images($prod); $sold = ($prod['status'] ?? '') === 'soldout'; $opts = $prod['options'] ?? [];
  $pc = primary_cat($prod); $g = $pc ? ($CATS[$pc]['guide'] ?? '') : ''; if($g === '' && $pc && $CATS[$pc]['content'] !== '') $g = $CATS[$pc]['content'];
  $rel = $pc ? array_slice(array_keys(array_diff_key(array_intersect_key(cat_products($STORE, $pc), $PRODUCTS), [$prod_id=>1])), 0, 4) : []; ?>
  <div class="wrap">
    <div style="padding-top:24px"><?= crumbs($pc ? [[$CATS[$pc]['name'], url($CATS[$pc]['slug'])], [$prod['name'], null]] : [['Shop All', url('shop')], [$prod['name'], null]]) ?></div>
    <div class="pd">
      <div class="gal">
        <div class="gal-main" id="galMain" data-tilt><div class="pimg"><?= pic($prod, false, false) ?><span class="glare"></span></div></div>
        <?php if(count($imgs) > 1): ?><div class="thumbs" id="galThumbs"><?php foreach($imgs as $i=>$im): ?><button type="button" data-src="<?= h(asset($im)) ?>"<?= $i ? '' : ' aria-current="true"' ?> aria-label="Image <?= $i + 1 ?>"><img src="<?= h(asset($im)) ?>" alt="" loading="lazy"></button><?php endforeach; ?></div><?php endif; ?>
      </div>
      <div class="pd-info">
        <?php if(product_meta($prod) !== ''): ?><span class="label"><?= h(product_meta($prod)) ?></span><?php endif; ?>
        <h1><?= h($prod['name']) ?></h1>
        <div class="pd-price" id="pdPrice" data-base="<?= h(price_label($prod)) ?>"><?= h(price_label($prod)) ?></div>
        <?php if($is_nic) echo $nic_warn; ?>
        <?php if(trim($prod['description'] ?? '') !== ''): ?><p class="desc"><?= h(trim($prod['description'])) ?></p><?php endif; ?>
        <div class="buybox">
        <?php if($sold): ?>
          <p><strong>Sold out.</strong> Email <a href="mailto:<?= h($S['support_email']) ?>" style="text-decoration:underline"><?= h($S['support_email']) ?></a> to ask about restocks.</p>
        <?php else: ?>
          <form method="post" action="<?= h(url('cart')) ?>" class="form" style="display:flex;flex-direction:column;gap:14px">
            <?= csrf_field() ?><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= h($prod_id) ?>">
            <?php if($opts): ?>
            <div class="fld"><label for="opt"><?= h(($prod['option_label'] ?? 'Flavor') ?: 'Flavor') ?> · <?= count($opts) ?> available</label>
              <select id="opt" name="opt" required><option value="">Choose <?= h(opt_word($prod)) ?>…</option><?php foreach($opts as $o): ?><option value="<?= h(slugify($o['name'])) ?>" data-price="<?= h(money(option_price($prod, $o))) ?>"><?= h($o['name']) ?><?= isset($o['price']) && $o['price'] !== null && $o['price'] !== '' && (float)$o['price'] != (float)$prod['price'] ? ' — '.money($o['price']) : '' ?></option><?php endforeach; ?></select>
            </div>
            <?php endif; ?>
            <div class="buy">
              <div class="qty"><button type="button" data-step="-1" aria-label="Decrease">−</button><input type="number" name="qty" value="1" min="1" max="999" aria-label="Quantity"><button type="button" data-step="1" aria-label="Increase">+</button></div>
              <button class="btn" type="submit">Add to cart <?= arrow() ?></button>
            </div>
          </form>
        <?php endif; ?>
          <ul class="perks">
            <?php $ck = '<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>';
            $reg = $SHIPPING['regular'] ?? reset($SHIPPING); ?>
            <?php if(!empty($reg['free_over'])): ?><li><?= $ck ?>Free tracked shipping on orders <?= h(money0($reg['free_over'])) ?>+</li><?php endif; ?>
            <?php if($MIN > 0): ?><li><?= $ck ?><?= h(money0($MIN)) ?> minimum order</li><?php endif; ?>
            <?php foreach($PAYMENTS as $m) if(!empty($m['discount'])): ?><li><?= $ck ?><?= (float)$m['discount'] ?>% off when you pay with <?= h(pay_short($m['name'])) ?></li><?php break; endif; ?>
            <li><?= $ck ?>Factory-sealed, NFC/QR verified</li>
          </ul>
        </div>
        <?php if($g !== '' && ($gc = content($g))): ?><a class="more" href="<?= h(url($g)) ?>"><?= h(($gc['kind'] === 'blog' ? 'Guide: ' : '').short_title($gc['h1'])) ?> <?= arrow() ?></a><?php endif; ?>
      </div>
    </div>
  </div>
  <?php if($rel): ?><section class="sec-sm" style="padding-top:0"><div class="wrap">
    <div class="sec-head"><div><span class="label">More from</span><h2><?= h($CATS[$pc]['name']) ?></h2></div><a class="more" href="<?= h(url($CATS[$pc]['slug'])) ?>">View all <?= arrow() ?></a></div>
    <?= product_grid($rel) ?>
  </div></section><?php endif; ?>

<?php elseif($page === 'cart'):
  $lines = cart_lines(); $goods = cart_total();
  $reg = $SHIPPING['regular'] ?? reset($SHIPPING); $free = (float)($reg['free_over'] ?? 0); ?>
  <div class="wrap">
    <div style="padding-top:40px"><h1 style="font-size:clamp(2rem,3.6vw,2.8rem)">Your cart</h1></div>
    <?php if(!$lines): ?>
    <div class="empty"><p>Your cart is empty.</p><div class="ctas"><a class="btn" href="<?= h(url('shop')) ?>">Shop All <?= arrow() ?></a><a class="btn btn-line" href="<?= h(url('hitz-2g-disposables')) ?>">Hitz 2G Disposables</a></div></div>
    <?php else: ?>
    <div class="cart-grid">
      <form method="post" action="<?= h(url('cart')) ?>">
        <?= csrf_field() ?><input type="hidden" name="action" value="update">
        <table class="cart-table"><tbody>
        <?php foreach($lines as $l): ?>
          <tr>
            <td class="thumb"><a href="<?= h(url('products/'.$l['id'])) ?>"><div class="pimg"><?= pic($l['p'], true, false) ?></div></a></td>
            <td class="nm"><a href="<?= h(url('products/'.$l['id'])) ?>"><?= h($l['p']['name']) ?></a><?php if($l['opt'] !== ''): ?><small><?= h(($l['p']['option_label'] ?? 'Flavor') ?: 'Flavor') ?>: <?= h($l['opt']) ?></small><?php endif; ?><small><?= money($l['unit']) ?> each</small><button class="rm" type="submit" name="remove" value="<?= h($l['key']) ?>">Remove</button></td>
            <td><div class="qty"><button type="button" data-step="-1" aria-label="Decrease">−</button><input type="number" name="qty[<?= h($l['key']) ?>]" value="<?= (int)$l['qty'] ?>" min="0" max="999" aria-label="Quantity" data-autosubmit><button type="button" data-step="1" aria-label="Increase">+</button></div></td>
            <td class="r"><?= money($l['total']) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody></table>
        <noscript><button class="btn btn-line btn-sm" type="submit" style="margin-top:16px">Update cart</button></noscript>
      </form>
      <aside class="summary sumbox">
        <h2>Summary</h2>
        <div class="sl"><span class="m">Subtotal</span><span><?= money($goods) ?></span></div>
        <?php if($MIN > 0): ?><div class="bar<?= $goods >= $MIN ? ' ok' : '' ?>"><span><?= $goods >= $MIN ? 'Minimum order reached.' : 'Add '.money($MIN - $goods).' more to reach the '.money($MIN).' minimum order.' ?></span><i style="--p:<?= min(100, round($goods / $MIN * 100)) ?>%"></i></div><?php endif; ?>
        <?php if($free > 0): ?><div class="bar<?= $goods >= $free ? ' ok' : '' ?>"><span><?= $goods >= $free ? 'You unlocked free regular shipping.' : 'Add '.money($free - $goods).' more for free regular shipping.' ?></span><i style="--p:<?= min(100, round($goods / $free * 100)) ?>%"></i></div><?php endif; ?>
        <p class="sm muted">Shipping and payment discounts are applied at checkout.</p>
        <?php if($goods >= $MIN): ?><a class="btn btn-wide" href="<?= h(url('checkout')) ?>" rel="nofollow">Checkout <?= arrow() ?></a><?php else: ?><button class="btn btn-wide" type="button" disabled>Checkout</button><a class="btn btn-line btn-wide" href="<?= h(url('shop')) ?>">Continue shopping</a><?php endif; ?>
      </aside>
    </div>
    <?php endif; ?>
  </div>

<?php elseif($page === 'checkout'):
  $lines = cart_lines(); $goods = cart_total();
  $ship0 = isset($SHIPPING[$f['ship'] ?? '']) ? $f['ship'] : array_key_first($SHIPPING);
  $pay0 = isset($PAYMENTS[$f['payment_id'] ?? $f['payment'] ?? '']) ? ($f['payment_id'] ?? $f['payment']) : '';
  $pct0 = $pay0 !== '' ? (float)($PAYMENTS[$pay0]['discount'] ?? 0) : 0; $disc0 = round(round($goods * 100) * $pct0 / 100) / 100;
  $s0 = shipping_price($SHIPPING[$ship0], $goods); ?>
  <div class="wrap">
    <div style="padding-top:40px"><h1 style="font-size:clamp(2rem,3.6vw,2.8rem)">Checkout</h1></div>
    <?php if(!$lines): ?>
    <div class="empty"><p>Your cart is empty.</p><a class="btn" href="<?= h(url('shop')) ?>">Shop All <?= arrow() ?></a></div>
    <?php elseif($goods < $MIN): ?>
    <div class="empty"><p>The minimum order is <strong><?= money($MIN) ?></strong>. Your cart is <?= money($goods) ?> — add <?= money($MIN - $goods) ?> more to check out.</p><a class="btn" href="<?= h(url('cart')) ?>">Back to cart</a></div>
    <?php else: ?>
    <form class="co" method="post" action="<?= h(url('checkout')) ?>" id="coForm" novalidate>
      <div>
        <?php if($errors): ?><div class="errs" role="alert"><strong>Please check your details</strong><ul><?php foreach($errors as $e): ?><li><?= h($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
        <?= csrf_field() ?><input type="hidden" name="action" value="order">
        <div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <fieldset class="fs"><legend>Contact</legend>
          <div class="two">
            <div class="fld"><label for="email">Email <i>*</i></label><input id="email" type="email" name="email" autocomplete="email" required value="<?= h($f['email'] ?? '') ?>"></div>
            <div class="fld"><label for="phone">Mobile phone <i>*</i></label><input id="phone" type="tel" name="phone" autocomplete="tel" inputmode="tel" required value="<?= h($f['phone'] ?? '') ?>"></div>
          </div>
          <p class="sm muted">Your Order ID confirmation, payment details and tracking are sent by text and email.</p>
        </fieldset>
        <fieldset class="fs"><legend>Shipping address</legend>
          <div class="fld"><label for="name">Full name <i>*</i></label><input id="name" name="name" autocomplete="name" required value="<?= h($f['name'] ?? '') ?>"></div>
          <div class="fld"><label for="a1">Street address <i>*</i></label><input id="a1" name="address1" autocomplete="address-line1" required value="<?= h($f['address1'] ?? '') ?>"></div>
          <div class="fld"><label for="a2">Apartment, suite, etc. (optional)</label><input id="a2" name="address2" autocomplete="address-line2" value="<?= h($f['address2'] ?? '') ?>"></div>
          <div class="three">
            <div class="fld"><label for="city">City <i>*</i></label><input id="city" name="city" autocomplete="address-level2" required value="<?= h($f['city'] ?? '') ?>"></div>
            <div class="fld"><label for="state">State <i>*</i></label><select id="state" name="state" autocomplete="address-level1" required><option value="">Select</option><?php foreach($STATES as $k=>$n): ?><option value="<?= $k ?>"<?= ($f['state'] ?? '') === $k ? ' selected' : '' ?>><?= h($n) ?></option><?php endforeach; ?></select></div>
            <div class="fld"><label for="zip">ZIP <i>*</i></label><input id="zip" name="zip" autocomplete="postal-code" inputmode="numeric" required value="<?= h($f['zip'] ?? '') ?>"></div>
          </div>
          <p class="sm muted">Ships within the United States only.</p>
        </fieldset>
        <fieldset class="fs"><legend>Shipping speed</legend>
          <div class="opts">
            <?php foreach($SHIPPING as $k=>$s): $sp = shipping_price($s, $goods); ?>
            <label class="opt"><input type="radio" name="ship" value="<?= h($k) ?>" data-price="<?= h($s['price']) ?>" data-free="<?= h($s['free_over'] ?? 0) ?>"<?= $ship0 === $k ? ' checked' : '' ?>><span class="t"><?= h($s['label']) ?><small><?= h($s['note']) ?><?= !empty($s['free_over']) ? ' · Free on orders '.money0($s['free_over']).'+' : '' ?></small></span><span class="pr"><?= $sp > 0 ? money($sp) : 'FREE' ?></span></label>
            <?php endforeach; ?>
          </div>
        </fieldset>
        <fieldset class="fs"><legend>Payment</legend>
          <div class="opts">
            <?php foreach($PAYMENTS as $id=>$m): ?>
            <label class="opt"><input type="radio" name="payment" value="<?= h($id) ?>" data-disc="<?= h((float)($m['discount'] ?? 0)) ?>"<?= $pay0 === (string)$id || count($PAYMENTS) === 1 ? ' checked' : '' ?> required><span class="t"><?= h($m['name']) ?><?php if(($m['note'] ?? '') !== ''): ?><small><?= h($m['note']) ?></small><?php endif; ?></span><?php if(!empty($m['discount'])): ?><span class="disc"><?= (float)$m['discount'] ?>% OFF</span><?php endif; ?></label>
            <?php endforeach; ?>
          </div>
          <?php if(trim($S['payment_note']) !== ''): ?><p class="note"><?= h($S['payment_note']) ?></p><?php endif; ?>
        </fieldset>
        <fieldset class="fs" style="border-bottom:0;margin-bottom:0"><legend>Order notes</legend>
          <div class="fld"><label for="notes">Notes (optional)</label><textarea id="notes" name="notes" placeholder="Strain splits for bulk cases, or your preferred payment option."><?= h($f['notes'] ?? '') ?></textarea></div>
          <label class="check"><input type="checkbox" name="age" value="1"<?= !empty($_POST['age']) ? ' checked' : '' ?> required><span>I confirm that I am 21 years of age or older.</span></label>
          <label class="check"><input type="checkbox" name="agree" value="1"<?= !empty($_POST['agree']) ? ' checked' : '' ?> required><span>I agree to the <a href="<?= h(url('terms')) ?>" target="_blank">terms of service</a> and the <a href="<?= h(url('shipping')) ?>" target="_blank">shipping &amp; returns policy</a>.</span></label>
          <button class="btn btn-wide" type="submit" style="margin-top:10px">Place order <?= arrow() ?></button>
        </fieldset>
      </div>
      <aside class="summary">
        <h2>Order summary</h2>
        <?php foreach($lines as $l): ?><div class="sl"><span><?= h($l['p']['name']) ?><small><?= $l['opt'] !== '' ? h($l['opt']).' · ' : '' ?><?= (int)$l['qty'] ?> × <?= money($l['unit']) ?></small></span><span><?= money($l['total']) ?></span></div><?php endforeach; ?>
        <div class="sl"><span class="m">Subtotal</span><span id="goods" data-v="<?= $goods ?>"><?= money($goods) ?></span></div>
        <div class="sl gold" id="discRow"<?= $disc0 > 0 ? '' : ' hidden' ?>><span class="m" id="discLabel">Payment discount (<?= $pct0 ?>%)</span><span id="discAmt">−<?= money($disc0) ?></span></div>
        <div class="sl"><span class="m">Shipping</span><span id="shipCost"><?= $s0 > 0 ? money($s0) : 'FREE' ?></span></div>
        <div class="tot"><span>Total</span><span id="grand"><?= money($goods - $disc0 + $s0) ?></span></div>
        <p class="sm" style="margin-top:16px"><a href="<?= h(url('cart')) ?>" class="muted">← Edit cart</a></p>
      </aside>
    </form>
    <?php endif; ?>
  </div>

<?php elseif($page === 'order-received'): $o = $_SESSION['last_order']; ?>
  <div class="wrap done">
    <span class="label">Order received</span>
    <h1 style="font-size:clamp(2rem,4vw,3rem)">Thank you, <?= h(strtok($o['name'], ' ')) ?>.</h1>
    <p style="font-size:1.05rem">Your Order ID is <span class="ref"><?= h($o['ref']) ?></span>. A confirmation has been sent to <strong><?= h($o['email']) ?></strong>.</p>
    <div class="pay">
      <h2>Payment · <?= h($o['payment']) ?></h2>
      <?php if(($o['payment_details'] ?? '') !== ''): ?><pre><?= h($o['payment_details']) ?></pre><p class="sm">Please quote <strong><?= h($o['ref']) ?></strong> with your payment.</p>
      <?php else: ?><p><?= h($S['payment_note']) ?></p><?php endif; ?>
    </div>
    <div class="summary" style="position:static">
      <?php foreach($o['lines'] as $l): ?><div class="sl"><span><?= h($l['name']) ?><small><?= ($l['option'] ?? '') !== '' ? h($l['option']).' · ' : '' ?><?= (int)$l['qty'] ?> × <?= money($l['unit']) ?></small></span><span><?= money($l['total']) ?></span></div><?php endforeach; ?>
      <div class="sl"><span class="m">Subtotal</span><span><?= money($o['goods']) ?></span></div>
      <?php if(!empty($o['discount'])): ?><div class="sl gold"><span class="m"><?= h(pay_short($o['payment'])) ?> discount (<?= (float)$o['discount_pct'] ?>%)</span><span>−<?= money($o['discount']) ?></span></div><?php endif; ?>
      <div class="sl"><span class="m">Shipping · <?= h($o['ship_label']) ?></span><span><?= $o['shipping'] > 0 ? money($o['shipping']) : 'FREE' ?></span></div>
      <div class="tot"><span>Total</span><span><?= money($o['total']) ?></span></div>
    </div>
    <div class="ctas"><a class="btn btn-line" href="<?= h(url('shop')) ?>">Continue shopping</a><a class="btn btn-line" href="<?= h(url('contact')) ?>">Contact support</a></div>
  </div>

<?php else: ?>
  <div class="wrap done">
    <span class="label">404</span>
    <h1 style="font-size:clamp(2rem,4vw,3rem)">Page not found</h1>
    <p>The page you are looking for has moved or no longer exists.</p>
    <div class="ctas"><a class="btn" href="<?= h(url()) ?>">Homepage</a><a class="btn btn-line" href="<?= h(url('shop')) ?>">Shop All</a><a class="btn btn-line" href="<?= h(url('blog')) ?>">Guides</a></div>
  </div>
<?php endif; ?>
</main>

<footer class="foot">
  <div class="wrap">
    <div class="foot-grid">
      <div>
        <a class="brand" href="<?= h(url()) ?>"><?php if($logo): ?><img src="<?= h(asset($logo_sm)) ?>" alt="" width="52" height="52" loading="lazy"><?php endif; ?><span class="bt">HITZ<small>hitzdisposable.online</small></span></a>
        <p><?= h($S['support_hours']) ?></p>
        <p><a href="mailto:<?= h($S['support_email']) ?>" style="color:var(--text)"><?= h($S['support_email']) ?></a></p>
      </div>
      <div><h4>Shop</h4><ul><li><a href="<?= h(url('shop')) ?>">Shop All</a></li><?php foreach($menu_cats as $x): ?><li><a href="<?= h(url($x['slug'])) ?>"><?= h($x['name']) ?></a></li><?php endforeach; ?></ul></div>
      <div><h4>Guides</h4><ul><?php foreach(array_slice($BLOGS, 0, 8, true) as $k=>$b): ?><li><a href="<?= h(url($k)) ?>"><?= h(short_title($b['h1'])) ?></a></li><?php endforeach; ?><li><a href="<?= h(url('blog')) ?>">All guides →</a></li></ul></div>
      <div><h4>Support</h4><ul><?php foreach($SUPPORT_NAV as $p=>$label): ?><li><a href="<?= h(url($p)) ?>"><?= h($label) ?></a></li><?php endforeach; ?></ul></div>
      <div><h4>Company</h4><ul><?php foreach($COMPANY_NAV as $p=>$label): ?><li><a href="<?= h(url($p)) ?>"><?= h($label) ?></a></li><?php endforeach; ?></ul></div>
    </div>
    <div class="legal"><span>© <?= gmdate('Y') ?> <?= h($S['brand']) ?> · United States</span><span>For adults 21+ only. Products are not for use by minors.</span></div>
  </div>
</footer>

<script>
(function(){
  var d = document, fine = matchMedia('(hover:hover) and (pointer:fine)').matches && !matchMedia('(prefers-reduced-motion:reduce)').matches;
  var age = d.getElementById('ageYes');
  if(age) age.addEventListener('click', function(){ d.cookie = 'hitz21=1; path=/; max-age=2592000; SameSite=Lax'; d.getElementById('age').hidden = true; });

  /* menus: hover on desktop (CSS), click/tap everywhere */
  var menu = d.getElementById('menu'), burger = d.getElementById('burger');
  var closeAll = function(except){ menu.querySelectorAll('.dd.open').forEach(function(x){ if(x !== except){ x.classList.remove('open'); x.querySelector('.dd-btn').setAttribute('aria-expanded', 'false'); } }); };
  burger.addEventListener('click', function(){ var o = menu.classList.toggle('open'); burger.setAttribute('aria-expanded', o); d.body.style.overflow = o ? 'hidden' : ''; });
  menu.querySelectorAll('.dd-btn').forEach(function(b){
    b.addEventListener('click', function(){ var li = b.parentNode, o = !li.classList.contains('open'); closeAll(li); li.classList.toggle('open', o); b.setAttribute('aria-expanded', o); });
  });
  if(fine) menu.querySelectorAll('.dd').forEach(function(li){ li.addEventListener('mouseleave', function(){ if(!menu.classList.contains('open')){ li.classList.remove('open'); li.querySelector('.dd-btn').setAttribute('aria-expanded', 'false'); } }); });
  d.addEventListener('click', function(e){ if(!e.target.closest('.dd') && !menu.classList.contains('open')) closeAll(); });
  d.addEventListener('keydown', function(e){ if(e.key === 'Escape'){ closeAll(); } });

  /* quantity steppers */
  d.addEventListener('click', function(e){
    var b = e.target.closest('[data-step]'); if(!b) return;
    var inp = b.parentNode.querySelector('input'), min = +inp.min || 0;
    inp.value = Math.max(min, Math.min(999, (+inp.value || 0) + (+b.dataset.step)));
    if(inp.hasAttribute('data-autosubmit')) inp.form.requestSubmit ? inp.form.requestSubmit() : inp.form.submit();
  });
  d.querySelectorAll('[data-autosubmit]').forEach(function(i){ i.addEventListener('change', function(){ i.form.submit(); }); });

  /* product option price */
  var opt = d.getElementById('opt'), pp = d.getElementById('pdPrice');
  if(opt && pp) opt.addEventListener('change', function(){ var o = opt.options[opt.selectedIndex]; pp.textContent = o.dataset.price || pp.dataset.base; });

  /* checkout totals: payment discount + free shipping threshold */
  var co = d.getElementById('coForm');
  if(co){
    var goods = +d.getElementById('goods').dataset.v;
    var fmt = function(n){ return '$' + n.toLocaleString('en-US', {minimumFractionDigits:2, maximumFractionDigits:2}); };
    var calc = function(){
      var s = co.querySelector('input[name=ship]:checked'), p = co.querySelector('input[name=payment]:checked');
      var ship = s ? (+s.dataset.free > 0 && goods >= +s.dataset.free ? 0 : +s.dataset.price) : 0;
      var pct = p ? +p.dataset.disc : 0, disc = Math.round(Math.round(goods * 100) * pct / 100) / 100;
      d.getElementById('discRow').hidden = !(disc > 0);
      d.getElementById('discLabel').textContent = 'Payment discount (' + pct + '%)';
      d.getElementById('discAmt').textContent = '−' + fmt(disc);
      d.getElementById('shipCost').textContent = ship > 0 ? fmt(ship) : 'FREE';
      d.getElementById('grand').textContent = fmt(goods - disc + ship);
    };
    co.addEventListener('change', calc); calc();
  }

  /* contact: phone required for order & tracking topics */
  var ct = d.getElementById('ct');
  if(ct){ var cp = d.getElementById('cp'), sync = function(){ cp.required = /^(Order|Tracking)/.test(ct.value); }; ct.addEventListener('change', sync); sync(); }

  /* 3D tilt */
  var stage = d.getElementById('stage'), tilt = d.getElementById('tilt');
  if(stage && tilt && fine){
    var hero = stage.closest('.ph') || stage;
    hero.addEventListener('pointermove', function(e){ var r = stage.getBoundingClientRect(); tilt.style.setProperty('--ry', ((e.clientX - r.left) / r.width - .5) * 22 + 'deg'); tilt.style.setProperty('--rx', -((e.clientY - r.top) / r.height - .5) * 12 + 'deg'); });
    hero.addEventListener('pointerleave', function(){ tilt.style.setProperty('--ry', '0deg'); tilt.style.setProperty('--rx', '0deg'); });
  }
  if(fine) d.querySelectorAll('[data-tilt]').forEach(function(c){
    var raf = 0;
    c.addEventListener('pointermove', function(e){
      if(raf) return; raf = requestAnimationFrame(function(){ raf = 0;
        var r = c.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height, k = c.offsetWidth > 500 ? 4 : 8;
        c.style.setProperty('--ry', (x - .5) * k + 'deg'); c.style.setProperty('--rx', -(y - .5) * k + 'deg'); c.style.setProperty('--gx', x * 100 + '%'); c.style.setProperty('--gy', y * 100 + '%');
      });
    });
    c.addEventListener('pointerleave', function(){ c.style.setProperty('--ry', '0deg'); c.style.setProperty('--rx', '0deg'); });
  });

  /* gallery */
  var gt = d.getElementById('galThumbs');
  if(gt) gt.addEventListener('click', function(e){
    var b = e.target.closest('button'); if(!b) return;
    var im = d.querySelector('#galMain .im'); if(im) im.src = b.dataset.src;
    gt.querySelectorAll('button').forEach(function(x){ x.removeAttribute('aria-current'); }); b.setAttribute('aria-current', 'true');
  });

  /* "On this page": highlight the section in view; collapsed on phones */
  var toc = d.querySelector('.toc');
  if(toc){
    if(innerWidth < 1081) toc.querySelector('details').removeAttribute('open');
    var links = {}; toc.querySelectorAll('a').forEach(function(a){ links[decodeURIComponent(a.hash.slice(1))] = a; });
    if('IntersectionObserver' in window){
      var io = new IntersectionObserver(function(es){ es.forEach(function(en){ if(en.isIntersecting && links[en.target.id]){ toc.querySelectorAll('a[aria-current]').forEach(function(x){ x.removeAttribute('aria-current'); }); links[en.target.id].setAttribute('aria-current', 'true'); } }); }, {rootMargin:'-20% 0px -70% 0px'});
      d.querySelectorAll('.prose h2[id]').forEach(function(h){ io.observe(h); });
    }
  }
})();
</script>
</body>
</html>
