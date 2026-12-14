<?php
/** @var array $cc @var array $snapshot @var string $siteUrl */
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600;800&display=swap" rel="stylesheet">
<link href="<?= asset('css/komando.css') ?>" rel="stylesheet">

<div class="cc" id="cc" data-testid="komando-root" data-base="<?= e(url('admin/komando')) ?>" data-csrf="<?= e(csrf_token()) ?>">
  <div class="cc-scan" aria-hidden="true"></div>

  <!-- HERO / HUD -->
  <section class="cc-hero cc-in" style="--d:0">
    <div class="cc-hero-l">
      <div class="cc-tag"><span class="cc-live" data-testid="komando-live-indicator"><i></i>LIVE</span> OPERASI · <?= e(mb_strtoupper(setting('village_name'))) ?></div>
      <h1 class="cc-title">PUSAT<span>KOMANDO</span></h1>
      <div class="cc-clock" data-testid="komando-clock"><b id="ccClock">--:--:--</b><small id="ccDate">—</small></div>
      <div class="cc-hero-meta">
        <span>SCAN TERAKHIR <b id="ccLastScan" data-testid="komando-last-scan">—</b></span>
        <span>SERVER <b id="ccHeadline" data-testid="komando-headline">—</b></span>
      </div>
      <div class="cc-actions">
        <button class="cc-btn cc-btn-primary" id="ccScanBtn" data-testid="komando-scan-btn"><i class="bi bi-radar"></i> SCAN SEKARANG</button>
        <button class="cc-btn" id="ccSummaryBtn" data-testid="komando-summary-btn"><i class="bi bi-whatsapp"></i> KIRIM RINGKASAN</button>
        <a class="cc-btn cc-btn-ghost" href="<?= url('admin/server') ?>" data-testid="komando-server-link"><i class="bi bi-hdd-network"></i> SERVER CADANGAN</a>
        <a class="cc-btn cc-btn-ghost" href="#pengaturan" data-testid="komando-settings-link"><i class="bi bi-sliders"></i> PENGATURAN</a>
      </div>
    </div>
    <div class="cc-hero-r">
      <div class="cc-score" data-testid="komando-score">
        <svg viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="52" class="trk"/><circle cx="60" cy="60" r="52" class="val" id="ccScoreArc"/></svg>
        <div class="cc-score-in"><small>SKOR KEAMANAN</small><b id="ccScore">--</b><span class="cc-rank" id="ccRank">—</span></div>
      </div>
      <ul class="cc-notes" id="ccScoreNotes" data-testid="komando-score-notes"></ul>
    </div>
  </section>

  <!-- STAT STRIP -->
  <section class="cc-stats">
    <div class="cc-stat cc-in" style="--d:1" data-testid="stat-website"><small>WEBSITE</small><b id="stWeb">—</b><em id="stWebSub">—</em></div>
    <div class="cc-stat cc-in" style="--d:2" data-testid="stat-response"><small>RESPONS</small><b id="stMs">—</b><em>milidetik</em></div>
    <div class="cc-stat cc-in" style="--d:3" data-testid="stat-uptime"><small>UPTIME 24J</small><b id="stUp">—</b><em>persen</em></div>
    <div class="cc-stat cc-in" style="--d:4" data-testid="stat-threats"><small>ANCAMAN AKTIF</small><b id="stThreat">0</b><em id="stThreatSub">24 jam</em></div>
    <div class="cc-stat cc-in" style="--d:5" data-testid="stat-visitors"><small>PENGUNJUNG HARI INI</small><b id="stVis">0</b><em id="stVisSub">—</em></div>
  </section>

  <div class="cc-grid">
    <!-- RADAR -->
    <section class="cc-panel cc-span-5 cc-in" style="--d:6" data-testid="panel-radar">
      <header><h2><i class="bi bi-broadcast"></i> RADAR SERVER</h2><span class="cc-chip" id="ccSelfChip">—</span></header>
      <div class="cc-radar-wrap">
        <div class="cc-radar" id="ccRadar"><i class="sweep"></i><i class="ring r1"></i><i class="ring r2"></i><i class="ring r3"></i><span class="blip" id="ccBlip"></span></div>
        <ul class="cc-kv" id="ccSelfList" data-testid="radar-self-list"></ul>
      </div>
      <div class="cc-spark" id="ccSelfSpark" data-testid="radar-sparkline" aria-label="Riwayat waktu respons"></div>
    </section>

    <!-- KILL FEED -->
    <section class="cc-panel cc-span-7 cc-in" style="--d:7" data-testid="panel-threats">
      <header><h2><i class="bi bi-crosshair2"></i> KILL FEED · ANCAMAN</h2><span class="cc-chip" id="ccThreatChip">0</span></header>
      <div class="cc-feed" id="ccThreats" data-testid="threat-feed"></div>
      <details class="cc-events"><summary data-testid="threat-events-toggle">Log permintaan mencurigakan terbaru</summary><div id="ccEvents" data-testid="threat-events"></div></details>
    </section>

    <!-- MISI HARIAN -->
    <section class="cc-panel cc-span-4 cc-in" style="--d:8" data-testid="panel-missions">
      <header><h2><i class="bi bi-flag"></i> MISI HARIAN</h2><a class="cc-chip cc-chip-link" href="<?= url('admin/agenda/create') ?>" data-testid="mission-add-agenda">+ AGENDA</a></header>
      <div id="ccAgenda" data-testid="mission-agenda"></div>
      <h3 class="cc-sub">TUGAS MENUNGGU</h3>
      <div id="ccMissions" data-testid="mission-tasks"></div>
      <h3 class="cc-sub">7 HARI KE DEPAN</h3>
      <div id="ccUpcoming" data-testid="mission-upcoming"></div>
    </section>

    <!-- CUACA -->
    <section class="cc-panel cc-span-4 cc-in" style="--d:9" data-testid="panel-weather">
      <header><h2><i class="bi bi-cloud-sun"></i> LAPORAN CUACA</h2><span class="cc-chip" id="ccWeatherCity">—</span></header>
      <div id="ccWeather" data-testid="weather-body"></div>
    </section>

    <!-- TARGET -->
    <section class="cc-panel cc-span-4 cc-in" style="--d:10" data-testid="panel-monitors">
      <header><h2><i class="bi bi-bullseye"></i> TARGET DIPANTAU</h2><span class="cc-chip" id="ccMonChip">0</span></header>
      <div id="ccMonitors" data-testid="monitor-list"></div>
      <form class="cc-form-inline" id="ccMonForm" data-testid="monitor-add-form">
        <input name="name" maxlength="80" placeholder="Nama (mis. SIAKAD)" required data-testid="monitor-name-input">
        <input name="url" type="url" maxlength="255" placeholder="https://alamat.go.id" required data-testid="monitor-url-input">
        <button class="cc-btn cc-btn-primary" type="submit" data-testid="monitor-add-btn"><i class="bi bi-plus-lg"></i></button>
      </form>
    </section>

    <!-- AKTIVITAS -->
    <section class="cc-panel cc-span-7 cc-in" style="--d:11" data-testid="panel-activity">
      <header><h2><i class="bi bi-terminal"></i> LOG AKTIVITAS</h2><a class="cc-chip cc-chip-link" href="<?= url('admin/audit') ?>">SEMUA</a></header>
      <div class="cc-log" id="ccActivity" data-testid="activity-log"></div>
    </section>

    <!-- LOGISTIK -->
    <section class="cc-panel cc-span-5 cc-in" style="--d:12" data-testid="panel-logistics">
      <header><h2><i class="bi bi-box-seam"></i> LOGISTIK</h2></header>
      <ul class="cc-kv" id="ccLogistics" data-testid="logistics-list"></ul>
      <a class="cc-btn cc-btn-ghost cc-btn-block" href="<?= url('admin/sistem') ?>" data-testid="logistics-sistem-link"><i class="bi bi-hdd-stack"></i> BACKUP & PAKET MIGRASI</a>
    </section>

    <!-- PENGATURAN -->
    <section class="cc-panel cc-span-12 cc-in" id="pengaturan" style="--d:13" data-testid="panel-settings">
      <header><h2><i class="bi bi-sliders"></i> PENGATURAN NOTIFIKASI WHATSAPP</h2><span class="cc-chip <?= Fonnte::enabled() ? 'ok' : 'bad' ?>" data-testid="settings-fonnte-status">FONNTE <?= Fonnte::enabled() ? 'AKTIF' : 'NONAKTIF' ?></span></header>
      <form method="post" action="<?= url('admin/komando/settings') ?>" class="cc-settings" data-testid="settings-form">
        <?= csrf_field() ?>
        <label class="cc-f cc-f-wide"><span>Nomor WhatsApp penerima (pisahkan koma, maks. 5)</span>
          <input name="cc_wa_targets" value="<?= e($cc['targets']) ?>" placeholder="Kosong = nomor akun Super Admin" data-testid="settings-wa-targets"></label>
        <label class="cc-f"><span>Jam ringkasan harian</span><input type="time" name="cc_summary_time" value="<?= e($cc['summary_time']) ?>" required data-testid="settings-summary-time"></label>
        <label class="cc-f"><span>Kota laporan cuaca</span><input name="cc_city" value="<?= e($cc['city']) ?>" maxlength="80" data-testid="settings-city"></label>
        <label class="cc-f cc-f-wide"><span>Alamat website ini (untuk cek "website down")</span><input name="cc_site_url" value="<?= e($siteUrl) ?>" maxlength="255" data-testid="settings-site-url"></label>
        <label class="cc-f"><span>Jeda peringatan (menit)</span><input type="number" name="cc_cooldown_min" min="5" max="1440" value="<?= (int) $cc['cooldown'] ?>" data-testid="settings-cooldown"></label>
        <label class="cc-f"><span>Ambang flood (akses / 10 menit / IP)</span><input type="number" name="cc_flood_threshold" min="30" max="5000" value="<?= (int) $cc['flood'] ?>" data-testid="settings-flood"></label>
        <div class="cc-toggles">
          <label class="cc-t"><input type="checkbox" name="cc_summary_enabled" <?= $cc['summary_enabled'] ? 'checked' : '' ?> data-testid="settings-summary-enabled"><i></i>Ringkasan harian</label>
          <label class="cc-t"><input type="checkbox" name="cc_alert_down" <?= $cc['alert_down'] ? 'checked' : '' ?> data-testid="settings-alert-down"><i></i>Peringatan server down / pulih</label>
          <label class="cc-t"><input type="checkbox" name="cc_alert_attack" <?= $cc['alert_attack'] ? 'checked' : '' ?> data-testid="settings-alert-attack"><i></i>Peringatan serangan</label>
        </div>
        <div class="cc-settings-act">
          <button class="cc-btn cc-btn-primary" type="submit" data-testid="settings-save-btn"><i class="bi bi-save"></i> SIMPAN</button>
          <button class="cc-btn" type="button" id="ccTestWa" data-testid="settings-test-wa-btn"><i class="bi bi-send"></i> KIRIM TES</button>
        </div>
      </form>
      <div class="cc-cron" data-testid="settings-cron-help">
        <b><i class="bi bi-clock-history"></i> Cron otomatis (disarankan)</b>
        <p>cPanel → <em>Cron Jobs</em> → <em>Once Per Five Minutes</em>, perintah:</p>
        <code>php <?= e(BASE_PATH) ?>/tools/cron-komando.php &gt;/dev/null 2&gt;&amp;1</code>
        <p>Tanpa cron, pemeriksaan tetap berjalan setiap kali halaman ini terbuka (tiap ±4 menit).</p>
      </div>
    </section>
  </div>
  <div class="cc-toast" id="ccToast" role="status" data-testid="komando-toast"></div>
</div>
<script type="application/json" id="ccBoot"><?= json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="<?= asset('js/komando.js') ?>" defer></script>
