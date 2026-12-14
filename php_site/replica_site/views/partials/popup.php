<?php $pp = Imersif::popup(!empty($isHome)); if ($pp): ?>
<div class="gp" id="gPopup" hidden data-lenis-prevent role="dialog" aria-modal="true" aria-labelledby="gpTitle0" data-freq="<?= e($pp['freq']) ?>" data-sig="<?= e($pp['sig']) ?>" data-testid="popup-announcement">
  <div class="gp-card">
    <button type="button" class="gp-close" aria-label="Tutup pengumuman" data-testid="popup-close"><i class="bi bi-x-lg"></i></button>
    <div class="gp-track">
      <?php foreach ($pp['slides'] as $i => $s): $link = trim((string) $s['link_url']); if ($link !== '' && !preg_match('~^https?://~i', $link)) $link = url(ltrim($link, '/'));
        $hasVideo = $s['media_type'] === 'video' && !empty($s['video']); $hasImg = !$hasVideo && !empty($s['image']); ?>
      <article class="gp-slide<?= $i === 0 ? ' is-on' : '' ?><?= $hasVideo || $hasImg ? '' : ' no-media' ?>" data-testid="popup-slide-<?= $i ?>">
        <?php if ($hasVideo || $hasImg): ?>
        <div class="gp-media">
          <?php if ($hasVideo): ?>
          <video muted loop playsinline preload="none" data-src="<?= e(upload_url($s['video'])) ?>"></video>
          <?php else: ?>
          <img src="<?= e(upload_url($s['image'])) ?>" alt="" loading="lazy" decoding="async">
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="gp-body">
          <h2 class="gp-title" id="gpTitle<?= $i ?>"><?= e($s['title']) ?></h2>
          <?php if ($s['body']): ?><p><?= nl2br(e($s['body'])) ?></p><?php endif; ?>
          <?php if ($link !== ''): ?><a class="gp-btn" href="<?= e($link) ?>" data-testid="popup-link-<?= $i ?>"><?= e($s['link_label'] ?: 'Selengkapnya') ?> <i class="bi bi-arrow-right"></i></a><?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if (count($pp['slides']) > 1): ?>
    <div class="gp-nav">
      <button type="button" class="gp-arrow" data-dir="-1" aria-label="Slide sebelumnya"><i class="bi bi-chevron-left"></i></button>
      <div class="gp-dots"><?php foreach ($pp['slides'] as $i => $_): ?><button type="button" class="gp-dot<?= $i === 0 ? ' is-on' : '' ?>" data-i="<?= $i ?>" aria-label="Slide <?= $i + 1 ?>"></button><?php endforeach; ?></div>
      <button type="button" class="gp-arrow" data-dir="1" aria-label="Slide berikutnya" data-testid="popup-next"><i class="bi bi-chevron-right"></i></button>
    </div>
    <?php endif; ?>
  </div>
</div>
<?php endif; ?>
