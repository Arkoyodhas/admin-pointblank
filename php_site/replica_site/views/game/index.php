<?php $phTitle = 'Game Desa'; include BASE_PATH . '/views/partials/page_header.php'; include __DIR__ . '/_common.php';
$cards = [
    'ikan' => ['bi-water', 'Tangkap ikan sebanyak-banyaknya di kolam desa dalam 45 detik. Ikan emas bernilai 50 poin!', 'ikan'],
    'kuis' => ['bi-patch-question-fill', '10 soal baru setiap hari tentang ' . setting('village_name') . '. Jawab cepat untuk bonus poin.', 'kuis'],
    'balap' => ['bi-keyboard-fill', 'Balapan mengetik online dengan sepeda ontel, becak, sampai delman. Undang teman lewat kode ruangan.', 'balap'],
];
$online = GameStore::onlineEnabled();
?>
<section class="section gm-scope gm-hub" data-testid="game-hub">
  <div class="container">
    <div class="gm-hub-grid">
      <?php $i = 0; $badges = ['ikan' => 'Ketangkasan', 'kuis' => 'Soal baru tiap hari', 'balap' => 'Multipemain']; foreach ($cards as $g => [$icon, $desc, $slug]): $b = $boards[$g]; $top = $b['top'][0] ?? null; ?>
        <article class="gm-card gm-card-<?= $g ?>" style="--i:<?= $i++ ?>" data-testid="game-card-<?= $g ?>">
          <a class="gm-card-img" href="<?= url('game/' . $slug) ?>" tabindex="-1" aria-hidden="true">
            <img src="<?= asset('img/game/card-' . $g . '.webp') ?>" alt="" width="960" height="640" loading="lazy">
            <span class="gm-card-badge"><i class="bi <?= $icon ?>"></i><?= e($badges[$g]) ?></span>
            <?php if ($g === 'balap'): ?><span class="gm-card-live" data-testid="game-online-count"><?php if ($online): ?><span class="gm-dot"></span><span id="gmOnline">…</span> online<?php else: ?>Mode latihan<?php endif; ?></span><?php endif; ?>
          </a>
          <div class="gm-card-body">
            <h2><?= e(GameStore::GAMES[$g]) ?></h2>
            <p><?= e($desc) ?></p>
            <div class="gm-card-top"><i class="bi bi-trophy-fill"></i><span><?= $top ? 'Teratas: <b>' . e($top['n']) . '</b> · ' . number_format($top['s'], 0, ',', '.') : 'Belum ada skor bulan ini, jadilah yang pertama!' ?></span></div>
            <a class="btn btn-primary btn-lg w-100" href="<?= url('game/' . $slug) ?>" data-testid="game-play-<?= $g ?>"><i class="bi bi-play-fill me-1"></i>Main</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <div class="row g-4 mt-2">
      <div class="col-lg-7">
        <div class="gm-panel">
          <h2 class="h5 fw-bold">Tentang Game Desa <?= e(setting('village_name')) ?></h2>
          <p>Game Desa adalah ruang bermain santai untuk warga dan pengunjung website <?= e(setting('village_name')) ?>. Ada tiga permainan: <strong>Tangkap Ikan Kolam</strong> untuk melatih kecepatan tangan, <strong>Kuis Pengetahuan Desa</strong> dengan soal baru setiap hari tentang profil, potensi, dan kegiatan desa, serta <strong>Balap Ketik Desa</strong> untuk adu cepat mengetik secara online bersama teman.</p>
          <p class="mb-0">Cukup isi nama panggilan tanpa perlu daftar akun. Papan peringkat dimulai dari nol setiap tanggal 1, dan juara 1–3 setiap bulan tercatat di <a href="<?= url('game/juara') ?>">Galeri Juara</a>.</p>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="gm-panel">
          <h2 class="h6 fw-bold mb-3"><i class="bi bi-award-fill text-warning me-1"></i>Juara sementara bulan ini</h2>
          <ul class="list-unstyled mb-3 small">
            <?php foreach ($cards as $g => $_): $t = array_slice($boards[$g]['top'], 0, 3); ?>
            <li class="mb-2"><b><?= e(GameStore::GAMES[$g]) ?>:</b> <?= $t ? e(implode(', ', array_map(fn($r) => $r['n'], $t))) : 'belum ada' ?></li>
            <?php endforeach; ?>
          </ul>
          <a class="btn btn-outline-primary" href="<?= url('game/juara') ?>" data-testid="game-champions-link"><i class="bi bi-trophy me-1"></i>Galeri Juara</a>
        </div>
      </div>
    </div>
  </div>
</section>
<?php if ($online): $inlineScript .= '<script>window.DESA_FB=' . GameStore::cfg('firebase_config') . ';</script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js" defer></script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js" defer></script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-database-compat.js" defer></script><script defer>addEventListener("load",function(){try{var a=firebase.initializeApp(DESA_FB);a.auth().signInAnonymously().then(function(){a.database().ref("presence").on("value",function(s){document.getElementById("gmOnline").textContent=s.numChildren();});});}catch(e){}});</script>'; endif; ?>
