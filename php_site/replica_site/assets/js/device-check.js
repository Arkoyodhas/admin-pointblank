/* Pengecekan perangkat tanpa captcha: sidik perangkat + interaksi manusia + proof-of-work kecil.
   Berjalan otomatis di belakang layar; pengunjung tidak perlu menjawab apa pun. */
(function () {
  'use strict';
  if (window.__desaDeviceCheck) return;
  window.__desaDeviceCheck = true;

  var interactions = 0;
  ['pointerdown', 'keydown', 'touchstart', 'input', 'focusin'].forEach(function (ev) {
    document.addEventListener(ev, function () { interactions++; }, { passive: true, capture: true });
  });

  /* SHA-256 murni JS (dipakai bila crypto.subtle tidak tersedia, mis. situs tanpa HTTPS) */
  var K = [0x428a2f98, 0x71374491, 0xb5c0fbcf, 0xe9b5dba5, 0x3956c25b, 0x59f111f1, 0x923f82a4, 0xab1c5ed5, 0xd807aa98, 0x12835b01, 0x243185be, 0x550c7dc3, 0x72be5d74, 0x80deb1fe, 0x9bdc06a7, 0xc19bf174, 0xe49b69c1, 0xefbe4786, 0x0fc19dc6, 0x240ca1cc, 0x2de92c6f, 0x4a7484aa, 0x5cb0a9dc, 0x76f988da, 0x983e5152, 0xa831c66d, 0xb00327c8, 0xbf597fc7, 0xc6e00bf3, 0xd5a79147, 0x06ca6351, 0x14292967, 0x27b70a85, 0x2e1b2138, 0x4d2c6dfc, 0x53380d13, 0x650a7354, 0x766a0abb, 0x81c2c92e, 0x92722c85, 0xa2bfe8a1, 0xa81a664b, 0xc24b8b70, 0xc76c51a3, 0xd192e819, 0xd6990624, 0xf40e3585, 0x106aa070, 0x19a4c116, 0x1e376c08, 0x2748774c, 0x34b0bcb5, 0x391c0cb3, 0x4ed8aa4a, 0x5b9cca4f, 0x682e6ff3, 0x748f82ee, 0x78a5636f, 0x84c87814, 0x8cc70208, 0x90befffa, 0xa4506ceb, 0xbef9a3f7, 0xc67178f2];
  function sha256(str) {
    var bytes = unescape(encodeURIComponent(str)), l = bytes.length, words = [], i, j;
    for (i = 0; i < l; i++) words[i >> 2] |= bytes.charCodeAt(i) << (24 - (i % 4) * 8);
    words[l >> 2] |= 0x80 << (24 - (l % 4) * 8);
    words[(((l + 8) >> 6) << 4) + 15] = l * 8;
    var H = [0x6a09e667, 0xbb67ae85, 0x3c6ef372, 0xa54ff53a, 0x510e527f, 0x9b05688c, 0x1f83d9ab, 0x5be0cd19], W = new Array(64);
    for (i = 0; i < words.length; i += 16) {
      var a = H[0], b = H[1], c = H[2], d = H[3], e = H[4], f = H[5], g = H[6], h = H[7];
      for (j = 0; j < 64; j++) {
        if (j < 16) W[j] = words[i + j] | 0;
        else {
          var x = W[j - 15], y = W[j - 2];
          W[j] = (((x >>> 7) | (x << 25)) ^ ((x >>> 18) | (x << 14)) ^ (x >>> 3)) + W[j - 7] + (((y >>> 17) | (y << 15)) ^ ((y >>> 19) | (y << 13)) ^ (y >>> 10)) + W[j - 16] | 0;
        }
        var t1 = h + (((e >>> 6) | (e << 26)) ^ ((e >>> 11) | (e << 21)) ^ ((e >>> 25) | (e << 7))) + ((e & f) ^ (~e & g)) + K[j] + W[j] | 0;
        var t2 = (((a >>> 2) | (a << 30)) ^ ((a >>> 13) | (a << 19)) ^ ((a >>> 22) | (a << 10))) + ((a & b) ^ (a & c) ^ (b & c)) | 0;
        h = g; g = f; f = e; e = d + t1 | 0; d = c; c = b; b = a; a = t1 + t2 | 0;
      }
      H[0] = H[0] + a | 0; H[1] = H[1] + b | 0; H[2] = H[2] + c | 0; H[3] = H[3] + d | 0;
      H[4] = H[4] + e | 0; H[5] = H[5] + f | 0; H[6] = H[6] + g | 0; H[7] = H[7] + h | 0;
    }
    var out = '';
    for (i = 0; i < 8; i++) out += ('00000000' + (H[i] >>> 0).toString(16)).slice(-8);
    return out;
  }

  function canvasSig() {
    try {
      var c = document.createElement('canvas'); c.width = 120; c.height = 30;
      var x = c.getContext('2d'); x.textBaseline = 'top'; x.font = '14px Arial'; x.fillStyle = '#f60'; x.fillRect(0, 0, 60, 20);
      x.fillStyle = '#069'; x.fillText('Desa\u2713', 2, 2);
      return c.toDataURL().slice(-64);
    } catch (e) { return 'nocanvas'; }
  }

  var fingerprint = null;
  function getFingerprint() {
    if (fingerprint) return fingerprint;
    var n = navigator, s = window.screen || {};
    var parts = [n.userAgent, n.language, (n.languages || []).join(','), n.platform, n.hardwareConcurrency, n.deviceMemory,
      s.width + 'x' + s.height + 'x' + s.colorDepth, window.devicePixelRatio, new Date().getTimezoneOffset(),
      (Intl.DateTimeFormat && Intl.DateTimeFormat().resolvedOptions().timeZone) || '', n.maxTouchPoints, canvasSig()];
    fingerprint = sha256(parts.join('|'));
    return fingerprint;
  }

  function solve(nonce, zeros, fp) {
    var prefix = new Array(zeros + 1).join('0'), counter = 0;
    return new Promise(function (resolve) {
      (function chunk() {
        var end = counter + 4000;
        for (; counter < end; counter++) {
          if (sha256(nonce + ':' + fp + ':' + counter).slice(0, zeros) === prefix) { resolve(counter); return; }
        }
        setTimeout(chunk, 0);
      })();
    });
  }

  function prepare(form) {
    if (form._dcPromise) return form._dcPromise;
    var tokenInput = form.querySelector('input[name="device_token"]');
    var proofInput = form.querySelector('input[name="device_proof"]');
    var nonce = tokenInput.getAttribute('data-device-nonce') || '';
    var zeros = parseInt(tokenInput.getAttribute('data-device-zeros') || '4', 10);
    var fp = getFingerprint();
    form._dcPromise = solve(nonce, zeros, fp).then(function (counter) {
      proofInput.value = JSON.stringify({ fp: fp, c: String(counter), wd: !!navigator.webdriver, i: interactions });
      form._dcReady = true;
    });
    return form._dcPromise;
  }

  function bind(form) {
    if (form._dcBound) return;
    form._dcBound = true;
    var start = function () { prepare(form); };
    form.addEventListener('focusin', start, { once: true });
    form.addEventListener('pointerdown', start, { once: true });
    form.addEventListener('submit', function (ev) {
      var proofInput = form.querySelector('input[name="device_proof"]');
      if (form._dcReady) {
        var data = JSON.parse(proofInput.value || '{}'); data.i = interactions;
        proofInput.value = JSON.stringify(data);
        return;
      }
      ev.preventDefault();
      ev.stopImmediatePropagation();
      var btn = form.querySelector('[type="submit"], button:not([type])');
      if (btn) { btn.disabled = true; btn.setAttribute('data-dc-wait', '1'); }
      prepare(form).then(function () {
        if (btn) { btn.disabled = false; btn.removeAttribute('data-dc-wait'); }
        if (form.requestSubmit) form.requestSubmit(btn || undefined); else form.submit();
      });
    }, true);
  }

  function init() {
    Array.prototype.forEach.call(document.querySelectorAll('input[name="device_token"]'), function (input) {
      if (input.form) bind(input.form);
    });
  }
  window.DesaDevice = {
    /* Untuk kiriman lewat fetch: hasilkan bukti perangkat lalu kembalikan FormData berisi field-nya. */
    fields: function (form) {
      return prepare(form).then(function () { return new FormData(form); });
    },
    renew: function (form, dc) {
      var t = form.querySelector('input[name="device_token"]');
      if (!dc || !t) return;
      t.value = dc.id; t.setAttribute('data-device-nonce', dc.nonce); t.setAttribute('data-device-zeros', dc.zeros);
      form.querySelector('input[name="device_proof"]').value = '';
      form._dcPromise = null; form._dcReady = false;
    }
  };
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
})();
