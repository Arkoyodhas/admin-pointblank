<?php /* Jenis Layanan: pintasan ke editor format surat lengkap untuk jenis surat ini. */
$svcId = $row ? (int) $row['id'] : 0;
$svcFmt = $svcId ? LetterFormat::serviceFormat($svcId) : null;
?>
<div class="acard mt-4" data-testid="layanan-format-card">
  <div class="acard-body d-flex flex-wrap align-items-center justify-content-between gap-3">
    <div>
      <h6 class="mb-1"><i class="bi bi-file-earmark-richtext me-1"></i>Format surat jenis ini</h6>
      <p class="small text-muted mb-0">
        <?php if (!$svcId): ?>Simpan jenis layanan dulu, lalu buka lagi untuk mengatur format suratnya.
        <?php elseif ($svcFmt && $svcFmt['fmt_mode'] === 'khusus'): ?><span class="badge bg-success-subtle text-success me-1">Format khusus</span>Kop, huruf, kertas, logo, tanda tangan, TTE dan isi surat diatur sendiri.
        <?php else: ?><span class="badge bg-secondary-subtle text-secondary me-1">Format umum</span>Masih mengikuti Format &amp; Logo Surat untuk semua surat.<?php endif; ?>
      </p>
    </div>
    <?php if ($svcId): ?>
      <a class="btn btn-primary" href="<?= url('admin/permohonan/surat?layanan=' . $svcId) ?>" data-testid="layanan-format-open"><i class="bi bi-sliders me-1"></i>Atur Format Surat</a>
    <?php endif; ?>
  </div>
</div>
