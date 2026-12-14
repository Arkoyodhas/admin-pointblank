<?php
$seg = fn(string $name, array $opts, string $cur, string $tid) => '<div class="ab-seg" role="radiogroup">' . implode('', array_map(fn($v, $l) => '<label><input type="radio" name="' . $name . '" value="' . $v . '"' . ($cur === $v ? ' checked' : '') . ' data-testid="' . $tid . '-' . $v . '"><span>' . $l . '</span></label>', array_keys($opts), $opts)) . '</div>';
$devs = ['desktop' => ['bi-display', 'Desktop & laptop', 'Foto lebar. Ukuran disarankan minimal 1920 × 1080 piksel.'], 'mobile' => ['bi-phone', 'HP', 'Foto tegak. Ukuran disarankan minimal 1080 × 1920 piksel. Foto bergerak pelan seperti video.']];
?>
<?php include __DIR__ . '/_ab_style.php'; ?>
<form method="post" enctype="multipart/form-data" action="<?= url('admin/beranda/simpan') ?>" class="ab" data-testid="beranda-form">
  <?= csrf_field() ?>
  <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div><h4 class="mb-0">Beranda Imersif</h4><div class="text-muted small">Layar pembuka, latar beranda, dan pop-up pengumuman.</div></div>
    <a class="btn btn-sm btn-outline-primary" href="<?= url('') ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat beranda</a>
  </div>
  <div class="row g-3">
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-stars me-2"></i>Tampilan pembuka</h6></div><div class="acard-body">
      <label class="form-label small fw-semibold d-block">Gaya beranda</label>
      <?= $seg('hero_photo_mode', ['klasik' => 'Klasik (langit, awan & diorama)', 'imersif' => 'Layar penuh (foto/video)'], setting('hero_photo_mode', 'klasik'), 'beranda-mode') ?>
      <div class="form-check form-switch mt-3"><input class="form-check-input" type="checkbox" name="loader_enabled" id="abL" <?= setting('loader_enabled', '0') === '1' ? 'checked' : '' ?> data-testid="beranda-loader"><label class="form-check-label" for="abL">Animasi loading saat website pertama dibuka<br><small class="text-muted">Logo desa dan 5 ikon yang terisi satu per satu. Muncul sekali per kunjungan, paling lama 4 detik. Logo, judul, dan warnanya diatur di <a href="<?= url('admin/pwa') ?>">Pengaturan Aplikasi</a>.</small></label></div>
    </div></div></div>
    <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-collection me-2"></i>Isi tambahan</h6></div><div class="acard-body d-grid gap-2">
      <a class="ab-link" href="<?= url('admin/popup') ?>" data-testid="beranda-link-popup"><i class="bi bi-window-stack fs-5"></i><span><b>Slide pop-up pengumuman</b><br><small class="text-muted"><?= $slideCount ?> slide aktif</small></span><i class="bi bi-chevron-right"></i></a>
      <a class="ab-link" href="<?= url('admin/sejarah') ?>" data-testid="beranda-link-sejarah"><i class="bi bi-hourglass-split fs-5"></i><span><b>Garis waktu sejarah</b><br><small class="text-muted"><?= $periodCount ?> periode tampil</small></span><i class="bi bi-chevron-right"></i></a>
    </div></div></div>
    <?php foreach ($devs as $dev => [$ic, $label, $hint]): $bg = Imersif::heroBg($dev); ?>
    <div class="col-lg-6"><div class="acard h-100" data-testid="beranda-bg-<?= $dev ?>"><div class="acard-head"><h6 class="mb-0"><i class="bi <?= $ic ?> me-2"></i>Latar <?= e($label) ?></h6></div><div class="acard-body">
      <?= $seg("hero_bg_{$dev}_type", ['foto' => 'Foto', 'video' => 'Video'] + ($dev === 'mobile' ? ['sama' => 'Sama dengan desktop'] : []), setting("hero_bg_{$dev}_type", 'foto'), "beranda-{$dev}-type") ?>
      <?php if ($dev === 'mobile'): ?><div class="alert alert-info small py-2 mt-3 mb-0" data-ab-same-note data-testid="beranda-mobile-same-note"><i class="bi bi-link-45deg me-1"></i>HP memakai foto/video yang sama dengan latar Desktop & laptop. Video otomatis dipotong pas layar HP. Upload cukup di kartu Desktop.</div><?php endif; ?>
      <div data-ab-own="<?= $dev ?>">
      <img class="ab-prev mt-3" src="<?= e($bg['poster'] ?? $bg['src']) ?>" alt="" style="aspect-ratio:<?= $dev === 'desktop' ? '16/9' : '9/12' ?>;max-height:220px">
      <label class="form-label small fw-semibold mt-3">Ganti foto</label>
      <input class="form-control" type="file" name="hero_bg_<?= $dev ?>_img" accept=".jpg,.jpeg,.png,.webp" data-testid="beranda-<?= $dev ?>-img">
      <div class="form-text"><?= e($hint) ?></div>
      <?php if (setting("hero_bg_{$dev}_img")): ?><div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="reset_<?= $dev ?>_img" id="rs<?= $dev ?>"><label class="form-check-label small" for="rs<?= $dev ?>">Kembalikan ke foto bawaan</label></div><?php endif; ?>
      <label class="form-label small fw-semibold mt-3">Video (MP4/WEBM, maks 25 MB)</label>
      <?php if (setting("hero_bg_{$dev}_video")): ?><video class="ab-prev mb-2" src="<?= e(upload_url(setting("hero_bg_{$dev}_video"))) ?>" muted controls preload="metadata" style="max-height:160px"></video>
      <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="remove_<?= $dev ?>_video" id="rv<?= $dev ?>"><label class="form-check-label small" for="rv<?= $dev ?>">Hapus video</label></div><?php endif; ?>
      <input class="form-control" type="file" name="hero_bg_<?= $dev ?>_video" accept=".mp4,.webm" data-testid="beranda-<?= $dev ?>-video">
      <div class="form-text"><?= $dev === 'mobile' ? '<b class="text-warning-emphasis">Perhatian:</b> video di HP memakan kuota pengunjung. Foto bergerak lebih hemat. ' : '' ?>Video diputar tanpa suara dan berhenti saat tidak terlihat. Selama video belum diunggah, foto tetap dipakai.</div>
      </div>
    </div></div></div>
    <?php endforeach; ?>
    <script>
    (function () {
      var f = document.querySelector('[data-testid="beranda-form"]'), own = f.querySelector('[data-ab-own="mobile"]'), note = f.querySelector('[data-ab-same-note]');
      function upd() { var same = (f.querySelector('input[name="hero_bg_mobile_type"]:checked') || {}).value === 'sama'; own.hidden = same; note.hidden = !same; }
      f.addEventListener('change', function (e) { if (e.target.name === 'hero_bg_mobile_type') upd(); });
      upd();
    })();
    </script>
    <div class="col-12"><div class="acard" data-testid="beranda-popup"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-megaphone me-2"></i>Pop-up pengumuman</h6></div><div class="acard-body row g-3">
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="popup_enabled" id="abP" <?= setting('popup_enabled', '0') === '1' ? 'checked' : '' ?> data-testid="beranda-popup-enabled"><label class="form-check-label" for="abP">Tampilkan pop-up setelah loading selesai</label></div></div>
      <div class="col-md-3"><label class="form-label small fw-semibold">Mulai tanggal</label><input class="form-control" type="date" name="popup_start" value="<?= e(setting('popup_start')) ?>" data-testid="beranda-popup-start"></div>
      <div class="col-md-3"><label class="form-label small fw-semibold">Sampai tanggal</label><input class="form-control" type="date" name="popup_end" value="<?= e(setting('popup_end')) ?>" data-testid="beranda-popup-end"></div>
      <div class="col-md-3"><label class="form-label small fw-semibold d-block">Seberapa sering</label><?= $seg('popup_freq', ['daily' => 'Sekali sehari', 'once' => 'Sekali saja'], setting('popup_freq', 'daily'), 'beranda-popup-freq') ?></div>
      <div class="col-md-3"><label class="form-label small fw-semibold d-block">Muncul di</label><?= $seg('popup_scope', ['home' => 'Beranda', 'all' => 'Semua halaman'], setting('popup_scope', 'home'), 'beranda-popup-scope') ?></div>
      <div class="col-12 form-text mt-0">Kosongkan tanggal agar pop-up tampil tanpa batas waktu. Pop-up hanya muncul bila ada minimal 1 slide aktif.</div>
    </div></div></div>
    <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary btn-lg px-4" data-testid="beranda-save"><i class="bi bi-check-lg me-1"></i>Simpan</button></div>
  </div>
</form>
