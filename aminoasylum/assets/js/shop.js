/* Amino Asylum Online — cart, checkout and payment pages. No dependencies; the server re-checks everything. */
(function () {
  "use strict";
  var $ = function (s, r) { return (r || document).querySelector(s); };
  var $$ = function (s, r) { return Array.prototype.slice.call((r || document).querySelectorAll(s)); };
  var fmt = function (v) { return "$" + v.toLocaleString("en-US", { minimumFractionDigits: 2, maximumFractionDigits: 2 }); };

  /* quantity steppers: snap to the product's minimum and multiples */
  $$(".stepper").forEach(function (s) {
    var input = $("input", s);
    $$(".st-btn", s).forEach(function (b) {
      b.addEventListener("click", function () {
        var step = Math.abs(+b.dataset.step) || 1, min = +b.dataset.min || 1;
        var v = (parseInt(input.value, 10) || min) + (+b.dataset.step);
        input.value = Math.max(min, Math.round(v / step) * step);
        input.dispatchEvent(new Event("input", { bubbles: true }));
      });
    });
  });

  /* product page: unit price follows the quantity breaks */
  var price = $(".price-now");
  if (price) {
    var ladder = JSON.parse(price.dataset.ladder || "[]"), amt = $(".amt", price), q = $(".addform input[name=qty]");
    var rows = $$(".ladder tbody tr");
    var mark = function () {
      var n = parseInt(q.value, 10) || 1, u = ladder[0][1], at = 0;
      ladder.forEach(function (t, i) { if (n >= t[0]) { u = t[1]; at = i; } });
      amt.textContent = fmt(+u);
      rows.forEach(function (r, i) { r.classList.toggle("on", i === at); });
    };
    if (q) { q.addEventListener("input", mark); mark(); }
  }

  /* product photos */
  $$(".gal-t").forEach(function (b) {
    b.addEventListener("click", function () {
      var img = $(".gal-main img"); if (!img) return;
      img.removeAttribute("srcset"); img.src = b.dataset.src;
      $$(".gal-t").forEach(function (x) { x.setAttribute("aria-current", x === b ? "true" : "false"); });
    });
  });

  /* checkout: shipping, payment discount and total follow the choices */
  var dataEl = $("#coData");
  if (dataEl) {
    var CO = JSON.parse(dataEl.textContent), form = $("#coForm");
    var country = function () { var c = $("#country"); return c ? c.value : ""; };
    var picked = function (name) { var r = $("input[name=" + name + "]:checked", form); return r ? r.value : ""; };
    var update = function () {
      var c = country(), rates = CO.ship[c], m = picked("ship_method") || "standard", p = picked("payment");
      $$("[data-ship]").forEach(function (el) { el.textContent = rates ? (rates[el.dataset.ship] > 0 ? fmt(rates[el.dataset.ship]) : CO.free) : ""; });
      $$("#payList .choice").forEach(function (l) {
        var ok = !c || l.dataset.countries === "*" || l.dataset.countries.split(",").indexOf(c) > -1;
        l.hidden = !ok; if (!ok) $("input", l).checked = false;
      });
      var disc = Math.round(CO.goods * (CO.disc[p] || 0)) / 100, ship = rates ? rates[m] : 0;
      $("#discRow").hidden = !(disc > 0);
      $("#discAmt").textContent = "−" + fmt(disc);
      $("#discLbl").textContent = CO.discLabel + " (" + (CO.disc[p] || 0) + "%)";
      $("#shipAmt").textContent = rates ? (ship > 0 ? fmt(ship) : CO.free) : "—";
      $("#totAmt").textContent = fmt(Math.round((CO.goods - disc + ship) * 100) / 100);
      var btn = $("#placeBtn span");
      if (btn) { btn.dataset.std = btn.dataset.std || btn.textContent; btn.textContent = CO.btc.indexOf(p) > -1 ? $("#placeBtn").dataset.btc : btn.dataset.std; }
    };
    form.addEventListener("change", update);
    update();
    /* one submission only, and the browser's own checks first (required fields, email, phone) */
    form.addEventListener("submit", function (e) {
      if (!form.checkValidity()) {
        e.preventDefault(); form.classList.add("was-validated");
        var bad = $("input:invalid, select:invalid, textarea:invalid", form); if (bad) { bad.focus(); if (bad.reportValidity) bad.reportValidity(); }
        return;
      }
      var b = $("#placeBtn"); if (b.disabled) { e.preventDefault(); return; }
      setTimeout(function () { b.disabled = true; }, 0);
    });
    var errs = $("#errs"); if (errs) errs.focus();
  }

  /* Bitcoin order page: QR code, copy buttons, countdown and a quiet check for the payment */
  var box = $("#payBox");
  if (box) {
    $$(".copy").forEach(function (b) {
      b.addEventListener("click", function () {
        var v = b.dataset.copy, label = b.textContent, done = function () { b.textContent = "✓"; setTimeout(function () { b.textContent = label; }, 1600); };
        if (navigator.clipboard && window.isSecureContext) navigator.clipboard.writeText(v).then(done, function () { window.prompt("Copy:", v); });
        else window.prompt("Copy:", v);
      });
    });
    var qrEl = $("#qr");
    var draw = function () {
      if (!qrEl || !window.qrcode) return;
      var qr = window.qrcode(0, "M"); qr.addData(qrEl.dataset.uri); qr.make();
      var n = qr.getModuleCount(), q = 3, w = n + q * 2, d = "";
      for (var r = 0; r < n; r++) for (var c = 0; c < n; c++) if (qr.isDark(r, c)) d += "M" + (c + q) + " " + (r + q) + "h1v1h-1z";
      qrEl.innerHTML = '<svg viewBox="0 0 ' + w + " " + w + '" role="img" aria-label="Bitcoin payment QR code" shape-rendering="crispEdges"><rect width="' + w + '" height="' + w + '" fill="#fff"/><path d="' + d + '" fill="#000"/></svg>';
    };
    if (window.qrcode) draw(); else window.addEventListener("load", draw);
    var cd = $("#countdown");
    if (cd) {
      var end = Date.now() + (+cd.dataset.left) * 1000;
      var tick = function () {
        var left = Math.max(0, Math.round((end - Date.now()) / 1000));
        cd.textContent = String(Math.floor(left / 60)).padStart(2, "0") + ":" + String(left % 60).padStart(2, "0");
        if (left > 0) setTimeout(tick, 1000); else location.reload();
      };
      tick();
    }
    var started = Date.now(), fails = 0;
    var poll = function () {
      fetch(box.dataset.status, { cache: "no-store" }).then(function (r) { return r.json(); }).then(function (d) {
        if (d.state !== box.dataset.state || String(d.quoted) !== box.dataset.quoted) { location.reload(); return; }
        if (["confirmed", "short"].indexOf(d.state) > -1 || d.status === "cancelled") return;
        if (Date.now() - started < 3 * 3600e3) setTimeout(poll, d.state === "seen" ? 30000 : 15000);
      }).catch(function () { if (++fails < 20) setTimeout(poll, 30000); });
    };
    setTimeout(poll, 1500);
  }
})();
