/* HP: tombol kecil ber-ikon diberi label tersembunyi + aria-label agar tampil sebagai ikon bulat yang rapi. */
(function () {
  function prep(root) {
    (root || document).querySelectorAll('.btn-sm, .btn-group-sm > .btn').forEach(function (b) {
      if (b.dataset.axIco || b.classList.contains('w-100') || b.closest('.modal-footer, .dropdown-menu, .pagination, form .d-grid')) return;
      var icon = b.querySelector(':scope > i.bi');
      if (!icon) return;
      var text = '';
      [].slice.call(b.childNodes).forEach(function (n) {
        if (n.nodeType === 3 && n.textContent.trim()) {
          text += n.textContent.trim() + ' ';
          var s = document.createElement('span'); s.className = 'ax-btn-label'; s.textContent = n.textContent;
          b.replaceChild(s, n);
        } else if (n.nodeType === 1 && n !== icon && n.tagName === 'SPAN' && !n.classList.contains('badge')) {
          text += n.textContent.trim() + ' '; n.classList.add('ax-btn-label');
        }
      });
      text = text.trim();
      b.dataset.axIco = '1';
      if (!text && !b.getAttribute('aria-label') && !b.title) return;
      if (text && !b.getAttribute('aria-label')) b.setAttribute('aria-label', text);
      if (text && !b.title) b.title = text;
      b.classList.add('ax-icobtn');
    });
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', function () { prep(); }); else prep();
  window.axPrepIconButtons = prep;
})();
