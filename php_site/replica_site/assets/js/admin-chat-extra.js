/* Live Chat admin: kirim foto/PDF, izin upload per warga, galeri berkas, catatan internal, unduh riwayat. */
(function () {
  'use strict';
  var C = window.ChatAdmin;
  if (!C) return;
  var $ = function (id) { return document.getElementById(id); };
  var esc = function (s) { return String(s || '').replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); };
  var room = null;

  window.addEventListener('chat:room', function (e) {
    room = e.detail.room;
    var on = !!room.allow_upload, b = $('btnUploadToggle');
    b.classList.toggle('is-on', on);
    b.setAttribute('aria-pressed', on ? 'true' : 'false');
    b.querySelector('span').textContent = 'Upload warga: ' + (on ? 'Nyala' : 'Mati');
    $('noteDot').hidden = !room.note;
    $('btnExport').href = C.base + '/admin/chat/export?room=' + encodeURIComponent(room.id);
  });

  $('btnUploadToggle').onclick = function () {
    if (!room) return;
    var b = this; b.disabled = true;
    C.post('/admin/chat/upload-toggle', { room_id: room.id, on: room.allow_upload ? '0' : '1' })
      .then(function () { C.reload(); }).finally(function () { b.disabled = false; });
  };

  function send(file) {
    if (!C.cur() || !file) return;
    if (file.size > 5 * 1024 * 1024) { alert('Ukuran file maksimal 5 MB.'); return; }
    var fd = new FormData(), btn = $('chatAttach'), inp = $('chatInput');
    fd.append('room_id', C.cur()); fd.append('file', file); fd.append('body', inp.value.trim()); fd.append('csrf_token', C.csrf);
    btn.disabled = true; btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    fetch(C.base + '/admin/chat/upload', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.json(); })
      .then(function (d) { if (!d.ok) throw new Error(d.error || 'Gagal mengirim file.'); inp.value = ''; C.reload(); })
      .catch(function (err) { alert(err.message); })
      .finally(function () { btn.disabled = false; btn.innerHTML = '<i class="bi bi-paperclip"></i>'; $('chatFile').value = ''; });
  }
  $('chatAttach').onclick = function () { $('chatFile').click(); };
  $('chatFile').onchange = function () { send(this.files[0]); };
  var panel = $('chatMessages');
  panel.addEventListener('dragover', function (e) { e.preventDefault(); panel.classList.add('is-drop'); });
  panel.addEventListener('dragleave', function () { panel.classList.remove('is-drop'); });
  panel.addEventListener('drop', function (e) { e.preventDefault(); panel.classList.remove('is-drop'); if (e.dataTransfer.files[0]) send(e.dataTransfer.files[0]); });

  $('btnFiles').onclick = function () {
    if (!room) return;
    var grid = $('chatFilesGrid');
    grid.innerHTML = '<div class="text-muted small">Memuat…</div>';
    bootstrap.Modal.getOrCreateInstance($('chatFilesModal')).show();
    C.api('/admin/chat/files?room=' + encodeURIComponent(room.id)).then(function (d) {
      var items = d.items || [];
      grid.innerHTML = items.length ? items.map(function (f) {
        var who = f.sender === 'user' ? 'Warga' : 'Admin';
        var thumb = f.type === 'image' ? '<img src="' + esc(f.url) + '" alt="" loading="lazy">' : '<i class="bi bi-file-earmark-pdf-fill"></i>';
        return '<div class="cf-item"><a class="cf-thumb" href="' + esc(f.url) + '" target="_blank" rel="noopener">' + thumb + '</a>' +
          '<div class="cf-meta"><span title="' + esc(f.name) + '">' + esc(f.name) + '</span><small>' + who + ' · ' + esc(f.time) + '</small></div>' +
          '<a class="cf-dl" href="' + esc(f.url) + '&dl=1" title="Unduh" data-testid="chat-file-dl-' + f.id + '"><i class="bi bi-download"></i></a></div>';
      }).join('') : '<div class="chat-files-empty"><i class="bi bi-images"></i><span>Belum ada foto atau PDF di percakapan ini.</span></div>';
    });
  };

  $('btnNote').onclick = function () {
    if (!room) return;
    $('chatNoteText').value = room.note || '';
    bootstrap.Modal.getOrCreateInstance($('chatNoteModal')).show();
  };
  $('chatNoteForm').addEventListener('submit', function (e) {
    e.preventDefault();
    if (!room) return;
    C.post('/admin/chat/note-save', { room_id: room.id, note: $('chatNoteText').value }).then(function () {
      bootstrap.Modal.getInstance($('chatNoteModal')).hide(); C.reload();
    });
  });
})();
