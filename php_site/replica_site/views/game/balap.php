<?php $phTitle = 'Balap Ketik Desa'; include BASE_PATH . '/views/partials/page_header.php'; include __DIR__ . '/_common.php';
$online = GameStore::onlineEnabled();
$vehicles = ['ontel' => 'Sepeda Ontel', 'becak' => 'Becak', 'gerobak' => 'Gerobak Sapi', 'motor' => 'Motor Bebek', 'delman' => 'Delman'];
?>
<section class="section gm-scope" data-testid="game-balap">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-8">
        <div class="gm-stage gm-race" id="balapStage">
          <div class="gm-screen" id="scrLobby" data-testid="balap-lobby">
            <h2 class="gm-seg-title">Pilih kendaraan</h2>
            <div class="gm-vehicles" id="vehPick">
              <?php foreach ($vehicles as $k => $v): ?><button type="button" class="gm-veh" data-veh="<?= $k ?>" data-testid="veh-<?= $k ?>"><img src="<?= asset('img/game/' . $k . '.webp') ?>" alt="" width="80" height="60"><span><?= e($v) ?></span></button><?php endforeach; ?>
            </div>
            <?php if (!$online): ?><div class="alert alert-info small mt-3 mb-0" data-testid="balap-offline-note"><i class="bi bi-wifi-off me-1"></i>Mode online belum aktif. Anda tetap bisa latihan melawan pembalap desa.</div><?php endif; ?>
            <div class="row g-3 mt-2">
              <div class="col-sm-6"><button class="btn btn-primary btn-lg w-100" id="btnQueue" <?= $online ? '' : 'disabled' ?> data-testid="balap-find"><i class="bi bi-search me-1"></i>Cari Lawan</button></div>
              <div class="col-sm-6"><button class="btn btn-outline-primary btn-lg w-100" id="btnCreate" <?= $online ? '' : 'disabled' ?> data-testid="balap-create"><i class="bi bi-people-fill me-1"></i>Buat Ruangan</button></div>
            </div>
            <label class="gm-field-label mt-3" for="joinCode">Punya kode dari teman?</label>
            <div class="gm-joinbox"><input class="form-control text-uppercase" id="joinCode" maxlength="5" placeholder="ABCDE" autocomplete="off" <?= $online ? '' : 'disabled' ?> data-testid="balap-code-input"><button class="btn btn-primary px-4" id="btnJoin" <?= $online ? '' : 'disabled' ?> data-testid="balap-join">Gabung</button></div>
            <div class="gm-or">atau</div>
            <button class="btn btn-warning btn-lg w-100" id="btnBot" data-testid="balap-bot"><i class="bi bi-robot me-1"></i>Latihan vs Pembalap Desa</button>
            <div class="small text-danger mt-2" id="lobbyErr" data-testid="balap-error"></div>
          </div>
          <div class="gm-screen" id="scrWait" hidden data-testid="balap-waiting">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
              <div><div class="small text-muted" id="waitTitle">Ruang tunggu</div><div class="gm-code" id="waitCode" data-testid="balap-room-code"></div></div>
              <div class="d-flex gap-2"><a class="btn btn-success btn-sm" id="btnShare" target="_blank" rel="noopener" hidden data-testid="balap-share"><i class="bi bi-whatsapp me-1"></i>Undang</a><button class="btn btn-outline-secondary btn-sm" id="btnLeave" data-testid="balap-leave">Keluar</button></div>
            </div>
            <div class="gm-players" id="waitPlayers"></div>
            <div class="gm-count" id="waitCount" data-testid="balap-countdown"></div>
            <div class="d-flex gap-2 mt-3"><button class="btn btn-primary btn-lg flex-grow-1" id="btnStart" hidden data-testid="balap-start">Mulai Balapan</button><button class="btn btn-warning btn-lg flex-grow-1" id="btnWaitBot" hidden data-testid="balap-wait-bot">Lawan Pembalap Desa</button></div>
          </div>
          <div class="gm-screen" id="scrRace" hidden data-testid="balap-race">
            <div class="gm-track" id="track"><div class="gm-scenery" id="scenery"></div><div class="gm-lanes" id="lanes"></div><img class="gm-gapura" src="<?= asset('img/game/gapura.webp') ?>" alt="Garis finis gapura desa"><div class="gm-lights" id="lights" hidden><i></i><i></i><i></i></div></div>
            <div class="gm-racebar"><span><b id="rWpm" data-testid="balap-wpm">0</b>WPM</span><span><b><span id="rAcc" data-testid="balap-acc">100</span>%</b>Ketepatan</span><span><b id="rTime">2:00</b>Sisa waktu</span></div>
            <div class="gm-text" id="rText" data-testid="balap-text"></div>
            <input class="form-control form-control-lg gm-type" id="rInput" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false" placeholder="Ketik di sini…" disabled data-testid="balap-input">
          </div>
          <div class="gm-screen" id="scrResult" hidden data-testid="balap-result"></div>
        </div>
      </div>
      <div class="col-lg-4"><div class="gm-panel" id="gmBoard" data-game="balap" data-testid="game-board"></div></div>
    </div>
  </div>
</section>
<?php
$inlineScript .= '<script>window.DESA_RACE=' . json_encode(['img' => array_combine(array_keys($vehicles), array_map(fn($k) => asset('img/game/' . $k . '.webp'), array_keys($vehicles))), 'online' => $online, 'room' => preg_replace('/[^A-Z0-9]/', '', strtoupper((string) ($_GET['r'] ?? '')))]) . ';</script>';
if ($online) $inlineScript .= '<script>window.DESA_FB=' . GameStore::cfg('firebase_config') . ';</script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-app-compat.js" defer></script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-auth-compat.js" defer></script><script src="https://www.gstatic.com/firebasejs/10.12.2/firebase-database-compat.js" defer></script>';
$inlineScript .= '<script src="' . asset('js/game-balap.js') . '" defer></script>';
?>
