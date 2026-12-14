<?php $phTitle = 'Pasang Aplikasi'; include BASE_PATH . '/views/partials/page_header.php';
$apk = setting('app_file_apk'); $win = setting('app_file_windows'); $iconV = setting('pwa_icons_v');
$icon = $iconV ? upload_url('pwa/icon-192.png') . '?v=' . $iconV : (setting('pwa_icon_192') ? upload_url(setting('pwa_icon_192')) : asset('img/pwa-192.png'));
$appName = setting('pwa_name', '') ?: setting('village_name'); ?>
<section class="section" data-testid="app-page">
  <div class="container" style="max-width:920px">
    <div class="ap-hero">
      <img src="<?= e($icon) ?>" width="96" height="96" alt="Ikon aplikasi <?= e($appName) ?>" class="ap-icon">
      <div>
        <h2 class="h3 mb-1"><?= e($appName) ?></h2>
        <p class="text-muted mb-3">Buka layanan, berita, dan pengumuman desa langsung dari layar utama, tanpa mengetik alamat website.</p>
        <button class="btn btn-primary btn-lg" id="apInstall" hidden data-testid="app-install-btn"><i class="bi bi-download me-1"></i>Pasang Aplikasi</button>
        <div class="ap-done small text-success" id="apDone" hidden><i class="bi bi-check-circle-fill me-1"></i>Aplikasi sudah terpasang di perangkat ini.</div>
      </div>
    </div>
    <div class="row g-3 mt-2">
      <div class="col-md-6"><div class="ap-card" id="apIos" data-testid="app-ios-guide">
        <h3 class="h6 fw-bold"><i class="bi bi-apple me-1"></i>iPhone & iPad (Safari)</h3>
        <ol class="ap-steps">
          <li><span class="ap-ill"><i class="bi bi-box-arrow-up"></i></span><span>Ketuk tombol <b>Bagikan</b> di bawah layar Safari.</span></li>
          <li><span class="ap-ill"><i class="bi bi-plus-square"></i></span><span>Gulir, lalu pilih <b>Tambahkan ke Layar Utama</b>.</span></li>
          <li><span class="ap-ill"><i class="bi bi-check2-square"></i></span><span>Ketuk <b>Tambah</b> di pojok kanan atas.</span></li>
        </ol>
      </div></div>
      <div class="col-md-6"><div class="ap-card">
        <h3 class="h6 fw-bold"><i class="bi bi-android2 me-1"></i>Android, <i class="bi bi-windows mx-1"></i>Windows & <i class="bi bi-apple mx-1"></i>Mac</h3>
        <p class="small mb-2">Buka halaman ini dengan Chrome atau Edge, lalu tekan <b>Pasang Aplikasi</b>. Bisa juga lewat menu <b>⋮</b> → <b>Instal aplikasi</b>. Di Mac Safari: menu <b>File → Tambahkan ke Dock</b>.</p>
        <div class="d-flex flex-wrap gap-2">
          <?php if ($apk): ?><a class="btn btn-success" href="<?= e(upload_url($apk)) ?>" download data-testid="app-apk-download"><i class="bi bi-android2 me-1"></i>Unduh APK Android</a><?php endif; ?>
          <?php if ($win): ?><a class="btn btn-outline-primary" href="<?= e(upload_url($win)) ?>" download data-testid="app-win-download"><i class="bi bi-windows me-1"></i>Unduh untuk Windows</a><?php endif; ?>
        </div>
        <?php if ($apk): ?><p class="small text-muted mt-2 mb-0">Saat memasang APK, Android mungkin meminta izin "Instal aplikasi tidak dikenal". Izinkan untuk browser Anda.</p><?php endif; ?>
      </div></div>
    </div>
  </div>
</section>
<style>
.ap-hero{display:flex;gap:1.5rem;align-items:center;padding:1.6rem;border-radius:24px;background:linear-gradient(135deg,rgba(15,107,78,.08),rgba(232,180,76,.12))}
.ap-icon{border-radius:24px;box-shadow:0 12px 30px -10px rgba(0,0,0,.35)}
.ap-card{height:100%;padding:1.3rem;border-radius:20px;background:var(--bs-body-bg,#fff);box-shadow:0 0 0 1px rgba(15,107,78,.1),0 16px 40px -30px rgba(0,0,0,.5)}
.ap-steps{list-style:none;padding:0;margin:0;counter-reset:s}
.ap-steps li{display:flex;align-items:center;gap:.8rem;padding:.55rem 0;border-bottom:1px solid rgba(0,0,0,.06);font-size:.92rem}
.ap-ill{flex:none;width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;background:#eef4ff;color:#0a66d8}
.ap-card.is-hl{box-shadow:0 0 0 2px var(--c-primary,#0f6b4e),0 16px 40px -30px rgba(0,0,0,.5)}
@media (max-width:575.98px){.ap-hero{flex-direction:column;text-align:center}}
</style>
<?php $inlineScript = ($inlineScript ?? '') . '<script>(function(){var b=document.getElementById("apInstall"),d=document.getElementById("apDone"),ev=null;
if(matchMedia("(display-mode: standalone)").matches||navigator.standalone){d.hidden=false;return;}
if(/iPhone|iPad|iPod/i.test(navigator.userAgent)){document.getElementById("apIos").classList.add("is-hl");}
addEventListener("beforeinstallprompt",function(e){e.preventDefault();ev=e;b.hidden=false;});
b.addEventListener("click",function(){if(!ev)return;ev.prompt();ev.userChoice.then(function(r){if(r.outcome==="accepted"){b.hidden=true;d.hidden=false;}ev=null;});});
addEventListener("appinstalled",function(){b.hidden=true;d.hidden=false;});})();</script>'; ?>
