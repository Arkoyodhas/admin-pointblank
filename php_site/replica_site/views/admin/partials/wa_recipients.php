<?php
$rcpEdit = Auth::isSuperAdmin();
$rcpList = Fonnte::recipients();
$rcpUsers = db_all("SELECT u.id, u.name, u.username, r.slug AS role_slug, r.name AS role_name FROM users u JOIN roles r ON r.id = u.role_id WHERE u.is_active = 1 ORDER BY u.name");
$rcpUserMap = array_column($rcpUsers, null, 'id');
$rcpRow = function ($i, array $r) use ($rcpUsers): string {
    ob_start(); ?>
    <div class="wr-row" data-wr-row data-testid="wa-recipient-row-<?= e((string) $i) ?>">
      <div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label small mb-1">Nama admin</label>
          <input class="form-control form-control-sm" name="rcp[<?= $i ?>][name]" value="<?= e($r['name'] ?? '') ?>" maxlength="80" placeholder="mis. Pak Sekdes" data-testid="wa-recipient-name"></div>
        <div class="col-md-3"><label class="form-label small mb-1">Nomor WhatsApp</label>
          <input class="form-control form-control-sm" name="rcp[<?= $i ?>][phone]" value="<?= e(!empty($r['phone']) ? Fonnte::display($r['phone']) : '') ?>" inputmode="tel" placeholder="08xx / +62xx / 62xx" data-testid="wa-recipient-phone"></div>
        <div class="col-md-4"><label class="form-label small mb-1">Akun untuk login cepat</label>
          <select class="form-select form-select-sm" name="rcp[<?= $i ?>][user_id]" data-wr-user data-testid="wa-recipient-user">
            <option value="0">— Tanpa login cepat —</option>
            <?php foreach ($rcpUsers as $u): $isSa = $u['role_slug'] === 'super-admin'; ?>
            <option value="<?= (int) $u['id'] ?>" data-sa="<?= $isSa ? '1' : '0' ?>" <?= (int) ($r['user_id'] ?? 0) === (int) $u['id'] ? 'selected' : '' ?>><?= e($u['name'] . ' (@' . $u['username'] . ') · ' . $u['role_name']) ?><?= $isSa ? ' — tanpa login cepat' : '' ?></option>
            <?php endforeach; ?>
          </select></div>
        <div class="col-md-2 d-flex gap-2 justify-content-md-end">
          <button type="button" class="btn btn-sm btn-outline-danger" data-wr-del aria-label="Hapus penerima" data-testid="wa-recipient-delete"><i class="bi bi-trash"></i> Hapus</button>
        </div>
        <div class="col-12">
          <div class="d-flex flex-wrap gap-3 small">
            <?php foreach (Fonnte::ROUTES as $rk => $rl): ?>
            <label class="form-check mb-0"><input class="form-check-input" type="checkbox" name="rcp[<?= $i ?>][types][]" value="<?= e($rk) ?>" <?= in_array($rk, $r['types'] ?? [], true) ? 'checked' : '' ?> data-testid="wa-recipient-type-<?= e($rk) ?>"> <?= e($rl) ?></label>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12 d-flex flex-wrap align-items-center gap-4 small">
          <label class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" name="rcp[<?= $i ?>][quick]" data-wr-quick <?= !empty($r['quick']) ? 'checked' : '' ?> data-testid="wa-recipient-quick"> <b>Login cepat</b> lewat tautan di pesan</label>
          <label class="form-check form-switch mb-0"><input class="form-check-input" type="checkbox" name="rcp[<?= $i ?>][active]" <?= !array_key_exists('active', $r) || !empty($r['active']) ? 'checked' : '' ?> data-testid="wa-recipient-active"> Aktif menerima notifikasi</label>
          <span class="text-danger fw-semibold" data-wr-hint hidden data-testid="wa-recipient-quick-hint"><i class="bi bi-exclamation-circle me-1"></i><span></span></span>
        </div>
      </div>
    </div>
    <?php return (string) ob_get_clean();
};
?>
<div class="acard mb-3" data-testid="wa-recipients-card">
  <div class="acard-head d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h6 class="mb-0"><i class="bi bi-people me-2"></i>Admin Penerima Notifikasi</h6>
    <?php if ($rcpEdit): ?><button type="button" class="btn btn-sm btn-primary" data-wr-add data-testid="wa-recipient-add"><i class="bi bi-plus-lg me-1"></i>Tambah penerima</button><?php endif; ?>
  </div>
  <div class="acard-body">
    <p class="small text-muted mb-3">Atur siapa yang menerima WA untuk tiap jenis permintaan. Bila <b>Login cepat</b> aktif, pesan berisi tautan yang langsung memasukkan admin ke akunnya dan membuka permintaan terkait, tanpa mengetik password. Tautan hanya bisa dipakai sekali, berlaku 24 jam, dan hanya untuk akun yang dipilih. Akun Super Admin tidak mendapat login cepat demi keamanan.</p>
    <?php if ($rcpEdit): ?>
    <input type="hidden" name="rcp_present" value="1">
    <div class="d-grid gap-2" data-wr-list>
      <?php foreach ($rcpList as $i => $r) echo $rcpRow($i, $r); ?>
    </div>
    <div class="text-muted small mt-2" data-wr-empty <?= $rcpList ? 'hidden' : '' ?> data-testid="wa-recipient-empty">Belum ada penerima. Selama kosong, notifikasi dikirim ke nomor cadangan di atas (tanpa login cepat).</div>
    <template data-wr-tpl><?= $rcpRow('__I__', ['types' => array_keys(Fonnte::ROUTES), 'quick' => 0, 'active' => 1]) ?></template>
    <?php elseif ($rcpList): ?>
    <ul class="list-unstyled small mb-0" data-testid="wa-recipient-readonly">
      <?php foreach ($rcpList as $r): ?>
      <li class="mb-1"><i class="bi bi-person-check me-1"></i><b><?= e($r['name'] ?: 'Admin') ?></b> · <?= e(Fonnte::display($r['phone'])) ?><?= $r['user_id'] && isset($rcpUserMap[$r['user_id']]) ? ' · akun ' . e($rcpUserMap[$r['user_id']]['name']) : '' ?><?= $r['quick'] ? ' · login cepat' : '' ?><?= $r['active'] ? '' : ' · nonaktif' ?></li>
      <?php endforeach; ?>
    </ul>
    <div class="form-text">Hanya Super Admin yang dapat mengubah daftar penerima.</div>
    <?php else: ?>
    <div class="text-muted small">Belum ada penerima. Hanya Super Admin yang dapat menambahkan.</div>
    <?php endif; ?>
  </div>
