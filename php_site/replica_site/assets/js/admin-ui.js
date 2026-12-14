/* Admin UI: grup sidebar yang bisa dilipat, pencarian menu, dan animasi masuk konten. */
(function () {
  'use strict';
  var KEY = 'desa_admin_groups';
  var groups = [].slice.call(document.querySelectorAll('.sb-group'));
  var saved = {}; try { saved = JSON.parse(localStorage.getItem(KEY) || '{}'); } catch (e) { saved = {}; }

  function setOpen(g, open, persist) {
    g.classList.toggle('is-open', open);
    g.querySelector('.sb-group-head').setAttribute('aria-expanded', open ? 'true' : 'false');
    if (persist) { saved[g.dataset.group] = open; localStorage.setItem(KEY, JSON.stringify(saved)); }
  }
  groups.forEach(function (g) {
    var hasActive = !!g.querySelector('a.active');
    if (hasActive) setOpen(g, true, false);
    else if (saved[g.dataset.group] !== undefined) setOpen(g, !!saved[g.dataset.group], false);
    g.querySelector('.sb-group-head').addEventListener('click', function () { setOpen(g, !g.classList.contains('is-open'), true); });
  });
  requestAnimationFrame(function () { document.body.classList.add('sb-ready'); });

  var active = document.querySelector('.sidebar-nav a.active'), nav = document.querySelector('.sidebar-nav');
  if (active && nav && !sessionStorage.getItem('desa_admin_sidebar_scroll')) {
    setTimeout(function () { var r = active.getBoundingClientRect(), n = nav.getBoundingClientRect(); if (r.bottom > n.bottom || r.top < n.top) nav.scrollTop += r.top - n.top - 120; }, 60);
  }

  /* Pencarian menu */
  var input = document.getElementById('sbSearch'), empty = document.getElementById('sbEmpty');
  if (input) {
    var links = [].slice.call(document.querySelectorAll('.sidebar-nav a'));
    input.addEventListener('input', function () {
      var q = input.value.trim().toLowerCase(), any = false;
      document.body.classList.toggle('sb-searching', q !== '');
      links.forEach(function (a) {
        var hit = !q || a.textContent.toLowerCase().indexOf(q) !== -1;
        a.hidden = !hit; if (hit) any = true;
      });
      groups.forEach(function (g) {
        var vis = [].some.call(g.querySelectorAll('a'), function (a) { return !a.hidden; });
        g.hidden = !vis;
      });
      if (empty) empty.hidden = any;
    });
    input.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') { var first = links.find(function (a) { return !a.hidden; }); if (first) location.href = first.href; }
      if (e.key === 'Escape') { input.value = ''; input.dispatchEvent(new Event('input')); input.blur(); }
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test((document.activeElement || {}).tagName || '') && !document.activeElement.isContentEditable) { e.preventDefault(); input.focus(); }
    });
  }

  var onScroll = function () { document.body.classList.toggle('ax-scrolled', window.scrollY > 70); };
  window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

  /* Animasi masuk: kartu & baris tabel muncul berurutan */
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var targets = [].slice.call(document.querySelectorAll('.admin-content .acard, .admin-content .stat-tile, .admin-content .card, .ap-rise'));
  targets.forEach(function (el, i) { el.classList.add('ax-in'); el.style.setProperty('--ax-d', Math.min(i, 8) * 55 + 'ms'); });
  [].slice.call(document.querySelectorAll('.admin-content .table-admin tbody tr')).slice(0, 18).forEach(function (tr, i) {
    tr.classList.add('ax-row'); tr.style.setProperty('--ax-d', 120 + i * 28 + 'ms');
  });
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) { if (en.isIntersecting) { en.target.classList.add('ax-shown'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -6% 0px' });
    targets.forEach(function (el) { io.observe(el); });
  } else targets.forEach(function (el) { el.classList.add('ax-shown'); });
})();
