<?php $pageTitle = 'Lengkapi Syarat Surat'; include __DIR__ . '/_card_head.php'; $fl = flash(); $err = ($fl['type'] ?? '') === 'danger' ? (string) $fl['msg'] : ''; ?>
<div data-testid="letter-fix-page">
  <?php if (!$r): ?>
    <div class="ic off"><i class="bi bi-link-45deg"></i></div>
    <h1>Tautan tidak berlaku</h1>
    <p>Silakan hubungi kantor <?= e($village) ?> untuk informasi pengajuan Anda.</p>
  <?php elseif (($r['fix_status'] ?? '') === 'dikirim'): ?>
    <div class="ic"><i class="bi bi-send-check"></i></div>
    <h1 data-testid="fix-done">Terima kasih, sudah terkirim</h1>
    <p>Kekurangan syarat Anda sudah diterima petugas <?= e($village) ?>. Anda akan menerima WhatsApp saat surat selesai.</p>
    <dl><dt>Layanan</dt><dd><?= e($r['service_name']) ?></dd><dt>Tiket</dt><dd><?= e($r['ticket']) ?></dd></dl>
  <?php elseif (!$open): ?>
    <div class="ic off"><i class="bi bi-hourglass-bottom"></i></div>
    <h1>Tautan sudah berakhir</h1>
    <p>Silakan hubungi kantor <?= e($village) ?> agar dikirimkan tautan baru.</p>
  <?php else: ?>
    <div class="ic warn"><i class="bi bi-paperclip"></i></div>
    <h1>Lengkapi syarat surat</h1>
    <p>Halo <?= e($r['nama']) ?>, petugas meminta Anda melengkapi pengajuan <b><?= e($r['service_name']) ?></b>.</p>
    <div class="box" data-testid="fix-note"><b>Catatan petugas:</b><br><?= nl2br(e($r['fix_note'])) ?></div>
    <?php if (is_string($err) && $err !== ''): ?><div class="alert" data-testid="fix-error"><?= e($err) ?></div><?php endif; ?>
    <form method="post" action="<?= url('layanan/lengkapi/' . $token) ?>" enctype="multipart/form-data" onsubmit="this.querySelector('button').disabled=true;this.querySelector('button').textContent='Mengirim…'"><?= csrf_field() ?>
      <label class="f" for="fixFiles">Unggah berkas (foto/PDF, bisa lebih dari satu)</label>
      <input type="file" id="fixFiles" name="files[]" multiple accept="image/*,application/pdf" data-testid="fix-files-input">
      <label class="f" for="fixMsg">Keterangan (opsional)</label>
      <textarea id="fixMsg" name="message" maxlength="1000" placeholder="Contoh: berikut foto KK terbaru" data-testid="fix-message-input"></textarea>
      <button class="btn" data-testid="fix-submit-btn"><i class="bi bi-send"></i>Kirim ke petugas desa</button>
    </form>
    <div class="note"><i class="bi bi-shield-lock"></i>Tautan pribadi · berlaku sampai <?= e(tgl_id($r['fix_expires_at'], true)) ?></div>
  <?php endif; ?>
</div>
</main>
</body>
</html>