</div>
<?php if ($rcpEdit): ?>
<style>.wr-row{border:1px solid rgba(15,107,78,.15);border-radius:14px;padding:12px 14px;background:#fbfdfc}</style>
<script>
(function () {
  var list = document.querySelector('[data-wr-list]'), tpl = document.querySelector('[data-wr-tpl]'), empty = document.querySelector('[data-wr-empty]');
  if (!list || !tpl) return;
  var n = list.children.length + 1000;
  function sync(row, fromSwitch) {
    var sel = row.querySelector('[data-wr-user]'), q = row.querySelector('[data-wr-quick]'), hint = row.querySelector('[data-wr-hint]');
    var opt = sel.options[sel.selectedIndex], msg = '';
    if (q.checked && sel.value === '0') msg = 'Pilih dulu akun admin di kolom "Akun untuk login cepat".';
    else if (q.checked && opt && opt.dataset.sa === '1') msg = 'Akun Super Admin tidak bisa memakai login cepat. Pilih akun admin lain.';
    hint.hidden = !msg; hint.querySelector('span').textContent = msg;
    sel.classList.toggle('is-invalid', !!msg);
    if (msg && fromSwitch) sel.focus();
  }
  function refresh() { empty.hidden = list.children.length > 0; }
  [].forEach.call(list.querySelectorAll('[data-wr-row]'), sync);
  document.querySelector('[data-wr-add]').addEventListener('click', function () {
    var wrap = document.createElement('div');
    wrap.innerHTML = tpl.innerHTML.replace(/__I__/g, String(n++));
    var row = wrap.firstElementChild; list.appendChild(row); sync(row); refresh();
    row.querySelector('input').focus();
  });
  list.addEventListener('change', function (e) {
    if (e.target.matches('[data-wr-user]')) sync(e.target.closest('[data-wr-row]'));
    if (e.target.matches('[data-wr-quick]')) sync(e.target.closest('[data-wr-row]'), true);
  });
  var form = list.closest('form');
  if (form) form.addEventListener('submit', function (e) {
    var bad = list.querySelector('[data-wr-hint]:not([hidden])');
    if (bad) { e.preventDefault(); e.stopImmediatePropagation(); bad.closest('[data-wr-row]').scrollIntoView({ block: 'center' }); }
  }, true);
  list.addEventListener('click', function (e) {
    var b = e.target.closest('[data-wr-del]'); if (!b) return;
    if (confirm('Hapus penerima ini? Perubahan berlaku setelah Simpan Pengaturan.')) { b.closest('[data-wr-row]').remove(); refresh(); }
  });
})();
</script>
<?php endif; ?>
