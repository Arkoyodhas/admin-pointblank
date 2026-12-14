    </main>
  </div>
</div>
<div id="effect-layer"></div>
<script>
window.DESA = { baseUrl: <?= json_encode(base_url()) ?>, page: 'admin', photoProtection: false };
window.DESA_ADMIN = true;
window.CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
</script>
<script src="<?= asset('vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= asset('js/app.js') ?>"></script>
<script src="<?= asset('js/admin.js') ?>"></script>
<script src="<?= asset('js/admin-notify.js') ?>"></script>
<script src="<?= asset('js/admin-ui.js') ?>"></script>
<script src="<?= asset('js/admin-iconbtn.js') ?>"></script>
<?php if (setting('upload_image_format', 'webp') === 'webp'): ?>
<script>
/* Pengecualian WebP: tiap form dengan unggahan foto mendapat pilihan "simpan kualitas asli". */
document.querySelectorAll('form[enctype="multipart/form-data"]').forEach(function (f) {
  var inp = f.querySelector('input[type=file][accept*="image"], input[type=file][name$="foto"], input[type=file][name="image"], input[type=file][name="file_path"], input[type=file][name="cover"]');
  if (!inp || f.querySelector('[name=keep_original_photo]')) return;
  var w = document.createElement('div'); w.className = 'form-check form-switch mt-2 small';
  w.innerHTML = '<input class="form-check-input" type="checkbox" name="keep_original_photo" value="1" id="kop' + Math.random().toString(36).slice(2, 7) + '"><label class="form-check-label text-muted">Simpan foto ini dengan kualitas asli (tidak diubah ke WebP)</label>';
  w.querySelector('label').htmlFor = w.querySelector('input').id;
  (inp.closest('.fp-wrap, .file-picker, .mb-3, .col-12, div') || inp).insertAdjacentElement('afterend', w);
});
</script>
<?php endif; ?>
<script>
/* Sidebar sticky: simpan posisi scroll sebelum pindah menu, lalu restore setelah halaman baru dimuat.
   Ini mencegah user harus scroll ulang dari atas setiap kali klik menu. */
(function(){
  var nav = document.querySelector('.sidebar-nav'); if (!nav) return;
  var KEY = 'desa_admin_sidebar_scroll';
  // Restore
  var saved = parseInt(sessionStorage.getItem(KEY) || '0', 10);
  if (saved > 0) { requestAnimationFrame(function(){ nav.scrollTop = saved; }); }
  // Save on link click
  nav.addEventListener('click', function(e){
    var a = e.target.closest('a'); if (!a || !a.getAttribute('href')) return;
    sessionStorage.setItem(KEY, String(nav.scrollTop));
  });
  // Save on scroll (throttled) — supaya bila user membuka via keyboard shortcut posisi terjaga
  var t = 0;
  nav.addEventListener('scroll', function(){
    clearTimeout(t); t = setTimeout(function(){ sessionStorage.setItem(KEY, String(nav.scrollTop)); }, 150);
  }, {passive:true});
})();
</script>
<script>
(function(){
  var links=[].slice.call(document.querySelectorAll('.sidebar-nav a[href]'));
  if(document.querySelector('.sidebar-nav a.active'))return;
  var path=location.pathname.replace(/\/$/,''),best=null,len=0;
  links.forEach(function(a){var p=a.pathname.replace(/\/$/,'');if(p&&(path===p||path.indexOf(p+'/')===0)&&p.length>len){best=a;len=p.length;}});
  if(best)best.classList.add('active');
})();
</script>
<script>
(function(){
  var KEY='desa_admin_theme',d=document.documentElement,btn=document.getElementById('adminThemeToggle');
  function apply(t){d.setAttribute('data-admin-theme',t);d.setAttribute('data-bs-theme',t);d.style.backgroundColor='';if(btn){btn.setAttribute('aria-pressed',t==='dark'?'true':'false');btn.title=t==='dark'?'Ganti ke mode terang':'Ganti ke mode gelap';}}
  apply(d.getAttribute('data-admin-theme')||'light');
  if(btn)btn.addEventListener('click',function(){
    var t=d.getAttribute('data-admin-theme')==='dark'?'light':'dark';
    d.classList.add('ax-theme-anim');apply(t);try{localStorage.setItem(KEY,t);}catch(e){}
    setTimeout(function(){d.classList.remove('ax-theme-anim');},400);
  });
  var mq=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)');
  if(mq&&mq.addEventListener)mq.addEventListener('change',function(e){var s=null;try{s=localStorage.getItem(KEY);}catch(x){}if(!s)apply(e.matches?'dark':'light');});
})();
</script>
<?php if (isset($inlineScript)) echo $inlineScript; ?>
</body>
</html>
