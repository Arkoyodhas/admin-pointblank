/* Gambar kotak TTE (QR + penanda tangan) dan tempel ke PDF/gambar di browser (pdf-lib). */
(function () {
  'use strict';
  var INK = '#1f3a93';

  function qr(ctx, cfg, x, y, size) {
    if (typeof qrcode !== 'function') return;
    var q = qrcode(0, cfg.logoImg ? 'H' : 'M'); q.addData(cfg.verifyUrl || ''); q.make();
    var n = q.getModuleCount(), cell = size / (n + 2);
    ctx.fillStyle = '#fff'; ctx.fillRect(x, y, size, size);
    ctx.fillStyle = '#111';
    for (var r = 0; r < n; r++) for (var c = 0; c < n; c++) if (q.isDark(r, c)) ctx.fillRect(x + (c + 1) * cell, y + (r + 1) * cell, Math.ceil(cell), Math.ceil(cell));
    var img = cfg.logoImg;
    if (img && img.complete && img.naturalWidth) {
      var d = size * 0.24, cx = x + size / 2, cy = y + size / 2;
      ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(cx, cy, d * 0.62, 0, Math.PI * 2); ctx.fill();
      try { ctx.drawImage(img, cx - d / 2, cy - d / 2, d, d); } catch (e) {}
      ctx.fillStyle = '#111';
    }
  }
  function wrap(ctx, text, x, y, w, lh) {
    var line = '';
    text.split(' ').forEach(function (word) {
      var t = line ? line + ' ' + word : word;
      if (ctx.measureText(t).width > w && line) { ctx.fillText(line, x, y); line = word; y += lh; } else line = t;
    });
    ctx.fillText(line, x, y);
  }
  function draw(cv, cfg) {
    var ctx = cv.getContext('2d');
    ctx.clearRect(0, 0, cv.width, cv.height);
    ctx.fillStyle = '#fff'; ctx.strokeStyle = INK; ctx.lineWidth = 4;
    ctx.beginPath();
    if (ctx.roundRect) ctx.roundRect(4, 4, cv.width - 8, cv.height - 8, 22); else ctx.rect(4, 4, cv.width - 8, cv.height - 8);
    ctx.fill(); ctx.stroke();
    qr(ctx, cfg, 30, 30, 300);
    ctx.fillStyle = '#111'; ctx.textAlign = 'left'; ctx.textBaseline = 'alphabetic';
    ctx.font = '28px Arial, sans-serif'; ctx.fillText('Ditandatangani secara elektronik oleh:', 360, 70);
    ctx.font = '700 36px Arial, sans-serif'; wrap(ctx, cfg.title || '', 360, 125, 510, 40);
    ctx.font = '700 40px Arial, sans-serif'; ctx.fillText((cfg.name || '').slice(0, 26), 360, 225);
    ctx.font = '26px Arial, sans-serif'; ctx.fillStyle = '#333';
    ctx.fillText('Kode verifikasi: ' + (cfg.code || ''), 360, 285);
    ctx.fillText('Pindai QR untuk cek keaslian surat', 360, 322);
    return cv;
  }
  function png(cv) { return new Promise(function (ok) { cv.toBlob(function (b) { b.arrayBuffer().then(ok); }, 'image/png'); }); }

  /** opt.page: 'last' | 'first' | 'all'; opt.pos: 'right' | 'center' | 'left'. */
  async function stamp(file, cfg, opt) {
    opt = opt || {};
    var PDFLib = window.PDFLib, bytes = await file.arrayBuffer(), pdf;
    if (file.type === 'application/pdf' || /\.pdf$/i.test(file.name)) {
      pdf = await PDFLib.PDFDocument.load(bytes, { ignoreEncryption: true });
    } else {
      pdf = await PDFLib.PDFDocument.create();
      var img = file.type === 'image/png' ? await pdf.embedPng(bytes) : await pdf.embedJpg(bytes);
      var w = 595.28, h = img.height * (w / img.width), page = pdf.addPage([w, h]);
      page.drawImage(img, { x: 0, y: 0, width: w, height: h });
    }
    var cv = document.createElement('canvas'); cv.width = 900; cv.height = 360; draw(cv, cfg);
    var box = await pdf.embedPng(await png(cv));
    var pages = pdf.getPages(), mode = opt.page || 'last', pos = opt.pos || 'right';
    (mode === 'all' ? pages : [mode === 'first' ? pages[0] : pages[pages.length - 1]]).forEach(function (p) {
      var pw = p.getWidth(), sw = Math.min(250, pw * 0.45), sh = sw * 0.4, m = 28;
      p.drawImage(box, { x: pos === 'left' ? m : pos === 'center' ? (pw - sw) / 2 : pw - sw - m, y: m, width: sw, height: sh });
    });
    pdf.setSubject('TTE ' + (cfg.code || ''));
    var out = await pdf.save();
    return new File([out], (file.name.replace(/\.[^.]+$/, '') || 'surat') + '-tte.pdf', { type: 'application/pdf' });
  }

  window.TTEStamp = { draw: draw, stamp: stamp };
})();
