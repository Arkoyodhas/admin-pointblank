/* Balap Ketik Desa: lawan komputer (offline) & online lewat Firebase Realtime Database. */
(function () {
  'use strict';
  var G = window.DesaGame, R = window.DESA_RACE || {}, $ = function (id) { return document.getElementById(id); };
  if (!G || !$('scrLobby')) return;
  var COLORS = ['#0f6b4e', '#e74c3c', '#2f80ed', '#f2994a', '#9b51e0', '#27ae60', '#eb5757', '#f2c94c'];
  var BOTS = ['Pak Darmo', 'Mbok Sri', 'Mas Joko', 'Bu Lastri', 'Kang Ujang'];
  var VEH = ['ontel', 'becak', 'gerobak', 'motor', 'delman'];
  var LIMIT = 120000;
  var S = { veh: 'ontel', mode: null, uid: null, code: null, ref: null, room: null, round: 0, text: '', textId: '', words: [], idx: 0, chars: 0, prefix: 0, errors: 0, wrong: false,
    started: false, startAt: 0, t0: 0, fin: 0, bots: [], others: {}, lastPush: 0, offset: 0, waitT: 0, startedRound: -1, submitted: false };
  try { S.veh = localStorage.getItem('desa_game_veh') || 'ontel'; } catch (e) {}

  function vimg(v) { return (R.img || {})[VEH.indexOf(v) >= 0 ? v : 'ontel']; }
  function show(id) { ['scrLobby', 'scrWait', 'scrRace', 'scrResult'].forEach(function (s) { $(s).hidden = s !== id; }); }
  function now() { return Date.now() + S.offset; }
  function err(m) { $('lobbyErr').textContent = m || ''; }

  /* ---------- Pilih kendaraan ---------- */
  function pickVeh(v) {
    S.veh = VEH.indexOf(v) >= 0 ? v : 'ontel';
    try { localStorage.setItem('desa_game_veh', S.veh); } catch (e) {}
    [].forEach.call(document.querySelectorAll('.gm-veh'), function (b) { b.classList.toggle('is-on', b.getAttribute('data-veh') === S.veh); });
  }
  $('vehPick').addEventListener('click', function (e) { var b = e.target.closest('.gm-veh'); if (b) pickVeh(b.getAttribute('data-veh')); });
  pickVeh(S.veh);

  /* ---------- Firebase ---------- */
  var fbReady = null;
  function fb() {
    if (fbReady) return fbReady;
    fbReady = new Promise(function (resolve, reject) {
      if (!window.firebase || !window.DESA_FB) { reject(new Error('Mode online belum aktif.')); return; }
      var app = firebase.apps.length ? firebase.app() : firebase.initializeApp(window.DESA_FB);
      app.auth().signInAnonymously().then(function (c) {
        S.uid = c.user.uid; S.db = app.database();
        S.db.ref('.info/serverTimeOffset').on('value', function (s) { S.offset = s.val() || 0; });
        var p = S.db.ref('presence/' + S.uid); p.onDisconnect().remove(); p.set(true);
        resolve();
      }).catch(function () { reject(new Error('Gagal tersambung ke server balapan. Pastikan login Anonim Firebase aktif.')); });
    });
    return fbReady;
  }
  function code5() { var a = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789', s = ''; for (var i = 0; i < 5; i++) s += a[Math.floor(Math.random() * a.length)]; return s; }
  function count(room) { return Object.values((room && room.players) || {}).filter(function (p) { return !p.left; }).length; }

  function newText() { return G.post('text', { game: 'balap' }).then(function (t) { if (!t.ok) throw new Error(t.error || 'Teks tidak tersedia.'); return t; }); }
  function createRoom(pub) {
    return newText().then(function (t) {
      var code = code5();
      return S.db.ref('rooms/' + code).set({ host: S.uid, created: firebase.database.ServerValue.TIMESTAMP, public: pub, text: t.text, textId: t.id, status: 'waiting', round: 1 }).then(function () { return joinRoom(code); });
    });
  }
  function joinRoom(code) {
    var ref = S.db.ref('rooms/' + code);
    return ref.once('value').then(function (snap) {
      var r = snap.val();
      if (!r) throw new Error('Ruangan ' + code + ' tidak ditemukan.');
      if (r.status !== 'waiting') throw new Error('Balapan di ruangan ini sudah dimulai.');
      if (count(r) >= 8) throw new Error('Ruangan sudah penuh (8 pemain).');
      var used = Object.values(r.players || {}).map(function (p) { return p.color; });
      var color = COLORS.filter(function (c) { return used.indexOf(c) < 0; })[0] || COLORS[0];
      var me = ref.child('players/' + S.uid);
      me.onDisconnect().update({ left: true });
      return me.set({ name: G.nick(), veh: S.veh, color: color, p: 0, wpm: 0, fin: 0, left: false, joined: firebase.database.ServerValue.TIMESTAMP }).then(function () {
        S.mode = 'online'; S.code = code; S.ref = ref; S.round = r.round; S.waitT = Date.now(); S.startedRound = -1;
        ref.on('value', onRoom);
        show('scrWait');
      });
    });
  }
  function findMatch() {
    return S.db.ref('rooms').orderByChild('public').equalTo(true).limitToLast(30).once('value').then(function (snap) {
      var pick = null, t = now();
      snap.forEach(function (c) {
        var r = c.val();
        if (r.created < t - 3600000) { c.ref.remove().catch(function () {}); return; }
        if (!pick && r.status === 'waiting' && count(r) < 8 && r.created > t - 120000) pick = c.key;
      });
      return pick ? joinRoom(pick).catch(function () { return createRoom(true); }) : createRoom(true);
    });
  }
  function leaveRoom() {
    if (S.ref) {
      S.ref.off('value', onRoom);
      var r = S.room;
      if (r && r.host === S.uid && count(r) <= 1) S.ref.remove().catch(function () {});
      else S.ref.child('players/' + S.uid).remove().catch(function () {});
    }
    S.ref = null; S.room = null; S.code = null; S.mode = null;
  }

  function onRoom(snap) {
    var r = snap.val();
    if (!r) { leaveRoom(); show('scrLobby'); err('Ruangan ditutup oleh pembuatnya.'); return; }
    S.room = r;
    if (r.round !== S.round) {
      S.round = r.round; S.submitted = false; S.startedRound = -1;
      S.ref.child('players/' + S.uid).update({ p: 0, wpm: 0, fin: 0, left: false });
      show('scrWait');
    }
    S.others = r.players || {};
    if (r.status === 'waiting') renderWait(r);
    if (r.status === 'countdown' && r.startAt && S.startedRound !== r.round) { S.startedRound = r.round; beginRace(r.text, r.textId, r.startAt - S.offset); }
    if (!$('scrResult').hidden) renderResult();
  }
  function renderWait(r) {
    var pub = !!r.public, n = count(r);
    $('waitTitle').textContent = pub ? 'Ruang tunggu umum' : 'Kode ruangan — bagikan ke teman';
    $('waitCode').textContent = pub ? n + ' / 8 pemain' : S.code;
    $('btnShare').hidden = pub;
    $('btnShare').href = G.share('Ayo balap ketik di website ' + G.cfg.village + '! Kode ruangan: ' + S.code + ' ' + location.origin + location.pathname + '?r=' + S.code);
    $('waitPlayers').innerHTML = Object.keys(r.players || {}).filter(function (k) { return !r.players[k].left; }).map(function (k, i) {
      var p = r.players[k];
      return '<div class="gm-pcard" style="--c:' + p.color + ';animation-delay:' + i * 0.08 + 's"><img src="' + vimg(p.veh) + '" alt=""><b>' + G.esc(p.name) + '</b>' + (k === r.host ? '<small>pembuat</small>' : '') + '</div>';
    }).join('');
    $('btnStart').hidden = pub || r.host !== S.uid;
    $('btnStart').disabled = n < 2;
    $('btnWaitBot').hidden = !(pub && n < 2 && Date.now() - S.waitT > 30000);
  }
  function tick() {
    var r = S.room;
    if (S.mode === 'online' && r && r.status === 'waiting') {
      var n = count(r), t = now();
      if (r.public) {
        if (n >= 2 && !r.deadline) S.ref.child('deadline').set(t + 20000);
        if (n < 2 && r.deadline) S.ref.child('deadline').remove();
        $('waitCount').textContent = n < 2 ? 'Menunggu lawan…' : 'Mulai dalam ' + Math.max(0, Math.ceil(((r.deadline || t) - t) / 1000)) + ' detik';
        if (n >= 8 || (n >= 2 && r.deadline && t >= r.deadline)) startCountdown();
      } else $('waitCount').textContent = n < 2 ? 'Menunggu teman bergabung…' : (r.host === S.uid ? 'Tekan Mulai jika semua siap' : 'Menunggu pembuat ruangan memulai…');
      renderWait(r);
    }
  }
  setInterval(tick, 500);
  function startCountdown() {
    var at = now() + 4000;
    S.ref.child('status').transaction(function (s) { return s === 'waiting' ? 'countdown' : undefined; }, function (e, ok) { if (ok) S.ref.update({ startAt: at, deadline: null }); });
  }

  /* ---------- Balapan ---------- */
  function racers() {
    var list = [{ id: 'me', name: G.nick(), veh: S.veh, color: (S.others[S.uid] || {}).color || COLORS[0], p: progress(), fin: S.fin, wpm: wpm(), me: true }];
    if (S.mode === 'online') Object.keys(S.others).forEach(function (k) { if (k !== S.uid) { var o = S.others[k]; list.push({ id: k, name: o.name, veh: o.veh, color: o.color, p: o.p || 0, fin: o.fin || 0, wpm: o.wpm || 0, left: o.left }); } });
    S.bots.forEach(function (b) { list.push(b); });
    return list;
  }
  function progress() { return S.text ? Math.min(1, (S.chars + S.prefix) / S.text.length) : 0; }
  function elapsed() { return S.t0 ? (S.fin ? S.fin - S.t0 : performance.now() - S.t0) : 0; }
  function botClock() { return S.t0 ? performance.now() - S.t0 : 0; }
  function wpm() { var m = elapsed() / 60000; return m > 0.02 ? Math.round(((S.chars + S.prefix) / 5) / m) : 0; }
  function acc() { var c = S.chars + S.prefix; return c + S.errors ? Math.round(c / (c + S.errors) * 100) : 100; }

  function beginRace(text, textId, localStart) {
    S.text = text; S.lastMsg = ''; S.bots.forEach(function (b) { b.p = 0; b.fin = 0; }); S.textId = textId; S.words = text.split(' '); S.idx = 0; S.chars = 0; S.prefix = 0; S.errors = 0; S.wrong = false; S.t0 = 0; S.fin = 0; S.submitted = false; S.scroll = 0;
    $('rText').innerHTML = text.split('').map(function (c) { return '<span>' + G.esc(c) + '</span>'; }).join('');
    $('rInput').value = ''; $('rInput').disabled = true;
    show('scrRace'); buildLanes(); paintText();
    var lights = $('lights'); lights.hidden = false; lights.className = 'gm-lights';
    (function count() {
      var left = localStart - Date.now();
      lights.className = 'gm-lights on' + Math.min(3, Math.max(0, 3 - Math.ceil(left / 1000) + 1));
      if (left > 0) { setTimeout(count, 100); return; }
      lights.className = 'gm-lights go'; setTimeout(function () { lights.hidden = true; }, 700);
      G.sfx('win');
      G.post('start', { game: 'balap', textId: textId }).then(function (res) { if (!res.ok) err(res.error); });
      S.t0 = performance.now(); S.started = true;
      $('rInput').disabled = false; $('rInput').focus({ preventScroll: true });
      if (window.innerWidth < 768) $('track').scrollIntoView({ block: 'start', behavior: 'smooth' });
    })();
  }
  function buildLanes() {
    $('lanes').innerHTML = racers().map(function (r) {
      return '<div class="gm-lane' + (r.me ? ' is-me' : '') + '" data-id="' + r.id + '"><div class="gm-car" style="--c:' + r.color + '"><span class="gm-tag">' + G.esc(r.name) + '</span><img src="' + vimg(r.veh) + '" alt=""><i class="gm-dust"></i></div></div>';
    }).join('');
  }
  function paintText() {
    var spans = $('rText').children, done = S.chars, cur = S.chars + S.prefix, val = $('rInput').value, target = S.words[S.idx] || '';
    for (var i = 0; i < spans.length; i++) {
      var cls = i < cur ? 'ok' : '';
      if (S.wrong && i >= cur && i < done + Math.max(val.length, 1)) cls = 'bad';
      if (i === cur && !S.wrong) cls = 'cur';
      spans[i].className = cls;
    }
    var c = spans[Math.min(cur, spans.length - 1)];
    if (c && c.offsetTop - $('rText').scrollTop > 60) $('rText').scrollTop = c.offsetTop - 30;
    $('rWpm').textContent = wpm(); $('rAcc').textContent = acc();
    return target;
  }
  $('rInput').addEventListener('paste', function (e) { e.preventDefault(); });
  $('rInput').addEventListener('drop', function (e) { e.preventDefault(); });
  $('rInput').addEventListener('input', function () {
    if (!S.started || S.fin) return;
    var val = this.value, last = S.idx === S.words.length - 1, target = S.words[S.idx] + (last ? '' : ' ');
    if (target.indexOf(val) === 0) {
      S.wrong = false; S.prefix = val.length;
      if (val === target) { S.chars += target.length; S.prefix = 0; S.idx++; this.value = ''; }
    } else {
      if (!S.wrong) { S.errors++; G.buzz(30); }
      S.wrong = true;
      var k = 0; while (k < val.length && val[k] === target[k]) k++; S.prefix = k;
    }
    paintText();
    if (S.idx >= S.words.length) finishMe(true);
  });

  function myPlace() {
    var list = racers().filter(function (r) { return !r.me && r.fin && r.fin < (S.mode === 'online' ? S.finServer : S.fin); });
    return list.length + 1;
  }
  function finishMe(done) {
    if (S.submitted) return;
    S.submitted = true; S.started = false;
    S.fin = performance.now(); S.finServer = now();
    $('rInput').disabled = true;
    if (S.mode === 'online' && S.ref) S.ref.child('players/' + S.uid).update({ p: progress(), wpm: wpm(), fin: done ? S.finServer : 0 });
    if (done) { G.sfx('win'); G.confetti($('balapStage')); }
    setTimeout(function () {
      var place = done ? myPlace() : 8, n = racers().length;
      show('scrResult'); renderResult();
      G.submit('balap', { chars: S.chars + S.prefix, errors: S.errors, finished: done ? 1 : '', place: place, players: n, bot: S.mode === 'online' ? '' : 1 }).then(function (res) {
        var box = $('resMsg');
        S.lastMsg = res.ok ? 'Poin balapan: <b>' + G.fmt(res.score) + '</b> · ' + (res.extra ? res.extra.wpm + ' WPM, ketepatan ' + res.extra.acc + '%' : '') + (res.rank ? ' · Peringkat ' + res.rank + ' bulan ini' : '') : G.esc(res.error);
        if (box) box.innerHTML = S.lastMsg;
      });
    }, S.mode === 'online' ? 600 : 50);
  }
  function renderResult() {
    var list = racers().sort(function (a, b) { return (b.fin ? 1e15 - b.fin : b.p) - (a.fin ? 1e15 - a.fin : a.p); });
    var host = S.mode === 'online' && S.room && S.room.host === S.uid, pub = S.room && S.room.public;
    $('scrResult').innerHTML = '<h2 class="h5 fw-bold text-center">Hasil Balapan</h2><div class="gm-podium">' + list.slice(0, 3).map(function (r, i) {
      return '<div class="gm-pod gm-pod' + (i + 1) + '"><img src="' + vimg(r.veh) + '" alt=""><b>' + G.esc(r.name) + '</b><span>' + (i + 1) + '</span></div>';
    }).join('') + '</div>' + list.map(function (r, i) {
      return '<div class="gm-row' + (r.me ? ' is-me' : '') + '"><span class="gm-medal ' + (['gm-gold', 'gm-silver', 'gm-bronze'][i] || '') + '">' + (i + 1) + '</span><span class="flex-grow-1">' + G.esc(r.name) + '</span><span class="small me-2">' + (r.left ? 'Keluar' : r.fin ? 'Finis' : 'Masih balapan') + '</span><b>' + (r.wpm || 0) + ' WPM</b></div>';
    }).join('') + '<p class="text-center small mt-3" id="resMsg" data-testid="balap-points">Menyimpan hasil…</p><div class="d-flex flex-wrap gap-2 justify-content-center">' +
      (host && !pub ? '<button class="btn btn-primary" id="btnRematch" data-testid="balap-rematch">Balapan lagi</button>' : '') +
      (S.mode === 'online' && pub ? '<button class="btn btn-primary" id="btnAgainQ">Cari lawan lagi</button>' : '') +
      (S.mode !== 'online' ? '<button class="btn btn-warning" id="btnAgainBot" data-testid="balap-again-bot">Latihan lagi</button>' : '') +
      '<button class="btn btn-outline-secondary" id="btnToLobby" data-testid="balap-to-lobby">Menu balap</button></div>';
    var msg = S.lastMsg; if (msg) $('resMsg').innerHTML = msg;
  }
  $('scrResult').addEventListener('click', function (e) {
    var id = e.target.id;
    if (id === 'btnRematch') newText().then(function (t) { S.ref.update({ status: 'waiting', round: (S.room.round || 1) + 1, text: t.text, textId: t.id, startAt: null, deadline: null }); });
    if (id === 'btnAgainQ') { leaveRoom(); go(findMatch); }
    if (id === 'btnAgainBot') botRace();
    if (id === 'btnToLobby') { leaveRoom(); S.bots = []; show('scrLobby'); }
  });

  function frame(ts) {
    var t = botClock();
    S.bots.forEach(function (b) { if (!S.t0) return; b.p = Math.min(1, (t / 60000) * b.wpm * 5 / S.text.length); if (b.p >= 1 && !b.fin) b.fin = (S.mode === 'online' ? now() : performance.now()); });
    if (!$('scrResult').hidden && S.bots.length && ts - (S.lastRes || 0) > 1000) { S.lastRes = ts; renderResult(); }
    if (!$('scrRace').hidden) {
      if (S.started && elapsed() > LIMIT) finishMe(false);
      if (S.mode === 'online' && S.started && ts - S.lastPush > 350) { S.lastPush = ts; S.ref.child('players/' + S.uid).update({ p: progress(), wpm: wpm() }); }
      var lanes = $('lanes'), w = lanes.clientWidth - 120, list = racers(), speed = wpm();
      list.forEach(function (r) {
        var el = lanes.querySelector('[data-id="' + r.id + '"] .gm-car');
        if (!el) { buildLanes(); return; }
        el.style.transform = 'translateX(' + Math.round(r.p * w) + 'px)';
        el.classList.toggle('is-moving', S.started && r.p > 0 && r.p < 1 && !r.left);
        el.classList.toggle('is-fast', (r.wpm || 0) > 55);
        el.parentNode.classList.toggle('is-left', !!r.left);
      });
      S.scroll = (S.scroll || 0) + (S.started ? 0.4 + speed / 40 : 0);
      $('scenery').style.backgroundPosition = -S.scroll + 'px 0';
      var left = Math.max(0, LIMIT - t);
      $('rTime').textContent = Math.floor(left / 60000) + ':' + ('0' + Math.floor(left / 1000) % 60).slice(-2);
    }
    requestAnimationFrame(frame);
  }
  requestAnimationFrame(frame);

  function botRace() {
    leaveRoom();
    S.mode = 'bot'; S.t0 = 0; S.started = false;
    $('scrResult').innerHTML = '<div class="text-center py-5"><span class="spinner-border text-primary"></span><div class="small mt-2">Menyiapkan lintasan…</div></div>';
    S.bots = BOTS.slice().sort(function () { return Math.random() - 0.5; }).slice(0, 3).map(function (n, i) { return { id: 'bot' + i, name: n, veh: VEH[(i + 1 + VEH.indexOf(S.veh)) % 5], color: COLORS[i + 1], p: 0, fin: 0, wpm: 25 + Math.floor(Math.random() * 36) }; });
    newText().then(function (t) { beginRace(t.text, t.id, Date.now() + 3500); }).catch(function (e) { show('scrLobby'); err(e.message); });
  }
  function go(fn) {
    err('');
    G.askNick().then(function () { return fb(); }).then(fn).catch(function (e) { show('scrLobby'); err(e.message); });
  }
  $('btnQueue').onclick = function () { S.bots = []; go(findMatch); };
  $('btnCreate').onclick = function () { S.bots = []; go(function () { return createRoom(false); }); };
  $('btnJoin').onclick = function () { var c = $('joinCode').value.trim().toUpperCase(); if (!/^[A-Z0-9]{5}$/.test(c)) { err('Kode ruangan 5 huruf.'); return; } S.bots = []; go(function () { return joinRoom(c); }); };
  $('btnBot').onclick = function () { G.askNick().then(botRace); };
  $('btnWaitBot').onclick = botRace;
  $('btnLeave').onclick = function () { leaveRoom(); show('scrLobby'); };
  $('btnStart').onclick = startCountdown;
  if (R.room && R.online) { $('joinCode').value = R.room; window.addEventListener('load', function () { $('btnJoin').click(); }); }
})();
