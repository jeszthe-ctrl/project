/* Whole Melt Extracts storefront: reveal on scroll, 3D tilt, 21+ check, menu, copy buttons, QR codes,
   quantity steppers, checkout totals and the Bitcoin payment status check. No libraries needed. */
(function(){
  'use strict';
  var $ = function(s, r){ return (r || document).querySelector(s); };
  var $$ = function(s, r){ return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var hover = !window.matchMedia('(hover:none)').matches;

  /* reveal on scroll */
  var rev = $$('.reveal');
  if('IntersectionObserver' in window){
    var io = new IntersectionObserver(function(es){ es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } }); }, {threshold:.12, rootMargin:'0px 0px -40px 0px'});
    rev.forEach(function(e){ io.observe(e); });
  } else rev.forEach(function(e){ e.classList.add('in'); });

  /* 3D tilt + glare */
  if(hover) $$('.tilt').forEach(function(card){
    card.addEventListener('mousemove', function(e){
      var r = card.getBoundingClientRect(), x = (e.clientX - r.left) / r.width, y = (e.clientY - r.top) / r.height;
      var lift = 0;
      card.style.transform = 'perspective(1100px) translateY(' + lift + 'px) rotateX(' + ((.5 - y) * 5) + 'deg) rotateY(' + ((x - .5) * 6) + 'deg) translateY(-4px)';
      card.style.setProperty('--gx', (x * 100) + '%'); card.style.setProperty('--gy', (y * 100) + '%');
    });
    card.addEventListener('mouseleave', function(){ card.style.transform = ''; });
  });

  document.documentElement.classList.add('js');
  var still = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* header shadow once the page scrolls */
  var head = $('header.site');
  if(head){ var onScroll = function(){ head.classList.toggle('scrolled', window.scrollY > 8); }; window.addEventListener('scroll', onScroll, {passive:true}); onScroll(); }

  /* 3D product viewer: the device swings by itself; drag (mouse or finger) to spin it, it eases back afterwards */
  $$('[data-viewer]').forEach(function(v){
    var parts = $$('.dv-main .d3-rot, .dv-back .d3-rot', v).map(function(r){
      r.style.animation = 'none'; var sh = $('.d3-sheen', r); if(sh) sh.style.animation = 'none';
      return {rot:r, sheen:sh, k:r.closest('.dv-back') ? -.65 : 1, ph:r.closest('.dv-back') ? 1.7 : 0};
    });
    if(!parts.length) return;
    var off = 0, vel = 0, drag = false, lastX = 0, my = 0, t0 = performance.now(), visible = true, raf = 0;
    v.addEventListener('pointerdown', function(e){ drag = true; lastX = e.clientX; vel = 0; v.classList.add('dragging'); try { v.setPointerCapture(e.pointerId); } catch(err){} });
    v.addEventListener('pointermove', function(e){
      var r = v.getBoundingClientRect(); my = (e.clientY - r.top) / r.height - .5;
      if(drag){ var dx = e.clientX - lastX; lastX = e.clientX; off = Math.max(-95, Math.min(95, off + dx * .55)); vel = dx * .55; }
    });
    var up = function(){ drag = false; v.classList.remove('dragging'); };
    v.addEventListener('pointerup', up); v.addEventListener('pointercancel', up); v.addEventListener('pointerleave', function(){ my = 0; });
    var frame = function(now){
      raf = 0; if(!visible) return;
      var t = (now - t0) / 1000;
      if(!drag){ off += vel; vel *= .93; off *= .985; }
      parts.forEach(function(p){
        var base = still ? 0 : 30 * Math.sin(t * 2 * Math.PI / 11 + p.ph), a = Math.max(-62, Math.min(62, base + off)) * p.k, lift = still ? 0 : -5 - 5 * Math.cos(t * 2 * Math.PI / 5.5 + p.ph);
        p.rot.style.transform = 'rotateY(' + a.toFixed(2) + 'deg) rotateX(' + (4 - my * 10).toFixed(2) + 'deg) translateY(' + lift.toFixed(2) + 'px)';
        if(p.sheen){ var n = ((a % 360) + 540) % 360 - 180; p.sheen.style.backgroundPosition = (50 - n * 1.17).toFixed(1) + '% 0'; }
      });
      raf = requestAnimationFrame(frame);
    };
    if('IntersectionObserver' in window) new IntersectionObserver(function(es){ visible = es[0].isIntersecting; if(visible && !raf) raf = requestAnimationFrame(frame); }).observe(v);
    raf = requestAnimationFrame(frame);
  });

  /* flavor tiers as tabs */
  $$('.tier-tab').forEach(function(tab){
    tab.addEventListener('click', function(){
      var k = tab.getAttribute('data-tier');
      $$('.tier-tab').forEach(function(t){ var on = t === tab; t.classList.toggle('on', on); t.setAttribute('aria-selected', on ? 'true' : 'false'); });
      $$('.tier-panel').forEach(function(p){ p.classList.toggle('on', p.getAttribute('data-panel') === k); });
    });
  });

  /* 21+ age check: remembered for 30 days on this device */
  var age = $('#age');
  if(age){
    var ok = false;
    try { ok = (+localStorage.getItem('wm_age_ok') || 0) > Date.now(); } catch(e){}
    if(!ok){ age.classList.add('show'); document.documentElement.classList.add('age-lock'); var y = $('#ageYes'); if(y) y.focus(); }
    $('#ageYes').addEventListener('click', function(){
      try { localStorage.setItem('wm_age_ok', String(Date.now() + 30 * 864e5)); } catch(e){}
      age.classList.remove('show'); document.documentElement.classList.remove('age-lock');
    });
  }

  /* mobile menu */
  var tog = $('.nav-toggle'), nav = $('nav.main');
  if(tog && nav) tog.addEventListener('click', function(){ var o = nav.classList.toggle('open'); tog.setAttribute('aria-expanded', o ? 'true' : 'false'); });

  /* copy buttons */
  $$('[data-copy]').forEach(function(b){
    b.addEventListener('click', function(){
      var t = b.getAttribute('data-copy'), done = function(){ var l = b.innerHTML; b.classList.add('done'); b.lastChild.textContent = ' Copied'; setTimeout(function(){ b.classList.remove('done'); b.innerHTML = l; }, 1600); };
      if(navigator.clipboard) navigator.clipboard.writeText(t).then(done, function(){}); else { var a = document.createElement('textarea'); a.value = t; document.body.appendChild(a); a.select(); try { document.execCommand('copy'); done(); } catch(e){} a.remove(); }
    });
  });

  /* QR codes (assets/qrcode.min.js) */
  var drawQR = function(){ $$('[data-qr]').forEach(function(el){
    if(!window.qrcode || el.firstChild) return;
    var q = qrcode(0, 'M'); q.addData(el.getAttribute('data-qr')); q.make();
    var n = q.getModuleCount(), c = document.createElement('canvas'), s = 8; c.width = c.height = n * s;
    var g = c.getContext('2d'); g.fillStyle = '#fff'; g.fillRect(0, 0, c.width, c.height); g.fillStyle = '#000';
    for(var r = 0; r < n; r++) for(var k = 0; k < n; k++) if(q.isDark(r, k)) g.fillRect(k * s, r * s, s, s);
    el.appendChild(c);
  }); };
  if($('[data-qr]')){ var lib = $('script[src*="qrcode.min.js"]'); if(window.qrcode) drawQR(); else if(lib) lib.addEventListener('load', drawQR); }

  /* quantity steppers */
  $$('.qty').forEach(function(q){
    var i = $('input', q), max = +i.max || 99, min = +i.min || 0;
    $$('button', q).forEach(function(b){ b.addEventListener('click', function(){ var v = (+i.value || 0) + (+b.getAttribute('data-step')); i.value = Math.max(min, Math.min(max, v)); i.dispatchEvent(new Event('change', {bubbles:true})); }); });
  });
  $$('[data-autosubmit]').forEach(function(f){ f.addEventListener('change', function(){ f.submit(); }); });

  /* product gallery */
  $$('.thumbs button').forEach(function(b){ b.addEventListener('click', function(){
    var m = $('.gallery .main img'); if(m){ m.src = b.getAttribute('data-src'); }
    $$('.thumbs button').forEach(function(x){ x.classList.toggle('on', x === b); });
  }); });

  /* checkout: live totals and the payment-method summary */
  var co = $('#checkout');
  if(co){
    var goods = +co.getAttribute('data-goods'), freeOver = +co.getAttribute('data-free'), fmt = function(v){ return '$' + v.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ','); };
    var upd = function(){
      var m = $('input[name=ship]:checked', co), ship = m ? +m.getAttribute('data-price') : 0;
      if(freeOver > 0 && goods >= freeOver) ship = 0;
      $('#sumShip').textContent = m ? (ship ? fmt(ship) : 'Free') : '—';
      $('#sumTotal').textContent = fmt(goods + ship);
    };
    co.addEventListener('change', upd); upd();
    co.addEventListener('submit', function(){ var b = $('button[type=submit]', co); if(b){ setTimeout(function(){ b.disabled = true; b.textContent = 'Placing your order…'; }, 0); } });
  }

  /* Bitcoin: check the payment status every 20 seconds while the order page is open */
  var st = $('[data-btc-status]');
  if(st){
    var url = st.getAttribute('data-btc-status'), last = st.getAttribute('data-state'), tick = function(){
      fetch(url, {cache:'no-store'}).then(function(r){ return r.json(); }).then(function(j){
        if(!j || !j.state) return;
        if(j.state !== last){ location.reload(); return; }
        if(j.sats && $('#btcAmt')) $('#btcAmt').textContent = j.btc;
      }).catch(function(){});
    };
    setInterval(tick, 20000);
  }
})();
