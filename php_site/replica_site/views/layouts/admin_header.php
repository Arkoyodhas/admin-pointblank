<?php $authUser = auth_user(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ?? 'Admin') ?> · Admin <?= e(setting('village_name')) ?></title>
<meta name="robots" content="noindex, nofollow">
<meta name="color-scheme" content="light dark">
<script>(function(){var t;try{t=localStorage.getItem('desa_admin_theme');}catch(e){}if(t!=='dark'&&t!=='light')t=window.matchMedia&&matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';var d=document.documentElement;d.setAttribute('data-admin-theme',t);d.setAttribute('data-bs-theme',t);d.style.backgroundColor=t==='dark'?'#1a1e23':'';})();</script>
<?php $fav = setting('favicon') ?: setting('logo'); if ($fav): ?><link rel="icon" href="<?= e(upload_url($fav)) ?>"><?php endif; ?>
<link href="<?= asset('vendor/bootstrap/bootstrap.min.css') ?>" rel="stylesheet">
<link href="<?= asset('vendor/icons/bootstrap-icons.min.css') ?>" rel="stylesheet">
<link href="<?= asset('css/admin.css') ?>" rel="stylesheet">
<style>:root{--c-primary:<?= e(setting_color('primary_color', '#0f6b4e')) ?>;--c-secondary:<?= e(setting_color('secondary_color', '#0b3d2e')) ?>;--c-accent:<?= e(setting_color('accent_color', '#e8b44c')) ?>;--c-button-floating:<?= e(setting_color('button_floating_color', setting_color('primary_color', '#0f6b4e'))) ?>;--c-verify:<?= e(setting_color('verify_color', '#34d399')) ?>;<?php if (setting('verify_logo')): ?>--verify-logo-image:url("<?= e(upload_url(setting('verify_logo'))) ?>");<?php endif; ?>}</style>
<link href="<?= asset('css/admin-teal.css') ?>" rel="stylesheet">
<link href="<?= asset('css/admin-apple.css') ?>" rel="stylesheet">
<link href="<?= asset('css/admin-dark.css') ?>" rel="stylesheet">
</head>
<body class="admin-body">
<div class="admin-wrap">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
      <?php if (setting('logo')): ?><img src="<?= e(upload_url(setting('logo'))) ?>" alt="Logo"><?php else: ?><i class="bi bi-buildings"></i><?php endif; ?>
      <div><strong><?= e(setting('village_name')) ?></strong><small>Panel Admin</small></div>
    </div>
<?php
    $fe = 'feature_enabled';
    $super = Auth::isSuperAdmin();
    $navGroups = [
      ['', '', [
        ['admin/dashboard', 'bi-grid-1x2', 'Dashboard', 'menu-dashboard', true],
        ['admin/panduan', 'bi-book', 'Panduan Penggunaan', 'menu-panduan', true],
      ]],
      ['layanan', 'Layanan Warga', [
        ['admin/persetujuan', 'bi-pen', 'Surat Menunggu Persetujuan', 'menu-persetujuan', $fe('services') && LetterApproval::isApprover(Auth::user())],
        ['admin/permohonan', 'bi-envelope-paper', 'Permohonan Surat', 'menu-permohonan', $fe('services') && can('kelola_layanan')],
        ['admin/permohonan/surat', 'bi-file-earmark-richtext', 'Format Surat', 'menu-surat-settings', $fe('services') && can('kelola_layanan')],
        ['admin/pengaduan', 'bi-megaphone', 'Pengaduan', 'menu-pengaduan', $fe('complaints') && can('kelola_pengaduan')],
        ['admin/pesan', 'bi-envelope', 'Pesan Kontak', 'menu-pesan', $fe('complaints') && can('kelola_pengaduan')],
        ['admin/chat', 'bi-chat-dots', 'Live Chat', 'menu-chat', $fe('live_chat') && can('balas_chat')],
        ['admin/komentar', 'bi-chat-quote', 'Komentar Berita', 'menu-komentar', $fe('news') && can('kelola_berita')],
        ['admin/feedback', 'bi-emoji-smile', 'Feedback Pengunjung', 'menu-feedback', $fe('feedback') && can('lihat_feedback')],
        ['admin/layanan', 'bi-file-earmark-text', 'Jenis Layanan Surat', 'menu-layanan', $fe('services') && can('kelola_layanan')],
      ]],
      ['penduduk', 'Kependudukan', [
        ['admin/penduduk', 'bi-people', 'Data Penduduk', 'menu-penduduk', $fe('population') && can('kelola_penduduk')],
        ['admin/keluarga', 'bi-house-heart', 'Data Keluarga', 'menu-keluarga', $fe('population') && can('kelola_penduduk')],
        ['admin/wilayah', 'bi-geo-alt', 'Data Wilayah', 'menu-wilayah', $fe('population') && can('kelola_penduduk')],
        ['admin/penduduk/import', 'bi-file-earmark-arrow-up', 'Import Excel', 'menu-import', $fe('population') && can('kelola_penduduk') && can('import_penduduk')],
      ]],
      ['publikasi', 'Publikasi & Media', [
        ['admin/berita', 'bi-newspaper', 'Berita', 'menu-berita', $fe('news') && can('kelola_berita')],
        ['admin/kategori-berita', 'bi-tags', 'Kategori Berita', 'menu-kategori-berita', $fe('news') && can('kelola_berita')],
        ['admin/pengumuman', 'bi-megaphone-fill', 'Pengumuman', 'menu-pengumuman', $fe('news') && can('kelola_berita')],
        ['admin/agenda', 'bi-calendar-event', 'Agenda', 'menu-agenda', $fe('news') && can('kelola_berita')],
        ['admin/galeri', 'bi-images', 'Galeri', 'menu-galeri', $fe('gallery') && can('kelola_galeri')],
        ['admin/album', 'bi-collection', 'Album', 'menu-album', $fe('gallery') && can('kelola_galeri')],
        ['admin/instagram', 'bi-instagram', 'Instagram', 'menu-instagram', $fe('news') && can('kelola_berita')],
        ['admin/push', 'bi-bell', 'Notifikasi User', 'menu-push', $fe('push_pwa') && can('kelola_tampilan')],
        ['admin/game', 'bi-controller', 'Game Desa', 'menu-game', can('kelola_tampilan')],
      ]],
      ['profil', 'Profil & Pemerintahan', [
        ['admin/profil-desa', 'bi-info-circle', 'Profil Desa', 'menu-profil-desa', $fe('village_profile') && can('kelola_profil')],
        ['admin/perangkat', 'bi-person-badge', 'Perangkat Desa', 'menu-perangkat', $fe('village_profile') && can('kelola_profil')],
        ['admin/sotk', 'bi-diagram-3', 'Struktur (SOTK)', 'menu-sotk', $fe('village_profile') && can('kelola_profil')],
        ['admin/sdgs', 'bi-globe-asia-australia', 'SDGs Desa', 'menu-sdgs', $fe('village_profile') && can('kelola_profil')],
      ]],
      ['transparansi', 'Transparansi & Data', [
        ['admin/transparansi', 'bi-cash-stack', 'APBDes', 'menu-apbdes', $fe('transparency') && can('kelola_transparansi')],
        ['admin/pembangunan', 'bi-cone-striped', 'Pembangunan', 'menu-pembangunan', $fe('transparency') && can('kelola_transparansi')],
        ['admin/dokumen', 'bi-folder2-open', 'Dokumen Publik', 'menu-dokumen', $fe('documents') && can('kelola_dokumen')],
        ['admin/idm', 'bi-graph-up', 'IDM (Indeks Desa)', 'menu-idm', $fe('public_data') && can('kelola_konten')],
        ['admin/bansos', 'bi-people-fill', 'Bansos', 'menu-bansos', $fe('public_data') && can('kelola_konten')],
        ['admin/stunting', 'bi-heart-pulse', 'Data Stunting', 'menu-stunting', $fe('public_data') && can('kelola_konten')],
      ]],
      ['ekonomi', 'Ekonomi Desa', [
        ['admin/umkm', 'bi-shop', 'UMKM', 'menu-umkm', $fe('economy') && can('kelola_profil')],
        ['admin/potensi', 'bi-tree', 'Potensi Desa', 'menu-potensi', $fe('economy') && can('kelola_profil')],
      ]],
      ['tampilan', 'Tampilan Website', [
        ['admin/pengaturan', 'bi-sliders', 'Pengaturan Website', 'menu-pengaturan', can('kelola_tampilan')],
        ['admin/menu', 'bi-list-nested', 'Menu Navigasi', 'menu-menu', can('kelola_tampilan')],
        ['admin/beranda', 'bi-stars', 'Beranda Imersif', 'menu-beranda', can('kelola_tampilan')],
        ['admin/dynamic-island', 'bi-capsule', 'Dynamic Island', 'menu-dynamic-island', can('kelola_tampilan')],
        ['admin/popup', 'bi-window-stack', 'Pop-up Pengumuman', 'menu-popup', can('kelola_tampilan')],
        ['admin/sejarah', 'bi-hourglass-split', 'Garis Waktu Sejarah', 'menu-sejarah', can('kelola_profil')],
        ['admin/halaman', 'bi-file-earmark-richtext', 'Halaman Statis', 'menu-halaman', $fe('static_pages') && can('kelola_tampilan')],
        ['admin/faq', 'bi-question-circle', 'FAQ Beranda', 'menu-faq', can('kelola_tampilan')],
        ['admin/musik', 'bi-music-note-beamed', 'Musik Website', 'menu-musik', $fe('music_event') && can('kelola_musik')],
        ['admin/event', 'bi-stars', 'Event Experience', 'menu-event', $fe('music_event') && can('kelola_event')],
        ['admin/kontak-darurat', 'bi-telephone-plus', 'Kontak Darurat', 'menu-kontak-darurat', can('kelola_kontak_darurat')],
        ['admin/pwa', 'bi-phone', 'Pengaturan Aplikasi', 'menu-pwa', $fe('push_pwa') && can('kelola_konten')],
        ['admin/qr', 'bi-qr-code', 'Generator QR Code', 'menu-qr', can('kelola_konten')],
      ]],
      ['analitik', 'Analitik & Keamanan', [
        ['admin/kunjungan', 'bi-graph-up-arrow', 'Statistik Kunjungan', 'menu-kunjungan', $fe('visitor_audit') && can('lihat_kunjungan')],
        ['admin/screenshot-log', 'bi-shield-exclamation', 'Upaya Screenshot', 'menu-screenshot-log', $fe('visitor_audit') && can('lihat_kunjungan')],
        ['admin/audit', 'bi-clipboard-data', 'Audit Log', 'menu-audit', $fe('visitor_audit') && can('lihat_audit')],
      ]],
      ['admin', 'Administrator', [
        ['admin/users', 'bi-person-gear', 'User Admin', 'menu-users', $super],
        ['admin/roles', 'bi-shield-lock', 'Role & Hak Akses', 'menu-roles', $super],
        ['admin/komando', 'bi-crosshair', 'Pusat Komando', 'menu-komando', $super],
        ['admin/server', 'bi-hdd-network', 'Server Cadangan', 'menu-server', $super],
        ['admin/sistem', 'bi-hdd-stack', 'Maintenance & Backup', 'menu-sistem', $super],
        ['admin/update-kode', 'bi-cloud-arrow-up', 'Update Kode Program', 'menu-update-kode', $super],
        ['admin/cloning', 'bi-copy', 'Cloning Website', 'menu-cloning', $super && is_file(BASE_PATH . '/controllers/admin/CloningController.php')],
      ]],
    ];
    $curPath = '/' . trim((string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH), '/');
    $activeHref = ''; $activeGroup = '';
    foreach ($navGroups as [$gk, $gl, $items]) foreach ($items as $it) {
        $p = rtrim((string) parse_url(url($it[0]), PHP_URL_PATH), '/');
        if ($it[4] && ($curPath === $p || str_starts_with($curPath, $p . '/')) && strlen($p) > strlen($activeHref)) { $activeHref = $p; $activeGroup = $gk; $GLOBALS['adminSection'] = $gl; }
    }
    ?>
    <div class="sb-search"><i class="bi bi-search"></i><input type="search" id="sbSearch" placeholder="Cari menu" autocomplete="off" data-testid="sidebar-search"><kbd>/</kbd></div>
    <nav class="sidebar-nav" data-testid="sidebar-nav">
      <?php foreach ($navGroups as [$gk, $gl, $items]):
        $items = array_filter($items, static fn($it) => $it[4]);
        if (!$items) continue; ?>
      <?php if ($gk !== ''): ?><div class="sb-group<?= $activeGroup === $gk ? ' is-open has-active' : '' ?>" data-group="<?= $gk ?>">
        <button type="button" class="sb-group-head" aria-expanded="<?= $activeGroup === $gk ? 'true' : 'false' ?>" data-testid="sidebar-group-<?= $gk ?>"><span><?= e($gl) ?></span><i class="bi bi-chevron-down"></i></button>
        <div class="sb-group-body"><div class="sb-group-inner"><?php endif; ?>
          <?php foreach ($items as [$href, $icon, $label, $tid]): $p = rtrim((string) parse_url(url($href), PHP_URL_PATH), '/'); ?>
          <a href="<?= url($href) ?>" class="<?= $p === $activeHref ? 'active' : '' ?>" data-testid="<?= $tid ?>"><span class="sb-ic"><i class="bi <?= $icon ?>"></i></span><span class="sb-label"><?= e($label) ?></span><?php if ($tid === 'menu-chat'): ?> <span class="chat-badge" id="chatSidebarBadge" hidden></span><?php endif; ?></a>
          <?php endforeach; ?>
      <?php if ($gk !== ''): ?></div></div></div><?php endif; ?>
      <?php endforeach; ?>
      <p class="sb-empty" id="sbEmpty" hidden>Menu tidak ditemukan</p>
    </nav>
  </aside>
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <div class="admin-main">
    <header class="admin-topbar">
      <button class="btn btn-light d-lg-none" id="sidebarToggle" aria-label="Menu"><i class="bi bi-list"></i></button>
      <h6 class="mb-0 flex-grow-1 text-truncate ax-topbar-title"><?= e($pageTitle ?? '') ?></h6>
      <button type="button" class="btn btn-sm btn-light ax-theme" id="adminThemeToggle" data-testid="admin-theme-toggle" aria-label="Ganti mode terang/gelap" title="Mode gelap / terang"><i class="bi bi-moon-stars"></i><i class="bi bi-sun"></i></button>
      <button type="button" class="btn btn-sm btn-light ax-bell" id="notifSoundToggle" data-testid="notif-sound-toggle" aria-label="Suara notifikasi"><i class="bi bi-bell"></i></button>
      <a href="<?= url('') ?>" target="_blank" class="btn btn-sm btn-outline-secondary" data-testid="view-site-btn"><i class="bi bi-box-arrow-up-right me-1"></i><span class="d-none d-md-inline">Lihat Website</span></a>
      <div class="dropdown">
        <button class="btn btn-sm btn-light dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" data-testid="user-dropdown">
          <span class="user-avatar"><?= strtoupper(substr($authUser['name'] ?? 'A', 0, 1)) ?></span>
          <span class="d-none d-md-inline"><?= e($authUser['name'] ?? '') ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow">
          <li><span class="dropdown-item-text small text-muted"><?= e($authUser['role_name'] ?? '') ?></span></li>
          <li><a class="dropdown-item" href="<?= url('admin/akun') ?>"><i class="bi bi-person me-2"></i>Akun Saya</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="<?= url('admin/logout?t=' . csrf_token()) ?>" data-testid="logout-btn"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
      </div>
    </header>
    <main class="admin-content">
      <?php if (Replica::isReplica()): $rpMode = (function () { try { return Replica::state('mode', 'normal'); } catch (Throwable $e) { return 'normal'; } })(); ?>
      <div class="alert <?= $rpMode === 'failover' ? 'alert-danger' : 'alert-warning' ?> d-flex align-items-center gap-2 mb-3" role="status" data-testid="replica-banner">
        <i class="bi bi-hdd-network"></i>
        <div><?= $rpMode === 'failover'
          ? '<strong>MODE CADANGAN AKTIF.</strong> Website sedang dilayani server VPS karena server utama bermasalah. Data baru akan disalin balik otomatis.'
          : '<strong>Anda membuka SERVER CADANGAN (cermin).</strong> Perubahan di sini akan tertimpa sinkron berikutnya — kelola website lewat server utama.' ?></div>
      </div>
      <?php endif; ?>

      <div class="ap-pagehead" data-testid="admin-page-head"><?php if (!empty($GLOBALS['adminSection'])): ?><p class="ap-eyebrow"><?= e($GLOBALS['adminSection']) ?></p><?php endif; ?><h1 class="ap-title"><?= e($pageTitle ?? '') ?></h1></div>
      <?php $adminFlash = flash(); if ($adminFlash): ?>
      <div class="alert alert-<?= e($adminFlash['type']) ?> alert-dismissible fade show" role="alert" data-testid="admin-flash"><?= Security::cleanHtml((string) $adminFlash['msg']) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if (!empty($_SESSION['form_errors'])): ?>
      <div class="alert alert-danger alert-dismissible fade show">
        <ul class="mb-0"><?php foreach ($_SESSION['form_errors'] as $err): ?><li><?= e($err) ?></li><?php endforeach; unset($_SESSION['form_errors']); ?></ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
      </div>
      <?php endif; ?>
