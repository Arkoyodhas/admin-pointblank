<?php $phTitle = 'Galeri Juara'; include BASE_PATH . '/views/partials/page_header.php'; include __DIR__ . '/_common.php';
$monthName = fn(string $m) => ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'][substr($m, 5, 2)] . ' ' . substr($m, 0, 4);
$medals = [1 => 'gold', 2 => 'silver', 3 => 'bronze'];
?>
<section class="section gm-scope" data-testid="game-champions">
  <div class="container">
    <p class="text-muted">Juara 1–3 setiap bulan dari Game Desa <?= e(setting('village_name')) ?>. <a href="<?= url('game') ?>">Kembali ke Game Desa</a></p>
    <?php if (!$champions): ?><div class="gm-panel text-center text-muted">Galeri Juara akan terisi setelah bulan pertama berakhir. Ayo main dan jadi juara pertama!</div><?php endif; ?>
    <?php foreach ($champions as $month => $games): ?>
    <h2 class="gm-month mt-4 mb-3"><i class="bi bi-calendar3"></i><?= e($monthName($month)) ?></h2>
    <div class="row g-3">
      <?php foreach (GameStore::GAMES as $g => $gname): ?>
      <div class="col-md-4"><div class="gm-panel h-100">
        <div class="gm-champ-head"><img src="<?= asset('img/game/card-' . $g . '.webp') ?>" alt="" width="52" height="40" loading="lazy"><h3 class="h6 fw-bold mb-0"><?= e($gname) ?></h3></div>
        <?php foreach ($games[$g] ?? [] as $c): ?><div class="gm-row"><span class="gm-medal gm-<?= $medals[$c['rank_no']] ?>"><?= (int) $c['rank_no'] ?></span><span class="flex-grow-1"><?= e($c['nickname']) ?></span><b><?= number_format((int) $c['score'], 0, ',', '.') ?></b></div><?php endforeach; ?>
        <?php if (empty($games[$g])): ?><div class="small text-muted">Tidak ada pemain.</div><?php endif; ?>
      </div></div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
</section>
