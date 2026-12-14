<div class="row g-4">
  <div class="col-lg-6">
    <div class="acard">
      <div class="acard-head"><h6 class="mb-0"><i class="bi bi-qr-code me-2 text-primary"></i>Pengaturan QR Code</h6></div>
      <div class="acard-body">
        <form method="get" action="<?= url('admin/qr') ?>" data-testid="qr-form">
          <div class="mb-3">
            <label class="form-label small">Teks / URL</label>
            <textarea name="text" class="form-control" rows="3" data-testid="qr-text" required><?= e($text) ?></textarea>
            <div class="form-text small">Bisa berupa URL website, link WhatsApp, teks bebas, dsb. Default: <code><?= e($baseUrl) ?></code></div>
          </div>
          <div class="row g-2 mb-3">
            <div class="col-md-4">
              <label class="form-label small">Ukuran (px)</label>
              <input type="number" name="size" min="120" max="1024" value="<?= (int)$size ?>" class="form-control form-control-sm" data-testid="qr-size">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Warna QR</label>
              <input type="color" name="color" value="#<?= e($color) ?>" class="form-control form-control-sm form-control-color" data-testid="qr-color">
            </div>
            <div class="col-md-4">
              <label class="form-label small">Warna Latar</label>
              <input type="color" name="bg" value="#<?= e($bg) ?>" class="form-control form-control-sm form-control-color" data-testid="qr-bg">
            </div>
          </div>
          <div class="row g-2 mb-3">
            <?php foreach ([
              ['Website', $baseUrl],
              ['Halaman Berita', $baseUrl . 'berita'],
              ['Layanan Online', $baseUrl . 'layanan'],
              ['Transparansi', $baseUrl . 'transparansi'],
              ['IDM', $baseUrl . 'idm'],
              ['Bansos', $baseUrl . 'bansos'],
            ] as [$lab, $u]): ?>
            <div class="col-6 col-md-4"><button type="button" onclick="document.querySelector('[data-testid=\'qr-text\']').value='<?= e($u) ?>';this.form.submit()" class="btn btn-sm btn-outline-secondary w-100"><?= e($lab) ?></button></div>
            <?php endforeach; ?>
          </div>
          <button class="btn btn-primary w-100" data-testid="qr-generate"><i class="bi bi-arrow-clockwise me-1"></i>Generate QR</button>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="acard">
      <div class="acard-head d-flex justify-content-between align-items-center">
        <h6 class="mb-0"><i class="bi bi-image me-2 text-primary"></i>Hasil QR Code</h6>
        <div class="d-flex gap-2">
          <a href="<?= e($qrUrl) ?>" download="qrcode-desa.png" class="btn btn-sm btn-outline-primary" id="qrDownload" data-testid="qr-download"><i class="bi bi-download me-1"></i>Unduh PNG</a>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="qrPrint" data-testid="qr-print"><i class="bi bi-printer me-1"></i>Cetak</button>
        </div>
      </div>
      <div class="acard-body text-center py-4">
        <div style="position:relative;display:inline-block" data-testid="qr-wrap">
          <img src="<?= e($qrUrl) ?>" alt="QR Code" id="qrImg" class="img-fluid" style="max-width:320px;border:1px solid #e5e7eb;border-radius:12px;padding:12px;background:#fff" data-testid="qr-image">
          <?php $logoSrc = (setting('logo') ?: setting('logo_path')) ? upload_url(setting('logo') ?: setting('logo_path')) : (setting('pwa_icon_192') ? upload_url(setting('pwa_icon_192')) : ''); ?>
          <?php if ($logoSrc): ?>
          <img src="<?= e($logoSrc) ?>" alt="Logo Desa" id="qrLogo" style="position:absolute;left:50%;top:50%;transform:translate(-50%,-50%);width:22%;height:22%;object-fit:contain;background:#fff;padding:5px;border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.12)" data-testid="qr-logo">
          <?php endif; ?>
        </div>
        <script src="<?= asset('vendor/qrcode/qrcode.js') ?>"></script>
        <script>
        /* QR dibuat di browser lalu logo desa digambar di tengah, sehingga file unduhan & cetak ikut berlogo. */
        (function () {
          var TEXT = <?= json_encode($text, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>, SIZE = <?= (int) $size ?>;
          var hex = function (v, d) { return /^[0-9a-f]{6}$/i.test(v) ? '#' + v : d; };
          var FG = hex(<?= json_encode($color) ?>, '#0f6b4e'), BG = hex(<?= json_encode($bg) ?>, '#ffffff');
          var img = document.getElementById('qrImg'), logoEl = document.getElementById('qrLogo');
          var dl = document.getElementById('qrDownload'), out = null;
          function render(logo) {
            if (!window.qrcode) return;
            var q = qrcode(0, 'H'); q.addData(TEXT); q.make();
            var n = q.getModuleCount(), quiet = 4, cell = Math.max(2, Math.floor(SIZE / (n + quiet * 2))), dim = cell * (n + quiet * 2);
            var c = document.createElement('canvas'); c.width = c.height = dim;
            var x = c.getContext('2d');
            x.fillStyle = BG; x.fillRect(0, 0, dim, dim); x.fillStyle = FG;
            for (var r = 0; r < n; r++) for (var k = 0; k < n; k++) if (q.isDark(r, k)) x.fillRect((k + quiet) * cell, (r + quiet) * cell, cell, cell);
            if (logo) {
              var box = Math.round(dim * 0.22), pad = Math.round(box * 0.12), cx = dim / 2, rad = Math.round(box * 0.2);
              x.fillStyle = '#fff';
              x.beginPath();
              if (x.roundRect) x.roundRect(cx - box / 2, cx - box / 2, box, box, rad); else x.rect(cx - box / 2, cx - box / 2, box, box);
              x.fill();
              var s = box - pad * 2, ratio = logo.naturalWidth / logo.naturalHeight || 1, w = ratio >= 1 ? s : s * ratio, h = ratio >= 1 ? s / ratio : s;
              try { x.drawImage(logo, cx - w / 2, cx - h / 2, w, h); } catch (e) {}
            }
            try { out = c.toDataURL('image/png'); } catch (e) { out = null; }
            if (!out) return;
            img.src = out; dl.href = out;
            if (logoEl) logoEl.hidden = true;
          }
          if (logoEl) {
            var L = new Image();
            L.onload = function () { render(L); };
            L.onerror = function () { render(null); };
            L.src = logoEl.getAttribute('src');
          } else render(null);
          document.getElementById('qrPrint').addEventListener('click', function () {
            var src = out || img.src, w = window.open('', '_blank');
            if (!w) return;
            w.document.write('<!doctype html><title>Cetak QR</title><style>body{margin:0;display:grid;place-items:center;min-height:100vh}img{width:70mm;height:70mm;image-rendering:pixelated}</style><img src="' + src + '" onload="setTimeout(function(){print()},200)">');
            w.document.close();
          });
        })();
        </script>
        <p class="text-muted small mt-3 mb-0"><strong>Scan untuk membuka:</strong><br><code class="text-break"><?= e($text) ?></code></p>
        <p class="small mt-3 mb-0">
          <span class="badge bg-info-subtle text-info-emphasis">Tips</span>
          Gunakan QR ini untuk tempel di kantor desa, brosur, papan pengumuman, kartu nama perangkat, atau kaos acara — supaya warga bisa akses website tanpa mengetik URL.
        </p>
      </div>
    </div>
  </div>
</div>
