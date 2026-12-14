<?php
/** Kepala halaman kartu publik bergaya Apple (dipakai halaman ambil & lengkapi). $pageTitle wajib. */
$village = setting('village_name');
$logo = setting('logo');
?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow, noarchive">
<meta name="referrer" content="no-referrer">
<title><?= e($pageTitle) ?> · <?= e($village) ?></title>
<link href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
<style>
:root{--ink:#1d1d1f;--mute:#6e6e73;--hair:rgba(0,0,0,.08);--brand:<?= e(setting_color('primary_color', '#00B589')) ?>;--ez:cubic-bezier(.22,1,.36,1)}
*{box-sizing:border-box}body{margin:0;min-height:100vh;display:grid;place-items:center;background:#f5f5f7;color:var(--ink);font-family:-apple-system,BlinkMacSystemFont,"SF Pro Text","Segoe UI",system-ui,sans-serif;padding:24px}
.card{width:100%;max-width:460px;background:#fff;border-radius:28px;padding:36px 30px;box-shadow:0 0 0 1px var(--hair),0 30px 60px -30px rgba(0,0,0,.25);text-align:center;animation:rise .8s var(--ez) both}
@keyframes rise{from{opacity:0;transform:translateY(16px) scale(.98)}to{opacity:1;transform:none}}
.logo{height:44px;margin-bottom:14px}.ic{width:72px;height:72px;margin:0 auto 18px;border-radius:22px;display:grid;place-items:center;font-size:2rem;color:#fff;background:var(--brand);box-shadow:0 16px 30px -14px var(--brand)}
.ic.off{background:#8e8e93;box-shadow:none}.ic.warn{background:#ff9f0a;box-shadow:0 16px 30px -14px #ff9f0a}
h1{font-size:1.6rem;letter-spacing:-.03em;margin:0 0 6px}p{color:var(--mute);margin:0 0 22px;line-height:1.5}
dl{display:grid;grid-template-columns:auto 1fr;gap:8px 16px;text-align:left;background:#f5f5f7;border-radius:16px;padding:16px 18px;margin:0 0 22px;font-size:.92rem}
dt{color:var(--mute)}dd{margin:0;font-weight:600;word-break:break-word}
.btn{display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:15px 20px;border:0;border-radius:999px;background:var(--ink);color:#fff;text-decoration:none;font-weight:600;font-size:1rem;font-family:inherit;cursor:pointer;transition:transform .3s var(--ez),background-color .2s}
.btn:hover{background:#000;transform:translateY(-1px)}.btn.light{background:#e8e8ed;color:var(--ink)}.btn.light:hover{background:#dcdce1}
.note{font-size:.8rem;color:var(--mute);margin-top:16px;display:flex;gap:6px;justify-content:center;align-items:center}
.box{background:#fff8eb;border-radius:16px;padding:14px 16px;text-align:left;font-size:.95rem;line-height:1.5;margin:0 0 20px;color:#5c3d00}
label.f{display:block;text-align:left;font-size:.9rem;font-weight:600;margin:0 0 6px}
textarea,input[type=file]{width:100%;font:inherit;border:1px solid #d2d2d7;border-radius:14px;padding:12px 14px;margin:0 0 16px;background:#fff}
textarea{min-height:90px;resize:vertical}textarea:focus{outline:none;border-color:#0071e3;box-shadow:0 0 0 4px rgba(0,113,227,.15)}
.alert{background:#ffe5e7;color:#a1000f;border-radius:14px;padding:12px 14px;margin:0 0 16px;font-size:.92rem;text-align:left}
</style>
</head>
<body>
<main class="card">
  <?php if ($logo): ?><img class="logo" src="<?= e(upload_url($logo)) ?>" alt=""><?php endif; ?>
