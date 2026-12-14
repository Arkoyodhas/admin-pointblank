/* Website Desa — diorama gambar dengan efek gerak 3D (miring mengikuti mouse / kemiringan HP,
   melayang pelan, kilau cahaya). Ringan: tanpa WebGL, hanya transform CSS di requestAnimationFrame. */
(function () {
  'use strict';
  var box = document.querySelector('.hx-diorama');
  var stage = box && box.querySelector('.hx-dio-stage');
  if (!stage) return;

  // Titik info: sentuh/klik untuk membuka, sentuh di luar atau Esc untuk menutup
  var spots = [].slice.call(stage.querySelectorAll('.hx-dio-spot'));
  function closeSpots(except) {
    spots.forEach(function (s) {
      if (s === except) return;
      s.classList.remove('is-open');
      s.querySelector('.hx-dio-pin').setAttribute('aria-expanded', 'false');
    });
  }
  spots.forEach(function (s) {
    var pin = s.querySelector('.hx-dio-pin');
    pin.addEventListener('click', function (e) {
      e.stopPropagation();
      var open = !s.classList.contains('is-open');
      closeSpots(s);
      s.classList.toggle('is-open', open);
      pin.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
    s.querySelector('.hx-dio-tip').addEventListener('click', function (e) { e.stopPropagation(); });
  });
  if (spots.length) {
    document.addEventListener('click', function () { closeSpots(null); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeSpots(null); });
  }

  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  var hero = box.closest('.hx-hero, .hero, section') || box;
  var tx = 0, ty = 0, cx = 0, cy = 0, lastInput = 0, running = false, visible = true;
  var MAX_X = 9, MAX_Y = 12;

  function setTarget(nx, ny) {
    tx = Math.max(-1, Math.min(1, nx));
    ty = Math.max(-1, Math.min(1, ny));
    lastInput = performance.now();
    wake();
  }

  hero.addEventListener('pointermove', function (e) {
    if (e.pointerType === 'touch') return;
    var r = hero.getBoundingClientRect();
    setTarget(((e.clientX - r.left) / r.width - 0.5) * 2, ((e.clientY - r.top) / r.height - 0.5) * 2);
  }, { passive: true });
  hero.addEventListener('pointerleave', function () { setTarget(0, 0); }, { passive: true });

  // HP Android: kemiringan perangkat (iPhone butuh izin khusus, jadi memakai goyangan otomatis)
  if ('DeviceOrientationEvent' in window && typeof DeviceOrientationEvent.requestPermission !== 'function') {
    var base = null;
    window.addEventListener('deviceorientation', function (e) {
      if (e.gamma == null || e.beta == null) return;
      if (!base) base = { g: e.gamma, b: e.beta };
      setTarget((e.gamma - base.g) / 25, (e.beta - base.b) / 25);
    }, { passive: true });
  }

  function frame(t) {
    if (!visible || document.hidden) { running = false; return; }
    var idle = t - lastInput > 2500;
    var gx = idle ? Math.sin(t / 2600) * 0.35 : tx;
    var gy = idle ? Math.cos(t / 3400) * 0.2 : ty;
    cx += (gx - cx) * 0.06;
    cy += (gy - cy) * 0.06;
    var float = Math.sin(t / 1400) * 6;
    stage.style.transform = 'perspective(1300px) rotateX(' + (-cy * MAX_X).toFixed(2) + 'deg) rotateY(' + (cx * MAX_Y).toFixed(2) + 'deg) translate3d(' + (cx * 10).toFixed(1) + 'px,' + float.toFixed(1) + 'px,0)';
    stage.style.setProperty('--sx', (50 + cx * 35).toFixed(1) + '%');
    stage.style.setProperty('--sy', (40 + cy * 30).toFixed(1) + '%');
    box.style.setProperty('--float', (float / 6).toFixed(3));
    requestAnimationFrame(frame);
  }
  function wake() {
    if (running || !visible) return;
    running = true;
    requestAnimationFrame(frame);
  }

  if ('IntersectionObserver' in window) {
    new IntersectionObserver(function (en) { visible = en[0].isIntersecting; if (visible) wake(); }).observe(box);
  }
  document.addEventListener('visibilitychange', function () { if (!document.hidden) wake(); });
  box.classList.add('is-live');
  wake();
})();
