/* Amino Asylum Online: menus, drawer, table of contents, plus the GSAP + Lenis premium 3D motion layer.
   Content is fully visible without JavaScript; all motion lives inside gsap.matchMedia and is skipped
   for prefers-reduced-motion. */
(function () {
  "use strict";
  var d = document, w = window, root = d.documentElement;
  var $ = function (s, c) { return (c || d).querySelector(s); };
  var $$ = function (s, c) { return Array.prototype.slice.call((c || d).querySelectorAll(s)); };
  var finePointer = w.matchMedia("(hover: hover) and (pointer: fine)").matches;

  /* ------------------------------------------------------------ dropdown menus
     Disclosure pattern: each trigger button controls a panel of links.
     Hover intent on fine pointers; click, Escape, arrow keys, Home/End for all. */
  var triggers = $$(".nav-trigger");
  var openItem = null, hoverTimer = null;

  function panel(t) { return d.getElementById(t.getAttribute("aria-controls")); }
  function links(t) { return $$("a", panel(t)); }

  function clamp(p) {
    p.style.left = ""; p.style.right = "";
    var r = p.getBoundingClientRect(), vw = root.clientWidth;
    if (r.right > vw - 16) { p.style.left = "auto"; p.style.right = "0"; }
  }
  function open(t, focusFirst) {
    if (openItem && openItem !== t) close(openItem);
    clearTimeout(hoverTimer);
    t.setAttribute("aria-expanded", "true");
    t.parentNode.classList.add("open");
    clamp(panel(t));
    openItem = t;
    if (focusFirst) { var l = links(t); if (l[0]) l[0].focus(); }
  }
  function close(t, refocus) {
    t.setAttribute("aria-expanded", "false");
    t.parentNode.classList.remove("open");
    if (openItem === t) openItem = null;
    if (refocus) t.focus();
  }

  triggers.forEach(function (t) {
    var item = t.parentNode;
    t.addEventListener("click", function () {
      t.getAttribute("aria-expanded") === "true" ? close(t) : open(t);
    });
    t.addEventListener("keydown", function (e) {
      if (e.key === "ArrowDown") { e.preventDefault(); open(t, true); }
      if (e.key === "Escape") close(t);
    });
    panel(t).addEventListener("keydown", function (e) {
      var l = links(t), i = l.indexOf(d.activeElement);
      if (e.key === "Escape") { e.preventDefault(); close(t, true); }
      else if (e.key === "ArrowDown") { e.preventDefault(); l[(i + 1) % l.length].focus(); }
      else if (e.key === "ArrowUp") { e.preventDefault(); l[(i - 1 + l.length) % l.length].focus(); }
      else if (e.key === "Home") { e.preventDefault(); l[0].focus(); }
      else if (e.key === "End") { e.preventDefault(); l[l.length - 1].focus(); }
    });
    item.addEventListener("focusout", function (e) {
      if (!item.contains(e.relatedTarget) && t.getAttribute("aria-expanded") === "true") close(t);
    });
    if (finePointer) {
      item.addEventListener("mouseenter", function () { clearTimeout(hoverTimer); hoverTimer = setTimeout(function () { open(t); }, 90); });
      item.addEventListener("mouseleave", function () { clearTimeout(hoverTimer); hoverTimer = setTimeout(function () { close(t); }, 180); });
    }
  });
  d.addEventListener("pointerdown", function (e) {
    if (openItem && !openItem.parentNode.contains(e.target)) close(openItem);
  });
  d.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && openItem && !openItem.parentNode.contains(d.activeElement)) close(openItem);
  });

  /* ------------------------------------------------------------ mobile drawer (modal dialog) */
  var drawer = $("#drawer"), menuBtn = $(".menu-btn");
  if (drawer && menuBtn) {
    var closeBtn = $(".drawer-close", drawer);
    var focusable = function () { return $$("a[href],button:not([disabled])", drawer).filter(function (el) { return el.offsetParent !== null; }); };
    var openDrawer = function () {
      drawer.hidden = false;
      drawer.classList.add("is-open");
      root.classList.add("drawer-open");
      if (w.__lenis) w.__lenis.stop();
      menuBtn.setAttribute("aria-expanded", "true");
      closeBtn.focus();
    };
    var closeDrawer = function () {
      drawer.hidden = true;
      drawer.classList.remove("is-open");
      root.classList.remove("drawer-open");
      if (w.__lenis) w.__lenis.start();
      menuBtn.setAttribute("aria-expanded", "false");
      menuBtn.focus();
    };
    menuBtn.addEventListener("click", openDrawer);
    closeBtn.addEventListener("click", closeDrawer);
    drawer.addEventListener("keydown", function (e) {
      if (e.key === "Escape") { e.preventDefault(); closeDrawer(); return; }
      if (e.key !== "Tab") return;
      var f = focusable(), first = f[0], last = f[f.length - 1];
      if (e.shiftKey && d.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && d.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    $$(".acc-btn", drawer).forEach(function (b) {
      b.addEventListener("click", function () {
        var p = d.getElementById(b.getAttribute("aria-controls")), on = b.getAttribute("aria-expanded") === "true";
        b.setAttribute("aria-expanded", on ? "false" : "true");
        p.hidden = on;
      });
    });
    w.addEventListener("resize", function () { if (!drawer.hidden && w.innerWidth > 1060) closeDrawer(); });
  }

  /* ------------------------------------------------------------ table of contents: highlight the section in view */
  var tocLinks = $$(".toc a");
  if (tocLinks.length && "IntersectionObserver" in w) {
    var map = {}, visible = {};
    tocLinks.forEach(function (a) { map[decodeURIComponent(a.hash.slice(1))] = a; });
    var heads = Object.keys(map).map(function (id) { return d.getElementById(id); }).filter(Boolean);
    var setActive = function () {
      var current = null;
      heads.forEach(function (h) { if (h.getBoundingClientRect().top < w.innerHeight * 0.35) current = h; });
      tocLinks.forEach(function (a) { a.classList.toggle("is-active", !!current && map[current.id] === a); });
    };
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) { visible[e.target.id] = e.isIntersecting; });
      setActive();
    }, { rootMargin: "0px 0px -60% 0px" });
    heads.forEach(function (h) { io.observe(h); });
    var ticking = false;
    w.addEventListener("scroll", function () {
      if (ticking) return;
      ticking = true;
      requestAnimationFrame(function () { setActive(); ticking = false; });
    }, { passive: true });
  }

  /* ------------------------------------------------------------ motion layer */
  var G = w.gsap;
  var bar = $(".progress i"), art = $("#article");
  if (!G || !w.ScrollTrigger) {                       /* libraries blocked: plain progress bar */
    if (bar && art) {
      var paintP = function () { var r = art.getBoundingClientRect(); bar.style.transform = "scaleX(" + Math.min(1, Math.max(0, (w.innerHeight * 0.3 - r.top) / Math.max(1, r.height - w.innerHeight * 0.4))).toFixed(4) + ")"; };
      w.addEventListener("scroll", paintP, { passive: true }); paintP();
    }
    return;
  }
  G.registerPlugin(ScrollTrigger);
  if (w.SplitText) G.registerPlugin(SplitText);
  if (w.CustomEase) { G.registerPlugin(CustomEase); CustomEase.create("depth", "0.16,1,0.3,1"); }
  var EASE = w.CustomEase ? "depth" : "expo.out";
  var U = G.utils;

  /* Lenis smooth scroll, driven by the GSAP ticker (exactly one driver) and synced to ScrollTrigger */
  if (w.Lenis) {
    var lenis = new Lenis({ autoRaf: false, lerp: 0.1, anchors: true, stopInertiaOnNavigate: true });
    w.__lenis = lenis;
    lenis.on("scroll", ScrollTrigger.update);
    G.ticker.add(function (t) { lenis.raf(t * 1000); });
    G.ticker.lagSmoothing(0);
    $$(".toc ol, .drawer-body").forEach(function (el) { el.setAttribute("data-lenis-prevent", ""); });
  }

  /* reading progress: scrubbed transform only */
  if (bar && art) {
    G.fromTo(bar, { scaleX: 0 }, { scaleX: 1, ease: "none", scrollTrigger: { trigger: art, start: "top 30%", end: "bottom 70%", scrub: true } });
  }

  var belowFold = function (el) { return el.getBoundingClientRect().top > w.innerHeight * 0.92; };
  var mm = G.matchMedia();

  mm.add({ motion: "(prefers-reduced-motion: no-preference)", fine: "(hover: hover) and (pointer: fine)" }, function (ctx) {
    var c = ctx.conditions;
    if (!c.motion) return;

    /* header slides away on scroll down, returns on scroll up or keyboard focus */
    var headEl = $(".site-head");
    if (headEl) {
      var hideTo = G.quickTo(headEl, "yPercent", { duration: 0.35, ease: "power2.out" });
      ScrollTrigger.create({ start: 260, end: "max",
        onUpdate: function (self) { if (!openItem) hideTo(self.direction === 1 ? -100 : 0); },
        onLeaveBack: function () { hideTo(0); } });
      headEl.addEventListener("focusin", function () { hideTo(0); });
    }

    /* intro timeline: headline lines rise out of masks, then copy, then the 3D stack assembles */
    var intro = G.timeline({ defaults: { ease: EASE, duration: 1 } });
    var h1 = $("h1.split");
    if (h1 && w.SplitText) {
      SplitText.create(h1, { type: "lines", mask: "lines", linesClass: "ln", autoSplit: true, onSplit: function (self) {
        return G.from(self.lines, { yPercent: 105, rotationX: -35, transformOrigin: "50% 100%", transformPerspective: 800, duration: 1.1, ease: EASE, stagger: 0.08 });
      } });
    }
    intro.addLabel("copy", 0.15)
      .from(".hero .eyebrow, .crumbs", { y: 14, autoAlpha: 0, duration: 0.7 }, 0)
      .from(".hero .lede, .page-head .meta", { y: 18, autoAlpha: 0, duration: 0.9 }, "copy+=0.2")
      .from(".hero .ctas > *", { y: 16, autoAlpha: 0, duration: 0.8, stagger: 0.08 }, "copy+=0.35")
      .addLabel("stack", 0.2);
    $$(".stack").forEach(function (st) {
      intro.from($$(".plate", st), { z: 0, autoAlpha: 0, duration: 1.4, stagger: 0.1 }, "stack")
           .from($$(".chip", st), { z: 140, autoAlpha: 0, duration: 1, ease: "back.out(1.4)" }, "stack+=0.6");
    });

    /* stack: plates spread apart as the header scrolls away (scrub), and the whole stack bobs gently */
    $$(".stack").forEach(function (st) {
      var sec = st.closest("section"), step = st.classList.contains("big") ? 26 : 14;
      $$(".plate", st).forEach(function (pl, i) {
        G.to(pl, { z: "+=" + (i * step), ease: "none", scrollTrigger: { trigger: sec, start: "top top", end: "bottom top", scrub: 0.6 } });
      });
      G.to($(".stack-in", st), { y: -10, duration: 3.2, ease: "sine.inOut", yoyo: true, repeat: -1 });
    });

    /* grid floor drifts for parallax depth */
    $$(".floor").forEach(function (f) {
      G.to(f, { backgroundPositionY: "+=144px", ease: "none", scrollTrigger: { trigger: f.parentNode, start: "top top", end: "bottom top", scrub: true } });
    });

    /* content blocks rotate up into place; only blocks below the fold start hidden */
    var blocks = $$(".prose > h2, .prose > h3, .prose > p, .prose > ul, .prose > ol, .prose > .table-wrap, .prose > blockquote, .prose > details, .prose > .formula, .toc, .dept > li, .posts > li, .sec-head, .fnotice").filter(belowFold);
    G.set(blocks, { autoAlpha: 0, y: 34, rotationX: -14, transformPerspective: 1000, transformOrigin: "50% 0%" });
    ScrollTrigger.batch(blocks, { start: "top 90%", once: true, interval: 0.12, batchMax: 6,
      onEnter: function (batch) { G.to(batch, { autoAlpha: 1, y: 0, rotationX: 0, duration: 0.9, ease: EASE, stagger: 0.07, overwrite: true, clearProps: "transform,visibility,opacity" }); } });
    var firstCards = $$(".dept > li, .posts > li").filter(function (el) { return !belowFold(el); });
    if (firstCards.length) intro.from(firstCards, { autoAlpha: 0, y: 40, rotationX: -18, transformPerspective: 1000, transformOrigin: "50% 0%", duration: 1, stagger: 0.08, clearProps: "transform,visibility,opacity" }, "copy+=0.4");

    if (!c.fine) return;

    /* 3D tilt toward the pointer: quickTo per axis, clamped angles, glare follows the cursor */
    $$(".tilt").forEach(function (el) {
      var max = el.classList.contains("card3d") ? 9 : 5;
      G.set(el, { transformPerspective: 900 });
      var rx = G.quickTo(el, "rotationX", { duration: 0.5, ease: "power3.out" }),
          ry = G.quickTo(el, "rotationY", { duration: 0.5, ease: "power3.out" }),
          lift = G.quickTo(el, "z", { duration: 0.5, ease: "power3.out" });
      var toAngle = U.pipe(U.clamp(0, 1), U.mapRange(0, 1, -max, max));
      var box = null;
      el.addEventListener("pointerenter", function () { box = el.getBoundingClientRect(); lift(24); });
      el.addEventListener("pointermove", function (e) {
        if (!box) box = el.getBoundingClientRect();
        var px = (e.clientX - box.left) / box.width, py = (e.clientY - box.top) / box.height;
        ry(toAngle(px)); rx(-toAngle(py));
        el.style.setProperty("--gx", Math.round(px * 100) + "%");
        el.style.setProperty("--gy", Math.round(py * 100) + "%");
      });
      el.addEventListener("pointerleave", function () { box = null; rx(0); ry(0); lift(0); });
    });

    /* header stack follows the pointer across its section */
    var hero = $(".hero, .page-head.has-3d"), tiltWrap = hero && $(".stack-tilt", hero);
    if (tiltWrap) {
      var sx = G.quickTo(tiltWrap, "rotationY", { duration: 0.9, ease: "power3.out" }),
          sy = G.quickTo(tiltWrap, "rotationX", { duration: 0.9, ease: "power3.out" });
      var norm = U.mapRange(0, 1, -10, 10), hb = null;
      hero.addEventListener("pointerenter", function () { hb = hero.getBoundingClientRect(); });
      hero.addEventListener("pointermove", function (e) {
        if (!hb) hb = hero.getBoundingClientRect();
        sx(norm((e.clientX - hb.left) / hb.width)); sy(-norm((e.clientY - hb.top) / hb.height));
      });
      hero.addEventListener("pointerleave", function () { hb = null; sx(0); sy(0); });
    }

    /* one magnetic focal element: the primary hero call to action */
    $$(".magnetic").forEach(function (b) {
      var mx = G.quickTo(b, "x", { duration: 0.4, ease: "power3.out" }), my = G.quickTo(b, "y", { duration: 0.4, ease: "power3.out" });
      b.addEventListener("pointermove", function (e) { var r = b.getBoundingClientRect(); mx((e.clientX - r.left - r.width / 2) * 0.25); my((e.clientY - r.top - r.height / 2) * 0.3); });
      b.addEventListener("pointerleave", function () { mx(0); my(0); });
    });
  });

  /* web fonts change line lengths: re-measure triggers once they are ready */
  if (d.fonts && d.fonts.ready) d.fonts.ready.then(function () { ScrollTrigger.refresh(); });
})();

/* live chat (Admin → Settings): added once the page has finished loading, so it never slows the site down */
(function () {
  var t = document.getElementById("chatCode"); if (!t) return;
  var go = function () {
    Array.prototype.forEach.call(t.content.childNodes, function (n) {
      if (n.nodeName !== "SCRIPT") { if (n.nodeType === 1) document.body.appendChild(n.cloneNode(true)); return; }
      var s = document.createElement("script");
      Array.prototype.forEach.call(n.attributes, function (a) { s.setAttribute(a.name, a.value); });
      s.text = n.textContent; document.body.appendChild(s);
    });
  };
  var later = function () { if ("requestIdleCallback" in window) requestIdleCallback(go, { timeout: 2500 }); else setTimeout(go, 1200); };
  if (document.readyState === "complete") later(); else window.addEventListener("load", later);
})();
