<?php
$glMode = setting('splash_mode', '') ?: (setting('loader_enabled', '0') === '1' ? 'all' : 'off');
if ($glMode !== 'off'):
$glLogo = setting('splash_logo') ?: setting('logo');
$glSize = max(56, min(220, (int) setting('splash_logo_size', '96')));
$glTitle = setting('splash_title', '') ?: setting('village_name');
$glHint = setting('splash_hint', 'Ketuk untuk masuk');
$glBg = setting('splash_bg', '');
$glStyle = '--gl-size:' . $glSize . 'px' . (preg_match('/^#[0-9a-f]{6}$/i', $glBg) ? ';background:' . $glBg : '');
?>
<div id="gLoader" class="gl" data-mode="<?= e($glMode) ?>" style="<?= e($glStyle) ?>" role="status" aria-live="polite" aria-label="Memuat website <?= e(setting('village_name')) ?>" data-testid="genshin-loader">
  <span class="gl-aura" aria-hidden="true"></span>
  <div class="gl-core">
    <?php if ($glLogo): ?><img class="gl-logo" src="<?= e(upload_url($glLogo)) ?>" alt="" width="<?= $glSize ?>" height="<?= $glSize ?>" decoding="async" fetchpriority="high" data-testid="splash-logo"><?php endif; ?>
    <div class="gl-name" data-testid="splash-title"><?= e($glTitle) ?></div>
    <div class="gl-icons" aria-hidden="true">
      <?php foreach ([
        '<path d="M2 20 9 7l4 7 2-3 7 9z"/>',
        '<path d="M12 21V9m0 0c0-3 2-5 5-6-1 3-2 5-5 6Zm0 4c0-3-2-5-5-6 1 3 2 5 5 6Zm0 4c0-2 2-4 4-4"/>',
        '<path d="M12 3s6 7 6 11a6 6 0 0 1-12 0c0-4 6-11 6-11Z"/>',
        '<path d="M5 19C5 9 11 4 20 4c0 9-5 15-15 15Zm0 0 8-8"/>',
        '<circle cx="12" cy="12" r="4"/><path d="M12 2v3m0 14v3M2 12h3m14 0h3M5 5l2 2m10 10 2 2m0-14-2 2M7 17l-2 2"/>',
      ] as $gi => $svg): ?>
      <span class="gl-ic" style="--i:<?= $gi ?>"><svg viewBox="0 0 24 24"><?= $svg ?></svg></span>
      <?php endforeach; ?>
    </div>
    <?php if ($glHint !== ''): ?><div class="gl-hint"><?= e($glHint) ?></div><?php endif; ?>
  </div>
</div>
<script>
(function () {
  var l = document.getElementById('gLoader');
  var app = (window.matchMedia && matchMedia('(display-mode: standalone)').matches) || navigator.standalone === true;
  if (l.getAttribute('data-mode') === 'app' && !app) { l.remove(); window.DESA_LOADED = 1; return; }
  try { if (sessionStorage.getItem('desa_gl')) { l.remove(); window.DESA_LOADED = 1; return; } sessionStorage.setItem('desa_gl', '1'); } catch (e) {}
  document.documentElement.classList.add('gl-lock');
  var ic = l.querySelectorAll('.gl-ic'), t0 = Date.now(), loaded = false, done = false, p = 0;
  addEventListener('load', function () { loaded = true; });
  function finish() {
    if (done) return; done = true;
    for (var i = 0; i < ic.length; i++) ic[i].classList.add('is-on');
    l.classList.add('is-done'); document.documentElement.classList.remove('gl-lock');
    setTimeout(function () { l.remove(); window.DESA_LOADED = 1; dispatchEvent(new Event('desa:loaded')); }, 850);
  }
  (function tick() {
    if (done) return;
    var t = Date.now() - t0;
    p = Math.max(p, Math.min(loaded ? 1 : 0.85, t / (loaded ? 1100 : 3200)));
    if (t > 4000) p = 1;
    var k = Math.round(p * ic.length);
    for (var i = 0; i < ic.length; i++) ic[i].classList.toggle('is-on', i < k);
    if (p >= 1 && t > 1100) { setTimeout(finish, 280); return; }
    setTimeout(tick, 120);
  })();
  l.addEventListener('click', finish);
})();
</script>
<?php endif; ?>
