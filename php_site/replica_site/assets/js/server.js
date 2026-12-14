/* Server Cadangan — render panel dua markas, perintah, log error. */
(function () {
  'use strict';
  var root = document.getElementById('sv');
  if (!root) return;
  var BASE = root.dataset.base, CSRF = root.dataset.csrf, evFilter = '', logNode = 'local', last = null;
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  function bytes(b) { var u = ['B', 'KB', 'MB', 'GB', 'TB'], i = 0; b = +b || 0; while (b >= 1024 && i < 4) { b /= 1024; i++; } return b.toFixed(1) + ' ' + u[i]; }
  function dur(s) { if (s == null) return '—'; if (s > 31536000) return 'BELUM'; return s < 90 ? s + ' dtk' : s < 5400 ? Math.round(s / 60) + ' mnt' : s < 172800 ? (s / 3600).toFixed(1) + ' jam' : Math.round(s / 86400) + ' hari'; }
  function toast(msg, kind) { var t = $('ccToast'); t.textContent = msg; t.className = 'cc-toast show ' + (kind || ''); clearTimeout(toast._t); toast._t = setTimeout(function () { t.className = 'cc-toast'; }, 5200); }
  function setStat(id, v, st) { var el = $(id); el.textContent = v; var c = el.parentElement; c.classList.remove('is-ok', 'is-bad', 'is-warn'); if (st) c.classList.add('is-' + st); }

  function meter(label, pct, text) {
    var cls = pct == null ? '' : pct >= 90 ? 'background:var(--red)' : pct >= 75 ? 'background:var(--org2)' : '';
    return '<div class="sv-meter"><small>' + label + '</small><b>' + (text != null ? text : pct == null ? '—' : pct + '%') + '</b>' + (pct == null ? '' : '<div class="cc-bar"><i style="width:' + Math.min(100, pct) + '%;' + cls + '"></i></div>') + '</div>';
  }

  function base(el, title, opts) {
    el.className = 'sv-base' + (opts.serving ? ' is-serving' : '') + (opts.state === 'down' ? ' is-down' : '');
    var m = opts.metrics || {};
    el.innerHTML = (opts.serving ? '<span class="sv-serve" data-testid="serving-badge">MELAYANI</span>' : '') +
      '<h3><span class="sv-dot ' + opts.state + '"></span>' + title + '</h3><div class="sv-sub">' + esc(opts.sub) + '</div>' +
      '<div class="sv-meters">' + meter('CPU', m.cpu) + meter('RAM', m.mem ? m.mem.pct : null) + meter('DISK', m.disk_pct) + '</div>' +
      '<ul class="cc-kv">' + opts.rows.map(function (r) { return '<li><span>' + r[0] + '</span><b' + (r[2] ? ' class="' + r[2] + '"' : '') + '>' + esc(r[1]) + '</b></li>'; }).join('') + '</ul>';
  }

  function render(d) {
    last = d;
    var rep = d.replica, loc = d.local, isRep = d.role === 'replica';
    var mode = rep ? rep.mode : 'normal', failover = mode === 'failover';
    var prim = isRep ? (rep.primary_last || {}) : { ok: true, ms: 0, metrics: loc.metrics };
    var primUp = isRep ? !!prim.ok : loc.db;
    $('svServing').textContent = failover ? 'VPS (CADANGAN)' : 'UTAMA';
    $('svServing').style.color = failover ? 'var(--red)' : 'var(--grn)';
    $('svLagHead').textContent = d.lag == null ? 'BELUM' : dur(d.lag).toUpperCase() + ' LALU';
    base($('svPrimary'), 'MARKAS UTAMA', {
      serving: !failover, state: primUp ? 'up' : 'down', metrics: prim.metrics || (isRep ? null : loc.metrics),
      sub: (d.node.primary_url || '—') + (d.node.primary_ip ? ' · ' + d.node.primary_ip : ''),
      rows: [['Status', primUp ? 'AKTIF' + (prim.ms ? ' · ' + prim.ms + ' ms' : '') : 'DOWN · ' + (prim.error || ''), primUp ? 'ok' : 'bad'],
        ['Database', isRep ? (prim.ok ? 'OK' : '?') : (loc.db ? 'OK · ' + bytes(loc.metrics.db_size) : 'ERROR'), primUp ? 'ok' : 'bad'],
        ['PHP', (prim.metrics || loc.metrics || {}).php || '—']]
    });
    var repUp = !!rep;
    base($('svReplica'), 'MARKAS CADANGAN', {
      serving: failover, state: repUp ? 'up' : (d.configured ? 'down' : ''), metrics: rep ? rep.metrics : null,
      sub: (d.node.vps_url || 'belum diatur') + (d.node.vps_ip ? ' · ' + d.node.vps_ip : ''),
      rows: rep ? [['Status', 'AKTIF · mode ' + (failover ? 'CADANGAN' : 'cermin'), failover ? 'warn' : 'ok'], ['Database', bytes(rep.metrics.db_size), 'ok'], ['Penjaga', rep.cron_last ? dur(d.now - rep.cron_last) + ' lalu' : 'belum jalan', rep.cron_last && d.now - rep.cron_last < 300 ? 'ok' : 'warn']]
        : [['Status', d.configured ? 'TIDAK MERESPONS · ' + (d.peer_error || '') : 'Belum dipasang', 'bad']]
    });
    var link = $('svLink'); link.className = 'sv-link' + (failover ? ' is-reverse' : '') + (!repUp || (!primUp && !failover) ? ' is-cut' : '');
    $('svLinkText').textContent = failover ? 'MENUNGGU SALIN BALIK' : !repUp ? 'TERPUTUS' : 'SINKRON · ' + (d.lag == null ? '—' : dur(d.lag));
    var interval = d.settings.interval * 60;
    setStat('stLag', d.lag == null ? '—' : dur(d.lag), d.lag == null ? 'warn' : d.lag > interval * 3 ? 'bad' : d.lag > interval * 1.5 ? 'warn' : 'ok');
    setStat('stFails', rep ? rep.primary_fails : 0, rep && rep.primary_fails ? 'warn' : null);
    $('stFailsSub').textContent = 'batas ' + d.settings.threshold + 'x';
    setStat('stStable', failover ? rep.primary_stable + '/' + d.settings.stable : '—', null);
    var ls = rep && rep.last_sync_stats ? rep.last_sync_stats : null;
    setStat('stRows', ls ? ls.rows : '—', ls && ls.errors && ls.errors.length ? 'warn' : null);
    $('stRowsSub').textContent = ls ? (ls.files + ' file · ' + ls.tables + ' tabel') : 'baris / file';
    setStat('stCron', rep && rep.cron_last ? dur(d.now - rep.cron_last) : '—', rep && rep.cron_last && d.now - rep.cron_last < 300 ? 'ok' : 'warn');
    renderEvents(); renderExpiry(d.expiry);
    var fo = root.querySelector('[data-cmd=failover]'), fb = root.querySelector('[data-cmd=failback]');
    fo.disabled = failover || !repUp; fb.disabled = !failover;
    fo.title = failover ? 'Sudah di VPS' : !repUp ? 'VPS tidak merespons' : ''; fb.title = failover ? '' : 'Website sudah di server utama';
  }

  function renderEvents() {
    var evs = ((last && last.replica && last.replica.events) || []).concat((last && last.local_events) || []);
    evs.sort(function (a, b) { return String(b.created_at).localeCompare(String(a.created_at)); });
    var list = evs.filter(function (e) { return !evFilter || e.type === evFilter; });
    $('svEvents').innerHTML = list.length ? list.map(function (e) {
      return '<div class="lv-' + esc(e.level) + '"><time>' + esc(String(e.created_at).slice(5, 16)) + '</time><span><em>' + esc(e.type.toUpperCase()) + '</em> ' + esc(e.message) + '</span></div>';
    }).join('') : '<div><span>Belum ada riwayat. Riwayat muncul setelah VPS terhubung.</span></div>';
  }

  function renderExpiry(rows) {
    $('svExpiry').innerHTML = rows && rows.length ? rows.map(function (r) {
      var d = r.days, cls = d == null ? 'warn' : d <= 7 ? 'bad' : d <= 30 ? 'warn' : 'ok';
      return '<li><span>' + esc(r.label) + '</span><b class="' + cls + '">' + (d == null ? 'tidak terbaca' : d < 0 ? 'HABIS' : d + ' hari') + '</b></li>';
    }).join('') : '<li><span>Belum ada domain</span><b>—</b></li>';
  }

  function renderTest(steps) {
    $('svTest').innerHTML = '<h3 class="cc-sub">HASIL UJI COBA</h3>' + steps.map(function (s) {
      return '<div><span class="' + (s.ok ? 'ok' : 'bad') + '">' + (s.ok ? '✔' : '✖') + '</span><span>' + esc(s.label) + (s.note ? '<small>' + esc(s.note) + '</small>' : '') + '</span></div>';
    }).join('');
  }

  function post(url, data) {
    var fd = new FormData(); fd.append('csrf_token', CSRF);
    Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    return fetch(url, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); });
  }

  root.addEventListener('click', function (e) {
    var b = e.target.closest('[data-cmd]'); if (!b) return;
    if (b.dataset.confirm && !confirm(b.dataset.confirm)) return;
    b.disabled = true; b.classList.add('is-busy'); toast('Menjalankan perintah… mohon tunggu.', '');
    post(BASE + '/command', { action: b.dataset.cmd }).then(function (j) {
      if (j.data) render(j.data);
      if (j.steps) renderTest(j.steps);
      toast(j.message || (j.ok ? (j.ready === false ? 'Uji coba selesai: ada yang perlu dibenahi.' : 'Berhasil.') : (j.error || 'Gagal.')), j.ok && j.ready !== false ? 'ok' : 'bad');
    }).catch(function () { toast('Koneksi gagal.', 'bad'); }).then(function () { b.disabled = false; b.classList.remove('is-busy'); });
  });

  $('svEvTabs').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    [].forEach.call(this.children, function (c) { c.classList.toggle('on', c === b); });
    evFilter = b.dataset.ev; renderEvents();
  });

  function loadLogs() {
    $('svLogs').innerHTML = '<div class="row"><small>Memuat…</small></div>';
    fetch(BASE + '/logs?node=' + logNode + '&q=' + encodeURIComponent($('svLogQ').value) + '&level=' + $('svLogLvl').value, { credentials: 'same-origin' })
      .then(function (r) { return r.json(); }).then(function (j) {
        if (!j.ok) { $('svLogs').innerHTML = '<div class="row"><b class="l-error">ERROR</b>' + esc(j.error) + '</div>'; return; }
        $('svLogs').innerHTML = j.logs.length ? j.logs.map(function (l) {
          return '<div class="row" data-testid="log-row"><b class="l-' + esc(l.level) + '">' + esc(l.level.toUpperCase()) + '</b><small>' + (l.last ? new Date(l.last * 1000).toLocaleString('id-ID') : '') + ' · ' + esc(l.file) + '</small>' + (l.count > 1 ? '<span class="cnt">×' + l.count + '</span>' : '') + '<pre>' + esc(l.message) + '</pre></div>';
        }).join('') : '<div class="row"><small>✔ Tidak ada error tercatat.</small></div>';
      }).catch(function () { $('svLogs').innerHTML = '<div class="row"><b class="l-error">ERROR</b>Gagal memuat log.</div>'; });
  }
  $('svLogTabs').addEventListener('click', function (e) {
    var b = e.target.closest('button'); if (!b) return;
    [].forEach.call(this.children, function (c) { c.classList.toggle('on', c === b); });
    logNode = b.dataset.node; loadLogs();
  });
  $('svLogLoad').addEventListener('click', loadLogs);
  $('svLogQ').addEventListener('keydown', function (e) { if (e.key === 'Enter') loadLogs(); });
  $('svLogClear').addEventListener('click', function () {
    if (!confirm('Kosongkan file log error di ' + (logNode === 'peer' ? 'server pasangan' : 'server ini') + '?')) return;
    post(BASE + '/clear-logs', { node: logNode }).then(function (j) { toast(j.message || j.error, j.ok ? 'ok' : 'bad'); loadLogs(); });
  });

  try { render(JSON.parse($('svBoot').textContent)); } catch (err) { console.error(err); }
  loadLogs();
  setInterval(function () {
    if (document.hidden) return;
    fetch(BASE + '/data', { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (j) { if (j.ok) render(j.data); }).catch(function () {});
  }, 30000);
})();
