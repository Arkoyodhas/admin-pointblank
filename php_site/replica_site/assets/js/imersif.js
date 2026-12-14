/* Beranda imersif: video latar hemat, pop-up pengumuman, garis waktu sejarah. */
(function () {
  'use strict';
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
  var saveData = !!(navigator.connection && navigator.connection.saveData);
  function onLoaded(fn) { if (window.DESA_LOADED || !document.getElementById('gLoader')) fn(); else addEventListener('desa:loaded', fn, { once: true }); }
  function lazyVideo(v, play) { if (!v.src && v.dataset.src) v.src = v.dataset.src; if (play) { var p = v.play(); if (p && p.catch) p.catch(function () {}); } else v.pause(); }

  /* Video latar: hanya varian perangkat yang cocok, berhenti saat tak terlihat / hemat daya. */
  var bgVideos = [].slice.call(document.querySelectorAll('.hx-bg video[data-media]'));
  if (bgVideos.length) {
    var vis = true;
    var sync = function () {
      bgVideos.forEach(function (v) {
        var match = matchMedia(v.dataset.media).matches;
        if (saveData) return;
        if (match) lazyVideo(v, vis && !document.hidden); else if (v.src) v.pause();
      });
    };
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { vis = en[0].isIntersecting; sync(); }).observe(document.querySelector('.hx-bg'));
    document.addEventListener('visibilitychange', sync);
    addEventListener('resize', sync, { passive: true });
    sync();
  }

  /* Pop-up pengumuman */
  var pop = document.getElementById('gPopup');
  if (pop) {
    var key = 'desa_popup_' + pop.dataset.sig, today = new Date().toISOString().slice(0, 10), seen = null;
    try { seen = localStorage.getItem(key); } catch (e) {}
    var skip = pop.dataset.freq === 'once' ? !!seen : seen === today;
    if (!skip) {
      var started = false, start = function () { if (started) return; started = true; setTimeout(openPop, 450); };
      onLoaded(start);
      setTimeout(start, 6000);
    }
  }
  function lockScroll(on) {
    document.documentElement.classList.toggle('gp-lock', on);
    var l = window.desaLenis; if (l) { if (on && l.stop) l.stop(); if (!on && l.start) l.start(); }
  }
  function openPop() {
    if (!pop.hidden) return;
    var slides = pop.querySelectorAll('.gp-slide'), dots = pop.querySelectorAll('.gp-dot'), cur = 0, timer = null, last = document.activeElement;
    function go(i) {
      cur = (i + slides.length) % slides.length;
      [].forEach.call(slides, function (s, k) {
        s.classList.toggle('is-on', k === cur);
        var v = s.querySelector('video'); if (v) lazyVideo(v, k === cur);
      });
      [].forEach.call(dots, function (d, k) { d.classList.toggle('is-on', k === cur); });
    }
    function auto() { clearInterval(timer); if (slides.length > 1 && !reduce) timer = setInterval(function () { go(cur + 1); }, 6000); }
    function close() {
      clearInterval(timer); pop.classList.remove('is-open'); lockScroll(false);
      try { localStorage.setItem(key, today); } catch (e) {}
      setTimeout(function () { pop.hidden = true; [].forEach.call(pop.querySelectorAll('video'), function (v) { v.pause(); }); if (last && last.focus) last.focus(); }, 350);
      document.removeEventListener('keydown', esc);
    }
    function esc(e) {
      if (e.key === 'Escape') close(); if (e.key === 'ArrowRight') { go(cur + 1); auto(); } if (e.key === 'ArrowLeft') { go(cur - 1); auto(); }
      if (e.key === 'Tab') {
        var f = [].filter.call(pop.querySelectorAll('button, a[href]'), function (x) { return x.offsetParent !== null && !x.closest('.gp-slide:not(.is-on)'); });
        if (!f.length) return;
        if (e.shiftKey && document.activeElement === f[0]) { e.preventDefault(); f[f.length - 1].focus(); }
        else if (!e.shiftKey && document.activeElement === f[f.length - 1]) { e.preventDefault(); f[0].focus(); }
      }
    }
    pop.hidden = false; lockScroll(true); requestAnimationFrame(function () { pop.classList.add('is-open'); });
    go(0); auto();
    pop.querySelector('.gp-close').focus({ preventScroll: true });
    pop.addEventListener('click', function (e) {
      if (e.target === pop || e.target.closest('.gp-close')) { close(); return; }
      var a = e.target.closest('.gp-arrow'), d = e.target.closest('.gp-dot');
      if (a) { go(cur + +a.dataset.dir); auto(); }
      if (d) { go(+d.dataset.i); auto(); }
      if (e.target.closest('.gp-btn')) { try { localStorage.setItem(key, today); } catch (er) {} }
    });
    var sx = 0;
    pop.addEventListener('touchstart', function (e) { sx = e.touches[0].clientX; }, { passive: true });
    pop.addEventListener('touchend', function (e) { var dx = e.changedTouches[0].clientX - sx; if (Math.abs(dx) > 45) { go(cur + (dx < 0 ? 1 : -1)); auto(); } }, { passive: true });
    document.addEventListener('keydown', esc);
  }

  /* Garis waktu: muncul satu per satu + rel menyala mengikuti guliran. */
  var items = document.querySelectorAll('[data-gt-reveal]');
  if (items.length) {
    setTimeout(function () { [].forEach.call(items, function (el) { var r = el.getBoundingClientRect(); if (r.top < innerHeight) el.classList.add('is-in'); }); }, 1200);
    if (reduce || !('IntersectionObserver' in window)) [].forEach.call(items, function (el) { el.classList.add('is-in'); });
    else {
      var io = new IntersectionObserver(function (en) {
        en.forEach(function (x) {
          var v = x.target.querySelector('video');
          if (x.isIntersecting) { x.target.classList.add('is-in'); if (v && !saveData) lazyVideo(v, true); }
          else if (v && v.src) v.pause();
        });
      }, { rootMargin: '0px 0px -12% 0px', threshold: 0.15 });
      [].forEach.call(items, function (el) { io.observe(el); });
    }
  }
  var tl = document.querySelector('.gt-timeline');
  if (tl) {
    var fill = tl.querySelector('.gt-rail-fill'), years = tl.querySelectorAll('.gt-item'), ticking = false;
    var upd = function () {
      ticking = false;
      var r = tl.getBoundingClientRect(), mid = innerHeight * 0.55;
      var p = Math.max(0, Math.min(1, (mid - r.top) / r.height));
      fill.style.transform = 'scaleY(' + p.toFixed(4) + ')';
      [].forEach.call(years, function (y) { var b = y.getBoundingClientRect(); y.classList.toggle('is-lit', b.top < mid); });
    };
    addEventListener('scroll', function () { if (!ticking) { ticking = true; requestAnimationFrame(upd); } }, { passive: true });
    upd();
  }

  /* Header halaman: lapisan pemandangan bergeser pelan saat digulir. */
  var phScene = document.querySelector('[data-ph-scene]');
  if (phScene && !reduce) {
    var phLayers = [].slice.call(phScene.querySelectorAll('[data-depth]')), phHead = phScene.parentNode;
    var phTick = false, phVis = true;
    var phDraw = function () {
      phTick = false;
      var sy = Math.min(scrollY, phHead.offsetHeight);
      phLayers.forEach(function (el) { el.style.transform = 'translate3d(0,' + (sy * +el.dataset.depth * 0.6).toFixed(2) + 'px,0)'; });
    };
    var phReq = function () { if (!phTick && phVis) { phTick = true; requestAnimationFrame(phDraw); } };
    if ('IntersectionObserver' in window) new IntersectionObserver(function (en) { phVis = en[0].isIntersecting; if (phVis) phReq(); }).observe(phHead);
    addEventListener('scroll', phReq, { passive: true });
    phReq();
  }

  /* Pop-up detail sejarah: ketuk kartu periode untuk melihat foto/video besar & cerita lengkap. */
  var gtCards = document.querySelectorAll('[data-gt-open]');
  if (gtCards.length) {
    var gm = document.createElement('div');
    gm.className = 'gp gt-pop'; gm.hidden = true; gm.id = 'gtPopup';
    gm.setAttribute('role', 'dialog'); gm.setAttribute('aria-modal', 'true'); gm.setAttribute('aria-labelledby', 'gtPopTitle');
    gm.setAttribute('data-lenis-prevent', ''); gm.setAttribute('data-testid', 'sejarah-popup');
    gm.innerHTML = '<div class="gp-card"><button type="button" class="gp-close" aria-label="Tutup" data-testid="sejarah-popup-close"><i class="bi bi-x-lg"></i></button>' +
      '<div class="gp-track"><article class="gp-slide is-on"><div class="gp-media" data-gm-media></div><div class="gp-body"><span class="gt-pop-year" data-gm-year></span><h2 class="gp-title" id="gtPopTitle" data-gm-title></h2><div class="gt-pop-story" data-gm-story></div></div></article></div></div>';
    document.body.appendChild(gm);
    var gmLast = null;
    var gmKey = function (e) { if (e.key === 'Escape') gmClose(); };
    var gmClose = function () {
      gm.classList.remove('is-open'); lockScroll(false);
      document.removeEventListener('keydown', gmKey);
      setTimeout(function () { gm.hidden = true; gm.querySelector('[data-gm-media]').innerHTML = ''; if (gmLast && gmLast.focus) gmLast.focus(); }, 350);
    };
    var gmOpen = function (card) {
      var item = card.closest('.gt-item');
      var media = gm.querySelector('[data-gm-media]'), src = card.querySelector('.gt-media img, .gt-media video');
      media.innerHTML = '';
      gm.querySelector('.gp-slide').classList.toggle('no-media', !src);
      if (src) {
        var el = src.cloneNode(true);
        if (el.tagName === 'VIDEO') { el.src = el.getAttribute('src') || el.dataset.src || ''; el.controls = true; el.muted = true; el.autoplay = !reduce; }
        else el.removeAttribute('loading');
        media.appendChild(el);
      }
      var yr = item && item.querySelector('.gt-year');
      gm.querySelector('[data-gm-year]').textContent = yr ? yr.textContent.trim() : '';
      var h = card.querySelector('.gt-text h2');
      gm.querySelector('[data-gm-title]').textContent = h ? h.textContent : '';
      var st = card.querySelector('.gt-text p'); gm.querySelector('[data-gm-story]').innerHTML = st ? st.innerHTML : '';
      gmLast = document.activeElement;
      var rc = card.getBoundingClientRect();
      gm.style.setProperty('--gx', Math.round(rc.left + rc.width / 2) + 'px');
      gm.style.setProperty('--gy', Math.round(rc.top + rc.height / 2) + 'px');
      gm.hidden = false; lockScroll(true);
      requestAnimationFrame(function () { gm.classList.add('is-open'); });
      gm.querySelector('.gp-close').focus({ preventScroll: true });
      document.addEventListener('keydown', gmKey);
    };
    gm.addEventListener('click', function (e) { if (e.target === gm || e.target.closest('.gp-close')) gmClose(); });
    [].forEach.call(gtCards, function (c) {
      c.addEventListener('click', function () { gmOpen(c); });
      c.addEventListener('keydown', function (e) { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); gmOpen(c); } });
    });
  }
})();
