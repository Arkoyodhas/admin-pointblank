<?php
$f = LetterFormat::get();
[$logoL, $logoR] = LetterFormat::logos();
$v = static fn(string $k, string $d): int => (int) setting($k, $d);
$range = static function (string $name, string $label, int $min, int $max, int $val, string $lo, string $hi, string $unit = ''): string {
    return '<label class="form-label mb-1 d-flex justify-content-between" for="' . $name . '"><span>' . $label . '</span><span class="text-muted small" data-out="' . $name . '">' . $val . $unit . '</span></label>'
        . '<input type="range" class="form-range" id="' . $name . '" name="' . $name . '" min="' . $min . '" max="' . $max . '" value="' . $val . '" data-unit="' . $unit . '" data-testid="' . str_replace('_', '-', $name) . '-slider">'
        . '<div class="ss-range mb-3"><span>' . $lo . '</span><span>' . $hi . '</span></div>';
};
$select = static function (string $name, array $opts, string $cur): string {
    $h = '<select class="form-select" name="' . $name . '" id="' . $name . '" data-testid="' . str_replace('_', '-', $name) . '-select">';
    foreach ($opts as $k => $o) $h .= '<option value="' . e($k) . '"' . ($k === $cur ? ' selected' : '') . '>' . e(is_array($o) ? $o[1] : $o) . '</option>';
    return $h . '</select>';
};
$fontsJs = array_map(static fn($x) => $x[0], LetterFormat::FONTS);
$papersJs = array_map(static fn($x) => $x[0], LetterFormat::PAPERS);
?>
<style>
.ss-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);gap:24px;align-items:start}
@media(max-width:991px){.ss-grid{grid-template-columns:minmax(0,1fr)}.ss-side{position:static}}
.ss-side{position:sticky;top:80px}
.ss-viewport{background:#e9ecef;border-radius:14px;padding:14px;overflow:hidden}
.ss-scale{transform-origin:top left}
.ss-sheet{background:#fff;color:#000;box-sizing:border-box;box-shadow:0 8px 30px -12px rgba(0,0,0,.35)}
.ss-sheet .kop{display:flex;align-items:center;gap:16px;margin-bottom:24px;text-align:center}
.ss-sheet .kop .teks{flex:1}.ss-sheet .kop h4,.ss-sheet .kop h3{margin:0;text-transform:uppercase;font-weight:700;line-height:1.25}
.ss-sheet .kop h4{font-size:1.05em}.ss-sheet .kop h3{font-size:1.25em}.ss-sheet .kop small{display:block}
.ss-sheet .kop-html p,.ss-sheet .kop-html div,.ss-paste p,.ss-paste div{margin:0;line-height:1.2}
.ss-paste{min-height:110px;border:1.5px dashed #94a3b8;border-radius:10px;padding:12px;background:#fff;color:#000;text-align:center;outline:none;transition:border-color .2s;overflow:auto;max-height:260px}
.ss-paste:focus{border-color:#0f766e}
.ss-paste:empty:before{content:attr(data-placeholder);color:#94a3b8;font-family:sans-serif;font-size:.9rem}
.ss-sheet .kop.line-double{border-bottom:4px double #000;padding-bottom:10px}
.ss-sheet .kop.line-thickthin{border-bottom:3px solid #000;box-shadow:0 3px 0 -2px #fff,0 4px 0 -2px #000;padding-bottom:10px}
.ss-sheet .kop.line-single{border-bottom:1.5px solid #000;padding-bottom:10px}
.ss-sheet .kop.line-none{border-bottom:0;padding-bottom:10px}
.ss-sheet .isi{line-height:1.7;text-align:justify}
.ss-sheet .isi p{margin:0 0 .6em}
.ss-sheet .sign-row{margin-top:40px;display:flex;gap:30px;justify-content:space-between;align-items:flex-start}
.ss-sheet .sign-main,.ss-sheet .sign-know{text-align:center;min-width:240px}
.ss-sheet .sign-know{white-space:pre-line}
.ss-sheet .sign-main.al-right{margin-left:auto}.ss-sheet .sign-main.al-center{margin-left:auto;margin-right:auto}.ss-sheet .sign-main.al-left{margin-right:auto}
.ss-sheet .nama{margin-top:70px;font-weight:bold;text-decoration:underline}
.ss-sheet .tte{display:flex;gap:14px;align-items:center;border:1px solid #1f3a93;border-radius:10px;padding:10px 14px 10px 10px;font-family:Arial,sans-serif;font-size:9.5pt;line-height:1.35;text-align:left;box-sizing:border-box}
.ss-qr{width:96px;height:96px;background:repeating-linear-gradient(45deg,#111 0 4px,#fff 4px 8px);flex:0 0 auto;border-radius:3px}
.ss-range{display:flex;justify-content:space-between;font-size:.75rem;color:#6b7280;margin-top:-4px}
.ss-colors{display:flex;gap:8px;flex-wrap:wrap}
.ss-colors label{cursor:pointer;position:relative}.ss-colors input{position:absolute;opacity:0}
.ss-colors span{display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border:1px solid #d1d5db;border-radius:999px;font-size:.85rem;transition:background-color .2s,border-color .2s}
.ss-colors input:checked+span{border-color:#0f766e;background:#ecfdf5}
.ss-colors i{width:12px;height:12px;border-radius:50%;display:inline-block}
.ss-mode{display:flex;gap:6px;margin-bottom:10px}
.ss-mode button{border:1px solid #d1d5db;background:#fff;border-radius:999px;padding:4px 12px;font-size:.8rem;transition:background-color .2s}
.ss-mode button.is-on{background:#0f766e;color:#fff;border-color:#0f766e}
.ss-paste-body{text-align:left;min-height:220px;max-height:520px;font-family:'Times New Roman',serif}
.ss-paste-body table,.ss-sheet .isi table{border-collapse:collapse}
.ss-paste-body p,.ss-paste-body div{margin:0 0 .4em}
.ss-head-wrap{display:flex;justify-content:space-between;gap:16px;flex-wrap:wrap}
</style>
<div class="ap-page" data-testid="surat-settings-page">
  <header class="ap-head">
    <div>
      <p class="ap-eyebrow">Layanan Warga</p>
      <h1 class="ap-title"><?= !empty($svc) ? 'Format Surat: ' . e($svc['name']) : 'Format &amp; Logo Surat' ?></h1>
      <p class="ap-sub"><?= !empty($svc) ? 'Format khusus untuk jenis surat ini saja, dari kop sampai tanda tangan. Isi surat bisa ditempel langsung dari file Word agar tampilannya sama.' : 'Atur tampilan surat layanan: kop, huruf, kertas, logo, tanda tangan, dan kotak TTE. Berlaku untuk semua jenis surat yang tidak memakai format khusus. Logo website tidak ikut berubah.' ?></p>
    </div>
    <div class="d-flex flex-wrap gap-2 align-items-center" data-testid="ss-service-switch">
      <label class="small text-muted mb-0" for="ssSvcPick">Atur format untuk</label>
      <select class="form-select form-select-sm" id="ssSvcPick" style="min-width:230px" onchange="location.href=this.value" data-testid="ss-service-select">
        <option value="<?= url('admin/permohonan/surat') ?>">Semua surat (format umum)</option>
        <?php foreach ($services ?? [] as $sv): ?>
          <option value="<?= url('admin/permohonan/surat?layanan=' . (int) $sv['id']) ?>" <?= !empty($svc) && (int) $svc['id'] === (int) $sv['id'] ? 'selected' : '' ?>><?= e($sv['name']) ?><?= ($sv['fmt_mode'] ?? '') === 'khusus' ? ' • khusus' : '' ?></option>
        <?php endforeach; ?>
      </select>
      <?php if (!empty($svc) && $svc['fmt_mode'] === 'khusus'): ?>
        <form method="post" action="<?= url('admin/permohonan/surat_reset') ?>" class="m-0" onsubmit="return confirm('Kembalikan jenis surat ini ke format umum? Format khusus akan dihapus.')"><?= csrf_field() ?><input type="hidden" name="layanan_id" value="<?= (int) $svc['id'] ?>"><button class="btn btn-sm btn-light text-danger" data-testid="ss-service-reset"><i class="bi bi-arrow-counterclockwise me-1"></i>Pakai format umum</button></form>
      <?php endif; ?>
    </div>
  </header>
  <?php if (!empty($svc) && $svc['fmt_mode'] !== 'khusus'): ?>
    <div class="alert alert-info small" data-testid="ss-service-copy-note"><i class="bi bi-info-circle me-1"></i>Jenis surat ini masih memakai format umum. Isian di bawah sudah disalin dari format umum, ubah seperlunya lalu simpan.</div>
  <?php endif; ?>
  <form method="post" action="<?= url('admin/permohonan/surat_simpan') ?>" enctype="multipart/form-data" class="ss-grid" id="ssForm" data-testid="surat-settings-form">
    <?= csrf_field() ?>
    <?php if (!empty($svc)): ?><input type="hidden" name="layanan_id" value="<?= (int) $svc['id'] ?>"><?php endif; ?>
    <div>
      <?php if (!empty($svc)): ?>
      <section class="acard mb-4" data-testid="ss-body-section"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-file-earmark-word me-1"></i>Isi surat (tempel dari Word)</h6></div><div class="acard-body">
        <p class="small text-muted mb-2">Buka file Word surat ini, blok isi surat dari judul sampai kalimat penutup (tanpa kop dan tanda tangan), salin (Ctrl+C), lalu tempel (Ctrl+V) di kotak ini. Huruf, ukuran, tebal, rata, tabel, dan spasi ikut terbawa. Ganti data warga dengan kode isian di bawah supaya terisi otomatis.</p>
        <div class="d-flex flex-wrap gap-1 mb-2" data-testid="ss-body-placeholders">
          <?php foreach (PermohonanController::PLACEHOLDERS as $code => $lbl): ?><button type="button" class="btn btn-sm btn-outline-secondary rounded-pill py-0 ss-ph" data-code="<?= e($code) ?>"><?= e($lbl) ?> <code><?= e($code) ?></code></button><?php endforeach; ?>
        </div>
        <div class="ss-paste ss-paste-body" id="bodyPasteArea" contenteditable="true" spellcheck="false" data-placeholder="Tempel isi surat dari Word di sini… (kosongkan untuk memakai Template Isi Surat dari menu Jenis Layanan)" data-testid="ss-body-paste-area"><?= LetterFormat::sanitizeBody((string) $svc['fmt_body']) ?></div>
        <textarea name="fmt_body" id="bodyHtml" hidden><?= e(LetterFormat::sanitizeBody((string) $svc['fmt_body'])) ?></textarea>
        <div class="d-flex gap-2 mt-2"><button type="button" class="btn btn-sm btn-light" id="bodyPasteClear" data-testid="ss-body-clear"><i class="bi bi-eraser me-1"></i>Kosongkan</button>
          <span class="small text-muted align-self-center" id="bodyFontInfo"></span></div>
      </div></section>
      <?php endif; ?>
      <section class="acard mb-4" data-testid="ss-kop-section"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-card-heading me-1"></i>Teks kop surat</h6></div><div class="acard-body">
        <div class="ss-colors mb-3" data-testid="kop-mode">
          <label><input type="radio" name="kop_mode" value="html" <?= $f['kop_mode'] === 'html' ? 'checked' : '' ?> data-testid="kop-mode-html"><span><i class="bi bi-clipboard-check" style="width:auto;height:auto;background:none"></i>Tempel dari Word</span></label>
          <label><input type="radio" name="kop_mode" value="lines" <?= $f['kop_mode'] === 'lines' ? 'checked' : '' ?> data-testid="kop-mode-lines"><span><i class="bi bi-input-cursor-text" style="width:auto;height:auto;background:none"></i>Ketik per baris</span></label>
        </div>
        <div id="kopPaste" <?= $f['kop_mode'] === 'html' ? '' : 'hidden' ?>>
          <p class="small text-muted mb-2">Buka file Word surat Anda, blok baris 1–4 kop (tanpa logo), salin (Ctrl+C), lalu tempel (Ctrl+V) di kotak ini. Jenis huruf, ukuran, tebal, rata tengah, dan jarak spasi ikut terbawa.</p>
          <div class="ss-paste" id="kopPasteArea" contenteditable="true" spellcheck="false" data-placeholder="Tempel kop dari Word di sini…" data-testid="kop-paste-area"><?= LetterFormat::sanitizeKop($f['kop_html']) ?></div>
          <textarea name="kop_html" id="kopHtml" hidden><?= e(LetterFormat::sanitizeKop($f['kop_html'])) ?></textarea>
          <div class="d-flex gap-2 mt-2"><button type="button" class="btn btn-sm btn-light" id="kopPasteClear" data-testid="kop-paste-clear"><i class="bi bi-eraser me-1"></i>Kosongkan</button>
            <span class="small text-muted align-self-center" id="kopFontInfo" data-testid="kop-font-info"></span></div>
        </div>
        <div id="kopLines" <?= $f['kop_mode'] === 'html' ? 'hidden' : '' ?>>
        <p class="small text-muted">Kosongkan baris yang tidak ingin ditampilkan. Huruf kop bisa dibuat berbeda dari isi surat.</p>
        <label class="form-label small mb-1" for="kop_font">Jenis huruf kop</label>
        <div class="mb-3"><?= $select('kop_font', ['same' => 'Sama dengan isi surat'] + LetterFormat::FONTS, $f['kop_font']) ?></div>
        <?php foreach (['kop_line1' => ['kop1', 'Baris 1 (mis. Pemerintah Kabupaten)', 'k1', 8, 24], 'kop_line2' => ['kop2', 'Baris 2 (mis. Kecamatan)', 'k2', 8, 24], 'kop_line3' => ['kop3', 'Baris 3 — nama desa', 'k3', 8, 28], 'kop_line4' => ['kop4', 'Baris 4 — alamat & kontak', 'k4', 7, 16]] as $name => [$key, $label, $sk, $smin, $smax]): ?>
          <label class="form-label small mb-1" for="<?= $name ?>"><?= $label ?></label>
          <input class="form-control mb-2" name="<?= $name ?>" id="<?= $name ?>" value="<?= e($f[$key]) ?>" maxlength="<?= $name === 'kop_line4' ? 300 : 150 ?>" data-kop="<?= $key ?>" data-size="kop_size<?= substr($sk, 1) ?>" data-testid="<?= str_replace('_', '-', $name) ?>-input">
          <?= $range('kop_size' . substr($sk, 1), 'Besar huruf baris ' . substr($sk, 1), $smin, $smax, $f[$sk], 'Kecil', 'Besar', ' pt') ?>
        <?php endforeach; ?>
        </div>
      </div></section>

      <section class="acard mb-4" data-testid="ss-logo-section"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-image me-1"></i>Logo &amp; garis kop</h6></div><div class="acard-body">
        <div class="row g-2 mb-3">
          <div class="col-sm-6"><label class="form-label small mb-1">Posisi logo</label><?= $select('logo_position', LetterFormat::LOGO_POS, $f['logo_pos']) ?></div>
          <div class="col-sm-6"><label class="form-label small mb-1">Garis bawah kop</label><?= $select('kop_line_style', LetterFormat::LINES, $f['line']) ?></div>
        </div>
        <?= $range('logo_height', 'Tinggi logo', 50, 120, $f['logo_h'], 'Kecil', 'Besar', 'px') ?>
        <label class="form-label small mb-1">Logo utama (kiri)</label>
        <input type="file" class="form-control" name="letter_logo" accept="image/*" data-preview="L" data-testid="letter-logo-input">
        <div class="form-text"><?= setting('letter_logo') ? 'Memakai logo surat khusus.' : 'Belum diunggah — memakai logo website.' ?></div>
        <?php if (setting('letter_logo')): ?><label class="form-check mt-1"><input type="checkbox" class="form-check-input" name="remove_letter_logo" data-testid="letter-logo-remove"> <span class="form-check-label small">Hapus &amp; kembali ke logo website</span></label><?php endif; ?>
        <div id="logo2Box" class="mt-3" <?= $f['logo_pos'] === 'both' ? '' : 'hidden' ?>>
          <label class="form-label small mb-1">Logo kedua (kanan)</label>
          <input type="file" class="form-control" name="letter_logo2" accept="image/*" data-preview="R" data-testid="letter-logo2-input">
          <div class="form-text"><?= setting('letter_logo2') ? 'Memakai logo kedua khusus.' : 'Belum diunggah — memakai logo utama.' ?></div>
          <?php if (setting('letter_logo2')): ?><label class="form-check mt-1"><input type="checkbox" class="form-check-input" name="remove_letter_logo2" data-testid="letter-logo2-remove"> <span class="form-check-label small">Hapus logo kedua</span></label><?php endif; ?>
        </div>
      </div></section>

      <section class="acard mb-4" data-testid="ss-font-section"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-fonts me-1"></i>Huruf &amp; ukuran kertas</h6></div><div class="acard-body">
        <div class="row g-2 mb-3">
          <div class="col-sm-6"><label class="form-label small mb-1">Jenis huruf</label><?= $select('letter_font', LetterFormat::FONTS, $f['font']) ?></div>
          <div class="col-sm-6"><label class="form-label small mb-1">Ukuran kertas</label><?= $select('letter_paper', LetterFormat::PAPERS, $f['paper']) ?></div>
        </div>
        <?= $range('letter_font_size', 'Besar huruf', 10, 14, $f['size'], 'Kecil', 'Besar', ' pt') ?>
        <?= $range('letter_margin_top', 'Margin atas', 5, 40, $f['mt'], 'Sempit', 'Lebar', ' mm') ?>
        <?= $range('letter_margin_side', 'Margin kiri & kanan', 10, 40, $f['ms'], 'Sempit', 'Lebar', ' mm') ?>
        <?= $range('letter_margin_bottom', 'Margin bawah', 5, 40, $f['mb'], 'Sempit', 'Lebar', ' mm') ?>
      </div></section>

      <section class="acard mb-4" data-testid="ss-sign-section"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-pen me-1"></i>Blok tanda tangan</h6></div><div class="acard-body">
        <label class="form-label small mb-1">Posisi tanda tangan</label>
        <div class="ss-colors mb-3">
          <?php foreach (LetterFormat::ALIGN as $ak => $al): ?><label><input type="radio" name="sign_align" value="<?= $ak ?>" <?= $f['align'] === $ak ? 'checked' : '' ?> data-testid="sign-align-<?= $ak ?>"><span><?= $al ?></span></label><?php endforeach; ?>
        </div>
        <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="sign_place_date" id="signPD" <?= $f['place_date'] ? 'checked' : '' ?> data-testid="sign-place-date-toggle"><label class="form-check-label" for="signPD">Tampilkan tempat &amp; tanggal surat</label></div>
        <input class="form-control mb-3" name="sign_place" value="<?= e($f['place']) ?>" placeholder="Tempat, mis. Sambi" data-testid="sign-place-input">
        <label class="form-label small mb-1">Teks jabatan di atas tanda tangan (surat tanpa TTE)</label>
        <input class="form-control mb-3" name="sign_label" value="<?= e($f['sign_label']) ?>" data-testid="sign-label-input">
        <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="sign_know" id="signKnow" <?= $f['know'] ? 'checked' : '' ?> data-testid="sign-know-toggle"><label class="form-check-label" for="signKnow">Tambah kolom "Mengetahui" di sisi lain</label></div>
        <div id="knowBox" <?= $f['know'] ? '' : 'hidden' ?>>
          <textarea class="form-control mb-2" name="sign_know_label" rows="2" data-testid="sign-know-label-input"><?= e($f['know_label']) ?></textarea>
          <input class="form-control" name="sign_know_name" value="<?= e($f['know_name']) ?>" placeholder="Nama pejabat yang mengetahui (opsional)" data-testid="sign-know-name-input">
        </div>
        <hr>
        <p class="small text-muted mb-2">Penanda tangan bawaan untuk surat lama. Surat baru memakai nama Kades/Sekdes yang menyetujui.</p>
        <input class="form-control mb-2" name="tte_signer_title" value="<?= e(setting('tte_signer_title')) ?>" placeholder="Jabatan, mis. Kepala Desa Sambi" data-testid="signer-title-input">
        <input class="form-control" name="tte_signer_name" value="<?= e(setting('tte_signer_name')) ?>" placeholder="Nama penanda tangan" data-testid="signer-name-input">
      </div></section>

      <section class="acard mb-4" data-testid="ss-tte-section"><div class="acard-head d-flex justify-content-between align-items-center"><h6 class="mb-0"><i class="bi bi-qr-code me-1"></i>Kotak TTE</h6>
        <div class="form-check form-switch m-0"><input class="form-check-input" type="checkbox" name="tte_border" id="tteBorder" <?= $f['tte_border'] ? 'checked' : '' ?> data-testid="tte-border-toggle"><label class="form-check-label" for="tteBorder">Bingkai</label></div></div>
        <div class="acard-body">
          <p class="small text-muted">Kotak TTE berisi QR verifikasi dan nama penanda tangan, mengikuti posisi tanda tangan di atas.</p>
          <?= $range('tte_x', 'Geser kiri / kanan', -250, 250, $f['tte_x'], 'Kiri', 'Kanan', 'px') ?>
          <?= $range('tte_y', 'Jarak dari tempat & tanggal', -40, 160, $f['tte_y'], 'Rapat', 'Jauh', 'px') ?>
          <?= $range('tte_width', 'Lebar kotak', 300, 560, $f['tte_w'], 'Sempit', 'Lebar', 'px') ?>
          <?= $range('tte_qr', 'Ukuran QR', 70, 140, $f['tte_qr'], 'Kecil', 'Besar', 'px') ?>
          <button type="button" class="btn btn-sm btn-light" id="tteReset" data-testid="tte-reset-btn"><i class="bi bi-arrow-counterclockwise me-1"></i>Kembalikan ukuran &amp; posisi awal</button>
        </div></section>

      <button class="btn btn-primary btn-lg w-100" data-testid="surat-settings-save"><i class="bi bi-check2 me-1"></i>Simpan pengaturan surat</button>
    </div>

    <div class="ss-side">
      <div class="ss-mode" data-testid="ss-preview-mode">
        <button type="button" class="is-on" data-mode="tte" data-testid="ss-mode-tte">Dengan TTE</button>
        <button type="button" data-mode="wet" data-testid="ss-mode-wet">Tanda tangan basah</button>
      </div>
      <div class="ss-viewport" id="ssViewport" data-testid="surat-preview">
        <div class="ss-scale" id="ssScale"><div class="ss-sheet" id="ssSheet">
          <div class="kop" id="ssKop">
            <img id="ssLogoL" src="<?= e($logoL) ?>" alt="">
            <div class="teks"><div class="kop-html" id="ssKopHtml" hidden></div><h4 data-line="kop1"></h4><h4 data-line="kop2"></h4><h3 data-line="kop3"></h3><small data-line="kop4"></small></div>
            <img id="ssLogoR" src="<?= e($logoR) ?>" alt="">
          </div>
          <div class="isi" id="ssIsi"><p style="text-align:center"><b><u>SURAT KETERANGAN DOMISILI</u></b><br>Nomor: 001/DS/<?= date('m/Y') ?></p>
            <p>Yang bertanda tangan di bawah ini menerangkan bahwa warga dengan identitas berikut benar berdomisili di wilayah desa kami. Surat ini adalah contoh untuk pratinjau tampilan.</p>
            <p>Demikian surat keterangan ini dibuat agar dapat dipergunakan sebagaimana mestinya.</p></div>
          <div class="sign-row">
            <div class="sign-know" id="ssKnow"><span id="ssKnowLabel"></span><div class="nama" id="ssKnowName"></div></div>
            <div class="sign-main" id="ssSign">
              <div class="place-date" id="ssPlaceDate"><span id="ssPlace"></span>, <?= e(LetterFormat::today()) ?></div>
              <div class="tte" id="ssTte">
                <span class="ss-qr" id="ssQr"></span>
                <div>Ditandatangani secara elektronik oleh:<br><b><?= e(setting('tte_signer_title') ?: 'Kepala ' . setting('village_name')) ?></b><br><b><?= e(setting('tte_signer_name') ?: setting('kepala_desa_nama')) ?></b><br><small style="color:#444">Pindai QR untuk cek keaslian</small></div>
              </div>
              <div id="ssWet" hidden><div id="ssSignLabel"></div><div class="nama"><?= e(setting('kepala_desa_nama') ?: 'Nama Kepala Desa') ?></div></div>
            </div>
          </div>
        </div></div>
      </div>
      <p class="small text-muted mt-2 text-center">Pratinjau langsung dengan contoh isi surat. Simpan untuk menerapkan ke semua surat.</p>
    </div>
  </form>
</div>
<script>
(function () {
  var FONTS = <?= json_encode($fontsJs) ?>, PAPERS = <?= json_encode($papersJs) ?>;
  var form = document.getElementById('ssForm'), sheet = document.getElementById('ssSheet'), scale = document.getElementById('ssScale'), vp = document.getElementById('ssViewport');
  var $ = function (id) { return document.getElementById(id); };
  var val = function (n) { var el = form.elements[n]; return el ? el.value : ''; };
  var radio = function (n) { var c = form.querySelector('[name="' + n + '"]:checked'); return c ? c.value : ''; };
  var mode = 'tte';
  function fit() {
    var k = (vp.clientWidth - 28) / sheet.offsetWidth;
    scale.style.transform = 'scale(' + k + ')';
    vp.style.height = (sheet.offsetHeight * k + 28) + 'px';
  }
  function apply() {
    var p = (PAPERS[val('letter_paper')] || PAPERS.A4).split(' ');
    sheet.style.width = p[0]; sheet.style.minHeight = p[1];
    sheet.style.padding = val('letter_margin_top') + 'mm ' + val('letter_margin_side') + 'mm ' + val('letter_margin_bottom') + 'mm';
    sheet.style.fontFamily = FONTS[val('letter_font')] || FONTS.times;
    sheet.style.fontSize = val('letter_font_size') + 'pt';
    form.querySelectorAll('[data-kop]').forEach(function (inp) {
      var line = sheet.querySelector('[data-line="' + inp.dataset.kop + '"]');
      line.textContent = inp.value; line.hidden = inp.value.trim() === '';
      line.style.fontSize = val(inp.dataset.size) + 'pt';
    });
    sheet.querySelector('.kop .teks').style.fontFamily = val('kop_font') === 'same' ? 'inherit' : FONTS[val('kop_font')];
    var htmlMode = radio('kop_mode') === 'html';
    $('kopPaste').hidden = !htmlMode; $('kopLines').hidden = htmlMode;
    $('ssKopHtml').hidden = !htmlMode;
    if (htmlMode) {
      $('ssKopHtml').innerHTML = $('kopHtml').value;
      sheet.querySelectorAll('[data-line]').forEach(function (l) { l.hidden = true; });
      sheet.querySelector('.kop .teks').style.fontFamily = 'inherit';
    }
    $('ssKop').className = 'kop line-' + val('kop_line_style');
    var pos = val('logo_position'), h = val('logo_height') + 'px';
    var L = $('ssLogoL'), R = $('ssLogoR');
    [L, R].forEach(function (im) { im.style.height = h; im.style.width = ''; im.style.visibility = 'visible'; });
    L.hidden = R.hidden = false;
    if (pos === 'left') { R.style.visibility = 'hidden'; R.style.width = h; }
    if (pos === 'right') { L.style.visibility = 'hidden'; L.style.width = h; R.dataset.useMain = '1'; } else { R.dataset.useMain = ''; }
    if (pos === 'none') { L.hidden = R.hidden = true; }
    if (pos === 'right' && L.src) R.src = L.dataset.src || L.src;
    else if (R.dataset.src) R.src = R.dataset.src;
    $('logo2Box').hidden = pos !== 'both';
    $('ssSign').className = 'sign-main al-' + radio('sign_align');
    $('ssPlaceDate').hidden = !$('signPD').checked;
    $('ssPlace').textContent = val('sign_place');
    $('ssSignLabel').textContent = val('sign_label');
    var know = $('signKnow').checked;
    $('ssKnow').hidden = !know; $('knowBox').hidden = !know;
    $('ssKnowLabel').textContent = val('sign_know_label');
    $('ssKnowName').textContent = val('sign_know_name') || '........................';
    $('ssTte').hidden = mode !== 'tte'; $('ssWet').hidden = mode === 'tte';
    var box = $('ssTte');
    box.style.width = val('tte_width') + 'px';
    box.style.transform = 'translateX(' + val('tte_x') + 'px)';
    box.style.marginTop = val('tte_y') + 'px';
    box.style.borderColor = $('tteBorder').checked ? '' : 'transparent';
    $('ssQr').style.width = $('ssQr').style.height = val('tte_qr') + 'px';
    form.querySelectorAll('[data-out]').forEach(function (o) { var r = form.elements[o.dataset.out]; o.textContent = r.value + (r.dataset.unit || ''); });
    fit();
  }
  form.addEventListener('input', apply);
  form.addEventListener('change', apply);
  window.addEventListener('resize', fit);
  document.querySelectorAll('[data-mode]').forEach(function (b) {
    b.addEventListener('click', function () {
      mode = b.dataset.mode;
      document.querySelectorAll('[data-mode]').forEach(function (x) { x.classList.toggle('is-on', x === b); });
      apply();
    });
  });
  form.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
    inp.addEventListener('change', function () {
      if (!inp.files[0]) return;
      var u = URL.createObjectURL(inp.files[0]), t = inp.dataset.preview;
      if (t === 'L') { $('ssLogoL').src = u; $('ssLogoL').dataset.src = u; }
      if (t === 'R') { $('ssLogoR').src = u; $('ssLogoR').dataset.src = u; }
      apply();
    });
  });
  var TAGS = ['p', 'div', 'span', 'b', 'strong', 'i', 'em', 'u', 'br', 'sup', 'sub', 'font'];
  var PROPS = ['font-family', 'font-size', 'font-weight', 'font-style', 'text-decoration', 'text-align', 'letter-spacing', 'line-height', 'margin-top', 'margin-bottom', 'text-transform', 'word-spacing'];
  var esc = function (s) { return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;'); };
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
      var fc = n.getAttribute('face'); if (fc && /^[\w\s,-]+$/.test(fc)) st.push('font-family:' + fc);
      if (tag === 'font') tag = 'span';
      out += '<' + tag + (st.length ? ' style="' + esc(st.join(';')) + '"' : '') + '>' + walk(n) + '</' + tag + '>';
    });
    return out;
  }
  var clean = function (html) { return walk(new DOMParser().parseFromString(html, 'text/html').body).trim(); };
  var area = $('kopPasteArea');
  function syncKop() {
    $('kopHtml').value = area.innerHTML.trim() ? clean(area.innerHTML) : '';
    var fams = {};
    area.querySelectorAll('[style]').forEach(function (el) { var ff = el.style.fontFamily; if (ff) fams[ff.split(',')[0].replace(/["']/g, '').trim()] = 1; });
    var list = Object.keys(fams);
    $('kopFontInfo').textContent = list.length ? 'Huruf terbaca: ' + list.join(', ') : '';
    apply();
  }
  area.addEventListener('paste', function (ev) {
    var cd = ev.clipboardData; if (!cd) return;
    ev.preventDefault();
    var html = cd.getData('text/html');
    var ins = html ? clean(html) : esc(cd.getData('text/plain')).replace(/\n/g, '<br>');
    document.execCommand('insertHTML', false, ins);
    syncKop();
  });
  area.addEventListener('input', syncKop);
  $('kopPasteClear').addEventListener('click', function () { area.innerHTML = ''; syncKop(); area.focus(); });
  form.addEventListener('submit', function () { $('kopHtml').value = area.innerHTML.trim() ? clean(area.innerHTML) : ''; });
  $('tteReset').addEventListener('click', function () {
    form.elements.tte_x.value = 0; form.elements.tte_y.value = 0; form.elements.tte_width.value = 380; form.elements.tte_qr.value = 96; apply();
  });
  $('ssLogoL').dataset.src = $('ssLogoL').getAttribute('src');
  var bodyArea = $('bodyPasteArea');
  if (bodyArea) {
    var BTAGS = TAGS.concat(['table', 'thead', 'tbody', 'tr', 'td', 'th', 'ul', 'ol', 'li']);
    var BPROPS = PROPS.concat(['width', 'padding-left', 'padding-right', 'vertical-align', 'text-indent', 'margin-left', 'border-collapse']);
    var sampleIsi = $('ssIsi').innerHTML;
    var SAMPLE = { '{nama}': 'Budi Santoso', '{nik}': '3309010101010001', '{alamat}': 'RT 01 RW 02', '{keperluan}': 'melamar pekerjaan', '{nomor_surat}': '470/001/DS/<?= date('Y') ?>', '{tanggal}': <?= json_encode(LetterFormat::today()) ?> };
    var cleanBody = function (html) { var t = TAGS, p = PROPS; TAGS = BTAGS; PROPS = BPROPS; var out = walkBody(new DOMParser().parseFromString(html, 'text/html').body); TAGS = t; PROPS = p; return out.trim(); };
    var walkBody = function (node) {
      var out = '';
      node.childNodes.forEach(function (n) {
        if (n.nodeType === 3) { out += esc(n.nodeValue); return; }
        if (n.nodeType !== 1) return;
        var tag = n.tagName.toLowerCase();
        if (['style', 'script', 'xml', 'head', 'title', 'meta', 'link', 'img', 'iframe', 'svg', 'object'].indexOf(tag) > -1) return;
        if (BTAGS.indexOf(tag) < 0) { out += walkBody(n); return; }
        if (tag === 'br') { out += '<br>'; return; }
        var st = [];
        (n.getAttribute('style') || '').split(';').forEach(function (d) {
          var i = d.indexOf(':'); if (i < 0) return;
          var pp = d.slice(0, i).trim().toLowerCase(), v = d.slice(i + 1).trim();
          if (BPROPS.indexOf(pp) > -1 && v && /^[#\w\s,.'"%-]+$/.test(v) && !/expression|url|javascript/i.test(v)) st.push(pp + ':' + v);
        });
        var al = n.getAttribute('align'); if (al && /^(left|right|center|justify)$/i.test(al)) st.push('text-align:' + al.toLowerCase());
        var span = '';
        if (tag === 'td' || tag === 'th') ['colspan', 'rowspan'].forEach(function (a) { var x = parseInt(n.getAttribute(a), 10); if (x > 1) span += ' ' + a + '="' + x + '"'; });
        if (tag === 'font') tag = 'span';
        out += '<' + tag + span + (st.length ? ' style="' + esc(st.join(';')) + '"' : '') + '>' + walkBody(n) + '</' + tag + '>';
      });
      return out;
    };
    var syncBody = function () {
      var html = bodyArea.innerHTML.trim() && bodyArea.textContent.trim() ? cleanBody(bodyArea.innerHTML) : '';
      $('bodyHtml').value = html;
      var shown = html;
      Object.keys(SAMPLE).forEach(function (k) { shown = shown.split(k).join(SAMPLE[k]); });
      $('ssIsi').innerHTML = shown || sampleIsi;
      var fams = {};
      bodyArea.querySelectorAll('[style]').forEach(function (el) { var ff = el.style.fontFamily; if (ff) fams[ff.split(',')[0].replace(/["']/g, '').trim()] = 1; });
      $('bodyFontInfo').textContent = Object.keys(fams).length ? 'Huruf terbaca: ' + Object.keys(fams).join(', ') : '';
      apply();
    };
    bodyArea.addEventListener('paste', function (ev) {
      var cd = ev.clipboardData; if (!cd) return;
      ev.preventDefault();
      var html = cd.getData('text/html');
      document.execCommand('insertHTML', false, html ? cleanBody(html) : esc(cd.getData('text/plain')).replace(/\n/g, '<br>'));
      syncBody();
    });
    bodyArea.addEventListener('input', syncBody);
    $('bodyPasteClear').addEventListener('click', function () { bodyArea.innerHTML = ''; syncBody(); bodyArea.focus(); });
    document.querySelectorAll('.ss-ph').forEach(function (b) {
      b.addEventListener('mousedown', function (e) { e.preventDefault(); });
      b.addEventListener('click', function () { bodyArea.focus(); document.execCommand('insertText', false, b.dataset.code); syncBody(); });
    });
    form.addEventListener('submit', function () { $('bodyHtml').value = bodyArea.textContent.trim() ? cleanBody(bodyArea.innerHTML) : ''; });
    syncBody();
  }
  $('ssLogoR').dataset.src = $('ssLogoR').getAttribute('src');
  if (!$('ssLogoL').getAttribute('src')) { $('ssLogoL').removeAttribute('src'); }
  syncKop();
})();
</script>
