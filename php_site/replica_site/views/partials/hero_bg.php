<?php
$blankGif = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
$bgSets = ['desktop' => ['(min-width:768px)', '(max-width:767.98px)', 'max(100vw, 160vh)'], 'mobile' => ['(max-width:767.98px)', '(min-width:768px)', 'max(100vw, 66vh)']];
?>
<div class="hx-bg" data-testid="hero-bg">
  <?php foreach ($bgSets as $dev => [$media, $notMedia, $sizes]): $bg = Imersif::heroBg($dev); ?>
  <?php if ($bg['type'] === 'video'): ?>
  <video class="hx-bg-media hx-bg-<?= $dev ?>" muted loop playsinline webkit-playsinline disablepictureinpicture preload="none" tabindex="-1" aria-hidden="true"
    data-src="<?= e($bg['src']) ?>" data-media="<?= e($media) ?>" poster="<?= e($bg['poster']) ?>" data-testid="hero-bg-video-<?= $dev ?>"></video>
  <?php else: ?>
  <picture class="hx-bg-media hx-bg-<?= $dev ?>" data-testid="hero-bg-photo-<?= $dev ?>">
    <source media="<?= e($notMedia) ?>" srcset="<?= $blankGif ?>">
    <img src="<?= e($bg['src']) ?>"<?= $bg['srcset'] ? ' srcset="' . e($bg['srcset']) . '" sizes="' . $sizes . '"' : '' ?> alt="" decoding="async" fetchpriority="high">
  </picture>
  <?php endif; endforeach; ?>
</div>
