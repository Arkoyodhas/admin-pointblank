<?php $pageTitle = 'Ambil Surat di Kantor'; include __DIR__ . '/_card_head.php'; ?>
<div data-testid="letter-pickup-page">
  <?php if (!$r): ?>
    <div class="ic off"><i class="bi bi-link-45deg"></i></div>
    <h1>Tautan tidak berlaku</h1>
    <p>Silakan hubungi kantor <?= e($village) ?> untuk informasi surat Anda.</p>
  <?php elseif ($done): ?>
    <div class="ic"><i class="bi bi-building-check"></i></div>
    <h1 data-testid="pickup-done">Petugas sudah diberi tahu</h1>
    <p>Terima kasih, <?= e($r['nama']) ?>. Surat Anda akan disiapkan. Silakan datang ke kantor <?= e($village) ?> pada jam pelayanan dengan membawa KTP.</p>
    <dl><dt>Layanan</dt><dd><?= e($r['service_name']) ?></dd><dt>Tiket</dt><dd><?= e($r['ticket']) ?></dd></dl>
    <a class="btn light" href="<?= url('layanan/unduh/' . $token) ?>" data-testid="pickup-back-download"><i class="bi bi-arrow-left"></i>Kembali ke unduh surat</a>
  <?php else: ?>
    <div class="ic"><i class="bi bi-building"></i></div>
    <h1>Ambil langsung di kantor?</h1>
    <p>Bila Anda ingin mengambil surat cetak di kantor <?= e($village) ?>, tekan tombol di bawah. Petugas desa akan langsung menerima pemberitahuan dan menyiapkan surat Anda.</p>
    <dl><dt>Layanan</dt><dd><?= e($r['service_name']) ?></dd><dt>Tiket</dt><dd><?= e($r['ticket']) ?></dd></dl>
    <form method="post" action="<?= url('layanan/unduh/' . $token . '/ambil') ?>"><?= csrf_field() ?>
      <button class="btn" data-testid="pickup-confirm-btn"><i class="bi bi-check-lg"></i>Ya, saya akan ambil di kantor</button>
    </form>
    <div style="height:10px"></div>
    <a class="btn light" href="<?= url('layanan/unduh/' . $token) ?>" data-testid="pickup-cancel"><i class="bi bi-download"></i>Tidak, saya unduh saja</a>
  <?php endif; ?>
</div>
</main>
</body>
</html>
