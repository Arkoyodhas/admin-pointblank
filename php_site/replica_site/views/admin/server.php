<?php
/** @var array $node @var array $rs @var array $snapshot */
$secretOnce = $_SESSION['rp_show_secret'] ?? null; unset($_SESSION['rp_show_secret']);
$role = Replica::role();
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@400;500;600;700&family=JetBrains+Mono:wght@400;600;800&display=swap" rel="stylesheet">
<link href="<?= asset('css/komando.css') ?>" rel="stylesheet">
<link href="<?= asset('css/server.css') ?>" rel="stylesheet">

<div class="cc" id="sv" data-testid="server-root" data-base="<?= e(url('admin/server')) ?>" data-csrf="<?= e(csrf_token()) ?>">
  <div class="cc-scan" aria-hidden="true"></div>

  <section class="cc-hero cc-in" style="--d:0">
    <div class="cc-hero-l">
      <div class="cc-tag"><span class="cc-live"><i></i>LIVE</span> NODE INI · <b id="svRole" data-testid="server-role"><?= e(strtoupper($role === 'none' ? 'belum diatur' : ($role === 'primary' ? 'utama' : 'cadangan'))) ?></b></div>
      <h1 class="cc-title">SERVER<span>CADANGAN</span></h1>
      <div class="cc-hero-meta">
        <span>MELAYANI PENGUNJUNG <b id="svServing" data-testid="server-serving">—</b></span>
        <span>SINKRON <b id="svLagHead" data-testid="server-lag-head">—</b></span>
      </div>
      <div class="cc-actions">
        <button class="cc-btn cc-btn-primary" data-cmd="sync_now" data-testid="server-sync-btn"><i class="bi bi-arrow-repeat"></i> SINKRON SEKARANG</button>
        <button class="cc-btn" data-cmd="test" data-testid="server-test-btn"><i class="bi bi-bug"></i> UJI COBA FAILOVER</button>
        <button class="cc-btn" data-cmd="cf_check" data-testid="server-cf-btn"><i class="bi bi-cloud-check"></i> CEK CLOUDFLARE</button>
        <button class="cc-btn cc-btn-danger sv-big" data-cmd="failover" data-confirm="Alihkan SEMUA pengunjung ke server VPS sekarang?" data-testid="server-failover-btn"><i class="bi bi-box-arrow-right"></i> PINDAH KE VPS</button>
        <button class="cc-btn sv-big" data-cmd="failback" data-confirm="Salin balik data lalu kembalikan pengunjung ke server utama?" data-testid="server-failback-btn"><i class="bi bi-house-check"></i> KEMBALI KE UTAMA</button>
      </div>
    </div>
  </section>

  <section class="sv-bases cc-in" style="--d:1" data-testid="server-bases">
    <div class="sv-base" id="svPrimary" data-testid="base-primary"></div>
    <div class="sv-link" id="svLink" aria-hidden="true"><i></i><span id="svLinkText">SINKRON</span></div>
    <div class="sv-base" id="svReplica" data-testid="base-replica"></div>
  </section>

  <section class="cc-stats">
    <div class="cc-stat cc-in" style="--d:2" data-testid="stat-lag"><small>DATA VPS TERTINGGAL</small><b id="stLag">—</b><em>sejak sinkron terakhir</em></div>
    <div class="cc-stat cc-in" style="--d:3" data-testid="stat-fails"><small>GAGAL BERUNTUN</small><b id="stFails">0</b><em id="stFailsSub">dari batas</em></div>
    <div class="cc-stat cc-in" style="--d:4" data-testid="stat-stable"><small>UTAMA STABIL</small><b id="stStable">—</b><em>menit (saat mode cadangan)</em></div>
    <div class="cc-stat cc-in" style="--d:5" data-testid="stat-last-rows"><small>SINKRON TERAKHIR</small><b id="stRows">—</b><em id="stRowsSub">baris / file</em></div>
    <div class="cc-stat cc-in" style="--d:6" data-testid="stat-cron"><small>PENJAGA VPS</small><b id="stCron">—</b><em>cek terakhir</em></div>
  </section>

  <div class="cc-grid">
    <section class="cc-panel cc-span-7 cc-in" style="--d:7" data-testid="panel-battle-log">
      <header><h2><i class="bi bi-journal-text"></i> LOG PERTEMPURAN</h2>
        <div class="sv-tabs" id="svEvTabs"><button data-ev="" class="on">SEMUA</button><button data-ev="sync">SINKRON</button><button data-ev="failover">PINDAH</button><button data-ev="failback">KEMBALI</button><button data-ev="conflict">BENTROK</button></div></header>
      <div class="cc-log sv-ev" id="svEvents" data-testid="battle-log"></div>
    </section>

    <section class="cc-panel cc-span-5 cc-in" style="--d:8" data-testid="panel-expiry">
      <header><h2><i class="bi bi-shield-lock"></i> SSL & DOMAIN</h2></header>
      <ul class="cc-kv" id="svExpiry" data-testid="expiry-list"></ul>
      <div id="svTest" class="sv-test" data-testid="test-result"></div>
    </section>

    <section class="cc-panel cc-span-12 cc-in" style="--d:9" data-testid="panel-logs">
      <header><h2><i class="bi bi-terminal-x"></i> LOG ERROR</h2>
        <div class="sv-tabs" id="svLogTabs"><button data-node="local" class="on" data-testid="logs-local-tab">SERVER INI</button><button data-node="peer" data-testid="logs-peer-tab">SERVER PASANGAN</button></div></header>
      <div class="sv-logbar">
        <input id="svLogQ" placeholder="Cari pesan error…" data-testid="logs-search">
        <select id="svLogLvl" data-testid="logs-level"><option value="">Semua level</option><option value="error">Error</option><option value="warning">Warning</option><option value="notice">Notice</option><option value="info">Info</option></select>
        <button class="cc-btn cc-btn-sm" id="svLogLoad" data-testid="logs-refresh-btn"><i class="bi bi-arrow-clockwise"></i> MUAT</button>
        <button class="cc-btn cc-btn-danger" id="svLogClear" data-testid="logs-clear-btn"><i class="bi bi-trash3"></i> BERSIHKAN</button>
      </div>
      <div class="sv-term" id="svLogs" data-testid="logs-list"></div>
    </section>

    <section class="cc-panel cc-span-6 cc-in" style="--d:10" id="setup" data-testid="panel-setup">
      <header><h2><i class="bi bi-plug"></i> SAMBUNGAN SERVER</h2><span class="cc-chip <?= Replica::configured() ? 'ok' : 'bad' ?>"><?= Replica::configured() ? 'TERHUBUNG' : 'BELUM DIATUR' ?></span></header>
      <?php if ($secretOnce): ?>
      <div class="sv-secret" data-testid="setup-secret">
        <b>KUNCI RAHASIA — salin sekarang (hanya tampil sekali)</b>
        <code id="svSecret"><?= e($secretOnce) ?></code>
        <button class="cc-btn cc-btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('svSecret').textContent)" data-testid="setup-copy-secret"><i class="bi bi-clipboard"></i> SALIN</button>
      </div>
      <?php endif; ?>
      <form method="post" action="<?= url('admin/server/setup') ?>" class="cc-settings sv-form2" data-testid="setup-form">
        <?= csrf_field() ?>
        <?php if ($role !== 'replica'): ?>
        <label class="cc-f cc-f-wide"><span>Alamat VPS (domain cadangan)</span><input name="vps_url" value="<?= e($node['vps_url'] ?? '') ?>" placeholder="https://cadangan-desa.my.id" required data-testid="setup-vps-url"></label>
        <?php endif; ?>
        <label class="cc-f"><span>IP shared hosting (utama)</span><input name="primary_ip" value="<?= e($snapshot['node']['primary_ip'] ?: ($node['peer_ips']['primary_ip'] ?? '')) ?>" placeholder="103.x.x.x" data-testid="setup-primary-ip"></label>
        <label class="cc-f"><span>IP VPS</span><input name="vps_ip" value="<?= e($snapshot['node']['vps_ip'] ?: ($node['peer_ips']['vps_ip'] ?? '')) ?>" placeholder="45.x.x.x" data-testid="setup-vps-ip"></label>
        <?php if ($role === 'primary'): ?><label class="cc-t cc-f-wide"><input type="checkbox" name="regen" data-testid="setup-regen"><i></i>Buat kunci rahasia baru (VPS harus diatur ulang)</label><?php endif; ?>
        <div class="cc-settings-act"><button class="cc-btn cc-btn-primary" type="submit" data-testid="setup-save-btn"><i class="bi bi-save"></i> SIMPAN</button></div>
      </form>
      <div class="cc-cron">
        <b><i class="bi bi-terminal"></i> Pasang di VPS (Debian 12 + 1Panel)</b>
        <p>Upload kode website ke folder situs 1Panel, lalu jalankan sebagai root:</p>
        <code>bash /opt/1panel/apps/openresty/openresty/www/sites/DOMAIN-VPS/index/tools/vps-install.sh</code>
        <p>Panduan lengkap: <em>PANDUAN-SERVER-CADANGAN.md</em> di dalam paket.</p>
      </div>
    </section>

    <section class="cc-panel cc-span-6 cc-in" style="--d:11" data-testid="panel-rp-settings">
      <header><h2><i class="bi bi-sliders"></i> ATURAN FAILOVER</h2><span class="cc-chip <?= $rs['cf_set'] ? 'ok' : 'bad' ?>">CLOUDFLARE <?= $rs['cf_set'] ? 'SIAP' : 'BELUM' ?></span></header>
      <form method="post" action="<?= url('admin/server/settings') ?>" class="cc-settings sv-form2" data-testid="rp-settings-form">
        <?= csrf_field() ?>
        <label class="cc-f"><span>Jeda sinkron (menit, 1–60)</span><input type="number" name="rp_interval_min" min="1" max="60" value="<?= (int) $rs['interval'] ?>" data-testid="rp-interval"></label>
        <label class="cc-f"><span>Gagal beruntun sebelum pindah</span><input type="number" name="rp_fail_threshold" min="2" max="10" value="<?= (int) $rs['threshold'] ?>" data-testid="rp-threshold"></label>
        <label class="cc-f"><span>Utama stabil sebelum kembali (menit)</span><input type="number" name="rp_stable_min" min="3" max="120" value="<?= (int) $rs['stable'] ?>" data-testid="rp-stable"></label>
        <label class="cc-f"><span>PIN WhatsApp (4–8 angka)</span><input type="password" name="rp_pin" inputmode="numeric" autocomplete="new-password" placeholder="<?= $rs['pin_set'] ? '•••• tersimpan' : 'belum diatur' ?>" data-testid="rp-pin"></label>
        <label class="cc-f cc-f-wide"><span>Token API Cloudflare (izin Zone.DNS Edit)</span><input type="password" name="rp_cf_token" autocomplete="off" placeholder="<?= $rs['cf_set'] ? '•••••• tersimpan (isi untuk mengganti)' : 'tempel token di sini' ?>" data-testid="rp-cf-token"></label>
        <label class="cc-f cc-f-wide"><span>Record DNS yang dialihkan (pisahkan koma; kosong = domain + www)</span><input name="rp_cf_records" value="<?= e($rs['records']) ?>" placeholder="desa.id,www.desa.id" data-testid="rp-records"></label>
        <label class="cc-f"><span>Domain utama habis (opsional)</span><input type="date" name="rp_domain_expiry" value="<?= e($rs['domain_expiry']) ?>" data-testid="rp-domain-expiry"></label>
        <label class="cc-f"><span>Domain VPS habis (opsional)</span><input type="date" name="rp_vps_domain_expiry" value="<?= e($rs['vps_domain_expiry']) ?>" data-testid="rp-vps-domain-expiry"></label>
        <div class="cc-toggles">
          <label class="cc-t"><input type="checkbox" name="rp_auto_failover" <?= $rs['auto_failover'] ? 'checked' : '' ?> data-testid="rp-auto-failover"><i></i>Pindah otomatis saat down</label>
          <label class="cc-t"><input type="checkbox" name="rp_auto_failback" <?= $rs['auto_failback'] ? 'checked' : '' ?> data-testid="rp-auto-failback"><i></i>Kembali otomatis saat pulih</label>
        </div>
        <div class="cc-settings-act"><button class="cc-btn cc-btn-primary" type="submit" data-testid="rp-settings-save-btn"><i class="bi bi-save"></i> SIMPAN ATURAN</button></div>
      </form>
      <div class="cc-cron" data-testid="wa-webhook-help">
        <b><i class="bi bi-whatsapp"></i> Perintah WhatsApp</b>
        <p>Dasbor Fonnte → Device → Webhook, isi URL berikut (sudah ada bila balasan otomatis aktif):</p>
        <code><?= e(url('api/wa-webhook?key=' . Fonnte::webhookKey())) ?></code>
        <p>Kirim dari nomor Super Admin: <em>STATUS</em>, <em>SINKRON</em>, <em>PINDAH VPS 1234</em>, <em>PINDAH UTAMA 1234</em>, <em>LOG</em>, <em>BANTUAN</em>.</p>
      </div>
    </section>
  </div>
  <div class="cc-toast" id="ccToast" role="status" data-testid="server-toast"></div>
</div>
<script type="application/json" id="svBoot"><?= json_encode($snapshot, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?></script>
<script src="<?= asset('js/server.js') ?>" defer></script>
