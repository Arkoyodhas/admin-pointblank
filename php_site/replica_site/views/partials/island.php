<?php
if (IslandController::enabled() && (setting('di_scope', 'all') === 'all' || !empty($isHome))):
$di = IslandController::config();
if ($di['tabs']):
$diLogo = setting('logo') ? upload_url(setting('logo')) : '';
$diKades = setting('kepala_desa_nama');
$diKades = str_contains($diKades, ',') ? $diKades : title_case_id($diKades);
$diOfficials = feature_enabled('village_profile') ? Cache::remember('island-officials:v' . Cache::version('public'), 300,
    static fn(): array => db_all("SELECT id, nama, jabatan FROM village_officials WHERE deleted_at IS NULL AND is_active=1 ORDER BY sort_order ASC LIMIT 12")) : [];
$diMenus = [];
foreach (cached_menus('main') as $m) {
    if (!empty($m['parent_id']) || !feature_public_path_enabled((string) ($m['url'] ?? ''))) continue;
    $diMenus[] = ['title' => $m['title'], 'url' => str_starts_with((string) $m['url'], 'http') ? $m['url'] : url($m['url']), 'icon' => $m['icon'] ?: 'bi-link-45deg'];
    if (count($diMenus) >= 12) break;
}
$di['links'] = $diMenus;
$di['logo'] = $diLogo;
$di['saved'] = [];
if (setting('sambutan')) $di['saved'][] = ['key' => 'sambutan', 'label' => 'Sambutan Kepala Desa', 'icon' => 'bi-person-badge-fill'];
if ($diOfficials) $di['saved'][] = ['key' => 'perangkat', 'label' => 'Perangkat Desa', 'icon' => 'bi-people-fill'];
?>
<div class="di<?= $di['absorbFeedback'] || !$di['feedback'] ? '' : ' beside-fb' ?>" id="dIsland" data-testid="dynamic-island">
  <div class="di-panel" id="diPanel" role="dialog" aria-modal="false" aria-labelledby="diTitle" data-lenis-prevent data-testid="island-panel">
    <nav class="di-side" role="tablist" aria-label="Menu island">
      <span class="di-ink" aria-hidden="true"></span>
      <div class="di-side-head"><span class="di-side-logo"><?php if ($diLogo): ?><img src="<?= e($diLogo) ?>" alt="" width="28" height="28"><?php else: ?><i class="bi bi-buildings"></i><?php endif; ?></span><span><b><?= e(setting('village_name')) ?></b><small>Menu cepat desa</small></span></div>
      <?php foreach ($di['tabs'] as $t): ?>
      <button type="button" class="di-tab" role="tab" data-tab="<?= e($t['key']) ?>" data-testid="island-tab-<?= e($t['key']) ?>"><i class="bi <?= e($t['icon']) ?>"></i><span><?= e($t['label']) ?></span><em class="di-tab-badge" hidden></em></button>
      <?php endforeach; ?>
    </nav>
    <section class="di-main">
      <header class="di-main-head"><div><h3 id="diTitle" data-testid="island-title"></h3><p id="diSub"></p></div><button type="button" class="di-close" id="diClose" aria-label="Tutup island" data-testid="island-close"><i class="bi bi-x-lg"></i></button></header>
      <div class="di-body" id="diBody" data-testid="island-body"></div>
    </section>
  </div>
  <button type="button" class="di-handle" id="diHandle" aria-label="Tampilkan menu desa" data-testid="island-handle"><span></span></button>
  <button type="button" class="di-pill" id="diPill" aria-expanded="false" aria-controls="diPanel" aria-label="Buka menu desa" data-testid="island-pill">
    <span class="di-idle" id="diIdle">
      <span class="di-dot" id="diDot"><?php if ($diLogo): ?><img src="<?= e($diLogo) ?>" alt="" width="26" height="26"><?php else: ?><i class="bi bi-stars"></i><?php endif; ?></span>
      <span class="di-time" id="diTime" data-testid="island-time">--:--</span>
      <span class="di-info" id="diInfo" data-testid="island-info"></span>
      <span class="di-badge" id="diBadge" hidden data-testid="island-badge">0</span>
    </span>
    <span class="di-act" id="diAct" hidden data-testid="island-hud"></span>
  </button>
</div>
<?php if (setting('sambutan')): ?>
<template id="diTplSambutan">
  <article class="di-saved-sambutan">
    <div class="di-ss-photo"><?php if (setting('kepala_desa_foto')): ?><img src="<?= e(upload_url(setting('kepala_desa_foto'))) ?>" alt="Kepala Desa" loading="lazy"><?php else: ?><i class="bi bi-person"></i><?php endif; ?></div>
    <div class="di-ss-text"><?= nl2br(e(setting('sambutan'))) ?></div>
    <div class="di-ss-sign"><b><?= e($diKades) ?></b><span>Kepala <?= e(setting('village_name')) ?></span></div>
  </article>
</template>
<?php endif; ?>
<?php if ($diOfficials): ?>
<template id="diTplPerangkat">
  <div class="di-saved-perangkat">
    <?php foreach ($diOfficials as $o): ?>
    <div class="di-off"><span class="di-off-ph" style="background-image:url('<?= e(url('media/foto/' . $o['id'])) ?>')"></span><b><?= e($o['nama']) ?></b><small><?= e($o['jabatan']) ?></small></div>
    <?php endforeach; ?>
  </div>
</template>
<?php endif; ?>
<script>window.DESA_ISLAND = <?= json_encode($di, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;document.body.classList.add('di-on');<?php if ($di['absorbFeedback']): ?>document.body.classList.add('di-absorb-fb');<?php endif; ?></script>
<script src="<?= asset('js/island.js') ?>" defer></script>
<?php endif; endif; ?>
