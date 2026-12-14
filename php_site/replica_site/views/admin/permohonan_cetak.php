<?php
$f = LetterFormat::forService((int) ($r['service_id'] ?? 0));
[$logoL, $logoR] = LetterFormat::logos();
[$pw, $ph] = explode(' ', LetterFormat::PAPERS[$f['paper']][0]);
$letterDate = tgl_id($r['approved_at'] ?? null ?: ($r['updated_at'] ?? null ?: date('Y-m-d')));
$signerTitle = !empty($r['approver_title']) ? $r['approver_title'] : (setting('tte_signer_title') ?: 'Kepala ' . setting('village_name'));
$signerName = !empty($r['approver_name']) ? $r['approver_name'] : (setting('tte_signer_name') ?: setting('kepala_desa_nama'));
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Surat - <?= e($r['ticket']) ?></title>
<style>
@page{size:<?= $pw ?> <?= $ph ?>;margin:<?= $f['mt'] ?>mm <?= $f['ms'] ?>mm <?= $f['mb'] ?>mm}
body{margin:0;background:#eef0f3;color:#000}
.sheet{width:<?= $pw ?>;min-height:<?= $ph ?>;box-sizing:border-box;margin:20px auto;padding:<?= $f['mt'] ?>mm <?= $f['ms'] ?>mm <?= $f['mb'] ?>mm;background:#fff;box-shadow:0 4px 20px rgba(0,0,0,.12)}
.kop{display:flex;align-items:center;gap:16px;margin-bottom:24px;text-align:center}
.kop .teks{flex:1}.kop-spacer{flex:0 0 auto}
.kop h4,.kop h3{margin:0;text-transform:uppercase}
.kop small{display:block}
.kop-html p,.kop-html div{margin:0;line-height:1.2}
.isi{white-space:pre-wrap;line-height:1.7;text-align:justify}
.isi-html{white-space:normal}.isi-html p{margin:0 0 .5em}.isi-html table{border-collapse:collapse}.isi-html td,.isi-html th{padding:1px 6px 1px 0;vertical-align:top}
.sign-row{margin-top:40px}
.sign-main,.sign-know{text-align:center;min-width:240px}
.sign-know{white-space:pre-line}
.nama{margin-top:80px;font-weight:bold;text-decoration:underline}
.place-date{margin-bottom:6px}
.no-print{max-width:<?= $pw ?>;margin:16px auto 0;font-family:sans-serif}
.tte{display:flex;gap:14px;align-items:center;border:1px solid #1f3a93;border-radius:10px;padding:10px 14px 10px 10px;font-family:Arial,sans-serif;font-size:9.5pt;line-height:1.35;color:#111;text-align:left;max-width:100%;box-sizing:border-box}
.tte .tte-qr{flex:0 0 auto}.tte .tte-qr img{display:block}.tte b{font-size:11pt}.tte small{color:#444}
<?= LetterFormat::css($f, '.sheet') ?>

@media print{body{background:#fff}.no-print{display:none}.sheet{width:auto;min-height:0;margin:0;padding:0;box-shadow:none}}
</style>
</head>
<body>
<div class="no-print"><button onclick="window.print()">🖨️ Cetak / Simpan sebagai PDF</button> <small>Kertas <?= e($f['paper']) ?> — pilih ukuran kertas yang sama saat mencetak.</small></div>
<div class="sheet" data-testid="cetak-sheet">
<div class="kop" data-testid="cetak-kop">
  <?php if (in_array($f['logo_pos'], ['left', 'both'], true) && $logoL): ?><img src="<?= e($logoL) ?>" alt="Logo"><?php elseif ($f['logo_pos'] === 'right'): ?><span class="kop-spacer" style="width:<?= $f['logo_h'] ?>px"></span><?php endif; ?>
  <div class="teks">
    <?php if ($f['kop_mode'] === 'html'): ?><div class="kop-html" data-testid="cetak-kop-html"><?= LetterFormat::sanitizeKop($f['kop_html']) ?></div><?php else: ?>
    <?php if ($f['kop1'] !== ''): ?><h4 class="kl1"><?= e($f['kop1']) ?></h4><?php endif; ?>
    <?php if ($f['kop2'] !== ''): ?><h4 class="kl2"><?= e($f['kop2']) ?></h4><?php endif; ?>
    <?php if ($f['kop3'] !== ''): ?><h3 class="kl3"><?= e($f['kop3']) ?></h3><?php endif; ?>
    <?php if ($f['kop4'] !== ''): ?><small class="kl4"><?= e($f['kop4']) ?></small><?php endif; ?>
    <?php endif; ?>
  </div>
  <?php if (in_array($f['logo_pos'], ['right', 'both'], true) && $logoR): ?><img src="<?= e($f['logo_pos'] === 'right' ? $logoL : $logoR) ?>" alt="Logo"><?php elseif ($f['logo_pos'] === 'left'): ?><span class="kop-spacer" style="width:<?= $f['logo_h'] ?>px"></span><?php endif; ?>
</div>
<?php if (!empty($isiHtml)): ?><div class="isi isi-html" id="letterBody" data-testid="cetak-isi"><?= $isiHtml ?></div><?php else: ?><div class="isi" id="letterBody" data-testid="cetak-isi"><?= e($isi) ?></div><?php endif; ?>

<div class="sign-row" data-testid="cetak-sign">
  <?php if ($f['know']): ?><div class="sign-know" data-testid="cetak-know"><?= e($f['know_label']) ?><div class="nama"><?= e($f['know_name'] ?: '........................') ?></div></div><?php endif; ?>
  <div class="sign-main">
    <?php if ($f['place_date']): ?><div class="place-date"><?= e($f['place']) ?>, <?= e($letterDate) ?></div><?php endif; ?>
    <?php if (!empty($tte)): ?>
    <div class="tte" data-testid="cetak-tte">
      <div id="tteQr" class="tte-qr"></div>
      <div>Ditandatangani secara elektronik oleh:<br><b><?= e($signerTitle) ?></b><br><b><?= e($signerName) ?></b><?php if (!empty($r['approved_at'])): ?><br><small>Disetujui <?= e(tgl_id($r['approved_at'], true)) ?></small><?php endif; ?><br><small>Kode verifikasi: <?= e($r['verify_code'] ?? '') ?><br>Pindai QR untuk cek keaslian</small></div>
    </div>
    <?php else: ?>
    <div><?= e($f['sign_label']) ?></div>
    <div class="nama"><?= e(setting('kepala_desa_nama')) ?></div>
    <?php endif; ?>
  </div>
</div>
</div>
<?php if (!empty($tte)): ?>
<script src="<?= asset('vendor/qrcode/qrcode.js') ?>"></script>
<?php $qrLogoPath = setting('logo') ?: setting('logo_path'); $qrLogo = $qrLogoPath ? upload_url($qrLogoPath) : ''; ?>
<script>(function(){var q=qrcode(0,<?= $qrLogo ? "'H'" : "'M'" ?>);q.addData(<?= json_encode($verifyUrl) ?>);q.make();var el=document.getElementById('tteQr');el.innerHTML=q.createImgTag(3,4);<?php if ($qrLogo): ?>el.style.position='relative';var i=new Image();i.onload=function(){var s=document.createElement('span');s.className='qr-logo';s.appendChild(i);el.appendChild(s);};i.src=<?= json_encode($qrLogo) ?>;i.alt='';<?php endif; ?>})();</script>
<style>.tte-qr{position:relative;display:inline-block}.qr-logo{position:absolute;left:50%;top:50%;width:24%;aspect-ratio:1;transform:translate(-50%,-50%);background:#fff;border-radius:50%;display:grid;place-items:center;padding:3%}.qr-logo img{width:100%;height:100%;object-fit:contain;border-radius:50%}</style>
<?php endif; ?>
</body>
</html>
