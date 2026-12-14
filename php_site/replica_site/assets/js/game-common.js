/* Pojok Game: utilitas bersama (API, nama panggilan, papan peringkat, kirim skor, suara, konfeti). */
(function () {
  'use strict';
  var C = window.DESA_GAME || {};
  var esc = function (s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var fmt = function (n) { return Number(n || 0).toLocaleString('id-ID'); };

  function post(path, data) {
    var fd = data instanceof FormData ? data : new FormData();
    if (!(data instanceof FormData)) Object.keys(data || {}).forEach(function (k) { fd.append(k, data[k]); });
    fd.set('csrf_token', C.csrf);
    return fetch(C.api + '/' + path, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { return { ok: false, error: 'Server tidak merespons dengan benar.' }; }); });
  }

  function getNick() { try { return localStorage.getItem('desa_game_nick') || ''; } catch (e) { return ''; } }
  function askNick(force) {
    var cur = getNick();
    if (cur && !force) return Promise.resolve(cur);
    var m = document.getElementById('gmNick'), inp = document.getElementById('gmNickInput'), err = document.getElementById('gmNickErr'), btn = document.getElementById('gmNickSave');
    m.hidden = false; inp.value = cur; setTimeout(function () { inp.focus(); }, 50);
    return new Promise(function (resolve) {
      function save() {
        var v = inp.value.trim().replace(/\s+/g, ' ');
        if (!/^[\p{L}\p{N} ._-]{3,20}$/u.test(v)) { err.hidden = false; err.textContent = 'Gunakan 3–20 huruf/angka.'; return; }
        try { localStorage.setItem('desa_game_nick', v); } catch (e) {}
        m.hidden = true; btn.onclick = null; inp.onkeydown = null; resolve(v);
      }
      btn.onclick = save;
      inp.onkeydown = function (e) { if (e.key === 'Enter') save(); };
    });
  }

  function submit(game, data) {
    var form = document.getElementById('gameDevice');
    return askNick().then(function (nick) {
      return window.DesaDevice.fields(form).then(function (fd) {
        fd.set('game', game); fd.set('nick', nick);
        Object.keys(data).forEach(function (k) { fd.set(k, data[k]); });
        return post('submit', fd);
      });
    }).then(function (res) {
      window.DesaDevice.renew(form, res.device);
      if (!res.ok && /Nama panggilan/.test(res.error || '')) return askNick(true).then(function () { return submit(game, data); });
      if (res.ok) renderBoard(res);
      return res;
    });
  }

  function rows(list, key, unit) {
    if (!list || !list.length) return '<div class="small text-muted py-2">Belum ada pemain bulan ini.</div>';
    return list.map(function (r, i) {
      return '<div class="gm-row' + (r.me ? ' is-me' : '') + '"><span class="gm-medal ' + (['gm-gold', 'gm-silver', 'gm-bronze'][i] || '') + '">' + (i + 1) + '</span><span class="flex-grow-1 text-truncate">' + esc(r.n) + '</span><b>' + fmt(r[key]) + (unit || '') + '</b></div>';
    }).join('');
  }
  function renderBoard(d) {
    var el = document.getElementById('gmBoard');
    if (!el || !d || !d.top) return;
    var h = '<h2 class="h6 fw-bold mb-2"><i class="bi bi-trophy-fill text-warning me-1"></i>Peringkat bulan ini</h2>' + rows(d.top, 's');
    h += d.rank ? '<div class="gm-myrank" data-testid="game-my-rank">Anda peringkat <b>' + d.rank + '</b> · skor terbaik ' + fmt(d.myScore) + '</div>' : '<div class="small text-muted mt-2">Main untuk masuk peringkat.</div>';
    if (d.wpm) h += '<h3 class="h6 fw-bold mt-3 mb-2">WPM tercepat</h3>' + rows(d.wpm, 'w', ' WPM') + '<h3 class="h6 fw-bold mt-3 mb-2">Paling sering menang</h3>' + rows(d.wins, 'v', 'x');
    h += '<a class="small d-inline-block mt-3" href="' + C.url + '/juara">Galeri Juara bulan lalu</a>';
    el.innerHTML = h;
  }
  function loadBoard() {
    var el = document.getElementById('gmBoard');
    if (!el) return;
    fetch(C.api + '/board?game=' + encodeURIComponent(el.getAttribute('data-game')), { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(renderBoard).catch(function () {});
  }

  var audio = null, soundOn = true;
  try { soundOn = localStorage.getItem('desa_game_sound') !== '0'; } catch (e) {}
  function sfx(type) {
    if (!soundOn) return;
    try {
      audio = audio || new (window.AudioContext || window.webkitAudioContext)();
      var t = audio.currentTime, o = audio.createOscillator(), g = audio.createGain();
      var f = { good: [520, 880], gold: [660, 1320], bad: [220, 110], tick: [900, 900], win: [520, 1040] }[type] || [440, 660];
      o.type = type === 'bad' ? 'square' : 'sine';
      o.frequency.setValueAtTime(f[0], t); o.frequency.exponentialRampToValueAtTime(f[1], t + 0.12);
      g.gain.setValueAtTime(0.12, t); g.gain.exponentialRampToValueAtTime(0.001, t + 0.22);
      o.connect(g); g.connect(audio.destination); o.start(t); o.stop(t + 0.24);
    } catch (e) {}
  }
  function buzz(ms) { if (soundOn && navigator.vibrate) navigator.vibrate(ms); }
  function toggleSound(btn) {
    soundOn = !soundOn;
    try { localStorage.setItem('desa_game_sound', soundOn ? '1' : '0'); } catch (e) {}
    if (btn) btn.innerHTML = '<i class="bi bi-volume-' + (soundOn ? 'up' : 'mute') + '-fill"></i>';
  }

  function confetti(host) {
    var colors = ['#0f6b4e', '#e8b44c', '#e74c3c', '#2fa4d7', '#ffffff'];
    for (var i = 0; i < 60; i++) {
      var p = document.createElement('i');
      p.className = 'gm-confetti';
      p.style.left = Math.random() * 100 + '%';
      p.style.background = colors[i % colors.length];
      p.style.animationDelay = Math.random() * 0.6 + 's';
      p.style.animationDuration = 1.6 + Math.random() * 1.4 + 's';
      host.appendChild(p);
      setTimeout(p.remove.bind(p), 3600);
    }
  }
  function share(text) { return 'https://wa.me/?text=' + encodeURIComponent(text); }

  window.DesaGame = { post: post, submit: submit, askNick: askNick, nick: getNick, loadBoard: loadBoard, renderBoard: renderBoard, sfx: sfx, buzz: buzz, toggleSound: toggleSound, soundOn: function () { return soundOn; }, confetti: confetti, share: share, esc: esc, fmt: fmt, cfg: C };
  document.addEventListener('DOMContentLoaded', loadBoard);
})();
