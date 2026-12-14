<?php $updatedFiles = $_SESSION['update_kode_files'] ?? []; unset($_SESSION['update_kode_files']); ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h4 class="fw-bold mb-0">Update Kode Program</h4>
    <div class="text-muted small">Khusus Super Admin. Unggah ZIP berisi file/folder, sistem mengekstrak lalu menimpa file lama secara otomatis.</div>
  </div>
  <a href="<?= url('admin/sistem') ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-hdd-stack me-1"></i>Maintenance & Backup</a>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="acard" data-testid="update-kode-card">
      <div class="acard-head"><h6 class="mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Unggah Paket Update</h6></div>
      <div class="acard-body">
        <?php if (!$zipReady): ?>
        <div class="alert alert-warning small" data-testid="update-zip-missing">Ekstensi PHP <b>ZipArchive</b> belum aktif di server. Aktifkan lewat cPanel → Select PHP Version → Extensions → zip. Untuk sementara hanya file tunggal (bukan ZIP) yang bisa diunggah.</div>
        <?php endif; ?>
        <div class="alert alert-danger small py-2"><i class="bi bi-exclamation-triangle-fill me-1"></i>File lama akan <b>langsung ditimpa tanpa cadangan</b>. Pastikan paket update sudah benar sebelum mengunggah.</div>
        <form method="post" action="<?= url('admin/update-kode/upload') ?>" enctype="multipart/form-data" id="updateKodeForm" data-testid="update-kode-form">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label" for="updPaket">File ZIP atau file kode <span class="text-danger">*</span></label>
            <input class="form-control" type="file" name="paket" id="updPaket" required data-testid="update-file-input">
            <div class="form-text">Batas ukuran upload server: <b><?= $uploadLimit > 0 ? number_format($uploadLimit / 1048576, 0, ',', '.') . ' MB' : 'tidak diketahui' ?></b>. File ZIP akan diekstrak; file lain (mis. .php, .css, .js) langsung diletakkan di folder tujuan.</div>
          </div>
          <div class="mb-3">
            <label class="form-label" for="updTarget">Folder tujuan</label>
            <div class="input-group">
              <span class="input-group-text">/</span>
              <input class="form-control" name="target" id="updTarget" placeholder="kosongkan = folder utama website" maxlength="200" data-testid="update-target-input">
            </div>
            <div class="form-text">Contoh: kosong (folder utama), <code>views/admin</code>, atau <code>assets/css</code>.</div>
          </div>
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="strip_root" id="updStrip" value="1" checked data-testid="update-strip-root">
            <label class="form-check-label small" for="updStrip">Jika ZIP berisi satu folder induk (mis. <code>kode/…</code>), ekstrak isinya saja</label>
          </div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="zip_as_file" id="updZipFile" value="1" data-testid="update-zip-as-file">
            <label class="form-check-label small" for="updZipFile">Jangan ekstrak, simpan file ZIP apa adanya</label>
          </div>
          <div class="mb-3">
            <label class="form-label" for="updPass">Password Anda <span class="text-danger">*</span></label>
            <input class="form-control" type="password" name="password" id="updPass" required autocomplete="current-password" data-testid="update-password-input">
            <div class="form-text">Konfirmasi keamanan sebelum file program diubah.</div>
          </div>
          <button class="btn btn-primary" id="updSubmit" data-testid="update-submit-btn"><i class="bi bi-upload me-1"></i>Unggah, Ekstrak & Ganti</button>
        </form>
      </div>
    </div>

    <?php if ($updatedFiles): ?>
    <div class="acard mt-3" data-testid="update-result">
      <div class="acard-head"><h6 class="mb-0"><i class="bi bi-list-check me-2"></i>File yang Diperbarui (<?= count($updatedFiles) ?>)</h6></div>
      <div class="acard-body small" style="max-height:320px;overflow:auto">
        <div class="text-muted mb-2"><code>+</code> file baru &nbsp; <code>~</code> file ditimpa</div>
        <?php foreach ($updatedFiles as $f): ?><div><code><?= e($f) ?></code></div><?php endforeach; ?>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <div class="col-lg-5">
    <div class="acard mb-3">
      <div class="acard-head"><h6 class="mb-0"><i class="bi bi-shield-check me-2"></i>Pengaman Otomatis</h6></div>
      <div class="acard-body small">
        <ul class="ps-3 mb-0">
          <li class="mb-1">Seluruh isi ZIP diperiksa lebih dulu. Jika ada file PHP yang salah tulis, <b>update dibatalkan</b> dan tidak ada file yang diubah.</li>
          <li class="mb-1">Nama file berbahaya (mis. <code>../</code>) dan symlink ditolak.</li>
          <li class="mb-1">Selama proses, website otomatis masuk mode pemeliharaan sebentar.</li>
          <li class="mb-1">Setelah selesai, cache dan versi CSS/JS diperbarui agar perubahan langsung terlihat.</li>
          <li>Path berikut <b>tidak pernah ditimpa</b>: <?php foreach ($protectedPaths as $p): ?><code class="me-1"><?= e($p) ?></code><?php endforeach; ?></li>
        </ul>
      </div>
    </div>
    <div class="acard">
      <div class="acard-head"><h6 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Update</h6></div>
      <div class="acard-body p-0" data-testid="update-history">
        <div class="table-responsive"><table class="table table-admin mb-0 small">
          <thead><tr><th>Waktu</th><th>File</th><th class="text-center">Hasil</th></tr></thead>
          <tbody>
          <?php foreach ($history as $h): ?>
            <tr>
              <td class="text-nowrap"><?= e(date('d/m/Y H:i', strtotime((string) $h['time']))) ?><br><span class="text-muted"><?= e($h['user'] ?? '') ?></span></td>
              <td><code><?= e($h['file'] ?? '') ?></code><br><span class="text-muted">→ /<?= e(ltrim((string) ($h['target'] ?? ''), '/')) ?></span><?php if (!empty($h['error'])): ?><div class="text-danger"><?= e($h['error']) ?></div><?php endif; ?></td>
              <td class="text-center"><?php if (!empty($h['ok'])): ?><span class="badge text-bg-success"><?= (int) $h['written'] ?> file</span><?php else: ?><span class="badge text-bg-danger">Gagal</span><?php endif; ?></td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$history): ?><tr><td colspan="3" class="text-muted p-3">Belum ada update kode.</td></tr><?php endif; ?>
          </tbody>
        </table></div>
      </div>
    </div>
  </div>
</div>
<script>
(function () {
  var form = document.getElementById('updateKodeForm');
  if (!form) return;
  form.addEventListener('submit', function (e) {
    var f = document.getElementById('updPaket');
    var name = f && f.files[0] ? f.files[0].name : '';
    if (!confirm('File lama akan langsung ditimpa tanpa cadangan dengan isi "' + name + '". Lanjutkan?')) { e.preventDefault(); return; }
    var b = document.getElementById('updSubmit');
    b.disabled = true;
    b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Memproses, jangan tutup halaman…';
  });
})();
</script>
