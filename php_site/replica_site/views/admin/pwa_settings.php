<?php
include __DIR__ . '/_ab_style.php';
$site = rtrim(url(''), '/');
$pwab = 'https://www.pwabuilder.com/reportcard?site=' . rawurlencode($site);
$iconV = setting('pwa_icons_v');
$appLink = url('aplikasi');
?>
<form method="post" enctype="multipart/form-data" action="<?= url('admin/pwa/simpan') ?>" class="ab" data-testid="pwa-form">
  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div><h4 class="mb-0">Pengaturan Aplikasi</h4><div class="text-muted small">Website bisa dipasang seperti aplikasi di Android, iPhone, Mac, dan Windows.</div></div>
    <a class="btn btn-sm btn-outline-primary" href="<?= e($appLink) ?>" target="_blank" data-testid="pwa-public-link"><i class="bi bi-box-arrow-up-right me-1"></i>Halaman pasang aplikasi</a>
  </div>
  <div class="row g-3">
    <div class="col-lg-7"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-phone me-2"></i>Identitas aplikasi</h6></div><div class="acard-body row g-3">
      <div class="col-md-7"><label class="form-label small fw-semibold">Nama aplikasi</label><input class="form-control" name="pwa_name" maxlength="60" value="<?= e(setting('pwa_name', '') ?: setting('village_name')) ?>" data-testid="pwa-name"></div>
      <div class="col-md-5"><label class="form-label small fw-semibold">Nama di bawah ikon</label><input class="form-control" name="pwa_short_name" maxlength="14" value="<?= e(setting('pwa_short_name', '')) ?>" placeholder="maks. 14 huruf" data-testid="pwa-short"></div>
      <div class="col-12"><label class="form-label small fw-semibold">Deskripsi singkat</label><textarea class="form-control" name="pwa_description" rows="2" maxlength="200"><?= e(setting('pwa_description', '')) ?></textarea></div>
      <div class="col-6"><label class="form-label small fw-semibold">Warna bilah atas</label><input type="color" class="form-control form-control-color w-100" name="pwa_theme_color" value="<?= e(setting('pwa_theme_color', '') ?: setting('primary_color', '#0f6b4e')) ?>"></div>
      <div class="col-6"><label class="form-label small fw-semibold">Warna layar pembuka</label><input type="color" class="form-control form-control-color w-100" name="pwa_bg_color" value="<?= e(setting('pwa_bg_color', '') ?: '#ffffff') ?>"></div>
      <div class="col-12">
        <label class="form-label small fw-semibold">Ikon aplikasi (satu gambar persegi, minimal 512 × 512 piksel)</label>
        <div class="d-flex gap-3 align-items-center">
          <img src="<?= e($iconV ? upload_url('pwa/icon-192.png') . '?v=' . $iconV : (setting('pwa_icon_192') ? upload_url(setting('pwa_icon_192')) : asset('img/pwa-192.png'))) ?>" width="72" height="72" style="border-radius:18px;box-shadow:0 4px 14px rgba(0,0,0,.15)" alt="Ikon saat ini">
          <input class="form-control" type="file" name="pwa_icon" accept="image/png,image/jpeg,image/webp" data-testid="pwa-icon">
        </div>
        <div class="form-text">Semua ukuran (Android, iPhone, Mac, Windows, dan ikon adaptif) dibuat otomatis. Layar pembuka memakai ikon, nama, dan warna di atas.</div>
      </div>
    </div></div></div>
    <div class="col-lg-5"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-download me-2"></i>Cara warga memasang</h6></div><div class="acard-body small">
      <p class="mb-2">Bagikan alamat ini ke warga: <a href="<?= e($appLink) ?>" target="_blank"><b><?= e($appLink) ?></b></a></p>
      <ul class="ps-3 mb-0">
        <li><b>Android, Windows, Mac (Chrome/Edge):</b> tombol <b>Pasang Aplikasi</b> di halaman tersebut.</li>
        <li><b>iPhone & iPad:</b> panduan bergambar <i class="bi bi-box-arrow-up"></i> Bagikan → Tambahkan ke Layar Utama.</li>
        <li><b>Mac Safari:</b> menu File → Tambahkan ke Dock.</li>
      </ul>
      <div class="alert alert-light border small mt-3 mb-0">iPhone dan Mac tidak disediakan file unduhan karena App Store memerlukan akun pengembang berbayar.</div>
    </div></div></div>
    <?php $spMode = setting('splash_mode', '') ?: (setting('loader_enabled', '0') === '1' ? 'all' : 'off'); $spLogo = setting('splash_logo'); $spSize = max(56, min(220, (int) setting('splash_logo_size', '96'))); $spBg = setting('splash_bg', '') ?: '#fbf7ec'; ?>
    <div class="col-12"><div class="acard" data-testid="pwa-splash"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-phone-flip me-2"></i>Layar pembuka saat aplikasi dibuka</h6></div><div class="acard-body row g-4">
      <div class="col-lg-7 d-grid gap-3">
        <div><label class="form-label small fw-semibold d-block">Tampilkan layar pembuka</label>
          <div class="ab-seg" role="radiogroup"><?php foreach (['off' => 'Mati', 'app' => 'Hanya di aplikasi terpasang', 'all' => 'Aplikasi & browser'] as $v => $l): ?><label><input type="radio" name="splash_mode" value="<?= $v ?>"<?= $spMode === $v ? ' checked' : '' ?> data-testid="splash-mode-<?= $v ?>"><span><?= $l ?></span></label><?php endforeach; ?></div>
          <div class="form-text">Muncul sekali setiap aplikasi dibuka, paling lama 4 detik. Warga bisa mengetuk untuk langsung masuk.</div></div>
        <div>
          <label class="form-label small fw-semibold">Logo layar pembuka</label>
          <div class="d-flex gap-3 align-items-center">
            <?php if ($spLogo || setting('logo')): ?><img src="<?= e(upload_url($spLogo ?: setting('logo'))) ?>" width="72" height="72" style="object-fit:contain;border-radius:16px;background:#f2f2f4;padding:6px" alt="Logo pembuka saat ini" data-testid="splash-logo-current"><?php endif; ?>
            <input class="form-control" type="file" name="splash_logo" accept="image/png,image/jpeg,image/webp" data-testid="splash-logo-input">
          </div>
          <div class="form-text"><?= $spLogo ? 'Logo khusus aktif.' : 'Belum ada logo khusus, sekarang memakai logo desa.' ?> PNG transparan disarankan.<?php if ($spLogo): ?> <label class="ms-2"><input type="checkbox" name="remove_splash_logo" data-testid="splash-logo-remove"> kembali ke logo desa</label><?php endif; ?></div>
          <div class="form-check mt-2"><input class="form-check-input" type="checkbox" name="splash_as_icon" id="spIcon" data-testid="splash-as-icon"><label class="form-check-label small" for="spIcon">Pakai logo ini juga sebagai ikon aplikasi di layar HP (minimal 512 × 512 piksel)</label></div>
        </div>
        <div class="row g-2">
          <div class="col-md-6"><label class="form-label small fw-semibold">Judul</label><input class="form-control" name="splash_title" maxlength="60" value="<?= e(setting('splash_title', '')) ?>" placeholder="<?= e(setting('village_name')) ?>" data-testid="splash-title-input"></div>
          <div class="col-md-6"><label class="form-label small fw-semibold">Teks kecil</label><input class="form-control" name="splash_hint" maxlength="40" value="<?= e(setting('splash_hint', 'Ketuk untuk masuk')) ?>" data-testid="splash-hint-input"></div>
          <div class="col-md-8"><label class="form-label small fw-semibold">Ukuran logo: <span id="spSizeV"><?= $spSize ?></span> px</label><input type="range" class="form-range" name="splash_logo_size" min="56" max="220" step="4" value="<?= $spSize ?>" oninput="document.getElementById('spSizeV').textContent=this.value;document.getElementById('spPrevLogo')&&(document.getElementById('spPrevLogo').style.width=document.getElementById('spPrevLogo').style.height=(this.value*0.55)+'px')" data-testid="splash-size"></div>
          <div class="col-md-4"><label class="form-label small fw-semibold">Warna latar</label><input type="color" class="form-control form-control-color w-100" name="splash_bg" value="<?= e($spBg) ?>" oninput="document.getElementById('spPrev').style.background=this.value" data-testid="splash-bg"></div>
          <div class="col-12"><label class="small"><input type="checkbox" name="splash_bg_default"<?= setting('splash_bg', '') === '' ? ' checked' : '' ?>> Pakai latar gradasi bawaan</label></div>
        </div>
      </div>
      <div class="col-lg-5 d-flex justify-content-center">
        <div id="spPrev" data-testid="splash-preview" style="width:220px;height:420px;border-radius:34px;border:8px solid #1d1d1f;background:<?= setting('splash_bg', '') ? e($spBg) : 'radial-gradient(120% 90% at 50% 40%,#fbf7ec 0%,#efe7d2 45%,#d8e6dc 100%)' ?>;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:.6rem;box-shadow:0 20px 40px -20px rgba(0,0,0,.4)">
          <?php if ($spLogo || setting('logo')): ?><img id="spPrevLogo" src="<?= e(upload_url($spLogo ?: setting('logo'))) ?>" alt="" style="width:<?= round($spSize * .55) ?>px;height:<?= round($spSize * .55) ?>px;object-fit:contain"><?php endif; ?>
          <b style="font-size:.85rem;text-align:center;padding:0 1rem"><?= e(setting('splash_title', '') ?: setting('village_name')) ?></b>
          <small class="text-muted" style="font-size:.65rem"><?= e(setting('splash_hint', 'Ketuk untuk masuk')) ?></small>
        </div>
      </div>
    </div></div></div>
    <div class="col-12"><div class="acard" data-testid="pwa-store"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-box-seam me-2"></i>File APK Android & paket Windows</h6></div><div class="acard-body row g-4">
      <div class="col-lg-6">
        <ol class="small ps-3 mb-3">
          <li>Klik tombol di bawah. PWABuilder (gratis) terbuka dengan alamat website sudah terisi.</li>
          <li>Tunggu pemeriksaan selesai, lalu klik <b>Package for stores</b>.</li>
          <li>Pilih <b>Android</b> → <b>Generate Package</b>. Unduh ZIP, buka, ambil file <code>.apk</code> dan salin isi <code>assetlinks.json</code> (nama paket & SHA-256) ke kolom di samping.</li>
          <li>Untuk Windows pilih <b>Windows</b> → <b>Generate</b>, lalu unggah file <code>.msixbundle</code> atau ZIP-nya.</li>
          <li>Unggah file hasilnya di samping agar warga bisa mengunduh dari website.</li>
        </ol>
        <a class="btn btn-primary" href="<?= e($pwab) ?>" target="_blank" rel="noopener" data-testid="pwa-pwabuilder"><i class="bi bi-magic me-1"></i>Buka PWABuilder</a>
      </div>
      <div class="col-lg-6 d-grid gap-3">
        <?php foreach (['apk' => ['bi-android2', 'File APK Android', '.apk'], 'windows' => ['bi-windows', 'Paket Windows', '.msix,.msixbundle,.appx,.zip']] as $k => [$ic, $lb, $acc]): ?>
        <div>
          <label class="form-label small fw-semibold"><i class="bi <?= $ic ?> me-1"></i><?= $lb ?></label>
          <?php if (setting("app_file_$k")): ?><div class="small mb-1"><a href="<?= e(upload_url(setting("app_file_$k"))) ?>" download><?= e(basename(setting("app_file_$k"))) ?></a> · <label><input type="checkbox" name="remove_app_<?= $k ?>"> hapus</label></div><?php endif; ?>
          <input class="form-control" type="file" name="app_<?= $k ?>" accept="<?= $acc ?>" data-testid="pwa-file-<?= $k ?>">
        </div>
        <?php endforeach; ?>
        <div class="row g-2">
          <div class="col-md-5"><label class="form-label small fw-semibold">Nama paket Android</label><input class="form-control" name="android_package" value="<?= e(setting('android_package')) ?>" placeholder="id.desa.aplikasi" data-testid="pwa-package"></div>
          <div class="col-md-7"><label class="form-label small fw-semibold">Sidik jari SHA-256</label><input class="form-control font-monospace small" name="android_sha256" value="<?= e(setting('android_sha256')) ?>" placeholder="AB:CD:…" data-testid="pwa-sha"></div>
          <div class="col-12 form-text">Dipakai untuk file verifikasi <code>/.well-known/assetlinks.json</code> agar APK terbuka tanpa bilah alamat browser.<?= is_file(BASE_PATH . '/.well-known/assetlinks.json') ? ' <span class="text-success"><i class="bi bi-check-circle-fill"></i> File verifikasi aktif.</span>' : '' ?></div>
        </div>
      </div>
    </div></div></div>
    <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary btn-lg px-4" data-testid="pwa-save"><i class="bi bi-check-lg me-1"></i>Simpan</button></div>
  </div>
</form>
