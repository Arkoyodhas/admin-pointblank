<?php /* butuh: $phTitle, opsional $phCrumb, $phDesc, $phMood */ ?>
<?php ob_start(); include BASE_PATH . '/views/partials/ph_scene.php'; $phSceneHtml = ob_get_clean(); ?>
<header class="page-header ph" data-mood="<?= e($phMood) ?>" data-testid="page-header">
  <?= $phSceneHtml ?>
  <div class="container ph-copy">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb ph-crumb mb-0">
        <li class="breadcrumb-item"><a href="<?= url('') ?>" data-testid="page-header-home-link">Beranda</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= e($phCrumb ?? $phTitle) ?></li>
      </ol>
    </nav>
    <h1 class="ph-title" data-testid="page-header-title"><?= e($phTitle) ?></h1>
    <?php if (!empty($phDesc)): ?><p class="ph-desc" data-testid="page-header-desc"><?= e($phDesc) ?></p><?php endif; ?>
  </div>
</header>
<?php unset($phMood); ?>
