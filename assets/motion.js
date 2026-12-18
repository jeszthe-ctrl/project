/* Motion for the shop: smooth scrolling (Lenis) on GSAP's clock, sections that rise in as
   they scroll into view.
   Nothing here is needed to use the shop. With "reduce motion" switched on in the
   device settings there are no reveals, and Lenis scrolls natively. */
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
  mm.add({ motion: '(prefers-reduced-motion: no-preference)' }, function(ctx){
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

    return function(){ undo.forEach(function(f){ f(); }); };
  });

  /* fonts and late images move things: measure again once everything has loaded */
  if(hasST) addEventListener('load', function(){ ScrollTrigger.refresh(); });
})();
