<?php $id = (int) $r['id']; $fileMode = ($r['letter_mode'] ?? '') === 'file' && !empty($r['letter_draft_file']); ?>
<style>
.apl,.apl-bar,.apl-sheet{--ink:#1d1d1f;--sub:#6e6e73;--line:#e5e5ea;--bg:#f5f5f7;--blue:#0071e3;--blue-h:#0077ed;--red:#d70015;
  font-family:-apple-system,BlinkMacSystemFont,"SF Pro Display","SF Pro Text","Helvetica Neue",Helvetica,Arial,sans-serif;color:var(--ink);-webkit-font-smoothing:antialiased}
.apl{background:var(--bg);padding:28px 28px 140px;border-radius:28px}
.admin-content:has(.apl)>.ap-pagehead{display:none}
.apl-in{max-width:980px;margin:0 auto}
.apl-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:36px;font-size:17px}
.apl-top a{color:var(--blue);text-decoration:none}.apl-top span{color:var(--sub);font-size:15px}
.apl-eyebrow{font-size:17px;font-weight:600;color:var(--blue);margin:0 0 8px}
.apl h1{font-size:clamp(32px,5vw,52px);line-height:1.08;font-weight:700;letter-spacing:-.025em;margin:0 0 10px}
.apl-lead{font-size:clamp(17px,2vw,21px);color:var(--sub);margin:0 0 28px}
.apl-steps{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:34px}
.apl-steps span{display:inline-flex;align-items:center;gap:8px;background:#fff;border-radius:999px;padding:8px 16px 8px 8px;font-size:15px;font-weight:500}
.apl-steps b{width:26px;height:26px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-size:13px}
.apl-grid{display:grid;grid-template-columns:minmax(0,1.35fr) minmax(0,1fr);gap:22px;align-items:start}
@media(max-width:991px){.apl-grid{grid-template-columns:minmax(0,1fr)}}
.apl-card{background:#fff;border-radius:22px;box-shadow:0 1px 2px rgba(0,0,0,.04),0 10px 30px -16px rgba(0,0,0,.14);overflow:hidden}
.apl-card-h{display:flex;justify-content:space-between;align-items:center;padding:16px 20px;font-size:17px;font-weight:600}
.apl-card-h a{font-size:15px;font-weight:500;color:var(--blue);text-decoration:none}
.apl-paper{background:#ececf0;padding:14px;overflow:hidden}
.apl-paper iframe{border:0;width:860px;transform-origin:top left;background:#fff;display:block;border-radius:4px;box-shadow:0 6px 20px -8px rgba(0,0,0,.25)}
.apl-note{display:flex;gap:10px;align-items:flex-start;padding:14px 20px;font-size:14px;color:var(--sub);border-top:1px solid var(--line)}
.apl-note i{color:var(--blue);font-size:16px;margin-top:1px}
.apl-row{display:flex;gap:14px;padding:14px 20px;font-size:16px;align-items:baseline}
.apl-row+.apl-row{border-top:1px solid var(--line)}
.apl-row dt{width:110px;flex:0 0 auto;color:var(--sub);font-weight:400}.apl-row dd{margin:0;word-break:break-word}
.apl-row a{color:var(--blue);text-decoration:none}
.apl-bar{position:fixed;left:0;right:0;bottom:0;z-index:1040;padding:14px 20px calc(14px + env(safe-area-inset-bottom));
  background:rgba(251,251,253,.8);backdrop-filter:saturate(180%) blur(20px);-webkit-backdrop-filter:saturate(180%) blur(20px);border-top:1px solid rgba(0,0,0,.08)}
.apl-bar-in{max-width:980px;margin:0 auto;display:flex;gap:12px;align-items:center}
.apl-bar-in p{margin:0 auto 0 0;font-size:14px;color:var(--sub)}
.apl-btn{border:0;border-radius:999px;padding:14px 26px;font-size:17px;font-weight:500;transition:background-color .2s,transform .15s;font-family:inherit;cursor:pointer}
.apl-btn:active{transform:scale(.97)}
.apl-btn-p{background:var(--blue);color:#fff}.apl-btn-p:hover{background:var(--blue-h)}
.apl-btn-s{background:#e8e8ed;color:var(--ink)}.apl-btn-s:hover{background:#dcdce1}
.apl-btn-d{background:var(--red);color:#fff}
@media(max-width:575px){.apl{padding:20px 14px 150px;border-radius:22px}.apl-bar-in p{display:none}.apl-bar-in .apl-btn{flex:1;padding:15px 12px}.apl-row dt{width:92px}}
.apl-sheet{position:fixed;inset:0;z-index:1060;display:grid;place-items:end center;background:rgba(0,0,0,.32);opacity:0;pointer-events:none;transition:opacity .25s}
.apl-sheet.is-open{opacity:1;pointer-events:auto}
.apl-sheet-c{width:min(560px,100%);background:#fff;border-radius:26px 26px 0 0;padding:26px 24px calc(24px + env(safe-area-inset-bottom));transform:translateY(40px);transition:transform .35s cubic-bezier(.2,.8,.2,1)}
@media(min-width:576px){.apl-sheet{place-items:center}.apl-sheet-c{border-radius:26px}}
.apl-sheet.is-open .apl-sheet-c{transform:none}
.apl-sheet h3{font-size:24px;font-weight:700;letter-spacing:-.015em;margin:0 0 8px}
.apl-sheet p{color:var(--sub);font-size:16px;margin:0 0 18px}
.apl-sign{display:flex;gap:14px;align-items:center;background:var(--bg);border-radius:16px;padding:14px 16px;margin-bottom:20px}
.apl-sign i{font-size:28px;color:var(--blue)}.apl-sign b{display:block;font-size:17px}.apl-sign small{color:var(--sub);font-size:14px}
.apl-sheet textarea{width:100%;border:1px solid #d2d2d7;border-radius:14px;padding:12px 14px;font-size:16px;font-family:inherit;resize:vertical;min-height:110px;outline:none;transition:border-color .2s}
.apl-sheet textarea:focus{border-color:var(--blue);box-shadow:0 0 0 4px rgba(0,113,227,.15)}
.apl-chips{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 12px}
.apl-chips button{border:0;background:var(--bg);border-radius:999px;padding:8px 14px;font-size:14px;font-family:inherit;transition:background-color .2s}
.apl-chips button:hover{background:#e8e8ed}
.apl-sheet-a{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-top:18px}
</style>
<div class="apl" data-testid="persetujuan-periksa-page">
  <div class="apl-in">
    <div class="apl-top">
      <a href="<?= url('admin/persetujuan') ?>" data-testid="periksa-back"><i class="bi bi-chevron-left"></i> Semua surat</a>
      <span><?= $waiting ?> menunggu</span>
    </div>
    <p class="apl-eyebrow"><?= e($r['ticket']) ?></p>
    <h1 data-testid="periksa-title"><?= e($r['service_name']) ?></h1>
    <p class="apl-lead">untuk <?= e($r['nama']) ?></p>

    <?php if ($r['approval_status'] !== 'menunggu'): ?>
      <div class="apl-card" style="padding:28px;margin-bottom:22px" data-testid="periksa-decided">
        <b style="font-size:19px"><?= $r['approval_status'] === 'disetujui' ? 'Surat ini sudah disetujui.' : 'Surat ini sudah diputuskan.' ?></b>
        <div style="color:var(--sub);margin-top:4px"><?= e($r['approver_name']) ?> · <?= e(tgl_id($r['approved_at'], true)) ?></div>
      </div>
    <?php else: ?>
      <div class="apl-steps" data-testid="periksa-steps"><span><b>1</b>Baca surat</span><span><b>2</b>Cek data pemohon</span><span><b>3</b>Setujui atau kembalikan</span></div>
    <?php endif; ?>

    <div class="apl-grid">
      <section class="apl-card">
        <div class="apl-card-h">Isi surat <a href="<?= url($fileMode ? 'admin/persetujuan/draf/' . $id : 'admin/persetujuan/pratinjau/' . $id) ?>" target="_blank" data-testid="periksa-fullscreen">Layar penuh <i class="bi bi-arrow-up-right"></i></a></div>
        <?php if ($fileMode): ?>
        <div class="apl-paper"><iframe src="<?= url('admin/persetujuan/draf/' . $id) ?>" title="File surat" style="width:100%;height:640px;transform:none" data-testid="periksa-letter-file"></iframe></div>
        <?php else: ?>
        <div class="apl-paper" id="aplPaper"><iframe id="aplFrame" src="<?= url('admin/persetujuan/pratinjau/' . $id) ?>" title="Isi surat" scrolling="no" data-testid="periksa-letter"></iframe></div>
        <?php endif; ?>
        <div class="apl-note"><i class="bi bi-info-circle"></i>Tanda tangan elektronik, nomor surat, dan QR verifikasi dibubuhkan otomatis setelah Anda menyetujui.</div>
      </section>
      <section class="apl-card">
        <div class="apl-card-h">Data pemohon</div>
        <dl class="m-0" data-testid="periksa-data">
          <div class="apl-row"><dt>Nama</dt><dd><?= e($r['nama']) ?></dd></div>
          <div class="apl-row"><dt>NIK</dt><dd><?= e($r['nik']) ?></dd></div>
          <?php if (!empty($r['alamat'])): ?><div class="apl-row"><dt>Alamat</dt><dd><?= e($r['alamat']) ?></dd></div><?php endif; ?>
          <div class="apl-row"><dt>Keperluan</dt><dd><?= nl2br(e($r['keperluan'] ?: '-')) ?></dd></div>
          <div class="apl-row"><dt>Diajukan</dt><dd><?= e(tgl_id($r['approval_requested_at'], true)) ?></dd></div>
          <div class="apl-row"><dt>Berkas</dt><dd><?php if ($r['attachment']): ?><a href="<?= e(upload_url($r['attachment'])) ?>" target="_blank" data-testid="periksa-attachment"><i class="bi bi-paperclip"></i> Lihat berkas</a><?php else: ?>—<?php endif; ?></dd></div>
        </dl>
      </section>
    </div>
  </div>
</div>

<?php if ($r['approval_status'] === 'menunggu'): ?>
<div class="apl-bar" data-testid="periksa-actions">
  <div class="apl-bar-in">
    <p>Sudah sesuai? Setujui untuk menerbitkan surat.</p>
    <button type="button" class="apl-btn apl-btn-s" data-open="aplReject" data-testid="periksa-reject-btn">Kembalikan</button>
    <button type="button" class="apl-btn apl-btn-p" data-open="aplApprove" data-testid="periksa-approve-btn">Setujui</button>
  </div>
</div>

<div class="apl-sheet" id="aplApprove" role="dialog" aria-modal="true" aria-labelledby="aplApproveT" data-testid="approve-sheet">
  <form class="apl-sheet-c" method="post" action="<?= url('admin/persetujuan/setujui/' . $id) ?>" enctype="multipart/form-data" id="aplApproveForm"><?= csrf_field() ?>
    <?php if ($fileMode): ?><input type="file" name="stamped" id="aplStamped" hidden><?php endif; ?>
    <h3 id="aplApproveT">Setujui &amp; tandatangani?</h3>
    <p>Surat akan terbit dan langsung dikirim ke WhatsApp <?= e($r['nama']) ?>.</p>
    <div class="apl-sign"><i class="bi bi-pen"></i><div><b><?= e($signer['name']) ?></b><small><?= e($signer['title']) ?></small></div></div>
    <div class="apl-sheet-a">
      <button type="button" class="apl-btn apl-btn-s" data-close data-testid="approve-cancel">Batal</button>
      <button class="apl-btn apl-btn-p" data-testid="approve-confirm" id="aplApproveBtn">Setujui</button>
    </div>
  </form>
</div>

<div class="apl-sheet" id="aplReject" role="dialog" aria-modal="true" aria-labelledby="aplRejectT" data-testid="reject-sheet">
  <form class="apl-sheet-c" method="post" action="<?= url('admin/persetujuan/tolak/' . $id) ?>"><?= csrf_field() ?>
    <h3 id="aplRejectT">Kembalikan ke admin</h3>
    <p>Tulis apa yang perlu diperbaiki. Admin akan menerima pesan ini.</p>
    <div class="apl-chips">
      <?php foreach (['Data tidak sesuai KTP/KK', 'Berkas kurang jelas', 'Isi surat perlu diperbaiki', 'Salah jenis surat'] as $chip): ?><button type="button" data-chip="<?= e($chip) ?>"><?= e($chip) ?></button><?php endforeach; ?>
    </div>
    <textarea name="reason" id="aplReason" required placeholder="Contoh: nama ayah belum sesuai KK" data-testid="reject-reason"></textarea>
    <div class="apl-sheet-a">
      <button type="button" class="apl-btn apl-btn-s" data-close data-testid="reject-cancel">Batal</button>
      <button class="apl-btn apl-btn-d" data-testid="reject-confirm">Kembalikan</button>
    </div>
  </form>
</div>
<?php endif; ?>
<?php if ($fileMode && $r['approval_status'] === 'menunggu'): ?>
<script src="<?= asset('vendor/qrcode/qrcode.js') ?>"></script>
<script src="<?= asset('vendor/pdflib/pdf-lib.min.js') ?>"></script>
<script src="<?= asset('js/tte-stamp.js') ?>"></script>
<?php endif; ?>
<script>
(function () {
  var form = document.getElementById('aplApproveForm'), btn = document.getElementById('aplApproveBtn');
  if (!form) return;
  var FILE = <?= json_encode($fileMode ? url('admin/persetujuan/draf/' . $id) : '') ?>;
  var CFG = <?= json_encode(['verifyUrl' => LetterDelivery::verifyUrl(LetterDelivery::verifyCode($r)), 'code' => LetterDelivery::verifyCode($r), 'title' => $signer['title'], 'name' => $signer['name']], JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>;
  <?php $qrLogoPath = setting('logo') ?: setting('logo_path'); if ($qrLogoPath): ?>CFG.logoImg = new Image(); CFG.logoImg.src = <?= json_encode(upload_url($qrLogoPath)) ?>;<?php endif; ?>
  form.addEventListener('submit', function (e) {
    if (btn.disabled) { e.preventDefault(); return; }
    btn.disabled = true; btn.textContent = 'Memproses…';
    if (!FILE) return;
    e.preventDefault();
    fetch(FILE, { credentials: 'same-origin' }).then(function (res) {
      if (!res.ok) throw new Error('draf');
      var type = res.headers.get('Content-Type') || 'application/pdf';
      return res.blob().then(function (b) { return new File([b], 'surat.' + (type.indexOf('png') > -1 ? 'png' : type.indexOf('jpeg') > -1 ? 'jpg' : 'pdf'), { type: type.split(';')[0] }); });
    }).then(function (f) { return TTEStamp.stamp(f, CFG, { page: 'last', pos: 'right' }); }).then(function (out) {
      var dt = new DataTransfer(); dt.items.add(out); document.getElementById('aplStamped').files = dt.files;
      HTMLFormElement.prototype.submit.call(form);
    }).catch(function (err) {
      console.error(err); btn.disabled = false; btn.textContent = 'Setujui';
      alert('TTE gagal dibubuhkan ke file surat. Muat ulang halaman lalu coba lagi.');
    });
  });
})();
</script>
<script>
(function () {
  var frame = document.getElementById('aplFrame'), paper = document.getElementById('aplPaper');
  if (frame) {
  function fit() {
    var d = frame.contentDocument; if (!d || !d.body) return;
    var k = (paper.clientWidth - 28) / 860, h = d.documentElement.scrollHeight;
    frame.style.transform = 'scale(' + k + ')'; frame.style.height = h + 'px'; paper.style.height = (h * k + 28) + 'px';
  }
  frame.addEventListener('load', function () {
    var d = frame.contentDocument, bar = d.querySelector('.no-print'); if (bar) bar.remove();
    d.body.style.background = '#fff';
    var sh = d.querySelector('.sheet'); if (sh) { sh.style.margin = '0'; sh.style.boxShadow = 'none'; }
    fit();
  });
  window.addEventListener('resize', fit);
  }
  var open = function (s) { s.classList.add('is-open'); var t = s.querySelector('textarea'); if (t) setTimeout(function () { t.focus(); }, 250); };
  var close = function (s) { s.classList.remove('is-open'); };
  document.querySelectorAll('[data-open]').forEach(function (b) { b.addEventListener('click', function () { open(document.getElementById(b.dataset.open)); }); });
  document.querySelectorAll('.apl-sheet').forEach(function (s) {
    s.addEventListener('click', function (e) { if (e.target === s || e.target.hasAttribute('data-close')) close(s); });
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') document.querySelectorAll('.apl-sheet.is-open').forEach(close); });
  document.querySelectorAll('[data-chip]').forEach(function (c) {
    c.addEventListener('click', function () { var t = document.getElementById('aplReason'); t.value = (t.value ? t.value.trim() + '. ' : '') + c.dataset.chip; t.focus(); });
  });
})();
</script>
