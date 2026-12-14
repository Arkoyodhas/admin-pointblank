/* Tangkap Ikan Kolam: canvas, ikan biasa/emas/cepat, daun & sampah (penalti), kombo, makin cepat menjelang akhir. */
(function () {
  'use strict';
  var G = window.DesaGame, cv = document.getElementById('ikanCanvas');
  if (!G || !cv) return;
  var ctx = cv.getContext('2d'), stage = document.getElementById('ikanStage');
  var $ = function (id) { return document.getElementById(id); };
  var W = 0, H = 0, dpr = Math.min(window.devicePixelRatio || 1, 2);
  var things = [], pops = [], ripples = [], running = false, dur = 45, endAt = 0, score = 0, catches = 0, streak = 0, last = 0, spawnAcc = 0;
  var pads = [];

  function resize() {
    var r = stage.getBoundingClientRect();
    W = r.width; H = r.height;
    cv.width = W * dpr; cv.height = H * dpr; cv.style.width = W + 'px'; cv.style.height = H + 'px';
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    pads = [];
    for (var i = 0; i < 6; i++) pads.push({ x: Math.random() * W, y: Math.random() * H, r: 18 + Math.random() * 16, a: Math.random() * 6 });
  }
  window.addEventListener('resize', resize);

  var TYPES = {
    biasa: { pts: 10, speed: 70, size: 22, color: ['#ff8a3d', '#ffd08a'], w: 60 },
    cepat: { pts: 25, speed: 150, size: 18, color: ['#e53935', '#ff8a80'], w: 18 },
    emas: { pts: 50, speed: 110, size: 20, color: ['#f5c518', '#fff3b0'], w: 7 },
    daun: { pts: -5, speed: 40, size: 22, color: ['#3c9a4a', '#7ccf7a'], w: 10 },
    sampah: { pts: -5, speed: 35, size: 16, color: ['#8d9aa3', '#cfd8dc'], w: 6 }
  };
  function pickType() {
    var tot = 0, k;
    for (k in TYPES) tot += TYPES[k].w;
    var r = Math.random() * tot;
    for (k in TYPES) { r -= TYPES[k].w; if (r <= 0) return k; }
    return 'biasa';
  }
  function spawn(progress) {
    var type = pickType(), t = TYPES[type], dir = Math.random() < 0.5 ? 1 : -1;
    var sp = t.speed * (1 + progress * 0.9) * (0.8 + Math.random() * 0.4);
    things.push({ type: type, x: dir > 0 ? -40 : W + 40, y: 40 + Math.random() * (H - 80), vx: sp * dir, ph: Math.random() * 6, size: t.size * (W < 500 ? 1.15 : 1), life: 0 });
  }

  function drawFish(f) {
    var t = TYPES[f.type], s = f.size, dir = f.vx > 0 ? 1 : -1, wig = Math.sin(f.ph * 8) * 0.35;
    ctx.save(); ctx.translate(f.x, f.y); ctx.scale(dir, 1);
    if (f.type === 'daun') {
      ctx.fillStyle = t.color[0]; ctx.beginPath(); ctx.arc(0, 0, s, 0.3, Math.PI * 2 - 0.3); ctx.lineTo(0, 0); ctx.fill();
      ctx.strokeStyle = t.color[1]; ctx.lineWidth = 2; ctx.beginPath(); ctx.moveTo(0, 0); ctx.lineTo(-s * 0.8, 0); ctx.stroke();
    } else if (f.type === 'sampah') {
      ctx.rotate(f.ph); ctx.fillStyle = t.color[0]; ctx.fillRect(-s * 0.5, -s, s, s * 2);
      ctx.fillStyle = t.color[1]; ctx.fillRect(-s * 0.5, -s * 0.4, s, s * 0.5);
    } else {
      var g = ctx.createLinearGradient(0, -s, 0, s); g.addColorStop(0, t.color[1]); g.addColorStop(1, t.color[0]);
      ctx.fillStyle = g;
      ctx.beginPath(); ctx.ellipse(0, 0, s * 1.4, s * 0.75, 0, 0, Math.PI * 2); ctx.fill();
      ctx.beginPath(); ctx.moveTo(-s * 1.2, 0); ctx.lineTo(-s * 2.2, -s * (0.7 + wig)); ctx.lineTo(-s * 2.2, s * (0.7 - wig)); ctx.closePath(); ctx.fill();
      ctx.fillStyle = '#fff'; ctx.beginPath(); ctx.arc(s * 0.75, -s * 0.18, s * 0.22, 0, 7); ctx.fill();
      ctx.fillStyle = '#1d2b27'; ctx.beginPath(); ctx.arc(s * 0.8, -s * 0.18, s * 0.11, 0, 7); ctx.fill();
      if (f.type === 'emas') { ctx.strokeStyle = 'rgba(255,255,255,.8)'; ctx.lineWidth = 2; ctx.beginPath(); ctx.arc(0, 0, s * 1.9 + Math.sin(f.ph * 4) * 3, 0, 7); ctx.stroke(); }
    }
    ctx.restore();
  }

  function frame(ts) {
    var dt = Math.min(0.05, (ts - (last || ts)) / 1000); last = ts;
    var left = Math.max(0, (endAt - performance.now()) / 1000), progress = 1 - left / dur;
    ctx.clearRect(0, 0, W, H);
    pads.forEach(function (p) {
      ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.a + ts / 9000); ctx.fillStyle = 'rgba(46,140,70,.55)';
      ctx.beginPath(); ctx.arc(0, 0, p.r, 0.35, Math.PI * 2 - 0.35); ctx.lineTo(0, 0); ctx.fill(); ctx.restore();
    });
    ripples = ripples.filter(function (r) { r.t += dt; ctx.strokeStyle = 'rgba(255,255,255,' + (0.7 - r.t) + ')'; ctx.lineWidth = 2; ctx.beginPath(); ctx.arc(r.x, r.y, 10 + r.t * 60, 0, 7); ctx.stroke(); return r.t < 0.7; });
    if (running) {
      spawnAcc += dt * (1.1 + progress * 2.6);
      while (spawnAcc > 1) { spawnAcc -= 1; spawn(progress); }
    }
    things = things.filter(function (f) {
      f.x += f.vx * dt; f.ph += dt; f.y += Math.sin(f.ph * 2) * 0.4; f.life += dt;
      drawFish(f);
      return f.x > -80 && f.x < W + 80 && !f.dead;
    });
    pops = pops.filter(function (p) { p.t += dt; ctx.globalAlpha = Math.max(0, 1 - p.t); ctx.fillStyle = p.c; ctx.font = 'bold 20px system-ui'; ctx.fillText(p.s, p.x, p.y - p.t * 40); ctx.globalAlpha = 1; return p.t < 1; });
    if (running) {
      $('ikanTime').textContent = Math.ceil(left);
      if (left <= 0) finish();
    }
    requestAnimationFrame(frame);
  }

  function mult() { return streak >= 10 ? 3 : streak >= 5 ? 2 : 1; }
  function hit(e) {
    if (!running) return;
    var r = cv.getBoundingClientRect(), x = e.clientX - r.left, y = e.clientY - r.top, best = null, bd = 1e9;
    things.forEach(function (f) { var d = Math.hypot(f.x - x, f.y - y); if (!f.dead && d < f.size * 2 + 8 && d < bd) { bd = d; best = f; } });
    ripples.push({ x: x, y: y, t: 0 });
    if (!best) { streak = 0; updateHud(); return; }
    best.dead = true;
    var t = TYPES[best.type];
    if (t.pts < 0) { score = Math.max(0, score - 5); streak = 0; G.sfx('bad'); G.buzz(60); pops.push({ x: x, y: y, s: '−5', c: '#ffdddd', t: 0 }); }
    else { streak++; catches++; var p = t.pts * mult(); score += p; G.sfx(best.type === 'emas' ? 'gold' : 'good'); G.buzz(15); pops.push({ x: x, y: y, s: '+' + p, c: best.type === 'emas' ? '#fff3b0' : '#fff', t: 0 }); }
    updateHud();
  }
  function updateHud() {
    $('ikanScore').textContent = G.fmt(score);
    var c = $('ikanCombo'); c.textContent = '×' + mult(); c.classList.toggle('is-hot', mult() > 1);
  }
  cv.addEventListener('pointerdown', hit);

  function start() {
    $('ikanStart').disabled = true;
    G.post('start', { game: 'ikan' }).then(function (res) {
      $('ikanStart').disabled = false;
      if (!res.ok) { alert(res.error); return; }
      dur = res.duration || 45; score = 0; catches = 0; streak = 0; things = []; updateHud();
      $('ikanIntro').hidden = true; $('ikanEnd').hidden = true;
      endAt = performance.now() + dur * 1000; running = true;
    });
  }
  function finish() {
    running = false;
    var end = $('ikanEnd');
    end.hidden = false;
    end.innerHTML = '<h2 class="h4 fw-bold">Waktu habis!</h2><div class="gm-bigscore">' + G.fmt(score) + '</div><p>' + catches + ' ikan tertangkap</p><p class="small" id="ikanMsg">Menyimpan skor…</p>';
    G.confetti(stage);
    G.submit('ikan', { score: score, catches: catches }).then(function (res) {
      var msg = res.ok ? (res.newBest ? 'Rekor baru Anda! ' : 'Skor terbaik Anda bulan ini: ' + G.fmt(res.best) + '. ') + (res.rank ? 'Peringkat ' + res.rank + ' bulan ini.' : '') : res.error;
      $('ikanMsg').textContent = msg;
      end.insertAdjacentHTML('beforeend', '<div class="d-flex gap-2 justify-content-center"><button class="btn btn-warning btn-lg" id="ikanAgain" data-testid="ikan-again">Main lagi</button><a class="btn btn-success btn-lg" target="_blank" rel="noopener" href="' + G.share('Saya dapat ' + score + ' poin di Tangkap Ikan Kolam ' + G.cfg.village + '! Coba kalahkan: ' + location.href) + '" data-testid="ikan-share"><i class="bi bi-whatsapp"></i></a></div>');
      $('ikanAgain').onclick = start;
    });
  }
  $('ikanStart').onclick = start;
  $('ikanSound').onclick = function () { G.toggleSound(this); };
  if (!G.soundOn()) $('ikanSound').innerHTML = '<i class="bi bi-volume-mute-fill"></i>';
  resize(); requestAnimationFrame(frame);
})();
