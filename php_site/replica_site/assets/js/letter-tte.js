/* Form selesai permohonan: pratinjau & tempel kotak TTE ke file unggahan (memakai tte-stamp.js). */
(function () {
  'use strict';
  var cfg = window.LETTER_TTE || {};
  var form = document.getElementById('letterForm');
  if (!form || !window.TTEStamp) return;
  var doneBox = document.getElementById('doneBox'), waBox = document.getElementById('waBox'),
      tteBox = document.getElementById('tteBox'), tteToggle = document.getElementById('tteToggle'),
      fileInput = document.getElementById('letterFile'), canvas = document.getElementById('ttePreview'),
      submit = document.getElementById('letterSubmit'), applied = document.getElementById('tteApplied');

  function val(name) { var el = form.querySelector('[name="' + name + '"]:checked'); return el ? el.value : ''; }
  function sync() {
    doneBox.hidden = val('status') !== 'selesai';
    waBox.hidden = doneBox.hidden || val('delivery_mode') !== 'wa';
    tteBox.hidden = waBox.hidden || !tteToggle.checked;
    if (!tteBox.hidden) TTEStamp.draw(canvas, cfg);
  }
  form.addEventListener('change', sync);

  form.addEventListener('submit', function (e) {
    var needTte = val('status') === 'selesai' && val('delivery_mode') === 'wa' && tteToggle.checked && fileInput.files.length;
    if (!needTte) return;
    e.preventDefault();
    if (!window.PDFLib) { alert('Modul TTE belum termuat. Tunggu sebentar lalu coba lagi.'); return; }
    submit.disabled = true;
    submit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Membubuhkan TTE…';
    TTEStamp.stamp(fileInput.files[0], cfg, { page: document.getElementById('ttePage').value, pos: document.getElementById('ttePos').value }).then(function (f) {
      var dt = new DataTransfer(); dt.items.add(f); fileInput.files = dt.files;
      applied.value = '1';
      submit.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengunggah…';
      HTMLFormElement.prototype.submit.call(form);
    }).catch(function (err) {
      console.error(err);
      submit.disabled = false; submit.innerHTML = '<i class="bi bi-check-lg me-1"></i>Simpan Perubahan';
      alert('TTE gagal dibubuhkan: file PDF mungkin terkunci/rusak. Coba file lain atau kirim tanpa TTE.');
    });
  });

  sync();
})();
