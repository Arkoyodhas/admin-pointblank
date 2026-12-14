<?php
$village = setting('village_name');
$logo = setting('logo');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="referrer" content="no-referrer">
<title>Unduh Surat · <?= e($village) ?></title>
<link href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
<style>
:root{--ink:#1d1d1f;--mute:#6e6e73;--hair:rgba(0,0,0,.08);--brand:<?= e(setting_color('primary_color', '#00B589')) ?>;--ez:cubic-bezier(.22,1,.36,1)}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f5f5f7;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",system-ui,sans-serif;padding:24px}
.card{width:100%;max-width:440px;background:#fff;border-radius:28px;padding:36px 32px;box-shadow:0 0 0 1px var(--hair),0 30px 60px -30px rgba(0,0,0,.25);text-align:center;animation:rise .8s var(--ez) both}
@keyframes rise{from{opacity:0;transform:translateY(16px) scale(.98)}to{opacity:1;transform:none}}
.logo{height:44px;margin-bottom:14px}.ic{width:72px;height:72px;margin:0 auto 18px;border-radius:22px;display:grid;place-items:center;font-size:2rem;color:#fff;background:var(--brand);box-shadow:0 16px 30px -14px var(--brand)}
.ic.off{background:#8e8e93;box-shadow:none}
h1{font-size:1.6rem;letter-spacing:-.03em;margin:0 0 6px}p{color:var(--mute);margin:0 0 22px;line-height:1.5}
dl{display:grid;grid-template-columns:auto 1fr;gap:8px 16px;text-align:left;background:#f5f5f7;border-radius:16px;padding:16px 18px;margin:0 0 22px;font-size:.92rem}
dt{color:var(--mute)}dd{margin:0;font-weight:600;word-break:break-word}
.btn{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:15px 20px;border-radius:999px;background:var(--ink);color:#fff;text-decoration:none;font-weight:600;font-size:1rem;transition:transform .3s var(--ez),background-color .2s}
.btn:hover{background:#000;transform:translateY(-1px)}.btn i{transition:transform .3s var(--ez)}.btn:hover i{transform:translateY(2px)}
.note{font-size:.8rem;color:var(--mute);margin-top:16px;display:flex;gap:6px;justify-content:center;align-items:center}
</style>
</head>
<body>
<main class="card" data-testid="letter-download-page">
  <?php if ($logo): ?><img class="logo" src="<?= e(upload_url($logo)) ?>" alt=""><?php endif; ?>
  <?php if ($r && $available): ?>
    <div class="ic"><i class="bi bi-file-earmark-check"></i></div>
    <h1>Surat Anda siap</h1>
    <p>Halo <?= e($r['nama']) ?>, surat permohonan Anda telah selesai diproses.</p>
    <dl>
      <dt>Layanan</dt><dd><?= e($r['service_name']) ?></dd>
      <dt>Tiket</dt><dd><?= e($r['ticket']) ?></dd>
      <dt>No. Surat</dt><dd><?= e($r['letter_number'] ?: '-') ?></dd>
      <dt>Berlaku s/d</dt><dd data-testid="letter-download-expiry"><?= tgl_id($r['letter_expires_at'], true) ?></dd>
    </dl>
    <?php if (!empty($r['letter_file'])): ?>
    <a class="btn" href="<?= url('layanan/unduh/' . $token . '/file') ?>" rel="noreferrer" data-testid="letter-download-btn"><i class="bi bi-download"></i>Unduh Surat</a>
    <div class="note"><i class="bi bi-shield-lock"></i>Tautan pribadi. File terhapus otomatis setelah 3 hari.</div>
    <?php else: ?>
    <a class="btn" href="<?= url('layanan/unduh/' . $token . '/surat') ?>" rel="noreferrer" target="_blank" data-testid="letter-view-btn"><i class="bi bi-file-earmark-pdf"></i>Lihat Surat</a>
    <div class="note"><i class="bi bi-shield-lock"></i>Surat sudah ditandatangani elektronik. Tekan tombol cetak lalu pilih “Simpan sebagai PDF”. Tautan pribadi ini berlaku 3 hari.</div>
    <?php endif; ?>
    <a href="<?= url('layanan/unduh/' . $token . '/ambil') ?>" style="display:block;margin-top:18px;color:#0071e3;text-decoration:none;font-weight:500" data-testid="letter-pickup-link"><i class="bi bi-building"></i> Ingin ambil surat langsung di kantor desa?</a>
  <?php elseif ($r): ?>
    <div class="ic off"><i class="bi bi-hourglass-bottom"></i></div>
    <h1 data-testid="letter-expired-title">Tautan sudah berakhir</h1>
    <p>Tautan surat hanya berlaku 3 hari dan kini sudah berakhir. Silakan hubungi kantor <?= e($village) ?> bila masih membutuhkannya.</p>
  <?php else: ?>
    <div class="ic off"><i class="bi bi-link-45deg"></i></div>
    <h1 data-testid="letter-invalid-title">Tautan tidak valid</h1>
    <p>Tautan tidak ditemukan atau sudah tidak berlaku. Pastikan Anda membuka tautan langsung dari pesan WhatsApp.</p>
  <?php endif; ?>
</main>
</body>
</html>
