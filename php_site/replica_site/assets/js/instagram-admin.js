(function () {
  'use strict';
  var C = window.IG_CFG || {};
  function post(path, data) {
    var fd = new FormData(); fd.append('csrf_token', C.csrf);
    Object.keys(data).forEach(function (k) { fd.append(k, data[k]); });
    return fetch(C.base + '/' + path, { method: 'POST', body: fd, credentials: 'same-origin' }).then(function (r) { return r.json(); });
  }
  function get(path, q) { return fetch(C.base + '/' + path + '?' + new URLSearchParams(q), { credentials: 'same-origin' }).then(function (r) { return r.json(); }); }
  function esc(s) { var d = document.createElement('div'); d.textContent = s == null ? '' : String(s); return d.innerHTML; }

  var activeTab = document.querySelector('.ap-tabs a.active');
  if (activeTab) activeTab.scrollIntoView({ block: 'nearest', inline: 'center' });

  /* Riwayat: pantau postingan yang sedang diproses (Reels) */
  (C.pending || []).forEach(function (id) {
    var tries = 0;
    (function tick() {
      post('check', { id: id }).then(function (r) {
        var row = document.querySelector('tr[data-post="' + id + '"]');
        if (row && r.status !== 'processing') {
          var map = { published: ['ok', 'Terbit'], error: ['bad', 'Gagal'] }[r.status] || ['wait', r.status];
          row.querySelector('.js-status').innerHTML = '<span class="ap-pill is-' + map[0] + '">' + map[1] + '</span>';
          if (r.permalink) row.querySelector('.js-link').innerHTML = '<a class="btn btn-sm btn-light" target="_blank" rel="noopener" href="' + esc(r.permalink) + '">Lihat</a>';
          return;
        }
        if (++tries < 20) setTimeout(tick, 15000);
      });
    })();
  });

  /* Form posting: pratinjau & jenis konten */
  var form = document.getElementById('igPostForm');
  if (form) {
    var file = document.getElementById('igFile'), news = document.getElementById('igNews'), cap = document.getElementById('igCaption'),
        prev = document.getElementById('igPreview'), prevCap = document.getElementById('igPreviewCap'), count = document.getElementById('igCount');
    var setPrev = function (src, video) {
      prev.innerHTML = src ? (video ? '<video src="' + src + '" muted autoplay loop playsinline></video>' : '<img src="' + src + '" alt="">') : '<i class="bi bi-image"></i><span>Pratinjau</span>';
    };
    var sync = function () {
      var reels = form.querySelector('[name="media_type"]:checked').value === 'REELS';
      document.getElementById('igNewsWrap').hidden = reels;
      if (reels) news.value = '';
      file.accept = reels ? 'video/mp4' : 'image/jpeg,image/png,image/webp';
      document.getElementById('igFileLabel').textContent = reels ? 'Video Reels (MP4)' : 'Foto (JPG/PNG/WEBP)';
      document.getElementById('igFileWrap').style.opacity = news.value ? .45 : 1;
      if (file.files[0]) setPrev(URL.createObjectURL(file.files[0]), reels);
      else if (news.value) setPrev(news.selectedOptions[0].dataset.thumb, false);
      else setPrev('', false);
    };
    form.addEventListener('change', sync);
    cap.addEventListener('input', function () { count.textContent = cap.value.length; prevCap.textContent = cap.value || 'Caption akan tampil di sini.'; });
    form.addEventListener('submit', function () { var b = form.querySelector('[type=submit],button:not([type])'); if (b) { b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Mengirim ke Instagram…'; } });
    sync();
  }

  /* Panel konten: insights + komentar + balasan */
  var panel = document.getElementById('igPanel');
  if (!panel) return;
  function close() { panel.classList.remove('open'); setTimeout(function () { panel.hidden = true; }, 300); }
  panel.querySelectorAll('[data-close]').forEach(function (el) { el.addEventListener('click', close); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !panel.hidden) close(); });

  function renderComments(box, list) {
    if (!list.length) { box.innerHTML = '<p class="small text-muted">Belum ada komentar.</p>'; return; }
    box.innerHTML = list.map(function (c) {
      var replies = ((c.replies && c.replies.data) || []).map(function (r) {
        return '<div class="ig-reply"><strong>@' + esc(r.username) + '</strong> ' + esc(r.text) + '</div>';
      }).join('');
      return '<div class="ig-comment" data-testid="ig-comment-' + esc(c.id) + '"><div><strong>@' + esc(c.username) + '</strong> ' + esc(c.text) + '</div>' +
        '<small class="text-muted">' + new Date(c.timestamp).toLocaleString('id-ID') + '</small>' + replies +
        '<form class="ig-reply-form" data-comment="' + esc(c.id) + '"><input class="form-control form-control-sm" name="message" placeholder="Balas komentar…" maxlength="2200" required data-testid="ig-reply-input-' + esc(c.id) + '">' +
        '<button class="btn btn-sm btn-primary" data-testid="ig-reply-send-' + esc(c.id) + '"><i class="bi bi-send"></i></button></form></div>';
    }).join('');
  }

  document.getElementById('igPanelComments').addEventListener('submit', function (e) {
    var f = e.target.closest('.ig-reply-form'); if (!f) return;
    e.preventDefault();
    var input = f.querySelector('input'), btn = f.querySelector('button'), msg = input.value.trim();
    if (!msg) return;
    btn.disabled = true;
    post('reply', { comment: f.dataset.comment, message: msg }).then(function (r) {
      btn.disabled = false;
      if (!r.ok) { alert(r.error || 'Balasan gagal dikirim.'); return; }
      f.insertAdjacentHTML('beforebegin', '<div class="ig-reply is-new"><strong>Anda</strong> ' + esc(msg) + '</div>');
      input.value = '';
    });
  });

  document.querySelectorAll('.ig-tile').forEach(function (t) {
    t.addEventListener('click', function () {
      var id = t.dataset.media;
      document.getElementById('igPanelImg').src = t.dataset.thumb || '';
      document.getElementById('igPanelCaption').textContent = t.dataset.caption || '';
      document.getElementById('igPanelLink').href = t.dataset.link || '#';
      var insBox = document.getElementById('igPanelInsights'), comBox = document.getElementById('igPanelComments');
      insBox.innerHTML = '<span class="text-muted small">Memuat…</span>'; comBox.innerHTML = '<span class="text-muted small">Memuat…</span>';
      panel.hidden = false; requestAnimationFrame(function () { panel.classList.add('open'); });
      var L = { views: 'Tayangan', reach: 'Jangkauan', likes: 'Suka', comments: 'Komentar', saved: 'Disimpan', shares: 'Dibagikan', total_interactions: 'Interaksi' };
      get('insights', { media: id }).then(function (r) {
        insBox.innerHTML = r.ok ? Object.keys(L).filter(function (k) { return k in r.insights; }).map(function (k) { return '<div><strong>' + r.insights[k] + '</strong><span>' + L[k] + '</span></div>'; }).join('') || '<span class="small text-muted">Belum ada data.</span>'
          : '<span class="small text-danger">' + esc(r.error) + '</span>';
      });
      get('comments', { media: id }).then(function (r) { if (r.ok) renderComments(comBox, r.comments); else comBox.innerHTML = '<span class="small text-danger">' + esc(r.error) + '</span>'; });
    });
  });
})();
