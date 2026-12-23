/* Motion for the shop: smooth scrolling (Lenis) on GSAP's clock, sections that rise in as
   they scroll into view, and the 3D tilt on the hero.
   Nothing here is needed to use the shop. With "reduce motion" switched on in the
   device settings there are no reveals and no tilt, and Lenis scrolls natively. */
(function(){
  'use strict';
  if(!window.gsap) return;
  var hasST = !!window.ScrollTrigger;
  if(hasST) gsap.registerPlugin(ScrollTrigger);

  /* one clock: GSAP's ticker drives Lenis, and Lenis tells ScrollTrigger when it moves */
  if(window.Lenis){
    var lenis = new Lenis({ autoRaf: false, stopInertiaOnNavigate: true });
    if(hasST) lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add(function(time){ lenis.raf(time * 1000); });
    gsap.ticker.lagSmoothing(0);
    window.lenis = lenis;
    /* back and forward keep the position the browser restores */
    addEventListener('popstate', function(){ if(lenis.reset) lenis.reset(); });
  }

  var mm = gsap.matchMedia();
  mm.add({ motion: '(prefers-reduced-motion: no-preference)', fine: '(hover: hover) and (pointer: fine)' }, function(ctx){
    var c = ctx.conditions;
    if(!c.motion) return;
    var undo = [];

    /* reveals: anything marked data-rv rises in once, in small batches. What is already
       on screen when the page opens is left alone, so nothing blinks out and back */
    if(hasST){
      var fold = innerHeight;
      var items = gsap.utils.toArray('[data-rv]').filter(function(el){ return el.getBoundingClientRect().top > fold; });
      if(items.length){
        /* opacity only, never visibility: links inside stay in the tab order, and focus shows them at once */
        gsap.set(items, { opacity: 0, y: 28 });
        var show = function(batch){ gsap.to(batch, { opacity: 1, y: 0, duration: .75, ease: 'power3.out', stagger: .07, overwrite: true }); };
        ScrollTrigger.batch(items, { start: 'top 90%', once: true, interval: .08, batchMax: 6, onEnter: show, onLeave: show });
        var onFocus = function(e){ var el = e.target.closest && e.target.closest('[data-rv]'); if(el && items.indexOf(el) > -1) gsap.to(el, { opacity: 1, y: 0, duration: .2, overwrite: true }); };
        document.addEventListener('focusin', onFocus);
        undo.push(function(){ document.removeEventListener('focusin', onFocus); });
      }
    }

    /* the hero fan: the five products start stacked and open out as the page scrolls past the hero */
    var fan = document.querySelector('[data-fan]');
    if(fan && hasST){
      var side = gsap.utils.toArray(fan.querySelectorAll('.vf:not(.vf-c)'));
      var tl = gsap.timeline({ scrollTrigger: { trigger: fan, start: 'top 85%', end: 'center 40%', scrub: .6 } });
      tl.from(side, { x: function(i, el){ return el.classList.contains('vf-l2') ? 220 : el.classList.contains('vf-l1') ? 110 : el.classList.contains('vf-r1') ? -110 : -220; },
        z: -60, opacity: .25, ease: 'none' }, 0)
        .from(fan.querySelector('.vf-c'), { y: 30, scale: .94, ease: 'none' }, 0);
      undo.push(function(){ tl.scrollTrigger && tl.scrollTrigger.kill(); tl.kill(); gsap.set(side, { clearProps: 'all' }); });
    }

    /* Track an order: the finished steps fill in one after another, once */
    var trk = document.querySelector('[data-trk]');
    if(trk){
      var axis = matchMedia('(min-width:760px)').matches ? 'scaleX' : 'scaleY', line = { duration: .3, ease: 'power2.inOut', transformOrigin: '0 0' };
      line[axis] = 0;
      var tl = gsap.timeline({ delay: .1 });
      gsap.utils.toArray(trk.querySelectorAll('.tk-step.ok, .tk-step.now')).forEach(function(s){
        tl.from(s.querySelector('.tk-dot'), { scale: .6, opacity: 0, duration: .25, ease: 'power2.out' }, '>-.08');
        if(s.classList.contains('ok')) tl.from(s.querySelector('.tk-bar'), line, '>-.08');
      });
    }

    /* 3D tilt on mouse and trackpad only: the scene turns toward the pointer, a few degrees at most,
       and eases back when the pointer leaves. Its layers sit at different depths, so they move apart a little */
    if(c.fine) gsap.utils.toArray('[data-tilt]').forEach(function(el){
      var inner = el.querySelector('[data-tilt-in]') || el, max = +el.getAttribute('data-tilt') || 6, box = null;
      /* cards carry their own perspective (data-persp); the hero gets it from its parent */
      if(el.hasAttribute('data-persp')) gsap.set(inner, { transformPerspective: +el.getAttribute('data-persp') });
      var rx = gsap.quickTo(inner, 'rotationX', { duration: .7, ease: 'power3' }),
          ry = gsap.quickTo(inner, 'rotationY', { duration: .7, ease: 'power3' });
      var enter = function(){ box = el.getBoundingClientRect(); };
      var move = function(e){
        if(!box) box = el.getBoundingClientRect();
        var px = gsap.utils.clamp(-.5, .5, (e.clientX - box.left) / box.width - .5),
            py = gsap.utils.clamp(-.5, .5, (e.clientY - box.top) / box.height - .5);
        ry(px * max * 2); rx(-py * max * 2);
      };
      var leave = function(){ box = null; rx(0); ry(0); };
      el.addEventListener('pointerenter', enter);
      el.addEventListener('pointermove', move);
      el.addEventListener('pointerleave', leave);
      undo.push(function(){
        el.removeEventListener('pointerenter', enter); el.removeEventListener('pointermove', move); el.removeEventListener('pointerleave', leave);
        gsap.set(inner, { clearProps: 'transform' });
      });
    });

    return function(){ undo.forEach(function(f){ f(); }); };
  });

  /* fonts and late images move things: measure again once everything has loaded */
  if(hasST) addEventListener('load', function(){ ScrollTrigger.refresh(); });
})();
