<?php $phTitle = 'Tangkap Ikan Kolam'; include BASE_PATH . '/views/partials/page_header.php'; include __DIR__ . '/_common.php'; ?>
<section class="section gm-scope" data-testid="game-ikan">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="gm-stage gm-pond" id="ikanStage">
          <canvas id="ikanCanvas" data-testid="ikan-canvas"></canvas>
          <div class="gm-hud">
            <span data-testid="ikan-time"><i class="bi bi-stopwatch me-1"></i><b id="ikanTime">45</b>s</span>
            <span data-testid="ikan-score"><i class="bi bi-star-fill me-1"></i><b id="ikanScore">0</b></span>
            <span class="gm-combo" id="ikanCombo" data-testid="ikan-combo">×1</span>
            <button class="gm-icon-btn" id="ikanSound" aria-label="Suara" data-testid="ikan-sound"><i class="bi bi-volume-up-fill"></i></button>
          </div>
          <div class="gm-overlay" id="ikanIntro">
            <h2 class="h4 fw-bold">Tangkap Ikan Kolam</h2>
            <p>Ketuk ikan sebanyak-banyaknya dalam 45 detik.<br><span class="gm-chip">Ikan biasa +10</span> <span class="gm-chip gm-chip-gold">Ikan emas +50</span> <span class="gm-chip gm-chip-red">Ikan cepat +25</span> <span class="gm-chip gm-chip-gray">Daun/sampah −5</span></p>
            <p class="small">Tangkap beruntun tanpa meleset untuk kombo ×2 dan ×3.</p>
            <button class="btn btn-warning btn-lg px-5" id="ikanStart" data-testid="ikan-start"><i class="bi bi-play-fill me-1"></i>Mulai</button>
          </div>
          <div class="gm-overlay" id="ikanEnd" hidden data-testid="ikan-result"></div>
        </div>
      </div>
      <div class="col-lg-4"><div class="gm-panel" id="gmBoard" data-game="ikan" data-testid="game-board"></div></div>
    </div>
  </div>
</section>
<?php $inlineScript .= '<script src="' . asset('js/game-ikan.js') . '" defer></script>'; ?>
