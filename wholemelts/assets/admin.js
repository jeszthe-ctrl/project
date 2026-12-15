/* Whole Melt Extracts admin — list editors and small helpers */
(function(){
  var n = Date.now();
  document.addEventListener('click', function(e){
    var b = e.target.closest('button,[data-copy]'); if(!b) return;
    if(b.hasAttribute('data-add')){
      var name = b.getAttribute('data-add');
      var tpl = document.querySelector('template[data-tpl="' + name + '"]');
      var box = document.querySelector('.rows[data-rows="' + name + '"]');
      var d = document.createElement('div'); d.innerHTML = tpl.innerHTML.replace(/__i__/g, 'n' + (n++));
      var row = d.firstElementChild; box.appendChild(row);
      var f = row.querySelector('input[type=text],textarea'); if(f) f.focus();
      return;
    }
    var item = b.closest('.row-item');
    if(item && b.hasAttribute('data-del')){ if(confirm('Remove this row? (Saved when you press Save.)')) item.remove(); return; }
    if(item && b.hasAttribute('data-up') && item.previousElementSibling){ item.parentNode.insertBefore(item, item.previousElementSibling); return; }
    if(item && b.hasAttribute('data-down') && item.nextElementSibling){ item.parentNode.insertBefore(item.nextElementSibling, item); return; }
    if(b.hasAttribute('data-copy')){
      var t = b.getAttribute('data-copy'), old = b.textContent;
      (navigator.clipboard ? navigator.clipboard.writeText(t) : Promise.reject()).then(function(){ b.textContent = 'Copied ✓'; setTimeout(function(){ b.textContent = old; }, 1500); }, function(){ prompt('Copy:', t); });
    }
  });
  /* row order is the DOM order: renumber names before submit so PHP keeps it */
  document.addEventListener('submit', function(e){
    e.target.querySelectorAll('.rows').forEach(function(box){
      var name = box.getAttribute('data-rows');
      Array.prototype.forEach.call(box.children, function(row, i){
        row.querySelectorAll('[name]').forEach(function(el){ el.name = el.name.replace(new RegExp('^' + name + '\\[[^\\]]+\\]'), name + '[' + i + ']'); });
      });
    });
    var btn = e.submitter; if(btn && !btn.name) setTimeout(function(){ btn.disabled = true; }, 0);
  });
  /* warn before leaving a changed form */
  var dirty = false;
  document.addEventListener('input', function(e){ if(e.target.closest('form.panel')) dirty = true; });
  document.addEventListener('submit', function(){ dirty = false; });
  window.addEventListener('beforeunload', function(e){ if(dirty){ e.preventDefault(); e.returnValue = ''; } });
})();
