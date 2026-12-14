<?php
$tabs = ['pengaturan' => ['bi-gear', 'Pengaturan'], 'soal' => ['bi-patch-question', 'Soal Hari Ini'], 'bank' => ['bi-collection', 'Bank Soal & Teks'], 'pemain' => ['bi-people', 'Pemain & Juara']];
$fbOn = GameStore::onlineEnabled();
$menuOn = (int) db_val("SELECT COALESCE(MAX(is_active), 0) FROM menus WHERE url = 'game' AND location = 'main'");
$selSrc = explode(',', GameStore::cfg('ai_sources', 'profil,potensi,umkm,berita,layanan'));
$rules = json_encode(['rules' => [
    'presence' => ['.read' => 'auth != null', '$uid' => ['.write' => 'auth != null && auth.uid == $uid']],
    'rooms' => ['.read' => 'auth != null', '.indexOn' => ['public'], '$code' => [
        '.write' => "auth != null && ((!data.exists() && newData.child('host').val() == auth.uid) || data.child('host').val() == auth.uid || (!newData.exists() && data.child('created').val() < now - 3600000))",
        'status' => ['.write' => "auth != null && root.child('rooms/' + \$code + '/players/' + auth.uid).exists()"],
        'startAt' => ['.write' => "auth != null && root.child('rooms/' + \$code + '/players/' + auth.uid).exists()"],
        'deadline' => ['.write' => "auth != null && root.child('rooms/' + \$code + '/players/' + auth.uid).exists()"],
        'players' => ['$uid' => ['.write' => 'auth != null && auth.uid == $uid', '.validate' => "!newData.exists() || (newData.child('name').isString() && newData.child('name').val().length <= 20 && (!newData.child('p').exists() || (newData.child('p').isNumber() && newData.child('p').val() >= 0 && newData.child('p').val() <= 1)))"]],
    ]],
]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
?>
<style>
.agm{--b:var(--ax-brand,var(--c-primary,#0f6b4e));--f:var(--ax-fill,#f2f2f4);--h:var(--ax-hair,rgba(0,0,0,.08));--ez:cubic-bezier(.22,1,.36,1)}
.agm-hero{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.4rem}
.agm-hero h4{font-size:1.9rem;font-weight:700;letter-spacing:-.03em;margin:0}
.agm-thumbs{display:flex;margin-right:.9rem}.agm-thumbs img{width:46px;height:46px;object-fit:cover;border-radius:13px;border:2px solid var(--ax-surface,#fff);box-shadow:0 4px 10px -4px rgba(0,0,0,.35)}
.agm-thumbs img+img{margin-left:-12px}
.agm-seg{display:inline-flex;flex-wrap:nowrap;max-width:100%;overflow-x:auto;scrollbar-width:none;gap:2px;padding:3px;border-radius:12px;background:rgba(118,118,128,.12);margin-bottom:1.3rem}
.agm-seg a{flex:none;display:inline-flex;align-items:center;gap:.4rem;padding:.45rem .95rem;border-radius:9px;font-size:.88rem;font-weight:500;color:var(--ax-ink,#1d1d1f)!important;text-decoration:none;transition:background-color .25s var(--ez),box-shadow .25s var(--ez)}
.agm-seg a.active{background:var(--ax-surface,#fff);box-shadow:0 3px 8px rgba(0,0,0,.12),0 0 0 .5px rgba(0,0,0,.04);font-weight:600}
.agm .acard{border:0!important;border-radius:20px!important;box-shadow:0 1px 2px rgba(0,0,0,.04),0 10px 30px -18px rgba(0,0,0,.25)!important;overflow:hidden}
.agm .acard-head{border-bottom:1px solid var(--h)!important;padding:1rem 1.25rem!important;background:transparent!important}
.agm .acard-head h6{font-size:1rem;font-weight:600;letter-spacing:-.01em}
.agm .acard-head h6>i{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:8px;background:var(--b);color:#fff;font-size:.85rem}
.agm .acard-body{padding:1.25rem!important}
.agm .form-label{font-size:.8rem;font-weight:600;color:var(--ax-mute,#6e6e73);margin-bottom:.35rem}
.agm .form-control,.agm .input-group-text{background:var(--f)!important;border:0!important;border-radius:12px!important;min-height:44px;font-size:.95rem;transition:box-shadow .2s var(--ez),background-color .2s}
.agm .input-group>.form-control:not(:last-child),.agm .input-group>.input-group-text:not(:last-child){border-top-right-radius:0!important;border-bottom-right-radius:0!important}
.agm .input-group>:not(:first-child){border-top-left-radius:0!important;border-bottom-left-radius:0!important;margin-left:1px!important}
.agm .input-group>.btn{border-radius:0 12px 12px 0!important}
.agm .input-group-sm>.form-control,.agm .input-group-sm>.input-group-text,.agm .form-control-sm{min-height:38px}
.agm .form-control:focus{background:var(--ax-surface,#fff)!important;box-shadow:0 0 0 4px color-mix(in srgb,var(--b) 22%,transparent)!important}
.agm textarea.form-control{min-height:auto}
.agm .form-text{color:var(--ax-faint,#86868b);font-size:.8rem}
.agm .form-switch .form-check-input{width:2.6em;height:1.5em;margin-top:.05em;border:0;background-color:rgba(120,120,128,.24)}
.agm .form-switch .form-check-input:checked{background-color:#34c759}
.agm .form-switch{padding:.55rem 0 .55rem 3.2em;border-bottom:1px solid var(--h)}
.agm .form-switch:last-child{border-bottom:0}
.agm .btn{border-radius:980px!important;font-weight:500;padding-inline:1.1rem}
.agm .btn-sm{padding-inline:.85rem}
.agm-steps{counter-reset:s;list-style:none;padding:0;margin:0 0 1rem}
.agm-steps li{counter-increment:s;position:relative;padding:.55rem 0 .55rem 2.4rem;border-bottom:1px solid var(--h);font-size:.88rem}
.agm-steps li::before{content:counter(s);position:absolute;left:0;top:.5rem;width:26px;height:26px;border-radius:50%;background:var(--f);font-weight:600;font-size:.8rem;display:flex;align-items:center;justify-content:center}
.agm .table-admin thead th{font-size:.75rem;text-transform:uppercase;letter-spacing:.05em;color:var(--ax-mute,#6e6e73)}
.agm-save{position:sticky;bottom:1rem;z-index:5;display:flex;justify-content:flex-end;pointer-events:none}
.agm-save .btn{pointer-events:auto;box-shadow:0 10px 24px -10px var(--b)}
</style>
<div class="agm">
<div class="agm-hero">
  <div class="d-flex align-items-center"><div class="agm-thumbs"><?php foreach (['ikan', 'kuis', 'balap'] as $g): ?><img src="<?= asset('img/game/card-' . $g . '.webp') ?>" alt=""><?php endforeach; ?></div>
  <div><h4>Game Desa</h4><div class="text-muted small">Tangkap Ikan, Kuis Harian, dan Balap Ketik untuk warga.</div></div></div>
  <a class="btn btn-sm btn-outline-primary" href="<?= url('game') ?>" target="_blank"><i class="bi bi-box-arrow-up-right me-1"></i>Lihat halaman game</a>
</div>
<nav class="agm-seg" aria-label="Bagian Game Desa">
  <?php foreach ($tabs as $k => [$ic, $lb]): ?><a class="<?= $tab === $k ? 'active' : '' ?>" href="<?= url('admin/game?tab=' . $k) ?>" data-testid="game-tab-<?= $k ?>"><i class="bi <?= $ic ?>"></i><?= $lb ?></a><?php endforeach; ?>
</nav>

<?php if ($tab === 'pengaturan'): ?>
<form method="post" action="<?= url('admin/game/save') ?>" class="row g-3 pb-5" data-testid="game-settings-form">
  <?= csrf_field() ?>
  <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-stars me-2"></i>Soal otomatis (Gemini)</h6></div><div class="acard-body">
    <label class="form-label">Kunci API Gemini</label>
    <input class="form-control" type="password" name="gemini_key" autocomplete="off" placeholder="<?= GameStore::cfg('gemini_key') ? 'Sudah tersimpan — isi hanya untuk mengganti' : 'Tempel kunci dari Google AI Studio' ?>" data-testid="game-gemini-key">
    <div class="form-text">Buat gratis di <a href="https://aistudio.google.com/app/apikey" target="_blank" rel="noopener">aistudio.google.com/app/apikey</a>. Kunci disimpan di server, tidak tampil ke pengunjung. Pada versi gratis Google boleh memakai isi permintaan, karena itu yang dikirim hanya teks publik website.</div>
    <?php if (GameStore::cfg('gemini_key')): ?><div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_gemini_key" id="rmKey"><label class="form-check-label small" for="rmKey">Hapus kunci</label></div><?php endif; ?>
    <label class="form-label mt-3">Model</label>
    <div class="input-group"><input class="form-control" name="gemini_model" id="gmModel" list="gmModels" value="<?= e(GameStore::cfg('gemini_model', 'gemini-flash-latest')) ?>" data-testid="game-gemini-model"><button class="btn btn-outline-secondary" type="button" id="gmLoadModels">Muat daftar</button></div>
    <datalist id="gmModels"></datalist>
    <div class="form-text">Bawaan <code>gemini-flash-latest</code>. Jika model ini sibuk atau tidak tersedia, sistem otomatis mencoba <code>gemini-flash-lite-latest</code> lalu <code>gemini-3.1-flash-lite</code>.</div>
    <label class="form-label mt-3">Bahan soal yang boleh dipakai AI</label>
    <?php foreach ($sources as $k => $lb): ?><div class="form-check"><input class="form-check-input" type="checkbox" name="ai_sources[]" value="<?= $k ?>" id="src<?= $k ?>" <?= in_array($k, $selSrc, true) ? 'checked' : '' ?>><label class="form-check-label" for="src<?= $k ?>"><?= e($lb) ?></label></div><?php endforeach; ?>
  </div></div></div>
  <div class="col-lg-6"><div class="acard h-100"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-sliders me-2"></i>Permainan & tampilan</h6></div><div class="acard-body row g-2">
    <div class="col-4"><label class="form-label small">Durasi ikan (detik)</label><input class="form-control" type="number" min="20" max="120" name="ikan_duration" value="<?= e(GameStore::cfg('ikan_duration', '45')) ?>"></div>
    <div class="col-4"><label class="form-label small">Jumlah soal</label><input class="form-control" type="number" min="5" max="15" name="kuis_count" value="<?= e(GameStore::cfg('kuis_count', '10')) ?>"></div>
    <div class="col-4"><label class="form-label small">Waktu/soal (detik)</label><input class="form-control" type="number" min="8" max="60" name="kuis_time" value="<?= e(GameStore::cfg('kuis_time', '15')) ?>"></div>
    <div class="col-12 mt-2"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="show_menu" id="gMenu" <?= $menuOn ? 'checked' : '' ?>><label class="form-check-label" for="gMenu">Tampilkan "Game Desa" di menu utama</label></div>
    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="show_home" id="gHome" <?= GameStore::cfg('show_home', '1') === '1' ? 'checked' : '' ?>><label class="form-check-label" for="gHome">Tampilkan bagian game di beranda</label></div></div>
    <div class="col-12"><label class="form-label small">Nama yang dilarang (satu per baris)</label><textarea class="form-control" name="banned_names" rows="3"><?= e(GameStore::cfg('banned_names')) ?></textarea></div>
  </div></div></div>
  <div class="col-12"><div class="acard"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-broadcast me-2"></i>Balap Ketik online (Firebase) <?= $fbOn ? '<span class="badge text-bg-success ms-1">Aktif</span>' : '<span class="badge text-bg-secondary ms-1">Belum aktif</span>' ?></h6></div><div class="acard-body">
    <ol class="agm-steps">
      <li>Buka <a href="https://console.firebase.google.com" target="_blank" rel="noopener">console.firebase.google.com</a> → <b>Tambah proyek</b> (paket gratis Spark).</li>
      <li>Menu <b>Build → Authentication → Sign-in method</b> → aktifkan <b>Anonymous</b>.</li>
      <li>Menu <b>Build → Realtime Database → Create database</b> (lokasi Singapore), mode terkunci. Buka tab <b>Rules</b>, ganti seluruh isi dengan aturan di bawah, lalu <b>Publish</b>.</li>
      <li><b>Project settings → Your apps → Web (&lt;/&gt;)</b> → daftarkan aplikasi, salin objek <code>firebaseConfig</code> (harus memuat <code>databaseURL</code>) dan tempel di kotak ini.</li>
      <li><b>Authentication → Settings → Authorized domains</b> → tambahkan domain website desa.</li>
    </ol>
    <label class="form-label">Konfigurasi web Firebase</label>
    <textarea class="form-control font-monospace small" name="firebase_config" rows="5" placeholder="{ apiKey: &quot;...&quot;, authDomain: &quot;...&quot;, databaseURL: &quot;https://...firebasedatabase.app&quot;, projectId: &quot;...&quot;, appId: &quot;...&quot; }" data-testid="game-firebase-config"><?= e($fbOn ? GameStore::cfg('firebase_config') : '') ?></textarea>
    <?php if ($fbOn): ?><div class="form-check mt-1"><input class="form-check-input" type="checkbox" name="remove_firebase" id="rmFb"><label class="form-check-label small" for="rmFb">Nonaktifkan mode online (kosongkan kotak di atas lalu centang ini)</label></div><?php endif; ?>
    <div class="form-text">Konfigurasi web ini memang boleh terlihat di browser; keamanan dijaga oleh aturan di bawah. Kunci akun layanan (service account) <b>tidak diperlukan</b>: hasil balapan diperiksa ulang oleh server website sendiri.</div>
    <label class="form-label mt-3">Aturan keamanan Realtime Database (salin semua)</label>
    <textarea class="form-control font-monospace small" rows="8" readonly onclick="this.select()" data-testid="game-firebase-rules"><?= e($rules) ?></textarea>
  </div></div></div>
  <div class="col-12 agm-save"><button class="btn btn-primary btn-lg" data-testid="game-settings-save"><i class="bi bi-check-lg me-1"></i>Simpan Pengaturan</button></div>
</form>
<script>
document.getElementById('gmLoadModels').onclick = function () {
  var b = this; b.disabled = true; b.textContent = 'Memuat…';
  fetch('<?= url('admin/game/models') ?>', {credentials: 'same-origin'}).then(function (r) { return r.json(); }).then(function (d) {
    var dl = document.getElementById('gmModels'); dl.innerHTML = (d.models || []).map(function (m) { return '<option value="' + m + '">'; }).join('');
    b.textContent = (d.models || []).length ? d.models.length + ' model' : 'Simpan kunci dulu'; b.disabled = false;
  }).catch(function () { b.textContent = 'Gagal'; b.disabled = false; });
};
</script>

<?php elseif ($tab === 'soal'): ?>
<div class="acard mb-3"><div class="acard-body d-flex flex-wrap justify-content-between align-items-center gap-2">
  <div><b>Soal kuis <?= e(date('d/m/Y', strtotime(GameStore::today()))) ?></b> <?php if ($quiz): ?><span class="badge <?= $quiz['source'] === 'gemini' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= $quiz['source'] === 'gemini' ? 'Dibuat Gemini' : 'Dari bank cadangan' ?></span><?php else: ?><span class="text-muted small">Belum dibuat — otomatis dibuat saat pengunjung pertama membuka kuis, atau tekan Buat sekarang.</span><?php endif; ?></div>
  <form method="post" action="<?= url('admin/game/regen') ?>" onsubmit="return confirm('Buat ulang soal hari ini? Pemain yang sudah main tetap tercatat.')"><?= csrf_field() ?><button class="btn btn-primary btn-sm" data-testid="game-regen"><i class="bi bi-arrow-repeat me-1"></i><?= $quiz ? 'Buat ulang' : 'Buat sekarang' ?></button></form>
</div></div>
<?php foreach ($quiz['soal'] ?? [] as $i => $q): ?>
<form method="post" action="<?= url('admin/game/soal') ?>" class="acard mb-2"><div class="acard-body">
  <?= csrf_field() ?><input type="hidden" name="i" value="<?= $i ?>">
  <div class="d-flex gap-2 mb-2"><b><?= $i + 1 ?>.</b><input class="form-control" name="q" value="<?= e($q['q']) ?>"><?php if (($q['tag'] ?? '') === 'umum'): ?><span class="badge text-bg-info align-self-center">umum</span><?php endif; ?></div>
  <div class="row g-2"><?php foreach ($q['o'] as $j => $o): ?><div class="col-md-6"><div class="input-group input-group-sm"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="a" value="<?= $j ?>" <?= (int) $q['a'] === $j ? 'checked' : '' ?> title="Jawaban benar"></span><input class="form-control" name="o[]" value="<?= e($o) ?>"></div></div><?php endforeach; ?></div>
  <input class="form-control form-control-sm mt-2" name="x" value="<?= e($q['x']) ?>" placeholder="Penjelasan">
  <div class="mt-2 d-flex gap-2"><button class="btn btn-sm btn-outline-primary" name="do" value="simpan">Simpan</button><button class="btn btn-sm btn-outline-danger" name="do" value="hapus" onclick="return confirm('Hapus soal ini?')">Hapus</button></div>
</div></form>
<?php endforeach; ?>
<div class="acard mt-3"><div class="acard-body small"><b>Teks balapan harian:</b> <?= $text && json_decode($text['content'], true) ? e(json_decode($text['content'], true)) : '<span class="text-muted">belum dibuat / memakai bank teks</span>' ?></div></div>

<?php elseif ($tab === 'bank'): ?>
<div class="row g-3">
  <div class="col-lg-6"><form method="post" action="<?= url('admin/game/bank') ?>" class="acard"><div class="acard-head"><h6 class="mb-0">Tambah soal cadangan</h6></div><div class="acard-body">
    <?= csrf_field() ?><input type="hidden" name="do" value="soal">
    <input class="form-control mb-2" name="q" placeholder="Pertanyaan" required>
    <?php for ($j = 0; $j < 4; $j++): ?><div class="input-group input-group-sm mb-1"><span class="input-group-text"><input class="form-check-input mt-0" type="radio" name="a" value="<?= $j ?>" <?= $j === 0 ? 'checked' : '' ?>></span><input class="form-control" name="o[]" placeholder="Pilihan <?= 'ABCD'[$j] ?>" required></div><?php endfor; ?>
    <input class="form-control form-control-sm mt-2" name="x" placeholder="Penjelasan singkat">
    <div class="form-text">Tandai bulatan pada jawaban yang benar.</div>
    <button class="btn btn-primary btn-sm mt-2">Tambah soal</button>
  </div></form></div>
  <div class="col-lg-6"><form method="post" action="<?= url('admin/game/bank') ?>" class="acard"><div class="acard-head"><h6 class="mb-0">Tambah teks balapan</h6></div><div class="acard-body">
    <?= csrf_field() ?><input type="hidden" name="do" value="teks">
    <textarea class="form-control" name="teks" rows="5" placeholder="Pantun, peribahasa, atau cerita desa 25–45 kata" required></textarea>
    <button class="btn btn-primary btn-sm mt-2">Tambah teks</button>
  </div></form></div>
</div>
<div class="acard mt-3"><div class="table-responsive"><table class="table table-admin mb-0 small"><thead><tr><th>Jenis</th><th>Isi</th><th>Status</th><th></th></tr></thead><tbody>
<?php foreach ($bank as $b): $c = $b['kind'] === 'soal' ? json_decode($b['content'], true) : null; ?>
<tr><td><?= $b['kind'] === 'soal' ? 'Soal' : 'Teks' ?></td><td><?= e($c ? $c['q'] . ' → ' . ($c['o'][$c['a']] ?? '') : mb_strimwidth($b['content'], 0, 140, '…')) ?></td><td><?= $b['active'] ? '<span class="badge text-bg-success">Aktif</span>' : '<span class="badge text-bg-secondary">Nonaktif</span>' ?></td>
<td class="text-nowrap"><form method="post" action="<?= url('admin/game/bank') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $b['id'] ?>"><button class="btn btn-sm btn-outline-secondary" name="do" value="toggle">Aktif/Nonaktif</button> <button class="btn btn-sm btn-outline-danger" name="do" value="hapus" onclick="return confirm('Hapus?')"><i class="bi bi-trash"></i></button></form></td></tr>
<?php endforeach; ?>
</tbody></table></div></div>

<?php else: ?>
<nav class="agm-seg"><?php foreach (GameStore::GAMES as $g => $gn): ?><a class="<?= $game === $g ? 'active' : '' ?>" href="<?= url('admin/game?tab=pemain&game=' . $g) ?>" data-testid="game-filter-<?= $g ?>"><?= e($gn) ?></a><?php endforeach; ?></nav>
<div class="acard mb-3"><div class="table-responsive"><table class="table table-admin mb-0 small"><thead><tr><th>#</th><th>Nama</th><th>Skor terbaik</th><th>Main</th><?= $game === 'balap' ? '<th>WPM</th><th>Menang</th>' : '' ?><th>Terakhir</th><th></th></tr></thead><tbody>
<?php foreach ($players as $i => $p): ?>
<tr class="<?= $p['hidden'] ? 'opacity-50' : '' ?>"><td><?= $i + 1 ?></td><td><?= e($p['nickname']) ?></td><td><?= number_format((int) $p['score'], 0, ',', '.') ?></td><td><?= (int) $p['plays'] ?></td><?= $game === 'balap' ? '<td>' . (int) $p['best_wpm'] . '</td><td>' . (int) $p['wins'] . '</td>' : '' ?><td><?= e(date('d/m H:i', strtotime($p['updated_at']))) ?></td>
<td><form method="post" action="<?= url('admin/game/pemain') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>"><input type="hidden" name="game" value="<?= e($game) ?>"><button class="btn btn-sm <?= $p['hidden'] ? 'btn-outline-success' : 'btn-outline-danger' ?>"><?= $p['hidden'] ? 'Tampilkan' : 'Sembunyikan' ?></button></form></td></tr>
<?php endforeach; ?>
<?php if (!$players): ?><tr><td colspan="8" class="text-muted p-3">Belum ada pemain bulan ini.</td></tr><?php endif; ?>
</tbody></table></div></div>
<div class="acard"><div class="acard-head"><h6 class="mb-0"><i class="bi bi-trophy me-2"></i>Galeri Juara</h6></div><div class="acard-body small">
<?php foreach ($champions as $m => $gs): ?><div class="mb-2"><b><?= e($m) ?>:</b> <?php foreach ($gs as $g => $list): ?><?= e(GameStore::GAMES[$g] ?? $g) ?> — <?= e(implode(', ', array_map(fn($c) => $c['rank_no'] . '. ' . $c['nickname'] . ' (' . $c['score'] . ')', $list))) ?>; <?php endforeach; ?></div><?php endforeach; ?>
<?php if (!$champions): ?><span class="text-muted">Juara tersimpan otomatis setiap awal bulan.</span><?php endif; ?>
</div></div>
<?php endif; ?>
</div>
