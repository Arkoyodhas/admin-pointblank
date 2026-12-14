<?php $phTitle = 'Kuis Pengetahuan Desa'; include BASE_PATH . '/views/partials/page_header.php'; include __DIR__ . '/_common.php'; ?>
<section class="section gm-scope" data-testid="game-kuis">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="gm-stage gm-quiz" id="kuisStage">
          <div class="gm-quiz-intro" id="kuisIntro">
            <img class="gm-quiz-art" src="<?= asset('img/game/card-kuis.webp') ?>" alt="" width="960" height="640">
            <h2 class="h3 fw-bold mt-4">Kuis hari ini</h2>
            <p class="text-muted">Soal tentang <?= e(setting('village_name')) ?>, berganti setiap hari pukul 00.00 WIB. Jawaban benar +100, jawab cepat dapat bonus sampai +50. Satu kali main per hari.</p>
            <button class="btn btn-primary btn-lg px-5" id="kuisStart" data-testid="kuis-start"><i class="bi bi-play-fill me-1"></i>Mulai Kuis</button>
          </div>
          <div id="kuisBox" hidden>
            <div class="gm-hudbar"><span id="kuisNo" data-testid="kuis-number">Soal 1</span><span><i class="bi bi-star-fill text-warning me-1"></i><b id="kuisScore" data-testid="kuis-score">0</b></span></div>
            <div class="gm-timebar"><i id="kuisBar"></i></div>
            <h3 class="gm-q" id="kuisQ" data-testid="kuis-question"></h3>
            <div class="gm-opts" id="kuisOpts"></div>
            <div class="gm-explain" id="kuisExplain" hidden data-testid="kuis-explain"></div>
            <button class="btn btn-primary btn-lg w-100 mt-3" id="kuisNext" hidden data-testid="kuis-next">Lanjut</button>
          </div>
          <div id="kuisEnd" hidden data-testid="kuis-result"></div>
        </div>
      </div>
      <div class="col-lg-4"><div class="gm-panel" id="gmBoard" data-game="kuis" data-testid="game-board"></div></div>
    </div>
  </div>
</section>
<?php $inlineScript .= '<script src="' . asset('js/game-kuis.js') . '" defer></script>'; ?>
