<?php
$village = setting('village_name');
$mask = static function (string $name): string {
    return implode(' ', array_map(static fn($w) => mb_substr($w, 0, 2) . str_repeat('*', max(1, mb_strlen($w) - 2)), preg_split('/\s+/', trim($name)) ?: []));
};
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Verifikasi Surat · <?= e($village) ?></title>
<link href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
<style>
:root{--ink:#1d1d1f;--mute:#6e6e73;--hair:rgba(0,0,0,.08);--ez:cubic-bezier(.22,1,.36,1)}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f5f5f7;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",system-ui,sans-serif;padding:24px}
.card{width:100%;max-width:460px;background:#fff;border-radius:28px;padding:36px 32px;box-shadow:0 0 0 1px var(--hair),0 30px 60px -30px rgba(0,0,0,.25);text-align:center;animation:rise .8s var(--ez) both}
@keyframes rise{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
.ic{width:76px;height:76px;margin:0 auto 18px;border-radius:50%;display:grid;place-items:center;font-size:2.2rem;color:#fff;background:#34c759;box-shadow:0 0 0 10px rgba(52,199,89,.12)}
.ic.bad{background:#ff3b30;box-shadow:0 0 0 10px rgba(255,59,48,.1)}
h1{font-size:1.55rem;letter-spacing:-.03em;margin:0 0 6px}p{color:var(--mute);margin:0 0 22px;line-height:1.5}
dl{display:grid;grid-template-columns:auto 1fr;gap:8px 16px;text-align:left;background:#f5f5f7;border-radius:16px;padding:16px 18px;margin:0;font-size:.92rem}
dt{color:var(--mute)}dd{margin:0;font-weight:600}
</style>
</head>
<body>
<main class="card" data-testid="letter-verify-page">
<?php if ($r): ?>
  <div class="ic"><i class="bi bi-patch-check-fill"></i></div>
  <h1 data-testid="letter-verify-valid">Surat terverifikasi</h1>
  <p>Dokumen ini benar diterbitkan oleh Pemerintah <?= e($village) ?>.</p>
  <dl>
    <dt>Jenis surat</dt><dd><?= e($r['service_name']) ?></dd>
    <dt>Nomor surat</dt><dd><?= e($r['letter_number'] ?: '-') ?></dd>
    <dt>Atas nama</dt><dd><?= e($mask((string) $r['nama'])) ?></dd>
    <dt>Diterbitkan</dt><dd><?= tgl_id($r['updated_at']) ?></dd>
    <dt>Penandatangan</dt><dd><?= e(!empty($r['approver_title']) ? $r['approver_title'] : (setting('tte_signer_title') ?: 'Kepala ' . $village)) ?><br><?= e(!empty($r['approver_name']) ? $r['approver_name'] : (setting('tte_signer_name') ?: setting('kepala_desa_nama'))) ?></dd>
    <?php if (($r['approval_status'] ?? '') === 'disetujui' && !empty($r['approved_at'])): ?><dt>Disetujui</dt><dd data-testid="letter-verify-approved"><?= e($r['approver_name']) ?> · <?= e(tgl_id($r['approved_at'], true)) ?></dd><?php endif; ?>
    <dt>Kode</dt><dd class="font-monospace"><?= e($code) ?></dd>
  </dl>
<?php else: ?>
  <div class="ic bad"><i class="bi bi-x-lg"></i></div>
  <h1 data-testid="letter-verify-invalid">Surat tidak dikenali</h1>
  <p>Kode verifikasi tidak terdaftar atau surat belum diterbitkan. Waspadai dokumen palsu dan hubungi kantor <?= e($village) ?>.</p>
<?php endif; ?>
</main>
</body>
</html>
