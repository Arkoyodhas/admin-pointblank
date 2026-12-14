<?php
$acc = $dash['account'] ?? null;
$ins = $dash['insights'] ?? [];
$tabs = ['ringkasan' => ['Ringkasan', 'bi-graph-up'], 'konten' => ['Konten & Komentar', 'bi-grid-3x3-gap'], 'posting' => ['Buat Postingan', 'bi-plus-square'], 'riwayat' => ['Riwayat', 'bi-clock-history'], 'koneksi' => ['Koneksi', 'bi-plug']];
$fmt = static fn($n) => $n >= 1000000 ? round($n / 1000000, 1) . ' jt' : ($n >= 1000 ? round($n / 1000, 1) . ' rb' : (string) (int) $n);
$statusPill = static function (string $s): string {
    $m = ['published' => ['ok', 'Terbit'], 'processing' => ['wait', 'Diproses'], 'pending' => ['wait', 'Menunggu'], 'error' => ['bad', 'Gagal']][$s] ?? ['wait', $s];
    return '<span class="ap-pill is-' . $m[0] . '">' . e($m[1]) . '</span>';
};
?>
<div class="ap-page ig" data-testid="instagram-page">
  <header class="ap-head">
    <div>
      <p class="ap-eyebrow">Media Sosial</p>
      <h1 class="ap-title">Instagram</h1>
      <p class="ap-sub"><?= $configured ? 'Kelola konten, pantau performa, dan balas komentar warga dari satu tempat.' : 'Hubungkan akun Instagram Bisnis desa untuk mulai mempublikasikan konten.' ?></p>
    </div>
    <?php if ($configured && in_array($tab, ['ringkasan', 'konten'], true)): ?>
    <form method="post" action="<?= url('admin/instagram/refresh') ?>"><?= csrf_field() ?><input type="hidden" name="tab" value="<?= e($tab) ?>">
      <button class="btn btn-light" data-testid="ig-refresh-btn"><i class="bi bi-arrow-clockwise me-1"></i>Muat ulang data</button></form>
    <?php endif; ?>
  </header>

  <nav class="ap-tabs" data-testid="ig-tabs">
    <?php foreach ($tabs as $k => [$label, $icon]): ?>
    <a href="<?= url('admin/instagram?tab=' . $k) ?>" class="<?= $tab === $k ? 'active' : '' ?>" data-testid="ig-tab-<?= $k ?>"><i class="bi <?= $icon ?>"></i><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>

  <?php foreach (array_unique($dash['errors'] ?? []) as $err): ?>
  <div class="alert alert-warning" data-testid="ig-api-error"><i class="bi bi-exclamation-triangle me-1"></i><?= e($err) ?></div>
  <?php endforeach; ?>

  <?php if ($tab === 'ringkasan'): ?>
    <?php if ($acc): ?>
    <section class="ig-profile ap-rise" data-testid="ig-profile">
      <?php if (!empty($acc['profile_picture_url'])): ?><img src="<?= e($acc['profile_picture_url']) ?>" alt="" class="ig-avatar"><?php else: ?><span class="ig-avatar"><i class="bi bi-instagram"></i></span><?php endif; ?>
      <div class="ig-profile-main">
        <h2>@<?= e($acc['username'] ?? '') ?></h2>
        <p><?= e($acc['name'] ?? '') ?></p>
      </div>
      <dl class="ig-counts">
        <div><dt>Postingan</dt><dd data-testid="ig-media-count"><?= $fmt((int) ($acc['media_count'] ?? 0)) ?></dd></div>
        <div><dt>Pengikut</dt><dd data-testid="ig-followers"><?= $fmt((int) ($acc['followers_count'] ?? 0)) ?></dd></div>
        <div><dt>Mengikuti</dt><dd><?= $fmt((int) ($acc['follows_count'] ?? 0)) ?></dd></div>
      </dl>
    </section>
    <?php endif; ?>
    <h3 class="ap-section">28 hari terakhir</h3>
    <div class="ig-metrics" data-testid="ig-insights">
      <?php foreach (['views' => ['Tayangan', 'bi-eye'], 'reach' => ['Jangkauan', 'bi-broadcast'], 'accounts_engaged' => ['Akun berinteraksi', 'bi-people'], 'total_interactions' => ['Total interaksi', 'bi-lightning'], 'likes' => ['Suka', 'bi-heart'], 'comments' => ['Komentar', 'bi-chat'], 'saves' => ['Disimpan', 'bi-bookmark'], 'shares' => ['Dibagikan', 'bi-send']] as $k => [$label, $icon]): ?>
      <div class="ig-metric ap-rise">
        <i class="bi <?= $icon ?>"></i>
        <strong data-testid="ig-metric-<?= $k ?>"><?= isset($ins[$k]) ? $fmt($ins[$k]) : '—' ?></strong>
        <span><?= e($label) ?></span>
      </div>
      <?php endforeach; ?>
    </div>
    <p class="small text-muted mt-2">Data Instagram dapat tertunda hingga 48 jam. Diperbarui setiap 5 menit.</p>

  <?php elseif ($tab === 'konten'): ?>
    <div class="ig-grid" data-testid="ig-media-grid">
      <?php foreach (($dash['media'] ?? []) as $m): $thumb = $m['media_type'] === 'VIDEO' ? ($m['thumbnail_url'] ?? '') : ($m['media_url'] ?? ''); ?>
      <button type="button" class="ig-tile ap-rise" data-media="<?= e($m['id']) ?>" data-caption="<?= e(mb_substr((string) ($m['caption'] ?? ''), 0, 400)) ?>" data-link="<?= e($m['permalink'] ?? '') ?>" data-thumb="<?= e($thumb) ?>" data-testid="ig-media-<?= e($m['id']) ?>">
        <?php if ($thumb): ?><img src="<?= e($thumb) ?>" alt="" loading="lazy"><?php endif; ?>
        <?php if ($m['media_type'] === 'VIDEO'): ?><span class="ig-type"><i class="bi bi-play-fill"></i></span><?php endif; ?>
        <span class="ig-tile-meta"><span><i class="bi bi-heart-fill"></i><?= (int) ($m['like_count'] ?? 0) ?></span><span><i class="bi bi-chat-fill"></i><?= (int) ($m['comments_count'] ?? 0) ?></span></span>
      </button>
      <?php endforeach; ?>
      <?php if (empty($dash['media'])): ?><div class="ap-empty"><i class="bi bi-images"></i><p>Belum ada konten di akun ini.</p></div><?php endif; ?>
    </div>

    <div class="ig-panel" id="igPanel" hidden data-testid="ig-media-panel">
      <div class="ig-panel-backdrop" data-close></div>
      <aside class="ig-panel-card">
        <button class="ig-panel-x" type="button" data-close aria-label="Tutup" data-testid="ig-panel-close"><i class="bi bi-x-lg"></i></button>
        <img id="igPanelImg" alt="">
        <p id="igPanelCaption" class="small text-muted"></p>
        <a id="igPanelLink" target="_blank" rel="noopener" class="small">Buka di Instagram <i class="bi bi-box-arrow-up-right"></i></a>
        <h6 class="mt-3">Performa</h6>
        <div class="ig-mini" id="igPanelInsights" data-testid="ig-media-insights"><span class="text-muted small">Memuat…</span></div>
        <h6 class="mt-3">Komentar</h6>
        <div id="igPanelComments" class="ig-comments" data-testid="ig-comments"></div>
      </aside>
    </div>

  <?php elseif ($tab === 'posting'): ?>
    <?php if (!$configured): ?><div class="alert alert-warning">Akun belum terhubung. Postingan bisa disiapkan setelah koneksi aktif di tab <a href="<?= url('admin/instagram?tab=koneksi') ?>">Koneksi</a>.</div><?php endif; ?>
    <div class="row g-4">
      <div class="col-lg-7">
        <form class="acard" method="post" action="<?= url('admin/instagram/publish') ?>" enctype="multipart/form-data" id="igPostForm" data-testid="ig-post-form">
          <div class="acard-body">
            <?= csrf_field() ?>
            <label class="form-label">Jenis konten</label>
            <div class="ap-seg mb-3">
              <label><input type="radio" name="media_type" value="IMAGE" checked data-testid="ig-type-image"><span><i class="bi bi-image me-1"></i>Foto</span></label>
              <label><input type="radio" name="media_type" value="REELS" data-testid="ig-type-reels"><span><i class="bi bi-camera-reels me-1"></i>Reels</span></label>
            </div>
            <div id="igNewsWrap">
              <label class="form-label">Ambil dari berita <span class="text-muted fw-normal">(opsional)</span></label>
              <select class="form-select mb-3" name="news_id" id="igNews" data-testid="ig-news-select">
                <option value="">— Unggah file sendiri —</option>
                <?php foreach ($newsList as $n): if (!$n['thumbnail']) continue; ?>
                <option value="<?= (int) $n['id'] ?>" data-thumb="<?= e(upload_url($n['thumbnail'])) ?>" <?= $selectedNews === (int) $n['id'] ? 'selected' : '' ?>><?= e(excerpt($n['title'], 70)) ?><?= $n['ig_status'] === 'published' ? ' · sudah di IG' : '' ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="igFileWrap">
              <label class="form-label" id="igFileLabel">Foto (JPG/PNG/WEBP)</label>
              <input class="form-control mb-3" type="file" name="media" id="igFile" accept="image/jpeg,image/png,image/webp" data-testid="ig-file-input">
            </div>
            <label class="form-label d-flex justify-content-between">Caption <span class="text-muted fw-normal small"><span id="igCount">0</span>/2200</span></label>
            <textarea class="form-control mb-3" name="caption" id="igCaption" rows="6" maxlength="2200" placeholder="Tulis caption… Kosongkan untuk memakai caption otomatis dari berita." data-testid="ig-caption"></textarea>
            <button class="btn btn-primary w-100" <?= $configured ? '' : 'disabled' ?> data-testid="ig-publish-btn"><i class="bi bi-send me-1"></i>Publikasikan ke Instagram</button>
            <p class="small text-muted mt-2 mb-0">Foto otomatis diubah ke JPEG dengan rasio yang diterima Instagram. Reels: MP4, 3–90 detik, maks <?= round((int) cfg('max_upload_video', 26214400) / 1048576) ?> MB.</p>
          </div>
        </form>
      </div>
      <div class="col-lg-5">
        <div class="ig-phone" data-testid="ig-preview">
          <div class="ig-phone-head"><span class="ig-dot"></span><strong><?= e($acc['username'] ?? setting('village_name')) ?></strong></div>
          <div class="ig-phone-media" id="igPreview"><i class="bi bi-image"></i><span>Pratinjau</span></div>
          <p class="ig-phone-cap" id="igPreviewCap">Caption akan tampil di sini.</p>
        </div>
      </div>
    </div>

  <?php elseif ($tab === 'riwayat'): ?>
    <section class="acard">
      <div class="table-responsive">
        <table class="table table-admin mb-0" data-testid="ig-history-table">
          <thead><tr><th>Konten</th><th>Jenis</th><th>Sumber</th><th>Status</th><th>Waktu</th><th class="text-end"></th></tr></thead>
          <tbody>
          <?php foreach ($posts as $p): ?>
            <tr data-post="<?= (int) $p['id'] ?>">
              <td style="max-width:340px"><div class="d-flex gap-2 align-items-center">
                <?php if ($p['media_type'] === 'IMAGE' && $p['media_path']): ?><img class="thumb" src="<?= e(upload_url($p['media_path'])) ?>" alt=""><?php else: ?><span class="ig-vid"><i class="bi bi-camera-reels"></i></span><?php endif; ?>
                <div class="min-w-0"><div class="small fw-semibold text-truncate"><?= e($p['news_title'] ?: excerpt((string) $p['caption'], 60) ?: '(tanpa caption)') ?></div>
                <?php if ($p['error']): ?><div class="small text-danger text-truncate" title="<?= e($p['error']) ?>"><?= e($p['error']) ?></div><?php endif; ?></div></div></td>
              <td><?= $p['media_type'] === 'REELS' ? 'Reels' : 'Foto' ?></td>
              <td><?= $p['source'] === 'auto' ? '<span class="ap-pill">Otomatis</span>' : 'Manual' ?></td>
              <td class="js-status"><?= $statusPill((string) $p['status']) ?></td>
              <td class="small text-muted"><?= tgl_id($p['created_at'], true) ?></td>
              <td class="text-end js-link"><?php if ($p['permalink']): ?><a class="btn btn-sm btn-light" href="<?= e($p['permalink']) ?>" target="_blank" rel="noopener">Lihat</a><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$posts): ?><tr><td colspan="6"><div class="ap-empty"><i class="bi bi-clock-history"></i><p>Belum ada postingan dari panel ini.</p></div></td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  <?php else: ?>
    <div class="row g-4">
      <div class="col-lg-7">
        <form class="acard" method="post" action="<?= url('admin/instagram/koneksi') ?>" data-testid="ig-connect-form" onsubmit="var b=this.querySelector('[data-testid=ig-connect-save]');if(b.disabled)return false;b.disabled=true;b.innerHTML='<span class=&quot;spinner-border spinner-border-sm me-2&quot;></span>Menguji koneksi…';">
          <div class="acard-head"><h6 class="mb-0">Koneksi akun</h6><?= $configured ? '<span class="ap-pill is-ok" data-testid="ig-status-connected">Terhubung</span>' : '<span class="ap-pill" data-testid="ig-status-disconnected">Belum terhubung</span>' ?></div>
          <div class="acard-body">
            <?= csrf_field() ?>
            <label class="form-label">Access Token (long-lived)</label>
            <input class="form-control mb-1" type="password" name="ig_access_token" autocomplete="off" placeholder="<?= setting('ig_access_token') ? '•••••••• tersimpan — isi untuk mengganti' : 'Tempel token dari Meta for Developers' ?>" data-testid="ig-token-input">
            <div class="form-text mb-3">Token disimpan di server dan tidak pernah ditampilkan lagi.</div>
            <label class="form-label">Instagram Business Account ID</label>
            <input class="form-control mb-1" name="ig_user_id" inputmode="numeric" value="<?= e(setting('ig_user_id')) ?>" placeholder="contoh: 17841400000000000" data-testid="ig-userid-input">
            <div class="form-text mb-3">Token dan ID diuji dulu sebelum disimpan. Jika salah, koneksi lama tidak berubah. Token Instagram Login (diawali IGAA) boleh tanpa ID; ID dicari otomatis.</div>
            <div class="form-check form-switch mb-3">
              <input class="form-check-input" type="checkbox" name="ig_autopost" id="igAuto" <?= setting('ig_autopost') === '1' ? 'checked' : '' ?> data-testid="ig-autopost-toggle">
              <label class="form-check-label" for="igAuto"><strong>Unggah otomatis</strong> setiap berita diterbitkan (berita wajib punya gambar utama)</label>
            </div>
            <label class="form-label">Template caption berita</label>
            <textarea class="form-control mb-1" name="ig_caption_template" rows="5" placeholder="{judul}&#10;&#10;{ringkasan}&#10;&#10;Baca selengkapnya di website: {link}&#10;&#10;#{desa}" data-testid="ig-caption-template"><?= e(setting('ig_caption_template')) ?></textarea>
            <div class="form-text mb-3">Variabel: {judul}, {ringkasan}, {link}, {desa}</div>
            <button class="btn btn-primary" data-testid="ig-connect-save"><i class="bi bi-plug me-1"></i>Simpan & Uji Koneksi</button>
          </div>
        </form>
        <?php if (setting('ig_access_token')): ?>
        <form method="post" action="<?= url('admin/instagram/putus') ?>" class="mt-3" data-confirm="Putuskan koneksi dan hapus token Instagram dari server?"><?= csrf_field() ?>
          <button class="btn btn-sm btn-outline-danger" data-testid="ig-disconnect-btn"><i class="bi bi-x-circle me-1"></i>Putuskan koneksi</button></form>
        <?php endif; ?>
      </div>
      <div class="col-lg-5">
        <section class="acard ap-steps">
          <div class="acard-head"><h6 class="mb-0">Cara menghubungkan</h6></div>
          <ol class="acard-body">
            <li><strong>Ubah akun ke Bisnis</strong><span>Di aplikasi Instagram: Pengaturan → Jenis akun → Akun Profesional → Bisnis.</span></li>
            <li><strong>Tautkan ke Halaman Facebook</strong><span>Hubungkan akun Instagram ke Halaman Facebook resmi desa.</span></li>
            <li><strong>Buat aplikasi Meta</strong><span>Di developers.facebook.com, tambahkan produk Facebook Login for Business.</span></li>
            <li><strong>Izin yang diperlukan</strong><span>instagram_basic, instagram_content_publish, instagram_manage_insights, instagram_manage_comments, pages_read_engagement.</span></li>
            <li><strong>Salin token & ID</strong><span>Buat long-lived token, lalu salin Instagram Business Account ID (bukan ID Halaman).</span></li>
          </ol>
        </section>
      </div>
    </div>
  <?php endif; ?>
</div>
<script>window.IG_CFG = <?= json_encode(['base' => url('admin/instagram'), 'csrf' => csrf_token(), 'pending' => $pendingIds], JSON_UNESCAPED_SLASHES) ?>;</script>
<script src="<?= asset('js/instagram-admin.js') ?>" defer></script>
