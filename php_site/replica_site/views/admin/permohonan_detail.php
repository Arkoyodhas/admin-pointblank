<?php
$signerTitle = setting('tte_signer_title') ?: 'Kepala ' . setting('village_name');
$signerName = setting('tte_signer_name') ?: setting('kepala_desa_nama');
$isDone = $r['status'] === 'selesai';
$apS = $r['approval_status'] ?? '';
$drafted = !empty($r['letter_body']) || !empty($r['letter_draft_file']) || $apS !== '';
$track = [
    ['Diajukan', true],
    ['Diperiksa', $r['status'] !== 'baru'],
    ['Surat dibuat', $drafted],
    ['Disetujui', $apS === 'disetujui' || $isDone],
    [!empty($r['picked_up_at']) ? 'Sudah diambil' : 'Selesai', $isDone],
];
$pickupWait = !empty($r['pickup_requested_at']) && empty($r['picked_up_at']);
?>
<div class="ap-page" data-testid="permohonan-detail-page">
  <header class="ap-head">
    <div>
      <a class="ap-back" href="<?= url('admin/permohonan') ?>" data-testid="permohonan-back"><i class="bi bi-chevron-left"></i> Permohonan</a>
      <h1 class="ap-title"><?= e($r['service_name']) ?></h1>
      <p class="ap-sub"><span class="font-monospace"><?= e($r['ticket']) ?></span> · <?= status_badge($r['status']) ?></p>
    </div>
    <?php if ($isDone): ?>
    <div class="d-flex gap-2 flex-wrap">
      <a class="btn btn-light" href="<?= url('admin/permohonan/cetak/' . $r['id']) ?>" target="_blank" data-testid="cetak-surat-btn"><i class="bi bi-printer me-1"></i>Cetak</a>
      <?php if (LetterApproval::tteAllowed($r)): ?><a class="btn btn-light" href="<?= url('admin/permohonan/cetak/' . $r['id'] . '?tte=1') ?>" target="_blank" data-testid="cetak-surat-tte-btn"><i class="bi bi-patch-check me-1"></i>Cetak + Cap TTE</a><?php endif; ?>
    </div>
    <?php endif; ?>
  </header>

  <ol class="pd-track<?= $r['status'] === 'ditolak' ? ' is-rejected' : '' ?>" data-testid="permohonan-track">
    <?php foreach ($track as $i => [$label, $done]): ?>
    <li class="<?= $done ? 'is-done' : '' ?>"><span><?= $done ? '<i class="bi bi-check-lg"></i>' : $i + 1 ?></span><?= e($label) ?></li>
    <?php endforeach; ?>
  </ol>

  <?php if ($pickupWait): ?>
  <div class="pl-alert is-static" data-testid="pickup-callout">
    <span class="pl-alert-ic"><i class="bi bi-building-check"></i></span>
    <span class="flex-grow-1"><strong>Warga akan mengambil surat di kantor</strong><small>Diminta <?= e(tgl_id($r['pickup_requested_at'], true)) ?>. Siapkan surat cetak bertanda tangan.</small></span>
    <form method="post" action="<?= url('admin/permohonan/diambil/' . $r['id']) ?>"><?= csrf_field() ?>
      <button class="btn btn-dark btn-sm" data-testid="pickup-done-btn"><i class="bi bi-check2-circle me-1"></i>Sudah diambil</button></form>
  </div>
  <?php elseif (!empty($r['picked_up_at'])): ?>
  <p class="small text-muted mb-4" data-testid="picked-up-info"><i class="bi bi-building-check me-1"></i>Surat diambil di kantor pada <?= e(tgl_id($r['picked_up_at'], true)) ?>.</p>
  <?php endif; ?>

  <?php if ($oneTime): ?>
  <div class="ap-callout" data-testid="letter-link-callout">
    <div class="ap-callout-ic"><i class="bi bi-link-45deg"></i></div>
    <div class="flex-grow-1 min-w-0">
      <strong>Link unduh pribadi untuk pemohon</strong>
      <p class="mb-2 small text-muted">Link ini hanya ditampilkan sekali. Berlaku 3 hari dan hanya bisa dibuka lewat tautan ini.</p>
      <div class="input-group input-group-sm">
        <input class="form-control font-monospace" readonly value="<?= e($oneTime['link']) ?>" id="letterLinkInput" data-testid="letter-link-input">
        <button class="btn btn-light" type="button" onclick="navigator.clipboard.writeText(document.getElementById('letterLinkInput').value);this.innerHTML='<i class=&quot;bi bi-check2&quot;></i> Tersalin'" data-testid="letter-link-copy"><i class="bi bi-clipboard"></i> Salin</button>
      </div>
    </div>
    <a class="btn btn-success" href="<?= e($oneTime['wa']) ?>" target="_blank" rel="noopener" data-testid="letter-wa-manual"><i class="bi bi-whatsapp me-1"></i>Kirim manual via WhatsApp</a>
  </div>
  <?php endif; ?>

  <div class="row g-4">
    <div class="col-lg-7">
      <section class="acard">
        <div class="acard-head"><h6 class="mb-0">Data Pemohon</h6></div>
        <div class="acard-body">
          <dl class="ap-dl">
            <dt>Nama</dt><dd><strong data-testid="permohonan-nama"><?= e($r['nama']) ?></strong></dd>
            <dt>NIK</dt><dd class="font-monospace"><?= e($r['nik']) ?></dd>
            <dt>WhatsApp</dt><dd><?php if ($r['no_hp']): ?><a href="<?= e(Fonnte::chatLink((string) $r['no_hp'])) ?>" target="_blank" rel="noopener" class="text-success fw-semibold" data-testid="request-contact-wa"><i class="bi bi-whatsapp me-1"></i><?= e(Fonnte::display((string) $r['no_hp'])) ?></a><?php else: ?>-<?php endif; ?></dd>
            <dt>Alamat</dt><dd><?= e($r['alamat'] ?: '-') ?></dd>
            <dt>Keperluan</dt><dd><?= nl2br(e($r['keperluan'])) ?></dd>
            <dt>Diajukan</dt><dd><?= tgl_id($r['created_at'], true) ?></dd>
            <?php if ($r['letter_number']): ?><dt>Nomor Surat</dt><dd class="font-monospace"><?= e($r['letter_number']) ?></dd><?php endif; ?>
            <?php if ($r['attachment']): ?><dt>Lampiran</dt><dd><a href="<?= e(upload_url($r['attachment'])) ?>" target="_blank"><i class="bi bi-paperclip"></i> Lihat lampiran</a></dd><?php endif; ?>
          </dl>
        </div>
      </section>

      <?php if ($isDone && $r['delivery_mode'] === 'wa'): ?>
      <section class="acard mt-4" data-testid="letter-digital-card">
        <div class="acard-head"><h6 class="mb-0"><i class="bi bi-file-earmark-lock2 me-2"></i>Surat Digital</h6>
          <?php if ($r['tte_signed']): ?><span class="badge text-bg-success"><i class="bi bi-patch-check-fill me-1"></i>TTE</span><?php endif; ?></div>
        <div class="acard-body">
          <?php if ($fileAvailable): ?>
          <div class="ap-file">
            <i class="bi bi-file-earmark-pdf"></i>
            <div class="flex-grow-1">
              <strong>File tersedia</strong>
              <div class="small text-muted">Terhapus otomatis <span data-testid="letter-expires"><?= tgl_id($r['letter_expires_at'], true) ?></span> · Diunduh <?= (int) $r['letter_downloads'] ?>×</div>
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2 mt-3">
            <form method="post" action="<?= url('admin/permohonan/resend/' . $r['id']) ?>"><?= csrf_field() ?>
              <button class="btn btn-sm btn-primary" data-testid="letter-resend-btn"><i class="bi bi-whatsapp me-1"></i>Kirim ulang link</button></form>
            <form method="post" action="<?= url('admin/permohonan/hapus_file/' . $r['id']) ?>" data-confirm="Hapus file surat sekarang? Link unduh tidak akan berlaku lagi."><?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-danger" data-testid="letter-delete-file-btn"><i class="bi bi-trash3 me-1"></i>Hapus file</button></form>
          </div>
          <p class="small text-muted mt-2 mb-0">Kirim ulang membuat link baru; link lama langsung tidak berlaku.</p>
          <?php else: ?>
          <div class="ap-file is-gone" data-testid="letter-file-gone"><i class="bi bi-hourglass-bottom"></i><div><strong>File sudah dihapus</strong><div class="small text-muted">Masa simpan 3 hari berakhir. Unggah ulang bila pemohon membutuhkannya.</div></div></div>
          <?php endif; ?>
          <a class="small d-inline-block mt-3" href="<?= e($verifyUrl) ?>" target="_blank" data-testid="letter-verify-link"><i class="bi bi-qr-code me-1"></i>Halaman verifikasi keaslian surat</a>
        </div>
      </section>
      <?php endif; ?>
    </div>

    <div class="col-lg-5">
      <?php $ap = $r['approval_status'] ?? ''; $fix = $r['fix_status'] ?? ''; $fixFiles = json_decode((string) ($r['fix_files'] ?? ''), true) ?: []; ?>
      <?php if (!LetterApproval::locked($r) && $r['status'] !== 'selesai'): ?>
      <section class="acard mb-4" data-testid="requirements-card">
        <div class="acard-head"><h6 class="mb-0"><i class="bi bi-clipboard-check me-1"></i>Periksa syarat</h6></div>
        <div class="acard-body">
          <?php if ($fix === 'menunggu'): ?>
            <div class="alert alert-warning mb-3" data-testid="fix-waiting"><i class="bi bi-hourglass-split me-1"></i>Menunggu warga melengkapi syarat (tautan berlaku s/d <?= e(tgl_id($r['fix_expires_at'], true)) ?>).<br><small><b>Catatan Anda:</b> <?= e($r['fix_note']) ?></small></div>
          <?php elseif ($fix === 'dikirim'): ?>
            <div class="alert alert-info mb-3" data-testid="fix-submitted"><i class="bi bi-paperclip me-1"></i>Warga sudah mengirim kekurangan syarat <?= e(tgl_id($r['fix_submitted_at'], true)) ?>.<?php if (!empty($r['fix_message'])): ?><br><small><?= nl2br(e($r['fix_message'])) ?></small><?php endif; ?></div>
          <?php elseif ($r['status'] === 'ditolak' && ($r['fix_mode'] ?? '') === 'ulang'): ?>
            <div class="alert alert-danger mb-3" data-testid="fix-rejected">Pengajuan ditolak, warga diminta mengajukan ulang.<br><small><?= e($r['fix_note']) ?></small></div>
          <?php endif; ?>
          <?php if ($fixFiles): ?><div class="small mb-3" data-testid="fix-files"><b>Berkas tambahan dari warga:</b><?php foreach ($fixFiles as $i => $ff): ?><br><a href="<?= e(upload_url($ff)) ?>" target="_blank"><i class="bi bi-paperclip"></i> Berkas <?= $i + 1 ?></a><?php endforeach; ?></div><?php endif; ?>
          <?php if ($r['status'] !== 'ditolak'): ?>
          <p class="small text-muted mb-2">Syarat belum lengkap? Kirim catatan ke WhatsApp warga.</p>
          <form method="post" action="<?= url('admin/permohonan/kembalikan/' . $r['id']) ?>" data-testid="return-form"><?= csrf_field() ?>
            <textarea class="form-control mb-2" name="note" rows="3" required placeholder="Contoh: foto KK belum jelas, mohon kirim ulang" data-testid="return-note"></textarea>
            <div class="d-grid gap-1 mb-2 small">
              <label class="form-check"><input class="form-check-input" type="radio" name="mode" value="lengkapi" checked data-testid="return-mode-lengkapi"> <span class="form-check-label"><b>Minta lengkapi</b> — warga kirim kekurangan lewat tautan, tiket tetap</span></label>
              <label class="form-check"><input class="form-check-input" type="radio" name="mode" value="ulang" data-testid="return-mode-ulang"> <span class="form-check-label"><b>Tolak &amp; ajukan ulang</b> — pengajuan ditutup, warga mengisi formulir baru</span></label>
            </div>
            <button class="btn btn-outline-warning w-100" data-testid="return-submit"><i class="bi bi-arrow-return-left me-1"></i>Kirim catatan ke warga</button>
          </form>
          <?php endif; ?>
        </div>
      </section>
      <?php endif; ?>
      <section class="acard mb-4" data-testid="approval-card">
        <div class="acard-head"><h6 class="mb-0"><i class="bi bi-pen me-1"></i>Persetujuan Kades / Sekdes</h6></div>
        <div class="acard-body">
          <?php if ($ap === 'menunggu' || $ap === 'diproses'): ?>
            <div class="alert alert-warning mb-2" data-testid="approval-waiting"><i class="bi bi-hourglass-split me-1"></i>Menunggu persetujuan sejak <?= e(tgl_id($r['approval_requested_at'], true)) ?>. TTE dibubuhkan otomatis setelah disetujui.</div>
            <a class="btn btn-light w-100" href="<?= url('admin/permohonan/buat/' . $r['id']) ?>" data-testid="approval-view-letter"><i class="bi bi-file-earmark-text me-1"></i>Lihat surat</a>
          <?php elseif ($ap === 'disetujui'): ?>
            <div class="alert alert-success mb-2" data-testid="approval-approved"><i class="bi bi-patch-check-fill me-1"></i>Disetujui <b><?= e($r['approver_name']) ?></b> (<?= e($r['approver_title']) ?>) · <?= e(tgl_id($r['approved_at'], true)) ?></div>
            <?php if (empty($r['letter_file'])): ?>
            <p class="small text-muted mb-2" data-testid="online-letter-expiry"><?= LetterDelivery::onlineAvailable($r) ? 'Tautan surat di WA pemohon berlaku sampai ' . e(tgl_id($r['letter_expires_at'], true)) . '.' : 'Tautan surat di WA pemohon sudah tidak berlaku.' ?></p>
            <form method="post" action="<?= url('admin/permohonan/resend/' . $r['id']) ?>"><?= csrf_field() ?>
              <button class="btn btn-success w-100" data-testid="online-letter-resend-btn"><i class="bi bi-whatsapp me-1"></i>Kirim ulang tautan surat ke WA (3 hari baru)</button></form>
            <?php endif; ?>
          <?php else: ?>
            <?php if ($ap === 'ditolak'): ?><div class="alert alert-danger" data-testid="approval-rejected"><b>Dikembalikan oleh <?= e($r['approver_name']) ?>:</b><br><?= nl2br(e($r['reject_reason'])) ?></div><?php endif; ?>
            <?php $hasDraft = ($r['letter_mode'] ?? '') === 'file' ? !empty($r['letter_draft_file']) : !empty($r['letter_body']); ?>
            <p class="small text-muted">Langkah: buat surat di website atau unggah file surat, lalu kirim ke Kepala Desa / Sekretaris Desa. TTE dibubuhkan setelah disetujui.</p>
            <a class="btn <?= $hasDraft ? 'btn-light' : 'btn-primary' ?> w-100 mb-2" href="<?= url('admin/permohonan/buat/' . $r['id']) ?>" data-testid="approval-compose-btn"><i class="bi bi-pencil-square me-1"></i><?= $hasDraft ? 'Edit surat' : 'Buat surat' ?></a>
            <?php if ($hasDraft): ?>
            <form method="post" action="<?= url('admin/persetujuan/ajukan/' . $r['id']) ?>"><?= csrf_field() ?>
              <button class="btn btn-primary w-100" data-testid="approval-submit-btn"><i class="bi bi-send-check me-1"></i><?= $ap === 'ditolak' ? 'Kirim ulang ke Kepala Desa' : 'Kirim ke Kepala Desa' ?></button></form>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      </section>
      <section class="acard">
        <div class="acard-head"><h6 class="mb-0">Proses Permohonan</h6></div>
        <div class="acard-body">
          <form method="post" action="<?= url('admin/permohonan/status/' . $r['id']) ?>" enctype="multipart/form-data" id="letterForm" data-testid="permohonan-form">
            <?= csrf_field() ?>
            <input type="hidden" name="tte_applied" value="0" id="tteApplied">
            <label class="form-label">Status</label>
            <div class="ap-seg mb-3" role="radiogroup">
              <?php foreach (['baru' => 'Baru', 'diproses' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Ditolak'] as $sv => $sl): ?>
              <label><input type="radio" name="status" value="<?= $sv ?>" <?= $r['status'] === $sv ? 'checked' : '' ?> data-testid="permohonan-status-<?= $sv ?>"><span><?= $sl ?></span></label>
              <?php endforeach; ?>
            </div>

            <div id="doneBox" class="ap-reveal" <?= $isDone ? '' : 'hidden' ?>>
              <label class="form-label">Saat selesai, surat diserahkan dengan cara</label>
              <div class="ap-choice mb-3">
                <label class="ap-choice-item"><input type="radio" name="delivery_mode" value="wa" <?= ($r['delivery_mode'] ?? '') === 'wa' ? 'checked' : '' ?> data-testid="delivery-mode-wa">
                  <span><i class="bi bi-whatsapp"></i><strong>Kirim file lewat WhatsApp</strong><small>Pemohon menerima link unduh pribadi, berlaku 3 hari</small></span></label>
                <label class="ap-choice-item"><input type="radio" name="delivery_mode" value="notif" <?= ($r['delivery_mode'] ?? '') !== 'wa' ? 'checked' : '' ?> data-testid="delivery-mode-notif">
                  <span><i class="bi bi-bell"></i><strong>Hanya notifikasi selesai</strong><small>Pemohon diberi tahu untuk mengambil di kantor desa</small></span></label>
              </div>

              <div id="waBox" class="ap-reveal" hidden>
                <label class="form-label" for="letterFile">File surat <span class="text-muted fw-normal">(PDF, JPG, PNG · maks 15 MB)</span></label>
                <input class="form-control mb-2" type="file" name="letter_file" id="letterFile" accept="application/pdf,image/jpeg,image/png" data-testid="letter-file-input">
                <div class="form-check form-switch mb-2">
                  <input class="form-check-input" type="checkbox" id="tteToggle" data-testid="tte-toggle" <?= LetterApproval::tteAllowed($r) ? '' : 'disabled' ?>>
                  <label class="form-check-label" for="tteToggle"><strong>Bubuhkan TTE</strong> + QR verifikasi<?php if (!LetterApproval::tteAllowed($r)): ?> <span class="small text-muted d-block" data-testid="tte-needs-approval">Bisa setelah surat disetujui Kepala Desa / Sekretaris Desa.</span><?php endif; ?></label>
                </div>
                <div id="tteBox" class="ap-reveal ap-tte" hidden>
                  <canvas id="ttePreview" width="900" height="360" data-testid="tte-preview"></canvas>
                  <div class="row g-2 mt-1">
                    <div class="col-6"><label class="form-label small">Posisi</label>
                      <select class="form-select form-select-sm" id="ttePos" data-testid="tte-position">
                        <option value="right">Kanan bawah</option><option value="center">Tengah bawah</option><option value="left">Kiri bawah</option>
                      </select></div>
                    <div class="col-6"><label class="form-label small">Halaman</label>
                      <select class="form-select form-select-sm" id="ttePage" data-testid="tte-page">
                        <option value="last">Halaman terakhir</option><option value="first">Halaman pertama</option><option value="all">Semua halaman</option>
                      </select></div>
                  </div>
                  <p class="small text-muted mt-2 mb-0">Cap ditempel langsung ke file sebelum diunggah. File JPG/PNG otomatis diubah menjadi PDF.</p>
                </div>
              </div>
            </div>

            <label class="form-label mt-1">Nomor Surat</label>
            <input class="form-control mb-3" name="letter_number" value="<?= e($r['letter_number']) ?>" placeholder="Otomatis saat selesai jika kosong" data-testid="permohonan-letter-number">
            <label class="form-label">Catatan untuk pemohon</label>
            <textarea class="form-control mb-3" name="admin_note" rows="3" placeholder="Tampil saat warga cek status tiket" data-testid="permohonan-note"><?= e($r['admin_note']) ?></textarea>
            <button class="btn btn-primary w-100" id="letterSubmit" data-testid="permohonan-save"><i class="bi bi-check-lg me-1"></i>Simpan Perubahan</button>
          </form>
        </div>
      </section>

      <details class="acard ap-details mt-4" data-testid="tte-settings">
        <summary class="acard-head"><h6 class="mb-0"><i class="bi bi-patch-check me-2"></i>Pengaturan TTE</h6><i class="bi bi-chevron-down"></i></summary>
        <div class="acard-body">
          <form method="post" action="<?= url('admin/permohonan/tte_settings') ?>" enctype="multipart/form-data">
            <?= csrf_field() ?><input type="hidden" name="back" value="<?= (int) $r['id'] ?>">
            <label class="form-label small">Jabatan penandatangan</label>
            <input class="form-control form-control-sm mb-2" name="tte_signer_title" value="<?= e(setting('tte_signer_title')) ?>" placeholder="<?= e('Kepala ' . setting('village_name')) ?>" data-testid="tte-signer-title">
            <label class="form-label small">Nama penandatangan</label>
            <input class="form-control form-control-sm mb-2" name="tte_signer_name" value="<?= e(setting('tte_signer_name')) ?>" placeholder="<?= e(setting('kepala_desa_nama')) ?>" data-testid="tte-signer-name">
            <button class="btn btn-sm btn-light w-100" data-testid="tte-settings-save">Simpan Pengaturan</button>
          </form>
        </div>
      </details>
    </div>
  </div>
</div>
<script>
window.LETTER_TTE = <?= json_encode([
    'verifyUrl' => $verifyUrl, 'code' => $verifyCode,
    'village' => strtoupper('Pemerintah ' . setting('village_name')),
    'region' => strtoupper(trim('Kab. ' . setting('kabupaten'))),
    'title' => $signerTitle, 'name' => $signerName,
    'number' => $r['letter_number'] ?: '',
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= asset('vendor/qrcode/qrcode.js') ?>"></script>
<script src="<?= asset('vendor/pdflib/pdf-lib.min.js') ?>" defer></script>
<script src="<?= asset('js/tte-stamp.js') ?>" defer></script>
<script src="<?= asset('js/letter-tte.js') ?>" defer></script>
