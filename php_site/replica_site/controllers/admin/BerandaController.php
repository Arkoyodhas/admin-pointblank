<?php

class BerandaController extends Controller {

    public array $actions = ['index', 'simpan'];

    public function __construct() { Auth::requirePermission('kelola_tampilan'); Imersif::ensure(); }

    public function index(): void {
        $this->adminView('beranda', ['pageTitle' => 'Beranda Imersif', 'slideCount' => (int) db_val("SELECT COUNT(*) FROM popup_slides WHERE is_active = 1"), 'periodCount' => (int) db_val("SELECT COUNT(*) FROM history_periods WHERE is_active = 1")]);
    }

    public function simpan(): void {
        verify_csrf();
        set_setting('hero_photo_mode', ($_POST['hero_photo_mode'] ?? '') === 'imersif' ? 'imersif' : 'klasik');
        $splashOn = isset($_POST['loader_enabled']);
        set_setting('loader_enabled', $splashOn ? '1' : '0');
        set_setting('splash_mode', $splashOn ? (setting('splash_mode', '') === 'app' ? 'app' : 'all') : 'off');
        foreach (['desktop', 'mobile'] as $dev) {
            $type = (string) ($_POST["hero_bg_{$dev}_type"] ?? '');
            $allowed = $dev === 'mobile' ? ['video', 'sama'] : ['video'];
            set_setting("hero_bg_{$dev}_type", in_array($type, $allowed, true) ? $type : 'foto');
            if (!empty($_FILES["hero_bg_{$dev}_img"]['name'])) {
                $res = Upload::image($_FILES["hero_bg_{$dev}_img"], 'hero', 2560);
                if (is_string($res)) { Upload::delete(setting("hero_bg_{$dev}_img") ?: null); set_setting("hero_bg_{$dev}_img", $res); }
                else flash('danger', 'Foto ' . $dev . ': ' . ($res['error'] ?? 'gagal diunggah'));
            } elseif (isset($_POST["reset_{$dev}_img"]) && setting("hero_bg_{$dev}_img")) {
                Upload::delete(setting("hero_bg_{$dev}_img")); set_setting("hero_bg_{$dev}_img", '');
            }
            if (!empty($_FILES["hero_bg_{$dev}_video"]['name'])) {
                $res = Upload::video($_FILES["hero_bg_{$dev}_video"], 'video');
                if (is_string($res)) { Upload::delete(setting("hero_bg_{$dev}_video") ?: null); set_setting("hero_bg_{$dev}_video", $res); }
                else flash('danger', 'Video ' . $dev . ': ' . ($res['error'] ?? 'gagal diunggah'));
            } elseif (isset($_POST["remove_{$dev}_video"]) && setting("hero_bg_{$dev}_video")) {
                Upload::delete(setting("hero_bg_{$dev}_video")); set_setting("hero_bg_{$dev}_video", '');
            }
        }
        $date = fn($k) => preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($_POST[$k] ?? '')) ? (string) $_POST[$k] : '';
        set_setting('popup_enabled', isset($_POST['popup_enabled']) ? '1' : '0');
        set_setting('popup_start', $date('popup_start'));
        set_setting('popup_end', $date('popup_end'));
        set_setting('popup_freq', ($_POST['popup_freq'] ?? '') === 'once' ? 'once' : 'daily');
        set_setting('popup_scope', ($_POST['popup_scope'] ?? '') === 'all' ? 'all' : 'home');
        if (function_exists('invalidate_public_cache')) invalidate_public_cache();
        log_activity('edit', 'beranda', 'Mengubah pengaturan beranda imersif');
        flash('success', 'Pengaturan beranda disimpan.');
        redirect('admin/beranda');
    }
}
