<?php
$data = ['{nama}' => $r['nama'], '{nik}' => $r['nik'], '{alamat}' => $r['alamat'] ?: '-', '{keperluan}' => $r['keperluan'] ?: '-',
    '{nomor_surat}' => $r['letter_number'] ?: '.../DS/.../' . date('Y'), '{tanggal}' => tgl_id(date('Y-m-d'))];
$ap = $r['approval_status'] ?? '';
?>
<style>
.sb-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:24px;align-items:start}
@media(max-width:1199px){.sb-grid{grid-template-columns:minmax(0,1fr)}}
.sb-tools{display:flex;flex-wrap:wrap;gap:4px;padding:8px;border-bottom:1px solid #e5e7eb;background:#fafafa;border-radius:14px 14px 0 0;position:sticky;top:64px;z-index:3}
.sb-tools button{border:0;background:transparent;border-radius:8px;width:34px;height:34px;color:#334155;transition:background-color .15s}
.sb-tools button:hover{background:#e2e8f0}.sb-tools .sep{width:1px;background:#e5e7eb;margin:4px 4px}
.sb-editor{min-height:520px;padding:28px 32px;outline:none;font-family:'Times New Roman',serif;font-size:12pt;line-height:1.7;color:#000;background:#fff;border-radius:0 0 14px 14px}
.sb-editor p{margin:0 0 .5em}.sb-editor table{border-collapse:collapse}.sb-editor td{padding:1px 6px 1px 0;vertical-align:top}
.sb-editor[contenteditable=false]{background:#f8fafc;color:#475569}
.sb-chips{display:flex;flex-wrap:wrap;gap:6px}
.sb-chips button{border:1px solid #cbd5e1;background:#fff;border-radius:999px;padding:4px 12px;font-size:.8rem;transition:background-color .15s,border-color .15s}
.sb-chips button:hover{background:#ecfdf5;border-color:#0f766e}
.sb-frame{background:#e9ecef;border-radius:14px;padding:12px;overflow:hidden;position:sticky;top:80px}
.sb-frame iframe{border:0;width:860px;transform-origin:top left;background:#fff;display:block}
.sb-steps{display:none}
.sbx{--ink:#1d1d1f;--sub:#6e6e73;--blue:#0071e3;font-family:-apple-system,BlinkMacSystemFont,"SF Pro Display","SF Pro Text","Helvetica Neue",Helvetica,Arial,sans-serif;color:var(--ink);background:#f5f5f7;border-radius:28px;padding:36px 28px 40px;-webkit-font-smoothing:antialiased}
.admin-content:has(.sbx)>.ap-pagehead{display:none}
.sbx-back{color:var(--blue);text-decoration:none;font-size:17px}
.sbx h1{font-size:clamp(32px,4.6vw,48px);font-weight:700;letter-spacing:-.025em;line-height:1.08;margin:18px 0 8px}
.sbx-lead{font-size:19px;color:var(--sub);margin:0 0 26px}.sbx-lead a{color:var(--blue);text-decoration:none}
.sbx-flow{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:26px}
.sbx-flow span{display:inline-flex;align-items:center;gap:8px;background:#fff;border-radius:999px;padding:7px 15px 7px 7px;font-size:15px;font-weight:500}
.sbx-flow b{width:24px;height:24px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;font-size:12px}
.sbx-seg{display:inline-grid;grid-template-columns:1fr 1fr;background:#e3e3e8;border-radius:12px;padding:3px;margin-bottom:22px;min-width:min(440px,100%)}
.sbx-seg button{border:0;background:transparent;border-radius:9px;padding:10px 16px;font-size:15px;font-weight:500;color:var(--ink);transition:background-color .25s,box-shadow .25s}
.sbx-seg button.is-on{background:#fff;box-shadow:0 3px 8px rgba(0,0,0,.12),0 1px 1px rgba(0,0,0,.04)}
.sbx .acard{border:0;border-radius:20px;box-shadow:0 1px 2px rgba(0,0,0,.04),0 10px 30px -16px rgba(0,0,0,.14);overflow:hidden}
.sbx .btn-lg{border-radius:999px;padding:13px 24px;font-weight:500}
.sbx .btn-primary{background:var(--blue);border-color:var(--blue)}
.sbx-drop{display:grid;place-items:center;text-align:center;gap:6px;border:2px dashed #c7c7cc;border-radius:20px;background:#fff;padding:44px 20px;cursor:pointer;transition:border-color .2s,background-color .2s}
.sbx-drop:hover,.sbx-drop.is-over{border-color:var(--blue);background:#f0f6ff}
.sbx-drop i{font-size:40px;color:var(--blue)}.sbx-drop b{font-size:18px}.sbx-drop small{color:var(--sub)}
.sbx-filebox{background:#fff;border-radius:20px;padding:14px;box-shadow:0 1px 2px rgba(0,0,0,.04),0 10px 30px -16px rgba(0,0,0,.14)}
.sbx-filebox iframe{width:100%;height:640px;border:0;border-radius:10px;background:#ececf0}
@media(max-width:575px){.sbx{padding:24px 14px 28px;border-radius:22px}.sbx-seg{display:grid;width:100%}}
</style>
<?php $mode = ($r['letter_mode'] ?? '') === 'file' ? 'file' : (($r['letter_mode'] ?? '') === 'web' ? 'web' : ''); ?>
<div class="ap-page sbx" data-testid="surat-buat-page" data-mode="<?= $mode ?>">
  <a class="sbx-back" href="<?= url('admin/permohonan/detail/' . $r['id']) ?>" data-testid="surat-buat-back"><i class="bi bi-chevron-left"></i> <?= e($r['ticket']) ?></a>
  <h1><?= e($r['service_name']) ?></h1>
  <p class="sbx-lead">untuk <?= e($r['nama']) ?> · format mengikuti <a href="<?= url('admin/permohonan/surat') ?>">Format Surat</a></p>
  <div class="sbx-flow"><span><b>1</b>Buat atau unggah surat</span><span><b>2</b>Periksa</span><span><b>3</b>Kirim ke Kepala Desa</span></div>
  <?php if (!$locked): ?>
  <div class="sbx-seg" role="tablist" data-testid="surat-mode-switch">
    <button type="button" data-pane="web" data-testid="surat-mode-web"><i class="bi bi-pencil-square me-1"></i>Tulis di website</button>
    <button type="button" data-pane="file" data-testid="surat-mode-file"><i class="bi bi-cloud-arrow-up me-1"></i>Unggah file</button>
  </div>
  <?php endif; ?>
  <div hidden>
    <div>
      <p class="ap-eyebrow"><a href="<?= url('admin/permohonan/detail/' . $r['id']) ?>" class="text-decoration-none" data-testid="surat-buat-back"><i class="bi bi-arrow-left"></i> <?= e($r['ticket']) ?></a></p>
      <h1 class="ap-title">Buat Surat</h1>
      <p class="ap-sub"><?= e($r['service_name']) ?> untuk <b><?= e($r['nama']) ?></b>. Kop, huruf, tanda tangan, dan kotak TTE otomatis mengikuti <a href="<?= url('admin/permohonan/surat') ?>">Format &amp; Cap Surat</a>.</p>
    </div>
  </div>
  <div class="sb-steps"></div>

  <?php if ($locked): ?>
    <div class="alert alert-info" data-testid="surat-buat-locked"><i class="bi bi-lock me-1"></i><?= $ap === 'disetujui' ? 'Surat sudah disetujui dan terbit, isinya tidak bisa diubah.' : 'Surat sedang diperiksa Kepala Desa / Sekretaris Desa. Isinya dikunci sampai ada keputusan.' ?></div>
  <?php elseif ($ap === 'ditolak'): ?>
    <div class="alert alert-danger" data-testid="surat-buat-rejected"><b>Dikembalikan oleh <?= e($r['approver_name']) ?>:</b> <?= nl2br(e($r['reject_reason'])) ?></div>
  <?php endif; ?>

  <div id="sbFilePane" hidden data-testid="surat-file-pane">
    <form method="post" action="<?= url('admin/permohonan/unggah_surat/' . $r['id']) ?>" enctype="multipart/form-data" id="sbFileForm" class="sb-grid"><?= csrf_field() ?>
      <input type="hidden" name="send" id="sbFileSend" value="0">
      <div>
        <?php if (!$locked): ?>
        <label class="sbx-drop" id="sbDrop" data-testid="surat-file-drop">
          <i class="bi bi-file-earmark-arrow-up"></i><b id="sbDropName"><?= !empty($r['letter_draft_file']) ? 'File surat sudah diunggah' : 'Pilih atau tarik file surat ke sini' ?></b>
          <small>PDF, JPG, atau PNG · maks 15 MB. TTE &amp; QR ditempel otomatis saat Kepala Desa menyetujui.</small>
          <input type="file" name="draft_file" id="sbDraftFile" accept="application/pdf,image/jpeg,image/png" hidden data-testid="surat-file-input">
        </label>
        <div class="d-flex gap-2 flex-wrap mt-3">
          <button type="submit" class="btn btn-light btn-lg" data-testid="surat-file-save"><i class="bi bi-save me-1"></i>Simpan draf</button>
          <button type="button" class="btn btn-primary btn-lg flex-grow-1" id="sbFileSendBtn" data-testid="surat-file-send"><i class="bi bi-send-check me-1"></i>Simpan &amp; kirim ke Kepala Desa</button>
        </div>
        <?php else: ?><p class="text-muted">File surat terkunci selama diperiksa / setelah terbit.</p><?php endif; ?>
      </div>
      <div class="sbx-filebox" data-testid="surat-file-preview">
        <?php if (!empty($r['letter_draft_file'])): ?><iframe id="sbFilePrev" src="<?= url('admin/persetujuan/draf/' . $r['id']) ?>" title="File surat"></iframe>
        <?php else: ?><iframe id="sbFilePrev" title="File surat" hidden></iframe><p class="text-muted text-center my-5" id="sbFileEmpty">Pratinjau file muncul di sini.</p><?php endif; ?>
      </div>
    </form>
  </div>

  <form method="post" action="<?= url('admin/permohonan/simpan_surat/' . $r['id']) ?>" id="sbForm" class="sb-grid" data-testid="surat-web-pane">
    <?= csrf_field() ?>
    <textarea name="letter_body" id="sbBody" hidden></textarea>
    <input type="hidden" name="send" id="sbSend" value="0">
    <div>
      <section class="acard mb-3">
        <?php if (!$locked): ?>
        <div class="sb-tools" data-testid="surat-buat-toolbar">
          <button type="button" data-cmd="bold" title="Tebal"><i class="bi bi-type-bold"></i></button>
          <button type="button" data-cmd="italic" title="Miring"><i class="bi bi-type-italic"></i></button>
          <button type="button" data-cmd="underline" title="Garis bawah"><i class="bi bi-type-underline"></i></button>
          <span class="sep"></span>
          <button type="button" data-cmd="justifyLeft" title="Rata kiri"><i class="bi bi-text-left"></i></button>
          <button type="button" data-cmd="justifyCenter" title="Rata tengah"><i class="bi bi-text-center"></i></button>
          <button type="button" data-cmd="justifyRight" title="Rata kanan"><i class="bi bi-text-right"></i></button>
          <button type="button" data-cmd="justifyFull" title="Rata kanan-kiri"><i class="bi bi-justify"></i></button>
          <span class="sep"></span>
          <button type="button" data-cmd="insertOrderedList" title="Daftar bernomor"><i class="bi bi-list-ol"></i></button>
          <button type="button" data-cmd="insertUnorderedList" title="Daftar poin"><i class="bi bi-list-ul"></i></button>
          <button type="button" id="sbTable" title="Sisipkan tabel data pemohon" data-testid="surat-buat-insert-table"><i class="bi bi-table"></i></button>
          <span class="sep"></span>
          <button type="button" data-cmd="undo" title="Urungkan"><i class="bi bi-arrow-counterclockwise"></i></button>
          <button type="button" data-cmd="redo" title="Ulangi"><i class="bi bi-arrow-clockwise"></i></button>
        </div>
        <?php endif; ?>
<?php $fmt = LetterFormat::forService((int) ($r['service_id'] ?? 0)); ?>
        <div class="sb-editor" id="sbEditor" style="font-family:<?= e(LetterFormat::FONTS[$fmt['font']][0]) ?>;font-size:<?= (int) $fmt['size'] ?>pt" contenteditable="<?= $locked ? 'false' : 'true' ?>" spellcheck="false" data-testid="surat-buat-editor"><?= $body ?></div>
      </section>
      <?php if (!$locked): ?>
      <section class="acard mb-3"><div class="acard-body">
        <div class="small fw-semibold mb-2">Sisipkan data pemohon otomatis</div>
        <div class="sb-chips" data-testid="surat-buat-chips">
          <?php foreach (PermohonanController::PLACEHOLDERS as $code => $label): ?><button type="button" data-ph="<?= e($code) ?>" data-testid="chip-<?= trim($code, '{}') ?>"><?= e($label) ?></button><?php endforeach; ?>
        </div>
        <p class="small text-muted mt-2 mb-0">Tip: isi surat dari Word bisa langsung ditempel (Ctrl+V) — huruf, tebal, rata, dan tabel ikut terbawa. Kode seperti {nama} terisi otomatis di surat; nomor surat & tanggal diisi saat disetujui.</p>
      </div></section>
      <div class="d-flex gap-2 flex-wrap">
        <button type="submit" class="btn btn-light btn-lg" data-testid="surat-buat-save"><i class="bi bi-save me-1"></i>Simpan draf</button>
        <button type="button" class="btn btn-primary btn-lg flex-grow-1" id="sbSendBtn" data-testid="surat-buat-send"><i class="bi bi-send-check me-1"></i>Simpan &amp; kirim ke Kepala Desa</button>
      </div>
      <?php endif; ?>
    </div>
    <div>
      <div class="small text-muted mb-2"><i class="bi bi-eye me-1"></i>Pratinjau sesuai format surat</div>
      <div class="sb-frame" id="sbFrameWrap" data-testid="surat-buat-preview"><iframe id="sbFrame" src="<?= url('admin/permohonan/cetak/' . $r['id'] . '?embed=1') ?>" title="Pratinjau surat" scrolling="no"></iframe></div>
    </div>
  </form>
</div>
<script>
(function () {
  var page = document.querySelector('[data-testid="surat-buat-page"]'), web = document.getElementById('sbForm'), file = document.getElementById('sbFilePane');
  var KEY = 'suratMode', btns = document.querySelectorAll('[data-pane]');
  function show(m) {
    web.hidden = m === 'file'; file.hidden = m !== 'file';
    btns.forEach(function (b) { b.classList.toggle('is-on', b.dataset.pane === m); });
    if (m === 'web') window.dispatchEvent(new Event('resize'));
  }
  var saved = null; try { saved = localStorage.getItem(KEY); } catch (e) {}
  show(page.dataset.mode || saved || 'web');
  btns.forEach(function (b) { b.addEventListener('click', function () { show(b.dataset.pane); try { localStorage.setItem(KEY, b.dataset.pane); } catch (e) {} }); });
  var inp = document.getElementById('sbDraftFile'), drop = document.getElementById('sbDrop'), prev = document.getElementById('sbFilePrev');
  if (!inp) return;
  function pick() {
    var f = inp.files[0]; if (!f) return;
    document.getElementById('sbDropName').textContent = f.name;
    prev.src = URL.createObjectURL(f); prev.hidden = false;
    var empty = document.getElementById('sbFileEmpty'); if (empty) empty.remove();
  }
  inp.addEventListener('change', pick);
  ['dragenter', 'dragover'].forEach(function (t) { drop.addEventListener(t, function (e) { e.preventDefault(); drop.classList.add('is-over'); }); });
  ['dragleave', 'drop'].forEach(function (t) { drop.addEventListener(t, function (e) { e.preventDefault(); drop.classList.remove('is-over'); }); });
  drop.addEventListener('drop', function (e) { if (e.dataTransfer.files[0]) { var dt = new DataTransfer(); dt.items.add(e.dataTransfer.files[0]); inp.files = dt.files; pick(); } });
  document.getElementById('sbFileSendBtn').addEventListener('click', function () {
    if (!inp.files.length && !<?= !empty($r['letter_draft_file']) ? 'true' : 'false' ?>) { alert('Pilih file surat terlebih dahulu.'); return; }
    if (!confirm('Kirim file surat ini ke Kepala Desa / Sekretaris Desa untuk disetujui?')) return;
    document.getElementById('sbFileSend').value = '1';
    document.getElementById('sbFileForm').submit();
  });
})();
</script>
<script>
(function () {
  var DATA = <?= json_encode($data, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;
  var TAGS = ['p', 'div', 'span', 'b', 'strong', 'i', 'em', 'u', 'br', 'sup', 'sub', 'font', 'table', 'thead', 'tbody', 'tr', 'td', 'th', 'ul', 'ol', 'li'];
  var PROPS = ['font-family', 'font-size', 'font-weight', 'font-style', 'text-decoration', 'text-align', 'letter-spacing', 'line-height', 'margin-top', 'margin-bottom', 'text-transform', 'word-spacing', 'width', 'padding-left', 'padding-right', 'vertical-align', 'text-indent', 'margin-left', 'border-collapse'];
  var esc = function (s) { return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); };
  function walk(node) {
    var out = '';
    node.childNodes.forEach(function (n) {
      if (n.nodeType === 3) { out += esc(n.nodeValue); return; }
      if (n.nodeType !== 1) return;
      var tag = n.tagName.toLowerCase();
      if (['style', 'script', 'xml', 'head', 'title', 'meta', 'link', 'img', 'iframe', 'svg', 'object'].indexOf(tag) > -1) return;
      if (TAGS.indexOf(tag) < 0) { out += walk(n); return; }
      if (tag === 'br') { out += '<br>'; return; }
      var st = [];
      (n.getAttribute('style') || '').split(';').forEach(function (d) {
        var i = d.indexOf(':'); if (i < 0) return;
        var p = d.slice(0, i).trim().toLowerCase(), v = d.slice(i + 1).trim();
        if (PROPS.indexOf(p) > -1 && v && /^[#\w\s,.'"%-]+$/.test(v) && !/expression|url|javascript/i.test(v)) st.push(p + ':' + v);
      });
      var al = n.getAttribute('align'); if (al && /^(left|right|center|justify)$/i.test(al)) st.push('text-align:' + al.toLowerCase());
      var span = '';
      if (tag === 'td' || tag === 'th') ['colspan', 'rowspan'].forEach(function (a) { var x = parseInt(n.getAttribute(a), 10); if (x > 1 && x < 100) span += ' ' + a + '="' + x + '"'; });
      if (tag === 'font') tag = 'span';
      out += '<' + tag + span + (st.length ? ' style="' + esc(st.join(';')) + '"' : '') + '>' + walk(n) + '</' + tag + '>';
    });
    return out;
  }
  var clean = function (html) { return walk(new DOMParser().parseFromString(html, 'text/html').body).trim(); };
  var fill = function (html) { Object.keys(DATA).forEach(function (k) { html = html.split(k).join(esc(DATA[k])); }); return html; };
  var ed = document.getElementById('sbEditor'), frame = document.getElementById('sbFrame'), wrap = document.getElementById('sbFrameWrap');
  function fit() {
    var doc = frame.contentDocument; if (!doc || !doc.body) return;
    var k = (wrap.clientWidth - 24) / 860;
    frame.style.transform = 'scale(' + k + ')';
    var h = doc.documentElement.scrollHeight;
    frame.style.height = h + 'px';
    wrap.style.height = (h * k + 24) + 'px';
  }
  function sync() {
    var doc = frame.contentDocument, target = doc && doc.getElementById('letterBody');
    if (target) { target.className = 'isi isi-html'; target.innerHTML = fill(clean(ed.innerHTML)); }
    fit();
  }
  frame.addEventListener('load', function () {
    var d = frame.contentDocument, bar = d.querySelector('.no-print');
    if (bar) bar.remove();
    d.body.style.background = '#fff';
    var sh = d.querySelector('.sheet'); if (sh) { sh.style.margin = '0'; sh.style.boxShadow = 'none'; }
    sync();
  });
  window.addEventListener('resize', fit);
  if (ed.isContentEditable) {
    ed.addEventListener('input', sync);
    ed.addEventListener('paste', function (ev) {
      var cd = ev.clipboardData; if (!cd) return;
      ev.preventDefault();
      var html = cd.getData('text/html');
      document.execCommand('insertHTML', false, html ? clean(html) : esc(cd.getData('text/plain')).replace(/\n/g, '<br>'));
      sync();
    });
    document.querySelectorAll('[data-cmd]').forEach(function (b) {
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () { ed.focus(); document.execCommand(b.dataset.cmd, false, null); sync(); });
    });
    document.querySelectorAll('[data-ph]').forEach(function (b) {
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () { ed.focus(); document.execCommand('insertText', false, b.dataset.ph); sync(); });
    });
    document.getElementById('sbTable').addEventListener('mousedown', function (e) { e.preventDefault(); });
    document.getElementById('sbTable').addEventListener('click', function () {
      ed.focus();
      var rows = [['Nama', '{nama}'], ['NIK', '{nik}'], ['Alamat', '{alamat}'], ['Keperluan', '{keperluan}']];
      document.execCommand('insertHTML', false, '<table style="margin-left:30px"><tbody>' + rows.map(function (r) { return '<tr><td style="width:140px">' + r[0] + '</td><td>: ' + r[1] + '</td></tr>'; }).join('') + '</tbody></table><p><br></p>');
      sync();
    });
    var form = document.getElementById('sbForm');
    form.addEventListener('submit', function () { document.getElementById('sbBody').value = clean(ed.innerHTML); });
    document.getElementById('sbSendBtn').addEventListener('click', function () {
      if (!confirm('Kirim surat ini ke Kepala Desa / Sekretaris Desa untuk disetujui? Selama diperiksa, isi surat dikunci.')) return;
      document.getElementById('sbSend').value = '1';
      document.getElementById('sbBody').value = clean(ed.innerHTML);
      form.submit();
    });
  }
})();
</script>
