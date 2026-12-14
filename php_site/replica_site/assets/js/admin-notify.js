/* Notifikasi admin: bunyi + toast saat ada surat/pengaduan/pesan/chat/komentar baru.
   Saat tab tidak sedang dilihat, bunyi diulang sampai admin membuka tab ini. */
(function () {
  'use strict';
  var base = (window.DESA && window.DESA.baseUrl) || '';
  var ICON = { surat: 'bi-envelope-paper', aduan: 'bi-megaphone', pesan: 'bi-envelope', chat: 'bi-chat-dots', komentar: 'bi-chat-quote', layanan: 'bi-paperclip', ambil: 'bi-building-check', persetujuan: 'bi-pen' };
  var POLL = 15000, RING_EVERY = 5000;
  var seenKey = null, ctx = null, ringTimer = null, titleTimer = null, baseTitle = document.title, unread = 0;
  var muted = localStorage.getItem('desa_notif_mute') === '1';

  var stack = document.createElement('div');
  stack.className = 'ax-toasts'; stack.setAttribute('aria-live', 'polite'); stack.setAttribute('data-testid', 'notif-toast-stack');
  document.body.appendChild(stack);

  var toggle = document.getElementById('notifSoundToggle');
  function paintToggle() {
    if (!toggle) return;
    toggle.innerHTML = '<i class="bi ' + (muted ? 'bi-bell-slash' : 'bi-bell') + '"></i>';
    toggle.title = muted ? 'Suara notifikasi mati' : 'Suara notifikasi aktif';
    toggle.classList.toggle('is-muted', muted);
  }
  toggle && toggle.addEventListener('click', function () {
    muted = !muted; localStorage.setItem('desa_notif_mute', muted ? '1' : '0'); paintToggle();
    if (!muted) { unlock(); chime(); } else stopRing();
  });
  paintToggle();

  function unlock() {
    try {
      if (!ctx) ctx = new (window.AudioContext || window.webkitAudioContext)();
      if (ctx.state === 'suspended') ctx.resume();
    } catch (e) { /* tanpa audio */ }
  }
  ['pointerdown', 'keydown', 'touchstart'].forEach(function (ev) { window.addEventListener(ev, unlock, { passive: true }); });

  function tone(freq, start, dur, gain) {
    var o = ctx.createOscillator(), g = ctx.createGain(), o2 = ctx.createOscillator(), g2 = ctx.createGain();
    o.type = 'sine'; o.frequency.value = freq; o2.type = 'sine'; o2.frequency.value = freq * 2.76;
    g.gain.setValueAtTime(0.0001, start); g.gain.exponentialRampToValueAtTime(gain, start + 0.012); g.gain.exponentialRampToValueAtTime(0.0001, start + dur);
    g2.gain.setValueAtTime(0.0001, start); g2.gain.exponentialRampToValueAtTime(gain * 0.18, start + 0.01); g2.gain.exponentialRampToValueAtTime(0.0001, start + dur * 0.4);
    o.connect(g).connect(ctx.destination); o2.connect(g2).connect(ctx.destination);
    o.start(start); o2.start(start); o.stop(start + dur + 0.05); o2.stop(start + dur + 0.05);
  }
  function chime() {
    if (muted) return false;
    unlock();
    if (!ctx || ctx.state !== 'running') return false;
    var t = ctx.currentTime + 0.02;
    tone(1318.5, t, 1.1, 0.22); tone(1760, t + 0.16, 1.4, 0.2); tone(2637, t + 0.32, 0.9, 0.08);
    return true;
  }

  // Bel pintu "ding-dong" berulang khusus warga yang akan mengambil surat di kantor.
  function doorbell() {
    if (muted) return false;
    unlock();
    if (!ctx || ctx.state !== 'running') return false;
    var t = ctx.currentTime + 0.02;
    [0, 1.3].forEach(function (d) { tone(1568, t + d, 0.9, 0.3); tone(1244.5, t + d + 0.42, 1.3, 0.28); });
    return true;
  }
  function pickupAlarm() {
    var n = 0, played = doorbell();
    var h = setInterval(function () { if (++n >= 3 || muted) return clearInterval(h); doorbell(); }, 4500);
    return played;
  }

  function away() { return document.hidden || !document.hasFocus(); }
  function startRing() {
    if (!ringTimer) ringTimer = setInterval(function () { if (away()) chime(); else stopRing(); }, RING_EVERY);
    if (!titleTimer) {
      var on = false;
      titleTimer = setInterval(function () { on = !on; document.title = on ? '(' + unread + ') Baru dari warga' : baseTitle; }, 1100);
    }
  }
  function stopRing() {
    clearInterval(ringTimer); ringTimer = null; clearInterval(titleTimer); titleTimer = null;
    document.title = baseTitle; unread = 0;
  }
  function onBack() { if (!away()) stopRing(); }
  document.addEventListener('visibilitychange', onBack);
  window.addEventListener('focus', onBack);

  function esc(s) { var d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
  function toast(item, blocked) {
    var t = document.createElement('a');
    t.className = 'ax-toast t-' + item.type; t.href = item.url; t.setAttribute('data-testid', 'notif-toast-' + item.type);
    t.innerHTML = '<span class="ax-toast-ic"><i class="bi ' + (ICON[item.type] || 'bi-bell') + '"></i></span>' +
      '<span class="ax-toast-body"><strong>' + esc(item.label) + (item.type === 'ambil' ? '' : ' baru') + '</strong><small>' + esc(item.text) + '</small>' +
      (blocked ? '<em>Klik di mana saja agar suara notifikasi aktif</em>' : '') + '</span>' +
      '<button type="button" class="ax-toast-x" aria-label="Tutup">&times;</button>';
    t.querySelector('.ax-toast-x').addEventListener('click', function (e) { e.preventDefault(); e.stopPropagation(); close(t); });
    stack.prepend(t);
    requestAnimationFrame(function () { t.classList.add('in'); });
    while (stack.children.length > 4) stack.lastChild.remove();
    if (item.type === 'ambil') return;
    setTimeout(function () { if (!away()) close(t); else document.addEventListener('visibilitychange', function h() { if (!document.hidden) { document.removeEventListener('visibilitychange', h); setTimeout(function () { close(t); }, 12000); } }); }, 12000);
  }
  function close(t) { t.classList.remove('in'); t.classList.add('out'); setTimeout(function () { t.remove(); }, 400); }

  function poll() {
    fetch(base + '/admin/notif/pulse', { credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error('stop'); return r.json(); })
      .then(function (data) {
        if (!data || !data.ok) throw new Error('stop');
        seenKey = 'desa_notif_seen_' + data.user;
        var seen = {}; try { seen = JSON.parse(localStorage.getItem(seenKey) || 'null'); } catch (e) { seen = null; }
        var first = !seen; seen = seen || {};
        var fresh = [];
        data.items.forEach(function (it) {
          if (!first && seen[it.type] !== undefined && it.id > seen[it.type]) fresh.push(it);
          seen[it.type] = Math.max(it.id, seen[it.type] || 0);
        });
        localStorage.setItem(seenKey, JSON.stringify(seen));
        if (!fresh.length) return;
        var played = fresh.some(function (it) { return it.type === 'ambil'; }) ? pickupAlarm() : chime();
        fresh.forEach(function (it) { toast(it, !played && !muted); });
        if (away()) { unread += fresh.length; startRing(); }
        window.dispatchEvent(new CustomEvent('desa:notif', { detail: fresh }));
      })
      .then(function () { setTimeout(poll, POLL); })
      .catch(function (e) { if (e.message !== 'stop') setTimeout(poll, POLL * 2); });
  }
  // Sinkronkan antartab: tab lain yang sudah membaca tidak berbunyi ulang untuk item yang sama.
  window.addEventListener('storage', function (e) { if (e.key === seenKey && !away()) stopRing(); });
  setTimeout(poll, 1200);
})();
