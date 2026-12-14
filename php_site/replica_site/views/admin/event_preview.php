<div class="col-12">
  <div class="alert alert-warning py-2 small d-flex align-items-center justify-content-between flex-wrap gap-2">
    <span><i class="bi bi-magic me-1"></i>Lihat pratinjau efek sebelum dipublikasikan ke halaman publik.</span>
    <button type="button" class="btn btn-sm btn-warning" id="previewEffectBtn" data-testid="preview-effect-btn"><i class="bi bi-play-circle me-1"></i>Preview Efek</button>
  </div>
  <div class="d-flex flex-wrap gap-2 align-items-center small mb-2" data-testid="event-presets">
    <span class="text-muted me-1"><i class="bi bi-lightning-charge"></i> Preset cepat:</span>
    <?php foreach ([
      'hut' => ['HUT RI', 'hut-ri', 'fireworks', '#e63946,#ffffff', 'Dirgahayu Republik Indonesia!', '#c1121f'],
      'raya' => ['Hari Raya', 'hari-raya', 'lantern', '#f4c542,#2a9d8f', 'Selamat Hari Raya, mohon maaf lahir dan batin', '#2a9d8f'],
      'baru' => ['Tahun Baru', 'tahun-baru', 'ribbon', '#ffd166,#06d6a0,#118ab2', 'Selamat Tahun Baru!', '#118ab2'],
      'desa' => ['Hari Jadi Desa', 'hari-jadi-desa', 'petals', '#ff8fab,#ffc2d1,#fb6f92', 'Selamat Hari Jadi Desa!', '#fb6f92'],
      'acara' => ['Acara Khusus', 'custom', 'aurora', '#80ffdb,#5390d9,#7400b8', 'Selamat datang di acara desa', ''],
    ] as $k => $p): ?>
      <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill event-preset" data-p='<?= e(json_encode(['event_type' => $p[1], 'effect_type' => $p[2], 'color_scheme' => $p[3], 'message' => $p[4], 'theme_color' => $p[5], 'event_name' => $p[0]])) ?>' data-testid="event-preset-<?= $k ?>"><?= e($p[0]) ?></button>
    <?php endforeach; ?>
  </div>
</div>
<script>
document.querySelectorAll('.event-preset').forEach(function (b) {
  b.addEventListener('click', function () {
    var p = JSON.parse(b.dataset.p), form = b.closest('form');
    Object.keys(p).forEach(function (k) {
      var el = form.querySelector('[name="' + k + '"]');
      if (!el || (k === 'event_name' && el.value.trim())) return;
      if (k === 'theme_color' && !p[k]) return;
      el.value = p[k]; el.dispatchEvent(new Event('change', { bubbles: true }));
    });
  });
});
</script>
