<style>
.apl{--ink:#1d1d1f;--sub:#6e6e73;--line:#e5e5ea;--bg:#f5f5f7;--blue:#0071e3;--blue-h:#0077ed;--red:#d70015;
  font-family:-apple-system,BlinkMacSystemFont,"SF Pro Display","SF Pro Text","Helvetica Neue",Helvetica,Arial,sans-serif;color:var(--ink);
  background:var(--bg);margin:0;padding:56px 28px 72px;border-radius:28px;-webkit-font-smoothing:antialiased}
.admin-content:has(.apl)>.ap-pagehead{display:none}
.apl-in{max-width:880px;margin:0 auto}
.apl-eyebrow{font-size:17px;font-weight:600;color:var(--blue);margin:0 0 8px}
.apl h1{font-size:clamp(34px,5vw,56px);line-height:1.07;font-weight:700;letter-spacing:-.025em;margin:0 0 14px}
.apl-lead{font-size:clamp(17px,2vw,21px);line-height:1.45;color:var(--sub);max-width:640px;margin:0 0 44px}
.apl-h2{font-size:24px;font-weight:700;letter-spacing:-.015em;margin:48px 0 14px}
.apl-list{display:grid;gap:12px}
.apl-item{display:flex;align-items:center;gap:18px;background:#fff;border-radius:20px;padding:20px 22px;text-decoration:none;color:inherit;
  box-shadow:0 1px 2px rgba(0,0,0,.04),0 8px 24px -12px rgba(0,0,0,.12);transition:transform .25s cubic-bezier(.2,.8,.2,1),box-shadow .25s;opacity:0;animation:aplIn .5s cubic-bezier(.2,.8,.2,1) forwards}
.apl-item:hover{transform:translateY(-2px) scale(1.005);box-shadow:0 2px 4px rgba(0,0,0,.05),0 18px 40px -16px rgba(0,0,0,.2);color:inherit}
.apl-ic{width:48px;height:48px;border-radius:14px;background:linear-gradient(160deg,#e8f1fd,#d6e6fb);color:var(--blue);display:grid;place-items:center;font-size:22px;flex:0 0 auto}
.apl-item h3{font-size:19px;font-weight:600;letter-spacing:-.01em;margin:0 0 3px}
.apl-item p{font-size:15px;color:var(--sub);margin:0}
.apl-go{margin-left:auto;display:flex;align-items:center;gap:6px;color:var(--blue);font-size:17px;font-weight:500;white-space:nowrap}
.apl-empty{background:#fff;border-radius:24px;padding:56px 24px;text-align:center}
.apl-empty i{font-size:56px;color:#34c759}
.apl-empty h3{font-size:24px;font-weight:700;margin:14px 0 6px}.apl-empty p{color:var(--sub);font-size:17px;margin:0}
.apl-group{background:#fff;border-radius:18px;overflow:hidden}
.apl-row{display:flex;align-items:center;gap:14px;padding:14px 20px;font-size:16px}
.apl-row+.apl-row{border-top:1px solid var(--line)}
.apl-row small{display:block;color:var(--sub);font-size:14px}
.apl-badge{margin-left:auto;font-size:13px;font-weight:600;border-radius:999px;padding:4px 10px;white-space:nowrap}
.apl-ok{background:#e3f9e8;color:#1b7f35}.apl-no{background:#ffe5e7;color:var(--red)}
@keyframes aplIn{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
@media(max-width:575px){.apl{padding:36px 16px 56px;border-radius:22px}.apl-item{padding:16px;gap:14px}.apl-go span{display:none}}
@media(prefers-reduced-motion:reduce){.apl-item{animation:none;opacity:1}}
</style>
<div class="apl" data-testid="persetujuan-page">
  <div class="apl-in">
    <p class="apl-eyebrow">Persetujuan Surat</p>
    <?php if ($rows): ?>
      <h1 data-testid="persetujuan-headline"><?= count($rows) ?> surat menunggu<br>tanda tangan Anda.</h1>
      <p class="apl-lead">Pilih surat, baca isinya, lalu setujui. TTE dan QR verifikasi dibubuhkan otomatis dan surat langsung terkirim ke WhatsApp pemohon.</p>
      <div class="apl-list">
        <?php foreach ($rows as $i => $r): ?>
        <a class="apl-item" href="<?= url('admin/persetujuan/periksa/' . $r['id']) ?>" style="animation-delay:<?= min($i, 8) * 60 ?>ms" data-testid="persetujuan-item-<?= (int) $r['id'] ?>">
          <span class="apl-ic"><i class="bi bi-file-earmark-text"></i></span>
          <div>
            <h3><?= e($r['service_name']) ?></h3>
            <p><?= e($r['nama']) ?> · <?= e(tgl_id($r['approval_requested_at'], true)) ?></p>
          </div>
          <span class="apl-go"><span>Periksa</span><i class="bi bi-chevron-right"></i></span>
        </a>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <h1 data-testid="persetujuan-headline">Semua beres.</h1>
      <p class="apl-lead">Tidak ada surat yang menunggu. Anda akan menerima WhatsApp saat ada surat baru.</p>
      <div class="apl-empty" data-testid="persetujuan-empty"><i class="bi bi-check-circle-fill"></i><h3>Tidak ada antrean</h3><p>Terima kasih, semua surat sudah diputuskan.</p></div>
    <?php endif; ?>

    <?php if ($recent): ?>
      <h2 class="apl-h2">Baru saja diputuskan</h2>
      <div class="apl-group" data-testid="persetujuan-history">
        <?php foreach ($recent as $h): ?>
        <div class="apl-row"><div><?= e($h['service_name']) ?><small><?= e($h['nama']) ?> · <?= e($h['approver_name']) ?> · <?= e(tgl_id($h['approved_at'], true)) ?></small></div>
          <?= $h['approval_status'] === 'disetujui' ? '<span class="apl-badge apl-ok">Disetujui</span>' : '<span class="apl-badge apl-no">Dikembalikan</span>' ?></div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
