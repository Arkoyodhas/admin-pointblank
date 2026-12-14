<?php
$isNew = $role === null;
$old = $_SESSION['old_role_form'] ?? [];
unset($_SESSION['old_role_form']);
$value = static fn(string $key, string $default = ''): string => e($old[$key] ?? $role[$key] ?? $default);
$checkedIds = array_map('intval', $old['permission_ids'] ?? $selectedPermissions);
?>
<form method="post" action="<?= url('admin/roles/' . ($isNew ? 'store' : 'update/' . $role['id'])) ?>" data-testid="role-form">
  <?= csrf_field() ?>

  <?php if ($isProtected): ?>
    <div class="alert alert-warning">
      <i class="bi bi-lock-fill me-2"></i>Role Super Admin adalah role inti dengan akses penuh dan tidak dapat diubah.
    </div>
  <?php endif; ?>

  <div class="row g-3">
    <div class="col-xl-4">
      <div class="acard h-100">
        <div class="acard-head"><h6 class="mb-0"><i class="bi bi-person-badge me-2"></i>Informasi Role</h6></div>
        <div class="acard-body">
          <div class="mb-3">
            <label class="form-label" for="roleName">Nama Role *</label>
            <input class="form-control" id="roleName" name="name" value="<?= $value('name') ?>" minlength="3" maxlength="100" required <?= $isProtected ? 'disabled' : '' ?>>
          </div>
          <div class="mb-3">
            <label class="form-label" for="roleSlug">Slug</label>
            <input class="form-control" id="roleSlug" name="slug" value="<?= $value('slug') ?>" maxlength="100" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" placeholder="otomatis-dari-nama" <?= $isProtected ? 'disabled' : '' ?>>
            <div class="form-text">Huruf kecil, angka, dan tanda hubung. Kosongkan agar dibuat otomatis.</div>
          </div>
          <div class="mb-0">
            <label class="form-label" for="roleDescription">Deskripsi</label>
            <textarea class="form-control" id="roleDescription" name="description" rows="4" maxlength="255" <?= $isProtected ? 'disabled' : '' ?>><?= $value('description') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-8">
      <div class="acard">
        <div class="acard-head flex-wrap gap-2">
          <div>
            <h6 class="mb-1"><i class="bi bi-shield-check me-2"></i>Hak Akses Role</h6>
            <small class="text-muted">Pilih seluruh fitur yang boleh dikelola oleh role ini.</small>
          </div>
          <?php if (!$isProtected): ?>
          <div class="d-flex gap-2">
            <button class="btn btn-sm btn-outline-primary" id="selectAllPermissions" type="button">Pilih semua</button>
            <button class="btn btn-sm btn-outline-secondary" id="clearAllPermissions" type="button">Kosongkan</button>
          </div>
          <?php endif; ?>
        </div>
        <div class="acard-body">
          <?php if ($isProtected): ?>
            <div class="p-4 text-center">
              <i class="bi bi-shield-fill-check display-5 text-success"></i>
              <h6 class="mt-3">Akses penuh seluruh sistem</h6>
              <p class="text-muted small mb-0">Super Admin tidak memerlukan daftar izin individual.</p>
            </div>
          <?php else: ?>
            <?php $matrix = AccessControl::matrix($allPermissions ?? AccessControl::permissions()); $cols = ['lihat' => 'Lihat', 'tambah' => 'Tambah', 'edit' => 'Edit', 'hapus' => 'Hapus']; $lastGroup = null; ?>
            <div class="table-responsive perm-matrix-wrap">
            <table class="table align-middle perm-matrix mb-0" data-testid="permission-matrix">
              <thead><tr><th>Fitur</th><?php foreach ($cols as $k => $l): ?><th class="text-center"><button type="button" class="perm-col-all" data-col="<?= $k ?>" title="Pilih/lepas semua kolom <?= $l ?>" data-testid="perm-col-<?= $k ?>"><?= $l ?></button></th><?php endforeach; ?><th class="text-center">Semua</th></tr></thead>
              <tbody>
              <?php foreach ($matrix as $row): ?>
                <?php if ($row['group'] !== $lastGroup): $lastGroup = $row['group']; ?><tr class="perm-group"><td colspan="6"><?= e($row['group']) ?></td></tr><?php endif; ?>
                <tr class="perm-row" data-testid="perm-row-<?= $row['id'] ?>">
                  <td><strong class="d-block small"><?= e($row['label']) ?></strong><small class="text-muted"><?= e($row['description']) ?></small></td>
                  <?php foreach ($cols as $k => $l): $pid = $k === 'lihat' ? $row['id'] : ($row['verbs'][$k] ?? null); ?>
                  <td class="text-center"><?php if ($pid): ?><input class="form-check-input permission-checkbox" type="checkbox" name="permission_ids[]" value="<?= $pid ?>" data-col="<?= $k ?>" aria-label="<?= $l ?> <?= e($row['label']) ?>" <?= in_array($pid, $checkedIds, true) ? 'checked' : '' ?>><?php else: ?><span class="text-muted">—</span><?php endif; ?></td>
                  <?php endforeach; ?>
                  <td class="text-center"><button type="button" class="btn btn-sm btn-light perm-row-all" title="Pilih/lepas semua"><i class="bi bi-check2-all"></i></button></td>
                </tr>
              <?php endforeach; ?>
              </tbody>
            </table>
            </div>
            <?php $inMatrix = []; foreach ($matrix as $row) { $inMatrix[] = $row['id']; foreach ($row['verbs'] as $vid) $inMatrix[] = $vid; }
            foreach (array_diff($checkedIds, $inMatrix) as $keep): ?><input type="hidden" name="permission_ids[]" value="<?= (int) $keep ?>"><?php endforeach; ?>
            <p class="small text-muted mt-2 mb-0">Tambah/Edit/Hapus hanya berlaku bila <b>Lihat</b> dicentang. Server tetap menolak aksi tanpa izin walau alamatnya dibuka langsung.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="d-flex gap-2 mt-3">
    <?php if (!$isProtected): ?>
      <button class="btn btn-primary" type="submit"><i class="bi bi-check-lg me-1"></i>Simpan Role</button>
    <?php endif; ?>
    <a class="btn btn-outline-secondary" href="<?= url('admin/roles') ?>">Kembali</a>
  </div>
