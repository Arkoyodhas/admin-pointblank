/* Pusat Komando — render data live + aksi (scan, blokir IP, target, WA). */
(function () {
  'use strict';
  var root = document.getElementById('cc');
  if (!root) return;
  var BASE = root.dataset.base, CSRF = root.dataset.csrf;
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  var BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
  var KIND_ICON = { bruteforce: 'bi-key-fill', probe: 'bi-bug-fill', flood: 'bi-lightning-charge-fill' };
  var EV_LABEL = { sql_injection: 'SQLi', xss_rce: 'XSS/RCE', path_traversal: 'TRAVERSAL', scanner: 'SCANNER' };

  function hhmm(dt) { if (!dt) return '—'; var d = new Date(String(dt).replace(' ', 'T')); return isNaN(d) ? String(dt).slice(11, 16) : ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2); }
  function ago(ts) { if (!ts) return 'belum pernah'; var s = Math.max(0, Math.round(Date.now() / 1000 - ts)); return s < 60 ? s + ' dtk lalu' : s < 3600 ? Math.round(s / 60) + ' mnt lalu' : Math.round(s / 3600) + ' jam lalu'; }
  function bytes(b) { var u = ['B', 'KB', 'MB', 'GB', 'TB'], i = 0; b = +b || 0; while (b >= 1024 && i < 4) { b /= 1024; i++; } return b.toFixed(1) + ' ' + u[i]; }
  function setStat(id, value, state) { var el = $(id); el.textContent = value; var card = el.parentElement; card.classList.remove('is-ok', 'is-bad', 'is-warn'); if (state) card.classList.add('is-' + state); }

  var skew = 0;
  function tick() {
    var d = new Date(Date.now() + skew), tz = { timeZone: 'Asia/Jakarta' };
    $('ccClock').textContent = d.toLocaleTimeString('id-ID', Object.assign({ hour12: false }, tz)) + ' WIB';
    $('ccDate').textContent = d.toLocaleDateString('id-ID', Object.assign({ weekday: 'long', day: 'numeric', month: 'short', year: 'numeric' }, tz));
  }

  function toast(msg, kind) {
    var t = $('ccToast'); t.textContent = msg; t.className = 'cc-toast show ' + (kind || '');
    clearTimeout(toast._t); toast._t = setTimeout(function () { t.className = 'cc-toast'; }, 4200);
  }

  function post(action, data) {
    var fd = new FormData(); fd.append('csrf_token', CSRF);
    Object.keys(data || {}).forEach(function (k) { fd.append(k, data[k]); });
    return fetch(BASE + '/' + action, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); });
  }

  function renderScore(sc) {
    $('ccScore').textContent = sc.value; $('ccRank').textContent = sc.rank;
    var arc = $('ccScoreArc'); arc.style.strokeDashoffset = 326.7 * (1 - sc.value / 100);
    arc.style.stroke = sc.value >= 75 ? 'var(--grn)' : sc.value >= 50 ? 'var(--org)' : 'var(--red)';
    $('ccScoreNotes').innerHTML = sc.notes.length ? sc.notes.slice(0, 5).map(function (n) { return '<li>' + esc(n) + '</li>'; }).join('') : '<li class="ok">Semua sistem aman</li>';
  }

  function renderSelf(s, st) {
    var webBad = s.web === 'down', dbBad = s.db !== 'up', bad = webBad || dbBad;
    setStat('stWeb', webBad ? 'DOWN' : s.web === 'up' ? 'ONLINE' : 'STANDBY', webBad ? 'bad' : s.web === 'up' ? 'ok' : 'warn');
    $('stWebSub').textContent = s.web_code ? 'HTTP ' + s.web_code : 'menunggu scan';
    setStat('stMs', s.web_ms || s.db_ms || '—', s.web_ms > 3000 ? 'warn' : null);
    setStat('stUp', s.uptime == null ? '—' : s.uptime, s.uptime == null ? null : s.uptime >= 99 ? 'ok' : s.uptime >= 95 ? 'warn' : 'bad');
    $('ccHeadline').textContent = bad ? 'DALAM BAHAYA' : 'SEMUA SISTEM SIAP';
    $('ccHeadline').style.color = bad ? 'var(--red)' : 'var(--grn)';
    $('ccRadar').classList.toggle('is-bad', bad);
    var chip = $('ccSelfChip'); chip.textContent = bad ? 'ALERT' : 'NORMAL'; chip.className = 'cc-chip ' + (bad ? 'bad' : 'ok');
    var diskCls = s.disk_pct >= 90 ? 'bad' : s.disk_pct >= 75 ? 'warn' : 'ok';
    $('ccSelfList').innerHTML = [
      ['Website', '<b class="' + (webBad ? 'bad' : s.web === 'up' ? 'ok' : 'warn') + '">' + (webBad ? 'DOWN' : s.web === 'up' ? 'AKTIF · ' + s.web_ms + ' ms' : 'BELUM DICEK') + '</b>'],
      ['Database', '<b class="' + (dbBad ? 'bad' : 'ok') + '">' + (dbBad ? 'ERROR' : 'OK · ' + s.db_ms + ' ms') + '</b>'],
      ['Disk', '<b class="' + diskCls + '">' + s.disk_pct + '% · sisa ' + bytes(s.disk_free) + '</b>'],
      ['Beban CPU', '<b>' + s.load + '</b>'],
      ['PHP', '<b>' + esc(s.php) + ' · ' + s.memory + ' MB</b>'],
      ['Cek terakhir', '<b>' + esc(s.web_checked ? hhmm(s.web_checked) : '—') + '</b>']
    ].map(function (r) { return '<li><span>' + r[0] + '</span>' + r[1] + '</li>'; }).join('');
    var sp = s.spark || [], max = Math.max.apply(null, sp.map(function (p) { return p.ms; }).concat([1]));
    $('ccSelfSpark').innerHTML = sp.length ? sp.map(function (p) { return '<i class="' + (p.up ? '' : 'down') + '" style="height:' + Math.max(6, Math.round(p.ms / max * 100)) + '%" title="' + p.ms + ' ms"></i>'; }).join('') : '<span class="cc-spark-empty">Riwayat respons muncul setelah beberapa kali scan.</span>';
  }

  function renderThreats(list, events, st) {
    var active = list.filter(function (t) { return !t.blocked; }).length;
    setStat('stThreat', active, active ? 'bad' : 'ok');
    $('stThreatSub').textContent = st.failed_logins + ' login gagal · ' + st.probes + ' probe';
    $('ccThreatChip').textContent = active + ' AKTIF'; $('ccThreatChip').className = 'cc-chip ' + (active ? 'bad' : 'ok');
    $('ccThreats').innerHTML = list.length ? list.map(function (t, i) {
      return '<div class="cc-kill sev' + t.severity + (t.blocked ? ' is-blocked' : '') + '" style="animation-delay:' + (i * 40) + 'ms" data-testid="threat-item">' +
        '<span class="sev"></span><div><strong><i class="bi ' + (KIND_ICON[t.kind] || 'bi-exclamation-triangle') + '"></i> ' + esc(t.label) + ' <span class="ip">' + esc(t.ip) + '</span></strong>' +
        '<small>' + t.count + 'x · terakhir ' + hhmm(t.last_at) + ' · ' + esc(String(t.sample || '').slice(0, 90)) + '</small></div>' +
        (t.blocked ? '<button class="cc-btn cc-btn-sm" data-unblock="' + esc(t.ip) + '" data-testid="threat-unblock-btn">BUKA</button>'
                   : '<button class="cc-btn cc-btn-danger" data-block="' + esc(t.ip) + '" data-reason="' + esc(t.label) + '" data-testid="threat-block-btn"><i class="bi bi-slash-circle"></i> BLOKIR</button>') + '</div>';
    }).join('') : '<div class="cc-empty" data-testid="threat-empty"><i class="bi bi-shield-check"></i>Zona aman. Tidak ada ancaman terdeteksi dalam 24 jam.</div>';
    $('ccEvents').innerHTML = events.length ? events.map(function (e) { return '<div><b style="color:var(--org2)">' + hhmm(e.created_at) + '</b> [' + (EV_LABEL[e.type] || e.type) + '] <span style="color:var(--cyan)">' + esc(e.ip) + '</span> ' + esc(e.path) + '</div>'; }).join('') : '<div>Belum ada catatan.</div>';
  }

  function renderMissions(d) {
    $('ccAgenda').innerHTML = d.agenda.length ? d.agenda.map(function (a) {
      return '<div class="cc-mission"><time>' + (a.start_time ? esc(a.start_time.slice(0, 5)) : 'HARI INI') + '</time><div><b>' + esc(a.title) + '</b><small>' + esc(a.location || 'Lokasi belum diisi') + '</small></div></div>';
    }).join('') : '<div class="cc-empty"><i class="bi bi-calendar-check"></i>Tidak ada agenda hari ini.</div>';
    $('ccMissions').innerHTML = d.missions.map(function (m) {
      return '<a class="cc-task' + (m.count ? '' : ' done') + '" href="' + esc(m.href) + '" data-testid="mission-task-' + esc(m.key) + '"><i class="bi ' + esc(m.icon) + '"></i><span>' + esc(m.label) + '</span><b>' + (m.count || '✓') + '</b></a>';
    }).join('');
    $('ccUpcoming').innerHTML = d.upcoming.length ? d.upcoming.map(function (a) {
      var dt = new Date(a.event_date + 'T00:00'); return '<div class="cc-mission"><time>' + dt.getDate() + ' ' + BULAN[dt.getMonth()] + '</time><div><b>' + esc(a.title) + '</b><small>' + esc((a.start_time ? a.start_time.slice(0, 5) + ' · ' : '') + (a.location || '')) + '</small></div></div>';
    }).join('') : '<small style="font-family:var(--f-mono);color:var(--mut)">Belum ada agenda terjadwal.</small>';
  }

  function renderWeather(w) {
    if (!w) { $('ccWeatherCity').textContent = 'OFFLINE'; $('ccWeather').innerHTML = '<div class="cc-empty"><i class="bi bi-cloud-slash" style="color:var(--mut)"></i>Data cuaca tidak tersedia. Periksa nama kota di pengaturan atau koneksi server.</div>'; return; }
    $('ccWeatherCity').textContent = w.city.toUpperCase();
    $('ccWeather').innerHTML = '<div class="cc-wx-now"><i class="bi ' + esc(w.icon) + '"></i><div><b>' + w.temp + '°</b><span>' + esc(w.text) + '</span><small>Terasa ' + w.feels + '° · Lembap ' + w.humidity + '% · Angin ' + w.wind + ' km/j</small></div></div>' +
      '<div class="cc-wx-days">' + w.days.map(function (d) {
        return '<div class="cc-wx-day" data-testid="weather-day"><small>' + esc(d.label.toUpperCase()) + '</small><i class="bi ' + esc(d.icon) + '"></i><b>' + d.min + '° / ' + d.max + '°</b><em>' + esc(d.text) + '<br>Hujan ' + d.rain + '% · UV ' + d.uv + '</em></div>';
      }).join('') + '</div><small style="display:block;margin-top:10px;font:500 .66rem var(--f-mono);color:var(--mut)">Diperbarui ' + esc(w.at) + ' · Open-Meteo</small>';
  }

  function renderMonitors(list) {
    $('ccMonChip').textContent = list.length + ' TARGET';
    $('ccMonitors').innerHTML = list.length ? list.map(function (m) {
      var st = +m.is_active ? m.last_status : 'off';
      return '<div class="cc-mon" data-testid="monitor-item"><span class="dot ' + esc(st) + '"></span><div><b>' + esc(m.name) + '</b><small>' + esc(m.url) + '</small><small>' +
        (+m.is_active ? (st === 'down' ? '<span style="color:var(--red)">DOWN · ' + esc(m.last_error || '') + '</span>' : st === 'up' ? m.last_ms + ' ms' : 'menunggu') + (m.uptime != null ? ' · uptime ' + m.uptime + '%' : '') : 'dijeda') + '</small></div>' +
        '<div class="cc-mon-act"><button class="cc-icon" data-toggle-mon="' + m.id + '" title="Jeda / aktifkan" data-testid="monitor-toggle-btn"><i class="bi ' + (+m.is_active ? 'bi-pause-fill' : 'bi-play-fill') + '"></i></button><button class="cc-icon" data-del-mon="' + m.id + '" title="Hapus" data-testid="monitor-delete-btn"><i class="bi bi-trash3"></i></button></div></div>';
    }).join('') : '<div class="cc-empty"><i class="bi bi-plus-circle" style="color:var(--org)"></i>Tambahkan alamat lain (mis. aplikasi kabupaten) untuk dipantau.</div>';
  }

  function renderActivity(list) {
    $('ccActivity').innerHTML = list.map(function (a) {
      var bad = /gagal|block|delete|hapus/i.test(a.action);
      return '<div class="' + (bad ? 'bad' : '') + '"><time>' + hhmm(a.created_at) + '</time><span><em>' + esc(a.action.toUpperCase()) + '</em> ' + esc(a.name || 'Sistem') + ' — ' + esc(String(a.description || '').slice(0, 120)) + '</span></div>';
    }).join('') || '<div><span>Belum ada aktivitas.</span></div>';
  }

  function renderLogistics(d) {
    var bk = d.backup, mg = d.migration, cronAge = d.cron_last ? Date.now() / 1000 - d.cron_last : Infinity;
    $('ccLogistics').innerHTML = [
      ['Backup terakhir', bk ? '<b>' + esc(bk.at) + '</b>' : '<b class="warn">Belum ada</b>'],
      ['Paket migrasi', mg ? (mg.ok ? '<b class="ok">' + esc(mg.at) + '</b>' : '<b class="bad" title="' + esc(mg.error || '') + '">GAGAL · ' + esc(mg.at) + '</b>') : '<b>—</b>'],
      ['Pemantauan otomatis', '<b class="' + (cronAge < 900 ? 'ok' : 'warn') + '">' + ago(d.cron_last) + '</b>'],
      ['WhatsApp Fonnte', '<b class="' + (d.wa.enabled ? 'ok' : 'bad') + '">' + (d.wa.enabled ? 'AKTIF' : 'NONAKTIF') + '</b>'],
      ['Penerima WA', '<b>' + (d.wa.targets.length ? esc(d.wa.targets.join(', ')) : '<span class="bad">belum ada</span>') + '</b>'],
      ['Ringkasan harian', d.summary_last ? (String(d.summary_status || 'ok').indexOf('gagal') === 0 ? '<b class="bad" title="' + esc(d.summary_status) + '">GAGAL · ' + esc(d.summary_last) + '</b>' : '<b class="ok">' + esc(d.summary_last) + '</b>') : '<b>—</b>'],
      ['IP diblokir', '<b>' + d.stats.blocked + '</b>']
    ].map(function (r) { return '<li><span>' + r[0] + '</span>' + r[1] + '</li>'; }).join('');
  }

  function render(d) {
    if (d.now) { var srv = Date.parse(d.now); if (!isNaN(srv)) skew = srv - Date.now(); }
    renderScore(d.score); renderSelf(d.self, d.stats); renderThreats(d.threats, d.events, d.stats);
    setStat('stVis', d.stats.visitors_today, null); $('stVisSub').textContent = d.stats.views_today + ' tayangan';
    renderMissions(d); renderWeather(d.weather); renderMonitors(d.monitors); renderActivity(d.activity); renderLogistics(d);
    $('ccLastScan').textContent = ago(d.cron_last).toUpperCase();
  }

  function refresh() {
    if (document.hidden) return;
    fetch(BASE + '/data', { credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); }).then(function (j) { if (j && j.ok) render(j.data); }).catch(function () { $('ccHeadline').textContent = 'KONEKSI TERPUTUS'; $('ccHeadline').style.color = 'var(--red)'; });
  }

  function busy(btn, on) { btn.disabled = on; btn.classList.toggle('is-busy', on); }
  function act(btn, action, data, okMsg) {
    busy(btn, true);
    return post(action, data).then(function (j) {
      if (j.data) render(j.data);
      toast(j.message || (j.ok ? okMsg : (j.error || 'Gagal.')), j.ok ? 'ok' : 'bad');
    }).catch(function () { toast('Koneksi gagal. Coba lagi.', 'bad'); }).then(function () { busy(btn, false); });
  }

  $('ccScanBtn').addEventListener('click', function () { act(this, 'scan', {}, 'Scan selesai.'); });
  $('ccSummaryBtn').addEventListener('click', function () { if (confirm('Kirim ringkasan harian ke WhatsApp sekarang?')) act(this, 'summary-now', {}, 'Ringkasan terkirim.'); });
  $('ccTestWa').addEventListener('click', function () { act(this, 'test-wa', {}, 'Pesan tes terkirim.'); });
  $('ccMonForm').addEventListener('submit', function (e) {
    e.preventDefault(); var f = this, btn = f.querySelector('button');
    act(btn, 'monitor-add', { name: f.name.value, url: f.url.value }, 'Target ditambahkan.').then(function () { f.reset(); });
  });
  root.addEventListener('click', function (e) {
    var b = e.target.closest('[data-block],[data-unblock],[data-del-mon],[data-toggle-mon]'); if (!b) return;
    if (b.dataset.block) { if (confirm('Blokir IP ' + b.dataset.block + '? Pengunjung dari IP ini tidak bisa membuka website.')) act(b, 'block-ip', { ip: b.dataset.block, reason: b.dataset.reason }, 'IP diblokir.'); }
    else if (b.dataset.unblock) act(b, 'unblock-ip', { ip: b.dataset.unblock }, 'Blokir dibuka.');
    else if (b.dataset.delMon) { if (confirm('Hapus target ini?')) act(b, 'monitor-delete', { id: b.dataset.delMon }, 'Target dihapus.'); }
    else if (b.dataset.toggleMon) act(b, 'monitor-toggle', { id: b.dataset.toggleMon }, 'Status target diubah.');
  });

  tick(); setInterval(tick, 1000);
  try { render(JSON.parse($('ccBoot').textContent)); } catch (err) { console.error(err); }
  setInterval(refresh, 20000);
  setTimeout(refresh, 1500);
  document.addEventListener('visibilitychange', function () { if (!document.hidden) refresh(); });
})();
