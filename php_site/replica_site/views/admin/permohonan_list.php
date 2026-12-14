<?php
$cur = $_GET['status'] ?? '';
$q = $_GET['q'] ?? '';
$tabs = ['' => 'Semua', 'ambil' => 'Ambil di kantor', 'baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'];
$pill = ['baru' => 'is-new', 'diproses' => 'is-wait', 'selesai' => 'is-ok', 'ditolak' => 'is-bad'];
$waitPickup = fn($r) => !empty($r['pickup_requested_at']) && empty($r['picked_up_at']);
?>
<div class="ap-page pl" data-testid="permohonan-list-page">
  <header class="ap-head">
    <div>
      <p class="ap-eyebrow">Layanan surat</p>
      <h1 class="ap-title">Permohonan</h1>
      <p class="ap-sub"><?= (int) $counts[''] ?> pengajuan dari warga<?php if ($counts['ambil']): ?> · <b class="pl-hot"><?= (int) $counts['ambil'] ?> menunggu diambil di kantor</b><?php endif; ?></p>
    </div>
    <a class="btn btn-light" href="<?= url('admin/permohonan/export') ?>" data-testid="permohonan-export"><i class="bi bi-arrow-down-circle me-1"></i>Export</a>
  </header>

  <?php if ($counts['ambil'] && $cur !== 'ambil'): ?>
  <a class="pl-alert" href="<?= url('admin/permohonan?status=ambil') ?>" data-testid="pickup-alert">
    <span class="pl-alert-ic"><i class="bi bi-building-check"></i></span>
    <span class="flex-grow-1"><strong><?= (int) $counts['ambil'] ?> warga akan datang mengambil surat</strong><small>Siapkan surat cetak bertanda tangan, lalu tandai "Sudah diambil".</small></span>
    <i class="bi bi-chevron-right"></i>
  </a>
  <?php endif; ?>

  <div class="pl-bar">
    <nav class="ap-tabs mb-0" data-testid="permohonan-tabs">
      <?php foreach ($tabs as $k => $l): ?>
      <a class="<?= $cur === $k ? 'active' : '' ?>" href="<?= url('admin/permohonan' . ($k !== '' ? '?status=' . $k : '')) ?>" data-testid="permohonan-tab-<?= $k ?: 'semua' ?>">
        <?php if ($k === 'ambil'): ?><i class="bi bi-building"></i><?php endif; ?><?= $l ?><span class="pl-count<?= $k === 'ambil' && $counts['ambil'] ? ' is-hot' : '' ?>"><?= (int) ($counts[$k] ?? 0) ?></span>
      </a>
      <?php endforeach; ?>
    </nav>
    <form class="pl-search" method="get">
      <?php if ($cur !== ''): ?><input type="hidden" name="status" value="<?= e($cur) ?>"><?php endif; ?>
      <i class="bi bi-search"></i>
      <input name="q" value="<?= e($q) ?>" placeholder="Cari tiket, nama, atau NIK" data-testid="permohonan-search">
    </form>
  </div>

  <section class="acard" id="permohonanList">
    <div class="pl-rows" data-testid="permohonan-rows">
      <?php foreach ($pg['data'] as $i => $r): $hot = $waitPickup($r); ?>
      <div class="pl-row ax-row<?= $hot ? ' is-pickup' : '' ?>" style="--ax-d:<?= min($i, 10) * 30 ?>ms" data-testid="permohonan-row-<?= $r['id'] ?>">
        <a class="pl-main" href="<?= url('admin/permohonan/detail/' . $r['id']) ?>" data-testid="permohonan-detail-<?= $r['id'] ?>">
          <span class="pl-av"><?= e(mb_strtoupper(mb_substr(trim($r['nama']), 0, 1))) ?></span>
          <span class="pl-who">
            <strong><?= e($r['nama']) ?></strong>
            <?php if ($hot): ?><span class="pl-flag" data-testid="pickup-flag-<?= $r['id'] ?>" title="Sejak <?= e(tgl_id($r['pickup_requested_at'], true)) ?>"><i class="bi bi-building"></i>Ingin ambil surat</span><?php endif; ?>
            <small><?= e($r['service_name']) ?> · <span class="font-monospace"><?= e($r['ticket']) ?></span></small>
          </span>
          <span class="pl-need d-none d-lg-block"><?= e(excerpt($r['keperluan'], 48)) ?></span>
          <span class="pl-meta">
            <span class="ap-pill <?= $pill[$r['status']] ?? '' ?>"><?= e(ucfirst($r['status'])) ?></span>
            <small><?= tgl_id($r['created_at']) ?></small>
          </span>
        </a>
        <form method="post" action="<?= url('admin/permohonan/delete/' . $r['id']) ?>" data-confirm="Hapus permohonan ini?"><?= csrf_field() ?>
          <button class="pl-del" aria-label="Hapus" data-testid="permohonan-delete-<?= $r['id'] ?>"><i class="bi bi-trash3"></i></button></form>
      </div>
      <?php endforeach; ?>
      <?php if (!$pg['data']): ?><div class="ap-empty" data-testid="permohonan-empty"><i class="bi bi-inbox"></i><?= $cur === 'ambil' ? 'Tidak ada warga yang menunggu mengambil surat.' : 'Belum ada permohonan.' ?></div><?php endif; ?>
    </div>
  </section>
  <div class="d-flex justify-content-end mt-3"><?= pagination_links($pg) ?></div>
</div>
<script>
// Daftar ikut diperbarui otomatis saat ada notifikasi baru dari warga.
window.addEventListener('desa:notif', function (e) {
  if (!e.detail.some(function (it) { return ['surat', 'ambil', 'layanan'].indexOf(it.type) > -1; })) return;
  fetch(location.href, { credentials: 'same-origin' }).then(function (r) { return r.text(); }).then(function (html) {
    var doc = new DOMParser().parseFromString(html, 'text/html');
    ['#permohonanList', '.pl-bar .ap-tabs', '.ap-head .ap-sub'].forEach(function (s) {
      var a = document.querySelector(s), b = doc.querySelector(s);
      if (a && b) a.innerHTML = b.innerHTML;
    });
    var alertNew = doc.querySelector('.pl-alert'), alertOld = document.querySelector('.pl-alert');
    if (alertNew && !alertOld) document.querySelector('.pl-bar').before(alertNew);
  });
});
</script>
