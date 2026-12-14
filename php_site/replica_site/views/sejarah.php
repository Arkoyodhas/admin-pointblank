<?php $phTitle = 'Sejarah ' . setting('village_name'); include BASE_PATH . '/views/partials/page_header.php'; ?>
<section class="section gt-wrap" data-testid="sejarah-page">
  <div class="container">
    <?php if ($intro && trim(strip_tags((string) $intro['content'])) !== ''): ?>
    <div class="gt-intro" data-gt-reveal>
      <span class="gt-eyebrow">Asal-usul</span>
      <div class="content-html"><?= $intro['content'] ?></div>
    </div>
    <?php endif; ?>
    <?php if ($periods): ?>
    <div class="gt-timeline" id="gtTimeline" data-testid="sejarah-timeline">
      <div class="gt-rail" aria-hidden="true"><span class="gt-rail-fill"></span></div>
      <?php foreach ($periods as $i => $p): ?>
      <article class="gt-item<?= $i % 2 ? ' is-alt' : '' ?>" data-gt-reveal data-testid="sejarah-period-<?= (int) $p['id'] ?>">
        <div class="gt-year"><span><?= e($p['year_label']) ?></span></div>
        <div class="gt-card" data-gt-open role="button" tabindex="0" aria-haspopup="dialog" aria-label="Lihat detail: <?= e($p['title']) ?>" data-testid="sejarah-open-<?= (int) $p['id'] ?>">
          <div class="gt-media">
            <?php if ($p['media_type'] === 'video' && $p['video']): ?>
            <video muted loop playsinline preload="none" data-src="<?= e(upload_url($p['video'])) ?>" aria-label="<?= e($p['title']) ?>"></video>
            <?php elseif ($p['image']): ?>
            <img src="<?= e(upload_url($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy" decoding="async">
            <?php else: ?>
            <div class="gt-noimg"><i class="bi bi-hourglass-split"></i></div>
            <?php endif; ?>
          </div>
          <div class="gt-text">
            <h2><?= e($p['title']) ?></h2>
            <?php if ($p['story']): ?><p><?= nl2br(e($p['story'])) ?></p><?php endif; ?>
            <span class="gt-more" aria-hidden="true">Lihat detail <i class="bi bi-arrows-angle-expand"></i></span>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php elseif (!$intro): ?>
    <p class="text-muted">Sejarah desa sedang disusun.</p>
    <?php endif; ?>
  </div>
</section>
