/* Dynamic Island — pil kiri bawah, panel menu, HUD, bintang terbang, to-do, pomodoro, jadwal sholat. */
(function () {
  'use strict';
  const C = window.DESA_ISLAND;
  const root = document.getElementById('dIsland');
  if (!C || !root) return;

  const $ = (s, c) => (c || document).querySelector(s);
  const $$ = (s, c) => Array.prototype.slice.call((c || document).querySelectorAll(s));
  const esc = (s) => String(s == null ? '' : s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
  const pad = (n) => String(n).padStart(2, '0');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const LS = {
    get(k, d) { try { const v = localStorage.getItem('di_' + k); return v == null ? d : JSON.parse(v); } catch (e) { return d; } },
    set(k, v) { try { localStorage.setItem('di_' + k, JSON.stringify(v)); } catch (e) {} }
  };
  const rawGet = (k) => { try { return JSON.parse(localStorage.getItem(k) || '[]'); } catch (e) { return []; } };
  const rawSet = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };

  const pill = $('#diPill'), idle = $('#diIdle'), act = $('#diAct'), panel = $('#diPanel'), body = $('#diBody');
  const tabKeys = C.tabs.map((t) => t.key);
  const has = (k) => tabKeys.indexOf(k) !== -1;

  /* ---------- Preferensi pengguna (per perangkat) ---------- */
  const defPrefs = { theme: C.theme, accent: C.accent, material: 'glass', pill: C.pill, size: 'regular', seconds: false, fs: 100, mascot: true,
    widgets: {},
    hud: { announce: true, prayer: true, pomodoro: true, sound: true, remind: C.prayer.remind } };
  const saved = LS.get('prefs', {});
  const prefs = Object.assign({}, defPrefs, saved, { widgets: Object.assign({}, defPrefs.widgets, saved.widgets), hud: Object.assign({}, defPrefs.hud, saved.hud) });
  const savePrefs = () => { LS.set('prefs', prefs); applyPrefs(); };
  const mqDark = window.matchMedia('(prefers-color-scheme: dark)');
  function applyPrefs() {
    root.dataset.theme = prefs.theme === 'auto' ? (mqDark.matches ? 'dark' : 'light') : prefs.theme;
    root.dataset.material = prefs.material;
    root.dataset.size = prefs.size;
    root.style.setProperty('--di-accent', prefs.accent);
    root.style.setProperty('--di-fs', String(prefs.fs / 100));
  }
  mqDark.addEventListener && mqDark.addEventListener('change', applyPrefs);
  applyPrefs();

  /* ---------- Waktu desa ---------- */
  const TZ = Number(C.prayer.tz) || 7;
  const vnow = () => new Date(Date.now() + TZ * 3600e3);
  const DAYS = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
  const clock = (d, sec) => pad(d.getUTCHours()) + ':' + pad(d.getUTCMinutes()) + (sec ? ':' + pad(d.getUTCSeconds()) : '');
  const dateLong = (d) => DAYS[d.getUTCDay()] + ', ' + d.getUTCDate() + ' ' + MONTHS[d.getUTCMonth()] + ' ' + d.getUTCFullYear();
  function hijri(d) {
    try { return new Intl.DateTimeFormat('id-ID-u-ca-islamic-umalqura', { day: 'numeric', month: 'long', year: 'numeric', timeZone: 'UTC' }).format(d); } catch (e) { return ''; }
  }
  function greet(h) { return h < 11 ? 'Selamat pagi' : h < 15 ? 'Selamat siang' : h < 18 ? 'Selamat sore' : 'Selamat malam'; }
  const dayKey = () => { const d = vnow(); return d.getUTCFullYear() + '-' + pad(d.getUTCMonth() + 1) + '-' + pad(d.getUTCDate()); };

  /* ---------- Jadwal sholat (perhitungan astronomis, parameter Kemenag) ---------- */
  const PRAY_NAMES = { imsak: 'Imsak', fajr: 'Subuh', sunrise: 'Terbit', dhuhr: 'Dzuhur', asr: 'Ashar', maghrib: 'Maghrib', isha: 'Isya' };
  const PRAY_ORDER = ['imsak', 'fajr', 'sunrise', 'dhuhr', 'asr', 'maghrib', 'isha'];
  const SALAH = ['fajr', 'dhuhr', 'asr', 'maghrib', 'isha'];
  function calcPrayer(y, m, d) {
    const lat = C.prayer.lat, lng = C.prayer.lng;
    if (lat == null || lng == null) return null;
    const r = (x) => x * Math.PI / 180, g = (x) => x * 180 / Math.PI;
    const sin = (x) => Math.sin(r(x)), cos = (x) => Math.cos(r(x)), tan = (x) => Math.tan(r(x));
    const asin = (x) => g(Math.asin(x)), acos = (x) => g(Math.acos(Math.max(-1, Math.min(1, x)))), atan2 = (a, b) => g(Math.atan2(a, b)), acot = (x) => g(Math.atan(1 / x));
    const fix = (a, b) => { a = a - b * Math.floor(a / b); return a < 0 ? a + b : a; };
    let Y = y, M = m;
    if (M <= 2) { Y -= 1; M += 12; }
    const A = Math.floor(Y / 100), B = 2 - A + Math.floor(A / 4);
    const JD = Math.floor(365.25 * (Y + 4716)) + Math.floor(30.6001 * (M + 1)) + d + B - 1524.5 - lng / (15 * 24);
    const sun = (j) => {
      const D = j - 2451545, gg = fix(357.529 + 0.98560028 * D, 360), q = fix(280.459 + 0.98564736 * D, 360);
      const L = fix(q + 1.915 * sin(gg) + 0.020 * sin(2 * gg), 360), e = 23.439 - 0.00000036 * D;
      const RA = atan2(cos(e) * sin(L), cos(L)) / 15;
      return { decl: asin(sin(e) * sin(L)), eqt: q / 15 - fix(RA, 24) };
    };
    const mid = (t) => fix(12 - sun(JD + t).eqt, 24);
    const ang = (a, t, ccw) => { const s = sun(JD + t); const T = acos((-sin(a) - sin(s.decl) * sin(lat)) / (cos(s.decl) * cos(lat))) / 15; return mid(t) + (ccw ? -T : T); };
    const asr = (f, t) => { const s = sun(JD + t); return ang(-acot(f + tan(Math.abs(lat - s.decl))), t); };
    let t = { fajr: 5, sunrise: 6, dhuhr: 12, asr: 13, maghrib: 18, isha: 18 };
    for (let i = 0; i < 2; i++) {
      const p = (k) => t[k] / 24;
      t = { fajr: ang(C.prayer.fajr, p('fajr'), true), sunrise: ang(0.833, p('sunrise'), true), dhuhr: mid(p('dhuhr')), asr: asr(1, p('asr')), maghrib: ang(0.833, p('maghrib')), isha: ang(C.prayer.isha, p('isha')) };
    }
    const adj = TZ - lng / 15, ih = (C.prayer.ihtiyat || 0) / 60, out = {};
    Object.keys(t).forEach((k) => { out[k] = t[k] + adj + (k === 'sunrise' ? -ih : ih); });
    out.imsak = out.fajr - 10 / 60;
    return out;
  }
  const hm = (h) => { let mins = Math.round(h * 60); mins = ((mins % 1440) + 1440) % 1440; return pad(Math.floor(mins / 60)) + ':' + pad(mins % 60); };
  let prayCache = { key: '', times: null };
  function prayToday() {
    const k = dayKey();
    if (prayCache.key !== k) { const d = vnow(); prayCache = { key: k, times: calcPrayer(d.getUTCFullYear(), d.getUTCMonth() + 1, d.getUTCDate()) }; }
    return prayCache.times;
  }
  function nextPrayer() {
    const t = prayToday();
    if (!t) return null;
    const d = vnow(), nowH = d.getUTCHours() + d.getUTCMinutes() / 60 + d.getUTCSeconds() / 3600;
    for (const k of SALAH) if (t[k] > nowH) return { key: k, name: PRAY_NAMES[k], at: t[k], left: t[k] - nowH };
    const tm = new Date(d.getTime() + 86400e3), t2 = calcPrayer(tm.getUTCFullYear(), tm.getUTCMonth() + 1, tm.getUTCDate());
    return { key: 'fajr', name: PRAY_NAMES.fajr, at: t2.fajr, left: t2.fajr + 24 - nowH };
  }
  const leftTxt = (h) => { const m = Math.max(0, Math.round(h * 60)); return m >= 60 ? Math.floor(m / 60) + 'j ' + (m % 60) + 'm' : m + ' mnt'; };
  function qibla() {
    const lat = C.prayer.lat, lng = C.prayer.lng;
    if (lat == null) return null;
    const r = (x) => x * Math.PI / 180, kl = r(21.4225), kg = r(39.8262), la = r(lat), dl = kg - r(lng);
    const b = Math.atan2(Math.sin(dl), Math.cos(la) * Math.tan(kl) - Math.sin(la) * Math.cos(dl)) * 180 / Math.PI;
    return Math.round((b + 360) % 360);
  }

  /* ---------- Suara ---------- */
  let actx = null;
  function chime(notes) {
    if (!prefs.hud.sound) return;
    try {
      actx = actx || new (window.AudioContext || window.webkitAudioContext)();
      (notes || [880, 1320]).forEach((f, i) => {
        const o = actx.createOscillator(), g = actx.createGain(), t = actx.currentTime + i * 0.16;
        o.type = 'sine'; o.frequency.value = f;
        g.gain.setValueAtTime(0.0001, t); g.gain.exponentialRampToValueAtTime(0.18, t + 0.02); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.5);
        o.connect(g); g.connect(actx.destination); o.start(t); o.stop(t + 0.55);
      });
    } catch (e) {}
  }

  /* ---------- Morph pil (gaya Dynamic Island) ---------- */
  function morph(change) {
    const w1 = pill.offsetWidth, h1 = pill.offsetHeight;
    change();
    const w2 = pill.offsetWidth, h2 = pill.offsetHeight;
    if (reduce || !pill.animate || (w1 === w2 && h1 === h2)) return;
    pill.animate([{ width: w1 + 'px', height: h1 + 'px' }, { width: w2 + 'px', height: h2 + 'px' }], { duration: 520, easing: 'cubic-bezier(.34,1.32,.5,1)' });
  }
  const hudQueue = [];
  let hudBusy = false, hudAction = null;
  function hud(title, text, icon, action, color) {
    hudQueue.push({ title, text, icon, action, color });
    if (!hudBusy) nextHud();
  }
  function nextHud() {
    const h = hudQueue.shift();
    if (!h) { hudBusy = false; return; }
    if (root.classList.contains('is-open')) { hudQueue.unshift(h); setTimeout(nextHud, 1500); return; }
    hudBusy = true; hudAction = h.action || null;
    morph(() => {
      act.innerHTML = '<span class="di-act-ic"' + (h.color ? ' style="background:' + esc(h.color) + '"' : '') + '><i class="bi ' + esc(h.icon || 'bi-bell-fill') + '"></i></span><span><b>' + esc(h.title) + '</b>' + (h.text ? '<small>' + esc(h.text) + '</small>' : '') + '</span>' + (h.action ? '<i class="bi bi-chevron-right di-act-go"></i>' : '');
      idle.hidden = true; act.hidden = false; root.classList.add('is-live');
    });
    setTimeout(() => {
      morph(() => { act.hidden = true; idle.hidden = false; root.classList.remove('is-live'); });
      hudAction = null;
      setTimeout(nextHud, 600);
    }, 4600);
  }

  /* ---------- Data: notifikasi ---------- */
  let notifs = [];
  const SEEN_KEY = 'desa_nw_seen';
  const unseenCount = () => { const s = rawGet(SEEN_KEY); return notifs.filter((n) => s.indexOf(n.id) === -1).length; };
  function updateBadges() {
    const n = has('notifications') ? unseenCount() : 0, b = $('#diBadge');
    b.hidden = !n; b.textContent = n > 9 ? '9+' : String(n);
    $('#diHandle').classList.toggle('has-new', n > 0);
    const set = (k, v) => { const el = $('.di-tab[data-tab="' + k + '"] .di-tab-badge', root); if (el) { el.hidden = !v; el.textContent = v; } };
    set('notifications', n || '');
    set('todo', todos.filter((t) => !t.done).length || '');
  }
  function loadNotifs() {
    if (!C.notifUrl) return;
    fetch(C.notifUrl, { cache: 'no-store' }).then((r) => r.json()).then((d) => {
      if (!d || !Array.isArray(d.items)) return;
      notifs = d.items;
      updateBadges();
      if (current === 'notifications' || current === 'widgets' || current === 'general') render(current, true);
      if (C.hud.announce && prefs.hud.announce) {
        const shown = LS.get('hudSeen', []), seen = rawGet(SEEN_KEY);
        const fresh = notifs.filter((n) => seen.indexOf(n.id) === -1 && shown.indexOf(n.id) === -1).sort((a, b) => (b.important ? 1 : 0) - (a.important ? 1 : 0))[0];
        if (fresh) {
          LS.set('hudSeen', shown.concat(fresh.id).slice(-60));
          setTimeout(() => hud(fresh.important ? 'Pengumuman Penting' : (fresh.type === 'berita' ? 'Berita terbaru' : fresh.type === 'agenda' ? 'Agenda desa' : 'Pengumuman desa'), fresh.title, fresh.important ? 'bi-exclamation-circle-fill' : 'bi-megaphone-fill', () => open('notifications'), fresh.important ? '#ff453a' : '#ff9f0a'), 2500);
        }
      }
    }).catch(() => {});
  }

  /* ---------- Data: to-do & pomodoro ---------- */
  let todos = LS.get('todos', []);
  const saveTodos = () => { LS.set('todos', todos); updateBadges(); };
  const P = Object.assign({ mode: 'work', running: false, endAt: 0, left: 0, cycles: 0, day: '', work: C.pomo.work, brk: C.pomo.brk }, LS.get('pomo', {}));
  if (!P.left) P.left = P.work * 60;
  const savePomo = () => LS.set('pomo', P);
  const pomoTotal = () => (P.mode === 'work' ? P.work : P.brk) * 60;
  const pomoLeft = () => P.running ? Math.max(0, Math.round((P.endAt - Date.now()) / 1000)) : P.left;
  const mmss = (s) => pad(Math.floor(s / 60)) + ':' + pad(s % 60);
  function pomoStart() { P.endAt = Date.now() + pomoLeft() * 1000; P.running = true; savePomo(); }
  function pomoPause() { P.left = pomoLeft(); P.running = false; savePomo(); }
  function pomoReset() { P.running = false; P.left = pomoTotal(); savePomo(); }
  function pomoSwitch(auto) {
    if (P.mode === 'work') { if (P.day !== dayKey()) { P.day = dayKey(); P.cycles = 0; } P.cycles++; }
    P.mode = P.mode === 'work' ? 'break' : 'work'; P.running = !!auto; P.left = pomoTotal(); P.endAt = Date.now() + P.left * 1000; savePomo();
  }

  /* ---------- Panel ---------- */
  let current = null;
  const tabOf = (k) => C.tabs.find((t) => t.key === k) || C.tabs[0];
  const buzz = () => { try { if (navigator.vibrate) navigator.vibrate(8); } catch (e) {} };
  let peekT = null;
  function peek(ms) {
    root.classList.add('is-peek'); clearTimeout(peekT);
    if (ms) peekT = setTimeout(() => { if (!root.matches(':hover') || !matchMedia('(hover:hover)').matches) root.classList.remove('is-peek'); }, ms);
  }
  function unpeek() { clearTimeout(peekT); root.classList.remove('is-peek'); }
  root.addEventListener('mouseenter', () => { if (matchMedia('(hover:hover)').matches) peek(0); });
  root.addEventListener('mouseleave', () => { if (!root.classList.contains('is-open') && matchMedia('(hover:hover)').matches) { clearTimeout(peekT); peekT = setTimeout(unpeek, 450); } });
  function open(tab) {
    buzz(); hideBuddy(); peek(0);
    root.classList.add('is-open'); pill.setAttribute('aria-expanded', 'true');
    render(tab || current || C.defaultTab);
    setTimeout(() => document.addEventListener('pointerdown', outside), 0);
  }
  function close() {
    root.classList.remove('is-open'); pill.setAttribute('aria-expanded', 'false');
    document.removeEventListener('pointerdown', outside);
    peek(1600);
  }
  function outside(e) { if (!root.contains(e.target)) { close(); unpeek(); } }
  pill.addEventListener('click', () => {
    if (hudAction) { const a = hudAction; hudAction = null; a(); return; }
    root.classList.contains('is-open') ? close() : open();
  });
  $('#diHandle').addEventListener('click', () => { buzz(); peek(5000); });
  let sx = null, sy = 0;
  root.addEventListener('touchstart', (e) => {
    sx = e.target.closest('.di-pill,.di-handle,.di-main-head') ? e.touches[0].clientX : null; sy = e.touches[0].clientY;
  }, { passive: true });
  root.addEventListener('touchend', (e) => {
    if (sx == null) return;
    const t = e.changedTouches[0], dx = t.clientX - sx, dy = Math.abs(t.clientY - sy); sx = null;
    if (dy > 40 || Math.abs(dx) < 45) return;
    if (dx > 0 && !root.classList.contains('is-open')) open();
    else if (dx < 0) { if (root.classList.contains('is-open')) close(); unpeek(); }
  }, { passive: true });
  function moveInk(b) {
    const ink = $('.di-ink', root);
    if (!ink) return;
    ink.style.width = b.offsetWidth + 'px'; ink.style.height = b.offsetHeight + 'px';
    ink.style.transform = 'translate(' + b.offsetLeft + 'px,' + b.offsetTop + 'px)';
    const side = b.parentNode;
    if (side.scrollWidth > side.clientWidth + 2) side.scrollTo({ left: b.offsetLeft - side.clientWidth / 2 + b.offsetWidth / 2, behavior: 'smooth' });
  }
  window.addEventListener('resize', () => { const b = $('.di-tab.is-on', root); if (b) moveInk(b); }, { passive: true });
  $('#diClose').addEventListener('click', close);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && root.classList.contains('is-open')) { close(); pill.focus(); } });
  $$('.di-tab', root).forEach((b) => b.addEventListener('click', () => render(b.dataset.tab)));

  function render(key, quiet) {
    if (!has(key)) key = C.defaultTab;
    const t = tabOf(key), prevIdx = tabKeys.indexOf(current);
    current = t.key;
    $$('.di-tab', root).forEach((b) => { const on = b.dataset.tab === current; b.classList.toggle('is-on', on); b.setAttribute('aria-selected', on ? 'true' : 'false'); if (on) moveInk(b); });
    body.style.setProperty('--dx', (tabKeys.indexOf(current) < prevIdx ? -1 : 1) * 22 + 'px');
    $('#diTitle').textContent = t.label;
    $('#diSub').textContent = t.sub;
    body.innerHTML = (VIEWS[current] || VIEWS.general)();
    if (!quiet) { body.classList.remove('is-swap'); void body.offsetWidth; body.classList.add('is-swap'); body.scrollTop = 0; }
    (BIND[current] || function () {})();
    if (current === 'notifications') { rawSet(SEEN_KEY, Array.from(new Set(rawGet(SEEN_KEY).concat(notifs.map((n) => n.id))))); setTimeout(updateBadges, 1200); }
    tick();
  }

  /* UI kecil */
  const sw = (id, on, tid) => '<button type="button" class="di-sw" role="switch" aria-checked="' + (on ? 'true' : 'false') + '" data-sw="' + id + '" data-testid="island-sw-' + (tid || id) + '"></button>';
  const seg = (id, opts, cur) => '<div class="di-seg" data-seg="' + id + '">' + opts.map((o) => '<button type="button" data-v="' + o[0] + '" class="' + (String(cur) === String(o[0]) ? 'is-on' : '') + '" data-testid="island-seg-' + id + '-' + o[0] + '">' + esc(o[1]) + '</button>').join('') + '</div>';
  const row = (title, sub, ctl) => '<div class="di-row"><span>' + title + (sub ? '<small>' + sub + '</small>' : '') + '</span>' + ctl + '</div>';
  function bindPrefs(after) {
    $$('[data-sw]', body).forEach((b) => b.addEventListener('click', () => {
      const path = b.dataset.sw.split('.'), on = b.getAttribute('aria-checked') !== 'true';
      if (path.length === 2) prefs[path[0]][path[1]] = on; else prefs[path[0]] = on;
      b.setAttribute('aria-checked', on ? 'true' : 'false'); savePrefs(); after && after();
    }));
    $$('[data-seg]', body).forEach((g) => $$('button', g).forEach((b) => b.addEventListener('click', () => {
      const path = g.dataset.seg.split('.'), v = isNaN(b.dataset.v) ? b.dataset.v : Number(b.dataset.v);
      if (path.length === 2) prefs[path[0]][path[1]] = v; else prefs[path[0]] = v;
      $$('button', g).forEach((x) => x.classList.toggle('is-on', x === b)); savePrefs(); tick(); after && after();
    })));
  }
  const ago = (s) => {
    const t = new Date(String(s || '').replace(' ', 'T'));
    if (isNaN(t)) return '';
    const d = Math.floor((Date.now() - t.getTime()) / 1000);
    if (d < 3600) return Math.max(1, Math.floor(d / 60)) + ' menit lalu';
    if (d < 86400) return Math.floor(d / 3600) + ' jam lalu';
    return Math.floor(d / 86400) + ' hari lalu';
  };
  const NT_IC = { berita: 'bi-newspaper', pengumuman: 'bi-megaphone-fill', agenda: 'bi-calendar-event-fill' };
  function notifList(items) {
    const seen = rawGet(SEEN_KEY);
    if (!items.length) return '<div class="di-empty"><i class="bi bi-bell-slash"></i>Belum ada pengumuman baru.</div>';
    return '<div class="di-group">' + items.map((n) => '<a class="di-nt' + (n.important ? ' imp' : '') + (seen.indexOf(n.id) === -1 ? ' unread' : '') + '" data-type="' + esc(n.type) + '" href="' + esc(n.url) + '" data-testid="island-notif-item"><i class="bi ' + (n.important ? 'bi-exclamation-circle-fill' : (NT_IC[n.type] || 'bi-bell-fill')) + '"></i><span><b>' + esc(n.title) + '</b>' + (n.excerpt ? '<small>' + esc(n.excerpt) + '</small>' : '') + '<em>' + (n.important ? 'PENTING · ' : '') + ago(n.time) + '</em></span></a>').join('') + '</div>';
  }
  function calendarHtml() {
    const d = vnow(), y = d.getUTCFullYear(), m = d.getUTCMonth(), today = d.getUTCDate();
    const first = new Date(Date.UTC(y, m, 1)).getUTCDay(), days = new Date(Date.UTC(y, m + 1, 0)).getUTCDate(), prev = new Date(Date.UTC(y, m, 0)).getUTCDate();
    let h = '<div class="di-cal">' + ['M', 'S', 'S', 'R', 'K', 'J', 'S'].map((x) => '<b>' + x + '</b>').join('');
    for (let i = 0; i < first; i++) h += '<span class="o">' + (prev - first + i + 1) + '</span>';
    for (let i = 1; i <= days; i++) h += '<span' + (i === today ? ' class="t"' : '') + '>' + i + '</span>';
    return h + '</div>';
  }
  const savedState = () => LS.get('stash', {});

  /* ---------- Isi tiap menu ---------- */
  const VIEWS = {
    general() {
      const d = vnow(), np = has('prayer') ? nextPrayer() : null, open_ = todos.filter((t) => !t.done).length, st = savedState();
      let h = '<div class="di-hero" data-testid="island-general-hero"><div class="g">' + greet(d.getUTCHours()) + ', warga ' + esc(C.villageName) + '</div><div class="c" data-live="clock">' + clock(d, prefs.seconds) + '</div><div class="d">' + dateLong(d) + (hijri(d) ? ' · ' + esc(hijri(d)) : '') + '</div>' + (C.greeting ? '<p>' + esc(C.greeting) + '</p>' : '') + '</div>';
      const card = (go, ic, c, title, val, desc, live) => has(go) ? '<button type="button" class="di-fcard" data-go="' + go + '" style="--c:' + c + '" data-testid="island-card-' + go + '"><i class="ic bi ' + ic + '"></i><span class="t">' + esc(tabOf(go).label) + '</span><b' + (live ? ' data-live="' + live + '"' : '') + '>' + val + '</b><small>' + desc + '</small><i class="bi bi-arrow-up-right go"></i></button>' : '';
      const cards = {
        notifications: card('notifications', 'bi-bell-fill', '#ff453a', '', unseenCount() + ' baru', 'Pengumuman, aplikasi & masukan'),
        pages: card('pages', 'bi-journal-bookmark-fill', '#ff9f0a', '', Object.keys(st).length + ' tersimpan', 'Sambutan & perangkat desa'),
        prayer: card('prayer', 'bi-moon-stars-fill', '#00a884', '', np ? np.name + ' ' + hm(np.at) : '—', np ? '<span data-live="prayleft">' + leftTxt(np.left) + '</span> lagi' : 'Lokasi belum diatur'),
        todo: card('todo', 'bi-check2-square', '#30d158', '', open_ + ' tugas', 'Belum selesai'),
        pomodoro: card('pomodoro', 'bi-stopwatch-fill', '#ff6b35', '', mmss(pomoLeft()), P.running ? (P.mode === 'work' ? 'Sedang fokus' : 'Sedang istirahat') : 'Fokus ' + P.work + ' mnt, istirahat ' + P.brk + ' mnt', 'pomo'),
        settings: card('settings', 'bi-gear-fill', '#8e8e93', '', 'Tema & suara', 'Atur sesuai selera')
      };
      h += '<div class="di-h">Semua fitur</div><div class="di-fgrid">' + tabKeys.map((k) => cards[k] || '').join('') + '</div>';
      h += '<div class="di-h">' + MONTHS[d.getUTCMonth()] + ' ' + d.getUTCFullYear() + '</div><div class="di-group" style="padding:12px 14px">' + calendarHtml() + '</div>';
      return h;
    },
    pages() {
      const st = savedState(), pin = LS.get('pin', {});
      let h = '<p class="di-lead">Sambutan dan Perangkat Desa cukup tampil sekali di beranda. Setelah pernah Anda lihat, keduanya otomatis tersimpan di sini.</p><div class="di-h">Tersimpan dari beranda</div>';
      if (!C.saved.length) h += '<div class="di-empty"><i class="bi bi-journal"></i>Belum ada konten tersimpan.</div>';
      C.saved.forEach((s) => {
        const isSaved = !!st[s.key];
        h += '<div class="di-saved' + (isSaved ? ' is-open' : '') + '" data-key="' + s.key + '" data-testid="island-saved-' + s.key + '"><button type="button" class="di-saved-head"><i class="bi ' + s.icon + '"></i><span><b>' + esc(s.label) + '</b>' + (isSaved ? '<span class="di-star-tag"><i class="bi bi-star-fill"></i>TERSIMPAN</span>' : '') + '<small>' + (isSaved ? (pin[s.key] ? 'Selalu tampil di beranda' : 'Disembunyikan dari beranda, buka di sini kapan saja') : 'Tersimpan otomatis setelah Anda melihatnya di beranda') + '</small></span><i class="bi bi-chevron-right chev"></i></button><div class="di-saved-body"><div data-tpl="' + s.key + '"></div>' +
          '<div class="di-saved-act"><button type="button" class="di-btn sm" data-show="' + s.key + '" data-testid="island-show-' + s.key + '"><i class="bi bi-window-stack"></i>Tampilkan di website</button>' +
          (isSaved ? '<button type="button" class="di-btn ghost sm" data-pin="' + s.key + '" data-testid="island-pin-' + s.key + '"><i class="bi ' + (pin[s.key] ? 'bi-pin-angle-fill' : 'bi-pin-angle') + '"></i>' + (pin[s.key] ? 'Lepas dari beranda' : 'Selalu tampil di beranda') + '</button>' : '') + '</div></div></div>';
      });
      if (C.links.length) h += '<div class="di-h">Halaman desa</div><div class="di-links">' + C.links.map((l) => '<a href="' + esc(l.url) + '" data-testid="island-link"><i class="bi ' + esc(l.icon) + '"></i>' + esc(l.title) + '</a>').join('') + '</div>';
      return h;
    },
    notifications() {
      let h = '';
      if (C.notifUrl) h += '<div class="di-h">Pengumuman & kabar desa</div>' + notifList(notifs);
      const standalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
      h += '<div class="di-h">Aplikasi web desa</div><div class="di-feature" style="--c:#0a84ff" data-testid="island-app-card"><i class="bi bi-phone-fill"></i><span><b>' + esc(C.appName) + '</b><small>' + (standalone ? 'Anda sedang memakai aplikasi yang terpasang.' : 'Pasang di HP atau komputer, buka seperti aplikasi biasa.') + '</small></span>' +
        (standalone ? '<i class="bi bi-check-circle-fill" style="color:#30d158;font-size:1.3rem"></i>' : (C.appUrl ? '<button type="button" class="di-btn sm" id="diInstall" data-testid="island-install">Pasang</button>' : '')) + '</div>';
      if (C.push && 'Notification' in window && 'serviceWorker' in navigator) {
        const perm = Notification.permission;
        h += '<div class="di-feature" style="--c:#ff9f0a" data-testid="island-push-card"><i class="bi bi-bell-fill"></i><span><b>Notifikasi web</b><small>' + (perm === 'granted' ? 'Aktif. Kabar penting desa dikirim ke perangkat ini.' : perm === 'denied' ? 'Diblokir di pengaturan browser.' : 'Terima kabar penting desa walau website ditutup.') + '</small></span>' + (perm === 'default' ? '<button type="button" class="di-btn sm" id="diPush" data-testid="island-push-enable">Aktifkan</button>' : '') + '</div>';
      }
      if (C.feedback) h += '<div class="di-h">Feedback desa</div><div class="di-feature" style="--c:#bf5af2" data-testid="island-feedback-card"><i class="bi bi-chat-square-heart-fill"></i><span><b>Beri masukan</b><small>Bantu desa memperbaiki layanan lewat survei singkat.</small></span><button type="button" class="di-btn sm" id="diFeedback" data-testid="island-feedback-open">Isi survei</button></div>';
      return h;
    },
    todo() {
      const o = todos.filter((t) => !t.done).length;
      return '<form class="di-todo-add" id="diTodoForm"><input class="di-input" id="diTodoIn" maxlength="140" placeholder="Tulis tugas, lalu Enter…" autocomplete="off" data-testid="island-todo-input"><button class="di-btn" data-testid="island-todo-add"><i class="bi bi-plus-lg"></i></button></form>' +
        (todos.length ? '<div class="di-group">' + todos.map((t) => '<div class="di-todo' + (t.done ? ' done' : '') + '" data-id="' + t.id + '" data-testid="island-todo-item"><button type="button" class="di-chk" aria-label="Tandai selesai" data-testid="island-todo-check"><i class="bi bi-check-lg"></i></button><span>' + esc(t.t) + '</span><button type="button" class="di-del" aria-label="Hapus" data-testid="island-todo-delete"><i class="bi bi-trash3"></i></button></div>').join('') + '</div>' +
          '<div class="d-flex justify-content-between align-items-center mt-2" style="font-size:.78rem;color:var(--di-tx2)"><span data-testid="island-todo-count">' + o + ' belum selesai</span>' + (todos.length > o ? '<button type="button" class="di-btn ghost sm" id="diTodoClear">Hapus yang selesai</button>' : '') + '</div>'
          : '<div class="di-empty"><i class="bi bi-check2-circle"></i>Belum ada tugas. Catatan tersimpan di perangkat ini saja.</div>');
    },
    pomodoro() {
      const L = pomoLeft(), T = pomoTotal(), c = 2 * Math.PI * 85;
      return '<div class="di-pomo"><div class="di-ring' + (P.mode === 'work' ? '' : ' brk') + '"><svg viewBox="0 0 190 190"><circle class="bg" cx="95" cy="95" r="85"/><circle class="fg" cx="95" cy="95" r="85" stroke-dasharray="' + c + '" stroke-dashoffset="' + (c * (1 - L / T)) + '" data-live="ring"/></svg><div class="di-ring-in"><b data-live="pomo" data-testid="island-pomo-time">' + mmss(L) + '</b><small>' + (P.mode === 'work' ? 'Waktu fokus' : 'Waktu istirahat') + '</small></div></div>' +
        '<div class="di-pomo-ctl"><button type="button" class="di-btn" id="diPomoGo" data-testid="island-pomo-toggle"><i class="bi ' + (P.running ? 'bi-pause-fill' : 'bi-play-fill') + '"></i>' + (P.running ? 'Jeda' : 'Mulai') + '</button><button type="button" class="di-btn ghost" id="diPomoReset" data-testid="island-pomo-reset"><i class="bi bi-arrow-counterclockwise"></i>Ulang</button><button type="button" class="di-btn ghost" id="diPomoSkip" data-testid="island-pomo-skip"><i class="bi bi-skip-forward-fill"></i>' + (P.mode === 'work' ? 'Istirahat' : 'Fokus') + '</button></div>' +
        '<div style="font-size:.8rem;color:var(--di-tx2)">Sesi fokus hari ini: <b>' + (P.day === dayKey() ? P.cycles : 0) + '</b></div></div>' +
        '<div class="di-h">Durasi</div><div class="di-group">' + row('Fokus (menit)', '', '<input type="number" class="di-input di-num" min="5" max="90" id="diPomoW" value="' + P.work + '" data-testid="island-pomo-work">') + row('Istirahat (menit)', '', '<input type="number" class="di-input di-num" min="1" max="30" id="diPomoB" value="' + P.brk + '">') + '</div>';
    },
    prayer() {
      const t = prayToday();
      if (!t) return '<div class="di-empty"><i class="bi bi-geo-alt"></i>Lokasi desa belum diatur admin.</div>';
      const np = nextPrayer(), d = vnow(), nowH = d.getUTCHours() + d.getUTCMinutes() / 60, q = qibla();
      return '<div class="di-pray-hero" data-testid="island-prayer-next"><div class="n">Menuju ' + np.name + ' · ' + esc(C.prayer.place) + '</div><div class="t">' + hm(np.at) + '</div><div class="c"><span data-live="prayleft">' + leftTxt(np.left) + '</span> lagi · ' + esc(hijri(d)) + '</div></div>' +
        '<div class="di-group">' + PRAY_ORDER.map((k) => '<div class="di-pray' + (k === np.key ? ' next' : (t[k] < nowH ? ' past' : '')) + '" data-testid="island-prayer-' + k + '"><span>' + PRAY_NAMES[k] + '</span><b>' + hm(t[k]) + '</b></div>').join('') + '</div>' +
        '<div style="font-size:.74rem;color:var(--di-tx3);margin-top:10px">Perhitungan Kemenag RI (Subuh ' + C.prayer.fajr + '°, Isya ' + C.prayer.isha + '°, ihtiyat ' + C.prayer.ihtiyat + ' menit)' + (q != null ? ' · Arah kiblat ' + q + '° dari utara' : '') + '</div>';
    },
    settings() {
      const sws = [C.accent, '#0a84ff', '#30d158', '#ff9f0a', '#ff375f', '#bf5af2', '#5e5ce6', '#00a884'].filter((v, i, a) => a.indexOf(v) === i);
      let h = '<p class="di-lead">Atur island sesuai selera. Semua pilihan hanya tersimpan di perangkat ini.</p>';
      h += '<div class="di-h">Tampilan</div><div class="di-group">' +
        row('Mode', '', seg('theme', [['dark', 'Gelap'], ['light', 'Terang'], ['auto', 'Otomatis']], prefs.theme)) +
        row('Material', 'Kaca buram atau warna padat', seg('material', [['glass', 'Kaca'], ['solid', 'Padat']], prefs.material)) +
        '<div class="di-row"><span>Warna aksen</span><div class="di-swatches">' + sws.map((c) => '<button type="button" style="--s:' + c + '" data-accent="' + c + '" class="' + (c === prefs.accent ? 'is-on' : '') + '" aria-label="Warna ' + c + '" data-testid="island-accent-' + c.slice(1) + '"></button>').join('') + '</div></div></div>';
      h += '<div class="di-h">Island</div><div class="di-group">' +
        row('Info di samping jam', '', seg('pill', [['auto', 'Otomatis'], ['time', 'Jam saja'], ['prayer', 'Sholat'], ['date', 'Tanggal']], prefs.pill)) +
        row('Ukuran island', '', seg('size', [['compact', 'Kecil'], ['regular', 'Sedang'], ['large', 'Besar']], prefs.size)) +
        row('Detik pada jam', 'Di layar ' + esc(tabOf('general').label), sw('seconds', prefs.seconds)) +
        (C.mascot ? row('Karakter penyapa', 'Muncul dan menyapa saat Anda diam sejenak', sw('mascot', prefs.mascot)) : '') +
        '<div class="di-row"><span>Ukuran teks <small data-live="fs">' + prefs.fs + '%</small></span><input type="range" class="di-range" min="90" max="125" step="5" value="' + prefs.fs + '" id="diFs" data-testid="island-fs"></div></div>';
      h += '<div class="di-h">Pemberitahuan</div><div class="di-group">';
      if (C.hud.announce && C.notifUrl) h += row('Pengumuman baru', 'Island membesar saat ada kabar desa', sw('hud.announce', prefs.hud.announce, 'announce'));
      if (C.hud.prayer && has('prayer')) h += row('Pengingat sholat', 'Sebelum dan saat masuk waktu', sw('hud.prayer', prefs.hud.prayer, 'prayer')) + row('Ingatkan sebelum', '', seg('hud.remind', [[0, 'Tidak'], [5, '5 mnt'], [10, '10 mnt'], [15, '15 mnt']], prefs.hud.remind));
      if (C.hud.pomodoro && has('pomodoro')) h += row('Waktu fokus selesai', '', sw('hud.pomodoro', prefs.hud.pomodoro, 'pomodoro'));
      h += row('Suara', 'Bunyi lembut saat pemberitahuan', sw('hud.sound', prefs.hud.sound, 'sound')) + '</div>';
      h += '<div class="di-saved-act mt-3"><button type="button" class="di-btn sm" id="diHudTest" data-testid="island-hud-test"><i class="bi bi-play-circle"></i>Coba pemberitahuan</button><button type="button" class="di-btn ghost sm" id="diResetLook" data-testid="island-reset-look"><i class="bi bi-arrow-counterclockwise"></i>Tampilan bawaan</button><button type="button" class="di-btn ghost sm" id="diResetAll" data-testid="island-reset-all"><i class="bi bi-trash3"></i>Hapus data island</button></div>';
      return h;
    }
  };

  const BIND = {
    general() { bindGo(); },
    settings() {
      bindPrefs();
      const r = $('#diFs');
      r.addEventListener('input', () => { prefs.fs = Number(r.value); $('[data-live="fs"]', body).textContent = r.value + '%'; savePrefs(); });
      $$('[data-accent]', body).forEach((b) => b.addEventListener('click', () => { prefs.accent = b.dataset.accent; savePrefs(); $$('[data-accent]', body).forEach((x) => x.classList.toggle('is-on', x === b)); }));
      $('#diResetLook').addEventListener('click', () => { ['theme', 'accent', 'material', 'size', 'pill', 'fs'].forEach((k) => { prefs[k] = defPrefs[k]; }); savePrefs(); render('settings', true); });
      $('#diHudTest').addEventListener('click', () => { close(); chime(); setTimeout(() => hud('Pemberitahuan aktif', 'Kabar penting akan tampil seperti ini.', 'bi-app-indicator', () => open('settings')), 350); });
      $('#diResetAll').addEventListener('click', () => {
        if (!window.confirm('Hapus to-do, pomodoro, pengaturan island, dan tampilkan lagi sambutan di beranda?')) return;
        Object.keys(localStorage).forEach((k) => { if (k.indexOf('di_') === 0) localStorage.removeItem(k); });
        location.reload();
      });
    },
    pages() {
      $$('.di-saved', body).forEach((card) => {
        const tpl = document.getElementById(card.dataset.key === 'sambutan' ? 'diTplSambutan' : 'diTplPerangkat'), slot = $('[data-tpl]', card);
        if (tpl && slot) slot.appendChild(tpl.content.cloneNode(true));
        $('.di-saved-head', card).addEventListener('click', () => card.classList.toggle('is-open'));
      });
      $$('[data-show]', body).forEach((b) => b.addEventListener('click', () => showOnSite(b.dataset.show)));
      $$('[data-pin]', body).forEach((b) => b.addEventListener('click', () => {
        const pin = LS.get('pin', {}), k = b.dataset.pin;
        if (pin[k]) delete pin[k]; else pin[k] = true;
        LS.set('pin', pin);
        hud(pin[k] ? 'Selalu tampil' : 'Disimpan di island', pin[k] ? 'Bagian ini akan tetap tampil di beranda.' : 'Bagian ini disembunyikan dari beranda.', pin[k] ? 'bi-pin-angle-fill' : 'bi-stars', null, '#ff9f0a');
        render('pages', true);
      }));
    },
    notifications() {
      const ins = $('#diInstall');
      if (ins) ins.addEventListener('click', async () => {
        const evt = window.desaInstallEvt;
        if (evt) { evt.prompt(); try { await evt.userChoice; } catch (e) {} window.desaInstallEvt = null; render('notifications', true); }
        else location.href = C.appUrl;
      });
      const fb = $('#diFeedback');
      if (fb) fb.addEventListener('click', () => { close(); unpeek(); const l = document.getElementById('fbLauncher'); if (l) l.click(); });
      const pu = $('#diPush');
      if (pu) pu.addEventListener('click', async () => {
        const perm = await Notification.requestPermission();
        if (perm === 'granted' && window.desaEnsurePush) await window.desaEnsurePush();
        const old = document.getElementById('pushBellBtn'); if (old) old.remove();
        render('notifications', true);
      });
    },
    todo() {
      const inp = $('#diTodoIn');
      $('#diTodoForm').addEventListener('submit', (e) => {
        e.preventDefault();
        const v = inp.value.trim();
        if (!v) return;
        todos.unshift({ id: Date.now().toString(36), t: v, done: false }); saveTodos(); render('todo', true); $('#diTodoIn').focus();
      });
      $$('.di-todo', body).forEach((r) => {
        const id = r.dataset.id;
        $('.di-chk', r).addEventListener('click', () => { const t = todos.find((x) => x.id === id); t.done = !t.done; saveTodos(); render('todo', true); });
        $('.di-del', r).addEventListener('click', () => { todos = todos.filter((x) => x.id !== id); saveTodos(); render('todo', true); });
      });
      const cl = $('#diTodoClear');
      if (cl) cl.addEventListener('click', () => { todos = todos.filter((x) => !x.done); saveTodos(); render('todo', true); });
    },
    pomodoro() {
      $('#diPomoGo').addEventListener('click', () => { P.running ? pomoPause() : pomoStart(); render('pomodoro', true); });
      $('#diPomoReset').addEventListener('click', () => { pomoReset(); render('pomodoro', true); });
      $('#diPomoSkip').addEventListener('click', () => { pomoSwitch(false); render('pomodoro', true); });
      [['#diPomoW', 'work', 5, 90], ['#diPomoB', 'brk', 1, 30]].forEach(([sel, k, a, b]) => $(sel, body).addEventListener('change', (e) => {
        P[k] = Math.max(a, Math.min(b, parseInt(e.target.value, 10) || P[k]));
        if (!P.running) P.left = pomoTotal();
        savePomo(); render('pomodoro', true);
      }));
    }
  };
  function bindGo() { $$('[data-go]', body).forEach((b) => b.addEventListener('click', () => render(b.dataset.go))); }

  /* ---------- Jam & pembaruan tiap detik ---------- */
  const moonSvg = '<i class="bi bi-moon-stars-fill"></i>';
  function pillInfo() {
    const d = vnow();
    if (P.running && has('pomodoro')) return '<i class="bi ' + (P.mode === 'work' ? 'bi-stopwatch-fill' : 'bi-cup-hot-fill') + '"></i>' + mmss(pomoLeft());
    const mode = prefs.pill;
    if (mode === 'time') return '';
    if (mode === 'date') return DAYS[d.getUTCDay()].slice(0, 3) + ', ' + d.getUTCDate() + ' ' + MONTHS[d.getUTCMonth()].slice(0, 3);
    const np = has('prayer') ? nextPrayer() : null;
    if (np) return moonSvg + np.name + ' ' + (np.left < 1 ? leftTxt(np.left) + ' lagi' : hm(np.at));
    return mode === 'auto' ? DAYS[d.getUTCDay()].slice(0, 3) + ', ' + d.getUTCDate() + ' ' + MONTHS[d.getUTCMonth()].slice(0, 3) : '';
  }
  let lastInfo = null;
  function tick() {
    const d = vnow();
    $('#diTime').textContent = clock(d, false);
    const info = pillInfo();
    if (info !== lastInfo) { lastInfo = info; $('#diInfo').innerHTML = info; }
    if (P.running && pomoLeft() <= 0) {
      const wasWork = P.mode === 'work';
      pomoSwitch(wasWork);
      if (C.hud.pomodoro && prefs.hud.pomodoro) { chime([660, 880, 1100]); hud(wasWork ? 'Fokus selesai' : 'Istirahat selesai', wasWork ? 'Waktunya istirahat ' + P.brk + ' menit.' : 'Siap fokus lagi? Tekan Mulai.', wasWork ? 'bi-cup-hot-fill' : 'bi-stopwatch-fill', () => open('pomodoro'), wasWork ? '#30d158' : '#ff6b35'); }
      if (current === 'pomodoro' && root.classList.contains('is-open')) render('pomodoro', true);
    }
    prayerAlerts();
    if (!root.classList.contains('is-open')) return;
    $$('[data-live="clock"]', body).forEach((el) => { el.textContent = clock(d, current === 'general' ? prefs.seconds : true); });
    const np = nextPrayer();
    if (np) $$('[data-live="prayleft"]', body).forEach((el) => { el.textContent = leftTxt(np.left) + (el.closest('.di-card') ? ' lagi' : ''); });
    $$('[data-live="pomo"]', body).forEach((el) => { el.textContent = mmss(pomoLeft()); });
    const ring = $('[data-live="ring"]', body);
    if (ring) { const c = 2 * Math.PI * 85; ring.setAttribute('stroke-dashoffset', String(c * (1 - pomoLeft() / pomoTotal()))); }
  }
  function prayerAlerts() {
    if (!C.hud.prayer || !prefs.hud.prayer || !has('prayer')) return;
    const np = nextPrayer();
    if (!np) return;
    const mins = np.left * 60, k = dayKey() + np.key, done = LS.get('prayHud', {});
    if (prefs.hud.remind && mins <= prefs.hud.remind && mins > prefs.hud.remind - 1 && !done[k + 'r']) {
      done[k + 'r'] = 1; LS.set('prayHud', done);
      hud(prefs.hud.remind + ' menit menuju ' + np.name, 'Pukul ' + hm(np.at) + ' · ' + C.prayer.place, 'bi-moon-stars-fill', () => open('prayer'), '#00a884');
    }
    if (mins <= 0.02 && !done[k]) {
      done[k] = 1; LS.set('prayHud', done); chime([523, 659, 784]);
      hud('Waktunya sholat ' + np.name, hm(np.at) + ' · ' + C.prayer.place, 'bi-moon-stars-fill', () => open('prayer'), '#00a884');
    }
  }


  /* ---------- Bintang terbang: simpan sambutan & perangkat ---------- */
  const STAR = '<svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 0c.6 5.6 3.4 9.7 12 12-8.6 2.3-11.4 6.4-12 12-.6-5.6-3.4-9.7-12-12C8.6 9.7 11.4 5.6 12 0Z"/></svg>';
  function flyStars(from, label, icon, done) {
    const dot = $('#diDot').getBoundingClientRect(), tx = dot.left + dot.width / 2, ty = dot.top + dot.height / 2;
    if (reduce || !document.body.animate) { done(); return; }
    const layer = document.createElement('div');
    layer.className = 'di-fly'; layer.setAttribute('data-testid', 'island-fly-layer');
    document.body.appendChild(layer);
    const cx = from.left + from.width / 2, cy = from.top + from.height / 2;
    const ghost = document.createElement('div');
    ghost.className = 'di-ghost'; ghost.innerHTML = '<i class="bi ' + icon + '"></i>' + esc(label);
    layer.appendChild(ghost);
    const gw = ghost.offsetWidth, gh = ghost.offsetHeight;
    const curve = (sx, sy, mx, my, n) => { const f = []; for (let i = 0; i <= n; i++) { const t = i / n, x = (1 - t) * (1 - t) * sx + 2 * (1 - t) * t * mx + t * t * tx, y = (1 - t) * (1 - t) * sy + 2 * (1 - t) * t * my + t * t * ty; f.push([x, y, t]); } return f; };
    const gPath = curve(cx, cy, (cx + tx) / 2 + 80, Math.min(cy, ty) - 160, 14);
    ghost.animate(gPath.map(([x, y, t]) => ({ transform: 'translate(' + (x - gw / 2) + 'px,' + (y - gh / 2) + 'px) scale(' + (t < 0.15 ? 1 + t : Math.max(0.08, 1.15 - t * 1.1)) + ')', opacity: t > 0.85 ? (1 - t) / 0.15 : 1, offset: t })), { duration: 1250, easing: 'cubic-bezier(.55,0,.35,1)', fill: 'forwards' });
    const N = window.innerWidth < 640 ? 14 : 22;
    let maxEnd = 1250;
    for (let i = 0; i < N; i++) {
      const s = document.createElement('span');
      s.className = 'di-star'; s.innerHTML = STAR;
      const sz = 10 + Math.random() * 16; s.style.width = s.style.height = sz + 'px';
      layer.appendChild(s);
      const sx = from.left + Math.random() * from.width, sy = from.top + Math.random() * from.height;
      const mx = (sx + tx) / 2 + (Math.random() - 0.5) * 320, my = Math.min(sy, ty) - 80 - Math.random() * 220;
      const path = curve(sx, sy, mx, my, 12), rot = (Math.random() > 0.5 ? 1 : -1) * (180 + Math.random() * 360);
      const dur = 900 + Math.random() * 600, delay = i * 38;
      maxEnd = Math.max(maxEnd, dur + delay);
      s.animate(path.map(([x, y, t]) => ({ transform: 'translate(' + x + 'px,' + y + 'px) rotate(' + rot * t + 'deg) scale(' + (t < 0.2 ? t * 5 : 1 - t * 0.7) + ')', opacity: t < 0.1 ? t * 10 : t > 0.9 ? (1 - t) * 10 : 1, offset: t })), { duration: dur, delay, easing: 'cubic-bezier(.45,0,.3,1)', fill: 'both' });
    }
    setTimeout(() => { root.classList.remove('is-catch'); void root.offsetWidth; root.classList.add('is-catch'); chime([1046, 1318, 1568]); }, maxEnd - 120);
    setTimeout(() => { layer.remove(); setTimeout(() => root.classList.remove('is-catch'), 900); done(); }, maxEnd + 60);
  }
  function showOnSite(key) {
    const sec = document.querySelector('[data-di-stash="' + key + '"]');
    if (!sec) { location.href = C.homeUrl + '?di_show=' + key; return; }
    close(); unpeek();
    sec.style.display = '';
    sec.classList.remove('di-reveal'); void sec.offsetWidth; sec.classList.add('di-reveal');
    if (window.ScrollTrigger && window.ScrollTrigger.refresh) window.ScrollTrigger.refresh();
    if (window.desaLenis && window.desaLenis.resize) window.desaLenis.resize();
    setTimeout(() => {
      if (window.desaLenis && window.desaLenis.scrollTo) window.desaLenis.scrollTo(sec, { offset: -90 });
      else sec.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    }, 80);
  }
  function setupStash() {
    if (!C.stash) return;
    const st = savedState(), flown = LS.get('flown', {});
    const secs = $$('[data-di-stash]');
    // Pernah dilihat → saat web dibuka lagi bagian itu tersembunyi & terbang ke island (sekali).
    secs.filter((s) => s.style.display === 'none' && flown[s.dataset.diStash] !== s.dataset.diSig).forEach((sec, i) => {
      const key = sec.dataset.diStash, info = C.saved.find((s) => s.key === key);
      if (!info) return;
      flown[key] = sec.dataset.diSig; LS.set('flown', flown);
      setTimeout(() => {
        peek(0);
        const vw = window.innerWidth, vh = window.innerHeight;
        setTimeout(() => flyStars({ left: vw * 0.12, top: vh * 0.22, width: vw * 0.76, height: vh * 0.34 }, info.label, info.icon, () => {
          hud(info.label + ' tersimpan', 'Sudah pernah Anda lihat. Buka lagi di menu ' + tabOf('pages').label + '.', 'bi-stars', () => open('pages'), '#ff9f0a');
          peek(5200);
        }), 650);
      }, 700 + i * 2300);
    });
    if (!window.IntersectionObserver) return;
    const io = new IntersectionObserver((ents) => ents.forEach((e) => {
      if (!e.isIntersecting) return;
      const sec = e.target, k = sec.dataset.diStash, s = savedState();
      if (s[k] !== sec.dataset.diSig) { s[k] = sec.dataset.diSig; LS.set('stash', s); }
      io.unobserve(sec);
    }), { threshold: 0.35 });
    secs.forEach((sec) => { if (sec.style.display !== 'none') io.observe(sec); });
  }

  /* ---------- Karakter penyapa saat AFK ---------- */
  let buddy = null, afkT = null;
  const BUDDY_SVG = '<svg viewBox="0 0 120 130" class="di-buddy-svg"><ellipse cx="60" cy="124" rx="30" ry="4" fill="rgba(0,0,0,.18)"/><g class="di-b-body"><path class="di-b-arm l" d="M24 78c-10 4-14 12-12 20" stroke="var(--di-accent)" stroke-width="9" stroke-linecap="round" fill="none"/><path class="di-b-arm r" d="M96 78c10-6 14-16 12-26" stroke="var(--di-accent)" stroke-width="9" stroke-linecap="round" fill="none"/><rect x="22" y="34" width="76" height="84" rx="38" fill="var(--di-accent)"/><ellipse cx="60" cy="92" rx="24" ry="18" fill="rgba(255,255,255,.22)"/><rect x="34" y="22" width="52" height="22" rx="8" fill="#1d1d1f"/><rect x="34" y="38" width="52" height="5" rx="2" fill="#ffd60a"/><g class="di-b-eyes"><ellipse cx="46" cy="62" rx="9" ry="10" fill="#fff"/><ellipse cx="74" cy="62" rx="9" ry="10" fill="#fff"/><g class="di-b-pupils"><circle cx="47" cy="63" r="4.5" fill="#1d1d1f"/><circle cx="75" cy="63" r="4.5" fill="#1d1d1f"/><circle cx="48.5" cy="61" r="1.4" fill="#fff"/><circle cx="76.5" cy="61" r="1.4" fill="#fff"/></g></g><ellipse cx="36" cy="76" rx="5" ry="3" fill="#ff6b8a" opacity=".55"/><ellipse cx="84" cy="76" rx="5" ry="3" fill="#ff6b8a" opacity=".55"/><path class="di-b-mouth" d="M52 78q8 7 16 0" stroke="#1d1d1f" stroke-width="3" stroke-linecap="round" fill="none"/></g></svg>';
  function showBuddy() {
    if (buddy || !C.mascot || !prefs.mascot || reduce || root.classList.contains('is-open') || document.hidden) return;
    peek(0);
    buddy = document.createElement('div');
    buddy.className = 'di-buddy'; buddy.setAttribute('data-testid', 'island-buddy');
    const h = vnow().getUTCHours();
    buddy.innerHTML = '<div class="di-bubble"><b>' + greet(h) + '!</b><span>Masih di sana? Ketuk saya untuk membuka Digibi.</span></div>' + BUDDY_SVG;
    buddy.addEventListener('click', () => open());
    root.appendChild(buddy);
    requestAnimationFrame(() => buddy && buddy.classList.add('is-in'));
    setTimeout(() => buddy && buddy.classList.add('is-wave'), 2600);
  }
  function hideBuddy() {
    if (!buddy) return;
    const b = buddy; buddy = null;
    b.classList.add('is-out');
    setTimeout(() => b.remove(), 500);
    if (!root.classList.contains('is-open')) peek(1200);
  }
  function resetAfk() {
    if (buddy) hideBuddy();
    clearTimeout(afkT);
    afkT = setTimeout(showBuddy, C.afk * 1000);
  }
  let afkThrottle = 0;
  ['pointermove', 'pointerdown', 'keydown', 'wheel', 'touchstart', 'scroll'].forEach((ev) => window.addEventListener(ev, (e) => {
    if (buddy && e.target && e.target.closest && e.target.closest('.di-buddy')) return;
    const now = Date.now();
    if (!buddy && now - afkThrottle < 800) return;
    afkThrottle = now; resetAfk();
  }, { passive: true }));

  /* ---------- Mulai ---------- */
  updateBadges();
  tick();
  setInterval(tick, 1000);
  document.addEventListener('visibilitychange', () => { if (!document.hidden) tick(); });
  const boot = () => {
    setupStash();
    resetAfk();
    setTimeout(loadNotifs, 1800);
    if (C.hud.welcome && !sessionStorage.getItem('di_welcome')) {
      try { sessionStorage.setItem('di_welcome', '1'); } catch (e) {}
      setTimeout(() => hud(greet(vnow().getUTCHours()) + '!', 'Ketuk atau geser tepi kiri bawah untuk membuka menu desa.', 'bi-stars', () => open()), 1200);
    }
    const sh = (location.search.match(/di_show=(\w+)/) || [])[1];
    if (sh) setTimeout(() => showOnSite(sh), 500);
  };
  if (window.DESA_LOADED || !document.getElementById('gLoader')) boot();
  else window.addEventListener('desa:loaded', boot, { once: true });
})();