</form>

<?php if (!$isProtected): ?>
<script>
(function () {
  var boxes = Array.prototype.slice.call(document.querySelectorAll('.permission-checkbox'));
  var all = document.getElementById('selectAllPermissions');
  var clear = document.getElementById('clearAllPermissions');
  if (all) all.addEventListener('click', function () { boxes.forEach(function (box) { box.checked = true; }); });
  if (clear) clear.addEventListener('click', function () { boxes.forEach(function (box) { box.checked = false; }); });
  var flip = function (list) { var on = list.some(function (b) { return !b.checked; }); list.forEach(function (b) { b.checked = on; }); };
  document.querySelectorAll('.perm-col-all').forEach(function (b) { b.addEventListener('click', function () { flip(boxes.filter(function (x) { return x.dataset.col === b.dataset.col; })); }); });
  document.querySelectorAll('.perm-row-all').forEach(function (b) { b.addEventListener('click', function () { flip(Array.prototype.slice.call(b.closest('tr').querySelectorAll('.permission-checkbox'))); }); });
  boxes.forEach(function (b) { b.addEventListener('change', function () { var row = b.closest('tr'), view = row.querySelector('[data-col=lihat]'); if (b.dataset.col !== 'lihat' && b.checked && view) view.checked = true; if (b.dataset.col === 'lihat' && !b.checked) row.querySelectorAll('.permission-checkbox').forEach(function (x) { x.checked = false; }); }); });
})();
</script>
<?php endif; ?>
