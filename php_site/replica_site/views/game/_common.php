<?php
/* Bagian bersama halaman game: CSS/JS game, form pengecekan perangkat, konfigurasi. */
$gameCfg = ['api' => url('game/api'), 'csrf' => csrf_token(), 'village' => setting('village_name'), 'game' => $gameView, 'url' => url('game')];
?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@500;600;700&display=swap">
<link rel="stylesheet" href="<?= asset('css/game.css') ?>">
<form id="gameDevice" class="d-none" aria-hidden="true" onsubmit="return false"><?= device_check_field('game') ?></form>
<div class="gm-modal" id="gmNick" hidden role="dialog" aria-modal="true" aria-labelledby="gmNickTitle" data-testid="game-nick-modal">
  <div class="gm-modal-card">
    <div class="gm-modal-ico"><i class="bi bi-person-badge-fill"></i></div>
    <h3 id="gmNickTitle" class="h5 fw-bold mb-1">Nama panggilan Anda</h3>
    <p class="small text-muted mb-3">Tampil di papan peringkat. 3–20 huruf, disimpan di perangkat ini.</p>
    <input class="form-control form-control-lg mb-2" id="gmNickInput" maxlength="20" autocomplete="nickname" placeholder="contoh: Budi RT02" data-testid="game-nick-input">
    <div class="small text-danger mb-2" id="gmNickErr" hidden></div>
    <button class="btn btn-primary w-100 btn-lg" id="gmNickSave" data-testid="game-nick-save">Simpan & Lanjut</button>
  </div>
</div>
<?php $inlineScript = ($inlineScript ?? '') . '<script>window.DESA_GAME=' . json_encode($gameCfg, JSON_HEX_TAG | JSON_UNESCAPED_SLASHES) . ';</script><script src="' . asset('js/game-common.js') . '" defer></script>'
  . '<style>body.gm-page .site-navbar{transition:transform .35s cubic-bezier(.22,1,.36,1)}body.gm-page.gm-nav-hide .site-navbar{transform:translate3d(0,-110%,0)}</style>'
  . '<script>(function(){var b=document.body,y=scrollY;b.classList.add("gm-page");addEventListener("scroll",function(){var n=scrollY;if(Math.abs(n-y)<6)return;b.classList.toggle("gm-nav-hide",n>y&&n>90&&!document.querySelector(".offcanvas.show"));y=n;},{passive:true});document.addEventListener("focusin",function(e){if(e.target.closest&&e.target.closest(".gm-stage")&&scrollY>90)b.classList.add("gm-nav-hide");});})();</script>'; ?>
