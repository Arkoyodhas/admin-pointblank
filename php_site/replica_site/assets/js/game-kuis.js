/* Kuis Pengetahuan Desa: soal dibuka & dinilai oleh server (waktu dihitung server). */
(function () {
  'use strict';
  var G = window.DesaGame, $ = function (id) { return document.getElementById(id); };
  if (!G || !$('kuisStart')) return;
  var limit = 15, count = 10, timer = null, t0 = 0, locked = false;

  function reviewHtml(list) {
    return '<div class="gm-review">' + list.map(function (r, i) {
      var ok = r.c === r.a;
      return '<div class="gm-rev ' + (ok ? 'ok' : 'no') + '"><b>' + (i + 1) + '. ' + G.esc(r.q) + '</b><div>Jawaban: ' + G.esc(r.o[r.a]) + (ok ? ' <i class="bi bi-check-circle-fill text-success"></i>' : '') + '</div><div class="small text-muted">' + G.esc(r.x) + '</div></div>';
    }).join('') + '</div>';
  }
  function showPlayed(res) {
    $('kuisIntro').hidden = true; $('kuisBox').hidden = true; $('kuisEnd').hidden = false;
    $('kuisEnd').innerHTML = '<div class="text-center mb-3"><h2 class="h5 fw-bold">Anda sudah main kuis hari ini</h2><div class="gm-bigscore">' + G.fmt(res.score) + '</div><p class="text-muted">Soal baru tersedia besok pukul 00.00 WIB. Sampai jumpa besok!</p></div><h3 class="h6 fw-bold">Pembahasan</h3>' + reviewHtml(res.review || []);
  }
  function start() {
    $('kuisStart').disabled = true;
    G.post('start', { game: 'kuis' }).then(function (res) {
      $('kuisStart').disabled = false;
      if (!res.ok) { alert(res.error); return; }
      if (res.played) { showPlayed(res); return; }
      limit = res.time; count = res.count;
      $('kuisIntro').hidden = true; $('kuisBox').hidden = false;
      next();
    });
  }
  function next() {
    $('kuisNext').hidden = true; $('kuisExplain').hidden = true;
    G.post('question', { game: 'kuis' }).then(function (q) {
      if (!q.ok) { alert(q.error); return; }
      if (q.done) { finish(q.score); return; }
      locked = false;
      $('kuisNo').textContent = 'Soal ' + (q.i + 1) + ' dari ' + count;
      $('kuisQ').textContent = q.q;
      $('kuisOpts').innerHTML = q.o.map(function (o, i) { return '<button class="gm-opt" data-i="' + i + '" data-testid="kuis-option-' + i + '"><span>' + 'ABCD'[i] + '</span>' + G.esc(o) + '</button>'; }).join('');
      t0 = performance.now();
      clearInterval(timer);
      timer = setInterval(function () {
        var left = Math.max(0, 1 - (performance.now() - t0) / (limit * 1000));
        $('kuisBar').style.transform = 'scaleX(' + left + ')';
        $('kuisBar').classList.toggle('is-low', left < 0.3);
        if (left <= 0) answer(-1);
      }, 100);
    });
  }
  function answer(choice) {
    if (locked) return;
    locked = true; clearInterval(timer);
    G.post('answer', { game: 'kuis', choice: choice }).then(function (r) {
      if (!r.ok) { alert(r.error); return; }
      [].forEach.call($('kuisOpts').children, function (b, i) {
        b.disabled = true;
        if (i === r.a) b.classList.add('is-right');
        else if (i === choice) b.classList.add('is-wrong');
      });
      G.sfx(r.correct ? 'good' : 'bad'); G.buzz(r.correct ? 15 : 60);
      $('kuisScore').textContent = G.fmt(r.score);
      $('kuisScore').classList.remove('gm-pop'); void $('kuisScore').offsetWidth; $('kuisScore').classList.add('gm-pop');
      $('kuisExplain').hidden = false;
      $('kuisExplain').innerHTML = (r.correct ? '<b class="text-success">Benar! +' + r.pts + '</b> ' : '<b class="text-danger">' + (choice < 0 ? 'Waktu habis.' : 'Kurang tepat.') + '</b> ') + G.esc(r.x);
      $('kuisNext').hidden = false;
      $('kuisNext').textContent = r.last ? 'Lihat hasil' : 'Lanjut';
    });
  }
  function finish(score) {
    $('kuisBox').hidden = true; $('kuisEnd').hidden = false;
    $('kuisEnd').innerHTML = '<div class="text-center"><h2 class="h5 fw-bold">Kuis selesai!</h2><div class="gm-bigscore">' + G.fmt(score) + '</div><p class="small" id="kuisMsg">Menyimpan skor…</p></div>';
    G.confetti($('kuisStage'));
    G.submit('kuis', {}).then(function (res) {
      $('kuisMsg').textContent = res.ok ? (res.rank ? 'Anda peringkat ' + res.rank + ' bulan ini. ' : '') + 'Kembali besok untuk soal baru!' : res.error;
      $('kuisEnd').insertAdjacentHTML('beforeend', '<div class="text-center mt-2"><a class="btn btn-success" target="_blank" rel="noopener" href="' + G.share('Skor kuis desa saya hari ini ' + score + '! Ikut main: ' + location.href) + '"><i class="bi bi-whatsapp me-1"></i>Bagikan</a></div>');
      G.post('start', { game: 'kuis' }).then(function (p) { if (p.ok && p.played) $('kuisEnd').insertAdjacentHTML('beforeend', '<h3 class="h6 fw-bold mt-4">Pembahasan</h3>' + reviewHtml(p.review)); });
    });
  }
  $('kuisStart').onclick = start;
  $('kuisNext').onclick = next;
  $('kuisOpts').addEventListener('click', function (e) { var b = e.target.closest('.gm-opt'); if (b) answer(+b.getAttribute('data-i')); });
})();
