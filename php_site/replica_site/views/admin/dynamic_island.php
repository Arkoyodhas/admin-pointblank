<?php
include __DIR__ . '/_ab_style.php';
$cfg = IslandController::config();
$onTabs = array_column($cfg['tabs'], 'key');
$sw = fn(string $name, string $label, string $hint, bool $on) => '<div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="' . $name . '" id="' . $name . '"' . ($on ? ' checked' : '') . ' data-testid="island-' . str_replace('_', '-', $name) . '"><label class="form-check-label" for="' . $name . '">' . $label . ($hint ? '<br><small class="text-muted">' . $hint . '</small>' : '') . '</label></div>';
$seg = fn(string $name, array $opts, string $cur) => '<div class="ab-seg" role="radiogroup">' . implode('', array_map(fn($v, $l) => '<label><input type="radio" name="' . $name . '" value="' . $v . '"' . ($cur === $v ? ' checked' : '') . ' data-testid="island-' . str_replace('_', '-', $name) . '-' . $v . '"><span>' . $l . '</span></label>', array_keys($opts), $opts)) . '</div>';
?>
<style>
.di-adm-prev{display:flex;align-items:center;gap:.55rem;padding:.5rem .9rem .5rem .5rem;border-radius:999px;background:#111114;color:#f5f5f7;width:max-content;box-shadow:0 12px 30px -12px rgba(0,0,0,.5);font:600 .9rem -apple-system,"SF Pro Text",ui-sans-serif,system-ui,sans-serif}
.di-adm-prev .d{width:28px;height:28px;border-radius:50%;background:var(--pa,#0a84ff);display:grid;place-items:center;color:#fff}
.di-adm-prev small{color:rgba(235,235,245,.6);font-weight:500}
.di-adm-tabs{display:grid;gap:.5rem;max-width:760px}
.di-adm-tab{display:flex;gap:.6rem;align-items:center;padding:.55rem .75rem;border-radius:14px;background:var(--f);transition:transform .2s,box-shadow .2s,opacity .2s}
.di-adm-tab.is-drag{opacity:.5}
.di-adm-tab.is-over{box-shadow:0 0 0 2px var(--b)}
.di-adm-grip{cursor:grab;color:#86868b;font-size:1.1rem;padding:0 .15rem}
.di-adm-no{width:22px;text-align:center;font-weight:700;color:#86868b;font-size:.85rem}
.di-adm-mv{border:0;background:transparent;width:30px;height:30px;border-radius:8px;color:#555}
.di-adm-mv:hover{background:rgba(0,0,0,.06)}
.di-adm-tab>i{width:30px;height:30px;border-radius:9px;display:grid;place-items:center;background:var(--b);color:#fff;flex:0 0 30px}
.di-adm-tab .form-control{min-height:34px!important;padding:.25rem .6rem;font-size:.85rem}
</style>
<form method="post" action="<?= url('admin/dynamic-island/simpan') ?>" class="ab" data-testid="island-admin-form">
  <?= csrf_field() ?>
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div><h4 class="mb-0">Dynamic Island</h4><div class="text-muted small">Panel ringkas di kiri bawah layar warga. Semua fitur tambahan disimpan di sini agar tampilan website tetap bersih.</div></div>
    <div class="di-adm-prev" style="--pa:<?= e($cfg['accent']) ?>" data-testid="island-admin-preview"><span class="d"><i class="bi bi-stars"></i></span><span>09:41</span><small>Ashar 15:12</small></div>
  </div>
  <div class="row g-3">
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-toggles me-2"></i>Umum</h6></div><div class="acard-body">
      <?= $sw('di_enabled', 'Tampilkan Dynamic Island', 'Pil kecil di kiri bawah. Warga mengetuknya untuk membuka panel.', IslandController::enabled()) ?>
      <?= $sw('di_stash_enabled', 'Sambutan & Perangkat Desa tampil sekali', 'Setelah pernah dilihat, saat web dibuka lagi bagian itu otomatis terbang seperti bintang ke island dan tersimpan di Pages. Warga bisa menampilkannya lagi di website dari island.', setting('di_stash_enabled', '1') === '1') ?>
      <?= $sw('di_mascot', 'Karakter penyapa saat warga diam (AFK)', 'Karakter kecil muncul dari island, melihat ke kiri-kanan lalu melambai menyapa.', $cfg['mascot']) ?>
      <?= $sw('di_absorb_feedback', 'Pindahkan tombol Masukan ke island', 'Tombol bulat ungu Masukan disembunyikan; warga membukanya dari Notifications.', setting('di_absorb_feedback', '1') === '1') ?>
      <div class="row g-2 mt-1">
        <div class="col-sm-6"><label class="form-label small fw-semibold">Karakter muncul setelah diam (detik)</label><input type="number" min="10" max="300" class="form-control" name="di_afk_seconds" value="<?= e((string) $cfg['afk']) ?>" data-testid="island-afk-seconds"></div>
        <div class="col-sm-6"><label class="form-label small fw-semibold d-block">Tampil di</label><?= $seg('di_scope', ['all' => 'Semua halaman', 'home' => 'Beranda saja'], setting('di_scope', 'all')) ?></div>
        <div class="col-12"><label class="form-label small fw-semibold">Pesan sambutan di General</label><input class="form-control" name="di_greeting" maxlength="160" value="<?= e($cfg['greeting']) ?>" placeholder="Contoh: Selamat datang di layanan digital desa." data-testid="island-greeting"></div>
      </div>
    </div></div></div>
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-palette me-2"></i>Tampilan bawaan</h6></div><div class="acard-body d-grid gap-3">
      <div><label class="form-label small fw-semibold d-block">Tema</label><?= $seg('di_theme', ['dark' => 'Gelap', 'light' => 'Terang', 'auto' => 'Ikuti perangkat'], $cfg['theme']) ?></div>
      <div><label class="form-label small fw-semibold d-block">Info di pil</label><?= $seg('di_pill', ['auto' => 'Otomatis', 'time' => 'Jam', 'prayer' => 'Sholat', 'date' => 'Tanggal'], $cfg['pill']) ?></div>
      <div class="row g-2">
        <div class="col-6"><label class="form-label small fw-semibold">Warna aksen</label><input type="color" class="form-control form-control-color w-100" name="di_accent" value="<?= e($cfg['accent']) ?>" data-testid="island-accent"></div>
        <div class="col-6"><label class="form-label small fw-semibold">Menu dibuka pertama</label><select class="form-select" name="di_default_tab" data-testid="island-default-tab"><?php foreach (IslandController::order() as $k): ?><option value="<?= $k ?>"<?= $cfg['defaultTab'] === $k ? ' selected' : '' ?>><?= e(IslandController::label($k)) ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="small text-muted">Warga tetap bisa mengubah tema, warna, dan ukuran island untuk perangkatnya sendiri.</div>
    </div></div></div>
    <div class="col-12"><div class="acard"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-ui-checks-grid me-2"></i>Menu di dalam island</h6></div><div class="acard-body">
      <div class="small text-muted mb-3">Urutan di sini = urutan menu yang dilihat warga. Geser baris (tahan ikon <i class="bi bi-grip-vertical"></i>) atau pakai tombol panah. Centang menu yang boleh tampil, dan ganti namanya bila perlu (kosongkan untuk nama bawaan).</div>
      <div class="di-adm-tabs" id="diAdmTabs" data-testid="island-order-list">
        <?php foreach (IslandController::order() as $i => $k): [$ic, $lb, $sub] = IslandController::TABS[$k]; $custom = IslandController::label($k) !== $lb ? IslandController::label($k) : ''; ?>
        <div class="di-adm-tab" draggable="true" data-testid="island-tab-row-<?= $k ?>">
          <input type="hidden" name="di_order[]" value="<?= $k ?>">
          <span class="di-adm-grip" title="Geser untuk mengatur urutan"><i class="bi bi-grip-vertical"></i></span>
          <span class="di-adm-no"><?= $i + 1 ?></span>
          <input class="form-check-input m-0" type="checkbox" name="di_tabs[]" value="<?= $k ?>"<?= in_array($k, $onTabs, true) || $k === 'settings' ? ' checked' : '' ?><?= $k === 'settings' ? ' disabled title="Pengaturan selalu tampil"' : '' ?> data-testid="island-tab-check-<?= $k ?>">
          <i class="bi <?= $ic ?>"></i>
          <span class="flex-grow-1"><input class="form-control" name="di_label_<?= $k ?>" maxlength="24" value="<?= e($custom) ?>" placeholder="<?= e($lb) ?>" data-testid="island-label-<?= $k ?>"><small class="text-muted"><?= e($sub) ?></small></span>
          <button type="button" class="di-adm-mv" data-mv="-1" aria-label="Naikkan" data-testid="island-up-<?= $k ?>"><i class="bi bi-chevron-up"></i></button>
          <button type="button" class="di-adm-mv" data-mv="1" aria-label="Turunkan" data-testid="island-down-<?= $k ?>"><i class="bi bi-chevron-down"></i></button>
        </div>
        <?php endforeach; ?>
      </div>
      <script>
      (function () {
        var list = document.getElementById('diAdmTabs'), drag = null;
        function renumber() { Array.prototype.forEach.call(list.children, function (r, i) { r.querySelector('.di-adm-no').textContent = i + 1; }); }
        list.addEventListener('click', function (e) {
          var b = e.target.closest('[data-mv]'); if (!b) return;
          var row = b.closest('.di-adm-tab'), dir = +b.getAttribute('data-mv');
          if (dir < 0 && row.previousElementSibling) list.insertBefore(row, row.previousElementSibling);
          if (dir > 0 && row.nextElementSibling) list.insertBefore(row.nextElementSibling, row);
          renumber();
        });
        list.addEventListener('dragstart', function (e) { drag = e.target.closest('.di-adm-tab'); if (drag) { drag.classList.add('is-drag'); e.dataTransfer.effectAllowed = 'move'; } });
        list.addEventListener('dragend', function () { if (drag) drag.classList.remove('is-drag'); drag = null; Array.prototype.forEach.call(list.children, function (r) { r.classList.remove('is-over'); }); renumber(); });
        list.addEventListener('dragover', function (e) {
          var over = e.target.closest('.di-adm-tab'); if (!drag || !over || over === drag) return;
          e.preventDefault();
          var r = over.getBoundingClientRect();
          list.insertBefore(drag, e.clientY > r.top + r.height / 2 ? over.nextSibling : over);
        });
      })();
      </script>
    </div></div></div>
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-moon-stars me-2"></i>Jadwal sholat (lokasi desa)</h6></div><div class="acard-body row g-2">
      <div class="col-6"><label class="form-label small fw-semibold">Lintang</label><input class="form-control" name="di_prayer_lat" value="<?= e(setting('di_prayer_lat', '')) ?>" placeholder="<?= e(setting('map_lat', '-7.25')) ?>" data-testid="island-lat"></div>
      <div class="col-6"><label class="form-label small fw-semibold">Bujur</label><input class="form-control" name="di_prayer_lng" value="<?= e(setting('di_prayer_lng', '')) ?>" placeholder="<?= e(setting('map_lng', '112.75')) ?>" data-testid="island-lng"></div>
      <div class="col-12"><label class="form-label small fw-semibold">Nama lokasi</label><input class="form-control" name="di_prayer_place" maxlength="60" value="<?= e(setting('di_prayer_place', '')) ?>" placeholder="<?= e(setting('village_name')) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Sudut Subuh</label><input type="number" step="0.5" class="form-control" name="di_prayer_fajr" value="<?= e((string) $cfg['prayer']['fajr']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Sudut Isya</label><input type="number" step="0.5" class="form-control" name="di_prayer_isha" value="<?= e((string) $cfg['prayer']['isha']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Ihtiyat (menit)</label><input type="number" min="0" max="5" class="form-control" name="di_prayer_ihtiyat" value="<?= e((string) $cfg['prayer']['ihtiyat']) ?>"></div>
      <div class="col-6 col-md-3"><label class="form-label small fw-semibold">Ingatkan (menit)</label><input type="number" min="0" max="30" class="form-control" name="di_prayer_remind" value="<?= e((string) $cfg['prayer']['remind']) ?>"></div>
      <div class="col-12 form-text">Kosongkan lintang/bujur untuk memakai titik peta desa di Pengaturan Website. Bawaan mengikuti Kemenag RI (Subuh 20°, Isya 18°).</div>
    </div></div></div>
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-app-indicator me-2"></i>Pemberitahuan di island</h6></div><div class="acard-body">
      <?= $sw('di_hud_welcome', 'Sapaan saat pertama dibuka', 'Island membesar sebentar menampilkan salam.', $cfg['hud']['welcome']) ?>
      <?= $sw('di_hud_announce', 'Pengumuman baru', 'Pengumuman/berita yang belum dibaca muncul di island.', $cfg['hud']['announce']) ?>
      <?= $sw('di_hud_prayer', 'Pengingat waktu sholat', 'Muncul beberapa menit sebelum dan saat masuk waktu.', $cfg['hud']['prayer']) ?>
      <?= $sw('di_hud_pomodoro', 'Pomodoro selesai', 'Memberi tahu saat waktu fokus/istirahat habis.', $cfg['hud']['pomodoro']) ?>
      <div class="row g-2 mt-1">
        <div class="col-6"><label class="form-label small fw-semibold">Pomodoro fokus (menit)</label><input type="number" min="5" max="90" class="form-control" name="di_pomo_work" value="<?= e((string) $cfg['pomo']['work']) ?>"></div>
        <div class="col-6"><label class="form-label small fw-semibold">Istirahat (menit)</label><input type="number" min="1" max="30" class="form-control" name="di_pomo_break" value="<?= e((string) $cfg['pomo']['brk']) ?>"></div>
      </div>
    </div></div></div>
    <div class="col-12 d-flex justify-content-end gap-2"><a class="btn btn-outline-primary btn-lg px-4" href="<?= url('') ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat di website</a><button class="btn btn-primary btn-lg px-4" data-testid="island-save"><i class="bi bi-check-lg me-1"></i>Simpan</button></div>
  </div>
</form>
