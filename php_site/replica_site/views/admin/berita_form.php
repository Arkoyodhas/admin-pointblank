<?php
$isNew = $n === null;
$formOld = (array) ($_SESSION['form_old'] ?? []);
$raw = static function (string $key, $default = '') use ($formOld, $n) {
    return array_key_exists($key, $formOld) ? $formOld[$key] : ($n[$key] ?? $default);
};
$val = static fn(string $key, $default = '') => e($raw($key, $default));
$publishedRaw = (string) $raw('published_at', '');
$publishedValue = $publishedRaw !== '' && strtotime($publishedRaw) !== false
    ? date('Y-m-d\TH:i', strtotime($publishedRaw))
    : '';
$statusNow = (string) $raw('status', 'published');
?>
<form method="post" action="<?= url('admin/berita/' . ($isNew ? 'store' : 'update/' . $n['id'])) ?>" enctype="multipart/form-data" id="beritaForm" data-testid="berita-form">
  <?= csrf_field() ?>
  <div class="small text-muted mb-3"><i class="bi bi-info-circle me-1"></i>Cukup isi <b>Judul</b> dan <b>Isi Berita</b>, pilih foto bila ada, lalu tekan <b>Simpan Berita</b>. Kolom lain boleh dilewati.</div>
  <div class="row g-3">
    <div class="col-lg-8">
      <div class="acard mb-3">
        <div class="acard-head"><h6 class="mb-0"><span class="badge rounded-pill text-bg-primary me-2">1</span>Tulis Berita</h6></div>
        <div class="acard-body">
          <div class="mb-3">
            <label class="form-label" for="bTitle">Judul Berita <span class="text-danger">*</span></label>
            <input class="form-control form-control-lg" id="bTitle" name="title" value="<?= $val('title') ?>" required placeholder="contoh: Warga Gotong Royong Membersihkan Saluran Air" data-testid="berita-title">
          </div>
          <div class="mb-1"><label class="form-label">Isi Berita <span class="text-danger">*</span></label>
            <textarea class="form-control editor-init" name="content" rows="12" required data-testid="berita-content"><?= $val('content') ?></textarea>
            <div class="form-text">Tulis seperti biasa. Tombol di atas kotak bisa dipakai untuk menebalkan huruf, membuat daftar, atau menyisipkan gambar.</div>
          </div>
        </div>
      </div>
      <details class="acard mb-3 berita-extra" data-testid="berita-advanced">
        <summary class="acard-head" style="cursor:pointer;list-style:none"><h6 class="mb-0"><i class="bi bi-sliders me-2"></i>Pengaturan tambahan <span class="text-muted fw-normal small">(opsional, boleh dilewati)</span></h6></summary>
        <div class="acard-body row g-3">
          <div class="col-12"><label class="form-label">Ringkasan singkat</label><textarea class="form-control" name="excerpt" rows="2" placeholder="1–2 kalimat yang tampil di daftar berita. Kosongkan agar diambil otomatis dari isi berita."><?= $val('excerpt') ?></textarea></div>
          <div class="col-12"><label class="form-label">Alamat link berita</label><input class="form-control" name="slug" value="<?= $val('slug') ?>" placeholder="Kosongkan, dibuat otomatis dari judul"><div class="form-text">Tidak perlu diisi kecuali ingin alamat link khusus.</div></div>
          <div class="col-md-6"><label class="form-label">Judul untuk pencarian Google</label><input class="form-control" name="meta_title" value="<?= $val('meta_title') ?>" placeholder="Kosongkan untuk memakai judul berita"></div>
          <div class="col-md-6"><label class="form-label">Keterangan untuk pencarian Google</label><input class="form-control" name="meta_description" value="<?= $val('meta_description') ?>" placeholder="Kosongkan untuk memakai ringkasan"></div>
        </div>
      </details>
    </div>
    <div class="col-lg-4">
      <div class="acard mb-3">
        <div class="acard-head"><h6 class="mb-0"><span class="badge rounded-pill text-bg-primary me-2">2</span>Foto Berita</h6></div>
        <div class="acard-body">
          <?php if ($n && $n['thumbnail']): ?><img src="<?= e(upload_url($n['thumbnail'])) ?>" class="w-100 rounded mb-2" alt="Foto berita saat ini"><div class="small text-muted mb-2">Pilih foto baru hanya jika ingin mengganti.</div><?php endif; ?>
          <input class="form-control" type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp" data-testid="berita-thumbnail">
          <div class="form-text">Foto utama yang tampil di atas berita (JPG/PNG/WEBP).</div>
        </div>
      </div>
      <div class="acard mb-3">
        <div class="acard-head"><h6 class="mb-0"><span class="badge rounded-pill text-bg-primary me-2">3</span>Kapan Berita Tampil?</h6></div>
        <div class="acard-body">
          <select class="form-select mb-2" name="status" id="bStatus" data-testid="berita-status">
            <?php foreach (['published' => 'Tampilkan sekarang', 'draft' => 'Simpan dulu (belum tampil di website)', 'scheduled' => 'Tampilkan pada tanggal tertentu'] as $sv => $sl): ?>
            <option value="<?= $sv ?>" <?= $statusNow === $sv ? 'selected' : '' ?>><?= $sl ?></option>
            <?php endforeach; ?>
          </select>
          <div id="bSchedule" class="mb-2" <?= $statusNow === 'scheduled' ? '' : 'hidden' ?>>
            <label class="form-label small">Tanggal & jam tampil</label>
            <input class="form-control" type="datetime-local" name="published_at" value="<?= e($publishedValue) ?>" data-testid="berita-published-at">
          </div>
          <label class="form-label small mt-2" for="bCategory">Kategori berita</label>
          <select class="form-select mb-2" name="category_id" id="bCategory" data-testid="berita-category">
            <option value="">Tanpa kategori</option>
            <?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>" <?= (string) $raw('category_id', '') === (string) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
          </select>
          <label class="form-label small" for="bTags">Kata kunci (opsional)</label>
          <input class="form-control mb-1" id="bTags" name="tags" value="<?= e((string) ($formOld['tags'] ?? $tags)) ?>" placeholder="contoh: musdes, dana desa">
          <div class="form-text mb-3">Pisahkan dengan koma. Membantu warga mencari berita serupa.</div>
          <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" name="is_featured" id="feat" <?= (int) $raw('is_featured', 0) === 1 ? 'checked' : '' ?>><label class="form-check-label small" for="feat">Jadikan berita utama (tampil paling menonjol)</label></div>
          <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" name="allow_comments" id="cmt" <?= (int) $raw('allow_comments', $isNew ? 1 : 0) === 1 ? 'checked' : '' ?>><label class="form-check-label small" for="cmt">Warga boleh menulis komentar</label></div>
          <label class="form-label small" for="sendPush"><i class="bi bi-bell me-1"></i>Kirim notifikasi user ke HP warga?</label>
          <select class="form-select" name="send_push" id="sendPush" data-testid="berita-send-push">
            <option value="0" <?= (string) $raw('send_push', '0') === '0' ? 'selected' : '' ?>>Tidak, simpan saja</option>
            <option value="1" <?= (string) $raw('send_push', '0') === '1' ? 'selected' : '' ?>>Ya, kirim notifikasi ke semua user</option>
          </select>
          <div class="form-text">Notifikasi user hanya dikirim bila berita sudah tampil di website.</div>
        </div>
      </div>
      <div class="d-grid gap-2">
        <button class="btn btn-primary btn-lg" data-testid="berita-save"><i class="bi bi-check-lg me-1"></i>Simpan Berita</button>
        <a class="btn btn-outline-secondary" href="<?= url('admin/berita') ?>">Batal</a>
      </div>
    </div>
  </div>
</form>
<script>
(function () {
  var status = document.getElementById('bStatus'), box = document.getElementById('bSchedule');
  if (!status || !box) return;
  status.addEventListener('change', function () { box.hidden = status.value !== 'scheduled'; });
})();
</script>
