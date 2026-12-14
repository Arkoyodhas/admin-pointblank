/* Tampilan pilih file: nama file, ukuran, pratinjau foto, tombol hapus, seret & lepas. */
(function () {
  'use strict';
  function fmtSize(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB'; }

  function bind(drop) {
    if (drop._fpBound) return;
    drop._fpBound = true;
    var input = drop.querySelector('.fp-input');
    var icon = drop.querySelector('.fp-icon');
    var title = drop.querySelector('.fp-title');
    var hint = drop.querySelector('.fp-hint');
    var clear = drop.querySelector('.fp-clear');
    var idle = { icon: icon.innerHTML, title: title.innerHTML, hint: hint.textContent };
    var maxBytes = parseInt(drop.getAttribute('data-max-bytes') || '0', 10);
    var url = null;

    function reset() {
      if (url) { URL.revokeObjectURL(url); url = null; }
      drop.classList.remove('has-file', 'is-error');
      icon.innerHTML = idle.icon; title.innerHTML = idle.title; hint.textContent = idle.hint;
      clear.hidden = true;
    }
    function update() {
      var f = input.files && input.files[0];
      if (!f) { reset(); return; }
      if (maxBytes && f.size > maxBytes) {
        input.value = ''; reset();
        drop.classList.add('is-error');
        hint.textContent = 'File terlalu besar (' + fmtSize(f.size) + '). Maksimal ' + fmtSize(maxBytes) + '.';
        return;
      }
      drop.classList.remove('is-error');
      drop.classList.add('has-file');
      if (url) URL.revokeObjectURL(url);
      if (/^image\//.test(f.type)) {
        url = URL.createObjectURL(f);
        icon.innerHTML = '<img src="' + url + '" alt="">';
      } else {
        icon.innerHTML = '<i class="bi ' + (/pdf$/i.test(f.name) ? 'bi-file-earmark-pdf' : 'bi-file-earmark-check') + '"></i>';
      }
      title.innerHTML = '';
      var name = document.createElement('span'); name.className = 'fp-name'; name.textContent = f.name;
      title.appendChild(name);
      hint.textContent = fmtSize(f.size) + ' \u00b7 ketuk untuk mengganti';
      clear.hidden = false;
    }
    input.addEventListener('change', update);
    clear.addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); input.value = ''; reset(); });
    ['dragenter', 'dragover'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.add('is-drag'); }); });
    ['dragleave', 'drop'].forEach(function (ev) { drop.addEventListener(ev, function () { drop.classList.remove('is-drag'); }); });
    var form = input.form;
    if (form) form.addEventListener('reset', function () { setTimeout(reset, 0); });
  }

  function init() { Array.prototype.forEach.call(document.querySelectorAll('[data-file-picker]'), bind); }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
